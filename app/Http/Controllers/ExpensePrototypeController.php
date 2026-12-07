<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseType;
use App\Models\Office;
use App\Models\GlAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Carbon\Carbon;

class ExpensePrototypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('sentinel');
    }

    private function user()
    {
        return Sentinel::getUser();
    }

    private function isAdmin()
    {
        return (int) optional($this->user()->roles()->first())->id === 1;
    }

    private function scopedQuery()
    {
        $query = Expense::with(['office', 'created_by', 'type', 'gl_account']);

        if (!$this->isAdmin()) {
            $query->where('office_id', $this->user()->office_id);
        }

        return $query;
    }

    private function decodeNotes($notes)
    {
        $decoded = json_decode((string) $notes, true);

        if (is_array($decoded) && isset($decoded['_expense_prototype'])) {
            return [
                'purpose' => $decoded['purpose'] ?? '',
                'beneficiary' => $decoded['beneficiary'] ?? '',
                'supplier' => $decoded['supplier'] ?? '',
                'transaction_type' => $decoded['transaction_type'] ?? 'expense',
                'funding_source' => $decoded['funding_source'] ?? '',
                'reconciliation_status' => $decoded['reconciliation_status'] ?? 'unreconciled',
                'reference' => $decoded['reference'] ?? '',
                'notes' => $decoded['notes'] ?? '',
            ];
        }

        return [
            'purpose' => '',
            'beneficiary' => '',
            'supplier' => '',
            'transaction_type' => 'expense',
            'funding_source' => '',
            'reconciliation_status' => 'unreconciled',
            'reference' => '',
            'notes' => (string) $notes,
        ];
    }

    public function dashboard(Request $request)
    {
        $start = $request->input('start_date', now()->startOfMonth()->toDateString());
        $end = $request->input('end_date', now()->endOfMonth()->toDateString());

        $query = $this->scopedQuery()->whereBetween('date', [$start, $end]);

        $expenses = $query->latest('date')->get();

        $total = $expenses->sum('amount');
        $count = $expenses->count();
        $average = $count ? $total / $count : 0;

        $categoryTotals = $expenses->groupBy(function ($item) {
            return optional($item->type)->name ?: 'Uncategorised';
        })->map(function ($items) {
            return [
                'count' => $items->count(),
                'total' => $items->sum('amount'),
            ];
        })->sortByDesc('total');

        // Group descriptions case-insensitively and ignore repeated whitespace.
        // The original description is retained for display.
        $descriptionTotals = $expenses->groupBy(function ($item) {
            $description = trim(preg_replace('/\\s+/', ' ', (string) $item->name));
            return mb_strtolower($description !== '' ? $description : 'No description provided');
        })->map(function ($items) {
            return [
                'label' => trim(preg_replace('/\\s+/', ' ', (string) $items->first()->name)) ?: 'No description provided',
                'count' => $items->count(),
                'total' => $items->sum('amount'),
            ];
        })->sortByDesc('total')->take(8);

        $branchTotals = $expenses->groupBy(function ($item) {
            return optional($item->office)->name ?: 'Unknown branch';
        })->map(function ($items) {
            return $items->sum('amount');
        })->sortDesc();

        $branchAnalytics = $expenses->groupBy('office_id')->map(function ($items, $officeId) {
            $office = optional($items->first())->office;
            return [
                'office_id' => $officeId,
                'name' => $office ? $office->name : 'Unknown branch',
                'total' => $items->sum('amount'),
                'count' => $items->count(),
            ];
        })->sortByDesc('total')->values();

        $unreconciled = $expenses->filter(function ($item) {
            return ($this->decodeNotes($item->notes)['reconciliation_status'] ?? 'unreconciled') !== 'matched';
        })->count();

        return view('expense_prototype.dashboard', compact(
            'expenses', 'total', 'count', 'average', 'categoryTotals',
            'descriptionTotals', 'branchTotals', 'branchAnalytics', 'unreconciled', 'start', 'end'
        ));
    }

    public function branch(Request $request, $officeId)
    {
        $start = $request->input('start_date', now()->startOfMonth()->toDateString());
        $end = $request->input('end_date', now()->endOfMonth()->toDateString());

        // Non-admin users can only view their own assigned branch.
        if (!$this->isAdmin() && (int) $officeId !== (int) $this->user()->office_id) {
            abort(403, 'You can only view analytics for your assigned branch.');
        }

        $office = Office::findOrFail($officeId);
        $expenses = $this->scopedQuery()
            ->where('office_id', $officeId)
            ->whereBetween('date', [$start, $end])
            ->latest('date')
            ->get();

        $total = $expenses->sum('amount');
        $count = $expenses->count();
        $average = $count ? $total / $count : 0;

        $categoryTotals = $expenses->groupBy(function ($item) {
            return optional($item->type)->name ?: 'Uncategorised';
        })->map(function ($items) {
            return ['count' => $items->count(), 'total' => $items->sum('amount')];
        })->sortByDesc('total');

        $descriptionTotals = $expenses->groupBy(function ($item) {
            $description = trim(preg_replace('/\\s+/', ' ', (string) $item->name));
            return mb_strtolower($description !== '' ? $description : 'No description provided');
        })->map(function ($items) {
            return [
                'label' => trim(preg_replace('/\\s+/', ' ', (string) $items->first()->name)) ?: 'No description provided',
                'count' => $items->count(),
                'total' => $items->sum('amount'),
            ];
        })->sortByDesc('total')->take(10);

        $monthlyTotals = $expenses->groupBy(function ($item) {
            return $item->date ? Carbon::parse($item->date)->format('Y-m') : 'Unknown';
        })->map(function ($items, $month) {
            return [
                'label' => $month === 'Unknown' ? $month : Carbon::createFromFormat('Y-m', $month)->format('M Y'),
                'total' => $items->sum('amount'),
                'count' => $items->count(),
            ];
        })->sortKeys();

        $reconciliationTotals = $expenses->groupBy(function ($item) {
            return $this->decodeNotes($item->notes)['reconciliation_status'] ?? 'unreconciled';
        })->map->count();

        $unreconciled = $expenses->filter(function ($item) {
            return ($this->decodeNotes($item->notes)['reconciliation_status'] ?? 'unreconciled') !== 'matched';
        })->count();

        return view('expense_prototype.branch', compact(
            'office', 'expenses', 'total', 'count', 'average', 'categoryTotals',
            'descriptionTotals', 'monthlyTotals', 'reconciliationTotals',
            'unreconciled', 'start', 'end'
        ));
    }

    public function index(Request $request)
    {
        $query = $this->scopedQuery();

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        if ($request->filled('office_id') && $this->isAdmin() && (int) $request->office_id !== 0) {
            $query->where('office_id', $request->office_id);
        }
        if ($request->filled('expense_type_id')) {
            $query->where('expense_type_id', $request->expense_type_id);
        }
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%");
            });
        }

        $expenses = $query->latest('date')->paginate(20)->appends($request->query());
        $offices = $this->isAdmin() ? Office::orderBy('name')->get() : collect();
        $types = ExpenseType::orderBy('name')->get();

        return view('expense_prototype.index', compact('expenses', 'offices', 'types'));
    }

    public function create()
    {
        $offices = $this->isAdmin()
            ? Office::orderBy('name')->get()
            : Office::where('id', $this->user()->office_id)->get();

        $types = ExpenseType::orderBy('name')->get();
        $glAccounts = class_exists(GlAccount::class) ? GlAccount::orderBy('gl_code')->get() : collect();

        return view('expense_prototype.create', compact('offices', 'types', 'glAccounts'));
    }

    public function store(Request $request)
    {
        $rules = [
            'office_id' => 'required|integer|exists:offices,id',
            'expense_type_id' => 'required|integer|exists:expense_types,id',
            'transaction_type' => 'required|in:expense,transfer,advance,refund,reimbursement,liability,capital_expenditure',
            'name' => 'required|string|max:191',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'beneficiary' => 'required|string|max:191',
            'supplier' => 'nullable|string|max:191',
            'funding_source' => 'required|in:withinhere_wallet,bank,petty_cash,other',
            'purpose' => 'required|string|max:2000',
            'reference' => 'nullable|string|max:191',
            'gl_account_id' => 'nullable|integer',
            'supporting_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $officeId = $this->isAdmin() ? (int) $request->office_id : (int) $this->user()->office_id;
        if (!$this->isAdmin() && $officeId !== (int) $request->office_id) {
            abort(403, 'You can only record transactions for your assigned branch.');
        }

        $documentPath = null;
        if ($request->hasFile('supporting_document')) {
            $documentPath = $request->file('supporting_document')->store('expense-prototype', 'public');
        }

        $date = Carbon::parse($request->date);

        DB::beginTransaction();
        try {
            $expense = new Expense();
            $expense->office_id = $officeId;
            $expense->created_by_id = $this->user()->id;
            $expense->expense_type_id = $request->expense_type_id;
            $expense->gl_account_id = $request->gl_account_id;
            $expense->name = $request->name;
            $expense->amount = $request->amount;
            $expense->date = $date->toDateString();
            $expense->year = $date->format('Y');
            $expense->month = $date->format('m');
            $expense->recurring = 0;
            $expense->status = 'approved'; // Existing schema requires pending/approved/declined. No approval workflow in prototype.
            $expense->deposit_method = $request->funding_source;
            $expense->reference_number = $request->reference ?: ('EXP-' . Str::upper(Str::random(10)));
            $expense->proof_of_payment = $documentPath;

            $expense->notes = json_encode([
                '_expense_prototype' => 1,
                'transaction_type' => $request->transaction_type,
                'beneficiary' => $request->beneficiary,
                'supplier' => $request->supplier,
                'funding_source' => $request->funding_source,
                'purpose' => $request->purpose,
                'reference' => $request->reference,
                'reconciliation_status' => 'unreconciled',
                'notes' => $request->notes,
            ]);

            $expense->save();
            DB::commit();

            return redirect()->route('expense.prototype.show', $expense->id)
                ->with('success', 'Transaction recorded successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($documentPath) {
                Storage::disk('public')->delete($documentPath);
            }
            report($e);
            return redirect()->back()->withInput()->with('error', 'Unable to save the transaction.');
        }
    }

    public function show($id)
    {
        $expense = $this->scopedQuery()->findOrFail($id);
        $meta = $this->decodeNotes($expense->notes);

        return view('expense_prototype.show', compact('expense', 'meta'));
    }

    public function markReconciled(Request $request, $id)
    {
        $expense = $this->scopedQuery()->findOrFail($id);
        $meta = $this->decodeNotes($expense->notes);

        $validator = Validator::make($request->all(), [
            'reconciliation_status' => 'required|in:unreconciled,matched,exception',
            'reconciliation_note' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        $meta['reconciliation_status'] = $request->reconciliation_status;
        if ($request->filled('reconciliation_note')) {
            $meta['notes'] = trim(($meta['notes'] ? $meta['notes'] . "\n" : '') .
                '[Reconciliation] ' . $request->reconciliation_note);
        }

        $expense->notes = json_encode(array_merge(['_expense_prototype' => 1], $meta));
        $expense->save();

        return redirect()->back()->with('success', 'Reconciliation status updated.');
    }
}

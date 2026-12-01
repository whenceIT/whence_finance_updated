<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;


class MoneyMovementDashboardController extends Controller
{
    public function money_movement_dashboard(Request $request)
    {
          $user = Sentinel::getUser();
      
            if (!$user) {
        return redirect()->route('login')
            ->with('error', 'Please log in to access the Money Movement Dashboard.');
    }


        $isAdmin = (int) $user->role->role_id === 1;

        // -------------------------------------------------
        // Filters
        // -------------------------------------------------

        $startDate = $request->input(
            'start_date',
            Carbon::now()->startOfMonth()->toDateString()
        );

        $endDate = $request->input(
            'end_date',
            Carbon::now()->toDateString()
        );

        $selectedOffice = $request->input('office_id');

        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'office_id' => 'nullable|integer',
        ]);

        // Non-admin users can only view their own office.
        if (!$isAdmin) {
            $selectedOffice = $user->office_id;
        }

        $offices = DB::table('offices')
            ->when(!$isAdmin, function ($query) use ($user) {
                $query->where('id', $user->office_id);
            })
            ->orderBy('name')
            ->get();

        // -------------------------------------------------
        // Unified transaction register
        // -------------------------------------------------

        $transactions = collect();

        /*
         * EXPENSES
         *
         * Source: expenses
         * Amount: amount
         * Date: date
         */

        $expenses = DB::table('expenses')
            ->leftJoin('offices', 'expenses.office_id', '=', 'offices.id')
            ->leftJoin('users', 'expenses.created_by_id', '=', 'users.id')
            ->whereBetween('expenses.date', [$startDate, $endDate])
            ->when($selectedOffice, function ($query) use ($selectedOffice) {
                $query->where('expenses.office_id', $selectedOffice);
            })
            ->select(
                'expenses.id',
                'expenses.office_id',
                'expenses.name',
                'expenses.amount',
                'expenses.date',
                'expenses.status',
                'expenses.expense_type',
                'expenses.proof_of_payment',
                'expenses.files',
                'expenses.reference_number',
                'expenses.deposit_method',
                'expenses.created_by_id',
                'offices.name as office_name',
                'users.first_name',
                'users.last_name'
            )
            ->get();

        foreach ($expenses as $expense) {
            $transactions->push([
                'source' => 'Expense',
                'source_id' => $expense->id,
                'date' => $expense->date,
                'office_id' => $expense->office_id,
                'office' => $expense->office_name ?? 'Unknown Office',
                'description' => $expense->name,
                'category' => $expense->expense_type ?? 'General Expense',
                'amount' => (float) $expense->amount,
                'status' => $expense->status,
                'initiator' => trim(
                    ($expense->first_name ?? '') . ' ' .
                    ($expense->last_name ?? '')
                ) ?: 'Unknown',
                'recipient' => 'Not recorded',
                'payment_method' => $expense->deposit_method ?? 'Not recorded',
                'reference' => $expense->reference_number ?? 'Not recorded',
                'evidence' => (
                    !empty($expense->proof_of_payment) ||
                    !empty($expense->files)
                ),
                'movement_class' => 'expense',
            ]);
        }

        /*
         * FUND MOVEMENTS
         *
         * Source: fund_movements
         *
         * Internal transfers are separated from external
         * payments and other movements.
         */

        $fundMovements = DB::table('fund_movements')
            ->leftJoin('offices', 'fund_movements.office_id', '=', 'offices.id')
            ->leftJoin('users', 'fund_movements.created_by', '=', 'users.id')
            ->whereBetween(
                'fund_movements.transaction_date',
                [$startDate, $endDate]
            )
            ->when($selectedOffice, function ($query) use ($selectedOffice) {
                $query->where('fund_movements.office_id', $selectedOffice);
            })
            ->select(
                'fund_movements.*',
                'offices.name as office_name',
                'users.first_name',
                'users.last_name'
            )
            ->get();

        foreach ($fundMovements as $movement) {
            $isTransfer = strtolower($movement->movement_type) === 'transfer';

            $transactions->push([
                'source' => 'Fund Movement',
                'source_id' => $movement->id,
                'date' => $movement->transaction_date,
                'office_id' => $movement->office_id,
                'office' => $movement->office_name ?? 'Unknown Office',
                'description' => $movement->title
                    ?: ($movement->description ?: $movement->movement_type),
                'category' => $movement->expense_category
                    ?: ucfirst(str_replace('_', ' ', $movement->movement_type)),
                'amount' => (float) $movement->amount,
                'status' => $movement->status ?? 'pending',
                'initiator' => trim(
                    ($movement->first_name ?? '') . ' ' .
                    ($movement->last_name ?? '')
                ) ?: 'Unknown',
                'recipient' => $movement->payee_name
                    ?: ($movement->destination_account ?: 'Not recorded'),
                'payment_method' => $movement->payment_method
                    ?: 'Not recorded',
                'reference' => $movement->reference_no
                    ?: 'Not recorded',
                'evidence' => !empty($movement->attachment),
                'movement_class' => $isTransfer
                    ? 'internal_transfer'
                    : 'fund_outflow',
            ]);
        }

        /*
         * BRANCH PAYROLL
         *
         * Only approved wage bills are included in the
         * approved payroll amount.
         *
         * Net pay is used because it represents the
         * employee payment amount recorded by payroll.
         */

        $wageBills = DB::table('wage_bill')
            ->leftJoin('offices', 'wage_bill.branch_id', '=', 'offices.id')
            ->leftJoin('users', 'wage_bill.user_id', '=', 'users.id')
            ->whereBetween('wage_bill.cycle_start', [$startDate, $endDate])
            ->where('wage_bill.status', 'approved')
            ->when($selectedOffice, function ($query) use ($selectedOffice) {
                $query->where('wage_bill.branch_id', $selectedOffice);
            })
            ->select(
                'wage_bill.id',
                'wage_bill.branch_id',
                'wage_bill.user_id',
                'wage_bill.net_pay',
                'wage_bill.cycle_start',
                'wage_bill.status',
                'offices.name as office_name',
                'users.first_name',
                'users.last_name'
            )
            ->get();

        foreach ($wageBills as $bill) {
            $transactions->push([
                'source' => 'Branch Payroll',
                'source_id' => $bill->id,
                'date' => $bill->cycle_start,
                'office_id' => $bill->branch_id,
                'office' => $bill->office_name ?? 'Unknown Branch',
                'description' => 'Employee salary',
                'category' => 'Payroll',
                'amount' => (float) $bill->net_pay,
                'status' => $bill->status,
                'initiator' => 'Payroll System',
                'recipient' => trim(
                    ($bill->first_name ?? '') . ' ' .
                    ($bill->last_name ?? '')
                ) ?: 'Unknown Employee',
                'payment_method' => 'Not recorded',
                'reference' => 'Not recorded',
                'evidence' => false,
                'movement_class' => 'payroll',
            ]);
        }

        /*
         * DEPARTMENTAL PAYROLL
         *
         * Office 67 is the departmental payroll office.
         */

        if (!$selectedOffice || (int) $selectedOffice === 67) {
            $departmentalBills = DB::table('departmental_wage_bills')
                ->leftJoin(
                    'users',
                    'departmental_wage_bills.user_id',
                    '=',
                    'users.id'
                )
                ->whereBetween(
                    'departmental_wage_bills.cycle_start',
                    [$startDate, $endDate]
                )
                ->where('departmental_wage_bills.status', 'approved')
                ->get();

            foreach ($departmentalBills as $bill) {
                $transactions->push([
                    'source' => 'Departmental Payroll',
                    'source_id' => $bill->id,
                    'date' => $bill->cycle_start,
                    'office_id' => 67,
                    'office' => 'Departmental',
                    'description' => 'Departmental employee salary',
                    'category' => 'Payroll',
                    'amount' => (float) $bill->net_pay,
                    'status' => $bill->status,
                    'initiator' => 'Payroll System',
                    'recipient' => trim(
                        ($bill->first_name ?? '') . ' ' .
                        ($bill->last_name ?? '')
                    ) ?: 'Unknown Employee',
                    'payment_method' => 'Not recorded',
                    'reference' => 'Not recorded',
                    'evidence' => false,
                    'movement_class' => 'payroll',
                ]);
            }
        }

        $transactions = $transactions
            ->sortByDesc('date')
            ->values();

        // -------------------------------------------------
        // Financial totals
        // -------------------------------------------------

        $totalExpenses = $transactions
            ->where('movement_class', 'expense')
            ->sum('amount');

        $totalFundOutflows = $transactions
            ->where('movement_class', 'fund_outflow')
            ->sum('amount');

        $totalPayroll = $transactions
            ->where('movement_class', 'payroll')
            ->sum('amount');

        $totalInternalTransfers = $transactions
            ->where('movement_class', 'internal_transfer')
            ->sum('amount');

        $totalRecordedOutflows =
            $totalExpenses +
            $totalFundOutflows +
            $totalPayroll;

        // -------------------------------------------------
        // Deposits - money coming into the institution
        // -------------------------------------------------

        $depositsQuery = DB::table('deposits')
            ->whereBetween('date', [$startDate, $endDate])
            ->when($selectedOffice, function ($query) use ($selectedOffice) {
                $query->where('office', $selectedOffice);
            });

        $totalDeposits = (float) $depositsQuery->sum('amount');
        $depositCount = (clone $depositsQuery)->count();

        /*
         * Detailed deposit register.
         *
         * The deposits table itself does not store the submitting user,
         * payment method or reference. Those details are stored against
         * the related bank_deposit_logs record.
         */
        $depositTransactions = DB::table('deposits')
            ->leftJoin('offices', 'deposits.office', '=', 'offices.id')
            ->leftJoin('deposit_types', 'deposits.deposit_type', '=', 'deposit_types.id')
            ->leftJoin('bank_deposit_log', 'deposits.id', '=', 'bank_deposit_log.deposit_id')
            ->leftJoin('users', 'bank_deposit_log.user_id', '=', 'users.id')
            ->whereBetween('deposits.date', [$startDate, $endDate])
            ->when($selectedOffice, function ($query) use ($selectedOffice) {
                $query->where('deposits.office', $selectedOffice);
            })
            ->select(
                'deposits.id',
                'deposits.date',
                'deposits.office',
                'deposits.deposit_type',
                'deposits.amount',
                'deposits.status',
                'offices.name as office_name',
                'deposit_types.name as deposit_type_name',
                'bank_deposit_log.deposit_method',
                'bank_deposit_log.reference_number',
                'bank_deposit_log.user_id',
                'users.first_name',
                'users.last_name'
            )
            ->orderByDesc('deposits.date')
            ->orderByDesc('deposits.id')
            ->get();

        // -------------------------------------------------
        // Approval status
        // -------------------------------------------------

        $approvedCount = $transactions
            ->where('status', 'approved')
            ->count();

        $pendingCount = $transactions
            ->where('status', 'pending')
            ->count();

        $rejectedCount = $transactions
            ->whereIn('status', ['rejected', 'declined', 'returned'])
            ->count();

        $otherStatusCount = $transactions->count()
            - $approvedCount
            - $pendingCount
            - $rejectedCount;

        // -------------------------------------------------
        // Evidence checks
        // -------------------------------------------------

        $withEvidence = $transactions
            ->where('evidence', true)
            ->count();

        $withoutEvidence = $transactions
            ->count() - $withEvidence;

        // -------------------------------------------------
        // Spending by category
        // -------------------------------------------------

        $categoryBreakdown = $transactions
            ->whereNotIn('movement_class', ['internal_transfer'])
            ->groupBy('category')
            ->map(function ($items, $category) {
                return [
                    'category' => $category,
                    'amount' => $items->sum('amount'),
                    'count' => $items->count(),
                ];
            })
            ->sortByDesc('amount')
            ->values();

        // -------------------------------------------------
        // Spending by office
        // -------------------------------------------------

        $officeBreakdown = $transactions
            ->whereNotIn('movement_class', ['internal_transfer'])
            ->groupBy('office')
            ->map(function ($items, $office) {
                return [
                    'office' => $office,
                    'amount' => $items->sum('amount'),
                    'count' => $items->count(),
                ];
            })
            ->sortByDesc('amount')
            ->values();

        // -------------------------------------------------
        // Wage bill by branch / office
        // -------------------------------------------------

        // Uses the same approved payroll records and net_pay amounts
        // already included in the dashboard's total wage bill.
        $wageBillBreakdown = $transactions
            ->where('movement_class', 'payroll')
            ->groupBy('office')
            ->map(function ($items, $office) {
                return [
                    'office' => $office,
                    'employee_count' => $items->count(),
                    'amount' => $items->sum('amount'),
                ];
            })
            ->sortByDesc('amount')
            ->values();

        // -------------------------------------------------
        // Spending by transaction type
        // -------------------------------------------------

        $typeBreakdown = collect([
            [
                'label' => 'Expenses',
                'amount' => $totalExpenses,
            ],
            [
                'label' => 'Fund Payments / Other Outflows',
                'amount' => $totalFundOutflows,
            ],
            [
                'label' => 'Payroll',
                'amount' => $totalPayroll,
            ],
            [
                'label' => 'Internal Transfers',
                'amount' => $totalInternalTransfers,
            ],
        ]);

        // -------------------------------------------------
        // Exceptions / items needing attention
        // -------------------------------------------------

        $missingReferences = $transactions
            ->filter(function ($item) {
                return $item['reference'] === 'Not recorded';
            });

        $missingEvidence = $transactions
            ->filter(function ($item) {
                return !$item['evidence'];
            });

        $pendingTransactions = $transactions
            ->filter(function ($item) {
                return strtolower($item['status']) === 'pending';
            });

        // Reconciliation is not represented in the supplied
        // source schemas, so do not report these as reconciled.
        $reconciliationNotVerified = $transactions->count();

        // -------------------------------------------------
        // Monthly trend
        // -------------------------------------------------

        $monthlyTrend = $transactions
            ->whereNotIn('movement_class', ['internal_transfer'])
            ->groupBy(function ($item) {
                return Carbon::parse($item['date'])->format('Y-m');
            })
            ->map(function ($items, $month) {
                return [
                    'month' => $month,
                    'amount' => $items->sum('amount'),
                ];
            })
            ->sortKeys()
            ->values();

        return view('journal.money_movement_dashboard', compact(
            'startDate',
            'endDate',
            'selectedOffice',
            'offices',
            'transactions',
            'totalExpenses',
            'totalFundOutflows',
            'totalPayroll',
            'totalInternalTransfers',
            'totalRecordedOutflows',
            'totalDeposits',
            'depositCount',
            'depositTransactions',
            'approvedCount',
            'pendingCount',
            'rejectedCount',
            'otherStatusCount',
            'withEvidence',
            'withoutEvidence',
            'categoryBreakdown',
            'officeBreakdown',
            'wageBillBreakdown',
            'typeBreakdown',
            'missingReferences',
            'missingEvidence',
            'pendingTransactions',
            'reconciliationNotVerified',
            'monthlyTrend'
        ));
    }
}

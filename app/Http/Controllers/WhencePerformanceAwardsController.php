<?php

namespace App\Http\Controllers;

use App\Models\LoanTransaction;
use App\Models\Office;
use App\Models\User;
use App\Models\Specialist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WhencePerformanceAwardsController extends Controller
{
    public function __construct()
    {
        $this->middleware('sentinel');
    }

    public function index()
    {
        return view('whence_performance_awards.index');
    }

    public function bestPerformingBranch(Request $request)
    {
        $query = LoanTransaction::where('transaction_type', 'repayment')
            ->whereIn('payment_apply_to', ['full_payment', 'part_payment', 'reloan_payment'])
            ->whereNotNull('credit');

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        $branches = $query->select(
            'offices.id',
            'offices.name',
            DB::raw('SUM(loan_transactions.credit) as total_credit'),
            DB::raw('COUNT(loan_transactions.id) as transaction_count')
        )
            ->join('offices', 'loan_transactions.office_id', '=', 'offices.id')
            ->groupBy('offices.id', 'offices.name')
            ->orderByDesc('total_credit')
            ->get();

        return response()->json([
            'title' => 'Best Performing Branch',
            'columns' => ['Branch', 'Total Credit', 'Transaction Count'],
            'data' => $branches->map(function ($branch) {
                return [
                    'branch' => $branch->name,
                    'total_credit' => number_format($branch->total_credit, 2),
                    'transaction_count' => $branch->transaction_count,
                ];
            }),
        ]);
    }

    public function bestPerformingManager(Request $request)
    {
        $query = LoanTransaction::where('transaction_type', 'repayment')
            ->whereIn('payment_apply_to', ['full_payment', 'part_payment', 'reloan_payment'])
            ->whereNotNull('credit')
            ->join('offices', 'loan_transactions.office_id', '=', 'offices.id')
            ->join('users', 'offices.manager_id', '=', 'users.id')
            ->join('role_users', 'users.id', '=', 'role_users.user_id')
            ->where('role_users.role_id', 4);

        if ($request->filled('date_from')) {
            $query->where('loan_transactions.date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('loan_transactions.date', '<=', $request->date_to);
        }

        $managers = $query->select(
            'offices.id as branch_id',
            'offices.name as branch_name',
            'users.id as manager_id',
            DB::raw('CONCAT(users.first_name, " ", users.last_name) as manager_name'),
            DB::raw('SUM(loan_transactions.credit) as total_credit'),
            DB::raw('COUNT(loan_transactions.id) as transaction_count')
        )
            ->groupBy('offices.id', 'offices.name', 'users.id', 'users.first_name', 'users.last_name')
            ->orderByDesc('total_credit')
            ->get();

        return response()->json([
            'title' => 'Best Performing Manager',
            'columns' => ['Branch', 'Manager', 'Total Credit', 'Transaction Count'],
            'data' => $managers->map(function ($manager) {
                return [
                    'branch' => $manager->branch_name,
                    'manager' => $manager->manager_name,
                    'total_credit' => number_format($manager->total_credit, 2),
                    'transaction_count' => $manager->transaction_count,
                ];
            }),
        ]);
    }

    public function bestPerformingLoanOfficer(Request $request)
    {
        $query = LoanTransaction::where('transaction_type', 'repayment')
            ->whereIn('payment_apply_to', ['full_payment', 'part_payment', 'reloan_payment'])
            ->whereNotNull('credit')
            ->join('users', 'loan_transactions.created_by_id', '=', 'users.id');

        if ($request->filled('date_from')) {
            $query->where('loan_transactions.date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('loan_transactions.date', '<=', $request->date_to);
        }

        $officers = $query->select(
            'users.id',
            DB::raw('CONCAT(users.first_name, " ", users.last_name) as officer_name'),
            'offices.name as branch_name',
            DB::raw('SUM(loan_transactions.credit) as total_credit'),
            DB::raw('COUNT(loan_transactions.id) as transaction_count')
        )
            ->leftJoin('offices', 'users.office_id', '=', 'offices.id')
            ->groupBy('users.id', 'users.first_name', 'users.last_name', 'offices.name')
            ->orderByDesc('total_credit')
            ->get();

        return response()->json([
            'title' => 'Best Performing Loan Officer',
            'columns' => ['Loan Officer', 'Branch', 'Total Credit', 'Transaction Count'],
            'data' => $officers->map(function ($officer) {
                return [
                    'officer' => $officer->officer_name,
                    'branch' => $officer->branch_name ?? 'N/A',
                    'total_credit' => number_format($officer->total_credit, 2),
                    'transaction_count' => $officer->transaction_count,
                ];
            }),
        ]);
    }

    public function bestPerformingRecoveryRepresentative(Request $request)
    {
        $specialistIds = Specialist::where('is_active', true)->pluck('user_id')->toArray();

        $query = LoanTransaction::where('transaction_type', 'repayment')
            ->whereIn('payment_apply_to', ['full_payment', 'part_payment', 'reloan_payment'])
            ->whereNotNull('credit')
            ->whereIn('created_by_id', $specialistIds)
            ->join('users', 'loan_transactions.created_by_id', '=', 'users.id');

        if ($request->filled('date_from')) {
            $query->where('loan_transactions.date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('loan_transactions.date', '<=', $request->date_to);
        }

        $specialists = $query->select(
            'users.id',
            DB::raw('CONCAT(users.first_name, " ", users.last_name) as specialist_name'),
            'offices.name as branch_name',
            DB::raw('SUM(loan_transactions.credit) as total_credit'),
            DB::raw('COUNT(loan_transactions.id) as transaction_count')
        )
            ->leftJoin('offices', 'users.office_id', '=', 'offices.id')
            ->groupBy('users.id', 'users.first_name', 'users.last_name', 'offices.name')
            ->orderByDesc('total_credit')
            ->get();

        return response()->json([
            'title' => 'Best Performing Recoveries Representative',
            'columns' => ['Recoveries Representative', 'Branch', 'Total Credit', 'Transaction Count'],
            'data' => $specialists->map(function ($specialist) {
                return [
                    'specialist' => $specialist->specialist_name,
                    'branch' => $specialist->branch_name ?? 'N/A',
                    'total_credit' => number_format($specialist->total_credit, 2),
                    'transaction_count' => $specialist->transaction_count,
                ];
            }),
        ]);
    }
}
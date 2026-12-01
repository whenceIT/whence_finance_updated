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


        // -------------------------------------------------
        // Comparative analytics: equivalent period one month earlier
        // -------------------------------------------------
        $comparisonStartDate = Carbon::parse($startDate)->subMonthNoOverflow()->toDateString();
        $comparisonEndDate = Carbon::parse($endDate)->subMonthNoOverflow()->toDateString();

        // Rebuild the same transaction population for the comparison period.
        // Keep source-specific status rules identical to the current dashboard.
        $previousTransactions = collect();

        $previousExpenses = DB::table('expenses')
            ->leftJoin('offices', 'expenses.office_id', '=', 'offices.id')
            ->whereBetween('expenses.date', [$comparisonStartDate, $comparisonEndDate])
            ->when($selectedOffice, function ($query) use ($selectedOffice) {
                $query->where('expenses.office_id', $selectedOffice);
            })
            ->select(
                'expenses.id', 'expenses.office_id', 'expenses.name',
                'expenses.amount', 'expenses.status', 'expenses.expense_type',
                'expenses.proof_of_payment', 'expenses.files',
                'expenses.reference_number', 'offices.name as office_name'
            )->get();

        foreach ($previousExpenses as $item) {
            $previousTransactions->push([
                'source' => 'Expense',
                'office' => $item->office_name ?? 'Unknown Office',
                'category' => $item->expense_type ?? 'General Expense',
                'amount' => (float) $item->amount,
                'status' => $item->status,
                'reference' => $item->reference_number ?? 'Not recorded',
                'evidence' => !empty($item->proof_of_payment) || !empty($item->files),
                'movement_class' => 'expense',
            ]);
        }

        $previousFundMovements = DB::table('fund_movements')
            ->leftJoin('offices', 'fund_movements.office_id', '=', 'offices.id')
            ->whereBetween('fund_movements.transaction_date', [$comparisonStartDate, $comparisonEndDate])
            ->when($selectedOffice, function ($query) use ($selectedOffice) {
                $query->where('fund_movements.office_id', $selectedOffice);
            })
            ->select(
                'fund_movements.movement_type', 'fund_movements.expense_category',
                'fund_movements.title', 'fund_movements.description',
                'fund_movements.amount', 'fund_movements.status',
                'fund_movements.reference_no', 'fund_movements.attachment',
                'offices.name as office_name'
            )->get();

        foreach ($previousFundMovements as $item) {
            $isTransfer = strtolower($item->movement_type ?? '') === 'transfer';
            $previousTransactions->push([
                'source' => 'Fund Movement',
                'office' => $item->office_name ?? 'Unknown Office',
                'category' => $item->expense_category ?: ucfirst(str_replace('_', ' ', $item->movement_type ?? 'Other')),
                'amount' => (float) $item->amount,
                'status' => $item->status ?? 'pending',
                'reference' => $item->reference_no ?: 'Not recorded',
                'evidence' => !empty($item->attachment),
                'movement_class' => $isTransfer ? 'internal_transfer' : 'fund_outflow',
            ]);
        }

        $previousWageBills = DB::table('wage_bill')
            ->leftJoin('offices', 'wage_bill.branch_id', '=', 'offices.id')
            ->whereBetween('wage_bill.cycle_start', [$comparisonStartDate, $comparisonEndDate])
            ->where('wage_bill.status', 'approved')
            ->when($selectedOffice, function ($query) use ($selectedOffice) {
                $query->where('wage_bill.branch_id', $selectedOffice);
            })
            ->select('wage_bill.branch_id', 'wage_bill.net_pay', 'offices.name as office_name')
            ->get();

        foreach ($previousWageBills as $item) {
            $previousTransactions->push([
                'source' => 'Branch Payroll',
                'office' => $item->office_name ?? 'Unknown Branch',
                'category' => 'Payroll',
                'amount' => (float) $item->net_pay,
                'status' => 'draft',
                'reference' => 'Not recorded',
                'evidence' => false,
                'movement_class' => 'payroll',
            ]);
        }

        if (!$selectedOffice || (int) $selectedOffice === 67) {
            $previousDepartmentalBills = DB::table('departmental_wage_bills')
                ->whereBetween('cycle_start', [$comparisonStartDate, $comparisonEndDate])
                ->where('status', 'approved')
                ->get();

            foreach ($previousDepartmentalBills as $item) {
                $previousTransactions->push([
                    'source' => 'Departmental Payroll',
                    'office' => 'Departmental',
                    'category' => 'Payroll',
                    'amount' => (float) $item->net_pay,
                    'status' => $item->status,
                    'reference' => 'Not recorded',
                    'evidence' => false,
                    'movement_class' => 'payroll',
                ]);
            }
        }

        $previousDepositQuery = DB::table('deposits')
            ->whereBetween('date', [$comparisonStartDate, $comparisonEndDate])
            ->when($selectedOffice, function ($query) use ($selectedOffice) {
                $query->where('office', $selectedOffice);
            });

        $previousTotalDeposits = (float) (clone $previousDepositQuery)->sum('amount');
        $previousDepositCount = (clone $previousDepositQuery)->count();

        $previousTotalExpenses = $previousTransactions->where('movement_class', 'expense')->sum('amount');
        $previousTotalFundOutflows = $previousTransactions->where('movement_class', 'fund_outflow')->sum('amount');
        $previousTotalPayroll = $previousTransactions->where('movement_class', 'payroll')->sum('amount');
        $previousTotalInternalTransfers = $previousTransactions->where('movement_class', 'internal_transfer')->sum('amount');
        $previousTotalRecordedOutflows = $previousTotalExpenses + $previousTotalFundOutflows + $previousTotalPayroll;

        $previousApprovedCount = $previousTransactions->where('status', 'approved')->count();
        $previousPendingCount = $previousTransactions->filter(function ($item) {
            return strtolower((string) $item['status']) === 'pending';
        })->count();
        $previousRejectedCount = $previousTransactions->filter(function ($item) {
            return in_array(strtolower((string) $item['status']), ['rejected', 'declined', 'returned']);
        })->count();
        $previousOtherStatusCount = $previousTransactions->count()
            - $previousApprovedCount - $previousPendingCount - $previousRejectedCount;

        $previousWithEvidence = $previousTransactions->where('evidence', true)->count();
        $previousWithoutEvidence = $previousTransactions->count() - $previousWithEvidence;
        $previousMissingReferences = $previousTransactions->filter(function ($item) {
            return $item['reference'] === 'Not recorded';
        })->count();
        $previousMissingEvidence = $previousWithoutEvidence;
        $previousReconciliationNotVerified = $previousTransactions->count();

        $previousEvidencePercentage = $previousTransactions->count() > 0
            ? ($previousWithEvidence / $previousTransactions->count()) * 100
            : 0;
        $currentEvidencePercentage = $transactions->count() > 0
            ? ($withEvidence / $transactions->count()) * 100
            : 0;

        // Comparison helper returns both absolute and percentage movement.
        $makeComparison = function ($current, $previous) {
            $current = (float) $current;
            $previous = (float) $previous;
            $delta = $current - $previous;

            return [
                'current' => $current,
                'previous' => $previous,
                'delta' => $delta,
                'percent' => $previous != 0 ? ($delta / abs($previous)) * 100 : null,
                'direction' => $delta > 0 ? 'up' : ($delta < 0 ? 'down' : 'same'),
            ];
        };

        $netRecordedMovement = $totalRecordedOutflows - $totalDeposits;
        $previousNetRecordedMovement = $previousTotalRecordedOutflows - $previousTotalDeposits;

        $comparisonMetrics = [
            'netRecordedMovement' => $makeComparison($netRecordedMovement, $previousNetRecordedMovement),
            'totalRecordedOutflows' => $makeComparison($totalRecordedOutflows, $previousTotalRecordedOutflows),
            'totalDeposits' => $makeComparison($totalDeposits, $previousTotalDeposits),
            'totalInternalTransfers' => $makeComparison($totalInternalTransfers, $previousTotalInternalTransfers),
            'totalPayroll' => $makeComparison($totalPayroll, $previousTotalPayroll),
            'totalTransactions' => $makeComparison($transactions->count(), $previousTransactions->count()),
            'depositCount' => $makeComparison($depositCount, $previousDepositCount),
            'totalExpenses' => $makeComparison($totalExpenses, $previousTotalExpenses),
            'totalFundOutflows' => $makeComparison($totalFundOutflows, $previousTotalFundOutflows),
            'approvedCount' => $makeComparison($approvedCount, $previousApprovedCount),
            'pendingCount' => $makeComparison($pendingCount, $previousPendingCount),
            'rejectedCount' => $makeComparison($rejectedCount, $previousRejectedCount),
            'otherStatusCount' => $makeComparison($otherStatusCount, $previousOtherStatusCount),
            'missingReferences' => $makeComparison($missingReferences->count(), $previousMissingReferences),
            'withoutEvidence' => $makeComparison($withoutEvidence, $previousMissingEvidence),
            'reconciliationNotVerified' => $makeComparison($reconciliationNotVerified, $previousReconciliationNotVerified),
            'withEvidence' => $makeComparison($withEvidence, $previousWithEvidence),
            'evidencePercentage' => $makeComparison($currentEvidencePercentage, $previousEvidencePercentage),
        ];

        // Match breakdown rows by their labels so new categories/offices are included.
        $buildBreakdownComparison = function ($currentRows, $previousRows, $labelKey, $amountKey, $countKey = null) use ($makeComparison) {
            $currentMap = collect($currentRows)->keyBy($labelKey);
            $previousMap = collect($previousRows)->keyBy($labelKey);
            $labels = $currentMap->keys()->merge($previousMap->keys())->unique()->values();

            return $labels->map(function ($label) use ($currentMap, $previousMap, $labelKey, $amountKey, $countKey, $makeComparison) {
                $current = $currentMap->get($label, []);
                $previous = $previousMap->get($label, []);
                $row = [
                    $labelKey => $label,
                    'current_amount' => (float) ($current[$amountKey] ?? 0),
                    'previous_amount' => (float) ($previous[$amountKey] ?? 0),
                    'amount' => $makeComparison($current[$amountKey] ?? 0, $previous[$amountKey] ?? 0),
                ];
                if ($countKey) {
                    $row['current_count'] = (float) ($current[$countKey] ?? 0);
                    $row['previous_count'] = (float) ($previous[$countKey] ?? 0);
                    $row[$countKey] = $makeComparison($current[$countKey] ?? 0, $previous[$countKey] ?? 0);
                }
                return $row;
            })->sortByDesc(function ($row) {
                return abs($row['amount']['delta']);
            })->values();
        };

        $previousCategoryBreakdown = $previousTransactions
            ->whereNotIn('movement_class', ['internal_transfer'])
            ->groupBy('category')
            ->map(function ($items, $category) {
                return ['category' => $category, 'amount' => $items->sum('amount'), 'count' => $items->count()];
            })->values();

        $previousOfficeBreakdown = $previousTransactions
            ->whereNotIn('movement_class', ['internal_transfer'])
            ->groupBy('office')
            ->map(function ($items, $office) {
                return ['office' => $office, 'amount' => $items->sum('amount'), 'count' => $items->count()];
            })->values();

        $previousWageBillBreakdown = $previousTransactions
            ->where('movement_class', 'payroll')
            ->groupBy('office')
            ->map(function ($items, $office) {
                return ['office' => $office, 'amount' => $items->sum('amount'), 'employee_count' => $items->count()];
            })->values();

        $comparisonBreakdowns = [
            'categories' => $buildBreakdownComparison($categoryBreakdown->toArray(), $previousCategoryBreakdown->toArray(), 'category', 'amount', 'count'),
            'offices' => $buildBreakdownComparison($officeBreakdown->toArray(), $previousOfficeBreakdown->toArray(), 'office', 'amount', 'count'),
            'wageBillOffices' => $buildBreakdownComparison($wageBillBreakdown->toArray(), $previousWageBillBreakdown->toArray(), 'office', 'amount', 'employee_count'),
            'types' => collect([
                ['label' => 'Expenses', 'amount' => $totalExpenses],
                ['label' => 'Fund Payments / Other Outflows', 'amount' => $totalFundOutflows],
                ['label' => 'Payroll', 'amount' => $totalPayroll],
                ['label' => 'Internal Transfers', 'amount' => $totalInternalTransfers],
            ])->map(function ($row) use ($previousTotalExpenses, $previousTotalFundOutflows, $previousTotalPayroll, $previousTotalInternalTransfers, $makeComparison) {
                $previous = [
                    'Expenses' => $previousTotalExpenses,
                    'Fund Payments / Other Outflows' => $previousTotalFundOutflows,
                    'Payroll' => $previousTotalPayroll,
                    'Internal Transfers' => $previousTotalInternalTransfers,
                ][$row['label']];
                return [
                    'label' => $row['label'],
                    'current_amount' => (float) $row['amount'],
                    'amount' => $makeComparison($row['amount'], $previous),
                ];
            }),
        ];

        $comparisonBreakdowns['types'] = $comparisonBreakdowns['types']->map(function ($row) use ($totalRecordedOutflows, $previousTotalRecordedOutflows) {
            $row['current_percentage'] = $totalRecordedOutflows > 0
                ? ($row['current_amount'] / $totalRecordedOutflows) * 100
                : 0;
            $row['previous_percentage'] = $previousTotalRecordedOutflows > 0
                ? ($row['amount']['previous'] / $previousTotalRecordedOutflows) * 100
                : 0;
            $row['percentage_point_change'] = $row['current_percentage'] - $row['previous_percentage'];
            return $row;
        });

        // Management commentary highlights the largest observed drivers.
        // These are contributing movements, not proof of the underlying cause.
        $largestCategoryMovement = $comparisonBreakdowns['categories']->first();
        $largestOfficeMovement = $comparisonBreakdowns['offices']->first();
        $largestTypeMovement = $comparisonBreakdowns['types']->sortByDesc(function ($row) {
            return abs($row['amount']['delta']);
        })->first();

        $comparisonInsights = [];
        if (abs($netRecordedMovement - $previousNetRecordedMovement) > 0.009) {
            $comparisonInsights[] = 'Net recorded outflow '
                . ($netRecordedMovement > $previousNetRecordedMovement ? 'increased' : 'decreased')
                . ' by K' . number_format(abs($netRecordedMovement - $previousNetRecordedMovement), 2)
                . ' compared with the equivalent period.';
        }
        if ($largestTypeMovement && abs($largestTypeMovement['amount']['delta']) > 0.009) {
            $comparisonInsights[] = $largestTypeMovement['label'] . ' had the largest change by transaction type, moving by K'
                . number_format(abs($largestTypeMovement['amount']['delta']), 2)
                . ($largestTypeMovement['amount']['delta'] > 0 ? ' higher' : ' lower') . ' than the comparison period.';
        }
        if ($largestCategoryMovement && abs($largestCategoryMovement['amount']['delta']) > 0.009) {
            $comparisonInsights[] = 'The largest category movement was ' . $largestCategoryMovement['category']
                . ', changing by K' . number_format(abs($largestCategoryMovement['amount']['delta']), 2)
                . ($largestCategoryMovement['amount']['delta'] > 0 ? ' higher' : ' lower') . '.';
        }
        if ($largestOfficeMovement && abs($largestOfficeMovement['amount']['delta']) > 0.009) {
            $comparisonInsights[] = $largestOfficeMovement['office'] . ' had the largest office-level movement, changing by K'
                . number_format(abs($largestOfficeMovement['amount']['delta']), 2)
                . ($largestOfficeMovement['amount']['delta'] > 0 ? ' higher' : ' lower') . '.';
        }

        $comparisonPeriodLabel = Carbon::parse($comparisonStartDate)->format('d M Y')
            . ' – ' . Carbon::parse($comparisonEndDate)->format('d M Y');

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
            'monthlyTrend',
            'comparisonStartDate',
            'comparisonEndDate',
            'comparisonPeriodLabel',
            'netRecordedMovement',
            'comparisonMetrics',
            'comparisonBreakdowns',
            'comparisonInsights'
        ));
    }
}

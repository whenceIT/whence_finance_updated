<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\BankDepositLog;
use App\Models\SetupDebtTransaction;
use App\Models\Deadline;
use App\Models\Deposit;
use App\Models\Expense;
use App\Models\Office;
use App\Models\Loan;
use App\Models\Blockage;
use App\Models\OfficeBlockingHistory;
use App\Models\BranchLockout;
use App\Services\LockService;
use Sentinel;

class RiskDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('sentinel');
    }

    public function index(Request $request)
    {
        $today = now()->toDateString();
        
        // Get today's collected setup debt
        $collectedSetupDebtToday = SetupDebtTransaction::whereDate('created_at', $today)
            ->sum('amount');
            
        // Get today's collected building (deposit_type = 3)
        $collectedBuildingToday = Deposit::join('bank_deposit_log', 'deposits.id', '=', 'bank_deposit_log.deposit_id')
            ->where('deposits.deposit_type', 3)
            ->whereDate('bank_deposit_log.created_date', $today)
            ->sum('deposits.amount');
            
        // Get today's collected statutory (deposit_type = 5)
        $collectedStatutoryToday = Deposit::join('bank_deposit_log', 'deposits.id', '=', 'bank_deposit_log.deposit_id')
            ->where('deposits.deposit_type', 5)
            ->whereDate('bank_deposit_log.created_date', $today)
            ->sum('deposits.amount');
            
        // Get today's collected administration (deposit_type = 1)
        $collectedAdminToday = Deposit::join('bank_deposit_log', 'deposits.id', '=', 'bank_deposit_log.deposit_id')
            ->where('deposits.deposit_type', 1)
            ->whereDate('bank_deposit_log.created_date', $today)
            ->sum('deposits.amount');

        $lateDisbursementsThisWeek = Loan::where('created_at', '>=', now()->startOfWeek())
            ->where('created_at', '<=', now()->subHour())
            ->whereNotIn('status', ['disbursed', 'closed'])
            ->count();

        $totalBlocked = Blockage::count();

        // Blocking rate: 48 ÷ sum(blocked_count) × 100
        $totalBlockedCount = OfficeBlockingHistory::sum('blocked_count');
        $blockingRate = $totalBlockedCount > 0
            ? round((48 / $totalBlockedCount) * 100, 1)
            : 0;
            
        // Get deadlines for countdown
        $buildingDeadline = Deadline::where('name', 'Building & Infrastructure fee deposits')->first();
        $adminDeadline = Deadline::where('name', 'Administration Department fee deposit')->first();
        $statutoryDeadline = Deadline::where('name', 'Statutory payments deposits')->first();
        $debtSetupDeadline = Deadline::where('name', 'Debt Setup Cost')->first();

        // Pending approvals counts
        $pendingDepositApprovals = Deposit::withoutGlobalScope('approved')->whereNull('status')
            ->whereHas('bankDepositLog')
            ->count();

        $pendingExpenseApprovals = Expense::where(function($q) {
                $q->where('status', '!=', 'approved')->orWhereNull('status');
            })->count();
            
        $user = Sentinel::getUser();

        $offices = Office::orderBy('name')->get(['id', 'name']);

        return view('risk.dashboard', compact(
            'collectedSetupDebtToday',
            'collectedBuildingToday',
            'collectedStatutoryToday',
            'collectedAdminToday',
            'pendingDepositApprovals',
            'pendingExpenseApprovals',
            'lateDisbursementsThisWeek',
            'totalBlocked',
            'blockingRate',
            'totalBlockedCount',
            'buildingDeadline',
            'adminDeadline',
            'statutoryDeadline',
            'debtSetupDeadline',
            'user',
            'offices'
        ));
    }

    /**
     * Return cash balances for every branch that has a withinhere_wallet_id,
     * fetched live from the WithinHere branch_ledger API.
     */
    public function branchCashBalances(Request $request)
    {
        $offices = Office::select('id', 'name', 'withinhere_wallet_id')
            ->whereNotNull('withinhere_wallet_id')
            ->where('withinhere_wallet_id', '!=', '')
            ->get();

        $startDate = '2025-01-01';
        $endDate   = now()->format('Y-m-d');

        $results = [];

        foreach ($offices as $office) {
            $cashBalance = null;
            $error       = null;

            try {
                $response = Http::timeout(60)
                    ->post(
                        'https://withinheremobileapi.com/api/v1/lmsuser/branch_ledger',
                        [
                            'wallet_id'  => $office->withinhere_wallet_id,
                            'start_date' => $startDate,
                            'end_date'   => $endDate,
                        ]
                    );

                if ($response->successful()) {
                    $data        = $response->json();
                    $cashBalance = $data['user']['cash_balance'] ?? null;
                } else {
                    $error = 'API error (' . $response->status() . ')';
                }
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }

            $results[] = [
                'office_id'   => $office->id,
                'office_name' => $office->name,
                'wallet_id'   => $office->withinhere_wallet_id,
                'balance'     => $cashBalance,
                'error'       => $error,
            ];
        }

        return response()->json([
            'success' => true,
            'offices' => $results,
        ]);
    }

    /**
     * Return late disbursement loans grouped by province -> office
     * for modal display
     */
    public function lateDisbursementsDetail(Request $request)
    {
        $loans = Loan::with([
            'client' => fn($q) => $q->select('id', 'first_name', 'last_name', 'mobile', 'office_id'),
            'loan_officer' => fn($q) => $q->select('id', 'first_name', 'last_name', 'phone', 'email'),
            'office' => fn($q) => $q->select('id', 'name', 'province_id', 'district_id'),
            'office.province' => fn($q) => $q->select('id', 'name'),
            'office.district' => fn($q) => $q->select('id', 'name'),
        ])
            ->where('created_at', '>=', now()->startOfWeek())
            ->where('created_at', '<=', now()->subHour())
            ->whereNotIn('status', ['disbursed', 'closed'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group by province -> office
        $grouped = $loans->groupBy(function ($loan) {
            return $loan->office->province->name ?? 'Unknown Province';
        })->map(function ($provinceLoans) {
            return $provinceLoans->groupBy(function ($loan) {
                return $loan->office->name ?? 'Unknown Office';
            })->map(function ($officeLoans) {
                return $officeLoans->map(function ($loan) {
                    return [
                        'id' => $loan->id,
                        'account_number' => $loan->account_number,
                        'external_id' => $loan->external_id,
                        'principal' => $loan->principal,
                        'status' => $loan->status,
                        'created_at' => $loan->created_at?->format('Y-m-d H:i'),
                        'client' => $loan->client ? [
                            'id' => $loan->client->id,
                            'name' => trim(($loan->client->first_name ?? '') . ' ' . ($loan->client->last_name ?? '')),
                            'phone' => $loan->client->mobile,
                        ] : null,
                        'loan_officer' => $loan->loan_officer ? [
                            'id' => $loan->loan_officer->id,
                            'name' => trim(($loan->loan_officer->first_name ?? '') . ' ' . ($loan->loan_officer->last_name ?? '')),
                            'phone' => $loan->loan_officer->phone,
                            'email' => $loan->loan_officer->email,
                        ] : null,
                    ];
                })->values();
            });
        });

        return response()->json([
            'success' => true,
            'data' => $grouped,
        ]);
    }

    /**
     * Return office blocking history ordered by blocked_count desc for modal display
     */
    public function blockingHistoryDetail(Request $request)
    {
        $histories = OfficeBlockingHistory::with(['office' => fn($q) => $q->select('id', 'name')])
            ->orderByDesc('blocked_count')
            ->get()
            ->map(function ($row) {
                return [
                    'id'             => $row->id,
                    'office'         => $row->office ? ['id' => $row->office->id, 'name' => $row->office->name] : null,
                    'blocked_count'  => $row->blocked_count,
                    'reason'         => $row->reason,
                    'last_blocked_at'=> $row->last_blocked_at?->toDateTimeString(),
                ];
            });

        $totalCount = $histories->sum('blocked_count');

        return response()->json([
            'success' => true,
            'data'    => $histories,
            'total_blocked_count' => $totalCount,
        ]);
    }

    /**
     * Return blockages for modal display
     */
    public function blockagesDetail(Request $request)
    {
        $blockages = Blockage::with(['office' => fn($q) => $q->select('id', 'name')])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($blockage) {
                return [
                    'id' => $blockage->id,
                    'office' => $blockage->office ? [
                        'id' => $blockage->office->id,
                        'name' => $blockage->office->name,
                    ] : null,
                    'reason' => $blockage->reason,
                    'created_at' => $blockage->created_at?->toDateTimeString(),
                    'time_to_unlock' => $blockage->time_to_unlock?->toDateTimeString(),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $blockages,
        ]);
    }

    /**
     * Get currently locked branches for late approvals
     */
    public function getLateApprovals(Request $request)
    {
        $validated = $request->validate([
            'month' => 'nullable|date_format:Y-m',
        ]);

        $lockService = app(LockService::class);
        return response()->json($lockService->getLateApprovalsForRiskDashboard($validated['month'] ?? null));
    }

    /**
     * Unlock a branch from late approval lockout
     */
    public function unlockLateApproval(Request $request, $id)
    {
        $user = Sentinel::getUser();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $lockService = app(LockService::class);
        $lockout = $lockService->unlockBranch($id, $user->id);

        if (!$lockout) {
            return response()->json([
                'success' => false,
                'message' => 'Lockout not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $lockout,
            'message' => 'Branch unlocked successfully'
        ]);
    }

    /**
     * Get late approvals history for a specific month
     */
    public function getLateApprovalsHistory(Request $request)
    {
        $month = $request->get('month');
        $lockService = app(LockService::class);
        return response()->json($lockService->getLateApprovalsHistory($month));
    }

    /**
     * Record a payment toward a branch lockout's penalty (amount_paid).
     */
    public function recordLateApprovalPayment(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = Sentinel::getUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
        }

        $lockout = BranchLockout::find($id);
        if (!$lockout) {
            return response()->json(['success' => false, 'message' => 'Lockout not found'], 404);
        }

        $lockout->increment('amount_paid', $request->amount);

        // Optionally create a trail entry recording the payment
        $lockout->trails()->create([
            'lockedout_count' => 0,
            'penalty_charged' => 0,
            'status' => 'paid',
            'reason' => 'Payment recorded: ' . $request->amount . ($request->notes ? ' — ' . $request->notes : ''),
        ]);

        $lockout->refresh();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $lockout->id,
                'amount_paid' => (float) $lockout->amount_paid,
                'outstanding_balance' => (float) $lockout->outstanding_balance,
            ],
            'message' => 'Payment recorded successfully',
        ]);
    }

    /**
     * Get all branches with pending approvals today
     */
    public function getTodayPendingApprovals(Request $request)
    {
        $lockService = app(LockService::class);

        $offices = Office::orderBy('name')->get();

        $branchesWithPending = [];

        foreach ($offices as $office) {
            $status = $lockService->getLateApprovalStatusForOffice($office->id);

            if ($status['has_pending']) {
                $branchesWithPending[] = [
                    'office_id'    => $office->id,
                    'office_name'  => $office->name,
                    'office_code'  => $office->code ?? '',
                    'has_pending'  => $status['has_pending'],
                    'pending_pages'=> $status['pending_pages'],
                    'total_count'  => $status['total_count'],
                    'is_locked'    => $status['is_locked'],
                    'lockout_id'   => $status['lockout_id'] ?? null,
                    'lockout_count'=> $status['lockout_count'] ?? 0,
                    'penalty_amount'=> $status['penalty_amount'] ?? 0,
                ];
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'branches' => $branchesWithPending,
                'summary'  => [
                    'total_branches_pending' => count($branchesWithPending),
                    'total_pending_items'    => array_sum(array_column($branchesWithPending, 'total_count')),
                ],
            ],
        ]);
    }

    /**
     * Manually trigger a lockout for a branch
     */
    public function manualLockBranch(Request $request, $officeId)
    {
        $user = Sentinel::getUser();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $validated = $request->validate([
            'month' => 'nullable|date_format:Y-m',
        ]);

        $office = Office::find($officeId);
        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'Office not found'
            ], 404);
        }

        $lockService = app(LockService::class);
        $lockout = $lockService->recordLockout($officeId, $validated['month'] ?? null);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $lockout->id,
                'office_id' => $lockout->office_id,
                'lockout_count' => $lockout->lockout_count,
                'penalty_amount' => (float) $lockout->penalty_amount,
                'locked_at' => $lockout->locked_at ? $lockout->locked_at->format('Y-m-d H:i:s') : null,
            ],
            'message' => 'Branch locked successfully'
        ]);
    }
}
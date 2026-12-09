<?php

namespace App\Services;

use App\Models\BranchLockout;
use App\Models\BranchLockoutTrail;
use App\Models\Deposit;
use App\Models\Blockage;
use App\Models\LoanTransactionUnapproved;
use App\Models\LoanTransactionsPending;
use App\Models\WaiverTransactionUnapproved;
use App\Models\ChargeTransactionUnapproved;
use App\Models\LoanTopUp;
use App\Models\ClientAppLoanApplications;
use App\Models\ClientAppReloansPending;
use App\Models\Client;
use App\Models\Office;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\DB;

class LockService
{
    public function fire_building_functions()
    {
        // placeholder for building-related functions
    }

    public function late_approval_monitor()
    {
        $user = Sentinel::getUser();
        
        if (!$user) {
            return [
                'has_pending' => false,
                'pending_pages' => [],
                'message' => 'User not authenticated'
            ];
        }

        $officeId = $user->office_id ?? null;
        $role = $user->roles->first();
        $roleId = $role ? $role->id : null;
        
        $userRole = \App\Models\UserRole::where('user_id', $user->id)->first();
        $roleIdFromUserRole = $userRole ? $userRole->role_id : null;

        if (!$officeId || ($roleIdFromUserRole != '4' && $roleId != '4')) {
            return [
                'has_pending' => false,
                'pending_pages' => [],
                'message' => 'Not a branch manager or no office assigned'
            ];
        }

        $today = now()->format('Y-m-d');
        $pendingPages = [];

        $transactionApprovals = LoanTransactionUnapproved::where('office_id', $officeId)
            ->whereDate('created_at', $today)
            ->count();
        if ($transactionApprovals > 0) {
            $pendingPages[] = [
                'name' => 'Repayment Transaction Approvals',
                'url' => '/loan/transaction_approvals',
                'count' => $transactionApprovals
            ];
        }

        $topUpApprovals = LoanTopUp::where('status', 'pending')
            ->where('office_id', $officeId)
            ->whereDate('date', $today)
            ->count();
        if ($topUpApprovals > 0) {
            $pendingPages[] = [
                'name' => 'Top Up Approvals',
                'url' => '/advance/top_up_approvals',
                'count' => $topUpApprovals
            ];
        }

        // $pendingClientApps = ClientAppLoanApplications::where('status', 'pending')->where('branch', $officeId)->count();
        // if ($pendingClientApps > 0) {
        //     $pendingPages[] = [
        //         'name' => 'Client App Loan Applications',
        //         'url' => '/loan/pending_client_app_applications',
        //         'count' => $pendingClientApps
        //     ];
        // }

        $managersPending = \App\Models\Loan::where('status','pending')
            ->where('office_id', $officeId)
            ->where('loan_product_id', 2)
            ->whereDate('created_at', $today)
            ->count();
        if ($managersPending > 0) {
            $pendingPages[] = [
                'name' => 'Loans Pending Approval',
                'url' => '/loan/managers_pending_approval',
                'count' => $managersPending
            ];
        }

        // $pendingClientAppReloans = ClientAppReloansPending::where('office_id', $officeId)->count();
        // if ($pendingClientAppReloans > 0) {
        //     $pendingPages[] = [
        //         'name' => 'Pending Client App Reloans',
        //         'url' => '/loan/pending_client_app_reloans',
        //         'count' => $pendingClientAppReloans
        //     ];
        // }

        $reloanApprovals = LoanTransactionsPending::where('office_id', $officeId)
            ->whereDate('created_at', $today)
            ->count();
        if ($reloanApprovals > 0) {
            $pendingPages[] = [
                'name' => 'Reloan Approvals',
                'url' => '/loan/reloan_approvals',
                'count' => $reloanApprovals
            ];
        }

        $waiverApprovals = WaiverTransactionUnapproved::where('status', 'pending')
            ->where('office_id', $officeId)
            ->whereDate('created_at', $today)
            ->count();
        if ($waiverApprovals > 0) {
            $pendingPages[] = [
                'name' => 'Waiver Approvals',
                'url' => '/loan/waiver_approvals',
                'count' => $waiverApprovals
            ];
        }

        // $chargeApprovals = ChargeTransactionUnapproved::where('status', 'pending')->where('office_id', $officeId)->count();
        // if ($chargeApprovals > 0) {
        //     $pendingPages[] = [
        //         'name' => 'Charge Approvals',
        //         'url' => '/loan/charge_approvals',
        //         'count' => $chargeApprovals
        //     ];
        // }

        // $pendingClients = Client::where('status', 'pending')->where('office_id', $officeId)->count();
        // if ($pendingClients > 0) {
        //     $pendingPages[] = [
        //         'name' => 'Clients Pending Approval',
        //         'url' => '/client/managers_pending_approval',
        //         'count' => $pendingClients
        //     ];
        // }

        // Check for active lockout in database (locked today)
        $today = now()->format('Y-m-d');
        $activeLockout = BranchLockout::where('office_id', $officeId)
            ->whereNotNull('locked_at')
            ->first();

        return [
            'has_pending' => count($pendingPages) > 0,
            'pending_pages' => $pendingPages,
            'total_count' => array_sum(array_column($pendingPages, 'count')),
            'office_id' => $officeId,
            'is_locked' => $activeLockout !== null,
            'lockout_id' => $activeLockout?->id,
            'lockout_count' => $activeLockout?->lockout_count ?? 0,
            'penalty_amount' => $activeLockout?->penalty_amount ?? 0,
        ];
    }

    public function getLateApprovalStatusForOffice($officeId)
    {
        $today = now()->format('Y-m-d');
        $pendingPages = [];

        $transactionApprovals = LoanTransactionUnapproved::where('office_id', $officeId)
            ->whereDate('created_at', $today)
            ->count();
        if ($transactionApprovals > 0) {
            $pendingPages[] = [
                'name' => 'Repayment Transaction Approvals',
                'url' => '/loan/transaction_approvals',
                'count' => $transactionApprovals
            ];
        }

        $topUpApprovals = LoanTopUp::where('status', 'pending')
            ->where('office_id', $officeId)
            ->whereDate('date', $today)
            ->count();
        if ($topUpApprovals > 0) {
            $pendingPages[] = [
                'name' => 'Top Up Approvals',
                'url' => '/advance/top_up_approvals',
                'count' => $topUpApprovals
            ];
        }

        $managersPending = \App\Models\Loan::where('status', 'pending')
            ->where('office_id', $officeId)
            ->where('loan_product_id', 2)
            ->whereDate('created_at', $today)
            ->count();
        if ($managersPending > 0) {
            $pendingPages[] = [
                'name' => 'Loans Pending Approval',
                'url' => '/loan/managers_pending_approval',
                'count' => $managersPending
            ];
        }

        $reloanApprovals = LoanTransactionsPending::where('office_id', $officeId)
            ->whereDate('created_at', $today)
            ->count();
        if ($reloanApprovals > 0) {
            $pendingPages[] = [
                'name' => 'Reloan Approvals',
                'url' => '/loan/reloan_approvals',
                'count' => $reloanApprovals
            ];
        }

        $waiverApprovals = WaiverTransactionUnapproved::where('status', 'pending')
            ->where('office_id', $officeId)
            ->whereDate('created_at', $today)
            ->count();
        if ($waiverApprovals > 0) {
            $pendingPages[] = [
                'name' => 'Waiver Approvals',
                'url' => '/loan/waiver_approvals',
                'count' => $waiverApprovals
            ];
        }

        $activeLockout = BranchLockout::where('office_id', $officeId)
            ->whereNotNull('locked_at')
            ->first();

        return [
            'has_pending' => count($pendingPages) > 0,
            'pending_pages' => $pendingPages,
            'total_count' => array_sum(array_column($pendingPages, 'count')),
            'office_id' => $officeId,
            'is_locked' => $activeLockout !== null,
            'lockout_id' => $activeLockout?->id,
            'lockout_count' => $activeLockout?->lockout_count ?? 0,
            'penalty_amount' => $activeLockout?->penalty_amount ?? 0,
            'penalty_paid' => $activeLockout && $activeLockout->unlocked_at ? true : false,
        ];
    }

    public function lock_deposits($selectedMonth = null)
    {
        $selectedMonth = $selectedMonth ?? date('Y-m');

        $parts = explode('-', $selectedMonth);
        if (count($parts) === 2) {
            $selectedMonth = sprintf('%02d-%s', $parts[1], $parts[0]);
        }

        $officeId = Sentinel::getUser()?->office_id ?? null;
        if (!$officeId) {
            return null;
        }

        $status = Deposit::depositStatusByMonth($officeId, $selectedMonth);


        // normalize collection
        if ($status instanceof \Illuminate\Support\Collection) {
            $status = $status->toArray();
        }

        // Get the arrays of deposit statuses that are not fully paid
        $notFullyPaidStatuses = array_filter($status, function ($item) {
            $s = strtolower(trim($item['status'] ?? ''));
            return $s !== 'fully paid';
        });

        // Remove blockage if all deposits are fully paid
        if (empty($notFullyPaidStatuses)) {
            Blockage::where('office_id', $officeId)->delete();
        } else {
            // then create Blockage record for the office if the status is not fully paid
            $year = $parts[0] ?? date('Y');
            $month = $parts[1] ?? date('m');
            $currentMonthYear = date('F Y', strtotime("{$year}-{$month}-01"));

            $reasons = [];
            foreach ($notFullyPaidStatuses as $item) {
                $typeName = $item['deposit_type_name'] ?? ('Type ' . ($item['deposit_type_id'] ?? '')); 
                $remaining = $item['remaining'] ?? 0;
                $reasons[] = sprintf('%s remaining: %s', $typeName, $remaining);
            }

            $consolidatedReason = 'Deposit not fully paid for ' . $currentMonthYear . '. ' . implode('; ', $reasons);

            // Avoid duplicates - one record per office, do nothing if exists
            Blockage::firstOrCreate([
                'office_id' => $officeId
            ], [
                'reason' => $consolidatedReason
            ]);
        }

        return $status;
    }

    public function unblock_deposits($office_id, $selectedMonth = null)
    {
        $selectedMonth = $selectedMonth ?? date('Y-m');

        $parts = explode('-', $selectedMonth);
        if (count($parts) === 2) {
            $selectedMonth = sprintf('%02d-%s', $parts[1], $parts[0]);
        }

        $officeId = $office_id ?? Sentinel::getUser()?->office_id ?? null;
        if (!$officeId) {
            return false;
        }

        $status = Deposit::depositStatusByMonth($officeId, $selectedMonth);

        // normalize collection
        if ($status instanceof \Illuminate\Support\Collection) {
            $status = $status->toArray();
        }

        // Get the arrays of deposit statuses that are not fully paid
        $notFullyPaidStatuses = array_filter($status, function ($item) {
            $s = strtolower(trim($item['status'] ?? ''));
            return $s !== 'fully paid';
        });

        // if only fully paid deposits exist, remove blockage for the office
        if (empty($notFullyPaidStatuses)) {
            Blockage::where('office_id', $officeId)->delete();
        } else {
            //update the blockage reason if there are still not fully paid deposits
            $year = $parts[0] ?? date('Y');
            $month = $parts[1] ?? date('m');
            $currentMonthYear = date('F Y', strtotime("{$year}-{$month}-01"));

            $reasons = [];
            foreach ($notFullyPaidStatuses as $item) {
                $typeName = $item['deposit_type_name'] ?? ('Type ' . ($item['deposit_type_id'] ?? '')); 
                $remaining = $item['remaining'] ?? 0;
                $reasons[] = sprintf('%s remaining: %s', $typeName, $remaining);
            }

            $consolidatedReason = 'Deposit not fully paid for ' . $currentMonthYear . '. ' . implode('; ', $reasons);

            Blockage::where('office_id', $officeId)->update(['reason' => $consolidatedReason]);
        }

        return true;
    }

public function recordLockout($officeId)
    {
        $month = now()->format('Y-m');
        $today = now()->format('Y-m-d');
        
        $lockout = BranchLockout::where('office_id', $officeId)
            ->where('month', $month)
            ->first();

        // If lockout record exists, check lock status
        if ($lockout) {
            // If currently locked, don't re-lock
            if ($lockout->locked_at && !$lockout->unlocked_at) {
                return $lockout->fresh();
            }

            // Check if already unlocked today - if so, don't re-lock
            if ($lockout->unlocked_at && $lockout->unlocked_at->format('Y-m-d') === $today) {
                return $lockout->fresh();
            }
        }

        if (!$lockout) {
            $lockout = BranchLockout::create([
                'office_id' => $officeId,
                'month' => $month,
                'lockout_count' => 1,
                'penalty_amount' => 500, // Initial penalty amount
                'locked_at' => now(),
            ]);
            BranchLockoutTrail::create([
                'branch_lockout_id' => $lockout->id,
                'lockedout_count' => 1,
                'penalty_charged' => 500,
                'status' => 'unpaid',
            ]);
        }
        // Only increment lockout_count if never locked before (locked_at is null)
        // or if previously unlocked on a different day
        if ($lockout->locked_at === null || ($lockout->unlocked_at && $lockout->unlocked_at->format('Y-m-d') !== $today)) {
            $newCount = $lockout->lockout_count + 1;
            $penalty = $lockout->getPenaltyForCount($newCount);
            
            $lockout->update([
                'lockout_count' => $newCount,
                'penalty_amount' => $penalty,
                'locked_at' => now(),
                'unlocked_at' => null,
                'unlocked_by' => null,
            ]);
            
            BranchLockoutTrail::create([
                'branch_lockout_id' => $lockout->id,
                'lockedout_count' => $newCount,
                'penalty_charged' => $penalty,
                'status' => 'unpaid',
            ]);
        }

        return $lockout->fresh();
    }

    public function unlockBranch($lockoutId, $unlockedBy)
    {
        $lockout = BranchLockout::find($lockoutId);
        
        if (!$lockout) {
            return false;
        }

        $lockout->update([
            'locked_at' => null,
            'unlocked_at' => now(),
            'unlocked_by' => $unlockedBy,
        ]);

        return $lockout->fresh();
    }

    public function getLateApprovalsForRiskDashboard()
    {
        $month = now()->format('Y-m');
        
        $lockouts = BranchLockout::with(['office', 'unlockedBy', 'trails'])
            ->where('month', $month)
            ->orderBy('locked_at', 'desc')
            ->get();

        $data = $lockouts->map(function ($lockout) {
            $office = $lockout->office;
            return [
                'id' => $lockout->id,
                'office_id' => $lockout->office_id,
                'office_name' => $office ? $office->name : 'Unknown',
                'office_code' => $office ? $office->code : '',
                'lockout_count' => $lockout->lockout_count,
                'penalty_amount' => (float) $lockout->penalty_amount,
                'locked_at' => $lockout->locked_at ? $lockout->locked_at->format('Y-m-d H:i:s') : null,
                'unlocked_at' => $lockout->unlocked_at ? $lockout->unlocked_at->format('Y-m-d H:i:s') : null,
                'unlocked_by_name' => $lockout->unlockedBy ? $lockout->unlockedBy->name : null,
                'trails' => $lockout->trails->map(function ($t) use ($lockout) {
                    return [
                        'id' => $t->id,
                        'lockedout_count' => $t->lockedout_count,
                        'penalty_charged' => (float) $t->penalty_charged,
                        'status' => $t->status,
                        'created_at' => $t->created_at ? $t->created_at->format('Y-m-d H:i:s') : null,
                        'unlocked_at' => $lockout->unlocked_at ? $lockout->unlocked_at->format('Y-m-d H:i:s') : null,
                        'unlocked_by_name' => $lockout->unlockedBy ? $lockout->unlockedBy->name : null,
                    ];
                })->values(),
            ];
        });

        $totalPenalty = $data->sum('penalty_amount');
        $totalLockouts = $data->sum('lockout_count');

        return [
            'success' => true,
            'data' => [
                'branches' => $data,
                'summary' => [
                    'total_branches_locked' => $data->count(),
                    'total_lockouts' => $totalLockouts,
                    'total_penalty' => $totalPenalty,
                ],
                'month' => $month,
            ],
        ];
    }

    public function getLateApprovalsHistory($month = null)
    {
        $month = $month ?? now()->format('Y-m');
        
        $lockouts = BranchLockout::with(['office', 'unlockedBy'])
            ->where('month', $month)
            ->orderBy('locked_at', 'desc')
            ->get();

        $data = $lockouts->map(function ($lockout) {
            $office = $lockout->office;
            return [
                'id' => $lockout->id,
                'office_id' => $lockout->office_id,
                'office_name' => $office ? $office->name : 'Unknown',
                'office_code' => $office ? $office->code : '',
                'lockout_count' => $lockout->lockout_count,
                'penalty_amount' => (float) $lockout->penalty_amount,
                'locked_at' => $lockout->locked_at ? $lockout->locked_at->format('Y-m-d H:i:s') : null,
                'unlocked_at' => $lockout->unlocked_at ? $lockout->unlocked_at->format('Y-m-d H:i:s') : null,
                'unlocked_by_name' => $lockout->unlockedBy ? $lockout->unlockedBy->name : null,
                'is_locked' => $lockout->isLocked(),
            ];
        });

        return [
            'success' => true,
            'data' => [
                'branches' => $data,
                'month' => $month,
            ],
        ];
    }

    public function getLockoutTrailForOffice($officeId)
    {
        $lockouts = BranchLockout::with(['office', 'unlockedBy', 'trails'])
            ->where('office_id', $officeId)
            ->orderBy('locked_at', 'desc')
            ->get();

        $data = $lockouts->map(function ($lockout) {
            $office = $lockout->office;
            $trails = $lockout->trails->sortBy('created_at')->values();
            
            $totalPenalty = $trails->sum('penalty_charged');
            $totalLockouts = $trails->sum('lockedout_count');
            
            return [
                'id' => $lockout->id,
                'office_id' => $lockout->office_id,
                'office_name' => $office ? $office->name : 'Unknown',
                'office_code' => $office ? $office->code : '',
                'lockout_count' => $lockout->lockout_count,
                'penalty_amount' => (float) $lockout->penalty_amount,
                'locked_at' => $lockout->locked_at ? $lockout->locked_at->format('Y-m-d H:i:s') : null,
                'unlocked_at' => $lockout->unlocked_at ? $lockout->unlocked_at->format('Y-m-d H:i:s') : null,
                'unlocked_by_name' => $lockout->unlockedBy ? $lockout->unlockedBy->name : null,
                'is_locked' => $lockout->isLocked(),
                'total_penalty_accumulated' => (float) $totalPenalty,
                'total_lockouts_accumulated' => $totalLockouts,
                'trails' => $trails->map(function ($t) use ($lockout) {
                    return [
                        'id' => $t->id,
                        'lockedout_count' => $t->lockedout_count,
                        'penalty_charged' => (float) $t->penalty_charged,
                        'status' => $t->status,
                        'created_at' => $t->created_at ? $t->created_at->format('Y-m-d H:i:s') : null,
                        'unlocked_at' => $lockout->unlocked_at ? $lockout->unlocked_at->format('Y-m-d H:i:s') : null,
                        'unlocked_by_name' => $lockout->unlockedBy ? $lockout->unlockedBy->name : null,
                    ];
                })->values(),
            ];
        });

        $grandTotalPenalty = $data->sum('total_penalty_accumulated');
        $grandTotalLockouts = $data->sum(function ($l) {
            return count($l['trails']);
        });
        // Unpaid = sum of penalty_charged across trails of currently-locked periods
        $unpaidPenalty = $data->where('is_locked', true)
            ->flatMap(function ($l) {
                return collect($l['trails']);
            })
            ->sum('penalty_charged');

        return [
            'success' => true,
            'data' => [
                'office_id' => $officeId,
                'lockouts' => $data,
                'summary' => [
                    'total_periods_locked' => $data->count(),
                    'total_lockouts' => $grandTotalLockouts,
                    'total_penalty_accumulated' => $grandTotalPenalty,
                    'unpaid_penalty' => $unpaidPenalty,
                ],
            ],
        ];
    }
}
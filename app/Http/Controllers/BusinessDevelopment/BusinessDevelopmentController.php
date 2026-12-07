<?php

namespace App\Http\Controllers\BusinessDevelopment;

use App\Http\Controllers\Controller;
use App\Helpers\GeneralHelper;
use App\Models\BdProspect;
use App\Models\BdCompany;
use App\Models\BdCompanyLocation;
use App\Models\BdProspectActivity;
use Illuminate\Support\Facades\DB;

class BusinessDevelopmentController extends Controller
{
    /**
     * Resolve the user's Business Development access.
     */
    private function accessContext()
    {
        $info = GeneralHelper::get_user_info();
        $user = $info->user;

        $roles = array_unique(array_filter([
            (int) $info->role,
            (int) $info->other_role,
        ]));

        abort_unless(
            count(array_intersect($roles, [1, 3, 4, 6, 12])) > 0,
            403,
            'You are not authorised to access Business Development.'
        );

        if (in_array(1, $roles)) {
            $level = 'admin';
            $accessLevel = 'Institution-wide';
        } elseif (in_array(6, $roles)) {
            $level = 'province';
            $accessLevel = 'Provincial';
        } elseif (in_array(12, $roles)) {
            $level = 'district';
            $accessLevel = 'District';
        } elseif (in_array(4, $roles)) {
            $level = 'branch';
            $accessLevel = 'Branch';
        } else {
            $level = 'consultant';
            $accessLevel = 'My Records';
        }

        $context = [
            'user' => $user,
            'level' => $level,
            'accessLevel' => $accessLevel,
            'office_id' => $user->office_id,
            'province_id' => $user->province_id
                ?: optional($user->office)->province_id,
            'district_id' => optional($user->office)->district_id,
        ];

        if ($level === 'province') {
            abort_unless(
                $context['province_id'],
                403,
                'Your account does not have a province assigned.'
            );
        }

        if ($level === 'district') {
            abort_unless(
                $context['district_id'],
                403,
                'Your account does not have a district assigned.'
            );
        }

        if ($level === 'branch') {
            abort_unless(
                $context['office_id'],
                403,
                'Your account does not have a branch assigned.'
            );
        }

        return $context;
    }

    /**
     * Apply the same prospect visibility rules used by ProspectController.
     */
    private function applyProspectScope($query, $context)
    {
        switch ($context['level']) {
            case 'admin':
                break;

            case 'province':
                $query->where(
                    'province_id',
                    $context['province_id']
                );
                break;

            case 'district':
                $query->where(
                    'district_id',
                    $context['district_id']
                );
                break;

            case 'branch':
                $query->where(
                    'office_id',
                    $context['office_id']
                );
                break;

            case 'consultant':
                $query->where(
                    'assigned_to',
                    $context['user']->id
                );
                break;
        }

        return $query;
    }

    /**
     * Return a prospect query restricted to the user's access.
     */
    private function prospectQuery($context)
    {
        return $this->applyProspectScope(
            BdProspect::query(),
            $context
        );
    }

    /**
     * Return a company query restricted to the user's access.
     */
    private function companyQuery($context)
    {
        $query = BdCompany::query();

        if ($context['level'] === 'admin') {
            return $query;
        }

        return $query->whereHas('locations', function ($q) use ($context) {

            if ($context['level'] === 'province') {
                $q->where('province_id', $context['province_id']);

            } elseif ($context['level'] === 'district') {
                $q->where('district_id', $context['district_id']);

            } elseif ($context['level'] === 'branch') {
                $q->where('office_id', $context['office_id']);

            } else {
                $q->where('created_by', $context['user']->id);
            }
        });
    }

    /**
     * Return follow-up activities belonging to visible prospects.
     */
    private function followUpQuery($context)
    {
        return BdProspectActivity::query()
            ->whereNotNull('next_follow_up_at')
            ->whereHas('prospect', function ($query) use ($context) {
                $this->applyProspectScope($query, $context);
            });
    }

    /**
     * Display the Business Development dashboard.
     */
    public function index()
    {
        $context = $this->accessContext();

        /*
        |--------------------------------------------------------------------------
        | Prospective Client Statistics
        |--------------------------------------------------------------------------
        */

        $prospectQuery = $this->prospectQuery($context);

        $prospectStats = [
            'total' => (clone $prospectQuery)->count(),

            'new' => (clone $prospectQuery)
                ->where('status', 'new')
                ->count(),

            'interested' => (clone $prospectQuery)
                ->where('status', 'interested')
                ->count(),

            'converted' => (clone $prospectQuery)
                ->where('status', 'converted')
                ->count(),

            'follow_up' => (clone $prospectQuery)
                ->where('status', 'follow-up')
                ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | Company Intelligence Statistics
        |--------------------------------------------------------------------------
        */

        $companyQuery = $this->companyQuery($context);

        $companyStats = [
            'total' => (clone $companyQuery)->count(),

            'existing_employers' => (clone $companyQuery)
                ->where('is_existing_employer', 1)
                ->count(),

            'potential_companies' => (clone $companyQuery)
                ->where('is_existing_employer', 0)
                ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | Company Location Statistics
        |--------------------------------------------------------------------------
        */

        $locationQuery = BdCompanyLocation::query()
            ->whereHas('company', function ($query) use ($context) {
                $this->companyQuery($context)
                    ->whereColumn('bd_companies.id', 'bd_company_locations.company_id');
            });

        $companyStats['locations'] = $locationQuery->count();

        /*
        |--------------------------------------------------------------------------
        | Follow-up Statistics
        |--------------------------------------------------------------------------
        */

        $followUpQuery = $this->followUpQuery($context);

        $followUpStats = [
            'total' => (clone $followUpQuery)->count(),

            'overdue' => (clone $followUpQuery)
                ->where('next_follow_up_at', '<', now()->startOfDay())
                ->count(),

            'today' => (clone $followUpQuery)
                ->whereDate('next_follow_up_at', today())
                ->count(),

            'upcoming' => (clone $followUpQuery)
                ->where('next_follow_up_at', '>', now()->endOfDay())
                ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | Recent Prospective Clients
        |--------------------------------------------------------------------------
        */

        $recentProspects = $this->prospectQuery($context)
            ->with([
                'assignedUser',
                'office',
                'province',
                'district',
            ])
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Recent Companies
        |--------------------------------------------------------------------------
        */

        $recentCompanies = $this->companyQuery($context)
            ->withCount('locations')
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Follow-ups Requiring Attention
        |--------------------------------------------------------------------------
        */

        $attentionFollowUps = $this->followUpQuery($context)
            ->with([
                'prospect',
                'creator',
            ])
            ->orderBy('next_follow_up_at')
            ->take(8)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Prospect Status Breakdown
        |--------------------------------------------------------------------------
        */

        $prospectStatusBreakdown = $this->prospectQuery($context)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        return view('business-development.dashboard', [
            'user' => $context['user'],
            'accessLevel' => $context['accessLevel'],

            'prospectStats' => $prospectStats,
            'companyStats' => $companyStats,
            'followUpStats' => $followUpStats,

            'recentProspects' => $recentProspects,
            'recentCompanies' => $recentCompanies,
            'attentionFollowUps' => $attentionFollowUps,

            'prospectStatusBreakdown' => $prospectStatusBreakdown,
        ]);
    }

    
}

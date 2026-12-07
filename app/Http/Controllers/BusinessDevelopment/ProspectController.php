<?php

namespace App\Http\Controllers\BusinessDevelopment;

use App\Http\Controllers\Controller;
use App\Helpers\GeneralHelper;
use App\Models\BdProspect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\BdProspectActivity;

class ProspectController extends Controller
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

        $allowedRoles = [1, 3, 4, 6, 12];

        abort_unless(
            count(array_intersect($roles, $allowedRoles)) > 0,
            403,
            'You are not authorised to access Business Development.'
        );

        // Highest-level role takes precedence.
        if (in_array(1, $roles)) {
            $level = 'admin';
        } elseif (in_array(6, $roles)) {
            $level = 'province';
        } elseif (in_array(12, $roles)) {
            $level = 'district';
        } elseif (in_array(4, $roles)) {
            $level = 'branch';
        } else {
            $level = 'consultant';
        }

        return [
            'user' => $user,
            'level' => $level,
            'office_id' => $user->office_id,
            'province_id' => $user->province_id
                ?: optional($user->office)->province_id,
            'district_id' => optional($user->office)->district_id,
        ];
    }

    /**
     * Apply record-level access restrictions.
     */
    private function prospectQuery($context)
    {
        $query = BdProspect::query();

        switch ($context['level']) {
            case 'admin':
                break;

            case 'province':
                abort_unless(
                    $context['province_id'],
                    403,
                    'Your account does not have a province assigned.'
                );

                $query->where(
                    'province_id',
                    $context['province_id']
                );
                break;

            case 'district':
                abort_unless(
                    $context['district_id'],
                    403,
                    'Your account does not have a district assigned.'
                );

                $query->where(
                    'district_id',
                    $context['district_id']
                );
                break;

            case 'branch':
                abort_unless(
                    $context['office_id'],
                    403,
                    'Your account does not have a branch assigned.'
                );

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
     * Display prospective clients.
     */
    public function index(Request $request)
    {
        $context = $this->accessContext();

        $query = $this->prospectQuery($context)
            ->with([
                'assignedUser',
                'office',
                'province',
                'district',
            ]);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $prospects = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('business-development.prospects.index', [
            'prospects' => $prospects,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    /**
     * Show the registration form.
     */
    public function create()
    {
        $context = $this->accessContext();

        $provinces = DB::table('province')
            ->orderBy('name')
            ->get();

        $districts = DB::table('districts')
            ->orderBy('name')
            ->get();

        $offices = DB::table('offices')
            ->where('active', 1)
            ->orderBy('name')
            ->get();

        // Restrict geographical choices to the user's access level.
        if ($context['level'] === 'province') {
            $provinces = $provinces->where(
                'id',
                $context['province_id']
            );

            $districts = $districts->where(
                'province_id',
                $context['province_id']
            );

            $offices = $offices->where(
                'province_id',
                $context['province_id']
            );
        } elseif ($context['level'] === 'district') {
            $districts = $districts->where(
                'id',
                $context['district_id']
            );

            $offices = $offices->where(
                'district_id',
                $context['district_id']
            );
        } elseif (in_array($context['level'], ['branch', 'consultant'])) {
            $offices = $offices->where(
                'id',
                $context['office_id']
            );

            $districts = $districts->where(
                'id',
                $context['district_id']
            );

            $provinces = $provinces->where(
                'id',
                $context['province_id']
            );
        }

        return view('business-development.prospects.create', [
            'provinces' => $provinces,
            'districts' => $districts,
            'offices' => $offices,
            'context' => $context,
        ]);
    }

    /**
     * Save a new prospective client.
     */
    public function store(Request $request)
    {
        $context = $this->accessContext();

        $validated = $request->validate([
            'first_name' => 'required|string|max:191',
            'last_name' => 'required|string|max:191',
            'phone' => 'required|string|max:30',
            'alternative_phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:191',

            'province_id' => 'nullable|exists:province,id',
            'district_id' => 'nullable|exists:districts,id',
            'office_id' => 'nullable|exists:offices,id',

            'interested_product' => 'nullable|string|max:191',
            'source' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        // Enforce the user's geographical scope.
      if ($context['level'] === 'province') {
    abort_unless(
        ($validated['province_id'] ?? null) == $context['province_id'],
        403,
        'You cannot register a prospect outside your province.'
    );
}

if ($context['level'] === 'district') {
    abort_unless(
        ($validated['district_id'] ?? null) == $context['district_id'],
        403,
        'You cannot register a prospect outside your district.'
    );
}



        if (in_array($context['level'], ['branch', 'consultant'])) {
            $validated['office_id'] = $context['office_id'];
            $validated['province_id'] = $context['province_id'];
            $validated['district_id'] = $context['district_id'];
        }

        if (
    !empty($validated['province_id']) &&
    !empty($validated['district_id'])
) {
    $districtBelongsToProvince = DB::table('districts')
        ->where('id', $validated['district_id'])
        ->where('province_id', $validated['province_id'])
        ->exists();

    abort_unless(
        $districtBelongsToProvince,
        422,
        'The selected district does not belong to the selected province.'
    );
}

        // If a branch is selected, derive its geographical information.
        if (!empty($validated['office_id'])) {
            $office = DB::table('offices')
                ->where('id', $validated['office_id'])
                ->first();

            abort_unless($office, 422, 'Invalid branch selected.');

            if ($context['level'] === 'province') {
                abort_unless(
                    $office->province_id == $context['province_id'],
                    403,
                    'You cannot select a branch outside your province.'
                );
            }

            if ($context['level'] === 'district') {
                abort_unless(
                    $office->district_id == $context['district_id'],
                    403,
                    'You cannot select a branch outside your district.'
                );
            }

            $validated['province_id'] = $office->province_id;
            $validated['district_id'] = $office->district_id;
        }

        // Consultants automatically receive their own prospects.
        // Managers and administrators can leave prospects unassigned.
        $assignedTo = $context['level'] === 'consultant'
            ? $context['user']->id
            : null;

        $validated['assigned_to'] = $assignedTo;
        $validated['created_by'] = $context['user']->id;
        $validated['status'] = BdProspect::STATUS_NEW;

        BdProspect::create($validated);

        return redirect()
            ->route('business-development.prospects.index')
            ->with('success', 'Prospective client registered successfully.');
    }


/**
 * Display a prospect and their interaction history.
 */
public function show($id)
{
    $context = $this->accessContext();

    $prospect = $this->prospectQuery($context)
        ->with([
            'assignedUser',
            'creator',
            'office',
            'province',
            'district',
            'convertedClient',
            'activities.creator',
        ])
        ->findOrFail($id);

    return view('business-development.prospects.show', [
        'prospect' => $prospect,
        'context' => $context,
    ]);
}

/**
 * Record a new interaction with a prospect.
 */
public function storeActivity(Request $request, $id)
{
    $context = $this->accessContext();

    // Retrieve the prospect through the user's permitted scope.
    $prospect = $this->prospectQuery($context)
        ->findOrFail($id);

    $validated = $request->validate([
        'activity_type' => 'required|in:call,meeting,visit,sms,email,other',
        'activity_date' => 'nullable|date',
        'outcome' => 'nullable|string|max:191',
        'next_follow_up_at' => 'nullable|date',
        'notes' => 'required|string',
    ]);

    $validated['created_by'] = $context['user']->id;

    $prospect->activities()->create($validated);

    return redirect()
        ->route('business-development.prospects.show', $prospect->id)
        ->with('success', 'Prospect activity recorded successfully.');
}


/**
 * Get loan consultants who are eligible to receive prospects.
 * Checks both primary and additional role assignments.
 */
private function consultantQuery($context, $prospect = null)
{
    $primaryRoleUsers = DB::table('role_users')
        ->select('user_id')
        ->where('role_id', 3);

    $additionalRoleUsers = DB::table('dual_role')
        ->select('user_id')
        ->where('role_id', 3);

    $query = User::query()
        ->where(function ($q) use ($primaryRoleUsers, $additionalRoleUsers) {
            $q->whereIn('id', $primaryRoleUsers)
                ->orWhereIn('id', $additionalRoleUsers);
        });

    // Apply the manager's geographical access restrictions.
    if ($context['level'] === 'branch') {
        $query->where('office_id', $context['office_id']);
    } elseif ($context['level'] === 'province') {
        $query->whereHas('office', function ($q) use ($context) {
            $q->where('province_id', $context['province_id']);
        });
    } elseif ($context['level'] === 'district') {
        $query->whereHas('office', function ($q) use ($context) {
            $q->where('district_id', $context['district_id']);
        });
    }

    // Prefer consultants belonging to the prospect's branch.
    if ($prospect && $prospect->office_id) {
        $query->where('office_id', $prospect->office_id);
    }

    return $query->with('office')->orderBy('id');
}

/**
 * Display prospects awaiting assignment.
 */
public function assignmentIndex()
{
    $context = $this->accessContext();

    abort_if(
        $context['level'] === 'consultant',
        403,
        'You are not authorised to assign prospects.'
    );

    $prospects = $this->prospectQuery($context)
        ->whereNull('assigned_to')
        ->with(['office', 'province', 'district', 'creator'])
        ->latest()
        ->paginate(15);

    return view('business-development.prospects.assignments', [
        'prospects' => $prospects,
        'context' => $context,
    ]);
}

/**
 * Display the assignment form for a prospect.
 */
public function assignmentForm($id)
{
    $context = $this->accessContext();

    abort_if(
        $context['level'] === 'consultant',
        403,
        'You are not authorised to assign prospects.'
    );

    $prospect = $this->prospectQuery($context)
        ->with(['office', 'province', 'district', 'assignedUser'])
        ->findOrFail($id);

    $consultants = $this->consultantQuery($context, $prospect)
        ->get();

    return view('business-development.prospects.assign', [
        'prospect' => $prospect,
        'consultants' => $consultants,
        'context' => $context,
    ]);
}

/**
 * Assign or reassign a prospect to a loan consultant.
 */
public function assign(Request $request, $id)
{
    $context = $this->accessContext();

    abort_if(
        $context['level'] === 'consultant',
        403,
        'You are not authorised to assign prospects.'
    );

    $prospect = $this->prospectQuery($context)
        ->findOrFail($id);

    $validated = $request->validate([
        'assigned_to' => 'required|integer|exists:users,id',
    ]);

    $consultant = $this->consultantQuery($context, $prospect)
        ->where('id', $validated['assigned_to'])
        ->first();

    abort_unless(
        $consultant,
        422,
        'The selected user is not an eligible loan consultant for this prospect.'
    );

    $prospect->assigned_to = $consultant->id;
    $prospect->save();

    return redirect()
        ->route('business-development.prospects.show', $prospect->id)
        ->with('success', 'Prospect assigned successfully.');
}



/**
 * Display prospect follow-ups.
 */
public function followUpIndex(Request $request)
{
    $context = $this->accessContext();

    $filter = $request->get('filter', 'overdue');

    if (!in_array($filter, ['overdue', 'today', 'upcoming', 'all'])) {
        $filter = 'overdue';
    }

    $visibleProspectIds = $this->prospectQuery($context)->select('id');

    $query = BdProspectActivity::with([
        'prospect.assignedUser',
        'creator',
    ])
        ->whereNotNull('next_follow_up_at')
        ->whereIn('prospect_id', $visibleProspectIds);

    if ($filter === 'overdue') {
        $query->where('next_follow_up_at', '<', now());
    } elseif ($filter === 'today') {
        $query->whereDate('next_follow_up_at', today());
    } elseif ($filter === 'upcoming') {
        $query->whereDate('next_follow_up_at', '>', today());
    }

    $followUps = $query
        ->orderBy('next_follow_up_at')
        ->paginate(20)
        ->withQueryString();

    $countsQuery = BdProspectActivity::whereNotNull('next_follow_up_at')
        ->whereIn('prospect_id', $visibleProspectIds);

    $counts = [
        'overdue' => (clone $countsQuery)
            ->where('next_follow_up_at', '<', now())->count(),

        'today' => (clone $countsQuery)
            ->whereDate('next_follow_up_at', today())->count(),

        'upcoming' => (clone $countsQuery)
            ->whereDate('next_follow_up_at', '>', today())->count(),
    ];

    return view('business-development.follow-ups.index', compact(
        'followUps',
        'filter',
        'counts'
    ));
}



}

<?php

namespace App\Http\Controllers\BusinessDevelopment;

use App\Http\Controllers\Controller;
use App\Helpers\GeneralHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExistingClientsController extends Controller
{
    private function accessContext()
    {
        $userInfo = GeneralHelper::get_user_info();
        $user = $userInfo->user;

        $roles = array_filter([
            (int) $userInfo->role,
            (int) $userInfo->other_role
        ]);

        abort_unless(
            count(array_intersect($roles, [1, 3, 4, 6, 12])) > 0,
            403
        );

        if (in_array(1, $roles)) {
            $level = 'national';
        } elseif (in_array(6, $roles)) {
            $level = 'province';
        } elseif (in_array(12, $roles)) {
            $level = 'district';
        } else {
            $level = 'branch';
        }

        return [
            'user' => $user,
            'roles' => $roles,
            'level' => $level,
        ];
    }

    private function clientQuery($context)
    {
        $query = DB::table('clients')
            ->whereNull('clients.deleted_at')
            ->where('clients.status', 'active');

        if (in_array(1, $context['roles'])) {
            return $query;
        }

        if ($context['level'] === 'province') {
            $query->where('clients.region', $context['user']->province->name ?? '');
        } elseif ($context['level'] === 'district') {
            $query->where('clients.district', $context['user']->district->name ?? '');
        } else {
            $query->where('clients.office_id', $context['user']->office_id);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $context = $this->accessContext();

        $baseQuery = $this->clientQuery($context);

        // Apply optional geographical filters within the user's access scope.
        if ($request->filled('province')) {
            $baseQuery->where('region', $request->province);
        }

        if ($request->filled('district')) {
            $baseQuery->where('district', $request->district);
        }

        if ($request->filled('office_id')) {
            $baseQuery->where('office_id', $request->office_id);
        }

        $clients = clone $baseQuery;

        $totalClients = $clients->count();

        $employerCount = (clone $baseQuery)
            ->whereNotNull('working_place')
            ->whereRaw("TRIM(working_place) != ''")
            ->distinct()
            ->count(DB::raw('LOWER(TRIM(working_place))'));

        $businessCount = (clone $baseQuery)
            ->whereNotNull('type_of_business')
            ->whereRaw("TRIM(type_of_business) != ''")
            ->distinct()
            ->count(DB::raw('LOWER(TRIM(type_of_business))'));

        // Rank workplaces by the number of existing clients.
        $employers = (clone $baseQuery)
            ->select(
                DB::raw('TRIM(working_place) as company_name'),
                DB::raw('COUNT(*) as client_count')
            )
            ->whereNotNull('working_place')
            ->whereRaw("TRIM(working_place) != ''")
            ->groupBy(DB::raw('LOWER(TRIM(working_place))'), DB::raw('TRIM(working_place)'))
            ->orderByDesc('client_count')
            ->limit(20)
            ->get();

        // Rank business types by the number of existing clients.
        $businesses = (clone $baseQuery)
            ->select(
                DB::raw('TRIM(type_of_business) as company_name'),
                DB::raw('COUNT(*) as client_count')
            )
            ->whereNotNull('type_of_business')
            ->whereRaw("TRIM(type_of_business) != ''")
            ->groupBy(DB::raw('LOWER(TRIM(type_of_business))'), DB::raw('TRIM(type_of_business)'))
            ->orderByDesc('client_count')
            ->limit(20)
            ->get();

        // Geographical breakdowns.
        $byProvince = (clone $baseQuery)
            ->select('region', DB::raw('COUNT(*) as client_count'))
            ->whereNotNull('region')
            ->whereRaw("TRIM(region) != ''")
            ->groupBy('region')
            ->orderByDesc('client_count')
            ->get();

        $byDistrict = (clone $baseQuery)
            ->select('district', DB::raw('COUNT(*) as client_count'))
            ->whereNotNull('district')
            ->whereRaw("TRIM(district) != ''")
            ->groupBy('district')
            ->orderByDesc('client_count')
            ->get();

        $byBranch = (clone $baseQuery)
            ->join('offices', 'clients.office_id', '=', 'offices.id')
            ->select(
                'offices.id',
                'offices.name',
                DB::raw('COUNT(clients.id) as client_count')
            )
            ->groupBy('offices.id', 'offices.name')
            ->orderByDesc('client_count')
            ->get();

        // Filter options must also respect the user's access scope.
        $provinces = (clone $this->clientQuery($context))
            ->whereNotNull('region')
            ->whereRaw("TRIM(region) != ''")
            ->select('region')
            ->distinct()
            ->orderBy('region')
            ->pluck('region');

        $districts = (clone $this->clientQuery($context))
            ->whereNotNull('district')
            ->whereRaw("TRIM(district) != ''")
            ->select('district')
            ->distinct()
            ->orderBy('district')
            ->pluck('district');

        $offices = (clone $this->clientQuery($context))
            ->join('offices', 'clients.office_id', '=', 'offices.id')
            ->select('offices.id', 'offices.name')
            ->distinct()
            ->orderBy('offices.name')
            ->get();

        return view('business-development.existing-clients.index', [
            'accessLevel' => $context['level'],
            'totalClients' => $totalClients,
            'employerCount' => $employerCount,
            'businessCount' => $businessCount,
            'employers' => $employers,
            'businesses' => $businesses,
            'byProvince' => $byProvince,
            'byDistrict' => $byDistrict,
            'byBranch' => $byBranch,
            'provinces' => $provinces,
            'districts' => $districts,
            'offices' => $offices,
            'selectedProvince' => $request->province,
            'selectedDistrict' => $request->district,
            'selectedOffice' => $request->office_id,
        ]);
    }
}

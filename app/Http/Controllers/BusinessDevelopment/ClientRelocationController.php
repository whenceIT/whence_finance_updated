<?php

namespace App\Http\Controllers\BusinessDevelopment;

use App\Http\Controllers\Controller;
use App\Helpers\GeneralHelper;
use App\Models\BdClientRelocation;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientRelocationController extends Controller
{
    private function accessContext()
    {
        $info = GeneralHelper::get_user_info();
        $user = $info->user;

        $roles = array_unique(array_filter([(int) $info->role, (int) $info->other_role]));

        abort_unless(count(array_intersect($roles, [1, 3, 4, 6, 12])) > 0, 403,
            'You are not authorised to access Business Development.');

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
            'province_id' => $user->province_id ?: optional($user->office)->province_id,
            'district_id' => optional($user->office)->district_id,
        ];
    }

    private function clientQuery($context)
    {
        $query = Client::query()->where('clients.status', 'active');

        if ($context['level'] === 'admin') return $query;

        if ($context['level'] === 'province') {
            abort_unless($context['province_id'], 403, 'Your account does not have a province assigned.');
            return $query->whereHas('office', function ($q) use ($context) {
                $q->where('province_id', $context['province_id']);
            });
        }

        if ($context['level'] === 'district') {
            abort_unless($context['district_id'], 403, 'Your account does not have a district assigned.');
            return $query->whereHas('office', function ($q) use ($context) {
                $q->where('district_id', $context['district_id']);
            });
        }

        if ($context['level'] === 'branch') {
            abort_unless($context['office_id'], 403, 'Your account does not have a branch assigned.');
            return $query->where('clients.office_id', $context['office_id']);
        }

        return $query->where('clients.staff_id', $context['user']->id);
    }

    private function relocationQuery($context)
    {
        $query = BdClientRelocation::query();

        if ($context['level'] === 'admin') return $query;

        if ($context['level'] === 'consultant') {
            return $query->whereHas('client', function ($q) use ($context) {
                $q->where('staff_id', $context['user']->id);
            });
        }

        $query->where(function ($q) use ($context) {
            if ($context['level'] === 'province') {
                abort_unless($context['province_id'], 403, 'Your account does not have a province assigned.');
                $q->where('previous_province_id', $context['province_id'])
                    ->orWhere('new_province_id', $context['province_id']);
            } elseif ($context['level'] === 'district') {
                abort_unless($context['district_id'], 403, 'Your account does not have a district assigned.');
                $q->where('previous_district_id', $context['district_id'])
                    ->orWhere('new_district_id', $context['district_id']);
            } else {
                abort_unless($context['office_id'], 403, 'Your account does not have a branch assigned.');
                $q->where('previous_office_id', $context['office_id'])
                    ->orWhere('new_office_id', $context['office_id']);
            }
        });

        return $query;
    }

    public function index(Request $request)
    {
        $context = $this->accessContext();
        $query = $this->relocationQuery($context)->with([
            'client.office', 'previousProvince', 'newProvince', 'newDistrict', 'newOffice', 'recorder',
        ]);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->whereHas('client', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('nrc_number', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        if ($request->filled('from_date')) $query->whereDate('relocation_date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->whereDate('relocation_date', '<=', $request->to_date);

        $relocations = $query->latest('relocation_date')->paginate(15)->withQueryString();
        return view('business-development.relocations.index', compact('relocations', 'context'));
    }

    public function analytics(Request $request)
    {
        $context = $this->accessContext();
        $baseQuery = $this->relocationQuery($context);

        if ($request->filled('from_date')) $baseQuery->whereDate('relocation_date', '>=', $request->from_date);
        if ($request->filled('to_date')) $baseQuery->whereDate('relocation_date', '<=', $request->to_date);

        $totalRelocations = (clone $baseQuery)->count();
        $uniqueClients = (clone $baseQuery)->distinct('client_id')->count('client_id');
        $incomingRelocations = (clone $baseQuery)->whereNotNull('new_province_id')->count();
        $outgoingRelocations = (clone $baseQuery)->whereNotNull('previous_province_id')->count();

        $topDestinationProvinces = (clone $baseQuery)
            ->join('province as destination_province', 'destination_province.id', '=', 'bd_client_relocations.new_province_id')
            ->select('destination_province.name as location', DB::raw('COUNT(*) as total'))
            ->groupBy('destination_province.id', 'destination_province.name')->orderByDesc('total')->limit(10)->get();

        $topDestinationDistricts = (clone $baseQuery)
            ->join('districts as destination_district', 'destination_district.id', '=', 'bd_client_relocations.new_district_id')
            ->leftJoin('province as destination_province', 'destination_province.id', '=', 'destination_district.province_id')
            ->select('destination_district.name as location', 'destination_province.name as province', DB::raw('COUNT(*) as total'))
            ->groupBy('destination_district.id', 'destination_district.name', 'destination_province.name')
            ->orderByDesc('total')->limit(10)->get();

        $topDestinationTowns = (clone $baseQuery)
            ->leftJoin('districts as destination_district', 'destination_district.id', '=', 'bd_client_relocations.new_district_id')
            ->select('bd_client_relocations.new_town as location', 'destination_district.name as district', DB::raw('COUNT(*) as total'))
            ->groupBy('bd_client_relocations.new_town', 'destination_district.name')->orderByDesc('total')->limit(10)->get();

        $topOriginProvinces = (clone $baseQuery)
            ->leftJoin('province as origin_province', 'origin_province.id', '=', 'bd_client_relocations.previous_province_id')
            ->whereNotNull('bd_client_relocations.previous_province_id')
            ->select('origin_province.name as location', DB::raw('COUNT(*) as total'))
            ->groupBy('origin_province.id', 'origin_province.name')->orderByDesc('total')->limit(10)->get();

        $monthlyTrend = (clone $baseQuery)
            ->select(DB::raw("DATE_FORMAT(relocation_date, '%Y-%m') as month_key"),
                DB::raw("DATE_FORMAT(relocation_date, '%b %Y') as month"), DB::raw('COUNT(*) as total'))
            ->groupBy('month_key', 'month')->orderBy('month_key')->get();

        // Build filter options only from destinations visible to this user.
        $destinationProvinceIds = (clone $baseQuery)->whereNotNull('new_province_id')->distinct()->pluck('new_province_id');
        $destinationDistrictIds = (clone $baseQuery)->whereNotNull('new_district_id')->distinct()->pluck('new_district_id');

        $destinationProvinces = DB::table('province')->whereIn('id', $destinationProvinceIds)->orderBy('name')->get();
        $destinationDistricts = DB::table('districts')->whereIn('id', $destinationDistrictIds)
            ->when($request->filled('destination_province_id'), function ($q) use ($request) {
                $q->where('province_id', $request->destination_province_id);
            })->orderBy('name')->get();

        $destinationTowns = (clone $baseQuery)->whereNotNull('new_town')->where('new_town', '<>', '')
            ->when($request->filled('destination_province_id'), function ($q) use ($request) {
                $q->where('new_province_id', $request->destination_province_id);
            })->when($request->filled('destination_district_id'), function ($q) use ($request) {
                $q->where('new_district_id', $request->destination_district_id);
            })->select('new_town')->distinct()->orderBy('new_town')->pluck('new_town');

        // Detailed list: only relocations into the selected destination area.
        $relocatedClientsQuery = (clone $baseQuery)->with([
            'client', 'previousProvince', 'previousDistrict', 'previousOffice',
            'newProvince', 'newDistrict', 'newOffice',
        ]);

        if ($request->filled('destination_province_id')) {
            $relocatedClientsQuery->where('new_province_id', $request->destination_province_id);
        }
        if ($request->filled('destination_district_id')) {
            $relocatedClientsQuery->where('new_district_id', $request->destination_district_id);
        }
        if ($request->filled('destination_town')) {
            $relocatedClientsQuery->where('new_town', $request->destination_town);
        }
        if ($request->filled('client_search')) {
            $search = trim($request->client_search);
            $relocatedClientsQuery->whereHas('client', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('nrc_number', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $relocatedClients = $relocatedClientsQuery->latest('relocation_date')->paginate(20)->withQueryString();

        return view('business-development.relocations.analytics', compact(
            'context', 'totalRelocations', 'uniqueClients', 'incomingRelocations', 'outgoingRelocations',
            'topDestinationProvinces', 'topDestinationDistricts', 'topDestinationTowns', 'topOriginProvinces',
            'monthlyTrend', 'destinationProvinces', 'destinationDistricts', 'destinationTowns', 'relocatedClients'
        ));
    }

    public function create()
    {
        $context = $this->accessContext();
        $clients = $this->clientQuery($context)->with('office')->orderBy('id', 'desc')->limit(1000)->get();
        $provinces = DB::table('province')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $offices = DB::table('offices')->where('active', 1)->orderBy('name')->get();

        return view('business-development.relocations.create', compact('clients', 'provinces', 'districts', 'offices', 'context'));
    }

    public function store(Request $request)
    {
        $context = $this->accessContext();
        $validated = $request->validate([
            'client_id' => 'required|integer', 'new_province_id' => 'required|exists:province,id',
            'new_district_id' => 'required|exists:districts,id', 'new_office_id' => 'nullable|exists:offices,id',
            'new_town' => 'required|string|max:191', 'relocation_date' => 'required|date',
            'reason' => 'nullable|string|max:191', 'notes' => 'nullable|string',
        ]);

        $client = $this->clientQuery($context)->with('office')->findOrFail($validated['client_id']);
        $districtBelongsToProvince = DB::table('districts')->where('id', $validated['new_district_id'])
            ->where('province_id', $validated['new_province_id'])->exists();
        abort_unless($districtBelongsToProvince, 422,
            'The selected destination district does not belong to the selected province.');

        if (!empty($validated['new_office_id'])) {
            $newOffice = DB::table('offices')->where('id', $validated['new_office_id'])->where('active', 1)->first();
            abort_unless($newOffice, 422, 'The selected destination branch is invalid or inactive.');
            abort_unless($newOffice->province_id == $validated['new_province_id'] &&
                $newOffice->district_id == $validated['new_district_id'], 422,
                'The selected destination branch does not belong to the selected district and province.');
        }

        $previousOffice = $client->office;
        $relocation = BdClientRelocation::create([
            'client_id' => $client->id,
            'previous_province_id' => optional($previousOffice)->province_id,
            'previous_district_id' => optional($previousOffice)->district_id,
            'previous_office_id' => $client->office_id,
            'previous_town' => $client->ward ?: $client->street,
            'previous_district' => $client->district,
            'previous_region' => $client->region,
            'new_province_id' => $validated['new_province_id'], 'new_district_id' => $validated['new_district_id'],
            'new_office_id' => $validated['new_office_id'] ?? null, 'new_town' => $validated['new_town'],
            'relocation_date' => $validated['relocation_date'], 'reason' => $validated['reason'] ?? null,
            'notes' => $validated['notes'] ?? null, 'recorded_by' => $context['user']->id,
        ]);

        return redirect()->route('business-development.relocations.show', $relocation->id)
            ->with('success', 'Client relocation recorded successfully.');
    }

    public function show($id)
    {
        $context = $this->accessContext();
        $relocation = $this->relocationQuery($context)->with([
            'client.office', 'previousProvince', 'previousDistrict', 'previousOffice',
            'newProvince', 'newDistrict', 'newOffice', 'recorder',
        ])->findOrFail($id);

        return view('business-development.relocations.show', compact('relocation', 'context'));
    }
}

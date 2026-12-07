<?php

namespace App\Http\Controllers\BusinessDevelopment;

use App\Http\Controllers\Controller;
use App\Helpers\GeneralHelper;
use App\Models\BdCompany;
use App\Models\BdCompanyLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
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
            403
        );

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

    private function companyQuery($context)
    {
        $query = BdCompany::query();

        if ($context['level'] === 'admin') {
            return $query;
        }

        $query->whereHas('locations', function ($q) use ($context) {
            if ($context['level'] === 'province') {
                $q->where('province_id', $context['province_id']);
            } elseif ($context['level'] === 'district') {
                $q->where('district_id', $context['district_id']);
            } elseif ($context['level'] === 'branch') {
                $q->where('office_id', $context['office_id']);
            } else {
                // Consultants can see companies they registered.
                $q->where('created_by', $context['user']->id);
            }
        });

        return $query;
    }

    public function index(Request $request)
    {
        $context = $this->accessContext();

        $query = $this->companyQuery($context)
            ->withCount('locations');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                    ->orWhere('industry', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('industry')) {
            $query->where('industry', $request->industry);
        }

        if ($request->filled('employer')) {
            $query->where('is_existing_employer', $request->employer);
        }

        $companies = $query->latest()->paginate(15)->withQueryString();

        $industries = DB::table('bd_companies')
            ->whereNotNull('industry')
            ->distinct()
            ->orderBy('industry')
            ->pluck('industry');

        return view('business-development.companies.index', compact(
            'companies',
            'industries'
        ));
    }

    public function create()
    {
        $context = $this->accessContext();

        $provinces = DB::table('province')->orderBy('name')->get();

        $districts = DB::table('districts')->orderBy('name')->get();

        $offices = DB::table('offices')
            ->where('active', 1)
            ->orderBy('name')
            ->get();

        if ($context['level'] === 'province') {
            $provinces = $provinces->where('id', $context['province_id']);
            $districts = $districts->where('province_id', $context['province_id']);
            $offices = $offices->where('province_id', $context['province_id']);
        } elseif ($context['level'] === 'district') {
            $districts = $districts->where('id', $context['district_id']);
            $offices = $offices->where('district_id', $context['district_id']);
        } elseif (in_array($context['level'], ['branch', 'consultant'])) {
            $provinces = $provinces->where('id', $context['province_id']);
            $districts = $districts->where('id', $context['district_id']);
            $offices = $offices->where('id', $context['office_id']);
        }

        return view('business-development.companies.create', compact(
            'provinces',
            'districts',
            'offices',
            'context'
        ));
    }

    public function store(Request $request)
    {
        $context = $this->accessContext();

        $validated = $request->validate([
            'company_name' => 'required|string|max:191',
            'industry' => 'nullable|string|max:150',
            'company_type' => 'nullable|string|max:100',
            'website' => 'nullable|string|max:191',
            'email' => 'nullable|email|max:191',
            'phone' => 'nullable|string|max:30',
            'is_existing_employer' => 'required|boolean',
            'employee_count' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',

            'location_name' => 'nullable|string|max:191',
            'location_type' => 'required|in:head_office,branch,factory,site,other',
            'address' => 'nullable|string',
            'town' => 'nullable|string|max:100',
            'province_id' => 'required|exists:province,id',
            'district_id' => 'required|exists:districts,id',
            'office_id' => 'nullable|exists:offices,id',
            'contact_person' => 'nullable|string|max:191',
            'contact_phone' => 'nullable|string|max:30',
            'contact_email' => 'nullable|email|max:191',
            'location_employee_count' => 'nullable|integer|min:0',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'location_notes' => 'nullable|string',
        ]);

        // Enforce geographical restrictions.
        if ($context['level'] === 'province') {
            abort_unless(
                $validated['province_id'] == $context['province_id'],
                403,
                'You cannot register a company outside your province.'
            );
        } elseif ($context['level'] === 'district') {
            abort_unless(
                $validated['district_id'] == $context['district_id'],
                403,
                'You cannot register a company outside your district.'
            );
        } elseif (in_array($context['level'], ['branch', 'consultant'])) {
            $validated['office_id'] = $context['office_id'];
            $validated['province_id'] = $context['province_id'];
            $validated['district_id'] = $context['district_id'];
        }

        $districtValid = DB::table('districts')
            ->where('id', $validated['district_id'])
            ->where('province_id', $validated['province_id'])
            ->exists();

        abort_unless(
            $districtValid,
            422,
            'The selected district does not belong to the selected province.'
        );

        if (!empty($validated['office_id'])) {
            $office = DB::table('offices')
                ->where('id', $validated['office_id'])
                ->first();

            abort_unless($office, 422, 'Invalid branch selected.');

            abort_unless(
                $office->province_id == $validated['province_id']
                    && $office->district_id == $validated['district_id'],
                422,
                'The selected branch does not match the selected location.'
            );
        }

        DB::transaction(function () use ($validated, $context) {
            $company = BdCompany::create([
                'company_name' => $validated['company_name'],
                'industry' => $validated['industry'] ?? null,
                'company_type' => $validated['company_type'] ?? null,
                'website' => $validated['website'] ?? null,
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'is_existing_employer' => $validated['is_existing_employer'],
                'employee_count' => $validated['employee_count'] ?? null,
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
                'created_by' => $context['user']->id,
            ]);

            $company->locations()->create([
                'location_name' => $validated['location_name'] ?? null,
                'location_type' => $validated['location_type'],
                'address' => $validated['address'] ?? null,
                'town' => $validated['town'] ?? null,
                'province_id' => $validated['province_id'],
                'district_id' => $validated['district_id'],
                'office_id' => $validated['office_id'] ?? null,
                'contact_person' => $validated['contact_person'] ?? null,
                'contact_phone' => $validated['contact_phone'] ?? null,
                'contact_email' => $validated['contact_email'] ?? null,
                'employee_count' => $validated['location_employee_count'] ?? null,
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'notes' => $validated['location_notes'] ?? null,
                'created_by' => $context['user']->id,
            ]);
        });

        return redirect()
            ->route('business-development.companies.index')
            ->with('success', 'Company registered successfully.');
    }
}

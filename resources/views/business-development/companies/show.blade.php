
@extends('layouts.master')

@section('title', $company->company_name)

@section('content')

<section class="content-header">
    <h1>
        {{ $company->company_name }}
        <small>Company Profile</small>
    </h1>

    <ol class="breadcrumb">
        <li>
            <a href="{{ url('/business-development') }}">Business Development</a>
        </li>
        <li>
            <a href="{{ route('business-development.companies.index') }}">
                Company Intelligence
            </a>
        </li>
        <li class="active">Company Profile</li>
    </ol>
</section>

<section class="content">

    {{-- Back button --}}
    <div class="row">
        <div class="col-md-12">
            <a href="{{ route('business-development.companies.index') }}"
               class="btn btn-default"
               style="margin-bottom: 15px;">
                <i class="fa fa-arrow-left"></i> Back to Companies
            </a>
        </div>
    </div>

    {{-- Company overview --}}
    <div class="row">

        <div class="col-md-8">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-building"></i> Company Information
                    </h3>

                    <div class="box-tools pull-right">
                        @if($company->status == 'active')
                            <span class="label label-success">Active</span>
                        @else
                            <span class="label label-default">
                                {{ ucfirst($company->status) }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="box-body">

                    <h2 style="margin-top: 0; color: #00a04a;">
                        {{ $company->company_name }}
                    </h2>

                    <p class="text-muted">
                        {{ $company->industry ?: 'Industry not specified' }}
                        @if($company->company_type)
                            &bull; {{ $company->company_type }}
                        @endif
                    </p>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <strong>Industry</strong>
                            <p>{{ $company->industry ?: '—' }}</p>
                        </div>

                        <div class="col-md-6">
                            <strong>Company Type</strong>
                            <p>{{ $company->company_type ?: '—' }}</p>
                        </div>

                        <div class="col-md-6">
                            <strong>Phone</strong>
                            <p>{{ $company->phone ?: '—' }}</p>
                        </div>

                        <div class="col-md-6">
                            <strong>Email</strong>
                            <p>
                                @if($company->email)
                                    <a href="mailto:{{ $company->email }}">
                                        {{ $company->email }}
                                    </a>
                                @else
                                    —
                                @endif
                            </p>
                        </div>

                        <div class="col-md-6">
                            <strong>Website</strong>
                            <p>
                                @if($company->website)
                                    <a href="{{ $company->website }}" target="_blank">
                                        {{ $company->website }}
                                        <i class="fa fa-external-link"></i>
                                    </a>
                                @else
                                    —
                                @endif
                            </p>
                        </div>

                        <div class="col-md-6">
                            <strong>Total Employees</strong>
                            <p>
                                {{ $company->employee_count !== null
                                    ? number_format($company->employee_count)
                                    : 'Not specified' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <strong>Existing Client Employer</strong>
                            <p>
                                @if($company->is_existing_employer)
                                    <span class="label label-success">Yes</span>
                                @else
                                    <span class="label label-default">No</span>
                                @endif
                            </p>
                        </div>

                        <div class="col-md-6">
                            <strong>Date Registered</strong>
                            <p>
                                {{ $company->created_at
                                    ? $company->created_at->format('d M Y')
                                    : '—' }}
                            </p>
                        </div>
                    </div>

                    @if($company->notes)
                        <hr>

                        <strong>Additional Notes</strong>
                        <p style="white-space: pre-line;">
                            {{ $company->notes }}
                        </p>
                    @endif

                </div>
            </div>
        </div>

        {{-- Summary --}}
        <div class="col-md-4">

            <div class="small-box bg-green">
                <div class="inner">
                    <h3>{{ $company->locations->count() }}</h3>
                    <p>Registered Locations</p>
                </div>
                <div class="icon">
                    <i class="fa fa-map-marker"></i>
                </div>
            </div>

            <div class="small-box bg-aqua">
                <div class="inner">
                    <h3>
                        {{ number_format($company->locations->sum('employee_count')) }}
                    </h3>
                    <p>Employees Across Locations</p>
                </div>
                <div class="icon">
                    <i class="fa fa-users"></i>
                </div>
            </div>

            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Registration Information</h3>
                </div>

                <div class="box-body">
                    <p>
                        <strong>Company ID:</strong>
                        #{{ $company->id }}
                    </p>

                    <p>
                        <strong>Registered:</strong>
                        {{ $company->created_at
                            ? $company->created_at->format('d M Y, H:i')
                            : '—' }}
                    </p>

                    <p>
                        <strong>Last Updated:</strong>
                        {{ $company->updated_at
                            ? $company->updated_at->format('d M Y, H:i')
                            : '—' }}
                    </p>
                </div>
            </div>

        </div>
    </div>

    {{-- Company locations --}}
    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title">
                <i class="fa fa-map-marker"></i> Company Locations
            </h3>

            <span class="label label-info pull-right">
                {{ $company->locations->count() }} Locations
            </span>
        </div>

        <div class="box-body">

            @forelse($company->locations as $location)

                <div class="panel panel-default"
                     style="border-left: 4px solid #00a04a;">

                    <div class="panel-heading">
                        <strong>
                            {{ $location->location_name ?: $company->company_name }}
                        </strong>

                        <span class="label label-success pull-right">
                            {{ ucwords(str_replace('_', ' ', $location->location_type)) }}
                        </span>
                    </div>

                    <div class="panel-body">

                        <div class="row">

                            <div class="col-md-6">
                                <h4>
                                    <i class="fa fa-map-marker text-green"></i>
                                    Location Details
                                </h4>

                                <p>
                                    <strong>Address:</strong><br>
                                    {{ $location->address ?: '—' }}
                                </p>

                                <p>
                                    <strong>Town:</strong>
                                    {{ $location->town ?: '—' }}
                                </p>

                                <p>
                                    <strong>Province:</strong>
                                    {{ optional($location->province)->name ?: '—' }}
                                </p>

                                <p>
                                    <strong>District:</strong>
                                    {{ optional($location->district)->name ?: '—' }}
                                </p>

                                <p>
                                    <strong>Employees:</strong>
                                    {{ $location->employee_count !== null
                                        ? number_format($location->employee_count)
                                        : 'Not specified' }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <h4>
                                    <i class="fa fa-user text-green"></i>
                                    Location Contact
                                </h4>

                                <p>
                                    <strong>Contact Person:</strong><br>
                                    {{ $location->contact_person ?: '—' }}
                                </p>

                                <p>
                                    <strong>Phone:</strong><br>
                                    @if($location->contact_phone)
                                        <a href="tel:{{ $location->contact_phone }}">
                                            {{ $location->contact_phone }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </p>

                                <p>
                                    <strong>Email:</strong><br>
                                    @if($location->contact_email)
                                        <a href="mailto:{{ $location->contact_email }}">
                                            {{ $location->contact_email }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </p>
                            </div>

                        </div>

                        @if($location->notes)
                            <hr>
                            <strong>Location Notes</strong>
                            <p style="white-space: pre-line;">
                                {{ $location->notes }}
                            </p>
                        @endif

                    </div>
                </div>

            @empty

                <div class="text-center text-muted" style="padding: 30px;">
                    <i class="fa fa-map-marker fa-3x"></i>
                    <h4>No Locations Registered</h4>
                    <p>This company does not have any registered locations yet.</p>
                </div>

            @endforelse

        </div>
    </div>

</section>

@endsection

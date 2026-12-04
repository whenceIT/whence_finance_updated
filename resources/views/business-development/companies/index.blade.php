
@extends('layouts.master')

@section('title', 'Company Intelligence')

@section('content')
<section class="content-header">
    <h1>
        Company Intelligence
        <small>Database of companies and business opportunities</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ url('/business-development') }}">Business Development</a></li>
        <li class="active">Company Intelligence</li>
    </ol>
</section>

<section class="content">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-4 col-sm-6">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3>{{ $companies->total() }}</h3>
                    <p>Registered Companies</p>
                </div>
                <div class="icon">
                    <i class="fa fa-building"></i>
                </div>
            </div>
        </div>

        <div class="col-md-8 col-sm-6 text-right">
            <a href="{{ route('business-development.existing-clients.index') }}"
               class="btn btn-info"
               style="margin-right: 8px;">
                <i class="fa fa-bar-chart"></i> Existing Clients Dashboard
            </a>

            <a href="{{ route('business-development.companies.create') }}"
               class="btn btn-success">
                <i class="fa fa-plus"></i> Register Company
            </a>
        </div>
    </div>

    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title">Companies Database</h3>
        </div>

        <div class="box-body">

            <form method="GET"
                  action="{{ route('business-development.companies.index') }}"
                  class="row">

                <div class="col-md-4">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search company name, industry or phone..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="industry" class="form-control">
                        <option value="">All Industries</option>
                        @foreach($industries as $industry)
                            <option value="{{ $industry }}"
                                {{ request('industry') == $industry ? 'selected' : '' }}>
                                {{ $industry }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="employer" class="form-control">
                        <option value="">All Companies</option>
                        <option value="1" {{ request('employer') === '1' ? 'selected' : '' }}>
                            Existing Client Employers
                        </option>
                        <option value="0" {{ request('employer') === '0' ? 'selected' : '' }}>
                            Other Companies
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-default btn-block">
                        <i class="fa fa-search"></i> Search
                    </button>
                </div>
            </form>

            <hr>

            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Industry</th>
                            <th>Phone</th>
                            <th>Locations</th>
                            <th>Employer</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($companies as $company)
                            <tr>
                                <td>
                                    <strong>{{ $company->company_name }}</strong>
                                    @if($company->website)
                                        <br>
                                        <small>
                                            <a href="{{ $company->website }}" target="_blank">
                                                {{ $company->website }}
                                            </a>
                                        </small>
                                    @endif
                                </td>
                                <td>{{ $company->industry ?: '—' }}</td>
                                <td>{{ $company->phone ?: '—' }}</td>
                                <td>
                                    <span class="label label-info">
                                        {{ $company->locations_count }}
                                    </span>
                                </td>
                                <td>
                                    @if($company->is_existing_employer)
                                        <span class="label label-success">Yes</span>
                                    @else
                                        <span class="label label-default">No</span>
                                    @endif
                                </td>
                                <td>
                                    @if($company->status == 'active')
                                        <span class="label label-success">Active</span>
                                    @else
                                        <span class="label label-default">
                                            {{ ucfirst($company->status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No companies found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-center">
                {{ $companies->appends(request()->query())->links() }}
            </div>

        </div>
    </div>
</section>
@endsection

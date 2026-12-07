
@extends('layouts.master')

@section('content')

<style>
    .ec-stat-card {
        background: #fff;
        border-radius: 5px;
        padding: 20px;
        margin-bottom: 20px;
        border-left: 4px solid #00a04a;
        box-shadow: 0 1px 4px rgba(0,0,0,.08);
    }

    .ec-stat-card h3 {
        margin: 8px 0 3px;
        font-size: 27px;
        font-weight: 700;
        color: #333;
    }

    .ec-stat-card p {
        margin: 0;
        color: #777;
    }

    .ec-stat-icon {
        float: right;
        font-size: 28px;
        color: #00a04a;
        opacity: .7;
    }

    .ec-panel {
        background: #fff;
        border-radius: 5px;
        margin-bottom: 20px;
        box-shadow: 0 1px 4px rgba(0,0,0,.08);
    }

    .ec-panel-heading {
        padding: 15px 18px;
        border-bottom: 1px solid #eee;
        font-weight: 600;
        font-size: 15px;
    }

    .ec-panel-body {
        padding: 18px;
    }

    .ec-bar-row {
        margin-bottom: 16px;
    }

    .ec-bar-label {
        display: flex;
        justify-content: space-between;
        margin-bottom: 5px;
        font-size: 13px;
    }

    .ec-bar-track {
        height: 9px;
        background: #eee;
        border-radius: 10px;
        overflow: hidden;
    }

    .ec-bar-fill {
        height: 100%;
        background: #00a04a;
        border-radius: 10px;
    }

    .ec-filter {
        background: #fff;
        padding: 18px;
        border-radius: 5px;
        margin-bottom: 20px;
        box-shadow: 0 1px 4px rgba(0,0,0,.08);
    }

    .ec-table th {
        background: #f8f9fa;
        color: #555;
    }

    .ec-empty {
        padding: 25px;
        text-align: center;
        color: #888;
    }

    .ec-section-title {
        font-size: 18px;
        font-weight: 600;
        margin: 5px 0 15px;
    }
</style>

<section class="content-header">
    <h1>
        Existing Clients Dashboard
        <small>Understand our existing client base and identify companies to target</small>
    </h1>
</section>

<section class="content">

    {{-- Filters --}}
    <div class="ec-filter">
        <form method="GET" action="{{ route('business-development.existing-clients.index') }}">
            <div class="row">

                <div class="col-md-3">
                    <label>Province</label>
                    <select name="province" class="form-control">
                        <option value="">All accessible provinces</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province }}"
                                {{ $selectedProvince == $province ? 'selected' : '' }}>
                                {{ $province }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>District</label>
                    <select name="district" class="form-control">
                        <option value="">All accessible districts</option>
                        @foreach($districts as $district)
                            <option value="{{ $district }}"
                                {{ $selectedDistrict == $district ? 'selected' : '' }}>
                                {{ $district }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Branch</label>
                    <select name="office_id" class="form-control">
                        <option value="">All accessible branches</option>
                        @foreach($offices as $office)
                            <option value="{{ $office->id }}"
                                {{ $selectedOffice == $office->id ? 'selected' : '' }}>
                                {{ $office->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-filter"></i> Apply Filters
                        </button>

                        <a href="{{ route('business-development.existing-clients.index') }}"
                           class="btn btn-default">
                            Reset
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>

    {{-- Summary cards --}}
    <div class="row">

        <div class="col-md-4 col-sm-6">
            <div class="ec-stat-card">
                <i class="fa fa-users ec-stat-icon"></i>
                <p>Active Clients</p>
                <h3>{{ number_format($totalClients) }}</h3>
                <small>Clients in selected area</small>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="ec-stat-card">
                <i class="fa fa-building ec-stat-icon"></i>
                <p>Unique Workplaces</p>
                <h3>{{ number_format($employerCount) }}</h3>
                <small>Recorded client workplaces</small>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="ec-stat-card">
                <i class="fa fa-briefcase ec-stat-icon"></i>
                <p>Business Types</p>
                <h3>{{ number_format($businessCount) }}</h3>
                <small>Recorded client business types</small>
            </div>
        </div>

    </div>

    {{-- Employer rankings --}}
    <div class="row">

        <div class="col-md-7">
            <div class="ec-panel">
                <div class="ec-panel-heading">
                    <i class="fa fa-building text-green"></i>
                    Top Workplaces
                    <small class="pull-right text-muted">By client count</small>
                </div>

                <div class="ec-panel-body">

                    @if($employers->count())
                        @php
                            $maxEmployerCount = max(1, (int) $employers->max('client_count'));
                        @endphp

                        @foreach($employers as $employer)
                            <div class="ec-bar-row">
                                <div class="ec-bar-label">
                                    <strong>{{ $employer->company_name }}</strong>
                                    <span>
                                        {{ number_format($employer->client_count) }}
                                        {{ $employer->client_count == 1 ? 'client' : 'clients' }}
                                    </span>
                                </div>

                                <div class="ec-bar-track">
                                    <div class="ec-bar-fill"
                                         style="width: {{ ($employer->client_count / $maxEmployerCount) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="ec-empty">
                            No workplace information found in this area.
                        </div>
                    @endif

                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="ec-panel">
                <div class="ec-panel-heading">
                    <i class="fa fa-briefcase text-green"></i>
                    Top Business Types
                </div>

                <div class="ec-panel-body">

                    @if($businesses->count())
                        @php
                            $maxBusinessCount = max(1, (int) $businesses->max('client_count'));
                        @endphp

                        @foreach($businesses as $business)
                            <div class="ec-bar-row">
                                <div class="ec-bar-label">
                                    <strong>{{ $business->company_name }}</strong>
                                    <span>{{ number_format($business->client_count) }}</span>
                                </div>

                                <div class="ec-bar-track">
                                    <div class="ec-bar-fill"
                                         style="width: {{ ($business->client_count / $maxBusinessCount) * 100 }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="ec-empty">
                            No business type information found.
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>

    {{-- Geographical breakdown --}}
    <h3 class="ec-section-title">Geographical Distribution</h3>

    <div class="row">

        <div class="col-md-4">
            <div class="ec-panel">
                <div class="ec-panel-heading">By Province</div>
                <div class="table-responsive">
                    <table class="table table-hover ec-table">
                        <thead>
                            <tr>
                                <th>Province</th>
                                <th class="text-right">Clients</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($byProvince as $item)
                                <tr>
                                    <td>{{ $item->region }}</td>
                                    <td class="text-right">
                                        {{ number_format($item->client_count) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="ec-empty">No data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ec-panel">
                <div class="ec-panel-heading">By District</div>
                <div class="table-responsive">
                    <table class="table table-hover ec-table">
                        <thead>
                            <tr>
                                <th>District</th>
                                <th class="text-right">Clients</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($byDistrict as $item)
                                <tr>
                                    <td>{{ $item->district }}</td>
                                    <td class="text-right">
                                        {{ number_format($item->client_count) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="ec-empty">No data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ec-panel">
                <div class="ec-panel-heading">By Branch</div>
                <div class="table-responsive">
                    <table class="table table-hover ec-table">
                        <thead>
                            <tr>
                                <th>Branch</th>
                                <th class="text-right">Clients</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($byBranch as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td class="text-right">
                                        {{ number_format($item->client_count) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="ec-empty">No data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</section>

@endsection

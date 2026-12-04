
@extends('layouts.master')

@section('title', 'Business Development')

@section('content')

<style>
    .bd-dashboard .info-box {
        min-height: 105px;
        border-radius: 4px;
    }

    .bd-dashboard .info-box-number {
        font-size: 25px;
    }

    .bd-dashboard .box {
        border-top: 3px solid #00a04a;
        border-radius: 4px;
    }

    .bd-dashboard .box-header {
        padding: 15px;
    }

    .bd-dashboard .box-title {
        font-weight: 600;
    }

    .bd-dashboard .dashboard-header {
        background: #fff;
        padding: 20px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 4px solid #00a04a;
    }

    .bd-dashboard .dashboard-header h3 {
        margin-top: 0;
        font-weight: 600;
    }

    .bd-dashboard .small-box {
        border-radius: 4px;
    }

    .bd-dashboard .small-box h3 {
        font-size: 30px;
    }

    .bd-dashboard .table td {
        vertical-align: middle !important;
    }

    .bd-dashboard .status-row {
        margin-bottom: 15px;
    }

    .bd-dashboard .status-row:last-child {
        margin-bottom: 0;
    }

    .bd-dashboard .status-label {
        text-transform: capitalize;
        font-weight: 600;
    }

    .bd-dashboard .empty-state {
        padding: 30px 15px;
        text-align: center;
        color: #999;
    }

    .bd-dashboard .empty-state i {
        font-size: 35px;
        margin-bottom: 10px;
        display: block;
    }

    .bd-dashboard .section-link {
        font-size: 12px;
        font-weight: 600;
    }

    .bd-dashboard .quick-link {
        display: block;
        padding: 15px;
        border: 1px solid #eee;
        border-radius: 4px;
        margin-bottom: 10px;
        color: #444;
        transition: background .2s;
    }

    .bd-dashboard .quick-link:hover {
        background: #f5f9f6;
        text-decoration: none;
        border-color: #00a04a;
    }

    .bd-dashboard .quick-link i {
        margin-right: 10px;
        color: #00a04a;
    }

    .bd-dashboard .quick-link small {
        display: block;
        color: #999;
        margin-left: 25px;
        margin-top: 3px;
    }

    .bd-dashboard .overdue {
        color: #dd4b39;
        font-weight: 600;
    }

    .bd-dashboard .due-today {
        color: #d58512;
        font-weight: 600;
    }

    .bd-dashboard .upcoming {
        color: #00a04a;
        font-weight: 600;
    }
</style>

<div class="bd-dashboard">

    {{-- Dashboard heading --}}
    <div class="dashboard-header">
        <div class="row">
            <div class="col-md-8">
                <h3>Business Development</h3>
                <p class="text-muted" style="margin-bottom: 0;">
                    Monitor prospective clients, identify business opportunities
                    and manage follow-ups across your area of responsibility.
                </p>
            </div>

            <div class="col-md-4 text-right">
                <span class="label label-success"
                      style="font-size: 12px; padding: 8px 12px;">
                    {{ $accessLevel }} Access
                </span>
                <p class="text-muted" style="margin-top: 8px;">
                    Welcome, {{ $user->first_name ?? $user->name ?? 'User' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Main statistics --}}
    <div class="row">

        <div class="col-lg-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-green">
                    <i class="fa fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Prospective Clients</span>
                    <span class="info-box-number">
                        {{ number_format($prospectStats['total']) }}
                    </span>
                    <small>{{ $prospectStats['new'] }} new prospects</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-blue">
                    <i class="fa fa-building"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Companies Identified</span>
                    <span class="info-box-number">
                        {{ number_format($companyStats['total']) }}
                    </span>
                    <small>{{ $companyStats['locations'] }} locations identified</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-yellow">
                    <i class="fa fa-calendar-check-o"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Follow-ups</span>
                    <span class="info-box-number">
                        {{ number_format($followUpStats['total']) }}
                    </span>
                    <small>{{ $followUpStats['today'] }} due today</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6">
            <div class="info-box">
                <span class="info-box-icon bg-red">
                    <i class="fa fa-exclamation-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Overdue Follow-ups</span>
                    <span class="info-box-number">
                        {{ number_format($followUpStats['overdue']) }}
                    </span>
                    <small>Require attention</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Prospect and company summaries --}}
    <div class="row">

        <div class="col-md-6">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-users text-green"></i>
                        Prospective Clients
                    </h3>

                    <div class="box-tools pull-right">
                        <a href="{{ route('business-development.prospects.index') }}"
                           class="section-link">
                            View All <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="box-body">

                    <div class="row text-center">

                        <div class="col-xs-4">
                            <h3 class="text-green">
                                {{ $prospectStats['new'] }}
                            </h3>
                            <small>New</small>
                        </div>

                        <div class="col-xs-4">
                            <h3 class="text-yellow">
                                {{ $prospectStats['interested'] }}
                            </h3>
                            <small>Interested</small>
                        </div>

                        <div class="col-xs-4">
                            <h3 class="text-blue">
                                {{ $prospectStats['converted'] }}
                            </h3>
                            <small>Converted</small>
                        </div>

                    </div>

                    <hr>

                    <a href="{{ route('business-development.prospects.create') }}"
                       class="btn btn-success btn-block">
                        <i class="fa fa-plus"></i> Register New Prospect
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-building text-blue"></i>
                        Company Intelligence
                    </h3>

                    <div class="box-tools pull-right">
                        <a href="{{ route('business-development.companies.index') }}"
                           class="section-link">
                            View All <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="box-body">

                    <div class="row text-center">

                        <div class="col-xs-4">
                            <h3 class="text-blue">
                                {{ $companyStats['total'] }}
                            </h3>
                            <small>Total Companies</small>
                        </div>

                        <div class="col-xs-4">
                            <h3 class="text-green">
                                {{ $companyStats['potential_companies'] }}
                            </h3>
                            <small>Potential Companies</small>
                        </div>

                        <div class="col-xs-4">
                            <h3 class="text-yellow">
                                {{ $companyStats['existing_employers'] }}
                            </h3>
                            <small>Existing Employers</small>
                        </div>

                    </div>

                    <hr>

                    <a href="{{ route('business-development.companies.create') }}"
                       class="btn btn-primary btn-block">
                        <i class="fa fa-plus"></i> Register New Company
                    </a>

                </div>
            </div>
        </div>

    </div>

    {{-- Recent records --}}
    <div class="row">

        {{-- Recent prospects --}}
        <div class="col-md-6">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Recently Added Prospects</h3>
                    <div class="box-tools pull-right">
                        <a href="{{ route('business-development.prospects.index') }}">
                            View All
                        </a>
                    </div>
                </div>

                <div class="box-body table-responsive no-padding">
                    @if($recentProspects->count())

                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Branch</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($recentProspects as $prospect)
                                    <tr>
                                        <td>
                                            <strong>{{ $prospect->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ $prospect->phone }}
                                            </small>
                                        </td>

                                        <td>
                                            {{ optional($prospect->office)->name ?? 'Not specified' }}
                                        </td>

                                        <td>
                                            @php
                                                $statusColors = [
                                                    'new' => 'success',
                                                    'contacted' => 'info',
                                                    'interested' => 'primary',
                                                    'follow-up' => 'warning',
                                                    'not_interested' => 'danger',
                                                    'converted' => 'success',
                                                ];
                                            @endphp

                                            <span class="label label-{{ $statusColors[$prospect->status] ?? 'default' }}">
                                                {{ ucfirst(str_replace('_', ' ', $prospect->status)) }}
                                            </span>
                                        </td>

                                        <td>
                                            <a href="{{ route('business-development.prospects.show', $prospect->id) }}"
                                               class="btn btn-xs btn-default">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    @else
                        <div class="empty-state">
                            <i class="fa fa-users"></i>
                            No prospective clients have been registered yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Recent companies --}}
        <div class="col-md-6">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Recently Identified Companies</h3>
                    <div class="box-tools pull-right">
                        <a href="{{ route('business-development.companies.index') }}">
                            View All
                        </a>
                    </div>
                </div>

                <div class="box-body table-responsive no-padding">
                    @if($recentCompanies->count())

                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Company</th>
                                    <th>Industry</th>
                                    <th>Locations</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($recentCompanies as $company)
                                    <tr>
                                        <td>
                                            <strong>{{ $company->company_name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ $company->phone ?? 'No phone recorded' }}
                                            </small>
                                        </td>

                                        <td>{{ $company->industry ?? 'Not specified' }}</td>

                                        <td>
                                            <span class="label label-info">
                                                {{ $company->locations_count }}
                                            </span>
                                        </td>

                                        <td>
                                            <a href="{{ route('business-development.companies.show', $company->id) }}"
                                               class="btn btn-xs btn-default">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    @else
                        <div class="empty-state">
                            <i class="fa fa-building"></i>
                            No companies have been registered yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- Follow-up management and status breakdown --}}
    <div class="row">

        {{-- Follow-ups --}}
        <div class="col-md-8">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-calendar text-yellow"></i>
                        Follow-ups Requiring Attention
                    </h3>

                    <div class="box-tools pull-right">
                        <a href="{{ route('business-development.follow-ups.index') }}">
                            Manage Follow-ups
                        </a>
                    </div>
                </div>

                <div class="box-body table-responsive no-padding">

                    @if($attentionFollowUps->count())

                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Prospect</th>
                                    <th>Follow-up Date</th>
                                    <th>Outcome / Notes</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($attentionFollowUps as $activity)
                                    @php
                                        $followUpDate = \Carbon\Carbon::parse($activity->next_follow_up_at);

                                        if ($followUpDate->isPast() && !$followUpDate->isToday()) {
                                            $followUpClass = 'overdue';
                                            $followUpLabel = 'Overdue';
                                        } elseif ($followUpDate->isToday()) {
                                            $followUpClass = 'due-today';
                                            $followUpLabel = 'Due today';
                                        } else {
                                            $followUpClass = 'upcoming';
                                            $followUpLabel = 'Upcoming';
                                        }
                                    @endphp

                                    <tr>
                                        <td>
                                            <strong>
                                                {{ optional($activity->prospect)->full_name ?? 'Prospect unavailable' }}
                                            </strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ optional($activity->prospect)->phone }}
                                            </small>
                                        </td>

                                        <td>
                                            <span class="{{ $followUpClass }}">
                                                {{ $followUpDate->format('d M Y, h:i A') }}
                                            </span>
                                            <br>
                                            <small class="{{ $followUpClass }}">
                                                {{ $followUpLabel }}
                                            </small>
                                        </td>

                                        <td>
                                            {{ $activity->outcome ?: \Illuminate\Support\Str::limit($activity->notes, 50) }}
                                        </td>

                                        <td>
                                            @if($activity->prospect)
                                                <a href="{{ route('business-development.prospects.show', $activity->prospect->id) }}"
                                                   class="btn btn-xs btn-default">
                                                    View
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    @else
                        <div class="empty-state">
                            <i class="fa fa-calendar-check-o"></i>
                            No follow-ups currently require attention.
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- Prospect status breakdown --}}
        <div class="col-md-4">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Prospect Status Breakdown</h3>
                </div>

                <div class="box-body">

                    @if($prospectStatusBreakdown->count())

                        @foreach($prospectStatusBreakdown as $status)
                            @php
                                $percentage = $prospectStats['total'] > 0
                                    ? ($status->total / $prospectStats['total']) * 100
                                    : 0;

                                $progressColors = [
                                    'new' => 'success',
                                    'contacted' => 'info',
                                    'interested' => 'primary',
                                    'follow-up' => 'warning',
                                    'not_interested' => 'danger',
                                    'converted' => 'success',
                                ];

                                $progressColor = $progressColors[$status->status] ?? 'primary';
                            @endphp

                            <div class="status-row">

                                <div class="clearfix">
                                    <span class="status-label pull-left">
                                        {{ ucfirst(str_replace('_', ' ', $status->status)) }}
                                    </span>

                                    <strong class="pull-right">
                                        {{ $status->total }}
                                    </strong>
                                </div>

                                <div class="progress progress-sm"
                                     style="margin-top: 7px; margin-bottom: 0;">
                                    <div class="progress-bar progress-bar-{{ $progressColor }}"
                                         role="progressbar"
                                         aria-valuenow="{{ $percentage }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100"
                                         style="width: {{ $percentage }}%;">
                                    </div>
                                </div>

                            </div>
                        @endforeach

                    @else
                        <div class="empty-state">
                            <i class="fa fa-bar-chart"></i>
                            No prospect data available.
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>

    {{-- Quick navigation --}}
    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Quick Actions</h3>
                </div>

                <div class="box-body">
                    <div class="row">

                        <div class="col-md-3 col-sm-6">
                            <a class="quick-link"
                               href="{{ route('business-development.prospects.index') }}">
                                <i class="fa fa-users"></i>
                                View Prospects
                                <small>Manage prospective clients</small>
                            </a>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <a class="quick-link"
                               href="{{ route('business-development.prospects.assignments') }}">
                                <i class="fa fa-user-plus"></i>
                                Prospect Assignments
                                <small>Manage consultant assignments</small>
                            </a>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <a class="quick-link"
                               href="{{ route('business-development.follow-ups.index') }}">
                                <i class="fa fa-calendar-check-o"></i>
                                Follow-up Management
                                <small>Track outstanding follow-ups</small>
                            </a>
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <a class="quick-link"
                               href="{{ route('business-development.companies.index') }}">
                                <i class="fa fa-building"></i>
                                Company Intelligence
                                <small>Explore identified companies</small>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

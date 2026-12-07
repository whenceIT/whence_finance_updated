@extends('layouts.master')

@section('title')
    Performance Operations Administrator Dashboard
@endsection

@section('content')
<section class="content-header">
    <h1>
    
        <small>Province, Branch and Consultant Performance Breakdown from {{$start_date}} to {{$end_date}} </small>
    </h1>
</section>

<section class="content">

{{-- ========================================================= --}}
{{-- CONSULTANT TARGET EARLY WARNING --}}
{{-- ========================================================= --}}

<div class="box box-danger">

    <div class="box-header with-border"
         onclick="toggleEarlyWarning()"
         style="cursor:pointer;">

        <h3 class="box-title">
            <i class="fa fa-warning"></i>
            Target Early Warning
        </h3>

        <div class="box-tools pull-right">

            @php
                $earlyWarnings = $targetEarlyWarnings ?? [];

                $warningCount = collect($earlyWarnings)
                    ->where('warning', true)
                    ->count();

                $noDataCount = collect($earlyWarnings)
                    ->where('status', 'no_data')
                    ->count();
            @endphp

            <span class="label label-danger"
                  style="font-size:13px; padding:6px 10px;">

                {{ $warningCount }} Warning(s)

            </span>

            <button type="button"
                    class="btn btn-box-tool"
                    onclick="event.stopPropagation(); toggleEarlyWarning();">

                <i id="earlyWarningArrow"
                   class="fa fa-chevron-down"></i>

            </button>

        </div>

    </div>


    <div class="box-body"
         id="earlyWarningBody"
         style="display:none;">


        @if(!empty($earlyWarnings) && count($earlyWarnings) > 0)


            {{-- LEGEND --}}
            <div style="
                margin-bottom:15px;
                padding:10px;
                background:#f9f9f9;
                border:1px solid #ddd;
                border-radius:4px;
            ">

                <strong style="margin-right:15px;">
                    Target History:
                </strong>

                <span style="margin-right:15px;">
                    <span style="
                        display:inline-block;
                        width:14px;
                        height:14px;
                        border-radius:50%;
                        background:#00a65a;
                        margin-right:4px;
                        vertical-align:middle;
                    "></span>

                    Met
                </span>


                <span style="margin-right:15px;">
                    <span style="
                        display:inline-block;
                        width:14px;
                        height:14px;
                        border-radius:50%;
                        background:#dd4b39;
                        margin-right:4px;
                        vertical-align:middle;
                    "></span>

                    Missed
                </span>


                <span>
                    <span style="
                        display:inline-block;
                        width:14px;
                        height:14px;
                        border-radius:50%;
                        background:#999;
                        margin-right:4px;
                        vertical-align:middle;
                    "></span>

                    No Data
                </span>

            </div>


            {{-- ACTUAL WARNINGS --}}
            @if($warningCount > 0)

                <div class="alert alert-danger"
                     style="margin-bottom:15px;">

                    <i class="fa fa-exclamation-triangle"></i>

                    <strong>Early Warning:</strong>

                    The following loan consultants have missed their
                    target for <strong>two consecutive cycles</strong>
                    and require attention.

                </div>

            @endif


            {{-- NOT ENOUGH HISTORY --}}
            @if($noDataCount > 0)

                <div class="alert alert-info"
                     style="margin-bottom:15px;">

                    <i class="fa fa-info-circle"></i>

                    <strong>Note:</strong>

                    Some consultants do not yet have enough target
                    history to determine whether they have missed
                    two consecutive targets.

                </div>

            @endif


            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead style="background:#f4f4f4;">

                        <tr>

                            <th style="width:40px;">
                                #
                            </th>

                            <th>
                                Consultant
                            </th>

                            <th>
                                Branch
                            </th>

                            <th>
                                Target History
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($earlyWarnings as $index => $warning)

                            @php

                                $history =
                                    $warning['target_history'] ?? [];

                                $isWarning =
                                    !empty($warning['warning']);

                                $status =
                                    $warning['status'] ?? '';

                            @endphp


                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>


                                <td>

                                    <strong>
                                        {{ $warning['name'] ?? 'N/A' }}
                                    </strong>

                                </td>


                                <td>

                                    {{ $warning['office_name']
                                        ?? $warning['office_id']
                                        ?? 'N/A' }}

                                </td>


                                {{-- TARGET HISTORY --}}
                                <td>

                                    <div style="
                                        white-space:nowrap;
                                        margin-bottom:4px;
                                    ">

                                        @foreach($history as $value)

                                            @if((int)$value === 1)

                                                {{-- TARGET MET --}}

                                                <span
                                                    title="Target Met"
                                                    style="
                                                        display:inline-block;
                                                        width:16px;
                                                        height:16px;
                                                        border-radius:50%;
                                                        background:#00a65a;
                                                        margin-right:4px;
                                                        vertical-align:middle;
                                                    ">
                                                </span>


                                            @elseif((int)$value === 0)

                                                {{-- TARGET MISSED --}}

                                                <span
                                                    title="Target Missed"
                                                    style="
                                                        display:inline-block;
                                                        width:16px;
                                                        height:16px;
                                                        border-radius:50%;
                                                        background:#dd4b39;
                                                        margin-right:4px;
                                                        vertical-align:middle;
                                                    ">
                                                </span>


                                            @elseif((int)$value === 2)

                                                {{-- NO DATA --}}

                                                <span
                                                    title="No Target Data"
                                                    style="
                                                        display:inline-block;
                                                        width:16px;
                                                        height:16px;
                                                        border-radius:50%;
                                                        background:#999;
                                                        margin-right:4px;
                                                        vertical-align:middle;
                                                    ">
                                                </span>

                                            @endif

                                        @endforeach

                                    </div>


                                    <small class="text-muted">

                                        Newest → oldest

                                    </small>

                                </td>


                                {{-- STATUS --}}
                                <td>

                                    @if($isWarning)

                                        <span class="label label-danger"
                                              style="font-size:12px;">

                                            <i class="fa fa-warning"></i>

                                            {{ $warning['consecutive_misses'] ?? 2 }}
                                            consecutive misses

                                        </span>


                                    @elseif($status === 'no_data')

                                        <span class="label label-default"
                                              style="font-size:12px;">

                                            <i class="fa fa-info-circle"></i>

                                            Not enough data

                                        </span>


                                        @if(isset($warning['cycles_with_data']))

                                            <br>

                                            <small class="text-muted">

                                                {{
                                                    $warning['cycles_with_data']
                                                }}
                                                historical cycle(s)

                                            </small>

                                        @endif


                                    @else

                                        <span class="label label-success"
                                              style="font-size:12px;">

                                            <i class="fa fa-check"></i>

                                            No warning

                                        </span>

                                    @endif

                                </td>


                                {{-- ACTION --}}
                                <td>

                                    @if(!empty($warning['user_id']))

                                        <a href="/user/{{ $warning['user_id'] }}/staff_info"
                                           class="btn btn-xs
                                           {{ $isWarning
                                                ? 'btn-danger'
                                                : 'btn-default' }}">

                                            <i class="fa fa-user"></i>

                                            View Consultant

                                        </a>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


        @else

            <div class="alert alert-success"
                 style="margin-bottom:0;">

                <i class="fa fa-check-circle"></i>

                <strong>No early warnings.</strong>

                No loan consultant has missed their target
                for two consecutive cycles.

            </div>

        @endif

    </div>

</div>


{{-- ========================================================= --}}
{{-- CONSULTANT TARGET TRIGGERING PATTERN --}}
{{-- ========================================================= --}}

<div class="box box-warning">

<div class="box-header with-border"
     onclick="toggleTriggeringPattern()"
     style="cursor:pointer;">

    <h3 class="box-title">
        <i class="fa fa-refresh"></i>
        Target Triggering Pattern
    </h3>

    <div class="box-tools pull-right">

        <span class="label label-warning"
              style="font-size:13px; padding:6px 10px;">
            {{ count($triggeringPatternConsultants ?? []) }} Consultant(s)
        </span>

        <button type="button"
                class="btn btn-box-tool"
                onclick="event.stopPropagation(); toggleTriggeringPattern();">

            <i id="triggeringPatternArrow"
               class="fa fa-chevron-down"></i>

        </button>

    </div>

</div>


<div class="box-body"
     id="triggeringPatternBody"
     style="display:none;">

    @if(!empty($triggeringPatternConsultants) &&
        count($triggeringPatternConsultants) > 0)

        <div class="alert alert-warning"
             style="margin-bottom:15px;">

            <i class="fa fa-exclamation-triangle"></i>

            <strong>Triggering Pattern:</strong>

            The following loan consultants have
            <strong>missed two consecutive targets and then met the
            next target</strong>.

            This pattern may indicate repeated avoidance of
            three consecutive missed targets.

        </div>


        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead style="background:#f4f4f4;">

                    <tr>

                        <th style="width:40px;">
                            #
                        </th>

                        <th>
                            Consultant
                        </th>

                        <th>
                            Branch
                        </th>

                        <th>
                            Target History
                        </th>

                        <th>
                            Pattern
                        </th>

                        <th>
                            Cycles
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($triggeringPatternConsultants as $index => $consultant)

                        <tr>

                            {{-- NUMBER --}}
                            <td>
                                {{ $index + 1 }}
                            </td>


                            {{-- CONSULTANT --}}
                            <td>

                                <strong>
                                    {{ $consultant['name'] ?? 'N/A' }}
                                </strong>

                            </td>


                            {{-- BRANCH --}}
                            <td>

                                {{ $consultant['office_name']
                                    ?? $consultant['office_id']
                                    ?? 'N/A' }}

                            </td>


                            {{-- TARGET HISTORY --}}
                            <td>

                                @php
                                    $history =
                                        $consultant['target_history'] ?? [];
                                @endphp

                                <div style="white-space:nowrap;">

                                    @foreach($history as $value)

                                        @if((int)$value === 1)

                                            <span
                                                title="Target Met"
                                                style="
                                                    display:inline-block;
                                                    width:16px;
                                                    height:16px;
                                                    border-radius:50%;
                                                    background:#00a65a;
                                                    margin-right:4px;
                                                    vertical-align:middle;
                                                ">
                                            </span>

                                        @else

                                            <span
                                                title="Target Missed"
                                                style="
                                                    display:inline-block;
                                                    width:16px;
                                                    height:16px;
                                                    border-radius:50%;
                                                    background:#dd4b39;
                                                    margin-right:4px;
                                                    vertical-align:middle;
                                                ">
                                            </span>

                                        @endif

                                    @endforeach

                                </div>

                                <small class="text-muted">
                                    Newest → oldest
                                </small>

                            </td>


                            {{-- PATTERN --}}
                            <td>

                                <span class="label label-warning"
                                      style="
                                        font-size:12px;
                                        padding:6px 9px;
                                      ">

                                    1 → 0 → 0

                                </span>

                                <br>

                                <small class="text-muted">
                                    Met → Missed → Missed
                                </small>

                            </td>


                            {{-- CYCLES --}}
                            <td>

                                @php
                                    $cycles =
                                        $consultant['triggering_cycles']
                                        ?? [];
                                @endphp

                                @foreach($cycles as $cycle)

                                    <div style="margin-bottom:5px;">

                                        @if(($cycle['status'] ?? '') === 'met')

                                            <span class="label label-success">
                                                MET
                                            </span>

                                        @else

                                            <span class="label label-danger">
                                                MISSED
                                            </span>

                                        @endif

                                        <small>
                                            {{ $cycle['cycle_start'] ?? '' }}
                                            →
                                            {{ $cycle['cycle_end'] ?? '' }}
                                        </small>

                                    </div>

                                @endforeach

                            </td>


                            {{-- ACTION --}}
                            <td>

                                @if(!empty($consultant['user_id']))

                                    <a href="/user/{{ $consultant['user_id'] }}/staff_info"
                                       class="btn btn-xs btn-warning">

                                        <i class="fa fa-user"></i>
                                        View Consultant

                                    </a>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="alert alert-success"
             style="margin-bottom:0;">

            <i class="fa fa-check-circle"></i>

            <strong>No triggering patterns.</strong>

            No loan consultant has been identified with a
            <strong>Met → Missed → Missed</strong>
            target pattern in the reviewed cycles.

        </div>

    @endif

</div>

</div>

<div class="row" style="margin-bottom:15px;">
    <div class="col-md-12">
        <a href="{{ route('performance.leaderboard') }}"
           class="btn btn-primary">
            <i class="fa fa-trophy"></i>
            View Performance Leaderboard
        </a>
    </div>
</div>


    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">
                <i class="fa fa-filter"></i> Filter Period
            </h3>
        </div>
        <div class="box-body">
            <form method="GET" class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="start_date">Start Date</label>
                        <input type="date" name="start_date" id="start_date" value="{{ $start_date }}" class="form-control">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="end_date">End Date</label>
                        <input type="date" name="end_date" id="end_date" value="{{ $end_date }}" class="form-control">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group" style="margin-top: 25px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i> Apply Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


        <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title">
                <i class="fa fa-check-circle"></i>Targets met today
            </h3>
        </div>

        <div class="box-body table-responsive no-padding">
            <table class="table table-bordered table-hover">
                <thead style="background: #f4f4f4;">
                    <tr>
                        <th>Name</th>
                        <th>Branch</th>
                        <th>Target Type</th>
                        <th>Cycle Start</th>
                    </tr>
                </thead>
          <tbody>
@forelse($targets_met as $office => $targets)

    <tr style="background:#d9edf7;">
        <th colspan="4" style="font-size:16px;">
            {{ $office }} ({{ $targets->count() }})
        </th>
    </tr>

    @foreach($targets as $target)

    @php
        $level = $target->target_level;
        $label = '';
        $color = '';

        if($level == 40000){
            $label = 'Single Target';
            $color = 'green';
        } elseif($level == 50000){
            $label = '50 Band';
            $color = 'blue';
        } elseif($level == 80000){
            $label = 'Double Target';
            $color = 'orange';
        } elseif($level == 120000){
            $label = 'Triple Target';
            $color = 'red';
        } else {
            $label = number_format($level);
            $color = 'black';
        }
    @endphp

    <tr>
        <td><strong>{{ $target->user_name }}</strong></td>
        <td>{{ $target->office_name }}</td>
        <td>
            <span style="color: {{ $color }}; font-weight:bold;">
                {{ $label }}
            </span>
        </td>
        <td>{{ $target->cycle_start }}</td>
    </tr>

    @endforeach

@empty
    <tr>
        <td colspan="4" class="text-center text-muted">
            No targets today.
        </td>
    </tr>
@endforelse
</tbody>
            </table>
        </div>
    </div>

    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title">
                <i class="fa fa-bar-chart"></i> Provincial Performance
            </h3>
        </div>

        <div class="box-body table-responsive no-padding">
            <table class="table table-bordered table-hover">
                <thead style="background: #f4f4f4;">
                    <tr>
                        <th style="width: 50px;"></th>
                        <th>Province</th>
                        <th>Cycle Opening Uncollected</th>
                        <th>Total Cycle Collected</th>
                        <th>Still Uncollected</th>
                        <th>Given Out</th>
                        <th>PDUA%</th>
                        <th>Consultants</th>
                        <th>Targets Met</th>
                        <th>Efficiency</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($provinces as $province)
                        @php
                            $provinceId = $province['province_id'] ?? '';
                            $provinceEfficiency = (float) data_get($province, 'efficiency', 0) * 100;
                            $provinceEfficiencyClass = $provinceEfficiency >= 80 ? 'label-success' : ($provinceEfficiency >= 50 ? 'label-warning' : 'label-danger');
                        @endphp

                        <tr class="province-row bg-light-blue-gradient" data-id="{{ $provinceId }}">
                            <td class="text-center">
                                <button type="button" class="btn btn-xs btn-primary toggle-btn" title="Expand branches">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </td>
                            <td><strong>{{ $province['province'] ?? '0' }}</strong></td>
                            <td>{{ number_format((float) data_get($province, 'total_uncollected', 0), 2) }}</td>
                            <td>{{ number_format((float) data_get($province, 'total_collected', 0), 2) }}</td>
                            <td>{{ number_format((float) data_get($province, 'still_uncollected', 0), 2) }}</td>
                            <td>{{ number_format((float) data_get($province, 'given_out', 0), 2) }}</td>
                            <td>
                                <span class="label label-info">
                                    {{ number_format((float) data_get($province, 'pdua', 0) * 100, 2) }}%
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-blue">
                                    {{ data_get($province, 'consultants_count', 0) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-green">
                                    {{ data_get($province, 'targets_met_count', 0) }}
                                </span>
                            </td>
                            <td>
                                <span class="label {{ $provinceEfficiencyClass }}">
                                    {{ number_format($provinceEfficiency, 2) }}%
                                </span>
                            </td>
                        </tr>

                        <tr class="branch-container-row" id="branches-{{ $provinceId }}" style="display:none; background:#fcfcfc;">
                            <td colspan="10" style="padding: 0;">
                                <div style="padding: 10px 15px 15px 15px; border-top: 1px solid #eee;">
                                    <div class="callout callout-info" style="margin-bottom: 10px;">
                                        <h4 style="margin-top: 0; margin-bottom: 5px;">
                                            <i class="fa fa-sitemap"></i> Branches under {{ $province['province'] ?? 'Province' }}
                                        </h4>
                                        <p style="margin: 0;">Click the yellow button to load loan consultants.</p>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered">
                                            <thead style="background: #fafafa;">
                                                <tr>
                                                    <th style="width: 50px;"></th>
                                                    <th>Branch</th>
                                                    <th>Cycle Opening Uncollected</th>
                                                    <th>Total Cycle Collected</th>
                                                    <th>Still Uncollected</th>
                                                    <th>Given Out</th>
                                                    <th>PDUA%</th>
                                                    <th>Consultants</th>
                                                    <th>Targets Met</th>
                                                    <th>Efficiency</th>
                                                    <th>Branch Loans target covered</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $hasBranches = false; @endphp

                                                @foreach($branches as $branch)
                                                    @if(isset($branch['office_id']) && ($branch['province_id'] ?? null) == $provinceId)
                                                        @php
                                                            $hasBranches = true;
                                                            $officeId = $branch['office_id'];
                                                            $branchEfficiency = (float) data_get($branch, 'efficiency', 0) * 100;
                                                            $branchEfficiencyClass = $branchEfficiency >= 80 ? 'label-success' : ($branchEfficiency >= 50 ? 'label-warning' : 'label-danger');
                                                        @endphp

                                                        <tr class="branch-row" data-id="{{ $officeId }}">
                                                            <td class="text-center">
                                                                <button type="button" class="btn btn-xs btn-warning toggle-consultants" title="Expand consultants">
                                                                    <i class="fa fa-plus"></i>
                                                                </button>
                                                            </td>
                                                            <td><strong>{{ $branch['office'] ?? 'N/A' }}</strong></td>
                                                            <td>{{ number_format((float) data_get($branch, 'total_uncollected', 0), 2) }}</td>
                                                            <td>{{ number_format((float) data_get($branch, 'total_collected', 0), 2) }}</td>
                                                            <td>{{ number_format((float) data_get($branch, 'still_uncollected', 0), 2) }}</td>
                                                            <td>{{ number_format((float) data_get($branch, 'given_out', 0), 2) }}</td>
                                                            <td>
                                                                <span class="label label-info">
                                                                    {{ number_format((float) data_get($branch, 'pdua', 0) * 100, 2) }}%
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-blue">
                                                                    {{ data_get($branch, 'consultants_count', 0) }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-green">
                                                                    {{ data_get($branch, 'targets_met_count', 0) }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <span class="label {{ $branchEfficiencyClass }}">
                                                                    {{ number_format($branchEfficiency, 2) }}%
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <span class="label bg-purple">
                                                                     {{ number_format((float) data_get($branch, 'branch_loans_target_covered', 0) * 100, 2) }}%
                                                                </span>
                                                            </td>
                                                        </tr>

                                                        <tr class="consultant-container" id="consultants-{{ $officeId }}" style="display:none; background:#fffdf7;">
                                                            <td colspan="10">
                                                                <div class="consultants-list">
                                                                    <div class="text-muted">
                                                                        <i class="fa fa-info-circle"></i> Consultants will load here.
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach

                                                @if(!$hasBranches)
                                                    <tr>
                                                        <td colspan="10" class="text-center text-muted">
                                                            No branch records found for this province.
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">No province records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

@section('footer-scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.toggle-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            let row = this.closest('tr');
            let id = row.dataset.id;
            let container = document.getElementById('branches-' + id);
            let icon = this.querySelector('i');

            if (!container) return;

            const isHidden = container.style.display === 'none';

            if (isHidden) {
                container.style.display = 'table-row';
                icon.classList.remove('fa-plus');
                icon.classList.add('fa-minus');
            } else {
                container.style.display = 'none';
                icon.classList.remove('fa-minus');
                icon.classList.add('fa-plus');
            }
        });
    });

    document.querySelectorAll('.toggle-consultants').forEach(btn => {
        btn.addEventListener('click', async function() {
            let row = this.closest('tr');
            let officeId = row.dataset.id;
            let container = document.getElementById('consultants-' + officeId);
            let icon = this.querySelector('i');

            if (!container) return;

            const isHidden = container.style.display === 'none';

            if (isHidden) {
                let div = container.querySelector('.consultants-list');

                if (div.innerHTML.trim() === '' || div.innerHTML.includes('Consultants will load here')) {
                    div.innerHTML = `
                        <div class="text-center text-primary" style="padding: 15px;">
                            <i class="fa fa-spinner fa-spin"></i> Loading consultants...
                        </div>
                    `;

                    try {
                        const startDate = document.querySelector('input[name="start_date"]')?.value || '';
                        const endDate = document.querySelector('input[name="end_date"]')?.value || '';

                        const endpoint = `https://lms2backend.whencefinancesystem.com/consultants-performance-by-office?office_id=${officeId}&start_date=${startDate}&end_date=${endDate}`;

                        let res = await fetch(endpoint);
                        let data = await res.json();

                        let html = `
                            <div class="box box-warning" style="margin-bottom:0;">
                                <div class="box-header with-border">
                                    <h3 class="box-title">
                                        <i class="fa fa-users"></i> Loan Consultants
                                    </h3>
                                </div>
                                <div class="box-body table-responsive no-padding">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Cycle Start Uncollected</th>
                                                <th>Total Cycle Collected</th>
                                                <th>Still Uncollected</th>
                                                <th>Total Cycle Given Out</th>
                                                <th>Carry Over</th>
                                                <th>PDUA</th>
                                                <th>Target Met</th>
                                                <th>Target History</th>
                                                <th>Cycle Ends On</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                        `;

                   if (data.data && data.data.length > 0) {

    const bands = [
        {
            label: 'Below 10,000',
            min: 0,
            max: 9999.99
        },
        {
            label: '10,000',
            min: 10000,
            max: 19999.99
        },
        {
            label: '20,000',
            min: 20000,
            max: 29999.99
        },
        {
            label: '30,000',
            min: 30000,
            max: 39999.99
        },
        {
            label: '40,000+',
            min: 40000,
            max: Number.MAX_VALUE
        }
    ];

    bands.forEach(band => {

        const consultants = data.data.filter(c => {
            const givenOut = parseFloat(c.given_out ?? 0);

            return (
                givenOut >= band.min &&
                givenOut <= band.max
            );
        });

        if (consultants.length === 0) {
            return;
        }

        html += `
            <tr style="background:#f4f4f4;">
                <td colspan="11">
                    <strong>${band.label}</strong>
                    <span class="badge bg-blue">
                        ${consultants.length}
                    </span>
                </td>
            </tr>
        `;

        consultants.forEach(c => {

            const pdua = ((parseFloat(c.pdua ?? 0)) * 100).toFixed(2);

            const totalUncollected = parseFloat(
                c.total_uncollected ?? 0
            ).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            const totalCollected = parseFloat(
                c.total_collected ?? 0
            ).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            const stillUncollected = parseFloat(
                c.still_uncollected ?? 0
            ).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            const givenOut = parseFloat(
                c.given_out ?? 0
            ).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            const carryOver = parseFloat(
                c.carry_over ?? 0
            ).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            const cycle_end = c.cycle_end_on;
            const id = c.user_id;

            const targetMetCurrent = Number(
                c.target_met_current ?? 0
            );

            const targetMetBadge =
                targetMetCurrent === 1
                    ? `<span class="label label-success">Met</span>`
                    : `<span class="label label-default">Not Met</span>`;

            const historyArray = Array.isArray(
                c.target_history
            )
                ? c.target_history
                : [];

            let historyCircles =
                `<div style="white-space: nowrap;">`;

            historyArray.forEach(v => {

                let bgColor = '#d2d6de';

                if (Number(v) === 1) {
                    bgColor = '#00a65a';
                } else if (Number(v) === 0) {
                    bgColor = '#dd4b39';
                }

                historyCircles += `
                    <span style="
                        display:inline-block;
                        width:12px;
                        height:12px;
                        border-radius:50%;
                        background:${bgColor};
                        margin-right:4px;
                        vertical-align:middle;
                    "></span>
                `;
            });

            if (historyArray.length < 5) {
                for (
                    let i = historyArray.length;
                    i < 5;
                    i++
                ) {
                    historyCircles += `
                        <span style="
                            display:inline-block;
                            width:12px;
                            height:12px;
                            border-radius:50%;
                            background:#d2d6de;
                            margin-right:4px;
                            vertical-align:middle;
                        "></span>
                    `;
                }
            }

            historyCircles += `</div>`;

            html += `
                <tr>
                    <td>
                        <strong>${c.name ?? ''}</strong>
                    </td>
                    <td>${totalUncollected}</td>
                    <td>${totalCollected}</td>
                    <td>${stillUncollected}</td>
                    <td>${givenOut}</td>
                    <td>${carryOver}</td>
                    <td>
                        <span class="label label-info">
                            ${pdua}%
                        </span>
                    </td>
                    <td>${targetMetBadge}</td>
                    <td>${historyCircles}</td>
                    <td>${cycle_end}</td>
                    <td>${c.employment_status}</td>
                    <td>
                        <a href="/user/${id}/staff_info"
                           class="text-primary">
                            View
                        </a>
                    </td>
                </tr>
            `;
        });

    });

} else {

    html += `
        <tr>
            <td colspan="11"
                class="text-center text-muted">
                No consultant records found.
            </td>
        </tr>
    `;
}

                        html += `
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        `;

                        div.innerHTML = html;

                    } catch (error) {
                        div.innerHTML = `
                            <div class="alert alert-danger" style="margin-bottom:0;">
                                <i class="fa fa-warning"></i> Failed to load consultant data.
                            </div>
                        `;
                        console.error(error);
                    }
                }

                container.style.display = 'table-row';
                icon.classList.remove('fa-plus');
                icon.classList.add('fa-minus');

            } else {
                container.style.display = 'none';
                icon.classList.remove('fa-minus');
                icon.classList.add('fa-plus');
            }
        });
    });

});


function toggleEarlyWarning() {
const body = document.getElementById('earlyWarningBody');
const arrow = document.getElementById('earlyWarningArrow');

if (!body || !arrow) {
    return;
}

if (body.style.display === 'none') {

    body.style.display = 'block';

    arrow.classList.remove('fa-chevron-down');
    arrow.classList.add('fa-chevron-up');

} else {

    body.style.display = 'none';

    arrow.classList.remove('fa-chevron-up');
    arrow.classList.add('fa-chevron-down');

}

}


function toggleTriggeringPattern() {

    const body =
        document.getElementById('triggeringPatternBody');

    const arrow =
        document.getElementById('triggeringPatternArrow');

    if (!body || !arrow) {
        return;
    }

    if (body.style.display === 'none') {

        body.style.display = 'block';

        arrow.classList.remove('fa-chevron-down');
        arrow.classList.add('fa-chevron-up');

    } else {

        body.style.display = 'none';

        arrow.classList.remove('fa-chevron-up');
        arrow.classList.add('fa-chevron-down');

    }

}

</script>



<style>
    .province-row > td,
    .branch-row > td {
        vertical-align: middle !important;
    }

    .consultant-container td {
        padding: 10px !important;
    }

    .table > thead > tr > th,
    .table > tbody > tr > td {
        vertical-align: middle;
        font-size: 13px;
    }

    .badge {
        font-size: 12px;
        padding: 5px 8px;
    }

    .label {
        font-size: 11px;
        padding: 5px 7px;
        display: inline-block;
    }

    .toggle-btn,
    .toggle-consultants {
        border-radius: 3px;
    }

    .box-header .box-title {
        font-weight: 600;
    }

    .branch-container-row {
        transition: all 0.2s ease-in-out;
    }
</style>
@endsection
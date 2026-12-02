
@extends('layouts.master')

@section('title', 'Money Movement & Financial Control Dashboard')

@section('content')

<style>
    .money-dashboard {
        padding: 12px 0 36px;
        color: #263445;
    }

    .money-dashboard .content-header h1 {
        font-size: 25px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 7px;
    }

    .money-dashboard .content-header p {
        max-width: 850px;
        line-height: 1.6;
        font-size: 13px;
    }

    .money-dashboard .panel-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 3px 14px rgba(31, 45, 61, .055);
        border: 1px solid #e9eef3;
        transition: box-shadow .2s ease, transform .2s ease;
    }

    .money-dashboard .panel-card:hover {
        box-shadow: 0 6px 20px rgba(31, 45, 61, .085);
    }

    .money-dashboard .metric {
        min-height: 158px;
        position: relative;
        overflow: hidden;
        border-left: 4px solid #3c8dbc;
        padding: 18px 18px 16px;
    }

    .money-dashboard .metric:after {
        content: '';
        position: absolute;
        right: -22px;
        top: -26px;
        width: 82px;
        height: 82px;
        border-radius: 50%;
        background: rgba(60, 141, 188, .07);
        pointer-events: none;
    }

    .money-dashboard .metric:has(.text-success) { border-left-color: #20a464; }
    .money-dashboard .metric:has(.text-danger) { border-left-color: #dc5555; }
    .money-dashboard .metric:has(.text-warning) { border-left-color: #e4a32b; }
    .money-dashboard .metric:has(.text-info) { border-left-color: #269bb5; }
    .money-dashboard .metric:has(.text-primary) { border-left-color: #5575d8; }

    .money-dashboard .metric .metric-label {
        color: #667085;
        font-size: 11px;
        letter-spacing: .055em;
        text-transform: uppercase;
        font-weight: 700;
    }

    .money-dashboard .metric .metric-value {
        font-size: 25px;
        line-height: 1.2;
        font-weight: 750;
        margin-top: 11px;
        color: #202b3c;
        overflow-wrap: anywhere;
    }

    .money-dashboard .metric .metric-description {
        color: #8490a0;
        font-size: 11px;
        line-height: 1.45;
        margin-top: 6px;
        min-height: 30px;
    }

    .money-dashboard .section-heading {
        font-weight: 700;
        font-size: 17px;
        color: #263445;
        margin: 0 0 6px;
    }

    .money-dashboard .section-description {
        color: #7a8796;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 16px;
    }

    .money-dashboard .progress {
        height: 9px;
        margin: 9px 0 15px;
        background: #edf1f5;
        border-radius: 20px;
        overflow: hidden;
    }

    .money-dashboard .progress-bar { border-radius: 20px; }

    .money-dashboard .status-label {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-block;
    }

    .status-approved { background: #e5f6eb; color: #218348; }
    .status-pending { background: #fff4d8; color: #956600; }
    .status-rejected, .status-declined, .status-returned { background: #fde8e8; color: #b83232; }
    .status-other { background: #edf0f4; color: #596579; }

    .money-dashboard .table {
        margin-bottom: 0;
        font-size: 12px;
    }

    .money-dashboard .table th {
        background: #f5f7fa;
        color: #586579;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .04em;
        white-space: nowrap;
        border-bottom: 1px solid #e4e9ef;
    }

    .money-dashboard .table td {
        vertical-align: middle !important;
        border-color: #edf0f4;
    }

    .money-dashboard .table-hover tbody tr:hover { background: #f8fbff; }
    .money-dashboard .amount { font-weight: 700; white-space: nowrap; color: #263445; }
    .money-dashboard .exception-number { font-size: 27px; font-weight: 750; margin: 8px 0; }
    .money-dashboard .exception-card { border-left: 4px solid #dc5555; background: #fffdfd; }

    .money-dashboard .filter-form {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: end;
    }

    .money-dashboard .filter-form .form-group { margin-bottom: 0; min-width: 160px; }
    .money-dashboard .filter-form label {
        color: #586579;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .money-dashboard .form-control {
        border-radius: 7px;
        border-color: #dce3eb;
        box-shadow: none;
        height: 38px;
    }
    .money-dashboard .form-control:focus {
        border-color: #3c8dbc;
        box-shadow: 0 0 0 3px rgba(60, 141, 188, .10);
    }
    .money-dashboard .btn { border-radius: 7px; font-weight: 600; padding: 8px 13px; }
    .money-dashboard .table-responsive { border: none; }

    .money-dashboard .collapse-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 0;
        border: 0;
        background: transparent;
        color: inherit;
        text-align: left;
    }
    .money-dashboard .collapse-toggle:focus { outline: none; }
    .money-dashboard .collapse-toggle .fa { margin-left: 10px; transition: transform .2s ease; color: #8290a2; }
    .money-dashboard .collapse-toggle[aria-expanded="true"] .fa { transform: rotate(180deg); }

    /* Comparison values are deliberately shown as clear, readable chips. */
    .money-dashboard .comparison-note {
        display: block;
        margin-top: 10px;
        padding: 7px 9px;
        border-radius: 7px;
        background: #f0f5fb;
        border: 1px solid #e1eaf5;
        font-size: 11px;
        line-height: 1.55;
        color: #53657b;
    }
    .money-dashboard .comparison-note strong {
        color: #245f9d;
        font-weight: 800;
    }
    .money-dashboard .comparison-panel {
        border: 1px solid #dce9f7;
        border-left: 4px solid #3c8dbc;
        background: linear-gradient(135deg, #f7fbff 0%, #ffffff 75%);
    }
    .money-dashboard .comparison-panel .section-description { margin-bottom: 8px; }
    .money-dashboard .comparison-table-note {
        display: inline-block;
        font-size: 10px;
        color: #526984;
        background: #f0f5fb;
        border-radius: 5px;
        padding: 3px 6px;
        margin-top: 5px;
        white-space: nowrap;
    }
    .money-dashboard .collapse-summary { color: #8290a2; font-size: 11px; font-weight: 400; margin-left: 8px; }

    @media(max-width: 767px) {
        .money-dashboard { padding-top: 4px; }
        .money-dashboard .content-header h1 { font-size: 21px; }
        .money-dashboard .metric { min-height: 0; padding: 15px; }
        .money-dashboard .metric .metric-value { font-size: 22px; }
        .money-dashboard .filter-form .form-group { width: 100%; min-width: 100%; }
        .money-dashboard .filter-form .btn { width: 100%; }
        .money-dashboard .panel-card { padding: 15px; border-radius: 10px; }
        .money-dashboard .comparison-table-note { white-space: normal; }
    }
</style>

<div class="content-wrapper money-dashboard">

    <section class="content-header">
        <h1>
            <i class="fa fa-line-chart"></i>
            Money Movement & Financial Control Dashboard
        </h1>

        <p class="text-muted">
            Understand how much money is moving through the institution,
            where it goes, who initiates it and what supporting records exist.
        </p>
    </section>

    <section class="content">

        {{-- DATE AND BRANCH FILTERS --}}

        <div class="panel-card">
            <h4 class="section-heading">Choose reporting period</h4>

            <p class="section-description">
                Select the dates and branch you want to investigate.
            </p>

            <form method="GET"
                  action="{{ route('money-movement.dashboard') }}"
                  class="filter-form">

                <div class="form-group">
                    <label>From</label>
                    <input type="date"
                           name="start_date"
                           class="form-control"
                           value="{{ $startDate }}">
                </div>

                <div class="form-group">
                    <label>To</label>
                    <input type="date"
                           name="end_date"
                           class="form-control"
                           value="{{ $endDate }}">
                </div>

                @if(Sentinel::getUser()->role->role_id == 1)
                    <div class="form-group">
                        <label>Branch / Office</label>

                        <select name="office_id" class="form-control">
                            <option value="">All Offices</option>

                            @foreach($offices as $office)
                                <option value="{{ $office->id }}"
                                    {{ (string)$selectedOffice === (string)$office->id ? 'selected' : '' }}>
                                    {{ $office->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="form-group">
                    <button class="btn btn-primary">
                        <i class="fa fa-filter"></i> Apply Filters
                    </button>

                    <a href="{{ route('money-movement.dashboard') }}"
                       class="btn btn-default">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- TOP LEVEL MONEY OVERVIEW --}}

        <h4 class="section-heading">1. Money overview</h4>

        <p class="section-description">
            These figures show the money recorded during the selected period.
            Internal transfers are displayed separately because moving money
            between company accounts does not necessarily mean money was spent.
            Net recorded outflow is a cash-movement indicator, not an accounting profit or loss figure.
        </p>

        <div class="panel-card comparison-panel">
            <h4 class="section-heading">Period-over-period comparison</h4>
            <p class="section-description">
                Current period: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong>.
                Compared with the equivalent date range one month earlier:
                <strong>{{ $comparisonPeriodLabel }}</strong>.
            </p>
            <p class="text-muted" style="font-size:12px; line-height:1.6; margin-bottom:0;">
                <strong>How to read this:</strong> each comparison shows the previous figure and the amount it changed.
                A plus sign means the figure increased; a minus sign means it decreased. Whether that is good or bad depends
                on the item being measured (for example, more deposits are generally positive, while more missing evidence needs attention).
                Changes show what moved, not necessarily why it moved.
            </p>
            @if(count($comparisonInsights))
                <hr style="margin:12px 0;">
                <strong>Largest observed movements</strong>
                <ul style="margin:8px 0 0; padding-left:20px;">
                    @foreach($comparisonInsights as $insight)
                        <li>{{ $insight }}</li>
                    @endforeach
                </ul>
            @else
                <hr style="margin:12px 0;">
                <span class="text-muted">No material changes were identified in the main spending breakdowns.</span>
            @endif
        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Total recorded outflows</div>
                    <div class="metric-value text-danger">
                        K{{ number_format($totalRecordedOutflows, 2) }}
                    </div>
                    <div class="metric-description">
                        Expenses + fund outflows + payroll
                    </div>
                    @php
                        $cmp = $comparisonMetrics['totalRecordedOutflows'];
                    @endphp
                    <small class="comparison-note">Previous: K{{ number_format($cmp['previous'], 2) }} ·
                        Change: <strong>{{ $cmp['delta'] >= 0 ? '+' : '-' }}K{{ number_format(abs($cmp['delta']), 2) }}</strong>
                        ({{ $cmp['percent'] === null ? 'new' : number_format($cmp['percent'], 1) . '%' }})
                    </small>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Net recorded outflow</div>
                    <div class="metric-value {{ $netRecordedMovement >= 0 ? 'text-danger' : 'text-success' }}">
                        K{{ number_format($netRecordedMovement, 2) }}
                    </div>
                    <div class="metric-description">
                        Recorded outflows minus deposits. Positive means outflows exceeded deposits.
                    </div>
                    @php
                        $cmp = $comparisonMetrics['netRecordedMovement'];
                    @endphp
                    <small class="comparison-note">
                        Previous: K{{ number_format($cmp['previous'], 2) }} ·
                        Change: {{ $cmp['delta'] >= 0 ? '+' : '-' }}K{{ number_format(abs($cmp['delta']), 2) }}
                        ({{ $cmp['percent'] === null ? 'new' : number_format($cmp['percent'], 1) . '%' }})
                    </small>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Total deposits recorded</div>
                    <div class="metric-value text-success">
                        K{{ number_format($totalDeposits, 2) }}
                    </div>
                    <div class="metric-description">
                        {{ number_format($depositCount) }} deposit records
                    </div>
                    @php
                        $cmp = $comparisonMetrics['totalDeposits'];
                    @endphp
                    <small class="comparison-note">Previous: K{{ number_format($cmp['previous'], 2) }} ·
                        Change: <strong>{{ $cmp['delta'] >= 0 ? '+' : '-' }}K{{ number_format(abs($cmp['delta']), 2) }}</strong>
                        ({{ $cmp['percent'] === null ? 'new' : number_format($cmp['percent'], 1) . '%' }})
                        <br>Deposit count: {{ number_format($comparisonMetrics['depositCount']['previous']) }} previously
                        ({{ $comparisonMetrics['depositCount']['delta'] >= 0 ? '+' : '' }}{{ number_format($comparisonMetrics['depositCount']['delta']) }})
                    </small>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Internal transfers</div>
                    <div class="metric-value text-primary">
                        K{{ number_format($totalInternalTransfers, 2) }}
                    </div>
                    <div class="metric-description">
                        Money moved between accounts
                    </div>
                    @php
                        $cmp = $comparisonMetrics['totalInternalTransfers'];
                    @endphp
                    <small class="comparison-note">Previous: K{{ number_format($cmp['previous'], 2) }} ·
                        Change: {{ $cmp['delta'] >= 0 ? '+' : '-' }}K{{ number_format(abs($cmp['delta']), 2) }}
                        ({{ $cmp['percent'] === null ? 'new' : number_format($cmp['percent'], 1) . '%' }})
                    </small>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Total wage bill</div>
                    <div class="metric-value text-info">
                        K{{ number_format($totalPayroll, 2) }}
                    </div>
                    <div class="metric-description">
                        Approved employee net pay for the selected period
                    </div>
                    @php
                        $cmp = $comparisonMetrics['totalPayroll'];
                    @endphp
                    <small class="comparison-note">Previous: K{{ number_format($cmp['previous'], 2) }} ·
                        Change: {{ $cmp['delta'] >= 0 ? '+' : '-' }}K{{ number_format(abs($cmp['delta']), 2) }}
                        ({{ $cmp['percent'] === null ? 'new' : number_format($cmp['percent'], 1) . '%' }})
                    </small>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Total transactions</div>
                    <div class="metric-value">
                        {{ number_format($transactions->count()) }}
                    </div>
                    <div class="metric-description">
                        Records from the connected sources
                    </div>
                    @php
                        $cmp = $comparisonMetrics['totalTransactions'];
                    @endphp
                    <small class="comparison-note">Previous: {{ number_format($cmp['previous']) }} ·
                        Change: {{ $cmp['delta'] >= 0 ? '+' : '' }}{{ number_format($cmp['delta']) }}
                        ({{ $cmp['percent'] === null ? 'new' : number_format($cmp['percent'], 1) . '%' }})
                    </small>
                </div>
            </div>

        </div>

        {{-- WHERE THE MONEY WENT --}}

        <h4 class="section-heading">2. Where did the money go?</h4>

        <p class="section-description">
            Separate the recorded outflows into the main areas where money
            is being used.
        </p>

        <div class="row">

            <div class="col-md-6">
                <div class="panel-card">
                    <h4 class="section-heading">Outflows by type</h4>

                    @foreach($comparisonBreakdowns['types'] as $type)
                        @php
                            $percentage = (float) $totalRecordedOutflows > 0
                                ? (((float) $type['current_amount'] / (float) $totalRecordedOutflows) * 100)
                                : 0;
                        @endphp

                        <div style="margin-bottom:18px;">
                            <div class="clearfix">
                                <strong>{{ $type['label'] }}</strong>

                                <span class="pull-right amount">
                                    K{{ number_format($type['current_amount'], 2) }}
                                </span>
                            </div>

                            <div class="progress">
                                <div class="progress-bar"
                                     role="progressbar"
                                     style="width: {{ min($percentage, 100) }}%">
                                </div>
                            </div>

                            <small class="text-muted">
                                {{ number_format($percentage, 1) }}% of recorded outflows
                                · Previous: {{ number_format($type['previous_percentage'], 1) }}%
                                · Share change: {{ $type['percentage_point_change'] >= 0 ? '+' : '' }}{{ number_format($type['percentage_point_change'], 1) }} pp
                            </small>
                            @php
                                $typeComparison = $type['amount'];
                            @endphp
                            @if($typeComparison)
                                <small class="comparison-note">
                                    Previous: K{{ number_format($typeComparison['previous'], 2) }} ·
                                    Change: {{ $typeComparison['delta'] >= 0 ? '+' : '-' }}K{{ number_format(abs($typeComparison['delta']), 2) }}
                                    ({{ $typeComparison['percent'] === null ? 'new' : number_format($typeComparison['percent'], 1) . '%' }})
                                </small>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-md-6">
                <div class="panel-card">
                    <button type="button"
                            class="collapse-toggle"
                            data-toggle="collapse"
                            data-target="#spendingCategoryTable"
                            aria-expanded="false"
                            aria-controls="spendingCategoryTable">
                        <h4 class="section-heading">
                            Spending by category
                            <span class="collapse-summary">Show / hide details</span>
                        </h4>
                        <i class="fa fa-chevron-down"></i>
                    </button>

                    <div id="spendingCategoryTable" class="collapse">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Transactions</th>
                                    <th class="text-right">Amount / comparison</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($comparisonBreakdowns['categories'] as $category)
                                    <tr>
                                        <td>{{ $category['category'] }}</td>
                                        @php
                                            $catCmp = $category;
                                        @endphp
                                        <td>{{ number_format($category['current_count']) }}
                                            @if($catCmp)
                                                <small class="comparison-table-note">Prev. {{ number_format($catCmp['count']['previous']) }} · Δ {{ $catCmp['count']['delta'] >= 0 ? '+' : '' }}{{ number_format($catCmp['count']['delta']) }}</small>
                                            @endif
                                        </td>
                                        <td class="text-right amount">
                                            K{{ number_format($category['current_amount'], 2) }}
                                            @if($catCmp)
                                                <small class="comparison-table-note">Prev. K{{ number_format($catCmp['amount']['previous'], 2) }} · Δ {{ $catCmp['amount']['delta'] >= 0 ? '+' : '-' }}K{{ number_format(abs($catCmp['amount']['delta']), 2) }} ({{ $catCmp['amount']['percent'] === null ? 'new' : number_format($catCmp['amount']['percent'], 1) . '%' }})</small>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            No records for this period.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="panel-card">
            <button type="button"
                    class="collapse-toggle"
                    data-toggle="collapse"
                    data-target="#officeBreakdownTable"
                    aria-expanded="false"
                    aria-controls="officeBreakdownTable">
                <h4 class="section-heading">
                    Money used by branch / office
                    <span class="collapse-summary">Show / hide details</span>
                </h4>
                <i class="fa fa-chevron-down"></i>
            </button>

            <p class="section-description">
                Compare expenses, fund outflows and payroll together.
                A separate wage bill breakdown is provided below.
            </p>

            <div id="officeBreakdownTable" class="collapse">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Office</th>
                            <th>Number of transactions</th>
                            <th class="text-right">Total amount / comparison</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($comparisonBreakdowns['offices'] as $office)
                            <tr>
                                <td><strong>{{ $office['office'] }}</strong></td>
                                @php
                                    $officeCmp = $office;
                                @endphp
                                <td>{{ number_format($office['current_count']) }}
                                    @if($officeCmp)
                                        <small class="comparison-table-note">Prev. {{ number_format($officeCmp['count']['previous']) }} · Δ {{ $officeCmp['count']['delta'] >= 0 ? '+' : '' }}{{ number_format($officeCmp['count']['delta']) }}</small>
                                    @endif
                                </td>
                                <td class="text-right amount">
                                    K{{ number_format($office['current_amount'], 2) }}
                                    @if($officeCmp)
                                        <small class="comparison-table-note">Prev. K{{ number_format($officeCmp['amount']['previous'], 2) }} · Δ {{ $officeCmp['amount']['delta'] >= 0 ? '+' : '-' }}K{{ number_format(abs($officeCmp['amount']['delta']), 2) }} ({{ $officeCmp['amount']['percent'] === null ? 'new' : number_format($officeCmp['amount']['percent'], 1) . '%' }})</small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    No records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            </div>
        </div>

        {{-- WAGE BILL BY BRANCH --}}

        <div class="panel-card">
            <button type="button"
                    class="collapse-toggle"
                    data-toggle="collapse"
                    data-target="#wageBillBranchTable"
                    aria-expanded="false"
                    aria-controls="wageBillBranchTable">
                <div>
                    <h4 class="section-heading">
                        Wage bill by branch
                        <span class="collapse-summary">
                            K{{ number_format($totalPayroll, 2) }} total ·
                            {{ number_format($wageBillBreakdown->sum('employee_count')) }} employee records ·
                            Show / hide details
                        </span>
                    </h4>
                    <p class="section-description" style="margin-bottom:0;">
                        Breakdown of approved employee net pay by branch or office
                        for the selected reporting period.
                    </p>
                </div>
                <i class="fa fa-chevron-down"></i>
            </button>

            <div id="wageBillBranchTable" class="collapse">
                <div class="table-responsive" style="margin-top:15px;">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Branch / Office</th>
                                <th>Number of employees</th>
                                <th class="text-right">Total wage bill / comparison</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($comparisonBreakdowns['wageBillOffices'] as $branch)
                                <tr>
                                    <td><strong>{{ $branch['office'] }}</strong></td>
                                    @php
                                        $wageCmp = $branch;
                                    @endphp
                                    <td>{{ number_format($branch['current_count']) }}
                                        @if($wageCmp)
                                            <small class="comparison-table-note">Prev. {{ number_format($wageCmp['employee_count']['previous']) }} · Δ {{ $wageCmp['employee_count']['delta'] >= 0 ? '+' : '' }}{{ number_format($wageCmp['employee_count']['delta']) }}</small>
                                        @endif
                                    </td>
                                    <td class="text-right amount">
                                        K{{ number_format($branch['current_amount'], 2) }}
                                        @if($wageCmp)
                                            <small class="comparison-table-note">Prev. K{{ number_format($wageCmp['amount']['previous'], 2) }} · Δ {{ $wageCmp['amount']['delta'] >= 0 ? '+' : '-' }}K{{ number_format(abs($wageCmp['amount']['delta']), 2) }} ({{ $wageCmp['amount']['percent'] === null ? 'new' : number_format($wageCmp['amount']['percent'], 1) . '%' }})</small>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        No approved wage bill records found for the selected period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($wageBillBreakdown->count() > 0)
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-right">Total wage bill</th>
                                    <th class="text-right amount">
                                        K{{ number_format($totalPayroll, 2) }}
                                    </th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        {{-- APPROVAL CONTROL --}}

        <h4 class="section-heading">3. Approval control</h4>

        <p class="section-description">
            See the approval state of transactions in the dashboard register.
        </p>

        <div class="row">

            <div class="col-md-3 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Approved</div>
                    <div class="metric-value text-success">
                        {{ number_format($approvedCount) }}
                    </div>
                    <div class="metric-description">Approved records</div>
                    @php
                        $cmp = $comparisonMetrics['approvedCount'];
                    @endphp
                    <small class="comparison-note">Previous: {{ number_format($cmp['previous']) }} ·
                        Change: {{ $cmp['delta'] >= 0 ? '+' : '' }}{{ number_format($cmp['delta']) }}
                    </small>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Pending</div>
                    <div class="metric-value text-warning">
                        {{ number_format($pendingCount) }}
                    </div>
                    <div class="metric-description">Awaiting a decision</div>
                    @php
                        $cmp = $comparisonMetrics['pendingCount'];
                    @endphp
                    <small class="comparison-note">Previous: {{ number_format($cmp['previous']) }} ·
                        Change: {{ $cmp['delta'] >= 0 ? '+' : '' }}{{ number_format($cmp['delta']) }}
                    </small>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Rejected / Returned</div>
                    <div class="metric-value text-danger">
                        {{ number_format($rejectedCount) }}
                    </div>
                    <div class="metric-description">Not approved as submitted</div>
                    @php
                        $cmp = $comparisonMetrics['rejectedCount'];
                    @endphp
                    <small class="comparison-note">Previous: {{ number_format($cmp['previous']) }} ·
                        Change: {{ $cmp['delta'] >= 0 ? '+' : '' }}{{ number_format($cmp['delta']) }}
                    </small>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Other statuses</div>
                    <div class="metric-value">
                        {{ number_format($otherStatusCount) }}
                    </div>
                    <div class="metric-description">Draft or other states</div>
                    @php
                        $cmp = $comparisonMetrics['otherStatusCount'];
                    @endphp
                    <small class="comparison-note">Previous: {{ number_format($cmp['previous']) }} ·
                        Change: {{ $cmp['delta'] >= 0 ? '+' : '' }}{{ number_format($cmp['delta']) }}
                    </small>
                </div>
            </div>

        </div>

        {{-- CONTROL EXCEPTIONS --}}

        <h4 class="section-heading">4. Transactions needing attention</h4>

        <p class="section-description">
            These are records that need further checking before management
            can confidently establish a complete audit trail.
        </p>

        <div class="row">

            <div class="col-md-4">
                <div class="panel-card exception-card">
                    <div class="metric-label">Missing payment references</div>
                    <div class="exception-number text-danger">
                        {{ $missingReferences->count() }}
                    </div>
                    @php
                        $cmp = $comparisonMetrics['missingReferences'];
                    @endphp
                    <small class="comparison-note">Previous: {{ number_format($cmp['previous']) }} ·
                        Change: {{ $cmp['delta'] >= 0 ? '+' : '' }}{{ number_format($cmp['delta']) }}
                    </small>
                    <small class="text-muted">
                        Transactions without a recorded reference number.
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="panel-card exception-card">
                    <div class="metric-label">Missing supporting evidence</div>
                    <div class="exception-number text-danger">
                        {{ $withoutEvidence }}
                    </div>
                    @php
                        $cmp = $comparisonMetrics['withoutEvidence'];
                    @endphp
                    <small class="comparison-note">Previous: {{ number_format($cmp['previous']) }} ·
                        Change: {{ $cmp['delta'] >= 0 ? '+' : '' }}{{ number_format($cmp['delta']) }}
                    </small>
                    <small class="text-muted">
                        Transactions without an attachment or proof field.
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="panel-card exception-card">
                    <div class="metric-label">Reconciliation not verified</div>
                    <div class="exception-number text-danger">
                        {{ $reconciliationNotVerified }}
                    </div>
                    @php
                        $cmp = $comparisonMetrics['reconciliationNotVerified'];
                    @endphp
                    <small class="comparison-note">Previous: {{ number_format($cmp['previous']) }} ·
                        Change: {{ $cmp['delta'] >= 0 ? '+' : '' }}{{ number_format($cmp['delta']) }}
                    </small>
                    <small class="text-muted">
                        The supplied records do not establish reconciliation.
                    </small>
                </div>
            </div>

        </div>

        {{-- EVIDENCE SUMMARY --}}

        <div class="panel-card">
            <h4 class="section-heading">Evidence coverage</h4>

            <p class="section-description">
                This checks whether the transaction record has an attachment
                or proof-of-payment field populated. It does not verify that
                the document is genuine or that the payment settled.
            </p>

            @php
                $evidencePercentage = $transactions->count() > 0
                    ? ($withEvidence / $transactions->count()) * 100
                    : 0;
            @endphp

            <h3>
                {{ number_format($evidencePercentage, 1) }}%
                <small class="text-muted">with recorded evidence</small>
            </h3>
            @php
                $evidenceCmp = $comparisonMetrics['evidencePercentage'];
            @endphp
            <small class="comparison-note">
                Previous coverage: {{ number_format($evidenceCmp['previous'], 1) }}% ·
                Change: {{ $evidenceCmp['delta'] >= 0 ? '+' : '' }}{{ number_format($evidenceCmp['delta'], 1) }} percentage points
            </small>

            <div class="progress" style="height:15px;">
                <div class="progress-bar progress-bar-success"
                     style="width: {{ $evidencePercentage }}%">
                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">
                    <span class="text-success">
                        <i class="fa fa-check-circle"></i>
                        {{ $withEvidence }} with evidence recorded
                        <small class="comparison-table-note">Previous: {{ number_format($comparisonMetrics['withEvidence']['previous']) }} ·
                            Δ {{ $comparisonMetrics['withEvidence']['delta'] >= 0 ? '+' : '' }}{{ number_format($comparisonMetrics['withEvidence']['delta']) }}</small>
                    </span>
                </div>

                <div class="col-sm-6">
                    <span class="text-danger">
                        <i class="fa fa-exclamation-circle"></i>
                        {{ $withoutEvidence }} without evidence recorded
                        <small class="comparison-table-note">Previous: {{ number_format($comparisonMetrics['withoutEvidence']['previous']) }} ·
                            Δ {{ $comparisonMetrics['withoutEvidence']['delta'] >= 0 ? '+' : '' }}{{ number_format($comparisonMetrics['withoutEvidence']['delta']) }}</small>
                    </span>
                </div>
            </div>
        </div>

        {{-- DEPOSIT TRANSACTION REGISTER --}}

        <div class="panel-card">
            <button type="button"
                    class="collapse-toggle"
                    data-toggle="collapse"
                    data-target="#depositTransactionTable"
                    aria-expanded="false"
                    aria-controls="depositTransactionTable">
                <div>
                    <h4 class="section-heading">
                        5. Deposit transaction register
                        <span class="collapse-summary">
                            {{ number_format($depositCount) }} records ·
                            K{{ number_format($totalDeposits, 2) }} ·
                            Previous: {{ number_format($comparisonMetrics['depositCount']['previous']) }} records /
                            K{{ number_format($comparisonMetrics['totalDeposits']['previous'], 2) }} · Show / hide details
                        </span>
                    </h4>
                    <p class="section-description" style="margin-bottom:0;">
                        See who recorded each deposit, which office it belongs to,
                        the deposit type, payment method and reference.
                    </p>
                </div>
                <i class="fa fa-chevron-down"></i>
            </button>

            <div id="depositTransactionTable" class="collapse">
                <div class="table-responsive" style="margin-top:15px;">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Branch / Office</th>
                                <th>Deposit type</th>
                                <th>Recorded by</th>
                                <th>Payment method</th>
                                <th>Reference number</th>
                                <th>Status</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($depositTransactions as $deposit)
                                @php
                                    $depositStatus = $deposit->status === null
                                        ? 'Pending'
                                        : ((int) $deposit->status === 1
                                            ? 'Approved'
                                            : 'Other (' . $deposit->status . ')');

                                    $depositStatusClass = $depositStatus === 'Approved'
                                        ? 'status-approved'
                                        : ($depositStatus === 'Pending'
                                            ? 'status-pending'
                                            : 'status-other');

                                    $depositRecorder = trim(
                                        ($deposit->first_name ?? '') . ' ' .
                                        ($deposit->last_name ?? '')
                                    );
                                @endphp
                                <tr>
                                    <td>{{ $deposit->date ?: 'Not recorded' }}</td>
                                    <td>{{ $deposit->office_name ?: 'Unknown Office' }}</td>
                                    <td>{{ $deposit->deposit_type_name ?: ('Deposit type #' . $deposit->deposit_type) }}</td>
                                    <td>
                                        {{ $depositRecorder ?: ($deposit->user_id ? 'User #' . $deposit->user_id : 'Not recorded') }}
                                    </td>
                                    <td>{{ $deposit->deposit_method ?: 'Not recorded' }}</td>
                                    <td>{{ $deposit->reference_number ?: 'Not recorded' }}</td>
                                    <td>
                                        <span class="status-label {{ $depositStatusClass }}">
                                            {{ $depositStatus }}
                                        </span>
                                    </td>
                                    <td class="text-right amount">
                                        K{{ number_format((float) $deposit->amount, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        No deposits found for the selected period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($depositTransactions->count() > 0)
                            <tfoot>
                                <tr>
                                    <th colspan="7" class="text-right">Total deposits recorded</th>
                                    <th class="text-right amount">
                                        K{{ number_format($totalDeposits, 2) }}
                                    </th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        {{-- MASTER TRANSACTION REGISTER --}}

        <h4 class="section-heading">6. Complete transaction register</h4>

        <p class="section-description">
            This register focuses on outflows. Deposits are listed separately above. It shows
            the source of each record, amount, initiator, recipient,
            payment method, reference and evidence availability.
        </p>

        <div class="panel-card">

            <button type="button"
                    class="collapse-toggle"
                    data-toggle="collapse"
                    data-target="#completeTransactionTable"
                    aria-expanded="false"
                    aria-controls="completeTransactionTable">
                <h4 class="section-heading">
                    Outflow transaction details
                    <span class="collapse-summary">
                        {{ number_format($transactions->count()) }} records ·
                        Previous: {{ number_format($comparisonMetrics['totalTransactions']['previous']) }} ·
                        Show / hide details
                    </span>
                </h4>
                <i class="fa fa-chevron-down"></i>
            </button>

            <div id="completeTransactionTable" class="collapse">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Source</th>
                            <th>Branch / Office</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Initiated by</th>
                            <th>Paid to / Destination</th>
                            <th>Payment method</th>
                            <th>Reference</th>
                            <th>Status</th>
                            <th>Evidence</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transactions as $transaction)

                            @php
                                $status = strtolower($transaction['status'] ?? 'unknown');

                                $statusClass = in_array($status, [
                                    'approved'
                                ]) ? 'status-approved' : (
                                    $status === 'pending'
                                        ? 'status-pending'
                                        : (
                                            in_array($status, ['rejected', 'declined', 'returned'])
                                                ? 'status-rejected'
                                                : 'status-other'
                                        )
                                );
                            @endphp

                            <tr>
                                <td>
                                    {{ $transaction['date'] }}
                                </td>

                                <td>
                                    <strong>{{ $transaction['source'] }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        #{{ $transaction['source_id'] }}
                                    </small>
                                </td>

                                <td>{{ $transaction['office'] }}</td>

                                <td>{{ $transaction['description'] }}</td>

                                <td>{{ $transaction['category'] }}</td>

                                <td>{{ $transaction['initiator'] }}</td>

                                <td>{{ $transaction['recipient'] }}</td>

                                <td>{{ $transaction['payment_method'] }}</td>

                                <td>{{ $transaction['reference'] }}</td>

                                <td>
                                    <span class="status-label {{ $statusClass }}">
                                        {{ $status }}
                                    </span>
                                </td>

                                <td>
                                    @if($transaction['evidence'])
                                        <span class="text-success">
                                            <i class="fa fa-check-circle"></i> Recorded
                                        </span>
                                    @else
                                        <span class="text-danger">
                                            <i class="fa fa-times-circle"></i> Missing
                                        </span>
                                    @endif
                                </td>

                                <td class="text-right amount">
                                    K{{ number_format($transaction['amount'], 2) }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted">
                                    No transactions found for the selected period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if($transactions->count() > 0)
                        <tfoot>
                            <tr>
                                <th colspan="11" class="text-right">
                                    Total recorded outflows
                                </th>
                                <th class="text-right amount">
                                    K{{ number_format($totalRecordedOutflows, 2) }}
                                </th>
                            </tr>
                        </tfoot>
                    @endif

                </table>
            </div>
            </div>

        </div>

        {{-- CONTROL WARNING --}}

        <div class="alert alert-warning">
            <h4>
                <i class="fa fa-exclamation-triangle"></i>
                Important control limitation
            </h4>

            <p>
                This dashboard consolidates records from the existing
                Expenses, Fund Movements and Wage Bills systems. An approved
                record is not necessarily proof of successful settlement.
                A populated attachment field is not proof that the document
                is valid. Reconciliation cannot be confirmed until the
                payment records are matched against bank or wallet statements.
            </p>
        </div>

    </section>
</div>

@stop


@extends('layouts.master')

@section('title', 'Money Movement Dashboard')

@section('content')

<style>
    .money-dashboard {
        padding: 10px 0 30px;
    }

    .money-dashboard .panel-card {
        background: #fff;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,.06);
        border: 1px solid #edf0f2;
    }

    .money-dashboard .metric {
        min-height: 125px;
        border-left: 4px solid #3c8dbc;
    }

    .money-dashboard .metric .metric-label {
        color: #777;
        font-size: 13px;
        text-transform: uppercase;
        font-weight: 600;
    }

    .money-dashboard .metric .metric-value {
        font-size: 27px;
        font-weight: 700;
        margin-top: 12px;
        color: #222;
    }

    .money-dashboard .metric .metric-description {
        color: #888;
        font-size: 12px;
        margin-top: 5px;
    }

    .money-dashboard .section-heading {
        font-weight: 700;
        font-size: 18px;
        margin: 0 0 5px;
    }

    .money-dashboard .section-description {
        color: #777;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .money-dashboard .progress {
        height: 9px;
        margin: 8px 0 15px;
        background: #edf0f2;
        border-radius: 10px;
    }

    .money-dashboard .progress-bar {
        border-radius: 10px;
    }

    .money-dashboard .status-label {
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-block;
    }

    .status-approved {
        background: #e5f6eb;
        color: #218838;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-rejected,
    .status-declined,
    .status-returned {
        background: #f8d7da;
        color: #721c24;
    }

    .status-other {
        background: #e9ecef;
        color: #495057;
    }

    .money-dashboard .table th {
        background: #f7f9fa;
        white-space: nowrap;
    }

    .money-dashboard .table td {
        vertical-align: middle !important;
    }

    .money-dashboard .amount {
        font-weight: 700;
        white-space: nowrap;
    }

    .money-dashboard .exception-number {
        font-size: 26px;
        font-weight: 700;
    }

    .money-dashboard .exception-card {
        border-left: 4px solid #dd4b39;
    }

    .money-dashboard .filter-form {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: end;
    }

    .money-dashboard .filter-form .form-group {
        margin-bottom: 0;
        min-width: 160px;
    }

    .money-dashboard .table-responsive {
        border: none;
    }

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

    .money-dashboard .collapse-toggle:focus {
        outline: none;
    }

    .money-dashboard .collapse-toggle .fa {
        margin-left: 10px;
        transition: transform .2s ease;
    }

    .money-dashboard .collapse-toggle[aria-expanded="true"] .fa {
        transform: rotate(180deg);
    }

    .money-dashboard .collapse-summary {
        color: #777;
        font-size: 12px;
        font-weight: 400;
        margin-left: 8px;
    }

    @media(max-width: 767px) {
        .money-dashboard .metric .metric-value {
            font-size: 22px;
        }

        .money-dashboard .filter-form .form-group {
            width: 100%;
        }
    }
</style>

<div class="content-wrapper money-dashboard">

    <section class="content-header">
        <h1>
            <i class="fa fa-line-chart"></i>
            Money Movement Dashboard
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
        </p>

        <div class="row">

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Total recorded outflows</div>
                    <div class="metric-value text-danger">
                        K{{ number_format($totalRecordedOutflows, 2) }}
                    </div>
                    <div class="metric-description">
                        Expenses + fund outflows + approved payroll
                    </div>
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

                    @php
                        $outflowBase = max((float)$totalRecordedOutflows, 0.01);
                    @endphp

                    @foreach($typeBreakdown as $type)
                        @php
                            $percentage = ($type['amount'] / $outflowBase) * 100;
                        @endphp

                        <div style="margin-bottom:18px;">
                            <div class="clearfix">
                                <strong>{{ $type['label'] }}</strong>

                                <span class="pull-right amount">
                                    K{{ number_format($type['amount'], 2) }}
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
                            </small>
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
                                    <th class="text-right">Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($categoryBreakdown as $category)
                                    <tr>
                                        <td>{{ $category['category'] }}</td>
                                        <td>{{ $category['count'] }}</td>
                                        <td class="text-right amount">
                                            K{{ number_format($category['amount'], 2) }}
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
                            <th class="text-right">Total amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($officeBreakdown as $office)
                            <tr>
                                <td><strong>{{ $office['office'] }}</strong></td>
                                <td>{{ number_format($office['count']) }}</td>
                                <td class="text-right amount">
                                    K{{ number_format($office['amount'], 2) }}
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
                                <th class="text-right">Total wage bill</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($wageBillBreakdown as $branch)
                                <tr>
                                    <td><strong>{{ $branch['office'] }}</strong></td>
                                    <td>{{ number_format($branch['employee_count']) }}</td>
                                    <td class="text-right amount">
                                        K{{ number_format($branch['amount'], 2) }}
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
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Pending</div>
                    <div class="metric-value text-warning">
                        {{ number_format($pendingCount) }}
                    </div>
                    <div class="metric-description">Awaiting a decision</div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Rejected / Returned</div>
                    <div class="metric-value text-danger">
                        {{ number_format($rejectedCount) }}
                    </div>
                    <div class="metric-description">Not approved as submitted</div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="panel-card metric">
                    <div class="metric-label">Other statuses</div>
                    <div class="metric-value">
                        {{ number_format($otherStatusCount) }}
                    </div>
                    <div class="metric-description">Draft or other states</div>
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
                    </span>
                </div>

                <div class="col-sm-6">
                    <span class="text-danger">
                        <i class="fa fa-exclamation-circle"></i>
                        {{ $withoutEvidence }} without evidence recorded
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
                            K{{ number_format($totalDeposits, 2) }} · Show / hide details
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
                        {{ number_format($transactions->count()) }} records · Show / hide details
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

@extends('layouts.master')

@section('title')
    Branch Manager Dashboard
@endsection

@section('content')

@php
// ================= MOCK DATA =================

function totalAmount($transactions) {
    return array_sum(array_map(fn($t) => $t['amount'] ?? 0, $transactions));
}


@endphp

{{-- ========================================================= --}}
{{-- CONSULTANT TARGET EARLY WARNING --}}
{{-- ========================================================= --}}

<div class="box box-danger">

<div class="box-header with-border"
     onclick="toggleEarlyWarning()"
     style="cursor:pointer;">

    <h3 class="box-title">
        <i class="fa fa-warning"></i>
     Missed Target Early Warning
    </h3>

    <div class="box-tools pull-right">

        <span class="label label-danger"
              style="font-size:13px; padding:6px 10px;">
            {{ count($targetEarlyWarnings ?? []) }} Consultant(s)
        </span>

        <button type="button"
                class="btn btn-box-tool"
                onclick="event.stopPropagation(); toggleEarlyWarning();">
            <i id="earlyWarningArrow" class="fa fa-chevron-down"></i>
        </button>

    </div>

</div>

<div class="box-body"
     id="earlyWarningBody"
     style="display:none;">

    @if(!empty($targetEarlyWarnings) && count($targetEarlyWarnings) > 0)

        <div class="alert alert-danger" style="margin-bottom:15px;">
            <i class="fa fa-exclamation-triangle"></i>
            <strong>Early Warning:</strong>
            The following loan consultants have missed their target
            for <strong>two consecutive cycles</strong> and require attention.
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead style="background:#f4f4f4;">
                    <tr>
                        <th style="width:40px;">#</th>
                        <th>Consultant</th>
                        <th>Branch</th>
                        <th>Target History</th>
                        <th>Consecutive Misses</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($targetEarlyWarnings as $index => $warning)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>
                                    {{ $warning['name'] ?? 'N/A' }}
                                </strong>
                            </td>

                            <td>
                                {{ $warning['office_name'] ?? $warning['office_id'] ?? 'N/A' }}
                            </td>

                            <td>

                                @php
                                    $history = $warning['target_history'] ?? [];
                                @endphp

                                <div style="white-space:nowrap;">

                                    @foreach($history as $value)

                                        @if((int)$value === 1)

                                            <span title="Target Met"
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

                                            <span title="Target Missed"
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
                                    Newest â†’ oldest
                                </small>

                            </td>

                            <td>

                                <span class="label label-danger"
                                      style="font-size:12px;">

                                    {{ $warning['consecutive_misses'] ?? 2 }}
                                    consecutive misses

                                </span>

                            </td>

                            <td>

                                @if(!empty($warning['user_id']))

                                    <a href="/user/{{ $warning['user_id'] }}/staff_info"
                                       class="btn btn-xs btn-danger">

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


{{-- ======================================== --}}
{{-- BRANCH TARGET ACHIEVEMENTS --}}
{{-- ======================================== --}}

<div style="
    margin:15px 0 20px;
    border-radius:10px;
    overflow:hidden;
    background:linear-gradient(110deg,#173b75,#284fc0);
    color:white;
    box-shadow:0 3px 12px rgba(23,59,117,0.18);
">

    {{-- COLLAPSED HEADER --}}
    <div onclick="toggleBranchTargetAchievements()"
         style="padding:14px 18px;cursor:pointer;">

        <div class="row" style="display:flex;align-items:center;flex-wrap:wrap;">

            <div class="col-md-3 col-sm-12" style="margin-bottom:8px;">
                <div style="display:flex;align-items:center;">
                    <span style="font-size:28px;margin-right:10px;">ðŸ†</span>
                    <div>
                        <div style="font-size:16px;font-weight:800;">
                            BRANCH TARGETS
                        </div>
                        <small style="color:#dbeafe;">
                            Targets achieved by your team
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-md-2 col-xs-4 text-center">
                <div style="font-size:25px;font-weight:800;">
                    {{ $branchTargetSummary['total'] }}
                </div>
                <small style="color:#dbeafe;">TOTAL ACHIEVED</small>
            </div>

            <div class="col-md-2 col-xs-4 text-center">
                <div style="font-size:22px;font-weight:800;">
                    {{ $branchTargetSummary['regular'] }}
                </div>
                <small style="color:#dbeafe;">ðŸŽ¯ REGULAR</small>
            </div>

            <div class="col-md-2 col-xs-4 text-center">
                <div style="font-size:22px;font-weight:800;color:#fde68a;">
                    {{ $branchTargetSummary['double'] }}
                </div>
                <small style="color:#fde68a;">ðŸ¥ˆ DOUBLE</small>
            </div>

            <div class="col-md-2 col-xs-4 text-center">
                <div style="font-size:22px;font-weight:800;color:#fcd34d;">
                    {{ $branchTargetSummary['triple'] }}
                </div>
                <small style="color:#fcd34d;">ðŸ‘‘ TRIPLE</small>
            </div>

            <div class="col-md-1 col-xs-2 text-center">
                <i id="branchTargetArrow"
                   class="fa fa-chevron-down"
                   style="font-size:17px;"></i>
            </div>

        </div>
    </div>

    {{-- EXPANDED CONTENT --}}
    <div id="branchTargetAchievementsBody"
         style="display:none;background:white;color:#333;border-top:3px solid #facc15;">

        <div style="padding:18px;">

            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;margin-bottom:15px;">

                <strong style="font-size:15px;">
                    <i class="fa fa-trophy" style="color:#d4a017;"></i>
                    Consultant Achievement Breakdown
                </strong>

                <small class="text-muted">
                    {{ date('d M Y', strtotime($start_date)) }}
                    -
                    {{ date('d M Y', strtotime($end_date)) }}
                </small>

            </div>

            @forelse($branchTargetConsultants as $consultant)

                <div style="
                    border:1px solid #e8edf3;
                    border-radius:9px;
                    margin-bottom:12px;
                    overflow:hidden;
                ">

                    {{-- CONSULTANT SUMMARY --}}
                    <div style="padding:13px;background:#f8fafc;">

                        <div class="row" style="display:flex;align-items:center;flex-wrap:wrap;">

                            <div class="col-md-3 col-xs-12">
                                <strong style="font-size:14px;">
                                    <i class="fa fa-user-circle" style="color:#284fc0;"></i>
                                    {{ $consultant['name'] }}
                                </strong>
                            </div>

                            <div class="col-md-2 col-xs-3 text-center">
                                <strong style="font-size:18px;">
                                    {{ $consultant['total'] }}
                                </strong>
                                <div style="font-size:10px;color:#888;">TOTAL</div>
                            </div>

                            <div class="col-md-2 col-xs-3 text-center">
                                <strong style="color:#16834b;">
                                    {{ $consultant['regular'] }}
                                </strong>
                                <div style="font-size:10px;color:#888;">REGULAR</div>
                            </div>

                            <div class="col-md-2 col-xs-3 text-center">
                                <strong style="color:#b8860b;">
                                    {{ $consultant['double'] }}
                                </strong>
                                <div style="font-size:10px;color:#888;">DOUBLE</div>
                            </div>

                            <div class="col-md-2 col-xs-3 text-center">
                                <strong style="color:#d97706;">
                                    {{ $consultant['triple'] }}
                                </strong>
                                <div style="font-size:10px;color:#888;">TRIPLE</div>
                            </div>

                            <div class="col-md-1 col-xs-12 text-right">
                                <a href="{{ url('user/' . $consultant['user_id'] . '/staff_info') }}"
                                   class="btn btn-xs btn-primary">
                                    View
                                </a>
                            </div>

                        </div>

                    </div>

                    {{-- INDIVIDUAL TARGET HISTORY --}}
                    <div style="padding:12px 15px;">

                        <div style="font-size:12px;font-weight:bold;color:#777;margin-bottom:8px;">
                            ACHIEVEMENT HISTORY
                        </div>

                        <div style="display:flex;flex-wrap:wrap;gap:8px;">

                            @foreach($consultant['targets'] as $target)

                                <div style="
                                    display:inline-flex;
                                    align-items:center;
                                    padding:7px 11px;
                                    border-radius:6px;
                                    background:#f0fdf4;
                                    border:1px solid #d1fae5;
                                    font-size:12px;
                                ">

                                    @if($target->target_level == 40000)
                                        ðŸŽ¯
                                        <strong style="color:#16834b;margin-left:5px;">
                                            Regular
                                        </strong>
                                    @elseif($target->target_level == 80000)
                                        ðŸ¥ˆ
                                        <strong style="color:#b8860b;margin-left:5px;">
                                            Double
                                        </strong>
                                    @elseif($target->target_level == 120000)
                                        ðŸ‘‘
                                        <strong style="color:#d97706;margin-left:5px;">
                                            Triple
                                        </strong>
                                    @endif

                                    <span style="margin-left:7px;color:#555;">
                                        {{ date('d M Y', strtotime($target->date)) }}
                                    </span>

                                    <i class="fa fa-check-circle"
                                       style="color:#16a34a;margin-left:7px;"></i>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center" style="padding:25px;color:#888;">
                    <div style="font-size:35px;">ðŸŽ¯</div>
                    <strong>No targets achieved during this period.</strong>
                    <p style="margin-top:5px;">
                        Your team's next achievement could be just around the corner!
                    </p>
                </div>

            @endforelse

            <div style="
                text-align:center;
                padding:12px;
                background:#fffbeb;
                color:#a16207;
                border-radius:7px;
                font-weight:bold;
                margin-top:15px;
            ">
                ðŸŽ‰ Great work, team! Every achievement counts.
            </div>

        </div>

    </div>

</div>


<!-- ================= DAILY PERFORMANCE CARD ================= -->
<div class="card shadow-sm" style="border-radius:12px; overflow:hidden; border:0;">
    <div style="padding:14px 18px; border-bottom:1px solid #f1f1f1; background:#fff;">
        <h3 style="margin:0; font-size:18px; font-weight:600;">
            Daily {{ $branch['name'] ?? 'Branch' }} Performance Summary
        </h3>
        <small style="color:#8b929a;">
            Click to view category totals, then click a category to view transactions
        </small>
    </div>

    @php
        $branchTransactions = $branch['transactions'] ?? [];
        $fullPaymentsTotal = totalAmount($branchTransactions['full_payments'] ?? []);
        $reloansTotal = totalAmount($branchTransactions['reloans'] ?? []);
        $partPaymentsTotal = totalAmount($branchTransactions['part_payments'] ?? []);
        $newLoansTotal = totalAmount($branchTransactions['new_loans'] ?? []);
        $expensesTotal = totalAmount($branchTransactions['expenses'] ?? []);
        $advancesTotal = totalAmount($branchTransactions['advances'] ?? []);
        $grandTotal = $fullPaymentsTotal + $reloansTotal + $partPaymentsTotal + $newLoansTotal + $expensesTotal + $advancesTotal;
    @endphp

    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr style="background:#f8f9fb; font-size:12px; text-transform:uppercase;">
                    <th style="width:40px;"></th>
                    <th>Branch</th>
                    <th>Collections</th>
                    <th>Loans</th>
                    <th>Cash C/F</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr class="main-row" data-index="0" style="cursor:pointer;">
                    <td style="text-align:center;"><i class="fa fa-plus toggle-icon"></i></td>
                    <td><strong>{{ $branch['name'] ?? 'Branch' }}</strong></td>
                    <td style="color:#28a745;">K{{ number_format($branch['collections'] ?? 0, 2) }}</td>
                    <td style="color:#007bff;">K{{ number_format($branch['new_loans'] ?? 0, 2) }}</td>
                    <td>-</td>
                    <td><strong>K{{ number_format($grandTotal, 2) }}</strong></td>
                </tr>

                <!-- DETAIL ROW -->
                <tr class="detail-row" id="detail-0" style="display:none; background:#f8fafc;">
                    <td colspan="6">
                        <div style="padding:18px;">
                            <div style="background:#fff; border:1px solid #edf1f5; border-radius:10px; overflow:hidden;">
                                <div style="padding:14px 16px; border-bottom:1px solid #f1f3f5;">
                                    <strong>{{ strtoupper($branch['name'] ?? 'Branch') }} TRANSACTION SUMMARY</strong>
                                </div>
                                <div style="padding:16px;">
                                    @php
                                        $categories = [
                                            'full_payments' => ['Full Payments', $fullPaymentsTotal],
                                            'reloans' => ['Reloans', $reloansTotal],
                                            'part_payments' => ['Part Payments', $partPaymentsTotal],
                                            'new_loans' => ['New Loans', $newLoansTotal],
                                            'expenses' => ['Expenses', $expensesTotal],
                                            'advances' => ['Advances', $advancesTotal],
                                        ];
                                    @endphp

                                    @foreach($categories as $key => [$label, $total])
                                        <div class="category-row"
                                             data-target="cat-0-{{ $key }}"
                                             style="cursor:pointer; margin-bottom:10px; padding:12px; border:1px solid #eee; border-radius:8px; display:flex; justify-content:space-between;">
                                            <strong>{{ $label }}</strong>
                                            <div>
                                                <span style="font-weight:700;">K{{ number_format($total, 2) }}</span>
                                                <i class="fas fa-caret-right sub-toggle-icon"></i>
                                            </div>
                                        </div>

                                        <div id="cat-0-{{ $key }}" class="sub-detail" style="display:none; margin-bottom:12px;">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Date</th>
                                                        <th>Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($branch['transactions'][$key] ?? [] as $txn)
                                                        <tr>
                                                            <td>{{ $txn['name'] }}</td>
                                                            <td>{{ $txn['date'] }}</td>
                                                            <td>K{{ number_format($txn['amount'],2) }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center">No {{ strtolower($label) }} found.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>
</div>

<!-- ================= FILTER ================= -->

<section class="content">
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-filter"></i> Filter Period</h3>
    </div>
    <div class="box-body">
        <form method="GET" class="row">
            <div class="col-md-4">
                <label>Start Date</label>
                <input type="date" name="start_date" value="{{ $start_date }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label>End Date</label>
                <input type="date" name="end_date" value="{{ $end_date }}" class="form-control">
            </div>
            <div class="col-md-4" style="margin-top:25px;">
                <button class="btn btn-primary">
                    <i class="fa fa-search"></i> Apply Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= BRANCH SUMMARY ================= -->
<div class="box box-success">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-building"></i> {{ $branch['office'] ?? ($branch['name'] ?? 'Branch') }} Performance
        </h3>
    </div>
    <div class="box-body">
        <!-- KPI CARDS -->
     <div class="row" style="margin-bottom:20px;">

       <div class="text-center" style="margin-bottom: 20px;">
            <button type="button" class="btn btn-success" id="toggleView">
                <i class="fa fa-book"></i> Ledger
            </button>
        </div>

    <div class="col-md-3">
        <div class="small-box" style="background:#4e73df; color:#fff;">
            <div class="inner">
                <h3>{{ number_format($branch_data['total_uncollected'] ?? 0,2) }}</h3>
                <p>Branch Cycle Opening Uncollected</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="small-box" style="background:#1cc88a; color:#fff;">
            <div class="inner">
                <h3>{{ number_format($branch_data['total_collected'] ?? 0,2) }}</h3>
                <p>Branch Total Cycle Collected</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="small-box" style="background:#f6c23e; color:#fff;">
            <div class="inner">
                <h3>{{ number_format($branch_data['given_out'] ?? 0,2)}}</h3>
                <p>Branch Given Out</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="small-box" style="background:#e74a3b; color:#fff;">
            <div class="inner">
                <h3>{{ number_format($branch_data['still_uncollected'] ?? 0,2) }}</h3>
                <p>Branch Still Uncollected</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="small-box" style="background:#36b9cc; color:#fff;">
            <div class="inner">
                <h3>{{$branch_data['consultants_count'] ?? 0}}</h3>
                <p>Branch Staff</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="small-box" style="background:#858796; color:#fff;">
            <div class="inner">
                <h3>{{$branch_data['targets_met_count'] ?? 0}}</h3>
                <p>Branch Targets Met</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="small-box" style="background:#5a5c69; color:#fff;">
            <div class="inner">
                <h3>{{ number_format(($branch_data['efficiency'] ?? 0)*100,2) }}%</h3>
                <p>Branch Efficiency</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="small-box" style="background:#fd7e14; color:#fff;">
            <div class="inner">
                <h3>{{ number_format(($branch_data['pdua'] ?? 0)*100,2) }}%</h3>
                <p>Branch PDUA</p>
            </div>
        </div>
    </div>

      {{-- LEDGER VIEW --}}
        <div id="ledgerView" style="display: none;">

            {{-- TOGGLE SWITCH --}}
            <div class="ledger-toggle text-center">
                <div class="toggle-wrapper">
                    <div class="toggle-slider"></div>

                    <button class="toggle-btn active" data-target="collections">
                        Cycle Opening Uncollected
                    </button>
                    <button class="toggle-btn" data-target="disbursements">
                        Total Cycle Collected
                    </button>
                    <button class="toggle-btn" data-target="adjustments">
                        Total Cycle Given Out
                    </button>
                </div>
            </div>

            {{-- LEDGER SECTIONS --}}

            {{-- Collections --}}
            <div class="ledger-section" id="collections">
                <p class="text-muted text-center">Cycle Opening Uncollected</p>
                    <p class="text-muted text-center" style="margin-top: 8px;">
            <i class="fa fa-info-circle"></i>
These are the balances of all branch loans as of  {{ date("jS M, Y", strtotime($start_date)) }}. Please note that any charges do not increase branch uncollected balance, while loans with interest waivers reduce the uncollected amount accordingly.
        </p>

                <div class="table-responsive" style="margin-top: 20px;">
                    <table class="table table-bordered table-striped" id="cycleOpeningTable">
                        <thead>
                            <tr>
                                <th>Loan ID</th>
                                <th>Client Name</th>
                                <th>Amount Due</th>
                                <th>Balance</th>
                                <th>Due Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="5" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Disbursements --}}
            <div class="ledger-section" id="disbursements" style="display:none;">
                <p class="text-muted text-center">Total Cycle Collected</p>

                <div class="table-responsive" style="margin-top: 20px;">
                    <table class="table table-bordered table-striped" id="totalCollectedTable">
                        <thead>
                            <tr>
                                <th>Loan ID</th>
                                <th>Client Name</th>
                                <th>Transaction Type</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="4" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Adjustments --}}
            <div class="ledger-section" id="adjustments" style="display:none;">
                <p class="text-muted text-center">Total Cycle Given Out</p>

                <div class="table-responsive" style="margin-top: 20px;">
                    <table class="table table-bordered table-striped" id="givenOutTable">
                        <thead>
                            <tr>
                                <th>Loan ID</th>
                                <th>Client Name</th>
                                <th>Transaction Type</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="4" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>




</div>

        <!-- CONSULTANTS TABLE -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead style="background:#f4f4f4;">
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
                                                <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($consultants as $c)
                        <tr>
                            <td><strong>{{ $c['name'] }}</strong></td>
                            <td>{{ number_format($c['total_uncollected'],2) }}</td>
                            <td>{{ number_format($c['total_collected'],2) }}</td>
                            <td>{{ number_format($c['still_uncollected'],2) }}</td>
                            <td>{{ number_format($c['given_out'],2) }}</td>
                            <td>{{ number_format($c['carry_over'],2) }}</td>
                            <td><span class="label label-info">{{ number_format($c['pdua']*100,2) }}%</span></td>
                            <td>
                                @if($c['target_met_current'])
                                    <span class="label label-success">Met</span>
                                @else
                                    <span class="label label-danger">Not Met</span>
                                @endif
                            </td>
                            <td>
                                @foreach($c['target_history'] as $h)
                                    <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $h ? '#00a65a' : '#dd4b39' }};margin-right:3px;"></span>
                                @endforeach
                            </td>
                            <td>{{ $c['cycle_end_on'] }}</td>
                            <td>
                                <a href="{{ url('user/' . $c['user_id'] . '/staff_info') }}" class="text-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>



        
    {{-- LOCKOUT TRAIL & UNPAID PENALTY --}}
    @php
        $trailData = $lockoutTrail['data'] ?? [];
        $summary = $trailData['summary'] ?? [];
        $lockouts = $trailData['lockouts'] ?? [];
        $unpaidPenalty = (float) ($summary['unpaid_penalty'] ?? 0);
        $totalLockouts = (int) ($summary['total_lockouts'] ?? 0);
    @endphp
    <div class="box box-solid" style="margin-top: 20px; border-radius: 10px; overflow: hidden; border: 1px solid @if($unpaidPenalty > 0) #fecaca @else #e8edf3 @endif; background: #fff;">
        <div class="box-header with-border" style="background: @if($unpaidPenalty > 0) linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%) @else linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%) @endif; border-bottom: 1px solid @if($unpaidPenalty > 0) #fecaca @else #bbf7d0 @endif; padding: 16px 20px; cursor: pointer;" onclick="var c=document.getElementById('lockoutTrailContent'); c.style.display=(c.style.display==='none'?'block':'none'); var a=this.querySelector('.fa-chevron-down'); if(a){a.style.transform=(c.style.display==='none'?'rotate(-90deg)':'rotate(0deg)');}">
            <h3 class="box-title" style="margin: 0; display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; color: @if($unpaidPenalty > 0) #991b1b @else #166534 @endif;">
                <i class="fa fa-lock" style="color: @if($unpaidPenalty > 0) #dc2626 @else #16a34a @endif;"></i>
                Lockout Trail &amp; Penalty History
            </h3>
            <div class="box-tools pull-right" style="display: flex; align-items: center; gap: 12px;">
                @if($unpaidPenalty > 0)
                    <span class="label label-danger" style="font-size: 13px; padding: 8px 16px; border-radius: 20px; background: #fff; color: #dc2626; border: 1px solid #fecaca; font-weight: 700; box-shadow: 0 2px 8px rgba(220,38,38,.15);">
                        <i class="fa fa-exclamation-triangle"></i> K {{ number_format($unpaidPenalty, 2) }} UNPAID
                    </span>
                @else
                    <span class="label label-success" style="font-size: 13px; padding: 8px 16px; border-radius: 20px; background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; font-weight: 600;">
                        <i class="fa fa-check-circle"></i> ALL CLEAR
                    </span>
                @endif
                <i class="fa fa-chevron-down" style="color: @if($unpaidPenalty > 0) #dc2626 @else #16a34a @endif; font-size: 14px; transition: transform .2s; transform: rotate(-90deg);"></i>
            </div>
        </div>

        <div id="lockoutTrailContent" style="display: none;">
            <div class="box-body" style="padding: 20px;">
                <div style="margin-bottom: 20px; padding: 20px; background: @if($unpaidPenalty > 0) #fef2f2 @else #f0fdf4 @endif; border: 1px solid @if($unpaidPenalty > 0) #fecaca @else #bbf7d0 @endif; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 56px; height: 56px; border-radius: 14px; background: @if($unpaidPenalty > 0) #fee2e2 @else #dcfce7 @endif; display: flex; align-items: center; justify-content: center;">
                            <i class="fa @if($unpaidPenalty > 0) fa-exclamation-circle @else fa-check-circle @endif" style="font-size: 24px; color: @if($unpaidPenalty > 0) #dc2626 @else #16a34a @endif;"></i>
                        </div>
                        <div>
                            <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: @if($unpaidPenalty > 0) #991b1b @else #166534 @endif;">Total Unpaid Penalty</div>
                            <div style="font-size: 30px; font-weight: 800; color: @if($unpaidPenalty > 0) #dc2626 @else #16a34a @endif; line-height: 1.1;">K {{ number_format($unpaidPenalty, 2) }}</div>
                        </div>
                    </div>
                    <div style="text-align: right; min-width: 180px;">
                        <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">Total Lockout Events</div>
                        <div style="font-size: 24px; font-weight: 700; color: #1f2937;">{{ $totalLockouts }}</div>
                    </div>
                </div>

                @if(count($lockouts) > 0)
                <div>
                    @foreach($lockouts as $lockout)
                        @php $lockoutPenalty = (float) ($lockout['penalty_amount'] ?? 0); @endphp
                        <div style="margin-bottom: 12px; padding: 16px; background: @if($lockout['is_locked']) #fef2f2 @else #f8fafc @endif; border: 1px solid @if($lockout['is_locked']) #fecaca @else #e2e8f0 @endif; border-radius: 10px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px;">
                                <div style="display: flex; align-items: center; gap: 12px; flex: 1; min-width: 250px;">
                                    <div style="width: 44px; height: 44px; border-radius: 10px; background: @if($lockout['is_locked']) #fee2e2 @else #dcfce7 @endif; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <i class="fa @if($lockout['is_locked']) fa-lock @else fa-unlock @endif" style="font-size: 18px; color: @if($lockout['is_locked']) #dc2626 @else #16a34a @endif;"></i>
                                    </div>
                                    <div>
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span style="font-size: 14px; font-weight: 600; color: #1e293b;">Lockout #{{ $loop->iteration }}</span>
                                            @if($lockout['is_locked'])
                                                <span style="background: #fef2f2; color: #dc2626; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 600; border: 1px solid #fecaca;">UNPAID</span>
                                            @else
                                                <span style="background: #f0fdf4; color: #16a34a; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 600; border: 1px solid #bbf7d0;">PAID</span>
                                            @endif
                                        </div>
                                        <div style="margin-top: 4px; font-size: 12px; color: #64748b;">
                                            Locked: @if(!empty($lockout['locked_at'])) {{ \Carbon\Carbon::parse($lockout['locked_at'])->format('d M Y, H:i') }} @else â€” @endif
                                            @if(!empty($lockout['unlocked_at']))
                                                | Unlocked: {{ \Carbon\Carbon::parse($lockout['unlocked_at'])->format('d M Y, H:i') }}
                                            @else
                                                | <span style="color: #dc2626; font-weight: 500;">Still Locked</span>
                                            @endif
                                            @if(!empty($lockout['unlocked_by_name']))
                                                | by {{ $lockout['unlocked_by_name'] }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div style="text-align: right; min-width: 150px;">
                                    <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 2px;">Lockouts</div>
                                    <div style="font-size: 16px; font-weight: 700; color: #374151;">{{ $lockout['lockout_count'] ?? 0 }}</div>
                                    <div style="margin-top: 6px; font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b;">Penalty</div>
                                    <div style="font-size: 18px; font-weight: 800; color: @if($lockout['is_locked']) #dc2626 @else #16a34a @endif;">K {{ number_format($lockoutPenalty, 2) }}</div>
                                </div>
                            </div>

                            @if(!empty($lockout['trails']) && count($lockout['trails']) > 0)
                            <div style="margin-top: 12px; padding-top: 12px; border-top: 1px dashed @if($lockout['is_locked']) #fecaca @else #e2e8f0 @endif;">
                                <div style="font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 8px;">Trail Details</div>
                                <div style="overflow-x: auto;">
                                    <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
                                        <thead>
                                            <tr style="background: #f8fafc;">
                                                <th style="padding: 8px 12px; text-align: left; font-weight: 600; color: #475569; font-size: 10px; text-transform: uppercase;">#</th>
                                                <th style="padding: 8px 12px; text-align: center; font-weight: 600; color: #475569; font-size: 10px; text-transform: uppercase;">Locked Count</th>
                                                <th style="padding: 8px 12px; text-align: right; font-weight: 600; color: #475569; font-size: 10px; text-transform: uppercase;">Penalty Charged</th>
                                                <th style="padding: 8px 12px; text-align: center; font-weight: 600; color: #475569; font-size: 10px; text-transform: uppercase;">Status</th>
                                                <th style="padding: 8px 12px; text-align: left; font-weight: 600; color: #475569; font-size: 10px; text-transform: uppercase;">Date Locked</th>
                                                <th style="padding: 8px 12px; text-align: left; font-weight: 600; color: #475569; font-size: 10px; text-transform: uppercase;">Date Unblocked</th>
                                                <th style="padding: 8px 12px; text-align: left; font-weight: 600; color: #475569; font-size: 10px; text-transform: uppercase;">Unblocked By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($lockout['trails'] as $trail)
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td style="padding: 8px 12px; color: #64748b;">{{ $loop->iteration }}</td>
                                                <td style="padding: 8px 12px; color: #374151; text-align: center; font-weight: 500;">{{ $trail['lockedout_count'] ?? 0 }}</td>
                                                <td style="padding: 8px 12px; color: #dc2626; text-align: right; font-weight: 600;">K {{ number_format((float) ($trail['penalty_charged'] ?? 0), 2) }}</td>
                                                <td style="padding: 8px 12px; text-align: center;">
                                                    @if(($trail['status'] ?? 'unpaid') === 'unpaid')
                                                        <span style="background: #fef2f2; color: #dc2626; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 600;">UNPAID</span>
                                                    @else
                                                        <span style="background: #f0fdf4; color: #16a34a; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 600;">PAID</span>
                                                    @endif
                                                </td>
                                                <td style="padding: 8px 12px; color: #374151; font-size: 12px;">
                                                    @if(!empty($trail['created_at'])) {{ \Carbon\Carbon::parse($trail['created_at'])->format('d M Y, H:i') }} @else â€” @endif
                                                </td>
                                                <td style="padding: 8px 12px; color: #374151; font-size: 12px;">
                                                    @if(!empty($trail['unlocked_at'])) {{ \Carbon\Carbon::parse($trail['unlocked_at'])->format('d M Y, H:i') }} @else <span style="color: #94a3b8;">â€”</span> @endif
                                                </td>
                                                <td style="padding: 8px 12px; color: #374151; font-size: 12px;">
                                                    @if(!empty($trail['unlocked_by_name'])) {{ $trail['unlocked_by_name'] }} @else <span style="color: #94a3b8;">â€”</span> @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @else
                <div style="text-align: center; padding: 40px 20px; color: #64748b;">
                    <i class="fa fa-lock" style="font-size: 40px; color: #16a34a; margin-bottom: 12px; display: block;"></i>
                    <div style="font-size: 15px; font-weight: 500; color: #16a34a;">No Lockout History</div>
                    <div style="font-size: 13px; margin-top: 4px;">This branch has never been locked for late approvals</div>
                </div>
                @endif

                <div style="text-align: right; margin-top: 20px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
                    <small style="color: #94a3b8;">Updated: {{ now()->format('d M Y, H:i:s') }}</small>
                </div>
            </div>
        </div>
    </div>

    </div>
</div>

 <!-- Short cut tools to: Loans, Collateral, Clients -->
@include('components.dashboard-shortcuts')
</section>

@include('components.policy-of-the-day')
@php
    $blockerUser = Sentinel::getUser();
    $debtBlocker = \App\Helpers\BlockerHelper::debt_blocker($blockerUser);
    $deadlines = \App\Models\Deadline::where('countdown_date', '>=', now())->orderBy('countdown_date', 'asc')->get();
@endphp

@include('components.deposit-deadline-modal')


@endsection


@if($office && is_null($office->workstations) && is_null($office->recruited))

<div class="modal fade" id="officeSetupModal"
     tabindex="-1"
     role="dialog"
     data-backdrop="static"
     data-keyboard="false">

    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">
                    <i class="fa fa-building"></i>
                    Branch Information
                </h4>
            </div>

            <div class="modal-body">

                <p>
                    Please provide the following information about your branch.
                </p>

                <div class="form-group">
                    <label>
                        How many workstations are assigned to your branch?
                    </label>

                    <input
                        type="number"
                        id="workstations"
                        class="form-control"
                        min="0"
                        step="1"
                        placeholder="Enter number of workstations"
                    >
                </div>

                <div class="form-group">
                    <label>
                        Has your branch recruited loan consultants?
                    </label>

                    <select id="recruited" class="form-control">
                        <option value="">-- Select --</option>
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>

                <div id="officeSetupError"
                     class="alert alert-danger"
                     style="display:none;">
                </div>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-primary"
                    id="saveOfficeInformation">

                    <i class="fa fa-save"></i>
                    Save Information

                </button>

            </div>

        </div>
    </div>
</div>

@endif

@section('footer-scripts')
<style>
.small-box { border-radius: 10px; }
.small-box .inner h3 { font-size: 22px; }
.table td, .table th { vertical-align: middle !important; }
</style>

<script>
$(function () {
    $('.main-row').on('click', function () {
        const detail = $('#detail-0');
        const icon = $(this).find('.toggle-icon');
        if (detail.is(':visible')) {
            detail.hide();
            icon.removeClass('fa-minus').addClass('fa-plus');
        } else {
            detail.show();
            icon.removeClass('fa-plus').addClass('fa-minus');
        }
    });

    $('.category-row').on('click', function () {
        const target = $('#' + $(this).data('target'));
        const icon = $(this).find('.sub-toggle-icon');
        target.toggle();
        if (target.is(':visible')) {
            icon.css('transform', 'rotate(90deg)');
        } else {
            icon.css('transform', 'rotate(0deg)');
        }
    });
});

           $(document).ready(function () {

    var showingLedger = false;

    $('#toggleView').on('click', function () {

        if (!showingLedger) {
            $('#summaryView').hide();
            $('#ledgerView').show();
            $(this).html('<i class="fa fa-bar-chart"></i> Summary');

            // Fetch initial collections table
            fetchCycleOpeningTable();

        } else {
            $('#ledgerView').hide();
            $('#summaryView').show();
            $(this).html('<i class="fa fa-book"></i> Ledger');
        }

        showingLedger = !showingLedger;
    });

    $('.toggle-btn').on('click', function () {

        var target = $(this).data('target');

        // Toggle active button
        $('.toggle-btn').removeClass('active');
        $(this).addClass('active');

        // Move slider
        $('.toggle-wrapper').attr('data-active', target);

        // Show correct section
        $('.ledger-section').hide();
        $('#' + target).fadeIn(200);

        // Fetch data for specific section
        if(target === 'collections') {
            fetchCycleOpeningTable();
        }
        if(target === 'disbursements') {
            fetchTotalCollectedTable();
        }
        if(target === 'adjustments') {
            fetchGivenOutTable();
        }
    });

    // --- FETCH FUNCTIONS ---

   function fetchCycleOpeningTable() {
    var $tableBody = $('#cycleOpeningTable tbody');
    $tableBody.html('<tr><td colspan="5" class="text-center">Loading...</td></tr>');

    $.ajax({
        url: 'https://lms2backend.whencefinancesystem.com/branch-cycle-opening-uncollected-table',
        method: 'GET',
        data: {
            office_id: '{{ $office_id }}',
            start_date: '{{ $start_date }}',
            end_date: '{{ $end_date }}'
        },
        success: function(response) {
            $tableBody.empty();

            if (!response.loans_uncollected || response.loans_uncollected.length === 0) {
                $tableBody.html('<tr><td colspan="5" class="text-center">No uncollected loans</td></tr>');
                return;
            }

            response.loans_uncollected.forEach(function(loan) {
                $tableBody.append(`
                    <tr>
                        <td>${loan.loan_id}</td>
                        <td>${loan.client_name}</td>
                        <td>${Number(loan.amount_due).toLocaleString()}</td>
                        <td>${Number(loan.balance).toLocaleString()}</td>
                        <td>${loan.due_date ? new Date(loan.due_date).toISOString().slice(0, 10) : '-'}</td>

                    </tr>
                `);
            });
        },
        error: function(err) {
            $tableBody.html('<tr><td colspan="5" class="text-center text-danger">Failed to load data</td></tr>');
            console.error(err);
        }
    });
}

function fetchTotalCollectedTable() {
    var $tableBody = $('#totalCollectedTable tbody');
    $tableBody.html('<tr><td colspan="4" class="text-center">Loading...</td></tr>');

    $.ajax({
        url: 'https://lms2backend.whencefinancesystem.com/branch-total-collected-table',
        method: 'GET',
        data: {
            office_id: '{{ $office_id }}',
            start_date: '{{ $start_date }}',
            end_date: '{{ $end_date }}'
        },
        success: function(response) {
            $tableBody.empty();

            if (!response.collected_transactions || response.collected_transactions.length === 0) {
                $tableBody.html('<tr><td colspan="4" class="text-center">No collected transactions</td></tr>');
                return;
            }

            response.collected_transactions.forEach(function(tx) {
                $tableBody.append(`
                    <tr>
                        <td>${tx.loan_id}</td>
                        <td>${tx.client_name}</td>
                        <td>${tx.transaction_type}</td>
                        <td>${Number(tx.amount).toLocaleString()}</td>
                    </tr>
                `);
            });
        },
        error: function(err) {
            $tableBody.html('<tr><td colspan="4" class="text-center text-danger">Failed to load data</td></tr>');
            console.error(err);
        }
    });
}

function fetchGivenOutTable() {
    var $tableBody = $('#givenOutTable tbody');
    $tableBody.html('<tr><td colspan="4" class="text-center">Loading...</td></tr>');

    $.ajax({
        url: 'https://lms2backend.whencefinancesystem.com/branch-given-out-table',
        method: 'GET',
        data: {
            office_id: '{{ $office_id }}',
            start_date: '{{ $start_date }}',
            end_date: '{{ $end_date }}'
        },
        success: function(response) {
            $tableBody.empty();

            if (!response.given_out_breakdown || response.given_out_breakdown.length === 0) {
                $tableBody.html('<tr><td colspan="4" class="text-center">No given out transactions</td></tr>');
                return;
            }

            response.given_out_breakdown.forEach(function(tx) {
                $tableBody.append(`
                    <tr>
                        <td>${tx.loan_id !== null ? tx.loan_id : '-'}</td>
                        <td>${tx.client_name}</td>
                        <td>${tx.transaction_type}</td>
                        <td>${Number(tx.amount).toLocaleString()}</td>
                    </tr>
                `);
            });
        },
        error: function(err) {
            $tableBody.html('<tr><td colspan="4" class="text-center text-danger">Failed to load data</td></tr>');
            console.error(err);
        }
    });
}


});


$(document).ready(function () {

    // The modal only exists when both office fields are NULL,
    // so if it exists, show it.
    if ($('#officeSetupModal').length) {
        $('#officeSetupModal').modal('show');
    }


    $('#saveOfficeInformation').on('click', function () {

        const workstations = $('#workstations').val();
        const recruited = $('#recruited').val();

        $('#officeSetupError').hide().text('');


        if (workstations === '') {

            $('#officeSetupError')
                .text('Please enter the number of workstations.')
                .show();

            return;
        }


        if (parseInt(workstations) < 0) {

            $('#officeSetupError')
                .text('The number of workstations cannot be negative.')
                .show();

            return;
        }


        if (recruited === '') {

            $('#officeSetupError')
                .text('Please indicate whether the branch has recruited.')
                .show();

            return;
        }


        const button = $(this);

        button.prop('disabled', true);

        button.html(
            '<i class="fa fa-spinner fa-spin"></i> Saving...'
        );


        $.ajax({

            url: "{{ route('office.setup.update') }}",

            method: "POST",

            data: {
                _token: "{{ csrf_token() }}",
                workstations: workstations,
                recruited: recruited
            },

            success: function (response) {

                $('#officeSetupModal').modal('hide');

                location.reload();

            },

            error: function (xhr) {

                let message =
                    'Unable to save branch information.';

                if (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                ) {
                    message = xhr.responseJSON.message;
                }

                $('#officeSetupError')
                    .text(message)
                    .show();

                button.prop('disabled', false);

                button.html(
                    '<i class="fa fa-save"></i> Save Information'
                );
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


function toggleBranchTargetAchievements() {

    const body = document.getElementById('branchTargetAchievementsBody');
    const arrow = document.getElementById('branchTargetArrow');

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
@endsection

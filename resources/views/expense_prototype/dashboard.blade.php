@extends('layouts.master')

@section('title', 'Expenses & Cost Control')

@section('content')
<style>
    .ep-dashboard{--ink:#172b4d;--muted:#6b778c;--line:#e8edf3;--green:#176b5b;color:var(--ink);padding-bottom:24px}
    .ep-dashboard *{box-sizing:border-box}
    .ep-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:18px;margin:8px 0 20px}
    .ep-eyebrow{color:var(--green);font-size:11px;font-weight:700;letter-spacing:.11em;text-transform:uppercase;margin-bottom:7px}
    .ep-heading h2{margin:0;font-size:25px;line-height:1.25;font-weight:700;color:var(--ink)}
    .ep-heading p{margin:7px 0 0;color:var(--muted);font-size:13px;max-width:680px}
    .ep-actions{display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end}
    .ep-actions .btn{border-radius:7px;padding:9px 13px;font-weight:600}
    .ep-primary{background:var(--green);border-color:var(--green);color:#fff}
    .ep-primary:hover,.ep-primary:focus{background:#115849;border-color:#115849;color:#fff}
    .ep-panel,.ep-filter,.ep-kpi{background:#fff;border:1px solid var(--line);border-radius:10px;box-shadow:0 2px 8px rgba(23,43,77,.035)}
    .ep-filter{padding:14px 16px;margin-bottom:16px}
    .ep-filter-title{font-size:12px;font-weight:700;margin:0 0 10px}
    .ep-filter .form-group{margin:0 8px 0 0}
    .ep-filter label{display:block;color:var(--muted);font-size:11px;font-weight:600;margin-bottom:5px}
    .ep-filter .form-control{height:36px;min-width:155px;border-color:#dfe5ec;border-radius:6px;box-shadow:none}
    .ep-filter .btn{height:36px;margin-top:20px;border-radius:6px;font-weight:600}
    .ep-filter-note{color:var(--muted);font-size:11px;margin-left:5px}
    .ep-kpi-grid{margin-left:-7px;margin-right:-7px}
    .ep-kpi-grid>[class*="col-"]{padding-left:7px;padding-right:7px}
    .ep-kpi{position:relative;min-height:124px;padding:17px 18px;margin-bottom:14px;overflow:hidden}
    .ep-kpi:after{content:"";position:absolute;right:-22px;top:-27px;width:86px;height:86px;border-radius:50%;background:var(--soft,#eef4fb)}
    .ep-kpi-top{display:flex;align-items:center;justify-content:space-between;gap:10px;position:relative;z-index:1}
    .ep-kpi-label{color:var(--muted);font-size:11px;font-weight:700;letter-spacing:.045em;text-transform:uppercase}
    .ep-kpi-icon{width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;background:var(--soft,#eef4fb);color:var(--tone,#2864b4);font-size:14px}
    .ep-kpi-value{position:relative;z-index:1;margin-top:12px;color:var(--ink);font-size:25px;font-weight:750;line-height:1.15;overflow-wrap:anywhere}
    .ep-kpi-caption{position:relative;z-index:1;color:var(--muted);font-size:11px;margin-top:6px}
    .ep-green{--tone:#16856b;--soft:#e8f5f0}.ep-blue{--tone:#2864b4;--soft:#edf3fb}.ep-amber{--tone:#b7791f;--soft:#fff5df}.ep-red{--tone:#b54747;--soft:#fbeeee}
    .ep-panel{margin-bottom:16px;overflow:hidden}
    .ep-panel-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:16px 18px 12px;border-bottom:1px solid #eff2f6}
    .ep-panel-head h3{font-size:14px;font-weight:700;margin:0;color:var(--ink)}
    .ep-panel-head p{color:var(--muted);font-size:11px;margin:5px 0 0}
    .ep-panel-body{padding:16px 18px}
    .ep-chart-row{margin-bottom:17px}.ep-chart-row:last-child{margin-bottom:0}
    .ep-chart-meta{display:flex;justify-content:space-between;align-items:baseline;gap:12px;margin-bottom:7px}
    .ep-chart-name{color:#344563;font-size:12px;font-weight:600;min-width:0;overflow-wrap:anywhere}
    .ep-chart-amount{color:var(--ink);font-size:12px;font-weight:700;white-space:nowrap}
    .ep-track{width:100%;height:7px;border-radius:20px;background:#edf1f5;overflow:hidden}
    .ep-fill{height:100%;min-width:2px;border-radius:20px;background:linear-gradient(90deg,#176b5b,#39a58a)}
    .ep-fill-blue{background:linear-gradient(90deg,#2864b4,#6d9bd4)}
    .ep-chart-foot{display:flex;justify-content:space-between;color:var(--muted);font-size:10px;margin-top:5px}
    .ep-empty{padding:24px 12px;color:var(--muted);text-align:center;font-size:12px}
    .ep-empty i{display:block;color:#aab5c2;font-size:22px;margin-bottom:8px}
    .ep-table-wrap{overflow-x:auto}.ep-table{width:100%;margin:0;border-collapse:separate;border-spacing:0}
    .ep-table thead th{background:#f8fafc;color:#718096;border-top:0!important;border-bottom:1px solid var(--line)!important;padding:11px 14px!important;font-size:10px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;white-space:nowrap}
    .ep-table tbody td{color:#344563;border-top:0!important;border-bottom:1px solid #f0f2f5;padding:12px 14px!important;font-size:12px;vertical-align:middle!important}
    .ep-table tbody tr:last-child td{border-bottom:0}.ep-table tbody tr:hover{background:#fbfcfe}
    .ep-tx-name{color:var(--ink);font-weight:600}.ep-tx-sub{color:var(--muted);font-size:10px;margin-top:3px}
    .ep-amount{color:var(--ink);font-weight:700;white-space:nowrap}.ep-link{color:var(--green);font-weight:700;white-space:nowrap}
    .ep-link:hover{color:#115849;text-decoration:underline}
    .ep-panel-foot{padding:11px 18px;border-top:1px solid #eff2f6;background:#fcfdfe;text-align:right}
    .ep-panel-foot a{color:var(--green);font-size:12px;font-weight:700}
    .ep-note{padding:11px 14px;background:#f3f7fb;border-left:3px solid #6d93bf;border-radius:5px;color:#52657d;font-size:11px;line-height:1.5;margin-bottom:16px}
    @media(max-width:767px){
        .ep-heading{display:block}.ep-actions{justify-content:flex-start;margin-top:14px}.ep-heading h2{font-size:21px}
        .ep-filter .form-group{display:inline-block;margin:0 5px 9px 0}.ep-filter .form-control{min-width:135px}
        .ep-filter .btn{margin-top:0}.ep-kpi-value{font-size:22px}
        .ep-panel-head,.ep-panel-body{padding-left:14px;padding-right:14px}
    }
</style>

<div class="ep-dashboard">
    <div class="ep-heading">
        <div>
            <div class="ep-eyebrow">Financial management</div>
            <h2>Expenses &amp; Cost Control</h2>
            <p>Understand where money is being spent, compare branch activity and follow up on transactions that still need reconciliation.</p>
        </div>
        <div class="ep-actions">
            <a href="{{ route('expense.prototype.index') }}" class="btn btn-default"><i class="fa fa-list-ul"></i> All transactions</a>
            <a href="{{ route('expense.prototype.create') }}" class="btn ep-primary"><i class="fa fa-plus"></i> Record transaction</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    <div class="ep-note">
        <strong>How to read this dashboard:</strong>
        figures reflect the transactions currently supplied to this prototype for the selected date range.
        Use the transaction register to inspect individual records and supporting details.
    </div>

    <div class="ep-filter">
        <div class="ep-filter-title"><i class="fa fa-calendar"></i> Reporting period</div>
        <form method="GET" class="form-inline">
            <div class="form-group">
                <label for="ep-start">From</label>
                <input id="ep-start" type="date" name="start_date" value="{{ $start }}" class="form-control">
            </div>
            <div class="form-group">
                <label for="ep-end">To</label>
                <input id="ep-end" type="date" name="end_date" value="{{ $end }}" class="form-control">
            </div>
            <button type="submit" class="btn ep-primary"><i class="fa fa-filter"></i> Apply filters</button>
            <span class="ep-filter-note">Update the dates to view a different period.</span>
        </form>
    </div>

    <div class="row ep-kpi-grid">
        <div class="col-md-3 col-sm-6 col-xs-6">
            <div class="ep-kpi ep-green">
                <div class="ep-kpi-top"><div class="ep-kpi-label">Recorded expenditure</div><span class="ep-kpi-icon"><i class="fa fa-money"></i></span></div>
                <div class="ep-kpi-value">K{{ number_format($total, 2) }}</div>
                <div class="ep-kpi-caption">Total value in the selected period</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-6">
            <div class="ep-kpi ep-blue">
                <div class="ep-kpi-top"><div class="ep-kpi-label">Transactions recorded</div><span class="ep-kpi-icon"><i class="fa fa-files-o"></i></span></div>
                <div class="ep-kpi-value">{{ number_format($count) }}</div>
                <div class="ep-kpi-caption">Number of records in this period</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-6">
            <div class="ep-kpi ep-amber">
                <div class="ep-kpi-top"><div class="ep-kpi-label">Average transaction</div><span class="ep-kpi-icon"><i class="fa fa-calculator"></i></span></div>
                <div class="ep-kpi-value">K{{ number_format($average, 2) }}</div>
                <div class="ep-kpi-caption">Average value per recorded transaction</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-6">
            <div class="ep-kpi ep-red">
                <div class="ep-kpi-top"><div class="ep-kpi-label">Awaiting reconciliation</div><span class="ep-kpi-icon"><i class="fa fa-exchange"></i></span></div>
                <div class="ep-kpi-value">{{ number_format($unreconciled) }}</div>
                <div class="ep-kpi-caption">Records not yet marked as reconciled</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="ep-panel">
                <div class="ep-panel-head">
                    <div><h3>Where is the money going?</h3><p>Recorded expenditure grouped by category</p></div>
                    <i class="fa fa-pie-chart" style="color:#8b99aa;font-size:17px"></i>
                </div>
                <div class="ep-panel-body">
                    @forelse($categoryTotals as $category => $row)
                        @php $categoryShare = $total > 0 ? min(100, max(0, ($row['total'] / $total) * 100)) : 0; @endphp
                        <div class="ep-chart-row">
                            <div class="ep-chart-meta">
                                <span class="ep-chart-name">{{ $category }}</span>
                                <span class="ep-chart-amount">K{{ number_format($row['total'], 2) }}</span>
                            </div>
                            <div class="ep-track"><div class="ep-fill" style="width: {{ $categoryShare }}%"></div></div>
                            <div class="ep-chart-foot">
                                <span>{{ number_format($row['count']) }} {{ (int) $row['count'] === 1 ? 'transaction' : 'transactions' }}</span>
                                <span>{{ number_format($categoryShare, 1) }}% of total</span>
                            </div>
                        </div>
                    @empty
                        <div class="ep-empty"><i class="fa fa-bar-chart"></i>No category spending to display for this period.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="ep-panel">
                <div class="ep-panel-head">
                    <div><h3>Spending across branches</h3><p>Compare recorded expenditure by branch</p></div>
                    <i class="fa fa-building-o" style="color:#8b99aa;font-size:17px"></i>
                </div>
                <div class="ep-panel-body">
                    @php $highestBranchSpend = collect($branchAnalytics)->max('total'); @endphp
                    @forelse($branchAnalytics as $branch)
                        @php $branchShare = $highestBranchSpend > 0 ? min(100, max(0, ($branch['total'] / $highestBranchSpend) * 100)) : 0; @endphp
                        <div class="ep-chart-row">
                            <div class="ep-chart-meta">
                                <a class="ep-chart-name ep-link" href="{{ route('expense.prototype.branch', ['officeId' => $branch['office_id'], 'start_date' => $start, 'end_date' => $end]) }}">{{ $branch['name'] }} <i class="fa fa-external-link"></i></a>
                                <span class="ep-chart-amount">K{{ number_format($branch['total'], 2) }}</span>
                            </div>
                            <div class="ep-track"><div class="ep-fill ep-fill-blue" style="width: {{ $branchShare }}%"></div></div>
                            <div class="ep-chart-foot">
                                <span>{{ number_format($branch['count']) }} {{ (int) $branch['count'] === 1 ? 'transaction' : 'transactions' }}</span>
                                <a class="ep-link" href="{{ route('expense.prototype.branch', ['officeId' => $branch['office_id'], 'start_date' => $start, 'end_date' => $end]) }}">View branch details <i class="fa fa-angle-right"></i></a>
                            </div>
                        </div>
                    @empty
                        <div class="ep-empty"><i class="fa fa-building-o"></i>No branch spending data is available for this period.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="ep-panel">
        <div class="ep-panel-head">
            <div>
                <h3>Top spending descriptions</h3>
                <p>See which goods, services and activities account for the most recorded spending</p>
            </div>
            <i class="fa fa-search" style="color:#8b99aa;font-size:17px"></i>
        </div>
        <div class="ep-panel-body">
            @forelse($descriptionTotals as $descriptionKey => $row)
                @php $descriptionShare = $total > 0 ? min(100, max(0, ($row['total'] / $total) * 100)) : 0; @endphp
                <div class="ep-chart-row">
                    <div class="ep-chart-meta">
                        <span class="ep-chart-name">{{ $row['label'] }}</span>
                        <span class="ep-chart-amount">K{{ number_format($row['total'], 2) }}</span>
                    </div>
                    <div class="ep-track"><div class="ep-fill" style="width: {{ $descriptionShare }}%"></div></div>
                    <div class="ep-chart-foot">
                        <span>{{ number_format($row['count']) }} {{ (int) $row['count'] === 1 ? 'transaction' : 'transactions' }}</span>
                        <span>{{ number_format($descriptionShare, 1) }}% of total</span>
                    </div>
                </div>
            @empty
                <div class="ep-empty"><i class="fa fa-search"></i>No transaction descriptions to analyse for this period.</div>
            @endforelse
        </div>
    </div>

    <div class="ep-panel">
        <div class="ep-panel-head">
            <div><h3>Recent transactions</h3><p>The latest records captured in the selected reporting period</p></div>
            <span style="color:#7b8794;font-size:11px"><i class="fa fa-clock-o"></i> Latest 10 records</span>
        </div>
        <div class="ep-table-wrap">
            <table class="table ep-table">
                <thead><tr><th>Date</th><th>Branch</th><th>Category</th><th>Description</th><th class="text-right">Amount</th><th></th></tr></thead>
                <tbody>
                    @forelse($expenses->take(10) as $expense)
                        <tr>
                            <td>{{ $expense->date ? \Carbon\Carbon::parse($expense->date)->format('d M Y') : '—' }}</td>
                            <td>{{ optional($expense->office)->name ?: '—' }}</td>
                            <td>{{ optional($expense->type)->name ?: 'Uncategorised' }}</td>
                            <td>
                                <div class="ep-tx-name">{{ $expense->name ?: 'Untitled transaction' }}</div>
                                <div class="ep-tx-sub">Transaction #{{ $expense->id }}</div>
                            </td>
                            <td class="text-right ep-amount">K{{ number_format($expense->amount, 2) }}</td>
                            <td class="text-right"><a class="ep-link" href="{{ route('expense.prototype.show', $expense->id) }}">View <i class="fa fa-angle-right"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="ep-empty"><i class="fa fa-inbox"></i>No transactions found for the selected dates.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="ep-panel-foot"><a href="{{ route('expense.prototype.index') }}">Go to transaction register <i class="fa fa-arrow-right"></i></a></div>
    </div>
</div>
@endsection

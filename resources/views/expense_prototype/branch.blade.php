@extends('layouts.master')

@section('title', $office->name . ' - Expense Analytics')

@section('content')
<style>
    .ep-branch{--ink:#172b4d;--muted:#6b778c;--line:#e8edf3;--green:#176b5b;color:var(--ink);padding-bottom:24px}
    .ep-branch *{box-sizing:border-box}
    .ep-head{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin:8px 0 20px}
    .ep-head h2{margin:0;font-size:24px;font-weight:700;color:var(--ink)}
    .ep-head p{margin:6px 0 0;color:var(--muted);font-size:12px}
    .ep-actions{display:flex;gap:8px;flex-wrap:wrap}
    .ep-actions .btn,.ep-filter .btn{border-radius:6px;font-weight:600}
    .ep-primary{background:var(--green);border-color:var(--green);color:#fff}
    .ep-primary:hover{background:#115849;color:#fff}
    .ep-filter,.ep-panel,.ep-kpi{background:#fff;border:1px solid var(--line);border-radius:9px;box-shadow:0 2px 8px rgba(23,43,77,.035)}
    .ep-filter{padding:14px 16px;margin-bottom:15px}
    .ep-filter label{display:block;color:var(--muted);font-size:11px;margin-bottom:5px}
    .ep-filter .form-control{height:35px;border-radius:6px;box-shadow:none;border-color:#dfe5ec}
    .ep-filter .form-group{margin-right:8px}
    .ep-kpis{margin-left:-7px;margin-right:-7px}
    .ep-kpis>[class*="col-"]{padding:0 7px}
    .ep-kpi{padding:16px;margin-bottom:14px;min-height:112px}
    .ep-kpi small{display:block;color:var(--muted);font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em}
    .ep-kpi strong{display:block;font-size:23px;margin-top:10px;color:var(--ink);overflow-wrap:anywhere}
    .ep-kpi span{display:block;color:var(--muted);font-size:10px;margin-top:4px}
    .ep-panel{margin-bottom:15px;overflow:hidden}
    .ep-panel-head{padding:15px 17px;border-bottom:1px solid #eff2f6}
    .ep-panel-head h3{font-size:14px;font-weight:700;margin:0}
    .ep-panel-head p{font-size:11px;color:var(--muted);margin:5px 0 0}
    .ep-panel-body{padding:16px 17px}
    .ep-row{margin-bottom:16px}.ep-row:last-child{margin-bottom:0}
    .ep-meta{display:flex;justify-content:space-between;gap:10px;margin-bottom:6px;font-size:12px}
    .ep-meta strong{white-space:nowrap}
    .ep-track{height:7px;border-radius:20px;background:#edf1f5;overflow:hidden}
    .ep-fill{height:100%;border-radius:20px;background:linear-gradient(90deg,#176b5b,#39a58a);min-width:2px}
    .ep-fill-blue{background:linear-gradient(90deg,#2864b4,#6d9bd4)}
    .ep-sub{display:flex;justify-content:space-between;color:var(--muted);font-size:10px;margin-top:5px}
    .ep-table-wrap{overflow-x:auto}.ep-table{width:100%;margin:0}
    .ep-table thead th{background:#f8fafc;color:#718096;font-size:10px;text-transform:uppercase;border-bottom:1px solid var(--line);padding:10px 12px;white-space:nowrap}
    .ep-table tbody td{font-size:12px;color:#344563;padding:11px 12px;border-top:0;border-bottom:1px solid #f0f2f5;vertical-align:middle}
    .ep-amount{font-weight:700;white-space:nowrap;color:var(--ink)}
    .ep-empty{text-align:center;padding:22px;color:var(--muted);font-size:12px}
    @media(max-width:767px){.ep-head{display:block}.ep-actions{margin-top:12px}.ep-head h2{font-size:21px}.ep-filter .form-group{display:inline-block;margin-bottom:9px}.ep-panel-body{padding:13px}}
</style>

<div class="ep-branch">
    <div class="ep-head">
        <div>
            <p style="color:#176b5b;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;margin:0 0 6px">Branch performance</p>
            <h2>{{ $office->name }} — Expense Analytics</h2>
            <p>Detailed spending overview for this branch during the selected reporting period.</p>
        </div>
        <div class="ep-actions">
            <a href="{{ route('expense.prototype.dashboard', ['start_date' => $start, 'end_date' => $end]) }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to dashboard</a>
            <a href="{{ route('expense.prototype.index', ['office_id' => $office->id, 'start_date' => $start, 'end_date' => $end]) }}" class="btn ep-primary"><i class="fa fa-list"></i> Branch transactions</a>
        </div>
    </div>

    <div class="ep-filter">
        <form method="GET" class="form-inline">
            <div class="form-group">
                <label for="branch-start">From</label>
                <input id="branch-start" type="date" name="start_date" class="form-control" value="{{ $start }}">
            </div>
            <div class="form-group">
                <label for="branch-end">To</label>
                <input id="branch-end" type="date" name="end_date" class="form-control" value="{{ $end }}">
            </div>
            <button class="btn ep-primary" type="submit"><i class="fa fa-filter"></i> Apply period</button>
        </form>
    </div>

    <div class="row ep-kpis">
        <div class="col-md-3 col-sm-6 col-xs-6"><div class="ep-kpi"><small>Total recorded spending</small><strong>K{{ number_format($total,2) }}</strong><span>For the selected period</span></div></div>
        <div class="col-md-3 col-sm-6 col-xs-6"><div class="ep-kpi"><small>Transactions</small><strong>{{ number_format($count) }}</strong><span>Records captured by this branch</span></div></div>
        <div class="col-md-3 col-sm-6 col-xs-6"><div class="ep-kpi"><small>Average transaction</small><strong>K{{ number_format($average,2) }}</strong><span>Average value per record</span></div></div>
        <div class="col-md-3 col-sm-6 col-xs-6"><div class="ep-kpi"><small>Not reconciled</small><strong>{{ number_format($unreconciled) }}</strong><span>Records not marked as matched</span></div></div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="ep-panel">
                <div class="ep-panel-head"><h3>Spending by category</h3><p>Which categories account for this branch's spending?</p></div>
                <div class="ep-panel-body">
                    @forelse($categoryTotals as $category => $row)
                        @php $share = $total > 0 ? ($row['total'] / $total) * 100 : 0; @endphp
                        <div class="ep-row">
                            <div class="ep-meta"><span>{{ $category }}</span><strong>K{{ number_format($row['total'],2) }}</strong></div>
                            <div class="ep-track"><div class="ep-fill" style="width:{{ min(100,max(0,$share)) }}%"></div></div>
                            <div class="ep-sub"><span>{{ $row['count'] }} transactions</span><span>{{ number_format($share,1) }}%</span></div>
                        </div>
                    @empty <div class="ep-empty">No category data for this period.</div> @endforelse
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="ep-panel">
                <div class="ep-panel-head"><h3>Top spending descriptions</h3><p>Most frequently recorded spending items, ranked by amount</p></div>
                <div class="ep-panel-body">
                    @forelse($descriptionTotals as $row)
                        @php $share = $total > 0 ? ($row['total'] / $total) * 100 : 0; @endphp
                        <div class="ep-row">
                            <div class="ep-meta"><span>{{ $row['label'] }}</span><strong>K{{ number_format($row['total'],2) }}</strong></div>
                            <div class="ep-track"><div class="ep-fill ep-fill-blue" style="width:{{ min(100,max(0,$share)) }}%"></div></div>
                            <div class="ep-sub"><span>{{ $row['count'] }} transactions</span><span>{{ number_format($share,1) }}% of branch total</span></div>
                        </div>
                    @empty <div class="ep-empty">No descriptions available for this period.</div> @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="ep-panel">
                <div class="ep-panel-head"><h3>Spending over time</h3><p>Monthly totals within the selected date range</p></div>
                <div class="ep-panel-body">
                    @php $highestMonth = collect($monthlyTotals)->max('total'); @endphp
                    @forelse($monthlyTotals as $month)
                        @php $share = $highestMonth > 0 ? ($month['total'] / $highestMonth) * 100 : 0; @endphp
                        <div class="ep-row">
                            <div class="ep-meta"><span>{{ $month['label'] }}</span><strong>K{{ number_format($month['total'],2) }}</strong></div>
                            <div class="ep-track"><div class="ep-fill" style="width:{{ min(100,max(0,$share)) }}%"></div></div>
                            <div class="ep-sub"><span>{{ $month['count'] }} transactions</span><span>{{ number_format($share,1) }}% of highest month</span></div>
                        </div>
                    @empty <div class="ep-empty">No monthly data for this period.</div> @endforelse
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="ep-panel">
                <div class="ep-panel-head"><h3>Reconciliation overview</h3><p>Current reconciliation status of the branch records</p></div>
                <div class="ep-panel-body">
                    @forelse($reconciliationTotals as $status => $statusCount)
                        <div class="ep-row">
                            <div class="ep-meta"><span>{{ ucfirst(str_replace('_',' ',$status)) }}</span><strong>{{ number_format($statusCount) }}</strong></div>
                            <div class="ep-track"><div class="ep-fill ep-fill-blue" style="width:{{ $count > 0 ? ($statusCount / $count) * 100 : 0 }}%"></div></div>
                            <div class="ep-sub"><span>of {{ number_format($count) }} transactions</span><span>{{ $count > 0 ? number_format(($statusCount / $count) * 100,1) : '0.0' }}%</span></div>
                        </div>
                    @empty <div class="ep-empty">No reconciliation data for this period.</div> @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="ep-panel">
        <div class="ep-panel-head"><h3>Branch transactions</h3><p>Latest records for {{ $office->name }} in the selected period</p></div>
        <div class="ep-table-wrap">
            <table class="table ep-table">
                <thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Reference</th><th class="text-right">Amount</th><th></th></tr></thead>
                <tbody>
                    @forelse($expenses->take(25) as $expense)
                        <tr>
                            <td>{{ $expense->date ? \Carbon\Carbon::parse($expense->date)->format('d M Y') : '—' }}</td>
                            <td>{{ optional($expense->type)->name ?: 'Uncategorised' }}</td>
                            <td>{{ $expense->name ?: 'Untitled transaction' }}</td>
                            <td>{{ $expense->reference_number ?: '—' }}</td>
                            <td class="text-right ep-amount">K{{ number_format($expense->amount,2) }}</td>
                            <td class="text-right"><a href="{{ route('expense.prototype.show',$expense->id) }}">View</a></td>
                        </tr>
                    @empty <tr><td colspan="6" class="ep-empty">No branch transactions found for this period.</td></tr> @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

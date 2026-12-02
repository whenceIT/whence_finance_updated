@extends('layouts.master')
@section('title', 'Expenses Prototype Dashboard')

@section('content')
<style>
.ep-wrap{padding:8px 0}.ep-hero{background:linear-gradient(120deg,#142d4e,#176b63);color:#fff;border-radius:14px;padding:24px;margin-bottom:20px}
.ep-hero h2{margin:0 0 6px;font-weight:700}.ep-muted{color:#7b8794}.ep-card{background:#fff;border:1px solid #e8edf2;border-radius:12px;padding:18px;box-shadow:0 3px 12px rgba(20,40,60,.04);height:100%}
.ep-number{font-size:27px;font-weight:700;color:#1d3557}.ep-label{font-size:12px;text-transform:uppercase;letter-spacing:.06em;color:#788696}
.ep-actions{display:flex;gap:8px;flex-wrap:wrap}.ep-table th{background:#f5f8fb}.ep-pill{display:inline-block;border-radius:20px;padding:4px 9px;font-size:11px;background:#fff3cd;color:#856404}
</style>
<div class="ep-wrap">
    <div class="ep-hero">
        <div class="row">
            <div class="col-md-8">
                <h2>Expense & Cost Control</h2>
                <p style="margin:6px 0 0;opacity:.88">A prototype for recording, tracking and investigating branch expenditure. Routine expenses do not require central approval.</p>
            </div>
            <div class="col-md-4 text-right ep-actions" style="justify-content:flex-end">
                <a href="{{ route('expense.prototype.create') }}" class="btn btn-warning"><i class="fa fa-plus"></i> Record transaction</a>
                <a href="{{ route('expense.prototype.index') }}" class="btn btn-default">View transactions</a>
            </div>
        </div>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <form method="GET" class="form-inline" style="margin-bottom:18px">
        <label>From </label> <input type="date" name="start_date" value="{{ $start }}" class="form-control">
        <label style="margin-left:8px">To </label> <input type="date" name="end_date" value="{{ $end }}" class="form-control">
        <button class="btn btn-primary">Apply</button>
    </form>

    <div class="row">
        <div class="col-md-3 col-sm-6"><div class="ep-card"><div class="ep-label">Total recorded expenditure</div><div class="ep-number">K{{ number_format($total,2) }}</div></div></div>
        <div class="col-md-3 col-sm-6"><div class="ep-card"><div class="ep-label">Transactions</div><div class="ep-number">{{ number_format($count) }}</div></div></div>
        <div class="col-md-3 col-sm-6"><div class="ep-card"><div class="ep-label">Average transaction</div><div class="ep-number">K{{ number_format($average,2) }}</div></div></div>
        <div class="col-md-3 col-sm-6"><div class="ep-card"><div class="ep-label">Not yet reconciled</div><div class="ep-number">{{ number_format($unreconciled) }}</div><span class="ep-pill">Requires matching</span></div></div>
    </div>

    <div class="row" style="margin-top:15px">
        <div class="col-md-6">
            <div class="ep-card">
                <h4>Spending by category</h4>
                @forelse($categoryTotals as $category => $row)
                    <div style="margin:13px 0">
                        <div class="clearfix"><strong>{{ $category }}</strong><span class="pull-right">K{{ number_format($row['total'],2) }}</span></div>
                        <div class="progress" style="height:7px;margin:6px 0"><div class="progress-bar" style="width:{{ $total > 0 ? min(100,($row['total']/$total)*100) : 0 }}%"></div></div>
                        <small class="ep-muted">{{ $row['count'] }} transactions</small>
                    </div>
                @empty <p class="ep-muted">No transactions for this period.</p> @endforelse
            </div>
        </div>
        <div class="col-md-6">
            <div class="ep-card">
                <h4>Spending by branch</h4>
                @forelse($branchTotals as $branch => $amount)
                    <div class="clearfix" style="padding:10px 0;border-bottom:1px solid #eef1f4"><strong>{{ $branch }}</strong><span class="pull-right">K{{ number_format($amount,2) }}</span></div>
                @empty <p class="ep-muted">No branch data available.</p> @endforelse
            </div>
        </div>
    </div>

    <div class="ep-card" style="margin-top:15px">
        <div class="clearfix"><h4 class="pull-left">Recent transactions</h4><a class="btn btn-default btn-sm pull-right" href="{{ route('expense.prototype.index') }}">View all</a></div>
        <div class="table-responsive">
            <table class="table table-hover ep-table">
                <thead><tr><th>Date</th><th>Branch</th><th>Category</th><th>Description</th><th>Amount</th><th></th></tr></thead>
                <tbody>
                @forelse($expenses->take(10) as $expense)
                    <tr>
                        <td>{{ $expense->date }}</td><td>{{ optional($expense->office)->name }}</td>
                        <td>{{ optional($expense->type)->name ?: 'Uncategorised' }}</td><td>{{ $expense->name }}</td>
                        <td>K{{ number_format($expense->amount,2) }}</td>
                        <td><a href="{{ route('expense.prototype.show',$expense->id) }}">Details</a></td>
                    </tr>
                @empty <tr><td colspan="6" class="text-center ep-muted">No transactions found.</td></tr> @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

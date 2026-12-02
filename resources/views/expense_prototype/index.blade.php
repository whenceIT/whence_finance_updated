@extends('layouts.master')
@section('title','Prototype Transactions')
@section('content')
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">Expense transactions</h3>
        <div class="box-tools pull-right"><a href="{{ route('expense.prototype.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Record transaction</a></div>
    </div>
    <div class="box-body">
        <form method="GET" class="row" style="margin-bottom:15px">
            <div class="col-md-2"><input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" placeholder="From"></div>
            <div class="col-md-2"><input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" placeholder="To"></div>
            @if(Sentinel::getUser()->roles()->first()->id == 1)
            <div class="col-md-2"><select name="office_id" class="form-control"><option value="0">All branches</option>@foreach($offices as $office)<option value="{{ $office->id }}" {{ request('office_id')==$office->id?'selected':'' }}>{{ $office->name }}</option>@endforeach</select></div>
            @endif
            <div class="col-md-2"><select name="expense_type_id" class="form-control"><option value="">All categories</option>@foreach($types as $type)<option value="{{ $type->id }}" {{ request('expense_type_id')==$type->id?'selected':'' }}>{{ $type->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Search description, notes or reference"></div>
            <div class="col-md-1"><button class="btn btn-success btn-block">Filter</button></div>
        </form>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead><tr><th>Date</th><th>Branch</th><th>Category</th><th>Description</th><th>Amount</th><th>Reference</th><th>Recorded by</th><th></th></tr></thead>
                <tbody>
                @forelse($expenses as $expense)
                    <tr>
                        <td>{{ $expense->date }}</td><td>{{ optional($expense->office)->name }}</td>
                        <td>{{ optional($expense->type)->name ?: 'Uncategorised' }}</td>
                        <td>{{ $expense->name }}</td><td>K{{ number_format($expense->amount,2) }}</td>
                        <td>{{ $expense->reference_number }}</td><td>{{ optional($expense->created_by)->first_name }} {{ optional($expense->created_by)->last_name }}</td>
                        <td><a href="{{ route('expense.prototype.show',$expense->id) }}" class="btn btn-xs btn-info">View</a></td>
                    </tr>
                @empty <tr><td colspan="8" class="text-center">No transactions found.</td></tr> @endforelse
                </tbody>
            </table>
        </div>
        {{ $expenses->links() }}
    </div>
</div>
@endsection

@extends('layouts.master')
@section('title','Transaction Details')
@section('content')
<div class="row"><div class="col-md-10 col-md-offset-1">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Transaction #{{ $expense->id }}</h3>
            <div class="box-tools pull-right"><a href="{{ route('expense.prototype.index') }}" class="btn btn-default btn-sm">Back</a></div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-6"><p><strong>Description</strong><br>{{ $expense->name }}</p><p><strong>Transaction type</strong><br>{{ ucfirst(str_replace('_',' ',$meta['transaction_type'])) }}</p><p><strong>Category</strong><br>{{ optional($expense->type)->name }}</p><p><strong>Purpose</strong><br>{{ $meta['purpose'] }}</p><p><strong>Beneficiary</strong><br>{{ $meta['beneficiary'] }}</p><p><strong>Supplier</strong><br>{{ $meta['supplier'] ?: '—' }}</p></div>
                <div class="col-md-6"><p><strong>Amount</strong><br><span style="font-size:25px;font-weight:bold">K{{ number_format($expense->amount,2) }}</span></p><p><strong>Date</strong><br>{{ $expense->date }}</p><p><strong>Branch</strong><br>{{ optional($expense->office)->name }}</p><p><strong>Funding source</strong><br>{{ ucfirst(str_replace('_',' ',$meta['funding_source'])) }}</p><p><strong>Reference</strong><br>{{ $expense->reference_number ?: '—' }}</p><p><strong>Recorded by</strong><br>{{ optional($expense->created_by)->first_name }} {{ optional($expense->created_by)->last_name }}</p></div>
            </div>
            @if($meta['notes'])<hr><strong>Additional notes</strong><p>{{ $meta['notes'] }}</p>@endif
            @if($expense->proof_of_payment)<hr><strong>Supporting document</strong><p><a target="_blank" href="{{ asset('storage/'.$expense->proof_of_payment) }}">View / download document</a></p>@endif
        </div>
    </div>
    <div class="box box-default">
        <div class="box-header"><h3 class="box-title">Reconciliation</h3></div>
        <div class="box-body">
            <p>Current status: <strong>{{ ucfirst($meta['reconciliation_status']) }}</strong></p>
            <form method="POST" action="{{ route('expense.prototype.reconciliation',$expense->id) }}" class="form-inline">
                {{ csrf_field() }}
                <div class="form-group"><label>Status</label><select name="reconciliation_status" class="form-control"><option value="unreconciled" {{ $meta['reconciliation_status']=='unreconciled'?'selected':'' }}>Unreconciled</option><option value="matched" {{ $meta['reconciliation_status']=='matched'?'selected':'' }}>Matched</option><option value="exception" {{ $meta['reconciliation_status']=='exception'?'selected':'' }}>Exception</option></select></div>
                <div class="form-group"><label>Note</label><input name="reconciliation_note" class="form-control" style="min-width:280px" placeholder="Explain the match or exception"></div>
                <button class="btn btn-primary">Update status</button>
            </form>
            <small class="text-muted">Prototype only: reconciliation status is manually recorded; automatic bank/wallet matching is not connected yet.</small>
        </div>
    </div>
</div></div>
@endsection

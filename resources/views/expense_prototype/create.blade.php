@extends('layouts.master')
@section('title','Record Expense')
@section('content')
<style>.ep-form-card{background:#fff;border:1px solid #e7edf2;border-radius:12px;padding:22px}.ep-help{font-size:12px;color:#7b8794}</style>
<div class="row"><div class="col-md-10 col-md-offset-1">
    <div class="clearfix" style="margin-bottom:15px"><h3 class="pull-left" style="margin-top:5px">Record a transaction</h3><a href="{{ route('expense.prototype.index') }}" class="btn btn-default pull-right">Back to transactions</a></div>
    @if($errors->any())<div class="alert alert-danger"><strong>Please correct the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    <div class="ep-form-card">
        <p class="text-muted">Record what happened, who received the money and how it was funded. This prototype does not require central approval.</p>
        <form method="POST" action="{{ route('expense.prototype.store') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-6 form-group"><label>Branch</label><select name="office_id" class="form-control" required>@foreach($offices as $office)<option value="{{ $office->id }}" {{ old('office_id',Sentinel::getUser()->office_id)==$office->id?'selected':'' }}>{{ $office->name }}</option>@endforeach</select></div>
                <div class="col-md-6 form-group"><label>Transaction type</label><select name="transaction_type" class="form-control" required><option value="expense">Genuine expense</option><option value="transfer">Transfer</option><option value="advance">Staff advance</option><option value="refund">Refund</option><option value="reimbursement">Reimbursement</option><option value="liability">Liability settlement</option><option value="capital_expenditure">Capital expenditure</option></select><small class="ep-help">For this prototype, all records are stored in the existing expenses table.</small></div>
                <div class="col-md-6 form-group"><label>Expense category</label><select name="expense_type_id" class="form-control" required><option value="">Select category</option>@foreach($types as $type)<option value="{{ $type->id }}" {{ old('expense_type_id')==$type->id?'selected':'' }}>{{ $type->name }}</option>@endforeach</select></div>
                <div class="col-md-6 form-group"><label>Description / item purchased</label><input name="name" class="form-control" maxlength="191" value="{{ old('name') }}" required placeholder="e.g. Office electricity bill"></div>
                <div class="col-md-6 form-group"><label>Amount (ZMW)</label><input type="number" name="amount" min="0.01" step="0.01" class="form-control" value="{{ old('amount') }}" required></div>
                <div class="col-md-6 form-group"><label>Transaction date</label><input type="date" name="date" class="form-control" value="{{ old('date',date('Y-m-d')) }}" required></div>
                <div class="col-md-6 form-group"><label>Beneficiary / Payee</label><input name="beneficiary" class="form-control" value="{{ old('beneficiary') }}" required placeholder="Who received the money?"></div>
                <div class="col-md-6 form-group"><label>Supplier / Service provider (if applicable)</label><input name="supplier" class="form-control" value="{{ old('supplier') }}" placeholder="Supplier or business name"></div>
                <div class="col-md-6 form-group"><label>Funding source</label><select name="funding_source" class="form-control" required><option value="">Select source</option><option value="withinhere_wallet">Withinhere wallet</option><option value="bank">Bank account</option><option value="petty_cash">Petty cash</option><option value="other">Other</option></select></div>
                <div class="col-md-6 form-group"><label>Payment / transaction reference</label><input name="reference" class="form-control" value="{{ old('reference') }}" placeholder="Bank or wallet reference"></div>
                <div class="col-md-12 form-group"><label>Purpose / business reason</label><textarea name="purpose" class="form-control" rows="3" required>{{ old('purpose') }}</textarea></div>
                <div class="col-md-12 form-group"><label>Additional notes</label><textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea></div>
                <div class="col-md-6 form-group"><label>Supporting document</label><input type="file" name="supporting_document" class="form-control"><small class="ep-help">PDF, JPG, PNG, DOC or DOCX; maximum 10MB.</small></div>
                <div class="col-md-6 form-group"><label>GL account (optional)</label><select name="gl_account_id" class="form-control"><option value="">Use category default</option>@foreach($glAccounts as $account)<option value="{{ $account->id }}">{{ $account->gl_code }} - {{ $account->name }}</option>@endforeach</select></div>
            </div>
            <hr>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Record transaction</button>
            <a href="{{ route('expense.prototype.index') }}" class="btn btn-default">Cancel</a>
        </form>
    </div>
</div></div>
@endsection

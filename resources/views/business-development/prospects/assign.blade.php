
@extends('layouts.master')

@section('content')
<section class="content-header">
    <h1>
        Assign Prospect
        <small>Select a loan consultant</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('business-development.prospects.index') }}">Prospective Clients</a></li>
        <li class="active">Assign Prospect</li>
    </ol>
</section>

<section class="content">

    <div class="row">

        <div class="col-md-5">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">Prospect Information</h3>
                </div>

                <div class="box-body">
                    <h3 style="margin-top: 0;">
                        {{ $prospect->full_name }}
                    </h3>

                    <table class="table table-striped">
                        <tr>
                            <th style="width: 40%;">Phone</th>
                            <td>{{ $prospect->phone }}</td>
                        </tr>

                        <tr>
                            <th>Alternative Phone</th>
                            <td>{{ $prospect->alternative_phone ?: 'N/A' }}</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>{{ $prospect->email ?: 'N/A' }}</td>
                        </tr>

                        <tr>
                            <th>Branch</th>
                            <td>{{ optional($prospect->office)->name ?? 'Not specified' }}</td>
                        </tr>

                        <tr>
                            <th>District</th>
                            <td>{{ optional($prospect->district)->name ?? 'Not specified' }}</td>
                        </tr>

                        <tr>
                            <th>Province</th>
                            <td>{{ optional($prospect->province)->name ?? 'Not specified' }}</td>
                        </tr>

                        <tr>
                            <th>Interested Product</th>
                            <td>{{ $prospect->interested_product ?: 'Not specified' }}</td>
                        </tr>

                        <tr>
                            <th>Current Status</th>
                            <td>
                                <span class="label label-info">
                                    {{ ucfirst(str_replace('_', ' ', $prospect->status)) }}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Currently Assigned To</th>
                            <td>
                                @if($prospect->assignedUser)
                                    {{ $prospect->assignedUser->full_name
                                        ?? $prospect->assignedUser->name }}
                                @else
                                    <span class="text-muted">Not assigned</span>
                                @endif
                            </td>
                        </tr>
                    </table>

                    @if($prospect->notes)
                        <div class="well well-sm">
                            <strong>Notes</strong>
                            <p style="margin: 5px 0 0;">
                                {{ $prospect->notes }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Consultant Assignment</h3>
                </div>

                <form method="POST"
                      action="{{ route('business-development.prospects.assign.store', $prospect->id) }}">
                    @csrf

                    <div class="box-body">

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul style="margin-bottom: 0; padding-left: 20px;">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <p>
                            Select a loan consultant to take responsibility
                            for this prospective client.
                        </p>

                        <div class="form-group">
                            <label for="assigned_to">Loan Consultant <span class="text-danger">*</span></label>

                            <select name="assigned_to"
                                    id="assigned_to"
                                    class="form-control"
                                    required>
                                <option value="">-- Select Loan Consultant --</option>

                                @foreach($consultants as $consultant)
                                    <option value="{{ $consultant->id }}"
                                        {{ old('assigned_to', $prospect->assigned_to) == $consultant->id ? 'selected' : '' }}>
                                        {{ $consultant->full_name
                                            ?? $consultant->name }}
                                        @if($consultant->office)
                                            - {{ $consultant->office->name }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @if($consultants->isEmpty())
                            <div class="alert alert-warning">
                                <i class="fa fa-exclamation-triangle"></i>
                                No eligible loan consultants were found for this prospect's branch.
                                Please check that the branch has active loan consultants assigned to role ID 3.
                            </div>
                        @endif

                    </div>

                    <div class="box-footer">
                        <button type="submit"
                                class="btn btn-success"
                                {{ $consultants->isEmpty() ? 'disabled' : '' }}>
                            <i class="fa fa-save"></i> Save Assignment
                        </button>

                        <a href="{{ route('business-development.prospects.index') }}"
                           class="btn btn-default">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>

</section>
@endsection

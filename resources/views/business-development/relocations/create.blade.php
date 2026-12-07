@extends('layouts.master')

@section('content')
<section class="content-header">
    <h1>
        Record Client Relocation
        <small>Capture a client's change of location</small>
    </h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">Relocation Details</h3>
                    <div class="box-tools">
                        <a href="{{ route('business-development.relocations.index') }}" class="btn btn-default btn-sm">
                            <i class="fa fa-arrow-left"></i> Back to Relocations
                        </a>
                    </div>
                </div>

                <form method="POST" action="{{ route('business-development.relocations.store') }}">
                    @csrf
                    <div class="box-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <strong>Please correct the following errors:</strong>
                                <ul style="margin-bottom: 0;">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <h4 style="color: #00a04a;">1. Select Client</h4>
                        <hr style="margin-top: 10px;">

                        <div class="form-group">
                            <label>Existing Client <span class="text-danger">*</span></label>
                            <select name="client_id" class="form-control" required>
                                <option value="">-- Select Client --</option>
                                @foreach($clients as $client)
                                    @php
                                        $clientName = $client->full_name ?: trim(
                                            ($client->first_name ?? '') . ' ' .
                                            ($client->middle_name ?? '') . ' ' .
                                            ($client->last_name ?? '')
                                        );
                                        $clientPhone = $client->mobile ?: $client->phone;
                                    @endphp
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $clientName ?: 'Client #' . $client->id }}
                                        | NRC: {{ $client->nrc_number ?: 'N/A' }}
                                        | Phone: {{ $clientPhone ?: 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Only clients within your permitted access scope are displayed.</small>
                        </div>

                        <h4 style="color: #00a04a; margin-top: 30px;">2. New Location</h4>
                        <hr style="margin-top: 10px;">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>New Province <span class="text-danger">*</span></label>
                                    <select name="new_province_id" class="form-control" required>
                                        <option value="">-- Select Province --</option>
                                        @foreach($provinces as $province)
                                            <option value="{{ $province->id }}" {{ old('new_province_id') == $province->id ? 'selected' : '' }}>
                                                {{ $province->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>New District <span class="text-danger">*</span></label>
                                    <select name="new_district_id" class="form-control" required>
                                        <option value="">-- Select District --</option>
                                        @foreach($districts as $district)
                                            <option value="{{ $district->id }}" {{ old('new_district_id') == $district->id ? 'selected' : '' }}>
                                                {{ $district->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>New Town / Area <span class="text-danger">*</span></label>
                                    <input type="text" name="new_town" class="form-control"
                                           value="{{ old('new_town') }}" placeholder="Enter town or area" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nearest Whence Branch</label>
                                    <select name="new_office_id" class="form-control">
                                        <option value="">-- No branch / Not applicable --</option>
                                        @foreach($offices as $office)
                                            <option value="{{ $office->id }}" {{ old('new_office_id') == $office->id ? 'selected' : '' }}>
                                                {{ $office->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Leave blank if Whence does not currently operate in the destination area.</small>
                                </div>
                            </div>
                        </div>

                        <h4 style="color: #00a04a; margin-top: 30px;">3. Relocation Information</h4>
                        <hr style="margin-top: 10px;">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Relocation Date <span class="text-danger">*</span></label>
                                    <input type="date" name="relocation_date" class="form-control"
                                           value="{{ old('relocation_date') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Reason for Relocation</label>
                                    <select name="reason" class="form-control">
                                        <option value="">-- Select Reason --</option>
                                        @foreach(['Job transfer', 'New employment', 'Family reasons', 'Business relocation', 'Personal reasons', 'Other'] as $reason)
                                            <option value="{{ $reason }}" {{ old('reason') == $reason ? 'selected' : '' }}>
                                                {{ $reason }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Additional Notes</label>
                            <textarea name="notes" class="form-control" rows="4"
                                      placeholder="Additional information about this relocation...">{{ old('notes') }}</textarea>
                        </div>

                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i>
                            Recording a relocation creates a historical record. It does not automatically transfer
                            the client's loan or servicing account to another branch.
                        </div>
                    </div>

                    <div class="box-footer">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Save Relocation
                        </button>
                        <a href="{{ route('business-development.relocations.index') }}" class="btn btn-default">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection


@extends('layouts.master')

@section('title', 'Register Company')

@section('content')
<section class="content-header">
    <h1>
        Register Company
        <small>Add a company to the business intelligence database</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ url('/business-development') }}">Business Development</a></li>
        <li>
            <a href="{{ route('business-development.companies.index') }}">
                Company Intelligence
            </a>
        </li>
        <li class="active">Register Company</li>
    </ol>
</section>

<section class="content">

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('business-development.companies.store') }}">
        @csrf

        <div class="box box-success">
            <div class="box-header with-border">
                <h3 class="box-title">
                    <i class="fa fa-building"></i> Company Information
                </h3>
            </div>

            <div class="box-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Company Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="company_name"
                                   class="form-control"
                                   value="{{ old('company_name') }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Industry</label>
                            <input type="text"
                                   name="industry"
                                   class="form-control"
                                   value="{{ old('industry') }}"
                                   placeholder="e.g. Mining, Agriculture">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Company Type</label>
                            <select name="company_type" class="form-control">
                                <option value="">Select type</option>
                                @foreach(['Private','Public','Government','NGO','Other'] as $type)
                                    <option value="{{ $type }}"
                                        {{ old('company_type') == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Website</label>
                            <input type="text"
                                   name="website"
                                   class="form-control"
                                   value="{{ old('website') }}"
                                   placeholder="https://example.com">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Company Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Company Phone</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   value="{{ old('phone') }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Estimated Number of Employees</label>
                            <input type="number"
                                   name="employee_count"
                                   class="form-control"
                                   min="0"
                                   value="{{ old('employee_count') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Is this an existing Whence client employer?</label>
                            <select name="is_existing_employer" class="form-control" required>
                                <option value="">Select</option>
                                <option value="1" {{ old('is_existing_employer') === '1' ? 'selected' : '' }}>
                                    Yes
                                </option>
                                <option value="0" {{ old('is_existing_employer') === '0' ? 'selected' : '' }}>
                                    No
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                    Active
                                </option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Additional Notes</label>
                    <textarea name="notes"
                              class="form-control"
                              rows="3">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">
                    <i class="fa fa-map-marker"></i> First Company Location
                </h3>
            </div>

            <div class="box-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Location / Branch Name</label>
                            <input type="text"
                                   name="location_name"
                                   class="form-control"
                                   value="{{ old('location_name') }}"
                                   placeholder="e.g. Lusaka Head Office">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Location Type</label>
                            <select name="location_type" class="form-control">
                                <option value="head_office" {{ old('location_type') == 'head_office' ? 'selected' : '' }}>
                                    Head Office
                                </option>
                                <option value="branch" {{ old('location_type', 'branch') == 'branch' ? 'selected' : '' }}>
                                    Branch
                                </option>
                                <option value="factory" {{ old('location_type') == 'factory' ? 'selected' : '' }}>
                                    Factory
                                </option>
                                <option value="other" {{ old('location_type') == 'other' ? 'selected' : '' }}>
                                    Other
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Town / City</label>
                            <input type="text"
                                   name="town"
                                   class="form-control"
                                   value="{{ old('town') }}">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Physical Address</label>
                    <textarea name="address"
                              class="form-control"
                              rows="2">{{ old('address') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Province <span class="text-danger">*</span></label>
                            <select name="province_id" class="form-control">
                                <option value="">Select Province</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}"
                                        {{ old('province_id') == $province->id ? 'selected' : '' }}>
                                        {{ $province->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>District <span class="text-danger">*</span></label>
                            <select name="district_id" class="form-control">
                                <option value="">Select District</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}"
                                        {{ old('district_id') == $district->id ? 'selected' : '' }}>
                                        {{ $district->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Whence Office / Branch</label>
                            <select name="office_id" class="form-control">
                                <option value="">Select Office (Optional)</option>
                                @foreach($offices as $office)
                                    <option value="{{ $office->id }}"
                                        {{ old('office_id') == $office->id ? 'selected' : '' }}>
                                        {{ $office->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <hr>

                <h4>Company Contact Person <small>(Optional)</small></h4>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text"
                                   name="contact_person"
                                   class="form-control"
                                   value="{{ old('contact_person') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text"
                                   name="contact_phone"
                                   class="form-control"
                                   value="{{ old('contact_phone') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email"
                                   name="contact_email"
                                   class="form-control"
                                   value="{{ old('contact_email') }}">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Estimated Employees at this Location</label>
                    <input type="number"
                           name="location_employee_count"
                           class="form-control"
                           min="0"
                           value="{{ old('location_employee_count') }}">
                </div>

                <div class="form-group">
                    <label>Location Notes</label>
                    <textarea name="location_notes"
                              class="form-control"
                              rows="2">{{ old('location_notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="box-footer">
            <a href="{{ route('business-development.companies.index') }}"
               class="btn btn-default">
                Cancel
            </a>

            <button type="submit" class="btn btn-success pull-right">
                <i class="fa fa-save"></i> Save Company
            </button>
        </div>

    </form>
</section>
@endsection


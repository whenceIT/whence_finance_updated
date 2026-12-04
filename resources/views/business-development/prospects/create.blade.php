
@extends('layouts.master')

@section('title', 'Register Prospect')

@section('content')

<section class="content-header">
    <h1>
        Register Prospect
        <small>Capture a new potential customer</small>
    </h1>
</section>

<section class="content">

    <div class="box box-success">

        <div class="box-header with-border">
            <h3 class="box-title">Prospect Information</h3>
        </div>

        <form method="POST"
              action="{{ route('business-development.prospects.store') }}">

            @csrf

            <div class="box-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please correct the following:</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <h4 class="text-success">
                    <i class="fa fa-user"></i> Personal Information
                </h4>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>First Name *</label>
                            <input type="text"
                                   name="first_name"
                                   class="form-control"
                                   value="{{ old('first_name') }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Last Name *</label>
                            <input type="text"
                                   name="last_name"
                                   class="form-control"
                                   value="{{ old('last_name') }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Primary Phone *</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   value="{{ old('phone') }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Alternative Phone</label>
                            <input type="text"
                                   name="alternative_phone"
                                   class="form-control"
                                   value="{{ old('alternative_phone') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email') }}">
                        </div>
                    </div>

                </div>

                <hr>

                <h4 class="text-success">
                    <i class="fa fa-map-marker"></i> Location Information
                </h4>

                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Province</label>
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
                            <label>District</label>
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
                            <label>Associated Branch</label>
                            <select name="office_id" class="form-control">
                                <option value="">Select Branch</option>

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

                <h4 class="text-success">
                    <i class="fa fa-briefcase"></i> Business Development Information
                </h4>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Interested Loan Product</label>
                            <input type="text"
                                   name="interested_product"
                                   class="form-control"
                                   value="{{ old('interested_product') }}"
                                   placeholder="e.g. Personal Loan">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Prospect Source</label>
                            <select name="source" class="form-control">
                                <option value="">Select Source</option>
                                <option value="walk_in" {{ old('source') == 'walk_in' ? 'selected' : '' }}>Walk-in</option>
                                <option value="outreach" {{ old('source') == 'outreach' ? 'selected' : '' }}>Consultant Outreach</option>
                                <option value="referral" {{ old('source') == 'referral' ? 'selected' : '' }}>Referral</option>
                                <option value="event" {{ old('source') == 'event' ? 'selected' : '' }}>Event</option>
                                <option value="social_media" {{ old('source') == 'social_media' ? 'selected' : '' }}>Social Media</option>
                                <option value="other" {{ old('source') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Additional Notes</label>
                            <textarea name="notes"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Enter any additional information...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                </div>

                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i>

                    @if($context['level'] === 'consultant')
                        This prospect will automatically be assigned to you.
                    @else
                        This prospect will initially remain unassigned.
                        It can be allocated to a consultant later.
                    @endif
                </div>

            </div>

            <div class="box-footer">
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save"></i> Save Prospect
                </button>

                <a href="{{ route('business-development.prospects.index') }}"
                   class="btn btn-default">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</section>

@endsection

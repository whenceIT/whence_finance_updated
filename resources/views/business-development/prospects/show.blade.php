
@extends('layouts.master')

@section('title', 'Prospect Details')

@section('content')

<section class="content-header">
    <h1>
        {{ $prospect->full_name }}
        <small>Prospective Client Details</small>
    </h1>
</section>

<section class="content">

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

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

    <div class="row">

        {{-- Prospect information --}}
        <div class="col-md-4">

            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-user"></i> Prospect Information
                    </h3>
                </div>

                <div class="box-body">

                    <h3 style="margin-top:0;">
                        {{ $prospect->full_name }}
                    </h3>

                    @php
                        $statusLabels = [
                            'new' => ['New', 'label-primary'],
                            'contacted' => ['Contacted', 'label-info'],
                            'interested' => ['Interested', 'label-success'],
                            'follow-up' => ['Follow-up', 'label-warning'],
                            'not_interested' => ['Not Interested', 'label-danger'],
                            'converted' => ['Converted', 'label-success'],
                        ];

                        $status = $statusLabels[$prospect->status]
                            ?? [$prospect->status, 'label-default'];
                    @endphp

                    <p>
                        <span class="label {{ $status[1] }}">
                            {{ $status[0] }}
                        </span>
                    </p>

                    <hr>

                    <p>
                        <strong><i class="fa fa-phone"></i> Phone:</strong><br>
                        {{ $prospect->phone }}
                    </p>

                    @if($prospect->alternative_phone)
                        <p>
                            <strong>Alternative Phone:</strong><br>
                            {{ $prospect->alternative_phone }}
                        </p>
                    @endif

                    @if($prospect->email)
                        <p>
                            <strong><i class="fa fa-envelope"></i> Email:</strong><br>
                            {{ $prospect->email }}
                        </p>
                    @endif

                    <hr>

                    <p>
                        <strong><i class="fa fa-map-marker"></i> Province:</strong><br>
                        {{ optional($prospect->province)->name ?? 'Not specified' }}
                    </p>

                    <p>
                        <strong>District:</strong><br>
                        {{ optional($prospect->district)->name ?? 'Not specified' }}
                    </p>

                    <p>
                        <strong>Branch:</strong><br>
                        {{ optional($prospect->office)->name ?? 'Not specified' }}
                    </p>

                    <hr>

                    <p>
                        <strong>Interested Product:</strong><br>
                        {{ $prospect->interested_product ?: 'Not specified' }}
                    </p>

                    <p>
                        <strong>Source:</strong><br>
                        {{ $prospect->source
                            ? ucwords(str_replace('_', ' ', $prospect->source))
                            : 'Not specified' }}
                    </p>

                    <p>
                        <strong>Assigned Consultant:</strong><br>

                        @if($prospect->assignedUser)
                            {{ $prospect->assignedUser->first_name }}
                            {{ $prospect->assignedUser->last_name }}
                        @else
                            <span class="text-muted">Unassigned</span>
                        @endif
                    </p>

                    <p>
                        <strong>Registered By:</strong><br>
                        @if($prospect->creator)
                            {{ $prospect->creator->first_name }}
                            {{ $prospect->creator->last_name }}
                        @else
                            Not available
                        @endif
                    </p>

                    <p>
                        <strong>Registration Date:</strong><br>
                        {{ $prospect->created_at
                            ? $prospect->created_at->format('d M Y, H:i')
                            : 'N/A' }}
                    </p>

                    @if($prospect->notes)
                        <hr>
                        <strong>Registration Notes:</strong>
                        <p>{{ $prospect->notes }}</p>
                    @endif

                    @if($prospect->status === 'converted')
                        <hr>
                        <p>
                            <strong>Linked LMS Client:</strong><br>
                            {{ $prospect->converted_client_id ?: 'Not linked' }}
                        </p>
                    @endif

                </div>

                <div class="box-footer">
                    <a href="{{ route('business-development.prospects.index') }}"
                       class="btn btn-default btn-block">
                        <i class="fa fa-arrow-left"></i> Back to Prospects
                    </a>
                </div>
            </div>

        </div>

        {{-- Activity history and recording form --}}
        <div class="col-md-8">

            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-history"></i> Interaction History
                    </h3>

                    <span class="label label-info pull-right">
                        {{ $prospect->activities->count() }} Activities
                    </span>
                </div>

                <div class="box-body">

                    @forelse($prospect->activities as $activity)

                        <div style="border-left:3px solid #00a04a; padding:0 0 20px 15px; margin-bottom:15px;">

                            <strong>
                                {{ ucfirst($activity->activity_type) }}
                            </strong>

                            <span class="text-muted pull-right">
                                {{ $activity->activity_date
                                    ? $activity->activity_date->format('d M Y, H:i')
                                    : 'Date not specified' }}
                            </span>

                            @if($activity->outcome)
                                <p style="margin-top:8px;">
                                    <strong>Outcome:</strong>
                                    {{ $activity->outcome }}
                                </p>
                            @endif

                            @if($activity->notes)
                                <p>{{ $activity->notes }}</p>
                            @endif

                            @if($activity->next_follow_up_at)
                                <p class="text-warning">
                                    <i class="fa fa-calendar"></i>
                                    <strong>Next Follow-up:</strong>
                                    {{ $activity->next_follow_up_at->format('d M Y, H:i') }}
                                </p>
                            @endif

                            <small class="text-muted">
                                Recorded by:
                                @if($activity->creator)
                                    {{ $activity->creator->first_name }}
                                    {{ $activity->creator->last_name }}
                                @else
                                    Unknown
                                @endif

                                @if($activity->created_at)
                                    | {{ $activity->created_at->format('d M Y, H:i') }}
                                @endif
                            </small>

                        </div>

                    @empty

                        <div class="text-center text-muted" style="padding:30px;">
                            <i class="fa fa-comments-o fa-3x"></i>
                            <h4>No interactions recorded yet</h4>
                            <p>Use the form below to record the first interaction.</p>
                        </div>

                    @endforelse

                </div>
            </div>

            {{-- Add interaction --}}
            <div class="box box-primary">

                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-plus-circle"></i> Record New Interaction
                    </h3>
                </div>

                <form method="POST"
                      action="{{ route(
                          'business-development.prospects.activities.store',
                          $prospect->id
                      ) }}">

                    @csrf

                    <div class="box-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Interaction Type *</label>

                                    <select name="activity_type"
                                            class="form-control"
                                            required>

                                        <option value="">Select Type</option>

                                        <option value="call" {{ old('activity_type') == 'call' ? 'selected' : '' }}>Phone Call</option>
                                        <option value="meeting" {{ old('activity_type') == 'meeting' ? 'selected' : '' }}>Meeting</option>
                                        <option value="visit" {{ old('activity_type') == 'visit' ? 'selected' : '' }}>Physical Visit</option>
                                        <option value="sms" {{ old('activity_type') == 'sms' ? 'selected' : '' }}>SMS</option>
                                        <option value="email" {{ old('activity_type') == 'email' ? 'selected' : '' }}>Email</option>
                                        <option value="other" {{ old('activity_type') == 'other' ? 'selected' : '' }}>Other</option>

                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Interaction Date</label>

                                    <input type="datetime-local"
                                           name="activity_date"
                                           class="form-control"
                                           value="{{ old('activity_date') }}">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Outcome</label>

                                    <input type="text"
                                           name="outcome"
                                           class="form-control"
                                           value="{{ old('outcome') }}"
                                           placeholder="e.g. Customer requested more information">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Next Follow-up Date</label>

                                    <input type="datetime-local"
                                           name="next_follow_up_at"
                                           class="form-control"
                                           value="{{ old('next_follow_up_at') }}">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Interaction Notes *</label>

                                    <textarea name="notes"
                                              class="form-control"
                                              rows="4"
                                              required
                                              placeholder="Describe what happened during this interaction...">{{ old('notes') }}</textarea>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="box-footer">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Save Interaction
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection

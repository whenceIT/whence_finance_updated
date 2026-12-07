
@extends('layouts.master')

@section('content')

<section class="content-header">
    <h1>
        Relocation Details
        <small>Client relocation history</small>
    </h1>
</section>

<section class="content">

    @php
        $client = $relocation->client;

        $clientName = $client
            ? ($client->full_name ?: trim(
                ($client->first_name ?? '') . ' ' .
                ($client->last_name ?? '')
            ))
            : 'Client #' . $relocation->client_id;

        $previousLocation = collect([
            $relocation->previous_town,
            $relocation->previous_district,
            optional($relocation->previousProvince)->name,
        ])->filter()->implode(', ');

        $newLocation = collect([
            $relocation->new_town,
            optional($relocation->newDistrict)->name,
            optional($relocation->newProvince)->name,
        ])->filter()->implode(', ');
    @endphp

    <div class="row">

        <div class="col-md-12">
            <div style="margin-bottom: 15px;">
                <a href="{{ route('business-development.relocations.index') }}"
                   class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Back to Relocations
                </a>
            </div>
        </div>

        <!-- Client Information -->
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-user"></i> Client Information
                    </h3>
                </div>

                <div class="box-body">
                    <div class="row">

                        <div class="col-md-4">
                            <strong>Client Name</strong>
                            <p>{{ $clientName }}</p>
                        </div>

                        <div class="col-md-4">
                            <strong>NRC Number</strong>
                            <p>{{ optional($client)->nrc_number ?: 'Not recorded' }}</p>
                        </div>

                        <div class="col-md-4">
                            <strong>Phone Number</strong>
                            <p>
                                {{ optional($client)->mobile
                                    ?: (optional($client)->phone ?: 'Not recorded') }}
                            </p>
                        </div>

                        <div class="col-md-4">
                            <strong>Account Number</strong>
                            <p>{{ optional($client)->account_no ?: 'Not recorded' }}</p>
                        </div>

                        <div class="col-md-4">
                            <strong>Workplace</strong>
                            <p>{{ optional($client)->working_place ?: 'Not recorded' }}</p>
                        </div>

                        <div class="col-md-4">
                            <strong>Client Type</strong>
                            <p>{{ ucfirst(optional($client)->client_type ?: 'Not recorded') }}</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Relocation Comparison -->
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-map-marker"></i> Location Movement
                    </h3>
                </div>

                <div class="box-body">

                    <div class="row">

                        <div class="col-md-5">
                            <div style="background: #f5f5f5; padding: 20px; border-radius: 5px;">
                                <h4 style="color: #777;">
                                    <i class="fa fa-map-marker"></i> Previous Location
                                </h4>

                                <h3 style="margin-top: 15px;">
                                    {{ $relocation->previous_town ?: 'Not recorded' }}
                                </h3>

                                <p>
                                    <strong>District:</strong>
                                    {{ optional($relocation->previousDistrict)->name
                                        ?: ($relocation->previous_district ?: 'Not recorded') }}
                                </p>

                                <p>
                                    <strong>Province:</strong>
                                    {{ optional($relocation->previousProvince)->name ?: 'Not recorded' }}
                                </p>

                                <p>
                                    <strong>Previous Branch:</strong>
                                    {{ optional($relocation->previousOffice)->name ?: 'Not recorded' }}
                                </p>
                            </div>
                        </div>

                        <div class="col-md-2 text-center">
                            <div style="padding-top: 55px;">
                                <i class="fa fa-long-arrow-right"
                                   style="font-size: 35px; color: #00a04a;"></i>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div style="background: #eaf7ef; padding: 20px; border-radius: 5px;">
                                <h4 style="color: #00a04a;">
                                    <i class="fa fa-map-marker"></i> New Location
                                </h4>

                                <h3 style="margin-top: 15px; color: #00a04a;">
                                    {{ $relocation->new_town }}
                                </h3>

                                <p>
                                    <strong>District:</strong>
                                    {{ optional($relocation->newDistrict)->name ?: 'Not recorded' }}
                                </p>

                                <p>
                                    <strong>Province:</strong>
                                    {{ optional($relocation->newProvince)->name ?: 'Not recorded' }}
                                </p>

                                <p>
                                    <strong>Nearest Whence Branch:</strong>
                                    {{ optional($relocation->newOffice)->name ?: 'No branch assigned' }}
                                </p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <!-- Relocation Information -->
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <i class="fa fa-info-circle"></i> Relocation Information
                    </h3>
                </div>

                <div class="box-body">
                    <div class="row">

                        <div class="col-md-4">
                            <strong>Relocation Date</strong>
                            <p>
                                {{ $relocation->relocation_date
                                    ? $relocation->relocation_date->format('d F Y')
                                    : 'Not recorded' }}
                            </p>
                        </div>

                        <div class="col-md-4">
                            <strong>Reason for Relocation</strong>
                            <p>{{ $relocation->reason ?: 'Not specified' }}</p>
                        </div>

                        <div class="col-md-4">
                            <strong>Recorded By</strong>
                            <p>
                                {{ optional($relocation->recorder)->first_name
                                    ?: 'User #' . $relocation->recorded_by }}
                            </p>
                        </div>

                        <div class="col-md-12">
                            <strong>Additional Notes</strong>
                            <p style="white-space: pre-line;">
                                {{ $relocation->notes ?: 'No additional notes.' }}
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i>
                This record documents the client's relocation for business
                development and geographical analysis. It does not automatically
                change the client's assigned branch or loan servicing arrangements.
            </div>
        </div>

    </div>

</section>

@endsection

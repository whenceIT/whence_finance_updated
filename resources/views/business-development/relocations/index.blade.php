@extends('layouts.master')

@section('content')
<section class="content-header">
    <h1>
        Client Relocations
        <small>Track clients moving between locations</small>
    </h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">Relocation Records</h3>
                    <div class="box-tools">
                        <a href="{{ route('business-development.relocations.create') }}" class="btn btn-success btn-sm">
                            <i class="fa fa-plus"></i> Record Relocation
                        </a>
                    </div>
                </div>

                <div class="box-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="GET" action="{{ route('business-development.relocations.index') }}"
                          class="row" style="margin-bottom: 20px;">
                        <div class="col-md-4">
                            <label>Search Client</label>
                            <input type="text" name="search" class="form-control"
                                   value="{{ request('search') }}" placeholder="Name, NRC or phone number">
                        </div>
                        <div class="col-md-3">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Filter</button>
                                <a href="{{ route('business-development.relocations.index') }}" class="btn btn-default">Reset</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Client</th>
                                    <th>Previous Location</th>
                                    <th>New Location</th>
                                    <th>Relocation Date</th>
                                    <th>Recorded By</th>
                                    <th width="90">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($relocations as $relocation)
                                    @php
                                        $client = $relocation->client;
                                        $clientName = $client
                                            ? ($client->full_name ?: trim(
                                                ($client->first_name ?? '') . ' ' .
                                                ($client->middle_name ?? '') . ' ' .
                                                ($client->last_name ?? '')
                                            ))
                                            : '';

                                        $previousLocation = collect([
                                            $relocation->previous_town,
                                            $relocation->previous_district,
                                            $relocation->previous_region,
                                            optional($relocation->previousProvince)->name,
                                        ])->filter()->unique()->implode(', ');

                                        $newLocation = collect([
                                            $relocation->new_town,
                                            optional($relocation->newDistrict)->name,
                                            optional($relocation->newProvince)->name,
                                        ])->filter()->unique()->implode(', ');

                                        $recorderName = trim(
                                            optional($relocation->recorder)->first_name . ' ' .
                                            optional($relocation->recorder)->last_name
                                        );
                                    @endphp
                                    <tr>
                                        <td>{{ $relocations->firstItem() + $loop->index }}</td>
                                        <td>
                                            <strong>{{ $clientName ?: 'Client #' . $relocation->client_id }}</strong>
                                            @if($client && $client->nrc_number)
                                                <br><small class="text-muted">NRC: {{ $client->nrc_number }}</small>
                                            @endif
                                            @if($client && ($client->mobile || $client->phone))
                                                <br><small class="text-muted">Phone: {{ $client->mobile ?: $client->phone }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $previousLocation ?: 'Not recorded' }}</td>
                                        <td>{{ $newLocation ?: 'Not recorded' }}</td>
                                        <td>{{ $relocation->relocation_date ? $relocation->relocation_date->format('d M Y') : '-' }}</td>
                                        <td>{{ $recorderName ?: 'User #' . $relocation->recorded_by }}</td>
                                        <td>
                                            <a href="{{ route('business-development.relocations.show', $relocation->id) }}"
                                               class="btn btn-xs btn-info">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No relocation records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center">
                        {{ $relocations->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

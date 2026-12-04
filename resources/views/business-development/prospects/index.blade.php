
@extends('layouts.master')

@section('title', 'Prospective Clients')

@section('content')

<section class="content-header">
    <h1>
        Prospective Clients
        <small>Manage potential customers and enquiries</small>
    </h1>
</section>

<section class="content">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title">Prospect Register</h3>

            <div class="box-tools pull-right">
                <a href="{{ route('business-development.prospects.create') }}"
                   class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i> Register Prospect
                </a>
            </div>
        </div>

        <div class="box-body">

            <form method="GET"
                  action="{{ route('business-development.prospects.index') }}"
                  class="row">

                <div class="col-md-6">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search name, phone or email..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="interested" {{ request('status') == 'interested' ? 'selected' : '' }}>Interested</option>
                        <option value="follow-up" {{ request('status') == 'follow-up' ? 'selected' : '' }}>Follow-up</option>
                        <option value="not_interested" {{ request('status') == 'not_interested' ? 'selected' : '' }}>Not Interested</option>
                        <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-search"></i> Search
                    </button>

                    <a href="{{ route('business-development.prospects.index') }}"
                       class="btn btn-default">
                        Reset
                    </a>
                </div>

            </form>

            <hr>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Prospect</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th>Assigned Consultant</th>
                            <th>Status</th>
                            <th>Registered</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($prospects as $prospect)
                            <tr>
                                <td>{{ $prospects->firstItem() + $loop->index }}</td>

                                <td>
                                    <a href="{{ route('business-development.prospects.show', $prospect->id) }}">
    <strong>{{ $prospect->full_name }}</strong>
</a>
                                </td>

                                <td>
                                    {{ $prospect->phone }}

                                    @if($prospect->email)
                                        <br>
                                        <small>{{ $prospect->email }}</small>
                                    @endif
                                </td>

                                <td>
                                    {{ optional($prospect->district)->name ?? 'N/A' }}
                                    <br>
                                    <small>{{ optional($prospect->office)->name ?? 'No branch' }}</small>
                                </td>

                                <td>
                                    @if($prospect->assignedUser)
                                        {{ $prospect->assignedUser->first_name }}
                                        {{ $prospect->assignedUser->last_name }}
                                    @else
                                        <span class="text-muted">Unassigned</span>
                                    @endif
                                </td>

                                <td>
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

                                    <span class="label {{ $status[1] }}">
                                        {{ $status[0] }}
                                    </span>
                                </td>

                                <td>
                                    {{ $prospect->created_at
                                        ? $prospect->created_at->format('d M Y')
                                        : 'N/A' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    <i class="fa fa-users fa-2x text-muted"></i>
                                    <p>No prospective clients found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-center">
                {{ $prospects->links() }}
            </div>

        </div>
    </div>

</section>

@endsection

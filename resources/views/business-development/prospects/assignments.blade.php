
@extends('layouts.master')

@section('content')
<section class="content-header">
    <h1>
        Prospect Assignments
        <small>Assign prospective clients to loan consultants</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('business-development.dashboard') }}">Business Development</a></li>
        <li><a href="{{ route('business-development.prospects.index') }}">Prospective Clients</a></li>
        <li class="active">Assignments</li>
    </ol>
</section>

<section class="content">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title">Unassigned Prospects</h3>

            <div class="box-tools">
                <a href="{{ route('business-development.prospects.index') }}"
                   class="btn btn-default btn-sm">
                    <i class="fa fa-arrow-left"></i> All Prospects
                </a>
            </div>
        </div>

        <div class="box-body table-responsive">
            @if($prospects->count())
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Prospective Client</th>
                            <th>Phone</th>
                            <th>Branch</th>
                            <th>Province</th>
                            <th>Interested Product</th>
                            <th>Registered By</th>
                            <th>Date Registered</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($prospects as $prospect)
                            <tr>
                                <td>{{ $loop->iteration + ($prospects->currentPage() - 1) * $prospects->perPage() }}</td>

                                <td>
                                    <strong>{{ $prospect->full_name }}</strong>
                                </td>

                                <td>{{ $prospect->phone }}</td>

                                <td>{{ optional($prospect->office)->name ?? 'Not specified' }}</td>

                                <td>{{ optional($prospect->province)->name ?? 'Not specified' }}</td>

                                <td>{{ $prospect->interested_product ?: 'Not specified' }}</td>

                                <td>
                                    {{ optional($prospect->creator)->full_name
                                        ?? optional($prospect->creator)->name
                                        ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $prospect->created_at
                                        ? $prospect->created_at->format('d M Y')
                                        : 'N/A' }}
                                </td>

                                <td>
                                    <a href="{{ route('business-development.prospects.assign', $prospect->id) }}"
                                       class="btn btn-success btn-xs">
                                        <i class="fa fa-user-plus"></i> Assign
                                    </a>

                                    <a href="{{ route('business-development.prospects.show', $prospect->id) }}"
                                       class="btn btn-default btn-xs">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-center">
                    {{ $prospects->links() }}
                </div>
            @else
                <div class="text-center" style="padding: 35px 15px;">
                    <i class="fa fa-check-circle fa-3x text-success"></i>
                    <h4>No Unassigned Prospects</h4>
                    <p>All prospects within your permitted scope have been assigned.</p>
                </div>
            @endif
        </div>
    </div>

</section>
@endsection

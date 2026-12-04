
@extends('layouts.master')

@section('content')
<section class="content-header">
    <h1>Follow-up Management <small>Track prospect follow-ups</small></h1>
</section>

<section class="content">

    <div class="row">
        @foreach([
            'overdue' => ['Overdue', $counts['overdue'], 'danger', 'fa-exclamation-circle'],
            'today' => ['Due Today', $counts['today'], 'warning', 'fa-calendar-check-o'],
            'upcoming' => ['Upcoming', $counts['upcoming'], 'success', 'fa-calendar'],
        ] as $key => $item)
            <div class="col-md-4">
                <a href="{{ route('business-development.follow-ups.index', ['filter' => $key]) }}"
                   style="color: inherit; text-decoration: none;">
                    <div class="info-box">
                        <span class="info-box-icon bg-{{ $item[2] }}">
                            <i class="fa {{ $item[3] }}"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">{{ $item[0] }}</span>
                            <span class="info-box-number">{{ $item[1] }}</span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title">
                {{ ucfirst($filter) }} Follow-ups
            </h3>

            <div class="box-tools">
                <a href="{{ route('business-development.follow-ups.index', ['filter' => 'all']) }}"
                   class="btn btn-default btn-sm">View All</a>
            </div>
        </div>

        <div class="box-body table-responsive">
            @if($followUps->count())
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Prospect</th>
                            <th>Phone</th>
                            <th>Follow-up Date</th>
                            <th>Assigned Consultant</th>
                            <th>Activity</th>
                            <th>Outcome</th>
                            <th>Recorded By</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($followUps as $activity)
                            <tr>
                                <td>
                                    <strong>{{ optional($activity->prospect)->full_name ?? 'Prospect unavailable' }}</strong>
                                </td>
                                <td>{{ optional($activity->prospect)->phone ?? 'N/A' }}</td>
                                <td>
                                    @if($activity->next_follow_up_at)
                                        {{ $activity->next_follow_up_at->format('d M Y, H:i') }}
                                    @endif
                                </td>
                                <td>
                                    {{ optional(optional($activity->prospect)->assignedUser)->full_name
                                        ?? optional(optional($activity->prospect)->assignedUser)->name
                                        ?? 'Unassigned' }}
                                </td>
                                <td>{{ ucfirst($activity->activity_type) }}</td>
                                <td>{{ $activity->outcome ?: 'N/A' }}</td>
                                <td>
                                    {{ optional($activity->creator)->full_name
                                        ?? optional($activity->creator)->name
                                        ?? 'N/A' }}
                                </td>
                                <td>
                                    @if($activity->prospect)
                                        <a href="{{ route('business-development.prospects.show', $activity->prospect->id) }}"
                                           class="btn btn-success btn-xs">
                                            <i class="fa fa-eye"></i> View Prospect
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-center">
                    {{ $followUps->links() }}
                </div>
            @else
                <div class="text-center" style="padding: 35px;">
                    <i class="fa fa-calendar-check-o fa-3x text-success"></i>
                    <h4>No follow-ups found</h4>
                    <p>There are no follow-ups in this category.</p>
                </div>
            @endif
        </div>
    </div>

</section>
@endsection

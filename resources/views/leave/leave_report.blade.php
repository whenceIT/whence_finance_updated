@extends('layouts.master')
@section('title')
    Leave Report
@endsection
@section('content')
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Leave Report</h3>
        </div>
        <div class="box-body table-responsive">
            <div style="margin-bottom: 10px;">
                <input type="text" id="leaveReportSearch" class="form-control" placeholder="Search by name or office..." style="width: 300px; display: inline-block;">
            </div>
            <table class="table table-bordered table-hover table-striped" id="leaveReportTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Office</th>
                        <th style="background-color: #e7f3fe; color: #004085;">Total Leave Days</th>
                        <th style="background-color: #f8d7da; color: #721c24;">Days Taken</th>
                        <th style="background-color: #d4edda; color: #155724;">Days Remaining</th>
                    </tr>
                </thead>
                <tbody>
                @if ($report->isEmpty())
                    <tr><td colspan="5">No leave records found.</td></tr>
                @else
                    @foreach ($report as $item)
                        <tr>
                            <td>{{ $item['user']->first_name }} {{ $item['user']->last_name }}</td>
                            <td>{{ optional($item['user']->office)->name }}</td>
                            <td>{{ $item['totalDays'] }}</td>
                            <td>{{ $item['days'] }}</td>
                            <td>{{ $item['remainingDays'] }}</td>
                        </tr>
                    @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('footer-scripts')
<script>
    $(document).ready(function() {
        var table = $('#leaveReportTable').DataTable({
            dom: 'frtip',
            "paging": true,
            "lengthChange": true,
            "displayLength": 15,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "language": {
                "lengthMenu": "{{ trans('general.lengthMenu') }}",
                "zeroRecords": "{{ trans('general.zeroRecords') }}",
                "info": "{{ trans('general.info') }}",
                "infoEmpty": "{{ trans('general.infoEmpty') }}",
                "search": "{{ trans('general.search') }}",
                "infoFiltered": "{{ trans('general.infoFiltered') }}",
                "paginate": {
                    "first": "{{ trans('general.first') }}",
                    "last": "{{ trans('general.last') }}",
                    "next": "{{ trans('general.next') }}",
                    "previous": "{{ trans('general.previous') }}"
                }
            },
            responsive: false
        });

        $('#leaveReportSearch').on('keyup', function() {
            table.search(this.value).draw();
        });
    });
</script>
@endsection

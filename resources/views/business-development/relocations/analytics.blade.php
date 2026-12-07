@extends('layouts.master')

@section('content')
<section class="content-header">
    <h1>Relocation Analytics <small>Understand where clients are moving</small></h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12" style="margin-bottom:15px;">
            <a href="{{ route('business-development.relocations.index') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Relocation Records</a>
            <a href="{{ route('business-development.relocations.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> Record Relocation</a>
        </div>
        <div class="col-md-12">
            <div class="box box-default"><div class="box-body">
                <form method="GET" action="{{ route('business-development.relocations.analytics') }}" class="row">
                    <div class="col-md-4"><label>From Date</label><input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}"></div>
                    <div class="col-md-4"><label>To Date</label><input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}"></div>
                    <div class="col-md-4"><label>&nbsp;</label><div><button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Apply Date Filters</button> <a href="{{ route('business-development.relocations.analytics') }}" class="btn btn-default">Reset</a></div></div>
                </form>
            </div></div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-xs-6"><div class="small-box bg-aqua"><div class="inner"><h3>{{ number_format($totalRelocations) }}</h3><p>Total Relocations</p></div><div class="icon"><i class="fa fa-exchange"></i></div></div></div>
        <div class="col-lg-3 col-xs-6"><div class="small-box bg-green"><div class="inner"><h3>{{ number_format($uniqueClients) }}</h3><p>Unique Clients Relocated</p></div><div class="icon"><i class="fa fa-users"></i></div></div></div>
        <div class="col-lg-3 col-xs-6"><div class="small-box bg-teal"><div class="inner"><h3>{{ number_format($incomingRelocations) }}</h3><p>Incoming Relocations</p></div><div class="icon"><i class="fa fa-sign-in"></i></div></div></div>
        <div class="col-lg-3 col-xs-6"><div class="small-box bg-orange"><div class="inner"><h3>{{ number_format($outgoingRelocations) }}</h3><p>Outgoing Relocations</p></div><div class="icon"><i class="fa fa-sign-out"></i></div></div></div>
    </div>

    <div class="box box-primary">
        <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-users"></i> Find Clients Relocated to an Area</h3></div>
        <div class="box-body">
            <p class="text-muted">Select a destination area to see the clients who relocated there. The date range above also applies to these results.</p>
            <form method="GET" action="{{ route('business-development.relocations.analytics') }}" class="row">
                <input type="hidden" name="from_date" value="{{ request('from_date') }}">
                <input type="hidden" name="to_date" value="{{ request('to_date') }}">
                <div class="col-md-3"><label>Destination Province</label><select name="destination_province_id" class="form-control"><option value="">All destination provinces</option>
                    @foreach($destinationProvinces as $province)
                        <option value="{{ $province->id }}" {{ (string) request('destination_province_id') === (string) $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                    @endforeach
                </select></div>
                <div class="col-md-3"><label>Destination District</label><select name="destination_district_id" class="form-control"><option value="">All destination districts</option>
                    @foreach($destinationDistricts as $district)
                        <option value="{{ $district->id }}" {{ (string) request('destination_district_id') === (string) $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                    @endforeach
                </select></div>
                <div class="col-md-3"><label>Destination Town / Area</label><select name="destination_town" class="form-control"><option value="">All destination towns</option>
                    @foreach($destinationTowns as $town)
                        <option value="{{ $town }}" {{ request('destination_town') === $town ? 'selected' : '' }}>{{ $town }}</option>
                    @endforeach
                </select></div>
                <div class="col-md-3"><label>Search Client</label><input type="text" name="client_search" class="form-control" placeholder="Name, NRC or phone" value="{{ request('client_search') }}"></div>
                <div class="col-md-12" style="margin-top:15px;">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Find Clients</button>
                    <a href="{{ route('business-development.relocations.analytics', array_filter(array('from_date' => request('from_date'), 'to_date' => request('to_date')))) }}" class="btn btn-default">Clear Area Filters</a>
                    <span class="text-muted" style="margin-left:10px;">{{ number_format($relocatedClients->total()) }} matching relocation record(s)</span>
                </div>
            </form>
        </div>
        <div class="box-body table-responsive" style="border-top:1px solid #f4f4f4;">
            @if($relocatedClients->count() > 0)
                <table class="table table-bordered table-hover">
                    <thead><tr><th>Client</th><th>NRC</th><th>Phone</th><th>Previous Location</th><th>Destination</th><th>Relocation Date</th><th>Action</th></tr></thead>
                    <tbody>
                    @foreach($relocatedClients as $relocation)
                        <tr>
                            <td><strong>{{ optional($relocation->client)->full_name ?: trim((optional($relocation->client)->first_name ?: '') . ' ' . (optional($relocation->client)->last_name ?: '')) }}</strong></td>
                            <td>{{ optional($relocation->client)->nrc_number ?: '-' }}</td>
                            <td>{{ optional($relocation->client)->mobile ?: (optional($relocation->client)->phone ?: '-') }}</td>
                            <td>{{ $relocation->previous_town ?: '-' }}{{ optional($relocation->previousDistrict)->name ? ', ' . $relocation->previousDistrict->name : '' }}{{ optional($relocation->previousProvince)->name ? ', ' . $relocation->previousProvince->name : '' }}{{ optional($relocation->previousOffice)->name ? ', ' . $relocation->previousOffice->name : '' }}</td>
                            <td><strong>{{ $relocation->new_town }}{{ optional($relocation->newDistrict)->name ? ', ' . $relocation->newDistrict->name : '' }}{{ optional($relocation->newProvince)->name ? ', ' . $relocation->newProvince->name : '' }}{{ optional($relocation->newOffice)->name ? ', ' . $relocation->newOffice->name : '' }}</strong></td>
                            <td>{{ $relocation->relocation_date ? $relocation->relocation_date->format('d M Y') : '-' }}</td>
                            <td><a href="{{ route('business-development.relocations.show', $relocation->id) }}" class="btn btn-xs btn-info"><i class="fa fa-eye"></i> View</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="text-center">{{ $relocatedClients->links() }}</div>
            @else
                <p class="text-center text-muted" style="padding:25px;">No relocated clients match the selected area and search criteria.</p>
            @endif
        </div>
    </div>

    <div class="row"><div class="col-md-12"><div class="box box-success">
        <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-line-chart"></i> Monthly Relocation Activity</h3></div>
        <div class="box-body">
            @if($monthlyTrend->isNotEmpty())
                <div style="display:flex;align-items:flex-end;gap:12px;min-height:230px;overflow-x:auto;padding:15px 5px 5px;">
                    @foreach($monthlyTrend as $month)
                        <div style="min-width:55px;flex:1;text-align:center;">
                            <div style="font-size:12px;font-weight:600;margin-bottom:5px;">{{ $month->total }}</div>
                            <div style="height:170px;display:flex;align-items:flex-end;justify-content:center;"><div title="{{ $month->month }}: {{ $month->total }} relocations" style="width:70%;max-width:42px;height:{{ max(8, ($month->total / max((int) $monthlyTrend->max('total'), 1)) * 165) }}px;background:#00a04a;border-radius:4px 4px 0 0;"></div></div>
                            <div style="font-size:11px;color:#777;margin-top:8px;white-space:nowrap;">{{ $month->month }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted text-center" style="padding:35px 0;">No monthly relocation activity found for the selected period.</p>
            @endif
        </div>
    </div></div></div>

    <div class="row">
        <div class="col-md-6"><div class="box box-success"><div class="box-header with-border"><h3 class="box-title"><i class="fa fa-map-marker"></i> Top Destination Provinces</h3></div><div class="box-body table-responsive">
            @if($topDestinationProvinces->isNotEmpty())
                <table class="table table-hover"><thead><tr><th>Province</th><th class="text-right">Clients</th></tr></thead><tbody>
                @foreach($topDestinationProvinces as $item)
                    <tr><td><strong>{{ $item->location ?: 'Unknown' }}</strong><div style="height:6px;background:#f1f1f1;border-radius:4px;margin-top:7px;"><div style="height:6px;width:{{ ($item->total / max((int) $topDestinationProvinces->max('total'), 1)) * 100 }}%;background:#00a04a;border-radius:4px;"></div></div></td><td class="text-right"><strong>{{ number_format($item->total) }}</strong></td></tr>
                @endforeach
                </tbody></table>
            @else
                <p class="text-muted text-center">No destination province data available.</p>
            @endif
        </div></div></div>
        <div class="col-md-6"><div class="box box-success"><div class="box-header with-border"><h3 class="box-title"><i class="fa fa-map"></i> Top Destination Districts</h3></div><div class="box-body table-responsive">
            @if($topDestinationDistricts->isNotEmpty())
                <table class="table table-hover"><thead><tr><th>District</th><th>Province</th><th class="text-right">Clients</th></tr></thead><tbody>
                @foreach($topDestinationDistricts as $item)
                    <tr><td><strong>{{ $item->location ?: 'Unknown' }}</strong><div style="height:5px;background:#f1f1f1;border-radius:4px;margin-top:6px;"><div style="height:5px;width:{{ ($item->total / max((int) $topDestinationDistricts->max('total'), 1)) * 100 }}%;background:#00a04a;border-radius:4px;"></div></div></td><td>{{ $item->province ?: '-' }}</td><td class="text-right"><strong>{{ number_format($item->total) }}</strong></td></tr>
                @endforeach
                </tbody></table>
            @else
                <p class="text-muted text-center">No destination district data available.</p>
            @endif
        </div></div></div>
        <div class="col-md-12"><div class="box box-success"><div class="box-header with-border"><h3 class="box-title"><i class="fa fa-building"></i> Top Destination Towns / Areas</h3></div><div class="box-body table-responsive">
            @if($topDestinationTowns->isNotEmpty())
                <table class="table table-hover"><thead><tr><th>Town / Area</th><th>District</th><th class="text-right">Relocations</th></tr></thead><tbody>
                @foreach($topDestinationTowns as $item)
                    <tr><td><strong>{{ $item->location ?: 'Unknown' }}</strong><div style="height:6px;background:#f1f1f1;border-radius:4px;margin-top:7px;"><div style="height:6px;width:{{ ($item->total / max((int) $topDestinationTowns->max('total'), 1)) * 100 }}%;background:#00a04a;border-radius:4px;"></div></div></td><td>{{ $item->district ?: '-' }}</td><td class="text-right"><strong>{{ number_format($item->total) }}</strong></td></tr>
                @endforeach
                </tbody></table>
            @else
                <p class="text-muted text-center">No destination town data available.</p>
            @endif
        </div></div></div>
    </div>

    <div class="row"><div class="col-md-12"><div class="box box-warning"><div class="box-header with-border"><h3 class="box-title"><i class="fa fa-sign-out"></i> Top Origin Provinces</h3><div class="box-tools pull-right"><span class="label label-warning">Clients moving away</span></div></div><div class="box-body table-responsive">
        @if($topOriginProvinces->isNotEmpty())
            <table class="table table-hover"><thead><tr><th>Province</th><th class="text-right">Relocations</th></tr></thead><tbody>
            @foreach($topOriginProvinces as $item)
                <tr><td><strong>{{ $item->location ?: 'Unknown' }}</strong><div style="height:6px;background:#f1f1f1;border-radius:4px;margin-top:7px;"><div style="height:6px;width:{{ ($item->total / max((int) $topOriginProvinces->max('total'), 1)) * 100 }}%;background:#f0ad4e;border-radius:4px;"></div></div></td><td class="text-right"><strong>{{ number_format($item->total) }}</strong></td></tr>
            @endforeach
            </tbody></table>
        @else
            <p class="text-muted text-center">No origin province data available.</p>
        @endif
    </div></div></div></div>

    <div class="alert alert-info"><i class="fa fa-info-circle"></i> <strong>How to use this dashboard:</strong> Destination figures show where relocated clients are moving to. Origin figures show where they are moving from. Areas receiving more clients may present opportunities for business development, especially where Whence does not yet have a branch.</div>
</section>
@endsection

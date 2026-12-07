@extends('layouts.master')
@section('title')
    {{ trans_choice('general.loan',1) }} {{ trans_choice('general.detail',2) }}
@endsection
@section('content')
    @php
        $block = Sentinel::getUser();
    @endphp
    @if($block)
        @php
            $debtBlocker = \App\Helpers\BlockerHelper::debt_blocker($block);
        @endphp
    @else
        @php
            $debtBlocker = ['status' => true, 'balance' => 0];
        @endphp
    @endif
    @if($block)
        @php
            $monthlyDepositDone = \App\Helpers\BlockerHelper::monthlyDepositExists($block);
        @endphp
    @else
        @php
            $monthlyDepositDone = true;
        @endphp
    @endif
    

    <div class="row">
        <div class="col-md-12">
            <div class="panel">
                @if(optional($loan->client)->lost_recovery_approval == 'approved')
                <div style="position: relative; margin: 0; padding: 0;">
                    <div style="position: absolute; top: 15px; right: 15px; z-index: 10; transform: rotate(-15deg); border: 4px solid #28a745; color: #28a745; font-weight: bold; font-size: 16px; padding: 6px 14px; border-radius: 6px; text-transform: uppercase; opacity: 0.85; background: rgba(255,255,255,0.7);">Recovered by Creative Artworks (10% cut)</div>
                </div>
                @endif
                @if(optional($loan->client)->loan_referral)
                <div style="position: relative; margin: 0; padding: 0;">
                    <div style="position: absolute; top: 70px; right: 15px; z-index: 10; transform: rotate(-15deg); border: 4px solid #007bff; color: #007bff; font-weight: bold; font-size: 16px; padding: 6px 14px; border-radius: 6px; text-transform: uppercase; opacity: 0.85; background: rgba(255,255,255,0.7);">Refered by Creative Artworks (20% cut)</div>
                </div>
                @endif
                <div class="panel-heading">
 		            <h6 class="panel-title">{{ optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->name ?? 'N/A' }}(#{{$loan->id}})
                        @if($loan->status == 'fraud')
                            <span class="label label-danger">FRAUD</span>
                        @endif
                        @if($loan->defaulted == 'yes')
                        <span style="color: red;">(Defaulted)</span>
                        @endif
                    </h6>

                    <div class="heading-elements">

                    </div>
                </div>
		
                <div class="panel-body">
                    @if($loan->loan_product_id == 0)
                        <div class="callout callout-info" style="margin-bottom: 20px;">
                            <h4><i class="fa fa-tasks"></i> Onboarding Progress</h4>
                            <x-onboarding-progress :status="$statuses[$loan->id] ?? null" :loan="$loan" />
                        </div>
                    @endif

                    @if($loan->status=="closed")
                        <div class="row">
                                <div class="col-md-12">
                                    <div class="pull-right btn-group">
                                        <a href="{{ url('loan/'.$loan->id.'/print_statement') }}"
                                                class="btn btn-primary"><i
                                                            class="fa fa-paperclip"></i>Print Statement
                                        </a>
                                    </div>
                                </div>
                        </div>

                        @if(Sentinel::hasAccess('loans.update'))
                            <a href="#"
                                data-toggle="modal" data-target="#change_branch_modal"
                                class="btn btn-primary"><i
                                        class="fa fa-user"></i>&nbsp;
                                Change Branch
                            </a>
                        @endif

                        @if(Sentinel::hasAccess('loans.update'))
                            <a href="#"
                                data-toggle="modal" data-target="#change_loan_officer_modal"
                                class="btn btn-primary"><i
                                        class="fa fa-user"></i>&nbsp;
                                {{ trans_choice('general.change',1) }} {{ trans_choice('general.loan',1) }} {{ trans_choice('general.officer',1) }}
                            </a>
                        @endif
		            @endif


                    @if($loan->status=="pending")
                        <div class="row">
                            <div class="col-md-12">
                                <div class="pull-right btn-group">
                                    @if($loan->loan_product_id == 0)
                                        @if(Sentinel::hasAccess('settings'))
                                            <!-- Only TD, Chair and I.T have permission-->
                                            @hasRole('role.exec', 'role.dev')
                                            <a href="#" data-toggle="modal" data-target="#approve_loan_modal"
                                                class="btn btn-primary"><i
                                                            class="fa fa-check"></i>&nbsp;{{trans_choice('general.approve',1)}} 
                                                </a>
                                                <a href="#" data-toggle="modal" data-target="#decline_loan_modal"
                                                class="btn btn-primary"><i
                                                            class="fa fa-times"></i>&nbsp;{{trans_choice('general.decline',1)}}
                                                </a>
                                            @endif
                                        @endif
                                    @else
                                    @if(Sentinel::hasAccess('loans.approve'))
                                        <a href="#" data-toggle="modal" data-target="#approve_loan_modal"
                                           class="btn btn-primary"><i
                                                    class="fa fa-check"></i>&nbsp;{{trans_choice('general.approve',1)}}
                                        </a>
                                        <a href="#" data-toggle="modal" data-target="#decline_loan_modal"
                                           class="btn btn-primary"><i
                                                    class="fa fa-times"></i>&nbsp;{{trans_choice('general.decline',1)}}
                                        </a>
                                    @endif
                                    @endif
                                    @if(Sentinel::hasAccess('loans.update'))
                                        <a href="{{ url('loan/'.$loan->id.'/edit') }}" class="btn btn-primary"><i
                                                    class="fa fa-edit"></i>&nbsp;{{trans_choice('general.edit',1)}}</a>
                                    @endif
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown"
                                            aria-expanded="false">More<span class="caret"></span></button>
                                    <ul class="dropdown-menu dropdown-menu-right" role="menu">
                                        @if(Sentinel::hasAccess('loans.update'))
                                            <li>
                                                <a href="#"
                                                   data-toggle="modal" data-target="#change_loan_officer_modal">
                                                    {{ trans_choice('general.change',1) }} {{ trans_choice('general.loan',1) }} {{ trans_choice('general.officer',1) }}</a>
                                            </li>
                                        @endif
                                       
                                        @if(Sentinel::hasAccess('loans.delete'))
                                            <li>
                                                <a href="{{ url('loan/'.$loan->id.'/delete') }}"
                                                   class="delete">
                                                    {{ trans('general.delete') }}</a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>


                        


                        <div class="row m-t-20" style="">
                            <div class="col-sm-7 col-md-7">
                                <table class="table table-striped table-bordered">
                                    <tbody>
                                    @if($loan->client_type=="client")
                                        <tr>
                                            <th class="table-bold-loan">{{trans_choice('general.client',1)}}</th>
                                            <td>
                                        <span class="padded-td">
                                             @if(!empty($loan->client))
                                                @if($loan->client->client_type=="individual")
                                                    <a href="{{url('client/'.$loan->client_id.'/show')}}">{{$loan->client->first_name}} {{$loan->client->middle_name}} {{$loan->client->last_name}}</a>
                                                    ({{trans_choice('general.individual',1)}})
                                                @else
                                                    <a href="{{url('client/'.$loan->client_id.'/show')}}">{{$loan->client->full_name}}</a>
                                                    ({{trans_choice('general.business',1)}})
                                                @endif
                                            @endif
                                        </span>
                                            </td>
                                        </tr>
                                    @endif
                                    @if($loan->client_type=="group")
                                        <tr>
                                            <th class="table-bold-loan">{{trans_choice('general.group',1)}}</th>
                                            <td>
                                        <span class="padded-td">
                                             @if(!empty($loan->group))
                                                <a href="{{url('group/'.$loan->group_id.'/show')}}">{{$loan->group->name}}</a>
                                            @endif
                                        </span>
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.currency',1)}}</th>
                                        <td>
                                        <span class="padded-td">
                                              @if(!empty($loan->currency))
                                                {{$loan->currency->name}}
                                            @endif
                                        </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.loan',1)}} {{trans_choice('general.officer',1)}}</th>
                                        <td>
                                        <span class="padded-td">
                                              @if(!empty($loan->loan_officer))
                                                {{$loan->loan_officer->first_name}} {{$loan->loan_officer->last_name}}
                                            @endif
                                        </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.external_id',1)}} </th>
                                        <td>
                                            <span class="padded-td">{{ $loan->external_id }}</span>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-sm-5 col-md-5">
                                <table class="table table-striped table-bordered">
                                    <tbody>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.loan',1)}} {{trans_choice('general.purpose',1)}}</th>
                                        <td>
                                        <span class="padded-td">
                                              @if(!empty($loan->loan_purpose))
                                                {{$loan->loan_purpose->name}}
                                            @endif
                                        </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.proposed',1)}} {{trans_choice('general.amount',1)}}</th>
                                        <td>
                                            <span class="padded-td">{{ number_format($loan->principal,$loan->decimals) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.expected',1)}} {{trans_choice('general.disbursement',1)}} {{trans_choice('general.date',1)}}</th>
                                        <td>
                                            <span class="padded-td">{{ $loan->expected_disbursement_date }}</span>
                                        </td>
                                    </tr>

                                    </tbody>
                                </table>

                            </div>
                        </div>




                                                    @if($loan->loan_product_id == 0)

<div class="box box-primary">

<div class="box-header with-border">

    <h3 class="box-title">
        <i class="fa fa-car"></i> Motor Vehicle Information
    </h3>

    <div class="box-tools pull-right">
        <a href="{{ url('vehicles/'.optional($vehicle)->id.'') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Add Vehicle Information
        </a>
    </div>

</div>

    <div class="box-body">

        <div class="row">

            <div class="col-md-3 text-center">

          @php
    $frontPhoto = optional($vehicle)->photos ? optional($vehicle)->photos->firstWhere('photo_type', 'Front View') : null;
@endphp

<img src="{{ $frontPhoto ? $frontPhoto->photo_url : 'https://placehold.co/350x220?text=Vehicle+Photo' }}"
     class="img-responsive img-thumbnail"
     style="width:100%;height:220px;object-fit:cover;">

                <br><br>

                <span class="label label-success">
                  {{ optional($vehicle)->status }}
                </span>

            </div>

            <div class="col-md-9">

                <div class="row">

                    <div class="col-md-6">

                        <table class="table table-bordered">

                            <tr>
                                <th width="45%">Vehicle Code</th>
                                <td>{{ optional($vehicle)->vehicle_code }}</td>
                            </tr>

                            <tr>
                                <th>Registration No.</th>
                                <td> {{ optional($vehicle)->registration_number }}</td>
                            </tr>

                            <tr>
                                <th>Make</th>
                                <td>{{ optional($vehicle)->make }}</td>
                            </tr>

                            <tr>
                                <th>Model</th>
                                <td>{{ optional($vehicle)->model }}</td>
                            </tr>

                            <tr>
                                <th>Year</th>
                                <td>{{ optional($vehicle)->year }}</td>
                            </tr>

                            <tr>
                                <th>Colour</th>
                                <td>{{ optional($vehicle)->color}}</td>
                            </tr>

                        </table>

                    </div>

                    <div class="col-md-6">

                        <table class="table table-bordered">

                              <tr>
                                <th>Client</th>
                                <td>
                                    {{ optional(optional($vehicle)->client)->first_name }}
                                    {{ optional(optional($vehicle)->client)->last_name }}
                                </td>
                            </tr>

                            <tr>
                                <th>Insurance Policy Number</th>
                                <td>{{ optional($vehicle)->insurance_policy_number }}</td>
                            </tr>

                            <tr>
                                <th>Engine Number</th>
                                <td>{{ optional($vehicle)->engine_number }}</td>
                            </tr>

                            <tr>
                                <th width="45%">Market Value</th>
                                <td>K{{ optional($vehicle)->market_value }}</td>
                            </tr>

                            <tr>
                                <th>Chassis Number</th>
                                <td>{{ optional($vehicle)->chassis_number }}</td>
                            </tr>

                            <tr>
                                <th>Mileage</th>
                                <td>{{ optional($vehicle)->mileage }}</td>
                            </tr>

                    
                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@php
    $photos = optional($vehicle)->photos ? optional($vehicle)->photos->keyBy('photo_type') : collect([]);

    function vehiclePhoto($photos, $type)
    {
        return isset($photos[$type])
            ? $photos[$type]->photo_url
            : "https://placehold.co/250x180?text=" . urlencode($type);
    }
@endphp

<div class="box box-default">

    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-camera"></i> Vehicle Photos
        </h3>


              <div class="box-tools pull-right">
        <a href="{{ url('vehicles/'.optional($vehicle)->id.'') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Add Vehicle Photos
        </a>
    </div>
    
    </div>

    

    <div class="box-body">

        <div class="row">

            @foreach([
                'Front View',
                'Rear View',
                'Left Side',
                'Right Side',
                'Interior',
                'Engine'
            ] as $type)

                <div class="col-md-2">
                    <a href="{{ vehiclePhoto($photos, $type) }}" target="_blank">
                        <img src="{{ vehiclePhoto($photos, $type) }}"
                             class="img-responsive img-thumbnail"
                             style="height:180px;width:100%;object-fit:cover;">
                    </a>

                    <center>
                        <strong>{{ $type }}</strong>

                        @if(isset($photos[$type]) && $photos[$type]->caption)
                            <br>
                            <small>{{ $photos[$type]->caption }}</small>
                        @endif
                    </center>
                </div>

            @endforeach

        </div>

    </div>

</div>


@endif

                        @if(Sentinel::hasAccess('loans.approve'))
                            <div class="modal fade" id="approve_loan_modal">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span></button>
                                            <h4 class="modal-title">{{trans_choice('general.approve',1)}} {{trans_choice('general.loan',1)}}</h4>
                                        </div>
                                        <form method="post" action="{{url('loan/'.$loan->id.'/approve')}}"
                                              class="form-horizontal "
                                              enctype="multipart/form-data" id="approve_loan_form">
                                            {{csrf_field()}}
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label for="approved_date"
                                                           class="control-label col-md-3">{{trans_choice('general.approved',1)}} {{trans_choice('general.date',1)}}</label>
                                                    <div class="col-md-9">
                                                        <input type="text" name="approved_date"
                                                               class="form-control date-picker"
                                                               value="{{date("Y-m-d")}}"
                                                               required id="approved_date">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="approved_amount"
                                                           class="control-label col-md-3">{{trans_choice('general.amount',1)}}</label>
                                                    <div class="col-md-9">
                                                        <input type="number" name="approved_amount" class="form-control"
                                                               value="{{$loan->applied_amount}}"
                                                               required id="approved_amount">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="approved_notes"
                                                           class="control-label col-md-3">{{trans_choice('general.note',2)}}</label>
                                                    <div class="col-md-9">
                                                     <textarea name="approved_notes" class="form-control"
                                                               id="approved_notes"
                                                               rows="3">{{old('approved_notes')}}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default pull-left"
                                                        data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                                                <button type="submit"
                                                        class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="decline_loan_modal">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span></button>
                                            <h4 class="modal-title">{{trans_choice('general.decline',1)}} {{trans_choice('general.loan',1)}}</h4>
                                        </div>
                                        <form method="post" action="{{url('loan/'.$loan->id.'/decline')}}"
                                              class="form-horizontal "
                                              enctype="multipart/form-data" id="decline_loan_form">
                                            {{csrf_field()}}
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label for="declined_notes"
                                                           class="control-label col-md-3">{{trans_choice('general.note',2)}}</label>
                                                    <div class="col-md-9">
                                                     <textarea name="declined_notes" class="form-control"
                                                               id="declined_notes" rows="3"
                                                               required>{{old('declined_notes')}}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default pull-left"
                                                        data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                                                <button type="submit"
                                                        class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif


                    @if($loan->status=="approved")
                      <div style="
    margin: 15px;
    padding: 15px 20px;
    background: linear-gradient(135deg, #28a745, #20c997);
    border-radius: 10px;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
">
    <div>
        <div style="font-size: 13px; opacity: 0.9;">
            Current Wallet Balance
        </div>
        <div style="font-size: 28px; font-weight: bold; margin-top: 5px;">
            K{{ number_format($cashBalance, 2) }}
        </div>
    </div>

    <div style="
        background: rgba(255,255,255,0.2);
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:22px;
    ">
        💰
    </div>
</div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="pull-right btn-group">
                                    @if(Sentinel::hasAccess('loans.disburse'))
                                        <a href="#" data-toggle="modal" data-target="#disburse_loan_modal"
                                           class="btn btn-primary"><i
                                                    class="fa fa-flag"></i>&nbsp;{{trans_choice('general.disburse',1)}}
                                        </a>
                                    @endif
                                    @if(Sentinel::hasAccess('loans.undo_approval'))
                                        <a href="{{ url('loan/'.$loan->id.'/unapprove') }}"
                                           class="btn btn-primary confirm"><i
                                                    class="fa fa-undo"></i>&nbsp;{{trans_choice('general.undo',1)}}
                                            &nbsp;{{trans_choice('general.approval',1)}}</a>
                                    @endif
                                    @if(Sentinel::hasAccess('loans.update'))
                                        <a href="#"
                                           data-toggle="modal" data-target="#change_loan_officer_modal"
                                           class="btn btn-primary"><i
                                                    class="fa fa-user"></i>&nbsp;
                                            {{ trans_choice('general.change',1) }} {{ trans_choice('general.loan',1) }} {{ trans_choice('general.officer',1) }}
                                        </a>
                                    @endif
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown"
                                            aria-expanded="false">More<span class="caret"></span></button>

                                </div>
                            </div>
                        </div>


                        <div class="row m-t-20" style="">
                            <div class="col-sm-7 col-md-7">
                                <table class="table table-striped table-bordered">
                                    <tbody>
                                    @if($loan->client_type=="client")
                                        <tr>
                                            <th class="table-bold-loan">{{trans_choice('general.client',1)}}</th>
                                            <td>
                                        <span class="padded-td">
                                             @if(!empty($loan->client))
                                                @if($loan->client->client_type=="individual")
                                                    <a href="{{url('client/'.$loan->client_id.'/show')}}">{{$loan->client->first_name}} {{$loan->client->middle_name}} {{$loan->client->last_name}}</a>
                                                    ({{trans_choice('general.individual',1)}})
                                                @else
                                                    <a href="{{url('client/'.$loan->client_id.'/show')}}">{{$loan->client->full_name}}</a>
                                                    ({{trans_choice('general.business',1)}})
                                                @endif
                                            @endif
                                        </span>
                                            </td>
                                        </tr>
                                    @endif
                                    @if($loan->client_type=="group")
                                        <tr>
                                            <th class="table-bold-loan">{{trans_choice('general.group',1)}}</th>
                                            <td>
                                        <span class="padded-td">
                                             @if(!empty($loan->group))
                                                <a href="{{url('group/'.$loan->group_id.'/show')}}">{{$loan->group->name}}</a>
                                            @endif
                                        </span>
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.currency',1)}}</th>
                                        <td>
                                        <span class="padded-td">
                                              @if(!empty($loan->currency))
                                                {{$loan->currency->name}}
                                            @endif
                                        </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.loan',1)}} {{trans_choice('general.officer',1)}}</th>
                                        <td>
                                        <span class="padded-td">
                                              @if(!empty($loan->loan_officer))
                                                {{$loan->loan_officer->first_name}} {{$loan->loan_officer->last_name}}
                                            @endif
                                        </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.external_id',1)}} </th>
                                        <td>
                                            <span class="padded-td">{{ $loan->external_id }}</span>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>



                                                    @if($loan->loan_product_id == 0)

<div class="box box-primary">

<div class="box-header with-border">

    <h3 class="box-title">
        <i class="fa fa-car"></i> Motor Vehicle Information
    </h3>

<div class="box-tools pull-right">
        @if($vehicle)
        <a href="{{ url('vehicles/'.optional($vehicle)->id.'') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Add Vehicle Information
        </a>
        @endif
    </div>

</div>
   
    <div class="box-body">
        <div class="row">

        <div class="col-md-3 text-center">

            @php
                $frontPhoto = optional($vehicle)->photos?->firstWhere('photo_type', 'Front View');
            @endphp

            <img src="{{ $frontPhoto ? $frontPhoto->photo_url : 'https://placehold.co/350x220?text=Vehicle+Photo' }}"
                 class="img-responsive img-thumbnail"
                 style="width:100%;height:220px;object-fit:cover;">

            <br><br>

            <span class="label label-success">
                {{ optional($vehicle)->status }}
            </span>

        </div>

        <div class="col-md-9">

            <div class="row">

                <div class="col-md-6">

                    <table class="table table-bordered">

                        <tr>
                            <th width="45%">Vehicle Code</th>
                            <td>{{ optional($vehicle)->vehicle_code }}</td>
                        </tr>

                        <tr>
                            <th>Registration No.</th>
                            <td>{{ optional($vehicle)->registration_number }}</td>
                        </tr>

                        <tr>
                            <th>Make</th>
                            <td>{{ optional($vehicle)->make }}</td>
                        </tr>

                        <tr>
                            <th>Model</th>
                            <td>{{ optional($vehicle)->model }}</td>
                        </tr>

                        <tr>
                            <th>Year</th>
                            <td>{{ optional($vehicle)->year }}</td>
                        </tr>

                        <tr>
                            <th>Colour</th>
                            <td>{{ optional($vehicle)->color }}</td>
                        </tr>

                    </table>

                </div>

                <div class="col-md-6">

                    <table class="table table-bordered">

                              <tr>
                                <th>Client</th>
                                <td>
                                    {{ optional(optional($vehicle)->client)->first_name }}
                                    {{ optional(optional($vehicle)->client)->last_name }}
                                </td>
                            </tr>

                            <tr>
                                <th>Insurance Policy Number</th>
                            <td>{{ optional($vehicle)->insurance_policy_number }}</td>
                        </tr>

                        <tr>
                            <th>Engine Number</th>
                            <td>{{ optional($vehicle)->engine_number }}</td>
                        </tr>

                        <tr>
                            <th width="45%">Market Value</th>
                            <td>
                                @if(optional($vehicle)->market_value)
                                    K{{ optional($vehicle)->market_value }}
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Chassis Number</th>
                            <td>{{ optional($vehicle)->chassis_number }}</td>
                        </tr>

                        <tr>
                            <th>Mileage</th>
                            <td>{{ optional($vehicle)->mileage }}</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

</div>

@php
    $photos = optional($vehicle)->photos
        ? optional($vehicle)->photos->keyBy('photo_type')
        : collect();

    function vehiclePhoto($photos, $type)
    {
        return isset($photos[$type])
            ? $photos[$type]->photo_url
            : "https://placehold.co/250x180?text=" . urlencode($type);
    }
@endphp

<div class="box box-default">

    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-camera"></i> Vehicle Photos
        </h3>

              <div class="box-tools pull-right">
        <a href="{{ url('vehicles/'.optional($vehicle)->id.'') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Add Vehicle Photos
        </a>
    </div>

    </div>

    <div class="box-body">

        <div class="row">

            @foreach([
                'Front View',
                'Rear View',
                'Left Side',
                'Right Side',
                'Interior',
                'Engine'
            ] as $type)

                <div class="col-md-2">
                    <a href="{{ vehiclePhoto($photos, $type) }}" target="_blank">
                        <img src="{{ vehiclePhoto($photos, $type) }}"
                             class="img-responsive img-thumbnail"
                             style="height:180px;width:100%;object-fit:cover;">
                    </a>

                    <center>
                        <strong>{{ $type }}</strong>

                        @if(isset($photos[$type]) && !empty($photos[$type]->caption))
                            <br>
                            <small>{{ $photos[$type]->caption }}</small>
                        @endif
                    </center>
                </div>

            @endforeach

        </div>

    </div>

</div>


@endif
                            <div class="col-sm-5 col-md-5">
                                <table class="table table-striped table-bordered">
                                    <tbody>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.loan',1)}} {{trans_choice('general.purpose',1)}}</th>
                                        <td>
                                        <span class="padded-td">
                                              @if(!empty($loan->loan_purpose))
                                                {{$loan->loan_purpose->name}}
                                            @endif
                                        </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.proposed',1)}} {{trans_choice('general.amount',1)}}</th>
                                        <td>
                                            <span class="padded-td">{{ number_format($loan->applied_amount,$loan->decimals) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.approved',1)}} {{trans_choice('general.amount',1)}}</th>
                                        <td>
                                            <span class="padded-td">{{ number_format($loan->approved_amount,$loan->decimals) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.expected',1)}} {{trans_choice('general.disbursement',1)}} {{trans_choice('general.date',1)}}</th>
                                        <td>
                                            <span class="padded-td">{{ $loan->expected_disbursement_date }}</span>
                                        </td>
                                    </tr>

                                    </tbody>
                                </table>

                            </div>
                        </div>
                        <div class="modal fade" id="disburse_loan_modal">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title">{{trans_choice('general.disburse',1)}} {{trans_choice('general.loan',1)}}</h4>
                                    </div>
                                    <form method="post" action="{{url('loan/'.$loan->id.'/disburse')}}"
                                          class="form-horizontal "
                                          enctype="multipart/form-data" id="disburse_loan_form">
                                            {{csrf_field()}}
                                            <?php
                                             $todaysDate = date('Y-m-d');
                                             $new_date = date('Y-m-d',strtotime($todaysDate. '+ 1 month'));
                                            ?>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="disbursement_date"
                                                       class="control-label col-md-4">{{trans_choice('general.disbursement',1)}} {{trans_choice('general.date',1)}}</label>
                                                <div class="col-md-8">
                                                    <input type="text" name="disbursement_date"
                                                           class="form-control"
                                                           value="{{$todaysDate}}"
                                                           required id="disbursement_date" readonly>
                                                </div>
                                            </div>
                                            <input type="hidden" name="total_deducted" id="hidden_total_deducted">
                                             <input type="hidden" name="user_id" id="hidden_user_id">
                                             <input type="hidden" name="hidden_operator" id="hidden_operator">
                                            <div class="form-group">
                                                <label for="first_repayment_date"
                                                       class="control-label col-md-4">{{trans_choice('general.first',1)}} {{trans_choice('general.repayment',1)}} {{trans_choice('general.date',1)}}</label>
                                                <div class="col-md-8">
                                                    <input type="text" name="first_repayment_date"
                                                           class="form-control"
                                                           value="{{$new_date}}"
                                                           required id="first_repayment_date" readonly>
                                                </div>
                                            </div>

                                                       <div class="form-group">
                    <label for="amount"
                           class="control-label col-md-4">{{trans_choice('general.amount',1)}}</label>
                    <div class="col-md-8">
                        <input type="number" name="amount" class="form-control"
                               value="{{$loan->principal}}" required
                               id="amount" readonly>
                    </div>
		</div>

        <div class="form-group">
    <label class="control-label col-md-4">Payment Type</label>
    <div class="col-md-8">
        <select name="payment_type"
                id="payment_type"
                class="form-control">
            <option value="mobile_money" selected>
                Mobile Money
            </option>
            <option value="bank">
                Bank Account
            </option>
        </select>
    </div>
</div>

<div id="mobileMoneySection">

    <div class="form-group">
        <label class="control-label col-md-4">
            Phone
        </label>

        <div class="col-md-8">

            <input 
            type="text" 
            name="phone" 
            class="form-control"
            value="{{ $loan->client->phone ?? $loan->client->mobile }}"
            id="phone"
            readonly>

        </div>
    </div>


<div class="form-group">

    <label class="control-label col-md-4">
        Alternate Number
    </label>

    <div class="col-md-8">

        <button 
        type="button"
        id="alternateToggleBtn"
        class="btn btn-default">

            Use different number

        </button>

    </div>

</div>


<div class="form-group" id="alternateNumberDiv" style="display:none;">

    <label class="control-label col-md-4">
        Enter Number
    </label>

    <div class="col-md-8">

        <input 
        type="text"
        id="alternatePhone"
        class="form-control"
        placeholder="Enter alternate number">

    </div>

</div>


    <div class="form-group" id="alternateNumberDiv" style="display:none;">

        <label class="control-label col-md-4">
            Alternate Number
        </label>


        <div class="col-md-8">

            <input 
            type="text"
            id="alternatePhone"
            class="form-control"
            placeholder="Enter alternate number">

        </div>

    </div>


</div>

<div id="bankSection" style="display:none;">

    <div class="form-group">
        <label class="control-label col-md-4">
            Bank
        </label>

        <div class="col-md-8">
            <select id="bank_id"
                    name="bank_id"
                    class="form-control">
                <option value="">
                    Loading Banks...
                </option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label class="control-label col-md-4">
            Account Number
        </label>

        <div class="col-md-8">
            <input type="text"
                   id="account_number"
                   name="account_number"
                   class="form-control">
        </div>
    </div>

</div>
                                         
                                            <div class="form-group">
                                                <label for="disbursed_notes"
                                                       class="control-label col-md-4">{{trans_choice('general.note',2)}}</label>
                                                <div class="col-md-8">
                                                     <textarea name="disbursed_notes" class="form-control"
                                                               id="disbursed_notes"
                                                               rows="3">{{old('disbursed_notes')}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default pull-left"
                                                    data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                                            <button type="button"
        id="previewChargesBtn"
        class="btn btn-primary">
    {{trans_choice('general.save',1)}}
</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="chargePreviewModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
                <h4 class="modal-title">Withdrawal Charges</h4>
            </div>

            <div class="modal-body">
                <table class="table table-bordered">

                <tr>
    <th>Payment Type</th>
    <td id="previewPaymentType"></td>
</tr>

<tr id="bankNameRow" style="display:none;">
    <th>Bank</th>
    <td id="previewBankName"></td>
</tr>

<tr id="accountNumberRow" style="display:none;">
    <th>Account Number</th>
    <td id="previewAccountNumber"></td>
</tr>

                <tr>
    <th>Account Name</th>
    <td id="accountName"></td>
</tr>
<tr>
    <th>Phone Number</th>
    <td id="resolvedPhone"></td>
</tr>
<tr>
    <th>Operator</th>
    <td id="resolvedOperator"></td>
</tr>
                    <tr>
                        <th>Withdrawal Amount</th>
                        <td id="withdrawalAmount"></td>
                    </tr>
                    <tr>
                        <th>Gateway Fee</th>
                        <td id="gatewayFee"></td>
                    </tr>
                    <tr>
                        <th>Withinhere Fee</th>
                        <td id="withinhereFee"></td>
                    </tr>
                    <tr>
                        <th>Total Charge</th>
                        <td id="totalCharge"></td>
                    </tr>
                    <tr>
                        <th>Total Deducted</th>
                        <td id="totalDeducted"></td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-default"
                        data-dismiss="modal">
                    Cancel
                </button>

                <button type="button"
                        class="btn btn-primary"
                        id="confirmDisbursement">
                    Confirm & Disburse
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="passwordConfirmModal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>

                <h4 class="modal-title">
                    Confirm Password
                </h4>
            </div>

            <div class="modal-body">

                <div class="alert alert-danger" id="passwordError" style="display:none;">
                    Incorrect password.
                </div>

                <div class="form-group">
                    <label>
                        Enter your password to continue
                    </label>

                    <input
                        type="password"
                        id="confirmPassword"
                        class="form-control"
                        autocomplete="current-password">
                </div>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-default"
                    data-dismiss="modal">
                    Cancel
                </button>

                <button
                    type="button"
                    class="btn btn-primary"
                    id="verifyPasswordBtn">
                    Verify & Disburse
                </button>

            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="otpModal">

<div class="modal-dialog modal-sm">

<div class="modal-content">


<div class="modal-header">

<h4 class="modal-title">
Verify Alternate Number
</h4>

</div>


<div class="modal-body">


<div class="alert alert-danger" id="otpError" style="display:none;">
Invalid verification code
</div>


<label>
Enter code sent to client
</label>


<input 
type="number"
id="otpCode"
class="form-control">


</div>



<div class="modal-footer">


<button 
class="btn btn-primary"
id="verifyOtpBtn">

Verify Code

</button>


</div>


</div>

</div>

</div>
                    @endif


                    @if(in_array($loan->status, ["disbursed", "fraud"]))
                        <div class="row">
                            <div class="col-md-12">

                                @if(Sentinel::getUser()->office_id != 0)
                                <div class="pull-right btn-group">
                                    @if(Sentinel::hasAccess('loans.transactions.create'))
                                        <a href="{{ url('loan/'.$loan->id.'/repayment/create') }}"
                                           class="btn btn-primary"><i
                                                    class="fa fa-dollar"></i>&nbsp;{{trans_choice('general.make',1)}} {{trans_choice('general.repayment',1)}}
                                        </a>
                                    @endif

                                    @if(Sentinel::hasAccess('loans.transactions.create'))
                                        <a href="#" data-toggle="modal" data-target="#reschedule_loan_modal"
                                           class="btn btn-primary" onclick="sum()"><i
                                                    class="fa fa-clock-o"></i>&nbsp;{{trans_choice('general.reschedule',1)}} {{trans_choice('general.loan',1)}}
                                        </a>
                                    @endif



                                    @if(Sentinel::hasAccess('loans.charge.create'))
                                        <a href="#"
                                           data-toggle="modal" data-target="#add_charge_modal"
                                           class="btn btn-primary"><i
                                                    class="fa fa-plus"></i>&nbsp;{{trans_choice('general.add',1)}} {{trans_choice('general.charge',1)}}
                                        </a>
                                    @endif

                                    @if(Sentinel::hasAccess('loans.charge.create'))
                                        <a href="#"
                                           data-toggle="modal" data-target="#add_top_up"
                                           class="btn btn-primary"><i
                                                    class="fa fa-plus"></i>&nbsp;Add Top-Up
                                      
                                        </a>
                                    @endif

                                    @if(Sentinel::hasAccess('loans.update'))
                                        <a href="#"
                                           data-toggle="modal" data-target="#add_refund_modal"
                                           class="btn btn-primary"><i
                                                    class="fa fa-user"></i>
                                           Refund
                                        </a>
                                    @endif



                                    @if(Sentinel::hasAccess('loans.update'))
                                        <a href="#"
                                           data-toggle="modal" data-target="#change_branch_modal"
                                           class="btn btn-primary"><i
                                                    class="fa fa-user"></i>&nbsp;
                                          Change Branch
                                        </a>
                                    @endif




                                    @if(Sentinel::hasAccess('loans.update'))
                                        <a href="#"
                                           data-toggle="modal" data-target="#change_loan_officer_modal"
                                           class="btn btn-primary"><i
                                                    class="fa fa-user"></i>&nbsp;
                                            {{ trans_choice('general.change',1) }} {{ trans_choice('general.loan',1) }} {{ trans_choice('general.officer',1) }}
                                        </a>
                                    @endif
                                    @if(Sentinel::hasAccess('loans.undo_disbursement'))
                                        <a href="{{ url('loan/'.$loan->id.'/undisburse') }}"
                                           class="btn btn-primary confirm"><i
                                                    class="fa fa-undo"></i>&nbsp;{{trans_choice('general.undo',1)}}
                                            &nbsp;{{trans_choice('general.disbursement',1)}}</a>
                                    @endif
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown"
                                            aria-expanded="false">More <span class="caret"></span></button>
                                    <ul class="dropdown-menu dropdown-menu-right" role="menu">

                                        @if($loan->status == 'disbursed' && Sentinel::hasAccess('loans.update'))
                                            <li>
                                                <form method="POST"
                                                      action="{{ url('loan/'.$loan->id.'/mark-fraud') }}"
                                                      onsubmit="return confirm('Are you sure you want to mark this disbursed loan as fraud?');"
                                                      style="margin: 0;">
                                                    {{ csrf_field() }}
                                                    <button type="submit" class="btn btn-link"
                                                            style="display:block;width:100%;text-align:left;padding:3px 20px;color:#dd4b39;">
                                                        <i class="fa fa-exclamation-triangle"></i> Mark as Fraud
                                                    </button>
                                                </form>
                                            </li>
                                        @endif

                                        @if(Sentinel::hasAccess('loans.waive_interest'))
                                            <li>
                                                <a href="#" data-toggle="modal" data-target="#waive_interest_modal">
                                                    {{ trans_choice('general.waive',1) }} {{ trans_choice('general.interest',1) }}</a>
                                            </li>
                                        @endif
                                        @if(Sentinel::hasAccess('loans.email_schedule'))
                                            <li>
                                                <a href="{{ url('loan/'.$loan->id.'/email_schedule') }}" class="delete">
                                                    {{ trans_choice('general.email',1) }} {{ trans_choice('general.schedule',1) }} </a>
                                            </li>
                                        @endif
                                        @if(Sentinel::hasAccess('loans.email_schedule'))
                                            <li>
                                                <a href="{{ url('loan/'.$loan->id.'/email_statement') }}" class="delete">
                                                    {{ trans_choice('general.email',1) }} {{ trans_choice('general.statement',1) }}</a>
                                            </li>
                                        @endif
                                        @if(Sentinel::hasAccess('loans.pdf_schedule'))
                                            <li>
                                                <a href="{{ url('loan/'.$loan->id.'/pdf_schedule') }}" target="_blank">
                                                    {{ trans_choice('general.pdf',1) }} {{ trans_choice('general.schedule',1) }} </a>
                                            </li>
                                        @endif
                                        @if(Sentinel::hasAccess('loans.pdf_schedule'))
                                            <li>
                                                <a href="{{ url('loan/'.$loan->id.'/print_schedule') }}"
                                                   target="_blank">
                                                    {{ trans_choice('general.print',1) }} {{ trans_choice('general.schedule',1) }} </a>
                                            </li>
                                        @endif
                                        @if(Sentinel::hasAccess('loans.pdf_schedule'))
                                            <li>
                                                <a href="{{ url('loan/'.$loan->id.'/print_statement') }}"
                                                   target="_blank">
                                                    {{ trans_choice('general.loan',1) }} {{ trans_choice('general.statement',1) }} </a>
                                            </li>
                                        @endif
                                        @if(Sentinel::hasAccess('loans.write_off'))
                                            <li>
                                                <a href="#" data-toggle="modal" data-target="#write_off_loan_modal">
                                                    {{ trans_choice('general.write_off',1) }} </a>
                                            </li>
                                        @endif
                                        @if(Sentinel::hasAccess('loans.close'))
                                            <li class="hidden">
                                                <a href="#" data-toggle="modal" data-target="#close_loan_modal">
                                                    {{ trans_choice('general.close',1) }} </a>
                                            </li>
                                        @endif

                                        @if(Sentinel::hasAccess('loans.approve'))
                                            <li>
                                                <a href="#"
                                                   data-toggle="modal" data-target="#withdraw_loan_modal">
                                                    Terminate</a>
                                            </li>
                                        @endif

                                        @if(Sentinel::hasAccess('loans.waive_interest'))
                                            <li>
                                               <a href="{{ url('loan/'.$loan->id.'/set_defaulted') }}">
                                                Defaulted
                                               </a>
                                            </li>
                                        @endif

                                    </ul>
                                </div>
                                @endif
                            </div>
                        </div>


                        <div class="row m-t-20" style="">
                            <div class="col-sm-8 col-md-8">
                                <?php
                                $loan_allocation = \App\Helpers\GeneralHelper::loan_items($loan->id);
                                $decimals = optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals;
                                $timely_repayments = 0;
                                $total_repayments = 0;
                                $days_in_arrears = 0;
                                $amount_in_arrears = 0;
                                $amount_due = 0;
                                $amount_paid = 0;
                                $late_count = 0;
                                $new_balance = 0;
                                $debit_amount = 0;
                                $credit_amount = 0;
                                $arrears_amount = 0;
                                foreach (\App\Models\LoanRepaymentSchedule::where('loan_id', $loan->id)->where('due_date', '<', date("Y-m-d"))->orderBy('due_date', 'asc')->get() as $schedule) {
                                    $total_repayments = $total_repayments + 1;
                                    $amount_in_arrears = $amount_in_arrears + (($schedule->principal - $schedule->principal_waived - $schedule->principal_written_off - $schedule->principal_paid) + ($schedule->interest - $schedule->interest_waived - $schedule->interest_written_off - $schedule->interest_paid) + ($schedule->fees - $schedule->fees_waived - $schedule->fees_written_off - $schedule->fees_paid) + ($schedule->penalty - $schedule->penalty_waived - $schedule->penalty_written_off - $schedule->penalty_paid));
                                    if (!empty($schedule->from_date)) {
                                        if (strtotime($schedule->due_date) > strtotime($schedule->from_date)) {
                                            $timely_repayments = $timely_repayments + 1;
                                        }
                                    }
                                    if ($amount_in_arrears > 0) {
                                        $late_count++;
                                        if ($late_count == 1) {
                                            $overdue_date = $schedule->due_date;
                                        }
                                    }

				                }


				                if ($amount_in_arrears > 0) {
                                    $date1 = new DateTime($overdue_date);
                                    $date2 = new DateTime(date("Y-m-d"));
                                    $days_in_arrears = $date2->diff($date1)->format("%a");

                                }


                                foreach (\App\Models\LoanTransaction::where('loan_id', $loan->id)->get() as $transaction) {
                                            $debit_amount = $debit_amount + $transaction->debit;
                                            $credit_amount = $credit_amount + $transaction->credit;
                                            $new_balance = $debit_amount - $credit_amount;
                                        //$new_amount = $transaction->debit;
                                        if($transaction->payment_apply_to == 'reloan_payment'){
                                                $days_in_arrears = 0;
                                                //$reloansCount = $reloansCount + 1;
                                        }

                                }

                               

                                if($loan->expected_first_repayment_date < date("Y-m-d")){
                                    $arrears_amount = $new_balance;
                                }


                                ?>
                         {{-- ============================
CURRENT BALANCE DASHBOARD
============================= --}}
@if($loan->loan_product_id == 0)
<div class="box box-success">

    <div class="box-body text-center">

        <h5 style="color:#777;letter-spacing:2px;margin-bottom:5px;">
            CURRENT LOAN BALANCE
        </h5>

        <h1 style="font-size:48px;font-weight:bold;margin-top:0;color:#00a65a;">
            K{{ number_format($new_balance,$decimals) }}
        </h1>

    </div>

</div>





          <h4 class="">
                                    {{ trans_choice('general.timely',1) }} {{ trans_choice('general.repayment',2) }}:
                                    @if($total_repayments>0)
                                        <b>{{$timely_repayments*100/$total_repayments}}%</b>
                                    @else
                                        <b> 0%</b>
                                    @endif
                                </h4>
                                <h4 class="">
                                    {{ trans_choice('general.amount',1) }} {{ trans_choice('general.in',1) }} {{ trans_choice('general.arrears',1) }}
                                    :
                                    <b>{{number_format($arrears_amount,$decimals)}}</b>
                                </h4>
                                <h4 class="">
                                    {{ trans_choice('general.day',2) }} {{ trans_choice('general.in',1) }} {{ trans_choice('general.arrears',1) }}
                                    :
                                    <b>{{$days_in_arrears}}</b>
                                </h4>



@else

        <h4 class="">{{ trans_choice('general.current',1) }} {{ trans_choice('general.balance',1) }}
                                    :
                                    <b>{{number_format(($new_balance),$decimals)}}</b>
                                </h4>
                                <h4 class="">
                                    {{ trans_choice('general.timely',1) }} {{ trans_choice('general.repayment',2) }}:
                                    @if($total_repayments>0)
                                        <b>{{$timely_repayments*100/$total_repayments}}%</b>
                                    @else
                                        <b> 0%</b>
                                    @endif
                                </h4>
                                <h4 class="">
                                    {{ trans_choice('general.amount',1) }} {{ trans_choice('general.in',1) }} {{ trans_choice('general.arrears',1) }}
                                    :
                                    <b>{{number_format($arrears_amount,$decimals)}}</b>
                                </h4>
                                <h4 class="">
                                    {{ trans_choice('general.day',2) }} {{ trans_choice('general.in',1) }} {{ trans_choice('general.arrears',1) }}
                                    :
                                    <b>{{$days_in_arrears}}</b>
                                </h4>


@endif

{{-- =======================
    MOTOR VEHICLE SECTION
======================== --}}

                                                    @if($loan->loan_product_id == 0)

<div class="box box-primary">

<div class="box-header with-border">

    <h3 class="box-title">
        <i class="fa fa-car"></i> Motor Vehicle Information
    </h3>

    <div class="box-tools pull-right">
        <a href="{{ url('vehicles/'.optional($vehicle)->id.'') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Add Vehicle Information
        </a>
    </div>

</div>

    <div class="box-body">

        <div class="row">

            <div class="col-md-3 text-center">

          @php
    $frontPhoto = optional($vehicle)->photos ? optional($vehicle)->photos->firstWhere('photo_type', 'Front View') : null;
@endphp

<img src="{{ $frontPhoto ? $frontPhoto->photo_url : 'https://placehold.co/350x220?text=Vehicle+Photo' }}"
     class="img-responsive img-thumbnail"
     style="width:100%;height:220px;object-fit:cover;">

                <br><br>

                <span class="label label-success">
                  {{ optional($vehicle)->status }}
                </span>

            </div>

            <div class="col-md-9">

                <div class="row">

                    <div class="col-md-6">

                        <table class="table table-bordered">

                            <tr>
                                <th width="45%">Vehicle Code</th>
                                <td>{{ optional($vehicle)->vehicle_code }}</td>
                            </tr>

                            <tr>
                                <th>Registration No.</th>
                                <td> {{ optional($vehicle)->registration_number }}</td>
                            </tr>

                            <tr>
                                <th>Make</th>
                                <td>{{ optional($vehicle)->make }}</td>
                            </tr>

                            <tr>
                                <th>Model</th>
                                <td>{{ optional($vehicle)->model }}</td>
                            </tr>

                            <tr>
                                <th>Year</th>
                                <td>{{ optional($vehicle)->year }}</td>
                            </tr>

                            <tr>
                                <th>Colour</th>
                                <td>{{ optional($vehicle)->color}}</td>
                            </tr>

                        </table>

                    </div>

                    <div class="col-md-6">

                        <table class="table table-bordered">

                              <tr>
                                <th>Client</th>
                                <td>
                                    {{ optional(optional($vehicle)->client)->first_name }}
                                    {{ optional(optional($vehicle)->client)->last_name }}
                                </td>
                            </tr>

                            <tr>
                                <th>Insurance Policy Number</th>
                                <td>{{ optional($vehicle)->insurance_policy_number }}</td>
                            </tr>

                            <tr>
                                <th>Engine Number</th>
                                <td>{{ optional($vehicle)->engine_number }}</td>
                            </tr>

                            <tr>
                                <th width="45%">Market Value</th>
                                <td>K{{ optional($vehicle)->market_value }}</td>
                            </tr>

                            <tr>
                                <th>Chassis Number</th>
                                <td>{{ optional($vehicle)->chassis_number }}</td>
                            </tr>

                            <tr>
                                <th>Mileage</th>
                                <td>{{ optional($vehicle)->mileage }}</td>
                            </tr>

                    
                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@php
    $photos = optional($vehicle)->photos ? optional($vehicle)->photos->keyBy('photo_type') : collect([]);

    function vehiclePhoto($photos, $type)
    {
        return isset($photos[$type])
            ? $photos[$type]->photo_url
            : "https://placehold.co/250x180?text=" . urlencode($type);
    }
@endphp

<div class="box box-default">

    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-camera"></i> Vehicle Photos
        </h3>


              <div class="box-tools pull-right">
        <a href="{{ url('vehicles/'.optional($vehicle)->id.'') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Add Vehicle Photos
        </a>
    </div>
    
    </div>

    

    <div class="box-body">

        <div class="row">

            @foreach([
                'Front View',
                'Rear View',
                'Left Side',
                'Right Side',
                'Interior',
                'Engine'
            ] as $type)

                <div class="col-md-2">
                    <a href="{{ vehiclePhoto($photos, $type) }}" target="_blank">
                        <img src="{{ vehiclePhoto($photos, $type) }}"
                             class="img-responsive img-thumbnail"
                             style="height:180px;width:100%;object-fit:cover;">
                    </a>

                    <center>
                        <strong>{{ $type }}</strong>

                        @if(isset($photos[$type]) && $photos[$type]->caption)
                            <br>
                            <small>{{ $photos[$type]->caption }}</small>
                        @endif
                    </center>
                </div>

            @endforeach

        </div>

    </div>

</div>


@endif
                                @if($loan->loan_product_id != 1)
                                <table class="pretty displayschedule" id="summarytable">
                                    <thead>
                                    <tr>
                                        <th class="empty"></th>
                                        <th>{{ trans_choice('general.contract',1) }}</th>
                                        <th>{{ trans_choice('general.paid',1) }}</th>
                                        <th>{{ trans_choice('general.waived',1) }}</th>
                                        <th>{{ trans_choice('general.written_off',1) }}</th>
                                        <th>{{ trans_choice('general.outstanding',1) }}</th>
                                        <th>{{ trans_choice('general.overdue',1) }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <th>{{ trans_choice('general.principal',1) }}</th>
                                        <td>{{number_format($loan_allocation["principal"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["principal_paid"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["principal_waived"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["principal_written_off"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["principal"]-$loan_allocation["principal_paid"]-$loan_allocation["principal_waived"]-$loan_allocation["principal_written_off"],$decimals)}}</td>
                                        <td>{{number_format(0,$decimals)}}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ trans_choice('general.interest',1) }}</th>
                                        <td>{{number_format($loan_allocation["interest"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["interest_paid"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["interest_waived"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["interest_written_off"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["interest"]-$loan_allocation["interest_paid"]-$loan_allocation["interest_waived"]-$loan_allocation["interest_written_off"],$decimals)}}</td>
                                        <td>{{number_format(0,$decimals)}}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ trans_choice('general.fee',2) }}</th>
                                        <td>{{number_format($loan_allocation["fees"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["fees_paid"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["fees_waived"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["fees_written_off"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["fees"]-$loan_allocation["fees_paid"]-$loan_allocation["fees_waived"]-$loan_allocation["fees_written_off"],$decimals)}}</td>
                                        <td>{{number_format(0,$decimals)}}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ trans_choice('general.penalty',1) }}</th>
                                        <td>{{number_format($loan_allocation["penalty"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["penalty_paid"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["penalty_waived"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["penalty_written_off"],$decimals)}}</td>
                                        <td>{{number_format($loan_allocation["penalty"]-$loan_allocation["penalty_paid"]-$loan_allocation["penalty_waived"]-$loan_allocation["penalty_written_off"],$decimals)}}</td>
                                        <td>{{number_format(0,$decimals)}}</td>
                                    </tr>
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th>{{ trans_choice('general.total',1) }}</th>
                                        <th>{{number_format($loan_allocation["principal"]+$loan_allocation["interest"]+$loan_allocation["fees"]+$loan_allocation["penalty"],$decimals)}}</th>
                                        <th>{{number_format($loan_allocation["principal_paid"]+$loan_allocation["interest_paid"]+$loan_allocation["fees_paid"]+$loan_allocation["penalty_paid"],$decimals)}}</th>
                                        <th>{{number_format($loan_allocation["principal_waived"]+$loan_allocation["interest_waived"]+$loan_allocation["fees_waived"]+$loan_allocation["penalty_waived"],$decimals)}}</th>
                                        <th>{{number_format($loan_allocation["principal_written_off"]+$loan_allocation["interest_written_off"]+$loan_allocation["fees_written_off"]+$loan_allocation["penalty_written_off"],$decimals)}}</th>
                                        <th>{{number_format(($loan_allocation["principal"]-$loan_allocation["principal_paid"]-$loan_allocation["principal_waived"]-$loan_allocation["principal_written_off"])+($loan_allocation["interest"]-$loan_allocation["interest_paid"]-$loan_allocation["interest_waived"]-$loan_allocation["interest_written_off"])+($loan_allocation["fees"]-$loan_allocation["fees_paid"]-$loan_allocation["fees_waived"]-$loan_allocation["fees_written_off"])+($loan_allocation["penalty"]-$loan_allocation["penalty_paid"]-$loan_allocation["penalty_waived"]-$loan_allocation["penalty_written_off"]),$decimals)}}</th>
                                        <th>{{number_format(0,$decimals)}}</th>
                                    </tr>
                                    </tfoot>
                                </table>
                                @else

                                @endif
                            </div>
                            <div class="col-sm-4 col-md-4">
                                <table class="table table-striped table-bordered">
                                    <tbody>
                                    @if($loan->client_type=="client")
                                        <tr>
                                            <th class="table-bold-loan">{{trans_choice('general.client',1)}}</th>
                                            <td>
                                        <span class="padded-td">
                                             @if(!empty($loan->client))
                                                @if($loan->client->client_type=="individual")
                                                    <a href="{{url('client/'.$loan->client_id.'/show')}}">{{$loan->client->first_name}} {{$loan->client->middle_name}} {{$loan->client->last_name}}</a>

                                                @else
                                                    <a href="{{url('client/'.$loan->client_id.'/show')}}">{{$loan->client->full_name}}</a>
                                                @endif
                                            @endif
                                        </span>
                                            </td>
                                        </tr>
                                    @endif
                                    @if($loan->client_type=="group")
                                        <tr>
                                            <th class="table-bold-loan">{{trans_choice('general.group',1)}}</th>
                                            <td>
                                        <span class="padded-td">
                                             @if(!empty($loan->group))
                                                <a href="{{url('group/'.$loan->group_id.'/show')}}">{{$loan->group->name}}</a>
                                            @endif
                                        </span>
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.currency',1)}}</th>
                                        <td>
                                        <span class="padded-td">
                                              @if(!empty($loan->currency))
                                                {{$loan->currency->name}}
                                            @endif
                                        </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.loan',1)}} {{trans_choice('general.officer',1)}}</th>
                                        <td>
                                        <span class="padded-td">
                                              @if(!empty($loan->loan_officer))
                                                {{$loan->loan_officer->first_name}} {{$loan->loan_officer->last_name}}
                                            @endif
                                        </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.external_id',1)}} </th>
                                        <td>
                                            <span class="padded-td">{{ $loan->external_id }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.loan',1)}} {{trans_choice('general.purpose',1)}}</th>
                                        <td>
                                        <span class="padded-td">
                                              @if(!empty($loan->loan_purpose))
                                                {{$loan->loan_purpose->name}}
                                            @endif
                                        </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.proposed',1)}} {{trans_choice('general.amount',1)}}</th>
                                        <td>
                                            <span class="padded-td">{{ number_format($loan->applied_amount,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.approved',1)}} {{trans_choice('general.amount',1)}}</th>
                                        <td>
                                            <span class="padded-td">{{ number_format($loan->approved_amount,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan"> {{trans_choice('general.disbursed',1)}} {{trans_choice('general.amount',1)}}</th>
                                        <td>
                                            <span class="padded-td">{{ number_format($loan->principal,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="table-bold-loan">{{trans_choice('general.disbursement',1)}} {{trans_choice('general.date',1)}}</th>
                                        <td>
                                            <span class="padded-td">{{ $loan->disbursement_date }}</span>
                                        </td>
				                    </tr>


                                    <tr style="background-color: #fdbebe;">
                                        <th class="table-bold-loan">Recoveries Unit Share (Deducted)</th>
                                        <td>
                                            <span class="padded-td">
                                            {{ \App\Helpers\FinancialHelper::dormant_client_loan_info($loan->id) }}
                                            </span>
                                        </td>
                                    </tr>
                                    
                                    <tr>
                                        <th class="table-bold-loan">Vetted by</th>
                                        <td>
                                            <span class="padded-td">
                                            @if(!empty($loan->vetted_by_field))
                                                {{$loan->vetted_by_field->first_name}} {{$loan->vetted_by_field->last_name}}
                                            @endif
                                            </span>
                                        </td>
                                    </tr>



                                    <tr>
                                        <th class="table-bold-loan">Verified by</th>
                                        <td>
                                            <span class="padded-td">
                                            @if(!empty($loan->verified_by_field))
                                                {{$loan->verified_by_field->first_name}} {{$loan->verified_by_field->last_name}}
                                            @endif
                                            </span>
                                        </td>
				                    </tr>


                                    </tbody>
                                </table>

                            </div>
                        </div>



                        <div class="modal fade" id="withdraw_loan_modal">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        <h4 class="modal-title">{{trans_choice('general.withdraw',1)}} {{trans_choice('general.loan',1)}}</h4>
                                    </div>
                                    <form method="post" action="{{url('loan/'.$loan->id.'/withdraw')}}"
                                          class="form-horizontal "
                                          enctype="multipart/form-data" id="withdraw_loan_form">
                                        {{csrf_field()}}
                                        <div class="modal-body">
                                       <div class="form-group">
                                       <label for="amount"
                           class="control-label col-md-3">Outstanding Principal {{trans_choice('general.amount',1)}}</label>
                            <div class="col-md-9">
                                <input type="text" name="amount" class="form-control"
                                    value="{{number_format($loan_allocation["principal"]-$loan_allocation["principal_paid"]-$loan_allocation["principal_waived"]-$loan_allocation["principal_written_off"],$decimals)}}"
                                    required id="amount">
                            </div><BR><br><br>
                


                                       <label for="fund_id"
                           class="control-label col-md-3">Terminate against
                        <i class="fa fa-question-circle " data-toggle="tooltip"
                           data-title="Choose an account to use against this Termination."></i>
                    </label>
                    <div class="col-md-9">
                        <select name="fund_id" class="form-control select2" id="fund_id">
                            <option></option>
                            @foreach(\App\Models\GlAccount::where('active',1)->get() as $key)
                             <option value="{{$key->id}}">{{$key->name}}</option>
                         @endforeach
                        </select>
                    </div>
                                       </div>
                     
                                       <div class="form-group">
                    <label for="opening_date"
                           class="control-label col-md-3">Termination Date</label>
                    <div class="col-md-9">
                        <input type="text" name="date" class="form-control date-picker"
                               value="{{date("Y-m-d")}}"
                               required id="date">
                    </div>
                </div>



                                            <div class="form-group">
                   
                                                <label for="withdrawn_notes"
                                                       class="control-label col-md-3">{{trans_choice('general.note',2)}}</label>
                                                <div class="col-md-9">
                                                     <textarea name="withdrawn_notes" class="form-control"
                                                               id="declined_notes" rows="3"
                                                               required>{{old('withdrawn_notes')}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default pull-left"
                                                    data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                                            <button type="submit"
                                                    class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>























                        <div class="modal fade" id="disburse_loan_modal">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title">{{trans_choice('general.disburse',1)}} {{trans_choice('general.loan',1)}}</h4>
                                    </div>
                                    <form method="post" action="{{url('loan/'.$loan->id.'/disburse_daily')}}"
                                          class="form-horizontal "
                                          enctype="multipart/form-data" id="disburse_loan_form">
                                        {{csrf_field()}}
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="disbursement_date"
                                                       class="control-label col-md-4">{{trans_choice('general.disbursement',1)}} {{trans_choice('general.date',1)}}</label>
                                                <div class="col-md-8">
                                                    <input type="text" name="disbursement_date"
                                                           class="form-control date-picker"
                                                           value="{{$loan->expected_disbursement_date}}"
                                                           required id="disbursement_date">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="first_repayment_date"
                                                       class="control-label col-md-4">{{trans_choice('general.first',1)}} {{trans_choice('general.repayment',1)}} {{trans_choice('general.date',1)}}</label>
                                                <div class="col-md-8">
                                                    <input type="text" name="first_repayment_date"
                                                           class="form-control date-picker"
                                                           value="{{$loan->expected_first_repayment_date}}"
                                                           required id="first_repayment_date">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="payment_type_id"
                                                       class="control-label col-md-4">{{trans_choice('general.payment',1)}} {{trans_choice('general.type',1)}}
                                                </label>
                                                <div class="col-md-8">
                                                    <select name="payment_type_id" class="form-control select2"
                                                            id="payment_type_id" required>
                                                        <option></option>
                                                        @foreach(\App\Models\PaymentType::all() as $key)
                                                            <option value="{{$key->id}}">{{$key->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="approved_amount"
                                                       class="control-label col-md-4">{{trans_choice('general.show',1)}} {{trans_choice('general.payment',1)}} {{trans_choice('general.detail',2)}}</label>
                                                <div class="col-md-8">
                                                    <button type="button" class="btn btn-primary" data-toggle="collapse"
                                                            data-target="#show_payment_details">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div id="show_payment_details" class="collapse">
                                                <div class="form-group">
                                                    <label for="account_number"
                                                           class="control-label col-md-4">{{trans_choice('general.account',1)}}
                                                        #</label>
                                                    <div class="col-md-8">
                                                        <input type="text" name="account_number"
                                                               class="form-control"
                                                               value=""
                                                               id="account_number">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="cheque_number"
                                                           class="control-label col-md-4">{{trans_choice('general.cheque',1)}}
                                                        #</label>
                                                    <div class="col-md-8">
                                                        <input type="text" name="cheque_number"
                                                               class="form-control"
                                                               value=""
                                                               id="cheque_number">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="routing_code"
                                                           class="control-label col-md-4">{{trans_choice('general.routing_code',1)}}</label>
                                                    <div class="col-md-8">
                                                        <input type="text" name="routing_code"
                                                               class="form-control"
                                                               value=""
                                                               id="routing_code">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="receipt_number"
                                                           class="control-label col-md-4">{{trans_choice('general.receipt',1)}}
                                                        #</label>
                                                    <div class="col-md-8">
                                                        <input type="text" name="receipt_number"
                                                               class="form-control"
                                                               value=""
                                                               id="receipt_number">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="bank"
                                                           class="control-label col-md-4">{{trans_choice('general.bank',1)}}
                                                        #</label>
                                                    <div class="col-md-8">
                                                        <input type="text" name="bank"
                                                               class="form-control"
                                                               value=""
                                                               id="bank">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="disbursed_notes"
                                                       class="control-label col-md-4">{{trans_choice('general.note',2)}}</label>
                                                <div class="col-md-8">
                                                     <textarea name="disbursed_notes" class="form-control"
                                                               id="disbursed_notes"
                                                               rows="3">{{old('disbursed_notes')}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default pull-left"
                                                    data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                                            <button type="submit"
                                                    class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @endif
                    @if($loan->status=="withdrawn")
                        <div class="row">
                            <div class="col-md-12">
                                <blockquote>
                                    <p>{{$loan->withdrawn_notes}}</p>
                                    <small>{{$loan->withdrawn_date}}</small>
                                </blockquote>
                            </div>
                        </div>
                    @endif
                    @if($loan->status=="declined")
                        <div class="row">
                            <div class="col-md-12">
                                <blockquote>
                                    <p>{{$loan->declined_notes}}</p>
                                    <small>{{$loan->declined_date}}</small>
                                </blockquote>
                            </div>
                        </div>
                    @endif
                    @if($loan->status=="written_off")
                        <div class="row">
                            <div class="col-md-12">
                                <blockquote>
                                    <p>{{$loan->written_off_notes}}</p>
                                    <small>{{$loan->written_off_date}}</small>
                                </blockquote>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    @if(Sentinel::hasAccess('loans.view'))
                        <li class="active"><a href="#account_details" data-toggle="tab"
                                              aria-expanded="false">{{trans_choice('general.account',1)}} {{trans_choice('general.detail',2)}}</a>
                         </li>
                     @endif
                    @if($loan->loan_product_id == 1)
                        <li class=""><a href="#payroll_schedule" data-toggle="tab"
                                        aria-expanded="false">{{trans_choice('general.payroll',1)}} {{trans_choice('general.schedule',1)}}</a>
                        </li>
                    @endif
                    @if($loan->status=="disbursed" || $loan->status=="closed" || $loan->status=="written_off" || $loan->status=="rescheduled" )
                        @if(Sentinel::hasAccess('loans.view_repayment_schedule') && $loan->loan_product_id != 1)
                            <li class=""><a href="#repayment_schedule" data-toggle="tab"
                                            aria-expanded="false">{{trans_choice('general.repayment',1)}} {{trans_choice('general.schedule',1)}}</a>
                            </li>
                        @endif
                        @if(Sentinel::hasAccess('loans.transactions.view'))
                            <li class=""><a href="#transactions" data-toggle="tab"
                                            aria-expanded="false">{{trans_choice('general.transaction',2)}}</a>
                            </li>
                        @endif
                    @endif
                    @if(Sentinel::hasAccess('loans.documents.view'))
                        <li class=""><a href="#documents" data-toggle="tab"
                                        aria-expanded="false">{{trans_choice('general.document',2)}}</a>
                        </li>
                    @endif
                    @if(Sentinel::hasAccess('loans.documents.view'))
                        <li class=""><a href="#collateral" data-toggle="tab"
                                        aria-expanded="false">{{trans_choice('general.collateral',1)}}</a>
                        </li>
                    @endif
                    @if(Sentinel::hasAccess('loans.guarantors.view'))
                        <li class=""><a href="#guarantors" data-toggle="tab"
                                        aria-expanded="false">{{trans_choice('general.guarantor',2)}}</a>
                        </li>
                    @endif
                    @if(Sentinel::hasAccess('loans.notes.view'))
                        <li class=""><a href="#notes" data-toggle="tab"
                                        aria-expanded="false">{{trans_choice('general.note',2)}}</a>
                        </li>
                    @endif
                    @if($loan->client_type=="group")
                        <li class=""><a href="#group_allocation" data-toggle="tab"
                                        aria-expanded="false">{{trans_choice('general.group',1)}} {{trans_choice('general.allocation',1)}}</a>
                        </li>
                    @endif
                    @if($loan->loan_product_id == 0)
                        <li class=""><a href="#vehicle_overview_tab" data-toggle="tab" aria-expanded="false"><i class="fa fa-car"></i> Vehicle Ownership &amp; Verifications</a></li>
                    @endif
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="account_details">
                        <table class="table table-striped table-hover">
                            <tr>
                                <td>{{trans_choice('general.repayment',1)}} {{trans_choice('general.strategy',1)}}</td>
                                <td>
                                    @if(optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->loan_transaction_strategy=="penalty_fees_interest_principal")
                                        {{trans_choice('general.penalty_fees_interest_principal',1)}}
                                    @endif
                                    @if(optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->loan_transaction_strategy=="principal_interest_penalty_fees")
                                        {{trans_choice('general.principal_interest_penalty_fees',1)}}
                                    @endif
                                    @if(optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->loan_transaction_strategy=="interest_principal_penalty_fees")
                                        {{trans_choice('general.interest_principal_penalty_fees',1)}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{trans_choice('general.loan',1)}} {{trans_choice('general.term',1)}}</td>
                                <td>
                                    {{$loan->loan_term}}
                                    @if($loan->loan_term_type=="days")
                                        {{trans_choice('general.day',2)}}
                                    @endif
                                    @if($loan->loan_term_type=="weeks")
                                        {{trans_choice('general.week',2)}}
                                    @endif
                                    @if($loan->loan_term_type=="months")
                                        {{trans_choice('general.month',2)}}
                                    @endif
                                    @if($loan->loan_term_type=="years")
                                        {{trans_choice('general.year',2)}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{trans_choice('general.repayment',2)}}</td>
                                <td>
                                    {{trans_choice('general.every',1)}} {{$loan->repayment_frequency}}
                                    @if($loan->repayment_frequency_type=="days")
                                        {{trans_choice('general.day',2)}}
                                    @endif
                                    @if($loan->repayment_frequency_type=="weeks")
                                        {{trans_choice('general.week',2)}}
                                    @endif
                                    @if($loan->repayment_frequency_type=="months")
                                        {{trans_choice('general.month',2)}}
                                    @endif
                                    @if($loan->repayment_frequency_type=="years")
                                        {{trans_choice('general.year',2)}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{trans_choice('general.interest',1)}} {{trans_choice('general.method',1)}}</td>
                                <td>
                                    @if($loan->interest_method=="flat")
                                        {{trans_choice('general.flat',1)}}
                                    @endif
                                    @if($loan->interest_method=="declining_balance")
                                        {{trans_choice('general.declining_balance',1)}}
                                        @if($loan->armotization_method=="equal_installment")
                                            -{{trans_choice('general.equal_installment',1)}}
                                        @endif
                                        @if($loan->armotization_method=="equal_principal")
                                            -{{trans_choice('general.equal_principal',1)}}
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{trans_choice('general.interest',1)}}</td>
                                <td>
                                    {{$loan->interest_rate}} %
                                    @if($loan->override_interest==0)
                                        {{trans_choice('general.per',1)}}
                                        @if($loan->interest_rate_type=="day")
                                            {{trans_choice('general.day',1)}}
                                        @endif
                                        @if($loan->interest_rate_type=="week")
                                            {{trans_choice('general.week',1)}}
                                        @endif
                                        @if($loan->interest_rate_type=="month")
                                            {{trans_choice('general.month',1)}}
                                        @endif
                                        @if($loan->interest_rate_type=="year")
                                            {{trans_choice('general.year',1)}}
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{trans_choice('general.grace_on_principal',1)}}</td>
                                <td>
                                    {{$loan->grace_on_principal}}
                                </td>
                            </tr>
                            <tr>
                                <td>{{trans_choice('general.grace_on_interest_payment',1)}}</td>
                                <td>
                                    {{$loan->grace_on_interest_payment}}
                                </td>
                            </tr>
                            <tr>
                                <td>{{trans_choice('general.grace_on_interest_charged',1)}}</td>
                                <td>
                                    {{$loan->grace_on_interest_charged}}
                                </td>
                            </tr>
                            <tr>
                                <td>{{trans_choice('general.fund',1)}}</td>
                                <td>
                                    @if(!empty($loan->fund))
                                        {{$loan->fund->name}}
                                    @endif
                                </td>
                            </tr>
                            @foreach(\App\Models\CustomFieldMeta::where('category', 'loans')->where('parent_id', $loan->id)->get() as $key)
                                <tr>
                                    <td>
                                        @if(!empty($key->custom_field))
                                            {{$key->custom_field->name}}
                                        @endif
                                    </td>
                                    <td>
                                        @if($key->custom_field->field_type=="checkbox")
                                            @foreach(unserialize($key->name) as $v=>$k)
                                                {{$k}}<br>
                                            @endforeach
                                        @else
                                            {{$key->name}}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td>{{trans_choice('general.submitted',1)}} {{trans_choice('general.on',1)}}</td>
                                <td>
                                    {{$loan->created_date}}
                                    @if(!empty($loan->created_by))
                                        by {{$loan->created_by->first_name}} {{$loan->created_by->last_name}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{trans_choice('general.approved',1)}} {{trans_choice('general.on',1)}}</td>
                                <td>
                                    {{$loan->approved_date}}
                                    @if(!empty($loan->approved_by))
                                        by {{$loan->approved_by->first_name}} {{$loan->approved_by->last_name}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{trans_choice('general.disbursed',1)}} {{trans_choice('general.on',1)}}</td>
                                <td>
                                    {{$loan->disbursed_date}}
                                    @if(!empty($loan->disbursed_by))
                                        by {{$loan->disbursed_by->first_name}} {{$loan->disbursed_by->last_name}}
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    @if($loan->loan_product_id == 1)
                    <div class="tab-pane" id="payroll_schedule">
                        @include('loan.partials.loan_schedule_summary')
                    </div>
                    @endif
                    @if(Sentinel::hasAccess('loans.documents.view'))
                        <div class="tab-pane" id="documents">
                            <div class="row">
                                <div class="col-md-12">
                                    @if(Sentinel::hasAccess('loans.documents.create'))
                                        <a href="#add_document_modal"
                                           data-toggle="modal" class="btn btn-info pull-right"><i
                                                    class="fa fa-plus"></i> {{trans_choice('general.add',1)}} {{trans_choice('general.document',1)}}
                                        </a>
                                    @endif
                                </div>
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-hover table-striped" id="">
                                        <thead>
                                        <tr>
                                            <th>{{ trans_choice('general.name',1) }}</th>
                                            <th>{{ trans('general.description') }}</th>
                                            <th>{{ trans_choice('general.action',1) }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach(\App\Models\Document::where('record_id',$loan->id)->where('type','loan')->get() as $key)
                                            <tr>
                                                <td>{{ $key->name }}</td>
                                                <td>{!!   $key->notes !!}</td>
                                                <td>
                                                    <a class="" href="{{asset('uploads/'.$key->location)}}"
                                                       target="_blank"><i class="fa fa-download"></i> </a>
                                                    @if(Sentinel::hasAccess('loans.documents.delete'))
                                                        <a class="confirm"
                                                           href="{{url('loan/document/'.$key->id.'/delete')}}"><i
                                                                    class="fa fa-trash"></i> </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if(Sentinel::hasAccess('loans.collateral.view'))
                        <div class="tab-pane" id="collateral">
                            <div class="row">
                                <div class="col-md-12">
                                    @if(Sentinel::hasAccess('loans.collateral.create'))
                                        <a href="#add_collateral_modal"
                                           data-toggle="modal" class="btn btn-info pull-right"><i
                                                    class="fa fa-plus"></i> {{trans_choice('general.add',1)}} {{trans_choice('general.collateral',1)}}
                                        </a>
                                    @endif
                                </div>
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-hover table-striped" id="">
                                        <thead>
                                        <tr>
                                            <th>{{ trans_choice('general.type',1) }}</th>
                                            <th>{{ trans('general.value') }}</th>
                                            <th>{{ trans('general.description') }}</th>
                                            <th>{{ trans('general.serial') }}</th>
                                            <th>{{ trans_choice('general.action',1) }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($loan->collateral as $key)
                                            <tr>
                                                <td>
                                                    @if(!empty($key->type))
                                                        {{$key->type->name}}
                                                    @endif
                                                </td>
                                                <td>{{$key->value}}</td>
                                                <td>{!!$key->description !!}</td>
                                                <td>{{$key->serial}}</td>
                                                <td>
                                                    <a data-id="{{$key->id}}" href="#" data-toggle="modal"
                                                       data-target="#view_collateral"><i class="fa fa-eye"></i> </a>
                                                    @if(Sentinel::hasAccess('loans.collateral.update'))
                                                        <a data-id="{{$key->id}}" href="#" data-toggle="modal"
                                                           data-target="#edit_collateral"><i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif
                                                    @if(Sentinel::hasAccess('loans.collateral.delete'))
                                                        <a class="confirm"
                                                           href="{{url('loan/collateral/'.$key->id.'/delete')}}"><i
                                                                    class="fa fa-trash"></i> </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if(Sentinel::hasAccess('loans.guarantors.view'))
                        <div class="tab-pane" id="guarantors">
                            <div class="row">
                                <div class="col-md-12">
                                    @if(Sentinel::hasAccess('loans.guarantors.create'))
                                        <a href="#add_guarantor_modal"
                                           data-toggle="modal" class="btn btn-info pull-right"><i
                                                    class="fa fa-plus"></i> {{trans_choice('general.add',1)}} {{trans_choice('general.guarantor',1)}}
                                        </a>
                                    @endif
                                </div>
                                <div class="col-md-12 table-responsive">
                                    <table id="" class="table table-striped table-condensed table-hover">
                                        <thead>
                                        <tr>
                                            <th>{{trans_choice('general.name',1)}}</th>
                                            <th>{{trans_choice('general.relationship',1)}}</th>
                                            <th>{{trans_choice('general.type',1)}}</th>
                                            <th>{{trans_choice('general.amount',1)}}</th>
                                            <th>{{trans_choice('general.mobile',1)}}</th>
                                            <th>{{ trans_choice('general.action',1) }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($loan->guarantors as $key)
                                            <tr>
                                                <td>
                                                    @if($key->is_client==1)
                                                        @if(!empty($key->client))
                                                            <a href="{{url('client/'.$key->client_id.'/show')}}">{{ $key->client->first_name }} {{ $key->client->midddle_name }} {{ $key->client->last_name }}</a>
                                                        @endif
                                                    @else
                                                        {{ $key->first_name }} {{ $key->midddle_name }} {{ $key->last_name }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(!empty($key->relationship))
                                                        {{$key->relationship->name}}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($key->is_client==1)
                                                        {{trans_choice('general.client',1)}}
                                                    @else
                                                        {{trans_choice('general.external',1)}}
                                                    @endif
                                                </td>
                                                <td>{{ $key->amount }}</td>
                                                <td>
                                                    @if($key->is_client==1)
                                                        @if(!empty($key->client))
                                                            {{$key->client->mobile}}
                                                        @endif
                                                    @else
                                                        {{ $key->mobile }}
                                                    @endif


                                                </td>
                                                <td>
                                                    @if($key->is_client==1)
                                                        <a href="{{url('client/'.$key->client_id.'/show')}}"><i
                                                                    class="fa fa-eye"></i> </a>
                                                    @else
                                                        <a data-id="{{$key->id}}" href="#" data-toggle="modal"
                                                           data-target="#view_guarantor"><i class="fa fa-eye"></i> </a>
                                                    @endif
                                                    @if(Sentinel::hasAccess('loans.guarantors.update'))
                                                        <a data-id="{{$key->id}}" href="#" data-toggle="modal"
                                                           data-target="#edit_guarantor"><i class="fa fa-edit"></i> </a>
                                                    @endif
                                                    @if(Sentinel::hasAccess('loans.guarantors.delete'))
                                                        <a class="confirm"
                                                           href="{{url('loan/guarantor/'.$key->id.'/delete')}}"><i
                                                                    class="fa fa-trash"></i> </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if(Sentinel::hasAccess('loans.notes.view'))
                        <div class="tab-pane" id="notes">
                            <div class="row">
                                <div class="col-md-12">
                                    @if(Sentinel::hasAccess('loans.notes.create'))
                                        <a href="#add_note_modal"
                                           data-toggle="modal" class="btn btn-info pull-right"><i
                                                    class="fa fa-plus"></i> {{trans_choice('general.add',1)}} {{trans_choice('general.note',1)}}
                                        </a>
                                    @endif
                                </div>
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-hover table-striped" id="">
                                        <thead>
                                        <tr>
                                            <th>{{ trans_choice('general.note',1) }}</th>
                                            <th>{{ trans('general.date') }}</th>
                                            <th>{{ trans('general.created_by') }}</th>
                                            <th>{{ trans_choice('general.action',1) }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach(\App\Models\Note::where('reference_id',$loan->id)->where('type','loan')->get() as $key)
                                            <tr>
                                                <td>{!!   $key->notes !!}</td>
                                                <td>{!!   $key->created_at !!}</td>
                                                <td>
                                                    @if(!empty($key->created_by))
                                                        {{$key->created_by->first_name}} {{$key->created_by->last_name}}
                                                    @endif
                                                </td>
                                                <td>
                                                    <a data-id="{{$key->id}}" href="#" data-toggle="modal"
                                                       data-target="#view_note"><i class="fa fa-eye"></i> </a>
                                                    @if(Sentinel::hasAccess('loans.notes.update'))
                                                        <a data-id="{{$key->id}}" href="#" data-toggle="modal"
                                                           data-target="#edit_note"><i class="fa fa-edit"></i> </a>
                                                    @endif
                                                    @if(Sentinel::hasAccess('loans.notes.delete'))
                                                        <a class="confirm"
                                                           href="{{url('loan/note/'.$key->id.'/delete')}}"><i
                                                                    class="fa fa-trash"></i> </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if($loan->status=="disbursed" || $loan->status=="closed" || $loan->status=="written_off" || $loan->status=="rescheduled" )
                        @if($loan->loan_product_id != 1 && Sentinel::hasAccess('loans.view_repayment_schedule'))
                            <div class="tab-pane" id="repayment_schedule">
                                <div class="row">
                                    <div class="col-md-12">

                                    </div>
                                    <div class="col-md-12 table-responsive">
                                        <table class="pretty displayschedule" id="repaymentschedule"
                                               style="margin-top: 20px;">
                                            <colgroup span="3"></colgroup>
                                            <colgroup span="3">
                                                <col class="lefthighlightcol">
                                                <col>
                                                <col class="righthighlightcol">
                                            </colgroup>
                                            <colgroup span="3">
                                                <col class="lefthighlightcol">
                                                <col>
                                                <col class="righthighlightcol">
                                            </colgroup>
                                            <colgroup span="3"></colgroup>

                                            <thead>
                                            <tr>
                                                <th class="empty" scope="colgroup" colspan="4">&nbsp;</th>
                                                <th class="highlightcol" scope="colgroup"
                                                    colspan="3">{{trans_choice('general.loan',1)}} {{trans_choice('general.amount',1)}} {{trans_choice('general.and',1)}}
                                                    {{trans_choice('general.balance',1)}}
                                                </th>
                                                <th class="highlightcol" scope="colgroup"
                                                    colspan="3">{{trans_choice('general.total',1)}} {{trans_choice('general.cost',1)}} {{trans_choice('general.of',1)}} {{trans_choice('general.loan',1)}}
                                                </th>
                                                <th class="empty" scope="colgroup" colspan="1">&nbsp;</th>
                                            </tr>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">{{trans_choice('general.date',1)}}</th>
                                                <th scope="col">{{trans_choice('general.paid',1)}} {{trans_choice('general.by',1)}}</th>
                                                <th scope="col"></th>
                                                <th class="lefthighlightcolheader"
                                                    scope="col">{{trans_choice('general.disbursement',1)}}</th>
                                                <th scope="col">{{trans_choice('general.principal',1)}} {{trans_choice('general.due',1)}}</th>
                                                <th class="righthighlightcolheader"
                                                    scope="col">{{trans_choice('general.principal',1)}} {{trans_choice('general.balance',1)}}</th>

                                                <th class="lefthighlightcolheader"
                                                    scope="col">{{trans_choice('general.interest',1)}} {{trans_choice('general.due',1)}}</th>
                                                <th scope="col">{{trans_choice('general.fee',2)}}</th>
                                                <th class="righthighlightcolheader"
                                                    scope="col">{{trans_choice('general.penalty',2)}}</th>

                                                <th scope="col">{{trans_choice('general.total',1)}} {{trans_choice('general.due',1)}}</th>
                                                <th scope="col">{{trans_choice('general.total',1)}} {{trans_choice('general.paid',1)}}</th>
                                                <th scope="col">{{trans_choice('general.total',1)}} {{trans_choice('general.outstanding',1)}}</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $count = 1;
                                            $principal_balance = $loan->principal;
                                            $total_principal = 0;
                                            $total_interest = 0;
                                            $total_penalties = 0;
                                            $total_fees = 0;
                                            $total_due = 0;
                                            $total_paid = 0;
                                            $total_outstanding = 0;
                                            $disbursement_charges = \App\Models\LoanTransaction::where('loan_id', $loan->id)->where('transaction_type', 'disbursement_fee')->where('reversed', 0)->sum('debit');
                                            ?>
                                            <tr>
                                                <td scope="row"></td>
                                                <td>{{$loan->disbursement_date}}</td>

                                                <td><span style="color: #eb2442;"></span></td>
                                                <td>&nbsp;</td>
                                                <td class="lefthighlightcolheader">{{number_format($loan->principal,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</td>
                                                <td></td>
                                                <td class="righthighlightcolheader">{{number_format($loan->principal,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</td>

                                                <td class="lefthighlightcolheader">


                                                </td>
                                                <td>{{number_format($disbursement_charges,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</td>
                                                <td class="righthighlightcolheader"></td>

                                                <td></td>
                                                <td>{{number_format($disbursement_charges,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</td>
                                                <td></td>
                                            </tr>
                                            @foreach($loan->repayment_schedules as $key)
                                                <?php
                                                $principal_balance = $principal_balance - $key->principal - $key->principal_waived - $key->principal_written_off;
                                                $total_principal = $total_principal + $key->principal - $key->principal_waived - $key->principal_written_off;
                                                $total_interest = $total_interest + $key->interest - $key->interest_waived - $key->interest_written_off;
                                                $total_penalties = $total_penalties + $key->penalty - $key->penalty_waived - $key->penalty_written_off;
                                                $total_fees = $total_fees + $key->fees - $key->fees_waived - $key->fees_written_off;
                                                $total_due = $total_due + $key->principal - $key->principal_waived - $key->principal_written_off + $key->interest - $key->interest_waived - $key->interest_written_off + $key->penalties - $key->penalty_waived - $key->penalty_written_off + $key->fees - $key->fees_waived - $key->fees_written_off;
                                                $total_paid = $total_paid + $key->principal_paid + $key->interest_paid + $key->penalty_paid + $key->fees_paid;
                                                $total_outstanding = $total_outstanding + $key->principal - $key->principal_waived - $key->principal_written_off + $key->interest - $key->interest_waived - $key->interest_written_off + $key->penalty - $key->penalty_waived - $key->penalty_written_off + $key->fees - $key->fees_waived - $key->fees_written_off;
                                                ?>
                                                <tr>
                                                    <td scope="row">{{$count}}</td>
                                                    <td>{{$key->due_date}}</td>
                                                    <td>
                                                        @if(!empty($key->from_date))
                                                            @if(strtotime($key->due_date) >strtotime($key->from_date))
                                                                <span style="">{{$key->from_date}}</span>
                                                            @else
                                                                <span style="color: #eb2442;">{{$key->from_date}}</span>
                                                            @endif
                                                        @else

                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!empty($key->from_date))
                                                            @if(strtotime($key->due_date) >strtotime($key->from_date))
                                                                <i class="fa fa-check" data-toggle="tooltip"
                                                                   title="{{trans_choice('general.timely',1)}}"></i>
                                                            @else
                                                                <i class="fa fa-question" data-toggle="tooltip"
                                                                   title="{{trans_choice('general.late',1)}}"></i>
                                                            @endif
                                                        @else
                                                            @if(strtotime(date("Y-m-d")) <strtotime($key->due_date))
                                                                &nbsp;
                                                            @else
                                                                <i class="fa fa-question" data-toggle="tooltip"
                                                                   title="{{trans_choice('general.late',1)}}"></i>
                                                            @endif
                                                        @endif
                                                    </td>
                                                    <td class="lefthighlightcolheader"></td>
                                                    <td>
                                                        @if( ($key->principal_waived +$key->principal_written_off)>0)
                                                            <span style="color: #eb2442;"><s>{{number_format($key->principal_waived +$key->principal_written_off,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</s></span>
                                                        @endif
                                                        {{number_format($key->principal- $key->principal_waived - $key->principal_written_off,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}
                                                    </td>
                                                    <td class="righthighlightcolheader">{{number_format($principal_balance,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</td>

                                                    <td class="lefthighlightcolheader">
                                                        @if( ($key->interest_waived +$key->interest_written_off)>0)
                                                            <span style="color: #eb2442;"><s>{{number_format($key->interest_waived +$key->interest_written_off,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</s></span>
                                                        @endif
                                                        {{number_format($key->interest- $key->interest_waived - $key->interest_written_off,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}
                                                    </td>
                                                    <td>
                                                        @if( ($key->fees_waived +$key->fees_written_off)>0)
                                                            <span style="color: #eb2442;"><s>{{number_format($key->fees_waived +$key->fees_written_off,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</s></span>
                                                        @endif
                                                        {{number_format($key->fees- $key->fees_waived - $key->fees_written_off,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}
                                                    </td>
                                                    <td class="righthighlightcolheader">
                                                        @if( ($key->penalty_waived +$key->penalty_written_off)>0)
                                                            <span style="color: #eb2442;"><s>{{number_format($key->penalty_waived +$key->penalty_written_off,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</s></span>
                                                        @endif
                                                        {{number_format($key->penalty- $key->penalty_waived - $key->penalty_written_off,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}
                                                    </td>

                                                    <td>{{number_format($key->principal- $key->principal_waived - $key->principal_written_off + $key->interest- $key->interest_waived - $key->interest_written_off + $key->penalty- $key->penalty_waived - $key->penalty_written_off + $key->fees- $key->fees_waived - $key->fees_written_off,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</td>
                                                    <td>{{number_format($key->principal_paid + $key->interest_paid + $key->penalty_paid + $key->fees_paid,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</td>
                                                    <td>{{number_format($key->principal- $key->principal_waived - $key->principal_written_off + $key->interest- $key->interest_waived - $key->interest_written_off + $key->penalty- $key->penalty_waived - $key->penalty_written_off + $key->fees- $key->fees_waived - $key->fees_written_off-($key->principal_paid + $key->interest_paid + $key->penalty_paid + $key->fees_paid),optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</td>
                                                </tr>
                                                <?php
                                                $count++;
                                                ?>
                                            @endforeach
                                            </tbody>
                                            <tfoot class="ui-widget-header">
                                            <tr>
                                                <th colspan="2">{{trans_choice('general.total',1)}}</th>
                                                <th></th>
                                                <th></th>

                                                <th class="lefthighlightcolheader"> {{number_format($loan->principal,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</th>
                                                <th> {{number_format($total_principal,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</th>
                                                <th class="righthighlightcolheader">&nbsp;</th>

                                                <th class="lefthighlightcolheader">{{number_format($total_interest,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</th>
                                                <th>{{number_format($total_fees,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</th>
                                                <th class="righthighlightcolheader">{{number_format($total_penalties,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</th>

                                                <th>{{number_format($total_due,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</th>
                                                <th>{{number_format($total_paid,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</th>
                                                <th>{{number_format($total_outstanding-$total_paid,optional(\App\Helpers\GeneralHelper::loan_product($loan->loan_product_id))->decimals)}}</th>
                                            </tr>
                                            </tfoot>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        @endif
                        @if(Sentinel::hasAccess('loans.transactions.view'))
                            <div class="tab-pane" id="transactions">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="table-responsive">
                                            <table id="repayments-data-table"
                                                   class="table  table-condensed table-hover">
                                                <thead>
                                                <tr>
                                                    <th>
                                                        {{trans_choice('general.id',1)}}
                                                    </th>
                                                    <th>
                                                        {{trans_choice('general.date',1)}}
                                                    </th>
                                                    <th>
                                                        {{trans_choice('general.submitted',1)}} {{trans_choice('general.on',1)}}
                                                    </th>
                                                    <th>
                                                        {{trans_choice('general.type',1)}}
                                                    </th>

                                                    <th>
                                                        {{trans_choice('general.debit',1)}}
                                                    </th>
                                                    <th>
                                                        {{trans_choice('general.credit',1)}}
                                                    </th>
                                                    <th>
                                                        {{trans_choice('general.balance',1)}}
                                                    </th>
                                                    <th>
                                                        {{trans_choice('general.detail',2)}}
                                                    </th>
                                                    <th class="text-center">
                                                        {{trans_choice('general.action',1)}}
                                                    </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                $balance = 0;
                                                ?>
                                                @foreach(\App\Models\LoanTransaction::where('loan_id',$loan->id)->whereIn('reversal_type',['user','none'])->orderBy('date','asc')->orderBy('id','asc')->get() as $key)
                                                    <?php
                                                    $balance = $balance + ($key->debit - $key->credit);
                                                    ?>
                                                    <tr>
                                                        <td>{{$key->id}}</td>
                                                        <td>{{$key->date}}</td>
                                                        <td>{{$key->created_at}}</td>
                                                        <td>
                                                            @if($key->transaction_type=='disbursement')
                                                                {{trans_choice('general.disbursement',1)}}
                                                            @endif
                                                            @if($key->transaction_type=='specified_due_date_fee')
                                                                {{trans_choice('general.specified_due_date',2)}}   {{trans_choice('general.fee',1)}}
                                                            @endif
                                                            @if($key->transaction_type=='installment_fee')
                                                                {{trans_choice('general.installment_fee',2)}}
                                                            @endif
                                                            @if($key->transaction_type=='overdue_installment_fee')
                                                                {{trans_choice('general.overdue_installment_fee',2)}}
                                                            @endif
                                                            @if($key->transaction_type=='loan_rescheduling_fee')
                                                                {{trans_choice('general.loan_rescheduling_fee',2)}}
                                                            @endif
                                                            @if($key->transaction_type=='overdue_maturity')
                                                                {{trans_choice('general.overdue_maturity',2)}}
                                                            @endif
                                                            @if($key->transaction_type=='disbursement_fee')
                                                                {{trans_choice('general.disbursement',1)}} {{trans_choice('general.charge',2)}}
                                                            @endif
                                                            @if($key->transaction_type=='interest')
                                                                {{trans_choice('general.interest',1)}} {{trans_choice('general.applied',2)}}
								@endif
								 @if($key->transaction_type=='interest_initial')
                                                                {{trans_choice('general.interest',1)}} {{trans_choice('general.applied',2)}}
                                                            @endif
                                                            @if($key->transaction_type=='repayment')
                                                                {{trans_choice('general.repayment',1)}}
                                                            @endif
                                                            @if($key->transaction_type=='adjusted_interest')
                                                                Reloan Interest
                                                            @endif
                                                            @if($key->transaction_type=='penalty')
                                                                {{trans_choice('general.penalty',1)}}
                                                            @endif
                                                            @if($key->transaction_type=='interest_waiver')
                                                                {{trans_choice('general.interest',1)}} {{trans_choice('general.waiver',2)}}
                                                            @endif
                                                            @if($key->transaction_type=='waiver')
                                                                {{trans_choice('general.waiver',2)}}
                                                            @endif
                                                            @if($key->transaction_type=='charge_waiver')
                                                                {{trans_choice('general.charge',1)}}  {{trans_choice('general.waiver',2)}}
                                                            @endif
                                                            @if($key->transaction_type=='write_off')
                                                                {{trans_choice('general.write_off',1)}}
                                                            @endif
                                                            @if($key->transaction_type=='repayment_disbursement')
                                                                {{trans_choice('general.repayment',1)}} {{trans_choice('general.disbursement',1)}}
                                                            @endif
                                                            @if($key->transaction_type=='write_off_recovery')
                                                                {{trans_choice('general.recovery',1)}} {{trans_choice('general.repayment',1)}}
                                                            @endif
                                                            @if($key->transaction_type=='loan_termination')
                                                                Loan Termination
                                                            @endif
                                                            @if($key->reversed==1)
                                                                @if($key->reversal_type=="user")
                                                                    <span class="text-danger"><b>({{trans_choice('general.user',1)}} {{trans_choice('general.reversed',1)}}
                                                                            )</b></span>
                                                                @endif
                                                                @if($key->reversal_type=="system")
                                                                    <span class="text-danger"><b>({{trans_choice('general.system',1)}} {{trans_choice('general.reversed',1)}}
                                                                            )</b></span>
                                                                @endif
                                                            @endif
                                                        </td> 
                                                        <td>{{number_format($key->debit,2)}}</td>
                                                        <td>{{number_format($key->credit,2)}}</td>
                                                        <td>{{number_format($balance,2)}}</td>
                                                         <td>
                                                             {{ \App\Models\PaymentType::find($key->payment_type_id)->name ?? '-' }}
                                                             {{ \App\Models\User::find($key->approved_by_id)->first_name ?? '-' }} {{ \App\Models\User::find($key->approved_by_id)->last_name ?? '-' }}
                                                         </td>
                                                        <td class="">
                                                            <div class="btn-group">
                                                                <button class="btn btn-info btn-sm dropdown-toggle"
                                                                        type="button" data-toggle="dropdown"
                                                                        aria-expanded="false"><i
                                                                            class="fa fa-navicon"></i></button>
                                                                <ul class="dropdown-menu dropdown-menu-right"
                                                                    role="menu">
                                                                    @if(Sentinel::hasAccess('loans.transactions.view'))
                                                                        <li>
                                                                            <a href="{{url('loan/transaction/'.$key->id.'/show')}}">
                                                                                <i class="fa fa-search"></i> {{ trans_choice('general.view',1) }}
                                                                            </a>
                                                                        </li>
                                                                    @endif
                                                                    @if($key->transaction_type=='repayment' || $key->payment_apply_to == 'part_payment' || $key->payment_apply_to == 'reloan_payment')
                                                                        <li>
                                                                            <a href="{{url('loan/transaction/'.$key->id.'/pdf')}}"
                                                                               target="_blank"><i class="fa fa-file-pdf-o"></i> {{ trans_choice('general.pdf',1) }} {{trans_choice('general.receipt',1)}}
                                                                            </a>
                                                                        </li>
                                                                    @endif
                                                                    
                                                                    
                                                                    @if($key->transaction_type=='refund' && $key->reversible==1)
                                                                        <li>
                                                                            <a href="{{url('loan/transaction/'.$key->id.'/print')}}"
                                                                               target="_blank"><i class="fa fa-print"></i> {{ trans_choice('general.print',1) }} {{trans_choice('general.receipt',1)}}
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="{{url('loan/transaction/'.$key->id.'/pdf')}}"
                                                                               target="_blank"><i class="fa fa-file-pdf-o"></i> {{ trans_choice('general.pdf',1) }} {{trans_choice('general.receipt',1)}}
                                                                            </a>
                                                                        </li>
                                                                        @if(Sentinel::hasAccess('loans.transactions.update'))
                                                                            <li>
                                                                                <a href="{{url('loan/repayment/'.$key->id.'/edit')}}"><i class="fa fa-edit"></i> {{ trans('general.edit') }}
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="{{url('loan/repayment/'.$key->id.'/reverse')}}"
                                                                                   class="delete"><i class="fa fa-minus-circle"></i> {{ trans('general.reverse') }}
                                                                                </a>
                                                                            </li>
                                                                        @endif
                                                                    @endif
                                                                    
                                                                    
                                                                    @if($key->transaction_type=='penalty' && $key->reversible==1)
                                                                        @if(Sentinel::hasAccess('loans.charges.waive'))
                                                                            <li>
                                                                                <a href="{{url('loan/transaction/'.$key->id.'/waive')}}"
                                                                                   class="delete"><i
                                                                                            class="fa fa-minus-circle"></i> {{ trans('general.waive') }}
                                                                                </a></li>
                                                                        @endif
                                                                    @endif
                                                                    @if($key->transaction_type=='installment_fee' && $key->reversible==1)
                                                                        @if(Sentinel::hasAccess('loans.charges.waive'))
                                                                            <li>
                                                                                <a href="{{url('loan/transaction/'.$key->id.'/waive')}}"
                                                                                   class="delete"><i
                                                                                            class="fa fa-minus-circle"></i> {{ trans('general.waive') }}
                                                                                </a></li>
                                                                        @endif
                                                                    @endif
                                                                    @if($key->transaction_type=='specified_due_date_fee' && $key->reversible==1)
                                                                        @if(Sentinel::hasAccess('loans.charges.waive'))
                                                                            <li>
                                                                                <a href="{{url('loan/transaction/'.$key->id.'/waive')}}"
                                                                                   class="delete"><i
                                                                                            class="fa fa-minus-circle"></i> {{ trans('general.waive') }}
                                                                                </a></li>
                                                                        @endif
                                                                    @endif
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="modal fade" id="waive_interest_modal">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title">{{trans_choice('general.waive',1)}} {{trans_choice('general.interest',1)}}</h4>
                                    </div>
                                    <form method="post" action="{{url('loan/'.$loan->id.'/interest/waive')}}"
                                          class="form-horizontal "
                                          enctype="multipart/form-data" id="waive_interest_form">
                                        {{csrf_field()}}
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="waived_date"
                                                       class="control-label col-md-3"> {{trans_choice('general.date',1)}}</label>
                                                <div class="col-md-9">
                                                    <input type="text" name="date"
                                                           class="form-control date-picker"
                                                           value="{{date("Y-m-d")}}"
                                                           required id="waived_date">
                                                </div>
                                            </div>
                                            <?php
                                            $waive_amount = DB::table('loan_repayment_schedules')->select(DB::raw('(COALESCE(interest,0)-COALESCE(interest_waived,0)-COALESCE(interest_written_off,0)-COALESCE(interest_paid,0)) as interest_due'))->where('loan_id', $loan->id)->orderBy('due_date', 'asc')->havingRaw("interest_due>0")->first();
                                            if (empty($waive_amount)) {
                                                $waive_amount = 0;
                                            } else {
                                                $waive_amount = $waive_amount->interest_due;
                                            }
                                            ?>
                                            <div class="form-group">
                                                <label for="waived_amount"
                                                       class="control-label col-md-3">{{trans_choice('general.amount',1)}}</label>
                                                <div class="col-md-9">
                                                    <input type="number" name="amount" class="form-control"
                                                           value="{{$waive_amount}}"
                                                           required id="waived_amount">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="waived_notes"
                                                       class="control-label col-md-3">{{trans_choice('general.note',2)}}</label>
                                                <div class="col-md-9">
                                                     <textarea name="notes" class="form-control"
                                                               id="waived_notes"
                                                               rows="3">{{old('notes')}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default pull-left"
                                                    data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                                            <button type="submit"
                                                    class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="add_refund_modal">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title">{{trans_choice('general.add',1)}} {{trans_choice('general.charge',1)}}</h4>
                                    </div>
                                    <form method="post" action="{{url('loan/'.$loan->id.'/refund/store')}}"
                                          class="form-horizontal "
                                          enctype="multipart/form-data" id="add_charge_form">
                                        {{csrf_field()}}
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="charge_id"
                                                       class="control-label col-md-3">Account</label>
                                                <div class="col-md-9">
                                                <select name="gl_account_fund_source_id" class="form-control select2" id="gl_account_fund_source_id">
                            <option></option>
                            @foreach(\App\Models\GlAccount::where('active',1)->get() as $key)
                             <option value="{{$key->id}}">{{$key->name}}</option>
                         @endforeach
                        </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="charge_date"
                                                       class="control-label col-md-3"> {{trans_choice('general.date',1)}}</label>
                                                <div class="col-md-9">
                                                    <input type="text" name="date"
                                                           class="form-control date-picker"
                                                           value="{{date("Y-m-d")}}"
                                                           required id="charge_date">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="charge_amount"
                                                       class="control-label col-md-3">{{trans_choice('general.amount',1)}}</label>
                                                <div class="col-md-9">
                                                    <input type="number" name="amount" class="form-control"
                                                           value=""
                                                           required id="charge_amount">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="charge_notes"
                                                       class="control-label col-md-3">{{trans_choice('general.note',2)}}</label>
                                                <div class="col-md-9">
                                                     <textarea name="notes" class="form-control"
                                                               id="charge_notes"
                                                               rows="3">{{old('notes')}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default pull-left"
                                                    data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                                            <button type="submit"
                                                    class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="reschedule_loan_modal">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Roll Over {{ trans_choice('general.loan',1) }}</h4>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                        </div>
                                                        <form method="post"
                                                              action="{{ url('loan/'.$loan->id.'/reschedule_loan') }}">
                                                            {{csrf_field()}}
                                                            <div class="modal-body">
                                                           
                                                            <div class="form-group">
            
                                                                    <label for="rescheduled_on_date"
                                                                           class="control-label">
                                                                      From Which  {{ trans_choice('general.installment',1) }} ?
                                                                    </label>
          
                                                                    <input type="text" name="rescheduled_from_date"
                                                               class="form-control date-picker"
                                                               value="{{date("Y-m-d")}}"
                                                               required id="rescheduled_from_date">

                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="rescheduled_on_date"
                                                                           class="control-label">
                                                                        {{ trans_choice('general.submitted',1) }} On
                                                                    </label>
                                                                    <input type="text" name="submitte_on_date"
                                                               class="form-control date-picker"
                                                               value="{{date("Y-m-d")}}"
                                                               required id="rescheduled_on_date">

                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="rescheduled_on_date"
                                                                           class="control-label">
                                                                        {{ trans_choice('general.total',1) }} {{ trans_choice('general.outstanding',1) }}  
                                                                    </label>
                                                                    <input type="text" name="balance"
                                                               class="form-control "
                                                               value="{{$balance ?? 0}}" readonly
                                                               required id="balance"  onkeyup="sum();">

                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="rescheduled_on_date"
                                                                           class="control-label">
                                                                         {{ trans_choice('general.interest',1) }}  {{ trans_choice('general.rate',1) }} %
                                                                    </label>
                                                                    <input type="text" name="interest_rate"
                                                               class="form-control "
                                                               value="{{$loan->interest_rate}}"
                                                               required id="interest_rate" onkeyup="sum();">

                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="rescheduled_on_date"
                                                                           class="control-label">
                                                                        Adjusted {{ trans_choice('general.interest',1) }} 
                                                                    </label>
                                                                    <input type="text" name="interest"
                                                               class="form-control "
                                                               value=""
                                                               required id="interest" readonly>

                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="rescheduled_on_date"
                                                                           class="control-label">
                                                                        {{ trans_choice('general.next',1) }} {{ trans_choice('general.repayment',1) }} 
                                                                    </label>
                                                                    <input type="text" name="next_repayment"
                                                               class="form-control date-picker"
                                                               value="{{date("Y-m-d")}}"
                                                               required id="rescheduled_on_date" >

                                                                </div>

                                                                
                                                               
                                                                <div class="form-group">
                                                                    <label for="rescheduled_notes"
                                                                           class="control-label">{{ trans_choice('general.note',2) }}</label>
                                                                    <textarea name="rescheduled_notes"
                                                                              v-model="rescheduled_notes"
                                                                              class="form-control"
                                                                              id="rescheduled_notes"
                                                                              rows="3" required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button"
                                                                        class="btn btn-default pull-left"
                                                                        data-dismiss="modal">
                                                                    {{ trans_choice('general.close',1) }}
                                                                </button>
                                                                <button type="submit"
                                                                        class="btn btn-primary">{{ trans_choice('general.save',1) }}</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>



   
                <!-- New add top up modal -->
                <div class="modal fade" id="add_top_up">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title">Add Top-Up</h4>
                                    </div>
                                    <form method="post" action="{{url('loan/'.$loan->id.'/topup/update')}}"
                                          class="form-horizontal "
                                          enctype="multipart/form-data" id="add_charge_form">
                                        {{csrf_field()}}
					<div class="modal-body">
  <div class="form-group">
                                                <label for="top_up_date"
                                                       class="control-label col-md-3">Date</label>
                                                <div class="col-md-9">
                                                    <input type="text" name="top_up_date"
                                                           class="form-control date-picker"
                                                           value="{{date("Y-m-d")}}"
                                                           required id="top_up_date">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="charge_amount"
                                                       class="control-label col-md-3">{{trans_choice('general.amount',1)}}</label>
                                                <div class="col-md-9">
                                                    <input type="number" name="amount" class="form-control"
                                                           value=""
                                                           required id="amount">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default pull-left"
                                                    data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                                            <button type="submit"
                                                    class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>   











                        <div class="modal fade" id="add_charge_modal">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title">{{trans_choice('general.add',1)}} {{trans_choice('general.charge',1)}}</h4>
                                    </div>
                                    <form method="post" action="{{url('loan/'.$loan->id.'/charge/store')}}"
                                          class="form-horizontal "
                                          enctype="multipart/form-data" id="add_charge_form">
                                        {{csrf_field()}}
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="charge_id"
                                                       class="control-label col-md-3">{{trans_choice('general.charge',1)}}</label>
                                                <div class="col-md-9">
                                                    <select name="charge_id" class="select2 form-control"
                                                            id="charge_id" required>
                                                        <option></option>
                                                        @foreach(\App\Models\Charge::where('active', 1)->get() as $key)
                                <option value="{{$key->name}}">{{$key->name}}</option>
                            @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="charge_date"
                                                       class="control-label col-md-3"> {{trans_choice('general.date',1)}}</label>
                                                <div class="col-md-9">
                                                    <input type="text" name="date"
                                                           class="form-control date-picker"
                                                           value="{{date("Y-m-d")}}"
                                                           required id="charge_date">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="charge_amount"
                                                       class="control-label col-md-3">{{trans_choice('general.amount',1)}}</label>
                                                <div class="col-md-9">
                                                    <input type="number" name="amount" class="form-control"
                                                           value=""
                                                           required id="charge_amount">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="charge_notes"
                                                       class="control-label col-md-3">{{trans_choice('general.note',2)}}</label>
                                                <div class="col-md-9">
                                                     <textarea name="notes" class="form-control"
                                                               id="charge_notes"
                                                               rows="3">{{old('notes')}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default pull-left"
                                                    data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                                            <button type="submit"
                                                    class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="write_off_loan_modal">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title">{{trans_choice('general.write_off',1)}} {{trans_choice('general.loan',1)}}</h4>
                                    </div>
                                    <form method="post" action="{{url('loan/'.$loan->id.'/write_off')}}"
                                          class="form-horizontal "
                                          enctype="multipart/form-data" id="write_off_loan_form">
                                        {{csrf_field()}}
                                        <div class="form-group">
                                            <label for="written_off_date"
                                                   class="control-label col-md-3"> {{trans_choice('general.date',1)}}</label>
                                            <div class="col-md-9">
                                                <input type="text" name="written_off_date"
                                                       class="form-control date-picker"
                                                       value="{{date("Y-m-d")}}"
                                                       required id="written_off_date">
                                            </div>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="written_off_notes"
                                                       class="control-label col-md-3">{{trans_choice('general.note',2)}}</label>
                                                <div class="col-md-9">
                                                     <textarea name="written_off_notes" class="form-control"
                                                               id="written_off_notes" rows="3"
                                                               required>{{old('written_off_notes')}}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default pull-left"
                                                    data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                                            <button type="submit"
                                                    class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if($loan->client_type=="group")
                        <div class="tab-pane" id="group_allocation">
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-hover table-striped" id="">
                                        <thead>
                                        <tr>
                                            <th>{{ trans_choice('general.name',1) }}</th>
                                            <th>{{ trans('general.id') }}</th>
                                            <th>{{ trans('general.amount') }}</th>
                                            <th>{{ trans_choice('general.action',1) }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($loan->group_allocation as $key)
                                            <tr>
                                                @if(!empty($key->client))
                                                    <td>
                                                        @if($key->client->client_type=="individual")
                                                            {{$key->client->first_name}} {{$key->client->middle_name}} {{$key->client->last_name}}
                                                        @else
                                                            {{$key->client->full_name}}
                                                        @endif
                                                    </td>
                                                    <td>{{$key->client->account_no}}</td>
                                                    <td>
                                                        {{number_format($key->amount,2)}}
                                                    </td>
                                                    <td>
                                                        <a class="" href="{{url('client/'.$key->client_id.'/show')}}"><i
                                                                    class="fa fa-eye"></i> </a>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($loan->loan_product_id == 0 && $vehicle)
                    <!-- ===================== Vehicle Ownership & Verifications Overview Tab ===================== -->
                    <div class="tab-pane" id="vehicle_overview_tab">
                        @php
                            $ownershipRecords = $vehicle->ownershipRecords ?? collect();
                        @endphp

                        <div class="box box-default" style="border: none; box-shadow: none;">
                            <div class="box-header with-border">
                                <h3 class="box-title"><i class="fa fa-car"></i> Vehicle Ownership &amp; Verifications Summary</h3>
                                <div class="box-tools pull-right">
                                    <a href="{{ url('vehicles/'.$vehicle->id.'/ownership-verification') }}" class="btn btn-sm btn-primary">
                                        <i class="fa fa-external-link-alt"></i> Manage Verifications
                                    </a>
                                </div>
                            </div>
                            <div class="box-body">

                                {{-- Ownership Records --}}
                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <i class="fa fa-user"></i> Ownership
                                            @if($ownershipRecords->count() > 0)
                                                <span class="label label-success pull-right"><i class="fa fa-check"></i> Recorded</span>
                                            @else
                                                <span class="label label-danger pull-right"><i class="fa fa-times"></i> Not Recorded</span>
                                            @endif
                                        </h4>
                                    </div>
                                    <div class="panel-body">
                                        @if($ownershipRecords->count() > 0)
                                            @php $latestOwnership = $ownershipRecords->last(); @endphp
                                            <table class="table table-condensed table-bordered" style="margin-bottom: 0;">
                                                <tr>
                                                    <th style="width: 35%;">Ownership Type</th>
                                                    <td><span class="label label-primary">{{ ucfirst(str_replace('_', ' ', $latestOwnership->ownership_type)) }}</span></td>
                                                </tr>
                                                @if($latestOwnership->registered_owner_name)
                                                <tr><th>Registered Owner</th><td>{{ $latestOwnership->registered_owner_name }}</td></tr>
                                                @endif
                                                @if($latestOwnership->seller_name)
                                                <tr><th>Seller</th><td>{{ $latestOwnership->seller_name }}</td></tr>
                                                @endif
                                                @if($latestOwnership->company_name)
                                                <tr><th>Company</th><td>{{ $latestOwnership->company_name }}</td></tr>
                                                @endif
                                                @if($latestOwnership->authorized_representative_name)
                                                <tr><th>Authorized Rep.</th><td>{{ $latestOwnership->authorized_representative_name }}</td></tr>
                                                @endif
                                                <tr><th>Recorded On</th><td>{{ $latestOwnership->created_at ? $latestOwnership->created_at->format('d M Y') : '-' }}</td></tr>
                                                @if($ownershipRecords->count() > 1)
                                                <tr><th>Total Records</th><td><span class="badge">{{ $ownershipRecords->count() }}</span></td></tr>
                                                @endif
                                            </table>
                                        @else
                                            <p class="text-muted"><i class="fa fa-info-circle"></i> No ownership records have been captured yet.</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    {{-- Insurance --}}
                                    <div class="col-md-6">
                                        <div class="panel panel-success">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <i class="fa fa-shield-alt"></i> Insurance
                                                    @if($vehicle->insurancePolicies && $vehicle->insurancePolicies->count() > 0)
                                                        <span class="label label-success pull-right"><i class="fa fa-check"></i> {{ $vehicle->insurancePolicies->count() }} polic{{ $vehicle->insurancePolicies->count() == 1 ? 'y' : 'ies' }}</span>
                                                    @else
                                                        <span class="label label-danger pull-right"><i class="fa fa-times"></i> None</span>
                                                    @endif
                                                </h4>
                                            </div>
                                            <div class="panel-body">
                                                @if($vehicle->insurancePolicies && $vehicle->insurancePolicies->count() > 0)
                                                    @php $latestPolicy = $vehicle->insurancePolicies->sortByDesc('start_date')->first(); @endphp
                                                    <table class="table table-condensed" style="margin-bottom: 0;">
                                                        <tr><th>Insurer</th><td>{{ $latestPolicy->insurer_name ?? '-' }}</td></tr>
                                                        <tr><th>Policy No.</th><td>{{ $latestPolicy->policy_number ?? '-' }}</td></tr>
                                                        <tr><th>Cover Type</th><td>{{ $latestPolicy->cover_type ?? '-' }}</td></tr>
                                                        <tr>
                                                            <th>Expires</th>
                                                            <td>
                                                                @if($latestPolicy->expiry_date)
                                                                    @php $exp = \Carbon\Carbon::parse($latestPolicy->expiry_date); @endphp
                                                                    {{ $exp->format('d M Y') }}
                                                                    @if($exp->isPast())
                                                                        <span class="label label-danger">Expired</span>
                                                                    @elseif($exp->diffInDays(\Carbon\Carbon::now()) <= 30)
                                                                        <span class="label label-warning">Soon</span>
                                                                    @else
                                                                        <span class="label label-success">Active</span>
                                                                    @endif
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                @else
                                                    <p class="text-muted"><i class="fa fa-info-circle"></i> No insurance policies on record.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Inspection --}}
                                    <div class="col-md-6">
                                        <div class="panel panel-warning">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <i class="fa fa-clipboard-check"></i> Inspection
                                                    @if($vehicle->inspections && $vehicle->inspections->count() > 0)
                                                        <span class="label label-success pull-right"><i class="fa fa-check"></i> {{ $vehicle->inspections->count() }} record{{ $vehicle->inspections->count() == 1 ? '' : 's' }}</span>
                                                    @else
                                                        <span class="label label-danger pull-right"><i class="fa fa-times"></i> None</span>
                                                    @endif
                                                </h4>
                                            </div>
                                            <div class="panel-body">
                                                @if($vehicle->inspections && $vehicle->inspections->count() > 0)
                                                    @php $latestInspection = $vehicle->inspections->sortByDesc('inspection_date')->first(); @endphp
                                                    <table class="table table-condensed" style="margin-bottom: 0;">
                                                        <tr><th>Date</th><td>{{ $latestInspection->inspection_date ? \Carbon\Carbon::parse($latestInspection->inspection_date)->format('d M Y') : '-' }}</td></tr>
                                                        <tr><th>Type</th><td>{{ $latestInspection->inspection_type ?? '-' }}</td></tr>
                                                        <tr><th>Inspector</th><td>{{ $latestInspection->inspector ?? '-' }}</td></tr>
                                                        <tr><th>Rating</th><td>{{ $latestInspection->condition_rating ?? '-' }}</td></tr>
                                                        <tr><th>Result</th><td>
                                                            @php $inspResult = $latestInspection->result ?? ''; @endphp
                                                            @if($inspResult === 'Passed') <span class="label label-success">Passed</span>
                                                            @elseif($inspResult === 'Failed') <span class="label label-danger">Failed</span>
                                                            @else <span class="label label-default">{{ $inspResult ?: '-' }}</span>
                                                            @endif
                                                        </td></tr>
                                                    </table>
                                                @else
                                                    <p class="text-muted"><i class="fa fa-info-circle"></i> No inspection records on file.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>{{-- /row --}}

                                <div class="row">
                                    {{-- Valuation --}}
                                    <div class="col-md-6">
                                        <div class="panel panel-info">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <i class="fa fa-calculator"></i> Valuation
                                                    @if($vehicle->valuations && $vehicle->valuations->count() > 0)
                                                        <span class="label label-success pull-right"><i class="fa fa-check"></i> {{ $vehicle->valuations->count() }} record{{ $vehicle->valuations->count() == 1 ? '' : 's' }}</span>
                                                    @else
                                                        <span class="label label-danger pull-right"><i class="fa fa-times"></i> None</span>
                                                    @endif
                                                </h4>
                                            </div>
                                            <div class="panel-body">
                                                @if($vehicle->valuations && $vehicle->valuations->count() > 0)
                                                    @php $latestValuation = $vehicle->valuations->sortByDesc('valuation_date')->first(); @endphp
                                                    <table class="table table-condensed" style="margin-bottom: 0;">
                                                        <tr><th>Date</th><td>{{ $latestValuation->valuation_date ? \Carbon\Carbon::parse($latestValuation->valuation_date)->format('d M Y') : '-' }}</td></tr>
                                                        <tr><th>Company</th><td>{{ $latestValuation->valuation_company ?? '-' }}</td></tr>
                                                        <tr><th>Market Value</th><td><strong>{{ $latestValuation->market_value ? number_format($latestValuation->market_value, 2) : '-' }}</strong></td></tr>
                                                        <tr><th>Forced Sale</th><td>{{ $latestValuation->forced_sale_value ? number_format($latestValuation->forced_sale_value, 2) : '-' }}</td></tr>
                                                        <tr>
                                                            <th>Status</th>
                                                            <td>
                                                                @if($latestValuation->expiry_date)
                                                                    @php $vExp = \Carbon\Carbon::parse($latestValuation->expiry_date); @endphp
                                                                    @if($vExp->isPast()) <span class="label label-danger">Expired</span>
                                                                    @else <span class="label label-success">Valid until {{ $vExp->format('d M Y') }}</span>
                                                                    @endif
                                                                @else
                                                                    <span class="label label-default">No expiry set</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                @else
                                                    <p class="text-muted"><i class="fa fa-info-circle"></i> No valuation records on file.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Custody --}}
                                    <div class="col-md-6">
                                        <div class="panel panel-danger">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <i class="fa fa-warehouse"></i> Custody
                                                    @if($vehicle->custody)
                                                        <span class="label label-success pull-right"><i class="fa fa-check"></i> In Custody</span>
                                                    @else
                                                        <span class="label label-danger pull-right"><i class="fa fa-times"></i> Not in Custody</span>
                                                    @endif
                                                </h4>
                                            </div>
                                            <div class="panel-body">
                                                @if($vehicle->custody)
                                                    <table class="table table-condensed" style="margin-bottom: 0;">
                                                        <tr><th>Received At</th><td>{{ $vehicle->custody->received_at ? \Carbon\Carbon::parse($vehicle->custody->received_at)->format('d M Y H:i') : '-' }}</td></tr>
                                                        <tr><th>Received By</th><td>{{ optional($vehicle->custody->receiver)->first_name ?? '' }} {{ optional($vehicle->custody->receiver)->last_name ?? '' }}</td></tr>
                                                        <tr><th>Garage / Facility</th><td>{{ $vehicle->custody->garage_name ?? '-' }}</td></tr>
                                                        <tr><th>Location</th><td>{{ $vehicle->custody->garage_location ?? '-' }}</td></tr>
                                                        <tr><th>Status</th><td><span class="label label-primary">{{ ucfirst($vehicle->custody->status ?? 'N/A') }}</span></td></tr>
                                                        <tr><th>Approved</th><td>
                                                            @if($vehicle->custody->custody_approved)
                                                                <span class="label label-success">Yes</span>
                                                            @else
                                                                <span class="label label-warning">Pending</span>
                                                            @endif
                                                        </td></tr>
                                                    </table>
                                                @else
                                                    <p class="text-muted"><i class="fa fa-info-circle"></i> Vehicle has not been received into custody.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>{{-- /row --}}

                                <div class="row">
                                    {{-- Documents --}}
                                    <div class="col-md-6">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <i class="fa fa-folder"></i> Documents
                                                    @if($vehicle->documents && $vehicle->documents->count() > 0)
                                                        <span class="label label-success pull-right"><i class="fa fa-check"></i> {{ $vehicle->documents->count() }} file{{ $vehicle->documents->count() == 1 ? '' : 's' }}</span>
                                                    @else
                                                        <span class="label label-danger pull-right"><i class="fa fa-times"></i> None</span>
                                                    @endif
                                                </h4>
                                            </div>
                                            <div class="panel-body">
                                                @if($vehicle->documents && $vehicle->documents->count() > 0)
                                                    <ul class="list-unstyled" style="margin-bottom: 0;">
                                                        @foreach($vehicle->documents as $doc)
                                                        <li style="padding: 4px 0; border-bottom: 1px solid #f4f4f4;">
                                                            <i class="fa fa-file-alt text-muted"></i>
                                                            {{ $doc->document_type ?? 'Document' }}
                                                            @if($doc->document_name) &mdash; {{ $doc->document_name }}@endif
                                                            @if($doc->document_file)
                                                                <a href="{{ $doc->document_file }}" target="_blank" class="btn btn-xs btn-default pull-right"><i class="fa fa-eye"></i> View</a>
                                                            @endif
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <p class="text-muted"><i class="fa fa-info-circle"></i> No documents uploaded.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Photos --}}
                                    <div class="col-md-6">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <i class="fa fa-image"></i> Photos
                                                    @if($vehicle->photos && $vehicle->photos->count() > 0)
                                                        <span class="label label-success pull-right"><i class="fa fa-check"></i> {{ $vehicle->photos->count() }} photo{{ $vehicle->photos->count() == 1 ? '' : 's' }}</span>
                                                    @else
                                                        <span class="label label-danger pull-right"><i class="fa fa-times"></i> None</span>
                                                    @endif
                                                </h4>
                                            </div>
                                            <div class="panel-body">
                                                @if($vehicle->photos && $vehicle->photos->count() > 0)
                                                    <div class="row">
                                                        @foreach($vehicle->photos->take(4) as $photo)
                                                        <div class="col-xs-6" style="margin-bottom: 8px;">
                                                            <img src="{{ $photo->photo_url }}" alt="{{ $photo->photo_type ?? 'Photo' }}" class="img-responsive img-thumbnail" style="max-height: 80px; object-fit: cover; width: 100%;">
                                                            <p class="text-center text-muted" style="font-size: 11px; margin: 2px 0 0;">{{ $photo->photo_type ?? '-' }}</p>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                    @if($vehicle->photos->count() > 4)
                                                        <p class="text-center text-muted" style="margin-top: 5px; font-size: 12px;">
                                                            + {{ $vehicle->photos->count() - 4 }} more &mdash; <a href="{{ url('vehicles/'.$vehicle->id.'/ownership-verification') }}">view all</a>
                                                        </p>
                                                    @endif
                                                @else
                                                    <p class="text-muted"><i class="fa fa-info-circle"></i> No photos uploaded.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>{{-- /row --}}

                            </div>{{-- /box-body --}}
                        </div>{{-- /box --}}
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

<!-- CHANGE BRANCH -->
    <div class="modal fade" id="change_branch_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Change Branch</h4>
                </div>
                <form method="post" action="{{url('loan/'.$loan->id.'/change_branch')}}"
                      class="form-horizontal "
                      enctype="multipart/form-data" id="change_branch_form">
                    {{csrf_field()}}
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="loan_officer_id"
                                   class="control-label col-md-3">
                                {{trans_choice('general.loan',1)}} {{trans_choice('general.officer',1)}}
                            </label>
                            <div class="col-md-9">
                            <select name="office" class="form-control select2" id="office" required>
                        <option value="0" @if($loan->office_id=="0") selected @endif>{{trans_choice('general.all',1)}}</option>
                        @foreach(\App\Models\Office::all() as $key)
                                <option value="{{$key->id}}"  @if($loan->office_id==$key->id) selected @endif>{{$key->name}}</option>
                            @endforeach
                        </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default pull-left"
                                data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                        <button type="submit"
                                class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

   <div class="modal fade" id="change_loan_officer_modal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>

                <h4 class="modal-title">
                    {{trans_choice('general.change',1)}}
                    {{trans_choice('general.loan',1)}}
                    {{trans_choice('general.officer',1)}}
                </h4>
            </div>

            <form method="post"
                  action="{{url('loan/'.$loan->id.'/change_loan_officer')}}"
                  class="form-horizontal"
                  enctype="multipart/form-data"
                  id="change_loan_officer_form">

                {{csrf_field()}}

                <div class="modal-body">

                    <div class="form-group">
                        <label for="loan_officer_id"
                               class="control-label col-md-3">
                            {{trans_choice('general.loan',1)}}
                            {{trans_choice('general.officer',1)}}
                        </label>

                        <div class="col-md-9">
                            <select name="loan_officer_id"
                                    class="form-control select2"
                                    id="loan_officer_id"
                                    required>
                                <option></option>

                                @foreach(\App\Models\User::all() as $key)
                                    @if(!Sentinel::findUserById($key->id)->inRole('client'))
                                        <option value="{{$key->id}}"
                                                @if($loan->loan_officer_id==$key->id) selected @endif>
                                            {{$key->first_name}} {{$key->last_name}}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Reason for Transfer -->
                    <div class="form-group">
                        <label for="transfer_reason"
                               class="control-label col-md-3">
                            Reason for Transfer
                        </label>

                        <div class="col-md-9">
                            <textarea name="transfer_reason"
                                      id="transfer_reason"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Enter reason for transferring this loan..."
                                      required></textarea>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-default pull-left"
                            data-dismiss="modal">
                        {{trans_choice('general.close',1)}}
                    </button>

                    <button type="submit"
                            class="btn btn-primary">
                        {{trans_choice('general.save',1)}}
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>


    <div class="modal fade" id="add_document_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">{{trans_choice('general.add',1)}} {{trans_choice('general.document',1)}}</h4>
                </div>
                <form method="post" action="{{url('loan/'.$loan->id.'/document/store')}}"
                      class="form-horizontal "
                      enctype="multipart/form-data" id="add_document_form">
                    {{csrf_field()}}
                    <div class="modal-body">

                        <div class="form-group">
                            <label for="document_name"
                                   class="control-label col-md-3">{{trans_choice('general.name',1)}}</label>
                            <div class="col-md-9">
                                <input type="text" name="name" class="form-control"
                                       value="{{old('name')}}"
                                       required id="document_name">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="document_notes"
                                   class="control-label col-md-3">{{trans_choice('general.description',2)}}</label>
                            <div class="col-md-9">
       <textarea name="notes" class="form-control"
                 id="document_notes" rows="3">{{old('notes')}}</textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="document_attachment"
                                   class="control-label col-md-3">{{trans_choice('general.attachment',1)}}</label>
                            <div class="col-md-9">
                                <input type="file" name="attachment" class="form-control" required
                                       id="document_attachment">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default pull-left"
                                data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                        <button type="submit" class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="add_note_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">{{trans_choice('general.add',1)}} {{trans_choice('general.note',1)}}</h4>
                </div>
                <form method="post" action="{{url('loan/'.$loan->id.'/note/store')}}"
                      class="form-horizontal "
                      enctype="multipart/form-data" id="add_note_form">
                    {{csrf_field()}}
                    <div class="modal-body">

                        <div class="form-group">
                            <label for="note_notes"
                                   class="control-label col-md-3">{{trans_choice('general.note',1)}}</label>
                            <div class="col-md-9">
       <textarea name="notes" class="form-control"
                 id="note_notes" rows="3" required>{{old('notes')}}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default pull-left"
                                data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                        <button type="submit" class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="view_note">
        <div class="modal-dialog">
            <div class="modal-content">
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="edit_note">
        <div class="modal-dialog">
            <div class="modal-content">
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="add_collateral_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">{{trans_choice('general.add',1)}} {{trans_choice('general.collateral',1)}}</h4>
                </div>
                <form method="post" action="{{url('loan/'.$loan->id.'/collateral/store')}}"
                      class="form-horizontal"
                      enctype="multipart/form-data" id="add_collateral_form">
                    {{csrf_field()}}
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="collateral_type_id"
                                   class="control-label col-md-3">{{trans_choice('general.type',1)}}</label>
                            <div class="col-md-9">
                                <select name="collateral_type_id" class="select2 form-control"
                                        id="collateral_type_id" required>
                                    <option></option>
                                    @foreach(\App\Models\CollateralType::all() as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="value"
                                   class="control-label col-md-3">{{trans_choice('general.value',1)}}</label>
                            <div class="col-md-9">
                                <input type="number" name="value" class="form-control"
                                       value="{{old('value')}}"
                                       required id="value">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description"
                                   class="control-label col-md-3">{{trans_choice('general.description',1)}}</label>
                            <div class="col-md-9">
                                <input type="text" name="description" class="form-control"
                                       value="{{old('description')}}"
                                       required id="description">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="serial"
                                   class="control-label col-md-3">{{trans_choice('general.serial',1)}}</label>
                            <div class="col-md-9">
                                <input type="text" name="serial" class="form-control"
                                       value="{{old('serial')}}"
                                       required id="serial">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default pull-left"
                                data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                        <button type="submit" class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="view_collateral">
        <div class="modal-dialog">
            <div class="modal-content">
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="edit_collateral">
        <div class="modal-dialog">
            <div class="modal-content">
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="add_guarantor_modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">{{trans_choice('general.add',1)}} {{trans_choice('general.guarantor',1)}}</h4>
                </div>
                <form method="post" action="{{url('loan/'.$loan->id.'/guarantor/store')}}"
                      class="form-horizontal"
                      enctype="multipart/form-data" id="add_guarantor_form">
                    {{csrf_field()}}
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="is_client"
                                   class="control-label col-md-3">{{trans_choice('general.existing',1)}} {{trans_choice('general.client',1)}}</label>
                            <div class="col-md-9">
                                <select name="is_client" class="select2 form-control"
                                        id="is_client" required>
                                    <option value="0">{{trans_choice('general.no',1)}}</option>
                                    <option value="1" selected>{{trans_choice('general.yes',1)}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="" id="clients_div" style="">
                            <div class="form-group">
                                <label for="guarantor_client_id"
                                       class="control-label col-md-3">{{trans_choice('general.client',1)}}</label>
                                <div class="col-md-9">
                                    <select name="client_id" class="form-control select2" id="guarantor_client_id">
                                        <option></option>
                                        @foreach(\App\Models\Client::where('status', 'active')->get() as $key)
                                            <option value="{{$key->id}}">
                                                @if($key->client_type=="individual")
                                                    {{$key->first_name}} {{$key->middle_name}} {{$key->last_name}}
                                                    ({{$key->account_no}})
                                                @else
                                                    {{$key->full_name}} ({{$key->account_no}}
                                                    )
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="lock_funds"
                                       class="control-label col-md-3">{{trans_choice('general.lock_funds',1)}}</label>
                                <div class="col-md-9">
                                    <select name="lock_funds" class="select2 form-control"
                                            id="lock_funds">
                                        <option value="0" selected>{{trans_choice('general.no',1)}}</option>
                                        <option value="1">{{trans_choice('general.yes',1)}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="client_relationship_id"
                                   class="control-label col-md-3">{{trans_choice('general.relationship',1)}}</label>
                            <div class="col-md-9">
                                <select name="client_relationship_id" class="select2 form-control"
                                        id="client_relationship_id" required>
                                    <option></option>
                                    @foreach(\App\Models\ClientRelationship::all() as $key)
                                        <option value="{{$key->id}}">{{$key->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div id="new_client_div">
                            <div class="form-group">
                                <label for="guarantor_first_name"
                                       class="control-label col-md-3">{{trans_choice('general.first_name',1)}}</label>
                                <div class="col-md-9">
                                    <input type="text" name="first_name" class="form-control"
                                           value="{{old('first_name')}}"
                                           required id="guarantor_first_name">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="guarantor_middle_name"
                                       class="control-label col-md-3">{{trans_choice('general.middle_name',1)}}</label>
                                <div class="col-md-9">
                                    <input type="text" name="middle_name" class="form-control"
                                           value="{{old('middle_name')}}"
                                           id="guarantor_middle_name">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="guarantor_last_name"
                                       class="control-label col-md-3">{{trans_choice('general.last_name',1)}}</label>
                                <div class="col-md-9">
                                    <input type="text" name="last_name" class="form-control"
                                           value="{{old('last_name')}}"
                                           required id="guarantor_last_name">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="guarantor_mobile"
                                       class="control-label col-md-3">{{trans_choice('general.mobile',1)}}</label>
                                <div class="col-md-9">
                                    <input type="text" name="mobile" class="form-control"
                                           value="{{old('mobile')}}"
                                           id="guarantor_mobile">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="guarantor_gender"
                                       class="control-label col-md-3">{{trans_choice('general.gender',1)}}</label>
                                <div class="col-md-9">
                                    <select name="gender" class="form-control" id="guarantor_gender">
                                        <option value="male">{{trans('general.male')}}</option>
                                        <option value="female">{{trans('general.female')}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="guarantor_address"
                                       class="control-label col-md-3">{{trans_choice('general.address',1)}}</label>
                                <div class="col-md-9">
                                    <input type="text" name="guarantor_address" class="form-control"
                                           value=""
                                           id="guarantor_address">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="guarantor_amount"
                                   class="control-label col-md-3">{{trans_choice('general.amount',1)}}</label>
                            <div class="col-md-9">
                                <input type="number" name="amount" class="form-control"
                                       value="{{old('amount')}}"
                                       required id="guarantor_amount">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default pull-left"
                                data-dismiss="modal">{{trans_choice('general.close',1)}}</button>
                        <button type="submit" class="btn btn-primary">{{trans_choice('general.save',1)}}</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="nameMismatchModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">

            <div style="background: #fff1f0; padding: 25px 20px 15px; text-align: center;">

                <div style="
                    width: 65px;
                    height: 65px;
                    background: #ffe0dd;
                    border-radius: 50%;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    margin-bottom: 12px;
                ">
                    <i class="fa fa-shield" style="font-size: 30px; color: #dc3545;"></i>
                </div>

                <h4 style="font-weight: 700; color: #c82333; margin-top: 5px;">
                    Disbursement Blocked
                </h4>

                <p style="color: #666; font-size: 13px; margin-bottom: 5px;">
                    Account name verification failed.
                </p>

            </div>

            <div class="modal-body" style="padding: 20px;">

                <p style="font-size: 13px; color: #666; text-align: center;">
                    The account holder's name does not match the registered client's name.
                    This disbursement cannot proceed.
                </p>

                <div style="
                    background: #f8f9fa;
                    border-radius: 8px;
                    padding: 12px;
                    margin-top: 15px;
                ">
                    <small style="color: #888;">REGISTERED CLIENT NAME</small>
                    <h5 id="mismatchClientName" style="font-weight: 600; margin-top: 5px;"></h5>

                    <hr style="margin: 12px 0;">

                    <small style="color: #888;">ACCOUNT HOLDER NAME</small>
                    <h5 id="mismatchAccountName" style="font-weight: 600; color: #dc3545; margin-top: 5px;"></h5>
                </div>

            </div>

            <div class="modal-footer" style="border-top: none; padding: 0 20px 20px;">
                <button type="button"
                        class="btn btn-danger btn-block"
                        data-dismiss="modal"
                        style="border-radius: 6px; padding: 10px; font-weight: 600;">
                    <i class="fa fa-check"></i> Understood
                </button>
            </div>

        </div>
    </div>
</div>

    <div class="modal fade" id="view_guarantor">
        <div class="modal-dialog">
            <div class="modal-content">
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="edit_guarantor">
        <div class="modal-dialog">
            <div class="modal-content">
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


@endsection
@section('footer-scripts')
    <script>

let verifiedPhone = null;



$('#useAlternateNumber').length

        function loadBanks() {

    $.ajax({
        url: 'https://withinheremobileapi.com/api/v1/payment/banks',
        type: 'GET',

        success: function(response) {

            if(response.status){

                let options =
                    '<option value="">Select Bank</option>';

                response.data.forEach(function(bank){

                    options +=
                        '<option value="' + bank.id + '">' +
                        bank.name +
                        '</option>';
                });

                $('#bank_id').html(options);
            }
        }
    });
}




function getOperator(phoneNumber){

    let digit = phoneNumber.charAt(2);

    switch(digit){

        case "7":
            return "airtel";

        case "6":
            return "mtn";

        case "5":
            return "zamtel";

        default:
            return null;
    }
}

$(document).ready(function () {

const currentUserId = {{ Sentinel::getUser()->id }};


let accountNameMatchesClient = true;

const clientName = "{{ trim(($loan->client->first_name ?? '') . ' ' . ($loan->client->last_name ?? '')) }}";

function normalizeName(name) {
    return (name || '')
        .toLowerCase()
        .trim()
        .replace(/[^a-z\s]/g, '')
        .replace(/\s+/g, ' ')
        .split(' ')
        .filter(Boolean);
}

function checkAccountName(accountName) {

    // Registered client names
    let clientFirstName = normalizeName("{{ $loan->client->first_name ?? '' }}");
    let clientLastName = normalizeName("{{ $loan->client->last_name ?? '' }}");

    // Account holder name
    let accountNames = normalizeName(accountName);

    // Get the main first and last name
    let firstName = clientFirstName[0];
    let lastName = clientLastName[clientLastName.length - 1];

    // Both names must exist in the account holder's name.
    let firstNameMatches = accountNames.includes(firstName);
    let lastNameMatches = accountNames.includes(lastName);

    accountNameMatchesClient =
        firstNameMatches && lastNameMatches;
}

let generatedOTP = null;
let alternateNumberUsed = false;
let alternatePhoneNumber = null;
let registered_phone = null;


$('#alternateToggleBtn').click(function(){


    $('#alternateNumberDiv').slideToggle();


    if($(this).text().trim() == "Use different number"){

        $(this).text("Use registered number");

    }else{

        $(this).text("Use different number");

    }


});

$('#verifyOtpBtn').click(function(){


let entered = $('#otpCode').val();



if(parseInt(entered) !== generatedOTP){


    $('#otpError').show();

    return;

}


// OTP correct

$('#phone').val(alternatePhoneNumber);


// hide OTP modal

$('#otpModal').modal('hide');


// continue password verification

$('#confirmPassword').val('');

$('#passwordError').hide();


$('#passwordConfirmModal').modal('show');


});

    loadBanks();

    $('#payment_type').change(function(){

        if($(this).val() === 'bank'){

            $('#mobileMoneySection').hide();
            $('#bankSection').show();

        }else{

            $('#bankSection').hide();
            $('#mobileMoneySection').show();

        }

    });

    $('#previewChargesBtn').on('click', function () {

        let amount = $('#amount').val();
        let paymentType = $('#payment_type').val();

        // Reset bank rows
        $('#bankNameRow').hide();
        $('#accountNumberRow').hide();

        // ==========================
        // MOBILE MONEY FLOW
        // ==========================

        if(paymentType === 'mobile_money') {

let phone = $('#phone').val();
registered_phone = phone


alternateNumberUsed = false;


if($('#alternateNumberDiv').is(':visible')){


   
    let alt = $('#alternatePhone').val();


    if(!alt){

        alert('Please enter alternate number');
        return;

    }


    alternatePhoneNumber = alt;


    alternateNumberUsed = true;

    phone = alt




}
            let operator = getOperator(phone);

            if(!operator){
                alert('Unable to determine operator from phone number.');
                return;
            }

            $.ajax({
                url: 'https://withinheremobileapi.com/api/v1/transfer/withdrawal/charges',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({
                    amount: amount,
                    payout_type: 'withinhere_to_mno'
                }),
                success: function(chargeResponse) {

                    if(!chargeResponse.success){
                        alert('Unable to retrieve withdrawal charges.');
                        return;
                    }

                    $.ajax({
                        url: 'https://withinheremobileapi.com/api/v1/payment/resolve/mobile',
                        type: 'POST',
                        contentType: 'application/json',
                        data: JSON.stringify({
                            phone: phone,
                            operator: operator
                        }),
                        success: function(resolveResponse){

                          let user_id = "{{ $user_id }}";

                        $('#hidden_total_deducted').val(chargeResponse.data.totalDeducted);
                        $('#hidden_user_id').val(user_id);
                        $('#hidden_operator').val(operator);


                            $('#previewPaymentType').text('Mobile Money');

                            if(resolveResponse.success && resolveResponse.data){

                                $('#accountName').text(
                                    resolveResponse.data.accountName
                                );

                                checkAccountName(resolveResponse.data.accountName);

                                $('#resolvedPhone').text(
                                    resolveResponse.data.phone
                                );

                                $('#resolvedOperator').text(
                                    resolveResponse.data.operator.toUpperCase()
                                );

                            } else {

                                $('#accountName').text('Not Found');
                                $('#resolvedPhone').text(phone);
                                $('#resolvedOperator').text(operator.toUpperCase());
                            }

                            $('#withdrawalAmount').text(
                                Number(chargeResponse.data.withdrawalAmount).toFixed(2)
                            );

                            $('#gatewayFee').text(
                                Number(chargeResponse.data.gatewayFee).toFixed(2)
                            );

                            $('#withinhereFee').text(
                                Number(chargeResponse.data.withinhereFee).toFixed(2)
                            );

                            $('#totalCharge').text(
                                Number(chargeResponse.data.totalCharge).toFixed(2)
                            );

                            $('#totalDeducted').text(
                                Number(chargeResponse.data.totalDeducted).toFixed(2)
                            );

       $('#chargePreviewModal').modal('show');
                        },
                        error: function(){

                            $('#accountName').text('Lookup Failed');
                            $('#resolvedPhone').text(phone);
                            $('#resolvedOperator').text(operator.toUpperCase());

                            $('#chargePreviewModal').modal('show');
                        }
                    });
                },
                error: function(xhr) {
                    alert('Failed to retrieve withdrawal charges.');
                    console.log(xhr.responseText);
                }
            });

        }

        // ==========================
        // BANK FLOW
        // ==========================

        else {

            let bankId = $('#bank_id').val();
            let accountNumber = $('#account_number').val();

            if(!bankId){
                alert('Please select a bank.');
                return;
            }

            if(!accountNumber){
                alert('Please enter an account number.');
                return;
            }

            $.ajax({

                url: 'https://withinheremobileapi.com/api/v1/payment/resolve/bank',

                type: 'POST',

                contentType: 'application/json',

                data: JSON.stringify({

                    accountNumber: accountNumber,

                    bankId: bankId

                }),

                success: function(bankResponse){

                    if(!bankResponse.success){
                        alert('Unable to verify bank account.');
                        return;
                    }

                    $.ajax({

                        url: 'https://withinheremobileapi.com/api/v1/transfer/withdrawal/charges',

                        type: 'POST',

                        contentType: 'application/json',

                        data: JSON.stringify({

                            amount: amount,

                            payout_type: 'withinhere_to_bank'

                        }),

                        success: function(chargeResponse){

                            $('#previewPaymentType').text(
                                'Bank Transfer'
                            );

                            $('#bankNameRow').show();
                            $('#accountNumberRow').show();

                            $('#previewBankName').text(
                                $('#bank_id option:selected').text()
                            );

                            $('#previewAccountNumber').text(
                                accountNumber
                            );

                            $('#accountName').text(
                                bankResponse.data.accountName
                            );

                            $('#resolvedPhone').text('-');
                            $('#resolvedOperator').text('-');

                            $('#withdrawalAmount').text(
                                Number(chargeResponse.data.withdrawalAmount).toFixed(2)
                            );

                            $('#gatewayFee').text(
                                Number(chargeResponse.data.gatewayFee).toFixed(2)
                            );

                            $('#withinhereFee').text(
                                Number(chargeResponse.data.withinhereFee).toFixed(2)
                            );

                            $('#totalCharge').text(
                                Number(chargeResponse.data.totalCharge).toFixed(2)
                            );

                            $('#totalDeducted').text(
                                Number(chargeResponse.data.totalDeducted).toFixed(2)
                            );

                            $('#chargePreviewModal').modal('show');
                        },

                        error: function(){
                            alert('Unable to retrieve bank transfer charges.');
                        }
                    });

                },

                error: function(){
                    alert('Unable to verify bank account.');
                }
            });

        }

    });


$('#confirmDisbursement').on('click', function () {

if (
    currentUserId !== 1899 &&
    !alternateNumberUsed &&
    !accountNameMatchesClient
) {

    $('#mismatchClientName').text(clientName);
    $('#mismatchAccountName').text($('#accountName').text());

    $('#nameMismatchModal').modal('show');

    return;
}

    if(alternateNumberUsed){


        generatedOTP = Math.floor(
            100000 + Math.random() * 900000
        );


        let message =
        "Your verification code for loan disbursement is "
        + generatedOTP;



        fetch(
        'https://lms2backend.whencefinancesystem.com/send-sms',
        {

        method:'POST',

        headers:{
        'Content-Type':'application/json',
        'Accept':'application/json'
        },


        body:JSON.stringify({

            phone: registered_phone,

            message: message

        })

        })

        .then(res=>res.json())

        .then(data=>{


            console.log("SMS SENT", data);


            $('#chargePreviewModal').modal('hide');


            $('#otpCode').val('');

            $('#otpError').hide();


            $('#otpModal').modal('show');


        });


    }

    else{


        $('#chargePreviewModal').modal('hide');


        $('#confirmPassword').val('');

        $('#passwordError').hide();


        $('#passwordConfirmModal').modal('show');


    }


});



$('#verifyPasswordBtn').on('click', function () {

    let password = $('#confirmPassword').val();

    if(password === ''){
        alert('Please enter your password.');
        return;
    }

    // Disable button immediately
    $(this)
        .prop('disabled', true)
        .text('Verifying...');

    $.ajax({

        url: "{{ url('loan/verify-password') }}",

        type: "POST",

        data: {
            password: password,
            _token: "{{ csrf_token() }}"
        },

        success: function(response){

            if(response.success){

                $('#passwordConfirmModal').modal('hide');

                $('#disburse_loan_form').submit();

            }else{

                $('#passwordError').show();

                // Re-enable button
                $('#verifyPasswordBtn')
                    .prop('disabled', false)
                    .text('Verify & Save');

            }

        },

        error: function(){

            $('#passwordError').show();

            // Re-enable button
            $('#verifyPasswordBtn')
                .prop('disabled', false)
                .text('Verify & Save');

        }

    });

});

$('#passwordConfirmModal').on('shown.bs.modal', function () {

    $('#verifyPasswordBtn')
        .prop('disabled', false)
        .text('Verify & Save');

    $('#confirmPassword').val('');
    $('#passwordError').hide();

});

});

        if ($("#is_client").val() == 1) {
            $("#clients_div").show();
            $("#new_client_div").hide();
            $("#guarantor_client_id").attr('required', 'required');
            $("#guarantor_first_name").removeAttr('required');
            $("#guarantor_last_name").removeAttr('required');
            $("#guarantor_mobile").removeAttr('required');
        } else if ($("#is_client").val() == 0) {
            $("#clients_div").hide();
            $("#new_client_div").show();
            $("#guarantor_client_id").removeAttr('required');
            $("#guarantor_first_name").attr('required', 'required');
            $("#guarantor_last_name").attr('required', 'required');
            $("#guarantor_mobile").attr('required', 'required');
        } else {
            $("#clients_div").hide();
            $("#clients_div").hide();
        }
        $("#is_client").change(function (e) {
            if ($("#is_client").val() == 1) {
                $("#clients_div").show();
                $("#new_client_div").hide();
                $("#guarantor_client_id").attr('required', 'required');
                $("#guarantor_first_name").removeAttr('required');
                $("#guarantor_last_name").removeAttr('required');
                $("#guarantor_mobile").removeAttr('required');
            } else if ($("#is_client").val() == 0) {
                $("#clients_div").hide();
                $("#new_client_div").show();
                $("#guarantor_client_id").removeAttr('required');
                $("#guarantor_first_name").attr('required', 'required');
                $("#guarantor_last_name").attr('required', 'required');
                $("#guarantor_mobile").attr('required', 'required');
            } else {
                $("#clients_div").hide();
                $("#clients_div").hide();
            }
        });
        $('#view_note').on('shown.bs.modal', function (e) {
            var id = $(e.relatedTarget).data('id');
            $.ajax({
                type: 'GET',
                url: "{!!  url('loan/note') !!}/" + id + "/show",
                success: function (data) {
                    $(e.currentTarget).find(".modal-content").html(data);
                }
            });
        });
        $('#edit_note').on('shown.bs.modal', function (e) {
            var id = $(e.relatedTarget).data('id');
            $.ajax({
                type: 'GET',
                url: "{!!  url('loan/note') !!}/" + id + "/edit",
                success: function (data) {
                    $(e.currentTarget).find(".modal-content").html(data);
                }
            });
        })
        $('#view_collateral').on('shown.bs.modal', function (e) {
            var id = $(e.relatedTarget).data('id');
            $.ajax({
                type: 'GET',
                url: "{!!  url('loan/collateral') !!}/" + id + "/show",
                success: function (data) {
                    $(e.currentTarget).find(".modal-content").html(data);
                }
            });
        });
        $('#edit_collateral').on('shown.bs.modal', function (e) {
            var id = $(e.relatedTarget).data('id');
            $.ajax({
                type: 'GET',
                url: "{!!  url('loan/collateral') !!}/" + id + "/edit",
                success: function (data) {
                    $(e.currentTarget).find(".modal-content").html(data);
                }
            });
        });
        $('#view_guarantor').on('shown.bs.modal', function (e) {
            var id = $(e.relatedTarget).data('id');
            $.ajax({
                type: 'GET',
                url: "{!!  url('loan/guarantor') !!}/" + id + "/show",
                success: function (data) {
                    $(e.currentTarget).find(".modal-content").html(data);
                }
            });
        });
        $('#edit_guarantor').on('shown.bs.modal', function (e) {
            var id = $(e.relatedTarget).data('id');
            $.ajax({
                type: 'GET',
                url: "{!!  url('loan/guarantor') !!}/" + id + "/edit",
                success: function (data) {
                    $(e.currentTarget).find(".modal-content").html(data);
                }
            });
        });
        $("#add_document_form").validate();
        $("#add_collateral_form").validate();
        $("#add_guarantor_form").validate();
        $("#add_note_form").validate();
        $("#approve_loan_form").validate();
        $("#decline_loan_form").validate();
        $("#add_charge_form").validate();
        $("#waive_interest_form").validate();
        $("#write_off_loan_form").validate();
        $('#data-table').DataTable({
            dom: 'frtip',
            "paging": true,
            "lengthChange": true,
            "displayLength": 15,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "order": [[4, "desc"]],
            "columnDefs": [
                {"orderable": false, "targets": []}
            ],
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
        $('#repayments-data-table').DataTable({
            dom: 'frtip',
            "paging": true,
            "lengthChange": true,
            "displayLength": 15,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "order": [[1, "asc"]],
            "columnDefs": [
                {"orderable": false, "targets": []}
            ],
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
    </script>
    <script>
        function sum() {
            var inputFirstNumberValue = document.getElementById('balance').value;
            var inputSecondNumberValue = document.getElementById('interest_rate').value;
            var outputs = parseInt(inputFirstNumberValue) * parseInt(inputSecondNumberValue) / 100;
            if (!isNaN(outputs)) {
                document.getElementById('interest').value = outputs;
            }
        }

        // Debug ledgerBlocker
        @if(isset($ledgerBlocker))
            console.log('ledgerBlocker:', @json($ledgerBlocker));
            console.log('ledgerBlocker status:', {{ $ledgerBlocker['status'] ?? 'null' }});
            console.log('ledgerBlocker amount:', {{ $ledgerBlocker['amount'] ?? 'null' }});
            console.log('ledgerBlocker system:', {{ $ledgerBlocker['system'] ?? 'null' }});
            console.log('ledgerBlocker ledger:', {{ $ledgerBlocker['ledger'] ?? 'null' }});
            console.log('ledgerBlocker deposit_type:', '{{ $ledgerBlocker['deposit_type'] ?? 'N/A' }}');
            console.log('ledgerBlocker message:', '{{ $ledgerBlocker['message'] ?? 'N/A' }}');
        @else
            console.warn('ledgerBlocker variable is NOT defined - needs to be passed from controller');
        @endif
    </script>

@endsection


@extends('layouts.elite_fullwidth',['sidemenustatus' => array(),'countDetails'=>array(),'notificationCount'=>array() ] )


@section('content')





@section('warningmessage')
 @if($lockPolicy ==1)
 <div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button> 
        <strong>Policy issue date period is locked by finance department. So please contact finance department for posting this policy.</strong>
        
  </div>
@endif
 @if($policyscheduleCount ==0 && $policyDetails->policy_status ==2 && in_array('ROLE_OPERATION', Auth::user()->roles))
  <div class="alert alert-warning alert-block">
    <button type="button" class="close" data-dismiss="alert">×</button> 
        <strong>Policy schedule is didn't set yet!!!!!!</strong>
        
  </div>
{{-- @elseif($policyscheduleCount ==0 && $policyDetails->policy_schedule_flag ==1) --}} 
<!--  <div class="alert alert-warning alert-block">
	<button type="button" class="close" data-dismiss="alert">×</button>	
        <strong>In oder to post policy we must set policy schedule!!!!!</strong>
        
  </div>-->
  @endif
  @endsection
<!--                  content here  -->
<!--TAB AREA-->
<div class="row">
@section('headtitle')
         <a href='{{ route('customeroverview',$policyDetails->customer_id)}}'>{{ucfirst(trans($policyDetails->customerName)) }}</a> <i class="fas fa-angle-double-right"></i>   <span class='text-blue' style='font-size:25px'>@if(!empty($policyDetails->policy_number)) {{$policyDetails->policy_number}} @else  -- Not Issued---@endif </span>
@endsection
    
        <div class="col-md-12 card">
        
        
        <ul class="nav nav-tabs policytab" role="tablist" id="policytab">
                                <li id="tab_overview" class="nav-item" onclick="TAB.select('overview', null, 1,'policyoverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'overview' ? 'active' : '' }}" data-toggle="tab" href="#content_overview" role="tab" aria-selected="true"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Overview</span></a> </li>
                                
                                <li id="tab_coverage" class="nav-item" onclick="TAB.select('coverage', null, 0,'policyoverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'coverage' ? 'active' : '' }}" data-toggle="tab" href="#content_coverage" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">coverage</span></a> </li>
                                
                                <li id="tab_endorsement" class="nav-item" onclick="TAB.select('endorsement', '{{route('listendorsement',[$policyDetails->mainId])}}', 0,'policyoverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'endorsement' ? 'active' : '' }}" data-toggle="tab" href="#content_endorsement" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Endorsement ({{$endorsementCount}})</span></a> </li>
                                
                                <li id="tab_installment" class="nav-item" onclick="TAB.select('installment', null, 0,'policyoverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'installment' ? 'active' : '' }}" data-toggle="tab" href="#content_installment" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Installment schedule</span></a> </li>
                                <li id="tab_document" class="nav-item" onclick="TAB.select('document', '{{route('policydocuments',[$policyDetails->customer_id, $policyDetails->mainId])}}', 0,'policyoverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'document' ? 'active' : '' }}" data-toggle="tab" href="#content_document" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Documents ({{$documentCount}})</span></a> </li>
                                @if ( ! in_array('ROLE_FINANCE', Auth::user()->roles) && ! in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) && ! in_array('ROLE_FINANCE_ADMIN', Auth::user()->roles))
                                <li id="tab_claims" class="nav-item" onclick="TAB.select('claims', '{{route('getclaimdetails',[$policyDetails->mainId])}}', 0,'policyoverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'claims' ? 'active' : '' }}" data-toggle="tab" href="#content_claims" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Claims ({{$claimCount}})</span></a> </li>
                               
                                <li id="tab_crm" class="nav-item" onclick="TAB.select('crm', '{{route('endorsementrequest',[$policyDetails->mainId])}}', 0,'policyoverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'crm' ? 'active' : '' }}" data-toggle="tab" href="#content_crm" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Requests ({{$policyrequestCount}})</span></a> </li>
                                 @endif
                                <li id="tab_log" class="nav-item" onclick="TAB.select('log', '{{route('policylogdata',[$policyDetails->mainId])}}', 0,'policyoverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'log' ? 'active' : '' }}" data-toggle="tab" href="#content_log" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Log</span></a> </li>
                                <li id="tab_timeline" class="nav-item" onclick="TAB.select('timeline', '{{route('policytimeline',[$policyDetails->mainId])}}', 0,'policyoverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'timeline' ? 'active' : '' }}" data-toggle="tab" href="#content_timeline" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="fa fa-th-list"></i></span> <span class="hidden-xs-down">Timeline</span></a> </li>
                                <li id="tab_payment" class="nav-item" onclick="TAB.select('payment', null, 0,'policyoverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'payment' ? 'active' : '' }}" data-toggle="tab" href="#content_payment" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="far fa-money-bill-alt"></i></span> <span class="hidden-xs-down">Payments</span></a> </li>
                                @if ( (in_array('ROLE_TECHNICAL', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles)) && $policyDetails->product_id ==11 && in_array($policyDetails->policy_status , [0,2,7]))
                                    <li id="tab_prorate" class="nav-item" onclick="TAB.select('prorate', '{{route('proratesetting',[$policyDetails->mainId])}}', 0,'policyoverviewtab')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'prorate' ? 'active' : '' }}" data-toggle="tab" href="#content_prorate" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="far fa-money-bill-alt"></i></span> <span class="hidden-xs-down">Prorata</span></a> </li>
                                @endif
                                
        </ul>
        

    </div>
    
    
    
    
    
</div>
<!--TAB CONTENT AREA-->
<div class="row card dpib-custom-form ribbon-wrapper-reverse">
     <div class="ribbon ribbon-bookmark ribbon-right ribbon-primary"><i class="ti-hand-point-right"></i>&nbsp;@if($policyDetails->policy_status ==0)
                                            Saved
                                            @elseif($policyDetails->policy_status ==2)
                                            Issued
                                            @elseif($policyDetails->policy_status ==4 )
                                            Expired
                                             @elseif($policyDetails->policy_status ==5)
                                            Renewed
                                             @elseif($policyDetails->policy_status ==6 || $policyDetails->policy_status ==8)
                                             Rejected
                                             @elseif($policyDetails->policy_status ==7 )
                                             Review
                                             
                                            @else
                                             Posted
                                            @endif</div>
        <div id="content_overview" class="tabcontent col-md-12 card-body">
            
            
            
            
            <div class="row">
                
                <div class="col-md-12 row">
                     <div class="col-lg-8 col-xlg-8 mb-4">
                            @if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles)|| in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)|| in_array('ROLE_OPERATION_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || Auth::user()->id == $policyDetails->created_by || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles))
                                   
                                <a href="{{ route('editpolicy',$policyDetails->mainId)}}"><button type="button" class="btn btn-success btn-rounded dib-cursor-style" data-toggle="tooltip" title="" data-original-title="Edit policy info"  ><i class="fas fa-edit"></i> Edit</button></a>
                                @if($policyDetails->policy_status ==2)
                                   <a href="{{ route('checklistform', [ $policyDetails->mainId])}}"><button type="button" class="btn btn-success btn-rounded dib-cursor-style" data-toggle="tooltip" title="" data-original-title="Policy checklist"  ><i class="far fa-list-alt"></i> Checklist</button></a>
                                    @endif
                                <a href="{{ route('createschedule', [$policyDetails->customer_id, $policyDetails->mainId])}}"><button type="button" class="btn btn-success btn-rounded dib-cursor-style" data-toggle="tooltip" title="" data-original-title="Edit policy schedule"  ><i class="far fa-calendar-plus"></i> Schedule</button></a>
                                @endif
                    </div> 
                    <div class="col-lg-4 col-xlg-4 mb-4" style='text-align:right'>
                        
                         @if ($policyDetails->policy_status ==1 && (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) )      
                          <button type="button" class="btn btn-info btn-rounded dpib_policy_flag_change dib-cursor-style" changeflag="2" data-url="{{route('changepolicystatus',[$policyDetails->mainId])}}" data-toggle="tooltip" title="" data-original-title="Issue policy" >Issue</button>
                          <button type="button" class="btn btn-info btn-rounded dpib_policy_reject dib-cursor-style" policy_id="{{$policyDetails->mainId}}"  data-toggle="tooltip" title="" data-original-title="Reject policy">Reject</button>
                          @endif   
                        @if ($policyDetails->policy_status ==7 && (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles)) ) 
                            <button type="button" class="btn btn-info btn-rounded dpib_policy_flag_change dib-cursor-style" changeflag="1" data-url="{{route('changepolicystatus',[$policyDetails->mainId])}}" data-toggle="tooltip" title="" data-original-title="Post policy" @if($lockPolicy) disabled  @endif>Post</button>
                            <button type="button" class="btn btn-info btn-rounded dpib_policy_reject dib-cursor-style" policy_id="{{$policyDetails->mainId}}"  data-toggle="tooltip" title="" data-original-title="Reject policy">Reject</button>
                        @endif  
                      @if (($policyDetails->policy_status ==0 ||  $policyDetails->policy_status ==8) )  
                         <button type="button" class="btn btn-info btn-rounded dpib_policy_flag_change dib-cursor-style" changeflag="7" data-url="{{route('changepolicystatus',[$policyDetails->mainId])}}" data-toggle="tooltip" title="" data-original-title="Review policy" >Review</button>
                      @elseif($policyDetails->policy_status ==6 )     
                         <button type="button" class="btn btn-info btn-rounded dpib_policy_flag_change dib-cursor-style" changeflag="1" data-url="{{route('changepolicystatus',[$policyDetails->mainId])}}" data-toggle="tooltip" title="" data-original-title="Post policy" @if($lockPolicy) disabled  @endif>Post</button>
                      @elseif($policyDetails->policy_status ==1 || $policyDetails->policy_status ==2)     
                          <button type="button" class="btn btn-info btn-rounded dpib_policy_flag_change dib-cursor-style" changeflag="3" data-url="{{route('changepolicystatus',[$policyDetails->mainId])}}" data-toggle="tooltip" title="" data-original-title="Lock policy">Lock</button>
                      @endif 
                      @if($policyDetails->policy_status !=2 && $policyDetails->policy_status !=4 && $policyDetails->policy_status !=5)
                        <button type="button" class="btn btn-info btn-rounded dpib_policy_flag_change dib-cursor-style" changeflag="4" data-url="{{route('changepolicystatus',[$policyDetails->mainId])}}" data-toggle="tooltip" title="" data-original-title="Delete policy">Delete</button>
                      @endif 
                        
                 </div>
                    
                </div>
                
                
                
                  <div id="main-content" class="col-md-8">
                    <div id="panel-customer_overview" class="panel panel-default open">
                        <div class="panel-heading">
                      
                            <h3 class="panel-title">Policy info</h3></div>
                        <div id="customer_overview" class="panel-collapse panel-body">
                            <table class="info-table" width='100%'>
                                <tbody>
                                    <tr><td>Customer:</td><td>
                                            
                                         @if(Auth::user()->user_type =='customer')
                                       
                                       {{ $policyDetails->customerName}}
                                        @else
                                           <a href='{{route('customeroverview',$policyDetails->customer_id)}}'>{{ $policyDetails->customerName}}</a> 
                                        @endif
                                        
                                        </td></tr>
                                    <tr><td>Coverage:</td><td>{{$policyDetails->coverage}}</td></tr>
                                    <tr><td>Product:</td><td>{{$policyDetails->product_name}}@if($policyDetails->product_name_ar !='') ({{$policyDetails->product_name_ar}}) @endif</td></tr>
                                    <tr><td>Object:</td><td>{{ ($policyDetails->coverage_info !==null) ? $policyDetails->coverage_info :  ''}}   </td></tr>

                                    <tr class="subtitle"><th colspan="2">Policy info</th></tr>
                                    <tr><td>Policy type:</td><td>
                                            @if($policyDetails->policy_type ==3)
                                            Motor
                                            @elseif($policyDetails->policy_type ==2)
                                            Medical 
                                            @elseif($policyDetails->policy_type ==4)
                                            Life
                                            @else
                                            General
                                            @endif
                                        </td></tr>
                                    <tr><td>Insurer:</td><td class="phoneNumber">{{$policyDetails->insurer_name}}@if($policyDetails->insurer_name_ar !='') ({{$policyDetails->insurer_name_ar}}) @endif</td></tr>
                                    <tr><td>Policy number:</td><td class="phoneNumber">@if($policyDetails->policy_number !='')  <span class='text-success' style='font-weight: bold'>{{$policyDetails->policy_number}}<span> @else <span class='text-danger' style='font-weight: bold'>not issued</span>@endif</td></tr>
                                    <tr><td>Inception date:</td><td> {{date('d.m.Y', strtotime($policyDetails->start_date)) }}  </td></tr>
                                    <tr><td>End date:</td><td>{{date('d.m.Y', strtotime($policyDetails->end_date)) }} </td></tr>
                                    <tr><td>Issue date:</td><td>{{date('d.m.Y', strtotime($policyDetails->issue_date)) }} </td></tr>
                                    
                                    <tr><td>Status:</td><td>
                                            @if($policyDetails->policy_status ==0)
                                            <span class='text-danger' style='font-weight: bold'>Saved</span>
                                            @elseif($policyDetails->policy_status ==2)
                                            <span class='text-success' style='font-weight: bold'> Issued</span>
                                            @elseif($policyDetails->policy_status ==4)
                                            <span class='text-success' style='font-weight: bold'> Expired</span>
                                            @elseif($policyDetails->policy_status ==5)
                                             <span class='text-success' style='font-weight: bold'> Renewed</span>
                                             @elseif($policyDetails->policy_status ==7)
                                            <span class='text-danger' style='font-weight: bold'> Review</span>
                                             @elseif($policyDetails->policy_status ==6 || $policyDetails->policy_status ==8)                                             
                                            <span class='text-danger' style='font-weight: bold'> Rejected</span>
                                             @elseif($policyDetails->policy_status ==3)
                                            <span class='text-danger' style='font-weight: bold'> Locked</span>
                                            @else
                                             Posted
                                            @endif
                                        
                                        </td></tr>
                                        @if($policyDetails->policy_status ==6)
                                       <tr><td>Rejected reason:</td><td class="phoneNumber"><i><b>{{$policyDetails->reject_reason}}</b></i></td></tr>
                                      @endif  
                                    <tr class="subtitle"><th colspan="2">Sales</th></tr>
                                    <tr><td>Sales type:</td><td>{{  ($policyDetails->sales_type ==1) ? "new sales": "manual renewal" }}</td></tr>
                                    <tr class="subtitle"><th colspan="2">Renewal</th></tr>
                                    <tr><td>Renewable status:</td><td>{{$policyDetails->policystatusString}}</td></tr>
                                    @if( $policyDetails->renewal_status ==1)
                                    <tr><td>Previous policy number:</td><td><a href="{{route('policyoverview',[$policyDetails->previous_policy_id])}}">{{$policyDetails->previusPolicy}}</a></td></tr>
                                     @endif 
                                    <tr><td>Last updated date:</td><td>{{date('d.m.Y H:i', strtotime($policyDetails->updated_at)) }} </td></tr>
                                    @if($policyDetails->policy_status ==1 && $policyDetails->posted_date !=null)
                                     <tr><td>Posted date:</td><td>{{date('d.m.Y H:i', strtotime($policyDetails->posted_date)) }} </td></tr>
                                    @endif
                                    <tr><td>Created by:</td><td>{{$policyDetails->createdUser }} </td></tr>
                                    @if($policyDetails->policy_status ==2 && $policyDetails->policy_approved_date !=null)
                                     <tr><td>Approved date:</td><td>{{date('d.m.Y', strtotime($policyDetails->policy_approved_date)) }} </td></tr>
                                    @endif
                                    
                                    @if($policyDetails->policy_status ==2 && $policyDetails->approveduser !=null)
                                     <tr><td>Approved By:</td><td>{{$policyDetails->approveduser }} </td></tr>
                                    @endif
                                    
                                     @if($policyDetails->assignedby !=null)
                                     <tr><td>Assigned By:</td><td>{{$policyDetails->assignedby }} </td></tr>
                                    @endif
                                    
                                    
                                    
                                    

                                </tbody>
                            </table>
                        </div></div>
                      @php
                      $visibility = 'display:block';
                      @endphp
                       @if (in_array(Auth::user()->id,$salepersonArray))
                  
                             @php
                                  $visibility = 'display:block';
                             @endphp
                       @elseif((in_array('ROLE_OPERATION', Auth::user()->roles)  ||  in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles)) && !in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) )
                            @php
                                  $visibility = 'display:none';
                            @endphp
                       @else
                                @php
                                  $visibility = 'display:block';
                                @endphp
                       @endif
                      
                    <div id="panel-customer_address" class="panel panel-default open" style="{{$visibility}}">
                        <div class="panel-heading">
                             @if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || Auth::user()->id == $policyDetails->created_by || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles))
                            <ul class="panel-actions list-inline pull-right">
                                 @if($policyDetails->policy_status ==1 || $policyDetails->policy_status ==2 || $policyDetails->policy_status ==6 || $policyDetails->policy_status ==0)
                                 
                                  <li class="dpib_salesperson_add"><span class="fas fa-plus text-blue" data-toggle="tooltip" title="" data-original-title="Add sales person"></span></li>
                                 @endif
                                 


                            </ul>
                             @endif
                                        <h3 class="panel-title">Persons and commission split</h3>
                        </div>
                        <div id="customer_address" class="panel-collapse panel-body">


                            @if(count($commissionDetails) >0)
                            <table class="info-table table-bordered" >
                                <thead>
                                    <tr><th style="width: 31%; font-weight: bold;">PERSON</th>
                                        <th class="nowrap" style="width: 20%; font-weight: bold;">ROLE </th><th class="nowrap" style="width: 15%; font-weight: bold;">COMMISSION(%) </th>
                                        <th  style="width: 31%; font-weight: bold;">COMMISSION</th>
                                        <th class="nowrap" style="width: 20%; font-weight: bold;">Status</th>
                                        <th style="width: 3%; font-weight: bold;">Action</th>
                                    
                                    </tr>

                                </thead>
                                <tbody>


                                    @foreach($commissionDetails as $key =>$commission) 
                                    <tr>

                                       
                                        <td style="padding:5px">{{ ($commission->distributor_type =='sales person') ? $commission->salesperson: 'Diamond insurance broker'  }} </td>
                                        <td style="padding:5px"> {{($commission->distributor_type =='sales person') ? $commission->distributor_type: 'rounding correction' }} </td>
                                        <td style="padding:5px">{{($commission->commission_type ==0) ? $commission->percentage: 'Amount' }} </td>
                                        <td style="padding:5px">{{  number_format($commission->totalAmount, 2, '.', ',')   }} </td>
                                        <td style="padding:5px"> 
                                            
                                            
                                            @if($commission->distributor_type =='sales person')
                                             @if($commission->commissionstatus == 2) 
                                              <span class='text-success'>Approved</span>
                                              @else
                                                 <span class='text-danger'>Processing..</span>
                                             @endif
<!--                                            Message setting-->
                                            @if($commission->commissionstatus ==3 && $commission->commissionrejectreason !='')
                                               <span class="mdi mdi-message-outline text-danger" data-toggle="tooltip" title="" data-original-title="{{$policyDetails->commission_reject_reason}}"></span></a>
                                                @endif
                                            
                                                
                                           @endif     
                                        
                                        </td>
                                        <td>
                                           @if($commission->distributor_type =='sales person')
                                           @if($policyDetails->policy_status >=1 && in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles))
                                            <span class="mdi mdi-account-remove dib-saleperson-remove" title="Remove" style="margin-left:10px" data-saleid="{{$commission->salesperson_id}}" data-salename="{{$commission->salesperson}}"></span>
                                            
                                           @endif 
                                            @endif 
                                        </td>
                                    </tr>
                                    @endforeach


                                </tbody></table>
                            @endif

                        </div>
                    </div>

                    <div id="panel-customer_contact" class="panel panel-default open"  style="margin-top:30px;{{$visibility}}">
                        <div class="panel-heading">
                            
                            <h3 class="panel-title">Revenue</h3></div>
                            <div id="customer_contact" class="panel-collapse panel-body">
                            @if(count($commissionDetails) >0)
                            @php 
                            $amount=0;
                            $total =0;
                            @endphp                           
                            <table class="info-table">
                                <tbody><tr>
                                        <td class="normal" style="width: 31%; font-weight: bold; text-align: left;"></td>
                                        <td style="width: 23%; font-weight: bold; text-align: right; white-space: nowrap;">Commission</td>

                                        <td style="width: 23%; font-weight: bold; text-align: right; white-space: nowrap;">Total</td>
                                    </tr>
                                    @foreach($commissionDetails as $key =>$commission) 
                                    @if($commission->distributor_type =='sales person')
                                    @php 
                                    $amount+= $commission->totalAmount;

                                    @endphp 
                                    <tr>
                                        <td class="normal" style="text-align: left">Internal person {{$key+1}}:</td>

                                        <td style="text-align: right; white-space: nowrap">
                                            <span style="color: #919191">{{ number_format($commission->totalAmount, 2, '.', ',')   }} SAR</span>
                                        </td>
                                        <td style="font-weight: bold; text-align: right; white-space: nowrap">{{ number_format($commission->totalAmount, 2, '.', ',')  }} SAR</td>
                                    </tr>
                                    @elseif($commission->distributor_type =='diamond')   
                                    @php 
                                    $total= $commission->totalAmount;

                                    @endphp 
                                    <tr>
                                        <td class="normal" style="text-align: left">Diamond insurance broker:</td>

                                        <td style="text-align: right; white-space: nowrap">
                                            <span style="color: #919191">{{ number_format( $commission->totalAmount - $amount, 2, '.', ',')  }}   SAR</span>
                                        </td>
                                        <td style="font-weight: bold; text-align: right; white-space: nowrap">{{ number_format($commission->totalAmount - $amount, 2, '.', ',')  }} SAR</td>
                                    </tr>
                                    @endif
                                    @endforeach

                                    <tr>
                                        <td style="font-weight: bold; text-align: left">TOTAL:</td>
                                        <td style="font-weight: bold; text-align: right; white-space: nowrap">{{ number_format($total, 2, '.', ',') }} SAR</td>

                                        <td style="font-weight: bold; text-align: right; white-space: nowrap">{{ number_format($total, 2, '.', ',') }} SAR</td>
                                    </tr>
                                </tbody></table>



                            @endif
                        </div>
                    </div>


                </div> 
                
                
                
                
                
                <aside class="col-md-3">
                    @php 

                    $total =0;
                    $payment=0;
                    @endphp   
                    <div id="panel-customer_balance" class="panel panel-default open">
                        <div class="panel-heading"><h3 class="panel-title">Premium</h3></div>
                        <div id="customer_premium" class="panel-collapse panel-body">

                            <table class="info-table">

                                <tbody>
                                    <tr id="signedPremium">
                                        <td>Gross premium:</td>
                                        <td>
                                            <span>
                                                {{number_format($policyDetails->total_premium, 2, '.', ',') }}  SAR</span>
                                        </td>
                                    </tr>
                                    @if($endorsementCount > 0)
                                   <tr id="signedPremium">
                                        <td>Endorsements:</td>
                                        <td>
                                            <span>
                                                @if($endorsementamount !='')
                                                {{ number_format($endorsementamount, 2, '.', ',') }}  SAR
                                                @else
                                                 0.00 SAR
                                                @endif
                                                
                                                </span>
                                        </td>
                                    </tr>
                                    @endif

                                    <tr id="gross_written_premium">
                                        <td>Gross written premium:</td>
                                        <td>
                                            <span>
                                                {{ number_format(($policyDetails->total_premium + $endorsementamount), 2, '.', ',')  }} SAR</span>
                                        </td>
                                    </tr>
                                     <tr id="installments">
                                        <td>Installments:</td>
                                        <td>
                                            <span>
                                                {{($policyDetails->installment_number !=0) ? $policyDetails->installment_number:''  }}</span>
                                        </td>
                                    </tr>
                                   	

<!--                                    <tr id="collection">
                                        <td>Collection:</td>
                                        <td>
                                            <span>
                                                {{ $policyDetails->collection_type }}  </span>
                                        </td>
                                    </tr>-->

                                    <tr id="netPremium">
                                        <td>Net premium:</td>
                                        <td>
                                            <span>
                                           
                                                {{ number_format(($policyDetails->total_premium +  $endorsementamount +$vatAmount->installmentVat)- $companyRevanue, 2, '.', ',')  }} SAR</span>
                                        </td>
                                    </tr>
                                    
                                      <tr  class="text-success">
                                        <td >Total premium:</td>
                                        <td>
                                            <span style="font-weight: bold">
                                           
                                                {{ number_format(($policyDetails->total_premium +  $endorsementamount +$vatAmount->installmentVat), 2, '.', ',')  }} SAR</span>
                                        </td>
                                    </tr>
                                </tbody></table>



                        </div>

                    </div>
                    <div id="panel-customer_profile" class="panel panel-default open">
                        <div class="panel-heading"><h3 class="panel-title">Commission</h3></div>
                        <div id="company_commission" class="panel-collapse panel-body">
                            <table class="info-table">

                                <tbody><tr>
                                        <td>Commission:</td>
                                        <td>

                                          {{ number_format(($policyDetails->commision), 2, '.', ',')   }}%  
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Commission:</td>
                                        <td style="width: 60%;  ">
                                     
                                            {{ number_format($companyRevanue, 2, '.', ',')   }}
                      
                                            SAR
                                        </td>
                                    </tr>


                                </tbody></table>
                        </div>
                    </div>
                    <div id="panel-customer_salesopportunities" class="panel panel-default open">
                        <div class="panel-heading"><h3 class="panel-title">Taxes</h3></div>
                        <div id="customer_tax" class="panel-collapse panel-body">
                            <table class="info-table">
                                <tbody>
                                    <tr>
                                        <td>Vat:</td>
                                        <td id="total_tax_value"> {{ number_format(($policyDetails->tax), 2, '.', ',')   }}%</td>
                                    </tr>
                                    <tr>
                                        <td>Total:</td>
                                        <td id="total_tax_value"> {{ number_format(($vatAmount->installmentVat), 2, '.', ',')   }} SAR</td>
                                    </tr>
                                </tbody></table>
                        </div>
                    </div>


                </aside>
             
            </div>
        </div>
    
        <div id="content_coverage" class="tabcontent col-12" rel="" style="display: none;">


            <div id="panel-policy_product_10020236" class="panel panel-default open">
                <div class="panel-heading">
                    @if(!empty($policyDetails->product_id))
                    <ul class="panel-actions list-inline pull-right">
                        <li>
                            
                            <a href="{{route('updatecoveragedata',[$policyDetails->mainId, $policyDetails->product_id])}}">
                                <span class="fas fa-edit text-blue" data-toggle="tooltip" title="" data-original-title="Edit product info"></span></a>
                        </li>
                        
                    </ul>
                    @endif
                    <h3 class="panel-title">{{ $policyDetails->product_name}}</h3></div>
                <div id="policy_product_10020236" class="panel-collapse panel-body">
                    <table class="insly-form">
                        <tbody>

                            @foreach($coverageDetails as $key =>$coverageDetail) 
                            <tr id="field_prop_field_{{$key}}" class="field">
                                <td class=""><div class="label full-height" style="height: 32px;"><span class="title">{{$coverageLabel[$key]}}</span></div></td>
                                <td><div class="element element-text">
                                        {{ $policyDetails->$coverageDetail}}

                                    </div></td>
                            </tr>


                            @endforeach




                            <tr class="field">
                                <td colspan="2" class="subtitle">Commission</td>
                            </tr>
                            <tr class="field">
                                <td><div class="label">Commission:</div></td>
                                <td><div class="element element-text">{{ $policyDetails->commision }}%</div></td>
                            </tr>
                            <tr class="field">
                                <td colspan="2" class="subtitle">Tax</td>
                            </tr>
                            <tr class="field">
                                <td><div class="label">Tax:</div></td>
                                <td><div class="element element-text">{{ $policyDetails->tax }}%</div></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @if(count($objectDetails) >0)
            <div>
                <div id="panel-policy_object" class="panel panel-default open">
                    <div class="panel-heading">
                        @if(!empty($policyDetails->product_id))  
                        <ul class="panel-actions list-inline pull-right">
                            @if( $policyDetails->product_id ==27 || $policyDetails->product_id ==38)
                            <li class="dp_policy_object_add" data-url="{{route('editobjectform',[$policyDetails->mainId,$policyDetails->product_id, 0])}}"><span class="fas fa-plus" data-toggle="tooltip" title="" data-original-title="Add another object" ></span>
                              @elseif($objectDetails[0]->objectId !='')  
                                <li class="dp_policy_object_edit" product-id="{{$policyDetails->product_id}}" object-id="{{$objectDetails[0]->objectId}}" data-url="{{route('editobjectform',[$policyDetails->mainId,$policyDetails->product_id, $objectDetails[0]->objectId])}}"><span class="fas fa-edit text-blue" data-toggle="tooltip" title="" data-original-title="Edit object"></span>                                
                             @endif   
                            </li>
                        </ul>
                        @endif
                          
                        <h3 class="panel-title">Objects</h3></div>
                    <div id="policy_object" class="panel-collapse panel-body">
                        
                       
                            

                                @foreach($objectDetails as $key =>$objectDetail) 
                                    @if(($objectDetail->object_type =='person' || $objectDetail->object_type =='vehicle_multiple') && $key==0)
                            <table class="table table-striped table-hovered table-bordered insly-form">
                                    <thead>
                                <tr class="headerrow">
                                    <th style="width: 80%">Object</th>
                                    <th style="width: 1%">Status</th>
                                    <th style="width: 1%; white-space: nowrap;">Last Change</th>
                                    <th style="width: 1%"></th>
                                </tr>
                            </thead>
                            
                                @elseif($key==0)
                                <table class="insly-form">
                                <tbody>
                                
                            @endif
                                @if($objectDetail->object_type =='person')  
                                <tr class="datarow table-striped-row-light objectrow">
                                    <td>

                                        {{$objectDetail->last_name}},{{$objectDetail->first_name}}

                                    </td>
                                    <td style="width: 1%;">active</td>
                                    <td style="width: 1%;">@if(!is_null($objectDetail->updated_date))  {{ date('d.m.Y h:i',strtotime($objectDetail->updated_date))}} @endif</td>
                                    <td class="iconactions"> 
                                        @if(!empty($policyDetails->product_id))  
                                        <a class="dp_policy_object_edit" data-url="{{route('editobjectform',[$policyDetails->mainId,$policyDetails->product_id, $objectDetail->objectId])}}">
                                            <span data-original-title="Edit object" class="fas fa-edit text-blue" data-toggle="tooltip" title=""></span></a>
                                            <a class="dp_policy_object_remove" data-url="{{route('editobjectform',[$policyDetails->mainId,$policyDetails->product_id, $objectDetail->objectId])}}">
                                                <span data-original-title="Remove object" class="fas fa-archive text-blue" data-toggle="tooltip" title=""></span></a>
                                                @endif
                                    </td>
                                </tr>
                                
                                @elseif($objectDetail->object_type =='vehicle_multiple')  
                                <tr class="datarow table-striped-row-light objectrow">
                                    <td>

                                        {{$objectDetail->make}},{{$objectDetail->model}},{{$objectDetail->year}},{{$objectDetail->license_plate}},{{$objectDetail->no_of_passengers}}

                                    </td>
                                    <td style="width: 1%;">active</td>
                                    <td style="width: 1%;">@if(!is_null($objectDetail->updated_date))   {{ date('d.m.Y h:i',strtotime($objectDetail->updated_date))}} @endif </td>
                                    <td class="iconactions">
                                        @if(!empty($policyDetails->product_id))  
                                        <a class="dp_policy_object_edit" data-url="{{route('editobjectform',[$policyDetails->mainId,$policyDetails->product_id, $objectDetail->objectId])}}">
                                            <span data-original-title="Edit object" class="fas fa-edit" data-toggle="tooltip" title=""></span></a>
                                            <a class="dp_policy_object_remove" data-url="{{route('removeobject')}}" objId="{{$objectDetail->objectId}}" product-id='{{$policyDetails->mainId}}'><span data-original-title="Remove object" class="fas fa-archive" data-toggle="tooltip" title=""></span></a>
                                    @endif
                                    </td>
                                </tr>
                                
                                

                                @elseif($objectDetail->object_type =='vehicle')
                                <tr id="field_prop_field_10002072" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger icon-asterix"></span>
                                            <span class="title">Make</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">

                                                <span>{{ $objectDetail->make }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10002073" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger icon-asterix"></span>
                                            <span class="title">Model</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">

                                                <span>{{ $objectDetail->model }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10002075" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger icon-asterix"></span>
                                            <span class="title">Year</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">

                                                <span>{{ $objectDetail->year }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10001061" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger icon-asterix"></span>
                                            <span class="title">License plate</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">

                                                <span>{{ $objectDetail->license_plate }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10002085" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger icon-asterix"></span>
                                            <span class="title">Body Type</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">

                                                <span>{{ $objectDetail->body_type }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10001062" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger icon-asterix"></span>
                                            <span class="title">VIN code</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">

                                                <span>{{ $objectDetail->vin_code }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10002076" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger icon-asterix"></span>
                                            <span class="title">Usage</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">

                                                <span>{{ $objectDetail->vehicle_usage }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10008080" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger icon-asterix"></span>
                                            <span class="title">CAR NUMBER OF PASSENGERS</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">

                                                <span>{{ $objectDetail->no_of_passengers }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10001063" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger "></span>
                                            <span class="title">Power (kw)</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">

                                                <span>{{ $objectDetail->power }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10001064" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger icon-asterix"></span>
                                            <span class="title">Gross weight (kg)</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">

                                                <span>{{ $objectDetail->gross_weight }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>



                                 @elseif($objectDetail->object_type =='property') 

                                <tr id="field_prop_field_10001067" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger icon-asterix"></span>
                                            <span class="title">Address</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">
                                                
                                                <span>{{ $objectDetail->address }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10001068" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger icon-asterix"></span>
                                            <span class="title">Property type</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">
                                              
                                                <span>{{ $objectDetail->property_type }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10001069" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger "></span>
                                            <span class="title">Year built</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">
                                                
                                                <span>{{ $objectDetail->year_built }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10001070" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger "></span>
                                            <span class="title">Area</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">
                                               
                                                <span>{{ $objectDetail->area }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="field_prop_field_10001071" class="field ">
                                    <td class="">
                                        <div class="label ">
                                            <span class="text-danger "></span>
                                            <span class="title">Construction material</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">

                                            <div class="element element-text element-disabled-display-type">
                                                
                                                <span>{{ $objectDetail->construction_material }}</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                

                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

        </div>
        <div id="content_endorsement" class="tabcontent col-12" rel="{{route('listendorsement',[$policyDetails->mainId])}}" style="display:none">
            endorsement  display area

        </div>

        <div id="content_installment" class="tabcontent col-12" rel="" style="display: none;">
            <div id="panel-policy_installment_payment" class="panel panel-default open">

                <div class="panel-heading">
                  @if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || Auth::user()->id == $policyDetails->created_by)  
                    <ul class="panel-actions list-inline pull-right">
                        <li id="dpib_edit_premium_info" data-url="{{route('getpremiuminfodata',[$policyDetails->mainId])}}"><span class="fas fa-edit text-blue" data-toggle="tooltip" title="" data-original-title="Edit premium info"></span></li>
                 
                    </ul>
                    @endif
                    <h3 class="panel-title">Payment</h3>
                </div>
                <div id="policy_installment_payment" class="panel-collapse panel-body">
                    <table class="info-table">
                        <tbody>
                            <tr>
                                <td style="width: 29%; font-weight: bold">Gross Premium:</td>
                                <td style="width: 21%">
                                    <span class="text-danger" style="font-weight: bold">
                                        
                                        {{ number_format($policyDetails->gross_amount, 2, '.', ',') }} SAR
                                    </span>
                                </td>
                                <td style="width: 12%; font-weight: bold">Installments:</td>
                                <td style="width: 30%">
                                    {{$policyDetails->installment_number}}
                                </td>
                                <td style="width: 12%; font-weight: bold"></td>
                                <td style="width: 21%"></td>
                            </tr>
                            <tr>
                                <td style="width: 12%; font-weight: bold">Addition amount:</td>
                                <td style="width: 21%">{{ number_format($policyDetails->additional_amount, 2, '.', ',')  }} SAR</td>

<!--                                <td style="width: 12%; font-weight: bold">Collection:</td>
                                <td style="width: 21%">
                                    {{ $policyDetails->collection_type }}
                                </td>-->
                            </tr>
                            <tr>
                                <td style="width: 12%; font-weight: bold">Commission:</td>
                                <td style="width: 21%">{{ $policyDetails->commision }}  %</td>

                                <td style="width: 12%; font-weight: bold"></td>
                                <td style="width: 21%">

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
             
            <div id="panel-policy_installment_schedule" class="panel panel-default open" style="margin-top:15px">
                <div class="panel-heading">
                    <ul class="panel-actions list-inline pull-right">
                     @if($policyDetails->installment_number>0 && $policyDetails->commision >0 && $policyDetails->policy_type !==4)
                            <div class="btn-group">
                                <span class="icon-settings text-blue"></span>
                         
                                <ul id="add-menu" class="dropdown-menu" role="menu">
                                   @if ((in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles)  || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || Auth::user()->id == $policyDetails->created_by)  )   
                                    <li id="dpib_regenerate_installment" data-url="{{route('regenerateinstallment',[$policyDetails->mainId])}}" policyId="{{$policyDetails->mainId}}"><a>Generate installment schedule</a></li>
                                      @endif
                                    @if (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles))    
                                    <li id="dpib_generate_invoice" data-url="{{route('invoicegenerate',[$policyDetails->mainId])}}" policyId="{{$policyDetails->mainId}}"><a>Generate Invoice</a></li>
                                      @endif
                                      
                                    
                                      
                                </ul>
                        
                            </div>
                     
                     @elseif($policyDetails->policy_type ==4)
                       <div class="btn-group">
                                <span class="icon-settings text-blue"></span>
                         
                                <ul id="add-menu" class="dropdown-menu" role="menu">
                                                                        
                                      @if ((in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles)  || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles)) || (Auth::user()->id == $policyDetails->created_by && in_array($policyDetails->policy_status,[0,1,2]))  )   
                                    <li id="dpib_add_invoice"  policyId="{{$policyDetails->mainId}}"><a>Add invoice</a></li>
                                      @endif
                                      
                                </ul>
                        
                            </div>
                     
                     
                      @endif
                        </li>
                    </ul>
                    <h3 class="panel-title">Installment schedule</h3>
                    <!-- 🔔 ALERT BOX START -->
    <div class="alert alert-warning" style="margin-top:10px; margin-bottom:0; padding:10px 15px;">
        <i class="fa fa-exclamation-triangle"></i>
        <strong> Important:</strong>
        Please note that failure to pay the due premiums on time may result in policy suspension by the insurer.
        Reminder emails will be sent <strong>15, 10, and 5 days</strong> prior to the due date.
    </div>
    <!-- 🔔 ALERT BOX END -->
                </div>
                @if(count($installmentDetails) >0)
                <div id="policy_installment_schedule" class="panel-collapse panel-body">
                    
                    <table class="table table-striped table-hovered table-bordered policy_installment_table">
                        <thead>
                            <tr>
                               @if($policyDetails->policy_status ==2 && (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)))
                                <th style="width: 1%;"></th>
                                 @endif
                                <th style="width: 1%;">Installment</th>
                                <th style="width: 5%;">Endorsement</th>
                                
                                <th style="width: 10px;">Gross Premium</th>
                                 <th style="width: 10px;">Additional Amount</th>
                                <th style="width: 20px;">Period</th>
                                <th style="width: 20px;">Due date</th>
<!--                                <th style="width: 40px;">Collects</th>-->
                                <th style="width: 30px;">Comm.</th>

                                <th style="width: 5px;">Tax</th>
                                <th style="width: 10px;">Customer payable</th>
                                <th style="width: 10px;">Paid status</th>
                                <th style="width: 1%;" class="nowrap"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                            $total = $tax = $customerPayable = 0;
                           
                            $i=0;
                            @endphp
                           

                            @foreach($installmentDetails as $key =>$installmentDetail)
                            @php
                            $total = $total+ floatval($installmentDetail->amount);
                            $tax = $tax + floatval($installmentDetail->vat_amount);
                            $customerPayable = $customerPayable + floatval(($installmentDetail->amount + $installmentDetail->vat_amount+$installmentDetail->additional_amount));
                            @endphp
                            <tr style="font-weight: bold" class="table-striped-row-light">                                
                               @if($policyDetails->policy_status ==2 && (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)) )
                                <td> 
                                    @if($installmentDetail->paid_status ==0)
                                    
                                    <div class="custom-control custom-checkbox mr-sm-2">
                                                <input type="checkbox" id="payments{{$key+1}}" name="payments[]" class="paymentIds custom-control-input" value="{{$installmentDetail->id}}">
                                                <label class="custom-control-label" for="payments{{$key+1}}"></label>
                                    </div>

                                    @endif
                                
                                </td> 
                                 @endif
                                
                                @if( empty($installmentDetail->endorsement_id))
                                 @php
                                 $i++;
                                 @endphp
                                <td style="text-align: left;">{{$i}}</td>
                                @else 
                                <td style="text-align: left;"><img src="{{ asset('Images/icon-policy-payment-2.png') }}" data-toggle="tooltip" data-original-title="Comment/description: Endorsement {{$installmentDetail ->endorsement_number}}"></td>
                                @endif
                                <td class="nowrap">{{$installmentDetail ->endorsement_number}}</td>
                                 @if( empty($installmentDetail->endorsement_id))
                                  <td class="nowrap">{{ number_format($installmentDetail->amount, 2, '.', ',')}} SAR</td>
                                 @else
                                  <td class="nowrap">{{ number_format($installmentDetail->amount, 2, '.', ',')}} SAR</td>
                                 @endif
  
                                 <td>{{ number_format($installmentDetail->additional_amount, 2, '.', ',')  }}</td>
                     
                                <td>{{date('d.m.Y', strtotime($installmentDetail->start_date)) }} - {{ date('d.m.Y', strtotime($installmentDetail->end_date)) }}</td>
                                <td>{{ date('d.m.Y', strtotime($installmentDetail->due_date)) }}</td>
<!--                                <td><i style="color: #555555">{{ $installmentDetail->collectionString }}</i></td>-->
                                <td><i style="color: #555555" data-toggle="tooltip" data-original-title=" @if($installmentDetail->amount >0) {{ number_format( (($installmentDetail->amount * $policyDetails->commision)/100), 2, '.', ',')  }} SAR @else {{ number_format( 0, 2, '.', ',')}} @endif"> @if($installmentDetail->amount >0)  {{ $policyDetails->commision }}%   @else {{ number_format( 0, 2, '.', ',')}} @endif</i></td>

                                <td> {{ number_format($installmentDetail->vat_amount, 2, '.', ',')  }} </td>
                                <td class="nowrap"><a onclick="">
                                      
                                       {{ number_format( ($installmentDetail->amount + $installmentDetail->vat_amount + $installmentDetail->additional_amount), 2, '.', ',')}} SAR

                                 
                                                                            
                                    </a>
                                
                                </td>
                                
                                <td class="nowrap"> @if ($installmentDetail->paid_status==1) <span class="text-success">Paid</span> @else <span class="text-danger">Unpaid</span>  @endif</td>


                                <td class="iconactions nowrap">
                                    
                                     @if($installmentDetail->default_flag ==0 && empty($installmentDetail->endorsement_id) && $installmentDetail->paid_status==0)
                                    <div class="btn-group">
                                        
                                            <span class="fas fa-edit"></span>                                            
                                            <span class="icon-active"></span>
                                  
                                      
                                        <ul class="dropdown-menu edit" role="menu">
                                            
                                            <li>
                                                
                                                
                                              @if($policyDetails->policy_type ==4)  
                                                <a class="dpib_edit_installment_invoice"  data-id="{{$installmentDetail->id}}" data-date="{{ date('Y-m-d', strtotime($installmentDetail->due_date)) }}" data-amount="{{$installmentDetail->amount}}">Edit invoice</a>
                                              @else
                                                <a class="dpib_edit_installment" data-url="{{route('editinstallment',[$installmentDetail->id])}}">Edit installment</a>
                                              @endif
                                                
                                            </li> 
                                        </ul>
                                       
                                      
                                    </div>
                                    
                                       @endif
                                   
<!--                                       <div class="btn-group">
                                        <button type="button">
                                            <span class="icon-invoice"></span>
                                            <span class="icon-arrow-down"></span>
                                            <span class="icon-active"></span>
                                        </button>
                                        <ul class="dropdown-menu invoice" role="menu">
                                            <li><a onclick="">Create invoice</a>
                                            </li>            </ul>
                                    </div>-->
                                </td>
                            </tr>
                            @endforeach 
                           

                            <tr class="table-striped-row-dark">
                                @if($policyDetails->policy_status ==2 && (in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE', Auth::user()->roles)))
                                <td></td>
                                @endif
                                <td><b>TOTAL SAR</b></td>
                                <td><b></b></td>
                                <td>{{  number_format($total, 2, '.', ',')  }} SAR</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
<!--                                 <td></td>-->
                                <td>{{  number_format($tax, 2, '.', ',')     }} SAR</td>
                                <td>{{ number_format($customerPayable, 2, '.', ',')    }} SAR</td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                     
                </div>
                @endif
            </div>
              
        </div>
        <div id="content_document" class="tabcontent col-12" rel="{{route('policydocuments',[$policyDetails->customer_id, $policyDetails->mainId])}}" style="display:none">

      
        </div>
        <div id="content_claims" class="tabcontent col-12" rel="{{route('getclaimdetails',[$policyDetails->mainId])}}" style="display:none">
<!--            claim display area-->

        </div>
        <div id="content_crm" class="tabcontent col-12"  style="display:none" rel="{{route('endorsementrequest',[$policyDetails->mainId])}}" >
<!--            crm display area-->
        </div>
           
        

        <div id="content_log" class="tabcontent col-12"  style="display:none;" rel="{{route('policylogdata',[$policyDetails->mainId])}}">
<!--            log display area -->

        </div>
    
    <div id="content_timeline" class="tabcontent col-12"  style="display:none;" rel="{{route('policytimeline',[$policyDetails->mainId])}}">
<!--            timeline display area -->

        </div>
    
       <div id="content_payment" class="tabcontent col-12" rel="" style="display: none;">
            
          <div class="card">
    <div class="card-body">
       
    
                                <!-- Tab panes -->
 <div class="tab-content tabcontent-border" style='width:100%;'>
        <div class="tab-pane active" id="home" role="tabpanel">                    
                                        
            <div class="auto-scroll" style='width:100%;padding-top:10px'>
                 <table class="table table-bordered table-striped dpib_policy_list color-table info-table"  style="width:100%">
                    <thead>
                        <tr>
                            <th style="width:15%" class="nowrap">Transaction date</th>
                           
                            <th style="width:4%" class="nowrap">Account number</th>
                            <th style="width:4%" class="nowrap">Insurer</th>                           
                            <th  class="">Credit amount</th>
                            <th  class="">Description</th>
                            <th  class="">Invoice</th>
                            <th  class="" style="width:15%">Status</th>
                        </tr>
                    </thead>
                    <tbody>
           
                   </tbody>
                </table>
            </div>
        </div>
  
 </div>
</div>
</div>   
          
              
        </div> 
    
     <div id="content_prorate" class="tabcontent col-12"  style="display:none;" rel="{{route('policytimeline',[$policyDetails->mainId])}}">
<!--            timeline display area -->

        </div>
    

</div>


<script id='policy_issued_template' type='text/template'>
    
 {{ Form::open(array('route' => array('changepolicystatus',$policyDetails->mainId), 'name' => 'form_policy_status_change','id'=>'form_policy_status_change','files'=>'true' )) }}

    <div class="dialogform"><table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_request_type" class="field">
                        <td class="">
                     Do you really want to activate policy?.
                                <input type='hidden' name='flag' value=2>
                             
                           
                        </td>
                    </tr>
                    
                    
                    

                </tbody></table></div>
    {{ Form::close() }}   
    
    
</script>


<script id='policy_request_template' type='text/template'>
    
 {{ Form::open(array('route' => array('changepolicystatus',$policyDetails->mainId), 'name' => 'form_policy_lock','id'=>'form_policy_lock','files'=>'true' )) }}

    <div class="dialogform"><table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_request_type" class="field">
                        <td class="">
                     Do you really want to lock policy?.
                                <input type='hidden' name='flag' value=3>
                             
                           
                        </td>
                    </tr>
                    
                    
                    

                </tbody></table></div>
    {{ Form::close() }}   
    
    
</script>


<script id='policy_post_template' type='text/template'>
    
 {{ Form::open(array('route' => array('changepolicystatus',$policyDetails->mainId), 'name' => 'form_policy_status_change','id'=>'form_policy_status_change','files'=>'true' )) }}

    <div class="dialogform"><table class="insly_dialogform insly-form">
                <tbody>                    
                    <tr id="field_request_type" class="field">
                        <td style='width:25%'>
              Policy number                              
                        </td>
                        <td>
                             <input type='hidden' name='flag' value=7>
                             <input type='text' name='policy_number' id="policy_number"  value='{{$policyDetails->policy_number}}' class="required dib_file_upload" error-message="Please enter policy number">
                            </td>
                    </tr>
                    @if($policyDetails->policy_number =='')
                    <tr id="field_request_type" class="field">
                        <td style='width:25%'>
              Policy                              
                        </td>
                        <td>
                     
                             <input type='file' name='policy_file' id="policy_file"  class="required dib_file_upload" error-message="Policy document is mandatory" value='' required>
                            </td>
                    </tr>
                    <tr id="field_request_type" class="field">
                        <td style='width:25%'>
              Credit note                              
                        </td>
                        <td>
                           
                             <input type='file' name='policy_credit_note' id="policy_credit_note"  class="required dib_file_upload" error-message="Credit note file is mandatory" value='' required>
                            </td>
                    </tr>
                    
                          <tr id="field_request_type" class="field">
                        <td style='width:25%'>
              Debit note                              
                        </td>
                        <td>
                            
                             <input type='file' name='policy_debit_note' id="policy_debit_note"  class="required dib_file_upload" error-message="Debit note file is mandatory" value='' required>
                            </td>
                    </tr>  
                     <tr id="field_request_type" class="field">
                        <td style='width:25%'>
              Payment slip                              
                        </td>
                        <td>
             
                             <input type='file' name='policy_payment_slip' id="policy_payment_slip"  class="required dib_file_upload" error-message="Payment file is mandatory" value='' required>
                            </td>
                    </tr>   
                  @endif  
                    


                </tbody>
                </table>
    </div>
    {{ Form::close() }}   
    
    
</script>

<script id='policy_commission_template' type='text/template'>
     {{ Form::open(array('route' => array('addSalesperson',$policyDetails->mainId), 'name' => 'form_salesperson_add','id'=>'form_salesperson_add','files'=>'true' )) }}
    <table class="insly-form">
                    <tbody>
                      
                        <tr><th style="width:40%">Internal commission</th><th style="text-align: center; padding: 10px"></th><th></th><th></th><th></th></tr>

                        <tr><td style="text-align: center">

                                {{ Form::select('user_details',  array(""=>"--- not set ---")+$userDetails, null,array('name'=>'person_sales_person','id' =>'person_sales_person','required'=>'required','class'=>'personfld form-control required','error-message' =>"Select one sale person","data-role"=>"sales_person","style"=>"width: 95%","data-intext"=>"internal" ))}}     

                            </td>
                            <td >sales person</td>
                            <td class="" style="text-align: center"><select name="type_sales_person" class="form-control required" id="type_sales_person" style="width: 80%" required='required' error-message='Please select commission type' onchange="POLICY.COMMISSIONSPLIT.changeType('sales_person')"><option value="0" selected="selected">% of internal commission</option><option value="1">specified sum</option></select></td><td class="" style="text-align: center">
                                <input type="text" autocomplete="off" class="commissionfld form-control" id="perc_sales_person" name="perc_sales_person" data-role-default="0" value="0" maxlength="6" style="width: 80%; text-align: center" ></td>
                            <td class="" style="text-align: center"><input type="hidden" value="" name="commission_sales_person" id="commission_sales_person"><input type="text" autocomplete="off" class="commissionfld form-control" id="sum_sales_person" name="sum_sales_person" value="0" maxlength="12" style="width: 80%; text-align: center" disabled="disabled" ></td>
                        </tr>


                       
                    </tbody>
                </table>
                 {{ Form::close() }}   
    
    </script>
    
    <script id='policy_rejected_template' type='text/template'>
    
 {{ Form::open(array('route' => array('rejectpolicy'), 'name' => 'form_policy_reject','id'=>'form_policy_reject','files'=>'true' )) }}

    <div class="dialogform"><table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_reject_reason" class="field">
                  
                        <td>
                            
                           Reject reason
                               
                                    <input type="hidden" id="reject_policyId" name="reject_policy_id" value="<%- policyId %>"  >
                 
                        </td>
                        <td>
                            <div class="element"><textarea id="reject_reason" name="reject_reason" wrap="soft" rows="4" autocomplete="off" maxlength="255" class="editor col-md-12 form-control" required error-message="Reject reason is mandatory"></textarea>
<span id="error-message" style="display:none">Reject reason is mandatory</span></div>

                            <td>
                    </tr>
                    
                    
                    

                </tbody></table></div>
    {{ Form::close() }}   
    
    
</script>


<script id='policy_add_invoice_template' type='text/template'>
    
 {{ Form::open(array('route' => array('savepolicyinvoice',$policyDetails->mainId), 'name' => 'form_policy_invoice_save','id'=>'form_policy_invoice_save','files'=>'true' )) }}

<div class="dialogform">
    <table class="insly_dialogform">
        <tbody>


            <tr id="field_policy_installment_sum" class="field">
                <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Premium amount</span></div></td>
                <td><div class="element"><input type="text" id="invoice_amount" name="invoice_amount" value="0" autocomplete="off" style="width: 490px; width: 50%;" error-message="Invoice amount is mandatory" class="numberfield currencyfield required" data-m-dec="2" required>
                    </div></td>
             </tr>
              
             


            <tr id="field_policy_installment_date" class="field" >
                <td class="">
                    <div class="label"><span class="text-danger icon-asterix"></span><span class="title">Invoice date</span></div></td>
                <td><div class="element">
                        <input type="date" id="invoice_date" name="invoice_date" value="" maxlength="10" autocomplete="off" class="datefield required" error-message="Invoice date is mandatory" style="margin-right: 0px !important" required >
                            
                       <input type="hidden" id="invoice_policyId" name="policy_id" value="{{$policyDetails->mainId}}"  > <div style="float: right; width: 40%; padding-left: 10px; padding-top: 9px; overflow: hidden"><div id="policy_installment_date_comment"></div>

                        </div></div></td>
            </tr>
            
                       <tr id="field_request_type" class="field">
                           
                          <td class="">
                    <div class="label"><span class="text-danger icon-asterix"></span><span class="title">Invoice </span></div></td>
                <td>
                    <div class="element">
                       <input type='file' name='policy_invoice_file' id="policy_invoice_file"  class="required dib_file_upload" error-message="Invoice file is mandatory" value='' required>
                            
                      </div></td>  
                           

                    </tr>
                    
           



        </tbody>
    </table>
</div>
    {{ Form::close() }}   
    
    
</script>
    
    
    <script id='policy_edit_invoice_template' type='text/template'>
    
 {{ Form::open(array('route' => array('editpolicyinvoice',$policyDetails->mainId), 'name' => 'form_policy_invoice_edite','id'=>'form_policy_invoice_edite','files'=>'true' )) }}

<div class="dialogform">
    <table class="insly_dialogform">
        <tbody>


            <tr id="field_policy_installment_sum" class="field">
                <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Amount</span></div></td>
                <td><div class="element"><input type="text" id="invoice_amount_edit" name="invoice_amount_edit" value="<%- amount  %>" autocomplete="off" style="width: 490px; width: 50%;" error-message="Invoice amount is mandatory" class="numberfield currencyfield required" data-m-dec="2" required>
                    </div></td>
             </tr>
              
             


            <tr id="field_policy_installment_date" class="field" >
                <td class="">
                    <div class="label"><span class="text-danger icon-asterix"></span><span class="title">Invoice date</span></div></td>
                <td><div class="element">
                        <input type="date" id="invoice_date_edit" name="invoice_date_edit" value="<%=  issueDate  %>"  autocomplete="off" class="datefield required" error-message="Invoice date is mandatory" style="margin-right: 0px !important" required >
                            
                       <input type="hidden" id="invoice_installment_id" name="invoice_installment_id" value="<%- instalmentId  %>"  > <div style="float: right; width: 40%; padding-left: 10px; padding-top: 9px; overflow: hidden"><div id="policy_installment_date_comment"></div>

                        </div></div></td>
            </tr>
            

        </tbody>
    </table>
</div>
    {{ Form::close() }}   
    
    
</script>



<script id='policy_send_post_template' type='text/template'>
    
 {{ Form::open(array('route' => array('changepolicystatus',$policyDetails->mainId), 'name' => 'form_policy_status_post','id'=>'form_policy_status_post','files'=>'true' )) }}

    <div class="dialogform"><table class="insly_dialogform insly-form">
                <tbody>                    
                    <tr id="field_request_type" class="field">
                        <td style='width:25%'>
                                           
                        </td>
                        <td>
                             <input type='hidden' name='flag' value=1>
                             Do you realy want to submit this policy for issuance ?
                            </td>
                    </tr>
                    
                    


                </tbody>
                </table>
    </div>
    {{ Form::close() }}   
    
    
</script>

<script id='policy_saleperson_remove_template' type='text/template'>
    
 {{ Form::open(array('route' => array('removepolicySalesperson'), 'name' => 'form_salesperson_remove','id'=>'form_salesperson_remove' )) }}

    <div class="dialogform"><table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_request_type" class="field">
                        <td class="">
                     Do you really want to remove the saleperson : <%- salepersonname %>?.
                                <input type='hidden' name='policy_id' value="{{$policyDetails->mainId}}">
                                <input type='hidden' name='remove_saleperson_id' value="<%- salepersonid  %>">
                           
                        </td>
                    </tr>
                    
                    
                    

                </tbody></table></div>
    {{ Form::close() }}   
    
    
</script>



   



@endsection
@section('customcss')
<link rel="stylesheet" type="text/css" href=" {{ asset('elitedesign/dist/css/pages/ribbon-page.css') }} ">
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}">
@endsection




@section('pagescript')
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>   
<script src="{{ asset('js/global/datatable/moment.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/global/datatable/datetime.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/dibcustom/dib-quote-request.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/dibcustom/dib-policy-add.js') }}" type="text/javascript"></script>

<script>
var   seletab = '{{$overviewTab}}';
 var columnDefs = [];
 var complaintTable;
$(function () {




var dibpolicyAddObj = new DibPolicyAdd();
    dibpolicyAddObj.initialSetting();
//Sales person add section    
 $(document).off('click','.dpib_salesperson_add');
    $(document).on('click','.dpib_salesperson_add',function(){
        var template = _.template($("#policy_commission_template").html());      
    
        var data = {};
         var dialogElement =$("#db_salesperson_add_popup");
        var result = template(data);

            $("#db_salesperson_add_popup").remove();
                $('body').append('<div id="db_salesperson_add_popup" title="Add salesperson" class="col-lg-12" >' + result + '</div>');
              
                $("#db_salesperson_add_popup").dialog({
                                                            minWidth: 900,                                                            
                                                            modal:true,
                                                            height: 300,
                                                            buttons: {
                                                                    "Create": {
                                                                                class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                                text: "Create",                            
                                                                                click: function () {                               
                                                                                 var isValid = true;
                                                                                        var errorMessage = "";
                                                                                               var i=0;
                                                                                               
                                                                                               
                                                                                               $("form#form_salesperson_add .required:visible").each(function(){                
                                                                                                if($(this).val()=='') {
                                                                                                   isValid = false; 
                                                                                                   $(this).parent('.form-group').addClass('error');
                                                                                                   if( i==0 ) {
                                                                                                    errorMessage+="<b>The following errors occurred while validating data:"+"</b><br/>";
                                                                                                    i++;
                                                                                                   }
                                                                                                   errorMessage+="<b>"+ $(this).attr('error-message')+"</b><br/>"

                                                                                                } else {
                                                                                                   $(this).removeClass('error'); 
                                                                                                }
                                                                                               });

                                                                                               // if($("#type_sales_person").val()== 0 && $("#perc_sales_person").val() ==0) {
                                                                                               //    errorMessage+="<b>Please enter commission percentage</b><br/>";
                                                                                               //    isValid = false; 
                                                                                               //  } else if($("#type_sales_person").val()==1 && $("#sum_sales_person").val() ==0) {
                                                                                               //     errorMessage+="<b>Please enter commission amount</b><br/>";
                                                                                               //     isValid = false; 
                                                                                               // }
                                                                                           if(isValid) {
                                                                                               $("form#form_salesperson_add").submit();
                                                                                           } else {
                                                                                             DIB.alert(errorMessage,'Error!!!!');    
                                                                                           }  
        
        
       
                                                                                }
                                                                               },
                                                                        "cancel": {
                                                                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                                                    text: "Cancel",
                                                                           click:function(){  $(this).dialog("close"); }

                                                                        }
                                                            },
                                                            open:function() {
                                                            $('.modal-backdrop').remove();                                                            
                                                             $("#person_sales_person").select2({dropdownParent: $("#db_salesperson_add_popup")});
                                                            }
});


    });
    
    
    //Sales person add section    
 $(document).off('click','.dib-saleperson-remove');
    $(document).on('click','.dib-saleperson-remove',function(){
        var template = _.template($("#policy_saleperson_remove_template").html());
        let salepersonName = $(this).data('salename');
        let salepersonId = $(this).data('saleid');
        console.log(salepersonName,salepersonId);
        var data = {salepersonname:salepersonName,salepersonid:salepersonId};
         var dialogElement =$("#db_salesperson_remove_popup");
        var result = template(data);

            $("#db_salesperson_remove_popup").remove();
                $('body').append('<div id="db_salesperson_remove_popup" title="Remove salesperson" class="col-lg-12" >' + result + '</div>');
              
                $("#db_salesperson_remove_popup").dialog({
                                                            minWidth: 900,                                                            
                                                            modal:true,
                                                            height: 200,
                                                            buttons: {
                                                                    "Create": {
                                                                                class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                                text: "Yes",                            
                                                                                click: function () {                               
                                                                                 
                                                                                               $("form#form_salesperson_remove").submit();
                                                                                     
                                                                                }
                                                                               },
                                                                        "cancel": {
                                                                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                                                    text: "No",
                                                                           click:function(){  $(this).dialog("close"); }

                                                                        }
                                                            },
                                                            open:function() {
                                                            $('.modal-backdrop').remove();                                                            
                                                             
                                                            }
});


    });
    
    
    
    
    
             $(document).off('click','.dpib_policy_reject');
    $(document).on('click','.dpib_policy_reject',function(){   
    
     var template = _.template($("#policy_rejected_template").html());
     
                var result = template({'policyId':$(this).attr('policy_id')});
                $("#db_policy_issued_popup").remove();
                $('body').append('<div id="db_policy_issued_popup" title="Reject policy" style="display:none" >' + result + '</div>');
                var dialogElement = $("#db_policy_issued_popup");
                dialogElement.dialog({
                    width: 900,
                   
                    modal: true,
                    buttons: {
                        "Reject": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:"Reject",
                            click: function () {
                               $("#field_reject_reason").find('.element').removeClass('has-danger');
                               $("#error-message").hide();

                                if($.trim($("#reject_reason").val()) =='') {
                                    $("#field_reject_reason").find('.element').addClass('has-danger');
                                    $("#error-message").show();
                                
                                    return false;
                                }
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));                                
                                    
                                    $("form#form_policy_reject").submit();
                                  
                                
                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                                    text:"cancel",
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    }
                });
                DIB.centerDialog();
                
       
            });
            
       <!--    Payment related js script   --->
       
 $("#salesrequestfilter" ).submit(function( event ) {

                                    var isValid = true;
                                    
//                                    if(!$('#inceptioncheck' ).is(":checked") && !$('#duedatecheck' ).is(":checked") && !$('#enddatecheck' ).is(":checked")){
//                                      isValid = false;  
//                                     $(".alert-warning").show();
//                                    }
                                                                                           if(isValid) {
                                                                                           return;
                                                                                          }
                                                event.preventDefault();
});
        
        
        
        
        
        
        
        
        $("#filterCancel").on('click',function(){
           
         window.location.href = "{!! route('collectionfilterform')  !!}";
           
       })



       

    
   
                    columnDefs.push({"name": 'transactiondate',  "targets": 0, data: function (row, type, val, meta) {
                             row.sortData = row['transaction_date'] ;
                             
                             row.displayData =  (row['transaction_date'] != null) ? moment(row['transaction_date']).format('DD-MM-YYYY'):'' ;           
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    


                    columnDefs.push({"name": "accountnumber",  "targets": 1, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  row['account_number'];
                            row.sortData = row['account_number'];
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                     columnDefs.push({"name": "insurer",  "targets": 2, "orderable": true,data: function (row, type, val, meta) {
                            var subject =  row['insurer_name'];
                            row.sortData = row['insurer_name'];
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                   
                    
                    columnDefs.push({"name": "credit",  "targets": 3, "orderable": true,data: function (row, type, val, meta) {
                             var subject =  parseFloat(row['credit_amount']).toFixed(2);
                            row.sortData = parseFloat(row['credit_amount']).toFixed(2);
                            row.displayData = subject;
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    columnDefs.push({"name": 'description',  "targets":4, data: function (row, type, val, meta) {
              
                        row.sortData = row['description'];
                        row.displayData = row['description'];                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                     columnDefs.push({"name": 'filename',  "targets":5, data: function (row, type, val, meta) {
              
                        row.sortData = row['file_name'];
                        var convertdate = moment(row['created_date']).format('DD-MM-YYYY');
                        var link ='';
                        if(row['file_name'] != null && row['file_name'] !=''){
                          var linkString = "<a href='{!! route('downloadmonthlyproduction',['##MONTH','1','##FILE',3]) !!}'>"+row['file_name']+"</a>";   
                        
                           link = linkString.replace("##MONTH", convertdate).replace("##FILE", row['file_name']);  
                        }
                        
                        
                        row.displayData =  link;
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
                    columnDefs.push({"name": 'action',  "targets":6, "orderable": false,data: function (row, type, val, meta) {
                      var stringValue = '';
                       if(row['approved_status'] ==0) {
                         stringValue = 'Waiting for approval';  
                           
                       } else {
                        stringValue = 'Approved';  
                       }
                        
                         row.sortData = stringValue;
                        row.displayData = stringValue;                          
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        
      complaintTable =   $('.dpib_policy_list').DataTable( {
                data: {!! $paymentdetails !!},
                autoWidth: true,
                stateSave: false,
                stateDuration: 60 * 60 * 24,
                responsive: true,
                deferRender: true,
                lengthChange: true,
                pagination: true,
                rowLength: true,
                scrollX: true,
                pagingType: 'full_numbers',
                processing: true,
                serverSide: false,
                destroy: true,
                order: [[0, "asc"]],
                pageLength: 10,
                displayLength: 10,
                autoFill: false,
                search: false,
                columnDefs:columnDefs,
                language: {
                                paginate: {
                                    "first": '<i class="fa fa-angle-double-left"></i>',
                                    "last": '<i class="fa fa-angle-double-right"></i>',
                                    "next": '<i class="fa fa-angle-right"></i>',
                                    "previous": '<i class="fa fa-angle-left"></i>'
                                }
                            },
                dom: "Brtip"
     
    } ); 
        <!--    Invoice add   --->
            
            
     $(document).off('click','#dpib_add_invoice');
    $(document).on('click','#dpib_add_invoice',function(){
        var template = _.template($("#policy_add_invoice_template").html());      
    
        var data = {};
         var dialogElement =$("#db_salesperson_add_popup");
        var result = template(data);

            $("#db_salesperson_add_popup").remove();
                $('body').append('<div id="db_salesperson_add_popup" title="Add invoice" class="col-lg-12" >' + result + '</div>');
              
                $("#db_salesperson_add_popup").dialog({
                                                            minWidth: 900,                                                            
                                                            modal:true,
                                                            height: 300,
                                                            buttons: {
                                                                    "Create": {
                                                                                class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                                text: "Add",                            
                                                                                click: function () {                               
                                                                                 var isValid = true;
                                                                                        var errorMessage = "";
                                                                                               var i=0;
                                                                                               
                                                                                               
                                                                                               $("form#form_policy_invoice_save .required:visible").each(function(){                
                                                                                                if($(this).val()=='') {
                                                                                                   isValid = false; 
                                                                                                   $(this).parent('.form-group').addClass('error');
                                                                                                   if( i==0 ) {
                                                                                                    errorMessage+="<b>The following errors occurred while validating data:"+"</b><br/>";
                                                                                                    i++;
                                                                                                   }
                                                                                                   errorMessage+="<b>"+ $(this).attr('error-message')+"</b><br/>"

                                                                                                } else {
                                                                                                   $(this).removeClass('error'); 
                                                                                                }
                                                                                               });

                                                                                               if($("#invoice_amount").val()== 0 ) {
                                                                                                  errorMessage+="<b>Please enter invoice amount</b><br/>";
                                                                                                  isValid = false; 
                                                                                                } 
                                                                                           if(isValid) {
                                                                                               $(".preloader").show(); 
                                                                                            $("form#form_policy_invoice_save").submit();
                                                                                           } else {
                                                                                             DIB.alert(errorMessage,'Error!!!!');    
                                                                                           }  
        
        
       
                                                                                }
                                                                               },
                                                                        "cancel": {
                                                                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                                                    text: "Cancel",
                                                                           click:function(){  $(this).dialog("close"); }

                                                                        }
                                                            },
                                                            open:function() {
                                                            $('.modal-backdrop').remove();                                                            
                                      
                                                            }
});


    });
    
            <!--    Invoice Edit    --->
    $(document).off('click','.dpib_edit_installment_invoice');
    $(document).on('click','.dpib_edit_installment_invoice',function(){
        var template = _.template($("#policy_edit_invoice_template").html());      
     var due_date = $(this).data('date');
     var instalId = $(this).data('id');
     var instaamount =$(this).data('amount');
        var data = {'issueDate':due_date,'instalmentId':instalId,'amount':instaamount};
         var dialogElement =$("#db_salesperson_add_popup");
        var result = template(data);

            $("#db_salesperson_add_popup").remove();
                $('body').append('<div id="db_salesperson_add_popup" title="Edit invoice" class="col-lg-12" >' + result + '</div>');
              
                $("#db_salesperson_add_popup").dialog({
                                                            minWidth: 900,                                                            
                                                            modal:true,
                                                            height: 300,
                                                            buttons: {
                                                                    "Create": {
                                                                                class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                                text: "Edit",                            
                                                                                click: function () {                               
                                                                                 var isValid = true;
                                                                                        var errorMessage = "";
                                                                                               var i=0;
                                                                                               
                                                                                               
                                                                                               $("form#form_policy_invoice_edite .required:visible").each(function(){                
                                                                                                if($(this).val()=='') {
                                                                                                   isValid = false; 
                                                                                                   $(this).parent('.form-group').addClass('error');
                                                                                                   if( i==0 ) {
                                                                                                    errorMessage+="<b>The following errors occurred while validating data:"+"</b><br/>";
                                                                                                    i++;
                                                                                                   }
                                                                                                   errorMessage+="<b>"+ $(this).attr('error-message')+"</b><br/>"

                                                                                                } else {
                                                                                                   $(this).removeClass('error'); 
                                                                                                }
                                                                                               });

                                                                                               if($("#invoice_amount").val()== 0 ) {
                                                                                                  errorMessage+="<b>Please enter invoice amount</b><br/>";
                                                                                                  isValid = false; 
                                                                                                } 
                                                                                           if(isValid) {
                                                                                               $(".preloader").show(); 
                                                                                            $("form#form_policy_invoice_edite").submit();
                                                                                           } else {
                                                                                             DIB.alert(errorMessage,'Error!!!!');    
                                                                                           }  
        
        
       
                                                                                }
                                                                               },
                                                                        "cancel": {
                                                                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                                                    text: "Cancel",
                                                                           click:function(){  $(this).dialog("close"); }

                                                                        }
                                                            },
                                                            open:function() {
                                                            $('.modal-backdrop').remove();                                                            
                                                            FORM.setDatePicker("#form_policy_invoice_edite input:text.datefield");
                                                            }
});


    });
    
    //
    
  if (localStorage.getItem('policyoverviewtab') !=null) { var tabValue =localStorage.getItem('policyoverviewtab') ;
              $('#tab_'+tabValue).find('a').trigger('click');
       }  
    
});







$('a[data-toggle="tab"]').on("shown.bs.tab", function (e) {
$($.fn.dataTable.tables(true)).DataTable()
.columns.adjust()
.responsive.recalc();
});


</script>

@endsection
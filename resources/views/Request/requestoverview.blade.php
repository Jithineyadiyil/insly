@extends('layouts.elite_fullwidth',['sidemenustatus' => array(),'countDetails'=>array(),'notificationCount'=>array() ] )
@section('overviewmenu')
 <ul id="page-content-menu" class="list-inline pull-right" style="display:none">
  
                    <li data-url="{{route('updatecrmrequestnotificationflag', ['quote',$crmDetails->mainId,$crmDetails->quotes_notification_flag])}}" class="dpib_request_flag_change">

<button type="button" class="btn waves-effect waves-light btn-rounded btn-success"> @if($crmDetails->quotes_notification_flag==1) Disable quotes notification  @else Enable quotes notification  @endif</button>
                      

                    </li>
                    
 </ul>

@endsection
@section('content')


<!--                  content here  -->
<!--TAB AREA-->
<div class="row">
    
           @section('headtitle')
         <a href='{{ route('customeroverview',$crmDetails->customerId)}}'>{{ucfirst(trans($crmDetails->customerName)) }}</a> <i class="fas fa-angle-double-right"></i><span class='text-blue' style='font-size:25px'>{{$crmDetails->crm_request_id}} </span> 

        
        @if( (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) )
         <span class='text-danger' style='font-size:20px;margin-left:10px'><i class="mdi mdi-av-timer"></i>Sales : {{ empty($salessla->totaldays) ? '0':$salessla->totaldays }} days </span><span class='text-success' style='font-size:20px;margin-left:10px'><i class="mdi mdi-av-timer"></i>Technical : {{ empty($technicalsla->totaldays) ? '0' :$technicalsla->totaldays }} days </span><span class='text-info' style='font-size:20px;margin-left:10px'><i class="mdi mdi-av-timer"></i>Total : {{$technicalsla->totaldays+$salessla->totaldays }} days </span>
             @endif     
       
@endsection


                                                  
   
           <div class="col-md-12 card" id="crm_request_tab">
        
        
        <ul class="nav nav-tabs" role="tablist">
                                <li id="tab_overview" class="nav-item" onclick="TAB.select('overview', null, 1,'requestoverviewtabselected')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'overview' ? 'active' : '' }}" data-toggle="tab" href="#content_overview" role="tab" aria-selected="true"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Overview</span></a> </li>
                                <li id="tab_document" class="nav-item" onclick="TAB.select('document', '{{route('customercrmdocuments',[$crmDetails->customerId, $crmDetails->mainId])}}', 0,'requestoverviewtabselected')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'document' ? 'active' : '' }}" data-toggle="tab" href="#content_document" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Documents ({{$docCount}})</span></a> </li>
                               <li id="tab_quote" class="nav-item" onclick="TAB.select('quote', null, 1,'requestoverviewtabselected')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'quote' ? 'active' : '' }}" data-toggle="tab" href="#content_quote" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Quote</span></a> </li>
                                
                               @if( in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)   )
                                <li id="tab_brokingslip" class="nav-item" onclick="TAB.select('brokingslip', '{{route('brokingsliplist',[$crmDetails->customerId, $crmDetails->mainId])}}', 0,'requestoverviewtabselected')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'brokingslip' ? 'active' : '' }}" data-toggle="tab" href="#content_brokingslip" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Broking slip ({{$brokingslipCount}})</span></a> </li>
                                
                                @endif
                                 <li id="tab_policy" class="nav-item" onclick="TAB.select('policy', null, 1,'requestoverviewtabselected')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'policy' ? 'active' : '' }}" data-toggle="tab" href="#content_policy" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Policy</span></a> </li>
                                <li id="tab_log" class="nav-item" onclick="TAB.select('log', '{{route('crmrequestlogdata', $crmDetails->mainId)}}', 0,'requestoverviewtabselected')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'log' ? 'active' : '' }}" data-toggle="tab" href="#content_log"  role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Log</span></a> </li>
                                
                                    @if( in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)   )
                                <li id="tab_sla" class="nav-item"onclick="TAB.select('sla', null, 1,'requestoverviewtabselected')" > <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'sla' ? 'active' : '' }}" data-toggle="tab" href="#content_sla"  role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-timer"></i></span> <span class="hidden-xs-down">SLA</span></a> </li>
      @endif
        </ul>
        

    </div>
   
    
    
</div>
<!--TAB CONTENT AREA-->
<div class="row card  ribbon-wrapper-reverse tab-content tabcontent-border">
    <div class="ribbon ribbon-bookmark ribbon-right ribbon-info"><i class="ti-hand-point-right"></i>&nbsp;{{$crmDetails->statusString}}</div>
    

                                                   @php
                                               
                                                 $salespersonidArray = explode(",", $crmDetails->salepersonids);
                                                 
                                                 
                                               @endphp
                                               
                                               @if(count($salespersonidArray) <=1)
                                                @php
                                                $salespersonidArray[] = $salespersonidArray;
                                                @endphp
                                               @endif
    
    
    <div class="col-md-12">
        <div id="content_overview" class="tabcontent card-body row" style="">
                        
        <div class="col-md-12 row button-group" style="">
                                            <div class="col-lg-6 col-xlg-6 6 col-md-6" style=''>

                                @if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_LEAD', Auth::user()->roles) || Auth::user()->id == $crmDetails->user_id || Auth::user()->id == $crmDetails->assigned_to ||  in_array(Auth::user()->id,$salespersonidArray))
                          
                                <button type="button" class="btn btn-success btn-rounded dpib_request_edit dib-cursor-style" editUrl='{!! route("getquoterequesteditform",[$crmDetails->customerId,$crmDetails->mainId]) !!}' data-toggle="tooltip" title="" data-original-title="Edit CRM"><i class="fas fa-edit"></i> Edit</button>
                        
                                @endif
                                @if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles)   || in_array('ROLE_TECHNICAL_SME_LEAD', Auth::user()->roles)  )
                               
                                    
                                <button type="button" class="btn btn-success btn-rounded dpib_sales_crm_assign dib-cursor-style" data-toggle="tooltip" title="" data-original-title="Assign request"><i class="fas fa-handshake"></i>Assign</button>
                                @elseif($crmDetails->type ==3  &&(in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles)))
                                                  <button type="button" class="btn btn-success btn-rounded dpib_sales_crm_assign dib-cursor-style"" data-toggle="tooltip" title="" data-original-title="Assign request"><i class="fas fa-handshake"></i>Assign</button>
                                @endif
                                @if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) )
                                  
                                <button type="button" class="btn btn-success btn-rounded dpib_crm_request_delete dib-cursor-style" data-toggle="tooltip" title="" data-original-title="Delete CRM" delete_url='{!! route("removecrmrequest",[$crmDetails->customerId, $crmDetails->mainId]) !!}' return-url='{!! route("salescrmlist") !!}' ><i class="fas fa-archive"></i> Delete</button>
                                
                                @endif
                                <button type="button" class="btn btn-success btn-rounded dpib_crm_request_reciepient dib-cursor-style" data-toggle="tooltip" title="" data-original-title="Mail reciepients"  ><i class="fas fa-envelope-open"></i>&nbsp;Mail reciepients</button>
                             
                                
                                
                             
                

                         
                                    </div>
    
            <div class="col-lg-6 col-xlg-6 col-md-6" style='text-align:right;'>
 
            @if($crmDetails->status !=9)
         
                                 @if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_MANAGER', Auth::user()->roles)|| in_array('ROLE_SALES_LEAD', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_QUALITY_OFFICER', Auth::user()->roles) || in_array('ROLE_QUALITY_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles) ||  Auth::user()->id == $crmDetails->assigned_to || Auth::user()->id == $crmDetails->user_id || in_array(Auth::user()->id,$salespersonidArray))
                                               
                                                   {{ Form::open(array('route' => array('customercrmstatusedit', $crmDetails->customerId,$crmDetails->mainId), 'name' => 'form_crm_status_edit','id'=>'form_crm_status_edit','files'=>'true' )) }}
                                                       
                                                        @php
                                                        $iCount =1;
                                                        @endphp
                                                       @foreach($statusArray as $key=>$statusdetail)
                                                            @if($crmDetails->status !=$key)
                                                                @if($iCount ==4)
                                                                            <div class="btn-group">
                                                                             <button type="button" class="btn btn-warning dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                                       More
                                                                            </button>
                                                                                <div class="dropdown-menu">
                                                                                    <a class="dropdown-item dpib-status-change" href="javascript:void(0)" data-status='{{$key}}'>{{$statusdetail}}</a>
                                                          
                                                                @elseif($iCount >4)
                                                                    <a class="dropdown-item dpib-status-change" href="javascript:void(0)" data-status='{{$key}}'>{{$statusdetail}}</a>  
                                                                  
                                                                @else
                                                                    <button class="btn btn-success btn-rounded dpib-status-change" type="button" data-status='{{$key}}'>{{$statusdetail}}</button> 
                                                                @endif
                                                             
                                                                @php
                                                                    $iCount = $iCount +1;                                                     
                                                                @endphp
                                                                                                                      
                                                            @endif
                                                            @if( $loop->last && count($statusArray)>3)
                                                                
                                                                  </div>
                                                              </div>
                                                        
                                                            @endif
                                                      @endforeach
                                                      <input type='hidden' name='crm_status' class="crm_status" value='{{$crmDetails->status}}' />
                                                      
                                                       {{ Form::close() }}
                                        
                                               
                                              
                                    @elseif($crmDetails->type ==3  &&(in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) ||  Auth::user()->id == $crmDetails->assigned_to || in_array(Auth::user()->id,$salespersonidArray)) )
                                               

                                                    {{ Form::open(array('route' => array('customercrmstatusedit', $crmDetails->customerId,$crmDetails->mainId), 'name' => 'form_crm_status_edit','id'=>'form_crm_status_edit','files'=>'true' )) }}
                                                       
                                                                @php
                                                                $iCount =1;
                                                                @endphp
                                                               @foreach($statusArray as $key=>$statusdetail)
                                                                    @if($crmDetails->status !=$key)
                                                                     @if($iCount ==3)
                                                                        <div class="btn-group">
                                                                            <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                                     More
                                                                            </button>
                                                                          <div class="dropdown-menu">
                                                                              <a class="dropdown-item dpib-status-change" href="javascript:void(0)" data-status='{{$key}}'>{{$statusdetail}}</a>
                                                                        @elseif($iCount >3 && $loop->last)
                                                                            <a class="dropdown-item dpib-status-change" href="javascript:void(0)" data-status='{{$key}}'>{{$statusdetail}}</a>
                                                                              </div>
                                                                             </div>
                                                                        @elseif($iCount >3)
                                                                            <a class="dropdown-item dpib-status-change" href="javascript:void(0)" data-status='{{$key}}'>{{$statusdetail}}</a>  

                                                                        @else
                                                                                <button class="btn btn-success btn-rounded dpib-status-change" type="button" data-status='{{$key}}'>{{$statusdetail}}</button>
                                                                       @endif

                                                                                    @php
                                                                                        $iCount+1;
                                                                                    @endphp

                                                                @endif
                                                              @endforeach
                                                      
                                                        <input type='hidden' name='crm_status' class="crm_status" value='{{$crmDetails->status}}' />
                                                      
                                                      
                                                    {{ Form::close() }}

                                      
                                @endif  
                                                
            @endif  
    </div>
    
</div>            
        <div id="main-content" class="col-md-6" style="margin-left:0px !important;border: 1px solid #f5f5f5">
                               <div id="panel-customer_overview" class="panel panel-default open">
                      
                        
                        
                        <div class="panel-heading">
                            <h3 class="panel-title">Request info</h3></div>
                        <div id="customer_overview" class="panel-collapse panel-body">
                            <table class="info-table" width='100%'>
                                <tbody>
                                    
                                    <tr><td>CRM No:</td><td><b>{{$crmDetails->crm_request_id}}</b></td></tr>
                                    <tr><td>Customer:</td><td>
                                            @if(Auth::user()->user_type =='customer')
                                            <b>{{ ucfirst(trans($crmDetails->customerName))    }}</b>
                                             @else
                                          <a href='{!! route("customeroverview",$crmDetails->customerId) !!}'><b>{{ ucfirst(trans($crmDetails->customerName))    }}</b></a>
                                        @endif
 
                                            
                                        
                                        
                                        </td></tr>
                                    <tr><td>CRM Type:</td><td>
                                           
                                        @if ($crmDetails->type == 1)
                                        <b> {{'New'}}</b>
                                        @elseif($crmDetails->type == 3)
                                         
                                            <span class='capital-first font-bold text-danger'>Renewal</span>
                                        @else
                                         {{'Request'}}
                                        @endif
                                        </td>
                                    </tr>
                                    <tr><td>BOR Type:</td><td><b>{{$crmDetails->bor_status}}</b></td></tr>
                                    <tr><td>Timed BOR:</td><td><b>{{ ($crmDetails->time_flag == 1) ? 'Yes' : 'No' }} </b></td></tr>
                                    


                                     @if ($crmDetails->type == 2)
                                     <tr><td>Policy:</td><td><a href='{!! route("policyoverview",[$crmDetails->policyId]) !!}'><b>{{$crmDetails->policy_number}}</b></a></td></tr>
                                    @endif
                                    <tr><td>Line of business:</td><td><b>{{$crmDetails->lineofbusinesstitle}}</b></td></tr>
                                            <tr><td>Product:</td><td><b>{{$crmDetails->product}}</b></td></tr>
                                            <tr><td>Expected premium:</td><td id='expectedpremiumValue'>  {{  number_format($crmDetails->expect_premium, 2, '.', ',')   }}</td></tr>
                                            <tr><td>Number of object:</td><td>{{$crmDetails->no_of_objects}}</td></tr>
                                            @php 
                                            $salepersonArray = explode(",", $crmDetails->salepersonname);
                                            @endphp
                                            
                                            @if(count($salepersonArray) <=1)
                                            <tr><td>Sale person:</td><td>{{$crmDetails->salepersonname}}</td></tr>
                                            @else
                                           
                                            @foreach($salepersonArray as $key=>$sales)
                                            @if($key ==0)
                                            <tr><td>Sale persons:</td><td>{{$sales}}</td></tr>
                                            @else
                                             <tr><td></td><td>{{$sales}}</td></tr>
                                             @endif
                                            @endforeach
                                            
                                            @endif
                                            
                                            
                                            
                                            <tr><td>Assigned by:</td><td>{{$crmDetails->assignedby}}</td></tr>
                                            
                                    @if ($crmDetails->type == 3 && $crmDetails->renewalPolicyId !='')
                                     <tr><td>Renewal policy number:</td><td><a href='{!! route("policyoverview",[$crmDetails->renewalPolicyId]) !!}'>{{$crmDetails->renewalPolicyNumber}}</a></td></tr>
                                             <tr><td>Policy expiry date:</td><td>{{date("d.m.Y",strtotime($crmDetails->renewalPolicyenddate)) }}</td></tr>
                                     @endif
                                     
                                    
                                    <tr><td>Created By:</td><td>{{$crmDetails->userName}}</td></tr>
                                    <tr><td>Created date:</td><td>{{date("d.m.Y h:i",strtotime($crmDetails->created_date))}}</td></tr>
                                    
                                   
                                        <tr><td>Assigned to:</td><td>{{$crmDetails->assignedName}}</td></tr>
                                        
                                   
<!--                                    <tr><td>Priority:</td><td>{{$crmDetails->priorityString}}</td></tr>-->
                                      @if($crmDetails ->type ==1 || $crmDetails ->type ==3)
                                                  
                                        <tr><td>Description:</td><td>{{$crmDetails->description}}</td></tr>  
                                      @else               
                                        <tr><td>Subject:</td><td>{{$crmDetails->subject}}</td></tr>
                                        <tr><td>Attendees:</td><td>{{$crmDetails->attendees}}</td></tr> 
                                        <tr><td>Location:</td><td>{{$crmDetails->location}}</td></tr> 
                                        <tr><td>Reminder:</td><td>{{ ($crmDetails->reminder == 1) ? 'Yes' : 'No' }}  </td></tr>
                                         @if($crmDetails->repeat_flag ==1)
                                            <tr><td>Repeat date:</td><td>{{date("d.m.Y h:i",strtotime($crmDetails->repeat_date)) }}</td></tr>
                                         @endif  
                                         
                                     @endif 
                                     @if (in_array($crmDetails->crm_line_of_business, [2,3]) && $crmDetails->loss_ratio_collect_from_insurer_flag =='Yes')
                                             <tr><td>Loss ratio document:</td><td>Collects from the Insurer</td></tr>
                                    @endif
                                    @if (in_array($crmDetails->crm_line_of_business, [2,3]) && $crmDetails->employee_collect_from_insurer_flag =='Yes')
                                             <tr><td>
                                                  @if ($crmDetails->crm_line_of_business ==2)   
                                                     Member list:
                                                     @else
                                                     Vehicle List:
                                                   @endif  
                                                 
                                                 </td><td>Collects from the Insurer</td></tr>
                                    @endif
                                     
        <!--                                     <tr ><td>Does policy schedule is needed?</td><td><div class="custom-control custom-switch">
  <input type="checkbox" changeUrl='{!! route("changepolicyscheduleflag",[$crmDetails->customerId,$crmDetails->mainId]) !!}' class="custom-control-input" id="customSwitch1" @if($crmDetails->policy_schedule_flag ==1)   checked @endif >
  <label class="custom-control-label" for="customSwitch1"></label>
        </div></td></tr>-->

@if($crmDetails->policy_schedule_flag ==0)  
<tr><td>Reason:</td><td>{{$crmDetails->policy_schedule_reason}}</td></tr>

@endif

                                  

                                        <tr><td>Status:</td><td><a>{{$crmDetails->statusString}}</a></td></tr>
                                        @if($crmDetails ->status >=2)
                                        <tr><td>Technical reporting date:</td><td class="phoneNumber">{{ ($crmDetails->technical_reporting_date !=null)? date("d.m.Y",strtotime($crmDetails->technical_reporting_date)):''}}</td></tr>
                                        <tr><td>Last modified date:</td><td class="phoneNumber">{{ date("d.m.Y h:i",strtotime($crmDetails->updated_date))}}</td></tr>
                                        @endif
                                        <tr><td>Next notification date:</td><td class="phoneNumber">{{ ($crmDetails->notification_start_date !=null)? date("d.m.Y",strtotime($crmDetails->notification_start_date)):''}}</td></tr>
                                        @if($crmDetails ->type ==1 && $crmDetails ->status==5)
                                            <tr><td>Revise reason</td><td class="phoneNumber">{{$crmDetails->revise_reason}}</td></tr>
                                        @endif 
<!--                                        @if($crmDetails ->type ==1 && $crmDetails ->status==8)
                                            <tr><td>Reject reason:</td><td>{{$crmDetails->reject_reason}}</td></tr>
                                        @endif -->
@if($crmDetails->reject_reason !='')
                                            <tr><td>Reject reason:</td><td>{{$crmDetails->reject_reason}}</td></tr>
                                        @endif 
                                        
                                        @if($crmDetails ->comments !='')
                                            <tr><td>Comments:</td><td>{{$crmDetails ->comments}}</td></tr>
                                        @endif
                                   
                                </tbody>
                            </table>
                        </div>
                      </div>


                </div>
         <div class="col-md-6" style="border: 1px solid #f5f5f5" >
                           
                    
                    
                    <div id="panel-entries-block" class="panel panel-default open">
                      
                         <div class="panel-heading">
                            @if( in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles) ||   in_array('ROLE_SALES', Auth::user()->roles) || ($crmDetails->type == 3 && in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles)) )
                            <ul class="panel-actions list-inline pull-right">
                                        <li class="dpib_crm_insurer_add dib-cursor-style"><span class="panel-action-add"  data-toggle="tooltip" title="Add insurer"><span class="fas fa-plus text-blue"></span></span></li>
                                
                            </ul>
                            @endif
                                    <h3 class="panel-title">Prefered Insurer</h3>
                        </div>
                        <div id="entries-block" class="panel-collapse panel-body">
                                    @if(count($insquoteDetails) >0)                  
                            

                              <table class="table table-hovered table-bordered table-striped" id="brokenslip_entries-list" style="table-layout: fixed;">
                                <thead>
                                    <tr>
                                                <th style="width: 20%;">Insurer</th>
                                                <th style="width: 10%;">Status</th>
                                                <th style="width: 10%;">Premium amount</th>
                                        <th style="width: 10%;">Action</th>
                                    </tr>
                                </thead>
                                <thead>
                                                @foreach($insquoteDetails as $insquote) 
                                      <tr class="datarow">
                                                  <td class="nohover">{{ $insquote['name'] }}</td>
                                          <td class="nohover">
                                                      @if(isset($insquote['status']))
                                                      Policy uploaded
                                                      @elseif(count($insquote['quotes']) >0)
                                                      Quote uploaded
                                                      @elseif(count($insquote['brokingslips']) >0)
                                                      Broking slip uploaded
                                                      @else
                                                      Under process
                                              @endif


                                              </td>
                                                  <td> @if(count($insquote['quotes']) >0)
                                                        @if(isset($insquote['amount']))
                                                         {{ number_format($insquote['amount'], 2, '.', ',')}}
                                                          @else
                                                          0.00
                                                        @endif                                                    
                                                      @endif</td>
                                          <td class="nohover"> 
                                                     @if(isset($insquote['status']))

                                                      @elseif(count($insquote['quotes']) >0)

                                                      @elseif(count($insquote['brokingslips']) >0)

                                              @else
                                                     <a class="dpib_crm_insurer_delete" insurer_delete_url='{!! route("deletepreferedinsurer",[$crmDetails->mainId, $insquote["entryId"]]) !!}'  data-title="Delete insurer" ><span class="fas fa-archive text-danger" data-toggle="tooltip" title="" data-original-title="Delete insurer" ></span></a>
                                              @endif


                                          </td>

                                      </tr>
                                  
                                 @endforeach
                                   
                                </thead>
                            </table>
                             
                             
                             @endif
                            

                        </div>
                    </div>
                    
                    
                    
             
                    
                    
                    
                    
                    
                                
                            
                    @if(count($reciepientDetails['details']) >0) 
                    
                       
                    <div id="panel-customer_comments" class="panel panel-default open"><div class="panel-heading">
                     <h3 class="panel-title">Reciepient list</h3></div>
                        <div id="customer_overview" class="panel-collapse panel-body fixed-table-header">
                            <table class="info-table table-striped table table-hover" width='100%'>
                                <tbody>
                                  

                                  @foreach ($reciepientDetails['details'] as $reciepient)
                                    <tr>
                                      <td style='width:35%'>
                                        <span class='text-warning'> {{$reciepient->name}} </span><br/>                                        
                                       
                                      </td>
                                      <td><span ><i> {{$reciepient->email}}</i></span></td>
                                    </tr>
                                          
                                   @endforeach
                                                         
                                   
                                </tbody>
                            </table>
                        </div>
                      </div>
                    
                    @endif
                    
                    
                    


                        </div>

   <div id="panel-customer_comments" class="panel panel-default open col-md-12" style="margin-top:20px;">
       <div class="panel-heading">
                           
           @if($crmDetails ->status !=10 && $crmDetails ->status !=9 && $crmDetails ->status !=7)
           <ul class="panel-actions list-inline pull-right">

                                <li class="dpib_comment_add" ><span class="fas fa-plus text-blue" data-toggle="tooltip" title="" data-original-title="Add Comments"></span></li>


                            </ul>
           
           @endif
           <h3 class="panel-title">Comments</h3></div>
                        <div id="customer_overview" class="panel-collapse panel-body fixed-table-header">
                            <table class="info-table table-striped table table-hover" width='100%'>
                                <tbody>
                                    
                                   @foreach ($commentDetails as $commentDetail)
<tr>
    <td style='width:25%'>
        <span class='text-warning'> 
            @if(!empty($commentDetail->createdBy))
                {{$commentDetail->createdBy}}
            @else
                {{$commentDetail->createdBy}}
            @endif
        </span>
        <br/>
        <span class="text-warning">
            {{date('d.m.Y h:i:s A',strtotime($commentDetail->created_at))}}
        </span>
    </td>

    <td>
        <span style="margin-left:10px">
            <i>{{$commentDetail->comments}}</i>
        </span>
    </td>
 
    <td width="5%">
        @if(
    in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) &&
    $commentDetail->user_type == 'user' &&
    strtolower($commentDetail->department ?? '') == 'technical' && !in_array($crmDetails->status,[7,9,10])
)
        <form method="POST" action="{{ route('crmcomment.delete', $commentDetail->id) }}" 
              onsubmit="return confirm('Are you sure you want to delete this comment?')">
            {{ csrf_field() }}
            {{ method_field('DELETE') }}
            
           

            <button type="submit" class="btn btn-danger btn-xs">
                <i class="fa fa-trash"></i>
            </button>
        </form>
 @endif
    </td>
   
</tr>
@endforeach   
                                    
                                    
                                  

                                 
                                                         
                                   
                                </tbody>
                            </table>
                        </div>
                      </div>


            </div>
        <div id="content_document" class="tabcontent col-12"  style="display:none" rel="{{route('customercrmdocuments',[$crmDetails->customerId, $crmDetails->mainId])}}" >
           
            Document display area

        </div>
        
         <div id="content_brokingslip" class="tabcontent col-12"  style="display:none" rel="{{route('brokingsliplist',[$crmDetails->customerId, $crmDetails->mainId])}}" >
           
            Broking slip display area

        </div>
        
        

        <div id="content_log" class="tabcontent col-12"  style="display:none;" rel="{{route('crmrequestlogdata', $crmDetails->mainId)}}" >
            log display area 

        </div>
        <div id="content_quote" class="tabcontent col-12"  style="display:none;width:100%;" >
        
            
            <div class="card open">
     <div class="card-body"> 
    <div class="panel-heading">
        <ul class="panel-actions list-inline pull-right">
 
        
          
          <li data-toggle="tooltip" title="Upload a broking slip" id='dpib_quote_brokingslip_upload' openUrl='{!! route("brokenslipmainform",[$crmDetails->customerId,$crmDetails->mainId]) !!}' class="dib-cursor-style" style="padding-left:2px;margin-left:0px;"><a href="javascript:void(0)" class="btn waves-effect waves-light btn-rounded btn-primary">Upload a broking slip</a></li> 
          
         
        <li class="dpib_crm_quote_add dib-cursor-style" data-toggle="tooltip" title="Upload a quote"><a href="javascript:void(0)" class="btn waves-effect waves-light btn-rounded btn-danger">Upload a quote</a></li> 
        </ul> 
        <h1 class="card-title col-3">Quotes<small></small></h1> </div>
        <div class="table-responsive" style="width:98%">
               <table class="table color-table display nowrap table-hover table-striped table-bordered" >
                                        <thead>
                                            <tr>
                                                <th style="width:5%">Insurer</th>
                                                @if( in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)   )
                                                <th style="width:6%">Broking slip</th>
                                                @endif
                                                <th style="width:6%">Quote</th>
                                                <th style="width:6%">Number</th>
                                                <th style="width:6%">Amount</th>
                                                
                                                <th style="width:8%">Policy</th>                                                       
                                                <th style="width:12%">Last modified date</th>
                                                <th style="width:12%">Status</th>
                                                <th style="width:50%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                        @if(count($insquoteDetails) >0)                  
                        @foreach($insquoteDetails as $insquote) 

                        @if(count($insquote['brokingslips']) >0)

                                @foreach($insquote['brokingslips'] as $brkslip)
                                        <tr>
                                                <td>{{$insquote['name']}}</td>
                                                @if( in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)   )
                                                <td>
                                                    
                                        
                                                  <a href='{!! route("getfiledownload",[$crmDetails->customerId,"brokingslip",$crmDetails->mainId,$brkslip["filename"],0]) !!} '>{{ $brkslip["filename"] }}</a>
                                                    
                                                    
                                                
                                                </td>
                                                @endif
                                             
                                                <td>
                                                @if( $brkslip['quote_id'] !=null )
                                                  
                                                 @if( in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)   )
                                                 <a href='{!! route("getfiledownload",[$crmDetails->customerId,"quote",$crmDetails->mainId,$insquote["quotes"][$brkslip["quote_id"]]["filename"],0]) !!} '>{{ $insquote['quotes'][$brkslip['quote_id']]['filename'] }}</a>
                                                 @elseif($insquote['quotes'][$brkslip['quote_id']]['display_flag'] =="1")
                                                  <a href='{!! route("getfiledownload",[$crmDetails->customerId,"quote",$crmDetails->mainId,$insquote["quotes"][$brkslip["quote_id"]]["filename"],0]) !!} '>{{ $insquote['quotes'][$brkslip['quote_id']]['filename'] }}</a>
                                                 @endif
                                                @endif                                                
                                                </td>
                                                
                                                <td>
                                                   @if( $brkslip['quote_id'] !=null)
                                                    {{$insquote["quotes"][$brkslip["quote_id"]]["number"]}}
                                                    @endif
                                                    
                                                </td>
                                                <td>
                                                 
                                                    
                                                     @if( $brkslip['quote_id'] !=null)
                                                    {{ ($insquote["quotes"][$brkslip["quote_id"]]["amount"] >0) ? number_format($insquote["quotes"][$brkslip["quote_id"]]["amount"], 2, '.', ',') : $insquote["quotes"][$brkslip["quote_id"]]["amount"]    }}  
                                                    @endif
                                                   
                                                    
                                                </td>
                                                <td>
                                                     @if( $brkslip['quote_id'] !=null && $insquote['quotes'][$brkslip['quote_id']]['policy_id'] !=null)
                                                     
                                                    
                                                     
                                                     <a href='{!! route("policyoverview",$insquote["quotes"][$brkslip["quote_id"]]["policy_id"]) !!}' target="_blank">{{$insquote['quotes'][$brkslip['quote_id']]['policy_number']}}</a>
                                                     
                                                    @endif
                                                </td>
                                                
                                                
                                                <td>
                                                     
                                                 @if( $brkslip['quote_id'] !=null )
                                                   {{$insquote['quotes'][$brkslip['quote_id']]['updated_at']}}
                                                  @else
                                                     {{$brkslip['updated_date']}}
                                                   @endif
                                                
                                                </td>
                                                
                                                
                                                <td>
                                                    @if( $brkslip['quote_id'] !=null && $insquote['quotes'][$brkslip['quote_id']]['policy_id'] !=null) 
                                                        Policy uploaded
                                                     @elseif($brkslip['quote_id'] !=null)
                                                        Quote uploaded                                                   
                                                     @else
                                                         Broking slip uploaded
                                                   @endif  
                                                </td>
                                          
                                                          <td class="nohover"> 
                                               @if($brkslip['quote_id'] !=null)               
                                              <a href='{!! route("viewfile",[$crmDetails->customerId,"quote",$crmDetails->mainId,$insquote["quotes"][$brkslip["quote_id"]]["filename"]]) !!} ' target='_blank'><span class="fas fa-eye text-blue mr-right" data-toggle="tooltip" title="" data-original-title="View quotes"></span></a>
                                              
                                              <a class="dpib_brokingslip_sendmail" openUrl='{!! route("sendquotespopup",[$crmDetails->customerId,$crmDetails->mainId,$brkslip["quote_id"],"quote"]) !!}' data-title="Send quote"><span class="fas fa-envelope text-blue mr-right" data-toggle="tooltip" title="" data-original-title="Send email" ></span></a>
                                              @if ((in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)))
                                              <a class="dpib_brokingslip_sendmail" openUrl='{!! route("addpolicy",[$crmDetails->customerId,$crmDetails->mainId,$brkslip["quote_id"]]) !!}' data-title="Add policy" href='{!! route("addpolicy",[$crmDetails->customerId,$crmDetails->mainId,$brkslip["quote_id"]]) !!}'><span class="fas fa-plus text-blue" data-toggle="tooltip" title="" data-original-title="Add policy" ></span></a>
                                              @endif
                                              @endif  
                                              @if ((in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) && $brkslip['quote_id'] !=null)
                                                    @if($insquote['quotes'][$brkslip['quote_id']]['display_flag'] ==0)
                                                    <a class="dpib_quote_salesview" openUrl='{!! route("displayquote",[$crmDetails->customerId,$crmDetails->mainId,$brkslip["quote_id"]]) !!}' data-title="Add policy" href='#' action-type="1" ><span class="mdi mdi-account-off text-red" data-toggle="tooltip" title="" data-original-title="Enable sales display" ></span></a>
                                                    @else
                                                    <a class="dpib_quote_salesview" openUrl='{!! route("displayquote",[$crmDetails->customerId,$crmDetails->mainId,$brkslip["quote_id"]]) !!}' data-title="Add policy" href='#' action-type="0" ><span class="mdi mdi-account text-blue" data-toggle="tooltip" title="" data-original-title="disable sales display" ></span></a>
                                                    @endif
                                              @endif
                                              @if( ($brkslip['quote_id'] !=null && (isset($insquote['quotes'][$brkslip['quote_id']]) && $insquote['quotes'][$brkslip['quote_id']]['policy_number'] ==null ) ) && (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)))
                                               <a class="dpib_crm_quote_delete" delete_url='{!! route("quotedelete",[$crmDetails->customerId, $crmDetails->mainId,$brkslip["quote_id"]]) !!}'  data-title="Delete quote" ><span class="fas fa-archive text-danger" data-toggle="tooltip" title="" data-original-title="Delete quote" ></span></a>
                                              @endif
                                          </td>   
                                                    
                                               
                                        </tr>
                                @endforeach
                        @elseif(count($insquote['quotes']) >0)
                                @foreach($insquote['quotes'] as $rquote)
                                
                                    <tr @if($rquote['flag'] ==1) style="background-color: #4A909F;color:#fff" @endif >
                                        <td>{{$insquote['name']}}</td>
                                        @if( in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)   )
                                        <td>
                                            
                                        </td>
                                             @endif  
                                                <td>
                                                  @if( in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)   )  
                                                    
                                                  <a href='{!! route("getfiledownload",[$crmDetails->customerId,"quote",$crmDetails->mainId,$rquote["filename"],0]) !!} '>{{ $rquote['filename'] }}</a>  
                                                    @elseif($rquote['display_flag'] =="1") 
                                                     <a href='{!! route("getfiledownload",[$crmDetails->customerId,"quote",$crmDetails->mainId,$rquote["filename"],0]) !!} '>{{ $rquote['filename'] }}</a> 
                                                  @endif 
                                                </td>
                                                <td>
                                                 {{ $rquote['number']  }}
                                                </td>
                                                <td>
                                                   {{ number_format($rquote['amount'], 2, '.', ',')   }}  
                                                </td>
                                                <td>
                                                     @if(  $rquote['policy_id'] !=null)
                                       
                                                      <a href='{!! route("policyoverview",$rquote["policy_id"]) !!} '>{{$rquote['policy_number']}}</a>
                                                    @endif
                                                </td>
                                                <td>{{$rquote['updated_at']}}</td>
                                                <td>
                                                     @if( $rquote['policy_id'] !=null )
                                                     Policy uploaded
                                                     @else
                                                          Quote uploaded
                                                   @endif  
                                                
                                                </td>
                                               <td class="nohover">
                                               @if($rquote["quote_id"] !=null)               
                                              <a href='{!! route("viewfile",[$crmDetails->customerId,"quote",$crmDetails->mainId,$rquote["filename"]]) !!} ' target='_blank'><span class="fas fa-eye text-blue mr-right" data-toggle="tooltip" title="" data-original-title="View quotes"></span></a>
                                              
                                              <a class="dpib_brokingslip_sendmail" openUrl='{!! route("sendquotespopup",[$crmDetails->customerId,$crmDetails->mainId,$rquote["quote_id"],"quote"]) !!}' data-title="Send quote"><span class="fas fa-envelope text-blue mr-right" data-toggle="tooltip" title="" data-original-title="Send email" ></span></a>
                                              <a class="dpib_brokingslip_sendmail" openUrl='{!! route("addpolicy",[$crmDetails->customerId,$crmDetails->mainId,$rquote["quote_id"]]) !!}' data-title="Add policy" href='{!! route("addpolicy",[$crmDetails->customerId,$crmDetails->mainId,$rquote["quote_id"]]) !!}'><span class="fas fa-plus text-blue" data-toggle="tooltip" title="" data-original-title="Add policy" ></span></a>
                                              @endif  
                                              @if ((in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) )
                                              @if($rquote['display_flag'] ==0)
                                              <a class="dpib_quote_salesview" openUrl='{!! route("displayquote",[$crmDetails->customerId,$crmDetails->mainId,$rquote["quote_id"]]) !!}' data-title="Add policy" href='#' action-type="1" ><span class="mdi mdi-account-off text-red" data-toggle="tooltip" title="" data-original-title="Enable sales display" ></span></a>
                                              @else
                                              <a class="dpib_quote_salesview" openUrl='{!! route("displayquote",[$crmDetails->customerId,$crmDetails->mainId,$rquote["quote_id"]]) !!}' data-title="Add policy" href='#' action-type="0" ><span class="mdi mdi-account text-blue" data-toggle="tooltip" title="" data-original-title="disable sales display" ></span></a>
                                              @endif
                                              @endif
                                              @if($rquote["policy_number"] ==null)
                                               <a class="dpib_crm_quote_delete" delete_url='{!! route("quotedelete",[$crmDetails->customerId, $crmDetails->mainId,$rquote["quote_id"]]) !!}'  data-title="Delete quote" ><span class="fas fa-archive text-danger" data-toggle="tooltip" title="" data-original-title="Delete quote" ></span></a>
                                              @endif
                                          </td>   
                                    </tr>
                                @endforeach
                        @else
                                <tr>
                                    <td>{{$insquote['name']}}</td>
                                     @if( in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)   )
                                                <td style="width:10%"></td>
                                                @endif
                                     <td style="width:10%"></td>
                                                <td style="width:8%"></td>
                                                <td style="width:15%"></td>                                                      
                                                <td style="width:12%"></td>
                                                <td style="width:12%"></td>
                                               <td style="width:12%"></td> 
                                               <td style="width:12%"></td>
                                              
                                               
                                    
                                </tr>
                        @endif


                        @endforeach

                        @else
                        <tr>
                            <td colspan='7' style="width:100%">No record</td>

                        </tr>
                        @endif

                    </tbody>
                                    </table>
            </div>
        </div>
                
<!--        COMPARISON DOCUMENT-->

           <div id="panel-entries-block" class="panel panel-default open">
                        <div class="panel-heading">
                            @if( in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)   )
                            <ul class="panel-actions list-inline pull-right">
                                <li ><a href="{{route("createcomparisondoc",[$crmDetails->customerId,$crmDetails->mainId])}}" class="btn waves-effect waves-light btn-rounded btn-success">Create comparison list</a></li> 
                                <li class="dpib_customer_crm_comparisondoc_add dib-cursor-style"><span class="panel-action-add"  data-toggle="tooltip" title="Add a document"><span class="fas fa-plus text-blue"></span></span></li>
                                
                            </ul>
                            @endif
                            <h3 class="panel-title">Comparison documents</h3>
                        </div>
                        <div id="entries-block" class="panel-collapse panel-body">
                            
                             @if( $comparisonfiles ->count() >0) 
                              <table class="table table-hovered table-bordered table-striped" id="brokenslip_entries-list" style="table-layout: fixed;">
                                <thead>
                                    <tr>
                                        <th style="width: 30%;">Filename</th>                                       
                                        <th style="width: 8%;">Uploaded date</th>
                                        <th style="width: 10%;">Action</th>
                                    </tr>
                                </thead>
                                <thead>
                                       @foreach ($comparisonfiles as $comparisonfile)
                                      <tr class="datarow">
                                          <td class="nohover"><a href='{!! route("getfiledownload",[$crmDetails->customerId,"comparison",$crmDetails->mainId,$comparisonfile->filename,0]) !!} '>{{ $comparisonfile->filename }}</a></td>
                                          <td class="nohover">{{ date("d.m.Y h:i",strtotime($comparisonfile->uploaded_at))  }}</td>
                                          <td class="nohover"> 
                                              <a href='{!! route("viewfile",[$crmDetails->customerId,"comparison",$crmDetails->mainId,$comparisonfile->filename]) !!} ' target='_blank'><span class="fas fa-eye text-blue mr-right" data-toggle="tooltip" title="" data-original-title="View comparison doc"></span></a>
                                              <a class="dpib_brokingslip_sendmail" openUrl='{!! route("sendquotespopup",[$crmDetails->customerId,$crmDetails->mainId,$comparisonfile->mainId,"comparison"]) !!}' data-title="Send comparison document"><span class="fas fa-envelope text-blue" data-toggle="tooltip" title="" data-original-title="Send email" ></span></a>
                                              
                                          </td>
                                      </tr>
                                  
                                 @endforeach
                                   
                                </thead>
                            </table>
                             
                             
                             @endif
                            

                        </div>
                    </div>


        
<!--        END COMPARISON DOCUMENT-->
                
                
                
</div>
            
            
            
            
            
        

        </div>
        
        
         <div id="content_policy" class="tabcontent col-12 tab-pane"  style="display:none;" >
       
             <div class="table-responsive">
                                    <table class="table color-table">
                                        <thead>
                                            <tr>
                                                <th>Policy number</th>
                                                <th style='width:10%'>Insurer</th>
                                                <th>Premium amount</th>
                                                <th>Inception date</th>
                                                <th>End date</th>
                                                <th>Created date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                          @if(count($policyDetails) >0)                  
                              @foreach($policyDetails as $policydetail) 
                    <tr>
                        
                        <td><a href="{{route('policyoverview',[$policydetail->id])}}" target='_blank'>{{$policydetail->policy_number}}</a></td>
                       
                        <td>{{$policydetail->insurer_name}}</td>
                        <td>{{ floatval($policydetail->gross_amount)}}</td>
                         <td>{{date('d.m.Y',strtotime($policydetail->start_date))}}</td>
                        <td>{{date('d.m.Y',strtotime($policydetail->end_date))}}</td>
                        <td>{{date('d.m.Y h:i',strtotime($policydetail->created_at))}}</td>
                        <td>{{$policydetail->statusString}}</td>                        
                    </tr>
                     @endforeach
                     
                     @else
                     <tr>
                                                <td colspn='7'>No record</td>
                                                
                                            </tr>
                     @endif
                                       
                                        </tbody>
                                    </table>
                                </div>

        </div>

        
          <div id="content_sla" class="tabcontent col-12"  style="display:none;" >
   
           
                 <table class="table table-hovered table-bordered table-striped" id="brokenslip_entries-list" style="table-layout: fixed;">
                                <thead>
                                    <tr>
                                                <th style="width: 20%;">Status</th>
                                                <th style="width: 10%;">Entry time</th>
                                                <th style="width: 10%;">Exit time</th>
                                        <th style="width: 10%;">Stay time(days)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($slaDetails)>0)
                                   
                                    @foreach($slaDetails as $timedetails)
                                    <tr>
                                                <td style="width: 20%;">{{$timedetails->newstatusString}}</td>
                                                <td style="width: 10%;">{{date("d.m.Y H:i",strtotime($timedetails->entry_time)) }}</td>
                                                @if($timedetails->new_status !=10 && $timedetails->new_status !=9 && $timedetails->new_status !=7)
                                                <td style="width: 10%;">{{date("d.m.Y H:i",strtotime($timedetails->exit_time)) }}</td>
                                                <td style="width: 10%;">{{$timedetails->diff_business_days}}</td>
                                                @else
                                                <td style="width: 10%;">-</td>
                                                <td style="width: 10%;">-</td>
                                                @endif
                                    </tr>
                                   @endforeach 
                                     @else
                                     <tr>
                                                <td colspan="4">No record found</td>
                                                
                                    </tr>
                                      @endif
                                </tbody>
                                
                 </table>

        </div>
    </div>

</div>
<script id='comment_add_template' type='text/template'>
        
        {{ Form::open(array('route' => array('savesalescomments',$crmDetails->customerId,$crmDetails->mainId), 'name' => 'form_claimant_add','id'=>'form_claimant_add','files'=>'true' )) }}
    @csrf   
   
<div class="dialogform">
    <table class="insly_dialogform">
    <tbody><tr style="display:none;">
                    <td></td>
                <td>
                                            
                                    </td>
    </tr>
    <tr style="display:none;">
                    <td></td>
                <td>
                                                <input type="hidden" id="crm_request_id" name="crm_request_id" value="{{$crmDetails->mainId}}">
                                    </td>
    </tr>
    <tr id="field_claim_claimant_name" class="field ">
                    <td class="">
    <div class="label ">
                <span class="text-danger icon-asterix"></span>
        <span class="title">Comment</span>
    </div>
</td>
                <td>
            <div class="element">
              <textarea name="crm_comment" value="" autocomplete="off" wrap="soft" rows="4" class="form-control editor required"  required='required' error-message="Comment field is mandatory"></textarea>
                                                                
                                                                                                                            </div>
        </td>
    </tr>

</tbody></table></div>
  {{ Form::close() }}
</script>


<script id='policyscheduleflag_add_template' type='text/template'>
        
        
   
<div class="dialogform">
    <table class="insly_dialogform">
    <tbody><tr style="display:none;">
                    <td></td>
                <td>
                                            
                                    </td>
    </tr>
    <tr style="display:none;" id="reason_field" class="alert alert-danger alert-block">
                    <td></td>
                <td>Reason field is mandatory</td>
    </tr>
    <tr id="field_claim_claimant_name" class="field ">
                    <td class="">
    <div class="label ">
                <span class="text-danger icon-asterix"></span>
        <span class="title">Reason</span>
    </div>
</td>
                <td>
            <div class="element">
              <textarea id="policyscheduleflag_reason" name="policyscheduleflag_reason" value="" autocomplete="off" wrap="soft" rows="4" class="form-control editor required"  required='required' error-message="Comment field is mandatory" reasonUrl='{!! route("changepolicyscheduleflag",[$crmDetails->customerId,$crmDetails->mainId]) !!}'></textarea>
                                                                
                                                                                                                            </div>
        </td>
    </tr>

</tbody></table></div>
  
</script>


<script id='quote_upload_template' type='text/template'>
        
        {{ Form::open(array('route' => array('createquote',$crmDetails->customerId, $crmDetails->mainId), 'name' => 'form_quote_generation','id'=>'form_quote_generation','files'=>'true' )) }}
@csrf    
<div class="dialogform">
    <table class="insly_dialogform" id='brokenslip_creation_table'>
        <tbody>
            <tr id="field_documenttype_oid" class="field dp_main_tr">
                <td class="">
                    <div class="label">
                        <span class="text-danger "></span>
                        <span class="title">Insurance company</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        {{ Form::select('insurance_company',  $selectedInsurer, null,array('name'=>'companyId','id' =>'insurance_company','required'=>'required','class'=>'required form-control','error-message' =>"Insurance company field is mandatory" ))}}  
                    </div>
                </td>
            </tr>
                 <tr id="field_quote_comment" class="field ">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Comment</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input type="text" id="quote_comment" name="quote_comment" value="" autocomplete="off" maxlength="255">
                            </div>
                        </td>
                    </tr>
        
             <tr id="field_quote_comment" class="field ">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Premium (w/o vat)</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                               <input type="text" id="quote_amount" class="required"  name="quote_amount" value="" autocomplete="off" error-message ="Premium amount is mandatory and should be greater than zero" required>
                            </div>
                        </td>
                    </tr>       
        
            <tr id="field_document_upload" class="field dp_main_tr">
                <td class="">
                    <div class="label ">
                        <span class="text-danger"></span>
                        <span class="title">File</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <input type="file" class="required" id="quote_file" name="quote_file[]" multiple="multiple" value="" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" autocomplete="off" error-message="File field is mandatory" required>
                    </div>
                </td>
            </tr>
            
            
            
            


        </tbody></table></div>
{{ Form::close() }}
</script>
<script id='sales_request_assign_template' type='text/template'>
        
        {{ Form::open(array('route' => array('assignsalescrmrequest',$crmDetails->mainId), 'name' => 'form_sales_request_assign','id'=>'form_sales_request_assign','files'=>'true' )) }}
        
             <div class="col-lg-12">
                                <div class="card">
                                
                                    <div class="card-body card-block">
                                        <div class="form-group">
                                            <label for="vat" class=" form-control-label">Team members</label>
                                           
                                                {{ Form::select('technical_team',  $assignUsers, null,array('id' =>'technical_team','required'=>'required','class'=>'form-control-lg form-control','error-message' =>"Gender field is mandatory" ))}}  
                                        </div>
                                                                               
                                        
                                    </div>
                                </div>
                            </div>
                            {{Form::close()}}
      
</script>

<script id='sales_request_reason_field' type='text/template'>
        
      {{ Form::open(array('route' => array('customercrmstatusedit', $crmDetails->customerId,$crmDetails->mainId), 'name' => 'form_crm_status_edit','id'=>'form_crm_status_edit','files'=>'true' )) }}
    @csrf    
    <div class="dialogform"><table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_document_comment" class="field" >
                        <td class="">
                            <div class="label ">
                                <span class="text-danger"></span>
                                <span class="title">Comment</span>
                            </div>
                        </td> 
                        <td>
                            <div class="element">
                                                                       
                                <textarea name="crm_comment" id="crm_comment" value="" autocomplete="off" wrap="soft" rows="4" class="form-control editor required"   error-message="Comment field is mandatory"></textarea>       
                                     <input type='hidden' name='crm_status' class="crm_status" value='{{$crmDetails->status}}'/>
                            </div>
                        </td>
                    </tr>
                    
                 <tr id="field_reason_file_upload" class="field">
                <td class="">
                    <div class="label ">
                        <span class="text-danger"></span>
                        <span class="title">File</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <input type="file"  id="documentFile" name="document_file[]" value="" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" autocomplete="off" error-message="File is mandatory" >
                    </div>
                </td>
            </tr>
            @if(count($quoteselection)>0)
                  <tr id="field_firmorder_selection" class="field dp_main_tr">
                <td class="">
                    <div class="label" style="margin-right:15px;">
                        <span class="text-danger"></span>
                        <span class="title">Quotations</span>
                    </div>
                </td>
                <td >

                     <div class="element row" style="background-color:#fff !important">

                                                @foreach($quoteselection as  $key =>$quotes)
                                                <div class='col-md-3' id='insurer_check'> 
                                                
                                                  <input type="radio" class="form-check-input" id="selectedquote_{{$key}}" name='selected_quotation' value='{{$key}}' />
                                                    <label class="form-check-label" style="background-color:#fff !important" for="selectedquote_{{$key}}">{!! $quotes !!}</label>


                                                </div>
                                                @endforeach


                                            </div>
                    
                    
                    
                    
                   
                </td>
            </tr>
            @endif
                    
                    
                </tbody></table></div>
    {{ Form::close() }}
      
</script>


<script id='email_reciepient_selection' type='text/template'>
        
      {{ Form::open(array('route' => array('savereciepient', $crmDetails->mainId), 'name' => 'form_email_selection','id'=>'form_email_selection','files'=>'true' )) }}
    @csrf    
    <div class="dialogform" style='min-height:200px'>
<table class="insly_dialogform">
                <tbody>                    
                    <tr id="field_document_comment" class="field" >
                        <td class="">
                            <div class="label ">
                                <span class="text-danger"></span>
                                <span class="title">Members</span>
                            </div>
                        </td> 
                        <td>
                            <div class="dropdown">
                            
                            
                            {{ Form::select('email_team',  $maillist, $reciepientDetails['ids'],array('id' =>'email_team','name'=>'email_team[]','required'=>'required','multiple'=>'multiple','class'=>'form-control-lg form-control selectpicker form-control btn-info required','error-message' =>"Members field is mandatory" ))}}  
                                    
                            </div>
                        </td>
                    </tr>
                    
                    
                    

                </tbody></table></div>
    {{ Form::close() }}
      
</script>

<script id='insurer_update_template' type='text/template'>

        {{ Form::open(array('route' => array('crmrequestinsureredit',$crmDetails->customerId, $crmDetails->mainId), 'name' => 'form_insurerlist_update','id'=>'form_insurerlist_update','files'=>'true' )) }}
@csrf    
<div class="panel-body">
    <table class="insly-form" id='brokenslip_creation_table'>
        <tbody>
            <tr id="field_insurance_company" class="field dp_main_tr">
                <td class="">
                    <div class="label" style="margin-right:15px;">
                        <span class="text-danger"></span>
                        <span class="title">Insurance company</span>
                    </div>
                </td>
                <td >

                     <div class="element row" style="background-color:#fff !important">

                                                @foreach($insuranceCompany as  $key =>$inscompany)
                                                <div class='col-md-3' id='insurer_check'> 
                                                  <input type="checkbox" class="form-check-input" id="ins_{{$key}}" name='prefered_insurance_company[]' value='{{$key}}' />
                                                    <label class="form-check-label" style="background-color:#fff !important" for="ins_{{$key}}">{{$inscompany}}</label>


                                                </div>
                                                @endforeach


                                            </div>
                    
                    
                    
                    
                   
                </td>
            </tr>
                 
         
            
            
            


        </tbody></table></div>
{{ Form::close() }}
</script>




<script id='quote_brokingslip_upload_template' type='text/template'>
        
        {{ Form::open(array('route' => array('uploadbrokingslip',$crmDetails->customerId, $crmDetails->mainId), 'name' => 'form_quote_brokingslip_generation','id'=>'form_quote_brokingslip_generation','files'=>'true' )) }}
@csrf    
<div class="dialogform">
    <table class="insly-form" id='brokenslip_creation_table'>
        <tbody>
            <tr id="field_insurance_company" class="field dp_main_tr">
                <td class="">
                   <div class="label" style="margin-right:15px;">
                        <span class="text-danger"></span>
                        <span class="title">Insurance company</span>
                    </div>
                </td>
                <td>
                    
                    
                           <div class="element row" style="background-color:#fff !important">
                                                
                                                @foreach($selectedInsurer as  $key =>$inscompany)
                                                <div class='col-md-3' id='insurer_check'> 
                                                  <input type="radio" class="form-check-input" id="ins_{{$key}}" name='insurance_company' value='{{$key}}' />
                                                    <label class="form-check-label" style="background-color:#fff !important" for="ins_{{$key}}">{{$inscompany}}</label>
                                                    
                                                    
                                                </div>
                                                @endforeach
                                                

                                            </div>
                </td>
            </tr>
            <tr id="field_document_comment" class="field dp_main_tr" style="display:none">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Product</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                    <input type="hidden" name="insurance_product" id="insurance_product" value="{{$crmDetails->crm_product}}"/>
                    </div>
                </td>
            </tr>
            <tr id="field_document_comment" class="field dp_main_tr">
                <td class="">
                    <div class="label ">
                        <span class="text-danger"></span>
                        <span class="title">File</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <input type="file" class="required" id="broking_slip_file" name="broking_slip_file" value="" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" autocomplete="off" error-message="File is mandatory" required>
                    </div>
                </td>
            </tr>
            
            
            
            


        </tbody></table></div>
{{ Form::close() }}


</script>



<script id='request_status_underissuance_change_template' type='text/template'>

        {{ Form::open(array('route' => array('saveunderissuancestatus', $crmDetails->mainId), 'name' => 'form_underissuance_save','id'=>'form_underissuance_save','files'=>'true' )) }}
@csrf  

<div class="panel-body">

<div class="alert alert-danger alert-block" id="underissuanceErrorBlock" style='display:none'>
		
        <strong>Please select customer approved quotation!!!!!</strong>
</div>
    <table class="insly-form" id='brokenslip_creation_table'>
        <tbody>
            <tr id="field_insurance_company" class="field dp_main_tr">
                <td class="">
                    <div class="label" style="margin-right:15px;">
                        <span class="text-danger"></span>
                        <span class="title">Quotations</span>
                    </div>
                </td>
                <td >

                     <div class="element row" style="background-color:#fff !important">

                                                @foreach($quoteselection as  $key =>$quotes)
                                                <div class='col-md-3' id='insurer_check'> 
                                                  <input type="radio" class="form-check-input" id="selectedquote_{{$key}}"   {{ ($key ==$crmDetails->selectedQuote)? "checked=checked":"" }}  name='selected_quotation' value='{{$key}}' />
                                                    <label class="form-check-label" style="background-color:#fff !important" for="selectedquote_{{$key}}">{!! $quotes !!}</label>

                                                </div>
                                                @endforeach


                                            </div>
                    
                    
                    
                    
                   
                </td>
            </tr>
                 
         
            
            
            


        </tbody></table></div>
{{ Form::close() }}
</script>




@endsection
@section('customcss')
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/dist/css/pages/ribbon-page.css') }}">
<link rel="stylesheet" type="text/css" href=" {{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}"> 
<link href="{{ asset('elitedesign/assets/node_modules/multiselect/css/multi-select.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />
 
 <style>
 .bootstrap-select:not([class*=col-]):not([class*=form-control]):not(.input-group-btn) {
                  width: 50%;
               } 
 .bootstrap-select .dropdown-menu {
    min-width:60%
}
   </style>    


@endsection

@section('pagescript')
  <script src="{{ asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.js') }}" type="text/javascript"></script>                                  
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

<script src="{{ asset('js/dibcustom/dib-customer-overview.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/dibcustom/dib-quote-request.js') }}" type="text/javascript"></script>
<script type="text/javascript" src="{{ asset('elitedesign/assets/node_modules/multiselect/js/jquery.multi-select.js') }}"></script>

<script>
      $(function(){
          

      var options = {};
      var quoteRequest = new DibQuoterequest(options);
      quoteRequest.initialSetting()


      $(document).on('change','#customSwitch1',function() {
        var flag=0;

         if($(this).prop('checked')) {
            $.ajax({
                    url: $(this).attr('changeUrl'),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: "post",
                    data:{'scheduleflag':1}

            }).done(function (data) {

                location.reload();
            });
         } else {
             $("#dp_policyscheduleflag_form").remove();                                   


                                    $('body').append('<div id="dp_policyscheduleflag_form" title="Reason"  >' +$("#policyscheduleflag_add_template").html() + '</div>');
                                    var dialogElement = $("#dp_policyscheduleflag_form");
                                        
                                     dialogElement.dialog({
                                            width: 500,
                                           
                                            modal: true,
                                            buttons: {
         
                                                    "Edit": {
                                                                
                                                                class: "btn waves-effect waves-light btn-rounded btn-success dp_document_data_edit",
                                                                text: 'Save',
                                                                click: function () {
                                                                    $.ajax({
                                                                            url: $("#policyscheduleflag_reason").attr('reasonUrl'),
                                                                            headers: {
                                                                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                                            },
                                                                            data :{'scheduleflag':0,'document_comment':$("#policyscheduleflag_reason").val()
                                                                          },
                                                                          beforeSend: function( xhr ) {
    $("#reason_field").hide();
    if($.trim($("#policyscheduleflag_reason").val())=='') {
         $("#reason_field").show();
         return false;
    }
  }

           
                                                                            }).done(function(data) {
                                                                                if(data.status) {
                                                                                   dialogElement.dialog('close');
                                                                                   dialogElement.remove();
                                                                                   
                                                                                   DIB.progressDialog(LOCALE.get('DIB.COMMON.Progress.Loading'));
                                                                                   DIB.closeProgressDialog();
                                                                                   location.reload(); 
                                                                                }
                                                                            })
                                                                    
                                                                }
                                                            },
                                                    "cancel":   {
                                                                    class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                                    text: 'Cancel',
                                                                    click: function () {
                                                                        dialogElement.dialog('close');
                                                                        dialogElement.remove();
                                                                        location.reload();
                                                                    }
                                                                }
            
                                                      },

                                            close: function (event, ui) {

                                            }
                                    });
         }
         
        



      })






      //Edit document
    
    $(document).off('click','.dpib_document_edit');
    $(document).on('click','.dpib_document_edit',function(){
        
            var documentId = $(this).attr('docId');
            var customerId = $(this).attr('customerId');

            var linkString = '{!! route("customerdocedit",["##customerId##","##docId##"]) !!}';
            var link = linkString.replace("##customerId##", customerId).replace("##docId##", documentId);
            $.ajax({
                url: link,
                type: "GET"           
           
            }).done( function (data) {
                                if(data.status) { 
                                    
                                    $("#dp_edit_selected_doc").remove();  
                                    $('body').append('<div id="dp_edit_selected_doc" title="Edit document"  >' + data.content + '</div>');
                                    var dialogElement = $("#dp_edit_selected_doc");
                                        
                                     dialogElement.dialog({
                                            width: 500,
                                           
                                            modal: true,
                                            buttons: {
         
                                                    "Edit": {
                                                                
                                                                class: "btn waves-effect waves-light btn-rounded btn-success dp_document_data_edit",
                                                                text: 'Edit',
                                                                click: function () {
                                                                    $.ajax({
                                                                            url: $('form#form_document_edit').attr('action'),
                                                                            headers: {
                                                                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                                            },
                                                                            data :{'documenttype_oid':$('#documenttype_oid').val(),'document_comment':$('#document_comment').val()}
           
                                                                            })


                                                                    .done(function(data) {
                                                                                if(data.status) {
                                                                                   dialogElement.dialog('close');
                                                                                   dialogElement.remove();
                                                                                   //loading document datatable once more
                                                                                   $('#tab_document').find('a').trigger('click');
                                                                                   DIB.progressDialog(LOCALE.get('DIB.COMMON.Progress.Loading'));
                                                                                   DIB.closeProgressDialog(); 
                                                                                }
                                                                            })
                                                                    
                                                                }
                                                            },
                                                    "cancel":   {
                                                                    class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                                    text: 'Cancel',
                                                                    click: function () {
                                                                        dialogElement.dialog('close');
                                                                        dialogElement.remove();
                                                                    }
                                                                }
            
                                                      },

                                            close: function (event, ui) {

                                            }
                                    });  
                                }
             });
       
    });
    
              //Document upload initialization
    $(document).on('click','.dpib_customer_crm_comparisondoc_add',function(){
     $.ajax({
            url: "{!! route('comparisonuploadform',[$crmDetails->customerId,$crmDetails->mainId]) !!}",
            type: "GET"

        }).done(function (data) {
            DIB.alert(data.html, 'Add comparison document',false, false, false,'customdocadd');            

            $("button.primary").off('click');
            $("button.primary").on('click', function (event) {
        event.preventDefault();

                if($('#document_file')[0].files.length <=0) {
                   DIB.displayErrors("File is mandatory", LOCALE.get('insly.common.whoops'));  
                } else if($('#document_file')[0].files.length >0) {
                  var checkFlag = FORM.validateFile($('#document_file'), 128, 'Maximum file upload size 128 MB exceeded!');
                  
                  if(checkFlag) {
                   $("#form_document_add").submit();   
                  }
                   
                } else {
                    
                }
           
                  
                
            });


        });
    
    });
    
    
                  //Change display flag of quotes
                  $(document).off('click','.dpib_quote_salesview');
    $(document).on('click','.dpib_quote_salesview',function(){
     $.ajax({
            url: $(this).attr("openUrl"),
            data: { displayflag: $(this).attr("action-type") },
            type: "GET"

        }).done(function (data) {
    if(data.success) {
            location.reload();   
       }


        });
    
    });
    
    
    
    $(document).off('click','.dpib-status-change');
    $(document).on('click','.dpib-status-change',function(){
        $("#underissuanceErrorBlock") .hide();
            $('.crm_status').val($(this).data('status'));
         var selectedStatus = $(this).data('status');   
         
            var arr = [ 5,6,8,10];  
             if( $(this).data('status') == 13) { //Under issuance case
                    $("#db_reason_add_popup").remove();
                    var template = _.template($("#request_status_underissuance_change_template").html());
                    var result = template();
                    $('body').append('<div id="db_reason_add_popup" title="Select quotation" style="display:none" >' + result + '</div>');
                    var dialogElement = $("#db_reason_add_popup");

                             dialogElement.dialog({
                                 width: 900,
                                modal: true,
                                buttons: {
                                                 "Save": {
                                                                class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                text:'Save',

                                                                click: function() {
                                                                                            DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                                                                                                if($('input[name="selected_quotation"]:checked').length <= 0) {
                                                                                                   $("#underissuanceErrorBlock").show();
                                                                                                    
                                                                                                } else {
                                                                                                   $(".preloader").show();
                                                                                                   $("#underissuanceErrorBlock") .hide();
                                                                                                   $("form#form_underissuance_save").submit(); 
                                                                  
                                                                                                }


                                                                                    }
                                                                },
                                                "cancel": {
                                                  class: "btn waves-effect waves-light btn-rounded btn-danger",
                                                  text:'Cancel',
                                                    click: function() {
                                                      dialogElement.dialog('close');
                                                      dialogElement.remove();
                                                    }
                                                }
                                }


                    });


             } else if( jQuery.inArray( $(this).data('status'), arr )  > -1   ) {
 
          $("#db_reason_add_popup").remove();



        var template = _.template($("#sales_request_reason_field").html());
        var result = template();



        $('body').append('<div id="db_reason_add_popup" title="Add reason" style="display:none" >' + result + '</div>');
        var dialogElement = $("#db_reason_add_popup");
        dialogElement.dialog({
          width: 900,
          
          modal: true,
          buttons: {
            "Save": {
              class: "btn waves-effect waves-light btn-rounded btn-success",
               text:'Save',
     
              click: function() {
                 DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                                var isValid = true;
         var errorMessage = "";
                var i=0;
      
                $(".required:visible").each(function(){                
                 if($.trim($(this).val())=='' || $.trim($(this).val()) == null) {
                    isValid = false; 
                    $(this).addClass('form-control-danger');
                    $(this).parent('.element').addClass('has-danger')
                    if( i==0 ) {
                     errorMessage+="<b>The following errors occurred while validating data:"+"</b><br/>";
                     i++;
                    }
                    errorMessage+="<b>"+ $(this).attr('error-message')+"</b><br/>"
                  
                 } else {
                    $(this).removeClass('error'); 
                    $(this).removeClass('form-control-danger');
                    $(this).parent('.element').removeClass('has-danger')
                 }
                });
                

            if(isValid) {
                $(".preloader").show();
                $("form#form_crm_status_edit").submit();
            } else {
              DIB.alert(errorMessage,'Error!!!!');    
            }

              }
            },
            "cancel": {
              class: "btn waves-effect waves-light btn-rounded btn-danger",
              text:'Cancel',
              click: function() {
                dialogElement.dialog('close');
                dialogElement.remove();
              }
            }
          },
          open: function() {
            $('#form_crm_status_edit .crm_status').val(selectedStatus);
            $("#field_reason_file_upload").hide();
            $("#field_firmorder_selection").hide();
            
        
            if(selectedStatus ==6) { 
             $("#field_reason_file_upload").show();
             $("#field_firmorder_selection").show();   
           } 

          }

        });



        DIB.centerDialog();
          
          
          
          
          
          
       } else {
      
 $(".preloader").show();
 $("#form_crm_status_edit").submit();  
       }
       
    });
    

 $(document).off('click','.dpib_comment_add');
    $(document).on('click','.dpib_comment_add',function(){


        $("#db_comment_add_popup").remove();



        var template = _.template($("#comment_add_template").html());
        var result = template();



        $('body').append('<div id="db_comment_add_popup" title="Add comment" style="display:none" >' + result + '</div>');
        var dialogElement = $("#db_comment_add_popup");
        dialogElement.dialog({
          width: 900,
          
          modal: true,
          buttons: {
            "Save": {
              class: "btn waves-effect waves-light btn-rounded btn-success comment_save",
               text:'Save',
     
              click: function() {
                 DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

               
                                var isValid = true;
         var errorMessage = "";
                var i=0;
                $(".required:visible").each(function(){                
                 if($(this).val()=='' || $(this).val() == null) {
                    isValid = false; 
                    $(this).addClass('form-control-danger');
                    $(this).parent('.element').addClass('has-danger')
                    if( i==0 ) {
                     errorMessage+="<b>The following errors occurred while validating data:"+"</b><br/>";
                     i++;
                    }
                    errorMessage+="<b>"+ $(this).attr('error-message')+"</b><br/>"
                  
                 } else {
                    $(this).removeClass('error'); 
                    $(this).removeClass('form-control-danger');
                    $(this).parent('.element').removeClass('has-danger')
                 }
                });
                

            if(isValid) {
               $(".comment_save" ).attr('disabled',true);
                $("form#form_claimant_add").submit();
            } else {
              DIB.alert(errorMessage,'Error!!!!');    
            }

               

              }
            },
            "cancel": {
              class: "btn waves-effect waves-light btn-rounded btn-danger",
              text:'Cancel',
              click: function() {
                dialogElement.dialog('close');
                dialogElement.remove();
              }
            }
          },
          open: function() {

            
          }

        });



        DIB.centerDialog();
    
    });
    
   //UPLOAD QUOTE FUNCTIONALITY
   $(document).off('click','.dpib_crm_quote_add');
       $(document).on('click','.dpib_crm_quote_add',function(){
 $("#db_quote_add_popup").remove();



        var template = _.template($("#quote_upload_template").html());
        var result = template();



        $('body').append('<div id="db_quote_add_popup" title="Upload quote" style="display:none" >' + result + '</div>');
        var dialogElement = $("#db_quote_add_popup");
        dialogElement.dialog({
          width: 900,
          
          modal: true,
          buttons: {
            "Save": {
              class: "btn waves-effect waves-light btn-rounded btn-success",
               text:'Quote upload',
     
              click: function() {
                 DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                                var isValid = true;
         var errorMessage = "";
                var i=0;
                $(".required:visible").each(function(){                
                 if($(this).val()=='' || $(this).val() == null) {
                    isValid = false; 
                    $(this).addClass('form-control-danger');
                    $(this).parent('.element').addClass('has-danger')
                    if( i==0 ) {
                     errorMessage+="<b>The following errors occurred while validating data:"+"</b><br/>";
                     i++;
                    }
                    errorMessage+="<b>"+ $(this).attr('error-message')+"</b><br/>"
                  
                 } else {
                    $(this).removeClass('error'); 
                    $(this).removeClass('form-control-danger');
                    $(this).parent('.element').removeClass('has-danger')
                 }
                });
                

            if(isValid) {

                $("form#form_quote_generation").submit();
            } else {
              DIB.alert(errorMessage,'Error!!!!');    
            }

               

              }
            },
            "cancel": {
              class: "btn waves-effect waves-light btn-rounded btn-danger",
              text:'Cancel',
              click: function() {
                dialogElement.dialog('close');
                dialogElement.remove();
              }
            }
          },
          open: function() {

             $('#quote_amount').on('input', function () {
 
                $(this).val($(this).val().replace(/,/g, ''));
           
    
            });
        
            
          }

        });



        DIB.centerDialog();
    
    });
   
//ASSIGN TO OPERATION TEAM
    
    $(document).on('click','.dpib_sales_crm_assign',function() {
         
        var assignUrl = $(this).attr('assign_url');
        
        $("#db_sales_endorsement_request_assignpopup").remove();
        var template = _.template($("#sales_request_assign_template").html());
        var result = template();
                $('body').append('<div id="db_sales_endorsement_request_assignpopup" title="Assign request" style="display:none" >' + result + '</div>');
                var dialogElement = $("#db_sales_endorsement_request_assignpopup");
                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Delete": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:'Assign',
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                $("form#form_sales_request_assign").submit();
                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                             text:'Cancel',
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    },
                    open:function(){
                      $("form#form_endorsement_request_assign").attr('action',assignUrl);  
                    }
                }); 
                    DIB.centerDialog(); 
    });
    
    
     //DELETE REQUEST
      $(document).off('click','.dpib_crm_request_delete');
        $(document).on('click','.dpib_crm_request_delete',function() {
         
        var deleteUrl = $(this).attr('delete_url');
        var returnUrl = $(this).attr('return-url');
        
        $("#db_crm_endorsement_request_deletepopup").remove();
                $('body').append('<div id="db_crm_endorsement_request_deletepopup" title="Remove crm request" style="display:none" > Do you really want to remove CRM request ?</div>');
                var dialogElement = $("#db_crm_endorsement_request_deletepopup");
                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Delete": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:'Delete',
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                 $.ajax({
                                 url: deleteUrl,
                               type: "GET"

                               }).done(function (data) {
                                   if(data.status) {
                                     location.replace(returnUrl);
                                   }
                                       
                                  })
                               
                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                             text:'Cancel',
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    }
                }); 
                    DIB.centerDialog(); 
    });
    
    
        $(document).off('click','.dpib_crm_request_reciepient');
        $(document).on('click','.dpib_crm_request_reciepient',function() {
          $("#db_reciepient_add_popup").remove();



        var template = _.template($("#email_reciepient_selection").html());
        var result = template();



        $('body').append('<div id="db_reciepient_add_popup" title="Reciepients" style="display:none" >' + result + '</div>');
        var dialogElement = $("#db_reciepient_add_popup");
        dialogElement.dialog({
          width: 900,
          
          modal: true,
          buttons: {
            "Save": {
              class: "btn waves-effect waves-light btn-rounded btn-success",
               text:'Add',
     
              click: function() {
                 DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                                var isValid = true;
         var errorMessage = "";
                var i=0;
                $("select.required:visible").each(function(){                
                 if($(this).val()=='' || $(this).val() == null) {
                  
                    isValid = false; 
                    $(this).addClass('form-control-danger');
                    $(this).parent('.element').addClass('has-danger')
                    if( i==0 ) {
                     errorMessage+="<b>The following errors occurred while validating data:"+"</b><br/>";
                     i++;
                    }
                    
                    errorMessage+="<b>"+ $(this).attr('error-message')+"</b><br/>"
                  
                 } else {
                    $(this).removeClass('error'); 
                    $(this).removeClass('form-control-danger');
                    $(this).parent('.element').removeClass('has-danger')
                 }
                });
                

            if(isValid) {

                $("form#form_email_selection").submit();
            } else {
              DIB.alert(errorMessage,'Error!!!!');    
            }

               

              }
            },
            "cancel": {
              class: "btn waves-effect waves-light btn-rounded btn-danger",
              text:'Cancel',
              click: function() {
                dialogElement.dialog('close');
                dialogElement.remove();
              }
            }
          },
          open: function() {
           
             $('.selectpicker').selectpicker();
          }

        });



        DIB.centerDialog();  
        });
    
      //delete quotes  
        $(document).off('click','.dpib_crm_quote_delete');
        $(document).on('click','.dpib_crm_quote_delete',function() {
    
        var deleteUrl = $(this).attr('delete_url');
     

        $("#db_crm_quote_deletepopup").remove();
                $('body').append('<div id="db_crm_quote_deletepopup" title="Remove quote" style="display:none" > Do you really want to remove quote ?</div>');
                var dialogElement = $("#db_crm_quote_deletepopup");
                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Delete": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:'Delete',
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                $(".preloader").fadeIn();
                                 $.ajax({
                                 url: deleteUrl,
                               type: "GET"
    
                               }).done(function (data) {
                                   $(".preloader").fadeOut(); 
                                   if(data.success) {
                                     location.reload();
                                   }
    
                                  })

                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                             text:'Cancel',
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    }
                }); 
                    DIB.centerDialog(); 
    });
          
    
    
    //Insurer update form 

    $(document).off('click','.dpib_crm_insurer_add');
        $(document).on('click','.dpib_crm_insurer_add',function() {
    
    
        var template = _.template($("#insurer_update_template").html());
        var result = template();

          
        $("#db_crm_insurer_updatepopup").remove();
                $('body').append('<div id="db_crm_insurer_updatepopup" title="Prefered Insurer list update" style="display:none" >' + result + '</div>');
                var dialogElement = $("#db_crm_insurer_updatepopup");
                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Update": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:'Update',
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                
                                var isValid = true;
         var errorMessage = "";
                var i=0;
                $(".required:visible").each(function(){                
                 if($(this).val()=='' || $(this).val() == null) {
                    isValid = false; 
                    $(this).addClass('form-control-danger');
                    $(this).parent('.element').addClass('has-danger')
                    if( i==0 ) {
                     errorMessage+="<b>The following errors occurred while validating data:"+"</b><br/>";
                     i++;
                    }
                    errorMessage+="<b>"+ $(this).attr('error-message')+"</b><br/>"
                  
                 } else {
                    $(this).removeClass('error'); 
                    $(this).removeClass('form-control-danger');
                    $(this).parent('.element').removeClass('has-danger')
                 }
                });
                
                if(_.size($("#form_insurerlist_update input[name='prefered_insurance_company[]']:checked"))<=0) {
                  isValid = false; 
                  errorMessage+="<b>Please select any insurer"+"</b><br/>";
                   $("#form_insurerlist_update #field_insurance_company input[name='prefered_insurance_company[]']").addClass('form-control-danger');
                   $("#form_insurerlist_update #field_insurance_company").find('.element').addClass('has-danger')
                    
                }
                 
                

            if(isValid) {
                $("#form_insurerlist_update #field_insurance_company input[name='prefered_insurance_company[]']").removeClass('form-control-danger');
                $("#form_insurerlist_update #field_insurance_company").find('.element').removeClass('has-danger')
                $("form#form_insurerlist_update").submit();
            } else {
              DIB.alert(errorMessage,'Error!!!!');    
            }

                                
                                
                            
                               
                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                             text:'Cancel',
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    }
                }); 
                    DIB.centerDialog(); 
    });
    
    //Insurer delete
    
    
    
     $(document).off('click','.dpib_crm_insurer_delete');
        $(document).on('click','.dpib_crm_insurer_delete',function() {
         
        var deleteUrl = $(this).attr('insurer_delete_url');

        
        $("#db_crm_quote_deletepopup").remove();
                $('body').append('<div id="db_crm_quote_deletepopup" title="Remove insurer" style="display:none"> Do you really want to remove insurer?</div>');
                var dialogElement = $("#db_crm_quote_deletepopup");
                dialogElement.dialog({
                    width: 900,
                    resizable: false,
                    bgiframe: true,
                    modal: true,
                    buttons: {
                        "Delete": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:'Delete',
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                 $.ajax({
                                 url: deleteUrl,
                                 type: "GET"

                               }).done(function (data) {
                                   if(data.success) {
                                     location.reload();
                                   }
                                       
      })          

                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                             text:'Cancel',
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    }
                }); 
                    DIB.centerDialog(); 
    });
    
    
    // BROKING SLIP UPLOAD 
    
    $(document).off('click','#dpib_quote_brokingslip_upload');
    $(document).on('click','#dpib_quote_brokingslip_upload',function() {


        $("#db_comment_add_popup").remove();



        var template = _.template($("#quote_brokingslip_upload_template").html());
        var result = template();



        $('body').append('<div id="db_comment_add_popup" title="Upload broking slip" style="display:none" >' + result + '</div>');
        var dialogElement = $("#db_comment_add_popup");
        dialogElement.dialog({
          width: 900,
          
          modal: true,
          buttons: {
            "Save": {
              class: "btn waves-effect waves-light btn-rounded btn-success",
               text:'Save',
     
              click: function() {
                 DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                                var isValid = true;
         var errorMessage = "";
                var i=0;
                $(".required:visible").each(function(){                
                 if($(this).val()=='' || $(this).val() == null) {
                    
                        isValid = false; 
                    $(this).addClass('form-control-danger');
                    $(this).parent('.element').addClass('has-danger')
                    if( i==0 ) {
                     errorMessage+="<b>The following errors occurred while validating data:"+"</b><br/>";
                     i++;
                    }
                    errorMessage+="<b>"+ $(this).attr('error-message')+"</b><br/>"
                  
                 } else {
                    $(this).removeClass('error'); 
                    $(this).removeClass('form-control-danger');
                    $(this).parent('.element').removeClass('has-danger')
                 }
                });
                if(_.size($("#form_quote_brokingslip_generation input[name='insurance_company']:checked"))<=0) {
                  isValid = false; 
                   errorMessage+="<b>Please select any insurer"+"</b><br/>";
                   $("#form_quote_brokingslip_generation #field_insurance_company input[name='insurance_company']").addClass('form-control-danger');
                   $("#form_quote_brokingslip_generation #field_insurance_company").find('.element').addClass('has-danger')
                    
                }
                 
                
                

            if(isValid) {
                $("#form_quote_brokingslip_generation #field_insurance_company input[name='insurance_company']").removeClass('form-control-danger');
                $("#form_quote_brokingslip_generation #field_insurance_company").find('.element').removeClass('has-danger') 
                $("form#form_quote_brokingslip_generation").submit();
            } else {
               DIB.alert(errorMessage,'Error!!!!');
            }

               

              }
            },
            "cancel": {
              class: "btn waves-effect waves-light btn-rounded btn-danger",
              text:'Cancel',
              click: function() {
                dialogElement.dialog('close');
                dialogElement.remove();
              }
            }
          },
          open: function() {

            
          }

        });



        DIB.centerDialog();
    
    });
    
   // END BROKING SLIP UPLOAD

    
    

          
      })          

</script>
<script>
    var crmOverview ='';
      var allquotes = '';
      var minQuote ={{$crmDetails->expect_premium}}; 
   $(function() {
       
         @if(count($insquoteDetails) >0)
            allquotes =  {!! json_encode($insquoteDetails,true)!!};  
           var minQuote = _.min(_.map(allquotes,function(num){ return num.amount;})) ;
         @endif
         
        //$("#expectedpremiumValue").text(minQuote);
         
         
         
         
         
//     @if (Session::get('requestoverviewtabselected'))
//    
//         var tabValue = "{!! Session::get('requestoverviewtabselected') !!}";
//
//     @endif 
 
 
 
 if (localStorage.getItem('requestoverviewtabselected') !=null) { var tabValue =localStorage.getItem('requestoverviewtabselected') ;

       console.log('tabvalue',tabValue);         
          setTimeout(function() { 
          $('#tab_'+tabValue).find('a').trigger('click');
             console.log('settimeout');
          }, 500);
      
       }
  var disabledOptions = [] ;
     @if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles))
       //disabledOptions = [3,4,7,8,11,9] ;
    @elseif (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) 
        //disabledOptions = ['0','1','2','9','10'] ;
        //disabledOptions = [5,6] ;
    @endif   
     
     $(".dpib-status-change").each(function()
        {
       
            if( jQuery.inArray($(this).data('status') , disabledOptions )  > -1   ) {
                  //$(this).attr('disabled','disabled');
                  //$(this).removeClass('dpib-status-change');
                  $(this).remove();
                  
            }
        });
 
 
 
 
 

   }); 
   
</script>

@endsection
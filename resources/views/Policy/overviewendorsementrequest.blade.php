@extends((in_array('CUSTOMER_MANAGER', Auth::user()->roles) ||  in_array('CUSTOMER_OFFICER', Auth::user()->roles))? 'layouts.elite_client'  :'layouts.elite_fullwidth' )

@section('content')


<!--                  content here  -->
<!--TAB AREA-->
<div class="row">
 @section('headtitle')
         <a href='{{ route("policyoverview",$policyId)}}'>{{$overviewData->policy->policy_number }}</a> <i class="fas fa-angle-double-right"></i><span class='text-blue' style='font-size:25px'>{{$overviewData->request_id}} </span>

       @if( (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles)) )
         <span class='text-danger' style='font-size:20px;margin-left:10px'><i class="mdi mdi-av-timer"></i>Operation : {{ empty($operationsla->totaldays) ? '0':$operationsla->totaldays }} days </span><span class='text-success' style='font-size:20px;margin-left:10px'><i class="mdi mdi-av-timer"></i>Client/Insurer : {{ empty($clientsla->totaldays) ? '0' :$clientsla->totaldays }} days </span><span class='text-info' style='font-size:20px;margin-left:10px'><i class="mdi mdi-av-timer"></i>Total : {{$clientsla->totaldays+$operationsla->totaldays }} days </span>
       @endif       
  @endsection

    <div class="col-md-12 card">


        <ul class="nav nav-tabs" role="tablist">
            <li id="tab_overview" class="nav-item {{ !empty($overviewTab) && $overviewTab == 'overview' ? 'active' : '' }}" onclick="TAB.select('overview', null, 0,'endorsementrequestoverviewtabselected')"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'overview' ? 'active' : '' }}" data-toggle="tab" href="#content_overview" role="tab" aria-selected="true"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Overview</span></a> </li>

            <li id="tab_document" class="nav-item {{ !empty($overviewTab) && $overviewTab == 'document' ? 'active' : '' }}" onclick="TAB.select('document', null, 0,'endorsementrequestoverviewtabselected'); customerdocumentTable.columns.adjust().draw();"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'document' ? 'active' : '' }}" data-toggle="tab" href="#content_document" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Documents ({{ count($overviewData->documents)}})</span></a> </li>

            @if(in_array($overviewData->type, [1,3,4,9,20]))
                <li id="tab_endorsement" class="nav-item {{ !empty($overviewTab) && $overviewTab == 'endorsement' ? 'active' : '' }}" onclick="TAB.select('endorsement', null, 0,'endorsementrequestoverviewtabselected');"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'endorsement' ? 'active' : '' }}" data-toggle="tab" href="#content_endorsement" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Endorsement</span></a> </li>
            @endif
                <li id="tab_log" class="nav-item {{ !empty($overviewTab) && $overviewTab == 'log' ? 'active' : '' }}" onclick="TAB.select('log', null, 0,'endorsementrequestoverviewtabselected'); customerLogTable.columns.adjust().draw();"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'log' ? 'active' : '' }}" data-toggle="tab" href="#content_log" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Log</span></a> </li>

            @if( in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles)   )
                <li id="tab_sla" class="nav-item" onclick="TAB.select('sla', null, 1,'endorsementrequestoverviewtabselected')" > <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'sla' ? 'active' : '' }}" data-toggle="tab" href="#content_sla"  role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-timer"></i></span> <span class="hidden-xs-down">SLA</span></a> </li>

                @if(in_array($overviewData->policy->product_id,[11, 22]) && in_array($overviewData->type,[1, 2, 3, 4, 5, 9]) && count($checkedrequirements) >0) 
                        <li id="tab_checklist" class="nav-item" onclick="TAB.select('checklist', null, 1,'endorsementrequestoverviewtabselected')" > <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'checklist' ? 'active' : '' }}" data-toggle="tab" href="#content_checklist"  role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-check-box"></i></span> <span class="hidden-xs-down">Checked list</span></a> </li>
                @endif
            @endif
        </ul>


    </div>



</div>
<!--TAB CONTENT AREA-->
<div class="row card ribbon-wrapper-reverse">
<div class="ribbon ribbon-bookmark ribbon-right ribbon-info"><i class="ti-hand-point-right"></i>&nbsp;{{$overviewData->endorsementstatus->title}}</div>
    <div id="content_overview" class="tabcontent col-md-12 card-body">
        <div class="row">

            <div class="col-md-12 row button-group">
                <div class="col-lg-6 col-xlg-6 mb-4" >
                   @if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)  || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles)|| in_array('ROLE_ENDORSEMENT_OFFICERS', Auth::user()->roles))
                        
                            @if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) ||  Auth::user()->id == $overviewData->created_by || Auth::user()->id == $overviewData->assign_to || Auth::user()->id == $overviewData->processed_by)
                             <button type="button" class="btn btn-success btn-rounded dpib_endorsement_request_edit dib-cursor-style" editUrl='{!! route("editcrmrequestdata",[$policyId, $requestId]) !!}' data-toggle="tooltip" title="" data-original-title="Edit endorsement request"><i class="fas fa-edit"></i> Edit</button>                          
                            @endif 
                            
                            @if (  $overviewData->type !=17 && (  in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)  ||  in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) ||  in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles) || in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles) ))
                            
                                    <button type="button" class="btn btn-success btn-rounded dpib_endorsement_crm_delete dib-cursor-style" delete_url="{!! route('deleteendorsementcrmrequest',$requestId) !!}" return-url="{!! route('dashboardendorsementlist') !!}" data-toggle="tooltip" title="" data-original-title="Delete request"><i class="fas fa-archive"></i> Delete</button>                          
                              
                            @endif
            
                   @endif
                   
                   
                    @if( (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_ACCOUNT_HANDLER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) ||  in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) ) && $overviewData->processed_by == null)
                   
                                    <button type="button" class="btn btn-warning btn-rounded dpib_endorsement_assign_processor dib-cursor-style"    data-toggle="tooltip" title="" data-original-title="Send for processing" data-requestid="{{$requestId}}"     data-endorsement-type="{{$overviewData->type}}"  data-product-type="{{$overviewData->policy->product_id}}"    data-send-url="{{ route('assignendorsementsupervisor',$requestId) }}"  ><i class="fas fa-handshake"></i>&nbsp;&nbsp;Send for processing</button>
                    @elseif(in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_FINANCE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_FINANCE_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || Auth::user()->id == $overviewData->assign_to )
                                     <button type="button" class="btn btn-warning btn-rounded dpib_endorsement_crm_assign dib-cursor-style"  data-toggle="tooltip" title="" data-original-title="Assign request"><i class="fas fa-handshake"></i>&nbsp;&nbsp;Process by</button>
                    @else
                                 
                    @endif
                               
                                 
                         @if($overviewData->type !=17)
                            <button class="btn btn-success btn-rounded dpib_endorsement_crm_document_add dib-cursor-style" type="button" style='margin-right:20px;float:right'><i class="fas fa-plus"><div class="notify" > <span class="heartbit" style='top:-16px;'></span> <span class="point" style='top:-4px;'></span> </div></i>Add document</button>  
                       @endif
                </div>
    
                <div class="col-lg-6 col-xlg-6 mb-4" style='text-align:right;'>
                 @if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) ||  Auth::user()->id == $overviewData->created_by || Auth::user()->id == $overviewData->assign_to || Auth::user()->id == $overviewData->processed_by)
                    {{ Form::open(array('route' => array('updateendorsementrequeststatus', $policyId), 'name' => 'form_crm_status_edit','id'=>'form_crm_status_edit','files'=>'true' )) }}
                                                       
                                                        @php
                                                        $iCount =1;
                                                        $moremenu =false;
                                                        @endphp
                                                       @foreach($statusArray as $key=>$statusdetail)
                                                            @if($overviewData->status !=$key)
                                                             @if($iCount ==4)
                                                              <div class="btn-group">
                                                                  @php
                                                            $moremenu =true;
                                                        @endphp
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
                                                        
                                                      @endforeach
                                                      </div>
                                                        @if($moremenu ==true)
                                                              </div>
                                                        @endif
                                                       <input type='hidden' name='request_status' class="crm_status" value='{{$overviewData->status}}' />
                                                       <input type='hidden' name='crm_request_id' value='{{$overviewData->id}}'>
                                                       {{ Form::close() }}
                                                       
                                  @endif 
                                   
                                  


                </div>
    
            </div>  
            
            
            
            

            <div id="main-content" class="col-md-5">
                <div id="panel-customer_overview" class="panel panel-default open"><div class="panel-heading">
                        <h3 class="panel-title">Request info</h3></div>
                    <div id="customer_overview" class="panel-collapse panel-body ">
                        <table class="info-table" width='100%'>
                            <tbody>
                                <tr><td style='width:45%'>CRM No:</td><td><b>{{$overviewData->request_id}}</b></td></tr>
                                <tr><td>Type:</td><td>{{ $typeArray[$overviewData->type]  }} </td></tr>
                                <tr><td>Policy no:</td><td>
                                        @if(Auth::user()->user_type =='customer')
                                       <a href='{{ route("clientpolicyoverview",$policyId)}}'><b>{{$overviewData->policy->policy_number }}</b></a>
                                        @else
                                           <a href='{{ route("policyoverview",$policyId)}}'><b>{{$overviewData->policy->policy_number }}</b></a>
                                        @endif
                                    
                                    </td></tr>
                                 <tr><td>Insurer:</td><td><b>{{$overviewData->policy->insurer->insurer_name }}</b></td></tr>
                                
                                 @if ( in_array('CUSTOMER_MANAGER', Auth::user()->roles) ||  in_array('CUSTOMER_OFFICER', Auth::user()->roles) )
                                 
                                 @else
                                 <tr><td>Customer:</td><td><b>   <a href='{{ route('customeroverview',$overviewData->policy->customer_id)}}'>{{ucfirst(trans($overviewData->policy->customer->name)) }}</a> </b></td></tr>
                                 @endif
                                       @if($overviewData->endorsement_name !==null || $overviewData->endorsement_name !='')
                                <tr><td>Name:</td><td>{{$overviewData->endorsement_name}}</td></tr>
                                @endif
                                
                                @if(in_array($overviewData->type,[1,3,4,9]))
                                    <tr><td>Expected premium:</td><td>{{ number_format( $overviewData->expected_premium, 2, '.', ',') }}   </td></tr>
                                @endif
                                @if($overviewData->type ==12)
                           
                                <tr><td>Name of Service Provider:</td><td>{{$overviewData->service_provider_name}}</td></tr>
                                <tr><td>Service Provided:</td><td>{{$overviewData->provided_service}}</td></tr>
                                <tr><td>Id/Iqama number:</td><td>{{$overviewData->national_id}}</td></tr>
                                <tr><td>Contact number:</td><td>{{$overviewData->contact_number}}</td></tr>
                                @endif
                                
                                
                                @if($overviewData->type ==18)
                                <tr><td>National Id:</td><td>{{$overviewData->national_id}}</td></tr>
                                <tr><td>Loan amount:</td><td>{{ number_format($overviewData->loan_amount, 2, '.', ',')}}</td></tr>
                                <tr><td>Age:</td><td>{{$overviewData->age}}</td></tr>
                                <tr><td>Contact number:</td><td>{{$overviewData->contact_number}}</td></tr>
                                <tr><td>Loan tenure:</td><td>{{$overviewData->loan_tenure}}</td></tr>
                                @endif
                                
                                <tr><td>Created By:</td><td>{{$overviewData->creater->name}}</td></tr>
                                @if($overviewData->assign_to !=null)
                                <tr><td>Assign to :</td><td>{{$overviewData->assignee->name}}</td></tr>
                                @endif
                                
                                 @if($overviewData->processed_by !=null)
                                <tr><td>{{($overviewData->status == 10)? 'Processed By':'Processing By'}} :</td><td>{{$overviewData->processor->name}}</td></tr>
                                @endif
                                
                                <tr><td>Created date:</td><td>{{date("d.m.Y h:i",strtotime($overviewData->created_at))}} </td></tr>

                                <tr><td>Description:</td><td>{{$overviewData->description}}</td></tr> 
                                
                                 @if ( in_array('CUSTOMER_MANAGER', Auth::user()->roles) ||  in_array('CUSTOMER_OFFICER', Auth::user()->roles) )
                                 
                                 @else
                                 @if(in_array($overviewData->type, [1,3,4,9]))
                                <tr ><td>Is Invoice recieved ?</td><td><div class="custom-control custom-switch">
                                            <input type="checkbox" changeUrl='{!! route("updateinvoiceflag",[$policyId,$requestId]) !!}' class="custom-control-input" id="customSwitch1" @if($overviewData->inv_flag ==1)   checked @endif @if($overviewData->status ==3)   disabled @endif>
                                                   <label class="custom-control-label" for="customSwitch1"></label>
                                        </div></td>
                                </tr>
                                
                                @endif
                                @if(in_array($overviewData->type, [1,3,4,9]))
                                <tr ><td>Is the invoice related to multiple request?</td><td><div class="custom-control custom-switch">
                                            <input type="checkbox" changeUrl='{!! route("updateinvoiceflag",[$policyId,$requestId]) !!}' class="custom-control-input" id="customSwitch2" @if($overviewData->is_invoice_related ==1)   checked @endif  @if($overviewData->status ==3)   disabled @endif>
                                                   <label class="custom-control-label" for="customSwitch2"></label>
                                        </div></td>
                                </tr>
                                @endif
                                 @endif
                                
                                
                                
                                
                                
                                @if(!empty($overviewData->related_request))
                                @php
                                $requestdataArray = explode('###',$overviewData->related_request);  

                                @endphp
                                <tr><td>Related request:</td><td><a href='{!! route("overviewendorsementcrmrequest",[$policyId,$requestdataArray[0]]) !!}' target="_blank">{{$requestdataArray[1]}}</a></td></tr>


                                @endif

                                @if($overviewData->inv_flag ==1) 

                                <tr><td>Invoice recieved date:</td><td>{{date("d.m.Y",strtotime($overviewData->inv_recieved_date))}}</td></tr>  

                                @endif
                                
                                

                                <tr class="subtitle"><th colspan="2" style='padding-top:0;padding-bottom:0'>         <div class="panel-heading" style='padding-left:0;padding-bottom:0'>
        
                                            <h3 class="panel-title">Current info</h3>
                                        </div></th></tr>
                                <tr><td>Status:</td><td><a>{{$overviewData->endorsementstatus->title}}</a></td></tr>
                                @if($overviewData->status ==15) 
                                 <tr><td>Cancel reason:</td><td>{{$overviewData->cancel_reason}}</td></tr>
                                @endif
                                <tr><td>Last modified date:</td><td class="phoneNumber">{{date("d.m.Y H:i",strtotime($overviewData->updated_at))}}</td></tr>
                                @if($overviewData->type ==12 && !is_null($overviewData->approved_status)) 
                                <tr><td>Approved status:</td><td><b>{{$overviewData->approve_string}}</b></td></tr>
                                @endif
<!--                                 @if($overviewData->is_insly_entered ==1)
                                <tr><td>Insly entered date:</td><td>{{date("d.m.Y",strtotime($overviewData->insly_entered_date))}}</td></tr>
                                @endif-->
                                
                                
                                

                            </tbody>
                        </table>
                    </div>
                </div>


            </div>
            <div class="col-md-6">
              <div id="panel-customer_comments" class="panel panel-default open"><div class="panel-heading">
                        <ul class="panel-actions list-inline pull-right">

                            <li class="dpib_comment_add dib-cursor-style" ><span class="fas fa-plus text-blue" data-toggle="tooltip" title="" data-original-title="Add Comments"></span></li>


                        </ul><h3 class="panel-title">Comments</h3></div>
                    <div id="customer_overview" class="panel-collapse panel-body fixed-table-header">
                        <table class="info-table table-striped table table-hover" width='100%'>
                            <tbody>
                                
     @foreach ($commentDetails as $commentDetail)
<tr>
    <td style='width:25%'>
        <span class='text-warning'> 
            @if(!empty($commentDetail->created_user))
                {{$commentDetail->created_user}}
            @else
                {{$commentDetail->creater->name}}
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
    in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) &&
    optional($commentDetail->creater)->user_type == 'user' &&
    strtolower(optional($commentDetail->creater)->department ?? '') == 'operation' && !in_array($overviewData->status,[10,15] )
)
        <form method="POST" action="{{ route('comment.delete', $commentDetail->id) }}" 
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

           
        </div>



    </div>

    <div id="content_document" class="tabcontent col-12"  style="display:none"  >


        <div class="card open">
            <div class="card-body"> 
                <ul class="panel-actions list-inline pull-right">
                    <li class="dpib_endorsement_crm_document_add"><span class="panel-action-add"  data-toggle="tooltip" title="Add a document"><span class="fas fa-plus text-blue"></span></span></li>  
                </ul> 
                <h1 class="card-title col-3">Documents<small></small></h1> </div>
            <div class="table-responsive" style='width:100%;'>
                <table class="display nowrap table table-hover table-striped table-bordered dataTable dpib_request_doc" width='100%'>
                    <thead>
                        <tr>
                            <th style="width: 25%" class="nowrap">File</th>
                            <th style="width: 25%" class="nowrap">Comment</th>                           
                            <th  class="nowrap" style="width: 10%">Type</th>
                            <th  class="nowrap" style="width: 10%">Uploaded By</th>
                            <th  class="nowrap" style="width: 5%">Uploaded at</th>
                            <th  class="nowrap" style="width: 5%">Modified at</th>
                            <th  class="nowrap" >  </th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div> 

    </div>

<!--endorsementDetail-->

    <div id="content_endorsement" class="tabcontent col-12"  style="display:none;">
        <div class="card open">
            <div class="card-body"> 
                <div class="panel-heading">
                    <ul class="panel-actions list-inline pull-right"></ul> 
                    <h1 class="card-title">Endorsement<small></small></h1> </div>
        <div class="table-responsive">
                                    <table class="table color-table">
                                        <thead>
                                            <tr>
                                                <th>Endorsement number</th>
                                                <th style='width:10%'>Type</th>
                                                <th>Amount</th>
                                                <th>Issue date</th>
                                                <th>Due date</th>
                                                <th>Created date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                          @if(count($endorsementDetails) >0)                  
                              @foreach($endorsementDetails as $endorsementDetail) 
                    <tr>
                        
                        <td><a href="{{route('overviewendorsement',[$endorsementDetail->id])}}" target='_blank'>{{$endorsementDetail->endorsement_number}}</a></td>
                       
                        <td>{{$endorsementDetail->typeString}}</td>
                        <td>{{ floatval($endorsementDetail->amount)}}</td>
                         <td>{{date('d.m.Y',strtotime($endorsementDetail->issue_date))}}</td>
                        <td>{{date('d.m.Y',strtotime($endorsementDetail->due_date))}}</td>
                        <td>{{date('d.m.Y H:i',strtotime($endorsementDetail->created_at))}}</td>
                        <td>{{$endorsementDetail->statusString}}</td>                        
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
        </div>
    </div>


    <div id="content_log" class="tabcontent col-12"  style="display:none;" >
        <div class="card open">
            <div class="card-body"> 
                <div class="panel-heading">
                    <ul class="panel-actions list-inline pull-right"></ul> 
                    <h1 class="card-title">Log<small></small></h1> </div>
                <div class="table-responsive" style='width:100%;'>
                    <table class="display nowrap table table-hover table-striped table-bordered dataTable dpib_request_log color-table info-table" >
                        <thead>
                            <tr>
                                <th style="width: 10%" class="nowrap">Date/time</th>
                                <th style="width: 5%" class="nowrap">Edited by</th>                           
                                <th   class="nowrap">Title</th>
                                <th   class="nowrap">Old value</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div> 
        </div>
    </div>

  <div id="content_sla" class="tabcontent col-12"  style="display:none;" >
        <div class="card open">
            <div class="card-body"> 
                <div class="panel-heading">
                    <ul class="panel-actions list-inline pull-right"></ul> 
                    <h1 class="card-title">SLA<small></small></h1> </div>
                <div class="table-responsive" style='width:100%;'>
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
                                             
                                                <td style="width: 10%;">
                                                    {{ !empty($timedetails->exit_time) ? \Carbon\Carbon::parse($timedetails->exit_time)->format('d.m.Y H:i') : '-' }}
                                                 </td>
                                                <td style="width: 10%;">{{$timedetails->diff_business_days}}</td>
                                                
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
    </div>

 <div id="content_checklist" class="tabcontent col-12"  style="display:none;" >

             <div class="table-responsive" style='width:100%;'>
               

                 <div class="row">
                    @forelse ($checklistdetails as $groupKey => $items)
                                         @php

                                         $groupSlug = str_slug($groupKey);
                                         // Old input for this group (array of selected ids)
                                        
                                         @endphp
                                         <div class="col-4">
                                         <fieldset class="checklist-group" aria-describedby="desc-{{ $groupSlug }}">
                                             <legend class="group-title">{{ $groupKey }}</legend>
                                             <p id="desc-{{ $groupSlug }}" class="sr-only">Select one or more items for {{ $groupKey }}</p>

                                             <ul class="checklist-items form-check">
                                                 @foreach ($items as $item)
                                                 @php

                                                 $checkboxId = "chk-{$groupSlug}-{$loop->parent->index}-{$loop->index}";
                                                 $value = $item['id'];
                                                 $label = $item['title'];
                                                 $isChecked = in_array($value, $checkedrequirements);
                                                 @endphp

                                                 <li class="checklist-item">
                                                     <input
  type="checkbox"
  class="form-check-input {{ $isChecked ? 'is-checked' : '' }}"
  id="{{ $checkboxId }}"
  name="{{ $groupSlug }}[]"
  value="{{ $value }}"
  {{ $isChecked ? 'checked' : '' }}
  disabled="disabled">

                                                     <label class="form-check-label" for="{{ $checkboxId }}" style="background:none">{{ $label }}</label>
                                                 </li>
                                                 @endforeach
                                             </ul>
                                         </fieldset>
                                             </div>
                                         @empty
                                         <p class="text-muted">No checklist items available.</p>
                                         @endforelse 
                                         
                 </div>
                 
                 
                 
                 
          
                       
             </div>
         
 </div>
</div>      





<script id='request_status_template' type='text/template'>

    {{ Form::open(array('route' => array('updateendorsementrequeststatus',$policyId), 'name' => 'form_endorsement_request_status_edit','id'=>'form_endorsement_request_status_edit','files'=>'true' )) }}

    <div class="dialogform">
    <table class="insly_dialogform">
    <tbody>                    
    <tr id="field_request_type" class="field">
    <td class="">
    <div class="label ">
    <span class="text-danger "></span>
    <span class="title">Type</span>
    </div>
    </td>
    <td>

    <div class="element">
    <input type='hidden' name='crm_request_id' value='{{$overviewData->id}}'>
    {{ Form::select('request_status',  $statusArray, $overviewData->status,array('id' =>'request_status','required'=>'required','class'=>'required form-control','error-message' =>"Gender field is mandatory" ))}}  
    </div>
    </td>
    </tr>




    </tbody></table></div>
    {{ Form::close() }}
</script>
<script id='request_document_upload_template' type='text/template'>
    {{ Form::open(array('route' => array('endorsementcrmdocumentsave', $overviewData->id), 'name' => 'form_document_add','id'=>'form_document_add','files'=>'true' )) }}

    <div class="dialogform">
    <table class="insly_dialogform">
    <tbody><tr id="field_document_file" class="field"><td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">File</span></div></td><td><div class="element"><div><input type="file" id="document_file" name="document_file[]" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')"></div></div></td></tr>    <tr id="field_documenttype_oid" class="field ">
    <td class="">
    <div class="label ">
    <span class="text-danger "></span>
    <span class="title">Type</span>
    </div>
    </td>
    <td>
    <div class="element">
        <input type='hidden' name='customer_id' value='{!! $overviewData->policy->customer_id !!}'>
        <input type='hidden' name='policy_id' value='{{$policyId}}'>
    {{ Form::select('documenttype_oid',[''=>'--- other ---'] +  $documentType, null,array('id' =>'documenttype_oid','required'=>'required','class'=>'required form-control','error-message' =>"Gender field is mandatory" ))}}  
    </div>
    </td>
    </tr>
    <tr id="field_document_comment" class="field ">
    <td class="">
    <div class="label ">
    <span class="text-danger "></span>
    <span class="title">Comment</span>
    </div>
    </td>
    <td>
    <div class="element">
    <input type="text" id="document_comment" name="document_comment" value="" autocomplete="off" maxlength="255" class="form-control">
    </div>
    </td>
    </tr>


    </tbody></table></div>
    {{ Form::close() }}
</script>

<script id='announcement_document_upload_template' type='text/template'>
    {{ Form::open(array('route' => array('updateannouncementrequeststatus', $overviewData->id), 'name' => 'form_announcement_status','id'=>'form_announcement_status','files'=>'true' )) }}

    <div class="dialogform">
    <table class="insly_dialogform">
    <tbody><tr id="field_document_file" class="field"><td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">File</span></div></td><td><div class="element"><div><input type="file" id="document_file" name="document_file[]" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')"></div></div></td></tr>    <tr id="field_documenttype_oid" class="field ">
    <td class="">
    <div class="label ">
    <span class="text-danger "></span>
    <span class="title">Type</span>
    </div>
    </td>
    <td>
    <div class="element">
        <input type='hidden' name='customer_id' value='{!! $overviewData->policy->customer_id !!}'>
        <input type='hidden' name='policy_id' value='{{$policyId}}'>
    {{ Form::select('documenttype_oid',[''=>'--- other ---'] +  $documentType, null,array('id' =>'documenttype_oid','required'=>'required','class'=>'required form-control','error-message' =>"Gender field is mandatory" ))}}  
    </div>
    </td>
    </tr>
    <tr id="field_document_comment" class="field ">
    <td class="">
    <div class="label ">
    <span class="text-danger "></span>
    <span class="title">Comment</span>
    </div>
    </td>
    <td>
    <div class="element">
    <input type="text" id="document_comment" name="document_comment" value="" autocomplete="off" maxlength="255" class="form-control">
    </div>
    </td>
    </tr>


    </tbody></table></div>
    {{ Form::close() }}
</script>

<script id='monthly_invoice_update_template' type='text/template'>
    {{ Form::open(array('route' => array('updatemonthlyinvoicerequest', $overviewData->id), 'name' => 'form_monthlyinvoice_update','id'=>'form_monthlyinvoice_update' )) }}
        
    <div class="dialogform">
        <table class="insly_dialogform">
            <tbody>
             <tr id="field_documenttype_oid" class="field ">
               <td class="">
            <div class="label ">
            <span class="text-danger "></span>
            <span class="title">Type</span>
            </div>
            </td>
            <td>
            <div class="element">

            {{ Form::select('category_type',[''=>'--Select type --', '1'=>'Addition','2'=>'Deletion'] , null,array('id' =>'category_type','required'=>'required','class'=>'required form-control','error-message' =>"Category is mandatory" ))}}  
            </div>
            </td>
            <td>
            
            </td>
            </tr>
            <tr  class="field">
               <td colspan=3>
            <div class="element">
            <p style="color:red;font-size:14px"><i>NB: If the invoice amount is in negative format, select the category as 'Deletion'; otherwise, select 'Addition'</i></p>

            </div>
            </td>
           
            </tr>


            </tbody>
        </table>
    </div>
    {{ Form::close() }}
</script>



<script id='request_document_upload_edit_template' type='text/template'>
    {{ Form::open(array('route' => array('endorsementcrmdocumentedit', $overviewData->id), 'name' => 'form_document_add','id'=>'form_document_add','files'=>'true' )) }}



    <div class="dialogform">
    <table class="insly_dialogform">
    <tbody>

    <tr id="field_documenttype_oid" class="field">
    <td class="">
    <div class="label ">
    <span class="text-danger "></span>
    <span class="title">Type</span>
    </div>
    </td>
    <td>
    <div class="element">
    <input type='hidden' name='customer_id' value='{!! $overviewData->policy->customer_id !!}'>
    <input type='hidden' name='policy_id' value='{{$policyId}}'>
    <input type='hidden' name='doc_id' value='<%= docId %>'>
    <input type='hidden' name='crm_id' value='<%= crmId %>'>

    {{ Form::select('documenttype_oid',[''=>'--- other ---'] +  $documentType, '',array('id' =>'documenttype_oid','required'=>'required','class'=>'required form-control','error-message' =>"Gender field is mandatory" ))}}  
    </div>
    </td>
    </tr>
    <tr id="field_document_comment" class="field ">
    <td class="">
    <div class="label ">
    <span class="text-danger "></span>
    <span class="title">Comment</span>
    </div>
    </td>
    <td>
    <div class="element">
    <input type="text" id="document_comment" name="document_comment" value="<%= doccomment %>" autocomplete="off" maxlength="255" class="form-control">
    </div>
    </td>
    </tr>


    </tbody></table></div>
    {{ Form::close() }}
</script>

<script id='comment_add_template' type='text/template'>

    {{ Form::open(array('route' => array('saveendorsementcomments',$policyId,$overviewData->id), 'name' => 'form_claimant_add','id'=>'form_claimant_add','files'=>'true' )) }}
    @csrf   

    <div class="dialogform">
    <table class="insly_dialogform">
    <tbody>
            <tr style="display:none;">
                    <td></td>
                    <td></td>
            </tr>
            <tr style="display:none;">
                <td></td>
                <td><input type="hidden" id="crm_end_request_id" name="endorsement_request_id" value="{{$overviewData->id}}"></td>
            </tr>
            @if(Auth::user()->id == $overviewData->assign_to || in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles))
            <tr  class="field">
            <td class="">
                                <div class="label ">
                    <span class="text-danger "></span>
                                    <span class="title">To</span>
                                </div>
                        </td>
                                            <td>
                                <div class="element">
                                
                                @php
                                        $roles = Auth::user()->roles;

                                        $isOperation =
                                            in_array('ROLE_OPERATION_MANAGER', $roles) ||
                                            in_array('ROLE_OPERATION_LEAD', $roles) ||
                                            in_array('ROLE_OPERATION_HEAD', $roles);

                                        $options = [];

                                        if ($overviewData->creater->user_type == 'customer') {
                                            $options['customer'] = 'Customer';
                                        }

                                        $options['processor'] = 'Processor';

                                        if ($isOperation) {
                                            $options['assignee'] = 'Customer relation officer';
                                    }
                                @endphp

                            {{ Form::select(
                                'email_send_to',
                                $options,
                                '',
                                [
                                    'id' => 'email_send_to',
                                    'required' => 'required',
                                    'class' => 'required form-control',
                                    'error-message' => "Please select to type"
                                ]
                            )}}


                                   
                                 
                                
                    </div>
                    <input type="hidden"  name="send_by" value="customer">
                        </td>
    </tr>
           @elseif( in_array('ROLE_ENDORSEMENT_OFFICERS', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles))
                <tr  class="field">
            <td class="">
                                <div class="label ">
            <span class="text-danger "></span>
                            <span class="title">To</span>
                                </div>
                        </td>
                                    <td>
                                <div class="element">
                                
                               @php
                                    $roles = Auth::user()->roles;

                                    $isSupervisor = in_array('ROLE_ENDORSEMENT_SUPERVISOR', $roles);
                                    $isCustomerCreator = ($overviewData->creater->user_type == 'customer');

                                    $options = [];

                                    // CUSTOMER OPTION
                                    if ($isCustomerCreator) {
                                        $options['customer'] = 'Customer';
                                    }

                                    // ASSIGNEE always available
                                    $options['assignee'] = 'Customer relation officer';

                                    // SUPERVISOR gets 'processor'
                                    if ($isSupervisor) {
                                        $options['processor'] = 'Processor';
                                    }
                            @endphp

{{ Form::select(
    'email_send_to',
    $options,
    '',
    [
        'id' => 'email_send_to',
        'required' => 'required',
        'class' => 'required form-control',
        'error-message' => "Please select to type"
    ]
) }}

                        </div>
                        <input type="hidden"  name="send_by" value="processor">
                        </td>
    </tr>
            @elseif(in_array('ROLE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_FINANCE_ENDORSEMENT_SUPERVISOR', Auth::user()->roles) || in_array('ROLE_ENDORSEMENT_OFFICERS', Auth::user()->roles))   
                 <input type="hidden"  name="email_send_to" value="assignee">
                 <input type="hidden"  name="send_by" value="processor">
            @else
                <input type="hidden"  name="email_send_to" value="assignee">
                    <input type="hidden"  name="send_by" value="other">
            @endif
            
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

    </tbody>
    </table>
    </div>
    {{ Form::close() }}
</script>

<script id='request_connection_template' type='text/template'>
    {{ Form::open(array('route' => array('changeconnectionflag', $overviewData->id), 'name' => 'form_request_connection','id'=>'form_request_connection','files'=>'true' )) }}

    <div class="dialogform">
    <table class="insly_dialogform">
    <tbody>

    <tr id="field_documenttype_oid" class="field">
    <td class="">
    <div class="label ">
    <span class="text-danger "></span>
    <span class="title">Request</span>
    </div>
    </td>
    <td>
    <div class="element">

    {{ Form::select('connected_request[]',  $relatedrequests, '',array('id' =>'connected_request','required'=>'required','multiple'=>'multiple','class'=>'required form-control','error-message' =>"Request field is mandatory" ))}}  
    </div>
    <div class="help-block" id="connected_request_error" style="display:none"><ul role="alert"><li>Request field is mandatory</li></ul></div>
    </td>
    </tr>



    </tbody></table></div>
    {{ Form::close() }}
</script>
<script id='endorsement_request_assign_template' type='text/template'>

    {{ Form::open(array('route' => array('assignndorsementcrmrequest',$overviewData->id), 'name' => 'form_endorsement_request_assign','id'=>'form_endorsement_request_assign','files'=>'true' )) }}
    <div class="col-lg-12">
    <div class="card">

    <div class="card-body card-block">

           <div class="form-group">
            <label for="vat" class=" form-control-label">Team members</label>

            {{ Form::select('operation_team',  $assignUsers, $groupedEmployee,array('id' =>'operation_team','required'=>'required','class'=>'form-control-lg form-control','error-message' =>"Gender field is mandatory" ))}}  
           </div>


    </div>
    </div>
    </div>
    {{Form::close()}}

</script>

<script id='cancel_comment_add_template' type='text/template'>
        
        {{ Form::open(array('route' => array('updateendorsementrequeststatus', $policyId), 'name' => 'form_close_comment_add','id'=>'form_close_comment_add','files'=>'true' )) }}
    @csrf   
   
<div class="dialogform">
    <table class="insly_dialogform">
    <tbody>
            <tr style="display:none;">
                    <td></td>
                <td>
                                            
                                    </td>
    </tr>
    <tr style="display:none;">
                    <td></td>
                <td>
                                                <input type='hidden' name='request_status' class="crm_status" value='<%- selectedstatus %>' />
                                                <input type='hidden' name='crm_request_id' value='{{$overviewData->id}}'>
                                    </td>
    </tr>
    <tr id="field_claim_claimant_name" class="field ">
                    <td class="">
    <div class="label ">
                <span class="text-danger icon-asterix"></span>
        <span class="title"><%- selectedtext %></span>
    </div>
</td>
                <td>
            <div class="element">
              <textarea name="close_crm_comment" value="" autocomplete="off" wrap="soft" rows="4" class="form-control editor required"  required='required' error-message="<%- selectedtext %> field is mandatory"></textarea>
                                                                
                                                                                                                            </div>
        </td>
    </tr>

</tbody></table></div>
  {{ Form::close() }}
</script>

    <script id='group_employee_list' type='text/template'>
       <option value=''>--Select--</option>
    <% _.each( employeedata, function( details,key ){ %>
        <option value=<%- key %>><%- details %></option>
    <% }); %> 
        
    </script>

<script id='endorsement_request_delete_template' type='text/template'>
        
        {{ Form::open(array('route' => array('addtaskreminder'), 'name' => 'form_endorsement_request_delete','id'=>'form_endorsement_request_delete','files'=>'true' )) }}
        <div class="col-lg-12" >
           
            <div class="card">
                    <div  title="Remove endorsement request" > Are you sure you want to remove this endorsement request ?</div>
                <div class="card-body card-block">
                    <div class="form-group">
                        <label for="vat" class="form-control-label">If yes, please specify the reason.</label>

                        
                        <div class="element">
                         <textarea name="delete_crm_comment" id="delete_crm_comment" value="" autocomplete="off" wrap="soft" rows="4" class="form-control editor required"  required='required' error-message="Reason field is mandatory"></textarea>
                          
                          <span class="invalid-feedback" role="alert">
                                        <strong>Reason field is mandatory</strong>
                                    </span>
                        </div>                        
                                                
                    </div>


                 </div>
            </div>
        </div>
                            {{Form::close()}}
			
</script>

<script id='checklist_template' type='text/template'>
         <div class="dialogform"> 
        {{ Form::open(array('route' => array('addtaskreminder'), 'name' => 'form_endorsement_checklist','id'=>'form_endorsement_checklist','files'=>'true' )) }}
         @csrf   

            <div class="row">
            <input type="hidden" id="crm_end_request_id" name="endorsement_request_id" value="{{ $overviewData->id }}">
                    @forelse ($checklistdetails as $groupKey => $items)
                                         @php

                                         $groupSlug = str_slug($groupKey);
                                         // Old input for this group (array of selected ids)
                                         $oldSelected = (array) old($groupSlug, []);
                                         @endphp
                                         <div class="col-4 col-lg-4">
                                         <fieldset class="checklist-group" aria-describedby="desc-{{ $groupSlug }}">
                                             <legend class="group-title">{{ $groupKey }}</legend>
                                             <p id="desc-{{ $groupSlug }}" class="sr-only">Select one or more items for {{ $groupKey }}</p>

                                             <ul class="checklist-items form-check">
                                                 @foreach ($items as $item)
                                                 @php

                                                 $checkboxId = "chk-{$groupSlug}-{$loop->parent->index}-{$loop->index}";
                                                 $value = $item['id'];
                                                 $label = $item['title'];
                                                 $isChecked = in_array($value, $oldSelected);
                                                 @endphp

                                                 <li class="checklist-item">
                                                     <input
                                                         type="checkbox"
                                                         class="form-check-input"
                                                         id="{{ $checkboxId }}"
                                                         name="{{ $groupSlug }}[]"
                                                         value="{{ $value }}"
                                                         {{ $isChecked ? 'checked' : '' }}
                                                         >
                                                     <label class="form-check-label" for="{{ $checkboxId }}" style="background:none">{{ $label }}</label>
                                                 </li>
                                                 @endforeach
                                             </ul>
                                         </fieldset>
                                             </div>
                                         @empty
                                         <p class="text-muted">No checklist items available.</p>
                                         @endforelse 
                                         
                 </div>
    
    
    {{Form::close()}}
   
    </div>
                            
			
</script>


@endsection
@section('customcss')
<link rel="stylesheet" type="text/css" href=" {{ asset('elitedesign/dist/css/pages/ribbon-page.css') }} ">
<link rel="stylesheet" type="text/css" href=" {{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }} ">
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}"> 
    <style>
        .checklist-items {
                    list-style: none;      /* hide bullets */
                    padding-left: 25px;       /* remove left indent */
                    margin: 0;
         }

        .checklist-item {
          display: flex;         /* checkbox + label on one line, wraps nicely */
          align-items: flex-start;
          gap: 8px;
        }

        

        .checklist-item:has(.form-check-input:checked) {
                   background: lightcyan;
        }
        
            
        </style>

@endsection




@section('pagescript')

<script src="{{ asset('elitedesign/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('js/global/datatable/moment.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/global/datatable/datetime.js') }}" type="text/javascript"></script>

<script>
                                    var columnDefs = [];
                                    var columnDefs1 = [];
                                    var customerLogTable = '';
                                    var customerdocumentTable = '';
                                    var policyId = {!! $policyId  !!};
                                    var customerId = {!! $overviewData ->policy->customer_id !!};
                                    var erType = {!! $overviewData->type !!};
                                    var groupEmployee = @json($groupedEmployee);
                                    var roleArray = @json(Auth::user()->roles);  
                                     
                                    
                                    $(function(){


                                    $(document).on('change', '#customSwitch1', function() {
                                    var flag = 0;
                                    if ($(this).prop('checked')) {
                                    flag = 1;
                                    }
                                    $.ajax({
                                    url: $(this).attr('changeUrl'),
                                            headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                            },
                                            type: "post",
                                            data:{'recievedFlag':flag}

                                    }).done(function (data) {

                                    location.reload();
                                    });
                                    });
                                    
                                    $(document).on('change', '#customSwitch3', function() {
                                    var flag = 0;
                                    if ($(this).prop('checked')) {
                                    flag = 1;
                                    }
                                    
                                    $.ajax({
                                    url: $(this).attr('changeUrl'),
                                            headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                            },
                                            type: "post",
                                            data:{'recievedFlag':flag}

                                    }).done(function (data) {

                                    location.reload();
                                    });
                                    });
                                    
                                    
                                    
                                    
                                    $(document).on('change', '#customSwitch2', function() {

                                    if ($(this).prop('checked')) {
                                    var template = _.template($("#request_connection_template").html());
                                    var data = {};
                                    var result = template(data);
                                    $("#db_quote_request_editpopup").remove();
                                    $('body').append('<div id="db_request_connect_popup" title="Connected request" style="display:none" >' + result + '</div>');
                                    var dialogElement = $("#db_request_connect_popup");
                                    dialogElement.dialog({
                                    width: 900,
                                            modal: true,
                                            buttons: {
                                            "Update": {
                                            class: "btn waves-effect waves-light btn-rounded btn-success",
                                                    text:'Save',
                                                    click: function () {
                                                    DIB.progressDialog(LOCALE.get('DIB.COMMON.Progress.Loading'));
                                                    if ($.trim($("#connected_request").val()) == '') {
                                                    $("form#form_request_connection").addClass('error');
                                                    $("#connected_request_error").show();
                                                    return false;
                                                    }

                                                    $("form#form_request_connection").submit();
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
                                    }


                                    });
                                    //Edit document

                                    $(document).on('click', '.dpib_endorsement_request_edit', function(){
                                    $.ajax({
                                    url: $(this).attr('editUrl'),
                                            type: "GET"

                                    }).done(function (data) {
                                    $("#db_quote_request_editpopup").remove();
                                    $('body').append('<div id="db_quote_request_editpopup" title="Edit crm request" style="display:none" >' + data.content + '</div>');
                                    var dialogElement = $("#db_quote_request_editpopup");
                                    dialogElement.dialog({
                                    width: 900,
                                            modal: true,
                                            buttons: {
                                            "Update": {
                                            class: "btn waves-effect waves-light btn-rounded btn-success",
                                                    text:'Update',
                                                    click: function () {
                                                    DIB.progressDialog(LOCALE.get('DIB.COMMON.Progress.Loading'));
                                                    $("form#form_endorsement_request_create").submit();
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
                                    })



                                            $(document).off('click', '.dpib_request_status_edit');
                                    $(document).on('click', '.dpib_request_status_edit', function(){
                                            var template = _.template($("#request_status_template").html());
                                            var data = {};
                                            var result = template(data);
                                            $("#db_quote_request_editpopup").remove();
                                            $('body').append('<div id="db_quote_request_editpopup" title="Update request status" style="display:none" >' + result + '</div>');
                                            var dialogElement = $("#db_quote_request_editpopup");
                                            dialogElement.dialog({
                                            width: 900,
                                                    modal: true,
                                                    buttons: {
                                                    "Update": {
                                                    class: "btn waves-effect waves-light btn-rounded btn-success",
                                                            text:'Update',
                                                            click: function () {
                                                            DIB.progressDialog(LOCALE.get('DIB.COMMON.Progress.Loading'));
                                                            $("form#form_endorsement_request_status_edit").submit();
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
                                                    $('#request_status option[value="10"]').attr("disabled", true);
                                                    @if (in_array($overviewData -> type, [1, 3, 4, 9]) && $overviewData -> inv_flag == 0 )

                                                            $('#request_status option[value="3"]').attr("disabled", true);
                                                            $('#request_status option[value="10"]').attr("disabled", true);                                             


                                                    @endif
                                                    @if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) )
                                                    $('#request_status option[value="10"]').attr("disabled", false);
                                                    @endif
                                                    }
                                            });
                                    });
                                   
    
    
                                
                                columnDefs.push({
                                            name: 'createdby',
                                            targets: 0,
                                            orderable: true,
                                            data: function (row, type, val, meta) {
                                              const rawDate = row['updated_at'];
                                              row.sortData = rawDate || '';
                                              row.displayData = rawDate ? $.format.date(rawDate, "dd.MM.yyyy HH:mm") : '';
                                              return row;
                                            },
                                            render: {
                                              "_": 'sortData',
                                              "display": 'displayData',
                                              "filter": 'sortData'
                                            }
                                });
                                
                                
                                
                                    columnDefs.push({"name": "editedBy",'width':'5%', "targets": 1, "orderable": false, data: function (row, type, val, meta) {
                                        var subject = row['userName'];
                                        row.sortData = row['userName'];
                                        row.displayData = subject;
                                        return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                    columnDefs.push({"name": 'title', 'width':'30%', "targets": 2, "orderable": false, data: function (row, type, val, meta) {
                                        var subject = row['kind'];
                                        row.sortData = row['kind'];
                                        row.displayData = subject;
                                        return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                        columnDefs.push({"name": 'oldValue', 'width':'5%', "targets": 3, "orderable": false, data: function (row, type, val, meta) {
                                        var subject = row['old_value'];
                                        row.sortData = row['old_value'];
                                        row.displayData = subject;
                                        return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                
                                    customerLogTable = $('.dpib_request_log').DataTable({
                                    data: {!! $logData !!},
                                            autoWidth: false,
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
                                            order: [[0, "desc"]],
                                            pageLength: 25,
                                            displayLength: 25,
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
                                            dom: "Bfrtip"

                                    });
                                    
                                    
                                    columnDefs1.push({"name": 'filename', "targets": 0, data: function (row, type, val, meta) {
                                            var subject = row['file_name'];
                                            row.sortData = row['file_name'];
                                            if(row['endorsement_id'] ==null ) { 
                                                 linkString = "<a href='{!! route('getCustomerDownload',['##CID','0','##FILE']) !!}'>" + subject + "</a>";
                                            } else {
                                                 linkString = "<a href='{!! route('getCustomerDownload',['##CID','##POLID','##FILE']) !!}'>" + subject + "</a>";
                                            }


                                            var link = linkString.replace("##CID", customerId).replace("##FILE", subject).replace("##POLID", policyId);
                                            row.displayData = link;
                                            return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                            columnDefs1.push({"name": "comment", "targets": 1, "orderable": false, data: function (row, type, val, meta) {
                                            var subject = row['comment'];
                                            row.sortData = row['comment'];
                                            row.displayData = subject;
                                            return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                    columnDefs1.push({"name": 'filetype', "targets": 2, data: function (row, type, val, meta) {
                                            var subject = row['docType'];
                                            row.sortData = row['docType'];
                                            row.displayData = subject;
                                            return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                    columnDefs1.push({"name": 'Uploaded by', "targets": 3, "orderable": false, data: function (row, type, val, meta) {
                                            var subject = (row['dbroker_user']) ? row['dbroker_user']:row['uploadedBy'];
                                            row.sortData = subject;
                                            row.displayData = subject;
                                            return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                    
                                    columnDefs1.push({
                                                        name: 'Uploaded at',
                                                        targets: 4,
                                                        orderable: true,
                                                        data: function (row, type, val, meta) {
                                                          const rawDate = row['upload_at'];
                                                          row.sortData = rawDate || '';
                                                          row.displayData = rawDate ? $.format.date(rawDate, "dd.MM.yyyy HH:mm") : '';
                                                          return row;
                                                        },
                                                        render: {
                                                          "_": 'sortData',
                                                          "display": 'displayData',
                                                          "filter": 'sortData'
                                                        }
                                    });
                                    
                                    
                               
                                    
                                    
                                    columnDefs1.push({"name": 'Edited at', "targets": 5, data: function (row, type, val, meta) {
                                            var subject = row['edited_at'];
                                            row.sortData = row['edited_at'];
                                            row.displayData = subject;
                                            return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                    columnDefs1.push({"name": 'actions', "targets": 6, "orderable": false, data: function (row, type, val, meta) {
                                            var subject = '-';
                                            fileName = row['file_name'];
                                            fileExtension = fileName.substr((fileName.lastIndexOf('.') + 1));
                                            var extensionArray = ['jpeg','pdf','jpg','png'];
                                            var displayAction = '<a class="dpib_crm_document_edit" docType=' + row['type'] + '   docId=' + row['docId'] + ' customerId =' + customerId + ' crmId=' + row['endorsement_crm_id'] + ' policyId=' + policyId + ' docData="' + row['comment'] + '"><span class="fas fa-edit text-blue mr-right" data-toggle="tooltip" data-placement="left" title="" data-original-title="Edit document info"></span></a>';
                                            if(row['endorsement_id'] ==null && roleArray.includes('ROLE_OPERATION_MANAGER')) {
                                                displayAction += '<a class="dpib_document_delete" docId=' + row['docId'] + ' customerId =' + customerId + ' crmId=' + row['endorsement_crm_id'] + ' policyId=' + policyId + '><span class="fas fa-archive dib-delete-icon text-blue mr-right" data-toggle="tooltip" data-placement="left" title="" data-original-title="Delete document"></span></a>';
                                            }    


                                            if(jQuery.inArray(fileExtension.toLowerCase(), extensionArray) !== -1){

                                              var link =''; 
                                             if(row['endorsement_id'] ==null ) { 
                                                 link ='<a href="{!!  url("/")  !!}/uploads/'+customerId+'/document/'+ fileName +'" class="dib-cursor-style"  target="_blank" style="margin-left:3px"><span class="fas fa-eye text-blue mr-right" data-toggle="tooltip" title="" data-placement="left" data-original-title="Preview file"></span></a>'; 
                                             } else {
                                               link ='<a href="{!!  url("/")  !!}/uploads/'+customerId+'/document/'+policyId+'/'+ fileName +'" class="dib-cursor-style"  target="_blank" style="margin-left:3px"><span class="fas fa-eye text-blue mr-right" data-toggle="tooltip" title="" data-placement="left" data-original-title="Preview file" data-placement="left"></span></a>';  
                                             }

                                            displayAction += link;



                                            }
                                              row.displayData =displayAction; 



                                            return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                    
                                    
                                    customerdocumentTable = $('.dpib_request_doc').DataTable({
                                    data: {!! $documentDetails !!},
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
                                            order: [[5, "desc"]],
                                            pageLength: 10,
                                            displayLength: 10,
                                            autoFill: false,
                                            search: false,
                                            columnDefs:columnDefs1,
                                            language: {

                                            paginate: {
                                            "first": '<i class="fa fa-angle-double-left"></i>',
                                                    "last": '<i class="fa fa-angle-double-right"></i>',
                                                    "next": '<i class="fa fa-angle-right"></i>',
                                                    "previous": '<i class="fa fa-angle-left"></i>'
                                            }
                                            },
                                            dom: "Bfrtip",
                                            drawCallback: function () {
        $('[data-toggle="tooltip"]').tooltip('dispose');
        $('[data-toggle="tooltip"]').tooltip({
            container: 'body',
            trigger: 'hover'
        });
    }

                                    });
                                    
                                    $(document).off('click', '.dpib_endorsement_crm_document_add');
                                    $(document).on('click', '.dpib_endorsement_crm_document_add', function(){
                                            var template = _.template($("#request_document_upload_template").html());
                                            var data = {};
                                            var result = template(data);
                                            $("#db_endorsement_request_docpopup").remove();
                                            $('body').append('<div id="db_endorsement_request_docpopup" title="Add document" style="display:none" >' + result + '</div>');
                                            var dialogElement = $("#db_endorsement_request_docpopup");
                                            dialogElement.dialog({
                                            width: 900,
                                                    modal: true,
                                                    buttons: {
                                                    "Add": {
                                                    class: "btn waves-effect waves-light btn-rounded btn-success",
                                                            text:'Add',
                                                            click: function () {
                                                            DIB.progressDialog(LOCALE.get('DIB.COMMON.Progress.Loading'));
                                                                   if($('#document_file')[0].files.length <=0) {
                                                                         DIB.displayErrors("File is mandatory", LOCALE.get('insly.common.whoops'));  
                                                                     } else if($('#document_file')[0].files.length >0) {
                                                                        var checkFlag = FORM.validateFile($('#document_file'), 128, 'Maximum file upload size 128 MB exceeded!');
                                                                            if($("#documenttype_oid").val()=='') {
                                                                                DIB.displayErrors("Document type is mandatory", LOCALE.get('insly.common.whoops'));   

                                                                            } else if(checkFlag) {
                                                                                $("form#form_document_add").submit();  
                                                                            }


                                                                    } else {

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
                                    });
                                    
                                    
                                    $(document).off('click', '.dpib_crm_document_edit');
                                    $(document).on('click', '.dpib_crm_document_edit', function(){
                                            var template = _.template($("#request_document_upload_edit_template").html());
                                            var data = {'docType':$(this).attr('doctype'), 'docId':$(this).attr('docid'), 'crmId':$(this).attr('crmid'), 'doccomment':$(this).attr('docdata')};
                                            var docType = $(this).attr('doctype');
                                            var result = template(data);
                                            $("#db_endorsement_request_docpopup").remove();
                                            $('body').append('<div id="db_endorsement_request_docpopup" title="Edit document details" style="display:none" >' + result + '</div>');
                                            var dialogElement = $("#db_endorsement_request_docpopup");
                                            dialogElement.dialog({
                                            width: 900,
                                                    modal: true,
                                                    buttons: {
                                                    "Update": {
                                                    class: "btn waves-effect waves-light btn-rounded btn-success",
                                                            text:'Update',
                                                            click: function () {
                                                            DIB.progressDialog(LOCALE.get('DIB.COMMON.Progress.Loading'));
                                                            $("form#form_document_add").submit();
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
                                                    open: function (event, ui) {
                                                    $("#documenttype_oid").val(docType)
                                                    }
                                            });
                                    });
                                    
                                    
                                    $(document).off('click', '.dpib_document_delete');
                                    $(document).on('click', '.dpib_document_delete', function() {
                                            var formdata = {'docId':$(this).attr('docid'), 'crmId':$(this).attr('crmid'), 'customerId':$(this).attr('customerid'), 'policyId':$(this).attr('policyid')};
                                            $("#db_quote_request_editpopup").remove();
                                            $('body').append('<div id="db_quote_request_editpopup" title="Delete document" style="display:none" > Do you want to remove document?</div>');
                                            var dialogElement = $("#db_quote_request_editpopup");
                                            dialogElement.dialog({
                                            width: 900,
                                                    modal: true,
                                                    buttons: {
                                                    "Delete": {
                                                    class: "btn waves-effect waves-light btn-rounded btn-success",
                                                            text:'Delete',
                                                            click: function () {
                                                            $(".preloader").show();
                                                            $.ajax({
                                                            url: "{!! route('endorsementcrmdocumentremove',$overviewData->id) !!}",
                                                                    type: "GET",
                                                                    data:formdata

                                                            }).done(function (data) {
                                                               dialogElement.dialog('close');
                                                                $(".preloader").hide();
                                                            if (data.status) {
                                                              location.reload(true);
                                                             
                                                            }
                                                            });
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
                                    $(document).off('click', '.dpib_comment_add');
                                    $(document).on('click', '.dpib_comment_add', function(){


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
                                                    class: "btn waves-effect waves-light btn-rounded btn-success",
                                                            text:'Save',
                                                            click: function() {
                                                            DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                                            var isValid = true;
                                                            var errorMessage = "";
                                                            var i = 0;
                                                            $(".required:visible").each(function(){
                                                            if ($(this).val() == '' || $(this).val() == null) {
                                                            isValid = false;
                                                            $(this).addClass('form-control-danger');
                                                            $(this).parent('.element').addClass('has-danger')
                                                                    if (i == 0) {
                                                            errorMessage += "<b>The following errors occurred while validating data:" + "</b><br/>";
                                                            i++;
                                                            }
                                                            errorMessage += "<b>" + $(this).attr('error-message') + "</b><br/>"

                                                            } else {
                                                            $(this).removeClass('error');
                                                            $(this).removeClass('form-control-danger');
                                                            $(this).parent('.element').removeClass('has-danger')
                                                            }
                                                            });
                                                            if (isValid) {

                                                            $("form#form_claimant_add").submit();
                                                            } else {
                                                            DIB.alert(errorMessage, 'Error!!!!');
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
                                    //ASSIGN TO OPERATION TEAM

                                    $(document).on('click', '.dpib_endorsement_crm_assign', function() {

                                        var assignUrl = $(this).attr('assign_url');
                                        $("#db_crm_endorsement_request_assignpopup").remove();
                                        var template = _.template($("#endorsement_request_assign_template").html());
                                        var result = template();
                                        $('body').append('<div id="db_crm_endorsement_request_assignpopup" title="Endorsement Request – Processor" style="display:none" >' + result + '</div>');
                                        var dialogElement = $("#db_crm_endorsement_request_assignpopup");
                                        dialogElement.dialog({
                                        width: 900,
                                                resizable: false,
                                                bgiframe: true,
                                                modal: true,
                                                buttons: {
                                                "Delete": {
                                                class: "btn waves-effect waves-light btn-rounded btn-success",
                                                        text:'Save',
                                                        click: function () {
                                                        DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                                        $("form#form_endorsement_request_assign").submit();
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
                                                    $("form#form_endorsement_request_assign").attr('action', assignUrl);


                                                    //$(document).off('change', '#employee_group');

                                                    /************************************ Manage the department wise employee selection *********************************************************/
    //                                                    $(document).on('change', '#employee_group', function() {
    //                                                            let departmentname = $(this).val();
    //                                                            let departmentEmployee = groupEmployee[departmentname];
    //                                                            var template = _.template($("#group_employee_list").html());
    //                                                            let data = {'employeedata':departmentEmployee}
    //
    //                                                            var result = template(data);
    //                                                            $("#operation_team").html('');
    //                                                            $("#operation_team").html(result);
    //
    //                                                    });

    //                                                $("#employee_group").trigger('change');
                                                }
                                        });
                                    DIB.centerDialog();
                                    });
                                    
                                    //DELETE REQUEST
                                    $(document).on('click','.dpib_endorsement_crm_delete',function() {
         
        var deleteUrl = $(this).attr('delete_url');
        var returnUrl = $(this).attr('return-url');
                
        $("#db_crm_endorsement_request_deletepopup").remove();
        
        var template = _.template($("#endorsement_request_delete_template").html()); 
        var result = template();
        $('body').append('<div id="db_crm_endorsement_request_deletepopup" title="Delete endorsement request" style="display:none" >' + result + '</div>');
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
                                
                                   if($.trim($("#delete_crm_comment").val()) ==''){
                               
                                    $("#delete_crm_comment").closest(".form-group").addClass("has-danger");
                                    $(".invalid-feedback").show();
                                } else {
                                    DIB.progressDialog(LOCALE.get('dib.common.progress.loading')); 
                                    $("#delete_crm_comment").closest(".form-group").removeClass("has-danger");
                                    $(".invalid-feedback").show();
  
                                        $.ajax({
                                            url: deleteUrl,
                                            data:{'reason':$("#delete_crm_comment").val()},
                                            type: "GET"

                                        }).done(function (data) {
                                            if(data.status) {
                                               location.replace(returnUrl);
                                            }
                                       
                                        }); 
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
                                    
                                    
                                    });
                                    
                                    
                                    
    $(document).off('click','.dpib-status-change');
    $(document).on('click','.dpib-status-change',function(){
    
            $('.crm_status').val($(this).data('status'));
            var selectedStatus = $(this).data('status');   
            $(".preloader").show();
            // If the endorsement request status is 'Cancel'
            if(selectedStatus==15) {
               var template = _.template($("#cancel_comment_add_template").html());
                                    $(".preloader").hide();
                                    var data = {selectedstatus:15,selectedtext:'Reason'};
                                    var result = template(data);
                                    $("#db_cancel_comment_add_template").remove();
                                    $('body').append('<div id="db_cancel_comment_add_template" title="Reason" style="display:none" >' + result + '</div>');
                                    var dialogElement = $("#db_cancel_comment_add_template");
                                    dialogElement.dialog({
                                    width: 450,
                                            modal: true,
                                            buttons: {
                                            "Add": {
                                            class: "btn waves-effect waves-light btn-rounded btn-success",
                                                    text:'Submit',
                                                       click: function() {
                                                    
                                                    var isValid = true;
                                                    var errorMessage = "";
                                                    var i = 0;
                                                    $(".required:visible").each(function(){
                                                    if ($(this).val() == '' || $(this).val() == null) {
                                                    isValid = false;
                                                    $(this).addClass('form-control-danger');
                                                    $(this).parent('.element').addClass('has-danger')
                                                            if (i == 0) {
                                                    errorMessage += "<b>The following errors occurred while validating data:" + "</b><br/>";
                                                    i++;
                                                    }
                                                    errorMessage += "<b>" + $(this).attr('error-message') + "</b><br/>"

                                                    } else {
                                                    $(this).removeClass('error');
                                                    $(this).removeClass('form-control-danger');
                                                    $(this).parent('.element').removeClass('has-danger')
                                                    }
                                                    });
                                                    if (isValid) {
                                                        DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                                    $("form#form_close_comment_add").submit();
                                                    } else {
                                                    DIB.alert(errorMessage, 'Error!!!!');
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
                                    
                  
            }
            
            else if(erType ==20 && selectedStatus==10) {
                
                var template = _.template($("#monthly_invoice_update_template").html());
                                    $(".preloader").hide();
                                    var data = {};
                                    var result = template(data);
                                    $("#db_monthly_invoice_update_template").remove();
                                    $('body').append('<div id="db_monthly_invoice_update_template" title="Category" style="display:none" >' + result + '</div>');
                                    var dialogElement = $("#db_monthly_invoice_update_template");
                                    dialogElement.dialog({
                                    width: 450,
                                            modal: true,
                                            buttons: {
                                            "Add": {
                                            class: "btn waves-effect waves-light btn-rounded btn-success",
                                                    text:'Submit',
                                                    click: function () {
                                                    DIB.progressDialog(LOCALE.get('DIB.COMMON.Progress.Loading'));
                                                           if($('#category_type').val()=='') {
                                                                 DIB.displayErrors("Please select any amount type", 'Error');  
                                                               $('#category_type').parent(".element").addClass('has-danger');
                                                               $('#category_type').addClass('form-control-danger');
                                                             } else {
                                                                 $(".preloader").show(); 
                                                       
                                                                 $('#category_type').parent(".element").removeClass('has-danger');
                                                                 $('#category_type').removeClass('form-control-danger');
                                                                 $("form#form_monthlyinvoice_update").submit();  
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
                
                
            } else if(erType ==17 && selectedStatus==10) {
              
                    var template = _.template($("#announcement_document_upload_template").html());
                                    $(".preloader").hide();
                                    var data = {};
                                    var result = template(data);
                                    $("#db_endorsement_request_docpopup").remove();
                                    $('body').append('<div id="db_endorsement_request_docpopup" title="Upload announcement email" style="display:none" >' + result + '</div>');
                                    var dialogElement = $("#db_endorsement_request_docpopup");
                                    dialogElement.dialog({
                                    width: 900,
                                            modal: true,
                                            buttons: {
                                            "Add": {
                                            class: "btn waves-effect waves-light btn-rounded btn-success",
                                                    text:'Submit',
                                                    click: function () {
                                                
                                                           if($('#document_file')[0].files.length <=0) {
                                                                 DIB.displayErrors("File is mandatory", LOCALE.get('insly.common.whoops'));  
                                                             } else if($('#document_file')[0].files.length >0) {
                                                                var checkFlag = FORM.validateFile($('#document_file'), 128, 'Maximum file upload size 128 MB exceeded!');
                                                                    if($("#documenttype_oid").val()=='') {
                                                                        DIB.displayErrors("Document type is mandatory", LOCALE.get('insly.common.whoops'));   
  
                                                                    } else if(checkFlag) {
                                                                             $(".preloader").show();
                                                                            $("form#form_announcement_status").submit();  
                                                                    }
                  
                   
                                                            } else {
                    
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
            } 
            
            else if(selectedStatus==5){
            var template = _.template($("#cancel_comment_add_template").html());
                                    $(".preloader").hide();
                                    var data = {selectedstatus:5,selectedtext:'Comment'};
                                    var result = template(data);
                                    $("#db_cancel_comment_add_template").remove();
                                    $('body').append('<div id="db_cancel_comment_add_template" title="Comment" style="display:none" >' + result + '</div>');
                                    var dialogElement = $("#db_cancel_comment_add_template");
                                    dialogElement.dialog({
                                    width: 450,
                                            modal: true,
                                            buttons: {
                                            "Add": {
                                            class: "btn waves-effect waves-light btn-rounded btn-success",
                                                    text:'Submit',
                                                       click: function() {
                                                   
                                                    var isValid = true;
                                                    var errorMessage = "";
                                                    var i = 0;
                                                    $(".required:visible").each(function(){
                                                    if ($(this).val() == '' || $(this).val() == null) {
                                                    isValid = false;
                                                    $(this).addClass('form-control-danger');
                                                    $(this).parent('.element').addClass('has-danger')
                                                            if (i == 0) {
                                                    errorMessage += "<b>The following errors occurred while validating data:" + "</b><br/>";
                                                    i++;
                                                    }
                                                    errorMessage += "<b>" + $(this).attr('error-message') + "</b><br/>"

                                                    } else {
                                                    $(this).removeClass('error');
                                                    $(this).removeClass('form-control-danger');
                                                    $(this).parent('.element').removeClass('has-danger')
                                                    }
                                                    });
                                                    if (isValid) {

                                                    $("form#form_close_comment_add").submit();
                                                    } else {
                                                    DIB.alert(errorMessage, 'Error!!!!');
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
            }
        
            else {
                
               $("#form_crm_status_edit").submit();    
            }
           
      
       
    });   
    
     $(document).off('click','.dpib_endorsement_assign_processor');
      $(document).on('click','.dpib_endorsement_assign_processor',function(){
          //data-send-url
          let sendUrl = $(this).data('send-url');
          let producttype = $(this).data('product-type');
          let endorsementtype = $(this).data('endorsement-type');
          
            const validProducts     = [11, 22];
            const validEndorsements = [1, 2, 3, 4, 5, 9];


            if (validProducts.includes(producttype) && validEndorsements.includes(endorsementtype)) {
               //pop up with selection
               checklistpopup(sendUrl);
            } else {
                                        $.ajax({
                                            url: sendUrl,
                                            data:{},
                                            headers: {
                                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                    },
                                            type: "POST",
                                            success: function (res) {
                                                                    if (res.status) {
                                                                      window.location.href = res.redirect;
                                                                      return;
                                                                    }
 
                                                    }

                                        });  
            }
          
          
          
          
          
      });
      
      function checklistpopup(sendUrl) {
          
         var template = _.template($("#checklist_template").html());
                                    $(".preloader").hide();
                                    var data = {};
                                    var result = template(data);
                                    $("#db_endorsement_checklist_popup").remove();
                                    $('body').append('<div id="db_endorsement_checklist_popup" title="Checklist" style="display:none" >' + result + '</div>');
                                    var dialogElement = $("#db_endorsement_checklist_popup");
                                    dialogElement.dialog({
                                    width: 900,
                                            modal: true,
                                            buttons: {
                                            "Add": {
                                            class: "btn waves-effect waves-light btn-rounded btn-success",
                                            id:"dib-button-sendprocess",
                                                    text:'Send to process',
                                                    click: function () {
                                                        
                                                      DIB.progressDialog(LOCALE.get('DIB.COMMON.Progress.Loading'));
                                                       //if($('.form-check-input:checked').length >0) {
                                                        $.ajax({
                                                                    url: sendUrl,
                                                                    data:$('form#form_endorsement_checklist').serialize(),
                                                                    headers: {
                                                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                                            },
                                                                    type: "POST",
                                                                    success: function (res) {
                                                                                dialogElement.dialog('close');
                                                                                dialogElement.remove();
                                                                                if (res.status) {
                                                                                  window.location.href = res.redirect;
                                                                                  return;
                                                                                }
 
                                                                            }

                                                                });
//                                                    } else {
//                                                    $("#dib-button-sendprocess").attr('disable',true);
//                                                    $('#dib-button-sendprocess').prop('disabled', true);
//                                                }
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
                                            open : function (event, ui) {
//                                               $("#dib-button-sendprocess").attr('disable',true);
//                                               $('#dib-button-sendprocess').prop('disabled', true);
//                                               $('.form-check-input').off('click');
//                                               $('.form-check-input').on('click',function(){
//                                                  
//                                                 if($('.form-check-input:checked').length >0) {
//                                                   $("#dib-button-sendprocess").attr('disable',false);
//                                                    $('#dib-button-sendprocess').prop('disabled', false);  
//                                                 } else {
//                                                     $("#dib-button-sendprocess").attr('disable',true);
//                                                    $('#dib-button-sendprocess').prop('disabled', true);
//                                                 }
//                                                  
//                                              });
                                                
                                            }
                                    }); 
      }
    

    $(function() {
       if (localStorage.getItem('endorsementrequestoverviewtabselected') !=null) { var tabValue = localStorage.getItem('endorsementrequestoverviewtabselected');
              $('#tab_'+tabValue).find('a').trigger('click');
       }  
       
        
    });

</script>

@endsection
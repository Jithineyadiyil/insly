
@extends((in_array('CUSTOMER_MANAGER', Auth::user()->roles) ||  in_array('CUSTOMER_OFFICER', Auth::user()->roles))? 'layouts.elite_client'  :'layouts.elite_fullwidth' )


@section('content')


<!--                  content here  -->
<!--TAB AREA-->
<div class="row">

    <div class="col-md-12 card">


        <ul class="nav nav-tabs customtab card-body" role="tablist">

            <li id="tab_overview" class="nav-item" onclick="TAB.select('overview', null, 1)"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'overview' ? 'active' : '' }}" data-toggle="tab" href="#content_overview" role="tab" aria-selected="true"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Overview</span></a> </li> 
            
            <li id="tab_document" class="nav-item" onclick="TAB.select('document', null, 0);customerdocumentTable.columns.adjust().draw();"> <a class="nav-link {{ !empty($overviewTab) && $overviewTab == 'document' ? 'active' : '' }}" data-toggle="tab" href="#content_document" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Documents ({{count($documentDetails)}})</span></a> </li>
   @if(Auth::user()->user_type !='customer') 
             <li id="tab_log" class="nav-item" onclick="TAB.select('log', null, 0);logTable.columns.adjust().draw();"> <a class="nav-link {{ !empty($overviewTab) && $overviewTab == 'log' ? 'active' : '' }}" data-toggle="tab" href="#content_log" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Log </span></a> </li>
              <li id="tab_sla" class="nav-item" onclick="TAB.select('sla', null, 0);logTable.columns.adjust().draw();"> <a class="nav-link {{ !empty($overviewTab) && $overviewTab == 'sla' ? 'active' : '' }}" data-toggle="tab" href="#content_sla" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-timer"></i></span> <span class="hidden-xs-down">SLA </span></a> </li>
             @endif    
        </ul>


    </div>

</div>
<!--TAB CONTENT AREA-->
<div class="row card  ribbon-wrapper-reverse">
 <div class="ribbon ribbon-bookmark ribbon-right ribbon-primary">
                    <i class="ti-hand-point-right"></i>{{$complaintDetails->statusString}}
                                          
                                            </div>
    <div id="content_overview" class="tabcontent col-md-12 card-body">


            <div id="main-content" class="col-md-12">
          @if(Auth::user()->user_type !='customer')      
                <div class="row">
                    
                    
                    <div class="col-lg-12 col-xlg-12 col-md-12" style='text-align:right;margin-bottom:10px'>
                        @if($activesla)
                        <div class="col-lg-2 col-xlg-2 col-md-2 ribbon ribbon-bookmark ribbon-left ribbon-warning" style='text-align:left;margin-bottom:15px;margin-left:10px;'>Current SLA  <i class="mdi mdi-arrow-right"></i> &nbsp;&nbsp;{{$activesla->diff_business_hours}} hrs</div>
               @endif
                                 
                                               @if($complaintDetails->request_status !=2)
                                                   {{ Form::open(array('route' => array('updatecomplaintstatus', $complaintDetails->id), 'name' => 'form_complaint_status_edit','id'=>'form_complaint_status_edit','files'=>'true' )) }}
                                                       
                                                        @php
                                                        $iCount =1;
                                                        @endphp
                                                       @foreach($statusArray as $key=>$statusdetail)
                                                          
                                                                @if($iCount ==4)
                                                                            <div class="btn-group">
                                                                             <button type="button" class="btn btn-warning dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                                       More
                                                                            </button>
                                                                                <div class="dropdown-menu">
                                                                                    <a class="dropdown-item dpib-complaint-status-change" href="javascript:void(0)" data-status='{{$key}}'>{{$statusdetail->status_en}}</a>
                                                          
                                                                @elseif($iCount >4)
                                                                    <a class="dropdown-item dpib-complaint-status-change" href="javascript:void(0)" data-status='{{$key}}'>{{$statusdetail->status_en}}</a>  
                                                                  
                                                                @else
                                                                    <button class="btn btn-success btn-rounded dpib-complaint-status-change" type="button" data-status='{{$statusdetail->id}}'>{{$statusdetail->status_en}}</button> 
                                                                @endif
                                                             
                                                                @php
                                                                    $iCount = $iCount +1;                                                     
                                                                @endphp
                                                                                                                      
                                                          
                                                            @if( $loop->last && count($statusArray)>3)
                                                                
                                                                  </div>
                                                              </div>
                                                        
                                                            @endif
                                                      @endforeach
                                                      <input type='hidden' name='complaint_status' class="complaint_status" value='{{$complaintDetails->id}}' />
                                                      
                                                       {{ Form::close() }}
                                        @endif
                                           
    </div>
               
                </div>
      @endif          
                
                
                <div id="panel-customer_overview" class="panel panel-default open" style="margin-top: 26px;">
                    <div class="panel-heading">
                        <ul class="panel-actions list-inline pull-right">

                            <li class="dpib_complaint_edit" edit_url="{{ route('editcomplaint',$complaintDetails->id)}}"><span class="fas fa-edit text-blue" data-toggle="tooltip" title="" data-original-title="Edit complaint"></span></li>


                        </ul>
                        <h3 class="panel-title">Complaint Info</h3>
                    </div>
                    <div id="customer_overview" class="panel-collapse panel-body">
                        <table class="info-table">
                            <tbody>
                                @if ( in_array('CUSTOMER_MANAGER', Auth::user()->roles) ||  in_array('CUSTOMER_OFFICER', Auth::user()->roles) )
                                     <tr>
                                        <td>Customer:</td>
                                        <td>{{$complaintDetails->clientName}}</td>
                                    </tr>
                                     @else
                                     <tr>
                                        <td>Customer:</td>
                                        <td><a href="{{ route('customeroverview',$complaintDetails->client_id)}}">{{ $complaintDetails->clientName}}</a></td>
                                    </tr>
                                     @endif
                                     
                               
                                <tr><td>Policy:</td><td>@if($complaintDetails->policy_number !='')  <span class='text-success' style='font-weight: bold'>{{$complaintDetails->policy_number}}<span> @else <span class='text-danger' style='font-weight: bold'>not issued</span>@endif</td></tr>
                                                <tr><td>Complaint type:</td><td>{{$complaintDetails->complaintType}}</td></tr>

                                                <tr><td>Requested date:</td><td class="phoneNumber">{{date('d.m.Y', strtotime($complaintDetails->requested_date)) }}</td></tr>
                                                <tr><td>Description:</td><td class="phoneNumber">{{ $complaintDetails->remarks}}</td></tr>
                                                <tr><td>Request status:</td><td> {{ $complaintDetails->statusString}}  </td></tr>

                                                <tr><td>Validity:</td><td>{{ $complaintDetails->complaintValidity}}</td></tr>

                                                <tr><td>Bill amount:</td><td>{{ number_format($complaintDetails->bill_amount, 2, '.', ',')}}</td></tr>

                                                <tr><td>Approve amount:</td><td>{{ number_format($complaintDetails->approve_amount, 2, '.', ',')}}</td></tr>                                   

                                                @if( isset($complaintDetails->closed_date) && !empty($complaintDetails->closed_date))
                                                <tr><td>Closed date:</td><td>{{date('d.m.Y', strtotime($complaintDetails->closed_date)) }}</td></tr>
                                                @endif

                                                <tr><td>Created date:</td><td>{{date('d.m.Y H:i', strtotime($complaintDetails->created_at)) }}</td></tr>
                                                <tr><td>Updated date:</td><td>{{date('d.m.Y H:i', strtotime($complaintDetails->updated_at)) }}</td></tr>
                                                <tr><td>Created by:</td><td>{{ $complaintDetails->userName }}</td></tr>
                                                @if($complaintobj->handler)
                                                <tr><td>Handle by:</td><td>{{ $complaintobj->handler->name }}</td></tr>
                                                @endif
                                                @if(!empty($complaintDetails->comment))
                                                <tr><td>Comment:</td><td>{{ $complaintDetails->comment }}</td></tr>
                                                @endif

                                                </tbody>
                                                </table>
                                                </div>
                </div>





                                                </div>
        
        <div id="panel-customer_comments" class="panel panel-default open col-md-12" style="margin-top:20px;">
       <div class="panel-heading">

           @if($complaintDetails->request_status !=2 && $complaintobj->createduser->user_type =='customer' )
           <ul class="panel-actions list-inline pull-right">

                                <li class="dpib_complaint_comment_add" ><span class="fas fa-plus text-blue" data-toggle="tooltip" title="" data-original-title="Add Comments"></span></li>


                            </ul>
           
           @endif
           <h3 class="panel-title">Comments</h3></div>
                        <div id="customer_overview" class="panel-collapse panel-body fixed-table-header">
                            <table class="info-table table-striped table table-hover" width='100%'>
                                <tbody>
                                  

                                  @foreach ($commentdetails as $commentDetail)
                                    <tr>
                                      <td style='width:35%'>
                                        <span class='text-warning'> {{$commentDetail->createduser->name}} </span><br/>
                                        <span  class="text-warning">{{date('m.d.Y h:i A',strtotime($commentDetail-> created_at))}}</span><br />
                                       
                                      </td>
                                      <td><span ><i> {{$commentDetail->comment_text}}</i></span></td>
                                    </tr>
                                          
                                   @endforeach
                                                         
                                   
                                </tbody>
                            </table>
                        </div>
                      </div>
        
                                               
                                                </div>
    <div id="content_document" class="tabcontent col-12" rel="" style="display:none">

                        <div class="card open">
                             <div class="card-body">
    <div class="panel-heading">
        <ul class="panel-actions list-inline pull-right">
          <li class="dpib_claim_document_add"><span class="panel-action-add"  data-toggle="tooltip" title="Add a document"><span class="fas fa-plus text-blue"></span></span></li>  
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
        </div>
    
    <div id="content_log" class="tabcontent col-12" rel="" style="display:none">
        
        <div class="card open">
                             <div class="card-body">
    <div class="panel-heading">
       
        <h1 class="card-title col-3">Logs<small></small></h1> </div> 
            <div class="table-responsive" style='width:100%;'>
                <table class="display nowrap table table-hover table-striped table-bordered dataTable dpib_complaint_log" width='100%'>
                    <thead>
                        <tr>
                            <th style="width: 5%" class="nowrap">Date/time</th>
                            <th style="width: 5%" class="nowrap">Edited by</th>                           
                            <th  class="nowrap" style="width: 10%">Title</th>
                            <th  class="nowrap" style="width: 10%">Old value</th>
                            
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
   
           
                 <table class="table table-hovered table-bordered table-striped" id="brokenslip_entries-list" style="table-layout: fixed;">
                                <thead>
                                    <tr>
                                                <th style="width: 20%;">Status</th>
                                                <th style="width: 10%;">Entry time</th>
                                                <th style="width: 10%;">Exit time</th>
                                        <th style="width: 10%;">Stay time(hrs)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($sladetails)>0)
                                   
                                    @foreach($sladetails as $timedetails)
                                    <tr>
                                                <td style="width: 20%;">{{$timedetails->newstatusString}}</td>
                                                <td style="width: 10%;">{{date("d.m.Y H:i",strtotime($timedetails->entry_time)) }}</td>
                                                @if($timedetails->new_status !=2 )
                                                <td style="width: 10%;">
    {{ !empty($timedetails->exit_time) ? \Carbon\Carbon::parse($timedetails->exit_time)->format('d.m.Y H:i') : '-' }}
</td>
                                                <td style="width: 10%;">{{$timedetails->diff_business_hours}}</td>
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

<script id='request_document_upload_template' type='text/template'>
{{ Form::open(array('route' => array('complaintdocumentsave', $complaintDetails->id), 'name' => 'form_document_add','id'=>'form_document_add','files'=>'true' )) }}
    
    <div class="dialogform">
        <table class="insly_dialogform">
                <tbody>
                        <tr id="field_document_file" class="field">
                                <td class="">
                                    <div class="label"><span class="text-danger icon-asterix"></span><span class="title">File</span></div></td>
                                        <td><div class="element">
                                       
                                                                <input type="file" id="document_file"  style="height:auto" name="document_file[]" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" class="form-control">
                                                                 
                                                                    </div>
                                                                    </td>
                                                                    </tr>  
                  <tr id="field_documenttype_oid" class="field">
                        <td class="">
                            <div class="label">
                                <span class="text-danger "></span>
                                <span class="title">Type</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input type='hidden' name='customer_id' value='{!! $complaintDetails->client_id !!}'>
                                <input type='hidden' name='policy_id' value='{{$complaintDetails->policyId}}'>
                             {{ Form::select('documenttype_oid',[''=>'--- other ---'] +  $documentType, null,array('id' =>'documenttype_oid','required'=>'required','class'=>'required custom-select','error-message' =>"Gender field is mandatory" ))}}  
                            </div>
                        </td>
                    </tr>
                    <tr id="field_document_comment" class="field">
                        <td class="">
                            <div class="label">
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

<script id='request_document_upload_edit_template' type='text/template'>
{{ Form::open(array('route' => array('complaintdocumentedit', $complaintDetails->id), 'name' => 'form_document_add','id'=>'form_document_add','files'=>'true' )) }}
    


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
                                <input type='hidden' name='customer_id' value='{!! $complaintDetails->client_id !!}'>
                                <input type='hidden' name='policy_id' value='{{$complaintDetails->policyId}}'>
                                <input type='hidden' name='doc_id' value='<%= docId %>'>
                                 <input type='hidden' name='claim_id' value='<%= complaintId %>'>
                             
                             {{ Form::select('documenttype_oid',[''=>'--- other ---'] +  $documentType, '',array('id' =>'documenttype_oid','required'=>'required','class'=>'required custom-select' ,'error-message' =>"Gender field is mandatory" ))}}  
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
                                <input type="text" id="document_comment" name="document_comment" value="<%= doccomment %>" autocomplete="off" maxlength="255" class='form-control'>
                            </div>
                        </td>
                    </tr>
                    

                </tbody></table></div>
    {{ Form::close() }}
         
</script>
    
    <script id='request_status_closing_template' type='text/template'>

        {{ Form::open(array('route' => array('saveclosedstatus', $complaintDetails->id), 'name' => 'form_close','id'=>'form_close','files'=>'true' )) }}
@csrf  

<div class="panel-body">

<div class="alert alert-danger alert-block" id="closeErrorBlock" style='display:none'>
		
        <strong>Please select the closing date and enter your comments in the comment column.!!!!!</strong>
</div>
    <table class="insly-form" id='brokenslip_creation_table'>
        <tbody>
               <tr id="field_request_comment" class="field">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Closed date</span>
                    </div>
                </td>
                <td>
                    
                    
                    <div class="element">                        
                      
                                
                                 
                                 <input type="date"  name="complaint_closed_date" id="complaint_closed_date"  autocomplete="off"   class="form-control"  error-message="Please select closing date"  value="" />
                                 
                                

                        
                    </div>
                </td>
                
                
                
            </tr>
          <tr id="field_document_comment" class="field ">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Reason/Comment</span>
                            </div>
                        </td>
                        <td>
                            
                             <div class="element">
                        <textarea
    id="complaint_close_reason"
    name="complaint_close_reason"
    autocomplete="off"
    maxlength="255"
    wrap="soft"
    rows="4"
    class="form-control"
    error-message="Please enter the reason/comment" 
     
>{{ isset($complaintDetails->comment) ? $complaintDetails->comment : '' }}</textarea>

                    </div>
                         
                        </td>
                    </tr>
                 
      
            
            
            


        </tbody></table></div>
{{ Form::close() }}
</script>
    
    <script id='comment_add_template' type='text/template'>
        
        {{ Form::open(array('route' => array('savecomplaintcomments',$complaintDetails->id), 'name' => 'form_comment_add','id'=>'form_comment_add','files'=>'true' )) }}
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
                                                <input type="hidden" id="customer_complaint_id" name="customer_complaint_id" value="{{$complaintDetails->id}}">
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

@endsection
    
    @section('customcss')
<link rel="stylesheet" type="text/css" href=" {{ asset('elitedesign/dist/css/pages/ribbon-page.css') }} ">
        <style>
        
            .ribbon-bookmark.ribbon-primary:before {
    border-color: #fb9678;
    border-right-color: transparent;
}
            
        </style>

@endsection
    
@section('pagescript')

    <script src="{{ asset('elitedesign/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

<script src="{{ asset('js/global/datatable/moment.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/global/datatable/datetime.js') }}" type="text/javascript"></script>

                                                <script>
                                                   
                                                     var columnDefs1 = [];
     var customerdocumentTable = '';                                              
    var customerId = '{{$complaintDetails->client_id}}';
   var  policyId = '{{$complaintDetails->policyId}}';
   
   var logTable ='' 
   var logcolumndef = [];                                                
                                                    
                                                    $(function () {

                                                        $(document).on('click', '.dpib_complaint_edit', function () {

                                                            $.ajax({
                                                                url: $(this).attr('edit_url'),
                                                                type: "GET"

                                                            }).done(function (data) {
                                                                $("#db_complaint_edit_popup").remove();
                                                                $('body').append('<div id="db_complaint_edit_popup" title="Edit Complaint" style="display:none" >' + data.content + '</div>');
                                                                var dialogElement = $("#db_complaint_edit_popup");
                                                                dialogElement.dialog({
                                                                    width: 900,                                                                   
                                                                    modal: true,
                                                                    buttons: {
                                                                        "Update": {
                                                                            class: "btn waves-effect waves-light btn-rounded btn-success complaint_edit_btn",
                                                                            text:'Update',
                                                                            click: function () {
                                                                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                                                                 if ($('#complaint_policy').val() == '' || $('#complaint_policy').val() ==null) {

                                                                                              $('#complaint_policy').parent('.form-group').addClass('error');
                                                                                             
                                                                                  } else {
                                                                                            $(".preloader").show(); 
                                                                                            $("form#form_complaint_create").submit(); 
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
                                                                    },
                                                                    open: function (event, ui) {

                                                                        FORM.setDatePicker('.datefield');
                                                                        $(document).off('change', '#complaint_client');
                                                                        $(document).on('change', '#complaint_client', function () {
                                                                            DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                                                            $.ajax({
                                                                                url: "{!! route('clientpolicies') !!}",
                                                                                headers: {
                                                                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                                                },
                                                                                type: "post",
                                                                                data: {'customer_id': $(this).val(), 'selectedoption': $("#complaint_policy").attr('selected_id')}

                                                                            }).done(function (data) {
                                                                                if (data.status) {
                                                                                    $("#complaint_policy").empty().html(data.optionstring);
                                                                                }

                                                                            })

                                                                        });
                                                                        
                                                                        
                                                                        
                                                                        
                                                                        //validity check
                                                                        
                                                                        $(document).off('change', '#request_policy');
                                                                        
                                                                        $(document).on('change', '#request_policy', function () {
                                                                            
                                                                            if($('#request_policy').val() ==2) {
                                                                               
                                                                              $("#complaint_closed_date").prop('disabled',false);
                                                                              $("#complaint_closed_date").prop('required',true);
                                                                              $("#complaint_comment").prop('disabled',false);
                                                                              $("#complaint_comment").prop('required',true);
                                                                              
                                                                              $("#complaint_comment,#complaint_closed_date").addClass('required');
                                                                              
                                                                              
                                                                            } else {
                                                                              $("#complaint_closed_date").prop('disabled',true);
                                                                              $("#complaint_comment").prop('disabled',true);  
                                                                              
                                                                              $("#complaint_closed_date").prop('required',false);
                                                                              $("#complaint_comment").prop('required',false);
                                                                              
                                                                              $("#complaint_comment,#complaint_closed_date").removeClass('required');
                                                                            }
                                                                            
                                                                            
                                                                        });
                                                                        $("#request_policy").trigger('change');
                                                                        //

                                                                        $("#complaint_client").trigger('change');
                                                                        
                                                                         @if (in_array('CUSTOMER_OFFICER', Auth::user()->roles) || in_array('CUSTOMER_MANAGER', Auth::user()->roles) )
                                                                             $('#complaint_client').attr('disabled',true);
                                                                             $('#complaint_handle_user').attr('disabled',true);
                                                                             $('#complaint_request_date').attr('disabled',true);
                                                                         
                                                                         @endif
                                                                         
                                                                         //give validation while click
                                                                         $(".complaint_edit_btn").off('click');
                                                                         
                                                                             $(".complaint_edit_btn").on('click', function (e) {


        var isValid = true;
         var errorMessage = "";
                var i=0;
                $(".required:visible").each(function(){                
                 if($(this).val()=='') {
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
              $("#form_complaint_edit").submit();
            } else {
              DIB.alert(errorMessage,'Error!!!!');    
            }
        
    });
                                                                         
                                                                         
                                                                         
                                                                         

                                                                    }
                                                                });
                                                                DIB.centerDialog();
                                                            });

                                                        });



                 
                 
                        
                        columnDefs1.push({"name": 'filename',  "targets": 0, data: function (row, type, val, meta) {
                            var subject = row['file_name'];
                            row.sortData = row['file_name'];
                            linkString = "<a href='{!! route('getCustomerDownload',['##CID','0','##FILE']) !!}'>"+subject+"</a>";                             
                            var link = linkString.replace("##CID", customerId).replace("##FILE", subject);

                            row.displayData = link;
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        columnDefs1.push({"name": "comment",  "targets": 1, "orderable": false,data: function (row, type, val, meta) {
                            var subject = row['comment'];
                            row.sortData = row['comment'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        columnDefs1.push({"name": 'filetype',  "targets": 2,  data: function (row, type, val, meta) {
                            var subject = row['docType'];
                            row.sortData = row['docType'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});            
                    
        columnDefs1.push({"name": 'Uploaded by',  "targets": 3, "orderable": false, data: function (row, type, val, meta) {
                            var subject = row['uploadedBy'];
                            row.sortData = row['uploadedBy'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        columnDefs1.push({"name": 'Uploaded at',  "targets": 4,  data: function (row, type, val, meta) {
                            var subject = moment(row['upload_at']).format('DD.MM.YYYY HH:mm');
                            row.sortData = row['upload_at'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        columnDefs1.push({"name": 'Edited at',  "targets": 5,  data: function (row, type, val, meta) {
                            var subject =moment(row['edited_at']).format('DD.MM.YYYY HH:mm');
                            row.sortData = row['edited_at'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});                
                    
         columnDefs1.push({"name": 'actions',  "targets": 6, "orderable": false, data: function (row, type, val, meta) {
                            var subject = '-';                           
                            row.displayData = '<a class="dpib_claim_document_edit mr-right" docType='+row['type']+'  data-placement="left"  data-toggle="popover"  docId='+row['docId']+' customerId ='+ customerId +' claimId='+row['complaint_id']+' policyId='+policyId+' docData="'+row['comment']+'"><span class="fas fa-edit text-blue mr-right" data-toggle="tooltip" data-placement="left" title="" data-original-title="Edit document info"></span></a>'+'<a class="dpib_document_delete" docId='+row['docId']+' customerId ='+ customerId +' claimId='+row['complaint_id']+' policyId='+policyId+'><span class="fas fa-archive" data-toggle="tooltip" data-placement="left" title="" data-original-title="Delete document"></span></a>';                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
    
    
    
    
    
   customerdocumentTable = $('.dpib_request_doc').DataTable( {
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
                pageLength: 20,
                displayLength: 20,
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
                dom: "Bti"
     
    } ); 
    
    
     $(document).off('click','.dpib_claim_document_add');
    $(document).on('click','.dpib_claim_document_add',function(){
        var template = _.template($("#request_document_upload_template").html());
        var data = {};
        var result = template(data);

            $("#db_claim_request_docpopup").remove();
                $('body').append('<div id="db_claim_request_docpopup" title="Add document" style="display:none" >' + result + '</div>');
                var dialogElement = $("#db_claim_request_docpopup");

                dialogElement.dialog({
                    width: 900,
                    modal: true,
                    buttons: {
                        "Add": {                          
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:"Add",
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                               $("form#form_document_add").submit();
                               

                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                            text:"Cancel",
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    }
                                                    });
       
    });
    
        
     $(document).off('click','.dpib_claim_document_edit');
    $(document).on('click','.dpib_claim_document_edit',function(){
   
        var template = _.template($("#request_document_upload_edit_template").html());
      
        
        var data = {'docType':$(this).attr('doctype'),'docId':$(this).attr('docid'),'complaintId':$(this).attr('claimId'),'doccomment':$(this).attr('docdata')};
             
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
                            text:"Update",
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                               $("form#form_document_add").submit();
                               

                            }
                        },
                        "cancel": {
                            class: "btn waves-effect waves-light btn-rounded btn-danger",
                            text:"Cancel",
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
    
    $(document).off('click','.dpib_document_delete');
    $(document).on('click','.dpib_document_delete',function() {
        var formdata = {'docId':$(this).attr('docid'),'claimId':$(this).attr('claimId'),'customerId':$(this).attr('customerid'),'policyId':$(this).attr('policyid')};
       
       
                   $("#db_quote_request_editpopup").remove();
                $('body').append('<div id="db_quote_request_editpopup" title="Delete document" style="display:none" > Do you want to remove document?</div>');
                var dialogElement = $("#db_quote_request_editpopup");

                dialogElement.dialog({
                    width: 900,                    
                    modal: true,
                    buttons: {
                        "Delete": {
                            class: "btn waves-effect waves-light btn-rounded btn-success",
                            text:"Delete",
                            click: function () {
                                DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));

                              $.ajax({
                    url: "{!! route('complaintdocumentdelete',$complaintDetails->id) !!}",
                    type: "GET",
                    data:formdata

            }).done(function (data) {
                if(data.status) {
                 location.reload(true);
                }
            });
                               

                            }
                        },
                        "cancel": {
                           class: "btn waves-effect waves-light btn-rounded btn-danger",
                            text:"Cancel",
                            click: function () {
                                dialogElement.dialog('close');
                                dialogElement.remove();
                            }
                        }
                    }
                });               

            
                  DIB.centerDialog(); 
       
       
    });   
    
  

    

  //status change actions
  
    $(document).off('click','.dpib-complaint-status-change');
    $(document).on('click','.dpib-complaint-status-change',function(){
       
            $('.complaint_status').val($(this).data('status'));
         var selectedStatus = $(this).data('status');   
         
        
             if( $(this).data('status') == 2) { //closed case
                    $("#db_complaint_close_popup").remove();
                    var template = _.template($("#request_status_closing_template").html());
                    var result = template();
                    $('body').append('<div id="db_complaint_close_popup" title="Complaint closing" style="display:none" >' + result + '</div>');
                    var dialogElement = $("#db_complaint_close_popup");

                             dialogElement.dialog({
                                 width: 900,
                                modal: true,
                                buttons: {
                                                 "Save": {
                                                                class: "btn waves-effect waves-light btn-rounded btn-success",
                                                                text:'Save',

                                                                click: function() {
                                                                                            let closedDate = $('#form_close #complaint_closed_date').val();
                                                                                            let comment    = $.trim($('#form_close #complaint_close_reason').val());
 
                                                                                                if(closedDate === '' || comment === '') {
                                                                                             
                                                                                                    $("#closeErrorBlock").show();
                                                                                                } else {
                                                                                                    $("#closeErrorBlock").hide();
                                                                                                    $(".preloader").show();
                                                                                    
                                                                                                     $("form#form_close").submit();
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


             }  else {
      
 $(".preloader").show();
 $("#form_complaint_status_edit").submit();  
       }
       
    });

//Log table

                        
                        logcolumndef.push({"name": 'createdby', "targets": 0,'width':'5%', data: function (row, type, val, meta) {
                                    var subject = moment(row['entered_date']).format('DD.MM.YYYY HH:mm');
                                    row.sortData = moment(row['entered_date']).format('DD.MM.YYYY HH:mm');
                                    row.displayData = subject;
                                    return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                    
                                    logcolumndef.push({"name": "editedBy",'width':'5%', "targets": 1, "orderable": false, data: function (row, type, val, meta) {
                                    let name = row.editeduser ? row.editeduser.name : '';

                                    return {
                                        displayData: name,
                                        sortData: name
                                    };
                                    
                                    
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                    
                                    logcolumndef.push({"name": 'title', 'width':'30%', "targets": 2, "orderable": false, data: function (row, type, val, meta) {
                                    var subject = row['kind'];
                                    row.sortData = row['kind'];
                                    row.displayData = subject;
                                    return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                                    
                                    logcolumndef.push({"name": 'oldValue', 'width':'5%', "targets": 3, "orderable": false, data: function (row, type, val, meta) {
                                    var subject = row['old_value'];
                                    row.sortData = row['old_value'];
                                    row.displayData = subject;
                                    return row;
                                    }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                        
                        
                          
   logTable = $('.dpib_complaint_log').DataTable( {
                data: {!! $logDetails !!},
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
                order: [[0, "desc"]],
                pageLength: 20,
                displayLength: 20,
                autoFill: false,
                search: false,
                columnDefs:logcolumndef,
                language: {

                                paginate: {
                                    "first": '<i class="fa fa-angle-double-left"></i>',
                                    "last": '<i class="fa fa-angle-double-right"></i>',
                                    "next": '<i class="fa fa-angle-right"></i>',
                                    "previous": '<i class="fa fa-angle-left"></i>'
                                }
                            },
                dom: "Bti"
     
    } );  
   
   
    $(document).off('click','.dpib_complaint_comment_add');
    $(document).on('click','.dpib_complaint_comment_add',function(){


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
                $("form#form_comment_add").submit();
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
                        
                        
                        


    
    
    
          } );    
          
          
          
              
                                                </script>

                                                @endsection
                        
                        
                        
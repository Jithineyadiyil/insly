


@extends( Auth::user()->customer_id!='' ? 'layouts.elite_clientfullwidth':  'layouts.elite_fullwidth');


@section('content')


<!--                  content here  -->
<!--TAB AREA-->
<div class="row">
    
           @section('headtitle')
         <a href='{{ route('customeroverview',$mprDetails->customer_id)}}'>{{ucfirst(trans($mprDetails->customerName)) }}</a> <i class="fas fa-angle-double-right"></i><span class='text-blue' style='font-size:25px'>{{$mprDetails->request_number}} </span>
@endsection
   
           <div class="col-md-12 card">
        
        
        <ul class="nav nav-tabs" role="tablist">
                                <li id="tab_overview" class="nav-item" onclick="TAB.select('overview', null, 1); "> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'overview' ? 'active' : '' }}" data-toggle="tab" href="#content_overview" role="tab" aria-selected="true"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Overview</span></a> </li>
                                <li id="tab_document" class="nav-item" onclick="TAB.select('document', null, 0); customerdocumentTable.columns.adjust().draw();" > <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'document' ? 'active' : '' }}" data-toggle="tab" href="#content_document" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Documents ({{$docCount}})</span></a> </li>
                                <li id="tab_log" class="nav-item" onclick="TAB.select('log', null, 1); customerLogTable.columns.adjust().draw();"> <a class="nav-link {{ empty($overviewTab) || $overviewTab == 'log' ? 'active' : '' }}" data-toggle="tab" href="#content_log"  role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Log</span></a> </li>
                                
        </ul>
        

    </div>
   
    
    
</div>
<!--TAB CONTENT AREA-->
<div class="row card  ribbon-wrapper-reverse">
    <div class="ribbon ribbon-bookmark ribbon-right ribbon-info"><i class="ti-hand-point-right"></i>&nbsp;{{$mprDetails->statusString}}</div>
    

    
    
    
    <div class="col-md-12 tab-content tabcontent-border">
        <div id="content_overview" class="tabcontent col-md-12 card-body" >
            <div class="row" >
<div class="col-md-12 row button-group">
                                    <div class="col-lg-4 col-xlg-4 mb-4" style='margin-left: 24px;'>
                        
                                @if ( in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)   || Auth::user()->id == $mprDetails->created_by || Auth::user()->id == $mprDetails->assigned_to)
                          
                                <a href='{!! route("editmalpractitionerrequestform",[$mprDetails->id]) !!}'> <button type="button" class="btn btn-success btn-rounded dpib_request_edit dib-cursor-style" editUrl='{!! route("getquoterequesteditform",[$mprDetails->customer_id,$mprDetails->id]) !!}' data-toggle="tooltip" title="" data-original-title="Edit CRM"><i class="fas fa-edit"></i> Edit</button></a>
                        
                                @endif
       
                            
                                
                                @if ( in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)   || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles))
                                                  <button type="button" class="btn btn-success btn-rounded dpib_sales_crm_assign dib-cursor-style" data-toggle="tooltip" title="" data-original-title="Assign request"><i class="fas fa-handshake"></i>Assign</button>
                               
                             
                                  
                                <button type="button" class="btn btn-success btn-rounded dpib_crm_request_delete dib-cursor-style" data-toggle="tooltip" title="" data-original-title="Delete CRM" delete_url='{!! route("removemprrequest",[$mprDetails->id,$mprDetails->customer_id]) !!}' return-url='{!! route("listassignedmalrequest") !!}' ><i class="fas fa-archive"></i> Delete</button>
                                
                               @endif
                                
                             
                                
                                
                             
                

                         
                                    </div>
    
    <div class="col-lg-8 col-xlg-8 mb-4" style='text-align:right;margin-left:-126px;'>
 
            @if($mprDetails->status !=3)
         
                                @if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_SUPERVISER', Auth::user()->roles)  ||  Auth::user()->id == $mprDetails->assigned_to || Auth::user()->id == $mprDetails->created_by )
                                               
                                                   {{ Form::open(array('route' => array('malpractitionercrmstatusedit', $mprDetails->customer_id,$mprDetails->id), 'name' => 'form_crm_status_edit','id'=>'form_crm_status_edit','files'=>'true' )) }}
                                                       
                                                        @php
                                                        $iCount =1;
                                                        @endphp
                                                       @foreach($statusArray as $key=>$statusdetail)
                                                            @if($mprDetails->status !=$key)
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
                                                      <input type='hidden' name='crm_status' class="crm_status" value='{{$mprDetails->status}}' />
                                                      
                                                       {{ Form::close() }}
                                       
                                @endif  
                                                
            @endif  
    </div>
    
</div>            
                <div id="main-content" class="col-md-5" >
                               <div id="panel-customer_overview" class="panel panel-default open">
                      
                        
                        
                        <div class="panel-heading">
                            <h3 class="panel-title">Request info</h3></div>
                        <div id="customer_overview" class="panel-collapse panel-body">
                            <table class="info-table" width='100%'>
                                <tbody>
                                    <tr><td>CRM No:</td><td><b>{{$mprDetails->request_number}}</b></td></tr>
                                    <tr><td>Name:</td><td><b>{{$mprDetails->name}}</b></td></tr>
                                    <tr><td>Email:</td><td><b>{{$mprDetails->email}}</b></td></tr>
                                    <tr><td>Id Number:</td><td><b>{{$mprDetails->national_id}}</b></td></tr>
                                    <tr><td>Customer:</td><td><a href='{!! route("customeroverview",$mprDetails->customer_id) !!}'><b>{{ ucfirst(trans($mprDetails->customerName))    }}</b></a></td></tr>
                             
                                    <tr><td>Created By:</td><td>{{$mprDetails->createdperson}}</td></tr>
                                    <tr><td>Created date:</td><td>{{date("d.m.Y h:i",strtotime($mprDetails->created_date))}}</td></tr>
                                    
                                   @if(!empty($mprDetails->assigned_to))
                                    <tr><td>Assigned to:</td><td>{{$mprDetails->assignPerson}}</td></tr>
                                   @endif
                                               
                                        <tr><td>Description:</td><td>{{$mprDetails->description}}</td></tr>  
                                       

                                        <tr><td>Status:</td><td><a>{{$mprDetails->statusString}}</a></td></tr>
                                       
                                        <tr><td>Last modified date:</td><td class="phoneNumber">{{ date("d.m.Y h:i",strtotime($mprDetails->updated_date))}}</td></tr>
                                         @if(!empty($mprDetails->assignPerson))
                                    <tr><td>Assigned to:</td><td>{{$mprDetails->assignPerson}}</td></tr>
                                   @endif
                                        
                                       
                                        @if($mprDetails ->status ==4 )
                                            <tr><td>Reject reason:</td><td>{{$mprDetails->reject_reason}}</td></tr>
                                        @endif 
                                        
                                       
                                   
                                </tbody>
                            </table>
                        </div>
                      </div>


                </div>
                <aside class="col-md-6">
                           
                    
                    
                    <div id="panel-entries-block" class="panel panel-default open">
                      
                         <div class="panel-heading">
                         
                            @if ( in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles)   || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION', Auth::user()->roles))
                            <ul class="panel-actions list-inline pull-right">
                                <li class="dpib_crm_quote_add dib-cursor-style"><span class="panel-action-add"  data-toggle="tooltip" title="Upload a quote"><span class="fas fa-plus text-blue"></span></span></li>
                                
                            </ul>
                            @endif

                            <h3 class="panel-title">Quote list</h3>
                        </div>
                        <div id="entries-block" class="panel-collapse panel-body">
                            
                             @if( $quotes ->count() >0) 
                              <table class="table table-hovered table-bordered table-striped" id="brokenslip_entries-list" style="table-layout: fixed;">
                                <thead>
                                    <tr>
                                        <th style="width: 20%;">Filename</th>
                                        <th style="width: 10%;">Company</th>
                                        <th style="width: 8%;">Uploaded date</th>
<!--                                         <th style="width: 8%;">Policy</th>-->
                                        <th style="width: 10%;">Action</th>
                                    </tr>
                                </thead>
                                <thead>
                                       @foreach ($quotes as $quote)
                                      <tr class="datarow">
                                          <td class="nohover"><a href='{!! route("getfiledownload",[$mprDetails->customer_id,"malquote",$mprDetails->id,$quote->file_name,0]) !!} '>{{ $quote->file_name }}</a></td>
                                          <td class="nohover">{{ $quote->insurer_name }}</td>
                                          <td class="nohover">{{ date("d.m.Y h:i",strtotime($quote->created_at))  }}</td>
                                          
                                         <td class="nohover"> 
                                              <a href='{!! route("viewfile",[$mprDetails->customer_id,"mprquote",$mprDetails->id,$quote->file_name]) !!} ' target='_blank'><span class="fas fa-eye text-blue mr-right" data-toggle="tooltip" title="" data-original-title="View quotes"></span></a>
<!--                                              <a class="dpib_brokingslip_sendmail" openUrl='{!! route("sendquotespopup",[$mprDetails->customer_id,$mprDetails->id,$quote->id,"quote"]) !!}' data-title="Send quote"><span class="fas fa-envelope text-blue mr-right" data-toggle="tooltip" title="" data-original-title="Send email" ></span></a>-->
                                              <a class="dpib_brokingslip_sendmail" openUrl='{!! route("addpolicy",[$mprDetails->customer_id,$mprDetails->id,$quote->id]) !!}' data-title="Add policy" href='{!! route("addmalpracisepolicy",[$mprDetails->customer_id,$mprDetails->id,$quote->id]) !!}'><span class="fas fa-plus text-blue" data-toggle="tooltip" title="" data-original-title="Add policy" ></span></a>
                                              
                                          </td>
                                      </tr>
                                  
                                 @endforeach
                                   
                                </thead>
                            </table>
                             
                             
                             @endif
                            

                        </div>
                    </div>
                    
                    
                    
                    
                    <div id="panel-customer_comments" class="panel panel-default open"><div class="panel-heading">
                            <ul class="panel-actions list-inline pull-right">

                                <li class="dpib_comment_add" ><span class="fas fa-plus text-blue" data-toggle="tooltip" title="" data-original-title="Add Comments"></span></li>


                            </ul><h3 class="panel-title">Comments</h3></div>
                        <div id="customer_overview" class="panel-collapse panel-body fixed-table-header">
                            <table class="info-table table-striped table table-hover" width='100%'>
                                <tbody>
                                  

                                  @foreach ($commentDetails as $commentDetail)
                                    <tr>
                                      <td style='width:35%'>
                                        <span class='text-warning'> {{$commentDetail->createdBy}} </span><br/>
                                        <span  class="text-warning">{{date('m.d.Y h:i A',strtotime($commentDetail->created_at))}}</span><br />
                                       
                                      </td>
                                      <td><span ><i> {{$commentDetail->comments}}</i></span></td>
                                    </tr>
                                          
                                   @endforeach
                                                         
                                   
                                </tbody>
                            </table>
                        </div>
                      </div>

                </aside>



            </div>
        </div>
        <div id="content_document" class="tabcontent col-12"  style="display:none"  >
           
           <div class="card open">
    <div class="card-body">  
    <div class="panel-heading">
        <ul class="panel-actions list-inline pull-right">
          <li class="dpib_customer_crm_document_add"><span class="panel-action-add"  data-toggle="tooltip" title="Add a document"><span class="fas fa-plus text-blue"></span></span></li>  
        </ul> 
        <h1 class="card-title col-3">Documents<small></small></h1> 
    </div>
            <div class="table-responsive" style='width:100%;'>
                <table class="display nowrap table table-hover table-striped table-bordered dataTable dpib_customer_doc" >
                    <thead>
                        <tr>
                            <th style="width: 25%" class="nowrap">File</th>                                          
                            <th  class="nowrap" style="width: 10%">Type</th>
                            <th  class="nowrap" style="width: 10%">Uploaded By</th>
                            <th  class="nowrap" style="width: 5%">Uploaded at</th>
                            <th  class="nowrap" style="width: 5%">Comment</th>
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
        
         
        
        

        <div id="content_log" class="tabcontent col-12"  style="display:none;" >
                       <div class="card open">
    <div class="card-body">  
    <div class="panel-heading">
        <ul class="panel-actions list-inline pull-right">
          <li class="dpib_customer_crm_document_add"><span class="panel-action-add"  data-toggle="tooltip" title="Add a document"><span class="fas fa-plus text-blue"></span></span></li>  
        </ul> 
        <h1 class="card-title col-3">Log<small></small></h1> 
    </div>
            <div class="table-responsive" style='width:100%;'>
                <table class="display nowrap table table-hover table-striped table-bordered dataTable dpib_customer_log" >
                     <thead>
                            <tr>
                            <th style="width:10%" class="nowrap">Date/time</th>
                            <th style="width:10%" class="nowrap">Edited by</th>                         
                            <th  style="width:100%">Kind</th>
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
<script id='comment_add_template' type='text/template'>
        
        {{ Form::open(array('route' => array('savemalpractitionercomments',$mprDetails->customer_id,$mprDetails->id), 'name' => 'form_claimant_add','id'=>'form_claimant_add','files'=>'true' )) }}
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
                                                <input type="hidden" id="crm_request_id" name="crm_request_id" value="{{$mprDetails->id}}">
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

<script id='quote_upload_template' type='text/template'>
        
        {{ Form::open(array('route' => array('uploadmalpractitionerquote',$mprDetails->customer_id, $mprDetails->id), 'name' => 'form_quote_generation','id'=>'form_quote_generation','files'=>'true' )) }}
@csrf    
<div class="dialogform">
    <table class="insly_dialogform" id='brokenslip_creation_table'>
        <tbody>
            <tr id="field_documenttype_oid" class="field dp_main_tr">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Insurance company</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        {{ Form::select('insurance_company',  $insuranceCompany, null,array('name'=>'companyId','id' =>'insurance_company','required'=>'required','class'=>'required form-control','error-message' =>"Insurance company field is mandatory" ))}}  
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

<script id='sales_request_reason_field' type='text/template'>
        
      {{ Form::open(array('route' => array('malpractitionercrmstatusedit', $mprDetails->customer_id, $mprDetails->id), 'name' => 'form_crm_status_edit','id'=>'form_crm_status_edit','files'=>'true' )) }}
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
                                <input type="text" id="crm_comment" name="crm_comment" value="" autocomplete="off" maxlength="255" class="required" error-message="Comment field is mandtory">
                                     <input type='hidden' name='crm_status' class="crm_status" value='{{$mprDetails->status}}'/>
                            </div>
                        </td>
                    </tr>
                    
                    
                    

                </tbody></table></div>
    {{ Form::close() }}
			
</script>

<script id='sales_request_assign_template' type='text/template'>
        
        {{ Form::open(array('route' => array('assignmalpracticerequest',$mprDetails->id), 'name' => 'form_sales_request_assign','id'=>'form_sales_request_assign','files'=>'true' )) }}
        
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


@endsection
@section('customcss')
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/dist/css/pages/ribbon-page.css') }}">
<link rel="stylesheet" type="text/css" href=" {{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}"> 
<link href="{{ asset('elitedesign/assets/node_modules/multiselect/css/multi-select.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.css') }}" rel="stylesheet" type="text/css" />
 


@endsection

@section('pagescript')
  <script src="{{ asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.js') }}" type="text/javascript"></script>                                  
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

<script src="{{ asset('js/dibcustom/dib-customer-overview.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/dibcustom/dib-quote-request.js') }}" type="text/javascript"></script>
<script type="text/javascript" src="{{ asset('elitedesign/assets/node_modules/multiselect/js/jquery.multi-select.js') }}"></script>
<script src="{{ asset('js/global/datatable/moment.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/global/datatable/datetime.js') }}" type="text/javascript"></script>

<script>
      $(function(){
          

      var options = {};
      var quoteRequest = new DibQuoterequest(options);
      quoteRequest.initialSetting()


    




      //Edit document

    

    
    

    
    
    
    $(document).off('click','.dpib-status-change');
    $(document).on('click','.dpib-status-change',function(){
        
            $('.crm_status').val($(this).data('status'));
         var selectedStatus = $(this).data('status');   
         
            var arr = [ 4];   
            
       if( jQuery.inArray( $(this).data('status'), arr )  > -1   ) {
 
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
                

            if(isValid) {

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
    
    
  $(document).on('click','.dpib_customer_crm_document_add',function(){
    
        $.ajax({
            url: "{!! route('uploaddocumentform',[$mprDetails->customer_id,$mprDetails->id]) !!}",
            type: "GET"

        }).done(function (data) {
            DIB.alert(data.html, 'Add document',false, false, false,'customdocadd');            

            $("button.primary").off('click');
            $("button.primary").on('click', function (event) {
        event.preventDefault();
                if($('#document_file')[0].files.length <=0) {
                   DIB.displayErrors("File is mandatory", LOCALE.get('insly.common.whoops')); 
             
                } else if($('#document_file')[0].files.length >0) {
                  var checkFlag = FORM.validateFile($('#document_file'),128, 'Maximum file upload size 128 MB exceeded!');
        
            if($("#documenttype_oid").val()=='') {
                    DIB.displayErrors("Document type is mandatory", LOCALE.get('insly.common.whoops'));   
  
                  } else if(checkFlag) {
                   $(".preloader").show(); 
                   $("#form_document_add").submit();
                  }
                   
                } else {
                    
                }
           
                  
                
            });


        });
    
    });
    
     $(document).off('click','.dpib_document_delete');
    $(document).on('click','.dpib_document_delete',function(){
           $.ajax({
            url: "{!! route('deletemalpractitionerdoc',[$mprDetails->customer_id,$mprDetails->id]) !!}",
            headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                     },
            data :{'docId':$(this).attr('docId')}
          }).done( function (data) {
                                    if(data.success) {                                             
                                            location.reload(true);
                                     }
             });
       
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
    
      $(document).off('click','.dpib_crm_request_delete');
        $(document).on('click','.dpib_crm_request_delete',function() {
         
        var deleteUrl = $(this).attr('delete_url');
        var returnUrl = $(this).attr('return-url');
        
        $("#db_crm_endorsement_request_deletepopup").remove();
                $('body').append('<div id="db_crm_endorsement_request_deletepopup" title="Remove malpractitioner add request" style="display:none" > Do you really want to remove this request ?</div>');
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
    
    
    

    
    

          
      })          

</script>
<script>
    var crmOverview ='';
        var columnDefs = [];
         var columnDefs1 = [];
    var customerdocumentTable = '';
    var customerLogTable='';
    var customerId= {{$mprDetails->customer_id}};
   $(function() {

  var disabledOptions = [] ;
   
     
     $(".dpib-status-change").each(function()
        {
       
            if( jQuery.inArray($(this).data('status') , disabledOptions )  > -1   ) {
                  //$(this).attr('disabled','disabled');
                  //$(this).removeClass('dpib-status-change');
                  $(this).remove();
                  
            }
        });
        
        
        columnDefs.push({"name": 'filename',  "targets": 0, data: function (row, type, val, meta) {
                            var subject = row['filename'];
                            row.sortData = row['filename'];
                            var linkString = "<a href='{!! route('getfiledownload',['##CID','maldoc',0,'##FILE',0]) !!}'>"+subject+"</a>"; 
                            if(row['file_type']==1) {
                              linkString = "<a href='{!! route('getfiledownload',['##CID','malquote',0,'##FILE',0]) !!}'>"+subject+"</a>";     
                            } 
                                                        
                             var link = linkString.replace("##CID", customerId).replace("##FILE", subject);
                            row.displayData = link;
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        
                    
        columnDefs.push({"name": 'filetype',  "targets": 1,  data: function (row, type, val, meta) {
                            var subject = row['fileType'];
                            row.sortData = row['fileType'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});            
                    
        columnDefs.push({"name": 'Uploaded by',  "targets": 2, "orderable": false, data: function (row, type, val, meta) {
                            var subject = row['uploadedperson'];
                            row.sortData = row['uploadedperson'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        columnDefs.push({"name": 'Uploaded at',  "targets": 3,  data: function (row, type, val, meta) {
                            var subject = (row['uploaded_date'] !=null)? moment(row['uploaded_date']).format('DD.MM.YYYY hh:mm'):'-';
                            row.sortData = (row['uploaded_date'] !=null)?row['uploaded_date']:'-';
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        columnDefs.push({"name": 'Uploaded at',  "targets": 4,  data: function (row, type, val, meta) {
                            var subject = row['comment'];
                            row.sortData = row['comment'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
         columnDefs.push({"name": 'actions',  "targets": 5, "orderable": false, data: function (row, type, val, meta) {
                            var subject = '-';   
                            fileName = row['filename'];
                              fileExtension = fileName.substr((fileName.lastIndexOf('.') + 1));
                              var extensionArray = ['jpeg','pdf','jpg','png'];
                              var displayAction = '<a class="dpib_document_delete fas fa-times-circle text-blue mr-right dib-cursor-style" docId='+row['id']+' customerId ='+ customerId+' crmId='+row['crm_id']+' style="margin-left:10px"><span class="icon-delete" data-toggle="tooltip" title="" data-original-title="Delete document"></span></a>';                           
                            
                            if(jQuery.inArray(fileExtension.toLowerCase(), extensionArray) !== -1){
                             var folder='';
                        if(row['file_type'] ==0) {
                            folder = '';    
                            } else {
                             folder = 'Quotes/';    
                            }
        
                                 var link ='<a href="{!!  url("/")  !!}/uploads/'+customerId+'/malpractisedoc/'+folder+fileName +'" class="dib-cursor-style"  target="_blank" style="margin-left:3px"><span class="fas fa-eye text-blue mr-right" data-toggle="tooltip" title="" data-original-title="Preview file"></span></a>';
                              displayAction += link; 
                            }
                              row.displayData =displayAction; 
                            
                            
                            
                            
                            
                            
                           // row.displayData = '<a class="dpib_document_edit fas fa-edit dib-cursor-style" docId='+row['id']+' customerId ='+ customerId+' crmId='+row['crm_id']+' ><span class="icon-edit" data-toggle="tooltip" title="" data-original-title="Edit document info"></span></a>'+'<a class="dpib_document_delete fas fa-times-circle text-blue mr-right dib-cursor-style" docId='+row['id']+' customerId ='+ customerId+' crmId='+row['crm_id']+' style="margin-left:10px"><span class="icon-delete" data-toggle="tooltip" title="" data-original-title="Delete document"></span></a>';                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});           
                    
        
       
       

       
      customerdocumentTable =   $('.dpib_customer_doc').DataTable( {
                data: {!! $documentData !!},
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
                order: [[3, "desc"]],
                pageLength: 50,
                displayLength: 50,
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
     
    } );
    
    
    //LOG TABLE
    columnDefs1.push({"name": 'createdby',  "targets": 0, data: function (row, type, val, meta) {
                            var subject = (row['date'] !=null)? moment(row['date']).format('DD.MM.YYYY hh:mm'):'-';
                            row.sortData = row['date'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        columnDefs1.push({"name": "editedBy",  "targets": 1, "orderable": false,data: function (row, type, val, meta) {
                            var subject = row['updatedPerson'];
                            row.sortData = row['created_by'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        columnDefs1.push({"name": 'title',  "targets": 2, "orderable": false, data: function (row, type, val, meta) {
                            var subject = row['kind'];
                            row.sortData = row['kind'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});            
                    
        
        
             
      customerLogTable =   $('.dpib_customer_log').DataTable( {
                data: {!! $logData !!},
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
                pageLength: 50,
                displayLength: 50,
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
                dom: "Bfrtip"
     
    } ); 
 
 
 
 
 

   }); 
   
</script>

@endsection
@if (isset($requestId))
{{ Form::open(array('route' => array('editcrmrequest', $customerId,$requestId), 'name' => 'form_quote_request_edit','id'=>'form_quote_request_edit','files'=>'true' )) }}
@else
{{ Form::open(array('route' => array('savecrmrequest', $customerId), 'name' => 'form_quote_request_add','id'=>'form_quote_request_add','files'=>'true' )) }}
@endif


@csrf 
<div class="dialogform" id="fieldgroup_addperson">
    <table class="insly-form">
        <tbody>
            <tr id="field_addperson_name" class="field">
                <td class="">
                    <div class="label ">
                        <span class="text-danger icon-asterix"></span>
                        <span class="title">Customer</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        {{ Form::select('customer_select',[''=>'---- select customer ----'] + $customerDetails, isset($requestDetails->customer_id) ? $requestDetails->customer_id:$customerId,array('id' =>'customer_select','style'=>'width: 100%;','class'=>"autocomplete required select2 form-control custom-select","required" =>"required" ,"error-message"=>'Customer selection is mandatory'))}}                                                    
                    </div>
                </td>
            </tr>

            <tr id="field_addperson_name" class="field">
                <td class="">
                    <div class="label ">
                        <span class="text-danger icon-asterix"></span>
                        <span class="title">Type</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                      
                       @if (isset($requestId))
                            @php
                                $fieldArray = array('id' =>'crm_type','style'=>'width: 100%;','required'=>'required','class'=>'required form-control custom-select','error-message' =>"Type field is mandatory",'disabled' => true );
                               
                            @endphp
                        @else
                            @php
                             $fieldArray = array('id' =>'crm_type','style'=>'width: 100%;','required'=>'required','class'=>'required form-control custom-select','error-message' =>"Type field is mandatory");
                            @endphp
                       @endif

                        {{ Form::select('crm_type', array(''=>'---Not set---',1 => 'Request',3=>'Renewal'),isset($requestDetails->type) ? $requestDetails->type:1,$fieldArray)}}
                        
                        @if (isset($requestId))
                         <input type="hidden" name="hiddenType" value="{{$requestDetails->type}}" >
                        @endif

                    </div>
                </td>
            </tr> 



            <tr id="field_user" class="field hide">
                <td class="">
                    <div class="label ">
                        <span class="text-danger icon-asterix"></span>
                        <span class="title">Assign</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        {{ Form::select('user_select', [''=>'---- select user ----'] +$userDetails, isset($requestDetails->assigned_to) ? $requestDetails->assigned_to:Auth::user()->id,array('id' =>'user_select','style'=>'width: 100%;','class'=>"required","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                    </div>
                </td>
            </tr>

            <tr id="field_subject" class="field dib_task">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Subject</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <textarea class="note_add_entry full-width" name="request_subject" rows="10" wrap="soft" >{{isset($requestDetails->subject) ? $requestDetails->subject:''}}</textarea>
                    </div>
                </td>
            </tr>

            <tr id="field_attendees" class="field dib_task">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Attendees</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <textarea class="note_add_entry full-width" name="request_attendees" rows="10" wrap="soft" >{{isset($requestDetails->attendees) ? $requestDetails->attendees:''}}</textarea>
                    </div>
                </td>
            </tr>

            <tr id="field_priority" class="field" style="display:none">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Priority</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        {{ Form::select('crm_priority', array(1 => 'Low',2 => 'Medium',3=>'High'), isset($requestDetails->priority) ? $requestDetails->priority:0,array('id' =>'crm_priority','required'=>'required','class'=>'required','error-message' =>"Gender field is mandatory" ))}}
                    </div>
                </td>
            </tr>
            <tr id="field_location" class="field dib_task">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Location</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <textarea class="note_add_entry full-width" name="request_location" rows="10" wrap="soft" >{{isset($requestDetails->location) ? $requestDetails->location:''}}</textarea>
                    </div>
                </td>
            </tr>



            @if (isset($requestId))

            <tr id="field_status" class="field dib_task">
                <td class="">
                    <div class="label "> 
                        <span class="text-danger "></span>
                        <span class="title">Status</span>
                    </div>
                </td>
                <td>
                    <div class="element">

                        {{ Form::select('request_status_task', array('0' => 'Open','1' => 'Underprocess', '9' =>'Completed'), isset($requestDetails->status) ? $requestDetails->status:0,array('id' =>'request_status_task','style'=>'width: 100%;','required'=>'required','class'=>'required request_status','error-message' =>"Gender field is mandatory" ))}}

                    </div>
                </td>
            </tr> 
            
             <tr id="field_status" class="field dib_request">
                <td class="">
                    <div class="label ">                        
                        <span class="title">Status</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                         @if (isset($requestId))
                        {{ Form::select('request_status_request', array('0' => 'Open','1' => 'Underprocess','2'=>'Technical review','3'=>'Approved submissions','4' =>'Quote uploaded','5' =>'Revise quotation', '6' =>'Request policy', '7' =>'Policy uploaded', '8' =>'Reject', '9' =>'Completed','10' =>'Lost','11'=>'Pending with sales','12'=>'Pending with client'), isset($requestDetails->status) ? $requestDetails->status:0,array('id' =>'request_status_request','required'=>'required','style'=>'width: 100%;','class'=>'required request_status','error-message' =>"Gender field is mandatory" ,'disabled' => true))}}
                        @else
                         {{ Form::select('request_status_request', array('0' => 'Open','1' => 'Underprocess','2'=>'Technical review','3'=>'Approved submissions','4' =>'Quote uploaded','5' =>'Revise quotation', '6' =>'Request policy', '7' =>'Policy uploaded', '8' =>'Reject', '9' =>'Completed','10' =>'Lost','11'=>'Pending with sales','12'=>'Pending with client'), isset($requestDetails->status) ? $requestDetails->status:0,array('id' =>'request_status_request','required'=>'required','style'=>'width: 100%;','class'=>'required request_status','error-message' =>"Gender field is mandatory" ))}}
                        @endif
                    </div>
                </td>
            </tr> 
            
            <tr id="field_status" class="field dpib_reject_reason" style="display:none">
                <td class="">
                    <div class="label ">
                        <span class="text-danger icon-asterix"></span>
                        <span class="title">Reason</span>
                    </div>
                </td>
                <td>
                    <div class="element">

                     <textarea class="note_add_entry" name="reject_reason" rows="10" wrap="soft" >{{isset($requestDetails->reject_reason) ? $requestDetails->reject_reason:''}}</textarea>   

                    </div>
                </td>
            </tr> 
            
            <tr id="field_status" class="field dpib_comment_reason" style="display:none">
                <td class="">
                    <div class="label ">
                        <span class="text-danger icon-asterix"></span>
                        <span class="title">Comment</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <textarea class="note_add_entry" name="close_comment" rows="10" wrap="soft" >{{isset($requestDetails->comments) ? $requestDetails->comments:''}}</textarea>
                        

                    </div>
                </td>
            </tr> 
            
            <tr id="field_status" class="field dpib_revise_reason" style="display:none">
                <td class="">
                    <div class="label ">
                        <span class="text-danger icon-asterix"></span>
                        <span class="title">Revise reason</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <textarea class="note_add_entry" name="revise_comment" rows="10" wrap="soft" >{{isset($requestDetails->revise_reason) ? $requestDetails->revise_reason:''}}</textarea>
                        

                    </div>
                </td>
            </tr>
            
            
            @endif
          <tr id="field_customer_gender" class="field customertype" >
                                        <td class="">
                                            <div class="label">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Sale person</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                @php
                                                $selected = [];
                                                @endphp
                                                @if(isset($requestsaleperson))
                                                @php
                                                $selected = $requestsaleperson;
                                                @endphp 
                                                @elseif(isset($selectedcustomer->sales_person) )
                                                @php
                                                $selected[] = $selectedcustomer->sales_person ;
                                                @endphp                                                            
                                                @endif

                                                {{ Form::select('customer_sales_person', $salesperson, $selected,array('id' =>'customer_sales_person','name'=>'customer_sales_person[]','required'=>'required','class'=>'required form-control select','error-message' =>"Sales person field is mandatory",'multiple'=>'multiple' ,'data-max-options'=>3 ))}}




                                            </div>
                                        </td>
                                    </tr>
                                    
                                    
                                           <tr id="field_customer_gender" class="field customertype" >
                                        <td class="">
                                            <div class="label">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Assigned by</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                @php
                                                    $selected = '';
                                                    $requiredclass='';
                                                @endphp
                                                @if(isset($requestDetails->assigned_by))
                                                    @php
                                                        $selected = $requestDetails->assigned_by;
                                                    @endphp 
                                                @elseif(isset($selectedcustomer->customer_assignedby ) )
                                                    @php
                                                        $selected = $selectedcustomer->customer_assignedby  ;
                                                    @endphp                                                       
                                                @endif
                                                
                                             
                                                @if(isset($selectedcustomer->channel ) && $selectedcustomer->channel=='direct')
                                                  @php  
                                                    $requiredclass=' required';
                                                  @endphp
                                                @endif
                                                
                                                
                                                
                                                {{ Form::select('customer_sales_assign', ['' =>'----Not Select----']+$assignedby, $selected,array('id' =>'customer_sales_assignby','name'=>'customer_sales_assignby','required'=>'required','class'=>'form-control select'.$requiredclass,'error-message' =>"Assigned by field is mandatory"))}}




                                            </div>
                                        </td>
                                    </tr>
                                        
                       <tr id="field_bor_type" class="field dib_request">
                                        <td class="">
                                            <div class="label ">                        
                                                <span class="title">BOR type</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                @if (isset($requestId))
                                                {{ Form::select('request_bor_type', array('Open' => 'Open','Restricted' => 'Restricted'), isset($requestDetails->bor_status) ? $requestDetails->bor_status:'Open',array('id' =>'request_bor_type','required'=>'required','style'=>'width: 100%;','class'=>'form-control custom-select','error-message' =>"BOR type is mandatory" ))}}
                                                @else
                                                {{ Form::select('request_bor_type', array('Open' => 'Open','Restricted' => 'Restricted'), isset($requestDetails->bor_status) ? $requestDetails->bor_status:'Open',array('id' =>'request_bor_type','required'=>'required','style'=>'width: 100%;','class'=>'form-control custom-select','error-message' =>"BOR type is mandatory" ))}}
                                                @endif
                                            </div>
                                        </td>
                                    </tr> 
                                    
                                              <tr id="field_timed_bor" class="field dib_request">
                                        <td class="">
                                            <div class="label ">                        
                                                <span class="title">Timed BOR</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                @if (isset($requestId))
                                                {{ Form::select('request_timed_bor', array('0' => 'No','1' => 'Yes'), isset($requestDetails->time_flag) ? $requestDetails->time_flag:0,array('id' =>'request_timed_bor','style'=>'width: 100%;','class'=>'form-control custom-select'))}}
                                                @else
                                                {{ Form::select('request_timed_bor', array('0' => 'No','1' => 'Yes'), isset($requestDetails->time_flag) ? $requestDetails->time_flag:0,array('id' =>'request_timed_bor','style'=>'width: 100%;','class'=>'form-control custom-select' ))}}
                                                @endif
                                            </div>
                                        </td>
                                    </tr> 
            
               <tr id="field_request_lob" class="field dib_request customertype">
                <td class="">
                    <div class="label">
                        <span class="text-danger"></span>
                        <span class="title">Line of business</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        
                        @if (isset($requestId))
                                                @php
                                                $fieldArray = array('id' =>'crm_lob_type','style'=>'width: 100%;','required'=>'required','class'=>'required form-control custom-select','error-message' =>"Type field is mandatory",'disabled' => false );

                                                @endphp
                                                @else
                                                @php
                                                $fieldArray = array('id' =>'crm_lob_type','style'=>'width: 100%;','required'=>'required','class'=>'required form-control custom-select','error-message' =>"Type field is mandatory");
                                                @endphp
                                                @endif

                                                {{ Form::select('crm_lob_type', array(1 => 'General',2=>'Medical',3=>'Motor',4=>'Life'),isset($requestDetails->crm_line_of_business) ? $requestDetails->crm_line_of_business:1,$fieldArray)}}

                                          

                        
                        
                        
                        
                    </div>
                </td>
            </tr> 
            
             <tr id="field_request_lob" class="field dib_request customertype">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Product</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        {{ Form::select('request_lineof_business', ['' =>'----Not Select----']+$lineofbusiness[1], isset($requestDetails->lineofbusiness) ? $requestDetails->lineofbusiness:'',array('id' =>'request_lineof_business','required'=>'required','style'=>'width: 100%;','class'=>'request_lineof_business required form-control custom-select','error-message' =>"Product field is mandatory" ))}}
                    </div>
                </td>
            </tr> 
            
            
            
            
               <tr id="field_dib_old_policies" class="field dib_old_policies" style='display:none'>
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Active policies</span>
                    </div>
                </td>
                <td>
                    <div class="element" >
                         {{ Form::select('activePolicyList', ['' =>'----Not Select----'], '',array('id' =>'activePolicyList','required'=>'required','style'=>'width: 100%;','class'=>'request_lineof_business required form-control custom-select','error-message' =>"Policy  field is mandatory" ))}}
                    </div>
                </td>
            </tr>
             @if (!isset($requestId))  
                  <tr id="field_request_description" class="field dib_request ">
                                        <td class="">
                                            <div class="label">
                                                <span class="text-danger "></span>
                                                <span class="title">Insurer</span>
                                            </div>
                                        </td>
                                        <td class='form-group form-check'> 
                                            <div class="element row">
            
                                                @foreach($insurer as  $key =>$inscompany)
                                                <div class='col-md-3' id='insurer_check'> 
                                                  <input type="checkbox" class="form-check-input" id="ins_{{$key}}" name='request_insurer[]' value='{{$inscompany->id}}' />
                                                    <label class="form-check-label" for="ins_{{$key}}">{{$inscompany->insurer_name}}</label>
                                                    
                                                </div>
                                                @endforeach
                                                

                                            </div>
                                        </td>
                                    </tr> 
            
            
            @endif
            
               
                
              <tr id="field_request_description" class="field dib_request">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Expected premium</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input class="form-control required" id="request_premium" name="request_premium"  error-message ="Expected premium is mandatory and value should be greater than 0" value='{{ isset($requestDetails->expect_premium) ? $requestDetails ->expect_premium:""}}' required>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                     <tr id="field_request_description" class="field dib_request">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">No of objects</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input class="form-control required" id="request_no_of_object" name="request_no_of_object" error-message ="Object count is mandatory and value should be greater than 0" value='{{isset($requestDetails->no_of_objects) ? $requestDetails->no_of_objects:""}}' required>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                   <tr id="field_request_policy_expire" class="field dib_request" >
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Policy expiry date</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input type="date" class="note_add_entry full-width form-control" name="request_policy_expiry" id="request_policy_expiry" value="{{(isset($requestDetails->policy_expiry_date) && $requestDetails->policy_expiry_date !='' && $requestDetails->policy_expiry_date !='1970-01-01')  ?  date('Y-m-d',strtotime($requestDetails->policy_expiry_date)): '' }}" >
                                            </div>
                                        </td>
                                    </tr>  
                
                
                
                
                
                @if (isset($requestId)) 
                
             <tr id="field_request_lob" class="field dib_request customertype">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Notification start date</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <div> <input type="date" id="notification_start_date" name="notification_start_date" value="{{isset($requestDetails->notification_start_date) ? date('Y-m-d',strtotime($requestDetails->notification_start_date)): date('Y-m-d') }}" maxlength="10" autocomplete="off" class="form-control required" style="margin-right: 0px !important" onchange="FORM.checkPastDate('#notification_start_date');"><div style="float: right; width: 40%; padding-left: 10px; padding-top: 9px; overflow: hidden"><div id="policy_date_issue_comment"></div></div></div>
                    </div>
                </td>
            </tr>  
            @endif
            
            

            <tr id="field_request_description" class="field dib_request">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Description</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <textarea class="note_add_entry full-width" name="request_description" rows="10" wrap="soft" >{{isset($requestDetails->description) ? $requestDetails->description:''}}</textarea>
                    </div>
                </td>
            </tr>


            <tr id="field_reminder" class="field dib_task">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Reminder </span>
                    </div>
                </td>
                <td>


                    <div class="element">
                         <input type="hidden" name="prop_reminder" value="{{(isset($requestDetails->reminder) && $requestDetails->reminder !=null) ? $requestDetails->reminder:0}}">
                        <label class="label-without-margins" style="cursor: pointer; color: rgb(87, 87, 87);">
                            <input type="checkbox" id="prop_reminder" name="prop_reminder" value="{{(isset($requestDetails->reminder) && $requestDetails->reminder !=null) ? $requestDetails->reminder:0}}">
                            <span class="{{(isset($requestDetails->reminder) && $requestDetails->reminder==1) ? 'icon-check-empty icon-check':'icon-check-empty'}} "></span>
                            yes
                        </label>
                    </div>


                </td>
            </tr>
            <tr id="field_repeat" class="field dib_task">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Repeat </span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <input type="hidden" name="prop_repeat_flag" value="{{(isset($requestDetails->repeat_flag) && $requestDetails->repeat_flag !=null) ? $requestDetails->repeat_flag:0}}">
                        <label class="label-without-margins" style="cursor: pointer; color: rgb(87, 87, 87);width:auto">
                            <input type="checkbox" id="prop_repeat_flag" name="prop_repeat_flag" value="{{(isset($requestDetails->repeat_flag) && $requestDetails->repeat_flag !=null) ? $requestDetails->repeat_flag:0}}">
                            <span class="{{isset($requestDetails->repeat_flag) && $requestDetails->repeat_flag !=null ? 'icon-check-empty icon-check':'icon-check-empty'}}"></span>
                            yes
                        </label>
                        <input type="text" id="prop_repeat_date" name="prop_repeat_date" value="{{ isset($requestDetails->repeat_date)  ? date('d.m.Y',strtotime($requestDetails->repeat_date)):''}}" maxlength="10" autocomplete="off" class="datefield" style="margin-right: 0px !important">
                    </div>


                </td>
            </tr>
            @if (!isset($requestId))
                 <tr id="field_document_file_1" class="field non-general">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">CR document</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="cr_file" class="required form-control" name="cr_file" data-toggle="tooltip" data-html="true"  data-placement="top" data-title="" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required" error-message="CR document is mandatory" novalidate>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="field_document_file_2" class="field non-general">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">BOR document</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="bor_file" class="required form-control" name="bor_file" data-toggle="tooltip" data-html="true"  data-placement="top" data-title="" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required" error-message="BOR document is mandatory" novalidate>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="field_document_file_3" class="non-general">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">National Address document</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="nationaladdress_file" class="required form-control" name="nationaladdress_file" data-toggle="tooltip" data-html="true"  data-placement="top" data-title="" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required" error-message="National address document is mandatory" novalidate>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="field_document_file_4" class="field non-general">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Loss ratio document</span></div></td>
                                        <td class='form-group'>
                                            <div class="element row">
                                                <div class="col-md-5" style="padding-left:0px">
                                                    <input type="file" id="lossratio_file" class="required form-control"  name="lossratio_file" data-toggle="tooltip" data-html="true"  data-placement="top" data-title="" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required" error-message="Loss ratio document is mandatory" novalidate>
                                                </div>
                                                 <div class='col-md-3' id='div_lossratio_check' style='margin-left:14px'> 
                                                  <input type="checkbox" class="form-check-input file_check" id="loss_ratio_check" name='loss_ratio_check' value='1' style="height:25px"/>
                                                    <label class="form-check-label" for="loss_ratio_check">Collect from insurer</label>
                                                    
                                                    
                                                </div>
                                                
                                            </div>
                                        
                                        </td>
                                    </tr>
                                    <tr id="field_document_file_5" class="field non-general">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span>
                                                <span class="title hide obj_medical" id='obj_medical'>Member List</span>
                                                <span class="title hide obj_motor" id='obj_motor'>Vehicle List</span>
                                           
                                            
                                            </div></td>
                                        <td class='form-group'> 
                                            <div class="element row">
                                                <div class="col-md-5" style="padding-left:0px">
                                                    <input type="file" id="employee_file"  class="required form-control"  name="employee_file" data-toggle="tooltip" data-html="true"  data-placement="top" data-title="" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required" error-message="Member/Vehicle List document is mandatory" novalidate>
                                                </div>
                                                
                                                    <div  class='col-md-3' id='div_memberlist_check' style='margin-left:14px'>
                                                    <input type="checkbox" class="form-check-input file_check" id="memberlist_ratio_check" name='memberlist_ratio_check' value='1' style="height:25px"/>
                                                    <label class="form-check-label" for="loss_ratio_check">Collect from insurer</label>
                                                    
                                                    
                                                </div>
                                            </div>
                                              
                                        </td>
                                    </tr>
                                   
                                    <tr id="field_document_file_7" class="field general">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">File</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="document_file" class="required form-control" name="document_file[]" data-toggle="tooltip" data-html="true"  data-placement="top" data-title="" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required" error-message="File field is mandatory" novalidate>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

@endif


        </tbody>
    </table>
</div>
{{ Form::close() }}  


<script id='lob_template' type='text/template'>
         <option value=''>--Select--</option>
  <%   var selectedProduct = {{ (isset($requestDetails->crm_product) && $requestDetails->crm_product !='')? $requestDetails->crm_product: 0 }} ; %>
    <% _.each( lob, function( name,key ){ 
         if(key ==selectedProduct) {       
                %>
    <option value=<%- key %> selected><%- name %></option>
    <% } else { %>
        
           <option value=<%- key %>><%- name %></option>
      <%  }  }); %>
    

</script>
<script id='channel_template' type='text/template'>
    <option value=''>--Select--</option>
    
    <% _.each( channelPerson, function( name,key ){ %>
    <option value=<%- key %>><%- name %></option>
          <% }); %>


</script>

<script id='active_policy_template' type='text/template'>
    <option value=''>--Select--</option>
    <%   var selectedPolicy = {{ isset($requestDetails->renewal_policy_id)? $requestDetails->renewal_policy_id:0 }} ;

        _.each( activepolicies, function( name,policy ){ 
         if(policy == selectedPolicy) {  %>      
            
            <option value=<%- policy %> selected><%- name %></option>
        <% } else { %>
        
       <option value=<%- policy %>><%- name %></option> 
      <%  }  
          }); %>
    

</script>

<script>
 var lobdata   = @json($lineofbusiness); 
   var saleperson =  @json($salesperson);
    var policyInsurer = {};
   var policyExpire ={};
   var policysaleperson = {};
   var policyobjectCount = {};
   var policyPremiumCount = {};
   
$(function(){
    
    $('#customer_sales_person').selectpicker();
    $('#submit_save').click(function(e) {
                $('#submit_save').attr('disabled',true);

    
         var isValid = true;
         var errorMessage = "";
                var i=0;
                   if( $("#customer_select").val()=='' ) { 
                    isValid = false;
                    $(".customer_name").parent('.element').addClass('has-danger');
                    errorMessage += "<b>Customer field is mandatory</b><br/>";
                    
                }
                
                
                $(".required:visible").not('.show-tick').each(function(){                
               
                  if($(this).val()=='') {
                    isValid = false; 
                    $(this).addClass('form-control-danger');
                    $(this).parents('.element').addClass('has-danger')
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
                $('#submit_save').hide();
                $("#form_quote_request_add").submit();
            } else {
              DIB.alert(errorMessage,'Error!!!!'); 
              $('#submit_save').attr('disabled',false);
            }
    });
    
    

        
                $(document).on('change', '#crm_type', function () {
     $(".dib_task").hide();
      $("#field_dib_old_policies").hide();
      $('#request_lineof_business').trigger('change');
     
     $(".dib_request").hide();
            $("#field_request_policy_expire").show();
            if ($(this).val() == 0) {
         $(".dib_task").show();
                $("#field_request_policy_expire").hide();
            } else if($(this).val() == 3) {
         $(".dib_request").show(); 
              //dib_old_policies
              $("#field_dib_old_policies").show();
              $("#field_request_policy_expire").show();
              
            } else {
                $(".dib_request").show();
                $("#field_request_policy_expire").show();
       }
       
    });  
        
    $('#crm_type').trigger('change');
    
        $(document).off('change', '#request_lineof_business');
       

 $(document).off('change', '#request_lineof_business');
        $(document).on('change', '#request_lineof_business', function () {




            if ($(this).val() != '' && $('#customer_id').val() != '' && $("#crm_type").val() == 3) {

                var urlString = "{!! route('getCustomerpolicy','##CID') !!}";
                var plink = urlString.replace("##CID", $('#customer_select').val());
                $.ajax({
                    url: plink,
                    type: "GET",
                    data: {'lob': $("#request_lineof_business").val()}
                }).done(function (data) {

                    if (_.size(data.options) > 0) {
                         policyInsurer =  data.policyinsurer;
                         policyExpire = data.policyexpiry;
                         policysaleperson = data.saleperson;
                          policyobjectCount = data.noOfObject
                          policyPremiumCount = data.grossPremium;
                            var template = _.template($("#active_policy_template").html());

                    var data = {'activepolicies': data.options};
                      
                    
                    var result = template(data);
                    $("#activePolicyList").html(result);
                    $("#field_dib_old_policies").show();
                    $("#activePolicyList").prop('required', true);
                    
                    
                    } else {
                        $("#field_dib_old_policies").hide();
                        $("#activePolicyList").prop('required', false);
                    }

                

                });
            } else {
                $("#activePolicyList").prop('required', false);
            }
            
         

        });








  
        $(document).off('change', '#customer_select');
        $(document).on('change', '#customer_select', function () {
        $('#request_lineof_business').trigger('change');  
      });
      
        
        <!--        LOB CHANGES-->
         $(document).off('change', '#crm_lob_type');
        $(document).on('change', '#crm_lob_type', function () {
     
        var template = _.template($("#lob_template").html());      
            var data = {'lob':lobdata[$('#crm_lob_type').val()]};
           var result = template(data);
           $(".non-general").hide();
           $(".general").hide();
          $("#request_lineof_business").html(result);
          $("#request_lineof_business").trigger('change');
          $(".obj_medical").hide();
          $(".obj_motor").hide();
          $(".obj_object").hide();
          
          if($(this).val() == 2) {
            $(".obj_medical").show();
            $(".non-general").show();
            $(".obj_object").hide();
          } else if($(this).val() == 3) {
            $(".obj_motor").show();
            $(".non-general").show();
            $(".obj_object").hide();
          } else {
            $(".obj_medical").hide();
            $(".obj_motor").hide();
            $(".obj_object").show();
            $(".general").show();
          }
          
          
        });
    
        
        $(document).off('change', '#crm_sales_type');
        $(document).on('change', '#crm_sales_type', function () {
                
        var template = _.template($("#channel_template").html());
    
        var data = {'channelPerson':saleperson[$('#crm_sales_type').val()]};
         
        var result = template(data);
         $("#customer_sales_person").html(result);
});


     $(document).off('change', '#activePolicyList');
        $(document).on('change', '#activePolicyList', function () {
     
        if($('#activePolicyList').val() !='') {
           var selectInsurer =policyInsurer[$('#activePolicyList').val()]            
           $('#insurer_check input[type=checkbox][value="'+selectInsurer+'"]').prop('checked', true);
           $("#request_policy_expiry").val(policyExpire[$('#activePolicyList').val()]);            
            $("#customer_sales_person").val(policysaleperson[$('#activePolicyList').val()]);
            $("#request_no_of_object").val(policyobjectCount[$('#activePolicyList').val()]);
             $("#request_premium").val(policyPremiumCount[$('#activePolicyList').val()]);
             $('#customer_sales_person').selectpicker('destroy');
              $('#customer_sales_person').selectpicker();
          
        }
            
       });



       $("#crm_lob_type").trigger('change');
        $("#request_lineof_business").trigger('change');
        
        setTimeout(function(){$("#activePolicyList").trigger('change');},500);
       
        
       $('#customer_sales_person').on('changed.bs.select', function (e, clickedIndex, newValue, oldValue) {
            // Access selected value
            var selectedValue = $(this).val();

            if($.inArray( '46', selectedValue ) != -1){
               $("#customer_sales_assignby").removeClass('show-tick');  
            } else {
                $("#customer_sales_assignby").addClass('show-tick');
            }
    
  });
 
    
    
    
    
    });
  
</script>

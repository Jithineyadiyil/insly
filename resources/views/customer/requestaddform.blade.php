
@extends('layouts.elite_fullwidth',['sidemenustatus' => array(),'countDetails'=>array(),'notificationCount'=>array() ] )



@section('content')

<div class="row col-12 dpib-custom-form">

    @section('headtitle')
    @if($selectedcustomer)
    <a href='{{ route('customeroverview',$selectedcustomer->id)}}'>{{$selectedcustomer->name}}</a>

    <i class="fas fa-angle-double-right"></i>@endif<span class='text-blue' style='font-size:25px'>
        New request </span>
    @endsection


    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="insly-form">
                    @if (isset($requestId))
                    {{ Form::open(array('route' => array('editcrmrequest', $customerId,$requestId), 'name' => 'form_quote_request_add','id'=>'form_quote_request_add','files'=>'true' )) }}
                    @else
                    {{ Form::open(array('route' => array('savecrmrequest', $customerId), 'name' => 'form_quote_request_add','id'=>'form_quote_request_add','files'=>'true' )) }}
                    @endif


                    @csrf  
                    <div class="panel panel-default panel-dark">

                        <div class="panel-body" id="fieldgroup_customer">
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
                                                @php
                                $disabled = ''
                                @endphp
                                @if ($customerId > 0 )
                                @php
                                $disabled ='disabled=disabled';
                                @endphp

                                @endif
                                
                                @if ($customerId > 0 )
                                                    <input type="text" id="customer_name" class='form-control customer_name required' name="customer_name" required value="{{ isset($selectedcustomer) ? $selectedcustomer->name : '' }}"  {{$disabled}}  error-message="Please select valid customer">
                                                    <input type="hidden" name="customer_select" id="customer_id" value="{{ $customerId }}"  required/>
                                                    @else
                                                    
                                                    <input type="text" id="customer_name" class='form-control customer_name' error-message="Please select valid customer" name="customer_name" value=""  placeholder="Type and search" class='required' required>
                                                    <input type="hidden" name="customer_select" class="required" id="customer_id" value=""  error-message="Please select valid customer"/>
                                                    
                                                    @endif  
                                                
                                                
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

                                                {{ Form::select('crm_type', array(1 => 'New sale',3=>'Renewal'),isset($requestDetails->type) ? $requestDetails->type:"1",$fieldArray)}}

                                                @if (isset($requestId))
                                                <input type="hidden" name="hiddenType" value="{{$requestDetails->type}}" >
                                                @endif

                                            </div>
                                        </td>
                                    </tr> 
                                    
                                    <tr id="field_addperson_name" class="field">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Line of business</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                
                                                

                                                @if (isset($requestId))
                                                @php
                                                $fieldArray = array('id' =>'crm_lob_type','style'=>'width: 100%;','required'=>'required','class'=>'required form-control custom-select','error-message' =>"Type field is mandatory",'disabled' => true );

                                                @endphp
                                                @else
                                                @php
                                                $fieldArray = array('id' =>'crm_lob_type','style'=>'width: 100%;','required'=>'required','class'=>'required form-control custom-select','error-message' =>"Type field is mandatory");
                                                @endphp
                                                @endif

                                                {{ Form::select('crm_lob_type', array(1 => 'General',2=>'Medical',3=>'Motor',4=>'Life'),isset($requestDetails->type) ? $requestDetails->type:"1",$fieldArray)}}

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

                                    <tr id="field_request_description" class="field dib_request">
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

                                    

                                    
                                    
                                    
                                    
                                    <tr id="field_dib_old_policies" class="field dib_old_policies">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Active policies</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element" >
                                                {{ Form::select('activePolicyList', ['' =>'----Not Select----'], '',array('id' =>'activePolicyList','style'=>'width: 100%;','class'=>'request_lineof_business required form-control custom-select','error-message' =>"Policy field is mandatory" ))}}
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



                                    <tr id="field_customer_saleperson" class="field customertype" >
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
                                                $selected[] = $requestsaleperson;
                                                @endphp 
                                                @elseif(isset($selectedcustomer->sales_person) )
                                                @php
                                                $selected[] = $selectedcustomer->sales_person ;
                                                @endphp                                                            
                                                @endif

                                                {{ Form::select('customer_sales_person', $salesperson, $selected,array('id' =>'customer_sales_person','name'=>'customer_sales_person[]','required'=>'required','class'=>'required form-control select','error-message' =>"Sales person field is mandatory",'multiple'=>'multiple' ,'data-max-options'=>3))}}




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
                                                @elseif(isset($selectedcustomer->customer_assignedby) &&  $selectedcustomer->customer_assignedby !='')
                                                    @php
                                                        $selected = $selectedcustomer->customer_assignedby ;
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
                                    
                                    
                                    
                                <tr id="field_request_description" class="field dib_request" >
                                        <td class="">
                                            <div class="label">
                                                <span class="text-danger "></span>
                                                <span class="title">Insurer</span>
                                            </div>
                                        </td>
                                        <td class='form-group form-check'> 
                                            <div class="element row" style='border: 1px solid #e9ecef;margin-left:-19px;padding:0px;border-top-left-radius:6px;border-bottom-left-radius:6px;'>
                                                <!-- <div class='col-md-12' id='insurer_check' style='margin-left:14px'> 
                                                  <input type="checkbox" class="form-check-input" id="ins_all" name='allinsurer' value='all' />
                                                  <label class="form-check-label text-blue" for="ins_all"><b><i>Select all</i></b></label>
                                                    
                                                    
                                                </div> -->
                                                
                                                @foreach($insurer as  $key =>$inscompany)
                                                <div class='col-md-3' id='insurer_check' style='margin-left:14px'> 
                                                  <input type="checkbox" class="form-check-input" id="ins_{{$key}}" name='request_insurer[]' value='{{$inscompany->id}}' />
                                                    <label class="form-check-label" for="ins_{{$key}}">{{$inscompany->insurer_name}}</label>
                                                    
                                                    
                                                </div>
                                                @endforeach
                                                

                                            </div>
                                        </td>
                                    </tr> 
                                     <tr id="field_request_description" class="field dib_request">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title" data-toggle="tooltip" data-placement="top" title="Premium value should be  digits">Expected premium</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input class="form-control required" data-toggle="tooltip" data-placement="top" title="Premium value should be  digits"   error-message="Expected premium field is mandatory"  id="request_premium" name="request_premium" value='' required>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                     <tr id="field_request_description" class="field dib_request">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title hide obj_medical" id='obj_medical'>No of members</span>
                                                <span class="title hide obj_motor" id='obj_motor'>No of vehicles</span>
                                                <span class="title obj_object" id='obj_object'>No of objects</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input type="number" min='0' class="form-control required" name="request_no_of_object" id="request_no_of_object"  error-message="No of members/vehicle/object field is mandatory" value='0' required>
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
                                                <input type="date" class="note_add_entry full-width form-control" name="request_policy_expiry" id="request_policy_expiry" value='' >
                                            </div>
                                        </td>
                                    </tr>
                                    

                                    <tr id="field_request_description" class="field dib_request">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Description/Notes</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <textarea class="note_add_entry full-width form-control" data-toggle="tooltip" data-placement="top"  name="request_description" rows="10" wrap="soft" >{{isset($requestDetails->description) ? $requestDetails->description:''}}</textarea>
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
                                    
                                    <tr id="field_document_file" class="field non-general">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">CR document</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="cr_file" class="required form-control" name="cr_file" data-toggle="tooltip" data-html="true"  data-placement="top" data-title="" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required" error-message="CR document is mandatory" novalidate>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="field_document_file" class="field non-general">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">BOR document</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="bor_file" class="required form-control" name="bor_file" data-toggle="tooltip" data-html="true"  data-placement="top" data-title="" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required" error-message="BOR document is mandatory" novalidate>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="field_document_file" class="field non-general">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">National Address document</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="nationaladdress_file" class="required form-control" name="nationaladdress_file" data-toggle="tooltip" data-html="true"  data-placement="top" data-title="" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required" error-message="National address document is mandatory" novalidate>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="field_document_file" class="field non-general">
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
                                    <tr id="field_document_file" class="field non-general">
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
                                    
                                    

       
                                    <tr id="field_document_file" class="field general">
                                        <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">File</span></div></td>
                                        <td>
                                            <div class="element">
                                                <div>
                                                    <input type="file" id="document_file" class="required form-control" name="document_file[]" data-toggle="tooltip" data-html="true"  data-placement="top" data-title="" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required="required" error-message="File field is mandatory" novalidate>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <div class="buttonbar pull-right">
                            <div class="submit"><button type="submit" id="submit_save" name="submit_save" class="btn waves-effect waves-light btn-rounded btn-success">{{ isset($customers->customerName) ? 'Edit' : 'Create' }}</button><button type="button" id="submit_cancel" class="btn waves-effect waves-light btn-rounded btn-danger" name="submit_cancel" onclick="FORM.cancel()">Cancel</button></div>
                        </div>
                    </div>   

                    {{ Form::close() }}     





                </div>
            </div></div></div></div>

<script id='active_policy_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( activepolicies, function( name,key ){ %>
    <option value=<%- key %>><%- name %></option>
    <% }); %>
    

</script>
<script id='lob_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( lob, function( name,key ){ %>
    <option value=<%- key %>><%- name %></option>
    <% }); %>
    

</script>
<script id='channel_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( channelPerson, function( name,key ){ %>
    <option value=<%- key %>><%- name %></option>
    <% }); %>
    

</script>
@endsection


@section('customcss')
 <link href="{{asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.css')}}" rel="stylesheet" type="text/css"/>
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
<script src="{{asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.js')}}" type="text/javascript"></script>
<script  src="{{asset('elitedesign/assets/node_modules/multiselect/js/jquery.multi-select.js')}}" type="text/javascript"></script>
<script>
   var lobdata   = @json($lineofbusiness); 
   var saleperson =  @json($salesperson);
   var policyInsurer = {};
   var policyExpire ={};
   var policysaleperson = {};
   var policyobjectCount = {};
   var policyPremiumCount = {};
    $(function () {
        //Document upload initialization

$('#customer_sales_person').selectpicker();
//$("#customer_sales_person").val([88,115,117]).trigger('change');

  $('#submit_save').click(function(e) {
    $('#submit_save').attr('disabled',true);

    
         var isValid = true;
         var errorMessage = "";
                var i=0;
                   if( $("#customer_id").val()=='' ) { 
                    isValid = false;
                    $(".customer_name").parent('.element').addClass('has-danger');
                    errorMessage += "<b>Customer field is mandatory</b><br/>";
                    
                }
                
                
                $(".required:visible").not('.show-tick').each(function(){                
               
                  if($(this).val()=='' ) {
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


        $(document).off('change', '#crm_type');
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
        
        $(document).off('change', '.file_check');
        $(document).on('change', '.file_check', function () {
            if($(this).prop('checked') == true){
             $(this).parents(".element").find(".form-control").removeClass('required');
             $(this).parents(".element").removeClass('has-danger');
            } else {
              $(this).parents(".element").find(".form-control").addClass('required');
              $(this).parents(".element").addClass('has-danger');
            }

        });
        
        
        
        
        
        $('#crm_type').trigger('change');
        
        


        $(document).off('change', '#request_lineof_business');
        $(document).on('change', '#request_lineof_business', function () {

            if($(this).val() == 22) {
                $(".file_check").trigger('click');
            } else {
               let _that = $(this);
               //uncheck all the file upload related check box 
            $(".file_check").each(function(e){
                   
                 if($(this).prop("checked")) {
                   $(this).prop('checked', false);  
                     
                 } 
               })  
            }


            if ($(this).val() != '' && $('#customer_id').val() != '' && $("#crm_type").val() == 3) {

                var urlString = "{!! route('getCustomerpolicy','##CID') !!}";
                var plink = urlString.replace("##CID", $('#customer_id').val());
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
            var newTitle = changeTooltipTitle($("#request_lineof_business").val());

             
            $("#document_file").attr('data-title',newTitle);
             
            $("#document_file").tooltip('dispose').data('title',newTitle).tooltip();
         

        });

        $(document).off('change', '#customer_select');
        $(document).on('change', '#customer_select', function () {
            //$('#request_lineof_business').trigger('change');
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
        
<!--      SALES CHANNEL CHANGE  -->
        
<!--        $(document).off('change', '#crm_sales_type');
        $(document).on('change', '#crm_sales_type', function () {
              
           var template = _.template($("#channel_template").html());      
    
        var data = {'channelPerson':saleperson[$('#crm_sales_type').val()]};
         
        var result = template(data);
        $("#customer_sales_person").html(result);
        });
        -->
        
        
         $("#customer_name").autocomplete({
        autoFocus: true,
        minLength: 3,
        source: function (request, response) {
            // Fetch data
            $.ajax({
                url: '{!! route("seachcustomer",["all"]) !!}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'post',
                dataType: "json",
                data: {
                    search: request.term
                },
                success: function (data) {

                
                    response($.map(data, function (item)
                    {
                      /********************************* SET THE SALEPERSON AND ASSIGNED BY VALUE OF THE SELECTED CUSTOMER************************************************/
                        $("#customer_sales_assignby").val(item.customer_assignedby);
                        $('#customer_sales_person').val(item.sales_person);
                        $('#customer_sales_person').selectpicker('refresh');
                        
                        if(item.channel =='direct') {
                         $("#customer_sales_assignby").removeClass('show-tick');     
                            
                        } else {
                            $("#customer_sales_assignby").addClass('show-tick'); 
                        }
                        /********************************* SET THE SALEPERSON AND ASSIGNED BY VALUE OF THE SELECTED CUSTOMER************************************************/
                        return{
                            label: item.name,
                            value: item.id
                        }
                    }))

                }

            });
        },
        select: function (event, ui) {
            // Set selection
            $('#customer_name').val(ui.item.label); // display the selected text
            $('#customer_id').val(ui.item.value); // save selected id to input
            $("#request_lineof_business").trigger('change');
            return false;
        },
       response: function( event, ui ) {
     
                $("#customer_id").val('');
                },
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
       
       
       
        $(document).off('click', '#ins_all');
        $(document).on('click', '#ins_all', function () {
       
        if($(this).prop('checked') == true){
         //do something
          $('input[name="request_insurer[]"]').prop("checked" , true);

         } else {
         $('input[name="request_insurer[]"]').prop("checked" , false);
         }
                
          });
        
   $('#crm_lob_type').trigger('change');   
   
   $('#request_premium').keyup(function () { 
    this.value = this.value.replace(/[^0-9\.]/g,'');
   });
   

            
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
    
    function changeTooltipTitle(id) {
            var title = "<ul><li>National Id</li></ul>";
         
              if($.inArray( id, ["68"] ) !== -1) {
                  
                  title = "<ul><li>BOR document</li><li>CR document</li><li>National Address document</li><li>List document</li><li>30 months Claim Experience(CE) document OR NKORL For Missing Periods</li><li>CDC/MODON/SALAMA</li><li>LOCATION</li></ul>";
               } else if($.inArray( id, ["19"] ) !== -1) {
               
               title = "<ul><li>BOR document</li><li>CR document</li><li>BILL OF LADEN</li><li>Invoice</li><li>Packaging List</li><li>Trip from to</li><li>Conveyance</li><li>Intercom terms</li></ul>";
               } else if($.inArray( id, ["3","7"]  ) !== -1) {
               
               title = "<ul><li>BOR document</li><li>CR document</li><li>National Address</li><li>Awarding letter</li><li>Porject Contract</li><li>BOQ</li><li>Layout</li><li>Timetable</li><li>Location</li></ul>";
               } else if($.inArray( id, ["33"] ) !== -1) {
                     title = "<ul><li>BOR document</li><li>CR document</li><li>National Address</li><li>30 months Claim Experience(CE) document OR NKORL For Missing Periods</li><li>License</li><li>Profile</li><li>Portfolio</li><li>PF</li><li>Project contract</li></ul>";
                }else if($.inArray( id, ["20"] ) !== -1) {
                     title = "<ul><li>BOR document</li><li>CR document</li><li>National Address</li><li>30 months Claim Experience(CE) document OR NKORL For Missing Periods</li><li>MAX. Limit per shipment</li><li>Est. annual turnover</li><li>Conveyance</li><li>Intercom terms</li></ul>";
                }else if($.inArray( id, ["72"] ) !== -1) {
                     title = "<ul><li>BOR document</li><li>CR document</li><li>National Address</li><li>30 months Claim Experience(CE) document OR NKORL For Missing Periods</li><li>Preposal form</li><li>Latest Annual Report and Accounts</li><li>The most recent Interim Statement</li><li>Any offer document, Offer/Listing Particulars published in the last 12 months</li></ul>";
                }else if($.inArray( id, ["32"] ) !== -1) {
                     title = "<ul><li>BOR document</li><li>CR document</li><li>National Address</li><li>List</li><li>Preposal form</li><li>Project contract if any</li></ul>";
                }else if($.inArray( id, ["66"] ) !== -1) {
                     title = "<ul><li>BOR document</li><li>CR document</li><li>National Address</li><li>List</li></ul>";
                }else if($.inArray( id, ["25","26","76"] ) !== -1) {
                     title = "<ul><li>BOR document</li><li>CR document</li><li>National Address</li><li>List</li><li>30 months Claim Experience(CE) document OR NKORL & Individual certificate For Missing Periods</li>  </ul>";
                }else if($.inArray( id, ["35"] ) !== -1) {
                     title = "<ul><li>BOR document</li><li>CR document</li><li>National Address</li><li>List</li><li>30 months Claim Experience(CE) document OR NKORL For Missing Periods</li><li>CDC/MODON/SALAMA</li><li>Location</li>  </ul>";
                }else if($.inArray( id, ["2","36","37"] ) !== -1) {
                     title = "<ul><li>BOR document</li><li>CR document</li><li>National Address</li><li>List</li><li>30 months Claim Experience(CE) document OR NKORL For Missing Periods</li><li>Project contract if any</li>  </ul>";
                }else if($.inArray( id, ["22"] ) !== -1) {
                     title = "<ul><li>BOR document</li><li>CR document</li><li>National Address</li><li>List</li><li>30 months Claim Experience(CE) document OR NKORL If more than 100 lives</li>  </ul>";
                }else if($.inArray( id, ["74","75"] ) !== -1) {
                     title = "<ul><li>National Id</li></ul>";
                }else if($.inArray( id, ["24","27"] ) !== -1) {
                     title = "<ul><li>National Id</li><li>Istemara</li><li>License</li></ul>";
                }  else {
                    
                        title = "<ul><li>BOR document</li><li>CR document</li><li>National Address</li><li>List</li><li>30 months Claim Experience(CE) document OR NKORL & Individual certificate For Missing Periods</li>  </ul>";
                }
    
            return title;
      }

</script>


 
@endsection


 

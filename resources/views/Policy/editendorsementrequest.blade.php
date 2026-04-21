
  
{{ Form::open(array('route' => array('updateendorsementcrmrequest',$policyId), 'name' => 'form_endorsement_request_create','id'=>'form_endorsement_request_create','files'=>'true' )) }}

@csrf    
    <div class="dialogform"><table class="insly_dialogform">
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
                                <input type='hidden' name='crm_request_id' value='{{$requestDetails->id}}'>
                             {{ Form::select('request_type',  $typeArray, $requestDetails->type,array('id' =>'request_type','required'=>'required','class'=>'required','error-message' =>"Gender field is mandatory" ))}}  
                            </div>
                        </td>
                    </tr>
                     @if (in_array('ROLE_OPERATION_MANAGER', Auth::user()->roles) || in_array('ROLE_OPERATION_LEAD', Auth::user()->roles) || in_array('ROLE_OPERATION_HEAD', Auth::user()->roles) || $supervisoreditflag ==true) 
                    <tr id="field_request_type" class="field">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Assign to</span>
                            </div>
                        </td>
                        <td>
                            
                            <div class="element">
                               
                             {{ Form::select('request_assign',  $accounthandlers, $requestDetails->assign_to,array('id' =>'request_assign','required'=>'required','class'=>'required','error-message' =>"Assign field is mandatory" ))}}  
                            </div>
                        </td>
                    </tr>
                    
                    @endif
                    
                     
                    
                    
                    
                    @if( in_array($requestDetails->type,[1,3,4,9]) && $expectedpremiumflag ==true)
                    <tr class="field field_payment">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Expected premium</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input id="expected_premium" name="expected_premium"  value="{{$requestDetails->expected_premium}}" autocomplete="off"  wrap="soft"   class="form-control">
                            </div>
                        </td>
                    </tr> 
                    
                    @endif
                    
                    
                    @if( $requestDetails->type ==18) 
                    
                    <tr id="field_request_name" class="field newfield">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Name</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input id="request_name" name="request_name"  value="{{$requestDetails->endorsement_name}}" autocomplete="off" maxlength="255" wrap="soft"   class="form-control">
                            </div>
                        </td>
                    </tr>          

                    <tr id="field_request_id" class="field newfield">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Iqama /National Id </span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input id="request_nationalId" name="request_nationalId"  value="{{$requestDetails->national_id}}" autocomplete="off" maxlength="255" wrap="soft"   class="form-control" required>
                            </div>
                        </td>
                    </tr>
                    <tr id="field_request_amount" class="field newfield">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Loan amount</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input id="request_loan_amount" name="request_loan_amount"  value="{{$requestDetails->loan_amount}}" autocomplete="off" maxlength="255" wrap="soft"   class="form-control" required>
                            </div>
                        </td>
                    </tr>

                    <tr id="field_request_name" class="field newfield">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Age</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input id="request_age" name="request_age"  value="{{$requestDetails->age}}" autocomplete="off" maxlength="255" wrap="soft"   class="form-control">
                            </div>
                        </td>
                    </tr>
                    <tr id="field_request_name" class="field newfield">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Contact number</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input id="request_contact_number" name="request_contact_number"  value="{{$requestDetails->contact_number}}" autocomplete="off" maxlength="255" wrap="soft"   class="form-control" required>
                            </div>
                        </td>
                    </tr>
                    <tr id="field_request_name" class="field newfield">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger"></span>
                                <span class="title">Loan tenure</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input type="text" id="request_tenure" name="request_tenure"  autocomplete="off" maxlength="255" wrap="soft" value="{{$requestDetails->loan_tenure}}"  class="form-control" required>
                            </div>
                        </td>
                    </tr>
                    @endif
                    
                    
                    <tr id="field_request_comment" class="field service">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Name of Service Provider</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input type="text" id="service_provider" class='form-control'  name="service_provider" value="{{$requestDetails->service_provider_name}}"  placeholder="Name of service provider" >
                            </div>
                        </td>
                    </tr>


                    <tr id="field_request_comment" class="field service">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Service Provided</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input type="text" id="service_provided" class='form-control'  name="service_provided" value="{{$requestDetails->provided_service}}"  placeholder="Provided service"  >
                            </div>
                        </td>
                    </tr> 

                    <tr id="field_request_comment" class="field service">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Id/Iqama number</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input type="text" id="id_number" class='form-control'  name="id_number" value="{{$requestDetails->national_id}}"  placeholder="ID details"  >
                            </div>
                        </td>
                    </tr>

                    <tr id="field_request_comment" class="field service">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Mobile number</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <input type="text" id="mobile_number" class='form-control'  name="mobile_number" value="{{$requestDetails->contact_number}}"  placeholder="Mobile number" >
                            </div>
                        </td>
                    </tr>
                    
                   @if( $requestDetails->type ==12)  
                     <tr class="field service">
    <td>
        <div class="label">
            <span class="text-danger"></span>
            <span class="title">Approved Status</span>
        </div>
    </td>

    @php
        
        $approved = old('approved_status', isset($requestDetails->approved_status) ? (int) $requestDetails->approved_status : null);
    @endphp

    <td>
        <div class="element row">
            <div class="col-md-8">

                <div class="custom-control custom-radio">
                    <input
                        type="radio"
                        id="approved_type_yes"
                        name="approved_status"
                        value="1"
                        class="get-outta-here dib_customer_type custom-control-input form-control"
                        data-default-value="1"
                        {{ ($approved === 1) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="approved_type_yes">Yes</label>
                </div>

                <div class="custom-control custom-radio">
                    <input
                        type="radio"
                        id="approved_type_no"
                        name="approved_status"
                        value="0"
                        class="get-outta-here dib_customer_type custom-control-input form-control"
                        data-default-value="0"
                        {{ ($approved === 0) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="approved_type_no">No</label>
                </div>

            </div>
        </div>
    </td>
</tr>


                  @endif
 
              
                    <tr id="field_request_comment" class="field">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Description</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                <textarea id="request_comment" name="request_comment"  autocomplete="off" maxlength="255" wrap="soft" rows="4" autocomplete="off" maxlength="255" >{{$requestDetails->description}}</textarea>
                            </div>
                        </td>
                    </tr>
                    
                    
                    
                    
                    
             
                
                    

                </tbody>
        </table>
    </div>
    {{ Form::close() }}
<script>
    $(function(){
      $(document).off('change',"#request_type");
    $(document).on('change',"#request_type",function(){
       $(".service").hide();
       $(".field_payment").hide();
       let paymentservice = ["1", "3", "4","9"];
         if($(this).val() == 12) {
          $(".service").show();  
        }  else if ($.inArray($(this).val(), paymentservice) !== -1) {
                              $(".field_payment").show();
            }
       
       
   });      


$("#request_type").trigger('change');   
    });
   

</script>

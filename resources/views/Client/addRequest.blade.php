
@extends('layouts.elite_client' )



@section('content')

<div class="row dpib-custom-form">



    <div class="col-md-12" >
        <div class="card">
            <div class="card-body">
                <div class="insly-form">

                    {{ Form::open(array('route' => array('saverequestinfo', $customer), 'name' => 'form_request_add','id'=>'form_quote_request_add','files'=>'true' )) }}
            


                    @csrf  
                    <div class="panel panel-default panel-dark">
                        <div class="panel-heading" id="fieldgroup_title_customer">
                            <!-- <div class="blocktitle"> -->
                            <h3 class="panel-title">Add request</h3>							
                            <!-- </div> -->
                        </div>
                        <div class="panel-body" id="fieldgroup_customer">
                            
                            
                            <table class="insly-form" id="request_add_table" >
    <tbody id="request_add_body">
          <tr id="field_policy_oid" class="field">
                                    <td class="">
                                        <div class="label ">
                                          
                                            <span class="text-danger "></span>
                                            <span class="title">Type</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">
                                            {{ Form::select('request_type', [''=>'--Select--']+$requestType, '',array('id' =>'request_type','required'=>'required','class'=>'required form-control','error-message' =>"Request type field is mandatory" ))}} 
                                        </div>
                                    </td>
                                </tr>
        @if(count($companydata)>1)
            <tr id="field_company_details" class="field field_company_details">
                                    <td class="">
                                        <div class="label ">
                                           
                                            <span class="text-danger "></span>
                                            <span class="title">Company</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">
                                            {{ Form::select('request_companyId',  $companydata, '',array('id' =>'request_companyId','required'=>'required','class'=>'required form-control','error-message' =>"Policy field is mandatory" ))}} 
                                        </div>
                                    </td>
                                </tr>       
        @else
            <tr style="display:none;">
                <td colspan="2">
                    <input type="hidden"  id="request_companyId" name="request_companyId"  autocomplete="off"  wrap="soft"   class="form-control" value='{{$customer}}'>
                </td>
            </tr>
        @endif
       
        <tr id="field_policy_oid" class="field ">
                                    <td class="">
                                        <div class="label ">
                                           
                                            <span class="text-danger "></span>
                                            <span class="title">Policy</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">
                                            {{ Form::select('request_policy',  $policies, '',array('id' =>'request_policy','required'=>'required','class'=>'required form-control','error-message' =>"Policy field is mandatory" ))}} 
                                        </div>
                                    </td>
                                </tr>  
    </tbody>
</table>

                            

                        </div>
                    </div>
   <div class="buttonbar pull-right">
            <div class="submit"><button type="submit" id="submit_save" name="submit_save" class="btn waves-effect waves-light btn-rounded btn-success" >Add</button>
                <button type="button" id="submit_cancel" name="submit_cancel" onclick="FORM.cancel()" class='btn waves-effect waves-light btn-rounded btn-danger'>Cancel</button></div>
        </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
</div>
    
    <script id='endorsement_request_add_template' type='text/template'>
 





@if(Auth::user()->customer_id !=2644)
       <tr id="field_request_type" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Endorsement type</span>
                </div>
            </td>
            <td>

                <div class="element">
                {{ Form::select('endorsement_type',  $endorsementType, '',array('id' =>'endorsement_type','required'=>'required','class'=>'required form-control','error-message' =>"Gender field is mandatory" ))}}  
                </div>
            </td>
        </tr>
        @else
          
                       <tr id="field_request_type" class="field newfield" style='display:none'>
            <td class="">
                <div class="label ">
                <span class="text-danger"></span>
                <span class="title"></span>
                </div>
            </td>
            <td>

                <div class="element">
                 <input type="hidden"  name="endorsement_type" id="endorsement_type" value=18 />
                </div>
            </td>
        </tr>
            
        @endif
        
              
        
        
        
        <tr id="field_request_name" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Name</span>
                </div>
            </td>
            <td>
                <div class="element">
                <input id="request_name" name="request_name"  autocomplete="off" maxlength="255" wrap="soft"   class="form-control">
                </div>
            </td>
        </tr>
        
<!--            <tr class="field_payment">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Expected premium</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <input type="text" id="expected_premium" class='form-control'  name="expected_premium" value=""  placeholder="Expected premium" >
                    </div>
                </td>
            </tr>-->
        
        
        
<!--       2644  -->
       @if(Auth::user()->customer_id ==2644)
        <tr id="field_request_id" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Iqama /National Id </span>
                </div>
            </td>
            <td>
                <div class="element">
                <input id="request_nationalId" name="request_nationalId"  autocomplete="off" maxlength="255" wrap="soft"   class="form-control" required>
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
                <input id="request_loan_amount" name="request_loan_amount"  autocomplete="off" maxlength="255" wrap="soft"   class="form-control" required>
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
                <input id="request_age" name="request_age"  autocomplete="off" maxlength="255" wrap="soft"   class="form-control">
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
                <input id="request_contact_number" name="request_contact_number"  autocomplete="off" maxlength="255" wrap="soft"   class="form-control" required>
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
                <input type="text" id="request_tenure" name="request_tenure"  autocomplete="off" maxlength="255" wrap="soft"   class="form-control" required>
                </div>
            </td>
        </tr>
        
        
        <tr id="field_request_comment" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Description</span>
                </div>
            </td>
            <td>
                <div class="element">
                <textarea id="request_comment" name="request_comment"  autocomplete="off" maxlength="255" wrap="soft" rows="4" autocomplete="off"  class="form-control"></textarea>
                </div>
            </td>
        </tr>
        
        
        <tr id="field_document_file" class="field newfield">
                        <td class="">
                            <div class="label"><span class="text-danger icon-asterix"></span><span class="title">Loan application</span></div>
                        </td>
                                <td>
                                    <div class="element"><div><input type="file" id="loan_file" name="loan_file"  onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required></div></div>
                                </td>
        </tr>
        <tr id="field_document_file" class="field newfield">
                        <td class="">
                            <div class="label"><span class="text-danger icon-asterix"></span><span class="title">National Id doc</span></div>
                        </td>
                                <td>
                                    <div class="element"><div><input type="file" id="nationalid_file" name="nationalid_file" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required></div></div>
                                </td>
        </tr>
        <tr id="field_document_file" class="field newfield">
                        <td class="">
                            <div class="label"><span class="text-danger icon-asterix"></span><span class="title">Health questionaire</span></div>
                        </td>
                                <td>
                                    <div class="element"><div><input type="file" id="health_document_file" name="health_document_file" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')" required></div></div>
                                </td>
        </tr>
        <tr id="field_document_file" class="field newfield">
                        <td class="">
                            <div class="label"><span class="text-danger icon-asterix"></span><span class="title">Supporting documents</span></div>
                        </td>
                                <td>
                                    <div class="element"><div><input type="file"   id="endorsement_document_file" name="endorsement_document_file[]" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')"></div></div>
                                </td>
        </tr>
        
        @else
        
        
        
        <tr id="field_request_comment" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Description</span>
                </div>
            </td>
            <td>
                <div class="element">
                <textarea id="request_comment" name="request_comment"  autocomplete="off" maxlength="255" wrap="soft" rows="4" autocomplete="off"  class="form-control"></textarea>
                </div>
            </td>
        </tr>
        
        <tr id="field_document_file" class="field newfield">
                        <td class="">
                            <div class="label"><span class="text-danger icon-asterix"></span><span class="title">File</span></div>
                        </td>
                                <td>
                                    <div class="element"><div><input type="file"  id="endorsement_document_file" name="endorsement_document_file[]" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')"></div></div>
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
                                 <input type="text" id="service_provider" class='form-control'  name="service_provider" value=""  placeholder="Name of service provider" >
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
                                 <input type="text" id="service_provided" class='form-control'  name="service_provided" value=""  placeholder="Provided service"  >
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
                                 <input type="text" id="id_number" class='form-control'  name="id_number" value=""  placeholder="ID details"  >
                            </div>
                        </td>
                    </tr>
                    
                     <tr id="field_request_comment" class="field service">
                        <td class="">
                            <div class="label ">
                                <span class="text-danger "></span>
                                <span class="title">Contact number</span>
                            </div>
                        </td>
                        <td>
                            <div class="element">
                                 <input type="text" id="mobile_number" class='form-control'  name="mobile_number" value=""  placeholder="Contact number" >
                            </div>
                        </td>
                    </tr>
        

    </script>

    <script id='complaint_request_add_template' type='text/template'>
       
        <tr id="field_request_type" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger"></span>
                <span class="title">Complaint type</span>
                </div>
            </td>
            <td>

                <div class="element">
                {{ Form::select('complaint_type',  $complaintType, '',array('id' =>'complaint_type','required'=>'required','class'=>'required form-control','error-message' =>"Gender field is mandatory" ))}}  
                </div>
            </td>
        </tr>
        <tr id="field_request_comment" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Remarks</span>
                </div>
            </td>
            <td>
                <div class="element">
                <textarea id="complaint_remarks" name="complaint_remarks"  autocomplete="off"  wrap="soft" rows="4" class='form-control'></textarea>
                </div>
            </td>
        </tr>


        <tr id="field_request_comment" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Bill amount</span>
                </div>
            </td>
            <td>
                <div class="element">
                <input type="text" id="complaint_bill_amount" name="complaint_bill_amount"  autocomplete="off"  wrap="soft"   maxlength="255" value="0.00" placeholder="0.00"  class='form-control'/>
                </div>
            </td>
        </tr>

        <tr id="field_request_comment" class="field newfield">
            <td class="">
                <div class="label ">
                <span class="text-danger"></span>
                <span class="title">Approve amount</span>
                </div>
            </td>
            <td>
                <div class="element">
                <input type="text" id="complaint_approve_amount" name="complaint_approve_amount"  autocomplete="off"  wrap="soft" value="0.00" placeholder="0.00" class='form-control'/>
                </div>
            </td>
        </tr>




    </script>

    <script id='claim_request_add_template' type='text/template'>
                  <tr id="field_policy_oid" class="field">
                                    <td class="">
                                        <div class="label ">
                                          
                                            <span class="text-danger"></span>
                                            <span class="title">Claim type</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="element">
                                            {{ Form::select('claim_type', [''=>'--Select--',2=>'Medical',3=>'Motor',1=>"General"], '',array('id' =>'claim_type','required'=>'required','class'=>'required form-control','error-message' =>"Request type field is mandatory" ))}} 
                                        </div>
                                    </td>
                                </tr>
        
        <tr id="field_claim_date_incident" class="field newfield">
            <td class="">
                <div class="label"><span class="text-danger icon-asterix"></span><span class="title">Loss date and time</span></div>
            </td>
            <td>
                <div class="element">
                <input type="datetime-local" id="claim_date_incident" name="claim_date_incident"   value="{{date('d.m.Y')}}" class="datefield form-control" style="margin-right: 0px !important"/>

                <div style="float: right; width: 40%; padding-left: 10px; padding-top: 9px; overflow: hidden"><div id="claim_date_incident_comment"></div>

                </div></div>
            </td>
        </tr>

        <tr id="field_prop_claim_insurace_claimnumber" class="field newfield" style='display:none'>
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Insurance claim number</span>
                </div>
            </td>
            <td>
                <div class="element">
                <input type="text" id="claim_insurace_claimnumber" name="claim_insurace_claimnumber"  autocomplete="off" class='form-control' />
                </div>
            </td>
        </tr>
        
         <tr id="field_prop_claim_insurace_claimnumber" class="field newfield" style='display:none'>
            <td class="">
                <div class="label ">
                <span class="text-danger "></span>
                <span class="title">Location</span>
                </div>
            </td>
            <td>
                <div class="element">
                <input type="text" id="claim_location" name="claim_location"  autocomplete="off" class='form-control' />
                </div>
            </td>
        </tr>
        
        <tr id="field_document_file" class="field newfield">
                        <td class="">
                            <div class="label"><span class="text-danger icon-asterix"></span><span class="title">File</span></div>
                            </td>
                                <td>
                                    <div class="element"><div><input type="file" id="document_file" name="document_file[]" multiple="multiple" onchange="FORM.validateFile($(this), 128, 'Maximum file upload size 128 MB exceeded!')"></div></div>
                                    </td>
                                    </tr>
        
        
        
        
        

    </script>
    @endsection
    
    @section('pagescript')
    
                                    <style>
                                        #request_add_table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;        /* prevents auto-expanding columns */
}

#request_add_table td:first-child {
    width: 30%;                 /* label column */
    white-space: nowrap;        /* optional: don’t wrap labels */
}

#request_add_table td:last-child {
    width: 70%;                 /* input column */
}

                                            
                                            
                                        </style>                              
     <script>
    $(function(){
        
        $("#form_quote_request_add" ).submit(function( event ) {
        
         if ($("#request_policy").val() !== '') {
            let button = $("#submit_save");
            button.prop('disabled', true);
            button.text('Processing...'); // Optional: show loading state
            return true;
        }

        event.preventDefault();  
        
        });
        
               
       
      $(document).on('change', '#request_type', function () {
            var template = '';
            var data = {};

            if ($(this).val() === 'endorsement') {
                template = _.template($("#endorsement_request_add_template").html());
            } else if ($(this).val() === 'claim') {
                template = _.template($("#claim_request_add_template").html());
            } else if ($(this).val() === 'complaint') {
                template = _.template($("#complaint_request_add_template").html());
            } else {
                // no type selected – just clear dynamic rows
                $('#request_add_body').find('tr.newfield').remove();
                return;
            }

            // remove old dynamic rows
            $('#request_add_body').find('tr.newfield').remove();

            // append new rows
            var result = template(data);
            $('#request_add_body').append(result);

            $(".service").hide();
            $(".field_payment").show();
});
 
       
       
       
       
//       Policy selection according to the company selection
       
    $(document).on('change','#request_companyId',function(){
           $(".preloader").show(); 
            $.ajax({
            url: "{!! route('clientpolicies') !!}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "post",
            data: {'customer_id': $(this).val(), 'activeFlag':true,'selectedoption': ''}

        }).done(function (data) {
           $(".preloader").hide(); 
            if (data.status) {
                $("#request_policy").empty().html(data.optionstring);
                $("#request_policy").val($("#request_policy").attr('selected_id'))
            }

        });
       }); 
       
       
        $(document).off('change',"#endorsement_type");
    $(document).on('change',"#endorsement_type",function(){
       $(".service").hide();
       $(".field_payment").hide();
       let paymentservice = ["1", "3", "4","9"];
        if($(this).val() == 12) {
          $(".service").show();  
        } else if ($.inArray($(this).val(), paymentservice) !== -1) {
                              $(".field_payment").show();
         }  
       
       
   });
   
   
   
           $(document).off('change',"#request_policy");
    $(document).on('change',"#request_policy",function(){
       var policyType = $('#request_policy option:selected').data('policytype');
        if(policyType != '') {

          $('#claim_type').val(policyType).trigger('change');
        } 
       
       
   });


      
       
        
          $("#request_companyId").trigger('change') ;
        
        
    })
    
    </script>
    
     @endsection
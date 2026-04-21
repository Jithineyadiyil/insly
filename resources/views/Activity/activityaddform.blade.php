
@extends('layouts.elite_fullwidth',['sidemenustatus' => array(),'countDetails'=>array(),'notificationCount'=>array() ] )



@section('content')

<div class="row col-12 dpib-custom-form">

    


    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="insly-form">
                    @if (isset($requestId))
                    {{ Form::open(array('route' => array('editcrmrequest', 1,1), 'name' => 'form_quote_request_add','id'=>'form_quote_request_add','files'=>'true' )) }}
                    @else
                    {{ Form::open(array('route' => array('savecrmrequest', 1), 'name' => 'form_quote_request_add','id'=>'form_quote_request_add','files'=>'true' )) }}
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
                                                <span class="title">Activity with</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                
                                                

                                                @if (isset($requestId))
                                                @php
                                                $fieldArray = array('id' =>'activity_with','style'=>'width: 100%;','required'=>'required','class'=>'required form-control custom-select','error-message' =>"Type field is mandatory",'disabled' => true );

                                                @endphp
                                                @else
                                                @php
                                                $fieldArray = array('id' =>'activity_with','style'=>'width: 100%;','required'=>'required','class'=>'required form-control custom-select','error-message' =>"Type field is mandatory");
                                                @endphp
                                                @endif

                                                {{ Form::select('activity_with', array(''=>'--Select---',1 => 'Client',2=>'Insurer'),isset($requestDetails->type) ? $requestDetails->type:"",$fieldArray)}}

                                                

                                            </div>
                                        </td>
                                    </tr> 
                                    
                               
                           <tr id="field_customer_oid" class="field hide dib_client"><td class=""><div class="label"><span class="title">Customer</span></div></td><td>
                                                <div class="element">
                                                    
                                                    <input type="text" id="customer_name" class='form-control' name="customer_name" value="{{ isset($customerData) ? $customerData[0] : '' }}"   >
                                                    <input type="hidden" name="customer_id" id="customer_id" value="1"  />
                                                    
                                                </div>

                                            </td></tr>
                                    
                                    
                               <tr id="field_user" class="field hide dib_insurer">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Insurer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_insurer', [''=>'---- select user ----'] +$insurer, isset($requestDetails->assigned_to) ? $requestDetails->assigned_to:'',array('id' =>'activity_insurer','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>
                                         



                                    <tr id="field_user" class="field hide">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Activity type</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                               
                                                {{ Form::select('activity_type', array(1 => 'Meeting',2=>'Visit',3=>'call',4=>'Task'),isset($requestDetails->type) ? $requestDetails->type:"1",array('id' =>'activity_type','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                  


                                            </div>
                                        </td>
                                    </tr>
                                    
                                     <tr id="field_attendees" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Start date</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <input type="datetime-local" id="activity_start_date" name="activity_start_date" value="" autocomplete="off" maxlength="255" class='form-control'>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                          <tr id="field_attendees" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">End date</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                 <input type="datetime-local" id="activity_end_date" name="activity_end_date" value="" autocomplete="off" maxlength="255" class='form-control'>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    
<!--                                    <tr id="field_user" class="field hide dib_customer_related" >
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Requests</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_request', [''=>'---- select request ----'] , isset($requestDetails->assigned_to) ? $requestDetails->assigned_to:'',array('id' =>'activity_request','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>-->
                                    
                                    
                                    
<!--                                    <tr id="field_user" class="field hide dib_customer_related">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Endorsement request</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_endorsement', [''=>'---- select endorsement ----'] , isset($requestDetails->assigned_to) ? $requestDetails->assigned_to:'',array('id' =>'activity_endorsement','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>-->
                                    
                                    
<!--                                    <tr id="field_user" class="field hide dib_customer_related">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger icon-asterix"></span>
                                                <span class="title">Claims</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('activity_claim', [''=>'---- select claim ----'] , isset($requestDetails->assigned_to) ? $requestDetails->assigned_to:'',array('id' =>'activity_claim','style'=>'width: 100%;','class'=>"required form-control","required" =>"required" ,"error-message"=>'User field is mandatory'))}}                                                    


                                            </div>
                                        </td>
                                    </tr>-->
                                    
                                   
                                  

                                    <tr id="field_subject" class="field dib_task">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Description</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                <textarea class="note_add_entry full-width" id="activity_description"  name="activity_description" rows="10" wrap="soft" >{{isset($requestDetails->subject) ? $requestDetails->subject:''}}</textarea>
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

<script id='claim_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( claimDetails, function( name,key ){ %>
   <option value=<%- name.id %>><%- name.title %></option>
    <% }); %>
    

</script>
<script id='request_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( requestDetails, function( name,key ){              
               %>
    <option value=<%- name.id %>><%- name.title %></option>
    <% }); %>
    

</script>
<script id='endorsement_template' type='text/template'>
    <option value=''>--Select--</option>
    <% _.each( endrequestDetails, function( name,key ){ 
             %>
     <option value=<%- name.id %>><%- name.title %></option>
    <% }); %>

</script>


@endsection



@section('pagescript')
<script>
   var requestData   = @json($requestDetails); 
   var endorsementReqData =  @json($endorsementReqDetails);
   var claimData =  @json($claimDetails);
   
    $(function () {
        //Document upload initialization
 $(".dib_client").hide();
            $(".dib_insurer").hide();
            
             $(".dib_customer_related").hide();
            


  $('#submit_save').click(function(e) {
    $('#submit_save').attr('disabled',true);
    if($("#customer_id").val()=='') {
         $(".customer_name").parent('.element').addClass('has-danger');
         $('#submit_save').attr('disabled',false);
    } else if($('#form_quote_request_add')[0].checkValidity()) {
         $(".customer_name").parent('.element').removeClass('has-danger');
        $('#submit_save').attr('disabled',true);
        $('#form_quote_request_add').submit();
    } else {
                $(".customer_name").parent('.element').removeClass('has-danger');
            $('#submit_save').attr('disabled',false); 
      
    }
    });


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
           $(".preloader").show();
 <!--        Policy request  -->

            var requesttemplate = _.template($("#request_template").html());  
              if(requestData[ui.item.value] !== undefined) {
               var data = {'requestDetails':requestData[ui.item.value]};
              } else {
               var data = {'requestDetails':''};
            }
            var result = requesttemplate(data);
            $("#activity_request").html(result);

<!--           EnD request  ---->

<!--        Endorsement request  -->

            var endrequesttemplate = _.template($("#endorsement_template").html());   
            if(endorsementReqData[ui.item.value] !== undefined) {
               var data = {'endrequestDetails':endorsementReqData[ui.item.value]};
              } else {
               var data = {'endrequestDetails':''};
            }
            
            var result = endrequesttemplate(data);
            $("#activity_endorsement").html(result);

<!--           EnD request  ---->

<!--        Claim details  -->

            var claimtemplate = _.template($("#claim_template").html());  
            if(claimData[ui.item.value] !== undefined) {
                var data = {'claimDetails':claimData[ui.item.value]};                
            } else {
             var data = {'claimDetails':''};               
            }
                var result = claimtemplate(data);
                $("#activity_claim").html(result);

<!--           EnD Claim details  ---->
    $(".dib_customer_related").hide();
       $(".preloader").hide();
            return false;
        },
       response: function( event, ui ) {
     
                $("#customer_id").val('');
                },
    });
    
    
    
    
        $(document).off('change', '#activity_with');
        $(document).on('change', '#activity_with', function () {
            $(".dib_client").hide();
            $(".dib_insurer").hide();
            $(".preloader").show();
            if ($(this).val() == 1) {
                $(".dib_client").show();
                
                //client
            }  else if($(this).val() == 2) {
                $(".dib_insurer").show();
                //insurer
            } else {
            $(".dib_client").hide();
            $(".dib_insurer").hide();
            }
            $(".preloader").hide();

        });
        
    
    });



</script>


 
@endsection


 

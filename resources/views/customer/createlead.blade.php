@extends('layouts.elite_fullwidth',['sidemenustatus' => array(),'countDetails'=>array(),'notificationCount'=>array() ] )
@section('headtitle')
 {{$headTitle}}
@endsection

@section('content')

    <div class="row col-12 dpib-custom-form">
        <div class="col-md-12">
            <div class="card">
                      <div class="card-body">
                    <div class="insly-form">

                        @if (isset($customers))

                        {{ Form::open(array('route' => array('updatecustomerdata', $customers->customId),'name' => 'customerForm','id'=>'customerForm','class'=>'dpib-custom-form') ) }}
                        @else
                        {{ Form::open(array('route' => 'savecustomer', 'name' => 'customerForm','id'=>'customerForm','class'=>'dpib-custom-form' ) ) }}
                        @endif

                        @csrf
                

                        <div class="panel panel-default panel-dark">
                            <div class="panel-heading" id="fieldgroup_title_customer">
                                <!-- <div class="blocktitle"> -->
                                <h3 class="panel-title">Customer</h3>							
                                <!-- </div> -->
                            </div>
                            <div class="panel-body" id="fieldgroup_customer">
                                <table class="insly-form">
                                    <tbody>
                                        <tr id="field_customer_type" class="field"><td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Customer type</span></div></td>
                                            <td>
                                                 <div class="form-group" >
                                                   
                                                    <div class="custom-control custom-radio" style='min-height:0px;'>
                                                        <div style='float:left;margin-right:35px'> 
                                                         @php
                                                        $checked = ''
                                                        @endphp

                                                        @if (isset($customers->type) && $customers->type ==1)
                                                        @php
                                                        $checked = 'checked=checked';
                                                        @endphp

                                                        @endif
                                                        <input type="radio" id="customer_type_11" name="customer_type" value="1" {{$checked}} class="get-outta-here dib_customer_type custom-control-input" data-default-value="0" >
                                                        <label class="custom-control-label" for="customer_type_11" style='line-height: 24px'>Company</label>
                                                        </div>
                                                        <div style='float:left'>
                                                        @php
                                                        $checked = ''
                                                        @endphp

                                                        @if (isset($customers->type) && $customers->type ==0)
                                                        @php
                                                        $checked = 'checked=checked';
                                                        @endphp 
                                                        @endif
                                                        <input type="radio" id="customer_type_21" name="customer_type" value="0" {{$checked}} class="get-outta-here dib_customer_type custom-control-input" data-default-value="1" >
                                                        <label class="custom-control-label" for="customer_type_21" style='line-height: 24px'>Individual</label>
                                                        </div>
                                                    </div>
<!--                                                    <div class="custom-control custom-radio">
                                                         
                                                    </div>-->
                                                </div>
                                             </td>
                                        </tr>
                                        <tr id="field_customer_name" class="field"><td class=""><div class="label"><span class="text-danger icon-asterix"></span>Name</div></td>
                                            <td><div class="element"><input type="text" id="customer_name" name="customer_name" value="{{ isset($customers->customerName) ? $customers->customerName : '' }}"   autocomplete="off" maxlength="255" class="required form-control" required="required" error-message="Name field is mandatory" ></div></td>
                                        </tr>
                                        <tr id="field_customer_idcode" class="field">
                                            <td class=""><div class="label"><span class="title">ID code / reg no</span></div></td>
                                            <td><div class="element"><input type="text" id="customer_idcode" name="customer_idcode" value="{{ isset($customers->customer_code) ? $customers->customer_code : '' }}" autocomplete="off" maxlength="64" class="form-control"  error-message="Id code/Reg No field is mandatory" ></div></td>
                                        </tr> 
                                        <tr id="field_customer_gender" class="field customertype customertype2" style="display: none;">
                                            <td class="">
                                                <div class="label">
                                                    <span class="text-danger icon-asterix"></span>
                                                    <span class="title">Gender</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="element">
                                                    @php
                                                    $selected = '';
                                                    @endphp

                                                    @if (isset($customers->gender) )
                                                    @php
                                                    $selected = $customers->gender ;
                                                    @endphp                                                            
                                                    @endif

                                                    {{ Form::select('customer_gender', array('' => '--- not entered ---','male' => 'male','female' => 'female'), $selected,array('id' =>'customer_gender','required'=>'required','class'=>'required form-control custom-select','error-message' =>"Gender field is mandatory" ))}}




                                                </div>
                                            </td>
                                        </tr>
             
                                        
                                        <tr id="field_customer_region" class="field">
                                            <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Province</span></div></td>
                                            <td><div class="element">
                                                    {{ Form::select('customer_province', $provinceDetails, '',array('id' =>'customer_province','required'=>'required','class'=>'form-control custom-select required','error-message' =>"Province field is mandatory"))}} 
                                                </div>
                                            </td>
                                        </tr>  
                                        
                                         
                                        
                                        <tr id="field_customer_city" class="field">
                                            <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">City</span></div></td>
                                            <td><div class="element">
                                                    <select id="customer_city" name="customer_city"  error-message="City field is mandatory" class="form-control custom-select required" required>
                                                        <option value=""></option>  
                                                    </select>
                                                    </div></td>
                                        </tr> 
                                        
                                               
                                        
   
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                                <div class="panel panel-default panel-dark">
                            <div class="panel-heading" id="fieldgroup_title_spurce">
                                <!-- <div class="blocktitle"> -->
                                <h3 class="panel-title">Source</h3>							
                                <!-- </div> -->
                            </div>
                            <div class="panel-body" id="fieldgroup_contactinfo">
                                <table class="insly-form">
                                    <tbody>
                                               
                                         <tr id="field_data_channel" class="field ">
                                            <td class="">
                                                <div class="label ">
                                                    <span class="text-danger "></span>
                                                    <span class="title">Source</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="element">
                                                    {{ Form::select('data_source', $sourcedetails, '',array('id' =>'data_source','class'=>'form-control custom-select required','error-message' =>"Source field is mandatory"))}} 

                                                </div>
                                            </td>
                                        </tr>
                                        
                                        
                                        
                                        <tr id="field_customer_channel" class="field ">
                                            <td class="">
                                                <div class="label ">
                                                    <span class="text-danger "></span>
                                                    <span class="title">Channel</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="element">
                                                    {{ Form::select('customer_channel', $channelDetails, '',array('id' =>'customer_channel','class'=>'form-control custom-select required','error-message' =>"Channel field is mandatory"))}} 

                                                </div>
                                            </td>
                                        </tr>
                                        
                                        
                                        
                                        
                                        <tr id="field_request_salesperson" class="field dib_request">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Sale person</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                              @php
                                                    $selected = Auth::user()->id;
                                              @endphp

                                                    

                                                    {{ Form::select('customer_sales_person', array('' => '--- not entered ---')+$salesperson, $selected,array('id' =>'customer_sales_person','required'=>'required','class'=>'required form-control custom-select','error-message' =>"Sales person field is mandatory" ))}}
                                            </div>
                                        </td>
                                    </tr>
                                    
                                            
                                                    <tr id="field_customer_assignedby" class="field customertype" >
                                            <td class="">
                                                <div class="label">
                                                    
                                                    <span class="title">Assigned By</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="element">
                                                    @php
                                                    $selected = '';
                                                    @endphp
                                                  

                                                    {{ Form::select('customer_assignedby', array('' => '--- not entered ---')+$assignedby, $selected,array('id' =>'customer_assignedby','required'=>'required','class'=>'form-control custom-select required','error-message' =>"Assigned by field is mandatory" ))}}




                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>


                        <div class="panel panel-default panel-dark">
                            <div class="panel-heading" id="fieldgroup_title_contactinfo">
                                <!-- <div class="blocktitle"> -->
                                <h3 class="panel-title">Contact info</h3>							
                                <!-- </div> -->
                            </div>
                            <div class="panel-body" id="fieldgroup_contactinfo">
                                <table class="insly-form">
                                    <tbody>
                                        <tr id="field_customer_email" class="field"><td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">E-mail address</span></div></td><td><div class="element">
                                                    <input type="text" id="customer_email" name="customer_email" value="{{ isset($customers->customerEmail) ? $customers->customerEmail : '' }}" autocomplete="off" maxlength="255" class="required form-control @error('customer_email') error @enderror" required error-message="Customer mail is mandatory"></div></td></tr><tr id="field_customer_phone" class="field"><td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Phone</span></div></td><td><div class="element">
                                                    <input type="tel" id="customer_phone" name="customer_phone" value="{{ isset($customers->customerPhone) ? $customers->customerPhone : '' }}" autocomplete="off" maxlength="255" required class="required form-control" error-message="Customer phone is mandatory"></div></td></tr><tr id="field_customer_mobile" class="field"><td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Mobile phone</span></div></td><td><div class="element">
                                                    <input type="text" id="customer_mobile" name="customer_mobile" value="{{ isset($customers->mobile) ? $customers->mobile : '' }}" autocomplete="off" maxlength="255" required class="required form-control" error-message="Customer mobile is mandatory"></div></td></tr>  
                                   

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                          <div class="panel panel-default panel-dark">
                            <div class="panel-heading" id="fieldgroup_title_contactinfo">
                                <!-- <div class="blocktitle"> -->
                                <h3 class="panel-title">Existing Policy details</h3>							
                                <!-- </div> -->
                            </div>
                            <div class="panel-body" id="fieldgroup_contactinfo">
                                <table class="insly-form">
                                    <tbody>
                                        <tr id="field_customer_email" class="field">
                                            <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Inception date</span></div></td><td><div class="element">
                                                    <input type="date" id="inception_date" name="inception_date" value="{{ isset($customers->policy_inception_date) ? $customers->policy_inception_date : '' }}" autocomplete="off" maxlength="255" class="form-control" required error-message="Customer mail is mandatory"></div></td></tr>
                                               <tr id="field_request_description" class="field dib_request">
                                        <td class="">
                                            <div class="label ">
                                                <span class="text-danger "></span>
                                                <span class="title">Product</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="element">
                                                {{ Form::select('request_lineof_business', ['' =>'----Not Select----']+$lineofbusiness, isset($customers->current_lob) ? $customers->current_lob:'',array('id' =>'request_lineof_business','style'=>'width: 100%;','class'=>'request_lineof_business form-control custom-select' ))}}
                                            </div>
                                        </td>
                                    </tr>
                                     <tr id="field_policy_insurer" class="field ">
                            <td class="">
                                <div class="label ">
                                    <span class="text-danger icon-asterix"></span>
                                    <span class="title">Insurer</span>
                                </div>
                            </td>
                            <td>
                                <div class="element">
                                    {{ Form::select('insurance_company',  ['' =>'----Not Select----']+$insurancecompany, isset($customers->current_insurer) ? $customers->current_insurer:'',array('name'=>'policy_insurer','id' =>'policy_insurer','class'=>'form-control' ))}}  


                                </div>
                            </td>
                        </tr>
                                          <tr id="field_customer_mobile" class="field">
                                            <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Premium</span></div></td>
                                            <td><div class="element">
                                                    <input type="text" id="current_premium" name="current_premium" value="{{ isset($customers->current_premium) ? $customers->current_premium : '' }}" autocomplete="off" maxlength="255"  class="form-control" error-message="Customer mobile is mandatory"></div>
                                            </td>
                                        </tr>
                                     <tr id="field_customer_mobile" class="field">
                                            <td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">No of object</span></div></td>
                                            <td><div class="element">
                                                    <input type="text" id="no_of_object" name="no_of_object" value="{{ isset($customers->current_object_count) ? $customers->current_object_count : '' }}" autocomplete="off" maxlength="255"  class="form-control" error-message="Customer mobile is mandatory"></div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                     







                     
 @if(!in_array('ROLE_SALES_MANAGER', Auth::user()->roles) && !in_array('ROLE_SALES', Auth::user()->roles))

                        <div class="panel panel-default panel-dark" >
                            <div class="panel-heading custom-control custom-checkbox mr-sm-2 mb-3" id="fieldgroup_title_addperson">
                                 <div class="blocktitle"> 
                              <h3 class="panel-title fieldgroup-title-checkable" style='padding-top:0px'>Related customer</h3>
                              					
                                 </div> 
                            </div>
                            <div class="panel-body" id="fieldgroup_addperson" >
                                <table class="insly-form">
                                    <tbody>
                                        <tr id="field_customer_2_oid" class="field"><td class="">
                    <div class="label"><span class="text-danger icon-asterix"></span><span class="title">Related customer</span></div></td>
                <td><div class="element">
                        {{ Form::select('customer_id',  array('' => '--- not entered ---')+$customerDetails, '',array('name'=>'related_customer_id','id' =>'related_customer_id','class'=>'form-control custom-select','error-message' =>"Insurance company field is mandatory"))}}
                    </div>
                </td>
            </tr>   
            <tr id="field_customer_relation_type" class="field ">
                <td class="">
                    <div class="label ">
                        <span class="text-danger icon-asterix"></span>
                        <span class="title">Relation</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <select id="customer_relation_type" name="customer_relation_type" class='form-control custom-select'>
                            <option value="">--- select from here ---</option>
                           
                             <option value="group company">group company</option>
                            <option value="sister company">sister company</option>
                            <option value="manager/owner">manager/owner</option>
                            <option value="key employee">key employee</option>
                            <option value="other">other</option>

                        </select>


                    </div>
                </td>
            </tr>
            <tr id="field_customer_relation_description" class="field relationtype" style="display: table-row; overflow: hidden;">
                <td class="">
                    <div class="label ">
                        <span class="text-danger "></span>
                        <span class="title">Description</span>
                    </div>
                </td>
                <td>
                    <div class="element">
                        <input type="text" id="customer_relation_description" name="customer_relation_description" value="" autocomplete="off" class='form-control'>
                    </div>
                </td>
            </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
 
 @endif

                        <div class="buttonbar pull-right">
                            <div class="submit"><button type="button" id="submit_save" name="submit_save" class="btn waves-effect waves-light btn-rounded btn-success" >{{ isset($customers->customerName) ? 'Edit' : 'Add' }}</button><button type="button" id="submit_cancel" class="btn waves-effect waves-light btn-rounded btn-danger" name="submit_cancel" onclick="FORM.cancel()">Cancel</button></div>
                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

<script id='select_city_template' type='text/template'>
    <option value="">--Select--</option>
    <% _.each( regionData, function( name,key ){ %>
    <option value=<%- name.id %>><%- name.city %></option>
    <% }); %>
    

</script>



@endsection

@section('pagescript')


<script>
   
   var selectedAddressType = []; 
    
var cityDetails =  @json($cityDetails);
   
    $(function () {
         $("#field_request_salesperson").hide();
         $("#field_customer_assignedby").hide();

        
        $(document).on('click', 'input.dib_customer_type', function () {
            $("#field_customer_gender").hide();
            if ($(this).val() == 1) {
//                $("#dib_company_span").removeClass('icon-radio-empty').addClass('icon-radio');
//                $("#dib_individual_span").removeClass('icon-radio').addClass('icon-radio-empty');

            } else {
                $("#field_customer_gender").show();
//                $("#dib_individual_span").removeClass('icon-radio-empty').addClass('icon-radio');
//                $("#dib_company_span").removeClass('icon-radio').addClass('icon-radio-empty');
            }
        });
        
       
        
       
       $(document).on('click', '#customer_channel', function () {
         $("#field_request_salesperson").hide();
         $("#field_customer_assignedby").hide();
            if ($(this).val() == 'sales' ) {
                 $("#field_request_salesperson").show();

            } else if($(this).val() == 'direct') {
                $("#field_customer_assignedby").show();

            } else {
                
            }
        });
        

        $(document).on('click', '.dib_select_box', function () {
//            $("#broker_person_oid").show();
//            $("span.dib_select_box").hide();
//            if ($("#broker_person_oid_showall").is(':checked')) {
//                $("#broker_person_oid").html($("#broker_person_oid_fulllist").html());
//            } else
//            {
//                $("#broker_person_oid").html($("#broker_person_oid_shortlist").html());
//            }

        });


        $(document).on('click', '#addperson', function () {
            if ($(this).is(':checked')) {
                $('#fieldgroup_addperson').show();
            } else {
                $('#fieldgroup_addperson').hide();
            }

        });
        
        @if (isset($customers -> address_type) && $customers -> address_type !='')
           selectedAddressType = {!! json_decode(json_encode($customers -> address_type,true)) !!};
        @endif

       if (_.includes(selectedAddressType, 'legal')) {
            $('tr input[type=checkbox][value=legal]').trigger('click');
        }
        if (_.includes(selectedAddressType, 'office')) {
          
        $('tr input[type=checkbox][value=office]').trigger('click');
        }
        if (_.includes(selectedAddressType, 'home')) {
            $('tr input[type=checkbox][value=home]').trigger('click');
        }
        if (_.includes(selectedAddressType, 'work')) {
            $('tr input[type=checkbox][value=work]').trigger('click');
        }
        if (_.includes(selectedAddressType, 'postal')) {
            $('tr input[type=checkbox][value=postal]').trigger('click');
        }

         @if (isset($customers -> person_name) && $customers -> person_name !='')
          $("input#addperson").trigger('click');   
         @endif 
         
         @if (isset($customers -> type) )
           $("input.dib_customer_type:checked").trigger('click');  
          @else
          $("#customer_type_11").prop('checked','checked');    
         @endif  
         
         
         $(document).on('click','#submit_save',function(e){
             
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
                if( !validateEmail($("#customer_email").val()) ) { 
                    isValid = false;
                    errorMessage += "<b> Email format is not correct</b><br/>";
                    $("#customer_email").addClass('form-control-danger');
                    $("#customer_email").parent('.element').addClass('has-danger')
                }
                if( !validateName($("#customer_name").val()) ) { 
                    isValid = false;
                    errorMessage += "<b> Customer name must be entered in english ( as per in BOR)</b><br/>";
                    $("#customer_name").addClass('form-control-danger');
                    $("#customer_name").parent('.element').addClass('has-danger')
                }
                

            if(isValid) {
              $("#customerForm").submit();
            } else {
              DIB.alert(errorMessage,'Error!!!!');    
            }
                    
         })
         
         $(document).on("change",'#customer_province',function(){
             let selectedProvince = $(this).val();
             var template = _.template($("#select_city_template").html());

                    var data = {'regionData': cityDetails[selectedProvince]};
                      
                    
                    var result = template(data);
             
             $("#customer_city").html(result);
             $("#customer_city").prop('required', true);
         });
         
         $("#customer_province").trigger("change");
         
         
      
    })
    function validateEmail($email) {
        var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
        return emailReg.test( $email );
    }
    function validateName($name) {
        var emailReg = /^[a-zA-Z . ']+$/;
        return emailReg.test( $name );
    }
    

</script>
@endsection
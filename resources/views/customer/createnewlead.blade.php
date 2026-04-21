@extends('layouts.elite_fullwidth_withoutlogin' )
@section('headtitle')
 {{$headTitle}}
@endsection

@section('content')

    <div class="row col-12 dpib-custom-form">
        <div class="col-md-12">
            <div class="card">
                      <div class="card-body">
                    <div class="insly-form">

                        
                        {{ Form::open(array('route' => 'savelead', 'name' => 'customerForm','id'=>'customerForm','class'=>'dpib-custom-form' ) ) }}
                        

                        @csrf
                

                        <div class="panel panel-default panel-dark">
                            <div class="panel-heading" id="fieldgroup_title_customer">
                                <!-- <div class="blocktitle"> -->
                                <h3 class="panel-title">Let's Work Together</h3> 
                                <!-- </div> -->
                            </div>
                            <div class="panel-body" id="fieldgroup_customer">
                                <table class="insly-form" id="leadcreationform">
                                    <tbody>
                                        
                                        <tr id="field_customer_name" class="field"><td style="width:25%"><div class="label"><span class="text-danger icon-asterix"></span>Company name</div></td>
                                            <td><div class="element"><input type="text" id="customer_name" name="customer_name" value="{{ isset($customers->customerName) ? $customers->customerName : '' }}"   autocomplete="off" maxlength="255" class="required form-control" required="required" error-message="Company name field is mandatory" ></div></td>
                                        </tr>
                                        <tr id="field_customer_name" class="field"><td style="width:25%"><div class="label"><span class="text-danger icon-asterix"></span>Contact person</div></td>
                                            <td><div class="element"><input type="text" id="addperson_name" name="addperson_name" value="{{ isset($customers->customerName) ? $customers->customerName : '' }}"   autocomplete="off" maxlength="255" class="required form-control" required="required" error-message="Contact person field is mandatory" ></div></td>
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
             
                                         <tr id="field_customer_email" class="field"><td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">E-mail</span></div></td><td><div class="element">
                                                    <input type="text" id="customer_email" name="customer_email" value="{{ isset($customers->customerEmail) ? $customers->customerEmail : '' }}" autocomplete="off" maxlength="255" class="required form-control @error('customer_email') error @enderror" required error-message="Customer mail is mandatory"></div></td></tr><tr id="field_customer_mobile" class="field"><td class=""><div class="label"><span class="text-danger icon-asterix"></span><span class="title">Mobile</span></div></td><td><div class="element">
                                                    <input type="text" id="customer_mobile" name="customer_mobile" value="{{ isset($customers->mobile) ? $customers->mobile : '' }}" autocomplete="off" maxlength="255" required class="required form-control" error-message="Customer mobile is mandatory"></div></td></tr>  
                                   
                                        <input type="hidden" name="customer_channel" value="sales" />
                                        <input type="hidden" id="customer_city" name="customer_city" value="Riyadh" >
                                        <input type="hidden" name="customer_sales_person" value="{{$saleperson}}" />
                                        <input type="hidden" id="customer_type_11" name="customer_type" value="1"   >
                                        
                                        <input type="hidden" id="addperson_mobile" name="addperson_mobile" value=""   >
                                        
                                        <input type="hidden" id="addperson_email" name="addperson_email" value=""   >
                                        
                                        
                                       
                                    </tbody>
                                </table>
                            </div>
                        </div>


                        
                          
                        <div class="buttonbar pull-right">
                            <div class="submit"><button type="button" id="submit_save" name="submit_save" class="btn waves-effect waves-light btn-rounded btn-success" >{{ isset($customers->customerName) ? 'Edit' : 'Submit' }}</button><button type="button" id="submit_cancel" class="btn waves-effect waves-light btn-rounded btn-danger" name="submit_cancel" onclick="FORM.cancel()">Cancel</button></div>
                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection

@section('pagescript')


<script>
   
   var selectedAddressType = []; 
    

   
    $(function () {



        $(document).on('click', '#addperson', function () {
            if ($(this).is(':checked')) {
                $('#fieldgroup_addperson').show();
            } else {
                $('#fieldgroup_addperson').hide();
            }

        });
        
         
         
         
         $(document).on('click','#submit_save',function(e){
           $("#addperson_email").val($("#customer_email").val());
           $("#addperson_mobile").val($("#customer_mobile").val());
         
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
                    errorMessage += "<b> Company name must be entered in english ( as per in BOR)</b><br/>";
                    $("#customer_name").addClass('form-control-danger');
                    $("#customer_name").parent('.element').addClass('has-danger')
                }
                

            if(isValid) {
              $("#customerForm").submit();
            } else {
              DIB.alert(errorMessage,'Error!!!!');    
            }
                    
         })
         
         
      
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
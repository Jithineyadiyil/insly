@extends('layouts.elite_fullwidth',['sidemenustatus' => array(),'countDetails'=>array(),'notificationCount'=>array() ] )


@section('content')
                                <div class="alert alert-danger" id="billError" >
	<button type="button" class="close" data-dismiss="alert">×</button>	
	The total bill amount and split amounts do not match!!!!
</div>
    <div class="row col-12 dpib-custom-form">
        <div class="col-md-12">
            <div class="card">
                      <div class="card-body">
                    <div class="insly-form">

                      
 {{ Form::open(array('route' => array('paymentsave'),'name' => 'paymentform','id'=>'paymentform','class'=>'dpib-scheduleform','method'=>'post','files'=>'true') ) }}
     @csrf

                        <div class="panel panel-default panel-dark">
                            <div class="panel-heading" id="fieldgroup_title_addaddress">
                                <!-- <div class="blocktitle"> -->
                                
                                <h3 class="panel-title">Policy Payments</h3>
                                
                                <!-- </div> -->
                                

                            </div>
                            <div class="panel-body" id="fieldgroup_addaddress">
                                <table class="insly-form" id="policy_schedule_table" border="1">
                                    <tbody>
                        
                                        <tr id="field_addaddress_address_1" class="field">
                                            
                                            <td><div class="element" style="background-color: red">
                                                    <div style="overflow: hidden">
                                                        <div style="float: left; width: 20%; padding-right: 10px"><label class="label-without-margins label-simple">Total bill amount:</label><br>
                                                            <input type="text" id="bill_amount" name="bill_amount" value="" autocomplete="off" style="width: 100%"  class='form-control' required>
                                                        </div>
                                                        <div style="float: left; width: 20%; padding-right: 10px"><label class="label-without-margins label-simple">Bill Date</label><br>
                                                            <input type="date" id="schedule_end_1" name="bill_date" value="" autocomplete="off" style="width: 100%" class='form-control' required>
                                                        </div>
                                                        <div style="float: left; width: 35%; padding-right: 10px"><label class="label-without-margins label-simple">Description</label>
                                                            <textarea id="schedule_note_1" name="bill_description" wrap="soft" rows="4" class='form-control'></textarea>
                                                            
                                                        </div>
                                                        <div style="float: left; width: 20%; padding-right: 10px;margin-top:75px"><label class="label-without-margins label-simple"></label>
                                                            <input type="file" name="invoice_file" value=""/>
                                                            
                                                        </div>
                                                    </div>
                                                   
                                                </div>
                                            </td>
                                        </tr>
                                        <tr><td colspan="3" style="text-align: center;background-color: #01C0C8">Payment Breakdown <button type="button" class="btn waves-effect waves-light btn-rounded btn-warning d-none d-lg-block m-l-10" style="float:right" id="addschedule"><i class="fa fa-plus-circle"></i> Add more</button></td></tr>
                                        <tr id="field_addaddress_address_1" class="field">
                                            
                                            <td><div class="element">
                                                    <div style="overflow: hidden">
                                                        <div style="float: left; width: 20%; padding-right: 10px" class=""><label class="label-without-margins label-simple">Policy No:</label><br>
                                                            <input type="text" id="policy_number_1" name="policy_number[]" value="" autocomplete="off" style="width: 100%"  class='form-control dev_find_customer' data-update="1" required>
                                                            <span class="text-danger" id="policy_number_error_1" style="margin-left: 36px;display:none">Policy number is wrong!!!!!!!!!</span>
                                                        </div>
                                                        <div style="float: left; width: 43%; padding-right: 10px"><label class="label-without-margins label-simple">Amount</label><br>
                                                            <input type="text" id="policy_payment_1" name="policy_payment[]" value="0" autocomplete="off" style="width: 100%" class='form-control split_amount' value="0.0" required>
                                                        </div>
                                                        <div style="float: left; width: 33%; padding-right: 10px"><label class="label-without-margins label-simple">Customer name</label><br>
                                                            <input type="text" id="policy_customer_1" name="policy_customer[]" value="" autocomplete="off" style="width: 100%" maxlength="10" class='form-control' disabled="disabled" >
                                                            <input type="hidden" id="policy_customer_id_1" name="policy_customer_id[]" value="" autocomplete="off" style="width: 100%"  class='form-control' >
                                                            <input type="hidden" id="policy_id_1" name="policy_id[]" value="" autocomplete="off" style="width: 100%"  class='form-control dev-policy-list' data-count=1>
                                                        </div>
                                                    </div>
                                                   
                                                </div>
                                            </td>
                                        </tr>
                                    
    
                                </table>
                   
                                
                            </div>
                        </div>

                 <div class="buttonbar pull-right" style="margin-top: 30px">
            <div class="submit"><button type="submit" id="submit_save" name="submit_save" class="submit_policy btn waves-effect waves-light btn-rounded btn-success" >Create</button><button type="button" id="submit_cancel" name="submit_cancel" onclick="FORM.cancel()" class='btn waves-effect waves-light btn-rounded btn-danger'>Cancel</button></div>
        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

<script id='policy_scedule_template' type='text/template'>
    

       <tr id="field_addaddress_address_<%- iCount %>" class="field extraSchedule">
                                          
                                            <td>
                                                <div class="element">
                                                    <div style="overflow: hidden">
                                                        <div style="float: left; width: 20%; padding-right: 10px"><label class="label-without-margins label-simple">Policy no:</label><br>
                                                            <input type="text" id="policy_number_<%- iCount %>" name="policy_number[]" value="" autocomplete="off" style="width: 100%"  class='form-control dev_find_customer' data-update="<%- iCount %>" required>
                                                        <span class="text-danger" id="policy_number_error_<%- iCount %>" style="margin-left: 36px;display:none">Policy number is wrong!!!!!!!!!</span>
                                                        </div>
                                                        <div style="float: left; width: 43%; padding-right: 10px"><label class="label-without-margins label-simple">Amount</label><br>
                                                            <input type="text" id="policy_payment_<%- iCount %>" name="policy_payment[]" value="0" autocomplete="off" style="width: 100%" class='form-control split_amount' required>
                                                        </div>
                                                        <div style="float: left; width: 35%; padding-right: 10px"><label class="label-without-margins label-simple">Customer:</label><br>
                                                            <input type="text" id="policy_customer_<%- iCount %>" name="policy_customer[]" value="" autocomplete="off" style="width: 100%" class='form-control' disabled="disabled" >
                                                            <input type="hidden" id="policy_customer_id_<%- iCount %>" name="policy_customer_id[]" value="" autocomplete="off" style="width: 100%"  class='form-control' >
                                                            <input type="hidden" id="policy_id_<%- iCount %>" name="policy_id[]" value="" autocomplete="off" style="width: 100%"  class='form-control dev-policy-list' data-count=<%- iCount %>>
                                                        </div>
                                                    </div>
                                                    <i class='fas fa-times-circle text-danger delete_schedule' style='float:right' data-toggle="tooltip" title="" data-original-title="Remove" remove-id="field_addaddress_address_<%- iCount %>"></i>
                                                </div>
                                            </td>
                                        </tr>    
    
    
</script>


@endsection
@section('customscript')
<script src="{{ asset('elitedesign/assets/node_modules/bootstrap-select/bootstrap-select.min.js') }}"></script>

@endsection
@section('pagescript')


<script>
   
   
    $(function () {
$("#billError").hide();
  
$(document).off('click', '#addschedule');
        $(document).on('click', '#addschedule', function () {
          var template = _.template($("#policy_scedule_template").html());
          var rand = _.random(0, 100);
          var result = template({iCount:rand});

        $('#policy_schedule_table tr:last').after(result);
         $('[data-toggle="tooltip"]').tooltip();
        $('#field_addaddress_address_'+rand).focus();
    
        $(window).scrollTop($("#policy_schedule_table").height());
        
        });
        
        
        $(document).off('click', '.delete_schedule');
        $(document).on('click', '.delete_schedule', function () {
            removeId = $(this).attr('remove-id');
                $('#'+removeId).remove();
       
             
        });
        
         $(document).off('blur', '.dev_find_customer');
        $(document).on('blur', '.dev_find_customer', function () {
            var updatenumber = $(this).data('update');
           
           if($.trim($(this).val()) !='') {
                       $.ajax({
            url: "{!! route('findcustomer') !!}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "post",
            data: {'policynumber': $(this).val()}

        }).done(function (data) {
            if (data.status) {
             
             $('#policy_customer_'+updatenumber).val(data.customerName);
              $('#policy_customer_id_'+updatenumber).val(data.customerId);
               $('#policy_id_'+updatenumber).val(data.policyId);
            } else {
            $('#policy_customer_'+updatenumber).val('');
              $('#policy_customer_id_'+updatenumber).val('');
               $('#policy_id_'+updatenumber).val('');
            
             }
            

        });  
               
           } 
          
             
        }); 
        
                 $("form#paymentform").submit(function( event ) {
                 var totalSplitamount = 0;
                        $(".split_amount").each(function(){
                           totalSplitamount =  parseFloat(totalSplitamount) + parseFloat($(this).val());
                           
                 });
                 
                 
                 var actualTotalbillamount = parseFloat($("#bill_amount").val()).toFixed(2);
                 var totalsplitfixed = parseFloat(totalSplitamount).toFixed(2);
                  
                  if(totalsplitfixed !== actualTotalbillamount) {
                   $("#billError").show();
                    event.preventDefault();
                  } else {
                     $("#billError").hide();
                    }
                    
                    
                     $(".dev-policy-list").each(function() {
                           //change the color of input field and prevent the form submit with reason.
                           var iCount = $(this).data('count');
                           if($(this).val() =='') {
                             event.preventDefault();
                            $(this).parents('.field').addClass('error has-error');
                            
                            $("#policy_number_error_"+iCount).show();
                           
                            } else {
                             $(this).parents('.field').removeClass('error has-error')
                             $("#policy_number_error_"+iCount).hide();
                            }
                           
                     });
                         
                     
                });  
        
        
        
        
        
    
      
    })
    

</script>
@endsection
@extends('layouts.elite',['notificationCount'=>0 ] )
@section('headtitle')
<h3 class="text-blue bold">Open balance</h3>
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        {{ Form::open(array('route' => 'saveopenbalanceentry', 'name' => 'salesrequestfilter','id'=>'salesrequestfilter','class'=>'') ) }}
        <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Add open balance</h4>
                                <div id="education_fields"></div>
                                <div class="row">
                                    <div class="col-sm-3 nopadding">
                                        <div class="form-group">
                                            <input type="text" class="form-control customer_name" id="customername" name="customername" value="" placeholder="Customer name" selected-id='' required="required">
                                             <input type='hidden' name='customerId' id='customerId' value="" />
                                        </div>
                                    </div>
                                    <div class="col-sm-2 nopadding">
                                        <div class="form-group">
                                            <select id="policy" name="policynumber" selected_id="" class='form-control' required="required">
                                                <option value=''>--- Select policy---</option>
                                                    </select>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-1 nopadding">
                                        <div class="form-group">
                                            <input type="text" class="form-control dpib-balance-update" id="debit_amount" name="debit_amount" value="" placeholder="Debit amount" cash-type='1'>
                                        </div>
                                    </div>
                                    <div class="col-sm-1 nopadding">
                                        <div class="form-group">
                                            <input type="text" class="form-control dpib-balance-update" id="credit_amount" name="credit_amount" value="" placeholder="Credit amount" cash-type='2'>
                                        </div>
                                    </div>
                                    <div class="col-sm-1 nopadding">
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="balance" name="balance" value="" placeholder="Balance" readonly="readonly">
                                        </div>
                                    </div>
                                    <div class="col-sm-1nopadding">
                                        <div class="form-group">
                                            <input type="date" class="form-control" id="transactiondate" name="transactiondate" value="{{date("Y-m-d")}}" placeholder="" required="required">
                                             
                                        </div>
                                    </div>
                                     <div class="col-sm-2 nopadding">
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="Degree" name="description" value="" placeholder="Description">
                                        </div>
                                    </div>

                                </div>
                                <button type="submit" id="dib_balance_submit" class="btn btn-success mr-2 btn-generate-report" disabled="true">Save</button>
                            <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('openbalancelist')}}'>Cancel</button>
                            </div>
                        </div>
                    </div>
                </div> 
         {{ Form::close() }}
    </div>
</div>






@endsection


@section('customscript')  


<script src="{{ asset('elitedesign/assets/node_modules/dff/dff.js') }}"></script>



@endsection

 @section('pagescript')   
   
<script>
    var columnDefs = [];
    var columnDefs1 = [];
    var columnDefs2 = [];
    
    var complaintTable;
    var endorsementTable = '';
    var allProductionTable = '';
    var roleArray = @json(Auth::user()->roles);
   $(function(){

   
        
        
        
        
        
        
        
        $("#filterCancel").on('click',function(){
           
         window.location.href = "{!! route('openbalancelist')  !!}";
           
       })


       
    
    
      $("#customername").autocomplete({
  disabled: false,
   position: { my : "right top", at: "right bottom" },
      source: function( request, response ) {
        $.ajax( {
          url: '{!! route("seachcustomer",["customer"]) !!}',
          headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          dataType: "json",
          data: {
            search: request.term
          },
          success: function( data ) {
 
                    
                    
        response($.map(data, function (item)
                    {
                        return{
                            label: item.name,
                            value: item.id,
                            id:item.name
                           
                        }
                    }))

          }
        } );
      },
      minLength: 2,
      select: function( event, ui ) {
          $('#customername').val(ui.item.label); // display the selected text
          $('#customerId').val(ui.item.value);
          $('#customername').attr('selected-id',ui.item.value);
           $("#customerId").trigger('change');
   
   return false;
      }
    } );
    
    //get policy data of the customer
    
        $(document).off('change', '#customerId');
    $(document).on('change', '#customerId', function () {
        $.ajax({
            url: "{!! route('clientpolicies') !!}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "post",
            data: {'customer_id': $(this).val(), 'selectedoption': '','activeFlag':true}

        }).done(function (data) {
            if (data.status) {
                $("#policy").empty().html(data.optionstring);
                $("#policy").val($("#policy").attr('selected_id'))
            }

        });

    });
    $(document).off('blur', '.dpib-balance-update');
    $(document).on('blur', '.dpib-balance-update', function () {
        var intRegex = /^\d+$/;
        var floatRegex = /^((\d+(\.\d *)?)|((\d*\.)?\d+))$/;
        var replacedvalue =0;
        $("#dib_balance_submit").prop('disabled',true);
        if($(this).attr('cash-type') == 1) {
            balance = $(this).val();
            replacedvalue = balance.replace(/(\d+),(?=\d{3}(\D|$))/g, "$1");
            $("#balance").val(replacedvalue);
            $(this).val(replacedvalue);
            if(intRegex.test(balance) || floatRegex.test(balance)) {
             $(this).parent('.form-group').removeClass('has-danger');
            
            } else {
                $(this).parent('.form-group').addClass('has-danger');
            }
            
            $("#credit_amount").val(0);
        } else {
           
            balance = $(this).val();
            
            replacedvalue = balance.replace(/(\d+),(?=\d{3}(\D|$))/g, "$1");
            if(intRegex.test(replacedvalue) || floatRegex.test(replacedvalue)) {
               $(this).parent('.form-group').removeClass('has-danger'); 
               
            } else {
               $(this).parent('.form-group').addClass('has-danger');
            }
            balance = -1*replacedvalue;
            $("#balance").val(balance) ; 
             $("#debit_amount").val(0);
             $(this).val(replacedvalue);
             
        }
        if(replacedvalue >0  ) {
          $("#dib_balance_submit").prop('disabled',false);  
        } else {
            $("#dib_balance_submit").prop('disabled',true);  
        }
        
        

    });
    
   
    
    
    
       
   });
   




</script>



@endsection
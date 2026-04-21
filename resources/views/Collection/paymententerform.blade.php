@extends('layouts.elite',['notificationCount'=>0 ] )
@section('headtitle')
<h3 class="text-blue bold">Payment</h3>
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        {{ Form::open(array('route' => 'savepayment', 'name' => 'salesrequestfilter','id'=>'salesrequestfilter','class'=>'') ) }}
        <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Add Payment</h4>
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

                                                    </select>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-2 nopadding">
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="amount" name="amount" value="" placeholder="amount" required="required" >
                                        </div>
                                    </div>

                                    
                                    <div class="col-sm-2 nopadding">
                                        <div class="form-group">
                                            <input type="date" class="form-control" id="Degree" name="transactiondate" value="{{date("Y-m-d")}}" placeholder="" required="required">
                                             
                                        </div>
                                    </div>
                                     <div class="col-sm-3 nopadding">
                                        <div class="form-group">
                                            <input type="text" class="form-control" id="Degree" name="description" value="" placeholder="Description">
                                        </div>
                                    </div>

                                </div>
                                <button type="submit" id="dib_payment_submit" class="btn btn-success mr-2 btn-generate-report" disabled>Save</button>
            <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('paymententryform')}}'>Cancel</button>
                            </div>
                        </div>
                    </div>
                </div> 
         {{ Form::close() }}
    </div>
</div>






@endsection


@section('customscript')  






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

       $("#salesrequestfilter" ).submit(function( event ) {

                                    var isValid = true;
                                    
//                                    if(!$('#inceptioncheck' ).is(":checked") && !$('#duedatecheck' ).is(":checked") && !$('#enddatecheck' ).is(":checked")){
//                                      isValid = false;  
//                                     $(".alert-warning").show();
//                                    }
                                                                                           if(isValid) {
                                                                                           return;
                                                                                          }
                                                event.preventDefault();
});
        
        
        
        
        
        
        
        
        $("#filterCancel").on('click',function(){
           
         window.location.href = "{!! route('paymententryform')  !!}";
           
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
   
       $(document).off('blur', '#amount');
    $(document).on('blur', '#amount', function () {
        
             balance = $(this).val();

            replacedvalue = balance.replace(/(\d+),(?=\d{3}(\D|$))/g, "$1");
            $('#amount').val(replacedvalue);
        var intRegex = /^\d+$/;
        var floatRegex = /^((\d+(\.\d *)?)|((\d*\.)?\d+))$/;             
        if(intRegex.test($("#amount").val()) || floatRegex.test($("#amount").val())) {
          $("#dib_payment_submit").prop('disabled',false); 
          $(this).parent('.form-group').removeClass('has-danger');
        } else {
            $("#dib_payment_submit").prop('disabled',true);  
            $(this).parent('.form-group').addClass('has-danger');
        }
            
  
       

    });
    
    
    
       
   });
   




</script>



@endsection
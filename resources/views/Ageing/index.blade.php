@extends('layouts.elite',['notificationCount'=>0 ] )
@section('headtitle')
<h3 class="text-blue bold">Aging report </h3>
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Filters</h4>


        {{ Form::open(array('route' => 'exportageingreport', 'name' => 'ageingreport','id'=>'ageingreport','class'=>'') ) }}

        <div class="form-group row ui-widget">
            <label for="customer_name" class="col-2 col-form-label">Customer</label>
            <div class="col-10">
                {{ Form::select('customer_id', [''=>'---- Select customer ----']+$allCustomers, '',array('name'=>'customer_id','id' =>'customer_id','class'=>'form-control','error-message' =>"Insurance company field is mandatory",'style'=>'width:100%'))}}

            </div>

        </div>  
        
        <div class="form-group row">
            <label for="example-email-input" class="col-2 col-form-label">Policy</label>
            <div class="col-10">
              
                    <select id="customer_policies" name="customer_policies" selected_id="" class='form-control'>

                        <option value="" >--Select policy--</option>

                    </select>
                
            </div>
        </div>
        <div class="form-group row">
                <label for="example-email-input" class="col-2 col-form-label">Insurer</label>
                <div class="col-10">
                
                    {{ Form::select('insurer', [''=>'---Select---']+ $insuranceCompanies,  isset($formData['insurer']) ? $formData['insurer'] : '' ,array('id' =>'insurer','class'=>'custom-select col-12','error-message' =>"Insurer field is mandatory" ))}}  
                </div>
            </div>


        
             <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Due date</label>
                <div class="col-5">
                    <input class="form-control" type="date" value="{{date("Y-m-d")}}" id="startDate" name='due_date'>
                </div>
                
            </div>
           <div class="form-group row">
            <label for="example-email-input" class="col-2 col-form-label">Status</label>
            <div class="col-10">
              
                    <select id="policy_status" name="policy_status" selected_id="" class='form-control'>

                        <option value="" >--Select --</option>
                        <option value="1" >Active</option>
                        <option value="0" >In active</option>

                    </select>
                
            </div>
        </div>
        
                  <div class="form-group row">
            <label for="example-email-input" class="col-2 col-form-label">Download type</label>
            <div class="col-10">
              
                    <select id="download_type" name="download_type"  class='form-control'>

                        <option value=1 >Excel</option>
                        <option value=2 >PDF</option>

                    </select>
                
            </div>
        </div>





        <button type="submit" class="btn btn-success mr-2 btn-generate-report">Download report</button>
        <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('ageingreport')}}'>Clear</button>

        {{ Form::close() }}
    </div>
</div>




@endsection





@section('pagescript')   

<script>
$(function(){
    $("#customer_id").select2({dropdownParent: $("body")});
    $("#insurer").select2({dropdownParent: $("body")});
    $(document).off('change', '#customer_id');
    $(document).on('change', '#customer_id', function () {
      if($(this).val() !=='') {
        $.ajax({
            url: "{!! route('clientpolicies') !!}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "post",
            data: {'customer_id': $(this).val(), 'selectedoption': '','allFlag':true}

        }).done(function (data) {
            if (data.status) {
                $("#customer_policies").empty().html(data.optionstring);
                $("#customer_policies").val($("#complaint_policy").attr('selected_id'))
                $("#customer_policies").select2({dropdownParent: $("#ageingreport")});
            } else {
              $("#customer_policies").empty().html("<option value=''>---Select policy----</option>");
               $("#customer_policies").select2({dropdownParent: $("#ageingreport")});
            }

        });  
      } 
        

    });
    
    
    

$("#ageingreport").submit(function(event) {

    var isValid = true;

    if (isValid) {
    return;
    }
    event.preventDefault();
});
$("#filterCancel").on('click', function(){

    window.location.href = "{!! route('ageingreport')  !!}";
});


});





</script>



@endsection
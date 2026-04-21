
@extends((in_array('CUSTOMER_MANAGER', Auth::user()->roles) ||  in_array('CUSTOMER_OFFICER', Auth::user()->roles))? 'layouts.elite_client'  :'layouts.elite_fullwidth' )


@section('content')


<div class="card">
    <div class="card-body">
        <h4 class="card-title">Filters</h4>
    <div class="alert alert-warning alert-block" style='display:none'>
                <button type="button" class="close" data-dismiss="alert">×</button>	
                <strong>Please select date period!!!!</strong>
        </div>
  
            {{ Form::open(array('route' => 'endorsementrequestsla', 'name' => 'operationrequestslafilter','id'=>'operationrequestslafilter','class'=>'') ) }}
            
                 <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Date period</label>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['startdate']) && $formData['startdate'] !='' ) ? date('Y-m-d', strtotime($formData['startdate'])) :date('Y-m-d') }}" id="startdate" oninvalid="this.setCustomValidity('Must select a  date range for process')" oninput="setCustomValidity('')" name='startdate' >
                </div>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['enddate']) && $formData['enddate'] !='' ) ? date('Y-m-d', strtotime($formData['enddate'])) :date('Y-m-d') }}" id="enddate" oninvalid="this.setCustomValidity('Must select a  date range for process')" oninput="setCustomValidity('')" name='enddate' >
                </div>
                <div class="col-1">
                    <input class="form-control checkbox-custom-width" type="checkbox" value="1" id="inceptioncheck" {{ (isset($formData['inceptioncheck']) && $formData['inceptioncheck'] !='' ) ? 'checked' :'' }} name='inceptioncheck' >
                </div>
            </div>
       
            
            <div class="form-group row ui-widget">
                <label for="customer_name" class="col-2 col-form-label">Customer</label>
                <div class="col-10">
                    <input  class='form-control' name='search' id="customer_name">
                    <input type='hidden' name='customerId' id='customerId' value=0 />
                    
                </div>
                
            </div>
           
            <div class="form-group row">
                <label for="example-email-input" class="col-2 col-form-label">Type</label>
                <div class="col-10">
                
                    {{ Form::select('endorsement_type', [''=>'---Select---']+ $typeArray,  '' ,array('id' =>'endorsement_type','class'=>'custom-select col-12','error-message' =>"Gender field is mandatory" ))}}  
                </div>
            </div>
           
            
            <button type="submit" class="btn btn-success mr-2">Generate report</button>
            <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('endorsementrequestslafilter')}}'>Cancel</button>

       {{ Form::close() }}
    </div>
</div>




@endsection



@section('pagescript')

<script>

    var roleArray = @json(Auth::user()->roles);  
$(function(){
    
    
  $("#customer_name").autocomplete({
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
          $('#customer_name').val(ui.item.label); // display the selected text
          $('#customerId').val(ui.item.value);
   
   return false;
      }
    } );
    
           $("#operationrequestslafilter" ).submit(function( event ) {

                                    var isValid = true;
                                    
                                    if(!$('#inceptioncheck' ).is(":checked") ){
                                      isValid = false;  
                                     $(".alert-warning").show();
                                    }
                                                                                           if(isValid) {
                                                                                           return;
                                                                                          }
                                                event.preventDefault();
});
        
        
        
        
        
        
        
        
        $("#filterCancel").on('click',function(){
           
         window.location.href = "{!! route('endorsementrequestslafilter')  !!}";
           
       })
    
    
    
   
    
    
    
  } );  
  

   
    
    



</script>
@endsection
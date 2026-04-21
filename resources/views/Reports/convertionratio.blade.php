@extends('layouts.elite',['notificationCount'=>0 ] )
@section('headtitle')
<h3 class="text-blue bold">Conversion ratio report </h3>
@endsection

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Filters</h4>
        <div class="alert alert-warning alert-block" style='display:none'>
                <button type="button" class="close" data-dismiss="alert">×</button>	
                <strong>Please select any period!!!!</strong>
        </div>
  
            {{ Form::open(array('route' => 'conversionratioexport', 'name' => 'salesrequestfilter','id'=>'salesrequestfilter','class'=>'') ) }}
            
              <div class="form-group mt-5 row">
                <label for="example-text-input" class="col-2 col-form-label">Date period</label>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['startdate']) && $formData['startdate'] !='' ) ? date('Y-m-d', strtotime($formData['startdate'])) :date('Y-m-d') }}" id="startdate"  name='startdate' >
                </div>
                <div class="col-4">
                    <input class="form-control" type="date" value="{{ (isset($formData['enddate']) && $formData['enddate'] !='' ) ? date('Y-m-d', strtotime($formData['enddate'])) :date('Y-m-d') }}" id="enddate"  name='enddate' >
                </div>
                <div class="col-1">
                    <input class="form-control checkbox-custom-width" type="checkbox" value="1" id="inceptioncheck" {{ (isset($formData['inceptioncheck']) && $formData['inceptioncheck'] !='' ) ? 'checked' :'' }} name='inceptioncheck' >
                </div>
            </div>

            
            
            
            <button type="submit" class="btn btn-success mr-2 btn-generate-report">Generate report</button>
            <button type="button" class="btn btn-dark" id='filterCancel' redirectUrl='{{ route('conversionratioreport')}}'>Cancel</button>

       {{ Form::close() }}
    </div>
</div>




@endsection





 @section('pagescript')   
   
<script>

    var roleArray = @json(Auth::user()->roles);
   $(function(){
       
       $("#salesrequestfilter" ).submit(function( event ) {

                                    var isValid = true;
                                    
                                    if(!$('#inceptioncheck' ).is(":checked") && !$('#duedatecheck' ).is(":checked") && !$('#enddatecheck' ).is(":checked")){
                                      isValid = false;  
                                     $(".alert-warning").show();
                                    }
                                                                                           if(isValid) {
                                                                                           return;
                                                                                          }
                                                event.preventDefault();
});
        
        
        
        
        
        
        
        
        $("#filterCancel").on('click',function(){
           
         window.location.href = "{!! route('financeproductionreport')  !!}";
           
       });


   });
   




</script>



@endsection
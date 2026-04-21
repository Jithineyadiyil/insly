@extends('layouts.elite',[ ] )

@section('headtitle')
Revenue Analysis
@endsection




@section('content')




<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Revenue analysis</h4>
                <input type="date" name="startdate" id="startdate" value="{{date('Y-m-01')}}" class="form-control" style="width:20%"/>
                
                <input type="date" name="enddate" id="enddate" value="{{date('Y-m-t')}}" class="form-control" style="width:20%"/>
                

                <button class='btn btn-primary' id='filter_sales_revenue'>Filter</button> <button class='btn btn-secondary' id='export_sales_revenue'>Export</button>

<span style="color:red;margin-left:20px;display:none" id="dateerrormsg">Error: Start date should be less than or equal to end date!!!</span>
            </div>
            
           <div id="dpib_sales_revenue">
                   @include('RevenueAnalysis.revenuetemplate',['firstarray'=>$firstarray,'secondarray'=>$secondarray,'thirdarray'=>$thirdarray])                  
                    
                </div>
            
       

             </div>
    </div>
    
</div>

@endsection


@section('customscript')
<!-- slimscrollbar scrollbar JavaScript -->
<script src="{{ asset('elitedesign/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>

<!--stickey kit -->


<!-- This is data table -->


@endsection



@section('pagescript')
<script>
 
                                             $(function () {
                                                 
          $(document).off('click', '#filter_sales_revenue');
        $(document).on('click', '#filter_sales_revenue', function () {
           var startdate = $("#startdate").val();
           var enddate = $("#enddate").val();
           $("#dateerrormsg").hide();

               
                        if (startdate !== '' && enddate !== '') {
                            let start = new Date(startdate);
                            let end = new Date(enddate);

                            if (start > end) {
                                $("#dateerrormsg").show();
                                return; // Stop execution if the date range is invalid
                            }
                        } 
           
          
        $(".preloader").show();
        
        $.ajax({
                                 url: "{!! route('salesrevenuefilter') !!}",
                                  headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                 type: "post",
                                 data:{'startdate':startdate,'enddate':enddate}

                               })  .done(function (data) {
                $(".preloader").hide();
                if(data.status) {
                   $("#dpib_sales_revenue").html('');
                   $("#dpib_sales_revenue").html(data.content);  
                }
               
               


            });

        });  
        
                        $(document).off('click', '#export_sales_revenue');
                    $(document).on('click', '#export_sales_revenue', function () {
                        var startdate = $("#startdate").val();
                        var enddate = $("#enddate").val();
                        let linkString = "{{ route('salesrevenueanalysisexport') }}"; // Blade syntax corrected

                        $("#dateerrormsg").hide();

               
                        if (startdate !== '' && enddate !== '') {
                            let start = new Date(startdate);
                            let end = new Date(enddate);

                            if (start > end) {
                                $("#dateerrormsg").show();
                                return; // Stop execution if the date range is invalid
                            }
                        } 

                        window.location.href = linkString + "?startdate=" + startdate + "&enddate=" + enddate;
                        
                });


        });




</script>





@endsection

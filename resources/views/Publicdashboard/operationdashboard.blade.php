@extends('layouts.fullwidth' )

@section('content')


<div id="myCarousel" class="carousel slide row" data-bs-ride="carousel" >

    <div class="carousel-inner" >
      <div class="carousel-item active" style='height:1100px;' >
          <div class="row" style="margin:30px 50px">
              <div class="col-md-12" >
                <table class="table color-table primary-table color-bordered-table" >
        <tr>
            <th style="width:100%"><h2>Operation Requests</h2></th>
            
        </tr>
        <tr>
            <td style="height:100px">
                 <div class="row">
                 <div class="col-lg-3 col-md-6">
         <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Open</div>
                                        <div class="soc-content">
                                            <div class="col-12 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['open']}}</a></span></h3>
                                               </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
             
             <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Under process</div>
                                        <div class="soc-content">
                                            <div class="col-12 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['underprocess']}}</a></span></h3>
                                                </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                                  <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Pending with client/Insurer</div>
                                        <div class="soc-content">
                                            <div class="col-12 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['pending']}}</a></span></h3>
                                               </div>
                                          
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
              <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Completed</div>
                                        <div class="soc-content">
                                            <div class="col-12 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['completed']}}</a></span></h3>
                                                </div>
                                       
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>      
                     
                     
                 </div></td></tr>
        <tr>
            <td>
                     
                    <div class="table-responsive">
                                    
                                  
               <table class="table color-table primary-table color-bordered-table primary-bordered-table bor-table" style="line-height:2.25;font-size:26px">
                                         <thead>
                           <tr>
                            <th  class="nowrap">Name</th>
                            <th  class="nowrap">Open</th>
                            <th  class="nowrap">Under process</th>                           
                            <th  class="nowrap">Completed</th>
                            <th  class="nowrap">Closed</th>
                            
                            
                        </tr>
                        @foreach($claimDetails['countArray'] as $key => $countarray)
                        
                      
                                   <tr>
                            <td>{{$key}}</td>
                            <td>{{$countarray[1]}}</td>
                            <td>{{$countarray[2]}}</td>                         
                            <td>{{$countarray[3]}}</td>
                            <td>{{$countarray[4]}}</td>
                            
                            
                       
                            
                            
                        </tr>
                        @endforeach
                    </thead>
                   
                                    </table>
           </div> 
                
            </td>
            
        </tr>
        
        
        
                </table>
                  
              </div> 
              
             
          </div>
          
          
          
          
          
          


      </div>
        
        
      <div class="carousel-item" style='height:1100px' >
          <div class="row" style="margin:30px 80px">
              <div class="col-md-12" >
                <table class="table color-table primary-table color-bordered-table" >
        <tr>
            <th style="width:100%"><h2>Claims</h2></th>
            
        </tr>
        <tr>
            <td style="height:100px">
                 <div class="row">
                <div class="col-lg-6 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Open</div>
                                        <div class="soc-content">
                                            <div class="col-12 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$claimDetails['open']}}</a></span></h3>
                                                </div>
                                       
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                 
                     
            
       
       
                
                  <div class="col-lg-6 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Completed</div>
                                        <div class="soc-content">
                                            <div class="col-12 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$claimDetails['closed']}}</a></span></h3>
                                                </div>
                                       
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
                
            </td>
            
        </tr>
        
        <tr>
            <th style="width:100%"><h2>Complaints</h2></th>
            
        </tr>
        <tr>
            <td style="height:100px">
                 <div class="row">
                <div class="col-lg-6 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Open</div>
                                        <div class="soc-content">
                                            <div class="col-12 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$complaintdetails['open']}}</a></span></h3>
                                                </div>
                                       
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                 
                     
            
       
       
                
                  <div class="col-lg-6 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Completed</div>
                                        <div class="soc-content">
                                            <div class="col-12 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$complaintdetails['closed']}}</a></span></h3>
                                                </div>
                                       
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
                
            </td>
            
        </tr>
        
        
                </table>
                  
              </div> 
              
             
          </div>

       
      </div>
        
 
    </div>

  </div>






















<!------------------------------------------------------------------------------------- OWN EVENENT DEAILS DISPLAY POPUP                                 -->


<!--------------------------------------------------------------------------------------------------------- OWN EVENENT DEAILS DISPLAY POPUP                                 -->








@endsection

@section('customcss')

<!--<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist-init.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css') }}" rel="stylesheet">-->


<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist-init.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/dist/css/pages/easy-pie-chart.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/dist/css/pages/easy-pie-chart.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/dist/css/carousel.css') }}" rel="stylesheet">
<style>
    @media (min-width: 1200px) {
    .container,.container-lg,.container-md,.container-sm,.container-xl {
        max-width: 1898px;
    }
    
    } 
    
    
    
    .ui-widget-header,.ui-state-default, ui-button {
        background:#4AA8E4;
        border: 1px solid #b9cd6d;
        color: #FFFFFF;
        font-weight: bold;
    }
    
 
        .bor-graph .ct-series-b .ct-bar, .ct-series-b .ct-line, .ct-series-b .ct-point, .ct-series-b .ct-slice-donut {
             stroke: goldenrod !important;
        }
        .bor-graph .ct-series-a .ct-bar {
        /* Colour of your bars */
        stroke: green !important;
     /* The width of your bars */
  
}
.bor-table th, .table td {
    padding: 1rem;
    
}
.label-success {
   background-color: #00c292;
    color:#fff;
    width:100px;
}
    .h3-size {
 font-size: 2.5rem;   
}
#requestdashboard .card{
    height:250px;
}
#requestdashboard .social-widget .soc-content div {
    padding: 39px;
}


</style>
@endsection


@section('customscript')
<!-- slimscrollbar scrollbar JavaScript -->
<script src="{{ asset('elitedesign/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>


<!-- This is data table -->

<script src="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.js') }}"></script>
<script src=" {{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.min.js') }}"></script>

<!--<script src="{{ asset('elitedesign/assets/node_modules/jquery.easy-pie-chart/dist/jquery.easypiechart.min.js') }}"></script>-->
<!--<script src="{{ asset('elitedesign/assets/node_modules/jquery.easy-pie-chart/easy-pie-chart.init.js') }}"></script>-->

<!--<script src="../assets/node_modules/jquery.easy-pie-chart/dist/jquery.easypiechart.min.js"></script>
<script src="../assets/node_modules/jquery.easy-pie-chart/easy-pie-chart.init.js"></script>-->

<script src="{{ asset('elitedesign/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>

<script src="{{ asset('elitedesign/assets/node_modules/Chart.js/Chart.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0"></script>


@endsection



@section('pagescript')
<script>
                                 




 
                                             $(function () {
                $('#myCarousel').carousel({
      interval:15000,
      wrap:true,
      
       pause:"false",
      ride:'carousel'
      

    })
        



 //document.body.style.zoom = "55%";
    setInterval(function(){ reload_page(); },5*60000);
                                             });                                        



 
 function reload_page()
 {
    window.location.reload(true);
   // window.location.href = $("#nextUrl").val();

  
 }

</script>





@endsection

@extends('layouts.fullwidth' )

@section('content')




<div class="row" id="bordashboard">
    <div class="col-lg-12">
        <div class="card">
        
           
            
       
            <div class="col-md-12" id="sales-target-analysis">
  
    <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
        <tr>
            <th style="width:50%">Sales  Targets - BOR ({{date('F')}})</th>
            <th style="width:50%">Sales  Targets - Premium ({{date('F')}})</th>
            
            
        </tr>
        <tr>
            <td style="height:100%">
                 <div class="table-responsive">
                                    
                            
               <table class="table color-table primary-table color-bordered-table primary-bordered-table bor-table" >
                               
                   <thead>
                                            
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Sales person</th>
                                                 
                                                <th style="text-align:center">Achieved</th>                                               
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                             
                                            
                                            @if(count($totalBorDetails) > 0)
                                        
                                      
                                            @foreach($totalBorDetails as $key =>$borDetails)
                                             
                                            @php
                                                   
                                                    $totalBOR = 0;
                                                   
                                            
                                                     $totalBOR =  $borDetails["totalborCount"][1] +  $borDetails["totalborCount"][3]; 
                                                
                                                
                                            @endphp
                                             
                                            <tr>
                                                <td style="border:1px solid #000">{{$borDetails['name']}}</td>                                                                                               
                                         
                                                
                                          
                                                
<!--                                                 <td style="border:1px solid #000"><span class='label label-success text-center'>{{ number_format(round(($totalBOR/$borDetails['totalbortargets'])*100), 0, '.', ',')}}&percnt;</span></td> -->
                                                  <td style="border:1px solid #000">
                                                      
                                        <div ><span class="text-danger">{{ number_format(round(($totalBOR/$borDetails['totalbortargets'])*100), 0, '.', ',')}}% </span><i class="fa fa-level-up text-success"></i></div>
                                                <div class="progress">
                                                    <div class="progress-bar bg-info" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width:{{ number_format(round(($totalBOR/$borDetails['totalbortargets'])*100), 0, '.', ',')}}%; height: 6px;"> <span class="sr-only">{{ number_format(round(($totalBOR/$borDetails['totalbortargets'])*100), 0, '.', ',')}}% Complete</span></div>
                                                </div>
                                                  
                                                  </td> 
                                            </tr>
                                            
                                            @endforeach
                                            

                                            
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>
                
                
                
                
                
                
                
               </td>
            
             
                               <td> <div id="content_total" class="tabcontent col-12" >

             <div class="table-responsive">
                                    
                                  
               <table class="table color-table primary-table color-bordered-table primary-bordered-table premium-table" >
                                        <thead>
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Sales person</th>
                                   
                                               
                                               
                                                <th style="text-align:center">Achieved</th>                                               
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                    
                                            
                                            @if(count($totalDetails) > 0)
                                         
                                           
                                            @foreach($totalDetails as $key =>$premiumDetails)
                                             
                                            @php
                                              
                                                 
                                                $totalProduction =  $premiumDetails["totalproductionAmount"][1] +  $premiumDetails["totalproductionAmount"][2]; 
                                                
                                            
                                            @endphp
                                             
                                            <tr>
                                                <td style="border:1px solid #000">{{$premiumDetails['name']}}</td>
                                                 
<!--                                                 <td style="border:1px solid #000"><span class='label label-success text-center'>{{ number_format(round(($totalProduction/$premiumDetails["totalproductiontargets" ])*100), 0, '.', ',')}}&percnt;</span></td> -->
                                           
                                                <td style="border:1px solid #000">
                                                    
                                                    <div ><span class="text-danger">{{ number_format(round(($totalProduction/$premiumDetails["totalproductiontargets" ])*100), 0, '.', ',')}}% </span><i class="fa fa-level-up text-success"></i></div>
                                                <div class="progress">
                                                    <div class="progress-bar bg-info" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width:{{ number_format(round(($totalProduction/$premiumDetails["totalproductiontargets" ])*100), 0, '.', ',')}}%; height: 6px;"> <span class="sr-only">{{ number_format(round(($totalProduction/$premiumDetails["totalproductiontargets" ])*100), 0, '.', ',')}}% Complete</span></div>
                                                </div>
                                                    
                                                    
                                                </td>
                                            </tr>
                                            
                                            @endforeach

                                            
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>

            
           
            
            
            
               

                </div>
                    
            </td>
             
           
                        
             
        </tr>

       
        
    </table>  
    
       
  


    </div>
             </div>
    </div>
    
</div>



<div class="row" id="requestdashboard">
    <div class="col-lg-12">
         <div class="row">
    <div class="col-lg-4 col-md-6">
         <div class="card" >
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Open</div>
                                    <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$countDetails['new'][1] }}</a></span></h3>
                                                <h5 class="text-muted">New</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">{{$countDetails['new'][3]}} </h3>
                                                <h5 class="text-muted">Renewal</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
             
                 <div class="col-lg-4 col-md-6">
         <div class="card" >
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Rejected</div>
                                    <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$countDetails['rejected'][1]}}</a></span></h3>
                                                <h5 class="text-muted">New</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">{{$countDetails['rejected'][3]}} </h3>
                                                <h5 class="text-muted">Renewal</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
             
                 <div class="col-lg-4 col-md-6">
         <div class="card" >
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Pending with technical</div>
                                 <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$countDetails['pendingwithtechnical'][1]}}</a></span></h3>
                                                <h5 class="text-muted">New</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">{{$countDetails['pendingwithtechnical'][3]}} </h3>
                                                <h5 class="text-muted">Renewal</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
             
             
             
        
         </div>    
            
        <div class="row">
     
          <div class="col-lg-4 col-md-6">
         <div class="card" >
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Pending with sales</div>
                                          <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$countDetails['underissuance'][1]}}</a></span></h3>
                                                <h5 class="text-muted">New</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">{{$countDetails['underissuance'][3]}} </h3>
                                                <h5 class="text-muted">Renewal</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <div class="col-lg-4 col-md-6">
         <div class="card" >
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Completed</div>
                                     <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$countDetails['completed'][1]}}</a></span></h3>
                                                <h5 class="text-muted">New</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">{{$countDetails['completed'][3]}} </h3>
                                                <h5 class="text-muted">Renewal</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <div class="col-lg-4 col-md-6">
         <div class="card" >
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Lost</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$countDetails['lost'][1]}}</a></span></h3>
                                                <h5 class="text-muted">New</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">{{$countDetails['lost'][1]}} </h3>
                                                <h5 class="text-muted">Renewal</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            

      
         
      
 


             
             
             
        
         </div>    
            


   
    <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
        <tr>
            <th style="width:50%">Production analysis - {{date('Y')}}</th>
            <th style="width:50%">Latest Quote uploaded</th>
            
            
        </tr>
        <tr>
            <td style="height:100%">
          <div class="col-lg-12" style="border:1px solid red">
                    
<!--                                <canvas id="chart3" height="100px"></canvas>-->
                             <div id="ct-bar-chart-general" class="ct-bar-chart" style="height: 400px;"></div>    
                        
                       
                    </div> 
                
                
                
                
                
                
                
               </td>
            
             
                               <td> <div id="content_total" class="tabcontent col-12" >

             <div class="table-responsive">
                                    
                                  
               <table class="table color-table primary-table color-bordered-table primary-bordered-table bor-table" style="line-height:2.25;font-size:18px">
                                        <thead>
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Request No.</th>                                  
                                                <th style="text-align:center">Type</th> 
                                                <th style="text-align:center">LOB</th>
                                                <th style="text-align:center">Sales person</th>
                                                <th style="text-align:center">Date</th>
                                                <th style="text-align:center">Timer</th>
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                    
                                        @foreach($countDetails['requestDetails'] as $requests) 
                                        @php 
                                        $date = \Carbon\Carbon::parse($requests->uploadeddate);
                                        $date1 = \Carbon\Carbon::now();
                                        $interval = date_diff($date, $date1);
                                        $noActionDate = $interval->format('%m Month %d Days');
                                       
                                        @endphp
                                        <tr>
                                            <td style="border:1px solid #fb9678;">{{$requests->crm_request_id}}</td> 
                                            <td style="border:1px solid #fb9678">{{ ($requests->type ==1) ? 'New':'Renewal'}}</td> 
                                           <td style="border:1px solid #fb9678">{{$requests->lineofbusinesstitle}}</td> 
                                            <td style="border:1px solid #fb9678">{{$requests->salesperson}}</td> 
                                            <td style="border:1px solid #fb9678">{{ date('Y.m.d',strtotime($requests->uploadeddate))}}</td> 
                                            <td style="border:1px solid #fb9678">{{ $noActionDate}}</td>
                                        </tr>
                                        
                                        
                                        
                                        
                                        @endforeach    
                                           
                                              
                                            
                                        </tbody>
                                    </table>
           </div>

            
           
            
            
            
               

                </div>
                    
            </td>
             
           
                        
             
        </tr>

       
        
    </table>  
    
  



           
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
<style>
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
                                 
var labelArray  = @json($salespersonArray);

 
 var bortarget_total =  @json($totalBorAnalysis['targets']);
 var achievedbor_total  = @json($totalBorAnalysis['achieved']);
  var target = {{$countDetails['target']}};
  var achieved =  {{$countDetails['achieved']}} ; 

 
var totalborgraph = '';

var bor_total='';
var options = '';
var responsiveOptions ='';


 
                                             $(function () {
                $("#requestdashboard").show(); 
                $("#bordashboard").hide();

//          	$('.easy-pie-chart-3').easyPieChart({
//			easing: 'easeOutBounce',
//			barColor : '#99d683',
//			lineWidth: 3,
//			trackColor : false,
//			lineCap : 'butt',
//			onStep: function(from, to, percent) {
//				$(this.el).find('.percent').text(Math.round(percent));
//			}
//		});                                       






bor_total = {
  labels: labelArray,
  series: [
    bortarget_total,
    achievedbor_total
  ]
};



var data = {
  labels: ['Target', 'Achieved'],
  series: [
    [100],
    [Math.round(achieved / target * 100)]
  ]
};

options = {
  seriesBarDistance: 20,
  onlyInteger: true,
  axisY: {
			    scaleMinSpace: 10,
                            onlyInteger: true
			  }
};

responsiveOptions = [
  ['screen and (max-width: 640px)', {
    seriesBarDistance: 5,

    axisX: {
      labelInterpolationFnc: function (value) {
        return value[0];
      }
    }
  }]
];

//totalborgraph    = new Chartist.Bar('#ct-bar-graph-total', bor_total, options, responsiveOptions);

//medicalchart.update();

// var piechart = new Chart(document.getElementById("chart3"),
//        {
//            "type":"pie",
//            "data":{"labels":["Production","Achieved:"+Math.round(achieved / target * 100)+'%'],
//            "datasets":[{                
//                "label":"Production",
//                "data":[100,Math.round(achieved / target * 100)],
//                "backgroundColor":["rgb(54, 162, 235)","rgb(255, 205, 86)"]}
//            ]},
//        "plugins":[ChartDataLabels],
//        "responsive":true,
//        "label":["jinesh","manesh"]
//        });

new Chartist.Bar('#ct-bar-chart-general', data, options, responsiveOptions);



    setInterval(function(){ reload_div(); },1*20000);
    setInterval(function(){ reload_page(); },5*60000);
    
    
    
                                             });                                        


 function reload_div()
 {
    //window.location.reload(true);
   // window.location.href = $("#nextUrl").val();
   
   
  if($("#requestdashboard").is(':hidden')) {
     $("#bordashboard").hide(1000);
      $("#requestdashboard").show(2000);
  } else {
    
      $("#requestdashboard"). hide(1000);
     $("#bordashboard").show(2000);
      
       
  }
   
 }
 
 function reload_page()
 {
    window.location.reload(true);
   // window.location.href = $("#nextUrl").val();

  
 }

</script>





@endsection

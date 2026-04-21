@extends('layouts.fullwidth' )

@section('content')


<div id="myCarousel" class="carousel slide row" data-bs-ride="carousel" >

    <div class="carousel-inner" >
      <div class="carousel-item active" style='height:1100px;' >
        

        <div class="container">
        

       
<div class="col-md-12" id="sales-target-analysis">
    <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
        <tr>
            <th style="width:50%">Production - {{date('Y')}}</th>
            <th style="width:50%">Production - {{date('Y')}} (Typewise)</th>
            
            
        </tr>
        <tr>
            <td style="height:100%">
                      <div class="col-lg-12" style="border:1px solid red">
                    
<!--                                <canvas id="chart1" height="150px"></canvas>-->
                         <div id="ct-bar-chart-general" class="ct-bar-chart" style="height: 425px;"></div>       
                        
                       
                    </div> 
                
                
                
                
                
                
                
                         </td>
            
             
                               <td> 
                                   
                    <div class="col-lg-12" style="border:1px solid red">
                    
                                <canvas id="chart2" height="150px"></canvas>
                               
                        
                       
                    </div> 
            </td>
             
           
                        
             
        </tr>
    <tr>
            <th style="width:50%">LOB - {{date('F')}}</th>
            <th style="width:50%">LOB - {{date('Y')}}</th>
            
            
        </tr>     
        <tr>
            <td style="height:100%">
                      <div class="col-lg-12" style="border:1px solid red">
                    
                                <canvas id="chart3" height="150px"></canvas>
                               
                        
                       
                    </div> 
                
                
                
                
                
                
                
                         </td>
            
             
                               <td> 
                                   
                    <div class="col-lg-12" style="border:1px solid red">
                    
                                <canvas id="chart4" height="150px"></canvas>
                               
                        
                       
                    </div> 
            </td>
             
           
                        
             
        </tr>

         
       
        
    </table>  
       
  


    </div>
            
  
    

        </div>
      </div>
        
        
      <div class="carousel-item" style='height:1100px' >
       

        <div class="container">
          <div class="row" id="requestdashboard">
    <div class="col-lg-12">
         <div class="row">
     <div class="col-lg-4 col-md-6">
         <div class="card" >
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Technical review</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['technicalreview']}}</a></span></h3>
                                                <h5 class="text-muted">Total</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">
                                                    
                                                    @if($dashboardDetails['technicalreviewsla'] <=1)
                                                     1
                                                    @else
                                                    {{ceil($dashboardDetails['technicalreviewsla'])}}
                                                    @endif
                                                    
                                                    
                                                    day(s)</h3>
                                                <h5 class="text-muted">Avg time</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
             
             <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Approved</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['pendingwithtechnical']}}</a></span></h3>
                                                <h5 class="text-muted">Total</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">
                                                    @if($dashboardDetails['pendingwithtechnicalsla'] <=1)
                                                     1
                                                    @else
                                                    {{ceil($dashboardDetails['pendingwithtechnicalsla'])}}
                                                    @endif
                                                    
                                                    day(s)</h3>
                                                <h5 class="text-muted">Avg time</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                   <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Rejected</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['rejected']}}</a></span></h3>
                                                <h5 class="text-muted">Total</h5></div>
                                          <div class="col-6">
                                                <h3 class="font-medium">
                                                    
                                                    @if($dashboardDetails['rejectedsla']<=1)
                                                     1
                                                    @else
                                                    {{ceil($dashboardDetails['rejectedsla'])}}
                                                    @endif
                                                    
                                                     day(s)</h3>
                                                <h5 class="text-muted">Avg time</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
              <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Quote uploaded</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['quoteuploaded']}}</a></span></h3>
                                                <h5 class="text-muted">Total</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">
                                                    @if($dashboardDetails['quotesla'] <=1)
                                                     1
                                                    @else
                                                    {{ceil($dashboardDetails['quotesla'])}}
                                                    @endif
                                                day(s)</h3>
                                                <h5 class="text-muted">Avg time</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
             
             
        <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Pending with sales/client</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['pendingwithsales']}}</a></span></h3>
                                                <h5 class="text-muted">Total</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">
                                                    
                                                    @if($dashboardDetails['pendingwithsalessla'] <=1)
                                                     1
                                                    @else
                                                    {{ceil($dashboardDetails['pendingwithsalessla'])}}
                                                    @endif
                                                    
                                                     day(s)</h3>
                                                <h5 class="text-muted">Avg time</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
             
             
             
         <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Under issuance</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['underissuance']}}</a></span></h3>
                                                <h5 class="text-muted">Total</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">
                                                    @if($dashboardDetails['underissuancesla'] <=1)
                                                     1
                                                    @else
                                                    {{ceil($dashboardDetails['underissuancesla'])}}
                                                    @endif
                                                    
                                                     day(s)</h3>
                                                <h5 class="text-muted">Avg time</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
           
         <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Completed</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['completed']}}</a></span></h3>
                                                <h5 class="text-muted">Total</h5></div>
                                            <div class="col-6">
                                                    <h3 class="font-medium">
                                                    @if($dashboardDetails['completesla'] <=1)
                                                     1
                                                    @else
                                                    {{ceil($dashboardDetails['completesla'])}}
                                                    @endif
                                                    
                                                     day(s)</h3>
                                                <h5 class="text-muted">Avg time</h5>
                                                
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>       
  <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Lost</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['lost']}}</a></span></h3>
                                                <h5 class="text-muted">Total</h5></div>
                                                <div class="col-6">
                                                    
                                                        <h3 class="font-medium">
                                                    @if($dashboardDetails['lostsla'] <=1)
                                                     1
                                                    @else
                                                    {{ceil($dashboardDetails['lostsla'])}}
                                                    @endif
                                                    
                                                     day(s)</h3>
                                                <h5 class="text-muted">Avg time</h5>
                                                    
                                                </div>
                                               
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
             
             <div class="col-lg-4 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Total</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a>{{$dashboardDetails['new']}}</a></span></h3>
                                                <h5 class="text-muted">New</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium"> {{$dashboardDetails['renewal']}}</h3>
                                                <h5 class="text-muted">Renewal</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

        
         </div>    
          
    </div>
    
</div>
        </div>
      </div>
        
        
        
      <div class="carousel-item" style='height:1100px' >
        

        <div class="container">
          <div class="row" id="technicalboard">
    <div class="col-lg-12">
        <div class="card">
        
           
            
       
<div class="col-md-12" >
    <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
        <tr>
            <th style="width:50%">Convertion Ratio - {{date('Y')}}</th>
            <th style="width:50%">Assignments</th>
            
            
        </tr>
        <tr>
            <td style="height:100%">
               
                      <div class="col-lg-12" style="border:1px solid red">
                           Premiumwise
                       <canvas id="ratiochart" height="160px"></canvas>
                       
                    </div> 
                
                
                
                
                
                
                
                         </td>
            
             
                               <td> 
                                   
                    <div id="content_total" class="tabcontent col-12" >

             <div class="table-responsive">
                                    
                                  
               <table class="table color-table primary-table color-bordered-table primary-bordered-table bor-table" style="line-height:2.25;font-size:18px">
                                         <thead>
                        <tr>
                            <th  class="nowrap">Name</th>                           
                            <th  class="nowrap">Under process</th>                           
                            <th  class="nowrap">Completed</th>
                            <th  class="nowrap">Rejected</th>
                            
                            
                        </tr>
                        @foreach($dashboardDetails['request'] as $key => $countarray)
                        
                         <tr>
                            <td>{{$key}}</td>
                            
                            <td>{{$countarray[1]}}</td>                         
                            <td>{{$countarray[2]}}</td>
                            <td>{{$countarray[3]}}</td>
                            
                            
                        </tr>
                        @endforeach
                    </thead>
                   
                                    </table>
           </div>

            
           
            
            
            
               

                </div>
            </td>
             
           
                        
             
        </tr>
        
        <tr>
            <td>
                  <div class="col-lg-12" style="border:1px solid red">
                     Countwise
                      <canvas id="countratiochart" height="160px"></canvas>
                       
                    </div> 
                
                
                
            </td>
            <td></td>
        </tr>

    </table>  
       
  


    </div>
             </div>
    </div>
    
</div>
        </div>
      </div>
        
        
        <div class="carousel-item" style='height:1100px' >
        

        <div class="container">
          <div class="row" id="technicalboard">
    <div class="col-lg-12">
        <div class="card">
        
           
            
       
<div class="col-md-12" >
    <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
        <tr>
            <th style="width:50%">Renewal Convertion Ratio( Amountwise) - {{date('Y')}}</th>
            <th style="width:50%">Renewal Convertion Ratio( Countwise) - {{date('Y')}}</th>
            
            
        </tr>
        <tr>
            <td style="height:100%">
                      <div class="col-lg-12" style="border:1px solid red">
                       <canvas id="renewalratiochart" height="260px"></canvas>
                       
                    </div> 
                
                
                
                
                
                
                
                         </td>
            
             
        <td> 
                                   
                    <div  class="tabcontent col-12" style="border:1px solid red" >

                  <canvas id="renewalcountratiochart" height="260px"></canvas>
               

                </div>
            </td>
             
           
                        
             
        </tr>
        
        

    </table>  
       
  


    </div>
             </div>
    </div>
    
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

<script src="{{ asset('js/global/chartjs-plugin-datalabels_v@0.7.0.js') }}"></script>


@endsection



@section('pagescript')
<script>
                                 

var target = "{{$dashboardDetails['target']}}";
var achieved =  "{{$dashboardDetails['achieved']}}" ; 
var monthlyLobDetails = @json($dashboardDetails['productionlobwisemonthly']['monthlyDetails']);
var yearlyLobDetails =  @json($dashboardDetails['productionlobwiseyearly']['monthlyDetails']);
var premiumTypewise = @json($dashboardDetails['productiontypewise']['achieved']);
var lostAmount = "{{$dashboardDetails['totallostprice']}}";
var policyAmount = "{{$dashboardDetails['totalPolicyUplodedprice']}}";
var monthlyTarget = "{{$dashboardDetails['totalproduction']}}";
var yearlyTarget = "{{$dashboardDetails['yearlyproduction']}}";
var options = '';
var responsiveOptions ='';
var tillachieved = "{{$dashboardDetails['tillachieved']}}"; 
var tilltarget = "{{$dashboardDetails['tilltarget']}}";
var policyCount = "{{$dashboardDetails['totalPolicyUplodedcount']}}"; 
 var lostCount =  "{{$dashboardDetails['totallostcount']}}";       
 
 //Renewal convertion ratio details
var renewallostAmount = "{{$renewalarray['totallostprice']}}";
var renewalpolicyAmount = "{{$renewalarray['totalPolicyUplodedprice']}}";
var renewalpolicyCount = "{{$renewalarray['totalPolicyUplodedcount']}}"; 
 var renewallostCount =  "{{$renewalarray['totallostcount']}}";  

 
                                             $(function () {
                $('#myCarousel').carousel({
      interval:15000,
      wrap:true,
      
      pause:"false",
      ride:'carousel'
      

    })
        


//totalborgraph    = new Chartist.Bar('#ct-bar-graph-total', bor_total, options, responsiveOptions);

var data = {
  labels: ['Target', 'Achieved'],
  series: [
    [100],
    [Math.round(tillachieved / tilltarget * 100)]
  ]
};

var options = {
  seriesBarDistance: 20,
  onlyInteger: true,
  axisY: {
			    scaleMinSpace: 10,
                            onlyInteger: true
			  }
};

var responsiveOptions = [
  ['screen and (max-width: 640px)', {
    seriesBarDistance: 10,
    axisX: {
      labelInterpolationFnc: function (value) {
        return value[0];
      }
    }
  }]
];

new Chartist.Bar('#ct-bar-chart-general', data, options, responsiveOptions);

//medicalchart.update();
// var piechart = new Chart(document.getElementById("chart1"),
//        {
//            "type":"pie",
//            "data":{"labels":["Target","Achieved:"+Math.round(achieved / target * 100)+'%'],
//            "datasets":[{                
//                "label":"Production",
//                "data":[100-Math.round(achieved / target * 100),Math.round(achieved / target * 100)],
//                "backgroundColor":["rgb(54, 162, 235)","rgb(255, 205, 86)"]}
//            ]},
//        "plugins":[ChartDataLabels],
//        "responsive":true,
//        "label":["jinesh","manesh"]
//        });




 var piechart2 = new Chart(document.getElementById("chart2"),
        {
            "type":"pie",
           "data":{"labels":["New:"+Math.round(parseFloat(premiumTypewise[1])/achieved*100)+'%',"Renewal:"+Math.round(parseFloat(premiumTypewise[2])/achieved*100)+'%'],
           "datasets":[{                
                "label":"Production",
                "data":[Math.round(parseFloat(premiumTypewise[1])/achieved*100),Math.round(parseFloat(premiumTypewise[2])/achieved*100)],
                "backgroundColor":["rgb(114, 244, 243)","rgb(204, 204, 255)"]}
            ]},
        "plugins":[ChartDataLabels],
        "responsive":true
        
        });


var yearlyLobdata = [];
var iCount=0;
$.each(yearlyLobDetails,function(key,productiondata){
      
        yearlyLobdata[iCount] = Math.round((parseFloat(productiondata['policyamount'])+ parseFloat(productiondata['endorsementamount']))/parseFloat(yearlyTarget)*100);
   iCount++;
});
       
       
        var piechart3 = new Chart(document.getElementById("chart4"),
        {
            "type":"pie",
            "data":{"labels":["General","Medical","Motor",'Life'],
           "datasets":[{                
                "label":"Production",
                "data":yearlyLobdata,
                "backgroundColor":["rgb(54, 162, 235)","rgb(255,0,0)","rgb(245, 225, 86)","rgb(0,255,0)"]}
            ]},
        "plugins":[ChartDataLabels],
        "responsive":true
        
        });
        
    var monthlyLobdata = [];
    var jCount=0;
$.each(monthlyLobDetails,function(key,productiondata){
      
        monthlyLobdata[jCount] = Math.round((parseFloat(productiondata['policyamount'])+ parseFloat(productiondata['endorsementamount']))/parseFloat(monthlyTarget)*100);
        jCount++;
   
});    
        
     var piechart4 = new Chart(document.getElementById("chart3"),
        {
            "type":"pie",
            "data":{"labels":["General","Medical","Motor",'Life'],
           "datasets":[{                
                "label":"Production",
                "data":monthlyLobdata,
                 "backgroundColor":["rgb(54, 162, 235)","rgb(255,0,0)","rgb(245, 225, 86)","rgb(0,255,0)"]}
            ]},
        "plugins":[ChartDataLabels],
        "responsive":true
        
        });


var piechart5 = new Chart(document.getElementById("ratiochart"),
        {
            "type":"pie",
            "data":{"labels":["Lost","Secured: "+Math.round((parseFloat(policyAmount)*100)/(parseFloat(policyAmount)+ parseFloat(lostAmount)))+' %'],
           "datasets":[{                
                "label":"Convertion ratio",
                "data":[100-Math.round((parseFloat(policyAmount)*100)/(parseFloat(policyAmount)+ parseFloat(lostAmount))),Math.round((parseFloat(policyAmount)*100)/(parseFloat(policyAmount)+ parseFloat(lostAmount)))],
                 "backgroundColor":["rgb(245, 225, 86)","rgb(54, 162, 235)"]}
            ]},
        "plugins":[ChartDataLabels],
        "responsive":true
        
        });
        
        var piechart6 = new Chart(document.getElementById("countratiochart"),
        {
            "type":"pie",
            "data":{"labels":["Lost","Secured: "+Math.round((parseFloat(policyCount)*100)/(parseFloat(policyCount)+ parseFloat(lostCount)))+' %'],
           "datasets":[{                
                "label":"Convertion ratio",
                "data":[100-Math.round((parseFloat(policyCount)*100)/(parseFloat(policyCount)+ parseFloat(lostCount))),Math.round((parseFloat(policyCount)*100)/(parseFloat(policyCount)+ parseFloat(lostCount)))],
                 "backgroundColor":["rgb(245, 225, 86)","rgb(54, 162, 235)"]}
            ]},
        "plugins":[ChartDataLabels],
        "responsive":true
        
        });
        
        
        var piechart7 = new Chart(document.getElementById("renewalratiochart"),
        {
            "type":"pie",
            "data":{"labels":["Lost","Secured: "+Math.round((parseFloat(renewalpolicyAmount)*100)/(parseFloat(renewalpolicyAmount)+ parseFloat(renewallostAmount)))+' %'],
           "datasets":[{                
                "label":"Convertion ratio",
                "data":[100-Math.round((parseFloat(renewalpolicyAmount)*100)/(parseFloat(renewalpolicyAmount)+ parseFloat(renewallostAmount))),Math.round((parseFloat(renewalpolicyAmount)*100)/(parseFloat(renewalpolicyAmount)+ parseFloat(renewallostAmount)))],
                 "backgroundColor":["rgb(245, 225, 86)","rgb(54, 162, 235)"]}
            ]},
        "plugins":[ChartDataLabels],
        "responsive":true
        
        });
        
        var piechart8 = new Chart(document.getElementById("renewalcountratiochart"),
        {
            "type":"pie",
            "data":{"labels":["Lost","Secured: "+Math.round((parseFloat(renewalpolicyCount)*100)/(parseFloat(renewalpolicyCount)+ parseFloat(renewallostCount)))+' %'],
           "datasets":[{                
                "label":"Convertion ratio",
                "data":[100-Math.round((parseFloat(renewalpolicyCount)*100)/(parseFloat(renewalpolicyCount)+ parseFloat(renewallostCount))),Math.round((parseFloat(renewalpolicyCount)*100)/(parseFloat(renewalpolicyCount)+ parseFloat(renewallostCount)))],
                 "backgroundColor":["rgb(245, 225, 86)","rgb(54, 162, 235)"]}
            ]},
        "plugins":[ChartDataLabels],
        "responsive":true
        
        });
        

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

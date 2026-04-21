@extends('layouts.fullwidth' )

@section('content')




<div class="row">
    <div class="col-lg-12">
         <div class="row">
     <div class="col-lg-3 col-md-6" >
                        <div class="card" style="height:225px">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Open</div>
                                        <div class="soc-content">
                                             <div class="col-12 b-r text-danger" styl="padding-top: 38px;">
                                                <h3 class="font-medium h3-size">{{$countDetails['open']}}</h3>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
      
      
          <div class="col-lg-3 col-md-6">
                        <div class="card" style="height:225px">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Pending</div>
                                        <div class="soc-content">
                                            <div class="col-12 b-r text-danger">
                                                <h3 class="font-medium h3-size">{{$countDetails['pending']}}</h3>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
      
      <div class="col-lg-3 col-md-6">
                        <div class="card" style="height:225px">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Rejected</div>
                                        <div class="soc-content">
                                             <div class="col-12 b-r text-danger">
                                                <h3 class="font-medium h3-size">{{$countDetails['rejected']}}</h3>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

   <div class="col-lg-3 col-md-6">
                        <div class="card" style="height:225px">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Completed</div>
                                        <div class="soc-content">
                                            <div class="col-12 b-r text-danger">
                                                <h3 class="font-medium h3-size">{{$countDetails['completed']}}</h3>
                                                </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        
         </div>    
            
       

    <input type="hidden" name="nextUrl" value="{{route('salespublicdashboardbor')}}" id="nextUrl" />
   
    <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
        <tr>
            <th style="width:50%">Production analysis</th>
            <th style="width:50%">Latest Quote uploaded</th>
            
            
        </tr>
        <tr>
            <td style="height:100%">
          <div class="col-lg-12" style="border:1px solid red">
                    
                                <canvas id="chart3" height="200px"></canvas>
                               
                        
                       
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

<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist-init.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/dist/css/pages/easy-pie-chart.css') }}" rel="stylesheet">

<style>
    .ui-widget-header,.ui-state-default, ui-button {
        background:#4AA8E4;
        border: 1px solid #b9cd6d;
        color: #FFFFFF;
        font-weight: bold;
    }
    
 
    .social-widget .soc-content div {
        padding: 50px;
    }
/*    .social-widget .soc-content div h3 {
   color:red !important;
}*/
  

.bor-table th, .table td {
    padding: 0.60rem;
    
}
.h3-size {
 font-size: 2.5rem;   
}

    

</style>
@endsection


@section('customscript')
<!-- slimscrollbar scrollbar JavaScript -->
<script src="{{ asset('elitedesign/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>



<script src="{{ asset('elitedesign/assets/node_modules/Chart.js/Chart.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0"></script>




@endsection



@section('pagescript')
<script>
  var target = {{$countDetails['target']}};
  var achieved =  {{$countDetails['achieved']}} ; 
  var percentage = 
 $(function () {

  var piechart = new Chart(document.getElementById("chart3"),
        {
            "type":"pie",
            "data":{"labels":["Production","Achieved:"+Math.round(achieved / target * 100)+'%'],
            "datasets":[{                
                "label":"Production",
                "data":[100,Math.round(achieved / target * 100)],
                "backgroundColor":["rgb(54, 162, 235)","rgb(255, 205, 86)"]}
            ]},
        "plugins":[ChartDataLabels],
        "responsive":true,
        "label":["jinesh","manesh"]
        });
        
        
   

    setInterval(function(){ reload_page(); },1*20000);

   });                                          


 

 function reload_page()
 {
   // window.location.reload(true);
    window.location.href = $("#nextUrl").val();
   
 }

</script>





@endsection

@extends('layouts.fullwidth' )





@section('content')




<div class="row">
    <div class="col-lg-12">
        <div class="card">
        
           
            
       
<div class="col-md-12" id="sales-target-analysis">
    <input type="hidden" name="nextUrl" value="{{route('salespublicdashboardrequest')}}" id="nextUrl" />
    <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
        <tr>
            <th style="width:30%">Sales Target - Premium</th>
            <th style="width:70%"></th>
            
        </tr>
        <tr>
        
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
                                                 
                                                 <td style="border:1px solid #000"><span class='label label-success text-center'>{{ number_format(round(($totalProduction/$premiumDetails["totalproductiontargets" ])*100), 0, '.', ',')}}&percnt;</span></td> 
                                            </tr>
                                            
                                            @endforeach

                                            
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>

            
           
            
            
            
               

                </div>
                    
            </td>
            <td>
                
                
               <div class="col-lg-12" style="border:1px solid red">
                    
                               
                                <div id="ct-bar-chart-total" class="ct-bar-chart" style="height: 680px;"></div>
                        
                       
                    </div> 
                
                
                
                
                
               </td>
             
        </tr>

       
        
    </table>  
    
    
  


    </div>
             </div>
    </div>
    
</div>




<!------------------------------------------------------------------------------------- OWN EVENENT DEAILS DISPLAY POPUP                                 -->


<!--------------------------------------------------------------------------------------------------------- OWN EVENENT DEAILS DISPLAY POPUP                                 -->








@endsection

@section('customcss')
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }} ">
<link rel="stylesheet" type="text/css" href="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}"> 
<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist-init.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css') }}" rel="stylesheet">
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
   .premium-table th, .table td {
    padding: 1rem;
    
} 

</style>
@endsection


@section('customscript')
<!-- slimscrollbar scrollbar JavaScript -->
<script src="{{ asset('elitedesign/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>

<!--stickey kit -->
<script src="{{ asset('elitedesign/assets/node_modules/sticky-kit-master/dist/sticky-kit.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/sparkline/jquery.sparkline.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/raphael/raphael-min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/morrisjs/morris.min.js') }}"></script>

<!-- This is data table -->
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/skycons/skycons.js') }}"></script>
<script src="{{ asset('js/dibcustom/dib_dashboard.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.js') }}"></script>
<script src=" {{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.min.js') }}"></script>

@endsection



@section('pagescript')
<script>
                                 
var labelArray  = @json($salespersonArray);

 
 var premiumValues_total =  @json($totalSalesAnalysis['targets']);
 var achievedValues_total  = @json($totalSalesAnalysis['achieved']);

 
 
 
 
 
 

var totalchart = '';





var data_total ='';



var options = '';
var responsiveOptions ='';


 
                                             $(function () {
                                                 

                                                 




data_total = {
  labels: labelArray,
  series: [
    premiumValues_total,
    achievedValues_total
  ]
};








options = {
  seriesBarDistance: 10
};

responsiveOptions = [
  ['screen and (max-width: 1024px)', {
    seriesBarDistance: 100,
    

    axisX: {
      labelInterpolationFnc: function (value) {
        return value[0];
      }
    },
    axisY: {
			    scaleMinSpace: 100000
			  },
                          height: '100%'
  }]
];


totalchart    = new Chartist.Bar('#ct-bar-chart-total', data_total, options, responsiveOptions);



//medicalchart.update();

   setInterval(function(){ reload_page(); },1*20000);

    });                                            


 function reload_page()
 {
   // window.location.reload(true);
    window.location.href = $("#nextUrl").val();
   
 }

</script>





@endsection

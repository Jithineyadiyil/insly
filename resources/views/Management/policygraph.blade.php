@extends('layouts.elite',['notificationCount'=>0 ] )


@section('headtitle')
Dashboard
@endsection




@section('content')
  <div class="row" id="overview-section">

      
       <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="social-widget">
                                        <div class="soc-header box-twitter">Active</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium"><span class="counter"><a href="{{ route('activepolicy') }}">{{$dashboardDetails['customerCount']}}</a></span></h3>
                                                <h5 class="text-muted">Customer</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">{{$dashboardDetails['policyCount']}}</h3>
                                                <h5 class="text-muted">Policy</h5></div>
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
                                        <div class="soc-header box-twitter">Policy</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium">{{  number_format($dashboardDetails['policySum'], 0, '.', ',')}}</h3>
                                                <h5 class="text-muted">Amount</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">{{ number_format($dashboardDetails['policyVat'], 0, '.', ',')}}</h3>
                                                <h5 class="text-muted">Vat</h5></div>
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
                                        <div class="soc-header box-twitter">Endorsement</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium">{{  number_format($dashboardDetails['endorsementSum'], 0, '.', ',')}}</h3>
                                                <h5 class="text-muted">Amount</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">{{ number_format($dashboardDetails['endorsementVat'], 0, '.', ',')}}</h3>
                                                <h5 class="text-muted">Vat</h5></div>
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
                                        <div class="soc-header box-twitter">Production</div>
                                        <div class="soc-content">
                                            <div class="col-6 b-r">
                                                <h3 class="font-medium">{{ number_format($dashboardDetails['policySum']+$dashboardDetails['endorsementSum'], 0, '.', ',')}}</h3>
                                                <h5 class="text-muted">Amount</h5></div>
                                            <div class="col-6">
                                                <h3 class="font-medium">{{ number_format($dashboardDetails['policyVat']+$dashboardDetails['endorsementVat'], 0, '.', ',')}}</h3>
                                                <h5 class="text-muted">Vat</h5></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    



    
</div>   





<!--<div class="row">          
   <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Monthly Production Report - {{date('Y')}}</h4>
                                <div id="monthly-bar-chart" style="width:100%; height:400px;"></div>
                            </div>
                        </div>
                    </div>
</div>-->


<div class="row">
        <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Monthly Production</h4>
                <select name="dpib_month" id="dpib_month" class="custom-select col-2">
                    @php
                        $monthlists = getMonthlist();
                    @endphp
                    
                    @foreach($monthlists as $key=>$month)
                        @if($key == date('n'))
                        <option value='{{$key}}' selected>{{$month}}</option>
                    @else
                        <option value='{{$key}}'>{{$month}}</option>
                    @endif
                    @endforeach
                   
                    
                </select>
                    <select name="dpib_month_1" id="dpib_month_1" class="custom-select col-2">
                    @php
                        $monthlists = getMonthlist();
                    @endphp
                    
                    @foreach($monthlists as $key=>$month)
                        @if($key == date('n'))
                        <option value='{{$key}}' selected>{{$month}}</option>
                    @else
                        <option value='{{$key}}'>{{$month}}</option>
                    @endif
                    @endforeach
                   
                    
                </select>
                
      
                <select name="dpib_Year" id="dpib_year" class="custom-select col-2">
                    @for($i=2019;$i<= date('Y');$i++)
                    @if($i == date('Y'))
                        <option value='{{$i}}' selected>{{$i}}</option>
                    @else
                        <option value='{{$i}}'>{{$i}}</option>
                    @endif
                    
                    @endfor
                    
                </select>  <button class='btn btn-primary' id='filter_finance_monthly_sla'>Filter</button> <button class='btn btn-secondary' id='export_finance_monthly_sla'>Export</button>
                <div id="dpib_finance_monthly_sla">
                   @include('Dashboard.slatemplate',['monthDetails'=>$monthlyDetails]);                   
                    
                </div>
                
                
                
            </div>
        </div>
            
    </div>
</div>


<div class="row">          
   <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Yearly Production Report</h4>
                                <div id="yearly-bar-chart" style="width:100%; height:400px;"></div>
                            </div>
                        </div>
                    </div>
</div>

<div class="row">          
   <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Monthly Complaint  Report - {{date('Y')}}</h4>
                                <div id="complaint-monthly-bar-chart" style="width:100%; height:400px;"></div>
                            </div>
                        </div>
                    </div>
</div>

<div class="row">          
   <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Monthly Claim  Report - {{date('Y')}}</h4>
                                <div id="claim-monthly-bar-chart" style="width:100%; height:400px;"></div>
                            </div>
                        </div>
                    </div>
</div>






@endsection



@section('customscript')
<!-- slimscrollbar scrollbar JavaScript -->
<script src="{{ asset('elitedesign/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>



<script src="{{ asset('elitedesign/assets/node_modules/skycons/skycons.js') }}"></script>
<script src="{{ asset('js/dibcustom/dib_dashboard.js') }}"></script>

@endsection






@section('pagescript')
 <script src="{{ asset('elitedesign/assets/node_modules/echarts/echarts-all.js') }}"></script>
<script>

  var filterdata = @json($monthlyDetails);
    var currentMonth = "{{$currentmonth}}";
    var target =  @json($target);
    var currentYear = "{{ date('Y')}}";
    var yearStart = "{{date('Y', strtotime('-5 years'))}}";
    var yearArray = getYearArray(yearStart,currentYear);
 
        graphCreation(filterdata,currentMonth);
$(function () {
var policyMonthwise ={!! $policyMonthlywise !!};
var endorsementMonthwise = {!! $endorsementMonthlywise !!};
var policyYearlywise = {!! $policyYearlywise !!};
var endorsementYearlywise = {!! $endorsementYearlywise !!};
var complaintCountMonthlywise = {!! $complaintMonthly !!};
var claimCountMonthlywise = {!! $claimMonthly !!}

//    var monthlyChart = echarts.init(document.getElementById('monthly-bar-chart'));

// specify chart configuration item and data
    monthlyOption = {
        tooltip: {
            trigger: 'axis'
        },
        legend: {
            data: ['Policies', 'Endorsements']
        },
        toolbox: {
            show: true,
            feature: {

                magicType: {show: true, type: ['line', 'bar']},
                restore: {show: true},
                saveAsImage: {show: true}
            }
        },
        color: ["#55ce63", "#009efb"],
        calculable: true,
        xAxis: [
            {
                type: 'category',
                data: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'July', 'Aug', 'Sept', 'Oct', 'Nov', 'Dec']
            }
        ],
        yAxis: [
            {
                type: 'value'
            }
        ],
        series: [
            {
                name: 'Policies',
                type: 'bar',
                data: _.toArray(policyMonthwise),
               
            },
            {
                name: 'Endorsements',
                type: 'bar',
                data: _.toArray(endorsementMonthwise) 
               
            }
            
        ]
    };
    
  
   
   var yearlyChart = echarts.init(document.getElementById('yearly-bar-chart'));

// specify chart configuration item and data
    yearlyOption = {
        tooltip: {
            trigger: 'axis'
        },
        legend: {
            data: ['Policies', 'Endorsements']
        },
        toolbox: {
            show: true,
            feature: {

                magicType: {show: true, type: ['line', 'bar']},
                restore: {show: true},
                saveAsImage: {show: true}
            }
        },
        color: ["#55ce63", "#009efb"],
        calculable: true,
        xAxis: [
            {
                type: 'category',
                data: yearArray
            }
        ],
        yAxis: [
            {
                type: 'value'
            }
        ],
        series: [
            {
                name: 'Policies',
                type: 'bar',
                data: _.toArray(policyYearlywise),
               
            },
            {
                name: 'Endorsements',
                type: 'bar',
                data: _.toArray(endorsementYearlywise)
               
            }
            
        ]
    };
    
    
    var complaintChart = echarts.init(document.getElementById('complaint-monthly-bar-chart'));

// specify chart configuration item and data
    complaintmonthlyOption = {
        tooltip: {
            trigger: 'axis'
        },
        legend: {
            data: ['Complaints']
        },
        toolbox: {
            show: true,
            feature: {

                magicType: {show: true, type: ['line', 'bar']},
                restore: {show: true},
                saveAsImage: {show: true}
            }
        },
        color: ["#fb9678"],
        calculable: true,
        xAxis: [
            {
                type: 'category',
                data: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'July', 'Aug', 'Sept', 'Oct', 'Nov', 'Dec']
            }
        ],
        yAxis: [
            {
                type: 'value'
            }
        ],
        series: [
            {
                name: 'Count',
                type: 'line',
                data: _.toArray(complaintCountMonthlywise),
               
            }
            
        ]
    };
   
   
   var claimChart = echarts.init(document.getElementById('claim-monthly-bar-chart'));

// specify chart configuration item and data
   claimmonthlyOption = {
        tooltip: {
            trigger: 'axis'
        },
        legend: {
            data: ['Claims']
        },
        toolbox: {
            show: true,
            feature: {

                magicType: {show: true, type: ['line', 'bar']},
                restore: {show: true},
                saveAsImage: {show: true}
            }
        },
        color: ["#fb9678"],
        calculable: true,
        xAxis: [
            {
                type: 'category',
                data: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'July', 'Aug', 'Sept', 'Oct', 'Nov', 'Dec']
            }
        ],
        yAxis: [
            {
                type: 'value'
            }
        ],
        series: [
            {
                name: 'Count',
                type: 'bar',
                data: _.toArray(claimCountMonthlywise),
               
            }
            
        ]
    };
        


// use configuration item and data specified to show chart
//    monthlyChart.setOption(monthlyOption, true), $(function () {
//        function resize() {
//            setTimeout(function () {
//                monthlyChart.resize()
//            }, 100)
//        }
//        $(window).on("resize", resize), $(".sidebartoggler").on("click", resize)
//    });
    
      yearlyChart.setOption(yearlyOption, true), $(function () {
        function resize() {
            setTimeout(function () {
                yearlyChart.resize()
            }, 100)
        }
        $(window).on("resize", resize), $(".sidebartoggler").on("click", resize)
    });
    
    
    
    
      complaintChart.setOption(complaintmonthlyOption, true), $(function () {
        function resize() {
            setTimeout(function () {
                complaintChart.resize()
            }, 100)
        }
        $(window).on("resize", resize), $(".sidebartoggler").on("click", resize)
    });
    
    
        claimChart.setOption(claimmonthlyOption, true), $(function () {
        function resize() {
            setTimeout(function () {
                claimChart.resize()
            }, 100)
        }
        $(window).on("resize", resize), $(".sidebartoggler").on("click", resize)
    });
    
//    FILTER PRODUCTION
    
    $(document).off('click', '#filter_finance_monthly_sla');
        $(document).on('click', '#filter_finance_monthly_sla', function () {
           var month_1 = $("#dpib_month").val();
            var month_2 = $("#dpib_month_1").val();
           var year = $("#dpib_year").val();
          // linkString = "{!! route('financesladetails') !!}";                             
           //var link = linkString.replace("##MN", month).replace("##YR", year);
        $(".preloader").show();
        
        $.ajax({
                                 url: "{!! route('financesladetails') !!}",
                                  headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                 type: "post",
                                 data:{'month_1':month_1,'month_2':month_2,'year':year}

                               })  .done(function (data) {
                $(".preloader").hide();
    if (data.status) {

                         $("#dpib_finance_monthly_sla").html(data.content);
                       graphCreation(data.graphDetails,data.month);  
                        
         
                }

            });

        });
  //    EXPORT FILTER PRODUCTION DATA      
        
              $(document).off('click', '#export_finance_monthly_sla');
        $(document).on('click', '#export_finance_monthly_sla', function () {
            var month_1 = $("#dpib_month").val();
            var month_2 = $("#dpib_month_1").val();
            var year = $("#dpib_year").val();
            linkString = "{!! route('financeslaexport',['##MN','##YR','##MN2']) !!}";                             
            var link = linkString.replace("##MN", month_1).replace("##YR", year).replace("##MN2", month_2);
            window.location.replace(link);
      

        });
    
    
    
    

});


 function graphCreation(filterdata,month) {
     var myChart = echarts.init(document.getElementById('bar-chart'));
//     var sortedObject = _.sortBy(target, function(val, key, object) {
//    return val;
//});



// specify chart configuration item and data
option = {
    tooltip : {
        trigger: 'axis'
    },
    legend: {
        data:['General','Medical','Motor','Life']
    },
    toolbox: {
        show : false,
        feature : {
            
            magicType : {show: true, type: ['line', 'bar']},
            restore : {show: true},
            saveAsImage : {show: true}
        }
    },
    color: ["#55ce63", "#009efb",'#FB9678','#01C0C8'],
    calculable : true,
    xAxis : [
        {
            type : 'category',
            data : [month]
        }
    ],
    yAxis : [
        {
            type : 'value'
            
            
        }
    ],
    series : [
        {
            name:'General',
            type:'bar',
            data:[Number(filterdata[1]['policyamount']).toFixed(2)]

            
         
        },
        {
            name:'Medical',
            type:'bar',
            data:[Number(filterdata[2]['policyamount']).toFixed(2)]

            
       
        },
        {
            name:'Motor',
            type:'bar',
            data:[Number(filterdata[3]['policyamount']).toFixed(2)]
            

        },
        {
            name:'Life',
            type:'bar',
            data:[Number(filterdata[4]['policyamount']).toFixed(2)]

          
        }
    ]
};
                    

// use configuration item and data specified to show chart
myChart.setOption(option, true), $(function() {
            function resize() {
                setTimeout(function() {
                    myChart.resize()
                }, 100)
            }
            $(window).on("resize", resize), $(".sidebartoggler").on("click", resize)
        });
    }

function getYearArray(yearStart, currentYear) {
   var yearArray = [];
   var iCount =0;
   for(var i=yearStart; i<=currentYear;i++) {
      yearArray[iCount] = i; 
      iCount++;
   }
   return yearArray;
    
}
</script>




@endsection

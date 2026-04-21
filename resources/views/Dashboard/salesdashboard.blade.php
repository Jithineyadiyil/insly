
 
 <div class="row">
                    <!-- Column -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">New Leads</h5>
                                <div class="d-flex no-block align-items-center m-t-20 m-b-20">
                                    <div id="sparklinedash"><canvas width="67" height="30" style="display: inline-block; width: 67px; height: 30px; vertical-align: top;"></canvas></div>
                                    <div class="ml-auto">
                                        <h2 class="text-success"><i class="ti-arrow-up"></i> <span class="counter">{{$dashboardDetails['leadsCount']}}</span></h2>
                                    </div>
                                </div>
                            </div>
                            <div id="sparkline8" class="sparkchart"></div>
                        </div>
                    </div>
                    <!-- Column -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">New customer</h5>
                                <div class="d-flex no-block align-items-center m-t-20 m-b-20">
                                    <div id="sparklinedash2"><canvas width="67" height="30" style="display: inline-block; width: 67px; height: 30px; vertical-align: top;"></canvas></div>
                                    <div class="ml-auto">
                                        <h2 class="text-purple"><i class="ti-arrow-up"></i> <span class="counter">{{$dashboardDetails['customerCount']}}</span></h2>
                                    </div>
                                </div>
                            </div>
                            <div id="sparkline8" class="sparkchart"></div>
                        </div>
                    </div>
                    <!-- Column -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Renewals</h5>
                                <div class="d-flex no-block align-items-center m-t-20 m-b-20">
                                    <div id="sparklinedash3"><canvas width="67" height="30" style="display: inline-block; width: 67px; height: 30px; vertical-align: top;"></canvas></div>
                                    <div class="ml-auto">
                                        <h2 class="text-info"><i class="ti-arrow-up"></i> <span class="counter">{{$dashboardDetails['renewalCount']}}</span></h2>
                                    </div>
                                </div>
                            </div>
                            <div id="sparkline8" class="sparkchart"></div>
                        </div>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Production</h5>
                                <div class="d-flex no-block align-items-center m-t-20 m-b-20">
                                    <div id="sparklinedash4"><canvas width="67" height="30" style="display: inline-block; width: 67px; height: 30px; vertical-align: top;"></canvas></div>
                                    <div class="ml-auto">
                                        <h2 class="text-danger"><i class="ti-arrow-up"></i> <span class="counter">{{ number_format($dashboardDetails['policySum'], 0, '.', ',')   }}</span></h2>
                                    </div>
                                </div>
                            </div>
                            <div id="sparkline8" class="sparkchart"></div>
                        </div>
                    </div>
                    <!-- Column -->
                </div>

 @if(in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles))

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
                   @include('Dashboard.slatemplate',['monthDetails'=>$dashboardDetails['monthlyDetails']])                  
                    
                </div>
                
                
                
            </div>
        </div>
            
    </div>
</div>
 @endif 

@if(in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES_HEAD', Auth::user()->roles))
<div class="row">
    
                                                 
                                
                               
                                   
                                     <div class="col-lg-12">
      <div class="card">
                <div class="card-body">
                                    <div class="table-responsive m-t-40">
                     <table class="  table table-bordered table-striped color-table info-table" style="width:99%">
                    <thead>
                        <tr>
                            <th  class="nowrap">Name</th>
                            <th  class="nowrap">Customers</th>
                            <th  class="nowrap">Leads</th>                           
                            <th  class="nowrap">Under process</th>                           
                            <th  class="nowrap">Completed</th>
                            <th  class="nowrap">Lost</th>
                            <th  class="nowrap">Total</th>
                            
                            
                        </tr>
                        @foreach($countDetails as $key => $countarray)
                        
                         <tr>
                            <td>{{$key}}</td>
                            <td>{{$countarray['customercount']}}</td>
                            <td>{{$countarray['leadscount']}}</td>
                            <td>{{$countarray[0]+$countarray[1]}}</td>                                                
                            <td>{{$countarray[7]}}</td>
                            <td>{{$countarray[10]}}</td>
                            <td>{{$countarray[10]+$countarray[0]+$countarray[1]+$countarray[7]}}</td>
                            
                        </tr>
                        @endforeach
                    </thead>
                    <tbody>
           
                   </tbody>
                </table>
                        
                    </div>
                                                     
 </div>
                        </div>
        
    </div>
       </div>   
@elseif(in_array('ROLE_SALES', Auth::user()->roles) && isset($countDetails[Auth::user()->name]))
 <div class="card-group">
                    <div class="card bg-cyan text-white">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex no-block align-items-center text-white">
                                        <div>
                                            <h3><i class="icon-bag"></i></h3>
                                            <p class="text-white">OPEN</p>
                                        </div>
                                        <div class="ml-auto">
                                            <h2 class="counter text-white">{{$countDetails[Auth::user()->name][0]}}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="progress">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 85%; height: 6px;" aria-valuenow="{{$countDetails[Auth::user()->name][0]}}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                    <div class="card bg-cyan text-white">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex no-block align-items-center">
                                        <div>
                                            <h3><i class="icon-bag"></i></h3>
                                            <p class="text-white">UNDER PROCESS</p>
                                        </div>
                                        <div class="ml-auto">
                                            <h2 class="counter text-white">{{$countDetails[Auth::user()->name][1]}}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="progress">
                                        <div class="progress-bar bg-blue" role="progressbar" style="width: 85%; height: 6px;" aria-valuenow="{{$countDetails[Auth::user()->name][1]}}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                    <div class="card bg-cyan text-white">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex no-block align-items-center">
                                        <div>
                                            <h3><i class="icon-bag"></i></h3>
                                            <p class="text-white">COMPLETED</p>
                                        </div>
                                        <div class="ml-auto">
                                            <h2 class="counter text-white">{{$countDetails[Auth::user()->name][7]}}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="progress">
                                        <div class="progress-bar bg-purple" role="progressbar" style="width: 85%; height: 6px;" aria-valuenow="{{$countDetails[Auth::user()->name][7]}}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                    <div class="card bg-cyan text-white">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex no-block align-items-center">
                                        <div>
                                            <h3><i class="icon-bag"></i></h3>
                                            <p class="text-white">LOST</p>
                                        </div>
                                        <div class="ml-auto">
                                            <h2 class="counter text-white">{{$countDetails[Auth::user()->name][10]}}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="progress">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 85%; height: 6px;" aria-valuenow="{{$countDetails[Auth::user()->name][10]}}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
      
          @endif              
                         
          
          
                 
          
          
<!------------------------------------------------------------------------------          APPOINTMENT DETAILS OF THE DEPARTMENT-->
      @if(count($eventDetails)>0)                   
<div class="row">

        

    
   
                                     <div class="col-lg-12">
      <div class="card">
                <div class="card-body">
                    <h4 style="font-weight: 500;font-size: 1.125rem;">Appointment details</h4>
                                    <div class="table-responsive m-t-40">
                     <table class="table table-bordered table-striped color-table info-table" style="width:99%">
                    <thead>
                        <tr>
                            <th  class="nowrap">Name</th>
                            <th  class="nowrap">Meeting</th>
                            <th  class="nowrap">Visit</th>                           
                            <th  class="nowrap">Call</th>
                            <th  class="nowrap">Task</th>
  
                        </tr>
                        @foreach($eventDetails as $ekey => $events)
                        @php
                        $activityType = array_keys($events);
                        $firstKey = array_key_first($events);
                        @endphp
                         <tr>
                            <td>{{$events[$firstKey]['name']}}</td>

                            @if(in_array(1,$activityType))
                            <td><a href="{{route('listactivity',$ekey)}}" target="_blank">{{$events[1]['count']}}</a></td>
                            @else
                             <td>0</td>
                            @endif
                            
                            @if(in_array(2,$activityType))
                            <td><a href="{{route('listactivity',$ekey)}}" target="_blank">{{$events[2]['count']}}</a></td>
                            @else
                             <td>0</td>
                            @endif
                            
                            @if(in_array(3,$activityType))
                            <td><a href="{{route('listactivity',$ekey)}}" target="_blank">{{$events[3]['count']}}</a></td>
                            @else
                             <td>0</td>
                            @endif
                            
                             
                            @if(in_array(4,$activityType))
                            <td><a href="{{route('listactivity',$ekey)}}" target="_blank">{{$events[4]['count']}}</a></td>
                            @else
                             <td>0</td>
                            @endif
                            
                           
                            
                            
                            
                        </tr>
                        @endforeach
                    </thead>
                    <tbody>
           
                   </tbody>
                </table>
                        
                    </div>
                                                     
 </div>
                        </div>
        
    </div>
       </div>  
        
@endif
    
 <!------------------------------------------------------------------------------          APPOINTMENT DETAILS OF THE DEPARTMENT-->  
  

<div class="row">
                    <!-- Column -->
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h5 class="card-title m-b-40">SALES IN {{date('Y')}}</h5>
                                        <p>Sales lead is a potential sales contact, individual or organization that expresses an interest in our insurance services who may may eventually become our customer.</p>
                                        <p>Customer is a contact, individual or organization that have a policy issued through us.</p>
                                    </div>
                                    <div class="col-md-8 col-sm-6 col-xs-12">
                                       <ul class="list-inline text-right">
                                    <li>
                                        <h5><i class="fa fa-circle m-r-5 text-cyan"></i>Customers</h5>
                                    </li>
                                    <li>
                                        <h5><i class="fa fa-circle m-r-5 text-primary"></i>Leads</h5>
                                    </li>
                                </ul>
                                        
                                        <div id="leadsgraph" style="height: 250px;">
                                            
                                            
</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                </div>





<div class="row">
    <div class="col-lg-12">
      <div class="card">
                <div class="card-body">
                    <ul class="panel-actions list-inline pull-right dib_head" >

                                <li><a href="{{ route('customeradd') }}" ><span class="icon-add fas fa-plus large-size" data-toggle="tooltip" title="Add leads" ></span></a></li>


                            </ul> <h4 style="font-weight: 500;font-size: 1.125rem;">Leads</h4>
                                
                                
                                <div class="table-responsive m-t-40">
                     <table class="  table table-bordered table-striped dpib_leads_table color-table info-table" >
                    <thead>
                        <tr>
                            <th style="width: 15%" class="nowrap">customerName</th>
                            <th  class="nowrap">customer_idcode</th>                           
                            <th  class="nowrap">customer_customercode</th>
                            <th  class="nowrap">customer_type</th>
                            <th  class="nowrap">customer_email</th>
                            <th  class="nowrap">customer_phone</th>
                            <th  class="nowrap">saleschannel_name</th>
                            <th  class="nowrap">customergroup_name</th>
                            
                        </tr>
                    </thead>
                    <tbody>
           
                   </tbody>
                </table>
                                </div>
                            </div>
                        </div>
        
    </div>
        
        

    
   <div class="col-lg-12">
<div class="card">
                            <div class="card-body">
                                
                                 <ul class="panel-actions list-inline pull-right dib_head" >

                                <li><span class="icon-add fas fa-plus large-size dpib_client_request_add" data-toggle="tooltip" title="Add quote request" ></span></li>


                            </ul> <h4 style="font-weight: 500;font-size: 1.125rem;">Requests</h4>
                              
                                
                                <div class="table-responsive m-t-40">
                                    <table id="myTable" class="table table-bordered table-striped dpib_quote_request_list color-table info-table">
                                        <thead>
                                       <tr>
                            <th style="width: 15%" class="nowrap">Request id</th>
                            <th style="width: 15%" class="nowrap">Customer name</th>                           
                            <th  class="nowrap" style="width: 10%">Type</th>
                            <th  class="nowrap" style="width: 15%">Description</th>
                            <th  class="nowrap" style="width: 10%">Status</th>
                            <th  class="nowrap" style="width: 10%">Created at</th>
                            <th  class="nowrap" style="width: 15%">Last modified at</th>
                           
                        </tr>
                                        </thead>
                                        
                                    </table>
                                </div>
                            </div>
                        </div>
</div>
</div>
   
                      @if(count($notificationDetails) > 0)  
            <div class="row">
   <div class="col-lg-12">          
                      <div class="card">
                          <div class="card-body">
                            <h4 class="card-title">Notifications</h4>  
                                <div class="">
                                        <div class="">
                                            <select class="dpib_notification_action" name="type" tabindex="-1" >
                                                <option selected="selected" value="">--not select--</option>
                                                <option value="1">Disable notification</option>
                                               
                                            </select>
                                            <div class="dropDownSelect2"></div>
                                        </div>
                                    </div>
                             <div class="table-responsive m-t-40">
                            <table class="table table-bordered table-striped dpib_notification_table color-table info-table">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Request id</th>
                                                <th>Client</th>
                                                <th>Insurer</th>
                                                <th>Notification type</th>
                                                <th>Send date</th>                                               
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($notificationDetails as $notification)
                                            <tr class="tr-shadow">
                                                <td>
                                                    <label class="au-checkbox">
                                                        <input type="checkbox" name="brokinfslipid_{{$notification->crmId}}" value="{{$notification->brokenId}}" class="notofocation_change_id">
                                                        <span class="au-checkmark"></span>
                                                    </label>
                                                </td>                                              
                                                <td>
                                                    <span class="block-email"><a href='{!! route("crmrequestOverview",[$notification->crm_id]) !!}'>{{$notification->crm_request_id}}</a></span>
                                                </td>
                                                <td class="desc">{{$notification->client}}</td>
                                                <td class="desc">{{$notification->insurer}}</td>
                                                <td>Quote notification</td>
                                                <td>{{date('d-m-Y',strtotime($notification->updatedDate))}}</td>
                                               
                                                
                                            </tr>
<!--                                            <tr class="spacer"></tr>-->
                                            @endforeach
                                            
                                   
                                        </tbody>
                                    </table>
                             </div>
                          </div>
                          </div>
                    </div>
</div>    
                      @endif     
                      
     @section('innerpagescript')                 
                      
                      <script>
                          $(function(){
                              
                        var filterdata = @json($dashboardDetails['monthlyDetails']); 
    var currentMonth = "{{$dashboardDetails['currentmonth']}}";
    var target =  @json($dashboardDetails['target']);
    graphCreation(filterdata,currentMonth);      
                              
                              
                              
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
                      
                      
                      
                      
                      
                      
                      </script>
                      @endsection
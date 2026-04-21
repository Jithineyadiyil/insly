
@if(in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles))
<div class="row">
    <!-- Column -->
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Customers</h5>
                <div class="d-flex no-block align-items-center m-t-20 m-b-20">
                    <div id="sparklinedash"><canvas width="67" height="30" style="display: inline-block; width: 67px; height: 30px; vertical-align: top;"></canvas></div>
                    <div class="ml-auto">
                        <h2 class="text-success"><i class="ti-arrow-up"></i> <span class="counter">{{$dashboardDetails['customerCount']}}</span></h2>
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
                <h5 class="card-title">Quote</h5>
                <div class="d-flex no-block align-items-center m-t-20 m-b-20">
                    <div id="sparklinedash2"><canvas width="67" height="30" style="display: inline-block; width: 67px; height: 30px; vertical-align: top;"></canvas></div>
                    <div class="ml-auto">
                        <h2 class="text-purple"><i class="ti-arrow-up"></i> <span class="counter">{{$dashboardDetails['quoteCount']}}</span></h2>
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
                <h5 class="card-title">Policies</h5>
                <div class="d-flex no-block align-items-center m-t-20 m-b-20">
                    <div id="sparklinedash3"><canvas width="67" height="30" style="display: inline-block; width: 67px; height: 30px; vertical-align: top;"></canvas></div>
                    <div class="ml-auto">
                        <h2 class="text-info"><i class="ti-arrow-up"></i> <span class="counter">{{$dashboardDetails['policyCount']}}</span></h2>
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


@endif



@if(in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles))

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







<div class="row">
                   
                                     <div class="col-lg-12">
      <div class="card">
                <div class="card-body">
                                    <div class="table-responsive m-t-40">
                     <table class="  table table-bordered table-striped color-table info-table" style="width:99%">
                    <thead>
                        <tr>
                            <th  class="nowrap">Name</th>
                            <th  class="nowrap">Assigned</th>
                            <th  class="nowrap">Under process</th>                           
                            <th  class="nowrap">Completed</th>
                            <th  class="nowrap">Rejected</th>
                            <th  class="nowrap">Sla (Avg.)</th>
                            
                            
                        </tr>
                        @foreach($countDetails as $key => $countarray)
                        
                         <tr>
                            <td>{{$key}}</td>
                            <td>{{$countarray[0]}}</td>
                            <td>{{$countarray[1]}}</td>                         
                            <td>{{$countarray[2]}}</td>
                            <td>{{$countarray[3]}}</td>
                            <td>@if(isset($countarray['sla']))
                                {{   number_format($countarray['sla'], 2, '.', ',')   }}
                                @else
                                0
                                @endif
                            
                            </td>
                            
                            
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

@if(in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL_LEAD', Auth::user()->roles))

<div class="row">
                   
                                     <div class="col-lg-12">
      <div class="card">
                <div class="card-body">
                                    <div class="table-responsive m-t-40">
                                       
                                        
                     <table class="  table table-bordered table-striped color-table info-table" style="width:99%">
                    <thead>
                        <tr>
                            <th  class="nowrap">Status</th>
                            <th  class="nowrap">Sales Sla(Avg)</th>
                            <th  class="nowrap">Technical Sla(Avg)</th>                           
                          
                        </tr>
                        @foreach($sladetails as $keystring => $slaavg)
                        
                         <tr>
                        
                            <td>{{ucfirst($keystring)}}</td>
                            @if(in_array($keystring, $dashboardDetails['salessla']))
                            <td>{{number_format($slaavg, 2, '.', ',')}} </td>
                            @else
                            <td>0</td>
                            @endif
                            
                             @if(in_array($keystring, $dashboardDetails['technicalsla']))
                            <td>{{number_format($slaavg, 2, '.', ',')}}</td>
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
         
@elseif(in_array('ROLE_TECHNICAL', Auth::user()->roles) && isset($countDetails[Auth::user()->name]))
 <div class="card-group">
                    <div class="card bg-cyan text-white">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex no-block align-items-center text-white">
                                        <div>
                                            <h3><i class="icon-bag"></i></h3>
                                            <p class="text-white">ASSIGNED</p>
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
                                            <h2 class="counter text-white">{{$countDetails[Auth::user()->name][2]}}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="progress">
                                        <div class="progress-bar bg-purple" role="progressbar" style="width: 85%; height: 6px;" aria-valuenow="{{$countDetails[Auth::user()->name][2]}}" aria-valuemin="0" aria-valuemax="100"></div>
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
                                            <p class="text-white">REJECTED</p>
                                        </div>
                                        <div class="ml-auto">
                                            <h2 class="counter text-white">{{$countDetails[Auth::user()->name][3]}}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="progress">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 85%; height: 6px;" aria-valuenow="{{$countDetails[Auth::user()->name][3]}}" aria-valuemin="0" aria-valuemax="100"></div>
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



<div class="row hide">
    <!-- Column -->
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h5 class="card-title m-b-40">TECHNICAL IN {{date('Y')}}</h5>
                        <p>Sales lead is a potential sales contact, individual or organization that expresses an interest in our insurance services who may may eventually become our customer.</p>
                        <p>Customer is a contact, individual or organization that have a policy issued through us.</p>
                    </div>
                    <div class="col-md-8 col-sm-6 col-xs-12">
                        <ul class="list-inline text-right">
                            <li>
                                <h5><i class="fa fa-circle m-r-5 text-primary"></i>Production</h5>
                            </li>
                            <li>
                                <h5><i class="fa fa-circle m-r-5 text-cyan"></i>Endorsement</h5>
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
                <h4 class="card-title">Requests</h4>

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

<div class="row">

<!--    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                
                <h4 class="card-title">Quotes</h4>

                <div class="table-responsive m-t-40">
                    <table class="table table-bordered table-striped dpib_customer_doc color-table info-table" >
                        <thead>
                            <tr>
                                <th  class="nowrap" >Customer</th>
                                <th style="width: 15%" class="nowrap">File</th>
                                <th style="width: 15%" class="nowrap">Company</th>                           
                                <th  class="nowrap" >Product</th>

                                <th  class="nowrap" >Uploaded By</th>
                                <th  class="nowrap" >Uploaded at</th>

                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>  



    </div>-->
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                 <ul class="panel-actions list-inline pull-right dib_head" >

                                <li ><a class="dpib_quote_request_add large-size"  href='{!! route("createpolicy") !!}'><span class="icon-add fas fa-plus large-size" data-toggle="tooltip" title="" data-original-title="Add policy" data-toggle="modal" data-target="#dpib_quote_request_add"></span></a></li>


               </ul>
                <h4 class="card-title" style="font-weight: 500;width:50%;">Policy</h4>

                <div class="table-responsive m-t-40">
                     <table class="table table-bordered table-striped dpib_policy_list color-table info-table" >
                    <thead>
                        <tr>
                            <th style="width: 5%" class="nowrap">Policy No</th>
                            <th style="width: 5%" class="nowrap">Insurer</th>                      
                            <th  class="nowrap" >Validity</th>
                            <th  class="nowrap" >Customer</th>
                            <th  class="nowrap" >Object</th>
                            <th  class="nowrap" >Status</th>                            
                        </tr>
                    </thead>
                    <tbody>
           
                   </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

<!-- <div class="col-lg-12">

        <div class="card">
            <div class="card-body">
                <ul class="panel-actions list-inline pull-right dib_head" >

                                <li ><a class="dpib_quote_request_add large-size"  href='{{ route('customeradd') }}'><span class="icon-add fas fa-plus large-size" data-toggle="tooltip" title="" data-original-title="Add customer" data-toggle="modal" data-target="#dpib_quote_request_add"></span></a></li>


               </ul>
                <h4 class="card-title" style="width:50%">Customers</h4>

                <div class="table-responsive m-t-40">
                    <table class="table table-bordered table-striped dpib_leads_table color-table info-table" >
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



    </div>-->

<!-- Reminder details -->
<!--<div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title" style="width:50%">Reminders</h4>

                <div class="table-responsive m-t-40">
                    <table class="table table-bordered table-striped dpib_reminders_table color-table info-table" style="width:100%">
                        <thead>
                            <tr>
                                <th  class="nowrap" style='width:50%'>Details</th>
                                <th  class="nowrap" style='width:50%'>Actions</th>                           
                                

                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>



    </div>-->


</div>

@section('innerpagescript')
<script>
$(function(){
   var filterdata = @json($dashboardDetails['monthlyDetails']); 
    var currentMonth = "{{$dashboardDetails['currentmonth']}}";
    var target =  @json($dashboardDetails['target']);
        graphCreation(filterdata,currentMonth);
    
   
 var encolumnDefs = [];
    var policyTable = '';
  
 
    
        encolumnDefs.push({"name": 'policyno',  "targets": 0, data: function (row, type, val, meta) {
                
                            var urlString = '{!! route("policyoverview",["##RID"]) !!}';
                            var link = urlString.replace("##RID", row['mainId']);
                             @if (in_array('ROLE_TECHNICAL_MANAGER', Auth::user()->roles) || in_array('ROLE_TECHNICAL', Auth::user()->roles)) 
                             var subject =   (row['policy_number'] !==null) ? "<a href='"+link+"'>"+ row['policy_number']+"</a>": "<a href='"+link+"'>"+"---not issued---"+"</a>";
                         @else
                              var subject =   (row['policy_number'] !==null) ?  row['policy_number']: "---not issued---";
                        @endif
                            var subject =   (row['policy_number'] !==null) ? "<a href='"+link+"'>"+ row['policy_number']+"</a>": "<a href='"+link+"'>"+"---not issued---"+"</a>";
                            row.sortData = row['mainId'];
                            row.displayData = subject; 
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        encolumnDefs.push({"name": "insurer",  "targets": 1, "orderable": false,data: function (row, type, val, meta) {
                            var subject = row['insurer_name'];
                            row.sortData = row['insurer_name'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        encolumnDefs.push({"name": 'validity',  "targets": 2, "orderable": false, data: function (row, type, val, meta) {
                            var subject =row['startDate']+ " - " +row['endDate'] ;
                            row.sortData = row['start_date'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});  
        encolumnDefs.push({"name": 'customer',  "targets": 3, "orderable": false, data: function (row, type, val, meta) {
                            var subject =  row['customerName'];
                            row.sortData = row['customerName'];
                            row.displayData = subject;                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});              
                    
        encolumnDefs.push({"name": 'object',  "targets": 4, data: function (row, type, val, meta) {
                       var subject = row['product_name'];
                           
                            
                            var objectJson = JSON.parse(row['objectdetails']);
                            var objectString =(row['product_name']!=null) ? row['product_name']+'<br>':'-';
                            if(_.size(objectJson) >0) {
                                $.each(objectJson,function(key,value){
                                  objectString+= createObjectColumnValue(value,value.object_type);                                
                                   
                               })
                            }
                           // newString = (objectString !='') ? objectString.slice(0, -1) :'' ;
                            row.sortData = (objectString !='') ? objectString.slice(0, -1) :'' ;
                            row.displayData = (objectString !='') ? objectString.slice(0, -1) :'' ;                         
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});                
                    
        encolumnDefs.push({"name": 'status',  "targets": 5, "orderable": false, data: function (row, type, val, meta) {
                            var subject = row['statusString'];
                            row.sortData =row['policy_status'];;
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
                  
                    
        
       
      policyTable =   $('.dpib_policy_list').DataTable( {
                data: {!! $dashboardDetails['allpolicies'] !!},
                autoWidth: true,
                stateSave: false,
                stateDuration: 60 * 60 * 24,
                responsive: true,
                deferRender: true,
                lengthChange: true,
                pagination: true,
                rowLength: true,
                scrollX: true,
                pagingType: 'full_numbers',
                processing: true,
                serverSide: false,
                destroy: true,
                order: [[2, "desc"]],
                pageLength: 5,
                displayLength: 5,
                autoFill: false,
                search: false,
                columnDefs:encolumnDefs,
                language: {

                                paginate: {
                                    "first": '<i class="fa fa-angle-double-left"></i>',
                                    "last": '<i class="fa fa-angle-double-right"></i>',
                                    "next": '<i class="fa fa-angle-right"></i>',
                                    "previous": '<i class="fa fa-angle-left"></i>'
                                }
                            },
                dom: "Bfrtip"
     
    } ); 
    
    //Quotessss
    
    var qcolumnDefs = [];
    var customerQuoteTable = '';
     qcolumnDefs.push({"name": "customername",  "targets": 0, "orderable": false,data: function (row, type, val, meta) {
                            var subject = row['customerName'];
                            row.sortData = row['customerName'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        qcolumnDefs.push({"name": 'filename',  "targets": 1, data: function (row, type, val, meta) {
                            var subject = row['file_name'];
                            row.sortData = row['file_name'];
                            linkString = "<a href='{!! route('getfiledownload',['##CID','quote', '0', '##FILE',0]) !!}'>"+subject+"</a>";
                             var link = linkString.replace("##CID", row['customer_id']).replace("##FILE", subject);
                            row.displayData = link;
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
        qcolumnDefs.push({"name": "company",  "targets": 2, "orderable": false,data: function (row, type, val, meta) {
                            var subject = row['insurer_name'];
                            row.sortData = row['insurer_name'];
                            row.displayData = subject;
                           
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});            
                    
        qcolumnDefs.push({"name": "product",  "targets": 3, "orderable": false,data: function (row, type, val, meta) {
                            var subject = row['product_name'];
                            row.sortData = row['product_name'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});            
                              
       
                    
                
                    
        qcolumnDefs.push({"name": 'Uploaded by',  "targets": 4, "orderable": false, data: function (row, type, val, meta) {
                            var subject = row['uploadedBy'];
                            row.sortData = row['uploadedBy'];
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
                    
        qcolumnDefs.push({"name": 'Uploaded at',  "targets": 5, "orderable": false, data: function (row, type, val, meta) {
                            var subject = (row['created_at'] !=null)? row['created_at']:'-';
                            row.sortData =(row['created_at'] !=null)? row['created_at']:'-';
                            row.displayData = subject;
                           
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
      
                    
        
       
       
       
       
      customerQuoteTable =   $('.dpib_customer_doc').DataTable( {
                data: {!! $dashboardDetails['quoteData'] !!},
                autoWidth: true,
                stateSave: false,
                stateDuration: 60 * 60 * 24,
                responsive: true,
                deferRender: true,
                lengthChange: true,
                pagination: true,
                rowLength: true,
                scrollX: true,
                pagingType: 'full_numbers',
                processing: true,
                serverSide: false,
                destroy: true,
                order: [[4, "desc"]],
                pageLength: 10,
                displayLength: 10,
                autoFill: false,
                search: false,
                columnDefs:qcolumnDefs,
                language: {

                                paginate: {
                                    "first": '<i class="fa fa-angle-double-left"></i>',
                                    "last": '<i class="fa fa-angle-double-right"></i>',
                                    "next": '<i class="fa fa-angle-right"></i>',
                                    "previous": '<i class="fa fa-angle-left"></i>'
                                }
                            },
                dom: "Bfrtip"
     
    } ); 

// Reminder details
 //Quotessss
    
    var rcolumnDefs = [];
    var reminderTable = '';
     rcolumnDefs.push({"name": "customername",  "targets": 0, "orderable": false,data: function (row, type, val, meta) {
                            var subject = row['details'];
                            row.sortData = row['details'];
                            row.displayData = subject;                          
                            
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}});
        rcolumnDefs.push({"name": 'filename', "orderable": false, "targets": 1, data: function (row, type, val, meta) {
                       
                            linkString = '<a class="dpib_brokingslip_sendmail" openUrl="{!! route("mailform",["##REID"]) !!}" data-title="Send reminder"><span class="fas fa-envelope text-blue mr-right" data-toggle="tooltip" title="" data-original-title="Send email" ></span></a>';

                             var link = linkString.replace("##REID", row['id']);
                            row.displayData = link;
                          
                            return row;
                        }, render: {"_": 'sortData', "display": 'displayData', 'filter': 'sortData'}}); 
                    
      
                    
        
       
       
       
       
      reminderTable =   $('.dpib_reminders_table').DataTable( {
                data: {!! $reminderDetails !!},
                autoWidth: true,
                stateSave: false,
                stateDuration: 60 * 60 * 24,
                responsive: true,
                deferRender: true,
                lengthChange: true,
                pagination: true,
                rowLength: true,
                scrollX: true,
                pagingType: 'full_numbers',
                processing: true,
                serverSide: false,
                destroy: true,
                order: [[0, "desc"]],
                pageLength: 10,
                displayLength: 10,
                autoFill: false,
                search: false,
                columnDefs:rcolumnDefs,
                language: {

                                paginate: {
                                    "first": '<i class="fa fa-angle-double-left"></i>',
                                    "last": '<i class="fa fa-angle-double-right"></i>',
                                    "next": '<i class="fa fa-angle-right"></i>',
                                    "previous": '<i class="fa fa-angle-left"></i>'
                                }
                            },
                dom: "Brtip"
     
    } ); 

sendReminderNotification();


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

})



    
     function createObjectColumnValue(objectJson,objectType) {
        var objectString =''; 
        var personArray =['address','gender','last_name','dob'];
        var vehicleArray =['make','model','year','license_plate'];
        var propertyArray = ['property_type','year_built','area','construction_material'];

        $.each(objectJson,function(key,value){
              
                                 if(objectType =='person' && $.inArray( key, personArray )> -1) {
                                   objectString +=(value !==null) ? value+"," : '';
                                 } else if(objectType =='vehicle' && $.inArray( key, vehicleArray )> -1){
                                    objectString +=(value !==null) ? value+",": ''; 
                                 } else if(objectType =='property' && $.inArray( key, propertyArray )> -1){
                                    objectString +=(value !==null) ? value+",": '';
                                 }
                                 
                                   
                               });
                               
                               return objectString;
   
   }

function sendReminderNotification() {
    let _that = this;
    $(document).off('click', '.dpib_brokingslip_sendmail');
    $(document).on('click', '.dpib_brokingslip_sendmail', function() {
      let title = $(this).attr('data-title');

      $.ajax({
        url: $(this).attr('openUrl'),
        type: "GET"

      }).done(function(data) {
        $("#db_brokenslip_send_popup").remove();
        $('body').append('<div id="db_brokenslip_send_popup" title="' + title + '" style="display:none" >' + data.content + '</div>');
        var dialogElement = $("#db_brokenslip_send_popup");
        dialogElement.dialog({
          width: 900,          
          modal: true,
          buttons: {
            "Send": {
              class: "btn waves-effect waves-light btn-rounded btn-success",
              text:'Send',
              click: function() {
                // dialogElement.dialog('close');
                //   dialogElement.remove();  

                var isValid = true;
                var errorMessage = "";
                var i = 0;
                $("#form_reminder_sendmail .required:visible").each(function() {
                  if ($(this).val() == '' || $(this).val() == null) {
                    isValid = false;
                    $(this).addClass('error');
                    if (i == 0) {
                      errorMessage += "<b>The following errors occurred while validating data:" + "</b><br/>";
                      i++;
                    }
                    errorMessage += "<b>" + $(this).attr('error-message') + "</b><br/>"

                  } else if ($(this).attr('type') == 'email' && (/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/.test($(this).val()) == false)) {
                    isValid = false;
                    $(this).addClass('error');
                    if (i == 0) {
                      errorMessage += "<b>The following errors occurred while validating data:" + "</b><br/>";
                      i++;
                    }
                    errorMessage += "<b>Please enter valid email address</b><br/>"
                  } else {
                    $(this).removeClass('error');
                  }
                });


                if (isValid) {
                  $("form#form_reminder_sendmail").submit();
                } else {
                  DIB.alert(errorMessage, 'Error!!!!');
                }
              }
            },

          }
        });


        DIB.centerDialog();
      });

      DIB.centerDialog();
    });

  }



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
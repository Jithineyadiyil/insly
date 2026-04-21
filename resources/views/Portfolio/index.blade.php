@extends('layouts.elite' )
@section('content')
<div class="row">

    <div class="col-md-12 card" >

        <ul class="nav nav-tabs" role="tablist" id="portfolio_tabs">
            <li id="tab_premium" data-tabname= "premium" class="nav-item" onclick="TAB.select('premium', null, 1)"> <a class="nav-link active" data-toggle="tab" href="#content_overview" role="tab" aria-selected="true"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Target vs Actual Premium</span></a> </li>

            <li id="tab_revenue" data-tabname= "revenue" class="nav-item" onclick="TAB.select('revenue', null, 0)"> <a class="nav-link" data-toggle="tab" href="#content_crm" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Target Vs Actual Revenue </span></a> </li>
            <li id="tab_diversification" data-tabname= "diversification" class="nav-item" onclick="TAB.select('diversification', null, 0)"> <a class="nav-link" data-toggle="tab" href="#content_document" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Diversification </span></a> </li>
            <li id="tab_insurer" data-tabname= "insurer" class="nav-item" onclick="TAB.select('insurer', '{{route('insurerportfolio',[date('n'),date('n'),date('Y')])}}', 0)"> <a class="nav-link" data-toggle="tab" href="#content_log" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="ti-email"></i></span> <span class="hidden-xs-down">Insurers</span></a> </li>
            <li id="tab_renewals" data-tabname= "renewals" class="nav-item" onclick="TAB.select('renewals', '{{route('renewalportfolio',[date('n'),date('n'),date('Y')])}}', 0 )"> <a class="nav-link" data-toggle="tab" href="#content_timeline" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="fa fa-th-list"></i></span> <span class="hidden-xs-down">Renewals</span></a> </li>
            <li id="tab_ratio" data-tabname= "ratio" class="nav-item" onclick="TAB.select('ratio', '{{route('conversionportfolio',[date('n'),date('n'),date('Y')])}}', 0 )"> <a class="nav-link" data-toggle="tab" href="#content_users" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="fas fa-users"></i></span> <span class="hidden-xs-down">Conversion Ratio</span></a> </li>
            <li id="tab_performance" data-tabname= "performance" class="nav-item" onclick="TAB.select('performance', '{{route('saleperformanceportfolio',[$quarter])}}', 0 )"> <a class="nav-link" data-toggle="tab" href="#content_activity" role="tab" aria-selected="false"><span class="hidden-sm-up"><i class="fas fa-users"></i></span> <span class="hidden-xs-down">Sales Performance</span></a> </li>

        </ul>


    </div>

    <div id="content_premium" class="tabcontent col-12" rel="" >
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Monthly </h4>
                        {{ Form::open(array('route' => 'premiumportfolioexport', 'name' => 'portfolioForm','id'=>'portfolioForm' ) ) }}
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

                            <option value='{{date('Y')}}' selected>{{date('Y')}}</option>


                        </select> 
                        <button type="button"  class='btn btn-primary' id='filter_finance_monthly_sla'>Filter</button>
                        <button type="button" class='btn btn-secondary' id='filter_target_premium_export'>Export</button>
                   {{ Form::close() }}
                        <div id="dpib_portfolio_premium" class='row' style='margin-top: 50px;'>




                        </div>



                    </div>
                </div>

            </div>
        </div>

    </div>
    <div id="content_revenue" class="tabcontent col-12"  style="display:none">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Monthly </h4>
                        {{ Form::open(array('route' => 'revenueportfolioexport', 'name' => 'revenueportfolioForm','id'=>'revenueportfolioForm' ) ) }}
                        <select name="dpib_month" id="dpib_month_revenue" class="custom-select col-2">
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
                        <select name="dpib_month_1" id="dpib_month_revenue_1" class="custom-select col-2">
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


                        <select name="dpib_Year"  class="custom-select col-2" id="dpib_year_revenue">

                            <option value='{{date('Y')}}' selected>{{date('Y')}}</option>


                        </select>
                             
                        <button type="button" class='btn btn-primary' id='filter_revenue_monthly_sla'>Filter</button>
                       <button type="button" class='btn btn-secondary' id='export_revenue_monthly_sla'>Export</button>
                        {{ Form::close() }}
                        
                        <div id="dpib_portfolio_revenue" class='row' style='margin-top: 50px;'>




                        </div>



                    </div>
                </div>

            </div>
        </div>

    </div>
    <div id="content_diversification" class="tabcontent col-12"  style="display: none;">
         <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Monthly </h4>
                         {{ Form::open(array('route' => 'diversificationportfolioexport', 'name' => 'diversificationportfolioForm','id'=>'diversificationportfolioForm' ) ) }}
                        <select name="dpib_month" id="dpib_month_diversification" class="custom-select col-2">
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
                        <select name="dpib_month_1" id="dpib_month_diversification_1" class="custom-select col-2">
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


                        <select name="dpib_Year"  class="custom-select col-2" id="dpib_year_diversification">

                            <option value='{{date('Y')}}' selected>{{date('Y')}}</option>


                        </select> 
                         <button type="button" class='btn btn-primary' id='filter_diversification_monthly_sla'>Filter</button>
                         <button type="button" class='btn btn-secondary' id='export_diversification_monthly_sla'>Export</button>

                       
                          {{ Form::close() }}
                        <div id="dpib_portfolio_diversification" class='row' style='margin-top: 50px;'>




                        </div>



                    </div>
                </div>

            </div>
        </div>

    </div>
    <div id="content_insurer" class="tabcontent col-12"  style="display: none;">


    </div>
    <div id="content_renewals" class="tabcontent col-12"  style="display: none;">


    </div>
    <div id="content_ratio" class="tabcontent col-12"  style="display: none;">


    </div>
    <div id="content_performance" class="tabcontent col-12"  style="display: none;">


    </div>

</div>

<script id='premium_template' type='text/template'>

      <div class='col-6' >
                                <div class="table-responsive">
                                 <table class="table color-table primary-table">
                                        <thead>
                                            <tr>
                                                 <th>
                                              LOB
                                            </th>
                                                 <th>
                                                      Target

                                            </th>
                                                 <th>
                                             Actual
                                            </th>
                                                <th>
                                              Variance
                                            </th>
                                            <th>
                                              Achieve Ratio
                                            </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Medical</td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][2]["target"]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][2]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][2]["target"]-currentmonth["amountDetails"][2]).toFixed(2)  %></td>
                                                <td><%- Math.round(parseFloat(currentmonth["amountDetails"][2])/currentmonth["monthlyDetails"][2]["target"]*100)  %>%</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Motor</td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][3]["target"]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][3]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][3]["target"]-currentmonth["amountDetails"][3]).toFixed(2)  %></td>
                                                <td><%-  Math.round((parseFloat(currentmonth["amountDetails"][3])/parseFloat(currentmonth["monthlyDetails"][3]["target"]))*100) %>%</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #fb9678;color: #fff;">General</td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][1]["target"]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][1]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][1]["target"]-currentmonth["amountDetails"][1]).toFixed(2)  %></td>
                                                <td><%-  Math.round((parseFloat(currentmonth["amountDetails"][1])/parseFloat(currentmonth["monthlyDetails"][1]["target"]))*100)     %>%</td>
                                            </tr>
                                             <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Life</td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][4]["target"]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][4]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][4]["target"]-currentmonth["amountDetails"][4]).toFixed(2) %></td>
                                                <td><%- Math.round((parseFloat(currentmonth["amountDetails"][4])/parseFloat(currentmonth["monthlyDetails"][4]["target"]))*100)  %>%</td>
                                            </tr>
                                             <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Total</td>
                                                <td><%- (parseFloat(currentmonth["monthlyDetails"][4]["target"])+ parseFloat(currentmonth["monthlyDetails"][1]["target"])+parseFloat(currentmonth["monthlyDetails"][3]["target"])+parseFloat(currentmonth["monthlyDetails"][2]["target"])).toFixed(2)  %></td>
                                                <td><%- (parseFloat(currentmonth["amountDetails"][4])+parseFloat(currentmonth["amountDetails"][3])+parseFloat(currentmonth["amountDetails"][2])+ parseFloat(currentmonth["amountDetails"][1])).toFixed(2)  %></td>
                                                <td><%- ((parseFloat(currentmonth["monthlyDetails"][4]["target"])+ parseFloat(currentmonth["monthlyDetails"][1]["target"])+parseFloat(currentmonth["monthlyDetails"][3]["target"])+parseFloat(currentmonth["monthlyDetails"][2]["target"]))- (parseFloat(currentmonth["amountDetails"][4])+parseFloat(currentmonth["amountDetails"][3])+parseFloat(currentmonth["amountDetails"][2])+ parseFloat(currentmonth["amountDetails"][1]))).toFixed(2)  %></td>
                                                
                                                        
    <td>
                             <%  
                              let totaltargetpremium = parseFloat(currentmonth["amountDetails"][4])+parseFloat(currentmonth["amountDetails"][3])+parseFloat(currentmonth["amountDetails"][2])+parseFloat(currentmonth["amountDetails"][1]);
                              let totalamountpremium = parseFloat(currentmonth["monthlyDetails"][4]["target"])+parseFloat(currentmonth["monthlyDetails"][3]["target"])+parseFloat(currentmonth["monthlyDetails"][2]["target"])+parseFloat(currentmonth["monthlyDetails"][1]["target"]);
                              %>                              
                                                
                                        <%- Math.round((totaltargetpremium/totalamountpremium)*100)  %>%</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                          <div class='col-6' >



                              <div class="table-responsive">
                                    <table class="table color-table info-table">
                                        <thead>
                                            <tr>
                                                 <th>
                                              LOB
                                            </th>
                                                 <th>
                                                      {{date("Y",strtotime("-1 year"))}}

                                            </th>
                                                 <th>
                                              {{date('Y')}}
                                            </th>
                                                <th>
                                              Variance
                                            </th>
                                            <th>
                                              Growth Ratio
                                            </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                               <td style="background-color: #01c0c8;color: #fff;">Medical</td>
                                                 <td><%- parseFloat(previousyeardata["amountDetails"][2]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][2]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][2]-previousyeardata["amountDetails"][2]).toFixed(2)  %></td>
                                                <td><%- Math.round((parseFloat(currentmonth["amountDetails"][2]) - parseFloat(previousyeardata["amountDetails"][2]))/parseFloat(previousyeardata["amountDetails"][2])*100)  %>%</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #01c0c8;color: #fff;">Motor</td>
                                                <td><%- parseFloat(previousyeardata["amountDetails"][3]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][3]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][3]-previousyeardata["amountDetails"][3]).toFixed(2)  %></td>
                                                <td><%- Math.round(((parseFloat(currentmonth["amountDetails"][3]) - parseFloat(previousyeardata["amountDetails"][3]))/parseFloat(previousyeardata["amountDetails"][3]))*100)  %>%</td>
                                            </tr>
                                            <tr>
                                                 <td style="background-color: #01c0c8;color: #fff;">General</td>
                                               <td><%- parseFloat(previousyeardata["amountDetails"][1]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][1]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][1]-previousyeardata["amountDetails"][1]).toFixed(2)  %></td>
                                                <td><%- Math.round((parseFloat(currentmonth["amountDetails"][1]) - parseFloat(previousyeardata["amountDetails"][1]))/parseFloat(previousyeardata["amountDetails"][1])*100)  %>%</td>
                                            </tr>
                                            
                                              <tr>
                                                 <td style="background-color: #01c0c8;color: #fff;">Life</td>
                                                <td><%- parseFloat(previousyeardata["amountDetails"][4]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][4]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["amountDetails"][4]-previousyeardata["amountDetails"][4]).toFixed(2)  %></td>
                                                <td><%- Math.round((parseFloat(currentmonth["amountDetails"][4]) - parseFloat(previousyeardata["amountDetails"][4]))/parseFloat(previousyeardata["amountDetails"][4])*100)  %>%</td>
                                            </tr>
                                            
                                            <tr>
                                                 <td style="background-color: #01c0c8;color: #fff;">Total</td>
                                                 <td><%- (parseFloat(previousyeardata["amountDetails"][4])+parseFloat(previousyeardata["amountDetails"][3])+parseFloat(previousyeardata["amountDetails"][2])+ parseFloat(previousyeardata["amountDetails"][1])).toFixed(2) %></td>
                                                 <td><%- (parseFloat(currentmonth["amountDetails"][4])+parseFloat(currentmonth["amountDetails"][3])+parseFloat(currentmonth["amountDetails"][2])+ parseFloat(currentmonth["amountDetails"][1])).toFixed(2)  %></td>
                                                 <td><%-   ((parseFloat(currentmonth["amountDetails"][4])+parseFloat(currentmonth["amountDetails"][3])+parseFloat(currentmonth["amountDetails"][2])+ parseFloat(currentmonth["amountDetails"][1]))-(parseFloat(previousyeardata["amountDetails"][4])+parseFloat(previousyeardata["amountDetails"][3])+parseFloat(previousyeardata["amountDetails"][2])+ parseFloat(previousyeardata["amountDetails"][1]))).toFixed(2)  %></td>
                                                 <td>
                                                 <%  
                                                    let totalamountcurrent = parseFloat(currentmonth["amountDetails"][4])+parseFloat(currentmonth["amountDetails"][3])+parseFloat(currentmonth["amountDetails"][2])+parseFloat(currentmonth["amountDetails"][1]);
                                                    let totalamountprevious = parseFloat(previousyeardata["amountDetails"][4])+parseFloat(previousyeardata["amountDetails"][3])+parseFloat(previousyeardata["amountDetails"][2])+parseFloat(previousyeardata["amountDetails"][1]);
                                                    let varience = totalamountcurrent - totalamountprevious;
                                                %>        
                                                 
                                                                                  
                                                     <%- Math.round((varience/totalamountprevious)*100)  %>%
                                                     </td>
                                           
                                                     
                                                     </tr>
                                        </tbody>
                                    </table>
                                </div>


                            </div>
                   <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <div class="ct-bar-chart" style="height: 400px;" id="first_bar_chart"></div>
                            </div>
                        </div>
                    </div>
                    
             <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <div class="ct-bar-chart" style="height: 400px;" id="second_bar_chart"></div>
                            </div>
                        </div>
                    </div>

</script>

<script id='revenue_template' type='text/template'>

      <div class='col-6' >
                                <div class="table-responsive">
                                 <table class="table color-table primary-table">
                                        <thead>
                                            <tr>
                                                 <th>
                                              LOB
                                            </th>
                                                 <th>
                                                      Target

                                            </th>
                                                 <th>
                                             Actual
                                            </th>
                                                <th>
                                              Variance
                                            </th>
                                            <th>
                                              Achieve Ratio
                                            </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Medical</td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][2]["commission_target"]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][2]["commission_target"]-currentmonth["monthlyDetails"][2]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round(parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"])/currentmonth["monthlyDetails"][2]["commission_target"]*100)  %>%</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Motor</td>
                                                 <td><%- parseFloat(currentmonth["monthlyDetails"][3]["commission_target"]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][3]["commission_target"]-currentmonth["monthlyDetails"][3]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round(parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"])/currentmonth["monthlyDetails"][3]["commission_target"]*100)  %>%</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #fb9678;color: #fff;">General</td>
                                                 <td><%- parseFloat(currentmonth["monthlyDetails"][1]["commission_target"]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][1]["commission_target"]-currentmonth["monthlyDetails"][1]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round(parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"])/currentmonth["monthlyDetails"][1]["commission_target"]*100)  %>%</td>
                                            </tr>
                                             <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Life</td>
                                                 <td><%- parseFloat(currentmonth["monthlyDetails"][4]["commission_target"]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][4]["commission_target"]-currentmonth["monthlyDetails"][4]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round(parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"])/currentmonth["monthlyDetails"][4]["commission_target"]*100)  %>%</td>
                                            </tr>
                                             <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Total</td>
                                                <td><%- (parseFloat(currentmonth["monthlyDetails"][4]["commission_target"])+ parseFloat(currentmonth["monthlyDetails"][1]["commission_target"])+parseFloat(currentmonth["monthlyDetails"][3]["commission_target"])+parseFloat(currentmonth["monthlyDetails"][2]["commission_target"])).toFixed(2)  %></td>
                                                <td><%- (parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"])+ parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"])).toFixed(2)  %></td>
                                                <td><%- ((parseFloat(currentmonth["monthlyDetails"][4]["commission_target"])+ parseFloat(currentmonth["monthlyDetails"][1]["commission_target"])+parseFloat(currentmonth["monthlyDetails"][3]["commission_target"])+parseFloat(currentmonth["monthlyDetails"][2]["commission_target"]))- (parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"])+ parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"]))).toFixed(2)  %></td>
                                                <td>
                                                
                                                <%
                                                    let revenuetarget = parseFloat(currentmonth["monthlyDetails"][4]["commission_target"])+ parseFloat(currentmonth["monthlyDetails"][3]["commission_target"])+parseFloat(currentmonth["monthlyDetails"][2]["commission_target"])+parseFloat(currentmonth["monthlyDetails"][1]["commission_target"]);
                                                    let revenue = parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"])+ parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"]);
                                                %>
                                                
                                                <%- Math.round(revenue/revenuetarget*100)  %>%</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                          <div class='col-6' >



                              <div class="table-responsive">
                                    <table class="table color-table info-table">
                                        <thead>
                                            <tr>
                                                 <th>
                                              LOB
                                            </th>
                                                 <th>
                                                      {{date("Y",strtotime("-1 year"))}}

                                            </th>
                                                 <th>
                                              {{date('Y')}}
                                            </th>
                                                <th>
                                              Variance
                                            </th>
                                            <th>
                                              Growth Ratio
                                            </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                               <td style="background-color: #01c0c8;color: #fff;">Medical</td>
                                                 <td><%- parseFloat(previousyeardata["monthlyDetails"][2]["commissionAmount"]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"]-previousyeardata["monthlyDetails"][2]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round((parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"]) - parseFloat(previousyeardata["monthlyDetails"][2]["commissionAmount"]))/parseFloat(previousyeardata["monthlyDetails"][2]["commissionAmount"])*100)  %>%</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #01c0c8;color: #fff;">Motor</td>
                                                 <td><%- parseFloat(previousyeardata["monthlyDetails"][3]["commissionAmount"]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"]-previousyeardata["monthlyDetails"][3]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round((parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"]) - parseFloat(previousyeardata["monthlyDetails"][3]["commissionAmount"]))/parseFloat(previousyeardata["monthlyDetails"][3]["commissionAmount"])*100)  %>%   </td>
                                            </tr>
                                            <tr>
                                                 <td style="background-color: #01c0c8;color: #fff;">General</td>
                                               <td><%- parseFloat(previousyeardata["monthlyDetails"][1]["commissionAmount"]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"]-previousyeardata["monthlyDetails"][1]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round((parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"]) - parseFloat(previousyeardata["monthlyDetails"][1]["commissionAmount"]))/parseFloat(previousyeardata["monthlyDetails"][1]["commissionAmount"])*100)  %>%</td>
                                            </tr>
                                            
                                              <tr>
                                                <td style="background-color: #01c0c8;color: #fff;">Life</td>
                                                <td><%- parseFloat(previousyeardata["monthlyDetails"][4]["commissionAmount"]).toFixed(2)   %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"]-previousyeardata["monthlyDetails"][4]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round((parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"]) - parseFloat(previousyeardata["monthlyDetails"][4]["commissionAmount"]))/parseFloat(previousyeardata["monthlyDetails"][4]["commissionAmount"])*100)  %>%</td>
                                            </tr>
                                            
                                            <tr>
                                                 <td style="background-color: #01c0c8;color: #fff;">Total</td>
                                                 <td><%- (parseFloat(previousyeardata["monthlyDetails"][4]["commissionAmount"])+parseFloat(previousyeardata["monthlyDetails"][3]["commissionAmount"])+parseFloat(previousyeardata["monthlyDetails"][2]["commissionAmount"])+ parseFloat(previousyeardata["monthlyDetails"][1]["commissionAmount"])).toFixed(2) %></td>
                                                 <td><%- (parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"])+ parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"])).toFixed(2)  %></td>
                                                 <td><%-   ((parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"])+ parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"]))-(parseFloat(previousyeardata["monthlyDetails"][4]["commissionAmount"])+parseFloat(previousyeardata["monthlyDetails"][3]["commissionAmount"])+parseFloat(previousyeardata["monthlyDetails"][2]["commissionAmount"])+ parseFloat(previousyeardata["monthlyDetails"][1]["commissionAmount"]))).toFixed(2)  %></td>
                                                 <td>
                                                 <%
                                                    let revenuepreviousyear = parseFloat(previousyeardata["monthlyDetails"][4]["commissionAmount"])+ parseFloat(previousyeardata["monthlyDetails"][3]["commissionAmount"])+parseFloat(previousyeardata["monthlyDetails"][2]["commissionAmount"])+parseFloat(previousyeardata["monthlyDetails"][1]["commissionAmount"]);
                                                    let revenuecurrentyear = parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"])+ parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"]);
                                                    let revenuevariance = revenuecurrentyear - revenuepreviousyear;
                                                 %>
                                                 
                                                 
                                                 <%- Math.round(revenuevariance/revenuepreviousyear*100)  %>%</td>
                                            </tr>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>


                            </div>
                   <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <div class="ct-bar-chart" style="height: 400px;" id="revenue_bar_chart"></div>
                            </div>
                        </div>
                    </div>
                    
             <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title"></h4>
                                <div class="ct-bar-chart" style="height: 400px;" id="revenue_second_bar_chart"></div>
                            </div>
                        </div>
                    </div>

</script>

<script id='diversification_template' type='text/template'>

      <div class='col-12'>
                                <div class="table-responsive">
                                 <table class="table color-table primary-table">
                                        <thead>
                                            <tr>
                                                 <th>
                                              LOB
                                            </th>
                                                 <th>
                                                      GWP

                                            </th>
                                                 <th>
                                             Ratio
                                            </th>
                                                
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                 <%
                                                    
                                                    let totaldiversification = parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"])+parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"])+ parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"]);
                                                %>
                                                <td style="background-color: #fb9678;color: #fff;">Medical</td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round(parseFloat(currentmonth["monthlyDetails"][2]["commissionAmount"])/totaldiversification*100)  %>%</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Motor</td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round(parseFloat(currentmonth["monthlyDetails"][3]["commissionAmount"])/totaldiversification*100)  %>%</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #fb9678;color: #fff;">General</td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round(parseFloat(currentmonth["monthlyDetails"][1]["commissionAmount"])/totaldiversification*100)  %>%</td>
                                            </tr>
                                             <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Life</td>
                                                <td><%- parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"]).toFixed(2)  %></td>
                                                <td><%- Math.round(parseFloat(currentmonth["monthlyDetails"][4]["commissionAmount"])/totaldiversification*100)  %>%</td>
                                            </tr>
                                             <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Total</td>
                                               
                                                <td><%- totaldiversification.toFixed(2)  %></td>
                                               
                                                <td>
                                             
                                               
                                                
                                                <%- Math.round(totaldiversification/totaldiversification*100)  %>%</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                          
                   <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title"></h4>
<!--                                <div class="ct-donute-chart" style="height: 400px;" id="diversification_pie_chart"></div>-->
                                

                      <canvas class="ct-donute-chart" id="diversification_pie_chart" width="200" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    
           

</script>






<link type="text/css" href="{{ asset('css/font-awesome.min.css') }}" type="text/css" rel="stylesheet" />
<link type="text/css" href="{{ asset('css/jquery.dataTables.min.css') }}" type="text/css" rel="stylesheet" />
<link type="text/css" href="{{ asset('css/dataTables.fixedColumns.min.css') }}" type="text/css" rel="stylesheet" />
<link type="text/css" href="{{ asset('css/dataTables.bootstrap.css') }}" type="text/css" rel="stylesheet" />
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.css' >

@endsection

    @section('pagescript')
<script>
   var currentyeardata   = @json($currentmonth);
   var previousyeardata =  @json($lastyearsametime);
   var currentyearchart,previousyearchart,currentyearrevenuechart,previousyearrevenuechart,diversificationpiechart;
   
  var options = {
          seriesBarDistance: 5,

        };

        var responsiveOptions = [
                                ['screen and (max-width: 640px)', {
                                    seriesBarDistance: 5,

                                  axisX: {
                                        labelInterpolationFnc: function (value) {

                                          return value[0];
                                    }
                                  }
                                }]
                          ];


    $(function () {
    
    $("#portfolio_tabs > li").on('click',function() {

       switch($(this).data('tabname')) {
           case "premium":
                currentyearchart.update();
                previousyearchart.update();
               break;
           case "revenue":
               currentyearrevenuechart.update();
               previousyearrevenuechart.update();
               break;
           case "diversification":
               diversificationpiechart.update();
               break;
       }
        
    });
    
/****************************************** FIRST TAB AREA  *************************************************************/
       generatetab1(currentyeardata,previousyeardata,options,responsiveOptions);
       generatetab2(currentyeardata,previousyeardata,options,responsiveOptions);
       generatetab3(currentyeardata,previousyeardata,options,responsiveOptions);
        
        
        
        $(document).off('click', '#filter_premium_monthly_sla');
        $(document).on('click', '#filter_finance_monthly_sla', function () {
           var month_1 = $("#dpib_month").val();
           var month_2 = $("#dpib_month_1").val();
           var year = $("#dpib_year").val();
            $(".preloader").show();

        $.ajax({
                                 url: "{!! route('premiumportfolio') !!}",
                                  headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                 type: "post",
                                 data:{'month_1':month_1,'month_2':month_2,'year':year}

                               })  .done(function (data) {
                                                            $(".preloader").hide();
                                                            if (data.status) {

                                                                    generatetab1(data.currentmonth,data.lastyearsametime);
   
                                                                }

            });

        });
          $(document).off('click', '#filter_target_premium_export');
        $(document).on('click', '#filter_target_premium_export', function () {
           
        $("form#portfolioForm").submit();
        
        });
        


/****************************************** FIRST TAB END AREA  *************************************************************/



/****************************************** SECOND TAB AREA  *************************************************************/

       
        
        
         $(document).off('click', '#filter_revenue_monthly_sla');
         $(document).on('click', '#filter_revenue_monthly_sla', function () {
           var month_1 = $("#dpib_month_revenue").val();
           var month_2 = $("#dpib_month_revenue_1").val();
           var year = $("#dpib_year_revenue").val();
        $(".preloader").show();

        $.ajax({
                                 url: "{!! route('premiumportfolio') !!}",
                                  headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                 type: "post",
                                 data:{'month_1':month_1,'month_2':month_2,'year':year}

                               })  .done(function (data) {
                                                            $(".preloader").hide();
                                                            if (data.status) {
                                                                        generatetab2(data.currentmonth,data.lastyearsametime);
                                                            }
            });

        });

         $(document).off('click', '#export_revenue_monthly_sla');
         $(document).on('click', '#export_revenue_monthly_sla', function () {
            $("form#revenueportfolioForm").submit();

        });


/****************************************** SECOND TAB ENDAREA  *************************************************************/
/****************************************** THIRD TAB AREA  *************************************************************/

       
        
        
         $(document).off('click', '#filter_diversification_monthly_sla');
         $(document).on('click', '#filter_diversification_monthly_sla', function () {
           var month_1 = $("#dpib_month_diversification").val();
           var month_2 = $("#dpib_month_diversification_1").val();
           var year = $("#dpib_year_diversification").val();
           $(".preloader").show();

        $.ajax({
                                 url: "{!! route('premiumportfolio') !!}",
                                  headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                 type: "post",
                                 data:{'month_1':month_1,'month_2':month_2,'year':year}

                               })  .done(function (data) {
                                                    $(".preloader").hide();
                                                    if (data.status) {
                                                            generatetab3(data.currentmonth,data.lastyearsametime);
                                                    }
            });
        });
        
        $(document).off('click', '#export_diversification_monthly_sla');
         $(document).on('click', '#export_diversification_monthly_sla', function () {
            $("form#diversificationportfolioForm").submit();

        });
        
        




/****************************************** THIRD TAB ENDAREA  *************************************************************/




    });
    
    function generatetab1(currentyeardata,previousyeardata){
        
      var premiumtemplate = _.template($("#premium_template").html());

        var templatedata = {'currentmonth':currentyeardata,'previousyeardata':previousyeardata};                

        var result = premiumtemplate(templatedata);
        let totalTarget = (parseFloat(currentyeardata["monthlyDetails"][4]["target"])+ parseFloat(currentyeardata["monthlyDetails"][1]["target"])+parseFloat(currentyeardata["monthlyDetails"][3]["target"])+parseFloat(currentyeardata["monthlyDetails"][2]["target"])).toFixed(2);
        let totalPremium =  (parseFloat(currentyeardata["amountDetails"][4])+parseFloat(currentyeardata["amountDetails"][3])+parseFloat(currentyeardata["amountDetails"][2])+ parseFloat(currentyeardata["amountDetails"][1])).toFixed(2);       
        
        var data1 = {
                        labels: ['Medical', 'Motor', 'General', 'Life','Total'],
                        series: [
                          [parseFloat(currentyeardata["monthlyDetails"][2]["target"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][3]["target"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][1]["target"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][4]["target"]).toFixed(2),totalTarget],
                          [parseFloat(currentyeardata["amountDetails"][2]).toFixed(2), parseFloat(currentyeardata["amountDetails"][3]).toFixed(2), parseFloat(currentyeardata["amountDetails"][1]).toFixed(2), parseFloat(currentyeardata["amountDetails"][4]).toFixed(2),totalPremium]
                        ]
                    };

       
    
        $("#dpib_portfolio_premium").html(result);
        

               
        currentyearchart = new Chartist.Bar('#first_bar_chart', data1, options, responsiveOptions);
        let lastyeartotal = (parseFloat(previousyeardata["amountDetails"][4])+parseFloat(previousyeardata["amountDetails"][3])+parseFloat(previousyeardata["amountDetails"][2])+ parseFloat(previousyeardata["amountDetails"][1])).toFixed(2);
        
        var data2 = {
                        labels: ['Medical', 'Motor', 'General', 'Life','Total'],
                        series: [
                          [parseFloat(previousyeardata["amountDetails"][2]).toFixed(2), parseFloat(previousyeardata["amountDetails"][3]).toFixed(2),parseFloat(previousyeardata["amountDetails"][1]).toFixed(2),parseFloat(previousyeardata["amountDetails"][4]).toFixed(2),lastyeartotal],
                          [parseFloat(currentyeardata["amountDetails"][2]).toFixed(2), parseFloat(currentyeardata["amountDetails"][3]).toFixed(2), parseFloat(currentyeardata["amountDetails"][1]).toFixed(2), parseFloat(currentyeardata["amountDetails"][4]).toFixed(2),totalPremium]
                        ]
                    };

        previousyearchart = new Chartist.Bar('#second_bar_chart', data2, options, responsiveOptions);
        
    }
    
    function generatetab2(currentyeardata,previousyeardata){
        
     var revenuetemplate = _.template($("#revenue_template").html());
      
        var revenuedata = {'currentmonth':currentyeardata,'previousyeardata':previousyeardata};                

        var result = revenuetemplate(revenuedata);
        
          $("#dpib_portfolio_revenue").html(result);
          
          let totalRevenueTarget = 0;
          let totalRevenuePremium = 0;
          let lastrevenueyeartotal =0;
        
          $.each(currentyeardata,function(key,iteration){
            if( key=='monthlyDetails') {
               $.each(iteration,function(secondIndex,value){
                  
                  totalRevenueTarget = totalRevenueTarget+parseFloat(value['commission_target']);
                  totalRevenuePremium =totalRevenuePremium+parseFloat(value['commissionAmount']);
                  
              });   
            }  
                       
          });
          totalRevenueTarget = parseFloat(totalRevenueTarget).toFixed(2);
          totalRevenuePremium = parseFloat(totalRevenuePremium).toFixed(2);
          
          let revenuedata1 = {
                        labels: ['Medical', 'Motor', 'General', 'Life','Total'],
                        series: [
                          [parseFloat(currentyeardata["monthlyDetails"][2]["commission_target"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][3]["commission_target"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][1]["commission_target"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][4]["commission_target"]).toFixed(2),totalRevenueTarget],
                          [parseFloat(currentyeardata["monthlyDetails"][2]["commissionAmount"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][3]["commissionAmount"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][1]["commissionAmount"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][4]["commissionAmount"]).toFixed(2),totalRevenuePremium]
                        ]
                    };

         currentyearrevenuechart = new Chartist.Bar('#revenue_bar_chart', revenuedata1, options, responsiveOptions);
         
         
         
        $.each(previousyeardata,function(key,iteration){
            if( key=='monthlyDetails') {
               $.each(iteration,function(secondIndex,value){
                 lastrevenueyeartotal = lastrevenueyeartotal+value['commissionAmount'];
                  
              });   
            }  
                       
          });
        lastrevenueyeartotal = parseFloat(lastrevenueyeartotal).toFixed(2);
        var revenuedata2 = {
                        labels: ['Medical', 'Motor', 'General', 'Life','Total'],
                        series: [
                          [parseFloat(previousyeardata["monthlyDetails"][2]["commissionAmount"]).toFixed(2), parseFloat(previousyeardata["monthlyDetails"][3]["commissionAmount"]).toFixed(2),parseFloat(previousyeardata["monthlyDetails"][1]["commissionAmount"]).toFixed(2),parseFloat(previousyeardata["monthlyDetails"][4]["commissionAmount"]).toFixed(2),lastrevenueyeartotal],
                          [parseFloat(currentyeardata["monthlyDetails"][2]["commissionAmount"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][3]["commissionAmount"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][1]["commissionAmount"]).toFixed(2), parseFloat(currentyeardata["monthlyDetails"][4]["commissionAmount"]).toFixed(2),totalRevenuePremium]
                        ]
                    };

        previousyearrevenuechart = new Chartist.Bar('#revenue_second_bar_chart', revenuedata2, options, responsiveOptions);
        
    }
    
     function generatetab3(currentyeardata,previousyeardata){
        
      var premiumtemplate = _.template($("#diversification_template").html());
      
        var templatedata = {'currentmonth':currentyeardata,'previousyeardata':previousyeardata};                

        var result = premiumtemplate(templatedata);
      
        let totaldiversification = parseFloat(currentyeardata["monthlyDetails"][4]["commissionAmount"])+parseFloat(currentyeardata["monthlyDetails"][3]["commissionAmount"])+parseFloat(currentyeardata["monthlyDetails"][2]["commissionAmount"])+ parseFloat(currentyeardata["monthlyDetails"][1]["commissionAmount"]);
      
    
        $("#dpib_portfolio_diversification").html(result);
        
         diversificationpiechart = new Chart(document.getElementById("diversification_pie_chart"),
        {
            "type":"doughnut",
             "data":{"labels":["Medical","Motor","General",'Life'],
           "datasets":[{                
                "label":"Diversification",
                "data":[Math.round(parseFloat(currentyeardata["monthlyDetails"][2]["commissionAmount"])/totaldiversification*100),Math.round(parseFloat(currentyeardata["monthlyDetails"][3]["commissionAmount"])/totaldiversification*100),Math.round(parseFloat(currentyeardata["monthlyDetails"][1]["commissionAmount"])/totaldiversification*100),Math.round(parseFloat(currentyeardata["monthlyDetails"][4]["commissionAmount"])/totaldiversification*100)],
                "backgroundColor":["rgb(54, 162, 235)","rgb(255,0,0)","rgb(245, 225, 86)","rgb(0,255,0)"]}
            ]},
        "plugins":[ChartDataLabels],
        "responsive":true
        
        });       

               
       
        
    }
    
     function generatetab4(currentyeardata,previousyeardata){
        
      var premiumtemplate = _.template($("#renewal_template").html());
      
        var templatedata = {'currentmonth':currentyeardata,'previousyeardata':previousyeardata};                

        var result = premiumtemplate(templatedata);
      
        let totaldiversification = parseFloat(currentyeardata["amountDetails"][4])+parseFloat(currentyeardata["amountDetails"][3])+parseFloat(currentyeardata["amountDetails"][2])+ parseFloat(currentyeardata["amountDetails"][1]);
      
    
        $("#dpib_portfolio_diversification").html(result);
        
      

               
       
        
    }
    
    
    </script>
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


<script src="{{ asset('elitedesign/assets/node_modules/skycons/skycons.js') }}"></script>

<script src="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.js') }}"></script>
<script src="{{ asset('elitedesign/assets/node_modules/Chart.js/Chart.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0"></script>
<script src=" {{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.min.js') }}"></script>

@endsection
  
  @section('customcss')

<!--<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist-init.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css') }}" rel="stylesheet">-->


<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist.min.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-js/dist/chartist-init.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/dist/css/pages/easy-pie-chart.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/dist/css/pages/easy-pie-chart.css') }}" rel="stylesheet">
<link href="{{ asset('elitedesign/assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css') }}" rel="stylesheet">


@endsection
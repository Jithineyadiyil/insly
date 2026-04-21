@extends('layouts.elite',[ ] )
@section('createnewbutton')
@if (in_array('ROLE_SALES_MANAGER', Auth::user()->roles) || in_array('ROLE_SALES', Auth::user()->roles))
<!--<button type="button" class="btn btn-info d-none d-lg-block m-l-15 dpib_client_request_add" ><i
                                    class="fa fa-plus-circle"></i> Add request</button>-->
@endif                                    
@endsection

@section('headtitle')
Dashboard
@endsection




@section('content')




<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Saleperson taget analysis</h4>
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

                </select> 







                <button class='btn btn-primary' id='filter_finance_monthly_sla'>Filter</button> <button class='btn btn-secondary' id='export_sales_reportly_sla'>Export</button>



                <div id="content_saleperson_targets">

                    <div class="row">

                       

                        <div class="col-md-12 card" id="crm_request_tab">


                            <ul class="nav nav-tabs" role="tablist" id="salestargetTab">
                                <li id="tab_total" class="nav-item" onclick="TAB.select('total', null, 1, 'requestoverviewtabselected')"> <a class="nav-link active" data-toggle="tab" href="#content_total" role="tab" aria-selected="false"> <span class="hidden-xs-down">Total</span></a> </li>
                                <li id="tab_general" class="nav-item" onclick="TAB.select('general', null, 1, 'requestoverviewtabselected')"> <a class="nav-link" data-toggle="tab" href="#content_general" role="tab" aria-selected="true"> <span class="hidden-xs-down">General</span></a> </li>
                                <li id="tab_medical" class="nav-item" onclick="TAB.select('medical', null, 0, 'requestoverviewtabselected')"> <a class="nav-link" data-toggle="tab" href="#content_medical" role="tab" aria-selected="false"> <span class="hidden-xs-down">Medical</span></a> </li>
                                <li id="tab_motor" class="nav-item" onclick="TAB.select('motor', null, 1, 'requestoverviewtabselected')"> <a class="nav-link" data-toggle="tab" href="#content_motor" role="tab" aria-selected="false"><span class="hidden-xs-down">Motor</span></a> </li>

<!--                                <li id="tab_life" class="nav-item" onclick="TAB.select('life', null, 1, 'requestoverviewtabselected')"> <a class="nav-link" data-toggle="tab" href="#content_life" role="tab" aria-selected="false"> <span class="hidden-xs-down">Life</span></a> </li>-->
                                

                            </ul>


                        </div>



                    </div>
                </div>



            </div>
            
           
            
       
<div class="col-md-12" id="sales-target-analysis">
        <div id="content_general" class="tabcontent col-12"  style="display:none">

           <div class="table-responsive">
                                    
               <h3 style="text-align: center;font-weight: 500;">Premium Targets</h3>                          
               <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
                                        <thead>
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Sales person</th>
                                                <th colspan="2" style="text-align:center">Gross amount</th>
                                                <th colspan="2" style="text-align:center">Commission</th>
                                                <th colspan="2" style="text-align:center">Total</th>
                                                
                                                <th style="text-align:center">Target</th>
                                                <th style="text-align:center">Achievement</th>                                               
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                          <tr>
                                                <td style="border:1px solid #000"></td>
                                                <td><b>New</b></td>
                                                <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                <td ><b>New</b></td>
                                                <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                <td><b>Sum of Gross amount</b></td>
                                                <td style="border-right:1px solid #000"><b>Sum of Commission amount</b></td>
                                                                                     
                                                 <td style="border:1px solid #000"></td>
                                               <td style="border:1px solid #000"></td> 
                                            </tr>
                                            
                                            @if(count($monthlypremiumDetails) > 0)
                                         
                                            @php
                                            
                                                $grandTotalProduction_new =0;
                                                $grandTotalProduction_renewal =0;
                                                $grandTotalCommission_new =0;
                                                $grandTotalCommission_renewal =0;
                                            @endphp
                                            @foreach($monthlypremiumDetails as $key =>$premiumDetails)
                                             
                                            @php
                                                    $newproduction = 0;
                                                    $newcommission =0;
                                                    $renewalProduction = 0;
                                                    $renewalCommission = 0;
                                                    $totalProduction = 0;
                                                    $totalCommission =0;
                                            
                                                if(isset($premiumDetails[1]) && isset($premiumDetails[1][1])) {
                                                   $newproduction =  $premiumDetails[1][1]['productionAmount'];
                                                   $newcommission = $premiumDetails[1][1]['commissionAmount'];
                                                    $grandTotalProduction_new =$grandTotalProduction_new+$newproduction;
                                                    $grandTotalCommission_new =$grandTotalCommission_new+$newcommission;
                                                }
                                                if(isset($premiumDetails[1]) && isset($premiumDetails[1][2])) {
                                                   $renewalProduction =  $premiumDetails[1][2]['productionAmount'];
                                                   $renewalCommission = $premiumDetails[1][2]['commissionAmount'];
                                                   $grandTotalProduction_renewal =$grandTotalProduction_renewal+$renewalProduction;
                                                   $grandTotalCommission_renewal =$grandTotalCommission_renewal + $renewalCommission;
                                                }     
                                                $totalProduction =  $newproduction +  $renewalProduction; 
                                                $totalCommission = $newcommission +$renewalCommission;
                                            
                                            @endphp
                                             
                                            <tr>
                                                <td style="border:1px solid #000">{{$premiumDetails['name']}}</td>
                                                <td>{{ number_format($newproduction, 2, '.', ',') }}  </td>
                                                <td style="border-right:1px solid #000">
                                                    {{ number_format($renewalProduction, 2, '.', ',') }}
                                                
                                                </td>
                                                 <td>{{number_format($newcommission, 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000">{{number_format($renewalCommission, 2, '.', ',') }}</td>
                                                
                                               <td >{{number_format($totalProduction, 2, '.', ',') }}</td> 
                                                <td style="border-right:1px solid #000">{{ number_format($totalCommission, 2, '.', ',') }}</td> 
                                               
                                               
                                                 <td style="border:1px solid #000">{{ number_format($premiumDetails[1]['targets']['premiumtarget'], 2, '.', ',') }}</td>
                                                 <td style="border:1px solid #000"><span class='label label-success text-center'> {{ $premiumDetails[1]['targets']['premiumtarget'] > 0 
            ? number_format(round(($totalProduction / $premiumDetails[1]['targets']['premiumtarget']) * 100), 0, '.', ',') 
            : 0 }} &percnt;</span></td> 
                                            </tr>
                                            
                                            @endforeach
                                            
                                             <tr>
                                                 <td style="border-top:1px solid #000"><b>Grand Total</b></td>
                                                <td style="border-top:1px solid #000">{{number_format($grandTotalProduction_new, 2, '.', ',') }}  </td>
                                                <td style="border-top:1px solid #000;">
                                                    {{number_format($grandTotalProduction_renewal, 2, '.', ',') }}
                                                
                                                </td>
                                                 <td style="border-top:1px solid #000;">{{number_format($grandTotalCommission_new, 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000;border-top:1px solid #000;">{{number_format($grandTotalCommission_renewal, 2, '.', ',') }}</td>
                                                
                                               <td ></td> 
                                                <td style="border-right:1px solid #000"></td> 
                                               
                                               
                                                 <td style="border-top:1px solid #000"></td>
                                               <td style="border-top:1px solid #000"></td> 
                                            </tr>
                                            
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>

            
            <div class="table-responsive">
                                    
                <h3 style="text-align: center;font-weight: 500;">BOR Targets</h3>                     
               <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
                               
                   <thead>
                                            
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Sales person</th>
                                                <th colspan="2" style="text-align:center">No. of BOR</th>
                                                <th colspan="2" style="text-align:center">Estimated Premium</th>
                                                <th colspan="3" style="text-align:center">Total</th>
                                                
                                                <th style="text-align:center">Target</th>
                                                
                                                <th style="text-align:center">Achievement</th>                                               
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                          <tr>
                                              <td style="border:1px solid #000"></td>
                                              <td><b>New</b></td>
                                              <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                              <td><b>New</b></td>
                                              <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                              <td ><b>No. of BOR</b></td>
                                              <td ><b>Won</b></td>
                                              <td style="border-right:1px solid #000"><b>Estimated premium</b></td>
                                              <td style="border:1px solid #000"></td>                                   
                                              <td style="border:1px solid #000"></td>
                                              <td style="border:1px solid #000"></td> 
                                            </tr>
                                            
                                            @if(count($monthlyBorDetails) > 0)
                                         
                                            @php
                                            
                                                $grandTotalBOR_new =0;
                                                $grandTotalBOR_renewal =0;
                                                $grandTotalPremium_new =0;
                                                $grandTotalPremium_renewal =0;
                                            @endphp
                                            @foreach($monthlyBorDetails as $key =>$borDetails)
                                             
                                            @php
                                                    $newBOR = 0;
                                                    $newPremium =0;
                                                    $renewalBOR = 0;
                                                    $renewalPremium = 0;
                                                    $totalBOR = 0;
                                                    $totalPremium =0;
                                            
                                                if(isset($borDetails[1]) && isset($borDetails[1][1])) {
                                                   $newBOR =  $borDetails[1][1]['borcount'];
                                                   $newPremium = $borDetails[1][1]['expectedpremium'];
                                                    $grandTotalBOR_new =$grandTotalBOR_new+$newBOR;
                                                    $grandTotalPremium_new =$grandTotalPremium_new+$newPremium;
                                                }
                                                if(isset($borDetails[1]) && isset($borDetails[1][3])) {
                                                   $renewalBOR =  $borDetails[1][3]['borcount'];
                                                   $renewalPremium = $borDetails[1][3]['expectedpremium'];
                                                   $grandTotalBOR_renewal =$grandTotalBOR_renewal+$renewalBOR;
                                                   $grandTotalPremium_renewal =$grandTotalPremium_renewal + $renewalPremium;
                                                }     
                                                $totalBOR =  $newBOR +  $renewalBOR; 
                                                $totalPremium = $newPremium +$renewalPremium;
                                            
                                            @endphp
                                             
                                            <tr>
                                                <td style="border:1px solid #000">{{$borDetails['name']}}</td>
                                                <td>{{ $newBOR }}  </td>
                                                <td style="border-right:1px solid #000">
                                                    {{ $renewalBOR }}

                                                </td>
                                                <td>{{number_format($newPremium, 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000">{{number_format($renewalPremium, 2, '.', ',') }}</td>

                                                <td >{{$totalBOR }}</td> 
                                                <td >{{$borDetails[1]['successcount'] }}</td>
                                                <td style="border-right:1px solid #000">{{ number_format($totalPremium, 2, '.', ',') }}</td> 


                                                <td style="border:1px solid #000">{{$borDetails[1]['bortarget'] }}</td>

                                                <td style="border:1px solid #000"><span class='label label-success text-center'>
                                                        
                                                        {{ $borDetails[1]['bortarget'] > 0 
            ? number_format(round(($totalBOR / $borDetails[1]['bortarget']) * 100), 0, '.', ',') 
            : 0 }} &percnt;
                                                        
                                                        
                                                       
                                                    
                                                    
                                                    </span></td> 
                                            </tr>
                                            
                                            @endforeach
                                            
                                             <tr>
                                                 <td style="border-top:1px solid #000">Grand Total</td>
                                                 <td style="border-top:1px solid #000">{{$grandTotalBOR_new }}  </td>
                                                 <td style="border-top:1px solid #000;">
                                                     {{$grandTotalBOR_renewal }}

                                                 </td>
                                                 <td style="border-top:1px solid #000;">{{number_format($grandTotalPremium_new, 2, '.', ',') }}</td>
                                                 <td style="border-right:1px solid #000;border-top:1px solid #000;">{{number_format($grandTotalPremium_renewal, 2, '.', ',') }}</td>

                                                 <td ></td> 
                                                 <td ></td>
                                                 <td style="border-right:1px solid #000"></td> 
                                                 <td style="border-top:1px solid #000"></td>
                                                 <td style="border-top:1px solid #000"></td> 
                                            </tr>
                                            
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>
            
                 <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Premium graph</h4>
                                <div id="ct-bar-chart-general" class="ct-bar-chart" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>
            
            <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">BOR graph</h4>
                                <div id="ct-bar-graph-general" class="ct-bar-chart bor-graph" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>
        </div>

        <div id="content_medical" class="tabcontent col-12"  style="display:none"  >

             <div class="table-responsive">
                                    
               <h3 style="text-align: center;font-weight: 500;">Premium Targets</h3>                          
               <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
                                        <thead>
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Sales person</th>
                                                <th colspan="2" style="text-align:center">Gross amount</th>
                                                <th colspan="2" style="text-align:center">Commission</th>
                                                <th colspan="2" style="text-align:center">Total</th>
                                                
                                                <th style="text-align:center">Target</th>
                                                <th style="text-align:center">Achievement</th>                                               
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                           <tr>
                                                <td style="border:1px solid #000"></td>
                                                <td><b>New</b></td>
                                                <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                <td ><b>New</b></td>
                                                <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                <td><b>Sum of Gross amount</b></td>
                                                <td style="border-right:1px solid #000"><b>Sum of Commission amount</b></td>
                                                                                     
                                                 <td style="border:1px solid #000"></td>
                                               <td style="border:1px solid #000"></td> 
                                            </tr>
                                            
                                            @if(count($monthlypremiumDetails) > 0)
                                         
                                            @php
                                            
                                                $grandTotalProduction_new =0;
                                                $grandTotalProduction_renewal =0;
                                                $grandTotalCommission_new =0;
                                                $grandTotalCommission_renewal =0;
                                            @endphp
                                            @foreach($monthlypremiumDetails as $key =>$premiumDetails)
                                             
                                            @php
                                                    $newproduction = 0;
                                                    $newcommission =0;
                                                    $renewalProduction = 0;
                                                    $renewalCommission = 0;
                                                    $totalProduction = 0;
                                                    $totalCommission =0;
                                            
                                                if(isset($premiumDetails[2]) && isset($premiumDetails[2][1])) {
                                                   $newproduction =  $premiumDetails[2][1]['productionAmount'];
                                                   $newcommission = $premiumDetails[2][1]['commissionAmount'];
                                                    $grandTotalProduction_new =$grandTotalProduction_new+$newproduction;
                                                    $grandTotalCommission_new =$grandTotalCommission_new+$newcommission;
                                                }
                                                if(isset($premiumDetails[2]) && isset($premiumDetails[2][2])) {
                                                   $renewalProduction =  $premiumDetails[2][2]['productionAmount'];
                                                   $renewalCommission = $premiumDetails[2][2]['commissionAmount'];
                                                   $grandTotalProduction_renewal =$grandTotalProduction_renewal+$renewalProduction;
                                                   $grandTotalCommission_renewal =$grandTotalCommission_renewal + $renewalCommission;
                                                }     
                                                $totalProduction =  $newproduction +  $renewalProduction; 
                                                $totalCommission = $newcommission +$renewalCommission;
                                            
                                            @endphp
                                             
                                            <tr>
                                                <td style="border:1px solid #000">{{$premiumDetails['name']}}</td>
                                                <td>{{ number_format($newproduction, 2, '.', ',') }}  </td>
                                                <td style="border-right:1px solid #000">
                                                    {{ number_format($renewalProduction, 2, '.', ',') }}
                                                
                                                </td>
                                                 <td>{{number_format($newcommission, 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000">{{number_format($renewalCommission, 2, '.', ',') }}</td>
                                                
                                               <td >{{number_format($totalProduction, 2, '.', ',') }}</td> 
                                                <td style="border-right:1px solid #000">{{ number_format($totalCommission, 2, '.', ',') }}</td> 
                                               
                                               
                                                 <td style="border:1px solid #000">{{ number_format($premiumDetails[2]['targets']['premiumtarget'], 2, '.', ',') }}</td>
                                                 <td style="border:1px solid #000"><span class='label label-success text-center'>
                                                         
                                                          {{ $premiumDetails[2]['targets']['premiumtarget'] > 0 
            ? number_format(round(($totalProduction / $premiumDetails[2]['targets']['premiumtarget']) * 100), 0, '.', ',') 
            : 0 }} &percnt;
                                                        
                                                         
                                                        
                                                     
                                                     </span></td> 
                                            </tr>
                                            
                                            @endforeach
                                            
                                             <tr>
                                                <td style="border-top:1px solid #000">Grand Total</td>
                                                <td style="border-top:1px solid #000">{{number_format($grandTotalProduction_new, 2, '.', ',') }}  </td>
                                                <td style="border-top:1px solid #000;">
                                                    {{number_format($grandTotalProduction_renewal, 2, '.', ',') }}
                                                
                                                </td>
                                                 <td style="border-top:1px solid #000;">{{number_format($grandTotalCommission_new, 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000;border-top:1px solid #000;">{{number_format($grandTotalCommission_renewal, 2, '.', ',') }}</td>
                                                
                                               <td ></td> 
                                                <td style="border-right:1px solid #000"></td> 
                                               
                                               
                                                 <td style="border-top:1px solid #000"></td>
                                               <td style="border-top:1px solid #000"></td> 
                                            </tr>
                                            
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>

            
            <div class="table-responsive">
                                    
                <h3 style="text-align: center;font-weight: 500;">BOR Targets</h3>                     
               <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
                               
                   <thead>
                                            
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Sales person</th>
                                                <th colspan="2" style="text-align:center">No. of BOR</th>
                                                <th colspan="2" style="text-align:center">Estimated Premium</th>
                                                <th colspan="3" style="text-align:center">Total</th>
                                                
                                                <th style="text-align:center">Target</th>
                                               
                                                <th style="text-align:center">Achievement</th>                                               
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                             <tr>
                                                 <td style="border:1px solid #000"></td>
                                                 <td><b>New</b></td>
                                                 <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                 <td><b>New</b></td>
                                                 <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                 <td ><b>No. of BOR</b></td>
                                                 <td ><b>Won</b></td>
                                                 <td style="border-right:1px solid #000"><b>Estimated premium</b></td>
                                                 <td style="border:1px solid #000"></td>
                                                 <td style="border:1px solid #000"></td>
                                                 <td style="border:1px solid #000"></td> 
                                            </tr>
                                            
                                            @if(count($monthlypremiumDetails) > 0)
                                         
                                            @php
                                            
                                                $grandTotalBOR_new =0;
                                                $grandTotalBOR_renewal =0;
                                                $grandTotalPremium_new =0;
                                                $grandTotalPremium_renewal =0;
                                            @endphp
                                            @foreach($monthlyBorDetails as $key =>$borDetails)
                                             
                                            @php
                                                    $newBOR = 0;
                                                    $newPremium =0;
                                                    $renewalBOR = 0;
                                                    $renewalPremium = 0;
                                                    $totalBOR = 0;
                                                    $totalPremium =0;
                                            
                                                if(isset($borDetails[2]) && isset($borDetails[2][1])) {
                                                   $newBOR =  $borDetails[2][1]['borcount'];
                                                   $newPremium = $borDetails[2][1]['expectedpremium'];
                                                    $grandTotalBOR_new =$grandTotalBOR_new+$newBOR;
                                                    $grandTotalPremium_new =$grandTotalPremium_new+$newPremium;
                                                }
                                                if(isset($borDetails[2]) && isset($borDetails[2][3])) {
                                                   $renewalBOR =  $borDetails[2][3]['borcount'];
                                                   $renewalPremium = $borDetails[2][3]['expectedpremium'];
                                                   $grandTotalBOR_renewal =$grandTotalBOR_renewal+$renewalBOR;
                                                   $grandTotalPremium_renewal =$grandTotalPremium_renewal + $renewalPremium;
                                                }     
                                                $totalBOR =  $newBOR +  $renewalBOR; 
                                                $totalPremium = $newPremium +$renewalPremium;
                                            
                                            @endphp
                                             
                                            <tr>
                                                <td style="border:1px solid #000">{{$borDetails['name']}}</td>
                                                <td>{{ $newBOR }}  </td>
                                                <td style="border-right:1px solid #000">
                                                    {{ $renewalBOR }}

                                                </td>
                                                <td>{{number_format($newPremium, 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000">{{number_format($renewalPremium, 2, '.', ',') }}</td>

                                                <td >{{$totalBOR }}</td> 
                                                <td>{{$borDetails[2]['successcount'] }}</td>
                                                <td style="border-right:1px solid #000">{{ number_format($totalPremium, 2, '.', ',') }}</td> 


                                                <td style="border:1px solid #000">{{$borDetails[2]['bortarget'] }}</td>

                                                <td style="border:1px solid #000"><span class='label label-success text-center'>
                                                        
                                                        {{ $borDetails[2]['bortarget'] > 0 
            ? number_format(round(($totalBOR / $borDetails[2]['bortarget']) * 100), 0, '.', ',') 
            : 0 }} &percnt;
                                                        
                                                        </span>
                                                
                                                </td> 
                                            </tr>
                                            
                                            @endforeach
                                            
                                             <tr>
                                                 <td style="border-top:1px solid #000">Grand Total</td>
                                                 <td style="border-top:1px solid #000">{{$grandTotalBOR_new }}  </td>
                                                 <td style="border-top:1px solid #000;">
                                                     {{$grandTotalBOR_renewal }}

                                                 </td>
                                                 <td style="border-top:1px solid #000;">{{number_format($grandTotalPremium_new, 2, '.', ',') }}</td>
                                                 <td style="border-right:1px solid #000;border-top:1px solid #000;">{{number_format($grandTotalPremium_renewal, 2, '.', ',') }}</td>

                                                 <td ></td> 
                                                 <td ></td> 
                                                 <td style="border-right:1px solid #000"></td> 
                                                 <td style="border-top:1px solid #000"></td>
                                                 <td style="border-top:1px solid #000"></td> 
                                            </tr>
                                            
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>
            
              <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Premium graph</h4>
                                <div id="ct-bar-chart-medical" class="ct-bar-chart" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>
            
            <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">BOR graph</h4>
                                <div id="ct-bar-graph-medical" class="ct-bar-chart bor-graph" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>

        </div>
        <div id="content_motor" class="tabcontent col-12"  style="display:none"  >

           <div class="table-responsive">
                                    
               <h3 style="text-align: center;font-weight: 500;">Premium Targets</h3>                          
               <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
                                        <thead>
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Sales person</th>
                                                <th colspan="2" style="text-align:center">Gross amount</th>
                                                <th colspan="2" style="text-align:center">Commission</th>
                                                <th colspan="2" style="text-align:center">Total</th>
                                                
                                                <th style="text-align:center">Target</th>
                                                <th style="text-align:center">Achievement</th>                                               
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="border:1px solid #000"></td>
                                                <td><b>New</b></td>
                                                <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                <td ><b>New</b></td>
                                                <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                <td><b>Sum of Gross amount</b></td>
                                                <td style="border-right:1px solid #000"><b>Sum of Commission amount</b></td>
                                                                                     
                                                 <td style="border:1px solid #000"></td>
                                               <td style="border:1px solid #000"></td> 
                                            </tr>
                                            
                                            @if(count($monthlypremiumDetails) > 0)
                                         
                                            @php
                                            
                                                $grandTotalProduction_new =0;
                                                $grandTotalProduction_renewal =0;
                                                $grandTotalCommission_new =0;
                                                $grandTotalCommission_renewal =0;
                                            @endphp
                                            @foreach($monthlypremiumDetails as $key =>$premiumDetails)
                                             
                                            @php
                                                    $newproduction = 0;
                                                    $newcommission =0;
                                                    $renewalProduction = 0;
                                                    $renewalCommission = 0;
                                                    $totalProduction = 0;
                                                    $totalCommission =0;
                                            
                                                if(isset($premiumDetails[3]) && isset($premiumDetails[3][1])) {
                                                   $newproduction =  $premiumDetails[3][1]['productionAmount'];
                                                   $newcommission = $premiumDetails[3][1]['commissionAmount'];
                                                    $grandTotalProduction_new =$grandTotalProduction_new+$newproduction;
                                                    $grandTotalCommission_new =$grandTotalCommission_new+$newcommission;
                                                }
                                                if(isset($premiumDetails[3]) && isset($premiumDetails[3][2])) {
                                                   $renewalProduction =  $premiumDetails[3][2]['productionAmount'];
                                                   $renewalCommission = $premiumDetails[3][2]['commissionAmount'];
                                                   $grandTotalProduction_renewal =$grandTotalProduction_renewal+$renewalProduction;
                                                   $grandTotalCommission_renewal =$grandTotalCommission_renewal + $renewalCommission;
                                                }     
                                                $totalProduction =  $newproduction +  $renewalProduction; 
                                                $totalCommission = $newcommission +$renewalCommission;
                                            
                                            @endphp
                                             
                                            <tr>
                                                <td style="border:1px solid #000">{{$premiumDetails['name']}}</td>
                                                <td>{{ number_format($newproduction, 2, '.', ',') }}  </td>
                                                <td style="border-right:1px solid #000">
                                                    {{ number_format($renewalProduction, 2, '.', ',') }}
                                                
                                                </td>
                                                 <td>{{number_format($newcommission, 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000">{{number_format($renewalCommission, 2, '.', ',') }}</td>
                                                
                                               <td >{{number_format($totalProduction, 2, '.', ',') }}</td> 
                                                <td style="border-right:1px solid #000">{{ number_format($totalCommission, 2, '.', ',') }}</td> 
                                               
                                               
                                                 <td style="border:1px solid #000">{{ number_format($premiumDetails[3]['targets']['premiumtarget'], 2, '.', ',') }}</td>
                                                 <td style="border:1px solid #000"><span class='label label-success text-center'>
                                                         
                                                        
                                                     {{ $premiumDetails[3]['targets']['premiumtarget'] > 0 
            ? number_format(round(($totalProduction / $premiumDetails[3]['targets']['premiumtarget']) * 100), 0, '.', ',') 
            : 0 }} &percnt;
                                                     
                                                     </span></td> 
                                            </tr>
                                            
                                            @endforeach
                                            
                                             <tr>
                                                <td style="border-top:1px solid #000">Grand Total</td>
                                                <td style="border-top:1px solid #000">{{number_format($grandTotalProduction_new, 2, '.', ',') }}  </td>
                                                <td style="border-top:1px solid #000;">
                                                    {{number_format($grandTotalProduction_renewal, 2, '.', ',') }}
                                                
                                                </td>
                                                 <td style="border-top:1px solid #000;">{{number_format($grandTotalCommission_new, 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000;border-top:1px solid #000;">{{number_format($grandTotalCommission_renewal, 2, '.', ',') }}</td>
                                                
                                               <td ></td> 
                                                <td style="border-right:1px solid #000"></td> 
                                               
                                               
                                                 <td style="border-top:1px solid #000"></td>
                                               <td style="border-top:1px solid #000"></td> 
                                            </tr>
                                            
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>

            
            <div class="table-responsive">
                                    
                <h3 style="text-align: center;font-weight: 500;">BOR Targets</h3>                     
               <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
                               
                   <thead>
                                            
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Sales person</th>
                                                <th colspan="2" style="text-align:center">No. of BOR</th>
                                                <th colspan="2" style="text-align:center">Estimated Premium</th>
                                                <th colspan="3" style="text-align:center">Total</th>
                                                <th style="text-align:center">Target</th>
                                                <th style="text-align:center">Achievement</th>                                               
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                             <tr>
                                                 <td style="border:1px solid #000"></td>
                                                 <td><b>New</b></td>
                                                 <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                 <td><b>New</b></td>
                                                 <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                 <td ><b>No. of BOR</b></td>
                                                 <td ><b>Won</b></td>
                                                 <td style="border-right:1px solid #000"><b>Estimated premium</b></td>
                                                 <td style="border:1px solid #000"></td>
                                                 <td style="border:1px solid #000"></td>
                                                 <td style="border:1px solid #000"></td> 
                                            </tr>
                                            
                                            @if(count($monthlypremiumDetails) > 0)
                                         
                                            @php
                                            
                                                $grandTotalBOR_new =0;
                                                $grandTotalBOR_renewal =0;
                                                $grandTotalPremium_new =0;
                                                $grandTotalPremium_renewal =0;
                                            @endphp
                                            @foreach($monthlyBorDetails as $key =>$borDetails)
                                             
                                            @php
                                                    $newBOR = 0;
                                                    $newPremium =0;
                                                    $renewalBOR = 0;
                                                    $renewalPremium = 0;
                                                    $totalBOR = 0;
                                                    $totalPremium =0;
                                            
                                                if(isset($borDetails[3]) && isset($borDetails[3][1])) {
                                                   $newBOR =  $borDetails[3][1]['borcount'];
                                                   $newPremium = $borDetails[3][1]['expectedpremium'];
                                                    $grandTotalBOR_new =$grandTotalBOR_new+$newBOR;
                                                    $grandTotalPremium_new =$grandTotalPremium_new+$newPremium;
                                                }
                                                if(isset($borDetails[3]) && isset($borDetails[3][3])) {
                                                   $renewalBOR =  $borDetails[3][3]['borcount'];
                                                   $renewalPremium = $borDetails[3][3]['expectedpremium'];
                                                   $grandTotalBOR_renewal =$grandTotalBOR_renewal+$renewalBOR;
                                                   $grandTotalPremium_renewal =$grandTotalPremium_renewal + $renewalPremium;
                                                }     
                                                $totalBOR =  $newBOR +  $renewalBOR; 
                                                $totalPremium = $newPremium +$renewalPremium;
                                            
                                            @endphp
                                             
                                            <tr>
                                                <td style="border:1px solid #000">{{$borDetails['name']}}</td>
                                                <td>{{ $newBOR }}  </td>
                                                <td style="border-right:1px solid #000">
                                                    {{ $renewalBOR }}

                                                </td>
                                                <td>{{number_format($newPremium, 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000">{{number_format($renewalPremium, 2, '.', ',') }}</td>

                                                <td >{{$totalBOR }}</td> 
                                                <td >{{$borDetails[3]['successcount'] }}</td>
                                                <td style="border-right:1px solid #000">{{ number_format($totalPremium, 2, '.', ',') }}</td> 
                                                <td style="border:1px solid #000">{{$borDetails[3]['bortarget'] }}</td>
                                                <td style="border:1px solid #000"><span class='label label-success text-center'>
                                                       
                                                    
                                                        {{ $borDetails[3]['bortarget'] > 0 
            ? number_format(round(($totalBOR / $borDetails[3]['bortarget']) * 100), 0, '.', ',') 
            : 0 }} &percnt;
                                                     
                                                        
                                                    
                                                    </span></td> 
                                            </tr>
                                            
                                            @endforeach
                                            
                                             <tr>
                                                 <td style="border-top:1px solid #000">Grand Total</td>
                                                 <td style="border-top:1px solid #000">{{$grandTotalBOR_new }}  </td>
                                                 <td style="border-top:1px solid #000;">
                                                     {{$grandTotalBOR_renewal }}

                                                 </td>
                                                 <td style="border-top:1px solid #000;">{{number_format($grandTotalPremium_new, 2, '.', ',') }}</td>
                                                 <td style="border-right:1px solid #000;border-top:1px solid #000;">{{number_format($grandTotalPremium_renewal, 2, '.', ',') }}</td>
                                                 <td ></td> 
                                                 <td ></td> 
                                                 <td style="border-right:1px solid #000"></td> 
                                                 <td style="border-top:1px solid #000"></td>
                                                 <td style="border-top:1px solid #000"></td> 
                                            </tr>
                                            
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>
              <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Premium graph</h4>
                                <div id="ct-bar-chart-motor" class="ct-bar-chart" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>
            
            <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">BOR graph</h4>
                                <div id="ct-bar-graph-motor" class="ct-bar-chart bor-graph" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>

        </div>



<div id="content_total" class="tabcontent col-12" >

             <div class="table-responsive">
                                    
               <h3 style="text-align: center;font-weight: 500;">Premium Targets</h3>                          
               <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
                                        <thead>
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Sales person</th>
                                                <th colspan="2" style="text-align:center">Gross amount</th>
                                                <th colspan="2" style="text-align:center">Commission</th>
                                                <th colspan="2" style="text-align:center">Total</th>
                                                
                                                <th style="text-align:center">Target</th>
                                                <th style="text-align:center">Achievement</th>                                               
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="border:1px solid #000"></td>
                                                <td><b>New</b></td>
                                                <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                <td ><b>New</b></td>
                                                <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                <td><b>Sum of Gross amount</b></td>
                                                <td style="border-right:1px solid #000"><b>Sum of Commission amount</b></td>
                                                                                     
                                                 <td style="border:1px solid #000"></td>
                                               <td style="border:1px solid #000"></td> 
                                            </tr>
                                            
                                            @if(count($totalDetails) > 0)
                                         
                                            @php
                                            
                                                $grandTotalProduction_new =0;
                                                $grandTotalProduction_renewal =0;
                                                $grandTotalCommission_new =0;
                                                $grandTotalCommission_renewal =0;
                                                $grandtotalTarget = 0;
                                            @endphp
                                            @foreach($totalDetails as $key =>$premiumDetails)
                                             
                                            @php
                                              
                                            
                                               
                                            
                                                    $grandTotalProduction_new =$grandTotalProduction_new+$premiumDetails["totalproductionAmount"][1];
                                                    $grandTotalCommission_new =$grandTotalCommission_new + $premiumDetails["totalcommissionAmount"][1];
                                                
                                        
                                                    $grandTotalProduction_renewal =$grandTotalProduction_renewal+$premiumDetails["totalproductionAmount"][2];
                                                    $grandTotalCommission_renewal =$grandTotalCommission_renewal + $premiumDetails["totalcommissionAmount"][2];
                                                 
                                                    $totalProduction =  $premiumDetails["totalproductionAmount"][1] +  $premiumDetails["totalproductionAmount"][2]; 
                                                    $totalCommission = $premiumDetails["totalcommissionAmount"][1] +$premiumDetails["totalcommissionAmount"][2];
                                                    
                                                    $grandtotalTarget = $grandtotalTarget+$premiumDetails["totalproductiontargets" ];
                                                    
                                                    
                                            
                                            @endphp
                                             
                                            <tr>
                                                <td style="border:1px solid #000">{{$premiumDetails['name']}}</td>
                                                <td>{{ number_format($premiumDetails["totalproductionAmount"][1], 2, '.', ',') }}  </td>
                                                <td style="border-right:1px solid #000">
                                                    {{ number_format($premiumDetails["totalproductionAmount"][2], 2, '.', ',') }}
                                                
                                                </td>
                                                 <td>{{number_format($premiumDetails["totalcommissionAmount" ][1], 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000">{{number_format($premiumDetails["totalcommissionAmount" ][2], 2, '.', ',') }}</td>
                                                
                                               <td >{{number_format($totalProduction, 2, '.', ',') }}</td> 
                                                <td style="border-right:1px solid #000">{{ number_format($totalCommission, 2, '.', ',') }}</td> 
                                               
                                               
                                                 <td style="border:1px solid #000">{{ number_format($premiumDetails["totalproductiontargets" ], 2, '.', ',') }}</td>
                                                 <td style="border:1px solid #000"><span class='label label-success text-center'>
                                                         
                                                     
                                                       {{ $premiumDetails["totalproductiontargets" ] > 0 
            ? number_format(round(($totalProduction / $premiumDetails["totalproductiontargets" ]) * 100), 0, '.', ',') 
            : 0 }} &percnt;
                                                     
                                                     </span></td> 
                                            </tr>
                                            
                                            @endforeach
                                            
                                             <tr>
                                                <td style="border-top:1px solid #000">Grand Total</td>
                                                <td style="border-top:1px solid #000">{{number_format($grandTotalProduction_new, 2, '.', ',') }}  </td>
                                                <td style="border-top:1px solid #000;">
                                                    {{number_format($grandTotalProduction_renewal, 2, '.', ',') }}
                                                
                                                </td>
                                                 <td style="border-top:1px solid #000;">{{number_format($grandTotalCommission_new, 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000;border-top:1px solid #000;">{{number_format($grandTotalCommission_renewal, 2, '.', ',') }}</td>
                                                
                                               <td ></td> 
                                                <td style="border-right:1px solid #000"></td> 
                                               
                                               
                                                 <td style="border-top:1px solid #000"> {{number_format($grandtotalTarget, 2, '.', ',') }}</td>
                                               <td style="border-top:1px solid #000">
                                                   
                                                   
                                                       {{ $grandtotalTarget > 0 
            ? number_format(round(($grandTotalProduction_new / $grandtotalTarget) * 100), 0, '.', ',') 
            : 0 }} &percnt;
                                                   
                                                   </td> 
                                            </tr>
                                            
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>

            
            <div class="table-responsive">
                                    
                <h3 style="text-align: center;font-weight: 500;">BOR Targets</h3>                     
               <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
                               
                   <thead>
                                            
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Sales person</th>
                                                <th colspan="2" style="text-align:center">No. of BOR</th>
                                                <th colspan="2" style="text-align:center">Estimated Premium</th>
                                                <th colspan="3" style="text-align:center">Total</th>
                                                
                                                <th style="text-align:center">Target</th>
                                                
                                                <th style="text-align:center">Achievement</th>                                               
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                             <tr>
                                                 <td style="border:1px solid #000"></td>
                                                 <td><b>New</b></td>
                                                 <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                 <td><b>New</b></td>
                                                 <td style="border-right:1px solid #000"><b>Renewal</b></td>
                                                 <td ><b>No.of BOR</b></td>
                                                 <td ><b>Won</b></td>
                                                 <td style="border-right:1px solid #000"><b>Estimated premium</b></td>
                                                 <td style="border:1px solid #000"></td>
                                                 <td style="border:1px solid #000"></td>
                                                 <td style="border:1px solid #000"></td> 
                                            </tr>
                                            
                                            @if(count($totalBorDetails) > 0)
                                         
                                            @php
                                            
                                                $grandTotalBOR_new =0;
                                                $grandTotalBOR_renewal =0;
                                                $grandTotalPremium_new =0;
                                                $grandTotalPremium_renewal =0;
                                            @endphp
                                            @foreach($totalBorDetails as $key =>$borDetails)
                                             
                                            @php
                                                   
                                                    $totalBOR = 0;
                                                    $totalPremium =0;
                                                    $totalSuccessBOR = 0;
                                            
                                                $totalBOR =  $borDetails["totalborCount"][1] +  $borDetails["totalborCount"][3]; 
                                                $totalPremium = $borDetails["totalexpectedpremiumAmount"][1] +  $borDetails["totalexpectedpremiumAmount"][3];
                                            
                                                
                                                
                                                    $grandTotalBOR_new =$grandTotalBOR_new+$borDetails["totalborCount"][1];
                                                    $grandTotalBOR_renewal =$grandTotalBOR_renewal + $borDetails["totalborCount"][3];
                                                
                                        
                                                   $grandTotalPremium_new =$grandTotalPremium_new+$borDetails["totalexpectedpremiumAmount"][1];
                                                   $grandTotalPremium_renewal =$grandTotalPremium_renewal + $borDetails["totalexpectedpremiumAmount"][3];
                                                 
                                               
                                            
                                            @endphp
                                             
                                            <tr>
                                                <td style="border:1px solid #000">{{$borDetails['name']}}</td>
                                                <td>{{ $borDetails["totalborCount"][1] }}  </td>
                                                <td style="border-right:1px solid #000">
                                                    {{ $borDetails["totalborCount"][3] }}

                                                </td>
                                                <td>{{number_format($borDetails["totalexpectedpremiumAmount"][1], 2, '.', ',') }}</td>
                                                <td style="border-right:1px solid #000">{{number_format($borDetails["totalexpectedpremiumAmount"][3], 2, '.', ',') }}</td>
                                                <td >{{$totalBOR }}</td> 
                                                <td>{{$borDetails['successcount'] }}</td>
                                                <td style="border-right:1px solid #000">{{ number_format($totalPremium, 2, '.', ',') }}</td> 
                                                <td style="border:1px solid #000">{{$borDetails['totalbortargets'] }}</td>
                                                <td style="border:1px solid #000"><span class='label label-success text-center'>
                                                       
                                                    
                                                    {{ $borDetails['totalbortargets'] > 0 
            ? number_format(round(($totalBOR / $borDetails['totalbortargets']) * 100), 0, '.', ',') 
            : 0 }} &percnt;
                                                    
                                                    
                                                    </span></td> 
                                            </tr>
                                            
                                            @endforeach
                                            
                                             <tr>
                                                 <td style="border-top:1px solid #000">Grand Total</td>
                                                 <td style="border-top:1px solid #000">{{$grandTotalBOR_new }}  </td>
                                                 <td style="border-top:1px solid #000;">
                                                     {{$grandTotalBOR_renewal }}

                                                 </td>
                                                 <td style="border-top:1px solid #000;">{{number_format($grandTotalPremium_new, 2, '.', ',') }}</td>
                                                 <td style="border-right:1px solid #000;border-top:1px solid #000;">{{number_format($grandTotalPremium_renewal, 2, '.', ',') }}</td>
                                                 <td ></td> 
                                                 <td ></td>
                                                 <td style="border-right:1px solid #000"></td> 
                                                 <td style="border-top:1px solid #000"></td> 
                                            </tr>
                                            
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>
    
     <div class="table-responsive" id="leadtargetcount_category">
                                    
                <h3 style="text-align: center;font-weight: 500;">Lead Targets</h3>                     
               <table class="table color-table primary-table color-bordered-table primary-bordered-table" >
                               
                   <thead>
                                            
                                            <tr style="border-right:1px solid black !important">
                                                <th style="text-align:center">Sales person</th>
                                                <th style="text-align:center">Call</th>
                                                <th style="text-align:center">Visit</th>
                                                <th style="text-align:center">Call target</th>
                                                <th style="text-align:center">Visit target</th>
                                                <th style="text-align:center">Achievement</th>                                               
                                                
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                           
                                            
                                            @if(count($leadcategorycount) > 0)
                                         

                                            @foreach($leadcategorycount as $key =>$leadDetails)
                                             
                                            @php
                                              $totalLead =   $leadDetails[1] + $leadDetails[2];
                                              $totalLeadtarget =   $leadDetails["call_target"] + $leadDetails["visit_target"]; 
                                            
                                            @endphp
                                             
                                            <tr>
                                                <td style="border:1px solid #000;text-align:center">
                                                    {{$leadDetails['name']}}</td>
                                                <td style="text-align:center;text-align:center">
                                                    {{ $leadDetails[1] }}  </td>
                                                <td style="border-right:1px solid #000;text-align:center">
                                                    {{ $leadDetails[2] }}  </td>
                                                <td style="text-align:center;text-align:center">
                                                    {{ $leadDetails["call_target"] }}

                                                </td>
                                                <td style="border-right:1px solid #000;text-align:center">
                                                    {{ $leadDetails["visit_target"] }}

                                                </td>


                                                <td style="border:1px solid #000;text-align:center">
                                                    <span class='label label-success text-center'>{{ ($totalLead >0 && $totalLeadtarget >0)  ? number_format(round(($totalLead/$totalLeadtarget)*100), 0, '.', ',') : 0}}&percnt;</span>
                                                </td> 
                                            </tr>
                                            
                                            @endforeach
                                            
                                                
                                            @endif
                                          
                                              
                                            
                                        </tbody>
                                    </table>
           </div>
            
            <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Premium graph</h4>
                                <div id="ct-bar-chart-total" class="ct-bar-chart" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>
            
               <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">BOR graph</h4>
                                <div id="ct-bar-graph-total" class="ct-bar-chart bor-graph" style="height: 400px;"></div>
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

 var premiumValues_general =  @json($bargraphArray[1]['target']);
 var achievedValues_general  = @json($bargraphArray[1]['achieved']);
 
 var premiumValues_medical =  @json($bargraphArray[2]['target']);
 var achievedValues_medical  = @json($bargraphArray[2]['achieved']);
 
 var premiumValues_motor =  @json($bargraphArray[3]['target']);
 var achievedValues_motor  = @json($bargraphArray[3]['achieved']);
 

 
 var premiumValues_total =  @json($totalSalesAnalysis['targets']);
 var achievedValues_total  = @json($totalSalesAnalysis['achieved']);
 
 
 
 var bortarget_general =  @json($borbargraph[1]['target']);
 var achievedbor_general  = @json($borbargraph[1]['achieved']);
 
 var bortarget_medical =  @json($borbargraph[2]['target']);
 var achievedbor_medical  = @json($borbargraph[2]['achieved']);
 
 var bortarget_motor =  @json($borbargraph[3]['target']);
 var achievedbor_motor  = @json($borbargraph[3]['achieved']);
 

 
 var bortarget_total =  @json($totalBorAnalysis['targets']);
 var achievedbor_total  = @json($totalBorAnalysis['achieved']);
 
 
 
 
 
 
 
var generalchart ='';
var medicalchart ='';
var motorchart ='';
var lifechart = '';
var totalchart = '';

var generalborgraph ='';
var medicalborgraph ='';
var motorborgraph ='';
var lifeborgraph = '';
var totalborgraph = '';

var data_general ='';
var data_medical ='';
var data_motor = '';
var data_life = '';
var data_total ='';

var bor_general ='';
var bor_medical='';
var bor_motor ='';
var bor_life='';
var bor_total='';
var options = '';
var responsiveOptions ='';


 
                                             $(function () {
                                                 
          $(document).off('click', '#filter_finance_monthly_sla');
        $(document).on('click', '#filter_finance_monthly_sla', function () {
           var month_1 = $("#dpib_month").val();
            var month_2 = $("#dpib_month_1").val();
           var year = $("#dpib_year").val();
          // linkString = "{!! route('financesladetails') !!}";                             
           //var link = linkString.replace("##MN", month).replace("##YR", year);
        $(".preloader").show();
        
        $.ajax({
                                 url: "{!! route('salestargetdetails') !!}",
                                  headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                 type: "post",
                                 data:{'month_1':month_1,'month_2':month_2,'year':year}

                               })  .done(function (data) {
                $(".preloader").hide();
    if (data.status) {

                         $("#sales-target-analysis").html(data.content);
                      
                        generalchart = new Chartist.Bar('#ct-bar-chart-general', data_general, options, responsiveOptions);
                        medicalchart = new Chartist.Bar('#ct-bar-chart-medical', data_medical, options, responsiveOptions);
                        motorchart   = new Chartist.Bar('#ct-bar-chart-motor', data_motor, options, responsiveOptions);
                       // lifechart    = new Chartist.Bar('#ct-bar-chart-life', data_life, options, responsiveOptions);
                        totalchart    = new Chartist.Bar('#ct-bar-chart-total', data_total, options, responsiveOptions);

                        generalborgraph = new Chartist.Bar('#ct-bar-graph-general', bor_general, options, responsiveOptions);
                        medicalborgraph = new Chartist.Bar('#ct-bar-graph-medical', bor_medical, options, responsiveOptions);
                        motorborgraph   = new Chartist.Bar('#ct-bar-graph-motor', bor_motor, options, responsiveOptions);
                       // lifeborgraph    = new Chartist.Bar('#ct-bar-graph-life', bor_life, options, responsiveOptions);
                        totalborgraph    = new Chartist.Bar('#ct-bar-graph-total', bor_total, options, responsiveOptions);
                        $('#tab_total').find('a').trigger('click');
         
                }

            });

        });  
        
                  $(document).off('click', '#export_sales_reportly_sla');
        $(document).on('click', '#export_sales_reportly_sla', function () {
            var month_1 = $("#dpib_month").val();
            var month_2 = $("#dpib_month_1").val();
            var year = $("#dpib_year").val();
            linkString = "{!! route('salestargetexports',['##MN','##YR','##MN2']) !!}";                             
            var link = linkString.replace("##MN", month_1).replace("##YR", year).replace("##MN2", month_2);
            window.location.replace(link);
      

        }); 
                                                 


data_general = {
  labels: labelArray,
  series: [
    premiumValues_general,
    achievedValues_general
  ]
};

data_medical = {
  labels: labelArray,
  series: [
    premiumValues_medical,
    achievedValues_medical
  ]
};

data_motor = {
  labels: labelArray,
  series: [
    premiumValues_motor,
    achievedValues_motor
  ]
};

//data_life = {
//  labels: labelArray,
//  series: [
//    premiumValues_life,
//    achievedValues_life
//  ]
//};

data_total = {
  labels: labelArray,
  series: [
    premiumValues_total,
    achievedValues_total
  ]
};

bor_general = {
  labels: labelArray,
  series: [
    bortarget_general,
    achievedbor_general
  ]
};

bor_medical = {
  labels: labelArray,
  series: [
    bortarget_medical,
    achievedbor_medical
  ]
};

bor_motor = {
  labels: labelArray,
  series: [
    bortarget_motor,
    achievedbor_motor
  ]
};

//bor_life = {
//  labels: labelArray,
//  series: [
//    bortarget_life,
//    achievedbor_life
//  ]
//};


bor_total = {
  labels: labelArray,
  series: [
    bortarget_total,
    achievedbor_total
  ]
};





options = {
  seriesBarDistance: 10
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

generalchart = new Chartist.Bar('#ct-bar-chart-general', data_general, options, responsiveOptions);
medicalchart = new Chartist.Bar('#ct-bar-chart-medical', data_medical, options, responsiveOptions);
motorchart   = new Chartist.Bar('#ct-bar-chart-motor', data_motor, options, responsiveOptions);
//lifechart    = new Chartist.Bar('#ct-bar-chart-life', data_life, options, responsiveOptions);
totalchart    = new Chartist.Bar('#ct-bar-chart-total', data_total, options, responsiveOptions);

generalborgraph = new Chartist.Bar('#ct-bar-graph-general', bor_general, options, responsiveOptions);
medicalborgraph = new Chartist.Bar('#ct-bar-graph-medical', bor_medical, options, responsiveOptions);
motorborgraph   = new Chartist.Bar('#ct-bar-graph-motor', bor_motor, options, responsiveOptions);
//lifeborgraph    = new Chartist.Bar('#ct-bar-graph-life', bor_life, options, responsiveOptions);
totalborgraph    = new Chartist.Bar('#ct-bar-graph-total', bor_total, options, responsiveOptions);

//medicalchart.update();

$("#salestargetTab li").on('click',function() {
    
 let selectedTab =  $(this).attr('id');

 if(selectedTab == 'tab_life' ) {
//   lifechart.update(); 
//   lifeborgraph.update();
 } else if(selectedTab == 'tab_motor') {
   motorchart.update();  
   motorborgraph.update();
 } else if(selectedTab == 'tab_medical') {
  medicalchart.update(); 
  medicalborgraph.update();
 }else if(selectedTab == 'tab_total') {
  totalchart.update(); 
  totalborgraph.update();
 } else {
  generalchart.update();
  generalborgraph.update();
 }
    
});


                                             });




</script>





@endsection

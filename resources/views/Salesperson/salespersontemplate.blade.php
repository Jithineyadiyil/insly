
 <div class="col-md-12" id="sales-target-analysis">
        <div id="content_general" class="tabcontent col-12"   style="display:none">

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
                                                 $grandtotalTarget = 0;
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
                                                 <td style="border:1px solid #000"><span class='label label-success text-center'>{{ ($premiumDetails[1]['targets']['premiumtarget'] >0) ?  number_format(round(($totalProduction/$premiumDetails[1]['targets']['premiumtarget'])*100), 0, '.', ',') :0}}&percnt;</span></td> 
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
                                                <td style="border:1px solid #000"><span class='label label-success text-center'>{{ ($borDetails[1]['bortarget'] >0) ?  number_format(round(($totalBOR/$borDetails[1]['bortarget'])*100), 0, '.', ',') : 0}}&percnt;</span></td> 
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
                                                 <td style="border:1px solid #000"><span class='label label-success text-center'>{{ ($premiumDetails[2]['targets']['premiumtarget'] >0) ?  number_format(round(($totalProduction/$premiumDetails[2]['targets']['premiumtarget'])*100), 0, '.', ','):0 }}&percnt;</span></td> 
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
                                                <td style="border:1px solid #000"><span class='label label-success text-center'>{{ ($borDetails[2]['bortarget'] >0) ? number_format(round(($totalBOR/$borDetails[2]['bortarget'])*100), 0, '.', ',') :0 }}&percnt;</span></td> 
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
                                                 <td style="border:1px solid #000"><span class='label label-success text-center'>{{($premiumDetails[3]['targets']['premiumtarget'])? number_format(round(($totalProduction/$premiumDetails[3]['targets']['premiumtarget'])*100), 0, '.', ',') :0 }}&percnt;</span></td> 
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
                                                <td>{{$borDetails[3]['successcount'] }}</td>
                                                <td style="border-right:1px solid #000">{{ number_format($totalPremium, 2, '.', ',') }}</td> 
                                                <td style="border:1px solid #000">{{$borDetails[3]['bortarget'] }}</td>
                                                <td style="border:1px solid #000"><span class='label label-success text-center'>{{ ($borDetails[3]['bortarget']) ?  number_format(round(($totalBOR/$borDetails[3]['bortarget'])*100), 0, '.', ','):0 }}&percnt;</span></td> 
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
                                                $grandtotalTarget =0;
                                            @endphp
                                            @foreach($totalDetails as $key =>$premiumDetails)
                                             
                                            @php
                                                    $newproduction = 0;
                                                    $newcommission =0;
                                                    $renewalProduction = 0;
                                                    $renewalCommission = 0;
                                                    $totalProduction = 0;
                                                    $totalCommission =0;
                                            
                                               
                                            
                                                    $grandTotalProduction_new =$grandTotalProduction_new+$premiumDetails["totalproductionAmount"][1];
                                                    $grandTotalCommission_new =$grandTotalCommission_new + $premiumDetails["totalcommissionAmount"][1];
                                                
                                        
                                                   $grandTotalProduction_renewal =$grandTotalProduction_renewal+$premiumDetails["totalproductionAmount"][2];
                                                   $grandTotalCommission_renewal =$grandTotalCommission_renewal + $premiumDetails["totalcommissionAmount"][2];
                                                 
                                                $totalProduction =  $premiumDetails["totalproductionAmount"][1] +  $premiumDetails["totalproductionAmount"][2]; 
                                                $totalCommission = $premiumDetails["totalcommissionAmount"][1] +$premiumDetails["totalcommissionAmount"][2];
                                                
                                                $grandtotalTarget = $grandtotalTarget+ $premiumDetails["totalproductiontargets" ];
                                            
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
                                                 <td style="border:1px solid #000"><span class='label label-success text-center'>{{ ($premiumDetails["totalproductiontargets" ] >0) ?  number_format(round(($totalProduction/$premiumDetails["totalproductiontargets" ])*100), 0, '.', ',') :0}}&percnt;</span></td> 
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
                                                 <td style="border-top:1px solid #000">{{ number_format(round(($grandTotalProduction_new/$grandtotalTarget)*100), 0, '.', ',')}}&percnt;</td> 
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
                                                <td>{{$totalBOR }}</td> 
                                                <td>{{$borDetails['successcount'] }}</td>
                                                <td style="border-right:1px solid #000">{{ number_format($totalPremium, 2, '.', ',') }}</td> 
                                                <td style="border:1px solid #000">{{$borDetails['totalbortargets'] }}</td>
                                                <td style="border:1px solid #000"><span class='label label-success text-center'>{{ ($borDetails['totalbortargets'] >0) ? number_format(round(($totalBOR/$borDetails['totalbortargets'])*100), 0, '.', ','):0 }}&percnt;</span></td> 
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
                                                     <span class='label label-success text-center'>{{ ($totalLead >0 && $totalLeadtarget >0) ? number_format(round(($totalLead/$totalLeadtarget)*100), 0, '.', ',') : 0}}&percnt;</span>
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

<script>
                                 


premiumValues_general =  @json($bargraphArray[1]['target']);
achievedValues_general  = @json($bargraphArray[1]['achieved']);
 
premiumValues_medical =  @json($bargraphArray[2]['target']);
achievedValues_medical  = @json($bargraphArray[2]['achieved']);
 
premiumValues_motor =  @json($bargraphArray[3]['target']);
achievedValues_motor  = @json($bargraphArray[3]['achieved']);
 


premiumValues_total =  @json($totalSalesAnalysis['targets']);
achievedValues_total  = @json($totalSalesAnalysis['achieved']);
 
 
bortarget_general =  @json($borbargraph[1]['target']);
achievedbor_general  = @json($borbargraph[1]['achieved']);
 
bortarget_medical =  @json($borbargraph[2]['target']);
achievedbor_medical  = @json($borbargraph[2]['achieved']);
 
bortarget_motor =  @json($borbargraph[3]['target']);
achievedbor_motor  = @json($borbargraph[3]['achieved']);
 


bortarget_total =  @json($totalBorAnalysis['targets']);
achievedbor_total  = @json($totalBorAnalysis['achieved']);
 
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

// data_life = {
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

// bor_life = {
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


 
 </script>
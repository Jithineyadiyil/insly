<div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Details</h4>
                                
                                <div class="table-responsive">
                                    
                                    
                                    <table class="table color-table primary-table color-bordered-table primary-bordered-table">
                                        <thead>
                                            <tr>
                                                <th>Line of business</th>
                                                <th>Target</th>
                                                <th>Policy</th>
                                                <th>Endorsement</th>
                                                <th>Total production</th>
                                                <th>Revenue</th>                                               
                                                <th>Revenue target</th>
                                                <th>Revenue percentage</th>
                                                <th>Production</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                            $targetTotal = 0;
                                            $policyTotal = 0;
                                            $endorsementTotal = 0;
                                            $productionTotal = 0;
                                            $revenueTotal = 0;
                                            $revenuetargetTotal = 0;
                                            $revenuepercentageTotal = 0;
                                            $productionTotal = 0;
                                            
                                            @endphp
                                            
                                            @foreach($monthDetails as $details)
                                            @php
                                            $percentage =0;
                                            $commissionPercentage = 0;
                                            if($details['target'] >0) {
                                                $percentage = round((($details['policyamount']+$details['endorsementamount'])/$details['target']) *100 );
                                                
                                            }
                                            if($details['commission_target'] >0) {
                                                $commissionPercentage = round(($details['commissionAmount']/$details['commission_target']) *100 );
                                                
                                            }
                                            
                                            $intval = intval($percentage);
                                            $roundValue = findRoundInt($intval);
                                            if($intval >100) {
                                             $intval =100;
                                             $roundValue =100;
                                            }
                                            
                                            
                                            
                                            $targetTotal = $targetTotal+$details['target'];
                                            $policyTotal = $policyTotal+$details['policyamount'];
                                            $endorsementTotal = $endorsementTotal+$details['endorsementamount'];
                                            $productionTotal = $productionTotal+$details['policyamount']+$details['endorsementamount'];
                                            $revenueTotal = $revenueTotal+$details['commissionAmount'];
                                            $revenuetargetTotal = $revenuetargetTotal+$details['commission_target'];
                                            
                                            
                                            @endphp
                                            
                                            
                                            <tr>
                                                <td>{{$details['Type']}}</td>
                                                <td>{{ number_format($details['target'], 2, '.', ',') }} </td>
                                                <td>{{ number_format($details['policyamount'], 2, '.', ',') }} </td>
                                                <td>{{ number_format($details['endorsementamount'], 2, '.', ',') }} </td>
                                                <td>{{ number_format($details['policyamount']+$details['endorsementamount'], 2, '.', ',') }} </td>
                                                <td>{{ number_format($details['commissionAmount'], 2, '.', ',') }} </td>
                                                
                                                <td>{{ number_format($details['commission_target'], 2, '.', ',') }} </td>
                                                <td>{{number_format($commissionPercentage, 2, '.', ',')}}% </td>
                                                
                                                <td>{{number_format($percentage, 2, '.', ',')}}%</td>
                                            </tr>
                                            @endforeach
                                            <tr>
                                                <td><b><span class="text-danger">GRAND TOTAL</span></b></td>
                                                <td>{{ number_format($targetTotal, 2, '.', ',') }} </td>
                                                <td>{{ number_format($policyTotal, 2, '.', ',') }} </td>
                                                <td>{{ number_format($endorsementTotal, 2, '.', ',') }} </td>
                                                <td>{{ number_format($productionTotal, 2, '.', ',') }} </td>
                                                <td>{{ number_format($revenueTotal, 2, '.', ',') }} </td>
                                                
                                                <td>{{ number_format($revenuetargetTotal, 2, '.', ',') }} </td>
                                                <td>
                                                    @php
                                                    $revenuepercentageTotal = round(($revenueTotal/$revenuetargetTotal) *100 );
                                                    @endphp
                                                    
                                                    {{number_format($revenuepercentageTotal, 2, '.', ',')}}% </td>
                                                
                                                <td>
                                                    
                                                   @php
                                                    $revenuetargetTotal = round((($policyTotal+$endorsementTotal)/$targetTotal) *100 );
                                                    @endphp
                                                    
                                                    {{number_format($revenuetargetTotal, 2, '.', ',')}}% </td>
                                                
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
<!--                    <div class="col-lg-5">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Chart</h4>
                              
                            
                                       <div class="row m-t-40">
                                            @foreach($monthDetails as $details)
                                            @php
                                            $percentage =0;
                                            if($details['target'] >0) {
                                                $percentage = round(($details['policyamount']/$details['target']) *100 );
                                            }
                                            
                                            $intval = intval($percentage);
                                            $roundValue = findRoundInt($intval);
                                            if($intval >100) {
                                             $intval =100;
                                             $roundValue =100;
                                            }
                                            @endphp
                                            
                                             <div class="col-lg-3 m-b-30">
                                        
                                                   <div data-label="{{number_format($percentage, 2, '.', ',')}}% " class="css-bar css-bar-lg css-bar-{{$roundValue}}"></div>
                                                   <div style="width:72%;text-align:center">{{$details['Type']}} </div>
                                                 </div>
                                            @endforeach

                              
                                   
                                </div>  
                                    
                                    
                                    
                             
                            </div>
                        </div>
                    </div>-->
                </div>

<!--Bar Graph display area-->
<div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div id="bar-chart" style="width:80%; height:400px;"></div>
                            </div>
                        </div>
                    </div>
</div>




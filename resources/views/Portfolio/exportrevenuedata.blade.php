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
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][2]["commission_target"]))   }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][2]["commissionAmount"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][2]["commission_target"]-$currentmonth["monthlyDetails"][2]["commissionAmount"]))  }}</td>
                                                <td>{{ round(floatval($currentmonth["monthlyDetails"][2]["commissionAmount"])/$currentmonth["monthlyDetails"][2]["commission_target"]*100)  }}%</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Motor</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][3]["commission_target"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][3]["commissionAmount"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][3]["commission_target"]-$currentmonth["monthlyDetails"][3]["commissionAmount"])) }}</td>
                                                <td>{{  round((floatval($currentmonth["monthlyDetails"][3]["commissionAmount"])/floatval($currentmonth["monthlyDetails"][3]["commission_target"]))*100) }}%</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #fb9678;color: #fff;">General</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][1]["commission_target"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][1]["commissionAmount"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][1]["commission_target"]-$currentmonth["monthlyDetails"][1]["commissionAmount"]))  }}</td>
                                                <td>{{ round((floatval($currentmonth["monthlyDetails"][1]["commissionAmount"])/floatval($currentmonth["monthlyDetails"][1]["commission_target"]))*100)     }}%</td>
                                            </tr>
                                             <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Life</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][4]["commission_target"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][4]["commissionAmount"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][4]["commission_target"]-$currentmonth["monthlyDetails"][4]["commissionAmount"])) }}</td>
                                                <td>{{ round((floatval($currentmonth["monthlyDetails"][4]["commissionAmount"])/floatval($currentmonth["monthlyDetails"][4]["commission_target"]))*100)  }}%</td>
                                            </tr>
                                             <tr>
                                                <td style="background-color: #fb9678;color: #fff;">Total</td>
                                                <td>{{ number_format((floatval($currentmonth["monthlyDetails"][4]["commission_target"])+ floatval($currentmonth["monthlyDetails"][1]["commission_target"])+floatval($currentmonth["monthlyDetails"][3]["commission_target"])+floatval($currentmonth["monthlyDetails"][2]["commission_target"])))  }}</td>
                                                <td>{{ number_format((floatval($currentmonth["monthlyDetails"][4]["commissionAmount"])+floatval($currentmonth["monthlyDetails"][3]["commissionAmount"])+floatval($currentmonth["monthlyDetails"][2]["commissionAmount"])+ floatval($currentmonth["monthlyDetails"][1]["commissionAmount"])))  }}</td>
                                                <td>{{ number_format(((floatval($currentmonth["monthlyDetails"][4]["commission_target"])+ floatval($currentmonth["monthlyDetails"][1]["commission_target"])+floatval($currentmonth["monthlyDetails"][3]["commission_target"])+floatval($currentmonth["monthlyDetails"][2]["commission_target"]))- (floatval($currentmonth["monthlyDetails"][4]["commissionAmount"])+floatval($currentmonth["monthlyDetails"][3]["commissionAmount"])+floatval($currentmonth["monthlyDetails"][2]["commissionAmount"])+ floatval($currentmonth["monthlyDetails"][1]["commissionAmount"]))))  }}</td>
                                                
                                                        
    <td>
                             @php
                              $totaltargetpremium = floatval($currentmonth["monthlyDetails"][4]["commissionAmount"])+floatval($currentmonth["monthlyDetails"][3]["commissionAmount"])+floatval($currentmonth["monthlyDetails"][2]["commissionAmount"])+floatval($currentmonth["monthlyDetails"][1]["commissionAmount"]);
                              $totalamountpremium = floatval($currentmonth["monthlyDetails"][4]["commission_target"])+floatval($currentmonth["monthlyDetails"][3]["commission_target"])+floatval($currentmonth["monthlyDetails"][2]["commission_target"])+floatval($currentmonth["monthlyDetails"][1]["commission_target"]);
                              @endphp                             
                                                
                                        {{  ($totalamountpremium >0) ? round(($totaltargetpremium/$totalamountpremium)*100) :0 }}%</td>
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
                                                 <td>{{ number_format(floatval($lastyearsametime["monthlyDetails"][2]["commissionAmount"]))   }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][2]["commissionAmount"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][2]["commissionAmount"]-$lastyearsametime["monthlyDetails"][2]["commissionAmount"]))  }}</td>
                                                <td>{{ round((floatval($currentmonth["monthlyDetails"][2]["commissionAmount"]) - floatval($lastyearsametime["monthlyDetails"][2]["commissionAmount"]))/floatval($lastyearsametime["monthlyDetails"][2]["commissionAmount"])*100)  }}%</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #01c0c8;color: #fff;">Motor</td>
                                                <td>{{ number_format(floatval($lastyearsametime["monthlyDetails"][3]["commissionAmount"]))   }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][3]["commissionAmount"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][3]["commissionAmount"]-$lastyearsametime["monthlyDetails"][3]["commissionAmount"]))  }}</td>
                                                <td>{{ round(((floatval($currentmonth["monthlyDetails"][3]["commissionAmount"]) - floatval($lastyearsametime["monthlyDetails"][3]["commissionAmount"]))/floatval($lastyearsametime["monthlyDetails"][3]["commissionAmount"]))*100)  }}%</td>
                                            </tr>
                                            <tr>
                                                 <td style="background-color: #01c0c8;color: #fff;">General</td>
                                               <td>{{ number_format(floatval($lastyearsametime["monthlyDetails"][1]["commissionAmount"]))   }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][1]["commissionAmount"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][1]["commissionAmount"]-$lastyearsametime["monthlyDetails"][1]["commissionAmount"]))  }}</td>
                                                <td>{{ round((floatval($currentmonth["monthlyDetails"][1]["commissionAmount"]) - floatval($lastyearsametime["monthlyDetails"][1]["commissionAmount"]))/floatval($lastyearsametime["monthlyDetails"][1]["commissionAmount"])*100)  }}%</td>
                                            </tr>
                                            
                                              <tr>
                                                 <td style="background-color: #01c0c8;color: #fff;">Life</td>
                                                <td>{{ number_format(floatval($lastyearsametime["monthlyDetails"][4]["commissionAmount"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][4]["commissionAmount"]))  }}</td>
                                                <td>{{ number_format(floatval($currentmonth["monthlyDetails"][4]["commissionAmount"]-$lastyearsametime["monthlyDetails"][4]["commissionAmount"]))  }}</td>
                                                <td>{{ ($lastyearsametime["monthlyDetails"][4]["commissionAmount"] >0) ?   round((floatval($currentmonth["monthlyDetails"][4]["commissionAmount"]) - floatval($lastyearsametime["monthlyDetails"][4]["commissionAmount"]))/floatval($lastyearsametime["monthlyDetails"][4]["commissionAmount"])*100) :0 }}%</td>
                                            </tr>
                                            
                                            <tr>
                                                 <td style="background-color: #01c0c8;color: #fff;">Total</td>
                                                 <td>{{ number_format((floatval($lastyearsametime["monthlyDetails"][4]["commissionAmount"])+floatval($lastyearsametime["monthlyDetails"][3]["commissionAmount"])+floatval($lastyearsametime["monthlyDetails"][2]["commissionAmount"])+ floatval($lastyearsametime["monthlyDetails"][1]["commissionAmount"]))) }}</td>
                                                 <td>{{ number_format((floatval($currentmonth["monthlyDetails"][4]["commissionAmount"])+floatval($currentmonth["monthlyDetails"][3]["commissionAmount"])+floatval($currentmonth["monthlyDetails"][2]["commissionAmount"])+ floatval($currentmonth["monthlyDetails"][1]["commissionAmount"])))  }}</td>
                                                 <td>{{  number_format((floatval($currentmonth["monthlyDetails"][4]["commissionAmount"])+floatval($currentmonth["monthlyDetails"][3]["commissionAmount"])+floatval($currentmonth["monthlyDetails"][2]["commissionAmount"])+ floatval($currentmonth["monthlyDetails"][1]["commissionAmount"]))-(floatval($lastyearsametime["monthlyDetails"][4]["commissionAmount"])+floatval($lastyearsametime["monthlyDetails"][3]["commissionAmount"])+floatval($lastyearsametime["monthlyDetails"][2]["commissionAmount"])+ floatval($lastyearsametime["monthlyDetails"][1]["commissionAmount"])))  }}</td>
                                                 <td>
                                                 @php  
                                                   $totalamountcurrent = floatval($currentmonth["monthlyDetails"][4]["commissionAmount"])+
                                                   floatval($currentmonth["monthlyDetails"][3]["commissionAmount"])+
                                                   floatval($currentmonth["monthlyDetails"][2]["commissionAmount"])+
                                                   floatval($currentmonth["monthlyDetails"][1]["commissionAmount"]);
                                                 
                                                    $totalamountprevious = floatval($lastyearsametime["monthlyDetails"][4]["commissionAmount"])+floatval($lastyearsametime["monthlyDetails"][3]["commissionAmount"])+floatval($lastyearsametime["monthlyDetails"][2]["commissionAmount"])+floatval($lastyearsametime["monthlyDetails"][1]["commissionAmount"]);
                                                    $varience = $totalamountcurrent - $totalamountprevious;
                                                @endphp        
                                                 
                                                                                  
                                                     {{ ($totalamountprevious >0) ? round(($varience/$totalamountprevious)*100):0  }}%
                                                     </td>
                                           
                                                     
                                                     </tr>
                                        </tbody>
                                    </table>
                                </div>


                            </div>
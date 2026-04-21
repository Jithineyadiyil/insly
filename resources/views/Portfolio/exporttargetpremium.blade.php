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
            <td>{{ number_format($currentmonth["monthlyDetails"][2]["target"],2, '.', ',')   }}</td>
            <td>{{ number_format($currentmonth["amountDetails"][2],2, '.', ',')  }}</td>
            <td>{{ number_format(($currentmonth["monthlyDetails"][2]["target"]-$currentmonth["amountDetails"][2]),2, '.', ',')  }}</td>
            <td>{{  ($currentmonth["monthlyDetails"][2]["target"] > 0) ? round($currentmonth["amountDetails"][2]/$currentmonth["monthlyDetails"][2]["target"]*100) :0  }}%</td>
        </tr>
        <tr>
            <td style="background-color: #fb9678;color: #fff;">Motor</td>
            <td>{{ number_format($currentmonth["monthlyDetails"][3]["target"],2, '.', ',')  }}</td>
            <td>{{ number_format($currentmonth["amountDetails"][3],2, '.', ',')  }}</td>
            <td>{{ number_format(($currentmonth["monthlyDetails"][3]["target"]-$currentmonth["amountDetails"][3]),2, '.', ',')  }}</td>
            <td>{{   ($currentmonth["monthlyDetails"][3]["target"] > 0) ? round(($currentmonth["amountDetails"][3]/$currentmonth["monthlyDetails"][3]["target"]*100)):0 }}%</td>
        </tr>
        <tr>
            <td style="background-color: #fb9678;color: #fff;">General</td>
            <td>{{ number_format($currentmonth["monthlyDetails"][1]["target"],2, '.', ',')  }}</td>
            <td>{{ number_format($currentmonth["amountDetails"][1],2, '.', ',')  }}</td>
            <td>{{ number_format(($currentmonth["monthlyDetails"][1]["target"]-$currentmonth["amountDetails"][1]),2, '.', ',')  }}</td>
            <td>{{ ($currentmonth["monthlyDetails"][1]["target"] > 0) ? round((($currentmonth["amountDetails"][1]/$currentmonth["monthlyDetails"][1]["target"]))*100) :0    }}%</td>
        </tr>
        <tr>
            <td style="background-color: #fb9678;color: #fff;">Life</td>
            <td>{{ number_format($currentmonth["monthlyDetails"][4]["target"],2, '.', ',')  }}</td>
            <td>{{ number_format($currentmonth["amountDetails"][4],2, '.', ',')  }}</td>
            <td>{{ number_format(($currentmonth["monthlyDetails"][4]["target"]-$currentmonth["amountDetails"][4]),2, '.', ',') }}</td>
            <td>{{ ($currentmonth["monthlyDetails"][4]["target"] > 0) ? round((number_format($currentmonth["amountDetails"][4]/$currentmonth["monthlyDetails"][4]["target"])*100)) :0 }}%</td>
        </tr>
        <tr>
            <td style="background-color: #fb9678;color: #fff;">Total</td>
            <td>{{ number_format($currentmonth["monthlyDetails"][4]["target"]+$currentmonth["monthlyDetails"][1]["target"]
                                                            +$currentmonth["monthlyDetails"][3]["target"]
                                                            + $currentmonth["monthlyDetails"][2]["target"])  }}</td>
            <td>{{ number_format($currentmonth["amountDetails"][4]
                                                            +$currentmonth["amountDetails"][3] +$currentmonth["amountDetails"][2]+ $currentmonth["amountDetails"][1])  }}</td>
            <td>{{ number_format((($currentmonth["monthlyDetails"][4]["target"]+ 
                                                            $currentmonth["monthlyDetails"][1]["target"]+
                                                            $currentmonth["monthlyDetails"][3]["target"]+
                                                            $currentmonth["monthlyDetails"][2]["target"])- 
                                                            ($currentmonth["amountDetails"][4]+
                                                            $currentmonth["amountDetails"][3]+
                                                            $currentmonth["amountDetails"][2]+
                                                            $currentmonth["amountDetails"][1])))  }}</td>


            <td>
                @php    
                $totaltargetpremium = $currentmonth["amountDetails"][4]+$currentmonth["amountDetails"][3]+$currentmonth["amountDetails"][2]+$currentmonth["amountDetails"][1];
                $totalamountpremium = $currentmonth["monthlyDetails"][4]["target"]+$currentmonth["monthlyDetails"][3]["target"]+$currentmonth["monthlyDetails"][2]["target"]+$currentmonth["monthlyDetails"][1]["target"];
                @endphp                                

                {{ ($totalamountpremium > 0) ?  round(floatval($totaltargetpremium)/floatval($totalamountpremium)*100) :0 }}%</td>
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
                    <td>{{ number_format($lastyearsametime["amountDetails"][2],2, '.', ',')   }}</td>
                    <td>{{ number_format($currentmonth["amountDetails"][2],2, '.', ',')  }}</td>
                    <td>{{ number_format(($currentmonth["amountDetails"][2]-$lastyearsametime["amountDetails"][2]),2, '.', ',')  }}</td>
                    <td>{{ ($lastyearsametime["amountDetails"][2] > 0) ?   round(((($currentmonth["amountDetails"][2] - $lastyearsametime["amountDetails"][2])/$lastyearsametime["amountDetails"][2])*100)):0  }}%</td>
                </tr>
                <tr>
                    <td style="background-color: #01c0c8;color: #fff;">Motor</td>
                    <td>{{ number_format($lastyearsametime["amountDetails"][3],2, '.', ',')   }}</td>
                    <td>{{ number_format($currentmonth["amountDetails"][3],2, '.', ',')  }}</td>
                    <td>{{ number_format(($currentmonth["amountDetails"][3]-$lastyearsametime["amountDetails"][3]),2, '.', ',')  }}</td>
                    <td>{{ ($lastyearsametime["amountDetails"][3] > 0) ? round((($currentmonth["amountDetails"][3] - $lastyearsametime["amountDetails"][3])/($lastyearsametime["amountDetails"][3]))*100) :0  }}%</td>
                </tr>
                <tr>
                    <td style="background-color: #01c0c8;color: #fff;">General</td>
                    <td>{{ number_format($lastyearsametime["amountDetails"][1],2, '.', ',')   }}</td>
                    <td>{{ number_format($currentmonth["amountDetails"][1],2, '.', ',')  }}</td>
                    <td>{{ number_format($currentmonth["amountDetails"][1]-$lastyearsametime["amountDetails"][1],2, '.', ',')  }}</td>
                    <td>{{ ($lastyearsametime["amountDetails"][1] > 0) ? round((($currentmonth["amountDetails"][1] - $lastyearsametime["amountDetails"][1])/($lastyearsametime["amountDetails"][1]))*100) :0  }}%</td>
                </tr>

                <tr>
                    <td style="background-color: #01c0c8;color: #fff;">Life</td>
                    <td>{{ number_format($lastyearsametime["amountDetails"][4],2, '.', ',')   }}</td>
                    <td>{{ number_format($currentmonth["amountDetails"][4],2, '.', ',')  }}</td>
                    <td>{{ number_format($currentmonth["amountDetails"][4]-$lastyearsametime["amountDetails"][4],2, '.', ',')  }}</td>
                    <td>{{  ($lastyearsametime["amountDetails"][4] > 0) ? round((($currentmonth["amountDetails"][4] - $lastyearsametime["amountDetails"][4])/$lastyearsametime["amountDetails"][4])*100):0  }}%</td>
                </tr>

                <tr>
                    <td style="background-color: #01c0c8;color: #fff;">Total</td>
                    <td>{{ number_format($lastyearsametime["amountDetails"][4]+$lastyearsametime["amountDetails"][3]+$lastyearsametime["amountDetails"][2]+ $lastyearsametime["amountDetails"][1]) }}</td>
                    <td>{{ number_format($currentmonth["amountDetails"][4]+$currentmonth["amountDetails"][3]+$currentmonth["amountDetails"][2]+ $currentmonth["amountDetails"][1])  }}</td>
                    <td>{{   number_format((($currentmonth["amountDetails"][4]+$currentmonth["amountDetails"][3]+$currentmonth["amountDetails"][2]+ $currentmonth["amountDetails"][1])-($lastyearsametime["amountDetails"][4]+$lastyearsametime["amountDetails"][3]+$lastyearsametime["amountDetails"][2]+ $lastyearsametime["amountDetails"][1])))  }}</td>
                    <td>
                        @php  
                        $totalamountcurrent = floatval($currentmonth["amountDetails"][4]+$currentmonth["amountDetails"][3]+$currentmonth["amountDetails"][2]+$currentmonth["amountDetails"][1]);
                        $totalamountprevious = floatval($lastyearsametime["amountDetails"][4]+$lastyearsametime["amountDetails"][3]+$lastyearsametime["amountDetails"][2]+$lastyearsametime["amountDetails"][1]);
                        $varience =  floatval($totalamountcurrent) - floatval($totalamountprevious);

                        @endphp

                        {{  ($totalamountprevious>0) ?  round(floatval($varience)/floatval($totalamountprevious)*100) :0 }}%
                    </td>


                </tr>
            </tbody>
        </table>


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
                    @php

                    $totaldiversification = floatval($currentmonth["amountDetails"][4])+floatval($currentmonth["amountDetails"][3])+floatval($currentmonth["amountDetails"][2])+ floatval($currentmonth["amountDetails"][1]);
                    @endphp
                    <td style="background-color: #fb9678;color: #fff;">Medical</td>
                    <td>{{number_format(floatval($currentmonth["amountDetails"][2]))  }}</td>
                    <td>{{round(floatval($currentmonth["amountDetails"][2])/$totaldiversification*100)  }}%</td>
                </tr>
                <tr>
                    <td style="background-color: #fb9678;color: #fff;">Motor</td>
                    <td>{{ number_format(floatval($currentmonth["amountDetails"][3]))  }}</td>
                    <td>{{round(floatval($currentmonth["amountDetails"][3])/$totaldiversification*100)  }}%</td>
                </tr>
                <tr>
                    <td style="background-color: #fb9678;color: #fff;">General</td>
                    <td>{{  number_format(floatval($currentmonth["amountDetails"][1]))  }}</td>
                    <td>{{round(floatval($currentmonth["amountDetails"][1])/$totaldiversification*100)  }}%</td>
                </tr>
                <tr>
                    <td style="background-color: #fb9678;color: #fff;">Life</td>
                    <td>{{ number_format(floatval($currentmonth["amountDetails"][4]))  }}</td>
                    <td>{{round(floatval($currentmonth["amountDetails"][4])/$totaldiversification*100)  }}%</td>
                </tr>
                <tr>
                    <td style="background-color: #fb9678;color: #fff;">Total</td>

                    <td>{{ number_format($totaldiversification) }}</td>

                    <td>



                        {{round($totaldiversification/$totaldiversification*100)  }}%</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

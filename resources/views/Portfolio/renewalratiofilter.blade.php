
<!--MEDICAL-->
						<div class='col-12'>
                                <div class="table-responsive">
                                          
                               

                                 <table class="table color-table primary-table table-bordered">
                                        <thead>
                                            <tr>
                                                <th rowspan="2" style="text-align: center;vertical-align: center">
                                                    <span style="margin:5px"> Renewal/New ratio</span>
                                                </th>
                                                <th colspan="4">
                                                      New

                                                </th>
                                                <th colspan="4">
                                                    Renewal
                                                </th>
                                            </tr>
                                            <tr>
                                                
                                                <th>
                                                      Quantity

                                                </th>
                                                <th>
                                                    Amount
                                                </th>
                                                 <th>
                                                    % Quantity
                                                </th>
                                                <th>
                                                    % Amount
                                                </th>
                                                <th >
                                                    Quantity
                                                </th>
                                                <th >
                                                    Amount
                                                </th>
                                                <th >
                                                    % Quantity
                                                </th>
                                                <th >
                                                    % Amount
                                                </th>
                                           
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td ></td>
                                                <td >{{$firstarray['newcount']}}</td>
                                                <td >SAR {{$firstarray['newamount']}}</td>
                                                <td >{{$firstarray['newcountper']}} %</td>
                                                <td >{{$firstarray['newamountper']}} %</td>
                                                <td >{{$firstarray['renewalcount']}}</td>
                                                <td >SAR {{$firstarray['renewalamount']}}</td>
                                                <td >{{$firstarray['renewalcountper']}} %</td>
                                                <td >{{$firstarray['renewalamountper']}} %</td>
                                            </tr>
                                             
                                           
                                            
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>

		<div class='col-6'>
                                <div class="table-responsive">
                                          
                               

                                 <table class="table color-table primary-table table-bordered">
                                        <thead>
                                            <tr>
                                                <th  style="text-align: center;vertical-align: center">
                                                    Channel
                                                </th>
                                                <th>
                                                      Secured Renewals

                                                </th>
                                                <th>
                                                    Lost Renewals
                                                </th>
                                                <th>
                                                    Retention Ratio
                                                </th>
                                            </tr>
                                     
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>DIRECT</td>
                                                <td >{{$secondarray['renewal']['direct']}}</td>
                                                <td >SAR {{$secondarray['lost']['direct']}}</td>
                                                <td >{{$secondarray['direct']['ratio']}} %</td>
                                                
                                            </tr>
                                            
                                            <tr>
                                                <td>SALES</td>
                                                <td >{{$secondarray['renewal']['sales']}}</td>
                                                <td >SAR {{$secondarray['lost']['sales']}}</td>
                                                <td >{{$secondarray['sales']['ratio']}} %</td>
                                                
                                            </tr>
                                            
                                            <tr>
                                                <td>Total</td>
                                                <td >{{$secondarray['renewal']['total']}}</td>
                                                <td >SAR {{$secondarray['lost']['total']}}</td>
                                                <td >{{$secondarray['total']['ratio']}} %</td>
                                                
                                            </tr>
                                             
                                           
                                            
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>



<div class='col-6' >
    
</div>
<div class='col-6 mt-5' >
    
     <canvas class="ct-donute-chart" id="renewalratio_pie_chart" width="100" height="50"></canvas>
    
</div>

<div class='col-6 mt-5' >
    
     <canvas class="ct-donute-chart" id="securedtotal_pie_chart" width="100" height="50"></canvas>
    
</div>



<div class='col-6' >
    
     <canvas class="ct-donute-chart" id="directsecure_pie_chart" width="100" height="50"></canvas>
    
</div>
<div class='col-6' >
    
     <canvas class="ct-donute-chart" id="salesecure_pie_chart" width="100" height="50"></canvas>
    
</div>




<!--<div class='col-6' >
    
     <canvas class="ct-donute-chart" id="insurer_pie_chart" width="100" height="50"></canvas>
    
</div>-->

                       


    


<script>
 
   var thisyear = {{$currentyear}};

   $(function(){
    
       var ratiodata   = @json($firstarray);
       var securedata = @json($secondarray);

      drawchart(ratiodata,securedata);
           
    });

</script>
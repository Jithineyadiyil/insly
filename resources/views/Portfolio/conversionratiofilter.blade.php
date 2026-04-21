
<!--MEDICAL-->
						<div class='col-12'>
                                <div class="table-responsive">
                                          
                               

                                 <table class="table color-table primary-table table-bordered">
                                        <thead>
                                            <tr>
                                                <th rowspan="2" style="text-align: center;vertical-align: center">
                                                    <span style="margin:5px"> Channel</span>
                                                </th>
                                                
                                                <th>
                                                    Secured SAR
                                                </th>
                                                <th >
                                                    Lost SAR
                                                </th>
                                                 <th >
                                                    Conversion Ratio
                                                </th>
                                            </tr>
                         
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>DIRECT</td>
                                                <td >{{$firstarray['direct']['amount']}}</td>
                                                <td >SAR {{$secondarray['direct']['amount']}}</td>
                                                <td >  
                                                    @if(  ($secondarray['direct']['amount'] +$firstarray['direct']['amount'] )>0) 
                                                         {{round(($firstarray['direct']['amount']/($secondarray['direct']['amount'] +$firstarray['direct']['amount'] ))*100)}}
                                                        @else
                                                        0
                                                   @endif
        %</td>
                                                
                                            </tr>
                                            
                                            <tr>
                                                <td>SALES</td>
                                                <td >{{$firstarray['sales']['amount']}}</td>
                                                <td >SAR {{$secondarray['sales']['amount']}}</td>
                                                <td >
                                                     @if(($secondarray['sales']['amount'] +$firstarray['sales']['amount'] )>0) 
                                                     {{round(($firstarray['sales']['amount']/($secondarray['sales']['amount'] +$firstarray['sales']['amount'] ))*100)}}
                                                     @else
                                                        0
                                                   @endif
                                                    
                                                    
                                                    
                                                    %</td>
                                                
                                            </tr>
                                            
                                            <tr>
                                                <td>Total</td>
                                                <td >{{$firstarray['direct']['amount']+$firstarray['sales']['amount']}}</td>
                                                <td >SAR {{$secondarray['direct']['amount']+$secondarray['sales']['amount']}}</td>
                                                <td >
                                                    @if(($firstarray['direct']['amount']+$firstarray['sales']['amount']+$secondarray['direct']['amount']+$secondarray['sales']['amount']) >0) 
                                                        {{ round((($firstarray['direct']['amount']+$firstarray['sales']['amount'])/($firstarray['direct']['amount']+$firstarray['sales']['amount']+$secondarray['direct']['amount']+$secondarray['sales']['amount']))*100)}}
                                                     @else
                                                        0
                                                   @endif
                                                    
                                                     %</td>
                                                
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
                                                      Secured Policies

                                                </th>
                                                <th>
                                                    Lost Policies
                                                </th>
                                                <th>
                                                    Conversion Ratio
                                                </th>
                                            </tr>
                                     
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>DIRECT</td>
                                                <td >{{$firstarray['direct']['count']}}</td>
                                                <td >{{$secondarray['direct']['count']}}</td>
                                                <td >
                                                     @if(  ($secondarray['direct']['count'] +$firstarray['direct']['count'] )>0) 
                                                         {{round(($firstarray['direct']['count']/($secondarray['direct']['count'] +$firstarray['direct']['count'] ))*100)}}
                                                        @else
                                                        0
                                                   @endif
                                                    
                                                   %</td>
                                                
                                            </tr>
                                            
                                            <tr>
                                                <td>SALES</td>
                                                <td >{{$firstarray['sales']['count']}}</td>
                                                <td > {{$secondarray['sales']['count']}}</td>
                                                <td >
                                                    @if(($secondarray['sales']['count'] +$firstarray['sales']['count'] )>0) 
                                                    {{ round(($firstarray['sales']['count']/($secondarray['sales']['count'] +$firstarray['sales']['count'] ))*100)}}
                                                     @else
                                                        0
                                                   @endif
                                                    
                                                    
                                                    %</td>
                                                
                                            </tr>
                                            
                                            <tr>
                                                <td>Total</td>
                                                <td >{{$firstarray['direct']['count']+$firstarray['sales']['count']}}</td>
                                                <td >{{$secondarray['direct']['count']+$secondarray['sales']['count']}}</td>
                                                <td >
                                                    
                                                    @if(($firstarray['direct']['count']+$firstarray['sales']['count']+$secondarray['direct']['count']+$secondarray['sales']['count']) >0) 
                                                         {{round((($firstarray['direct']['count']+$firstarray['sales']['count'])/($firstarray['direct']['count']+$firstarray['sales']['count']+$secondarray['direct']['count']+$secondarray['sales']['count']))*100)}}
                                                     @else
                                                        0
                                                   @endif
                                                    
                                                     %</td>
                                                
                                            </tr>
                                             
                                           
                                            
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>



<div class='col-6' >
   <table class="table color-table primary-table table-bordered">
                                        <thead>
                                            <tr>
                                                <th  style="text-align: center;vertical-align: center">
                                                    Channel
                                                </th>
                                                <th>
                                                      Secured Avg. Per Policy

                                                </th>
                                                <th>
                                                    Lost Avg. Per Policy
                                                </th>
                                              
                                            </tr>
                                     
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>DIRECT</td>
                                                <td>SAR 
                                                    @php
                                                    $directsecureavg = 0;
                                                  @endphp
                                                    
                                                    @if($firstarray['direct']['count'] >0)
                                                  
                                                        @php
                                                            $directsecureavg = round($firstarray['direct']['amount']/$firstarray['direct']['count']);
                                                        @endphp
                                                    
                                                    {{ round($firstarray['direct']['amount']/$firstarray['direct']['count'])}}
                                                    @else
                                                    0
                                                    @endif
                                                    
                                                   </td>
                                                <td >SAR 
                                                    
                                                    @php
                                                        $directlostavg = 0;
                                                    @endphp
                                                    
                                                    @if($secondarray['direct']['count'] >0)
                                                            @php
                                                                $directlostavg = round($secondarray['direct']['amount']/$secondarray['direct']['count']);
                                                            @endphp
                                                    
                                                    {{ round($secondarray['direct']['amount']/$secondarray['direct']['count'])}}
                                                    @else
                                                    0
                                                    @endif
                                                    </td>
                                               
                                                
                                            </tr>
                                            
                                            <tr>
                                                <td>SALES</td>
                                                <td >SAR
                                                    
                                                        @php
                                                            $salesecureavg = 0;
                                                        @endphp
                                                    @if($firstarray['sales']['count'] >0)
                                                        @php
                                                            $salesecureavg = round($firstarray['sales']['amount']/$firstarray['sales']['count']);
                                                        @endphp
                                                    {{ round($firstarray['sales']['amount']/$firstarray['sales']['count'])}}
                                                    @else
                                                    0
                                                    @endif
                                                    
                                                   
                                                
                                                
                                                </td>
                                                <td >SAR 
                                                        @php
                                                           $salelostavg = 0;
                                                        @endphp
                                                    
                                                    
                                                    @if($secondarray['sales']['count'] >0)
                                                        @php
                                                            $salelostavg = round($secondarray['sales']['amount']/$secondarray['sales']['count']);
                                                        @endphp
                                                    
                                                    {{ round($secondarray['sales']['amount']/$secondarray['sales']['count'])}}
                                                    @else
                                                    0
                                                    @endif
                                                    
                                                    
                                                   </td>
                                               
                                                
                                            </tr>
                                            
                                            <tr>
                                                <td>Total</td>
                                                <td >
                                                    
                                                    
                                                  SAR  {{$directsecureavg+$salesecureavg}}
                                                
                                                </td>
                                                <td>SAR  {{$directlostavg+$salelostavg}}</td>
                                                
                                                
                                            </tr>
                                    
                                             
                                           
                                            
                                           
                                        </tbody>
                                    </table> 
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

    drawpiechart(securedata);
   
    });
   
</script>
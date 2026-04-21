
<!--MEDICAL-->
<div class='col-12'>
    <div class="table-responsive">



        <table class="table color-table primary-table table-bordered">
            <thead>

                <tr>

                    <th>
                        Conversion ratio Agent Wise

                    </th>
                    <th>
                        SECURED 
                    </th>
                    <th>
                        LOST 
                    </th>
                    <th>
                        Monthly Average
                    </th>
                    <th >
                        Monthly Target
                    </th>
                    <th >
                        {{$currentquarter}} Target
                    </th>
                    <th >
                        Achieve Ratio
                    </th>
                    <th >
                        conversion ratio
                    </th>

                </tr>
            </thead>
            <tbody>
                @foreach($salesdetails as $details)

                <tr>
                    <td>{{$details['name']}}</td>
                    <td >{{$details['securedamount']}}</td>
                    <td >SAR {{$details['lostamount']}}</td>
                    <td >SAR {{ ($details['securedamount'] >0) ? number_format(($details['securedamount']/3), 2, '.', ','):0 }} </td>
                    <td >{{$details['monthlytarget']}} </td>
                    <td >{{$details['quartertarget']}}</td>
                    <td >    

                        @if(  $details['monthlytarget'] >0) 
                        {{round(($details['securedamount']/($details['quartertarget']  ))*100)}}
                        @else
                        0
                        @endif %

                    </td>
                    <td >@if(  ($details['securedamount'] + $details['lostamount'] )>0) 
                        {{round(($details['securedamount']/($details['securedamount'] +$details['lostamount'] ))*100)}}
                        @else
                        0
                        @endif %


                    </td>

                </tr>

                @endforeach 
                <tr>
                    <td>{{$totalarray['name']}}</td>
                    <td >{{$totalarray['securedamount']}}</td>
                    <td >SAR {{$totalarray['lostamount']}}</td>
                    <td >SAR {{ $totalarray['monthlyavarage'] }} </td>

                    <td >{{$totalarray['monthlytarget']}} </td>
                    <td >{{$totalarray['quartertarget']}}</td>
                    <td >    

                        @if(  $totalarray['monthlytarget'] >0) 
                        {{round(($totalarray['securedamount']/($totalarray['quartertarget']  ))*100)}}
                        @else
                        0
                        @endif %

                    </td>
                    <td >@if(  ($totalarray['securedamount'] + $totalarray['lostamount'] )>0) 
                        {{round(($totalarray['securedamount']/($totalarray['securedamount'] +$totalarray['lostamount'] ))*100)}}
                        @else
                        0
                        @endif %


                    </td>   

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
                        Agent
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
                @foreach($salesdetails as $details)

                <tr>
                    <td>{{$details['name']}}</td>
                    <td >{{$details['securedrenewalamount']}}</td>
                    <td >SAR {{$details['lostrenewalamount']}}</td>
                    <td >@if(  ($details['securedrenewalamount'] + $details['lostrenewalamount'] )>0) 
                        {{round(($details['securedrenewalamount']/($details['securedrenewalamount'] +$details['lostrenewalamount'] ))*100)}}
                        @else
                        0
                        @endif %</td>

                </tr>


                @endforeach
                <tr>
                    <td>{{$totalarray['name']}}</td>
                    <td >{{$totalarray['securedrenewalamount']}}</td>
                    <td >SAR {{$totalarray['lostrenewalamount']}}</td>
                    <td >@if(  ($totalarray['securedrenewalamount'] + $totalarray['lostrenewalamount'] )>0) 
                        {{round(($totalarray['securedrenewalamount']/($totalarray['securedrenewalamount'] +$totalarray['lostrenewalamount'] ))*100)}}
                        @else
                        0
                        @endif %</td>

                </tr>

            </tbody>
        </table>
    </div>
</div>



<div class='col-6' >
    <div class="table-responsive">



        <table class="table color-table primary-table table-bordered">
            <thead>
                <tr>
                    <th  style="text-align: center;vertical-align: center">
                        Agent
                    </th>
                    <th>
                        Renewal Ratio

                    </th>
                    <th>
                        New Ratio
                    </th>

                </tr>

            </thead>
            <tbody>
                @foreach($salesdetails as $details)

                <tr>
                    <td>{{$details['name']}}</td>
                    <td >{{($details['securedamount'] > 0 && $details['securedrenewalamount'] > 0) ? round(($details['securedrenewalamount']/($details['securedrenewalamount'] +$details['securedamount'] ))*100) :0  }}%</td>

                    <td > {{($details['securedamount'] > 0 && $details['securedrenewalamount'] > 0) ? (100-round(($details['securedrenewalamount']/($details['securedrenewalamount'] +$details['securedamount'] ))*100)) :0  }}%</td>

                </tr>


                @endforeach
                <tr>
                    <td>{{$totalarray['name']}}</td>
                    <td >{{($totalarray['securedamount'] > 0 && $totalarray['securedrenewalamount'] > 0) ? round(($totalarray['securedrenewalamount']/($totalarray['securedrenewalamount'] +$totalarray['securedamount'] ))*100) :0  }}%</td>

                    <td > {{($totalarray['securedamount'] > 0 && $totalarray['securedrenewalamount'] > 0) ? (100-round(($totalarray['securedrenewalamount']/($totalarray['securedrenewalamount'] +$totalarray['securedamount'] ))*100)) :0  }}%</td>

                </tr>

            </tbody>
        </table>
    </div>    
</div>
<div class='col-6 mt-5' >
    
       
    
</div>

 <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Monthly Average</h4>
                                <div id="ct-bar-chart-monthly" class="ct-bar-chart" style="height: 400px;"></div>
                            </div>
                        </div>
</div>



<div class='col-6' >
    
     <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Conversion Ratio</h4>
                                <div id="ct-bar-chart-conversion" class="ct-bar-chart" style="height: 400px;"></div>
                            </div>
                        </div>
    
</div>
<div class='col-6' >
    
      <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Retention Ratio</h4>
                                <div id="ct-bar-chart-retention" class="ct-bar-chart" style="height: 400px;"></div>
                            </div>
                        </div>
    
</div>

<div class='col-6' >
    
      <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Renewal Vs New</h4>
                                <div id="ct-bar-chart-newrenewratio" class="ct-bar-chart" style="height: 400px;"></div>
                            </div>
                        </div>
    
</div>

                       


    


<script>
 
   var thisyear = {{$currentyear}};

   $(function(){
    
    var bardata   = @json($salesdetails);   
    
       drawbarchart(bardata);
   
        
    });
   
        
       
</script>
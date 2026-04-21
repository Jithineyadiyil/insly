<div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Quarterly </h4>
{{ Form::open(array('route' => 'salesperformanceportfolioexport', 'name' => 'salespersonportfolioForm','id'=>'salespersonportfolioForm' ) ) }}
                        <select name="dpib_quarter" id="dpib_quarter" class="custom-select col-2">
                           
                            <option value=1 @if($quarter == 1) selected @endif>Q1</option>
                            <option value=2 @if($quarter == 2) selected @endif>Q2</option>
                            <option value=3 @if($quarter == 3) selected @endif>Q3</option>
                            <option value=4 @if($quarter == 4) selected @endif>Q4</option>


                        </select>


                        <button type="button" class='btn btn-primary' id='filter_salesperformance_monthly_sla'>Filter</button>
                        <button type="button" class='btn btn-secondary' id='export_salesperformance_monthly_sla'>Export</button>
{{ Form::close() }}
                        <div id="dpib_portfolio_renewal" class='row' style='margin-top: 50px;'>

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

                        </div>



                    </div>
                </div>

            </div>
        </div>


    


<script>
 
   var thisyear = {{$currentyear}};

   $(function(){
       
    var bardata   = @json($salesdetails);   
    
       drawbarchart(bardata);
    
        $(document).off('click', '#filter_salesperformance_monthly_sla');
         $(document).on('click', '#filter_salesperformance_monthly_sla', function () {
           var quarter = $("#dpib_quarter").val();

           $(".preloader").show();
           let urlstring = "{!! route('saleperformanceportfolio',['##quarter##']) !!}";
           var link = urlstring.replace("##quarter##", quarter);

           $.ajax({
                                 url: link,
                                  headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                 type: "post",
                                 data:{'filter':true}
                                
                               })  .done(function (data) {
                $(".preloader").hide();
                if (data.status) {
                       $("#dpib_portfolio_renewal").html(data.content);
          
                }

            });

        });
        
            $(document).off('click', '#export_salesperformance_monthly_sla');
            $(document).on('click', '#export_salesperformance_monthly_sla', function () {

                $("form#salespersonportfolioForm").submit();

           });
        
        
        
        
    });
    
   
    function drawbarchart(bardata) {
        var options =   {
                            seriesBarDistance: 10
                        };

        var responsiveOptions = [
                                    ['screen and (max-width: 640px)',   {
                                                                            seriesBarDistance: 5,

                                                                            axisX: {
                                                                                labelInterpolationFnc: function (value) {
                                                                                    return value[0];
                                                                                }
                                                                            }
                                                                        }]
                                ];  
                                
            var labelArray = [];
            var monthlyaverage = [];
            var conversionratio = [];
            var retentionratio = [];
            var newrenewalratio = [];
            var newarray = [];
            var renewarray = [];
            
           let i=0;
            $.each(bardata,function(key,salepersons){
              labelArray[i]=  salepersons['name'];
              monthlyaverage[i] = (salepersons['securedamount'] >0)? parseFloat(salepersons['securedamount']/3):0;
              conversionratio[i] =((salepersons['securedamount']+salepersons['lostamount']) >0 && salepersons['securedamount'] >0) ? Math.round(parseFloat(salepersons['securedamount']/salepersons['securedamount']+salepersons['lostamount']))*100 :0;
              retentionratio[i] =((salepersons['securedrenewalamount']+salepersons['lostrenewalamount']) >0 && salepersons['securedrenewalamount'] >0) ? Math.round(parseFloat(salepersons['securedrenewalamount']/salepersons['securedrenewalamount']+salepersons['lostrenewalamount']))*100 :0;
       
              renewarray[i] = (salepersons['securedamount'] >0 && salepersons['securedrenewalamount'] >0) ?  Math.round(parseFloat(salepersons['securedrenewalamount']/salepersons['securedrenewalamount']+salepersons['securedamount']))*100 :0;
              newarray[i] = (salepersons['securedamount'] >0 && salepersons['securedrenewalamount'] >0) ? (100-Math.round(parseFloat(salepersons['securedrenewalamount']/salepersons['securedrenewalamount']+salepersons['securedamount']))*100) :0;
            
              i++;
            });   
            
            


     var data_monthly = {
                            labels: labelArray,
                            series: [
                              monthlyaverage

                            ]
                        };

    var data_conversion = {
                            labels: labelArray,
                            series: [
                              conversionratio

                            ]
                        };

    var data_retention ={
                            labels: labelArray,
                            series: [
                              retentionratio

                            ]
                        };

            var data = {
                            labels: labelArray,
                            series: [
                              renewarray,
                              newarray
                            ]
                        };

                
        var monthlychart = new Chartist.Bar('#ct-bar-chart-monthly', data_monthly, options, responsiveOptions);
        var conversionchart = new Chartist.Bar('#ct-bar-chart-conversion', data_conversion, options, responsiveOptions);
        var retensionchart   = new Chartist.Bar('#ct-bar-chart-retention', data_retention, options, responsiveOptions);     
        
        var newrenewchart = new Chartist.Bar('#ct-bar-chart-newrenewratio', data, options, responsiveOptions);
                                
    }
    
</script>
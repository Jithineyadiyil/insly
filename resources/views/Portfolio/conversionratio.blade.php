<div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Monthly </h4>
                        {{ Form::open(array('route' => 'conversionratioportfolioexport', 'name' => 'conversionportfolioForm','id'=>'conversionportfolioForm' ) ) }}
                        <select name="dpib_month" id="dpib_month_conversion" class="custom-select col-2">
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
                        <select name="dpib_month_1" id="dpib_month_conversion_1" class="custom-select col-2">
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


                        <select name="dpib_Year"  class="custom-select col-2" id="dpib_year_conversion">

                            <option value='{{date('Y')}}' selected>{{date('Y')}}</option>


                        </select>
                        
                        <button type="button" class='btn btn-primary' id='filter_conversion_monthly_sla'>Filter</button>
                        <button type="button" class='btn btn-secondary' id='export_conversion_monthly_sla'>Export</button>
                        {{ Form::close() }}
                        <div id="dpib_portfolio_conversion" class='row' style='margin-top: 50px;'>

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

<div class='col-6'>
                                <div class="table-responsive">
                                          
                               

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
                            </div>




<div class='col-6 mt-5' >
    
     <canvas class="ct-donute-chart" id="conversionratiodirect_pie_chart" width="100" height="50"></canvas>
    
</div>

<div class='col-6 mt-5' >
    
     <canvas class="ct-donute-chart" id="conversionratiosales_pie_chart" width="100" height="50"></canvas>
    
</div>



<div class='col-9 mt-5 ml-5' >
    
     <canvas class="ct-donute-chart" id="conversionratiototal_pie_chart" width="100" height="50"></canvas>
    
</div>


                        </div>



                    </div>
                </div>

            </div>
        </div>


    


<script>
 
   var thisyear = {{$currentyear}};

   $(function(){
    
   var lostdata   = @json($secondarray);
   var securedata = @json($firstarray);

   drawpiechart(securedata,lostdata);
   
        
     
        
        
        $(document).off('click', '#filter_conversion_monthly_sla');
         $(document).on('click', '#filter_conversion_monthly_sla', function () {
           var month_1 = $("#dpib_month_conversion").val();
           var month_2 = $("#dpib_month_conversion_1").val();
           var year = $("#dpib_year_conversion").val();
           $(".preloader").show();
           let urlstring = "{!! route('conversionportfolio',['##month1##','##month2##','##year##']) !!}";
           var link = urlstring.replace("##month1##", month_1).replace("##month2##", month_2).replace('##year##',year);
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
                       $("#dpib_portfolio_conversion").html(data.content);
          
                }

            });

        });
        
         $(document).off('click', '#export_conversion_monthly_sla');
         $(document).on('click', '#export_conversion_monthly_sla', function () {

             $("form#conversionportfolioForm").submit();

        });
        
        
        
        
    });
    
       function drawpiechart(securedata,lostdata){
             let directratio = 0;
             let saleratio = 0;
             let totalratio = 0;
                if((securedata['direct']['amount'] +lostdata['direct']['amount'] )>0) {
                    directratio = Math.round( parseFloat(securedata['direct']['amount']/(lostdata['direct']['amount'] +securedata['direct']['amount'] ))*100);
                } 
                
                if((securedata['sales']['amount'] +lostdata['sales']['amount'] )>0) {
                    saleratio = Math.round( parseFloat(securedata['sales']['amount']/(lostdata['sales']['amount'] +securedata['sales']['amount'] ))*100);
                } 
               
               
               if((securedata['sales']['amount'] +lostdata['sales']['amount']+securedata['direct']['amount'] +lostdata['direct']['amount'] )>0) {
                    totalratio = Math.round( parseFloat((securedata['sales']['amount']+securedata['direct']['amount'])/(securedata['sales']['amount'] +lostdata['sales']['amount']+securedata['direct']['amount'] +lostdata['direct']['amount'] ))*100);
                } 
                
                
                let conversionratiodirect_pie_chart = new Chart(document.getElementById("conversionratiodirect_pie_chart"),
               {
                   "type":"doughnut",
                    "data":{"labels":["Direct:Secured SAR","Direct:Lost SAR"],
                  "datasets":[{                
                       "label":"Diversification",
                       "data":[directratio, 100-directratio] ,
                       "backgroundColor":["rgb(54, 162, 235)","rgb(255,0,0)"]}
                   ]},
               "plugins":[ChartDataLabels],
               "responsive":true

               });
               
                let conversionratiosale_pie_chart = new Chart(document.getElementById("conversionratiosales_pie_chart"),
               {
                   "type":"doughnut",
                    "data":{"labels":["Sales:Secured SAR","Sales:Lost SAR"],
                  "datasets":[{                
                       "label":"DIB",
                       "data":[saleratio,100-saleratio ],
                       "backgroundColor":["rgb(245, 225, 86)","rgb(0,255,0)"]}
                   ]},
               "plugins":[ChartDataLabels],
               "responsive":true

               });


                let conversionratiototal_pie_chart = new Chart(document.getElementById("conversionratiototal_pie_chart"),
               {
                   "type":"doughnut",
                    "data":{"labels":["Secured SAR%","Lost SAR%"],
                  "datasets":[{                
                       "label":"Diversification",
                       "data":[totalratio,100-totalratio],
                       "backgroundColor":["rgb(198, 68, 86)","rgb(0,155,65)"]}
                   ]},
               "plugins":[ChartDataLabels],
               "responsive":true

               });

               
        }
        
    
</script>
<div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Monthly </h4>
                          {{ Form::open(array('route' => 'renewalportfolioexport', 'name' => 'renewalportfolioForm','id'=>'renewalportfolioForm' ) ) }}
                        <select name="dpib_month" id="dpib_month_renewal" class="custom-select col-2">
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
                        <select name="dpib_month_1" id="dpib_month_renewal_1" class="custom-select col-2">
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


                        <select name="dpib_Year"  class="custom-select col-2" id="dpib_year_renewal">

                            <option value='{{date('Y')}}' selected>{{date('Y')}}</option>


                        </select> 
                          <button type="button" class='btn btn-primary' id='filter_renewal_monthly_sla'>Filter</button>
                          <button type="button" class='btn btn-secondary' id='export_renewal_monthly_sla'>Export</button>
                           {{ Form::close() }}

                        <div id="dpib_portfolio_renewal" class='row' style='margin-top: 50px;'>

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

                        </div>



                    </div>
                </div>

            </div>
        </div>


    


<script>
 
   var thisyear = {{$currentyear}};

   $(function(){
    
   var ratiodata   = @json($firstarray);
   var securedata = @json($secondarray);

   drawchart(ratiodata,securedata);
   
        
     
        
        
        $(document).off('click', '#filter_renewal_monthly_sla');
         $(document).on('click', '#filter_renewal_monthly_sla', function () {
           var month_1 = $("#dpib_month_renewal").val();
           var month_2 = $("#dpib_month_renewal_1").val();
           var year = $("#dpib_year_renewal").val();
           $(".preloader").show();
           let urlstring = "{!! route('renewalportfolio',['##month1##','##month2##','##year##']) !!}";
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
                       $("#dpib_portfolio_renewal").html(data.content);
          
                }

            });

        });
        
        
           
        $(document).off('click', '#export_renewal_monthly_sla');
         $(document).on('click', '#export_renewal_monthly_sla', function () {

             $("form#renewalportfolioForm").submit();

        });
        
        
        
    });
    
       function drawchart(ratiodata,securedata){
               
               
               
                let renewalratio_pie_chart = new Chart(document.getElementById("renewalratio_pie_chart"),
               {
                   "type":"doughnut",
                    "data":{"labels":["New amount%","Renewal amount%"],
                  "datasets":[{                
                       "label":"Diversification",
                       "data":[Math.round(parseFloat(100-ratiodata['renewalamountper'])), parseFloat(ratiodata['renewalamountper'])] ,
                       "backgroundColor":["rgb(54, 162, 235)","rgb(255,0,0)"]}
                   ]},
               "plugins":[ChartDataLabels],
               "responsive":true

               });
               
                let securedtotal_pie_chart = new Chart(document.getElementById("securedtotal_pie_chart"),
               {
                   "type":"doughnut",
                    "data":{"labels":["Secured renewals","Lost renewals"],
                  "datasets":[{                
                       "label":"DIB",
                       "data":[ parseFloat(securedata['total']['ratio'] ),Math.round(parseFloat(100-securedata['total']['ratio']))],
                       "backgroundColor":["rgb(245, 225, 86)","rgb(0,255,0)"]}
                   ]},
               "plugins":[ChartDataLabels],
               "responsive":true

               });


                let directsecure_pie_chart = new Chart(document.getElementById("directsecure_pie_chart"),
               {
                   "type":"doughnut",
                    "data":{"labels":["Direct:Secured renewals","Direct:Lost renewals"],
                  "datasets":[{                
                       "label":"Diversification",
                       "data":[parseFloat(securedata['direct']['ratio'] ),Math.round(parseFloat(100-securedata['direct']['ratio']))],
                       "backgroundColor":["rgb(198, 68, 86)","rgb(0,155,65)"]}
                   ]},
               "plugins":[ChartDataLabels],
               "responsive":true

               });

                let salesecure_pie_chart = new Chart(document.getElementById("salesecure_pie_chart"),
               {
                   "type":"doughnut",
                    "data":{"labels":["Sales:Secured renewals","Sales:Lost renewals"],
                  "datasets":[{                
                       "label":"Diversification",
                       "data":[parseFloat(securedata['sales']['ratio'] ),Math.round(parseFloat(100-securedata['sales']['ratio']))],
                       "backgroundColor":["rgb(154, 162, 235)","rgb(205,65,0)"]}
                   ]},
               "plugins":[ChartDataLabels],
               "responsive":true

               });   
        }
        
    
</script>
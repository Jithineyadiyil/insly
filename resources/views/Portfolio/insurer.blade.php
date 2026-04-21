<div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Monthly </h4>
                         {{ Form::open(array('route' => 'insurerportfolioexport', 'name' => 'insurerportfolioForm','id'=>'insurerportfolioForm' ) ) }}
                            <select name="dpib_month" id="dpib_month_insurer" class="custom-select col-2">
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
                            <select name="dpib_month_1" id="dpib_month_insurer_1" class="custom-select col-2">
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


                            <select name="dpib_Year"  class="custom-select col-2" id="dpib_year_insurer">

                                <option value='{{date('Y')}}' selected>{{date('Y')}}</option>


                            </select> 
                             <button type="button" class='btn btn-primary' id='filter_insurer_monthly_sla'>Filter</button>

                            <button type="button" class='btn btn-secondary' id='export_insurer_monthly_sla'>Export</button>
                        {{ Form::close() }}
                        <div id="dpib_portfolio_insurer" class='row' style='margin-top: 50px;'>

<!--MEDICAL-->
						<div class='col-6'>
                                <div class="table-responsive">
                                          
                               

                                 <table class="table color-table primary-table table-bordered">
                                        <thead>
                                            <tr>
                                                 <th>
                                              Insurer
                                            </th>
                                                 <th>
                                                      GWP MEDICAL {{date('Y')}}

                                            </th>
                                                 <th>
                                             Ratio {{date('Y')}}
                                            </th>
                                            
                                            <th>
                                                      GWP MEDICAL {{date('Y',strtotime('-1 year'))}}

                                            </th>
                                            <th>
                                             Ratio {{date('Y',strtotime('-1 year'))}}
                                            </th>
                                               
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            @php
                                              $inCount =0;
                                              $otherArray = array('currentYear'=>0,'previousyear'=>0);
                                            @endphp
                                             @foreach($medicaldetails  as $key=>$medical)
                                                    @if($inCount <=4)
                                                    <tr>
                                                        <td> {{$key}}</td>
                                                        <td> {{$medicaldetails[$key][date('Y')]}}</td>
                                                        <td> {{ ($medicaltotal[1] >0) ? round(($medicaldetails[$key][date('Y')]/$medicaltotal[1]) *100 ): 0 }} %</td>
                                                        <td>{{$medicaldetails[$key][date('Y',strtotime('-1 year'))]}}</td>
                                                        <td>{{ ($medicaltotal[2] >0) ? round(($medicaldetails[$key][date('Y',strtotime('-1 year'))]/$medicaltotal[2]) *100) : 0 }} %</td>

                                                    </tr> 
                                                    @else
                                                     @php
                                                        $otherArray['currentYear'] = $otherArray['currentYear']+$medicaldetails[$key][date('Y')];
                                                        $otherArray['previousyear']= $otherArray['previousyear']+$medicaldetails[$key][date('Y',strtotime('-1 year'))];
                                                      @endphp
                                                     @endif
                                             
                                                    @php
                                                        $inCount =$inCount+1;
                                                    @endphp
                                                @endforeach
                                                @if($inCount >5)
                                                <tr>
                                                 <td>Others</td>
                                                 <td> {{  $otherArray['currentYear'] }}</td>
                                                 <td> {{ ($medicaltotal[1] >0) ? round(($otherArray['currentYear']/$medicaltotal[1]) *100 ):0  }} %</td>
                                                 <td>{{ $otherArray['previousyear'] }}</td>
                                                 <td> {{($medicaltotal[2] >0) ? round(($otherArray['previousyear']/$medicaltotal[2]) *100 ):0  }}  %</td>
                                                
                                             </tr>   
                                                @endif
                                                <tr>
                                                 <td>Total</td>
                                                 <td> {{$medicaltotal[1] }}</td>
                                                 <td> 100 %</td>
                                                 <td>{{ $medicaltotal[2] }}</td>
                                                 <td> 100 %</td>
                                                
                                             </tr>   
                                           
                                            
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>

<!--MOTOR-->

<div class='col-6'>
                                <div class="table-responsive">
                                 <table class="table color-table primary-table table-bordered">
                                        <thead>
                                            <tr>
                                                 <th>
                                              Insurer
                                            </th>
                                                 <th>
                                                      GWP MOTOR {{date('Y')}}

                                            </th>
                                                 <th>
                                             Ratio {{date('Y')}}
                                            </th>
                                            
                                            <th>
                                                      GWP MOTOR {{date('Y',strtotime('-1 year'))}}

                                            </th>
                                            <th>
                                             Ratio {{date('Y',strtotime('-1 year'))}}
                                            </th>
                                                
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                             @php
           
                                                $inCount =0;
                                                 $otherArray = array('currentYear'=>0,'previousyear'=>0);
                                            @endphp
                                                                     
                                             @foreach($motordetails  as $key=>$motor)
                                                    @if($inCount <=4)
                                                    <tr>
                                                        <td> {{$key}}</td>
                                                        <td> {{$motordetails[$key][date('Y')]}}</td>
                                                        <td> {{ ($motortotal[1] >0) ? round(($motordetails[$key][date('Y')]/$motortotal[1]) *100 ): 0 }} %</td>
                                                        <td>{{$motordetails[$key][date('Y',strtotime('-1 year'))]}}</td>
                                                        <td>{{ ($motortotal[2] >0) ? round(($motordetails[$key][date('Y',strtotime('-1 year'))]/$motortotal[2]) *100) : 0 }} %</td>

                                                    </tr> 
                                                    @else
                                                     @php
                                                        $otherArray['currentYear'] = $otherArray['currentYear']+$motordetails[$key][date('Y')];
                                                        $otherArray['previousyear']= $otherArray['previousyear']+$motordetails[$key][date('Y',strtotime('-1 year'))];
                                                      @endphp
                                                     @endif
                                             
                                                    @php
                                                        $inCount =$inCount+1;
                                                    @endphp
                                                @endforeach
                                                @if($inCount >5)
                                                <tr>
                                                 <td>Others</td>
                                                 <td> {{  $otherArray['currentYear'] }}</td>
                                                 <td> {{ ($motortotal[1] >0) ? round(($otherArray['currentYear']/$motortotal[1]) *100 ):0  }} %</td>
                                                 <td>{{ $otherArray['previousyear'] }}</td>
                                                 <td> {{ ($motortotal[2] >0) ? round(($otherArray['previousyear']/$motortotal[2]) *100 ) :0 }} %</td>
                                                
                                             </tr>   
                                                @endif
                                                <tr>
                                                 <td>Total</td>
                                                 <td> {{$motortotal[1] }}</td>
                                                 <td> 100 %</td>
                                                 <td>{{ $motortotal[2] }}</td>
                                                 <td> 100 %</td>
                                                
                                             </tr>  
                                        </tbody>
                                    </table>
                                </div>
                            </div>

<!--GENERAL-->
<div class='col-6'>
                                <div class="table-responsive">
                                 <table class="table color-table primary-table table-bordered">
                                        <thead>
                                            <tr>
                                                 <th>
                                              Insurer
                                            </th>
                                                 <th>
                                                      GWP GENERAL {{date('Y')}}

                                            </th>
                                                 <th>
                                             Ratio {{date('Y')}}
                                            </th>
                                            
                                            <th>
                                                      GWP GENERAL {{date('Y',strtotime('-1 year'))}}

                                            </th>
                                            <th>
                                             Ratio {{date('Y',strtotime('-1 year'))}}
                                            </th>
                                                
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                             @php

                                                $inCount =0;
                                                 $otherArray = array('currentYear'=>0,'previousyear'=>0);
                                            @endphp

                           
                                             @foreach($generaldetails  as $key=>$general)
                                                    @if($inCount <=4)
                                                    <tr>
                                                        <td> {{$key}}</td>
                                                        <td> {{  (isset($generaldetails[$key][date('Y')])) ? $generaldetails[$key][date('Y')]:0}}</td>
                                                        <td> 
                                                            @if(isset($generaldetails[$key][date('Y')]) && $generaltotal[1] >0)
                                                                    {{round(($generaldetails[$key][date('Y')]/$generaltotal[1]) *100 )}}
                                                            @else
                                                                0
                                                            @endif
                                                           
                                                            
                                                             %</td>
                                                        <td>{{$generaldetails[$key][date('Y',strtotime('-1 year'))]}}</td>
                                                        <td>{{ ($generaltotal[2] >0) ? round(($generaldetails[$key][date('Y',strtotime('-1 year'))]/$generaltotal[2]) *100) : 0 }} %</td>

                                                    </tr> 
                                                    @else
                                                     @php
                                                        $otherArray['currentYear'] = $otherArray['currentYear']+$generaldetails[$key][date('Y')];
                                                        $otherArray['previousyear']= $otherArray['previousyear']+$generaldetails[$key][date('Y',strtotime('-1 year'))];
                                                      @endphp
                                                     @endif
                                             
                                                    @php
                                                        $inCount =$inCount+1;
                                                    @endphp
                                                @endforeach
                                                @if($inCount >5)
                                                <tr>
                                                 <td>Others</td>
                                                 <td> {{  $otherArray['currentYear'] }}</td>
                                                 <td> {{ ($generaltotal[1] >0) ? round(($otherArray['currentYear']/$generaltotal[1]) *100 ):0  }} %</td>
                                                 <td>{{ $otherArray['previousyear'] }}</td>
                                                 <td> {{ ($generaltotal[2] >0) ? round(($otherArray['currentYear']/$generaltotal[2]) *100 ):0  }} %</td>
                                                
                                             </tr>   
                                                @endif
                                                <tr>
                                                 <td>Total</td>
                                                 <td> {{$generaltotal[1] }}</td>
                                                 <td> 100 %</td>
                                                 <td>{{ $generaltotal[2] }}</td>
                                                 <td> 100 %</td>
                                                
                                             </tr>  
                                        </tbody>
                                    </table>
                                </div>
                            </div>

<!--LIFE-->

<div class='col-6'>
                                <div class="table-responsive">
                                 <table class="table color-table primary-table table-bordered">
                                        <thead>
                                            <tr>
                                                 <th>
                                              Insurer
                                            </th>
                                                 <th>
                                                      GWP LIFE {{date('Y')}}

                                            </th>
                                                 <th>
                                             Ratio {{date('Y')}}
                                            </th>
                                            
                                            <th>
                                                      GWP LIFE {{date('Y',strtotime('-1 year'))}}

                                            </th>
                                            <th>
                                             Ratio {{date('Y',strtotime('-1 year'))}}
                                            </th>
                                                
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                             @php

                                                $inCount =0;
                                                 $otherArray = array('currentYear'=>0,'previousyear'=>0);
                                            @endphp

                           
                                             @foreach($lifedetails  as $key=>$life)
                                                    @if($inCount <=4)
                                                    <tr>
                                                        <td> {{$key}}</td>
                                                        <td> {{  (isset($lifedetails[$key][date('Y')])) ? $lifedetails[$key][date('Y')]:0}}   </td>
                                                        <td> 
                                                                @if(isset($lifedetails[$key][date('Y')]) && $lifetotal[1] >0)
                                                                    {{round(($lifedetails[$key][date('Y')]/$lifetotal[1]) *100 )}}
                                                                @else
                                                                 0
                                                                @endif
                                                            
                                                            
                                                             %</td>
                                                        <td>{{$lifedetails[$key][date('Y',strtotime('-1 year'))]}}</td>
                                                        <td>{{ ($lifetotal[2] >0) ? round(($lifedetails[$key][date('Y',strtotime('-1 year'))]/$lifetotal[2]) *100) : 0 }} %</td>

                                                    </tr> 
                                                    @else
                                                     @php
                                                        $otherArray['currentYear'] = $otherArray['currentYear']+$lifedetails[$key][date('Y')];
                                                        $otherArray['previousyear']= $otherArray['previousyear']+$lifedetails[$key][date('Y',strtotime('-1 year'))];
                                                      @endphp
                                                     @endif
                                             
                                                    @php
                                                        $inCount =$inCount+1;
                                                    @endphp
                                                @endforeach
                                                @if($inCount >5)
                                                <tr>
                                                 <td>Others</td>
                                                 <td> {{  $otherArray['currentYear'] }}</td>
                                                 <td> 
                                                     @if( $lifetotal[1] >0)
                                                                    {{round(($otherArray['currentYear']/$lifetotal[1]) *100 )}}
                                                      @else
                                                     0
                                                     @endif
                                                 <td>{{ $otherArray['previousyear'] }}</td>
                                                 <td> 
                                                     @if( $lifetotal[2] >0)
                                                                    {{round(($otherArray['previousyear']/$lifetotal[2]) *100 )}}
                                                      @else
                                                      0
                                                     @endif
                                                      %</td>
                                                
                                             </tr>   
                                                @endif
                                                <tr>
                                                 <td>Total</td>
                                                 <td> {{$lifetotal[1] }}</td>
                                                 <td> 100 %</td>
                                                 <td>{{ $lifetotal[2] }}</td>
                                                 <td> 100 %</td>
                                                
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
                                                 <th>
                                              Insurer
                                            </th>
                                                 <th>
                                                      GWP ALL LOB {{date('Y')}}

                                            </th>
                                                 <th>
                                             Ratio {{date('Y')}}
                                            </th>
                                            
                                            <th>
                                                      GWP ALL LOB {{date('Y')}}

                                            </th>
                                            <th>
                                             Ratio {{date('Y',strtotime('-1 year'))}}
                                            </th>
                                                
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                             @php

                                                $inCount =0;
                                                 $otherArray = array('currentYear'=>0,'previousyear'=>0);
                                                 
                                            @endphp

                           
                                             @foreach($allinsurerdetails  as $key=>$insurer)
                                                    @if($inCount <=4)
                                                    <tr>
                                                        <td> {{$key}}</td>
                                                        <td> {{  (isset($allinsurerdetails[$key][date('Y')])) ? $allinsurerdetails[$key][date('Y')]:0}}   </td>
                                                        <td> 
                                                                @if(isset($allinsurerdetails[$key][date('Y')]) && $thisyear >0)
                                                                    {{round(($allinsurerdetails[$key][date('Y')]/$thisyear) *100 )}}
                                                                @else
                                                                 0
                                                                @endif
                                                            
                                                            
                                                             %</td>
                                                        <td>{{   (isset($allinsurerdetails[$key][date('Y',strtotime('-1 year'))])) ? $allinsurerdetails[$key][date('Y',strtotime('-1 year'))]:0   }}</td>
                                                        <td>{{ ($previousyear >0 && isset($allinsurerdetails[$key][date('Y',strtotime('-1 year'))]) ) ? round(($allinsurerdetails[$key][date('Y',strtotime('-1 year'))]/$previousyear) *100) : 0 }} %</td>

                                                    </tr> 
                                                    @else
                                                     @php
                                                        $otherArray['currentYear'] =  (isset($allinsurerdetails[$key][date('Y')])) ?    $otherArray['currentYear']+$allinsurerdetails[$key][date('Y')] : $otherArray['currentYear'] ;
                                                        $otherArray['previousyear']= (isset($allinsurerdetails[$key][date('Y',strtotime('-1 year'))])) ? $otherArray['previousyear']+ $allinsurerdetails[$key][date('Y',strtotime('-1 year'))]: $otherArray['previousyear'];
                                                      @endphp
                                                     @endif
                                             
                                                    @php
                                                        $inCount =$inCount+1;
                                                    @endphp
                                                @endforeach
                                                @if($inCount >5)
                                                <tr>
                                                 <td>Others</td>
                                                 <td> {{  $otherArray['currentYear'] }}</td>
                                                 <td> 
                                                     @if( $thisyear >0)
                                                                    {{round(($otherArray['currentYear']/$thisyear) *100 )}}
                                                      @else
                                                     0
                                                     @endif
                                                 <td>{{ $otherArray['previousyear'] }}</td>
                                                 <td> 
                                                     @if( $previousyear >0)
                                                                    {{round(($otherArray['previousyear']/$previousyear) *100 )}}
                                                      @else
                                                      0
                                                     @endif
                                                      %</td>
                                                
                                             </tr>   
                                                @endif
                                                <tr>
                                                 <td>Total</td>
                                                 <td> {{$thisyear }}</td>
                                                 <td> 100 %</td>
                                                 <td>{{ $previousyear }}</td>
                                                 <td> 100 %</td>
                                                
                                             </tr> 
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>

<div class='col-6' >
    
     <canvas class="ct-donute-chart" id="insurer_pie_chart" width="100" height="50"></canvas>
    
</div>

                        </div>



                    </div>
                </div>

            </div>
        </div>


    


<script>
   var totalinsurerdetails = @json($allinsurerdetails);
   var thisyear = {{$currentyear}};
   var thisyeartotal = {{$thisyear}};
   $(function(){
    
    let otherInsurer = [];
    otherInsurer['currentyear'] = 0;
    otherInsurer['previousyear'] = 0;
    var labelArray = [];
    let i=0;
    var percentageArray = [];
    var otheramount = 0;
    $.each(totalinsurerdetails,function(key,value){
        
        if(i>4){
         labelArray[5]= 'Others';
            if (value.hasOwnProperty(thisyear)) {
                otheramount =  otheramount+totalinsurerdetails[key][thisyear];
            } 
         percentageArray[5] = Math.round(parseFloat(otheramount)/thisyeartotal*100); 
        } else {
         labelArray[i]=key; 
         percentageArray[i] = Math.round(parseFloat(value[thisyear])/thisyeartotal*100); 
        }
        
         i++;
        
        
       
    });
    
    
       var insurerpiechart = '';   
        insurerpiechart = new Chart(document.getElementById("insurer_pie_chart"),
        {
            "type":"pie",
            "data":{"labels":labelArray,
           "datasets":[{                
                "label":"Diversification",
                "data":percentageArray,
                "backgroundColor":["#0074D9", "#FF4136", "#2ECC40", "#FF851B", "#7FDBFF", "#B10DC9", "#FFDC00", "#001f3f", "#39CCCC", "#01FF70", "#85144b", "#F012BE", "#3D9970", "#111111", "#AAAAAA"]}
            ]},
        "plugins":[ChartDataLabels],
        "responsive":true
        
        });    
        
        
        
        
        
        
        $(document).off('click', '#filter_insurer_monthly_sla');
         $(document).on('click', '#filter_insurer_monthly_sla', function () {
           var month_1 = $("#dpib_month_insurer").val();
           var month_2 = $("#dpib_month_insurer_1").val();
           var year = $("#dpib_year_insurer").val();
           $(".preloader").show();
           let urlstring = "{!! route('insurerportfolio',['##month1##','##month2##','##year##']) !!}";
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
                       $("#dpib_portfolio_insurer").html(data.content);
                }

            });

        });
        
          $(document).off('click', '#export_insurer_monthly_sla');
            $(document).on('click', '#export_insurer_monthly_sla', function () {

                $("form#insurerportfolioForm").submit();

           });
        
        
        
    });
    
</script>
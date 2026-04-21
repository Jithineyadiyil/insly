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
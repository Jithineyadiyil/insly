        <table>
            <tr>
                <td colspan='5' style="text-align: center">


                </td>
                <td  colspan=4 style="text-align: center">

                    <img src="{{ base_path()."/public/elitedesign/assets/images/fullcolor.png"  }}"  alt="homepage" style='height:60px;width:150px' height='60' width='50' align='center'/>
                </td>
                <td colspan='4' style="text-align: center">


                </td>

            </tr>

            <tr>
                <td colspan='5' style="text-align: center">


                </td>
                <td  colspan=4 style="text-align: left">

                    <span style='font-size:15px;margin-left:10%'><b >Customer Statement</b></span>
                </td>
                <td colspan='4' style="text-align: center">


                </td>

            </tr> 
            <tr>
                <td colspan='13' >


                </td>


            </tr> 

            @if( $formdata['inceptioncheck'] !='')
            <tr>
                <td colspan='5' >


                </td>
                <td  style="text-align: left">
                    @if(isset($formdata['startdate']) && $formdata['startdate'] !='' ) From date: {{ date('d/m/Y',strtotime($formdata['startdate']))}}  @endif

                </td>
                <td colspan='2' style="text-align: left">

                    @if(isset($formdata['enddate']) && $formdata['enddate'] !='' ) To date: {{ date('d/m/Y',strtotime($formdata['enddate']))}}  @endif
                </td>

            </tr> 
            @endif
            @if($formdata['policyId'] > 0 && count($collectionDetails)>0) 
            
            <tr>
                <td >
                    Customer-{{$collectionDetails[0]->customerId}}      

                </td>
                <td  colspan='5' style="text-align: right">

                    {{ Str::upper($collectionDetails[0]->name) }}
                </td>
                <td colspan='3' style="text-align: right">
                    POLICY- {{$collectionDetails[0]->policy_number}}

                </td>


            </tr> 
            
            @elseif( ($formdata['customerId'] > 0  || $formdata['customercode'] > 0) && count($collectionDetails)>0)
            <tr>
                <td >
                    Customer-{{$collectionDetails[0]->customerId}}      

                </td>
                <td  colspan='5' style="text-align: right">

                    {{ Str::upper($collectionDetails[0]->name) }}
                </td>
                <td colspan='3' style="text-align: right">
                  

                </td>


            </tr> 
          
            @endif
            <tr>
                <td colspan='13' >


                </td>


            </tr> 
            <tr>
                <td colspan='13' >


                </td>


            </tr> 


        </table>


        <table >
            <thead>
                <tr style='border:1px solid black;'>

                    <th>Transaction date</th>
                    <th>DOC</th>
                    <th>Source</th>
                    <th>Policy</th>
                    <th>Insurer</th>
                    <th>Client code</th>
                    <th>Client</th>
                    <th>Endorsement no:</th>
                    <th>Description</th>
                    <th>Due date</th>
                    <th>Debit</th>
                    <th>Credit</th>
                    <th>Balance</th>


                </tr>
            </thead>
            <tbody>
                @if(count($collectionDetails)>0) 
                @php
                    $creditSum = 0;
                    $debitSum = 0;
                @endphp
                @foreach($collectionDetails as $result)
                    @php
                            $creditSum = $creditSum+$result->credit_amount+$result->credit_vat_amount;
                            $debitSum = $debitSum+$result->debit_amount+$result->debit_vat_amount;

                            $docstring = 'INV';
                            if($result->entry_type =='3') {
                                $docstring = 'PMT'; 
                            } else  if($result->entry_type =='4') {
                                $docstring = 'OPEN'; 
                            } else if($result->entry_type =='2' && $result->amount_type==2) {
                                $docstring = 'CM'; 
                            }  else if($result->entry_type =='1' && $result->amount_type==1) {
                                 $docstring = 'INS'; 
                             } else {
                                $docstring = 'INV';
                            }
                    @endphp

                <tr>
                    <td>
                        @if($result->entry_type !='4')
                        {{($result->transaction_date !='') ? date('d-m-Y',strtotime($result->transaction_date)) :''}}
                        @endif
                    </td>
                    <td>{{$docstring}}</td>
                    <td>{{$result->account_number}}</td>
                    <td>{{$result->policy_number}}</td>
                    <td>{{$result->insurer_name}}</td>
                    <td>{{$result->customerId}}</td>
                    <td>{{$result->name}}</td>
                    <td>{{  preg_replace("/[^0-9\s]/", "", $result->endorsement_number)}}</td>
                    <td>{{$result->description }}</td>
                    <td>
                        @if($result->entry_type !='4' && $result->entry_type !='3')
                        {{($result->due_date !='') ? date('d-m-Y',strtotime($result->due_date)) :''}}
                        @endif
                    </td>
                    <td>{{number_format(($result->debit_amount+$result->debit_vat_amount), 2, '.', '')}}</td>
                    <td>{{number_format(($result->credit_amount+$result->credit_vat_amount), 2, '.', '') }}</td>
                    <td>{{ number_format($result->Balance, 2, '.', '')  }}</td>



                </tr>
                @if($loop->last)
                <tr>

                    <td colspan="7" style="text-align: right">
                        @if(isset($formdata['inceptioncheck']) && $formdata['inceptioncheck'] !='')
                        @if(isset($formdata['enddate']) && $formdata['enddate'] !=''  )<b> Closing balance as of {{ date('d/m/Y',strtotime($formdata['enddate']))}}</b>   @endif
                        @endif
                    </td>

                    <td colspan="3"></td>


                    <td style='text-align:right'><b>{{number_format($debitSum, 2, '.', '')}}</b></td>
                    <td style='text-align:right'><b>{{number_format($creditSum, 2, '.', '') }}</b></td>
                    <td style='text-align:right'><b> {{ number_format($result->Balance, 2, '.', '')  }}</b></td>  
                </tr>
                @endif
                @endforeach


                @endif

            </tbody>
        </table>

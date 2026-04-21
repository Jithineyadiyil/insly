   <table class="table color-table primary-table color-bordered-table primary-bordered-table">
                                        <thead>
                                            <tr>
                                               <th>LOB</th>
                                                <th>Target</th>
                                                <th>Policy</th>
                                                <th>Endorsement</th>
                                                <th>Total production</th>
                                                <th>Commission</th>                                               
                                                <th>Commission target</th>
                                                <th>Achievement</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($monthDetails as $details)
                                            <tr>
                                                <td>{{$details['Type']}}</td>
                                                <td>{{ number_format($details['target'], 2, '.', ',') }} </td>
                                                <td>{{ number_format($details['policyamount'], 2, '.', ',') }} </td>
                                                <td>{{ number_format($details['endorsementamount'], 2, '.', ',') }} </td>
                                                 <td>{{ number_format($details['endorsementamount']+$details['policyamount'], 2, '.', ',') }} </td>
                                                <td>{{ number_format($details['commissionAmount'], 2, '.', ',') }} </td>
                                                
                                                <td>{{ number_format($details['commission_target'], 2, '.', ',') }} </td>
                                                <td>
                                                    
                                            @php
                                            $percentage =0;
                                            if($details['target'] >0) {
                                                 $percentage = round((($details['policyamount']+$details['endorsementamount'])/$details['target']) *100 );
                                            }
                                            
                                            $intval = intval($percentage);
                                            if($intval >100) {
                                             $intval =100;
                                            }
                                            @endphp
                                            {{number_format($percentage, 2, '.', ',')}}%
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
</table>
                                

<table>
    <thead>

        <tr>
            <th>Policy</th>     
            <th>Start date(mm/dd/YYYY)</th>
            <th>Customer</th>
            <th>Amount</th>
            <th>Bill date(YYYY-mm-dd)</th>
            <th>Description</th>
            <th>Error message</th>

        </tr>

    </thead>
    <tbody>
        @if(count($failedArray)>0)
        @foreach($failedArray as $details)
        <tr>
            <td>{{$details['policy']}}</td>
            <td>
                @if(isset($details['start_dateyyyy_mm_dd']))
                 {{ $details['start_dateyyyy_mm_dd']}}
                @endif



            </td>
            <td>{{$details['customer']}}</td>
            <td>{{$details['amount']}}</td>
            <td>{{ $details['bill_dateyyyy_mm_dd']}}</td>
            <td>{{$details['description']}}</td>
            <td>{{$details['error']}}</td>
        </tr>

        @endforeach

        @endif
    </tbody>



</table>








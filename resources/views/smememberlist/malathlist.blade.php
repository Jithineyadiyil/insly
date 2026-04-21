
<table>
    <thead>

        
    <tr>
        <th style="text-align:center">ID/Iqama/Border</th>
        <th style="text-align:center">Relation</th>
        <th style="text-align:center">Code 1</th>
        <th style="text-align:center">Combined UIDs</th>
        <th style="text-align:center">Class</th>
        <th style="text-align:center">Code 2</th>
        <th style="text-align:center">Mobile Number</th>       
        <th style="text-align:center">Date Of Birth</th>
         <th style="text-align:center">Marital Status</th>
        <th style="text-align:center">Code 3</th>
        <th style="text-align:center">Exception Sponsor</th>
        <th style="text-align:center">Staff Number</th>
        <th style="text-align:center">RISK NO/LOCATION</th>
        
        
        
    </tr>
    
    </thead>
    <tbody>

        @if(count($memberDetails)>0)

            @foreach($memberDetails as $details)
            <tr>
               <td>{{$details["identity"]}}</td>
                <td>{{$details["relation"]}}</td>
                <td>{{$details["code1"]}}</td>
                <td>{{$details["combineduid"]}}</td>
                <td>{{$details["class"]}}</td>
                <td>{{$details["code2"]}}</td>
                <td>{{$details["mobile"]}}</td>
                <td>{{$details["dob"]}}</td>
                <td>{{$details["maritalstatus"]}}</td>
                <td>{{$details["code3"]}}</td>
                <td></td>
                <td></td>
                <td></td>
                         
            </tr>
            
            @endforeach
        @else
        <tr><td colspan="13" style="text-align:center"> No data</td></tr>
        @endif
    </tbody>
    
    
    
</table>









<table>
    <thead>
    
    <tr>
        <th style="text-align:center">SLNO</th>
        <th style="text-align:center">Beneficiary Name</th>
        <th style="text-align:center">Relationship</th>
        <th style="text-align:center">Class</th>
        <th style="text-align:center">DOB</th>
        <th style="text-align:center">Beneficiary Id</th>
        <th style="text-align:center">Sponsor id</th>
        <th style="text-align:center">EmpNo</th>
        <th style="text-align:center">Nationality</th>
        <th style="text-align:center">Location</th>
        <th style="text-align:center"> ContactNo</th>
        <th style="text-align:center"> Email </th>
        <th style="text-align:center"> Height  (cm) </th>
        <th style="text-align:center"> Weight(Kg) </th>
        <th style="text-align:center"> Q1 </th>
        <th style="text-align:center"> Q2 </th>
        <th style="text-align:center"> Q3 </th>
        <th style="text-align:center"> Q4 </th>
        <th style="text-align:center"> Q6 </th>
        <th style="text-align:center"> Q7 </th>
        <th style="text-align:center"> Q8 </th>
        <th style="text-align:center"> Q9 </th>
    
        
        
    </tr>
    
    </thead>
    <tbody>

        @if(count($memberDetails)>0)
        @php
        $i = 1;
        @endphp
            @foreach($memberDetails as $details)
            <tr>
               <td>{{$i}}</td>
                <td>{{$details["name"]}}</td>
                <td>{{$details["relation"]}}</td>
                <td> {{$details["class"]}} </td>
                <td> {{$details["dob"]}} </td>
                <td>{{$details["identity"]}} </td>
                <td>{{$details["sponsorid"]}}</td>
                <td> {{$i}}</td>
                <td> {{$details["nationality"]}}</td>
                <td></td>
                <td>{{$details["mobile"]}}</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
           
                             
            </tr>
             @php
            $i = $i+1;
          @endphp
            @endforeach
        @else
        <tr><td colspan="22" style="text-align:center"> No data</td></tr>
        @endif
    </tbody>
    
    
    
</table>








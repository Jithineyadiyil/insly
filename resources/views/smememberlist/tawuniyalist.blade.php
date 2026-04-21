
<table>
    <thead>
           
        
    <tr>
        <th style="text-align:center">Employee ID</th>
        <th style="text-align:center">Dependent ID</th>
        <th style="text-align:center">Member Name (English)</th>
        <th style="text-align:center">Gregorian Birth Date</th>
        <th style="text-align:center">Member type</th>
        <th style="text-align:center">Gender</th>
        <th style="text-align:center">Class No.</th>
        <th style="text-align:center">Mobile No. (1)</th>
        <th style="text-align:center">Sponser ID</th>
        <th style="text-align:center">Marital status(Saudi EMP &Boarder no(Employee,Dependent)</th>
        <th style="text-align:center"> ELM Relation(Saudi dependent) </th>
        <th style="text-align:center"> ADDITIONAL_NUMBER </th>
        <th style="text-align:center"> BUILDING_NUMBER </th>
        <th style="text-align:center"> DISTRICT </th>
        <th style="text-align:center"> POST_CODE </th>
        <th style="text-align:center"> STREET_NAME </th>
        
        
    </tr>
    
    </thead>
    <tbody>

        @if(count($memberDetails)>0)
            @foreach($memberDetails as $details)
            <tr>
                <td>{{$details["employeeId"]}}</td>
                <td>{{$details["dependentId"]}}</td>
                <td>{{$details["name"]}}</td>
                <td>{{$details["dob"]}}</td>
                <td>{{$details["membertype"]}}</td>
                <td>{{$details["gender"]}}</td>
                <td>{{$details["class"]}}</td>
                <td>{{$details["mobile"]}}</td>
                <td>{{$details["sponsorid"]}}</td>
                <td>{{$details["maritalstatus"]}}</td>
                <td>{{$details["elmrelation"]}}</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                             
            </tr>

            @endforeach
        @else
        <tr><td colspan="16" style="text-align:center"> No data</td></tr>
        @endif
    </tbody>
    
    
    
</table>








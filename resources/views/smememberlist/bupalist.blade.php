
<table>
    <thead>
    <tr>
        <th style="text-align:center">Full Name</th>
        <th style="text-align:center">Gender</th>
        <th style="text-align:center">ID Type</th>
        <th style="text-align:center">ID Number</th>
        <th style="text-align:center">ID Expiry Date</th>
        <th style="text-align:center">Sponsor ID</th>
        <th style="text-align:center">Scheme</th>
        <th style="text-align:center">Birth Date</th>
        <th style="text-align:center">Nationality</th>
        <th style="text-align:center">Marital Status</th>
        <th style="text-align:center"> Relationship </th>
        <th style="text-align:center"> Medical </th>
        <th style="text-align:center"> Declaration Exist </th>
        <th style="text-align:center"> Mobile No </th>
        <th style="text-align:center"> Bank </th>
        <th style="text-align:center"> Bank Account Name </th>
        <th style="text-align:center"> Saudis Only –CCHI City </th>
        <th style="text-align:center"> Saudis Only –Job Code </th>
        <th style="text-align:center"> IsVIP? </th>
        
    </tr>
    
    </thead>
    <tbody>
      
        @if(count($memberDetails)>0)
            @foreach($memberDetails as $details)
            <tr>
                <td>{{$details["Full Name"]}}</td>
                <td>{{$details["Gender"]}}</td>
                <td>{{$details["ID Type"]}}</td>
                <td>{{$details["ID Number"]}}</td>
                <td>{{$details["ID Expiry Date"]}}</td>
                <td>{{$details["Sponsor ID"]}}</td>
                <td>{{$details["Scheme"]}}</td>
                <td>{{$details["Birth Date"]}}</td>
                <td>{{$details["Nationality"]}}</td>
                <td>{{$details["Marital Status"]}}</td>
                <td>{{$details["Relationship"]}}</td>
                <td>{{$details["Medical"]}}</td>
                <td>{{$details["Declaration Exist"]}}</td>
                <td>{{$details["Mobile No"]}}</td>
                <td>{{$details["Bank"]}}</td>
                <td>{{$details["Bank Account Name"]}}</td>
                <td>{{$details["Saudis Only –CCHI City"]}}</td>
                <td>{{$details["Saudis Only –Job Code"]}}</td>
                <td>{{$details["IsVIP"]}}</td>
             
            </tr>

            @endforeach
        @else
        <tr><td colspan="19" style="text-align:center"> No data</td></tr>
        @endif
    </tbody>
    
    
    
</table>








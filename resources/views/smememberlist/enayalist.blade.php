
<table>
    <thead>
       
        
    <tr>
        <th style="text-align:center">SNO</th>
        <th style="text-align:center">NAME</th>
        <th style="text-align:center">RELATION</th>
        <th style="text-align:center">IDENTITY_NO</th>
        <th style="text-align:center">SPONSERID</th>
        <th style="text-align:center">DOB</th>
        <th style="text-align:center">NATIONALITY</th>
        <th style="text-align:center">CATEGORYNAME</th>
        <th style="text-align:center">MARITALSTATUS</th>
        <th style="text-align:center">EMPLOYEENO</th>
        <th style="text-align:center"> MOBILENUMBER</th>
        <th style="text-align:center"> Weight </th>
        <th style="text-align:center"> Height </th>
        <th style="text-align:center"> Q1 </th>
        <th style="text-align:center"> Q2 </th>
        <th style="text-align:center"> Q3 </th>
        <th style="text-align:center"> Q4 </th>
        <th style="text-align:center"> Q5 </th>
        <th style="text-align:center"> Q6 </th>
        <th style="text-align:center"> Q6Date </th>
        <th style="text-align:center"> DeclaredSpecialCase </th>
        <th style="text-align:center"> ProviderName </th>
        <th style="text-align:center"> CRNUMBER </th>
        
        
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
                <td>{{$details["identity"]}}</td>
                <td>{{$details["sponsorid"]}}</td>
                <td>{{$details["dob"]}}</td>
                <td>{{$details["nationality"]}}</td>
                <td>{{$details["class"]}}</td>
                <td>{{$details["maritalstatus"]}}</td>
                <td>{{$i}}</td>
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








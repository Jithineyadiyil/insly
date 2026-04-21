
<table>
    <thead>
    <tr>
        <th colspan="10" style="text-align:center">Aging report</th>      
       
        
    </tr>
    <tr>
      <th >Today date</th>
      <th >{{$duedate}}</th> 
      <th colspan="8" style="text-align:center">Outstanding Amounts</th>  
        
    </tr>
     <tr>
      <th colspan="4"></th>
      <th colspan="6" style="text-align:center"></th>  
        
    </tr>
    <tr>
        <th style="text-align:center">Policy</th>
        <th style="text-align:center">Customer</th>
        <th style="text-align:center">Type</th>
        <th style="text-align:center">Insurer</th>
        <th style="text-align:center">Outstanding amount </th>
        <th style="text-align:center">1-30</th>
        <th style="text-align:center">31-60</th>
        <th style="text-align:center">61-90</th>
        <th style="text-align:center">91-120</th>
        <th style="text-align:center">121-365</th>
        <th style="text-align:center"> >365 </th>
        
    </tr>
    
    </thead>
    <tbody>
        @if(count($ageingDetails)>0)
            @foreach($ageingDetails as $details)
            <tr>
                <td>{{$details->policy_number}}</td>
                <td>{{$details->name}}</td>
                <td>{{$details->policyType}}</td>
                <td>{{$details->insurer_name}}</td>
                <td></td>
                <td>{{$details->days30}}</td>
                <td>{{$details->days60}}</td>
                <td>{{$details->days90}}</td>
                <td>{{$details->days120}}</td>
                <td>{{$details->days365}}</td>
                <td>{{$details->days365plus}}</td>
             
            </tr>

            @endforeach
        @else
        <tr><td colspan="10" style="text-align:center"> No record found</td></tr>
        @endif
    </tbody>
    
    
    
</table>








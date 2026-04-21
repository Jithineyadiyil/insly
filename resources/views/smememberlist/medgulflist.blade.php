
<table>
    <thead>
      
        
    <tr>
        <th style="text-align:center">Ref/ رقم العرض 	</th>
        <th style="text-align:center">Seq/ الرقم التسلسلي	</th>
        <th style="text-align:center">Gender / الجنس  	</th>
        <th style="text-align:center">Relation / صلة القرابة 	</th>
        <th style="text-align:center">DOB - تاريخ الميلاد 	</th>
        <th style="text-align:center">Nationality / الجنسيات 	</th>
        <th style="text-align:center">Class / الفئة 	</th>       
        <th style="text-align:center">RoomType/ نوع الغرفة 	</th>
         <th style="text-align:center">ID</th>
        <th style="text-align:center">ExclMat / استثناء  الحمل والولادة	</th>
        <th style="text-align:center">GroupID / المجموعات 	</th>
        <th style="text-align:center"> Collateral / المعالين </th>
        
        
        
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
                <td>1</td>
                <td>{{$details["gender"]}}</td>
                <td>{{$details["relation"]}}</td>
                <td>{{$details["dob"]}}</td>
                <td>{{$details["nationality"]}}</td>
                <td>{{$details["class"]}}</td>
                <td></td>
                <td>{{$details["identity"]}}</td>
                <td>{{$details["ExclMat"]}}</td>
                <td></td>
                <td></td>
                         
            </tr>
             @php
            $i = $i+1;
          @endphp
            @endforeach
        @else
        <tr><td colspan="12" style="text-align:center"> No data</td></tr>
        @endif
    </tbody>
    
    
    
</table>








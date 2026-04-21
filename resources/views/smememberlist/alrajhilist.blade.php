
<table>
    <thead>
     
    <tr>
        <th style="text-align:center">ID Number  رقم الهوية		</th>
        <th style="text-align:center">Sponsor No.  رقم الكفيل		</th>
        <th style="text-align:center">ID Expiry Date تاريخ إنتهاء الهوية	 	</th>
        <th style="text-align:center">Date of Birth  تاريخ الميلاد	 	</th>
        <th style="text-align:center">Gender  الجنس	 	</th>
         <th style="text-align:center">Relation  العلاقة 	 	</th>
        <th style="text-align:center">Marital Status  الحالة الإجتماعية		 	</th>
        <th style="text-align:center">Class  الفئة	 	</th>       
        <th style="text-align:center">Mobile No. رقم الجوال  	</th>
         
        
        
        
    </tr>
    
    </thead>
    <tbody>

        @if(count($memberDetails)>0)
        @php
        $i = 1;
        @endphp
            @foreach($memberDetails as $details)
            <tr>
               <td>{{$details["identity"]}}</td>
                <td>{{$details["sponsorid"]}}</td>
                <td>{{$details["expiry_date"]}}</td>
                <td>{{$details["dob"]}}</td>
                <td>{{$details["gender"]}}</td>
                <td>{{$details["relation"]}}</td>
                 <td>{{$details["Marital_Status"]}}</td>
                <td>{{$details["class"]}}</td>
                <td>{{$details["mobile"]}}</td>
                   
            </tr>
             @php
            $i = $i+1;
          @endphp
            @endforeach
        @else
        <tr><td colspan="8" style="text-align:center"> No data</td></tr>
        @endif
    </tbody>
    
    
    
</table>








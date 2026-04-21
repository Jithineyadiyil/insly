
 <table>
  
    <tbody >
         @php 
           $classarray = array();
        @endphp
    @foreach($benefitcomparisonArray as $index=>$benefits)
       <tr>

          @foreach($benefits as $sindex => $benefit)
           
           
             @if($index ==0 )
              <td style="color:#fff;background-color: #1D24CA;border: border: 1px solid #fff;text-align:center" ><span>{{ strtoupper($benefit)}}</span></td>
              
             @elseif($sindex ==0 && !in_array($benefits[0],$classarray))
             <td style="color:#fff;background-color: #1D24CA;border: border: 1px solid #fff;text-align:center;font-size: 2.5em;font-weight: 500;" rowspan="{{ count($classbenefits[$benefits[0]][0])}}"><span><b>{{ strtoupper($benefit)}}</b></span></td>
              @elseif($sindex ==1)
             <td style="color:#fff;background-color:#0B60B0;border: border: 1px solid #fff;text-align:center" ><span>{{ strtoupper($benefit)}}</span></td>
              @elseif($sindex ==2)
              <td style="color:#fff;background-color:#0B60B0;border: border: 1px solid #fff;text-align:center" ><span>{{ strtoupper($benefit)}}</span></td>
              @elseif($sindex ==3)
             <td style="color:#fff;background-color:#40A2E3;text-align:center; border: 1px solid #fff;" ><span>{{ strtoupper($benefit)}}</span></td>
              @elseif($sindex >0)
             <td style="border:  1px solid #fff;text-align:center;background-color:#F2F1EB;color:#000" ><span></span></td>
            
             @else
             <td style="text-align:center;border:1px solid #fff;"><span></span></td>
             @endif
             
             
             @php 
          
                if(!in_array($benefits[0],$classarray)) {
                  $classarray[] = $benefits[0]; 
                }
            @endphp
          
          @endforeach
             
        
        </tr>


    @endforeach






    </tbody>
</table>

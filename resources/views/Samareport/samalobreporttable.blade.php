
<table>
    <tr>
        <td colspan='5' style="text-align: center">


        </td>
        <td  colspan=4 style="text-align: center">

            <img src="{{ base_path()."/public/elitedesign/assets/images/fullcolor.png"  }}"  alt="homepage" style='height:60px;width:150px' height='60' width='50' align='center'/>
        </td>
        <td colspan='3' style="text-align: center">


        </td>

    </tr>


</table>



<table >
    <thead>
        <tr style='border:1px solid black;'>

            <th colspan='3' style='text-align:center;direction: rtl'>الإجمالي		</th>
            <th colspan='3' style='text-align:center;direction: rtl'>الوثائق المجددة		</th>
            <th colspan='3' style='text-align:center;direction: rtl'>الوثائق الجديدة		</th>
             <th colspan='3' style='text-align:center;direction: rtl'>فرع التأمين</th>
            


        </tr>
                
    </thead>
    
    <tbody>
        <tr>
            <td style='text-align:center;direction: rtl'>عدد الوثائق</td>
            <td style='text-align:center;direction: rtl'>إجمالي العمولات</td>
            <td style='text-align:center;direction: rtl'>إجمالي الأقساط</td>
            
            <td style='text-align:center;direction: rtl'>عدد الوثائق</td>
            <td style='text-align:center;direction: rtl'>إجمالي العمولات</td>
            <td style='text-align:center;direction: rtl'>إجمالي الأقساط</td>
            
             <td style='text-align:center;direction: rtl'>عدد الوثائق</td>
            <td style='text-align:center;direction: rtl' >إجمالي العمولات</td>
            <td style='text-align:center;direction: rtl'>إجمالي الأقساط</td>
            
        </tr>
          @foreach($collectionDetails as $result)
          <tr>
            
              
            
           
            <td >{{ number_format($result['total_count'], 2, '.', ',')    }}</td>
             <td >{{number_format($result['total_commission'], 2, '.', ',')   }}</td>
            <td >{{ number_format($result['total_amount'], 2, '.', ',')  }}</td>
            <td >{{number_format($result['renewal_count'], 2, '.', ',')    }}</td>
             <td >{{ number_format($result['renewal_commission'], 2, '.', ',')    }}</td>
            <td >{{ number_format($result['renewal_amount'], 2, '.', ',')    }}</td>
             <td >{{ number_format($result['new_count'], 2, '.', ',')   }}</td>
              <td >{{number_format($result['new_commission'], 2, '.', ',')  }}</td>
              <td >{{number_format($result['new_amount'], 2, '.', ',')  }}</td>
              
            <td colspan="3" style='text-align:right;direction: rtl;font-size:15'>{{ htmlentities($result['name_ar'])}} </td>
        </tr>
        @endforeach
<tr>
            
              
            
           
            <td >{{ number_format($grandtotalDetails['total_count'], 2, '.', ',')    }}</td>
             <td >{{number_format($grandtotalDetails['total_commission'], 2, '.', ',')   }}</td>
            <td >{{ number_format($grandtotalDetails['total_amount'], 2, '.', ',')  }}</td>
            <td >{{number_format($grandtotalDetails['renewal_count'], 2, '.', ',')    }}</td>
             <td >{{ number_format($grandtotalDetails['renewal_commission'], 2, '.', ',')    }}</td>
            <td >{{ number_format($grandtotalDetails['renewal_amount'], 2, '.', ',')    }}</td>
             <td >{{ number_format($grandtotalDetails['new_count'], 2, '.', ',')   }}</td>
              <td >{{number_format($grandtotalDetails['new_commission'], 2, '.', ',')  }}</td>
              <td >{{number_format($grandtotalDetails['new_amount'], 2, '.', ',')  }}</td>
              
            <td colspan="3" style='text-align:right;direction: rtl;font-size:15'>الإجمالي	 </td>
        </tr>
    </tbody>
</table>







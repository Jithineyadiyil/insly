<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Ageing report</title> 
    <link type="text/css" href="{{ public_path('css/invoicestyle.css') }}"  rel="stylesheet" media="all"/>
    
    <style>
            @font-face {
            font-family: 'SourceSansPro';
            src: url("{{ asset('fonts/SourceSansPro-Regular.ttf') }}");
        }
        table {
            width: 100% !important;
            margin:10px !important;
            border-collapse: collapse !important;
        }
        
        th, td {
            padding: 5px !important ;
            text-align: left !important;
        }
        
        table th.center{
           text-align:center !important 
        }
        
        body {
           width: 35cm !important; 
        }
        table .outstanding {
                  color: #57B223;
                  font-size: 1.5em;
                  font-weight: normal;  
        }

        table .date {
         font-size: 1.5em;
         color: #57B223;
         font-weight: normal;
       }
       table thead tr:last-child td {
  color: #57B223;
  font-size: 1.4em;
  border-top: 1px solid #57B223; 

}

.ageingreporttable > thead > tr:first-child > th {
    background: #FFF;
}
.ageingreporttable > tbody > tr:first-child > td {
    background: #FFF;
}
table td.headerstyle {
         background:#777;
         font-size:1.3em;
         color:#fff
       }
        .ageingreporttable > tbody > tr:last-child > td {
                background: #FFF;
                color:red;
                font-size: 1.2em;
               font-weight: normal;
        }
  

    </style>
  </head>
  <body>
    <header class="clearfix" >
      <div id="logo">
          <img src="{{ asset('Images/big_logo.jpg') }}" width="300" height="100">
      </div>
 <div id="company" style="margin-right:10px;">
        <h2 class="name" >Diamond Insurance Broker</h2>
        <div >7356 Abdul Aziz Al Uraifi- Ar Rabi,Unit No 1316, Ar Riyadh 13315</div>
        <div >920004778</div>
        <div><a href="mailto:finance@dbroker.com.sa">finance@dbroker.com.sa</a></div>
</div>
    
    </header>
<table class="ageingreporttable">
    <thead>
    <tr>
        <th colspan="11" class="center outstanding" style="font-size:2em !important">Customers Aging report</th>      
       
        
    </tr>
    

    </thead>
    <tbody>
        <tr>
      <td class="date">Today date</td>
      <td class="date">{{$duedate}}</td> 
      <td colspan="3"></td>  
      <td colspan="6" class="outstanding">Outstanding Amounts : SAR  {{ number_format(round(floatval($outstandingamount), 2), 2) }}</td>  
    </tr>
        <tr>
        <td class="headerstyle">Policy</td>
        <td class="headerstyle">Customer</td>
        <td class="headerstyle">Type</td>
        <td class="headerstyle">Insurer</td>
        <td class="headerstyle">Outstanding amount </td>
        <td class="headerstyle">1-30</td>
        <td class="headerstyle">31-60</td>
        <td class="headerstyle">61-90</td>
        <td class="headerstyle">91-120</td>
        <td class="headerstyle">121-365</td>
        <td class="headerstyle"> >365 </td>
        
    </tr>
        
        
        @if(count($ageingDetails)>0)
            @php
                $day30sum = 0;
                $day60sum = 0;
                $day90sum = 0;
                $day120sum = 0;
                $day365sum = 0;
                $day365plussum = 0;
            @endphp
            
            @foreach($ageingDetails as $details)
                @php
                    $day30sum = $day30sum+floatval($details->days30);
                    $day60sum = $day60sum+floatval($details->days60);
                    $day90sum = $day90sum+floatval($details->days90);
                    $day120sum = $day120sum+floatval($details->days120);
                    $day365sum = $day365sum+floatval($details->days365);
                    $day365plussum = $day365plussum+floatval($details->days365plus);
               @endphp
            <tr>
                <td >{{$details->policy_number}}</td>
                <td>{{$details->name}}</td>
                <td>{{$details->policyType}}</td>
                 <td>{{$details->insurer_name}}</td>
                <td>{{ number_format(round(floatval($details->totaloutstanding), 2), 2) }}</td>
                <td>{{ number_format(round(floatval($details->days30), 2), 2)   }}</td>
                <td>{{ number_format(round(floatval($details->days60), 2), 2)  }}</td>
                <td>{{ number_format(round(floatval($details->days90), 2), 2)  }}</td>
                <td>{{ number_format(round(floatval($details->days120), 2), 2) }}</td>
                <td>{{ number_format(round(floatval($details->days365), 2), 2) }}</td>
                <td>{{ number_format(round(floatval($details->days365plus), 2), 2) }}</td>
             
            </tr>

            @endforeach
            <tr>
                <td ></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>{{ number_format(round(floatval($day30sum), 2), 2)   }}</td>
                <td>{{ number_format(round(floatval($day60sum), 2), 2)  }}</td>
                <td>{{ number_format(round(floatval($day90sum), 2), 2)  }}</td>
                <td>{{ number_format(round(floatval($day120sum), 2), 2) }}</td>
                <td>{{ number_format(round(floatval($day365sum), 2), 2) }}</td>
                <td>{{ number_format(round(floatval($day365plussum), 2), 2) }}</td>
             
            </tr>
        @else
        <tr><td colspan="11" style="text-align:center"> No record found</td></tr>
        @endif
    </tbody>
    
   
    
    
    
</table>
      </body>
</html>








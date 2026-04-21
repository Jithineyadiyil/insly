
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Collection report</title> 
    <link type="text/css" href="{{ public_path('css/invoicestyle.css') }}"  rel="stylesheet" media="all"/>
    
    <style>
    @font-face {
        font-family: 'SourceSansPro';
        src: url("{{ asset('fonts/SourceSansPro-Regular.ttf') }}");
    }
        table {
            width: 100% !important;          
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

        .soareporttable > thead > tr:first-child > th {
            background: #FFF;
        }
        .soareporttable > tbody > tr:first-child > td {
            background: #FFF;
        }
        table td.headerstyle {
                 background:#777;
                 font-size:1.3em;
                 color:#fff
               }
               
               .soareporttable > tbody > tr:last-child > td {
                background: #FFF;
                color:red;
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
<table class="soareporttable">
    <thead>
        <tr>
            <th colspan="12" style="text-align:center !important;font-size:2em !important;color:#4287f5"><b>Statement Of Account</b></th>

        </tr>
        <tr>
            <th colspan="13">&nbsp;</th>
        </tr>

        @if($formData['inceptioncheck'] !='')
        <tr>
            <th colspan='3' class="date">
                @if( $formData['startdate'] !='' ) From date: {{ date('d/m/Y',strtotime($formData['startdate']))}}  @endif

            </th>
            <td  colspan='3' style="text-align: left" class="date">
                @if( $formData['enddate'] !='' ) To date: {{ date('d/m/Y',strtotime($formData['enddate']))}}  @endif  

                </th>
            <td colspan='7' style="text-align: left">
                &nbsp;

                </th>

        </tr> 
        @endif

        



        

    </thead>
    <tbody>
       @if( $formData['policyId'] > 0 && count($collectionDetails)>0)
        <tr>
            <td  colspan='3' class="outstanding">
                Customer code:- {{ Str::upper($collectionDetails[0]->customerId) }}

            </td>
            <td   style="text-align: center" colspan="6" class="outstanding">
                {{ Str::upper($collectionDetails[0]->name) }}
            </td>
            <td  colspan='3' style="text-align: center" class="outstanding">
                POLICY- {{$collectionDetails[0]->policy_number}}

            </td>

        </tr> 

        @elseif( ($formData['customerId'] > 0 || $formData['customercode'] > 0) && count($collectionDetails)>0)

        <tr>
            <td  colspan='3' style="text-align: center" class="outstanding">

                Customer code-{{$collectionDetails[0]->customerId}}
            </td>
            <td   style="text-align: center" colspan="6" class="outstanding">
                {{ Str::upper($collectionDetails[0]->name) }}
            </td>
            <td  colspan='3' style="text-align: center">

                &nbsp;
            </td>

        </tr> 


        @endif
        <tr>
            <td colspan="13">&nbsp;</td>
        </tr>
        <tr>
            <td class="headerstyle">Transaction date</td>
            <td class="headerstyle">Type</td>
            <td class="headerstyle">Policy </td>
            <td class="headerstyle">Insurer </td>
            <td class="headerstyle">Client code</td>
            <td class="headerstyle">Client name</td>
            <td class="headerstyle">Endorsement no:</td>
            <td class="headerstyle">Description</td>
            <td class="headerstyle">Due date</td>
            <td class="headerstyle"> Debit </td>
            <td class="headerstyle"> Credit </td>
            <td class="headerstyle"> Balance </td>

        </tr>
        
        
        
        
        @if(count($collectionDetails)>0)

        @php
        $creditSum = 0;
        $debitSum = 0;
        @endphp

        @foreach($collectionDetails as $result)
        @php
        $creditSum = $creditSum+$result->credit_amount+$result->credit_vat_amount;
        $debitSum = $debitSum+$result->debit_amount+$result->debit_vat_amount;

        $docstring = 'INV';
        if($result->entry_type =='3') {
        $docstring = 'PMT'; 
        } else  if($result->entry_type =='4') {
        $docstring = 'OPEN'; 
        } else if($result->entry_type =='2' && $result->amount_type==2) {
        $docstring = 'CM'; 
        } 
        else if($result->entry_type =='1' && $result->amount_type==1) {
        $docstring = 'INS'; 
        } 
        else {
        $docstring = 'INV';
        }



        @endphp

        <tr>
            <td>
                @if($result->entry_type !='4')
                {{($result->transaction_date !='') ? date('d-m-Y',strtotime($result->transaction_date)) :''}}
                @endif
            </td>
            <td>{{$docstring}}</td>
            <td>{{$result->policy_number}}</td>
            <td>{{$result->insurer_name}}</td>
            <td>{{$result->customerId}}</td>
            <td>{{$result->name}}</td>
            <td>{{  preg_replace("/[^0-9\s]/", "", $result->endorsement_number)}}</td>
            <td>{{$result->description }}</td>
            <td style="width:10%">
                @if($result->entry_type !='4' && $result->entry_type !='3')
                {{($result->due_date !='') ? date('d-m-Y',strtotime($result->due_date)) :''}}
                @endif
            </td>
            <td>{{number_format(($result->debit_amount+$result->debit_vat_amount), 2, '.', ',')}}</td>
            <td>{{number_format(($result->credit_amount+$result->credit_vat_amount), 2, '.', ',') }}</td>
            <td>{{ number_format($result->Balance, 2, '.', ',')  }}</td>



        </tr>
        @if($loop->last)
        <tr>

            <td colspan="6" style="text-align: right">
                @if( $formData['inceptioncheck'] !='' && $formData['enddate'] !='')
                <b> Closing balance as of {{ date('d/m/Y',strtotime($formData['enddate']))}}</b>  

                @endif
            </td>

            <td colspan="3"></td>


            <td style='text-align:left'><b>{{number_format($debitSum, 2, '.', ',')}}</b></td>
            <td style='text-align:left'><b>{{number_format($creditSum, 2, '.', ',') }}</b></td>
            <td style='text-align:left'><b>{{ number_format($result->Balance, 2, '.', ',')  }}</b></td>
        </tr>
        @endif

        @endforeach
        @else
        <tr><td colspan="13" style="text-align:center"> No record found</td></tr>
        @endif
    </tbody>
</table>
       </body>
</html>

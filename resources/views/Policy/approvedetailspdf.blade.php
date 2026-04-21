<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <link rel="stylesheet" href="style.css" media="all" />
    <link type="text/css" href="{{ asset('css/invoicestyle.css') }}" type="text/css" rel="stylesheet" media="all"/>
  </head>
  <body>
    <header class="clearfix">
      <div id="logo">
        <img src="{{ asset('Images/big_logo.jpg') }}">
      </div>
 <div id="company" >
<h2 class="name" >Diamond Insurance Broker</h2>
<div >7356 Abdul Aziz Al Uraifi- Ar Rabi,Unit No 1316, Ar Riyadh 13315</div>
<div >920004778</div>
<div><a href="mailto:info@dbroker.com.sa">info@dbroker.com.sa</a></div>
</div>
      </div>
    </header>
    <main style='width:100%;border:1px solid red;'>

      <table border="0" cellspacing="0" cellpadding="3">

        <tbody>
          <tr>          
            <td width="40%">Name</td>
            <td width="3%"> :</td>
            <td width="57%">{{ucfirst($name)}}</td>
          </tr>      
            <tr>          
            <td class="desc">Sum assured (SAR) </td>
            <td>:</td>
            <td>SAR {{number_format($amount, 2, '.', ',')}}  </td>
          </tr> 
            <tr>          
            <td class="desc">Loan tenure</td>
            <td>:</td>
            <td>{{$tenure}} </td>
          </tr>      
            <tr>          
            <td class="desc">DECISION : Life </td>
            <td>:</td>
            <td>Approved at Standard rates. </td>
          </tr> 
            <tr>          
            <td class="desc">Disability</td>
            <td>:</td>
            <td>Approved at Standard rates. </td>
          </tr>      
       
        </tbody>
        <tfoot>
          <tr>
              <td colspan="3"><span style="color:red">* Note: The approval is valid up to 90 days from today, if the loan is not disbursed within the 90 days then a fresh approval will be required</span></td>
            
          </tr>
 
        </tfoot>
      </table>

    </main>

  </body>
</html>

<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <link type="text/css" href="{{ asset('/css/renewpdfstyle.css') }}"  rel="stylesheet" media="all"/>
        <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                <link href="https://fonts.googleapis.com/css2?family=Noto Kufi Arabic:wght@300;400&display=swap" rel="stylesheet">
                    <style>
                        body { font-family:  sans-serif; }
                        .arabic-family{
                            font-family: 'dejavusans', sans-serif;
                            font-size:12px;
                            text-align: right
                        }
                        .dip-pdf-background-header{
                            background-color:#007ea8;
                                                      
                        }
                        .pdf_padding{
                            padding: 10px 0px;
                        }
                        .pdf_margin{
                           margin-right:20px; 
                        }
                    </style>

                    <meta name="viewport" content="width=device-width"/>
                   
                    </head>
                    <body style="width:95%;">
                        <table >
                            <tbody>
                                <tr><td>  </td></tr>
                                <tr><td>  </td></tr>
                                <tr>
                                    <td colspan="2" style="height:100px;width:100%;font-size:12px;" class="dip-pdf-background-header">
                                        <table >
                                            <tbody>
                                                <tr>
                                                    <td><p>Renewal Notice</p></td>
                                                    <td lang="ar" dir="rtl" class="arabic-family"><p style="margin-right:20px;padding-right:20px">&nbsp;&nbsp; {{ __('إشعار تجديـد') }} </p></td>
                                                </tr> 
                                                
                                                 <tr>
                                                    <td><p >Notice for your {{$policydetails->productName}} Policy </p></td>
                                                    <td lang="ar" dir="rtl" class="arabic-family"><p style="margin-right:20px;padding-right:20px">&nbsp;&nbsp;إشعار {{ $policydetails->product_name_ar !='' ? $policydetails->product_name_ar : $policydetails->productName}}  بكم </p></td>
                                                </tr>   
                                                <tr>
                                                    <td><p >No: {{$policydetails->policynumber}}</p></td>
                                                    <td lang="ar" dir="rtl" class="arabic-family"><p style="margin-right:20px;padding-right:20px">&nbsp;&nbsp;رقم: {{$policydetails->policynumber}}</p></td>
                                                </tr>  
                                                <tr>
                                                    <td><p >With: {{$policydetails->insurer_name}}</p></td>
                                                    <td lang="ar" dir="rtl" class="arabic-family"><p style="margin-right:20px;padding-right:20px">&nbsp;&nbsp; مع شركة: {{ $policydetails->insurer_name_ar !='' ? $policydetails->insurer_name_ar : $policydetails->insurer_name}}</p></td>
                                                </tr>  
                                                <tr>
                                                    <td><p>Expiring on Date: {{date('d/m/Y',strtotime($policydetails->expirydate))}}</p></td>
                                                    <td lang="ar" dir="rtl" class="arabic-family">  والتي تنتهي بتاريخ: {{date('d/m/Y',strtotime($policydetails->expirydate))}}</td>
                                                </tr>  
                                                <tr>
                                                    <td><p >Policy holder Name: {{$policydetails->customerName}}</p></td>
                                                    <td lang="ar" dir="rtl" class="arabic-family"><p style="margin-right:20px;">&nbsp;&nbsp;</p></td>
                                                </tr> 
                                                <tr>
                                                    <td> AGENT : B.A</td>
                                                    <td lang="ar" dir="rtl" class="arabic-family" > <span style="padding-left:10px;margin-left:10px;border:1px solid red">AGENT : B.A&nbsp;&nbsp;</span></td>
                                                </tr>  
                                                    
                                                                               
                                           

                                            </tbody>

                                        </table> 


                                    </td>  


                                </tr> 

                                <tr>

                                    <td>

                                        <p class="pdf_padding">We would like to inform you that your above subject policy will expire on midnight on {{date('d/m/Y',strtotime($policydetails->expirydate))}} and cover will cease. In order to provide you with renewal terms, please confirm at the earliest that there have been no significant changes to the material facts on this Policy. If so, we will be pleased to send you the revised quotation along with the insurance company terms and conditions.</p>

                                    </td>

                                    <td class="arabic-family" lang="ar" dir="rtl">
                                        <p class="pdf_padding">نود احاطكم بأن وثيقة التأمين الخاصة بكم كما هو موضح لكم أعلاه سوف تنتهي في منتصف الليل  بتاريخ {{date('d/m/Y',strtotime($policydetails->expirydate))}} وسوف يتوقف التأمين. لنتمكن من تجديد وثيقتكم نرجوا التأكيد في أسرع وقت بأن ليس هناك تغيير في المعلومات الجوهرية للوثيقة. وإن كان هناك اي تغيير يسعدنا ان نرسل لكم عرض سعر التجديد المعدل مع الشروط والاحكام من شركة التأمين الحالية.</p>
                                    </td>

                                </tr>
                                <tr>
                                    <td><p class="pdf_padding">To ensure uninterrupted insurance protection and in order for us to start the renewal process kindly provide us with the enclosed Broker on Record Letter (BOR) signed and stamped on your company letter head.</p></td>  
                                    <td class="arabic-family" lang="ar" dir="rtl"><p class="pdf_padding">وللحرص على إستمرارية التغطية التأمينية والبدء في اجراءات التجديد ، الرجاء تعبئة نموذج التفويض المرفق مع توقيعه وختمه على مطبوعات شركتكم الموقرة و إعادته لنا حتى يتسنى لنا عمل اللازم .</p></td>
                                </tr> 
                                <tr>
                                    <td><p class="pdf_padding">We would be happy to assist, should you require any further clarification on the above matters; please do not hesitate to contact your Account Executive.</p></td>  
                                    <td class="arabic-family" lang="ar" dir="rtl"><p class="pdf_padding">كما نسعد بتقديم أي  مساعدة اذا كان لديكم أي استفسار بما ذكر أعلاه، لذى نرجوا ان لا تترددوا بالإتصال بمسؤول حسابكم.</p>                      </td>
                                </tr> 
                                <tr>
                                    <td><p class="pdf_padding">We take this opportunity to thank you for choosing us for your insurance requirements and look forward to serving you in the future.</p></td>  
                                    <td class="arabic-family" lang="ar" dir="rtl"><p class="pdf_padding">ننتهز هذه الفرصة للتعبير عن شكرنا الجزيل لإختياركم لنا لتلبية احتياجاتكم التأمينية ونتطلع لخدمتكم في المستقبل.</p>                 </td>
                                </tr> 
                                <tr>
                                    <td></td>  
                                    <td></td>
                                </tr> 
                                <tr>
                                    <td>With Warmest Regards</td>  
                                    <td class="arabic-family" lang="ar" dir="rtl">مع خالص التحية والتقدير</td>
                                </tr> 
                            </tbody>
                        </table>
                           
                            <table>
                                <tr>
                                    <td>&nbsp;</td> 
                                    <td>&nbsp;</td>
                                </tr>
                                 <tr>
                                    <td>Bader Saad Alshaya</td>  
                                    <td class="arabic-family" lang="ar" dir="rtl">بدرالشايع</td>
                                </tr> 
                                <tr>
                                    <td>Managing director</td>  
                                    <td class="arabic-family" lang="ar" dir="rtl"> العضو المنتدب  </td>
                                </tr> 
 
                            </tbody>   

                        </table>
                         <table>
                                <tr>
                                    <td><img src="{{ URL::asset('Images/md_sign.png') }}"/></td>  
                                    <td><img src="{{ URL::asset('Images/companyseal.jpg') }}"/></td>
                                    <td class="arabic-family" lang="ar" dir="rtl" style='float:right'><img src="{{ URL::asset('Images/md_sign.png') }}"/></td>
                                </tr> 
                            </table> 


                    </body>
                    </html>
<!doctype html>
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="x-ua-compatible" content="ie=edge">
            <meta charset="utf-8">
                <meta name="viewport" content="width=device-width">
                    <title>Financial Claim Notice</title>

                    <!--[if mso]>
                    <style>
                      .force-font { font-family: Tahoma, Arial, sans-serif !important; }
                    </style>
                    <![endif]-->
                    </head>
                    <body style="Margin:0;padding:0;background:#ffffff;">
                        <center style="width:100%;background:#ffffff;">
                            <!-- Outer spacer -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr><td height="16" style="line-height:16px;font-size:0;">&nbsp;</td></tr>
                            </table>

                            <!-- Main container -->


                            <table role="presentation" cellspacing="0" cellpadding="0" border="0"
                                   width="800"
                                   style="width:900px;max-width:900px;Margin:0 auto;border:1px solid #000000;"
                                   class="force-font">


                                <!-- Header row -->




                                <tr>
                                    <!-- one cell spanning all 3 outer columns -->
                                    <td colspan="3" bgcolor="#03a9f3"
                                        style="background-color:#03a9f3;padding:0;border-bottom:1px solid #000000;">

                                        <!-- nested table for EN / AR titles -->
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <!-- LEFT (EN) -->
                                                <td width="50%" align="left" valign="middle"
                                                    bgcolor="#03a9f3"
                                                    style="background-color:#03a9f3;padding:8px 6px;">
                                                    <p style="Margin:0;font-size:16px;font-weight:bold;color:#ffffff;
                                                       font-family:Arial,Helvetica,sans-serif;">
                                                        Financial Claim Notice
                                                    </p>
                                                </td>

                                                <!-- RIGHT (AR) -->
                                                <td width="50%" dir="rtl" align="right" valign="middle"
                                                    bgcolor="#03a9f3"
                                                    style="background-color:#03a9f3;padding:8px 6px;">
                                                    <p style="Margin:0;font-size:16px;font-weight:bold;color:#ffffff;
                                                       font-family:Arial,Helvetica,sans-serif;">
                                                        إشعار مطالبة مالية
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                    </td>
                                </tr>

                                <!-- Client name / date -->
                                <tr>
                                    <td colspan="3" style="border-bottom:1px solid #000000;padding:10px 8px 8px 8px;font-family:Arial,Helvetica,sans-serif;font-size:11px;line-height:1.6;">
                                        <p style="Margin:0 0 4px 0;">
                                            Client Name:
                                            <span style="display:inline-block;min-width:120px;padding:0 5px;border-bottom:1px solid #000000;">
                                                {{ $client_name }}
                                            </span>
                                        </p>
                                        <p style="Margin:0;">
                                            Date:
                                            <span style="display:inline-block;min-width:120px;padding:0 5px;border-bottom:1px solid #000000;">
                                                {{ date('d.m.Y') }}
                                            </span>
                                        </p>
                                    </td>
                                </tr>

                                <!-- Spacer -->
                                <tr>
                                    <td colspan="3" style="height:10px;font-size:0;line-height:10px;">&nbsp;</td>
                                </tr>

                                <!-- Main paragraphs (EN + AR) -->
                                <tr>
                                    <!-- English -->
                                    <td width="47%" align="left" valign="top" style="padding:0 6px 0 6px;font-family:Arial,Helvetica,sans-serif;font-size:11px;line-height:1.6;">
                                        <p style="Margin:0 0 6px 0;text-align:justify;">
                                            First, we would like to express our sincere appreciation for your trust in us and for choosing
                                            <strong>DIAMOND</strong> as your insurance broker. We truly value your confidence in our services.
                                        </p>
                                        <p style="Margin:0;text-align:justify;">
                                            This letter serves as a financial claim notice for the upcoming installment as per the agreed insurance
                                            policy terms.
                                        </p>
                                    </td>

                                    <!-- Middle spacer -->
                                    <td width="6%" style="font-size:0;line-height:0;">&nbsp;</td>

                                    <!-- Arabic -->
                                    <td width="47%" dir="rtl" align="right" valign="top" style="padding:0 6px 0 6px;font-family:Tahoma,Arial,Helvetica,sans-serif;font-size:11px;line-height:1.8;">
                                        <p style="Margin:0 0 6px 0;text-align:justify;">
                                            أولاً، نود أن نعرب عن خالص تقديرنا لثقتكم بنا ولاختياركم
                                            <strong>DIAMOND</strong> كوسيط تأمين لكم. نحن نثمّن ثقتكم العالية بخدماتنا.
                                        </p>
                                        <p style="Margin:0;text-align:justify;">
                                            يُعد هذا الخطاب إشعارًا ماليًا بالمطالبة الخاصة بالقسط القادم، وذلك وفقًا لشروط وثيقة التأمين
                                            المتفق عليها.
                                        </p>
                                    </td>
                                </tr>

                                <!-- Spacer -->
                                <tr>
                                    <td colspan="3" style="height:10px;font-size:0;line-height:10px;">&nbsp;</td>
                                </tr>

                                <!-- Installment details tables (EN + AR) -->
                                <tr>
                                    <!-- EN details -->
                                    <td width="47%" align="left" valign="top" style="padding:0 6px 0 6px;font-family:Arial,Helvetica,sans-serif;font-size:11px;">
                                        <p style="Margin:0 0 4px 0;font-weight:bold;">Installment Details</p>
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="1" width="100%" style="border-collapse:collapse;border:1px solid #000000;">
                                            <tr>
                                                <td style="width:50%;padding:3px 4px;font-weight:bold;">Policy Type</td>
                                                <td style="width:50%;padding:3px 4px;">
                                                    {{ $policy_type }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;">Policy number</td>
                                                <td style="padding:3px 4px;">{{ $policy_number }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;">Insurance company</td>
                                                <td style="padding:3px 4px;">{{ $insurance_company }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;">Installment Number</td>
                                                <td style="padding:3px 4px;">{{ $installment_number }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;">Installment Date</td>
                                                <td style="padding:3px 4px;">{{ $installment_date }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;">Amount Before VAT</td>
                                                <td style="padding:3px 4px;">{{ $amount_before_vat }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;">VAT Amount</td>
                                                <td style="padding:3px 4px;">{{ $vat_amount }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;">Total Amount Due</td>
                                                <td style="padding:3px 4px;">{{ $total_amount_due }}</td>
                                            </tr>
                                        </table>
                                    </td>

                                    <!-- Middle spacer -->
                                    <td width="6%" style="font-size:0;line-height:0;">&nbsp;</td>

                                    <!-- AR details -->
                                    <td width="47%" dir="rtl" align="right" valign="top" style="padding:0 6px 0 6px;font-family:Tahoma,Arial,Helvetica,sans-serif;font-size:11px;">
                                        <p style="Margin:0 0 4px 0;font-weight:bold;text-align:right;">تفاصيل القسط</p>
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="1" width="100%" style="border-collapse:collapse;border:1px solid #000000;">
                                            <tr>
                                                <td style="width:50%;padding:3px 4px;font-weight:bold;text-align:right;">نوع التأمين</td>
                                                <td style="width:50%;padding:3px 4px;text-align:right;">{{ $policy_type_ar }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;text-align:right;">رقم وثيقة التأمين</td>
                                                <td style="padding:3px 4px;text-align:right;">{{ $policy_number }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;text-align:right;">شركة التأمين</td>
                                                <td style="padding:3px 4px;text-align:right;">{{ $insurance_company_ar }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;text-align:right;">رقم القسط</td>
                                                <td style="padding:3px 4px;text-align:right;">{{ $installment_number }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;text-align:right;">تاريخ القسط</td>
                                                <td style="padding:3px 4px;text-align:right;">{{ $installment_date }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;text-align:right;">المبلغ قبل الضريبة</td>
                                                <td style="padding:3px 4px;text-align:right;">{{ $amount_before_vat }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;text-align:right;">قيمة الضريبة</td>
                                                <td style="padding:3px 4px;text-align:right;">{{ $vat_amount }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:3px 4px;font-weight:bold;text-align:right;">الإجمالي</td>
                                                <td style="padding:3px 4px;text-align:right;">{{ $total_amount_due }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Spacer -->
                                <tr>
                                    <td colspan="3" style="height:10px;font-size:0;line-height:10px;">&nbsp;</td>
                                </tr>

                                <!-- Payment reminder -->
                                <tr>
                                    <!-- EN -->
                                    <td width="48%" align="left" valign="top" style="padding:0 6px 0 6px;font-family:Arial,Helvetica,sans-serif;font-size:11px;line-height:1.6;">
                                        <p style="Margin:0 0 6px 0;text-align:justify;">
                                            Please arrange payment on or before the due date and share the payment copy to ensure continuity of your insurance coverage or avoiding policy service suspension. In case you already paid this installment amount please ignore this email.
                                        </p>
                                    </td>

                                    <!-- Middle spacer (will contain stamp later with rowspan) -->
                                    <td width="4%" rowspan="3" align="center" valign="middle" style="font-size:0;line-height:0;">
                                        <!-- Replace with embedded image if needed:
                                             <img src="{{ $message->embed(public_path('Images/financestamp.png')) }}" width="150" height="150" style="display:block;border:0;outline:0;text-decoration:none;">
                                        -->
                                        <img src="{{ URL::asset('Images/financestamp.png') }}" width="150" height="150" style="display:block;border:0;outline:0;text-decoration:none;">
                                    </td>

                                    <!-- AR -->
                                    <td width="48%" dir="rtl" align="right" valign="top" style="padding:0 6px 0 6px;font-family:Tahoma,Arial,Helvetica,sans-serif;font-size:11px;line-height:1.8;">
                                        <p style="Margin:0 0 6px 0;text-align:justify;">
                                            يرجى القيام بالسداد في أو قبل تاريخ الاستحقاق، ومشاركة نسخة من إيصال الدفع لضمان استمرارية التغطية التأمينية وتفادي أي إيقاف أو تعليق للخدمات.  في حال سداد هذا القسط، رجاء تجاهل هذه الرسالة
                                        </p>
                                    </td>
                                </tr>

                                <!-- Spacer row under stamp -->
                                <tr>
                                    <td width="47%" style="height:10px;font-size:0;line-height:10px;">&nbsp;</td>
                                    <td width="47%" style="height:10px;font-size:0;line-height:10px;">&nbsp;</td>
                                </tr>

                                <!-- Closing + contacts -->
                                <tr>
                                    <!-- EN closing -->
                                    <td width="47%" align="left" valign="top" style="border-top:1px solid #000000;padding:8px 6px 10px 6px;font-family:Arial,Helvetica,sans-serif;font-size:11px;line-height:1.6;">
                                        <p style="Margin:0 0 6px 0;text-align:justify;">
                                            Thank you once again for your continued trust. Should you need any clarification or further assistance,
                                            please feel free to contact us at any time.
                                        </p>
                                        <p style="Margin:0;" >
                                            Email:
                                            <span style="display:inline-block;min-width:120px;padding:0 5px;">Finance@dbroker.com.sa</span><br>
                                                Phone: 8001250008 Ext. 118
                                        </p>
                                    </td>

                                    <!-- AR closing -->
                                    <td width="47%" dir="rtl" align="right" valign="top" style="border-top:1px solid #000000;padding:8px 6px 10px 6px;font-family:Tahoma,Arial,Helvetica,sans-serif;font-size:11px;line-height:1.8;">
                                        <p style="Margin:0 0 6px 0;text-align:justify;">
                                            نشكر لكم مرة أخرى ثقتكم المستمرة. وفي حال احتجتم لأي استفسار أو دعم إضافي، يسعدنا تواصلكم في أي وقت.
                                        </p>
                                        <p style="Margin:0;">
                                            ايميل:
                                            <span style="display:inline-block;min-width:120px;padding:0 5px;" dir="ltr">Finance@dbroker.com.sa</span><br>
                                                رقم هاتف: 8001250008 تحويلة رقم 118
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Outer spacer -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr><td height="16" style="line-height:16px;font-size:0;">&nbsp;</td></tr>
                            </table>
                        </center>
                    </body>
                    </html>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Financial Claim Notice</title>
        <style>
            body {
                font-family: "DejaVu Sans", Arial, Tahoma, sans-serif;
                font-size: 11pt;
                line-height: 1.6;
                margin: 0;
                padding: 2mm;
            }
            .page-wrapper {
                border: 1px solid #000;

            }
            table.layout {
                width: 100%;
                border-collapse: collapse;
                table-layout: fixed;
            }

            table.layout td {
                vertical-align: top;
            }

            td.col-en {
                width: 47%;
                padding-left:1mm;
            }
            td.col-mid {
                width: 2%;
            }
            td.col-ar {
                width: 47%;
                padding-right:1mm;
            }
            td.col-border {
                border-bottom: 1px solid #000;
            }
            td.col-top-border{
                border-top: 1px solid #000;
            }
            .title-en {
                font-size: 16pt;
                font-weight: bold;
                text-align: left;
            }
            .title-ar {
                font-size: 16pt;
                font-weight: bold;
                text-align: right;
            }

            .line-field {
                display: inline-block ;

                min-width: 120px;
                min-height: 12pt;
                padding-left:5px;
                padding-right:5px;
            }

            .para {
                margin-top: 6pt;
                margin-bottom: 6pt;
                text-align: justify;
            }

            .section-title-en {
                font-weight: bold;
                text-decoration: none;
                margin-top: 8pt;
                margin-bottom: 4pt;
            }

            .section-title-ar {
                font-weight: bold;
                text-decoration: none;
                margin-top: 8pt;
                margin-bottom: 4pt;
                text-align: right;
            }

            table.details {

                width: 100%;
                border-collapse: collapse;
                border: 1px solid #000;      /* outer box */
                margin-top: 4pt;
            }

            table.details td {
                padding: 3pt 4pt;
                border: 1px solid #000;
            }

            td.details-label-en {
                width: 50%;
                font-weight: bold;
                text-align: left;
            }
            td.details-value-en {
                width: 50%;
                text-align: left;
            }

            td.details-label-ar {
                width: 50%;
                font-weight: bold;
                text-align: right;
            }
            td.details-value-ar {
                width: 50%;
                text-align: right;
            }

            .contact {
                margin-top: 6pt;
            }
        </style>
    </head>
    <body>
        <div class="page-wrapper">
            <table class="layout" >
                <!-- ROW 0: TITLES -->
                <tr style="background-color: #03a9f3">
                    <td class="col-en">
                        <div class="title-en">Financial Claim Notice</div>
                    </td>
                    <td class="col-mid"></td>
                    <td class="col-ar" dir="rtl">
                        <div class="title-ar">إشعار مطالبة مالية</div>
                    </td>
                </tr>

                <!-- ROW 1: CLIENT NAME / DATE -->
                <tr>
                    <td class="col-en col-border" style="padding-top: 10pt;width:95%" colspan="3" >
                        <div>
                            Client Name :
                            <span class="line-field">{{ $client_name }}</span>
                        </div>
                        <div style="margin-top: 4pt;">
                            Date:
                            <span class="line-field">{{ date('d.m.Y') }}</span>
                        </div>
                    </td>

                </tr>

                <!-- ROW 2: SPACER -->
                <tr>
                    <td class="col-en" style="height: 10pt;"></td>
                    <td class="col-mid"></td>
                    <td class="col-ar" style="height: 10pt;"></td>
                </tr>

                <!-- ROW 3: MAIN PARAGRAPHS + INSTALLMENT DETAILS -->
                <tr>
                    <!-- ENGLISH BLOCK -->
                    <td class="col-en">
                        <div class="para">
                            First, we would like to express our sincere appreciation for your trust in us and for choosing
                            <strong>DIAMOND</strong> as your insurance broker. We truly value your confidence in our services.
                        </div>

                        <div class="para">
                            This letter serves as a financial claim notice for the upcoming installment as per the agreed insurance
                            policy terms.
                        </div>
                    </td>
                    <td class="col-mid"></td>
                    <td class="col-ar" dir="rtl"> <div class="para">
                            أولاً، نود أن نعرب عن خالص تقديرنا لثقتكم بنا ولاختياركم
                            <strong>DIAMOND</strong> كوسيط تأمين لكم. نحن نثمّن ثقتكم العالية بخدماتنا.
                        </div>

                        <div class="para">
                            يُعد هذا الخطاب إشعارًا ماليًا بالمطالبة الخاصة بالقسط القادم، وذلك وفقًا لشروط وثيقة التأمين
                            المتفق عليها.
                        </div></td>
                </tr>
                <tr><td class="col-en">

                        <div class="section-title-en">Installment Details</div>

                        <table class="details" >
                            <tr>
                                <td class="details-label-en">Policy Type</td>
                                <td class="details-value-en">
                                    <span class="line-field">{{ $policy_type }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="details-label-en">Policy number</td>
                                <td class="details-value-en">
                                    <span class="line-field">{{ $policy_number }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="details-label-en">Insurance company</td>
                                <td class="details-value-en">
                                    <span class="line-field">{{ $insurance_company }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="details-label-en">Installment Number</td>
                                <td class="details-value-en">
                                    <span class="line-field">{{ $installment_number }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="details-label-en">Installment Date</td>
                                <td class="details-value-en">
                                    <span class="line-field">{{ $installment_date }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="details-label-en">Amount Before VAT</td>
                                <td class="details-value-en">
                                    <span class="line-field">{{ $amount_before_vat }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="details-label-en">VAT Amount</td>
                                <td class="details-value-en">
                                    <span class="line-field">{{ $vat_amount }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="details-label-en">Total Amount Due</td>
                                <td class="details-value-en">
                                    <span class="line-field">{{ $total_amount_due }}</span>
                                </td>
                            </tr>
                        </table>
                    </td>

                    <!-- MIDDLE COLUMN -->
                    <td class="col-mid"></td>

                    <!-- ARABIC BLOCK -->
                    <td class="col-ar" dir="rtl">


                        <div class="section-title-ar">تفاصيل القسط</div>

                        <table class="details" >
                            <tr>

                                <td class="details-label-ar">نوع التأمين</td>
                                <td class="details-value-ar">
                                    <span class="line-field">{{ $policy_type_ar }}</span>
                                </td>
                            </tr>
                            <tr>

                                <td class="details-label-ar">رقم وثيقة التأمين</td>
                                <td class="details-value-ar">
                                    <span class="line-field">{{ $policy_number }}</span>
                                </td>
                            </tr>
                            <tr>

                                <td class="details-label-ar">شركة التأمين</td>
                                <td class="details-value-ar">
                                    <span class="line-field">{{ $insurance_company_ar }}</span>
                                </td>
                            </tr>
                            <tr>

                                <td class="details-label-ar">رقم القسط</td>
                                <td class="details-value-ar">
                                    <span class="line-field">{{ $installment_number }}</span>
                                </td>
                            </tr>
                            <tr>

                                <td class="details-label-ar">تاريخ القسط</td>
                                <td class="details-value-ar">
                                    <span class="line-field">{{ $installment_date }}</span>
                                </td>
                            </tr>
                            <tr>

                                <td class="details-label-ar">المبلغ قبل الضريبة</td>
                                <td class="details-value-ar">
                                    <span class="line-field">{{ $amount_before_vat }}</span>
                                </td>
                            </tr>
                            <tr>

                                <td class="details-label-ar">قيمة الضريبة</td>
                                <td class="details-value-ar">
                                    <span class="line-field">{{ $vat_amount }}</span>
                                </td>
                            </tr>
                            <tr>

                                <td class="details-label-ar">الإجمالي</td>
                                <td class="details-value-ar">
                                    <span class="line-field">{{ $total_amount_due }}</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <!-- ROW 6: CLOSING + CONTACT -->
                <tr>
                    <!-- ENGLISH -->
                    <td class="col-en col-top-border">
                        <div class="para">
                            Please arrange payment on or before the due date and share the payment copy to ensure continuity of your insurance coverage or avoiding policy service suspension.
                        </div>
                       
                    </td>

                   <td class="col-mid"></td>

                    <!-- ARABIC -->
                    <td class="col-ar col-top-border" dir="rtl">
                        <div class="para">
                           يرجى القيام بالسداد في أو قبل تاريخ الاستحقاق، ومشاركة نسخة من إيصال الدفع لضمان استمرارية التغطية التأمينية وتفادي أي إيقاف أو تعليق للخدمات.
                        </div>
                       
                    </td>
                </tr>
                

                <!-- ROW 4: SPACER -->
                <tr>
                    <td class="col-en" style="height: 10pt;"></td>

                    <!-- STAMP CELL starts here and spans 3 rows (4, 5, 6) -->
                    <td class="col-mid" rowspan="3" style="text-align:center; vertical-align:middle;">
                        <img src="{{ URL::asset('Images/financestamp.png') }}" width="150" height="150"/>
                    </td>

                    <td class="col-ar" style="height: 10pt;"></td>
                </tr>

                <!-- ROW 5: SPACER -->
                <tr>
                    <td class="col-en" style="height: 10pt;"></td>
                    <!-- no middle td here because it's covered by rowspan -->
                    <td class="col-ar" style="height: 10pt;"></td>
                </tr>

                <!-- ROW 6: CLOSING + CONTACT -->
                <tr>
                    <!-- ENGLISH -->
                    <td class="col-en col-top-border">
                        <div class="para">
                            Thank you once again for your continued trust. Should you need any clarification or further assistance,
                            please feel free to contact us at any time.
                        </div>
                        <div class="contact">
                            Email:
                            <span class="line-field">Finance@dbroker.com.sa</span><br>
                            Phone: 8001250008 Ext. 118
                        </div>
                    </td>

                    <!-- no middle td here either; still covered by rowspan -->

                    <!-- ARABIC -->
                    <td class="col-ar col-top-border" dir="rtl">
                        <div class="para">
                            نشكر لكم مرة أخرى ثقتكم المستمرة. وفي حال احتجتم لأي استفسار أو دعم إضافي، يسعدنا تواصلكم في أي وقت.
                        </div>
                        <div class="contact">
                            ايميل:
                            <span class="line-field" dir="ltr">Finance@dbroker.com.sa</span><br>
                            رقم هاتف: 8001250008 تحويلة رقم 118
                        </div>
                    </td>
                </tr>

            </table>
        </div>
    </body>
</html>

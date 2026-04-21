<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                    <title>Responsive Email</title>
                    <style>
                        body {
                            margin: 0;
                            padding: 0;
                            width: 100% !important;
                        }
                        table {
                            border-spacing: 0;
                            border-collapse: collapse;
                        }
                        /*          td {
                                        padding-left: 30px;
                                        padding-right: 20px;
                                    }*/
                        td.normal{
                            /*              padding-top:200px;
                                          padding-left:0px;*/
                        }

                        td.round-button{
                            background-color: #94AFB9;
                            color: #ffffff;
                            padding: 15px 30px;
                            border-radius: 5px;
                            font-size: 16px;
                            font-weight: bold;
                            text-align: center;
                            margin-top:50px
                        }

                        img {
                            display: block;
                            border: 0;
                        }
                        a {
                            text-decoration: none;
                        }
                        .text-design {
                            
                            color:#000;
                            font-size:1rem;

                        }
                        .button{
                            display:block;
                            margin-left:120px;
                        }


                        @media screen and (max-width: 599px) {

                            .mobile-adjust {
                                font-size: 12px;
                                padding: 10px;
                                color:#000;
                                background-color: #94AFB9;
                            }
                            .text-design {
                                
                                color:#000;
                                font-size:1rem;
                            }
                            .button {
                                display:none;
                            }

                            .secondbutton{
                                display:block;
                            }
                            td.normal {
                                padding-top:0;
                            }

                            td.round-button{
                                background-color: #94AFB9;
                                color: #ffffff;
                                padding: 15px 30px;
                                border-radius: 5px;
                                font-size: 14px;
                                font-weight: bold;
                                text-align: center;
                                margin-top:50px
                            }

                        }



                    </style>
                    </head>
                    <body>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f4f4f4;" class="mobile-adjust">
                            <tr>
                                <td align="center">
                                    <!-- Container Table -->
                                    <table role="presentation" width="800" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff;width:100%">
                                        <tr>
                                            <!-- Background Image with VML for Outlook -->
                                            <td align="center" style="background-color: #f4f4f4; height: 600px;">


                                                <!--[if gte mso 9]>
                                                <v:rect xmlns:v="urn:schemas-microsoft-com:vml" fill="true" stroke="false" style="width:800px; height:600px;">
                                                    <v:fill type="frame" src="{{ $message->embed(public_path() . '/Images/email/background.png') }}" color="#ffffff" />
                                                    <v:textbox inset="0,0,0,0" style="position:absolute;">
                                                <![endif]-->


                                                <table role="presentation" width="1000" cellpadding="2" cellspacing="0" border="0" style="background-image:url({{ $message->embed(public_path() . '/Images/email/background.png') }}); background-size: cover; background-repeat: no-repeat; height: 600px;width:auto!important">
                                                    <tr>
                                                        <td align="center" valign="middle" style=" height: 600px;padding-left:10px">
                                                            <div style="margin-top:100px;color:#fff">
                                                                <table role="presentation" width="100%" cellspacing="0" cellpadding="2" >
                                                                    <tr>

                                                                        <td style="width:60%;padding-left:20px">
                                                                            <div class="text-design" >
                                                                                <p>Share your feedback and help us enhance your experience!</p>
                                                                                <p>We invite you to participate in a brief survey.</p>
                                                                                <p>Thank you in advance for your valuable time.</p>
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div class="text-design" style="direction: rtl;padding-right:50px">
                                                                                <p>   شاركنا رأيك وساهم في تطوير تجربتك معنا! ندعوك للمشاركة في استبيان قصير.</p>
                                                                                <p> شكرًا مقدمًا على وقتك الثمين.</p>
                                                                            </div>
                                                                        </td>
                                                                    </tr>

                                                                    <tr>
                                                                        <td colspan="2">&nbsp;</td>
                                                                    </tr>
                                                           

                                                                    <tr>

                                                                        <td class="normal" colspan="2" valign="middle" style="text-align:center">

                                                                            <div class="secondbutton" style="height:300px;">
                                                                                <a href="{{env('SURVEY_URL')}}" class="round-button" style="background-color: #94AFB9; color: #ffffff; padding: 30px 30px; border-radius: 5px;  font-size: 16px; font-weight: bold; text-align: center;margin-top:50px">Click Here - اضغط هنا</a>
                                                                            </div>
                                                                        </td>
                                                                    </tr>



<!--                                            <tr>
    <td align="center" valign="middle" colspan="2">
        <div class="button">
        <a href="#" style="background-color: #94AFB9; color: #ffffff; padding: 15px 30px; border-radius: 5px; font-family: Arial, sans-serif; font-size: 16px; font-weight: bold; text-align: center;margin-top:50px">Click Here - اضغط هنا</a>
        </div>
    </td>
    <td></td>
</tr>-->
                                                                </table>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <!--[if gte mso 9]>
                                                    </v:textbox>
                                                </v:rect>
                                                <![endif]-->


                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </body>
                    </html>

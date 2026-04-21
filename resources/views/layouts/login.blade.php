<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <!-- Tell the browser to be responsive to screen width -->
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">
        <!-- Favicon icon -->
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('Images/icon.png') }}">
        <link rel="shortcut icon" href="{{ asset('Images/icon.png') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('Images/icon.png') }}" type="image/x-icon">
        <title>Diamond broker-Login page</title>

        <!-- page css -->
        <link href="{{ asset('elitedesign/dist/css/pages/login-register-lock.css') }}" rel="stylesheet">
        <!-- Custom CSS -->
        <link href=" {{ asset('elitedesign/dist/css/style.min.css') }}" rel="stylesheet">


        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    </head>

    <body>
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <div class="preloader">
            <div class="loader">
                <div class="loader__figure"></div>
                <p class="loader__label">Diamond broker</p>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Main wrapper - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <section id="wrapper" class="login-register login-sidebar" style="background-image:url('../elitedesign/assets/images/background/login-register.jpg' );">
               @yield('warningmessage')
                    @include('layouts.flash-message')
            <div class="login-box card">
                <div class="card-body">
                    @yield('content')
                </div>
            </div>
        </section>
        <!-- ============================================================== -->
        <!-- End Wrapper -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- All Jquery -->
        <!-- ============================================================== -->
        
        <script src="{{ asset('elitedesign/assets/node_modules/jquery/jquery-3.2.1.min.js') }}"></script>

        <script src="{{ asset('js/global/Underscore.min.js') }}"></script>
        <script src="{{ asset('elitedesign/assets/node_modules/jqueryui/jquery-ui.min.js') }}"></script>


        <!-- Bootstrap popper Core JavaScript -->
        <script src="{{ asset('elitedesign/assets/node_modules/popper/popper.min.js') }}"></script>
        <script src="{{ asset('elitedesign/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
         <script src="{{ asset('js/elitemain2.js') }}"></script>
        <script src="{{ asset('js/locale.js') }}"></script> 
        <script src="{{ asset('js/elitemain.js') }}"></script>
        <script src="{{ asset('js/global/jquery-dateformat.js') }}"></script>

        <!--Custom JavaScript -->
        <script type="text/javascript">
    $(function () {
        $(".preloader").fadeOut();
    });
    $(function () {
        $('[data-toggle="tooltip"]').tooltip()

        $(document).off('click', '#divforgotpassword');
        $(document).on('click', '#divforgotpassword', function () {
            var template = _.template($("#task_notification_template").html());
            var data = {'docType': 0, 'reminderId': 0, 'savedData': {}};
            var dialogElement = $("#db_task_notification_popup");
            var result = template(data);


            $("#db_task_notification_popup").remove();
            $('body').append('<div id="db_task_notification_popup" title="Forgot password" class="col-lg-12" >' + result + '</div>');

            $("#db_task_notification_popup").dialog({
                minWidth: 600,
                modal: true,
                dialogClass: "db_forgot_password_popup",
                buttons: {
                    "Update": {
                        class: "btn waves-effect waves-light btn-rounded btn-success",
                        text: "Send otp",
                        click: function () {
                           
                            
                            
                             DIB.progressDialog(LOCALE.get('dib.common.progress.loading'));
                                
                                 var isValid = true;
         var errorMessage = "";
                var i=0;
                $(".required:visible").each(function(){                
                 if($(this).val()=='' || $(this).val() == null) {
                    isValid = false; 
                    $(this).addClass('form-control-danger');
                    $(this).parent('.element').addClass('has-danger')
                    if( i==0 ) {
                     errorMessage+="<b>The following errors occurred while validating data:"+"</b><br/>";
                     i++;
                    }
                    errorMessage+="<b>"+ $(this).attr('error-message')+"</b><br/>"
                  
                 } else {
                    $(this).removeClass('error'); 
                    $(this).removeClass('form-control-danger');
                    $(this).parent('.element').removeClass('has-danger')
                 }
                });
                

                    if(isValid) {

                       $("form#form_forgot_password").submit();
                    } 
                            
                        }
                    },
                    "cancel": {
                        class: "btn waves-effect waves-light btn-rounded btn-danger",
                        text: "Cancel",
                        click: function () {
                            $(this).dialog("close");
                        }

                    }
                },
                open: function () {
                    $('.modal-backdrop').remove();
                    //FORM.setDatePicker('.datefield');

                }
            });


        });

    });
    // ============================================================== 
    // Login and Recover Password 
    // ============================================================== 
    $('#to-recover').on("click", function () {
        $("#loginform").slideUp();
        $("#recoverform").fadeIn();
    });
        </script>
        <style>
            .db_forgot_password_popup{
              background-color:#03A9F3;   
            }
            
            .db_forgot_password_popup span.ui-dialog-title{
                color:#fff;
                font-size: 25px;
                margin-left: 25px;
            }
            
            .db_forgot_password_popup .ui-dialog-buttonset{
              text-align:right;
              padding-bottom: 10px;
            }
            
            .db_forgot_password_popup button.ui-dialog-titlebar-close{
                display:none
            }
            
            .db_forgot_password_popup #db_task_notification_popup{
                
                margin-top:10px;
            }
        </style>
        
         @yield('customscript')

    </body>

</html>
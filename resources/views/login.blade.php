@extends('layouts.login')

@section('content')
@if ($errormessage = Session::get('error'))
<div class='alert alert-danger alert-block'>
    <button type='button' class='close' data-dismiss='alert'>*</button>
    <strong>{{ $errormessage }}</strong>
</div>
@endif

<form class="form-horizontal form-material text-center" id="userloginform" action="{{ route('checklogin') }}" method="post" >
    @csrf
    <a href="{{ route('login') }}" class="db"><img src="{{ asset('elitedesign/assets/images/graylogo.png') }}" alt="Home" style='height:75px'/></a>
    <div class="form-group m-t-40">
        <div class="col-xs-12">
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Username">

            @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
    </div>
    <div class="form-group">
        <div class="col-xs-12">
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password">

            @error('password')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
    </div>

    <div class="form-group text-center m-t-20">
        <div class="col-xs-12">

            <input type='submit' class='btn btn-info btn-lg btn-block text-uppercase btn-rounded' name='submit' value='{{ __('Login') }}' />
        </div>
    </div>
    
        <div class="form-group row">
        <div class="col-md-12">
            <div class="no-block align-items-center" style="margin-left:60%">
                <div>
                    <a href='#' id='divforgotpassword'> 
                        <span><b>Forgot password ?</b></span>
                    </a>
                </div> 

            </div>   
        </div>
    </div>

    <div class="support-box">
        📧 Need help? For any support, contact
        <a href="mailto:ithelpdesk@dbroker.com.sa">ithelpdesk@dbroker.com.sa</a>
    </div>




</form>

<script id='task_notification_template' type='text/template'>
        
        {{ Form::open(array('route' => array('forgotpassword'), 'name' => 'form_forgot_password','id'=>'form_forgot_password','files'=>'true' )) }}
    <div class="col-lg-12">
        <div class="card">

            <div class="card-body card-block">
                <div class="form-group element">
                    <label for="user_email" class=" form-control-label">Email</label>                                            
                    <input type="text"  name="user_email" value=""  id="user_email" class="form-control required" placeholder="User registered email" required>


                                    </div>



                                    </div>
                                </div>
      </div>
  {{Form::close()}}
			
</script>
                                          <style>

                        .support-box {
                            margin-top: 15px;
                            padding: 12px;
                            border-radius: 10px;
                            background: #f3f9fc;
                            border: 1px solid #d6eaf2;
                            font-size: 13px;
                            color: #333;
                        }

                        .support-box a {
                            color: #007ea8;
                            font-weight: 600;
                            text-decoration: none;
                        }

                        .support-box a:hover {
                            text-decoration: underline;
                        }
        </style>
        @endsection
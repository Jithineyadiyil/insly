@extends('layouts.login')

@section('content')
@if ($errormessage = Session::get('error'))
<div class='alert alert-danger alert-block'>
    <button type='button' class='close' data-dismiss='alert'>*</button>
    <strong>{{ $errormessage }}</strong>
</div>
@endif

<form class="form-horizontal form-material text-center" id="userloginform" action="{{ route('forgot.reset') }}" method="post" >
    @csrf
    <a href="{{ route('login') }}" class="db"><img src="{{ asset('elitedesign/assets/images/graylogo.png') }}" alt="Home" style='height:75px'/></a>
    <div class="form-group m-t-40">
        <div class="col-xs-12">
           
<input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="New Password" required>
            @error('password')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
    </div>
    <div class="form-group">
        <div class="col-xs-12">
            <input id="password" type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" required autocomplete="current-password" placeholder="Confirm Password">

            @error('password_confirmation')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
    </div>

    <div class="form-group text-center m-t-20">
        <div class="col-xs-12">
<button class='btn btn-info btn-lg btn-block text-uppercase btn-rounded' type="submit">{{ __('Reset Password') }}</button>
           
        </div>
    </div>



</form>


        @endsection

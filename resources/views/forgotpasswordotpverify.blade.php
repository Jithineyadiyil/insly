@extends('layouts.login')

@section('content')

@if ($errormessage = Session::get('error'))
<div class='alert alert-danger alert-block'>
    <button type='button' class='close' data-dismiss='alert'>&times;</button>
    <strong>{{ $errormessage }}</strong>
</div>
@endif

<form class="form-horizontal text-center" action="{{ route('forgot.verifyOtp') }}" method="post">
    {{ csrf_field() }}

    <a href="{{ route('login') }}">
        <img src="{{ asset('elitedesign/assets/images/graylogo.png') }}" style="height:75px"/>
    </a>

    <div class="form-group m-t-40">
        <input type="text" name="otp"
               class="form-control {{ $errors->has('otp') ? 'is-invalid' : '' }}"
               placeholder="Enter OTP" required autofocus>

        @if ($errors->has('otp'))
            <span class="text-danger">{{ $errors->first('otp') }}</span>
        @endif

        <!-- TIMER -->
        <div style="margin-top:10px;">
            OTP expires in: <span id="countdown">3:00</span>
        </div>



        <div id="otp-msg" style="margin-top:10px;"></div>
    </div>
<button type="submit" class="btn btn-info btn-block">Verify OTP</button>
    
</form>


@endsection
@section('customscript')

<script>
    var expiryTime = {{ $expires_at }} * 1000;

    function updateTimer() {
        var now = new Date().getTime();
        var distance = expiryTime - now;
        
        if (distance <= 0) {
            $('#countdown').html('<span style="color:red;">Expired</span>');
              return;
        }

        var minutes = Math.floor(distance / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        $('#countdown').text(
            (minutes < 10 ? "0" : "") + minutes + ":" +
            (seconds < 10 ? "0" : "") + seconds
        );
    }

    setInterval(updateTimer, 1000);
    updateTimer();

  
   
</script>

@endsection
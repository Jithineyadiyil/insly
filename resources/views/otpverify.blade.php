@extends('layouts.login')

@section('content')

@if ($errormessage = Session::get('error'))
<div class='alert alert-danger alert-block'>
    <button type='button' class='close' data-dismiss='alert'>&times;</button>
    <strong>{{ $errormessage }}</strong>
</div>
@endif

<form class="form-horizontal text-center" action="{{ route('otp.verify') }}" method="post">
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

        <!-- RESEND -->
        <div style="margin-top:10px;">
            <button type="button" id="resendBtn" class="btn btn-default btn-sm" disabled>
                Resend OTP
            </button>
        </div>

        <div id="otp-msg" style="margin-top:10px;"></div>
    </div>

    <input type="submit" class="btn btn-info btn-block" value="Submit">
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
            $('#resendBtn').prop('disabled', false)
                           .removeClass('btn-default')
                           .addClass('btn-primary');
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

    // RESEND OTP
    $(document).on('click',"#resendBtn",function () {

        $(this).prop('disabled', true);

        $.ajax({
            url: "{{ route('otp.resend') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}" },

            success: function (data) {

                if (data.status === 'success') {

                    $('#otp-msg').text('New OTP sent').css('color', 'green');

                    expiryTime = data.expires_at * 1000;

                    $('#resendBtn')
                        .prop('disabled', true)
                        .removeClass('btn-primary')
                        .addClass('btn-default');

                } else {
                    $('#otp-msg').text(data.message).css('color', 'red');
                }
            },

            error: function () {
                $('#otp-msg').text('Something went wrong').css('color', 'red');
            }
        });

    });
   
</script>

@endsection
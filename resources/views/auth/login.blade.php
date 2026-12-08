@extends('backend.layouts.layout')

@section('content')

@php
    $loginBg = get_setting('admin_login_background');
@endphp

<style>
    .auth-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 16px;
        @if($loginBg)
        background: linear-gradient(135deg, rgba(44,74,124,.92), rgba(31,54,88,.94)), url({{ uploaded_asset($loginBg) }});
        background-size: cover;
        background-position: center;
        @else
        background: linear-gradient(135deg, #2c4a7c 0%, #1f3658 100%);
        @endif
        position: relative;
        overflow: hidden;
    }
    /* Auto-parts decorative shapes */
    .auth-shapes {
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
        overflow: hidden;
    }
    .auth-shapes i {
        position: absolute;
        color: #fff;
        opacity: 0.06;
        line-height: 1;
    }
    .auth-shapes .s1  { top: 7%;   left: 5%;   font-size: 120px; transform: rotate(-12deg); }
    .auth-shapes .s2  { top: 20%;  left: 24%;  font-size: 60px;  transform: rotate(18deg); }
    .auth-shapes .s3  { bottom: 10%; left: 8%;  font-size: 150px; transform: rotate(8deg); }
    .auth-shapes .s4  { top: 12%;  right: 10%; font-size: 90px;  transform: rotate(15deg); }
    .auth-shapes .s5  { bottom: 14%; right: 7%; font-size: 130px; transform: rotate(-10deg); }
    .auth-shapes .s6  { top: 46%;  right: 24%; font-size: 54px;  transform: rotate(-20deg); }
    .auth-shapes .s7  { bottom: 28%; left: 30%; font-size: 70px;  transform: rotate(24deg); }
    .auth-shapes .s8  { top: 58%;  left: 3%;   font-size: 80px;  transform: rotate(-6deg); }
    .auth-shapes .s9  { top: 4%;   left: 42%;  font-size: 50px;  transform: rotate(10deg); }
    .auth-shapes .s10 { top: 34%;  left: 12%;  font-size: 66px;  transform: rotate(-16deg); }
    .auth-shapes .s11 { bottom: 6%;  left: 40%; font-size: 58px;  transform: rotate(20deg); }
    .auth-shapes .s12 { top: 30%;  right: 6%;  font-size: 100px; transform: rotate(-8deg); }
    .auth-shapes .s13 { bottom: 34%; right: 14%; font-size: 64px; transform: rotate(14deg); }
    .auth-shapes .s14 { top: 70%;  right: 30%; font-size: 48px;  transform: rotate(-24deg); }
    .auth-shapes .s15 { bottom: 4%;  right: 34%; font-size: 76px; transform: rotate(6deg); }
    .auth-shapes .s16 { top: 2%;   right: 38%; font-size: 56px;  transform: rotate(-14deg); }
    @media (max-width: 767px){
        .auth-shapes .s2, .auth-shapes .s6, .auth-shapes .s7,
        .auth-shapes .s9, .auth-shapes .s14, .auth-shapes .s16 { display: none; }
    }
    .auth-card {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 450px;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        padding: 40px 38px;
    }
    .auth-card .auth-logo {
        max-height: 90px;
    }
    .auth-card .form-label {
        font-weight: 600;
        font-size: 13px;
        color: #344767;
        margin-bottom: 6px;
    }
    .auth-input-group {
        position: relative;
    }
    .auth-input-group .input-icon {
        position: absolute;
        top: 50%;
        left: 16px;
        transform: translateY(-50%);
        color: #9aa5b8;
        font-size: 18px;
        pointer-events: none;
    }
    .auth-input-group .form-control {
        height: 50px;
        border-radius: 12px;
        border: 1px solid #e3e7ef;
        background: #f7f9fc;
        padding-left: 46px;
        padding-right: 46px;
    }
    .auth-input-group .form-control:focus {
        border-color: #2c4a7c;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(44, 74, 124, 0.12);
    }
    .auth-input-group .toggle-password {
        position: absolute;
        top: 50%;
        right: 14px;
        transform: translateY(-50%);
        color: #9aa5b8;
        font-size: 18px;
        cursor: pointer;
        background: none;
        border: none;
        padding: 0;
    }
    .auth-input-group .toggle-password:hover {
        color: #2c4a7c;
    }
    .auth-card .btn-primary {
        height: 50px;
        border-radius: 12px;
        font-weight: 600;
        letter-spacing: .3px;
    }

     @media (max-width: 530px){
        .auth-card {
            padding: 40px 22px;
        }
    }
</style>

<div class="auth-page">
    <div class="auth-shapes">
        <i class="las la-cog s1"></i>
        <i class="las la-wrench s2"></i>
        <i class="las la-cogs s3"></i>
        <i class="las la-oil-can s4"></i>
        <i class="las la-car s5"></i>
        <i class="las la-screwdriver s6"></i>
        <i class="las la-tools s7"></i>
        <i class="las la-cog s8"></i>
        <i class="las la-car-battery s9"></i>
        <i class="las la-wrench s10"></i>
        <i class="las la-cogs s11"></i>
        <i class="las la-cog s12"></i>
        <i class="las la-oil-can s13"></i>
        <i class="las la-screwdriver s14"></i>
        <i class="las la-car-side s15"></i>
        <i class="las la-tools s16"></i>
    </div>
    <div class="auth-card">
        <div class="text-center mb-4">
            @if(get_setting('system_logo_black') != null)
                <img src="{{ uploaded_asset(get_setting('system_logo_black')) }}" class="auth-logo mb-3">
            @else
                <img src="{{ static_asset('assets/img/logo.png') }}" class="auth-logo mb-3">
            @endif
            <h1 class="h3 text-primary mb-1 font-weight-bold">{{ translate('Welcome back') }} 👋🏻</h1>
            <p class="text-muted mb-0">{{ translate('Login to your') }} {{ env('APP_NAME') }} {{ translate('account.') }}</p>
        </div>

        <form class="pad-hor" method="POST" role="form" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">{{ translate('Email Address') }}</label>
                <div class="auth-input-group">
                    <i class="las la-envelope input-icon"></i>
                    <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required autofocus placeholder="{{ translate('you@example.com') }}">
                </div>
                @if ($errors->has('email'))
                    <span class="text-danger small d-block mt-1">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
            </div>

            <div class="form-group">
                <label class="form-label" for="password">{{ translate('Password') }}</label>
                <div class="auth-input-group">
                    <i class="las la-lock input-icon"></i>
                    <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required placeholder="{{ translate('Enter your password') }}">
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="{{ translate('Show password') }}">
                        <i class="las la-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
                @if ($errors->has('password'))
                    <span class="text-danger small d-block mt-1">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
            </div>

            <div class="d-flex align-items-center justify-content-between mb-4">
                <label class="aiz-checkbox mb-0">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>{{ translate('Remember Me') }}</span>
                    <span class="aiz-square-check"></span>
                </label>
                @if(mail_is_configured())
                    <a href="{{ route('password.request') }}" class="text-primary fs-14">{{translate('Forgot password ?')}}</a>
                @endif
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">
                {{ translate('Login') }}
            </button>
        </form>

        @if (env("DEMO_MODE") == "On")
            <div class="mt-4">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td>admin@example.com</td>
                            <td>123456</td>
                            <td><button class="btn btn-info btn-xs" onclick="autoFill()">{{ translate('Copy') }}</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>


@endsection

@section('script')
    <script type="text/javascript">
        function autoFill(){
            $('#email').val('admin@example.com');
            $('#password').val('123456');
        }

        (function () {
            var toggle = document.getElementById('togglePassword');
            var pwd = document.getElementById('password');
            var icon = document.getElementById('togglePasswordIcon');
            if (toggle && pwd) {
                toggle.addEventListener('click', function () {
                    var isHidden = pwd.getAttribute('type') === 'password';
                    pwd.setAttribute('type', isHidden ? 'text' : 'password');
                    icon.classList.toggle('la-eye');
                    icon.classList.toggle('la-eye-slash');
                });
            }
        })();
    </script>
@endsection

@extends('layouts.auth')

@section('css')
<style>
    body {
        position: relative;
        min-height: 100vh;
        background-image: url('https://images.unsplash.com/photo-1520607162513-77705c0f0d4a');
        background-size: cover;
        background-position: center;
    }

    body::after {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(13, 110, 253, 0.65); /* لون محاسبي */
        z-index: -1;
    }

    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        max-width: 900px;
        width: 100%;
        box-shadow: 0 15px 40px rgba(0,0,0,.15);
    }

    .login-side {
        background: linear-gradient(160deg, #0d6efd, #20c997);
        color: #fff;
        padding: 40px;
    }

    .login-side h2 {
        font-weight: bold;
        margin-bottom: 15px;
    }

    .login-form {
        padding: 40px;
    }

    .form-control {
        border-radius: 8px;
        padding: 10px 12px;
    }

    .btn-primary {
        border-radius: 8px;
        font-weight: bold;
        padding: 10px;
    }

    @media(max-width: 768px){
        .login-side {
            display: none;
        }
    }
</style>
@endsection

@section('content')
<div class="login-wrapper">
    <div class="login-card row g-0">

        {{-- Side Info --}}
        <div class="col-md-5 login-side d-flex flex-column justify-content-center">
            <x-logo-component />
            <h2 class="mt-3">فكرة المحاسبي</h2>
            <p>
                نظام ذكي لإدارة الحسابات، الفواتير، المخازن والتقارير المالية
                باحترافية وسهولة.
            </p>
        </div>

        {{-- Login Form --}}
        <div class="col-md-7 login-form">
            <h4 class="mb-2 fw-bold text-center">تسجيل الدخول</h4>
            <p class="text-muted text-center mb-3">مرحبًا بعودتك 👋</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-2">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror">
                </div>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <div class="mb-2">
                    <label class="form-label">كلمة السر</label>
                    <input type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror">
                </div>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <div class="d-flex justify-content-between align-items-center my-2">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label for="remember" class="form-check-label">تذكرني</label>
                    </div>
                    <a href="{{ route('password.request') }}">نسيت كلمة السر؟</a>
                </div>

                <button class="btn btn-primary w-100 mt-2">
                    تسجيل الدخول
                </button>
            </form>

            <p class="text-center mt-3">
                ليس لديك حساب؟
                <a href="{{ route('register') }}">إنشاء حساب جديد</a>
            </p>
        </div>

    </div>
</div>
@endsection

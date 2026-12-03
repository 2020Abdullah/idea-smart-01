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
            <h4 class="mb-2 fw-bold text-center">إنشاء حساب جديد</h4>
            <p class="text-muted text-center mb-3">مرحبًا بك 👋</p>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-1">
                    <label for="login-name" class="form-label">الإسم</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="login-name" name="name" />
                </div>

                @error('name')
                    <div class="alert alert-danger">
                        <p>{{ @$message }}</p>
                    </div>
                @enderror

                <div class="mb-1">
                    <label for="login-email" class="form-label">البريد الإلكتروني</label>
                    <input type="text" class="form-control @error('email') is-invalid @enderror" id="login-email" name="email" />
                </div>

                @error('email')
                    <div class="alert alert-danger">
                        <p>{{ @$message }}</p>
                    </div>
                @enderror

                <div class="mb-1">
                    <div class="d-flex justify-content-between">
                        <label class="form-label" for="login-password">كلمة السر</label>
                    </div>
                    <div class="input-group input-group-merge form-password-toggle">
                        <input type="password" name="password" class="form-control form-control-merge @error('password') is-invalid @enderror" id="login-password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                        <span class="input-group-text cursor-pointer"><i data-feather="eye"></i></span>
                    </div>
                </div>

                @error('password')
                    <div class="alert alert-danger">
                        <p>{{ @$message }}</p>
                    </div>
                @enderror

                <div class="mb-1">
                    <label class="form-label" for="confim-password">تأكيد كلمة السر</label>
                    <div class="input-group input-group-merge form-password-toggle">
                        <input type="password" name="password_confirmation" class="form-control form-control-merge" id="confim-password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                        <span class="input-group-text cursor-pointer"><i data-feather="eye"></i></span>
                    </div>
                </div>

                @error('password_confirmation')
                    <div class="alert alert-danger">
                        <p>{{ @$message }}</p>
                    </div>
                @enderror

                <button class="btn btn-primary w-100 mt-2">
                    إنشاء حساب جديد
                </button>
            </form>

            <p class="text-center mt-3">
                هل لديك حساب؟
                <a href="{{ route('login') }}">تسجيل الدخول</a>
            </p>
        </div>

    </div>
</div>
@endsection
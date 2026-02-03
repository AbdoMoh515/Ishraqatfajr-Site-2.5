@extends('layouts.Home')

@section('title', 'تسجيل الدخول')

@section('content')
<section class="auth-section d-flex align-items-center justify-content-center py-5" style="min-height: 100vh;">
    <div class="auth-box p-4 shadow rounded bg-white w-100" style="max-width: 450px;">
        <div class="text-center mb-4">
            <img src="{{ asset('logo.png') }}" alt="Logo" width="100" class="mb-3">
            {{-- Reverted to text-dynamic so it changes with the theme --}}
            <h2 class="mb-2 text-dynamic">أهلاً بك 👋</h2> 
            <p class="text-muted">سجل الدخول للوصول إلى الكورسات</p>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="login" class="form-label">الإيميل أو رقم الهاتف</label>
                <input type="text" id="login" name="login" class="form-control"
                    placeholder="أدخل البريد أو الهاتف" required value="{{ old('login') }}">
                @error('login')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">كلمة المرور</label>
                <input type="password" id="password" name="password" class="form-control"
                    placeholder="كلمة المرور" required>
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 text-end">
                <a href="{{ route('password.request') }}" class="text-decoration-none">هل نسيت كلمة المرور؟</a>
            </div>

            <button type="submit" class="btn btn-auth-primary w-100">تسجيل الدخول</button> 

            @if (session('status'))
                <div class="alert alert-success mt-3">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mt-3">{{ session('error') }}</div>
            @endif

            <div class="mt-4 text-center">
                <p class="text-muted">ليس لديك حساب؟ 
                    <a href="{{ route('register') }}" class="text-main-600">سجل الآن</a>
                </p>
            </div>
        </form>
    </div>
</section>

@endsection

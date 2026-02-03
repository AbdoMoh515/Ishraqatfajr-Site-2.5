@extends('layouts.Home')

@section('title', 'استعادة كلمة المرور')

@section('content')
<section class="auth-section d-flex align-items-center justify-content-center py-5" style="min-height: 100vh;">
    <div class="auth-box p-4 shadow rounded bg-white dark-mode-bg w-100" style="max-width: 450px;">
        <div class="text-center mb-4">
            <img src="{{ asset('logo.png') }}" alt="Logo" width="100" class="mb-3">
            <h2 class="mb-2">نسيت كلمة المرور؟</h2>
            <p class="text-muted">أدخل بريدك الإلكتروني لاستعادة كلمة المرور</p>
        </div>

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" id="email" class="form-control" required>
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-main w-100">إرسال رابط الاستعادة</button>

            @if (session('status'))
                <div class="alert alert-success mt-3">{{ session('status') }}</div>
            @endif
        </form>
    </div>
</section>
@endsection

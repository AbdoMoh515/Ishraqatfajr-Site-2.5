@extends('layouts.Home')

@section('title', 'إعادة تعيين كلمة المرور')

@section('content')
<section class="auth-section d-flex align-items-center justify-content-center py-5" style="min-height: 100vh;">
    <div class="auth-box p-4 shadow rounded bg-white dark-mode-bg w-100" style="max-width: 450px;">
        <div class="text-center mb-4">
            <img src="{{ asset('logo.png') }}" alt="Logo" width="100" class="mb-3">
            <h2 class="mb-2">تعيين كلمة مرور جديدة</h2>
        </div>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ request()->route('token') }}">
            <input type="hidden" name="email" value="{{ request()->email }}">

            <div class="mb-3">
                <label for="password" class="form-label">كلمة المرور الجديدة</label>
                <input type="password" name="password" class="form-control" required>
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-main w-100">تحديث كلمة المرور</button>
        </form>
    </div>
</section>
@endsection

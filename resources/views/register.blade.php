@extends('layouts.Home')

@section('content')
<section class="auth-section d-flex align-items-center justify-content-center py-5" style="min-height: 100vh;">
    {{-- Removed dark-mode-bg. auth-box styling is now in home-style.css --}}
    <div class="auth-box p-4 shadow rounded bg-white w-100" style="max-width: 450px;">
        <div class="text-center mb-4">
            <img src="{{ asset('logo.png') }}" alt="Logo" style="width: 120px;" class="img-fluid mb-3">
            {{-- Added text-dynamic to make it change with theme --}}
            <h2 class="text-dynamic">إنشاء حساب جديد</h2>
            {{-- text-muted is already handled in home-style.css --}}
            <p class="text-muted">قم بإنشاء حساب للاستمتاع بالكورسات</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                {{-- Added form-label-dynamic to make label color change with theme --}}
                <label for="name" class="form-label form-label-dynamic">الاسم الكامل</label>
                {{-- Input fields are handled by .auth-section input.form-control in home-style.css --}}
                <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                {{-- text-danger will be handled in home-style.css --}}
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label form-label-dynamic">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="number" class="form-label form-label-dynamic">رقم الهاتف</label>
                <input type="text" name="number" class="form-control" pattern="^01[0-9]{9}$" title="يجب أن يكون 11 رقم ويبدأ بـ 01" required value="{{ old('number') }}">
                @error('number') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Faculty Selection -->
            <div class="form-group mb-3"> {{-- Added mb-3 for consistent spacing --}}
                <label for="faculty_id" class="form-label form-label-dynamic">الكلية</label>
                <select name="faculty_id" id="faculty_id" class="form-control" required>
                    @foreach ($faculties as $faculty)
                    <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                    @endforeach
                </select>
                @error('faculty_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Study Year Selection -->
            <div class="form-group mb-3"> {{-- Added mb-3 for consistent spacing --}}
                <label for="study_year_id" class="form-label form-label-dynamic">السنة الدراسية</label>
                <select name="study_year_id" id="study_year_id" class="form-control" required disabled>
                    <option value="">اختر الكلية أولاً</option>
                </select>
                @error('study_year_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group mb-3">
                <label for="governorate" class="form-label form-label-dynamic">المحافظة</label>
                <select name="governorate" id="governorate" class="form-control" required>
                    <option value="" disabled selected>اختر محافظتك</option>
                    @foreach ($governorates as $governorate)
                        <option value="{{ $governorate }}" {{ old('governorate') == $governorate ? 'selected' : '' }}>
                            {{ $governorate }}
                        </option>
                    @endforeach
                </select>
                @error('governorate') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label form-label-dynamic">كلمة المرور</label>
                <input type="password" name="password" class="form-control" required>
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label form-label-dynamic">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation" class="form-control" required>
                @error('password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Changed button class to btn-auth-primary for consistent styling --}}
            <button type="submit" class="btn btn-auth-primary w-100">إنشاء حساب</button>

            <p class="mt-3 text-center text-muted">
                لديك حساب؟ 
                {{-- Changed text-primary to text-main-600 for consistency with login page --}}
                <a href="{{ route('login') }}" class="text-main-600">سجل الدخول</a>
            </p>
        </form>
    </div>
</section>

{{-- REMOVED THE INLINE STYLE BLOCK FROM HERE --}}

@endsection

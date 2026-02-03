@extends('layouts.Dash')

@section('content')
<div class="card card-dynamic-bg shadow-lg rounded-xl p-6 md:p-8">
    <h4 class="text-dynamic text-2xl font-bold mb-4">تعديل بيانات المستخدم: {{ $user->name }}</h4>

    <form action="{{ route('students.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            {{-- Name --}}
            <div class="col-md-6">
                <label for="name" class="form-label text-dynamic">الاسم الكامل</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>

            {{-- Email --}}
            <div class="col-md-6">
                <label for="email" class="form-label text-dynamic">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>

            {{-- Phone Number --}}
            <div class="col-md-6">
                <label for="number" class="form-label text-dynamic">رقم الهاتف</label>
                <input type="text" id="number" name="number" class="form-control" value="{{ old('number', $user->number) }}" required>
            </div>

            {{-- Role (Type) -- CORRECTED --}}
            <div class="col-md-6">
                <label for="type" class="form-label text-dynamic">الدور (الصلاحية)</label>
                {{-- Changed name="role" to name="type" --}}
                <select name="type" id="type" class="form-select" required>
                    {{-- Changed $user->role to $user->type --}}
                    <option value="user" @selected($user->type == 'user')>طالب</option>
                    <option value="admin" @selected($user->type == 'admin')>أدمن</option>
                    <option value="owner" @selected($user->type == 'owner')>مالك</option>
                </select>
            </div>

            {{-- Faculty --}}
            <div class="col-md-6">
                <label for="faculty_id" class="form-label text-dynamic">الكلية</label>
                <select name="faculty_id" id="faculty_id" class="form-select" required>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}" @selected($user->faculty_id == $faculty->id)>{{ $faculty->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Study Year --}}
            <div class="col-md-6">
                <label for="study_year_id" class="form-label text-dynamic">السنة الدراسية</label>
                <select name="study_year_id" id="study_year_id" class="form-select" required>
                    @foreach($studyYears as $year)
                        <option value="{{ $year->id }}" @selected($user->study_year_id == $year->id)>{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Governorate --}}
            <div class="col-md-12">
                <label for="governorate" class="form-label text-dynamic">المحافظة</label>
                <select name="governorate" id="governorate" class="form-select" required>
                       @foreach($governorates as $governorate)
                            <option value="{{ $governorate }}" @selected($user->governorate == $governorate)>{{ $governorate }}</option>
                        @endforeach
                </select>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection

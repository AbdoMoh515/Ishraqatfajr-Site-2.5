@extends('layouts.Dash')

@section('content')
<div class="row gy-4 justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border border-gray-100">
            <div class="card-body">
                <h4 class="mb-4 text-dynamic text-center">الملف الشخصي</h4>

                <div class="text-center mb-4">
                    <img src="{{ Auth::user()->profile_photo_url ?? 'https://img.freepik.com/free-vector/businessman-character-avatar-isolated_24877-60111.jpg' }}"
                         class="rounded-circle" width="100" height="100" alt="User Image">
                    <h5 class="mt-3 text-dynamic">{{ Auth::user()->name }}</h5>
                    <p class="text-dynamic">{{ Auth::user()->email }}</p>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">الاسم</label>
        <input type="text" class="form-control" name="name" value="{{ Auth::user()->name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">السنة الدراسية</label>
        <select class="form-control" name="study_year_id" required>
            @foreach ($studyYears as $year)
                <option value="{{ $year->id }}" {{ Auth::user()->study_year_id == $year->id ? 'selected' : '' }}>
                    {{ $year->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">المحافظة</label>
        <select class="form-control" name="governorate" required>
            @foreach ($governorates as $governorate)
                <option value="{{ $governorate }}" {{ Auth::user()->governorate == $governorate ? 'selected' : '' }}>
                    {{ $governorate }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">كلمة المرور الجديدة</label>
        <input type="password" class="form-control" name="password">
        <small class="text-muted">اتركه فارغًا إذا لم ترغب في تغيير كلمة المرور</small>
    </div>

    <div class="text-end">
        <button type="submit" class="btn btn-success">حفظ التعديلات</button>
    </div>
</form>

    <label class="form-label">الكلية</label>
    <input type="text" class="form-control" value="{{ Auth::user()->faculty?->name ?? 'غير محددة' }}" readonly>
</div>


                <div class="text-end">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">العودة للوحة التحكم</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

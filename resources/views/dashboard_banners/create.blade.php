@extends('layouts.Dash')
@section('content')

<div class="card card-dynamic-bg shadow-lg rounded-xl p-6 md:p-8 mb-6 mx-auto max-w-2xl">
    <h4 class="text-dynamic text-2xl font-bold mb-4">إضافة بانر جديد</h4>

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="list-unstyled">
                @foreach ($errors->all() as $error)
                    <li class="text-danger">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger text-dynamic mb-4">{{ session('error') }}</div>
    @endif

    <form action="{{ route('owner.dashboard_banners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="image" class="form-label-dynamic mb-2">صورة البانر <span class="text-danger">*</span></label>
            <input type="file" class="form-control" id="image" name="image" required>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label-dynamic mb-2">العنوان (اختياري)</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label-dynamic mb-2">الوصف (اختياري)</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="faculty_id" class="form-label-dynamic mb-2">الكلية (اختياري)</label>
            <select class="form-control" id="faculty_id" name="faculty_id">
                <option value="">اختر كلية (عام)</option>
                @foreach ($faculties as $faculty)
                    <option value="{{ $faculty->id }}" {{ old('faculty_id') == $faculty->id ? 'selected' : '' }}>{{ $faculty->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="study_year_id" class="form-label-dynamic mb-2">السنة الدراسية (اختياري)</label>
            <select class="form-control" id="study_year_id" name="study_year_id">
                <option value="">اختر سنة دراسية (عام)</option>
                @foreach ($studyYears as $studyYear)
                    <option value="{{ $studyYear->id }}" {{ old('study_year_id') == $studyYear->id ? 'selected' : '' }}>{{ $studyYear->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" class="form-check-input" id="is_default" name="is_default" value="1" {{ old('is_default') ? 'checked' : '' }}>
            <label class="form-check-label text-dynamic" for="is_default">تعيين كبانر افتراضي عام (سيتم إلغاء تفعيل أي بانر افتراضي آخر)</label>
        </div>

        <button type="submit" class="btn btn-auth-primary">إضافة البانر</button>
        <a href="{{ route('owner.dashboard_banners.index') }}" class="btn btn-outline-secondary rounded-pill py-2 px-3">إلغاء</a>
    </form>
</div>

@endsection

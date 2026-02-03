@extends('layouts.Dash')

@section('content')
@php
    $courses = auth()->user()->studyYear->courses ?? []; // Passed from AudioController@index
@endphp

{{-- Success/Error Messages --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- 📦 Upload Audio Section --}}
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">رفع ملف صوتي جديد</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('audio.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">الكورس</label>
                    <select id="upload-audio-course" class="form-select" required>
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">العام الدراسي</label>
                    <select id="upload-audio-lesson" class="form-select" required>
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">المادة</label>
                    <select id="upload-audio-module" name="module_id" class="form-select" required>
                        <option value="">اختر المادة</option>
                    </select>
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label">عنوان الملف الصوتي</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label">رابط الملف الصوتي</label>
                    <input type="url" name="audio_link" class="form-control" required>
                    <small class="form-text text-muted">الرجاء تقديم رابط الملف الصوتي الكامل.</small>
                </div>
            </div>
            <button type="submit" class="btn btn-dark mt-4">رفع الملف الصوتي</button>
        </form>
    </div>
</div>

{{-- ✏️ Edit/Delete Section --}}
<div class="card">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0">تعديل أو حذف ملف صوتي موجود</h5>
    </div>
    <div class="card-body">
        <form id="audio-management-form">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">الكورس</label>
                    <select id="edit-audio-course" class="form-select">
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">العام الدراسي</label>
                    <select id="edit-audio-lesson" class="form-select">
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">المادة</label>
                    <select id="edit-audio-module" class="form-select">
                        <option value="">اختر المادة</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">الملف الصوتي</label>
                    <select id="edit-audio" class="form-select">
                        <option value="">اختر الملف الصوتي</option>
                    </select>
                </div>
            </div>

            <div id="audio-actions" class="mt-4" style="display: none;">
                <button type="button" class="btn btn-warning me-2" id="editAudioBtn">تعديل</button>
                <button type="button" class="btn btn-danger" id="deleteAudioBtn">حذف</button>
            </div>
        </form>
    </div>
</div>

{{-- Custom Confirmation Modal for Delete (Shared with files/videos) --}}
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmationModalLabel">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                هل أنت متأكد من حذف هذا العنصر؟ هذه الخطوة لا يمكن التراجع عنها.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">لا، إلغاء</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">نعم، حذف</button>
            </div>
        </div>
    </div>
</div>

@endsection

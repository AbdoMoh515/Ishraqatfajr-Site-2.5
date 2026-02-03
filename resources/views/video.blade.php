@extends('layouts.Dash')

@section('content')
@php
    $courses = auth()->user()->studyYear->courses ?? []; // Passed from VideoController@index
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

{{-- 📦 Upload Video Section --}}
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">رفع فيديو جديد</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('video.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">الكورس</label>
                    <select id="upload-video-course" class="form-select" required>
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">العام الدراسي</label>
                    <select id="upload-video-lesson" class="form-select" required>
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">المادة</label>
                    <select id="upload-video-module" name="module_id" class="form-select" required>
                        <option value="">اختر المادة</option>
                    </select>
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label">عنوان الفيديو</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="col-md-12 mt-3">
                 <label class="form-label">نوع الفيديو</label>
                 <select name="type" class="form-select" required>
                 <option value="our_videos" selected>فيديوهاتنا</option>
                 <option value="lectures_videos">فيديوهات محاضرات</option>
                 <option value="other_videos">فيديوهات خارجية</option>
                 </select>
                </div>
                <div class="col-md-6 mt-3">
                    <label class="form-label">رابط الفيديو في يوتيوب</label>
                    <input type="url" name="video_link" class="form-control" required>
                    <small class="form-text text-muted">الرجاء تقديم رابط الفيديو الكامل في يوتيوب (مثال: https://www.youtube.com/watch?v=dQw4w9WgXcQ).</small>
                </div>
            </div>
            <button type="submit" class="btn btn-dark mt-4">رفع الفيديو</button>
        </form>
    </div>
</div>

{{-- ✏️ Edit/Delete Section --}}
<div class="card">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0">تعديل أو حذف الفيديو</h5>
    </div>
    <div class="card-body">
        <form id="video-management-form">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">الكورس</label>
                    <select id="edit-video-course" class="form-select">
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">العام الدراسي</label>
                    <select id="edit-video-lesson" class="form-select">
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">المادة</label>
                    <select id="edit-video-module" class="form-select">
                        <option value="">اختر المادة</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">الفيديو</label>
                    <select id="edit-video" class="form-select">
                        <option value="">اختر الفيديو</option>
                    </select>
                </div>
            </div>

            <div id="video-actions" class="mt-4" style="display: none;">
                <button type="button" class="btn btn-warning me-2" id="editVideoBtn">تعديل</button>
                <button type="button" class="btn btn-danger" id="deleteVideoBtn">حذف</button>
            </div>
        </form>
    </div>
</div>

{{-- Custom Confirmation Modal for Delete (Shared with files, but can be duplicated if needed for specific messages) --}}
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmationModalLabel">حذف العنصر</h5>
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

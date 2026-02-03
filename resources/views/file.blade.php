@extends('layouts.Dash')

@section('content')
@php
    $courses = auth()->user()->studyYear->courses ?? [];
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

{{-- 📦 Upload File Section --}}
<div class="card mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">رفع ملف جديد</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('file.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">الكورس</label>
                    <select id="upload-course" class="form-select" required>
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">العام الدراسي</label>
                    <select id="upload-lesson" class="form-select" required>
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">المادة</label>
                    <select id="upload-module" name="module_id" class="form-select" required>
                        <option value="">اختر المادة</option>
                    </select>
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label">اسم الملف</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label">الملف</label>
                    <input type="file" name="file_path" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-dark mt-4">رفع ملف جديد</button>
        </form>
    </div>
</div>

{{-- ✏️ Edit/Delete Section --}}
<div class="card">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0">حذف أو تعديل ملف</h5>
    </div>
    <div class="card-body">
        <form id="file-management-form">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">الكورس</label>
                    <select id="edit-course" class="form-select">
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">العام الدراسي</label>
                    <select id="edit-lesson" class="form-select">
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">المادة</label>
                    <select id="edit-module" class="form-select">
                        <option value="">اختر المادة</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">الملف</label>
                    <select id="edit-file" class="form-select">
                        <option value="">اختر الملف</option>
                    </select>
                </div>
            </div>

            <div id="file-actions" class="mt-4" style="display: none;">
                <button type="button" class="btn btn-warning me-2" id="editFileBtn">تعديل</button>
                <button type="button" class="btn btn-danger" id="deleteFileBtn">حذف</button>
            </div>
        </form>
    </div>
</div>

{{-- Custom Confirmation Modal for Delete --}}
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmationModalLabel">حذف الملف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                هل انت متأكد من حذف هذا الملف؟ هذه الخطوة لا يمكن التراجع عنها
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">لا، الغاء</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">نعم، حذف</button>
            </div>
        </div>
    </div>
</div>

@endsection

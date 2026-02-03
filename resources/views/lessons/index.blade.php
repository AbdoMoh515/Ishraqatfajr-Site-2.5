@extends('layouts.Dash')
@section('content')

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

<div class="card mt-5">
    <div class="card-header">إضافة عام دراسي للمحتوى</div>
    <div class="card-body">
        <form action="{{ route('lesson.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">اسم العام الدراسي</label>
                <input type="text" class="form-control" name="name" placeholder="مثال: عام أول للمحتوى" required>
            </div>

            <div class="mb-3">
                <label class="form-label">الكورس</label>
                <select name="course_id" class="form-control" required>
                    <option value="">اختر الكورس</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">إضافة</button>
        </form>
    </div>
</div>

{{-- ✏️ Edit/Delete Section for Lessons --}}
<div class="card mt-5">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0">تعديل أو حذف عام دراسي للمحتوى موجود</h5>
    </div>
    <div class="card-body">
        <form id="lesson-management-form">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">الكورس</label>
                    <select id="edit-lesson-course" class="form-select">
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">العام الدراسي للمحتوى</label>
                    <select id="edit-lesson-select" class="form-select">
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>
            </div>

            <div id="lesson-actions" class="mt-4" style="display: none;">
                <button type="button" class="btn btn-warning me-2" id="editLessonBtn">تعديل</button>
                <button type="button" class="btn btn-danger" id="deleteLessonBtn">حذف</button>
            </div>
        </form>
    </div>
</div>

{{-- Custom Confirmation Modal for Delete (Reusing the existing one) --}}
{{-- Make sure this modal HTML is present in your layouts.Dash or this file --}}
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmationModalLabel">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                هل أنت متأكد أنك تريد حذف هذا العنصر؟ لا يمكن التراجع عن هذا الإجراء.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">لا، إلغاء</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">نعم، حذف</button>
            </div>
        </div>
    </div>
</div>


@endsection

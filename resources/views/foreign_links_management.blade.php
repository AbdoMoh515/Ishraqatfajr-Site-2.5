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

{{-- 🔗 قسم إدارة الروابط الخارجية --}}
<div class="card mt-5 dark:bg-gray-800 dark:text-white">
    <div class="card-header bg-success text-white dark:bg-green-700">
        <h5 class="mb-0">إدارة الروابط الخارجية</h5>
    </div>
    <div class="card-body">
        {{-- نموذج إضافة رابط خارجي جديد --}}
        <h6 class="mb-3 text-dynamic">إضافة رابط خارجي جديد</h6>
        <form id="addForeignLinkForm" action="{{ route('foreign-links.store') }}" method="POST">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">الكورس</label>
                    <select id="add-foreign-link-course" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">العام الدراسي</label>
                    <select id="add-foreign-link-lesson" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">المادة</label>
                    <select id="add-foreign-link-module" name="module_id" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                        <option value="">اختر المادة</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label for="foreign_link_title" class="form-label">عنوان الرابط</label>
                <input type="text" class="form-control dark:bg-gray-700 dark:text-white dark:border-gray-600" id="foreign_link_title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="foreign_link_url" class="form-label">الرابط (URL)</label>
                <input type="url" class="form-control dark:bg-gray-700 dark:text-white dark:border-gray-600" id="foreign_link_url" name="url" required>
            </div>
            <div class="mb-3">
                <label for="foreign_link_description" class="form-label">الوصف (اختياري)</label>
                <textarea class="form-control dark:bg-gray-700 dark:text-white dark:border-gray-600" id="foreign_link_description" name="description" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-success">إضافة الرابط</button>
        </form>

        <hr class="my-4 dark:border-gray-600">

        {{-- نموذج تعديل/حذف رابط خارجي موجود --}}
        <h6 class="mb-3 text-dynamic">تعديل أو حذف رابط خارجي موجود</h6>
        <form id="foreign-link-management-form">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">الكورس</label>
                    <select id="edit-foreign-link-course" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">العام الدراسي</label>
                    <select id="edit-foreign-link-lesson" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">المادة</label>
                    <select id="edit-foreign-link-module" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="">اختر المادة</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الرابط الخارجي</label>
                    <select id="edit-foreign-link-select" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="">اختر الرابط الخارجي</option>
                    </select>
                </div>
            </div>

            <div id="foreign-link-actions" class="mt-4" style="display: none;">
                <button type="button" class="btn btn-warning me-2" id="editForeignLinkBtn">تعديل</button>
                <button type="button" class="btn btn-danger" id="deleteForeignLinkBtn">حذف</button>
            </div>
        </form>
    </div>
</div>

{{-- Custom Confirmation Modal for Delete (Shared) --}}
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

@push('scripts')
{{-- The main.js file now handles all the logic --}}
@endpush


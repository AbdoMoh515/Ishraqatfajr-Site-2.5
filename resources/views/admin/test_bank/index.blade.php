@extends('layouts.Dash')

@section('content')

{{-- 1. BLOCK 1: MANAGE QUESTIONS (Add, Edit, Delete) --}}
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">إدارة الأسئلة (Test Bank Questions)</h5>
    </div>
    <div class="card-body">
        <p>الرجاء اختيار المادة للبدء في إضافة أو تعديل الأسئلة.</p>
        
        {{-- Row 1: Selectors for Questions --}}
        <div id="question-management-block">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">الكلية</label>
                    <select class="form-select" id="q-faculty">
                        <option value="">اختر الكلية</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">السنة الدراسية</label>
                    <select class="form-select" id="q-year" disabled>
                        <option value="">اختر السنة الدراسية</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">الكورس</label>
                    <select class="form-select" id="q-course" disabled>
                        <option value="">اختر الكورس</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">المادة</label>
                    <select class="form-select" id="q-subject" disabled>
                        <option value="">اختر المادة</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Forms that appear when a subject is selected --}}
        <div id="q-management-forms" style="display: none;">
            <hr>
            <h4 id="q-selected-subject-title" class="text-dark mb-3"></h4>

            <!-- Form 1A: Add New Questions -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">إضافة أسئلة جديدة (تلقائي)</h5>
                </div>
                <div class="card-body">
                     <form id="addQuestionsForm">
                        @csrf
                        <input type="hidden" id="add-questions-subject-id" name="test_bank_subject_id" value="">
                        <div class="mb-3">
                            <label class="form-label">الأسئلة (الصق هنا)</label>
                            <textarea class="form-control text-start" rows="15" name="questions_text" placeholder="أضف الأسئلة هنا بنفس التنسيق المعتاد..." spellcheck="false" lang="en" dir="ltr"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success mt-3">إضافة الأسئلة</button>
                        <!-- Progress Bar -->
                        <div class="progress mt-3" id="tb-upload-progress-container" style="display: none; height: 25px;">
                            <div id="tb-upload-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                <span id="tb-upload-progress-text">جاري الرفع... 0%</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Form 1B: Edit/Delete Question -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">تعديل / حذف سؤال</h5>
                </div>
                <div class="card-body">
                    <p>أدخل رقم السؤال (الذي تم تعيينه تلقائياً) للبحث عنه وتعديله أو حذفه.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">أدخل رقم السؤال</label>
                            <input type="number" id="tb-question-number-input" class="form-control" placeholder="مثال: 55">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="button" class="btn btn-warning me-2" id="tb-edit-question-btn">تعديل السؤال</button>
                            <button type="button" class="btn btn-danger" id="tb-delete-question-btn">حذف السؤال</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- 2. BLOCK 2: MANAGE COURSES (Add, Edit, Delete) --}}
<div id="course-management-block" class="card mb-4">
    <div class="card-header bg-light text-dark">
        <h5 class="mb-0">إدارة الكورسات (Courses)</h5>
    </div>
    <div class="card-body">
        
        <!-- Form 2A: Add New Course -->
        <h6 class="text-dark">إضافة كورس جديد</h6>
        <form id="manage-courses-form">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">اختر الكلية</label>
                    <select class="form-select" id="c-add-faculty">
                        <option value="">اختر الكلية</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">اختر السنة الدراسية</label>
                    <select class="form-select" id="c-add-year" disabled>
                        <option value="">اختر السنة</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">اسم الكورس الجديد</label>
                    <input type="text" name="name" class="form-control" placeholder="مثال: كورس الباطنة" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success">إنشاء كورس جديد</button>
        </form>

        <hr class="dark horizontal my-4">

        <!-- Form 2B: Edit/Delete Course -->
        <h6 class="text-dark">تعديل أو حذف كورس موجود</h6>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">اختر الكلية</label>
                <select class="form-select" id="c-edit-faculty">
                    <option value="">اختر الكلية</option>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">اختر السنة</label>
                <select class="form-select" id="c-edit-year" disabled>
                    <option value="">اختر السنة</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">اختر الكورس</label>
                <select class="form-select" id="c-edit-course" disabled>
                    <option value="">اختر الكورس</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end" id="c-edit-actions" style="display:none;">
                <button type="button" class="btn btn-warning me-2" id="c-edit-btn">تعديل</button>
                <button type="button" class="btn btn-danger" id="c-delete-btn">حذف</button>
            </div>
        </div>
    </div>
</div>


{{-- 3. BLOCK 3: MANAGE SUBJECTS (Add, Edit, Delete) --}}
<div id="subject-management-block" class="card mb-4">
    <div class="card-header bg-light text-dark">
        <h5 class="mb-0">إدارة المواد (Subjects)</h5>
    </div>
    <div class="card-body">
        
        <!-- Form 3A: Add New Subject -->
        <h6 class="text-dark">إضافة مادة جديدة</h6>
        <form id="manage-subjects-form">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label">اختر الكلية</label>
                    <select class="form-select" id="s-add-faculty">
                        <option value="">اختر الكلية</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">اختر السنة</label>
                    <select class="form-select" id="s-add-year" disabled>
                        <option value="">اختر السنة</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">اختر الكورس</label>
                    <select class="form-select" id="s-add-course" disabled>
                        <option value="">اختر الكورس</Toption>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">اسم المادة الجديدة</label>
                    <input type="text" name="name" class="form-control" placeholder="مثال: مادة التشريح" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success">إنشاء مادة جديدة</button>
        </form>
        
        <hr class="dark horizontal my-4">

        <!-- Form 3B: Edit/Delete Subject -->
        <h6 class="text-dark">تعديل أو حذف مادة موجودة</h6>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">اختر الكلية</label>
                <select class="form-select" id="s-edit-faculty">
                    <option value="">اختر الكلية</option>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">اختر السنة</label>
                <select class="form-select" id="s-edit-year" disabled>
                    <option value="">اختر السنة</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">اختر الكورس</label>
                <select class="form-select" id="s-edit-course" disabled>
                    <option value="">اختر الكورس</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">اختر المادة</label>
                <select class="form-select" id="s-edit-subject" disabled>
                    <option value="">اختر المادة</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end" id="s-edit-actions" style="display:none;">
                <button type="button" class="btn btn-warning me-2" id="s-edit-btn">تعديل</button>
                <button type="button" class="btn btn-danger" id="s-delete-btn">حذف</button>
            </div>
        </div>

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
                <p id="delete-modal-message">هل أنت متأكد أنك تريد حذف هذا العنصر؟ لا يمكن التراجع عن هذا الإجراء.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">لا، إلغاء</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">نعم، حذف</button>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.Dash')

@section('content')
@php
    $courses = auth()->user()->studyYear->courses ?? []; // Passed from ExamController@index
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

{{-- 🤖 قسم إضافة الأسئلة تلقائياً --}}
<div class="card mb-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">إضافة أسئلة تلقائياً (من نص)</h5>
    </div>
    <div class="card-body">
        <form id="automaticQuestionForm" action="{{ route('exams.storeAutomatic') }}" method="POST">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">الكورس</label>
                    <select id="auto-exam-course" class="form-select" required>
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">العام الدراسي</label>
                    <select id="auto-exam-lesson" class="form-select" required>
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">المادة</label>
                    <select id="auto-exam-module" name="module_id" class="form-select" required>
                        <option value="">اختر المادة</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">الاختبار</label>
                <select name="exam_action" class="form-select" id="auto-exam-selector" required>
                    <option value="">-- اختر خياراً --</option>
                    <option value="new">+ إنشاء اختبار جديد</option>
                </select>
            </div>

            <div class="mb-3" id="auto-new-exam-container" style="display: none;">
                <label class="form-label">اسم الاختبار الجديد</label>
                <input type="text" name="new_exam_name" class="form-control" placeholder="مثال: اختبار المادة الأولى - الفصل الأول">
            </div>

            <div class="mb-3">
                <label class="form-label">الأسئلة (الصق هنا)</label>
                <textarea
                    name="questions_text"
                    class="form-control text-start"
                    rows="10"
                    lang="en"
                    dir="ltr"
                    placeholder="Paste questions here in the following format:
1. What is the capital of France?
a) Berlin
b) Madrid
c) Paris
d) Rome
Answer: c) Paris

2. Which planet is known as the Red Planet?
a) Earth
b) Mars
c) Jupiter
d) Venus
Answer: b) Mars
"></textarea>
                <small class="form-text text-muted">تأكد من التنسيق الصحيح لكل سؤال وإجابته الصحيحة.</small>
            </div>

            <button type="submit" class="btn btn-info">توليد الاختبار</button>
            <div class="progress mt-3" id="upload-progress-container" style="display: none; height: 25px;">
    <div id="upload-progress-bar" 
         class="progress-bar progress-bar-striped progress-bar-animated" 
         role="progressbar" 
         style="width: 0%;" 
         aria-valuenow="0" 
         aria-valuemin="0" 
         aria-valuemax="100">
        <span id="upload-progress-text">جاري الرفع... 0%</span>
    </div>
</div>
        </form>

       <div id="exam-preview-area" class="mt-4" style="display: none;">
            <h5>معاينة الاختبار: <span id="preview-exam-title"></span></h5>
            <div id="preview-questions">
                {{-- Questions and choices will be rendered here by JavaScript --}}
            </div>
            <div class="mt-3">
                <button type="button" class="btn btn-primary me-2" id="editPreviewBtn">تعديل الأسئلة (سينقلك لصفحة التعديل)</button>
                <button type="button" class="btn btn-success" id="confirmSaveExamBtn" onclick="document.getElementById('exam-preview-area').style.display='none'; alert('تم حفظ الاختبار بنجاح!');">تأكيد (تم الحفظ)</button>
            </div>
        </div>


        {{-- Error messages from automatic import --}}
        @if(session('import_errors'))
            <div class="alert alert-danger mt-3">
                <strong>فشل استيراد بعض الأسئلة:</strong>
                <ul>
                    @foreach(session('import_errors') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                @if(session('failed_blocks'))
                <details>
                    <summary>عرض المحتوى الفاشل</summary>
                    <ul>
                        @foreach(session('failed_blocks') as $block)
                            <li><pre>{{ $block }}</pre></li>
                        @endforeach
                    </ul>
                </details>
                @endif
            </div>
        @endif
    </div>
</div>

{{-- 🛠️ إدارة الاختبارات (تحرير/حذف) --}}
<div class="card">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">إدارة الاختبارات</h5>
    </div>
    <div class="card-body">
        <form id="examManagementForm">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">الكورس</label>
                    <select id="edit-exam-course" class="form-select">
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">العام الدراسي</label>
                    <select id="edit-exam-lesson" class="form-select">
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">المادة</label>
                    <select id="edit-exam-module" class="form-select">
                        <option value="">اختر المادة</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">الاختبار</label>
                    <select id="edit-exam-select" class="form-select">
                        <option value="">اختر الاختبار</option>
                    </select>
                </div>
            </div>

            <div id="exam-actions" class="mt-4" style="display: none;">
                <button type="button" class="btn btn-warning me-2" id="editExamBtn">تعديل</button>
                <button type="button" class="btn btn-danger" id="deleteExamBtn">حذف</button>
            </div>
        </form>
    </div>
</div>

{{-- ✍️ قسم إضافة الأسئلة يدوياً --}}
<div class="card mt-5">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">إضافة أسئلة يدوياً (طريقة احتياطية)</h5>
    </div>
    <div class="card-body">
        <form id="manualQuestionForm" action="{{ route('exams.storeManual') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">اسم الاختبار</label>
                <input type="text" name="manual_exam_name" class="form-control" placeholder="مثال: اختبار الوحدة 2">
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">الكورس</label>
                    <select id="manual-exam-course" name="course_id" class="form-select" required>
                        <option value="">اختر الكورس</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">العام الدراسي</label>
                    <select id="manual-exam-lesson" name="lesson_id" class="form-select" required>
                        <option value="">اختر العام الدراسي</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">المادة</label>
                    <select id="manual-exam-module" name="module_id" class="form-select" required>
                        <option value="">اختر المادة</option>
                    </select>
                </div>
            </div>

            <div id="manualQuestionsWrapper">
                <h4>الأسئلة</h4>
            </div>

            <button type="button" id="addManualQuestionBtn" class="btn btn-primary mt-3">إضافة سؤال يدوي</button>
            <button type="submit" class="btn btn-success mt-3" id="submitManualExam">إضافة الاختبار يدوياً</button>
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


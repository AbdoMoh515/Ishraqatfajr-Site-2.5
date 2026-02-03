@extends('layouts.Dash')

@section('content')

<style>
    /* --- DARK MODE FIXES --- */
    
    /* 1. Checkbox & Radio Labels (Practice/Exam) -> White in Dark Mode */
    .form-check .form-check-label { color: inherit; }
    body.dark-mode .form-check-label { color: #fff !important; }
    
    /* 2. Form Labels (Faculty, Course, Year) -> White in Dark Mode */
    body.dark-mode .form-label { color: #fff !important; }

    /* 3. Section Headers (1. Filters, 2. Select Subjects...) -> White in Dark Mode */
    body.dark-mode .text-main-600 { color: #fff !important; }

    /* 4. Main Card Title & Subtitle -> White ALWAYS (because they are on Blue background) */
    .card-header-title { color: #fff !important; }
    
    /* 5. Help Text (Small text) -> Light Gray in Dark Mode */
    body.dark-mode .text-gray-300, 
    body.dark-mode .text-muted { color: #ccc !important; }

    /* 6. Borders -> Visible Gray in Dark Mode */
    body.dark-mode .border-gray-100 { border-color: #444 !important; }
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card rounded-16">
                <!-- Header -->
                <div class="card-header p-4 bg-primary">
                    <div class="text-center">
                        <!-- Forced White Color for Title & Subtitle -->
                        <h3 class="mb-0 card-header-title">إعداد الاختبار (Test Setup)</h3>
                        <p class="card-header-title text-sm mb-0" style="opacity: 0.9;">اختر المواد وعدد الأسئلة لتبدأ التدريب</p>
                    </div>
                </div>
                
                <!-- Body -->
                <div class="card-body p-4"> 
                    <form action="{{ route('student.test_bank.start') }}" method="POST" id="quizSetupForm">
                        @csrf
                        
                        <!-- Step 1: Filters -->
                        <h5 class="text-main-600 mb-3">1. تصفية المواد</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">الكلية</label>
                                <div class="select-has-icon">
                                    <select class="form-control form-select" id="st-faculty">
                                        <option value="">اختر الكلية</option>
                                        @foreach($faculties as $faculty)
                                            <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">السنة الدراسية</label>
                                <div class="select-has-icon">
                                    <select class="form-control form-select" id="st-year" disabled>
                                        <option value="">اختر الكلية أولاً</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">الكورس</label>
                                <div class="select-has-icon">
                                    <select class="form-control form-select" id="st-course" disabled>
                                        <option value="">اختر السنة أولاً</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 border-gray-100">

                        <!-- Step 2: Subject Selection -->
                        <h5 class="text-main-600 mb-3">2. اختر المواد (مادة واحدة على الأقل)</h5>
                        <div class="p-3 border border-gray-100 rounded-8" id="st-subjects-container" style="min-height: 100px; max-height: 300px; overflow-y: auto;">
                            <p class="text-center text-gray-300 mt-3" id="st-subjects-placeholder">الرجاء اختيار الكورس لإظهار المواد</p>
                            <!-- Checkboxes will be injected here via JS -->
                        </div>

                        <hr class="my-4 border-gray-100">

                        <!-- Step 3: Quiz Settings -->
                        <h5 class="text-main-600 mb-3">3. إعدادات الاختبار</h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">عدد الأسئلة</label>
                                <input type="number" name="question_count" class="form-control" placeholder="مثال: 50" min="1" required>
                                <small class="text-gray-300">سيتم توزيع الأسئلة بالتساوي على المواد المختارة.</small>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold mb-3">وضع الاختبار</label>
                                <div class="d-flex flex-column gap-3">
                                    <!-- Practice Mode -->
                                    <div class="form-check p-3 border border-gray-100 rounded-8 hover-bg-gray-50 transition-2">
                                        <input class="form-check-input float-end ms-2" type="radio" name="mode" id="modePractice" value="practice" checked style="float: right; margin-left: 10px;">
                                        <label class="form-check-label w-100 cursor-pointer" for="modePractice">
                                            <strong class="fs-5">وضع التدريب (Practice)</strong>
                                            <div class="text-sm mt-1 text-gray-300">إظهار الإجابة الصحيحة فوراً بعد الحل.</div>
                                        </label>
                                    </div>
                                    
                                    <!-- Exam Mode -->
                                    <div class="form-check p-3 border border-gray-100 rounded-8 hover-bg-gray-50 transition-2">
                                        <input class="form-check-input float-end ms-2" type="radio" name="mode" id="modeExam" value="exam" style="float: right; margin-left: 10px;">
                                        <label class="form-check-label w-100 cursor-pointer" for="modeExam">
                                            <strong class="fs-5">وضع الامتحان (Exam)</strong>
                                            <div class="text-sm mt-1 text-gray-300">إخفاء الإجابات حتى نهاية الاختبار.</div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-main btn-lg py-3 rounded-pill">
                                ابدأ الاختبار الآن 🚀
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.Dash')

@section('content')
<style>
    /* --- QUIZ STYLES --- */

    /* 1. Question Card Styling */
    .question-card {
        border: 0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
        margin-bottom: 2.5rem;
        overflow: hidden;
    }

    /* 2. Header (The Question Text) */
    .question-header {
        background-color: #f8f9fa;
        padding: 1.5rem;
        border-bottom: 1px solid #e9ecef;
    }

    /* 3. Body (The Choices) */
    .question-body {
        padding: 1.5rem;
    }

    /* 4. TEXT COLOR: Dynamic Question Color */
    /* Light Mode: Dark Red */
    .text-dark-yellow {
        color: #8B0000 !important; 
    }

    /* 5. Choice Labels */
    .option-label {
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        padding: 12px 16px;
        border-radius: 8px;
        border: 2px solid #f1f3f5;
        margin-bottom: 0.75rem;
        background-color: #fff;
        text-align: left; 
    }
    
    .option-label:hover {
        background-color: #f8f9fa;
        border-color: #dee2e6;
    }

    /* 6. Checked State */
    .form-check-input:checked + .option-label {
        border-color: var(--main-600);
        background-color: var(--main-50);
        color: var(--main-600);
        font-weight: 600;
        box-shadow: 0 0 0 1px var(--main-600);
    }
    
    .form-check-input { margin-top: 0; }

    /* 7. Feedback Colors (Green/Red) */
    .correct-answer {
        background-color: #ecfdf5 !important;
        border-color: #10b981 !important;
        color: #065f46 !important;
    }
    .wrong-answer {
        background-color: #fef2f2 !important;
        border-color: #ef4444 !important;
        color: #991b1b !important;
    }

    /* 8. Sticky Header (Timer) */
    .sticky-header {
        position: sticky;
        top: 80px;
        z-index: 100;
        backdrop-filter: blur(10px);
        background-color: rgba(255, 255, 255, 0.95);
        border-bottom: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    /* --- DARK MODE OVERRIDES --- */
    body.dark-mode .question-card {
        background-color: #1e1e1e;
        border: 1px solid #333;
    }
    body.dark-mode .question-header {
        background-color: #252525;
        border-bottom-color: #333;
    }
    body.dark-mode .option-label {
        background-color: #252525;
        border-color: #333;
        color: #e0e0e0;
    }
    body.dark-mode .option-label:hover {
        background-color: #333;
    }
    body.dark-mode .sticky-header {
        background-color: rgba(30, 30, 30, 0.95);
        border-bottom-color: #444;
    }
    body.dark-mode .form-check-input:checked + .option-label {
        background-color: rgba(59, 130, 246, 0.15);
        color: #93c5fd;
        border-color: #3b82f6;
    }
    
    /* Dark Mode Question Text -> Bright Yellow */
    body.dark-mode .text-dark-yellow {
        color: #FFDB58 !important; 
    }

    /* Force modal text to be visible in dark mode */
    body.dark-mode .modal-content {
        background-color: #1e1e1e;
        color: #fff;
    }
    /* General headers are white... */
    body.dark-mode .h5, body.dark-mode .h3 { color: #fff !important; }

    /* ...BUT Result Numbers must stay Green/Red! (This fixes your issue) */
    body.dark-mode #total-correct { color: #16a34a !important; } /* Green */
    body.dark-mode #total-wrong { color: #dc2626 !important; }   /* Red */
</style>

<div class="container-fluid py-4">
    
    <!-- Quiz Header (Timer & Info) -->
    <div class="card mb-5 sticky-header rounded-16">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape icon-sm bg-main-100 text-main-600 rounded-circle me-2 ms-2">
                            <i class="ph-fill ph-student"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-main-600">
                                @if($mode == 'practice') 🎓 وضع التدريب @else 📝 وضع الامتحان @endif
                            </h6>
                            <small class="text-gray-300">عدد الأسئلة: {{ count($questions) }}</small>
                        </div>
                    </div>
                </div>
                
                <div class="col text-center">
                    @if($mode == 'exam')
                        <div class="d-inline-block px-3 py-1 rounded-pill bg-gray-100">
                            <span class="h5 mb-0 fw-bold text-heading font-monospace" id="timer">00:00:00</span>
                            <small class="text-muted ms-2">⏱️</small>
                        </div>
                    @endif
                </div>
                
                <div class="col-auto">
                    <button type="button" class="btn btn-danger btn-sm rounded-pill px-3" id="finish-quiz-btn">
                        إنهاء الاختبار
                    </button>
                </div>
            </div>
        </div>
        <!-- Progress Bar -->
        <div class="progress" style="height: 4px; border-radius: 0;">
            <div class="progress-bar bg-main-600" role="progressbar" style="width: 0%" id="quiz-progress"></div>
        </div>
    </div>

    <!-- Questions Container -->
    <div id="questions-wrapper" class="max-w-845 mx-auto"> 
        <div class="text-center py-5">
            <div class="spinner-border text-main-600" role="status"></div>
            <h5 class="mt-3 text-muted">جاري تحميل الأسئلة...</h5>
        </div>
    </div>

    <!-- Pagination & Controls -->
    <div class="card mt-5 rounded-16 border-0 shadow-sm">
        <div class="card-body p-4 d-flex justify-content-between align-items-center">
            <button class="btn btn-outline-secondary px-4" id="prev-btn" disabled>
                <i class="ph ph-arrow-right ms-2"></i> السابق
            </button>
            
            <div class="text-center">
                <span class="badge bg-gray-100 text-gray-600 px-3 py-2 rounded-pill" id="page-indicator">صفحة 1 / --</span>
                
                {{-- Review Page Button --}}
                <button class="btn btn-warning ms-3 px-3 rounded-pill shadow-sm" id="review-page-btn" style="display:none;">
                    🔍 مراجعة هذه الصفحة
                </button>
            </div>

            <button class="btn btn-main px-4" id="next-btn">
                التالي <i class="ph ph-arrow-left me-2"></i>
            </button>
        </div>
    </div>

</div>

{{-- DATA STORE --}}
<div id="quiz-data-store" 
     style="display:none;" 
     data-mode="{{ $mode }}" 
     data-timer="{{ $timer_seconds }}"
     data-exit-url="{{ route('student.test_bank.index') }}">
    {{ json_encode($questions) }}
</div>

{{-- Results Modal --}}
<div class="modal fade" id="resultsModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-16 border-0 overflow-hidden">
            <div class="modal-header bg-main-600 p-4">
                <h5 class="modal-title text-white mx-auto">نتيجة الاختبار</h5>
            </div>
            <div class="modal-body text-center p-5">
                <div class="display-1 fw-bold text-main-600 mb-2" id="final-score">0%</div>
                <p class="h5 text-heading mb-5">درجتك النهائية</p>
                
                <div class="row g-3 justify-content-center mb-5">
                    <div class="col-6 col-md-4">
                        <div class="p-4 border rounded-16 bg-success-50">
                            {{-- FIX: These IDs are now forced to be Green/Red in CSS above --}}
                            <div class="d-block text-success-600 fw-bold h3 mb-0" id="total-correct">0</div>
                            <small class="text-muted fw-bold">إجابة صحيحة</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="p-4 border rounded-16 bg-danger-50">
                            <div class="d-block text-danger-600 fw-bold h3 mb-0" id="total-wrong">0</div>
                            <small class="text-muted fw-bold">إجابة خاطئة</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-3">
                    {{-- FIX: Changed buttons to btn-main as requested --}}
                    <a href="{{ route('student.test_bank.index') }}" class="btn btn-main px-4 py-2">خروج</a>
                    <button class="btn btn-main px-4 py-2" id="review-all-btn">مراجعة كل الإجابات</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
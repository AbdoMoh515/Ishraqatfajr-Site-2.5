@extends('layouts.Dash')

@section('content')
<style>
    /* --- 1. Question Title Colors --- */
    .question-title {
        color: #8B0000 !important; /* Light Mode: Dark Red */
        font-weight: bold;
        line-height: 1.6;
    }
    body.dark-mode .question-title {
        color: #FFDB58 !important; /* Dark Mode: Bright Yellow */
    }

    /* --- 2. Spacing --- */
    .choice-container {
        margin-bottom: 0.75rem;
    }

    /* --- 3. Choice Label Base Styles --- */
    .form-check .form-check-label {
        padding: 10px 14px;
        border-radius: 8px;
        transition: all 0.2s;
        display: block;
        width: 100%;
        border: 1px solid transparent; 
        color: #344767 !important; /* Force Color for Light Mode */
    }

    /* --- 4. Dark Mode Text Color --- */
    body.dark-mode .form-check .form-check-label {
        color: #e0e0e0 !important; /* Force White */
    }
    
    .form-check .form-check-label:hover { background-color: #f8f9fa; }
    body.dark-mode .form-check .form-check-label:hover { background-color: #333; }

    /* --- 5. Feedback Styles (Light Mode) --- */
    .correct-answer {
        background-color: #d1e7dd !important; /* Pale Green BG */
        border: 1px solid #badbcc !important;
        color: #0f5132 !important; /* Dark Green Text */
        font-weight: bold;
    }
    
    .wrong-answer {
        background-color: #f8d7da !important; /* Pale Red BG */
        border: 1px solid #f5c6cb !important;
        color: #842029 !important; /* Dark Red Text */
    }

    /* --- 6. Feedback Styles (Dark Mode) --- */
    body.dark-mode .correct-answer {
        background-color: rgba(25, 135, 84, 0.2) !important; 
        border: 1px solid #198754 !important;
        color: #75b798 !important; 
    }
    
    body.dark-mode .wrong-answer {
        background-color: rgba(220, 53, 69, 0.2) !important; 
        border: 1px solid #dc3545 !important;
        color: #ea868f !important; 
    }
</style>

<div class="row gy-4">
    <div class="col-md-8">
        <!-- Course Card Start -->
        <div class="card">
            <div class="card-body p-lg-20 p-sm-3">
                <div class="flex-wrap gap-12 mb-20 flex-between">
                    <div>
                        <h3 class="mb-4 text-dynamic">{{ $item->title }} </h3>
                    </div>
                </div>

                <div class="overflow-hidden rounded-16">
                    @php
                        $exam = App\Models\Exam::with(['questions.choices'])->findOrFail($item->id);
                    @endphp
                    
                    <form id="course-exam-form">
                        @csrf
                        @foreach ($exam->questions as $question)
                            <div class="question mb-5 pb-4 border-bottom border-gray-100" id="question_{{ $question->id }}" dir="ltr">
                               <h5 class="question-title mb-4">
                                  {{ $loop->iteration }}. {{ $question->question }}
                               </h5>
                               
                               <div class="choices-list">
                                   @foreach ($question->choices as $choice)
                                     <div class="choice-container form-check d-flex align-items-center">
                                         <input class="form-check-input" type="radio"
                                           name="answers[{{ $question->id }}]"
                                            value="{{ $choice->id }}"
                                             id="choice_{{ $choice->id }}">
                                       
                                       <label class="form-check-label ms-2" for="choice_{{ $choice->id }}">
                                            {{ $choice->choice_text }}
                                       </label>
                                      </div>
                                     @endforeach
                               </div>
                            </div>
                        @endforeach
                        
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Submit Answers</button>
                        </div>
                    </form>

                    <div id="error-display" style="color: red; margin-top: 20px;"></div>
                    <div id="score-display" class="text-dynamic fw-bold" style="margin-top: 20px; font-size: 1.2rem;"></div>
                </div>
                
                {{-- DATA STORE: Passes Exam ID to JS (No Script Tag Here) --}}
                <div id="course-exam-data" 
                     data-exam-id="{{ $exam->id }}" 
                     data-submit-url="{{ route('exams.submit-answers', ['examId' => $exam->id]) }}">
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
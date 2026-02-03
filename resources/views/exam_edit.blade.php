@extends('layouts.Dash')

@section('content')
<div class="container py-5">
    <div class="card dark:bg-gray-800 dark:text-white">
        <div class="card-header bg-primary text-white dark:bg-blue-700">
            <h4 class="mb-0">تعديل الاختبار: {{ $exam->title }}</h4>
        </div>
        <div class="card-body">
            <form id="editExamForm" action="{{ route('exams.update', $exam->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="editExamTitle" class="form-label">عنوان الاختبار</label>
                    <input type="text" class="form-control dark:bg-gray-700 dark:text-white dark:border-gray-600" id="editExamTitle" name="title" value="{{ $exam->title }}" required>
                </div>

                {{-- Course, Lesson, Module selection for editing exam --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">الكورس</label>
                        <select id="edit-exam-edit-course" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                            <option value="">اختر الكورس</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" {{ $currentLesson->course_id == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">العام الدراسي</label>
                        {{-- IMPORTANT: This select is for display/cascading only, its value is not directly sent to ExamController@update --}}
                        <select id="edit-exam-edit-lesson" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                            <option value="">اختر العام الدراسي</option>
                            @foreach ($lessonsInSameCourse as $lesson)
                                <option value="{{ $lesson->id }}" {{ $currentModule->lesson_id == $lesson->id ? 'selected' : '' }}>
                                    {{ $lesson->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">المادة</label>
                        <select id="edit-exam-edit-module" name="module_id" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                            <option value="">اختر المادة</option>
                            @foreach ($modulesInSameLesson as $module)
                                <option value="{{ $module->id }}" {{ $exam->module_id == $module->id ? 'selected' : '' }}>
                                    {{ $module->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <hr class="dark:border-gray-600">
                <h5 class="dark:text-white">الأسئلة</h5>
                <div id="questionsContainer">
                    {{-- Questions will be loaded here by JavaScript --}}
                    @foreach ($exam->questions as $qIndex => $question)
                        <div class="card mb-3 question-item dark:bg-gray-700 dark:text-white dark:border-gray-600" data-question-id="{{ $question->id }}">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center dark:bg-gray-600 dark:text-white dark:border-gray-600">
                                <span>سؤال رقم {{ $qIndex + 1 }}</span>
                                <button type="button" class="btn btn-danger btn-sm remove-question-btn">حذف السؤال</button>
                            </div>
                            <div class="card-body">
                                {{-- Question ID (hidden) --}}
                                <input type="hidden" name="questions[{{ $qIndex }}][id]" value="{{ $question->id }}">
                                <div class="mb-3">
                                    <label class="form-label">نص السؤال</label>
                                    <input type="text" class="form-control dark:bg-gray-700 dark:text-white dark:border-gray-600" name="questions[{{ $qIndex }}][question_text]" value="{{ $question->question }}" required>
                                </div>
                                <div class="choices-wrapper">
                                    <h6 class="dark:text-white">الخيارات</h6>
                                    @foreach ($question->choices as $cIndex => $choice)
                                        <div class="input-group mb-2 choice-item" data-choice-id="{{ $choice->id }}">
                                            {{-- Choice ID (hidden) --}}
                                            <input type="hidden" name="questions[{{ $qIndex }}][choices][{{ $cIndex }}][id]" value="{{ $choice->id }}">
                                            <input type="text" class="form-control dark:bg-gray-700 dark:text-white dark:border-gray-600" name="questions[{{ $qIndex }}][choices][{{ $cIndex }}][text]" value="{{ $choice->choice_text }}" required>
                                            <div class="input-group-text dark:bg-gray-600 dark:border-gray-600">
                                                {{-- Radio button for correct choice: value is the index of the choice within its question --}}
                                                <input class="form-check-input mt-0" type="radio" name="questions[{{ $qIndex }}][correct_choice]" value="{{ $cIndex }}" {{ $choice->is_correct ? 'checked' : '' }} required>
                                                <label class="form-check-label ms-2 dark:text-white">صحيح</label>
                                            </div>
                                            <button type="button" class="btn btn-outline-danger remove-choice-btn">حذف</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-secondary btn-sm add-choice-btn mt-2">إضافة خيار</button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" id="addQuestionBtn" class="btn btn-primary mt-3">إضافة سؤال جديد</button>

                <button type="submit" class="btn btn-success mt-4">حفظ التغييرات</button>
                <a href="{{ route('exams.index') }}" class="btn btn-secondary mt-4">إلغاء</a>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- All exam_edit specific JavaScript has been moved to main.js --}}
{{-- Any variables needed from Blade can be passed as data attributes or hidden inputs --}}
@endpush

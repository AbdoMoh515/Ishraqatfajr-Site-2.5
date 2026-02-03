@extends('layouts.Dash')

@section('content')
<div class="container py-5">
    <div class="card dark:bg-gray-800 dark:text-white">
        <div class="card-header bg-warning text-white dark:bg-orange-700">
            <h4 class="mb-0">تعديل الرابط الخارجي: {{ $foreignLink->title }}</h4>
        </div>
        <div class="card-body">
            {{-- Pass initial data as data attributes for JavaScript --}}
            <form id="editForeignLinkForm" action="{{ route('foreign-links.update', $foreignLink->id) }}" method="POST"
                  data-initial-course-id="{{ $currentLesson->course_id ?? '' }}"
                  data-initial-lesson-id="{{ $currentModule->lesson_id ?? '' }}"
                  data-initial-module-id="{{ $foreignLink->module_id ?? '' }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="editForeignLinkTitle" class="form-label">عنوان الرابط</label>
                    <input type="text" class="form-control dark:bg-gray-700 dark:text-white dark:border-gray-600" id="editForeignLinkTitle" name="title" value="{{ $foreignLink->title }}" required>
                </div>

                <div class="mb-3">
                    <label for="editForeignLinkUrl" class="form-label">الرابط (URL)</label>
                    <input type="url" class="form-control dark:bg-gray-700 dark:text-white dark:border-gray-600" id="editForeignLinkUrl" name="url" value="{{ $foreignLink->url }}" required>
                </div>

                <div class="mb-3">
                    <label for="editForeignLinkDescription" class="form-label">الوصف (اختياري)</label>
                    <textarea class="form-control dark:bg-gray-700 dark:text-white dark:border-gray-600" id="editForeignLinkDescription" name="description" rows="3">{{ $foreignLink->description }}</textarea>
                </div>

                {{-- Course, Lesson, Module selection for editing foreign link's module --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">الكورس</label>
                        <select id="edit-foreign-link-edit-course" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                            <option value="">اختر الكورس</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" {{ ($currentLesson->course_id ?? '') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">العام الدراسي</label>
                        <select id="edit-foreign-link-edit-lesson" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                            <option value="">اختر العام الدراسي</option>
                            {{-- Lessons will be populated by JavaScript --}}
                            @foreach ($lessonsInSameCourse as $lesson)
                                <option value="{{ $lesson->id }}" {{ ($currentModule->lesson_id ?? '') == $lesson->id ? 'selected' : '' }}>
                                    {{ $lesson->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">المادة</label>
                        <select id="edit-foreign-link-edit-module" name="module_id" class="form-select dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                            <option value="">اختر المادة</option>
                            {{-- Modules will be populated by JavaScript --}}
                            @foreach ($modulesInSameLesson as $module)
                                <option value="{{ $module->id }}" {{ ($foreignLink->module_id ?? '') == $module->id ? 'selected' : '' }}>
                                    {{ $module->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-success mt-4">حفظ التغييرات</button>
                <a href="{{ route('foreign-links.index') }}" class="btn btn-secondary mt-4">إلغاء</a>
            </form>
        </div>
    </div>
</div>
@endsection

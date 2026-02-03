@extends('layouts.Dash')
@section('content')

<div class="card mt-5">
    <div class="card-header">تعديل المادة</div>
    <div class="card-body">
        <form action="{{ route('modules.update', $module->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">اسم المادة</label>
                <input type="text" name="name" class="form-control" value="{{ $module->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">الوصف (اختياري)</label>
                <input type="text" name="desc" class="form-control" value="{{ $module->desc }}">
            </div>

            {{-- Course and Lesson selection for editing module --}}
            <div class="mb-3">
                <label class="form-label">الكورس</label>
                <select id="edit-module-edit-course" class="form-select" required>
                    <option value="">اختر الكورس</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" {{ $module->lesson->course_id == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">العام الدراسي</label>
                <select id="edit-module-edit-lesson" name="lesson_id" class="form-select" required>
                    <option value="">اختر العام الدراسي</option>
                    {{-- Lessons for the currently selected course will be populated here by JS --}}
                    @foreach ($lessonsInSameCourse as $lesson)
                        <option value="{{ $lesson->id }}" {{ $module->lesson_id == $lesson->id ? 'selected' : '' }}>
                            {{ $lesson->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">تحديث</button>
            <a href="{{ route('modules.index') }}" class="btn btn-secondary">عودة</a>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editModuleEditCourseSelect = document.getElementById('edit-module-edit-course');
        const editModuleEditLessonSelect = document.getElementById('edit-module-edit-lesson');

        function populateLessonsForModuleEdit(courseId, selectedLessonId = null) {
            editModuleEditLessonSelect.innerHTML = '<option value="">اختر العام الدراسي</option>';
            if (courseId) {
                fetch(`/dashboard/ajax/lessons-by-course/${courseId}`)
                    .then(response => response.json())
                    .then(lessons => {
                        lessons.forEach(lesson => {
                            const option = document.createElement('option');
                            option.value = lesson.id;
                            option.textContent = lesson.name;
                            if (selectedLessonId && lesson.id == selectedLessonId) {
                                option.selected = true;
                            }
                            editModuleEditLessonSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error fetching lessons for module edit:', error));
            }
        }

        // Initial population on page load
        const initialCourseId = editModuleEditCourseSelect.value;
        const initialLessonId = "{{ $module->lesson_id }}"; // Get current lesson ID from backend
        if (initialCourseId) {
            populateLessonsForModuleEdit(initialCourseId, initialLessonId);
        }

        editModuleEditCourseSelect.addEventListener('change', function() {
            const courseId = this.value;
            populateLessonsForModuleEdit(courseId);
        });
    });
</script>
@endpush

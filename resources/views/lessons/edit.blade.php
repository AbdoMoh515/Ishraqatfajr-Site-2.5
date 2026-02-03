@extends('layouts.Dash')
@section('content')

<div class="card mt-5">
    <div class="card-header">تعديل العام الدراسي للمحتوى</div>
    <div class="card-body">
        <form action="{{ route('lesson.update', $lesson->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">اسم العام الدراسي</label>
                <input type="text" class="form-control" name="name" value="{{ $lesson->name }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">الكورس</label>
                <select name="course_id" class="form-control" required>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @if($lesson->course_id == $course->id) selected @endif>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">تحديث</button>
            <a href="{{ route('lesson.index') }}" class="btn btn-secondary">عودة</a>
        </form>
    </div>
</div>
@endsection

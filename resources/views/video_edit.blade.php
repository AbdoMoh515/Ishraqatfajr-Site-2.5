@extends('layouts.Dash')

@section('content')
<div class="container py-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">تعديل الفيديو: {{ $video->name }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('video.update', $video->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="editVideoTitle" class="form-label">عنوان الفيديو</label>
                    <input type="text" class="form-control" id="editVideoTitle" name="name" value="{{ $video->name }}" required>
                </div>
                <div class="mb-3">
                    <label for="editVideoLink" class="form-label">رابط الفيديو في يوتيوب</label>
                    <input type="url" class="form-control" id="editVideoLink" name="video_link" value="{{ $video->desc }}" required>
                    <small class="form-text text-muted">الرجاء تقديم رابط الفيديو الكامل في يوتيوب (مثال: https://www.youtube.com/watch?v=dQw4w9WgXcQ).</small>
                </div>
                <div class="mb-3">
                 <label for="editVideoType" class="form-label">نوع الفيديو</label>
                     <select class="form-select" id="editVideoType" name="type" required>
                    <option value="our_videos" @if($video->type == 'our_videos') selected @endif>فيديوهاتنا</option>
                    <option value="lectures_videos" @if($video->type == 'lectures_videos') selected @endif>فيديوهات محاضرات</option>
                    <option value="other_videos" @if($video->type == 'other_videos') selected @endif>فيديوهات خارجية</option>
                </select>
                </div>
                {{-- New: Module Selection --}}
                <div class="mb-3">
                    <label for="editVideoModule" class="form-label">المادة (اختياري)</label>
                    <select id="editVideoModule" name="module_id" class="form-select">
                        <option value="">لا تغير المادة</option>
                        @foreach ($modulesInSameLesson as $module)
                            <option value="{{ $module->id }}" {{ $video->module_id == $module->id ? 'selected' : '' }}>
                                {{ $module->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">المادة الحالية: {{ $video->module->name ?? 'N/A' }}</small>
                </div>

                <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                <a href="{{ route('video.index') }}" class="btn btn-secondary">إلغاء</a>
            </form>
        </div>
    </div>
</div>
@endsection

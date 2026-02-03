@extends('layouts.Dash')

@section('content')
<div class="container py-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Audio: {{ $audio->name }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('audio.update', $audio->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="editAudioTitle" class="form-label">عنوان الملف الصوتي</label>
                    <input type="text" class="form-control" id="editAudioTitle" name="name" value="{{ $audio->name }}" required>
                </div>
                <div class="mb-3">
                    <label for="editAudioLink" class="form-label">رابط الملف الصوتي</label>
                    <input type="url" class="form-control" id="editAudioLink" name="audio_link" value="{{ $audio->audio }}" required>
                    <small class="form-text text-muted">الرجاء تقديم رابط الملف الصوتي الكامل.</small>
                </div>

                {{-- New: Module Selection --}}
                <div class="mb-3">
                    <label for="editAudioModule" class="form-label">تغيير المادة (اختياري)</label>
                    <select id="editAudioModule" name="module_id" class="form-select">
                        <option value="">لا تغير المادة</option>
                        @foreach ($modulesInSameLesson as $module)
                            <option value="{{ $module->id }}" {{ $audio->module_id == $module->id ? 'selected' : '' }}>
                                {{ $module->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">المادة الحالية: {{ $audio->module->name ?? 'N/A' }}</small>
                </div>

                <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                <a href="{{ route('audio.index') }}" class="btn btn-secondary">إلغاء</a>
            </form>
        </div>
    </div>
</div>
@endsection

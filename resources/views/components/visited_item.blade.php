@php
    $visited = \App\Models\VisitedSection::where([
        ['user_id', auth()->id()],
        ['course_id', $course->id],
        ['model_name', $type],
        ['data_id', $item->id],
    ])->exists();
@endphp

<li class="mb-2 d-flex align-items-center gap-2">
    <i class="ph {{ $visited ? 'ph-check-circle' : 'ph-circle' }}" style="color: {{ $visited ? 'blue' : 'gray' }}"></i>
    <a href="{{ route('course.single', ['id' => $course->id, 'model_name' => $type, 'data' => $item->id]) }}">
        {{ $item->name ?? $item->title ?? 'عنصر' }}
    </a>
</li>

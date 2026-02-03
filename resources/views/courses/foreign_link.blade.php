@extends('layouts.Dash')
@section('content')
    <div class="row gy-4">
        <div class="col-md-8">
            <!-- Foreign Link Card Start -->
            <div class="card dark:bg-gray-800 dark:text-white">
                <div class="card-body p-lg-20 p-sm-3">
                    <div class="flex-wrap gap-12 mb-20 flex-between">
                        <div>
                            <h3 class="mb-4 text-dynamic">{{ $item->title }} </h3>
                            @if ($item->description)
                                <p class="text-dynamic">{{ $item->description }}</p>
                            @endif
                        </div>
                        <div class="flex-wrap gap-24 flex-align">
                            {{-- Add any other relevant info here if needed --}}
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-16">
                        <a href="{{ $item->url }}" class="btn btn-primary" target="_blank">الذهاب للرابط الخارجي</a>
                    </div>

                </div>
            </div>
        </div>

        <ul class="nav nav-tabs justify-content-center" id="lessonTabs">
    @foreach ($course->lessons as $lesson)
        <li class="nav-item">
            <a class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#lesson{{ $lesson->id }}">
                {{ $lesson->name }}
            </a>
        </li>
    @endforeach
</ul>

<!-- Subject Tabs per Lesson -->
<div class="tab-content">
    @foreach ($course->lessons as $lesson)
        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="lesson{{ $lesson->id }}">
            <div class="d-flex flex-row gap-3 mt-4 justify-content-center flex-wrap">
                @foreach ($lesson->modules as $module)
                    <button class="btn btn-outline-primary subject-toggle module-button-text" data-module="{{ $module->id }}">
                        {{ $module->name }}
                    </button>
                @endforeach
            </div>

            <!-- Modules Content (Initially Hidden) -->
            @foreach ($lesson->modules as $module)
                <div class="module-content mt-4 p-3 border rounded d-none" id="module-{{ $module->id }}">
                    <div class="row">

                                          @if ($module->ourVideos->count())
    <div class="col-md-3 text-dynamic">
        <h5 class="text-dynamic">فيديوهاتنا</h5>
        <ul class="list-unstyled">
            @foreach ($module->ourVideos as $video)
                @include('components.visited_item', ['item' => $video, 'type' => 'Video', 'course' => $course])
            @endforeach
        </ul>
    </div>
@endif

{{-- Lecture Videos --}}
@if ($module->lectureVideos->count())
    <div class="col-md-3 text-dynamic">
        <h5 class="text-dynamic">فيديوهات محاضرات</h5>
        <ul class="list-unstyled">
            @foreach ($module->lectureVideos as $video)
                @include('components.visited_item', ['item' => $video, 'type' => 'Video', 'course' => $course])
            @endforeach
        </ul>
    </div>
@endif

{{-- Other Videos --}}
@if ($module->otherVideos->count()) {{-- Corrected --}}
    <div class="col-md-3 text-dynamic">
        <h5 class="text-dynamic">فيديوهات خارجية</h5>
        <ul class="list-unstyled">
            @foreach ($module->otherVideos as $video) {{-- Corrected --}}
                @include('components.visited_item', ['item' => $video, 'type' => 'Video', 'course' => $course])
            @endforeach
        </ul>
    </div>
@endif


                        {{-- Audios --}}
                        @if ($module->audios->count())
                            <div class="col-md-3 text-dynamic">
                                <h5 class="text-dynamic"> الريكوردات</h5> {{-- Corrected typo --}}
                                <ul class="list-unstyled">
                                    @foreach ($module->audios as $audio)
                                        @include('components.visited_item', ['item' => $audio, 'type' => 'Audio', 'course' => $course])
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Exams --}}
                        @if ($module->exams->count())
                            <div class="col-md-3 text-dynamic">
                                <h5 class="text-dynamic">الاختبارات</h5>
                                <ul class="list-unstyled">
                                    @foreach ($module->exams as $exam)
                                        @include('components.visited_item', ['item' => $exam, 'type' => 'Exam', 'course' => $course])
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Files --}}
                        @if ($module->files->count())
                            <div class="col-md-3 text-dynamic">
                                <h5 class="text-dynamic">الملفات</h5>
                                <ul class="list-unstyled">
                                    @foreach ($module->files as $file)
                                        @include('components.visited_item', ['item' => $file, 'type' => 'File', 'course' => $course])
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- NEW: Foreign Links --}}
                        @if ($module->foreignLinks->count())
                            <div class="col-md-3 text-dynamic">
                                <h5 class="text-dynamic">الروابط الخارجية</h5>
                                <ul class="list-unstyled">
                                    @foreach ($module->foreignLinks as $foreignLink)
                                        @include('components.visited_item', ['item' => $foreignLink, 'type' => 'ForeignLink', 'course' => $course])
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
@endsection

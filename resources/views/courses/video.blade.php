@extends('layouts.Dash')
@section('content')
    {{-- Helper function to extract YouTube video ID from URL --}}
    @php
        function getYouTubeVideoId($url) {
            $parts = parse_url($url);
            if (isset($parts['query'])) {
                parse_str($parts['query'], $query);
                if (isset($query['v'])) {
                    return $query['v'];
                }
            }
            if (isset($parts['host']) && ($parts['host'] == 'youtu.be' || $parts['host'] == 'www.youtu.be')) {
                return ltrim($parts['path'], '/');
            }
            if (isset($parts['path']) && strpos($parts['path'], '/embed/') === 0) {
                return ltrim($parts['path'], '/embed/');
            }
            return null; // Return null if ID cannot be extracted
        }
        $youtubeVideoId = getYouTubeVideoId($item->desc);
    @endphp

    <div class="row gy-4">
        <div class="col-md-8">
            <!-- Video Player Card Start -->
            <div class="card card-dynamic-bg"> {{-- Added card-dynamic-bg --}}
                <div class="card-body p-lg-20 p-sm-3">
                    <div class="flex-wrap gap-12 mb-20 flex-between">
                        <div>
                            <h3 class="mb-4 text-dynamic">{{ $item->name }} </h3>
                        </div>
                        <div class="flex-wrap gap-24 flex-align">
                            {{-- Any additional buttons/elements here will also inherit dynamic text if needed --}}
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-16">
                        @if ($youtubeVideoId)
                            <iframe width="100%" height="500"
                                src="https://www.youtube-nocookie.com/embed/{{ $youtubeVideoId }}"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        @else
                            <div class="text-center p-5 text-dynamic" style="height: 500px; display: flex; align-items: center; justify-content: center; background-color: var(--secondary-text-light);">
                                <p class="text-xl">عذراً، لا يمكن عرض الفيديو. الرابط غير صحيح.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

 

    <!-- Lesson Tabs (Horizontally) -->
    {{-- Assuming $course is passed to this view --}}
    @if (isset($course) && $course->lessons->isNotEmpty())
        <ul class="nav nav-tabs justify-content-center mt-5" id="lessonTabs">
            @foreach ($course->lessons as $lesson)
                <li class="nav-item">
                    {{-- nav-link needs dynamic styling --}}
                    <a class="nav-link nav-link-dynamic {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#lesson{{ $lesson->id }}">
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
                            {{-- module-button-text needs dynamic styling --}}
                            <button class="btn btn-outline-primary subject-toggle module-button-dynamic" data-module="{{ $module->id }}">
                                {{ $module->name }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Modules Content (Initially Hidden) -->
                    @foreach ($lesson->modules as $module)
                        <div class="module-content mt-4 p-3 border rounded d-none card-dynamic-bg"> {{-- Added card-dynamic-bg --}}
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
                                        <h5 class="text-dynamic">الريكوردات</h5>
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

                                {{-- Foreign Links --}}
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
    @else
        <div class="text-center mt-5 text-dynamic">
            <p>لا توجد دروس أو محتوى لهذا الكورس حالياً.</p>
        </div>
    @endif
@endsection

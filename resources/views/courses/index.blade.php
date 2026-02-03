@extends('layouts.Home')

@section('content')
<section class="space-top space-extra-bottom" dir="rtl">
    <div class="container">
        {{-- Main title for the page --}}
        <h1 class="text-center mb-5 section-title text-dynamic">جميع الكورسات المتاحة</h1>

        @forelse($faculties as $faculty)
            @php
                // Filter out years that have no courses
                $validYears = $faculty->studyYears->filter(fn($year) => $year->courses->isNotEmpty());
            @endphp

            @if($validYears->isNotEmpty())
                <div class="mb-5">
                    {{-- Faculty title --}}
                    <h3 class="faculty-title mb-3 text-dynamic">{{ $faculty->name }}</h3>
                    
                    <div class="accordion" id="accordion-{{ $faculty->id }}">
                        @foreach($validYears as $year)
                            {{-- Accordion Item - make it dynamic background --}}
                            <div class="accordion-item mb-2 card-dynamic-bg">
                                <h2 class="accordion-header" id="heading-{{ $faculty->id }}-{{ $year->id }}">
                                    {{-- Accordion button - make text dynamic --}}
                                    <button class="accordion-button collapsed text-dynamic" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse-{{ $faculty->id }}-{{ $year->id }}"
                                        aria-expanded="false" aria-controls="collapse-{{ $faculty->id }}-{{ $year->id }}">
                                        السنة: {{ $year->name }}
                                    </button>
                                </h2>
                                {{-- Accordion collapse body - make it dynamic background --}}
                                <div id="collapse-{{ $faculty->id }}-{{ $year->id }}" class="accordion-collapse collapse card-dynamic-bg"
                                    aria-labelledby="heading-{{ $faculty->id }}-{{ $year->id }}"
                                    data-bs-parent="#accordion-{{ $faculty->id }}">
                                    <div class="accordion-body">
                                        {{-- Grid for course cards inside accordion body --}}
                                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                                            @foreach ($year->courses as $course)
                                                <div class="col">
                                                    {{-- Course Card - using the same style as welcome page --}}
                                                    <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                                                        <img src="{{ asset('courses/' . $course->photo) }}" class="card-img-top" alt="{{ $course->name }}" style="height: 200px; object-fit: cover;">
                                                        <div class="card-body">
                                                            <h5 class="card-title">{{ $course->name }}</h5>
                                                            <p class="card-text text-muted">{{ Str::limit($course->desc, 100) }}</p>
                                                            {{-- Use the route name you confirmed --}}
                                                            <a href="{{ route('course.show', $course->id) }}" class="btn btn-auth-primary mt-3">تفاصيل الكورس</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @empty
            <p class="text-center text-dynamic">لا يوجد كليات تحتوي على كورسات حالياً.</p>
        @endforelse
    </div>
</section>
@endsection

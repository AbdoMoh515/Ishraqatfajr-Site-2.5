@extends('layouts.Dash')
@section('content')

<!-- Dynamic Dashboard Banner -->
<div class="mt-8 card bg-white shadow-lg rounded-xl p-6 md:p-8">
    <div class="flex flex-col md:flex-row items-center gap-6">
        <!-- Image Container -->
        <div class="w-full md:w-1/2 overflow-hidden rounded-lg">
            @if ($dashboardBanner && $dashboardBanner->image_path)
                {{-- Changed Storage::url to direct public path --}}
                <img src="{{ asset('courses/' . $dashboardBanner->image_path) }}" 
                     alt="{{ $dashboardBanner->title ?? 'Dashboard Banner' }}" 
                     class="w-full h-auto object-cover rounded-lg">
            @else
                {{-- Fallback placeholder if no banner is found --}}
                <img src="https://placehold.co/1200x600/F0F4F8/6B7280?text=Welcome+to+Your+Dashboard" 
                     alt="Default Dashboard Banner" 
                     class="w-full h-auto object-cover rounded-lg">
            @endif
        </div>
    </div>
</div>


<!-- Years Courses Box -->
<div class="mt-12 card">
    <div class="card-body">
        <h4 class="mb-4 text-dynamic">كورسات متاحة لسنتك الدراسية</h4>
        <div class="row g-20">
            @forelse ($yearCourses as $course)
                <div class="col-xxl-3 col-lg-4 col-sm-6">
                    <div class="border border-gray-100 card">
                        <div class="p-8 card-body">
                            <a href="{{ route('course.show', $course->id) }}"
                               class="p-8 mb-8 overflow-hidden text-center bg-main-100 rounded-8 h-164 flex-center">
                                <img src="/courses/{{ $course->photo }}" alt="Course Image">
                            </a>
                            <div class="p-8">
                                <h5 class="mb-0">
                                    <a href="{{ route('course.show', $course->id) }}" class="hover-text-main-600">
                                        {{ $course->name }}
                                    </a>
                                </h5>
                                <p>{{ $course->desc }}</p>
                                <a href="{{ route('course.show', $course->id) }}"
                                   class="mt-24 btn btn-outline-main rounded-pill py-9 w-100">عرض التفاصيل</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-dynamic">لا يوجد كورسات مرتبطة بسنتك الدراسية حالياً.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection

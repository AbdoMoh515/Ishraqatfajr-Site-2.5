@extends('layouts.Home')

@section('content')
    <div class="th-hero-wrapper hero-style4">
        <div class="container">
            <div class="row align-items-center">
                {{-- Static site logo - This correctly uses asset() as it's part of the code --}}
                <div class="col-md-6 col-lg-6 mb-4 mb-md-0 hero-content-col">
                    <div class="hero-img-container">
                        <img src="{{ asset('logo.png') }}" alt="شعار إشراقة فجر">
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 hero-content-col">
                    <div class="hero-text-content">
                        <h2 class="hero-title text-dynamic">...إشراقةُ فجرٍ</h2>
                        <h2 class="hero-title text-dynamic">تُوقظُ الهمّة، وتُنيرُ القمّة</h2>
                        @auth
                            <a href="{{ route('dashboard') }}" class="th-btn btn-auth-primary">ابدأ التعلم</a>
                        @else
                            <a href="{{ route('register') }}" class="th-btn btn-auth-primary">ابدأ التعلم</a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Supporters Section --}}
    <section class="section-padding bg-light card-dynamic-bg">
        <div class="container">
            <h2 class="text-center mb-5 section-title text-dynamic">داعمونا الكرام</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                @forelse ($supporters as $supporter)
                <div class="col">
                    <div class="card h-100 shadow-sm text-center border-0 card-dynamic-bg text-dynamic">
                        {{-- CORE CHANGE: Load supporter image from Google Cloud Storage --}}
                            <img src="{{ asset('images/supporters/' . $supporter->image) }}" class="card-img-top mx-auto mt-3 rounded-circle" alt="{{ $supporter->name }}" style="width: 120px; height: 120px; object-fit: cover;">                        <div class="card-body">
                            <h5 class="card-title">{{ $supporter->name }}</h5>
                            <p class="card-text text-muted" style="white-space: pre-line;">{{ $supporter->bio }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center text-dynamic">
                    <p>لا يوجد داعمون لعرضهم حالياً.</p>
                </div>
                @endforelse
            </div>
            <div class="text-center mt-5">
                <a href="{{ route('supporters.public') }}" class="btn btn-auth-primary px-4 py-2">عرض جميع الداعمين</a>
            </div>
        </div>
    </section>
{{-- Services Section --}}
<section class="section-padding card-dynamic-bg">
    <div class="container">
        <!-- Main Heading and Subheading -->
        <div class="text-center mb-5">
            <h2 class="section-title text-dynamic">خدماتنا</h2>
            <p class="text-muted text-dynamic">كل اللي هتحتاجه علشان تتفوق في دراستك، هنقدمه لك في مكان واحد:</p>
        </div>

        <!-- Cards Grid -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center">
            <!-- Card 1: Audio and Video Lectures -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #007bff; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        <h5 class="card-title text-dynamic">المحاضرة صوت وصورة</h5>
                        <p class="card-text text-muted">تسجيلات عالية الجودة للمحاضرات بالصوت والصورة، ومتاحة على يوتيوب.</p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Interactive Questions (MCQ) -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #28a745; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h5 class="card-title text-dynamic">نظام الأسئلة التفاعلي (MCQ)</h5>
                        <p class="card-text text-muted">اسئلة عن كل جزء في المنهج لاختبار نفسك.</p>
                    </div>
                </div>
            </div>

            <!-- Card 3: Summary Videos -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #ffc107; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h5 class="card-title text-dynamic">فيديوهات تلخيص</h5>
                        <p class="card-text text-muted">ملخصات لأهم النقاط في المحاضرات، يقدمها زملاءك الطلاب بأسلوب بسيط.</p>
                    </div>
                </div>
            </div>
            
            <!-- Card 4: Post-Lecture Quizzes -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #6f42c1; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-pencil-alt"></i>
                        </div>
                        <h5 class="card-title text-dynamic">كويزات بعد المحاضرة</h5>
                        <p class="card-text text-muted">أسئلة قصيرة من الدكتور مباشرة بعد المحاضرة لترسيخ المعلومة.</p>
                    </div>
                </div>
            </div>
            
            <!-- Card 5: Revision Camps -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #dc3545; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-campground"></i>
                        </div>
                        <h5 class="card-title text-dynamic">معسكرات مراجعة</h5>
                        <p class="card-text text-muted">فعاليات مكثفة قبل الامتحانات لمراجعة المنهج كامل.</p>
                    </div>
                </div>
            </div>

            <!-- Card 6: Interactive Student Community -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #17a2b8; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5 class="card-title text-dynamic">مجتمع طلابي متفاعل</h5>
                        <p class="card-text text-muted">حلقة وصل بين الدكاترة والطلاب، ومكان لتبادل المعرفة والخبرة.</p>
                    </div>
                </div>
            </div>

            <!-- Card 7: Weekly Quizzes and Prizes -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #6610f2; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h5 class="card-title text-dynamic">كويزات أسبوعية وجوائز</h5>
                        <p class="card-text text-muted">مسابقات تفاعلية كل خميس مع جوائز تشجيعية.</p>
                    </div>
                </div>
            </div>

            <!-- Card 8: Summaries and Mind Maps -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #20c997; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-sitemap"></i>
                        </div>
                        <h5 class="card-title text-dynamic">ملخصات وخرائط ذهنية</h5>
                        <p class="card-text text-muted">تبسيط المحاضرات في شكل خرائط ذهنية منظمة وسهلة الحفظ.</p>
                    </div>
                </div>
            </div>

            <!-- Card 9: LS Cast -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #fd7e14; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-microphone-alt"></i>
                        </div>
                        <h5 class="card-title text-dynamic">LS Cast</h5>
                        <p class="card-text text-muted">حلقات صوتية تعليمية تلخص المحاضرات وتشرحها بأسلوب سهل.</p>
                    </div>
                </div>
            </div>

            <!-- Card 10: Practical Files -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #e83e8c; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-flask"></i>
                        </div>
                        <h5 class="card-title text-dynamic">ملفات العملي</h5>
                        <p class="card-text text-muted">شرح مفصل لكل محتوى العملي.</p>
                    </div>
                </div>
            </div>

            <!-- Card 11: Past Years' Questions -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #6c757d; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-history"></i>
                        </div>
                        <h5 class="card-title text-dynamic">ملفات أسئلة السنين السابقة والمقالي</h5>
                        <p class="card-text text-muted">تجميع شامل لأسئلة السنوات السابقة مع الإجابات واسئلة المقالي.</p>
                    </div>
                </div>
            </div>

            <!-- Card 12: Important Questions' Solutions -->
            <div class="col">
                <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                    <div class="card-body text-center">
                        <div class="icon-container" style="color: #343a40; font-size: 3em; margin-bottom: 15px;">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h5 class="card-title text-dynamic">شرح لحل الأسئلة المهمة</h5>
                        <p class="card-text text-muted">تدريب عملي على طريقة حل الأسئلة خطوة بخطوة.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Statistics Section --}}
<div class="counter-sec2 space-top-extra space-bottom-extra">
    <div class="container">
        <div class="counter-card-wrap" style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap;">
            <div class="counter-card text-center" style="flex: 1; min-width: 150px; max-width: 200px;">
                <div class="counter-icon" style="font-size: 3em; margin-bottom: 15px;">
                    <i class="far fa-file-alt"></i>
                </div>
                <h2 class="box-number">
                    +<span class="number">{{ 350 }}</span>
                </h2>
                <p class="box-text">ملف تعليمي</p>
            </div>
            <div class="counter-card text-center" style="flex: 1; min-width: 150px; max-width: 200px;">
                <div class="counter-icon" style="font-size: 3em; margin-bottom: 15px;">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h2 class="box-number">
                    +<span class="number">{{ 6000 }}</span>
                </h2>
                <p class="box-text">سؤال </p>
            </div>
            <div class="counter-card text-center" style="flex: 1; min-width: 150px; max-width: 200px;">
                <div class="counter-icon" style="font-size: 3em; margin-bottom: 15px;">
                    <i class="fa-regular fa-file-audio"></i>
                </div>
                <h2 class="box-number">
                    +<span class="number">{{ 750 }}</span>
                </h2>
                <p class="box-text">ريكورد</p>
            </div>
            <div class="counter-card text-center" style="flex: 1; min-width: 150px; max-width: 200px;">
                <div class="counter-icon" style="font-size: 3em; margin-bottom: 15px;">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h2 class="box-number">
                    +<span class="number">{{ 200 }}</span>
                </h2>
                <p class="box-text"> إختبار</p>
            </div>
            <div class="counter-card text-center" style="flex: 1; min-width: 150px; max-width: 200px;">
                <div class="counter-icon" style="font-size: 3em; margin-bottom: 15px;">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h2 class="box-number">
                    +<span class="number">{{ 1000 }}</span>
                </h2>
                <p class="box-text">مستخدم </p>
            </div>
            <div class="counter-card text-center" style="flex: 1; min-width: 150px; max-width: 200px;">
                <div class="counter-icon" style="font-size: 3em; margin-bottom: 15px;">
                    <i class="fas fa-user-friends"></i>
                </div>
                <h2 class="box-number">
                    +<span class="number">{{ 50 }}</span>
                </h2>
                <p class="box-text">متطوع </p>
            </div>
        </div>
    </div>
</div>


    {{-- Latest Courses Section --}}
    <section class="section-padding">
        <div class="container">
            <h2 class="text-center mb-5 section-title text-dynamic">أحدث كورساتنا</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                @forelse ($latestCourses as $course)
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 card-dynamic-bg text-dynamic">
                        {{-- CORE CHANGE: Load course photo from Google Cloud Storage --}}
                        <img src="{{ asset('courses/' . $course->photo) }}" class="card-img-top" alt="{{ $course->name }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $course->name }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($course->desc, 100) }}</p>
                            <a href="{{ route('course.show', $course->id) }}" class="btn btn-auth-primary mt-3">تفاصيل الكورس</a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center text-dynamic">
                    <p>لا يوجد كورسات لعرضها حالياً.</p>
                </div>
                @endforelse
            </div>
            <div class="text-center mt-5">
                <a href="{{ route('public.courses') }}" class="btn btn-auth-primary px-4 py-2">عرض جميع الكورسات</a>
            </div>
        </div>
    </section>

@endsection

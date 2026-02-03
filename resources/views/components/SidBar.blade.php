<aside class="sidebar" style="z-index: 1050;"> {{-- Ensure sidebar is above other content --}}
    <!-- sidebar close btn -->
    <button type="button"
        class="w-24 h-24 text-gray-500 border border-gray-100 sidebar-close-btn hover-text-white
        hover-bg-main-600 text-md hover-border-main-600 d-xl-none d-flex flex-center
        rounded-circle position-absolute"
        style="z-index: 1060; cursor: pointer; top: 10px; right: 10px;"> {{-- Higher z-index, explicit position --}}
        <i class="ph ph-x"></i>
    </button>
    <!-- sidebar close btn -->

    <a href="{{route('home')}}"
        class="p-20 pb-10 text-center theme-bg sidebar__logo position-sticky inset-block-start-0 w-100 z-1">
        <img src="{{asset('logo.png')}}" alt="Logo" width="70" style="border-radius:100%">
    </a>

    <div class="overflow-y-auto sidebar-menu-wrapper scroll-sm">
        <div class="p-20 pt-10">
            <ul class="sidebar-menu">
                <li class="sidebar-menu__item">
                    <a href="{{ route('home') }}" class="sidebar-menu__link">
                        <span class="icon"><i class="ph ph-house"></i></span>
                        <span class="text"> الرئيسية</span>
                    </a>
                </li>
                <li class="sidebar-menu__item">
                    <a href="{{ route('dashboard') }}" class="sidebar-menu__link">
                        <span class="icon"><i class="ph ph-books"></i></span>
                        <span class="text"> جدولي وكورساتي</span>
                    </a>
                </li>
                @if (Auth::user()->type == 'admin' || Auth::user()->type == 'owner')
                    <li class="sidebar-menu__item">
                        <a href="{{ route('students.index') }}" class="sidebar-menu__link">
                            <span class="icon"><i class="ph ph-users-three"></i></span>
                            <span class="text">الطلاب</span>
                        </a>
                    </li>

                    <li class="sidebar-menu__item">
                        <a href="{{ route('courses.all') }}" class="sidebar-menu__link">
                            <span class="icon"><i class="ph ph-folder-plus"></i></span>
                            <span class="text">إضافة / تعديل الكورس </span>
                        </a>
                    </li>
                    <li class="sidebar-menu__item">
                        <a href="{{ route('lesson.index') }}" class="sidebar-menu__link">
                            <span class="icon"><i class="ph ph-calendar-plus"></i></span>
                            <span class="text">إضافة / تعديل العام الدراسي  </span>
                        </a>
                    </li>
                    <li class="sidebar-menu__item">
                        <a href="{{ route('modules.index') }}" class="sidebar-menu__link">
                            <span class="icon"><i class="ph ph-folder-simple-plus"></i></span>
                            <span class="text">إضافة / تعديل المواد </span>
                        </a>
                    </li>
                    <li class="sidebar-menu__item">
                        <a href="{{ route('admin.test_bank.index') }}" class="sidebar-menu__link">
                            <span class="icon"><i class="ph ph-seal-question"></i></span>
                            <span class="text">إضافة / تعديل بنك الأسئلة </span>
                        </a>
                    </li>
                    <li class="sidebar-menu__item">
                        <a href="{{ route('owner.dashboard_banners.index') }}" class="sidebar-menu__link">
                            <span class="icon"><i class="ph ph-seal-question"></i></span>
                            <span class="text">إضافة / تعديل الجدول الإسبوعي </span>
                        </a>
                    </li>
                    <li class="sidebar-menu__item">
                        <a href="{{ route('exams.index') }}" class="sidebar-menu__link">
                            <span class="icon"><i class="ph ph-seal-question"></i></span>
                            <span class="text">إضافة / تعديل الامتحانات </span>
                        </a>
                    </li>
                    <li class="sidebar-menu__item">
                        <a href="{{ route('audio.index') }}" class="sidebar-menu__link">
                            <span class="icon"><i class="ph ph-link"></i></span>
                            <span class="text">إضافة / تعديل الريكوردات</span>
                        </a>
                    </li>
                    <li class="sidebar-menu__item">
                        <a href="{{ route('foreign-links.index') }}" class="sidebar-menu__link">
                            <i class="ph ph-link"></i>
                            <span class="sidebar-menu__text">إدارة الروابط الخارجية</span>
                        </a>
                    </li>
                    <li class="sidebar-menu__item">
                        <a href="{{ route('video.index') }}" class="sidebar-menu__link">
                            <span class="icon"><i class="ph ph-youtube-logo"></i></span>
                            <span class="text">إضافة / تعديل الفيديوهات </span>
                        </a>
                    </li>
                    <li class="sidebar-menu__item">
                        <a href="{{ route('file.index') }}" class="sidebar-menu__link">
                            <span class="icon"><i class="ph ph-file-plus"></i></span>
                            <span class="text">إضافة / تعديل الملفات </span>
                        </a>
                    </li>
                    <li class="sidebar-menu__item">
                        <a href="{{ route('dashboard.supporters') }}" class="sidebar-menu__link">
                            <span class="icon" style="color: #000"><i class="ph ph-user-circle-plus"></i></span>
                            <span class="text">إضافة / تعديل الداعمين</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</aside>

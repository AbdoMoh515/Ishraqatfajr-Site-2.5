<div class="th-menu-wrapper">
    <div class="text-center th-menu-area">
        {{-- This button is inside the mobile menu and closes it --}}
        <button class="th-menu-toggle"><i class="fal fa-times"></i></button> 
        <div class="mobile-logo">
                        <a href="{{ route('home') }}"><img src="{{ asset('logo.png') }}" alt="إشراقة فجر" width="80"></a>
        </div>
        <div class="th-mobile-menu">
            <ul>
                {{-- روابط الموبايل الأساسية --}}
                <li>
                    <a class="text-dynamic" href="{{route('home')}}">الرئيسية</a>
                </li>
                <li>
                    <a class="text-dynamic" href="{{route('public.courses')}}">الكورسات</a>
                </li>
                <li>
                    <a class="text-dynamic" href="{{route('student.test_bank.index')}}">بنك الأسئلة</a>
                </li>
                <li>
                    <a class="text-dynamic" href="{{route('supporters.public')}}">من يدعمنا</a>
                </li>
                <li>
                    <a class="text-dynamic" href="{{route('contact')}}">تواصل معنا</a>
                </li>

                {{-- أزرار تسجيل الدخول/لوحة التحكم للموبايل --}}
                @auth
                <li class="style-mobile-menu-item">
                    <a href="{{ route('dashboard') }}" class="th-btn style-mobile-btn">لوحة التحكم</a>
                </li>
                @else
                <li class="style-mobile-menu-item">
                    <a href="{{ route('register.get') }}" class="th-btn style-mobile-btn">انشاء حساب</a>
                </li>
                <li class="style-mobile-menu-item">
                    <a href="{{ route('login.get') }}" class="th-btn style-mobile-btn">تسجيل الدخول</a>
                </li>
                @endauth

                {{-- زر تبديل الوضع للموبايل (داخل القائمة الجانبية) --}}
                <li class="style-mobile-menu-item">
                    <button id="modeToggleMobile" class="th-btn style-mobile-btn nav-mode-toggle-mobile">
                        <i class="fas fa-moon"></i> <span>تبديل الوضع</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</div>

<header class="th-header header-layout1 header-layout4">
    <div class="sticky-wrapper">
        <div class="menu-area">
            <div class="container d-flex justify-content-between align-items-center flex-nowrap">
                {{-- اللوجو على اليسار --}}
                <div class="header-logo-main flex-shrink-0">
                    <a href="{{route('home')}}"><img src="{{ asset ('logo.png') }}" alt="إشراقة فجر" width="100"></a>
                </div>

                {{-- الروابط في المنتصف --}}
                <nav class="main-menu flex-grow-1 text-center d-none d-lg-inline-block">
                    <ul>
                        <li>
                            <a href="{{route('contact')}}" class="text-dynamic">تواصل معنا</a>
                        </li>
                        <li>
                            <a href="{{route('supporters.public')}}">من يدعمنا</a>
                        </li>
                        <li>
                            <a class="text-dynamic" href="{{route('student.test_bank.index')}}">بنك الأسئلة</a>
                        </li>
                        <li>
                            <a class="text-dynamic" href="{{route('public.courses')}}">كل الكورسات</a>
                        </li>
                        <li>
                            <a class="text-dynamic" href="{{route('home')}}">الرئيسية</a>
                        </li>
                    </ul>
                </nav>

                {{-- أزرار تسجيل الدخول/انشاء حساب وتبديل الوضع على اليمين --}}
                <div class="header-button d-flex align-items-center flex-shrink-0">
                    @auth
                    <a href="{{ route('dashboard') }}" class="th-btn nav-desktop-btn">لوحة التحكم</a>
                    @else
                    <a href="{{ route('register.get') }}" class="th-btn nav-desktop-btn register-btn">انشاء حساب</a>
                    <a href="{{ route('login.get') }}" class="th-btn nav-desktop-btn login-btn">تسجيل الدخول</a>
                    @endauth

                    {{-- زر تبديل الوضع لسطح المكتب --}}
                    <button id="modeToggleDesktop" class="nav-mode-toggle d-none d-lg-inline-block ms-3">
                        <i class="fas fa-moon"></i>
                    </button>
                    {{-- زر فتح قائمة الموبايل (يظهر على الموبايل فقط) --}}
                    <button type="button" class="th-menu-toggle d-block d-lg-none ms-3"><i class="far fa-bars"></i></button>
                </div>
            </div>
        </div>
    </div>
</header>

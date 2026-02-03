<div class="gap-16 top-navbar flex-between">

    <div class="gap-16 flex-align">
        <!-- Toggle Button Start -->
        <button type="button" class="text-gray-500 toggle-btn d-xl-none d-flex text-26"><i
                class="ph ph-list"></i></button>
        <!-- Toggle Button End -->

        <form action="#" class="w-350 d-sm-block d-none">
            <div class="position-relative">
                <button type="submit" class="text-xl text-gray-100 input-icon d-flex pointer-event-none"><i
                        class="ph ph-magnifying-glass"></i></button>
                <input type="text" class="h-40 border-transparent form-control ps-40 focus-border-main-600 bg-main-50 rounded-pill placeholder-15" placeholder="Search...">
            </div>
        </form>
    </div>

    <div class="gap-16 flex-align">


      <!-- User Profile Start -->
<div class="dropdown">
    <button class="btn dropdown-toggle mode-toggle-btn text-dynamic" type="button" id="dropdownUserMenu" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="{{ Auth::user()->profile_photo_url ?? 'https://img.freepik.com/free-vector/businessman-character-avatar-isolated_24877-60111.jpg' }}" class="rounded-circle" width="32" height="32" alt="User">
        {{ Auth::user()->name }}
    </button>
    <ul class="dropdown-menu text-end" aria-labelledby="dropdownUserMenu">
        <li><a class="dropdown-item" href="{{ route('home') }}">الصفحة الرئيسية</a></li>
        <li><a class="dropdown-item" href="{{ route('profile') }}">الملف الشخصي</a></li>
        <li><button id="modeToggle" class="dropdown-item text-dynamic">تغيير الوضع</button></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">تسجيل الخروج</button>
            </form>
        </li>
    </ul>
</div>
<!-- User Profile End -->


    </div>
</div>

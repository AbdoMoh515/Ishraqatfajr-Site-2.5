<!DOCTYPE html>
<html lang="ar" >
<head>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-Q9YPZ9EQGD"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-Q9YPZ9EQGD');
</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>إِشْرَاقَةُ فَجْرٍ
    منصة طلابية تعليمية</title>

    <meta name="description" content="منصة طلابية تعليمية مُبتكرة لمساعدة طلاب الكليات الطبية.
    كورسات طبية، تم إعدادها لمساعدتك
    «إشراقةُ فجرٍ... تُوقظُ الهمّة، وتُنيرُ القمّة 🌄❤»
">

    {{-- NEW: Correct Favicon link --}}
    {{-- Assuming 'logo.png' is in your public directory --}}
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    {{-- OLD: Removed incorrect canonical link: <link rel="canonical" href="logo.png"> --}}

    <meta property="og:title" content="إِشْرَاقَةُ فَجْرٍ
منصة طلابية تعليمية">
    <meta property="og:description"  content="منصة طلابية تعليمية مُبتكرة لمساعدة طلاب الكليات الطبية.
    كورسات طبية، تم إعدادها لمساعدتك
    «إشراقةُ فجرٍ... تُوقظُ الهمّة، وتُنيرُ القمّة 🌄❤»">
    {{-- IMPORTANT: Change this to your actual website URL --}}
    <meta property="og:url" content="https://3mk.ishraqatfajr.com"> 
    <meta property="og:image" content="{{asset('logo.png')}}">
    <meta property="og:type" content="website">

    <link rel="stylesheet" href="{{asset('home/assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('home/assets/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('home/assets/css/magnific-popup.min.css')}}">
    <link rel="stylesheet" href="{{asset('home/assets/css/swiper-bundle.min.css')}}">
    <link rel="stylesheet" href="{{asset('home/assets/css/jquery.datetimepicker.min.css')}}">
    <link rel="stylesheet" href="{{asset('home/assets/css/style.css')}}">

</head>
<body>
    @include('components.HomeNav')

    {{-- محتوى قسم Hero --}}
    

    {{-- ***************************************************************** --}}
    {{-- تأكد من أن ما يلي هو الجزء الوحيد بعد قسم Hero وقبل الـ footer --}}
    {{-- أي كود آخر لقسم Hero يجب حذفه من هذا الملف. --}}
    @yield('content')
    {{-- ***************************************************************** --}}

    @include('components.HomeFooter')
    <script src="{{asset('js/theme.js') }}"></script>
    <script src="{{asset('home/assets/js/vendor/jquery-3.7.1.min.js')}}"></script>
    <script src="{{asset('home/assets/js/swiper-bundle.min.js')}}"></script>
    <script src="{{asset('home/assets/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('home/assets/js/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{asset('home/assets/js/jquery.counterup.min.js')}}"></script>
    <script src="{{asset('home/assets/js/jquery.datetimepicker.min.js')}}"></script>
    <script src="{{asset('home/assets/js/jquery-ui.min.js')}}"></script>
    <script src="{{asset('home/assets/js/imagesloaded.pkgd.min.js')}}"></script>
    <script src="{{asset('home/assets/js/isotope.pkgd.min.js')}}"></script>
    <script src="{{asset('home/assets/js/main.js')}}"></script>

    
</body>
</html>

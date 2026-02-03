<!DOCTYPE html>
<html lang="en" >

<head>
      <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-Q9YPZ9EQGD"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-Q9YPZ9EQGD');
</script>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @livewireStyles

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('dash/assets/css/bootstrap.min.css') }}">
    <!-- File upload CSS -->
    <link rel="stylesheet" href="{{ asset('dash/assets/css/file-upload.css') }}">
    <!-- Plyr CSS -->
    <link rel="stylesheet" href="{{ asset('dash/assets/css/plyr.css') }}">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
    <!-- Full Calendar CSS -->
    <link rel="stylesheet" href="{{ asset('dash/assets/css/full-calendar.css') }}">
    <!-- jQuery UI CSS -->
    <link rel="stylesheet" href="{{ asset('dash/assets/css/jquery-ui.css') }}">
    <!-- Editor Quill CSS -->
    <link rel="stylesheet" href="{{ asset('dash/assets/css/editor-quill.css') }}">
    <!-- Apex Charts CSS -->
    <link rel="stylesheet" href="{{ asset('dash/assets/css/apexcharts.css') }}">
    <!-- Calendar CSS -->
    <link rel="stylesheet" href="{{ asset('dash/assets/css/calendar.css') }}">
    <!-- jVector Map CSS -->
    <link rel="stylesheet" href="{{ asset('dash/assets/css/jquery-jvectormap-2.0.5.css') }}">
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('dash/assets/css/main.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.9.359/pdf.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap');
        * {
            font-family: "Cairo", system-ui !important;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body dir="rtl" >

    @include('components.SidBar')
    <div class="dashboard-main-wrapper">
        @include('components.DashNav')
        <div class="dashboard-body">
            @yield('content')
        </div>
    </div>

    <!-- jQuery -->
    <script src="{{ asset('dash/assets/js/jquery-3.7.1.min.js') }}"></script>
    <!-- Bootstrap Bundle JS -->
    <script src="{{ asset('dash/assets/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Phosphor JS -->
    <script src="{{ asset('dash/assets/js/phosphor-icon.js') }}"></script>
    <!-- File upload JS -->
    <script src="{{ asset('dash/assets/js/file-upload.js') }}"></script>
    <!-- Plyr JS -->
    <script src="{{ asset('dash/assets/js/plyr.js') }}"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <!-- Full Calendar JS -->
    <script src="{{ asset('dash/assets/js/full-calendar.js') }}"></script>
    <!-- jQuery UI JS -->
    <script src="{{ asset('dash/assets/js/jquery-ui.js') }}"></script>
    <!-- Editor Quill JS -->
    <script src="{{ asset('dash/assets/js/editor-quill.js') }}"></script>
    <!-- Apex Charts JS -->
    <script src="{{ asset('dash/assets/js/apexcharts.min.js') }}"></script>
    <!-- jVector Map JS -->
    <script src="{{ asset('dash/assets/js/jquery-jvectormap-2.0.5.min.js') }}"></script>
    <!-- jVector Map World JS -->
    <script src="{{ asset('dash/assets/js/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ asset('js/theme.js') }}"></script>   
    <!-- Main JS -->
    <script src="{{ asset('dash/assets/js/main.js') }}"></script>
    @livewireScripts




</body>

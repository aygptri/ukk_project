
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Peminjaman Alat-penalat</title>
    
    <link rel="shortcut icon" href="{{ asset('assets/logo.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/logo.png') }}" type="image/png">
    

  <link rel="stylesheet" crossorigin href="{{ asset('./assets/compiled/css/app.css')}}">
  <link rel="stylesheet" crossorigin href="{{ asset('./assets/compiled/css/app-dark.css')}}">
  <link rel="stylesheet" crossorigin href="{{ asset('./assets/compiled/css/iconly.css')}}">
</head>

<body>
    <script src="assets/static/js/initTheme.js"></script>
    <div id="app">
       @include('layouts.sidebar')

        </div>
        <div id="main">
            @include('layouts.header')
            

            @yield('content')

            @include('layouts.footer')
        </div>
    </div>
    <script src="{{ asset('assets/static/js/components/dark.js')}}"></script>
    <script src="{{ asset('crollbar/perfect-scrollbar.min.js')}}"></script>
    
    
    <script src="{{ asset('assets/compiled/js/app.js')}}"></script>

<script src="{{ asset('assets/extensions/apexcharts/apexcharts.min.js')}}"></script>
<script src="{{ asset('assets/static/js/pages/dashboard.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
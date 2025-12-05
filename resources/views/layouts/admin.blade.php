<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>ครัวคุณบีม ร้านอาหาร & จองอาหารออนไลน์</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('build/assets/main.css') }}" />
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>

    @include('layouts.nav_admin')
    <main class="py-4">
        @yield('content')
    </main>

    <footer class="footer mt-2">
        <p>&copy; 2024 ครัวคุณบีม. สงวนลิขสิทธิ์.</p>
        <div class="social-links">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-line"></i></a>
        </div>
    </footer>

    <script src="{{ asset('build/assets/main.js') }}"></script>

</body>

</html>

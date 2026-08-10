<!DOCTYPE html>
<html>
<head>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    <!-- Load Html5Qrcode library sebelum app.js -->
    <script src="https://unpkg.com/html5-qrcode"></script>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
    
</head>
<body>

    <div class="layout">

        @include('components.sidebar-kepsek')

        <div class="main">

            @include('components.navbar')

            <main class="main-content">
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>
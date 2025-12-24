<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bersenandung')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
</head>
<body class="@yield('body-class', '')">
    @yield('content')

    <script>
        // Global variables for all pages
        var API_URL = '/api';
        var token = localStorage.getItem('token');
        var role = localStorage.getItem('role');
        var user = JSON.parse(localStorage.getItem('user') || '{}');
    </script>
    
    @stack('scripts')
</body>
</html>

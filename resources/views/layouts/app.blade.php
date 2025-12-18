<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Company Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav>
        <a href="{{ route('company.dashboard') }}">Dashboard</a>
        <a href="{{ route('company.logout') }}">Logout</a>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>

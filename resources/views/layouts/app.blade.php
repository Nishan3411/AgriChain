<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AgriChain</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>
    @include('layouts.navbar')

    @if (request()->routeIs('home'))
        @yield('content')
    @else
        <div class="container">
            @yield('content')
        </div>
    @endif
</body>
</html>

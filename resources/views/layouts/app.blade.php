<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Agrichain</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

</head>
<body>
    @include('layouts.navbar')

    @if (Request::is('/')) 
        {{-- Home Page → full width --}}
        @yield('content')
    @else
        {{-- Other Pages → wrapped in container --}}
        <div class="container">
            @yield('content')
        </div>
    @endif
</body>
</html>

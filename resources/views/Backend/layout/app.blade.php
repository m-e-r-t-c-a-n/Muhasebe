<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Laravel Sayfa')</title>

    @include('Backend.partials.css')

</head>
<body class="vertical  dark">
    <div class="wrapper">
        @include('Backend.partials.navbar')
        @include('Backend.partials.aside')
        @yield('content')
    </div>
    @include('Backend.partials.js')
</body>
</html>

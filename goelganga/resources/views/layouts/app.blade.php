<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <head>
    <meta charset="UTF-8">


</head>
<body>

<div class="wrapper">

    {{-- Navbar --}}
    @include('partials.navbar')

    <div class="container">
        {{-- Sidebar --}}
        @include('partials.sidebar')

        {{-- Main Content --}}
        <main class="content">
            @yield('content')
        </main>
    </div>

</div>

</body>
</html>

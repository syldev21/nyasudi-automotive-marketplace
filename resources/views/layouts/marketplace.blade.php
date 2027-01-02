<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Nyasudi Automotive Marketplace')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900">

    @include('partials.navbar')

    <main class="min-h-[70vh]">
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>
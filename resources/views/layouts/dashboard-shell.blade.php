<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard | Nyasudi Automotive')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-900">

<div x-data="{ sidebarOpen: false }" class="min-h-screen lg:flex">

    {{-- Mobile overlay --}}
    <div
        x-show="sidebarOpen"
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/50 lg:hidden">
    </div>

    {{-- Sidebar --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-64 transform bg-slate-950 text-white transition-transform lg:static lg:translate-x-0">

        @if(auth()->user()?->isAdmin())
            @include('partials.admin-sidebar')
        @else
            @include('partials.dealer-sidebar')
        @endif

    </aside>

    {{-- Main area --}}
    <div class="min-w-0 flex-1">

        @include('partials.dashboard-topbar')

        <main class="mx-auto max-w-7xl p-4 md:p-8">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>
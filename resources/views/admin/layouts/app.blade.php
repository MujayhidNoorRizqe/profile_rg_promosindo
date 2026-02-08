<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f6f7fb] text-slate-900">
    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar')

        {{-- MAIN --}}
        <div class="flex-1 min-w-0">
            @include('admin.partials.topbar')

            <main class="p-5 md:p-8">
                @yield('content')
            </main>
        </div>

    </div>
</body>
</html>

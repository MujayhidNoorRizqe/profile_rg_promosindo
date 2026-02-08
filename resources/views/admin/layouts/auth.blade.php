<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Restu Guru Promosindo</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900">
    {{-- Background: soft gradient + subtle grid --}}
    <div class="absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-b from-white via-slate-50 to-slate-100"></div>
        <div class="absolute inset-0 opacity-[0.30]"
             style="background-image: radial-gradient(circle at 1px 1px, rgba(15,23,42,0.10) 1px, transparent 0); background-size: 24px 24px;">
        </div>
    </div>

    <main class="min-h-screen flex items-center justify-center p-6">
        @yield('content')
    </main>

    <footer class="py-6 text-center text-xs text-slate-500">
        © {{ date('Y') }} Restu Guru Promosindo
    </footer>
</body>
</html>

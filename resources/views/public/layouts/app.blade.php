<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Restu Guru Promosindo')</title>

    {{-- GOOGLE FONTS (Salsa + Comfortaa) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Salsa&family=Comfortaa:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- IMPORTANT: page-specific HEAD --}}
    @stack('head')

    {{-- Vite --}}
    @vite(['resources/css/app.css','resources/js/app.js'])

    <meta name="description" content="Restu Guru Promosindo — Percetakan & Advertising. Outdoor, Indoor, dan Multi. Banjarmasin, Martapura, Banjarbaru, Liang Anggang.">
</head>
<body class="bg-white text-slate-900">

    @include('public.partials.header')

    <main>
        @yield('content')
    </main>

    @include('public.partials.footer')

    {{-- IMPORTANT: page-specific scripts --}}
    @stack('scripts')

    {{-- Reveal Animation --}}
    <script>
        (function () {
            const reveals = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) {
                reveals.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });

            reveals.forEach(el => io.observe(el));
        })();
    </script>

</body>
</html>

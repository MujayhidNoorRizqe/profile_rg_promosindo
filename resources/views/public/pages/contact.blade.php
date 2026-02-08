@extends('public.layouts.app')

@push('head')
    {{-- Leaflet CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
          crossorigin="" />
@endpush

@section('title', 'Kontak — Restu Guru Promosindo')

@section('content')
    {{-- HERO CONTACT --}}
    <section class="section section-soft relative overflow-hidden">
        {{-- BRAND ACCENT (halus seperti Home/Services) --}}
        <div aria-hidden="true" class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-24 -left-24 h-80 w-80 rounded-full blur-3xl opacity-25"
                 style="background: var(--rg-blue)"></div>
            <div class="absolute -top-28 -right-28 h-96 w-96 rounded-full blur-3xl opacity-20"
                 style="background: var(--rg-red)"></div>
            <div class="absolute -bottom-24 left-1/3 h-96 w-96 rounded-full blur-3xl opacity-20"
                 style="background: var(--rg-yellow)"></div>
            <div class="absolute inset-0"
                 style="background: radial-gradient(circle at 20% 20%, rgba(44,170,225,.10), transparent 55%),
                                   radial-gradient(circle at 85% 25%, rgba(235,31,39,.08), transparent 55%),
                                   radial-gradient(circle at 55% 90%, rgba(251,237,28,.10), transparent 55%);">
            </div>
        </div>

        <div class="relative max-w-7xl mx-auto px-5">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- NOTE: kanan dihapus, jadi kolom kiri dibuat lebar --}}
                <div class="lg:col-span-12 reveal">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-gray-200 bg-white/70 text-sm">
                        <span class="h-2.5 w-2.5 rounded-full" style="background: var(--rg-blue)"></span>
                        <span class="text-slate-700 font-semibold">Kontak</span>
                    </div>

                    <h1 class="mt-5 font-hero text-4xl md:text-5xl leading-tight tracking-tight">
                        Kontak & Lokasi Cabang
                    </h1>

                    <p class="mt-4 text-muted max-w-3xl">
                        Untuk konsultasi cepat, hubungi WhatsApp. Untuk navigasi, klik cabang dan kamu akan diarahkan ke Google Maps.
                        Peta di bawah menampilkan pin cabang menggunakan <b>OpenStreetMap</b> (tanpa Google Maps API).
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="https://wa.me/6200000000000" target="_blank" class="btn-primary">WhatsApp</a>
                        <a href="{{ route('services') }}" class="btn-outline">Lihat Layanan</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CABANG + MAP --}}
    <section class="section">
        <div class="max-w-7xl mx-auto px-5">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- CABANG LIST --}}
                <div class="lg:col-span-5 reveal">
                    <h2 class="text-3xl font-bold tracking-tight">Cabang</h2>
                    <p class="mt-2 text-muted">Klik cabang untuk membuka lokasi di Google Maps.</p>

                    @php
                        $branches = [
    [
        'name' => 'Banjarmasin',
        'address' => 'RESTU GURU PROMOSINDO CAB. BANJARMASIN',
        'maps' => 'https://maps.app.goo.gl/KWdGgRuLqrT6PUBu7',

        // titik merah (sedikit di bawah huruf "A" pada teks Banjarmasin)
        'lat' => -3.3219,
        'lng' => 114.5936,
    ],
    [
        'name' => 'Banjarbaru',
        'address' => 'Restu Guru Promosindo Cabang Banjarbaru',
        'maps' => 'https://maps.app.goo.gl/nBeXZvwewtgYgkRP7',

        // titik ungu
        'lat' => -3.4427,
        'lng' => 114.8333,
    ],
    [
        'name' => 'Martapura',
        'address' => 'Restu Guru Promosindo Cabang Martapura',
        'maps' => 'https://maps.app.goo.gl/UTekboFjEoJ5sfx49',

        // titik hitam (di area Martapura, sedikit timur dari Banjarbaru)
        'lat' => -3.4109,
        'lng' => 114.8549,
    ],
    [
        'name' => 'Liang Anggang',
        'address' => 'RESTU GURU PROMOSINDO Cabang Liang Anggang',
        'maps' => 'https://maps.app.goo.gl/ukXksbSsxuy5bHUN6',

        // titik hijau (area Liang Anggang / sekitar bandara)
        'lat' => -3.4619,
        'lng' => 114.7616,
    ],
];

                    @endphp

                    <div class="mt-6 space-y-4">
                        @foreach ($branches as $i => $b)
                            <a href="{{ $b['maps'] }}" target="_blank" rel="noopener"
                               class="card p-5 block hover-lift reveal {{ $i === 0 ? '' : 'delay-100' }}">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $b['name'] }}</div>
                                        <div class="mt-1 text-sm text-muted">{{ $b['address'] }}</div>
                                    </div>
                                    <div class="text-sm font-semibold" style="color: var(--rg-blue)">Buka →</div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-6 card p-5">
                        <div class="text-sm text-muted">Butuh bantuan cepat?</div>
                        <div class="mt-2 flex gap-3">
                            <a href="https://wa.me/6200000000000" target="_blank" class="btn-primary">WhatsApp</a>
                            <a href="{{ route('services') }}" class="btn-outline">Layanan</a>
                        </div>
                    </div>
                </div>

                {{-- MAP --}}
                <div class="lg:col-span-7 reveal delay-200">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <h2 class="text-3xl font-bold tracking-tight">Peta</h2>
                            <p class="mt-2 text-muted">OpenStreetMap (tanpa API key) + pin tiap cabang.</p>
                        </div>
                    </div>

                    <div class="mt-6 card overflow-hidden">
                        <div id="branchMap" style="height:460px;width:100%;"></div>
                    </div>

                    <div id="mapFallback" class="mt-4 text-sm text-muted hidden">
                        Map gagal dimuat (Leaflet/tiles tidak ke-load). Cek koneksi internet atau blokir CDN.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- JSON DATA --}}
    <script type="application/json" id="branchesJson">{!! json_encode($branches, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    {{-- CTA --}}
    <section class="section section-soft">
        <div class="max-w-7xl mx-auto px-5">
            <div class="card p-7 md:p-10 reveal">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div>
                        <h3 class="text-2xl md:text-3xl font-bold tracking-tight">
                            Konsultasi cepat via WhatsApp
                        </h3>
                        <p class="mt-2 text-muted">
                            Kirim kebutuhan (Outdoor/Indoor/Multi), ukuran, dan jumlah—nanti kita bantu arahkan.
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <a href="https://wa.me/6200000000000" target="_blank" class="btn-primary">WhatsApp</a>
                        <a href="{{ route('home') }}" class="btn-outline">Kembali ke Home</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    {{-- Leaflet JS --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""></script>

    <script>
        (function () {
            var fallback = document.getElementById('mapFallback');
            var jsonEl = document.getElementById('branchesJson');
            var mapEl = document.getElementById('branchMap');

            if (!jsonEl || !mapEl) {
                if (fallback) fallback.classList.remove('hidden');
                return;
            }

            var branches = [];
            try { branches = JSON.parse(jsonEl.textContent || '[]'); } catch (e) {}

            if (!window.L) {
                if (fallback) fallback.classList.remove('hidden');
                return;
            }

            var map = L.map('branchMap', { scrollWheelZoom: false });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            var bounds = [];
            var brandBlue = (getComputedStyle(document.documentElement).getPropertyValue('--rg-blue').trim() || '#2caae1');

            function esc(s) {
                if (s === null || s === undefined) return '';
                return String(s)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            branches.forEach(function (b) {
                var lat = Number(b.lat);
                var lng = Number(b.lng);
                if (!isFinite(lat) || !isFinite(lng)) return;

                var html = ''
                    + '<div style="min-width:180px">'
                    + '<div style="font-weight:700;margin-bottom:6px;">' + esc(b.name) + '</div>'
                    + '<div style="font-size:12px;opacity:.85;margin-bottom:10px;">' + esc(b.address || '') + '</div>'
                    + '<a href="' + esc(b.maps) + '" target="_blank" rel="noopener"'
                    + ' style="display:inline-block;padding:8px 10px;border-radius:10px;'
                    + 'background:' + brandBlue + ';color:#fff;font-weight:700;text-decoration:none;font-size:12px;">'
                    + 'Buka di Google Maps →</a>'
                    + '</div>';

                L.marker([lat, lng]).addTo(map).bindPopup(html);
                bounds.push([lat, lng]);
            });

            if (bounds.length) map.fitBounds(bounds, { padding: [24, 24] });
            else map.setView([-3.35, 114.60], 11);
        })();
    </script>
@endpush

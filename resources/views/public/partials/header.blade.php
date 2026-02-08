{{-- resources/views/public/partials/header.blade.php --}}
@php
    $routeName = request()->route()?->getName();

    // mapping route -> highlight color (brand) agar "random" tapi tetap pakai warna brand
    // (tetap per halaman, tidak berubah setiap refresh)
    $brandMap = [
        'home'     => 'blue',
        'services' => 'red',
        'about'    => 'yellow',
        'contact'  => 'blue',
    ];

    $colorStyles = [
        'red' => [
            'bg' => 'rgba(235,31,39,.12)',
            'bd' => 'rgba(235,31,39,.28)',
            'tx' => 'var(--rg-red)',
        ],
        'yellow' => [
            'bg' => 'rgba(251,237,28,.18)',
            'bd' => 'rgba(251,237,28,.34)',
            'tx' => '#7a6b00', // supaya kebaca (kuning murni terlalu terang)
        ],
        'blue' => [
            'bg' => 'rgba(44,170,225,.14)',
            'bd' => 'rgba(44,170,225,.30)',
            'tx' => 'var(--rg-blue)',
        ],
    ];

    // helper active menu
    $isActive = function(string $name) use ($routeName) {
        return $routeName === $name;
    };

    // === LOGO SLOT (nanti dari admin) ===
    // Isi dari admin: simpan path di DB -> kirim ke view sebagai $brandLogo (contoh: "logos/logo.png")
    $brandLogo = $brandLogo ?? null; // <- sementara
    $brandLogoUrl = $brandLogo ? asset('storage/'.$brandLogo) : null;

    $items = [
        ['label' => 'Home',    'route' => 'home'],
        ['label' => 'Layanan', 'route' => 'services'],
        ['label' => 'Tentang', 'route' => 'about'],
        ['label' => 'Kontak',  'route' => 'contact'],
    ];
@endphp

<header class="w-full bg-white/80 backdrop-blur border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-5">
        <div class="h-16 flex items-center justify-between gap-6">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                @if($brandLogoUrl)
                    <img
                        src="{{ $brandLogoUrl }}"
                        alt="Logo Restu Guru Promosindo"
                        class="h-9 w-auto object-contain"
                    />
                @endif

                <div class="font-hero text-2xl tracking-tight leading-none">
                    <span style="color: var(--rg-blue)">Restu</span>
                    <span style="color: var(--rg-yellow)"> Guru</span>
                    <span style="color: var(--rg-red)"> Promosindo</span>
                </div>
            </a>

            {{-- Nav --}}
            <nav class="hidden md:flex items-center gap-2">
                @foreach($items as $it)
                    @php
                        $active = $isActive($it['route']);
                        $c = $colorStyles[$brandMap[$it['route']] ?? 'blue'];
                    @endphp

                    <a href="{{ route($it['route']) }}"
                       class="px-4 py-2 rounded-full text-sm font-semibold transition"
                       @if($active)
                           style="
                               background: {{ $c['bg'] }};
                               border: 1px solid {{ $c['bd'] }};
                               color: {{ $c['tx'] }};
                           "
                       @else
                           style="color: var(--rg-text);"
                       @endif
                    >
                        {{ $it['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Mobile --}}
            <div class="md:hidden">
                <details class="relative">
                    <summary class="list-none cursor-pointer select-none px-3 py-2 rounded-xl border border-gray-200 bg-white">
                        <span class="text-sm font-semibold">Menu</span>
                    </summary>

                    <div class="absolute right-0 mt-2 w-44 rounded-2xl border border-gray-200 bg-white shadow-lg p-2 z-50">
                        @foreach($items as $it)
                            @php
                                $active = $isActive($it['route']);
                                $c = $colorStyles[$brandMap[$it['route']] ?? 'blue'];
                            @endphp

                            <a href="{{ route($it['route']) }}"
                               class="block px-3 py-2 rounded-xl text-sm font-semibold transition"
                               @if($active)
                                   style="background: {{ $c['bg'] }}; border: 1px solid {{ $c['bd'] }}; color: {{ $c['tx'] }};"
                               @else
                                   style="color: var(--rg-text);"
                               @endif
                            >
                                {{ $it['label'] }}
                            </a>
                        @endforeach
                    </div>
                </details>
            </div>

        </div>
    </div>
</header>

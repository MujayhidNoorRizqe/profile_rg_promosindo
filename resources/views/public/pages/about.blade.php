@extends('public.layouts.app')

@section('title', 'Tentang — Restu Guru Promosindo')

@section('content')

    {{-- HERO ABOUT (with brand accent like Home/Services) --}}
    <section class="section section-soft relative overflow-hidden">
        {{-- brand accent backdrop --}}
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-40 -left-40 h-[520px] w-[520px] rounded-full blur-3xl opacity-25"
                 style="background: var(--rg-blue)"></div>
            <div class="absolute -top-20 -right-40 h-[520px] w-[520px] rounded-full blur-3xl opacity-20"
                 style="background: var(--rg-red)"></div>
            <div class="absolute -bottom-44 left-1/3 h-[520px] w-[520px] rounded-full blur-3xl opacity-18"
                 style="background: var(--rg-yellow)"></div>

            {{-- subtle grid --}}
            <div class="absolute inset-0 opacity-[0.06]"
                 style="background-image: linear-gradient(to right, #0f172a 1px, transparent 1px), linear-gradient(to bottom, #0f172a 1px, transparent 1px); background-size: 46px 46px;"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-5">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 reveal">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-gray-200 bg-white/70">
                        <span class="h-2.5 w-2.5 rounded-full" style="background: var(--rg-red)"></span>
                        <span class="text-sm font-semibold text-slate-700">Tentang Kami</span>
                    </div>

                    <h1 class="mt-5 font-hero text-4xl md:text-5xl leading-tight tracking-tight">
                        Restu Guru Promosindo
                    </h1>

                    <p class="mt-4 text-muted max-w-2xl">
                        Perusahaan percetakan dan advertising yang melayani kebutuhan promosi, branding,
                        dan materi pendukung usaha. Layanan kami terbagi dalam tiga kategori: <b>Outdoor</b>,
                        <b>Indoor</b>, dan <b>Multi</b>.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('services') }}" class="btn-primary">Lihat Layanan</a>
                        <a href="{{ route('contact') }}" class="btn-outline">Kontak</a>
                    </div>
                </div>

                <div class="lg:col-span-5 reveal delay-200">
                    <div class="card p-6">
                        <div class="text-sm text-muted">Fokus Layanan</div>

                        <div class="mt-4 space-y-4">
                            <div class="rounded-2xl border border-gray-200 bg-white/70 p-4">
                                <div class="flex items-start gap-3">
                                    <span class="mt-1 h-2.5 w-2.5 rounded-full" style="background: var(--rg-blue)"></span>
                                    <div>
                                        <div class="font-semibold">Outdoor</div>
                                        <div class="text-sm text-muted">Media promosi luar ruang.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-gray-200 bg-white/70 p-4">
                                <div class="flex items-start gap-3">
                                    <span class="mt-1 h-2.5 w-2.5 rounded-full" style="background: var(--rg-red)"></span>
                                    <div>
                                        <div class="font-semibold">Indoor</div>
                                        <div class="text-sm text-muted">Display & materi dalam ruangan.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-gray-200 bg-white/70 p-4">
                                <div class="flex items-start gap-3">
                                    <span class="mt-1 h-2.5 w-2.5 rounded-full" style="background: var(--rg-yellow)"></span>
                                    <div>
                                        <div class="font-semibold">Multi</div>
                                        <div class="text-sm text-muted">Cetak ukuran kecil & kemasan.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- NOTE REMOVED (as requested) --}}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- WHY CHOOSE US (Accordion style, compact) --}}
    <section class="section">
        <div class="max-w-7xl mx-auto px-5">
            <div class="reveal">
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight">Kenapa memilih kami</h2>
                <p class="mt-2 text-muted max-w-2xl">
                    Ringkas, jelas, dan bisa dibuka-tutup sesuai kebutuhan.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-5 reveal">
                    <div class="card p-6">
                        <div class="text-sm text-muted">Highlight</div>
                        <div class="mt-4 space-y-3 text-sm">
                            <div class="flex items-start gap-2">
                                <span class="mt-2 h-2 w-2 rounded-full" style="background: var(--rg-blue)"></span>
                                <span><b>Outdoor, Indoor, Multi</b> — pilihan kategori jelas.</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="mt-2 h-2 w-2 rounded-full" style="background: var(--rg-red)"></span>
                                <span><b>Proses rapi</b> — dari brief sampai finishing.</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="mt-2 h-2 w-2 rounded-full" style="background: var(--rg-yellow)"></span>
                                <span><b>Respons cepat</b> — konsultasi sebelum cetak.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 reveal delay-150">
                    <div class="card p-3 md:p-4">
                        <div class="space-y-3">
                            @php
                                $faqs = [
                                    ['q' => 'Presisi produksi', 'a' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
                                    ['q' => 'Pilihan material & ukuran', 'a' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minim veniam, quis nostrud exercitation ullamco.'],
                                    ['q' => 'Konsultasi sebelum cetak', 'a' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis aute irure dolor in reprehenderit in voluptate.'],
                                    ['q' => 'Dukungan untuk kebutuhan promosi', 'a' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Excepteur sint occaecat cupidatat non proident.'],
                                ];
                            @endphp

                            @foreach($faqs as $i => $faq)
                                <details class="group rounded-2xl border border-gray-200 bg-white/70 px-4 py-3">
                                    <summary class="cursor-pointer list-none flex items-center justify-between gap-4">
                                        <span class="font-semibold">
                                            <span class="inline-flex items-center gap-2">
                                                <span class="h-2 w-2 rounded-full"
                                                      style="background: {{ $i % 3 === 0 ? 'var(--rg-blue)' : ($i % 3 === 1 ? 'var(--rg-red)' : 'var(--rg-yellow)') }}"></span>
                                                {{ $faq['q'] }}
                                            </span>
                                        </span>

                                        <span class="shrink-0 inline-flex items-center justify-center h-8 w-8 rounded-full border border-gray-200 bg-white transition-transform duration-300 group-open:rotate-45"
                                              aria-hidden="true">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                                <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </span>
                                    </summary>

                                    <div class="pt-3 text-sm text-muted leading-relaxed">
                                        {{ $faq['a'] }}
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- OWNER PROFILE --}}
    <section class="section section-soft">
        <div class="max-w-7xl mx-auto px-5">
            <div class="card p-6 md:p-10 reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-5">
                        {{-- photo placeholder (nanti dari admin) --}}
                        <div class="rounded-3xl overflow-hidden border border-gray-200 bg-white/60">
                            <div class="aspect-[4/3] flex items-center justify-center text-sm text-muted"
                                 style="background: radial-gradient(1200px 600px at 20% 20%, rgba(55,171,225,0.18), transparent 45%),
                                                radial-gradient(1200px 600px at 80% 20%, rgba(235,31,39,0.12), transparent 45%),
                                                radial-gradient(1200px 600px at 50% 90%, rgba(251,237,28,0.12), transparent 45%);">
                                Foto Owner (nanti dari admin)
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="text-sm text-muted">Profile Owner</div>
                        <h3 class="mt-2 text-2xl md:text-3xl font-bold tracking-tight">Message</h3>
                        <p class="mt-3 text-muted leading-relaxed">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt
                            ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.
                        </p>

                        <div class="mt-6">
                            <div class="text-lg font-semibold">Nama Owner (Dummy)</div>
                            <div class="text-sm text-muted">Restu Guru Promosindo</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SEJARAH + VISI MISI --}}
    <section class="section">
        <div class="max-w-7xl mx-auto px-5">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-6 reveal">
                    <div class="card p-6 md:p-8">
                        <h3 class="text-2xl font-bold tracking-tight">Sejarah Perusahaan</h3>
                        <p class="mt-3 text-muted leading-relaxed">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque habitant morbi
                            tristique senectus et netus et malesuada fames ac turpis egestas. Integer non.
                        </p>
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                            <div class="rounded-2xl border border-gray-200 bg-white/70 p-4">
                                <div class="font-semibold">Awal Berdiri</div>
                                <div class="text-muted mt-1">Lorem ipsum (tahun dummy)</div>
                            </div>
                            <div class="rounded-2xl border border-gray-200 bg-white/70 p-4">
                                <div class="font-semibold">Perkembangan</div>
                                <div class="text-muted mt-1">Lorem ipsum (ringkas)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 reveal delay-150">
                    <div class="card p-6 md:p-8">
                        <h3 class="text-2xl font-bold tracking-tight">Visi & Misi</h3>

                        <div class="mt-4 grid grid-cols-1 gap-3">
                            <div class="rounded-2xl border border-gray-200 bg-white/70 p-4">
                                <div class="inline-flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background: var(--rg-blue)"></span>
                                    <div class="font-semibold">Visi</div>
                                </div>
                                <p class="mt-2 text-sm text-muted leading-relaxed">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-gray-200 bg-white/70 p-4">
                                <div class="inline-flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background: var(--rg-red)"></span>
                                    <div class="font-semibold">Misi</div>
                                </div>
                                <ul class="mt-2 text-sm text-muted list-disc pl-5 space-y-1">
                                    <li>Lorem ipsum dolor sit amet.</li>
                                    <li>Consectetur adipiscing elit.</li>
                                    <li>Sed do eiusmod tempor incididunt.</li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PETINGGI PERUSAHAAN --}}
    <section class="section section-soft">
        <div class="max-w-7xl mx-auto px-5">
            <div class="reveal">
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight">Petinggi Perusahaan</h2>
                <p class="mt-2 text-muted max-w-2xl">
                    Default 3 orang dulu (nanti bisa ditambah dari admin).
                </p>
            </div>

            @php
                $leaders = [
                    ['name' => 'Nama 1 (Dummy)', 'role' => 'Direktur'],
                    ['name' => 'Nama 2 (Dummy)', 'role' => 'Manajer Operasional'],
                    ['name' => 'Nama 3 (Dummy)', 'role' => 'Kepala Produksi'],
                ];
            @endphp

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($leaders as $idx => $p)
                    <div class="card p-6 reveal {{ $idx === 1 ? 'delay-100' : ($idx === 2 ? 'delay-200' : '') }}">
                        <div class="rounded-2xl overflow-hidden border border-gray-200 bg-white/70">
                            <div class="aspect-[4/3] flex items-center justify-center text-sm text-muted"
                                 style="background: radial-gradient(800px 400px at 20% 20%, rgba(55,171,225,0.16), transparent 55%),
                                                radial-gradient(800px 400px at 80% 20%, rgba(235,31,39,0.10), transparent 55%),
                                                radial-gradient(800px 400px at 50% 90%, rgba(251,237,28,0.10), transparent 55%);">
                                Foto (nanti dari admin)
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="font-semibold text-lg">{{ $p['name'] }}</div>
                            <div class="text-sm text-muted">{{ $p['role'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CLIENT LOGOS (marquee) --}}
    <section class="section">
        <div class="max-w-7xl mx-auto px-5">
            <div class="reveal">
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight">Client</h2>
                <p class="mt-2 text-muted max-w-2xl">
                    Logo dummy dulu, nanti bisa diganti dari admin.
                </p>
            </div>

            @php
                $clients = [
                    'Client A', 'Client B', 'Client C', 'Client D', 'Client E', 'Client F'
                ];
            @endphp

            <div class="mt-8 card p-4 md:p-6 overflow-hidden reveal">
                <div class="rg-marquee">
                    <div class="rg-marquee__track">
                        @foreach(array_merge($clients, $clients) as $c)
                            <div class="rg-logo">
                                {{ $c }}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- local styles for marquee only (no global side effects) --}}
            <style>
                .rg-marquee { width: 100%; overflow: hidden; }
                .rg-marquee__track {
                    display: flex;
                    gap: 28px;
                    align-items: center;
                    width: max-content;
                    animation: rg_marquee 18s linear infinite;
                }
                .rg-logo{
                    height: 56px;
                    min-width: 160px;
                    padding: 0 18px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    border: 1px solid rgba(148,163,184,.45);
                    border-radius: 16px;
                    background: rgba(255,255,255,.7);
                    color: rgba(15,23,42,.55);
                    font-weight: 700;
                    letter-spacing: .2px;
                    user-select: none;
                    filter: grayscale(1);
                    opacity: .85;
                }
                .rg-logo:hover{ filter: grayscale(.2); opacity: 1; }
                @keyframes rg_marquee {
                    from { transform: translateX(0); }
                    to   { transform: translateX(-50%); }
                }
                @media (prefers-reduced-motion: reduce) {
                    .rg-marquee__track { animation: none; }
                }
            </style>
        </div>
    </section>

@endsection

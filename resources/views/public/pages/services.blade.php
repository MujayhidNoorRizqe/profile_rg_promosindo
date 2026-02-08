@extends('public.layouts.app')

@section('title', 'Layanan — Restu Guru Promosindo')

@section('content')

    {{-- HERO SERVICES --}}
    <section class="section section-soft relative overflow-hidden">
        {{-- Aksen brand halus (mirip home) --}}
        <div class="pointer-events-none absolute inset-0">
            {{-- Blue blur --}}
            <div class="absolute -left-24 -top-24 h-[420px] w-[420px] rounded-full blur-3xl opacity-25"
                 style="background: var(--rg-blue);"></div>

            {{-- Red blur --}}
            <div class="absolute -right-24 -top-28 h-[520px] w-[520px] rounded-full blur-3xl opacity-20"
                 style="background: var(--rg-red);"></div>

            {{-- Yellow blur --}}
            <div class="absolute left-1/2 -bottom-40 h-[560px] w-[560px] -translate-x-1/2 rounded-full blur-3xl opacity-20"
                 style="background: var(--rg-yellow);"></div>

            {{-- Soft grid overlay (sangat halus) --}}
            <div class="absolute inset-0 opacity-[0.06]"
                 style="background-image: radial-gradient(#0f172a 1px, transparent 1px); background-size: 22px 22px;"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-5">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 reveal">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-gray-200 bg-white/70">
                        <span class="h-2.5 w-2.5 rounded-full" style="background: var(--rg-blue)"></span>
                        <span class="text-sm font-semibold text-slate-700">Layanan</span>
                    </div>

                    <h1 class="mt-5 font-hero text-4xl md:text-5xl leading-tight tracking-tight">
                        Layanan Percetakan & Advertising
                    </h1>

                    <p class="mt-4 text-muted max-w-2xl">
                        Kami menyediakan layanan cetak dan promosi yang terbagi dalam tiga kategori utama:
                        <b>Outdoor</b>, <b>Indoor</b>, dan <b>Multi</b>.
                        Setiap kategori dirancang agar sesuai dengan kebutuhan promosi dan branding usaha.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="https://wa.me/6200000000000" target="_blank" class="btn-primary">Konsultasi WhatsApp</a>
                        <a href="{{ route('contact') }}" class="btn-outline">Kontak</a>
                    </div>
                </div>

                <div class="lg:col-span-5 reveal delay-200">
                    <div class="card p-6">
                        <div class="text-sm text-muted">Ringkasan</div>
                        <ul class="mt-4 space-y-3 text-sm">
                            <li class="flex items-start gap-2">
                                <span class="h-2 w-2 rounded-full mt-2" style="background: var(--rg-blue)"></span>
                                <span><b>Outdoor</b> — media promosi luar ruang</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="h-2 w-2 rounded-full mt-2" style="background: var(--rg-red)"></span>
                                <span><b>Indoor</b> — display & materi dalam ruangan</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="h-2 w-2 rounded-full mt-2" style="background: var(--rg-yellow)"></span>
                                <span><b>Multi</b> — cetak ukuran kecil & kemasan</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- WHY CHOOSE US --}}
    <section class="section section-soft">
        <div class="max-w-7xl mx-auto px-5">
            <div class="reveal">
                <h2 class="text-3xl font-bold tracking-tight">Kenapa Pilih Kami</h2>
                <p class="mt-2 text-muted max-w-2xl">
                    Beberapa alasan yang membuat layanan Restu Guru Promosindo nyaman dipilih untuk kebutuhan cetak & promosi.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="card p-6 reveal" style="border-top: 3px solid var(--rg-blue);">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image (nanti dari admin)
                        </div>
                    </div>
                    <h3 class="font-semibold">Presisi</h3>
                    <p class="mt-2 text-sm text-muted">
                        Detail cetak diperhatikan agar hasil rapi dan konsisten untuk kebutuhan promosi.
                    </p>
                </div>

                <div class="card p-6 reveal delay-100" style="border-top: 3px solid var(--rg-red);">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image (nanti dari admin)
                        </div>
                    </div>
                    <h3 class="font-semibold">Proses Cepat</h3>
                    <p class="mt-2 text-sm text-muted">
                        Alur kerja jelas dari desain hingga produksi, supaya pengerjaan terasa lebih lancar.
                    </p>
                </div>

                <div class="card p-6 reveal delay-200" style="border-top: 3px solid var(--rg-yellow);">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image (nanti dari admin)
                        </div>
                    </div>
                    <h3 class="font-semibold">Cabang Mudah Dijangkau</h3>
                    <p class="mt-2 text-sm text-muted">
                        Tersedia di beberapa area untuk memudahkan koordinasi dan kebutuhan cetak.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- OUTDOOR --}}
    <section class="section">
        <div class="max-w-7xl mx-auto px-5">
            <div class="reveal">
                <h2 class="text-3xl font-bold tracking-tight">Outdoor</h2>
                <p class="mt-2 text-muted max-w-2xl">
                    Media promosi luar ruang dengan ukuran fleksibel dan material yang dapat disesuaikan
                    dengan kebutuhan promosi usaha.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="card p-6 reveal">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Outdoor (nanti dari admin)
                        </div>
                    </div>

                    <h3 class="font-semibold">Banner / Spanduk</h3>
                    <p class="mt-2 text-sm text-muted">
                        Media promosi utama untuk kegiatan luar ruang, event, dan branding toko.
                    </p>
                </div>

                <div class="card p-6 reveal delay-100">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Outdoor (nanti dari admin)
                        </div>
                    </div>

                    <h3 class="font-semibold">X-Banner / Roll Banner</h3>
                    <p class="mt-2 text-sm text-muted">
                        Solusi praktis untuk promosi indoor maupun outdoor yang mudah dipindahkan.
                    </p>
                </div>

                <div class="card p-6 reveal delay-200">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Outdoor (nanti dari admin)
                        </div>
                    </div>

                    <h3 class="font-semibold">Signage / Neon Box</h3>
                    <p class="mt-2 text-sm text-muted">
                        Media visual permanen untuk identitas usaha (opsional sesuai kebutuhan).
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- INDOOR --}}
    <section class="section section-soft">
        <div class="max-w-7xl mx-auto px-5">
            <div class="reveal">
                <h2 class="text-3xl font-bold tracking-tight">Indoor</h2>
                <p class="mt-2 text-muted max-w-2xl">
                    Kebutuhan cetak untuk penggunaan dalam ruangan seperti toko, kantor,
                    pameran, dan event.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="card p-6 reveal">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Indoor (nanti dari admin)
                        </div>
                    </div>

                    <h3 class="font-semibold">Poster / Backdrop</h3>
                    <p class="mt-2 text-sm text-muted">
                        Media promosi visual untuk display produk, event, dan kampanye.
                    </p>
                </div>

                <div class="card p-6 reveal delay-100">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Indoor (nanti dari admin)
                        </div>
                    </div>

                    <h3 class="font-semibold">Display / Standing</h3>
                    <p class="mt-2 text-sm text-muted">
                        Media penunjang promosi di area indoor dengan desain custom.
                    </p>
                </div>

                <div class="card p-6 reveal delay-200">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Indoor (nanti dari admin)
                        </div>
                    </div>

                    <h3 class="font-semibold">Akrilik / Board</h3>
                    <p class="mt-2 text-sm text-muted">
                        Media cetak dengan bahan akrilik atau board untuk tampilan profesional.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- MULTI --}}
    <section class="section">
        <div class="max-w-7xl mx-auto px-5">
            <div class="reveal">
                <h2 class="text-3xl font-bold tracking-tight">Multi</h2>
                <p class="mt-2 text-muted max-w-2xl">
                    Produk cetak ukuran kecil untuk kebutuhan branding harian dan kemasan.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="card p-6 reveal">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Multi (nanti dari admin)
                        </div>
                    </div>

                    <h3 class="font-semibold">Stiker / Label</h3>
                    <p class="mt-2 text-sm text-muted">
                        Cocok untuk kemasan produk, promosi, dan identitas merek.
                    </p>
                </div>

                <div class="card p-6 reveal delay-100">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Multi (nanti dari admin)
                        </div>
                    </div>

                    <h3 class="font-semibold">Kartu Nama</h3>
                    <p class="mt-2 text-sm text-muted">
                        Identitas profesional untuk menunjang komunikasi bisnis.
                    </p>
                </div>

                <div class="card p-6 reveal delay-200">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Multi (nanti dari admin)
                        </div>
                    </div>

                    <h3 class="font-semibold">Brosur / Flyer</h3>
                    <p class="mt-2 text-sm text-muted">
                        Media informasi dan promosi yang praktis dibagikan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="section">
        <div class="max-w-7xl mx-auto px-5">
            <div class="card p-8 md:p-10 reveal">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div>
                        <h3 class="text-2xl md:text-3xl font-bold tracking-tight">
                            Butuh layanan cetak & promosi?
                        </h3>
                        <p class="mt-2 text-muted">
                            Konsultasikan kebutuhan Outdoor, Indoor, atau Multi bersama kami.
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <a href="https://wa.me/6200000000000" target="_blank" class="btn-primary">WhatsApp</a>
                        <a href="{{ route('contact') }}" class="btn-outline">Kontak</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

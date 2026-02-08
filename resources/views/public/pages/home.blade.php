{{-- resources/views/public/pages/home.blade.php --}}
@extends('public.layouts.app')

@section('title', 'Home — Restu Guru Promosindo')

@section('content')
    {{-- HERO --}}
    <section class="hero-wrap">
        <div class="hero-blob blob-blue"></div>
        <div class="hero-blob blob-red"></div>
        <div class="hero-blob blob-yellow"></div>
        <div class="hero-grid"></div>

        <div class="max-w-7xl mx-auto px-5 pt-12 md:pt-16 pb-12 md:pb-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                {{-- LEFT --}}
                <div class="lg:col-span-7 reveal">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-gray-200 bg-white/70">
                        <span class="h-2.5 w-2.5 rounded-full" style="background: var(--rg-yellow)"></span>
                        <span class="text-sm font-semibold text-slate-700">Percetakan • Advertising</span>
                    </div>

                    {{-- (3) Nama perusahaan pakai warna brand seperti navbar --}}
                    <h1 class="mt-5 font-hero text-5xl md:text-6xl leading-[1.02] tracking-tight">
                        <span style="color: var(--rg-blue)">Restu</span>
                        <span style="color: var(--rg-yellow)"> Guru</span><br class="hidden sm:block">
                        <span style="color: var(--rg-red)">Promosindo</span>
                    </h1>

                    <p class="mt-4 text-base md:text-lg text-muted max-w-2xl">
                        Solusi cetak dan promosi untuk kebutuhan <b>Outdoor</b>, <b>Indoor</b>, dan <b>Multi</b>
                        (barang kecil seperti stiker dan lainnya).
                    </p>

                    {{-- (2) Hapus tombol WhatsApp & Kontak di bawah teks (sisakan Lihat Layanan) --}}
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('services') }}" class="btn-primary">Lihat Layanan</a>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-2 text-sm">
                        <span class="text-muted">Cabang:</span>
                        <span class="px-3 py-1 rounded-full border border-gray-200 bg-white/70 font-semibold">Banjarmasin</span>
                        <span class="px-3 py-1 rounded-full border border-gray-200 bg-white/70 font-semibold">Martapura</span>
                        <span class="px-3 py-1 rounded-full border border-gray-200 bg-white/70 font-semibold">Banjarbaru</span>
                        <span class="px-3 py-1 rounded-full border border-gray-200 bg-white/70 font-semibold">Liang Anggang</span>
                    </div>

                    {{-- (1) Hilangkan list produk -> sisakan Outdoor / Indoor / Multi saja --}}
                    <div class="mt-10 flex flex-wrap gap-4 text-sm text-muted">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full" style="background: var(--rg-blue)"></span>
                            <span>Outdoor</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full" style="background: var(--rg-red)"></span>
                            <span>Indoor</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full" style="background: var(--rg-yellow)"></span>
                            <span>Multi</span>
                        </div>
                    </div>
                </div>

                {{-- RIGHT --}}
                <div class="lg:col-span-5 reveal delay-200">
                    <div class="hero-panel p-6 md:p-7">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="text-sm text-muted">Ringkasan Layanan</div>
                                <div class="mt-1 text-lg font-bold tracking-tight">Pilih kategori sesuai kebutuhan</div>
                            </div>
                            <a href="{{ route('services') }}" class="text-sm font-semibold link">Detail →</a>
                        </div>

                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-3">
                            {{-- (1) Hilangkan list produk -> sisakan label kategori saja --}}
                            <div class="card p-4 border-accent-blue">
                                <div class="text-sm font-bold">Outdoor</div>
                            </div>
                            <div class="card p-4 border-accent-red">
                                <div class="text-sm font-bold">Indoor</div>
                            </div>
                            <div class="card p-4 border-accent-yellow">
                                <div class="text-sm font-bold">Multi</div>
                            </div>
                        </div>

                        <div class="mt-5 card p-4">
                            <div class="text-sm text-muted">Akses cepat</div>
                            <div class="mt-2 flex flex-wrap gap-3">
                                <a href="https://wa.me/6200000000000" target="_blank" class="btn-primary">WhatsApp</a>
                                <a href="{{ route('contact') }}" class="btn-outline">Lihat Kontak</a>
                            </div>
                        </div>

                        <div class="mt-4 text-xs text-muted">
                            *Nomor WhatsApp masih dummy, nanti bisa diganti.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION: LAYANAN UTAMA --}}
    <section class="section">
        <div class="max-w-7xl mx-auto px-5">
            <div class="reveal">
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight">Layanan Utama</h2>
                <p class="mt-2 text-muted max-w-2xl">
                    Kami fokus pada tiga kategori layanan agar pemilihan kebutuhan cetak dan promosi lebih jelas.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-5">
                {{-- Outdoor --}}
                <div class="card p-6 reveal">
                    {{-- (2) Tambahkan gambar per layanan (placeholder, nanti upload dari admin) --}}
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Outdoor (nanti dari admin)
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full" style="background: var(--rg-blue)"></span>
                        <h3 class="text-lg font-bold">Outdoor</h3>
                    </div>
                    <p class="mt-3 text-sm text-muted">
                        Media promosi luar ruang dengan ukuran fleksibel dan material sesuai kebutuhan.
                    </p>

                    {{-- (1) Hilangkan list produk --}}
                    <div class="mt-5">
                        <a href="{{ route('services') }}" class="text-sm font-semibold link">Lihat detail →</a>
                    </div>
                </div>

                {{-- Indoor --}}
                <div class="card p-6 reveal delay-100">
                    {{-- (2) Tambahkan gambar per layanan (placeholder, nanti upload dari admin) --}}
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Indoor (nanti dari admin)
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full" style="background: var(--rg-red)"></span>
                        <h3 class="text-lg font-bold">Indoor</h3>
                    </div>
                    <p class="mt-3 text-sm text-muted">
                        Kebutuhan cetak indoor untuk display toko, event, kantor, dan materi promosi.
                    </p>

                    {{-- (1) Hilangkan list produk --}}
                    <div class="mt-5">
                        <a href="{{ route('services') }}" class="text-sm font-semibold link">Lihat detail →</a>
                    </div>
                </div>

                {{-- Multi --}}
                <div class="card p-6 reveal delay-200">
                    {{-- (2) Tambahkan gambar per layanan (placeholder, nanti upload dari admin) --}}
                    <div class="mb-4 overflow-hidden rounded-2xl border border-gray-200 bg-white/70">
                        <div class="aspect-[16/10] w-full flex items-center justify-center text-xs text-muted">
                            Image Multi (nanti dari admin)
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full" style="background: var(--rg-yellow)"></span>
                        <h3 class="text-lg font-bold">Multi</h3>
                    </div>
                    <p class="mt-3 text-sm text-muted">
                        Produk cetak ukuran kecil untuk kebutuhan branding harian dan kemasan.
                    </p>

                    {{-- (1) Hilangkan list produk --}}
                    <div class="mt-5">
                        <a href="{{ route('services') }}" class="text-sm font-semibold link">Lihat detail →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION: TENTANG SINGKAT --}}
    <section class="section section-soft">
        <div class="max-w-7xl mx-auto px-5">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-6 reveal">
                    <h2 class="text-3xl md:text-4xl font-bold tracking-tight">Tentang Kami</h2>
                    <p class="mt-3 text-muted max-w-xl">
                        <b>Restu Guru Promosindo</b> bergerak di bidang percetakan dan advertising.
                        Kami melayani kebutuhan cetak untuk promosi, branding, dan materi pendukung usaha.
                    </p>
                    <div class="mt-6 flex gap-3">
                        <a href="{{ route('about') }}" class="btn-primary">Baca Selengkapnya</a>
                        <a href="{{ route('contact') }}" class="btn-outline">Kontak</a>
                    </div>
                </div>

                <div class="lg:col-span-6 reveal delay-200">
                    <div class="card p-6">
                        <div class="text-sm text-muted">Cakupan Cabang</div>
                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            {{-- Hapus teks bawah nama cabang (sisakan nama saja) --}}
                            <div class="card p-4 hover-lift">
                                <div class="font-semibold">Banjarmasin</div>
                            </div>
                            <div class="card p-4 hover-lift">
                                <div class="font-semibold">Martapura</div>
                            </div>
                            <div class="card p-4 hover-lift">
                                <div class="font-semibold">Banjarbaru</div>
                            </div>
                            <div class="card p-4 hover-lift">
                                <div class="font-semibold">Liang Anggang</div>
                            </div>
                        </div>
                        <div class="mt-4 text-sm text-muted">
                            Link Google Maps tiap cabang tersedia di halaman Kontak.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA BOTTOM --}}
    <section class="section">
        <div class="max-w-7xl mx-auto px-5">
            <div class="card p-6 md:p-10 reveal">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div>
                        <h3 class="text-2xl md:text-3xl font-bold tracking-tight">
                            Siap cetak untuk kebutuhan promosi?
                        </h3>
                        <p class="mt-2 text-muted">
                            Hubungi kami untuk konsultasi kebutuhan Outdoor, Indoor, atau Multi.
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <a href="https://wa.me/6200000000000" target="_blank" class="btn-primary">WhatsApp</a>
                        <a href="{{ route('contact') }}" class="btn-outline">Lihat Kontak</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

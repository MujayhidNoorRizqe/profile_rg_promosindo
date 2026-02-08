@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('content')
    <div class="max-w-6xl">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
            <div>
                <div class="text-sm text-slate-500">Selamat datang,</div>
                <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-slate-900">
                    {{ auth()->user()->name }}
                </h1>
                <p class="text-slate-600 text-sm mt-2 max-w-2xl">
                    Panel admin siap digunakan. Setelah halaman public fix, fitur edit konten akan disambungkan di sini.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-white border border-[#e9eaf2]">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#22c55e]"></span>
                    <span class="text-sm font-medium text-slate-700">Login Aktif</span>
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Card 1 (Primary Purple) --}}
            <div class="rounded-3xl bg-[#4f46e5] text-white p-6 shadow-sm">
                <div class="text-sm opacity-90">Status</div>
                <div class="mt-2 text-2xl font-bold">Akses Admin</div>
                <div class="mt-2 text-sm opacity-90">
                    Kamu masuk sebagai admin dan bisa mengelola halaman setelah public selesai.
                </div>
                <div class="mt-5 inline-flex items-center gap-2 px-3 py-2 rounded-2xl bg-white/10">
                    <span class="h-2.5 w-2.5 rounded-full bg-white"></span>
                    <span class="text-sm font-medium">Session OK</span>
                </div>
            </div>

            {{-- Card 2 (Light) --}}
            <div class="rounded-3xl bg-white border border-[#e9eaf2] p-6 shadow-sm">
                <div class="text-sm text-slate-500">Next Step</div>
                <div class="mt-2 text-xl font-bold text-slate-900">Public Page</div>
                <div class="mt-2 text-sm text-slate-600">
                    Kita susun tampilan public dulu (Home, Services, About, Contact) sampai benar-benar fix.
                </div>
                <div class="mt-5 flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#4cc9f0]"></span>
                    <span class="text-sm font-medium text-slate-700">Public UI dulu</span>
                </div>
            </div>

            {{-- Card 3 (Accent Colors like example) --}}
            <div class="rounded-3xl bg-white border border-[#e9eaf2] p-6 shadow-sm">
                <div class="text-sm text-slate-500">Palet Warna</div>
                <div class="mt-2 text-xl font-bold text-slate-900">Contoh Style</div>

                <div class="mt-4 flex items-center gap-3">
                    <span class="h-8 w-8 rounded-2xl bg-[#4f46e5]"></span>
                    <span class="h-8 w-8 rounded-2xl bg-[#4cc9f0]"></span>
                    <span class="h-8 w-8 rounded-2xl bg-[#ff8a65]"></span>
                </div>

                <div class="mt-3 text-sm text-slate-600">
                    Dashboard admin pakai nuansa light + aksen ungu, biru muda, dan coral seperti contoh.
                </div>
            </div>
        </div>

        {{-- Checklist (tetap perlu, tapi dibuat lebih clean) --}}
        <div class="mt-6 rounded-3xl bg-white border border-[#e9eaf2] p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Checklist</div>
                    <div class="text-sm text-slate-600 mt-1">
                        Urutan kerja sesuai aturan (public dulu, controller admin belakangan).
                    </div>
                </div>
                <div class="text-xs text-slate-400">/admin</div>
            </div>

            <ul class="mt-4 space-y-3 text-sm">
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 h-5 w-5 rounded-xl bg-[#ecfeff] border border-[#c7f9ff] grid place-items-center">
                        <span class="h-2 w-2 rounded-full bg-[#4cc9f0]"></span>
                    </span>
                    <div class="text-slate-700">
                        <span class="font-medium">Database tersambung</span>
                    </div>
                </li>

                <li class="flex items-start gap-3">
                    <span class="mt-0.5 h-5 w-5 rounded-xl bg-[#eef2ff] border border-[#e0e7ff] grid place-items-center">
                        <span class="h-2 w-2 rounded-full bg-[#4f46e5]"></span>
                    </span>
                    <div class="text-slate-700">
                        <span class="font-medium">Login admin</span> (protected route)
                    </div>
                </li>

                <li class="flex items-start gap-3">
                    <span class="mt-0.5 h-5 w-5 rounded-xl bg-[#fff7ed] border border-[#ffedd5] grid place-items-center">
                        <span class="h-2 w-2 rounded-full bg-[#ff8a65]"></span>
                    </span>
                    <div class="text-slate-700">
                        <span class="font-medium">Bangun struktur public</span> sampai fix
                    </div>
                </li>

                <li class="flex items-start gap-3">
                    <span class="mt-0.5 h-5 w-5 rounded-xl bg-[#fff7ed] border border-[#ffedd5] grid place-items-center">
                        <span class="h-2 w-2 rounded-full bg-[#ff8a65]"></span>
                    </span>
                    <div class="text-slate-700">
                        <span class="font-medium">Baru buat controller</span> content-management admin sekaligus
                    </div>
                </li>
            </ul>
        </div>
    </div>
@endsection

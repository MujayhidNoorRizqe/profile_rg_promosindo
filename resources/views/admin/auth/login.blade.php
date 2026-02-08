@extends('admin.layouts.auth')

@section('title', 'Login Admin')

@section('content')
<div class="w-full max-w-4xl">
    <div class="grid gap-6 lg:grid-cols-2 items-stretch">
        {{-- Left: Brand panel (simple, not too texty) --}}
        <div class="hidden lg:flex relative overflow-hidden rounded-3xl bg-white ring-1 ring-slate-200 shadow-sm">
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-white to-slate-100"></div>
                {{-- accent blobs --}}
                <div class="absolute -top-24 -left-24 h-64 w-64 rounded-full bg-red-500/10 blur-2xl"></div>
                <div class="absolute -bottom-28 -right-28 h-72 w-72 rounded-full bg-sky-500/10 blur-2xl"></div>
                <div class="absolute top-1/3 -right-20 h-56 w-56 rounded-full bg-yellow-400/10 blur-2xl"></div>
            </div>

            <div class="relative p-10 flex flex-col justify-between w-full">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/80 px-3 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200">
                        <span class="inline-block h-2 w-2 rounded-full bg-sky-500"></span>
                        Admin Panel
                    </div>

                    <h1 class="mt-5 text-3xl font-semibold tracking-tight text-slate-900">
                        Restu Guru Promosindo
                    </h1>
                    <p class="mt-2 text-sm text-slate-600">
                        Kelola konten website dengan mudah.
                    </p>
                </div>

                <div class="mt-10 flex items-center gap-3 text-xs text-slate-500">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white ring-1 ring-slate-200">
                        {{-- simple icon --}}
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-slate-700">
                            <path d="M12 2a7 7 0 0 1 7 7v2h1a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h1V9a7 7 0 0 1 7-7Zm5 9V9a5 5 0 0 0-10 0v2h10Z" stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                    </span>
                    <div>
                        <div class="font-medium text-slate-700">Akses aman</div>
                        <div class="text-slate-500">Hanya untuk admin terdaftar</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Login card --}}
        <div class="flex items-center">
            <div class="w-full rounded-3xl bg-white ring-1 ring-slate-200 shadow-sm">
                <div class="p-7 sm:p-9">
                    {{-- top row --}}
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="inline-flex items-center gap-2 rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200">
                                <span class="inline-block h-2 w-2 rounded-full bg-emerald-500"></span>
                                Login
                            </div>
                            <h2 class="mt-3 text-xl font-semibold text-slate-900">Masuk Admin</h2>
                            <p class="mt-1 text-sm text-slate-600">Gunakan email & password.</p>
                        </div>

                        {{-- compact brand marks --}}
                        <div class="hidden sm:flex items-center gap-1">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#EB1F27]/80"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-[#FBED1C]/80"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-[#37ABE1]/80"></span>
                        </div>
                    </div>

                    {{-- error --}}
                    @if ($errors->any())
                        <div class="mt-5 rounded-2xl bg-rose-50 p-3 text-sm text-rose-700 ring-1 ring-rose-200">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login') }}" class="mt-6 space-y-4">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 6h16v12H4V6Z" stroke="currentColor" stroke-width="1.5"/>
                                        <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                </span>
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder=""
                                    class="w-full rounded-2xl border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm text-slate-900 outline-none transition
                                           focus:border-sky-300 focus:ring-4 focus:ring-sky-100"
                                >
                            </div>
                        </div>

                        {{-- Password --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                        <path d="M7 11V9a5 5 0 0 1 10 0v2" stroke="currentColor" stroke-width="1.5"/>
                                        <path d="M6 11h12v9H6v-9Z" stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                </span>
                                <input
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder=""
                                    class="w-full rounded-2xl border border-slate-200 bg-white pl-11 pr-4 py-3 text-sm text-slate-900 outline-none transition
                                           focus:border-sky-300 focus:ring-4 focus:ring-sky-100"
                                >
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" name="remember"
                                       class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-200">
                                Ingat saya
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-2xl bg-sky-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition
                                   hover:bg-sky-700 focus:outline-none focus:ring-4 focus:ring-sky-200"
                        >
                            Masuk
                        </button>
                    </form>

                    <p class="mt-5 text-center text-xs text-slate-500">
                        © {{ date('Y') }} Restu Guru Promosindo
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

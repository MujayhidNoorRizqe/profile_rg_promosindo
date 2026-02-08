<header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-[#e9eaf2]">
    <div class="px-5 md:px-8 py-4 flex items-center justify-between gap-4">
        <div class="min-w-0">
            <div class="text-xs text-slate-500">Admin</div>
            <div class="font-semibold text-slate-900 truncate">@yield('page_title', 'Dashboard')</div>
        </div>

        <div class="flex items-center gap-3">
            <div class="hidden sm:flex items-center gap-2 px-4 py-2 rounded-2xl border border-[#e9eaf2] bg-white">
                <span class="h-2.5 w-2.5 rounded-full bg-[#4f46e5]"></span>
                <span class="text-sm text-slate-700 truncate">{{ auth()->user()->email ?? 'admin' }}</span>
            </div>

            {{-- Logout tombol untuk mobile (sidebar hidden) --}}
            <form method="POST" action="{{ route('admin.logout') }}" class="lg:hidden">
                @csrf
                <button class="rounded-2xl bg-[#4f46e5] hover:bg-[#4338ca] text-white px-4 py-2.5 text-sm font-semibold transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>

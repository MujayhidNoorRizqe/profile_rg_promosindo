<aside class="hidden lg:flex lg:flex-col w-72 bg-white border-r border-[#e9eaf2]">
    <div class="p-6">
        <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-2xl bg-[#f2f3ff] border border-[#e9eaf2] grid place-items-center">
                <span class="text-sm font-bold text-[#4f46e5]">RG</span>
            </div>
            <div class="min-w-0">
                <div class="text-sm text-slate-500 truncate">Restu Guru Promosindo</div>
                <div class="text-base font-semibold leading-tight truncate">Admin Panel</div>
            </div>
        </div>
    </div>

    <nav class="px-4 pb-6 space-y-2">
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl border border-[#e9eaf2] bg-[#f5f4ff] hover:bg-[#eeecff] transition">
            <span class="h-2.5 w-2.5 rounded-full bg-[#4f46e5]"></span>
            <span class="text-sm font-medium text-slate-800">Dashboard</span>
        </a>
    </nav>

    <div class="mt-auto p-5 border-t border-[#e9eaf2]">
        <div class="text-xs text-slate-500">Login sebagai</div>
        <div class="text-sm font-semibold text-slate-900 truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
        <div class="text-xs text-slate-500 truncate">{{ auth()->user()->email ?? '' }}</div>

        <form method="POST" action="{{ route('admin.logout') }}" class="mt-4">
            @csrf
            <button class="w-full rounded-2xl bg-[#4f46e5] hover:bg-[#4338ca] text-white px-4 py-3 text-sm font-semibold transition">
                Logout
            </button>
        </form>
    </div>
</aside>

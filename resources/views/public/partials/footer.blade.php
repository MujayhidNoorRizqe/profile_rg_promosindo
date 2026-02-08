<footer class="bg-gray-50 border-t border-gray-200">
    @php
        // === LOGO SLOT (nanti dari admin) ===
        // Simpan path di DB -> kirim ke view sebagai $brandLogo (contoh: "logos/logo.png")
        $brandLogo = $brandLogo ?? null; // <- sementara
        $brandLogoUrl = $brandLogo ? asset('storage/'.$brandLogo) : null;

        // === IG SLOT (nanti dari admin) ===
        $instagramUrl = $instagramUrl ?? '#';
    @endphp

    <div class="max-w-7xl mx-auto px-5 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

            {{-- Brand --}}
            <div>
                <div class="flex items-center gap-3 mb-3">
                    @if($brandLogoUrl)
                        <img
                            src="{{ $brandLogoUrl }}"
                            alt="Logo Restu Guru Promosindo"
                            class="h-9 w-auto object-contain"
                        />
                    @endif

                    <div class="font-hero text-xl leading-none">
                        <span style="color: var(--rg-blue)">Restu</span>
                        <span style="color: var(--rg-yellow)"> Guru</span>
                        <span style="color: var(--rg-red)"> Promosindo</span>
                    </div>
                </div>

                <p class="text-sm text-muted">
                    Percetakan & Advertising<br>
                    Outdoor • Indoor • Multi
                </p>

                {{-- Instagram (icon only, hover merah brand) --}}
                <div class="mt-4">
                    <a href="{{ $instagramUrl }}" target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center rounded-full p-2 transition"
                       style="color: var(--rg-muted);"
                       onmouseover="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--rg-red')"
                       onmouseout="this.style.color='var(--rg-muted)'"
                       aria-label="Instagram">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5Z"
                                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 17a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"
                                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M17.5 6.5h.01"
                                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Services --}}
            <div>
                <div class="font-semibold mb-3">Layanan</div>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ route('services') }}#outdoor"
                           class="transition"
                           style="color: inherit;"
                           onmouseover="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--rg-blue')"
                           onmouseout="this.style.color=''">
                            Outdoor Printing
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}#indoor"
                           class="transition"
                           style="color: inherit;"
                           onmouseover="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--rg-red')"
                           onmouseout="this.style.color=''">
                            Indoor Printing
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}#multi"
                           class="transition"
                           style="color: inherit;"
                           onmouseover="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--rg-yellow')"
                           onmouseout="this.style.color=''">
                            Multi (Stiker & Kecil)
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Cabang (klik -> gmaps) --}}
            <div>
                <div class="font-semibold mb-3">Cabang</div>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="https://maps.app.goo.gl/KWdGgRuLqrT6PUBu7" target="_blank" rel="noopener"
                           class="transition hover:underline"
                           style="color: inherit;"
                           onmouseover="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--rg-blue')"
                           onmouseout="this.style.color=''">
                            Banjarmasin
                        </a>
                    </li>
                    <li>
                        <a href="https://maps.app.goo.gl/UTekboFjEoJ5sfx49" target="_blank" rel="noopener"
                           class="transition hover:underline"
                           style="color: inherit;"
                           onmouseover="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--rg-yellow')"
                           onmouseout="this.style.color=''">
                            Martapura
                        </a>
                    </li>
                    <li>
                        <a href="https://maps.app.goo.gl/nBeXZvwewtgYgkRP7" target="_blank" rel="noopener"
                           class="transition hover:underline"
                           style="color: inherit;"
                           onmouseover="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--rg-red')"
                           onmouseout="this.style.color=''">
                            Banjarbaru
                        </a>
                    </li>
                    <li>
                        <a href="https://maps.app.goo.gl/ukXksbSsxuy5bHUN6" target="_blank" rel="noopener"
                           class="transition hover:underline"
                           style="color: inherit;"
                           onmouseover="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--rg-blue')"
                           onmouseout="this.style.color=''">
                            Liang Anggang
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <div class="font-semibold mb-3">Kontak</div>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="https://wa.me/6200000000000" target="_blank" class="link">
                            WhatsApp (Dummy)
                        </a>
                    </li>
                    <li>Email: info@promosindo.com</li>
                </ul>
            </div>

        </div>

        <div class="mt-10 pt-6 border-t border-gray-200 text-sm text-muted flex flex-col md:flex-row items-center justify-between gap-3">
            <div>© {{ date('Y') }} Restu Guru Promosindo</div>
            <div>Percetakan & Advertising</div>
        </div>
    </div>
</footer>

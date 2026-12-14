<footer
    class="bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:bg-none dark:bg-[#061009] border-t border-white/15 dark:border-white/5 pt-16 pb-8">
    <div class="container mx-auto px-4 lg:px-8">
        {{-- Gradient accent line --}}
        <div
            class="h-px mb-14 rounded-full bg-white/30 dark:bg-transparent dark:bg-gradient-to-r dark:from-transparent dark:via-[#9acb03]/60 dark:to-transparent">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-14">

            {{-- Brand --}}
            <div class="lg:col-span-1">
                <div class="mb-5">
                    @php
                        $footerLogoUrl = setting('logo_white') ? get_image_url(setting('logo_white')) : (setting('logo') ? get_image_url(setting('logo')) : asset('images/logohvm.png'));
                    @endphp
                    <img src="{{ $footerLogoUrl }}" alt="{{ setting('site_name', 'HVM Digital') }}"
                        class="h-10 w-auto brightness-0 invert" loading="lazy"
                        onerror="this.outerHTML='<span class=\'font-bold text-white text-xl\'>{{ setting('site_name', 'HVM Digital') }}</span>'">
                </div>
                <p class="text-white/90 dark:text-white/50 text-sm font-light leading-relaxed mb-6 max-w-xs">
                    Harbour Visionary Minds - mitra One-Stop Solution Digital Marketing & IT untuk bisnis Anda tumbuh
                    dan ditemukan pelanggan.
                </p>
                <div class="flex gap-3">
                    <a href="{{ setting('instagram', '#') }}" target="_blank" rel="noopener"
                        aria-label="Instagram HVM Digital"
                        class="w-9 h-9 bg-white/15 dark:bg-white/10 hover:bg-white dark:hover:bg-[#9acb03] rounded-xl flex items-center justify-center text-white dark:text-white/50 hover:text-black dark:hover:text-[#053d33] transition-all border border-white/20 dark:border-white/10">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </a>
                    <a href="{{ wa_link() }}" target="_blank" rel="noopener noreferrer" onclick="trackWaClick('footer')"
                        aria-label="WhatsApp HVM Digital"
                        class="w-9 h-9 bg-white/15 dark:bg-white/10 hover:bg-white dark:hover:bg-green-500 rounded-xl flex items-center justify-center text-white dark:text-white/50 hover:text-black dark:hover:text-white transition-all border border-white/20 dark:border-white/10">
                        <svg class="w-4 h-4" fill="currentColor">
                            <use href="#icon-whatsapp" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Layanan --}}
            <div>
                <h3 class="text-white font-semibold text-xs tracking-widest uppercase mb-5">Layanan</h3>
                <ul class="space-y-3">
                    @php
                        $footerServices = [
                            ['Pembuatan Website', 'jasa-pembuatan-website-profesional'],
                            ['SEO & Optimasi', 'search-engine-optimization-seo'],
                            ['Digital Marketing', 'digital-marketing'],
                            ['Jasa Google Ads', 'jasa-google-ads'],
                            ['Social Media Management', 'social-media-management'],
                            ['AI & Otomasi Bisnis', 'sistem-ai-pengembangan-aplikasi'],
                        ];
                    @endphp
                    @foreach($footerServices as [$label, $slug])
                        <li><a href="{{ url('/layanan/' . $slug) }}"
                                class="text-white/90 dark:text-white/50 hover:text-white dark:hover:text-[#9acb03] text-sm font-light transition-colors">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Area Layanan --}}
            <div>
                <h3 class="text-white font-semibold text-xs tracking-widest uppercase mb-5">Area Layanan</h3>
                <ul class="space-y-3">
                    @php $footerCities = ['jakarta' => 'Jakarta', 'surabaya' => 'Surabaya', 'medan' => 'Medan', 'makassar' => 'Makassar']; @endphp
                    @foreach($footerCities as $key => $name)
                        @if(isset(config('cities')[$key]))
                            <li>
                                <a href="{{ url(config('cities')[$key]['slug']) }}"
                                    class="text-white/90 dark:text-white/50 hover:text-white dark:hover:text-[#9acb03] text-sm font-light transition-colors flex items-center gap-2">
                                    <svg class="w-3 h-3 text-white dark:text-[#9acb03] shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Website {{ $name }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                    <li>
                        <a href="{{ route('services') }}"
                            class="text-white dark:text-[#9acb03] text-xs font-medium hover:underline">Lihat semua kota
                            &rarr;</a>
                    </li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h3 class="text-white font-semibold text-xs tracking-widest uppercase mb-5">Kontak</h3>
                <ul class="space-y-4">
                    <li class="flex gap-3 items-start">
                        <svg class="w-4 h-4 text-white dark:text-[#9acb03] mt-0.5 shrink-0" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <div>
                            <p class="text-white text-[11px] font-semibold mb-0.5">Surabaya <span
                                    class="text-white/90 dark:text-[#9acb03] font-normal">(Pusat)</span></p>
                            <span
                                class="text-white/85 dark:text-white/40 text-xs font-light leading-relaxed block">{{ setting('address_surabaya', 'Jl. Rungkut Lor VII Dalam, Surabaya, Jawa Timur') }}</span>
                        </div>
                    </li>
                    <li class="flex gap-3 items-start">
                        <svg class="w-4 h-4 text-white dark:text-[#9acb03] mt-0.5 shrink-0" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <div>
                            <p class="text-white text-[11px] font-semibold mb-0.5">Bekasi <span
                                    class="text-white/75 dark:text-white/30 font-normal">(Jabodetabek)</span></p>
                            <span
                                class="text-white/85 dark:text-white/40 text-xs font-light leading-relaxed block">{{ setting('address_bekasi', 'Kota Bekasi, Jawa Barat') }}</span>
                        </div>
                    </li>
                    <li class="flex gap-3 items-center">
                        <svg class="w-4 h-4 text-white dark:text-[#9acb03] shrink-0" fill="currentColor">
                            <use href="#icon-whatsapp" />
                        </svg>
                        @php
                            $waDisplay = setting('whatsapp_display', '+62851-7998-2373');
                            $telHref = 'tel:+' . preg_replace('/\D+/', '', $waDisplay);
                        @endphp
                        <a href="{{ $telHref }}"
                            class="text-white/90 dark:text-white/50 hover:text-white dark:hover:text-[#9acb03] text-sm font-light transition-colors">{{ $waDisplay }}</a>
                    </li>
                    <li class="flex gap-3 items-center">
                        <svg class="w-4 h-4 text-white dark:text-[#9acb03] shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        @php $footerEmail = str_ireplace('bisnis@hvmdigital.id', 'bisnis@hvm-digital.id', setting('email', 'bisnis@hvm-digital.id')); @endphp
                        <a href="mailto:{{ $footerEmail }}"
                            class="text-white/90 dark:text-white/50 hover:text-white dark:hover:text-[#9acb03] text-sm font-light transition-colors">{{ $footerEmail }}</a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom divider --}}
        <div class="h-px mb-6 bg-white/25 dark:bg-white/10 rounded-full"></div>

        {{-- Bottom bar --}}
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 pb-16 sm:pb-6">
            <p class="text-white/85 dark:text-white/30 text-xs font-light">
                &copy; {{ date('Y') }} <span class="text-white dark:text-white/50 font-medium">HVM Digital</span>. Hak
                Cipta Dilindungi.
                &nbsp;|&nbsp; <span class="text-white dark:text-[#9acb03]/70 font-medium">PT HVM Orbit Studios</span>
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-5">
                @foreach([['home', 'Beranda'], ['services', 'Layanan'], ['portfolio', 'Portfolio'], ['contact', 'Kontak'], ['privacy', 'Privasi']] as [$r, $l])
                    <a href="{{ route($r) }}"
                        class="text-white/85 dark:text-white/30 hover:text-white dark:hover:text-[#9acb03] text-xs font-light transition-colors">{{ $l }}</a>
                @endforeach
                <button type="button" onclick="window.openHvmCookieSettings && window.openHvmCookieSettings()"
                    class="text-white/85 dark:text-white/30 hover:text-white dark:hover:text-[#9acb03] text-xs font-light transition-colors cursor-pointer">
                    Pengaturan Cookie
                </button>
            </div>
        </div>
    </div>
</footer>
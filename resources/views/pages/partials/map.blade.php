{{-- Indonesia Map Section: Alpine Tabs & Glowing Map --}}
<section class="py-24 bg-gradient-to-b from-gray-100 to-white dark:bg-none dark:bg-[#0a1f12] relative overflow-hidden" x-data="{ tab: 'all' }">
    {{-- Glow Effects (dark only) --}}
    <div class="hidden dark:block absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-[#9acb03] rounded-full blur-[150px] opacity-10 pointer-events-none"></div>
    <div class="hidden dark:block absolute bottom-0 right-0 w-[500px] h-[500px] bg-[#075749] rounded-full blur-[150px] opacity-30 pointer-events-none"></div>
    
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="text-center mb-12">
            <span class="inline-block text-xs font-semibold tracking-widest uppercase text-black dark:text-[#9acb03] mb-3">{{ $subTitle ?? 'Jangkauan Layanan' }}</span>
            <h2 class="text-3xl md:text-5xl font-bold text-black dark:text-transparent dark:bg-clip-text dark:bg-gradient-to-r dark:from-white dark:to-gray-300 mb-4">{{ $mainTitle ?? 'Melayani Seluruh Indonesia' }}</h2>
            <p class="text-black/80 dark:text-white/60 font-light text-sm md:text-base max-w-2xl mx-auto">
                @if(isset($waLinks) && $waLinks)
                Dari Surabaya, jangkauan layanan SEO kami mencakup {{ count(config('cities')) }}+ kota dan kabupaten di seluruh penjuru Nusantara. Pilih wilayah Anda untuk terhubung langsung dengan konsultan kami via WhatsApp.
                @elseif(isset($noLinks) && $noLinks)
                Dari Surabaya, jangkauan layanan SEO kami mencakup {{ count(config('cities')) }}+ kota dan kabupaten di seluruh penjuru Nusantara. Pilih wilayah Anda dan konsultasikan strategi dominasi organik bersama ahlinya.
                @else
                Dari Surabaya, kami melayani {{ count(config('cities')) }} kota di seluruh penjuru Nusantara. Pilih wilayah Anda dan konsultasikan kebutuhan bisnis bersama ahlinya.
                @endif
            </p>
        </div>

        {{-- Map Image without Box --}}
        <div class="relative mb-16 max-w-5xl mx-auto group">
            {{-- Pulse effect behind map (dark only) --}}
            <div class="hidden dark:block absolute inset-0 bg-gradient-to-r from-[#075749] to-[#9acb03] opacity-0 group-hover:opacity-20 blur-3xl transition-opacity duration-1000 rounded-full"></div>
            {{-- Light mode gradient map matching header --}}
            <div class="dark:hidden w-full aspect-[1028/369] bg-gradient-to-r from-[#009b4b] to-[#7de71e] drop-shadow-md hover:scale-[1.02] transition-transform duration-700"
                 role="img" aria-label="Peta Layanan HVM Digital"
                 style="-webkit-mask-image: url('{{ asset('images/maps/mapindonesia.png') }}'); mask-image: url('{{ asset('images/maps/mapindonesia.png') }}'); -webkit-mask-size: contain; mask-size: contain; -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat; -webkit-mask-position: center; mask-position: center;">
            </div>
            {{-- Dark mode map --}}
            <img src="{{ asset('images/maps/mapindonesia.png') }}"
                 alt="Peta Layanan HVM Digital"
                 class="hidden dark:block w-full h-auto object-contain drop-shadow-[0_0_30px_rgba(154,203,3,0.3)] hover:scale-[1.02] transition-transform duration-700"
                 loading="lazy">
        </div>

        {{-- Region Filter Tabs --}}
        <div class="flex flex-wrap justify-center gap-3 mb-10">
            <button @click="tab = 'all'" :class="tab === 'all' ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#0a1f12] font-bold shadow-lg dark:shadow-[0_0_20px_rgba(154,203,3,0.4)] border-transparent' : 'bg-white text-black border-gray-300 hover:bg-gray-100 dark:bg-white/5 dark:text-white/70 dark:hover:bg-white/10 dark:hover:text-white dark:border-white/10'" class="px-6 py-2.5 rounded-full text-sm transition-all duration-300 border">Semua Wilayah</button>
            <button @click="tab = 'barat'" :class="tab === 'barat' ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#0a1f12] font-bold shadow-lg dark:shadow-[0_0_20px_rgba(154,203,3,0.4)] border-transparent' : 'bg-white text-black border-gray-300 hover:bg-gray-100 dark:bg-white/5 dark:text-white/70 dark:hover:bg-white/10 dark:hover:text-white dark:border-white/10'" class="px-6 py-2.5 rounded-full text-sm transition-all duration-300 border">Indonesia Barat</button>
            <button @click="tab = 'tengah'" :class="tab === 'tengah' ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#0a1f12] font-bold shadow-lg dark:shadow-[0_0_20px_rgba(154,203,3,0.4)] border-transparent' : 'bg-white text-black border-gray-300 hover:bg-gray-100 dark:bg-white/5 dark:text-white/70 dark:hover:bg-white/10 dark:hover:text-white dark:border-white/10'" class="px-6 py-2.5 rounded-full text-sm transition-all duration-300 border">Indonesia Tengah</button>
            <button @click="tab = 'timur'" :class="tab === 'timur' ? 'bg-gradient-to-r from-[#009b4b] to-[#7de71e] text-white dark:bg-none dark:bg-[#9acb03] dark:text-[#0a1f12] font-bold shadow-lg dark:shadow-[0_0_20px_rgba(154,203,3,0.4)] border-transparent' : 'bg-white text-black border-gray-300 hover:bg-gray-100 dark:bg-white/5 dark:text-white/70 dark:hover:bg-white/10 dark:hover:text-white dark:border-white/10'" class="px-6 py-2.5 rounded-full text-sm transition-all duration-300 border">Indonesia Timur</button>
        </div>

        {{-- Clickable city pills --}}
        <div class="flex flex-wrap justify-center gap-3 max-w-6xl mx-auto">
            @foreach(config('cities') as $key => $c)
                @php
                    $prov = $c['province'];
                    if (in_array($prov, ['Jawa Timur', 'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Sumatera Selatan', 'Sumatera Utara', 'Riau', 'Kepulauan Riau', 'Sumatera Barat', 'Banten', 'Kalimantan Barat'])) {
                        $region = 'barat';
                    } elseif (in_array($prov, ['Papua', 'Maluku', 'Papua Barat'])) {
                        $region = 'timur';
                    } else {
                        $region = 'tengah';
                    }
                @endphp
                @if(isset($waLinks) && $waLinks)
                <a href="{{ wa_link('Halo HVM Digital, saya tertarik dengan layanan ' . ($itemTitlePrefix ?? 'Jasa Website') . ' untuk wilayah ' . $c['name'] . '. Mohon informasi dan konsultasi lebih lanjut.') }}"
                   target="_blank" rel="noopener"
                   x-show="tab === 'all' || tab === '{{ $region }}'"
                   x-transition:enter="transition ease-out duration-300"
                   x-transition:enter-start="opacity-0 scale-90"
                   x-transition:enter-end="opacity-100 scale-100"
                   x-transition:leave="transition ease-in duration-200"
                   x-transition:leave-start="opacity-100 scale-100"
                   x-transition:leave-end="opacity-0 scale-90"
                   title="{{ $itemTitlePrefix ?? 'Jasa Website' }} {{ $c['name'] }} - HVM Digital"
                   class="group flex items-center gap-2 bg-white dark:bg-transparent dark:bg-gradient-to-br dark:from-white/10 dark:to-white/5 hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] dark:hover:from-[#075749] dark:hover:to-[#9acb03] border border-gray-200 dark:border-white/10 hover:border-transparent dark:hover:border-[#9acb03]/50 text-black hover:text-white dark:text-white text-xs md:text-sm font-medium px-4 py-2 rounded-xl transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                    <span class="w-2 h-2 rounded-full bg-[#009b4b] group-hover:bg-white dark:bg-[#9acb03] dark:group-hover:bg-white"></span>
                    {{ $c['name'] }}
                </a>
                @elseif(isset($noLinks) && $noLinks)
                <div x-show="tab === 'all' || tab === '{{ $region }}'"
                   x-transition:enter="transition ease-out duration-300"
                   x-transition:enter-start="opacity-0 scale-90"
                   x-transition:enter-end="opacity-100 scale-100"
                   x-transition:leave="transition ease-in duration-200"
                   x-transition:leave-start="opacity-100 scale-100"
                   x-transition:leave-end="opacity-0 scale-90"
                   title="{{ $itemTitlePrefix ?? 'Jasa Website' }} {{ $c['name'] }} - HVM Digital"
                   class="group flex items-center gap-2 bg-white dark:bg-transparent dark:bg-gradient-to-br dark:from-white/10 dark:to-white/5 hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] dark:hover:from-[#075749] dark:hover:to-[#9acb03] border border-gray-200 dark:border-white/10 hover:border-transparent dark:hover:border-[#9acb03]/50 text-black hover:text-white dark:text-white text-xs md:text-sm font-medium px-4 py-2 rounded-xl transition-all duration-300 hover:shadow-lg cursor-default">
                    <span class="w-2 h-2 rounded-full bg-[#009b4b] group-hover:bg-white dark:bg-[#9acb03] dark:group-hover:bg-white"></span>
                    {{ $c['name'] }}
                </div>
                @else
                <a href="{{ url($c['slug']) }}"
                   x-show="tab === 'all' || tab === '{{ $region }}'"
                   x-transition:enter="transition ease-out duration-300"
                   x-transition:enter-start="opacity-0 scale-90"
                   x-transition:enter-end="opacity-100 scale-100"
                   x-transition:leave="transition ease-in duration-200"
                   x-transition:leave-start="opacity-100 scale-100"
                   x-transition:leave-end="opacity-0 scale-90"
                   title="{{ $itemTitlePrefix ?? 'Jasa Website' }} {{ $c['name'] }} - HVM Digital"
                   class="group flex items-center gap-2 bg-white dark:bg-transparent dark:bg-gradient-to-br dark:from-white/10 dark:to-white/5 hover:bg-gradient-to-r hover:from-[#009b4b] hover:to-[#7de71e] dark:hover:from-[#075749] dark:hover:to-[#9acb03] border border-gray-200 dark:border-white/10 hover:border-transparent dark:hover:border-[#9acb03]/50 text-black hover:text-white dark:text-white text-xs md:text-sm font-medium px-4 py-2 rounded-xl transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                    <span class="w-2 h-2 rounded-full bg-[#009b4b] group-hover:bg-white dark:bg-[#9acb03] dark:group-hover:bg-white"></span>
                    {{ $c['name'] }}
                </a>
                @endif
            @endforeach
        </div>
    </div>
</section>

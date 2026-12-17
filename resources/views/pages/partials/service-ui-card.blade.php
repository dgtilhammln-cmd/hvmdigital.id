{{-- Shared Deep-Forest Interactive Service UI Stage (Unique SVG per service, zero duplicates) --}}
@php
    $svcKey = strtolower(($service->slug ?? '') . ' ' . ($service->name ?? ''));
    $uiKind = 'default';
    if (str_contains($svcKey, 'google-ads') || str_contains($svcKey, 'google ads')) {
        $uiKind = 'google-ads';
    } elseif (str_contains($svcKey, 'facebook') || str_contains($svcKey, 'meta-ads') || str_contains($svcKey, 'instagram-ads')) {
        $uiKind = 'meta-ads';
    } elseif (str_contains($svcKey, 'tiktok')) {
        $uiKind = 'tiktok-ads';
    } elseif (str_contains($svcKey, 'linkedin')) {
        $uiKind = 'linkedin-ads';
    } elseif (str_contains($svcKey, 'retargeting')) {
        $uiKind = 'retargeting';
    } elseif (str_contains($svcKey, 'whatsapp')) {
        $uiKind = 'whatsapp';
    } elseif (str_contains($svcKey, 'kasir') || str_contains($svcKey, 'pos') || str_contains($svcKey, 'inventory')) {
        $uiKind = 'pos';
    } elseif (str_contains($svcKey, 'erp') || str_contains($svcKey, 'crm')) {
        $uiKind = 'erp-crm';
    } elseif (str_contains($svcKey, 'android') || str_contains($svcKey, 'ios') || str_contains($svcKey, 'aplikasi-mobile')) {
        $uiKind = 'mobile-app';
    } elseif (str_contains($svcKey, 'chatbot') || str_contains($svcKey, 'customer-service')) {
        $uiKind = 'ai-chatbot';
    } elseif (str_contains($svcKey, 'rpa') || str_contains($svcKey, 'workflow')) {
        $uiKind = 'ai-rpa';
    } elseif (str_contains($svcKey, 'openai') || str_contains($svcKey, 'integrasi-ai')) {
        $uiKind = 'ai-api';
    } elseif (str_contains($svcKey, 'prediksi') || str_contains($svcKey, 'analisis-data')) {
        $uiKind = 'ai-predict';
    } elseif (str_contains($svcKey, 'sistem-ai')) {
        $uiKind = 'ai-system';
    } elseif (str_contains($svcKey, 'aplikasi-custom') || str_contains($svcKey, 'it-solution')) {
        $uiKind = 'app-custom';
    } elseif (str_contains($svcKey, 'conversion-rate') || str_contains($svcKey, 'cro')) {
        $uiKind = 'cro';
    } elseif (str_contains($svcKey, 'website') || str_contains($svcKey, 'jasa-web')) {
        $uiKind = 'website';
    } elseif (str_contains($svcKey, 'audit') || str_contains($svcKey, 'konsultan')) {
        $uiKind = 'audit';
    } elseif (str_contains($svcKey, 'seo') || str_contains($svcKey, 'search engine')) {
        $uiKind = 'seo';
    } elseif (str_contains($svcKey, 'geo') || str_contains($svcKey, 'generative')) {
        $uiKind = 'geo';
    } elseif (str_contains($svcKey, 'email')) {
        $uiKind = 'email';
    } elseif (str_contains($svcKey, 'writing') || str_contains($svcKey, 'penulisan')) {
        $uiKind = 'writing';
    } elseif (str_contains($svcKey, 'influencer') || str_contains($svcKey, 'kol')) {
        $uiKind = 'kol';
    } elseif (str_contains($svcKey, 'branding') || str_contains($svcKey, 'desain') || str_contains($svcKey, 'design')) {
        $uiKind = 'branding';
    } elseif (str_contains($svcKey, 'social') || str_contains($svcKey, 'sosial') || str_contains($svcKey, 'content')) {
        $uiKind = 'social';
    } elseif (str_contains($svcKey, 'ads') || str_contains($svcKey, 'digital-marketing')) {
        $uiKind = 'multi-ads';
    }
@endphp

<div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-[#053d33] via-[#042b23] to-[#021b16] dark:from-[#0a2d21] dark:via-[#071f17] dark:to-[#04120d] border border-emerald-900/20 dark:border-[#9acb03]/20 p-3.5 sm:p-4 shadow-md group-hover:shadow-2xl group-hover:-translate-y-1 transition-all duration-300 aspect-[16/10] flex items-center justify-center">
    <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-[#7de71e]/25 blur-xl pointer-events-none group-hover:bg-[#7de71e]/40 transition-colors"></div>
    <div class="absolute -bottom-6 -left-6 w-20 h-20 rounded-full bg-[#009b4b]/30 blur-xl pointer-events-none"></div>

    @if($uiKind === 'website')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="234" height="150" rx="9" fill="#ffffff"/>
        <rect x="6" y="6" width="234" height="18" rx="9" fill="#f8fafc"/>
        <rect x="6" y="16" width="234" height="8" fill="#f8fafc"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Website Perusahaan</text>
        <rect x="140" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="165" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/><rect x="190" y="13" width="20" height="3" rx="1.5" fill="#cbd5e1"/>
        <rect x="14" y="30" width="218" height="66" rx="6" fill="#e6f4ee"/>
        <rect x="24" y="40" width="52" height="46" rx="4" fill="#075749" fill-opacity=".2"/>
        <rect x="82" y="36" width="84" height="52" rx="4" fill="#009b4b" fill-opacity=".22"/>
        <rect x="92" y="44" width="12" height="13" rx="2" fill="#ffffff" fill-opacity=".75"/>
        <rect x="108" y="44" width="12" height="13" rx="2" fill="#ffffff" fill-opacity=".75"/>
        <rect x="124" y="44" width="12" height="13" rx="2" fill="#ffffff" fill-opacity=".75"/>
        <rect x="20" y="65" width="76" height="21" rx="5" fill="#ffffff" fill-opacity=".95"/>
        <rect x="26" y="71" width="46" height="4" rx="2" fill="#0f172a"/>
        <rect x="26" y="78" width="32" height="4.5" rx="2.25" fill="#009b4b"/>
        <rect x="14" y="104" width="68" height="42" rx="5" fill="#f1f5f9"/>
        <rect x="89" y="104" width="68" height="42" rx="5" fill="#f1f5f9"/>
        <rect x="164" y="104" width="68" height="42" rx="5" fill="#f1f5f9"/>
        <rect x="20" y="111" width="30" height="3.5" rx="1.75" fill="#053d33"/>
        <rect x="95" y="111" width="28" height="3.5" rx="1.75" fill="#053d33"/>
        <rect x="170" y="111" width="32" height="3.5" rx="1.75" fill="#053d33"/>
        <rect x="20" y="120" width="56" height="19" rx="3" fill="#cbd5e1" fill-opacity=".5"/>
        <rect x="95" y="120" width="56" height="19" rx="3" fill="#009b4b" fill-opacity=".2"/>
        <rect x="170" y="120" width="56" height="19" rx="3" fill="#075749" fill-opacity=".2"/>
        <rect x="188" y="44" width="64" height="38" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
        <circle cx="220" cy="57" r="6" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.2"/>
        <text x="220" y="72" font-size="5.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">SEO Ready</text>
    </svg>

    @elseif($uiKind === 'pos')
    {{-- Aplikasi Kasir & Inventory (POS): Layar Produk, Keranjang Struk, Bayar QRIS & Stok --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Kasir &amp; Stok POS</text>
        {{-- Left Item Grid --}}
        @foreach([[14,28],[74,28],[14,80],[74,80]] as [$px,$py])
        <rect x="{{ $px }}" y="{{ $py }}" width="54" height="46" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
        <rect x="{{ $px + 5 }}" y="{{ $py + 5 }}" width="44" height="22" rx="3" fill="#e6f4ee"/>
        <rect x="{{ $px + 5 }}" y="{{ $py + 31 }}" width="30" height="3.5" rx="1.75" fill="#0f172a"/>
        <rect x="{{ $px + 5 }}" y="{{ $py + 37 }}" width="22" height="3" rx="1.5" fill="#009b4b"/>
        @endforeach
        {{-- Center/Right Cashier Receipt Panel --}}
        <rect x="136" y="28" width="84" height="118" rx="6" fill="#053d33"/>
        <text x="144" y="40" font-size="5.8" font-weight="700" fill="#ffffff" font-family="Montserrat, sans-serif">Struk Kasir #042</text>
        <rect x="144" y="48" width="68" height="12" rx="3" fill="#ffffff" fill-opacity=".12"/>
        <rect x="144" y="64" width="68" height="12" rx="3" fill="#ffffff" fill-opacity=".12"/>
        <line x1="144" y1="86" x2="212" y2="86" stroke="#ffffff" stroke-opacity=".2"/>
        <text x="144" y="99" font-size="6" font-weight="700" fill="#7de71e" font-family="Montserrat, sans-serif">Total: Rp 245.000</text>
        <rect x="144" y="108" width="68" height="14" rx="4" fill="#009b4b"/>
        <text x="178" y="117" font-size="5.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Bayar QRIS / Tunai</text>
        <rect x="144" y="126" width="68" height="11" rx="3" fill="#ffffff" fill-opacity=".15"/>
        <text x="178" y="133.5" font-size="5" font-weight="600" fill="#dcfce7" text-anchor="middle" font-family="Montserrat, sans-serif">Cetak Struk</text>
        {{-- Floating Inventory Alert Badge --}}
        <rect x="180" y="38" width="72" height="46" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <text x="216" y="53" font-size="5.8" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Stok Gudang</text>
        <rect x="190" y="60" width="52" height="14" rx="4" fill="#ecfdf5"/>
        <text x="216" y="69" font-size="5.5" font-weight="700" fill="#007a3b" text-anchor="middle" font-family="Montserrat, sans-serif">Sync Real-Time</text>
    </svg>

    @elseif($uiKind === 'erp-crm')
    {{-- Pembuatan Sistem ERP & CRM: Sidebar Modul, Sales Pipeline Kanban & Sinkronisasi Gudang --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Sistem ERP &amp; CRM</text>
        <rect x="14" y="26" width="38" height="122" rx="5" fill="#053d33"/>
        @foreach([36, 52, 68, 84] as $sy)
        <rect x="20" y="{{ $sy }}" width="26" height="8" rx="3" fill="#ffffff" fill-opacity="{{ $sy === 36 ? '.9' : '.2' }}"/>
        @endforeach
        {{-- 3-Column CRM Pipeline --}}
        @foreach([['x'=>58,'t'=>'Leads'],['x'=>112,'t'=>'Follow Up'],['x'=>166,'t'=>'Closing']] as $col)
        <rect x="{{ $col['x'] }}" y="26" width="48" height="66" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
        <text x="{{ $col['x'] + 6 }}" y="37" font-size="5.2" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">{{ $col['t'] }}</text>
        <rect x="{{ $col['x'] + 5 }}" y="44" width="38" height="18" rx="3" fill="#e6f4ee"/>
        <rect x="{{ $col['x'] + 5 }}" y="66" width="38" height="18" rx="3" fill="#ffffff" stroke="#cbd5e1"/>
        @endforeach
        {{-- Finance & Gudang Table --}}
        <rect x="58" y="98" width="156" height="50" rx="5" fill="#f1f5f9"/>
        <rect x="66" y="106" width="70" height="4" rx="2" fill="#053d33"/>
        <rect x="66" y="116" width="136" height="10" rx="3" fill="#ffffff"/>
        <rect x="66" y="130" width="136" height="10" rx="3" fill="#ffffff"/>
        {{-- Floating ERP Integration Card --}}
        <rect x="176" y="54" width="76" height="62" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <text x="214" y="69" font-size="5.8" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">ERP Terintegrasi</text>
        <rect x="186" y="76" width="56" height="11" rx="3" fill="#ecfdf5"/>
        <text x="214" y="83.5" font-size="5" font-weight="700" fill="#007a3b" text-anchor="middle" font-family="Montserrat, sans-serif">Finance &amp; Pajak</text>
        <rect x="186" y="92" width="56" height="13" rx="4" fill="#053d33"/>
        <text x="214" y="100.5" font-size="5.2" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Multi-Cabang</text>
    </svg>

    @elseif($uiKind === 'mobile-app')
    {{-- Pembuatan Aplikasi Mobile Android & iOS: Dual Device Smartphone Preview + Store Badge --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        {{-- Left Phone Screen (Android) --}}
        <rect x="20" y="14" width="84" height="140" rx="12" fill="#ffffff" stroke="#e2e8f0"/>
        <rect x="46" y="19" width="32" height="4" rx="2" fill="#cbd5e1"/>
        <rect x="28" y="29" width="68" height="40" rx="6" fill="#053d33"/>
        <rect x="35" y="38" width="36" height="4.5" rx="2.25" fill="#7de71e"/>
        <rect x="35" y="47" width="48" height="3.5" rx="1.75" fill="#ffffff" fill-opacity=".6"/>
        <rect x="28" y="75" width="31" height="32" rx="5" fill="#e6f4ee"/>
        <rect x="65" y="75" width="31" height="32" rx="5" fill="#f1f5f9"/>
        <rect x="28" y="114" width="68" height="28" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
        {{-- Center/Right Phone Screen (iOS Featured) --}}
        <rect x="92" y="8" width="92" height="150" rx="14" fill="#ffffff" stroke="#009b4b" stroke-width="1.3"/>
        <rect x="122" y="14" width="32" height="5" rx="2.5" fill="#0f172a"/>
        <rect x="100" y="25" width="76" height="48" rx="7" fill="#e6f4ee"/>
        <text x="108" y="41" font-size="6.5" font-weight="800" fill="#053d33" font-family="Montserrat, sans-serif">Mobile App</text>
        <rect x="108" y="48" width="50" height="4" rx="2" fill="#009b4b" fill-opacity=".4"/>
        <rect x="108" y="57" width="40" height="10" rx="5" fill="#009b4b"/>
        <rect x="100" y="80" width="76" height="28" rx="5" fill="#f1f5f9"/>
        <rect x="100" y="114" width="76" height="32" rx="5" fill="#053d33"/>
        <text x="138" y="133" font-size="6" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Push Notif Ready</text>
        {{-- Floating App Store & Play Store Card --}}
        <rect x="172" y="44" width="80" height="72" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
        <text x="212" y="60" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Rilis Store</text>
        <rect x="182" y="68" width="60" height="16" rx="4" fill="#ecfdf5"/>
        <path d="M190 73L195 76L190 79V73Z" fill="#009b4b"/>
        <text x="200" y="78" font-size="5.3" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">Google Play</text>
        <rect x="182" y="89" width="60" height="16" rx="4" fill="#0f172a"/>
        <text x="212" y="99" font-size="5.3" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">App Store iOS</text>
    </svg>

    @elseif($uiKind === 'ai-chatbot')
    {{-- AI Chatbot & Customer Service Otomatis: Percakapan Bot CS 24/7 + Auto Order --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">AI Customer Service 24/7</text>
        <rect x="16" y="28" width="194" height="116" rx="7" fill="#f8fafc" stroke="#e2e8f0"/>
        <rect x="24" y="38" width="112" height="22" rx="6" fill="#ffffff" stroke="#e2e8f0"/>
        <text x="32" y="51" font-size="5.8" font-weight="600" fill="#0f172a" font-family="Montserrat, sans-serif">Halo, harga paket berapa ya?</text>
        <rect x="52" y="66" width="136" height="32" rx="6" fill="#e6f4ee" stroke="#009b4b" stroke-opacity=".4"/>
        <text x="60" y="79" font-size="5.8" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">AI Bot: Berikut rincian harga...</text>
        <rect x="60" y="85" width="90" height="4" rx="2" fill="#009b4b" fill-opacity=".4"/>
        <rect x="24" y="104" width="118" height="26" rx="6" fill="#053d33"/>
        <text x="32" y="119" font-size="5.5" font-weight="700" fill="#7de71e" font-family="Montserrat, sans-serif">Otomatis Cek Stok &amp; Booking</text>
        {{-- Floating Bot Status Card --}}
        <rect x="176" y="46" width="76" height="68" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <rect x="200" y="56" width="28" height="20" rx="6" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.2"/>
        <circle cx="209" cy="66" r="2.2" fill="#053d33"/><circle cx="219" cy="66" r="2.2" fill="#053d33"/>
        <text x="214" y="89" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Balas 1 Detik</text>
        <rect x="190" y="96" width="48" height="11" rx="4" fill="#009b4b"/>
        <text x="214" y="103.5" font-size="5.2" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Bot Aktif</text>
    </svg>

    @elseif($uiKind === 'ai-rpa')
    {{-- Workflow Automation & RPA: Alur Trigger -> Proses -> Action Multi-Aplikasi --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Workflow Automation &amp; RPA</text>
        <rect x="14" y="28" width="204" height="116" rx="7" fill="#f8fafc" stroke="#e2e8f0"/>
        {{-- Connected Workflow Pipeline Nodes --}}
        <rect x="24" y="42" width="52" height="32" rx="5" fill="#ffffff" stroke="#cbd5e1"/>
        <text x="50" y="56" font-size="5.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Form / Sheet</text>
        <rect x="32" y="62" width="36" height="4" rx="2" fill="#009b4b"/>
        <path d="M76 58H90" stroke="#009b4b" stroke-width="1.6"/>
        <rect x="90" y="42" width="56" height="32" rx="5" fill="#053d33"/>
        <text x="118" y="60" font-size="5.8" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">RPA Bot</text>
        <path d="M118 74V88" stroke="#009b4b" stroke-width="1.6"/>
        <rect x="24" y="88" width="60" height="36" rx="5" fill="#e6f4ee"/>
        <text x="54" y="109" font-size="5.5" font-weight="700" fill="#053d33" text-anchor="middle" font-family="Montserrat, sans-serif">Auto Invoice</text>
        <rect x="92" y="88" width="60" height="36" rx="5" fill="#e6f4ee"/>
        <text x="122" y="109" font-size="5.5" font-weight="700" fill="#053d33" text-anchor="middle" font-family="Montserrat, sans-serif">Sync Email</text>
        {{-- Floating Time Saved Badge --}}
        <rect x="176" y="48" width="76" height="68" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <text x="214" y="68" font-size="11" font-weight="800" fill="#009b4b" text-anchor="middle" font-family="Montserrat, sans-serif">-80%</text>
        <text x="214" y="81" font-size="5.8" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Kerja Manual</text>
        <rect x="190" y="90" width="48" height="14" rx="4" fill="#053d33"/>
        <text x="214" y="99" font-size="5.2" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Auto Run</text>
    </svg>

    @elseif($uiKind === 'ai-api')
    {{-- Integrasi AI & OpenAI API: Endpoint JSON, Model LLM & Token/Webhook Bridge --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">OpenAI &amp; LLM API Bridge</text>
        {{-- Code / JSON Payload Window --}}
        <rect x="16" y="28" width="144" height="114" rx="7" fill="#053d33"/>
        <text x="26" y="42" font-size="5.5" font-weight="700" fill="#7de71e" font-family="Montserrat, sans-serif">POST /api/v1/ai-assist</text>
        <rect x="26" y="50" width="96" height="4" rx="2" fill="#ffffff" fill-opacity=".5"/>
        <rect x="34" y="60" width="84" height="4" rx="2" fill="#7de71e" fill-opacity=".6"/>
        <rect x="34" y="70" width="104" height="4" rx="2" fill="#ffffff" fill-opacity=".35"/>
        <rect x="26" y="84" width="118" height="44" rx="5" fill="#ffffff" fill-opacity=".1"/>
        <text x="34" y="100" font-size="5.5" font-weight="700" fill="#dcfce7" font-family="Montserrat, sans-serif">200 OK - JSON Output</text>
        <rect x="34" y="108" width="84" height="4" rx="2" fill="#7de71e"/>
        {{-- Floating OpenAI / Model Card --}}
        <rect x="172" y="42" width="80" height="82" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <circle cx="212" cy="62" r="10" fill="#ecfdf5" stroke="#10a37f" stroke-width="1.5"/>
        <text x="212" y="65" font-size="6.5" font-weight="800" fill="#10a37f" text-anchor="middle" font-family="Montserrat, sans-serif">AI</text>
        <text x="212" y="84" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">OpenAI / LLM</text>
        <rect x="184" y="92" width="56" height="10" rx="3" fill="#ecfdf5"/>
        <text x="212" y="99" font-size="5" font-weight="700" fill="#053d33" text-anchor="middle" font-family="Montserrat, sans-serif">RAG &amp; Prompt</text>
        <rect x="184" y="107" width="56" height="10" rx="3" fill="#009b4b"/>
    </svg>

    @elseif($uiKind === 'ai-predict')
    {{-- AI Prediksi & Analisis Data Bisnis: Grafik Forecasting Garis Putus + Insight Card --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">AI Prediksi &amp; Forecasting</text>
        <rect x="16" y="28" width="196" height="68" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
        {{-- Solid Past Data + Dashed AI Forecast --}}
        <path d="M28 80L64 68L98 72L134 54" stroke="#053d33" stroke-width="2.2" stroke-linecap="round"/>
        <path d="M134 54L168 42L200 34" stroke="#009b4b" stroke-width="2.2" stroke-dasharray="4 3" stroke-linecap="round"/>
        <circle cx="134" cy="54" r="3" fill="#053d33"/>
        <circle cx="200" cy="34" r="3.5" fill="#009b4b"/>
        {{-- Data Clusters --}}
        <rect x="16" y="102" width="94" height="42" rx="5" fill="#e6f4ee"/>
        <text x="24" y="117" font-size="5.8" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">Proyeksi Stok</text>
        <text x="24" y="134" font-size="9" font-weight="800" fill="#009b4b" font-family="Montserrat, sans-serif">Akurasi 94%</text>
        <rect x="118" y="102" width="94" height="42" rx="5" fill="#f1f5f9"/>
        <text x="126" y="117" font-size="5.8" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Trend Omzet</text>
        <text x="126" y="134" font-size="9" font-weight="800" fill="#053d33" font-family="Montserrat, sans-serif">+38% Q1</text>
        {{-- Floating Forecast Badge --}}
        <rect x="180" y="54" width="72" height="58" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <text x="216" y="72" font-size="5.8" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">AI Insight</text>
        <rect x="190" y="80" width="52" height="10" rx="3" fill="#ecfdf5"/>
        <rect x="190" y="95" width="52" height="10" rx="3" fill="#053d33"/>
        <text x="216" y="102" font-size="5" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Prediktif</text>
    </svg>

    @elseif($uiKind === 'ai-system' || $uiKind === 'app-custom')
    {{-- Sistem AI & Pengembangan Aplikasi / Aplikasi Custom & IT Solution --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">{{ $uiKind === 'ai-system' ? 'Sistem AI Terpadu' : 'Custom IT Architecture' }}</text>
        <rect x="14" y="28" width="194" height="114" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
        <rect x="24" y="38" width="76" height="44" rx="5" fill="#053d33"/>
        <text x="62" y="57" font-size="6" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">{{ $uiKind === 'ai-system' ? 'Core AI Engine' : 'Backend &amp; API' }}</text>
        <rect x="34" y="66" width="56" height="6" rx="3" fill="#009b4b"/>
        <rect x="110" y="38" width="88" height="44" rx="5" fill="#e6f4ee"/>
        <rect x="120" y="48" width="58" height="5" rx="2.5" fill="#053d33"/>
        <rect x="120" y="58" width="68" height="14" rx="3" fill="#ffffff"/>
        <rect x="24" y="90" width="174" height="42" rx="5" fill="#ffffff" stroke="#e2e8f0"/>
        <rect x="34" y="100" width="44" height="22" rx="4" fill="#f1f5f9"/>
        <rect x="86" y="100" width="44" height="22" rx="4" fill="#ecfdf5"/>
        <rect x="138" y="100" width="44" height="22" rx="4" fill="#f1f5f9"/>
        <rect x="180" y="48" width="72" height="68" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <circle cx="216" cy="68" r="8" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.3"/>
        <text x="216" y="87" font-size="5.8" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Custom Built</text>
        <rect x="192" y="94" width="48" height="12" rx="4" fill="#009b4b"/>
        <text x="216" y="102" font-size="5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Skalabel</text>
    </svg>

    @elseif($uiKind === 'seo')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="7" font-weight="800" fill="#4285F4" font-family="Montserrat, sans-serif">G</text>
        <text x="48.5" y="17.5" font-size="7" font-weight="800" fill="#EA4335" font-family="Montserrat, sans-serif">o</text>
        <text x="53.5" y="17.5" font-size="7" font-weight="800" fill="#FBBC05" font-family="Montserrat, sans-serif">o</text>
        <text x="58.5" y="17.5" font-size="7" font-weight="800" fill="#4285F4" font-family="Montserrat, sans-serif">g</text>
        <text x="63.5" y="17.5" font-size="7" font-weight="800" fill="#34A853" font-family="Montserrat, sans-serif">l</text>
        <text x="66" y="17.5" font-size="7" font-weight="800" fill="#EA4335" font-family="Montserrat, sans-serif">e</text>
        <text x="74" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Halaman 1</text>
        <rect x="16" y="26" width="204" height="16" rx="8" fill="#f8fafc" stroke="#e2e8f0"/>
        <rect x="26" y="32" width="94" height="4" rx="2" fill="#0f172a"/>
        <circle cx="206" cy="34" r="4.5" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.2"/>
        <rect x="16" y="48" width="184" height="42" rx="6" fill="#e6f4ee" stroke="#009b4b" stroke-opacity=".5"/>
        <rect x="24" y="55" width="32" height="9" rx="4.5" fill="#009b4b"/>
        <text x="40" y="61.5" font-size="5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">RANK #1</text>
        <rect x="62" y="57" width="84" height="5" rx="2.5" fill="#053d33"/>
        <rect x="24" y="69" width="144" height="3.5" rx="1.75" fill="#009b4b" fill-opacity=".35"/>
        <rect x="24" y="76" width="112" height="3.5" rx="1.75" fill="#009b4b" fill-opacity=".25"/>
        <rect x="16" y="96" width="184" height="22" rx="5" fill="#f1f5f9"/>
        <rect x="24" y="102" width="66" height="4" rx="2" fill="#94a3b8"/>
        <rect x="16" y="124" width="184" height="22" rx="5" fill="#f1f5f9"/>
        <rect x="24" y="130" width="58" height="4" rx="2" fill="#94a3b8"/>
        <rect x="176" y="60" width="76" height="70" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <text x="214" y="74" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Trafik Organik</text>
        <path d="M186 108L200 98L212 101L226 86L242 80" stroke="#009b4b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="242" cy="80" r="2.8" fill="#009b4b"/>
        <rect x="188" y="113" width="52" height="11" rx="4" fill="#053d33"/>
        <text x="214" y="120.5" font-size="5" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Organik #1</text>
    </svg>

    @elseif($uiKind === 'geo')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">AI Search Recommendation</text>
        <rect x="16" y="26" width="190" height="18" rx="6" fill="#f1f5f9"/>
        <rect x="24" y="33" width="110" height="4" rx="2" fill="#0f172a"/>
        <rect x="16" y="50" width="194" height="94" rx="7" fill="#f8fafc" stroke="#e2e8f0"/>
        <rect x="24" y="58" width="56" height="11" rx="5.5" fill="#053d33"/>
        <text x="52" y="65.5" font-size="5" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">AI Citation</text>
        <rect x="24" y="76" width="144" height="4" rx="2" fill="#64748b" fill-opacity=".6"/>
        <rect x="24" y="84" width="128" height="4" rx="2" fill="#94a3b8" fill-opacity=".5"/>
        <rect x="24" y="96" width="150" height="38" rx="6" fill="#e6f4ee" stroke="#009b4b" stroke-width="1"/>
        <circle cx="37" cy="115" r="6.5" fill="#009b4b"/>
        <text x="48" y="112" font-size="6.5" font-weight="800" fill="#053d33" font-family="Montserrat, sans-serif">Rekomendasi #1: Brand Anda</text>
        <rect x="48" y="118" width="84" height="3.5" rx="1.75" fill="#009b4b" fill-opacity=".4"/>
        <rect x="176" y="48" width="76" height="72" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <text x="214" y="62" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Dikutip Oleh</text>
        @foreach([['y'=>70,'t'=>'ChatGPT','c'=>'#10a37f'],['y'=>86,'t'=>'Gemini AI','c'=>'#4285F4'],['y'=>102,'t'=>'Perplexity','c'=>'#053d33']] as $ai)
        <rect x="186" y="{{ $ai['y'] }}" width="56" height="12" rx="4" fill="#ecfdf5"/>
        <circle cx="194" cy="{{ $ai['y'] + 6 }}" r="2.4" fill="{{ $ai['c'] }}"/>
        <text x="200" y="{{ $ai['y'] + 8 }}" font-size="5.5" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">{{ $ai['t'] }}</text>
        @endforeach
    </svg>

    @elseif($uiKind === 'google-ads')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <path d="M43 20L47.5 11.5" stroke="#FBBC05" stroke-width="2.6" stroke-linecap="round"/>
        <path d="M47.5 11.5L52 20" stroke="#4285F4" stroke-width="2.6" stroke-linecap="round"/>
        <circle cx="43" cy="20" r="1.6" fill="#34A853"/>
        <text x="58" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Google Ads Search</text>
        <rect x="16" y="28" width="194" height="50" rx="6" fill="#f0fdf4" stroke="#4285F4" stroke-width="1"/>
        <rect x="24" y="35" width="40" height="10" rx="3" fill="#4285F4"/>
        <text x="44" y="42" font-size="5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Bersponsor</text>
        <rect x="70" y="37" width="84" height="5.5" rx="2.75" fill="#053d33"/>
        <rect x="24" y="51" width="144" height="4" rx="2" fill="#64748b" fill-opacity=".45"/>
        <rect x="24" y="60" width="96" height="4" rx="2" fill="#009b4b" fill-opacity=".5"/>
        <rect x="16" y="86" width="92" height="56" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
        <text x="24" y="100" font-size="5.8" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">ROAS &amp; Konversi</text>
        <path d="M24 130L42 120L58 123L76 110L96 104" stroke="#009b4b" stroke-width="2" stroke-linecap="round"/>
        <rect x="116" y="86" width="94" height="56" rx="5" fill="#f1f5f9"/>
        <text x="124" y="100" font-size="5.8" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">Filter Keyword</text>
        <rect x="124" y="108" width="52" height="4" rx="2" fill="#009b4b"/>
        <rect x="124" y="117" width="44" height="4" rx="2" fill="#94a3b8"/>
        <rect x="180" y="42" width="72" height="54" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
        <circle cx="216" cy="60" r="10" fill="#f8fafc" stroke="#4285F4" stroke-width="1.6"/>
        <text x="216" y="63.5" font-size="9.5" font-weight="800" fill="#4285F4" text-anchor="middle" font-family="Montserrat, sans-serif">G</text>
        <text x="216" y="82" font-size="5.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Google Ads</text>
    </svg>

    @elseif($uiKind === 'meta-ads')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <path d="M42 15C42 12.8 44.8 12 46.5 14.5C48.2 17 51 16.5 51 14.2C51 12.4 48.2 12 46.5 14.5C44.8 17 42 16.8 42 15Z" stroke="#0668E1" stroke-width="1.8"/>
        <text x="57" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Meta &amp; Instagram Ads</text>
        <rect x="16" y="28" width="136" height="116" rx="7" fill="#f8fafc" stroke="#e2e8f0"/>
        <circle cx="28" cy="40" r="6" fill="#0668E1" fill-opacity=".15" stroke="#0668E1" stroke-width="1"/>
        <rect x="38" y="36" width="44" height="4" rx="2" fill="#0f172a"/>
        <text x="38" y="45" font-size="4.8" font-weight="600" fill="#0668E1" font-family="Montserrat, sans-serif">Bersponsor</text>
        <rect x="24" y="52" width="120" height="58" rx="5" fill="#e6f4ee"/>
        <rect x="32" y="64" width="60" height="6" rx="3" fill="#053d33"/>
        <rect x="32" y="74" width="48" height="4" rx="2" fill="#009b4b" fill-opacity=".45"/>
        <rect x="24" y="116" width="120" height="18" rx="4" fill="#0668E1"/>
        <text x="84" y="127" font-size="6" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Kirim Pesan WA</text>
        <rect x="160" y="28" width="90" height="116" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
        <circle cx="186" cy="52" r="10" fill="#eff6ff" stroke="#0668E1" stroke-width="1.4"/>
        <text x="186" y="55" font-size="8" font-weight="800" fill="#0668E1" text-anchor="middle" font-family="Montserrat, sans-serif">f</text>
        <rect x="206" y="42" width="20" height="20" rx="6" fill="#fdf2f8" stroke="#E1306C" stroke-width="1.4"/>
        <circle cx="216" cy="52" r="4.5" stroke="#E1306C" stroke-width="1.3"/>
        <circle cx="221.5" cy="46.5" r="1" fill="#E1306C"/>
        <text x="205" y="75" font-size="5.8" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Meta Ads Manager</text>
        <rect x="172" y="84" width="66" height="10" rx="3" fill="#ecfdf5"/>
        <rect x="172" y="99" width="54" height="4" rx="2" fill="#94a3b8"/>
        <rect x="172" y="114" width="66" height="16" rx="4" fill="#009b4b"/>
        <text x="205" y="124" font-size="5.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">CPL Terukur</text>
    </svg>

    @elseif($uiKind === 'tiktok-ads')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">TikTok For Business Ads</text>
        <rect x="18" y="28" width="84" height="118" rx="9" fill="#0f172a"/>
        <rect x="24" y="36" width="38" height="10" rx="5" fill="#FE2C55"/>
        <text x="43" y="42.5" font-size="4.8" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">TikTok Ad</text>
        <circle cx="60" cy="82" r="12" fill="#ffffff" fill-opacity=".18"/>
        <path d="M56 76L66 82L56 88V76Z" fill="#25F4EE"/>
        <rect x="26" y="114" width="68" height="18" rx="4" fill="#009b4b"/>
        <text x="60" y="125" font-size="5.5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Shop / WA CTA</text>
        <rect x="114" y="28" width="136" height="118" rx="8" fill="#f8fafc" stroke="#e2e8f0"/>
        <circle cx="136" cy="48" r="10" fill="#0f172a"/>
        <path d="M137 42V50C137 51.6 135.7 53 134 53C132.3 53 131 51.6 131 50C131 48.3 132.3 47 134 47" stroke="#25F4EE" stroke-width="1.8" stroke-linecap="round"/>
        <path d="M137 42C138.2 44 140 44.8 141.5 45" stroke="#FE2C55" stroke-width="1.8" stroke-linecap="round"/>
        <text x="152" y="47" font-size="6.5" font-weight="800" fill="#0f172a" font-family="Montserrat, sans-serif">TikTok Ads Manager</text>
        <text x="152" y="55" font-size="5.2" font-weight="600" fill="#009b4b" font-family="Montserrat, sans-serif">Hook 3 Detik + Pixel</text>
        <rect x="124" y="68" width="116" height="28" rx="5" fill="#ecfdf5"/>
        <path d="M132 88L152 80L174 82L198 73L228 70" stroke="#009b4b" stroke-width="2" stroke-linecap="round"/>
        <rect x="124" y="104" width="54" height="30" rx="5" fill="#ffffff" stroke="#e2e8f0"/>
        <rect x="186" y="104" width="54" height="30" rx="5" fill="#053d33"/>
        <text x="213" y="122" font-size="6.5" font-weight="800" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">3.4x ROAS</text>
    </svg>

    @elseif($uiKind === 'linkedin-ads')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <rect x="40" y="10" width="11" height="11" rx="2.5" fill="#0A66C2"/>
        <text x="45.5" y="18" font-size="7" font-weight="800" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">in</text>
        <text x="57" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">LinkedIn B2B Ads</text>
        <rect x="16" y="28" width="154" height="116" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
        <rect x="24" y="36" width="60" height="5" rx="2.5" fill="#0A66C2"/>
        <rect x="24" y="46" width="138" height="44" rx="5" fill="#e6f4ee"/>
        <rect x="24" y="96" width="90" height="4" rx="2" fill="#64748b"/>
        <rect x="24" y="114" width="76" height="18" rx="4" fill="#0A66C2"/>
        <text x="62" y="125" font-size="5.8" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Lead Gen Form</text>
        <rect x="176" y="42" width="76" height="86" rx="8" fill="#ffffff" stroke="#0A66C2" stroke-width="1.2"/>
        <rect x="202" y="52" width="24" height="24" rx="6" fill="#0A66C2"/>
        <text x="214" y="69" font-size="13" font-weight="800" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">in</text>
        <text x="214" y="89" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Target B2B</text>
        <text x="214" y="99" font-size="5.2" fill="#64748b" text-anchor="middle" font-family="Montserrat, sans-serif">CEO &bull; Procurement</text>
        <rect x="190" y="106" width="48" height="13" rx="4" fill="#009b4b"/>
    </svg>

    @elseif($uiKind === 'retargeting')
    {{-- Retargeting Campaign: Funnel Pengunjung Kembali -> Iklan Pengingat -> Closing --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Retargeting Funnel</text>
        <rect x="16" y="28" width="194" height="116" rx="7" fill="#f8fafc" stroke="#e2e8f0"/>
        <rect x="26" y="42" width="54" height="28" rx="5" fill="#ffffff" stroke="#cbd5e1"/>
        <text x="53" y="59" font-size="5.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Visitor Web</text>
        <path d="M80 56H96" stroke="#009b4b" stroke-width="1.5"/>
        <rect x="96" y="42" width="60" height="28" rx="5" fill="#053d33"/>
        <text x="126" y="59" font-size="5.5" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Pixel Follow-up</text>
        <rect x="26" y="84" width="130" height="46" rx="6" fill="#e6f4ee"/>
        <text x="36" y="102" font-size="6" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">Iklan Pengingat Lintas Platform</text>
        <rect x="36" y="110" width="84" height="5" rx="2.5" fill="#009b4b" fill-opacity=".4"/>
        <rect x="176" y="48" width="76" height="68" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <text x="214" y="68" font-size="10" font-weight="800" fill="#009b4b" text-anchor="middle" font-family="Montserrat, sans-serif">2.6x</text>
        <text x="214" y="80" font-size="5.8" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Closing Rate</text>
        <rect x="190" y="90" width="48" height="12" rx="4" fill="#053d33"/>
        <text x="214" y="98" font-size="5" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Warm Leads</text>
    </svg>

    @elseif($uiKind === 'multi-ads')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Multi-Channel Ads &amp; ROI</text>
        <rect x="16" y="28" width="60" height="34" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
        <circle cx="30" cy="45" r="7" fill="#eff6ff" stroke="#4285F4" stroke-width="1.3"/>
        <text x="30" y="48" font-size="7" font-weight="800" fill="#4285F4" text-anchor="middle" font-family="Montserrat, sans-serif">G</text>
        <text x="53" y="47" font-size="5.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Google</text>
        <rect x="82" y="28" width="60" height="34" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
        <circle cx="96" cy="45" r="7" fill="#eff6ff" stroke="#0668E1" stroke-width="1.3"/>
        <text x="96" y="48" font-size="7" font-weight="800" fill="#0668E1" text-anchor="middle" font-family="Montserrat, sans-serif">M</text>
        <text x="118" y="47" font-size="5.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Meta</text>
        <rect x="148" y="28" width="62" height="34" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
        <circle cx="162" cy="45" r="7" fill="#0f172a"/>
        <text x="162" y="47.5" font-size="6.5" font-weight="800" fill="#25F4EE" text-anchor="middle" font-family="Montserrat, sans-serif">T</text>
        <text x="186" y="47" font-size="5.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">TikTok</text>
        <rect x="16" y="70" width="194" height="72" rx="6" fill="#e6f4ee"/>
        <path d="M28 128L66 112L102 115L142 92L192 80" stroke="#009b4b" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="192" cy="80" r="3.5" fill="#053d33"/>
        <rect x="182" y="60" width="70" height="62" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <text x="217" y="78" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Total Leads</text>
        <text x="217" y="96" font-size="11" font-weight="800" fill="#009b4b" text-anchor="middle" font-family="Montserrat, sans-serif">+184%</text>
        <rect x="193" y="102" width="48" height="12" rx="4" fill="#053d33"/>
        <text x="217" y="110" font-size="5.2" font-weight="700" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">Full Funnel</text>
    </svg>

    @elseif($uiKind === 'social')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Social Media &amp; Content</text>
        @foreach([['x'=>16,'bg'=>'#e6f4ee'],['x'=>78,'bg'=>'#dcfce7'],['x'=>140,'bg'=>'#f1f5f9']] as $card)
        <rect x="{{ $card['x'] }}" y="28" width="54" height="80" rx="6" fill="{{ $card['bg'] }}" stroke="#e2e8f0"/>
        <circle cx="{{ $card['x'] + 27 }}" cy="61" r="9" fill="#053d33" fill-opacity=".85"/>
        <path d="M{{ $card['x'] + 25 }} 57L{{ $card['x'] + 31 }} 61L{{ $card['x'] + 25 }} 65V57Z" fill="#ffffff"/>
        <rect x="{{ $card['x'] + 7 }}" y="90" width="40" height="4" rx="2" fill="#053d33"/>
        <rect x="{{ $card['x'] + 7 }}" y="97" width="26" height="3.5" rx="1.75" fill="#009b4b" fill-opacity=".45"/>
        @endforeach
        <rect x="16" y="116" width="178" height="26" rx="5" fill="#f8fafc" stroke="#e2e8f0"/>
        <rect x="24" y="124" width="76" height="4" rx="2" fill="#053d33"/>
        <rect x="24" y="131" width="52" height="3.5" rx="1.75" fill="#94a3b8"/>
        <rect x="176" y="42" width="76" height="88" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
        <text x="214" y="56" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Channel Aktif</text>
        <rect x="186" y="64" width="16" height="16" rx="4.5" fill="#fdf2f8" stroke="#E1306C" stroke-width="1.2"/>
        <circle cx="194" cy="72" r="3.5" stroke="#E1306C" stroke-width="1.2"/>
        <text x="208" y="74.5" font-size="5.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Instagram</text>
        <rect x="186" y="85" width="16" height="16" rx="4.5" fill="#0f172a"/>
        <text x="194" y="96" font-size="7" font-weight="800" fill="#25F4EE" text-anchor="middle" font-family="Montserrat, sans-serif">T</text>
        <text x="208" y="95.5" font-size="5.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">TikTok</text>
        <rect x="186" y="106" width="16" height="14" rx="4" fill="#FF0000"/>
        <path d="M192.5 110.5L196.5 113L192.5 115.5V110.5Z" fill="#ffffff"/>
        <text x="208" y="115.5" font-size="5.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">YouTube</text>
    </svg>

    @elseif($uiKind === 'kol')
    {{-- Influencer & KOL Marketing: Profile Cards + Engagement Rate & Brand Collab --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Influencer &amp; KOL Match</text>
        @foreach([['x'=>16,'er'=>'8.4%'],['x'=>80,'er'=>'6.9%'],['x'=>144,'er'=>'9.1%']] as $kol)
        <rect x="{{ $kol['x'] }}" y="28" width="56" height="86" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
        <circle cx="{{ $kol['x'] + 28 }}" cy="50" r="11" fill="#dcfce7"/>
        <circle cx="{{ $kol['x'] + 28 }}" cy="47" r="4" fill="#053d33"/>
        <path d="M{{ $kol['x'] + 20 }} 58C{{ $kol['x'] + 20 }} 54 {{ $kol['x'] + 36 }} 54 {{ $kol['x'] + 36 }} 58" fill="#053d33"/>
        <rect x="{{ $kol['x'] + 10 }}" y="68" width="36" height="4" rx="2" fill="#0f172a"/>
        <text x="{{ $kol['x'] + 28 }}" y="84" font-size="7" font-weight="800" fill="#009b4b" text-anchor="middle" font-family="Montserrat, sans-serif">ER {{ $kol['er'] }}</text>
        <rect x="{{ $kol['x'] + 10 }}" y="92" width="36" height="12" rx="4" fill="#053d33"/>
        @endforeach
        <rect x="16" y="122" width="184" height="22" rx="5" fill="#e6f4ee"/>
        <rect x="176" y="54" width="76" height="60" rx="8" fill="#ffffff" stroke="#E1306C" stroke-width="1.2"/>
        <text x="214" y="74" font-size="6.2" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Micro - Macro KOL</text>
        <rect x="190" y="84" width="48" height="14" rx="4" fill="#009b4b"/>
        <text x="214" y="93" font-size="5.3" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Brief Ready</text>
    </svg>

    @elseif($uiKind === 'cro')
    {{-- Conversion Rate Optimization (CRO): A/B Test Variant Winner --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Conversion &amp; A/B Test</text>
        <rect x="16" y="30" width="90" height="114" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
        <text x="24" y="44" font-size="6" font-weight="700" fill="#64748b" font-family="Montserrat, sans-serif">Versi A</text>
        <rect x="24" y="54" width="74" height="46" rx="4" fill="#e2e8f0"/>
        <text x="24" y="120" font-size="10" font-weight="800" fill="#64748b" font-family="Montserrat, sans-serif">2.1% CVR</text>
        <rect x="114" y="30" width="96" height="114" rx="6" fill="#e6f4ee" stroke="#009b4b" stroke-width="1.2"/>
        <text x="122" y="44" font-size="6" font-weight="800" fill="#053d33" font-family="Montserrat, sans-serif">Versi B (Optimasi)</text>
        <rect x="122" y="54" width="80" height="46" rx="4" fill="#ffffff"/>
        <rect x="130" y="76" width="46" height="12" rx="6" fill="#009b4b"/>
        <text x="122" y="120" font-size="11" font-weight="800" fill="#009b4b" font-family="Montserrat, sans-serif">5.8% CVR</text>
        <rect x="180" y="56" width="72" height="54" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <text x="216" y="76" font-size="8" font-weight="800" fill="#009b4b" text-anchor="middle" font-family="Montserrat, sans-serif">+176%</text>
        <text x="216" y="89" font-size="5.5" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Uplift Leads</text>
    </svg>

    @elseif($uiKind === 'audit')
    {{-- Konsultan Digital Marketing & Digital Marketing Audit: Audit Score Gauge + Checklist --}}
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Marketing Audit &amp; Strategi</text>
        <rect x="16" y="28" width="194" height="56" rx="6" fill="#053d33"/>
        <circle cx="52" cy="56" r="18" fill="#ffffff" fill-opacity=".12" stroke="#7de71e" stroke-width="2.2"/>
        <text x="52" y="59" font-size="9.5" font-weight="800" fill="#7de71e" text-anchor="middle" font-family="Montserrat, sans-serif">88%</text>
        <rect x="82" y="42" width="84" height="6" rx="3" fill="#ffffff"/>
        <rect x="82" y="53" width="104" height="4" rx="2" fill="#dcfce7" fill-opacity=".5"/>
        <rect x="82" y="63" width="60" height="10" rx="5" fill="#009b4b"/>
        @foreach([[16,92,'Audit Funnel'],[82,92,'Skor Iklan'],[148,92,'Roadmap KPI']] as [$bx,$by,$bt])
        <rect x="{{ $bx }}" y="{{ $by }}" width="60" height="50" rx="5" fill="#f1f5f9"/>
        <text x="{{ $bx + 8 }}" y="{{ $by + 16 }}" font-size="5.5" font-weight="700" fill="#053d33" font-family="Montserrat, sans-serif">{{ $bt }}</text>
        <rect x="{{ $bx + 8 }}" y="{{ $by + 24 }}" width="44" height="14" rx="3" fill="#e6f4ee"/>
        @endforeach
        <rect x="180" y="54" width="72" height="52" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <text x="216" y="74" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Action Plan</text>
        <rect x="192" y="82" width="48" height="12" rx="4" fill="#009b4b"/>
        <text x="216" y="90" font-size="5" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Siap Eksekusi</text>
    </svg>

    @elseif($uiKind === 'whatsapp')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#25D366"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">WhatsApp Broadcast &amp; CRM</text>
        <rect x="16" y="28" width="190" height="116" rx="7" fill="#f8fafc" stroke="#e2e8f0"/>
        <rect x="24" y="38" width="120" height="26" rx="6" fill="#e6f4ee" stroke="#25D366" stroke-opacity=".5"/>
        <rect x="32" y="45" width="76" height="4" rx="2" fill="#053d33"/>
        <rect x="32" y="53" width="54" height="3.5" rx="1.75" fill="#009b4b" fill-opacity=".45"/>
        <rect x="46" y="72" width="126" height="28" rx="6" fill="#ffffff" stroke="#e2e8f0"/>
        <rect x="54" y="80" width="84" height="4" rx="2" fill="#0f172a"/>
        <rect x="54" y="88" width="60" height="3.5" rx="1.75" fill="#94a3b8"/>
        <rect x="24" y="108" width="108" height="24" rx="6" fill="#dcfce7"/>
        <rect x="32" y="118" width="64" height="4" rx="2" fill="#053d33"/>
        <rect x="176" y="46" width="76" height="68" rx="8" fill="#ffffff" stroke="#25D366" stroke-width="1.3"/>
        <circle cx="214" cy="68" r="11" fill="#25D366"/>
        <path d="M209 65C209 65 211 63.5 214 64.5C217 65.5 219 68 218.5 71C218 73.5 215 74 212 72.5L209 73.5L210 70.5C208.8 68.5 209 65 209 65Z" stroke="#ffffff" stroke-width="1.5" fill="none"/>
        <text x="214" y="92" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">WA Official</text>
        <rect x="190" y="98" width="48" height="10" rx="3" fill="#ecfdf5"/>
        <text x="214" y="105" font-size="5" font-weight="700" fill="#007a3b" text-anchor="middle" font-family="Montserrat, sans-serif">Auto Follow-up</text>
    </svg>

    @elseif($uiKind === 'email' || $uiKind === 'writing')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">{{ $uiKind === 'email' ? 'Email Automation' : 'SEO Content Writing' }}</text>
        <rect x="16" y="28" width="194" height="116" rx="7" fill="#f8fafc" stroke="#e2e8f0"/>
        <rect x="26" y="38" width="124" height="24" rx="5" fill="#e6f4ee"/>
        <rect x="34" y="47" width="84" height="5" rx="2.5" fill="#053d33"/>
        <rect x="26" y="70" width="150" height="4" rx="2" fill="#64748b" fill-opacity=".6"/>
        <rect x="26" y="80" width="136" height="4" rx="2" fill="#94a3b8" fill-opacity=".5"/>
        <rect x="26" y="90" width="142" height="4" rx="2" fill="#94a3b8" fill-opacity=".5"/>
        <rect x="26" y="106" width="110" height="26" rx="5" fill="#ffffff" stroke="#e2e8f0"/>
        <rect x="180" y="50" width="72" height="62" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <circle cx="216" cy="70" r="8" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.2"/>
        <text x="216" y="90" font-size="6" font-weight="800" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">{{ $uiKind === 'email' ? 'Open 42%' : 'SEO Score 95' }}</text>
        <rect x="192" y="96" width="48" height="10" rx="3" fill="#009b4b"/>
    </svg>

    @elseif($uiKind === 'branding')
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Brand Identity Kit</text>
        <rect x="16" y="28" width="96" height="68" rx="6" fill="#053d33"/>
        <circle cx="64" cy="57" r="16" stroke="#7de71e" stroke-width="2" stroke-dasharray="3 2"/>
        <rect x="55" y="48" width="18" height="18" rx="4" fill="#009b4b"/>
        <text x="64" y="85" font-size="5.8" font-weight="700" fill="#ffffff" text-anchor="middle" font-family="Montserrat, sans-serif">Logo &amp; Grid</text>
        <rect x="120" y="28" width="100" height="68" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
        <text x="128" y="41" font-size="6" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Palet Warna &amp; Font</text>
        <rect x="128" y="48" width="22" height="22" rx="4" fill="#053d33"/>
        <rect x="155" y="48" width="22" height="22" rx="4" fill="#009b4b"/>
        <rect x="182" y="48" width="22" height="22" rx="4" fill="#7de71e"/>
        <rect x="128" y="77" width="66" height="4" rx="2" fill="#0f172a"/>
        <rect x="128" y="84" width="48" height="3.5" rx="1.75" fill="#94a3b8"/>
        <rect x="16" y="104" width="204" height="40" rx="6" fill="#e6f4ee"/>
        <rect x="24" y="112" width="54" height="24" rx="4" fill="#ffffff"/>
        <rect x="86" y="112" width="54" height="24" rx="4" fill="#ffffff"/>
        <rect x="148" y="112" width="54" height="24" rx="4" fill="#ffffff"/>
        <rect x="184" y="46" width="68" height="40" rx="8" fill="#ffffff" stroke="#e2e8f0"/>
        <circle cx="218" cy="59" r="6.5" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.3"/>
        <text x="218" y="75" font-size="5.8" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">Brand Guideline</text>
    </svg>

    @else
    <svg viewBox="0 0 260 165" fill="none" class="relative z-10 w-full h-auto drop-shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
        <rect x="6" y="6" width="224" height="150" rx="9" fill="#ffffff"/>
        <circle cx="16" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="23" cy="15" r="2.2" fill="#cbd5e1"/><circle cx="30" cy="15" r="2.2" fill="#009b4b"/>
        <text x="42" y="17.5" font-size="6.5" font-weight="700" fill="#0f172a" font-family="Montserrat, sans-serif">Solusi Digital HVM</text>
        <rect x="16" y="28" width="204" height="66" rx="6" fill="#e6f4ee"/>
        <path d="M28 80L64 66L98 70L138 46L182 38" stroke="#009b4b" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="182" cy="38" r="3.5" fill="#053d33"/>
        <rect x="16" y="102" width="96" height="42" rx="5" fill="#f1f5f9"/>
        <rect x="120" y="102" width="100" height="42" rx="5" fill="#f1f5f9"/>
        <rect x="184" y="48" width="68" height="42" rx="8" fill="#ffffff" stroke="#009b4b" stroke-width="1.2"/>
        <circle cx="218" cy="62" r="6.5" fill="#ecfdf5" stroke="#009b4b" stroke-width="1.3"/>
        <text x="218" y="78" font-size="5.8" font-weight="700" fill="#0f172a" text-anchor="middle" font-family="Montserrat, sans-serif">High ROI</text>
    </svg>
    @endif
</div>

{{-- ===== WA DUAL AGENT BUTTON - Bottom RIGHT ===== --}}
<div id="hvm-wa-widget">
    <div id="hvm-wa-panel">
        <div class="wa-header-bubble">
            <p class="text-white dark:text-[#9acb03]" style="font-size:10px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;">HVM Digital - Chat Langsung</p>
            <p style="color:rgba(255,255,255,.85);font-size:12px;font-weight:300;margin-top:2px;">Pilih siapa yang ingin Anda hubungi</p>
        </div>

        @php
            $agent1Name = setting('cs_agent_1_name', 'Ilham');
            $agent1Role = setting('cs_agent_1_role', 'Business Development');
            $agent1Wa   = setting('cs_agent_1_wa', '6285162612373');
            $agent1Av   = setting('cs_agent_1_avatar');
            $agent1Init = strtoupper(substr($agent1Name, 0, 1));
            $agent1Ok   = $agent1Av && (str_starts_with($agent1Av, 'http') || (str_starts_with($agent1Av, 'images/') ? file_exists(public_path($agent1Av)) : \Illuminate\Support\Facades\Storage::disk('public')->exists($agent1Av)));
        @endphp
        <button type="button"
                data-wa-url="{{ wa_link('Halo ' . $agent1Name . ', saya ingin konsultasi jasa website HVM Digital', $agent1Wa) }}"
                onclick="trackWaClick('agent-1')" class="wa-agent-card">
            <div class="wa-agent-img-wrap">
                @if($agent1Ok)
                <img src="{{ get_image_url($agent1Av) }}" alt="{{ $agent1Name }}" class="img" width="48" height="48" loading="lazy">
                @else
                <span class="img flex items-center justify-center bg-[#009b4b] text-white font-bold text-base">{{ $agent1Init }}</span>
                @endif
                <span class="wa-online-dot"></span>
            </div>
            <div class="info" style="flex:1;min-width:0;">
                <p class="name">{{ $agent1Name }}</p>
                <p class="role">{{ $agent1Role }}</p>
                <p class="num">+{{ $agent1Wa }}</p>
            </div>
            <svg class="wa-ico" width="28" height="28" fill="currentColor"><use href="#icon-whatsapp"/></svg>
        </button>

        @php
            $agent2Name = setting('cs_agent_2_name', 'HVM Digital Office');
            $agent2Role = setting('cs_agent_2_role', 'General Inquiry & Sales');
            $agent2Wa   = setting('cs_agent_2_wa', '6285179982373');
            $agent2Av   = setting('cs_agent_2_avatar');
            $agent2Init = strtoupper(substr($agent2Name, 0, 1));
            $agent2Ok   = $agent2Av && (str_starts_with($agent2Av, 'http') || (str_starts_with($agent2Av, 'images/') ? file_exists(public_path($agent2Av)) : \Illuminate\Support\Facades\Storage::disk('public')->exists($agent2Av)));
        @endphp
        <button type="button"
                data-wa-url="{{ wa_link('Halo ' . $agent2Name . ', saya ingin konsultasi jasa website', $agent2Wa) }}"
                onclick="trackWaClick('agent-2')" class="wa-agent-card">
            <div class="wa-agent-img-wrap">
                @if($agent2Ok)
                <img src="{{ get_image_url($agent2Av) }}" alt="{{ $agent2Name }}" class="img" width="48" height="48" loading="lazy">
                @else
                <span class="img flex items-center justify-center bg-[#009b4b] text-white font-bold text-base">{{ $agent2Init }}</span>
                @endif
                <span class="wa-online-dot"></span>
            </div>
            <div class="info" style="flex:1;min-width:0;">
                <p class="name">{{ $agent2Name }}</p>
                <p class="role">{{ $agent2Role }}</p>
                <p class="num">+{{ $agent2Wa }}</p>
            </div>
            <svg class="wa-ico" width="28" height="28" fill="currentColor"><use href="#icon-whatsapp"/></svg>
        </button>

        <p class="text-black/70 dark:text-[#999]" style="text-align:center;font-size:10px;font-weight:400;">Senin–Sabtu, 08.00–21.00 WIB</p>
    </div>

    <button type="button" class="wa-toggle-new-btn" onclick="toggleWaPanel()" aria-label="Konsultasi HVM Digital">
        <div class="wa-pill-bubble" id="wa-btn-label">Konsultasi Gratis</div>
        <div class="wa-img-wrapper">
            @php $toggleAvatar = setting('cs_toggle_avatar'); @endphp
            <img src="{{ $toggleAvatar ? get_image_url($toggleAvatar) : asset('images/whatsapp/office.webp') }}" alt="CS HVM Digital" width="54" height="54" loading="lazy">
            <span class="wa-pulse-dot"></span>
        </div>
    </button>

    @yield('floating_bottom')
</div>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>Suroboyo Verse - Jalan Tunjungan 3D | HVM Digital</title>
    <style>
        :root {
            --bg-glass: rgba(11, 18, 20, 0.72);
            --bg-card: rgba(10, 16, 18, 0.88);
            --border: rgba(255, 255, 255, 0.12);
            --accent: #a3f728;
            --route: #ff5a26;
            --text: #f3f7f5;
            --muted: #8ea3a1;
        }
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; user-select: none; }
        html, body {
            margin: 0; padding: 0; width: 100%; height: 100%;
            overflow: hidden; background: #070a0b; color: var(--text);
            font-family: "Inter", "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            touch-action: none;
        }
        canvas { display: block; outline: none; }
        #game-view-cursor { cursor: grab; }

        /* Loading Screen */
        #loading {
            position: fixed; inset: 0; z-index: 90;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            background: radial-gradient(circle at 50% 25%, #12362a 0%, #070b0c 70%);
            transition: opacity 0.4s ease;
        }
        .ld-tag { font-size: 10.5px; letter-spacing: 0.24em; text-transform: uppercase; color: var(--accent); font-weight: 700; margin-bottom: 10px; }
        .ld-title { font-size: 28px; font-weight: 800; margin: 0 0 6px; letter-spacing: -0.025em; }
        .ld-sub { font-size: 13px; color: var(--muted); margin: 0 0 22px; text-align: center; padding: 0 24px; }
        .ld-track { width: min(280px, 78vw); height: 4px; background: rgba(255,255,255,0.12); border-radius: 99px; overflow: hidden; }
        #loading-bar { height: 100%; width: 4%; background: linear-gradient(90deg, #16a34a, var(--accent)); border-radius: 99px; transition: width 0.18s ease; }
        #loading-status { margin-top: 10px; font-size: 12px; color: #c8d6d2; }

        .glass {
            background: var(--bg-glass);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border);
            box-shadow: 0 12px 32px rgba(0,0,0,0.38), inset 0 1px 0 rgba(255,255,255,0.06);
        }

        /* Top-Left Compact Telemetry Bar */
        .tl-bar {
            position: fixed;
            top: max(14px, env(safe-area-inset-top, 0px));
            left: max(14px, env(safe-area-inset-left, 0px));
            z-index: 30;
            display: flex; align-items: center; gap: 8px;
        }
        .icon-btn {
            width: 38px; height: 38px; border-radius: 12px;
            display: inline-flex; align-items: center; justify-content: center;
            color: var(--text); text-decoration: none; cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .icon-btn:hover { background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.26); }
        .status-pill {
            display: flex; align-items: center; gap: 10px;
            height: 38px; padding: 0 14px 0 12px; border-radius: 12px;
        }
        .dot-live {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--accent); box-shadow: 0 0 10px var(--accent);
        }
        .st-title { font-size: 11px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; }
        .st-sep { color: rgba(255,255,255,0.24); font-size: 11px; }
        .st-meta { font-size: 11px; color: var(--muted); font-weight: 600; }
        #fps-badge { font-size: 11px; font-weight: 800; color: var(--accent); font-variant-numeric: tabular-nums; }

        /* Top-Right Circular Moon Minimap (Image 1 Style!) */
        .minimap-btn {
            position: fixed;
            top: max(14px, env(safe-area-inset-top, 0px));
            right: max(14px, env(safe-area-inset-right, 0px));
            z-index: 32;
            width: 108px; height: 108px;
            border-radius: 50%;
            padding: 0;
            overflow: hidden;
            background: #070908;
            border: 1.5px solid rgba(255, 255, 255, 0.22);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.55), 0 0 0 4px rgba(10, 16, 18, 0.35);
            cursor: pointer;
            transition: transform 0.18s ease, border-color 0.18s ease;
        }
        .minimap-btn:hover { transform: scale(1.04); border-color: var(--route); }
        #minimap-canvas { width: 100%; height: 100%; display: block; }
        .minimap-expand-hint {
            position: absolute; bottom: 6px; left: 50%; transform: translateX(-50%);
            font-size: 8.5px; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase;
            color: rgba(255,255,255,0.78);
            background: rgba(7,9,8,0.78); padding: 2px 6px; border-radius: 99px;
            pointer-events: none;
        }

        /* Fullscreen Interactive Map Modal (Image 1 Style!) */
        #map-modal {
            position: fixed; inset: 0; z-index: 70;
            background: #050706;
            display: none; flex-direction: column;
        }
        #map-modal.open { display: flex; }
        #fullmap-canvas { width: 100%; height: 100%; display: block; cursor: grab; touch-action: none; }
        #fullmap-canvas:active { cursor: grabbing; }
        .map-head {
            position: fixed; top: max(18px, env(safe-area-inset-top, 0px));
            left: max(20px, env(safe-area-inset-left, 0px));
            right: max(20px, env(safe-area-inset-right, 0px));
            z-index: 75; display: flex; align-items: flex-start; justify-content: space-between; pointer-events: none;
        }
        .map-head-info { pointer-events: auto; }
        .map-kicker { font-size: 10px; letter-spacing: 0.2em; text-transform: uppercase; color: var(--route); font-weight: 800; }
        .map-title { font-size: 28px; font-weight: 800; margin: 4px 0 2px; letter-spacing: -0.025em; }
        .map-sub { font-size: 12.5px; color: #8c9693; }
        .map-close {
            pointer-events: auto;
            width: 44px; height: 44px; border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.22);
            background: rgba(18, 22, 21, 0.85); color: #fff;
            font-size: 22px; line-height: 1; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .map-close:hover { background: var(--route); border-color: var(--route); }
        .map-zoom-controls {
            position: fixed; right: max(20px, env(safe-area-inset-right, 0px));
            bottom: max(28px, env(safe-area-inset-bottom, 0px));
            z-index: 75; display: flex; flex-direction: column; gap: 8px;
        }
        .map-zbtn {
            width: 42px; height: 42px; border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.18);
            background: rgba(16, 20, 19, 0.88); color: #fff;
            font-size: 20px; font-weight: 700; cursor: pointer;
        }
        .map-zbtn:hover { background: rgba(255,255,255,0.16); }
        .map-legend {
            position: fixed; left: max(20px, env(safe-area-inset-left, 0px));
            bottom: max(28px, env(safe-area-inset-bottom, 0px));
            z-index: 75; display: flex; flex-wrap: wrap; gap: 8px;
        }
        .map-pin-chip {
            border: 1px solid rgba(255,255,255,0.18);
            background: rgba(16, 20, 19, 0.86); color: #fff;
            padding: 8px 14px; border-radius: 99px;
            font-size: 12px; font-weight: 700; cursor: pointer;
        }
        .map-pin-chip:hover { border-color: var(--route); color: var(--route); }

        /* Floating Slim Bottom Dock */
        .bottom-dock {
            position: fixed;
            left: 50%;
            bottom: max(14px, env(safe-area-inset-bottom, 0px));
            transform: translateX(-50%);
            z-index: 35;
            width: min(560px, calc(100vw - 24px));
            height: 52px;
            padding: 0 8px 0 8px;
            border-radius: 16px;
            display: flex; align-items: center; gap: 10px;
        }
        .dock-play {
            height: 36px; padding: 0 14px; border-radius: 11px;
            border: 0; background: var(--accent); color: #0a120d;
            font-size: 12px; font-weight: 800; cursor: pointer; white-space: nowrap;
        }
        .dock-play:hover { background: #bdff52; }
        .dock-range { flex: 1; display: flex; align-items: center; }
        #s {
            -webkit-appearance: none; appearance: none; width: 100%; height: 4px;
            border-radius: 99px; background: rgba(255,255,255,0.18); outline: none; cursor: pointer;
        }
        #s::-webkit-slider-thumb {
            -webkit-appearance: none; width: 14px; height: 14px; border-radius: 50%;
            background: var(--route); border: 2px solid #0a1012;
            box-shadow: 0 0 10px rgba(255,90,38,0.75); cursor: pointer;
        }
        .dock-ctrl-toggle {
            height: 36px; padding: 0 13px; border-radius: 11px;
            border: 1px solid rgba(255,255,255,0.16);
            background: rgba(255,255,255,0.08); color: var(--text);
            font-size: 12px; font-weight: 700; cursor: pointer; white-space: nowrap;
        }
        .dock-ctrl-toggle.open {
            background: rgba(163,247,40,0.18); border-color: rgba(163,247,40,0.55); color: var(--accent);
        }

        /* Collapsible Big Tactical Control Center Card (Image 2 Style!) */
        #control-card {
            position: fixed;
            left: 50%;
            bottom: max(76px, calc(74px + env(safe-area-inset-bottom, 0px)));
            transform: translateX(-50%) translateY(18px);
            z-index: 40;
            width: min(680px, calc(100vw - 24px));
            max-height: calc(100dvh - 180px);
            overflow-y: auto;
            border-radius: 20px;
            padding: 18px 20px 20px;
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.14);
            box-shadow: 0 24px 60px rgba(0,0,0,0.55);
            opacity: 0; pointer-events: none;
            transition: opacity 0.22s ease, transform 0.22s ease;
        }
        #control-card.open { opacity: 1; pointer-events: auto; transform: translateX(-50%) translateY(0); }
        .cc-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
        .cc-title { font-size: 14px; font-weight: 800; letter-spacing: 0.04em; text-transform: uppercase; }
        .cc-close {
            width: 30px; height: 30px; border-radius: 9px;
            border: 1px solid rgba(255,255,255,0.14); background: rgba(255,255,255,0.06);
            color: #fff; font-size: 16px; cursor: pointer;
        }
        .cc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
        }
        .cc-section {
            padding: 12px;
            border-radius: 14px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
        }
        .cc-label {
            font-size: 10px; font-weight: 700; letter-spacing: 0.14em;
            text-transform: uppercase; color: var(--muted); margin-bottom: 9px;
        }
        .cc-btns { display: flex; flex-wrap: wrap; gap: 6px; }
        .cc-btn {
            flex: 1 1 auto;
            min-width: 78px;
            padding: 9px 11px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.06);
            color: var(--text);
            font-size: 12px; font-weight: 600;
            cursor: pointer; text-align: center;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .cc-btn:hover { background: rgba(255,255,255,0.14); }
        .cc-btn.is-active {
            background: rgba(163,247,40,0.16);
            border-color: rgba(163,247,40,0.55);
            color: var(--accent);
        }

        /* Touch Joysticks & OSD */
        .st {
            position: fixed;
            bottom: max(84px, calc(82px + env(safe-area-inset-bottom, 0px)));
            width: 110px; height: 110px; border-radius: 50%;
            background: rgba(10,16,18,0.52); backdrop-filter: blur(8px);
            border: 1.5px solid rgba(163,247,40,0.45);
            display: none; z-index: 36; touch-action: none;
        }
        .st i {
            position: absolute; left: 32px; top: 32px; width: 44px; height: 44px;
            border-radius: 50%; background: var(--accent); pointer-events: none;
        }
        #osd {
            position: fixed;
            top: max(62px, calc(58px + env(safe-area-inset-top, 0px)));
            left: max(14px, env(safe-area-inset-left, 0px));
            z-index: 30; display: none; white-space: pre-line;
            font-size: 11px; font-weight: 600; line-height: 1.45;
            padding: 8px 12px; border-radius: 11px;
        }

        /* Drive Mode Compact HUD */
        .cc-btn, .dock-play, .dock-ctrl-toggle, .drv-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .ico { width: 14px; height: 14px; flex-shrink: 0; display: block; }
        .ico-lg { width: 16px; height: 16px; flex-shrink: 0; display: block; }
        #drive-hud {
            position: fixed;
            left: 50%;
            bottom: max(76px, calc(74px + env(safe-area-inset-bottom, 0px)));
            transform: translateX(-50%);
            z-index: 36;
            display: none;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 16px;
            width: min(640px, calc(100vw - 24px));
            justify-content: space-between;
            flex-wrap: wrap;
        }
        #drive-hud.open { display: flex; }
        .drv-spd { font-size: 18px; font-weight: 900; color: var(--accent); font-variant-numeric: tabular-nums; min-width: 72px; }
        .drv-spd small { font-size: 10px; color: var(--muted); font-weight: 700; margin-left: 2px; }
        .drv-group { display: flex; gap: 5px; flex-wrap: wrap; }
        .drv-btn {
            border: 1px solid rgba(255,255,255,0.16);
            background: rgba(255,255,255,0.08);
            color: var(--text);
            border-radius: 10px;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            touch-action: none;
        }
        .drv-btn:active, .drv-btn.is-active { background: rgba(163,247,40,0.22); border-color: var(--accent); color: var(--accent); }
        .drv-btn-gas { background: rgba(34,197,94,0.28); border-color: rgba(34,197,94,0.65); }
        .drv-btn-brk { background: rgba(239,68,68,0.26); border-color: rgba(239,68,68,0.6); }

        @media (max-width: 640px) {
            .minimap-btn { width: 84px; height: 84px; }
            .st-meta { display: none; }
            .map-title { font-size: 22px; }
        }
    </style>
</head>
<body>
    <div id="loading">
        <div class="ld-tag">HVM Digital | Suroboyo Verse</div>
        <h1 class="ld-title">Jalan Tunjungan 3D</h1>
        <p class="ld-sub">Koridor realistis Siola hingga Hotel Majapahit</p>
        <div class="ld-track"><div id="loading-bar"></div></div>
        <div id="loading-status">Menyiapkan WebGL...</div>
    </div>

    <!-- Top-Left Minimal Status Bar -->
    <div class="tl-bar">
        <a href="/" class="icon-btn glass" aria-label="Kembali ke HVM Digital" title="Kembali">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
        </a>
        <div class="status-pill glass">
            <span class="dot-live"></span>
            <span class="st-title">Suroboyo Verse</span>
            <span class="st-sep">|</span>
            <span class="st-meta" id="mode-badge">Auto Tur</span>
            <span id="fps-badge">-- FPS</span>
        </div>
        <button id="audio-quick" class="icon-btn glass" type="button" aria-label="Suara" title="Suara Kota & Hujan">
            <svg class="ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4V5z"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>
        </button>
    </div>

    <!-- Top-Right Circular Moon Minimap (Image 1 Style) -->
    <button id="minimap-btn" class="minimap-btn" type="button" aria-label="Buka peta penuh">
        <canvas id="minimap-canvas" width="216" height="216"></canvas>
        <span class="minimap-expand-hint">PETA</span>
    </button>

    <!-- Fullscreen Interactive Map Modal (Image 1 Style) -->
    <div id="map-modal" aria-hidden="true">
        <canvas id="fullmap-canvas"></canvas>
        <div class="map-head">
            <div class="map-head-info">
                <div class="map-kicker">Navigasi Surabaya</div>
                <div class="map-title">Peta Koridor Tunjungan</div>
                <div class="map-sub" id="map-sub">Klik landmark untuk pindah posisi, scroll / tombol +/- untuk zoom</div>
            </div>
            <button id="map-close" class="map-close" type="button" aria-label="Tutup peta">×</button>
        </div>
        <div class="map-legend">
            <button class="map-pin-chip" data-jump="42,52">Siola</button>
            <button class="map-pin-chip" data-jump="173,324">Gedung Sudut</button>
            <button class="map-pin-chip" data-jump="265,479">Hotel Majapahit</button>
        </div>
        <div class="map-zoom-controls">
            <button id="map-zin" class="map-zbtn" type="button" aria-label="Zoom In">+</button>
            <button id="map-zout" class="map-zbtn" type="button" aria-label="Zoom Out">−</button>
        </div>
    </div>

    <!-- Touch Joysticks & OSD -->
    <div class="st" id="L" style="left:16px"><i></i></div>
    <div class="st" id="Rt" style="right:16px"><i></i></div>
    <div id="osd" class="glass"></div>

    <!-- Drive Mode HUD (shown only when driving) -->
    <div id="drive-hud" class="glass">
        <div class="drv-spd"><span id="drive-speed">0</span><small>km/j</small></div>
        <div class="drv-group">
            <button class="drv-btn" id="drv-left" type="button" aria-label="Belok kiri"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg></button>
            <button class="drv-btn" id="drv-right" type="button" aria-label="Belok kanan"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg></button>
            <button class="drv-btn drv-btn-gas" id="drv-gas" type="button">GAS</button>
            <button class="drv-btn drv-btn-brk" id="drv-brk" type="button">REM</button>
        </div>
        <div class="drv-group">
            <button class="drv-btn" id="drv-sl" type="button">Sein L</button>
            <button class="drv-btn" id="drv-sr" type="button">Sein R</button>
            <button class="drv-btn" id="drv-lmp" type="button">Lampu</button>
            <button class="drv-btn" id="drv-hrn" type="button">Klakson</button>
            <button class="drv-btn" id="drv-exit" type="button">Keluar</button>
        </div>
    </div>

    <!-- Collapsible Big Control Center Card (Image 2 Style) -->
    <div id="control-card" role="dialog" aria-label="Control Center">
        <div class="cc-head">
            <div class="cc-title">Control Center</div>
            <button id="cc-close" class="cc-close" type="button" aria-label="Tutup Control Center">×</button>
        </div>
        <div class="cc-grid">
            <div class="cc-section">
                <div class="cc-label">Mode Kamera</div>
                <div class="cc-btns">
                    <button id="wk" class="cc-btn"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="2.2"/><path d="M9 21l2-6-2-3 4-3 3 3 2 1"/><path d="M15 21l-1-6"/></svg><span>Jalan bebas</span></button>
                    <button id="dr" class="cc-btn"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="6" cy="18" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="M8 8l8 8M16 8l-8 8"/></svg><span>Drone</span></button>
                    <button id="top" class="cc-btn"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg><span>Tampak atas</span></button>
                </div>
            </div>
            <div class="cc-section">
                <div class="cc-label">Suasana & Cuaca</div>
                <div class="cc-btns">
                    <button id="dk" class="cc-btn" style="display:none;">Sore</button>
                    <button class="cc-btn is-active" data-tod="0"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg><span>Siang</span></button>
                    <button class="cc-btn" data-tod="1"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 18a5 5 0 0 0-10 0"/><line x1="12" y1="9" x2="12" y2="2"/><line x1="4.22" y1="10.22" x2="5.64" y2="11.64"/><line x1="1" y1="18" x2="3" y2="18"/><line x1="21" y1="18" x2="23" y2="18"/><line x1="18.36" y1="11.64" x2="19.78" y2="10.22"/><line x1="23" y1="22" x2="1" y2="22"/></svg><span>Sore</span></button>
                    <button class="cc-btn" data-tod="2"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg><span>Malam</span></button>
                    <button id="hj" class="cc-btn"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 16.58A5 5 0 0 0 18 7h-1.26A8 8 0 1 0 4 15.25"/><line x1="8" y1="19" x2="8" y2="21"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="16" y1="19" x2="16" y2="21"/></svg><span>Hujan</span></button>
                </div>
            </div>
            <div class="cc-section">
                <div class="cc-label">Mode Mengemudi</div>
                <div class="cc-btns">
                    <button class="cc-btn" data-drive="suroboyo">Suroboyo Bus</button>
                    <button class="cc-btn" data-drive="angkot">Angkot</button>
                    <button class="cc-btn" data-drive="granmax">GranMax</button>
                    <button class="cc-btn" data-drive="polisi">Patroli PJR</button>
                    <button class="cc-btn" data-drive="airev">AirEV</button>
                    <button class="cc-btn" data-drive="bus">Bus</button>
                    <button class="cc-btn" data-drive="truk">Truk</button>
                </div>
            </div>
            <div class="cc-section">
                <div class="cc-label">Kualitas & Audio</div>
                <div class="cc-btns">
                    <button class="cc-btn" data-q="perf">Performa</button>
                    <button class="cc-btn is-active" data-q="balanced">Seimbang</button>
                    <button class="cc-btn" data-q="ultra">Ultra</button>
                    <button id="audio-btn" class="cc-btn"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4V5z"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg><span>Suara: Mati</span></button>
                </div>
            </div>
            <div class="cc-section">
                <div class="cc-label">Grafis</div>
                <div class="cc-btns">
                    <button id="pt" class="cc-btn is-active">Pantulan: nyala</button>
                    <button id="ao" class="cc-btn is-active">AO: nyala</button>
                </div>
            </div>
            <div class="cc-section">
                <div class="cc-label">Pindah Lokasi Cepat</div>
                <div class="cc-btns">
                    <button class="cc-btn" data-p="42,52">Siola</button>
                    <button class="cc-btn" data-p="173,324">Gedung Sudut</button>
                    <button class="cc-btn" data-p="265,479">Hotel Majapahit</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Slim Bottom Dock -->
    <div id="ui" class="bottom-dock glass">
        <button id="au" class="dock-play" type="button"><svg class="ico" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg><span>Jeda</span></button>
        <div class="dock-range">
            <input id="s" type="range" min="0" max="1" step=".001" value="0" aria-label="Posisi sepanjang Jalan Tunjungan">
        </div>
        <button id="cc-toggle" class="dock-ctrl-toggle" type="button"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg><span>Kontrol</span></button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/three@0.147.0/build/three.min.js"></script>
    <script src="/game/tunjungan-claude-engine.js?v={{ @filemtime(public_path('game/tunjungan-claude-engine.js')) ?: '1' }}"></script>
    <script>
        (() => {
            // SVG icon helpers (zero emojis!)
            const ICONS = {
                play: '<svg class="ico" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>',
                pause: '<svg class="ico" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>',
                rain: '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 16.58A5 5 0 0 0 18 7h-1.26A8 8 0 1 0 4 15.25"/><line x1="8" y1="19" x2="8" y2="21"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="16" y1="19" x2="16" y2="21"/></svg>',
                sun: '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>',
                sliders: '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>',
                close: '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
                volOn: '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4V5z"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>',
                volOff: '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4V5z"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>',
            };
            window.__SV_SET_LABEL__ = (id, label, iconKey) => {
                const el = document.getElementById(id);
                if (!el) return;
                el.innerHTML = (ICONS[iconKey] || '') + '<span>' + label + '</span>';
            };

            // 1. Toggle Control Center Card
            const card = document.getElementById('control-card');
            const toggle = document.getElementById('cc-toggle');
            const ccClose = document.getElementById('cc-close');
            const setCard = (open) => {
                card.classList.toggle('open', open);
                toggle.classList.toggle('open', open);
                toggle.innerHTML = open ? (ICONS.close + '<span>Tutup</span>') : (ICONS.sliders + '<span>Kontrol</span>');
            };
            toggle.addEventListener('click', () => setCard(!card.classList.contains('open')));
            ccClose.addEventListener('click', () => setCard(false));

            // 2. Sync visual active states on buttons
            const syncToggle = (id, fn) => {
                const el = document.getElementById(id);
                if (!el) return;
                const upd = () => el.classList.toggle('is-active', !!fn(el.textContent || ''));
                el.addEventListener('click', () => setTimeout(upd, 0));
                upd();
            };
            syncToggle('pt', (t) => t.includes('nyala'));
            syncToggle('ao', (t) => t.includes('nyala'));
            syncToggle('hj', (t) => t.includes('Reda'));
            syncToggle('dk', (t) => t.includes('Siang'));
            syncToggle('wk', (t) => t.includes('Keluar'));
            syncToggle('dr', (t) => t.includes('Keluar'));

            // 3. Image 1 Style Circular Minimap + Fullscreen Zoomable Map
            const miniCanvas = document.getElementById('minimap-canvas');
            const mctx = miniCanvas.getContext('2d');
            const fullModal = document.getElementById('map-modal');
            const fullCanvas = document.getElementById('fullmap-canvas');
            const fctx = fullCanvas.getContext('2d');
            const modeBadge = document.getElementById('mode-badge');

            let mapZoom = 1.65;
            let mapPanX = 0, mapPanZ = 0;
            let mapDragging = false, mapLast = null;

            const drawMap = (ctx, w, h, centerX, centerZ, scale, state, showLabels) => {
                const api = window.__SV_MAP__;
                ctx.fillStyle = '#070908';
                ctx.fillRect(0, 0, w, h);

                if (!api) return;
                const tx = (x) => w / 2 + (x - centerX) * scale;
                const ty = (z) => h / 2 + (z - centerZ) * scale;

                // Subtle muted background roads
                ctx.strokeStyle = 'rgba(255,255,255,0.14)';
                ctx.lineWidth = showLabels ? 2 : 1.4;
                ctx.lineCap = 'round';
                ctx.beginPath();
                for (const road of api.roads) {
                    const pts = road[0] || road;
                    if (!Array.isArray(pts) || pts.length < 2) continue;
                    ctx.moveTo(tx(pts[0][0]), ty(pts[0][1]));
                    for (let i = 1; i < pts.length; i++) ctx.lineTo(tx(pts[i][0]), ty(pts[i][1]));
                }
                ctx.stroke();

                // Glowing coral-orange main route (Image 1 signature!)
                const path = api.path;
                if (path && path.length > 1) {
                    ctx.save();
                    ctx.strokeStyle = 'rgba(255,90,38,0.28)';
                    ctx.lineWidth = showLabels ? 9 : 6;
                    ctx.beginPath();
                    ctx.moveTo(tx(path[0][0]), ty(path[0][1]));
                    for (let i = 1; i < path.length; i++) ctx.lineTo(tx(path[i][0]), ty(path[i][1]));
                    ctx.stroke();

                    ctx.strokeStyle = '#ff5a26';
                    ctx.lineWidth = showLabels ? 3.2 : 2.6;
                    ctx.beginPath();
                    ctx.moveTo(tx(path[0][0]), ty(path[0][1]));
                    for (let i = 1; i < path.length; i++) ctx.lineTo(tx(path[i][0]), ty(path[i][1]));
                    ctx.stroke();
                    ctx.restore();
                }

                // Landmark pins
                for (const lm of api.landmarks) {
                    const px = tx(lm.x), py = ty(lm.z);
                    ctx.fillStyle = '#070908';
                    ctx.beginPath(); ctx.arc(px, py, showLabels ? 7 : 4, 0, Math.PI * 2); ctx.fill();
                    ctx.strokeStyle = '#ff7a3d'; ctx.lineWidth = 2; ctx.stroke();
                    if (showLabels) {
                        ctx.fillStyle = '#f3f7f5';
                        ctx.font = '700 12px Inter, sans-serif';
                        ctx.fillText(lm.name, px + 11, py + 4);
                    }
                }

                // Live player / camera directional arrow (Image 1 orange arrow!)
                if (state) {
                    const px = tx(state.x), py = ty(state.z);
                    ctx.save();
                    ctx.translate(px, py);
                    ctx.rotate(Math.atan2(Math.sin(state.heading), -Math.cos(state.heading)));
                    ctx.fillStyle = '#ff5a26';
                    ctx.shadowColor = '#ff5a26';
                    ctx.shadowBlur = 12;
                    ctx.beginPath();
                    const s = showLabels ? 11 : 7.5;
                    ctx.moveTo(0, -s * 1.25);
                    ctx.lineTo(s * 0.8, s);
                    ctx.lineTo(0, s * 0.5);
                    ctx.lineTo(-s * 0.8, s);
                    ctx.closePath();
                    ctx.fill();
                    ctx.restore();
                }
            };

            const resizeFullMap = () => {
                fullCanvas.width = innerWidth * Math.min(devicePixelRatio || 1, 2);
                fullCanvas.height = innerHeight * Math.min(devicePixelRatio || 1, 2);
            };
            addEventListener('resize', resizeFullMap);
            resizeFullMap();

            const openMap = (show) => {
                fullModal.classList.toggle('open', show);
                fullModal.setAttribute('aria-hidden', show ? 'false' : 'true');
                if (show && window.__SV_MAP__) {
                    const st = window.__SV_MAP__.getState();
                    mapPanX = st.x;
                    mapPanZ = st.z;
                    resizeFullMap();
                }
            };
            document.getElementById('minimap-btn').addEventListener('click', () => openMap(true));
            document.getElementById('map-close').addEventListener('click', () => openMap(false));
            document.getElementById('map-zin').addEventListener('click', () => { mapZoom = Math.min(5, mapZoom * 1.3); });
            document.getElementById('map-zout').addEventListener('click', () => { mapZoom = Math.max(0.55, mapZoom / 1.3); });
            fullCanvas.addEventListener('wheel', (e) => {
                e.preventDefault();
                mapZoom = Math.max(0.55, Math.min(5, mapZoom * (e.deltaY < 0 ? 1.15 : 0.87)));
            }, { passive: false });
            fullCanvas.addEventListener('pointerdown', (e) => { mapDragging = true; mapLast = [e.clientX, e.clientY]; fullCanvas.setPointerCapture(e.pointerId); });
            fullCanvas.addEventListener('pointerup', () => { mapDragging = false; });
            fullCanvas.addEventListener('pointermove', (e) => {
                if (!mapDragging || !mapLast) return;
                const dpr = Math.min(devicePixelRatio || 1, 2);
                mapPanX -= (e.clientX - mapLast[0]) * dpr / (mapZoom * dpr);
                mapPanZ -= (e.clientY - mapLast[1]) * dpr / (mapZoom * dpr);
                mapLast = [e.clientX, e.clientY];
            });
            document.querySelectorAll('[data-jump]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const [jx, jz] = btn.dataset.jump.split(',').map(Number);
                    window.__SV_MAP__?.jumpTo(jx, jz);
                    openMap(false);
                });
            });

            // 4. Hook up Time of Day (Siang / Sore / Malam), Drive Mode, Audio & Quality Presets
            window.__SV_TOD_UI__ = (t) => {
                document.querySelectorAll('[data-tod]').forEach((b) => {
                    b.classList.toggle('is-active', Number(b.dataset.tod) === t);
                });
            };
            document.querySelectorAll('[data-tod]').forEach((b) => {
                b.addEventListener('click', () => window.__SV_MAP__?.setTod(Number(b.dataset.tod)));
            });

            window.__SV_Q_UI__ = (q) => {
                document.querySelectorAll('[data-q]').forEach((b) => {
                    b.classList.toggle('is-active', b.dataset.q === q);
                });
            };
            document.querySelectorAll('[data-q]').forEach((b) => {
                b.addEventListener('click', () => window.__SV_MAP__?.setQuality(b.dataset.q));
            });

            const audioQuick = document.getElementById('audio-quick');
            const audioBtn = document.getElementById('audio-btn');
            const doAudioToggle = () => {
                if (!window.__SV_MAP__) return;
                const muted = window.__SV_MAP__.toggleAudio();
                if (audioQuick) audioQuick.innerHTML = muted ? ICONS.volOff : ICONS.volOn;
                if (audioBtn) {
                    audioBtn.innerHTML = (muted ? ICONS.volOff : ICONS.volOn) + '<span>' + (muted ? 'Suara: Mati' : 'Suara: Nyala') + '</span>';
                    audioBtn.classList.toggle('is-active', !muted);
                }
            };
            audioQuick?.addEventListener('click', doAudioToggle);
            audioBtn?.addEventListener('click', doAudioToggle);

            const driveHud = document.getElementById('drive-hud');
            window.__SV_DRIVE_UI__ = (on, type) => {
                driveHud?.classList.toggle('open', !!on);
                document.querySelectorAll('[data-drive]').forEach((b) => {
                    b.classList.toggle('is-active', !!on && b.dataset.drive === type);
                });
                const hrn = document.getElementById('drv-hrn');
                if (hrn) hrn.textContent = type === 'polisi' ? 'Sirine' : 'Klakson';
            };
            document.querySelectorAll('[data-drive]').forEach((b) => {
                b.addEventListener('click', () => {
                    window.__SV_MAP__?.setDrive(true, b.dataset.drive);
                    setCard(false);
                });
            });
            document.getElementById('drv-exit')?.addEventListener('click', () => window.__SV_MAP__?.setDrive(false));
            document.getElementById('drv-sl')?.addEventListener('click', () => window.__SV_MAP__?.toggleSein(-1));
            document.getElementById('drv-sr')?.addEventListener('click', () => window.__SV_MAP__?.toggleSein(1));
            document.getElementById('drv-lmp')?.addEventListener('click', () => window.__SV_MAP__?.toggleLights());
            document.getElementById('drv-hrn')?.addEventListener('click', () => window.__SV_MAP__?.horn());
            const bindHold = (id, key) => {
                const el = document.getElementById(id);
                if (!el) return;
                const on = () => window.__SV_MAP__?.setDriveInput(key, 1);
                const off = () => window.__SV_MAP__?.setDriveInput(key, 0);
                el.addEventListener('pointerdown', (e) => { e.preventDefault(); el.setPointerCapture(e.pointerId); on(); });
                el.addEventListener('pointerup', off);
                el.addEventListener('pointercancel', off);
                el.addEventListener('pointerleave', off);
            };
            bindHold('drv-left', 'left');
            bindHold('drv-right', 'right');
            bindHold('drv-gas', 'gas');
            bindHold('drv-brk', 'brake');

            // Smooth lightweight minimap & fullmap loop (~15fps so it costs virtually 0% CPU!)
            setInterval(() => {
                const api = window.__SV_MAP__;
                if (!api) return;
                const st = api.getState();
                if (modeBadge) modeBadge.textContent = st.mode;
                drawMap(mctx, miniCanvas.width, miniCanvas.height, st.x, st.z, 0.72, st, false);
                if (fullModal.classList.contains('open')) {
                    const dpr = Math.min(devicePixelRatio || 1, 2);
                    drawMap(fctx, fullCanvas.width, fullCanvas.height, mapPanX, mapPanZ, mapZoom * dpr, st, true);
                }
            }, 66);
        })();
    </script>
</body>
</html>

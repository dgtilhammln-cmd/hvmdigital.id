<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>Suroboyo Verse - Jalan Tunjungan 3D | HVM Digital</title>
    <style>
        :root {
            --hud-bg: rgba(10, 16, 14, 0.72);
            --hud-bg-strong: rgba(10, 16, 14, 0.88);
            --hud-border: rgba(255, 255, 255, 0.13);
            --hud-accent: #a3f728;
            --hud-accent-soft: rgba(163, 247, 40, 0.16);
            --hud-text: #f3f6f4;
            --hud-muted: #9eb0a7;
        }

        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; user-select: none; }

        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
            overflow: hidden;
            background: #080d0b;
            color: var(--hud-text);
            font-family: "Inter", "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            touch-action: none;
        }

        canvas { display: block; outline: none; cursor: grab; }
        canvas:active { cursor: grabbing; }

        /* Loading Screen */
        #loading {
            position: fixed;
            inset: 0;
            z-index: 80;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 50% 25%, #163b2c 0%, #090f0d 65%);
            color: var(--hud-text);
            transition: opacity 0.4s ease;
        }
        .loading-brand {
            font-size: 11px;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: var(--hud-accent);
            font-weight: 700;
            margin-bottom: 10px;
        }
        .loading-title {
            font-size: 30px;
            font-weight: 800;
            margin: 0 0 6px;
            letter-spacing: -0.025em;
        }
        .loading-sub {
            font-size: 13px;
            color: var(--hud-muted);
            margin: 0 0 24px;
            text-align: center;
            padding: 0 24px;
        }
        .loading-track {
            width: min(300px, 78vw);
            height: 4px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 99px;
            overflow: hidden;
        }
        #loading-bar {
            height: 100%;
            width: 4%;
            background: linear-gradient(90deg, #22c55e, var(--hud-accent));
            border-radius: 99px;
            transition: width 0.18s ease;
            box-shadow: 0 0 12px rgba(163, 247, 40, 0.55);
        }
        #loading-status {
            margin-top: 12px;
            font-size: 12px;
            color: #c7d4cd;
            letter-spacing: 0.01em;
        }

        /* Shared Glass Surface */
        .hud-glass {
            background: var(--hud-bg);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--hud-border);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        /* Top-Left Studio Title Bar */
        .hud-top-left {
            position: fixed;
            top: max(14px, env(safe-area-inset-top, 0px));
            left: max(14px, env(safe-area-inset-left, 0px));
            z-index: 30;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .hud-home {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--hud-text);
            text-decoration: none;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .hud-home:hover {
            background: var(--hud-accent-soft);
            border-color: rgba(163, 247, 40, 0.45);
            color: var(--hud-accent);
        }
        .hud-brand-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 14px 7px 11px;
            border-radius: 12px;
        }
        .hud-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--hud-accent);
            box-shadow: 0 0 10px var(--hud-accent);
            flex-shrink: 0;
        }
        .hud-brand-title {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            line-height: 1.1;
        }
        .hud-brand-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 2px;
            font-size: 11px;
            color: var(--hud-muted);
        }
        #fps-badge {
            color: var(--hud-accent);
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        /* Top-Right Compact Environment & Graphics Strip */
        .hud-top-right {
            position: fixed;
            top: max(14px, env(safe-area-inset-top, 0px));
            right: max(14px, env(safe-area-inset-right, 0px));
            z-index: 30;
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 5px;
            padding: 5px;
            border-radius: 13px;
            max-width: calc(100vw - 260px);
            overflow-x: auto;
            scrollbar-width: none;
        }
        .hud-top-right::-webkit-scrollbar { display: none; }

        /* Console Buttons (Dark Studio Style) */
        .hud-btn {
            appearance: none;
            -webkit-appearance: none;
            border: 1px solid transparent;
            border-radius: 9px;
            padding: 7px 11px;
            background: rgba(255, 255, 255, 0.05);
            color: var(--hud-text);
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.01em;
            cursor: pointer;
            white-space: nowrap;
            flex: 0 0 auto;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.1s ease;
        }
        .hud-btn:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.18);
        }
        .hud-btn:active { transform: scale(0.95); }
        .hud-btn.is-active {
            background: var(--hud-accent-soft);
            border-color: rgba(163, 247, 40, 0.55);
            color: var(--hud-accent);
        }
        .hud-btn-primary {
            background: var(--hud-accent);
            color: #0b120e;
            font-weight: 800;
            border-color: var(--hud-accent);
        }
        .hud-btn-primary:hover {
            background: #b8ff4d;
            border-color: #b8ff4d;
            color: #0b120e;
        }

        .hud-divider {
            width: 1px;
            height: 20px;
            background: rgba(255, 255, 255, 0.14);
            margin: 0 3px;
            flex: 0 0 auto;
        }

        /* Bottom Floating Studio Dock */
        #ui {
            position: fixed;
            left: 50%;
            bottom: max(14px, env(safe-area-inset-bottom, 0px));
            transform: translateX(-50%);
            z-index: 30;
            width: min(860px, calc(100vw - 24px));
            border-radius: 16px;
            padding: 10px 12px 11px;
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        /* Scrubber Row */
        .hud-scrubber-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        #au {
            padding: 6px 12px;
            border-radius: 99px;
            min-width: 82px;
        }
        .hud-range-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .hud-end-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--hud-muted);
            white-space: nowrap;
        }
        #s {
            -webkit-appearance: none;
            appearance: none;
            width: 100%;
            height: 4px;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.18);
            outline: none;
            cursor: pointer;
        }
        #s::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--hud-accent);
            border: 2px solid #0b120e;
            box-shadow: 0 0 10px rgba(163, 247, 40, 0.7);
            cursor: pointer;
        }
        #s::-moz-range-thumb {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--hud-accent);
            border: 2px solid #0b120e;
            box-shadow: 0 0 10px rgba(163, 247, 40, 0.7);
            cursor: pointer;
        }

        /* Controls Row */
        .hud-dock-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .hud-dock-row::-webkit-scrollbar { display: none; }
        .hud-group {
            display: flex;
            align-items: center;
            gap: 5px;
            flex: 0 0 auto;
        }
        .hud-group-label {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--hud-muted);
            margin-right: 2px;
        }

        /* Touch Joysticks (Walk / Drone Mode) */
        .st {
            position: fixed;
            bottom: max(132px, calc(122px + env(safe-area-inset-bottom, 0px)));
            width: 112px;
            height: 112px;
            border-radius: 50%;
            background: rgba(10, 16, 14, 0.52);
            backdrop-filter: blur(8px);
            border: 1.5px solid rgba(163, 247, 40, 0.48);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
            touch-action: none;
            display: none;
            z-index: 35;
        }
        .st i {
            position: absolute;
            left: 33px;
            top: 33px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #d6ff8a, var(--hud-accent));
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.45);
            pointer-events: none;
        }

        /* Drone / Walk OSD Telemetry */
        #osd {
            position: fixed;
            top: max(64px, calc(58px + env(safe-area-inset-top, 0px)));
            left: max(14px, env(safe-area-inset-left, 0px));
            z-index: 30;
            color: var(--hud-text);
            font-size: 11.5px;
            font-weight: 600;
            line-height: 1.45;
            display: none;
            white-space: pre-line;
            padding: 9px 12px;
            border-radius: 11px;
            background: var(--hud-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--hud-border);
        }

        /* Mobile Layout */
        @media (max-width: 760px) {
            .hud-top-right {
                top: max(60px, calc(54px + env(safe-area-inset-top, 0px)));
                left: max(14px, env(safe-area-inset-left, 0px));
                right: max(14px, env(safe-area-inset-right, 0px));
                max-width: none;
            }
            .hud-end-label, .hud-group-label { display: none; }
            #ui {
                width: calc(100vw - 16px);
                bottom: max(10px, env(safe-area-inset-bottom, 0px));
                padding: 9px 10px 10px;
                border-radius: 14px;
            }
            .hud-btn {
                padding: 7px 10px;
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <div id="loading">
        <div class="loading-brand">HVM Digital | Suroboyo Verse</div>
        <h1 class="loading-title">Jalan Tunjungan 3D</h1>
        <p class="loading-sub">Koridor realistis Siola hingga Hotel Majapahit</p>
        <div class="loading-track"><div id="loading-bar"></div></div>
        <div id="loading-status">Menyiapkan WebGL...</div>
    </div>

    <!-- Top Left Studio Header -->
    <div class="hud-top-left">
        <a href="/" class="hud-home hud-glass" aria-label="Kembali ke HVM Digital" title="Kembali ke HVM Digital">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 18l-6-6 6-6"/>
            </svg>
        </a>
        <div class="hud-brand-card hud-glass">
            <span class="hud-dot"></span>
            <div>
                <div class="hud-brand-title">Suroboyo Verse</div>
                <div class="hud-brand-meta">
                    <span>Jl. Tunjungan</span>
                    <span>•</span>
                    <span id="fps-badge">-- FPS</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Right Atmosphere & Render Settings -->
    <div class="hud-top-right hud-glass">
        <button id="dk" class="hud-btn">🌙 Sore</button>
        <button id="hj" class="hud-btn">🌧 Hujan</button>
        <span class="hud-divider"></span>
        <button id="pt" class="hud-btn is-active">Pantulan: nyala</button>
        <button id="ao" class="hud-btn is-active">AO: nyala</button>
        <button id="top" class="hud-btn">🗺 Tampak atas</button>
    </div>

    <!-- Touch Joysticks & Telemetry -->
    <div class="st" id="L" style="left:16px"><i></i></div>
    <div class="st" id="Rt" style="right:16px"><i></i></div>
    <div id="osd"></div>

    <!-- Bottom Floating Console Dock -->
    <div id="ui" class="hud-glass">
        <div class="hud-scrubber-row">
            <button id="au" class="hud-btn hud-btn-primary">⏸ Jeda</button>
            <div class="hud-range-wrap">
                <span class="hud-end-label">Siola</span>
                <input id="s" type="range" min="0" max="1" step=".001" value="0" aria-label="Posisi sepanjang Jalan Tunjungan">
                <span class="hud-end-label">Majapahit</span>
            </div>
        </div>
        <div class="hud-dock-row">
            <div class="hud-group">
                <span class="hud-group-label">Lokasi</span>
                <button class="hud-btn" data-p="42,52">Siola</button>
                <button class="hud-btn" data-p="173,324">Gedung Sudut</button>
                <button class="hud-btn" data-p="265,479">Hotel Majapahit</button>
            </div>
            <div class="hud-group">
                <span class="hud-group-label">Kamera</span>
                <button id="wk" class="hud-btn">🚶 Jalan bebas</button>
                <button id="dr" class="hud-btn">🚁 Drone</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/three@0.147.0/build/three.min.js"></script>
    <script src="/game/tunjungan-claude-engine.js?v={{ @filemtime(public_path('game/tunjungan-claude-engine.js')) ?: '1' }}"></script>
    <script>
        // Sync active glow visual states for toggle buttons without touching engine logic
        (() => {
            const syncToggle = (id, isOnFn) => {
                const el = document.getElementById(id);
                if (!el) return;
                const update = () => el.classList.toggle('is-active', !!isOnFn(el.textContent || ''));
                el.addEventListener('click', () => setTimeout(update, 0));
                update();
            };
            syncToggle('pt', (t) => t.includes('nyala'));
            syncToggle('ao', (t) => t.includes('nyala'));
            syncToggle('hj', (t) => t.includes('Reda'));
            syncToggle('dk', (t) => t.includes('Siang'));
            syncToggle('wk', (t) => t.includes('Keluar'));
            syncToggle('dr', (t) => t.includes('Keluar'));
        })();
    </script>
</body>
</html>

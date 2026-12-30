<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>Suroboyo Verse - Eksplorasi 3D Jl. Tunjungan | HVM Digital</title>
    @php
        $gameEntry = '/build/assets/suroboyoverse.js';
        $manifestPath = public_path('build/manifest.json');
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            if (!empty($manifest['resources/js/game/suroboyoverse.js']['file'])) {
                $gameEntry = '/build/' . ltrim($manifest['resources/js/game/suroboyoverse.js']['file'], '/');
            }
        }
    @endphp
    <script type="module" src="{{ $gameEntry }}"></script>
    <style>
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; user-select: none; }
        html, body {
            margin: 0; padding: 0; width: 100%; height: 100%;
            overflow: hidden; background: #0b1411;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #f4f7f5;
            touch-action: none;
        }
        #game-canvas {
            display: block; width: 100vw; height: 100dvh;
            outline: none; touch-action: none;
        }
        .hud { position: fixed; inset: 0; pointer-events: none; z-index: 10; }
        .hud button, .hud .interactive { pointer-events: auto; }
        .glass {
            background: rgba(11, 20, 17, 0.72);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(110, 231, 120, 0.22);
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
        }
        /* Loading screen */
        #loader {
            position: fixed; inset: 0; z-index: 50;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            background: radial-gradient(circle at top, #123326 0%, #0b1411 65%);
            transition: opacity 0.45s ease, visibility 0.45s ease;
        }
        #loader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }
        .loader-brand {
            font-size: 12px; letter-spacing: 0.22em; text-transform: uppercase;
            color: #7ee84b; font-weight: 700; margin-bottom: 8px;
        }
        .loader-title { font-size: 28px; font-weight: 800; margin: 0 0 6px; letter-spacing: -0.02em; }
        .loader-sub { font-size: 13px; color: #a7b8b0; margin: 0 0 22px; text-align: center; padding: 0 20px; }
        .loader-bar-wrap { width: min(280px, 76vw); height: 6px; background: rgba(255,255,255,0.1); border-radius: 99px; overflow: hidden; }
        .loader-bar { height: 100%; width: 5%; background: linear-gradient(90deg, #16a34a, #84cc16); border-radius: 99px; transition: width 0.2s ease; }
        #loader-status { font-size: 12px; color: #cbd5d1; margin-top: 10px; }

        /* Top bar */
        .top-left { position: fixed; top: max(12px, env(safe-area-inset-top)); left: 12px; display: flex; flex-direction: column; gap: 8px; max-width: 260px; }
        .brand-row { display: flex; align-items: center; gap: 10px; padding: 8px 12px; }
        .brand-dot { width: 9px; height: 9px; border-radius: 50%; background: #7ee84b; box-shadow: 0 0 10px #7ee84b; }
        .brand-name { font-size: 13px; font-weight: 800; letter-spacing: 0.03em; }
        .stats-line { font-size: 11px; color: #b7c9c0; display: flex; gap: 10px; margin-top: 2px; }
        .stats-line strong { color: #ffffff; }
        .teleport-row { display: flex; flex-wrap: wrap; gap: 5px; }
        .chip {
            padding: 5px 9px; font-size: 11px; font-weight: 600; color: #e2ece7;
            background: rgba(11, 20, 17, 0.72); border: 1px solid rgba(255,255,255,0.14);
            border-radius: 99px; cursor: pointer; transition: all 0.15s ease;
        }
        .chip:hover, .chip.active {
            background: rgba(126, 232, 75, 0.2); border-color: #7ee84b; color: #d8ffbe;
        }

        /* Top right + radar */
        .top-right { position: fixed; top: max(12px, env(safe-area-inset-top)); right: 12px; display: flex; flex-direction: column; align-items: flex-end; gap: 8px; }
        .btn-row { display: flex; gap: 6px; flex-wrap: wrap; justify-content: flex-end; }
        .radar-wrap { padding: 6px; border-radius: 14px; }
        #radar { display: block; width: 128px; height: 128px; border-radius: 10px; background: #0e1915; }

        /* Controls bottom */
        .joystick-zone {
            position: fixed; bottom: max(18px, env(safe-area-inset-bottom)); left: 16px;
            width: 118px; height: 118px; border-radius: 50%;
            background: rgba(11, 20, 17, 0.52);
            border: 1.5px solid rgba(126, 232, 75, 0.35);
            display: flex; align-items: center; justify-content: center;
            touch-action: none;
        }
        .joystick-knob {
            width: 48px; height: 48px; border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #a3e635, #15803d);
            border: 2px solid rgba(255,255,255,0.55);
            box-shadow: 0 4px 16px rgba(0,0,0,0.4);
            transform: translate(0, 0);
            pointer-events: none;
        }

        .bottom-right {
            position: fixed; bottom: max(16px, env(safe-area-inset-bottom)); right: 12px;
            display: flex; flex-direction: column; align-items: flex-end; gap: 8px;
        }
        .panel-row { display: flex; flex-wrap: wrap; gap: 6px; justify-content: flex-end; }
        .ctrl-btn {
            min-width: 48px; padding: 8px 11px; font-size: 11px; font-weight: 700;
            color: #eef5f1; background: rgba(11, 20, 17, 0.78);
            border: 1px solid rgba(255,255,255,0.16); border-radius: 12px;
            cursor: pointer; transition: all 0.14s ease;
        }
        .ctrl-btn.active {
            background: linear-gradient(135deg, #16a34a, #65a30d);
            border-color: #bef264; color: #ffffff;
            box-shadow: 0 0 12px rgba(132, 204, 22, 0.45);
        }
        .ctrl-btn.warn.active {
            background: linear-gradient(135deg, #d97706, #f59e0b);
            border-color: #fde68a;
        }
        .ctrl-btn.siren.active {
            background: linear-gradient(135deg, #1d4ed8, #ef4444);
            border-color: #93c5fd;
        }
        .hint-bar {
            position: fixed; bottom: max(16px, env(safe-area-inset-bottom)); left: 50%;
            transform: translateX(-50%); font-size: 11px; color: rgba(235,244,239,0.78);
            padding: 5px 12px; white-space: nowrap;
        }
        @media (max-width: 820px) {
            .hint-bar { display: none; }
            #radar { width: 96px; height: 96px; }
            .joystick-zone { width: 104px; height: 104px; }
            .joystick-knob { width: 42px; height: 42px; }
            .ctrl-btn { padding: 7px 9px; font-size: 10.5px; min-width: 42px; }
        }
    </style>
</head>
<body>
    <canvas id="game-canvas"></canvas>

    <div id="loader">
        <div class="loader-brand">HVM Digital | Living Showroom</div>
        <h1 class="loader-title">Suroboyo Verse</h1>
        <p class="loader-sub">Peta nyata OpenStreetMap Jl. Tunjungan + armada 3D Draco/WebP</p>
        <div class="loader-bar-wrap"><div class="loader-bar" id="loader-bar"></div></div>
        <div id="loader-status">Menyiapkan mesin WebGL...</div>
    </div>

    <div class="hud">
        <div class="top-left">
            <div class="glass brand-row">
                <span class="brand-dot"></span>
                <div>
                    <div class="brand-name">SUROBOYO VERSE</div>
                    <div class="stats-line">
                        <span><strong id="hud-speed">0</strong> km/j</span>
                        <span id="hud-loc">Jl. Tunjungan</span>
                        <span id="hud-fps">-- FPS</span>
                        <span id="hud-chunks">Chunk --</span>
                    </div>
                </div>
            </div>
            <div class="teleport-row">
                <button class="chip interactive active" data-tp="tunjungan">Jl. Tunjungan</button>
                <button class="chip interactive" data-tp="siola">Siola</button>
                <button class="chip interactive" data-tp="bgj">BG Junction</button>
                <button class="chip interactive" data-tp="marriott">JW Marriott</button>
                <button class="chip interactive" data-tp="tp">Tunjungan Plaza</button>
            </div>
        </div>

        <div class="top-right">
            <div class="btn-row">
                <button class="chip interactive" data-time="day">Pagi</button>
                <button class="chip interactive active" data-time="sunset">Senja</button>
                <button class="chip interactive" data-time="night">Malam</button>
            </div>
            <div class="btn-row">
                <button class="chip interactive" data-view="200">Dekat</button>
                <button class="chip interactive active" data-view="300">Normal</button>
                <button class="chip interactive" data-view="460">Jauh</button>
                <button class="chip interactive" id="btn-cam">Kamera: Kejar</button>
            </div>
            <div class="glass radar-wrap">
                <canvas id="radar" width="256" height="256"></canvas>
            </div>
        </div>

        <div class="joystick-zone interactive" id="joystick">
            <div class="joystick-knob" id="joystick-knob"></div>
        </div>

        <div class="glass hint-bar">
            WASD / Panah: Kemudi | Spasi: Rem | L: Lampu | Q/E: Sein | H: Sirine PJR | C: Kamera
        </div>

        <div class="bottom-right">
            <div class="panel-row">
                <button class="ctrl-btn interactive active" data-vehicle="beat">Beat</button>
                <button class="ctrl-btn interactive" data-vehicle="angkot">Angkot</button>
                <button class="ctrl-btn interactive" data-vehicle="bus">Bus Tingkat</button>
                <button class="ctrl-btn interactive" data-vehicle="pjr">Patroli PJR</button>
            </div>
            <div class="panel-row">
                <button class="ctrl-btn interactive" id="btn-head">Lampu</button>
                <button class="ctrl-btn warn interactive" id="btn-sein-l">Sein L</button>
                <button class="ctrl-btn warn interactive" id="btn-sein-r">Sein R</button>
                <button class="ctrl-btn siren interactive" id="btn-siren" style="display:none;">Sirine</button>
                <button class="ctrl-btn interactive" id="btn-brake">Rem</button>
            </div>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>Suroboyo Verse - Jalan Tunjungan 3D (Siola - Hotel Majapahit) | HVM Digital</title>
    <style>
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
            overflow: hidden;
            background: #0b1411;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Plus Jakarta Sans", sans-serif;
            touch-action: none;
        }
        canvas { display: block; outline: none; }

        /* Loading overlay */
        #loading {
            position: fixed;
            inset: 0;
            z-index: 60;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at top, #133528 0%, #0b1411 65%);
            color: #f4f7f5;
            transition: opacity 0.35s ease;
        }
        .loading-brand {
            font-size: 11px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: #a3f728;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .loading-title {
            font-size: 26px;
            font-weight: 800;
            margin: 0 0 6px;
            letter-spacing: -0.02em;
        }
        .loading-sub {
            font-size: 13px;
            color: #a7b8b0;
            margin: 0 0 22px;
            text-align: center;
            padding: 0 20px;
        }
        .loading-track {
            width: min(290px, 78vw);
            height: 6px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 99px;
            overflow: hidden;
        }
        #loading-bar {
            height: 100%;
            width: 4%;
            background: linear-gradient(90deg, #16a34a, #a3f728);
            border-radius: 99px;
            transition: width 0.18s ease;
        }
        #loading-status {
            margin-top: 10px;
            font-size: 12px;
            color: #cbd5d1;
        }

        /* Top-left brand badge */
        .badge {
            position: fixed;
            top: max(12px, env(safe-area-inset-top, 0px));
            left: max(12px, env(safe-area-inset-left, 0px));
            z-index: 20;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 999px;
            background: rgba(11, 20, 17, 0.72);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(163, 247, 40, 0.28);
            color: #f4f7f5;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.26);
        }
        .badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #a3f728;
            box-shadow: 0 0 8px #a3f728;
        }
        .badge small {
            font-weight: 500;
            color: #b7c9c0;
        }

        /* Bottom floating control bar */
        #ui {
            position: fixed;
            left: max(10px, env(safe-area-inset-left, 0px));
            right: max(10px, env(safe-area-inset-right, 0px));
            bottom: max(10px, env(safe-area-inset-bottom, 0px));
            z-index: 20;
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 16px;
            background: rgba(11, 20, 17, 0.68);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.3);
        }
        #s {
            width: 100%;
            margin: 0;
            accent-color: #a3f728;
            cursor: pointer;
        }
        .btn-scroll {
            display: flex;
            flex-wrap: nowrap;
            gap: 6px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding-bottom: 1px;
        }
        .btn-scroll::-webkit-scrollbar { display: none; }
        #ui button {
            flex: 0 0 auto;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 999px;
            padding: 7px 12px;
            background: rgba(255, 255, 255, 0.92);
            color: #111815;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.12s ease, background 0.15s ease;
            white-space: nowrap;
        }
        #ui button:active { transform: scale(0.96); }
        #ui button:hover { background: #a3f728; border-color: #a3f728; }

        /* Touch joysticks for Walk / Drone modes */
        .st {
            position: fixed;
            bottom: max(155px, calc(140px + env(safe-area-inset-bottom, 0px)));
            width: 112px;
            height: 112px;
            border-radius: 50%;
            background: rgba(11, 20, 17, 0.42);
            border: 2px solid rgba(163, 247, 40, 0.55);
            touch-action: none;
            display: none;
            z-index: 25;
        }
        .st i {
            position: absolute;
            left: 31px;
            top: 31px;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #ffffff;
            pointer-events: none;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
        }

        #osd {
            position: fixed;
            top: max(54px, calc(46px + env(safe-area-inset-top, 0px)));
            left: max(12px, env(safe-area-inset-left, 0px));
            z-index: 20;
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.85);
            display: none;
            white-space: pre-line;
            background: rgba(11, 20, 17, 0.55);
            padding: 6px 10px;
            border-radius: 10px;
        }

        @media (min-width: 900px) {
            #ui {
                left: 50%;
                right: auto;
                transform: translateX(-50%);
                width: min(1040px, calc(100vw - 28px));
            }
            .btn-scroll {
                flex-wrap: wrap;
                justify-content: center;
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

    <a href="/" class="badge" aria-label="Kembali ke HVM Digital">
        <span class="badge-dot"></span>
        <span>Suroboyo Verse</span>
        <small>| Jl. Tunjungan</small>
        <small id="fps-badge" style="color:#a3f728;font-weight:700;margin-left:2px;">-- FPS</small>
    </a>

    <div class="st" id="L" style="left:16px"><i></i></div>
    <div class="st" id="Rt" style="right:16px"><i></i></div>
    <div id="osd"></div>

    <div id="ui">
        <input id="s" type="range" min="0" max="1" step=".001" value="0" aria-label="Posisi sepanjang Jalan Tunjungan">
        <div class="btn-scroll">
            <button id="hj">🌧 Hujan</button>
            <button id="pt">Pantulan: nyala</button>
            <button id="ao">AO: nyala</button>
            <button id="wk">🚶 Jalan bebas</button>
            <button id="dr">🚁 Drone</button>
            <button id="au">⏸ Jeda</button>
            <button data-p="42,52">Siola</button>
            <button data-p="173,324">Gedung sudut</button>
            <button data-p="265,479">Hotel Majapahit</button>
            <button id="top">🗺 Tampak atas</button>
            <button id="dk">🌙 Sore</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/three@0.147.0/build/three.min.js"></script>
    <script src="/game/tunjungan-claude-engine.js?v={{ @filemtime(public_path('game/tunjungan-claude-engine.js')) ?: '1' }}"></script>
</body>
</html>

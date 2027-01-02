(async () => {
  const loader = document.getElementById('loading');
  const bar = document.getElementById('loading-bar');
  const statusEl = document.getElementById('loading-status');
  try {
    if (statusEl) statusEl.textContent = 'Mengunduh aset 3D Jalan Tunjungan...';
    const res = await fetch('/game/tunjungan-claude-assets.json');
    if (!res.ok) throw new Error('HTTP ' + res.status);
    const total = parseInt(res.headers.get('content-length') || '0', 10);
    let data;
    if (total && res.body) {
      const reader = res.body.getReader();
      const chunks = [];
      let received = 0;
      while (true) {
        const { done, value } = await reader.read();
        if (done) break;
        chunks.push(value);
        received += value.length;
        const pct = Math.min(98, Math.round((received / total) * 100));
        if (bar) bar.style.width = pct + '%';
        if (statusEl) statusEl.textContent = 'Memuat aset 3D... ' + pct + '%';
      }
      const blob = new Blob(chunks);
      data = JSON.parse(await blob.text());
    } else {
      data = await res.json();
    }
    const { A, D } = data;
    if (bar) bar.style.width = '100%';
    if (statusEl) statusEl.textContent = 'Membangun koridor Siola - Hotel Majapahit...';
    await new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r)));
    const T = THREE, PI = Math.PI, S = new T.Scene(), R = new T.WebGLRenderer({ antialias: true }), cam = new T.PerspectiveCamera(65, innerWidth / innerHeight, .3, 3000);
        R.setPixelRatio(Math.min(devicePixelRatio || 1, 1.0)); R.setSize(innerWidth, innerHeight); R.shadowMap.enabled = true; R.shadowMap.type = T.PCFSoftShadowMap; document.body.appendChild(R.domElement);
        const hemi = new T.HemisphereLight(0xdfeaff, 0x8a8276, .32), sun = new T.DirectionalLight(0xfff0d8, .65); S.add(hemi, sun, sun.target);
        sun.castShadow = true; sun.shadow.mapSize.set(1024, 1024); Object.assign(sun.shadow.camera, { left: -55, right: 55, top: 55, bottom: -55, far: 300 }); sun.shadow.bias = -.00015; sun.shadow.normalBias = .035;
        S.fog = new T.Fog(0xc3d0da, 35, 430);
        const bin = s => Uint8Array.from(atob(s), c => c.charCodeAt(0));
        const raw = bin(A.H.d), hf = new Uint16Array(512 * 256 * 4); for (let i = 0; i < 512 * 256; i++) { const f = Math.pow(2, raw[i * 4 + 3] - 128) / 255; for (let k = 0; k < 3; k++)hf[i * 4 + k] = T.DataUtils.toHalfFloat(raw[i * 4 + k] * f); hf[i * 4 + 3] = T.DataUtils.toHalfFloat(1) }
        const HDR = new T.DataTexture(hf, 512, 256, T.RGBAFormat, T.HalfFloatType); HDR.mapping = T.EquirectangularReflectionMapping; HDR.magFilter = HDR.minFilter = T.LinearFilter; HDR.wrapS = T.RepeatWrapping; HDR.needsUpdate = true;
        S.environment = new T.PMREMGenerator(R).fromEquirectangular(HDR).texture;
        const LAMPU = new T.MeshBasicMaterial(); LAMPU.color.setRGB(.88, .87, .84);
        let seed = 5; const rnd = (a, b) => a + (seed = seed * 16807 % 2147483647) / 2147483647 * (b - a);
        const BS = R.getDrawingBufferSize(new T.Vector2()), RRT = new T.WebGLRenderTarget(BS.x >> 1, BS.y >> 1, { type: T.HalfFloatType });
        const RF = { refl: { value: RRT.texture }, rm: { value: new T.Matrix4() }, wet: { value: 0 }, wt: { value: 0 }, nz: { value: null } };
        function basah(m, k) {
            const prev = m.onBeforeCompile, key = m.customProgramCacheKey(); m.onBeforeCompile = (s, r) => {
                prev.call(m, s, r); Object.assign(s.uniforms, RF);
                s.vertexShader = 'varying vec3 vWp;\n' + s.vertexShader.replace('#include <worldpos_vertex>', '#include <worldpos_vertex>\n vWp=(modelMatrix*vec4(transformed,1.)).xyz;');
                s.fragmentShader = 'varying vec3 vWp;uniform sampler2D refl,nz;uniform mat4 rm;uniform float wet,wt;\n' + s.fragmentShader.replace('#include <output_fragment>', `
 {float fr=.04+.96*pow(1.-saturate(dot(geometry.normal,geometry.viewDir)),5.);float gen=smoothstep(.5,.68,texture2D(nz,vWp.xz*.035).r*.7+texture2D(nz,vWp.xz*.13).r*.3);
 vec4 q=rm*vec4(vWp,1.);vec2 u=q.xy/q.w;u+=wet*(texture2D(nz,vWp.xz*.6+vec2(wt*.7,wt*.4)).r-texture2D(nz,vWp.zx*.6-wt*.5).r)*.025*(1.-gen*.6);
 float blur=mix(.006,.0012,gen);vec3 rc=vec3(0.);for(int i=-3;i<=3;i++)rc+=texture2D(refl,u+vec2(0.,float(i)*blur)).rgb;rc/=7.;
 float a=clamp(fr*.22+wet*(.16+fr*.8+gen*.55),0.,.92)*${k.toFixed(2)};outgoingLight=mix(outgoingLight*(1.-.35*wet),rc,a);}
 #include <output_fragment>`)
            }; m.customProgramCacheKey = () => key + 'w' + k; return m
        }
        function noiseCanvas(lo) {
            const c = document.createElement('canvas'); c.width = c.height = 256; const g = c.getContext('2d'), im = g.createImageData(256, 256), acc = new Float32Array(65536);
            for (const [f, a] of [[8, .35], [32, .3], [128, .35]]) { const q = Array.from({ length: f * f }, Math.random); for (let y = 0; y < 256; y++)for (let x = 0; x < 256; x++) { const u = x * f / 256, v = y * f / 256, i = u | 0, j = v | 0, s = u - i, t = v - j, at = (i, j) => q[j % f * f + i % f]; acc[y * 256 + x] += a * ((at(i, j) * (1 - s) + at(i + 1, j) * s) * (1 - t) + (at(i, j + 1) * (1 - s) + at(i + 1, j + 1) * s) * t) } }
            for (let i = 0; i < 65536; i++) { const v = lo + (255 - lo) * acc[i]; im.data.set([v, v, v, 255], i * 4) } g.putImageData(im, 0, 0); return c
        }
        const tx = c => { const t = new T.CanvasTexture(c); t.wrapS = t.wrapT = T.RepeatWrapping; t.anisotropy = 8; return t }, GRAIN = noiseCanvas(232), wallTx = tx(GRAIN), aspTx = tx(noiseCanvas(165));
        const tc = document.createElement('canvas'); tc.width = tc.height = 256; { const g = tc.getContext('2d'); for (let r = 0; r < 8; r++)for (let i = -1; i < 8; i++) { const x = i * 32 + r % 2 * 16, y = r * 32, gr = g.createLinearGradient(0, y, 0, y + 32); gr.addColorStop(0, '#999'); gr.addColorStop(1, '#fff'); g.fillStyle = gr; g.fillRect(x + 1, y, 30, 31) } g.globalAlpha = .3; g.drawImage(GRAIN, 0, 0) }
        const MATS = []; function sss(m, k, back, key = '', rim = .05) {
            m.envMapIntensity = .65; MATS.push(m); const prev = m.onBeforeCompile; m.onBeforeCompile = (s, r) => {
                prev.call(m, s, r); s.fragmentShader = s.fragmentShader.replace('#include <output_fragment>', `
 {vec3 L=directionalLights[0].direction;float nl=dot(geometry.normal,L),wrap=max((nl+.6)/1.6,0.)-max(nl,0.),bl=pow(max(dot(-geometry.viewDir,L),0.),3.);
 outgoingLight+=diffuseColor.rgb*directionalLights[0].color*(wrap*${k.toFixed(2)}+bl*${back.toFixed(2)});}
 #ifdef USE_ENVMAP
 outgoingLight+=getIBLRadiance(geometry.viewDir,geometry.normal,.18)*pow(1.-saturate(dot(geometry.normal,geometry.viewDir)),4.)*${rim.toFixed(2)};
 #endif
 #include <output_fragment>`)
            }; m.customProgramCacheKey = () => 's' + k + '_' + back + key + '_' + rim; return m
        }
        function proc(c, t, size, bump) {
            const m = new T.MeshStandardMaterial({ color: c, map: t, bumpMap: t, bumpScale: bump * .45, roughness: size > 4 ? .72 : size < 2.5 ? .6 : .86, side: T.DoubleSide });
            m.onBeforeCompile = s => {
                s.vertexShader = s.vertexShader.replace('#include <worldpos_vertex>', `#include <worldpos_vertex>
 {vec4 wp=modelMatrix*vec4(transformed,1.);vec3 n=abs(normalize(mat3(modelMatrix)*objectNormal));vUv=(n.y>.5?wp.xz:n.x>n.z?wp.zy:wp.xy)/${size.toFixed(1)};}`)
            }; return sss(m, .18, .08, 'p' + size)
        }
        const MC = {}, tileTx = tx(tc), M = c => MC[c] || (MC[c] = c == 0xa4553c ? proc(0xbd5f42, tileTx, 2, .12) : c == 0x57595c ? basah(proc(0x66686b, aspTx, 5, .08), 1) : proc(c, wallTx, 3, .05));
        function mesh(g, m, x = 0, y = 0, z = 0, ry = 0) { const o = new T.Mesh(g, m); o.position.set(x, y, z); o.rotation.y = ry; o.castShadow = o.receiveShadow = true; S.add(o); return o }
        const box = (x, y, z, w, h, d, c, ry) => mesh(new T.BoxGeometry(w, h, d), M(c), x, y, z, ry);
        const cyl = (x, y, z, r, h, c, r2 = r) => mesh(new T.CylinderGeometry(r, r2, h, 16), M(c), x, y, z);
        function canvas(w, h, f) { const c = document.createElement('canvas'); c.width = w; c.height = h; f(c.getContext('2d')); const t = new T.CanvasTexture(c); t.anisotropy = 8; return t }
        function sign(text, w, h, x, y, z, ry, bg, fg) { mesh(new T.PlaneGeometry(w, h), new T.MeshBasicMaterial({ map: canvas(512, Math.round(512 * h / w), g => { g.fillStyle = bg; g.fillRect(0, 0, 512, 512); g.fillStyle = fg; g.font = 'bold ' + 512 * h / w * .6 + 'px serif'; g.textAlign = 'center'; g.textBaseline = 'middle'; g.fillText(text, 256, 256 * h / w, 495) }) }), x, y, z, ry) }
        // tanah, trotoar tegel wajik, jalan dari OSM
        mesh(new T.PlaneGeometry(2000, 2000).rotateX(-PI / 2), M(0x8f8b80), 200, -.1, 400);
        const tegel = canvas(64, 64, g => { g.fillStyle = '#d6d2c8'; g.fillRect(0, 0, 64, 64); g.fillStyle = '#55524e'; g.beginPath(); g.moveTo(32, 0); g.lineTo(64, 32); g.lineTo(32, 64); g.lineTo(0, 32); g.fill() }); tegel.wrapS = tegel.wrapT = T.RepeatWrapping;
        function ribbon(p, w, y, mat) {
            for (let i = 1; i < p.length; i++) {
                const [a, b] = [p[i - 1], p[i]], dx = b[0] - a[0], dz = b[1] - a[1], L = Math.hypot(dx, dz), g = new T.PlaneGeometry(w, L + .3).rotateX(-PI / 2);
                const u = g.attributes.uv; for (let k = 0; k < u.count; k++)u.setXY(k, u.getX(k) * w / 1.2, u.getY(k) * L / 1.2); mesh(g, mat, (a[0] + b[0]) / 2, y + i % 2 * .003, (a[1] + b[1]) / 2, Math.atan2(dx, dz)).castShadow = false
            }
        }
        RF.nz.value = aspTx; const walk = basah(sss(new T.MeshStandardMaterial({ map: tegel, bumpMap: tegel, bumpScale: .05, roughness: .7 }), .12, .05), .65), asp = M(0x57595c);
        for (const [p, main] of D.r) { if (main) { ribbon(p, 19, 0, walk); ribbon(p, 12, .05, asp) } else ribbon(p, 6, .03, asp) }
        // rute utama + penggaris jarak
        const path = D.path.map(p => new T.Vector3(p[0], 0, p[1])), len = [0]; for (let i = 1; i < path.length; i++)len[i] = len[i - 1] + path[i].distanceTo(path[i - 1]); const TOT = len[len.length - 1];
        function at(d) { d = Math.max(0, Math.min(TOT - .01, d)); let i = 1; while (len[i] < d) i++; const a = path[i - 1], b = path[i], v = b.clone().sub(a).normalize(); return { p: a.clone().addScaledVector(v, d - len[i - 1]), v } }
        for (let d = 0; d < TOT; d += 7) { const { p, v } = at(d), a = Math.atan2(v.x, v.z); box(p.x, .08, p.z, .15, .02, 3, 0xffffff, a) }
        // ---------- fasad (satu modul 3,5 m per ulangan) ----------
        const ST = {
            siola: ['#9e3448', '#f3ece4', '#9e3448'], kolonial: ['#eee8d8', '#fbf8ee', '#6b4a36'], majapahit: ['#f7f5ee', '#23745a', '#23745a'], bata: ['#a8603c', '#4a3428', '#5a3b28'],
            pec: ['#e4e1da', '#8a8f96', '#1e4e9c'], snack: ['#e8e6e0', '#d8521f', '#d8521f'], putih: ['#e9e7e0', '#6d747a', '#c9c6bd'], krem: ['#e2d3ac', '#7a6a4c', '#a8433f'], abu: ['#c9c8c2', '#454b52', '#3d6a52'], pink: ['#d9b7ab', '#6a4a46', '#8c2f30']
        };
        const cache = {};
        function fasad(s, f) {
            return cache[s + f] || (cache[s + f] = canvas(128, 128 * f, g => {
                const [w, t, a] = ST[s], H = 128 * f, q = (c, x, y, W, h) => { g.fillStyle = c; g.fillRect(x, y, W, h) }; q(w, 0, 0, 128, H);
                for (let i = 0; i < f - 1; i++) {
                    const y = i * 128;
                    if (s == 'siola') { q(t, 0, y, 12, 128); q('#2c3b4a', 30, y + 18, 80, 92); for (let x = 30; x <= 110; x += 26)q(t, x, y + 18, 4, 92); q(t, 30, y + 62, 84, 4) }
                    else if (s == 'kolonial') { g.fillStyle = '#3b4148'; g.beginPath(); g.arc(64, y + 55, 40, PI, 0); g.lineTo(104, y + 112); g.lineTo(24, y + 112); g.fill(); q(t, 14, y + 106, 100, 8); for (let x = 30; x < 100; x += 14)q(t, x, y + 90, 5, 24) }
                    else if (s == 'bata') { for (let x = 4; x < 128; x += 16)q(t, x, y, 6, 128) }
                    else { q('#34414d', 14, y + 28, 100, 70); for (let x = 14; x <= 114; x += 25)q(t, x, y + 28, 3, 70); q(t, 8, y + 20, 112, 7) }
                    q(s == 'majapahit' ? t : '#0002', 0, y + 118, 128, 10)
                }
                const b = H - 128; q(a, 0, b, 128, 26); q('#262a2e', 10, b + 36, 108, 92);
                if (s == 'kolonial' || s == 'majapahit') { g.fillStyle = w; for (const x of [0, 108]) q(w, x, b + 30, 20, 98); g.fillStyle = '#262a2e'; g.beginPath(); g.arc(64, b + 62, 40, PI, 0); g.fill() }
                else if (rnd(0, 1) < .5) for (let y = b + 40; y < H; y += 7)q('#8d9094', 10, y, 108, 5); else { q('#9fb4c0', 18, b + 44, 42, 84); q('#9fb4c0', 68, b + 44, 42, 84) }
                if (s == 'majapahit') for (let x = 0; x < 128; x += 16) { q('#23745a', x, b + 4, 8, 30); q('#eee', x + 8, b + 4, 8, 30) }
                q('#0003', 0, 0, 128, 6); g.globalAlpha = .05; for (let y = 0; y < H; y += 256)g.drawImage(GRAIN, 0, y, 128, 256)
            }))
        }
        const dekat = (a, b, r) => Math.hypot(a[0] - b[0], a[1] - b[1]) < r;
        const TEMBOK = [], KC = [173, 324], GA = [.99, -.14], GU = [.5, .866];
        const dseg = (p, a, u, L) => { const t = Math.max(0, Math.min(L, (p[0] - a[0]) * u[0] + (p[1] - a[1]) * u[1])); return Math.hypot(p[0] - a[0] - u[0] * t, p[1] - a[1] - u[1] * t) }, GB = [KC[0] - 1.7, KC[1] + 1];
        const situs = p => dseg(p, KC, GA, 25) < 9 || dseg(p, GB, GU, 40) < 9;
        
        const _bldgNightMats = [];
        const _makeNightWinTex = (cols, rows, seedOff) => canvas(256, 256, g => {
            g.fillStyle = '#000000';
            g.fillRect(0, 0, 256, 256);
            const cw = 256 / cols, ch = 256 / rows;
            for (let r = 0; r < rows; r++) {
                for (let c = 0; c < cols; c++) {
                    const h = Math.abs(Math.sin((r * 17.3 + c * 31.7 + seedOff * 13.1) * 12.9898) * 43758.5453) % 1;
                    // ~45% of windows warmly lit at night (realistic Surabaya night skyline!)
                    if (h < 0.45) {
                        g.fillStyle = h < 0.14 ? '#fff2cc' : h < 0.34 ? '#ffc870' : '#ffad4d';
                        const padX = cw * 0.22, padY = ch * 0.2;
                        g.fillRect(c * cw + padX, r * ch + padY, cw - padX * 2, ch - padY * 2);
                    }
                }
            }
        });
        const _nightWinCache = [
            _makeNightWinTex(4, 4, 1),
            _makeNightWinTex(4, 5, 2),
            _makeNightWinTex(3, 4, 3),
        ];
        _nightWinCache.forEach(t => { t.wrapS = t.wrapT = T.RepeatWrapping; });

        for (const b of D.b) {
            const { p, f, s, c } = b; if (p.some((q, i) => { const r = p[(i + 1) % p.length]; return [0, .25, .5, .75].some(u => situs([q[0] + (r[0] - q[0]) * u, q[1] + (r[1] - q[1]) * u])) })) continue; TEMBOK.push(p); const h = f * 3.6, sh = new T.Shape(p.map(q => new T.Vector2(q[0], -q[1])));
            const _winTex = !c ? (() => { const wt = fasad(s, f).clone(); wt.wrapS = wt.wrapT = T.RepeatWrapping; wt.repeat.set(0.18, 0.28 / Math.max(1, f)); wt.needsUpdate = true; return wt; })() : null;
            const _nTex1 = !c ? (() => { const nt = _nightWinCache[f % 3].clone(); nt.repeat.set(0.18, 0.28 / Math.max(1, f)); nt.needsUpdate = true; return nt; })() : null;
            const _wallMat = !c ? sss(new T.MeshStandardMaterial({ map: _winTex, color: ST[s][0], emissive: 0xffd28a, emissiveMap: _nTex1, emissiveIntensity: 0, roughness: .86 }), .1, .04) : M(ST[s][0]);
            if (!c) { _wallMat.userData.isNightWin = true; _bldgNightMats.push(_wallMat); }
            mesh(new T.ExtrudeGeometry(sh, { depth: h, bevelEnabled: false }).rotateX(-PI / 2), [M(f < 4 && s != 'putih' ? 0xa4553c : 0x9a9a96), _wallMat]);
            if (!c) continue; let A = 0; p.forEach((a, i) => { const q = p[(i + 1) % p.length]; A += a[0] * q[1] - q[0] * a[1] });
            p.forEach((a, i) => {
                const q = p[(i + 1) % p.length], dx = q[0] - a[0], dz = q[1] - a[1], L = Math.hypot(dx, dz); if (L < 2.5) return; const k = A > 0 ? 1 : -1, nx = k * dz / L, nz = -k * dx / L, t = fasad(s, f).clone();
                t.wrapS = T.RepeatWrapping; t.repeat.x = Math.max(1, Math.round(L / 3.5)); t.needsUpdate = true;
                const x = (a[0] + q[0]) / 2 + nx * .08, z = (a[1] + q[1]) / 2 + nz * .08, ry = Math.atan2(nx, nz);
                const _nTex2 = _nightWinCache[(i + f) % 3].clone(); _nTex2.repeat.set(Math.max(1, Math.round(L / 4.2)), Math.max(1, Math.round(f * 0.7))); _nTex2.needsUpdate = true;
                const _fMat = sss(new T.MeshStandardMaterial({ map: t, bumpMap: t, bumpScale: .025, emissive: 0xffd28a, emissiveMap: _nTex2, emissiveIntensity: 0, roughness: .8 }), .15, .08);
                _fMat.userData.isNightWin = true; _bldgNightMats.push(_fMat);
                mesh(new T.PlaneGeometry(L, h), _fMat, x, h / 2, z, ry);
                box(x + nx * .5, 3.55, z + nz * .5, L, .15, 1.1, ST[s][2], ry); box(x, h + .15, z, L + .2, .5, .5, s == 'siola' ? 0xf3ece4 : 0xdedad0, ry)
            })
        }
        // ---------- landmark: menempel di sudut tapak OSM terdekat ke jalan ----------
        for (const l of D.lm) {
            const [x, z] = l.p, y = l.f * 3.6, ry = l.ry, nx = Math.sin(ry), nz = Math.cos(ry);
            if (l.k == 'siola') { cyl(x, (y + 2) / 2, z, 5, y + 2, 0x9e3448); for (let i = 0; i < 24; i++) { const a = i / 24 * 2 * PI; box(x + Math.sin(a) * 5.05, y / 2 + 2, z + Math.cos(a) * 5.05, .25, y, .25, 0xf3ece4, a); if (i % 2) for (let k = 5; k < y; k += 3.6)box(x + Math.sin(a + .13) * 5, k, z + Math.cos(a + .13) * 5, .9, 2, .15, 0x2c3b4a, a + .13) } cyl(x, y + 2.2, z, 5.3, .5, 0xf3ece4); sign('SIOLA', 7, 1.8, x + nx * 5.4, y + 3.4, z + nz * 5.4, ry, '#f3ece4', '#9e3448') }
            if (l.k == 'majapahit') { for (const k of [-9, 9]) { const u = x + nz * k, v = z - nx * k; box(u, 6, v, 3.4, 12, 3.4, 0xf7f5ee, ry); box(u, 12.6, v, 4, .6, 4, 0xf7f5ee, ry); cyl(u, 15, v, .08, 4.5, 0xcccccc); box(u + .8, 16.8, v, 1.5, .5, .05, 0xd0202a); box(u + .8, 16.3, v, 1.5, .5, .05, 0xffffff) } sign('HOTEL MAJAPAHIT', 13, 1.5, x + nx * 2.2, 9, z + nz * 2.2, ry, '#f7f5ee', '#333333') }
            if (l.t) sign(l.t, l.w, 1.4, x + nx * 1.2, 5, z + nz * 1.2, ry, ST[l.k][2], '#fff')
        }
        // ---------- gedung sudut kolonial: paviliun segi delapan + dua sayap beratap genteng ----------
        {
            const PUTIH = 0xf2eee2, ABU = 0xbcb8ad, GELAP = 0x7a6d60, GT = 0xa4553c, [cx, cz] = KC;
            const slab = (p, y, t, c) => mesh(new T.ExtrudeGeometry(new T.Shape(p.map(q => new T.Vector2(q[0], -q[1]))), { depth: t, bevelEnabled: false }).rotateX(-PI / 2), M(c), 0, y, 0);
            function sisi(a, b, o) {
                let dx = b[0] - a[0], dz = b[1] - a[1]; const L = Math.hypot(dx, dz); let nx = dz / L, nz = -dx / L; if (nx * ((a[0] + b[0]) / 2 - o[0]) + nz * ((a[1] + b[1]) / 2 - o[1]) < 0) { nx = -nx; nz = -nz }
                const ry = Math.atan2(nx, nz), n = Math.max(1, Math.round(L / 3.6)), w = L / n, put = (u, out, y, W, H, D, c) => box(a[0] + dx * u / L + nx * out, y, a[1] + dz * u / L + nz * out, W, H, D, c, ry);
                for (let i = 0; i < n; i++) {
                    const u = (i + .5) * w; for (const [y, H, s] of [[0, 4.5, 2.5], [4.9, 4.1, 2]]) {
                        const r = w / 2 - .28, sh = new T.Shape();
                        sh.moveTo(-w / 2, 0); sh.lineTo(-r, 0); sh.lineTo(-r, s); sh.lineTo(-r * .55, s + r * .72); sh.lineTo(0, s + r); sh.lineTo(r * .55, s + r * .72); sh.lineTo(r, s); sh.lineTo(r, 0); sh.lineTo(w / 2, 0); sh.lineTo(w / 2, H); sh.lineTo(-w / 2, H);
                        mesh(new T.ExtrudeGeometry(sh, { depth: .4, bevelEnabled: false }), M(PUTIH), a[0] + dx * u / L - nx * .4, y, a[1] + dz * u / L - nz * .4, ry)
                    }
                    put(u, -1.6, 2.1, 1.9, 3.6, .1, GELAP); put(u, -1.6, 6.7, 1.5, 3, .1, GELAP); put(u, -.15, 5.4, w, 1, .16, PUTIH); put(u, -.05, 5.95, w, .12, .3, PUTIH)
                }
                for (let i = 0; i <= n; i++) { put(i * w, .05, .9, .65, 1.8, .65, ABU); put(i * w, .05, 4.5, .45, 9, .5, PUTIH) }
                put(L / 2, .15, 4.7, L + .3, .35, .8, PUTIH); put(L / 2, .2, 9.15, L + .5, .45, .9, PUTIH)
            }
            const okt = r => [...Array(8)].map((_, i) => [cx + Math.sin(i * PI / 4) * r, cz + Math.cos(i * PI / 4) * r]), P8 = okt(7.2);
            for (const y of [4.5, 9]) slab(P8, y, .4, PUTIH); P8.forEach((a, i) => sisi(a, P8[(i + 1) % 8], KC));
            const oc = (y, t, r0, r1, c) => mesh(new T.CylinderGeometry(r1, r0, t, 8), M(c), cx, y + t / 2, cz);
            oc(9.4, 3.6, 8, 5.2, GT); oc(13, 2.4, 5.2, 1.6, GT); oc(15.3, .3, 1.8, 1.8, PUTIH); box(cx, 16.4, cz, 1.5, 2, 1.5, PUTIH); box(cx, 16.4, cz, 1.6, 1, .5, GELAP); oc(17.4, .9, 1.4, .1, PUTIH);
            for (let i = 0; i < 4; i++) { const a = i * PI / 2 + PI / 8, s = Math.sin(a), o = Math.cos(a); box(cx + s * 6, 11.4, cz + o * 6, 2, 1.9, 1.8, PUTIH, a); box(cx + s * 6.93, 11.4, cz + o * 6.93, 1.3, 1.2, .08, GELAP, a); box(cx + s * 6, 12.5, cz + o * 6, 2.4, .35, 2.2, GT, a) }
            for (const [vx, vz, L] of [[...GA, 24]]) {
                const v = Math.hypot(vx, vz), ux = vx / v, uz = vz / v, at = (d, s) => [cx + ux * d - uz * s, cz + uz * d + ux * s], W = [at(4, -4.5), at(L, -4.5), at(L, 4.5), at(4, 4.5)], mid = at((L + 4) / 2, 0);
                for (const y of [4.5, 9]) slab(W, y, .4, PUTIH); for (const i of [0, 1, 2]) sisi(W[i], W[i + 1], mid);
                const tri = new T.Shape([new T.Vector2(-5.3, 0), new T.Vector2(5.3, 0), new T.Vector2(0, 4.6)]), st = at(3, 0); mesh(new T.ExtrudeGeometry(tri, { depth: L - 2.5, bevelEnabled: false }), M(GT), st[0], 9.4, st[1], Math.atan2(ux, uz))
            }
        }
        // ---------- Graha Tunjungan ----------
        {
            const L = 34, ux = GU[0], uz = GU[1], nx = -uz, nz = ux, ry = Math.atan2(nx, nz), x0 = GB[0] + ux * 6, z0 = GB[1] + uz * 6, put = (u, o, y, W, H, D, c) => box(x0 + ux * u + nx * o, y, z0 + uz * u + nz * o, W, H, D, c, ry);
            put(L / 2, -.5, 5, L, 10, 9, 0xeee2b6);
            for (let i = 0; i <= 5; i++) { const u = i * L / 5; put(u, 4.15, 1.9, 1, 3.8, .7, 0x8c4a3c); put(u, 4.15, 6.9, .8, 6.2, .5, 0xf4ecc8) }
            for (let i = 0; i < 5; i++) { const u = (i + .5) * L / 5; put(u, 4.05, 1.6, 5.4, 3.2, .1, 0x35302b); for (let y = 6.9; y < 8.6; y += .28)put(u, 4.1, y, 4.4, .13, .15, 0x8a857a) }
            for (const y of [3.9, 5.9, 9.4, 10.1]) put(L / 2, 4.2, y, L + .4, .3, .7, 0xf4ecc8);
            for (let u = 1; u < L; u += 3) { put(u, 3.2, 10.8, 2.9, 1.2, 2, 0xa4553c); put(u, 3.9, 11, .4, 1.6, .5, 0xf4ecc8) }
            const S2 = (t, u, y, w) => sign(t, w, 1, x0 + ux * u + nx * 4.65, y, z0 + uz * u + nz * 4.65, ry, '#eee2b6', '#24408e');
            S2('BANK BENTA', L * .1, 4.9, 5); S2('GRAHA TUNJUNGAN', L * .5, 8, 5.6); S2('BANK BENTA', L * .7, 4.9, 5)
        }
        // ---------- pohon, palem, lampu, patok, kendaraan ----------
        const daun = canvas(128, 128, g => { for (let i = 0; i < 340; i++) { const a = rnd(0, 7), r = Math.sqrt(rnd(0, 1)) * 57, v = rnd(70, 150) | 0; g.fillStyle = `rgb(${v * .55 | 0},${v},${v * .3 | 0})`; g.beginPath(); g.ellipse(64 + Math.cos(a) * r, 64 + Math.sin(a) * r, 5.5, 2.8, rnd(0, 3), 0, 7); g.fill() } });
        const LM = sss(new T.MeshStandardMaterial({ color: 0xb4c29c, map: daun, alphaTest: .5, side: T.DoubleSide, roughness: .9 }), .22, .12, 'daun', 0), _e = (LM.envMapIntensity = .6), o = new T.Object3D();
        const bunga = canvas(128, 128, g => { for (let i = 0; i < 150; i++) { const a = rnd(0, 7), r = Math.sqrt(rnd(0, 1)) * 54, x = 64 + Math.cos(a) * r, y = 64 + Math.sin(a) * r, v = rnd(205, 255) | 0; g.fillStyle = `rgb(${v},${v},${v})`; for (let k = 0; k < 5; k++) { g.beginPath(); g.ellipse(x + Math.cos(k * 1.256) * 4, y + Math.sin(k * 1.256) * 4, 4, 2.6, k * 1.256, 0, 7); g.fill() } g.fillStyle = '#e8d27a'; g.fillRect(x - 1, y - 1, 2, 2) } });
        const BM = sss(new T.MeshStandardMaterial({ map: bunga, alphaTest: .45, side: T.DoubleSide, roughness: .85 }), .2, .15, 'bunga', 0); BM.envMapIntensity = .7;
        function tajukMesh(mat, map, max) {
            const g = new T.PlaneGeometry(1, 1), na = new Float32Array(max * 3); g.setAttribute('tajuk', new T.InstancedBufferAttribute(na, 3));
            const prev = mat.onBeforeCompile, key = mat.customProgramCacheKey(); mat.onBeforeCompile = (s, r) => {
                prev.call(mat, s, r); s.vertexShader = 'attribute vec3 tajuk;\n' + s.vertexShader.replace('#include <beginnormal_vertex>', 'vec3 objectNormal=transpose(mat3(instanceMatrix))*tajuk;');
                s.fragmentShader = s.fragmentShader.replace('#include <normal_fragment_begin>', '#include <normal_fragment_begin>\n normal=normalize(vNormal);geometryNormal=normal;')
            };
            mat.customProgramCacheKey = () => key + 'tajuk'; mat.alphaToCoverage = true; const m = new T.InstancedMesh(g, mat, max); m.na = na; m.n = 0; m.frustumCulled = false; m.castShadow = m.receiveShadow = true;
            m.customDepthMaterial = new T.MeshDepthMaterial({ depthPacking: T.RGBADepthPacking, map, alphaTest: .45 }); return m
        }
        const leaves = tajukMesh(LM, daun, 17000), bungaM = tajukMesh(BM, bunga, 12000), warna = new T.Color();
        function taruh(M_, x, y, z, s, rx, ry, nor, c, sx = 1) {
            if (M_.n >= M_.instanceMatrix.count) return; o.position.set(x, y, z); o.rotation.set(rx, ry, 0, 'YXZ'); o.scale.set(s * sx, s, s); o.updateMatrix(); M_.setMatrixAt(M_.n, o.matrix);
            const L = Math.hypot(...nor) || 1; M_.na.set([nor[0] / L, nor[1] / L, nor[2] / L], M_.n * 3); M_.setColorAt(M_.n, warna.setHex(c)); M_.n++
        }
        function tajuk(M_, x, y, z, jumlah, cols) {
            for (let i = 0; i < jumlah; i++) {
                const a = rnd(0, 6.283), v = rnd(-1, 1), q = Math.sqrt(1 - v * v), r = Math.cbrt(rnd(.25, 1)), dx = Math.cos(a) * q * r * 2.7, dy = v * r * 1.9, dz = Math.sin(a) * q * r * 2.7;
                taruh(M_, x + dx, y + dy, z + dz, rnd(1, 1.6), rnd(-1.3, 1.3), rnd(0, 6), [dx / 2.7, dy / 1.9 + .45, dz / 2.7], cols[i % cols.length])
            }
        }
        let pohon = 0;
        function leaf(x, y, z, s, rx, ry, sx = 1) { taruh(leaves, x, y, z, s, rx, ry, [0, 1, 0], 0xffffff, sx) }
        const mj = at(0).p;
        for (let d = 8; d < TOT; d += 9)for (const k of [-1, 1]) {
            const { p, v } = at(d + rnd(-1, 1)), x = p.x - v.z * k * 7.6, z = p.z + v.x * k * 7.6, a = Math.atan2(v.x, v.z);
            if (dekat([x, z], [265, 479], 34)) { if (x > p.x) { cyl(x, 6, z, .22, 12, 0xb5afa2, .35); for (let i = 0; i < 10; i++) { const r = i * .63; leaf(x + Math.sin(r) * 2, 12.2, z + Math.cos(r) * 2, 4.5, -PI / 2 + .35, r, .35) } continue } }
            if (!(dekat([x, z], KC, 17) || dseg([x, z], GB, GU, 40) < 12)) {
                cyl(x, 2.2, z, .16, 4.4, 0x5b4636, .28); for (const q of [0, 2.1, 4.2]) { const b = mesh(new T.CylinderGeometry(.05, .11, 2.4, 6), M(0x5b4636), x + Math.sin(q) * .6, 4.9, z + Math.cos(q) * .6); b.rotation.set(Math.cos(q) * .55, 0, -Math.sin(q) * .55) }
                if (++pohon % 3 == 0) {
                    const c = [[0xf58fbd, 0xffb6d4], [0xffffff, 0xf4efe6], [0xa877dd, 0xc6a0ee]][(pohon / 3) % 3]; tajuk(bungaM, x, 5.9, z, 75, c);
                    for (let i = 0; i < 30; i++)taruh(bungaM, x + rnd(-2.5, 2.5), .14 + rnd(0, .02), z + rnd(-2.5, 2.5), rnd(.3, .6), -PI / 2, rnd(0, 6), [0, 1, 0], c[0])
                }
                else tajuk(leaves, x, 5.9, z, 75, [0xffffff, 0xd9e8c4, 0xc4d6ae])
            }
            box(x, .3, z - 1.8, .5, .5, .5, 0xb9b4a8, a);
            if (d % 27 < 9) { cyl(x, 2.1, z + 3, .08, 4.2, 0x1f3a2c); for (const q of [-.5, 0, .5]) mesh(new T.SphereGeometry(.22), LAMPU, x + q, q ? 3.8 : 4.4, z + 3) }
        }
        for (const m of [leaves, bungaM]) { m.count = m.n; S.add(m) }
        const _glowPools = [];
        const _makeGlowTex = (r, g, b, alpha) => canvas(128, 128, ctx => {
            const gr = ctx.createRadialGradient(64, 64, 4, 64, 64, 62);
            gr.addColorStop(0, `rgba(${r},${g},${b},${alpha})`);
            gr.addColorStop(0.45, `rgba(${r},${g},${b},${alpha * 0.42})`);
            gr.addColorStop(1, `rgba(${r},${g},${b},0)`);
            ctx.fillStyle = gr; ctx.fillRect(0, 0, 128, 128);
        });
        const _headPoolMat = new T.MeshBasicMaterial({ map: _makeGlowTex(255, 240, 200, 0.72), transparent: true, blending: T.AdditiveBlending, depthWrite: false });
        const _tailPoolMat = new T.MeshBasicMaterial({ map: _makeGlowTex(255, 45, 30, 0.58), transparent: true, blending: T.AdditiveBlending, depthWrite: false });
        const _carLights = []; const model = {}, R_RODA = { bus: .51, truk: .41, granmax: .29, suroboyo: .4, polisi: .31, airev: .28, angkot: .29 };
        for (const n in A.V) {
            const src = A.V[n], g = new T.Group(), TL = new T.TextureLoader(), tex = src.tx.map(u => { const t = TL.load(u); t.anisotropy = 8; return t });
            for (const q of src.m) {
                const ib = new T.InterleavedBuffer(new Float32Array(bin(q.a).buffer), 8), geo = new T.BufferGeometry();
                ['position', 'normal', 'uv'].forEach((k, i) => geo.setAttribute(k, new T.InterleavedBufferAttribute(ib, i < 2 ? 3 : 2, i * 3))); if (q.x) geo.setIndex(new T.BufferAttribute(new Uint32Array(bin(q.x).buffer), 1));
                const mapIdx = (q.i === undefined || q.i < 0) ? -1 : q.i; const colVal = q.c !== undefined ? q.c : 0xffffff; const o = { color: colVal, map: mapIdx < 0 ? null : tex[mapIdx], alphaTest: q.m ? .5 : 0, side: T.DoubleSide, roughness: .32, metalness: .15 };
                const diam = sss(new T.MeshStandardMaterial(o), .1, .04, 'car' + (mapIdx < 0 ? 'p' : 't') + (q.m || 0), .45);
                let nyala = null; if (q.e) { const gi = q.g !== undefined ? q.g : mapIdx; nyala = new T.MeshBasicMaterial({ map: gi < 0 ? null : tex[gi], color: gi < 0 ? colVal : 0xffffff, alphaTest: q.m ? .5 : 0, side: T.DoubleSide, polygonOffset: true, polygonOffsetFactor: -2 }); nyala.color.multiplyScalar(Math.max(q.e || 3, 5.5)) }
                const m = new T.Mesh(geo, diam); m.name = q.n; m.position.set(...q.p); m.castShadow = !q.e; m.receiveShadow = true; if (q.k) m.userData = { k: q.k, mati: diam, nyala }; else if (nyala) { m.userData = { lamp: true, mati: diam, nyala }; } g.add(m)
            }
            // Add crisp visible headlight & taillight bulb lenses on EVERY vehicle model!
            {
                const bb = new T.Box3().setFromObject(g);
                const wHalf = Math.max(0.65, (bb.max.x - bb.min.x) * 0.36);
                const isTall = n === 'bus' || n === 'truk' || n === 'suroboyo';
                const bulbY = isTall ? 1.05 : 0.78;
                const headOn = new T.MeshBasicMaterial(); headOn.color.setHex(0xfff4cc).multiplyScalar(6.0);
                const headOff = new T.MeshBasicMaterial({ color: 0xe6e4dc });
                const tailOn = new T.MeshBasicMaterial(); tailOn.color.setHex(0xff2418).multiplyScalar(5.0);
                const tailOff = new T.MeshBasicMaterial({ color: 0x5f1515 });
                const hGeo = new T.BoxGeometry(isTall ? 0.36 : 0.28, isTall ? 0.22 : 0.16, 0.08);
                const tGeo = new T.BoxGeometry(isTall ? 0.34 : 0.26, isTall ? 0.2 : 0.14, 0.08);
                for (const side of [-1, 1]) {
                    const hm = new T.Mesh(hGeo, headOff);
                    hm.position.set(side * wHalf, bulbY, bb.max.z + 0.04);
                    hm.userData = { lamp: true, mati: headOff, nyala: headOn };
                    g.add(hm);
                    const tm = new T.Mesh(tGeo, tailOff);
                    tm.position.set(side * wHalf, bulbY, bb.min.z - 0.04);
                    tm.userData = { lamp: true, mati: tailOff, nyala: tailOn };
                    g.add(tm);
                }
            }
            if (false && (n == 'granmax' || n == 'suroboyo')) {
                const bb = new T.Box3().setFromObject(g); for (const [z, c, e] of [[bb.max.z, 0xfff2cc, 4], [bb.min.z, 0xff1808, 2.5]]) {
                    const mtOn = new T.MeshBasicMaterial(); mtOn.color.setHex(c).multiplyScalar(e); const mtOff = new T.MeshBasicMaterial({ color: z > 0 ? 0xd9d8d0 : 0x5c1414 });
                    for (const s of [-1, 1]) { const m = new T.Mesh(new T.BoxGeometry(.2, .1, .04), mtOff); m.position.set(s * bb.max.x * .62, .85, z); m.userData = { lamp: true, mati: mtOff, nyala: mtOn }; g.add(m) }
                }
            }
            model[n] = g
        }
        const SEIN = new T.MeshBasicMaterial(); SEIN.color.setHex(0xff9a00).multiplyScalar(5);
        const lalu = [], JENIS = ['angkot', 'airev', 'granmax', 'bus', 'polisi', 'truk', 'airev', 'angkot', 'suroboyo'];
        [[3.8, 7], [.4, 8.5], [-4.4, 6]].forEach(([off, v], L) => {
            const N = Math.floor(TOT / 30); for (let i = 0; i < N; i++) {
                const jenis = JENIS[(i * 2 + L * 3) % 9], o = model[jenis].clone(); S.add(o);
                o.children.forEach(c => { if (c.userData && c.userData.lamp) _carLights.push(c); });
                const isBig = jenis === 'bus' || jenis === 'truk';
                const hp = new T.Mesh(new T.PlaneGeometry(isBig ? 4.4 : 3.2, isBig ? 9.5 : 7.0), _headPoolMat);
                hp.rotation.x = -PI / 2; hp.position.set(0, 0.14, isBig ? 7.8 : 4.6); hp.visible = false; o.add(hp); _glowPools.push(hp);
                const tp = new T.Mesh(new T.PlaneGeometry(isBig ? 3.8 : 2.6, isBig ? 3.8 : 2.8), _tailPoolMat);
                tp.rotation.x = -PI / 2; tp.position.set(0, 0.13, isBig ? -6.2 : -3.4); tp.visible = false; o.add(tp); _glowPools.push(tp);
                const blink = o.children.filter(c => c.userData.k), sisi = (i + L) % 2 ? 'L' : 'R';
                if (!blink.some(c => c.userData.k.startsWith('sein'))) { const bb = new T.Box3().setFromObject(model[jenis]), g = new T.Group(); for (const z of [bb.max.z, bb.min.z]) { const m = new T.Mesh(new T.BoxGeometry(.18, .14, .08), SEIN); m.position.set((sisi == 'L' ? 1 : -1) * (jenis == 'bus' || jenis == 'truk' ? .98 : bb.max.x * .82), .95, z); g.add(m) } g.userData.k = 'kotak'; o.add(g); blink.push(g) }
                const _wheels = o.children.filter(c => c.name.startsWith('Wheel'));
                const _frontWheels = _wheels.filter(c => c.name.includes('_F'));
                _frontWheels.forEach(w => { w.rotation.order = 'YXZ'; });
                lalu.push({ o, off, targetOff: off, laneIdx: L, v, curV: v, len: (jenis === 'bus' || jenis === 'truk') ? 13.5 : 8.5, wid: (jenis === 'bus' || jenis === 'truk') ? 2.8 : 2.1, lane: L, d: (i * TOT / N + L * 11 + TOT) % TOT, r: R_RODA[jenis], roda: _wheels, frontRoda: _frontWheels, steerVis: 0, blink, sisi, fase: rnd(0, 11), changeCd: 0, hornCd: rnd(2, 6), laneSein: '' })
            }
        });
        const _cDir = new T.Vector3();
        let waktu = 0; function jalankan(dt) {
            waktu += dt; const kedip = (waktu * 1.6) % 1 < .5, putar = (waktu * 4) % 1 < .5;
            cam.getWorldDirection(_cDir);
            const maxDist = top_ ? 900 : (S.fog.far + 20);
            for (const k of lalu) {
                // Smart traffic: detect other vehicles AND playerCar ahead in current lane
                const _LANES_OFF = [3.8, 0.4, -4.4];
                if (k.changeCd > 0) k.changeCd -= dt;
                if (k.hornCd > 0) k.hornCd -= dt;

                const isLaneBlocked = (testOff, testD, lookDist, self) => {
                    for (const other of lalu) {
                        if (other === self) continue;
                        if (Math.abs(other.off - testOff) > 2.2) continue;
                        const gap = (other.d - testD + TOT) % TOT;
                        const safe = (self.len + other.len) * 0.5 + 3.2;
                        if (gap > 0.1 && gap < safe + lookDist) return { gap, safe, len: other.len, isPlayer: false };
                    }
                    // Also check playerCar when driving!
                    if (driveMode && playerCar) {
                        const px = playerCar.position.x - p.x;
                        const pz = playerCar.position.z - p.z;
                        const along = px * v.x + pz * v.z;
                        const lat = -px * v.z + pz * v.x;
                        const pLen = (driveVehicleType === 'bus' || driveVehicleType === 'truk') ? 13.5 : 8.5;
                        const safe = (self.len + pLen) * 0.5 + 3.5;
                        if (Math.abs(lat - testOff) < 2.6 && along > -2 && along < safe + lookDist) {
                            return { gap: Math.max(0.5, along), safe, len: pLen, isPlayer: true };
                        }
                    }
                    return null;
                };

                const hit = isLaneBlocked(k.off, k.d, 10, k);
                let targetV = k.v;
                if (hit) {
                    targetV = Math.max(0, Math.min(k.v, (hit.gap - hit.safe) * 0.9));
                    if (hit.gap < hit.safe) targetV = 0;

                    // Try smart lane change to overtake if blocked & cooldown ready!
                    if (k.changeCd <= 0 && targetV < k.v * 0.6) {
                        const candidates = [k.laneIdx - 1, k.laneIdx + 1].filter(idx => idx >= 0 && idx < _LANES_OFF.length);
                        for (const cIdx of candidates) {
                            const cOff = _LANES_OFF[cIdx];
                            const adjBlock = isLaneBlocked(cOff, (k.d - 8 + TOT) % TOT, 22, k);
                            if (!adjBlock) {
                                k.laneSein = cOff > k.off ? 'L' : 'R';
                                k.laneIdx = cIdx;
                                k.lane = cIdx;
                                k.targetOff = cOff;
                                k.changeCd = 3.2;
                                break;
                            }
                        }
                        // If no lane open & stuck behind player, honk softly!
                        if (k.targetOff === k.off && hit.isPlayer && k.hornCd <= 0 && Math.hypot(p.x - cam.position.x, p.z - cam.position.z) < 40) {
                            playHorn(false);
                            k.hornCd = 3.5 + rnd(0, 2);
                        }
                    }
                }

                // Smooth lane transition & turn signal
                const dOff = k.targetOff - k.off;
                if (Math.abs(dOff) > 0.08) {
                    k.off += Math.sign(dOff) * Math.min(Math.abs(dOff), dt * 2.2);
                } else {
                    k.off = k.targetOff;
                    k.laneSein = '';
                }

                k.curV += (targetV - k.curV) * Math.min(1, dt * 5.0);
                if (hit && hit.gap < hit.safe * 0.95) k.curV = 0;
                k.d = (k.d + k.curV * dt) % TOT; const { p: p2, v: v2 } = at(k.d);
                const ox = p2.x - v2.z * k.off, oz = p2.z + v2.x * k.off;
                const laneYawOffset = Math.max(-0.22, Math.min(0.22, dOff * 0.08));
                k.o.position.set(ox, .05, oz); k.o.rotation.y = Math.atan2(v2.x, v2.z) + laneYawOffset;
                const dx = ox - cam.position.x, dz = oz - cam.position.z;
                const distSq = dx * dx + dz * dz;
                const inFront = top_ || distSq < 324 || (dx * _cDir.x + dz * _cDir.z) > -14;
                k.o.visible = inFront && distSq < maxDist * maxDist;
                if (!k.o.visible) continue;
                for (const w of k.roda) w.rotation.x += k.curV * dt / k.r;
                const vAhead = at((k.d + 16) % TOT).v;
                const curveCross = v2.x * vAhead.z - v2.z * vAhead.x;
                const isTurning = Math.abs(curveCross) > 0.14;
                const targetWheelSteer = Math.max(-0.42, Math.min(0.42, -curveCross * 1.6 + laneYawOffset * 1.4));
                k.steerVis += (targetWheelSteer - k.steerVis) * Math.min(1, dt * 8);
                if (k.frontRoda) for (const fw of k.frontRoda) fw.rotation.y = k.steerVis;
                const turnSide = k.laneSein || (curveCross > 0 ? 'R' : 'L');
                const sein = kedip && (isTurning || k.laneSein !== '');
                for (const m of k.blink) { const t = m.userData.k; if (t == 'kotak') { m.visible = sein && (k.laneSein ? true : k.sisi === turnSide); continue } const on = t.startsWith('rot') ? ((tod > 0 || hujan || manualLights) && (t == 'rotL') == putar) : (sein && t.endsWith(turnSide)); m.material = on ? m.userData.nyala : m.userData.mati }
            }
        }
        // jembatan Taman Gantung: tapak OSM, dek mulai 5,2 m sehingga jalan tetap terbuka
        {
            const p = D.br, sh = new T.Shape(p.map(q => new T.Vector2(q[0], -q[1]))); mesh(new T.ExtrudeGeometry(sh, { depth: 1, bevelEnabled: false }).rotateX(-PI / 2), M(0x3d4248), 0, 5.2, 0);
            p.forEach((a, i) => {
                const q = p[(i + 1) % p.length], dx = q[0] - a[0], dz = q[1] - a[1], L = Math.hypot(dx, dz), ry = Math.atan2(-dz, dx), x = (a[0] + q[0]) / 2, z = (a[1] + q[1]) / 2;
                box(x, 7.4, z, L, .12, .12, 0x777f88, ry); box(x, 6.7, z, L, .08, .08, 0x2d5f9a, ry); for (let u = 0; u <= L; u += 1.2)box(a[0] + dx * u / L, 6.8, a[1] + dz * u / L, .08, 1.2, .08, 0x777f88)
            });
            for (const [x, z] of D.tiang) box(x, 2.6, z, 1, 5.2, 1, 0x9e3448)
        }
        // ---------- langit: matahari + awan volumetrik ----------
        const SD = new T.Vector3(Math.cos(A.H.az) * .82, .57, Math.sin(A.H.az) * .82).normalize(), U = { fogC: { value: S.fog.color }, hj: { value: 0 }, gelap: { value: 1 }, env: { value: HDR }, t: { value: 0 }, dk: { value: 0 }, ml: { value: 0 }, sd: { value: SD }, skipCloud: { value: 0 } };
        const sky = mesh(new T.SphereGeometry(1500, 32, 20), new T.ShaderMaterial({
            side: T.BackSide, depthWrite: false, uniforms: U, vertexShader: 'varying vec3 d;void main(){d=position;gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);}',
            fragmentShader: `uniform float t,dk,ml,gelap,hj,skipCloud;uniform vec3 fogC;uniform vec3 sd;uniform sampler2D env;varying vec3 d;
float h(vec3 p){return fract(sin(dot(p,vec3(127.1,311.7,74.7)))*43758.5453);}
float n(vec3 p){vec3 i=floor(p),f=fract(p);f*=f*(3.-2.*f);return mix(mix(mix(h(i),h(i+vec3(1,0,0)),f.x),mix(h(i+vec3(0,1,0)),h(i+vec3(1,1,0)),f.x),f.y),mix(mix(h(i+vec3(0,0,1)),h(i+vec3(1,0,1)),f.x),mix(h(i+vec3(0,1,1)),h(i+vec3(1,1,1)),f.x),f.y),f.z);}
float q(vec3 p){p.x+=t*.015;float v=0.,a=.5;for(int i=0;i<5;i++){v+=a*n(p*1.5);p*=2.2;a*=.5;}return smoothstep(.43,.68,v)*smoothstep(1.,1.12,p.y/51.5)*smoothstep(1.9,1.4,p.y/51.5);}
void main(){vec3 r=normalize(d);float y=max(r.y,0.),s=max(dot(r,sd),0.);
vec3 ph=texture2D(env,vec2(atan(r.z,r.x)*.15915+.5,asin(max(r.y,.005))*.31831+.5)).rgb;
vec3 c=mix(ph,mix(vec3(.96,.6,.38),vec3(.22,.28,.5),pow(y,.4)),dk);
vec3 nightSky=mix(vec3(.04,.07,.14),vec3(.01,.02,.05),pow(y,.5));
float starCell=h(floor(r*260.));float stars=step(.9965,starCell)*smoothstep(.08,.35,y)*(.6+.4*sin(t*2.+starCell*60.));
c=mix(c,nightSky+vec3(stars),ml);
c+=mix(vec3(1.,.85,.55),vec3(.78,.86,1.),ml)*(pow(s,12.)*.25*(1.-ml*.6)+pow(s,300.)*.8)+vec3(mix(3.,2.2,ml))*smoothstep(.9990,.9995,s);
float k=1.;vec3 acc=vec3(0.);if(skipCloud<.5&&r.y>.03){float dt=.9/r.y/10.;for(int i=0;i<10;i++){vec3 p=r*(1./r.y+dt*(float(i)+.5));float m=q(p);if(m>.01){float l=exp(-q(p+sd*.18)*2.4),a=1.-exp(-m*dt*8.);
vec3 w=mix(mix(vec3(.64,.69,.76),vec3(1.05,1.03,1.),l),mix(vec3(.35,.27,.38),vec3(1.,.62,.42),l),dk);acc+=k*a*w;k*=1.-a;}}}
gl_FragColor=vec4(mix(c,c*k+acc,smoothstep(.03,.18,r.y))*gelap,1.);vec3 f=gl_FragColor.rgb;f=mix(f,vec3(dot(f,vec3(.3,.6,.1)))*vec3(.62,.66,.72),hj);gl_FragColor.rgb=mix(fogC,f,smoothstep(0.,.16,r.y));}`})); sky.castShadow = false;
        // ---------- ambient occlusion ----------
        const sz = R.getDrawingBufferSize(new T.Vector2()), rt = new T.WebGLRenderTarget(sz.x, sz.y, { type: T.HalfFloatType, depthTexture: new T.DepthTexture(sz.x, sz.y, T.UnsignedIntType) });
        const AO = new T.ShaderMaterial({
            uniforms: { c: { value: rt.texture }, z: { value: rt.depthTexture }, px: { value: new T.Vector2(1 / sz.x, 1 / sz.y) }, skala: { value: 1 }, on: { value: 1 } }, depthTest: false, depthWrite: false,
            vertexShader: 'varying vec2 v;void main(){v=uv;gl_Position=vec4(position.xy,0.,1.);}',
            fragmentShader: `uniform sampler2D c,z;uniform vec2 px;uniform float skala,on;varying vec2 v;
float W(vec2 u){float d=texture2D(z,u).x;return (3000.-d*2999.7)/900.;}
void main(){vec3 col=texture2D(c,v).rgb;float w=W(v),D=1./w;if(on>.5&&D<400.){float r=clamp(skala*1.2/D,3.,60.),a0=dot(mod(floor(gl_FragCoord.xy),4.),vec2(.25,.0625))*.26,o=0.;
for(int i=0;i<6;i++){float a=a0+float(i)*.5236,l=r*(.25+.75*fract(float(i)*.618));vec2 q=vec2(cos(a),sin(a))*l*px;float k=((W(v+q)+W(v-q))*.5-w)*D*D;o+=smoothstep(.15,.6,k)*(1.-smoothstep(1.2,3.,k));}
col*=1.-min(.3,o/6.*.8)*(1.-smoothstep(150.,400.,D));}col=mix(col,.8+.2*(1.-exp(-max(col-.8,0.)/.2)),step(.8,col));gl_FragColor=vec4(col,1.);}`});
        const mk = () => new T.WebGLRenderTarget(sz.x >> 2, sz.y >> 2, { type: T.HalfFloatType }), B1 = mk(), B2 = mk();
        const BL = new T.ShaderMaterial({
            uniforms: { c: { value: null }, d: { value: new T.Vector2() }, th: { value: 0 } }, depthTest: false, depthWrite: false, vertexShader: 'varying vec2 v;void main(){v=uv;gl_Position=vec4(position.xy,0.,1.);}',
            fragmentShader: `uniform sampler2D c;uniform vec2 d;uniform float th;varying vec2 v;void main(){vec3 s=vec3(0.);float w=0.;for(int i=-4;i<=4;i++){float g=exp(-float(i*i)/8.);s+=max(texture2D(c,v+d*float(i)).rgb-th,0.)*g;w+=g;}gl_FragColor=vec4(s/w,1.);}`
        });
        AO.uniforms.bl = { value: B1.texture }; AO.fragmentShader = AO.fragmentShader.replace('uniform sampler2D c,z;', 'uniform sampler2D c,z,bl;').replace('col=mix(col,.8+', 'col+=texture2D(bl,v).rgb*1.8;col=mix(col,.8+');
        const bs = new T.Scene(), bq = new T.Mesh(new T.PlaneGeometry(2, 2), BL); bs.add(bq);
        function bloom() { const w = sz.x >> 2, h = sz.y >> 2;[[rt.texture, B1, 1, 0, 1.4], [B1.texture, B2, 0, 1, 0], [B2.texture, B1, 2.5, 0, 0], [B1.texture, B2, 0, 2.5, 0], [B2.texture, B1, .8, .8, 0]].forEach(([src, dst, x, y, th]) => { BL.uniforms.c.value = src; BL.uniforms.d.value.set(x / w, y / h); BL.uniforms.th.value = th; R.setRenderTarget(dst); R.render(bs, qc) }) }
        const qs = new T.Scene(), qc = new T.OrthographicCamera(-1, 1, 1, -1, 0, 1); qs.add(new T.Mesh(new T.PlaneGeometry(2, 2), AO));
        document.getElementById('ao').onclick = e => { AO.uniforms.on.value = 1 - AO.uniforms.on.value; e.target.textContent = AO.uniforms.on.value ? 'AO: nyala' : 'AO: mati' };
        addEventListener('resize', () => { R.getDrawingBufferSize(sz); rt.setSize(sz.x, sz.y); B1.setSize(sz.x >> 2, sz.y >> 2); RRT.setSize(sz.x >> 1, sz.y >> 1); B2.setSize(sz.x >> 2, sz.y >> 2); AO.uniforms.px.value.set(1 / sz.x, 1 / sz.y) });
        // ---------- hujan ----------
        let hujan = false, pantul = true; const HN = 5000, hp = new Float32Array(HN * 6), ha = new Float32Array(HN * 2);
        for (let i = 0; i < HN; i++) { const x = Math.random() * 60 - 30, y = Math.random() * 30, z = Math.random() * 60 - 30; hp.set([x, y, z, x, y, z], i * 6); ha[i * 2 + 1] = 1 }
        const hg = new T.BufferGeometry(); hg.setAttribute('position', new T.BufferAttribute(hp, 3)); hg.setAttribute('ujung', new T.BufferAttribute(ha, 1));
        const hm = new T.ShaderMaterial({
            transparent: true, depthWrite: false, uniforms: { t: RF.wt, pusat: { value: new T.Vector3() } },
            vertexShader: 'attribute float ujung;uniform float t;uniform vec3 pusat;varying float a;void main(){vec3 p=position;p.y=mod(p.y-t*22.,30.);p.xz=mod(p.xz-pusat.xz+30.,60.)-30.+pusat.xz;p.y+=pusat.y-10.+ujung*.65;p.x+=ujung*.06;a=ujung;gl_Position=projectionMatrix*viewMatrix*vec4(p,1.);}',
            fragmentShader: 'varying float a;void main(){gl_FragColor=vec4(.78,.84,.92,.38*(1.-a*.6));}'
        });
        const rain = new T.LineSegments(hg, hm); rain.frustumCulled = false; rain.visible = false; S.add(rain);
        // ---------- kamera pantulan ----------
        const mc = new T.PerspectiveCamera(), potong = new T.Plane(new T.Vector3(0, 1, 0), 1e6), arah = new T.Vector3(); R.clippingPlanes = [potong];
        let _rfFrame = 0; const _rfLastPos = new T.Vector3(1e9, 0, 0);
        function pantulkan() {
            if (!pantul) return;
            _rfFrame++;
            const moved = cam.position.distanceToSquared(_rfLastPos) > 1.5;
            if (!hujan && !moved && (_rfFrame % 4 !== 0)) return;
            _rfLastPos.copy(cam.position);
            const Y = .06; cam.updateMatrixWorld(); cam.getWorldDirection(arah); mc.position.set(cam.position.x, 2 * Y - cam.position.y, cam.position.z);
            mc.up.set(0, 1, 0).applyQuaternion(cam.quaternion); mc.up.y *= -1; mc.lookAt(mc.position.x + arah.x, mc.position.y - arah.y, mc.position.z + arah.z); mc.projectionMatrix.copy(cam.projectionMatrix); mc.projectionMatrixInverse.copy(cam.projectionMatrixInverse); mc.updateMatrixWorld();
            RF.rm.value.set(.5, 0, 0, .5, 0, .5, 0, .5, 0, 0, .5, .5, 0, 0, 0, 1).multiply(mc.projectionMatrix).multiply(mc.matrixWorldInverse);
            potong.constant = -Y; sky.position.copy(mc.position); const ada = rain.visible; rain.visible = false; RF.refl.value = null;
            U.skipCloud.value = 1;
            R.setRenderTarget(RRT); R.render(S, mc);
            U.skipCloud.value = 0;
            RF.refl.value = RRT.texture; rain.visible = ada; potong.constant = 1e6; sky.position.copy(cam.position)
        }
        let tod = 0; // 0 = Siang, 1 = Sore, 2 = Malam
        let manualLights = false;
        let _audioRainGain = null, _audioCityGain = null, _audioCtx = null, _audioMuted = true;
        function ensureAudio() {
            if (_audioCtx) { if (_audioCtx.state === 'suspended') _audioCtx.resume(); return; }
            try {
                const AC = window.AudioContext || window.webkitAudioContext;
                _audioCtx = new AC();
                // Procedural filtered noise buffer (city rumble + rain)
                const len = _audioCtx.sampleRate * 2;
                const buf = _audioCtx.createBuffer(1, len, _audioCtx.sampleRate);
                const data = buf.getChannelData(0);
                let lastOut = 0;
                for (let i = 0; i < len; i++) {
                    const white = Math.random() * 2 - 1;
                    lastOut = (lastOut + (0.04 * white)) / 1.04;
                    data[i] = lastOut * 3.0;
                }
                const citySrc = _audioCtx.createBufferSource(); citySrc.buffer = buf; citySrc.loop = true;
                const cityFilter = _audioCtx.createBiquadFilter(); cityFilter.type = 'lowpass'; cityFilter.frequency.value = 180;
                _audioCityGain = _audioCtx.createGain(); _audioCityGain.gain.value = 0;
                citySrc.connect(cityFilter).connect(_audioCityGain).connect(_audioCtx.destination);
                citySrc.start();

                const rbuf = _audioCtx.createBuffer(1, len, _audioCtx.sampleRate);
                const rdata = rbuf.getChannelData(0);
                for (let i = 0; i < len; i++) rdata[i] = Math.random() * 2 - 1;
                const rainSrc = _audioCtx.createBufferSource(); rainSrc.buffer = rbuf; rainSrc.loop = true;
                const rainFilter = _audioCtx.createBiquadFilter(); rainFilter.type = 'bandpass'; rainFilter.frequency.value = 1600; rainFilter.Q.value = 0.55;
                _audioRainGain = _audioCtx.createGain(); _audioRainGain.gain.value = 0;
                rainSrc.connect(rainFilter).connect(_audioRainGain).connect(_audioCtx.destination);
                rainSrc.start();
            } catch (e) { console.warn('Web Audio unavailable:', e); }
        }
        function updateAudio() {
            if (!_audioCtx || !_audioCityGain || !_audioRainGain) return;
            const now = _audioCtx.currentTime;
            _audioCityGain.gain.setTargetAtTime(_audioMuted ? 0 : 0.09, now, 0.25);
            _audioRainGain.gain.setTargetAtTime((_audioMuted || !hujan) ? 0 : 0.14, now, 0.25);
        }
        let _lastBrakeSound = 0;
        function playBrakeSound() {
            ensureAudio();
            if (!_audioCtx || _audioMuted) return;
            const now = _audioCtx.currentTime;
            if (now - _lastBrakeSound < 0.25) return;
            _lastBrakeSound = now;
            const len = Math.floor(_audioCtx.sampleRate * 0.28);
            const buf = _audioCtx.createBuffer(1, len, _audioCtx.sampleRate);
            const d = buf.getChannelData(0);
            for (let i = 0; i < len; i++) d[i] = (Math.random() * 2 - 1) * (1 - i / len);
            const srcNode = _audioCtx.createBufferSource(); srcNode.buffer = buf;
            const bp = _audioCtx.createBiquadFilter(); bp.type = 'bandpass'; bp.frequency.value = 1950; bp.Q.value = 3.2;
            const g = _audioCtx.createGain(); g.gain.setValueAtTime(0.055, now); g.gain.exponentialRampToValueAtTime(0.001, now + 0.26);
            srcNode.connect(bp).connect(g).connect(_audioCtx.destination);
            srcNode.start(now);
        }
        function playHorn(isSiren) {
            ensureAudio();
            if (!_audioCtx || _audioMuted) return;
            const now = _audioCtx.currentTime;
            if (isSiren) {
                const osc = _audioCtx.createOscillator(), g = _audioCtx.createGain();
                osc.type = 'sawtooth'; osc.frequency.setValueAtTime(660, now); osc.frequency.linearRampToValueAtTime(980, now + 0.35); osc.frequency.linearRampToValueAtTime(660, now + 0.7);
                g.gain.setValueAtTime(0.09, now); g.gain.exponentialRampToValueAtTime(0.001, now + 0.75);
                osc.connect(g).connect(_audioCtx.destination); osc.start(now); osc.stop(now + 0.78);
            } else {
                for (const freq of [392, 494]) {
                    const osc = _audioCtx.createOscillator(), g = _audioCtx.createGain();
                    osc.type = 'sawtooth'; osc.frequency.setValueAtTime(freq, now);
                    g.gain.setValueAtTime(0.055, now); g.gain.exponentialRampToValueAtTime(0.001, now + 0.32);
                    const lp = _audioCtx.createBiquadFilter(); lp.type = 'lowpass'; lp.frequency.value = 1400;
                    osc.connect(lp).connect(g).connect(_audioCtx.destination); osc.start(now); osc.stop(now + 0.35);
                }
            }
        }
        function cuaca() {
            const isSore = tod === 1, isMalam = tod === 2;
            dk = isSore || isMalam;
            U.dk.value = isSore ? 1 : 0;
            U.ml.value = isMalam ? 1 : 0;
            U.hj.value = +hujan;
            RF.wet.value = hujan ? 1 : (isMalam ? 0.25 : 0);
            rain.visible = hujan;
            const fogHex = isMalam ? (hujan ? 0x101822 : 0x0b1320) : isSore ? (hujan ? 0x5d5a66 : 0xc99a86) : (hujan ? 0x9aa6b0 : 0xc3d0da);
            S.fog.color.set(fogHex);
            sun.color.set(isMalam ? 0x6f8fc9 : isSore ? 0xff9a55 : 0xfff0d8);
            sun.intensity = (isMalam ? 0.16 : isSore ? 0.32 : 0.65) * (hujan ? 0.45 : 1);
            hemi.intensity = isMalam ? 0.12 : isSore ? 0.22 : 0.32;
            const lampsOn = isSore || isMalam || hujan || manualLights;
            if (lampsOn) LAMPU.color.setRGB(1, .82, .5).multiplyScalar(isMalam ? 10.5 : isSore ? 7.5 : 4.2);
            else LAMPU.color.setRGB(.88, .87, .84);
            _carLights.forEach(c => { c.material = lampsOn ? c.userData.nyala : c.userData.mati; });
            _glowPools.forEach(gp => { gp.visible = lampsOn; });
            if (playerLights.length) playerLights.forEach(c => { c.material = lampsOn ? c.userData.nyala : c.userData.mati; });
            if (playerPools.length) playerPools.forEach(gp => { gp.visible = lampsOn; });
            U.gelap.value = isMalam ? 0.92 : isSore ? 0.65 : 1;
            MATS.forEach(m => {
                if (m.userData.r === undefined) m.userData.r = m.roughness;
                m.roughness = m.userData.r * (hujan ? 0.55 : isMalam ? 0.78 : 1);
                m.envMapIntensity = (m === LM ? 0.6 : 0.65) * (isMalam ? 0.28 : isSore ? 0.5 : 1);
                if (m.userData && m.userData.isNightWin) {
                    m.emissiveIntensity = isMalam ? 1.55 : isSore ? 0.42 : 0;
                }
            });
            _bldgNightMats.forEach(bm => { bm.emissiveIntensity = isMalam ? 1.55 : isSore ? 0.42 : 0; });
            updateAudio();
            window.__SV_TOD_UI__?.(tod);
        }
        document.getElementById('hj').onclick = e => { hujan = !hujan; window.__SV_SET_LABEL__?.('hj', hujan ? 'Reda' : 'Hujan', hujan ? 'sun' : 'rain'); cuaca() };
        document.getElementById('pt').onclick = e => { pantul = !pantul; RF.refl.value = pantul ? RRT.texture : null; e.target.textContent = 'Pantulan: ' + (pantul ? 'nyala' : 'mati') };
        // ---------- kamera ----------
        let drone = false, kaki = false, hd = 0; const P = new T.Vector3(), V = new T.Vector3(), key = {}, st = { L: [0, 0], Rt: [0, 0] };
        for (const id in st) {
            const el = document.getElementById(id), k = el.firstChild; let on = null;
            const move = e => { if (e.pointerId !== on) return; const r = el.getBoundingClientRect(); let x = (e.clientX - r.left - 60) / 45, y = (e.clientY - r.top - 60) / 45, m = Math.max(1, Math.hypot(x, y)); st[id] = [x / m, y / m]; k.style.transform = `translate(${x / m * 40}px,${y / m * 40}px)` };
            const end = e => { if (e.pointerId !== on) return; on = null; st[id] = [0, 0]; k.style.transform = '' };
            el.onpointerdown = e => { on = e.pointerId; el.setPointerCapture(on); move(e) }; el.onpointermove = move; el.onpointerup = el.onpointercancel = end
        }
        addEventListener('keydown', e => { key[e.code] = 1; if (drone && e.code.startsWith('Arrow')) e.preventDefault() }); addEventListener('keyup', e => key[e.code] = 0); addEventListener('blur', () => { for (const k in key) key[k] = 0 });
        const dalam = (x, z, p) => { let r = false; for (let i = 0, j = p.length - 1; i < p.length; j = i++) { const a = p[i], b = p[j]; if ((a[1] > z) != (b[1] > z) && x < a[0] + (z - a[1]) * (b[0] - a[0]) / (b[1] - a[1])) r = !r } return r };
        const tabrak = (x, z) => TEMBOK.some(p => dalam(x, z, p)) || dseg([x, z], KC, GA, 24) < 5 || dseg([x, z], GB, GU, 40) < 4.5 || Math.hypot(x - KC[0], z - KC[1]) < 7;
        function setKaki(v) { if (v) { stop(); top_ = false; const q = at(d); kaki = true; drone = true; P.set(q.p.x + q.v.z * 8, 1.7, q.p.z - q.v.x * 8); hd = Math.atan2(q.v.x, q.v.z); V.set(0, 0, 0); pit = 0; for (const i of ['L', 'Rt', 'osd']) document.getElementById(i).style.display = 'block'; document.getElementById('wk').textContent = 'Keluar jalan kaki' } else setDrone(false) }
        function setDrone(v) {
            if (kaki) { kaki = false; drone = false; document.getElementById('wk').textContent = 'Jalan bebas'; if (!v) { for (const i of ['L', 'Rt', 'osd']) document.getElementById(i).style.display = 'none'; yaw = 0; pit = .07 } } if (v && !drone) { P.copy(cam.position); P.y = Math.max(P.y, 14); const f = cam.getWorldDirection(new T.Vector3()); hd = Math.atan2(f.x, f.z); V.set(0, 0, 0); pit = -.25 }
            if (!v && drone) { yaw = 0; pit = .07 } drone = v; for (const i of ['L', 'Rt', 'osd']) document.getElementById(i).style.display = v ? 'block' : 'none'; document.getElementById('dr').textContent = v ? 'Keluar drone' : 'Drone'
        }
        function terbang(dt) {
            const g = [...(navigator.getGamepads ? navigator.getGamepads() : [])].find(x => x), ax = i => g && Math.abs(g.axes[i] || 0) > .12 ? g.axes[i] : 0, c = v => Math.max(-1, Math.min(1, v)), k = (a, b) => (key[a] ? 1 : 0) - (key[b] ? 1 : 0);
            const putar = c(st.L[0] + ax(0) + k('KeyD', 'KeyA')), naik = c(-st.L[1] - ax(1) + k('KeyW', 'KeyS')), samping = c(st.Rt[0] + ax(2) + k('ArrowRight', 'ArrowLeft')), maju = c(-st.Rt[1] - ax(3) + k('ArrowUp', 'ArrowDown'));
            if (kaki) {
                const m = c(-st.Rt[1] - ax(3) + k('KeyW', 'KeyS') + k('ArrowUp', 'ArrowDown')), g2 = c(st.Rt[0] + ax(2) + k('KeyD', 'KeyA')), t2 = c(st.L[0] + ax(0) + k('ArrowRight', 'ArrowLeft'));
                hd -= t2 * dt * 2; pit = Math.max(-1, Math.min(1.5, pit - st.L[1] * dt)); const s = Math.sin(hd), o = Math.cos(hd), sp = (key.ShiftLeft ? 11 : 5) * dt, nx = P.x + (s * m - o * g2) * sp, nz = P.z + (o * m + s * g2) * sp;
                if (!tabrak(nx, P.z)) P.x = nx; if (!tabrak(P.x, nz)) P.z = nz; P.y = 1.7; document.getElementById('osd').textContent = 'Kiri: menoleh\nKanan: jalan\nWASD jalan, Shift lari'; return
            }
            hd -= putar * dt * 1.6; const s = Math.sin(hd), o = Math.cos(hd), e = 1 - Math.exp(-dt * 3);
            V.x += ((s * maju - o * samping) * 22 - V.x) * e; V.z += ((o * maju + s * samping) * 22 - V.z) * e; V.y += (naik * 10 - V.y) * e; const _nx = P.x + V.x * dt, _nz = P.z + V.z * dt;
            if (P.y > 22 || !tabrak(_nx, P.z)) P.x = _nx; else V.x *= -0.2;
            if (P.y > 22 || !tabrak(P.x, _nz)) P.z = _nz; else V.z *= -0.2;
            P.y = Math.max(1.5, Math.min(250, P.y + V.y * dt));
            document.getElementById('osd').textContent = `Tinggi ${P.y.toFixed(0)} m\nLaju ${(Math.hypot(V.x, V.z) * 3.6).toFixed(0)} km/jam\nKiri: naik/turun, putar\nKanan: maju/mundur, geser`
        }
        const $ = i => document.getElementById(i); let d = 0, auto = true, top_ = false, yaw = 0, pit = .07, drag, last = 0, dk = false, zoom = 450;
        const stop = () => { setDrone(false); if (driveMode) setDriveMode(false); auto = false; window.__SV_SET_LABEL__?.('au', 'Jalan', 'play') };
        $('wk').onclick = () => setKaki(!kaki);
        $('dr').onclick = () => { const v = !drone || kaki; stop(); top_ = false; setDrone(v) };
        $('au').onclick = () => { setDrone(false); auto = !auto; top_ = false; window.__SV_SET_LABEL__?.('au', auto ? 'Jeda' : 'Jalan', auto ? 'pause' : 'play') };
        $('s').oninput = e => { stop(); top_ = false; d = e.target.value * TOT };
        document.querySelectorAll('[data-p]').forEach(b => b.onclick = () => {
            stop(); top_ = false; const t = b.dataset.p.split(',').map(Number); let m = 0, best = 1e9; for (let i = 0; i < TOT; i += 2) { const p = at(i).p, k = Math.hypot(p.x - t[0], p.z - t[1]); if (k < best) { best = k; m = i } }
            d = Math.max(0, m - 32); const { p, v } = at(d); let a = Math.atan2(t[0] - p.x, t[1] - p.z) - Math.atan2(v.x, v.z); yaw = Math.atan2(Math.sin(a), Math.cos(a)); pit = .14
        });
        $('top').onclick = () => { top_ = !top_; stop() };
        
        // ---------- Mode Mengemudi (Drive Mode) ----------
        let driveMode = false, driveVehicleType = 'suroboyo';
        let playerCar = null, playerRoda = [], playerFrontRoda = [], playerLights = [], playerPools = [], playerBlink = [], smoothSteer = 0;
        let carPos = new T.Vector3(), carHeading = 0, carSpeed = 0, playerSein = 0; // -1=L, 0=off, 1=R
        const driveInput = { gas: 0, brake: 0, left: 0, right: 0 };
        function spawnPlayerCar(type) {
            if (playerCar) { S.remove(playerCar); playerCar = null; }
            driveVehicleType = model[type] ? type : 'suroboyo';
            playerCar = model[driveVehicleType].clone();
            playerRoda = playerCar.children.filter(c => c.name.startsWith('Wheel'));
            playerFrontRoda = playerRoda.filter(c => c.name.includes('_F'));
            playerFrontRoda.forEach(w => { w.rotation.order = 'YXZ'; });
            playerLights = []; playerPools = [];
            playerCar.children.forEach(c => { if (c.userData && c.userData.lamp) playerLights.push(c); });
            playerBlink = playerCar.children.filter(c => c.userData && c.userData.k);
            const isBig = driveVehicleType === 'bus' || driveVehicleType === 'truk';
            const hp = new T.Mesh(new T.PlaneGeometry(isBig ? 4.8 : 3.5, isBig ? 11.5 : 8.2), _headPoolMat);
            hp.rotation.x = -PI / 2; hp.position.set(0, 0.14, isBig ? 8.2 : 5.0); playerCar.add(hp); playerPools.push(hp);
            const tp = new T.Mesh(new T.PlaneGeometry(isBig ? 4.0 : 2.8, isBig ? 4.0 : 3.0), _tailPoolMat);
            tp.rotation.x = -PI / 2; tp.position.set(0, 0.13, isBig ? -6.2 : -3.5); playerCar.add(tp); playerPools.push(tp);
            S.add(playerCar);
            cuaca();
        }
        function setDriveMode(on, type) {
            if (on) {
                stop(); top_ = false; kaki = false; drone = false;
                for (const i of ['L', 'Rt', 'osd']) document.getElementById(i).style.display = 'none';
                document.getElementById('wk').textContent = 'Jalan bebas';
                document.getElementById('dr').textContent = 'Drone';
                if (!playerCar || (type && type !== driveVehicleType)) spawnPlayerCar(type || driveVehicleType);
                const q = at(d);
                carPos.set(q.p.x + q.v.z * 0.4, 0.06, q.p.z - q.v.x * 0.4);
                carHeading = Math.atan2(q.v.x, q.v.z);
                carSpeed = 0; yaw = 0; pit = 0.08;
                driveMode = true;
                playerCar.visible = true;
            } else {
                driveMode = false;
                if (playerCar) playerCar.visible = false;
            }
            window.__SV_DRIVE_UI__?.(driveMode, driveVehicleType);
        }
        function updateDrive(dt) {
            const throttle = Math.max(driveInput.gas, key.KeyW || key.ArrowUp ? 1 : 0);
            const braking = Math.max(driveInput.brake, key.KeyS || key.ArrowDown ? 1 : 0);
            const steerRaw = (driveInput.left || key.KeyA || key.ArrowLeft ? 1 : 0) - (driveInput.right || key.KeyD || key.ArrowRight ? 1 : 0);
            // Smooth damped steering so turning feels natural & never jerky!
            smoothSteer += (steerRaw - smoothSteer) * Math.min(1, dt * 6.5);
            const maxSpd = driveVehicleType === 'bus' || driveVehicleType === 'truk' ? 14 : 20;
            if (throttle) carSpeed += 9.0 * dt;
            else if (braking) {
                if (carSpeed > 3.5) playBrakeSound();
                carSpeed -= (carSpeed > 0.5 ? 16 : 6.5) * dt;
            } else carSpeed *= Math.exp(-dt * 2.2);
            carSpeed = Math.max(-6, Math.min(maxSpd, carSpeed));

            // Speed-sensitive smooth turning radius
            if (Math.abs(carSpeed) > 0.15) {
                const steerRate = 1.15 * Math.min(1, Math.abs(carSpeed) / 4.5) * (1 - 0.35 * Math.min(1, Math.abs(carSpeed) / maxSpd));
                carHeading += smoothSteer * steerRate * dt * (carSpeed > 0 ? 1 : -1);
            }

            const pHalfLen = (driveVehicleType === 'bus' || driveVehicleType === 'truk') ? 6.2 : 3.4;
            const pHalfWid = (driveVehicleType === 'bus' || driveVehicleType === 'truk') ? 1.55 : 1.15;
            const checkPlayerBlocked = (tx, tz) => {
                // Building wall check with body radius padding
                for (const [ox, oz] of [[0,0],[pHalfWid,0],[-pHalfWid,0],[0,pHalfLen*0.7],[0,-pHalfLen*0.7]]) {
                    const rx = tx + ox * Math.cos(carHeading) + oz * Math.sin(carHeading);
                    const rz = tz - ox * Math.sin(carHeading) + oz * Math.cos(carHeading);
                    if (tabrak(rx, rz)) return true;
                }
                // AI vehicle solid collision check (prevents clipping through buses/cars!)
                for (const k of lalu) {
                    const dx = tx - k.o.position.x, dz = tz - k.o.position.z;
                    const minR = (pHalfLen + k.len * 0.5) * 0.55;
                    if (Math.hypot(dx, dz) < minR) return true;
                }
                return false;
            };

            const nx = carPos.x + Math.sin(carHeading) * carSpeed * dt;
            const nz = carPos.z + Math.cos(carHeading) * carSpeed * dt;
            if (!checkPlayerBlocked(nx, carPos.z)) carPos.x = nx; else { if (Math.abs(carSpeed) > 2) playBrakeSound(); carSpeed *= -0.15; }
            if (!checkPlayerBlocked(carPos.x, nz)) carPos.z = nz; else { if (Math.abs(carSpeed) > 2) playBrakeSound(); carSpeed *= -0.15; }

            playerCar.position.copy(carPos);
            playerCar.rotation.y = carHeading;
            const rWheel = R_RODA[driveVehicleType] || 0.32;
            playerRoda.forEach(w => { w.rotation.x += carSpeed * dt / rWheel; });
            // Real front wheel turning angle!
            const wheelSteerAng = smoothSteer * 0.45;
            playerFrontRoda.forEach(fw => { fw.rotation.y = wheelSteerAng; });

            const kedip = ((waktu * 1.6) % 1) < 0.5, putar = ((waktu * 4) % 1) < 0.5;
            playerBlink.forEach(m => {
                const t = m.userData.k;
                const on = t.startsWith('rot') ? ((tod > 0 || hujan || manualLights) && (t === 'rotL') === putar) : (kedip && ((playerSein < 0 && t.endsWith('L')) || (playerSein > 0 && t.endsWith('R'))));
                m.material = on ? m.userData.nyala : m.userData.mati;
            });

            // Safe anti-clip chase camera behind player vehicle
            const camAng = carHeading + yaw;
            let distBack = (driveVehicleType === 'bus' || driveVehicleType === 'truk') ? 14.0 : 8.8;
            const hCam = (driveVehicleType === 'bus' || driveVehicleType === 'truk') ? 5.0 : 3.3;
            for (let step = 0.25; step <= 1.0; step += 0.15) {
                const cx = carPos.x - Math.sin(camAng) * distBack * step;
                const cz = carPos.z - Math.cos(camAng) * distBack * step;
                if (tabrak(cx, cz)) {
                    distBack = Math.max(3.5, distBack * (step - 0.16));
                    break;
                }
            }
            const tx = carPos.x - Math.sin(camAng) * distBack;
            const tz = carPos.z - Math.cos(camAng) * distBack;
            cam.position.lerp(new T.Vector3(tx, hCam + Math.max(0, pit * 3), tz), Math.min(1, dt * 6));
            cam.lookAt(carPos.x + Math.sin(carHeading) * 5, 1.8 + pit, carPos.z + Math.cos(carHeading) * 5);
            const spdEl = document.getElementById('drive-speed');
            if (spdEl) spdEl.textContent = Math.round(Math.abs(carSpeed) * 3.6);
        }
        addEventListener('keydown', e => {
            if (e.code === 'KeyQ') playerSein = playerSein === -1 ? 0 : -1;
            if (e.code === 'KeyE') playerSein = playerSein === 1 ? 0 : 1;
            if (e.code === 'KeyL') { manualLights = !manualLights; cuaca(); }
            if (e.code === 'KeyH') playHorn(driveVehicleType === 'polisi');
        });
        // Quality preset switcher
        let qualityMode = 'balanced';
        function setQuality(mode) {
            qualityMode = mode;
            if (mode === 'perf') {
                R.setPixelRatio(0.85); AO.uniforms.on.value = 0; pantul = false; RF.refl.value = null; sun.castShadow = false;
            } else if (mode === 'ultra') {
                R.setPixelRatio(Math.min(devicePixelRatio || 1, 1.5)); AO.uniforms.on.value = 1; pantul = true; RF.refl.value = RRT.texture; sun.castShadow = true; sun.shadow.mapSize.set(2048, 2048); if (sun.shadow.map) { sun.shadow.map.dispose(); sun.shadow.map = null; }
            } else {
                R.setPixelRatio(Math.min(devicePixelRatio || 1, 1.0)); AO.uniforms.on.value = 1; pantul = true; RF.refl.value = RRT.texture; sun.castShadow = true; sun.shadow.mapSize.set(1024, 1024); if (sun.shadow.map) { sun.shadow.map.dispose(); sun.shadow.map = null; }
            }
            R.setSize(innerWidth, innerHeight);
            R.getDrawingBufferSize(sz); rt.setSize(sz.x, sz.y); B1.setSize(sz.x >> 2, sz.y >> 2); RRT.setSize(sz.x >> 1, sz.y >> 1); B2.setSize(sz.x >> 2, sz.y >> 2); AO.uniforms.px.value.set(1 / sz.x, 1 / sz.y);
            R.shadowMap.needsUpdate = true;
            window.__SV_Q_UI__?.(mode);
        }
        $('dk').onclick = () => { tod = (tod + 1) % 3; cuaca(); };
        const C = R.domElement; C.onpointerdown = e => { drag = [e.clientX, e.clientY]; C.setPointerCapture(e.pointerId) }; C.onpointerup = () => drag = null;
        C.onpointermove = e => { if (!drag) return; const dx = e.clientX - drag[0], dy = e.clientY - drag[1]; if (drone) hd -= dx * .005; else yaw -= dx * .005; pit = Math.max(drone ? -2.5 : -.4, Math.min(1, pit - dy * .003)); drag = [e.clientX, e.clientY] };
        C.onwheel = e => { if (top_) zoom = Math.max(80, Math.min(900, zoom + e.deltaY * .4)); else { stop(); d = Math.max(0, Math.min(TOT, d - e.deltaY * .08)) } };
        addEventListener('resize', () => { cam.aspect = innerWidth / innerHeight; cam.updateProjectionMatrix(); R.setSize(innerWidth, innerHeight) });
        R.setAnimationLoop(t => {
            const rawDt = t - last; const dt = Math.min(rawDt / 1000, .05); last = t;
            if (!window._fpsAcc) { window._fpsAcc = 0; window._fpsCnt = 0; window._fpsEl = document.getElementById('fps-badge'); }
            if (rawDt > 0 && rawDt < 500) { window._fpsAcc += rawDt; window._fpsCnt++; if (window._fpsAcc >= 500) { if (window._fpsEl) window._fpsEl.textContent = Math.round(window._fpsCnt * 1000 / window._fpsAcc) + ' FPS'; window._fpsAcc = 0; window._fpsCnt = 0; } } jalankan(dt); if (auto) { d = (d + dt * 8) % TOT; yaw *= .97 } $('s').value = d / TOT;
            const { p, v } = at(d), a = Math.atan2(v.x, v.z) + yaw; S.fog.near = top_ ? 2000 : hujan ? 18 : 35; S.fog.far = top_ ? 5000 : hujan ? 260 : 430;
            if (driveMode && playerCar) { updateDrive(dt); p.set(carPos.x, 0, carPos.z); }
            else if (drone) { terbang(dt); cam.position.copy(P); cam.lookAt(P.x + Math.sin(hd), P.y + pit, P.z + Math.cos(hd)); p.set(P.x, 0, P.z); S.fog.near = hujan ? 40 : 90; S.fog.far = hujan ? 420 : 750 }
            else if (top_) { cam.position.set(p.x, zoom, p.z + 1); cam.lookAt(p.x, 0, p.z) } else { cam.position.set(p.x + v.z * 4.2, 3.2, p.z - v.x * 4.2); cam.lookAt(cam.position.x + Math.sin(a), 3.1 + pit, cam.position.z + Math.cos(a)) }
            if (!window._shPos || p.distanceToSquared(window._shPos) > 9 || hujan || dk !== window._shDk) { sun.target.position.copy(p); sun.position.copy(p).addScaledVector(SD, 120); R.shadowMap.autoUpdate = false; R.shadowMap.needsUpdate = true; window._shPos = p.clone(); window._shDk = dk; } sky.position.copy(cam.position); U.t.value = t / 1000; AO.uniforms.skala.value = sz.y * .6; RF.wt.value = t / 1000; hm.uniforms.pusat.value.copy(cam.position); pantulkan(); R.setRenderTarget(rt); R.render(S, cam); bloom(); R.setRenderTarget(null); R.render(qs, qc)
        });
    
    
        // Live Map Telemetry API (used by circular minimap & fullscreen map overlay)
        window.__SV_MAP__ = {
            roads: D.r || [],
            path: D.path || [],
            landmarks: [
                { name: 'Siola', x: 42, z: 52 },
                { name: 'Gedung Sudut', x: 173, z: 324 },
                { name: 'Hotel Majapahit', x: 265, z: 479 },
            ],
            getState: () => {
                const f = new T.Vector3();
                cam.getWorldDirection(f);
                return {
                    x: cam.position.x,
                    z: cam.position.z,
                    heading: Math.atan2(f.x, f.z),
                    progress: d / TOT,
                    mode: driveMode ? ('Mengemudi: ' + driveVehicleType) : kaki ? 'Jalan Bebas' : drone ? 'Drone' : top_ ? 'Tampak Atas' : 'Auto Tur',
                    tod,
                    muted: _audioMuted,
                    quality: qualityMode,
                    dk,
                    hujan,
                };
            },
            setTod: (n) => { tod = Math.max(0, Math.min(2, n)); cuaca(); },
            setDrive: (on, type) => setDriveMode(on, type),
            setDriveInput: (k, v) => { driveInput[k] = v; },
            toggleSein: (s) => { playerSein = playerSein === s ? 0 : s; },
            toggleLights: () => { manualLights = !manualLights; cuaca(); },
            horn: () => playHorn(driveVehicleType === 'polisi'),
            toggleAudio: () => { ensureAudio(); _audioMuted = !_audioMuted; updateAudio(); return _audioMuted; },
            setQuality: (q) => setQuality(q),
            jumpTo: (tx, tz) => {
                stop(); top_ = false;
                let m = 0, best = 1e9;
                for (let i = 0; i < TOT; i += 2) {
                    const pt = at(i).p;
                    const dist = Math.hypot(pt.x - tx, pt.z - tz);
                    if (dist < best) { best = dist; m = i; }
                }
                d = Math.max(0, m - 28);
                const q = at(d);
                let a = Math.atan2(tx - q.p.x, tz - q.p.z) - Math.atan2(q.v.x, q.v.z);
                yaw = Math.atan2(Math.sin(a), Math.cos(a));
                pit = 0.08;
            },
        };
        if (loader) {
      loader.style.opacity = '0';
      setTimeout(() => loader.remove(), 350);
    }
  } catch (err) {
    console.error('Gagal memuat Suroboyo Verse:', err);
    if (statusEl) statusEl.textContent = 'Gagal memuat aset 3D: ' + err.message;
  }
})();

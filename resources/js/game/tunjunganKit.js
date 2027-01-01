import * as THREE from 'three';

/**
 * Tekstur trotoar kotak-kotak papan catur abu-abu terang & gelap khas Jl. Tunjungan.
 */
export function createCheckerboardSidewalkTexture() {
    const c = document.createElement('canvas');
    c.width = 512;
    c.height = 512;
    const ctx = c.getContext('2d');

    const cells = 8;
    const step = 512 / cells;
    for (let gy = 0; gy < cells; gy++) {
        for (let gx = 0; gx < cells; gx++) {
            const isDark = (gx + gy) % 2 === 1;
            const jitter = ((gx * 13 + gy * 7) % 9) - 4;
            if (isDark) {
                ctx.fillStyle = `rgb(${94 + jitter}, ${98 + jitter}, ${97 + jitter})`;
            } else {
                ctx.fillStyle = `rgb(${210 + jitter}, ${212 + jitter}, ${208 + jitter})`;
            }
            ctx.fillRect(gx * step + 1, gy * step + 1, step - 2, step - 2);

            ctx.strokeStyle = 'rgba(40, 44, 42, 0.22)';
            ctx.lineWidth = 2;
            ctx.strokeRect(gx * step, gy * step, step, step);
        }
    }

    // Jalur guiding block kuning taktil khas trotoar Surabaya
    ctx.fillStyle = '#d9a416';
    ctx.fillRect(36, 0, 32, 512);
    ctx.fillRect(444, 0, 32, 512);
    ctx.fillStyle = '#b4820a';
    for (let y = 6; y < 512; y += 16) {
        ctx.fillRect(40, y, 24, 4);
        ctx.fillRect(448, y, 24, 4);
    }

    const tex = new THREE.CanvasTexture(c);
    tex.wrapS = THREE.RepeatWrapping;
    tex.wrapT = THREE.RepeatWrapping;
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = 4;
    return tex;
}

function makeMajapahitSignTexture() {
    const c = document.createElement('canvas');
    c.width = 512;
    c.height = 96;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#f3f2eb';
    ctx.fillRect(0, 0, 512, 96);
    ctx.fillStyle = '#2d2d29';
    ctx.font = '700 44px Georgia, serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText('HOTEL MAJAPAHIT', 256, 50);
    const t = new THREE.CanvasTexture(c);
    t.colorSpace = THREE.SRGBColorSpace;
    return t;
}

function makeSiolaSignTexture() {
    const c = document.createElement('canvas');
    c.width = 512;
    c.height = 128;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#f2eee6';
    ctx.fillRect(0, 0, 512, 128);
    ctx.fillStyle = '#8b2d38';
    ctx.font = '800 84px Arial, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText('SIOLA', 256, 68);
    const t = new THREE.CanvasTexture(c);
    t.colorSpace = THREE.SRGBColorSpace;
    return t;
}

function makeFlagTexture() {
    const c = document.createElement('canvas');
    c.width = 128;
    c.height = 80;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#d9261c';
    ctx.fillRect(0, 0, 128, 40);
    ctx.fillStyle = '#f8f8f8';
    ctx.fillRect(0, 40, 128, 40);
    const t = new THREE.CanvasTexture(c);
    t.colorSpace = THREE.SRGBColorSpace;
    return t;
}

function makePlasterPbrMaps() {
    const b = document.createElement('canvas');
    b.width = 256;
    b.height = 256;
    const ctx = b.getContext('2d');
    ctx.fillStyle = '#808080';
    ctx.fillRect(0, 0, 256, 256);

    for (let i = 0; i < 3200; i++) {
        const v = 108 + Math.floor(Math.random() * 40);
        ctx.fillStyle = `rgb(${v},${v},${v})`;
        ctx.fillRect(Math.random() * 256, Math.random() * 256, 2, 2);
    }

    const bump = new THREE.CanvasTexture(b);
    bump.wrapS = THREE.RepeatWrapping;
    bump.wrapT = THREE.RepeatWrapping;
    bump.repeat.set(2, 2);
    return bump;
}

function makeTerracottaTileBumpMap() {
    const b = document.createElement('canvas');
    b.width = 256;
    b.height = 256;
    const ctx = b.getContext('2d');
    ctx.fillStyle = '#606060';
    ctx.fillRect(0, 0, 256, 256);
    for (let x = 0; x < 256; x += 12) {
        const g = ctx.createLinearGradient(x, 0, x + 12, 0);
        g.addColorStop(0, '#404040');
        g.addColorStop(0.5, '#d8d8d8');
        g.addColorStop(1, '#404040');
        ctx.fillStyle = g;
        ctx.fillRect(x, 0, 12, 256);
    }
    for (let y = 0; y < 256; y += 22) {
        ctx.fillStyle = 'rgba(20,20,20,0.55)';
        ctx.fillRect(0, y, 256, 3);
    }
    const tex = new THREE.CanvasTexture(b);
    tex.wrapS = THREE.RepeatWrapping;
    tex.wrapT = THREE.RepeatWrapping;
    tex.repeat.set(3, 2);
    return tex;
}

/**
 * Hero #1: Gedung Siola (2 Jl. Tunjungan) sesuai referensi Google Street View:
 * fasad sudut melengkung/chamfer merah marun, pilaster vertikal putih tegas,
 * lis horizontal putih, jendela kotak-kotak kaca gelap berbingkai putih, dan kubah putih di sudut atap.
 */
function buildRedArtDecoCorner() {
    const g = new THREE.Group();
    const plasterBump = makePlasterPbrMaps();
    const maroon = new THREE.MeshStandardMaterial({
        color: 0x9b3a44,
        bumpMap: plasterBump,
        bumpScale: 0.035,
        roughness: 0.82,
    });
    const whiteTrim = new THREE.MeshStandardMaterial({
        color: 0xf3f1ec,
        bumpMap: plasterBump,
        bumpScale: 0.025,
        roughness: 0.72,
    });
    const glass = new THREE.MeshStandardMaterial({
        color: 0x263238,
        roughness: 0.22,
        metalness: 0.45,
    });
    const groundDark = new THREE.MeshStandardMaterial({
        color: 0x2d2926,
        roughness: 0.85,
    });

    // Main 3-story body (20m wide x 14m tall x 12m deep)
    const body = new THREE.Mesh(new THREE.BoxGeometry(20, 14.0, 12), maroon);
    body.position.y = 7.0;
    body.castShadow = true;
    body.receiveShadow = true;
    g.add(body);

    // Curved/rounded corner tower bay on the front-facing corner
    const cornerBay = new THREE.Mesh(
        new THREE.CylinderGeometry(4.2, 4.2, 14.6, 16),
        maroon
    );
    cornerBay.position.set(0, 7.3, 5.2);
    cornerBay.castShadow = true;
    cornerBay.receiveShadow = true;
    g.add(cornerBay);

    // Iconic white corner dome + finial needle on roof (matches Street View Siola!)
    const domeBase = new THREE.Mesh(
        new THREE.CylinderGeometry(2.6, 2.9, 0.9, 16),
        whiteTrim
    );
    domeBase.position.set(0, 15.0, 5.2);
    g.add(domeBase);

    const dome = new THREE.Mesh(
        new THREE.SphereGeometry(2.15, 16, 10, 0, Math.PI * 2, 0, Math.PI * 0.55),
        whiteTrim
    );
    dome.position.set(0, 15.4, 5.2);
    g.add(dome);

    const rod = new THREE.Mesh(
        new THREE.CylinderGeometry(0.05, 0.08, 4.2, 6),
        whiteTrim
    );
    rod.position.set(0, 19.2, 5.2);
    g.add(rod);

    // Crisp horizontal white cornices across main body & rounded corner
    for (const cy of [4.1, 8.2, 12.2, 14.0]) {
        const band = new THREE.Mesh(new THREE.BoxGeometry(20.6, 0.48, 12.6), whiteTrim);
        band.position.y = cy;
        g.add(band);

        const cBand = new THREE.Mesh(
            new THREE.CylinderGeometry(4.5, 4.5, 0.5, 16),
            whiteTrim
        );
        cBand.position.set(0, cy, 5.2);
        g.add(cBand);
    }

    // White parapet crown above roof
    const parapet = new THREE.Mesh(new THREE.BoxGeometry(20.4, 0.75, 12.4), whiteTrim);
    parapet.position.y = 14.55;
    g.add(parapet);

    // SIOLA sign panel facing forward on top parapet
    const siolaSign = new THREE.Mesh(
        new THREE.PlaneGeometry(5.8, 1.35),
        new THREE.MeshBasicMaterial({ map: makeSiolaSignTexture() })
    );
    siolaSign.position.set(0, 14.4, 9.6);
    g.add(siolaSign);

    // Vertical white Art Deco pilasters on corner cylinder
    for (let a = -3; a <= 3; a++) {
        const ang = (a / 4) * (Math.PI * 0.55);
        const pil = new THREE.Mesh(new THREE.BoxGeometry(0.42, 14.2, 0.35), whiteTrim);
        pil.position.set(Math.sin(ang) * 4.22, 7.1, 5.2 + Math.cos(ang) * 4.22);
        pil.rotation.y = ang;
        g.add(pil);
    }

    // Vertical white pilasters & recessed grid windows on left/right wings
    for (const wx of [-8.2, -5.8, 5.8, 8.2]) {
        const pil = new THREE.Mesh(new THREE.BoxGeometry(0.5, 14.0, 0.4), whiteTrim);
        pil.position.set(wx, 7.0, 6.12);
        g.add(pil);
    }
    for (const wy of [6.15, 10.2]) {
        for (const wx of [-7.0, -4.6, 4.6, 7.0]) {
            const frame = new THREE.Mesh(new THREE.BoxGeometry(1.9, 2.35, 0.22), whiteTrim);
            frame.position.set(wx, wy, 6.08);
            g.add(frame);
            const win = new THREE.Mesh(new THREE.BoxGeometry(1.55, 2.0, 0.24), glass);
            win.position.set(wx, wy, 6.12);
            g.add(win);
        }
    }

    // Ground-floor dark entrance portal at corner
    const portal = new THREE.Mesh(new THREE.BoxGeometry(3.2, 3.2, 0.8), groundDark);
    portal.position.set(0, 1.6, 9.1);
    g.add(portal);

    return g;
}

function buildColonialCreamArcade() {
    const g = new THREE.Group();
    const plasterBump = makePlasterPbrMaps();
    const tileBump = makeTerracottaTileBumpMap();
    const cream = new THREE.MeshStandardMaterial({ color: 0xeae2d2, bumpMap: plasterBump, bumpScale: 0.05, roughness: 0.86 });
    const darkArch = new THREE.MeshStandardMaterial({ color: 0x222524, roughness: 0.88 });
    const roofMat = new THREE.MeshStandardMaterial({ color: 0xa6482b, bumpMap: tileBump, bumpScale: 0.12, roughness: 0.88 });

    const body = new THREE.Mesh(new THREE.BoxGeometry(18, 9.2, 12), cream);
    body.position.y = 4.6;
    body.castShadow = true;
    body.receiveShadow = true;
    g.add(body);

    const mid = new THREE.Mesh(new THREE.BoxGeometry(18.5, 0.45, 12.5), cream);
    mid.position.y = 4.7;
    g.add(mid);

    for (const fy of [2.1, 6.6]) {
        for (let x = -6.5; x <= 6.5; x += 3.25) {
            const recess = new THREE.Mesh(new THREE.BoxGeometry(1.9, 2.7, 0.28), darkArch);
            recess.position.set(x, fy, 6.02);
            g.add(recess);
            const archCap = new THREE.Mesh(new THREE.CylinderGeometry(0.95, 0.95, 0.3, 12, 1, false, 0, Math.PI), darkArch);
            archCap.rotation.z = Math.PI / 2;
            archCap.rotation.y = Math.PI / 2;
            archCap.position.set(x, fy + 1.35, 6.02);
            g.add(archCap);
        }
    }

    const roof = new THREE.Mesh(new THREE.ConeGeometry(12.2, 4.8, 4), roofMat);
    roof.rotation.y = Math.PI / 4;
    roof.position.y = 11.5;
    roof.castShadow = true;
    g.add(roof);

    return g;
}

function buildHotelMajapahitHero() {
    const g = new THREE.Group();
    const plasterBump = makePlasterPbrMaps();
    const whiteWall = new THREE.MeshStandardMaterial({ color: 0xf4f2eb, bumpMap: plasterBump, bumpScale: 0.03, roughness: 0.72 });
    const greenAwning = new THREE.MeshStandardMaterial({ color: 0x16643a, roughness: 0.78 });
    const glass = new THREE.MeshStandardMaterial({ color: 0x1d2b32, roughness: 0.18, metalness: 0.55 });
    const hedgeMat = new THREE.MeshStandardMaterial({ color: 0x2e6b2d, roughness: 0.92 });
    const trunkMat = new THREE.MeshStandardMaterial({ color: 0x6b6258, roughness: 0.92 });
    const palmLeafMat = new THREE.MeshStandardMaterial({ color: 0x3b7a32, roughness: 0.85, side: THREE.DoubleSide });

    const main = new THREE.Mesh(new THREE.BoxGeometry(34, 9.5, 13), whiteWall);
    main.position.y = 4.75;
    main.castShadow = true;
    main.receiveShadow = true;
    g.add(main);

    const lobby = new THREE.Mesh(new THREE.BoxGeometry(13, 12.2, 14.2), whiteWall);
    lobby.position.y = 6.1;
    lobby.castShadow = true;
    g.add(lobby);

    const awning = new THREE.Mesh(new THREE.BoxGeometry(34.6, 0.42, 2.5), greenAwning);
    awning.position.set(0, 3.6, 7.6);
    awning.rotation.x = 0.16;
    g.add(awning);

    for (const sx of [-6.5, 6.5]) {
        const tower = new THREE.Mesh(new THREE.BoxGeometry(1.6, 15.2, 1.6), whiteWall);
        tower.position.set(sx, 7.6, 6.8);
        g.add(tower);
        const spire = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.16, 4.0, 8), whiteWall);
        spire.position.set(sx, 17.2, 6.8);
        g.add(spire);
    }

    const sign = new THREE.Mesh(
        new THREE.PlaneGeometry(11.0, 2.0),
        new THREE.MeshBasicMaterial({ map: makeMajapahitSignTexture() })
    );
    sign.position.set(0, 9.3, 7.25);
    g.add(sign);

    const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 7.5, 8), whiteWall);
    pole.position.set(-13.5, 13.0, 5.8);
    g.add(pole);
    const flag = new THREE.Mesh(
        new THREE.PlaneGeometry(2.8, 1.7),
        new THREE.MeshBasicMaterial({ map: makeFlagTexture(), side: THREE.DoubleSide })
    );
    flag.position.set(-12.1, 15.8, 5.8);
    g.add(flag);

    for (const wx of [-13, -9.5, -3.8, 0, 3.8, 9.5, 13]) {
        const win = new THREE.Mesh(new THREE.BoxGeometry(2.0, 2.2, 0.18), glass);
        win.position.set(wx, 6.4, 6.62);
        g.add(win);
    }

    const hedge = new THREE.Mesh(new THREE.BoxGeometry(32, 0.95, 0.95), hedgeMat);
    hedge.position.set(0, 0.48, 8.6);
    g.add(hedge);

    for (const px of [-8.8, -3.0, 3.0, 8.8]) {
        const h = 13.0 + (Math.abs(px) < 5 ? 2.0 : 0);
        const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.18, 0.34, h, 8), trunkMat);
        trunk.position.set(px, h / 2, 9.8);
        trunk.castShadow = true;
        g.add(trunk);

        for (let f = 0; f < 7; f++) {
            const frond = new THREE.Mesh(new THREE.PlaneGeometry(4.0, 0.85), palmLeafMat);
            const ang = (f / 7) * Math.PI * 2;
            frond.position.set(px + Math.cos(ang) * 1.3, h - 0.1, 9.8 + Math.sin(ang) * 1.3);
            frond.rotation.y = -ang;
            frond.rotation.z = -0.35;
            g.add(frond);
        }
    }

    return g;
}

function buildSteelSkybridge(spanWidth = 17.8) {
    const g = new THREE.Group();
    const steelMat = new THREE.MeshStandardMaterial({ color: 0x262b2c, roughness: 0.55, metalness: 0.65 });
    const blueTarp = new THREE.MeshStandardMaterial({ color: 0x244675, roughness: 0.85 });

    const deck = new THREE.Mesh(new THREE.BoxGeometry(spanWidth, 0.45, 3.2), steelMat);
    deck.position.y = 7.2;
    deck.castShadow = true;
    g.add(deck);

    const tarp = new THREE.Mesh(new THREE.BoxGeometry(spanWidth * 0.92, 0.85, 3.3), blueTarp);
    tarp.position.y = 6.85;
    g.add(tarp);

    const topRail = new THREE.Mesh(new THREE.BoxGeometry(spanWidth, 0.24, 3.2), steelMat);
    topRail.position.y = 9.6;
    g.add(topRail);

    for (let x = -spanWidth / 2; x <= spanWidth / 2 + 0.1; x += 2.2) {
        for (const z of [-1.45, 1.45]) {
            const post = new THREE.Mesh(new THREE.BoxGeometry(0.15, 2.4, 0.15), steelMat);
            post.position.set(x, 8.4, z);
            g.add(post);
        }
    }

    for (const sx of [-spanWidth / 2, spanWidth / 2]) {
        const col = new THREE.Mesh(new THREE.BoxGeometry(0.45, 7.2, 0.45), steelMat);
        col.position.set(sx, 3.6, 0);
        g.add(col);
    }

    return g;
}

/**
 * Hitung jarak minimum dari titik (px, pz) ke seluruh segmen jalan yang ada.
 */
function distPointToSegSq(px, pz, ax, az, bx, bz) {
    const abx = bx - ax;
    const abz = bz - az;
    const apx = px - ax;
    const apz = pz - az;
    const lenSq = abx * abx + abz * abz;
    if (lenSq < 1e-6) return apx * apx + apz * apz;
    const t = Math.max(0, Math.min(1, (apx * abx + apz * abz) / lenSq));
    const cx = ax + abx * t;
    const cz = az + abz * t;
    const dx = px - cx;
    const dz = pz - cz;
    return dx * dx + dz * dz;
}

function getRoadHalfWidth(r) {
    if (r.name === 'Jalan Tunjungan') return 7.5;
    if (r.type === 'primary' || r.type === 'trunk') return 8.5;
    if (r.type === 'secondary' || r.type === 'tertiary') return 6.2;
    return 4.5;
}

function isClearOfRoads(x, z, extraMargin, allRoads) {
    for (const r of allRoads) {
        const minDist = getRoadHalfWidth(r) + extraMargin;
        const minDistSq = minDist * minDist;
        for (let i = 0; i < r.pts.length - 1; i++) {
            const [ax, az] = r.pts[i];
            const [bx, bz] = r.pts[i + 1];
            if (distPointToSegSq(x, z, ax, az, bx, bz) < minDistSq) {
                return false;
            }
        }
    }
    return true;
}

/**
 * Cari posisi aman di sisi jalan agar footprint hero landmark TIDAK pernah menabrak/menutup jalan.
 */
function placeHeroSafely(scene, group, sp, preferredSide, startOffset, halfW, halfD, allRoads, yawOverride = null) {
    const yaw = yawOverride !== null ? yawOverride : (sp.yaw + (preferredSide > 0 ? -Math.PI / 2 : Math.PI / 2));
    const cosY = Math.cos(yaw);
    const sinY = Math.sin(yaw);

    for (const side of [preferredSide, -preferredSide]) {
        for (let extra = 0; extra <= 16; extra += 2.5) {
            const dist = startOffset + extra;
            const cx = sp.x + sp.nx * dist * side;
            const cz = sp.z + sp.nz * dist * side;

            // Check center + 4 footprint corners against ALL roads
            const checks = [
                [0, 0],
                [-halfW, -halfD],
                [halfW, -halfD],
                [-halfW, halfD],
                [halfW, halfD],
            ];
            let clear = true;
            for (const [lx, lz] of checks) {
                const wx = cx + lx * cosY + lz * sinY;
                const wz = cz - lx * sinY + lz * cosY;
                if (!isClearOfRoads(wx, wz, 2.2, allRoads)) {
                    clear = false;
                    break;
                }
            }
            if (clear) {
                group.position.set(cx, 0, cz);
                group.rotation.y = yaw;
                scene.add(group);
                return true;
            }
        }
    }
    return false;
}

/**
 * Bangun detail prosedural bersih & grounded untuk koridor Jl. Tunjungan (Siola -> Hotel Majapahit -> TP).
 * Tidak ada kanopi melayang, signboard melayang, semak kotak, atau duplikasi kubus/bollard!
 */
export function buildTunjunganProceduralCorridor(scene, tunjRoads, allRoads = []) {
    if (!Array.isArray(tunjRoads) || tunjRoads.length === 0) {
        return { stats: { instances: 0 } };
    }
    const collisionRoads = allRoads.length > 0 ? allRoads : tunjRoads;

    // 1. Normalisasi arah seluruh segmen dari utara (Siola, z ≈ -327) ke selatan (TP, z ≈ +206)
    const samples = [];
    for (const r of tunjRoads) {
        for (let i = 0; i < r.pts.length - 1; i++) {
            let [ax, az] = r.pts[i];
            let [bx, bz] = r.pts[i + 1];
            // Pastikan arah selalu mengarah ke +Z (selatan menuju Hotel Majapahit/TP)
            if (bz < az) {
                [ax, bx] = [bx, ax];
                [az, bz] = [bz, az];
            }
            const dx = bx - ax;
            const dz = bz - az;
            const len = Math.hypot(dx, dz);
            if (len < 2) continue;
            // Normal kanan (+1 = barat/kiri saat melihat selatan, -1 = timur/kanan)
            const nx = dz / len;
            const nz = -dx / len;
            const yaw = Math.atan2(dx, dz);
            const steps = Math.max(1, Math.floor(len / 8.0));
            for (let s = 0; s < steps; s++) {
                const t = (s + 0.5) / steps;
                samples.push({
                    x: ax + dx * t,
                    z: az + dz * t,
                    nx,
                    nz,
                    yaw,
                });
            }
        }
    }

    // 2. Urutkan strictly berdasarkan Z ascending (utara -> selatan)
    samples.sort((a, b) => a.z - b.z);

    const bins = [];
    const pjuArms = [];

    for (let i = 0; i < samples.length; i++) {
        const sp = samples[i];
        // Tong sampah hijau Surabaya rapi menempel di permukaan trotoar (tidak duplikat dengan kubus/bollard osmWorld)
        if (i % 5 === 0) {
            const side = (i % 10 === 0) ? 1 : -1;
            const bx = sp.x + sp.nx * 8.2 * side;
            const bz = sp.z + sp.nz * 8.2 * side;
            if (isClearOfRoads(bx, bz, 0.3, collisionRoads)) {
                bins.push({ x: bx, z: bz, yaw: sp.yaw });
            }
        }
        // Tiang PJU modern ramping tiap ~32m di tepi trotoar
        if (i % 4 === 2) {
            const side = -1;
            const px = sp.x + sp.nx * 7.6 * side;
            const pz = sp.z + sp.nz * 7.6 * side;
            if (isClearOfRoads(px, pz, 0.2, collisionRoads)) {
                pjuArms.push({ x: px, z: pz, yaw: sp.yaw });
            }
        }
    }

    const dummy = new THREE.Object3D();
    let totalInstances = 0;

    // 1. InstancedMesh: Tong Sampah Hijau Surabaya (grounded di y = 0.04 + 0.41)
    if (bins.length > 0) {
        const geo = new THREE.BoxGeometry(0.44, 0.82, 0.34);
        const mat = new THREE.MeshStandardMaterial({ color: 0x1e8f48, roughness: 0.65 });
        const im = new THREE.InstancedMesh(geo, mat, bins.length);
        im.castShadow = true;
        im.receiveShadow = true;
        bins.forEach((b, i) => {
            dummy.position.set(b.x, 0.45, b.z);
            dummy.rotation.set(0, b.yaw, 0);
            dummy.scale.set(1, 1, 1);
            dummy.updateMatrix();
            im.setMatrixAt(i, dummy.matrix);
        });
        im.instanceMatrix.needsUpdate = true;
        scene.add(im);
        totalInstances += bins.length;
    }

    // 2. InstancedMesh: Tiang PJU Modern Ramping (grounded di y = 0.04)
    if (pjuArms.length > 0) {
        const geo = new THREE.CylinderGeometry(0.07, 0.12, 7.6, 8);
        const mat = new THREE.MeshStandardMaterial({ color: 0x8f9796, roughness: 0.45, metalness: 0.68 });
        const im = new THREE.InstancedMesh(geo, mat, pjuArms.length);
        im.castShadow = true;
        pjuArms.forEach((p, i) => {
            dummy.position.set(p.x, 3.84, p.z);
            dummy.rotation.set(0, p.yaw, 0);
            dummy.scale.set(1, 1, 1);
            dummy.updateMatrix();
            im.setMatrixAt(i, dummy.matrix);
        });
        im.instanceMatrix.needsUpdate = true;
        scene.add(im);
        totalInstances += pjuArms.length;
    }

    // 3. Tempatkan 3 Hero Landmark + Steel Skybridge secara AMAN (di luar badan jalan!)
    if (samples.length > 10) {
        const pickAt = (frac) => samples[Math.min(samples.length - 1, Math.max(0, Math.floor(samples.length * frac)))];

        // Steel Skybridge (~18% koridor dari utara, membentang tegak lurus di atas jalan)
        const sBridge = pickAt(0.18);
        const skybridge = buildSteelSkybridge(17.8);
        skybridge.position.set(sBridge.x, 0, sBridge.z);
        skybridge.rotation.y = sBridge.yaw;
        scene.add(skybridge);

        // Hero #1: Gedung Siola (Art Deco Merah Marun + Kubah Putih) di SISI KIRI dekat persimpangan Siola
        const sRed = pickAt(0.06);
        const redArtDeco = buildRedArtDecoCorner();
        placeHeroSafely(scene, redArtDeco, sRed, 1, 16.5, 10.2, 6.2, collisionRoads, sRed.yaw + Math.PI * 0.32);

        // Hero #2: Gedung Sudut Kolonial Krem Arkade (~46% koridor)
        const sCol = pickAt(0.46);
        const colArcade = buildColonialCreamArcade();
        placeHeroSafely(scene, colArcade, sCol, 1, 17.5, 9.2, 6.2, collisionRoads);

        // Hero #3: Hotel Majapahit (~80% koridor)
        const sMaj = pickAt(0.80);
        const majapahit = buildHotelMajapahitHero();
        placeHeroSafely(scene, majapahit, sMaj, -1, 19.5, 17.2, 7.2, collisionRoads);
    }

    return {
        stats: {
            instances: totalInstances,
            samples: samples.length,
        },
    };
}

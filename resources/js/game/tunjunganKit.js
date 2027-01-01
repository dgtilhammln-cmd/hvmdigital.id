import * as THREE from 'three';

/**
 * Tekstur trotoar kotak-kotak papan catur abu-abu terang & gelap khas Jl. Tunjungan
 * (sesuai analisa keyframe 24 - 82 Jl. Tunjungan dari video referensi Street View).
 */
export function createCheckerboardSidewalkTexture() {
    const c = document.createElement('canvas');
    c.width = 512;
    c.height = 512;
    const ctx = c.getContext('2d');

    // Pola papan catur 8x8 abu-abu muda (#d5d8d4) & abu-abu arang (#5b615f)
    const cells = 8;
    const step = 512 / cells;
    for (let gy = 0; gy < cells; gy++) {
        for (let gx = 0; gx < cells; gx++) {
            const isDark = (gx + gy) % 2 === 1;
            const jitter = ((gx * 13 + gy * 7) % 11) - 5;
            if (isDark) {
                ctx.fillStyle = `rgb(${88 + jitter}, ${94 + jitter}, ${92 + jitter})`;
            } else {
                ctx.fillStyle = `rgb(${210 + jitter}, ${213 + jitter}, ${208 + jitter})`;
            }
            ctx.fillRect(gx * step + 1, gy * step + 1, step - 2, step - 2);

            // Hairline grout & subtle grain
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

    // Fine stucco/plaster grain
    for (let i = 0; i < 4800; i++) {
        const v = 98 + Math.floor(Math.random() * 58);
        ctx.fillStyle = `rgb(${v},${v},${v})`;
        ctx.fillRect(Math.random() * 256, Math.random() * 256, 2, 2);
    }
    // Subtle hairline cracks & weathering streaks
    ctx.strokeStyle = 'rgba(42,42,40,0.32)';
    ctx.lineWidth = 1;
    for (let c = 0; c < 14; c++) {
        let x = Math.random() * 256;
        let y = Math.random() * 256;
        ctx.beginPath();
        ctx.moveTo(x, y);
        for (let s = 0; s < 5; s++) {
            x += (Math.random() - 0.5) * 26;
            y += Math.random() * 20;
            ctx.lineTo(x, y);
        }
        ctx.stroke();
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

function buildRedArtDecoCorner() {
    const g = new THREE.Group();
    const plasterBump = makePlasterPbrMaps();
    const maroon = new THREE.MeshStandardMaterial({ color: 0x8f2d38, bumpMap: plasterBump, bumpScale: 0.06, roughnessMap: plasterBump, roughness: 0.78 });
    const cream = new THREE.MeshStandardMaterial({ color: 0xf1ece2, bumpMap: plasterBump, bumpScale: 0.04, roughness: 0.72 });
    const glass = new THREE.MeshStandardMaterial({ color: 0x1a2832, roughness: 0.16, metalness: 0.72 });

    // Main 3-story maroon body
    const body = new THREE.Mesh(new THREE.BoxGeometry(22, 13.5, 14), maroon);
    body.position.y = 6.75;
    body.castShadow = true;
    body.receiveShadow = true;
    g.add(body);

    // Horizontal cream cornices
    for (const cy of [4.2, 8.8, 13.3]) {
        const band = new THREE.Mesh(new THREE.BoxGeometry(22.5, 0.55, 14.5), cream);
        band.position.y = cy;
        g.add(band);
    }

    // Iconic vertical white Art Deco pilasters
    for (let x = -9; x <= 9; x += 3) {
        const pil = new THREE.Mesh(new THREE.BoxGeometry(0.65, 13.6, 0.45), cream);
        pil.position.set(x, 6.8, 7.1);
        g.add(pil);
    }

    // Recessed dark glass windows
    for (const wy of [6.4, 10.9]) {
        for (let x = -7.5; x <= 7.5; x += 3) {
            const win = new THREE.Mesh(new THREE.BoxGeometry(1.75, 2.3, 0.18), glass);
            win.position.set(x, wy, 7.05);
            g.add(win);
        }
    }

    return g;
}

function buildColonialCreamArcade() {
    const g = new THREE.Group();
    const plasterBump = makePlasterPbrMaps();
    const tileBump = makeTerracottaTileBumpMap();
    const cream = new THREE.MeshStandardMaterial({ color: 0xeae2d2, bumpMap: plasterBump, bumpScale: 0.07, roughnessMap: plasterBump, roughness: 0.84 });
    const darkArch = new THREE.MeshStandardMaterial({ color: 0x222524, roughness: 0.88 });
    const roofMat = new THREE.MeshStandardMaterial({ color: 0xa6482b, bumpMap: tileBump, bumpScale: 0.14, roughness: 0.86 });

    // 2-story colonial body
    const body = new THREE.Mesh(new THREE.BoxGeometry(20, 9.2, 14), cream);
    body.position.y = 4.6;
    body.castShadow = true;
    body.receiveShadow = true;
    g.add(body);

    // Horizontal molding band
    const mid = new THREE.Mesh(new THREE.BoxGeometry(20.5, 0.5, 14.5), cream);
    mid.position.y = 4.7;
    g.add(mid);

    // Arcade arches along both floors
    for (const fy of [2.1, 6.6]) {
        for (let x = -7.5; x <= 7.5; x += 3.0) {
            const recess = new THREE.Mesh(new THREE.BoxGeometry(2.0, 2.8, 0.3), darkArch);
            recess.position.set(x, fy, 7.02);
            g.add(recess);
            const archCap = new THREE.Mesh(new THREE.CylinderGeometry(1.0, 1.0, 0.32, 12, 1, false, 0, Math.PI), darkArch);
            archCap.rotation.z = Math.PI / 2;
            archCap.rotation.y = Math.PI / 2;
            archCap.position.set(x, fy + 1.4, 7.02);
            g.add(archCap);
        }
    }

    // Terracotta pyramidal hip roof
    const roof = new THREE.Mesh(new THREE.ConeGeometry(13.8, 5.4, 4), roofMat);
    roof.rotation.y = Math.PI / 4;
    roof.position.y = 11.8;
    roof.castShadow = true;
    g.add(roof);

    // Small roof dormers
    for (const dx of [-4.2, 4.2]) {
        const dormer = new THREE.Mesh(new THREE.BoxGeometry(1.8, 1.4, 1.6), cream);
        dormer.position.set(dx, 10.6, 5.2);
        g.add(dormer);
    }

    return g;
}

function buildHotelMajapahitHero() {
    const g = new THREE.Group();
    const plasterBump = makePlasterPbrMaps();
    const whiteWall = new THREE.MeshStandardMaterial({ color: 0xf4f2eb, bumpMap: plasterBump, bumpScale: 0.04, roughnessMap: plasterBump, roughness: 0.68 });
    const greenAwning = new THREE.MeshStandardMaterial({ color: 0x16643a, bumpMap: plasterBump, bumpScale: 0.03, roughness: 0.76 });
    const glass = new THREE.MeshStandardMaterial({ color: 0x1d2b32, roughness: 0.14, metalness: 0.68 });
    const hedgeMat = new THREE.MeshStandardMaterial({ color: 0x2e6b2d, roughness: 0.9 });
    const trunkMat = new THREE.MeshStandardMaterial({ color: 0x6b6258, roughness: 0.92 });
    const palmLeafMat = new THREE.MeshStandardMaterial({ color: 0x3b7a32, roughness: 0.85, side: THREE.DoubleSide });

    // Wide crisp white Art Deco main building
    const main = new THREE.Mesh(new THREE.BoxGeometry(36, 9.5, 14), whiteWall);
    main.position.y = 4.75;
    main.castShadow = true;
    main.receiveShadow = true;
    g.add(main);

    // Central elevated lobby block
    const lobby = new THREE.Mesh(new THREE.BoxGeometry(14, 12.2, 15.2), whiteWall);
    lobby.position.y = 6.1;
    lobby.castShadow = true;
    g.add(lobby);

    // Signature dark green ground-floor awning
    const awning = new THREE.Mesh(new THREE.BoxGeometry(36.6, 0.45, 2.8), greenAwning);
    awning.position.set(0, 3.6, 8.0);
    awning.rotation.x = 0.18;
    g.add(awning);

    // Two symmetrical Art Deco white corner spires flanking lobby
    for (const sx of [-7.0, 7.0]) {
        const tower = new THREE.Mesh(new THREE.BoxGeometry(1.7, 15.5, 1.7), whiteWall);
        tower.position.set(sx, 7.75, 7.2);
        g.add(tower);
        const spire = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.16, 4.2, 8), whiteWall);
        spire.position.set(sx, 17.5, 7.2);
        g.add(spire);
    }

    // HOTEL MAJAPAHIT sign
    const sign = new THREE.Mesh(
        new THREE.PlaneGeometry(11.6, 2.1),
        new THREE.MeshBasicMaterial({ map: makeMajapahitSignTexture() })
    );
    sign.position.set(0, 9.3, 7.72);
    g.add(sign);

    // Merah Putih flag on left wing
    const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 7.5, 8), whiteWall);
    pole.position.set(-14.5, 13.0, 6.2);
    g.add(pole);
    const flag = new THREE.Mesh(
        new THREE.PlaneGeometry(2.8, 1.7),
        new THREE.MeshBasicMaterial({ map: makeFlagTexture(), side: THREE.DoubleSide })
    );
    flag.position.set(-13.1, 15.8, 6.2);
    g.add(flag);

    // Upper floor windows
    for (const wx of [-14, -10.5, -4, 0, 4, 10.5, 14]) {
        const win = new THREE.Mesh(new THREE.BoxGeometry(2.1, 2.2, 0.18), glass);
        win.position.set(wx, 6.4, 7.12);
        g.add(win);
    }

    // Low trimmed front hedge
    const hedge = new THREE.Mesh(new THREE.BoxGeometry(34, 1.15, 1.2), hedgeMat);
    hedge.position.set(0, 0.58, 9.2);
    g.add(hedge);

    // 4 Tall Royal Palm Trees in front of Hotel Majapahit
    for (const px of [-9.5, -3.2, 3.2, 9.5]) {
        const h = 13.5 + (Math.abs(px) < 5 ? 2.2 : 0);
        const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.18, 0.34, h, 8), trunkMat);
        trunk.position.set(px, h / 2, 10.6);
        trunk.castShadow = true;
        g.add(trunk);

        for (let f = 0; f < 7; f++) {
            const frond = new THREE.Mesh(new THREE.PlaneGeometry(4.2, 0.9), palmLeafMat);
            const ang = (f / 7) * Math.PI * 2;
            frond.position.set(px + Math.cos(ang) * 1.4, h - 0.1, 10.6 + Math.sin(ang) * 1.4);
            frond.rotation.y = -ang;
            frond.rotation.z = -0.35;
            g.add(frond);
        }
    }

    return g;
}

function buildSteelSkybridge(spanWidth = 17.5) {
    const g = new THREE.Group();
    const steelMat = new THREE.MeshStandardMaterial({ color: 0x262b2c, roughness: 0.55, metalness: 0.65 });
    const blueTarp = new THREE.MeshStandardMaterial({ color: 0x244675, roughness: 0.85 });

    // Overhead dark steel truss deck (clear above trucks/buses at y = 6.9)
    const deck = new THREE.Mesh(new THREE.BoxGeometry(spanWidth, 0.45, 3.4), steelMat);
    deck.position.y = 6.9;
    deck.castShadow = true;
    g.add(deck);

    // Lower blue canopy fascia (matches 10 Jl. Tunjungan frame!)
    const tarp = new THREE.Mesh(new THREE.BoxGeometry(spanWidth * 0.92, 0.9, 3.5), blueTarp);
    tarp.position.y = 6.55;
    g.add(tarp);

    // Upper open steel frame
    const topRail = new THREE.Mesh(new THREE.BoxGeometry(spanWidth, 0.25, 3.4), steelMat);
    topRail.position.y = 9.4;
    g.add(topRail);

    // Vertical truss posts
    for (let x = -spanWidth / 2; x <= spanWidth / 2 + 0.1; x += 2.2) {
        for (const z of [-1.55, 1.55]) {
            const post = new THREE.Mesh(new THREE.BoxGeometry(0.16, 2.5, 0.16), steelMat);
            post.position.set(x, 8.15, z);
            g.add(post);
        }
    }

    // Side support columns cleanly on outer sidewalks
    for (const sx of [-spanWidth / 2, spanWidth / 2]) {
        const col = new THREE.Mesh(new THREE.BoxGeometry(0.45, 6.9, 0.45), steelMat);
        col.position.set(sx, 3.45, 0);
        g.add(col);
    }

    return g;
}

/**
 * Bangun detail prosedural + GPU InstancedMesh untuk koridor Jl. Tunjungan (Siola -> Hotel Majapahit -> TP).
 */
export function buildTunjunganProceduralCorridor(scene, tunjRoads) {
    if (!Array.isArray(tunjRoads) || tunjRoads.length === 0) {
        return { stats: { instances: 0 } };
    }

    // Kumpulkan sampel titik di sepanjang ruas Jl. Tunjungan
    const samples = [];
    let totalLen = 0;
    for (const r of tunjRoads) {
        for (let i = 0; i < r.pts.length - 1; i++) {
            const [ax, az] = r.pts[i];
            const [bx, bz] = r.pts[i + 1];
            const dx = bx - ax;
            const dz = bz - az;
            const len = Math.hypot(dx, dz);
            if (len < 2) continue;
            const nx = -dz / len;
            const nz = dx / len;
            const yaw = Math.atan2(dx, dz);
            const steps = Math.max(1, Math.floor(len / 5.5));
            for (let s = 0; s < steps; s++) {
                const t = (s + 0.5) / steps;
                const dAlong = totalLen + t * len;
                samples.push({
                    x: ax + dx * t,
                    z: az + dz * t,
                    nx,
                    nz,
                    yaw,
                    d: dAlong,
                });
            }
            totalLen += len;
        }
    }

    const cubes = [];
    const bollards = [];
    const hedges = [];
    const bins = [];
    const canopies = [];
    const signboards = [];
    const lampGlobes = [];
    const pjuArms = [];

    for (let i = 0; i < samples.length; i++) {
        const sp = samples[i];
        for (const side of [-1, 1]) {
            const idx = i * 2 + (side > 0 ? 1 : 0);

            // Bollards sepanjang tepi kanstin trotoar (±7.05m dari tengah jalan)
            bollards.push({
                x: sp.x + sp.nx * 7.05 * side,
                z: sp.z + sp.nz * 7.05 * side,
                yaw: sp.yaw,
            });

            // Kubus duduk beton abu-abu terang tiap ~11m (ikonik di Jl. Tunjungan!)
            if (i % 2 === 0) {
                cubes.push({
                    x: sp.x + sp.nx * 7.9 * side,
                    z: sp.z + sp.nz * 7.9 * side,
                    yaw: sp.yaw,
                });
            }

            // Pagar semak hijau rendah (hedge) di sisi dalam trotoar kafe
            if (i % 2 === 1 && idx % 3 !== 0) {
                hedges.push({
                    x: sp.x + sp.nx * 9.35 * side,
                    z: sp.z + sp.nz * 9.35 * side,
                    yaw: sp.yaw,
                    len: 3.8 + (idx % 3) * 0.6,
                });
            }

            // Tong sampah hijau Surabaya tiap ~44m
            if (i % 8 === 0 && side === 1) {
                bins.push({
                    x: sp.x + sp.nx * 8.4 * side,
                    z: sp.z + sp.nz * 8.4 * side,
                    yaw: sp.yaw,
                });
            }

            // Kanopi ruko prosedural (arkade kaca modern / heritage awning) di depan fasad bangunan
            if (i % 2 === 0) {
                canopies.push({
                    x: sp.x + sp.nx * 10.6 * side,
                    z: sp.z + sp.nz * 10.6 * side,
                    yaw: sp.yaw,
                    side,
                    colorIdx: idx % 4,
                });
            }

            // Papan nama toko kecil prosedural (neon accent)
            if (i % 3 === 0) {
                signboards.push({
                    x: sp.x + sp.nx * 10.1 * side,
                    z: sp.z + sp.nz * 10.1 * side,
                    yaw: sp.yaw + (side > 0 ? -Math.PI / 2 : Math.PI / 2),
                    colorIdx: idx % 4,
                });
            }

            // Bola lampu antik hangat (emissive untuk bloom halus malam/senja!)
            if (i % 3 === 1) {
                lampGlobes.push({
                    x: sp.x + sp.nx * 7.5 * side,
                    z: sp.z + sp.nz * 7.5 * side,
                });
            }

            // Tiang PJU melengkung abu-abu modern tiap ~33m
            if (i % 6 === 2 && side === -1) {
                pjuArms.push({
                    x: sp.x + sp.nx * 7.35 * side,
                    z: sp.z + sp.nz * 7.35 * side,
                    yaw: sp.yaw + (side > 0 ? Math.PI : 0),
                });
            }
        }
    }

    const dummy = new THREE.Object3D();
    let totalInstances = 0;

    // 1. InstancedMesh: Kubus Duduk Beton
    if (cubes.length > 0) {
        const geo = new THREE.BoxGeometry(0.68, 0.52, 0.68);
        const mat = new THREE.MeshStandardMaterial({ color: 0xd4d7d2, roughness: 0.88 });
        const im = new THREE.InstancedMesh(geo, mat, cubes.length);
        im.castShadow = true;
        im.receiveShadow = true;
        cubes.forEach((c, i) => {
            dummy.position.set(c.x, 0.42, c.z);
            dummy.rotation.set(0, c.yaw, 0);
            dummy.scale.set(1, 1, 1);
            dummy.updateMatrix();
            im.setMatrixAt(i, dummy.matrix);
        });
        im.instanceMatrix.needsUpdate = true;
        scene.add(im);
        totalInstances += cubes.length;
    }

    // 2. InstancedMesh: Bollard Hitam Tepi Trotoar
    if (bollards.length > 0) {
        const geo = new THREE.CylinderGeometry(0.08, 0.11, 0.72, 8);
        const mat = new THREE.MeshStandardMaterial({ color: 0x222625, roughness: 0.5, metalness: 0.65 });
        const im = new THREE.InstancedMesh(geo, mat, bollards.length);
        bollards.forEach((b, i) => {
            dummy.position.set(b.x, 0.52, b.z);
            dummy.rotation.set(0, b.yaw, 0);
            dummy.scale.set(1, 1, 1);
            dummy.updateMatrix();
            im.setMatrixAt(i, dummy.matrix);
        });
        im.instanceMatrix.needsUpdate = true;
        scene.add(im);
        totalInstances += bollards.length;
    }

    // 3. InstancedMesh: Pagar Semak Hijau (Cafe Hedges)
    if (hedges.length > 0) {
        const geo = new THREE.BoxGeometry(0.75, 0.85, 1.0);
        const mat = new THREE.MeshStandardMaterial({ color: 0x316d2f, roughness: 0.92 });
        const im = new THREE.InstancedMesh(geo, mat, hedges.length);
        im.receiveShadow = true;
        hedges.forEach((h, i) => {
            dummy.position.set(h.x, 0.58, h.z);
            dummy.rotation.set(0, h.yaw, 0);
            dummy.scale.set(1, 1, h.len);
            dummy.updateMatrix();
            im.setMatrixAt(i, dummy.matrix);
        });
        im.instanceMatrix.needsUpdate = true;
        scene.add(im);
        totalInstances += hedges.length;
    }

    // 4. InstancedMesh: Tong Sampah Hijau Surabaya
    if (bins.length > 0) {
        const geo = new THREE.BoxGeometry(0.45, 0.82, 0.36);
        const mat = new THREE.MeshStandardMaterial({ color: 0x1e8f48, roughness: 0.6 });
        const im = new THREE.InstancedMesh(geo, mat, bins.length);
        bins.forEach((b, i) => {
            dummy.position.set(b.x, 0.58, b.z);
            dummy.rotation.set(0, b.yaw, 0);
            dummy.scale.set(1, 1, 1);
            dummy.updateMatrix();
            im.setMatrixAt(i, dummy.matrix);
        });
        im.instanceMatrix.needsUpdate = true;
        scene.add(im);
        totalInstances += bins.length;
    }

    // 5. InstancedMesh: Kanopi Ruko Prosedural (4 variasi warna asli koridor)
    if (canopies.length > 0) {
        const geo = new THREE.BoxGeometry(2.4, 0.22, 6.2);
        const mat = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.65, metalness: 0.25 });
        const im = new THREE.InstancedMesh(geo, mat, canopies.length);
        const palette = [
            new THREE.Color(0x28302e), // besi gelap arkade
            new THREE.Color(0x1f623c), // hijau tua heritage
            new THREE.Color(0xebe4d7), // krem klasik
            new THREE.Color(0xd29c24), // aksen kios kuning
        ];
        canopies.forEach((cp, i) => {
            dummy.position.set(cp.x, 3.65, cp.z);
            dummy.rotation.set(0, cp.yaw, 0);
            dummy.scale.set(1, 1, 1);
            dummy.updateMatrix();
            im.setMatrixAt(i, dummy.matrix);
            im.setColorAt(i, palette[cp.colorIdx]);
        });
        im.instanceMatrix.needsUpdate = true;
        if (im.instanceColor) im.instanceColor.needsUpdate = true;
        scene.add(im);
        totalInstances += canopies.length;
    }

    // 6. InstancedMesh: Signboard Toko Prosedural
    if (signboards.length > 0) {
        const geo = new THREE.BoxGeometry(1.1, 0.65, 0.14);
        const mat = new THREE.MeshStandardMaterial({
            color: 0xffffff,
            emissive: 0xffe3a3,
            emissiveIntensity: 0.35,
            roughness: 0.4,
        });
        const im = new THREE.InstancedMesh(geo, mat, signboards.length);
        const sPalette = [
            new THREE.Color(0xfff4d4),
            new THREE.Color(0xffc966),
            new THREE.Color(0xe63946),
            new THREE.Color(0x2a9d8f),
        ];
        signboards.forEach((sg, i) => {
            dummy.position.set(sg.x, 4.35, sg.z);
            dummy.rotation.set(0, sg.yaw, 0);
            dummy.scale.set(1, 1, 1);
            dummy.updateMatrix();
            im.setMatrixAt(i, dummy.matrix);
            im.setColorAt(i, sPalette[sg.colorIdx]);
        });
        im.instanceMatrix.needsUpdate = true;
        if (im.instanceColor) im.instanceColor.needsUpdate = true;
        scene.add(im);
        totalInstances += signboards.length;
    }

    // 7. InstancedMesh: Kepala Lampu Jalan Hangat
    if (lampGlobes.length > 0) {
        const geo = new THREE.SphereGeometry(0.22, 8, 8);
        const mat = new THREE.MeshStandardMaterial({
            color: 0xfff3c4,
            emissive: 0xffd27a,
            emissiveIntensity: 1.4,
            roughness: 0.2,
        });
        const im = new THREE.InstancedMesh(geo, mat, lampGlobes.length);
        lampGlobes.forEach((lg, i) => {
            dummy.position.set(lg.x, 4.85, lg.z);
            dummy.rotation.set(0, 0, 0);
            dummy.scale.set(1, 1, 1);
            dummy.updateMatrix();
            im.setMatrixAt(i, dummy.matrix);
        });
        im.instanceMatrix.needsUpdate = true;
        scene.add(im);
        totalInstances += lampGlobes.length;
    }

    // 8. InstancedMesh: Tiang PJU Modern Melengkung
    if (pjuArms.length > 0) {
        const geo = new THREE.CylinderGeometry(0.08, 0.13, 8.2, 8);
        const mat = new THREE.MeshStandardMaterial({ color: 0xaab0ad, roughness: 0.4, metalness: 0.72 });
        const im = new THREE.InstancedMesh(geo, mat, pjuArms.length);
        pjuArms.forEach((p, i) => {
            dummy.position.set(p.x, 4.1, p.z);
            dummy.rotation.set(0, p.yaw, 0);
            dummy.scale.set(1, 1, 1);
            dummy.updateMatrix();
            im.setMatrixAt(i, dummy.matrix);
        });
        im.instanceMatrix.needsUpdate = true;
        scene.add(im);
        totalInstances += pjuArms.length;
    }

    // 9. Tempatkan 3 Hero Landmark + Steel Skybridge mengikuti sampel jalur nyata Jl. Tunjungan!
    if (samples.length > 10) {
        const pickAt = (frac) => samples[Math.min(samples.length - 1, Math.max(0, Math.floor(samples.length * frac)))];

        // Steel Skybridge (sekitar 10 Jl. Tunjungan / 16% koridor dari utara)
        const sBridge = pickAt(0.16);
        const skybridge = buildSteelSkybridge(17.5);
        skybridge.position.set(sBridge.x, 0, sBridge.z);
        skybridge.rotation.y = sBridge.yaw;
        scene.add(skybridge);

        // Hero #1: Gedung Sudut Art Deco Merah Marun (sekitar 2 Jl. Tunjungan / 6%)
        const sRed = pickAt(0.06);
        const redArtDeco = buildRedArtDecoCorner();
        redArtDeco.position.set(sRed.x + sRed.nx * 19.5, 0, sRed.z + sRed.nz * 19.5);
        redArtDeco.rotation.y = sRed.yaw + Math.PI / 2;
        scene.add(redArtDeco);

        // Hero #2: Gedung Sudut Kolonial Krem Arkade (sekitar 33 Jl. Tunjungan / 48%)
        const sCol = pickAt(0.48);
        const colArcade = buildColonialCreamArcade();
        colArcade.position.set(sCol.x + sCol.nx * 20.5, 0, sCol.z + sCol.nz * 20.5);
        colArcade.rotation.y = sCol.yaw + Math.PI / 2;
        scene.add(colArcade);

        // Hero #3: Hotel Majapahit (sekitar 82 Jl. Tunjungan / 82%)
        const sMaj = pickAt(0.82);
        const majapahit = buildHotelMajapahitHero();
        majapahit.position.set(sMaj.x - sMaj.nx * 23.0, 0, sMaj.z - sMaj.nz * 23.0);
        majapahit.rotation.y = sMaj.yaw - Math.PI / 2;
        scene.add(majapahit);
    }

    return {
        stats: {
            instances: totalInstances,
            samples: samples.length,
        },
    };
}

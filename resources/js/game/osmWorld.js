import * as THREE from 'three';
import { mergeGeometries } from 'three/examples/jsm/utils/BufferGeometryUtils.js';
import { createCheckerboardSidewalkTexture, buildTunjunganProceduralCorridor } from './tunjunganKit.js';

export const TELEPORT_POINTS = {
    tunjungan: { label: 'Jl. Tunjungan', x: 131.2, z: -76.0, yaw: -2.678 },
    siola: { label: 'Siola', x: -0.6, z: -326.9, yaw: -2.761 },
    bgj: { label: 'BG Junction', x: -337.4, z: -444.1, yaw: -0.019 },
    marriott: { label: 'JW Marriott', x: -234.9, z: 11.5, yaw: 1.137 },
    tp: { label: 'Tunjungan Plaza', x: 279.1, z: 206.1, yaw: 2.205 },
};

// LRT elevated corridor matching uploaded "Jalur LRT Surabaya (Fase 2)" map
// Keeps Jl. Tunjungan Heritage completely free of pillars!
export const LRT_WAYPOINTS = [
    new THREE.Vector3(35, 8.6, -540),   // Utara (Tugu Pahlawan / Perak)
    new THREE.Vector3(32, 8.6, -345),   // Stasiun Siola
    new THREE.Vector3(-140, 8.6, -365),
    new THREE.Vector3(-348, 8.6, -395), // Stasiun BG Junction Mall
    new THREE.Vector3(-315, 8.6, -150),
    new THREE.Vector3(-255, 8.6, 85),   // Stasiun JW Marriott
    new THREE.Vector3(-165, 8.6, 200),
    new THREE.Vector3(120, 8.6, 300),
    new THREE.Vector3(295, 8.6, 360),   // Stasiun Tunjungan Plaza (Embong Malang)
    new THREE.Vector3(320, 8.6, 560),   // Selatan (Gubeng / Wonokromo)
];

const LANDMARK_HEIGHT_OVERRIDES = {
    'jw marriott': 92,
    'bg junction': 28,
    'tunjungan hotel': 42,
    'inna simpang': 34,
    'doubletree': 38,
    'gedung siola': 14,
    'pasar tunjungan': 14,
    'bekizaar': 34,
};

const CHUNK_SIZE = 140; // meters per spatial chunk

function createAsphaltTextures() {
    // 1. Color/albedo seamless asphalt with crisp curbs & dashed feel
    const c = document.createElement('canvas');
    c.width = 512;
    c.height = 512;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#363d3b';
    ctx.fillRect(0, 0, 512, 512);

    // Fine aggregate grain
    const img = ctx.getImageData(0, 0, 512, 512);
    const d = img.data;
    for (let i = 0; i < d.length; i += 4) {
        const n = (Math.random() - 0.5) * 34;
        d[i] = Math.max(0, Math.min(255, 56 + n));
        d[i + 1] = Math.max(0, Math.min(255, 62 + n));
        d[i + 2] = Math.max(0, Math.min(255, 61 + n));
    }
    ctx.putImageData(img, 0, 0);

    // Tire wear tracks
    const gradL = ctx.createLinearGradient(90, 0, 170, 0);
    gradL.addColorStop(0, 'rgba(0,0,0,0)');
    gradL.addColorStop(0.5, 'rgba(18,22,21,0.42)');
    gradL.addColorStop(1, 'rgba(0,0,0,0)');
    ctx.fillStyle = gradL;
    ctx.fillRect(90, 0, 80, 512);

    const gradR = ctx.createLinearGradient(340, 0, 420, 0);
    gradR.addColorStop(0, 'rgba(0,0,0,0)');
    gradR.addColorStop(0.5, 'rgba(18,22,21,0.42)');
    gradR.addColorStop(1, 'rgba(0,0,0,0)');
    ctx.fillStyle = gradR;
    ctx.fillRect(340, 0, 80, 512);

    // Crisp side edge lines + dashed center lane mark
    ctx.fillStyle = 'rgba(245, 248, 246, 0.78)';
    ctx.fillRect(14, 0, 10, 512);
    ctx.fillRect(488, 0, 10, 512);
    for (let y = 20; y < 512; y += 128) {
        ctx.fillRect(250, y, 12, 72);
    }

    const colorTex = new THREE.CanvasTexture(c);
    colorTex.wrapS = THREE.RepeatWrapping;
    colorTex.wrapT = THREE.RepeatWrapping;
    colorTex.colorSpace = THREE.SRGBColorSpace;
    colorTex.anisotropy = 4;

    // 2. Smooth low-glare wet roughness map (no harsh circular/square patches!)
    const r = document.createElement('canvas');
    r.width = 512;
    r.height = 512;
    const rctx = r.getContext('2d');
    rctx.fillStyle = '#c4c4c4';
    rctx.fillRect(0, 0, 512, 512);
    for (let i = 0; i < 16; i++) {
        const px = Math.random() * 512;
        const py = Math.random() * 512;
        const rx = 50 + Math.random() * 90;
        const ry = 80 + Math.random() * 140;
        rctx.save();
        rctx.translate(px, py);
        rctx.scale(1, ry / rx);
        const rg = rctx.createRadialGradient(0, 0, 4, 0, 0, rx);
        rg.addColorStop(0, 'rgba(92,92,92,0.45)');
        rg.addColorStop(0.6, 'rgba(138,138,138,0.28)');
        rg.addColorStop(1, 'rgba(196,196,196,0)');
        rctx.fillStyle = rg;
        rctx.beginPath();
        rctx.arc(0, 0, rx, 0, Math.PI * 2);
        rctx.fill();
        rctx.restore();
    }
    const roughTex = new THREE.CanvasTexture(r);
    roughTex.wrapS = THREE.RepeatWrapping;
    roughTex.wrapT = THREE.RepeatWrapping;

    return { colorTex, roughTex };
}

function createSidewalkPavingTexture() {
    const c = document.createElement('canvas');
    c.width = 512; c.height = 512;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#8b8e89';
    ctx.fillRect(0, 0, 512, 512);
    // Realistic interlocking paving blocks
    const bh = 32, bw = 48;
    for (let y = 0; y < 512; y += bh) {
        const off = ((y / bh) % 2) * (bw / 2);
        for (let x = -bw; x < 512 + bw; x += bw) {
            const shade = 126 + Math.floor(Math.random() * 34);
            ctx.fillStyle = `rgb(${shade + 4},${shade + 2},${shade - 2})`;
            ctx.fillRect(x + off + 2, y + 2, bw - 4, bh - 4);
        }
    }
    // Iconic yellow tactile guiding block strip along the sidewalk!
    ctx.fillStyle = '#d4a017';
    ctx.fillRect(42, 0, 34, 512);
    ctx.fillRect(436, 0, 34, 512);
    ctx.fillStyle = '#b4820a';
    for (let y = 4; y < 512; y += 16) {
        ctx.fillRect(46, y, 26, 4);
        ctx.fillRect(440, y, 26, 4);
    }
    const tex = new THREE.CanvasTexture(c);
    tex.wrapS = THREE.RepeatWrapping;
    tex.wrapT = THREE.RepeatWrapping;
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = 4;
    return tex;
}

function createBuildingFacadeTextures() {
    // Rich Surabaya heritage + cafe storefront + modern glass facade atlas (4 rows: ground shopfront + 3 upper floors!)
    const c = document.createElement('canvas');
    c.width = 512;
    c.height = 512;
    const ctx = c.getContext('2d');

    const ec = document.createElement('canvas');
    ec.width = 512;
    ec.height = 512;
    const ectx = ec.getContext('2d');

    // Warm cream colonial stucco base
    ctx.fillStyle = '#ddd4c5';
    ctx.fillRect(0, 0, 512, 512);
    ectx.fillStyle = '#000000';
    ectx.fillRect(0, 0, 512, 512);

    // Subtle vertical stucco grain
    for (let i = 0; i < 160; i++) {
        ctx.fillStyle = i % 2 === 0 ? 'rgba(90,72,56,0.035)' : 'rgba(255,250,240,0.04)';
        ctx.fillRect(Math.random() * 512, Math.random() * 512, 18 + Math.random() * 44, 6 + Math.random() * 14);
    }

    const rows = 4;
    const cols = 4;
    const cellW = 512 / cols;
    const cellH = 512 / rows;

    for (let r = 0; r < rows; r++) {
        // Architectural cornice / molding band
        ctx.fillStyle = r === 3 ? '#b56e4d' : '#c2b6a4';
        ctx.fillRect(0, r * cellH, 512, 12);
        ctx.fillStyle = 'rgba(0,0,0,0.14)';
        ctx.fillRect(0, r * cellH + 12, 512, 3);

        for (let col = 0; col < cols; col++) {
            const x = col * cellW + 18;
            const y = r * cellH + 22;
            const w = cellW - 36;
            const h = cellH - 36;

            if (r === 3) {
                // Ground floor: warm lit cafe / shopfront glass with dark iron awning
                ctx.fillStyle = '#1f2937';
                ctx.fillRect(x - 6, y - 10, w + 12, 14);
                const sg = ctx.createLinearGradient(x, y, x, y + h);
                sg.addColorStop(0, '#5a6b73');
                sg.addColorStop(0.55, '#9d8263');
                sg.addColorStop(1, '#3b2f26');
                ctx.fillStyle = sg;
                ctx.fillRect(x, y + 4, w, h + 10);
                // Warm interior glow
                ectx.fillStyle = col % 2 === 0 ? '#ffc97d' : '#ffe3ad';
                ectx.fillRect(x + 4, y + 8, w - 8, h + 2);
                // Shopfront mullions
                ctx.fillStyle = '#262b2d';
                ctx.fillRect(x + w / 2 - 2, y + 4, 4, h + 10);
                continue;
            }

            // Upper floors: arched/framed colonial windows with dark shutters
            ctx.fillStyle = '#b9ab97';
            ctx.fillRect(x - 6, y - 5, w + 12, h + 10);
            ctx.fillStyle = '#2e3836';
            ctx.fillRect(x - 2, y - 2, w + 4, h + 4);
            const grad = ctx.createLinearGradient(x, y, x, y + h);
            grad.addColorStop(0, '#46616e');
            grad.addColorStop(1, '#1e2c33');
            ctx.fillStyle = grad;
            ctx.fillRect(x, y, w, h);

            // Colonial cross muntins
            ctx.fillStyle = '#d1c7b8';
            ctx.fillRect(x + w / 2 - 2, y, 4, h);
            ctx.fillRect(x, y + h * 0.52 - 2, w, 4);

            // Realistic lit window distribution for bloom!
            const seed = (r * 7 + col * 11 + 2) % 10;
            if (seed < 5) {
                ectx.fillStyle = seed < 2 ? '#ffca78' : seed === 2 ? '#ffe6b0' : '#8edbff';
                ectx.fillRect(x + 2, y + 2, w - 4, h - 4);
            }
        }
    }

    const map = new THREE.CanvasTexture(c);
    map.wrapS = THREE.RepeatWrapping;
    map.wrapT = THREE.RepeatWrapping;
    map.colorSpace = THREE.SRGBColorSpace;
    map.anisotropy = 4;

    const emissiveMap = new THREE.CanvasTexture(ec);
    emissiveMap.wrapS = THREE.RepeatWrapping;
    emissiveMap.wrapT = THREE.RepeatWrapping;
    emissiveMap.colorSpace = THREE.SRGBColorSpace;

    return { map, emissiveMap };
}

function createLampPoolTexture() {
    const c = document.createElement('canvas');
    c.width = 128;
    c.height = 128;
    const ctx = c.getContext('2d');
    const g = ctx.createRadialGradient(64, 64, 4, 64, 64, 62);
    g.addColorStop(0, 'rgba(255, 204, 118, 0.8)');
    g.addColorStop(0.38, 'rgba(255, 168, 72, 0.34)');
    g.addColorStop(1, 'rgba(255, 140, 40, 0)');
    ctx.fillStyle = g;
    ctx.fillRect(0, 0, 128, 128);
    const tex = new THREE.CanvasTexture(c);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

function createGroundTexture() {
    const c = document.createElement('canvas');
    c.width = 256;
    c.height = 256;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#9ea9a2';
    ctx.fillRect(0, 0, 256, 256);
    ctx.strokeStyle = 'rgba(55, 68, 62, 0.22)';
    ctx.lineWidth = 1.5;
    for (let i = 0; i <= 256; i += 32) {
        ctx.beginPath(); ctx.moveTo(i, 0); ctx.lineTo(i, 256); ctx.stroke();
        ctx.beginPath(); ctx.moveTo(0, i); ctx.lineTo(256, i); ctx.stroke();
    }
    const tex = new THREE.CanvasTexture(c);
    tex.wrapS = THREE.RepeatWrapping;
    tex.wrapT = THREE.RepeatWrapping;
    tex.repeat.set(110, 110);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

function makeRoadRibbon(pts, width, y, withUv = true) {
    const positions = [];
    const normals = [];
    const uvs = [];
    const indices = [];
    let vertOffset = 0;
    let dist = 0;

    for (let i = 0; i < pts.length - 1; i++) {
        const ax = pts[i][0], az = pts[i][1];
        const bx = pts[i + 1][0], bz = pts[i + 1][1];
        const dx = bx - ax, dz = bz - az;
        const len = Math.hypot(dx, dz);
        if (len < 0.2) continue;
        const nx = (-dz / len) * (width * 0.5);
        const nz = (dx / len) * (width * 0.5);

        positions.push(
            ax + nx, y, az + nz,
            ax - nx, y, az - nz,
            bx + nx, y, bz + nz,
            bx - nx, y, bz - nz
        );
        for (let k = 0; k < 4; k++) normals.push(0, 1, 0);
        if (withUv) {
            const v0 = dist / 22;
            const v1 = (dist + len) / 22;
            uvs.push(0, v0, 1, v0, 0, v1, 1, v1);
        }
        // CCW upward-facing (+Y) winding so FrontSide is NEVER culled from above!
        indices.push(
            vertOffset, vertOffset + 2, vertOffset + 1,
            vertOffset + 1, vertOffset + 2, vertOffset + 3
        );
        vertOffset += 4;
        dist += len;
    }

    if (positions.length === 0) return null;
    const g = new THREE.BufferGeometry();
    g.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    g.setAttribute('normal', new THREE.Float32BufferAttribute(normals, 3));
    if (withUv) g.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    g.setIndex(indices);
    return g;
}

function makeBuildingGeometry(pts, height, isLandmark) {
    if (pts.length < 3) return null;
    const shape = new THREE.Shape();
    shape.moveTo(pts[0][0], -pts[0][1]);
    for (let i = 1; i < pts.length; i++) {
        shape.lineTo(pts[i][0], -pts[i][1]);
    }
    shape.closePath();

    let geo;
    try {
        geo = new THREE.ExtrudeGeometry(shape, {
            depth: height,
            bevelEnabled: false,
            curveSegments: 1,
        });
    } catch {
        return null;
    }

    geo.rotateX(-Math.PI / 2);
    const nonIdx = geo.index ? geo.toNonIndexed() : geo;
    nonIdx.computeVertexNormals();

    // Box-projected wall UVs so EVERY building displays real facade windows & floors!
    const pos = nonIdx.attributes.position;
    const norm = nonIdx.attributes.normal;
    const uvs = new Float32Array(pos.count * 2);
    const colors = new Float32Array(pos.count * 3);
    const c = new THREE.Color();
    const baseHuePaletteLow = [
        0xefe6d4, // heritage cream
        0xe3d5be, // colonial ivory
        0xb05a46, // terracotta brick
        0x8e343e, // Art Deco maroon
        0xcfa452, // warm mustard ochre
        0x7d9882, // faded sage green
        0xd7a88e, // dusty peach plaster
        0xf3f1eb, // crisp white stucco
        0xcbd1cf, // light concrete gray
        0xb8aba0, // warm taupe
        0x5f7d6e, // heritage dark teal-green
        0xc97b52, // burnt sienna ruko
    ];
    const baseHuePaletteTall = [
        0x6b8291, // slate glass tower
        0xaeb7ba, // brushed concrete
        0x88a2b2, // silver-blue glass
        0x596268, // charcoal steel
        0xd4cec2, // warm beige tower
        0x5c7e76, // emerald tinted glass
    ];
    const roofPaletteLow = [0x9e472f, 0x8c3c28, 0x6c7270, 0x5c5b57, 0x7b756c, 0x525856];
    const roofPaletteTall = [0x4c5457, 0x5d6568, 0x6a6e6c];

    // Deterministic per-building hash from footprint origin
    const seedX = Math.round(pts[0][0] * 10);
    const seedZ = Math.round(pts[0][1] * 10);
    const hash = Math.abs(Math.imul(seedX, 73856093) ^ Math.imul(seedZ, 19349663));

    const baseHue = isLandmark
        ? [0xf0ede4, 0xd4e2da, 0x9ab0bd][hash % 3]
        : height > 16
            ? baseHuePaletteTall[hash % baseHuePaletteTall.length]
            : baseHuePaletteLow[hash % baseHuePaletteLow.length];
    const roofHue = isLandmark
        ? 0x456b5e
        : height > 16
            ? roofPaletteTall[hash % roofPaletteTall.length]
            : roofPaletteLow[(hash >> 3) % roofPaletteLow.length];
    const uvOffsetX = ((hash % 10) * 0.17);
    const tileScale = 11 + (hash % 5); // vary window scale slightly between neighbors

    for (let i = 0; i < pos.count; i++) {
        const x = pos.getX(i);
        const y = pos.getY(i);
        const z = pos.getZ(i);
        const ny = Math.abs(norm.getY(i));
        const nx = Math.abs(norm.getX(i));

        if (ny > 0.7) {
            // Roof
            uvs[i * 2] = 0.01;
            uvs[i * 2 + 1] = 0.01;
            c.setHex(roofHue);
        } else {
            // Side wall tiled cleanly with per-building offset
            uvs[i * 2] = (nx > 0.5 ? z : x) / tileScale + uvOffsetX;
            uvs[i * 2 + 1] = y / 13.5;
            // Stronger bottom AO / sidewalk grime gradient
            const ao = 0.66 + 0.34 * Math.min(1, y / Math.max(height, 1));
            c.setHex(baseHue).multiplyScalar(ao);
        }
        colors[i * 3] = c.r;
        colors[i * 3 + 1] = c.g;
        colors[i * 3 + 2] = c.b;
    }
    nonIdx.setAttribute('uv', new THREE.BufferAttribute(uvs, 2));
    nonIdx.setAttribute('color', new THREE.BufferAttribute(colors, 3));
    return nonIdx;
}

export async function buildOsmWorld(scene, gltfLoader, onProgress) {
    onProgress?.(18, 'Memuat peta nyata OpenStreetMap Jl. Tunjungan...');
    const res = await fetch('/game/data/tunjungan-osm.json');
    const osm = await res.json();

    const worldGroup = new THREE.Group();
    scene.add(worldGroup);

    // 1. Ground plane
    const groundGeo = new THREE.PlaneGeometry(2400, 2400);
    groundGeo.rotateX(-Math.PI / 2);
    const groundTex = createGroundTexture();
    const groundMat = new THREE.MeshStandardMaterial({
        map: groundTex,
        color: 0xc9d2cc,
        roughness: 0.94,
        metalness: 0.0,
    });
    const ground = new THREE.Mesh(groundGeo, groundMat);
    ground.receiveShadow = true;
    worldGroup.add(ground);

    // 2. Real photo asphalt texture + bumpMap + roughness map for night lamp reflections
    onProgress?.(32, 'Memasang tekstur aspal nyata & 100 ruas jalan...');
    const { roughTex: asphaltRough } = createAsphaltTextures();
    const asphaltTex = new THREE.TextureLoader().load('/game/props/aspal.webp');
    asphaltTex.wrapS = THREE.RepeatWrapping;
    asphaltTex.wrapT = THREE.RepeatWrapping;
    asphaltTex.colorSpace = THREE.SRGBColorSpace;
    asphaltTex.anisotropy = 4;

    const mainRoadGeos = [];
    const subRoadGeos = [];
    const curbGeos = [];
    const lineGeos = [];

    const mainNames = [
        'Jalan Tunjungan', 'Jalan Embong Malang', 'Jalan Blauran',
        'Jalan Praban', 'Jalan Jenderal Basuki Rachmat', 'Jalan Bubutan',
        'Jalan Genteng Kali', 'Jalan Kedungdoro',
    ];

    for (const r of osm.roads) {
        const isMain = mainNames.includes(r.name) || r.type === 'primary' || r.type === 'trunk';
        const isSubMain = r.type === 'secondary' || r.type === 'tertiary';
        const w = r.name === 'Jalan Tunjungan' ? 14 : isMain ? 16 : isSubMain ? 11.5 : 8.0;
        const g = makeRoadRibbon(r.pts, w, isMain ? 0.09 : isSubMain ? 0.075 : 0.06, true);
        if (!g) continue;
        if (isMain || isSubMain) {
            mainRoadGeos.push(g);
            // Raised black-white checkerboard sidewalk slightly below asphalt overlap margin
            const curb = makeRoadRibbon(r.pts, w + 5.2, 0.045, true);
            if (curb) curbGeos.push(curb);
            // Crisp painted center line above photo asphalt
            const center = makeRoadRibbon(r.pts, 0.24, 0.112, false);
            if (center) lineGeos.push(center);
        } else {
            subRoadGeos.push(g);
        }
    }

    const mainRoadMat = new THREE.MeshStandardMaterial({
        map: asphaltTex,
        bumpMap: asphaltTex,
        bumpScale: 0.022, // smooth non-glaring wet asphalt!
        roughnessMap: asphaltRough,
        color: 0xbac0c2,
        roughness: 0.68,
        metalness: 0.12,
        side: THREE.DoubleSide,
    });
    const subRoadMat = new THREE.MeshStandardMaterial({
        map: asphaltTex,
        bumpMap: asphaltTex,
        bumpScale: 0.015,
        color: 0xadb4b6,
        roughness: 0.85,
        metalness: 0.04,
        side: THREE.DoubleSide,
    });

    if (curbGeos.length) {
        const pavingTex = createCheckerboardSidewalkTexture();
        const curbMesh = new THREE.Mesh(
            mergeGeometries(curbGeos, false),
            new THREE.MeshStandardMaterial({ map: pavingTex, color: 0xf0ece6, roughness: 0.86, side: THREE.DoubleSide })
        );
        curbMesh.receiveShadow = true;
        worldGroup.add(curbMesh);
    }
    if (mainRoadGeos.length) {
        const mainRoadMesh = new THREE.Mesh(mergeGeometries(mainRoadGeos, false), mainRoadMat);
        mainRoadMesh.receiveShadow = true;
        worldGroup.add(mainRoadMesh);
    }
    if (subRoadGeos.length) {
        const subRoadMesh = new THREE.Mesh(mergeGeometries(subRoadGeos, false), subRoadMat);
        subRoadMesh.receiveShadow = true;
        worldGroup.add(subRoadMesh);
    }
    if (lineGeos.length) {
        const linesMesh = new THREE.Mesh(
            mergeGeometries(lineGeos, false),
            new THREE.MeshBasicMaterial({ color: 0xf8fafc, transparent: true, opacity: 0.85, side: THREE.DoubleSide })
        );
        worldGroup.add(linesMesh);
    }

    // 3. Spatial Chunked Textured Buildings + Fast AABB Collision Grid!
    onProgress?.(52, 'Menyusun 3.706 bangunan bertekstur, jendela & collider...');
    const { map: facadeMap, emissiveMap: facadeEmissive } = createBuildingFacadeTextures();
    const chunkBuckets = new Map();
    const colliderBuckets = new Map();

    for (const b of osm.buildings) {
        let cx = 0, cz = 0;
        let minX = 1e9, maxX = -1e9, minZ = 1e9, maxZ = -1e9;
        for (const p of b.pts) {
            cx += p[0]; cz += p[1];
            if (p[0] < minX) minX = p[0];
            if (p[0] > maxX) maxX = p[0];
            if (p[1] < minZ) minZ = p[1];
            if (p[1] > maxZ) maxZ = p[1];
        }
        cx /= b.pts.length;
        cz /= b.pts.length;
        const gx = Math.floor(cx / CHUNK_SIZE);
        const gz = Math.floor(cz / CHUNK_SIZE);
        const key = `${gx},${gz}`;

        // Tight AABB collider (0.35m inset) so vehicles NEVER poke inside walls!
        const pad = 0.35;
        if ((maxX - minX) > pad * 2.5 && (maxZ - minZ) > pad * 2.5) {
            if (!colliderBuckets.has(key)) colliderBuckets.set(key, []);
            colliderBuckets.get(key).push({
                minX: minX + pad,
                maxX: maxX - pad,
                minZ: minZ + pad,
                maxZ: maxZ - pad,
            });
        }

        let h = b.h || 7.5;
        const ln = (b.n || '').toLowerCase();
        let isLandmark = false;
        if (ln) {
            for (const [kw, ovH] of Object.entries(LANDMARK_HEIGHT_OVERRIDES)) {
                if (ln.includes(kw)) {
                    h = Math.max(h, ovH);
                    isLandmark = true;
                    break;
                }
            }
        }
        const g = makeBuildingGeometry(b.pts, h, isLandmark);
        if (!g) continue;
        if (!chunkBuckets.has(key)) chunkBuckets.set(key, { geos: [], gx, gz });
        chunkBuckets.get(key).geos.push(g);
    }

    // PBR bump & roughness map for subtle weathered plaster, brick grain & cracks
    const bCanvas = document.createElement('canvas');
    bCanvas.width = 256;
    bCanvas.height = 256;
    const bCtx = bCanvas.getContext('2d');
    bCtx.fillStyle = '#808080';
    bCtx.fillRect(0, 0, 256, 256);
    for (let i = 0; i < 4200; i++) {
        const px = Math.random() * 256;
        const py = Math.random() * 256;
        const v = 96 + Math.floor(Math.random() * 64);
        bCtx.fillStyle = `rgb(${v},${v},${v})`;
        bCtx.fillRect(px, py, 2 + Math.random() * 3, 2);
    }
    // Fine vertical weathering & mortar lines
    bCtx.strokeStyle = 'rgba(40,40,40,0.35)';
    bCtx.lineWidth = 1;
    for (let y = 0; y < 256; y += 32) {
        bCtx.beginPath(); bCtx.moveTo(0, y); bCtx.lineTo(256, y); bCtx.stroke();
    }
    const wallBumpTex = new THREE.CanvasTexture(bCanvas);
    wallBumpTex.wrapS = THREE.RepeatWrapping;
    wallBumpTex.wrapT = THREE.RepeatWrapping;

    const buildingsMat = new THREE.MeshStandardMaterial({
        map: facadeMap,
        bumpMap: wallBumpTex,
        bumpScale: 0.08,
        roughnessMap: wallBumpTex,
        emissive: 0xffffff,
        emissiveMap: facadeEmissive,
        emissiveIntensity: 0.45,
        vertexColors: true,
        roughness: 0.86,
        metalness: 0.06,
    });

    const buildingChunks = [];
    for (const bucket of chunkBuckets.values()) {
        if (!bucket.geos.length) continue;
        const merged = mergeGeometries(bucket.geos, false);
        merged.computeBoundingBox();
        const mesh = new THREE.Mesh(merged, buildingsMat);
        mesh.receiveShadow = true;
        mesh.castShadow = true;
        worldGroup.add(mesh);

        const box = merged.boundingBox.clone();
        const center = new THREE.Vector3();
        box.getCenter(center);
        buildingChunks.push({ mesh, box, center });
    }

    // 4. Signature Jl. Tunjungan Props (Tabebuya, lush green trees, antique 3-lantern lamps, benches, bollards, bike racks, Tunjungan Monument)
    const texLoader = new THREE.TextureLoader();
    const loadPropTex = (url) => {
        const t = texLoader.load(url);
        t.colorSpace = THREE.SRGBColorSpace;
        return t;
    };

    const makeCrossGeo = (w, h) => {
        // 3 crossed planes (0°, 60°, 120°) so trees look full & lush from every angle!
        const planes = [];
        for (let k = 0; k < 3; k++) {
            const p = new THREE.PlaneGeometry(w, h);
            p.rotateY((k * Math.PI) / 3);
            p.translate(0, h / 2, 0);
            planes.push(p);
        }
        return mergeGeometries(planes, false);
    };
    const makeFlatGeo = (w, h) => {
        const p = new THREE.PlaneGeometry(w, h);
        p.translate(0, h / 2, 0);
        return p;
    };

    const tabebuyaSpots = [];
    const greenTreeSpots = [];
    const lampPosts = [];
    const benchSpots = [];
    const bollardSpots = [];
    const bikeSpots = [];

    const tunjRoads = osm.roads.filter((r) => r.name === 'Jalan Tunjungan');
    buildTunjunganProceduralCorridor(scene, tunjRoads);
    for (const r of tunjRoads) {
        for (let i = 0; i < r.pts.length - 1; i++) {
            const [ax, az] = r.pts[i];
            const [bx, bz] = r.pts[i + 1];
            const dx = bx - ax, dz = bz - az;
            const segLen = Math.hypot(dx, dz);
            if (segLen < 2) continue;
            const nx = -dz / segLen;
            const nz = dx / segLen;
            const yaw = Math.atan2(dx, dz);
            const steps = Math.max(1, Math.floor(segLen / 18));

            for (let s = 0; s < steps; s++) {
                const t = (s + 0.5) / steps;
                const cx = ax + dx * t;
                const cz = az + dz * t;
                for (const side of [-1, 1]) {
                    const idx = i * 7 + s + (side > 0 ? 1 : 0);
                    // Antique 3-lantern lamp every ~18m
                    lampPosts.push({ x: cx + nx * 7.5 * side, z: cz + nz * 7.5 * side, yaw });
                    // Bollards lining kerb edge
                    bollardSpots.push({ x: cx + nx * 7.15 * side, z: cz + nz * 7.15 * side, yaw: yaw + Math.PI / 2 });
                    // Alternate tall Tabebuya & lush green trees
                    if (idx % 2 === 0) {
                        tabebuyaSpots.push({ x: cx + nx * 8.6 * side, z: cz + nz * 8.6 * side, s: 0.9 + (idx % 3) * 0.14 });
                    } else {
                        greenTreeSpots.push({ x: cx + nx * 8.7 * side, z: cz + nz * 8.7 * side, s: 0.95 + (idx % 3) * 0.14 });
                    }
                    // Park benches & bike racks along sidewalk
                    if (idx % 3 === 0) {
                        benchSpots.push({ x: cx + nx * 8.1 * side, z: cz + nz * 8.1 * side, yaw: yaw + (side > 0 ? -Math.PI / 2 : Math.PI / 2) });
                    }
                    if (idx % 5 === 1) {
                        bikeSpots.push({ x: cx + nx * 8.0 * side, z: cz + nz * 8.0 * side, yaw });
                    }
                }
            }
        }
    }

    const addInstancedProp = (geo, url, spots, useEmissive = false) => {
        if (!spots.length) return null;
        const mat = new THREE.MeshStandardMaterial({
            map: loadPropTex(url),
            alphaTest: 0.38,
            side: THREE.DoubleSide,
            roughness: 0.85,
            ...(useEmissive ? { emissive: 0xffd27d, emissiveIntensity: 0.35 } : {}),
        });
        const inst = new THREE.InstancedMesh(geo, mat, spots.length);
        const dummy = new THREE.Object3D();
        spots.forEach((p, idx) => {
            dummy.position.set(p.x, 0.04, p.z);
            dummy.rotation.set(0, p.yaw || (idx * 1.1), 0);
            const sc = p.s || 1;
            dummy.scale.set(sc, sc, sc);
            dummy.updateMatrix();
            inst.setMatrixAt(idx, dummy.matrix);
        });
        worldGroup.add(inst);
        return mat;
    };

    // Tall Pink Tabebuya (8.8m base) & Lush Green Trees (9.6m base)
    addInstancedProp(makeCrossGeo(6.8, 8.8), '/game/props/tabebuya.webp', tabebuyaSpots);
    addInstancedProp(makeCrossGeo(7.6, 9.6), '/game/props/pohon_hijau.webp', greenTreeSpots);
    // REAL SOLID 3D Antique 3-lantern lamp posts (zero paper-thin edges!)
    const bulbMat = new THREE.MeshStandardMaterial({
        color: 0xffe4b5,
        emissive: 0xffb84d,
        emissiveIntensity: 0.9,
    });
    if (lampPosts.length > 0) {
        const ironMat = new THREE.MeshStandardMaterial({ color: 0x262928, roughness: 0.55, metalness: 0.65 });
        const goldMat = new THREE.MeshStandardMaterial({ color: 0xc9a24b, roughness: 0.38, metalness: 0.72 });

        const lampBase = new THREE.CylinderGeometry(0.16, 0.28, 0.75, 8);
        lampBase.translate(0, 0.375, 0);
        const lampPole = new THREE.CylinderGeometry(0.065, 0.11, 5.1, 8);
        lampPole.translate(0, 3.3, 0);
        const armL = new THREE.BoxGeometry(1.15, 0.065, 0.065);
        armL.translate(0, 5.55, 0);
        const poleMerged = mergeGeometries([lampBase, lampPole, armL], false);

        const capC = new THREE.ConeGeometry(0.2, 0.22, 6);
        capC.translate(0, 6.22, 0);
        const capL = new THREE.ConeGeometry(0.16, 0.18, 6);
        capL.translate(-0.56, 5.95, 0);
        const capR = new THREE.ConeGeometry(0.16, 0.18, 6);
        capR.translate(0.56, 5.95, 0);
        const capsMerged = mergeGeometries([capC, capL, capR], false);

        const glassC = new THREE.CylinderGeometry(0.16, 0.11, 0.42, 6);
        glassC.translate(0, 5.92, 0);
        const glassL = new THREE.CylinderGeometry(0.13, 0.09, 0.34, 6);
        glassL.translate(-0.56, 5.68, 0);
        const glassR = new THREE.CylinderGeometry(0.13, 0.09, 0.34, 6);
        glassR.translate(0.56, 5.68, 0);
        const bulbsMerged = mergeGeometries([glassC, glassL, glassR], false);

        const instPoles = new THREE.InstancedMesh(poleMerged, ironMat, lampPosts.length);
        const instCaps = new THREE.InstancedMesh(capsMerged, goldMat, lampPosts.length);
        const instBulbs = new THREE.InstancedMesh(bulbsMerged, bulbMat, lampPosts.length);
        instPoles.castShadow = true;
        const dummy = new THREE.Object3D();
        lampPosts.forEach((p, idx) => {
            dummy.position.set(p.x, 0.04, p.z);
            dummy.rotation.set(0, p.yaw || 0, 0);
            dummy.updateMatrix();
            instPoles.setMatrixAt(idx, dummy.matrix);
            instCaps.setMatrixAt(idx, dummy.matrix);
            instBulbs.setMatrixAt(idx, dummy.matrix);
        });
        worldGroup.add(instPoles, instCaps, instBulbs);
    }

    // REAL SOLID 3D Antique White Park Benches (seat slats + backrest + dark cast-iron legs)
    if (benchSpots.length > 0) {
        const whiteMat = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.65 });
        const frameMat = new THREE.MeshStandardMaterial({ color: 0x2a2e2c, roughness: 0.55, metalness: 0.6 });
        const seat = new THREE.BoxGeometry(1.75, 0.08, 0.48);
        seat.translate(0, 0.48, 0);
        const back = new THREE.BoxGeometry(1.75, 0.48, 0.07);
        back.rotateX(-0.18);
        back.translate(0, 0.78, -0.22);
        const slats = mergeGeometries([seat, back], false);

        const legL = new THREE.BoxGeometry(0.08, 0.48, 0.46);
        legL.translate(-0.78, 0.24, 0);
        const legR = new THREE.BoxGeometry(0.08, 0.48, 0.46);
        legR.translate(0.78, 0.24, 0);
        const armL = new THREE.BoxGeometry(0.08, 0.22, 0.46);
        armL.translate(-0.78, 0.6, 0);
        const armR = new THREE.BoxGeometry(0.08, 0.22, 0.46);
        armR.translate(0.78, 0.6, 0);
        const legs = mergeGeometries([legL, legR, armL, armR], false);

        const instSlats = new THREE.InstancedMesh(slats, whiteMat, benchSpots.length);
        const instLegs = new THREE.InstancedMesh(legs, frameMat, benchSpots.length);
        instSlats.castShadow = true;
        instLegs.castShadow = true;
        const dummy = new THREE.Object3D();
        benchSpots.forEach((p, idx) => {
            dummy.position.set(p.x, 0.04, p.z);
            dummy.rotation.set(0, p.yaw || 0, 0);
            dummy.updateMatrix();
            instSlats.setMatrixAt(idx, dummy.matrix);
            instLegs.setMatrixAt(idx, dummy.matrix);
        });
        worldGroup.add(instSlats, instLegs);
    }

    // REAL SOLID 3D Black Bollards with Gold Caps & Sagging Chains
    if (bollardSpots.length > 0) {
        const blackMat = new THREE.MeshStandardMaterial({ color: 0x1b1e1d, roughness: 0.48, metalness: 0.65 });
        const goldMat = new THREE.MeshStandardMaterial({ color: 0xd4af37, roughness: 0.3, metalness: 0.85 });
        const postA = new THREE.CylinderGeometry(0.075, 0.1, 0.88, 8); postA.translate(-1.2, 0.44, 0);
        const postB = new THREE.CylinderGeometry(0.075, 0.1, 0.88, 8); postB.translate(0, 0.44, 0);
        const postC = new THREE.CylinderGeometry(0.075, 0.1, 0.88, 8); postC.translate(1.2, 0.44, 0);
        const posts = mergeGeometries([postA, postB, postC], false);

        const c1 = new THREE.SphereGeometry(0.095, 8, 6); c1.translate(-1.2, 0.9, 0);
        const c2 = new THREE.SphereGeometry(0.095, 8, 6); c2.translate(0, 0.9, 0);
        const c3 = new THREE.SphereGeometry(0.095, 8, 6); c3.translate(1.2, 0.9, 0);
        const chain1 = new THREE.TubeGeometry(new THREE.QuadraticBezierCurve3(new THREE.Vector3(-1.2, 0.72, 0), new THREE.Vector3(-0.6, 0.46, 0), new THREE.Vector3(0, 0.72, 0)), 10, 0.025, 6, false);
        const chain2 = new THREE.TubeGeometry(new THREE.QuadraticBezierCurve3(new THREE.Vector3(0, 0.72, 0), new THREE.Vector3(0.6, 0.46, 0), new THREE.Vector3(1.2, 0.72, 0)), 10, 0.025, 6, false);
        const goldMerged = mergeGeometries([c1, c2, c3, chain1, chain2], false);

        const instPosts = new THREE.InstancedMesh(posts, blackMat, bollardSpots.length);
        const instGold = new THREE.InstancedMesh(goldMerged, goldMat, bollardSpots.length);
        instPosts.castShadow = true;
        const dummy = new THREE.Object3D();
        bollardSpots.forEach((p, idx) => {
            dummy.position.set(p.x, 0.04, p.z);
            dummy.rotation.set(0, p.yaw || 0, 0);
            dummy.updateMatrix();
            instPosts.setMatrixAt(idx, dummy.matrix);
            instGold.setMatrixAt(idx, dummy.matrix);
        });
        worldGroup.add(instPosts, instGold);
    }

    // REAL SOLID 3D Steel U-Shape Bike Racks (twin racks on concrete plinth!)
    if (bikeSpots.length > 0) {
        const steelMat = new THREE.MeshStandardMaterial({ color: 0x8b9599, roughness: 0.45, metalness: 0.75 });
        const hoop = new THREE.TorusGeometry(0.32, 0.038, 6, 12, Math.PI);
        hoop.translate(0, 0.62, 0);
        const l1 = new THREE.CylinderGeometry(0.038, 0.038, 0.62, 6); l1.translate(-0.32, 0.31, 0);
        const l2 = new THREE.CylinderGeometry(0.038, 0.038, 0.62, 6); l2.translate(0.32, 0.31, 0);
        const hoop2 = hoop.clone(); hoop2.translate(0, 0, 0.72);
        const l3 = l1.clone(); l3.translate(0, 0, 0.72);
        const l4 = l2.clone(); l4.translate(0, 0, 0.72);
        const rackGeo = mergeGeometries([hoop, l1, l2, hoop2, l3, l4], false);

        const instRacks = new THREE.InstancedMesh(rackGeo, steelMat, bikeSpots.length);
        instRacks.castShadow = true;
        const dummy = new THREE.Object3D();
        bikeSpots.forEach((p, idx) => {
            dummy.position.set(p.x, 0.04, p.z);
            dummy.rotation.set(0, p.yaw || 0, 0);
            dummy.updateMatrix();
            instRacks.setMatrixAt(idx, dummy.matrix);
        });
        worldGroup.add(instRacks);
    }

    // Clean solid 3D Concrete seating cubes (matching real Jl. Tunjungan Capture 5!)
    const cubeSpots = [];
    for (const r of tunjRoads) {
        for (let i = 0; i < r.pts.length - 1; i++) {
            const [ax, az] = r.pts[i];
            const [bx, bz] = r.pts[i + 1];
            const dx = bx - ax, dz = bz - az;
            const segLen = Math.hypot(dx, dz);
            if (segLen < 6) continue;
            const nx = -dz / segLen;
            const nz = dx / segLen;
            const yaw = Math.atan2(dx, dz);
            const steps = Math.max(1, Math.floor(segLen / 14));
            for (let s = 0; s < steps; s++) {
                const t = (s + 0.25) / steps;
                const cx = ax + dx * t;
                const cz = az + dz * t;
                for (const side of [-1, 1]) {
                    cubeSpots.push({ x: cx + nx * 7.85 * side, z: cz + nz * 7.85 * side, yaw });
                }
            }
        }
    }
    if (cubeSpots.length > 0) {
        const cubeGeo = new THREE.BoxGeometry(0.68, 0.48, 0.68);
        const cubeMat = new THREE.MeshStandardMaterial({
            color: 0xb2b6b0,
            roughness: 0.92,
            metalness: 0.02,
        });
        const cubes = new THREE.InstancedMesh(cubeGeo, cubeMat, cubeSpots.length);
        cubes.castShadow = true;
        cubes.receiveShadow = true;
        const dummy = new THREE.Object3D();
        cubeSpots.forEach((p, idx) => {
            dummy.position.set(p.x, 0.285, p.z);
            dummy.rotation.set(0, p.yaw, 0);
            dummy.updateMatrix();
            cubes.setMatrixAt(idx, dummy.matrix);
        });
        worldGroup.add(cubes);
    }

    // Zebra crossing stripes across Jl. Tunjungan in front of spawn (matching Capture 5!)
    const zebraMat = new THREE.MeshBasicMaterial({ color: 0xf8fafc, transparent: true, opacity: 0.88, side: THREE.DoubleSide });
    const zebraGroup = new THREE.Group();
    const zGeo = new THREE.PlaneGeometry(0.62, 3.6);
    zGeo.rotateX(-Math.PI / 2);
    for (let k = -5; k <= 5; k++) {
        const stripe = new THREE.Mesh(zGeo, zebraMat);
        stripe.position.set(k * 1.15, 0.118, 0);
        zebraGroup.add(stripe);
    }
    zebraGroup.position.set(137.5, 0, -64.0);
    zebraGroup.rotation.y = -2.678;
    worldGroup.add(zebraGroup);

    // REAL 3D Black-White Kanstin Curb Blocks & Glowing Navigation Chevrons along Jl. Tunjungan!
    const kanstinSpots = [];
    const chevronSpots = [];
    for (const r of tunjRoads) {
        for (let i = 0; i < r.pts.length - 1; i++) {
            const [ax, az] = r.pts[i];
            const [bx, bz] = r.pts[i + 1];
            const dx = bx - ax, dz = bz - az;
            const segLen = Math.hypot(dx, dz);
            if (segLen < 2) continue;
            const nx = -dz / segLen;
            const nz = dx / segLen;
            const yaw = Math.atan2(dx, dz);
            const kSteps = Math.max(1, Math.floor(segLen / 1.8));
            for (let s = 0; s < kSteps; s++) {
                const t = s / kSteps;
                const cx = ax + dx * t;
                const cz = az + dz * t;
                for (const side of [-1, 1]) {
                    kanstinSpots.push({ x: cx + nx * 7.05 * side, z: cz + nz * 7.05 * side, yaw, black: (i * 11 + s) % 2 === 0 });
                }
            }
            const cSteps = Math.max(1, Math.floor(segLen / 7.5));
            for (let s = 0; s < cSteps; s++) {
                const t = (s + 0.5) / cSteps;
                chevronSpots.push({ x: (ax + dx * t) - nx * 7.8, z: (az + dz * t) - nz * 7.8, yaw });
            }
        }
    }
    if (kanstinSpots.length > 0) {
        const kGeo = new THREE.BoxGeometry(0.28, 0.22, 1.72);
        const blacks = kanstinSpots.filter((k) => k.black);
        const whites = kanstinSpots.filter((k) => !k.black);
        const kBlackMesh = new THREE.InstancedMesh(kGeo, new THREE.MeshStandardMaterial({ color: 0x181b1a, roughness: 0.78 }), blacks.length);
        const kWhiteMesh = new THREE.InstancedMesh(kGeo, new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.75 }), whites.length);
        const dummy = new THREE.Object3D();
        blacks.forEach((k, idx) => { dummy.position.set(k.x, 0.12, k.z); dummy.rotation.set(0, k.yaw, 0); dummy.updateMatrix(); kBlackMesh.setMatrixAt(idx, dummy.matrix); });
        whites.forEach((k, idx) => { dummy.position.set(k.x, 0.12, k.z); dummy.rotation.set(0, k.yaw, 0); dummy.updateMatrix(); kWhiteMesh.setMatrixAt(idx, dummy.matrix); });
        worldGroup.add(kBlackMesh, kWhiteMesh);
    }
    if (chevronSpots.length > 0) {
        const chevShape = new THREE.Shape();
        chevShape.moveTo(0, 0.8);
        chevShape.lineTo(0.85, -0.4);
        chevShape.lineTo(0.45, -0.4);
        chevShape.lineTo(0, 0.22);
        chevShape.lineTo(-0.45, -0.4);
        chevShape.lineTo(-0.85, -0.4);
        chevShape.closePath();
        const chevGeo = new THREE.ShapeGeometry(chevShape);
        chevGeo.rotateX(-Math.PI / 2);
        const chevMat = new THREE.MeshBasicMaterial({ color: 0xffd166, transparent: true, opacity: 0.85, side: THREE.DoubleSide });
        const chevs = new THREE.InstancedMesh(chevGeo, chevMat, chevronSpots.length);
        const dummy = new THREE.Object3D();
        chevronSpots.forEach((c, idx) => {
            dummy.position.set(c.x, 0.14, c.z);
            dummy.rotation.set(0, c.yaw, 0);
            dummy.updateMatrix();
            chevs.setMatrixAt(idx, dummy.matrix);
        });
        worldGroup.add(chevs);
    }

    // Hero Monument: Golden "TUNJUNGAN" sign placed cleanly on the side plaza (NOT blocking the road!)
    const monumenMat = new THREE.MeshStandardMaterial({
        map: loadPropTex('/game/props/monumen_tunjungan.webp'),
        alphaTest: 0.35,
        side: THREE.DoubleSide,
        emissive: 0xffc857,
        emissiveIntensity: 0.35,
        roughness: 0.35,
        metalness: 0.45,
    });
    const monumen = new THREE.Mesh(makeFlatGeo(9.5, 3.8), monumenMat);
    monumen.position.set(151, 0.05, -62);
    monumen.rotation.y = -1.1;
    worldGroup.add(monumen);

    // Glowing ground light pools under every Jl. Tunjungan lamp (zero heavy PointLights!)
    const poolMat = new THREE.MeshBasicMaterial({
        map: createLampPoolTexture(),
        transparent: true,
        opacity: 0.45,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
    });
    if (lampPosts.length > 0) {
        const poolGeo = new THREE.PlaneGeometry(15, 15);
        poolGeo.rotateX(-Math.PI / 2);
        const pools = new THREE.InstancedMesh(poolGeo, poolMat, lampPosts.length);
        const dummy = new THREE.Object3D();
        lampPosts.forEach((p, idx) => {
            dummy.position.set(p.x, 0.13, p.z);
            dummy.updateMatrix();
            pools.setMatrixAt(idx, dummy.matrix);
        });
        worldGroup.add(pools);
    }

    // 5. Elevated LRT Viaduct (exact y = 8.40m) using YOUR real lrt_rel_lurus.glb track segments!
    onProgress?.(70, 'Memasang rel LRT asli & jalur layang Surabaya...');
    const DECK_Y = 8.4;
    const RAIL_TOP_OFFSET = 0.28; // matches lrt_rel_lurus.glb max.y = 0.30
    const lrtCurvePts = LRT_WAYPOINTS.map((p) => new THREE.Vector3(p.x, DECK_Y, p.z));
    const lrtCurve = new THREE.CatmullRomCurve3(lrtCurvePts, false, 'catmullrom', 0.35);

    // Concrete girder beam directly underneath the steel rail track
    const deckSegs = 90;
    const deckHalfW = 1.95;
    const deckThick = 1.15;
    const girderTop = DECK_Y - 0.52;
    const dPos = [];
    const dNorm = [];
    const dIdx = [];
    for (let i = 0; i <= deckSegs; i++) {
        const t = i / deckSegs;
        const pt = lrtCurve.getPoint(t);
        const tan = lrtCurve.getTangent(t);
        const right = new THREE.Vector3(-tan.z, 0, tan.x).normalize();
        const lx = pt.x - right.x * deckHalfW, lz = pt.z - right.z * deckHalfW;
        const rx = pt.x + right.x * deckHalfW, rz = pt.z + right.z * deckHalfW;
        dPos.push(lx, girderTop, lz, rx, girderTop, rz, lx, girderTop - deckThick, lz, rx, girderTop - deckThick, rz);
        dNorm.push(0, 1, 0, 0, 1, 0, -right.x, -0.5, -right.z, right.x, -0.5, right.z);
        if (i < deckSegs) {
            const b = i * 4;
            dIdx.push(b, b + 4, b + 1, b + 1, b + 4, b + 5);
            dIdx.push(b + 2, b + 3, b + 6, b + 3, b + 7, b + 6);
            dIdx.push(b, b + 2, b + 4, b + 2, b + 6, b + 4);
            dIdx.push(b + 1, b + 5, b + 3, b + 3, b + 5, b + 7);
        }
    }
    const deckGeo = new THREE.BufferGeometry();
    deckGeo.setAttribute('position', new THREE.Float32BufferAttribute(dPos, 3));
    deckGeo.setAttribute('normal', new THREE.Float32BufferAttribute(dNorm, 3));
    deckGeo.setIndex(dIdx);
    const viaduct = new THREE.Mesh(
        deckGeo,
        new THREE.MeshStandardMaterial({ color: 0x5b6770, roughness: 0.85, metalness: 0.08, side: THREE.DoubleSide })
    );
    viaduct.castShadow = true;
    viaduct.receiveShadow = true;
    worldGroup.add(viaduct);

    // Tile real GLB rail segments (lrt_rel_lurus.glb, 12m long along +Z) along the entire corridor!
    try {
        const railGltf = await gltfLoader.loadAsync('/game/models/lrt_rel_lurus.glb');
        const railProto = railGltf.scene;
        const totalLen = lrtCurve.getLength();
        const segCount = Math.ceil(totalLen / 11.8);
        const railGroup = new THREE.Group();
        for (let i = 0; i < segCount; i++) {
            const t = Math.min(0.999, i / segCount);
            const pt = lrtCurve.getPointAt(t);
            const tan = lrtCurve.getTangentAt(t);
            const seg = railProto.clone();
            seg.position.set(pt.x, DECK_Y, pt.z);
            seg.rotation.y = Math.atan2(tan.x, tan.z);
            railGroup.add(seg);
        }
        worldGroup.add(railGroup);
    } catch (e) {
        console.warn('LRT rail GLB failed to load:', e);
    }

    const pillarGeo = new THREE.CylinderGeometry(0.65, 0.88, girderTop - deckThick, 8);
    const pillarMat = new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.85 });
    const pillars = new THREE.InstancedMesh(pillarGeo, pillarMat, 24);
    pillars.castShadow = true;
    const pDummy = new THREE.Object3D();
    for (let i = 0; i < 24; i++) {
        const pt = lrtCurve.getPoint(i / 23);
        pDummy.position.set(pt.x, (girderTop - deckThick) / 2, pt.z);
        pDummy.updateMatrix();
        pillars.setMatrixAt(i, pDummy.matrix);
    }
    worldGroup.add(pillars);

    const stationMat = new THREE.MeshStandardMaterial({
        color: 0x0f766e,
        emissive: 0x10b981,
        emissiveIntensity: 0.35,
        roughness: 0.4,
    });
    for (const stT of [0.18, 0.34, 0.56, 0.82]) {
        const pt = lrtCurve.getPoint(stT);
        const tan = lrtCurve.getTangent(stT);
        const canopy = new THREE.Mesh(new THREE.BoxGeometry(9, 1.1, 34), stationMat);
        canopy.position.set(pt.x, DECK_Y + 4.8, pt.z);
        canopy.rotation.y = Math.atan2(tan.x, tan.z);
        worldGroup.add(canopy);
    }

    const trainGroup = new THREE.Group();
    const lrtPos = { x: 0, z: 0 };
    try {
        const [kabinGltf, tengahGltf] = await Promise.all([
            gltfLoader.loadAsync('/game/models/lrt_kabin.glb'),
            gltfLoader.loadAsync('/game/models/lrt_tengah.glb'),
        ]);
        const k1 = kabinGltf.scene;
        const mid = tengahGltf.scene.clone();
        const k2 = kabinGltf.scene.clone();
        // Ground each LRT car flush onto y = 0 inside trainGroup (so wheels touch deck exactly!)
        for (const car of [k1, mid, k2]) {
            car.updateMatrixWorld(true);
            const cb = new THREE.Box3().setFromObject(car);
            if (isFinite(cb.min.y)) car.position.y -= cb.min.y;
        }
        k1.position.x = 0; k1.position.z = 16.5;
        mid.position.x = 0; mid.position.z = 0;
        k2.position.x = 0; k2.position.z = -16.5;
        k2.rotation.y = Math.PI;
        trainGroup.add(k1, mid, k2);

        k1.traverse((o) => {
            if (o.isMesh && o.material?.name?.includes('Head')) {
                o.material = o.material.clone();
                o.material.emissive = new THREE.Color(0xffffff);
                o.material.emissiveIntensity = 2.0;
            }
        });
        k2.traverse((o) => {
            if (o.isMesh && (o.material?.name?.includes('Tail') || o.material?.name?.includes('Belakang'))) {
                o.material = o.material.clone();
                o.material.emissive = new THREE.Color(0xff2222);
                o.material.emissiveIntensity = 2.0;
            }
        });
    } catch (e) {
        console.warn('LRT GLB fallback box:', e);
    }
    worldGroup.add(trainGroup);

    let lrtProgress = 0.25;
    let lrtDir = 1;

    const frustum = new THREE.Frustum();
    const projScreenMatrix = new THREE.Matrix4();
    let visibleChunks = buildingChunks.length;
    const totalChunks = buildingChunks.length;

    // Fast spatial circle-vs-AABB collision resolver (prevents clipping into buildings)
    function resolveCollision(x, z, radius) {
        const gx = Math.floor(x / CHUNK_SIZE);
        const gz = Math.floor(z / CHUNK_SIZE);
        let nx = x, nz = z, hit = false;

        for (let dx = -1; dx <= 1; dx++) {
            for (let dz = -1; dz <= 1; dz++) {
                const list = colliderBuckets.get(`${gx + dx},${gz + dz}`);
                if (!list) continue;
                for (let i = 0; i < list.length; i++) {
                    const b = list[i];
                    const closestX = Math.max(b.minX, Math.min(nx, b.maxX));
                    const closestZ = Math.max(b.minZ, Math.min(nz, b.maxZ));
                    const diffX = nx - closestX;
                    const diffZ = nz - closestZ;
                    const d2 = diffX * diffX + diffZ * diffZ;
                    if (d2 < radius * radius) {
                        hit = true;
                        if (d2 > 0.0001) {
                            const d = Math.sqrt(d2);
                            const push = radius - d;
                            nx += (diffX / d) * push;
                            nz += (diffZ / d) * push;
                        } else {
                            // Inside box fallback: push out along nearest face
                            const left = Math.abs(nx - b.minX);
                            const right = Math.abs(b.maxX - nx);
                            const top = Math.abs(nz - b.minZ);
                            const bot = Math.abs(b.maxZ - nz);
                            const m = Math.min(left, right, top, bot);
                            if (m === left) nx = b.minX - radius;
                            else if (m === right) nx = b.maxX + radius;
                            else if (m === top) nz = b.minZ - radius;
                            else nz = b.maxZ + radius;
                        }
                    }
                }
            }
        }
        return { x: nx, z: nz, hit };
    }

    // Camera ray-march collision so chase camera NEVER clips inside buildings
    function resolveCameraCollision(tx, tz, cx, cz) {
        const steps = 10;
        for (let s = 1; s <= steps; s++) {
            const f = s / steps;
            const px = tx + (cx - tx) * f;
            const pz = tz + (cz - tz) * f;
            const check = resolveCollision(px, pz, 0.9);
            if (check.hit) {
                const safeF = Math.max(0.22, (s - 1) / steps);
                return { x: tx + (cx - tx) * safeF, z: tz + (cz - tz) * safeF };
            }
        }
        return { x: cx, z: cz };
    }

    return {
        osm,
        lrtPos,
        resolveCollision,
        resolveCameraCollision,
        getChunkStats: () => ({ visible: visibleChunks, total: totalChunks }),
        update(dt, camera, px, pz, viewDist) {
            lrtProgress += dt * 0.022 * lrtDir;
            if (lrtProgress >= 0.96) { lrtProgress = 0.96; lrtDir = -1; }
            if (lrtProgress <= 0.04) { lrtProgress = 0.04; lrtDir = 1; }
            const pt = lrtCurve.getPoint(lrtProgress);
            const tan = lrtCurve.getTangent(lrtProgress);
            trainGroup.position.set(pt.x, DECK_Y + RAIL_TOP_OFFSET, pt.z);
            trainGroup.rotation.y = Math.atan2(tan.x, tan.z);
            lrtPos.x = pt.x;
            lrtPos.z = pt.z;

            camera.updateMatrixWorld();
            projScreenMatrix.multiplyMatrices(camera.projectionMatrix, camera.matrixWorldInverse);
            frustum.setFromProjectionMatrix(projScreenMatrix);

            const maxDistSq = viewDist * viewDist;
            const shadowDistSq = 165 * 165;
            let vis = 0;
            for (let i = 0; i < buildingChunks.length; i++) {
                const ch = buildingChunks[i];
                const dx = ch.center.x - px;
                const dz = ch.center.z - pz;
                const d2 = dx * dx + dz * dz;
                const show = d2 <= maxDistSq && frustum.intersectsBox(ch.box);
                ch.mesh.visible = show;
                if (show) {
                    ch.mesh.castShadow = d2 <= shadowDistSq;
                    vis++;
                }
            }
            visibleChunks = vis;
        },
        setNightMode(mode) {
            if (mode === 'night') {
                bulbMat.emissiveIntensity = 2.6;
                poolMat.opacity = 0.68;
                mainRoadMat.color.setHex(0xbcc4c9);
                mainRoadMat.roughness = 0.54;
                mainRoadMat.metalness = 0.16;
                buildingsMat.emissiveIntensity = 0.85;
                groundMat.color.setHex(0x4a5953);
                subRoadMat.color.setHex(0xc0c7ca);
            } else if (mode === 'sunset') {
                bulbMat.emissiveIntensity = 1.4;
                poolMat.opacity = 0.34;
                mainRoadMat.color.setHex(0xc2bebc);
                mainRoadMat.roughness = 0.68;
                mainRoadMat.metalness = 0.12;
                buildingsMat.emissiveIntensity = 0.38;
                groundMat.color.setHex(0xb7aba5);
                subRoadMat.color.setHex(0xb8b6b4);
            } else {
                bulbMat.emissiveIntensity = 0.0;
                poolMat.opacity = 0.0;
                mainRoadMat.color.setHex(0xd2d6d8);
                mainRoadMat.roughness = 0.86;
                mainRoadMat.metalness = 0.06;
                buildingsMat.emissiveIntensity = 0.0;
                groundMat.color.setHex(0xd0dad4);
                subRoadMat.color.setHex(0xcbd2cf);
            }
        },
    };
}

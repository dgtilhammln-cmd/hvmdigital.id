import * as THREE from 'three';
import { mergeGeometries } from 'three/examples/jsm/utils/BufferGeometryUtils.js';

export const TELEPORT_POINTS = {
    tunjungan: { label: 'Jl. Tunjungan', x: 131.2, z: -76.0, yaw: -2.678 },
    siola: { label: 'Siola', x: -13.0, z: -340.0, yaw: -2.62 },
    bgj: { label: 'BG Junction', x: -348, z: -380, yaw: 2.35 },
    marriott: { label: 'JW Marriott', x: -232, z: 68, yaw: 1.95 },
    tp: { label: 'Tunjungan Plaza', x: 280.0, z: 195.0, yaw: -2.55 },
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

    // 2. Roughness map (glossy spots for realistic night lamp reflections)
    const r = document.createElement('canvas');
    r.width = 256;
    r.height = 256;
    const rctx = r.getContext('2d');
    rctx.fillStyle = '#c8c8c8';
    rctx.fillRect(0, 0, 256, 256);
    for (let i = 0; i < 20; i++) {
        const px = Math.random() * 256;
        const py = Math.random() * 256;
        const rad = 18 + Math.random() * 44;
        const rg = rctx.createRadialGradient(px, py, 2, px, py, rad);
        rg.addColorStop(0, 'rgba(42,42,42,0.72)');
        rg.addColorStop(1, 'rgba(205,205,205,0)');
        rctx.fillStyle = rg;
        rctx.beginPath();
        rctx.arc(px, py, rad, 0, Math.PI * 2);
        rctx.fill();
    }
    const roughTex = new THREE.CanvasTexture(r);
    roughTex.wrapS = THREE.RepeatWrapping;
    roughTex.wrapT = THREE.RepeatWrapping;

    return { colorTex, roughTex };
}

function createBuildingFacadeTextures() {
    const c = document.createElement('canvas');
    c.width = 512;
    c.height = 512;
    const ctx = c.getContext('2d');

    const ec = document.createElement('canvas');
    ec.width = 512;
    ec.height = 512;
    const ectx = ec.getContext('2d');

    // Warm concrete/plaster wall base
    ctx.fillStyle = '#d5dcd7';
    ctx.fillRect(0, 0, 512, 512);
    ectx.fillStyle = '#000000';
    ectx.fillRect(0, 0, 512, 512);

    // Subtle horizontal floor bands
    const rows = 4;
    const cols = 4;
    const cellW = 512 / cols;
    const cellH = 512 / rows;

    for (let r = 0; r < rows; r++) {
        // Cornice/floor ledge
        ctx.fillStyle = '#b4c0b9';
        ctx.fillRect(0, r * cellH, 512, 10);
        for (let col = 0; col < cols; col++) {
            const x = col * cellW + 22;
            const y = r * cellH + 28;
            const w = cellW - 44;
            const h = cellH - 48;

            // Window frame
            ctx.fillStyle = '#475552';
            ctx.fillRect(x - 4, y - 4, w + 8, h + 8);
            // Glass pane
            const grad = ctx.createLinearGradient(x, y, x, y + h);
            grad.addColorStop(0, '#5d7c86');
            grad.addColorStop(1, '#2f434a');
            ctx.fillStyle = grad;
            ctx.fillRect(x, y, w, h);

            // Mullion divider
            ctx.fillStyle = '#9aa8a1';
            ctx.fillRect(x + w / 2 - 2, y, 4, h);
            ctx.fillRect(x, y + h * 0.55 - 2, w, 4);

            // Lit windows at night (emissive map)
            const seed = (r * 7 + col * 13 + 3) % 10;
            if (seed < 6) {
                ectx.fillStyle = seed < 2 ? '#ffd28a' : seed < 4 ? '#fff0c4' : '#9ee7ff';
                ectx.fillRect(x, y, w, h);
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
            const v0 = dist / 14;
            const v1 = (dist + len) / 14;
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
    const baseHue = isLandmark ? 0xb4d1c2 : height > 20 ? 0xd2ddd7 : 0xe5e0d5;
    const roofHue = isLandmark ? 0x457363 : 0x7e8e88;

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
            // Side wall tiled cleanly (1 tile = 14m wide x 14m tall ~ 4 floors)
            uvs[i * 2] = (nx > 0.5 ? z : x) / 14;
            uvs[i * 2 + 1] = y / 14;
            const ao = 0.74 + 0.26 * Math.min(1, y / Math.max(height, 1));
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
    const edgeLineGeos = [];

    const mainNames = [
        'Jalan Tunjungan', 'Jalan Embong Malang', 'Jalan Blauran',
        'Jalan Praban', 'Jalan Jenderal Basuki Rachmat', 'Jalan Bubutan',
        'Jalan Genteng Kali', 'Jalan Kedungdoro',
    ];

    for (const r of osm.roads) {
        const isMain = mainNames.includes(r.name) || r.type === 'primary' || r.type === 'trunk';
        const w = r.name === 'Jalan Tunjungan' ? 14 : isMain ? 16 : r.type === 'secondary' || r.type === 'tertiary' ? 10 : 6.5;
        const g = makeRoadRibbon(r.pts, w, isMain ? 0.09 : 0.06, true);
        if (!g) continue;
        if (isMain) {
            mainRoadGeos.push(g);
            const curb = makeRoadRibbon(r.pts, w + 4.4, 0.035, true);
            if (curb) curbGeos.push(curb);
            // Crisp painted center line & edge stripes above photo asphalt
            const center = makeRoadRibbon(r.pts, 0.28, 0.115, false);
            if (center) lineGeos.push(center);
        } else {
            subRoadGeos.push(g);
        }
    }

    const mainRoadMat = new THREE.MeshStandardMaterial({
        map: asphaltTex,
        bumpMap: asphaltTex,
        bumpScale: 0.09,
        roughnessMap: asphaltRough,
        color: 0xffffff,
        roughness: 0.72,
        metalness: 0.18,
        side: THREE.DoubleSide,
    });
    const subRoadMat = new THREE.MeshStandardMaterial({
        map: asphaltTex,
        bumpMap: asphaltTex,
        bumpScale: 0.05,
        color: 0xcbd2cf,
        roughness: 0.88,
        metalness: 0.05,
        side: THREE.DoubleSide,
    });

    if (curbGeos.length) {
        const trotoarTex = new THREE.TextureLoader().load('/game/props/trotoar_batu.webp');
        trotoarTex.wrapS = THREE.RepeatWrapping;
        trotoarTex.wrapT = THREE.RepeatWrapping;
        trotoarTex.colorSpace = THREE.SRGBColorSpace;
        const curbMesh = new THREE.Mesh(
            mergeGeometries(curbGeos, false),
            new THREE.MeshStandardMaterial({ map: trotoarTex, color: 0xe6ebe8, roughness: 0.9, side: THREE.DoubleSide })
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

        // Save lightweight AABB collider in the same spatial bucket
        if (!colliderBuckets.has(key)) colliderBuckets.set(key, []);
        colliderBuckets.get(key).push({ minX, maxX, minZ, maxZ });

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

    const buildingsMat = new THREE.MeshStandardMaterial({
        map: facadeMap,
        emissive: 0xffffff,
        emissiveMap: facadeEmissive,
        emissiveIntensity: 0.45,
        vertexColors: true,
        roughness: 0.82,
        metalness: 0.08,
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
        const p1 = new THREE.PlaneGeometry(w, h);
        p1.translate(0, h / 2, 0);
        const p2 = new THREE.PlaneGeometry(w, h);
        p2.rotateY(Math.PI / 2);
        p2.translate(0, h / 2, 0);
        return mergeGeometries([p1, p2], false);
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
    // Antique 3-lantern lamp posts (6.8m tall)
    const lampSpriteMat = addInstancedProp(makeCrossGeo(2.8, 6.8), '/game/props/lampu_antik.webp', lampPosts, true);
    // White antique benches, black/gold bollards, twin bike racks
    addInstancedProp(makeFlatGeo(2.9, 1.5), '/game/props/bangku_antik.webp', benchSpots);
    addInstancedProp(makeFlatGeo(3.8, 1.15), '/game/props/bollard_emas.webp', bollardSpots);
    addInstancedProp(makeFlatGeo(2.2, 1.35), '/game/props/rak_sepeda.webp', bikeSpots);

    // 3D Concrete seating cubes (dudukan kubus beton) along Jl. Tunjungan sidewalk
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
        const cubeGeo = new THREE.BoxGeometry(0.62, 0.56, 0.62);
        const cubeMat = new THREE.MeshStandardMaterial({
            map: loadPropTex('/game/props/kubus_beton.webp'),
            roughness: 0.88,
            metalness: 0.04,
        });
        const cubes = new THREE.InstancedMesh(cubeGeo, cubeMat, cubeSpots.length);
        cubes.castShadow = true;
        cubes.receiveShadow = true;
        const dummy = new THREE.Object3D();
        cubeSpots.forEach((p, idx) => {
            dummy.position.set(p.x, 0.31, p.z);
            dummy.rotation.set(0, p.yaw, 0);
            dummy.updateMatrix();
            cubes.setMatrixAt(idx, dummy.matrix);
        });
        worldGroup.add(cubes);
    }

    // Hero Monument: Golden "TUNJUNGAN" sign near player spawn on Jl. Tunjungan
    const monumenMat = new THREE.MeshStandardMaterial({
        map: loadPropTex('/game/props/monumen_tunjungan.webp'),
        alphaTest: 0.35,
        side: THREE.DoubleSide,
        emissive: 0xffc857,
        emissiveIntensity: 0.45,
        roughness: 0.35,
        metalness: 0.45,
    });
    const monumen = new THREE.Mesh(makeFlatGeo(11.5, 4.6), monumenMat);
    monumen.position.set(148, 0.05, -52);
    monumen.rotation.y = 0.46;
    worldGroup.add(monumen);

    // Glowing ground light pools under every Jl. Tunjungan lamp (zero heavy PointLights!)
    const bulbMat = lampSpriteMat || new THREE.MeshStandardMaterial({ color: 0xffe4b5, emissive: 0xffb347, emissiveIntensity: 0.5 });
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

    // 5. Elevated LRT Viaduct (Fase 2) + 4 station canopies + moving train
    onProgress?.(70, 'Membangun jalur layang LRT Surabaya...');
    const lrtCurve = new THREE.CatmullRomCurve3(LRT_WAYPOINTS, false, 'catmullrom', 0.35);
    const tubeGeo = new THREE.TubeGeometry(lrtCurve, 110, 2.1, 6, false);
    tubeGeo.scale(1, 0.35, 1);
    const viaduct = new THREE.Mesh(
        tubeGeo,
        new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.8 })
    );
    viaduct.position.y = 8.6 * (1 - 0.35) - 0.8;
    viaduct.castShadow = true;
    worldGroup.add(viaduct);

    const pillarGeo = new THREE.CylinderGeometry(0.65, 0.85, 8.2, 8);
    const pillarMat = new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.85 });
    const pillars = new THREE.InstancedMesh(pillarGeo, pillarMat, 24);
    pillars.castShadow = true;
    const pDummy = new THREE.Object3D();
    for (let i = 0; i < 24; i++) {
        const pt = lrtCurve.getPoint(i / 23);
        pDummy.position.set(pt.x, 4.0, pt.z);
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
        const canopy = new THREE.Mesh(new THREE.BoxGeometry(9, 1.2, 34), stationMat);
        canopy.position.set(pt.x, 12.8, pt.z);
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
        k1.position.set(0, 0, 16.5);
        mid.position.set(0, 0, 0);
        k2.position.set(0, 0, -16.5);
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

    return {
        osm,
        lrtPos,
        resolveCollision,
        getChunkStats: () => ({ visible: visibleChunks, total: totalChunks }),
        update(dt, camera, px, pz, viewDist) {
            lrtProgress += dt * 0.022 * lrtDir;
            if (lrtProgress >= 0.96) { lrtProgress = 0.96; lrtDir = -1; }
            if (lrtProgress <= 0.04) { lrtProgress = 0.04; lrtDir = 1; }
            const pt = lrtCurve.getPoint(lrtProgress);
            const tan = lrtCurve.getTangent(lrtProgress);
            trainGroup.position.set(pt.x, 9.2, pt.z);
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
                bulbMat.emissiveIntensity = 3.2;
                poolMat.opacity = 0.88;
                mainRoadMat.roughness = 0.36;
                mainRoadMat.metalness = 0.38;
                buildingsMat.emissiveIntensity = 0.95; // glowing lit windows at night!
                groundMat.color.setHex(0x2d3a35);
            } else if (mode === 'sunset') {
                bulbMat.emissiveIntensity = 1.6;
                poolMat.opacity = 0.46;
                mainRoadMat.roughness = 0.58;
                mainRoadMat.metalness = 0.24;
                buildingsMat.emissiveIntensity = 0.42;
                groundMat.color.setHex(0xb4aca5);
            } else {
                bulbMat.emissiveIntensity = 0.0;
                poolMat.opacity = 0.0;
                mainRoadMat.roughness = 0.82;
                mainRoadMat.metalness = 0.1;
                buildingsMat.emissiveIntensity = 0.0;
                groundMat.color.setHex(0xd0dad4);
            }
        },
    };
}

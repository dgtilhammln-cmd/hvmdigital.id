import * as THREE from 'three';

const TRAFFIC_PLAN = [
    { url: '/game/models/honda_beat.glb', road: 'Jalan Tunjungan', speed: 8.5, laneOffset: 3.1, dir: 1, startT: 0.15 },
    { url: '/game/models/honda_beat.glb', road: 'Jalan Tunjungan', speed: 9.2, laneOffset: -3.1, dir: -1, startT: 0.62 },
    { url: '/game/models/honda_beat.glb', road: 'Jalan Embong Malang', speed: 9.5, laneOffset: 3.4, dir: 1, startT: 0.28 },
    { url: '/game/models/honda_beat.glb', road: 'Jalan Bubutan', speed: 10.0, laneOffset: -3.4, dir: -1, startT: 0.5 },
    { url: '/game/models/angkot_kuning_hijau.glb', road: 'Jalan Tunjungan', speed: 7.4, laneOffset: 3.4, dir: 1, startT: 0.42 },
    { url: '/game/models/angkot_kuning_hijau.glb', road: 'Jalan Embong Malang', speed: 7.8, laneOffset: -3.6, dir: -1, startT: 0.72 },
    { url: '/game/models/angkot_kuning_hijau.glb', road: 'Jalan Praban', speed: 7.0, laneOffset: 3.0, dir: 1, startT: 0.35 },
    { url: '/game/models/bus_tingkat_surabaya.glb', road: 'Jalan Tunjungan', speed: 6.2, laneOffset: -3.6, dir: -1, startT: 0.28 },
    { url: '/game/models/mobil_patroli_pjr.glb', road: 'Jalan Jenderal Basuki Rachmat', speed: 9.8, laneOffset: 3.6, dir: 1, startT: 0.4 },
];

function buildLongestRoadCurve(osm, roadName) {
    const matches = osm.roads.filter((r) => r.name === roadName && r.pts.length >= 2);
    if (!matches.length) return null;
    matches.sort((a, b) => b.pts.length - a.pts.length);
    const pts = matches[0].pts.map(([x, z]) => new THREE.Vector3(x, 0.1, z));
    return new THREE.CatmullRomCurve3(pts, false, 'catmullrom', 0.25);
}

function prepNpcModel(sceneClone) {
    const group = new THREE.Group();
    const m = sceneClone.clone(true);
    m.rotation.y = Math.PI; // align +Z model front to -Z forward helper
    m.updateMatrixWorld(true);
    const box = new THREE.Box3().setFromObject(m);
    if (isFinite(box.min.y)) m.position.y -= box.min.y;

    const headMats = [];
    const tailMats = [];
    m.traverse((o) => {
        if (!o.isMesh || !o.material || Array.isArray(o.material)) return;
        const mn = (o.material.name || '').toLowerCase();
        const on = (o.name || '').toLowerCase();
        if (mn.includes('head') || on.includes('lamp_head')) {
            o.material = o.material.clone();
            o.material.emissive = new THREE.Color(0xfff5d6);
            o.material.emissiveIntensity = 0;
            headMats.push(o.material);
        } else if (mn.includes('tail') || mn.includes('brake') || on.includes('lamp_tail') || on.includes('lamp_brake')) {
            o.material = o.material.clone();
            o.material.emissive = new THREE.Color(0xff2222);
            o.material.emissiveIntensity = 0;
            tailMats.push(o.material);
        }
    });

    group.add(m);
    return { group, headMats, tailMats };
}

export async function spawnTraffic(scene, osm, gltfLoader) {
    // Load each unique GLB only once
    const uniqueUrls = [...new Set(TRAFFIC_PLAN.map((p) => p.url))];
    const protoMap = new Map();
    await Promise.all(
        uniqueUrls.map(async (url) => {
            try {
                const gltf = await gltfLoader.loadAsync(url);
                protoMap.set(url, gltf.scene);
            } catch (e) {
                console.warn('Traffic GLB skip:', url, e);
            }
        })
    );

    const curveCache = new Map();
    const agents = [];

    for (const plan of TRAFFIC_PLAN) {
        const proto = protoMap.get(plan.url);
        if (!proto) continue;
        if (!curveCache.has(plan.road)) {
            curveCache.set(plan.road, buildLongestRoadCurve(osm, plan.road));
        }
        const curve = curveCache.get(plan.road);
        if (!curve) continue;
        const totalLen = Math.max(20, curve.getLength());
        const npc = prepNpcModel(proto);
        scene.add(npc.group);
        agents.push({
            ...npc,
            curve,
            totalLen,
            speed: plan.speed,
            laneOffset: plan.laneOffset,
            dir: plan.dir,
            t: plan.startT,
        });
    }

    const pt = new THREE.Vector3();
    const tan = new THREE.Vector3();

    return {
        count: agents.length,
        setNightMode(mode) {
            const on = mode !== 'day';
            for (const a of agents) {
                for (const m of a.headMats) m.emissiveIntensity = on ? 2.1 : 0;
                for (const m of a.tailMats) m.emissiveIntensity = on ? 1.8 : 0;
            }
        },
        update(dt) {
            for (const a of agents) {
                a.t += (a.speed * dt * a.dir) / a.totalLen;
                if (a.t > 0.98) { a.t = 0.02; }
                if (a.t < 0.02) { a.t = 0.98; }
                a.curve.getPointAt(a.t, pt);
                a.curve.getTangentAt(a.t, tan);
                const nx = -tan.z;
                const nz = tan.x;
                a.group.position.set(pt.x + nx * a.laneOffset, 0.1, pt.z + nz * a.laneOffset);
                const fx = tan.x * a.dir;
                const fz = tan.z * a.dir;
                // Model forward is -Z
                a.group.rotation.y = Math.atan2(-fx, -fz);
            }
        },
    };
}

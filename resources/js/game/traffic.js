import * as THREE from 'three';

const TRAFFIC_PLAN = [
    // Jl. Tunjungan (staggered lanes, both directions)
    { url: '/game/models/honda_beat.glb', road: 'Jalan Tunjungan', speed: 8.6, laneOffset: 3.1, dir: 1, startT: 0.12 },
    { url: '/game/models/angkot_kuning_hijau.glb', road: 'Jalan Tunjungan', speed: 7.4, laneOffset: 3.4, dir: 1, startT: 0.42 },
    { url: '/game/models/honda_beat.glb', road: 'Jalan Tunjungan', speed: 9.0, laneOffset: 3.1, dir: 1, startT: 0.72 },
    { url: '/game/models/bus_tingkat_surabaya.glb', road: 'Jalan Tunjungan', speed: 6.4, laneOffset: -3.6, dir: -1, startT: 0.25 },
    { url: '/game/models/honda_beat.glb', road: 'Jalan Tunjungan', speed: 9.2, laneOffset: -3.1, dir: -1, startT: 0.58 },
    { url: '/game/models/angkot_kuning_hijau.glb', road: 'Jalan Tunjungan', speed: 7.6, laneOffset: -3.5, dir: -1, startT: 0.85 },

    // Jl. Embong Malang (JW Marriott corridor)
    { url: '/game/models/honda_beat.glb', road: 'Jalan Embong Malang', speed: 9.5, laneOffset: 3.4, dir: 1, startT: 0.2 },
    { url: '/game/models/angkot_kuning_hijau.glb', road: 'Jalan Embong Malang', speed: 7.8, laneOffset: -3.6, dir: -1, startT: 0.65 },

    // Jl. Bubutan (BG Junction corridor)
    { url: '/game/models/honda_beat.glb', road: 'Jalan Bubutan', speed: 9.8, laneOffset: -3.4, dir: -1, startT: 0.35 },
    { url: '/game/models/angkot_kuning_hijau.glb', road: 'Jalan Bubutan', speed: 7.6, laneOffset: 3.5, dir: 1, startT: 0.7 },

    // Jl. Praban & Jl. Basuki Rachmat
    { url: '/game/models/angkot_kuning_hijau.glb', road: 'Jalan Praban', speed: 7.0, laneOffset: 3.0, dir: 1, startT: 0.35 },
    { url: '/game/models/mobil_patroli_pjr.glb', road: 'Jalan Jenderal Basuki Rachmat', speed: 9.6, laneOffset: 3.6, dir: 1, startT: 0.4 },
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
    m.rotation.y = Math.PI;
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
    let isNight = true;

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
            road: plan.road,
            curve,
            totalLen,
            maxSpeed: plan.speed,
            curSpeed: plan.speed,
            laneOffset: plan.laneOffset,
            dir: plan.dir,
            t: plan.startT,
            x: 0,
            z: 0,
            fx: 0,
            fz: -1,
            stuckTime: 0,
            braking: false,
        });
    }

    const pt = new THREE.Vector3();
    const tan = new THREE.Vector3();

    // Seed initial world positions before first sensor pass
    for (const a of agents) {
        a.curve.getPointAt(a.t, pt);
        a.curve.getTangentAt(a.t, tan);
        a.x = pt.x + (-tan.z) * a.laneOffset;
        a.z = pt.z + tan.x * a.laneOffset;
        a.fx = tan.x * a.dir;
        a.fz = tan.z * a.dir;
    }

    return {
        count: agents.length,
        setNightMode(mode) {
            isNight = mode !== 'day';
            for (const a of agents) {
                for (const m of a.headMats) m.emissiveIntensity = isNight ? 2.1 : 0;
            }
        },
        update(dt, playerX, playerZ, viewDist = 320) {
            const cullDistSq = (viewDist + 70) * (viewDist + 70);

            for (let i = 0; i < agents.length; i++) {
                const a = agents[i];

                // 1. Safe-following sensor: check gap to nearest vehicle ahead (NPC or Player)
                let minGap = 999;

                // Check other NPCs on same road & direction
                for (let j = 0; j < agents.length; j++) {
                    if (i === j) continue;
                    const b = agents[j];
                    if (b.road !== a.road || b.dir !== a.dir) continue;
                    const dx = b.x - a.x;
                    const dz = b.z - a.z;
                    const fwd = dx * a.fx + dz * a.fz;
                    const lat = Math.abs(-dx * a.fz + dz * a.fx);
                    if (fwd > 0 && fwd < 22 && lat < 3.0) {
                        if (fwd < minGap) minGap = fwd;
                    }
                }

                // Check player vehicle ahead in cone
                if (typeof playerX === 'number' && typeof playerZ === 'number') {
                    const dx = playerX - a.x;
                    const dz = playerZ - a.z;
                    const fwd = dx * a.fx + dz * a.fz;
                    const lat = Math.abs(-dx * a.fz + dz * a.fx);
                    if (fwd > 0 && fwd < 18 && lat < 3.2) {
                        if (fwd < minGap) minGap = fwd;
                    }
                }

                // 2. Smooth speed control + brake light state
                let targetSpeed = a.maxSpeed;
                if (minGap < 8.5) {
                    targetSpeed = 0;
                    a.braking = true;
                } else if (minGap < 16.5) {
                    targetSpeed = a.maxSpeed * ((minGap - 8.5) / 8.0);
                    a.braking = true;
                } else {
                    a.braking = false;
                }
                const rate = targetSpeed < a.curSpeed ? 5.2 : 2.6;
                a.curSpeed += (targetSpeed - a.curSpeed) * Math.min(1, dt * rate);

                // 3. Anti-gridlock stuck escape (> 10s stopped -> recycle to far start of road)
                if (a.curSpeed < 0.35) {
                    a.stuckTime += dt;
                    if (a.stuckTime > 10) {
                        a.t = a.dir > 0 ? 0.02 : 0.98;
                        a.stuckTime = 0;
                        a.curSpeed = a.maxSpeed * 0.6;
                    }
                } else {
                    a.stuckTime = 0;
                }

                // 4. Advance along curve
                a.t += (a.curSpeed * dt * a.dir) / a.totalLen;
                if (a.t > 0.98) a.t = 0.02;
                if (a.t < 0.02) a.t = 0.98;

                a.curve.getPointAt(a.t, pt);
                a.curve.getTangentAt(a.t, tan);
                a.x = pt.x + (-tan.z) * a.laneOffset;
                a.z = pt.z + tan.x * a.laneOffset;
                a.fx = tan.x * a.dir;
                a.fz = tan.z * a.dir;

                a.group.position.set(a.x, 0.1, a.z);
                a.group.rotation.y = Math.atan2(-a.fx, -a.fz);

                // 5. Brake lights glow even in daytime when stopping!
                const tailGlow = a.braking ? 2.8 : isNight ? 1.5 : 0;
                for (const m of a.tailMats) m.emissiveIntensity = tailGlow;

                // 6. Distance culling to save mobile GPU draw calls
                if (typeof playerX === 'number' && typeof playerZ === 'number') {
                    const pdx = a.x - playerX;
                    const pdz = a.z - playerZ;
                    a.group.visible = (pdx * pdx + pdz * pdz) <= cullDistSq;
                }
            }
        },
    };
}

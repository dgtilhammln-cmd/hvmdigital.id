import * as THREE from 'three';
import { buildScooterRider } from './characters.js';

export const VEHICLE_SPECS = {
    beat: {
        label: 'Beat',
        url: '/game/models/honda_beat.glb',
        maxSpeed: 16,
        accel: 11,
        turnRate: 2.4,
        camDist: 5.5,
        camHeight: 2.7,
        wheelRadius: 0.24,
        hasSiren: false,
        facingOffset: Math.PI, // GLB faces -Z by default; flip so +Z is forward helper
    },
    angkot: {
        label: 'Angkot',
        url: '/game/models/angkot_kuning_hijau.glb',
        maxSpeed: 15,
        accel: 9,
        turnRate: 2.0,
        camDist: 8.5,
        camHeight: 3.8,
        wheelRadius: 0.31,
        hasSiren: false,
        facingOffset: Math.PI,
    },
    bus: {
        label: 'Bus Tingkat',
        url: '/game/models/bus_tingkat_surabaya.glb',
        maxSpeed: 13.5,
        accel: 6.5,
        turnRate: 1.35,
        camDist: 18,
        camHeight: 7.4,
        wheelRadius: 0.5,
        hasSiren: false,
        facingOffset: Math.PI,
    },
    pjr: {
        label: 'Patroli PJR',
        url: '/game/models/mobil_patroli_pjr.glb',
        maxSpeed: 21,
        accel: 13.5,
        turnRate: 2.2,
        camDist: 9.2,
        camHeight: 3.8,
        wheelRadius: 0.35,
        hasSiren: true,
        facingOffset: Math.PI,
    },
};

function collectMeshesByName(root, exactName) {
    const out = [];
    const obj = root.getObjectByName(exactName);
    if (obj) {
        obj.traverse((o) => {
            if (o.isMesh) out.push(o);
        });
    }
    return out;
}

function cloneMaterialSafe(mesh, emissiveColor) {
    if (!mesh || !mesh.material) return null;
    if (Array.isArray(mesh.material)) return null;
    mesh.material = mesh.material.clone();
    mesh.material.emissive = new THREE.Color(emissiveColor);
    mesh.material.emissiveIntensity = 0;
    return mesh.material;
}

export function setupVehicle(key, gltfScene) {
    const spec = VEHICLE_SPECS[key];
    const wrapper = new THREE.Group();
    const model = gltfScene;

    // All exported GLBs face +Z; flip model PI so vehicle forward aligns with -Z (behind-the-car chase cam)
    model.rotation.y = spec.facingOffset ?? Math.PI;

    // Ground cleanly to y = 0
    model.updateMatrixWorld(true);
    const box = new THREE.Box3().setFromObject(model);
    if (isFinite(box.min.y)) {
        model.position.y -= box.min.y;
    }

    // Cast/receive subtle shadows on body meshes
    model.traverse((o) => {
        if (o.isMesh) {
            o.castShadow = true;
            o.receiveShadow = true;
        }
    });

    wrapper.add(model);

    // Mount realistic seated 3D rider on Honda Beat scooter!
    let rider = null;
    if (key === 'beat') {
        rider = buildScooterRider();
        wrapper.add(rider.group);
    }

    // Collect lamp materials by both node name and material name for full compatibility
    const matMap = new Map();
    const addMat = (name, color) => {
        const meshes = collectMeshesByName(model, name);
        if (meshes.length > 0) {
            const list = [];
            for (const m of meshes) {
                const cloned = cloneMaterialSafe(m, color);
                if (cloned) list.push(cloned);
            }
            if (list.length) matMap.set(name, list);
        }
    };

    // Common & vehicle-specific lamps
    addMat('Lamp_Head', 0xfff8e7);
    addMat('Lamp_DRL', 0xffffff);
    addMat('Lamp_Tail', 0xff2222);
    addMat('Lamp_Brake', 0xff1111);
    addMat('Lamp_Speedo', 0x66ddff);
    addMat('Lamp_Sein_DepanKiri', 0xff8c00);
    addMat('Lamp_Sein_DepanKanan', 0xff8c00);
    addMat('Lamp_Sein_BelakangKiri', 0xff8c00);
    addMat('Lamp_Sein_BelakangKanan', 0xff8c00);
    addMat('Lamp_Sein_L', 0xff8c00);
    addMat('Lamp_Sein_R', 0xff8c00);
    addMat('Lamp_Sein_Spion_L', 0xff8c00);
    addMat('Lamp_Sein_Spion_R', 0xff8c00);
    addMat('Sein_FL', 0xff8800);
    addMat('Sein_FR', 0xff8800);
    addMat('Sein_RL', 0xff8800);
    addMat('Sein_RR', 0xff8800);
    addMat('Lamp_Rotator_L', 0x1d4ed8);
    addMat('Lamp_Rotator_R', 0xef4444);

    // Fallback: match by material name (for PJR/Bus/Angkot if lamp mesh name differs)
    model.traverse((o) => {
        if (!o.isMesh || !o.material || Array.isArray(o.material)) return;
        const mn = o.material.name || '';
        if (mn.startsWith('Lamp_') && !matMap.has(mn)) {
            const col = mn.includes('Rotator_L')
                ? 0x2563eb
                : mn.includes('Rotator_R')
                ? 0xef4444
                : mn.includes('Sein')
                ? 0xff8c00
                : mn.includes('Brake') || mn.includes('Tail')
                ? 0xff1515
                : 0xfff8e7;
            const cloned = cloneMaterialSafe(o, col);
            if (cloned) matMap.set(mn, [cloned]);
        }
    });

    const setLamp = (name, intensity) => {
        const list = matMap.get(name);
        if (!list) return;
        for (const m of list) m.emissiveIntensity = intensity;
    };

    // Collect wheels & steer
    const wheels = [];
    const frontSteerNodes = [];
    model.traverse((o) => {
        const n = o.name || '';
        if (/^Wheel_(F|R|FL|FR|RL|RR|R1L|R1R|R2L|R2R)$/.test(n)) {
            wheels.push(o);
        }
        if (n === 'Steer') frontSteerNodes.push(o);
    });

    // Soft additive radial glow texture for ground reflections (0 extra dynamic PointLights!)
    const makeGlowTex = (r, g, b, a = 0.85) => {
        const c = document.createElement('canvas');
        c.width = 128; c.height = 128;
        const ctx = c.getContext('2d');
        const gr = ctx.createRadialGradient(64, 64, 4, 64, 64, 62);
        gr.addColorStop(0, `rgba(${r},${g},${b},${a})`);
        gr.addColorStop(0.45, `rgba(${r},${g},${b},${a * 0.38})`);
        gr.addColorStop(1, `rgba(${r},${g},${b},0)`);
        ctx.fillStyle = gr;
        ctx.fillRect(0, 0, 128, 128);
        const tex = new THREE.CanvasTexture(c);
        tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    };
    const makeGroundGlow = (w, h, r, g, b, x, z, a = 0.85) => {
        const geo = new THREE.PlaneGeometry(w, h);
        geo.rotateX(-Math.PI / 2);
        const mat = new THREE.MeshBasicMaterial({
            map: makeGlowTex(r, g, b, a),
            transparent: true,
            opacity: 0,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
        });
        const mesh = new THREE.Mesh(geo, mat);
        mesh.position.set(x, 0.035, z);
        wrapper.add(mesh);
        return mat;
    };

    // Attach 1 crisp headlight spotlight + additive asphalt light pools (front, brake, sein L/R)
    const size = new THREE.Vector3();
    new THREE.Box3().setFromObject(model).getSize(size);
    const beam = new THREE.SpotLight(0xfff4d6, 0, 48, Math.PI / 4.6, 0.52, 1.25);
    beam.position.set(0, Math.min(size.y * 0.55, 1.4), -size.z * 0.45);
    const beamTarget = new THREE.Object3D();
    beamTarget.position.set(0, 0.15, -size.z * 0.45 - 18);
    wrapper.add(beam, beamTarget);
    beam.target = beamTarget;

    const headPool = makeGroundGlow(size.x * 3.4, 15, 255, 244, 210, 0, -size.z * 0.5 - 6.0, 0.72);
    const brakePool = makeGroundGlow(size.x * 2.5, 5.2, 255, 32, 32, 0, size.z * 0.5 + 1.8, 0.82);
    const seinLPool = makeGroundGlow(4.2, 6.2, 255, 148, 0, -size.x * 0.65 - 0.9, 0, 0.78);
    const seinRPool = makeGroundGlow(4.2, 6.2, 255, 148, 0, size.x * 0.65 + 0.9, 0, 0.78);

    // Optional blue/red police glow light + asphalt pool for PJR
    let sirenLight = null;
    let sirenPool = null;
    if (spec.hasSiren) {
        sirenLight = new THREE.PointLight(0x2563eb, 0, 22, 1.4);
        sirenLight.position.set(0, size.y + 0.5, 0);
        wrapper.add(sirenLight);
        sirenPool = makeGroundGlow(11, 11, 37, 99, 235, 0, 0, 0.65);
    }

    const state = {
        head: false,
        brake: false,
        seinL: false,
        seinR: false,
        siren: false,
    };

    return {
        key,
        spec,
        root: wrapper,
        state,
        update(dt, t, speed, steerInput) {
            // Wheel spin
            const spinDelta = (speed / spec.wheelRadius) * dt;
            for (const w of wheels) {
                w.rotation.x -= spinDelta;
            }
            for (const s of frontSteerNodes) {
                s.rotation.y = THREE.MathUtils.lerp(s.rotation.y, steerInput * 0.55, 0.2);
            }
            if (rider) {
                rider.headPivot.rotation.y = THREE.MathUtils.lerp(rider.headPivot.rotation.y, steerInput * 0.32, 0.16);
                rider.group.rotation.z = THREE.MathUtils.lerp(rider.group.rotation.z, -steerInput * 0.08, 0.14);
            }

            const blink = (t * 1.5) % 1 < 0.5;
            const lOn = state.seinL && blink;
            const rOn = state.seinR && blink;

            setLamp('Lamp_Head', state.head ? 2.0 : 0);
            setLamp('Lamp_DRL', state.head ? 1.4 : 0.6);
            setLamp('Lamp_Speedo', state.head ? 1.2 : 0.2);
            setLamp('Lamp_Tail', state.brake ? 2.0 : state.head ? 0.7 : 0);
            setLamp('Lamp_Brake', state.brake ? 2.8 : state.head ? 0.55 : 0);

            setLamp('Sein_FL', lOn ? 2.4 : 0);
            setLamp('Sein_RL', lOn ? 2.4 : 0);
            setLamp('Sein_FR', rOn ? 2.4 : 0);
            setLamp('Sein_RR', rOn ? 2.4 : 0);

            setLamp('Lamp_Sein_DepanKiri', lOn ? 2.2 : 0);
            setLamp('Lamp_Sein_BelakangKiri', lOn ? 2.2 : 0);
            setLamp('Lamp_Sein_DepanKanan', rOn ? 2.2 : 0);
            setLamp('Lamp_Sein_BelakangKanan', rOn ? 2.2 : 0);

            setLamp('Lamp_Sein_L', lOn ? 2.2 : 0);
            setLamp('Lamp_Sein_Spion_L', lOn ? 2.2 : 0);
            setLamp('Lamp_Sein_R', rOn ? 2.2 : 0);
            setLamp('Lamp_Sein_Spion_R', rOn ? 2.2 : 0);

            beam.intensity = state.head ? 34 : 0;
            headPool.opacity = state.head ? 0.58 : 0;
            brakePool.opacity = state.brake ? 0.85 : state.head ? 0.28 : 0;
            seinLPool.opacity = lOn ? 0.72 : 0;
            seinRPool.opacity = rOn ? 0.72 : 0;

            if (spec.hasSiren && sirenLight) {
                const rot = (t * 4.5) % 1 < 0.5;
                setLamp('Lamp_Rotator_L', state.siren && rot ? 3.2 : 0);
                setLamp('Lamp_Rotator_R', state.siren && !rot ? 3.2 : 0);
                sirenLight.intensity = state.siren ? 18 : 0;
                sirenLight.color.setHex(rot ? 0x2563eb : 0xef4444);
                if (sirenPool) {
                    sirenPool.opacity = state.siren ? 0.55 : 0;
                    sirenPool.color.setHex(rot ? 0x3b82f6 : 0xf87171);
                }
            }
        },
    };
}

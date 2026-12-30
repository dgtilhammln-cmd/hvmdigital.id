import * as THREE from 'three';

const CHARACTER_SPECS = [
    {
        id: 'jukir',
        label: 'Jukir Tunjungan',
        faceUrl: '/game/faces/pria_default.webp',
        fullWrap: false,
        shirt: 0xf97316, // Rompi oranye neon Jukir
        pants: 0x1e293b,
        skin: 0xc99672,
        hair: 0x18181b,
        hijab: false,
        x: 162, z: -28, yaw: 1.1,
    },
    {
        id: 'hijab',
        label: 'Pengunjung Hijab',
        faceUrl: '/game/faces/hijab_default.webp',
        fullWrap: false,
        shirt: 0xf1f5f9, // Kemeja putih sesuai atlas
        pants: 0x1f2937, // Celana hitam sesuai atlas
        skin: 0xe3b89b,
        hair: 0xd6cfc7,
        hijab: true,
        x: 163.5, z: -34, yaw: 0.7,
    },
    {
        id: 'npc_01',
        label: 'Warga Tunjungan',
        faceUrl: '/game/faces/npc_pria_01.webp',
        fullWrap: true,
        shirt: 0xffffff,
        pants: 0x111827,
        skin: 0xc68e68,
        hair: 0x2b2420,
        hijab: false,
        x: 158, z: -39, yaw: 0.5,
    },
    {
        id: 'npc_02',
        label: 'Driver Ojol',
        faceUrl: '/game/faces/npc_pria_02.webp',
        fullWrap: true,
        shirt: 0x15803d,
        pants: 0x0f172a,
        skin: 0xc89270,
        hair: 0x171717,
        hijab: false,
        x: 154, z: -33, yaw: 1.4,
    },
    {
        id: 'npc_03',
        label: 'Pengunjung Siola',
        faceUrl: '/game/faces/npc_pria_03.webp',
        fullWrap: true,
        shirt: 0x1d4ed8,
        pants: 0x1e293b,
        skin: 0xd8a888,
        hair: 0x171717,
        hijab: false,
        x: 156, z: -26, yaw: 1.8,
    },
    {
        id: 'npc_04',
        label: 'Penikmat Kopi',
        faceUrl: '/game/faces/npc_pria_04.webp',
        fullWrap: true,
        shirt: 0x334155,
        pants: 0x0f172a,
        skin: 0xc28a66,
        hair: 0x1c1917,
        hijab: false,
        x: 165, z: -42, yaw: 0.3,
    },
];

function makeNameplate(text) {
    const c = document.createElement('canvas');
    c.width = 256;
    c.height = 56;
    const ctx = c.getContext('2d');
    ctx.fillStyle = 'rgba(11, 20, 17, 0.78)';
    ctx.beginPath();
    ctx.roundRect(8, 8, 240, 40, 20);
    ctx.fill();
    ctx.strokeStyle = 'rgba(126, 232, 75, 0.65)';
    ctx.lineWidth = 2.5;
    ctx.stroke();
    ctx.fillStyle = '#f8fafc';
    ctx.font = 'bold 20px sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(text, 128, 29);

    const tex = new THREE.CanvasTexture(c);
    tex.colorSpace = THREE.SRGBColorSpace;
    const sprite = new THREE.Sprite(new THREE.SpriteMaterial({ map: tex, transparent: true, depthTest: true }));
    sprite.scale.set(1.65, 0.36, 1);
    return sprite;
}

function buildHumanoid(spec, texLoader) {
    const group = new THREE.Group();

    const skinMat = new THREE.MeshStandardMaterial({ color: spec.skin, roughness: 0.8 });
    const shirtMat = new THREE.MeshStandardMaterial({ color: spec.shirt, roughness: 0.85 });
    const pantsMat = new THREE.MeshStandardMaterial({ color: spec.pants, roughness: 0.9 });
    const shoeMat = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.85 });

    // Legs (with pivots at hip for clean walking swing)
    const legGeo = new THREE.BoxGeometry(0.16, 0.68, 0.17);
    const shoeGeo = new THREE.BoxGeometry(0.17, 0.11, 0.28);

    const makeLeg = (xOff) => {
        const pivot = new THREE.Group();
        pivot.position.set(xOff, 0.78, 0);
        const leg = new THREE.Mesh(legGeo, pantsMat);
        leg.position.y = -0.34;
        leg.castShadow = true;
        const shoe = new THREE.Mesh(shoeGeo, shoeMat);
        shoe.position.set(0, -0.72, 0.05);
        pivot.add(leg, shoe);
        return pivot;
    };
    const legL = makeLeg(-0.11);
    const legR = makeLeg(0.11);
    group.add(legL, legR);

    // Torso
    const torso = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.56, 0.24), shirtMat);
    torso.position.y = 1.08;
    torso.castShadow = true;
    group.add(torso);

    // Neck
    const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.065, 0.075, 0.12, 8), skinMat);
    neck.position.y = 1.39;
    group.add(neck);

    // Arms (with pivots at shoulder)
    const armGeo = new THREE.BoxGeometry(0.12, 0.52, 0.13);
    const handGeo = new THREE.SphereGeometry(0.065, 8, 8);
    const makeArm = (xOff) => {
        const pivot = new THREE.Group();
        pivot.position.set(xOff, 1.32, 0);
        const sleeve = new THREE.Mesh(armGeo, spec.hijab ? shirtMat : skinMat);
        sleeve.position.y = -0.26;
        sleeve.castShadow = true;
        const hand = new THREE.Mesh(handGeo, skinMat);
        hand.position.y = -0.54;
        pivot.add(sleeve, hand);
        return pivot;
    };
    const armL = makeArm(-0.28);
    const armR = makeArm(0.28);
    group.add(armL, armR);

    // Head with real WebP face wrap
    const headPivot = new THREE.Group();
    headPivot.position.y = 1.59;
    const faceTex = texLoader.load(spec.faceUrl);
    faceTex.colorSpace = THREE.SRGBColorSpace;

    if (spec.fullWrap) {
        // Full 360 cylindrical UV photo wrap onto oval low-poly head
        const headGeo = new THREE.SphereGeometry(0.165, 18, 16);
        headGeo.scale(0.92, 1.12, 0.96);
        const head = new THREE.Mesh(headGeo, new THREE.MeshStandardMaterial({ map: faceTex, roughness: 0.72 }));
        // Align front face (+Z)
        head.rotation.y = -Math.PI / 2;
        head.castShadow = true;
        headPivot.add(head);
    } else {
        // Cropped front face onto head sphere + back hair/hijab cap
        const headGeo = new THREE.SphereGeometry(0.16, 16, 14);
        headGeo.scale(0.94, 1.1, 0.95);
        const baseMat = new THREE.MeshStandardMaterial({ color: spec.hijab ? 0xd9d2c9 : spec.hair, roughness: 0.85 });
        const head = new THREE.Mesh(headGeo, baseMat);
        head.castShadow = true;
        headPivot.add(head);

        // Front curved face patch
        const facePatchGeo = new THREE.SphereGeometry(0.164, 14, 12, Math.PI * 0.12, Math.PI * 0.76, Math.PI * 0.12, Math.PI * 0.76);
        facePatchGeo.scale(0.94, 1.1, 0.95);
        const facePatch = new THREE.Mesh(facePatchGeo, new THREE.MeshStandardMaterial({ map: faceTex, roughness: 0.72 }));
        facePatch.rotation.y = 0;
        headPivot.add(facePatch);

        if (spec.hijab) {
            // Soft hijab drape around neck/shoulders
            const drape = new THREE.Mesh(new THREE.ConeGeometry(0.24, 0.28, 12), baseMat);
            drape.position.y = -0.14;
            headPivot.add(drape);
        }
    }
    group.add(headPivot);

    // Floating nameplate
    const plate = makeNameplate(spec.label);
    plate.position.y = 2.02;
    group.add(plate);

    group.position.set(spec.x, 0, spec.z);
    group.rotation.y = spec.yaw;

    return {
        group,
        phase: Math.random() * Math.PI * 2,
        animate(t) {
            const p = t * 1.9 + this.phase;
            const idle = Math.sin(p) * 0.06;
            armL.rotation.x = idle;
            armR.rotation.x = -idle;
            legL.rotation.x = -idle * 0.4;
            legR.rotation.x = idle * 0.4;
            headPivot.rotation.y = Math.sin(t * 0.8 + this.phase) * 0.18;
            torso.position.y = 1.08 + Math.abs(Math.sin(p)) * 0.012;
        },
    };
}

export function spawnStreetCharacters(scene) {
    const texLoader = new THREE.TextureLoader();
    const list = [];
    for (const spec of CHARACTER_SPECS) {
        const ch = buildHumanoid(spec, texLoader);
        scene.add(ch.group);
        list.push(ch);
    }
    return {
        count: list.length,
        update(t) {
            for (const ch of list) ch.animate(t);
        },
    };
}

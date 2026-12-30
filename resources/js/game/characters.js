import * as THREE from 'three';

const CHARACTER_SPECS = [
    {
        id: 'jukir',
        faceUrl: '/game/faces/pria_default.webp',
        fullWrap: false,
        shirt: 0xf97316,
        pants: 0x1e293b,
        skin: 0xc99672,
        hair: 0x18181b,
        hijab: false,
        x: 124.2, z: -72.0, yaw: 1.1,
    },
    {
        id: 'hijab',
        faceUrl: '/game/faces/hijab_default.webp',
        fullWrap: false,
        shirt: 0xf1f5f9,
        pants: 0x1f2937,
        skin: 0xe3b89b,
        hair: 0xd6cfc7,
        hijab: true,
        x: 141.0, z: -64.5, yaw: -1.8,
    },
    {
        id: 'npc_01',
        faceUrl: '/game/faces/npc_pria_01.webp',
        fullWrap: true,
        shirt: 0xf8fafc,
        pants: 0x1f2937,
        skin: 0xc68e68,
        hair: 0x2b2420,
        hijab: false,
        x: 138.0, z: -58.0, yaw: -2.0,
    },
    {
        id: 'npc_02',
        faceUrl: '/game/faces/npc_pria_02.webp',
        fullWrap: true,
        shirt: 0x15803d,
        pants: 0x0f172a,
        skin: 0xc89270,
        hair: 0x171717,
        hijab: false,
        x: 127.0, z: -64.0, yaw: 1.2,
    },
    {
        id: 'npc_03',
        faceUrl: '/game/faces/npc_pria_03.webp',
        fullWrap: true,
        shirt: 0x1d4ed8,
        pants: 0x1e293b,
        skin: 0xd8a888,
        hair: 0x171717,
        hijab: false,
        x: 145.5, z: -53.0, yaw: -1.9,
    },
    {
        id: 'npc_04',
        faceUrl: '/game/faces/npc_pria_04.webp',
        fullWrap: true,
        shirt: 0x334155,
        pants: 0x0f172a,
        skin: 0xc28a66,
        hair: 0x1c1917,
        hijab: false,
        x: 131.5, z: -53.0, yaw: 1.3,
    },
];

function buildSculptedHumanoid(spec, texLoader, seated = false) {
    const group = new THREE.Group();

    const skinMat = new THREE.MeshStandardMaterial({ color: spec.skin, roughness: 0.72 });
    const shirtMat = new THREE.MeshStandardMaterial({ color: spec.shirt, roughness: 0.82 });
    const pantsMat = new THREE.MeshStandardMaterial({ color: spec.pants, roughness: 0.88 });
    const shoeMat = new THREE.MeshStandardMaterial({ color: 0x1c1917, roughness: 0.82 });
    const hairMat = new THREE.MeshStandardMaterial({ color: spec.hijab ? 0xd9d2c9 : spec.hair, roughness: 0.85 });

    // Natural pelvis / hips
    const hips = new THREE.Mesh(new THREE.CapsuleGeometry(0.14, 0.08, 6, 12), pantsMat);
    hips.scale.set(1.12, 0.85, 0.78);
    hips.position.y = seated ? 0.06 : 0.84;
    hips.castShadow = true;
    group.add(hips);

    // Tapered organic torso (chest broader than waist)
    const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.195, 0.145, 0.44, 12), shirtMat);
    torso.scale.set(1.05, 1.0, 0.68);
    torso.position.y = seated ? 0.30 : 1.12;
    torso.rotation.x = seated ? -0.14 : 0;
    torso.castShadow = true;
    group.add(torso);

    // Smooth rounded shoulder cap
    const shoulders = new THREE.Mesh(new THREE.CapsuleGeometry(0.085, 0.28, 6, 12), shirtMat);
    shoulders.rotation.z = Math.PI / 2;
    shoulders.scale.set(1.0, 1.0, 0.92);
    shoulders.position.set(0, seated ? 0.48 : 1.31, seated ? -0.02 : 0);
    shoulders.castShadow = true;
    group.add(shoulders);

    // Natural neck
    const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.056, 0.066, 0.11, 10), skinMat);
    neck.position.set(0, seated ? 0.56 : 1.40, seated ? -0.03 : 0);
    group.add(neck);

    // Legs (smooth tapered thigh + calf + rounded shoe)
    const makeLeg = (xOff) => {
        const pivot = new THREE.Group();
        pivot.position.set(xOff, seated ? 0.04 : 0.82, 0);

        const thigh = new THREE.Mesh(new THREE.CapsuleGeometry(0.078, 0.28, 5, 10), pantsMat);
        thigh.position.y = -0.20;
        thigh.castShadow = true;
        pivot.add(thigh);

        const calfPivot = new THREE.Group();
        calfPivot.position.set(0, -0.38, 0);
        const calf = new THREE.Mesh(new THREE.CapsuleGeometry(0.062, 0.28, 5, 10), pantsMat);
        calf.position.y = -0.18;
        calf.castShadow = true;
        const shoe = new THREE.Mesh(new THREE.CapsuleGeometry(0.056, 0.12, 5, 8), shoeMat);
        shoe.rotation.x = Math.PI / 2;
        shoe.scale.set(1.0, 1.0, 0.72);
        shoe.position.set(0, -0.37, 0.065);
        calfPivot.add(calf, shoe);
        pivot.add(calfPivot);

        if (seated) {
            // Forward-bent rider posture on scooter seat
            pivot.rotation.x = -1.28;
            pivot.rotation.z = xOff > 0 ? 0.18 : -0.18;
            calfPivot.rotation.x = 1.42;
        }
        return pivot;
    };
    const legL = makeLeg(-0.105);
    const legR = makeLeg(0.105);
    group.add(legL, legR);

    // Arms (smooth capsule upper arm + forearm + rounded hand)
    const makeArm = (xOff) => {
        const pivot = new THREE.Group();
        pivot.position.set(xOff, seated ? 0.48 : 1.30, seated ? -0.02 : 0);

        const upper = new THREE.Mesh(new THREE.CapsuleGeometry(0.056, 0.21, 5, 10), spec.hijab || seated ? shirtMat : shirtMat);
        upper.position.y = -0.14;
        upper.castShadow = true;
        pivot.add(upper);

        const forePivot = new THREE.Group();
        forePivot.position.set(0, -0.26, 0);
        const fore = new THREE.Mesh(new THREE.CapsuleGeometry(0.046, 0.20, 5, 10), spec.hijab ? shirtMat : skinMat);
        fore.position.y = -0.12;
        fore.castShadow = true;
        const hand = new THREE.Mesh(new THREE.SphereGeometry(0.048, 8, 8), skinMat);
        hand.position.y = -0.26;
        forePivot.add(fore, hand);
        pivot.add(forePivot);

        if (seated) {
            // Reaching forward to scooter handlebars
            pivot.rotation.x = -1.12;
            pivot.rotation.z = xOff > 0 ? -0.16 : 0.16;
            forePivot.rotation.x = -0.35;
        }
        return pivot;
    };
    const armL = makeArm(-0.235);
    const armR = makeArm(0.235);
    group.add(armL, armR);

    // Sculpted oval head + hair/hijab/helmet
    const headPivot = new THREE.Group();
    headPivot.position.set(0, seated ? 0.70 : 1.54, seated ? -0.04 : 0);

    const headGeo = new THREE.SphereGeometry(0.132, 18, 16);
    headGeo.scale(0.9, 1.12, 0.96);

    if (seated) {
        // Stylized rider with sleek matte helmet & visor
        const head = new THREE.Mesh(headGeo, skinMat);
        headPivot.add(head);
        const helmet = new THREE.Mesh(
            new THREE.SphereGeometry(0.155, 18, 14, 0, Math.PI * 2, 0, Math.PI * 0.66),
            new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.28, metalness: 0.35 })
        );
        helmet.position.y = 0.01;
        helmet.castShadow = true;
        const visor = new THREE.Mesh(
            new THREE.SphereGeometry(0.152, 14, 8, -0.85, 1.7, 0.78, 0.45),
            new THREE.MeshStandardMaterial({ color: 0x111827, roughness: 0.1, metalness: 0.85 })
        );
        visor.rotation.y = Math.PI / 2;
        headPivot.add(helmet, visor);
    } else if (spec.fullWrap && texLoader) {
        const faceTex = texLoader.load(spec.faceUrl);
        faceTex.colorSpace = THREE.SRGBColorSpace;
        const head = new THREE.Mesh(headGeo, new THREE.MeshStandardMaterial({ map: faceTex, roughness: 0.68 }));
        head.rotation.y = -Math.PI / 2;
        head.castShadow = true;
        headPivot.add(head);
    } else if (texLoader) {
        const faceTex = texLoader.load(spec.faceUrl);
        faceTex.colorSpace = THREE.SRGBColorSpace;
        const head = new THREE.Mesh(headGeo, hairMat);
        head.castShadow = true;
        headPivot.add(head);
        const patchGeo = new THREE.SphereGeometry(0.136, 16, 14, Math.PI * 0.14, Math.PI * 0.72, Math.PI * 0.14, Math.PI * 0.72);
        patchGeo.scale(0.9, 1.12, 0.96);
        const patch = new THREE.Mesh(patchGeo, new THREE.MeshStandardMaterial({ map: faceTex, roughness: 0.68 }));
        headPivot.add(patch);
        if (spec.hijab) {
            const drape = new THREE.Mesh(new THREE.CylinderGeometry(0.11, 0.18, 0.22, 14), hairMat);
            drape.position.y = -0.14;
            headPivot.add(drape);
        }
    }
    group.add(headPivot);

    return { group, headPivot, armL, armR, legL, legR, torso };
}

export function buildScooterRider() {
    const r = buildSculptedHumanoid({
        shirt: 0x0ea5e9,
        pants: 0x1e293b,
        skin: 0xc99672,
        hair: 0x18181b,
        hijab: false,
    }, null, true);
    // Seated properly facing -Z (same direction as flipped scooter!)
    r.group.rotation.y = Math.PI;
    r.group.position.set(0, 0.64, 0.12);
    return r;
}

export function spawnStreetCharacters(scene) {
    const texLoader = new THREE.TextureLoader();
    const list = [];
    for (const spec of CHARACTER_SPECS) {
        const ch = buildSculptedHumanoid(spec, texLoader, false);
        ch.group.position.set(spec.x, 0.05, spec.z);
        ch.group.rotation.y = spec.yaw;
        ch.phase = Math.random() * Math.PI * 2;
        scene.add(ch.group);
        list.push(ch);
    }
    return {
        count: list.length,
        update(t) {
            for (const ch of list) {
                const p = t * 1.9 + ch.phase;
                const idle = Math.sin(p) * 0.05;
                ch.armL.rotation.x = idle;
                ch.armR.rotation.x = -idle;
                ch.legL.rotation.x = -idle * 0.3;
                ch.legR.rotation.x = idle * 0.3;
                ch.headPivot.rotation.y = Math.sin(t * 0.8 + ch.phase) * 0.18;
            }
        },
    };
}

import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';
import { DRACOLoader } from 'three/examples/jsm/loaders/DRACOLoader.js';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';
import { EffectComposer } from 'three/examples/jsm/postprocessing/EffectComposer.js';
import { RenderPass } from 'three/examples/jsm/postprocessing/RenderPass.js';
import { UnrealBloomPass } from 'three/examples/jsm/postprocessing/UnrealBloomPass.js';
import { OutputPass } from 'three/examples/jsm/postprocessing/OutputPass.js';
import { buildOsmWorld, TELEPORT_POINTS, LRT_WAYPOINTS } from './osmWorld.js';
import { VEHICLE_SPECS, setupVehicle } from './vehicles.js';
import { spawnStreetCharacters } from './characters.js';
import { spawnTraffic } from './traffic.js';

const canvas = document.getElementById('game-canvas');
const loaderEl = document.getElementById('loader');
const loaderBar = document.getElementById('loader-bar');
const loaderStatus = document.getElementById('loader-status');
const hudSpeed = document.getElementById('hud-speed');
const hudLoc = document.getElementById('hud-loc');
const hudFps = document.getElementById('hud-fps');
const hudChunks = document.getElementById('hud-chunks');
const radarCanvas = document.getElementById('radar');
const radarCtx = radarCanvas.getContext('2d');

const setProgress = (pct, text) => {
    loaderBar.style.width = `${pct}%`;
    loaderStatus.textContent = text;
};

// Renderer
const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
renderer.setSize(window.innerWidth, window.innerHeight);
renderer.outputColorSpace = THREE.SRGBColorSpace;
renderer.toneMapping = THREE.ACESFilmicToneMapping;
renderer.toneMappingExposure = 1.05;
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;

const scene = new THREE.Scene();
const camera = new THREE.PerspectiveCamera(58, window.innerWidth / window.innerHeight, 0.4, 900);

// Selective Cinematic Bloom (sbysim-style glowing lamps, brake lights, windows, chevron arrows!)
const composer = new EffectComposer(renderer);
composer.addPass(new RenderPass(scene, camera));
const bloomPass = new UnrealBloomPass(
    new THREE.Vector2(window.innerWidth, window.innerHeight),
    0.16, // very subtle filmic glow (never glares asphalt or walls!)
    0.42,
    0.94  // strict threshold: only lamp bulbs, brake lights & bright window panes bloom
);
composer.addPass(bloomPass);
composer.addPass(new OutputPass());

// Environment reflections for metallic vehicles & glossy night asphalt
const pmrem = new THREE.PMREMGenerator(renderer);
scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
scene.environmentIntensity = 0.45;

// Lights
const hemi = new THREE.HemisphereLight(0xffe8d6, 0x3b4d44, 0.9);
scene.add(hemi);
const sun = new THREE.DirectionalLight(0xffcf99, 2.0);
sun.position.set(160, 210, -140);
sun.castShadow = true;
sun.shadow.mapSize.set(1024, 1024);
sun.shadow.camera.near = 20;
sun.shadow.camera.far = 700;
const sBound = 160;
sun.shadow.camera.left = -sBound;
sun.shadow.camera.right = sBound;
sun.shadow.camera.top = sBound;
sun.shadow.camera.bottom = -sBound;
scene.add(sun);

// View distance (chunk culling radius) matching linear far fog
let viewDistance = 300;
function updateFog() {
    if (timeMode === 'day') {
        scene.fog = new THREE.Fog(0xbad7e9, viewDistance * 0.34, viewDistance * 0.96);
    } else if (timeMode === 'night') {
        scene.fog = new THREE.Fog(0x162236, viewDistance * 0.24, viewDistance * 0.9);
    } else {
        scene.fog = new THREE.Fog(0xdfb3a4, viewDistance * 0.28, viewDistance * 0.94); // dusty peach-lavender dusk haze!
    }
}

// Atmospheric GLSL Gradient Sky Dome with drifting procedural clouds & night stars!
const skyUniforms = {
    topColor: { value: new THREE.Color(0x3e4c73) },
    bottomColor: { value: new THREE.Color(0xf0a06b) },
    cloudColor: { value: new THREE.Color(0xffd7ba) },
    cloudAmount: { value: 0.55 },
    starAmount: { value: 0.0 },
    uTime: { value: 0.0 },
};
const skyMat = new THREE.ShaderMaterial({
    uniforms: skyUniforms,
    vertexShader: `
        varying vec3 vWorldDir;
        void main() {
            vWorldDir = normalize(position);
            vec4 wp = modelMatrix * vec4(position, 1.0);
            gl_Position = projectionMatrix * viewMatrix * wp;
        }
    `,
    fragmentShader: `
        uniform vec3 topColor;
        uniform vec3 bottomColor;
        uniform vec3 cloudColor;
        uniform float cloudAmount;
        uniform float starAmount;
        uniform float uTime;
        varying vec3 vWorldDir;

        float hash(vec2 p) {
            return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453123);
        }
        float noise(vec2 p) {
            vec2 i = floor(p);
            vec2 f = fract(p);
            f = f * f * (3.0 - 2.0 * f);
            float a = hash(i);
            float b = hash(i + vec2(1.0, 0.0));
            float c = hash(i + vec2(0.0, 1.0));
            float d = hash(i + vec2(1.0, 1.0));
            return mix(mix(a, b, f.x), mix(c, d, f.x), f.y);
        }
        float fbm(vec2 p) {
            float v = 0.0;
            float amp = 0.5;
            for (int i = 0; i < 4; i++) {
                v += amp * noise(p);
                p *= 2.03;
                amp *= 0.5;
            }
            return v;
        }

        void main() {
            float h = clamp(vWorldDir.y, 0.0, 1.0);
            vec3 sky = mix(bottomColor, topColor, pow(h, 0.55));

            // Soft drifting cumulus clouds on upper dome
            if (h > 0.03) {
                vec2 uv = (vWorldDir.xz / (h + 0.16)) * 1.45 + vec2(uTime * 0.014, uTime * 0.005);
                float c = fbm(uv);
                float mask = smoothstep(0.46, 0.78, c) * smoothstep(0.03, 0.28, h);
                sky = mix(sky, cloudColor, mask * cloudAmount);
            }

            // Crisp twinkling stars at night
            if (starAmount > 0.01 && h > 0.08) {
                vec2 suv = floor(vWorldDir.xz / (h + 0.2) * 140.0);
                float st = hash(suv);
                if (st > 0.996) {
                    float tw = 0.6 + 0.4 * sin(uTime * 2.5 + st * 40.0);
                    sky += vec3(0.85, 0.92, 1.0) * tw * starAmount;
                }
            }

            gl_FragColor = vec4(sky, 1.0);
        }
    `,
    side: THREE.BackSide,
    depthWrite: false,
});
const skyDome = new THREE.Mesh(new THREE.SphereGeometry(760, 24, 16), skyMat);
scene.add(skyDome);

// Day/Sunset/Night presets
let timeMode = 'sunset';
let worldRef = null;
function applyTimeMode(mode) {
    timeMode = mode;
    if (mode === 'day') {
        skyUniforms.topColor.value.setHex(0x2563eb);
        skyUniforms.bottomColor.value.setHex(0xdbeafe);
        skyUniforms.cloudColor.value.setHex(0xffffff);
        skyUniforms.cloudAmount.value = 0.78;
        skyUniforms.starAmount.value = 0.0;
        bloomPass.strength = 0.14;
        scene.background = new THREE.Color(0xdbeafe);
        scene.environmentIntensity = 0.65;
        hemi.color.setHex(0xffffff);
        hemi.groundColor.setHex(0x64748b);
        hemi.intensity = 1.05;
        sun.color.setHex(0xfff7e6);
        sun.intensity = 2.4;
        sun.position.set(140, 260, -110);
        renderer.toneMappingExposure = 1.04;
    } else if (mode === 'night') {
        skyUniforms.topColor.value.setHex(0x091021);
        skyUniforms.bottomColor.value.setHex(0x1f304a);
        skyUniforms.cloudColor.value.setHex(0x263854);
        skyUniforms.cloudAmount.value = 0.32;
        skyUniforms.starAmount.value = 1.0;
        bloomPass.strength = 0.24;
        scene.background = new THREE.Color(0x142033);
        scene.environmentIntensity = 0.42;
        hemi.color.setHex(0x6d8fc2);
        hemi.groundColor.setHex(0x283631);
        hemi.intensity = 0.88;
        sun.color.setHex(0x9cbcf7);
        sun.intensity = 1.05;
        sun.position.set(-120, 180, 90);
        renderer.toneMappingExposure = 1.28;
    } else {
        skyUniforms.topColor.value.setHex(0x6b6f94); // soft dusty lavender twilight
        skyUniforms.bottomColor.value.setHex(0xf0b29b); // warm peach-pink horizon (sbysim dusk!)
        skyUniforms.cloudColor.value.setHex(0xffcdb8);
        skyUniforms.cloudAmount.value = 0.72;
        skyUniforms.starAmount.value = 0.0;
        bloomPass.strength = 0.18;
        scene.background = new THREE.Color(0xdfb3a4);
        scene.environmentIntensity = 0.42;
        hemi.color.setHex(0xe8cfd6);
        hemi.groundColor.setHex(0x4b4a54);
        hemi.intensity = 0.96;
        sun.color.setHex(0xffbe8a);
        sun.intensity = 1.85;
        sun.position.set(-220, 82, 125);
        renderer.toneMappingExposure = 1.04;
    }
    updateFog();
    worldRef?.setNightMode(mode);
    trafficGroup?.setNightMode(mode);
    document.querySelectorAll('[data-time]').forEach((b) => b.classList.toggle('active', b.dataset.time === mode));
}
applyTimeMode('sunset');

// GLTF + Draco loader
const dracoLoader = new DRACOLoader();
dracoLoader.setDecoderPath('/game/draco/');
const gltfLoader = new GLTFLoader();
gltfLoader.setDRACOLoader(dracoLoader);

// Player state
const player = {
    x: TELEPORT_POINTS.tunjungan.x,
    z: TELEPORT_POINTS.tunjungan.z,
    yaw: TELEPORT_POINTS.tunjungan.yaw,
    speed: 0,
    steer: 0,
};

let activeVehicle = null;
let npcGroup = null;
let trafficGroup = null;
const vehicleCache = new Map();
let cameraMode = 'chase'; // chase | top
let camYawOffset = 0;
let camPitchOffset = 0;
let camZoom = 1.0;
let isDraggingCam = false;
let lastDragX = 0, lastDragY = 0;

// Drag-to-orbit camera on canvas (mouse & touch)
canvas.addEventListener('pointerdown', (e) => {
    isDraggingCam = true;
    lastDragX = e.clientX;
    lastDragY = e.clientY;
    canvas.setPointerCapture(e.pointerId);
});
canvas.addEventListener('pointermove', (e) => {
    if (!isDraggingCam) return;
    const dx = e.clientX - lastDragX;
    const dy = e.clientY - lastDragY;
    lastDragX = e.clientX;
    lastDragY = e.clientY;
    camYawOffset -= dx * 0.007;
    camPitchOffset = Math.max(-0.25, Math.min(0.65, camPitchOffset + dy * 0.005));
});
canvas.addEventListener('pointerup', () => { isDraggingCam = false; });
canvas.addEventListener('pointercancel', () => { isDraggingCam = false; });
canvas.addEventListener('wheel', (e) => {
    camZoom = Math.max(0.65, Math.min(2.2, camZoom + e.deltaY * 0.0009));
}, { passive: true });

// Controls state
const keys = { f: false, b: false, l: false, r: false, brake: false };
let joyX = 0, joyY = 0;

function syncHudButtons() {
    if (!activeVehicle) return;
    const s = activeVehicle.state;
    document.getElementById('btn-head').classList.toggle('active', s.head);
    document.getElementById('btn-sein-l').classList.toggle('active', s.seinL);
    document.getElementById('btn-sein-r').classList.toggle('active', s.seinR);
    document.getElementById('btn-siren').style.display = activeVehicle.spec.hasSiren ? 'inline-block' : 'none';
    document.getElementById('btn-siren').classList.toggle('active', s.siren);
    document.querySelectorAll('[data-vehicle]').forEach((b) => {
        b.classList.toggle('active', b.dataset.vehicle === activeVehicle.key);
    });
}

async function switchVehicle(key) {
    if (!VEHICLE_SPECS[key]) return;
    if (!vehicleCache.has(key)) {
        const gltf = await gltfLoader.loadAsync(VEHICLE_SPECS[key].url);
        const v = setupVehicle(key, gltf.scene);
        v.state.head = timeMode !== 'day';
        vehicleCache.set(key, v);
    }
    if (activeVehicle) {
        const prevState = { ...activeVehicle.state };
        scene.remove(activeVehicle.root);
        activeVehicle = vehicleCache.get(key);
        activeVehicle.state.head = prevState.head;
        activeVehicle.state.seinL = prevState.seinL;
        activeVehicle.state.seinR = prevState.seinR;
        activeVehicle.state.siren = prevState.siren && activeVehicle.spec.hasSiren;
    } else {
        activeVehicle = vehicleCache.get(key);
    }
    activeVehicle.root.position.set(player.x, 0.1, player.z);
    activeVehicle.root.rotation.y = player.yaw;
    scene.add(activeVehicle.root);
    syncHudButtons();
}

// Virtual Joystick (smooth pointer events)
const joyZone = document.getElementById('joystick');
const joyKnob = document.getElementById('joystick-knob');
let joyActiveId = null;
const updateJoy = (clientX, clientY) => {
    const rect = joyZone.getBoundingClientRect();
    const cx = rect.left + rect.width / 2;
    const cy = rect.top + rect.height / 2;
    const maxR = rect.width * 0.36;
    let dx = clientX - cx;
    let dy = clientY - cy;
    const d = Math.hypot(dx, dy);
    if (d > maxR) {
        dx = (dx / d) * maxR;
        dy = (dy / d) * maxR;
    }
    joyKnob.style.transform = `translate(${dx}px, ${dy}px)`;
    joyX = dx / maxR;
    joyY = -dy / maxR;
};
const resetJoy = () => {
    joyActiveId = null;
    joyX = 0;
    joyY = 0;
    joyKnob.style.transform = 'translate(0, 0)';
};
joyZone.addEventListener('pointerdown', (e) => {
    joyActiveId = e.pointerId;
    joyZone.setPointerCapture(e.pointerId);
    updateJoy(e.clientX, e.clientY);
});
joyZone.addEventListener('pointermove', (e) => {
    if (e.pointerId === joyActiveId) updateJoy(e.clientX, e.clientY);
});
joyZone.addEventListener('pointerup', (e) => { if (e.pointerId === joyActiveId) resetJoy(); });
joyZone.addEventListener('pointercancel', (e) => { if (e.pointerId === joyActiveId) resetJoy(); });

// Keyboard controls
window.addEventListener('keydown', (e) => {
    const k = e.key.toLowerCase();
    if (k === 'w' || k === 'arrowup') keys.f = true;
    if (k === 's' || k === 'arrowdown') keys.b = true;
    if (k === 'a' || k === 'arrowleft') keys.l = true;
    if (k === 'd' || k === 'arrowright') keys.r = true;
    if (k === ' ') { keys.brake = true; e.preventDefault(); }
    if (k === 'l' && activeVehicle) { activeVehicle.state.head = !activeVehicle.state.head; syncHudButtons(); }
    if (k === 'q' && activeVehicle) { activeVehicle.state.seinL = !activeVehicle.state.seinL; if (activeVehicle.state.seinL) activeVehicle.state.seinR = false; syncHudButtons(); }
    if (k === 'e' && activeVehicle) { activeVehicle.state.seinR = !activeVehicle.state.seinR; if (activeVehicle.state.seinR) activeVehicle.state.seinL = false; syncHudButtons(); }
    if (k === 'h' && activeVehicle?.spec.hasSiren) { activeVehicle.state.siren = !activeVehicle.state.siren; syncHudButtons(); }
    if (k === 'c') {
        cameraMode = cameraMode === 'chase' ? 'top' : 'chase';
        document.getElementById('btn-cam').textContent = cameraMode === 'chase' ? 'Kamera: Kejar' : 'Kamera: Atas';
    }
});
window.addEventListener('keyup', (e) => {
    const k = e.key.toLowerCase();
    if (k === 'w' || k === 'arrowup') keys.f = false;
    if (k === 's' || k === 'arrowdown') keys.b = false;
    if (k === 'a' || k === 'arrowleft') keys.l = false;
    if (k === 'd' || k === 'arrowright') keys.r = false;
    if (k === ' ') keys.brake = false;
});

// UI Button wiring
document.querySelectorAll('[data-time]').forEach((btn) => {
    btn.addEventListener('click', () => {
        applyTimeMode(btn.dataset.time);
        if (activeVehicle) {
            activeVehicle.state.head = btn.dataset.time !== 'day';
            syncHudButtons();
        }
    });
});
document.querySelectorAll('[data-vehicle]').forEach((btn) => {
    btn.addEventListener('click', () => switchVehicle(btn.dataset.vehicle));
});
document.querySelectorAll('[data-tp]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const tp = TELEPORT_POINTS[btn.dataset.tp];
        if (!tp) return;
        player.x = tp.x;
        player.z = tp.z;
        if (worldRef?.resolveCollision) {
            const safe = worldRef.resolveCollision(player.x, player.z, 3.2);
            player.x = safe.x;
            player.z = safe.z;
        }
        player.yaw = tp.yaw;
        player.speed = 0;
        hudLoc.textContent = tp.label;
        document.querySelectorAll('[data-tp]').forEach((b) => b.classList.toggle('active', b === btn));
    });
});
document.getElementById('btn-cam').addEventListener('click', (e) => {
    cameraMode = cameraMode === 'chase' ? 'top' : 'chase';
    e.currentTarget.textContent = cameraMode === 'chase' ? 'Kamera: Kejar' : 'Kamera: Atas';
});
document.querySelectorAll('[data-view]').forEach((btn) => {
    btn.addEventListener('click', () => {
        viewDistance = parseInt(btn.dataset.view, 10) || 300;
        camera.far = Math.max(500, viewDistance + 160);
        camera.updateProjectionMatrix();
        updateFog();
        document.querySelectorAll('[data-view]').forEach((b) => b.classList.toggle('active', b === btn));
    });
});
document.getElementById('btn-head').addEventListener('click', () => {
    if (!activeVehicle) return;
    activeVehicle.state.head = !activeVehicle.state.head;
    syncHudButtons();
});
document.getElementById('btn-sein-l').addEventListener('click', () => {
    if (!activeVehicle) return;
    activeVehicle.state.seinL = !activeVehicle.state.seinL;
    if (activeVehicle.state.seinL) activeVehicle.state.seinR = false;
    syncHudButtons();
});
document.getElementById('btn-sein-r').addEventListener('click', () => {
    if (!activeVehicle) return;
    activeVehicle.state.seinR = !activeVehicle.state.seinR;
    if (activeVehicle.state.seinR) activeVehicle.state.seinL = false;
    syncHudButtons();
});
document.getElementById('btn-siren').addEventListener('click', () => {
    if (!activeVehicle?.spec.hasSiren) return;
    activeVehicle.state.siren = !activeVehicle.state.siren;
    syncHudButtons();
});
const btnBrake = document.getElementById('btn-brake');
btnBrake.addEventListener('pointerdown', () => { keys.brake = true; btnBrake.classList.add('active'); });
btnBrake.addEventListener('pointerup', () => { keys.brake = false; btnBrake.classList.remove('active'); });
btnBrake.addEventListener('pointerleave', () => { keys.brake = false; btnBrake.classList.remove('active'); });

// Mini-map Radar renderer
function drawRadar() {
    if (!worldRef) return;
    const W = radarCanvas.width, H = radarCanvas.height;
    // Subtle crisp dark translucent radar with bright white loop lines (sbysim style)
    radarCtx.clearRect(0, 0, W, H);
    radarCtx.fillStyle = 'rgba(8, 14, 12, 0.72)';
    radarCtx.fillRect(0, 0, W, H);

    const mapX = (x) => ((x + 560) / 1120) * W;
    const mapZ = (z) => ((z + 560) / 1120) * H;

    radarCtx.strokeStyle = 'rgba(255, 255, 255, 0.42)';
    radarCtx.lineWidth = 2.2;
    for (const r of worldRef.osm.roads) {
        radarCtx.beginPath();
        r.pts.forEach(([x, z], i) => {
            if (i === 0) radarCtx.moveTo(mapX(x), mapZ(z));
            else radarCtx.lineTo(mapX(x), mapZ(z));
        });
        radarCtx.stroke();
    }

    // LRT line
    radarCtx.strokeStyle = '#14b8a6';
    radarCtx.lineWidth = 3.5;
    radarCtx.beginPath();
    LRT_WAYPOINTS.forEach((p, i) => {
        if (i === 0) radarCtx.moveTo(mapX(p.x), mapZ(p.z));
        else radarCtx.lineTo(mapX(p.x), mapZ(p.z));
    });
    radarCtx.stroke();

    // LRT moving dot
    radarCtx.fillStyle = '#38bdf8';
    radarCtx.beginPath();
    radarCtx.arc(mapX(worldRef.lrtPos.x), mapZ(worldRef.lrtPos.z), 5.5, 0, Math.PI * 2);
    radarCtx.fill();

    // Player dot + heading arrow
    const px = mapX(player.x), pz = mapZ(player.z);
    radarCtx.fillStyle = '#84cc16';
    radarCtx.beginPath();
    radarCtx.arc(px, pz, 6.5, 0, Math.PI * 2);
    radarCtx.fill();
    radarCtx.strokeStyle = '#ffffff';
    radarCtx.lineWidth = 2;
    radarCtx.beginPath();
    radarCtx.moveTo(px, pz);
    radarCtx.lineTo(px - Math.sin(player.yaw) * 14, pz - Math.cos(player.yaw) * 14);
    radarCtx.stroke();
}

function updateProximityLabel() {
    let best = null, bestD = 1e9;
    for (const tp of Object.values(TELEPORT_POINTS)) {
        const d = Math.hypot(player.x - tp.x, player.z - tp.z);
        if (d < bestD) { bestD = d; best = tp.label; }
    }
    if (best) hudLoc.textContent = best;
}

window.addEventListener('resize', () => {
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(window.innerWidth, window.innerHeight);
    composer.setSize(window.innerWidth, window.innerHeight);
    bloomPass.resolution.set(window.innerWidth, window.innerHeight);
});

// Main boot
async function init() {
    try {
        worldRef = await buildOsmWorld(scene, gltfLoader, setProgress);
        worldRef.setNightMode(timeMode);
        setProgress(86, 'Memuat kendaraan, NPC & lalu lintas Jl. Tunjungan...');
        npcGroup = spawnStreetCharacters(scene);
        trafficGroup = await spawnTraffic(scene, worldRef.osm, gltfLoader);
        trafficGroup.setNightMode(timeMode);
        await switchVehicle('beat');
        setProgress(100, 'Siap! Selamat menjelajah Jl. Tunjungan.');
        setTimeout(() => loaderEl.classList.add('hidden'), 260);
    } catch (err) {
        console.error(err);
        loaderStatus.textContent = 'Gagal memuat aset 3D: ' + (err?.message || err);
    }

    let last = performance.now();
    let fpsFrames = 0, fpsTimer = 0;
    const camPos = new THREE.Vector3();
    const camLook = new THREE.Vector3();

    function animate(now) {
        requestAnimationFrame(animate);
        const dt = Math.min((now - last) / 1000, 0.05);
        last = now;
        const t = now / 1000;

        fpsFrames++;
        fpsTimer += dt;
        if (fpsTimer >= 0.5) {
            hudFps.textContent = `${Math.round(fpsFrames / fpsTimer)} FPS`;
            if (worldRef && hudChunks) {
                const cs = worldRef.getChunkStats();
                hudChunks.textContent = `Chunk ${cs.visible}/${cs.total}`;
            }
            fpsFrames = 0;
            fpsTimer = 0;
            updateProximityLabel();
        }

        worldRef?.update(dt, camera, player.x, player.z, viewDistance);
        npcGroup?.update(t);
        trafficGroup?.update(dt, player.x, player.z, viewDistance);
        skyUniforms.uTime.value = t;

        if (activeVehicle) {
            const spec = activeVehicle.spec;
            const throttle = (keys.f ? 1 : 0) - (keys.b ? 1 : 0) + joyY;
            const steerRaw = (keys.l ? 1 : 0) - (keys.r ? 1 : 0) - joyX;
            const clampedThrottle = Math.max(-1, Math.min(1, throttle));
            const clampedSteer = Math.max(-1, Math.min(1, steerRaw));

            if (keys.brake) {
                player.speed *= Math.max(0, 1 - dt * 6);
            } else if (Math.abs(clampedThrottle) > 0.05) {
                player.speed += clampedThrottle * spec.accel * dt;
            } else {
                player.speed *= Math.max(0, 1 - dt * 2.1);
            }
            player.speed = Math.max(-spec.maxSpeed * 0.45, Math.min(spec.maxSpeed, player.speed));

            const turnFactor = Math.abs(player.speed) > 0.4 ? Math.sign(player.speed) : 0;
            player.steer = THREE.MathUtils.lerp(player.steer, clampedSteer, 0.16);
            player.yaw += player.steer * spec.turnRate * turnFactor * Math.min(1, Math.abs(player.speed) / 4) * dt;

            // Forward direction in Three.js for flipped vehicles facing -Z
            const nextX = Math.max(-520, Math.min(520, player.x - Math.sin(player.yaw) * player.speed * dt));
            const nextZ = Math.max(-520, Math.min(520, player.z - Math.cos(player.yaw) * player.speed * dt));

            // Building collision check (2-pass + tighter radius so vehicle NEVER clips inside walls!)
            const colRadius = activeVehicle.key === 'bus' ? 3.1 : activeVehicle.key === 'beat' ? 1.2 : 1.9;
            if (worldRef?.resolveCollision) {
                let res = worldRef.resolveCollision(nextX, nextZ, colRadius);
                if (res.hit) {
                    res = worldRef.resolveCollision(res.x, res.z, colRadius);
                    player.speed *= 0.15;
                }
                player.x = res.x;
                player.z = res.z;
            } else {
                player.x = nextX;
                player.z = nextZ;
            }

            activeVehicle.root.position.set(player.x, 0.1, player.z);
            activeVehicle.root.rotation.y = player.yaw;
            activeVehicle.state.brake = keys.brake || (clampedThrottle < -0.1 && player.speed > 0.8);
            activeVehicle.update(dt, t, player.speed, player.steer);

            hudSpeed.textContent = Math.round(Math.abs(player.speed) * 3.6);

            // Smooth orbitable chase / overhead camera
            if (cameraMode === 'top') {
                camPos.set(player.x, 65 * camZoom, player.z + 28 * camZoom);
                camLook.set(player.x, 0, player.z);
            } else {
                const orbitYaw = player.yaw + camYawOffset;
                const dist = spec.camDist * camZoom;
                const height = spec.camHeight * camZoom + camPitchOffset * dist;
                let desiredX = player.x + Math.sin(orbitYaw) * dist;
                let desiredZ = player.z + Math.cos(orbitYaw) * dist;
                if (worldRef?.resolveCameraCollision) {
                    const safeCam = worldRef.resolveCameraCollision(player.x, player.z, desiredX, desiredZ);
                    desiredX = safeCam.x;
                    desiredZ = safeCam.z;
                }
                camPos.set(
                    desiredX,
                    Math.max(1.4, height),
                    desiredZ
                );
                camLook.set(
                    player.x - Math.sin(orbitYaw) * 2.5,
                    1.3,
                    player.z - Math.cos(orbitYaw) * 2.5
                );
                skyDome.position.set(player.x, 0, player.z);
            }
            camera.position.lerp(camPos, 1 - Math.exp(-dt * 7));
            camera.lookAt(camLook);

            // Keep directional sun shadow frustum centered around player for crisp shadows
            sun.target.position.set(player.x, 0, player.z);
            sun.target.updateMatrixWorld();
            if (timeMode === 'day') {
                sun.position.set(player.x + 110, 175, player.z - 80);
            } else if (timeMode === 'night') {
                sun.position.set(player.x - 90, 140, player.z + 70);
            } else {
                sun.position.set(player.x - 140, 75, player.z + 90);
            }
        }

        drawRadar();
        composer.render();
    }

    requestAnimationFrame(animate);
}

init();

import * as THREE from 'three';
import gsap from 'gsap';

const CARD_SPECS = [
    {
        key: 'ktp',
        label: 'KTP-el',
        sub: 'REPUBLIK INDONESIA',
        number: '3374 0812 0598 0001',
        bgTop: '#0369A1',
        bgBottom: '#38BDF8',
        accent: '#E0F2FE',
        textColor: '#FFFFFF',
        slotX: -1.15,
        slotZ: -0.26,
        slotY: 0.42,
    },
    {
        key: 'sim',
        label: 'SIM C',
        sub: 'KORLANTAS POLRI',
        number: '9805-1208-000412',
        bgTop: '#B91C1C',
        bgBottom: '#F8FAFC',
        accent: '#FEE2E2',
        textColor: '#0B0C0C',
        slotX: -0.38,
        slotZ: -0.10,
        slotY: 0.56,
    },
    {
        key: 'stnk',
        label: 'STNK',
        sub: 'SAMSAT • PAJAK',
        number: 'H 4281 BGA',
        bgTop: '#0F766E',
        bgBottom: '#CCFBF1',
        accent: '#115E59',
        textColor: '#0B0C0C',
        slotX: 0.38,
        slotZ: 0.06,
        slotY: 0.48,
    },
    {
        key: 'atm',
        label: 'ATM / JKN',
        sub: 'BANK & BPJS',
        number: '•••• 4821',
        bgTop: '#0B0C0C',
        bgBottom: '#1F2937',
        accent: '#00703C',
        textColor: '#FFFFFF',
        slotX: 1.15,
        slotZ: 0.22,
        slotY: 0.36,
    },
];

function createCardTexture(spec) {
    const canvas = document.createElement('canvas');
    canvas.width = 512;
    canvas.height = 320;
    const ctx = canvas.getContext('2d');

    // Card background gradient
    const grad = ctx.createLinearGradient(0, 0, 0, 320);
    grad.addColorStop(0, spec.bgTop);
    grad.addColorStop(0.36, spec.bgTop);
    grad.addColorStop(0.37, spec.bgBottom);
    grad.addColorStop(1, spec.bgBottom);
    ctx.fillStyle = grad;

    // Rounded rectangle
    const r = 24;
    ctx.beginPath();
    ctx.moveTo(r, 0);
    ctx.lineTo(512 - r, 0);
    ctx.quadraticCurveTo(512, 0, 512, r);
    ctx.lineTo(512, 320 - r);
    ctx.quadraticCurveTo(512, 320, 512 - r, 320);
    ctx.lineTo(r, 320);
    ctx.quadraticCurveTo(0, 320, 0, 320 - r);
    ctx.lineTo(0, r);
    ctx.quadraticCurveTo(0, 0, r, 0);
    ctx.closePath();
    ctx.fill();

    // Header text
    ctx.fillStyle = '#FFFFFF';
    ctx.font = '800 30px "Plus Jakarta Sans", sans-serif';
    ctx.fillText(spec.label, 28, 56);

    ctx.fillStyle = 'rgba(255,255,255,0.82)';
    ctx.font = '700 15px "Plus Jakarta Sans", sans-serif';
    ctx.fillText(spec.sub, 28, 86);

    // Chip / Emblem
    ctx.fillStyle = spec.key === 'atm' ? '#FBBF24' : 'rgba(255,255,255,0.28)';
    ctx.fillRect(422, 30, 58, 44);

    // Body details
    ctx.fillStyle = spec.textColor;
    ctx.font = '700 22px "JetBrains Mono", monospace';
    ctx.fillText(spec.number, 28, 178);

    // Subtle skeleton data bars
    ctx.fillStyle = spec.textColor === '#FFFFFF' ? 'rgba(255,255,255,0.28)' : 'rgba(11,12,12,0.16)';
    ctx.fillRect(28, 206, 230, 14);
    ctx.fillRect(28, 232, 165, 14);
    ctx.fillRect(28, 258, 195, 14);

    // Portrait frame on right
    ctx.fillStyle = spec.textColor === '#FFFFFF' ? 'rgba(255,255,255,0.16)' : 'rgba(11,12,12,0.08)';
    ctx.fillRect(364, 146, 114, 140);
    ctx.fillStyle = spec.textColor === '#FFFFFF' ? 'rgba(255,255,255,0.4)' : 'rgba(11,12,12,0.22)';
    ctx.beginPath();
    ctx.arc(421, 194, 24, 0, Math.PI * 2);
    ctx.fill();
    ctx.beginPath();
    ctx.arc(421, 272, 40, Math.PI, 0);
    ctx.fill();

    // Subtle border
    ctx.strokeStyle = 'rgba(11,12,12,0.15)';
    ctx.lineWidth = 4;
    ctx.strokeRect(2, 2, 508, 316);

    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;
    texture.anisotropy = 4;
    return texture;
}

export class Wallet3DController {
    constructor(container, { onToggleCard, initialSelected = [] } = {}) {
        this.container = container;
        this.onToggleCard = onToggleCard;
        this.selected = new Set(initialSelected);
        this.recovered = new Set();
        this.cardMeshes = new Map();
        this.hoveredKey = null;
        this.destroyed = false;
        this.rafId = null;

        this.initScene();
        this.buildWallet();
        this.buildCards();
        this.bindEvents();
        this.syncStates(false);
        this.animate();
    }

    initScene() {
        const w = this.container.clientWidth || 560;
        const h = this.container.clientHeight || 340;

        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color('#FFFFFF');

        this.camera = new THREE.PerspectiveCamera(34, w / h, 0.1, 100);
        this.camera.position.set(0, 2.35, 6.4);
        this.camera.lookAt(0, 0.35, 0);

        this.renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        this.renderer.setSize(w, h);
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;

        this.container.innerHTML = '';
        this.container.appendChild(this.renderer.domElement);

        // Clean studio lighting (matches pure white GOV.UK canvas)
        const ambient = new THREE.AmbientLight(0xffffff, 1.35);
        this.scene.add(ambient);

        const keyLight = new THREE.DirectionalLight(0xffffff, 1.4);
        keyLight.position.set(4, 7, 6);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.width = 1024;
        keyLight.shadow.mapSize.height = 1024;
        this.scene.add(keyLight);

        const rimLight = new THREE.DirectionalLight(0xdbeafe, 0.65);
        rimLight.position.set(-5, 3, -4);
        this.scene.add(rimLight);

        // Soft shadow catcher floor
        const floor = new THREE.Mesh(
            new THREE.PlaneGeometry(14, 14),
            new THREE.ShadowMaterial({ opacity: 0.09 })
        );
        floor.rotation.x = -Math.PI / 2;
        floor.position.y = -1.15;
        floor.receiveShadow = true;
        this.scene.add(floor);

        this.root = new THREE.Group();
        this.root.position.y = -0.18;
        this.scene.add(this.root);

        this.raycaster = new THREE.Raycaster();
        this.pointer = new THREE.Vector2(-99, -99);
    }

    buildWallet() {
        const leatherMat = new THREE.MeshStandardMaterial({
            color: 0x16191d,
            roughness: 0.72,
            metalness: 0.08,
        });

        const accentMat = new THREE.MeshStandardMaterial({
            color: 0x00703c,
            roughness: 0.45,
            metalness: 0.12,
        });

        // Back wall of wallet
        const backBody = new THREE.Mesh(new THREE.BoxGeometry(4.1, 1.85, 0.24), leatherMat);
        backBody.position.set(0, -0.15, -0.46);
        backBody.castShadow = true;
        backBody.receiveShadow = true;
        this.root.add(backBody);

        // Front pocket wall (slightly lower so cards peek out cleanly)
        const frontBody = new THREE.Mesh(new THREE.BoxGeometry(4.14, 1.42, 0.22), leatherMat);
        frontBody.position.set(0, -0.36, 0.44);
        frontBody.castShadow = true;
        frontBody.receiveShadow = true;
        this.root.add(frontBody);

        // Bottom base
        const bottom = new THREE.Mesh(new THREE.BoxGeometry(4.14, 0.18, 1.1), leatherMat);
        bottom.position.set(0, -1.0, 0);
        bottom.castShadow = true;
        this.root.add(bottom);

        // Side walls
        const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 1.5, 1.04), leatherMat);
        leftWall.position.set(-1.98, -0.32, 0);
        this.root.add(leftWall);

        const rightWall = leftWall.clone();
        rightWall.position.x = 1.98;
        this.root.add(rightWall);

        // GOV.UK Green emblem strip on front of wallet
        const strip = new THREE.Mesh(new THREE.BoxGeometry(0.92, 0.14, 0.04), accentMat);
        strip.position.set(1.25, -0.68, 0.56);
        this.root.add(strip);
    }

    buildCards() {
        const cardGeo = new THREE.BoxGeometry(1.52, 0.96, 0.05);
        const sideMat = new THREE.MeshStandardMaterial({ color: 0xe5e7eb, roughness: 0.5 });

        CARD_SPECS.forEach((spec) => {
            const frontTex = createCardTexture(spec);
            const faceMat = new THREE.MeshStandardMaterial({
                map: frontTex,
                roughness: 0.32,
                metalness: 0.06,
            });

            const materials = [sideMat, sideMat, sideMat, sideMat, faceMat, faceMat];
            const mesh = new THREE.Mesh(cardGeo, materials);
            mesh.position.set(spec.slotX, spec.slotY, spec.slotZ);
            mesh.castShadow = true;
            mesh.receiveShadow = true;
            mesh.userData = { cardKey: spec.key, spec };

            this.root.add(mesh);
            this.cardMeshes.set(spec.key, mesh);
        });
    }

    setSelectedCards(keys, animate = true) {
        this.selected = new Set(keys);
        this.syncStates(animate);
    }

    flyCardBack(cardKey) {
        this.recovered.add(cardKey);
        this.selected.delete(cardKey);
        const mesh = this.cardMeshes.get(cardKey);
        if (!mesh) return;
        const { spec } = mesh.userData;

        gsap.timeline()
            .to(mesh.position, { y: spec.slotY + 1.85, z: spec.slotZ + 0.55, duration: 0.35, ease: 'power2.out' })
            .to(mesh.rotation, { y: Math.PI * 2, x: 0, z: 0, duration: 0.55, ease: 'power2.inOut' }, '<')
            .to(mesh.position, { x: spec.slotX, y: spec.slotY, z: spec.slotZ, duration: 0.5, ease: 'back.out(1.4)' })
            .set(mesh.rotation, { y: 0 });
    }

    syncStates(animate = true) {
        this.cardMeshes.forEach((mesh, key) => {
            const { spec } = mesh.userData;
            const isOut = this.selected.has(key);
            const isHover = this.hoveredKey === key;

            const targetY = isOut ? spec.slotY + 1.28 : (isHover ? spec.slotY + 0.24 : spec.slotY);
            const targetZ = isOut ? spec.slotZ + 0.42 : (isHover ? spec.slotZ + 0.1 : spec.slotZ);
            const targetRotX = isOut ? -0.14 : 0;
            const targetRotZ = isOut ? (spec.slotX * -0.05) : 0;

            if (animate) {
                gsap.to(mesh.position, {
                    x: spec.slotX,
                    y: targetY,
                    z: targetZ,
                    duration: 0.52,
                    ease: 'back.out(1.55)',
                    overwrite: 'auto',
                });
                gsap.to(mesh.rotation, {
                    x: targetRotX,
                    z: targetRotZ,
                    duration: 0.45,
                    ease: 'power2.out',
                    overwrite: 'auto',
                });
            } else {
                mesh.position.set(spec.slotX, targetY, targetZ);
                mesh.rotation.set(targetRotX, 0, targetRotZ);
            }
        });
    }

    bindEvents() {
        const dom = this.renderer.domElement;

        this.handlePointerMove = (e) => {
            const rect = dom.getBoundingClientRect();
            this.pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            this.pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

            // Gentle parallax tilt of the whole wallet
            gsap.to(this.root.rotation, {
                y: this.pointer.x * 0.22,
                x: -this.pointer.y * 0.1,
                duration: 0.6,
                ease: 'power2.out',
                overwrite: 'auto',
            });

            this.raycaster.setFromCamera(this.pointer, this.camera);
            const hits = this.raycaster.intersectObjects(Array.from(this.cardMeshes.values()));
            const nextHover = hits.length > 0 ? hits[0].object.userData.cardKey : null;
            if (nextHover !== this.hoveredKey) {
                this.hoveredKey = nextHover;
                dom.style.cursor = nextHover ? 'pointer' : 'grab';
                this.syncStates(true);
            }
        };

        this.handlePointerLeave = () => {
            this.hoveredKey = null;
            dom.style.cursor = 'default';
            gsap.to(this.root.rotation, { x: 0, y: 0, duration: 0.7, ease: 'power2.out' });
            this.syncStates(true);
        };

        this.handleClick = (e) => {
            const rect = dom.getBoundingClientRect();
            this.pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            this.pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

            this.raycaster.setFromCamera(this.pointer, this.camera);
            const hits = this.raycaster.intersectObjects(Array.from(this.cardMeshes.values()));
            if (hits.length > 0) {
                const key = hits[0].object.userData.cardKey;
                this.onToggleCard?.(key);
            }
        };

        dom.addEventListener('pointermove', this.handlePointerMove);
        dom.addEventListener('pointerleave', this.handlePointerLeave);
        dom.addEventListener('click', this.handleClick);

        this.resizeObserver = new ResizeObserver(() => {
            if (this.destroyed) return;
            const w = this.container.clientWidth || 560;
            const h = this.container.clientHeight || 340;
            this.camera.aspect = w / h;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(w, h);
        });
        this.resizeObserver.observe(this.container);
    }

    animate() {
        if (this.destroyed) return;
        this.rafId = requestAnimationFrame(() => this.animate());
        const t = performance.now() * 0.0018;
        this.root.position.y = -0.18 + Math.sin(t) * 0.04;
        this.renderer.render(this.scene, this.camera);
    }

    destroy() {
        this.destroyed = true;
        if (this.rafId) cancelAnimationFrame(this.rafId);
        this.resizeObserver?.disconnect();
        const dom = this.renderer?.domElement;
        if (dom) {
            dom.removeEventListener('pointermove', this.handlePointerMove);
            dom.removeEventListener('pointerleave', this.handlePointerLeave);
            dom.removeEventListener('click', this.handleClick);
        }
        this.renderer?.dispose();
    }
}

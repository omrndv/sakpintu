import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';

export class PendopoStageViewer {
    constructor(container, modelUrl) {
        this.container = container;
        this.modelUrl = modelUrl;
        this.rafId = null;
        this.mixer = null;
        this.clock = new THREE.Clock();
        this.disposed = false;
        this.isVisible = true;

        this.init();
    }

    init() {
        const width = this.container.clientWidth || 420;
        const height = this.container.clientHeight || 320;

        this.scene = new THREE.Scene();

        this.camera = new THREE.PerspectiveCamera(36, width / height, 0.1, 40);
        this.camera.position.set(2.85, 1.85, 4.15);

        this.renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        this.renderer.setSize(width, height);
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.25;
        this.container.appendChild(this.renderer.domElement);

        this.controls = new OrbitControls(this.camera, this.renderer.domElement);
        this.controls.enableDamping = true;
        this.controls.dampingFactor = 0.06;
        this.controls.enableZoom = false;
        this.controls.enablePan = false;
        this.controls.autoRotate = true;
        this.controls.autoRotateSpeed = 0.85;
        this.controls.target.set(0, 0.48, 0);

        // Warm Indonesian Pendopo Studio Lighting
        const hemi = new THREE.HemisphereLight(0xfaf7f0, 0x2b2016, 1.15);
        this.scene.add(hemi);

        const keyLight = new THREE.DirectionalLight(0xfff4df, 2.2);
        keyLight.position.set(3.5, 5.2, 4.0);
        this.scene.add(keyLight);

        const brassRim = new THREE.PointLight(0xd6a44a, 3.2, 12);
        brassRim.position.set(-2.5, 2.4, -2.2);
        this.scene.add(brassRim);

        const emeraldFill = new THREE.PointLight(0x35b88a, 1.6, 10);
        emeraldFill.position.set(2.4, 0.4, 2.2);
        this.scene.add(emeraldFill);

        const loader = new GLTFLoader();
        loader.load(
            this.modelUrl,
            (gltf) => {
                if (this.disposed) return;
                this.model = gltf.scene;
                this.model.scale.setScalar(0.95);
                this.scene.add(this.model);

                if (gltf.animations && gltf.animations.length > 0) {
                    this.mixer = new THREE.AnimationMixer(this.model);
                    gltf.animations.forEach((clip) => {
                        this.mixer.clipAction(clip).play();
                    });
                }
            },
            undefined,
            () => {
                // Silent fail if asset cannot be fetched
            }
        );

        this.resizeObserver = new ResizeObserver(() => {
            if (!this.container || this.disposed) return;
            const w = this.container.clientWidth || 420;
            const h = this.container.clientHeight || 320;
            this.camera.aspect = w / h;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(w, h);
        });
        this.resizeObserver.observe(this.container);

        this.intersectionObserver = new IntersectionObserver(
            (entries) => {
                this.isVisible = entries[0]?.isIntersecting ?? true;
            },
            { threshold: 0.05 }
        );
        this.intersectionObserver.observe(this.container);

        this.animate();
    }

    animate = () => {
        if (this.disposed) return;
        this.rafId = requestAnimationFrame(this.animate);
        if (!this.isVisible || document.hidden) return;

        const delta = Math.min(this.clock.getDelta(), 0.05);
        if (this.mixer) this.mixer.update(delta);
        this.controls.update();
        this.renderer.render(this.scene, this.camera);
    };

    destroy() {
        this.disposed = true;
        if (this.rafId) cancelAnimationFrame(this.rafId);
        this.resizeObserver?.disconnect();
        this.intersectionObserver?.disconnect();
        this.controls?.dispose();
        this.renderer?.dispose();
        if (this.renderer?.domElement && this.renderer.domElement.parentNode) {
            this.renderer.domElement.parentNode.removeChild(this.renderer.domElement);
        }
    }
}

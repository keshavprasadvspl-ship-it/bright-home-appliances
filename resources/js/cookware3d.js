// LOHAR & CO. - WebGL 3D Cookware Cutaway & Layer Exploder Studio
import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';

export class Cookware3DStudio {
    constructor(containerId) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.currentProduct = 'kadhai'; // 'kadhai' | 'tawa' | 'brass' | 'skillet'
        this.currentMode = 'cutaway'; // 'cutaway' | 'exploded' | 'full' | 'thermal'
        this.models = {};
        this.calloutLines = [];
        this.init();
    }

    init() {
        // Scene setup
        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color(0x161412); // Deep rich studio backdrop matching the photo

        // Camera setup
        const width = this.container.clientWidth || (this.container.parentElement ? this.container.parentElement.clientWidth : 450) || 450;
        const height = this.container.clientHeight || (this.container.parentElement ? this.container.parentElement.clientHeight : 450) || 450;
        const aspect = width / height;
        this.camera = new THREE.PerspectiveCamera(40, aspect, 0.1, 1000);
        this.camera.position.set(0, 18, 38);

        // Renderer setup
        this.renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
        this.renderer.setSize(width, height);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.25;

        // Clear container and append canvas
        const existingCanvas = this.container.querySelector('canvas');
        if (existingCanvas) existingCanvas.remove();
        this.container.appendChild(this.renderer.domElement);

        // OrbitControls
        this.controls = new OrbitControls(this.camera, this.renderer.domElement);
        this.controls.enableDamping = true;
        this.controls.dampingFactor = 0.05;
        this.controls.maxPolarAngle = Math.PI / 2 + 0.1; // Don't flip under ground
        this.controls.minDistance = 15;
        this.controls.maxDistance = 65;
        this.controls.autoRotate = false;
        this.controls.autoRotateSpeed = 1.2;

        // Lighting
        this.setupLighting();

        // Build All 3D Models
        this.buildAllModels();

        // Switch to default product
        this.switchProduct(this.currentProduct, this.currentMode);

        // Event listeners
        window.addEventListener('resize', () => this.onResize());

        // Animation loop
        this.clock = new THREE.Clock();
        this.animate = this.animate.bind(this);
        requestAnimationFrame(this.animate);
    }

    setupLighting() {
        // Ambient Light
        const ambient = new THREE.AmbientLight(0xfff8f0, 1.2);
        this.scene.add(ambient);

        // Key Light (warm studio spotlight)
        const keyLight = new THREE.DirectionalLight(0xfff5e6, 3.0);
        keyLight.position.set(25, 35, 25);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.width = 2048;
        keyLight.shadow.mapSize.height = 2048;
        keyLight.shadow.bias = -0.0001;
        this.scene.add(keyLight);

        // Fill Light (soft cool reflection from opposite side)
        const fillLight = new THREE.DirectionalLight(0xe8f0ff, 1.8);
        fillLight.position.set(-25, 20, -15);
        this.scene.add(fillLight);

        // Rim Light (highlights edge bevels and handles)
        const rimLight = new THREE.PointLight(0xffd79e, 3.5, 80);
        rimLight.position.set(0, 15, -30);
        this.scene.add(rimLight);

        // Bottom bounce light
        const bounceLight = new THREE.DirectionalLight(0xffffff, 0.8);
        bounceLight.position.set(0, -20, 10);
        this.scene.add(bounceLight);

        // Subtle shadow plane beneath
        const shadowPlaneGeo = new THREE.PlaneGeometry(80, 80);
        const shadowPlaneMat = new THREE.ShadowMaterial({ opacity: 0.35 });
        const shadowPlane = new THREE.Mesh(shadowPlaneGeo, shadowPlaneMat);
        shadowPlane.rotation.x = -Math.PI / 2;
        shadowPlane.position.y = -6.5;
        shadowPlane.receiveShadow = true;
        this.scene.add(shadowPlane);
    }

    // Material generator
    getMaterials() {
        return {
            // Top Layer: Food Grade SS304 (Slightly Golden Metallic Finish)
            steelInner: new THREE.MeshStandardMaterial({
                color: 0xf5e5b6,
                metalness: 0.90,
                roughness: 0.18,
                envMapIntensity: 1.8,
                side: THREE.DoubleSide
            }),
            // Magnetic 430 Stainless Base (Unchanged steel look)
            steelOuter: new THREE.MeshStandardMaterial({
                color: 0xcfcfcf,
                metalness: 0.94,
                roughness: 0.28,
                side: THREE.DoubleSide
            }),
            // Middle Layer: 19500 Aluminium Core (Yellow/Golden Metallic)
            thermalCore: new THREE.MeshStandardMaterial({
                color: 0xf5c518,
                metalness: 0.78,
                roughness: 0.22,
                emissive: 0x6b4e00,
                emissiveIntensity: 0.24,
                side: THREE.DoubleSide
            }),
            // Cast Steel Handles
            castHandle: new THREE.MeshStandardMaterial({
                color: 0xe6e6e6,
                metalness: 0.96,
                roughness: 0.18,
            }),
            // Cast Brass Golden Handles
            brassHandle: new THREE.MeshStandardMaterial({
                color: 0xd4af37,
                metalness: 0.88,
                roughness: 0.25,
            }),
            // Pure Cast Iron Obsidian Patina
            castIron: new THREE.MeshStandardMaterial({
                color: 0x1f1d1b,
                metalness: 0.35,
                roughness: 0.65,
                side: THREE.DoubleSide
            }),
            // Rosewood Handle
            rosewood: new THREE.MeshStandardMaterial({
                color: 0x422214,
                roughness: 0.6,
                metalness: 0.05
            }),
            // Pure Hammered Brass
            beatenBrass: new THREE.MeshStandardMaterial({
                color: 0xc9933b,
                metalness: 0.82,
                roughness: 0.32,
                side: THREE.DoubleSide
            }),
            // Tin Lining (Kalai)
            tinLining: new THREE.MeshStandardMaterial({
                color: 0xe8ecf0,
                metalness: 0.75,
                roughness: 0.35,
                side: THREE.DoubleSide
            })
        };
    }

    /**
     * Build all 4 Cookware 3D Models
     */
    buildAllModels() {
        this.models.kadhai = this.createKadhaiModel();
        this.models.tawa = this.createTawaModel();
        this.models.brass = this.createBrassPatilaModel();
        this.models.skillet = this.createSkilletModel();

        // Add all to scene but hide initially
        Object.values(this.models).forEach(group => {
            group.visible = false;
            this.scene.add(group);
        });
    }

    /**
     * 1. TRI-PLY DEEP KADHAI (EXACT REPLICA OF USER'S REFERENCE IMAGE)
     * Features 3 distinct layered shells, 90° cutaway revealing the bright orange thermal core,
     * dual riveted loop handles, and callout dots!
     */
    createKadhaiModel() {
        const kadhaiGroup = new THREE.Group();
        kadhaiGroup.name = 'kadhai';
        const mats = this.getMaterials();

        // Profile points for the deep curved kadhai bowl
        const points = [];
        const steps = 30;
        const radius = 12;
        const depth = 6.8;

        for (let i = 0; i <= steps; i++) {
            const t = i / steps;
            // Flat base transitioning to steep curved flared lip
            const r = t < 0.35 ? t * 10 : 3.5 + Math.pow(t, 0.75) * (radius - 3.5);
            const y = t < 0.25 ? 0 : Math.pow((t - 0.25) / 0.75, 1.35) * depth;
            points.push(new THREE.Vector2(r, y));
        }

        // --- CUTAWAY VERSION (90° Cutaway exactly like image: thetaLength = 1.5 * PI) ---
        const cutawayGroup = new THREE.Group();
        cutawayGroup.name = 'cutawayGroup';

        // 1. Outer Layer: Magnetic Stainless Steel Base (Thickness: 0.8mm scaled)
        const outerGeo = new THREE.LatheGeometry(points, 64, Math.PI * 0.25, Math.PI * 1.5);
        const outerMesh = new THREE.Mesh(outerGeo, mats.steelOuter);
        outerMesh.castShadow = true;
        outerMesh.receiveShadow = true;
        cutawayGroup.add(outerMesh);

        // 2. Middle Layer: 19500 Aluminium Core (Yellow/Golden Metallic)
        const midPoints = points.map(p => new THREE.Vector2(p.x * 0.970, p.y + 0.22));
        const midGeo = new THREE.LatheGeometry(midPoints, 64, Math.PI * 0.25, Math.PI * 1.5);
        const midMesh = new THREE.Mesh(midGeo, mats.thermalCore);
        cutawayGroup.add(midMesh);

        // 3. Top Layer: Food Grade SS304 (Slightly Golden Metallic Finish)
        const innerPoints = points.map(p => new THREE.Vector2(p.x * 0.940, p.y + 0.44));
        const innerGeo = new THREE.LatheGeometry(innerPoints, 64, Math.PI * 0.25, Math.PI * 1.5);
        const innerMesh = new THREE.Mesh(innerGeo, mats.steelInner);
        innerMesh.receiveShadow = true;
        cutawayGroup.add(innerMesh);

        // 4. Exposed Cutaway Caps (The orange core rim visible along the cut faces, matching user photo!)
        this.addCutawayCaps(cutawayGroup, points, Math.PI * 0.25, Math.PI * 1.75, mats.thermalCore, mats.steelInner);

        // --- FULL CLOSED VERSION (For toggling full pan) ---
        const fullGroup = new THREE.Group();
        fullGroup.name = 'fullGroup';
        const fullGeo = new THREE.LatheGeometry(points, 72, 0, Math.PI * 2);
        const fullMesh = new THREE.Mesh(fullGeo, mats.steelInner);
        fullMesh.castShadow = true;
        fullMesh.receiveShadow = true;
        fullGroup.add(fullMesh);

        // --- EXPLODED LAYERS VERSION ---
        const explodedGroup = new THREE.Group();
        explodedGroup.name = 'explodedGroup';

        const expOuter = new THREE.Mesh(fullGeo, mats.steelOuter);
        expOuter.position.y = -4;
        explodedGroup.add(expOuter);

        const expMid = new THREE.Mesh(fullGeo, mats.thermalCore);
        expMid.position.y = 0;
        explodedGroup.add(expMid);

        const expInner = new THREE.Mesh(fullGeo, mats.steelInner);
        expInner.position.y = 4;
        explodedGroup.add(expInner);

        // --- HANDLES (Authentic flat stamped stainless loop handles matching bright_kadai.jpg) ---
        const handlesGroup = new THREE.Group();
        this.createLoopHandle(handlesGroup, 12.1, 6.2, Math.PI * 0.05, mats.castHandle, 'BRIGHT');
        this.createLoopHandle(handlesGroup, 12.1, 6.2, Math.PI * 1.05, mats.castHandle, 'BRIGHT');

        kadhaiGroup.add(cutawayGroup);
        kadhaiGroup.add(fullGroup);
        kadhaiGroup.add(explodedGroup);
        kadhaiGroup.add(handlesGroup);

        fullGroup.visible = false;
        explodedGroup.visible = false;

        return kadhaiGroup;
    }

    /**
     * Add cutaway cross section edges showing the sandwiched layers
     */
    addCutawayCaps(parentGroup, points, startAngle, endAngle, coreMat, steelMat) {
        // Build cross section ribbon along the cut edge (Angle 1)
        [startAngle, endAngle].forEach(angle => {
            const cutBandGeo = new THREE.BufferGeometry();
            const vertices = [];
            const normals = [];

            for (let i = 0; i < points.length - 1; i++) {
                const p1 = points[i];
                const p2 = points[i + 1];

                const x1_out = Math.cos(angle) * p1.x;
                const z1_out = Math.sin(angle) * p1.x;
                const y1_out = p1.y;

                const x1_in = Math.cos(angle) * (p1.x * 0.96);
                const z1_in = Math.sin(angle) * (p1.x * 0.96);
                const y1_in = p1.y + 0.3;

                const x2_out = Math.cos(angle) * p2.x;
                const z2_out = Math.sin(angle) * p2.x;
                const y2_out = p2.y;

                const x2_in = Math.cos(angle) * (p2.x * 0.96);
                const z2_in = Math.sin(angle) * (p2.x * 0.96);
                const y2_in = p2.y + 0.3;

                // Two triangles per segment
                vertices.push(
                    x1_out, y1_out, z1_out,
                    x2_out, y2_out, z2_out,
                    x1_in, y1_in, z1_in,

                    x1_in, y1_in, z1_in,
                    x2_out, y2_out, z2_out,
                    x2_in, y2_in, z2_in
                );

                const nx = Math.sin(angle);
                const nz = -Math.cos(angle);
                for (let v = 0; v < 6; v++) {
                    normals.push(nx, 0, nz);
                }
            }

            cutBandGeo.setAttribute('position', new THREE.Float32BufferAttribute(vertices, 3));
            cutBandGeo.setAttribute('normal', new THREE.Float32BufferAttribute(normals, 3));

            const cutMesh = new THREE.Mesh(cutBandGeo, coreMat);
            parentGroup.add(cutMesh);
        });
    }

    /**
     * Create authentic flat stamped stainless loop handles with dual rivets
     */
    createLoopHandle(parent, radius, height, angle, material, logoText) {
        const handleGroup = new THREE.Group();

        const strapShape = new THREE.Shape();
        strapShape.moveTo(0, -3.0);
        strapShape.lineTo(1.5, -2.85);
        strapShape.quadraticCurveTo(3.9, -2.5, 3.9, 0);
        strapShape.quadraticCurveTo(3.9, 2.5, 1.5, 2.85);
        strapShape.lineTo(0, 3.0);
        strapShape.lineTo(0, 1.95);
        strapShape.lineTo(1.25, 1.85);
        strapShape.quadraticCurveTo(2.65, 1.7, 2.65, 0);
        strapShape.quadraticCurveTo(2.65, -1.7, 1.25, -1.85);
        strapShape.lineTo(0, -1.95);
        strapShape.closePath();

        const loopGeo = new THREE.ExtrudeGeometry(strapShape, {
            depth: 0.24,
            bevelEnabled: true,
            bevelThickness: 0.05,
            bevelSize: 0.05,
            bevelSegments: 2
        });
        loopGeo.rotateX(Math.PI / 2);

        const loopMesh = new THREE.Mesh(loopGeo, material);
        loopMesh.castShadow = true;
        loopMesh.rotation.z = 0.24;
        handleGroup.add(loopMesh);

        // Mounting brackets & rivets flush on the pan rim
        const plateGeo = new THREE.BoxGeometry(0.42, 0.9, 1.2);
        [-2.4, 2.4].forEach((zOff) => {
            const plate = new THREE.Mesh(plateGeo, material);
            plate.position.set(-0.15, -0.05, zOff);
            handleGroup.add(plate);

            const rivet = new THREE.Mesh(new THREE.SphereGeometry(0.28, 12, 12), material);
            rivet.position.set(-0.22, -0.05, zOff);
            handleGroup.add(rivet);
        });

        // Position and orient handle on the kadhai wall
        handleGroup.position.set(Math.cos(angle) * radius, height, Math.sin(angle) * radius);
        handleGroup.rotation.y = -angle;

        parent.add(handleGroup);
    }

    /**
     * 2. BRIGHT TRI-PLY HEXA SERIES DOSA TAWA (28cm • 3.5mm)
     * Shallow low-rimmed SS430 / 19500 Al / SS304 honeycomb tawa with mirror V-fork handle & rivets
     */
    createTawaModel() {
        const tawaGroup = new THREE.Group();
        tawaGroup.name = 'tawa';
        const mats = this.getMaterials();

        const tawaPoints = [
            new THREE.Vector2(0, 0),
            new THREE.Vector2(10.85, 0),
            new THREE.Vector2(11.65, 0.28),
            new THREE.Vector2(12.12, 1.05),
            new THREE.Vector2(12.26, 1.24)
        ];

        // Crisp charcoal honeycomb cooking floor material
        const hexaSurfaceMat = new THREE.MeshStandardMaterial({
            color: 0x26292e,
            metalness: 0.78,
            roughness: 0.28,
            side: THREE.DoubleSide
        });

        // Cutaway Group (90° opening revealing SS430 + 19500 Al core + SS304 Hexa top)
        const cutawayGroup = new THREE.Group();
        cutawayGroup.name = 'cutawayGroup';

        const cutOuterGeo = new THREE.LatheGeometry(tawaPoints, 64, Math.PI * 0.25, Math.PI * 1.5);
        const cutOuterMesh = new THREE.Mesh(cutOuterGeo, mats.steelOuter);
        cutOuterMesh.castShadow = true;
        cutawayGroup.add(cutOuterMesh);

        const corePoints = tawaPoints.map(p => new THREE.Vector2(p.x * 0.975, p.y + 0.16));
        const cutCoreGeo = new THREE.LatheGeometry(corePoints, 64, Math.PI * 0.25, Math.PI * 1.5);
        cutawayGroup.add(new THREE.Mesh(cutCoreGeo, mats.thermalCore));

        const topFloorCutGeo = new THREE.CircleGeometry(11.2, 64, Math.PI * 0.25, Math.PI * 1.5);
        topFloorCutGeo.rotateX(-Math.PI / 2);
        const topFloorCutMesh = new THREE.Mesh(topFloorCutGeo, hexaSurfaceMat);
        topFloorCutMesh.position.y = 0.44;
        cutawayGroup.add(topFloorCutMesh);

        // Full closed tawa
        const fullGroup = new THREE.Group();
        fullGroup.name = 'fullGroup';
        const fullGeo = new THREE.LatheGeometry(tawaPoints, 72, 0, Math.PI * 2);
        const fullMesh = new THREE.Mesh(fullGeo, mats.steelOuter);
        fullMesh.castShadow = true;
        fullGroup.add(fullMesh);

        const rimLipGeo = new THREE.TorusGeometry(12.24, 0.16, 16, 72);
        rimLipGeo.rotateX(Math.PI / 2);
        const rimLip = new THREE.Mesh(rimLipGeo, mats.steelOuter);
        rimLip.position.y = 1.22;
        fullGroup.add(rimLip);

        const topFloorGeo = new THREE.CircleGeometry(11.3, 64);
        topFloorGeo.rotateX(-Math.PI / 2);
        const topFloorMesh = new THREE.Mesh(topFloorGeo, hexaSurfaceMat);
        topFloorMesh.position.y = 0.34;
        fullGroup.add(topFloorMesh);

        // Exploded 3-layer Tri-Ply view
        const explodedGroup = new THREE.Group();
        explodedGroup.name = 'explodedGroup';
        const expBase = new THREE.Mesh(fullGeo, mats.steelOuter);
        expBase.position.y = -3;
        const expCore = new THREE.Mesh(fullGeo, mats.thermalCore);
        expCore.position.y = 0;
        const expTop = new THREE.Mesh(topFloorGeo.clone(), hexaSurfaceMat);
        expTop.position.y = 3;
        explodedGroup.add(expBase, expCore, expTop);

        // V-Split Wishbone Mirror Stainless Handle with Twin Dome Rivets & Teardrop Eye (Zero scale.y drift)
        const handleGroup = new THREE.Group();
        const bracket = new THREE.Mesh(new THREE.BoxGeometry(0.56, 0.72, 3.85), mats.steelOuter);
        bracket.position.set(12.11, 0.88, 0);
        handleGroup.add(bracket);

        [-1, 1].forEach((side) => {
            const rivet = new THREE.Mesh(new THREE.SphereGeometry(0.30, 14, 12), mats.steelOuter);
            rivet.position.set(11.42, 0.82, side * 1.38);
            handleGroup.add(rivet);

            const forkCurve = new THREE.CubicBezierCurve3(
                new THREE.Vector3(12.21, 0.90, side * 1.35),
                new THREE.Vector3(13.16, 1.10, side * 1.15),
                new THREE.Vector3(14.31, 1.38, side * 0.56),
                new THREE.Vector3(15.56, 1.56, side * 0.28)
            );
            const forkMesh = new THREE.Mesh(new THREE.TubeGeometry(forkCurve, 18, 0.21, 12, false), mats.steelOuter);
            handleGroup.add(forkMesh);
        });

        const collar = new THREE.Mesh(new THREE.CylinderGeometry(0.36, 0.46, 0.85, 16), mats.steelOuter);
        collar.rotation.z = Math.PI / 2 - 0.115;
        collar.position.set(15.24, 1.52, 0);
        handleGroup.add(collar);

        const barShape = new THREE.Shape();
        barShape.moveTo(0, -0.52);
        barShape.lineTo(1.2, -0.42);
        barShape.lineTo(9.8, -0.56);
        barShape.quadraticCurveTo(11.6, -0.68, 12.9, -0.30);
        barShape.quadraticCurveTo(13.5, 0, 12.9, 0.30);
        barShape.quadraticCurveTo(11.6, 0.68, 9.8, 0.56);
        barShape.lineTo(1.2, 0.42);
        barShape.lineTo(0, 0.52);
        barShape.closePath();

        const eyeHole = new THREE.Path();
        eyeHole.moveTo(10.55, -0.34);
        eyeHole.quadraticCurveTo(12.2, -0.14, 12.6, 0);
        eyeHole.quadraticCurveTo(12.2, 0.14, 10.55, 0.34);
        eyeHole.quadraticCurveTo(10.35, 0, 10.55, -0.34);
        barShape.holes.push(eyeHole);

        const barGeo = new THREE.ExtrudeGeometry(barShape, {
            depth: 0.22,
            bevelEnabled: true,
            bevelThickness: 0.18,
            bevelSize: 0.14,
            bevelSegments: 4,
            curveSegments: 20
        });
        barGeo.rotateX(Math.PI / 2);

        const barMesh = new THREE.Mesh(barGeo, mats.steelOuter);
        barMesh.position.set(15.0, 1.62, 0);
        barMesh.rotation.z = 0.115;
        barMesh.castShadow = true;
        handleGroup.add(barMesh);

        tawaGroup.add(cutawayGroup, fullGroup, explodedGroup, handleGroup);

        fullGroup.visible = false;
        explodedGroup.visible = false;

        return tawaGroup;
    }

    /**
     * 3. HAND-HAMMERED BRASS PATILA 3D MODEL
     * Round pot with pure tin Kalai lining and hammered brass wall
     */
    createBrassPatilaModel() {
        const brassGroup = new THREE.Group();
        brassGroup.name = 'brass';
        const mats = this.getMaterials();

        const patilaPoints = [];
        const steps = 30;
        for (let i = 0; i <= steps; i++) {
            const t = i / steps;
            const r = t < 0.2 ? t * 25 : 5 + Math.sin(t * Math.PI) * 7.5;
            const y = t * 8.5;
            patilaPoints.push(new THREE.Vector2(r, y));
        }

        // Cutaway Group
        const cutawayGroup = new THREE.Group();
        cutawayGroup.name = 'cutawayGroup';

        const outerGeo = new THREE.LatheGeometry(patilaPoints, 64, Math.PI * 0.25, Math.PI * 1.5);
        const outerMesh = new THREE.Mesh(outerGeo, mats.beatenBrass);
        outerMesh.castShadow = true;
        cutawayGroup.add(outerMesh);

        // Inner Tin Lining (Kalai)
        const innerPoints = patilaPoints.map(p => new THREE.Vector2(p.x * 0.97, p.y + 0.15));
        const innerGeo = new THREE.LatheGeometry(innerPoints, 64, Math.PI * 0.25, Math.PI * 1.5);
        const innerMesh = new THREE.Mesh(innerGeo, mats.tinLining);
        cutawayGroup.add(innerMesh);

        // Full Group
        const fullGroup = new THREE.Group();
        fullGroup.name = 'fullGroup';
        const fullGeo = new THREE.LatheGeometry(patilaPoints, 64, 0, Math.PI * 2);
        const fullMesh = new THREE.Mesh(fullGeo, mats.beatenBrass);
        fullGroup.add(fullMesh);

        // Exploded Group
        const explodedGroup = new THREE.Group();
        explodedGroup.name = 'explodedGroup';
        const expBrass = new THREE.Mesh(fullGeo, mats.beatenBrass);
        expBrass.position.y = -3;
        const expTin = new THREE.Mesh(fullGeo, mats.tinLining);
        expTin.position.y = 3;
        explodedGroup.add(expBrass, expTin);

        // Dual heavy curved brass handles
        const handlesGroup = new THREE.Group();
        this.createLoopHandle(handlesGroup, 10.8, 7.2, Math.PI * 0.05, mats.beatenBrass, 'KALAI');
        this.createLoopHandle(handlesGroup, 10.8, 7.2, Math.PI * 1.05, mats.beatenBrass, 'KALAI');

        brassGroup.add(cutawayGroup, fullGroup, explodedGroup, handlesGroup);
        fullGroup.visible = false;
        explodedGroup.visible = false;

        return brassGroup;
    }

    /**
     * 4. TRI-PLY HONEYCOMB SKILLET 3D MODEL
     */
    createSkilletModel() {
        const skilletGroup = new THREE.Group();
        skilletGroup.name = 'skillet';
        const mats = this.getMaterials();

        const skilletPoints = [
            new THREE.Vector2(0, 0),
            new THREE.Vector2(8.5, 0),
            new THREE.Vector2(11.5, 1.2),
            new THREE.Vector2(12.8, 4.2),
            new THREE.Vector2(13.2, 4.8)
        ];

        const cutawayGroup = new THREE.Group();
        cutawayGroup.name = 'cutawayGroup';

        const outerGeo = new THREE.LatheGeometry(skilletPoints, 64, Math.PI * 0.25, Math.PI * 1.5);
        const outerMesh = new THREE.Mesh(outerGeo, mats.steelOuter);
        cutawayGroup.add(outerMesh);

        const midPoints = skilletPoints.map(p => new THREE.Vector2(p.x * 0.985, p.y + 0.12));
        const midMesh = new THREE.Mesh(new THREE.LatheGeometry(midPoints, 64, Math.PI * 0.25, Math.PI * 1.5), mats.thermalCore);
        cutawayGroup.add(midMesh);

        const innerPoints = skilletPoints.map(p => new THREE.Vector2(p.x * 0.97, p.y + 0.25));
        const innerMesh = new THREE.Mesh(new THREE.LatheGeometry(innerPoints, 64, Math.PI * 0.25, Math.PI * 1.5), mats.steelInner);
        cutawayGroup.add(innerMesh);

        // Full & Exploded
        const fullGroup = new THREE.Group();
        fullGroup.name = 'fullGroup';
        const fullGeo = new THREE.LatheGeometry(skilletPoints, 64, 0, Math.PI * 2);
        const fullMesh = new THREE.Mesh(fullGeo, mats.steelInner);
        fullGroup.add(fullMesh);

        const explodedGroup = new THREE.Group();
        explodedGroup.name = 'explodedGroup';
        const exp1 = new THREE.Mesh(fullGeo, mats.steelOuter); exp1.position.y = -3;
        const exp2 = new THREE.Mesh(fullGeo, mats.thermalCore); exp2.position.y = 0;
        const exp3 = new THREE.Mesh(fullGeo, mats.steelInner); exp3.position.y = 3;
        explodedGroup.add(exp1, exp2, exp3);

        // Stainless steel hollow cast handle
        const handleGroup = new THREE.Group();
        const handleStem = new THREE.Mesh(new THREE.CylinderGeometry(0.7, 0.9, 13, 24), mats.steelInner);
        handleStem.rotation.z = Math.PI / 2 - 0.15;
        handleStem.position.set(19.5, 4.5, 0);
        handleGroup.add(handleStem);

        skilletGroup.add(cutawayGroup, fullGroup, explodedGroup, handleGroup);
        fullGroup.visible = false;
        explodedGroup.visible = false;

        return skilletGroup;
    }

    /**
     * Switch Product
     */
    switchProduct(productKey, mode = 'cutaway') {
        this.currentProduct = productKey;
        this.currentMode = mode;

        Object.keys(this.models).forEach(key => {
            this.models[key].visible = (key === productKey);
        });

        this.setMode(mode);
        this.updateCalloutText(productKey);
    }

    /**
     * Set View Mode ('cutaway' | 'exploded' | 'full' | 'thermal')
     */
    setMode(mode) {
        this.currentMode = mode;
        const model = this.models[this.currentProduct];
        if (!model) return;

        const cutaway = model.getObjectByName('cutawayGroup');
        const full = model.getObjectByName('fullGroup');
        const exploded = model.getObjectByName('explodedGroup');

        if (cutaway) cutaway.visible = (mode === 'cutaway');
        if (full) full.visible = (mode === 'full');
        if (exploded) exploded.visible = (mode === 'exploded');

        // Thermal effect
        if (mode === 'thermal') {
            if (cutaway) cutaway.visible = true;
            this.animateThermal = true;
        } else {
            this.animateThermal = false;
        }

        // Toggle callout annotations visibility
        const calloutsWrapper = document.getElementById('3d-callouts-overlay');
        if (calloutsWrapper) {
            calloutsWrapper.style.display = (mode === 'cutaway' || mode === 'exploded') ? 'block' : 'none';
        }
    }

    /**
     * Update Callout Text on the UI based on selected product
     */
    updateCalloutText(productKey) {
        const p1Title = document.getElementById('pointer-1-title');
        const p1Desc = document.getElementById('pointer-1-desc');
        const p2Title = document.getElementById('pointer-2-title');
        const p2Desc = document.getElementById('pointer-2-desc');
        const p3Title = document.getElementById('pointer-3-title');
        const p3Desc = document.getElementById('pointer-3-desc');

        if (productKey === 'kadhai' || productKey === 'skillet') {
            if (p1Title) p1Title.textContent = 'Layer 1: Magnetic Steel (430 Grade)';
            if (p1Desc) p1Desc.textContent = 'Induction-ready armored base, warp-resistant on high heat.';
            if (p2Title) p2Title.textContent = 'Layer 2: 99.5% Pure Aluminum Core';
            if (p2Desc) p2Desc.textContent = 'Encapsulated thermal core radiates heat right up to the flared rim.';
            if (p3Title) p3Title.textContent = 'Layer 3: 18/10 Surgical Steel';
            if (p3Desc) p3Desc.textContent = '100% non-reactive with tomatoes & tamarind. Preserves authentic flavor.';
        } else if (productKey === 'tawa') {
            if (p1Title) p1Title.textContent = 'Layer 1: Precision Induction Base';
            if (p1Desc) p1Desc.textContent = 'Lathe-turned flat bottom sits flush on flat induction & gas trivets.';
            if (p2Title) p2Title.textContent = 'Layer 2: Heavy Grey Cast Iron (4.5mm)';
            if (p2Desc) p2Desc.textContent = '2.85 kg dense iron mass stores high thermal reserve for crisp dosas.';
            if (p3Title) p3Title.textContent = 'Layer 3: Wood-Fired Mustard Oil Patina';
            if (p3Desc) p3Desc.textContent = 'Micro-porous natural seasoning baked 3 times at 450°C. 0% Teflon.';
        } else if (productKey === 'brass') {
            if (p1Title) p1Title.textContent = 'Layer 1: Virgin Hammered Brass';
            if (p1Desc) p1Desc.textContent = 'Hand-beaten bell metal alloy retains soothing slow cooking heat.';
            if (p2Title) p2Title.textContent = 'Layer 2: Hand-Hammered Dimples';
            if (p2Desc) p2Desc.textContent = 'Crafted by hereditary Thatheras for optimal heat circulation.';
            if (p3Title) p3Title.textContent = 'Layer 3: Pure Tin (Kalai) Barrier';
            if (p3Desc) p3Desc.textContent = 'Traditional Ayurvedic lining enables safe cooking of acidic recipes.';
        }
    }

    onResize() {
        if (!this.container || !this.renderer || !this.camera) return;
        const width = this.container.clientWidth || (this.container.parentElement ? this.container.parentElement.clientWidth : 450) || 450;
        const height = this.container.clientHeight || (this.container.parentElement ? this.container.parentElement.clientHeight : 450) || 450;
        this.camera.aspect = width / height;
        this.camera.updateProjectionMatrix();
        this.renderer.setSize(width, height);
    }

    animate() {
        requestAnimationFrame(this.animate);
        const delta = this.clock.getDelta();

        // Update controls
        this.controls.update();

        // Subtle idle wobble/rotation
        const activeModel = this.models[this.currentProduct];
        if (activeModel && !this.controls.state) {
            // Gentle idle sway
            activeModel.rotation.y += 0.004;
        }

        this.renderer.render(this.scene, this.camera);
    }
}

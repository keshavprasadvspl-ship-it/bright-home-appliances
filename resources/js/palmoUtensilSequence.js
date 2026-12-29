// BRIGHT HOME APPLIANCES - Continuous Photorealistic 3D WebGL Showcase Engine
// Features Studio HDR Environment Map, Procedural Brushed Metal, Hexa Honeycomb & Cast Textures,
// Real-time PBR Reflections, Contact Ground Shadows, and 90° Tri-Ply Metallurgy Cutaway.
// Supports dynamic scaling, smooth camera damping, and procedural models for Kadai, Tawa, Cooker & Fry Pan.

import * as THREE from 'three';

export class PalmoUtensilSequence {
    constructor() {
        this.wrapper = document.getElementById('utensil-sequence');
        this.pinContainer = document.getElementById('utensil-canvas-pin');
        this.canvas = document.getElementById('palmo-3d-utensil-canvas');
        if (!this.wrapper || !this.pinContainer || !this.canvas) return;

        this.init();
    }

    init() {
        this.scrollProgress = 0;
        this.targetProgress = 0;
        this.mouseX = 0;
        this.mouseY = 0;
        this.targetMouseX = 0;
        this.targetMouseY = 0;
        const requestedDefault = (typeof window.DEFAULT_3D_PRODUCT === 'string') ? window.DEFAULT_3D_PRODUCT : 'frypan';
        this.currentProduct = ['kadhai', 'tawa', 'cooker', 'frypan'].includes(requestedDefault) ? requestedDefault : 'frypan';

        // Read dynamic configuration from admin settings if injected
        this.baseScaleFactor = (typeof window.MODEL_SCALE_FACTOR === 'number') ? window.MODEL_SCALE_FACTOR : 0.78;
        this.lerpDamping = (typeof window.MODEL_SMOOTHNESS === 'number') ? window.MODEL_SMOOTHNESS : 0.055;

        // Section wrappers for exact DOM-aligned sticky phases
        this.benefitsEl = document.getElementById('benefits');
        this.sequenceEl = document.getElementById('sequence-animation');
        this.benefitsStartP = 0.17;
        this.cutawayStartP = 0.54;

        // DOM elements
        this.counterEl = document.getElementById('sequence-counter');
        this.phaseTitleEl = document.getElementById('sequence-phase-title');
        this.progressBarEl = document.getElementById('sequence-progress-bar');
        this.productTitleEl = document.getElementById('sequence-product-title');
        this.productDescEl = document.getElementById('sequence-product-desc');
        this.callouts = document.getElementById('utensil-callout-lines');
        this.coreGlow = document.getElementById('utensil-ambient-glow');

        // Benefits orbiting badges
        this.badges = [
            document.getElementById('benefit-badge-1'),
            document.getElementById('benefit-badge-2'),
            document.getElementById('benefit-badge-3'),
            document.getElementById('benefit-badge-4'),
        ].filter(Boolean);

        // Product metadata dictionary tailored to Bright Home Appliances
        this.products = {
            kadhai: {
                title: 'Bright Tri-Ply Deep Kadai (2.6L)',
                desc: 'Constructed with Food Grade SS304 etched hexagonal surface, a high-efficiency 19500 aluminium core for heat conduction, and magnetic 430 induction armor.',
                l1: 'Magnetic 430 Induction Armor',
                l2: 'Aluminium Core for Heat Conduction (19500 Aluminium)',
                l3: 'Food Grade SS304 – Protective Etched Hexagonal Matrix'
            },
            tawa: {
                title: 'Bright Tri-Ply Hexa Series Dosa Tawa (28cm)',
                desc: 'Original 28 cm (3.5 mm) Tri-Ply Hexa Series Dosa Tawa with laser-etched SS304 honeycomb matrix, chevron rim collar, 19500 aluminium core, and riveted V-fork stainless handle.',
                l1: 'Magnetic SS 430 Base (IS: 14756 • 28cm / 3.5mm)',
                l2: '19500 Aluminium Core for Heat Conduction',
                l3: 'Food Grade SS304 – Protective Etched Hexagonal Matrix'
            },
            cooker: {
                title: 'Bright Tri-Ply Outer Lid Pressure Cooker (3L)',
                desc: '3-layer encapsulated body cooks efficiently while preserving natural flavors. Features 19500 aluminium core for heat conduction and SS304 food-contact interior.',
                l1: 'Magnetic 430 Induction Armor',
                l2: 'Aluminium Core for Heat Conduction (19500 Aluminium)',
                l3: 'Food Grade SS304 – Protective Etched Hexagonal Matrix'
            },
            frypan: {
                title: 'Bright Hexa-Grid Honeycomb Fry Pan (24cm)',
                desc: 'Food Grade SS304 with protective etched hexagonal matrix shields the cooking surface, bonded over a 19500 aluminium core for even heat conduction.',
                l1: 'Magnetic 430 Induction Armor',
                l2: 'Aluminium Core for Heat Conduction (19500 Aluminium)',
                l3: 'Food Grade SS304 – Protective Etched Hexagonal Matrix'
            }
        };

        // Render loop state, 360° interactive drag rotation & DOM write memoization
        this.isVisible = true;
        this.rafId = null;
        this.userRotX = 0;
        this.userRotY = 0;
        this.targetUserRotX = 0;
        this.targetUserRotY = 0;
        this.isDragging = false;
        this.autoSpin = false;
        this.dragLastX = 0;
        this.dragLastY = 0;
        this._lastAngleDeg = -1;
        this._lastCounter = -1;
        this._lastPhaseTitle = '';
        this._lastGlowOpacity = '';
        this._lastCalloutOpacity = '';

        // Initialize Photorealistic Three.js Scene
        this.initWebGL();

        // Event listeners & loops
        this.initEventListeners();
        this.initProductTabs();
        this.onScroll();
        this.startLoop();
    }

    initWebGL() {
        const width = this.canvas.clientWidth || window.innerWidth;
        const height = this.canvas.clientHeight || window.innerHeight;

        // 1. Scene
        this.scene = new THREE.Scene();

        // 2. Camera with natural product lens (38 deg FOV)
        const aspect = width / height;
        this.camera = new THREE.PerspectiveCamera(38, aspect, 0.1, 1000);
        this.camera.position.set(0, 11, 36);
        this.camera.lookAt(0, 0, 0);

        // 3. High-Fidelity WebGL Renderer
        this.renderer = new THREE.WebGLRenderer({
            canvas: this.canvas,
            alpha: true,
            antialias: true,
            powerPreference: 'high-performance'
        });
        this.renderer.setSize(width, height);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.45;

        // 4. Photorealistic Studio Environment Map (IBL)
        this.setupStudioEnvironment();

        // 5. Studio Physical Lighting Rig
        this.setupLighting();

        // 6. Generate Procedural High-Res Metal Textures
        this.generateTextures();

        // 7. PBR Materials & High-Fidelity 3D Models
        this.buildMaterials();
        this.build3DModels();

        // 8. Ground Contact Shadow
        this.setupContactShadow();

        // 9. Initial Product (Defaults to Bright Hexa-Grid Honeycomb Fry Pan or Admin-selected Default)
        this.switch3DProduct(this.currentProduct);
    }

    setupStudioEnvironment() {
        const pmremGenerator = new THREE.PMREMGenerator(this.renderer);
        pmremGenerator.compileEquirectangularShader();

        const canvas = document.createElement('canvas');
        canvas.width = 512;
        canvas.height = 256;
        const ctx = canvas.getContext('2d');

        // Studio gradient backdrop
        const grad = ctx.createLinearGradient(0, 0, 0, 256);
        grad.addColorStop(0, '#2d2824');
        grad.addColorStop(0.5, '#171513');
        grad.addColorStop(1, '#0c0b0a');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, 512, 256);

        // Top Main Overhead Softbox
        const topSoftbox = ctx.createRadialGradient(256, 65, 8, 256, 65, 120);
        topSoftbox.addColorStop(0, '#ffffff');
        topSoftbox.addColorStop(0.35, '#fff9f0');
        topSoftbox.addColorStop(0.7, 'rgba(255, 240, 220, 0.35)');
        topSoftbox.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = topSoftbox;
        ctx.fillRect(90, 0, 332, 160);

        // Left Warm Studio Strip Light
        const leftStrip = ctx.createLinearGradient(60, 0, 110, 0);
        leftStrip.addColorStop(0, 'rgba(0,0,0,0)');
        leftStrip.addColorStop(0.5, '#ffd699');
        leftStrip.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = leftStrip;
        ctx.fillRect(60, 40, 50, 180);

        // Right Cool Daylight Rim Light
        const rightStrip = ctx.createLinearGradient(400, 0, 450, 0);
        rightStrip.addColorStop(0, 'rgba(0,0,0,0)');
        rightStrip.addColorStop(0.5, '#e6f0ff');
        rightStrip.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = rightStrip;
        ctx.fillRect(400, 40, 50, 180);

        const envTexture = new THREE.CanvasTexture(canvas);
        envTexture.mapping = THREE.EquirectangularReflectionMapping;
        const envMap = pmremGenerator.fromEquirectangular(envTexture).texture;
        this.scene.environment = envMap;
        envTexture.dispose();
        pmremGenerator.dispose();
    }

    setupLighting() {
        const ambient = new THREE.AmbientLight(0xfff5dc, 1.3);
        this.scene.add(ambient);

        const keyLight = new THREE.DirectionalLight(0xfff9eb, 2.3);
        keyLight.position.set(16, 24, 18);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.width = 512;
        keyLight.shadow.mapSize.height = 512;
        keyLight.shadow.bias = -0.0005;
        this.scene.add(keyLight);

        const fillLight = new THREE.DirectionalLight(0xffe7aa, 1.25);
        fillLight.position.set(-18, 14, 14);
        this.scene.add(fillLight);

        const rimLight = new THREE.DirectionalLight(0xfff0d4, 2.1);
        rimLight.position.set(0, 18, -20);
        this.scene.add(rimLight);

        const bounceLight = new THREE.DirectionalLight(0xfff5e6, 0.7);
        bounceLight.position.set(0, -15, 10);
        this.scene.add(bounceLight);
    }

    generateTextures() {
        this.textures = {};

        // 1. Concentric Radial Brushed Metal Texture (256x256 for fast CPU boot)
        const brushCanvas = document.createElement('canvas');
        brushCanvas.width = 256;
        brushCanvas.height = 256;
        const bCtx = brushCanvas.getContext('2d');
        bCtx.fillStyle = '#808080';
        bCtx.fillRect(0, 0, 256, 256);

        const cx = 128;
        const cy = 128;
        bCtx.lineWidth = 1;
        for (let r = 2; r < 128; r += 2) {
            const alpha = 0.08 + Math.random() * 0.14;
            const shade = Math.random() > 0.5 ? 255 : 0;
            bCtx.strokeStyle = `rgba(${shade},${shade},${shade},${alpha})`;
            bCtx.beginPath();
            bCtx.arc(cx, cy, r, 0, Math.PI * 2);
            bCtx.stroke();
        }
        this.textures.brushedRadial = new THREE.CanvasTexture(brushCanvas);
        this.textures.brushedRadial.wrapS = THREE.RepeatWrapping;
        this.textures.brushedRadial.wrapT = THREE.RepeatWrapping;

        // 2. Sand-Cast Grain & Micro-Pitting Normal Map
        const ironCanvas = document.createElement('canvas');
        ironCanvas.width = 256;
        ironCanvas.height = 256;
        const iCtx = ironCanvas.getContext('2d');
        const imgData = iCtx.createImageData(256, 256);
        for (let i = 0; i < imgData.data.length; i += 4) {
            const noise = Math.floor(115 + Math.random() * 26);
            imgData.data[i] = noise;
            imgData.data[i + 1] = noise;
            imgData.data[i + 2] = 255;
            imgData.data[i + 3] = 255;
        }
        iCtx.putImageData(imgData, 0, 0);
        this.textures.castIronNormal = new THREE.CanvasTexture(ironCanvas);
        this.textures.castIronNormal.wrapS = THREE.RepeatWrapping;
        this.textures.castIronNormal.wrapT = THREE.RepeatWrapping;
        this.textures.castIronNormal.repeat.set(4, 4);

        // 3. Protective Etched Hexagonal Matrix Maps (Subtle Warm Golden SS304 + Crisp Hex Relief)
        const hexCanvas = document.createElement('canvas');
        hexCanvas.width = 256;
        hexCanvas.height = 256;
        const hCtx = hexCanvas.getContext('2d');
        hCtx.fillStyle = '#e5dfcf';
        hCtx.fillRect(0, 0, 256, 256);
        hCtx.strokeStyle = '#d4bd83';
        hCtx.lineWidth = 2.2;

        // Dark graphite honeycomb non-stick canvas for Frypan Hexa-Grid surface
        const hexaDarkCanvas = document.createElement('canvas');
        hexaDarkCanvas.width = 256;
        hexaDarkCanvas.height = 256;
        const hdCtx = hexaDarkCanvas.getContext('2d');
        hdCtx.fillStyle = '#26282c';
        hdCtx.fillRect(0, 0, 256, 256);
        hdCtx.strokeStyle = '#ede0be';
        hdCtx.lineWidth = 2.2;

        const hexBumpCanvas = document.createElement('canvas');
        hexBumpCanvas.width = 256;
        hexBumpCanvas.height = 256;
        const hbCtx = hexBumpCanvas.getContext('2d');
        hbCtx.fillStyle = '#404040';
        hbCtx.fillRect(0, 0, 256, 256);
        hbCtx.strokeStyle = '#ffffff';
        hbCtx.lineWidth = 2.6;

        const hexR = 12;
        for (let y = 0; y < 270; y += hexR * 1.5) {
            for (let x = 0; x < 270; x += hexR * Math.sqrt(3)) {
                const ox = (Math.round(y / (hexR * 1.5)) % 2 === 0) ? 0 : (hexR * Math.sqrt(3)) / 2;
                [hCtx, hdCtx, hbCtx].forEach((ctx) => {
                    ctx.beginPath();
                    for (let a = 0; a < 6; a++) {
                        const angle = (a * 60) * Math.PI / 180;
                        const px = (x + ox) + hexR * Math.cos(angle);
                        const py = y + hexR * Math.sin(angle);
                        if (a === 0) ctx.moveTo(px, py);
                        else ctx.lineTo(px, py);
                    }
                    ctx.closePath();
                    ctx.stroke();
                });
            }
        }
        this.textures.hexaGrid = new THREE.CanvasTexture(hexCanvas);
        this.textures.hexaGrid.wrapS = THREE.RepeatWrapping;
        this.textures.hexaGrid.wrapT = THREE.RepeatWrapping;
        this.textures.hexaGrid.repeat.set(9, 9);

        this.textures.hexaDarkGrid = new THREE.CanvasTexture(hexaDarkCanvas);
        this.textures.hexaDarkGrid.wrapS = THREE.RepeatWrapping;
        this.textures.hexaDarkGrid.wrapT = THREE.RepeatWrapping;
        this.textures.hexaDarkGrid.repeat.set(9, 9);

        this.textures.hexaBump = new THREE.CanvasTexture(hexBumpCanvas);
        this.textures.hexaBump.wrapS = THREE.RepeatWrapping;
        this.textures.hexaBump.wrapT = THREE.RepeatWrapping;
        this.textures.hexaBump.repeat.set(9, 9);

        // 4. Soft Ground Contact Shadow Texture
        const shadowCanvas = document.createElement('canvas');
        shadowCanvas.width = 256;
        shadowCanvas.height = 256;
        const sCtx = shadowCanvas.getContext('2d');
        const sGrad = sCtx.createRadialGradient(128, 128, 15, 128, 128, 120);
        sGrad.addColorStop(0, 'rgba(20, 18, 16, 0.55)');
        sGrad.addColorStop(0.45, 'rgba(20, 18, 16, 0.25)');
        sGrad.addColorStop(1, 'rgba(0, 0, 0, 0)');
        sCtx.fillStyle = sGrad;
        sCtx.fillRect(0, 0, 256, 256);
        this.textures.contactShadow = new THREE.CanvasTexture(shadowCanvas);

        // 5. High-Definition Planar Hexa Tawa Floor & Bump (Crisp Dark Valleys + Reflective Steel Ribs)
        const tHexCanvas = document.createElement('canvas');
        tHexCanvas.width = 512;
        tHexCanvas.height = 512;
        const thCtx = tHexCanvas.getContext('2d');
        thCtx.fillStyle = '#25282c';
        thCtx.fillRect(0, 0, 512, 512);

        const tBumpCanvas = document.createElement('canvas');
        tBumpCanvas.width = 512;
        tBumpCanvas.height = 512;
        const tbCtx = tBumpCanvas.getContext('2d');
        tbCtx.fillStyle = '#181818';
        tbCtx.fillRect(0, 0, 512, 512);

        const tR = 16;
        const tW = tR * Math.sqrt(3);
        const tH = tR * 1.5;
        for (let row = -1; row < 512 / tH + 2; row++) {
            for (let col = -1; col < 512 / tW + 2; col++) {
                const pxC = col * tW + (row % 2 === 0 ? 0 : tW / 2);
                const pyC = row * tH;

                [
                    { ctx: thCtx, style: '#e3e6ea', width: 2.8 },
                    { ctx: tbCtx, style: '#ffffff', width: 3.4 }
                ].forEach(({ ctx, style, width }) => {
                    ctx.strokeStyle = style;
                    ctx.lineWidth = width;
                    ctx.beginPath();
                    for (let a = 0; a < 6; a++) {
                        const ang = (Math.PI / 3) * a + Math.PI / 6;
                        const px = pxC + tR * Math.cos(ang);
                        const py = pyC + tR * Math.sin(ang);
                        if (a === 0) ctx.moveTo(px, py);
                        else ctx.lineTo(px, py);
                    }
                    ctx.closePath();
                    ctx.stroke();
                });
            }
        }
        this.textures.tawaHexaFloor = new THREE.CanvasTexture(tHexCanvas);
        this.textures.tawaHexaFloor.wrapS = THREE.RepeatWrapping;
        this.textures.tawaHexaFloor.wrapT = THREE.RepeatWrapping;
        this.textures.tawaHexaFloor.repeat.set(5.5, 5.5);

        this.textures.tawaHexaFloorBump = new THREE.CanvasTexture(tBumpCanvas);
        this.textures.tawaHexaFloorBump.wrapS = THREE.RepeatWrapping;
        this.textures.tawaHexaFloorBump.wrapT = THREE.RepeatWrapping;
        this.textures.tawaHexaFloorBump.repeat.set(5.5, 5.5);

        // 6. Diagonal-Hatched Chevron Inner Rim Collar Texture (Matches Original Hexa Tawa Rim)
        const chevCanvas = document.createElement('canvas');
        chevCanvas.width = 512;
        chevCanvas.height = 96;
        const chCtx = chevCanvas.getContext('2d');
        chCtx.fillStyle = '#2c2f34';
        chCtx.fillRect(0, 0, 512, 96);
        chCtx.fillStyle = '#d9dde2';
        chCtx.fillRect(0, 0, 512, 10);
        chCtx.fillRect(0, 86, 512, 10);
        chCtx.strokeStyle = '#e5e9ee';
        chCtx.lineWidth = 4.5;
        for (let x = -96; x < 608; x += 14) {
            chCtx.beginPath();
            chCtx.moveTo(x, 10);
            chCtx.lineTo(x + 28, 48);
            chCtx.lineTo(x, 86);
            chCtx.stroke();
        }
        this.textures.hexaChevronCollar = new THREE.CanvasTexture(chevCanvas);
        this.textures.hexaChevronCollar.wrapS = THREE.RepeatWrapping;
        this.textures.hexaChevronCollar.wrapT = THREE.ClampToEdgeWrapping;
        this.textures.hexaChevronCollar.repeat.set(14, 1);

        // 7. Brushed SS 430 Induction Bottom with Centered Laser Stamp (Bright IS:14756 28cm 3.5mm)
        const botCanvas = document.createElement('canvas');
        botCanvas.width = 512;
        botCanvas.height = 512;
        const btCtx = botCanvas.getContext('2d');
        const bcx = 256;
        const bcy = 256;

        // Radial stainless steel anisotropic sheen + concentric lathe brushing
        const metalSweep = btCtx.createLinearGradient(0, 0, 512, 512);
        metalSweep.addColorStop(0, '#cfd4da');
        metalSweep.addColorStop(0.28, '#eef1f5');
        metalSweep.addColorStop(0.5, '#c8cdd4');
        metalSweep.addColorStop(0.74, '#f1f4f8');
        metalSweep.addColorStop(1, '#cfd4da');
        btCtx.fillStyle = metalSweep;
        btCtx.fillRect(0, 0, 512, 512);

        for (let r = 4; r < 252; r += 2) {
            btCtx.strokeStyle = r % 4 === 0 ? 'rgba(255,255,255,0.20)' : 'rgba(65,72,80,0.12)';
            btCtx.lineWidth = 1;
            btCtx.beginPath();
            btCtx.arc(bcx, bcy, r, 0, Math.PI * 2);
            btCtx.stroke();
        }

        // Helper for curved laser-etched arc lettering
        const drawArcText = (txt, radius, startAng, totalSpan, reverse = false) => {
            btCtx.save();
            btCtx.font = 'bold 13px Arial, sans-serif';
            btCtx.fillStyle = '#474c54';
            btCtx.textAlign = 'center';
            btCtx.textBaseline = 'middle';
            const step = totalSpan / Math.max(1, txt.length - 1);
            for (let i = 0; i < txt.length; i++) {
                const ang = reverse ? (startAng - i * step) : (startAng + i * step);
                btCtx.save();
                btCtx.translate(bcx + radius * Math.cos(ang), bcy + radius * Math.sin(ang));
                btCtx.rotate(reverse ? ang - Math.PI / 2 : ang + Math.PI / 2);
                btCtx.fillText(txt[i], 0, 0);
                btCtx.restore();
            }
            btCtx.restore();
        };

        drawArcText('SS 304  /  Aluminium 19500  /  SS 430', 102, -Math.PI * 0.86, Math.PI * 0.72, false);
        drawArcText('ELECTRIC, GAS, HALOGEN, INDUCTION', 102, Math.PI * 0.86, Math.PI * 0.72, true);

        // Center Bright® Wordmark + IS: 14756 + Dimensions
        btCtx.fillStyle = '#3f444c';
        btCtx.textAlign = 'center';
        btCtx.font = 'italic bold 31px Georgia, serif';
        btCtx.fillText('Bright®', bcx, bcy - 44);

        btCtx.font = 'bold 10px Arial, sans-serif';
        btCtx.fillText('IS: 14756', bcx + 14, bcy - 22);
        btCtx.strokeStyle = '#3f444c';
        btCtx.lineWidth = 1.8;
        btCtx.strokeRect(bcx - 10, bcy - 14, 34, 18);
        btCtx.font = 'bold 13px Arial, sans-serif';
        btCtx.fillText('ISI', bcx + 7, bcy);

        // 4 Stove Icons Row (Electric, Gas, Halogen, Induction)
        [-42, -14, 14, 42].forEach((ox, idx) => {
            btCtx.strokeStyle = '#474c54';
            btCtx.lineWidth = 1.5;
            btCtx.strokeRect(bcx + ox - 10, bcy + 12, 20, 18);
            btCtx.beginPath();
            if (idx === 0) btCtx.arc(bcx + ox, bcy + 21, 5, 0, Math.PI * 2);
            else if (idx === 1) { btCtx.moveTo(bcx + ox, bcy + 15); btCtx.lineTo(bcx + ox - 4, bcy + 26); btCtx.lineTo(bcx + ox + 4, bcy + 26); btCtx.closePath(); }
            else if (idx === 2) { btCtx.moveTo(bcx + ox - 5, bcy + 21); btCtx.lineTo(bcx + ox + 5, bcy + 21); }
            else { btCtx.arc(bcx + ox, bcy + 21, 4, 0, Math.PI * 2); btCtx.moveTo(bcx + ox - 7, bcy + 21); btCtx.lineTo(bcx + ox + 7, bcy + 21); }
            btCtx.stroke();
        });

        btCtx.font = 'bold 8.5px Arial, sans-serif';
        btCtx.fillText('HIGH QUALITY STAINLESS STEEL', bcx, bcy + 44);
        btCtx.font = 'bold 13px Arial, sans-serif';
        btCtx.fillText('28 cm    3.5 mm', bcx, bcy + 61);
        btCtx.font = 'bold 9.5px Arial, sans-serif';
        btCtx.fillText('06/26 A', bcx, bcy + 75);

        this.textures.tawaBottomStamp = new THREE.CanvasTexture(botCanvas);
    }

    buildMaterials() {
        this.mats = {
            // Top Layer: Food Grade SS304 (Subtle Slightly Golden Metallic + Protective Etched Hexagonal Matrix)
            steelMirrorInner: new THREE.MeshStandardMaterial({
                color: 0xf4ecd6,
                metalness: 0.90,
                roughness: 0.16,
                envMapIntensity: 2.1,
                map: this.textures.hexaGrid,
                bumpMap: this.textures.hexaBump,
                bumpScale: 0.04,
                side: THREE.DoubleSide
            }),

            // Bottom Layer: Brushed Magnetic 430 Stainless Base (Unchanged steel finish)
            steelBrushedOuter: new THREE.MeshStandardMaterial({
                color: 0xdde0e4,
                metalness: 0.92,
                roughness: 0.22,
                envMapIntensity: 1.8,
                bumpMap: this.textures.brushedRadial,
                bumpScale: 0.025,
                side: THREE.DoubleSide
            }),

            // Middle Layer: 19500 Aluminium Core for Heat Conduction (Yellow/Golden Metallic)
            thermalCoreOrange: new THREE.MeshStandardMaterial({
                color: 0xf5c518,
                emissive: 0x7c5c00,
                emissiveIntensity: 0.28,
                metalness: 0.80,
                roughness: 0.20,
                envMapIntensity: 2.1,
                side: THREE.DoubleSide
            }),

            // Hard Anodized / Cured Finish
            curedFinish: new THREE.MeshStandardMaterial({
                color: 0x222426,
                metalness: 0.70,
                roughness: 0.40,
                side: THREE.DoubleSide
            }),

            // Precision Machined Induction Disc
            machinedIronRing: new THREE.MeshStandardMaterial({
                color: 0x9aa0a6,
                metalness: 0.92,
                roughness: 0.20,
                bumpMap: this.textures.brushedRadial,
                bumpScale: 0.03
            }),

            // Golden Brass / Accent Metal
            goldenBrass: new THREE.MeshStandardMaterial({
                color: 0xd4af37,
                metalness: 0.90,
                roughness: 0.22,
                envMapIntensity: 2.2
            }),

            // Stay-Cool Stamped & Cast Handles
            castHandle: new THREE.MeshStandardMaterial({
                color: 0xe2e5ea,
                metalness: 0.94,
                roughness: 0.22,
                envMapIntensity: 2.0
            }),

            // Heat-Resistant Black Bakelite
            bakeliteHandle: new THREE.MeshStandardMaterial({
                color: 0x181818,
                metalness: 0.10,
                roughness: 0.35
            }),

            // Laser-Etched Hexa Matrix Material (Dark Charcoal Valleys + Slightly Golden SS304 Hex Ridges)
            hexaMatrix: new THREE.MeshStandardMaterial({
                color: 0xffffff,
                metalness: 0.82,
                roughness: 0.24,
                envMapIntensity: 1.9,
                map: this.textures.hexaDarkGrid,
                bumpMap: this.textures.hexaBump,
                bumpScale: 0.05,
                side: THREE.DoubleSide
            }),

            // High-Definition Planar Honeycomb Floor for Hexa Tawa
            tawaHexaMat: new THREE.MeshStandardMaterial({
                color: 0xfefcf6,
                metalness: 0.84,
                roughness: 0.22,
                envMapIntensity: 2.0,
                map: this.textures.tawaHexaFloor,
                bumpMap: this.textures.tawaHexaFloorBump,
                bumpScale: 0.055,
                side: THREE.DoubleSide
            }),

            // Diagonal Chevron Inner Rim Collar (Matches Original Tawa Photo)
            hexaChevronCollarMat: new THREE.MeshStandardMaterial({
                color: 0xffffff,
                metalness: 0.88,
                roughness: 0.20,
                envMapIntensity: 2.1,
                map: this.textures.hexaChevronCollar,
                side: THREE.DoubleSide
            }),

            // Radial Brushed Magnetic SS430 Bottom with Centered Laser Stamp
            tawaBottomPlateMat: new THREE.MeshStandardMaterial({
                color: 0xffffff,
                metalness: 0.86,
                roughness: 0.22,
                envMapIntensity: 1.95,
                map: this.textures.tawaBottomStamp,
                bumpMap: this.textures.brushedRadial,
                bumpScale: 0.02,
                side: THREE.DoubleSide
            }),

            // High-Luster Mirror Cast Stainless (Rolled Rim, Twin Rivets, V-Fork Wishbone Handle)
            mirrorStainlessRim: new THREE.MeshStandardMaterial({
                color: 0xf1f4f8,
                metalness: 0.96,
                roughness: 0.11,
                envMapIntensity: 2.35,
                side: THREE.DoubleSide
            })
        };
    }

    setupContactShadow() {
        const shadowGeo = new THREE.PlaneGeometry(30, 30);
        const shadowMat = new THREE.MeshBasicMaterial({
            map: this.textures.contactShadow,
            transparent: true,
            opacity: 0.65,
            depthWrite: false
        });
        this.contactShadowMesh = new THREE.Mesh(shadowGeo, shadowMat);
        this.contactShadowMesh.rotation.x = -Math.PI / 2;
        this.contactShadowMesh.position.y = -5.8;
        this.scene.add(this.contactShadowMesh);
    }

    build3DModels() {
        this.models = {};
        // Lazy build initial featured model upfront; build sibling models only when selected
        this.ensureModel(this.currentProduct);
    }

    ensureModel(productKey) {
        if (this.models[productKey]) {
            return this.models[productKey];
        }

        const builders = {
            kadhai: () => this.createKadhai3D(),
            tawa: () => this.createTawa3D(),
            cooker: () => this.createCooker3D(),
            frypan: () => this.createFrypan3D(),
        };

        if (!builders[productKey]) return null;

        const model = builders[productKey]();
        model.visible = false;
        this.models[productKey] = model;
        this.scene.add(model);
        return model;
    }

    /**
     * 1. 3D BRIGHT TRI-PLY DEEP KADHAI
     */
    createKadhai3D() {
        const root = new THREE.Group();
        root.name = 'kadhai_root';

        const points = [];
        const steps = 36;
        const radius = 11.4;
        const depth = 6.4;

        for (let i = 0; i <= steps; i++) {
            const t = i / steps;
            const r = t < 0.3 ? t * 9.5 : 3.2 + Math.pow(t, 0.72) * (radius - 3.2);
            const y = t < 0.22 ? 0 : Math.pow((t - 0.22) / 0.78, 1.38) * depth;
            points.push(new THREE.Vector2(r, y));
        }
        points.push(new THREE.Vector2(radius + 0.35, depth + 0.15));
        points.push(new THREE.Vector2(radius + 0.55, depth - 0.12));

        // Full Mesh Group
        const fullGroup = new THREE.Group();
        fullGroup.name = 'fullGroup';

        const outerGeo = new THREE.LatheGeometry(points, 72, 0, Math.PI * 2);
        const outerMesh = new THREE.Mesh(outerGeo, this.mats.steelBrushedOuter);
        outerMesh.castShadow = true;
        outerMesh.receiveShadow = true;
        fullGroup.add(outerMesh);

        const innerPoints = points.map(p => new THREE.Vector2(p.x * 0.938, p.y + 0.48));
        const innerGeo = new THREE.LatheGeometry(innerPoints, 72, 0, Math.PI * 2);
        const innerMesh = new THREE.Mesh(innerGeo, this.mats.steelMirrorInner);
        fullGroup.add(innerMesh);

        // Authentic Bright flat stamped loop handles on both sides matching bright_kadai.jpg
        this.addDeluxeLoopHandle(fullGroup, radius + 0.25, depth * 0.72, 0);
        this.addDeluxeLoopHandle(fullGroup, radius + 0.25, depth * 0.72, Math.PI);

        // Cutaway Group (90° slice with distinctly separated 3 layers)
        const cutawayGroup = new THREE.Group();
        cutawayGroup.name = 'cutawayGroup';

        const startA = Math.PI * 0.25;
        const sweepA = Math.PI * 1.5;

        const cutOuterGeo = new THREE.LatheGeometry(points, 72, startA, sweepA);
        const cutOuterMesh = new THREE.Mesh(cutOuterGeo, this.mats.steelBrushedOuter);
        cutawayGroup.add(cutOuterMesh);

        const corePoints = points.map(p => new THREE.Vector2(p.x * 0.968, p.y + 0.24));
        const cutCoreGeo = new THREE.LatheGeometry(corePoints, 72, startA, sweepA);
        const cutCoreMesh = new THREE.Mesh(cutCoreGeo, this.mats.thermalCoreOrange);
        cutawayGroup.add(cutCoreMesh);

        const cutInnerGeo = new THREE.LatheGeometry(innerPoints, 72, startA, sweepA);
        const cutInnerMesh = new THREE.Mesh(cutInnerGeo, this.mats.steelMirrorInner);
        cutawayGroup.add(cutInnerMesh);

        this.addRealisticCutawayCaps(cutawayGroup, points, startA, startA + sweepA);
        this.addDeluxeLoopHandle(cutawayGroup, radius + 0.25, depth * 0.72, Math.PI);

        root.add(fullGroup);
        root.add(cutawayGroup);

        fullGroup.visible = true;
        cutawayGroup.visible = false;
        return root;
    }

    /**
     * 2. ORIGINAL BRIGHT TRI-PLY HEXA SERIES DOSA TAWA (28cm • 3.5mm)
     * 1:1 3D replica built from original product photos:
     * - Crisp honeycomb floor + diagonal chevron-hatched inner rim collar + mirror rolled lip
     * - Twin inside dome rivets + forged mirror-stainless V-split wishbone handle + teardrop eye
     * - Radial brushed SS430 bottom plate with Bright® / IS: 14756 / SS 304 • Al 19500 • SS 430 laser stamp
     * - Section 3 Tri-Ply Cutaway revealing Bottom SS430 + 19500 Aluminium Core + SS304 Hexagonal Surface
     */
    createTawa3D() {
        const root = new THREE.Group();
        root.name = 'tawa_root';

        // Authentic shallow 28cm Hexa Dosa Tawa profile (12.2 radius, ~1.25 vertical rim wall)
        const outerPoints = [
            new THREE.Vector2(0, 0),
            new THREE.Vector2(10.85, 0),
            new THREE.Vector2(11.65, 0.28),
            new THREE.Vector2(12.12, 1.05),
            new THREE.Vector2(12.26, 1.24)
        ];

        // FULL MODE GROUP
        const fullGroup = new THREE.Group();
        fullGroup.name = 'fullGroup';

        // Mirror stainless chamfered heel & outer wall
        const fullShellGeo = new THREE.LatheGeometry(outerPoints, 84, 0, Math.PI * 2);
        const fullShellMesh = new THREE.Mesh(fullShellGeo, this.mats.mirrorStainlessRim);
        fullShellMesh.castShadow = true;
        fullShellMesh.receiveShadow = true;
        fullGroup.add(fullShellMesh);

        // Brushed Magnetic SS430 Induction Bottom Disc with Centered Laser Stamp
        const bottomDiscGeo = new THREE.CircleGeometry(10.86, 72);
        bottomDiscGeo.rotateX(Math.PI / 2);
        bottomDiscGeo.rotateY(Math.PI / 2);
        const bottomDiscMesh = new THREE.Mesh(bottomDiscGeo, this.mats.tawaBottomPlateMat);
        bottomDiscMesh.position.y = -0.02;
        fullGroup.add(bottomDiscMesh);

        // Rolled Mirror Stainless Steel Rim Lip
        const lipGeo = new THREE.TorusGeometry(12.24, 0.16, 18, 84);
        lipGeo.rotateX(Math.PI / 2);
        const lipMesh = new THREE.Mesh(lipGeo, this.mats.mirrorStainlessRim);
        lipMesh.position.y = 1.22;
        fullGroup.add(lipMesh);

        // Diagonal Chevron-Hatched Inner Collar Band (matching rim edge in top photos)
        const collarGeo = new THREE.CylinderGeometry(12.08, 11.24, 0.86, 84, 1, true);
        const collarMesh = new THREE.Mesh(collarGeo, this.mats.hexaChevronCollarMat);
        collarMesh.position.y = 0.78;
        fullGroup.add(collarMesh);

        // Crisp Planar Honeycomb Cooking Surface (Zero radial distortion)
        const floorGeo = new THREE.CircleGeometry(11.28, 72);
        floorGeo.rotateX(-Math.PI / 2);
        const floorMesh = new THREE.Mesh(floorGeo, this.mats.tawaHexaMat);
        floorMesh.position.y = 0.35;
        floorMesh.receiveShadow = true;
        fullGroup.add(floorMesh);

        // Signature V-Split Wishbone Stainless Handle with Twin Rivets & Teardrop Eye
        this.addVForkStainlessHandle(root, 12.16, 0.96, 11.42, 0.82);

        // CUTAWAY MODE GROUP (270° cutaway showcasing Tri-Ply SS304 + 19500 Al Core + SS430)
        const cutawayGroup = new THREE.Group();
        cutawayGroup.name = 'cutawayGroup';
        const startA = Math.PI * 0.25;
        const sweepA = Math.PI * 1.5;

        const cutOuterGeo = new THREE.LatheGeometry(outerPoints, 72, startA, sweepA);
        cutawayGroup.add(new THREE.Mesh(cutOuterGeo, this.mats.steelBrushedOuter));

        const cutBotGeo = new THREE.CircleGeometry(10.85, 64, Math.PI * 0.25, Math.PI * 1.5);
        cutBotGeo.rotateX(Math.PI / 2);
        cutBotGeo.rotateY(Math.PI / 2);
        const cutBotMesh = new THREE.Mesh(cutBotGeo, this.mats.tawaBottomPlateMat);
        cutBotMesh.position.y = -0.02;
        cutawayGroup.add(cutBotMesh);

        const corePoints = outerPoints.map(p => new THREE.Vector2(p.x * 0.975, p.y + 0.16));
        const cutCoreGeo = new THREE.LatheGeometry(corePoints, 72, startA, sweepA);
        cutawayGroup.add(new THREE.Mesh(cutCoreGeo, this.mats.thermalCoreOrange));

        const cutCollarGeo = new THREE.CylinderGeometry(11.9, 11.1, 0.82, 72, 1, true, startA, sweepA);
        const cutCollarMesh = new THREE.Mesh(cutCollarGeo, this.mats.hexaChevronCollarMat);
        cutCollarMesh.position.y = 0.86;
        cutawayGroup.add(cutCollarMesh);

        const cutFloorGeo = new THREE.CircleGeometry(11.12, 64, Math.PI * 0.25, Math.PI * 1.5);
        cutFloorGeo.rotateX(-Math.PI / 2);
        const cutFloorMesh = new THREE.Mesh(cutFloorGeo, this.mats.tawaHexaMat);
        cutFloorMesh.position.y = 0.44;
        cutawayGroup.add(cutFloorMesh);

        this.addRealisticCutawayCaps(cutawayGroup, outerPoints, startA, startA + sweepA);

        root.add(fullGroup);
        root.add(cutawayGroup);

        fullGroup.visible = true;
        cutawayGroup.visible = false;
        return root;
    }

    /**
     * 3. 3D BRIGHT TRI-PLY STAINLESS STEEL PRESSURE COOKER
     */
    createCooker3D() {
        const root = new THREE.Group();
        root.name = 'cooker_root';

        // Cooker Body Lathe Points
        const bodyPoints = [];
        bodyPoints.push(new THREE.Vector2(0, 0));
        bodyPoints.push(new THREE.Vector2(7.2, 0));
        bodyPoints.push(new THREE.Vector2(8.2, 0.8));
        bodyPoints.push(new THREE.Vector2(8.4, 7.8));
        bodyPoints.push(new THREE.Vector2(8.1, 8.2));
        bodyPoints.push(new THREE.Vector2(8.5, 8.5));

        const fullGroup = new THREE.Group();
        fullGroup.name = 'fullGroup';

        // Main cylindrical cooker body
        const bodyGeo = new THREE.LatheGeometry(bodyPoints, 72, 0, Math.PI * 2);
        const bodyMesh = new THREE.Mesh(bodyGeo, this.mats.steelBrushedOuter);
        bodyMesh.castShadow = true;
        fullGroup.add(bodyMesh);

        // Cooker Lid Dome
        const lidPoints = [];
        lidPoints.push(new THREE.Vector2(0, 10.4));
        lidPoints.push(new THREE.Vector2(4.2, 10.0));
        lidPoints.push(new THREE.Vector2(7.6, 9.1));
        lidPoints.push(new THREE.Vector2(8.5, 8.5));
        const lidGeo = new THREE.LatheGeometry(lidPoints, 72, 0, Math.PI * 2);
        const lidMesh = new THREE.Mesh(lidGeo, this.mats.steelMirrorInner);
        fullGroup.add(lidMesh);

        // Whistle Valve on top
        const whistleStemGeo = new THREE.CylinderGeometry(0.35, 0.35, 1.4, 16);
        const whistleStem = new THREE.Mesh(whistleStemGeo, this.mats.steelMirrorInner);
        whistleStem.position.set(0, 11.0, 0);
        fullGroup.add(whistleStem);

        const whistleWeightGeo = new THREE.CylinderGeometry(0.85, 0.85, 1.2, 24);
        const whistleWeight = new THREE.Mesh(whistleWeightGeo, this.mats.steelBrushedOuter);
        whistleWeight.position.set(0, 11.8, 0);
        fullGroup.add(whistleWeight);

        // Cooker Handle (Body + Lid locking handle)
        const handleGroup = new THREE.Group();
        const bHandleGeo = new THREE.BoxGeometry(11.0, 1.2, 1.8);
        const bHandleMesh = new THREE.Mesh(bHandleGeo, this.mats.bakeliteHandle);
        bHandleMesh.position.set(13.5, 7.8, 0);
        handleGroup.add(bHandleMesh);

        const lHandleGeo = new THREE.BoxGeometry(10.5, 1.0, 1.6);
        const lHandleMesh = new THREE.Mesh(lHandleGeo, this.mats.bakeliteHandle);
        lHandleMesh.position.set(13.2, 9.2, 0);
        handleGroup.add(lHandleMesh);

        fullGroup.add(handleGroup);

        // Cutaway Group (90° slice)
        const cutawayGroup = new THREE.Group();
        cutawayGroup.name = 'cutawayGroup';

        const cutBodyGeo = new THREE.LatheGeometry(bodyPoints, 72, Math.PI * 0.25, Math.PI * 1.5);
        const cutBodyMesh = new THREE.Mesh(cutBodyGeo, this.mats.steelBrushedOuter);
        cutawayGroup.add(cutBodyMesh);

        // Internal glowing core
        const corePoints = bodyPoints.map(p => new THREE.Vector2(p.x * 0.98, p.y + 0.12));
        const cutCoreGeo = new THREE.LatheGeometry(corePoints, 72, Math.PI * 0.25, Math.PI * 1.5);
        const cutCoreMesh = new THREE.Mesh(cutCoreGeo, this.mats.thermalCoreOrange);
        cutawayGroup.add(cutCoreMesh);

        root.add(fullGroup);
        root.add(cutawayGroup);

        fullGroup.visible = true;
        cutawayGroup.visible = false;
        return root;
    }

    /**
     * 4. 3D BRIGHT HEXA-GRID HONEYCOMB FRY PAN
     */
    createFrypan3D() {
        const root = new THREE.Group();
        root.name = 'frypan_root';

        const points = [];
        points.push(new THREE.Vector2(0, 0));
        points.push(new THREE.Vector2(8.8, 0));
        points.push(new THREE.Vector2(10.6, 1.2));
        points.push(new THREE.Vector2(11.6, 3.6));
        points.push(new THREE.Vector2(11.8, 3.8));

        const fullGroup = new THREE.Group();
        fullGroup.name = 'fullGroup';

        const outerGeo = new THREE.LatheGeometry(points, 72, 0, Math.PI * 2);
        const outerMesh = new THREE.Mesh(outerGeo, this.mats.steelBrushedOuter);
        outerMesh.castShadow = true;
        fullGroup.add(outerMesh);

        // Inner Hexa matrix cooking surface
        const innerPoints = points.map(p => new THREE.Vector2(p.x * 0.97, p.y + 0.2));
        const innerGeo = new THREE.LatheGeometry(innerPoints, 72, 0, Math.PI * 2);
        const innerMesh = new THREE.Mesh(innerGeo, this.mats.hexaMatrix);
        fullGroup.add(innerMesh);

        // Bottom brushed SS430 induction stamp on Fry Pan too
        const panBotGeo = new THREE.CircleGeometry(8.78, 64);
        panBotGeo.rotateX(Math.PI / 2);
        panBotGeo.rotateY(Math.PI / 2);
        const panBotMesh = new THREE.Mesh(panBotGeo, this.mats.tawaBottomPlateMat);
        panBotMesh.position.y = -0.02;
        fullGroup.add(panBotMesh);

        // Authentic V-Split Wishbone Riveted Stainless Handle (hugged cleanly to upper rim)
        this.addVForkStainlessHandle(root, 11.68, 3.52, 11.05, 3.28);

        // Cutaway Group (Distinct 3-Layer Tri-Ply Slice)
        const cutawayGroup = new THREE.Group();
        cutawayGroup.name = 'cutawayGroup';

        const startF = Math.PI * 0.25;
        const sweepF = Math.PI * 1.5;

        const cutOuterGeo = new THREE.LatheGeometry(points, 72, startF, sweepF);
        const cutOuterMesh = new THREE.Mesh(cutOuterGeo, this.mats.steelBrushedOuter);
        cutawayGroup.add(cutOuterMesh);

        const corePoints = points.map(p => new THREE.Vector2(p.x * 0.968, p.y + 0.22));
        const cutCoreGeo = new THREE.LatheGeometry(corePoints, 72, startF, sweepF);
        const cutCoreMesh = new THREE.Mesh(cutCoreGeo, this.mats.thermalCoreOrange);
        cutawayGroup.add(cutCoreMesh);

        const cutInnerPoints = points.map(p => new THREE.Vector2(p.x * 0.938, p.y + 0.44));
        const cutInnerGeo = new THREE.LatheGeometry(cutInnerPoints, 72, startF, sweepF);
        const cutInnerMesh = new THREE.Mesh(cutInnerGeo, this.mats.hexaMatrix);
        cutawayGroup.add(cutInnerMesh);

        this.addRealisticCutawayCaps(cutawayGroup, points, startF, startF + sweepF);

        root.add(fullGroup);
        root.add(cutawayGroup);

        fullGroup.visible = true;
        cutawayGroup.visible = false;
        return root;
    }

    /**
     * Forged Mirror-Stainless V-Split Wishbone Handle with Twin Dome Rivets & Teardrop Hanging Eye
     * Zero world-scale drift: bracket, V-fork struts, throat collar, grip bar, and keyhole form one solid unit.
     */
    addVForkStainlessHandle(parent, rimRadius, rimY, innerRivetRadius, innerRivetY) {
        const handleGroup = new THREE.Group();
        const mat = this.mats.mirrorStainlessRim;

        // 1. Curved mounting flange overlapping pan wall + Twin Outer & Inner Dome Rivets
        const bracketGeo = new THREE.BoxGeometry(0.56, 0.72, 3.85);
        const bracketMesh = new THREE.Mesh(bracketGeo, mat);
        bracketMesh.position.set(rimRadius - 0.05, rimY - 0.08, 0);
        handleGroup.add(bracketMesh);

        const domeGeo = new THREE.SphereGeometry(0.32, 16, 12);
        [-1.38, 1.38].forEach((zPos) => {
            const outerRivet = new THREE.Mesh(domeGeo, mat);
            outerRivet.scale.set(0.75, 0.85, 1.0);
            outerRivet.position.set(rimRadius + 0.24, rimY - 0.08, zPos);
            handleGroup.add(outerRivet);

            const innerRivet = new THREE.Mesh(domeGeo, mat);
            innerRivet.scale.set(1.05, 0.62, 1.05);
            innerRivet.position.set(innerRivetRadius, innerRivetY, zPos);
            handleGroup.add(innerRivet);
        });

        // 2. Open V-Split Wishbone Fork Struts (embedded cleanly inside bracket & grip bar, no scale.y bug)
        [-1, 1].forEach((side) => {
            const strutCurve = new THREE.CubicBezierCurve3(
                new THREE.Vector3(rimRadius + 0.05, rimY - 0.06, side * 1.35),
                new THREE.Vector3(rimRadius + 1.00, rimY + 0.14, side * 1.15),
                new THREE.Vector3(rimRadius + 2.15, rimY + 0.42, side * 0.56),
                new THREE.Vector3(rimRadius + 3.40, rimY + 0.60, side * 0.28)
            );
            const strutGeo = new THREE.TubeGeometry(strutCurve, 20, 0.21, 14, false);
            const strutMesh = new THREE.Mesh(strutGeo, mat);
            strutMesh.castShadow = true;
            handleGroup.add(strutMesh);
        });

        // Forged neck collar seamlessly joining the two V-fork struts into the handle bar
        const collarGeo = new THREE.CylinderGeometry(0.36, 0.46, 0.85, 16);
        collarGeo.rotateZ(Math.PI / 2 - 0.115);
        const collarMesh = new THREE.Mesh(collarGeo, mat);
        collarMesh.scale.set(1, 0.65, 1.15);
        collarMesh.position.set(rimRadius + 3.08, rimY + 0.56, 0);
        handleGroup.add(collarMesh);

        // 3. Sculpted Tapered Grip Bar + Triangular Teardrop Hanging Eye Loop
        const barShape = new THREE.Shape();
        barShape.moveTo(0, -0.50);
        barShape.lineTo(1.2, -0.42);
        barShape.lineTo(9.4, -0.56);
        barShape.quadraticCurveTo(11.2, -0.68, 12.5, -0.30);
        barShape.quadraticCurveTo(13.1, 0, 12.5, 0.30);
        barShape.quadraticCurveTo(11.2, 0.68, 9.4, 0.56);
        barShape.lineTo(1.2, 0.42);
        barShape.lineTo(0, 0.50);
        barShape.closePath();

        // Triangular teardrop hanging cutout matching real handle tip
        const eyeHole = new THREE.Path();
        eyeHole.moveTo(10.15, -0.34);
        eyeHole.quadraticCurveTo(11.8, -0.14, 12.2, 0);
        eyeHole.quadraticCurveTo(11.8, 0.14, 10.15, 0.34);
        eyeHole.quadraticCurveTo(9.95, 0, 10.15, -0.34);
        barShape.holes.push(eyeHole);

        const barGeo = new THREE.ExtrudeGeometry(barShape, {
            depth: 0.24,
            bevelEnabled: true,
            bevelThickness: 0.16,
            bevelSize: 0.13,
            bevelSegments: 4,
            curveSegments: 20
        });
        barGeo.rotateX(Math.PI / 2);

        const barMesh = new THREE.Mesh(barGeo, mat);
        barMesh.position.set(rimRadius + 2.85, rimY + 0.66, 0);
        barMesh.rotation.z = 0.115;
        barMesh.castShadow = true;
        handleGroup.add(barMesh);

        parent.add(handleGroup);
    }

    /**
     * Flat-Profile Stamped Stainless Ear Loop Handle (Matching bright_kadai.jpg original proportions)
     */
    addDeluxeLoopHandle(parent, radius, height, angle) {
        // 2D flat strap U-loop plan extruded gently in height for authentic flat-profile ear handle
        const strapShape = new THREE.Shape();
        strapShape.moveTo(0, -3.1);
        strapShape.lineTo(1.6, -2.95);
        strapShape.quadraticCurveTo(4.0, -2.6, 4.0, 0);
        strapShape.quadraticCurveTo(4.0, 2.6, 1.6, 2.95);
        strapShape.lineTo(0, 3.1);
        strapShape.lineTo(0, 2.0);
        strapShape.lineTo(1.3, 1.9);
        strapShape.quadraticCurveTo(2.75, 1.75, 2.75, 0);
        strapShape.quadraticCurveTo(2.75, -1.75, 1.3, -1.9);
        strapShape.lineTo(0, -2.0);
        strapShape.closePath();

        const loopGeo = new THREE.ExtrudeGeometry(strapShape, {
            depth: 0.24,
            bevelEnabled: true,
            bevelThickness: 0.05,
            bevelSize: 0.05,
            bevelSegments: 3
        });
        loopGeo.rotateX(Math.PI / 2);

        const loopMesh = new THREE.Mesh(loopGeo, this.mats.castHandle);
        loopMesh.castShadow = true;
        // Subtle 14-degree ergonomic upward tilt matching original physical photo
        loopMesh.rotation.z = 0.24;

        const group = new THREE.Group();
        group.position.set(Math.cos(angle) * radius, height, Math.sin(angle) * radius);
        group.rotation.y = -angle;
        group.add(loopMesh);

        // Two flared riveted mounting brackets flush against kadai upper rim
        const plateGeo = new THREE.BoxGeometry(0.45, 0.95, 1.35);
        [-2.5, 2.5].forEach((zOff) => {
            const plate = new THREE.Mesh(plateGeo, this.mats.castHandle);
            plate.position.set(-0.15, -0.05, zOff);
            group.add(plate);

            const rivetGeo = new THREE.CylinderGeometry(0.28, 0.28, 0.45, 16);
            rivetGeo.rotateZ(Math.PI / 2);
            const rivet = new THREE.Mesh(rivetGeo, this.mats.steelBrushedOuter);
            rivet.position.set(-0.22, -0.05, zOff);
            group.add(rivet);
        });

        parent.add(group);
    }

    addRealisticCutawayCaps(parent, points, startAngle, endAngle) {
        [startAngle, endAngle].forEach(angle => {
            const vertices = [];
            for (let i = 0; i < points.length - 1; i++) {
                const p1 = points[i];
                const p2 = points[i + 1];

                const x1_o = Math.cos(angle) * p1.x;
                const z1_o = Math.sin(angle) * p1.x;
                const y1_o = p1.y;

                const x1_i = Math.cos(angle) * (p1.x * 0.938);
                const z1_i = Math.sin(angle) * (p1.x * 0.938);
                const y1_i = p1.y + 0.48;

                const x2_o = Math.cos(angle) * p2.x;
                const z2_o = Math.sin(angle) * p2.x;
                const y2_o = p2.y;

                const x2_i = Math.cos(angle) * (p2.x * 0.965);
                const z2_i = Math.sin(angle) * (p2.x * 0.965);
                const y2_i = p2.y + 0.28;

                vertices.push(
                    x1_o, y1_o, z1_o,
                    x2_o, y2_o, z2_o,
                    x1_i, y1_i, z1_i,
                    x2_o, y2_o, z2_o,
                    x2_i, y2_i, z2_i,
                    x1_i, y1_i, z1_i
                );
            }
            const geo = new THREE.BufferGeometry();
            geo.setAttribute('position', new THREE.Float32BufferAttribute(vertices, 3));
            geo.computeVertexNormals();

            const capMesh = new THREE.Mesh(geo, this.mats.thermalCoreOrange);
            parent.add(capMesh);
        });
    }

    switch3DProduct(productKey) {
        const model = this.ensureModel(productKey);
        if (!model) return;
        this.currentProduct = productKey;

        Object.entries(this.models).forEach(([key, group]) => {
            group.visible = (key === productKey);
        });

        const prod = this.products[productKey];
        if (prod) {
            if (this.productTitleEl) this.productTitleEl.textContent = prod.title;
            if (this.productDescEl) this.productDescEl.textContent = prod.desc;

            const p1 = document.getElementById('seq-leader-1-text');
            const p2 = document.getElementById('seq-leader-2-text');
            const p3 = document.getElementById('seq-leader-3-text');
            if (p1) p1.textContent = prod.l1;
            if (p2) p2.textContent = prod.l2;
            if (p3) p3.textContent = prod.l3;
        }
    }

    initEventListeners() {
        window.addEventListener('scroll', () => this.onScroll(), { passive: true });

        window.addEventListener('resize', () => {
            const width = window.innerWidth;
            const height = window.innerHeight;
            this.camera.aspect = width / height;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(width, height);
        });

        window.addEventListener('mousemove', (e) => {
            const cx = window.innerWidth / 2;
            const cy = window.innerHeight / 2;
            this.targetMouseX = (e.clientX - cx) / cx;
            this.targetMouseY = (e.clientY - cy) / cy;
        }, { passive: true });

        window.addEventListener('touchmove', (e) => {
            if (e.touches.length > 0) {
                const cx = window.innerWidth / 2;
                const cy = window.innerHeight / 2;
                this.targetMouseX = (e.touches[0].clientX - cx) / cx;
                this.targetMouseY = (e.touches[0].clientY - cy) / cy;
            }
        }, { passive: true });

        // Pause WebGL RAF when #utensil-sequence scrolls offscreen or tab is hidden
        if ('IntersectionObserver' in window && this.wrapper) {
            const observer = new IntersectionObserver((entries) => {
                const entry = entries[0];
                if (!entry) return;
                this.isVisible = entry.isIntersecting;
                if (this.isVisible && !document.hidden) {
                    this.startLoop();
                }
            }, { rootMargin: '150px 0px' });
            observer.observe(this.wrapper);
        }

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && this.isVisible) {
                this.startLoop();
            }
        });

        // Interactive 360° drag-to-roll across Hero & Cutaway drag zones
        const dragZones = [
            document.getElementById('hero-3d-drag-zone'),
            document.getElementById('sequence-3d-drag-zone'),
        ].filter(Boolean);

        const beginDrag = (clientX, clientY, zoneEl) => {
            this.isDragging = true;
            this.dragLastX = clientX;
            this.dragLastY = clientY;
            this.activeDragZone = zoneEl;
        };

        const moveDrag = (clientX, clientY) => {
            if (!this.isDragging) return;
            const dx = clientX - this.dragLastX;
            const dy = clientY - this.dragLastY;
            this.dragLastX = clientX;
            this.dragLastY = clientY;

            // Unlimited 360° roll on both Y (yaw) and X (pitch/roll) axes
            this.targetUserRotY += dx * 0.012;
            this.targetUserRotX += dy * 0.010;
        };

        const endDrag = () => {
            if (!this.isDragging) return;
            this.isDragging = false;
            this.activeDragZone = null;
        };

        dragZones.forEach(zone => {
            zone.addEventListener('mousedown', (e) => {
                if (e.button !== 0) return;
                e.preventDefault();
                beginDrag(e.clientX, e.clientY, zone);
            });

            zone.addEventListener('touchstart', (e) => {
                if (e.touches.length === 1) {
                    beginDrag(e.touches[0].clientX, e.touches[0].clientY, zone);
                }
            }, { passive: true });
        });

        window.addEventListener('mousemove', (e) => {
            if (this.isDragging) {
                moveDrag(e.clientX, e.clientY);
            }
        }, { passive: true });

        window.addEventListener('touchmove', (e) => {
            if (this.isDragging && e.touches.length === 1) {
                moveDrag(e.touches[0].clientX, e.touches[0].clientY);
            }
        }, { passive: true });

        window.addEventListener('mouseup', endDrag);
        window.addEventListener('touchend', endDrag);
        window.addEventListener('touchcancel', endDrag);

        // 360° Auto Spin & Reset controls
        this.spinAngleEl = document.getElementById('hero-spin-angle');
        this.spinToggleBtn = document.getElementById('hero-spin-toggle');
        const resetBtn = document.getElementById('hero-spin-reset');

        if (this.spinToggleBtn) {
            this.spinToggleBtn.addEventListener('click', () => {
                this.autoSpin = !this.autoSpin;
                this.spinToggleBtn.textContent = this.autoSpin ? 'Pause Spin' : 'Auto Spin';
                if (this.autoSpin) {
                    this.spinToggleBtn.classList.remove('bg-[#1A1715]');
                    this.spinToggleBtn.classList.add('bg-[#ED1C24]');
                    this.startLoop();
                } else {
                    this.spinToggleBtn.classList.remove('bg-[#ED1C24]');
                    this.spinToggleBtn.classList.add('bg-[#1A1715]');
                }
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                this.autoSpin = false;
                this.targetUserRotX = 0;
                this.targetUserRotY = 0;
                if (this.spinToggleBtn) {
                    this.spinToggleBtn.textContent = 'Auto Spin';
                    this.spinToggleBtn.classList.remove('bg-[#ED1C24]');
                    this.spinToggleBtn.classList.add('bg-[#1A1715]');
                }
            });
        }
    }

    startLoop() {
        if (this.rafId !== null) return;
        const tick = () => {
            if (!this.isVisible || document.hidden) {
                this.rafId = null;
                return;
            }
            this.renderLoop();
            this.rafId = requestAnimationFrame(tick);
        };
        this.rafId = requestAnimationFrame(tick);
    }

    initProductTabs() {
        const tabs = document.querySelectorAll('[data-sequence-product]');
        const syncAllTabs = (activeKey) => {
            tabs.forEach(t => {
                if (t.getAttribute('data-sequence-product') === activeKey) {
                    t.classList.remove('bg-white/40', 'bg-white/85', 'text-[#1A1715]', 'text-[#1F2937]');
                    t.classList.add('bg-[#ED1C24]', 'text-white', 'font-bold');
                } else {
                    t.classList.remove('bg-[#ED1C24]', 'text-white', 'font-bold');
                    t.classList.add('bg-white/40', 'text-[#1A1715]');
                }
            });
        };

        syncAllTabs(this.currentProduct);

        tabs.forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();
                const prodKey = tab.getAttribute('data-sequence-product');
                this.switch3DProduct(prodKey);
                syncAllTabs(prodKey);
            });
        });
    }

    onScroll() {
        const rect = this.wrapper.getBoundingClientRect();
        const totalScrollable = rect.height - window.innerHeight;
        if (totalScrollable <= 0) return;

        if (this.benefitsEl && this.sequenceEl) {
            const bTop = this.benefitsEl.getBoundingClientRect().top - rect.top;
            const sTop = this.sequenceEl.getBoundingClientRect().top - rect.top;
            this.benefitsStartP = Math.max(0.08, Math.min(0.35, bTop / totalScrollable));
            this.cutawayStartP = Math.max(this.benefitsStartP + 0.15, Math.min(0.75, sTop / totalScrollable));
        }

        const scrolled = -rect.top;
        this.targetProgress = Math.max(0, Math.min(1, scrolled / totalScrollable));
    }

    renderLoop() {
        // Silky smooth lerp damping: reads dynamic setting or defaults to 0.055
        const damping = this.lerpDamping;
        this.scrollProgress += (this.targetProgress - this.scrollProgress) * damping;
        this.mouseX += (this.targetMouseX - this.mouseX) * 0.05;
        this.mouseY += (this.targetMouseY - this.mouseY) * 0.05;

        if (this.autoSpin && !this.isDragging) {
            this.targetUserRotY += 0.018;
        }
        this.userRotX += (this.targetUserRotX - this.userRotX) * 0.14;
        this.userRotY += (this.targetUserRotY - this.userRotY) * 0.14;

        if (this.spinAngleEl) {
            const deg = ((Math.round((this.userRotY * 180) / Math.PI) % 360) + 360) % 360;
            if (this._lastAngleDeg !== deg) {
                this._lastAngleDeg = deg;
                this.spinAngleEl.textContent = `${deg}°`;
            }
        }

        const p = this.scrollProgress;
        const pBenefits = this.benefitsStartP || 0.17;
        const pCutaway = this.cutawayStartP || 0.54;
        const time = Date.now() * 0.0015;
        const isMobile = window.innerWidth < 768;

        // Base scale multiplier: reads dynamic setting or defaults to 0.78
        const scaleMult = this.baseScaleFactor;

        const activeModel = this.models[this.currentProduct];

        if (activeModel) {
            const fullGroup = activeModel.getObjectByName('fullGroup');
            const cutawayGroup = activeModel.getObjectByName('cutawayGroup');

            const mouseTiltX = this.mouseY * 0.12;
            const mouseTiltY = this.mouseX * 0.18;

            // =========================================================================
            // PHASE 1: HERO (p: 0.00 -> pBenefits)
            // Smaller, elegant 3D object on the right side with 360° interactive roll
            // =========================================================================
            if (p < pBenefits) {
                const subP = p / Math.max(0.01, pBenefits);

                const startX = isMobile ? 0 : 4.1;
                const startY = isMobile ? -1.45 : -0.15;
                const curX = startX * (1 - subP);
                const curY = startY * (1 - subP);

                activeModel.position.set(curX, curY, 0);
                activeModel.rotation.x = 0.56 + this.userRotX + mouseTiltX + Math.sin(time) * 0.02;
                activeModel.rotation.y = 0.78 + this.userRotY + mouseTiltY + Math.cos(time * 0.8) * 0.04;
                activeModel.rotation.z = -0.06 * (1 - subP);

                // Proportional scale so hero cooking surface & full V-fork handle fit comfortably on mobile & desktop
                const heroScale = (isMobile ? 0.44 : 0.60) * scaleMult;
                activeModel.scale.setScalar(heroScale);

                if (this.contactShadowMesh) {
                    this.contactShadowMesh.position.set(curX, isMobile ? -6.4 : -5.8, 0);
                    this.contactShadowMesh.material.opacity = 0.60;
                }

                if (fullGroup) fullGroup.visible = true;
                if (cutawayGroup) cutawayGroup.visible = false;
                if (this.coreGlow) this.coreGlow.style.opacity = '0';
                if (this.callouts) this.callouts.style.opacity = '0';

            // =========================================================================
            // PHASE 2: BENEFITS ORBIT (p: pBenefits -> pCutaway)
            // Centered slightly lower so top headline stays 100% unobstructed
            // =========================================================================
            } else if (p >= pBenefits && p < pCutaway) {
                const subP = (p - pBenefits) / Math.max(0.01, pCutaway - pBenefits);

                activeModel.position.set(0, isMobile ? -0.45 : -1.2, 0);
                activeModel.rotation.x = 0.38 + this.userRotX + mouseTiltX;
                activeModel.rotation.y = 0.50 + this.userRotY + (subP * Math.PI * 1.25) + mouseTiltY;
                activeModel.rotation.z = Math.sin(subP * Math.PI) * 0.06;

                const orbitScale = (isMobile ? 0.46 : 0.70) * scaleMult;
                activeModel.scale.setScalar(orbitScale);

                if (this.contactShadowMesh) {
                    this.contactShadowMesh.position.set(0, -5.8, 0);
                    this.contactShadowMesh.material.opacity = 0.70;
                }

                if (fullGroup) fullGroup.visible = true;
                if (cutawayGroup) cutawayGroup.visible = false;
                if (this.coreGlow) this.coreGlow.style.opacity = `${subP * 0.25}`;
                if (this.callouts) this.callouts.style.opacity = '0';

                this.animateOrbitingBadges(subP, isMobile);

            // =========================================================================
            // PHASE 3: 3D CUTAWAY METALLURGY DISSECTION (p: pCutaway -> 1.00)
            // Holds steady in Section 3 across extended scroll while exposing radiant core!
            // =========================================================================
            } else {
                const subP = (p - pCutaway) / Math.max(0.01, 1 - pCutaway);

                activeModel.position.set(0, isMobile ? 0.25 : -0.15, 1.4);

                const targetRotX = 0.48 + this.userRotX + mouseTiltX;
                const targetRotY = 0.68 + this.userRotY + mouseTiltY + (subP * 0.25);
                activeModel.rotation.x = targetRotX;
                activeModel.rotation.y = targetRotY;
                activeModel.rotation.z = 0;

                // Reduced cutaway scale so top description & bottom switcher bar + mobile bottom nav never overlap
                const cutawayScale = (isMobile ? 0.48 : 0.72) * scaleMult;
                activeModel.scale.setScalar(cutawayScale);

                if (this.contactShadowMesh) {
                    this.contactShadowMesh.position.set(0, -5.8, 1.4);
                    this.contactShadowMesh.material.opacity = 0.80;
                }

                if (fullGroup) fullGroup.visible = (subP < 0.06);
                if (cutawayGroup) cutawayGroup.visible = (subP >= 0.06);

                if (this.mats && this.mats.thermalCoreOrange) {
                    this.mats.thermalCoreOrange.emissiveIntensity = 0.42 + Math.sin(time * 3.5) * 0.20;
                }

                if (this.coreGlow) {
                    const glowAlpha = (0.40 + subP * 0.40 + Math.sin(time * 2.5) * 0.15).toFixed(3);
                    if (this._lastGlowOpacity !== glowAlpha) {
                        this._lastGlowOpacity = glowAlpha;
                        this.coreGlow.style.opacity = glowAlpha;
                    }
                }

                if (this.callouts) {
                    const calloutNum = Math.max(0, Math.min(1, (subP - 0.20) / 0.5));
                    const calloutAlpha = calloutNum.toFixed(2);
                    if (this._lastCalloutOpacity !== calloutAlpha) {
                        this._lastCalloutOpacity = calloutAlpha;
                        this.callouts.style.opacity = calloutAlpha;
                        this.callouts.style.transform = `translateY(${Math.max(0, (1 - calloutNum) * 15).toFixed(1)}px)`;
                    }
                }

                this.hideOrbitingBadges();

                const counterVal = Math.round(subP * 100);
                if (this._lastCounter !== counterVal) {
                    this._lastCounter = counterVal;
                    if (this.counterEl) {
                        this.counterEl.textContent = String(counterVal).padStart(3, '0');
                    }
                    if (this.progressBarEl) {
                        this.progressBarEl.style.width = `${counterVal}%`;
                    }
                }

                if (this.phaseTitleEl) {
                    const nextTitle = subP < 0.35
                        ? 'Whole Cookware'
                        : (subP < 0.75 ? '3D 90° Cutaway Slice' : 'Radiant Thermal Core');
                    if (this._lastPhaseTitle !== nextTitle) {
                        this._lastPhaseTitle = nextTitle;
                        this.phaseTitleEl.textContent = nextTitle;
                    }
                }
            }
        }

        // Render Photorealistic 3D Scene
        this.renderer.render(this.scene, this.camera);
    }

    animateOrbitingBadges(progress, isMobile) {
        if (!this.badges || this.badges.length < 4) return;

        const b1 = this.badges[0];
        const b2 = this.badges[1];
        const b3 = this.badges[2];
        const b4 = this.badges[3];

        const xMult = isMobile ? 0.42 : 1.0;
        const yMult = isMobile ? 0.50 : 1.0;

        // Positioned inside top-[30vh]..bottom-8 container so top headline is NEVER overlapped
        // Badge 1 (Upper Left of pan)
        const b1X = (-26 + Math.sin(progress * Math.PI) * 3) * xMult;
        const b1Y = (-6 + Math.cos(progress * Math.PI * 1.5) * 3.5) * yMult;
        const b1Rot = -3 + Math.sin(progress * 4) * 2;
        b1.style.transform = `translate3d(${b1X}vw, ${b1Y}vh, 0) rotate(${b1Rot}deg)`;
        b1.style.opacity = `${Math.min(1, progress * 4)}`;

        // Badge 2 (Upper Right of pan)
        const b2X = (26 - Math.cos(progress * Math.PI) * 3) * xMult;
        const b2Y = (-6 + Math.sin(progress * Math.PI * 1.5) * 3.5) * yMult;
        const b2Rot = 3 + Math.cos(progress * 4) * 2;
        b2.style.transform = `translate3d(${b2X}vw, ${b2Y}vh, 0) rotate(${b2Rot}deg)`;
        b2.style.opacity = `${Math.min(1, progress * 4)}`;

        // Badge 3 (Lower Left of pan)
        const b3X = (-24 + Math.cos(progress * Math.PI) * 3) * xMult;
        const b3Y = (14 - Math.sin(progress * Math.PI * 1.5) * 3.5) * yMult;
        const b3Rot = -2 + Math.sin(progress * 3) * 2;
        b3.style.transform = `translate3d(${b3X}vw, ${b3Y}vh, 0) rotate(${b3Rot}deg)`;
        b3.style.opacity = `${Math.min(1, progress * 4)}`;

        // Badge 4 (Lower Right of pan)
        const b4X = (24 - Math.sin(progress * Math.PI) * 3) * xMult;
        const b4Y = (14 + Math.cos(progress * Math.PI * 1.5) * 3.5) * yMult;
        const b4Rot = 3 - Math.cos(progress * 3) * 2;
        b4.style.transform = `translate3d(${b4X}vw, ${b4Y}vh, 0) rotate(${b4Rot}deg)`;
        b4.style.opacity = `${Math.min(1, progress * 4)}`;
    }

    hideOrbitingBadges() {
        this.badges.forEach(b => {
            if (b) b.style.opacity = '0';
        });
    }
}

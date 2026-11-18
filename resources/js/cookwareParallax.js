// LOHAR & CO. - Pinned Parallax Cookware Dissection Engine
// Replaces mouse-drag 3D with an authentic Palmo-style scroll-driven pinned parallax runway

export class CookwareParallaxDissector {
    constructor() {
        this.runway = document.getElementById('parallax-runway');
        this.stickyContainer = document.getElementById('parallax-sticky-box');
        if (!this.runway || !this.stickyContainer) return;

        this.currentProduct = 'kadhai';
        this.init();
    }

    init() {
        this.progress = 0;
        this.targetProgress = 0;
        this.mouseX = 0;
        this.mouseY = 0;
        this.targetMouseX = 0;
        this.targetMouseY = 0;

        // Elements
        this.fullImg = document.getElementById('parallax-full-img');
        this.cutawayImg = document.getElementById('parallax-cutaway-img');
        this.coreGlow = document.getElementById('parallax-core-glow');
        this.callouts = document.getElementById('parallax-callout-lines');
        this.progressBar = document.getElementById('parallax-progress-bar');
        this.phasePill = document.getElementById('parallax-phase-pill');
        this.phaseTitle = document.getElementById('parallax-phase-title');
        this.cardsWrapper = document.getElementById('parallax-cards-wrapper');

        // Product Switcher
        this.initProductTabs();

        // Scroll listener
        window.addEventListener('scroll', () => this.onScroll(), { passive: true });
        
        // Mouse move parallax
        window.addEventListener('mousemove', (e) => {
            const cx = window.innerWidth / 2;
            const cy = window.innerHeight / 2;
            this.targetMouseX = (e.clientX - cx) / cx;
            this.targetMouseY = (e.clientY - cy) / cy;
        }, { passive: true });

        // Touch parallax
        window.addEventListener('touchmove', (e) => {
            if (e.touches.length > 0) {
                const cx = window.innerWidth / 2;
                const cy = window.innerHeight / 2;
                this.targetMouseX = (e.touches[0].clientX - cx) / cx;
                this.targetMouseY = (e.touches[0].clientY - cy) / cy;
            }
        }, { passive: true });

        // Initial update
        this.onScroll();
        this.renderLoop();
    }

    initProductTabs() {
        const tabs = document.querySelectorAll('[data-parallax-product]');
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const prodKey = tab.getAttribute('data-parallax-product');
                this.switchProduct(prodKey);

                tabs.forEach(t => {
                    t.classList.remove('bg-[#C49746]', 'text-[#1A1715]', 'font-bold');
                    t.classList.add('bg-white/10', 'text-[#F7F5EE]/80');
                });
                tab.classList.remove('bg-white/10', 'text-[#F7F5EE]/80');
                tab.classList.add('bg-[#C49746]', 'text-[#1A1715]', 'font-bold');
            });
        });
    }

    switchProduct(productKey) {
        this.currentProduct = productKey;

        const data = {
            kadhai: {
                full: '/images/triply_kadhai.jpg',
                cutaway: '/images/triply_kadhai_cutaway.jpg',
                name: 'Tri-Ply Deep Kadhai (2.8L)',
                l1: 'Magnetic 430 Induction Armor',
                l1_desc: 'Sits 100% flush on induction and gas. Warp-proof base.',
                l2: '99.5% Pure Aluminum Core',
                l2_desc: 'Thermal highway radiating heat 360° up to the flared rim. Zero hotspots.',
                l3: '18/10 Surgical Steel Interior',
                l3_desc: 'Food-grade hygienic steel, non-reactive with tomatoes and tamarind.'
            },
            tawa: {
                full: '/images/cast_iron_tawa.jpg',
                cutaway: '/images/cast_iron_tawa_cutaway.jpg',
                name: 'Heirloom Cast Iron Tawa (11")',
                l1: 'Precision Lathe Induction Base',
                l1_desc: 'High-flatness contact ring for gas and induction cooking.',
                l2: '4.5mm Dense Grey Iron Core',
                l2_desc: 'Stores immense thermal mass for instant crispy dosa release.',
                l3: 'Triple Wood-Fired Mustard Patina',
                l3_desc: '100% organic polymerized oil seasoning. Naturally non-stick, 0% Teflon.'
            },
            brass: {
                full: '/images/brass_cookware.jpg',
                cutaway: '/images/triply_kadhai_cutaway.jpg',
                name: 'Hand-Hammered Brass Patila',
                l1: 'Virgin Beaten Bell Brass',
                l1_desc: 'Handcrafted by hereditary Thatheras for soothing slow heat.',
                l2: 'Thermal Radiating Dimples',
                l2_desc: 'Surface dimples trap flame heat evenly for rich aromatic dum.',
                l3: 'Pure Food-Grade Tin (Kalai)',
                l3_desc: 'Ayurvedic traditional tin barrier enables safe acidic cooking.'
            }
        };

        const prod = data[productKey] || data.kadhai;

        if (this.fullImg) this.fullImg.src = prod.full;
        if (this.cutawayImg) this.cutawayImg.src = prod.cutaway;

        const p1Title = document.getElementById('callout-point-1-title');
        const p1Desc = document.getElementById('callout-point-1-desc');
        const p2Title = document.getElementById('callout-point-2-title');
        const p2Desc = document.getElementById('callout-point-2-desc');
        const p3Title = document.getElementById('callout-point-3-title');
        const p3Desc = document.getElementById('callout-point-3-desc');

        if (p1Title) p1Title.textContent = prod.l1;
        if (p1Desc) p1Desc.textContent = prod.l1_desc;
        if (p2Title) p2Title.textContent = prod.l2;
        if (p2Desc) p2Desc.textContent = prod.l2_desc;
        if (p3Title) p3Title.textContent = prod.l3;
        if (p3Desc) p3Desc.textContent = prod.l3_desc;
    }

    onScroll() {
        const rect = this.runway.getBoundingClientRect();
        const windowHeight = window.innerHeight;
        const totalScrollable = rect.height - windowHeight;

        if (totalScrollable <= 0) return;

        // Current progress between 0 and 1
        const scrolled = -rect.top;
        this.targetProgress = Math.max(0, Math.min(1, scrolled / totalScrollable));
    }

    renderLoop() {
        // Smooth lerping
        this.progress += (this.targetProgress - this.progress) * 0.1;
        this.mouseX += (this.targetMouseX - this.mouseX) * 0.08;
        this.mouseY += (this.targetMouseY - this.mouseY) * 0.08;

        const p = this.progress;

        // Update progress bar
        if (this.progressBar) {
            this.progressBar.style.width = `${Math.round(p * 100)}%`;
        }

        // Mouse Parallax Offsets
        const tiltX = this.mouseY * 8;
        const tiltY = -this.mouseX * 12;
        const panX = this.mouseX * 15;
        const panY = this.mouseY * 10;

        // --- PHASE 1: Assembled Piece (p: 0.00 -> 0.30) ---
        // --- PHASE 2: Opening Cutaway Slice (p: 0.30 -> 0.65) ---
        // --- PHASE 3: Parallax Layer Dissection & Leader Lines (p: 0.65 -> 1.00) ---

        if (p < 0.35) {
            // Assembled View
            const subP = p / 0.35;
            if (this.phasePill) this.phasePill.textContent = 'Phase 1: Assembled Masterpiece';
            if (this.phaseTitle) this.phaseTitle.textContent = 'HERMETICALLY CLAD BODY';

            if (this.fullImg) {
                this.fullImg.style.opacity = '1';
                this.fullImg.style.transform = `perspective(1000px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) translate3d(${panX}px, ${panY}px, 0px) scale(${0.92 + subP * 0.08})`;
            }
            if (this.cutawayImg) {
                this.cutawayImg.style.opacity = '0';
            }
            if (this.callouts) {
                this.callouts.style.opacity = '0';
                this.callouts.style.transform = 'translateY(25px)';
            }
            if (this.cardsWrapper) {
                this.cardsWrapper.style.opacity = '0';
                this.cardsWrapper.style.transform = 'translateY(30px)';
            }
            if (this.coreGlow) {
                this.coreGlow.style.opacity = '0';
            }

        } else if (p >= 0.35 && p < 0.70) {
            // Cutaway Opening & Cross Section Exposure (Matching user's reference photo!)
            const subP = (p - 0.35) / 0.35;
            if (this.phasePill) this.phasePill.textContent = 'Phase 2: 90° Cutaway Slice';
            if (this.phaseTitle) this.phaseTitle.textContent = 'EXPOSING THE THERMAL CORE';

            if (this.fullImg) {
                this.fullImg.style.opacity = `${Math.max(0, 1 - subP * 2)}`;
            }
            if (this.cutawayImg) {
                this.cutawayImg.style.opacity = `${Math.min(1, subP * 2)}`;
                // Dynamic Parallax Depth shift
                this.cutawayImg.style.transform = `perspective(1000px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) translate3d(${panX}px, ${panY}px, 0px) scale(1.02)`;
            }

            // Animate Leader Callout Lines & White Dots (Matching User's Image!)
            if (this.callouts) {
                this.callouts.style.opacity = `${subP}`;
                this.callouts.style.transform = `translateY(${25 - subP * 25}px)`;
            }

            if (this.cardsWrapper) {
                this.cardsWrapper.style.opacity = `${subP}`;
                this.cardsWrapper.style.transform = `translateY(${30 - subP * 30}px)`;
            }

            if (this.coreGlow) {
                this.coreGlow.style.opacity = `${subP * 0.6}`;
            }

        } else {
            // Phase 3: Radiant Thermal Conduction & Metallurgy
            const subP = (p - 0.70) / 0.30;
            if (this.phasePill) this.phasePill.textContent = 'Phase 3: 360° Heat Diffusion';
            if (this.phaseTitle) this.phaseTitle.textContent = 'ZERO HOTSPOT ANATOMY';

            if (this.fullImg) {
                this.fullImg.style.opacity = '0';
            }
            if (this.cutawayImg) {
                this.cutawayImg.style.opacity = '1';
                this.cutawayImg.style.transform = `perspective(1000px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) translate3d(${panX}px, ${panY}px, 0px) scale(${1.02 + subP * 0.04})`;
            }

            if (this.callouts) {
                this.callouts.style.opacity = '1';
                this.callouts.style.transform = 'translateY(0px)';
            }

            if (this.cardsWrapper) {
                this.cardsWrapper.style.opacity = '1';
                this.cardsWrapper.style.transform = 'translateY(0px)';
            }

            if (this.coreGlow) {
                this.coreGlow.style.opacity = `${0.6 + Math.sin(Date.now() * 0.005) * 0.3}`;
            }
        }

        requestAnimationFrame(() => this.renderLoop());
    }
}

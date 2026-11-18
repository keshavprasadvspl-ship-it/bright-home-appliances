/**
 * BRIGHT HOME APPLIANCES — Culinary Stainless Steel Fork Custom Cursor
 * 
 * Features:
 * - Handcrafted photorealistic Stainless Steel Dining & Cooking Fork with 4 tines and brass collar.
 * - Precision pointer hotspot at the lead tine tip.
 * - Physics-based fluid motion with velocity-dependent tilt and directional swing.
 * - Idle cooking breathing sway.
 * - Interactive hover scoop tilt & golden aroma glow on clickable elements.
 * - Dynamic stirring / tapping animation on mouse click.
 * - Food-themed golden spice sparkle burst (turmeric, saffron, amber) on interaction.
 * - Top-bar Toggle: user can switch between Fork Cursor and Default System Pointer anytime.
 * - Preference persisted in localStorage ('bright_cursor_mode').
 * - Complete accessibility support (prefers-reduced-motion, pointer:fine, touch-safe).
 * - Fully non-blocking (pointer-events: none).
 */

export class CustomKarchiCursor {
    constructor() {
        // Only initialize on desktop devices with fine pointer and hover capability
        if (!window.matchMedia('(pointer: fine) and (hover: hover)').matches) {
            return;
        }

        this.prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.mouseX = window.innerWidth / 2;
        this.mouseY = window.innerHeight / 2;
        this.curX = this.mouseX;
        this.curY = this.mouseY;
        this.prevX = this.mouseX;
        this.prevY = this.mouseY;
        this.targetAngle = -10;
        this.curAngle = -10;
        this.isHovering = false;
        this.isStirring = false;
        this.isVisible = false;
        this.lastMoveTime = Date.now();
        this.rafId = null;

        // Check user's saved cursor preference (default is 'fork', user can toggle to 'default')
        const savedPref = localStorage.getItem('bright_cursor_mode');
        this.isEnabled = savedPref !== 'default';

        // Palette of authentic Indian cooking spices for sparkle particles
        this.spiceColors = ['#FFB900', '#FF5A1F', '#ED1C24', '#FCD34D', '#FFFFFF', '#FEF08A'];

        this.init();
    }

    init() {
        this.buildDOM();
        this.bindEvents();
        this.bindToggleButtons();

        if (this.isEnabled) {
            document.documentElement.classList.add('karchi-cursor-enabled');
            this.startLoop();
        } else {
            this.disableCursor(false);
        }

        this.updateToggleUI();
    }

    buildDOM() {
        // Prevent duplicate instances
        const existing = document.getElementById('karchi-cursor-wrapper');
        if (existing) existing.remove();

        const wrapper = document.createElement('div');
        wrapper.id = 'karchi-cursor-wrapper';
        wrapper.setAttribute('aria-hidden', 'true');

        // Detailed SVG of Culinary Stainless-Steel Fork with 4 Tines & Brass Heirloom Accent
        wrapper.innerHTML = `
            <div id="karchi-spoon" class="karchi-spoon-body">
                <svg width="36" height="36" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <filter id="fork-shadow-filter" x="-35%" y="-35%" width="170%" height="170%">
                            <feDropShadow dx="1.5" dy="2.2" stdDeviation="1.6" flood-color="#000000" flood-opacity="0.48"/>
                        </filter>
                        <linearGradient id="fork-ss-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" />
                            <stop offset="25%" stop-color="#F1F5F9" />
                            <stop offset="50%" stop-color="#94A3B8" />
                            <stop offset="75%" stop-color="#E2E8F0" />
                            <stop offset="100%" stop-color="#475569" />
                        </linearGradient>
                        <linearGradient id="fork-brass-collar" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#F59E0B" />
                            <stop offset="50%" stop-color="#D97706" />
                            <stop offset="100%" stop-color="#92400E" />
                        </linearGradient>
                    </defs>
                    <g filter="url(#fork-shadow-filter)" transform="translate(-1, -6) rotate(-42 16 16)">
                        <!-- Ergonomic Stainless Steel Handle -->
                        <path d="M 17 26 L 15 48 C 15 52 17 55 20 55 C 23 55 25 52 25 48 L 23 26 Z" fill="url(#fork-ss-grad)" stroke="#334155" stroke-width="0.8"/>
                        <!-- Center Handle Specular Ridge -->
                        <path d="M 20 28 L 20 52" stroke="#FFFFFF" stroke-width="0.9" stroke-linecap="round" opacity="0.9"/>
                        <!-- Hanging Eyelet Hole -->
                        <circle cx="20" cy="51" r="1.5" fill="#F8F8F4" stroke="#475569" stroke-width="0.5"/>
                        <!-- Brass Accent Collar Ring -->
                        <rect x="17" y="24" width="6" height="2.5" rx="0.6" fill="url(#fork-brass-collar)"/>

                        <!-- Fork Head Base / Curved Bridge -->
                        <path d="M 11 16 C 11 22 17 25 20 25 C 23 25 29 22 29 16 C 27 20 23 21 20 21 C 17 21 13 20 11 16 Z" fill="url(#fork-ss-grad)" stroke="#334155" stroke-width="0.8"/>

                        <!-- 4 Sharp Parallel Tines (Prongs) -->
                        <!-- Tine 1 (Primary Pointer Hotspot) -->
                        <path d="M 11 2 L 12 17 C 12 18 13.5 18 13.5 17 L 12.6 2 C 12.6 1.4 11 1.4 11 2 Z" fill="url(#fork-ss-grad)" stroke="#334155" stroke-width="0.7"/>
                        
                        <!-- Tine 2 (Inner Left) -->
                        <path d="M 16 2 L 16.5 17 C 16.5 18 18 18 18 17 L 17.6 2 C 17.6 1.4 16 1.4 16 2 Z" fill="url(#fork-ss-grad)" stroke="#334155" stroke-width="0.7"/>

                        <!-- Tine 3 (Inner Right) -->
                        <path d="M 22 2 L 22 17 C 22 18 23.5 18 23.5 17 L 23.6 2 C 23.6 1.4 22 1.4 22 2 Z" fill="url(#fork-ss-grad)" stroke="#334155" stroke-width="0.7"/>

                        <!-- Tine 4 (Rightmost) -->
                        <path d="M 27 2 L 26.5 17 C 26.5 18 28 18 28 17 L 28.6 2 C 28.6 1.4 27 1.4 27 2 Z" fill="url(#fork-ss-grad)" stroke="#334155" stroke-width="0.7"/>

                        <!-- Hotspot Point Gleam on Tine 1 -->
                        <circle cx="11.8" cy="2" r="1.1" fill="#FFFFFF"/>
                    </g>
                </svg>
            </div>
        `;

        document.body.appendChild(wrapper);
        this.wrapper = wrapper;
        this.spoon = wrapper.querySelector('#karchi-spoon');
    }

    bindEvents() {
        window.addEventListener('mousemove', (e) => this.onMouseMove(e), { passive: true });
        window.addEventListener('mouseover', (e) => this.onMouseOver(e), { passive: true });
        window.addEventListener('mousedown', (e) => this.onMouseDown(e), { passive: true });
        document.addEventListener('mouseleave', () => this.onMouseLeave());
        document.addEventListener('mouseenter', () => this.onMouseEnter());

        // Handle page visibility
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.onMouseLeave();
            }
        });
    }

    bindToggleButtons() {
        // Delegate click for any element with [data-cursor-toggle] or #cursor-toggle-btn
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('#cursor-toggle-btn, [data-cursor-toggle]');
            if (btn) {
                e.preventDefault();
                this.toggleCursor();
            }
        });
    }

    toggleCursor() {
        if (this.isEnabled) {
            this.disableCursor(true);
        } else {
            this.enableCursor(true);
        }
        this.updateToggleUI();
    }

    enableCursor(save = true) {
        this.isEnabled = true;
        if (save) localStorage.setItem('bright_cursor_mode', 'fork');
        document.documentElement.classList.add('karchi-cursor-enabled');
        if (this.wrapper) {
            this.wrapper.style.display = 'block';
            this.wrapper.classList.add('is-visible');
        }
        if (!this.rafId) {
            this.startLoop();
        }
    }

    disableCursor(save = true) {
        this.isEnabled = false;
        if (save) localStorage.setItem('bright_cursor_mode', 'default');
        document.documentElement.classList.remove('karchi-cursor-enabled');
        if (this.wrapper) {
            this.wrapper.classList.remove('is-visible');
            this.wrapper.style.display = 'none';
        }
        if (this.rafId) {
            cancelAnimationFrame(this.rafId);
            this.rafId = null;
        }
    }

    updateToggleUI() {
        const btns = document.querySelectorAll('#cursor-toggle-btn, [data-cursor-toggle]');
        btns.forEach(btn => {
            const iconEl = btn.querySelector('#cursor-toggle-icon, [data-cursor-icon]');
            const labelEl = btn.querySelector('#cursor-toggle-label, [data-cursor-label]');

            if (this.isEnabled) {
                if (iconEl) iconEl.textContent = '🍴';
                if (labelEl) labelEl.textContent = 'Fork Cursor';
                btn.setAttribute('title', 'Currently using Culinary Fork cursor. Click to switch to Default Mouse Pointer.');
                btn.classList.add('bg-white/15', 'text-white');
                btn.classList.remove('bg-amber-500/20', 'text-amber-300');
            } else {
                if (iconEl) iconEl.textContent = '🖱️';
                if (labelEl) labelEl.textContent = 'Default Cursor';
                btn.setAttribute('title', 'Currently using standard mouse pointer. Click to switch to Culinary Fork cursor.');
                btn.classList.remove('bg-white/15', 'text-white');
                btn.classList.add('bg-amber-500/20', 'text-amber-300');
            }
        });
    }

    onMouseMove(e) {
        if (!this.isEnabled) return;

        this.mouseX = e.clientX;
        this.mouseY = e.clientY;
        this.lastMoveTime = Date.now();

        if (!this.isVisible) {
            this.isVisible = true;
            this.wrapper.classList.add('is-visible');
        }

        // Calculate velocity and directional swing
        const dx = this.mouseX - this.prevX;
        const dy = this.mouseY - this.prevY;
        const speed = Math.sqrt(dx * dx + dy * dy);

        if (!this.prefersReducedMotion && speed > 0.4) {
            // Directional tilt: naturally swings with movement
            const movementTilt = Math.max(-26, Math.min(24, dx * 0.7 - dy * 0.25));
            this.targetAngle = this.isHovering ? movementTilt - 20 : movementTilt - 10;
        }

        this.prevX = this.mouseX;
        this.prevY = this.mouseY;
    }

    checkInteractiveTarget(el) {
        if (!el) return false;
        return !!el.closest(
            'a, button, input, select, textarea, [role="button"], [role="link"], label, summary, [onclick], ' +
            '.cursor-pointer, .interactive, .btn, .btn-brand, [data-3d-product], [data-3d-mode], ' +
            '[data-sequence-product], .swiper-button-next, .swiper-button-prev, .card-interactive, [tabindex]'
        );
    }

    onMouseOver(e) {
        if (!this.isEnabled) return;

        if (this.checkInteractiveTarget(e.target)) {
            if (!this.isHovering) {
                this.isHovering = true;
                this.wrapper.classList.add('is-hovering');
                if (!this.prefersReducedMotion) this.targetAngle = -22;
            }
        } else {
            if (this.isHovering) {
                this.isHovering = false;
                this.wrapper.classList.remove('is-hovering');
                if (!this.prefersReducedMotion) this.targetAngle = -10;
            }
        }
    }

    onMouseDown(e) {
        if (!this.isEnabled) return;
        if (this.isStirring) return;
        this.isStirring = true;
        this.wrapper.classList.add('is-stirring');

        // Food-themed spice sparkles on click
        if (!this.prefersReducedMotion) {
            this.spawnSpiceSparkles(e.clientX, e.clientY);
        }

        setTimeout(() => {
            this.isStirring = false;
            this.wrapper.classList.remove('is-stirring');
        }, 440);
    }

    spawnSpiceSparkles(x, y) {
        const count = 4 + Math.floor(Math.random() * 3);
        for (let i = 0; i < count; i++) {
            const sparkle = document.createElement('div');
            sparkle.className = 'karchi-spice-sparkle';
            
            const size = 3 + Math.random() * 3.5;
            const color = this.spiceColors[Math.floor(Math.random() * this.spiceColors.length)];
            const angle = Math.random() * Math.PI * 2;
            const distance = 16 + Math.random() * 28;
            const destX = Math.cos(angle) * distance;
            const destY = Math.sin(angle) * distance + 8; // gentle gravity drop

            sparkle.style.width = `${size}px`;
            sparkle.style.height = `${size}px`;
            sparkle.style.backgroundColor = color;
            sparkle.style.boxShadow = `0 0 6px ${color}`;
            sparkle.style.left = `${x}px`;
            sparkle.style.top = `${y}px`;
            sparkle.style.opacity = '1';
            sparkle.style.transition = 'transform 0.45s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.45s ease-out';

            document.body.appendChild(sparkle);

            requestAnimationFrame(() => {
                sparkle.style.transform = `translate(calc(-50% + ${destX}px), calc(-50% + ${destY}px)) scale(0)`;
                sparkle.style.opacity = '0';
            });

            setTimeout(() => {
                if (sparkle.parentNode) sparkle.parentNode.removeChild(sparkle);
            }, 500);
        }
    }

    onMouseLeave() {
        this.isVisible = false;
        if (this.wrapper) this.wrapper.classList.remove('is-visible');
    }

    onMouseEnter() {
        if (!this.isEnabled) return;
        this.isVisible = true;
        if (this.wrapper) this.wrapper.classList.add('is-visible');
    }

    startLoop() {
        const render = () => {
            if (!this.isEnabled) return;

            // Smooth lerp damping for fluid trailing physics
            const lerpFactor = this.prefersReducedMotion ? 1 : 0.28;
            this.curX += (this.mouseX - this.curX) * lerpFactor;
            this.curY += (this.mouseY - this.curY) * lerpFactor;

            // Translate wrapper right to pointer coordinates (hotspot 0, 0)
            if (this.wrapper) {
                this.wrapper.style.transform = `translate3d(${this.curX}px, ${this.curY}px, 0)`;
            }

            // Idle cooking breathing sway when stationary
            const now = Date.now();
            let idleOffset = 0;
            if (!this.prefersReducedMotion && (now - this.lastMoveTime) > 75 && !this.isStirring) {
                idleOffset = Math.sin(now * 0.0035) * 2.2;
                this.targetAngle += (-10 - this.targetAngle) * 0.08;
            }

            // Angle damping
            this.curAngle += (this.targetAngle + idleOffset - this.curAngle) * 0.18;

            // Apply rotation and scale if not currently executing stir animation
            if (this.spoon && !this.isStirring) {
                const baseScale = this.isHovering ? 1.14 : 1;
                this.spoon.style.transform = `rotate(${this.curAngle}deg) scale(${baseScale})`;
            }

            this.rafId = requestAnimationFrame(render);
        };

        this.rafId = requestAnimationFrame(render);
    }

    destroy() {
        if (this.rafId) cancelAnimationFrame(this.rafId);
        if (this.wrapper) this.wrapper.remove();
        document.documentElement.classList.remove('karchi-cursor-enabled');
    }
}

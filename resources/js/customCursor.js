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

        // Check user's saved cursor preference (default is 'utensil', user can toggle to 'default')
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

        // Detailed SVG of Culinary Stainless-Steel Slotted Tawa Spatula / Turner with Brass Collar
        wrapper.innerHTML = `
            <div id="karchi-spoon" class="karchi-spoon-body">
                <svg width="36" height="36" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <filter id="spatula-shadow-filter" x="-35%" y="-35%" width="170%" height="170%">
                            <feDropShadow dx="1.5" dy="2.2" stdDeviation="1.6" flood-color="#000000" flood-opacity="0.45"/>
                        </filter>
                        <linearGradient id="spatula-ss-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" />
                            <stop offset="30%" stop-color="#E2E8F0" />
                            <stop offset="65%" stop-color="#94A3B8" />
                            <stop offset="100%" stop-color="#475569" />
                        </linearGradient>
                        <linearGradient id="spatula-brass-collar" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#FFB900" />
                            <stop offset="50%" stop-color="#D97706" />
                            <stop offset="100%" stop-color="#92400E" />
                        </linearGradient>
                        <linearGradient id="spatula-handle-grad" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#292524" />
                            <stop offset="50%" stop-color="#44403C" />
                            <stop offset="100%" stop-color="#1C1917" />
                        </linearGradient>
                    </defs>
                    <g filter="url(#spatula-shadow-filter)" transform="translate(-1, -5) rotate(-40 16 16)">
                        <!-- Slotted Stainless Steel Spatula Blade -->
                        <path d="M 10 3 L 28 3 C 29.5 3 30.5 4.2 30.2 5.8 L 27.6 22 C 27.2 24.5 24 26 19 26 C 14 26 10.8 24.5 10.4 22 L 7.8 5.8 C 7.5 4.2 8.5 3 10 3 Z" fill="url(#spatula-ss-grad)" stroke="#334155" stroke-width="0.9"/>
                        <!-- Beveled Front Tawa Edge Highlight -->
                        <path d="M 10.5 4.2 L 27.5 4.2" stroke="#FFFFFF" stroke-width="1.2" stroke-linecap="round"/>
                        <!-- Culinary Turner Slots -->
                        <rect x="13" y="7.5" width="2.2" height="12.5" rx="1.1" fill="#1E293B" opacity="0.72"/>
                        <rect x="17.9" y="7" width="2.2" height="13.5" rx="1.1" fill="#1E293B" opacity="0.72"/>
                        <rect x="22.8" y="7.5" width="2.2" height="12.5" rx="1.1" fill="#1E293B" opacity="0.72"/>
                        <!-- Neck & Brass Heirloom Collar -->
                        <path d="M 17 26 L 17 31 L 21 31 L 21 26 Z" fill="url(#spatula-ss-grad)" stroke="#334155" stroke-width="0.7"/>
                        <rect x="16" y="30.5" width="6" height="2.6" rx="0.8" fill="url(#spatula-brass-collar)"/>
                        <!-- Ergonomic Stay-Cool Handle -->
                        <path d="M 16.5 33 L 15.5 51 C 15.5 54 17 56 19 56 C 21 56 22.5 54 22.5 51 L 21.5 33 Z" fill="url(#spatula-handle-grad)" stroke="#0F172A" stroke-width="0.8"/>
                        <!-- Steel Rivets & Hanging Loop -->
                        <circle cx="19" cy="38" r="1.1" fill="#E2E8F0"/>
                        <circle cx="19" cy="44" r="1.1" fill="#E2E8F0"/>
                        <circle cx="19" cy="51.5" r="1.4" fill="#F8F8F4" stroke="#94A3B8" stroke-width="0.6"/>
                        <!-- Lead Tip Hotspot Gleam -->
                        <circle cx="10.2" cy="3.6" r="1.2" fill="#FFFFFF"/>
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
        if (save) localStorage.setItem('bright_cursor_mode', 'utensil');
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
                if (iconEl) {
                    iconEl.innerHTML = `<svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h10l-1.5 9.5a2 2 0 0 1-2 1.5h-3a2 2 0 0 1-2-1.5L7 3z"/><path d="M10.5 6.5v4M13.5 6.5v4"/><path d="M12 14v7"/></svg>`;
                }
                if (labelEl) labelEl.textContent = 'Spatula Cursor';
                btn.setAttribute('title', 'Currently using Culinary Spatula cursor. Click to switch to Default Mouse Pointer.');
                btn.classList.add('bg-white/15', 'text-white');
                btn.classList.remove('bg-amber-500/20', 'text-amber-300');
            } else {
                if (iconEl) {
                    iconEl.innerHTML = `<svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4l7.07 17 2.51-7.39L21 11.07z"/></svg>`;
                }
                if (labelEl) labelEl.textContent = 'Default Cursor';
                btn.setAttribute('title', 'Currently using standard mouse pointer. Click to switch to Culinary Spatula cursor.');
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

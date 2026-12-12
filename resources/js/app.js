// LOHAR & CO. - Artisanal Heirloom Cookware Interactive Engine
import './bootstrap';
import { CustomKarchiCursor } from './customCursor';

let studio3d = null;
let utensilSequence = null;
let customKarchiCursor = null;

document.addEventListener('DOMContentLoaded', () => {
    initThemeSwitcher();
    initGlobalSearch();
    initPalmoLoader();
    initCartDrawer();
    initInteractiveTawaCanvas();
    initPalmoUtensilSequence();
    init3DCookwareStudio();
    initProductDetailPage();
    initMobileNav();
    initAddToCartListeners();
    initSizzleAudio();
    initHandleCustomizer();
    initCustomKarchiCursor();
});

/**
 * 0A. 4-Mode Website Theme Switcher (Day / Night / Bright / Light)
 */
function initThemeSwitcher() {
    const buttons = document.querySelectorAll('[data-theme-option]');
    if (buttons.length === 0) return;

    const current = document.documentElement.getAttribute('data-theme') || localStorage.getItem('bright_theme') || 'day';
    applyThemeUI(current);

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            const theme = btn.getAttribute('data-theme-option');
            if (!theme) return;
            window.setBrightTheme(theme);
        });
    });

    window.setBrightTheme = async function (theme) {
        if (!['day', 'night', 'bright', 'light'].includes(theme)) return;
        document.documentElement.setAttribute('data-theme', theme);
        try {
            localStorage.setItem('bright_theme', theme);
        } catch (e) {}
        applyThemeUI(theme);

        try {
            await fetch('/api/theme', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify({ theme })
            });
        } catch (e) {}
    };

    function applyThemeUI(active) {
        buttons.forEach(btn => {
            const val = btn.getAttribute('data-theme-option');
            btn.classList.remove('bg-[#ED1C24]', 'bg-[#FFB900]', 'bg-white', 'text-white', 'text-[#1A1715]', 'text-[#0F172A]', 'shadow-xs');
            if (val === active) {
                if (val === 'bright') {
                    btn.classList.add('bg-[#FFB900]', 'text-[#1A1715]', 'shadow-xs');
                } else if (val === 'light') {
                    btn.classList.add('bg-white', 'text-[#0F172A]', 'shadow-xs');
                } else {
                    btn.classList.add('bg-[#ED1C24]', 'text-white', 'shadow-xs');
                }
            } else {
                btn.classList.add('text-slate-300');
            }
        });
    }
}

/**
 * 0B. Global Header Live Search Across All Series
 */
function initGlobalSearch() {
    const input = document.getElementById('global-search-input');
    const resultsBox = document.getElementById('global-search-results');
    if (!input || !resultsBox) return;

    let timer = null;

    input.addEventListener('input', () => {
        const q = input.value.trim();
        clearTimeout(timer);
        if (q.length < 2) {
            resultsBox.classList.add('hidden');
            resultsBox.innerHTML = '';
            return;
        }

        timer = setTimeout(async () => {
            try {
                const res = await fetch(`/api/products?q=${encodeURIComponent(q)}&per_page=6`);
                const data = await res.json();
                if (!data.success || !Array.isArray(data.products)) return;

                if (data.products.length === 0) {
                    resultsBox.innerHTML = `
                        <div class="p-4 text-center text-xs text-slate-500">
                            No cookware matched "<strong>${escapeHtml(q)}</strong>". Try "Dosa Tawa", "Kadai", or "Gold Series".
                        </div>
                    `;
                    resultsBox.classList.remove('hidden');
                    return;
                }

                const itemsHtml = data.products.map(p => `
                    <a href="/cookware/${encodeURIComponent(p.slug)}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-red-50/80 border-b border-slate-100 transition-colors">
                        <img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" class="size-11 rounded-lg object-cover bg-slate-50 border border-slate-200 shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-1.5">
                                <span class="text-[10px] font-bold uppercase px-1.5 py-0.5 rounded bg-red-100 text-[#ED1C24]">${escapeHtml(p.series || 'Classic Series')}</span>
                                <span class="text-[10px] text-slate-500 truncate">${escapeHtml(p.category_name || '')}</span>
                            </div>
                            <p class="text-xs font-bold text-slate-900 truncate mt-0.5">${escapeHtml(p.name)}</p>
                        </div>
                        <span class="text-xs font-bold text-[#1A1715] shrink-0">₹${Number(p.price).toLocaleString('en-IN')}</span>
                    </a>
                `).join('');

                resultsBox.innerHTML = `
                    <div class="px-4 py-2 bg-slate-50 border-b border-slate-200 flex items-center justify-between text-[11px] font-semibold text-slate-600">
                        <span>Matches across all series (${data.total})</span>
                        <a href="/cookware?q=${encodeURIComponent(q)}" class="text-[#ED1C24] hover:underline">View all →</a>
                    </div>
                    ${itemsHtml}
                `;
                resultsBox.classList.remove('hidden');
            } catch (e) {}
        }, 200);
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('#global-search-form') && !e.target.closest('#global-search-results')) {
            resultsBox.classList.add('hidden');
        }
    });

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, m => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));
    }
}

/**
 * Initialize Traditional Indian Karchi (Ladle) Custom Cursor
 */
function initCustomKarchiCursor() {
    if (window.matchMedia && !window.matchMedia('(pointer: fine) and (hover: hover)').matches) {
        return;
    }
    customKarchiCursor = new CustomKarchiCursor();
    window.customKarchiCursor = customKarchiCursor;
}

/**
 * Initialize Palmo-Authentic Utensil Scroll Sequence (lazy-loaded only on pages with 3D canvas)
 */
async function initPalmoUtensilSequence() {
    if (!document.getElementById('palmo-3d-utensil-canvas')) return;
    const { PalmoUtensilSequence } = await import('./palmoUtensilSequence');
    utensilSequence = new PalmoUtensilSequence();
    window.palmoUtensilSequence = utensilSequence;
}

/**
 * Initialize WebGL 3D Cookware Studio (lazy-loaded only when #cookware-3d-stage exists)
 */
async function init3DCookwareStudio() {
    const container = document.getElementById('cookware-3d-stage');
    if (!container) return;

    const { Cookware3DStudio } = await import('./cookware3d');
    studio3d = new Cookware3DStudio('cookware-3d-stage');
    window.cookware3DStudio = studio3d;

    // Product switcher buttons
    const productBtns = document.querySelectorAll('[data-3d-product]');
    productBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const prodKey = btn.getAttribute('data-3d-product');
            productBtns.forEach(b => {
                b.classList.remove('bg-[#C49746]', 'text-[#1A1715]', 'font-bold');
                b.classList.add('bg-white/10', 'text-[#F7F5EE]/80');
            });
            btn.classList.remove('bg-white/10', 'text-[#F7F5EE]/80');
            btn.classList.add('bg-[#C49746]', 'text-[#1A1715]', 'font-bold');

            if (studio3d) {
                studio3d.switchProduct(prodKey, studio3d.currentMode);
            }
        });
    });

    // Mode switcher buttons (Cutaway, Exploded, Full, Thermal)
    const modeBtns = document.querySelectorAll('[data-3d-mode]');
    modeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const mode = btn.getAttribute('data-3d-mode');
            modeBtns.forEach(b => {
                b.classList.remove('bg-[#1A1715]', 'text-[#C49746]', 'border-[#C49746]');
                b.classList.add('bg-white/5', 'text-[#F7F5EE]', 'border-white/10');
            });
            btn.classList.remove('bg-white/5', 'text-[#F7F5EE]', 'border-white/10');
            btn.classList.add('bg-[#1A1715]', 'text-[#C49746]', 'border-[#C49746]');

            if (studio3d) {
                studio3d.setMode(mode);
            }
        });
    });
}

/**
 * Product Detail Page: Multi-Image Gallery + 3D Interactive WebGL Inspector
 */
function initProductDetailPage() {
    // 1. Multiple Images Thumbnail Switcher
    const thumbBtns = document.querySelectorAll('.gallery-thumb-btn');
    const mainImg = document.getElementById('main-product-img');
    if (thumbBtns.length > 0 && mainImg) {
        thumbBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const newSrc = btn.getAttribute('data-gallery-thumb');
                if (newSrc) {
                    mainImg.style.opacity = '0.3';
                    mainImg.src = newSrc;
                    setTimeout(() => { mainImg.style.opacity = '1'; }, 100);
                }
                thumbBtns.forEach(b => {
                    b.classList.remove('border-[#ED1C24]', 'ring-2', 'ring-red-400/50', 'scale-102');
                    b.classList.add('border-slate-200', 'opacity-80');
                });
                btn.classList.add('border-[#ED1C24]', 'ring-2', 'ring-red-400/50', 'scale-102');
                btn.classList.remove('border-slate-200', 'opacity-80');
            });
        });
    }

    // 2. Product Detail Page 3D View Toggle & Controls
    const togglePhotoBtn = document.getElementById('toggle-photo-view');
    const toggle3DBtn = document.getElementById('toggle-3d-view');
    const floating3DBtn = document.getElementById('floating-3d-btn');
    const backToPhotoBtn = document.getElementById('3d-back-to-photo');
    const photoContainer = document.getElementById('product-photo-container');
    const threeDContainer = document.getElementById('product-3d-container');
    const productStage = document.getElementById('product-3d-stage');

    let productStudio = null;

    async function show3DView() {
        if (!photoContainer || !threeDContainer) return;
        photoContainer.classList.add('hidden');
        threeDContainer.classList.remove('hidden');
        threeDContainer.classList.add('flex');

        if (togglePhotoBtn && toggle3DBtn) {
            togglePhotoBtn.style.backgroundColor = 'transparent';
            togglePhotoBtn.classList.remove('text-white', 'shadow-md');
            togglePhotoBtn.classList.add('text-[#1A1715]');
            toggle3DBtn.style.backgroundColor = 'var(--primary-color, #ED1C24)';
            toggle3DBtn.classList.add('text-white', 'shadow-md');
            toggle3DBtn.classList.remove('text-[#1A1715]');
        }

        if (!productStudio && productStage) {
            const { Cookware3DStudio } = await import('./cookware3d');
            const prodKey = productStage.getAttribute('data-product-3d-key') || 'kadhai';
            productStudio = new Cookware3DStudio('product-3d-stage');
            productStudio.switchProduct(prodKey, 'cutaway');
            window.productStudio = productStudio;
        }
        if (productStudio) {
            requestAnimationFrame(() => productStudio.onResize());
        }
    }

    function showPhotoView() {
        if (!photoContainer || !threeDContainer) return;
        threeDContainer.classList.add('hidden');
        threeDContainer.classList.remove('flex');
        photoContainer.classList.remove('hidden');

        if (togglePhotoBtn && toggle3DBtn) {
            toggle3DBtn.style.backgroundColor = 'transparent';
            toggle3DBtn.classList.remove('text-white', 'shadow-md');
            toggle3DBtn.classList.add('text-[#1A1715]');
            togglePhotoBtn.style.backgroundColor = 'var(--primary-color, #ED1C24)';
            togglePhotoBtn.classList.add('text-white', 'shadow-md');
            togglePhotoBtn.classList.remove('text-[#1A1715]');
        }
    }

    if (toggle3DBtn) toggle3DBtn.addEventListener('click', show3DView);
    if (floating3DBtn) floating3DBtn.addEventListener('click', show3DView);
    if (togglePhotoBtn) togglePhotoBtn.addEventListener('click', showPhotoView);
    if (backToPhotoBtn) backToPhotoBtn.addEventListener('click', showPhotoView);

    // 3. Detail Page 3D Inspection Mode buttons
    const detailModeBtns = document.querySelectorAll('[data-detail-3d-mode]');
    detailModeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const mode = btn.getAttribute('data-detail-3d-mode');
            detailModeBtns.forEach(b => {
                b.classList.remove('bg-[#ED1C24]', 'text-white', 'font-bold');
                b.classList.add('bg-white/10', 'text-slate-200');
            });
            btn.classList.add('bg-[#ED1C24]', 'text-white', 'font-bold');
            btn.classList.remove('bg-white/10', 'text-slate-200');

            if (productStudio) {
                productStudio.setMode(mode);
            }
        });
    });
}


/**
 * 1. Fast Non-Blocking Curtain Loader (instant on subsequent pages in same session)
 */
function initPalmoLoader() {
    const loader = document.getElementById('palmo-loader');
    const counterEl = document.getElementById('loader-counter');
    if (!loader || !counterEl) return;

    let alreadySeen = false;
    try {
        alreadySeen = sessionStorage.getItem('bright_intro_seen') === '1';
    } catch (e) {}

    if (alreadySeen) {
        loader.style.display = 'none';
        document.body.classList.add('loader-finished');
        return;
    }

    loader.style.pointerEvents = 'none';
    const duration = 280;
    const startTime = performance.now();

    function updateCounter(currentTime) {
        const elapsed = currentTime - startTime;
        const rawProgress = Math.min(1, elapsed / duration);
        const ease = 1 - Math.pow(1 - rawProgress, 3);
        counterEl.textContent = String(Math.floor(ease * 100)).padStart(3, '0');

        if (rawProgress < 1) {
            requestAnimationFrame(updateCounter);
        } else {
            counterEl.textContent = '100';
            document.body.classList.add('loader-finished');
            try {
                sessionStorage.setItem('bright_intro_seen', '1');
            } catch (e) {}
            setTimeout(() => {
                loader.style.display = 'none';
            }, 650);
        }
    }

    requestAnimationFrame(updateCounter);
}

/**
 * 2. Slide-out Cart Drawer & Real-Time Sync
 */
function initCartDrawer() {
    const drawer = document.getElementById('cart-drawer');
    const overlay = document.getElementById('cart-overlay');
    const closeBtn = document.getElementById('cart-close-btn');
    const openBtns = document.querySelectorAll('[data-open-cart]');

    if (!drawer) return;

    function openCart() {
        drawer.classList.remove('translate-x-full');
        overlay.classList.remove('opacity-0', 'pointer-events-none');
        document.body.style.overflow = 'hidden';
        fetchCart();
    }

    function closeCart() {
        drawer.classList.add('translate-x-full');
        overlay.classList.add('opacity-0', 'pointer-events-none');
        document.body.style.overflow = '';
    }

    openBtns.forEach(btn => btn.addEventListener('click', (e) => {
        e.preventDefault();
        openCart();
    }));

    if (closeBtn) closeBtn.addEventListener('click', closeCart);
    if (overlay) overlay.addEventListener('click', closeCart);

    // Apply Coupon Listener
    const couponForm = document.getElementById('coupon-form');
    if (couponForm) {
        couponForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const input = document.getElementById('coupon-input');
            const code = input ? input.value : '';
            const msgEl = document.getElementById('coupon-message');

            try {
                const res = await fetch('/api/coupon/apply', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ code })
                });
                const data = await res.json();
                if (data.success) {
                    renderCart(data.cart);
                    if (msgEl) {
                        msgEl.className = 'text-xs text-green-700 font-medium mt-1';
                        msgEl.textContent = data.message;
                    }
                    showToast(data.message, 'success');
                } else {
                    if (msgEl) {
                        msgEl.className = 'text-xs text-red-600 font-medium mt-1';
                        msgEl.textContent = data.message;
                    }
                }
            } catch (err) {
                console.error(err);
            }
        });
    }

    // Expose openCart globally
    window.openCartDrawer = openCart;
    window.updateCartItem = updateCartItem;
    window.removeCartItem = removeCartItem;
}

/**
 * Fetch cart from server
 */
async function fetchCart() {
    try {
        const res = await fetch('/api/cart');
        const data = await res.json();
        if (data.success) {
            renderCart(data.cart);
        }
    } catch (e) {
        console.error('Failed to fetch cart', e);
    }
}

/**
 * Render Cart Items & Summary in Drawer
 */
function renderCart(cart) {
    // Update badge counters
    const badgeEls = document.querySelectorAll('.cart-count-badge');
    badgeEls.forEach(b => {
        b.textContent = cart.item_count;
        b.style.display = cart.item_count > 0 ? 'flex' : 'none';
    });

    const itemsContainer = document.getElementById('cart-items-container');
    const emptyState = document.getElementById('cart-empty-state');
    const summaryContainer = document.getElementById('cart-summary-container');
    const shippingBar = document.getElementById('free-shipping-progress');
    const shippingText = document.getElementById('free-shipping-text');

    // Free shipping bar
    if (shippingBar && shippingText) {
        const remaining = cart.free_shipping_remaining;
        const threshold = cart.free_shipping_threshold;
        const progress = Math.min(100, Math.round(((threshold - remaining) / threshold) * 100));

        shippingBar.style.width = `${progress}%`;
        if (remaining <= 0) {
            shippingText.innerHTML = '<span class="text-emerald-700 font-semibold">🎉 You have unlocked FREE Pan-India Insured Delivery!</span>';
        } else {
            shippingText.innerHTML = `Add <strong>₹${remaining.toLocaleString('en-IN')}</strong> more to claim <strong>FREE Delivery</strong>`;
        }
    }

    const items = Object.values(cart.items);

    if (items.length === 0) {
        if (itemsContainer) itemsContainer.innerHTML = '';
        if (emptyState) emptyState.classList.remove('hidden');
        if (summaryContainer) summaryContainer.classList.add('hidden');
        return;
    }

    if (emptyState) emptyState.classList.add('hidden');
    if (summaryContainer) summaryContainer.classList.remove('hidden');

    if (itemsContainer) {
        itemsContainer.innerHTML = items.map(item => {
            const key = item.cart_key || item.id;
            const sizeBadge = item.size ? `<span class="inline-block text-[10px] font-semibold px-1.5 py-0.5 rounded bg-black/5 border border-black/10 mr-1">${item.size}</span>` : '';
            const seriesText = item.series ? ` • ${item.series}` : '';
            return `
            <div class="flex gap-4 py-4 border-b border-[#1A1715]/10 items-center">
                <a href="/cookware/${item.slug}" class="shrink-0 size-20 rounded-xl overflow-hidden bg-[#EFECE0] border border-[#1A1715]/10">
                    <img src="${item.image}" alt="${item.name}" class="size-full object-cover">
                </a>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold tracking-wider uppercase text-[#C49746]">${item.category}${seriesText}</p>
                    <a href="/cookware/${item.slug}" class="text-sm font-bold text-[#1A1715] hover:underline line-clamp-1">${item.name}</a>
                    <p class="text-xs text-[#6E685F] mt-0.5">${sizeBadge}${item.weight || ''}</p>
                    <div class="flex items-center justify-between mt-2">
                        <div class="inline-flex items-center border border-[#1A1715]/20 rounded-lg bg-[#F7F5EE]">
                            <button type="button" onclick="updateCartItem('${key}', ${item.quantity - 1})" class="px-2.5 py-0.5 text-sm hover:bg-[#1A1715]/10 rounded-l-lg transition cursor-pointer">−</button>
                            <span class="px-2 text-xs font-semibold tabular-nums">${item.quantity}</span>
                            <button type="button" onclick="updateCartItem('${key}', ${item.quantity + 1})" class="px-2.5 py-0.5 text-sm hover:bg-[#1A1715]/10 rounded-r-lg transition cursor-pointer">+</button>
                        </div>
                        <div class="text-right">
                            <span class="text-sm font-bold font-khand tracking-tight text-[#1A1715]">₹${(item.price * item.quantity).toLocaleString('en-IN')}</span>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="removeCartItem('${key}')" class="text-[#6E685F] hover:text-red-600 transition p-1 cursor-pointer" title="Remove item">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        `;
        }).join('');
    }

    // Summary numbers
    const subtotalEl = document.getElementById('cart-subtotal');
    const discountRow = document.getElementById('cart-discount-row');
    const discountEl = document.getElementById('cart-discount');
    const shippingEl = document.getElementById('cart-shipping');
    const totalEl = document.getElementById('cart-total');

    if (subtotalEl) subtotalEl.textContent = `₹${cart.subtotal.toLocaleString('en-IN')}`;
    if (shippingEl) shippingEl.textContent = cart.shipping === 0 ? 'FREE' : `₹${cart.shipping}`;
    if (totalEl) totalEl.textContent = `₹${cart.total.toLocaleString('en-IN')}`;

    if (discountRow && discountEl) {
        if (cart.discount > 0) {
            discountRow.classList.remove('hidden');
            discountEl.textContent = `-₹${cart.discount.toLocaleString('en-IN')}`;
        } else {
            discountRow.classList.add('hidden');
        }
    }
}

/**
 * Update Cart Item
 */
async function updateCartItem(cartKeyOrProductId, quantity) {
    try {
        const res = await fetch('/api/cart/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({
                cart_key: String(cartKeyOrProductId),
                product_id: parseInt(String(cartKeyOrProductId).split(':')[0], 10) || 0,
                quantity
            })
        });
        const data = await res.json();
        if (data.success) {
            renderCart(data.cart);
        }
    } catch (e) {
        console.error(e);
    }
}

/**
 * Remove Cart Item
 */
async function removeCartItem(cartKeyOrProductId) {
    try {
        const res = await fetch('/api/cart/remove', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({
                cart_key: String(cartKeyOrProductId),
                product_id: parseInt(String(cartKeyOrProductId).split(':')[0], 10) || 0
            })
        });
        const data = await res.json();
        if (data.success) {
            renderCart(data.cart);
            showToast('Item removed from bag', 'info');
        }
    } catch (e) {
        console.error(e);
    }
}

/**
 * Add To Cart Button Listeners (supports selected size variant)
 */
function initAddToCartListeners() {
    document.addEventListener('click', async (e) => {
        const button = e.target.closest('[data-add-to-cart]');
        if (!button) return;
        e.preventDefault();
        const productId = button.getAttribute('data-product-id');
        const qtyInput = document.querySelector(`[data-product-qty="${productId}"]`);
        const quantity = qtyInput ? parseInt(qtyInput.value, 10) || 1 : 1;
        const variantId = button.getAttribute('data-selected-variant-id') || '';
        const selectedSize = button.getAttribute('data-selected-size') || '';

        const originalHtml = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<span class="inline-flex items-center gap-1.5"><svg class="animate-spin size-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Adding...</span>';

        try {
            const res = await fetch('/api/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify({
                    product_id: productId,
                    variant_id: variantId,
                    size: selectedSize,
                    quantity
                })
            });
            const data = await res.json();
            if (data.success) {
                showToast(data.message, 'success');
                renderCart(data.cart);
                window.openCartDrawer();
            } else {
                showToast(data.message || 'Error adding item', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('Failed to add item', 'error');
        } finally {
            button.disabled = false;
            button.innerHTML = originalHtml;
        }
    });
}

/**
 * 3. Interactive Tawa & Cookware Canvas Anatomy Exploder (Palmo 3D Showcase Equivalent)
 */
function initInteractiveTawaCanvas() {
    const canvas = document.getElementById('tawa-interactive-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let width = canvas.width = canvas.parentElement.clientWidth;
    let height = canvas.height = canvas.parentElement.clientHeight;

    window.addEventListener('resize', () => {
        if (!canvas.parentElement) return;
        width = canvas.width = canvas.parentElement.clientWidth;
        height = canvas.height = canvas.parentElement.clientHeight;
        render();
    });

    let currentAngle = 0;
    let targetAngle = 0;
    let activeLayerIndex = 0;
    let explodedOffset = 0;
    let targetExplodedOffset = 0;
    let isDragging = false;
    let lastMouseX = 0;

    // Layer definitions
    const layers = [
        { name: 'Magnetic Induction Base', color: '#8C9298', stroke: '#565A5F', thickness: 8, radius: 140 },
        { name: 'Pure Aluminum 99.5% Core', color: '#D9DDE2', stroke: '#B2B7BD', thickness: 12, radius: 138 },
        { name: '18/10 Surgical Stainless Steel', color: '#F1F2F4', stroke: '#CCD0D6', thickness: 6, radius: 136 },
        { name: 'Fire-Cured Organic Mustard Patina', color: '#1F1C19', stroke: '#38322B', thickness: 4, radius: 134 }
    ];

    // Layer selection buttons
    const layerButtons = document.querySelectorAll('[data-layer-btn]');
    const layerTitle = document.getElementById('active-layer-title');
    const layerDesc = document.getElementById('active-layer-desc');

    const layerDescriptions = [
        "Heavy magnetic 430-grade stainless steel outer armor. Ensures seamless 100% flat contact with induction cooktops, gas stoves, and campfire trivets.",
        "Aerospace grade 99.5% pure aluminum core. Eliminates all hot spots by radiating uniform heat from base right up to the curved flared lip.",
        "Ultra-hygienic non-reactive 304 surgical steel inner vessel. Safe for acidic curries, tomatoes, tamarind, and citrus marinades.",
        "Triple wood-fired organic mustard & gingelly oil coating. Deep micro-pores lock in natural fatty acids to create a super-slick non-stick seasoning."
    ];

    layerButtons.forEach((btn, idx) => {
        btn.addEventListener('click', () => {
            activeLayerIndex = idx;
            targetExplodedOffset = idx === 0 ? 0 : 35;
            layerButtons.forEach((b, i) => {
                if (i === idx) {
                    b.classList.add('bg-[#1A1715]', 'text-[#F7F5EE]');
                    b.classList.remove('bg-white', 'text-[#1A1715]');
                } else {
                    b.classList.remove('bg-[#1A1715]', 'text-[#F7F5EE]');
                    b.classList.add('bg-white', 'text-[#1A1715]');
                }
            });
            if (layerTitle) layerTitle.textContent = layers[idx].name;
            if (layerDesc) layerDesc.textContent = layerDescriptions[idx];
        });
    });

    // Mouse drag interaction
    canvas.addEventListener('mousedown', (e) => {
        isDragging = true;
        lastMouseX = e.clientX;
    });

    window.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        const deltaX = e.clientX - lastMouseX;
        lastMouseX = e.clientX;
        targetAngle += deltaX * 0.008;
    });

    window.addEventListener('mouseup', () => {
        isDragging = false;
    });

    // Touch support
    canvas.addEventListener('touchstart', (e) => {
        if (e.touches.length === 1) {
            isDragging = true;
            lastMouseX = e.touches[0].clientX;
        }
    }, { passive: true });

    window.addEventListener('touchmove', (e) => {
        if (!isDragging || e.touches.length !== 1) return;
        const deltaX = e.touches[0].clientX - lastMouseX;
        lastMouseX = e.touches[0].clientX;
        targetAngle += deltaX * 0.01;
    }, { passive: true });

    window.addEventListener('touchend', () => {
        isDragging = false;
    });

    function render() {
        // Smooth interpolation
        currentAngle += (targetAngle - currentAngle) * 0.08;
        explodedOffset += (targetExplodedOffset - explodedOffset) * 0.08;

        ctx.clearRect(0, 0, width, height);

        const centerX = width / 2;
        const centerY = height / 2 - 10;
        const scale = Math.min(width, height) / 360;

        ctx.save();
        ctx.translate(centerX, centerY);
        ctx.scale(scale, scale);

        // Draw shadow
        ctx.beginPath();
        ctx.ellipse(0, 90, 150, 45, 0, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(26, 23, 21, 0.12)';
        ctx.fill();

        // Draw 4 layers in 3D perspective
        layers.forEach((layer, i) => {
            const isHighlight = i === activeLayerIndex;
            const yOffset = -i * (explodedOffset * 1.5) + (i * 4);
            const rad = layer.radius;

            ctx.save();
            ctx.translate(0, yOffset);

            // Elliptical pan body
            ctx.beginPath();
            ctx.ellipse(0, 0, rad, rad * 0.45, currentAngle * 0.1, 0, Math.PI * 2);
            ctx.fillStyle = layer.color;
            ctx.fill();
            ctx.lineWidth = isHighlight ? 4 : 2;
            ctx.strokeStyle = isHighlight ? '#C49746' : layer.stroke;
            ctx.stroke();

            // Inner bevel
            ctx.beginPath();
            ctx.ellipse(0, 0, rad * 0.88, rad * 0.38, currentAngle * 0.1, 0, Math.PI * 2);
            ctx.fillStyle = i === 3 ? '#2B2724' : 'rgba(0,0,0,0.04)';
            ctx.fill();

            // Handle attached to the tawa (facing angle)
            if (i === 0) {
                const handleLength = 110;
                const angle = currentAngle;
                const hx = Math.cos(angle) * rad * 0.95;
                const hy = Math.sin(angle) * (rad * 0.45);
                const ex = hx + Math.cos(angle) * handleLength;
                const ey = hy + Math.sin(angle) * (handleLength * 0.4);

                // Brass bracket
                ctx.beginPath();
                ctx.moveTo(hx - 8, hy);
                ctx.lineTo(hx + 8, hy);
                ctx.lineTo(hx + 12 + Math.cos(angle)*25, hy + Math.sin(angle)*12);
                ctx.lineTo(hx - 12 + Math.cos(angle)*25, hy + Math.sin(angle)*12);
                ctx.closePath();
                ctx.fillStyle = '#C49746';
                ctx.fill();

                // Rosewood handle stem
                ctx.beginPath();
                ctx.lineWidth = 14;
                ctx.lineCap = 'round';
                ctx.strokeStyle = '#4A2E18';
                ctx.moveTo(hx + Math.cos(angle)*25, hy + Math.sin(angle)*12);
                ctx.lineTo(ex, ey);
                ctx.stroke();

                // Brass rivets
                ctx.beginPath();
                ctx.arc(hx, hy, 3.5, 0, Math.PI * 2);
                ctx.fillStyle = '#D4AF37';
                ctx.fill();
            }

            // Layer label in canvas
            if (explodedOffset > 10) {
                ctx.font = '600 11px Inter, sans-serif';
                ctx.fillStyle = isHighlight ? '#1A1715' : '#6E685F';
                ctx.textAlign = 'left';
                ctx.fillText(`L${i + 1}: ${layer.name}`, rad + 15, 4);

                ctx.beginPath();
                ctx.moveTo(rad + 5, 0);
                ctx.lineTo(rad + 12, 0);
                ctx.strokeStyle = isHighlight ? '#C49746' : '#CCD0D6';
                ctx.lineWidth = 1.5;
                ctx.stroke();
            }

            ctx.restore();
        });

        ctx.restore();

        // Slow subtle auto-spin when idle
        if (!isDragging) {
            targetAngle += 0.003;
        }

        requestAnimationFrame(render);
    }

    render();
}

/**
 * 4. Fullscreen Animated Navigation Overlay
 */
function initMobileNav() {
    const toggleBtn = document.getElementById('nav-menu-toggle');
    const menuOverlay = document.getElementById('mobile-menu-overlay');
    const menuLinks = document.querySelectorAll('[data-menu-link]');
    if (!toggleBtn || !menuOverlay) return;

    let isOpen = false;

    function toggleMenu() {
        isOpen = !isOpen;
        toggleBtn.setAttribute('aria-expanded', isOpen);

        const openText = toggleBtn.querySelector('.menu-open-text');
        const closeText = toggleBtn.querySelector('.menu-close-text');

        if (isOpen) {
            menuOverlay.classList.remove('pointer-events-none', 'opacity-0');
            menuOverlay.style.clipPath = 'circle(150% at 95% 5%)';
            document.body.style.overflow = 'hidden';
            if (openText) openText.classList.add('-translate-y-full', 'opacity-0');
            if (closeText) closeText.classList.remove('translate-y-full', 'opacity-0');
        } else {
            menuOverlay.classList.add('pointer-events-none', 'opacity-0');
            menuOverlay.style.clipPath = 'circle(0% at 95% 5%)';
            document.body.style.overflow = '';
            if (openText) openText.classList.remove('-translate-y-full', 'opacity-0');
            if (closeText) closeText.classList.add('translate-y-full', 'opacity-0');
        }
    }

    toggleBtn.addEventListener('click', toggleMenu);
    menuLinks.forEach(l => l.addEventListener('click', () => {
        if (isOpen) toggleMenu();
    }));
}

/**
 * Helper: CSRF Token
 */
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

/**
 * Helper: Toast Notifications
 */
function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'fixed bottom-6 right-6 z-9999 flex flex-col gap-2 pointer-events-none';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const bg = type === 'success' ? 'bg-[#1A1715] text-[#F7F5EE] border-[#C49746]' : 'bg-red-800 text-white border-red-500';

    toast.className = `pointer-events-auto flex items-center gap-3 px-5 py-3.5 rounded-xl border shadow-2xl transition-all duration-300 transform translate-y-4 opacity-0 ${bg}`;
    toast.innerHTML = `
        <svg class="size-5 shrink-0 text-[#C49746]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span class="text-sm font-medium">${message}</span>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.remove('translate-y-4', 'opacity-0');
    }, 10);

    setTimeout(() => {
        toast.classList.add('translate-y-4', 'opacity-0');
        setTimeout(() => toast.remove(), 400);
    }, 3200);
}

/**
 * 5. Web Audio API Sizzle Sound Generator
 * Generates an organic crackling wood-fire and dosa batter sizzle without any external audio files.
 */
function initSizzleAudio() {
    const sizzleBtns = document.querySelectorAll('[data-play-sizzle]');
    if (sizzleBtns.length === 0) return;

    let audioCtx = null;

    sizzleBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            try {
                if (!audioCtx) {
                    audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                }
                if (audioCtx.state === 'suspended') {
                    audioCtx.resume();
                }

                playSizzle(audioCtx);

                // Button visual bounce
                btn.classList.add('scale-95');
                const textSpan = btn.querySelector('.sizzle-text');
                const origText = textSpan ? textSpan.textContent : '';
                if (textSpan) textSpan.textContent = '🔥 Sizzling...';

                setTimeout(() => {
                    btn.classList.remove('scale-95');
                    if (textSpan) textSpan.textContent = origText;
                }, 1800);

            } catch (err) {
                console.warn('Audio not allowed or supported', err);
            }
        });
    });

    function playSizzle(ctx) {
        const bufferSize = ctx.sampleRate * 2.2; // 2.2 seconds of sizzle
        const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate);
        const data = buffer.getChannelData(0);

        // Generate pink/white noise with crackle bursts
        for (let i = 0; i < bufferSize; i++) {
            const white = Math.random() * 2 - 1;
            const crackle = Math.random() > 0.985 ? (Math.random() * 2 - 1) * 2.5 : 0;
            data[i] = white * 0.4 + crackle * 0.6;
        }

        const noise = ctx.createBufferSource();
        noise.buffer = buffer;

        // Bandpass filter to sculpt sizzle frequency
        const filter = ctx.createBiquadFilter();
        filter.type = 'bandpass';
        filter.frequency.setValueAtTime(3200, ctx.currentTime);
        filter.Q.setValueAtTime(0.8, ctx.currentTime);

        // Gain envelope
        const gainNode = ctx.createGain();
        gainNode.gain.setValueAtTime(0.001, ctx.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.35, ctx.currentTime + 0.1);
        gainNode.gain.exponentialRampToValueAtTime(0.2, ctx.currentTime + 1.2);
        gainNode.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 2.1);

        noise.connect(filter);
        filter.connect(gainNode);
        gainNode.connect(ctx.destination);

        noise.start();
        noise.stop(ctx.currentTime + 2.2);
    }
}

/**
 * 6. Interactive Rosewood Handle Engraver
 */
function initHandleCustomizer() {
    const input = document.getElementById('handle-engrave-input');
    const preview = document.getElementById('handle-engrave-preview');
    if (!input || !preview) return;

    input.addEventListener('input', () => {
        const val = input.value.trim();
        preview.textContent = val.length > 0 ? val : 'LOHAR • 1948';
    });
}

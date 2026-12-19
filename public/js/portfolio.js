document.addEventListener('DOMContentLoaded', () => {
    initVioletDrawer();
    initLanyardCanvas();
    initSelvHorizontalStrip();
    initFannedProjectDeck();
    initSelvAccordions();
    initProjectFilters();
    initNuriaHoverBump();
    initScrollBlurReveals();
});

/* ==========================================================================
   1. LANYARD-STYLE SLIDE-OUT DRAWER
   ========================================================================== */
function initVioletDrawer() {
    const toggleBtn = document.getElementById('menuToggleBtn');
    const closeBtn = document.getElementById('menuCloseBtn');
    const drawer = document.getElementById('violetNavDrawer');
    const backdrop = document.getElementById('drawerBackdrop');
    if (!toggleBtn || !drawer || !backdrop) return;

    const openDrawer = () => {
        backdrop.hidden = false;
        requestAnimationFrame(() => {
            backdrop.classList.add('is-visible');
            drawer.classList.add('is-open');
        });
        drawer.setAttribute('aria-hidden', 'false');
        toggleBtn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('drawer-open');
        closeBtn?.focus({ preventScroll: true });
    };

    const closeDrawer = () => {
        backdrop.classList.remove('is-visible');
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        toggleBtn.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('drawer-open');
        setTimeout(() => {
            if (!drawer.classList.contains('is-open')) backdrop.hidden = true;
        }, 400);
    };

    toggleBtn.addEventListener('click', () => {
        drawer.classList.contains('is-open') ? closeDrawer() : openDrawer();
    });
    closeBtn?.addEventListener('click', closeDrawer);
    backdrop.addEventListener('click', closeDrawer);
    drawer.querySelectorAll('[data-drawer-close]').forEach((el) => el.addEventListener('click', closeDrawer));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
            closeDrawer();
            toggleBtn.focus({ preventScroll: true });
        }
    });
}

/* ==========================================================================
   2. 3D INTERACTIVE HANGING LANYARD CANVAS (Verlet Rope + 3D Tilt & Specular)
   ========================================================================== */
function initLanyardCanvas() {
    const canvas = document.getElementById('lanyardCanvas');
    const hero = document.getElementById('hero');
    if (!canvas || !hero) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const avatarImg = new Image();
    let avatarReady = false;
    if (canvas.dataset.avatar) {
        avatarImg.onload = () => { avatarReady = true; };
        avatarImg.src = canvas.dataset.avatar;
    }

    let width = 0;
    let height = 0;
    let dpr = Math.min(window.devicePixelRatio || 1, 2);

    const NODE_COUNT = 10;
    const nodes = [];
    let anchorX = 0;
    let anchorY = -20;
    let segLength = 24;
    let cardW = 212;
    let cardH = 304;

    const badge = {
        x: 0, y: 0, angle: 0, vAngle: 0,
        tiltY: 0, vTiltY: 0, tiltX: 0, vTiltX: 0,
    };

    const pointer = {
        dragging: false, hovering: false,
        x: 0, y: 0, prevX: 0, prevY: 0,
        grabOffsetX: 0, grabOffsetY: 0,
    };

    function layoutMetrics() {
        const rect = hero.getBoundingClientRect();
        width = rect.width;
        height = rect.height;
        dpr = Math.min(window.devicePixelRatio || 1, 2);

        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        const compact = width < 900;
        cardW = compact ? Math.min(182, width * 0.46) : 212;
        cardH = Math.round(cardW * 1.42);
        anchorX = width * 0.5;
        anchorY = -20;

        const targetStrapLen = compact
            ? Math.max(105, Math.min(155, height * 0.17))
            : Math.max(165, Math.min(235, height * 0.25));
        segLength = targetStrapLen / (NODE_COUNT - 1);

        if (nodes.length === 0) {
            for (let i = 0; i < NODE_COUNT; i++) {
                const y = anchorY + i * segLength;
                nodes.push({ x: anchorX, y, oldX: anchorX, oldY: y });
            }
            badge.x = anchorX;
            badge.y = anchorY + (NODE_COUNT - 1) * segLength + cardH * 0.52;
            if (!prefersReducedMotion) {
                nodes[NODE_COUNT - 1].oldX -= 14;
                badge.vTiltY = 0.06;
            }
        } else {
            nodes[0].x = anchorX;
            nodes[0].y = anchorY;
            nodes[0].oldX = anchorX;
            nodes[0].oldY = anchorY;
        }
    }

    layoutMetrics();
    window.addEventListener('resize', layoutMetrics);

    function getCanvasCoords(cx, cy) {
        const rect = canvas.getBoundingClientRect();
        return { x: cx - rect.left, y: cy - rect.top };
    }

    function isPointInBadge(px, py) {
        const dx = px - badge.x;
        const dy = py - badge.y;
        const cos = Math.cos(-badge.angle);
        const sin = Math.sin(-badge.angle);
        const lx = dx * cos - dy * sin;
        const ly = dx * sin + dy * cos;
        return Math.abs(lx) <= cardW * 0.5 + 16 && Math.abs(ly) <= cardH * 0.5 + 16;
    }

    window.addEventListener('pointermove', (e) => {
        const pt = getCanvasCoords(e.clientX, e.clientY);
        const vx = pt.x - pointer.x;
        const vy = pt.y - pointer.y;
        pointer.prevX = pointer.x;
        pointer.prevY = pointer.y;
        pointer.x = pt.x;
        pointer.y = pt.y;

        if (pointer.dragging) {
            badge.vTiltY += Math.max(-0.08, Math.min(0.08, vx * 0.0045));
            badge.vTiltX += Math.max(-0.05, Math.min(0.05, vy * 0.0028));
            return;
        }

        const withinHero = pt.y >= 0 && pt.y <= height && pt.x >= 0 && pt.x <= width;
        const hit = withinHero && isPointInBadge(pt.x, pt.y);
        if (hit !== pointer.hovering) {
            pointer.hovering = hit;
            hero.classList.toggle('is-badge-hover', hit);
        }

        if (hit) {
            const relX = (pt.x - badge.x) / (cardW * 0.5);
            const relY = (pt.y - badge.y) / (cardH * 0.5);
            badge.vTiltY += (relX * 0.3 - badge.tiltY) * 0.04;
            badge.vTiltX += (-relY * 0.16 - badge.tiltX) * 0.04;
        }
    });

    window.addEventListener('pointerdown', (e) => {
        if (e.button !== 0) return;
        if (e.target.closest('a, button, aside, input, textarea')) return;

        const pt = getCanvasCoords(e.clientX, e.clientY);
        if (pt.y < 0 || pt.y > height) return;

        if (isPointInBadge(pt.x, pt.y)) {
            pointer.dragging = true;
            pointer.x = pt.x;
            pointer.y = pt.y;
            pointer.prevX = pt.x;
            pointer.prevY = pt.y;
            pointer.grabOffsetX = pt.x - badge.x;
            pointer.grabOffsetY = pt.y - badge.y;
            hero.classList.add('is-badge-dragging');
        }
    });

    const endDrag = () => {
        if (!pointer.dragging) return;
        pointer.dragging = false;
        hero.classList.remove('is-badge-dragging');
        const throwX = Math.max(-34, Math.min(34, (pointer.x - pointer.prevX) * 1.1));
        const throwY = Math.max(-22, Math.min(22, (pointer.y - pointer.prevY) * 0.85));
        const tip = nodes[NODE_COUNT - 1];
        tip.oldX = tip.x - throwX;
        tip.oldY = tip.y - throwY;
        badge.vTiltY += throwX * 0.014;
    };

    window.addEventListener('pointerup', endDrag);
    window.addEventListener('pointercancel', endDrag);

    function roundedRect(c, x, y, w, h, r) {
        const rad = Math.min(r, w / 2, h / 2);
        c.beginPath();
        c.moveTo(x + rad, y);
        c.arcTo(x + w, y, x + w, y + h, rad);
        c.arcTo(x + w, y + h, x, y + h, rad);
        c.arcTo(x, y + h, x, y, rad);
        c.arcTo(x, y, x + w, y, rad);
        c.closePath();
    }

    function stepPhysics(timeSec) {
        const wind = prefersReducedMotion ? 0 : Math.sin(timeSec * 1.1) * 0.065 + Math.cos(timeSec * 0.5) * 0.035;

        for (let i = 1; i < NODE_COUNT; i++) {
            const n = nodes[i];
            const vx = (n.x - n.oldX) * 0.986;
            const vy = (n.y - n.oldY) * 0.986;
            n.oldX = n.x;
            n.oldY = n.y;
            n.x += vx + wind * (i / NODE_COUNT);
            n.y += vy + 0.72 * (i === NODE_COUNT - 1 ? 1.5 : 1);
        }

        if (pointer.dragging) {
            const targetCX = Math.max(cardW * 0.45, Math.min(width - cardW * 0.45, pointer.x - pointer.grabOffsetX));
            const targetCY = Math.max(cardH * 0.42, Math.min(height - cardH * 0.32, pointer.y - pointer.grabOffsetY));
            const tip = nodes[NODE_COUNT - 1];
            tip.x += (targetCX - tip.x) * 0.42;
            tip.y += (targetCY - cardH * 0.5 - tip.y) * 0.42;
        }

        for (let iter = 0; iter < 10; iter++) {
            nodes[0].x = anchorX;
            nodes[0].y = anchorY;
            for (let i = 0; i < NODE_COUNT - 1; i++) {
                const a = nodes[i];
                const b = nodes[i + 1];
                const dx = b.x - a.x;
                const dy = b.y - a.y;
                const dist = Math.hypot(dx, dy) || 0.0001;
                const diff = (dist - segLength) / dist;
                if (i === 0) {
                    b.x -= dx * diff;
                    b.y -= dy * diff;
                } else {
                    a.x += dx * diff * 0.5;
                    a.y += dy * diff * 0.5;
                    b.x -= dx * diff * 0.5;
                    b.y -= dy * diff * 0.5;
                }
            }
        }

        const tip = nodes[NODE_COUNT - 1];
        const prev = nodes[NODE_COUNT - 2];
        const ropeAngle = Math.atan2(tip.x - prev.x, Math.max(4, tip.y - prev.y));
        const targetAngle = Math.max(-0.65, Math.min(0.65, -ropeAngle * 0.9));
        badge.vAngle = (badge.vAngle + (targetAngle - badge.angle) * 0.16) * 0.84;
        badge.angle += badge.vAngle;

        const attachLen = cardH * 0.52 + 12;
        badge.x = tip.x - Math.sin(badge.angle) * attachLen;
        badge.y = tip.y + Math.cos(badge.angle) * attachLen;

        const tipVx = tip.x - tip.oldX;
        const targetTiltY = Math.max(-0.6, Math.min(0.6, -tipVx * 0.04 + (pointer.dragging ? (badge.x - anchorX) * 0.0014 : 0)));
        badge.vTiltY = (badge.vTiltY + (targetTiltY - badge.tiltY) * 0.09) * 0.86;
        badge.tiltY += badge.vTiltY;

        const targetTiltX = Math.max(-0.22, Math.min(0.22, (tip.y - tip.oldY) * 0.012));
        badge.vTiltX = (badge.vTiltX + (targetTiltX - badge.tiltX) * 0.1) * 0.85;
        badge.tiltX += badge.vTiltX;
    }

    function drawStrap() {
        const strapW = width < 760 ? 22 : 25;
        const tip = nodes[NODE_COUNT - 1];

        ctx.save();
        ctx.beginPath();
        ctx.moveTo(nodes[0].x, nodes[0].y);
        for (let i = 1; i < NODE_COUNT; i++) {
            const p = nodes[i - 1];
            const c = nodes[i];
            ctx.quadraticCurveTo(p.x, p.y, (p.x + c.x) * 0.5, (p.y + c.y) * 0.5);
        }
        ctx.lineTo(tip.x, tip.y);

        const grad = ctx.createLinearGradient(anchorX - 30, 0, tip.x + 30, tip.y);
        grad.addColorStop(0, '#4c1d95');
        grad.addColorStop(0.55, '#7c3aed');
        grad.addColorStop(1, '#9333ea');

        ctx.strokeStyle = grad;
        ctx.lineWidth = strapW;
        ctx.lineCap = 'butt';
        ctx.lineJoin = 'round';
        ctx.stroke();
        ctx.restore();

        const words = ['NABILA', '·', 'PENS', '·', '2026', '·'];
        ctx.save();
        ctx.font = `700 ${width < 760 ? 8 : 8.5}px "Geist Mono", monospace`;
        ctx.fillStyle = 'rgba(255, 255, 255, 0.85)';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        for (let i = 1; i < NODE_COUNT - 1; i++) {
            const a = nodes[i];
            const b = nodes[i + 1];
            ctx.save();
            ctx.translate((a.x + b.x) * 0.5, (a.y + b.y) * 0.5);
            ctx.rotate(Math.atan2(b.y - a.y, b.x - a.x));
            ctx.fillText(words[i % words.length], 0, 0);
            ctx.restore();
        }
        ctx.restore();
    }

    function drawHardware() {
        const tip = nodes[NODE_COUNT - 1];
        const prev = nodes[NODE_COUNT - 2];
        const ang = Math.atan2(tip.x - prev.x, Math.max(4, tip.y - prev.y));

        ctx.save();
        ctx.translate(tip.x, tip.y);
        ctx.rotate(-ang * 0.65);

        const metal = ctx.createLinearGradient(-14, -8, 14, 8);
        metal.addColorStop(0, '#52525b');
        metal.addColorStop(0.4, '#e4e4e7');
        metal.addColorStop(0.7, '#a1a1aa');
        metal.addColorStop(1, '#3f3f46');

        roundedRect(ctx, -14, -9, 28, 13, 3.5);
        ctx.fillStyle = metal;
        ctx.fill();

        ctx.beginPath();
        ctx.arc(0, 10.5, 7, 0, Math.PI * 2);
        ctx.strokeStyle = '#d4d4d8';
        ctx.lineWidth = 2.8;
        ctx.stroke();

        roundedRect(ctx, -4.5, 13, 9, 11, 2.5);
        ctx.fillStyle = metal;
        ctx.fill();
        ctx.restore();
    }

    function drawBadge() {
        const cosY = Math.max(0.44, Math.cos(badge.tiltY));
        const sinY = Math.sin(badge.tiltY);
        const skewY = sinY * 0.13;
        const edgeDepth = -sinY * 10;

        ctx.save();
        ctx.translate(badge.x, badge.y);
        ctx.rotate(badge.angle);

        // Cast shadow
        ctx.save();
        ctx.translate(8 - sinY * 14, 20);
        ctx.transform(cosY, skewY, 0, 1, 0, 0);
        roundedRect(ctx, -cardW * 0.5, -cardH * 0.5, cardW, cardH, 20);
        ctx.fillStyle = 'rgba(0, 0, 0, 0.52)';
        ctx.shadowColor = 'rgba(0, 0, 0, 0.55)';
        ctx.shadowBlur = 32;
        ctx.fill();
        ctx.restore();

        // 3D Edge Thickness
        if (Math.abs(edgeDepth) > 0.6) {
            ctx.save();
            ctx.translate(edgeDepth, 0);
            ctx.transform(cosY, skewY, 0, 1, 0, 0);
            roundedRect(ctx, -cardW * 0.5, -cardH * 0.5, cardW, cardH, 20);
            ctx.fillStyle = '#2e1065';
            ctx.fill();
            ctx.restore();
        }

        // Front Matte-Glossy Card
        ctx.transform(cosY, skewY, badge.tiltX * 0.1, 1 - Math.abs(badge.tiltX) * 0.07, 0, 0);
        const x0 = -cardW * 0.5;
        const y0 = -cardH * 0.5;

        roundedRect(ctx, x0, y0, cardW, cardH, 20);
        const bg = ctx.createLinearGradient(x0, y0, x0 + cardW, y0 + cardH);
        bg.addColorStop(0, '#181126');
        bg.addColorStop(1, '#0b0812');
        ctx.fillStyle = bg;
        ctx.fill();

        ctx.save();
        roundedRect(ctx, x0, y0, cardW, cardH, 20);
        ctx.clip();

        // Punch slot
        roundedRect(ctx, -20, y0 + 12, 40, 6.5, 3.5);
        ctx.fillStyle = '#06050a';
        ctx.fill();

        // Minimal Header
        const padX = 16;
        ctx.font = '500 9px "Geist Mono", monospace';
        ctx.fillStyle = 'rgba(255, 255, 255, 0.45)';
        ctx.textAlign = 'left';
        ctx.textBaseline = 'middle';
        ctx.fillText('ID-2026', x0 + padX, y0 + 34);
        ctx.textAlign = 'right';
        ctx.fillStyle = '#c084fc';
        ctx.fillText('PENS', x0 + cardW - padX, y0 + 34);

        // Portrait
        const photoX = x0 + padX;
        const photoY = y0 + 48;
        const photoW = cardW - padX * 2;
        const photoH = Math.round(cardH * 0.5);

        ctx.save();
        roundedRect(ctx, photoX, photoY, photoW, photoH, 12);
        ctx.clip();
        ctx.fillStyle = '#140e22';
        ctx.fillRect(photoX, photoY, photoW, photoH);
        if (avatarReady) {
            const imgRatio = avatarImg.naturalWidth / (avatarImg.naturalHeight || 1);
            const boxRatio = photoW / photoH;
            let dw = photoW, dh = photoH, dx = photoX, dy = photoY;
            if (imgRatio > boxRatio) {
                dw = photoH * imgRatio;
                dx = photoX - (dw - photoW) * 0.5;
            } else {
                dh = photoW / imgRatio;
                dy = photoY - (dh - photoH) * 0.14;
            }
            ctx.drawImage(avatarImg, dx, dy, dw, dh);
        }
        ctx.restore();

        // Name & Minimal Role
        const ty = photoY + photoH + 22;
        ctx.textAlign = 'center';
        ctx.fillStyle = '#ffffff';
        ctx.font = `400 ${width < 760 ? 23 : 26}px "League Gothic", sans-serif`;
        ctx.fillText('NABILA TAJDIDA', 0, ty);

        ctx.fillStyle = 'rgba(255, 255, 255, 0.56)';
        ctx.font = '400 9.5px "Geist", sans-serif';
        ctx.fillText('Web & UI/UX', 0, ty + 17);

        // Minimal Barcode
        const barY = y0 + cardH - 22;
        const bars = [2, 1, 3, 1, 2, 1, 2, 3, 1, 1, 2, 2, 1, 3, 1, 2, 1, 2];
        let bx = -38;
        ctx.fillStyle = 'rgba(255, 255, 255, 0.22)';
        for (const bw of bars) {
            ctx.fillRect(bx, barY, bw, 8);
            bx += bw + 2.4;
        }

        // Specular sheen
        const sheenX = sinY * cardW * 1.1;
        const sheen = ctx.createLinearGradient(x0 + sheenX - 40, y0, x0 + sheenX + 110, y0 + cardH);
        sheen.addColorStop(0, 'rgba(255,255,255,0)');
        sheen.addColorStop(0.5, pointer.hovering || pointer.dragging ? 'rgba(255,255,255,0.2)' : 'rgba(255,255,255,0.1)');
        sheen.addColorStop(1, 'rgba(255,255,255,0)');
        ctx.fillStyle = sheen;
        ctx.fillRect(x0, y0, cardW, cardH);
        ctx.restore();

        roundedRect(ctx, x0, y0, cardW, cardH, 20);
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.18)';
        ctx.lineWidth = 1;
        ctx.stroke();
        ctx.restore();
    }

    function render(now) {
        stepPhysics(now * 0.001);
        ctx.clearRect(0, 0, width, height);
        drawStrap();
        drawBadge();
        drawHardware();
        requestAnimationFrame(render);
    }

    requestAnimationFrame(render);
}

/* ==========================================================================
   3. SELV FULL-BLEED HORIZONTAL HOME STRIP + ICON-ONLY BOTTOM DOCK
   ========================================================================== */
function initSelvHorizontalStrip() {
    const strip = document.getElementById('selvStrip');
    if (!strip) return;

    const cards = Array.from(strip.querySelectorAll('.selv-home-card'));
    const dockBtns = Array.from(document.querySelectorAll('.icon-dock-btn[data-card-target]'));
    if (cards.length === 0) return;

    let activeIndex = 0;

    function updateActive(index) {
        activeIndex = Math.max(0, Math.min(cards.length - 1, index));
        cards.forEach((c, i) => c.classList.toggle('is-active', i === activeIndex));
        dockBtns.forEach((b) => b.classList.toggle('active', Number(b.dataset.cardTarget) === activeIndex));
    }

    function scrollToCard(index, instant = false) {
        const clamped = Math.max(0, Math.min(cards.length - 1, index));
        const card = cards[clamped];
        if (!card) return;
        const targetLeft = card.offsetLeft - (strip.clientWidth - card.offsetWidth) / 2;
        strip.scrollTo({
            left: Math.max(0, targetLeft),
            behavior: instant ? 'auto' : 'smooth',
        });
        updateActive(clamped);
    }

    // Dock icon clicks center corresponding card
    dockBtns.forEach((btn) => {
        btn.addEventListener('click', () => scrollToCard(Number(btn.dataset.cardTarget)));
    });

    // Clicking a peeking side card centers it smoothly
    cards.forEach((card, idx) => {
        card.addEventListener('click', (e) => {
            if (idx !== activeIndex && !e.target.closest('a, button')) {
                scrollToCard(idx);
            }
        });
    });

    // Desktop drag-to-scroll on the strip (ignoring interactive elements)
    let isPointerDown = false;
    let startX = 0;
    let startScroll = 0;
    let moved = false;

    strip.addEventListener('pointerdown', (e) => {
        if (e.target.closest('a, button, .fanned-card')) return;
        isPointerDown = true;
        moved = false;
        startX = e.clientX;
        startScroll = strip.scrollLeft;
        strip.classList.add('is-grabbing');
    });

    window.addEventListener('pointermove', (e) => {
        if (!isPointerDown) return;
        const dx = e.clientX - startX;
        if (Math.abs(dx) > 6) moved = true;
        strip.scrollLeft = startScroll - dx;
    });

    window.addEventListener('pointerup', () => {
        if (!isPointerDown) return;
        isPointerDown = false;
        strip.classList.remove('is-grabbing');
        if (moved) syncNearestCard();
    });

    function syncNearestCard() {
        const center = strip.scrollLeft + strip.clientWidth * 0.5;
        let nearest = 0;
        let minDist = Infinity;
        cards.forEach((card, idx) => {
            const cardCenter = card.offsetLeft + card.offsetWidth * 0.5;
            const d = Math.abs(cardCenter - center);
            if (d < minDist) {
                minDist = d;
                nearest = idx;
            }
        });
        updateActive(nearest);
    }

    let scrollTimer;
    strip.addEventListener('scroll', () => {
        clearTimeout(scrollTimer);
        scrollTimer = setTimeout(syncNearestCard, 60);
    }, { passive: true });

    scrollToCard(0, true);
}

/* ==========================================================================
   4. SELV 3-CARD FANNED INTERACTIVE DECK
   ========================================================================== */
function initFannedProjectDeck() {
    const stage = document.getElementById('fannedDeck');
    if (!stage) return;

    const cards = Array.from(stage.querySelectorAll('.fanned-card'));
    if (cards.length < 2) return;

    let activeIndex = 0;

    function applyPositions(centerIdx) {
        activeIndex = ((centerIdx % cards.length) + cards.length) % cards.length;
        const leftIdx = (activeIndex - 1 + cards.length) % cards.length;
        const rightIdx = (activeIndex + 1) % cards.length;

        cards.forEach((card, idx) => {
            card.classList.remove('is-center', 'is-left', 'is-right');
            if (idx === activeIndex) card.classList.add('is-center');
            else if (idx === leftIdx) card.classList.add('is-left');
            else if (idx === rightIdx) card.classList.add('is-right');
        });
    }

    cards.forEach((card, idx) => {
        const handle = () => {
            if (idx === activeIndex) {
                if (card.dataset.detailUrl) window.location.href = card.dataset.detailUrl;
            } else {
                applyPositions(idx);
            }
        };
        card.addEventListener('click', (e) => {
            e.stopPropagation();
            handle();
        });
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                handle();
            }
        });
    });

    applyPositions(0);
}

/* ==========================================================================
   5. SELV PILL ACCORDIONS
   ========================================================================== */
function initSelvAccordions() {
    document.querySelectorAll('.selv-accordion-trigger').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const item = trigger.closest('.selv-pill-accordion');
            if (!item) return;
            const open = item.classList.toggle('is-open');
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });
}

/* ==========================================================================
   6. PROJECTS PAGE CATEGORY FILTERS
   ========================================================================== */
function initProjectFilters() {
    const pills = Array.from(document.querySelectorAll('.sub-filter-pill'));
    const rows = Array.from(document.querySelectorAll('.sub-project-row[data-category]'));
    const countEl = document.querySelector('.sub-count');
    if (pills.length === 0 || rows.length === 0) return;

    pills.forEach((pill) => {
        pill.addEventListener('click', () => {
            const filter = pill.dataset.filter || 'ALL';
            pills.forEach((p) => p.classList.toggle('active', p === pill));
            let visible = 0;
            rows.forEach((row) => {
                const hidden = filter !== 'ALL' && row.dataset.category !== filter;
                row.classList.toggle('is-hidden', hidden);
                if (!hidden) visible += 1;
            });
            if (countEl) countEl.textContent = String(visible);
        });
    });
}

/* ==========================================================================
   7. NURIA HOVERBUMP FLOATING SVG STICKERS (Velocity Impulse + Spring)
   ========================================================================== */
function initNuriaHoverBump() {
    const stickers = Array.from(document.querySelectorAll('.nuria-sticker'));
    if (stickers.length === 0) return;

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    let reduced = motionQuery.matches;
    if (reduced) {
        stickers.forEach((el) => {
            el.style.transform = `rotate(${Number(el.dataset.bumpRot || 0)}deg)`;
        });
        return;
    }

    const cursor = { x: 0, y: 0, vx: 0, vy: 0, last: performance.now() };
    window.addEventListener('pointermove', (e) => {
        const now = performance.now();
        const dt = Math.max(8, now - cursor.last);
        cursor.vx = ((e.clientX - cursor.x) / dt) * 16;
        cursor.vy = ((e.clientY - cursor.y) / dt) * 16;
        cursor.x = e.clientX;
        cursor.y = e.clientY;
        cursor.last = now;
    }, { passive: true });

    const STIFFNESS = 120;
    const DAMPING = 25;
    const MASS = 0.9;

    const states = stickers.map((el) => {
        const s = {
            el,
            phase: Number(el.dataset.bumpPhase || 0),
            baseRot: Number(el.dataset.bumpRot || 0),
            x: 0, y: 0, rot: 0, scale: 1,
            vx: 0, vy: 0, vRot: 0, vScale: 0,
        };

        el.addEventListener('pointerenter', () => {
            const ix = Math.max(-80, Math.min(80, cursor.vx * 3.8));
            const iy = Math.max(-80, Math.min(80, cursor.vy * 3.8));
            const fx = (Math.random() - 0.5) * 40;
            s.vx += Math.abs(ix) > 6 ? ix * 5 : fx * 4;
            s.vy += Math.abs(iy) > 6 ? iy * 5 : -110;
            s.vRot += Math.max(-26, Math.min(26, (ix || fx) * 0.45)) * 4.5;
            s.vScale += 1.3;
        });

        el.addEventListener('click', () => {
            s.scale = 0.88;
            s.vScale = 5;
            s.vRot += (Math.random() > 0.5 ? 1 : -1) * 110;
        });

        return s;
    });

    motionQuery.addEventListener?.('change', (e) => {
        reduced = e.matches;
        if (reduced) {
            states.forEach((s) => { s.el.style.transform = `rotate(${s.baseRot}deg)`; });
        }
    });

    let prevTime = performance.now();
    function tick(now) {
        if (reduced) return;
        const dt = Math.min(0.032, (now - prevTime) / 1000);
        prevTime = now;
        const t = now * 0.001;

        for (const s of states) {
            s.vx += ((-STIFFNESS * s.x - DAMPING * s.vx) / MASS) * dt;
            s.vy += ((-STIFFNESS * s.y - DAMPING * s.vy) / MASS) * dt;
            s.vRot += ((-STIFFNESS * s.rot - DAMPING * s.vRot) / MASS) * dt;
            s.vScale += ((-220 * (s.scale - 1) - 18 * s.vScale) / 0.8) * dt;

            s.x = Math.max(-92, Math.min(92, s.x + s.vx * dt));
            s.y = Math.max(-92, Math.min(92, s.y + s.vy * dt));
            s.rot = Math.max(-32, Math.min(32, s.rot + s.vRot * dt));
            s.scale = Math.max(0.85, Math.min(1.16, s.scale + s.vScale * dt));

            const floatX = Math.sin(t * 1.047 + s.phase) * 5;
            const floatY = Math.cos(t * 0.88 + s.phase * 1.3) * 7;
            const floatRot = Math.sin(t * 0.72 + s.phase) * 2.2;

            s.el.style.transform = `translate3d(${(s.x + floatX).toFixed(2)}px, ${(s.y + floatY).toFixed(2)}px, 0) rotate(${(s.baseRot + s.rot + floatRot).toFixed(2)}deg) scale(${s.scale.toFixed(3)})`;
        }

        requestAnimationFrame(tick);
    }

    requestAnimationFrame(tick);
}

/* ==========================================================================
   8. BLUR + OPACITY SCROLL REVEAL
   ========================================================================== */
function initScrollBlurReveals() {
    const items = Array.from(document.querySelectorAll('.reveal-blur'));
    if (items.length === 0) return;

    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.14 }
    );

    items.forEach((el, idx) => {
        el.style.transitionDelay = `${Math.min(idx * 80, 260)}ms`;
        observer.observe(el);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initLanyardCard();
    initSelvHorizontalDeck();
    initProjectFilters();
    initFloatingNuriaLogos();
});

function initLanyardCard() {
    const card = document.getElementById('lanyardCard');
    if (!card) return;

    let isDragging = false;
    let startX = 0;
    let startY = 0;

    card.addEventListener('pointermove', (e) => {
        const rect = card.getBoundingClientRect();
        const relX = (e.clientX - rect.left) / rect.width - 0.5;
        const relY = (e.clientY - rect.top) / rect.height - 0.5;

        if (isDragging) {
            const dragX = Math.max(-24, Math.min(24, e.clientX - startX));
            const dragY = Math.max(-18, Math.min(18, e.clientY - startY));
            card.style.transform = `translate(${dragX}px, ${dragY}px) rotate(${dragX * 0.35}deg)`;
            return;
        }

        const rotateY = relX * 16;
        const rotateX = -relY * 14;
        card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) rotateZ(${relX * 4}deg)`;
    });

    card.addEventListener('pointerdown', (e) => {
        isDragging = true;
        startX = e.clientX;
        startY = e.clientY;
        card.setPointerCapture(e.pointerId);
    });

    const resetCard = () => {
        isDragging = false;
        card.style.transform = 'rotateX(0deg) rotateY(0deg) rotateZ(0deg)';
    };

    card.addEventListener('pointerup', resetCard);
    card.addEventListener('pointercancel', resetCard);
    card.addEventListener('pointerleave', () => {
        if (!isDragging) resetCard();
    });
}

function initSelvHorizontalDeck() {
    const track = document.getElementById('selvTrack');
    if (!track) return;

    const slides = Array.from(track.querySelectorAll('.selv-slide'));
    const dockTabs = Array.from(document.querySelectorAll('[data-slide-target]'));
    const prevBtn = document.getElementById('prevSlideBtn');
    const nextBtn = document.getElementById('nextSlideBtn');
    const stepLabel = document.getElementById('activeSlideLabel');

    let currentIndex = 0;

    function updateActiveUI(index) {
        currentIndex = Math.max(0, Math.min(slides.length - 1, index));
        dockTabs.forEach((tab) => {
            const target = Number(tab.dataset.slideTarget);
            tab.classList.toggle('active', target === currentIndex);
        });

        const activeSlide = slides[currentIndex];
        if (stepLabel && activeSlide?.dataset.slideName) {
            stepLabel.textContent = activeSlide.dataset.slideName;
        }
    }

    function goToSlide(index) {
        const clamped = Math.max(0, Math.min(slides.length - 1, index));
        const targetSlide = slides[clamped];
        if (!targetSlide) return;

        track.scrollTo({
            left: targetSlide.offsetLeft,
            behavior: 'smooth',
        });
        updateActiveUI(clamped);
    }

    dockTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            goToSlide(Number(tab.dataset.slideTarget));
        });
    });

    document.querySelectorAll('[data-jump-slide]').forEach((link) => {
        link.addEventListener('click', () => {
            const target = Number(link.getAttribute('data-jump-slide'));
            setTimeout(() => goToSlide(target), 220);
        });
    });

    prevBtn?.addEventListener('click', () => {
        goToSlide(currentIndex === 0 ? slides.length - 1 : currentIndex - 1);
    });

    nextBtn?.addEventListener('click', () => {
        goToSlide(currentIndex === slides.length - 1 ? 0 : currentIndex + 1);
    });

    // Update active dock tab when user swipes/scrolls horizontally
    let scrollTimeout;
    track.addEventListener('scroll', () => {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            const slideWidth = track.clientWidth || 1;
            const index = Math.round(track.scrollLeft / slideWidth);
            updateActiveUI(index);
        }, 70);
    });

    // If contact form just submitted or had validation errors, jump to slide 4
    const hasContactFeedback =
        document.querySelector('.toast-banner') !== null ||
        document.querySelector('.field-err') !== null;
    if (hasContactFeedback) {
        goToSlide(3);
    }
}

function initProjectFilters() {
    const buttons = Array.from(document.querySelectorAll('.filter-pill'));
    const cards = Array.from(document.querySelectorAll('.project-card'));
    if (buttons.length === 0 || cards.length === 0) return;

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter || 'ALL';
            buttons.forEach((b) => b.classList.toggle('active', b === btn));

            cards.forEach((card) => {
                const match = filter === 'ALL' || card.dataset.category === filter;
                card.classList.toggle('is-hidden', !match);
            });
        });
    });
}

function initFloatingNuriaLogos() {
    const footer = document.getElementById('nuriaFooter');
    if (!footer) return;

    const badges = Array.from(footer.querySelectorAll('.floating-badge'));
    if (badges.length === 0) return;

    footer.addEventListener('pointermove', (e) => {
        const rect = footer.getBoundingClientRect();
        const normX = (e.clientX - rect.left) / rect.width - 0.5;
        const normY = (e.clientY - rect.top) / rect.height - 0.5;

        badges.forEach((badge) => {
            const depth = Number(badge.dataset.depth || 16);
            const tx = normX * depth;
            const ty = normY * depth;
            badge.style.transform = `translate3d(${tx}px, ${ty}px, 0)`;
        });
    });

    footer.addEventListener('pointerleave', () => {
        badges.forEach((badge) => {
            badge.style.transform = 'translate3d(0, 0, 0)';
        });
    });
}

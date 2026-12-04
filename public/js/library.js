(() => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Sticky Header Blur
    const header = document.querySelector('.lib-header');
    window.addEventListener('scroll', () => {
        header?.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });

    // 2. Mobile Hamburger Menu
    const hamburger = document.getElementById('libHamburger');
    const nav = document.getElementById('libNav');

    hamburger?.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = nav?.classList.toggle('open');
        hamburger.setAttribute('aria-expanded', String(Boolean(isOpen)));
    });

    document.addEventListener('click', (e) => {
        if (nav?.classList.contains('open') && !nav.contains(e.target) && !hamburger?.contains(e.target)) {
            nav.classList.remove('open');
            hamburger?.setAttribute('aria-expanded', 'false');
        }
    });

    // 3. Quick Book Search Drawer
    const searchToggle = document.getElementById('libSearchToggle');
    const searchDrawer = document.getElementById('libSearchDrawer');
    const searchInput = document.getElementById('libQuickSearchInput');

    searchToggle?.addEventListener('click', () => {
        const isOpen = searchDrawer?.classList.toggle('open');
        if (isOpen) searchInput?.focus();
    });

    // 4. Scroll Reveal & Animated Counters
    const revealEls = document.querySelectorAll('.reveal');
    const counterEls = document.querySelectorAll('[data-counter]');

    const animateCounter = (el) => {
        const target = parseInt(el.getAttribute('data-counter') || '0', 10);
        if (isNaN(target) || el.dataset.counted) return;
        el.dataset.counted = '1';
        if (prefersReducedMotion || target === 0) {
            el.textContent = String(target);
            return;
        }
        const duration = 900;
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            el.textContent = String(Math.floor(progress * target));
            if (progress < 1) requestAnimationFrame(step);
            else el.textContent = String(target);
        };
        requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window && !prefersReducedMotion) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach((el) => io.observe(el));

        const counterIo = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterIo.unobserve(entry.target);
                }
            });
        }, { threshold: 0.25 });
        counterEls.forEach((el) => counterIo.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
        counterEls.forEach(animateCounter);
    }

    // 5. Subtle 3D Tilt on Featured Book Cards (Desktop)
    if (!prefersReducedMotion && window.innerWidth > 900) {
        document.querySelectorAll('[data-tilt]').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                card.style.transform = `perspective(700px) rotateY(${x * 8}deg) rotateX(${-y * 8}deg) translateY(-4px)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });

        // Subtle Cursor Glow
        const glow = document.getElementById('libCursorGlow');
        if (glow) {
            document.addEventListener('mousemove', (e) => {
                glow.style.opacity = '1';
                glow.style.left = `${e.clientX}px`;
                glow.style.top = `${e.clientY}px`;
            }, { passive: true });
        }
    }

    // 6. FAQ Accordion
    document.querySelectorAll('.faq-question').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            const isOpen = item?.classList.contains('open');
            document.querySelectorAll('.faq-item.open').forEach((openItem) => {
                openItem.classList.remove('open');
                openItem.querySelector('.faq-question')?.setAttribute('aria-expanded', 'false');
            });
            if (!isOpen && item) {
                item.classList.add('open');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    });

    // 7. Gallery Lightbox
    const lightbox = document.getElementById('libLightbox');
    const lightboxImg = document.getElementById('libLightboxImg');
    const lightboxTitle = document.getElementById('libLightboxTitle');
    const lightboxCaption = document.getElementById('libLightboxCaption');
    const lightboxClose = document.getElementById('libLightboxClose');

    document.querySelectorAll('[data-lightbox-img]').forEach((card) => {
        card.addEventListener('click', () => {
            if (!lightbox || !lightboxImg) return;
            lightboxImg.src = card.getAttribute('data-lightbox-img') || '';
            lightboxImg.alt = card.getAttribute('data-lightbox-title') || '';
            if (lightboxTitle) lightboxTitle.textContent = card.getAttribute('data-lightbox-title') || '';
            if (lightboxCaption) lightboxCaption.textContent = card.getAttribute('data-lightbox-caption') || '';
            lightbox.classList.add('open');
        });
    });

    lightboxClose?.addEventListener('click', () => lightbox?.classList.remove('open'));
    lightbox?.addEventListener('click', (e) => {
        if (e.target === lightbox) lightbox.classList.remove('open');
    });

    // 8. QR Codes (Website, Catalog, Rules, Guide) + PNG & SVG Download
    document.querySelectorAll('[data-qr-canvas]').forEach((canvas) => {
        if (!window.KGPCC14QR) return;
        const url = canvas.getAttribute('data-qr-url') || window.location.href;
        window.KGPCC14QR.renderToCanvas(canvas, url, { size: 150, margin: 2, ecLevel: 'H' });
    });

    document.querySelectorAll('[data-qr-download-png]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-qr-download-png');
            const canvas = document.getElementById(targetId);
            if (!canvas || !window.KGPCC14QR) return;
            const url = canvas.getAttribute('data-qr-url') || window.location.href;
            const hiRes = document.createElement('canvas');
            window.KGPCC14QR.renderToCanvas(hiRes, url, { size: 600, margin: 3, ecLevel: 'H' });
            const link = document.createElement('a');
            link.download = `${targetId}.png`;
            link.href = hiRes.toDataURL('image/png');
            link.click();
        });
    });

    document.querySelectorAll('[data-qr-download-svg]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-qr-download-svg');
            const canvas = document.getElementById(targetId);
            if (!canvas) return;
            const dataUrl = canvas.toDataURL('image/png');
            const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="300" height="300" viewBox="0 0 300 300"><rect width="300" height="300" fill="#ffffff"/><image href="${dataUrl}" x="20" y="20" width="260" height="260"/></svg>`;
            const blob = new Blob([svg], { type: 'image/svg+xml;charset=utf-8' });
            const link = document.createElement('a');
            link.download = `${targetId}.svg`;
            link.href = URL.createObjectURL(blob);
            link.click();
        });
    });
})();

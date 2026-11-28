document.addEventListener('DOMContentLoaded', () => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Menu Mobile (Hamburger)
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
    }

    // 2. Aksesibilitas: Ukuran Teks & Mode Kontras Gelap
    const textBtn = document.getElementById('btn-toggle-text');
    const contrastBtn = document.getElementById('btn-toggle-contrast');

    const syncLabels = () => {
        const isDark = document.body.classList.contains('high-contrast');
        if (textBtn) {
            const isEn = localStorage.getItem('eq_lang') === 'en';
            textBtn.textContent = document.documentElement.classList.contains('text-lg-mode') ? (isEn ? 'A+ On' : 'A+ Aktif') : 'A+';
        }
        if (contrastBtn) {
            const isEn2 = localStorage.getItem('eq_lang') === 'en';
            contrastBtn.textContent = isDark ? (isEn2 ? 'Light Mode' : 'Mode Terang') : (isEn2 ? 'Contrast' : 'Kontras');
        }
        const heroVideo = document.getElementById('hero-video-bg');
        if (heroVideo) {
            if (isDark) heroVideo.pause();
            else heroVideo.play().catch(() => {});
        }
    };

    window.addEventListener('eq:langchange', syncLabels);
    if (localStorage.getItem('eq_lg_text') === '1') document.documentElement.classList.add('text-lg-mode');
    if (localStorage.getItem('eq_contrast') === '1') document.body.classList.add('high-contrast');
    syncLabels();

    textBtn?.addEventListener('click', () => {
        document.documentElement.classList.toggle('text-lg-mode');
        localStorage.setItem('eq_lg_text', document.documentElement.classList.contains('text-lg-mode') ? '1' : '0');
        syncLabels();
    });

    contrastBtn?.addEventListener('click', () => {
        document.body.classList.toggle('high-contrast');
        localStorage.setItem('eq_contrast', document.body.classList.contains('high-contrast') ? '1' : '0');
        syncLabels();
    });

    // 3. Lightbox Modal Halaman Galeri
    const modal = document.getElementById('gallery-modal');
    const modalImg = document.getElementById('gallery-modal-img');
    const modalTitle = document.getElementById('gallery-modal-title');
    const modalCaption = document.getElementById('gallery-modal-caption');
    document.querySelectorAll('[data-gallery-item]').forEach(el => {
        el.addEventListener('click', () => {
            if (!modal) return;
            modalImg.src = el.dataset.src || '';
            modalTitle.textContent = el.dataset.title || '';
            modalCaption.textContent = el.dataset.caption || '';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });
    document.getElementById('gallery-modal-close')?.addEventListener('click', () => {
        modal?.classList.add('hidden');
        modal?.classList.remove('flex');
    });

    // 4. Filter Instan Wisata / UMKM / Budaya di Beranda
    const homeBtns = document.querySelectorAll('[data-home-filter]');
    const homeCards = document.querySelectorAll('[data-home-card]');
    homeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.homeFilter;
            homeBtns.forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');

            homeCards.forEach(card => {
                const show = target === 'semua' || card.dataset.homeCard === target;
                card.classList.toggle('hidden', !show);
            });
        });
    });

    // 5. Landing Board Info Terbaru Slider (Auto-Slide + Tombol + Dots + Swipe iPhone)
    const slider = document.getElementById('landing-slider');
    const track = document.getElementById('landing-slider-track');
    const dots = document.querySelectorAll('.slider-dot');
    const prevBtn = document.getElementById('slider-prev');
    const nextBtn = document.getElementById('slider-next');

    if (slider && track && dots.length > 0) {
        const total = dots.length;
        let current = 0;
        let timer = null;

        const goTo = (index) => {
            current = (index + total) % total;
            track.style.transform = `translateX(-${current * 100}%)`;
            dots.forEach((d, idx) => {
                d.classList.toggle('bg-amber-400', idx === current);
                d.classList.toggle('w-6', idx === current);
                d.classList.toggle('bg-white/50', idx !== current);
                d.classList.toggle('w-2.5', idx !== current);
            });
        };

        const startAuto = () => {
            stopAuto();
            if (total > 1) timer = setInterval(() => goTo(current + 1), 5000);
        };
        const stopAuto = () => { if (timer) clearInterval(timer); };

        prevBtn?.addEventListener('click', () => { goTo(current - 1); startAuto(); });
        nextBtn?.addEventListener('click', () => { goTo(current + 1); startAuto(); });
        dots.forEach(d => d.addEventListener('click', () => { goTo(Number(d.dataset.slideTo || 0)); startAuto(); }));

        slider.addEventListener('mouseenter', stopAuto);
        slider.addEventListener('mouseleave', startAuto);

        let touchStartX = 0;
        slider.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; stopAuto(); }, { passive: true });
        slider.addEventListener('touchend', (e) => {
            const diff = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(diff) > 40) goTo(diff < 0 ? current + 1 : current - 1);
            startAuto();
        }, { passive: true });

        startAuto();
    }

    // 6. Transitions.dev Shared Tooltip pada Navbar Atas
    const ttGroup = document.querySelector('.t-tt-group');
    const ttBubble = document.getElementById('nav-tooltip');
    const ttText = ttBubble?.querySelector('.t-tt-text');
    const ttTriggers = ttGroup ? ttGroup.querySelectorAll('.t-tt-trigger') : [];

    if (ttGroup && ttBubble && ttText && ttTriggers.length > 0) {
        let isShowing = false;
        const positionTooltip = (trigger) => {
            const label = trigger.dataset.tooltip || '';
            if (!label) return;
            ttText.textContent = label;
            const targetWidth = Math.ceil(ttText.getBoundingClientRect().width) + 24;
            const groupRect = ttGroup.getBoundingClientRect();
            const trigRect = trigger.getBoundingClientRect();
            const centerOffset = (trigRect.left - groupRect.left) + (trigRect.width / 2) - (targetWidth / 2);

            if (!isShowing) {
                ttBubble.style.transition = 'none';
                ttBubble.style.setProperty('--tt-x', `${centerOffset}px`);
                ttBubble.style.width = `${targetWidth}px`;
                void ttBubble.offsetWidth;
                ttBubble.style.transition = '';
            } else {
                ttBubble.style.setProperty('--tt-x', `${centerOffset}px`);
                ttBubble.style.width = `${targetWidth}px`;
            }
            ttBubble.dataset.show = 'true';
            ttBubble.setAttribute('aria-hidden', 'false');
            isShowing = true;
        };

        ttTriggers.forEach(t => {
            t.addEventListener('mouseenter', () => positionTooltip(t));
            t.addEventListener('focus', () => positionTooltip(t));
        });
        ttGroup.addEventListener('mouseleave', () => {
            ttBubble.dataset.show = 'false';
            ttBubble.setAttribute('aria-hidden', 'true');
            isShowing = false;
        });
        ttGroup.addEventListener('focusout', (e) => {
            if (!ttGroup.contains(e.relatedTarget)) {
                ttBubble.dataset.show = 'false';
                ttBubble.setAttribute('aria-hidden', 'true');
                isShowing = false;
            }
        });
    }

    // =====================================================
    // 7. STICKY NAVBAR ANIMATION SAAT HALAMAN DIGULIR
    // =====================================================
    const stickyHeader = document.querySelector('body > header');
    if (stickyHeader) {
        const updateHeader = () => {
            stickyHeader.classList.toggle('navbar-scrolled', window.scrollY > 24);
        };
        window.addEventListener('scroll', updateHeader, { passive: true });
        updateHeader();
    }

    // =====================================================
    // 8. SCROLL REVEAL SAAT MENGGULIR HALAMAN
    // =====================================================
    if (!reducedMotion && 'IntersectionObserver' in window) {
        const revealTargets = document.querySelectorAll(
            'main > section:not(:first-of-type), main .t-resize, main article, main .bg-white.rounded-2xl, main .bg-white.rounded-3xl'
        );

        const revealObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                el.classList.add('reveal-active');
                el.classList.remove('reveal-pending');
                obs.unobserve(el);

                setTimeout(() => {
                    el.classList.remove('reveal-active');
                }, 620);
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });

        revealTargets.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top > window.innerHeight * 0.92) {
                el.classList.add('reveal-pending');
                revealObserver.observe(el);
            }
        });
    }

    // =====================================================
    // 9. BUTTON RIPPLE EFFECT SAAT TOMBOL DIKLIK
    // =====================================================
    if (!reducedMotion) {
        document.addEventListener('pointerdown', (e) => {
            const btn = e.target.closest('button, a[class*="bg-"], a.home-filter-btn');
            if (!btn || btn.classList.contains('t-clear-btn') || btn.classList.contains('slider-dot') || btn.id === 'chatbot-toggle') return;

            const style = getComputedStyle(btn);
            if (style.position === 'static') btn.style.position = 'relative';
            if (style.overflow !== 'hidden') btn.style.overflow = 'hidden';

            const rect = btn.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height) * 2;
            const wave = document.createElement('span');
            wave.className = 'ripple-wave';
            if (btn.classList.contains('bg-white') || btn.classList.contains('home-filter-btn')) {
                wave.classList.add('ripple-dark');
            }
            wave.style.width = `${size}px`;
            wave.style.height = `${size}px`;
            wave.style.left = `${e.clientX - rect.left - size / 2}px`;
            wave.style.top = `${e.clientY - rect.top - size / 2}px`;

            btn.appendChild(wave);
            wave.addEventListener('animationend', () => wave.remove());
            setTimeout(() => wave.remove(), 650);
        });
    }

    // =====================================================
    // 10. SKELETON LOADING GAMBAR & SMOOTH PAGE TRANSITION
    // =====================================================
    document.querySelectorAll('main img.object-cover').forEach((img) => {
        if (img.complete && img.naturalWidth > 0) return;
        const parent = img.parentElement;
        if (parent) parent.classList.add('skeleton-shimmer');
        img.style.opacity = '0';
        img.style.transition = 'opacity 320ms ease';

        const finishImg = () => {
            parent?.classList.remove('skeleton-shimmer');
            img.style.opacity = '1';
        };
        img.addEventListener('load', finishImg, { once: true });
        img.addEventListener('error', finishImg, { once: true });
    });

    const mainEl = document.querySelector('main');
    window.addEventListener('pageshow', () => {
        mainEl?.classList.remove('is-leaving');
    });

    if (!reducedMotion && mainEl) {
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href]');
            if (!link || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            if (link.target === '_blank' || link.hasAttribute('download')) return;

            const href = link.getAttribute('href') || '';
            if (!href.startsWith('/') || href.startsWith('//') || href.startsWith('/#')) return;
            if (link.pathname === window.location.pathname && link.search === window.location.search && link.hash) return;

            e.preventDefault();
            mainEl.classList.add('is-leaving');
            setTimeout(() => {
                window.location.href = link.href;
            }, 170);
        });
    }
});
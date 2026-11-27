document.addEventListener('DOMContentLoaded', () => {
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
            textBtn.textContent = document.documentElement.classList.contains('text-lg-mode') ? 'A+ Aktif' : 'A+';
        }
        if (contrastBtn) {
            contrastBtn.textContent = isDark ? 'Mode Terang' : 'Kontras';
        }
        const heroVideo = document.getElementById('hero-video-bg');
        if (heroVideo) {
            if (isDark) heroVideo.pause();
            else heroVideo.play().catch(() => {});
        }
    };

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
            if (total > 1) {
                timer = setInterval(() => goTo(current + 1), 5000);
            }
        };
        const stopAuto = () => {
            if (timer) clearInterval(timer);
        };

        prevBtn?.addEventListener('click', () => { goTo(current - 1); startAuto(); });
        nextBtn?.addEventListener('click', () => { goTo(current + 1); startAuto(); });
        dots.forEach(d => {
            d.addEventListener('click', () => {
                goTo(Number(d.dataset.slideTo || 0));
                startAuto();
            });
        });

        // Pause saat mouse di atas slider
        slider.addEventListener('mouseenter', stopAuto);
        slider.addEventListener('mouseleave', startAuto);

        // Dukungan geser jari (Swipe) di iPhone / HP
        let touchStartX = 0;
        slider.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
            stopAuto();
        }, { passive: true });
        slider.addEventListener('touchend', (e) => {
            const diff = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(diff) > 40) {
                goTo(diff < 0 ? current + 1 : current - 1);
            }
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

        ttTriggers.forEach(trigger => {
            trigger.addEventListener('mouseenter', () => positionTooltip(trigger));
            trigger.addEventListener('focus', () => positionTooltip(trigger));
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
});
document.addEventListener('DOMContentLoaded', () => {
    const rootStyle = getComputedStyle(document.documentElement);
    const readMs = (name, fallback) => {
        const val = parseFloat(rootStyle.getPropertyValue(name));
        return Number.isFinite(val) ? val : fallback;
    };

    const easeOut = (t) => 1 - Math.pow(1 - t, 3);

    const targets = document.querySelectorAll(
        'input[type="text"], input[type="email"], input[type="search"], input[type="tel"], input[type="number"]'
    );

    targets.forEach((input) => {
        if (input.closest('.t-clear') || input.closest('.t-input-wrap') || input.readOnly) return;
        const rect = input.getBoundingClientRect();
        if (rect.width > 0 && rect.width < 110) return; // Lewati input angka sangat kecil di tabel

        const cs = getComputedStyle(input);
        const wrap = document.createElement('div');
        wrap.className = 't-clear';

        // Pindahkan class ukuran, posisi, & border Tailwind dari input ke pembungkus .t-clear
        const transferClasses = [];
        const keepOnInput = [];
        input.classList.forEach((cls) => {
            if (/^(flex-1|w-|min-w-|max-w-|md:w-|sm:w-|sm:col-span-|col-span-|rounded|border|bg-)/.test(cls)) {
                transferClasses.push(cls);
            } else {
                keepOnInput.push(cls);
            }
        });
        wrap.className = ['t-clear', ...transferClasses].join(' ');
        input.className = keepOnInput.join(' ');

        // Sisipkan wrapper menggantikan posisi input
        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(input);

        const mirror = document.createElement('div');
        mirror.className = 't-clear-mirror';
        mirror.setAttribute('aria-hidden', 'true');

        const phText = input.getAttribute('placeholder') || '';
        input.setAttribute('placeholder', '');
        const phEl = document.createElement('div');
        phEl.className = 't-clear-placeholder';
        phEl.setAttribute('aria-hidden', 'true');
        phEl.textContent = phText;

        const glow = document.createElement('div');
        glow.className = 't-clear-glow';
        glow.setAttribute('aria-hidden', 'true');

        const clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.className = 't-clear-btn';
        clearBtn.setAttribute('aria-label', 'Hapus isi kolom');
        clearBtn.innerHTML = '&times;';

        wrap.append(mirror, phEl, glow, clearBtn);

        // Samakan tipografi & padding mirror/placeholder dengan input asli
        const syncGeometry = () => {
            const ic = getComputedStyle(input);
            [mirror, phEl].forEach((el) => {
                el.style.paddingLeft = ic.paddingLeft;
                el.style.paddingRight = '2.25rem';
                el.style.fontSize = ic.fontSize;
                el.style.fontFamily = ic.fontFamily;
                el.style.fontWeight = ic.fontWeight;
                el.style.letterSpacing = ic.letterSpacing;
            });
        };
        syncGeometry();

        const syncState = () => {
            if (wrap.classList.contains('is-clearing')) return;
            wrap.classList.toggle('has-value', input.value.length > 0);
        };
        input.addEventListener('input', syncState);
        syncState();

        // Hitung koordinat setiap kata untuk efek radial-gradient glow streak
        const measureWords = (text) => {
            mirror.innerHTML = '';
            const words = text.split(/(\s+)/);
            const boxes = [];
            const wrapRect = wrap.getBoundingClientRect();

            words.forEach((part) => {
                const span = document.createElement('span');
                span.textContent = part;
                mirror.appendChild(span);
                if (part.trim().length > 0) {
                    const r = span.getBoundingClientRect();
                    boxes.push({
                        cx: r.left - wrapRect.left + r.width / 2,
                        cy: r.top - wrapRect.top + r.height / 2,
                        rx: Math.max(18, r.width * 0.7),
                        ry: Math.max(12, r.height * 0.9),
                    });
                }
            });
            return boxes;
        };

        clearBtn.addEventListener('click', () => {
            if (wrap.classList.contains('is-clearing') || !input.value) return;

            syncGeometry();
            const currentVal = input.value;
            const totalDur = readMs('--clear-dur', 1000);
            const outDur = readMs('--clear-out-dur', 400);
            const inDur = readMs('--clear-in-dur', 400);
            const outFly = readMs('--clear-out-fly', 12);
            const inFly = readMs('--clear-in-fly', 12);
            const maxBlur = readMs('--clear-blur', 2);
            const glowDelay = readMs('--glow-delay', 50);
            const glowPeakAt = readMs('--glow-peak-at', 0.15);
            const glowMaxOp = readMs('--glow-opacity', 0.85);
            const glowSpread = readMs('--glow-spread', 1.5);

            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced) {
                input.value = '';
                syncState();
                input.focus();
                input.dispatchEvent(new Event('input', { bubbles: true }));
                return;
            }

            const wordBoxes = measureWords(currentVal);
            wrap.classList.add('is-clearing');
            wrap.classList.remove('has-value');
            input.value = '';
            input.dispatchEvent(new Event('input', { bubbles: true }));

            const isDark = document.body.classList.contains('high-contrast');
            const glowColor = isDark ? '250, 204, 21' : '16, 185, 129';
            const start = performance.now();

            const tick = (now) => {
                const elapsed = now - start;
                const tTotal = Math.min(1, elapsed / totalDur);

                // 1. Teks lama terbang ke atas & memudar (out)
                const tOut = Math.min(1, elapsed / outDur);
                const eOut = easeOut(tOut);
                mirror.style.transform = `translateY(${-outFly * eOut}px)`;
                mirror.style.opacity = String(1 - eOut);
                mirror.style.filter = `blur(${(maxBlur * eOut).toFixed(2)}px)`;

                // 2. Placeholder baru masuk halus dari bawah (in)
                const inStart = Math.max(0, totalDur - inDur - 150);
                const tIn = Math.max(0, Math.min(1, (elapsed - inStart) / inDur));
                const eIn = easeOut(tIn);
                phEl.style.transform = `translateY(${(inFly * (1 - eIn)).toFixed(2)}px)`;
                phEl.style.opacity = String(eIn);
                phEl.style.filter = `blur(${(maxBlur * (1 - eIn)).toFixed(2)}px)`;

                // 3. Kilau radial-gradient per kata
                const gElapsed = Math.max(0, elapsed - glowDelay);
                const gDur = Math.max(1, totalDur - glowDelay);
                const tg = Math.min(1, gElapsed / gDur);
                let gOp = 0;
                if (tg > 0 && tg < 1) {
                    gOp = tg < glowPeakAt
                        ? (tg / glowPeakAt) * glowMaxOp
                        : ((1 - tg) / (1 - glowPeakAt)) * glowMaxOp;
                }
                const spreadScale = 1 + (glowSpread - 1) * easeOut(tg);
                if (wordBoxes.length > 0 && gOp > 0.01) {
                    glow.style.background = wordBoxes
                        .map((b) => `radial-gradient(${(b.rx * spreadScale).toFixed(1)}px ${(b.ry * spreadScale).toFixed(1)}px at ${b.cx.toFixed(1)}px ${b.cy.toFixed(1)}px, rgba(${glowColor}, 0.45), transparent 72%)`)
                        .join(', ');
                    glow.style.opacity = gOp.toFixed(3);
                } else {
                    glow.style.opacity = '0';
                }

                if (tTotal < 1) {
                    requestAnimationFrame(tick);
                } else {
                    wrap.classList.remove('is-clearing');
                    mirror.innerHTML = '';
                    mirror.style = '';
                    phEl.style = '';
                    glow.style.background = '';
                    glow.style.opacity = '0';
                    syncGeometry();
                    syncState();
                    input.focus();
                }
            };

            requestAnimationFrame(tick);
        });
    });
});
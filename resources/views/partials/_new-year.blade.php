@if (!request()->routeIs('admin.*') && !request()->is('admin', 'admin/*') && \App\Models\SiteSetting::getBool('new_year_theme'))
    @php
        $celebrationYear = now()->month >= 10 ? now()->year + 1 : now()->year;
    @endphp

    <style>
        /* ══════════════ HAPPY NEW YEAR THEME (MINIMAL & CLEAN — PRESERVES ORIGINAL CTC COLORS) ══════════════ */
        .ctc-ny-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 1px 9px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(254, 240, 138, 0.65);
            color: #fef9c3;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.03em;
            line-height: 1.5;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.18s ease, transform 0.18s ease;
        }

        .ctc-ny-badge:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-0.5px);
        }

        .ctc-ny-badge:active {
            transform: scale(0.96);
        }

        .ctc-ny-canvas {
            pointer-events: none;
            position: fixed;
            inset: 0;
            z-index: 40;
            width: 100%;
            height: 100%;
        }
    </style>

    <!-- Full-Screen Bright Fireworks & Confetti Canvas -->
    <canvas id="new-year-canvas" aria-hidden="true" class="ctc-ny-canvas"></canvas>

    <script>
        (() => {
            const celebrationYear = {{ (int) $celebrationYear }};

            // 1) Subtle "Happy New Year" greeting pill inside the existing top announcement bar across all pages
            const topBarRow = document.querySelector('.ctc-top-bar > div');
            let badgeBtn = document.getElementById('ctc-ny-badge');

            if (topBarRow && !badgeBtn) {
                badgeBtn = document.createElement('button');
                badgeBtn.type = 'button';
                badgeBtn.id = 'ctc-ny-badge';
                badgeBtn.className = 'ctc-ny-badge';
                badgeBtn.title = `Happy New Year ${celebrationYear}! Click to launch fireworks`;
                badgeBtn.setAttribute('aria-label', `Happy New Year ${celebrationYear}! Click to launch fireworks`);
                badgeBtn.innerHTML = `
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="color:#fde047;flex-shrink:0;">
                        <path d="M12 2l2.1 6.4L20.5 10.5l-6.4 2.1L12 19l-2.1-6.4-6.4-2.1 6.4-2.1L12 2Z" />
                    </svg>
                    <span>Happy New Year ${celebrationYear}</span>
                `;
                topBarRow.prepend(badgeBtn);
            }

            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (prefersReducedMotion) {
                return;
            }

            // 2) Full-Screen Bright Fireworks & Confetti Engine
            const canvas = document.getElementById('new-year-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let width = canvas.width = window.innerWidth;
            let height = canvas.height = window.innerHeight;

            window.addEventListener('resize', () => {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            });

            function isDarkMode() {
                return document.documentElement.classList.contains('dark');
            }

            const lightPalettes = [
                ['#f59e0b', '#d97706', '#fbbf24'], // Bright Amber-Gold
                ['#e11d48', '#f43f5e', '#f59e0b'], // Ruby Rose & Gold
                ['#0284c7', '#0ea5e9', '#f59e0b'], // Vivid Sky & Gold
                ['#059669', '#10b981', '#eab308'], // Emerald & Gold
                ['#7c3aed', '#a855f7', '#ec4899'], // Festive Violet & Pink
            ];

            const darkPalettes = [
                ['#fde047', '#facc15', '#ffffff'], // Radiant Gold & Pearl
                ['#fb7185', '#f43f5e', '#fef08a'], // Coral Rose & Champagne
                ['#38bdf8', '#7dd3fc', '#fde047'], // Sky Sparkle & Gold
                ['#34d399', '#6ee7b7', '#fef9c3'], // Mint Emerald & Gold
                ['#c084fc', '#f472b6', '#ffffff'], // Lavender, Pink & White
            ];

            const lightConfettiColors = ['#f59e0b', '#e11d48', '#0ea5e9', '#10b981', '#8b5cf6', '#f97316'];
            const darkConfettiColors = ['#facc15', '#fb7185', '#38bdf8', '#34d399', '#c084fc', '#ffffff'];

            const confettiCount = Math.min(34, Math.max(16, Math.floor(width / 44)));
            const confetti = Array.from({ length: confettiCount }, (_, idx) => ({
                x: Math.random() * width,
                y: Math.random() * height,
                w: 5 + Math.random() * 4.5,
                h: 2.5 + Math.random() * 2.5,
                vy: 24 + Math.random() * 28,
                vx: (Math.random() - 0.5) * 18,
                wobble: Math.random() * Math.PI * 2,
                wobbleSpeed: 1.4 + Math.random() * 1.6,
                flip: Math.random() * Math.PI * 2,
                flipSpeed: 3 + Math.random() * 3,
                rot: Math.random() * Math.PI * 2,
                rotSpeed: (Math.random() - 0.5) * 2.8,
                colorIdx: idx % 6,
                alpha: 0.45 + Math.random() * 0.35,
            }));

            const rockets = [];
            const sparks = [];
            const halos = [];

            function spawnFirework(x, y, scale = 1) {
                const palettes = isDarkMode() ? darkPalettes : lightPalettes;
                const palette = palettes[Math.floor(Math.random() * palettes.length)];

                halos.push({
                    x,
                    y,
                    r: 6 * scale,
                    maxR: 64 * scale,
                    life: 1.0,
                    color: palette[0],
                });

                const count = Math.round(38 * scale);
                for (let i = 0; i < count; i++) {
                    const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.16;
                    const speed = (65 + Math.random() * 130) * scale;
                    sparks.push({
                        x,
                        y,
                        px: x,
                        py: y,
                        vx: Math.cos(angle) * speed,
                        vy: Math.sin(angle) * speed,
                        drag: 0.972,
                        gravity: 96,
                        life: 1.0,
                        decay: 0.64 + Math.random() * 0.34,
                        size: 1.9,
                        color: palette[i % palette.length],
                    });
                }
            }

            function launchRocket(targetX, targetY, scale = 1) {
                const startX = targetX + (Math.random() - 0.5) * 60;
                rockets.push({
                    x: startX,
                    y: height + 10,
                    px: startX,
                    py: height + 10,
                    vx: (targetX - startX) * 0.62,
                    vy: -(400 + Math.random() * 120),
                    targetY,
                    scale,
                });
            }

            function launchSalvo() {
                [0.24, 0.5, 0.76].forEach((xr, idx) => {
                    setTimeout(() => {
                        launchRocket(width * xr, height * (0.18 + (idx % 2) * 0.08), 1.05);
                    }, idx * 140);
                });
            }

            badgeBtn?.addEventListener('click', launchSalvo);

            // Welcome firework shortly after load
            setTimeout(() => {
                if (!document.hidden && width >= 480) {
                    launchRocket(width * 0.78, height * 0.22, 0.95);
                }
            }, 450);

            let nextAutoAt = performance.now() + 3200;
            let lastTime = performance.now();

            function frame(now) {
                if (document.hidden) {
                    lastTime = now;
                    requestAnimationFrame(frame);
                    return;
                }

                const dt = Math.min(0.05, (now - lastTime) / 1000);
                lastTime = now;

                ctx.clearRect(0, 0, width, height);

                const dark = isDarkMode();
                const confettiColors = dark ? darkConfettiColors : lightConfettiColors;

                if (now >= nextAutoAt && sparks.length < 180) {
                    nextAutoAt = now + 2800 + Math.random() * 2400;
                    launchRocket(width * (0.14 + Math.random() * 0.72), height * (0.14 + Math.random() * 0.24), 0.92);
                }

                // Confetti Ribbons
                for (const c of confetti) {
                    c.wobble += c.wobbleSpeed * dt;
                    c.flip += c.flipSpeed * dt;
                    c.rot += c.rotSpeed * dt;
                    c.x += (c.vx + Math.sin(c.wobble) * 14) * dt;
                    c.y += c.vy * dt;

                    if (c.y > height + 16) {
                        c.y = -16;
                        c.x = Math.random() * width;
                    }
                    if (c.x > width + 16) c.x = -16;
                    if (c.x < -16) c.x = width + 16;

                    ctx.save();
                    ctx.translate(c.x, c.y);
                    ctx.rotate(c.rot);
                    ctx.scale(1, Math.cos(c.flip));
                    ctx.globalAlpha = dark ? c.alpha : Math.min(0.75, c.alpha * 1.15);
                    ctx.fillStyle = confettiColors[c.colorIdx];
                    ctx.fillRect(-c.w / 2, -c.h / 2, c.w, c.h);
                    ctx.restore();
                }

                // Soft Firework Halos
                for (let i = halos.length - 1; i >= 0; i--) {
                    const h = halos[i];
                    h.r += (h.maxR - h.r) * 7 * dt;
                    h.life -= 2.4 * dt;
                    if (h.life <= 0) {
                        halos.splice(i, 1);
                        continue;
                    }
                    ctx.save();
                    ctx.globalAlpha = h.life * (dark ? 0.24 : 0.16);
                    ctx.fillStyle = h.color;
                    ctx.beginPath();
                    ctx.arc(h.x, h.y, h.r, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                }

                // Ascending Firework Shells
                for (let i = rockets.length - 1; i >= 0; i--) {
                    const r = rockets[i];
                    r.px = r.x;
                    r.py = r.y;
                    r.x += r.vx * dt;
                    r.y += r.vy * dt;

                    ctx.save();
                    ctx.strokeStyle = dark ? 'rgba(254, 240, 138, 0.9)' : 'rgba(217, 119, 6, 0.85)';
                    ctx.lineWidth = 2;
                    ctx.lineCap = 'round';
                    ctx.beginPath();
                    ctx.moveTo(r.px, r.py + 12);
                    ctx.lineTo(r.x, r.y);
                    ctx.stroke();
                    ctx.restore();

                    if (r.y <= r.targetY) {
                        spawnFirework(r.x, r.y, r.scale);
                        rockets.splice(i, 1);
                    }
                }

                // Bright Firework Sparks
                for (let i = sparks.length - 1; i >= 0; i--) {
                    const s = sparks[i];
                    s.px = s.x;
                    s.py = s.y;
                    s.vx *= s.drag;
                    s.vy = s.vy * s.drag + s.gravity * dt;
                    s.x += s.vx * dt;
                    s.y += s.vy * dt;
                    s.life -= s.decay * dt;

                    if (s.life <= 0) {
                        sparks.splice(i, 1);
                        continue;
                    }

                    ctx.save();
                    ctx.globalAlpha = Math.max(0, s.life * 0.92);
                    ctx.strokeStyle = s.color;
                    ctx.lineWidth = s.size * Math.max(0.45, s.life);
                    ctx.lineCap = 'round';
                    ctx.beginPath();
                    ctx.moveTo(s.px, s.py);
                    ctx.lineTo(s.x, s.y);
                    ctx.stroke();
                    ctx.restore();
                }

                requestAnimationFrame(frame);
            }

            requestAnimationFrame(frame);
        })();
    </script>
@endif

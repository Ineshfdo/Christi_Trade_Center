@if (!($minimalHeader ?? false) && \App\Models\SiteSetting::getBool('christmas_snowflakes'))
    <canvas id="christmas-snowflakes-canvas" aria-hidden="true"
        class="pointer-events-none fixed inset-0 z-40 w-full h-full"></canvas>

    <script>
        (() => {
            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }
            const canvas = document.getElementById('christmas-snowflakes-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let width = canvas.width = window.innerWidth;
            let height = canvas.height = window.innerHeight;

            const count = Math.min(140, Math.max(60, Math.floor(width / 12)));
            const flakes = Array.from({ length: count }, () => {
                const depth = Math.random(); // 0 (far/tiny/slow) -> 1 (near/slightly larger/faster)
                return {
                    x: Math.random() * width,
                    y: Math.random() * height,
                    r: 1.0 + depth * 1.8, // small, realistic 1px - 2.8px snow particles
                    vy: 24 + depth * 38,
                    vx: (Math.random() - 0.5) * 12,
                    wobble: Math.random() * Math.PI * 2,
                    wobbleSpeed: 0.6 + Math.random() * 0.8,
                    wobbleAmp: 6 + depth * 10,
                    opacity: 0.35 + depth * 0.55,
                };
            });

            window.addEventListener('resize', () => {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            });

            function drawSnowDot(x, y, r, alpha) {
                const grad = ctx.createRadialGradient(x, y, 0, x, y, r * 1.25);
                grad.addColorStop(0, `rgba(255, 255, 255, ${alpha})`);
                grad.addColorStop(0.65, `rgba(255, 255, 255, ${alpha * 0.8})`);
                grad.addColorStop(0.85, `rgba(148, 163, 184, ${alpha * 0.28})`);
                grad.addColorStop(1, 'rgba(255, 255, 255, 0)');

                ctx.beginPath();
                ctx.arc(x, y, r * 1.25, 0, Math.PI * 2);
                ctx.fillStyle = grad;
                ctx.fill();
            }

            let lastTime = performance.now();

            function draw(now) {
                const dt = Math.min(0.05, (now - lastTime) / 1000);
                lastTime = now;

                ctx.clearRect(0, 0, width, height);

                for (const f of flakes) {
                    f.wobble += f.wobbleSpeed * dt;
                    f.x += (f.vx + Math.sin(f.wobble) * f.wobbleAmp) * dt;
                    f.y += f.vy * dt;

                    if (f.y > height + 16) {
                        f.y = -16;
                        f.x = Math.random() * width;
                    }
                    if (f.x > width + 16) f.x = -16;
                    if (f.x < -16) f.x = width + 16;

                    drawSnowDot(f.x, f.y, f.r, f.opacity);
                }

                requestAnimationFrame(draw);
            }
            requestAnimationFrame(draw);
        })();
    </script>
@endif

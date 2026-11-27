document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('hero-motion-bg');
    if (!canvas) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const gl = canvas.getContext('webgl', { alpha: false, antialias: false, powerPreference: 'low-power' });

    const resize = () => {
        const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
        const w = Math.max(1, Math.floor(canvas.clientWidth * dpr));
        const h = Math.max(1, Math.floor(canvas.clientHeight * dpr));
        if (canvas.width !== w || canvas.height !== h) {
            canvas.width = w;
            canvas.height = h;
        }
    };

    // Jika WebGL tersedia: jalankan Shader Gradasi Fluid + Film Grain (persis gaya MotionPage)
    if (gl) {
        const vsSrc = `
            attribute vec2 a_pos;
            void main() {
                gl_Position = vec4(a_pos, 0.0, 1.0);
            }
        `;

        const fsSrc = `
            #ifdef GL_FRAGMENT_PRECISION_HIGH
            precision highp float;
            #else
            precision mediump float;
            #endif

            uniform vec2 u_res;
            uniform float u_time;

            vec2 hash2(vec2 p) {
                p = vec2(dot(p, vec2(127.1, 311.7)), dot(p, vec2(269.5, 183.3)));
                return -1.0 + 2.0 * fract(sin(p) * 43758.5453123);
            }

            float gnoise(vec2 p) {
                vec2 i = floor(p);
                vec2 f = fract(p);
                vec2 u = f * f * (3.0 - 2.0 * f);
                return mix(
                    mix(dot(hash2(i + vec2(0.0, 0.0)), f - vec2(0.0, 0.0)),
                        dot(hash2(i + vec2(1.0, 0.0)), f - vec2(1.0, 0.0)), u.x),
                    mix(dot(hash2(i + vec2(0.0, 1.0)), f - vec2(0.0, 1.0)),
                        dot(hash2(i + vec2(1.0, 1.0)), f - vec2(1.0, 1.0)), u.x),
                    u.y
                );
            }

            float fbm(vec2 p) {
                float v = 0.0;
                float a = 0.52;
                mat2 rot = mat2(0.80, 0.60, -0.60, 0.80);
                for (int i = 0; i < 3; i++) {
                    v += a * gnoise(p);
                    p = rot * p * 1.9 + vec2(1.7, 9.2);
                    a *= 0.5;
                }
                return v;
            }

            float grain(vec2 uv, float t) {
                return fract(sin(dot(uv, vec2(12.9898, 78.233)) + t * 3.17) * 43758.5453) - 0.5;
            }

            void main() {
                vec2 uv = (gl_FragCoord.xy - 0.5 * u_res) / min(u_res.x, u_res.y);
                float t = u_time * 0.22;

                // Putaran halus membentuk pusaran ombak warna
                float ang = 0.35 * sin(t * 0.45);
                mat2 swirl = mat2(cos(ang), -sin(ang), sin(ang), cos(ang));
                vec2 p = swirl * uv * 1.05;

                vec2 q = vec2(
                    fbm(p + vec2(0.0, t * 0.45)),
                    fbm(p + vec2(4.3, -t * 0.38))
                );
                vec2 r = vec2(
                    fbm(p + 1.85 * q + vec2(1.9, 6.4) + t * 0.28),
                    fbm(p + 1.85 * q + vec2(7.1, 2.3) - t * 0.25)
                );

                float f = clamp(0.5 + 0.65 * fbm(p + 1.75 * r), 0.0, 1.0);
                float w1 = clamp(0.5 + 0.7 * q.x, 0.0, 1.0);
                float w2 = clamp(0.5 + 0.7 * r.y, 0.0, 1.0);

                // Palet persis referensi MotionPage: Ungu Gelap, Biru Indigo, Koral Pink, & Mint Aqua
                vec3 colDeep   = vec3(0.09, 0.07, 0.20);
                vec3 colIndigo = vec3(0.28, 0.26, 0.72);
                vec3 colCoral  = vec3(0.92, 0.44, 0.50);
                vec3 colMint   = vec3(0.16, 0.84, 0.68);

                vec3 col = mix(colDeep, colIndigo, smoothstep(0.15, 0.65, f));
                col = mix(col, colCoral, smoothstep(0.35, 0.82, w1) * 0.85);
                col = mix(col, colMint,  smoothstep(0.38, 0.88, w2) * 0.92);

                // Tekstur grain halus seperti video MotionPage
                col += grain(gl_FragCoord.xy, fract(u_time)) * 0.048;

                gl_FragColor = vec4(clamp(col, 0.0, 1.0), 1.0);
            }
        `;

        const compile = (type, src) => {
            const s = gl.createShader(type);
            gl.shaderSource(s, src);
            gl.compileShader(s);
            return s;
        };

        const prog = gl.createProgram();
        gl.attachShader(prog, compile(gl.VERTEX_SHADER, vsSrc));
        gl.attachShader(prog, compile(gl.FRAGMENT_SHADER, fsSrc));
        gl.linkProgram(prog);

        if (gl.getProgramParameter(prog, gl.LINK_STATUS)) {
            gl.useProgram(prog);
            const buf = gl.createBuffer();
            gl.bindBuffer(gl.ARRAY_BUFFER, buf);
            gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 1, -1, -1, 1, -1, 1, 1, -1, 1, 1]), gl.STATIC_DRAW);

            const posLoc = gl.getAttribLocation(prog, 'a_pos');
            gl.enableVertexAttribArray(posLoc);
            gl.vertexAttribPointer(posLoc, 2, gl.FLOAT, false, 0, 0);

            const resLoc = gl.getUniformLocation(prog, 'u_res');
            const timeLoc = gl.getUniformLocation(prog, 'u_time');

            let isVisible = true;
            const io = new IntersectionObserver((entries) => {
                isVisible = entries[0]?.isIntersecting ?? true;
            });
            io.observe(canvas);

            const start = performance.now();
            const render = (now) => {
                if (!document.hidden && isVisible) {
                    resize();
                    gl.viewport(0, 0, canvas.width, canvas.height);
                    gl.uniform2f(resLoc, canvas.width, canvas.height);
                    gl.uniform1f(timeLoc, ((now - start) / 1000) % 600);
                    gl.drawArrays(gl.TRIANGLES, 0, 6);
                }
                if (!prefersReduced) {
                    requestAnimationFrame(render);
                }
            };
            requestAnimationFrame(render);
            return;
        }
    }

    // Fallback Canvas 2D jika browser tidak mendukung WebGL
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    const drawFallback = (now) => {
        resize();
        const w = canvas.width;
        const h = canvas.height;
        const t = now * 0.0005;
        ctx.fillStyle = '#181336';
        ctx.fillRect(0, 0, w, h);

        const blobs = [
            { x: 0.75 + 0.15 * Math.cos(t), y: 0.25 + 0.15 * Math.sin(t), r: 0.65, c: 'rgba(45, 212, 191, 0.75)' },
            { x: 0.25 + 0.15 * Math.sin(t * 0.8), y: 0.65 + 0.15 * Math.cos(t), r: 0.6, c: 'rgba(232, 111, 124, 0.7)' },
            { x: 0.5, y: 0.5, r: 0.7, c: 'rgba(75, 69, 198, 0.55)' },
        ];
        blobs.forEach((b) => {
            const g = ctx.createRadialGradient(b.x * w, b.y * h, 0, b.x * w, b.y * h, b.r * Math.max(w, h));
            g.addColorStop(0, b.c);
            g.addColorStop(1, 'transparent');
            ctx.fillStyle = g;
            ctx.fillRect(0, 0, w, h);
        });
        if (!prefersReduced) requestAnimationFrame(drawFallback);
    };
    requestAnimationFrame(drawFallback);
});
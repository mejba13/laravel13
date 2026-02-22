<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=caveat:700&display=swap" rel="stylesheet" />

        <style>
            *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

            :root {
                --navy-deep: #0b0e2a;
                --navy-mid: #141852;
                --purple-nebula: #3d1a6e;
                --magenta-glow: #8b2f6e;
                --coral-warm: #e8713a;
                --orange-brand: #e8713a;
                --orange-light: #f0945a;
                --white-soft: #f0eef6;
                --white-pure: #ffffff;
                --glass-bg: rgba(255, 255, 255, 0.06);
                --glass-border: rgba(255, 255, 255, 0.1);
                --glass-hover: rgba(255, 255, 255, 0.12);
            }

            html, body {
                height: 100%;
                font-family: 'Outfit', sans-serif;
                background: var(--navy-deep);
                color: var(--white-soft);
                overflow-x: hidden;
            }

            /* ========== COSMIC BACKGROUND ========== */
            .cosmic-bg {
                position: fixed;
                inset: 0;
                z-index: 0;
                background:
                    radial-gradient(ellipse 120% 80% at 20% 80%, rgba(139, 47, 110, 0.4) 0%, transparent 60%),
                    radial-gradient(ellipse 100% 70% at 80% 20%, rgba(61, 26, 110, 0.5) 0%, transparent 55%),
                    radial-gradient(ellipse 80% 60% at 50% 50%, rgba(20, 24, 82, 0.8) 0%, transparent 70%),
                    radial-gradient(ellipse 140% 90% at 70% 90%, rgba(139, 47, 110, 0.3) 0%, transparent 50%),
                    linear-gradient(180deg, #0b0e2a 0%, #141852 40%, #1a1060 70%, #0b0e2a 100%);
            }

            /* Nebula cloud layers */
            .nebula-layer {
                position: fixed;
                inset: 0;
                z-index: 1;
                opacity: 0.5;
                background:
                    radial-gradient(circle 600px at 15% 75%, rgba(180, 60, 120, 0.25) 0%, transparent 70%),
                    radial-gradient(circle 500px at 85% 15%, rgba(80, 40, 140, 0.3) 0%, transparent 65%),
                    radial-gradient(circle 400px at 50% 60%, rgba(100, 30, 100, 0.15) 0%, transparent 60%);
                animation: nebulaShift 20s ease-in-out infinite alternate;
            }

            @keyframes nebulaShift {
                0% { transform: scale(1) translate(0, 0); opacity: 0.5; }
                100% { transform: scale(1.05) translate(-10px, 5px); opacity: 0.6; }
            }

            /* ========== STARS ========== */
            .stars-canvas {
                position: fixed;
                inset: 0;
                z-index: 2;
                pointer-events: none;
            }

            /* ========== PAGE LAYOUT ========== */
            .page-wrapper {
                position: relative;
                z-index: 10;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            /* ========== HEADER / NAV ========== */
            .top-nav {
                display: flex;
                justify-content: flex-end;
                align-items: center;
                padding: 1.5rem 2.5rem;
                gap: 1rem;
            }

            .nav-link {
                display: inline-block;
                padding: 0.5rem 1.5rem;
                font-size: 0.875rem;
                font-weight: 500;
                letter-spacing: 0.03em;
                color: rgba(240, 238, 246, 0.7);
                border: 1px solid transparent;
                border-radius: 6px;
                text-decoration: none;
                transition: all 0.3s ease;
                backdrop-filter: blur(4px);
            }

            .nav-link:hover {
                color: var(--white-pure);
                border-color: var(--glass-border);
                background: var(--glass-bg);
            }

            .nav-link--outlined {
                border-color: var(--glass-border);
                background: var(--glass-bg);
                color: var(--white-soft);
            }

            .nav-link--outlined:hover {
                border-color: rgba(255, 255, 255, 0.25);
                background: var(--glass-hover);
            }

            /* ========== HERO ========== */
            .hero {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 2rem;
                text-align: center;
            }

            .hero-brand {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 1rem;
                margin-bottom: 2rem;
                animation: heroFadeUp 1s ease-out both;
            }

            .hero-brand__laravel {
                font-size: clamp(3.5rem, 8vw, 6.5rem);
                font-weight: 700;
                letter-spacing: -0.02em;
                color: var(--orange-brand);
                text-shadow:
                    0 0 60px rgba(232, 113, 58, 0.3),
                    0 0 120px rgba(232, 113, 58, 0.1);
                line-height: 1;
            }

            .hero-brand__version {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: clamp(1.8rem, 4vw, 3rem);
                font-weight: 700;
                color: var(--white-pure);
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.15);
                border-radius: 14px;
                padding: 0.3em 0.6em;
                line-height: 1;
                box-shadow:
                    0 4px 24px rgba(0, 0, 0, 0.2),
                    inset 0 1px 0 rgba(255, 255, 255, 0.1);
            }

            .hero-tagline {
                font-size: clamp(1rem, 2vw, 1.25rem);
                font-weight: 300;
                color: rgba(240, 238, 246, 0.6);
                max-width: 500px;
                line-height: 1.7;
                margin-bottom: 3rem;
                animation: heroFadeUp 1s ease-out 0.2s both;
            }

            .hero-tagline em {
                font-style: normal;
                color: var(--orange-light);
                font-weight: 400;
            }

            @keyframes heroFadeUp {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }

            /* ========== RESOURCE CARDS ========== */
            .resources-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 1rem;
                max-width: 800px;
                width: 100%;
                margin-bottom: 2.5rem;
                animation: heroFadeUp 1s ease-out 0.4s both;
            }

            .resource-card {
                position: relative;
                display: flex;
                flex-direction: column;
                gap: 0.6rem;
                padding: 1.5rem;
                background: var(--glass-bg);
                border: 1px solid var(--glass-border);
                border-radius: 16px;
                backdrop-filter: blur(16px);
                text-decoration: none;
                color: var(--white-soft);
                transition: all 0.35s ease;
                overflow: hidden;
            }

            .resource-card::before {
                content: '';
                position: absolute;
                inset: 0;
                border-radius: 16px;
                background: linear-gradient(135deg, rgba(232, 113, 58, 0.08) 0%, transparent 60%);
                opacity: 0;
                transition: opacity 0.35s ease;
            }

            .resource-card:hover {
                border-color: rgba(232, 113, 58, 0.3);
                transform: translateY(-4px);
                box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3), 0 0 30px rgba(232, 113, 58, 0.08);
            }

            .resource-card:hover::before {
                opacity: 1;
            }

            .resource-card__icon {
                width: 40px;
                height: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 10px;
                background: rgba(232, 113, 58, 0.12);
                color: var(--orange-brand);
                flex-shrink: 0;
            }

            .resource-card__title {
                font-size: 1rem;
                font-weight: 600;
                position: relative;
                z-index: 1;
            }

            .resource-card__desc {
                font-size: 0.85rem;
                font-weight: 300;
                color: rgba(240, 238, 246, 0.5);
                line-height: 1.5;
                position: relative;
                z-index: 1;
            }

            .resource-card__arrow {
                position: absolute;
                top: 1.25rem;
                right: 1.25rem;
                color: rgba(240, 238, 246, 0.2);
                transition: all 0.35s ease;
            }

            .resource-card:hover .resource-card__arrow {
                color: var(--orange-brand);
                transform: translate(2px, -2px);
            }

            /* ========== CTA BUTTONS ========== */
            .cta-group {
                display: flex;
                gap: 1rem;
                flex-wrap: wrap;
                justify-content: center;
                animation: heroFadeUp 1s ease-out 0.6s both;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.75rem 2rem;
                font-family: 'Outfit', sans-serif;
                font-size: 0.9rem;
                font-weight: 500;
                letter-spacing: 0.03em;
                border-radius: 10px;
                text-decoration: none;
                transition: all 0.3s ease;
                cursor: pointer;
                border: none;
            }

            .btn--primary {
                background: linear-gradient(135deg, var(--orange-brand) 0%, #d45a20 100%);
                color: var(--white-pure);
                box-shadow: 0 4px 20px rgba(232, 113, 58, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.15);
            }

            .btn--primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 30px rgba(232, 113, 58, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.15);
            }

            .btn--ghost {
                background: var(--glass-bg);
                color: var(--white-soft);
                border: 1px solid var(--glass-border);
                backdrop-filter: blur(8px);
            }

            .btn--ghost:hover {
                background: var(--glass-hover);
                border-color: rgba(255, 255, 255, 0.2);
                transform: translateY(-2px);
            }

            /* ========== FOOTER ========== */
            .footer {
                text-align: center;
                padding: 2rem;
                animation: heroFadeUp 1s ease-out 0.8s both;
            }

            .footer__text {
                font-size: 0.8rem;
                font-weight: 300;
                color: rgba(240, 238, 246, 0.25);
                letter-spacing: 0.05em;
            }

            .footer__text span {
                color: var(--orange-brand);
                font-weight: 400;
            }

            .footer__version {
                font-family: 'Caveat', cursive;
                font-size: 0.9rem;
                color: rgba(240, 238, 246, 0.15);
                margin-top: 0.3rem;
            }

            /* ========== SHOOTING STAR ========== */
            .shooting-star {
                position: fixed;
                z-index: 3;
                width: 100px;
                height: 1px;
                background: linear-gradient(90deg, rgba(255,255,255,0.8), transparent);
                opacity: 0;
                pointer-events: none;
            }

            .shooting-star--1 {
                top: 15%;
                left: -100px;
                transform: rotate(-15deg);
                animation: shoot 6s ease-in 2s infinite;
            }

            .shooting-star--2 {
                top: 40%;
                left: -100px;
                transform: rotate(-8deg);
                animation: shoot 8s ease-in 5s infinite;
            }

            .shooting-star--3 {
                top: 65%;
                left: -100px;
                transform: rotate(-20deg);
                animation: shoot 7s ease-in 9s infinite;
            }

            @keyframes shoot {
                0% { left: -100px; opacity: 0; }
                2% { opacity: 1; }
                15% { left: 110%; opacity: 0; }
                100% { left: 110%; opacity: 0; }
            }

            /* ========== FLOATING ORB ========== */
            .orb {
                position: fixed;
                border-radius: 50%;
                pointer-events: none;
                filter: blur(80px);
                z-index: 1;
            }

            .orb--1 {
                width: 400px;
                height: 400px;
                background: rgba(139, 47, 110, 0.2);
                top: -100px;
                right: -100px;
                animation: orbFloat 15s ease-in-out infinite alternate;
            }

            .orb--2 {
                width: 300px;
                height: 300px;
                background: rgba(61, 26, 110, 0.25);
                bottom: -80px;
                left: -80px;
                animation: orbFloat 18s ease-in-out 3s infinite alternate;
            }

            .orb--3 {
                width: 200px;
                height: 200px;
                background: rgba(232, 113, 58, 0.08);
                top: 40%;
                left: 60%;
                animation: orbFloat 12s ease-in-out 6s infinite alternate;
            }

            @keyframes orbFloat {
                0% { transform: translate(0, 0) scale(1); }
                100% { transform: translate(30px, -20px) scale(1.1); }
            }

            /* ========== RESPONSIVE ========== */
            @media (max-width: 640px) {
                .top-nav { padding: 1rem 1.25rem; }
                .hero { padding: 1.5rem; }
                .hero-brand { gap: 0.6rem; }
                .resources-grid { grid-template-columns: 1fr; padding: 0 0.5rem; }
                .cta-group { flex-direction: column; align-items: center; }
                .btn { width: 100%; max-width: 280px; justify-content: center; }
            }
        </style>
    </head>
    <body>
        <!-- Cosmic Background -->
        <div class="cosmic-bg"></div>
        <div class="nebula-layer"></div>

        <!-- Floating Orbs -->
        <div class="orb orb--1"></div>
        <div class="orb orb--2"></div>
        <div class="orb orb--3"></div>

        <!-- Shooting Stars -->
        <div class="shooting-star shooting-star--1"></div>
        <div class="shooting-star shooting-star--2"></div>
        <div class="shooting-star shooting-star--3"></div>

        <!-- Stars Canvas -->
        <canvas class="stars-canvas" id="starsCanvas"></canvas>

        <!-- Page Content -->
        <div class="page-wrapper">

            <!-- Navigation -->
            @if (Route::has('login'))
                <header class="top-nav">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="nav-link nav-link--outlined">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="nav-link nav-link--outlined">Register</a>
                        @endif
                    @endauth
                </header>
            @endif

            <!-- Hero Section -->
            <main class="hero">
                <div class="hero-brand">
                    <span class="hero-brand__laravel">Laravel</span>
                    <span class="hero-brand__version">13</span>
                </div>

                <p class="hero-tagline">
                    The PHP framework for <em>artisans</em>. Build something extraordinary with an incredibly rich ecosystem.
                </p>

                <!-- Resource Cards -->
                <div class="resources-grid">
                    <a href="https://laravel.com/docs" target="_blank" class="resource-card">
                        <svg class="resource-card__arrow" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M4 12L12 4M12 4H5M12 4V11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div class="resource-card__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                            </svg>
                        </div>
                        <span class="resource-card__title">Documentation</span>
                        <span class="resource-card__desc">Comprehensive guides and API references to master every feature.</span>
                    </a>

                    <a href="https://laracasts.com" target="_blank" class="resource-card">
                        <svg class="resource-card__arrow" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M4 12L12 4M12 4H5M12 4V11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div class="resource-card__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="5 3 19 12 5 21 5 3"/>
                            </svg>
                        </div>
                        <span class="resource-card__title">Laracasts</span>
                        <span class="resource-card__desc">Thousands of video tutorials covering Laravel, testing, and more.</span>
                    </a>

                    <a href="https://laravel-news.com" target="_blank" class="resource-card">
                        <svg class="resource-card__arrow" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M4 12L12 4M12 4H5M12 4V11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div class="resource-card__icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                            </svg>
                        </div>
                        <span class="resource-card__title">Laravel News</span>
                        <span class="resource-card__desc">Stay up to date with the latest news, packages, and tutorials.</span>
                    </a>
                </div>

                <!-- CTA Buttons -->
                <div class="cta-group">
                    <a href="https://cloud.laravel.com" target="_blank" class="btn btn--primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/>
                        </svg>
                        Deploy Now
                    </a>
                    <a href="https://github.com/laravel/laravel" target="_blank" class="btn btn--ghost">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                        GitHub
                    </a>
                </div>
            </main>

            <!-- Footer -->
            <footer class="footer">
                <p class="footer__text">Built with <span>&hearts;</span> by the Laravel community</p>
                <p class="footer__version">Laravel v{{ Illuminate\Foundation\Application::VERSION }} &middot; PHP v{{ PHP_VERSION }}</p>
            </footer>

        </div>

        <!-- Stars Animation Script -->
        <script>
            (function() {
                const canvas = document.getElementById('starsCanvas');
                const ctx = canvas.getContext('2d');
                let stars = [];
                const STAR_COUNT = 200;

                function resize() {
                    canvas.width = window.innerWidth;
                    canvas.height = window.innerHeight;
                }

                function createStars() {
                    stars = [];
                    for (let i = 0; i < STAR_COUNT; i++) {
                        stars.push({
                            x: Math.random() * canvas.width,
                            y: Math.random() * canvas.height,
                            radius: Math.random() * 1.5 + 0.3,
                            alpha: Math.random() * 0.8 + 0.2,
                            alphaSpeed: Math.random() * 0.008 + 0.002,
                            alphaDir: Math.random() > 0.5 ? 1 : -1
                        });
                    }
                }

                function draw() {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    stars.forEach(star => {
                        star.alpha += star.alphaSpeed * star.alphaDir;
                        if (star.alpha >= 1) { star.alpha = 1; star.alphaDir = -1; }
                        if (star.alpha <= 0.1) { star.alpha = 0.1; star.alphaDir = 1; }

                        ctx.beginPath();
                        ctx.arc(star.x, star.y, star.radius, 0, Math.PI * 2);
                        ctx.fillStyle = `rgba(255, 255, 255, ${star.alpha})`;
                        ctx.fill();
                    });
                    requestAnimationFrame(draw);
                }

                window.addEventListener('resize', () => { resize(); createStars(); });
                resize();
                createStars();
                draw();
            })();
        </script>
    </body>
</html>

<?php
/**
 * Plugin Name: Techno Services Motion, Color & Glass Header Suite
 * Description: Site-wide sleek horizontal glassmorphic header, scroll-progress bar, fluid color auroras, cursor-tracking card glow, staggered scroll reveals, and count-up telemetry.
 */

if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    ?>
    <style id="ts-motion-header-css">
        /* =========================================================
           1. SLEEK GLASSMORPHIC HEADER REDESIGN (SITE-WIDE)
           ========================================================= */
        .site-header {
            position: sticky !important;
            top: 0 !important;
            z-index: 9999 !important;
            background: rgba(255, 255, 255, 0.86) !important;
            backdrop-filter: blur(18px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(18px) saturate(180%) !important;
            border-bottom: 1px solid rgba(14, 165, 233, 0.16) !important;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06) !important;
            transition: background .3s ease, box-shadow .3s ease, padding .3s ease !important;
        }
        /* Animated brand spectrum bar at the very top */
        .site-header::before {
            content: "";
            display: block;
            height: 3.5px;
            width: 100%;
            background: linear-gradient(90deg, #0284c7, #0ea5e9, #10b981, #f59e0b, #0284c7);
            background-size: 220% 100%;
            animation: tsSpectrum 7s linear infinite;
        }
        @keyframes tsSpectrum {
            0% { background-position: 0% 50%; }
            100% { background-position: 220% 50%; }
        }
        .site-header.ts-scrolled {
            background: rgba(255, 255, 255, 0.96) !important;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.11) !important;
        }
        .ast-primary-header-bar {
            background: transparent !important;
            box-shadow: none !important;
            min-height: 70px !important;
            padding: 6px 0 !important;
            border: none !important;
        }
        .site-header .ast-primary-header-bar .site-primary-header-wrap {
            min-height: 62px !important;
            align-items: center !important;
        }

        /* Compact Horizontal Logo + Tagline Lockup */
        .site-header .ast-site-identity,
        .site-header .site-branding {
            display: inline-flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 12px !important;
            padding: 4px 0 !important;
        }
        .site-header .site-logo-img {
            display: inline-flex !important;
            align-items: center !important;
            padding-right: 0 !important;
            margin: 0 !important;
        }
        .site-header .site-logo-img img {
            max-height: 46px !important;
            width: auto !important;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(2, 132, 199, 0.16);
            transition: transform .25s ease;
        }
        .site-header .site-logo-img img:hover { transform: scale(1.06); }
        .site-header .ast-site-title-wrap {
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
            border-left: 2px solid rgba(14, 165, 233, 0.35);
            padding-left: 12px !important;
            margin: 0 !important;
        }
        .site-header .site-description {
            font-size: 11px !important;
            font-weight: 800 !important;
            letter-spacing: 0.14em !important;
            text-transform: uppercase !important;
            background: linear-gradient(90deg, #0f172a 0%, #0284c7 65%, #0f766e 100%) !important;
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            margin: 0 !important;
            line-height: 1.25 !important;
            white-space: nowrap !important;
        }

        /* Sleek Pill-Hover Navigation Links */
        .site-header .main-header-menu > li > a {
            color: #0f172a !important;
            font-weight: 600 !important;
            font-size: 14px !important;
            padding: 8px 14px !important;
            border-radius: 999px !important;
            position: relative !important;
            transition: color .2s ease, background .2s ease, transform .2s ease !important;
        }
        .site-header .main-header-menu > li > a:hover,
        .site-header .main-header-menu > li.current-menu-item > a {
            color: #0284c7 !important;
            background: rgba(14, 165, 233, 0.09) !important;
        }
        .site-header .ts-nav-highlight > a {
            background: linear-gradient(135deg, rgba(15,118,110,0.12), rgba(16,185,129,0.16)) !important;
            color: #0f766e !important;
            border: 1px solid rgba(15,118,110,0.28) !important;
            font-weight: 700 !important;
            margin-left: 4px !important;
        }
        .site-header .ts-nav-highlight > a:hover {
            background: linear-gradient(135deg, #0f766e, #059669) !important;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15,118,110,0.28);
        }

        /* Solid Crisp Dropdowns (Never Transparent) */
        .site-header .main-header-menu .sub-menu {
            background: #ffffff !important;
            opacity: 1 !important;
            z-index: 99999 !important;
            border: 1px solid rgba(14,165,233,0.18) !important;
            border-radius: 14px !important;
            box-shadow: 0 18px 42px rgba(15, 23, 42, 0.16) !important;
            padding: 8px !important;
            margin-top: 6px !important;
        }
        .site-header .main-header-menu .sub-menu a {
            border-radius: 9px !important;
            padding: 9px 14px !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: #1e293b !important;
            transition: background .18s ease, color .18s ease, padding-left .18s ease !important;
        }
        .site-header .main-header-menu .sub-menu a:hover {
            background: linear-gradient(90deg, #f0f9ff, #ecfdf5) !important;
            color: #0284c7 !important;
            padding-left: 18px !important;
        }

        /* Live Scroll Progress Bar pinned under header */
        #tsScrollProgress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            z-index: 10001;
            background: linear-gradient(90deg, #38bdf8, #10b981, #f59e0b);
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.7);
            pointer-events: none;
            transition: width .08s linear;
        }

        /* =========================================================
           2. FLUID COLOR AURORAS & AMBIENT DEPTH ON LIGHT SECTIONS
           ========================================================= */
        .tsh-root,
        body.page-id-2740, body.page-id-2708, body.page-id-1659,
        body.page-id-1925, body.page-id-2166 {
            background:
                radial-gradient(circle at 8% 18%, rgba(14, 165, 233, 0.08) 0%, transparent 38%),
                radial-gradient(circle at 92% 36%, rgba(16, 185, 129, 0.08) 0%, transparent 38%),
                radial-gradient(circle at 14% 72%, rgba(245, 158, 11, 0.07) 0%, transparent 36%),
                radial-gradient(circle at 85% 88%, rgba(56, 189, 248, 0.08) 0%, transparent 40%),
                #f8fafc !important;
        }

        /* Animated Gradient Glow on Key Cards & Solution Finder */
        .tsh-finder {
            position: relative;
            background: linear-gradient(#ffffff, #ffffff) padding-box,
                        linear-gradient(125deg, rgba(14,165,233,0.45), rgba(16,185,129,0.45), rgba(245,158,11,0.45)) border-box !important;
            border: 1.5px solid transparent !important;
        }
        .tsh-result-card {
            background: linear-gradient(135deg, #0b1120 0%, #0c4a6e 52%, #0f766e 100%) !important;
            background-size: 180% 180% !important;
            animation: tsAuroraShift 9s ease infinite alternate;
        }
        @keyframes tsAuroraShift {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }

        /* Richer Color Accents on Bento Icons & Hover Glow */
        .tsh-bento-ico {
            background: linear-gradient(135deg, rgba(14,165,233,0.14), rgba(16,185,129,0.14)) !important;
            border: 1px solid rgba(14,165,233,0.22);
            transition: transform .3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .3s ease;
        }
        .tsh-bento-card:hover .tsh-bento-ico {
            transform: scale(1.12) rotate(-4deg);
            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.22);
        }

        /* Interactive Cursor-Tracking Spotlight on Cards */
        .tsh-bento-card, .ts-card, .tsa-kpi, .tsp-kpi, .tso-kpi, .tsa-hub-card {
            position: relative;
            overflow: hidden;
        }
        .tsh-bento-card::after, .ts-card::after, .tsa-hub-card::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: 0;
            background: radial-gradient(380px circle at var(--mx, 50%) var(--my, 50%), rgba(14, 165, 233, 0.11), transparent 60%);
            transition: opacity .28s ease;
        }
        .tsh-bento-card:hover::after, .ts-card:hover::after, .tsa-hub-card:hover::after {
            opacity: 1;
        }

        /* Light-Sweep Shimmer on Primary CTAs */
        .tsh-btn-glow, .ts-btn, .ts-dock-btn {
            position: relative;
            overflow: hidden;
        }
        .tsh-btn-glow::after, .ts-dock-btn::after {
            content: "";
            position: absolute;
            top: 0; left: -120%;
            width: 70%; height: 100%;
            background: linear-gradient(105deg, transparent 20%, rgba(255,255,255,0.34) 50%, transparent 80%);
            animation: tsShimmer 4.2s ease-in-out infinite;
            pointer-events: none;
        }
        @keyframes tsShimmer {
            0%, 62% { left: -120%; }
            100% { left: 160%; }
        }

        /* Fluid Spring Scroll-Reveal Animation */
        .ts-reveal {
            opacity: 0;
            transform: translateY(26px) scale(0.985);
            transition: opacity .65s cubic-bezier(0.16, 1, 0.3, 1), transform .65s cubic-bezier(0.16, 1, 0.3, 1);
            transition-delay: var(--ts-delay, 0ms);
            will-change: opacity, transform;
        }
        .ts-reveal.ts-in {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* Mobile Header Compactness */
        @media (max-width: 921px) {
            .site-header .site-logo-img img { max-height: 38px !important; }
            .site-header .site-description { font-size: 9.5px !important; letter-spacing: 0.09em !important; }
            .site-header .ast-site-title-wrap { padding-left: 8px !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            .ts-reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
            .site-header::before, .tsh-result-card, .tsh-btn-glow::after, .ts-dock-btn::after { animation: none !important; }
        }
    </style>
    <?php
}, 90);

add_action('wp_footer', function () {
    ?>
    <div id="tsScrollProgress" aria-hidden="true"></div>
    <script>
    (function(){
        // 1. Sticky Header State + Scroll Progress Bar
        var hdr = document.querySelector('.site-header');
        var bar = document.getElementById('tsScrollProgress');
        function onScroll(){
            var st = window.scrollY || document.documentElement.scrollTop;
            if (hdr) hdr.classList.toggle('ts-scrolled', st > 24);
            if (bar) {
                var h = document.documentElement.scrollHeight - window.innerHeight;
                var pct = h > 0 ? Math.min(100, (st / h) * 100) : 0;
                bar.style.width = pct + '%';
            }
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        // 2. Cursor-Tracking Specular Spotlight on Cards
        document.querySelectorAll('.tsh-bento-card, .ts-card, .tsa-hub-card').forEach(function(card){
            card.addEventListener('mousemove', function(e){
                var r = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                card.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });
        });

        // 3. Staggered Spring Scroll-Reveal
        var targets = document.querySelectorAll(
            '.tsh-bento-card, .tsh-finder, .tsh-comp-card, .tsh-eco-banner, .tsh-final-cta, ' +
            '.ts-card, .ts-mile, .ts-calc-box, .tsa-kpi, .tsa-step, .tsa-panel, .tsa-calc, ' +
            '.tsp-kpi, .tsp-reg, .tso-kpi, .tso-panel, .tso-line-panel'
        );
        if ('IntersectionObserver' in window && targets.length) {
            targets.forEach(function(el, i){
                el.classList.add('ts-reveal');
                el.style.setProperty('--ts-delay', ((i % 4) * 70) + 'ms');
            });
            var io = new IntersectionObserver(function(entries){
                entries.forEach(function(entry){
                    if (entry.isIntersecting) {
                        entry.target.classList.add('ts-in');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
            targets.forEach(function(el){ io.observe(el); });
        }

        // 4. Smooth Telemetry Count-Up Animation
        var counters = document.querySelectorAll('[data-tsh-count], [data-ts-count]');
        if ('IntersectionObserver' in window && counters.length) {
            var cio = new IntersectionObserver(function(entries){
                entries.forEach(function(entry){
                    if (!entry.isIntersecting) return;
                    var el = entry.target;
                    var target = parseFloat(el.dataset.tshCount || el.dataset.tsCount);
                    var pre = el.dataset.tshPre || el.dataset.tsPrefix || '';
                    var suf = el.dataset.tshSuf || el.dataset.tsSuffix || '';
                    var isDec = String(target).indexOf('.') !== -1;
                    var start = performance.now(), dur = 1100;
                    function step(now){
                        var p = Math.min(1, (now - start) / dur);
                        var eased = 1 - Math.pow(1 - p, 3);
                        var val = target * eased;
                        el.textContent = pre + (isDec ? val.toFixed(1) : Math.round(val)) + suf;
                        if (p < 1) requestAnimationFrame(step);
                    }
                    requestAnimationFrame(step);
                    cio.unobserve(el);
                });
            }, { threshold: 0.3 });
            counters.forEach(function(el){ cio.observe(el); });
        }
    })();
    </script>
    <?php
}, 95);

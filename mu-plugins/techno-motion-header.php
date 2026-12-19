<?php
/**
 * Plugin Name: Techno Services Fluid UI, Depth & Motion Engine v2
 * Description: Enterprise-grade typography (Plus Jakarta Sans + Inter), Apple-style frosted condensing header, Microsoft Fluent 2 pointer-aware card depth, Claude-inspired editorial elevation, native View Transitions, GPU scroll choreography, and performance hygiene.
 */

if (!defined('ABSPATH')) exit;

/* =========================================================
   1. TYPOGRAPHY & PERFORMANCE HYGIENE
   ========================================================= */
add_action('wp_head', function () {
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
    <?php
}, 2);

add_action('wp_enqueue_scripts', function () {
    if (is_admin()) return;
    if (function_exists('is_woocommerce') && (is_woocommerce() || is_cart() || is_checkout() || is_account_page())) {
        return;
    }
    // Eliminates slow background cart AJAX on corporate B2B pages
    wp_dequeue_script('wc-cart-fragments');
}, 99);

add_filter('wp_get_attachment_image_attributes', function ($attr) {
    if (empty($attr['decoding'])) {
        $attr['decoding'] = 'async';
    }
    return $attr;
}, 20);

add_filter('the_content', function ($content) {
    if (is_admin() || !is_string($content) || stripos($content, '<img') === false) return $content;
    return preg_replace_callback('/<img\b[^>]*>/i', function ($m) {
        $tag = $m[0];
        if (stripos($tag, 'decoding=') === false) {
            $tag = preg_replace('/<img\b/i', '<img decoding="async"', $tag, 1);
        }
        if (stripos($tag, 'loading=') === false && stripos($tag, 'fetchpriority=') === false) {
            $tag = preg_replace('/<img\b/i', '<img loading="lazy"', $tag, 1);
        }
        return $tag;
    }, $content);
}, 30);

/* =========================================================
   2. FLUID DESIGN TOKENS, DEPTH & MOTION STYLES
   ========================================================= */
add_action('wp_head', function () {
    ?>
    <style id="ts-motion-header-css">
        @view-transition {
            navigation: auto;
        }
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation-duration: 240ms;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }

        :root {
            --ts-font-display: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --ts-font-body: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --ts-ease-spring: cubic-bezier(0.22, 1, 0.36, 1);
            --ts-ease-snap: cubic-bezier(0.2, 0.8, 0.2, 1);
            --ts-ink: #0b1220;
            --ts-ink-muted: #475569;
            --ts-accent: #0284c7;
            --ts-accent-soft: rgba(2, 132, 199, 0.10);
            --ts-border-subtle: rgba(15, 23, 42, 0.08);
            --ts-border-hover: rgba(2, 132, 199, 0.30);
            --ts-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.04);
            --ts-shadow-md: 0 2px 6px rgba(15, 23, 42, 0.04), 0 12px 30px -8px rgba(15, 23, 42, 0.10);
            --ts-shadow-lg: 0 4px 12px rgba(15, 23, 42, 0.05), 0 22px 48px -14px rgba(15, 23, 42, 0.16);
        }

        html:not(.lenis) {
            scroll-behavior: smooth;
        }
        body {
            font-family: var(--ts-font-body);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
        h1, h2, h3, h4, .tsh-h1, .tsh-h2, .ts-section-title, .site-title {
            font-family: var(--ts-font-display);
            letter-spacing: -0.024em;
        }
        [data-tsh-count], [data-ts-count], .tsa-kpi, .tsp-kpi, .tso-kpi, .ts-tabular {
            font-variant-numeric: tabular-nums;
        }

        /* Accessible Claude/Apple focus ring */
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid rgba(2, 132, 199, 0.55) !important;
            outline-offset: 2px !important;
        }

        /* =========================================================
           APPLE-STYLE ADAPTIVE FROSTED HEADER
           ========================================================= */
        .site-header {
            position: sticky !important;
            top: 0 !important;
            z-index: 9999 !important;
            background: rgba(255, 255, 255, 0.78) !important;
            backdrop-filter: blur(20px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
            border-bottom: 1px solid rgba(15, 23, 42, 0.07) !important;
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.65) inset, 0 4px 20px rgba(15, 23, 42, 0.04) !important;
            transition: background 0.35s var(--ts-ease-spring),
                        box-shadow 0.35s var(--ts-ease-spring),
                        border-color 0.35s var(--ts-ease-spring) !important;
        }
        .site-header::before {
            display: none !important;
            content: none !important;
        }
        .site-header.ts-scrolled {
            background: rgba(255, 255, 255, 0.92) !important;
            border-bottom-color: rgba(15, 23, 42, 0.10) !important;
            box-shadow: 0 8px 32px -6px rgba(15, 23, 42, 0.10) !important;
        }
        .ast-primary-header-bar {
            background: transparent !important;
            box-shadow: none !important;
            min-height: 68px !important;
            padding: 6px 0 !important;
            border: none !important;
            transition: min-height 0.35s var(--ts-ease-spring), padding 0.35s var(--ts-ease-spring) !important;
        }
        .site-header.ts-scrolled .ast-primary-header-bar {
            min-height: 58px !important;
            padding: 3px 0 !important;
        }
        .site-header .ast-primary-header-bar .site-primary-header-wrap {
            min-height: 56px !important;
            align-items: center !important;
        }

        /* Crisp Logo + Tagline Lockup */
        .site-header .ast-site-identity,
        .site-header .site-branding {
            display: inline-flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 12px !important;
            padding: 2px 0 !important;
        }
        .site-header .site-logo-img {
            display: inline-flex !important;
            align-items: center !important;
            padding-right: 0 !important;
            margin: 0 !important;
        }
        .site-header .site-logo-img img {
            max-height: 44px !important;
            width: auto !important;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.10);
            transition: transform 0.35s var(--ts-ease-spring), max-height 0.35s var(--ts-ease-spring);
        }
        .site-header.ts-scrolled .site-logo-img img {
            max-height: 38px !important;
        }
        .site-header .site-logo-img img:hover {
            transform: scale(1.04);
        }
        .site-header .ast-site-title-wrap {
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
            border-left: 1.5px solid rgba(15, 23, 42, 0.14);
            padding-left: 12px !important;
            margin: 0 !important;
        }
        .site-header .site-description {
            font-family: var(--ts-font-display) !important;
            font-size: 10.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.13em !important;
            text-transform: uppercase !important;
            color: #334155 !important;
            background: none !important;
            -webkit-text-fill-color: currentColor !important;
            margin: 0 !important;
            line-height: 1.25 !important;
            white-space: nowrap !important;
        }

        /* Refined Pill Navigation */
        .site-header .main-header-menu > li > a {
            color: var(--ts-ink) !important;
            font-family: var(--ts-font-body) !important;
            font-weight: 500 !important;
            font-size: 13.75px !important;
            padding: 7px 13px !important;
            border-radius: 10px !important;
            position: relative !important;
            transition: color 0.22s var(--ts-ease-spring),
                        background 0.22s var(--ts-ease-spring),
                        transform 0.22s var(--ts-ease-spring) !important;
        }
        .site-header .main-header-menu > li > a:hover,
        .site-header .main-header-menu > li.current-menu-item > a {
            color: var(--ts-accent) !important;
            background: rgba(2, 132, 199, 0.07) !important;
        }
        .site-header .main-header-menu > li > a:active {
            transform: scale(0.97) !important;
        }
        .site-header .ts-nav-highlight > a {
            background: rgba(15, 118, 110, 0.09) !important;
            color: #0f766e !important;
            border: 1px solid rgba(15, 118, 110, 0.22) !important;
            font-weight: 600 !important;
            margin-left: 4px !important;
        }
        .site-header .ts-nav-highlight > a:hover {
            background: #0f766e !important;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.22);
        }

        /* Frosted Elevated Dropdowns */
        .site-header .main-header-menu .sub-menu {
            background: rgba(255, 255, 255, 0.96) !important;
            backdrop-filter: blur(20px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
            z-index: 99999 !important;
            border: 1px solid rgba(15, 23, 42, 0.09) !important;
            border-radius: 14px !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06), 0 20px 44px -10px rgba(15, 23, 42, 0.16) !important;
            padding: 6px !important;
            margin-top: 8px !important;
            transition: opacity 0.22s var(--ts-ease-spring), transform 0.22s var(--ts-ease-spring) !important;
        }
        .site-header .main-header-menu .sub-menu a {
            border-radius: 9px !important;
            padding: 8.5px 13px !important;
            font-size: 13.25px !important;
            font-weight: 500 !important;
            color: #1e293b !important;
            transition: background 0.18s var(--ts-ease-spring),
                        color 0.18s var(--ts-ease-spring),
                        transform 0.18s var(--ts-ease-spring) !important;
        }
        .site-header .main-header-menu .sub-menu a:hover {
            background: rgba(2, 132, 199, 0.07) !important;
            color: var(--ts-accent) !important;
            transform: translateX(3px);
        }

        /* GPU-Only Hairline Scroll Progress Bar (Zero Layout Thrash) */
        #tsScrollProgress {
            position: fixed;
            top: 0;
            left: 0;
            height: 2px;
            width: 100%;
            z-index: 10002;
            background: linear-gradient(90deg, #0284c7 0%, #0ea5e9 65%, #14b8a6 100%);
            transform-origin: left center;
            transform: scaleX(0);
            will-change: transform;
            pointer-events: none;
            opacity: 0.9;
        }

        /* =========================================================
           CALM EDITORIAL SURFACES + FLUENT 2 POINTER DEPTH
           ========================================================= */
        .tsh-root,
        body.page-id-2740, body.page-id-2708, body.page-id-1659,
        body.page-id-1925, body.page-id-2166 {
            background:
                radial-gradient(900px circle at 12% 0%, rgba(14, 165, 233, 0.055) 0%, transparent 55%),
                radial-gradient(800px circle at 88% 18%, rgba(20, 184, 166, 0.045) 0%, transparent 50%),
                #f8fafc !important;
        }

        .tsh-finder {
            position: relative;
            background: #ffffff !important;
            border: 1px solid rgba(15, 23, 42, 0.09) !important;
            box-shadow: var(--ts-shadow-md) !important;
        }
        .tsh-result-card {
            background: linear-gradient(135deg, #0b1220 0%, #0f2942 55%, #0c4a6e 100%) !important;
            box-shadow: var(--ts-shadow-lg) !important;
        }

        /* Universal Fluent 2 + Claude Card Polish */
        .tsh-bento-card,
        .ts-card,
        .tsa-hub-card,
        .tsc-dept,
        .tsh-comp-card,
        .tsh-hud-tile,
        .tsa-kpi,
        .tsp-kpi,
        .tso-kpi,
        .tso-panel,
        .tsp-reg,
        .ts-quick-item,
        .tscl-card {
            position: relative;
            overflow: hidden;
            border-color: var(--ts-border-subtle);
            box-shadow: var(--ts-shadow-sm);
            transition: transform 0.36s var(--ts-ease-spring),
                        box-shadow 0.36s var(--ts-ease-spring),
                        border-color 0.28s var(--ts-ease-spring),
                        background-color 0.28s var(--ts-ease-spring) !important;
        }
        .tsh-bento-card:hover,
        .ts-card:hover,
        .tsa-hub-card:hover,
        .tsc-dept:hover,
        .tsh-comp-card:hover,
        .tsh-hud-tile:hover,
        .tso-panel:hover,
        .tsp-reg:hover,
        .ts-quick-item:hover,
        .tscl-card:hover {
            transform: translateY(-3px);
            border-color: var(--ts-border-hover) !important;
            box-shadow: var(--ts-shadow-lg) !important;
        }

        /* Subtle Fluent 2 Pointer-Tracking Surface Sheen (Desktop Fine Pointer) */
        @media (hover: hover) and (pointer: fine) {
            .ts-fluent-surface::after {
                content: "";
                position: absolute;
                inset: 0;
                border-radius: inherit;
                pointer-events: none;
                opacity: 0;
                background: radial-gradient(
                    420px circle at var(--mx, 50%) var(--my, 50%),
                    rgba(14, 165, 233, 0.085),
                    transparent 58%
                );
                transition: opacity 0.32s var(--ts-ease-spring);
                z-index: 1;
            }
            .ts-fluent-surface:hover::after {
                opacity: 1;
            }
            .tsh-comp-card.ts-fluent-surface::after,
            .tsh-hud-tile.ts-fluent-surface::after {
                background: radial-gradient(
                    380px circle at var(--mx, 50%) var(--my, 50%),
                    rgba(56, 189, 248, 0.14),
                    transparent 60%
                );
            }
        }

        .tsh-bento-ico {
            background: linear-gradient(135deg, rgba(2, 132, 199, 0.10), rgba(14, 165, 233, 0.16)) !important;
            border: 1px solid rgba(2, 132, 199, 0.16);
            transition: transform 0.38s var(--ts-ease-spring), box-shadow 0.38s var(--ts-ease-spring);
        }
        .tsh-bento-card:hover .tsh-bento-ico {
            transform: translateY(-2px) scale(1.06);
            box-shadow: 0 8px 18px rgba(2, 132, 199, 0.16);
        }

        /* Tactile Apple/Claude Button & Pill Physics (No Gimmicky Shimmer) */
        .tsh-btn-glow, .ts-btn, .ts-dock-btn, .ts-tab, .tsh-opt, .tsh-tbtn, .tsh-mq-chip, .tsc-loc-btn, .tscl-btn,
        .elementor-button, input[type="submit"].wpcf7-submit {
            transition: transform 0.24s var(--ts-ease-spring),
                        box-shadow 0.24s var(--ts-ease-spring),
                        background-color 0.22s var(--ts-ease-spring),
                        border-color 0.22s var(--ts-ease-spring),
                        color 0.22s var(--ts-ease-spring) !important;
        }
        .tsh-btn-glow::after, .ts-dock-btn::after {
            display: none !important;
            animation: none !important;
        }
        .tsh-btn-glow:hover, .ts-btn:hover, .ts-dock-btn:hover, .tscl-btn:hover, .elementor-button:hover, input[type="submit"].wpcf7-submit:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 10px 24px -6px rgba(2, 132, 199, 0.34) !important;
        }
        .tsh-btn-glow:active, .ts-btn:active, .ts-dock-btn:active, .ts-tab:active, .tsh-opt:active, .tsh-tbtn:active,
        .tscl-btn:active, .elementor-button:active, input[type="submit"].wpcf7-submit:active {
            transform: translateY(0) scale(0.975) !important;
        }

        /* Refined Form Field Focus Polish */
        .wpcf7-form input[type="text"],
        .wpcf7-form input[type="email"],
        .wpcf7-form input[type="tel"],
        .wpcf7-form select,
        .wpcf7-form textarea,
        .ts-search {
            transition: border-color 0.22s var(--ts-ease-spring),
                        box-shadow 0.22s var(--ts-ease-spring),
                        background-color 0.22s var(--ts-ease-spring) !important;
        }
        .wpcf7-form input:focus,
        .wpcf7-form select:focus,
        .wpcf7-form textarea:focus,
        .ts-search:focus {
            border-color: #0284c7 !important;
            box-shadow: 0 0 0 3.5px rgba(2, 132, 199, 0.14) !important;
        }

        /* Smooth Modal Entrance Keyframes */
        .ts-modal-bg {
            backdrop-filter: blur(8px) saturate(140%) !important;
            -webkit-backdrop-filter: blur(8px) saturate(140%) !important;
            animation: tsFadeIn 0.24s var(--ts-ease-spring) both;
        }
        .ts-modal-bg > * {
            animation: tsModalPop 0.32s var(--ts-ease-spring) both;
        }
        @keyframes tsFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes tsModalPop {
            from { opacity: 0; transform: translateY(12px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Subtle, GPU-Composited Below-the-Fold Scroll Choreography */
        .ts-reveal {
            opacity: 0;
            transform: translateY(18px) scale(0.992);
            transition: opacity 0.62s var(--ts-ease-spring),
                        transform 0.62s var(--ts-ease-spring);
            transition-delay: var(--ts-delay, 0ms);
            will-change: opacity, transform;
        }
        .ts-reveal.ts-in {
            opacity: 1;
            transform: translateY(0) scale(1);
            will-change: auto;
        }

        /* Responsive Mobile Polish */
        @media (max-width: 921px) {
            .site-header .site-logo-img img { max-height: 36px !important; }
            .site-header .site-description { font-size: 9.5px !important; letter-spacing: 0.08em !important; }
            .site-header .ast-site-title-wrap { padding-left: 8px !important; }
            .ts-dock-btn {
                padding: 10px 15px !important;
                font-size: 12.5px !important;
                box-shadow: 0 8px 20px rgba(2, 132, 199, 0.28) !important;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto !important; }
            .ts-reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
    <?php
}, 90);

/* =========================================================
   3. LIGHTWEIGHT GPU SCROLL, FLUENT DEPTH & COUNTER ENGINE
   ========================================================= */
add_action('wp_footer', function () {
    ?>
    <div id="tsScrollProgress" aria-hidden="true"></div>
    <script>
    (function(){
        var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        // 1. Adaptive Frosted Header + GPU scaleX Scroll Progress (rAF throttled)
        var hdr = document.querySelector('.site-header');
        var bar = document.getElementById('tsScrollProgress');
        var scrollTicking = false;
        function updateScroll(){
            scrollTicking = false;
            var st = window.scrollY || document.documentElement.scrollTop || 0;
            if (hdr) hdr.classList.toggle('ts-scrolled', st > 20);
            if (bar) {
                var h = document.documentElement.scrollHeight - window.innerHeight;
                var ratio = h > 0 ? Math.min(1, Math.max(0, st / h)) : 0;
                bar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
            }
        }
        window.addEventListener('scroll', function(){
            if (!scrollTicking) {
                scrollTicking = true;
                requestAnimationFrame(updateScroll);
            }
        }, { passive: true });
        updateScroll();

        // 2. Microsoft Fluent 2 Pointer-Aware Surface Sheen (Desktop Fine Pointer Only)
        if (finePointer && !prefersReduced) {
            var surfaceSel = '.tsh-bento-card, .ts-card, .tsa-hub-card, .tsc-dept, .tsh-comp-card, .tsh-hud-tile, .tso-panel, .tsp-reg, .ts-quick-item, .tscl-card';
            var surfaces = document.querySelectorAll(surfaceSel);
            surfaces.forEach(function(el){ el.classList.add('ts-fluent-surface'); });

            var activeCard = null, ptrX = 0, ptrY = 0, ptrRaf = false;
            document.addEventListener('pointermove', function(e){
                var card = e.target && e.target.closest ? e.target.closest('.ts-fluent-surface') : null;
                if (!card) return;
                activeCard = card;
                ptrX = e.clientX;
                ptrY = e.clientY;
                if (!ptrRaf) {
                    ptrRaf = true;
                    requestAnimationFrame(function(){
                        ptrRaf = false;
                        if (!activeCard) return;
                        var r = activeCard.getBoundingClientRect();
                        activeCard.style.setProperty('--mx', (ptrX - r.left).toFixed(1) + 'px');
                        activeCard.style.setProperty('--my', (ptrY - r.top).toFixed(1) + 'px');
                    });
                }
            }, { passive: true });
        }

        // 3. Below-the-Fold Only Choreographed Scroll Reveals (Zero Above-the-Fold Flash)
        if (!prefersReduced && 'IntersectionObserver' in window) {
            var revealSel = [
                '.tsh-bento-card', '.tsh-finder', '.tsh-comp-card', '.tsh-eco-banner', '.tsh-final-cta',
                '.ts-card', '.ts-mile', '.ts-calc-box', '.tsc-dept', '.tscl-card',
                '.tsa-kpi', '.tsa-step', '.tsa-panel', '.tsa-calc',
                '.tsp-kpi', '.tsp-reg', '.tso-kpi', '.tso-panel', '.tso-line-panel'
            ].join(', ');
            var targets = Array.prototype.slice.call(document.querySelectorAll(revealSel));
            var vh = window.innerHeight || 800;
            var toObserve = [];

            targets.forEach(function(el, i){
                var rect = el.getBoundingClientRect();
                if (rect.top > vh * 0.94) {
                    el.classList.add('ts-reveal');
                    el.style.setProperty('--ts-delay', ((i % 4) * 55) + 'ms');
                    toObserve.push(el);
                }
            });

            if (toObserve.length) {
                var io = new IntersectionObserver(function(entries){
                    entries.forEach(function(entry){
                        if (entry.isIntersecting) {
                            entry.target.classList.add('ts-in');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.06, rootMargin: '0px 0px -24px 0px' });
                toObserve.forEach(function(el){ io.observe(el); });

                // Safety fallback: ensure nothing remains hidden if viewport jumps
                setTimeout(function(){
                    toObserve.forEach(function(el){
                        if (el.getBoundingClientRect().top < window.innerHeight) {
                            el.classList.add('ts-in');
                        }
                    });
                }, 1800);
            }
        }

        // 4. Smooth Telemetry Count-Up Animation
        var counters = document.querySelectorAll('[data-tsh-count], [data-ts-count]');
        if ('IntersectionObserver' in window && counters.length) {
            var cio = new IntersectionObserver(function(entries){
                entries.forEach(function(entry){
                    if (!entry.isIntersecting) return;
                    var el = entry.target;
                    var target = parseFloat(el.dataset.tshCount || el.dataset.tsCount);
                    if (isNaN(target)) return;
                    var pre = el.dataset.tshPre || el.dataset.tsPrefix || '';
                    var suf = el.dataset.tshSuf || el.dataset.tsSuffix || '';
                    var isDec = String(target).indexOf('.') !== -1;
                    if (prefersReduced) {
                        el.textContent = pre + (isDec ? target.toFixed(1) : Math.round(target)) + suf;
                        cio.unobserve(el);
                        return;
                    }
                    var start = performance.now(), dur = 950;
                    function step(now){
                        var p = Math.min(1, (now - start) / dur);
                        var eased = 1 - Math.pow(1 - p, 4);
                        var val = target * eased;
                        el.textContent = pre + (isDec ? val.toFixed(1) : Math.round(val)) + suf;
                        if (p < 1) requestAnimationFrame(step);
                    }
                    requestAnimationFrame(step);
                    cio.unobserve(el);
                });
            }, { threshold: 0.25 });
            counters.forEach(function(el){ cio.observe(el); });
        }
    })();
    </script>
    <?php
}, 95);

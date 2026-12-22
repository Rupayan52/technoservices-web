<?php
/**
 * Plugin Name: Techno Services Fluid UI, Depth & Motion Engine v2.4
 * Description: Enterprise typography (Plus Jakarta Sans + Inter), Apple-style frosted condensing header, Microsoft Fluent 2 pointer-aware card depth, Claude-inspired editorial elevation, smart scroll/input-aware floating chrome, native View Transitions, 301 /contact/ consolidation, and non-shop asset hygiene.
 */

if (!defined('ABSPATH')) exit;
/* 1B. SUPPRESS BARE 1-WORD ASTRA TITLES ON PAGES WITH CUSTOM HERO H1s */
add_filter('astra_the_title_enabled', function ($enabled) {
    if (is_page([6, 1659, 1765, 1895, 1897, 1899, 1904, 1906, 1908, 1910, 1912, 1919, 1921, 1923, 1925, 1931, 1933, 1935, 1937, 2166, 2168, 2708, 2740])) {
        return false;
    }
    return $enabled;
}, 20);


/* 1. CANONICAL /contact/ -> /contact-us/ 301 REDIRECT (PRESERVES UTMS) */
add_action('template_redirect', function () {
    if (is_admin()) return;
    $req_path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if (strcasecmp($req_path, 'contact') === 0) {
        $target = home_url('/contact-us/');
        if (!empty($_SERVER['QUERY_STRING'])) {
            $target .= '?' . $_SERVER['QUERY_STRING'];
        }
        wp_safe_redirect($target, 301);
        exit;
    }
}, 1);

/* 2. TYPOGRAPHY & NON-SHOP PERFORMANCE HYGIENE */
add_action('wp_head', function () {
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
    <?php
}, 2);

add_action('wp_enqueue_scripts', function () {
    if (is_admin()) return;

    // Drop Astra's broken Montserrat:400,,700 Google Fonts request
    wp_dequeue_style('astra-google-fonts');
    wp_deregister_style('astra-google-fonts');

    // Keep WooCommerce intact on shop/product/cart/checkout/account pages
    if (function_exists('is_woocommerce') && (is_woocommerce() || is_cart() || is_checkout() || is_account_page())) {
        return;
    }
    global $post;
    if ($post && is_string($post->post_content) && (has_shortcode($post->post_content, 'products') || has_shortcode($post->post_content, 'woocommerce_cart'))) {
        return;
    }

    foreach (['wc-cart-fragments', 'wc-add-to-cart', 'woocommerce', 'wc-order-attribution', 'js-cookie'] as $js) {
        wp_dequeue_script($js);
    }
    foreach (['woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'wc-blocks-style', 'wc-blocks-vendors-style', 'woocommerce-inline'] as $css) {
        wp_dequeue_style($css);
    }
}, 99);

add_filter('wp_get_attachment_image_attributes', function ($attr) {
    if (empty($attr['decoding'])) $attr['decoding'] = 'async';
    return $attr;
}, 20);

add_filter('the_content', function ($content) {
    if (is_admin() || !is_string($content) || stripos($content, '<img') === false) return $content;
    return preg_replace_callback('/<img\b[^>]*>/i', function ($m) {
        $tag = $m[0];
        if (stripos($tag, 'decoding=') === false) $tag = preg_replace('/<img\b/i', '<img decoding="async"', $tag, 1);
        if (stripos($tag, 'loading=') === false && stripos($tag, 'fetchpriority=') === false) $tag = preg_replace('/<img\b/i', '<img loading="lazy"', $tag, 1);
        return $tag;
    }, $content);
}, 30);

/* 3. FLUID DESIGN TOKENS, DEPTH, SMART CHROME & MOTION STYLES */
add_action('wp_head', function () {
    ?>
    <style id="ts-motion-header-css">
        @view-transition { navigation: auto; }
        ::view-transition-old(root), ::view-transition-new(root) {
            animation-duration: 240ms;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }

        :root {
            --ts-font-display: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --ts-font-body: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --ts-ease-spring: cubic-bezier(0.22, 1, 0.36, 1);
            --ts-ink: #1B2228;
            --ts-accent: #31607D;
            --ts-border-subtle: rgba(30, 38, 45, 0.08);
            --ts-border-hover: rgba(49, 96, 125, 0.30);
            --ts-shadow-sm: 0 1px 2px rgba(30, 38, 45, 0.04), 0 4px 12px rgba(30, 38, 45, 0.04);
            --ts-shadow-md: 0 2px 6px rgba(30, 38, 45, 0.04), 0 12px 30px -8px rgba(30, 38, 45, 0.10);
            --ts-shadow-lg: 0 4px 12px rgba(30, 38, 45, 0.05), 0 22px 48px -14px rgba(30, 38, 45, 0.16);
        }

        html:not(.lenis) { scroll-behavior: smooth; }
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
        #tsfLogoImg { width: 44px; height: 44px; object-fit: contain; }
        img[src*="logo.jpg"], img[src*="Untitled-design-1.png"] { aspect-ratio: auto; }

        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid rgba(49, 96, 125, 0.55) !important;
            outline-offset: 2px !important;
        }

        /* Apple-Style Adaptive Frosted Header */
        .site-header {
            position: sticky !important; top: 0 !important; z-index: 9999 !important;
            background: rgba(255, 255, 255, 0.78) !important;
            backdrop-filter: blur(20px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
            border-bottom: 1px solid rgba(30, 38, 45, 0.07) !important;
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.65) inset, 0 4px 20px rgba(30, 38, 45, 0.04) !important;
            transition: background 0.35s var(--ts-ease-spring), box-shadow 0.35s var(--ts-ease-spring), border-color 0.35s var(--ts-ease-spring) !important;
        }
        .site-header::before { display: none !important; content: none !important; }
        .site-header.ts-scrolled {
            background: rgba(255, 255, 255, 0.92) !important;
            border-bottom-color: rgba(30, 38, 45, 0.10) !important;
            box-shadow: 0 8px 32px -6px rgba(30, 38, 45, 0.10) !important;
        }
        .ast-primary-header-bar {
            background: transparent !important; box-shadow: none !important; border: none !important;
            min-height: 68px !important; padding: 6px 0 !important;
            transition: min-height 0.35s var(--ts-ease-spring), padding 0.35s var(--ts-ease-spring) !important;
        }
        .site-header.ts-scrolled .ast-primary-header-bar { min-height: 58px !important; padding: 3px 0 !important; }
        .site-header .ast-primary-header-bar .site-primary-header-wrap { min-height: 56px !important; align-items: center !important; }

        .site-header .ast-site-identity, .site-header .site-branding {
            display: inline-flex !important; flex-direction: row !important; align-items: center !important; gap: 12px !important; padding: 2px 0 !important;
        }
        .site-header .site-logo-img { display: inline-flex !important; align-items: center !important; padding-right: 0 !important; margin: 0 !important; }
        .site-header .site-logo-img img {
            max-height: 44px !important; width: auto !important; border-radius: 50%;
            box-shadow: 0 2px 10px rgba(30, 38, 45, 0.10);
            transition: transform 0.35s var(--ts-ease-spring), max-height 0.35s var(--ts-ease-spring);
        }
        .site-header.ts-scrolled .site-logo-img img { max-height: 38px !important; }
        .site-header .site-logo-img img:hover { transform: scale(1.04); }
        .site-header .ast-site-title-wrap {
            display: flex !important; flex-direction: column !important; justify-content: center !important;
            border-left: 1.5px solid rgba(30, 38, 45, 0.14); padding-left: 12px !important; margin: 0 !important;
        }
        .site-header .site-description {
            font-family: var(--ts-font-display) !important; font-size: 10.5px !important; font-weight: 700 !important;
            letter-spacing: 0.13em !important; text-transform: uppercase !important; color: #3A3F44 !important;
            background: none !important; -webkit-text-fill-color: currentColor !important;
            margin: 0 !important; line-height: 1.25 !important; white-space: nowrap !important;
        }

        .site-header .main-header-menu > li > a {
            color: var(--ts-ink) !important; font-family: var(--ts-font-body) !important; font-weight: 500 !important;
            font-size: 13.75px !important; padding: 7px 13px !important; border-radius: 10px !important; position: relative !important;
            transition: color 0.22s var(--ts-ease-spring), background 0.22s var(--ts-ease-spring), transform 0.22s var(--ts-ease-spring) !important;
        }
        .site-header .main-header-menu > li > a:hover, .site-header .main-header-menu > li.current-menu-item > a {
            color: var(--ts-accent) !important; background: rgba(49, 96, 125, 0.07) !important;
        }
        .site-header .main-header-menu > li > a:active { transform: scale(0.97) !important; }
        .site-header .ts-nav-highlight > a {
            background: rgba(15, 118, 110, 0.09) !important; color: #356B65 !important;
            border: 1px solid rgba(15, 118, 110, 0.22) !important; font-weight: 600 !important; margin-left: 4px !important;
        }
        .site-header .ts-nav-highlight > a:hover {
            background: #356B65 !important; color: #ffffff !important; transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.22);
        }

        .site-header .main-header-menu .sub-menu {
            background: rgba(255, 255, 255, 0.96) !important;
            backdrop-filter: blur(20px) saturate(180%) !important; -webkit-backdrop-filter: blur(20px) saturate(180%) !important;
            z-index: 99999 !important; border: 1px solid rgba(30, 38, 45, 0.09) !important; border-radius: 14px !important;
            box-shadow: 0 4px 12px rgba(30, 38, 45, 0.06), 0 20px 44px -10px rgba(30, 38, 45, 0.16) !important;
            padding: 6px !important; margin-top: 8px !important;
            transition: opacity 0.22s var(--ts-ease-spring), transform 0.22s var(--ts-ease-spring) !important;
        }
        .site-header .main-header-menu .sub-menu a {
            border-radius: 9px !important; padding: 8.5px 13px !important; font-size: 13.25px !important;
            font-weight: 500 !important; color: #2A333B !important;
            transition: background 0.18s var(--ts-ease-spring), color 0.18s var(--ts-ease-spring), transform 0.18s var(--ts-ease-spring) !important;
        }
        .site-header .main-header-menu .sub-menu a:hover {
            background: rgba(49, 96, 125, 0.07) !important; color: var(--ts-accent) !important; transform: translateX(3px);
        }

        /* GPU Hairline Scroll Progress */
        #tsScrollProgress {
            position: fixed; top: 0; left: 0; height: 2px; width: 100%; z-index: 10002;
            background: linear-gradient(90deg, #31607D 0%, #4A7996 65%, #14b8a6 100%);
            transform-origin: left center; transform: scaleX(0); will-change: transform; pointer-events: none; opacity: 0.9;
        }

        /* Calm Editorial Surfaces + Fluent 2 Pointer Depth */
        .tsh-root, body.page-id-2740, body.page-id-2708, body.page-id-1659, body.page-id-1925, body.page-id-2166 {
            background:
                radial-gradient(900px circle at 12% 0%, rgba(74, 121, 150, 0.055) 0%, transparent 55%),
                radial-gradient(800px circle at 88% 18%, rgba(20, 184, 166, 0.045) 0%, transparent 50%),
                #FAF8F4 !important;
        }
        .tsh-finder { position: relative; background: #ffffff !important; border: 1px solid rgba(30, 38, 45, 0.09) !important; box-shadow: var(--ts-shadow-md) !important; }
        .tsh-result-card { background: linear-gradient(135deg, #1B2228 0%, #0f2942 55%, #0c4a6e 100%) !important; box-shadow: var(--ts-shadow-lg) !important; }

        .tsh-bento-card, .ts-card, .tsa-hub-card, .tsc-dept, .tsh-comp-card, .tsh-hud-tile,
        .tsa-kpi, .tsp-kpi, .tso-kpi, .tso-panel, .tsp-reg, .ts-quick-item, .tscl-card {
            position: relative; overflow: hidden; border-color: var(--ts-border-subtle); box-shadow: var(--ts-shadow-sm);
            transition: transform 0.36s var(--ts-ease-spring), box-shadow 0.36s var(--ts-ease-spring),
                        border-color 0.28s var(--ts-ease-spring), background-color 0.28s var(--ts-ease-spring) !important;
        }
        .tsh-bento-card:hover, .ts-card:hover, .tsa-hub-card:hover, .tsc-dept:hover, .tsh-comp-card:hover,
        .tsh-hud-tile:hover, .tso-panel:hover, .tsp-reg:hover, .ts-quick-item:hover, .tscl-card:hover {
            transform: translateY(-3px); border-color: var(--ts-border-hover) !important; box-shadow: var(--ts-shadow-lg) !important;
        }

        @media (hover: hover) and (pointer: fine) {
            .ts-fluent-surface::after {
                content: ""; position: absolute; inset: 0; border-radius: inherit; pointer-events: none; opacity: 0; z-index: 1;
                background: radial-gradient(420px circle at var(--mx, 50%) var(--my, 50%), rgba(74, 121, 150, 0.085), transparent 58%);
                transition: opacity 0.32s var(--ts-ease-spring);
            }
            .ts-fluent-surface:hover::after { opacity: 1; }
            .tsh-comp-card.ts-fluent-surface::after, .tsh-hud-tile.ts-fluent-surface::after {
                background: radial-gradient(380px circle at var(--mx, 50%) var(--my, 50%), rgba(198, 144, 77, 0.14), transparent 60%);
            }
        }

        .tsh-bento-ico {
            background: linear-gradient(135deg, rgba(49, 96, 125, 0.10), rgba(74, 121, 150, 0.16)) !important;
            border: 1px solid rgba(49, 96, 125, 0.16);
            transition: transform 0.38s var(--ts-ease-spring), box-shadow 0.38s var(--ts-ease-spring);
        }
        .tsh-bento-card:hover .tsh-bento-ico { transform: translateY(-2px) scale(1.06); box-shadow: 0 8px 18px rgba(49, 96, 125, 0.16); }

        /* Tactile Button & Pill Physics */
        .tsh-btn-glow, .ts-btn, .ts-dock-btn, .ts-tab, .tsh-opt, .tsh-tbtn, .tsh-mq-chip, .tsc-loc-btn, .tscl-btn,
        .elementor-button, input[type="submit"].wpcf7-submit {
            transition: transform 0.24s var(--ts-ease-spring), box-shadow 0.24s var(--ts-ease-spring),
                        background-color 0.22s var(--ts-ease-spring), border-color 0.22s var(--ts-ease-spring),
                        color 0.22s var(--ts-ease-spring), opacity 0.28s var(--ts-ease-spring) !important;
        }
        .tsh-btn-glow::after, .ts-dock-btn::after { display: none !important; animation: none !important; }
        .tsh-btn-glow:hover, .ts-btn:hover, .ts-dock-btn:hover, .tscl-btn:hover, .elementor-button:hover, input[type="submit"].wpcf7-submit:hover {
            transform: translateY(-1.5px); box-shadow: 0 10px 24px -6px rgba(49, 96, 125, 0.34) !important;
        }
        .tsh-btn-glow:active, .ts-btn:active, .ts-dock-btn:active, .ts-tab:active, .tsh-opt:active, .tsh-tbtn:active,
        .tscl-btn:active, .elementor-button:active, input[type="submit"].wpcf7-submit:active {
            transform: translateY(0) scale(0.975) !important;
        }

        /* Form Focus & Modal Entrance */
        .wpcf7-form input[type="text"], .wpcf7-form input[type="email"], .wpcf7-form input[type="tel"],
        .wpcf7-form select, .wpcf7-form textarea, .ts-search {
            transition: border-color 0.22s var(--ts-ease-spring), box-shadow 0.22s var(--ts-ease-spring), background-color 0.22s var(--ts-ease-spring) !important;
        }
        .wpcf7-form input:focus, .wpcf7-form select:focus, .wpcf7-form textarea:focus, .ts-search:focus {
            border-color: #31607D !important; box-shadow: 0 0 0 3.5px rgba(49, 96, 125, 0.14) !important;
        }
        .ts-modal-bg {
            backdrop-filter: blur(8px) saturate(140%) !important; -webkit-backdrop-filter: blur(8px) saturate(140%) !important;
            animation: tsFadeIn 0.24s var(--ts-ease-spring) both;
        }
        .ts-modal-bg > * { animation: tsModalPop 0.32s var(--ts-ease-spring) both; }
        @keyframes tsFadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes tsModalPop { from { opacity: 0; transform: translateY(12px) scale(0.97); } to { opacity: 1; transform: translateY(0) scale(1); } }

        /* Pass 4: Smart Scroll & Form-Aware Floating Chrome */
        #ts-guide-fab, .ts-dock-btn {
            transition: opacity 0.32s var(--ts-ease-spring), transform 0.32s var(--ts-ease-spring), box-shadow 0.28s var(--ts-ease-spring) !important;
        }
        body.ts-scroll-down:not(.ts-guide-open):not(.ts-tour-active) #ts-guide-fab,
        body.ts-scroll-down:not(.ts-guide-open):not(.ts-tour-active) .ts-dock-btn {
            opacity: 0.72 !important;
            transform: translateY(5px) scale(0.96) !important;
        }
        body.ts-scroll-down #ts-guide-fab:hover,
        body.ts-scroll-down .ts-dock-btn:hover {
            opacity: 1 !important;
            transform: translateY(-2px) scale(1) !important;
        }
        body.ts-input-focus #ts-guide-fab,
        body.ts-input-focus .ts-dock-btn {
            opacity: 0 !important;
            pointer-events: none !important;
            transform: translateY(18px) scale(0.94) !important;
        }

        /* Below-the-Fold Scroll Reveals */
        .ts-reveal {
            opacity: 0; transform: translateY(18px) scale(0.992); will-change: opacity, transform;
            transition: opacity 0.62s var(--ts-ease-spring), transform 0.62s var(--ts-ease-spring);
            transition-delay: var(--ts-delay, 0ms);
        }
        .ts-reveal.ts-in { opacity: 1; transform: translateY(0) scale(1); will-change: auto; }

        /* Mobile Polish (Prevent Bottom Pill Collision) */
        @media (max-width: 921px) {
            .site-header .site-logo-img img { max-height: 36px !important; }
            .site-header .site-description { font-size: 9.5px !important; letter-spacing: 0.08em !important; }
            .site-header .ast-site-title-wrap { padding-left: 8px !important; }
            .ts-dock-btn { padding: 10px 14px !important; font-size: 12px !important; }
        }
        @media (max-width: 640px) {
            #ts-guide-fab { left: 12px !important; bottom: calc(12px + env(safe-area-inset-bottom, 0px)) !important; padding: 8px 12px !important; }
            #ts-guide-fab kbd, #ts-guide-fab .tsgf-kbd, #ts-guide-fab .tsgf-sep { display: none !important; }
            .ts-dock-btn { padding: 9px 13px !important; font-size: 11.75px !important; }
            #ts-footer .tsf-bottom { padding-right: 0 !important; padding-bottom: 68px !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto !important; }
            .ts-reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
            *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
        }
    </style>
    <?php
}, 90);

/* 4. LIGHTWEIGHT GPU SCROLL, SMART CHROME, FLUENT DEPTH & COUNTERS */
add_action('wp_footer', function () {
    ?>
    <div id="tsScrollProgress" aria-hidden="true"></div>
    <script>
    (function(){
        var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        // 1. Adaptive Header + Scroll Direction (Smart Floating Chrome) + GPU scaleX Progress
        var hdr = document.querySelector('.site-header');
        var bar = document.getElementById('tsScrollProgress');
        var lastY = window.scrollY || 0, scrollTicking = false;
        function updateScroll(){
            scrollTicking = false;
            var st = window.scrollY || document.documentElement.scrollTop || 0;
            if (hdr) hdr.classList.toggle('ts-scrolled', st > 20);
            if (st > 140 && st > lastY + 8) {
                document.body.classList.add('ts-scroll-down');
            } else if (st < lastY - 6 || st <= 80) {
                document.body.classList.remove('ts-scroll-down');
            }
            lastY = st;
            if (bar) {
                var h = document.documentElement.scrollHeight - window.innerHeight;
                var ratio = h > 0 ? Math.min(1, Math.max(0, st / h)) : 0;
                bar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
            }
        }
        window.addEventListener('scroll', function(){
            if (!scrollTicking) { scrollTicking = true; requestAnimationFrame(updateScroll); }
        }, { passive: true });
        updateScroll();

        // 2. Tuck Floating Pills When Typing Inside Page Forms (Never Block RFQ / Mobile Keyboard)
        document.addEventListener('focusin', function(e){
            var el = e.target;
            if (!el || !el.matches || !el.matches('input:not([type="hidden"]):not([type="submit"]):not([type="button"]), textarea, select')) return;
            if (el.closest('#ts-guide-backdrop, #ts-tour-overlay')) return;
            document.body.classList.add('ts-input-focus');
        });
        document.addEventListener('focusout', function(){
            setTimeout(function(){
                var a = document.activeElement;
                var stillInForm = a && a.matches && a.matches('input:not([type="hidden"]):not([type="submit"]):not([type="button"]), textarea, select') && !a.closest('#ts-guide-backdrop, #ts-tour-overlay');
                if (!stillInForm) document.body.classList.remove('ts-input-focus');
            }, 120);
        });

        // 3. Microsoft Fluent 2 Pointer-Aware Surface Sheen (Desktop Fine Pointer)
        if (finePointer && !prefersReduced) {
            var surfaceSel = '.tsh-bento-card, .ts-card, .tsa-hub-card, .tsc-dept, .tsh-comp-card, .tsh-hud-tile, .tso-panel, .tsp-reg, .ts-quick-item, .tscl-card, .tsfg-card';
            document.querySelectorAll(surfaceSel).forEach(function(el){ el.classList.add('ts-fluent-surface'); });
            var activeCard = null, ptrX = 0, ptrY = 0, ptrRaf = false;
            document.addEventListener('pointermove', function(e){
                var card = e.target && e.target.closest ? e.target.closest('.ts-fluent-surface') : null;
                if (!card) return;
                activeCard = card; ptrX = e.clientX; ptrY = e.clientY;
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

        // 4. Below-the-Fold Scroll Reveals (Zero Above-the-Fold Flash)
        if (!prefersReduced && 'IntersectionObserver' in window) {
            var revealSel = '.tsh-bento-card, .tsh-finder, .tsh-comp-card, .tsh-eco-banner, .tsh-final-cta, .ts-card, .ts-mile, .ts-calc-box, .tsc-dept, .tscl-card, .tsfg-card, .tsa-kpi, .tsa-step, .tsa-panel, .tsa-calc, .tsp-kpi, .tsp-reg, .tso-kpi, .tso-panel, .tso-line-panel';
            var vh = window.innerHeight || 800, toObserve = [];
            Array.prototype.slice.call(document.querySelectorAll(revealSel)).forEach(function(el, i){
                if (el.getBoundingClientRect().top > vh * 0.94) {
                    el.classList.add('ts-reveal');
                    el.style.setProperty('--ts-delay', ((i % 4) * 55) + 'ms');
                    toObserve.push(el);
                }
            });
            if (toObserve.length) {
                var io = new IntersectionObserver(function(entries){
                    entries.forEach(function(entry){
                        if (entry.isIntersecting) { entry.target.classList.add('ts-in'); io.unobserve(entry.target); }
                    });
                }, { threshold: 0.06, rootMargin: '0px 0px -24px 0px' });
                toObserve.forEach(function(el){ io.observe(el); });
                setTimeout(function(){
                    toObserve.forEach(function(el){ if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('ts-in'); });
                }, 1800);
            }
        }

        // 5. Smooth Telemetry Count-Up Animation
        var counters = document.querySelectorAll('[data-tsh-count], [data-ts-count]');
        if ('IntersectionObserver' in window && counters.length) {
            var cio = new IntersectionObserver(function(entries){
                entries.forEach(function(entry){
                    if (!entry.isIntersecting) return;
                    var el = entry.target, target = parseFloat(el.dataset.tshCount || el.dataset.tsCount);
                    if (isNaN(target)) return;
                    var pre = el.dataset.tshPre || el.dataset.tsPrefix || '', suf = el.dataset.tshSuf || el.dataset.tsSuffix || '';
                    var isDec = String(target).indexOf('.') !== -1;
                    if (prefersReduced) { el.textContent = pre + (isDec ? target.toFixed(1) : Math.round(target)) + suf; cio.unobserve(el); return; }
                    var start = performance.now(), dur = 950;
                    function step(now){
                        var p = Math.min(1, (now - start) / dur), eased = 1 - Math.pow(1 - p, 4), val = target * eased;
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

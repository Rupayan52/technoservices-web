<?php
/**
 * Plugin Name: Techno Services — Interactive New Year 2027 Edition (Auto-Expiring)
 * Description: Sitewide Interactive New Year 2027 experience with live Classic Gold & Hydro-Azure theme switcher, interactive fireworks, 2027 division explorer, and real-logo PNG greeting card generator. Auto-disables after Jan 7, 2027 23:59:59 IST.
 */

if (!defined('ABSPATH')) {
    exit;
}

function ts_is_newyear_2027_active(): bool {
    try {
        $tz  = new DateTimeZone('Asia/Kolkata');
        $now = new DateTimeImmutable('now', $tz);
        $end = new DateTimeImmutable('2027-01-07 23:59:59', $tz);
        return $now <= $end;
    } catch (Exception $e) {
        return false;
    }
}

add_filter('litespeed_optimize_js_excludes', function ($list) {
    $list[] = 'ts-newyear-2027-js';
    return $list;
});

add_action('wp_head', function () {
    if (is_admin() || !ts_is_newyear_2027_active()) {
        return;
    }
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&display=swap" />
    <style id="ts-newyear-2027-css">
      :root {
        --tsny-bg-1: #071120;
        --tsny-bg-2: #0F2340;
        --tsny-bg-3: #1A3152;
        --tsny-accent: #E8BA4E;
        --tsny-accent-bright: #FFF0BE;
        --tsny-accent-deep: #B5811E;
        --tsny-accent-rgb: 232, 186, 78;
        --tsny-text-soft: #E5E9F0;
        --tsny-pill-bg: linear-gradient(135deg, #162947 0%, #0A1629 100%);
        --tsny-cta-grad: linear-gradient(135deg, #D9A538 0%, #9E6E14 100%);
        --tsny-cta-text: #0A1220;
        --tsny-topbar-grad: linear-gradient(90deg, #071120 0%, #102544 48%, #1C3559 78%, #091527 100%);
        --tsny-foil-grad: linear-gradient(90deg, #0F2340 0%, #E8BA4E 25%, #FFF2C6 50%, #38BDF8 75%, #0F2340 100%);
      }

      body.tsny-theme-azure {
        --tsny-bg-1: #061529;
        --tsny-bg-2: #0B2A4E;
        --tsny-bg-3: #104575;
        --tsny-accent: #38BDF8;
        --tsny-accent-bright: #BAE6FD;
        --tsny-accent-deep: #0284C7;
        --tsny-accent-rgb: 56, 189, 248;
        --tsny-text-soft: #E0F2FE;
        --tsny-pill-bg: linear-gradient(135deg, #0C335E 0%, #071B34 100%);
        --tsny-cta-grad: linear-gradient(135deg, #38BDF8 0%, #0284C7 100%);
        --tsny-cta-text: #051529;
        --tsny-topbar-grad: linear-gradient(90deg, #051326 0%, #0C2E57 48%, #0E4A7A 78%, #06172E 100%);
        --tsny-foil-grad: linear-gradient(90deg, #0B2A4E 0%, #38BDF8 25%, #E0F2FE 50%, #E8BA4E 75%, #0B2A4E 100%);
      }

      body { overflow-x: clip; }

      /* 1. Top Animated Foil Hairline */
      #tsny-top-foil {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 3.5px;
        z-index: 99999;
        pointer-events: none;
        background: var(--tsny-foil-grad);
        background-size: 200% 100%;
        animation: tsnyFoilMove 6.5s linear infinite;
      }
      @keyframes tsnyFoilMove {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
      }

      /* 2. Utility Bar -> Midnight Navy & Starlight Dots */
      .tsny-live-topbar,
      .ts-topbar.tsny-live-topbar,
      .ts-utility-bar.tsny-live-topbar {
        position: relative !important;
        background: var(--tsny-topbar-grad) !important;
        border-bottom: 1.5px solid rgba(var(--tsny-accent-rgb), 0.72) !important;
        box-shadow: 0 4px 16px rgba(7, 17, 32, 0.34) !important;
        overflow: visible !important;
      }
      .tsny-live-topbar a, .tsny-live-topbar span {
        color: #F8FAFC !important;
      }
      #tsny-star-lights {
        position: absolute;
        left: 0; right: 0; bottom: -5px;
        height: 8px;
        display: flex;
        justify-content: space-around;
        align-items: center;
        pointer-events: none;
        z-index: 5;
      }
      .tsny-spark-dot {
        width: 5px; height: 5px; border-radius: 50%;
        animation: tsnyTwinkle 2.6s ease-in-out infinite;
      }
      .tsny-spark-dot.gold { background: #F6CF65; box-shadow: 0 0 8px #F6CF65; }
      .tsny-spark-dot.azure { background: #38BDF8; box-shadow: 0 0 8px #38BDF8; animation-delay: 0.7s; }
      .tsny-spark-dot.white { background: #FFFFFF; box-shadow: 0 0 8px #FFFFFF; animation-delay: 1.4s; }
      @keyframes tsnyTwinkle {
        0%, 100% { opacity: 0.35; transform: scale(0.8); }
        50% { opacity: 1; transform: scale(1.25); }
      }
      .tsny-topbar-fx {
        margin-left: 10px !important;
        padding: 3px 10px !important;
        border-radius: 999px !important;
        background: rgba(var(--tsny-accent-rgb), 0.16) !important;
        border: 1px solid rgba(var(--tsny-accent-rgb), 0.58) !important;
        color: var(--tsny-accent-bright) !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.03em !important;
        cursor: pointer !important;
        line-height: 1.35 !important;
        transition: all 0.2s ease !important;
      }
      .tsny-topbar-fx:hover {
        background: rgba(var(--tsny-accent-rgb), 0.3) !important;
      }

      /* 3. Header Greeting Pill */
      .tsny-header-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        margin-left: 10px !important;
        padding: 5px 12px !important;
        border-radius: 999px !important;
        background: var(--tsny-pill-bg) !important;
        border: 1px solid rgba(var(--tsny-accent-rgb), 0.65) !important;
        color: var(--tsny-accent-bright) !important;
        font-size: 11.5px !important;
        font-weight: 700 !important;
        letter-spacing: 0.04em !important;
        cursor: pointer !important;
        white-space: nowrap !important;
        box-shadow: 0 4px 12px rgba(7, 17, 32, 0.18) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
      }
      .tsny-header-pill:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 6px 18px rgba(var(--tsny-accent-rgb), 0.32) !important;
      }

      /* 4. Hero Pill */
      .tsny-hero-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 10px !important;
        margin: 0 0 16px !important;
        padding: 7px 16px !important;
        border-radius: 999px !important;
        background: var(--tsny-pill-bg) !important;
        border: 1px solid rgba(var(--tsny-accent-rgb), 0.72) !important;
        color: var(--tsny-accent-bright) !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        letter-spacing: 0.03em !important;
        cursor: pointer !important;
        box-shadow: 0 8px 24px rgba(7, 17, 32, 0.25) !important;
        transition: transform 0.22s ease, border-color 0.22s ease !important;
      }
      .tsny-hero-pill:hover {
        transform: translateY(-2px) !important;
        border-color: var(--tsny-accent-bright) !important;
      }

      /* 5. Full-Bleed Interactive New Year 2027 Gala Band */
      .tsny-gala-band {
        position: relative;
        width: 100%;
        overflow: hidden;
        background:
          radial-gradient(circle at 82% 24%, rgba(var(--tsny-accent-rgb), 0.22), transparent 44%),
          radial-gradient(circle at 14% 85%, rgba(56, 189, 248, 0.14), transparent 42%),
          linear-gradient(135deg, var(--tsny-bg-1) 0%, var(--tsny-bg-2) 55%, var(--tsny-bg-3) 100%);
        border-top: 1.5px solid rgba(var(--tsny-accent-rgb), 0.45);
        border-bottom: 1.5px solid rgba(var(--tsny-accent-rgb), 0.45);
        padding: 46px 20px;
        color: #FFFFFF;
        cursor: crosshair;
      }
      .tsny-gala-grid-bg {
        position: absolute;
        inset: 0;
        background-image:
          linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
          linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
        background-size: 42px 42px;
        pointer-events: none;
      }
      .tsny-gala-inner {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 32px;
        align-items: center;
      }
      .tsny-brand-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 14px;
      }
      .tsny-logo-badge {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #FFFFFF;
        padding: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid rgba(var(--tsny-accent-rgb), 0.85);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.28);
        flex-shrink: 0;
      }
      .tsny-logo-badge img {
        width: 100%; height: 100%; object-fit: contain; display: block;
      }
      .tsny-kicker {
        font-size: 11.5px !important;
        font-weight: 700 !important;
        letter-spacing: 0.14em !important;
        text-transform: uppercase !important;
        color: var(--tsny-accent-bright) !important;
        margin: 0 !important;
      }
      .tsny-gala-title, .tsny-gala-band h2.tsny-gala-title, #tsny-modal h2.tsny-gala-title {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-size: clamp(32px, 4vw, 48px) !important;
        font-weight: 700 !important;
        line-height: 1.08 !important;
        color: #FFFFFF !important;
        margin: 0 0 12px !important;
        letter-spacing: -0.01em !important;
      }
      .tsny-gala-title em {
        font-style: italic !important;
        background: linear-gradient(115deg, var(--tsny-accent) 0%, var(--tsny-accent-bright) 52%, var(--tsny-accent) 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent !important;
        -webkit-text-fill-color: transparent !important;
      }
      .tsny-gala-copy {
        font-size: 15px !important;
        line-height: 1.65 !important;
        color: var(--tsny-text-soft) !important;
        margin: 0 0 20px !important;
        max-width: 600px !important;
      }
      .tsny-switcher-row {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        margin-bottom: 18px;
      }
      .tsny-theme-btn {
        border: none !important;
        border-radius: 999px !important;
        padding: 6px 14px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        cursor: pointer !important;
        background: transparent !important;
        color: #CBD5E1 !important;
        transition: all 0.2s ease !important;
      }
      .tsny-theme-btn.active {
        background: var(--tsny-cta-grad) !important;
        color: var(--tsny-cta-text) !important;
        box-shadow: 0 4px 12px rgba(var(--tsny-accent-rgb), 0.35) !important;
      }
      .tsny-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
      }
      .tsny-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        padding: 11px 20px !important;
        border-radius: 10px !important;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        cursor: pointer !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
      }
      .tsny-btn:hover { transform: translateY(-2px) !important; }
      .tsny-btn-primary {
        background: var(--tsny-cta-grad) !important;
        color: var(--tsny-cta-text) !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
        box-shadow: 0 8px 22px rgba(var(--tsny-accent-rgb), 0.3) !important;
      }
      .tsny-btn-outline {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #FFFFFF !important;
        border: 1px solid rgba(var(--tsny-accent-rgb), 0.55) !important;
      }
      .tsny-tap-hint {
        margin-top: 14px;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.68);
        letter-spacing: 0.02em;
      }

      /* Interactive 2027 Division Explorer Card */
      .tsny-explorer-card {
        background: rgba(6, 14, 28, 0.68);
        border: 1px solid rgba(var(--tsny-accent-rgb), 0.42);
        border-radius: 18px;
        padding: 22px;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 18px 46px rgba(0, 0, 0, 0.35);
        cursor: default;
      }
      .tsny-year-display {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
      }
      .tsny-year-num {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-size: 46px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        background: linear-gradient(120deg, var(--tsny-accent) 0%, var(--tsny-accent-bright) 50%, var(--tsny-accent) 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent !important;
        -webkit-text-fill-color: transparent !important;
      }
      .tsny-year-tag {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--tsny-accent-bright);
        text-align: right;
      }
      .tsny-tabs {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        margin-bottom: 14px;
      }
      .tsny-tab {
        padding: 8px 10px !important;
        border-radius: 10px !important;
        background: rgba(255, 255, 255, 0.06) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        color: #E2E8F0 !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        cursor: pointer !important;
        text-align: left !important;
        transition: all 0.2s ease !important;
      }
      .tsny-tab.active {
        background: rgba(var(--tsny-accent-rgb), 0.2) !important;
        border-color: rgba(var(--tsny-accent-rgb), 0.85) !important;
        color: #FFFFFF !important;
      }
      .tsny-tab-panel {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        padding: 14px 16px;
      }
      .tsny-tab-panel h3 {
        margin: 0 0 6px !important;
        font-size: 15.5px !important;
        font-weight: 700 !important;
        color: var(--tsny-accent-bright) !important;
      }
      .tsny-tab-panel p {
        margin: 0 0 10px !important;
        font-size: 13px !important;
        line-height: 1.55 !important;
        color: #E2E8F0 !important;
      }
      .tsny-tab-link {
        font-size: 12.5px !important;
        font-weight: 700 !important;
        color: var(--tsny-accent) !important;
        text-decoration: none !important;
      }
      .tsny-oems-strip {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 11px;
        color: #CBD5E1;
        line-height: 1.5;
      }
      .tsny-oems-strip strong { color: var(--tsny-accent-bright); }

      /* 6. Ambient Fireworks Canvas (Below Header) */
      #tsny-fw-canvas {
        position: fixed;
        top: 108px;
        left: 0;
        width: 100vw;
        height: calc(100vh - 108px);
        z-index: 9998;
        pointer-events: none;
        transition: opacity 0.3s ease;
      }
      body.tsny-fx-paused #tsny-fw-canvas { opacity: 0; }

      /* 7. Skyline Footer Crown */
      .tsny-footer-skyline {
        display: block;
        width: 100%;
        height: 54px;
        margin-bottom: -1px;
        background: transparent;
      }

      /* 8. Interactive Official Greeting Card Modal */
      #tsny-modal {
        position: fixed;
        inset: 0;
        z-index: 1000001;
        background: rgba(4, 10, 22, 0.84);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
      }
      #tsny-modal.open { display: flex; }
      .tsny-modal-shell {
        position: relative;
        max-width: 1040px;
        width: 100%;
        max-height: 92vh;
        overflow-y: auto;
        background: linear-gradient(145deg, var(--tsny-bg-1) 0%, var(--tsny-bg-2) 100%);
        border: 1.5px solid rgba(var(--tsny-accent-rgb), 0.65);
        border-radius: 22px;
        box-shadow: 0 32px 90px rgba(0, 0, 0, 0.6);
        display: grid;
        grid-template-columns: 1.25fr 0.95fr;
      }
      .tsny-modal-close {
        position: absolute;
        top: 14px; right: 14px;
        z-index: 5;
        width: 38px; height: 38px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(7, 17, 32, 0.82);
        color: #FFFFFF;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
      }
      .tsny-modal-close:hover { background: var(--tsny-accent-deep); }
      .tsny-modal-canvas-col {
        background: #040B16;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 12px;
        border-right: 1px solid rgba(var(--tsny-accent-rgb), 0.3);
      }
      #tsnyCardCanvas {
        width: 100%;
        height: auto;
        border-radius: 12px;
        border: 1px solid rgba(var(--tsny-accent-rgb), 0.45);
        box-shadow: 0 12px 34px rgba(0, 0, 0, 0.5);
        display: block;
      }
      .tsny-modal-body {
        padding: 32px 28px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: #FFFFFF;
      }

      @media (max-width: 900px) {
        .tsny-gala-inner, .tsny-modal-shell { grid-template-columns: 1fr; }
        .tsny-modal-canvas-col { border-right: none; border-bottom: 1px solid rgba(var(--tsny-accent-rgb), 0.3); }
        #tsny-fw-canvas { top: 68px; height: calc(100vh - 68px); }
      }
      @media (max-width: 640px) {
        .tsny-header-pill { display: none !important; }
      }
      @media (prefers-reduced-motion: reduce) {
        #tsny-fw-canvas, #tsny-top-foil, .tsny-spark-dot { animation: none !important; }
        #tsny-fw-canvas { display: none !important; }
      }
    </style>
    <?php
}, 94);

add_action('wp_footer', function () {
    if (is_admin() || !ts_is_newyear_2027_active()) {
        return;
    }
    $logo_url    = home_url('/wp-content/uploads/2025/04/Untitled-design-1-300x300.png');
    $contact_url = home_url('/contact-us/');
    $is_home     = is_front_page() || is_page(6);
    ?>
    <div id="tsny-top-foil" aria-hidden="true"></div>
    <canvas id="tsny-fw-canvas" aria-hidden="true"></canvas>

    <!-- Full-Bleed Interactive New Year 2027 Gala Band Template -->
    <template id="tsny-gala-tpl">
      <section class="tsny-gala-band" id="tsnyGalaBand" aria-label="Happy New Year 2027 — Techno Services Engineering Systems Pvt. Ltd.">
        <div class="tsny-gala-grid-bg" aria-hidden="true"></div>
        <div class="tsny-gala-inner">
          <div>
            <div class="tsny-brand-row">
              <span class="tsny-logo-badge"><img src="<?php echo esc_url($logo_url); ?>" alt="Techno Services" /></span>
              <div>
                <p class="tsny-kicker">Happy New Year 2027 &middot; Concept to Commissioning</p>
                <div style="font-size:12px;color:#CBD5E1;">Est. 2007 &bull; Kolkata HQ &bull; Guwahati Branch &bull; Maheshtala Works</div>
              </div>
            </div>

            <h2 class="tsny-gala-title">Engineering a Resilient <em>2027</em> Together</h2>
            <p class="tsny-gala-copy">
              Wishing our industrial clients, OEM principals, and engineering partners across Eastern &amp; North-East India a prosperous New Year. Thank you for partnering with <strong>Techno Services Engineering Systems Pvt. Ltd.</strong> across Pumping, Treatment, Power Transmission, and Smart Solar Water.
            </p>

            <div class="tsny-switcher-row" role="group" aria-label="Select New Year 2027 Visual Theme">
              <button type="button" class="tsny-theme-btn active" data-tsny-theme="gold">&#10024; Classic Gold</button>
              <button type="button" class="tsny-theme-btn" data-tsny-theme="azure">&#9889; Hydro-Azure</button>
            </div>

            <div class="tsny-actions">
              <button type="button" class="tsny-btn tsny-btn-primary" id="tsnyGalaOpenBtn">Open &amp; Download 2027 Card</button>
              <a class="tsny-btn tsny-btn-outline" href="<?php echo esc_url($contact_url); ?>">Plan 2027 Projects &rarr;</a>
            </div>
            <div class="tsny-tap-hint">&#10022; Interactive: Click or tap anywhere on this banner to launch celebratory fireworks.</div>
          </div>

          <div class="tsny-explorer-card" id="tsnyExplorerCard">
            <div class="tsny-year-display">
              <span class="tsny-year-num">2027</span>
              <span class="tsny-year-tag">Interactive 2027<br/>Division Focus</span>
            </div>
            <div class="tsny-tabs" role="tablist" aria-label="Techno Services 2027 Divisions">
              <button type="button" class="tsny-tab active" role="tab" aria-selected="true" data-tsny-tab="pumping">Pumping Systems</button>
              <button type="button" class="tsny-tab" role="tab" aria-selected="false" data-tsny-tab="treatment">Water &amp; Smart Solar</button>
              <button type="button" class="tsny-tab" role="tab" aria-selected="false" data-tsny-tab="power">Power &amp; Drives</button>
              <button type="button" class="tsny-tab" role="tab" aria-selected="false" data-tsny-tab="milestones">2026 Highlights</button>
            </div>
            <div class="tsny-tab-panel" id="tsnyTabPanel">
              <h3 id="tsnyTabTitle">Case-Specific Industrial &amp; Building Pumping</h3>
              <p id="tsnyTabDesc">Engineered river water intake, slurry &amp; ash handling, HT/LT mine dewatering, hydropneumatic boosters, and HVAC pumping sized case-by-case by our engineers.</p>
              <a class="tsny-tab-link" id="tsnyTabLink" href="<?php echo esc_url(home_url('/pumping/')); ?>">Explore Pumping Division &rarr;</a>
            </div>
            <div class="tsny-oems-strip">
              <strong>7 Authorized OEMs:</strong> Grundfos &bull; Ion Exchange &bull; Aqua Machineries &bull; SAM Turbo &bull; Premium Transmission &bull; WEG / Marathon Motors &bull; Bharat Bijlee
            </div>
          </div>
        </div>
      </section>
    </template>

    <!-- Interactive Official Greeting Card Modal -->
    <div id="tsny-modal" role="dialog" aria-modal="true" aria-label="Happy New Year 2027 from Techno Services">
      <div class="tsny-modal-shell">
        <button type="button" class="tsny-modal-close" id="tsnyModalClose" aria-label="Close">&times;</button>
        <div class="tsny-modal-canvas-col">
          <canvas id="tsnyCardCanvas" width="1200" height="675"></canvas>
          <div class="tsny-switcher-row" style="margin:0;" role="group" aria-label="Preview Card Theme">
            <button type="button" class="tsny-theme-btn active" data-tsny-theme="gold">Option 01 &middot; Classic Gold</button>
            <button type="button" class="tsny-theme-btn" data-tsny-theme="azure">Option 02 &middot; Hydro-Azure</button>
          </div>
        </div>
        <div class="tsny-modal-body">
          <p class="tsny-kicker" style="margin-bottom:8px !important;">Official New Year Greeting &middot; Jan 2027</p>
          <h2 class="tsny-gala-title" style="font-size:36px !important;">Concept to Commissioning &mdash; <em>Ready for 2027</em></h2>
          <p class="tsny-gala-copy" style="font-size:14.5px !important;">
            Thank you for trusting Techno Services Engineering Systems Pvt. Ltd. Switch between <strong>Classic Gold</strong> and <strong>Hydro-Azure</strong> to preview and download our crisp official 2027 card featuring the original Techno Services emblem.
          </p>
          <div class="tsny-actions">
            <button type="button" class="tsny-btn tsny-btn-primary" id="tsnyDownloadPng">Download PNG Card &darr;</button>
            <a class="tsny-btn tsny-btn-outline" href="<?php echo esc_url($contact_url); ?>">Plan 2027 Projects &rarr;</a>
          </div>
        </div>
      </div>
    </div>

    <script id="ts-newyear-2027-js" data-no-optimize="1" data-no-defer="1" data-cfasync="false">
      (function () {
        var CUTOFF = Date.parse('2027-01-07T23:59:59+05:30');
        if (Date.now() > CUTOFF) return;

        var LOGO_URL = <?php echo wp_json_encode($logo_url); ?>;
        var BASE_URL = <?php echo wp_json_encode(home_url('/')); ?>;
        var IS_HOME  = <?php echo $is_home ? 'true' : 'false'; ?>;

        var modal   = document.getElementById('tsny-modal');
        var paused  = localStorage.getItem('tsny_2027_paused') === '1';
        var theme   = localStorage.getItem('tsny_2027_theme') === 'azure' ? 'azure' : 'gold';
        var logoImg = null;

        var TAB_DATA = {
          pumping: {
            title: 'Case-Specific Industrial & Building Pumping',
            desc: 'Engineered river water intake, slurry & ash handling, HT/LT mine dewatering, hydropneumatic boosters, and HVAC pumping sized case-by-case by our engineers.',
            link: BASE_URL + 'pumping/',
            cta: 'Explore Pumping Division \u2192'
          },
          treatment: {
            title: 'WTP, High-Recovery RO, ETP/STP & Dawn-to-Dusk Solar Water',
            desc: 'Battery-free 24VDC Solar RO skids, Auto-Backwash Iron Removal Filters (Fe < 0.5 ppm), and industrial water recycling commissioned across Eastern & NE India.',
            link: BASE_URL + 'renewable-energy-products/',
            cta: 'Explore Water & Solar Systems \u2192'
          },
          power: {
            title: 'HT/LT Motors, Industrial Gearboxes & VFD Automation',
            desc: 'High-efficiency IE3/IE5 drives, HT motors up to 11 kV, precision gearboxes, and VFD/PLC control panels engineered for reliability and lower lifecycle energy cost.',
            link: BASE_URL + 'power-transmission/',
            cta: 'Explore Power Transmission \u2192'
          },
          milestones: {
            title: '2026 Momentum Carrying Into 2027',
            desc: 'From DST/Visva-Bharati solar community water handovers and industrial retrofits to internal team Accountability workshops—ready to support your 2027 plant roadmap.',
            link: BASE_URL + 'projects/',
            cta: 'Inspect Executed Projects \u2192'
          }
        };

        function applyTheme(next) {
          theme = next === 'azure' ? 'azure' : 'gold';
          localStorage.setItem('tsny_2027_theme', theme);
          document.body.classList.toggle('tsny-theme-azure', theme === 'azure');
          document.querySelectorAll('[data-tsny-theme]').forEach(function (btn) {
            btn.classList.toggle('active', btn.getAttribute('data-tsny-theme') === theme);
          });
          drawOfficialCard();
        }

        function syncFx() {
          document.body.classList.toggle('tsny-fx-paused', paused);
          var b = document.getElementById('tsnyTopFxBtn');
          if (b) {
            b.style.opacity = paused ? '0.6' : '1';
            b.textContent = paused ? '\u2728 Fireworks Off' : '\u2728 Fireworks On';
          }
        }

        function openModal() {
          if (!modal) return;
          modal.classList.add('open');
          drawOfficialCard();
        }
        function closeModal() {
          if (modal) modal.classList.remove('open');
        }

        // Preload original same-origin Techno Services logo for crisp canvas card export
        (function preloadLogo() {
          var img = new Image();
          img.crossOrigin = 'anonymous';
          img.onload = function () {
            logoImg = img;
            drawOfficialCard();
          };
          img.src = LOGO_URL;
        })();

        function drawOfficialCard() {
          var c = document.getElementById('tsnyCardCanvas');
          if (!c) return;
          var ctx = c.getContext('2d');
          if (!ctx) return;
          var W = c.width, H = c.height;
          var isAzure = theme === 'azure';

          var bg = ctx.createLinearGradient(0, 0, W, H);
          if (isAzure) {
            bg.addColorStop(0, '#051326');
            bg.addColorStop(0.55, '#0B2B52');
            bg.addColorStop(1, '#10497D');
          } else {
            bg.addColorStop(0, '#060F1D');
            bg.addColorStop(0.55, '#0F223F');
            bg.addColorStop(1, '#1A2D49');
          }
          ctx.fillStyle = bg;
          ctx.fillRect(0, 0, W, H);

          // Subtle blueprint grid
          ctx.strokeStyle = 'rgba(255,255,255,0.035)';
          ctx.lineWidth = 1;
          for (var gx = 0; gx < W; gx += 48) { ctx.beginPath(); ctx.moveTo(gx, 0); ctx.lineTo(gx, H); ctx.stroke(); }
          for (var gy = 0; gy < H; gy += 48) { ctx.beginPath(); ctx.moveTo(0, gy); ctx.lineTo(W, gy); ctx.stroke(); }

          // Radial celebration glow behind 2027
          var glow = ctx.createRadialGradient(890, 295, 24, 890, 295, 320);
          glow.addColorStop(0, isAzure ? 'rgba(56, 189, 248, 0.34)' : 'rgba(232, 186, 78, 0.34)');
          glow.addColorStop(1, 'rgba(0, 0, 0, 0)');
          ctx.fillStyle = glow;
          ctx.fillRect(0, 0, W, H);

          // Outer architectural border
          ctx.strokeStyle = isAzure ? 'rgba(56, 189, 248, 0.55)' : 'rgba(232, 186, 78, 0.58)';
          ctx.lineWidth = 2.5;
          ctx.strokeRect(24, 24, W - 48, H - 48);

          // Vector fireworks accents (right side)
          function drawStarburst(cx, cy, r, rays, col) {
            ctx.save();
            ctx.strokeStyle = col;
            ctx.lineWidth = 1.8;
            for (var i = 0; i < rays; i++) {
              var a = (Math.PI * 2 * i) / rays;
              ctx.beginPath();
              ctx.moveTo(cx + Math.cos(a) * (r * 0.25), cy + Math.sin(a) * (r * 0.25));
              ctx.lineTo(cx + Math.cos(a) * r, cy + Math.sin(a) * r);
              ctx.stroke();
            }
            ctx.restore();
          }
          drawStarburst(745, 130, 56, 18, isAzure ? 'rgba(186,230,253,0.55)' : 'rgba(255,240,190,0.55)');
          drawStarburst(1035, 145, 68, 22, isAzure ? 'rgba(56,189,248,0.5)' : 'rgba(232,186,78,0.55)');
          drawStarburst(1080, 445, 42, 14, isAzure ? 'rgba(232,186,78,0.45)' : 'rgba(186,230,253,0.4)');

          // Original TS Logo inside clean rounded white badge
          ctx.save();
          var lx = 64, ly = 60, ls = 76;
          ctx.fillStyle = '#FFFFFF';
          ctx.beginPath();
          ctx.roundRect(lx, ly, ls, ls, 14);
          ctx.fill();
          ctx.strokeStyle = isAzure ? '#38BDF8' : '#E8BA4E';
          ctx.lineWidth = 2.5;
          ctx.stroke();
          if (logoImg) {
            ctx.drawImage(logoImg, lx + 6, ly + 6, ls - 12, ls - 12);
          }
          ctx.restore();

          // Company Header next to original logo
          ctx.fillStyle = '#FFFFFF';
          ctx.font = '800 24px system-ui, -apple-system, Segoe UI, sans-serif';
          ctx.fillText('TECHNO SERVICES', 158, 94);
          ctx.fillStyle = isAzure ? '#BAE6FD' : '#F6CF65';
          ctx.font = '600 13.5px system-ui, -apple-system, Segoe UI, sans-serif';
          ctx.fillText('ENGINEERING SYSTEMS PVT. LTD.', 158, 120);

          // Kicker & Main Headline
          ctx.fillStyle = isAzure ? '#7DD3FC' : '#F6CF65';
          ctx.font = '700 14px system-ui, -apple-system, Segoe UI, sans-serif';
          ctx.fillText('CONCEPT TO COMMISSIONING  \u2022  EST. 2007', 64, 212);

          ctx.fillStyle = '#FFFFFF';
          ctx.font = '700 54px Georgia, serif';
          ctx.fillText('Happy New Year', 64, 278);

          ctx.fillStyle = isAzure ? '#38BDF8' : '#F6CF65';
          ctx.font = '700 24px system-ui, -apple-system, Segoe UI, sans-serif';
          ctx.fillText('Engineering Industrial & Infrastructure Progress', 64, 326);

          ctx.fillStyle = '#E2E8F0';
          ctx.font = '400 17.5px system-ui, -apple-system, Segoe UI, sans-serif';
          var copyLines = [
            'Wishing our clients, OEM partners, and engineering teams',
            'across Eastern & North-East India a prosperous 2027.',
            'Pumping  \u2022  Water Treatment  \u2022  Power Drives  \u2022  Smart Solar'
          ];
          copyLines.forEach(function (line, idx) {
            ctx.fillText(line, 64, 376 + idx * 30);
          });

          // Large 2027 Monumental Display
          var yGrad = ctx.createLinearGradient(680, 210, 1110, 390);
          if (isAzure) {
            yGrad.addColorStop(0, '#BAE6FD');
            yGrad.addColorStop(0.5, '#FFFFFF');
            yGrad.addColorStop(1, '#38BDF8');
          } else {
            yGrad.addColorStop(0, '#F6CF65');
            yGrad.addColorStop(0.5, '#FFF5D1');
            yGrad.addColorStop(1, '#D49B2A');
          }
          ctx.fillStyle = yGrad;
          ctx.font = '700 176px Georgia, serif';
          ctx.fillText('2027', 704, 368);

          // Decorative Orbital Sweep
          ctx.save();
          ctx.strokeStyle = isAzure ? 'rgba(56,189,248,0.65)' : 'rgba(246,207,101,0.65)';
          ctx.lineWidth = 2.5;
          ctx.beginPath();
          ctx.ellipse(905, 315, 225, 66, -0.18, 0, Math.PI * 2);
          ctx.stroke();
          ctx.restore();

          // Bottom Footer Bar (OEMs + Hubs)
          ctx.strokeStyle = 'rgba(255,255,255,0.16)';
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.moveTo(64, 545);
          ctx.lineTo(W - 64, 545);
          ctx.stroke();

          ctx.fillStyle = isAzure ? '#7DD3FC' : '#F6CF65';
          ctx.font = '700 12.5px system-ui, -apple-system, Segoe UI, sans-serif';
          ctx.fillText('AUTHORIZED OEMs:', 64, 578);
          ctx.fillStyle = '#E2E8F0';
          ctx.font = '500 13px system-ui, -apple-system, Segoe UI, sans-serif';
          ctx.fillText('Grundfos \u2022 Ion Exchange \u2022 Aqua Machineries \u2022 SAM Turbo \u2022 Premium Transmission \u2022 WEG/Marathon \u2022 Bharat Bijlee', 212, 578);

          ctx.fillStyle = '#94A3B8';
          ctx.font = '600 13px system-ui, -apple-system, Segoe UI, sans-serif';
          ctx.fillText('Kolkata HQ  \u2022  Guwahati Branch  \u2022  Maheshtala Works   |   www.technoservicesengineering.com', 64, 616);
        }

        // Fireworks Engine (Ambient + Click-to-Launch on Gala Band)
        var fwCanvas = document.getElementById('tsny-fw-canvas');
        var fwCtx = fwCanvas ? fwCanvas.getContext('2d') : null;
        var particles = [];
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function resizeFw() {
          if (!fwCanvas) return;
          fwCanvas.width = window.innerWidth;
          fwCanvas.height = Math.max(200, window.innerHeight - (window.innerWidth < 900 ? 68 : 108));
        }

        function spawnBurst(x, y, count) {
          if (paused || reduceMotion || !fwCanvas) return;
          var colors = theme === 'azure'
            ? ['#38BDF8', '#BAE6FD', '#FFFFFF', '#F6CF65', '#0EA5E9']
            : ['#F6CF65', '#FFF0BE', '#E8BA4E', '#FFFFFF', '#38BDF8'];
          var n = count || 34;
          for (var i = 0; i < n; i++) {
            var angle = (Math.PI * 2 * i) / n + (Math.random() - 0.5) * 0.25;
            var speed = 1.6 + Math.random() * 4.2;
            particles.push({
              x: x,
              y: y,
              vx: Math.cos(angle) * speed,
              vy: Math.sin(angle) * speed - 0.4,
              alpha: 1,
              decay: 0.013 + Math.random() * 0.012,
              size: 1.6 + Math.random() * 2.2,
              color: colors[Math.floor(Math.random() * colors.length)]
            });
          }
          if (particles.length > 260) {
            particles.splice(0, particles.length - 260);
          }
        }

        if (fwCanvas && fwCtx && !reduceMotion) {
          resizeFw();
          window.addEventListener('resize', resizeFw, { passive: true });
          // Gentle welcome bursts
          setTimeout(function () { spawnBurst(window.innerWidth * 0.78, 130, 32); }, 550);
          setTimeout(function () { spawnBurst(window.innerWidth * 0.22, 170, 26); }, 1400);
          // Periodic subtle celebration burst every 5.2s while visible
          setInterval(function () {
            if (!paused && !document.hidden && particles.length < 40) {
              spawnBurst(
                window.innerWidth * (0.14 + Math.random() * 0.72),
                60 + Math.random() * Math.min(260, fwCanvas.height * 0.45),
                26
              );
            }
          }, 5200);

          (function loop() {
            fwCtx.clearRect(0, 0, fwCanvas.width, fwCanvas.height);
            if (!paused) {
              for (var i = particles.length - 1; i >= 0; i--) {
                var p = particles[i];
                p.x += p.vx;
                p.y += p.vy;
                p.vy += 0.045;
                p.vx *= 0.985;
                p.alpha -= p.decay;
                if (p.alpha <= 0) {
                  particles.splice(i, 1);
                  continue;
                }
                fwCtx.globalAlpha = Math.max(0, p.alpha);
                fwCtx.fillStyle = p.color;
                fwCtx.beginPath();
                fwCtx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                fwCtx.fill();
              }
              fwCtx.globalAlpha = 1;
            }
            requestAnimationFrame(loop);
          })();
        }

        function applyLiveNewYearTheme() {
          // A. Top Utility Bar
          var topbar = null;
          document.querySelectorAll('div, section, nav, header').forEach(function (el) {
            var r = el.getBoundingClientRect();
            if (r.top >= -4 && r.top <= 18 && r.height >= 24 && r.height <= 68 && r.width > window.innerWidth * 0.85) {
              var txt = el.textContent || '';
              if (txt.indexOf('Est. 2007') !== -1 || txt.indexOf('98316') !== -1) {
                topbar = el;
              }
            }
          });
          if (topbar && !topbar.classList.contains('tsny-live-topbar')) {
            topbar.classList.add('tsny-live-topbar');
            var lights = document.createElement('div');
            lights.id = 'tsny-star-lights';
            lights.setAttribute('aria-hidden', 'true');
            var palette = ['gold', 'azure', 'white'];
            var count = window.innerWidth < 768 ? 14 : 32;
            for (var i = 0; i < count; i++) {
              var sp = document.createElement('span');
              sp.className = 'tsny-spark-dot ' + palette[i % palette.length];
              lights.appendChild(sp);
            }
            topbar.appendChild(lights);

            var linkedinLink = Array.prototype.find.call(topbar.querySelectorAll('a'), function (a) {
              return /linkedin/i.test(a.textContent || '');
            });
            if (linkedinLink && linkedinLink.parentNode && !document.getElementById('tsnyTopFxBtn')) {
              var fxBtn = document.createElement('button');
              fxBtn.type = 'button';
              fxBtn.id = 'tsnyTopFxBtn';
              fxBtn.className = 'tsny-topbar-fx';
              fxBtn.addEventListener('click', function () {
                paused = !paused;
                localStorage.setItem('tsny_2027_paused', paused ? '1' : '0');
                syncFx();
              });
              linkedinLink.parentNode.appendChild(fxBtn);
              syncFx();
            }
          }

          // B. Sticky Main Header + Clickable Happy 2027 Pill
          var header = null;
          document.querySelectorAll('header, nav, div').forEach(function (el) {
            if (el === topbar || (topbar && el.contains(topbar))) return;
            var r = el.getBoundingClientRect();
            if (r.top >= -5 && r.top <= 115 && r.height >= 48 && r.height <= 115 && r.width > window.innerWidth * 0.85) {
              var txt = el.textContent || '';
              if (txt.indexOf('Solutions') !== -1 && txt.indexOf('Partner Brands') !== -1) {
                header = el;
              }
            }
          });
          if (header && !header.querySelector('.tsny-header-pill')) {
            var brandLink = header.querySelector('a');
            if (brandLink && brandLink.parentNode) {
              var hBtn = document.createElement('button');
              hBtn.type = 'button';
              hBtn.className = 'tsny-header-pill';
              hBtn.setAttribute('aria-label', 'Open Official New Year 2027 Greeting Card');
              hBtn.innerHTML = '<span>&#10024; Happy 2027</span>';
              hBtn.addEventListener('click', openModal);
              brandLink.parentNode.insertBefore(hBtn, brandLink.nextSibling);
            }
          }

          // C. Hero Pill (Zero layout breakage)
          var h1 = document.querySelector('h1');
          var hero = null;
          var cur = h1 ? h1.parentElement : null;
          while (cur && cur !== document.body && cur !== document.documentElement) {
            var cr = cur.getBoundingClientRect();
            if (cur.tagName !== 'MAIN' && cur.id !== 'page' && cur.id !== 'content' && cr.height > 260 && cr.height < 1300) {
              hero = cur;
              if (cr.width >= window.innerWidth * 0.96) break;
            }
            cur = cur.parentElement;
          }
          if (h1 && hero && !hero.querySelector('.tsny-hero-pill')) {
            var pill = document.createElement('button');
            pill.type = 'button';
            pill.className = 'tsny-hero-pill';
            pill.innerHTML = '<span>&#10024; Happy New Year 2027 &middot; Concept to Commissioning</span><span>&rarr;</span>';
            pill.addEventListener('click', openModal);
            if (h1.parentNode) h1.parentNode.insertBefore(pill, h1.parentNode.firstChild);
          }

          // D. Keep Quick Enquiry cleanly aligned beside Techno AI on Bottom-Left
          function findVisibleCornerPill(regex) {
            var best = null;
            document.querySelectorAll('button, a, div, aside').forEach(function (el) {
              var txt = (el.textContent || '').trim();
              if (!txt || txt.length > 70 || !regex.test(txt)) return;
              var st = getComputedStyle(el);
              if (st.display === 'none' || st.visibility === 'hidden' || parseFloat(st.opacity) === 0) return;
              var r = el.getBoundingClientRect();
              if (r.width < 40 || r.height < 22 || r.height > 110 || r.bottom < window.innerHeight - 150) return;
              var cEl = el, fixedEl = null;
              while (cEl && cEl !== document.body && cEl !== document.documentElement) {
                var cr2 = cEl.getBoundingClientRect();
                if (getComputedStyle(cEl).position === 'fixed' && cr2.height < 140 && cr2.width < 440) {
                  fixedEl = cEl;
                  break;
                }
                cEl = cEl.parentElement;
              }
              if (fixedEl) {
                best = { fixed: fixedEl };
              }
            });
            return best;
          }
          function alignBottomWidgets() {
            var ai = findVisibleCornerPill(/techno ai/i);
            var enq = findVisibleCornerPill(/quick enquiry/i);
            if (ai && enq) {
              var r = ai.fixed.getBoundingClientRect();
              var btm = Math.max(12, Math.round(window.innerHeight - r.bottom));
              if (window.innerWidth >= 640) {
                enq.fixed.style.setProperty('right', 'auto', 'important');
                enq.fixed.style.setProperty('left', Math.round(r.right + 10) + 'px', 'important');
                enq.fixed.style.setProperty('bottom', btm + 'px', 'important');
              }
            }
          }
          alignBottomWidgets();
          setTimeout(alignBottomWidgets, 400);
          setTimeout(alignBottomWidgets, 1400);

          // E. Mount Interactive New Year 2027 Gala Band + Horizon Skyline Crown
          var galaTpl = document.getElementById('tsny-gala-tpl');
          var footer = document.querySelector('footer, #colophon, .site-footer, .ts-footer');
          if (galaTpl && !document.querySelector('.tsny-gala-band')) {
            if (IS_HOME && hero && hero.parentNode) {
              hero.parentNode.insertBefore(galaTpl.content.cloneNode(true), hero.nextSibling);
            } else if (footer && footer.parentNode) {
              footer.parentNode.insertBefore(galaTpl.content.cloneNode(true), footer);
            }
            var gBtn = document.getElementById('tsnyGalaOpenBtn');
            if (gBtn) gBtn.addEventListener('click', openModal);

            var galaBand = document.getElementById('tsnyGalaBand');
            if (galaBand) {
              galaBand.addEventListener('click', function (e) {
                if (e.target && e.target.closest && e.target.closest('button, a, .tsny-explorer-card')) return;
                var topOffset = window.innerWidth < 900 ? 68 : 108;
                spawnBurst(e.clientX, Math.max(30, e.clientY - topOffset), 40);
              });
            }

            document.querySelectorAll('[data-tsny-tab]').forEach(function (tBtn) {
              tBtn.addEventListener('click', function () {
                var key = tBtn.getAttribute('data-tsny-tab');
                var item = TAB_DATA[key];
                if (!item) return;
                document.querySelectorAll('[data-tsny-tab]').forEach(function (b) {
                  var active = b === tBtn;
                  b.classList.toggle('active', active);
                  b.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                var ttl = document.getElementById('tsnyTabTitle');
                var dsc = document.getElementById('tsnyTabDesc');
                var lnk = document.getElementById('tsnyTabLink');
                if (ttl) ttl.textContent = item.title;
                if (dsc) dsc.textContent = item.desc;
                if (lnk) { lnk.href = item.link; lnk.textContent = item.cta; }
              });
            });
          }

          if (footer && !footer.classList.contains('tsny-live-footer')) {
            footer.classList.add('tsny-live-footer');
            var sky = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            sky.setAttribute('class', 'tsny-footer-skyline');
            sky.setAttribute('viewBox', '0 0 1440 54');
            sky.setAttribute('preserveAspectRatio', 'none');
            sky.innerHTML =
              '<path d="M0,40 Q360,12 720,34 T1440,28 L1440,54 L0,54 Z" fill="#0F2340" opacity="0.55"/>' +
              '<path d="M0,46 Q420,26 880,44 T1440,38 L1440,54 L0,54 Z" fill="#071120"/>';
            if (footer.parentNode) footer.parentNode.insertBefore(sky, footer);
          }

          // Bind all Gold / Hydro-Azure theme switcher buttons
          document.querySelectorAll('[data-tsny-theme]').forEach(function (btn) {
            if (btn.dataset.tsnyBound) return;
            btn.dataset.tsnyBound = '1';
            btn.addEventListener('click', function () {
              applyTheme(btn.getAttribute('data-tsny-theme'));
              spawnBurst(window.innerWidth * 0.5, 140, 30);
            });
          });
          applyTheme(theme);
        }

        // Modal controls & Official PNG Card Download
        var closeBtn = document.getElementById('tsnyModalClose');
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (modal) modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });

        var dlBtn = document.getElementById('tsnyDownloadPng');
        if (dlBtn) {
          dlBtn.addEventListener('click', function () {
            var c = document.getElementById('tsnyCardCanvas');
            if (!c) return;
            drawOfficialCard();
            try {
              var a = document.createElement('a');
              a.download = 'Techno-Services-New-Year-2027-' + (theme === 'azure' ? 'Hydro-Azure' : 'Classic-Gold') + '.png';
              a.href = c.toDataURL('image/png');
              a.click();
            } catch (err) {
              alert('Right-click the greeting card preview to save the image.');
            }
          });
        }

        if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', applyLiveNewYearTheme);
        } else {
          applyLiveNewYearTheme();
        }
        window.addEventListener('load', applyLiveNewYearTheme);
      })();
    </script>
    <?php
}, 95);

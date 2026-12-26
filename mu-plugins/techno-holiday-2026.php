<?php
/**
 * Plugin Name: Techno Services — Polished Luxury Christmas 2026 Theme (Auto-Expiring)
 * Description: Sitewide Crimson, Deep Pine, Champagne Gold & Snow White Christmas edition with zero UI collisions. Auto-disables after Dec 31, 2026 23:59:59 IST.
 */

if (!defined('ABSPATH')) {
    exit;
}

function ts_is_christmas_2026_active(): bool {
    try {
        $tz  = new DateTimeZone('Asia/Kolkata');
        $now = new DateTimeImmutable('now', $tz);
        $end = new DateTimeImmutable('2026-12-31 23:59:59', $tz);
        return $now <= $end;
    } catch (Exception $e) {
        return false;
    }
}

add_action('wp_head', function () {
    if (is_admin() || !ts_is_christmas_2026_active()) {
        return;
    }
    $base = 'https://www.technoservicesengineering.com/wp-content/uploads/ts-holiday/';
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&display=swap" />
    <style id="ts-xmas-vivid-2026-css">
      body { overflow-x: clip; }

      /* 1. Top Animated Gold-Ruby-Pine Foil Hairline */
      #tsx-top-foil {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 3.5px;
        z-index: 99999;
        pointer-events: none;
        background: linear-gradient(90deg, #9E1324 0%, #E8BA4E 25%, #FFF0BE 50%, #145B42 75%, #9E1324 100%);
        background-size: 200% 100%;
        animation: tsxFoilMove 6s linear infinite;
      }
      @keyframes tsxFoilMove {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
      }

      /* 2. Utility Bar -> Velvet Crimson & Pine + Twinkling Fairy Lights (Priority 9999) */
      .tsx-live-topbar,
      .ts-topbar.tsx-live-topbar,
      .ts-utility-bar.tsx-live-topbar {
        position: relative !important;
        background: linear-gradient(90deg, #5A0814 0%, #981325 38%, #0E3E2D 76%, #07241A 100%) !important;
        border-bottom: 1.5px solid rgba(232, 186, 78, 0.78) !important;
        box-shadow: 0 4px 16px rgba(90, 8, 20, 0.32) !important;
        overflow: visible !important;
      }
      .tsx-live-topbar a, .tsx-live-topbar span {
        color: #FFF7E6 !important;
      }
      #tsx-fairy-lights {
        position: absolute;
        left: 0; right: 0; bottom: -9px;
        height: 12px;
        display: flex;
        justify-content: space-around;
        align-items: flex-start;
        pointer-events: none;
        z-index: 99990;
      }
      .tsx-light-bulb {
        width: 6px;
        height: 8px;
        border-radius: 50% 50% 55% 55%;
        margin-top: 1px;
        animation: tsxBulbGlow 2.1s ease-in-out infinite alternate;
      }
      .tsx-light-bulb.gold { background: #FFE27A; box-shadow: 0 0 8px #F5C518, 0 0 14px rgba(245,197,24,0.75); }
      .tsx-light-bulb.red  { background: #FF6479; box-shadow: 0 0 8px #E11D48, 0 0 14px rgba(225,29,72,0.75); animation-delay: 0.55s; }
      .tsx-light-bulb.snow { background: #FFFFFF; box-shadow: 0 0 8px #FFFFFF, 0 0 14px rgba(186,230,253,0.85); animation-delay: 1.1s; }
      .tsx-light-bulb.pine { background: #4ADE80; box-shadow: 0 0 8px #10B981, 0 0 14px rgba(16,185,129,0.75); animation-delay: 1.5s; }
      @keyframes tsxBulbGlow {
        0% { opacity: 0.48; transform: scale(0.9); }
        100% { opacity: 1; transform: scale(1.12); }
      }
      .tsx-topbar-fx {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-left: 10px;
        padding: 2px 9px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(232, 186, 78, 0.6);
        color: #FFF0BE !important;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        line-height: 1.4;
        transition: background 0.18s ease, opacity 0.18s ease;
      }
      .tsx-topbar-fx:hover { background: rgba(232, 186, 78, 0.24); }

      /* 3. Main Header, Clickable Wreath Holiday Pill & Ruby CTA */
      .tsx-live-header {
        background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF8 100%) !important;
        border-bottom: 2px solid rgba(232, 186, 78, 0.58) !important;
        box-shadow: 0 8px 26px rgba(90, 8, 20, 0.08) !important;
      }
      .tsx-holly-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: 12px;
        padding: 4px 11px 4px 5px;
        border-radius: 999px;
        background: linear-gradient(135deg, #9E1324 0%, #740D1A 100%);
        color: #FFF0BE !important;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        border: 1px solid rgba(232, 186, 78, 0.78);
        box-shadow: 0 4px 12px rgba(158, 19, 36, 0.24);
        cursor: pointer;
        vertical-align: middle;
        white-space: nowrap;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
      }
      .tsx-holly-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(158, 19, 36, 0.36);
      }
      .tsx-holly-btn img {
        width: 20px;
        height: 20px;
        object-fit: contain;
        border-radius: 50%;
      }

      /* 4. Full-Bleed Hero Makeover (Balanced Above-the-Fold Rhythm) */
      .tsx-live-hero {
        position: relative !important;
        isolation: isolate !important;
        overflow: hidden !important;
        background-color: #120914 !important;
        border-bottom: 3px solid #E8BA4E !important;
      }
      .tsx-live-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background:
          linear-gradient(104deg, rgba(64, 7, 18, 0.86) 0%, rgba(10, 38, 30, 0.76) 46%, rgba(8, 22, 52, 0.56) 76%, rgba(12, 22, 46, 0.44) 100%),
          url('<?php echo esc_url($base . "gala-hero-2026.jpg"); ?>') right center / cover no-repeat;
        pointer-events: none;
      }
      .tsx-live-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background:
          radial-gradient(circle at 18% 22%, rgba(232, 186, 78, 0.20), transparent 44%),
          radial-gradient(circle at 82% 76%, rgba(200, 29, 50, 0.20), transparent 46%);
        pointer-events: none;
      }
      .tsx-hero-xmas-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 10px 0;
        padding: 5px 14px;
        border-radius: 999px;
        background: linear-gradient(90deg, rgba(158, 19, 36, 0.92), rgba(14, 75, 56, 0.92));
        border: 1.5px solid rgba(255, 240, 190, 0.75);
        color: #FFF7DF !important;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.30);
        cursor: pointer;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
      }
      .tsx-hero-xmas-pill:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.42), 0 0 18px rgba(255, 240, 190, 0.4);
      }
      .tsx-hero-cta-ruby {
        background: linear-gradient(135deg, #C81D32 0%, #8E1020 100%) !important;
        color: #FFFFFF !important;
        border: 1.5px solid rgba(255, 240, 190, 0.75) !important;
        box-shadow: 0 10px 24px rgba(158, 19, 36, 0.44) !important;
      }
      .tsx-hero-cta-ruby:hover { filter: brightness(1.08); transform: translateY(-2px); }
      .tsx-hero-cta-pine {
        background: linear-gradient(135deg, rgba(12, 59, 43, 0.92) 0%, rgba(18, 86, 62, 0.92) 100%) !important;
        color: #FFF7E6 !important;
        border: 1.5px solid rgba(232, 186, 78, 0.75) !important;
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.26) !important;
      }
      .tsx-hero-card-gold {
        border: 1.5px solid rgba(232, 186, 78, 0.68) !important;
        box-shadow: 0 24px 56px rgba(0, 0, 0, 0.50), 0 0 28px rgba(232, 186, 78, 0.16), inset 0 2px 0 rgba(255, 240, 190, 0.50) !important;
      }

      
      @media (max-width: 767px) {
        html, body, #page, #content, .site, .site-main {
          max-width: 100vw !important;
          overflow-x: hidden !important;
        }
        .tsx-live-hero {
          margin-top: 0 !important;
          width: 100% !important;
          max-width: 100% !important;
          padding-bottom: 112px !important;
        }
        .tsx-live-hero > *,
        .tsx-live-hero .tsx-hero-card-gold,
        .tsx-gala-wrap,
        .tsx-gala-card {
          max-width: 100% !important;
          min-width: 0 !important;
          width: 100% !important;
          box-sizing: border-box !important;
          transform: none !important;
        }
        .tsx-live-hero [class*="grid"],
        .tsx-live-hero [class*="flex"] {
          flex-wrap: wrap !important;
          grid-template-columns: 1fr !important;
        }
      }

      /* 5. Harmonized Floating Corner Pills (Techno AI & Quick Enquiry) */
      .tsx-corner-ai {
        background: linear-gradient(135deg, rgba(10, 38, 30, 0.92), rgba(7, 24, 46, 0.94)) !important;
        border: 1px solid rgba(232, 186, 78, 0.62) !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.42) !important;
      }
      .tsx-corner-enquiry {
        background: linear-gradient(135deg, #A31426 0%, #6F0C18 100%) !important;
        border: 1.5px solid rgba(255, 240, 190, 0.72) !important;
        color: #FFFFFF !important;
        box-shadow: 0 10px 26px rgba(158, 19, 36, 0.45) !important;
      }

      /* 6. Sitewide Festive Card Accents */
      .ts-s2s-card, .ts-exec-card, .ts-5r-pill, .ts-innov-callout {
        border-top: 4px solid #9E1324 !important;
        box-shadow: 0 12px 30px rgba(92, 9, 21, 0.08), inset 0 2px 0 rgba(255, 255, 255, 0.98) !important;
      }
      .ts-s2s-card:nth-child(even), .ts-exec-card:nth-child(even), .ts-5r-pill:nth-child(even) {
        border-top-color: #0E4B38 !important;
      }
      .ts-s2s-card:nth-child(3n), .ts-exec-card:nth-child(3n) {
        border-top-color: #D49E2A !important;
      }

      /* 7. Full-Bleed Grand Gala Band with Uncropped Garland */
      .tsx-gala-band {
        position: relative;
        z-index: 42;
        width: 100vw !important;
        max-width: 100vw !important;
        margin-left: calc(50% - 50vw) !important;
        margin-right: calc(50% - 50vw) !important;
        box-sizing: border-box !important;
        background: #0D1422 url('<?php echo esc_url($base . 'gala-hero-2026.jpg'); ?>') right center / cover no-repeat;
        color: #FFFFFF;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        overflow: hidden;
        border-top: 3px solid #E8BA4E;
        border-bottom: 3px solid #E8BA4E;
      }
      .tsx-gala-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(94deg, rgba(66, 8, 20, 0.90) 0%, rgba(12, 42, 34, 0.80) 45%, rgba(7, 22, 54, 0.34) 76%, rgba(7, 22, 54, 0.16) 100%);
        pointer-events: none;
      }
      .tsx-gala-garland {
        position: absolute;
        top: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: min(100%, 1440px);
        height: auto;
        z-index: 4;
        pointer-events: none;
        filter: drop-shadow(0 12px 22px rgba(0, 0, 0, 0.55));
      }
      .tsx-gala-inner {
        position: relative;
        z-index: 5;
        max-width: 1220px;
        margin: 0 auto;
        padding: 174px 24px 96px;
        display: grid;
        grid-template-columns: minmax(0, 620px) 1fr;
        gap: 32px;
        align-items: center;
      }
      .tsx-gala-box {
        padding: 36px 38px;
        border-radius: 20px;
        background: linear-gradient(145deg, rgba(84, 10, 24, 0.74), rgba(10, 44, 34, 0.76));
        border: 1.5px solid rgba(232, 186, 78, 0.68);
        box-shadow: 0 28px 70px rgba(0, 0, 0, 0.55), inset 0 1px 0 rgba(255, 240, 190, 0.38);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
      }
      .tsx-gala-eyebrow {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #FFF0BE;
      }
      .tsx-gala-eyebrow img {
        width: 46px;
        height: 46px;
        object-fit: contain;
        filter: drop-shadow(0 4px 10px rgba(0,0,0,0.45));
      }
      .tsx-gala-title, .tsx-gala-band h2.tsx-gala-title, #tsx-modal h2.tsx-gala-title {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-size: clamp(30px, 3.2vw, 45px) !important;
        font-weight: 700 !important;
        line-height: 1.08 !important;
        margin: 0 0 14px !important;
        color: #FFFFFF !important;
        -webkit-text-fill-color: #FFFFFF !important;
        text-shadow: 0 2px 18px rgba(0, 0, 0, 0.45) !important;
      }
      .tsx-gala-title em, .tsx-gala-band h2.tsx-gala-title em, #tsx-modal h2.tsx-gala-title em {
        font-style: italic !important;
        color: #FFE28A !important;
        -webkit-text-fill-color: #FFE28A !important;
      }
      .tsx-gala-copy {
        font-size: 15px;
        line-height: 1.7;
        color: rgba(255, 247, 232, 0.90);
        margin: 0 0 24px;
      }
      .tsx-countdown {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 24px;
      }
      .tsx-cd-box {
        min-width: 72px;
        padding: 10px 12px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.10);
        border: 1px solid rgba(255, 240, 190, 0.45);
        text-align: center;
      }
      .tsx-cd-num {
        display: block;
        font-size: 22px;
        font-weight: 800;
        color: #FFE28A;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
      }
      .tsx-cd-lbl {
        display: block;
        margin-top: 3px;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: rgba(255, 247, 232, 0.78);
      }
      .tsx-actions { display: flex; flex-wrap: wrap; gap: 12px; }
      .tsx-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 22px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
      }
      .tsx-btn-gold {
        background: linear-gradient(135deg, #D9A136 0%, #FFF0BE 55%, #DFAA3E 100%);
        color: #2B070E !important;
        border: none;
        box-shadow: 0 10px 26px rgba(232, 186, 78, 0.38);
      }
      .tsx-btn-gold:hover { transform: translateY(-2px); box-shadow: 0 14px 32px rgba(232, 186, 78, 0.55); }
      .tsx-btn-crimson {
        background: linear-gradient(135deg, #B51628 0%, #820D1B 100%);
        color: #FFFFFF !important;
        border: 1px solid rgba(255, 240, 190, 0.6);
      }
      .tsx-btn-crimson:hover { transform: translateY(-2px); filter: brightness(1.08); }

      /* 8. Snowy Evergreen Footer Crown */
      .tsx-live-footer {
        position: relative !important;
        background: linear-gradient(180deg, #09261D 0%, #071A2F 55%, #1A0810 100%) !important;
        border-top: 3px solid #E8BA4E !important;
      }
      .tsx-footer-skyline {
        display: block;
        width: 100%;
        height: 68px;
        margin-bottom: -2px;
        pointer-events: none;
      }

      /* 9. Atmospheric Snowfall Canvas (Starts Below White Header so Nav Stays Razor-Sharp) */
      #tsx-snow-canvas {
        position: fixed;
        top: 106px;
        left: 0;
        width: 100%;
        height: calc(100vh - 106px);
        pointer-events: none;
        z-index: 99920;
      }
      body.tsx-fx-paused #tsx-snow-canvas { opacity: 0; transition: opacity 0.3s ease; }
      body.tsx-fx-paused .tsx-light-bulb { animation-play-state: paused !important; }

      /* 10. 2-Column Executive Greeting Modal */
      #tsx-modal {
        position: fixed;
        inset: 0;
        z-index: 999999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(24, 6, 12, 0.86);
        backdrop-filter: blur(12px);
      }
      #tsx-modal.open { display: flex; }
      .tsx-modal-shell {
        position: relative;
        width: 100%;
        max-width: 900px;
        max-height: 92vh;
        overflow-y: auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-radius: 22px;
        background: linear-gradient(145deg, #5C0915 0%, #0E3B2C 58%, #071A38 100%);
        border: 2px solid #E8BA4E;
        box-shadow: 0 36px 96px rgba(0, 0, 0, 0.72);
        color: #FFFFFF;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      }
      .tsx-modal-media { background: #0A0E17; border-right: 1px solid rgba(232, 186, 78, 0.45); }
      .tsx-modal-media img { display: block; width: 100%; height: 100%; object-fit: cover; }
      .tsx-modal-body { padding: 36px 32px; display: flex; flex-direction: column; justify-content: center; }
      .tsx-modal-close {
        position: absolute;
        top: 12px; right: 12px;
        z-index: 5;
        width: 36px; height: 36px;
        border-radius: 50%;
        border: 1.5px solid #E8BA4E;
        background: rgba(92, 9, 21, 0.9);
        color: #FFF0BE;
        font-size: 20px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      @media (max-width: 920px) {
        .tsx-gala-inner, .tsx-modal-shell { grid-template-columns: 1fr; }
        .tsx-gala-inner { padding: 92px 18px 54px; }
        .tsx-gala-box { padding: 24px 20px; }
        .tsx-holly-btn span { display: none; }
        .tsx-holly-btn { padding: 3px; margin-left: 8px; }
        #tsx-snow-canvas { top: 68px; height: calc(100vh - 68px); }
      }
      @media (prefers-reduced-motion: reduce) {
        #tsx-snow-canvas, #tsx-top-foil, .tsx-light-bulb { animation: none !important; }
        #tsx-snow-canvas { display: none !important; }
      }
    </style>
    <?php
}, 9999);

add_action('wp_footer', function () {
    if (is_admin() || !ts_is_christmas_2026_active()) {
        return;
    }
    $base       = 'https://www.technoservicesengineering.com/wp-content/uploads/ts-holiday/';
    $garland    = $base . 'garland-2026.png';
    $wreath     = $base . 'wreath-2026.png';
    $flyer_card = $base . 'christmas-2026.png';
    $is_home    = is_front_page() || is_home();
    ?>
    <div id="tsx-top-foil" aria-hidden="true"></div>
    <canvas id="tsx-snow-canvas" aria-hidden="true"></canvas>

    <!-- Grand Gala Section Template -->
    <template id="tsx-gala-tpl">
      <section class="tsx-gala-band" aria-label="Merry Christmas 2026 — Techno Services Engineering Systems Pvt. Ltd.">
        <div class="tsx-gala-scrim" aria-hidden="true"></div>
        <img class="tsx-gala-garland" src="<?php echo esc_url($garland); ?>" alt="" decoding="async" />
        <div class="tsx-gala-inner">
          <div class="tsx-gala-box">
            <div class="tsx-gala-eyebrow">
              <img src="<?php echo esc_url($wreath); ?>" alt="" />
              <span>Merry Christmas &middot; Season&rsquo;s Greetings 2026</span>
            </div>
            <h2 class="tsx-gala-title">Warm Holiday Wishes &amp; <em>Engineering Excellence</em> Into 2027</h2>
            <p class="tsx-gala-copy">
              Wishing our industrial clients, OEM principals, and engineering partners across Eastern &amp; North-East India a joyful Christmas and a prosperous 2027. Thank you for trusting <strong>Techno Services Engineering Systems Pvt. Ltd.</strong> from Source to Solution.
            </p>
            <div class="tsx-countdown" id="tsxCountdown">
              <div class="tsx-cd-box"><span class="tsx-cd-num" data-u="d">06</span><span class="tsx-cd-lbl">Days</span></div>
              <div class="tsx-cd-box"><span class="tsx-cd-num" data-u="h">00</span><span class="tsx-cd-lbl">Hours</span></div>
              <div class="tsx-cd-box"><span class="tsx-cd-num" data-u="m">00</span><span class="tsx-cd-lbl">Mins</span></div>
              <div class="tsx-cd-box"><span class="tsx-cd-num" data-u="s">00</span><span class="tsx-cd-lbl">Secs</span></div>
            </div>
            <div class="tsx-actions">
              <button type="button" class="tsx-btn tsx-btn-gold" id="tsxGalaOpenBtn">View Official Holiday Card</button>
              <a class="tsx-btn tsx-btn-crimson" href="/contact/">Plan 2027 Projects &rarr;</a>
            </div>
          </div>
          <div aria-hidden="true"></div>
        </div>
      </section>
    </template>

    <!-- 2-Column Festive Greeting Modal -->
    <div id="tsx-modal" role="dialog" aria-modal="true" aria-label="Merry Christmas from Techno Services">
      <div class="tsx-modal-shell">
        <button type="button" class="tsx-modal-close" id="tsxModalClose" aria-label="Close">&times;</button>
        <div class="tsx-modal-media">
          <img src="<?php echo esc_url($flyer_card); ?>" alt="Merry Christmas 2026 — Techno Services Engineering Systems Pvt. Ltd." />
        </div>
        <div class="tsx-modal-body">
          <div class="tsx-gala-eyebrow" style="margin-bottom:10px;">
            <img src="<?php echo esc_url($wreath); ?>" alt="" />
            <span>Official Greeting &middot; Dec 2026</span>
          </div>
          <h2 class="tsx-gala-title" style="font-size:34px;">Source to Solution &mdash; <em>Ready for 2027</em></h2>
          <p class="tsx-gala-copy">
            Warm Christmas wishes to our clients, OEM partners, and engineering teams across Kolkata, Guwahati, and Eastern &amp; North-East India.
          </p>
          <p style="font-size:12.5px;font-weight:800;color:#FFE28A;padding-top:12px;margin:0 0 20px;border-top:1px solid rgba(232,186,78,0.35);">
            Techno Services Engineering Systems Pvt. Ltd.<br/>
            <span style="font-weight:500;color:rgba(255,247,232,0.78);">Kolkata HQ &middot; Guwahati Branch &middot; Maheshtala Works</span>
          </p>
          <div class="tsx-actions">
            <a class="tsx-btn tsx-btn-gold" href="/contact/">Plan 2027 Projects &rarr;</a>
            <a class="tsx-btn tsx-btn-crimson" href="<?php echo esc_url($flyer_card); ?>" download="Techno-Services-Christmas-2026.png">Download Card</a>
          </div>
        </div>
      </div>
    </div>

    <script id="ts-xmas-vivid-2026-js">
      (function () {
        var CUTOFF = Date.parse('2026-12-31T23:59:59+05:30');
        var NY = Date.parse('2027-01-01T00:00:00+05:30');
        if (Date.now() > CUTOFF) return;

        var WREATH_URL = '<?php echo esc_url($wreath); ?>';
        var modal = document.getElementById('tsx-modal');
        var paused = localStorage.getItem('tsx_2026_paused') === '1';

        function openModal() { if (modal) modal.classList.add('open'); }
        function closeModal() { if (modal) modal.classList.remove('open'); }
        function syncFx() {
          document.body.classList.toggle('tsx-fx-paused', paused);
          var b = document.getElementById('tsxTopFxBtn');
          if (b) {
            b.style.opacity = paused ? '0.55' : '1';
            b.textContent = paused ? '❄ Snow Off' : '❄ Snow On';
          }
        }

        function applyLiveChristmasTheme() {
          // A. Top Utility Bar (pick the deepest full-width bar containing Est. 2007 / 98316)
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
          if (topbar && !topbar.classList.contains('tsx-live-topbar')) {
            topbar.classList.add('tsx-live-topbar');
            topbar.style.setProperty('background', 'linear-gradient(90deg, #5A0814 0%, #981325 38%, #0E3E2D 76%, #07241A 100%)', 'important');
            topbar.style.setProperty('border-bottom', '1.5px solid rgba(232, 186, 78, 0.78)', 'important');
            topbar.style.setProperty('overflow', 'visible', 'important');

            // Twinkling micro fairy lights along utility bar bottom edge
            var lights = document.createElement('div');
            lights.id = 'tsx-fairy-lights';
            lights.setAttribute('aria-hidden', 'true');
            var palette = ['gold', 'red', 'snow', 'pine'];
            var count = window.innerWidth < 768 ? 16 : 36;
            for (var i = 0; i < count; i++) {
              var sp = document.createElement('span');
              sp.className = 'tsx-light-bulb ' + palette[i % palette.length];
              lights.appendChild(sp);
            }
            topbar.appendChild(lights);

            // Clean Snow On/Off toggle right beside LinkedIn link
            var linkedinLink = Array.prototype.find.call(topbar.querySelectorAll('a'), function (a) {
              return /linkedin/i.test(a.textContent || '');
            });
            if (linkedinLink && linkedinLink.parentNode && !document.getElementById('tsxTopFxBtn')) {
              var fxBtn = document.createElement('button');
              fxBtn.type = 'button';
              fxBtn.id = 'tsxTopFxBtn';
              fxBtn.className = 'tsx-topbar-fx';
              fxBtn.addEventListener('click', function () {
                paused = !paused;
                localStorage.setItem('tsx_2026_paused', paused ? '1' : '0');
                syncFx();
              });
              linkedinLink.parentNode.appendChild(fxBtn);
              syncFx();
            }
          }

          // B. Sticky Main Header + Clickable Wreath Holiday Pill + Ruby CTA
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
          if (header) {
            header.classList.add('tsx-live-header');
            header.querySelectorAll('a, button').forEach(function (btn) {
              if (/get a quote/i.test(btn.textContent || '')) {
                btn.style.setProperty('background', 'linear-gradient(135deg, #B51628 0%, #8C0F1E 100%)', 'important');
                btn.style.setProperty('color', '#FFFFFF', 'important');
                btn.style.setProperty('border', '1.5px solid rgba(255, 240, 190, 0.72)', 'important');
              }
            });
            if (!header.querySelector('.tsx-holly-btn')) {
              var brandLink = header.querySelector('a');
              if (brandLink && brandLink.parentNode) {
                var hBtn = document.createElement('button');
                hBtn.type = 'button';
                hBtn.className = 'tsx-holly-btn';
                hBtn.setAttribute('aria-label', 'Open Official 2026 Christmas Card');
                hBtn.innerHTML = '<img src="' + WREATH_URL + '" alt="" /><span>Holiday 2026</span>';
                hBtn.addEventListener('click', openModal);
                brandLink.parentNode.insertBefore(hBtn, brandLink.nextSibling);
              }
            }
          }

          // C. Full-Bleed Hero + Tighter Above-the-Fold Rhythm + Champagne Gold Headline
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
          if (h1) {
            h1.querySelectorAll('span, em, strong, b, mark').forEach(function (sp) {
              sp.style.setProperty('background', 'linear-gradient(115deg, #F6CF65 0%, #FFF3C4 48%, #E5A93B 100%)', 'important');
              sp.style.setProperty('-webkit-background-clip', 'text', 'important');
              sp.style.setProperty('background-clip', 'text', 'important');
              sp.style.setProperty('color', 'transparent', 'important');
              sp.style.setProperty('-webkit-text-fill-color', 'transparent', 'important');
            });
          }
          if (hero && hero !== document.body && !hero.classList.contains('tsx-live-hero')) {
            hero.classList.add('tsx-live-hero');
            // Gently trim excessive top padding so trust bar stays cleanly in view
            var padTop = parseFloat(getComputedStyle(hero).paddingTop) || 0;
            if (padTop > 56) {
              hero.style.setProperty('padding-top', Math.max(36, Math.round(padTop * 0.58)) + 'px', 'important');
            }

            if (h1 && !hero.querySelector('.tsx-hero-xmas-pill')) {
              var pill = document.createElement('button');
              pill.type = 'button';
              pill.className = 'tsx-hero-xmas-pill';
              pill.innerHTML = '<span>&#10024; Merry Christmas 2026 &middot; Season&rsquo;s Greetings</span><span>&rarr;</span>';
              pill.addEventListener('click', openModal);
              if (h1.parentNode) h1.parentNode.insertBefore(pill, h1.parentNode.firstChild);
            }

            var ctaIdx = 0;
            hero.querySelectorAll('a[href], button:not(.tsx-hero-xmas-pill)').forEach(function (el) {
              var t = (el.textContent || '').trim();
              if (/find your right|get a free quote|request|consult|contact|explore/i.test(t)) {
                el.classList.add(ctaIdx === 0 ? 'tsx-hero-cta-ruby' : 'tsx-hero-cta-pine');
                ctaIdx++;
              }
            });

            hero.querySelectorAll('div').forEach(function (d) {
              var txt = d.textContent || '';
              var r = d.getBoundingClientRect();
              if (txt.indexOf('REAL HARDWARE') !== -1 && r.width > 260 && r.width < 680 && r.height > 260) {
                d.classList.add('tsx-hero-card-gold');
              }
            });
          }

          // D. Reliably Move Visible Quick Enquiry / AMC Beside Techno AI on Bottom-Left
          function findVisibleCornerPill(regex) {
            var best = null;
            document.querySelectorAll("button, a, div, aside").forEach(function (el) {
              var txt = (el.textContent || "").trim();
              if (!txt || txt.length > 70 || !regex.test(txt)) return;
              var st = getComputedStyle(el);
              if (st.display === "none" || st.visibility === "hidden" || parseFloat(st.opacity) === 0) return;
              var r = el.getBoundingClientRect();
              if (r.width < 40 || r.height < 22 || r.height > 110 || r.bottom < window.innerHeight - 150) return;
              var cur = el, fixedEl = null;
              while (cur && cur !== document.body && cur !== document.documentElement) {
                var cr = cur.getBoundingClientRect();
                if (getComputedStyle(cur).position === "fixed" && cr.height < 140 && cr.width < 440) {
                  fixedEl = cur;
                  break;
                }
                cur = cur.parentElement;
              }
              if (fixedEl) {
                var btn = fixedEl.matches("button, a") ? fixedEl : (fixedEl.querySelector("button, a") || fixedEl);
                best = { fixed: fixedEl, btn: btn };
              }
            });
            return best;
          }

          function alignBottomWidgets() {
            var ai = findVisibleCornerPill(/techno ai/i);
            var enq = findVisibleCornerPill(/quick enquiry/i);
            if (ai) {
              ai.btn.style.setProperty("background", "linear-gradient(135deg, rgba(10,38,30,0.94), rgba(7,24,46,0.96))", "important");
              ai.btn.style.setProperty("border", "1px solid rgba(232,186,78,0.68)", "important");
            }
            if (enq) {
              enq.btn.style.setProperty("background", "linear-gradient(135deg, #A31426 0%, #6F0C18 100%)", "important");
              enq.btn.style.setProperty("border", "1.5px solid rgba(255,240,190,0.75)", "important");
              enq.btn.style.setProperty("color", "#FFFFFF", "important");
              enq.fixed.style.setProperty("right", "auto", "important");
              if (ai) {
                var r = ai.fixed.getBoundingClientRect();
                var btm = Math.max(12, Math.round(window.innerHeight - r.bottom));
                if (window.innerWidth < 640) {
                  enq.fixed.style.setProperty("left", "auto", "important");
                  enq.fixed.style.setProperty("right", "12px", "important");
                  enq.fixed.style.setProperty("bottom", btm + "px", "important");
                } else {
                  enq.fixed.style.setProperty("left", Math.round(r.right + 10) + "px", "important");
                  enq.fixed.style.setProperty("bottom", btm + "px", "important");
                }
              } else {
                enq.fixed.style.setProperty("left", "16px", "important");
                enq.fixed.style.setProperty("bottom", "16px", "important");
              }
            }
          }

          alignBottomWidgets();
          setTimeout(alignBottomWidgets, 300);
          setTimeout(alignBottomWidgets, 1000);
          setTimeout(alignBottomWidgets, 2200);
          if (!window.__tsxDockResizeBound) {
            window.__tsxDockResizeBound = true;
            window.addEventListener("resize", alignBottomWidgets, { passive: true });
          }

          // E. Mount Full-Bleed Grand Gala Band + Snowy Pine Footer
          var galaTpl = document.getElementById('tsx-gala-tpl');
          var isHome = <?php echo $is_home ? 'true' : 'false'; ?>;
          var footer = document.querySelector('footer, #colophon, .site-footer, .ts-footer');
          if (galaTpl && !document.querySelector('.tsx-gala-band')) {
            if (isHome && hero && hero.parentNode) {
              hero.parentNode.insertBefore(galaTpl.content.cloneNode(true), hero.nextSibling);
            } else if (footer && footer.parentNode) {
              footer.parentNode.insertBefore(galaTpl.content.cloneNode(true), footer);
            }
            var gBtn = document.getElementById('tsxGalaOpenBtn');
            if (gBtn) gBtn.addEventListener('click', openModal);
          }

          if (footer && !footer.classList.contains('tsx-live-footer')) {
            footer.classList.add('tsx-live-footer');
            var sky = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            sky.setAttribute('class', 'tsx-footer-skyline');
            sky.setAttribute('viewBox', '0 0 1440 68');
            sky.setAttribute('preserveAspectRatio', 'none');
            sky.innerHTML =
              '<path d="M0,48 Q300,18 680,44 T1440,38 L1440,68 L0,68 Z" fill="#0C3B2B" opacity="0.55"/>' +
              '<g fill="#09261D">' +
                '<polygon points="90,8 66,66 114,66"/><polygon points="132,20 112,68 152,68"/>' +
                '<polygon points="1280,10 1254,66 1306,66"/><polygon points="1330,22 1310,68 1350,68"/>' +
              '</g>' +
              '<path d="M0,56 Q400,36 860,56 T1440,50 L1440,68 L0,68 Z" fill="#09261D"/>';
            if (footer.parentNode) footer.parentNode.insertBefore(sky, footer);
          }
        }

        if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', applyLiveChristmasTheme);
        } else {
          applyLiveChristmasTheme();
        }
        window.addEventListener('load', applyLiveChristmasTheme);

        // Modal & Countdown
        var closeBtn = document.getElementById('tsxModalClose');
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (modal) modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });

        function tickCd() {
          var root = document.getElementById('tsxCountdown');
          if (!root) return;
          var diff = Math.max(0, NY - Date.now());
          var m = {
            d: Math.floor(diff / 86400000),
            h: Math.floor((diff % 86400000) / 3600000),
            m: Math.floor((diff % 3600000) / 60000),
            s: Math.floor((diff % 60000) / 1000)
          };
          Object.keys(m).forEach(function (k) {
            var n = root.querySelector('[data-u="' + k + '"]');
            if (n) n.textContent = String(m[k]).padStart(2, '0');
          });
        }
        tickCd();
        setInterval(tickCd, 1000);
        syncFx();

        // Refined Atmospheric Snowfall Canvas (Softer Opacity, Below Header)
        var canvas = document.getElementById('tsx-snow-canvas');
        if (canvas && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          var ctx = canvas.getContext('2d');
          var W = 0, H = 0, raf = 0, wind = 0, windTarget = 0;
          function resize() {
            W = canvas.width = window.innerWidth;
            H = canvas.height = Math.max(200, window.innerHeight - 106);
          }
          resize();
          window.addEventListener('resize', resize, { passive: true });
          window.addEventListener('mousemove', function (e) {
            windTarget = ((e.clientX / Math.max(1, W)) - 0.5) * 0.85;
          }, { passive: true });

          var total = W < 768 ? 26 : 52;
          var parts = [];
          for (var i = 0; i < total; i++) {
            var t = i % 4;
            parts.push({
              x: Math.random() * W,
              y: Math.random() * H,
              r: t === 0 ? (2.6 + Math.random() * 2.0) : t === 3 ? (2.2 + Math.random() * 3.0) : (1.2 + Math.random() * 1.7),
              vy: 0.35 + Math.random() * 0.72,
              vx: (Math.random() - 0.5) * 0.3,
              a: Math.random() * Math.PI * 2,
              spin: (Math.random() - 0.5) * 0.015,
              phase: Math.random() * Math.PI * 2,
              t: t,
              alpha: t === 3 ? (0.16 + Math.random() * 0.22) : (0.28 + Math.random() * 0.30)
            });
          }

          function drawCrystal(x, y, r, a, al) {
            ctx.save();
            ctx.translate(x, y);
            ctx.rotate(a);
            ctx.strokeStyle = 'rgba(255,255,255,' + al.toFixed(3) + ')';
            ctx.lineWidth = 1;
            ctx.beginPath();
            for (var k = 0; k < 3; k++) {
              var ang = (k * Math.PI) / 3;
              ctx.moveTo(Math.cos(ang) * -r, Math.sin(ang) * -r);
              ctx.lineTo(Math.cos(ang) * r, Math.sin(ang) * r);
            }
            ctx.stroke();
            ctx.restore();
          }

          function loop() {
            if (!paused) {
              ctx.clearRect(0, 0, W, H);
              wind += (windTarget - wind) * 0.03;
              for (var j = 0; j < parts.length; j++) {
                var p = parts[j];
                p.phase += 0.016;
                p.a += p.spin;
                p.y += p.vy;
                p.x += p.vx + wind * (p.t === 0 ? 0.9 : 0.45) + Math.sin(p.phase) * 0.28;
                if (p.y > H + 12) { p.y = -12; p.x = Math.random() * W; }
                if (p.x > W + 12) p.x = -12;
                if (p.x < -12) p.x = W + 12;

                if (p.t === 0) {
                  drawCrystal(p.x, p.y, p.r, p.a, p.alpha);
                } else if (p.t === 3) {
                  var g = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.r * 2.1);
                  g.addColorStop(0, 'rgba(255, 240, 190, ' + p.alpha.toFixed(3) + ')');
                  g.addColorStop(1, 'rgba(232, 186, 78, 0)');
                  ctx.fillStyle = g;
                  ctx.beginPath();
                  ctx.arc(p.x, p.y, p.r * 2.1, 0, Math.PI * 2);
                  ctx.fill();
                } else {
                  ctx.fillStyle = 'rgba(255, 255, 255, ' + p.alpha.toFixed(3) + ')';
                  ctx.beginPath();
                  ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                  ctx.fill();
                }
              }
            }
            raf = requestAnimationFrame(loop);
          }

          document.addEventListener('visibilitychange', function () {
            if (document.hidden) cancelAnimationFrame(raf);
            else raf = requestAnimationFrame(loop);
          });
          raf = requestAnimationFrame(loop);
        }
      })();
    </script>
    <?php
}, 9999);

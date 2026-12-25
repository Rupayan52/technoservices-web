<?php
/**
 * Plugin Name: Techno Services — Complete Christmas & Winter 2026 Theme (Auto-Expiring)
 * Description: Sitewide luxury Royal Navy, Snow White, Hydro Azure & Champagne Gold Christmas takeover across every page. Auto-disables after Dec 31, 2026 23:59:59 IST.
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
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,500;1,600&display=swap" />
    <style id="ts-xmas-complete-2026-css">
      :root {
        --tsx-navy: #0B2A6F;
        --tsx-night: #051333;
        --tsx-azure: #2B8CE3;
        --tsx-cyan: #1BA3DC;
        --tsx-gold: #F5C518;
        --tsx-champagne: #F4D891;
        --tsx-pine: #0F4C3A;
        --tsx-crimson: #9E1B32;
        --tsx-snow: #FFFFFF;
        --tsx-ice: #EBF4FF;
      }

      /* 1. Sitewide Frosted Winter & Gold Polish */
      ::selection {
        background: #0B2A6F;
        color: #F5C518;
      }
      header.site-header, .ts-header, #masthead {
        box-shadow: 0 8px 30px rgba(11, 42, 111, 0.10), inset 0 -1px 0 rgba(245, 197, 24, 0.42) !important;
      }
      .ts-s2s-card, .ts-exec-card, .ts-5r-pill, .ts-innov-callout {
        box-shadow: 0 10px 28px rgba(11, 42, 111, 0.08), inset 0 2px 0 rgba(255, 255, 255, 0.95) !important;
      }
      .ts-s2s-card:hover, .ts-exec-card:hover {
        box-shadow: 0 20px 40px rgba(11, 42, 111, 0.14), 0 0 0 1px rgba(245, 197, 24, 0.45) !important;
      }

      /* 2. Top Shimmer Hairline + Scalloped Warm Fairy-Light Canopy (Non-blocking) */
      #tsx-top-canopy {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 44px;
        z-index: 99982;
        pointer-events: none;
        overflow: visible;
      }
      #tsx-top-canopy::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #0B2A6F 0%, #2B8CE3 22%, #F5C518 50%, #2B8CE3 78%, #0B2A6F 100%);
        background-size: 200% 100%;
        animation: tsxShimmer 7s linear infinite;
      }
      @keyframes tsxShimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
      }
      .tsx-garland-wire {
        width: 100%;
        height: 42px;
        display: block;
      }
      .tsx-bulb {
        animation: tsxTwinkle 2.8s ease-in-out infinite alternate;
      }
      .tsx-bulb.b2 { animation-delay: 0.7s; }
      .tsx-bulb.b3 { animation-delay: 1.4s; }
      .tsx-bulb.b4 { animation-delay: 2.1s; }
      @keyframes tsxTwinkle {
        0% { opacity: 0.42; filter: drop-shadow(0 0 2px currentColor); }
        100% { opacity: 1; filter: drop-shadow(0 0 8px currentColor); }
      }

      /* Corner Pine Boughs (frame viewport corners cleanly) */
      .tsx-corner-pine {
        position: fixed;
        top: 0;
        width: 158px;
        height: 92px;
        z-index: 99983;
        pointer-events: none;
        filter: drop-shadow(0 6px 12px rgba(5, 19, 51, 0.28));
      }
      .tsx-corner-pine.left { left: -6px; }
      .tsx-corner-pine.right { right: -6px; transform: scaleX(-1); }

      /* 3. Desktop Swaying Architectural Ornaments (outer margins only) */
      .tsx-ornament-cluster {
        position: fixed;
        top: 32px;
        z-index: 99950;
        pointer-events: none;
        display: none;
      }
      .tsx-ornament-cluster.left { left: 10px; }
      .tsx-ornament-cluster.right { right: 10px; }
      .tsx-hang {
        transform-origin: top center;
        animation: tsxSway 5.6s ease-in-out infinite alternate;
      }
      .tsx-hang.slow { animation-duration: 7.2s; animation-delay: -1.8s; }
      @keyframes tsxSway {
        0% { transform: rotate(-2.8deg); }
        100% { transform: rotate(2.8deg); }
      }
      @media (min-width: 1320px) {
        .tsx-ornament-cluster { display: block; }
      }

      /* 4. Full-Viewport 3-Layer Snowfall & Starlight Canvas */
      #tsx-snow-canvas {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 99940;
      }
      body.tsx-fx-paused #tsx-snow-canvas,
      body.tsx-fx-paused .tsx-bulb,
      body.tsx-fx-paused .tsx-hang {
        animation-play-state: paused !important;
      }
      body.tsx-fx-paused #tsx-snow-canvas { opacity: 0; transition: opacity 0.3s ease; }

      /* 5. Every-Page Panoramic Snowy Winterland Horizon (Above Footer) */
      #tsx-winterland-band {
        position: relative;
        z-index: 40;
        background:
          radial-gradient(ellipse at 20% 15%, rgba(43, 140, 227, 0.32), transparent 52%),
          radial-gradient(ellipse at 82% 20%, rgba(27, 163, 220, 0.24), transparent 48%),
          radial-gradient(circle at 50% 0%, rgba(245, 197, 24, 0.14), transparent 45%),
          linear-gradient(180deg, #061638 0%, #0B2A6F 56%, #123D94 100%);
        color: #FFFFFF;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        overflow: hidden;
        padding-top: 72px;
        border-top: 2px solid rgba(245, 197, 24, 0.45);
      }
      .tsx-wl-stars {
        position: absolute;
        inset: 0;
        background-image:
          radial-gradient(1.5px 1.5px at 12% 18%, rgba(255,255,255,0.85), transparent),
          radial-gradient(2px 2px at 26% 11%, rgba(245,197,24,0.85), transparent),
          radial-gradient(1.5px 1.5px at 44% 22%, rgba(255,255,255,0.75), transparent),
          radial-gradient(2px 2px at 67% 14%, rgba(245,197,24,0.8), transparent),
          radial-gradient(1.5px 1.5px at 84% 25%, rgba(255,255,255,0.85), transparent),
          radial-gradient(1.5px 1.5px at 93% 12%, rgba(186,230,253,0.9), transparent),
          radial-gradient(1px 1px at 35% 35%, rgba(255,255,255,0.65), transparent),
          radial-gradient(1.5px 1.5px at 74% 38%, rgba(255,255,255,0.7), transparent);
        pointer-events: none;
        opacity: 0.9;
      }
      .tsx-wl-inner {
        position: relative;
        z-index: 3;
        max-width: 1160px;
        margin: 0 auto;
        padding: 0 20px 36px;
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 40px;
        align-items: center;
      }
      .tsx-wl-badge {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(245, 197, 24, 0.52);
        color: #F7DA78;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        margin-bottom: 16px;
        backdrop-filter: blur(8px);
      }
      .tsx-wl-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(30px, 3.6vw, 46px);
        font-weight: 700;
        line-height: 1.14;
        margin: 0 0 14px;
        color: #FFFFFF;
      }
      .tsx-wl-title em {
        font-style: italic;
        color: #F5C518;
      }
      .tsx-wl-desc {
        font-size: 15px;
        line-height: 1.68;
        color: rgba(235, 244, 255, 0.88);
        max-width: 58ch;
        margin: 0 0 24px;
      }
      .tsx-countdown {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 26px;
      }
      .tsx-cd-box {
        min-width: 74px;
        padding: 10px 12px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(10px);
        text-align: center;
      }
      .tsx-cd-num {
        display: block;
        font-size: 22px;
        font-weight: 800;
        color: #F5C518;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
      }
      .tsx-cd-lbl {
        display: block;
        margin-top: 3px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: rgba(235, 244, 255, 0.78);
      }
      .tsx-wl-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
      }
      .tsx-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
      }
      .tsx-btn-gold {
        background: linear-gradient(135deg, #F5C518 0%, #FFE074 100%);
        color: #061638 !important;
        border: none;
        box-shadow: 0 10px 26px rgba(245, 197, 24, 0.32);
      }
      .tsx-btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(245, 197, 24, 0.45);
      }
      .tsx-btn-glass {
        background: rgba(255, 255, 255, 0.10);
        color: #FFFFFF !important;
        border: 1px solid rgba(255, 255, 255, 0.28);
        backdrop-filter: blur(8px);
      }
      .tsx-btn-glass:hover {
        background: rgba(255, 255, 255, 0.18);
      }
      .tsx-wl-card-frame {
        position: relative;
        max-width: 390px;
        margin: 0 auto;
        padding: 10px;
        border-radius: 18px;
        background: linear-gradient(145deg, rgba(245, 197, 24, 0.65), rgba(43, 140, 227, 0.35), rgba(255, 255, 255, 0.25));
        box-shadow: 0 28px 64px rgba(3, 10, 28, 0.55);
      }
      .tsx-wl-card-frame img {
        display: block;
        width: 100%;
        height: auto;
        border-radius: 12px;
        cursor: pointer;
        transition: transform 0.3s ease;
      }
      .tsx-wl-card-frame:hover img { transform: scale(1.015); }
      .tsx-wl-snowscape {
        position: relative;
        z-index: 2;
        display: block;
        width: 100%;
        height: auto;
        margin-bottom: -2px;
      }

      /* 6. Right-Edge Floating Holiday Concierge Dock (Zero collision with bottom widgets) */
      #tsx-dock {
        position: fixed;
        right: 0;
        top: 52%;
        transform: translateY(-50%);
        z-index: 99965;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
      }
      .tsx-dock-tab {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 14px 10px;
        writing-mode: vertical-rl;
        text-orientation: mixed;
        background: linear-gradient(180deg, #0B2A6F 0%, #071D4E 100%);
        color: #FFFFFF;
        border: 1px solid rgba(245, 197, 24, 0.62);
        border-right: none;
        border-radius: 12px 0 0 12px;
        box-shadow: -6px 10px 28px rgba(5, 19, 51, 0.34);
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        cursor: pointer;
        transition: padding-right 0.2s ease, background 0.2s ease;
      }
      .tsx-dock-tab:hover { padding-right: 15px; background: #0E3588; }
      .tsx-dock-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #F5C518;
        box-shadow: 0 0 10px #F5C518;
      }
      .tsx-fx-toggle {
        width: 36px;
        height: 36px;
        border-radius: 10px 0 0 10px;
        border: 1px solid rgba(43, 140, 227, 0.45);
        border-right: none;
        background: rgba(7, 29, 78, 0.88);
        color: #EBF4FF;
        font-size: 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: -4px 6px 18px rgba(5, 19, 51, 0.26);
        backdrop-filter: blur(8px);
        transition: width 0.18s ease, background 0.18s ease;
      }
      .tsx-fx-toggle:hover { width: 42px; background: #0B2A6F; }

      /* 7. Widescreen 2-Column Executive Greeting Modal */
      #tsx-modal {
        position: fixed;
        inset: 0;
        z-index: 999999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(5, 19, 51, 0.82);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
      }
      #tsx-modal.open { display: flex; }
      .tsx-modal-shell {
        position: relative;
        width: 100%;
        max-width: 880px;
        max-height: 92vh;
        overflow-y: auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-radius: 20px;
        background: #FFFFFF;
        border: 1px solid rgba(245, 197, 24, 0.55);
        box-shadow: 0 36px 96px rgba(3, 10, 28, 0.58);
        color: #0F1F3D;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      }
      .tsx-modal-media {
        background: #061638;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .tsx-modal-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
      }
      .tsx-modal-body {
        padding: 36px 32px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: radial-gradient(circle at 90% 10%, rgba(43, 140, 227, 0.10), transparent 55%), #FFFFFF;
      }
      .tsx-modal-eyebrow {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #2B8CE3;
        margin-bottom: 10px;
      }
      .tsx-modal-h2 {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 30px;
        font-weight: 700;
        line-height: 1.18;
        color: #0B2A6F;
        margin: 0 0 14px;
      }
      .tsx-modal-copy {
        font-size: 14.5px;
        line-height: 1.66;
        color: #4A5B75;
        margin: 0 0 18px;
      }
      .tsx-modal-sig {
        font-size: 12.5px;
        color: #0B2A6F;
        font-weight: 800;
        margin-bottom: 22px;
        padding-top: 14px;
        border-top: 1px solid rgba(11, 42, 111, 0.12);
      }
      .tsx-modal-close {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 5;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid rgba(11, 42, 111, 0.2);
        background: rgba(255, 255, 255, 0.94);
        color: #0B2A6F;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .tsx-modal-close:hover { background: #0B2A6F; color: #FFFFFF; }

      @media (max-width: 900px) {
        .tsx-wl-inner, .tsx-modal-shell { grid-template-columns: 1fr; }
        .tsx-corner-pine { width: 106px; height: 64px; }
        .tsx-modal-body { padding: 24px 20px; }
        #tsx-winterland-band { padding-top: 52px; }
      }
      @media (prefers-reduced-motion: reduce) {
        #tsx-snow-canvas, .tsx-bulb, .tsx-hang, #tsx-top-canopy::before {
          animation: none !important;
        }
        #tsx-snow-canvas { display: none !important; }
      }
    </style>
    <?php
}, 99);

add_action('wp_footer', function () {
    if (is_admin() || !ts_is_christmas_2026_active()) {
        return;
    }
    $flyer_url = 'https://www.technoservicesengineering.com/wp-content/uploads/ts-holiday/christmas-2026.png';
    ?>
    <!-- Top Scalloped Fairy-Light Canopy -->
    <div id="tsx-top-canopy" aria-hidden="true">
      <svg class="tsx-garland-wire" viewBox="0 0 1440 42" preserveAspectRatio="none">
        <path d="M0,4 Q120,26 240,5 T480,5 T720,5 T960,5 T1200,5 T1440,4" fill="none" stroke="rgba(245,197,24,0.42)" stroke-width="1.4"/>
        <circle class="tsx-bulb" cx="60" cy="14" r="3.2" fill="#FFE074" color="#F5C518"/>
        <circle class="tsx-bulb b2" cx="140" cy="15" r="2.8" fill="#EBF4FF" color="#2B8CE3"/>
        <circle class="tsx-bulb b3" cx="220" cy="8" r="3.0" fill="#F5C518" color="#F5C518"/>
        <circle class="tsx-bulb b4" cx="310" cy="15" r="3.2" fill="#FFE074" color="#F5C518"/>
        <circle class="tsx-bulb" cx="400" cy="14" r="2.8" fill="#9E1B32" color="#E11D48"/>
        <circle class="tsx-bulb b2" cx="500" cy="8" r="3.1" fill="#FFE074" color="#F5C518"/>
        <circle class="tsx-bulb b3" cx="600" cy="16" r="2.8" fill="#EBF4FF" color="#1BA3DC"/>
        <circle class="tsx-bulb b4" cx="720" cy="6" r="3.4" fill="#F5C518" color="#F5C518"/>
        <circle class="tsx-bulb" cx="840" cy="16" r="2.8" fill="#EBF4FF" color="#2B8CE3"/>
        <circle class="tsx-bulb b2" cx="940" cy="8" r="3.1" fill="#FFE074" color="#F5C518"/>
        <circle class="tsx-bulb b3" cx="1040" cy="14" r="2.8" fill="#9E1B32" color="#E11D48"/>
        <circle class="tsx-bulb b4" cx="1130" cy="15" r="3.2" fill="#FFE074" color="#F5C518"/>
        <circle class="tsx-bulb" cx="1220" cy="8" r="3.0" fill="#F5C518" color="#F5C518"/>
        <circle class="tsx-bulb b2" cx="1300" cy="15" r="2.8" fill="#EBF4FF" color="#1BA3DC"/>
        <circle class="tsx-bulb b3" cx="1380" cy="14" r="3.2" fill="#FFE074" color="#F5C518"/>
      </svg>
    </div>

    <!-- Corner Pine Boughs (Left & Right) -->
    <svg class="tsx-corner-pine left" viewBox="0 0 180 100" aria-hidden="true">
      <path d="M0,0 C48,6 104,10 162,4 C124,24 88,30 48,38 C28,42 12,56 0,76 Z" fill="#0B3B2E"/>
      <path d="M0,0 C38,14 84,18 136,12 C102,32 70,38 36,48 C20,52 10,68 0,88 Z" fill="#135744" opacity="0.88"/>
      <path d="M12,6 L64,14 M24,18 L92,16 M10,30 L58,34 M6,44 L38,52" stroke="#1E7A5F" stroke-width="2" stroke-linecap="round" opacity="0.7"/>
      <circle cx="44" cy="22" r="5" fill="#9E1B32"/>
      <circle cx="54" cy="26" r="4" fill="#C81E3B"/>
      <circle cx="48" cy="14" r="3.5" fill="#F5C518"/>
      <circle cx="96" cy="15" r="4" fill="#F5C518"/>
      <circle cx="22" cy="40" r="4.2" fill="#F5C518"/>
    </svg>
    <svg class="tsx-corner-pine right" viewBox="0 0 180 100" aria-hidden="true">
      <path d="M0,0 C48,6 104,10 162,4 C124,24 88,30 48,38 C28,42 12,56 0,76 Z" fill="#0B3B2E"/>
      <path d="M0,0 C38,14 84,18 136,12 C102,32 70,38 36,48 C20,52 10,68 0,88 Z" fill="#135744" opacity="0.88"/>
      <path d="M12,6 L64,14 M24,18 L92,16 M10,30 L58,34 M6,44 L38,52" stroke="#1E7A5F" stroke-width="2" stroke-linecap="round" opacity="0.7"/>
      <circle cx="44" cy="22" r="5" fill="#9E1B32"/>
      <circle cx="54" cy="26" r="4" fill="#C81E3B"/>
      <circle cx="48" cy="14" r="3.5" fill="#F5C518"/>
      <circle cx="96" cy="15" r="4" fill="#F5C518"/>
      <circle cx="22" cy="40" r="4.2" fill="#F5C518"/>
    </svg>

    <!-- Desktop Swaying Architectural Ornaments -->
    <div class="tsx-ornament-cluster left" aria-hidden="true">
      <svg width="78" height="170" viewBox="0 0 78 170">
        <defs>
          <radialGradient id="tsxGoldBall" cx="35%" cy="30%" r="65%">
            <stop offset="0%" stop-color="#FFF2B2"/>
            <stop offset="55%" stop-color="#E8B838"/>
            <stop offset="100%" stop-color="#9A6D10"/>
          </radialGradient>
          <radialGradient id="tsxNavyBall" cx="35%" cy="30%" r="65%">
            <stop offset="0%" stop-color="#4AA4F5"/>
            <stop offset="50%" stop-color="#0B2A6F"/>
            <stop offset="100%" stop-color="#04102B"/>
          </radialGradient>
        </defs>
        <g class="tsx-hang">
          <line x1="22" y1="0" x2="22" y2="96" stroke="#F5C518" stroke-width="1.2" opacity="0.8"/>
          <rect x="17" y="94" width="10" height="6" rx="2" fill="#F5C518"/>
          <circle cx="22" cy="116" r="16" fill="url(#tsxNavyBall)" stroke="rgba(245,197,24,0.65)" stroke-width="1"/>
          <path d="M8,116 Q22,124 36,116" fill="none" stroke="rgba(245,197,24,0.75)" stroke-width="1.2"/>
        </g>
        <g class="tsx-hang slow">
          <line x1="54" y1="0" x2="54" y2="54" stroke="#F5C518" stroke-width="1.2" opacity="0.75"/>
          <rect x="50" y="52" width="8" height="5" rx="1.5" fill="#F4D891"/>
          <circle cx="54" cy="69" r="12" fill="url(#tsxGoldBall)"/>
        </g>
      </svg>
    </div>

    <div class="tsx-ornament-cluster right" aria-hidden="true">
      <svg width="78" height="170" viewBox="0 0 78 170">
        <defs>
          <radialGradient id="tsxCrimsonBall" cx="35%" cy="30%" r="65%">
            <stop offset="0%" stop-color="#F46B84"/>
            <stop offset="55%" stop-color="#9E1B32"/>
            <stop offset="100%" stop-color="#520A17"/>
          </radialGradient>
        </defs>
        <g class="tsx-hang slow">
          <line x1="54" y1="0" x2="54" y2="92" stroke="#F5C518" stroke-width="1.2" opacity="0.8"/>
          <rect x="49" y="90" width="10" height="6" rx="2" fill="#F5C518"/>
          <circle cx="54" cy="112" r="16" fill="url(#tsxGoldBall)" stroke="rgba(255,255,255,0.45)" stroke-width="1"/>
          <path d="M40,112 Q54,120 68,112" fill="none" stroke="rgba(11,42,111,0.55)" stroke-width="1.2"/>
        </g>
        <g class="tsx-hang">
          <line x1="24" y1="0" x2="24" y2="56" stroke="#F5C518" stroke-width="1.2" opacity="0.75"/>
          <rect x="20" y="54" width="8" height="5" rx="1.5" fill="#F5C518"/>
          <circle cx="24" cy="70" r="11.5" fill="url(#tsxCrimsonBall)"/>
        </g>
      </svg>
    </div>

    <!-- Full-Viewport Depth-of-Field Snowfall Canvas -->
    <canvas id="tsx-snow-canvas" aria-hidden="true"></canvas>

    <!-- Every-Page Winterland Horizon Template (auto-mounted above footer) -->
    <template id="tsx-winterland-tpl">
      <section id="tsx-winterland-band" aria-label="Season's Greetings 2026">
        <div class="tsx-wl-stars" aria-hidden="true"></div>
        <div class="tsx-wl-inner">
          <div>
            <div class="tsx-wl-badge">&#10052; Season&rsquo;s Greetings &middot; December 2026</div>
            <h2 class="tsx-wl-title">Merry Christmas &amp; <em>Engineering Excellence</em> Into 2027</h2>
            <p class="tsx-wl-desc">
              From industrial pumping and high-recovery water treatment to power transmission and solar potable water across Eastern &amp; North-East India, thank you for trusting <strong>Techno Services Engineering Systems Pvt. Ltd.</strong> from Source to Solution throughout 2026.
            </p>
            <div class="tsx-countdown" id="tsxCountdown" aria-label="Countdown to 2027">
              <div class="tsx-cd-box"><span class="tsx-cd-num" data-unit="d">06</span><span class="tsx-cd-lbl">Days</span></div>
              <div class="tsx-cd-box"><span class="tsx-cd-num" data-unit="h">00</span><span class="tsx-cd-lbl">Hours</span></div>
              <div class="tsx-cd-box"><span class="tsx-cd-num" data-unit="m">00</span><span class="tsx-cd-lbl">Mins</span></div>
              <div class="tsx-cd-box"><span class="tsx-cd-num" data-unit="s">00</span><span class="tsx-cd-lbl">Secs</span></div>
            </div>
            <div class="tsx-wl-actions">
              <button type="button" class="tsx-btn tsx-btn-gold" id="tsxWlOpenBtn">View Official Holiday Card</button>
              <a class="tsx-btn tsx-btn-glass" href="/contact/">Schedule a 2027 Project Review &rarr;</a>
            </div>
          </div>

          <div class="tsx-wl-card-frame">
            <img src="<?php echo esc_url($flyer_url); ?>" alt="Merry Christmas 2026 — Techno Services Engineering Systems Pvt. Ltd." loading="lazy" id="tsxWlImg" />
          </div>
        </div>

        <!-- Layered Winter Pines & Snowdrift Horizon -->
        <svg class="tsx-wl-snowscape" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
          <path d="M0,78 Q240,28 520,66 T1040,58 T1440,72 L1440,120 L0,120 Z" fill="rgba(235,244,255,0.16)"/>
          <!-- Silhouette Pines -->
          <g fill="#051333" opacity="0.88">
            <polygon points="85,36 62,92 108,92"/>
            <polygon points="122,48 103,95 141,95"/>
            <polygon points="215,54 198,96 232,96"/>
            <polygon points="1225,46 1204,96 1246,96"/>
            <polygon points="1268,32 1242,95 1294,95"/>
            <polygon points="1335,50 1316,96 1354,96"/>
          </g>
          <path d="M0,92 Q320,56 680,86 T1440,80 L1440,120 L0,120 Z" fill="rgba(235,244,255,0.28)"/>
          <path d="M0,104 Q420,82 880,102 T1440,96 L1440,120 L0,120 Z" fill="#071D4E"/>
        </svg>
      </section>
    </template>

    <!-- Right-Edge Floating Holiday Concierge Dock -->
    <div id="tsx-dock">
      <button class="tsx-dock-tab" type="button" id="tsxOpenModalTab" aria-label="Open 2026 Season's Greetings">
        <span class="tsx-dock-dot"></span>
        <span>Christmas 2026</span>
      </button>
      <button class="tsx-fx-toggle" type="button" id="tsxFxToggle" title="Toggle snow & holiday lights" aria-label="Toggle snow and holiday lights">
        &#10052;
      </button>
    </div>

    <!-- 2-Column Executive Holiday Modal -->
    <div id="tsx-modal" role="dialog" aria-modal="true" aria-label="Season's Greetings from Techno Services Engineering Systems Pvt. Ltd.">
      <div class="tsx-modal-shell">
        <button class="tsx-modal-close" type="button" id="tsxModalClose" aria-label="Close">&times;</button>
        <div class="tsx-modal-media">
          <img src="<?php echo esc_url($flyer_url); ?>" alt="Merry Christmas — Techno Services Engineering Systems Pvt. Ltd." />
        </div>
        <div class="tsx-modal-body">
          <div class="tsx-modal-eyebrow">Season&rsquo;s Greetings &middot; Dec 2026</div>
          <h2 class="tsx-modal-h2">Source to Solution &mdash; Ready for 2027</h2>
          <p class="tsx-modal-copy">
            Warm Christmas wishes to our industrial clients, OEM principals, and engineering partners across Eastern &amp; North-East India. Thank you for trusting Techno Services Engineering Systems Pvt. Ltd. throughout 2026.
          </p>
          <div class="tsx-modal-sig">
            Techno Services Engineering Systems Pvt. Ltd.<br/>
            <span style="font-weight:500;color:#4A5B75;">Kolkata HQ &middot; Guwahati Branch &middot; Maheshtala Works</span>
          </div>
          <div class="tsx-wl-actions">
            <a class="tsx-btn tsx-btn-gold" href="/contact/">Plan 2027 Projects &rarr;</a>
            <a class="tsx-btn" style="background:#EEF5FC;color:#0B2A6F!important;border:1px solid rgba(11,42,111,0.18);" href="<?php echo esc_url($flyer_url); ?>" download="Techno-Services-Christmas-2026.png">Download Official Card</a>
          </div>
        </div>
      </div>
    </div>

    <script id="ts-xmas-complete-2026-js">
      (function () {
        var CUTOFF_MS = Date.parse('2026-12-31T23:59:59+05:30');
        var NEW_YEAR_MS = Date.parse('2027-01-01T00:00:00+05:30');
        if (Date.now() > CUTOFF_MS) return;

        // 1. Mount Winterland Horizon right before the footer on EVERY page
        var wlTpl = document.getElementById('tsx-winterland-tpl');
        if (wlTpl) {
          var footer = document.querySelector('footer.site-footer, .ts-footer, #colophon, footer');
          if (footer && footer.parentNode) {
            footer.parentNode.insertBefore(wlTpl.content.cloneNode(true), footer);
          } else {
            document.body.appendChild(wlTpl.content.cloneNode(true));
          }
        }

        // 2. Modal controls
        var modal = document.getElementById('tsx-modal');
        function openModal() { if (modal) modal.classList.add('open'); }
        function closeModal() { if (modal) modal.classList.remove('open'); }

        ['tsxOpenModalTab', 'tsxWlOpenBtn', 'tsxWlImg'].forEach(function (id) {
          var el = document.getElementById(id);
          if (el) el.addEventListener('click', openModal);
        });
        var closeBtn = document.getElementById('tsxModalClose');
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (modal) modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });

        // 3. Live Countdown to 2027 (IST)
        var cdRoot = document.getElementById('tsxCountdown');
        function updateCountdown() {
          if (!cdRoot) return;
          var diff = Math.max(0, NEW_YEAR_MS - Date.now());
          var d = Math.floor(diff / 86400000);
          var h = Math.floor((diff % 86400000) / 3600000);
          var m = Math.floor((diff % 3600000) / 60000);
          var s = Math.floor((diff % 60000) / 1000);
          var map = { d: d, h: h, m: m, s: s };
          Object.keys(map).forEach(function (k) {
            var node = cdRoot.querySelector('[data-unit="' + k + '"]');
            if (node) node.textContent = String(map[k]).padStart(2, '0');
          });
        }
        updateCountdown();
        setInterval(updateCountdown, 1000);

        // 4. FX Toggle (Snow & Twinkle)
        var fxBtn = document.getElementById('tsxFxToggle');
        var paused = localStorage.getItem('tsx_2026_paused') === '1';
        function syncFxState() {
          document.body.classList.toggle('tsx-fx-paused', paused);
          if (fxBtn) fxBtn.style.opacity = paused ? '0.52' : '1';
        }
        syncFxState();
        if (fxBtn) {
          fxBtn.addEventListener('click', function () {
            paused = !paused;
            localStorage.setItem('tsx_2026_paused', paused ? '1' : '0');
            syncFxState();
          });
        }

        // 5. 3-Layer Depth-of-Field Crystal Snowfall & Gold Bokeh Canvas
        var canvas = document.getElementById('tsx-snow-canvas');
        if (canvas && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          var ctx = canvas.getContext('2d');
          var W = 0, H = 0, raf = 0, windTarget = 0, wind = 0;

          function resize() {
            W = canvas.width = window.innerWidth;
            H = canvas.height = window.innerHeight;
          }
          resize();
          window.addEventListener('resize', resize, { passive: true });
          window.addEventListener('mousemove', function (e) {
            windTarget = ((e.clientX / Math.max(1, W)) - 0.5) * 0.9;
          }, { passive: true });

          var total = W < 768 ? 28 : 56;
          var flakes = [];
          for (var i = 0; i < total; i++) {
            var layer = i % 3; // 0 = foreground crystal, 1 = midground frost, 2 = gold bokeh
            flakes.push({
              x: Math.random() * W,
              y: Math.random() * H,
              r: layer === 0 ? (3.2 + Math.random() * 2.6) : layer === 1 ? (1.6 + Math.random() * 1.8) : (1.5 + Math.random() * 2.2),
              vy: layer === 0 ? (0.55 + Math.random() * 0.65) : (0.25 + Math.random() * 0.45),
              vx: (Math.random() - 0.5) * 0.35,
              angle: Math.random() * Math.PI * 2,
              spin: (Math.random() - 0.5) * 0.015,
              phase: Math.random() * Math.PI * 2,
              layer: layer,
              alpha: layer === 2 ? (0.25 + Math.random() * 0.35) : (0.40 + Math.random() * 0.45)
            });
          }

          function drawCrystal(x, y, r, angle, alpha) {
            ctx.save();
            ctx.translate(x, y);
            ctx.rotate(angle);
            ctx.strokeStyle = 'rgba(255, 255, 255, ' + alpha.toFixed(3) + ')';
            ctx.lineWidth = 1;
            ctx.beginPath();
            for (var k = 0; k < 3; k++) {
              var a = (k * Math.PI) / 3;
              ctx.moveTo(Math.cos(a) * -r, Math.sin(a) * -r);
              ctx.lineTo(Math.cos(a) * r, Math.sin(a) * r);
            }
            ctx.stroke();
            ctx.restore();
          }

          function tick() {
            if (!paused) {
              ctx.clearRect(0, 0, W, H);
              wind += (windTarget - wind) * 0.03;

              for (var j = 0; j < flakes.length; j++) {
                var f = flakes[j];
                f.phase += 0.014;
                f.angle += f.spin;
                f.y += f.vy;
                f.x += f.vx + wind * (f.layer === 0 ? 1.1 : 0.45) + Math.sin(f.phase) * 0.28;

                if (f.y > H + 12) { f.y = -12; f.x = Math.random() * W; }
                if (f.x > W + 12) f.x = -12;
                if (f.x < -12) f.x = W + 12;

                if (f.layer === 0) {
                  drawCrystal(f.x, f.y, f.r, f.angle, f.alpha);
                } else {
                  ctx.beginPath();
                  ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
                  ctx.fillStyle = f.layer === 2
                    ? 'rgba(245, 197, 24, ' + f.alpha.toFixed(3) + ')'
                    : 'rgba(235, 244, 255, ' + f.alpha.toFixed(3) + ')';
                  ctx.fill();
                }
              }
            }
            raf = requestAnimationFrame(tick);
          }

          document.addEventListener('visibilitychange', function () {
            if (document.hidden) cancelAnimationFrame(raf);
            else raf = requestAnimationFrame(tick);
          });
          raf = requestAnimationFrame(tick);
        }
      })();
    </script>
    <?php
}, 99);

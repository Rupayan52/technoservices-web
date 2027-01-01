<?php
/**
 * Plugin Name: Techno Services — Interactive New Year 2027 Edition (Full January, Auto-Expiring)
 * Description: Sitewide New Year 2027 experience with mobile-safe full-width mounting, prominent company-name brand header lockups across all 3 templates (Winter Sky 20/27, Editorial Fireworks, Midnight Gold), and 1600x900 official real-logo PNG downloads. Active through Jan 31, 2027 23:59:59 IST.
 */

if (!defined('ABSPATH')) {
    exit;
}

function ts_is_newyear_2027_active(): bool {
    try {
        $tz  = new DateTimeZone('Asia/Kolkata');
        $now = new DateTimeImmutable('now', $tz);
        $end = new DateTimeImmutable('2027-01-31 23:59:59', $tz);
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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Outfit:wght@500;600;700;800;900&display=swap" />
    <style id="ts-newyear-2027-css">
      html, body { overflow-x: clip; }

      /* 1. Top Animated New Year Foil Hairline */
      #tsny-top-foil {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 3.5px;
        z-index: 99999;
        pointer-events: none;
        background: linear-gradient(90deg, #E2B92B 0%, #E05A47 28%, #FFF2C6 52%, #2992D0 78%, #E2B92B 100%);
        background-size: 220% 100%;
        animation: tsnyFoilMove 6s linear infinite;
      }
      @keyframes tsnyFoilMove {
        0% { background-position: 220% 0; }
        100% { background-position: -220% 0; }
      }

      /* 2. Utility Bar -> Celebratory Ribbon + Twinkling Sparks */
      .tsny-live-topbar,
      .ts-topbar.tsny-live-topbar,
      .ts-utility-bar.tsny-live-topbar {
        position: relative !important;
        background: linear-gradient(90deg, #081529 0%, #122C54 52%, #523A12 86%, #8C641C 100%) !important;
        border-bottom: 1.5px solid rgba(255, 232, 163, 0.72) !important;
        box-shadow: 0 4px 18px rgba(9, 23, 46, 0.32) !important;
        overflow: visible !important;
      }
      body.tsny-tpl-winter .tsny-live-topbar {
        background: linear-gradient(90deg, #0A3766 0%, #1B6CA8 52%, #3CA0D0 85%, #E85C2A 100%) !important;
        border-bottom-color: rgba(224, 244, 255, 0.85) !important;
      }
      .tsny-live-topbar a, .tsny-live-topbar span { color: #FFFBF0 !important; }
      #tsny-star-lights {
        position: absolute;
        left: 0; right: 0; bottom: -4.5px;
        height: 9px;
        display: flex;
        justify-content: space-around;
        align-items: center;
        pointer-events: none;
        z-index: 6;
      }
      .tsny-spark-dot {
        width: 5px; height: 5px; border-radius: 50%;
        animation: tsnyTwinkle 2.4s ease-in-out infinite;
      }
      .tsny-spark-dot.gold { background: #F7D154; box-shadow: 0 0 8px #F7D154, 0 0 12px rgba(247,209,84,0.7); }
      .tsny-spark-dot.coral { background: #F06449; box-shadow: 0 0 8px #F06449; animation-delay: 0.6s; }
      .tsny-spark-dot.sky { background: #7DD3FC; box-shadow: 0 0 8px #7DD3FC; animation-delay: 1.2s; }
      .tsny-spark-dot.white { background: #FFFFFF; box-shadow: 0 0 8px #FFFFFF; animation-delay: 1.8s; }
      @keyframes tsnyTwinkle {
        0%, 100% { opacity: 0.35; transform: scale(0.78); }
        50% { opacity: 1; transform: scale(1.25); }
      }
      .tsny-topbar-fx {
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
        margin: 0 0 0 10px !important;
        padding: 3px 10px !important;
        min-height: 0 !important;
        border-radius: 999px !important;
        background: rgba(255, 255, 255, 0.14) !important;
        border: 1px solid rgba(255, 240, 196, 0.68) !important;
        color: #FFF9E6 !important;
        font-family: 'Outfit', system-ui, sans-serif !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        line-height: 1.3 !important;
        cursor: pointer !important;
        box-shadow: none !important;
      }
      .tsny-topbar-fx:hover { background: rgba(255, 255, 255, 0.25) !important; }
      .tsny-fx-dot {
        width: 6px; height: 6px; border-radius: 50%;
        background: #F6CF65;
        box-shadow: 0 0 6px #F6CF65;
        display: inline-block;
      }
      body.tsny-fx-paused .tsny-fx-dot { background: #94A3B8; box-shadow: none; }

      /* 3. Main Header Celebratory Pill */
      .tsny-header-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        margin: 0 0 0 12px !important;
        padding: 6px 13px !important;
        min-height: 0 !important;
        border-radius: 999px !important;
        background: linear-gradient(135deg, #FCE08B 0%, #F0B83D 62%, #DF9326 100%) !important;
        border: 1px solid #E5A93B !important;
        color: #0E1726 !important;
        font-family: 'Outfit', system-ui, sans-serif !important;
        font-size: 11.5px !important;
        font-weight: 800 !important;
        letter-spacing: 0.03em !important;
        line-height: 1.15 !important;
        cursor: pointer !important;
        white-space: nowrap !important;
        box-shadow: 0 3px 12px rgba(217, 155, 38, 0.34) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
      }
      .tsny-header-pill:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 6px 16px rgba(217, 155, 38, 0.48) !important;
      }
      .tsny-pill-ico {
        width: 13px; height: 13px; display: inline-block; flex-shrink: 0;
      }

      /* 4. Above-the-Fold Hero Transformation (Safe Full-Width Mount) */
      .tsny-live-hero {
        position: relative !important;
        overflow: hidden !important;
        padding-top: 18px !important;
        padding-bottom: 76px !important;
        background-image:
          radial-gradient(circle at 10% 16%, rgba(246, 207, 101, 0.18) 0%, transparent 36%),
          radial-gradient(circle at 88% 14%, rgba(224, 90, 71, 0.14) 0%, transparent 32%),
          radial-gradient(circle at 50% 90%, rgba(56, 189, 248, 0.14) 0%, transparent 46%),
          linear-gradient(135deg, #061326 0%, #0C2343 54%, #102948 100%) !important;
      }
      .tsny-hero-decor {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
      }
      .tsny-hero-spin {
        transform-box: fill-box;
        transform-origin: center;
        animation: tsnySlowSpin 48s linear infinite;
      }
      .tsny-hero-spin-rev {
        transform-box: fill-box;
        transform-origin: center;
        animation: tsnySlowSpin 60s linear infinite reverse;
      }
      @keyframes tsnySlowSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
      }
      .tsny-hero-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin: 0 0 10px !important;
        padding: 7px 16px !important;
        min-height: 0 !important;
        max-width: 100% !important;
        border-radius: 999px !important;
        background: linear-gradient(135deg, #FFF3CC 0%, #F6CC5B 58%, #E3A12B 100%) !important;
        border: 1.5px solid #FFF9E6 !important;
        color: #0D1726 !important;
        font-family: 'Outfit', system-ui, sans-serif !important;
        font-size: 12.5px !important;
        font-weight: 800 !important;
        letter-spacing: 0.02em !important;
        line-height: 1.25 !important;
        text-align: left !important;
        cursor: pointer !important;
        box-shadow: 0 8px 22px rgba(246, 207, 101, 0.3) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
      }
      .tsny-hero-pill:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 12px 28px rgba(246, 207, 101, 0.48) !important;
      }
      .tsny-pill-arrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #0D1726;
        color: #F6CF65;
        font-size: 12px;
        font-weight: 900;
        line-height: 1;
      }
      .tsny-live-hero h1 {
        margin-top: 8px !important;
        margin-bottom: 14px !important;
      }
      .tsny-hero-card-festive {
        border: 1.5px solid rgba(246, 207, 101, 0.58) !important;
        box-shadow: 0 0 0 1px rgba(255, 245, 214, 0.12), 0 24px 56px rgba(4, 12, 26, 0.58), 0 0 34px rgba(246, 207, 101, 0.18) !important;
      }
      .tsny-hero-cta-gold {
        background: linear-gradient(135deg, #F6CF65 0%, #D99B26 100%) !important;
        color: #0E1726 !important;
        border: 1.5px solid #FFF4CC !important;
        font-weight: 800 !important;
        box-shadow: 0 10px 26px rgba(232, 186, 78, 0.34) !important;
      }
      .tsny-hero-cta-coral {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #FFF8E7 !important;
        border: 1.5px solid rgba(246, 207, 101, 0.58) !important;
      }

      /* 5. FULL-BLEED INTERACTIVE 3-TEMPLATE SHOWCASE BAND (Hard Full-Width Guardrails) */
      .tsny-stage-wrap {
        position: relative;
        display: block !important;
        grid-column: 1 / -1 !important;
        flex: 0 0 100% !important;
        width: 100% !important;
        max-width: 100vw !important;
        box-sizing: border-box !important;
        clear: both !important;
        padding: 36px 20px 44px;
        transition: background 0.35s ease;
        overflow: hidden;
        cursor: crosshair;
      }
      .tsny-stage-wrap *, .tsny-stage-wrap *::before, .tsny-stage-wrap *::after {
        box-sizing: border-box;
      }
      .tsny-stage-wrap[data-tpl="editorial"] {
        background: #EAE3DC;
        border-top: 3px solid #DFB92D;
        border-bottom: 3px solid #DF5F46;
      }
      .tsny-stage-wrap[data-tpl="winter"] {
        background: #6EB1D2;
        border-top: 3px solid #F25C19;
        border-bottom: 3px solid #1256B6;
      }
      .tsny-stage-wrap[data-tpl="royal"] {
        background: radial-gradient(circle at 80% 20%, rgba(232, 186, 78, 0.24), transparent 46%), linear-gradient(135deg, #061021 0%, #0F2341 55%, #193152 100%);
        border-top: 2px solid rgba(232, 186, 78, 0.6);
        border-bottom: 2px solid rgba(232, 186, 78, 0.6);
      }

      .tsny-switcher-bar {
        max-width: 1180px;
        margin: 0 auto 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        cursor: default;
      }
      .tsny-switcher-label {
        font-family: 'Outfit', system-ui, sans-serif;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #2B2B2B;
      }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-switcher-label { color: #082F49; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-switcher-label { color: #F7D774; }

      .tsny-switcher-pills {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 5px;
        border-radius: 999px;
        background: rgba(17, 24, 39, 0.12);
        backdrop-filter: blur(8px);
      }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-switcher-pills { background: rgba(255, 255, 255, 0.1); }
      .tsny-tpl-btn {
        margin: 0 !important;
        padding: 7px 14px !important;
        min-height: 0 !important;
        border: none !important;
        border-radius: 999px !important;
        background: transparent !important;
        color: #1F2937 !important;
        font-family: 'Outfit', system-ui, sans-serif !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
        cursor: pointer !important;
        box-shadow: none !important;
        transition: all 0.2s ease !important;
      }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-tpl-btn { color: #E2E8F0 !important; }
      .tsny-tpl-btn.active {
        background: #1F242D !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22) !important;
      }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-tpl-btn.active {
        background: #1256B6 !important;
        color: #FFFFFF !important;
      }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-tpl-btn.active {
        background: linear-gradient(135deg, #F6CF65 0%, #D99B26 100%) !important;
        color: #0B1526 !important;
      }

      .tsny-board {
        position: relative;
        max-width: 1180px;
        margin: 0 auto;
        border-radius: 22px;
        overflow: hidden;
        padding: 40px 44px;
        box-shadow: 0 24px 64px rgba(15, 23, 42, 0.18);
        transition: all 0.35s ease;
      }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-board {
        background: #FAF7F2;
        color: #2B2B2B;
        border: 1px solid rgba(43, 43, 43, 0.08);
      }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-board {
        background: linear-gradient(140deg, #E3F5FC 0%, #D5EFFA 65%, #EBF8FD 100%);
        color: #164063;
        border: 1.5px solid rgba(255, 255, 255, 0.85);
      }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-board {
        background: radial-gradient(circle at 78% 35%, rgba(232, 186, 78, 0.2), transparent 46%), linear-gradient(135deg, #091529 0%, #11284B 60%, #0A1931 100%);
        color: #FFFFFF;
        border: 1.5px solid rgba(232, 186, 78, 0.52);
      }

      .tsny-board-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr 1.12fr;
        gap: 38px;
        align-items: center;
      }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-board-grid { grid-template-columns: 1.12fr 1fr; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-art-col { order: 2; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-copy-col { order: 1; }

      .tsny-art-col {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 310px;
      }
      .tsny-art-svg {
        width: 100%;
        max-width: 450px;
        height: auto;
        display: block;
        filter: drop-shadow(0 10px 24px rgba(15, 23, 42, 0.08));
      }
      .tsny-art-panel { display: none; width: 100%; justify-content: center; }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-art-editorial { display: flex; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-art-winter { display: flex; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-art-royal { display: flex; }

      .tsny-corner-stripe { display: none; position: absolute; pointer-events: none; z-index: 1; }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-corner-stripe { display: block; }

      /* Highlighted Company Name Brand Plaque (Per Suranjana's Feedback) */
      .tsny-brand-lockup {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        max-width: 100%;
        padding: 12px 18px 12px 14px;
        margin-bottom: 18px;
        border-radius: 16px;
        transition: all 0.25s ease;
      }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-brand-lockup {
        background: #FFFFFF;
        border: 2px solid #1256B6;
        border-left: 7px solid #1256B6;
        box-shadow: 0 10px 26px rgba(18, 86, 182, 0.14);
      }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-brand-lockup {
        background: #232323;
        border: 1.5px solid #232323;
        border-left: 7px solid #DFB92D;
        box-shadow: 0 10px 24px rgba(35, 35, 35, 0.16);
      }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-brand-lockup {
        background: rgba(255, 255, 255, 0.09);
        border: 1.5px solid rgba(246, 207, 101, 0.65);
        border-left: 7px solid #F6CF65;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.3);
      }
      .tsny-logo-box {
        width: 54px; height: 54px;
        border-radius: 12px;
        background: #FFFFFF;
        padding: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
        border: 1.5px solid rgba(18, 86, 182, 0.22);
        flex-shrink: 0;
      }
      .tsny-logo-box img { width: 100%; height: 100%; object-fit: contain; display: block; }
      .tsny-brand-meta { font-family: 'Outfit', system-ui, sans-serif; line-height: 1.18; }
      .tsny-brand-name {
        display: block;
        font-size: 20px;
        font-weight: 900;
        letter-spacing: 0.04em;
        text-transform: uppercase;
      }
      .tsny-brand-sub {
        display: block;
        font-size: 12.5px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-top: 2px;
      }
      .tsny-brand-tag {
        display: block;
        font-size: 11px;
        font-weight: 600;
        margin-top: 3px;
        opacity: 0.85;
      }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-brand-name { color: #0D47A1; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-brand-sub { color: #F25C19; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-brand-tag { color: #2B5E86; }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-brand-name { color: #FFFFFF; }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-brand-sub { color: #F6CF65; }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-brand-tag { color: #D6CFC7; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-brand-name { color: #FFFFFF; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-brand-sub { color: #F6CF65; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-brand-tag { color: #BAE6FD; }

      .tsny-display-h2 {
        margin: 0 0 12px !important;
        font-family: 'Outfit', system-ui, sans-serif !important;
        font-size: clamp(34px, 4.6vw, 58px) !important;
        font-weight: 900 !important;
        line-height: 0.98 !important;
        letter-spacing: -0.02em !important;
        text-transform: uppercase !important;
      }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-display-h2 { color: #2D2D2D !important; }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-display-h2 .tsny-yr-accent { color: #DF5F46 !important; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-display-h2 { color: #F25C19 !important; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-display-h2 .tsny-yr-accent { color: #1256B6 !important; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-display-h2 {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        text-transform: none !important;
        color: #FFFFFF !important;
      }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-display-h2 .tsny-yr-accent {
        background: linear-gradient(120deg, #F6CF65 0%, #FFF3C4 52%, #D49B2A 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent !important;
        -webkit-text-fill-color: transparent !important;
      }

      .tsny-lead-copy {
        margin: 0 0 18px !important;
        font-family: 'Outfit', system-ui, sans-serif !important;
        font-size: 15px !important;
        line-height: 1.58 !important;
        max-width: 540px !important;
      }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-lead-copy { color: #4B4B4B !important; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-lead-copy { color: #215175 !important; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-lead-copy { color: #DCE6F2 !important; }

      .tsny-div-row { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 14px; cursor: default; }
      .tsny-div-chip {
        margin: 0 !important;
        padding: 6px 13px !important;
        min-height: 0 !important;
        border-radius: 999px !important;
        font-family: 'Outfit', system-ui, sans-serif !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
        cursor: pointer !important;
        box-shadow: none !important;
        transition: all 0.2s ease !important;
      }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-div-chip { background: #EFE9E1 !important; color: #333333 !important; border: 1px solid #DDD4C8 !important; }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-div-chip.active { background: #DFB92D !important; color: #1F1F1F !important; border-color: #C7A01E !important; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-div-chip { background: rgba(255, 255, 255, 0.72) !important; color: #124C8A !important; border: 1px solid rgba(18, 86, 182, 0.24) !important; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-div-chip.active { background: #1256B6 !important; color: #FFFFFF !important; border-color: #1256B6 !important; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-div-chip { background: rgba(255, 255, 255, 0.08) !important; color: #E2E8F0 !important; border: 1px solid rgba(246, 207, 101, 0.28) !important; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-div-chip.active { background: rgba(246, 207, 101, 0.22) !important; color: #FFF3C4 !important; border-color: #F6CF65 !important; }

      .tsny-div-box {
        padding: 13px 16px;
        border-radius: 12px;
        margin: 0 0 20px;
        font-family: 'Outfit', system-ui, sans-serif;
        font-size: 13.5px;
        line-height: 1.5;
        cursor: default;
      }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-div-box { background: #F2ECE4; border-left: 4px solid #DF5F46; color: #333333; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-div-box { background: rgba(255, 255, 255, 0.75); border-left: 4px solid #F25C19; color: #133E63; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-div-box { background: rgba(255, 255, 255, 0.06); border-left: 4px solid #F6CF65; color: #E5EDF6; }
      .tsny-div-box a { display: inline-block; margin-top: 6px; font-weight: 800; text-decoration: none; }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-div-box a { color: #B8422C !important; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-div-box a { color: #1256B6 !important; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-div-box a { color: #F6CF65 !important; }

      .tsny-cta-row { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
      .tsny-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        margin: 0 !important;
        padding: 12px 20px !important;
        min-height: 0 !important;
        font-family: 'Outfit', system-ui, sans-serif !important;
        font-size: 13.5px !important;
        font-weight: 800 !important;
        letter-spacing: 0.02em !important;
        line-height: 1.2 !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        cursor: pointer !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
      }
      .tsny-btn:hover { transform: translateY(-2px) !important; }

      .tsny-stage-wrap[data-tpl="editorial"] .tsny-btn-main { background: #2D2D2D !important; color: #FFFFFF !important; border: 1.5px solid #2D2D2D !important; border-radius: 6px !important; box-shadow: 0 10px 24px rgba(45, 45, 45, 0.2) !important; }
      .tsny-stage-wrap[data-tpl="editorial"] .tsny-btn-sec { background: transparent !important; color: #2D2D2D !important; border: 1.5px solid #2D2D2D !important; border-radius: 6px !important; box-shadow: none !important; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-btn-main { background: #F25C19 !important; color: #FFFFFF !important; border: 1.5px solid #F25C19 !important; border-radius: 999px !important; box-shadow: 0 10px 24px rgba(242, 92, 25, 0.34) !important; }
      .tsny-stage-wrap[data-tpl="winter"] .tsny-btn-sec { background: #FFFFFF !important; color: #1256B6 !important; border: 1.5px solid #1256B6 !important; border-radius: 999px !important; box-shadow: none !important; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-btn-main { background: linear-gradient(135deg, #F6CF65 0%, #D49B2A 100%) !important; color: #091529 !important; border: 1.5px solid #FFF4CC !important; border-radius: 10px !important; box-shadow: 0 10px 26px rgba(232, 186, 78, 0.34) !important; }
      .tsny-stage-wrap[data-tpl="royal"] .tsny-btn-sec { background: rgba(255, 255, 255, 0.08) !important; color: #FFFFFF !important; border: 1.5px solid rgba(246, 207, 101, 0.58) !important; border-radius: 10px !important; box-shadow: none !important; }

      .tsny-oem-foot {
        margin-top: 24px;
        padding-top: 16px;
        border-top: 1px solid rgba(127, 127, 127, 0.22);
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 10px;
        font-family: 'Outfit', system-ui, sans-serif;
        font-size: 11.5px;
        opacity: 0.85;
      }

      /* 6. Ambient Celebration Canvas (Below Header) */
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

      /* 7. Polished Modal */
      #tsny-modal {
        position: fixed;
        inset: 0;
        z-index: 1000001;
        background: rgba(6, 12, 24, 0.84);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
      }
      #tsny-modal.open { display: flex; }
      .tsny-modal-shell {
        position: relative;
        max-width: 1100px;
        width: 100%;
        max-height: 92vh;
        overflow-y: auto;
        background: #0D1B30;
        border: 1.5px solid rgba(246, 207, 101, 0.55);
        border-radius: 22px;
        box-shadow: 0 32px 96px rgba(0, 0, 0, 0.65);
        display: grid;
        grid-template-columns: 1.24fr 0.96fr;
      }
      .tsny-modal-close {
        position: absolute !important;
        top: 14px !important;
        right: 14px !important;
        z-index: 10 !important;
        width: 38px !important;
        height: 38px !important;
        min-width: 38px !important;
        min-height: 38px !important;
        padding: 0 !important;
        margin: 0 !important;
        border-radius: 50% !important;
        border: 1.5px solid rgba(255, 255, 255, 0.32) !important;
        background: rgba(9, 18, 34, 0.9) !important;
        color: #FFFFFF !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 22px !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        cursor: pointer !important;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.38) !important;
        transition: background 0.2s ease, transform 0.2s ease !important;
      }
      .tsny-modal-close:hover {
        background: #DF5F46 !important;
        border-color: #FFFFFF !important;
        transform: scale(1.06) !important;
      }
      .tsny-modal-canvas-col {
        background: #08101E;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 14px;
        border-right: 1px solid rgba(255, 255, 255, 0.12);
      }
      #tsnyCardCanvas {
        width: 100%;
        height: auto;
        border-radius: 14px;
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.55);
        display: block;
      }
      .tsny-modal-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        padding: 5px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
      }
      .tsny-modal-tab {
        margin: 0 !important;
        padding: 7px 14px !important;
        min-height: 0 !important;
        border: none !important;
        border-radius: 999px !important;
        background: transparent !important;
        color: #CBD5E1 !important;
        font-family: 'Outfit', system-ui, sans-serif !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
        cursor: pointer !important;
        box-shadow: none !important;
      }
      .tsny-modal-tab.active {
        background: linear-gradient(135deg, #F6CF65 0%, #DF9B26 100%) !important;
        color: #0B1526 !important;
      }
      .tsny-modal-body {
        padding: 40px 32px 34px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: #FFFFFF;
        font-family: 'Outfit', system-ui, sans-serif;
      }
      .tsny-modal-kicker {
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #F6CF65;
        margin: 0 0 10px;
      }
      .tsny-modal-title {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-size: 38px !important;
        font-weight: 700 !important;
        line-height: 1.06 !important;
        color: #FFFFFF !important;
        margin: 0 0 14px !important;
      }
      .tsny-modal-title em { color: #F6CF65 !important; font-style: italic !important; }
      .tsny-modal-desc {
        font-size: 14.5px;
        line-height: 1.62;
        color: #CBD5E1;
        margin: 0 0 24px;
      }
      .tsny-modal-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
      }
      .tsny-modal-dl {
        width: 100%;
        background: linear-gradient(135deg, #F6CF65 0%, #E5A530 100%) !important;
        color: #0A1526 !important;
        border: 1.5px solid #FFF4CC !important;
        border-radius: 10px !important;
        box-shadow: 0 8px 22px rgba(246, 207, 101, 0.28) !important;
      }
      .tsny-modal-link {
        width: 100%;
        background: rgba(255, 255, 255, 0.08) !important;
        color: #FFFFFF !important;
        border: 1.5px solid rgba(255, 255, 255, 0.28) !important;
        border-radius: 10px !important;
      }

      /* Tablet & Phone Responsive Polish */
      @media (max-width: 920px) {
        .tsny-board { padding: 28px 22px; }
        .tsny-board-grid,
        .tsny-stage-wrap[data-tpl="winter"] .tsny-board-grid,
        .tsny-modal-shell { grid-template-columns: 1fr; gap: 24px; }
        .tsny-stage-wrap[data-tpl="winter"] .tsny-art-col { order: 1; }
        .tsny-stage-wrap[data-tpl="winter"] .tsny-copy-col { order: 2; }
        .tsny-art-col { min-height: 0; }
        .tsny-art-svg { max-width: 310px; }
        .tsny-modal-canvas-col { border-right: none; border-bottom: 1px solid rgba(255, 255, 255, 0.12); }
        #tsny-fw-canvas { top: 68px; height: calc(100vh - 68px); }
      }
      @media (max-width: 640px) {
        .tsny-header-pill { display: none !important; }
        .tsny-live-hero { padding-top: 14px !important; padding-bottom: 92px !important; }
        .tsny-hero-pill {
          font-size: 11.5px !important;
          padding: 6px 12px !important;
          gap: 6px !important;
        }
        .tsny-stage-wrap { padding: 22px 12px 30px !important; }
        .tsny-switcher-bar {
          flex-direction: column;
          align-items: stretch;
          text-align: center;
          gap: 10px;
          margin-bottom: 14px;
        }
        .tsny-switcher-pills {
          width: 100%;
          justify-content: center;
          border-radius: 14px;
          padding: 5px;
        }
        .tsny-tpl-btn {
          font-size: 11.5px !important;
          padding: 7px 10px !important;
          flex: 1 1 auto;
          text-align: center;
        }
        .tsny-board { padding: 22px 16px !important; border-radius: 16px !important; }
        .tsny-corner-stripe { display: none !important; }
        .tsny-art-svg { max-width: 265px !important; }
        .tsny-brand-lockup { padding: 10px 12px; gap: 10px; width: 100%; }
        .tsny-logo-box { width: 44px; height: 44px; }
        .tsny-brand-name { font-size: 16px; }
        .tsny-brand-sub { font-size: 11px; }
        .tsny-display-h2 { font-size: 34px !important; }
        .tsny-lead-copy { font-size: 14px !important; }
        .tsny-cta-row { flex-direction: column; align-items: stretch; }
        .tsny-btn { width: 100%; justify-content: center; }
        .tsny-modal-canvas-col { padding: 14px; }
        .tsny-modal-body { padding: 22px 18px 24px; }
        .tsny-modal-title { font-size: 28px !important; }
        .tsny-modal-actions { grid-template-columns: 1fr; }
        .tsny-modal-tabs { border-radius: 14px; }
        .tsny-modal-tab { font-size: 11px !important; padding: 6px 10px !important; }
      }
      @media (prefers-reduced-motion: reduce) {
        #tsny-fw-canvas, #tsny-top-foil, .tsny-spark-dot, .tsny-hero-spin, .tsny-hero-spin-rev { animation: none !important; }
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

    <!-- Full-Bleed Interactive 3-Template New Year 2027 Showcase -->
    <template id="tsny-stage-tpl">
      <section class="tsny-stage-wrap" id="tsnyStageWrap" data-tpl="winter" aria-label="Happy New Year 2027 — Techno Services Engineering Systems Pvt. Ltd.">
        <div class="tsny-switcher-bar">
          <div class="tsny-switcher-label">January 2027 Celebration Edition &middot; Choose Theme</div>
          <div class="tsny-switcher-pills" role="group" aria-label="New Year 2027 Visual Template">
            <button type="button" class="tsny-tpl-btn active" data-tsny-tpl="winter">01 &middot; Winter Sky 20/27</button>
            <button type="button" class="tsny-tpl-btn" data-tsny-tpl="editorial">02 &middot; Editorial Fireworks</button>
            <button type="button" class="tsny-tpl-btn" data-tsny-tpl="royal">03 &middot; Midnight Gold</button>
          </div>
        </div>

        <div class="tsny-board" id="tsnyBoard">
          <svg class="tsny-corner-stripe" style="left:-46px;top:42%;width:92px;height:92px;" viewBox="0 0 100 100" aria-hidden="true">
            <defs><pattern id="tsnyDiagL" width="10" height="10" patternTransform="rotate(45)" patternUnits="userSpaceOnUse"><rect width="5" height="10" fill="#2F2F2F"/></pattern></defs>
            <circle cx="50" cy="50" r="48" fill="url(#tsnyDiagL)"/>
          </svg>
          <svg class="tsny-corner-stripe" style="right:-42px;bottom:-36px;width:110px;height:110px;" viewBox="0 0 100 100" aria-hidden="true">
            <defs><pattern id="tsnyDiagR" width="10" height="10" patternTransform="rotate(45)" patternUnits="userSpaceOnUse"><rect width="5" height="10" fill="#2F2F2F"/></pattern></defs>
            <circle cx="50" cy="50" r="48" fill="url(#tsnyDiagR)"/>
          </svg>

          <div class="tsny-board-grid">
            <div class="tsny-art-col">

              <!-- ART 01: Winter Sky Botanical Wreath & Stacked 20 / 27 -->
              <div class="tsny-art-panel tsny-art-winter">
                <svg class="tsny-art-svg" viewBox="0 0 460 420" role="img" aria-label="2027 Winter Celebration Wreath">
                  <circle cx="230" cy="205" r="168" fill="#FFFFFF" opacity="0.45"/>
                  <circle cx="62" cy="86" r="5" fill="#FFFFFF"/>
                  <circle cx="404" cy="96" r="6" fill="#FFFFFF"/>
                  <circle cx="54" cy="316" r="5" fill="#FFFFFF"/>
                  <circle cx="398" cy="322" r="4.5" fill="#FFFFFF"/>
                  <polygon points="88,62 93,74 106,74 96,82 100,94 88,87 76,94 80,82 70,74 83,74" fill="#F9B233"/>
                  <polygon points="396,262 400,271 410,271 402,277 405,287 396,281 387,287 390,277 382,271 392,271" fill="#F9B233"/>
                  <polygon points="230,26 235,38 248,38 238,46 242,58 230,51 218,58 222,46 212,38 225,38" fill="#F9B233"/>
                  <g>
                    <circle cx="230" cy="205" r="144" fill="none" stroke="#1E7453" stroke-width="2.5" stroke-dasharray="6 9" opacity="0.65"/>
                    <?php
                    for ($i = 0; $i < 16; $i++) {
                        $deg = $i * 22.5;
                        $rad = deg2rad($deg);
                        $lx = round(230 + cos($rad) * 146, 1);
                        $ly = round(205 + sin($rad) * 146, 1);
                        $leafColor = ($i % 2 === 0) ? '#156A4E' : '#2E936C';
                        echo '<ellipse cx="' . $lx . '" cy="' . $ly . '" rx="17" ry="7.5" fill="' . $leafColor . '" transform="rotate(' . ($deg + 55) . ' ' . $lx . ' ' . $ly . ')"/>';
                        if ($i % 4 === 1) {
                            $bx = round(230 + cos($rad) * 158, 1);
                            $by = round(205 + sin($rad) * 158, 1);
                            $orn = ($i === 1) ? '#F25C19' : (($i === 5) ? '#55B4E6' : (($i === 9) ? '#F9B233' : '#E53935'));
                            echo '<circle cx="' . $bx . '" cy="' . $by . '" r="13" fill="' . $orn . '" stroke="#FFFFFF" stroke-width="2"/>';
                        }
                    }
                    ?>
                  </g>
                  <text x="230" y="192" text-anchor="middle" fill="#1256B6" font-family="Outfit, sans-serif" font-weight="900" font-size="110" letter-spacing="8">20</text>
                  <text x="230" y="288" text-anchor="middle" fill="#1256B6" font-family="Outfit, sans-serif" font-weight="900" font-size="110" letter-spacing="8">27</text>
                  <g transform="translate(230,348)">
                    <path d="M-12,0 C-56,-34 -74,18 -14,16 Z" fill="#F24322"/>
                    <path d="M12,0 C56,-34 74,18 14,16 Z" fill="#F24322"/>
                    <path d="M-8,12 L-34,54 L-12,44 L-2,16 Z" fill="#D93214"/>
                    <path d="M8,12 L34,54 L12,44 L2,16 Z" fill="#D93214"/>
                    <rect x="-14" y="-8" width="28" height="24" rx="8" fill="#FF5A36"/>
                  </g>
                </svg>
              </div>

              <!-- ART 02: Editorial Bauhaus Geometric Fireworks -->
              <div class="tsny-art-panel tsny-art-editorial">
                <svg class="tsny-art-svg" viewBox="0 0 480 410" role="img" aria-label="Geometric Gold and Coral Fireworks Jan 2027">
                  <g class="tsny-hero-spin-rev" fill="#DF5F46">
                    <circle cx="96" cy="195" r="7"/>
                    <?php
                    for ($ring = 1; $ring <= 3; $ring++) {
                        $rad = $ring * 20;
                        $cnt = $ring * 8;
                        $dr  = 4.8 - ($ring * 0.7);
                        for ($i = 0; $i < $cnt; $i++) {
                            $a = (2 * M_PI * $i) / $cnt;
                            $cx = round(96 + cos($a) * $rad, 1);
                            $cy = round(195 + sin($a) * $rad, 1);
                            echo '<circle cx="' . $cx . '" cy="' . $cy . '" r="' . $dr . '"/>';
                        }
                    }
                    ?>
                  </g>
                  <g class="tsny-hero-spin">
                    <circle cx="242" cy="148" r="108" fill="#DFB92D"/>
                    <?php
                    for ($i = 0; $i < 16; $i++) {
                        $a = (2 * M_PI * $i) / 16;
                        $x2 = round(242 + cos($a) * 108, 1);
                        $y2 = round(148 + sin($a) * 108, 1);
                        echo '<line x1="242" y1="148" x2="' . $x2 . '" y2="' . $y2 . '" stroke="#FAF7F2" stroke-width="2.4"/>';
                    }
                    ?>
                    <circle cx="242" cy="148" r="6" fill="#FAF7F2"/>
                  </g>
                  <g class="tsny-hero-spin-rev">
                    <?php
                    for ($i = 0; $i < 24; $i++) {
                        $a = (2 * M_PI * $i) / 24;
                        $r1 = 12;
                        $r2 = ($i % 2 === 0) ? 78 : 56;
                        $x1 = round(370 + cos($a) * $r1, 1);
                        $y1 = round(228 + sin($a) * $r1, 1);
                        $x2 = round(370 + cos($a) * $r2, 1);
                        $y2 = round(228 + sin($a) * $r2, 1);
                        echo '<line x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '" stroke="#DF5F46" stroke-width="4.5" stroke-linecap="round"/>';
                    }
                    ?>
                    <circle cx="370" cy="228" r="9" fill="#DF5F46"/>
                  </g>
                  <g class="tsny-hero-spin">
                    <circle cx="98" cy="296" r="56" fill="#323232"/>
                    <?php
                    for ($i = 0; $i < 16; $i++) {
                        $a = (2 * M_PI * $i) / 16;
                        $x2 = round(98 + cos($a) * 56, 1);
                        $y2 = round(296 + sin($a) * 56, 1);
                        echo '<line x1="98" y1="296" x2="' . $x2 . '" y2="' . $y2 . '" stroke="#FAF7F2" stroke-width="1.4" opacity="0.85"/>';
                    }
                    ?>
                  </g>
                  <text x="250" y="330" text-anchor="middle" fill="#2D2D2D" font-family="Outfit, sans-serif" font-weight="800" font-size="34" letter-spacing="2">JAN 2027</text>
                  <text x="250" y="358" text-anchor="middle" fill="#DF5F46" font-family="Outfit, sans-serif" font-weight="700" font-size="13" letter-spacing="3.5">EST. 2007 &bull; 20TH YEAR</text>
                </svg>
              </div>

              <!-- ART 03: Midnight Royal Gala -->
              <div class="tsny-art-panel tsny-art-royal">
                <svg class="tsny-art-svg" viewBox="0 0 480 390" role="img" aria-label="2027 Champagne Gold Fireworks Gala">
                  <defs>
                    <linearGradient id="tsnyGoldTxt" x1="0%" y1="0%" x2="100%" y2="100%">
                      <stop offset="0%" stop-color="#F6CF65"/>
                      <stop offset="48%" stop-color="#FFF5D4"/>
                      <stop offset="100%" stop-color="#C98E1F"/>
                    </linearGradient>
                  </defs>
                  <g class="tsny-hero-spin">
                    <?php
                    for ($i = 0; $i < 24; $i++) {
                        $a = (2 * M_PI * $i) / 24;
                        $r2 = ($i % 2 === 0) ? 74 : 46;
                        echo '<line x1="115" y1="96" x2="' . round(115 + cos($a) * $r2, 1) . '" y2="' . round(96 + sin($a) * $r2, 1) . '" stroke="#F6CF65" stroke-width="2" stroke-linecap="round" opacity="0.72"/>';
                    }
                    ?>
                  </g>
                  <g class="tsny-hero-spin-rev">
                    <?php
                    for ($i = 0; $i < 28; $i++) {
                        $a = (2 * M_PI * $i) / 28;
                        $r2 = ($i % 2 === 0) ? 84 : 54;
                        echo '<line x1="365" y1="104" x2="' . round(365 + cos($a) * $r2, 1) . '" y2="' . round(104 + sin($a) * $r2, 1) . '" stroke="#FFF0BE" stroke-width="2" stroke-linecap="round" opacity="0.65"/>';
                    }
                    ?>
                  </g>
                  <ellipse cx="240" cy="222" rx="196" ry="62" fill="none" stroke="url(#tsnyGoldTxt)" stroke-width="2.4" opacity="0.7" transform="rotate(-8 240 222)"/>
                  <text x="240" y="266" text-anchor="middle" fill="url(#tsnyGoldTxt)" font-family="Cormorant Garamond, Georgia, serif" font-weight="700" font-size="146" letter-spacing="4">2027</text>
                  <path d="M24,358 L70,358 L95,314 L132,332 L182,304 L232,332 L268,314 L294,358 L322,358 L322,330 L348,330 L348,316 L360,316 L360,330 L388,330 L388,358 L412,358 L412,324 L446,324 L446,358 L462,358 L462,374 L24,374 Z" fill="#F6CF65" opacity="0.22"/>
                </svg>
              </div>
            </div>

            <div class="tsny-copy-col">
              <div class="tsny-brand-lockup">
                <span class="tsny-logo-box"><img src="<?php echo esc_url($logo_url); ?>" alt="Techno Services" /></span>
                <div class="tsny-brand-meta">
                  <span class="tsny-brand-name">Techno Services</span>
                  <span class="tsny-brand-sub">Engineering Systems Pvt. Ltd.</span>
                  <span class="tsny-brand-tag">Concept to Commissioning &bull; Est. 2007</span>
                </div>
              </div>

              <h2 class="tsny-display-h2">Happy<br/>New Year <span class="tsny-yr-accent">2027</span></h2>
              <p class="tsny-lead-copy">
                Wishing our clients, OEM principals, and engineering partners across Eastern &amp; North-East India a year of reliable infrastructure, high-efficiency operations, and shared milestones.
              </p>

              <div class="tsny-div-row" role="tablist" aria-label="2027 Engineering Focus">
                <button type="button" class="tsny-div-chip active" role="tab" aria-selected="true" data-tsny-tab="pumping">Pumping Systems</button>
                <button type="button" class="tsny-div-chip" role="tab" aria-selected="false" data-tsny-tab="treatment">Water &amp; Solar</button>
                <button type="button" class="tsny-div-chip" role="tab" aria-selected="false" data-tsny-tab="power">Power &amp; Drives</button>
                <button type="button" class="tsny-div-chip" role="tab" aria-selected="false" data-tsny-tab="milestones">2026 Highlights</button>
              </div>

              <div class="tsny-div-box">
                <div id="tsnyTabDesc">Case-specific river water intake, slurry &amp; ash handling, HT/LT mine dewatering, hydropneumatic boosters, and HVAC pumping engineered by our team.</div>
                <a id="tsnyTabLink" href="<?php echo esc_url(home_url('/pumping/')); ?>">Explore Pumping Division &rarr;</a>
              </div>

              <div class="tsny-cta-row">
                <button type="button" class="tsny-btn tsny-btn-main" id="tsnyGalaOpenBtn">Download Official 2027 Card &darr;</button>
                <a class="tsny-btn tsny-btn-sec" href="<?php echo esc_url($contact_url); ?>">Plan 2027 Projects &rarr;</a>
              </div>
            </div>
          </div>

          <div class="tsny-oem-foot">
            <div><strong>7 Authorized OEMs:</strong> Grundfos &bull; Ion Exchange &bull; Aqua Machineries &bull; SAM Turbo &bull; Premium Transmission &bull; WEG / Marathon &bull; Bharat Bijlee</div>
            <div>&#10022; Tap anywhere on this banner for celebratory bursts</div>
          </div>
        </div>
      </section>
    </template>

    <!-- Studio Greeting Card Preview & High-Res PNG Export Modal -->
    <div id="tsny-modal" role="dialog" aria-modal="true" aria-label="Happy New Year 2027 Official Greeting Card">
      <div class="tsny-modal-shell">
        <button type="button" class="tsny-modal-close" id="tsnyModalClose" aria-label="Close">&times;</button>
        <div class="tsny-modal-canvas-col">
          <canvas id="tsnyCardCanvas" width="1600" height="900"></canvas>
          <div class="tsny-modal-tabs" role="group" aria-label="Select Card Template">
            <button type="button" class="tsny-modal-tab active" data-tsny-tpl="winter">01 &middot; Winter Sky 20/27</button>
            <button type="button" class="tsny-modal-tab" data-tsny-tpl="editorial">02 &middot; Editorial Fireworks</button>
            <button type="button" class="tsny-modal-tab" data-tsny-tpl="royal">03 &middot; Midnight Gold</button>
          </div>
        </div>
        <div class="tsny-modal-body">
          <p class="tsny-modal-kicker">Official New Year Greeting &middot; January 2027</p>
          <h2 class="tsny-modal-title">Concept to Commissioning &mdash; <em>Ready for 2027</em></h2>
          <p class="tsny-modal-desc">
            Switch between all three 2027 editions&mdash;<strong>Winter Sky 20/27</strong>, <strong>Editorial Fireworks</strong>, and <strong>Midnight Gold</strong>&mdash;and download a crisp 1600&times;900 PNG with our highlighted company lockup and original emblem.
          </p>
          <div class="tsny-modal-actions">
            <button type="button" class="tsny-btn tsny-modal-dl" id="tsnyDownloadPng">Download HD PNG &darr;</button>
            <a class="tsny-btn tsny-modal-link" href="<?php echo esc_url($contact_url); ?>">Plan 2027 Projects &rarr;</a>
          </div>
        </div>
      </div>
    </div>

    <script id="ts-newyear-2027-js" data-no-optimize="1" data-no-defer="1" data-cfasync="false">
      (function () {
        var CUTOFF = Date.parse('2027-01-31T23:59:59+05:30');
        if (Date.now() > CUTOFF) return;

        var LOGO_URL = <?php echo wp_json_encode($logo_url); ?>;
        var BASE_URL = <?php echo wp_json_encode(home_url('/')); ?>;
        var IS_HOME  = <?php echo $is_home ? 'true' : 'false'; ?>;
        var DARK_SPARK_SVG = '<svg class="tsny-pill-ico" viewBox="0 0 24 24" fill="#0E1726" aria-hidden="true"><path d="M12 1.5l2.35 7.15L21.5 11l-7.15 2.35L12 20.5l-2.35-7.15L2.5 11l7.15-2.35L12 1.5z"/><circle cx="19" cy="4.5" r="1.6"/></svg>';

        var modal    = document.getElementById('tsny-modal');
        var paused   = localStorage.getItem('tsny_2027_paused') === '1';
        var savedTpl = localStorage.getItem('tsny_2027_tpl_v2');
        var tpl      = (savedTpl === 'editorial' || savedTpl === 'royal' || savedTpl === 'winter') ? savedTpl : 'winter';
        var logoImg  = null;

        var TAB_DATA = {
          pumping: {
            desc: 'Case-specific river water intake, slurry & ash handling, HT/LT mine dewatering, hydropneumatic boosters, and HVAC pumping engineered by our team.',
            link: BASE_URL + 'pumping/',
            cta: 'Explore Pumping Division \u2192'
          },
          treatment: {
            desc: 'Battery-free 24VDC Dawn-to-Dusk Solar RO skids, Auto-Backwash Iron Removal Filters (Fe < 0.5 ppm), WTP, ETP & STP plants commissioned across East & NE India.',
            link: BASE_URL + 'renewable-energy-products/',
            cta: 'Explore Water & Solar Systems \u2192'
          },
          power: {
            desc: 'High-efficiency IE3/IE5 drives, HT motors up to 11 kV, precision industrial gearboxes, and VFD/PLC automation engineered for lower lifecycle energy cost.',
            link: BASE_URL + 'power-transmission/',
            cta: 'Explore Power Transmission \u2192'
          },
          milestones: {
            desc: 'Building on DST / Visva-Bharati solar community water handovers, industrial retrofits, and internal team Accountability workshops as we step into 2027.',
            link: BASE_URL + 'projects/',
            cta: 'Inspect Executed Projects \u2192'
          }
        };

        function rrect(ctx, x, y, w, h, r) {
          ctx.beginPath();
          ctx.moveTo(x + r, y);
          ctx.arcTo(x + w, y, x + w, y + h, r);
          ctx.arcTo(x + w, y + h, x, y + h, r);
          ctx.arcTo(x, y + h, x, y, r);
          ctx.arcTo(x, y, x + w, y, r);
          ctx.closePath();
        }

        function drawFittedPill(ctx, x, y, h, radius, bgCol, textCol, fontSpec, label) {
          ctx.save();
          ctx.font = fontSpec;
          var tw = ctx.measureText(label).width;
          var w = Math.ceil(tw + 56);
          ctx.fillStyle = bgCol;
          rrect(ctx, x, y, w, h, radius);
          ctx.fill();
          ctx.fillStyle = textCol;
          ctx.textBaseline = 'middle';
          ctx.textAlign = 'center';
          ctx.fillText(label, x + w / 2, y + h / 2 + 1);
          ctx.restore();
        }

        function drawBrandPlaque(ctx, opts) {
          var x = opts.x, y = opts.y, w = opts.w, h = opts.h;
          ctx.save();
          // Subtle card shadow
          ctx.shadowColor = opts.shadow || 'rgba(10, 25, 50, 0.16)';
          ctx.shadowBlur = 24;
          ctx.shadowOffsetY = 8;
          ctx.fillStyle = opts.bg;
          rrect(ctx, x, y, w, h, 20);
          ctx.fill();
          ctx.restore();

          // Border + bold left accent stripe
          ctx.save();
          ctx.strokeStyle = opts.border;
          ctx.lineWidth = 3;
          rrect(ctx, x, y, w, h, 20);
          ctx.stroke();

          ctx.beginPath();
          rrect(ctx, x, y, w, h, 20);
          ctx.clip();
          ctx.fillStyle = opts.stripe;
          ctx.fillRect(x, y, 14, h);
          ctx.restore();

          // Crisp original TS logo inside rounded white frame
          var ls = 92;
          var lx = x + 30;
          var ly = y + Math.round((h - ls) / 2);
          ctx.save();
          ctx.fillStyle = '#FFFFFF';
          rrect(ctx, lx, ly, ls, ls, 16);
          ctx.fill();
          ctx.strokeStyle = opts.logoBorder;
          ctx.lineWidth = 2.5;
          ctx.stroke();
          if (logoImg) {
            ctx.drawImage(logoImg, lx + 7, ly + 7, ls - 14, ls - 14);
          }
          ctx.restore();

          // Prominent Company Name Typography
          var tx = lx + ls + 22;
          ctx.textAlign = 'left';
          ctx.textBaseline = 'alphabetic';

          ctx.fillStyle = opts.nameCol;
          ctx.font = '900 44px Outfit, system-ui, sans-serif';
          ctx.fillText('TECHNO SERVICES', tx, y + 58);

          ctx.fillStyle = opts.subCol;
          ctx.font = '800 22px Outfit, system-ui, sans-serif';
          ctx.fillText('ENGINEERING SYSTEMS PVT. LTD.', tx, y + 90);

          ctx.fillStyle = opts.tagCol;
          ctx.font = '700 14px Outfit, system-ui, sans-serif';
          ctx.fillText('CONCEPT TO COMMISSIONING  \u2022  EST. 2007  \u2022  KOLKATA & GUWAHATI', tx, y + 116);
        }

        function drawStar(ctx, cx, cy, spikes, outerR, innerR, color) {
          var rot = Math.PI / 2 * 3, step = Math.PI / spikes;
          ctx.beginPath();
          ctx.moveTo(cx, cy - outerR);
          for (var i = 0; i < spikes; i++) {
            ctx.lineTo(cx + Math.cos(rot) * outerR, cy + Math.sin(rot) * outerR);
            rot += step;
            ctx.lineTo(cx + Math.cos(rot) * innerR, cy + Math.sin(rot) * innerR);
            rot += step;
          }
          ctx.closePath();
          ctx.fillStyle = color;
          ctx.fill();
        }

        function drawGoldFlowerMotif(ctx, cx, cy, r) {
          ctx.save();
          ctx.fillStyle = '#DFB92D';
          for (var i = 0; i < 5; i++) {
            var a = (Math.PI * 2 * i) / 5 - Math.PI / 2;
            ctx.beginPath();
            ctx.ellipse(cx + Math.cos(a) * (r * 0.55), cy + Math.sin(a) * (r * 0.55), r * 0.42, r * 0.22, a, 0, Math.PI * 2);
            ctx.fill();
          }
          ctx.fillStyle = '#FAF7F2';
          ctx.beginPath();
          ctx.arc(cx, cy, r * 0.16, 0, Math.PI * 2);
          ctx.fill();
          ctx.restore();
        }

        function drawStripedCircle(ctx, cx, cy, r, stripeColor) {
          ctx.save();
          ctx.beginPath();
          ctx.arc(cx, cy, r, 0, Math.PI * 2);
          ctx.clip();
          ctx.strokeStyle = stripeColor;
          ctx.lineWidth = 7;
          for (var d = -r * 2.5; d <= r * 2.5; d += 15) {
            ctx.beginPath();
            ctx.moveTo(cx + d - r, cy - r);
            ctx.lineTo(cx + d + r, cy + r);
            ctx.stroke();
          }
          ctx.restore();
        }

        function drawOfficialCard() {
          var c = document.getElementById('tsnyCardCanvas');
          if (!c) return;
          var ctx = c.getContext('2d');
          if (!ctx) return;
          var W = c.width, H = c.height;

          ctx.clearRect(0, 0, W, H);
          ctx.textBaseline = 'alphabetic';
          ctx.textAlign = 'left';

          if (tpl === 'winter') {
            // TEMPLATE 01: Cerulean Frame + Winter Sky + Highlighted Company Plaque + 20/27 Wreath
            ctx.fillStyle = '#6EB1D2';
            ctx.fillRect(0, 0, W, H);
            var wBg = ctx.createLinearGradient(0, 0, W, H);
            wBg.addColorStop(0, '#E6F7FD');
            wBg.addColorStop(1, '#D2EFFA');
            ctx.fillStyle = wBg;
            rrect(ctx, 44, 44, W - 88, H - 88, 22);
            ctx.fill();

            // Soft snowdrift bottom right
            ctx.fillStyle = '#FFFFFF';
            ctx.beginPath();
            ctx.moveTo(840, H - 44);
            ctx.quadraticCurveTo(1060, H - 140, 1260, H - 96);
            ctx.quadraticCurveTo(1430, H - 155, W - 44, H - 115);
            ctx.lineTo(W - 44, H - 44);
            ctx.closePath();
            ctx.fill();

            // Floating Stars & Snow Dots
            drawStar(ctx, 690, 260, 5, 20, 9, '#F9B233');
            drawStar(ctx, 645, 682, 5, 19, 8, '#F9B233');
            drawStar(ctx, 1175, 124, 5, 23, 10, '#F9B233');
            drawStar(ctx, 1450, 560, 5, 18, 8, '#F9B233');
            ctx.fillStyle = '#FFFFFF';
            [[760,445,7],[1460,235,7],[745,740,6]].forEach(function (pt) {
              ctx.beginPath(); ctx.arc(pt[0], pt[1], pt[2], 0, Math.PI * 2); ctx.fill();
            });

            // Highlighted Prominent Company Brand Plaque
            drawBrandPlaque(ctx, {
              x: 88, y: 74, w: 770, h: 136,
              bg: '#FFFFFF',
              border: '#1256B6',
              stripe: '#1256B6',
              logoBorder: 'rgba(18, 86, 182, 0.3)',
              nameCol: '#0D47A1',
              subCol: '#F25C19',
              tagCol: '#2B5E86',
              shadow: 'rgba(18, 86, 182, 0.16)'
            });

            // Vibrant Coral-Vermilion Headline
            ctx.fillStyle = '#F25C19';
            ctx.font = '900 92px Outfit, system-ui, sans-serif';
            ctx.fillText('HAPPY', 88, 326);
            ctx.fillText('NEW YEAR!', 88, 420);

            ctx.fillStyle = '#164268';
            ctx.font = '500 22.5px Outfit, system-ui, sans-serif';
            ctx.fillText('Wishing our clients, OEM partners, and engineering', 88, 480);
            ctx.fillText('teams across Eastern & NE India a brilliant 2027.', 88, 514);
            ctx.fillStyle = '#0D47A1';
            ctx.font = '700 21px Outfit, system-ui, sans-serif';
            ctx.fillText('Pumping \u2022 Water Treatment \u2022 Power Drives \u2022 Smart Solar', 88, 560);

            // Auto-Fitted Pill CTA
            drawFittedPill(
              ctx, 88, 608, 56, 28,
              '#F25C19', '#FFFFFF',
              '800 19px Outfit, system-ui, sans-serif',
              'WWW.TECHNOSERVICESENGINEERING.COM'
            );

            // Right Side Botanical Celebration Wreath + Stacked 20 / 27
            var wx = 1175, wy = 416, wr = 222;
            ctx.fillStyle = 'rgba(255,255,255,0.56)';
            ctx.beginPath(); ctx.arc(wx, wy, wr + 26, 0, Math.PI * 2); ctx.fill();

            for (var p = 0; p < 18; p++) {
              var deg = p * 20;
              var rad2 = (deg * Math.PI) / 180;
              var lx = wx + Math.cos(rad2) * wr;
              var ly = wy + Math.sin(rad2) * wr;
              ctx.save();
              ctx.translate(lx, ly);
              ctx.rotate(rad2 + 1.0);
              ctx.fillStyle = (p % 2 === 0) ? '#156A4E' : '#2E936C';
              ctx.beginPath(); ctx.ellipse(0, 0, 27, 11.5, 0, 0, Math.PI * 2); ctx.fill();
              ctx.restore();
              if (p % 3 === 1) {
                var ox = wx + Math.cos(rad2) * (wr + 16);
                var oy = wy + Math.sin(rad2) * (wr + 16);
                var oCols = ['#F25C19', '#F9B233', '#3CA0D0', '#E53935'];
                ctx.fillStyle = oCols[p % oCols.length];
                ctx.beginPath(); ctx.arc(ox, oy, 17, 0, Math.PI * 2); ctx.fill();
                ctx.strokeStyle = '#FFFFFF'; ctx.lineWidth = 3; ctx.stroke();
              }
            }

            // Stacked 20 / 27 centered cleanly
            ctx.fillStyle = '#1256B6';
            ctx.textAlign = 'center';
            ctx.font = '900 172px Outfit, system-ui, sans-serif';
            ctx.fillText('20', wx, wy - 14);
            ctx.fillText('27', wx, wy + 130);
            ctx.textAlign = 'left';

            // Festive Bow at Bottom of Wreath
            ctx.fillStyle = '#F24322';
            ctx.beginPath();
            ctx.ellipse(wx - 44, wy + wr + 6, 42, 23, -0.25, 0, Math.PI * 2);
            ctx.ellipse(wx + 44, wy + wr + 6, 42, 23, 0.25, 0, Math.PI * 2);
            ctx.fill();
            ctx.fillStyle = '#FF6240';
            rrect(ctx, wx - 20, wy + wr - 10, 40, 34, 12);
            ctx.fill();

            // Clean Footer
            ctx.strokeStyle = 'rgba(18, 86, 182, 0.16)';
            ctx.lineWidth = 1.5;
            ctx.beginPath(); ctx.moveTo(88, 772); ctx.lineTo(W - 88, 772); ctx.stroke();
            ctx.fillStyle = '#164268';
            ctx.font = '600 16px Outfit, system-ui, sans-serif';
            ctx.fillText('Authorized OEMs: Grundfos \u2022 Ion Exchange \u2022 Aqua Machineries \u2022 SAM Turbo \u2022 Premium Transmission \u2022 WEG/Marathon \u2022 Bharat Bijlee', 88, 812);

          } else if (tpl === 'editorial') {
            // TEMPLATE 02: Warm Stone Frame + Editorial Ivory Canvas + Highlighted Dark-Gold Brand Plaque
            ctx.fillStyle = '#EAE3DC';
            ctx.fillRect(0, 0, W, H);
            ctx.fillStyle = '#FAF7F2';
            rrect(ctx, 44, 44, W - 88, H - 88, 18);
            ctx.fill();

            drawStripedCircle(ctx, 48, 475, 68, '#2E2E2E');
            drawStripedCircle(ctx, W - 48, H - 56, 84, '#2E2E2E');
            drawGoldFlowerMotif(ctx, W - 210, H - 148, 30);

            // Highlighted Prominent Charcoal + Gold Company Brand Plaque
            drawBrandPlaque(ctx, {
              x: 92, y: 74, w: 800, h: 136,
              bg: '#232323',
              border: '#232323',
              stripe: '#DFB92D',
              logoBorder: '#DFB92D',
              nameCol: '#FFFFFF',
              subCol: '#F6CF65',
              tagCol: '#D6CFC7',
              shadow: 'rgba(35, 35, 35, 0.18)'
            });

            // Dotted Coral Burst (Left)
            ctx.fillStyle = '#DF5F46';
            ctx.beginPath(); ctx.arc(218, 468, 10, 0, Math.PI * 2); ctx.fill();
            for (var ring = 1; ring <= 3; ring++) {
              var rad = ring * 27, cnt = ring * 8, dr = 6.4 - ring * 0.9;
              for (var i = 0; i < cnt; i++) {
                var a = (Math.PI * 2 * i) / cnt;
                ctx.beginPath();
                ctx.arc(218 + Math.cos(a) * rad, 468 + Math.sin(a) * rad, dr, 0, Math.PI * 2);
                ctx.fill();
              }
            }

            // Hero Golden-Ochre Sunburst Disc
            ctx.fillStyle = '#DFB92D';
            ctx.beginPath(); ctx.arc(412, 404, 142, 0, Math.PI * 2); ctx.fill();
            ctx.strokeStyle = '#FAF7F2';
            ctx.lineWidth = 3.5;
            for (var j = 0; j < 16; j++) {
              var aj = (Math.PI * 2 * j) / 16;
              ctx.beginPath();
              ctx.moveTo(412, 404);
              ctx.lineTo(412 + Math.cos(aj) * 142, 404 + Math.sin(aj) * 142);
              ctx.stroke();
            }
            ctx.fillStyle = '#FAF7F2';
            ctx.beginPath(); ctx.arc(412, 404, 9, 0, Math.PI * 2); ctx.fill();

            // Coral Sunburst (Right of Gold)
            ctx.strokeStyle = '#DF5F46';
            ctx.lineCap = 'round';
            ctx.lineWidth = 6;
            for (var k = 0; k < 24; k++) {
              var ak = (Math.PI * 2 * k) / 24;
              var rk = (k % 2 === 0) ? 100 : 72;
              ctx.beginPath();
              ctx.moveTo(585 + Math.cos(ak) * 16, 524 + Math.sin(ak) * 16);
              ctx.lineTo(585 + Math.cos(ak) * rk, 524 + Math.sin(ak) * rk);
              ctx.stroke();
            }
            ctx.fillStyle = '#DF5F46';
            ctx.beginPath(); ctx.arc(585, 524, 12, 0, Math.PI * 2); ctx.fill();

            // Charcoal Spoked Wheel
            ctx.fillStyle = '#313131';
            ctx.beginPath(); ctx.arc(218, 624, 74, 0, Math.PI * 2); ctx.fill();
            ctx.strokeStyle = '#FAF7F2';
            ctx.lineWidth = 2;
            for (var m = 0; m < 16; m++) {
              var am = (Math.PI * 2 * m) / 16;
              ctx.beginPath();
              ctx.moveTo(218, 624);
              ctx.lineTo(218 + Math.cos(am) * 74, 624 + Math.sin(am) * 74);
              ctx.stroke();
            }

            // JAN 2027 Stamp
            ctx.fillStyle = '#2B2B2B';
            ctx.font = '800 48px Outfit, system-ui, sans-serif';
            ctx.fillText('JAN 2027', 330, 668);
            ctx.fillStyle = '#DF5F46';
            ctx.font = '700 16px Outfit, system-ui, sans-serif';
            ctx.fillText('EST. 2007  \u2022  20TH YEAR', 332, 698);

            // Right Side Bold Editorial Typography
            ctx.fillStyle = '#2D2D2D';
            ctx.font = '900 102px Outfit, system-ui, sans-serif';
            ctx.fillText('HAPPY', 784, 356);
            ctx.fillText('NEW YEAR', 784, 456);
            ctx.fillStyle = '#DF5F46';
            ctx.font = '800 32px Outfit, system-ui, sans-serif';
            ctx.fillText('2027  \u2022  KOLKATA  \u2022  GUWAHATI', 788, 510);

            ctx.fillStyle = '#4E4A45';
            ctx.font = '500 22px Outfit, system-ui, sans-serif';
            ctx.fillText('Wishing our clients, OEM partners, and engineering', 788, 562);
            ctx.fillText('teams across Eastern & NE India a prosperous 2027.', 788, 596);
            ctx.fillStyle = '#2B2B2B';
            ctx.font = '700 20px Outfit, system-ui, sans-serif';
            ctx.fillText('Pumping \u2022 Treatment \u2022 Power Drives \u2022 Smart Solar', 788, 636);

            drawFittedPill(
              ctx, 788, 672, 54, 8,
              '#2D2D2D', '#FFFFFF',
              '700 19px Outfit, system-ui, sans-serif',
              'WWW.TECHNOSERVICESENGINEERING.COM'
            );

            ctx.strokeStyle = 'rgba(43, 43, 43, 0.14)';
            ctx.lineWidth = 1.5;
            ctx.beginPath(); ctx.moveTo(92, 774); ctx.lineTo(W - 210, 774); ctx.stroke();

            ctx.fillStyle = '#5F5952';
            ctx.font = '600 16px Outfit, system-ui, sans-serif';
            ctx.fillText('Authorized OEMs: Grundfos \u2022 Ion Exchange \u2022 Aqua Machineries \u2022 SAM Turbo \u2022 Premium Transmission \u2022 WEG/Marathon \u2022 Bharat Bijlee', 92, 812);

          } else {
            // TEMPLATE 03: Midnight Royal Gala + Highlighted Glass-Gold Company Plaque
            var rBg = ctx.createLinearGradient(0, 0, W, H);
            rBg.addColorStop(0, '#050D1A');
            rBg.addColorStop(0.55, '#0D2140');
            rBg.addColorStop(1, '#162D50');
            ctx.fillStyle = rBg;
            ctx.fillRect(0, 0, W, H);

            var aura = ctx.createRadialGradient(1195, 410, 30, 1195, 410, 420);
            aura.addColorStop(0, 'rgba(246, 207, 101, 0.34)');
            aura.addColorStop(1, 'rgba(0, 0, 0, 0)');
            ctx.fillStyle = aura;
            ctx.fillRect(0, 0, W, H);

            ctx.strokeStyle = 'rgba(246, 207, 101, 0.65)';
            ctx.lineWidth = 3;
            rrect(ctx, 32, 32, W - 64, H - 64, 18);
            ctx.stroke();

            function goldBurst(bx, by, br, rays) {
              for (var i = 0; i < rays; i++) {
                var a = (Math.PI * 2 * i) / rays;
                var len = (i % 2 === 0) ? br : br * 0.65;
                ctx.strokeStyle = (i % 2 === 0) ? 'rgba(246,207,101,0.75)' : 'rgba(255,245,212,0.5)';
                ctx.lineWidth = (i % 2 === 0) ? 2.8 : 1.6;
                ctx.beginPath();
                ctx.moveTo(bx + Math.cos(a) * 14, by + Math.sin(a) * 14);
                ctx.lineTo(bx + Math.cos(a) * len, by + Math.sin(a) * len);
                ctx.stroke();
                ctx.fillStyle = '#FFF5D4';
                ctx.beginPath();
                ctx.arc(bx + Math.cos(a) * len, by + Math.sin(a) * len, 2.8, 0, Math.PI * 2);
                ctx.fill();
              }
            }
            goldBurst(1015, 185, 92, 24);
            goldBurst(1380, 200, 120, 28);
            goldBurst(1425, 575, 68, 18);

            // Subtle Industrial & Howrah Bridge Silhouette
            ctx.save();
            ctx.fillStyle = 'rgba(246, 207, 101, 0.16)';
            ctx.beginPath();
            ctx.moveTo(860, 720);
            ctx.lineTo(930, 720); ctx.lineTo(975, 650); ctx.lineTo(1040, 680);
            ctx.lineTo(1125, 636); ctx.lineTo(1210, 680); ctx.lineTo(1275, 650);
            ctx.lineTo(1320, 720); ctx.lineTo(1370, 720); ctx.lineTo(1370, 675);
            ctx.lineTo(1420, 675); ctx.lineTo(1420, 650); ctx.lineTo(1442, 650);
            ctx.lineTo(1442, 675); ctx.lineTo(1510, 675); ctx.lineTo(1510, 720);
            ctx.lineTo(1510, 734); ctx.lineTo(860, 734);
            ctx.closePath();
            ctx.fill();
            ctx.restore();

            // Highlighted Glass-Gold Company Brand Plaque
            drawBrandPlaque(ctx, {
              x: 84, y: 74, w: 780, h: 136,
              bg: 'rgba(255, 255, 255, 0.09)',
              border: 'rgba(246, 207, 101, 0.72)',
              stripe: '#F6CF65',
              logoBorder: '#F6CF65',
              nameCol: '#FFFFFF',
              subCol: '#F6CF65',
              tagCol: '#BAE6FD',
              shadow: 'rgba(0, 0, 0, 0.35)'
            });

            ctx.fillStyle = '#FFFFFF';
            ctx.font = '700 76px Georgia, serif';
            ctx.fillText('Happy New Year', 84, 344);

            ctx.fillStyle = '#F6CF65';
            ctx.font = '700 26px Outfit, system-ui, sans-serif';
            ctx.fillText('Powering Industrial & Infrastructure Progress', 84, 404);

            ctx.fillStyle = '#DCE6F2';
            ctx.font = '400 22px Outfit, system-ui, sans-serif';
            ctx.fillText('Wishing our esteemed clients, OEM principals, and engineering', 84, 468);
            ctx.fillText('teams across Eastern & North-East India a prosperous 2027.', 84, 504);
            ctx.fillText('Pumping  \u2022  Water Treatment  \u2022  Power Drives  \u2022  Smart Solar', 84, 550);

            drawFittedPill(
              ctx, 84, 602, 54, 10,
              '#F6CF65', '#081426',
              '800 18px Outfit, system-ui, sans-serif',
              'WWW.TECHNOSERVICESENGINEERING.COM'
            );

            // Monumental Gold 2027 + Orbital Accent
            ctx.save();
            ctx.strokeStyle = 'rgba(246, 207, 101, 0.58)';
            ctx.lineWidth = 2.5;
            ctx.beginPath();
            ctx.ellipse(1215, 430, 265, 76, -0.14, 0, Math.PI * 2);
            ctx.stroke();
            ctx.restore();

            var gTxt = ctx.createLinearGradient(940, 310, 1490, 500);
            gTxt.addColorStop(0, '#F6CF65');
            gTxt.addColorStop(0.5, '#FFF7DB');
            gTxt.addColorStop(1, '#C98E1F');
            ctx.fillStyle = gTxt;
            ctx.textAlign = 'center';
            ctx.font = '700 218px Georgia, serif';
            ctx.fillText('2027', 1210, 494);
            ctx.textAlign = 'left';

            ctx.strokeStyle = 'rgba(246, 207, 101, 0.25)';
            ctx.lineWidth = 1.5;
            ctx.beginPath(); ctx.moveTo(84, 735); ctx.lineTo(W - 84, 735); ctx.stroke();

            ctx.fillStyle = '#F6CF65';
            ctx.font = '700 16px Outfit, system-ui, sans-serif';
            ctx.fillText('AUTHORIZED OEMs:', 84, 775);
            ctx.fillStyle = '#E2E8F0';
            ctx.font = '500 16px Outfit, system-ui, sans-serif';
            ctx.fillText('Grundfos \u2022 Ion Exchange \u2022 Aqua Machineries \u2022 SAM Turbo \u2022 Premium Transmission \u2022 WEG/Marathon \u2022 Bharat Bijlee', 268, 775);
            ctx.fillStyle = '#94A3B8';
            ctx.font = '600 16px Outfit, system-ui, sans-serif';
            ctx.fillText('Kolkata HQ  \u2022  Guwahati Branch  \u2022  Maheshtala Works   |   www.technoservicesengineering.com', 84, 816);
          }
        }

        function applyTemplate(next) {
          tpl = (next === 'editorial' || next === 'royal') ? next : 'winter';
          localStorage.setItem('tsny_2027_tpl_v2', tpl);
          document.body.classList.toggle('tsny-tpl-winter', tpl === 'winter');
          document.body.classList.toggle('tsny-tpl-royal', tpl === 'royal');
          var wrap = document.getElementById('tsnyStageWrap');
          if (wrap) wrap.setAttribute('data-tpl', tpl);
          document.querySelectorAll('[data-tsny-tpl]').forEach(function (btn) {
            btn.classList.toggle('active', btn.getAttribute('data-tsny-tpl') === tpl);
          });
          drawOfficialCard();
        }

        function syncFx() {
          document.body.classList.toggle('tsny-fx-paused', paused);
          var b = document.getElementById('tsnyTopFxBtn');
          if (b) {
            b.style.opacity = paused ? '0.68' : '1';
            b.innerHTML = '<span class="tsny-fx-dot"></span><span>' + (paused ? 'FX Off' : 'FX On') + '</span>';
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

        (function () {
          var img = new Image();
          img.crossOrigin = 'anonymous';
          img.onload = function () { logoImg = img; drawOfficialCard(); };
          img.src = LOGO_URL;
          if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(drawOfficialCard);
          }
        })();

        // Adaptive Celebration Particle Engine
        var fwCanvas = document.getElementById('tsny-fw-canvas');
        var fwCtx = fwCanvas ? fwCanvas.getContext('2d') : null;
        var particles = [];
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function resizeFw() {
          if (!fwCanvas) return;
          fwCanvas.width = window.innerWidth;
          fwCanvas.height = Math.max(200, window.innerHeight - (window.innerWidth < 920 ? 68 : 108));
        }

        function spawnBurst(x, y, count) {
          if (paused || reduceMotion || !fwCanvas) return;
          var palettes = {
            editorial: ['#DFB92D', '#DF5F46', '#2D2D2D', '#F7D774', '#E8836B'],
            winter:    ['#F25C19', '#1256B6', '#F9B233', '#FFFFFF', '#55B4E6'],
            royal:     ['#F6CF65', '#FFF2C6', '#E5A93B', '#FFFFFF', '#38BDF8']
          };
          var cols = palettes[tpl] || palettes.winter;
          var n = count || 34;
          for (var i = 0; i < n; i++) {
            var a = (Math.PI * 2 * i) / n + (Math.random() - 0.5) * 0.22;
            var spd = 1.8 + Math.random() * 4.4;
            particles.push({
              x: x, y: y,
              vx: Math.cos(a) * spd,
              vy: Math.sin(a) * spd - 0.5,
              alpha: 1,
              decay: 0.012 + Math.random() * 0.011,
              size: 2 + Math.random() * 2.6,
              rect: (tpl === 'editorial' && i % 3 === 0),
              rot: Math.random() * Math.PI,
              color: cols[Math.floor(Math.random() * cols.length)]
            });
          }
          if (particles.length > 240) particles.splice(0, particles.length - 240);
        }

        if (fwCanvas && fwCtx && !reduceMotion) {
          resizeFw();
          window.addEventListener('resize', resizeFw, { passive: true });
          setTimeout(function () { spawnBurst(window.innerWidth * 0.78, 120, 32); }, 500);
          setTimeout(function () { spawnBurst(window.innerWidth * 0.22, 165, 26); }, 1350);
          setInterval(function () {
            if (!paused && !document.hidden && particles.length < 34) {
              spawnBurst(
                window.innerWidth * (0.14 + Math.random() * 0.72),
                60 + Math.random() * Math.min(240, fwCanvas.height * 0.42),
                24
              );
            }
          }, 5600);

          (function loop() {
            fwCtx.clearRect(0, 0, fwCanvas.width, fwCanvas.height);
            if (!paused) {
              for (var i = particles.length - 1; i >= 0; i--) {
                var p = particles[i];
                p.x += p.vx;
                p.y += p.vy;
                p.vy += 0.045;
                p.vx *= 0.985;
                p.rot += 0.08;
                p.alpha -= p.decay;
                if (p.alpha <= 0) { particles.splice(i, 1); continue; }
                fwCtx.save();
                fwCtx.globalAlpha = Math.max(0, p.alpha);
                fwCtx.fillStyle = p.color;
                if (p.rect) {
                  fwCtx.translate(p.x, p.y);
                  fwCtx.rotate(p.rot);
                  fwCtx.fillRect(-p.size, -p.size * 0.55, p.size * 2, p.size * 1.1);
                } else {
                  fwCtx.beginPath();
                  fwCtx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                  fwCtx.fill();
                }
                fwCtx.restore();
              }
            }
            requestAnimationFrame(loop);
          })();
        }

        // Mobile-safe Hero Section Finder: NEVER returns an inner grid/flex column
        function findOuterHeroSection(h1El) {
          if (!h1El) return null;
          var cur = h1El.parentElement;
          var best = null;
          while (cur && cur !== document.body && cur !== document.documentElement) {
            var tag = cur.tagName;
            var id  = (cur.id || '').toLowerCase();
            var cls = (typeof cur.className === 'string' ? cur.className : '').toLowerCase();
            if (
              tag === 'MAIN' || tag === 'ARTICLE' ||
              id === 'page' || id === 'content' || id === 'primary' ||
              cls.indexOf('entry-content') !== -1 || cls.indexOf('site-main') !== -1 || cls.indexOf('ast-container') !== -1
            ) {
              break;
            }
            var r = cur.getBoundingClientRect();
            var pEl = cur.parentElement;
            var pStyle = pEl ? getComputedStyle(pEl) : null;
            var pDisp = pStyle ? pStyle.display : 'block';
            var pDir  = pStyle ? pStyle.flexDirection : '';
            var parentIsMultiCol = (pDisp.indexOf('grid') !== -1) || (pDisp.indexOf('flex') !== -1 && pDir.indexOf('row') !== -1);
            if (r.height > 220 && r.width >= window.innerWidth * 0.90 && !parentIsMultiCol) {
              best = cur;
            }
            cur = pEl;
          }
          return best;
        }

        function applyLiveNewYearTheme() {
          // A. Top Utility Bar
          var topbar = null;
          document.querySelectorAll('div, section, nav, header').forEach(function (el) {
            var r = el.getBoundingClientRect();
            if (r.top >= -4 && r.top <= 18 && r.height >= 24 && r.height <= 68 && r.width > window.innerWidth * 0.85) {
              var txt = el.textContent || '';
              if (txt.indexOf('Est. 2007') !== -1 || txt.indexOf('98316') !== -1) topbar = el;
            }
          });
          if (topbar && !topbar.classList.contains('tsny-live-topbar')) {
            topbar.classList.add('tsny-live-topbar');
            var lights = document.createElement('div');
            lights.id = 'tsny-star-lights';
            lights.setAttribute('aria-hidden', 'true');
            var pal = ['gold', 'coral', 'sky', 'white'];
            var cnt = window.innerWidth < 768 ? 14 : 36;
            for (var i = 0; i < cnt; i++) {
              var sp = document.createElement('span');
              sp.className = 'tsny-spark-dot ' + pal[i % pal.length];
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

          // B. Sticky Main Header Celebratory Pill
          var header = null;
          document.querySelectorAll('header, nav, div').forEach(function (el) {
            if (el === topbar || (topbar && el.contains(topbar))) return;
            var r = el.getBoundingClientRect();
            if (r.top >= -5 && r.top <= 115 && r.height >= 48 && r.height <= 115 && r.width > window.innerWidth * 0.85) {
              var txt = el.textContent || '';
              if (txt.indexOf('Solutions') !== -1 && txt.indexOf('Partner Brands') !== -1) header = el;
            }
          });
          if (header && !header.querySelector('.tsny-header-pill')) {
            var brandLink = header.querySelector('a');
            if (brandLink && brandLink.parentNode) {
              var hBtn = document.createElement('button');
              hBtn.type = 'button';
              hBtn.className = 'tsny-header-pill';
              hBtn.setAttribute('aria-label', 'Open Official New Year 2027 Card');
              hBtn.innerHTML = DARK_SPARK_SVG + '<span>Happy 2027</span>';
              hBtn.addEventListener('click', openModal);
              brandLink.parentNode.insertBefore(hBtn, brandLink.nextSibling);
            }
          }

          // C. Above-the-Fold Hero Transformation
          var h1 = document.querySelector('h1');
          var hero = findOuterHeroSection(h1);

          if (h1) {
            h1.querySelectorAll('span, em, strong, b, mark').forEach(function (sp) {
              sp.style.setProperty('background', 'linear-gradient(115deg, #F6CF65 0%, #FFF3C4 48%, #E5A93B 100%)', 'important');
              sp.style.setProperty('-webkit-background-clip', 'text', 'important');
              sp.style.setProperty('background-clip', 'text', 'important');
              sp.style.setProperty('color', 'transparent', 'important');
              sp.style.setProperty('-webkit-text-fill-color', 'transparent', 'important');
            });
            if (!document.querySelector('.tsny-hero-pill') && h1.parentNode) {
              var pill = document.createElement('button');
              pill.type = 'button';
              pill.className = 'tsny-hero-pill';
              pill.innerHTML = DARK_SPARK_SVG + '<span>Happy New Year 2027 &middot; Official 2027 Cards</span><span class="tsny-pill-arrow">&rarr;</span>';
              pill.addEventListener('click', openModal);
              h1.parentNode.insertBefore(pill, h1.parentNode.firstChild);
            }
          }

          if (hero && hero !== document.body && !hero.classList.contains('tsny-live-hero')) {
            hero.classList.add('tsny-live-hero');

            var decor = document.createElement('div');
            decor.className = 'tsny-hero-decor';
            decor.setAttribute('aria-hidden', 'true');
            decor.innerHTML =
              '<svg viewBox="0 0 1440 740" preserveAspectRatio="xMidYMid slice" style="width:100%;height:100%;opacity:0.42;">' +
                '<defs><radialGradient id="tsnyBgGlow" cx="50%" cy="50%" r="50%"><stop offset="0%" stop-color="#F6CF65" stop-opacity="0.35"/><stop offset="100%" stop-color="#F6CF65" stop-opacity="0"/></radialGradient></defs>' +
                '<circle cx="110" cy="140" r="150" fill="url(#tsnyBgGlow)"/>' +
                '<g class="tsny-hero-spin" stroke="#F6CF65" stroke-linecap="round" fill="none">' +
                  '<circle cx="110" cy="140" r="88" stroke-width="1" stroke-dasharray="3 10" opacity="0.5"/>' +
                  '<circle cx="110" cy="140" r="46" stroke-width="1" stroke-dasharray="2 8" opacity="0.65"/>' +
                  '<line x1="110" y1="62" x2="110" y2="218" stroke-width="1.3" opacity="0.55"/>' +
                  '<line x1="32" y1="140" x2="188" y2="140" stroke-width="1.3" opacity="0.55"/>' +
                  '<line x1="55" y1="85" x2="165" y2="195" stroke-width="1.1" opacity="0.4"/>' +
                  '<line x1="165" y1="85" x2="55" y2="195" stroke-width="1.1" opacity="0.4"/>' +
                  '<circle cx="110" cy="140" r="4" fill="#FFF3C4"/>' +
                '</g>' +
                '<g class="tsny-hero-spin-rev" stroke="#DF5F46" stroke-linecap="round" fill="none">' +
                  '<circle cx="1340" cy="105" r="72" stroke-width="1.2" stroke-dasharray="3 9" opacity="0.55"/>' +
                  '<line x1="1340" y1="42" x2="1340" y2="168" stroke-width="1.4" opacity="0.5"/>' +
                  '<line x1="1277" y1="105" x2="1403" y2="105" stroke-width="1.4" opacity="0.5"/>' +
                '</g>' +
                '<text x="720" y="655" text-anchor="middle" fill="#F6CF65" opacity="0.055" font-family="Outfit,sans-serif" font-weight="900" font-size="300" letter-spacing="18">2027</text>' +
              '</svg>';

            Array.prototype.forEach.call(hero.children, function (ch) {
              if (ch === decor) return;
              var pos = getComputedStyle(ch).position;
              if (pos === 'static') {
                ch.style.position = 'relative';
                ch.style.zIndex = '2';
              } else if (pos === 'relative') {
                ch.style.zIndex = '2';
              }
            });
            hero.appendChild(decor);

            var ctaIdx = 0;
            hero.querySelectorAll('a[href], button:not(.tsny-hero-pill)').forEach(function (el) {
              var t = (el.textContent || '').trim();
              if (/find your right|get a free quote|request|consult|contact|explore/i.test(t)) {
                el.classList.add(ctaIdx === 0 ? 'tsny-hero-cta-gold' : 'tsny-hero-cta-coral');
                ctaIdx++;
              }
            });

            var bestCard = null;
            hero.querySelectorAll('div, section, article').forEach(function (d) {
              var txt = d.textContent || '';
              var r = d.getBoundingClientRect();
              if (txt.indexOf('REAL HARDWARE') !== -1 && r.width > 260 && r.width < 660 && r.height > 280) {
                bestCard = d;
              }
            });
            if (bestCard) bestCard.classList.add('tsny-hero-card-festive');
          }

          // D. Keep Quick Enquiry cleanly aligned beside Techno AI on desktop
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
              if (fixedEl) best = { fixed: fixedEl };
            });
            return best;
          }
          function alignBottomWidgets() {
            var ai = findVisibleCornerPill(/techno ai/i);
            var enq = findVisibleCornerPill(/quick enquiry/i);
            if (ai && enq && window.innerWidth >= 640) {
              var r = ai.fixed.getBoundingClientRect();
              var btm = Math.max(12, Math.round(window.innerHeight - r.bottom));
              enq.fixed.style.setProperty('right', 'auto', 'important');
              enq.fixed.style.setProperty('left', Math.round(r.right + 10) + 'px', 'important');
              enq.fixed.style.setProperty('bottom', btm + 'px', 'important');
            }
          }
          alignBottomWidgets();
          setTimeout(alignBottomWidgets, 450);
          setTimeout(alignBottomWidgets, 1400);

          // E. Mount Full-Bleed Showcase ONLY at a Full-Width Block Boundary (Never Inside a Grid/Flex Row)
          var stageTpl = document.getElementById('tsny-stage-tpl');
          var footer = document.querySelector('footer, #colophon, .site-footer, .ts-footer');
          if (stageTpl && !document.getElementById('tsnyStageWrap')) {
            var mounted = false;
            if (IS_HOME && hero && hero.parentNode) {
              var hpStyle = getComputedStyle(hero.parentNode);
              var hpMultiCol = (hpStyle.display.indexOf('grid') !== -1) || (hpStyle.display.indexOf('flex') !== -1 && hpStyle.flexDirection.indexOf('row') !== -1);
              if (!hpMultiCol) {
                hero.parentNode.insertBefore(stageTpl.content.cloneNode(true), hero.nextSibling);
                mounted = true;
              }
            }
            if (!mounted && footer && footer.parentNode) {
              footer.parentNode.insertBefore(stageTpl.content.cloneNode(true), footer);
            }

            var gBtn = document.getElementById('tsnyGalaOpenBtn');
            if (gBtn) gBtn.addEventListener('click', openModal);

            var stageWrap = document.getElementById('tsnyStageWrap');
            if (stageWrap) {
              stageWrap.addEventListener('click', function (e) {
                if (e.target && e.target.closest && e.target.closest('button, a')) return;
                var topOff = window.innerWidth < 920 ? 68 : 108;
                spawnBurst(e.clientX, Math.max(30, e.clientY - topOff), 40);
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
                var dsc = document.getElementById('tsnyTabDesc');
                var lnk = document.getElementById('tsnyTabLink');
                if (dsc) dsc.textContent = item.desc;
                if (lnk) { lnk.href = item.link; lnk.textContent = item.cta; }
              });
            });
          }

          document.querySelectorAll('[data-tsny-tpl]').forEach(function (btn) {
            if (btn.dataset.tsnyBound) return;
            btn.dataset.tsnyBound = '1';
            btn.addEventListener('click', function () {
              applyTemplate(btn.getAttribute('data-tsny-tpl'));
              spawnBurst(window.innerWidth * 0.5, 140, 32);
            });
          });
          applyTemplate(tpl);
        }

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
              var names = { winter: 'Winter-Sky-2027', editorial: 'Editorial-Fireworks', royal: 'Midnight-Gold' };
              var a = document.createElement('a');
              a.download = 'Techno-Services-New-Year-2027-' + (names[tpl] || 'Official') + '.png';
              a.href = c.toDataURL('image/png');
              a.click();
            } catch (err) {
              alert('Right-click or long-press the greeting card preview to save the image.');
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

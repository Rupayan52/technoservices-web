<?php
/**
 * Plugin Name: Techno Services Flagship Interactive Visual Experience
 * Description: Above-the-fold Live Hardware Stage Hero, Draggable X-Ray Cutaway & Blueprint Hotspot Explorer, Animated SVG Water Transformation Simulator, Interactive Eastern & NE India Deployment Map, and Real Builds Filmstrip using verified WebP field photography.
 */

if (!defined('ABSPATH')) exit;

function tsfx_is_active_page() {
    return is_front_page() || is_page([6, 1925]) || is_page('renewable-energy-products');
}

function tsfx_img_base() {
    return home_url('/wp-content/uploads/ts-field-gallery/');
}

/* 1. PRELOAD ABOVE-THE-FOLD HERO HARDWARE IMAGE FOR INSTANT LCP */
add_action('wp_head', function () {
    if (is_admin() || (!is_front_page() && !is_page(6))) return;
    $hero_img = tsfx_img_base() . 'solar-ro-1000-lpd-skid.webp';
    echo '<link rel="preload" as="image" href="' . esc_url($hero_img) . '" fetchpriority="high">' . "\n";
}, 3);

/* 2. FLAGSHIP INTERACTIVE STYLES (ASTRA-PROOF, GPU-ACCELERATED, MOBILE-READY) */
add_action('wp_head', function () {
    if (is_admin() || !tsfx_is_active_page()) return;
    ?>
    <style id="ts-flagship-experience-css">
        /* ---------- A. ABOVE-THE-FOLD LIVE HARDWARE STAGE (HERO RIGHT) ---------- */
        .tsfx-stage {
            position: relative;
            border-radius: 22px;
            background: linear-gradient(160deg, rgba(15, 23, 42, 0.88) 0%, rgba(11, 18, 32, 0.96) 100%);
            border: 1px solid rgba(148, 163, 184, 0.22);
            box-shadow: 0 28px 70px -18px rgba(2, 6, 23, 0.72), 0 0 0 1px rgba(255, 255, 255, 0.06) inset;
            overflow: hidden;
            transform-style: preserve-3d;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.3s ease;
            will-change: transform;
        }
        .tsfx-stage:hover { border-color: rgba(56, 189, 248, 0.45); }
        .tsfx-stage-top {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            padding: 12px 16px;
            background: rgba(2, 6, 23, 0.55);
            border-bottom: 1px solid rgba(148, 163, 184, 0.14);
        }
        .tsfx-stage-tag {
            display: inline-flex; align-items: center; gap: 7px;
            font-size: 11px !important; font-weight: 700 !important; letter-spacing: 0.11em;
            text-transform: uppercase; color: #e2e8f0 !important;
        }
        .tsfx-pulse {
            width: 8px; height: 8px; border-radius: 50%; background: #34d399;
            box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.7);
            animation: tsfxPulse 2.2s infinite;
        }
        @keyframes tsfxPulse {
            0% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.75); }
            70% { box-shadow: 0 0 0 9px rgba(52, 211, 153, 0); }
            100% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); }
        }
        .tsfx-stage-viewport {
            position: relative; aspect-ratio: 16 / 10.5; overflow: hidden; background: #020617; cursor: pointer;
        }
        .tsfx-slide {
            position: absolute; inset: 0; opacity: 0; pointer-events: none;
            transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
            transform: scale(1.03);
        }
        .tsfx-slide.active { opacity: 1; pointer-events: auto; transform: scale(1); }
        .tsfx-slide img {
            width: 100% !important; height: 100% !important; object-fit: cover !important;
            object-position: center 40% !important; display: block !important; margin: 0 !important;
        }
        .tsfx-slide::after {
            content: ""; position: absolute; inset: 0;
            background: linear-gradient(180deg, rgba(2, 6, 23, 0.12) 0%, rgba(2, 6, 23, 0.08) 45%, rgba(2, 6, 23, 0.88) 100%);
            pointer-events: none;
        }
        .tsfx-float-pill {
            position: absolute; top: 12px; left: 12px; z-index: 3;
            background: rgba(2, 6, 23, 0.74); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(56, 189, 248, 0.35); color: #7dd3fc !important;
            font-size: 11px !important; font-weight: 700 !important; padding: 5px 11px; border-radius: 999px;
            letter-spacing: 0.03em;
        }
        .tsfx-slide-cap {
            position: absolute; left: 16px; right: 16px; bottom: 14px; z-index: 3;
            display: flex; align-items: flex-end; justify-content: space-between; gap: 12px;
        }
        .tsfx-slide-cap strong {
            display: block; font-family: var(--ts-font-display, 'Plus Jakarta Sans', sans-serif) !important;
            font-size: 16px !important; font-weight: 800 !important; color: #ffffff !important;
            line-height: 1.25 !important; margin: 0 0 3px !important;
        }
        .tsfx-slide-cap span {
            display: block; font-size: 12.5px !important; color: #cbd5e1 !important; line-height: 1.4 !important;
        }
        .tsfx-slide-zoom {
            flex-shrink: 0; background: rgba(255, 255, 255, 0.14); color: #fff !important;
            border: 1px solid rgba(255, 255, 255, 0.25); backdrop-filter: blur(8px);
            font-size: 11.5px !important; font-weight: 700 !important; padding: 6px 11px; border-radius: 999px;
            text-decoration: none !important; white-space: nowrap;
        }
        .tsfx-stage-tabs {
            display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
            background: rgba(2, 6, 23, 0.72); border-top: 1px solid rgba(148, 163, 184, 0.14);
        }
        .tsfx-stab {
            position: relative; background: transparent !important; border: none !important;
            border-right: 1px solid rgba(148, 163, 184, 0.10) !important;
            padding: 10px 8px !important; text-align: left; cursor: pointer;
            transition: background 0.2s ease !important;
        }
        .tsfx-stab:last-child { border-right: none !important; }
        .tsfx-stab:hover { background: rgba(56, 189, 248, 0.08) !important; }
        .tsfx-stab.active { background: rgba(56, 189, 248, 0.14) !important; }
        .tsfx-stab-n { display: block; font-size: 10px !important; font-weight: 800 !important; color: #38bdf8 !important; letter-spacing: 0.08em; margin-bottom: 2px; }
        .tsfx-stab-t { display: block; font-size: 11.5px !important; font-weight: 600 !important; color: #e2e8f0 !important; line-height: 1.25 !important; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .tsfx-stab-bar {
            position: absolute; left: 0; top: 0; height: 2px; width: 0; background: #38bdf8;
        }
        .tsfx-stab.active .tsfx-stab-bar { width: 100%; transition: width 4.8s linear; }

        .tsfx-hud-strip {
            display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1px;
            background: rgba(148, 163, 184, 0.14); border-top: 1px solid rgba(148, 163, 184, 0.14);
        }
        .tsfx-hud-stat {
            background: rgba(11, 18, 32, 0.94); padding: 11px 10px; text-align: center;
        }
        .tsfx-hud-stat strong {
            display: block; font-family: var(--ts-font-display, 'Plus Jakarta Sans', sans-serif) !important;
            font-size: 15.5px !important; font-weight: 800 !important; color: #ffffff !important;
            font-variant-numeric: tabular-nums; line-height: 1.15 !important;
        }
        .tsfx-hud-stat span {
            display: block; font-size: 10.5px !important; color: #94a3b8 !important; margin-top: 2px; line-height: 1.2 !important;
        }

        /* ---------- B. SHARED INTERACTIVE SECTION SHELL ---------- */
        .tsfx-band {
            padding: 64px 0 !important; width: 100%; overflow-x: clip; box-sizing: border-box;
        }
        .tsfx-band * { box-sizing: border-box; }
        .tsfx-band-dark {
            background: radial-gradient(900px circle at 15% 10%, rgba(14, 165, 233, 0.14), transparent 55%),
                        radial-gradient(800px circle at 88% 85%, rgba(16, 185, 129, 0.12), transparent 55%),
                        #060d1b !important;
            color: #f8fafc !important;
        }
        .tsfx-band-light {
            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%) !important;
            color: #0b1220 !important;
        }
        .tsfx-wrap { max-width: 1220px; margin: 0 auto; padding: 0 20px; }
        .tsfx-kicker {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 11.5px !important; font-weight: 800 !important; letter-spacing: 0.15em !important;
            text-transform: uppercase !important; color: #0284c7 !important; margin: 0 0 10px !important;
        }
        .tsfx-band-dark .tsfx-kicker { color: #38bdf8 !important; }
        .tsfx-kicker::before { content: ""; width: 20px; height: 2px; background: currentColor; border-radius: 2px; }
        .tsfx-h2 {
            font-family: var(--ts-font-display, 'Plus Jakarta Sans', sans-serif) !important;
            font-size: clamp(26px, 3.2vw, 38px) !important; font-weight: 800 !important;
            letter-spacing: -0.028em !important; line-height: 1.15 !important;
            margin: 0 0 12px !important; color: #0b1220 !important;
        }
        .tsfx-band-dark .tsfx-h2 { color: #ffffff !important; }
        .tsfx-lead {
            font-size: 15.5px !important; line-height: 1.65 !important; color: #475569 !important;
            max-width: 720px; margin: 0 0 28px !important;
        }
        .tsfx-band-dark .tsfx-lead { color: #94a3b8 !important; }
        .tsfx-hdr-row {
            display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 18px; margin-bottom: 26px;
        }

        /* ---------- C. X-RAY INSIDE OUR ENGINEERING (SLIDER + HOTSPOTS) ---------- */
        .tsfx-mode-switch {
            display: inline-flex; gap: 4px; padding: 4px; border-radius: 999px;
            background: rgba(15, 23, 42, 0.06); border: 1px solid rgba(15, 23, 42, 0.10);
        }
        .tsfx-mbtn {
            border: none !important; background: transparent !important; color: #334155 !important;
            font-size: 13px !important; font-weight: 700 !important; padding: 8px 16px !important;
            border-radius: 999px !important; cursor: pointer; transition: all 0.22s ease !important;
        }
        .tsfx-mbtn.active { background: #0b1220 !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(11, 18, 32, 0.20); }

        .tsfx-xray-grid {
            display: grid; grid-template-columns: minmax(0, 1.38fr) minmax(0, 1fr); gap: 24px; align-items: stretch;
        }
        .tsfx-xray-stage {
            position: relative; border-radius: 20px; overflow: hidden;
            background: #020617; border: 1px solid rgba(15, 23, 42, 0.14);
            box-shadow: 0 22px 54px -18px rgba(15, 23, 42, 0.25);
            aspect-ratio: 4 / 3; user-select: none; touch-action: none;
        }
        .tsfx-xray-stage img {
            position: absolute; inset: 0; width: 100% !important; height: 100% !important;
            object-fit: cover !important; display: block !important; margin: 0 !important; pointer-events: none;
        }
        .tsfx-xray-inside {
            position: absolute; inset: 0; clip-path: inset(0 0 0 50%); will-change: clip-path;
        }
        .tsfx-xray-divider {
            position: absolute; top: 0; bottom: 0; left: 50%; width: 2px; z-index: 6;
            background: #38bdf8; box-shadow: 0 0 18px rgba(56, 189, 248, 0.9);
            transform: translateX(-1px); pointer-events: none;
        }
        .tsfx-xray-handle {
            position: absolute; top: 50%; left: 50%; z-index: 7;
            transform: translate(-50%, -50%);
            width: 48px; height: 48px; border-radius: 50%;
            background: rgba(11, 18, 32, 0.90); border: 2px solid #38bdf8; color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 800;
            box-shadow: 0 0 0 6px rgba(56, 189, 248, 0.22), 0 12px 26px rgba(2, 6, 23, 0.55);
            cursor: ew-resize;
        }
        .tsfx-xray-lbl {
            position: absolute; top: 14px; z-index: 5;
            background: rgba(2, 6, 23, 0.78); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18); color: #f8fafc !important;
            font-size: 11px !important; font-weight: 700 !important; letter-spacing: 0.08em;
            text-transform: uppercase; padding: 5px 11px; border-radius: 999px; pointer-events: none;
        }
        .tsfx-xray-lbl-l { left: 14px; }
        .tsfx-xray-lbl-r { right: 14px; border-color: rgba(56, 189, 248, 0.45); color: #7dd3fc !important; }
        .tsfx-xray-hint {
            position: absolute; bottom: 14px; left: 50%; transform: translateX(-50%); z-index: 5;
            background: rgba(2, 6, 23, 0.78); color: #e2e8f0; border: 1px solid rgba(255, 255, 255, 0.16);
            font-size: 11.5px; font-weight: 600; padding: 6px 14px; border-radius: 999px;
            backdrop-filter: blur(8px); white-space: nowrap; pointer-events: none;
        }

        /* Pin Mode Layer */
        .tsfx-pins-layer { position: absolute; inset: 0; z-index: 8; display: none; }
        .tsfx-xray-stage.is-pins .tsfx-xray-inside { clip-path: inset(0 0 0 0) !important; }
        .tsfx-xray-stage.is-pins .tsfx-xray-divider,
        .tsfx-xray-stage.is-pins .tsfx-xray-handle,
        .tsfx-xray-stage.is-pins .tsfx-xray-lbl-l,
        .tsfx-xray-stage.is-pins .tsfx-xray-hint { display: none !important; }
        .tsfx-xray-stage.is-pins .tsfx-pins-layer { display: block; }

        .tsfx-pin {
            position: absolute; transform: translate(-50%, -50%);
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(11, 18, 32, 0.88) !important; color: #fff !important;
            border: 2px solid #38bdf8 !important; font-size: 11.5px !important; font-weight: 800 !important;
            display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; padding: 0 !important;
            box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.75);
            animation: tsfxPinPulse 2.4s infinite;
            transition: transform 0.2s ease, background 0.2s ease !important;
        }
        .tsfx-pin:hover, .tsfx-pin.active {
            background: #0284c7 !important; border-color: #ffffff !important;
            transform: translate(-50%, -50%) scale(1.16) !important;
        }
        @keyframes tsfxPinPulse {
            0% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.75); }
            70% { box-shadow: 0 0 0 12px rgba(56, 189, 248, 0); }
            100% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0); }
        }

        .tsfx-inspector {
            background: #ffffff; border: 1px solid rgba(15, 23, 42, 0.09); border-radius: 20px;
            padding: 24px; display: flex; flex-direction: column; justify-content: space-between; gap: 18px;
            box-shadow: 0 10px 34px -12px rgba(15, 23, 42, 0.10);
        }
        .tsfx-insp-pills { display: flex; flex-wrap: wrap; gap: 7px; margin-bottom: 14px; }
        .tsfx-ipill {
            background: #f1f5f9 !important; color: #334155 !important; border: 1px solid rgba(15, 23, 42, 0.09) !important;
            border-radius: 999px !important; padding: 6px 12px !important; font-size: 12px !important; font-weight: 700 !important;
            cursor: pointer; transition: all 0.2s ease !important;
        }
        .tsfx-ipill.active, .tsfx-ipill:hover { background: #0284c7 !important; color: #fff !important; border-color: #0284c7 !important; }
        .tsfx-insp-badge {
            display: inline-block; font-size: 11px !important; font-weight: 800 !important; text-transform: uppercase;
            letter-spacing: 0.09em; color: #0f766e !important; background: rgba(15, 118, 110, 0.10);
            padding: 4px 10px; border-radius: 999px; margin-bottom: 10px;
        }
        .tsfx-insp-title {
            font-family: var(--ts-font-display, 'Plus Jakarta Sans', sans-serif) !important;
            font-size: 21px !important; font-weight: 800 !important; color: #0b1220 !important;
            margin: 0 0 10px !important; line-height: 1.25 !important; letter-spacing: -0.02em;
        }
        .tsfx-insp-desc {
            font-size: 14.5px !important; color: #475569 !important; line-height: 1.62 !important; margin: 0 0 16px !important;
        }
        .tsfx-insp-thumb {
            display: flex; align-items: center; gap: 14px; padding: 12px; border-radius: 14px;
            background: #f8fafc; border: 1px solid rgba(15, 23, 42, 0.08);
        }
        .tsfx-insp-thumb img {
            width: 78px !important; height: 60px !important; border-radius: 10px; object-fit: cover !important;
            flex-shrink: 0; margin: 0 !important; cursor: pointer;
        }
        .tsfx-insp-thumb strong { display: block; font-size: 13.5px !important; color: #0b1220 !important; font-weight: 700 !important; }
        .tsfx-insp-thumb span { display: block; font-size: 12.25px !important; color: #64748b !important; margin-top: 2px; }
        .tsfx-insp-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .tsfx-btn-primary {
            background: #0284c7 !important; color: #ffffff !important; border: none !important;
            border-radius: 11px !important; padding: 11px 18px !important; font-size: 13.5px !important;
            font-weight: 700 !important; cursor: pointer; text-decoration: none !important; display: inline-flex; align-items: center; gap: 6px;
        }
        .tsfx-btn-primary:hover { background: #0369a1 !important; }
        .tsfx-btn-ghost {
            background: #f1f5f9 !important; color: #0b1220 !important; border: 1px solid rgba(15, 23, 42, 0.12) !important;
            border-radius: 11px !important; padding: 11px 16px !important; font-size: 13.5px !important;
            font-weight: 700 !important; cursor: pointer; text-decoration: none !important; display: inline-flex; align-items: center; gap: 6px;
        }

        /* ---------- D. ANIMATED WATER TRANSFORMATION SIMULATOR ---------- */
        .tsfx-sim-tabs { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px; }
        .tsfx-sim-tab {
            background: rgba(255, 255, 255, 0.06) !important; color: #cbd5e1 !important;
            border: 1px solid rgba(148, 163, 184, 0.22) !important; border-radius: 12px !important;
            padding: 11px 17px !important; font-size: 13.5px !important; font-weight: 700 !important;
            cursor: pointer; transition: all 0.22s ease !important;
        }
        .tsfx-sim-tab:hover { border-color: rgba(56, 189, 248, 0.55) !important; color: #fff !important; }
        .tsfx-sim-tab.active {
            background: linear-gradient(135deg, #0284c7, #0f766e) !important;
            border-color: rgba(125, 211, 252, 0.65) !important; color: #ffffff !important;
            box-shadow: 0 10px 26px -6px rgba(2, 132, 199, 0.5);
        }

        .tsfx-sim-board {
            display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.95fr); gap: 22px; align-items: stretch;
        }
        .tsfx-sim-left {
            background: rgba(15, 23, 42, 0.72); border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 20px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; gap: 20px;
        }
        .tsfx-pipe-wrap {
            background: rgba(2, 6, 23, 0.62); border: 1px solid rgba(56, 189, 248, 0.16);
            border-radius: 16px; padding: 18px 14px; overflow: hidden;
        }
        .tsfx-pipe-svg { width: 100%; height: auto; display: block; }
        .tsfx-flow-raw {
            stroke-dasharray: 9 9; animation: tsfxFlow 1.15s linear infinite;
        }
        .tsfx-flow-mid {
            stroke-dasharray: 9 9; animation: tsfxFlow 0.95s linear infinite;
        }
        .tsfx-flow-clean {
            stroke-dasharray: 9 9; animation: tsfxFlow 0.78s linear infinite;
        }
        @keyframes tsfxFlow { from { stroke-dashoffset: 36; } to { stroke-dashoffset: 0; } }

        .tsfx-gauges { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .tsfx-gauge {
            background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 14px; padding: 14px 16px;
        }
        .tsfx-gauge-lbl { font-size: 11px !important; font-weight: 700 !important; text-transform: uppercase; letter-spacing: 0.09em; color: #94a3b8 !important; }
        .tsfx-gauge-val {
            font-family: var(--ts-font-display, 'Plus Jakarta Sans', sans-serif) !important;
            font-size: 21px !important; font-weight: 800 !important; color: #38bdf8 !important;
            font-variant-numeric: tabular-nums; margin: 5px 0 3px; line-height: 1.15 !important;
        }
        .tsfx-gauge-sub { font-size: 12px !important; color: #cbd5e1 !important; line-height: 1.35 !important; }

        .tsfx-sim-card {
            background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(56, 189, 248, 0.24);
            border-radius: 20px; overflow: hidden; display: flex; flex-direction: column;
        }
        .tsfx-sim-photo { position: relative; aspect-ratio: 16 / 10; background: #020617; overflow: hidden; cursor: pointer; }
        .tsfx-sim-photo img { width: 100% !important; height: 100% !important; object-fit: cover !important; display: block !important; margin: 0 !important; transition: transform 0.5s ease; }
        .tsfx-sim-photo:hover img { transform: scale(1.04); }
        .tsfx-sim-body { padding: 20px 22px 22px; display: flex; flex-direction: column; gap: 10px; flex: 1; justify-content: space-between; }
        .tsfx-sim-body h3 {
            font-family: var(--ts-font-display, 'Plus Jakarta Sans', sans-serif) !important;
            font-size: 19px !important; font-weight: 800 !important; color: #ffffff !important; margin: 0 !important; line-height: 1.25 !important;
        }
        .tsfx-sim-body p { font-size: 13.75px !important; color: #cbd5e1 !important; margin: 0 !important; line-height: 1.58 !important; }

        /* ---------- E. INTERACTIVE EASTERN & NE INDIA DEPLOYMENT MAP ---------- */
        .tsfx-map-grid {
            display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.95fr); gap: 24px; align-items: stretch;
        }
        .tsfx-map-box {
            position: relative; background: radial-gradient(circle at 46% 58%, rgba(14, 165, 233, 0.14), rgba(2, 6, 23, 0.96) 72%);
            border: 1px solid rgba(56, 189, 248, 0.22); border-radius: 22px; padding: 16px; overflow: hidden;
            box-shadow: 0 24px 60px -18px rgba(2, 6, 23, 0.65);
        }
        .tsfx-map-svg { width: 100%; height: auto; display: block; }
        .tsfx-map-arc {
            fill: none; stroke: url(#tsfxArcGrad); stroke-width: 1.8; stroke-dasharray: 5 6;
            animation: tsfxArc 2.6s linear infinite; opacity: 0.72;
        }
        @keyframes tsfxArc { from { stroke-dashoffset: 44; } to { stroke-dashoffset: 0; } }
        .tsfx-mpin { cursor: pointer; transition: opacity 0.25s ease; }
        .tsfx-mpin.dim { opacity: 0.22; }
        .tsfx-mpin-ring { animation: tsfxMapRing 2.5s ease-out infinite; transform-box: fill-box; transform-origin: center; }
        @keyframes tsfxMapRing { 0% { transform: scale(0.9); opacity: 0.85; } 100% { transform: scale(2.35); opacity: 0; } }

        .tsfx-map-detail {
            background: #ffffff; border: 1px solid rgba(15, 23, 42, 0.09); border-radius: 22px;
            overflow: hidden; display: flex; flex-direction: column;
            box-shadow: 0 14px 38px -12px rgba(15, 23, 42, 0.12);
        }
        .tsfx-md-media { position: relative; aspect-ratio: 16 / 10; background: linear-gradient(135deg, #0b1220, #0c4a6e); overflow: hidden; }
        .tsfx-md-media img { width: 100% !important; height: 100% !important; object-fit: cover !important; display: block !important; margin: 0 !important; }
        .tsfx-md-fallback {
            position: absolute; inset: 0; display: flex; flex-direction: column; align-items: flex-start; justify-content: flex-end;
            padding: 22px; background: radial-gradient(circle at 80% 20%, rgba(56, 189, 248, 0.30), rgba(11, 18, 32, 0.92) 70%);
            color: #fff;
        }
        .tsfx-md-body { padding: 22px; display: flex; flex-direction: column; justify-content: space-between; gap: 14px; flex: 1; }
        .tsfx-md-loc { font-size: 11.5px !important; font-weight: 800 !important; text-transform: uppercase; letter-spacing: 0.09em; color: #0284c7 !important; }
        .tsfx-md-title {
            font-family: var(--ts-font-display, 'Plus Jakarta Sans', sans-serif) !important;
            font-size: 20px !important; font-weight: 800 !important; color: #0b1220 !important; margin: 4px 0 8px !important; line-height: 1.25 !important;
        }
        .tsfx-md-desc { font-size: 14px !important; color: #475569 !important; line-height: 1.6 !important; margin: 0 !important; }
        .tsfx-md-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; padding: 12px; border-radius: 12px; background: #f8fafc; border: 1px solid rgba(15, 23, 42, 0.07); }
        .tsfx-md-meta small { display: block; font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.08em; color: #64748b; font-weight: 700; }
        .tsfx-md-meta strong { display: block; font-size: 13.5px; color: #0b1220; font-weight: 700; margin-top: 2px; }

        .tsfx-map-legend { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }

        /* ---------- F. REAL BUILDS INFINITE HARDWARE FILMSTRIP ---------- */
        .tsfx-film-band {
            padding: 36px 0 54px; background: #f8fafc; overflow: hidden;
        }
        .tsfx-film-mask {
            position: relative; overflow: hidden;
            -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 7%, #000 93%, transparent 100%);
            mask-image: linear-gradient(90deg, transparent 0%, #000 7%, #000 93%, transparent 100%);
        }
        .tsfx-film-track {
            display: flex; gap: 16px; width: max-content;
            animation: tsfxFilm 46s linear infinite;
        }
        .tsfx-film-mask:hover .tsfx-film-track { animation-play-state: paused; }
        @keyframes tsfxFilm { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        .tsfx-film-item {
            width: 270px; flex-shrink: 0; border-radius: 16px; overflow: hidden; background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.08); cursor: pointer;
            box-shadow: 0 4px 16px -6px rgba(15, 23, 42, 0.09);
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease;
        }
        .tsfx-film-item:hover { transform: translateY(-4px); border-color: rgba(2, 132, 199, 0.40); }
        .tsfx-film-img { aspect-ratio: 4 / 3; overflow: hidden; background: #0f172a; }
        .tsfx-film-img img { width: 100% !important; height: 100% !important; object-fit: cover !important; display: block !important; margin: 0 !important; }
        .tsfx-film-cap { padding: 11px 13px; }
        .tsfx-film-cap strong { display: block; font-size: 13px !important; font-weight: 700 !important; color: #0b1220 !important; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .tsfx-film-cap span { display: block; font-size: 11.5px !important; color: #0284c7 !important; font-weight: 600; margin-top: 2px; }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 980px) {
            .tsfx-xray-grid, .tsfx-sim-board, .tsfx-map-grid { grid-template-columns: 1fr; }
            .tsfx-stage-tabs { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .tsfx-hud-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .tsfx-band { padding: 44px 0 !important; }
            .tsfx-gauges { grid-template-columns: 1fr; }
            .tsfx-film-item { width: 225px; }
            .tsfx-slide-cap { flex-direction: column; align-items: flex-start; }
        }
        @media (prefers-reduced-motion: reduce) {
            .tsfx-film-track, .tsfx-flow-raw, .tsfx-flow-mid, .tsfx-flow-clean, .tsfx-map-arc, .tsfx-pulse, .tsfx-pin, .tsfx-mpin-ring {
                animation: none !important;
            }
        }
    </style>
    <?php
}, 94);

/* 3. REUSABLE RENDERERS */
function tsfx_render_hero_stage() {
    $img = tsfx_img_base();
    $slides = [
        [
            'src' => $img . 'solar-ro-1000-lpd-skid.webp',
            'tab' => 'Solar RO Skid',
            'pill' => '24VDC • Zero Battery',
            'title' => '1,000 LPD Dawn-to-Dusk Solar RO',
            'sub' => 'Built in Kolkata for grid-free potable water across East & NE India'
        ],
        [
            'src' => $img . 'inside-1250-lpd-swtp-manifold.webp',
            'tab' => 'Inside Our Skid',
            'pill' => 'Maheshtala Works',
            'title' => 'Inside a 1,250 LPD SWTP Assembly',
            'sub' => 'Pre-plumbed filtration vessels, cartridge banks & pressure-tested hydraulics'
        ],
        [
            'src' => $img . 'paruldanga-dst-handover-training.webp',
            'tab' => 'DST Handover',
            'pill' => 'DST Govt. of India • 2024',
            'title' => 'Visva-Bharati Community Water Handover',
            'sub' => 'Commissioned & handed over with village operator training at Paruldanga, WB'
        ],
        [
            'src' => $img . 'auto-backwash-irf-200lph.webp',
            'tab' => 'Iron Removal',
            'pill' => 'Fe >1.5 → <0.5 ppm',
            'title' => '200 LPH Auto-Backwash Iron Filter',
            'sub' => 'Self-cleaning groundwater iron removal engineered for Bengal & Assam'
        ]
    ];
    ob_start(); ?>
    <div class="tsfx-stage" id="tsfxHeroStage">
        <div class="tsfx-stage-top">
            <span class="tsfx-stage-tag"><span class="tsfx-pulse"></span> Real Hardware Built &amp; Commissioned by Us</span>
            <a href="#tsfx-xray" style="font-size:11.5px;font-weight:700;color:#38bdf8;text-decoration:none;">X-Ray Inside &darr;</a>
        </div>
        <div class="tsfx-stage-viewport" id="tsfxHeroViewport">
            <?php foreach ($slides as $i => $s): ?>
                <div class="tsfx-slide <?php echo $i === 0 ? 'active' : ''; ?>" data-tsfx-slide="<?php echo $i; ?>"
                     data-tsfg-src="<?php echo esc_url($s['src']); ?>"
                     data-tsfg-title="<?php echo esc_attr($s['title']); ?>"
                     data-tsfg-loc="<?php echo esc_attr($s['pill']); ?>"
                     data-tsfg-spec="<?php echo esc_attr($s['sub']); ?>"
                     data-tsfg-badge="<?php echo esc_attr($s['pill']); ?>">
                    <img src="<?php echo esc_url($s['src']); ?>" alt="<?php echo esc_attr($s['title']); ?>" width="1200" height="900" <?php echo $i === 0 ? 'fetchpriority="high" decoding="async"' : 'loading="lazy" decoding="async"'; ?> />
                    <span class="tsfx-float-pill"><?php echo esc_html($s['pill']); ?></span>
                    <div class="tsfx-slide-cap">
                        <div>
                            <strong><?php echo esc_html($s['title']); ?></strong>
                            <span><?php echo esc_html($s['sub']); ?></span>
                        </div>
                        <span class="tsfx-slide-zoom">Inspect &#8599;</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="tsfx-stage-tabs" role="tablist" aria-label="Featured Techno Services systems">
            <?php foreach ($slides as $i => $s): ?>
                <button type="button" class="tsfx-stab <?php echo $i === 0 ? 'active' : ''; ?>" data-tsfx-goto="<?php echo $i; ?>" role="tab" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>">
                    <span class="tsfx-stab-bar"></span>
                    <span class="tsfx-stab-n">0<?php echo $i + 1; ?></span>
                    <span class="tsfx-stab-t"><?php echo esc_html($s['tab']); ?></span>
                </button>
            <?php endforeach; ?>
        </div>
        <div class="tsfx-hud-strip">
            <div class="tsfx-hud-stat"><strong data-tsh-count="40" data-tsh-suf="+">40+</strong><span>Yrs Expertise</span></div>
            <div class="tsfx-hud-stat"><strong style="color:#34d399;" data-tsh-count="30.6" data-tsh-pre="&#8377;" data-tsh-suf=" Cr">&#8377;30.6 Cr</strong><span>FY24 Revenue</span></div>
            <div class="tsfx-hud-stat"><strong style="color:#fbbf24;">650 HP</strong><span>Tata Steel Pit</span></div>
            <div class="tsfx-hud-stat"><strong style="color:#38bdf8;">1,200 KLD</strong><span>MES Panagarh</span></div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

function tsfx_render_xray_section() {
    $img = tsfx_img_base();
    ob_start(); ?>
    <section class="tsfx-band tsfx-band-light" id="tsfx-xray">
        <div class="tsfx-wrap">
            <div class="tsfx-hdr-row">
                <div>
                    <div class="tsfx-kicker">Interactive Hardware X-Ray</div>
                    <h2 class="tsfx-h2">Look Inside What We Actually Build</h2>
                    <p class="tsfx-lead" style="margin-bottom:0 !important;">Most industrial sites hide behind stock graphics. Drag the glowing divider to peel open a live commissioned unit and inspect our Kolkata-assembled internal manifold—or switch to Pin Mode to explore every stage.</p>
                </div>
                <div class="tsfx-mode-switch" role="tablist" aria-label="X-Ray inspection mode">
                    <button type="button" class="tsfx-mbtn active" data-tsfx-xmode="slider">Drag X-Ray Curtain</button>
                    <button type="button" class="tsfx-mbtn" data-tsfx-xmode="pins">Blueprint Pins (5)</button>
                </div>
            </div>

            <div class="tsfx-xray-grid">
                <div class="tsfx-xray-stage" id="tsfxXrayStage">
                    <img src="<?php echo esc_url($img . 'paruldanga-phase2-uf-irf.webp'); ?>" alt="Commissioned field solar water unit exterior" width="1200" height="900" loading="lazy" decoding="async" />
                    <div class="tsfx-xray-inside" id="tsfxXrayInside">
                        <img src="<?php echo esc_url($img . 'inside-1250-lpd-swtp-manifold.webp'); ?>" alt="Inside a 1,250 LPD Solar Water Treatment Plant manifold" width="1200" height="1600" loading="lazy" decoding="async" />
                    </div>
                    <span class="tsfx-xray-lbl tsfx-xray-lbl-l">Field Installed Unit</span>
                    <span class="tsfx-xray-lbl tsfx-xray-lbl-r">Inside Our Skid (X-Ray)</span>
                    <div class="tsfx-xray-divider" id="tsfxXrayDiv"></div>
                    <div class="tsfx-xray-handle" id="tsfxXrayHandle" role="slider" tabindex="0" aria-label="Drag to reveal internal skid engineering" aria-valuemin="8" aria-valuemax="92" aria-valuenow="50">&#8596;</div>
                    <div class="tsfx-xray-hint">&#8592; Drag handle to look inside &#8594;</div>

                    <div class="tsfx-pins-layer" aria-label="Engineering hotspots">
                        <button type="button" class="tsfx-pin active" style="left:56%;top:32%;" data-tsfx-pin="0">1</button>
                        <button type="button" class="tsfx-pin" style="left:39%;top:72%;" data-tsfx-pin="1">2</button>
                        <button type="button" class="tsfx-pin" style="left:69%;top:64%;" data-tsfx-pin="2">3</button>
                        <button type="button" class="tsfx-pin" style="left:45%;top:50%;" data-tsfx-pin="3">4</button>
                        <button type="button" class="tsfx-pin" style="left:26%;top:28%;" data-tsfx-pin="4">5</button>
                    </div>
                </div>

                <div class="tsfx-inspector">
                    <div>
                        <div class="tsfx-insp-pills" id="tsfxPinPills">
                            <button type="button" class="tsfx-ipill active" data-tsfx-pin="0">1. Auto-Backwash IRF</button>
                            <button type="button" class="tsfx-ipill" data-tsfx-pin="1">2. RO / UF Bank</button>
                            <button type="button" class="tsfx-ipill" data-tsfx-pin="2">3. 24VDC Solar Drive</button>
                            <button type="button" class="tsfx-ipill" data-tsfx-pin="3">4. Float Protection</button>
                            <button type="button" class="tsfx-ipill" data-tsfx-pin="4">5. Maheshtala Skid</button>
                        </div>
                        <span class="tsfx-insp-badge" id="tsfxInspBadge">Stage 01 • High-Iron Groundwater</span>
                        <h3 class="tsfx-insp-title" id="tsfxInspTitle">Auto-Backwash Iron Removal Vessel</h3>
                        <p class="tsfx-insp-desc" id="tsfxInspDesc">Groundwater in West Bengal and Assam often carries heavy iron (&gt;1.5 ppm) that clogs ordinary filters fast. Our self-cleaning multiport vessel flushes itself automatically, dropping iron below 0.5 ppm and doubling membrane life.</p>
                        <div class="tsfx-insp-thumb">
                            <img id="tsfxInspImg" src="<?php echo esc_url($img . 'auto-backwash-irf-200lph.webp'); ?>" alt="Detail view" width="1200" height="1600" loading="lazy" decoding="async" />
                            <div>
                                <strong id="tsfxInspStat">Fe &gt;1.5 ppm &rarr; &lt;0.5 ppm</strong>
                                <span id="tsfxInspSub">200–300 LPH scheduled auto-backwash &amp; rinse</span>
                            </div>
                        </div>
                    </div>
                    <div class="tsfx-insp-actions">
                        <button type="button" class="tsfx-btn-primary" id="tsfxInspQuote">Ask About This Setup &rarr;</button>
                        <a href="<?php echo esc_url(home_url('/renewable-energy-products/')); ?>" class="tsfx-btn-ghost">All Solar Specs</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

function tsfx_render_full_homepage_suite() {
    $img = tsfx_img_base();
    $film = [
        ['paruldanga-phase2-uf-irf.webp', 'Paruldanga Phase II — 650 LPD UF + IRF', 'DST Govt. of India • Birbhum'],
        ['solar-ro-1000-lpd-skid.webp', '1,000 LPD Dawn-to-Dusk Solar RO', '24VDC Zero-Battery Skid'],
        ['inside-1250-lpd-swtp-manifold.webp', 'Inside 1,250 LPD SWTP Manifold', 'Maheshtala Works Assembly'],
        ['paruldanga-dst-handover-training.webp', 'Visva-Bharati Community Handover', 'May 2024 Operator Training'],
        ['ps-group-150-lph-solar-ro.webp', 'P S Group 150 LPH Solar RO', 'Rajarhat, Kolkata • 2024'],
        ['the-volt-cabinet-ro-chiller.webp', 'The Volt 50 LPH RO + Chiller', '600+ ppm → 25 ppm TDS'],
        ['auto-backwash-irf-200lph.webp', '200 LPH Auto-Backwash Iron Filter', 'Fe < 0.5 ppm Groundwater'],
        ['canteen-swtp-chiller-unit.webp', '50–100 LPH Canteen RO + Chiller', 'Plug-and-Play Retrofit'],
        ['chiller-float-level-assembly.webp', 'Float-Valve Level Interlock', 'Dry-Run & Overflow Cutoff'],
        ['coupled-irf-uf-filtration-skid.webp', 'Coupled IRF + Ultrafiltration Skid', 'Mineral-Retaining Drinking Water'],
        ['solar-uf-250-500-lph.webp', '250–500 LPH Off-Grid Solar UF', 'Tripura Hilly Pipeline (NBIRT)'],
        ['solar-pv-water-autonomy-array.webp', 'Dedicated Solar PV Array', 'Zero-Emission Water Autonomy']
    ];
    ob_start();
    echo tsfx_render_xray_section();
    ?>

    <!-- LIVE ANIMATED WATER TRANSFORMATION SIMULATOR -->
    <section class="tsfx-band tsfx-band-dark" id="tsfx-simulator">
        <div class="tsfx-wrap">
            <div class="tsfx-kicker">Interactive Treatment Lab</div>
            <h2 class="tsfx-h2">Pick Your Water Problem. Watch How We Solve It.</h2>
            <p class="tsfx-lead">Select the exact water or power challenge at your site to see our live treatment path, expected raw-to-clean drop, and a real system we have already commissioned.</p>

            <div class="tsfx-sim-tabs" id="tsfxSimTabs" role="tablist">
                <button type="button" class="tsfx-sim-tab active" data-tsfx-sim="iron">High-Iron Borewell (Bengal / Assam)</button>
                <button type="button" class="tsfx-sim-tab" data-tsfx-sim="tds">High-TDS Commercial Site</button>
                <button type="button" class="tsfx-sim-tab" data-tsfx-sim="offgrid">No Grid Power / Rural &amp; Hilly</button>
                <button type="button" class="tsfx-sim-tab" data-tsfx-sim="chiller">Office &amp; Canteen Chilled Water</button>
            </div>

            <div class="tsfx-sim-board">
                <div class="tsfx-sim-left">
                    <div class="tsfx-pipe-wrap">
                        <svg class="tsfx-pipe-svg" viewBox="0 0 680 175" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Animated water treatment flow schematic">
                            <defs>
                                <linearGradient id="tsfxPipe1" x1="0" y1="0" x2="1" y2="0"><stop offset="0%" stop-color="#f59e0b"/><stop offset="100%" stop-color="#38bdf8"/></linearGradient>
                                <linearGradient id="tsfxPipe2" x1="0" y1="0" x2="1" y2="0"><stop offset="0%" stop-color="#38bdf8"/><stop offset="100%" stop-color="#34d399"/></linearGradient>
                            </defs>
                            <!-- Base pipes -->
                            <line x1="95" y1="76" x2="255" y2="76" stroke="rgba(245,158,11,0.22)" stroke-width="10" stroke-linecap="round"/>
                            <line x1="255" y1="76" x2="430" y2="76" stroke="rgba(56,189,248,0.22)" stroke-width="10" stroke-linecap="round"/>
                            <line x1="430" y1="76" x2="585" y2="76" stroke="rgba(52,211,153,0.24)" stroke-width="10" stroke-linecap="round"/>
                            <!-- Animated liquid flows -->
                            <line x1="95" y1="76" x2="255" y2="76" stroke="#f59e0b" stroke-width="4" stroke-linecap="round" class="tsfx-flow-raw"/>
                            <line x1="255" y1="76" x2="430" y2="76" stroke="url(#tsfxPipe1)" stroke-width="4" stroke-linecap="round" class="tsfx-flow-mid"/>
                            <line x1="430" y1="76" x2="585" y2="76" stroke="url(#tsfxPipe2)" stroke-width="4" stroke-linecap="round" class="tsfx-flow-clean"/>

                            <!-- Node 1: Raw Input -->
                            <g transform="translate(20, 38)">
                                <rect width="122" height="76" rx="14" fill="#0f172a" stroke="#f59e0b" stroke-width="1.6"/>
                                <text x="61" y="29" text-anchor="middle" fill="#fbbf24" font-size="10" font-weight="800" font-family="Inter,sans-serif">RAW INPUT</text>
                                <text id="tsfxNode1" x="61" y="51" text-anchor="middle" fill="#ffffff" font-size="12.5" font-weight="700" font-family="Plus Jakarta Sans,sans-serif">Fe &gt; 2.4 ppm</text>
                            </g>
                            <!-- Node 2: Stage 1 -->
                            <g transform="translate(194, 38)">
                                <rect width="126" height="76" rx="14" fill="#0f172a" stroke="#38bdf8" stroke-width="1.6"/>
                                <text x="63" y="29" text-anchor="middle" fill="#7dd3fc" font-size="10" font-weight="800" font-family="Inter,sans-serif">STAGE 01</text>
                                <text id="tsfxNode2" x="63" y="51" text-anchor="middle" fill="#ffffff" font-size="12.5" font-weight="700" font-family="Plus Jakarta Sans,sans-serif">Auto-Backwash IRF</text>
                            </g>
                            <!-- Node 3: Stage 2 -->
                            <g transform="translate(368, 38)">
                                <rect width="126" height="76" rx="14" fill="#0f172a" stroke="#38bdf8" stroke-width="1.6"/>
                                <text x="63" y="29" text-anchor="middle" fill="#7dd3fc" font-size="10" font-weight="800" font-family="Inter,sans-serif">STAGE 02</text>
                                <text id="tsfxNode3" x="63" y="51" text-anchor="middle" fill="#ffffff" font-size="12.5" font-weight="700" font-family="Plus Jakarta Sans,sans-serif">Hollow-Fiber UF</text>
                            </g>
                            <!-- Node 4: Clean Output -->
                            <g transform="translate(538, 38)">
                                <rect width="124" height="76" rx="14" fill="#064e3b" stroke="#34d399" stroke-width="1.8"/>
                                <text x="62" y="29" text-anchor="middle" fill="#6ee7b7" font-size="10" font-weight="800" font-family="Inter,sans-serif">CLEAN OUTPUT</text>
                                <text id="tsfxNode4" x="62" y="51" text-anchor="middle" fill="#ffffff" font-size="12.5" font-weight="700" font-family="Plus Jakarta Sans,sans-serif">Fe &lt; 0.2 ppm</text>
                            </g>
                            <text id="tsfxPipeFoot" x="340" y="150" text-anchor="middle" fill="#94a3b8" font-size="12" font-weight="600" font-family="Inter,sans-serif">Automated self-backwash removes dissolved iron without manual valve labor</text>
                        </svg>
                    </div>

                    <div class="tsfx-gauges">
                        <div class="tsfx-gauge">
                            <div class="tsfx-gauge-lbl" id="tsfxG1L">Raw vs. Clean Water</div>
                            <div class="tsfx-gauge-val" id="tsfxG1V">2.4 &rarr; &lt;0.2 ppm</div>
                            <div class="tsfx-gauge-sub" id="tsfxG1S">Clear, stain-free IS 10500 potable water</div>
                        </div>
                        <div class="tsfx-gauge">
                            <div class="tsfx-gauge-lbl" id="tsfxG2L">Typical Capacity</div>
                            <div class="tsfx-gauge-val" style="color:#34d399 !important;" id="tsfxG2V">200–500 LPH</div>
                            <div class="tsfx-gauge-sub" id="tsfxG2S">Modular FRP / stainless skid footprint</div>
                        </div>
                        <div class="tsfx-gauge">
                            <div class="tsfx-gauge-lbl" id="tsfxG3L">Power &amp; Maintenance</div>
                            <div class="tsfx-gauge-val" style="color:#fbbf24 !important;" id="tsfxG3V">Auto-Backwash</div>
                            <div class="tsfx-gauge-sub" id="tsfxG3S">Scheduled self-rinse extends membrane life</div>
                        </div>
                    </div>
                </div>

                <div class="tsfx-sim-card">
                    <div class="tsfx-sim-photo" id="tsfxSimPhoto">
                        <img id="tsfxSimImg" src="<?php echo esc_url($img . 'auto-backwash-irf-200lph.webp'); ?>" alt="Recommended commissioned system" width="1200" height="1600" loading="lazy" decoding="async" />
                        <span class="tsfx-float-pill" id="tsfxSimPill">Commissioned Proof</span>
                    </div>
                    <div class="tsfx-sim-body">
                        <div>
                            <h3 id="tsfxSimTitle">200 LPH Auto-Backwash IRF + UF Train</h3>
                            <p id="tsfxSimDesc">Built specifically for high-iron West Bengal &amp; Assam groundwater belts. Eliminates yellow rust staining, metallic odor, and downstream RO/UF fouling automatically.</p>
                        </div>
                        <div class="tsfx-insp-actions">
                            <button type="button" class="tsfx-btn-primary" id="tsfxSimQuote">Quote This System &rarr;</button>
                            <a id="tsfxSimLink" href="<?php echo esc_url(home_url('/wtp/')); ?>" class="tsfx-btn-ghost" style="background:rgba(255,255,255,0.08)!important;color:#fff!important;border-color:rgba(255,255,255,0.18)!important;">See Specs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- INTERACTIVE EASTERN & NORTH-EAST INDIA LIVE DEPLOYMENT MAP -->
    <section class="tsfx-band tsfx-band-light" id="tsfx-map">
        <div class="tsfx-wrap">
            <div class="tsfx-hdr-row">
                <div>
                    <div class="tsfx-kicker">Regional Footprint • 6+ States</div>
                    <h2 class="tsfx-h2">Where Our Systems Run Across East &amp; North-East India</h2>
                    <p class="tsfx-lead" style="margin-bottom:0 !important;">Backed by our Kolkata HQ, Maheshtala Works, and Guwahati branch. Click any glowing site pin to inspect real commissioned installations—from Tata Steel mines to DST solar villages.</p>
                </div>
                <div class="tsfx-map-legend" id="tsfxMapFilters">
                    <button type="button" class="tsfg-pill active" data-tsfx-mcat="all">All Sites (10)</button>
                    <button type="button" class="tsfg-pill" data-tsfx-mcat="solar">Solar &amp; Water</button>
                    <button type="button" class="tsfg-pill" data-tsfx-mcat="industry">Heavy Industry</button>
                    <button type="button" class="tsfg-pill" data-tsfx-mcat="hub">HQ &amp; Branches</button>
                </div>
            </div>

            <div class="tsfx-map-grid">
                <div class="tsfx-map-box">
                    <svg class="tsfx-map-svg" viewBox="0 0 620 420" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Interactive deployment map of Eastern and North-East India">
                        <defs>
                            <linearGradient id="tsfxArcGrad" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#38bdf8"/>
                                <stop offset="100%" stop-color="#34d399"/>
                            </linearGradient>
                            <pattern id="tsfxGridPat" width="28" height="28" patternUnits="userSpaceOnUse">
                                <path d="M 28 0 L 0 0 0 28" fill="none" stroke="rgba(148,163,184,0.08)" stroke-width="1"/>
                            </pattern>
                        </defs>
                        <rect width="620" height="420" fill="url(#tsfxGridPat)"/>

                        <!-- Stylized Geographic Regions: Bihar, Jharkhand, Odisha, West Bengal, Assam, Meghalaya, Tripura, Manipur -->
                        <g fill="rgba(30, 58, 95, 0.42)" stroke="rgba(125, 211, 252, 0.28)" stroke-width="1.2">
                            <!-- Bihar -->
                            <path d="M90,115 L220,108 L242,148 L215,192 L105,192 L84,154 Z"/>
                            <!-- Jharkhand -->
                            <path d="M105,192 L215,192 L238,225 L224,282 L132,282 L98,242 Z"/>
                            <!-- Odisha -->
                            <path d="M98,282 L224,282 L248,332 L185,392 L95,382 L76,328 Z"/>
                            <!-- West Bengal + North Bengal Corridor -->
                            <path d="M242,148 L272,118 L296,124 L298,158 L276,178 L302,240 L294,328 L248,332 L224,282 L238,225 L215,192 Z" fill="rgba(2, 132, 199, 0.22)" stroke="rgba(56, 189, 248, 0.45)"/>
                            <!-- Assam -->
                            <path d="M298,142 L352,135 L465,105 L548,88 L560,126 L496,162 L448,176 L432,208 L398,214 L344,180 L298,172 Z" fill="rgba(15, 118, 110, 0.24)" stroke="rgba(52, 211, 153, 0.45)"/>
                            <!-- Meghalaya -->
                            <path d="M338,180 L424,184 L424,214 L342,212 Z"/>
                            <!-- Tripura -->
                            <path d="M372,248 L408,244 L412,306 L378,318 L364,284 Z" fill="rgba(15, 118, 110, 0.24)" stroke="rgba(52, 211, 153, 0.45)"/>
                            <!-- Manipur -->
                            <path d="M468,212 L518,210 L526,282 L476,292 L462,252 Z" fill="rgba(15, 118, 110, 0.24)" stroke="rgba(52, 211, 153, 0.45)"/>
                        </g>

                        <!-- Subtle State Labels -->
                        <g fill="rgba(148,163,184,0.55)" font-family="Inter,sans-serif" font-size="9.5" font-weight="700" letter-spacing="0.12em">
                            <text x="135" y="150">BIHAR</text>
                            <text x="128" y="242">JHARKHAND</text>
                            <text x="134" y="346">ODISHA</text>
                            <text x="234" y="294">WEST BENGAL</text>
                            <text x="435" y="142">ASSAM</text>
                            <text x="366" y="332">TRIPURA</text>
                            <text x="470" y="308">MANIPUR</text>
                        </g>

                        <!-- Live Connection Arcs from Kolkata HQ (272, 302) & Guwahati Branch (392, 166) -->
                        <path class="tsfx-map-arc" d="M272,302 Q210,275 178,242"/>
                        <path class="tsfx-map-arc" d="M272,302 Q200,220 165,158"/>
                        <path class="tsfx-map-arc" d="M272,302 Q258,274 252,244"/>
                        <path class="tsfx-map-arc" d="M272,302 Q248,278 234,256"/>
                        <path class="tsfx-map-arc" d="M272,302 Q335,235 392,166"/>
                        <path class="tsfx-map-arc" d="M392,166 Q368,164 345,160"/>
                        <path class="tsfx-map-arc" d="M392,166 Q390,225 388,282"/>
                        <path class="tsfx-map-arc" d="M392,166 Q448,195 492,248"/>

                        <!-- Interactive Clickable Pins -->
                        <g id="tsfxMapPins">
                            <!-- 0: Paruldanga DST (Default Active) -->
                            <g class="tsfx-mpin" data-tsfx-mid="0" data-tsfx-mcat="solar" transform="translate(252,244)">
                                <circle r="11" fill="none" stroke="#34d399" stroke-width="1.6" class="tsfx-mpin-ring"/>
                                <circle r="6.5" fill="#34d399" stroke="#ffffff" stroke-width="2"/>
                                <text x="11" y="4" fill="#ffffff" font-size="10.5" font-weight="700" font-family="Inter,sans-serif">Bolpur (DST)</text>
                            </g>
                            <!-- 1: Kolkata HQ & The Volt -->
                            <g class="tsfx-mpin" data-tsfx-mid="1" data-tsfx-mcat="hub" transform="translate(272,302)">
                                <circle r="13" fill="none" stroke="#38bdf8" stroke-width="1.8" class="tsfx-mpin-ring"/>
                                <circle r="7.5" fill="#0284c7" stroke="#ffffff" stroke-width="2.2"/>
                                <text x="12" y="4" fill="#7dd3fc" font-size="11" font-weight="800" font-family="Inter,sans-serif">Kolkata HQ &amp; Works</text>
                            </g>
                            <!-- 2: Rajarhat P S Group -->
                            <g class="tsfx-mpin" data-tsfx-mid="2" data-tsfx-mcat="solar" transform="translate(286,284)">
                                <circle r="5.5" fill="#34d399" stroke="#ffffff" stroke-width="1.8"/>
                            </g>
                            <!-- 3: MES Panagarh -->
                            <g class="tsfx-mpin" data-tsfx-mid="3" data-tsfx-mcat="industry" transform="translate(234,256)">
                                <circle r="5.5" fill="#fbbf24" stroke="#ffffff" stroke-width="1.8"/>
                            </g>
                            <!-- 4: Tata Steel West Bokaro -->
                            <g class="tsfx-mpin" data-tsfx-mid="4" data-tsfx-mcat="industry" transform="translate(178,242)">
                                <circle r="6" fill="#fbbf24" stroke="#ffffff" stroke-width="1.8"/>
                                <text x="-12" y="-10" text-anchor="middle" fill="#fde68a" font-size="10" font-weight="700" font-family="Inter,sans-serif">Tata Steel</text>
                            </g>
                            <!-- 5: NTPC Barh -->
                            <g class="tsfx-mpin" data-tsfx-mid="5" data-tsfx-mcat="industry" transform="translate(165,158)">
                                <circle r="6" fill="#fbbf24" stroke="#ffffff" stroke-width="1.8"/>
                                <text x="0" y="-10" text-anchor="middle" fill="#fde68a" font-size="10" font-weight="700" font-family="Inter,sans-serif">NTPC Barh</text>
                            </g>
                            <!-- 6: Guwahati Branch + IOCL -->
                            <g class="tsfx-mpin" data-tsfx-mid="6" data-tsfx-mcat="hub" transform="translate(392,166)">
                                <circle r="12" fill="none" stroke="#38bdf8" stroke-width="1.6" class="tsfx-mpin-ring"/>
                                <circle r="7" fill="#0284c7" stroke="#ffffff" stroke-width="2"/>
                                <text x="12" y="-4" fill="#7dd3fc" font-size="11" font-weight="800" font-family="Inter,sans-serif">Guwahati • IOCL</text>
                            </g>
                            <!-- 7: NTPC Bongaigaon -->
                            <g class="tsfx-mpin" data-tsfx-mid="7" data-tsfx-mcat="industry" transform="translate(345,160)">
                                <circle r="5.5" fill="#fbbf24" stroke="#ffffff" stroke-width="1.8"/>
                            </g>
                            <!-- 8: Ambassa & Agartala Tripura -->
                            <g class="tsfx-mpin" data-tsfx-mid="8" data-tsfx-mcat="solar" transform="translate(388,282)">
                                <circle r="6" fill="#34d399" stroke="#ffffff" stroke-width="1.8"/>
                                <text x="11" y="4" fill="#a7f3d0" font-size="10" font-weight="700" font-family="Inter,sans-serif">Tripura</text>
                            </g>
                            <!-- 9: Kangpokpi Manipur -->
                            <g class="tsfx-mpin" data-tsfx-mid="9" data-tsfx-mcat="solar" transform="translate(492,248)">
                                <circle r="6" fill="#34d399" stroke="#ffffff" stroke-width="1.8"/>
                                <text x="0" y="-10" text-anchor="middle" fill="#a7f3d0" font-size="10" font-weight="700" font-family="Inter,sans-serif">Manipur</text>
                            </g>
                        </g>
                    </svg>
                    <div style="display:flex;flex-wrap:wrap;gap:14px;padding:8px 8px 2px;font-size:11.5px;color:#cbd5e1;font-weight:600;">
                        <span><i style="display:inline-block;width:9px;height:9px;border-radius:50%;background:#0284c7;border:1.5px solid #fff;margin-right:5px;"></i>HQ &amp; Branch Hubs</span>
                        <span><i style="display:inline-block;width:9px;height:9px;border-radius:50%;background:#34d399;border:1.5px solid #fff;margin-right:5px;"></i>Solar &amp; Water Sites</span>
                        <span><i style="display:inline-block;width:9px;height:9px;border-radius:50%;background:#fbbf24;border:1.5px solid #fff;margin-right:5px;"></i>Heavy Industry &amp; Defence</span>
                    </div>
                </div>

                <div class="tsfx-map-detail" id="tsfxMapDetail">
                    <div class="tsfx-md-media">
                        <img id="tsfxMdImg" src="<?php echo esc_url($img . 'paruldanga-phase2-uf-irf.webp'); ?>" alt="Selected deployment site" width="1200" height="900" loading="lazy" decoding="async" />
                        <div class="tsfx-md-fallback" id="tsfxMdFallback" style="display:none;">
                            <span class="tsfx-float-pill" style="position:static;margin-bottom:10px;" id="tsfxMdFallTag">Heavy Industry</span>
                            <strong style="font-size:24px;font-family:var(--ts-font-display,sans-serif);" id="tsfxMdFallMetric">650 HP</strong>
                            <span style="font-size:13px;color:#cbd5e1;margin-top:4px;" id="tsfxMdFallSub">Commissioned Reference</span>
                        </div>
                    </div>
                    <div class="tsfx-md-body">
                        <div>
                            <div class="tsfx-md-loc" id="tsfxMdLoc">Paruldanga, Bolpur • West Bengal</div>
                            <h3 class="tsfx-md-title" id="tsfxMdTitle">DST Govt. of India / Visva-Bharati Community Water Scheme</h3>
                            <p class="tsfx-md-desc" id="tsfxMdDesc">Phase I (100 LPH UF + Rainwater Harvesting) and Phase II (650 LPD Solar UF + 200 LPH Auto-Backwash IRF), commissioned and handed over with full village operator training in May 2024.</p>
                        </div>
                        <div class="tsfx-md-meta">
                            <div><small>System / Capacity</small><strong id="tsfxMdCap">650 LPD UF + 200 LPH IRF</strong></div>
                            <div><small>OEM / Division</small><strong id="tsfxMdOem">Techno Services Solar</strong></div>
                        </div>
                        <div class="tsfx-insp-actions">
                            <button type="button" class="tsfx-btn-primary" id="tsfxMdQuote">Plan a Similar Site &rarr;</button>
                            <a id="tsfxMdLink" href="<?php echo esc_url(home_url('/projects/')); ?>" class="tsfx-btn-ghost">All Projects</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- REAL BUILDS INFINITE HARDWARE FILMSTRIP -->
    <section class="tsfx-film-band" aria-label="Real commissioned equipment filmstrip">
        <div class="tsfx-wrap" style="margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
            <div class="tsfx-kicker" style="margin:0 !important;">Real Builds &bull; Zero Stock Photos &bull; Click Any Frame to Zoom</div>
            <a href="<?php echo esc_url(home_url('/projects/')); ?>" style="font-size:13.5px;font-weight:700;color:#0284c7;text-decoration:none;">Explore Full Photo Archive &rarr;</a>
        </div>
        <div class="tsfx-film-mask">
            <div class="tsfx-film-track">
                <?php for ($loop = 0; $loop < 2; $loop++): foreach ($film as $f):
                    $u = $img . $f[0]; ?>
                    <div class="tsfx-film-item"
                         data-tsfg-src="<?php echo esc_url($u); ?>"
                         data-tsfg-title="<?php echo esc_attr($f[1]); ?>"
                         data-tsfg-loc="<?php echo esc_attr($f[2]); ?>"
                         data-tsfg-spec="<?php echo esc_attr($f[2] . ' — Commissioned by Techno Services Engineering Systems'); ?>"
                         data-tsfg-badge="<?php echo esc_attr($f[2]); ?>">
                        <div class="tsfx-film-img"><img src="<?php echo esc_url($u); ?>" alt="<?php echo esc_attr($f[1]); ?>" width="600" height="450" loading="lazy" decoding="async" /></div>
                        <div class="tsfx-film-cap">
                            <strong><?php echo esc_html($f[1]); ?></strong>
                            <span><?php echo esc_html($f[2]); ?></span>
                        </div>
                    </div>
                <?php endforeach; endfor; ?>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

/* 4. SEAMLESSLY INJECT INTO HOMEPAGE (/) AND /renewable-energy-products/ */
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;

    // A. HOMEPAGE: Upgrade Hero Right HUD -> Live Hardware Stage + Inject Flagship Interactive Suite below Marquee
    if (is_front_page() || is_page(6)) {
        $hero_stage = tsfx_render_hero_stage();
        $hud_re = '/<!-- Glassmorphic Telemetry HUD -->[\s\S]*?(?=\s*<\/div>\s*<\/div>\s*<\/section>)/i';
        if (preg_match($hud_re, $content)) {
            $content = preg_replace_callback($hud_re, function () use ($hero_stage) { return $hero_stage; }, $content, 1);
        }

        $suite = tsfx_render_full_homepage_suite();
        $anchor = '<!-- 3. INTERACTIVE 2-STEP ENGINEERING SOLUTION FINDER -->';
        if (strpos($content, $anchor) !== false) {
            $content = str_replace($anchor, $suite . "\n" . $anchor, $content);
        } else {
            $content .= $suite;
        }
        return $content;
    }

    // B. /renewable-energy-products/: Inject X-Ray Hardware Explorer right beneath the Eco Hero
    if (is_page(1925) || is_page('renewable-energy-products')) {
        $xray = tsfx_render_xray_section();
        $eco_re = '/<div class="ts-eco-hero">[\s\S]*?<\/div>/i';
        if (preg_match($eco_re, $content)) {
            return preg_replace_callback($eco_re, function ($m) use ($xray) {
                return $m[0] . "\n" . $xray;
            }, $content, 1);
        }
    }

    return $content;
}, 995);

/* 5. INTERACTIVE ENGINE (HERO STAGE + 3D TILT + X-RAY SLIDER + PINS + SIMULATOR + MAP + LIGHTBOX BRIDGE) */
add_action('wp_footer', function () {
    if (is_admin() || !tsfx_is_active_page()) return;
    $img = esc_js(tsfx_img_base());
    $base = esc_js(home_url('/'));
    ?>
    <script id="ts-flagship-experience-js">
    (function(){
        var IMG = '<?php echo $img; ?>';
        var BASE = '<?php echo $base; ?>';
        var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var fine = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        // Helper: trigger existing #tsfgLightbox on any photo element with data-tsfg-*
        function openZoom(src, title, loc, spec, badge){
            var lb = document.getElementById('tsfgLightbox');
            if (!lb) return;
            var lbImg = document.getElementById('tsfgLbImg');
            var lbBadge = document.getElementById('tsfgLbBadge');
            var lbTitle = document.getElementById('tsfgLbTitle');
            var lbSpec = document.getElementById('tsfgLbSpec');
            if (lbImg) { lbImg.src = src; lbImg.alt = title || ''; }
            if (lbBadge) lbBadge.textContent = (badge || '') + (loc && loc !== badge ? '  •  ' + loc : '');
            if (lbTitle) lbTitle.textContent = title || '';
            if (lbSpec) lbSpec.textContent = spec || '';
            lb.classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function openQuote(subject){
            if (typeof tsOpenModal === 'function') tsOpenModal(subject);
            else window.location.href = BASE + 'contact-us/';
        }

        // 1. ABOVE-THE-FOLD LIVE HARDWARE STAGE + SUBTLE 3D TILT
        var stage = document.getElementById('tsfxHeroStage');
        if (stage) {
            var slides = Array.prototype.slice.call(stage.querySelectorAll('.tsfx-slide'));
            var tabs = Array.prototype.slice.call(stage.querySelectorAll('.tsfx-stab'));
            var cur = 0, timer = null, paused = false;

            function setSlide(idx){
                cur = (idx + slides.length) % slides.length;
                slides.forEach(function(s, i){ s.classList.toggle('active', i === cur); });
                tabs.forEach(function(t, i){
                    var active = i === cur;
                    t.classList.toggle('active', active);
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                    var bar = t.querySelector('.tsfx-stab-bar');
                    if (bar) {
                        bar.style.transition = 'none'; bar.style.width = '0';
                        if (active && !reduced) {
                            void bar.offsetWidth;
                            bar.style.transition = 'width 4.8s linear';
                            bar.style.width = '100%';
                        }
                    }
                });
            }
            tabs.forEach(function(t){
                t.addEventListener('click', function(){
                    setSlide(parseInt(t.dataset.tsfxGoto, 10) || 0);
                    restartAuto();
                });
            });
            slides.forEach(function(s){
                s.addEventListener('click', function(){
                    openZoom(s.dataset.tsfgSrc, s.dataset.tsfgTitle, s.dataset.tsfgLoc, s.dataset.tsfgSpec, s.dataset.tsfgBadge);
                });
            });
            function restartAuto(){
                clearInterval(timer);
                if (!reduced) timer = setInterval(function(){ if (!paused) setSlide(cur + 1); }, 4800);
            }
            stage.addEventListener('mouseenter', function(){ paused = true; });
            stage.addEventListener('mouseleave', function(){ paused = false; stage.style.transform = ''; });
            if (fine && !reduced) {
                stage.addEventListener('pointermove', function(e){
                    var r = stage.getBoundingClientRect();
                    var rx = ((e.clientY - r.top) / r.height - 0.5) * -4.2;
                    var ry = ((e.clientX - r.left) / r.width - 0.5) * 4.8;
                    stage.style.transform = 'perspective(1100px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg)';
                });
            }
            setSlide(0);
            restartAuto();
        }

        // 2. X-RAY CURTAIN SLIDER + BLUEPRINT HOTSPOTS
        var xStage = document.getElementById('tsfxXrayStage');
        if (xStage) {
            var xInside = document.getElementById('tsfxXrayInside');
            var xDiv = document.getElementById('tsfxXrayDiv');
            var xHandle = document.getElementById('tsfxXrayHandle');
            var pct = 50, dragging = false;

            function setXray(p){
                pct = Math.max(8, Math.min(92, p));
                xInside.style.clipPath = 'inset(0 0 0 ' + pct.toFixed(1) + '%)';
                xDiv.style.left = pct.toFixed(1) + '%';
                xHandle.style.left = pct.toFixed(1) + '%';
                xHandle.setAttribute('aria-valuenow', Math.round(pct));
            }
            function moveFromEvent(e){
                var r = xStage.getBoundingClientRect();
                var clientX = e.touches ? e.touches[0].clientX : e.clientX;
                setXray(((clientX - r.left) / r.width) * 100);
            }
            xStage.addEventListener('pointerdown', function(e){
                if (xStage.classList.contains('is-pins') || e.target.closest('.tsfx-pin')) return;
                dragging = true;
                if (xStage.setPointerCapture) xStage.setPointerCapture(e.pointerId);
                moveFromEvent(e);
            });
            xStage.addEventListener('pointermove', function(e){ if (dragging) moveFromEvent(e); });
            xStage.addEventListener('pointerup', function(){ dragging = false; });
            xHandle.addEventListener('keydown', function(e){
                if (e.key === 'ArrowLeft') setXray(pct - 5);
                if (e.key === 'ArrowRight') setXray(pct + 5);
            });
            setXray(48);

            // Mode switcher (Slider vs Blueprint Pins)
            var mbtns = document.querySelectorAll('[data-tsfx-xmode]');
            mbtns.forEach(function(b){
                b.addEventListener('click', function(){
                    mbtns.forEach(function(x){ x.classList.remove('active'); });
                    b.classList.add('active');
                    xStage.classList.toggle('is-pins', b.dataset.tsfxXmode === 'pins');
                });
            });

            // 5 Verified Engineering Hotspots
            var pinsData = [
                {
                    badge: 'Stage 01 • High-Iron Groundwater',
                    title: 'Auto-Backwash Iron Removal Vessel',
                    desc: 'Groundwater in West Bengal and Assam often carries heavy iron (>1.5 ppm) that clogs ordinary filters fast. Our self-cleaning multiport vessel flushes itself automatically, dropping iron below 0.5 ppm and doubling membrane life.',
                    img: IMG + 'auto-backwash-irf-200lph.webp',
                    stat: 'Fe >1.5 ppm → <0.5 ppm',
                    sub: '200–300 LPH scheduled auto-backwash & rinse'
                },
                {
                    badge: 'Stage 02 • Membrane Purification',
                    title: 'High-Recovery RO & UF Membrane Bank',
                    desc: 'Engineered to cut tough borewell TDS (600+ ppm down to 25 ppm) or deliver mineral-retaining Ultrafiltration—sized accurately to raw water quality so recovery stays high and scaling stays low.',
                    img: IMG + 'solar-ro-1000-lpd-skid.webp',
                    stat: '600+ ppm → 25 ppm TDS',
                    sub: 'Modular 50–300 LPH (250–1,250 LPD) trains'
                },
                {
                    badge: 'Stage 03 • Water Autonomy Architecture',
                    title: '24VDC Dawn-to-Dusk Solar Drive (Zero Batteries)',
                    desc: 'Instead of expensive battery banks that die every 2–3 years, we store clean water in elevated tanks from sunrise to sunset—slashing lifecycle cost for rural communities, schools, and remote sites.',
                    img: IMG + 'solar-pv-water-autonomy-array.webp',
                    stat: '0 Batteries • 0 Grid Power',
                    sub: 'Direct solar-to-storage clean water reliability'
                },
                {
                    badge: 'Stage 04 • Automated Safety',
                    title: 'Float-Valve Level & Dry-Run Interlock',
                    desc: 'Integrated tank float switches automatically shut off feed pumps when permeate or chiller reservoirs are full—preventing overflow waste and protecting pumps from dry-run burnout.',
                    img: IMG + 'chiller-float-level-assembly.webp',
                    stat: '100% Automated Cutoff',
                    sub: 'Built into canteen chiller & solar storage tanks'
                },
                {
                    badge: 'Stage 05 • Built in Kolkata',
                    title: 'Maheshtala Works Plug-and-Play Skid',
                    desc: 'Every cabinet and skid is fabricated, manifolded, wired, and hydro-tested at our Maheshtala facility near Kolkata before dispatch—cutting site installation time to days, not weeks.',
                    img: IMG + 'inside-1250-lpd-swtp-manifold.webp',
                    stat: 'Factory Pressure-Tested',
                    sub: 'Serviceable layout with local spare parts support'
                }
            ];

            var pinNodes = document.querySelectorAll('[data-tsfx-pin]');
            var inspImg = document.getElementById('tsfxInspImg');
            var inspTitle = document.getElementById('tsfxInspTitle');
            var inspBadge = document.getElementById('tsfxInspBadge');
            var inspDesc = document.getElementById('tsfxInspDesc');
            var inspStat = document.getElementById('tsfxInspStat');
            var inspSub = document.getElementById('tsfxInspSub');
            var inspQuote = document.getElementById('tsfxInspQuote');

            function selectPin(idx){
                var d = pinsData[idx] || pinsData[0];
                pinNodes.forEach(function(n){ n.classList.toggle('active', parseInt(n.dataset.tsfxPin, 10) === idx); });
                inspBadge.textContent = d.badge;
                inspTitle.textContent = d.title;
                inspDesc.textContent = d.desc;
                inspImg.src = d.img;
                inspStat.textContent = d.stat;
                inspSub.textContent = d.sub;
            }
            pinNodes.forEach(function(n){
                n.addEventListener('click', function(){
                    selectPin(parseInt(n.dataset.tsfxPin, 10) || 0);
                });
            });
            if (inspImg) {
                inspImg.addEventListener('click', function(){
                    openZoom(inspImg.src, inspTitle.textContent, inspBadge.textContent, inspDesc.textContent, inspStat.textContent);
                });
            }
            if (inspQuote) {
                inspQuote.addEventListener('click', function(){
                    openQuote('X-Ray Inquiry: ' + (inspTitle.textContent || 'Solar Water Skid'));
                });
            }
        }

        // 3. LIVE ANIMATED WATER TRANSFORMATION SIMULATOR
        var simTabs = document.querySelectorAll('[data-tsfx-sim]');
        if (simTabs.length) {
            var sims = {
                iron: {
                    n1: 'Fe > 2.4 ppm', n2: 'Auto-Backwash IRF', n3: 'Hollow-Fiber UF', n4: 'Fe < 0.2 ppm',
                    foot: 'Automated self-backwash removes dissolved iron without manual valve labor',
                    g1v: '2.4 → <0.2 ppm', g1s: 'Clear, stain-free IS 10500 potable water',
                    g2v: '200–500 LPH', g2s: 'Modular FRP / stainless skid footprint',
                    g3v: 'Auto-Backwash', g3s: 'Scheduled self-rinse extends membrane life',
                    img: IMG + 'auto-backwash-irf-200lph.webp', pill: 'Bengal & Assam Proof',
                    title: '200 LPH Auto-Backwash IRF + UF Train',
                    desc: 'Built specifically for high-iron West Bengal & Assam groundwater belts. Eliminates yellow rust staining, metallic odor, and downstream RO/UF fouling automatically.',
                    link: BASE + 'wtp/'
                },
                tds: {
                    n1: 'TDS 650+ ppm', n2: 'Media + Micron', n3: '150 LPH Solar RO', n4: 'TDS ~25 ppm',
                    foot: 'High-recovery solar or grid RO drops salty borewell water down to crisp drinking purity',
                    g1v: '650 → 25 ppm', g1s: 'Verified 96%+ dissolved-salt reduction',
                    g2v: '150–1,000+ LPH', g2s: 'Paired with 1,000 Ltr permeate storage',
                    g3v: 'Dawn-to-Dusk', g3s: 'Low power bill with optional solar PV drive',
                    img: IMG + 'ps-group-150-lph-solar-ro.webp', pill: 'P S Group Rajarhat • 2024',
                    title: '150 LPH Solar RO + 1,000 Ltr Permeate Tank',
                    desc: 'Commissioned for P S Group in Rajarhat, Kolkata to turn high-TDS borewell water into safe, fresh drinking water for on-site teams—running directly on sunlight.',
                    link: BASE + 'ro/'
                },
                offgrid: {
                    n1: 'Off-Grid Source', n2: 'Solar PV + 24VDC', n3: 'UF + UV + RWH', n4: 'Safe Village Water',
                    foot: 'Water Autonomy architecture stores clean water in tanks—zero recurring battery replacement costs',
                    g1v: '0 kWh Grid', g1s: '100% solar-powered with rainwater recharge',
                    g2v: '100–650 LPD+', g2s: 'Scales from schools to village schemes',
                    g3v: '0 Batteries', g3s: 'Low-OPEX operation trained for local operators',
                    img: IMG + 'paruldanga-dst-handover-training.webp', pill: 'DST / Visva-Bharati • 2024',
                    title: 'Paruldanga DST / Visva-Bharati Community Water Plant',
                    desc: 'Supported by DST (Govt. of India) and supervised by Visva-Bharati University & NBIRT—delivering reliable community drinking water in Birbhum with local operator training.',
                    link: BASE + 'renewable-energy-products/'
                },
                chiller: {
                    n1: 'Raw 600+ ppm', n2: '50 LPH Cabinet RO', n3: 'Float Interlock', n4: 'Chilled 25 ppm',
                    foot: 'Compact enclosed RO cabinet couples directly to existing or new drinking water chillers',
                    g1v: '600+ → 25 ppm', g1s: 'Crisp, chilled water verified at The Volt, Kolkata',
                    g2v: '50–100 LPH', g2s: 'Ideal for offices, schools, hospitals & canteens',
                    g3v: 'Plug & Play', g3s: 'Automatic tank float cutoff & dry-run safety',
                    img: IMG + 'the-volt-cabinet-ro-chiller.webp', pill: 'The Volt, Kolkata • 2024',
                    title: 'Plug-and-Play 50 LPH Cabinet RO + Water Chiller',
                    desc: 'Clean branded enclosure that retrofits straight onto commercial drinking water chillers—eliminating 20L water-jar logistics while guaranteeing 25 ppm chilled output.',
                    link: BASE + 'renewable-energy-products/'
                }
            };

            function loadSim(key){
                var s = sims[key] || sims.iron;
                simTabs.forEach(function(b){ b.classList.toggle('active', b.dataset.tsfxSim === key); });
                document.getElementById('tsfxNode1').textContent = s.n1;
                document.getElementById('tsfxNode2').textContent = s.n2;
                document.getElementById('tsfxNode3').textContent = s.n3;
                document.getElementById('tsfxNode4').textContent = s.n4;
                document.getElementById('tsfxPipeFoot').textContent = s.foot;
                document.getElementById('tsfxG1V').textContent = s.g1v;
                document.getElementById('tsfxG1S').textContent = s.g1s;
                document.getElementById('tsfxG2V').textContent = s.g2v;
                document.getElementById('tsfxG2S').textContent = s.g2s;
                document.getElementById('tsfxG3V').textContent = s.g3v;
                document.getElementById('tsfxG3S').textContent = s.g3s;
                document.getElementById('tsfxSimImg').src = s.img;
                document.getElementById('tsfxSimPill').textContent = s.pill;
                document.getElementById('tsfxSimTitle').textContent = s.title;
                document.getElementById('tsfxSimDesc').textContent = s.desc;
                document.getElementById('tsfxSimLink').href = s.link;
            }
            simTabs.forEach(function(b){ b.addEventListener('click', function(){ loadSim(b.dataset.tsfxSim); }); });
            document.getElementById('tsfxSimPhoto').addEventListener('click', function(){
                openZoom(document.getElementById('tsfxSimImg').src, document.getElementById('tsfxSimTitle').textContent, document.getElementById('tsfxSimPill').textContent, document.getElementById('tsfxSimDesc').textContent, document.getElementById('tsfxSimPill').textContent);
            });
            document.getElementById('tsfxSimQuote').addEventListener('click', function(){
                openQuote('Water Lab Quote: ' + document.getElementById('tsfxSimTitle').textContent);
            });
        }

        // 4. INTERACTIVE EASTERN & NE INDIA DEPLOYMENT MAP
        var mapPins = document.querySelectorAll('.tsfx-mpin');
        if (mapPins.length) {
            var sites = [
                {
                    loc: 'Paruldanga, Bolpur • West Bengal', title: 'DST Govt. of India / Visva-Bharati Community Water Scheme',
                    desc: 'Phase I (100 LPH UF + Rainwater Harvesting) and Phase II (650 LPD Solar UF + 200 LPH Auto-Backwash IRF), commissioned and handed over with village operator training in May 2024.',
                    cap: '650 LPD UF + 200 LPH IRF', oem: 'Techno Services Solar', img: IMG + 'paruldanga-phase2-uf-irf.webp', link: BASE + 'renewable-energy-products/'
                },
                {
                    loc: 'Kolkata HQ & Maheshtala Works • West Bengal', title: 'Headquarters, Assembly Workshop & The Volt Commercial Retrofit',
                    desc: 'Engineering design hub, Maheshtala skid assembly works, and commercial installations including The Volt (50 LPH Cabinet RO + Chiller cutting 600+ ppm TDS down to 25 ppm), ITC Sonar, and Infosys New Town.',
                    cap: 'HQ • Workshop • Commercial', oem: 'All 7 OEM Partners', img: IMG + 'the-volt-cabinet-ro-chiller.webp', link: BASE + 'contact-us/'
                },
                {
                    loc: 'Rajarhat, Kolkata • West Bengal', title: 'P S Group — 150 LPH Dawn-to-Dusk Solar RO',
                    desc: 'Solar-powered borewell purification plant paired with a 1,000-liter permeate storage tank delivering safe, grid-free drinking water for project site teams.',
                    cap: '150 LPH + 1,000 Ltr Tank', oem: 'Techno Services Solar', img: IMG + 'ps-group-150-lph-solar-ro.webp', link: BASE + 'ro/'
                },
                {
                    loc: 'Panagarh • West Bengal', title: 'MES Panagarh Defence Garrison — 1,200 KLD STP',
                    desc: 'Large-scale customized 1,200 KLD Sewage Treatment Plant engineered for Military Engineer Services with biological treatment and tertiary water recycling.',
                    cap: '1,200 KLD STP', oem: 'Ion Exchange', img: '', metric: '1,200 KLD', tag: 'Defence & Govt.', link: BASE + 'etp-stp/'
                },
                {
                    loc: 'West Bokaro • Jharkhand', title: 'Tata Steel — 650 HP HT Pontoon Mine De-Watering',
                    desc: 'Complete pontoon-mounted high-head mine de-watering station engineered to handle heavy monsoon pit surges with corrosion-resistant metallurgy.',
                    cap: '650 HP HT Submersible', oem: 'Aqua Machineries', img: '', metric: '650 HP', tag: 'Mining • De-Watering', link: BASE + 'mine-de-watering/'
                },
                {
                    loc: 'Barh • Bihar', title: 'NTPC Barh — Ash Slurry Handling Skid',
                    desc: 'Integrated heavy-duty ash slurry pump skid complete with helical gearbox, shock-absorbing fluid coupling, and industrial drive motor for continuous thermal plant duty.',
                    cap: 'Abrasive Ash Slurry Skid', oem: 'SAM Turbo', img: '', metric: '24×7 Duty', tag: 'Thermal Power', link: BASE + 'slurry/'
                },
                {
                    loc: 'Guwahati • Assam', title: 'Guwahati Regional Branch & IOCL 485 HP River Intake',
                    desc: 'Our North-East engineering & service base supporting refineries and power stations—highlighted by a 485 HP barge-mounted Brahmaputra river intake for IndianOil (IOCL).',
                    cap: '485 HP Barge Intake + Hub', oem: 'SAM Turbo & Greaves', img: '', metric: '485 HP', tag: 'NE Hub & Oil & Gas', link: BASE + 'intake/'
                },
                {
                    loc: 'Bongaigaon • Assam', title: 'NTPC Bongaigaon — Dead-Water Submersible Intake',
                    desc: 'Specialized external submersible pumping station engineered to salvage lean-season dead-storage river water and guarantee uninterrupted thermal power generation.',
                    cap: 'Lean-Season River Intake', oem: 'Aqua Machineries', img: '', metric: 'Zero Shutdown', tag: 'Power • River Intake', link: BASE + 'intake/'
                },
                {
                    loc: 'Ambassa & Agartala • Tripura', title: 'NBIRT — India\'s 1st Seasonal TDS Solar Water System & Hilly UF',
                    desc: 'Pioneering off-grid IRF+RO+UF+UV station with seasonal TDS control plus 250–500 LPH solar Ultrafiltration pipelines built for hilly off-grid terrain.',
                    cap: '250–500 LPH Solar UF/RO', oem: 'Techno Services Solar', img: IMG + 'solar-uf-250-500-lph.webp', link: BASE + 'renewable-energy-products/'
                },
                {
                    loc: 'Kangpokpi • Manipur', title: 'Feeds Group of Institutions — Battery-Free Solar RO',
                    desc: '80 LPH outdoor 24VDC Solar RO plant with 200-liter Water Autonomy storage delivering reliable drinking water in hilly terrain without battery banks.',
                    cap: '80 LPH • 24VDC No-Battery', oem: 'Techno Services Solar', img: IMG + 'solar-ro-1000-lpd-skid.webp', link: BASE + 'renewable-energy-products/'
                }
            ];

            var mdImg = document.getElementById('tsfxMdImg');
            var mdFall = document.getElementById('tsfxMdFallback');
            function showSite(id){
                var s = sites[id] || sites[0];
                document.getElementById('tsfxMdLoc').textContent = s.loc;
                document.getElementById('tsfxMdTitle').textContent = s.title;
                document.getElementById('tsfxMdDesc').textContent = s.desc;
                document.getElementById('tsfxMdCap').textContent = s.cap;
                document.getElementById('tsfxMdOem').textContent = s.oem;
                document.getElementById('tsfxMdLink').href = s.link;
                if (s.img) {
                    mdImg.src = s.img; mdImg.style.display = 'block'; mdFall.style.display = 'none';
                } else {
                    mdImg.style.display = 'none'; mdFall.style.display = 'flex';
                    document.getElementById('tsfxMdFallTag').textContent = s.tag || 'Commissioned';
                    document.getElementById('tsfxMdFallMetric').textContent = s.metric || s.cap;
                    document.getElementById('tsfxMdFallSub').textContent = s.loc;
                }
            }
            mapPins.forEach(function(p){
                p.addEventListener('click', function(){ showSite(parseInt(p.dataset.tsfxMid, 10) || 0); });
                p.addEventListener('mouseenter', function(){ if (fine) showSite(parseInt(p.dataset.tsfxMid, 10) || 0); });
            });
            document.querySelectorAll('[data-tsfx-mcat]').forEach(function(btn){
                btn.addEventListener('click', function(){
                    document.querySelectorAll('[data-tsfx-mcat]').forEach(function(x){ x.classList.remove('active'); });
                    btn.classList.add('active');
                    var f = btn.dataset.tsfxMcat;
                    var firstMatch = null;
                    mapPins.forEach(function(p){
                        var show = f === 'all' || p.dataset.tsfxMcat === f;
                        p.classList.toggle('dim', !show);
                        if (show && firstMatch === null) firstMatch = parseInt(p.dataset.tsfxMid, 10);
                    });
                    if (firstMatch !== null) showSite(firstMatch);
                });
            });
            document.getElementById('tsfxMdQuote').addEventListener('click', function(){
                openQuote('Regional Site Inquiry: ' + document.getElementById('tsfxMdTitle').textContent);
            });
        }

        // 5. FILMSTRIP CLICK-TO-ZOOM BRIDGE
        document.querySelectorAll('.tsfx-film-item').forEach(function(item){
            item.addEventListener('click', function(){
                openZoom(item.dataset.tsfgSrc, item.dataset.tsfgTitle, item.dataset.tsfgLoc, item.dataset.tsfgSpec, item.dataset.tsfgBadge);
            });
        });
    })();
    </script>
    <?php
}, 98);

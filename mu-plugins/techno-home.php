<?php
/**
 * Plugin Name: Techno Services Flagship Homepage
 * Description: Sensory, high-conversion Homepage (ID 6) with interactive hydraulic canvas hero, 2-step Solution Finder, OEM & Client marquees, Industries Bento Grid, Legacy-vs-Smart toggle, and Smart Water showcase.
 */

if (!defined('ABSPATH')) exit;

// 1. Scoped Styles + Header Polish on Homepage (ID: 6)
add_action('wp_head', function () {
    if (!is_page(6) && !is_front_page()) return;
    ?>
    <style>
        /* Clean floating glass header on Homepage */
        .home .site-header, .page-id-6 .site-header,
        .home .ast-primary-header-bar, .page-id-6 .ast-primary-header-bar {
            background: rgba(255, 255, 255, 0.96) !important;
            backdrop-filter: blur(12px) !important;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08) !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 999 !important;
        }
        .home .site-header *, .page-id-6 .site-header * { color: #0f172a !important; }
        .home .ts-nav-highlight > a, .page-id-6 .ts-nav-highlight > a { color: #0f766e !important; }
        .home .entry-header, .page-id-6 .entry-header { display: none !important; }
        .home .ast-separate-container #primary, .page-id-6 .ast-separate-container #primary,
        .home .ast-separate-container .ast-article-single, .page-id-6 .ast-separate-container .ast-article-single {
            background: transparent !important; padding: 0 !important; margin: 0 !important; max-width: 100% !important; box-shadow: none !important;
        }
        .home .ast-container, .page-id-6 .ast-container { max-width: 100% !important; padding: 0 !important; }
        .home .site-header .ast-container, .page-id-6 .site-header .ast-container,
        .home .site-footer .ast-container, .page-id-6 .site-footer .ast-container { max-width: 1240px !important; padding: 0 20px !important; }

        /* Core Home Canvas & Typography */
        .tsh-root { font-family: inherit; color: #0f172a; background: #f8fafc; overflow-x: hidden; }
        .tsh-root * { box-sizing: border-box; }
        .tsh-container { max-width: 1240px; margin: 0 auto; padding: 0 22px; }
        .tsh-sec { padding: 84px 0; }
        .tsh-kicker { display: inline-flex; align-items: center; gap: 8px; text-transform: uppercase; letter-spacing: 0.16em; font-size: 12px; font-weight: 800; color: #0284c7; margin-bottom: 12px; }
        .tsh-kicker::before { content: ""; width: 22px; height: 2px; background: currentColor; border-radius: 2px; }
        .tsh-h2 { font-size: clamp(28px, 3.6vw, 42px); font-weight: 800; line-height: 1.15; letter-spacing: -0.025em; color: #0f172a; margin: 0 0 14px; }
        .tsh-lead { font-size: 16.5px; line-height: 1.72; color: #475569; max-width: 740px; margin: 0 0 34px; }

        /* 1. KINETIC FLUID HERO */
        .tsh-hero {
            position: relative; min-height: 86vh; display: flex; align-items: center;
            background: radial-gradient(circle at 18% 20%, #0c4a6e 0%, #091326 48%, #040812 100%);
            color: #ffffff; overflow: hidden; padding: 72px 0 88px;
        }
        #tshCanvas { position: absolute; inset: 0; width: 100%; height: 100%; z-index: 1; pointer-events: none; }
        .tsh-hero-glow {
            position: absolute; width: 640px; height: 640px; border-radius: 50%;
            background: radial-gradient(circle, rgba(14,165,233,0.22) 0%, rgba(15,118,110,0.08) 45%, transparent 70%);
            top: -180px; right: -120px; z-index: 1; pointer-events: none; animation: tshPulse 8s ease-in-out infinite alternate;
        }
        @keyframes tshPulse { from { transform: scale(1) translate(0,0); opacity: 0.75; } to { transform: scale(1.12) translate(-24px, 18px); opacity: 1; } }

        .tsh-hero-grid { position: relative; z-index: 2; display: grid; grid-template-columns: 1.2fr 0.85fr; gap: 48px; align-items: center; }
        .tsh-live-pill {
            display: inline-flex; align-items: center; gap: 9px; padding: 7px 15px; border-radius: 999px;
            background: rgba(56,189,248,0.12); border: 1px solid rgba(56,189,248,0.35);
            color: #7dd3fc; font-size: 12.5px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; margin-bottom: 22px;
        }
        .tsh-live-dot { width: 8px; height: 8px; border-radius: 50%; background: #34d399; box-shadow: 0 0 0 4px rgba(52,211,153,0.25); animation: tshBlink 2s infinite; }
        @keyframes tshBlink { 0%,100% { opacity: 1; } 50% { opacity: 0.45; } }

        .tsh-hero h1 { font-size: clamp(34px, 5vw, 60px); font-weight: 800; line-height: 1.07; letter-spacing: -0.03em; margin: 0 0 20px; color: #fff; }
        .tsh-grad-txt { background: linear-gradient(90deg, #38bdf8 0%, #34d399 55%, #fbbf24 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .tsh-hero-p { font-size: 17.5px; line-height: 1.7; color: #cbd5e1; margin: 0 0 32px; max-width: 600px; }
        .tsh-cta-row { display: flex; flex-wrap: wrap; gap: 14px; margin-bottom: 34px; }
        .tsh-btn-glow {
            display: inline-flex; align-items: center; gap: 8px; padding: 14px 26px; border-radius: 10px;
            background: linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%); color: #fff !important; text-decoration: none !important;
            font-weight: 700; font-size: 14.5px; border: none; cursor: pointer;
            box-shadow: 0 10px 28px rgba(14,165,233,0.38); transition: transform .2s, box-shadow .2s;
        }
        .tsh-btn-glow:hover { transform: translateY(-2px); box-shadow: 0 14px 34px rgba(14,165,233,0.52); }
        .tsh-btn-glass {
            display: inline-flex; align-items: center; gap: 8px; padding: 14px 24px; border-radius: 10px;
            background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.22); backdrop-filter: blur(8px);
            color: #fff !important; text-decoration: none !important; font-weight: 600; font-size: 14.5px; cursor: pointer; transition: all .2s;
        }
        .tsh-btn-glass:hover { background: rgba(255,255,255,0.16); border-color: #38bdf8; }

        /* Hero Telemetry HUD Card */
        .tsh-hud {
            background: rgba(15, 23, 42, 0.72); border: 1px solid rgba(148, 163, 184, 0.22);
            backdrop-filter: blur(16px); border-radius: 20px; padding: 28px;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.45);
        }
        .tsh-hud-hdr { display: flex; justify-content: space-between; align-items: center; padding-bottom: 16px; margin-bottom: 20px; border-bottom: 1px solid rgba(148,163,184,0.18); font-size: 12px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: #94a3b8; }
        .tsh-hud-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px; }
        .tsh-hud-tile { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; padding: 16px; transition: border-color .2s; }
        .tsh-hud-tile:hover { border-color: rgba(56,189,248,0.45); }
        .tsh-hud-val { font-size: 26px; font-weight: 800; color: #38bdf8; line-height: 1.1; margin-bottom: 4px; }
        .tsh-hud-lbl { font-size: 12px; color: #cbd5e1; line-height: 1.4; }
        .tsh-hud-foot { display: flex; justify-content: space-between; align-items: center; font-size: 12.5px; color: #94a3b8; padding-top: 14px; border-top: 1px solid rgba(148,163,184,0.16); }

        /* 2. SEAMLESS MARQUEE BAND */
        .tsh-marquee-band { background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 26px 0; overflow: hidden; }
        .tsh-mq-label { text-align: center; font-size: 11.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.16em; color: #64748b; margin-bottom: 16px; }
        .tsh-mq-track { display: flex; gap: 16px; width: max-content; animation: tshScroll 34s linear infinite; }
        .tsh-mq-track:hover { animation-play-state: paused; }
        @keyframes tshScroll { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .tsh-mq-chip { display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; border-radius: 999px; background: #f8fafc; border: 1px solid #e2e8f0; font-size: 13.5px; font-weight: 700; color: #1e293b !important; text-decoration: none !important; white-space: nowrap; transition: all .2s; }
        .tsh-mq-chip:hover { border-color: #0284c7; color: #0284c7 !important; background: #f0f9ff; }
        .tsh-mq-oem { background: #0f172a; color: #f8fafc !important; border-color: #1e293b; }
        .tsh-mq-oem:hover { background: #0284c7; color: #fff !important; }

        /* 3. INTERACTIVE 2-STEP SOLUTION FINDER */
        .tsh-finder { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 22px; padding: 38px; box-shadow: 0 18px 50px rgba(15,23,42,0.06); display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 36px; align-items: stretch; }
        .tsh-step-lbl { font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em; color: #0284c7; margin-bottom: 10px; }
        .tsh-opt-grid { display: flex; flex-wrap: wrap; gap: 9px; margin-bottom: 24px; }
        .tsh-opt { padding: 10px 16px; border-radius: 10px; border: 1.5px solid #e2e8f0; background: #f8fafc; color: #334155; font-size: 13.5px; font-weight: 600; cursor: pointer; transition: all .18s; }
        .tsh-opt:hover { border-color: #38bdf8; background: #f0f9ff; }
        .tsh-opt.active { background: #0f172a; color: #fff; border-color: #0f172a; box-shadow: 0 6px 16px rgba(15,23,42,0.18); }

        .tsh-result-card { background: linear-gradient(140deg, #0f172a 0%, #0c4a6e 100%); color: #fff; border-radius: 18px; padding: 30px; display: flex; flex-direction: column; justify-content: space-between; }
        .tsh-res-badge { display: inline-block; align-self: flex-start; background: rgba(56,189,248,0.18); color: #7dd3fc; border: 1px solid rgba(56,189,248,0.35); font-size: 11.5px; font-weight: 700; padding: 5px 12px; border-radius: 999px; margin-bottom: 14px; }
        .tsh-result-card h3 { font-size: 24px; font-weight: 800; color: #fff; margin: 0 0 10px; line-height: 1.25; }
        .tsh-result-card p { font-size: 14.5px; line-height: 1.65; color: #cbd5e1; margin: 0 0 18px; }
        .tsh-res-meta { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 14px 16px; font-size: 13.5px; color: #e2e8f0; margin-bottom: 22px; display: grid; gap: 6px; }

        /* 4. INDUSTRIES BENTO GRID */
        .tsh-bento { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .tsh-bento-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 28px;
            display: flex; flex-direction: column; position: relative; overflow: hidden;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }
        .tsh-bento-card::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: var(--bc, #0284c7); }
        .tsh-bento-card:hover { transform: translateY(-6px); box-shadow: 0 18px 36px rgba(15,23,42,0.09); border-color: #bae6fd; }
        .tsh-bento-ico { width: 46px; height: 46px; border-radius: 12px; background: #f0f9ff; display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 16px; }
        .tsh-bento-card h3 { font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 10px; }
        .tsh-bento-card ul { list-style: none; padding: 0; margin: 0 0 20px; display: grid; gap: 7px; font-size: 14px; color: #475569; }
        .tsh-bento-card li { padding-left: 18px; position: relative; line-height: 1.5; }
        .tsh-bento-card li::before { content: "▸"; position: absolute; left: 0; color: var(--bc, #0284c7); font-weight: 800; }
        .tsh-bento-lnk { margin-top: auto; font-size: 13.5px; font-weight: 700; color: var(--bc, #0284c7) !important; text-decoration: none !important; }

        /* 5. LEGACY VS SMART PLANT INTERACTIVE SWITCHER */
        .tsh-comp-wrap { background: #0f172a; color: #fff; padding: 84px 0; }
        .tsh-toggle-bar { display: inline-flex; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.14); border-radius: 999px; padding: 5px; margin-bottom: 32px; }
        .tsh-tbtn { padding: 10px 22px; border-radius: 999px; border: none; background: transparent; color: #cbd5e1; font-size: 14px; font-weight: 700; cursor: pointer; transition: all .2s; }
        .tsh-tbtn.active { background: #0ea5e9; color: #fff; box-shadow: 0 6px 18px rgba(14,165,233,0.35); }
        .tsh-tbtn.active-eco { background: #10b981; color: #fff; box-shadow: 0 6px 18px rgba(16,185,129,0.35); }
        .tsh-comp-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; }
        .tsh-comp-card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 24px; transition: all .25s; }
        .tsh-comp-val { font-size: 28px; font-weight: 800; margin: 8px 0 6px; }

        /* 6. SMART WATER & SUSTAINABILITY SPOTLIGHT */
        .tsh-eco-banner {
            background: linear-gradient(130deg, #064e3b 0%, #0f766e 55%, #047857 100%);
            border-radius: 24px; padding: 52px 44px; color: #fff;
            display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 36px; align-items: center;
            box-shadow: 0 24px 60px rgba(6,78,59,0.22);
        }
        .tsh-eco-pills { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px; }
        .tsh-eco-pill { background: rgba(255,255,255,0.14); border: 1px solid rgba(110,231,183,0.35); color: #ecfdf5; font-size: 12.5px; font-weight: 700; padding: 6px 13px; border-radius: 999px; }
        .tsh-eco-cards { display: grid; gap: 14px; }
        .tsh-eco-mini { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.18); backdrop-filter: blur(8px); border-radius: 14px; padding: 18px 20px; }
        .tsh-eco-mini strong { display: block; font-size: 16px; color: #fff; margin-bottom: 4px; }
        .tsh-eco-mini span { font-size: 13.5px; color: #d1fae5; line-height: 1.5; }

        /* 7. FINAL CONVERSION BANNER */
        .tsh-final-cta {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%); border-radius: 24px;
            padding: 54px 40px; text-align: center; color: #fff;
        }
        .tsh-final-cta h2 { color: #fff; font-size: clamp(26px, 3.6vw, 40px); font-weight: 800; margin: 0 0 14px; }
        .tsh-final-cta p { color: #cbd5e1; font-size: 16px; max-width: 660px; margin: 0 auto 28px; line-height: 1.7; }

        /* Responsive Mobile Polish */
        @media (max-width: 960px) {
            .tsh-hero-grid, .tsh-finder, .tsh-eco-banner { grid-template-columns: 1fr; }
            .tsh-bento { grid-template-columns: repeat(2, 1fr); }
            .tsh-hero { min-height: auto; padding: 54px 0 64px; }
            .tsh-sec { padding: 58px 0; }
            .tsh-finder, .tsh-eco-banner { padding: 28px 22px; }
        }
        @media (max-width: 640px) {
            .tsh-bento { grid-template-columns: 1fr; }
            .tsh-hud-grid { grid-template-columns: 1fr 1fr; }
            .tsh-hud-val { font-size: 21px; }
            .tsh-cta-row { flex-direction: column; }
            .tsh-btn-glow, .tsh-btn-glass { width: 100%; justify-content: center; }
        }
    </style>
    <?php
}, 40);

// 2. Render Flagship Homepage on Page ID 6 (Supersedes old Elementor body cleanly)
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    if (!is_page(6) && !is_front_page()) return $content;

    $base = 'https://www.technoservicesengineering.com';
    $oems = [
        ['Grundfos', '/grundfos/'], ['Ion Exchange', '/ion-exchange/'], ['Aqua Machineries', '/aqua-machineries-pvt-ltd/'],
        ['SAM Turbo', '/sam-turbo-industry-pvt-ltd/'], ['Premium Transmission', '/premium/'],
        ['Marathon Electric', '/marathon-motors/'], ['Bharat Bijlee', '/bharat-bijlee/']
    ];
    $clients = [
        'Tata Steel', 'NTPC Limited', 'IndianOil (IOCL)', 'ITC Limited', 'Infosys', 'Wipro', 'Larsen & Toubro',
        'Oil India', 'Jindal Power', 'Dalmia Cement', 'Shapoorji Pallonji', 'Taj Bengal', 'The Westin',
        'Novotel', 'Hyatt Regency', 'Ambuja Realty', 'PS Group', 'Primarc', 'MES Panagarh'
    ];

    ob_start(); ?>
    <div class="tsh-root">
        <!-- 1. KINETIC HYDRAULIC CANVAS HERO -->
        <section class="tsh-hero">
            <canvas id="tshCanvas" aria-hidden="true"></canvas>
            <div class="tsh-hero-glow" aria-hidden="true"></div>
            <div class="tsh-container">
                <div class="tsh-hero-grid">
                    <div>
                        <div class="tsh-live-pill"><span class="tsh-live-dot"></span> Concept to Commissioning • Est. 2007</div>
                        <h1>Precision <span class="tsh-grad-txt">Pumping, Treatment &amp; Smart Automation</span> Built for Zero Downtime</h1>
                        <p class="tsh-hero-p">Multidisciplinary system integrator serving India's flagship Power, Mining, Oil &amp; Gas, Luxury Hospitality, IT, and Defence infrastructure—backed by 40+ years of collective engineering mastery.</p>
                        <div class="tsh-cta-row">
                            <a href="#tsh-finder" class="tsh-btn-glow">Launch 2-Step Solution Finder ↓</a>
                            <button type="button" class="tsh-btn-glass" onclick="tsOpenModal('Homepage Tailored Engineering Enquiry')">Request Engineering Proposal →</button>
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:18px;font-size:13px;color:#94a3b8;font-weight:600;">
                            <span>✓ Kolkata HQ &amp; Guwahati Branch</span>
                            <span>✓ 7 Tier-1 Global OEMs</span>
                            <span>✓ Concept to Commissioning &amp; O&amp;M</span>
                        </div>
                    </div>

                    <!-- Glassmorphic Telemetry HUD -->
                    <div class="tsh-hud">
                        <div class="tsh-hud-hdr">
                            <span>Verified Execution Telemetry</span>
                            <span style="color:#34d399;">● ACTIVE</span>
                        </div>
                        <div class="tsh-hud-grid">
                            <div class="tsh-hud-tile">
                                <div class="tsh-hud-val" data-tsh-count="40" data-tsh-suf="+">40+</div>
                                <div class="tsh-hud-lbl">Years Collective Engineering Expertise</div>
                            </div>
                            <div class="tsh-hud-tile">
                                <div class="tsh-hud-val" style="color:#34d399;" data-tsh-count="30.6" data-tsh-pre="₹" data-tsh-suf=" Cr">₹30.6 Cr</div>
                                <div class="tsh-hud-lbl">FY 2023–24 Revenue (2.45× 5-Yr Growth)</div>
                            </div>
                            <div class="tsh-hud-tile">
                                <div class="tsh-hud-val" style="color:#fbbf24;">650 HP</div>
                                <div class="tsh-hud-lbl">Tata Steel HT Submersible De-Watering</div>
                            </div>
                            <div class="tsh-hud-tile">
                                <div class="tsh-hud-val" style="color:#a78bfa;">1,200 KLD</div>
                                <div class="tsh-hud-lbl">MES Panagarh Defence STP</div>
                            </div>
                        </div>
                        <div class="tsh-hud-foot">
                            <span>Serving 6 States across East &amp; NE India</span>
                            <a href="<?php echo esc_url("$base/projects/"); ?>" style="color:#38bdf8;font-weight:700;text-decoration:none;">All 14 Projects →</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. DUAL-TRACK OEM & CLIENT MARQUEE -->
        <section class="tsh-marquee-band">
            <div class="tsh-mq-label">Authorized Partner to 7 Global OEMs &amp; Trusted by India's Core-Sector Leaders</div>
            <div class="tsh-mq-track" style="margin-bottom:12px;">
                <?php for ($r = 0; $r < 2; $r++): foreach ($oems as $o): ?>
                    <a href="<?php echo esc_url($base . $o[1]); ?>" class="tsh-mq-chip tsh-mq-oem">★ <?php echo esc_html($o[0]); ?></a>
                <?php endforeach; endfor; ?>
            </div>
            <div class="tsh-mq-track" style="animation-duration:44s;animation-direction:reverse;">
                <?php for ($r = 0; $r < 2; $r++): foreach ($clients as $c): ?>
                    <span class="tsh-mq-chip"><?php echo esc_html($c); ?></span>
                <?php endforeach; endfor; ?>
            </div>
        </section>

        <!-- 3. INTERACTIVE 2-STEP ENGINEERING SOLUTION FINDER -->
        <section class="tsh-sec" id="tsh-finder">
            <div class="tsh-container">
                <div class="tsh-kicker">Case-Specific Engineering Desk</div>
                <h2 class="tsh-h2">Tailored Solutions — Engineered Case-by-Case</h2>
                <p class="tsh-lead">No two industrial or commercial plants share identical hydraulic conditions. Select your sector and operational need below to explore our aligned OEM ecosystem and route your specific case directly to our engineering team.</p>

                <div class="tsh-finder">
                    <div>
                        <div class="tsh-step-lbl">Step 1 — Select Your Sector</div>
                        <div class="tsh-opt-grid" id="tshSectors">
                            <button type="button" class="tsh-opt active" data-sec="industrial">Power / Mining / Steel</button>
                            <button type="button" class="tsh-opt" data-sec="oilgas">Oil &amp; Gas / Refinery</button>
                            <button type="button" class="tsh-opt" data-sec="commercial">Real Estate / Hospitality / IT</button>
                            <button type="button" class="tsh-opt" data-sec="govt">Govt / Defence / Rural</button>
                        </div>

                        <div class="tsh-step-lbl">Step 2 — Select Your Requirement</div>
                        <div class="tsh-opt-grid" id="tshNeeds" style="margin-bottom:0;">
                            <button type="button" class="tsh-opt active" data-need="pumping">Pumping &amp; Intake</button>
                            <button type="button" class="tsh-opt" data-need="treatment">WTP / RO / STP</button>
                            <button type="button" class="tsh-opt" data-need="power">Motors, Gearboxes &amp; VFD</button>
                            <button type="button" class="tsh-opt" data-need="audit">Energy Audit / IE5 Retrofit</button>
                            <button type="button" class="tsh-opt" data-need="solar">Smart Solar Water</button>
                        </div>
                    </div>

                    <div class="tsh-result-card" id="tshFinderOut">
                        <div>
                            <span class="tsh-res-badge" id="tshFBadge">Aligned Engineering Scope</span>
                            <h3 id="tshFTitle">High-Head Mine De-Watering &amp; Ash Slurry Systems</h3>
                            <p id="tshFDesc">Pontoon-mounted HT submersibles and 27% high-chrome slurry skids engineered for abrasive, continuous 24×7 heavy-industry duty.</p>
                            <div class="tsh-res-meta">
                                <div><strong>Matched OEMs:</strong> <span id="tshFOem">Aqua Machineries • SAM Turbo</span></div>
                                <div><strong>Proven Reference:</strong> <span id="tshFRef">Tata Steel (650 HP) &amp; NTPC Barh</span></div>
                            </div>
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:10px;">
                            <a id="tshFLink" href="<?php echo esc_url("$base/industrial/"); ?>" class="tsh-btn-glow" style="padding:11px 18px;font-size:13.5px;">Explore Application Details →</a>
                            <button type="button" class="tsh-btn-glass" style="padding:11px 16px;font-size:13.5px;" onclick="tsOpenModal('Solution Finder RFQ: ' + document.getElementById('tshFTitle').textContent)">Submit Your Specific Case</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. INDUSTRIES WE SERVE (BENTO GRID — REPLACING BROKEN FLIP BOXES) -->
        <section class="tsh-sec" style="padding-top:16px;">
            <div class="tsh-container">
                <div class="tsh-kicker">Domain Mastery Across 6 Core Sectors</div>
                <h2 class="tsh-h2">Industries We Engineer &amp; Support</h2>
                <p class="tsh-lead">Every vertical is backed by dedicated hydraulic consultancy, authorized OEM hardware, and rapid field commissioning from our Kolkata HQ and Guwahati branch.</p>

                <div class="tsh-bento">
                    <article class="tsh-bento-card" style="--bc:#d97706;">
                        <div class="tsh-bento-ico">⚡</div>
                        <h3>Power (Thermal &amp; Hydel)</h3>
                        <ul>
                            <li>Design consultancy &amp; execution of river intake &amp; ash slurry pumping</li>
                            <li>Drop-in replacement of heavy-duty gearboxes, fluid couplings &amp; motors</li>
                            <li>Executed for NTPC Barh, NTPC Bongaigaon &amp; Jindal Power</li>
                        </ul>
                        <a href="<?php echo esc_url("$base/slurry/"); ?>" class="tsh-bento-lnk">Explore Power &amp; Slurry Solutions →</a>
                    </article>

                    <article class="tsh-bento-card" style="--bc:#0284c7;">
                        <div class="tsh-bento-ico">⛏️</div>
                        <h3>Mining (Coal &amp; Mineral)</h3>
                        <ul>
                            <li>Pontoon-mounted HT submersible mine de-watering with automation</li>
                            <li>Corrosion-resistant Duplex metallurgy &amp; retrofit HT motor supply</li>
                            <li>Breakthrough 650 HP HT de-watering execution for Tata Steel</li>
                        </ul>
                        <a href="<?php echo esc_url("$base/mine-de-watering/"); ?>" class="tsh-bento-lnk">Explore Mine De-Watering →</a>
                    </article>

                    <article class="tsh-bento-card" style="--bc:#b45309;">
                        <div class="tsh-bento-ico">🛢️</div>
                        <h3>Oil &amp; Gas</h3>
                        <ul>
                            <li>Barge-mounted river water intake &amp; refinery raw water stations</li>
                            <li>Flameproof (Ex d) motors &amp; drop-in gearbox/coupling replacements</li>
                            <li>485 HP barge-mounted intake executed for IndianOil (IOCL) Guwahati</li>
                        </ul>
                        <a href="<?php echo esc_url("$base/intake/"); ?>" class="tsh-bento-lnk">Explore Oil &amp; Gas Intake →</a>
                    </article>

                    <article class="tsh-bento-card" style="--bc:#475569;">
                        <div class="tsh-bento-ico">🏭</div>
                        <h3>Iron &amp; Steel</h3>
                        <ul>
                            <li>Design &amp; SITC of submersible pumps for iron mill-scale recovery</li>
                            <li>Retrofit supply of 3.3–11 kV HT motors &amp; process cooling drives</li>
                            <li>Built for high-abrasion, continuous 24×7 metallurgical plant duty</li>
                        </ul>
                        <a href="<?php echo esc_url("$base/industrial/"); ?>" class="tsh-bento-lnk">Explore Industrial Portfolio →</a>
                    </article>

                    <article class="tsh-bento-card" style="--bc:#0ea5e9;">
                        <div class="tsh-bento-ico">🏢</div>
                        <h3>Commercial Buildings &amp; IT</h3>
                        <ul>
                            <li>IE5 Hydro-pneumatic boosters, HVAC chilled-water &amp; fire pumping</li>
                            <li>Compact WTP, RO, STP &amp; non-intrusive pumping energy audits</li>
                            <li>Executed for ITC Sonar, Infosys, Hiland Greens &amp; Primarc</li>
                        </ul>
                        <a href="<?php echo esc_url("$base/infrastructure/"); ?>" class="tsh-bento-lnk">Explore Infrastructure Suite →</a>
                    </article>

                    <article class="tsh-bento-card" style="--bc:#0f766e;">
                        <div class="tsh-bento-ico">🏛️</div>
                        <h3>Govt. &amp; Defence Infrastructure</h3>
                        <ul>
                            <li>Concept-to-commissioning execution of STPs, WTPs &amp; indoor pumping stations</li>
                            <li>River water intake stations &amp; community solar water supply schemes</li>
                            <li>Executed for MES Panagarh (1,200 KLD STP) &amp; Govt. of West Bengal</li>
                        </ul>
                        <a href="<?php echo esc_url("$base/etp-stp/"); ?>" class="tsh-bento-lnk">Explore Treatment Plants →</a>
                    </article>
                </div>
            </div>
        </section>

        <!-- 5. INTERACTIVE LEGACY VS SMART PLANT COMPARISON -->
        <section class="tsh-comp-wrap">
            <div class="tsh-container">
                <div class="tsh-kicker" style="color:#38bdf8;">Field Diagnostics • Pumping Energy Audits</div>
                <h2 class="tsh-h2" style="color:#fff;">Before vs. After: Pumping Energy Audit &amp; Optimization</h2>
                <p class="tsh-lead" style="color:#cbd5e1;">We conduct on-site pumping energy audits to measure actual flow, head, and power waste—then engineer targeted retrofits. Toggle below to compare an unaudited system against a post-audit optimized plant.</p>

                <div class="tsh-toggle-bar" role="tablist">
                    <button type="button" class="tsh-tbtn active-eco" id="tshBtnSmart" onclick="tshSetComp('smart')">⚡ Post-Audit Optimized System</button>
                    <button type="button" class="tsh-tbtn" id="tshBtnLegacy" onclick="tshSetComp('legacy')">Before Audit (Unaudited System)</button>
                </div>

                <div class="tsh-comp-grid" id="tshCompCards">
                    <div class="tsh-comp-card"><div style="font-size:12.5px;color:#94a3b8;font-weight:700;text-transform:uppercase;">Measured Power Draw</div><div class="tsh-comp-val" id="tshC1" style="color:#34d399;">-20% to 35%</div><div style="font-size:14px;color:#cbd5e1;" id="tshD1">Audit-verified impeller trimming, hydraulic matching &amp; VFD/IE5 upgrades cut kWh waste.</div></div>
                    <div class="tsh-comp-card"><div style="font-size:12.5px;color:#94a3b8;font-weight:700;text-transform:uppercase;">Hydraulic Duty Match</div><div class="tsh-comp-val" id="tshC2" style="color:#38bdf8;">Peak BEP</div><div style="font-size:14px;color:#cbd5e1;" id="tshD2">Pumps operate near Best Efficiency Point without throttled discharge valves.</div></div>
                    <div class="tsh-comp-card"><div style="font-size:12.5px;color:#94a3b8;font-weight:700;text-transform:uppercase;">Equipment Reliability</div><div class="tsh-comp-val" id="tshC3" style="color:#a78bfa;">Low Vibration</div><div style="font-size:14px;color:#cbd5e1;" id="tshD3">Eliminating cavitation and overload extends seal, bearing, and motor service life.</div></div>
                    <div class="tsh-comp-card"><div style="font-size:12.5px;color:#94a3b8;font-weight:700;text-transform:uppercase;">Audit-Backed Payback</div><div class="tsh-comp-val" id="tshC4" style="color:#fbbf24;">12–18 Mo</div><div style="font-size:14px;color:#cbd5e1;" id="tshD4">Pre- and post-retrofit ultrasonic flow &amp; power logs validate actual ROI.</div></div>
                </div>

                <div style="margin-top:30px;display:flex;flex-wrap:wrap;gap:12px;">
                    <a href="<?php echo esc_url("$base/energy-audits/"); ?>" class="tsh-btn-glow">Book a Non-Intrusive Energy Audit →</a>
                    <a href="<?php echo esc_url("$base/about-us/"); ?>" class="tsh-btn-glass">View 2007–2024 Growth &amp; Milestones</a>
                </div>
            </div>
        </section>

        <!-- 6. SMART WATER & SUSTAINABILITY SPOTLIGHT -->
        <section class="tsh-sec">
            <div class="tsh-container">
                <div class="tsh-eco-banner">
                    <div>
                        <div class="tsh-kicker" style="color:#6ee7b7;">Future-Ready Division • Zero-Emission Water</div>
                        <h2 class="tsh-h2" style="color:#fff;">Smart Solar Water &amp; Carbon Credit Ecosystem</h2>
                        <p style="color:#d1fae5;font-size:16px;line-height:1.7;margin:0 0 22px;">Guided by the 5 R's of Sustainability (Respect, Reduce, Reuse, Recycle, Replenish), our renewable manufacturing facility engineers decentralized solar water systems for green buildings, defence, and communities.</p>
                        <div class="tsh-eco-pills">
                            <span class="tsh-eco-pill">Solar PV Pumping</span>
                            <span class="tsh-eco-pill">Rainwater Harvesting</span>
                            <span class="tsh-eco-pill">Carbon Credit Ready</span>
                            <span class="tsh-eco-pill">Green Building ESG</span>
                        </div>
                        <a href="<?php echo esc_url("$base/renewable-energy-products/"); ?>" class="tsh-btn-glass" style="background:#fff;color:#064e3b !important;font-weight:800;">Explore Smart Water &amp; Solar Division →</a>
                    </div>
                    <div class="tsh-eco-cards">
                        <div class="tsh-eco-mini">
                            <strong>🇮🇳 India's 1st Seasonal TDS-Controlled Solar System</strong>
                            <span>Commissioned at Ambassa, Tripura for automated, mineral-balanced solar potable water year-round.</span>
                        </div>
                        <div class="tsh-eco-mini">
                            <strong>☀️ Community Solar Water Scheme — Paruldanga, Bolpur</strong>
                            <span>DST / NBIRT supported rainwater harvesting + solar PV pumping &amp; filtration station.</span>
                        </div>
                        <div class="tsh-eco-mini">
                            <strong>🚀 R&amp;D: Portable Solar Water Purifier</strong>
                            <span>Reusable, biodegradable modular filters built for defence personnel, disaster relief, and eco-tourism.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TS_BRAND_GROWTH_SLOT -->
        <!-- 7. FINAL HIGH-CONVERSION CTA -->
        <section class="tsh-sec" style="padding-top:0;">
            <div class="tsh-container">
                <div class="tsh-final-cta">
                    <h2>Ready to Engineer a Higher-Efficiency Plant?</h2>
                    <p>Whether you need a 650 HP industrial de-watering station, a 1,200 KLD STP, an IE5 hotel booster upgrade, or an on-site pumping energy audit—our engineering desk responds directly.</p>
                    <div style="display:flex;flex-wrap:wrap;gap:14px;justify-content:center;">
                        <button type="button" class="tsh-btn-glow" onclick="tsOpenModal('Direct Engineering Consultation')">Start a Project Enquiry →</button>
                        <a href="tel:+919831690211" class="tsh-btn-glass">📞 Call +91 98316 90211</a>
                        <a href="<?php echo esc_url("$base/contact-us/"); ?>" class="tsh-btn-glass">📍 Kolkata HQ &amp; Guwahati Office</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
}, 105);

// 3. Interactive Canvas, Solution Finder Matrix & Toggle JS
add_action('wp_footer', function () {
    if (!is_page(6) && !is_front_page()) return;
    $base = 'https://www.technoservicesengineering.com';
    ?>
    <script>
    // 1. Lightweight GPU-Friendly Hydraulic Particle Network Canvas
    (function(){
        var c = document.getElementById('tshCanvas');
        if (!c) return;
        var ctx = c.getContext('2d'), w, h, pts = [], mouse = {x: -999, y: -999};
        var count = window.innerWidth < 768 ? 26 : 56;
        function resize(){ w = c.width = c.offsetWidth; h = c.height = c.offsetHeight; }
        resize();
        window.addEventListener('resize', resize);
        c.parentElement.addEventListener('mousemove', function(e){
            var r = c.getBoundingClientRect();
            mouse.x = e.clientX - r.left; mouse.y = e.clientY - r.top;
        });
        c.parentElement.addEventListener('mouseleave', function(){ mouse.x = -999; mouse.y = -999; });
        for (var i = 0; i < count; i++) {
            pts.push({ x: Math.random()*w, y: Math.random()*h, vx: (Math.random()-0.5)*0.55, vy: (Math.random()-0.5)*0.55, r: Math.random()*2 + 1.2 });
        }
        function draw(){
            ctx.clearRect(0, 0, w, h);
            for (var i = 0; i < pts.length; i++) {
                var p = pts[i];
                p.x += p.vx; p.y += p.vy;
                if (p.x < 0 || p.x > w) p.vx *= -1;
                if (p.y < 0 || p.y > h) p.vy *= -1;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI*2);
                ctx.fillStyle = 'rgba(56, 189, 248, 0.55)';
                ctx.fill();
                for (var j = i + 1; j < pts.length; j++) {
                    var q = pts[j], dx = p.x - q.x, dy = p.y - q.y, d = dx*dx + dy*dy;
                    if (d < 16500) {
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y); ctx.lineTo(q.x, q.y);
                        ctx.strokeStyle = 'rgba(56, 189, 248, ' + (0.16 * (1 - d/16500)) + ')';
                        ctx.lineWidth = 1;
                        ctx.stroke();
                    }
                }
                var mdx = p.x - mouse.x, mdy = p.y - mouse.y, md = mdx*mdx + mdy*mdy;
                if (md < 24000) {
                    ctx.beginPath();
                    ctx.moveTo(p.x, p.y); ctx.lineTo(mouse.x, mouse.y);
                    ctx.strokeStyle = 'rgba(52, 211, 153, 0.35)';
                    ctx.lineWidth = 1.2;
                    ctx.stroke();
                }
            }
            requestAnimationFrame(draw);
        }
        draw();
    })();

    // 2. Interactive 2-Step Solution Finder Logic
    (function(){
        var sec = 'industrial', need = 'pumping';
        var base = '<?php echo esc_js($base); ?>';
        var map = {
            pumping_industrial: ['High-Head Mine De-Watering & Ash Slurry Systems', 'Pontoon-mounted HT submersibles and 27% high-chrome slurry skids engineered for abrasive, continuous 24×7 heavy-industry duty.', 'Aqua Machineries • SAM Turbo', 'Tata Steel (650 HP) & NTPC Barh', base + '/mine-de-watering/'],
            pumping_oilgas: ['Barge-Mounted River Water Intake Stations', 'Heavy-duty silt-tolerant intake pumps engineered to handle monsoon level swings and continuous refinery raw-water demand.', 'SAM Turbo • Aqua Machineries', 'IndianOil (IOCL) Guwahati (485 HP)', base + '/intake/'],
            pumping_commercial: ['IE5 Smart Hydro-Pneumatic & HVAC Pumping', 'Constant-pressure VFD booster skids and chilled-water pumps slashing building electrical OPEX by up to 38%.', 'Grundfos', 'ITC Sonar, Infosys New Town & Primarc', base + '/hydropneumatic-systems/'],
            pumping_govt: ['Engineered River Intake & Dead-Water Salvage', 'High-reliability municipal, defence, and power intake pumping stations engineered from concept to commissioning.', 'Aqua Machineries • Grundfos', 'NTPC Bongaigaon & Govt. of WB', base + '/intake/'],
            treatment: ['Customized WTP, High-Recovery RO & 1,200+ KLD STP', 'Closed-loop potable water and zero-odor biological wastewater plants meeting IS 10500 and CPCB/NGT norms.', 'Ion Exchange • Grundfos', 'MES Panagarh (1,200 KLD) & Hiland Greens (40 m³/hr)', base + '/treatment/'],
            power: ['HT/LT Motors, Gearboxes, Fluid Couplings & SCADA', 'Drop-in industrial drive trains (3.3–11 kV HT motors, helical gearboxes, shock-absorbing couplings) and PLC/VFD panels.', 'Bharat Bijlee • WEG / Marathon • Premium', 'NTPC Barh & Core-Sector Plants', base + '/power-transmission/'],
            audit: ['Non-Intrusive Ultrasonic Pumping Energy Audits', 'Clamp-on flow & 3-phase power diagnostics pinpointing 20%–40% electrical waste with a 12–18 month IE5 retrofit payback.', 'Grundfos • Bharat Bijlee', 'Hospitality, IT & Industrial Retrofits', base + '/energy-audits/'],
            solar: ['Solar-Powered Smart Water & Carbon Credit Systems', 'Decentralized solar PV pumping, seasonal TDS control, and rainwater harvesting built for green buildings and communities.', 'Techno Services Renewable', 'Ambassa (Tripura) & Paruldanga (Bolpur)', base + '/renewable-energy-products/']
        };
        function updateFinder(){
            var key = (need === 'pumping') ? ('pumping_' + sec) : need;
            var d = map[key] || map.pumping_industrial;
            document.getElementById('tshFTitle').textContent = d[0];
            document.getElementById('tshFDesc').textContent = d[1];
            document.getElementById('tshFOem').textContent = d[2];
            document.getElementById('tshFRef').textContent = d[3];
            document.getElementById('tshFLink').href = d[4];
        }
        document.querySelectorAll('#tshSectors .tsh-opt').forEach(function(b){
            b.addEventListener('click', function(){
                document.querySelectorAll('#tshSectors .tsh-opt').forEach(function(x){ x.classList.remove('active'); });
                b.classList.add('active'); sec = b.dataset.sec; updateFinder();
            });
        });
        document.querySelectorAll('#tshNeeds .tsh-opt').forEach(function(b){
            b.addEventListener('click', function(){
                document.querySelectorAll('#tshNeeds .tsh-opt').forEach(function(x){ x.classList.remove('active'); });
                b.classList.add('active'); need = b.dataset.need; updateFinder();
            });
        });
    })();

    // 3. Legacy vs Smart Plant Switcher
    function tshSetComp(mode){
        var bs = document.getElementById('tshBtnSmart'), bl = document.getElementById('tshBtnLegacy');
        if (mode === 'smart') {
            bs.className = 'tsh-tbtn active-eco'; bl.className = 'tsh-tbtn';
            document.getElementById('tshC1').textContent = '-20% to 35%'; document.getElementById('tshC1').style.color = '#34d399';
            document.getElementById('tshD1').textContent = 'Audit-verified impeller trimming, hydraulic matching & VFD/IE5 upgrades cut kWh waste.';
            document.getElementById('tshC2').textContent = 'Peak BEP'; document.getElementById('tshC2').style.color = '#38bdf8';
            document.getElementById('tshD2').textContent = 'Pumps operate near Best Efficiency Point without throttled discharge valves.';
            document.getElementById('tshC3').textContent = 'Low Vibration'; document.getElementById('tshC3').style.color = '#a78bfa';
            document.getElementById('tshD3').textContent = 'Eliminating cavitation and overload extends seal, bearing, and motor service life.';
            document.getElementById('tshC4').textContent = '12–18 Mo'; document.getElementById('tshC4').style.color = '#fbbf24';
            document.getElementById('tshD4').textContent = 'Pre- and post-retrofit ultrasonic flow & power logs validate actual ROI.';
        } else {
            bl.className = 'tsh-tbtn active'; bs.className = 'tsh-tbtn';
            document.getElementById('tshC1').textContent = 'Hidden Waste'; document.getElementById('tshC1').style.color = '#f87171';
            document.getElementById('tshD1').textContent = 'Oversized pumps and throttled valves burn excess kWh every operating hour.';
            document.getElementById('tshC2').textContent = 'Off-Curve'; document.getElementById('tshC2').style.color = '#fb923c';
            document.getElementById('tshD2').textContent = 'Operating far from Best Efficiency Point causes cavitation and pressure swings.';
            document.getElementById('tshC3').textContent = 'High Wear'; document.getElementById('tshC3').style.color = '#94a3b8';
            document.getElementById('tshD3').textContent = 'Frequent mechanical seal failures, bearing wear, and unplanned downtime.';
            document.getElementById('tshC4').textContent = 'Unmeasured'; document.getElementById('tshC4').style.color = '#f87171';
            document.getElementById('tshD4').textContent = 'Compounding power bills with no baseline diagnostics to guide upgrades.';
        }
    }
    </script>
    <?php
}, 45);

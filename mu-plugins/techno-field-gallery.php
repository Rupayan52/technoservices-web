<?php
/**
 * Plugin Name: Techno Services Field-Commissioned Visual Proof & Lightbox Suite
 * Description: Seamlessly integrates verified, WebP-optimized Solar Water (SWTP), RO, Auto-Backwash IRF, Chiller, and DST/Visva-Bharati field photography across /, /renewable-energy-products/, /projects/, /ro/, /wtp/, and /treatment/ with Fluid UI v2.4 cards and an accessible inspection lightbox.
 */

if (!defined('ABSPATH')) exit;

function tsfg_catalog() {
    return [
        'paruldanga-p2' => ['file'=>'paruldanga-phase2-uf-irf.webp','w'=>1200,'h'=>900,'badge'=>'DST Govt. of India • 2024','title'=>'Paruldanga Phase II — 650 LPD Solar UF + 200 LPH Auto-Backwash IRF','loc'=>'Bolpur, Birbhum (WB)','spec'=>'650 LPD UF + UV • 200 LPH Auto-Backwash IRF • Supervised by Visva-Bharati & NBIRT','cat'=>'community'],
        'paruldanga-training-main' => ['file'=>'paruldanga-dst-handover-training.webp','w'=>1200,'h'=>900,'badge'=>'Community Handover • May 2024','title'=>'DST / Visva-Bharati Community Water Handover & Operator Training','loc'=>'Paruldanga, Birbhum (WB)','spec'=>'Village operator training & commissioning under DST / Visva-Bharati / NBIRT','cat'=>'community'],
        'paruldanga-training-1' => ['file'=>'paruldanga-training-field-session.webp','w'=>1200,'h'=>900,'badge'=>'Field Commissioning • May 2024','title'=>'On-Site Village Water Operator Training Session','loc'=>'Paruldanga, Bolpur (WB)','spec'=>'Live operation & maintenance walkthrough for decentralized solar potable water','cat'=>'community'],
        'paruldanga-p1' => ['file'=>'paruldanga-phase1-rwh-uf.webp','w'=>720,'h'=>1280,'badge'=>'DST Phase I • Rainwater + UF','title'=>'Paruldanga Phase I — 100 LPH UF + MMF with Rainwater Harvesting','loc'=>'Paruldanga, Bolpur (WB)','spec'=>'100 LPH Ultrafiltration + Multi-Media Filter integrated with rooftop rainwater recharge','cat'=>'community'],
        'solar-ro-1000' => ['file'=>'solar-ro-1000-lpd-skid.webp','w'=>1200,'h'=>900,'badge'=>'Water Autonomy • 24VDC','title'=>'1,000 LPD (120 LPH) Dawn-to-Dusk Solar RO Skid','loc'=>'Eastern & NE India Deployments','spec'=>'Battery-free 24VDC solar RO architecture engineered for zero-grid potable water','cat'=>'ro'],
        'inside-1250-swtp' => ['file'=>'inside-1250-lpd-swtp-manifold.webp','w'=>1200,'h'=>1600,'badge'=>'Engineering Cutaway','title'=>'Inside a 1,250 LPD Solar Water Treatment Plant (SWTP)','loc'=>'Maheshtala Works Assembly','spec'=>'Pre-filtration vessels, cartridge housings, pressure manifold & 24VDC hydraulic train','cat'=>'irf'],
        'ro-150-lph' => ['file'=>'ps-group-150-lph-solar-ro.webp','w'=>1200,'h'=>1600,'badge'=>'Commercial Site • 2024','title'=>'150 LPH Solar RO System + 1,000 Ltr Permeate Tank','loc'=>'Rajarhat, Kolkata (P S Group)','spec'=>'Dawn-to-Dusk solar borewell purification delivering safe drinking water for site teams','cat'=>'ro'],
        'the-volt' => ['file'=>'the-volt-cabinet-ro-chiller.webp','w'=>576,'h'=>1280,'badge'=>'600+ ppm → 25 ppm TDS','title'=>'Plug-and-Play 50 LPH Cabinet RO + Water Chiller Retrofit','loc'=>'The Volt, Kolkata (2024)','spec'=>'Enclosed institutional RO + chiller cutting 600+ ppm raw TDS down to 25 ppm permeate','cat'=>'ro'],
        'chiller-swtp' => ['file'=>'canteen-swtp-chiller-unit.webp','w'=>1200,'h'=>540,'badge'=>'Canteen & Institutional','title'=>'50–100 LPH Canteen RO Coupled with Drinking Water Chiller','loc'=>'Kolkata Commercial Installation','spec'=>'Compact footprint retrofit for offices, schools, hospitals & industrial canteens','cat'=>'ro'],
        'small-wtp-chiller' => ['file'=>'compact-wtp-chiller-skid.webp','w'=>1200,'h'=>540,'badge'=>'Plug & Play Skid','title'=>'Compact Packaged WTP Integrated with Chiller','loc'=>'Institutional Utility Retrofit','spec'=>'Pre-plumbed skid with automated level interlock for chilled potable water supply','cat'=>'ro'],
        'floaty-chiller' => ['file'=>'chiller-float-level-assembly.webp','w'=>1200,'h'=>900,'badge'=>'Automated Controls','title'=>'Permeate Tank Float-Valve Level Control Assembly','loc'=>'Canteen RO + Chiller Systems','spec'=>'Automatic dry-run protection and overflow cutoff inside integrated chiller reservoirs','cat'=>'ro'],
        'irf-200-auto' => ['file'=>'auto-backwash-irf-200lph.webp','w'=>1200,'h'=>1600,'badge'=>'Fe > 1.5 ppm → < 0.5 ppm','title'=>'200 LPH Auto-Backwash Iron Removal Filter (IRF)','loc'=>'Bengal & Assam High-Iron Zones','spec'=>'Self-cleaning multiport auto-backwash media vessel removing groundwater iron & turbidity','cat'=>'irf'],
        'irf-auto-2' => ['file'=>'auto-backwash-irf-vessel.webp','w'=>1200,'h'=>2134,'badge'=>'Zero-Manual Backwash','title'=>'Automated Backwash IRF & Pre-Treatment Vessel','loc'=>'High-Iron Groundwater Treatment','spec'=>'Scheduled backwash & rinse cycles extending downstream UF and RO membrane life','cat'=>'irf'],
        'irf-uf-skid' => ['file'=>'coupled-irf-uf-filtration-skid.webp','w'=>907,'h'=>576,'badge'=>'Dual-Stage Treatment','title'=>'Coupled Iron Removal Filter (IRF) + Ultrafiltration (UF) Skid','loc'=>'Rural & Institutional Schemes','spec'=>'Retains natural minerals while eliminating iron, suspended solids & microbial turbidity','cat'=>'irf'],
        'solar-uf-500' => ['file'=>'solar-uf-250-500-lph.webp','w'=>1040,'h'=>780,'badge'=>'Off-Grid Hilly Terrain','title'=>'250–500 LPH Solar-Powered Ultrafiltration (UF) System','loc'=>'Tripura & NE India (NBIRT)','spec'=>'Low-pressure hollow-fiber UF membrane skid engineered for hilly off-grid pipelines','cat'=>'irf'],
        'spv-array' => ['file'=>'solar-pv-water-autonomy-array.webp','w'=>1200,'h'=>534,'badge'=>'Zero-Emission Power','title'=>'Dedicated Solar PV Array for 24VDC Water Autonomy','loc'=>'Eastern & NE India Sites','spec'=>'Direct solar-to-storage architecture eliminating recurring battery bank replacement costs','cat'=>'community'],
        'emp-accountability-team' => ['file'=>'emp-accountability-team-group.webp','w'=>1280,'h'=>960,'badge'=>'Employee Engagement • Dec 2026','title'=>'Accountability Training — Full Team Cohort','loc'=>'Kolkata','spec'=>'Cross-functional engineering, sales, and operations leads after completing the internal Accountability workshop','cat'=>'engagement'],
        'emp-accountability-session' => ['file'=>'emp-accountability-workshop-session.webp','w'=>1400,'h'=>1050,'badge'=>'Employee Engagement • Workshop','title'=>'Role Clarity & Prioritization Briefing','loc'=>'Kolkata Training Session','spec'=>'Interactive discussion on translating ownership frameworks into consistent Concept to Commissioning execution','cat'=>'engagement'],
        'emp-accountability-activity' => ['file'=>'emp-accountability-hands-on-activity.webp','w'=>1400,'h'=>1050,'badge'=>'Employee Engagement • Team Exercise','title'=>'Hands-On Workflow & Ownership Simulation','loc'=>'Kolkata Training Session','spec'=>'Collaborative table exercise mapping handoffs, bottlenecks, and shared team deliverables','cat'=>'engagement'],
        'emp-accountability-raci' => ['file'=>'emp-accountability-raci-framework.webp','w'=>1400,'h'=>1050,'badge'=>'Framework • RACI Matrix','title'=>'RACI Framework — Responsible, Accountable, Consulted, Informed','loc'=>'Internal Capability Program','spec'=>'Structured role-alignment model adopted across project delivery, client support, and workshop operations','cat'=>'engagement']
    ];
}

function tsfg_render_card($key, $extra_class = '') {
    $cat = tsfg_catalog();
    if (empty($cat[$key])) return '';
    $it = $cat[$key];
    $url = home_url('/wp-content/uploads/ts-field-gallery/' . $it['file']);
    ob_start(); ?>
    <article class="tsfg-card ts-fluent-surface <?php echo esc_attr($extra_class); ?>" data-tsfg-cat="<?php echo esc_attr($it['cat']); ?>" tabindex="0" role="button" aria-label="Inspect <?php echo esc_attr($it['title']); ?>"
        data-tsfg-src="<?php echo esc_url($url); ?>"
        data-tsfg-title="<?php echo esc_attr($it['title']); ?>"
        data-tsfg-loc="<?php echo esc_attr($it['loc']); ?>"
        data-tsfg-spec="<?php echo esc_attr($it['spec']); ?>"
        data-tsfg-badge="<?php echo esc_attr($it['badge']); ?>">
        <div class="tsfg-media">
            <img src="<?php echo esc_url($url); ?>" alt="<?php echo esc_attr($it['title'] . ' — ' . $it['loc']); ?>" width="<?php echo (int)$it['w']; ?>" height="<?php echo (int)$it['h']; ?>" loading="lazy" decoding="async" />
            <span class="tsfg-badge"><?php echo esc_html($it['badge']); ?></span>
            <span class="tsfg-zoom-hint" aria-hidden="true">Zoom &#8599;</span>
        </div>
        <div class="tsfg-body">
            <div class="tsfg-loc"><?php echo esc_html($it['loc']); ?></div>
            <h3 class="tsfg-title"><?php echo esc_html($it['title']); ?></h3>
            <p class="tsfg-spec"><?php echo esc_html($it['spec']); ?></p>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

function tsfg_is_target_page() {
    return is_front_page() || is_page([6, 1925, 1659, 1919, 1921, 1897, 2167, 2682]) || is_page(['renewable-energy-products', 'projects', 'wtp', 'ro', 'treatment', 'careers', 'career', 'gallery']);
}

add_action('wp_head', function () {
    if (is_admin() || !tsfg_is_target_page()) return;
    ?>
    <style id="ts-field-gallery-css">
        .tsfg-outer {
            width: 100% !important;
            max-width: 1220px !important;
            margin: 8px auto 60px !important;
            padding: 0 20px !important;
            box-sizing: border-box !important;
            grid-column: 1 / -1 !important;
            clear: both !important;
        }
        .tsfg-outer *, .tsfg-sec * { box-sizing: border-box; }
        .tsfg-sec { margin: 44px 0 48px !important; width: 100% !important; }
        .tsfg-outer > .tsfg-sec { margin: 0 !important; }
        .tsfg-home-wrap { margin-top: 26px !important; width: 100% !important; }

        .tsfg-hdr { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 14px; margin-bottom: 22px; }
        .tsfg-kicker { text-transform: uppercase !important; letter-spacing: 0.14em !important; font-size: 11.5px !important; font-weight: 700 !important; color: #31607D !important; margin: 0 0 6px !important; line-height: 1.3 !important; }
        .tsfg-kicker-eco { color: #356B65 !important; }
        .tsfg-sec h2.tsfg-heading, .tsfg-heading {
            font-family: var(--ts-font-display, 'Plus Jakarta Sans', sans-serif) !important;
            font-size: clamp(22px, 2.5vw, 30px) !important;
            font-weight: 800 !important;
            letter-spacing: -0.025em !important;
            color: #1B2228 !important;
            margin: 0 0 6px !important;
            line-height: 1.18 !important;
        }
        .tsfg-sec p.tsfg-sub, .tsfg-sub {
            margin: 0 !important; font-size: 14.5px !important; font-weight: 400 !important;
            color: #515355 !important; max-width: 680px !important; line-height: 1.6 !important;
        }

        .tsfg-filters { display: flex; flex-wrap: wrap; gap: 8px; }
        .tsfg-pill {
            background: #F3EFE8 !important; color: #3A3F44 !important;
            border: 1px solid rgba(30, 38, 45,0.10) !important; border-radius: 999px !important;
            padding: 7.5px 15px !important; font-size: 12.75px !important; font-weight: 600 !important;
            line-height: 1.2 !important; cursor: pointer;
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1) !important;
        }
        .tsfg-pill:hover { border-color: rgba(49, 96, 125,0.38) !important; color: #31607D !important; }
        .tsfg-pill.active { background: #1B2228 !important; color: #ffffff !important; border-color: #1B2228 !important; }

        .tsfg-grid-3 { display: grid !important; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)) !important; gap: 20px !important; width: 100% !important; }
        .tsfg-grid-4 { display: grid !important; grid-template-columns: repeat(auto-fit, minmax(min(100%, 255px), 1fr)) !important; gap: 18px !important; width: 100% !important; }
        .tsfg-grid-2 { display: grid !important; grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr)) !important; gap: 18px !important; width: 100% !important; }

        .tsfg-card {
            background: #ffffff !important;
            border: 1px solid rgba(30, 38, 45, 0.08) !important;
            border-radius: 16px !important;
            overflow: hidden !important;
            display: flex !important;
            flex-direction: column !important;
            cursor: pointer;
            min-width: 0 !important;
            box-shadow: 0 1px 2px rgba(30, 38, 45,0.04), 0 6px 18px -6px rgba(30, 38, 45,0.07) !important;
            transition: transform 0.36s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.36s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.28s ease !important;
        }
        .tsfg-card:hover {
            transform: translateY(-3px) !important;
            border-color: rgba(49, 96, 125, 0.32) !important;
            box-shadow: 0 4px 12px rgba(30, 38, 45,0.06), 0 22px 44px -14px rgba(30, 38, 45,0.16) !important;
        }
        .tsfg-card.tsfg-hidden { display: none !important; }

        .tsfg-media { position: relative; aspect-ratio: 4 / 3; overflow: hidden; background: #1E262D; width: 100%; }
        .tsfg-media img {
            width: 100% !important; height: 100% !important; object-fit: cover !important;
            object-position: center 38% !important; display: block !important; margin: 0 !important;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1) !important;
        }
        .tsfg-card:hover .tsfg-media img { transform: scale(1.045); }

        .tsfg-badge {
            position: absolute; top: 10px; left: 10px; z-index: 2;
            max-width: calc(100% - 20px); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            background: rgba(27, 34, 40, 0.80); color: #F4EFE6;
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
            font-size: 10.75px !important; font-weight: 700 !important; letter-spacing: 0.02em;
            line-height: 1.25 !important; padding: 4.5px 10px; border-radius: 999px;
        }
        .tsfg-zoom-hint {
            position: absolute; right: 10px; bottom: 10px; z-index: 2;
            background: rgba(255, 255, 255, 0.92); color: #1B2228;
            backdrop-filter: blur(8px);
            font-size: 11px !important; font-weight: 700 !important; line-height: 1.2 !important;
            padding: 4.5px 10px; border-radius: 999px;
            opacity: 0; transform: translateY(4px);
            transition: opacity 0.25s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .tsfg-card:hover .tsfg-zoom-hint { opacity: 1; transform: translateY(0); }

        .tsfg-body { padding: 16px 18px 18px !important; display: flex; flex-direction: column; gap: 6px; flex: 1; position: relative; z-index: 2; }
        .tsfg-loc {
            font-size: 11px !important; font-weight: 700 !important; text-transform: uppercase !important;
            letter-spacing: 0.08em !important; color: #31607D !important; line-height: 1.35 !important; margin: 0 !important;
        }
        .tsfg-body h3.tsfg-title, .tsfg-title {
            font-family: var(--ts-font-display, 'Plus Jakarta Sans', sans-serif) !important;
            font-size: 15.75px !important; font-weight: 700 !important; color: #1B2228 !important;
            margin: 0 !important; line-height: 1.34 !important; letter-spacing: -0.018em !important;
            word-break: normal !important; overflow-wrap: break-word !important;
        }
        .tsfg-body p.tsfg-spec, .tsfg-spec {
            font-family: var(--ts-font-body, 'Inter', sans-serif) !important;
            font-size: 13px !important; font-weight: 400 !important; color: #515355 !important;
            margin: 2px 0 0 !important; line-height: 1.55 !important;
        }

        .tsfg-matrix {
            display: grid !important; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)) !important;
            gap: 14px !important; margin: 22px 0 32px !important;
        }
        .tsfg-metric {
            background: #ffffff; border: 1px solid rgba(30, 38, 45,0.08); border-top: 3px solid #356B65;
            border-radius: 14px; padding: 16px 18px; box-shadow: 0 2px 10px rgba(30, 38, 45,0.04);
        }
        .tsfg-metric strong { display: block; font-family: var(--ts-font-display, 'Plus Jakarta Sans', sans-serif) !important; font-size: 20px !important; font-weight: 800 !important; color: #1B2228 !important; font-variant-numeric: tabular-nums; margin-bottom: 4px; line-height: 1.2 !important; }
        .tsfg-metric span { font-size: 12.75px !important; color: #515355 !important; line-height: 1.48 !important; display: block; }

        /* Glassmorphic Engineering Lightbox */
        #tsfgLightbox {
            position: fixed; inset: 0; z-index: 1000000;
            background: rgba(9, 14, 26, 0.84);
            backdrop-filter: blur(14px) saturate(140%); -webkit-backdrop-filter: blur(14px) saturate(140%);
            display: none; align-items: center; justify-content: center; padding: 20px;
        }
        #tsfgLightbox.open { display: flex; animation: tsfgFade 0.22s cubic-bezier(0.22, 1, 0.36, 1) both; }
        @keyframes tsfgFade { from { opacity: 0; } to { opacity: 1; } }
        .tsfg-lb-box {
            max-width: 980px; width: 100%; max-height: 92vh;
            background: #1E262D; border: 1px solid rgba(255,255,255,0.14);
            border-radius: 20px; overflow: hidden; display: flex; flex-direction: column;
            box-shadow: 0 30px 80px rgba(0,0,0,0.55);
            animation: tsfgPop 0.28s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @keyframes tsfgPop { from { opacity: 0; transform: scale(0.96) translateY(10px); } to { opacity: 1; transform: scale(1) translateY(0); } }
        .tsfg-lb-stage {
            position: relative; background: #020617; display: flex; align-items: center; justify-content: center;
            max-height: 68vh; min-height: 260px; overflow: hidden;
        }
        .tsfg-lb-stage img { max-width: 100%; max-height: 68vh; width: auto; height: auto; object-fit: contain; display: block; }
        .tsfg-lb-close, .tsfg-lb-nav {
            position: absolute; background: rgba(30, 38, 45, 0.80); color: #fff;
            border: 1px solid rgba(255,255,255,0.22); border-radius: 999px;
            width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 18px; backdrop-filter: blur(8px);
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .tsfg-lb-close:hover, .tsfg-lb-nav:hover { background: #31607D; transform: scale(1.06); }
        .tsfg-lb-close { top: 14px; right: 14px; }
        .tsfg-lb-prev { left: 14px; top: 50%; transform: translateY(-50%); }
        .tsfg-lb-next { right: 14px; top: 50%; transform: translateY(-50%); }
        .tsfg-lb-prev:hover { transform: translateY(-50%) scale(1.06); }
        .tsfg-lb-next:hover { transform: translateY(-50%) scale(1.06); }
        .tsfg-lb-meta { padding: 18px 22px; color: #FAF8F4; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
        .tsfg-lb-meta h4 { margin: 4px 0 4px !important; font-family: var(--ts-font-display, 'Plus Jakarta Sans', sans-serif) !important; font-size: 17px !important; font-weight: 700 !important; color: #fff !important; }
        .tsfg-lb-meta p { margin: 0 !important; font-size: 13.5px !important; color: #D2C9BC !important; line-height: 1.5 !important; }
        .tsfg-lb-tag { display: inline-block; font-size: 11px; font-weight: 700; color: #7EA4BC; text-transform: uppercase; letter-spacing: 0.1em; }
        .tsfg-lb-cta {
            background: #31607D; color: #fff !important; text-decoration: none !important; border: none;
            border-radius: 10px; padding: 10px 16px; font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap;
        }
        @media (max-width: 680px) {
            .tsfg-lb-nav { width: 34px; height: 34px; font-size: 15px; }
        }
    </style>
    <?php
}, 92);

add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;

    // 1. HOMEPAGE (ID 6): 3-Card Live Field Proof Strip cleanly beneath the Sustainability Banner
    if (is_front_page() || is_page(6)) {
        ob_start(); ?>
        <div class="tsfg-home-wrap" style="margin-top:26px;">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin:0 0 16px;">
                <div style="font-size:12px;font-weight:700;letter-spacing:0.13em;text-transform:uppercase;color:#356B65;">Real Sites We&#8217;ve Built &bull; Click Any Photo to Zoom</div>
                <a href="<?php echo esc_url(home_url('/renewable-energy-products/')); ?>" style="font-size:13.5px;font-weight:700;color:#31607D;text-decoration:none;">View All Solar Water Systems &rarr;</a>
            </div>
            <div class="tsfg-grid-3">
                <?php
                echo tsfg_render_card('paruldanga-training-main');
                echo tsfg_render_card('solar-ro-1000');
                echo tsfg_render_card('irf-200-auto');
                ?>
            </div>
        </div>
        <?php
        $home_strip = ob_get_clean();
        $eco_pos = strpos($content, 'tsh-eco-banner');
        if ($eco_pos !== false) {
            $sec_end = strpos($content, '</section>', $eco_pos);
            if ($sec_end !== false) {
                $container_end = strrpos(substr($content, 0, $sec_end), '</div>');
                if ($container_end !== false) {
                    return substr($content, 0, $container_end) . "
" . $home_strip . "
" . substr($content, $container_end);
                }
            }
        }
        return $content . '<section class="tsh-sec" style="padding-top:0;"><div class="tsh-container">' . $home_strip . '</div></section>';
    }


    // 2. RENEWABLE ENERGY / SMART WATER (ID 1925): Replace text-only Flagship block with full Visual Equipment + 8-Client Proof Showcase
    if (is_page(1925) || is_page('renewable-energy-products')) {
        ob_start(); ?>
        <div class="tsfg-sec">
            <div class="tsfg-hdr">
                <div>
                    <div class="tsfg-kicker tsfg-kicker-eco">Solar Water — No Grid or Batteries Needed</div>
                    <h2 class="tsfg-heading">Real Solar Water &amp; Canteen Systems</h2>
                    <p class="tsfg-sub">Simple dawn-to-dusk solar water plants built in Kolkata—giving communities, schools, and workplaces clean drinking water without recurring battery costs.</p>
                </div>
            </div>
            <div class="tsfg-matrix">
                <div class="tsfg-metric"><strong>250–1,250 LPD</strong><span>Modular Solar RO, UF+UV &amp; SWTP skid capacities (50–300 LPH)</span></div>
                <div class="tsfg-metric"><strong>600+ &rarr; 25 ppm</strong><span>Verified TDS reduction commissioned at The Volt, Kolkata</span></div>
                <div class="tsfg-metric"><strong>Fe &lt; 0.5 ppm</strong><span>Auto-Backwash Iron Removal (200–300 LPH) for Bengal &amp; NE water</span></div>
                <div class="tsfg-metric"><strong>2019–2024</strong><span>8+ commissioned plants across WB, Tripura &amp; Manipur</span></div>
            </div>
            <div class="tsfg-grid-4">
                <?php
                echo tsfg_render_card('solar-ro-1000');
                echo tsfg_render_card('inside-1250-swtp');
                echo tsfg_render_card('irf-200-auto');
                echo tsfg_render_card('the-volt');
                ?>
            </div>
        </div>

        <div class="tsfg-sec">
            <div class="tsfg-hdr">
                <div>
                    <div class="tsfg-kicker tsfg-kicker-eco">Completed Sites (2019–2024)</div>
                    <h2 class="tsfg-heading">Real Solar Water Plants &amp; Community Handovers</h2>
                    <p class="tsfg-sub">Click any photo to zoom in on our real solar plants, water chillers, and community handovers.</p>
                </div>
            </div>
            <div class="tsfg-grid-3">
                <?php
                echo tsfg_render_card('paruldanga-p2');
                echo tsfg_render_card('paruldanga-training-main');
                echo tsfg_render_card('ro-150-lph');
                echo tsfg_render_card('paruldanga-p1');
                echo tsfg_render_card('solar-uf-500');
                echo tsfg_render_card('spv-array');
                ?>
            </div>
            <div class="ts-grid-2" style="margin-top:18px;">
                <div class="ts-card"><span class="ts-badge ts-badge-green">India&#8217;s First • Tripura</span><h3>Ambassa Seasonal TDS-Controlled Solar System</h3><p>Pioneering off-grid IRF + RO + UF + UV station with manual seasonal TDS control balancing extreme dry/monsoon raw-water swings.</p></div>
                <div class="ts-card"><span class="ts-badge ts-badge-green">Institutional • WB &amp; Manipur</span><h3>Purulia, Bolpur &amp; Kangpokpi Off-Grid Sites</h3><p>Commissioned 300 LPD RO at Shree Lokeswarananda Eye Foundation (Purulia), 500 LPD UF+UV at Sikshaniketan Ashram (Bolpur), and 80 LPH battery-free Solar RO at Feeds Group (Manipur).</p></div>
            </div>
        </div>

        <div class="tsfg-sec">
            <div class="tsfg-hdr">
                <div>
                    <div class="tsfg-kicker tsfg-kicker-eco">Canteen Retrofits &amp; Pre-Treatment Engineering</div>
                    <h2 class="tsfg-heading">Water Chillers, Iron Filters &amp; On-Site Training</h2>
                </div>
            </div>
            <div class="tsfg-grid-4">
                <?php
                echo tsfg_render_card('chiller-swtp');
                echo tsfg_render_card('floaty-chiller');
                echo tsfg_render_card('irf-auto-2');
                echo tsfg_render_card('paruldanga-training-1');
                ?>
            </div>
        </div>
        <?php
        $eco_visuals = ob_get_clean();
        $pattern = '/<div class="ts-sec">s*<div class="ts-kicker">Flagship Installations</div>[sS]*?</div>s*</div>/i';
        if (preg_match($pattern, $content)) {
            return preg_replace_callback($pattern, function () use ($eco_visuals) { return $eco_visuals; }, $content, 1);
        }
        return $content . $eco_visuals;
    }

    // 3. PROJECTS HUB (ID 1659): Filterable Field-Commissioned Photo Gallery inside .tsp-wrap
    if (is_page(1659) || is_page('projects')) {
        ob_start(); ?>
        <section class="tsfg-sec" data-tsfg-scope="projects">
            <div class="tsfg-hdr">
                <div>
                    <div class="tsfg-kicker">Real Site Photos (2019–2024)</div>
                    <h2 class="tsfg-heading">Real Installations We&#8217;ve Built</h2>
                    <p class="tsfg-sub">Real handovers, solar water units, canteen chillers, and automatic iron filters running across Eastern &amp; North-East India.</p>
                </div>
                <div class="tsfg-filters" data-tsfg-filters>
                    <button type="button" class="tsfg-pill active" data-filter="all">All Sites</button>
                    <button type="button" class="tsfg-pill" data-filter="community">DST &amp; Community</button>
                    <button type="button" class="tsfg-pill" data-filter="ro">Solar RO &amp; Chiller</button>
                    <button type="button" class="tsfg-pill" data-filter="irf">Auto-Backwash IRF &amp; UF</button>
                </div>
            </div>
            <div class="tsfg-grid-3">
                <?php
                foreach (['paruldanga-p2', 'paruldanga-training-main', 'ro-150-lph', 'the-volt', 'solar-ro-1000', 'inside-1250-swtp', 'irf-200-auto', 'solar-uf-500', 'spv-array'] as $k) {
                    echo tsfg_render_card($k);
                }
                ?>
            </div>
        </section>
        <?php
        $proj_gallery = ob_get_clean();
        return $content . '<div class="tsfg-outer">' . $proj_gallery . '</div>';
    }

    // 4. RO PAGE (ID 1921): Field-Commissioned RO & Chiller Hardware Strip inside .tsa-wrap
    if (is_page(1921) || is_page('ro')) {
        ob_start(); ?>
        <section class="tsfg-sec">
            <div class="tsfg-hdr">
                <div>
                    <div class="tsfg-kicker">Real RO Installations</div>
                    <h2 class="tsfg-heading">Solar RO Plants &amp; Canteen Chiller Units</h2>
                    <p class="tsfg-sub">Engineered for high-TDS brackish &amp; borewell sources across West Bengal, Odisha, and North-East India—tap any unit to inspect assembly details.</p>
                </div>
            </div>
            <div class="tsfg-grid-3">
                <?php
                echo tsfg_render_card('solar-ro-1000');
                echo tsfg_render_card('ro-150-lph');
                echo tsfg_render_card('the-volt');
                ?>
            </div>
        </section>
        <?php
        $ro_strip = ob_get_clean();
        return $content . '<div class="tsfg-outer">' . $ro_strip . '</div>';
    }

    // 5. WTP (ID 1919) & TREATMENT OVERVIEW (ID 1897): Auto-Backwash IRF, UF & Internal SWTP Strip
    if (is_page([1919, 1897]) || is_page(['wtp', 'treatment'])) {
        ob_start(); ?>
        <section class="tsfg-sec">
            <div class="tsfg-hdr">
                <div>
                    <div class="tsfg-kicker">Real Water Treatment Units</div>
                    <h2 class="tsfg-heading">Iron Removal Filters, Ultrafiltration &amp; Inside Our Systems</h2>
                    <p class="tsfg-sub">Real hardware engineered for high-iron Eastern &amp; North-East India groundwater (Fe &gt; 1.5 ppm to &lt; 0.5 ppm)—click any photo to inspect closely.</p>
                </div>
            </div>
            <div class="tsfg-grid-3">
                <?php
                echo tsfg_render_card('inside-1250-swtp');
                echo tsfg_render_card('irf-200-auto');
                echo tsfg_render_card('irf-uf-skid');
                ?>
            </div>
        </section>
        <?php
        $wtp_strip = ob_get_clean();
        return $content . '<div class="tsfg-outer">' . $wtp_strip . '</div>';
    }

    // 6. CAREERS & TEAM CULTURE (ID 2167): Employee Engagement Showcase
    if (is_page(2167) || is_page(['careers', 'career'])) {
        ob_start(); ?>
        <section class="tsfg-sec" data-tsfg-scope="engagement">
            <div class="tsfg-hdr">
                <div>
                    <div class="tsfg-kicker">Employee Engagement &bull; Internal Training</div>
                    <h2 class="tsfg-heading">Accountability &amp; Team Alignment Workshop</h2>
                    <p class="tsfg-sub">Clear ownership on site starts with how teams align off site. Our engineering, sales, and operations leads recently completed a hands-on session covering the Work Management Matrix and the RACI Framework to strengthen role clarity and cross-functional execution.</p>
                </div>
            </div>
            <div class="tsfg-grid-2">
                <?php
                foreach (['emp-accountability-team', 'emp-accountability-session', 'emp-accountability-activity', 'emp-accountability-raci'] as $k) {
                    echo tsfg_render_card($k);
                }
                ?>
            </div>
        </section>
        <?php
        $eng_strip = ob_get_clean();
        return $content . '<div class="tsfg-outer">' . $eng_strip . '</div>';
    }

    // 7. GALLERY PAGE (ID 2682): Employee Engagement + Field Installations Hub
    if (is_page(2682) || is_page('gallery')) {
        ob_start(); ?>
        <section class="tsfg-sec" data-tsfg-scope="gallery-hub">
            <div class="tsfg-hdr">
                <div>
                    <div class="tsfg-kicker">Techno Services Gallery</div>
                    <h2 class="tsfg-heading">Employee Engagement &amp; Field Installations</h2>
                    <p class="tsfg-sub">Internal team training workshops alongside commissioned water treatment, solar RO, and community handover sites across Eastern &amp; North-East India.</p>
                </div>
                <div class="tsfg-filters" data-tsfg-filters>
                    <button type="button" class="tsfg-pill active" data-filter="all">All Photos</button>
                    <button type="button" class="tsfg-pill" data-filter="engagement">Employee Engagement</button>
                    <button type="button" class="tsfg-pill" data-filter="community">DST &amp; Community</button>
                    <button type="button" class="tsfg-pill" data-filter="ro">Solar RO &amp; Chiller</button>
                    <button type="button" class="tsfg-pill" data-filter="irf">Auto-Backwash IRF &amp; UF</button>
                </div>
            </div>
            <div class="tsfg-grid-3">
                <?php
                foreach ([
                    'emp-accountability-team', 'emp-accountability-session', 'emp-accountability-activity', 'emp-accountability-raci',
                    'paruldanga-p2', 'paruldanga-training-main', 'ro-150-lph', 'the-volt', 'solar-ro-1000',
                    'inside-1250-swtp', 'irf-200-auto', 'solar-uf-500', 'spv-array'
                ] as $k) {
                    echo tsfg_render_card($k);
                }
                ?>
            </div>
        </section>
        <?php
        $gal_hub = ob_get_clean();
        return $content . '<div class="tsfg-outer">' . $gal_hub . '</div>';
    }

    return $content;
}, 999);

add_action('wp_footer', function () {
    if (is_admin() || !tsfg_is_target_page()) return;
    ?>
    <div id="tsfgLightbox" role="dialog" aria-modal="true" aria-label="Engineering photo inspection">
        <div class="tsfg-lb-box">
            <div class="tsfg-lb-stage">
                <img id="tsfgLbImg" src="" alt="" />
                <button type="button" class="tsfg-lb-close" id="tsfgLbClose" aria-label="Close">&times;</button>
                <button type="button" class="tsfg-lb-nav tsfg-lb-prev" id="tsfgLbPrev" aria-label="Previous">&#8249;</button>
                <button type="button" class="tsfg-lb-nav tsfg-lb-next" id="tsfgLbNext" aria-label="Next">&#8250;</button>
            </div>
            <div class="tsfg-lb-meta">
                <div>
                    <span class="tsfg-lb-tag" id="tsfgLbBadge"></span>
                    <h4 id="tsfgLbTitle"></h4>
                    <p id="tsfgLbSpec"></p>
                </div>
                <button type="button" class="tsfg-lb-cta" id="tsfgLbRfq">Ask About This System &rarr;</button>
            </div>
        </div>
    </div>
    <script>
    (function(){
        // Filter pills on /projects/
        document.querySelectorAll('[data-tsfg-filters]').forEach(function(bar){
            var scope = bar.closest('[data-tsfg-scope]') || document;
            bar.querySelectorAll('.tsfg-pill').forEach(function(btn){
                btn.addEventListener('click', function(){
                    bar.querySelectorAll('.tsfg-pill').forEach(function(b){ b.classList.remove('active'); });
                    btn.classList.add('active');
                    var f = btn.dataset.filter;
                    scope.querySelectorAll('.tsfg-card').forEach(function(c){
                        c.classList.toggle('tsfg-hidden', f !== 'all' && c.dataset.tsfgCat !== f);
                    });
                });
            });
        });

        // Accessible Lightbox with Keyboard Arrow + Escape Support
        var lb = document.getElementById('tsfgLightbox');
        if (!lb) return;
        var img = document.getElementById('tsfgLbImg');
        var badge = document.getElementById('tsfgLbBadge');
        var title = document.getElementById('tsfgLbTitle');
        var spec = document.getElementById('tsfgLbSpec');
        var rfq = document.getElementById('tsfgLbRfq');
        var cards = [], idx = 0;

        function visibleCards(){
            return Array.prototype.slice.call(document.querySelectorAll('.tsfg-card:not(.tsfg-hidden)'));
        }
        function show(i){
            if (!cards.length) return;
            idx = (i + cards.length) % cards.length;
            var c = cards[idx];
            img.src = c.dataset.tsfgSrc || '';
            img.alt = c.dataset.tsfgTitle || '';
            badge.textContent = (c.dataset.tsfgBadge || '') + (c.dataset.tsfgLoc ? '  •  ' + c.dataset.tsfgLoc : '');
            title.textContent = c.dataset.tsfgTitle || '';
            spec.textContent = c.dataset.tsfgSpec || '';
            rfq.dataset.cat = c.dataset.tsfgCat || '';
            rfq.textContent = c.dataset.tsfgCat === 'engagement' ? 'Explore Careers & Team →' : 'Ask About This System →';
            lb.classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function close(){
            lb.classList.remove('open');
            document.body.style.overflow = '';
        }

        document.addEventListener('click', function(e){
            var card = e.target && e.target.closest ? e.target.closest('.tsfg-card') : null;
            if (!card) return;
            cards = visibleCards();
            var found = cards.indexOf(card);
            show(found >= 0 ? found : 0);
        });
        document.addEventListener('keydown', function(e){
            if (lb.classList.contains('open')) {
                if (e.key === 'Escape') close();
                if (e.key === 'ArrowRight') show(idx + 1);
                if (e.key === 'ArrowLeft') show(idx - 1);
                return;
            }
            if ((e.key === 'Enter' || e.key === ' ') && document.activeElement && document.activeElement.classList.contains('tsfg-card')) {
                e.preventDefault();
                cards = visibleCards();
                show(Math.max(0, cards.indexOf(document.activeElement)));
            }
        });
        lb.addEventListener('click', function(e){ if (e.target === lb) close(); });
        document.getElementById('tsfgLbClose').addEventListener('click', close);
        document.getElementById('tsfgLbPrev').addEventListener('click', function(){ show(idx - 1); });
        document.getElementById('tsfgLbNext').addEventListener('click', function(){ show(idx + 1); });
        rfq.addEventListener('click', function(){
            if (rfq.dataset.cat === 'engagement') {
                close();
                window.location.href = '/careers/';
                return;
            }
            var subject = 'Technical RFQ: ' + (title.textContent || 'Solar Water / Treatment System');
            close();
            if (typeof tsOpenModal === 'function') { tsOpenModal(subject); }
            else { window.location.href = '/contact-us/'; }
        });
    })();
    </script>
    <?php
}, 96);

<?php
/**
 * Plugin Name: Techno Services Interactive & Retention Suite
 * Description: Full Infrastructure rebuild (ID 2740), working Case Study modals, Energy Savings Calculator, Homepage KPIs, About Us milestones/chart, Smart Water division, SEO schema, and Retention Dock.
 */

if (!defined('ABSPATH')) exit;

// 1. LiteSpeed Cache purge endpoint for Git Bash deploys
add_action('init', function () {
    if (isset($_GET['ts_purge']) && $_GET['ts_purge'] === 'tsec2026') {
        if (class_exists('\LiteSpeed\Purge')) {
            \LiteSpeed\Purge::purge_all();
        }
        do_action('litespeed_purge_all');
        header('Content-Type: text/plain');
        echo "LITESPEED_PURGED_OK";
        exit;
    }
});

// 2. Add "Smart Water & Solar" to Primary Navigation Menu
add_filter('wp_nav_menu_items', function ($items, $args) {
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        if (strpos($items, 'renewable-energy-products') === false) {
            $items .= '<li class="menu-item ts-nav-highlight"><a href="https://www.technoservicesengineering.com/renewable-energy-products/" class="menu-link">Smart Water &amp; Solar</a></li>';
        }
    }
    return $items;
}, 20, 2);

// 3. SEO Organization Schema + Full Scoped Design System
add_action('wp_head', function () {
    ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Techno Services Engineering Systems Pvt. Ltd.",
      "url": "https://www.technoservicesengineering.com/",
      "foundingDate": "2007",
      "telephone": "+91-98316-90211",
      "email": "enquiry@technoservicesengineering.com",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "1st Floor, 84, Purna Chandra Mitra Ln, Swiss Park, Tollygunge",
        "addressLocality": "Kolkata",
        "addressRegion": "West Bengal",
        "postalCode": "700033",
        "addressCountry": "IN"
      }
    }
    </script>
    <style>
        
        /* Header Visibility & Overlap Fix */
        .page-id-2740 .site-header,
        .page-id-1925 .site-header,
        .page-id-2740 .ast-primary-header-bar,
        .page-id-1925 .ast-primary-header-bar {
            background: rgba(255, 255, 255, 0.97) !important;
            box-shadow: 0 2px 14px rgba(30, 38, 45, 0.08) !important;
            position: relative !important;
            z-index: 50 !important;
        }
        .page-id-2740 .site-header *,
        .page-id-1925 .site-header * {
            color: #1E262D !important;
        }
        .page-id-2740 .ts-nav-highlight > a,
        .page-id-1925 .ts-nav-highlight > a {
            color: #356B65 !important;
        }
        .page-id-2740 .ts-wrap,
        .page-id-1925 .ts-wrap {
            margin-top: 28px !important;
            padding-top: 8px !important;
        }

        
        /* Global Header Dropdown Visibility Fix */
        .site-header, .ast-primary-header-bar { z-index: 999 !important; }
        .main-header-menu .sub-menu,
        .ast-desktop .main-header-menu .sub-menu,
        .ast-builder-menu .sub-menu {
            background: #ffffff !important;
            background-color: #ffffff !important;
            opacity: 1 !important;
            z-index: 9999 !important;
            border: 1px solid #E5DFD5 !important;
            border-radius: 10px !important;
            box-shadow: 0 14px 34px rgba(30, 38, 45, 0.16) !important;
            padding: 6px 0 !important;
        }
        .main-header-menu .sub-menu li,
        .main-header-menu .sub-menu a {
            background: #ffffff !important;
            color: #1E262D !important;
        }
        .main-header-menu .sub-menu a:hover {
            background: #F9F6F0 !important;
            color: #31607D !important;
        }

        /* Nav Highlight */
        .ts-nav-highlight > a { color: #356B65 !important; font-weight: 700 !important; }

        /* Shared Design System */
        .ts-wrap { max-width: 1220px; margin: 48px auto; padding: 0 20px; font-family: inherit; color: #2A333B; box-sizing: border-box; }
        .ts-wrap * { box-sizing: border-box; }
        .ts-sec { margin-bottom: 64px; }
        .ts-kicker { text-transform: uppercase; letter-spacing: 0.14em; font-size: 12px; font-weight: 700; color: #31607D; margin-bottom: 8px; }
        .ts-h2 { font-size: 32px; font-weight: 800; color: #1E262D; margin: 0 0 14px; line-height: 1.2; letter-spacing: -0.02em; }
        .ts-lead { font-size: 16px; line-height: 1.7; color: #515355; max-width: 820px; margin: 0 0 28px; }
        .ts-grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 24px; }
        .ts-grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 22px; }
        .ts-grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px; }
        .ts-grid-5 { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; }

        /* Cards */
        .ts-card { background: #ffffff; border: 1px solid #E5DFD5; border-radius: 14px; padding: 26px; box-shadow: 0 4px 16px rgba(30, 38, 45,0.04); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; display: flex; flex-direction: column; }
        .ts-card:hover { transform: translateY(-5px); box-shadow: 0 14px 30px rgba(30, 38, 45,0.10); border-color: #DDD4C6; }
        .ts-card h3 { font-size: 19px; font-weight: 700; color: #1E262D; margin: 0 0 10px; line-height: 1.3; }
        .ts-card p { font-size: 14.5px; line-height: 1.65; color: #515355; margin: 0; }
        .ts-badge { display: inline-block; align-self: flex-start; background: #F4EFE6; color: #264D66; font-size: 11.5px; font-weight: 700; padding: 4px 11px; border-radius: 999px; margin-bottom: 12px; letter-spacing: 0.03em; }
        .ts-badge-green { background: #dcfce7; color: #15803d; }
        .ts-badge-amber { background: #fef3c7; color: #b45309; }
        .ts-badge-dark { background: #2A333B; color: #7EA4BC; }

        /* Buttons */
        .ts-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: #31607D; color: #fff !important; text-decoration: none !important; font-weight: 600; font-size: 14px; padding: 12px 22px; border-radius: 9px; border: none; cursor: pointer; transition: all .2s ease; }
        .ts-btn:hover { background: #264D66; transform: translateY(-1px); }
        .ts-btn-eco { background: #356B65; }
        .ts-btn-eco:hover { background: #115e59; }
        .ts-btn-outline { background: transparent; border: 1.5px solid #7EA4BC; color: #7EA4BC !important; }
        .ts-btn-outline:hover { background: rgba(198, 144, 77,0.14); }
        .ts-btn-ghost { background: #F3EFE8; color: #1E262D !important; }
        .ts-btn-ghost:hover { background: #E5DFD5; }

        /* KPI Strip */
        .ts-kpi-band { background: linear-gradient(135deg, #1E262D 0%, #1e3a5f 100%); color: #fff; border-radius: 16px; padding: 38px 32px; }
        .ts-kpi-num { font-size: 36px; font-weight: 800; color: #7EA4BC; line-height: 1.1; margin-bottom: 6px; }
        .ts-kpi-lbl { font-size: 13.5px; color: #D2C9BC; font-weight: 500; }

        /* Tabs & Filter Controls */
        .ts-toolbar { display: flex; flex-wrap: wrap; gap: 14px; align-items: center; justify-content: space-between; margin-bottom: 26px; }
        .ts-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
        .ts-tab { background: #F3EFE8; color: #3A3F44; border: 1px solid #D2C9BC; padding: 9px 16px; border-radius: 999px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .2s; }
        .ts-tab.active, .ts-tab:hover { background: #31607D; color: #ffffff; border-color: #31607D; }
        .ts-tab-eco.active, .ts-tab-eco:hover { background: #356B65; border-color: #356B65; }
        .ts-search { padding: 10px 16px; border: 1px solid #D2C9BC; border-radius: 999px; font-size: 14px; min-width: 240px; outline: none; transition: border-color .2s; }
        .ts-search:focus { border-color: #31607D; box-shadow: 0 0 0 3px rgba(49, 96, 125,0.12); }
        .ts-hidden { display: none !important; }

        /* INFRASTRUCTURE REBUILD (ID: 2740) */
        .ts-infra-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            background: linear-gradient(125deg, rgba(30, 38, 45,0.92) 0%, rgba(12,74,110,0.86) 55%, rgba(15,118,110,0.82) 100%),
                        url('/wp-content/uploads/ts-assets/infra-hero.png') center/cover no-repeat;
            color: #fff; padding: 64px 42px; margin-bottom: 56px;
            box-shadow: 0 24px 60px rgba(30, 38, 45,0.22);
        }
        .ts-infra-hero::before {
            content: ""; position: absolute; inset: 0; opacity: 0.14; pointer-events: none;
            background-image: radial-gradient(#7EA4BC 1px, transparent 1px); background-size: 26px 26px;
        }
        .ts-infra-hero-inner { position: relative; z-index: 2; max-width: 860px; }
        .ts-infra-hero h1 { font-size: clamp(32px, 4.5vw, 50px); font-weight: 800; line-height: 1.12; margin: 0 0 18px; color: #fff; letter-spacing: -0.025em; }
        .ts-infra-hero p { font-size: 17px; line-height: 1.7; color: #E5DFD5; margin: 0 0 28px; max-width: 720px; }
        .ts-hero-pills { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 26px; }
        .ts-hero-pill { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(8px); color: #F4EFE6; font-size: 12.5px; font-weight: 600; padding: 6px 14px; border-radius: 999px; }

        /* Project Card Enhancements */
        .ts-proj-card { padding: 0; overflow: hidden; }
        .ts-proj-media { height: 195px; background: linear-gradient(135deg, #1E262D 0%, #1e3a5f 100%); position: relative; overflow: hidden; display: flex; align-items: flex-end; padding: 14px; }
        .ts-proj-media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
        .ts-proj-card:hover .ts-proj-media img { transform: scale(1.06); }
        .ts-proj-media::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(30, 38, 45,0.08) 0%, rgba(30, 38, 45,0.72) 100%); }
        .ts-proj-tag { position: relative; z-index: 2; background: rgba(30, 38, 45,0.82); color: #7EA4BC; border: 1px solid rgba(198, 144, 77,0.35); font-size: 11.5px; font-weight: 700; padding: 4px 10px; border-radius: 999px; backdrop-filter: blur(4px); }
        .ts-proj-body { padding: 22px; display: flex; flex-direction: column; flex: 1; }
        .ts-proj-meta { font-size: 13px; color: #69665F; margin-bottom: 12px; display: grid; gap: 4px; }
        .ts-proj-meta strong { color: #3A3F44; }
        .ts-proj-actions { margin-top: auto; padding-top: 14px; border-top: 1px solid #F3EFE8; display: flex; gap: 10px; align-items: center; justify-content: space-between; }

        /* System Architecture Split */
        .ts-arch-panel { background: #FAF8F4; border: 1px solid #E5DFD5; border-radius: 16px; padding: 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 28px; align-items: center; }
        .ts-arch-list { list-style: none; padding: 0; margin: 16px 0 22px; display: grid; gap: 10px; }
        .ts-arch-list li { font-size: 14.5px; color: #3A3F44; padding-left: 24px; position: relative; }
        .ts-arch-list li::before { content: "✓"; position: absolute; left: 0; color: #31607D; font-weight: 800; }
        .ts-arch-visual { border-radius: 12px; overflow: hidden; min-height: 240px; background: linear-gradient(135deg, #0c4a6e 0%, #1E262D 100%), url('/wp-content/uploads/ts-assets/infra-plant.png') center/cover no-repeat; background-blend-mode: overlay; display: flex; flex-direction: column; justify-content: flex-end; padding: 24px; color: #fff; }

        /* Interactive Energy Calculator */
        .ts-calc-box { background: linear-gradient(135deg, #1E262D 0%, #16253b 100%); color: #fff; border-radius: 18px; padding: 38px 32px; display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 32px; align-items: center; }
        .ts-slider-row { margin-bottom: 20px; }
        .ts-slider-hdr { display: flex; justify-content: space-between; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #E5DFD5; }
        .ts-slider-hdr span { color: #7EA4BC; font-weight: 800; }
        .ts-range { width: 100%; accent-color: #7EA4BC; cursor: pointer; }
        .ts-calc-out { background: rgba(255,255,255,0.06); border: 1px solid rgba(198, 144, 77,0.28); border-radius: 14px; padding: 26px; }
        .ts-calc-big { font-size: 36px; font-weight: 800; color: #4ade80; line-height: 1.1; margin: 6px 0 4px; }

        /* Site Gallery */
        .ts-gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 14px; }
        .ts-gal-item { border-radius: 10px; overflow: hidden; aspect-ratio: 4/3; cursor: pointer; position: relative; border: 1px solid #E5DFD5; background: #1E262D; }
        .ts-gal-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .3s ease; }
        .ts-gal-item:hover img { transform: scale(1.08); }

        /* Timeline & Revenue Chart */
        .ts-timeline { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        .ts-mile { background: #FAF8F4; border-left: 4px solid #31607D; padding: 18px; border-radius: 0 10px 10px 0; transition: background .2s; }
        .ts-mile:hover { background: #F9F6F0; }
        .ts-mile-yr { font-size: 22px; font-weight: 800; color: #31607D; margin-bottom: 6px; }
        .ts-mile-txt { font-size: 14px; line-height: 1.55; color: #3A3F44; }
        .ts-chart-box { background: #1E262D; color: #FAF8F4; border-radius: 14px; padding: 32px 24px; }
        .ts-chart-box .ts-h2 { color: #ffffff; }
        .ts-chart-box .ts-lead { color: #D2C9BC; }
        .ts-bars { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; height: 250px; padding-top: 32px; border-bottom: 1px solid #3A3F44; }
        .ts-bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; height: 100%; justify-content: flex-end; position: relative; cursor: pointer; }
        .ts-bar-val { font-size: 13px; font-weight: 700; color: #7EA4BC; margin-bottom: 8px; text-align: center; }
        .ts-bar { width: 100%; max-width: 72px; background: linear-gradient(180deg, #7EA4BC 0%, #31607D 100%); border-radius: 6px 6px 0 0; transition: transform .2s, filter .2s; }
        .ts-bar-col:hover .ts-bar { filter: brightness(1.15); transform: scaleY(1.03); transform-origin: bottom; }
        .ts-bar-tip { position: absolute; top: 0; background: #2A333B; color: #E5DFD5; border: 1px solid #7EA4BC; font-size: 11.5px; padding: 4px 8px; border-radius: 6px; opacity: 0; pointer-events: none; transition: opacity .2s; white-space: nowrap; }
        .ts-bar-col:hover .ts-bar-tip { opacity: 1; }
        .ts-bar-lbl { font-size: 13px; color: #D2C9BC; margin-top: 10px; font-weight: 600; }

        .ts-clients { display: flex; flex-wrap: wrap; gap: 10px; }
        .ts-chip { background: #F3EFE8; border: 1px solid #E5DFD5; color: #2A333B; font-size: 13.5px; font-weight: 600; padding: 8px 14px; border-radius: 8px; }
        .ts-eco-hero { background: linear-gradient(135deg, #064e3b 0%, #356B65 100%); color: #ffffff; border-radius: 14px; padding: 40px 32px; margin-bottom: 40px; }
        .ts-eco-hero .ts-kicker { color: #6ee7b7; }
        .ts-eco-hero .ts-h2 { color: #ffffff; font-size: 34px; }
        .ts-eco-hero .ts-lead { color: #E8F0EC; margin-bottom: 0; }

        /* Modals & Dock */
        .ts-dock { position: fixed; right: 20px; bottom: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; align-items: flex-end; }
        .ts-dock-btn { background: #31607D; color: #fff !important; border: 1px solid rgba(255,255,255,0.18); border-radius: 999px; padding: 12px 20px; font-size: 13.5px; font-weight: 600; text-decoration: none !important; box-shadow: 0 8px 22px rgba(49, 96, 125,0.35); cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: transform .2s, background .2s; }
        .ts-dock-btn:hover { transform: translateY(-2px); background: #264D66; }
        .ts-modal-bg { position: fixed; inset: 0; background: rgba(30, 38, 45,0.72); backdrop-filter: blur(4px); z-index: 10000; display: none; align-items: center; justify-content: center; padding: 20px; }
        .ts-modal-bg.open { display: flex; }
        .ts-modal { background: #fff; border-radius: 16px; max-width: 560px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 30px; position: relative; box-shadow: 0 24px 60px rgba(30, 38, 45,0.35); }
        .ts-modal h3 { margin: 0 0 8px; font-size: 22px; color: #1E262D; }
        .ts-modal p { margin: 0 0 16px; font-size: 14.5px; color: #515355; line-height: 1.65; }
        .ts-modal-close { position: absolute; top: 14px; right: 16px; background: #F3EFE8; border: none; width: 34px; height: 34px; border-radius: 50%; font-size: 20px; color: #3A3F44; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .ts-modal-close:hover { background: #E5DFD5; }
        .ts-spec-table { width: 100%; border-collapse: collapse; margin: 16px 0 22px; font-size: 14px; }
        .ts-spec-table td { padding: 10px 12px; border-bottom: 1px solid #E5DFD5; }
        .ts-spec-table td:first-child { font-weight: 700; color: #1E262D; width: 38%; background: #FAF8F4; }
        .ts-quick-links { display: grid; gap: 10px; }
        .ts-quick-item { display: block; padding: 12px 16px; border: 1px solid #E5DFD5; border-radius: 10px; text-decoration: none !important; color: #1E262D !important; font-weight: 600; font-size: 14px; transition: border-color .2s, background .2s; }
        .ts-quick-item:hover { border-color: #31607D; background: #F9F6F0; }
        .ts-quick-item span { display: block; font-size: 12.5px; font-weight: 400; color: #69665F; margin-top: 2px; }
    </style>
    <?php
});

// 4. Page Content Injection & Full Infrastructure Rebuild
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;

    // --- FULL REBUILD: INFRASTRUCTURE (ID: 2740) ---
    if (is_page(2740)) {
        // Harvest real site photos already uploaded in Elementor on this page
        $site_imgs = [];
        if (preg_match_all('/https?:\/\/[^"\'\s>]+?\.(?:jpg|jpeg|png|webp)/i', $content, $matches)) {
            foreach (array_unique($matches[0]) as $url) {
                if (stripos($url, 'wp-content/uploads') !== false && stripos($url, 'logo') === false) {
                    $site_imgs[] = $url;
                }
            }
        }
        $img0 = isset($site_imgs[0]) ? $site_imgs[0] : '';
        $img1 = isset($site_imgs[1]) ? $site_imgs[1] : $img0;
        $img2 = isset($site_imgs[2]) ? $site_imgs[2] : $img0;

        $projects = [
            [
                'id' => 'hiland-greens', 'cat' => 'real-estate', 'sector' => 'Real Estate Township',
                'client' => 'Hiland Greens', 'location' => 'Maheshtala, Kolkata',
                'app' => 'Water Treatment Plant — 40 m³/hr', 'oem' => 'Ion Exchange',
                'oem_url' => 'https://www.technoservicesengineering.com/ion-exchange/',
                'prod_url' => 'https://www.technoservicesengineering.com/product/water-treatment-plant-2/',
                'scope' => 'Design, Supply, Installation, Testing & Commissioning (SITC) of high-capacity 40 m³/hr WTP for multi-tower residential township.',
                'impact' => 'Consistent potable water quality across thousands of residents with automated backwash and minimal chemical footprint.',
                'img' => $img0
            ],
            [
                'id' => 'olympia-beaumont', 'cat' => 'real-estate', 'sector' => 'Real Estate',
                'client' => 'Olympia Real Estate (Aqua Beaumont)', 'location' => 'Tangra, Kolkata',
                'app' => 'Water Treatment Plant — 10 m³/hr', 'oem' => 'Ion Exchange',
                'oem_url' => 'https://www.technoservicesengineering.com/ion-exchange/',
                'prod_url' => 'https://www.technoservicesengineering.com/product/water-treatment-plant-2/',
                'scope' => 'Customized 10 m³/hr filtration and softening plant engineered for compact urban residential utility footprints.',
                'impact' => 'Eliminates hardness and iron scaling across domestic plumbing and HVAC loops.',
                'img' => $img1
            ],
            [
                'id' => 'primarc-southwinds', 'cat' => 'real-estate', 'sector' => 'Real Estate',
                'client' => 'Primarc Southwinds', 'location' => 'Sonarpur, Kolkata',
                'app' => 'Centralised Hydro-Pneumatic Pumping System', 'oem' => 'Grundfos',
                'oem_url' => 'https://www.technoservicesengineering.com/grundfos/',
                'prod_url' => 'https://www.technoservicesengineering.com/product/hydropneumatic-systems-2/',
                'scope' => 'VFD-controlled multi-pump hydro-pneumatic booster station delivering constant pressure across high-rise residential floors.',
                'impact' => 'Up to 35% power reduction vs. conventional fixed-speed boosters with whisper-quiet operation.',
                'img' => $img2
            ],
            [
                'id' => 'itc-sonar', 'cat' => 'hospitality', 'sector' => 'Luxury Hospitality',
                'client' => 'ITC Sonar', 'location' => 'Kolkata, West Bengal',
                'app' => 'IE5 Smart Hydro-Pneumatic System', 'oem' => 'Grundfos',
                'oem_url' => 'https://www.technoservicesengineering.com/grundfos/',
                'prod_url' => 'https://www.technoservicesengineering.com/product/hydropneumatic-systems-2/',
                'scope' => 'Ultra-premium efficiency IE5 permanent-magnet motor pumping upgrade for 5-star hospitality water distribution.',
                'impact' => 'Zero pressure fluctuation during peak guest occupancy alongside measurable LEED/Green Hotel energy savings.',
                'img' => ''
            ],
            [
                'id' => 'infosys-newtown', 'cat' => 'commercial', 'sector' => 'IT & Commercial',
                'client' => 'Infosys Business Center', 'location' => 'New Town, Kolkata',
                'app' => 'Integrated HVAC & PHE Pumping Systems', 'oem' => 'Grundfos',
                'oem_url' => 'https://www.technoservicesengineering.com/grundfos/',
                'prod_url' => 'https://www.technoservicesengineering.com/product/chiller-pumps/',
                'scope' => 'Precision chilled-water HVAC circulation and public health engineering (PHE) pumping infrastructure.',
                'impact' => 'High-reliability continuous operation engineered for mission-critical enterprise IT campuses.',
                'img' => ''
            ],
            [
                'id' => 'rpsg-k12', 'cat' => 'education', 'sector' => 'Institutional & Education',
                'client' => 'RPSG K12 School', 'location' => 'Taratola, Kolkata',
                'app' => 'HVAC, Fire-Fighting & PHE Pumping Suite', 'oem' => 'Grundfos',
                'oem_url' => 'https://www.technoservicesengineering.com/grundfos/',
                'prod_url' => 'https://www.technoservicesengineering.com/product/booster-pumps/',
                'scope' => 'Single-window mechanical utility package integrating HVAC, life-safety fire pumps, and domestic PHE water supply.',
                'impact' => 'Unified maintenance, rapid commissioning, and full statutory safety compliance.',
                'img' => ''
            ],
            [
                'id' => 'mes-panagarh', 'cat' => 'govt', 'sector' => 'Defence & Government',
                'client' => 'MES Panagarh', 'location' => 'Panagarh, West Bengal',
                'app' => '1,200 KLD Sewage Treatment Plant (STP)', 'oem' => 'Ion Exchange',
                'oem_url' => 'https://www.technoservicesengineering.com/ion-exchange/',
                'prod_url' => 'https://www.technoservicesengineering.com/product/sewage-treatment-plant-2/',
                'scope' => 'Large-scale 1,200 KLD customized STP for Military Engineer Services including biological treatment and tertiary recycling.',
                'impact' => 'Enables sustainable non-potable water reuse for landscaping and flushing across the defence garrison.',
                'img' => ''
            ]
        ];

        ob_start(); ?>
        <div class="ts-wrap">
            <!-- 1. ARCHITECTURAL HERO -->
            <section class="ts-infra-hero">
                <div class="ts-infra-hero-inner">
                    <div class="ts-hero-pills">
                        <span class="ts-hero-pill">Commercial &amp; High-Rise MEP</span>
                        <span class="ts-hero-pill">IE5 Smart Pumping</span>
                        <span class="ts-hero-pill">WTP / RO / 1,200+ KLD STP</span>
                        <span class="ts-hero-pill">Concept to Commissioning &amp; O&amp;M</span>
                    </div>
                    <h1>Reliable Water &amp; Pumping Systems for Modern Buildings</h1>
                    <p>From 5-star hotels and IT campuses to defence garrisons and green townships, Techno Services engineers high-efficiency pumping, water treatment, and automation systems that slash OPEX and guarantee 24×7 uptime.</p>
                    <div style="display:flex;flex-wrap:wrap;gap:12px;">
                        <a href="#ts-infra-portfolio" class="ts-btn">Explore Executed Projects ↓</a>
                        <a href="#ts-energy-calc" class="ts-btn ts-btn-eco">Calculate IE5 Energy Savings</a>
                        <button type="button" class="ts-btn ts-btn-outline" onclick="tsOpenModal('Infrastructure Consultation')">Speak to an MEP Engineer</button>
                    </div>
                </div>
            </section>

            <!-- 2. INTERACTIVE PROJECT PORTFOLIO (ALL "CLICK HERE" BUTTONS FIXED) -->
            <section class="ts-sec" id="ts-infra-portfolio">
                <div class="ts-kicker">Proven Track Record • Eastern &amp; North-East India</div>
                <h2 class="ts-h2">Featured Building &amp; Township Projects</h2>
                <p class="ts-lead">Filter by sector or search by client, OEM, or application. Click any installation to inspect full engineering specifications and request a tailored system proposal.</p>

                <div class="ts-toolbar">
                    <div class="ts-tabs" data-ts-filter-group="infra-grid">
                        <button type="button" class="ts-tab active" data-filter="all">All (7)</button>
                        <button type="button" class="ts-tab" data-filter="real-estate">Real Estate</button>
                        <button type="button" class="ts-tab" data-filter="hospitality">Hospitality</button>
                        <button type="button" class="ts-tab" data-filter="commercial">IT &amp; Commercial</button>
                        <button type="button" class="ts-tab" data-filter="education">Education</button>
                        <button type="button" class="ts-tab" data-filter="govt">Defence &amp; Govt</button>
                    </div>
                    <input type="search" class="ts-search" id="tsInfraSearch" placeholder="Search client, OEM, WTP, STP..." aria-label="Search infrastructure projects" />
                </div>

                <div class="ts-grid-3" data-ts-filter-list="infra-grid">
                    <?php foreach ($projects as $p):
                        $json = htmlspecialchars(wp_json_encode($p), ENT_QUOTES, 'UTF-8');
                    ?>
                    <article class="ts-card ts-proj-card" data-cat="<?php echo esc_attr($p['cat']); ?>" data-search="<?php echo esc_attr(strtolower($p['client'].' '.$p['location'].' '.$p['app'].' '.$p['oem'].' '.$p['sector'])); ?>">
                        <div class="ts-proj-media">
                            <?php if (!empty($p['img'])): ?>
                                <img src="<?php echo esc_url($p['img']); ?>" alt="<?php echo esc_attr($p['client']); ?>" width="640" height="420" loading="lazy" decoding="async" />
                            <?php endif; ?>
                            <span class="ts-proj-tag"><?php echo esc_html($p['sector']); ?></span>
                        </div>
                        <div class="ts-proj-body">
                            <h3><?php echo esc_html($p['client']); ?></h3>
                            <div class="ts-proj-meta">
                                <div><strong>Location:</strong> <?php echo esc_html($p['location']); ?></div>
                                <div><strong>Application:</strong> <?php echo esc_html($p['app']); ?></div>
                                <div><strong>OEM Partner:</strong> <?php echo esc_html($p['oem']); ?></div>
                            </div>
                            <div class="ts-proj-actions">
                                <button type="button" class="ts-btn" style="padding:9px 16px;font-size:13px;" onclick='tsOpenCaseStudy(<?php echo $json; ?>)'>View Case Study →</button>
                                <a href="<?php echo esc_url($p['oem_url']); ?>" style="font-size:13px;font-weight:600;color:#31607D;text-decoration:none;">OEM Specs</a>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- 3. INTERACTIVE BUILDING SYSTEMS ARCHITECTURE -->
            <section class="ts-sec">
                <div class="ts-kicker">End-to-End MEP Capabilities</div>
                <h2 class="ts-h2">How We Deliver Building Water Systems</h2>
                <div class="ts-tabs" data-ts-tab-group="infra-arch">
                    <button type="button" class="ts-tab active" data-tab="hydro">IE5 Hydro-Pneumatic Pumping</button>
                    <button type="button" class="ts-tab" data-tab="treat">WTP / RO / STP / ETP</button>
                    <button type="button" class="ts-tab" data-tab="hvac">HVAC &amp; Fire Fighting</button>
                    <button type="button" class="ts-tab ts-tab-eco" data-tab="audit">Energy Audits &amp; O&amp;M</button>
                </div>

                <div data-ts-tab-panels="infra-arch">
                    <div class="ts-arch-panel" data-panel="hydro">
                        <div>
                            <span class="ts-badge">Grundfos Authorized Partner</span>
                            <h3 style="font-size:24px;margin:0 0 10px;">Constant-Pressure Smart Booster Stations</h3>
                            <p style="color:#515355;line-height:1.65;">Eliminate overhead tank structural loads and uneven top-floor pressure with VFD-driven IE5 permanent-magnet multistage pumping systems.</p>
                            <ul class="ts-arch-list">
                                <li>Up to 35%–45% electrical energy reduction over fixed-speed pumps</li>
                                <li>Automated cascade control, dry-run protection &amp; BMS integration</li>
                                <li>Proven across ITC Sonar, Primarc Southwinds &amp; luxury hospitality</li>
                            </ul>
                            <a href="https://www.technoservicesengineering.com/product/hydropneumatic-systems-2/" class="ts-btn">Explore Hydro-Pneumatic Systems →</a>
                        </div>
                        <div class="ts-arch-visual">
                            <span class="ts-badge ts-badge-dark">IE5 Ultra-Premium Efficiency</span>
                            <strong style="font-size:20px;">Zero Pressure Drop. Lower Carbon Footprint.</strong>
                        </div>
                    </div>

                    <div class="ts-arch-panel ts-hidden" data-panel="treat">
                        <div>
                            <span class="ts-badge ts-badge-green">Ion Exchange Partner</span>
                            <h3 style="font-size:24px;margin:0 0 10px;">Zero-Liquid-Discharge Water &amp; Wastewater Plants</h3>
                            <p style="color:#515355;line-height:1.65;">Complete raw-to-potable and sewage recycling ecosystems tailored for townships, hospitals, IT parks, and defence establishments.</p>
                            <ul class="ts-arch-list">
                                <li>Customized WTPs (10 m³/hr to 100+ m³/hr) &amp; commercial RO systems</li>
                                <li>High-capacity STPs up to 1,200+ KLD (MES Panagarh reference)</li>
                                <li>Greywater recovery aligned with IGBC &amp; GRIHA Green Building norms</li>
                            </ul>
                            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                                <a href="https://www.technoservicesengineering.com/product/water-treatment-plant-2/" class="ts-btn">WTP Solutions</a>
                                <a href="https://www.technoservicesengineering.com/product/sewage-treatment-plant-2/" class="ts-btn ts-btn-eco">STP / ETP Solutions</a>
                            </div>
                        </div>
                        <div class="ts-arch-visual">
                            <span class="ts-badge ts-badge-green">Closed-Loop Water Recycling</span>
                            <strong style="font-size:20px;">Concept-to-commissioning execution from 10 m³/hr WTP to 1,200 KLD STP.</strong>
                        </div>
                    </div>

                    <div class="ts-arch-panel ts-hidden" data-panel="hvac">
                        <div>
                            <span class="ts-badge">Commercial MEP Suite</span>
                            <h3 style="font-size:24px;margin:0 0 10px;">Mission-Critical HVAC &amp; Fire-Fighting Pumping</h3>
                            <p style="color:#515355;line-height:1.65;">Primary/secondary chilled-water circulation, condenser pumps, and statutory fire-fighting pump rooms engineered for zero downtime.</p>
                            <ul class="ts-arch-list">
                                <li>Deployed at Infosys Business Center (New Town) &amp; RPSG K12 School</li>
                                <li>Precision hydraulic balancing to prevent chiller delta-T syndrome</li>
                                <li>UL/FM &amp; NBC-compliant fire hydrant and sprinkler pumping skids</li>
                            </ul>
                            <a href="https://www.technoservicesengineering.com/product/chiller-pumps/" class="ts-btn">Explore HVAC Pumping →</a>
                        </div>
                        <div class="ts-arch-visual">
                            <span class="ts-badge ts-badge-dark">24×7 Mission-Critical Reliability</span>
                            <strong style="font-size:20px;">Engineered for IT Campuses, Schools &amp; Hotels.</strong>
                        </div>
                    </div>

                    <div class="ts-arch-panel ts-hidden" data-panel="audit">
                        <div>
                            <span class="ts-badge ts-badge-amber">Client Retention &amp; Lifecycle Care</span>
                            <h3 style="font-size:24px;margin:0 0 10px;">Pumping Energy Audits &amp; Annual Maintenance (O&amp;M)</h3>
                            <p style="color:#515355;line-height:1.65;">Already running legacy pumps? Our engineers perform on-site ultrasonic flow &amp; power audits to uncover immediate payback opportunities.</p>
                            <ul class="ts-arch-list">
                                <li>Typical payback period of 12–18 months on IE5/VFD retrofits</li>
                                <li>Preventive AMC &amp; rapid-response spares from Kolkata &amp; Guwahati</li>
                                <li>Dedicated support desk for existing residential &amp; commercial clients</li>
                            </ul>
                            <a href="https://www.technoservicesengineering.com/energy-audits/" class="ts-btn ts-btn-eco">Book an Energy Audit →</a>
                        </div>
                        <div class="ts-arch-visual">
                            <span class="ts-badge ts-badge-amber">12–18 Month Typical ROI</span>
                            <strong style="font-size:20px;">Measurable Power Savings. Zero Guesswork.</strong>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 4. INTERACTIVE IE5 / VFD ENERGY SAVINGS CALCULATOR -->
            <section class="ts-sec ts-calc-box" id="ts-energy-calc">
                <div>
                    <div class="ts-kicker" style="color:#7EA4BC;">Interactive ROI Estimator</div>
                    <h2 class="ts-h2" style="color:#fff;">Estimate Your Building's Power Savings</h2>
                    <p style="color:#D2C9BC;font-size:15px;line-height:1.65;margin-bottom:24px;">Adjust your facility's installed pump load and daily runtime to estimate savings from upgrading legacy fixed-speed pumps to IE5 Hydro-pneumatic VFD automation.</p>

                    <div class="ts-slider-row">
                        <div class="ts-slider-hdr"><label for="tsHp">Total Connected Pump Load (HP)</label><span id="tsHpVal">40 HP</span></div>
                        <input type="range" id="tsHp" class="ts-range" min="10" max="250" step="5" value="40" />
                    </div>
                    <div class="ts-slider-row">
                        <div class="ts-slider-hdr"><label for="tsHrs">Daily Operating Hours</label><span id="tsHrsVal">14 hrs/day</span></div>
                        <input type="range" id="tsHrs" class="ts-range" min="4" max="24" step="1" value="14" />
                    </div>
                    <div class="ts-slider-row" style="margin-bottom:0;">
                        <div class="ts-slider-hdr"><label for="tsRate">Commercial Electricity Tariff (₹/kWh)</label><span id="tsRateVal">₹9.5 / kWh</span></div>
                        <input type="range" id="tsRate" class="ts-range" min="6" max="14" step="0.5" value="9.5" />
                    </div>
                </div>

                <div class="ts-calc-out">
                    <div style="font-size:12.5px;text-transform:uppercase;letter-spacing:0.1em;color:#8B857C;font-weight:700;">Estimated Annual Cost Savings (at ~28% IE5/VFD Gain)</div>
                    <div class="ts-calc-big" id="tsSaveInr">₹4,07,600</div>
                    <div style="font-size:14px;color:#D2C9BC;margin-bottom:18px;">
                        <strong style="color:#7EA4BC;" id="tsSaveKwh">42,905 kWh/yr</strong> saved • <strong style="color:#6ee7b7;" id="tsSaveCo2">35.2 Tonnes CO₂</strong> avoided
                    </div>
                    <button type="button" class="ts-btn ts-btn-eco" style="width:100%;" onclick="tsOpenModal('Energy Audit & IE5 Upgrade Estimate')">Get Exact On-Site Audit Report →</button>
                </div>
            </section>

            <!-- 5. PRESERVED REAL SITE EXECUTION GALLERY -->
            <?php if (!empty($site_imgs)): ?>
            <section class="ts-sec">
                <div class="ts-kicker">Actual Field Execution</div>
                <h2 class="ts-h2">Real Building Installations</h2>
                <p class="ts-lead">Click any site photograph to inspect full resolution.</p>
                <div class="ts-gallery">
                    <?php foreach (array_slice($site_imgs, 0, 8) as $idx => $url): ?>
                        <div class="ts-gal-item" onclick="tsOpenLightbox('<?php echo esc_url($url); ?>')">
                            <img src="<?php echo esc_url($url); ?>" alt="Techno Services Building Installation <?php echo $idx + 1; ?>" width="640" height="420" loading="lazy" decoding="async" />
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <!-- 6. TRUSTED INFRASTRUCTURE CLIENTELE -->
            <section class="ts-sec">
                <div class="ts-kicker">Developers, Hospitality &amp; Institutions</div>
                <h2 class="ts-h2">Trusted by Leading Developers &amp; Institutions</h2>
                <div class="ts-clients">
                    <?php
                    $infra_clients = ['ITC Sonar', 'Infosys', 'Wipro', 'Taj Bengal', 'The Westin', 'Novotel', 'Radisson', 'Hyatt Regency', 'Ambuja Realty', 'PS Group', 'Forum Group', 'Alcove Realty', 'Primarc', 'Hiland Greens', 'Olympia Real Estate', 'Sterling Group', 'Uniworld City', 'RPSG K12', 'MES Panagarh', 'Govt. of West Bengal'];
                    foreach ($infra_clients as $c) echo '<span class="ts-chip">' . esc_html($c) . '</span>';
                    ?>
                </div>
            </section>
        </div>

        <!-- CASE STUDY MODAL -->
        <div class="ts-modal-bg" id="tsCaseModal" onclick="if(event.target===this) tsCloseCaseStudy()">
            <div class="ts-modal">
                <button type="button" class="ts-modal-close" onclick="tsCloseCaseStudy()" aria-label="Close">&times;</button>
                <span class="ts-badge" id="tsCsSector">Sector</span>
                <h3 id="tsCsTitle">Project Title</h3>
                <p id="tsCsScope"></p>
                <table class="ts-spec-table">
                    <tr><td>Location</td><td id="tsCsLoc"></td></tr>
                    <tr><td>Application</td><td id="tsCsApp"></td></tr>
                    <tr><td>OEM Partner</td><td id="tsCsOem"></td></tr>
                    <tr><td>Engineering Impact</td><td id="tsCsImpact"></td></tr>
                </table>
                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                    <a id="tsCsQuote" href="#" class="ts-btn">Request Similar System Quote</a>
                    <a id="tsCsProd" href="#" class="ts-btn ts-btn-ghost">View Product Category →</a>
                </div>
            </div>
        </div>

        <!-- LIGHTBOX MODAL -->
        <div class="ts-modal-bg" id="tsLightbox" onclick="this.classList.remove('open')">
            <div style="max-width:900px;width:95%;position:relative;">
                <img id="tsLbImg" src="" alt="Site Photo" style="width:100%;max-height:85vh;object-fit:contain;border-radius:12px;box-shadow:0 20px 60px rgba(0,0,0,0.5);" />
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    // --- HOMEPAGE (ID: 6) ---
    if (is_page(6)) {
        ob_start(); ?>
        <div class="ts-wrap">
            <div class="ts-sec ts-kpi-band">
                <div class="ts-kicker" style="color:#7EA4BC;">Engineering Excellence Since 2007</div>
                <h2 class="ts-h2" style="color:#fff;">Pumping, Water Treatment, Automation &amp; Smart Solar Systems</h2>
                <div class="ts-grid-4" style="margin:24px 0 28px;">
                    <div><div class="ts-kpi-num">40+</div><div class="ts-kpi-lbl">Years Collective Expertise</div></div>
                    <div><div class="ts-kpi-num">₹30.6 Cr</div><div class="ts-kpi-lbl">FY 2023–24 Revenue</div></div>
                    <div><div class="ts-kpi-num">23+</div><div class="ts-kpi-lbl">Enterprise &amp; Govt Clients</div></div>
                    <div><div class="ts-kpi-num">100%</div><div class="ts-kpi-lbl">Concept to Commissioning &amp; O&amp;M Support</div></div>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                    <a href="https://www.technoservicesengineering.com/infrastructure/" class="ts-btn">Explore Infrastructure</a>
                    <a href="https://www.technoservicesengineering.com/renewable-energy-products/" class="ts-btn ts-btn-eco">Smart Water &amp; Solar</a>
                    <button type="button" class="ts-btn ts-btn-outline" onclick="tsOpenModal('AMC / Energy Audit')">Request AMC / Energy Audit</button>
                </div>
            </div>
        </div>
        <?php
        return $content . ob_get_clean();
    }

    // --- ABOUT US (ID: 2166) ---
    if (is_page(2166)) {
        ob_start(); ?>
        <div class="ts-wrap">
            <div class="ts-eco-hero" style="background:linear-gradient(130deg,#1B2228 0%,#0f2942 58%,#31607D 135%);">
                <div class="ts-kicker" style="color:#C9A472;">Est. 2007 • Kolkata HQ, Guwahati &amp; Maheshtala Works</div>
                <h1 class="ts-h2" style="color:#fff;margin:0 0 12px;">Trusted Pumping &amp; Water Engineering Across Eastern &amp; North-East India</h1>
                <p class="ts-lead" style="color:#E5DFD5;margin:0;">For nearly two decades, Techno Services has helped factories, power plants, buildings, and communities run reliable, energy-saving pumping and water systems—from initial design to commissioning and ongoing care.</p>
            </div>
            <div class="ts-sec">
                <div class="ts-kicker">Our Journey • 40+ Years Collective Expertise</div>
                <h2 class="ts-h2">Our Journey (2007 – 2024)</h2>
                <p class="ts-lead">From a focused engineering venture to a ₹30+ Crore multidisciplinary solution provider across Pumping, Water Treatment, Automation, and Renewable Energy.</p>
                <div class="ts-timeline">
                    <div class="ts-mile"><div class="ts-mile-yr">2007</div><div class="ts-mile-txt">Founded by Mr. Nilanjan Das as a specialized engineering solution provider.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2009</div><div class="ts-mile-txt">Incorporated as Techno Services Engineering Systems Pvt. Ltd.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2015</div><div class="ts-mile-txt">Expanded into customized water treatment &amp; pumping automation systems.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2016</div><div class="ts-mile-txt">Breakthrough HT submersible pumping order for Tata Steel.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2018</div><div class="ts-mile-txt">Opened Guwahati branch office to drive North-East India expansion.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2022</div><div class="ts-mile-txt">Established dedicated manufacturing facility for renewable energy products.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2024</div><div class="ts-mile-txt">Crossed ₹30 Crore annual revenue milestone (₹3,061.59 Lacs).</div></div>
                </div>
            </div>

            <div class="ts-sec ts-chart-box">
                <div class="ts-kicker" style="color:#7EA4BC;">Financial Performance (Hover Bars for YoY Growth)</div>
                <h2 class="ts-h2">Steady Growth Over the Years (INR Lacs)</h2>
                <p class="ts-lead">2.45× revenue expansion over 5 years backed by industrial, infrastructure, and sustainable water projects.</p>
                <div class="ts-bars">
                    <div class="ts-bar-col"><span class="ts-bar-tip">Baseline Year</span><div class="ts-bar-val">1,250.91</div><div class="ts-bar" style="height:41%;"></div><div class="ts-bar-lbl">2019–20</div></div>
                    <div class="ts-bar-col"><span class="ts-bar-tip">+4.6% YoY</span><div class="ts-bar-val">1,307.94</div><div class="ts-bar" style="height:43%;"></div><div class="ts-bar-lbl">2020–21</div></div>
                    <div class="ts-bar-col"><span class="ts-bar-tip">+20.0% YoY</span><div class="ts-bar-val">1,568.90</div><div class="ts-bar" style="height:51%;"></div><div class="ts-bar-lbl">2021–22</div></div>
                    <div class="ts-bar-col"><span class="ts-bar-tip">+34.1% YoY</span><div class="ts-bar-val">2,104.19</div><div class="ts-bar" style="height:69%;"></div><div class="ts-bar-lbl">2022–23</div></div>
                    <div class="ts-bar-col"><span class="ts-bar-tip">+45.5% YoY</span><div class="ts-bar-val">3,061.59</div><div class="ts-bar" style="height:100%;"></div><div class="ts-bar-lbl">2023–24</div></div>
                </div>
            </div>

            <div class="ts-sec">
                <div class="ts-kicker">Trusted Across Sectors</div>
                <h2 class="ts-h2">Organizations We Work With</h2>
                <div class="ts-clients">
                    <?php
                    $clients = ['Tata Steel', 'ITC Limited', 'IndianOil (IOCL)', 'Oil India', 'NTPC', 'Larsen & Toubro (L&T)', 'Shapoorji Pallonji', 'Dalmia Bharat Cement', 'Wipro', 'Infosys', 'Novotel', 'The Westin', 'Taj Bengal', 'Radisson', 'Hyatt Regency', 'Ambuja Realty', 'PS Group', 'Forum Group', 'Alcove Realty', 'Primarc', 'Sterling Group', 'Uniworld City', 'Govt. of West Bengal (Dept. of Education)'];
                    foreach ($clients as $c) echo '<span class="ts-chip">' . esc_html($c) . '</span>';
                    ?>
                </div>
            </div>
        </div>
        <?php
        return $content . ob_get_clean();
    }

    // --- RENEWABLE ENERGY / SMART WATER & SUSTAINABILITY (ID: 1925) ---
    if (is_page(1925)) {
        ob_start(); ?>
        <div class="ts-wrap">
            <div class="ts-eco-hero">
                <div class="ts-kicker">Smart Water &amp; Sustainability Division</div>
                <h1 class="ts-h2" style="color:#fff;">Solar Drinking Water Systems — Clean Water Without Grid Power</h1>
                <p class="ts-lead">Simple, solar-powered drinking water plants built for rural communities, green buildings, schools, and remote sites—with zero grid power or battery hassles.</p>
            </div>
            <div class="ts-sec">
                <div class="ts-kicker">Core Philosophy</div>
                <h2 class="ts-h2">The 5 R's of Sustainability</h2>
                <div class="ts-grid-5">
                    <div class="ts-card"><span class="ts-badge ts-badge-green">01</span><h3>Respect</h3><p>Treating water and renewable energy as finite, vital resources in every system design.</p></div>
                    <div class="ts-card"><span class="ts-badge ts-badge-green">02</span><h3>Reduce</h3><p>Minimizing power consumption and carbon footprint through IE5 &amp; solar-driven pumping.</p></div>
                    <div class="ts-card"><span class="ts-badge ts-badge-green">03</span><h3>Reuse</h3><p>Designing modular treatment and filtration systems for multi-cycle water utility.</p></div>
                    <div class="ts-card"><span class="ts-badge ts-badge-green">04</span><h3>Recycle</h3><p>Closing the water loop via STP, ETP, and greywater recovery plants.</p></div>
                    <div class="ts-card"><span class="ts-badge ts-badge-green">05</span><h3>Replenish</h3><p>Restoring groundwater and community reserves through rainwater harvesting.</p></div>
                </div>
            </div>
            <div class="ts-sec">
                <div class="ts-kicker">Flagship Installations</div>
                <h2 class="ts-h2">Executed Solar Water Projects</h2>
                <div class="ts-grid-2">
                    <div class="ts-card"><span class="ts-badge ts-badge-green">DST / NBIRT Supported</span><h3>Community Water Supply Scheme — Paruldanga, Bolpur</h3><p>Integrated rainwater harvesting, Solar PV pumping, and solar-powered filtration delivering clean, off-grid drinking water.</p></div>
                    <div class="ts-card"><span class="ts-badge ts-badge-green">India's First</span><h3>Seasonal TDS-Controlled Solar System — Ambassa, Tripura</h3><p>Pioneering solar-powered water treatment plant engineered with automated seasonal TDS control for consistent potable water quality.</p></div>
                </div>
            </div>
            <div class="ts-sec">
                <div class="ts-kicker">Built for Everyone Involved</div>
                <h2 class="ts-h2">Why Choose Solar Water Systems?</h2>
                <div class="ts-tabs" data-ts-tab-group="stakeholders">
                    <button type="button" class="ts-tab ts-tab-eco active" data-tab="users">For End Users</button>
                    <button type="button" class="ts-tab ts-tab-eco" data-tab="builders">For Builders &amp; Developers</button>
                    <button type="button" class="ts-tab ts-tab-eco" data-tab="designers">For Architects &amp; Designers</button>
                </div>
                <div data-ts-tab-panels="stakeholders">
                    <div class="ts-card" data-panel="users"><h3>Lower OPEX &amp; Off-Grid Reliability</h3><p>Drastically reduced electricity bills via solar PV pumping, automated TDS stability, and low-maintenance modular filtration.</p></div>
                    <div class="ts-card ts-hidden" data-panel="builders"><h3>Green Building Compliance &amp; Carbon Credits</h3><p>Accelerates IGBC/GRIHA green building certification, strengthens ESG reporting, and unlocks Carbon Credit ecosystem value.</p></div>
                    <div class="ts-card ts-hidden" data-panel="designers"><h3>Modular, Space-Efficient Engineering</h3><p>Compact solar pumping and rainwater-integrated treatment footprints that slot cleanly into modern infrastructure master plans.</p></div>
                </div>
            </div>
            <div class="ts-sec">
                <div class="ts-kicker">R&amp;D Pipeline</div>
                <h2 class="ts-h2">Coming Soon: Portable Solar Water Purifier</h2>
                <div class="ts-card" style="border-left:4px solid #356B65;">
                    <h3>Sustainable Off-Grid Purification</h3>
                    <p style="margin-bottom:14px;">A compact, solar-powered portable water purifier engineered with reusable and biodegradable modular filters—eliminating single-use plastic waste in field environments.</p>
                    <div class="ts-clients">
                        <span class="ts-chip">Trekkers &amp; Eco-Tourists</span>
                        <span class="ts-chip">Defence Personnel</span>
                        <span class="ts-chip">Disaster Relief Teams</span>
                        <span class="ts-chip">Rural Communities</span>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return $content . ob_get_clean();
    }

    // --- INDUSTRIAL (ID: 2708) ---
    if (is_page(2708)) {
        ob_start(); ?>
        <div class="ts-wrap">
            <div class="ts-sec">
                <div class="ts-kicker">Additional Industrial Reference</div>
                <h2 class="ts-h2">Oil &amp; Gas Installation</h2>
                <div class="ts-grid-2">
                    <div class="ts-card">
                        <span class="ts-badge">Oil &amp; Gas • Guwahati</span>
                        <h3>Indian Oil Corporation Ltd. (IOCL)</h3>
                        <p><strong>Application:</strong> 485 HP barge-mounted river water intake pumping system.<br><strong>OEM Partners:</strong> SAM Turbo &amp; Greaves.</p>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return $content . ob_get_clean();
    }

    return $content;
}, 99);

// 5. Global Retention Dock + Interactive JS + Dead "Click Here" Button Fixer
add_action('wp_footer', function () {
    ?>
    <div class="ts-dock" aria-label="Quick Client Support">
        <button type="button" class="ts-dock-btn" onclick="tsOpenModal('Quick Enquiry / AMC')">⚡ Quick Enquiry / AMC</button>
    </div>

    <div class="ts-modal-bg" id="tsModal" onclick="if(event.target===this) tsCloseModal()">
        <div class="ts-modal">
            <button type="button" class="ts-modal-close" onclick="tsCloseModal()" aria-label="Close">&times;</button>
            <h3 id="tsModalTitle">Techno Services Desk</h3>
            <p>Fast-track support for existing clients (O&amp;M / AMC) and new case-specific engineering enquiries.</p>
            <div class="ts-quick-links">
                <a class="ts-quick-item" href="tel:+919831690211">📞 Call Service &amp; Sales Desk <span>+91 98316 90211 | 033 3510 1659</span></a>
                <a class="ts-quick-item" id="tsModalMail" href="mailto:enquiry@technoservicesengineering.com?subject=Project%20%2F%20AMC%20Enquiry">✉️ Email Engineering Desk <span>enquiry@technoservicesengineering.com</span></a>
                <a class="ts-quick-item" href="https://www.technoservicesengineering.com/energy-audits/">⚙️ Book a Pumping Energy Audit <span>Identify power savings &amp; IE5 upgrade ROI</span></a>
                <a class="ts-quick-item" href="https://www.technoservicesengineering.com/contact-us/">📍 Office Locations &amp; Contact Form <span>Kolkata HQ &amp; Guwahati Branch</span></a>
            </div>
        </div>
    </div>

    <script>
    function tsOpenModal(ctx){
        var t = document.getElementById('tsModalTitle');
        var m = document.getElementById('tsModalMail');
        if (ctx && t) t.textContent = ctx;
        if (ctx && m) m.href = 'mailto:enquiry@technoservicesengineering.com?subject=' + encodeURIComponent('Enquiry: ' + ctx);
        document.getElementById('tsModal').classList.add('open');
    }
    function tsCloseModal(){ document.getElementById('tsModal').classList.remove('open'); }

    function tsOpenCaseStudy(p){
        document.getElementById('tsCsSector').textContent = p.sector;
        document.getElementById('tsCsTitle').textContent = p.client;
        document.getElementById('tsCsScope').textContent = p.scope;
        document.getElementById('tsCsLoc').textContent = p.location;
        document.getElementById('tsCsApp').textContent = p.app;
        document.getElementById('tsCsOem').textContent = p.oem;
        document.getElementById('tsCsImpact').textContent = p.impact;
        document.getElementById('tsCsQuote').href = 'mailto:enquiry@technoservicesengineering.com?subject=' + encodeURIComponent('Similar System Quote: ' + p.app + ' (' + p.client + ' Reference)');
        document.getElementById('tsCsProd').href = p.prod_url;
        document.getElementById('tsCaseModal').classList.add('open');
    }
    function tsCloseCaseStudy(){ document.getElementById('tsCaseModal').classList.remove('open'); }

    function tsOpenLightbox(src){
        document.getElementById('tsLbImg').src = src;
        document.getElementById('tsLightbox').classList.add('open');
    }

    // Filterable Grids
    document.querySelectorAll('[data-ts-filter-group]').forEach(function(group){
        var list = document.querySelector('[data-ts-filter-list="' + group.dataset.tsFilterGroup + '"]');
        if (!list) return;
        group.querySelectorAll('button').forEach(function(btn){
            btn.addEventListener('click', function(){
                group.querySelectorAll('button').forEach(function(b){ b.classList.remove('active'); });
                btn.classList.add('active');
                var f = btn.dataset.filter;
                list.querySelectorAll('[data-cat]').forEach(function(card){
                    card.classList.toggle('ts-hidden', f !== 'all' && card.dataset.cat !== f);
                });
            });
        });
    });

    // Live Search on Infrastructure Portfolio
    var searchEl = document.getElementById('tsInfraSearch');
    if (searchEl) {
        searchEl.addEventListener('input', function(){
            var q = this.value.trim().toLowerCase();
            document.querySelectorAll('[data-ts-filter-list="infra-grid"] [data-search]').forEach(function(card){
                card.classList.toggle('ts-hidden', q !== '' && card.dataset.search.indexOf(q) === -1);
            });
        });
    }

    // Tab Switchers
    document.querySelectorAll('[data-ts-tab-group]').forEach(function(group){
        var panels = document.querySelector('[data-ts-tab-panels="' + group.dataset.tsTabGroup + '"]');
        if (!panels) return;
        group.querySelectorAll('button').forEach(function(btn){
            btn.addEventListener('click', function(){
                group.querySelectorAll('button').forEach(function(b){ b.classList.remove('active'); });
                btn.classList.add('active');
                var t = btn.dataset.tab;
                panels.querySelectorAll('[data-panel]').forEach(function(p){
                    p.classList.toggle('ts-hidden', p.dataset.panel !== t);
                });
            });
        });
    });

    // IE5 / VFD Energy Savings Calculator
    (function(){
        var hp = document.getElementById('tsHp'), hrs = document.getElementById('tsHrs'), rate = document.getElementById('tsRate');
        if (!hp || !hrs || !rate) return;
        function recalc(){
            var h = parseFloat(hp.value), hr = parseFloat(hrs.value), r = parseFloat(rate.value);
            document.getElementById('tsHpVal').textContent = h + ' HP';
            document.getElementById('tsHrsVal').textContent = hr + ' hrs/day';
            document.getElementById('tsRateVal').textContent = '₹' + r.toFixed(1) + ' / kWh';
            var kwhYr = h * 0.746 * hr * 365 * 0.28;
            var inrYr = Math.round(kwhYr * r);
            var co2Yr = (kwhYr * 0.00082).toFixed(1);
            document.getElementById('tsSaveKwh').textContent = Math.round(kwhYr).toLocaleString('en-IN') + ' kWh/yr';
            document.getElementById('tsSaveInr').textContent = '₹' + inrYr.toLocaleString('en-IN');
            document.getElementById('tsSaveCo2').textContent = co2Yr + ' Tonnes CO₂';
        }
        [hp, hrs, rate].forEach(function(el){ el.addEventListener('input', recalc); });
        recalc();
    })();

    // Global Safety Net: Fix any dead "#" or empty "Click Here" Elementor buttons site-wide (e.g. on /industrial/)
    document.querySelectorAll('a, button').forEach(function(el){
        var txt = (el.textContent || '').trim().toLowerCase();
        var href = (el.getAttribute('href') || '').trim();
        if (txt === 'click here' && (!href || href === '#' || href.indexOf('javascript:') === 0)) {
            el.addEventListener('click', function(e){
                e.preventDefault();
                tsOpenModal('Project Details & Enquiry');
            });
        }
    });
    </script>
    <?php
});

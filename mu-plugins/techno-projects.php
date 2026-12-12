<?php
/**
 * Plugin Name: Techno Services Projects Hub & Industrial Rebuild
 * Description: Replaces Lorem Ipsum on /projects/ (ID 1659) with a unified 14-project interactive hub and rebuilds /industrial/ (ID 2708) with working Case Study modals, Slurry/Heavy-Duty calculator, and header fixes.
 */

if (!defined('ABSPATH')) exit;

function ts_get_all_projects_data() {
    $base = 'https://www.technoservicesengineering.com';
    return [
        // --- INDUSTRIAL (5) ---
        [
            'id' => 'tata-steel-bokaro', 'vertical' => 'industrial', 'cat' => 'mining', 'sector' => 'Mining • De-Watering',
            'client' => 'Tata Steel', 'location' => 'West Bokaro',
            'app' => 'Pontoon-Mounted 650 HP HT Submersible System', 'oem' => 'Aqua Machineries',
            'oem_url' => "$base/aqua-machineries-pvt-ltd/", 'app_url' => "$base/mine-de-watering/",
            'scope' => 'Complete pontoon-mounted high-head mine de-watering station with 650 HP HT Submersible pump engineered for heavy monsoon pit surges.',
            'impact' => 'Uninterrupted open-cast mining operations with corrosion-resistant metallurgy and remote level protection.'
        ],
        [
            'id' => 'ntpc-barh', 'vertical' => 'industrial', 'cat' => 'power', 'sector' => 'Power • Ash Handling',
            'client' => 'National Thermal Power Corp. (NTPC)', 'location' => 'Barh',
            'app' => 'Ash Handling Plant — Pump + Gearbox-Fluid Coupling & Motor', 'oem' => 'SAM Turbo',
            'oem_url' => "$base/sam-turbo-industry-pvt-ltd/", 'app_url' => "$base/slurry/",
            'scope' => 'Integrated heavy-duty ash slurry pump skid complete with helical gearbox, shock-absorbing fluid coupling, and industrial drive motor.',
            'impact' => 'Extended wear-part intervals against abrasive fly-ash slurry with soft-start torque protection.'
        ],
        [
            'id' => 'jindal-power-tamnar', 'vertical' => 'industrial', 'cat' => 'power', 'sector' => 'Power • Slurry Transfer',
            'client' => 'Jindal Power Ltd.', 'location' => 'Tamnar',
            'app' => 'High-Chrome Ash Slurry Transfer Pump', 'oem' => 'SAM Turbo',
            'oem_url' => "$base/sam-turbo-industry-pvt-ltd/", 'app_url' => "$base/slurry/",
            'scope' => 'Supply and commissioning of high-chrome wet-end slurry transfer pumps engineered for continuous thermal power station ash disposal.',
            'impact' => 'High-efficiency solids handling with simplified back-pullout maintenance.'
        ],
        [
            'id' => 'ntpc-bongaigaon', 'vertical' => 'industrial', 'cat' => 'intake', 'sector' => 'Power • River Intake',
            'client' => 'National Thermal Power Corp. (NTPC)', 'location' => 'Bongaigaon, Assam',
            'app' => 'Dead Water Salvaging — External Submersible Intake System', 'oem' => 'Aqua Machineries',
            'oem_url' => "$base/aqua-machineries-pvt-ltd/", 'app_url' => "$base/intake/",
            'scope' => 'Specialized submersible pumping system installed outside the intake well to salvage dead-storage river water during lean dry-season levels.',
            'impact' => 'Guaranteed raw water continuity for power generation even at extreme low-river levels.'
        ],
        [
            'id' => 'iocl-guwahati', 'vertical' => 'industrial', 'cat' => 'oil-gas', 'sector' => 'Oil & Gas • River Intake',
            'client' => 'Indian Oil Corporation Ltd. (IOCL)', 'location' => 'Guwahati, Assam',
            'app' => '485 HP Barge-Mounted River Water Intake System', 'oem' => 'SAM Turbo & Greaves',
            'oem_url' => "$base/sam-turbo-industry-pvt-ltd/", 'app_url' => "$base/intake/",
            'scope' => 'Custom-engineered 485 HP barge-mounted river water intake pumping station built to withstand Brahmaputra seasonal level variations and silt loads.',
            'impact' => '24×7 refinery raw water security with silt-resistant hydraulics and modular barge stability.'
        ],

        // --- INFRASTRUCTURE (7) ---
        [
            'id' => 'hiland-greens', 'vertical' => 'infrastructure', 'cat' => 'real-estate', 'sector' => 'Real Estate Township',
            'client' => 'Hiland Greens', 'location' => 'Maheshtala, Kolkata',
            'app' => 'Water Treatment Plant — 40 m³/hr', 'oem' => 'Ion Exchange',
            'oem_url' => "$base/ion-exchange/", 'app_url' => "$base/wtp/",
            'scope' => 'Supply, installation & commissioning of 40 m³/hr potable water treatment plant serving a multi-tower residential township.',
            'impact' => 'Consistent IS 10500 potable water quality with automated backwash and low chemical consumption.'
        ],
        [
            'id' => 'olympia-beaumont', 'vertical' => 'infrastructure', 'cat' => 'real-estate', 'sector' => 'Real Estate',
            'client' => 'Olympia Real Estate (Aqua Beaumont)', 'location' => 'Tangra, Kolkata',
            'app' => 'Water Treatment Plant — 10 m³/hr', 'oem' => 'Ion Exchange',
            'oem_url' => "$base/ion-exchange/", 'app_url' => "$base/wtp/",
            'scope' => 'Compact 10 m³/hr filtration and softening plant tailored for urban residential utility spaces.',
            'impact' => 'Eliminates iron staining and hardness scaling across domestic plumbing.'
        ],
        [
            'id' => 'primarc-southwinds', 'vertical' => 'infrastructure', 'cat' => 'real-estate', 'sector' => 'Real Estate',
            'client' => 'Primarc Southwinds', 'location' => 'Sonarpur, Kolkata',
            'app' => 'Centralised Hydro-Pneumatic Booster System', 'oem' => 'Grundfos',
            'oem_url' => "$base/grundfos/", 'app_url' => "$base/hydropneumatic-systems/",
            'scope' => 'VFD-controlled multi-pump hydro-pneumatic booster station delivering constant pressure across high-rise towers.',
            'impact' => 'Up to 35% electrical energy reduction with whisper-quiet operation.'
        ],
        [
            'id' => 'itc-sonar', 'vertical' => 'infrastructure', 'cat' => 'hospitality', 'sector' => 'Luxury Hospitality',
            'client' => 'ITC Sonar', 'location' => 'Kolkata, West Bengal',
            'app' => 'IE5 Smart Hydro-Pneumatic System', 'oem' => 'Grundfos',
            'oem_url' => "$base/grundfos/", 'app_url' => "$base/hydropneumatic-systems/",
            'scope' => 'Ultra-premium IE5 permanent-magnet motor pumping upgrade for 5-star hospitality water distribution.',
            'impact' => 'Zero pressure fluctuation at peak occupancy with verified Green Hotel energy savings.'
        ],
        [
            'id' => 'infosys-newtown', 'vertical' => 'infrastructure', 'cat' => 'commercial', 'sector' => 'IT & Commercial',
            'client' => 'Infosys Business Center', 'location' => 'New Town, Kolkata',
            'app' => 'Integrated HVAC & PHE Pumping Systems', 'oem' => 'Grundfos',
            'oem_url' => "$base/grundfos/", 'app_url' => "$base/hvac-pumps/",
            'scope' => 'Precision chilled-water HVAC circulation and public health engineering (PHE) pumping infrastructure.',
            'impact' => 'High-reliability continuous operation engineered for enterprise IT campuses.'
        ],
        [
            'id' => 'rpsg-k12', 'vertical' => 'infrastructure', 'cat' => 'education', 'sector' => 'Institutional & Education',
            'client' => 'RPSG K12 School', 'location' => 'Taratola, Kolkata',
            'app' => 'HVAC, Fire-Fighting & PHE Pumping Suite', 'oem' => 'Grundfos',
            'oem_url' => "$base/grundfos/", 'app_url' => "$base/pumping/",
            'scope' => 'Single-window mechanical utility package integrating HVAC, life-safety fire pumps, and domestic PHE water supply.',
            'impact' => 'Unified maintenance, rapid commissioning, and full statutory safety compliance.'
        ],
        [
            'id' => 'mes-panagarh', 'vertical' => 'infrastructure', 'cat' => 'govt', 'sector' => 'Defence & Government',
            'client' => 'MES Panagarh', 'location' => 'Panagarh, West Bengal',
            'app' => '1,200 KLD Sewage Treatment Plant (STP)', 'oem' => 'Ion Exchange',
            'oem_url' => "$base/ion-exchange/", 'app_url' => "$base/etp-stp/",
            'scope' => 'Large-scale 1,200 KLD customized STP for Military Engineer Services with biological treatment and tertiary recycling.',
            'impact' => 'Enables sustainable non-potable water reuse across the defence garrison.'
        ],

        // --- SMART WATER & SOLAR (2) ---
        [
            'id' => 'paruldanga-bolpur', 'vertical' => 'solar', 'cat' => 'solar', 'sector' => 'Smart Water • Solar PV',
            'client' => 'Community Water Supply Scheme (DST / NBIRT)', 'location' => 'Paruldanga, Bolpur',
            'app' => 'Rainwater Harvesting + Solar PV Pumping & Filtration', 'oem' => 'Techno Services Renewable',
            'oem_url' => "$base/renewable-energy-products/", 'app_url' => "$base/renewable-energy-products/",
            'scope' => 'Decentralized off-grid drinking water station combining rainwater harvesting, solar PV pumping, and solar filtration.',
            'impact' => 'Zero-emission community potable water access supported by DST / NBIRT.'
        ],
        [
            'id' => 'ambassa-tripura', 'vertical' => 'solar', 'cat' => 'solar', 'sector' => 'Smart Water • Solar TDS',
            'client' => 'Ambassa Solar Water System', 'location' => 'Ambassa, Tripura',
            'app' => 'India\'s First Seasonal TDS-Controlled Solar System', 'oem' => 'Techno Services Renewable',
            'oem_url' => "$base/renewable-energy-products/", 'app_url' => "$base/renewable-energy-products/",
            'scope' => 'Pioneering solar-powered water treatment plant engineered with automated seasonal TDS control.',
            'impact' => 'Consistent, mineral-balanced potable water year-round powered entirely by solar energy.'
        ]
    ];
}

// 1. Scoped CSS + Header Visibility Fix for /projects/ (1659) and /industrial/ (2708)
add_action('wp_head', function () {
    if (!is_page([1659, 2708])) return;
    ?>
    <style>
        .site-header, .ast-primary-header-bar {
            background: rgba(255,255,255,0.98) !important;
            box-shadow: 0 2px 16px rgba(15,23,42,0.07) !important;
            position: relative !important;
            z-index: 60 !important;
        }
        .site-header *, .ast-primary-header-bar * { color: #0f172a !important; }
        .ts-nav-highlight > a { color: #0f766e !important; }
        .entry-header, .ast-single-post-title { display: none !important; }
        .ast-separate-container .ast-article-single,
        .ast-separate-container #primary { background: transparent !important; padding: 0 !important; margin: 0 auto !important; box-shadow: none !important; }

        .tsp-wrap { max-width: 1220px; margin: 26px auto 64px; padding: 0 20px; font-family: inherit; color: #1e293b; box-sizing: border-box; }
        .tsp-wrap * { box-sizing: border-box; }
        .tsp-subnav { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 10px 14px; margin-bottom: 24px; box-shadow: 0 4px 14px rgba(15,23,42,0.04); }
        .tsp-subnav-lbl { font-size: 11.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; color: #64748b; margin-right: 6px; padding: 0 6px; }
        .tsp-pill { font-size: 13px; font-weight: 600; color: #334155 !important; text-decoration: none !important; padding: 7px 14px; border-radius: 999px; background: #f8fafc; border: 1px solid #e2e8f0; transition: all .2s; }
        .tsp-pill:hover, .tsp-pill.active { background: #0284c7; color: #fff !important; border-color: #0284c7; }

        .tsp-hero {
            position: relative; overflow: hidden; border-radius: 22px; padding: 60px 44px; margin-bottom: 44px; color: #fff;
            background: linear-gradient(128deg, #0b1120 0%, #1e293b 55%, #0369a1 130%);
            box-shadow: 0 24px 60px rgba(15,23,42,0.22);
        }
        .tsp-hero-ind { background: linear-gradient(128deg, #0b1120 0%, #1e293b 52%, #b45309 135%); }
        .tsp-hero::before {
            content: ""; position: absolute; inset: 0; opacity: 0.13; pointer-events: none;
            background-image: linear-gradient(rgba(255,255,255,0.22) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.22) 1px, transparent 1px);
            background-size: 36px 36px;
        }
        .tsp-hero-inner { position: relative; z-index: 2; max-width: 880px; }
        .tsp-kicker { text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px; font-weight: 800; color: #38bdf8; margin-bottom: 12px; }
        .tsp-hero-ind .tsp-kicker { color: #fbbf24; }
        .tsp-hero h1 { font-size: clamp(32px, 4.4vw, 50px); font-weight: 800; line-height: 1.12; margin: 0 0 16px; color: #fff; letter-spacing: -0.025em; }
        .tsp-hero p { font-size: 16.5px; line-height: 1.7; color: #e2e8f0; margin: 0 0 26px; max-width: 740px; }
        .tsp-hbadges { display: flex; flex-wrap: wrap; gap: 9px; margin-bottom: 28px; }
        .tsp-hbadge { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.22); backdrop-filter: blur(8px); color: #f8fafc; font-size: 12.5px; font-weight: 600; padding: 6px 14px; border-radius: 999px; }

        .tsp-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 52px; }
        .tsp-kpi { background: #fff; border: 1px solid #e2e8f0; border-top: 4px solid #0284c7; border-radius: 14px; padding: 22px; box-shadow: 0 6px 18px rgba(15,23,42,0.04); }
        .tsp-kpi-amber { border-top-color: #d97706; }
        .tsp-kpi-val { font-size: 28px; font-weight: 800; color: #0f172a; line-height: 1.15; margin-bottom: 6px; }
        .tsp-kpi-lbl { font-size: 13px; color: #64748b; font-weight: 600; }

        .tsp-card-top { height: 11px; background: linear-gradient(90deg, #0284c7, #38bdf8); }
        .tsp-card-top.industrial { background: linear-gradient(90deg, #b45309, #f59e0b); }
        .tsp-card-top.solar { background: linear-gradient(90deg, #065f46, #10b981); }

        .tsp-regions { display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); gap: 14px; }
        .tsp-reg { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; text-align: center; }
        .tsp-reg strong { display: block; font-size: 16px; color: #0f172a; margin-bottom: 4px; }
        .tsp-reg span { font-size: 12.5px; color: #64748b; }
    </style>
    <?php
}, 32);

// 2. Render /projects/ (1659) and /industrial/ (2708)
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    $pid = get_queried_object_id();
    if (!in_array($pid, [1659, 2708], true)) return $content;

    $base = 'https://www.technoservicesengineering.com';
    $all = ts_get_all_projects_data();

    // --- MASTER PROJECTS HUB (ID: 1659) ---
    if ($pid === 1659) {
        ob_start(); ?>
        <div class="tsp-wrap">
            <nav class="tsp-subnav" aria-label="Projects Navigation">
                <span class="tsp-subnav-lbl">Projects Portfolio:</span>
                <a href="<?php echo esc_url("$base/projects/"); ?>" class="tsp-pill active">All Projects Hub</a>
                <a href="<?php echo esc_url("$base/industrial/"); ?>" class="tsp-pill">Industrial Division</a>
                <a href="<?php echo esc_url("$base/infrastructure/"); ?>" class="tsp-pill">Infrastructure Division</a>
                <a href="<?php echo esc_url("$base/renewable-energy-products/"); ?>" class="tsp-pill">Smart Water &amp; Solar</a>
            </nav>

            <section class="tsp-hero">
                <div class="tsp-hero-inner">
                    <div class="tsp-kicker">Executed Engineering Portfolio • 2007 – Present</div>
                    <h1>Engineered Installations Across Heavy Industry, Infrastructure &amp; Smart Water</h1>
                    <p>Explore 14 flagship references across Power, Mining, Oil &amp; Gas, Luxury Hospitality, IT Campuses, Defence, and Solar Water—engineered from concept to commissioning across Eastern and North-East India.</p>
                    <div class="tsp-hbadges">
                        <span class="tsp-hbadge">650 HP HT Mine De-Watering</span>
                        <span class="tsp-hbadge">485 HP Barge River Intake</span>
                        <span class="tsp-hbadge">1,200 KLD Defence STP</span>
                        <span class="tsp-hbadge">India's 1st Solar TDS Plant</span>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:12px;">
                        <a href="#tsp-explorer" class="ts-btn">Browse All 14 Projects ↓</a>
                        <a href="<?php echo esc_url("$base/industrial/"); ?>" class="ts-btn" style="background:#d97706;">Industrial Division →</a>
                        <a href="<?php echo esc_url("$base/infrastructure/"); ?>" class="ts-btn ts-btn-eco">Infrastructure Division →</a>
                    </div>
                </div>
            </section>

            <section class="tsp-kpis">
                <div class="tsp-kpi"><div class="tsp-kpi-val">₹30.6 Cr</div><div class="tsp-kpi-lbl">FY 2023–24 Revenue Milestone</div></div>
                <div class="tsp-kpi tsp-kpi-amber"><div class="tsp-kpi-val">6 States</div><div class="tsp-kpi-lbl">WB • Odisha • Jharkhand • Bihar • Assam • Tripura</div></div>
                <div class="tsp-kpi"><div class="tsp-kpi-val">23+</div><div class="tsp-kpi-lbl">Enterprise &amp; PSU Clients</div></div>
                <div class="tsp-kpi" style="border-top-color:#0f766e;"><div class="tsp-kpi-val">100%</div><div class="tsp-kpi-lbl">Concept-to-Commissioning &amp; O&amp;M</div></div>
            </section>

            <section class="ts-sec" id="tsp-explorer">
                <div class="ts-kicker">Interactive Master Portfolio</div>
                <h2 class="ts-h2">Filter &amp; Inspect Executed Projects</h2>
                <p class="ts-lead">Switch between verticals or search by client, state, OEM, or application. Click any project to view full technical scope and request a similar proposal.</p>

                <div class="ts-toolbar">
                    <div class="ts-tabs" data-ts-filter-group="master-projects">
                        <button type="button" class="ts-tab active" data-filter="all">All Projects (14)</button>
                        <button type="button" class="ts-tab" data-filter="industrial">Industrial (5)</button>
                        <button type="button" class="ts-tab" data-filter="infrastructure">Infrastructure (7)</button>
                        <button type="button" class="ts-tab ts-tab-eco" data-filter="solar">Smart Water &amp; Solar (2)</button>
                    </div>
                    <input type="search" class="ts-search" id="tspMasterSearch" placeholder="Search Tata, NTPC, IOCL, ITC, STP..." aria-label="Search all projects" />
                </div>

                <div class="ts-grid-3" data-ts-filter-list="master-projects">
                    <?php foreach ($all as $p):
                        $json = htmlspecialchars(wp_json_encode($p), ENT_QUOTES, 'UTF-8');
                    ?>
                    <article class="ts-card" style="padding:0;overflow:hidden;" data-cat="<?php echo esc_attr($p['vertical']); ?>" data-search="<?php echo esc_attr(strtolower($p['client'].' '.$p['location'].' '.$p['app'].' '.$p['oem'].' '.$p['sector'])); ?>">
                        <div class="tsp-card-top <?php echo esc_attr($p['vertical']); ?>"></div>
                        <div class="ts-proj-body">
                            <span class="ts-badge <?php echo $p['vertical']==='solar' ? 'ts-badge-green' : ($p['vertical']==='industrial' ? 'ts-badge-amber' : ''); ?>"><?php echo esc_html($p['sector']); ?></span>
                            <h3><?php echo esc_html($p['client']); ?></h3>
                            <div class="ts-proj-meta">
                                <div><strong>Location:</strong> <?php echo esc_html($p['location']); ?></div>
                                <div><strong>Application:</strong> <?php echo esc_html($p['app']); ?></div>
                                <div><strong>OEM Partner:</strong> <?php echo esc_html($p['oem']); ?></div>
                            </div>
                            <div class="ts-proj-actions">
                                <button type="button" class="ts-btn" style="padding:9px 15px;font-size:13px;" onclick='tspOpenCase(<?php echo $json; ?>)'>View Case Study →</button>
                                <a href="<?php echo esc_url($p['app_url']); ?>" style="font-size:13px;font-weight:600;color:#0284c7;text-decoration:none;">Application</a>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="ts-sec">
                <div class="ts-kicker">Execution Footprint</div>
                <h2 class="ts-h2">Serving Eastern &amp; North-East India</h2>
                <div class="tsp-regions">
                    <div class="tsp-reg"><strong>West Bengal</strong><span>Kolkata HQ • Panagarh • Bolpur</span></div>
                    <div class="tsp-reg"><strong>Assam</strong><span>Guwahati Branch • Bongaigaon</span></div>
                    <div class="tsp-reg"><strong>Jharkhand &amp; Odisha</strong><span>West Bokaro • Tamnar Belt</span></div>
                    <div class="tsp-reg"><strong>Bihar</strong><span>NTPC Barh Power Belt</span></div>
                    <div class="tsp-reg"><strong>Tripura</strong><span>Ambassa Solar TDS Plant</span></div>
                </div>
            </section>
        </div>
        <?php
        echo tsp_render_case_modal();
        return ob_get_clean();
    }

    // --- INDUSTRIAL FULL REBUILD (ID: 2708) ---
    $ind_projects = array_values(array_filter($all, function ($x) { return $x['vertical'] === 'industrial'; }));
    ob_start(); ?>
    <div class="tsp-wrap">
        <nav class="tsp-subnav" aria-label="Projects Navigation">
            <span class="tsp-subnav-lbl">Projects Portfolio:</span>
            <a href="<?php echo esc_url("$base/projects/"); ?>" class="tsp-pill">All Projects Hub</a>
            <a href="<?php echo esc_url("$base/industrial/"); ?>" class="tsp-pill active">Industrial Division</a>
            <a href="<?php echo esc_url("$base/infrastructure/"); ?>" class="tsp-pill">Infrastructure Division</a>
            <a href="<?php echo esc_url("$base/renewable-energy-products/"); ?>" class="tsp-pill">Smart Water &amp; Solar</a>
        </nav>

        <section class="tsp-hero tsp-hero-ind">
            <div class="tsp-hero-inner">
                <div class="tsp-kicker">Heavy Industry Division • Power • Mining • Oil &amp; Gas • Steel</div>
                <h1>Mission-Critical Industrial Pumping, Slurry &amp; Drive Systems</h1>
                <p>Engineered for India's toughest process environments—from 650 HP HT mine de-watering pontoons at Tata Steel and 485 HP barge intakes at IOCL to high-chrome ash slurry trains at NTPC and Jindal Power.</p>
                <div class="tsp-hbadges">
                    <span class="tsp-hbadge">Up to 650 HP HT Submersibles</span>
                    <span class="tsp-hbadge">485 HP Barge-Mounted Intakes</span>
                    <span class="tsp-hbadge">27% High-Chrome Ash Slurry</span>
                    <span class="tsp-hbadge">Gearbox + Fluid Coupling Skids</span>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                    <a href="#tsp-ind-grid" class="ts-btn" style="background:#d97706;">Explore Industrial Projects ↓</a>
                    <a href="#tsp-slurry-calc" class="ts-btn ts-btn-outline">Launch Preliminary Duty Estimator</a>
                    <button type="button" class="ts-btn" onclick="tsOpenModal('Industrial Engineering RFQ')">Speak to Industrial Desk</button>
                </div>
            </div>
        </section>

        <section class="tsp-kpis">
            <div class="tsp-kpi tsp-kpi-amber"><div class="tsp-kpi-val">650 HP</div><div class="tsp-kpi-lbl">Tata Steel HT Submersible</div></div>
            <div class="tsp-kpi tsp-kpi-amber"><div class="tsp-kpi-val">485 HP</div><div class="tsp-kpi-lbl">IOCL Guwahati Barge Intake</div></div>
            <div class="tsp-kpi tsp-kpi-amber"><div class="tsp-kpi-val">NTPC &amp; JPL</div><div class="tsp-kpi-lbl">Ash Handling &amp; Dead-Water Salvage</div></div>
            <div class="tsp-kpi tsp-kpi-amber"><div class="tsp-kpi-val">24×7</div><div class="tsp-kpi-lbl">Continuous Process Duty</div></div>
        </section>

        <section class="ts-sec" id="tsp-ind-grid">
            <div class="ts-kicker" style="color:#d97706;">Verified Heavy-Industry References</div>
            <h2 class="ts-h2">Executed Industrial Installations</h2>
            <p class="ts-lead">Filter by sector or click any installation to inspect full engineering scope, OEM hardware, and request a tailored system proposal.</p>

            <div class="ts-toolbar">
                <div class="ts-tabs" data-ts-filter-group="ind-projects">
                    <button type="button" class="ts-tab active" data-filter="all">All Industrial (5)</button>
                    <button type="button" class="ts-tab" data-filter="mining">Mining</button>
                    <button type="button" class="ts-tab" data-filter="power">Power &amp; Ash</button>
                    <button type="button" class="ts-tab" data-filter="oil-gas">Oil &amp; Gas</button>
                    <button type="button" class="ts-tab" data-filter="intake">River Intake</button>
                </div>
                <input type="search" class="ts-search" id="tspIndSearch" placeholder="Search Tata, NTPC, Jindal, IOCL..." aria-label="Search industrial projects" />
            </div>

            <div class="ts-grid-3" data-ts-filter-list="ind-projects">
                <?php foreach ($ind_projects as $p):
                    $json = htmlspecialchars(wp_json_encode($p), ENT_QUOTES, 'UTF-8');
                ?>
                <article class="ts-card" style="padding:0;overflow:hidden;" data-cat="<?php echo esc_attr($p['cat']); ?>" data-search="<?php echo esc_attr(strtolower($p['client'].' '.$p['location'].' '.$p['app'].' '.$p['oem'].' '.$p['sector'])); ?>">
                    <div class="tsp-card-top industrial"></div>
                    <div class="ts-proj-body">
                        <span class="ts-badge ts-badge-amber"><?php echo esc_html($p['sector']); ?></span>
                        <h3><?php echo esc_html($p['client']); ?></h3>
                        <div class="ts-proj-meta">
                            <div><strong>Location:</strong> <?php echo esc_html($p['location']); ?></div>
                            <div><strong>Application:</strong> <?php echo esc_html($p['app']); ?></div>
                            <div><strong>OEM Partner:</strong> <?php echo esc_html($p['oem']); ?></div>
                        </div>
                        <div class="ts-proj-actions">
                            <button type="button" class="ts-btn" style="padding:9px 15px;font-size:13px;background:#d97706;" onclick='tspOpenCase(<?php echo $json; ?>)'>View Case Study →</button>
                            <a href="<?php echo esc_url($p['oem_url']); ?>" style="font-size:13px;font-weight:600;color:#b45309;text-decoration:none;">OEM Specs</a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- INTERACTIVE HEAVY-DUTY / SLURRY POWER CALCULATOR -->
        <section class="ts-sec ts-calc-box" id="tsp-slurry-calc">
            <div>
                <div class="ts-kicker" style="color:#fbbf24;">Preliminary Industrial Duty Estimator (Indicative Only)</div>
                <h2 class="ts-h2" style="color:#fff;">Slurry &amp; High-Head Duty-Point Estimator</h2>
                <p style="color:#cbd5e1;font-size:15px;line-height:1.65;margin-bottom:24px;">Configure flow, total dynamic head, and slurry specific gravity (1.0 for river water up to 1.8 for dense ash/mineral slurry) to estimate required shaft power and HT/LT motor rating.</p>
                <div class="ts-slider-row"><div class="ts-slider-hdr"><label for="tspQ">Flow Rate (m³/hr)</label><span id="tspQv">450 m³/hr</span></div><input type="range" id="tspQ" class="ts-range" min="50" max="3000" step="25" value="450" /></div>
                <div class="ts-slider-row"><div class="ts-slider-hdr"><label for="tspH">Total Dynamic Head (m)</label><span id="tspHv">80 m</span></div><input type="range" id="tspH" class="ts-range" min="15" max="300" step="5" value="80" /></div>
                <div class="ts-slider-row" style="margin-bottom:0;"><div class="ts-slider-hdr"><label for="tspSG">Fluid Specific Gravity (SG)</label><span id="tspSGv">1.25 (Ash Slurry)</span></div><input type="range" id="tspSG" class="ts-range" min="1.0" max="1.8" step="0.05" value="1.25" /></div>
            </div>
            <div class="ts-calc-out">
                <div style="font-size:12.5px;text-transform:uppercase;letter-spacing:0.1em;color:#94a3b8;font-weight:700;">Recommended Industrial Motor Rating</div>
                <div class="ts-calc-big" id="tspOutHp" style="color:#fbbf24;">260 HP</div>
                <div style="font-size:14px;color:#cbd5e1;margin-bottom:18px;" id="tspOutDet">Shaft Power: 170.3 kW • Voltage Class: LT / 3.3kV HT</div>
                <button type="button" class="ts-btn" style="width:100%;background:#d97706;" onclick="tsOpenModal('Industrial Pump RFQ: ' + document.getElementById('tspOutHp').textContent + ' (' + document.getElementById('tspQv').textContent + ' @ ' + document.getElementById('tspHv').textContent + ')')">Send Duty Point to Industrial Desk →</button>
            </div>
        </section>

        <section class="ts-sec">
            <div class="ts-kicker" style="color:#d97706;">Industrial Clientele</div>
            <h2 class="ts-h2">Trusted by Core-Sector Leaders</h2>
            <div class="ts-clients">
                <?php
                $ind_clients = ['Tata Steel', 'NTPC Limited', 'IndianOil (IOCL)', 'Jindal Power Ltd.', 'Oil India', 'Dalmia Bharat Cement', 'Larsen & Toubro (L&T)', 'Shapoorji Pallonji'];
                foreach ($ind_clients as $c) echo '<span class="ts-chip">' . esc_html($c) . '</span>';
                ?>
            </div>
        </section>
    </div>
    <?php
    echo tsp_render_case_modal();
    return ob_get_clean();
}, 100);

function tsp_render_case_modal() {
    ob_start(); ?>
    <div class="ts-modal-bg" id="tspCaseModal" onclick="if(event.target===this) tspCloseCase()">
        <div class="ts-modal">
            <button type="button" class="ts-modal-close" onclick="tspCloseCase()" aria-label="Close">&times;</button>
            <span class="ts-badge" id="tspCsSector">Sector</span>
            <h3 id="tspCsTitle">Client</h3>
            <p id="tspCsScope"></p>
            <table class="ts-spec-table">
                <tr><td>Location</td><td id="tspCsLoc"></td></tr>
                <tr><td>Application</td><td id="tspCsApp"></td></tr>
                <tr><td>OEM Partner</td><td id="tspCsOem"></td></tr>
                <tr><td>Engineering Impact</td><td id="tspCsImpact"></td></tr>
            </table>
            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                <a id="tspCsQuote" href="#" class="ts-btn">Request Similar System Quote</a>
                <a id="tspCsAppUrl" href="#" class="ts-btn ts-btn-ghost">Explore Application →</a>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

// 3. Interactive JS for Case Modals, Live Search & Slurry Calculator
add_action('wp_footer', function () {
    if (!is_page([1659, 2708])) return;
    ?>
    <script>
    function tspOpenCase(p){
        document.getElementById('tspCsSector').textContent = p.sector;
        document.getElementById('tspCsTitle').textContent = p.client;
        document.getElementById('tspCsScope').textContent = p.scope;
        document.getElementById('tspCsLoc').textContent = p.location;
        document.getElementById('tspCsApp').textContent = p.app;
        document.getElementById('tspCsOem').textContent = p.oem;
        document.getElementById('tspCsImpact').textContent = p.impact;
        document.getElementById('tspCsQuote').href = 'mailto:enquiry@technoservicesengineering.com?subject=' + encodeURIComponent('Similar System Quote: ' + p.app + ' (' + p.client + ' Reference)');
        document.getElementById('tspCsAppUrl').href = p.app_url;
        document.getElementById('tspCaseModal').classList.add('open');
    }
    function tspCloseCase(){ document.getElementById('tspCaseModal').classList.remove('open'); }

    // Live Search Binding
    [['tspMasterSearch', 'master-projects'], ['tspIndSearch', 'ind-projects']].forEach(function(pair){
        var inp = document.getElementById(pair[0]);
        if (!inp) return;
        inp.addEventListener('input', function(){
            var q = this.value.trim().toLowerCase();
            document.querySelectorAll('[data-ts-filter-list="' + pair[1] + '"] [data-search]').forEach(function(card){
                card.classList.toggle('ts-hidden', q !== '' && card.dataset.search.indexOf(q) === -1);
            });
        });
    });

    // Industrial Slurry / Heavy-Duty Calculator
    (function(){
        var q = document.getElementById('tspQ'), h = document.getElementById('tspH'), sg = document.getElementById('tspSG');
        if (!q || !h || !sg) return;
        function recalc(){
            var Q = parseFloat(q.value), H = parseFloat(h.value), SG = parseFloat(sg.value);
            document.getElementById('tspQv').textContent = Q + ' m³/hr';
            document.getElementById('tspHv').textContent = H + ' m';
            document.getElementById('tspSGv').textContent = SG.toFixed(2) + (SG <= 1.05 ? ' (Raw Water)' : (SG <= 1.35 ? ' (Ash Slurry)' : ' (Heavy Mineral Slurry)'));
            var eff = SG > 1.1 ? 0.68 : 0.76;
            var shaftKw = ((Q * H * SG) / 367) / eff;
            var recHp = Math.ceil((shaftKw * 1.15) / 0.746 / 10) * 10;
            var vClass = recHp >= 250 ? 'HT (3.3 kV / 6.6 kV Recommended)' : 'LT (415V Industrial)';
            document.getElementById('tspOutHp').textContent = Math.max(20, recHp) + ' HP';
            document.getElementById('tspOutDet').textContent = 'Shaft Power: ' + shaftKw.toFixed(1) + ' kW • Voltage Class: ' + vClass;
        }
        [q, h, sg].forEach(function(el){ el.addEventListener('input', recalc); });
        recalc();
    })();
    </script>
    <?php
}, 38);

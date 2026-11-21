<?php
/**
 * Plugin Name: Techno Services Interactive & Retention Suite
 * Description: Adds interactive project explorer, animated KPIs, Smart Water division, SEO schema, nav link, and client retention dock on top of Astra + Elementor.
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

// 2. Add "Smart Water" to Primary Navigation Menu for visibility
add_filter('wp_nav_menu_items', function ($items, $args) {
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        if (strpos($items, 'renewable-energy-products') === false) {
            $items .= '<li class="menu-item ts-nav-highlight"><a href="https://www.technoservicesengineering.com/renewable-energy-products/" class="menu-link">Smart Water &amp; Solar</a></li>';
        }
    }
    return $items;
}, 20, 2);

// 3. SEO Organization Schema + Scoped Styles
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
        /* Nav Highlight */
        .ts-nav-highlight > a { color: #0f766e !important; font-weight: 700 !important; }

        /* Core Layout */
        .ts-wrap { max-width: 1180px; margin: 48px auto; padding: 0 20px; font-family: inherit; color: #1e293b; box-sizing: border-box; }
        .ts-wrap * { box-sizing: border-box; }
        .ts-sec { margin-bottom: 56px; }
        .ts-kicker { text-transform: uppercase; letter-spacing: 0.12em; font-size: 12px; font-weight: 700; color: #0284c7; margin-bottom: 8px; }
        .ts-h2 { font-size: 30px; font-weight: 700; color: #0f172a; margin: 0 0 14px; line-height: 1.25; }
        .ts-lead { font-size: 16px; line-height: 1.7; color: #475569; max-width: 820px; margin: 0 0 28px; }
        .ts-grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 22px; }
        .ts-grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
        .ts-grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; }
        .ts-grid-5 { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; }

        /* Cards */
        .ts-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 14px rgba(15,23,42,0.04); transition: transform .2s ease, box-shadow .2s ease; }
        .ts-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(15,23,42,0.09); }
        .ts-card h3 { font-size: 18px; font-weight: 700; color: #0f172a; margin: 0 0 10px; }
        .ts-card p { font-size: 14.5px; line-height: 1.6; color: #475569; margin: 0; }
        .ts-badge { display: inline-block; background: #e0f2fe; color: #0369a1; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 999px; margin-bottom: 10px; }
        .ts-badge-green { background: #dcfce7; color: #15803d; }

        /* KPI Strip */
        .ts-kpi-band { background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%); color: #fff; border-radius: 14px; padding: 36px 28px; }
        .ts-kpi-num { font-size: 36px; font-weight: 800; color: #38bdf8; line-height: 1.1; margin-bottom: 6px; }
        .ts-kpi-lbl { font-size: 13.5px; color: #cbd5e1; font-weight: 500; }
        .ts-btn { display: inline-block; background: #0284c7; color: #fff !important; text-decoration: none !important; font-weight: 600; font-size: 14px; padding: 11px 20px; border-radius: 8px; border: none; cursor: pointer; transition: background .2s; }
        .ts-btn:hover { background: #0369a1; }
        .ts-btn-eco { background: #0f766e; }
        .ts-btn-eco:hover { background: #115e59; }
        .ts-btn-outline { background: transparent; border: 1.5px solid #38bdf8; color: #38bdf8 !important; }
        .ts-btn-outline:hover { background: rgba(56,189,248,0.12); }

        /* Interactive Filter Pills & Tabs */
        .ts-tabs { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 24px; }
        .ts-tab { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; padding: 8px 16px; border-radius: 999px; font-size: 13.5px; font-weight: 600; cursor: pointer; transition: all .2s; }
        .ts-tab.active, .ts-tab:hover { background: #0284c7; color: #ffffff; border-color: #0284c7; }
        .ts-tab-eco.active, .ts-tab-eco:hover { background: #0f766e; border-color: #0f766e; }
        .ts-hidden { display: none !important; }

        /* Timeline */
        .ts-timeline { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        .ts-mile { background: #f8fafc; border-left: 4px solid #0284c7; padding: 18px; border-radius: 0 10px 10px 0; transition: background .2s; }
        .ts-mile:hover { background: #f0f9ff; }
        .ts-mile-yr { font-size: 22px; font-weight: 800; color: #0284c7; margin-bottom: 6px; }
        .ts-mile-txt { font-size: 14px; line-height: 1.55; color: #334155; }

        /* Interactive Revenue Chart */
        .ts-chart-box { background: #0f172a; color: #f8fafc; border-radius: 14px; padding: 32px 24px; }
        .ts-chart-box .ts-h2 { color: #ffffff; }
        .ts-chart-box .ts-lead { color: #cbd5e1; }
        .ts-bars { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; height: 250px; padding-top: 32px; border-bottom: 1px solid #334155; }
        .ts-bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; height: 100%; justify-content: flex-end; position: relative; cursor: pointer; }
        .ts-bar-val { font-size: 13px; font-weight: 700; color: #38bdf8; margin-bottom: 8px; text-align: center; }
        .ts-bar { width: 100%; max-width: 72px; background: linear-gradient(180deg, #38bdf8 0%, #0284c7 100%); border-radius: 6px 6px 0 0; transition: transform .2s, filter .2s; }
        .ts-bar-col:hover .ts-bar { filter: brightness(1.15); transform: scaleY(1.03); transform-origin: bottom; }
        .ts-bar-tip { position: absolute; top: 0; background: #1e293b; color: #e2e8f0; border: 1px solid #38bdf8; font-size: 11.5px; padding: 4px 8px; border-radius: 6px; opacity: 0; pointer-events: none; transition: opacity .2s; white-space: nowrap; }
        .ts-bar-col:hover .ts-bar-tip { opacity: 1; }
        .ts-bar-lbl { font-size: 13px; color: #cbd5e1; margin-top: 10px; font-weight: 600; }

        /* Client Chips */
        .ts-clients { display: flex; flex-wrap: wrap; gap: 10px; }
        .ts-chip { background: #f1f5f9; border: 1px solid #e2e8f0; color: #1e293b; font-size: 13.5px; font-weight: 600; padding: 8px 14px; border-radius: 8px; }

        /* Sustainability Banner */
        .ts-eco-hero { background: linear-gradient(135deg, #064e3b 0%, #0f766e 100%); color: #ffffff; border-radius: 14px; padding: 40px 32px; margin-bottom: 40px; }
        .ts-eco-hero .ts-kicker { color: #6ee7b7; }
        .ts-eco-hero .ts-h2 { color: #ffffff; font-size: 34px; }
        .ts-eco-hero .ts-lead { color: #d1fae5; margin-bottom: 0; }

        /* Retention Floating Dock & Modal */
        .ts-dock { position: fixed; right: 20px; bottom: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; align-items: flex-end; }
        .ts-dock-btn { background: #0f172a; color: #fff !important; border: 1px solid rgba(255,255,255,0.15); border-radius: 999px; padding: 11px 18px; font-size: 13.5px; font-weight: 600; text-decoration: none !important; box-shadow: 0 8px 20px rgba(15,23,42,0.25); cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: transform .2s, background .2s; }
        .ts-dock-btn:hover { transform: translateY(-2px); background: #0284c7; }
        .ts-dock-primary { background: #0284c7; }
        .ts-modal-bg { position: fixed; inset: 0; background: rgba(15,23,42,0.65); z-index: 10000; display: none; align-items: center; justify-content: center; padding: 20px; }
        .ts-modal-bg.open { display: flex; }
        .ts-modal { background: #fff; border-radius: 14px; max-width: 460px; width: 100%; padding: 28px; position: relative; box-shadow: 0 20px 50px rgba(15,23,42,0.3); }
        .ts-modal h3 { margin: 0 0 8px; font-size: 22px; color: #0f172a; }
        .ts-modal p { margin: 0 0 18px; font-size: 14px; color: #475569; }
        .ts-modal-close { position: absolute; top: 14px; right: 16px; background: none; border: none; font-size: 24px; color: #64748b; cursor: pointer; }
        .ts-quick-links { display: grid; gap: 10px; }
        .ts-quick-item { display: block; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none !important; color: #0f172a !important; font-weight: 600; font-size: 14px; transition: border-color .2s, background .2s; }
        .ts-quick-item:hover { border-color: #0284c7; background: #f0f9ff; }
        .ts-quick-item span { display: block; font-size: 12.5px; font-weight: 400; color: #64748b; margin-top: 2px; }
    </style>
    <?php
});

// 4. Interactive Content Injection by Page ID
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;

    // --- HOMEPAGE (ID: 6): Executive KPI Strip + Interactive Project Explorer ---
    if (is_page(6)) {
        ob_start(); ?>
        <div class="ts-wrap">
            <div class="ts-sec ts-kpi-band">
                <div class="ts-kicker" style="color:#38bdf8;">Engineering Excellence Since 2007</div>
                <h2 class="ts-h2" style="color:#fff;">Pumping, Water Treatment, Automation &amp; Smart Solar Systems</h2>
                <div class="ts-grid-4" style="margin:24px 0 28px;">
                    <div><div class="ts-kpi-num" data-ts-count="40" data-ts-suffix="+">40+</div><div class="ts-kpi-lbl">Years Collective Expertise</div></div>
                    <div><div class="ts-kpi-num" data-ts-count="30.6" data-ts-prefix="₹" data-ts-suffix=" Cr">₹30.6 Cr</div><div class="ts-kpi-lbl">FY 2023–24 Revenue</div></div>
                    <div><div class="ts-kpi-num" data-ts-count="23" data-ts-suffix="+">23+</div><div class="ts-kpi-lbl">Enterprise &amp; Govt Clients</div></div>
                    <div><div class="ts-kpi-num" data-ts-count="100" data-ts-suffix="%">100%</div><div class="ts-kpi-lbl">Turnkey SITC &amp; O&amp;M Support</div></div>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                    <a href="https://www.technoservicesengineering.com/renewable-energy-products/" class="ts-btn ts-btn-eco">Explore Smart Water &amp; Solar</a>
                    <a href="https://www.technoservicesengineering.com/about-us/" class="ts-btn ts-btn-outline">View Growth &amp; Milestones</a>
                    <button type="button" class="ts-btn" onclick="tsOpenModal()">Request AMC / Energy Audit</button>
                </div>
            </div>

            <div class="ts-sec">
                <div class="ts-kicker">Interactive Portfolio</div>
                <h2 class="ts-h2">Featured Installations Across Sectors</h2>
                <div class="ts-tabs" data-ts-filter-group="home-projects">
                    <button type="button" class="ts-tab active" data-filter="all">All Sectors</button>
                    <button type="button" class="ts-tab" data-filter="industrial">Industrial</button>
                    <button type="button" class="ts-tab" data-filter="infrastructure">Infrastructure</button>
                    <button type="button" class="ts-tab ts-tab-eco" data-filter="solar">Smart Water &amp; Solar</button>
                </div>
                <div class="ts-grid-3" data-ts-filter-list="home-projects">
                    <div class="ts-card" data-cat="industrial"><span class="ts-badge">Mining • West Bokaro</span><h3>Tata Steel</h3><p>Pontoon-mounted 650 HP HT Submersible mine de-watering system (Aqua Machineries).</p></div>
                    <div class="ts-card" data-cat="industrial"><span class="ts-badge">Oil &amp; Gas • Guwahati</span><h3>IndianOil (IOCL)</h3><p>485 HP barge-mounted river water intake pumping system (SAM Turbo &amp; Greaves).</p></div>
                    <div class="ts-card" data-cat="infrastructure"><span class="ts-badge">Hospitality • Kolkata</span><h3>ITC Sonar</h3><p>High-efficiency IE5 Hydro-pneumatic centralized pumping system (Grundfos).</p></div>
                    <div class="ts-card" data-cat="infrastructure"><span class="ts-badge">IT / Commercial • New Town</span><h3>Infosys Business Center</h3><p>Turnkey HVAC &amp; PHE pumping infrastructure (Grundfos).</p></div>
                    <div class="ts-card" data-cat="infrastructure"><span class="ts-badge">Defence • Panagarh</span><h3>MES Panagarh</h3><p>1,200 KLD Sewage Treatment Plant (STP) turnkey execution (Ion Exchange).</p></div>
                    <div class="ts-card" data-cat="solar"><span class="ts-badge ts-badge-green">Solar Water • Tripura</span><h3>Ambassa Solar System</h3><p>India's first seasonal TDS-controlled solar-powered potable water treatment plant.</p></div>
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
            <div class="ts-sec">
                <div class="ts-kicker">Our Journey • 40+ Years Collective Expertise</div>
                <h2 class="ts-h2">Corporate Milestones (2007 – 2024)</h2>
                <p class="ts-lead">From a focused engineering venture to a ₹30+ Crore multidisciplinary solution provider across Pumping, Water Treatment, Automation, and Renewable Energy.</p>
                <div class="ts-timeline">
                    <div class="ts-mile"><div class="ts-mile-yr">2007</div><div class="ts-mile-txt">Founded by Mr. Nilanjan Das as a specialized engineering solution provider.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2009</div><div class="ts-mile-txt">Incorporated as Techno Services Engineering Systems Pvt. Ltd.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2015</div><div class="ts-mile-txt">Expanded into turnkey water treatment &amp; pumping automation systems.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2016</div><div class="ts-mile-txt">Breakthrough HT submersible pumping order for Tata Steel.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2018</div><div class="ts-mile-txt">Opened Guwahati branch office to drive North-East India expansion.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2022</div><div class="ts-mile-txt">Established dedicated manufacturing facility for renewable energy products.</div></div>
                    <div class="ts-mile"><div class="ts-mile-yr">2024</div><div class="ts-mile-txt">Crossed ₹30 Crore annual revenue milestone (₹3,061.59 Lacs).</div></div>
                </div>
            </div>

            <div class="ts-sec ts-chart-box">
                <div class="ts-kicker" style="color:#38bdf8;">Financial Performance (Hover Bars for YoY Growth)</div>
                <h2 class="ts-h2">Consistent Revenue Growth (INR Lacs)</h2>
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
                <h2 class="ts-h2">Key Clientele</h2>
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
                <h2 class="ts-h2">Solar-Powered Water Systems &amp; Carbon Credit Ecosystem</h2>
                <p class="ts-lead">Engineering decentralized, zero-emission water infrastructure built around solar PV pumping, rainwater harvesting, and green building compliance.</p>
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
                    <div class="ts-card">
                        <span class="ts-badge ts-badge-green">DST / NBIRT Supported</span>
                        <h3>Community Water Supply Scheme — Paruldanga, Bolpur</h3>
                        <p>Integrated rainwater harvesting, Solar PV pumping, and solar-powered filtration delivering clean, off-grid drinking water to the local community.</p>
                    </div>
                    <div class="ts-card">
                        <span class="ts-badge ts-badge-green">India's First</span>
                        <h3>Seasonal TDS-Controlled Solar System — Ambassa, Tripura</h3>
                        <p>Pioneering solar-powered water treatment plant engineered with automated seasonal TDS control for consistent potable water quality year-round.</p>
                    </div>
                </div>
            </div>

            <div class="ts-sec">
                <div class="ts-kicker">Interactive Stakeholder Value</div>
                <h2 class="ts-h2">How Smart Water Delivers ROI</h2>
                <div class="ts-tabs" data-ts-tab-group="stakeholders">
                    <button type="button" class="ts-tab ts-tab-eco active" data-tab="users">For End Users</button>
                    <button type="button" class="ts-tab ts-tab-eco" data-tab="builders">For Builders &amp; Developers</button>
                    <button type="button" class="ts-tab ts-tab-eco" data-tab="designers">For Architects &amp; Designers</button>
                </div>
                <div data-ts-tab-panels="stakeholders">
                    <div class="ts-card" data-panel="users"><h3>Lower OPEX &amp; Off-Grid Reliability</h3><p>Drastically reduced electricity bills via solar PV pumping, automated TDS stability, and low-maintenance modular filtration built for long-term community and commercial reliability.</p></div>
                    <div class="ts-card ts-hidden" data-panel="builders"><h3>Green Building Compliance &amp; Carbon Credits</h3><p>Accelerates IGBC/GRIHA green building certification, strengthens ESG reporting, and positions projects for Carbon Credit ecosystem participation.</p></div>
                    <div class="ts-card ts-hidden" data-panel="designers"><h3>Modular, Space-Efficient Engineering</h3><p>Compact solar pumping and rainwater-integrated treatment footprints that slot cleanly into modern residential, hospitality, and institutional master plans.</p></div>
                </div>
            </div>

            <div class="ts-sec">
                <div class="ts-kicker">R&amp;D Pipeline</div>
                <h2 class="ts-h2">Upcoming Product: Portable Solar Water Purifier</h2>
                <div class="ts-card" style="border-left:4px solid #0f766e;">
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

    // --- INFRASTRUCTURE (ID: 2740) ---
    if (is_page(2740)) {
        ob_start(); ?>
        <div class="ts-wrap">
            <div class="ts-sec">
                <div class="ts-kicker">Additional Infrastructure References</div>
                <h2 class="ts-h2">Notable Commercial &amp; Institutional Installations</h2>
                <div class="ts-grid-2">
                    <div class="ts-card"><span class="ts-badge">Hospitality • Kolkata</span><h3>ITC Sonar</h3><p><strong>Application:</strong> IE5 Hydro-pneumatic pumping system.<br><strong>OEM:</strong> Grundfos.</p></div>
                    <div class="ts-card"><span class="ts-badge">IT / Commercial • New Town</span><h3>Infosys Business Center</h3><p><strong>Application:</strong> HVAC &amp; PHE pumping systems.<br><strong>OEM:</strong> Grundfos.</p></div>
                    <div class="ts-card"><span class="ts-badge">Education • Taratola</span><h3>RPSG K12 School</h3><p><strong>Application:</strong> Integrated HVAC, Fire &amp; PHE pumping.<br><strong>OEM:</strong> Grundfos.</p></div>
                    <div class="ts-card"><span class="ts-badge">Defence / Govt • Panagarh</span><h3>MES Panagarh</h3><p><strong>Application:</strong> 1,200 KLD Sewage Treatment Plant (STP).<br><strong>OEM:</strong> Ion Exchange.</p></div>
                </div>
            </div>
        </div>
        <?php
        return $content . ob_get_clean();
    }

    return $content;
}, 99);

// 5. Site-Wide Client Retention Dock + Interactive JS
add_action('wp_footer', function () {
    ?>
    <div class="ts-dock" aria-label="Quick Client Support">
        <button type="button" class="ts-dock-btn ts-dock-primary" onclick="tsOpenModal()">⚡ Quick Enquiry / AMC</button>
    </div>

    <div class="ts-modal-bg" id="tsModal" onclick="if(event.target===this) tsCloseModal()">
        <div class="ts-modal">
            <button type="button" class="ts-modal-close" onclick="tsCloseModal()" aria-label="Close">&times;</button>
            <h3>Techno Services Desk</h3>
            <p>Fast-track support for existing clients (O&amp;M / AMC) and new turnkey project enquiries.</p>
            <div class="ts-quick-links">
                <a class="ts-quick-item" href="tel:+919831690211">📞 Call Service &amp; Sales Desk <span>+91 98316 90211 | 033 3510 1659</span></a>
                <a class="ts-quick-item" href="mailto:enquiry@technoservicesengineering.com?subject=Project%20%2F%20AMC%20Enquiry">✉️ Email Engineering Desk <span>enquiry@technoservicesengineering.com</span></a>
                <a class="ts-quick-item" href="https://www.technoservicesengineering.com/energy-audits/">⚙️ Book a Pumping Energy Audit <span>Identify power savings &amp; IE5 upgrade ROI</span></a>
                <a class="ts-quick-item" href="https://www.technoservicesengineering.com/contact-us/">📍 Office Locations &amp; Contact Form <span>Kolkata HQ &amp; Guwahati Branch</span></a>
            </div>
        </div>
    </div>

    <script>
    function tsOpenModal(){ document.getElementById('tsModal').classList.add('open'); }
    function tsCloseModal(){ document.getElementById('tsModal').classList.remove('open'); }

    // Interactive Project Filter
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

    // Interactive Stakeholder Tabs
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
    </script>
    <?php
});

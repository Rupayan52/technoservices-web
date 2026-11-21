<?php
/**
 * Plugin Name: Techno Services Site Enhancements
 * Description: Appends corporate milestones, revenue chart, Smart Water & Sustainability division, and installations to existing Astra/Elementor pages.
 */

if (!defined('ABSPATH')) exit;

// 1. One-shot LiteSpeed Cache purge endpoint for Git Bash deploys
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

// 2. Scoped CSS (only loads on target pages)
add_action('wp_head', function () {
    if (!is_page([2166, 1925, 2708, 2740])) return;
    ?>
    <style>
        .ts-wrap { max-width: 1180px; margin: 48px auto; padding: 0 20px; font-family: inherit; color: #1e293b; box-sizing: border-box; }
        .ts-wrap * { box-sizing: border-box; }
        .ts-sec { margin-bottom: 56px; }
        .ts-kicker { text-transform: uppercase; letter-spacing: 0.12em; font-size: 12px; font-weight: 700; color: #0284c7; margin-bottom: 8px; }
        .ts-h2 { font-size: 30px; font-weight: 700; color: #0f172a; margin: 0 0 14px; line-height: 1.25; }
        .ts-lead { font-size: 16px; line-height: 1.7; color: #475569; max-width: 820px; margin: 0 0 28px; }
        .ts-grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
        .ts-grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
        .ts-grid-5 { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; }
        .ts-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px; box-shadow: 0 2px 10px rgba(15,23,42,0.04); }
        .ts-card h3 { font-size: 18px; font-weight: 700; color: #0f172a; margin: 0 0 10px; }
        .ts-card p { font-size: 14.5px; line-height: 1.6; color: #475569; margin: 0; }
        .ts-badge { display: inline-block; background: #e0f2fe; color: #0369a1; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 999px; margin-bottom: 10px; }
        .ts-badge-green { background: #dcfce7; color: #15803d; }

        /* Timeline */
        .ts-timeline { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        .ts-mile { background: #f8fafc; border-left: 4px solid #0284c7; padding: 18px; border-radius: 0 8px 8px 0; }
        .ts-mile-yr { font-size: 22px; font-weight: 800; color: #0284c7; margin-bottom: 6px; }
        .ts-mile-txt { font-size: 14px; line-height: 1.55; color: #334155; }

        /* Revenue Chart */
        .ts-chart-box { background: #0f172a; color: #f8fafc; border-radius: 12px; padding: 32px 24px; }
        .ts-chart-box .ts-h2 { color: #ffffff; }
        .ts-chart-box .ts-lead { color: #cbd5e1; }
        .ts-bars { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; height: 240px; padding-top: 28px; border-bottom: 1px solid #334155; }
        .ts-bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; height: 100%; justify-content: flex-end; }
        .ts-bar-val { font-size: 13px; font-weight: 700; color: #38bdf8; margin-bottom: 8px; text-align: center; }
        .ts-bar { width: 100%; max-width: 72px; background: linear-gradient(180deg, #38bdf8 0%, #0284c7 100%); border-radius: 6px 6px 0 0; transition: opacity .2s; }
        .ts-bar-lbl { font-size: 13px; color: #cbd5e1; margin-top: 10px; font-weight: 600; }

        /* Client Chips */
        .ts-clients { display: flex; flex-wrap: wrap; gap: 10px; }
        .ts-chip { background: #f1f5f9; border: 1px solid #e2e8f0; color: #1e293b; font-size: 13.5px; font-weight: 600; padding: 8px 14px; border-radius: 6px; }

        /* Sustainability Banner */
        .ts-eco-hero { background: linear-gradient(135deg, #064e3b 0%, #0f766e 100%); color: #ffffff; border-radius: 12px; padding: 40px 32px; margin-bottom: 40px; }
        .ts-eco-hero .ts-kicker { color: #6ee7b7; }
        .ts-eco-hero .ts-h2 { color: #ffffff; font-size: 34px; }
        .ts-eco-hero .ts-lead { color: #d1fae5; margin-bottom: 0; }
    </style>
    <?php
});

// 3. Inject sections cleanly after existing Elementor content
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;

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
                <div class="ts-kicker" style="color:#38bdf8;">Financial Performance</div>
                <h2 class="ts-h2">Consistent Revenue Growth (INR Lacs)</h2>
                <p class="ts-lead">Sustained year-on-year growth backed by industrial, infrastructure, and sustainable water projects.</p>
                <div class="ts-bars">
                    <div class="ts-bar-col"><div class="ts-bar-val">1,250.91</div><div class="ts-bar" style="height:41%;"></div><div class="ts-bar-lbl">2019–20</div></div>
                    <div class="ts-bar-col"><div class="ts-bar-val">1,307.94</div><div class="ts-bar" style="height:43%;"></div><div class="ts-bar-lbl">2020–21</div></div>
                    <div class="ts-bar-col"><div class="ts-bar-val">1,568.90</div><div class="ts-bar" style="height:51%;"></div><div class="ts-bar-lbl">2021–22</div></div>
                    <div class="ts-bar-col"><div class="ts-bar-val">2,104.19</div><div class="ts-bar" style="height:69%;"></div><div class="ts-bar-lbl">2022–23</div></div>
                    <div class="ts-bar-col"><div class="ts-bar-val">3,061.59</div><div class="ts-bar" style="height:100%;"></div><div class="ts-bar-lbl">2023–24</div></div>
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

            <div class="ts-sec">
                <div class="ts-kicker">Ecosystem Value</div>
                <h2 class="ts-h2">Value Across Stakeholders</h2>
                <div class="ts-grid-3">
                    <div class="ts-card"><h3>For End Users</h3><p>Lower operating costs, reliable off-grid water availability, and clean drinking water with minimal maintenance.</p></div>
                    <div class="ts-card"><h3>For Builders &amp; Developers</h3><p>Direct alignment with Green Building compliance standards, ESG goals, and potential Carbon Credit generation.</p></div>
                    <div class="ts-card"><h3>For Architects &amp; Designers</h3><p>Modular, space-efficient solar pumping and treatment footprints that integrate seamlessly into modern infrastructure.</p></div>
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

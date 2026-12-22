<?php
/**
 * Plugin Name: Techno Services Interactive Projects Scope Matrix
 * Description: Adds a filterable Engineering Scope & Verified Outcome matrix on /projects/ with photo-ready visual containers.
 */
if (!defined('ABSPATH')) exit;

add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    if (!is_page(['projects', 'executed-projects'])) return $content;

    $items = [
        ['cat' => 'power',      'tag' => 'Mining & Steel',     'title' => '650 HP HT Pontoon-Mounted Mine De-Watering', 'duty' => 'High-Head Abrasive Pit De-Watering (6.6 kV HT)', 'oem' => 'Aqua Machineries • HT Drive Systems', 'outcome' => 'Continuous monsoon-ready pit clearance with corrosion-resistant metallurgy.'],
        ['cat' => 'power',      'tag' => 'Thermal Power',      'title' => 'Abrasive Ash Slurry & River Intake Execution', 'duty' => '24×7 Heavy Slurry & Raw Water Transfer', 'oem' => 'SAM Turbo • Premium Transmission', 'outcome' => '27% high-chrome wet-end reliability with drop-in gearbox & fluid coupling upgrades.'],
        ['cat' => 'oilgas',     'tag' => 'Oil & Gas Refinery', 'title' => '485 HP Barge-Mounted River Water Intake', 'duty' => 'Variable Monsoon Level Raw-Water Extraction', 'oem' => 'Aqua Machineries • SAM Turbo', 'outcome' => 'Uninterrupted refinery raw-water intake engineered for heavy Brahmaputra silt loads.'],
        ['cat' => 'water',      'tag' => 'Defence & Township', 'title' => '1,200 KLD Sewage Treatment & Water Recycling', 'duty' => 'CPCB/NGT Compliant Biological STP & WTP', 'oem' => 'Ion Exchange • Grundfos', 'outcome' => 'Zero-odor treated water recycled directly into HVAC cooling and utility flushing.'],
        ['cat' => 'water',      'tag' => 'Smart Solar Water',  'title' => 'Seasonal TDS-Controlled Solar Potable WTP', 'duty' => 'Off-Grid Solar PV Pumping & Mineral Balancing', 'oem' => 'Techno Services Renewable Division', 'outcome' => 'Year-round safe community potable water independent of erratic grid supply.'],
        ['cat' => 'commercial', 'tag' => 'IT & Hospitality',   'title' => 'IE5 Hydro-Pneumatic & Pumping Energy Audits', 'duty' => 'Variable-Flow HVAC, Chilled Water & Boosters', 'oem' => 'Grundfos • Bharat Bijlee • WEG / Marathon', 'outcome' => 'Audit-verified 20%–35% electrical kWh reduction with 12–18 month retrofit payback.'],
    ];

    ob_start(); ?>
    <style id="ts-proj-mx-css">
        .tspm-wrap{max-width:1220px;margin:40px auto 68px;padding:0 20px;box-sizing:border-box;color:#1E262D}
        .tspm-wrap *{box-sizing:border-box}
        .tspm-k{display:inline-block;font-size:11.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#2E5775;background:rgba(46, 87, 117,.08);border:1px solid rgba(46, 87, 117,.22);padding:6px 14px;border-radius:999px;margin-bottom:10px}
        .tspm-h2{margin:0 0 8px;font-size:clamp(24px,3vw,34px);font-weight:800;color:#1E262D}
        .tspm-sub{margin:0 0 22px;font-size:15px;color:#515355;max-width:780px;line-height:1.6}
        .tspm-tabs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:24px}
        .tspm-tab{padding:9px 16px;border-radius:999px;border:1px solid #D2C9BC;background:#fff;color:#3A3F44;font-size:13px;font-weight:800;cursor:pointer;transition:all .18s}
        .tspm-tab.active,.tspm-tab:hover{background:#2E5775;color:#fff;border-color:#2E5775}
        .tspm-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:18px}
        .tspm-card{background:#fff;border:1px solid #D2C9BC;border-top:4px solid #2E5775;border-radius:16px;padding:22px;box-shadow:0 12px 26px rgba(30, 38, 45,.05);display:flex;flex-direction:column;gap:10px}
        .tspm-card.ts-hide{display:none}
        .tspm-tag{font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#31607D}
        .tspm-card h3{margin:0;font-size:17.5px;font-weight:800;color:#1E262D;line-height:1.3}
        .tspm-meta{font-size:13.3px;color:#515355;line-height:1.5;margin:0}
        .tspm-out{background:#F9F6F0;border-left:3px solid #2E5775;padding:10px 12px;border-radius:8px;font-size:13px;font-weight:700;color:#243442;margin-top:auto}
        .tspm-cta{margin-top:10px;background:none;border:none;padding:0;text-align:left;color:#2E5775;font-size:13px;font-weight:800;cursor:pointer}
    </style>
    <section class="tspm-wrap" id="ts-scope-matrix">
        <div class="tspm-k">Concept to Commissioning • Confidentiality Respected</div>
        <h2 class="tspm-h2">Engineering Scope &amp; Verified Execution Matrix</h2>
        <p class="tspm-sub">Filter our core execution benchmarks by industrial sector. Every system is engineered case-by-case to site hydraulics, fluid chemistry, and plant duty cycles.</p>

        <div class="tspm-tabs" id="tspmTabs">
            <button type="button" class="tspm-tab active" data-f="all">All Divisions</button>
            <button type="button" class="tspm-tab" data-f="power">Power, Mining &amp; Steel</button>
            <button type="button" class="tspm-tab" data-f="oilgas">Oil &amp; Gas</button>
            <button type="button" class="tspm-tab" data-f="water">Water, STP &amp; Solar</button>
            <button type="button" class="tspm-tab" data-f="commercial">Commercial, IT &amp; Audits</button>
        </div>

        <div class="tspm-grid" id="tspmGrid">
            <?php foreach ($items as $it): ?>
                <article class="tspm-card" data-cat="<?php echo esc_attr($it['cat']); ?>">
                    <span class="tspm-tag"><?php echo esc_html($it['tag']); ?></span>
                    <h3><?php echo esc_html($it['title']); ?></h3>
                    <p class="tspm-meta"><strong>Duty Profile:</strong> <?php echo esc_html($it['duty']); ?></p>
                    <p class="tspm-meta"><strong>OEM Ecosystem:</strong> <?php echo esc_html($it['oem']); ?></p>
                    <div class="tspm-out"><?php echo esc_html($it['outcome']); ?></div>
                    <button type="button" class="tspm-cta" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('Similar Case Reference: <?php echo esc_js($it['title']); ?>');}">Discuss a Similar Plant Requirement &rarr;</button>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <script>
    (function(){
        var tabs = document.querySelectorAll('#tspmTabs .tspm-tab');
        var cards = document.querySelectorAll('#tspmGrid .tspm-card');
        tabs.forEach(function(btn){
            btn.addEventListener('click', function(){
                tabs.forEach(function(b){ b.classList.remove('active'); });
                btn.classList.add('active');
                var f = btn.dataset.f;
                cards.forEach(function(c){
                    c.classList.toggle('ts-hide', f !== 'all' && c.dataset.cat !== f);
                });
            });
        });
    })();
    </script>
    <?php return $content . ob_get_clean();
}, 118);

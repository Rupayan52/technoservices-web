<?php
/**
 * Plugin Name: Techno Services Authorized OEM Engineering Support Desk
 * Description: Renders brand-specific, engineer-led consultation blocks on all 7 OEM partner pages (1943, 1945, 1947, 1949, 1951, 1953, 1955) with zero automated self-selection or calculators.
 */
if (!defined('ABSPATH')) exit;

function ts_oem_suite_map() {
    return [
        1943 => [
            'slug'  => 'grundfos',
            'brand' => 'Grundfos India',
            'scope' => 'Authorized Engineering, IE5 Pumping, Hydro-Pneumatic Boosters & Genuine Spares',
            'points' => [
                'Case-by-case hydraulic verification for commercial HVAC, PHE boosters, dosing, and industrial process pumps',
                'Engineer-verified replacement assessment for aging pumps and IE5 energy-upgrade retrofits',
                'Genuine Grundfos spare-part kits, mechanical seals, and local service support from Kolkata & Guwahati',
            ],
        ],
        1945 => [
            'slug'  => 'ion-exchange',
            'brand' => 'Ion Exchange (India)',
            'scope' => 'WTP, High-Recovery RO, DM Plants, ETP & 1,200+ KLD Sewage Treatment',
            'points' => [
                'Process engineering driven strictly by your raw water or effluent lab analysis report',
                'Concept-to-commissioning integration for potable WTPs, industrial RO/DM plants, and CPCB/NGT-compliant STPs',
                'Resins, membranes, specialty water chemicals, and ongoing O&M support across East & NE India',
            ],
        ],
        1947 => [
            'slug'  => 'aqua-machineries',
            'brand' => 'Aqua Machineries',
            'scope' => 'High-Head Mine De-Watering, River Intake & HT Submersible Pumping',
            'points' => [
                'Custom pontoon, barge, vertical turbine, and HT submersible engineering for abrasive and heavy-duty sites',
                'Metallurgy matched case-by-case to silt load, pH, and seasonal water-level variations',
                'Complete mechanical-electrical commissioning and heavy-duty field service support',
            ],
        ],
        1949 => [
            'slug'  => 'sam-turbo',
            'brand' => 'SAM Turbo Industry',
            'scope' => 'Abrasive Slurry, Ash Handling & Heavy Process Centrifugal Pumps',
            'points' => [
                'Application sizing based on verified slurry specific gravity, particle size, and wear profile',
                'High-chrome and corrosion-resistant process pumping engineered for Power, Mining, and Steel utilities',
                'Genuine wear parts, impellers, casings, and mechanical seal support for continuous 24x7 duty',
            ],
        ],
        1951 => [
            'slug'  => 'premium',
            'brand' => 'Premium Transmission',
            'scope' => 'Industrial Gearboxes, Fluid Couplings & Heavy Mechanical Power Transmission',
            'points' => [
                'Drop-in replacement and new-drive selection verified against torque, shock load, and service factor',
                'Helical, bevel-helical, planetary gearboxes, and fluid couplings for Power, Cement, Steel, and Mining',
                'Alignment, retrofit engineering, and genuine OEM spares continuity across Eastern India',
            ],
        ],
        1953 => [
            'slug'  => 'marathon-motors',
            'brand' => 'Marathon / WEG Motors',
            'scope' => 'HT (3.3–11 kV) & LT IE3/IE4 Industrial Electric Motors',
            'points' => [
                'Voltage class, frame size, cooling enclosure (IC411/IC611), and hazardous-area duty verified by engineers',
                'Squirrel-cage and slip-ring HT motors for steel mills, cement plants, mines, and power auxiliaries',
                'Authorized technical coordination for new capital projects and drop-in motor replacements',
            ],
        ],
        1955 => [
            'slug'  => 'bharat-bijlee',
            'brand' => 'Bharat Bijlee',
            'scope' => 'IE3 / IE4 / SynchroVERT® IE5 Motors & Industrial Drive Packages',
            'points' => [
                'Application-matched LT motors and SynchroVERT® high-efficiency drive packages for variable-torque loads',
                'Engineer-verified motor retrofit evaluations paired with on-site power diagnostics',
                'Authorized regional supply, commissioning coordination, and genuine partner backing',
            ],
        ],
    ];
}

add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    $map = ts_oem_suite_map();
    $pid = get_queried_object_id();
    if (!isset($map[$pid])) return $content;
    $oem = $map[$pid];

    ob_start(); ?>
    <style id="ts-oem-suites-css">
        .tsos-wrap{max-width:1220px;margin:28px auto 52px;padding:0 20px;box-sizing:border-box}
        .tsos-wrap *{box-sizing:border-box}
        .tsos-card{background:#FFFDF9;border:1px solid #DDD5C9;border-top:4px solid #C6904D;border-radius:18px;padding:30px;display:grid;grid-template-columns:1.35fr 0.95fr;gap:26px;align-items:center;box-shadow:0 10px 28px rgba(30,38,45,.06)}
        .tsos-kicker{display:inline-block;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#2E5775;background:rgba(46,87,117,.08);border:1px solid rgba(46,87,117,.2);padding:5px 12px;border-radius:999px;margin-bottom:10px}
        .tsos-card h2{margin:0 0 8px;font-size:clamp(20px,2.6vw,28px);font-weight:800;color:#1E262D;line-height:1.25}
        .tsos-sub{margin:0 0 16px;font-size:14.5px;color:#515355;line-height:1.6}
        .tsos-list{margin:0;padding-left:18px;color:#2A333B;font-size:13.8px;line-height:1.7}
        .tsos-side{background:linear-gradient(135deg,#1B2228 0%,#243442 100%);color:#FAF8F4;border-radius:16px;padding:24px}
        .tsos-side h3{margin:0 0 8px;font-size:18px;font-weight:800;color:#fff!important}
        .tsos-side p{margin:0 0 18px;font-size:13.5px;color:#DDD4C6!important;line-height:1.6}
        .tsos-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;width:100%;background:#C6904D;color:#1E262D!important;border:none;border-radius:10px;padding:12px 18px;font-size:14px;font-weight:800;cursor:pointer}
        @media(max-width:860px){.tsos-card{grid-template-columns:1fr;padding:22px}}
    </style>
    <section class="tsos-wrap" id="ts-oem-suite-<?php echo esc_attr($oem['slug']); ?>">
        <div class="tsos-card">
            <div>
                <div class="tsos-kicker">Authorized Engineering Partner • Case-Specific Sizing Only</div>
                <h2><?php echo esc_html($oem['brand']); ?> — <?php echo esc_html($oem['scope']); ?></h2>
                <p class="tsos-sub">Techno Services does not use automated online selection tools for industrial equipment. Every <?php echo esc_html($oem['brand']); ?> recommendation is validated individually by our engineers against your duty conditions.</p>
                <ul class="tsos-list">
                    <?php foreach ($oem['points'] as $pt): ?>
                        <li><?php echo esc_html($pt); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="tsos-side">
                <div style="font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#C9A472;margin-bottom:6px;">Kolkata HQ • Guwahati • Maheshtala Works</div>
                <h3>Request Engineer-Verified Sizing or Spares</h3>
                <p>Share your existing nameplate photo, duty parameters, or tender specification. Our application engineers will coordinate official OEM sizing and genuine spares availability.</p>
                <button type="button" class="tsos-btn" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('<?php echo esc_js($oem['brand']); ?> — Case-Specific Engineering / Spares Enquiry');}">Speak With Our <?php echo esc_html($oem['brand']); ?> Desk &rarr;</button>
            </div>
        </div>
    </section>
    <?php
    return $content . ob_get_clean();
}, 112);

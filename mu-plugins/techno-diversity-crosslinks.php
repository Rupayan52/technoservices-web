<?php
/**
 * Plugin Name: Techno Services Cross-Site Diversity & Principal Ribbon
 * Description: Reinforces multidisciplinary capability and OEM principal readiness across all inner division, application, and OEM pages.
 */
if (!defined('ABSPATH')) exit;

add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop() || is_front_page()) return $content;

    $target_slugs = [
        'pumping', 'intake', 'slurry', 'mine-de-watering', 'hydropneumatic-systems', 'hvac-pumps',
        'treatment', 'wtp', 'ro', 'etp-stp', 'renewable-energy-products',
        'power-transmission', 'ht-motor', 'lt-motor', 'automation', 'energy-audits',
        'industrial', 'infrastructure',
        'grundfos', 'ion-exchange', 'aqua-machineries', 'sam-turbo', 'premium-transmission', 'marathon', 'bharat-bijlee'
    ];
    if (!is_page($target_slugs)) return $content;

    $base = 'https://www.technoservicesengineering.com';
    $divs = [
        ['t' => 'Industrial & Building Pumping', 's' => 'Intake, Slurry, Mine De-Watering, HVAC & Fire', 'u' => "$base/pumping/", 'c' => '#2E5775'],
        ['t' => 'Water, STP, ETP & Solar WTP',   's' => 'WTP, High-Recovery RO, 1,200+ KLD STP & Solar', 'u' => "$base/treatment/", 'c' => '#356B65'],
        ['t' => 'Power Drives & Energy Audits',  's' => 'HT/LT Motors, Gearboxes, VFDs & Ultrasonic Audits', 'u' => "$base/power-transmission/", 'c' => '#d97706'],
        ['t' => 'Smart Solar & Maheshtala Works','s' => 'Solar Potable Water, Fabrication & Lifecycle AMC', 'u' => "$base/renewable-energy-products/", 'c' => '#31607D'],
    ];

    ob_start(); ?>
    <style id="ts-div-ribbon-css">
        .tsdr-wrap{max-width:1220px;margin:48px auto 64px;padding:0 20px;box-sizing:border-box;color:#1E262D}
        .tsdr-wrap *{box-sizing:border-box}
        .tsdr-box{background:#FAF8F4;border:1px solid #D2C9BC;border-top:4px solid #2E5775;border-radius:20px;padding:30px 28px}
        .tsdr-top{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:14px;margin-bottom:20px}
        .tsdr-k{font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#2E5775;margin-bottom:6px}
        .tsdr-top h3{margin:0;font-size:clamp(20px,2.4vw,26px);font-weight:800;color:#1E262D}
        .tsdr-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px;margin-bottom:22px}
        .tsdr-card{background:#fff;border:1px solid #E5DFD5;border-left:4px solid var(--dc);border-radius:12px;padding:16px;text-decoration:none!important;display:block;transition:transform .18s,box-shadow .18s}
        .tsdr-card:hover{transform:translateY(-2px);box-shadow:0 10px 22px rgba(30, 38, 45,.07)}
        .tsdr-card strong{display:block;font-size:14.5px;font-weight:800;color:#1E262D;margin-bottom:4px}
        .tsdr-card span{display:block;font-size:12.8px;color:#515355;line-height:1.45}
        .tsdr-foot{background:linear-gradient(130deg,#243442 0%,#2E5775 100%);border-radius:14px;padding:18px 22px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;color:#fff}
        .tsdr-foot p{margin:0;font-size:13.8px;color:#F4EFE6!important;max-width:680px;line-height:1.5}
        .tsdr-fbtns{display:flex;flex-wrap:wrap;gap:10px}
        .tsdr-btn{display:inline-flex;align-items:center;gap:6px;padding:9px 15px;border-radius:9px;font-size:13px;font-weight:800;text-decoration:none!important;cursor:pointer;border:none}
    </style>
    <section class="tsdr-wrap" aria-label="Multidisciplinary Divisions">
        <div class="tsdr-box">
            <div class="tsdr-top">
                <div>
                    <div class="tsdr-k">One Engineering Organization • Four Integrated Divisions</div>
                    <h3>Explore Our Complete Eastern &amp; North-East India Scope</h3>
                </div>
                <a href="<?php echo esc_url("$base/downloads/"); ?>" style="font-size:13px;font-weight:800;color:#2E5775;text-decoration:none;">Company Brochures &amp; Official OEM Portals &rarr;</a>
            </div>
            <div class="tsdr-grid">
                <?php foreach ($divs as $d): ?>
                    <a class="tsdr-card" style="--dc:<?php echo esc_attr($d['c']); ?>;" href="<?php echo esc_url($d['u']); ?>">
                        <strong><?php echo esc_html($d['t']); ?></strong>
                        <span><?php echo esc_html($d['s']); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="tsdr-foot">
                <p><strong>Need a Case-Specific Engineering Proposal or Exploring an OEM Partnership?</strong> Backed by Kolkata HQ, Guwahati Branch, and Maheshtala Works.</p>
                <div class="tsdr-fbtns">
                    <button type="button" class="tsdr-btn" style="background:#fff;color:#243442!important;" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('Case-Specific Engineering Consultation');}">Submit Your Case &rarr;</button>
                    <a href="<?php echo esc_url("$base/careers/"); ?>" class="tsdr-btn" style="background:rgba(255,255,255,.14);color:#fff!important;border:1px solid rgba(255,255,255,.3);">Careers &amp; Team</a>
                </div>
            </div>
        </div>
    </section>
    <?php return $content . ob_get_clean();
}, 120);

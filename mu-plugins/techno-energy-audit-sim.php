<?php
/**
 * Plugin Name: Techno Services On-Site Pumping Energy Audit Protocol
 * Description: Presents Techno Services' non-intrusive ultrasonic flow and 3-phase power audit methodology on /energy-audits/ (strictly case-specific engineering, zero online calculators).
 */
if (!defined('ABSPATH')) exit;

add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    if (!is_page(['energy-audits', 'energy-audit'])) return $content;

    ob_start(); ?>
    <style id="ts-easim-css">
        .tseas-wrap{max-width:1220px;margin:32px auto 52px;padding:0 20px;box-sizing:border-box;color:#1E262D}
        .tseas-wrap *{box-sizing:border-box}
        .tseas-box{background:linear-gradient(135deg,#1B2228 0%,#243442 60%,#2E5775 135%);border-radius:22px;padding:36px 32px;color:#fff;box-shadow:0 18px 42px rgba(30,38,45,.18)}
        .tseas-k{display:inline-block;font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#C9A472;background:rgba(201,164,114,.14);border:1px solid rgba(201,164,114,.35);padding:6px 13px;border-radius:999px;margin-bottom:12px}
        .tseas-box h2{margin:0 0 10px;font-size:clamp(22px,3vw,32px);font-weight:800;color:#fff!important}
        .tseas-lead{margin:0 0 26px;font-size:14.8px;color:#F4EFE6!important;max-width:780px;line-height:1.65}
        .tseas-steps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:24px}
        .tseas-step{background:rgba(255,255,255,.07);border:1px solid rgba(201,164,114,.22);border-radius:16px;padding:20px}
        .tseas-step small{display:block;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#C9A472;margin-bottom:6px}
        .tseas-step h3{margin:0 0 8px;font-size:16px;font-weight:800;color:#fff!important}
        .tseas-step p{margin:0;font-size:13.5px;color:#E5DFD5!important;line-height:1.6}
        .tseas-foot{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;background:rgba(27,34,40,.55);border-left:3px solid #C6904D;border-radius:12px;padding:16px 18px}
        .tseas-foot p{margin:0;font-size:13.5px;color:#F4EFE6!important;max-width:680px;line-height:1.55}
        .tseas-btn{display:inline-flex;align-items:center;gap:8px;background:#fff;color:#1E262D!important;border:none;border-radius:11px;padding:12px 20px;font-size:14px;font-weight:800;cursor:pointer;white-space:nowrap}
        @media(max-width:860px){.tseas-steps{grid-template-columns:1fr}.tseas-box{padding:26px 18px}}
    </style>
    <section class="tseas-wrap" id="ts-regional-audit-sim">
        <div class="tseas-box">
            <div class="tseas-k">Eastern &amp; North-East India Field Diagnostics • Zero Plant Shutdown</div>
            <h2>How Our On-Site Pumping Energy Audit Works</h2>
            <p class="tseas-lead">Online calculators cannot see throttled discharge valves, worn impellers, or actual system head curves. Our engineering team measures your live plant operation first and prepares an audit report backed strictly by field data.</p>

            <div class="tseas-steps">
                <div class="tseas-step">
                    <small>Stage 01 • Non-Intrusive Testing</small>
                    <h3>Ultrasonic Flow &amp; 3-Phase Power Logging</h3>
                    <p>Clamp-on ultrasonic flow meters, pressure gauges, and power analyzers capture real wire-to-water efficiency across live headers without cutting pipes or halting production.</p>
                </div>
                <div class="tseas-step">
                    <small>Stage 02 • Hydraulic Loss Analysis</small>
                    <h3>Pinpointing Mechanical &amp; Electrical Waste</h3>
                    <p>We map actual operating duty against Best Efficiency Point to identify oversizing, valve throttling losses, friction bottlenecks, and legacy motor inefficiency.</p>
                </div>
                <div class="tseas-step">
                    <small>Stage 03 • Engineer-Verified Roadmap</small>
                    <h3>Measured Payback &amp; Retrofit Plan</h3>
                    <p>You receive a documented engineering report covering impeller trimming, VFD integration, or IE4/IE5 pump upgrades with realistic payback based on your utility tariff.</p>
                </div>
            </div>

            <div class="tseas-foot">
                <p><strong>Case-Specific Assessment:</strong> Share your facility location, approximate connected pumping load, and shift schedule to plan an on-site audit with our Kolkata or Guwahati engineers.</p>
                <button type="button" class="tseas-btn" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('On-Site Pumping Energy Audit Request');}">Book an On-Site Energy Audit &rarr;</button>
            </div>
        </div>
    </section>
    <?php
    return $content . ob_get_clean();
}, 115);

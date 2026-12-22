<?php
/**
 * Plugin Name: Techno Services Team & Careers Hub
 * Description: Upgrades /careers/ into an institutional Team & Engineering Talent Hub aligned to #2E5775 corporate identity.
 */
if (!defined('ABSPATH')) exit;

add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    if (!is_page(['careers', 'career', 'join-us', 'work-with-us'])) return $content;

    $squads = [
        ['tag' => 'Kolkata HQ', 'title' => 'Application & Hydraulic Engineering', 'desc' => 'Case-by-case pump sizing, system curve diagnostics, WTP/STP process engineering, and techno-commercial proposals.'],
        ['tag' => 'Eastern & NE India', 'title' => 'Field Commissioning & Energy Audits', 'desc' => 'On-site ultrasonic flow logging, power audits, barge/intake installation, and post-retrofit efficiency verification.'],
        ['tag' => 'Palan Industrial Estate', 'title' => 'Maheshtala Works & Assembly', 'desc' => 'Skid fabrication, booster assembly, MCC/VFD panel integration, and quality testing before plant dispatch.'],
        ['tag' => 'Kolkata & Guwahati', 'title' => 'Technical Sales & Lifecycle AMC', 'desc' => 'Long-term client partnerships across PSUs, Defence, Steel, Cement, IT parks, and commercial infrastructure.'],
    ];

    $tracks = [
        ['role' => 'Application / Proposals Engineer', 'loc' => 'Kolkata HQ (Tollygunge)', 'exp' => 'B.Tech / Diploma — Mechanical, Electrical or Chemical', 'focus' => 'Hydraulic calculations, OEM techno-commercial sizing, and tender engineering.'],
        ['role' => 'Field Service & Energy Audit Engineer', 'loc' => 'Kolkata & Site Travel (East / NE)', 'exp' => '1–5 Years — Industrial Pumps, Motors or Panels', 'focus' => 'Site commissioning, VFD/motor troubleshooting, and pumping energy audits.'],
        ['role' => 'Technical B2B Sales Executive', 'loc' => 'Kolkata / Guwahati Branch', 'exp' => '2–6 Years — Industrial Equipment / Water Tech', 'focus' => 'Developing PSU, core-industry, and infrastructure accounts across 4 divisions.'],
        ['role' => 'Workshop & Electrical Panel Technician', 'loc' => 'Maheshtala Works, Kolkata', 'exp' => 'ITI / Diploma — Electrical or Fitter', 'focus' => 'Pump skid fabrication, baseplate alignment, and VFD/PLC panel wiring.'],
    ];

    ob_start(); ?>
    <style id="ts-careers-css">
        .tscr-wrap{max-width:1220px;margin:28px auto 76px;padding:0 20px;box-sizing:border-box;color:#1E262D}
        .tscr-wrap *{box-sizing:border-box}
        .tscr-hero{border-radius:24px;padding:48px 36px;margin-bottom:36px;background:linear-gradient(132deg,#0b1120 0%,#243442 55%,#2E5775 130%);color:#fff;box-shadow:0 20px 44px rgba(36, 52, 66,.22)}
        .tscr-kicker{display:inline-block;font-size:11.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#93c5fd;background:rgba(147,197,253,.14);border:1px solid rgba(147,197,253,.3);padding:6px 14px;border-radius:999px;margin-bottom:14px}
        .tscr-hero h1{margin:0 0 12px;font-size:clamp(28px,4vw,42px);font-weight:800;color:#fff!important;line-height:1.15}
        .tscr-hero p{margin:0 0 22px;font-size:15.5px;color:#F4EFE6!important;max-width:760px;line-height:1.65}
        .tscr-pills{display:flex;flex-wrap:wrap;gap:10px}
        .tscr-pill{font-size:12.5px;font-weight:700;color:#fff;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.24);padding:7px 14px;border-radius:10px}
        .tscr-h2{font-size:clamp(22px,2.8vw,30px);font-weight:800;color:#1E262D;margin:0 0 8px}
        .tscr-sub{font-size:14.5px;color:#515355;margin:0 0 22px;max-width:760px;line-height:1.6}
        .tscr-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;margin-bottom:44px}
        .tscr-squad{background:#fff;border:1px solid #E5DFD5;border-top:4px solid #2E5775;border-radius:16px;padding:22px;box-shadow:0 10px 24px rgba(30, 38, 45,.05)}
        .tscr-squad span{font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#31607D}
        .tscr-squad h3{margin:6px 0 8px;font-size:17px;font-weight:800;color:#1E262D}
        .tscr-squad p{margin:0;font-size:13.8px;color:#515355;line-height:1.6}
        .tscr-roles{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:18px;margin-bottom:40px}
        .tscr-role{background:#FAF8F4;border:1px solid #D2C9BC;border-radius:16px;padding:24px;display:flex;flex-direction:column;justify-content:space-between;transition:transform .2s,box-shadow .2s}
        .tscr-role:hover{background:#fff;transform:translateY(-3px);box-shadow:0 14px 28px rgba(30, 38, 45,.08)}
        .tscr-role h3{margin:0 0 8px;font-size:18px;font-weight:800;color:#1E262D}
        .tscr-meta{font-size:12.5px;font-weight:700;color:#2E5775;margin-bottom:6px}
        .tscr-btn{display:inline-flex;align-items:center;gap:6px;width:fit-content;background:#2E5775;color:#fff!important;border:none;border-radius:10px;padding:11px 18px;font-size:13.5px;font-weight:800;text-decoration:none!important;cursor:pointer}
        .tscr-btn:hover{background:#174077}
        .tscr-banner{background:linear-gradient(135deg,#F9F6F0 0%,#F4EFE6 100%);border:1px solid #DDD4C6;border-radius:18px;padding:26px 28px;display:flex;flex-wrap:wrap;gap:18px;align-items:center;justify-content:space-between}
        @media(max-width:720px){.tscr-hero{padding:32px 22px}}
    </style>
    <div class="tscr-wrap">
        <div class="tscr-hero">
            <div class="tscr-kicker">Careers &amp; Engineering Culture • Est. 2007</div>
            <h1>Build Real Industrial Impact With Our Engineering Team</h1>
            <p>We are an engineering-first organization—where every project is solved case-by-case across heavy pumping, water &amp; wastewater recycling, power transmission, energy audits, and solar water systems.</p>
            <div class="tscr-pills">
                <span class="tscr-pill">7 Global &amp; Indian OEM Principals</span>
                <span class="tscr-pill">Hands-On Field &amp; Plant Exposure</span>
                <span class="tscr-pill">Kolkata HQ • Guwahati • Maheshtala Works</span>
            </div>
        </div>

        <h2 class="tscr-h2">How Our Teams Operate</h2>
        <p class="tscr-sub">Instead of siloed desks, our engineers collaborate across application sizing, plant-floor commissioning, workshop assembly, and long-term OEM lifecycle support.</p>
        <div class="tscr-grid">
            <?php foreach ($squads as $s): ?>
                <div class="tscr-squad">
                    <span><?php echo esc_html($s['tag']); ?></span>
                    <h3><?php echo esc_html($s['title']); ?></h3>
                    <p><?php echo esc_html($s['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <h2 class="tscr-h2">Talent Tracks We Hire For</h2>
        <p class="tscr-sub">Passionate about industrial hydraulics, water sustainability, motors/drives, or technical B2B growth? Submit your profile for any active or upcoming track below.</p>
        <div class="tscr-roles">
            <?php foreach ($tracks as $t): ?>
                <div class="tscr-role">
                    <div>
                        <div class="tscr-meta"><?php echo esc_html($t['loc']); ?></div>
                        <h3><?php echo esc_html($t['role']); ?></h3>
                        <p style="margin:0 0 8px;font-size:13px;font-weight:700;color:#515355;"><?php echo esc_html($t['exp']); ?></p>
                        <p style="margin:0 0 18px;font-size:13.8px;color:#515355;line-height:1.55;"><?php echo esc_html($t['focus']); ?></p>
                    </div>
                    <button type="button" class="tscr-btn" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('Career Application: <?php echo esc_js($t['role']); ?>');}else{window.location.href='mailto:enquiry@technoservicesengineering.com?subject=Application%20-%20<?php echo rawurlencode($t['role']); ?>';}">Apply for This Track &rarr;</button>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="tscr-banner">
            <div>
                <h3 style="margin:0 0 6px;font-size:20px;font-weight:800;color:#243442;">Don't see your exact role listed?</h3>
                <p style="margin:0;font-size:14px;color:#3A3F44;">Send your resume directly to <strong>enquiry@technoservicesengineering.com</strong> or follow our engineering updates on LinkedIn.</p>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                <button type="button" class="tscr-btn" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('General Engineering Talent Application');}">Submit General Profile &rarr;</button>
                <a href="https://www.linkedin.com/company/techno-services-engineering-systems-pvt-ltd/" target="_blank" rel="noopener noreferrer" class="tscr-btn" style="background:#fff;color:#2E5775!important;border:1.5px solid #2E5775;">LinkedIn Page &nearr;</a>
            </div>
        </div>
    </div>
    <?php return ob_get_clean();
}, 107);

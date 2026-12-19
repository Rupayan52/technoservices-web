<?php
/**
 * Plugin Name: Techno Services Institutional Credentials, Team & Principal Routing Hub
 * Description: Adds Team-first bench showcase, Anonymized Performance Credentials, and OEM Principal readiness to /about-us/ (ID 2166), plus 3-lane enquiry routing to /contact-us/ (ID 2168).
 */
if (!defined('ABSPATH')) exit;

add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;

    // 1. ABOUT US (ID 2166): Team Bench + Anonymized Performance Credentials + Tech Principal Strip
    if (is_page(2166) || is_page('about-us')) {
        $cases = [
            ['div' => 'Heavy Intake Pumping', 'sector' => 'Refinery & Power Utilities (Eastern / NE India)', 'chal' => 'Severe seasonal river-level swings and high silt loads risking raw-water plant shutdowns.', 'sol' => 'Custom-engineered 485 HP barge-mounted intake & 650 HP HT mine de-watering architectures with metallurgy matched to fluid chemistry.', 'out' => 'Continuous 24×7 raw-water uptime across monsoon and dry cycles.'],
            ['div' => 'Pumping Energy Audit', 'sector' => 'Commercial Hospitality, IT Parks & Core Industry', 'chal' => 'Fixed-speed oversized pumps operating far off Best Efficiency Point with throttled discharge valves.', 'sol' => 'On-site non-intrusive ultrasonic flow & 3-phase power diagnostics followed by targeted hydraulic optimization and VFD/IE5 retrofits.', 'out' => 'Verified 20%–35% pumping kWh reduction with 12–18 month payback.'],
            ['div' => 'Water & STP Recycling', 'sector' => 'Defence Garrisons & Large Residential Townships', 'chal' => 'Strict NGT/CPCB outlet norms and rising municipal freshwater dependency.', 'sol' => 'Concept-to-commissioning 10 m³/hr to 1,200+ KLD WTP & zero-odor biological STP systems with Ion Exchange process tech.', 'out' => 'Closed-loop treated water reuse for HVAC cooling, flushing, and landscaping.'],
            ['div' => 'Smart Solar Water', 'sector' => 'Remote Communities, Defence & Green Campuses', 'chal' => 'Unreliable grid power and seasonal groundwater TDS fluctuations.', 'sol' => '100% solar-autonomous RO/UF potable water systems (up to 2,000 LPD) with automated seasonal TDS balancing.', 'out' => 'Zero-emission community drinking water independent of grid supply.'],
        ];

        ob_start(); ?>
        <style id="ts-inst-css">
            .tsih-wrap{max-width:1220px;margin:16px auto 68px;padding:0 20px;box-sizing:border-box;color:#0f172a}
            .tsih-wrap *{box-sizing:border-box}
            .tsih-kicker{display:inline-block;font-size:11.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#21559B;background:rgba(33,85,155,.08);border:1px solid rgba(33,85,155,.2);padding:6px 14px;border-radius:999px;margin-bottom:12px}
            .tsih-h2{font-size:clamp(24px,3vw,34px);font-weight:800;color:#0f172a;margin:0 0 8px;line-height:1.2}
            .tsih-lead{font-size:15px;color:#475569;max-width:780px;line-height:1.65;margin:0 0 24px}
            .tsih-cases{display:grid;grid-template-columns:repeat(auto-fit,minmax(275px,1fr));gap:18px;margin-bottom:44px}
            .tsih-case{background:#fff;border:1px solid #cbd5e1;border-top:4px solid #21559B;border-radius:16px;padding:22px;box-shadow:0 12px 26px rgba(15,23,42,.05);display:flex;flex-direction:column;gap:10px}
            .tsih-tag{font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#0284c7}
            .tsih-case h3{margin:0;font-size:16.5px;font-weight:800;color:#0f172a}
            .tsih-row{font-size:13.3px;line-height:1.55;color:#475569;margin:0}
            .tsih-out{background:#f0f9ff;border-left:3px solid #21559B;padding:9px 12px;border-radius:8px;font-size:13px;font-weight:700;color:#0f294d;margin-top:auto}
            .tsih-princ{border-radius:22px;padding:34px 32px;background:linear-gradient(135deg,#0b1120 0%,#0f294d 58%,#21559B 130%);color:#fff;display:grid;grid-template-columns:1.35fr 1fr;gap:26px;align-items:center}
            .tsih-princ h2{margin:0 0 10px;font-size:clamp(22px,2.8vw,30px);font-weight:800;color:#fff!important}
            .tsih-princ p{margin:0 0 18px;font-size:14.5px;color:#e0f2fe!important;line-height:1.65}
            .tsih-metrics{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
            .tsih-m{background:rgba(255,255,255,.09);border:1px solid rgba(147,197,253,.24);border-radius:14px;padding:16px}
            .tsih-m strong{display:block;font-size:20px;font-weight:800;color:#7dd3fc;margin-bottom:4px}
            .tsih-m span{font-size:12.5px;color:#e2e8f0;line-height:1.4;display:block}
            .tsih-btn-w{display:inline-flex;align-items:center;gap:6px;background:#fff;color:#0f294d!important;border:none;border-radius:10px;padding:12px 20px;font-size:14px;font-weight:800;text-decoration:none!important;cursor:pointer}
            @media(max-width:860px){.tsih-princ{grid-template-columns:1fr;padding:26px 20px}}
        </style>
        <section class="tsih-wrap" id="ts-performance-credentials">
            <div class="tsih-kicker">Verified Field Track Record • Confidentiality Respected</div>
            <h2 class="tsih-h2">Engineering Performance Snapshots Across 4 Divisions</h2>
            <p class="tsih-lead">To respect client confidentiality while demonstrating real field depth, below are anonymized technical snapshots showing how our engineering teams solve plant challenges from concept to commissioning.</p>
            <div class="tsih-cases">
                <?php foreach ($cases as $c): ?>
                    <article class="tsih-case">
                        <span class="tsih-tag"><?php echo esc_html($c['div']); ?></span>
                        <h3><?php echo esc_html($c['sector']); ?></h3>
                        <p class="tsih-row"><strong>Challenge:</strong> <?php echo esc_html($c['chal']); ?></p>
                        <p class="tsih-row"><strong>Approach:</strong> <?php echo esc_html($c['sol']); ?></p>
                        <div class="tsih-out">Outcome: <?php echo esc_html($c['out']); ?></div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="tsih-princ">
                <div>
                    <div class="tsih-kicker" style="color:#93c5fd;background:rgba(147,197,253,.14);border-color:rgba(147,197,253,.3);">For Global &amp; Domestic Technology Providers</div>
                    <h2>Partner With an Established Eastern &amp; North-East India Engineering Organization</h2>
                    <p>Backed by a dedicated multidisciplinary team—not a single-person brokerage—Techno Services brings OEM principals immediate access to PSU, Defence, Heavy Industry, and Infrastructure buyers backed by Maheshtala Works and local field service.</p>
                    <div style="display:flex;flex-wrap:wrap;gap:10px;">
                        <button type="button" class="tsih-btn-w" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('Technology Provider / Principal Partnership Discussion');}">Connect With Leadership Desk &rarr;</button>
                        <a href="<?php echo esc_url(home_url('/careers/')); ?>" style="color:#bae6fd;font-weight:800;font-size:13.5px;text-decoration:none;padding:11px 10px;">Meet Our Team &amp; Careers &rarr;</a>
                    </div>
                </div>
                <div class="tsih-metrics">
                    <div class="tsih-m"><strong>3 Hubs</strong><span>Kolkata HQ, Guwahati Branch &amp; Maheshtala Works</span></div>
                    <div class="tsih-m"><strong>7 OEMs</strong><span>Active authorized technical partnerships</span></div>
                    <div class="tsih-m"><strong>4 Verticals</strong><span>Pumping, Water/STP, Drives/Audits &amp; Solar</span></div>
                    <div class="tsih-m"><strong>19+ Yrs</strong><span>Institutional PSU &amp; industrial execution</span></div>
                </div>
            </div>
        </section>
        <?php
        return $content . ob_get_clean();
    }

    // 2. CONTACT US (ID 2168): 3-Lane Purpose Routing Strip (Clients / Tech Principals / Talent)
    if (is_page(2168) || is_page('contact-us')) {
        ob_start(); ?>
        <style id="ts-contact-lanes-css">
            .tscl-wrap{max-width:1220px;margin:22px auto 26px;padding:0 20px;box-sizing:border-box}
            .tsc-root .tscl-wrap,.tsc-wrap .tscl-wrap{max-width:100%;padding:0;margin:22px 0 28px}
            .tscl-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
            .tscl-card{background:#fff;border:1px solid rgba(15,23,42,.08);border-top:3px solid var(--lc);border-radius:16px;padding:22px 24px;box-shadow:0 1px 2px rgba(15,23,42,.04),0 8px 22px -6px rgba(15,23,42,.06);display:flex;flex-direction:column;justify-content:space-between;gap:14px}
            .tscl-card h3{margin:0 0 6px;font-size:16.5px;font-weight:700;letter-spacing:-0.02em;color:#0b1220}
            .tscl-card p{margin:0;font-size:13.5px;color:#475569;line-height:1.6}
            .tscl-btn{display:inline-flex;align-items:center;gap:6px;width:fit-content;background:var(--lc);color:#fff!important;border:none;border-radius:10px;padding:9.5px 16px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none!important;position:relative;z-index:2}
            @media(max-width:860px){.tscl-grid{grid-template-columns:1fr}}
        </style>
        <div class="tscl-wrap">
            <div class="tscl-grid">
                <div class="tscl-card" style="--lc:#21559B;">
                    <div><h3>Case-Specific Plant Enquiry</h3><p>Share your flow, head, water quality, or energy audit challenge for a tailored engineering proposal.</p></div>
                    <button type="button" class="tscl-btn" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('Case-Specific Plant &amp; Engineering Enquiry');}">Open Technical RFQ &rarr;</button>
                </div>
                <div class="tscl-card" style="--lc:#0f766e;">
                    <div><h3>Technology Providers &amp; Principals</h3><p>Exploring channel representation or technical partnerships in Eastern &amp; North-East India? Reach our management desk.</p></div>
                    <button type="button" class="tscl-btn" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('Technology Provider / OEM Principal Partnership');}">Explore Partnership &rarr;</button>
                </div>
                <div class="tscl-card" style="--lc:#0284c7;">
                    <div><h3>Engineering Careers &amp; Talent</h3><p>Join our application engineering, field commissioning, sales, or Maheshtala Works teams.</p></div>
                    <a href="<?php echo esc_url(home_url('/careers/')); ?>" class="tscl-btn">Explore Team &amp; Roles &rarr;</a>
                </div>
            </div>
        </div>
        <?php
        $lanes = ob_get_clean();
        if (preg_match('/<section\b[^>]*\btsc-hero\b[^>]*>[\s\S]*?<\/section>/i', $content)) {
            return preg_replace_callback(
                '/(<section\b[^>]*\btsc-hero\b[^>]*>[\s\S]*?<\/section>)/i',
                function ($m) use ($lanes) {
                    return $m[1] . "\n" . $lanes;
                },
                $content,
                1
            );
        }
        return $lanes . $content;
    }

    return $content;
}, 115);

// ts_scrub_about_turnkey: remove legacy DB/meta 'Turnkey' wording on /about-us/
add_action('template_redirect', function () {
    if (is_admin() || (!is_page(2166) && !is_page('about-us'))) return;
    ob_start(function ($html) {
        $html = preg_replace('/\bTurnkey\s+EPC\b/i', 'Concept-to-Commissioning', $html);
        return str_replace(['Turnkey', 'turnkey', 'TURNKEY'], ['Customized', 'customized', 'CUSTOMIZED'], $html);
    });
}, 0);

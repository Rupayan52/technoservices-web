<?php
/**
 * Plugin Name: Techno Services Brand Authority, Diversity, Team & Principal Hub
 * Description: Showcases Techno Services' 4-division diversity, engineering team & careers culture, and technology principal partnership readiness in the official #21559B cobalt palette, plus adds indicative-only estimator guardrails.
 */

if (!defined('ABSPATH')) exit;

// Inject 3-Pillar Brand Showcase on Homepage (priority 120 so it appends cleanly after existing homepage sections)
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop() || !is_front_page()) {
        return $content;
    }

    $base = 'https://www.technoservicesengineering.com';
    ob_start(); ?>
    <style id="ts-brand-growth-css">
        .tsbg-wrap {
            --ts-cobalt: #21559B;
            --ts-cobalt-deep: #0f294d;
            --ts-sky: #0284c7;
            --ts-charcoal: #696B6D;
            --ts-silver: #DEDEDF;
            --ts-ink: #0f172a;
            max-width: 1220px;
            margin: 10px auto 76px;
            padding: 0 20px;
            font-family: inherit;
            box-sizing: border-box;
        }
        .tsbg-wrap * { box-sizing: border-box; }
        .tsbg-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ts-cobalt);
            background: rgba(33, 85, 155, 0.08);
            border: 1px solid rgba(33, 85, 155, 0.18);
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 14px;
        }
        .tsbg-h2 {
            font-size: clamp(26px, 3.2vw, 38px);
            font-weight: 800;
            color: var(--ts-ink);
            line-height: 1.18;
            margin: 0 0 10px;
        }
        .tsbg-lead {
            font-size: 15.5px;
            color: #475569;
            max-width: 760px;
            line-height: 1.65;
            margin: 0 0 26px;
        }

        /* Pillar 1: Lively Interactive Diversity Explorer */
        .tsbg-div-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 34px 32px;
            box-shadow: 0 18px 46px rgba(15, 23, 42, 0.06);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }
        .tsbg-div-box::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #21559B, #0284c7, #0f766e, #d97706);
        }
        .tsbg-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 24px;
        }
        .tsbg-tab {
            appearance: none;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            font-size: 13.5px;
            font-weight: 700;
            padding: 10px 18px;
            border-radius: 999px;
            cursor: pointer;
            transition: all .22s cubic-bezier(.2,.8,.2,1);
        }
        .tsbg-tab:hover {
            border-color: #21559B;
            color: #21559B;
            transform: translateY(-2px);
        }
        .tsbg-tab.active {
            background: linear-gradient(135deg, #21559B 0%, #0284c7 100%);
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(33, 85, 155, 0.25);
        }
        .tsbg-panel {
            display: grid;
            grid-template-columns: 1.25fr 0.95fr;
            gap: 26px;
            align-items: center;
            background: linear-gradient(135deg, #f8fafc 0%, #f0f9ff 100%);
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 26px 28px;
            transition: opacity .2s ease;
        }
        .tsbg-panel h3 {
            margin: 0 0 10px;
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
        }
        .tsbg-panel p {
            margin: 0 0 16px;
            font-size: 14.5px;
            color: #475569;
            line-height: 1.65;
        }
        .tsbg-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }
        .tsbg-pill {
            font-size: 12px;
            font-weight: 700;
            color: #21559B;
            background: #ffffff;
            border: 1px solid rgba(33, 85, 155, 0.2);
            padding: 5px 12px;
            border-radius: 8px;
        }
        .tsbg-stat-card {
            background: linear-gradient(145deg, #0f294d 0%, #21559B 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 14px 30px rgba(15, 41, 77, 0.22);
        }
        .tsbg-stat-lbl {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #93c5fd;
            margin-bottom: 8px;
        }
        .tsbg-stat-val {
            font-size: 20px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 12px;
            color: #ffffff;
        }
        .tsbg-panel .tsbg-stat-sub {
            font-size: 13.5px;
            color: #e0f2fe !important;
            opacity: 0.95;
            line-height: 1.55;
            margin: 0;
        }

        /* Pillars 2 & 3: Dual Interactive Cards (Talent & Tech Principals) */
        .tsbg-dual {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }
        .tsbg-card {
            border-radius: 22px;
            padding: 32px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform .25s ease, box-shadow .25s ease;
        }
        .tsbg-card:hover {
            transform: translateY(-4px);
        }
        .tsbg-card-team {
            background: linear-gradient(160deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #cbd5e1;
            border-top: 5px solid #21559B;
            box-shadow: 0 16px 38px rgba(15, 23, 42, 0.06);
        }
        .tsbg-card-oem {
            background: linear-gradient(145deg, #0b1120 0%, #0f294d 55%, #21559B 130%);
            color: #ffffff;
            border: 1px solid rgba(147, 197, 253, 0.25);
            box-shadow: 0 20px 44px rgba(15, 41, 77, 0.24);
        }
        .tsbg-list {
            list-style: none;
            padding: 0;
            margin: 0 0 22px;
            display: grid;
            gap: 9px;
        }
        .tsbg-list li {
            font-size: 14px;
            line-height: 1.5;
            padding-left: 22px;
            position: relative;
        }
        .tsbg-list li::before {
            content: '▸';
            position: absolute;
            left: 4px;
            font-weight: 900;
            color: #0284c7;
        }
        .tsbg-card-oem .tsbg-list li { color: #e2e8f0; }
        .tsbg-card-oem .tsbg-list li::before { color: #7dd3fc; }
        .tsbg-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .tsbg-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #21559B;
            color: #ffffff !important;
            border: none;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none !important;
            cursor: pointer;
            transition: background .2s ease, transform .2s ease;
        }
        .tsbg-btn-primary:hover { background: #174077; transform: translateY(-1px); }
        .tsbg-btn-light {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: #0f294d !important;
            border: none;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none !important;
            cursor: pointer;
            transition: background .2s ease, transform .2s ease;
        }
        .tsbg-btn-light:hover { background: #e0f2fe; transform: translateY(-1px); }
        .tsbg-btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: transparent;
            color: #21559B !important;
            border: 1.5px solid rgba(33, 85, 155, 0.35);
            border-radius: 12px;
            padding: 10.5px 16px;
            font-size: 13.5px;
            font-weight: 800;
            text-decoration: none !important;
            cursor: pointer;
        }
        .tsbg-btn-ghost:hover { background: #f0f9ff; border-color: #21559B; }

        @media (max-width: 860px) {
            .tsbg-panel .tsbg-btn-primary { font-size: 13px; padding: 11px 15px; white-space: nowrap; }
            .tsbg-kicker { font-size: 10.5px; letter-spacing: 0.1em; border-radius: 12px; }
            .tsbg-panel, .tsbg-dual { grid-template-columns: 1fr; }
            .tsbg-div-box, .tsbg-card { padding: 24px 20px; }
        }
    </style>

    <section class="tsbg-wrap" id="ts-brand-authority">
        <!-- PILLAR 1: MULTI-DISCIPLINARY DIVERSITY SHOWCASE -->
        <div class="tsbg-div-box">
            <div class="tsbg-kicker">One Partner • Four Engineering Disciplines</div>
            <h2 class="tsbg-h2">Engineered Diversity Across Eastern &amp; North-East India</h2>
            <p class="tsbg-lead">From heavy industrial intake stations and pumping energy audits to solar-autonomous potable water systems and custom fabrication at Maheshtala Works—explore how our multidisciplinary divisions solve plant challenges end to end.</p>

            <div class="tsbg-tabs" role="tablist">
                <button type="button" class="tsbg-tab active" data-div="pumping">💧 Industrial &amp; Building Pumping</button>
                <button type="button" class="tsbg-tab" data-div="water">🌿 Water, STP, ETP &amp; Solar WTP</button>
                <button type="button" class="tsbg-tab" data-div="power">⚡ Power Transmission &amp; Energy Audits</button>
                <button type="button" class="tsbg-tab" data-div="works">🏭 Maheshtala Works &amp; Service Desk</button>
            </div>

            <div class="tsbg-panel" id="tsbgPanel">
                <div>
                    <h3 id="tsbgTitle">Industrial, Intake &amp; Commercial Pumping Systems</h3>
                    <p id="tsbgDesc">Every pumping system is engineered case-by-case—covering high-head river intake, mine de-watering, abrasive slurry handling, HVAC chilled water, fire-fighting, and hydro-pneumatic boosting.</p>
                    <div class="tsbg-pills" id="tsbgPills">
                        <span class="tsbg-pill">Grundfos</span>
                        <span class="tsbg-pill">Aqua Machineries</span>
                        <span class="tsbg-pill">SAM Turbo</span>
                        <span class="tsbg-pill">Concept to Commissioning</span>
                    </div>
                    <a id="tsbgLink" href="<?php echo esc_url("$base/applications/"); ?>" class="tsbg-btn-primary">Explore Pumping Applications &rarr;</a>
                </div>
                <div class="tsbg-stat-card">
                    <div class="tsbg-stat-lbl" id="tsbgStatLbl">Field Capability Highlight</div>
                    <div class="tsbg-stat-val" id="tsbgStatVal">5 to 15,000 m³/hr Flow Range • Barge &amp; Plant-Floor Execution</div>
                    <p class="tsbg-stat-sub" id="tsbgStatSub">Trusted across IOCL, NTPC, SAIL, DVC, Infosys New Town, and major Eastern India infrastructure hubs.</p>
                </div>
            </div>
        </div>

        <!-- PILLARS 2 & 3: TALENT & TEAM SPOTLIGHT + TECHNOLOGY PROVIDERS MAGNET -->
        <div class="tsbg-dual">
            <!-- Pillar 2: Team & Talent -->
            <div class="tsbg-card tsbg-card-team">
                <div>
                    <div class="tsbg-kicker">People Behind the Engineering</div>
                    <h3 style="margin:0 0 10px;font-size:24px;font-weight:800;color:#0f172a;line-height:1.25;">Built by Engineers. Ready for Driven Talent.</h3>
                    <p style="margin:0 0 16px;font-size:14.5px;color:#475569;line-height:1.65;">Our strength lies in our multidisciplinary engineering, commissioning, and after-sales teams operating across Kolkata, Guwahati, and Maheshtala Works—solving real industrial problems on the ground every day.</p>
                    <ul class="tsbg-list">
                        <li>Direct hands-on exposure to global &amp; Indian OEM technologies</li>
                        <li>Cross-functional roles in Field Engineering, Energy Audits, Sales &amp; Workshop Operations</li>
                        <li>Long-term career growth backed by OEM-certified technical training</li>
                    </ul>
                </div>
                <div class="tsbg-actions">
                    <button type="button" class="tsbg-btn-primary" onclick="tsBgOpenModal('Engineering Careers &amp; Talent Enquiry')">Apply / Join Our Team &rarr;</button>
                    <a href="https://www.linkedin.com/company/techno-services-engineering-systems-pvt-ltd/" target="_blank" rel="noopener noreferrer" class="tsbg-btn-ghost">Follow Team on LinkedIn &nearr;</a>
                </div>
            </div>

            <!-- Pillar 3: Technology Providers & OEM Principals -->
            <div class="tsbg-card tsbg-card-oem">
                <div>
                    <div class="tsbg-kicker" style="color:#93c5fd;background:rgba(147,197,253,0.12);border-color:rgba(147,197,253,0.28);">For Technology Providers &amp; Principals</div>
                    <h3 style="margin:0 0 10px;font-size:24px;font-weight:800;color:#ffffff;line-height:1.25;">Your Regional Engineering Partner for Eastern &amp; North-East India</h3>
                    <p style="margin:0 0 16px;font-size:14.5px;color:#dbeafe;line-height:1.65;">Looking to expand industrial equipment, water technology, or energy-efficiency solutions into Eastern &amp; North-East India? Partner with an established engineering organization built on technical credibility.</p>
                    <ul class="tsbg-list">
                        <li>Established regional base: Kolkata HQ, Guwahati Branch &amp; Maheshtala Manufacturing Works</li>
                        <li>Proven vendor track record across PSUs, Defence, Steel, Cement, Power &amp; Infrastructure</li>
                        <li>Dedicated OEM-trained application engineering &amp; after-sales service desk</li>
                    </ul>
                </div>
                <div class="tsbg-actions">
                    <button type="button" class="tsbg-btn-light" onclick="tsBgOpenModal('Technology Provider / OEM Principal Partnership Enquiry')">Explore Principal Partnership &rarr;</button>
                    <a href="<?php echo esc_url("$base/contact-us/"); ?>" style="color:#bae6fd;font-size:13.5px;font-weight:700;text-decoration:none;padding:8px 6px;">View Regional Footprint &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <script id="ts-brand-growth-js">
    function tsBgOpenModal(subject) {
        if (typeof tsOpenModal === 'function') {
            tsOpenModal(subject);
        } else {
            window.location.href = '<?php echo esc_url("$base/contact-us/"); ?>';
        }
    }
    (function(){
        var base = '<?php echo esc_js($base); ?>';
        var data = {
            pumping: {
                title: 'Industrial, Intake & Commercial Pumping Systems',
                desc: 'Every pumping system is engineered case-by-case—covering high-head river intake, mine de-watering, abrasive slurry handling, HVAC chilled water, fire-fighting, and hydro-pneumatic boosting.',
                pills: ['Grundfos', 'Aqua Machineries', 'SAM Turbo', 'Concept to Commissioning'],
                link: base + '/applications/',
                cta: 'Explore Pumping Applications →',
                statLbl: 'Field Capability Highlight',
                statVal: '5 to 15,000 m³/hr Flow Range • Barge & Plant-Floor Execution',
                statSub: 'Trusted across IOCL, NTPC, SAIL, DVC, Infosys New Town, and major Eastern India infrastructure hubs.'
            },
            water: {
                title: 'Water Treatment, Recycling & Smart Solar Water',
                desc: 'Customized WTP, RO, STP, ETP, and ZLD systems paired with solar-autonomous UF/RO potable water units up to 2,000 LPD for remote communities, townships, and defence garrisons.',
                pills: ['Ion Exchange', 'Solar RO / UF', '10 KLD to 2,500+ KLD', 'IS 10500 & NGT Norms'],
                link: base + '/renewable-energy-products/',
                cta: 'Explore Water & Solar Solutions →',
                statLbl: 'Sustainability Benchmark',
                statVal: '1,200 KLD Defence STP & 100% Off-Grid Solar Potable Units',
                statSub: 'Delivering zero-odor biological recycling and clean community water across West Bengal and North-East India.'
            },
            power: {
                title: 'Power Transmission, Drives & Pumping Energy Audits',
                desc: 'Heavy-duty HT/LT motors, industrial gearboxes, fluid couplings, and on-site pumping energy audits that identify hidden hydraulic losses and deliver measurable kWh savings.',
                pills: ['WEG / Marathon Motors', 'Premium Transmission', 'Bharat Bijlee', 'On-Site Energy Audits'],
                link: base + '/energy-audits/',
                cta: 'Explore Energy Audits & Drives →',
                statLbl: 'Audit-Driven Efficiency',
                statVal: 'Non-Intrusive Field Diagnostics & Hydraulic Optimization',
                statSub: 'Helping steel, cement, power, and commercial plants cut baseline pumping power consumption without guesswork.'
            },
            works: {
                title: 'Maheshtala Manufacturing Works & Lifecycle Service Desk',
                desc: 'In-house fabrication, skid assembly, panel integration, and testing at Palan Industrial Estate (Maheshtala)—backed by OEM-trained field service engineers across Kolkata and Guwahati.',
                pills: ['Palan Industrial Estate', 'Skid & Panel Assembly', 'Genuine OEM Spares', 'AMC & Field Support'],
                link: base + '/contact-us/',
                cta: 'View Works & Regional Offices →',
                statLbl: 'Infrastructure Backbone',
                statVal: 'Kolkata HQ • Guwahati Branch • Maheshtala Works',
                statSub: 'Dedicated engineering infrastructure supporting industrial buyers and technology principals across Eastern India.'
            }
        };

        document.addEventListener('DOMContentLoaded', function(){
            var tabs = document.querySelectorAll('.tsbg-tab');
            tabs.forEach(function(btn){
                btn.addEventListener('click', function(){
                    tabs.forEach(function(b){ b.classList.remove('active'); });
                    btn.classList.add('active');
                    var d = data[btn.getAttribute('data-div')];
                    if (!d) return;
                    document.getElementById('tsbgTitle').textContent = d.title;
                    document.getElementById('tsbgDesc').textContent = d.desc;
                    document.getElementById('tsbgLink').setAttribute('href', d.link);
                    document.getElementById('tsbgLink').textContent = d.cta;
                    document.getElementById('tsbgStatLbl').textContent = d.statLbl;
                    document.getElementById('tsbgStatVal').textContent = d.statVal;
                    document.getElementById('tsbgStatSub').textContent = d.statSub;
                    document.getElementById('tsbgPills').innerHTML = d.pills.map(function(p){
                        return '<span class="tsbg-pill">' + p + '</span>';
                    }).join('');
                });
            });
        });
    })();
    </script>
    <?php
    $b = ob_get_clean(); return (strpos($content, '<!-- TS_BRAND_GROWTH_SLOT -->') !== false) ? str_replace('<!-- TS_BRAND_GROWTH_SLOT -->', $b, $content) : ($content . $b);
}, 120);

// Global Estimator Guardrail: ensures visitors never mistake estimators for self-selection from curves
add_action('wp_footer', function () {
    ?>
    <script id="ts-estimator-guard-js">
    document.addEventListener('DOMContentLoaded', function(){
        var targets = document.querySelectorAll('#tsa-calculator, #tsp-slurry-calc, .ts-calc-box');
        targets.forEach(function(el){
            if (el.querySelector('.ts-est-disclaimer')) return;
            var note = document.createElement('div');
            note.className = 'ts-est-disclaimer';
            note.style.cssText = 'margin-top:16px;padding:11px 14px;border-radius:10px;background:rgba(255,255,255,0.08);border:1px solid rgba(148,163,184,0.28);font-size:12.5px;line-height:1.5;color:#cbd5e1;';
            note.innerHTML = '<strong style="color:#7dd3fc;">Case-Specific Engineering Notice:</strong> Values shown above are indicative preliminary estimates only. We do not recommend self-selection from generic pump curves—final equipment sizing is engineered individually by our technical team.';
            el.appendChild(note);
        });
    });
    </script>
    <?php
}, 98);

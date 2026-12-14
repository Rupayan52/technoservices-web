<?php
/**
 * Plugin Name: Techno Services Layered Header & Mega-Menu Architecture
 * Description: Replaces the flat Astra header with a top utility strip and a 4-layer structured mega-menu promoting key footer destinations.
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    if (is_admin()) return; ?>
    <style id="ts-layered-nav-css">
        /* Cleanly suppress Astra Header Builder once layered header mounts */
        body.ts-layered-nav-active header#masthead{display:none!important}

        /* 1. Top Corporate Utility Strip (kept below preloader & modal z-index) */
        #ts-util-bar{background:#0b1120;color:#cbd5e1;font-size:12px;border-bottom:1px solid rgba(147,197,253,.16);position:relative;z-index:900}
        .tsu-in{max-width:1280px;margin:0 auto;padding:7px 20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px}
        .tsu-left,.tsu-right{display:flex;flex-wrap:wrap;align-items:center;gap:14px}
        .tsu-loc{color:#93c5fd;font-weight:700;letter-spacing:.02em}
        .tsu-link{color:#e2e8f0!important;text-decoration:none!important;font-weight:600;transition:color .15s}
        .tsu-link:hover{color:#38bdf8!important}
        .tsu-pill{background:rgba(33,85,155,.55);border:1px solid rgba(147,197,253,.35);color:#fff!important;padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:700;text-decoration:none!important}
        .tsu-pill:hover{background:#21559B}

        /* 2. Sticky Layered Primary Mega-Menu */
        #ts-mega-nav{background:#ffffff;border-bottom:1px solid #e2e8f0;box-shadow:0 6px 24px rgba(15,23,42,.06);position:sticky;top:0;z-index:899}
        body.admin-bar #ts-mega-nav{top:32px}
        .tsmn-in{max-width:1280px;margin:0 auto;padding:0 20px;height:68px;display:flex;align-items:center;justify-content:space-between;gap:16px;box-sizing:border-box}
        .tsmn-brand{display:flex;align-items:center;gap:10px;text-decoration:none!important;flex-shrink:0}
        .tsmn-brand img{max-height:42px;width:auto;display:block}
        .tsmn-btxt strong{display:block;font-size:15px;font-weight:800;color:#0f294d;line-height:1.15}
        .tsmn-btxt span{display:block;font-size:10px;font-weight:800;letter-spacing:.11em;text-transform:uppercase;color:#21559B}

        .tsmn-list{list-style:none;margin:0;padding:0;display:flex;align-items:center;gap:4px;height:100%}
        .tsmn-item{position:static;height:100%;display:flex;align-items:center}
        .tsmn-trig{background:none;border:none;padding:9px 13px;border-radius:9px;font-size:13.6px;font-weight:700;color:#0f172a!important;cursor:pointer;display:inline-flex;align-items:center;gap:5px;text-decoration:none!important;transition:background .15s,color .15s}
        .tsmn-item:hover .tsmn-trig,.tsmn-trig:hover,.tsmn-item.ts-open .tsmn-trig{background:#f0f9ff;color:#21559B!important}
        .tsmn-caret{font-size:10px;opacity:.7;transition:transform .2s}
        .tsmn-item:hover .tsmn-caret,.tsmn-item.ts-open .tsmn-caret{transform:rotate(180deg)}

        /* Mega Panel Dropdown */
        .tsmn-panel{position:absolute;left:0;right:0;top:100%;background:#ffffff;border-top:2px solid #21559B;border-bottom:1px solid #cbd5e1;box-shadow:0 24px 48px rgba(15,23,42,.14);padding:24px 20px 28px;display:none;z-index:905}
        .tsmn-item:hover .tsmn-panel,.tsmn-item.ts-open .tsmn-panel{display:block}
        .tsmn-p-in{max-width:1240px;margin:0 auto}
        .tsmn-cols-4{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}
        .tsmn-cols-3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
        .tsmn-col{background:#f8fafc;border:1px solid #e2e8f0;border-top:3px solid var(--mc,#21559B);border-radius:14px;padding:15px 17px}
        .tsmn-col h4{margin:0 0 10px;font-size:13.8px;font-weight:800;color:#0f294d}
        .tsmn-col h4 a{color:#0f294d!important;text-decoration:none!important}
        .tsmn-col h4 a:hover{color:#21559B!important}
        .tsmn-links{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:6px}
        .tsmn-links a{font-size:12.8px;font-weight:600;color:#334155!important;text-decoration:none!important;display:flex;align-items:center;justify-content:space-between;padding:4px 6px;border-radius:6px;transition:background .15s,color .15s}
        .tsmn-links a:hover{background:#e0f2fe;color:#0f294d!important}
        .tsmn-badge{font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;padding:2px 7px;border-radius:999px;background:#dbeafe;color:#1e40af}
        .tsmn-badge-g{background:#dcfce7;color:#166534}

        .tsmn-oems{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
        .tsmn-oem{background:#f8fafc;border:1px solid #cbd5e1;border-radius:12px;padding:12px 14px;text-decoration:none!important;display:block;transition:transform .15s,border-color .15s}
        .tsmn-oem:hover{transform:translateY(-2px);border-color:#21559B;background:#f0f9ff}
        .tsmn-oem strong{display:block;font-size:13.8px;font-weight:800;color:#0f294d;margin-bottom:3px}
        .tsmn-oem span{display:block;font-size:11.8px;color:#475569;line-height:1.4}

        .tsmn-pfoot{margin-top:15px;padding-top:13px;border-top:1px solid #e2e8f0;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;font-size:12.3px;color:#475569}
        .tsmn-cta{background:#21559B;color:#fff!important;border:none;border-radius:9px;padding:9px 16px;font-size:13px;font-weight:800;cursor:pointer;white-space:nowrap;flex-shrink:0}
        .tsmn-cta:hover{background:#174077}

        /* Mobile Accordion Drawer */
        .tsmn-burger{display:none;background:#f1f5f9;border:1px solid #cbd5e1;border-radius:9px;padding:8px 12px;font-size:13px;font-weight:800;color:#0f294d;cursor:pointer}
        #ts-mob-drawer{display:none;background:#fff;border-bottom:2px solid #21559B;padding:14px 20px 22px;max-height:80vh;overflow-y:auto}
        #ts-mob-drawer.open{display:block}
        .tsmd-grp{border-bottom:1px solid #e2e8f0;padding:10px 0}
        .tsmd-hd{width:100%;background:none;border:none;padding:6px 0;display:flex;justify-content:space-between;align-items:center;font-size:14.5px;font-weight:800;color:#0f294d;cursor:pointer;text-align:left}
        .tsmd-sub{display:none;padding:8px 0 4px 10px;flex-direction:column;gap:8px}
        .tsmd-grp.open .tsmd-sub{display:flex}
        .tsmd-sub a{font-size:13.5px;font-weight:600;color:#334155!important;text-decoration:none!important}

        @media(max-width:1080px){
            .tsmn-list{display:none}
            .tsmn-burger{display:inline-flex;align-items:center;gap:6px}
            .tsu-loc{display:none}
        }
        @media(max-width:600px){
            .tsu-right{display:none}
            .tsmn-cta{padding:8px 12px;font-size:12px}
        }
    </style>
    <?php
}, 5);

add_action('wp_body_open', function () {
    if (is_admin()) return;
    $b = 'https://www.technoservicesengineering.com';
    $logo = get_site_icon_url(192);
    if (!$logo && has_custom_logo()) {
        $img = wp_get_attachment_image_src(get_theme_mod('custom_logo'), 'medium');
        if (!empty($img[0])) $logo = $img[0];
    }
    ?>
    <div id="ts-util-bar">
        <div class="tsu-in">
            <div class="tsu-left">
                <span class="tsu-loc">Est. 2007 • Kolkata HQ | Guwahati | Maheshtala Works</span>
                <a class="tsu-link" href="tel:+919831690211">+91 98316 90211</a>
                <a class="tsu-link" href="tel:03335101659">033 3510 1659</a>
            </div>
            <div class="tsu-right">
                <a class="tsu-pill" href="<?php echo esc_url("$b/energy-audits/"); ?>">Pumping Energy Audits</a>
                <a class="tsu-link" href="<?php echo esc_url("$b/downloads/"); ?>">Corporate Profile &amp; OEMs</a>
                <a class="tsu-link" href="<?php echo esc_url("$b/careers/"); ?>">Careers &amp; Team</a>
                <a class="tsu-link" href="https://www.linkedin.com/company/techno-services-engineering-systems-pvt-ltd/" target="_blank" rel="noopener noreferrer">LinkedIn &nearr;</a>
            </div>
        </div>
    </div>

    <nav id="ts-mega-nav" aria-label="Primary Engineering Navigation">
        <div class="tsmn-in">
            <a class="tsmn-brand" href="<?php echo esc_url("$b/"); ?>">
                <?php if ($logo): ?><img src="<?php echo esc_url($logo); ?>" alt="Techno Services Logo"><?php endif; ?>
                <div class="tsmn-btxt">
                    <strong>Techno Services</strong>
                    <span>Concept to Commissioning</span>
                </div>
            </a>

            <ul class="tsmn-list">
                <!-- 1. SOLUTIONS & DIVISIONS -->
                <li class="tsmn-item">
                    <button type="button" class="tsmn-trig" aria-expanded="false">Solutions &amp; Divisions <span class="tsmn-caret">&#9662;</span></button>
                    <div class="tsmn-panel">
                        <div class="tsmn-p-in">
                            <div class="tsmn-cols-4">
                                <div class="tsmn-col" style="--mc:#21559B;">
                                    <h4><a href="<?php echo esc_url("$b/pumping/"); ?>">Industrial &amp; Building Pumping &rarr;</a></h4>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/intake/"); ?>">River Water &amp; Barge Intake</a></li>
                                        <li><a href="<?php echo esc_url("$b/slurry/"); ?>">Slurry &amp; Ash Handling</a></li>
                                        <li><a href="<?php echo esc_url("$b/mine-de-watering/"); ?>">Mine De-Watering (HT/LT)</a></li>
                                        <li><a href="<?php echo esc_url("$b/hydropneumatic-systems/"); ?>">Hydropneumatic Boosters</a></li>
                                        <li><a href="<?php echo esc_url("$b/hvac-pumps/"); ?>">HVAC &amp; Chilled Water Pumps</a></li>
                                    </ul>
                                </div>
                                <div class="tsmn-col" style="--mc:#0f766e;">
                                    <h4><a href="<?php echo esc_url("$b/treatment/"); ?>">Water, Wastewater &amp; Solar &rarr;</a></h4>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/wtp/"); ?>">Water Treatment Plants (WTP)</a></li>
                                        <li><a href="<?php echo esc_url("$b/ro/"); ?>">Industrial High-Recovery RO</a></li>
                                        <li><a href="<?php echo esc_url("$b/etp-stp/"); ?>">ETP &amp; STP Water Recycling</a></li>
                                        <li><a href="<?php echo esc_url("$b/renewable-energy-products/"); ?>">Smart Solar Potable Water <span class="tsmn-badge tsmn-badge-g">Solar</span></a></li>
                                    </ul>
                                </div>
                                <div class="tsmn-col" style="--mc:#d97706;">
                                    <h4><a href="<?php echo esc_url("$b/power-transmission/"); ?>">Power Drives &amp; Automation &rarr;</a></h4>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/ht-motor/"); ?>">HT Motors (Up to 11 kV)</a></li>
                                        <li><a href="<?php echo esc_url("$b/lt-motor/"); ?>">LT, IE3/IE5 &amp; Slip Ring Motors</a></li>
                                        <li><a href="<?php echo esc_url("$b/power-transmission/"); ?>">Helical/Worm Gearboxes &amp; Couplings</a></li>
                                        <li><a href="<?php echo esc_url("$b/automation/"); ?>">VFD Panels &amp; Plant Automation</a></li>
                                    </ul>
                                </div>
                                <div class="tsmn-col" style="--mc:#0284c7;">
                                    <h4><a href="<?php echo esc_url("$b/energy-audits/"); ?>">Diagnostics &amp; Lifecycle AMC &rarr;</a></h4>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/energy-audits/"); ?>">Pumping Energy Audits <span class="tsmn-badge">ROI Tool</span></a></li>
                                        <li><a href="<?php echo esc_url("$b/contact-us/"); ?>">Maheshtala Works &amp; Skid Assembly</a></li>
                                        <li><a href="<?php echo esc_url("$b/contact-us/"); ?>">24&times;7 Field Service &amp; AMC Desk</a></li>
                                        <li><a href="<?php echo esc_url("$b/downloads/"); ?>">Corporate Brochures &amp; Specs</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="tsmn-pfoot">
                                <span>Every system is engineered case-by-case to site duty—never self-selected from generic curves.</span>
                                <a href="<?php echo esc_url("$b/downloads/"); ?>" style="font-weight:800;color:#21559B;text-decoration:none;">Company Brochures &amp; Official OEM Portals &rarr;</a>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 2. AUTHORIZED OEMS -->
                <li class="tsmn-item">
                    <button type="button" class="tsmn-trig" aria-expanded="false">Authorized OEMs <span class="tsmn-caret">&#9662;</span></button>
                    <div class="tsmn-panel">
                        <div class="tsmn-p-in">
                            <div class="tsmn-oems">
                                <a class="tsmn-oem" href="<?php echo esc_url("$b/grundfos/"); ?>"><strong>Grundfos</strong><span>Intelligent Commercial, HVAC, Booster &amp; Dosing Pumps</span></a>
                                <a class="tsmn-oem" href="<?php echo esc_url("$b/ion-exchange/"); ?>"><strong>Ion Exchange</strong><span>WTP, High-Recovery RO, ETP, STP &amp; Water Recycling</span></a>
                                <a class="tsmn-oem" href="<?php echo esc_url("$b/aqua-machineries/"); ?>"><strong>Aqua Machineries</strong><span>Heavy River Intake, Submersible &amp; Mine De-Watering</span></a>
                                <a class="tsmn-oem" href="<?php echo esc_url("$b/sam-turbo/"); ?>"><strong>SAM Turbo</strong><span>High-Chrome Abrasive Slurry, Chemical &amp; Process Pumps</span></a>
                                <a class="tsmn-oem" href="<?php echo esc_url("$b/premium-transmission/"); ?>"><strong>Premium Transmission</strong><span>Industrial Helical/Worm Gearboxes &amp; Fluid Couplings</span></a>
                                <a class="tsmn-oem" href="<?php echo esc_url("$b/marathon/"); ?>"><strong>WEG / Marathon Motors</strong><span>IE3/IE5 Efficiency, Flameproof &amp; Hazardous-Area Motors</span></a>
                                <a class="tsmn-oem" href="<?php echo esc_url("$b/bharat-bijlee/"); ?>"><strong>Bharat Bijlee</strong><span>HT/LT Industrial Motors, Slip-Ring &amp; Drive Systems</span></a>
                                <a class="tsmn-oem" style="background:#eff6ff;border-color:#21559B;" href="<?php echo esc_url("$b/downloads/"); ?>"><strong>Official OEM Portals &rarr;</strong><span>Visit official principal sites &amp; Techno Services brochures</span></a>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 3. PROJECTS & SECTORS -->
                <li class="tsmn-item">
                    <button type="button" class="tsmn-trig" aria-expanded="false">Projects &amp; Sectors <span class="tsmn-caret">&#9662;</span></button>
                    <div class="tsmn-panel">
                        <div class="tsmn-p-in">
                            <div class="tsmn-cols-3">
                                <div class="tsmn-col" style="--mc:#21559B;">
                                    <h4>Execution Benchmarks</h4>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/projects/"); ?>">All Executed Projects &amp; Scope Matrix</a></li>
                                        <li><a href="<?php echo esc_url("$b/industrial/"); ?>">Heavy Industrial Installations</a></li>
                                        <li><a href="<?php echo esc_url("$b/infrastructure/"); ?>">Infrastructure &amp; Municipal Installations</a></li>
                                    </ul>
                                </div>
                                <div class="tsmn-col" style="--mc:#0f766e;">
                                    <h4>Core Sectors Served</h4>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/projects/#ts-scope-matrix"); ?>">Thermal Power, Mining &amp; Steel</a></li>
                                        <li><a href="<?php echo esc_url("$b/projects/#ts-scope-matrix"); ?>">Oil &amp; Gas Refineries &amp; PSUs</a></li>
                                        <li><a href="<?php echo esc_url("$b/projects/#ts-scope-matrix"); ?>">Defence, IT Parks &amp; Hospitality</a></li>
                                    </ul>
                                </div>
                                <div class="tsmn-col" style="--mc:#0284c7;">
                                    <h4>Verified Credentials</h4>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/about-us/#ts-performance-credentials"); ?>">Anonymized Performance Snapshots</a></li>
                                        <li><a href="<?php echo esc_url("$b/energy-audits/"); ?>">Regional Energy Audit ROI Estimator</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 4. COMPANY, TALENT & PRINCIPALS -->
                <li class="tsmn-item">
                    <button type="button" class="tsmn-trig" aria-expanded="false">Company &amp; Talent <span class="tsmn-caret">&#9662;</span></button>
                    <div class="tsmn-panel">
                        <div class="tsmn-p-in">
                            <div class="tsmn-cols-3">
                                <div class="tsmn-col" style="--mc:#21559B;">
                                    <h4>Organization</h4>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/about-us/"); ?>">About Us &amp; Regional Footprint</a></li>
                                        <li><a href="<?php echo esc_url("$b/about-us/#ts-performance-credentials"); ?>">For Technology Providers &amp; Principals</a></li>
                                        <li><a href="<?php echo esc_url("$b/downloads/"); ?>">Corporate Profile &amp; Brochures</a></li>
                                    </ul>
                                </div>
                                <div class="tsmn-col" style="--mc:#0284c7;">
                                    <h4>Team &amp; Careers</h4>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/careers/"); ?>">Engineering Squads &amp; Culture <span class="tsmn-badge tsmn-badge-g">Careers</span></a></li>
                                        <li><a href="<?php echo esc_url("$b/careers/"); ?>">Open Application &amp; Field Tracks</a></li>
                                    </ul>
                                </div>
                                <div class="tsmn-col" style="--mc:#0f766e;">
                                    <h4>3 Operational Hubs</h4>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/contact-us/"); ?>">Kolkata HQ (Tollygunge)</a></li>
                                        <li><a href="<?php echo esc_url("$b/contact-us/"); ?>">Guwahati Branch (Dispur)</a></li>
                                        <li><a href="<?php echo esc_url("$b/contact-us/"); ?>">Maheshtala Works (Palan Ind. Estate)</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <li class="tsmn-item">
                    <a class="tsmn-trig" href="<?php echo esc_url("$b/contact-us/"); ?>">Contact &amp; AMC</a>
                </li>
            </ul>

            <div style="display:flex;align-items:center;gap:10px;">
                <button type="button" class="tsmn-cta" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('Case-Specific Engineering Consultation');}else{window.location.href='<?php echo esc_js("$b/contact-us/"); ?>';}">Submit Your Case &rarr;</button>
                <button type="button" class="tsmn-burger" id="tsMobBtn" aria-expanded="false">&#9776; Menu</button>
            </div>
        </div>

        <!-- Mobile Layered Accordion Drawer -->
        <div id="ts-mob-drawer" aria-label="Mobile Navigation">
            <div class="tsmd-grp open">
                <button type="button" class="tsmd-hd">Solutions &amp; 4 Divisions <span>&#9662;</span></button>
                <div class="tsmd-sub">
                    <a href="<?php echo esc_url("$b/pumping/"); ?>">Industrial &amp; Building Pumping</a>
                    <a href="<?php echo esc_url("$b/intake/"); ?>">&bull; River Water &amp; Barge Intake</a>
                    <a href="<?php echo esc_url("$b/slurry/"); ?>">&bull; Slurry &amp; Ash Handling</a>
                    <a href="<?php echo esc_url("$b/mine-de-watering/"); ?>">&bull; Mine De-Watering</a>
                    <a href="<?php echo esc_url("$b/treatment/"); ?>">Water, RO, ETP &amp; STP Recycling</a>
                    <a href="<?php echo esc_url("$b/renewable-energy-products/"); ?>">Smart Solar Potable Water</a>
                    <a href="<?php echo esc_url("$b/power-transmission/"); ?>">HT/LT Motors, Gearboxes &amp; Drives</a>
                    <a href="<?php echo esc_url("$b/energy-audits/"); ?>">Pumping Energy Audits (ROI Simulator)</a>
                </div>
            </div>
            <div class="tsmd-grp">
                <button type="button" class="tsmd-hd">Authorized OEMs (7 Principals) <span>&#9662;</span></button>
                <div class="tsmd-sub">
                    <a href="<?php echo esc_url("$b/grundfos/"); ?>">Grundfos</a>
                    <a href="<?php echo esc_url("$b/ion-exchange/"); ?>">Ion Exchange</a>
                    <a href="<?php echo esc_url("$b/aqua-machineries/"); ?>">Aqua Machineries</a>
                    <a href="<?php echo esc_url("$b/sam-turbo/"); ?>">SAM Turbo</a>
                    <a href="<?php echo esc_url("$b/premium-transmission/"); ?>">Premium Transmission</a>
                    <a href="<?php echo esc_url("$b/marathon/"); ?>">WEG / Marathon Motors</a>
                    <a href="<?php echo esc_url("$b/bharat-bijlee/"); ?>">Bharat Bijlee</a>
                </div>
            </div>
            <div class="tsmd-grp">
                <button type="button" class="tsmd-hd">Projects, Company &amp; Careers <span>&#9662;</span></button>
                <div class="tsmd-sub">
                    <a href="<?php echo esc_url("$b/projects/"); ?>">Executed Projects &amp; Scope Matrix</a>
                    <a href="<?php echo esc_url("$b/industrial/"); ?>">Industrial Installations</a>
                    <a href="<?php echo esc_url("$b/infrastructure/"); ?>">Infrastructure Installations</a>
                    <a href="<?php echo esc_url("$b/about-us/"); ?>">About Us &amp; Performance Snapshots</a>
                    <a href="<?php echo esc_url("$b/careers/"); ?>">Careers &amp; Engineering Team</a>
                    <a href="<?php echo esc_url("$b/downloads/"); ?>">Corporate Profile &amp; Brochures</a>
                    <a href="<?php echo esc_url("$b/contact-us/"); ?>">Contact &amp; 24&times;7 AMC Desk</a>
                </div>
            </div>
        </div>
    </nav>
    <script>
    document.body.classList.add('ts-layered-nav-active');
    (function(){
        var btn = document.getElementById('tsMobBtn');
        var drw = document.getElementById('ts-mob-drawer');
        if (btn && drw) {
            btn.addEventListener('click', function(){
                var open = drw.classList.toggle('open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
        document.querySelectorAll('#ts-mob-drawer .tsmd-hd').forEach(function(h){
            h.addEventListener('click', function(){ h.parentElement.classList.toggle('open'); });
        });
        document.querySelectorAll('#ts-mega-nav .tsmn-item').forEach(function(it){
            var t = it.querySelector('button.tsmn-trig');
            if (!t) return;
            t.addEventListener('click', function(e){
                e.stopPropagation();
                var wasOpen = it.classList.contains('ts-open');
                document.querySelectorAll('#ts-mega-nav .tsmn-item').forEach(function(x){ x.classList.remove('ts-open'); });
                if (!wasOpen) it.classList.add('ts-open');
            });
        });
        document.addEventListener('click', function(){
            document.querySelectorAll('#ts-mega-nav .tsmn-item').forEach(function(x){ x.classList.remove('ts-open'); });
        });
    })();
    </script>
    <?php
}, 5);

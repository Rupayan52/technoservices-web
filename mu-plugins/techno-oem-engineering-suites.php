<?php
/**
 * Plugin Name: Techno Services 7-OEM Interactive Engineering Suites
 * Description: Injects brand-specific interactive engineering utilities into all 7 OEM pages (1943, 1945, 1947, 1949, 1951, 1953, 1955), wired to tsOpenModal and Neon sendBeacon telemetry.
 */
if (!defined('ABSPATH')) exit;

function ts_oem_suite_map() {
    return [
        1943 => 'grundfos',
        1945 => 'ion-exchange',
        1947 => 'aqua-machineries',
        1949 => 'sam-turbo',
        1951 => 'premium',
        1953 => 'marathon-motors',
        1955 => 'bharat-bijlee',
    ];
}

add_filter('litespeed_optimize_js_excludes', function ($list) {
    $list[] = 'ts-oem-suites-js';
    return $list;
});

add_action('wp_head', function () {
    $map = ts_oem_suite_map();
    if (!is_page(array_keys($map))) return; ?>
    <style id="ts-oem-suites-css">
        .tsos-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 4px solid var(--tso-acc, #0284c7);
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
        }
        .tsos-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; align-items: start; }
        .tsos-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        .tsos-grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
        .tsos-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; }
        .tsos-dark { background: linear-gradient(135deg, #0b1120 0%, var(--tso-dark, #0f172a) 100%); color: #f8fafc; border-radius: 14px; padding: 20px; }
        .tsos-field { margin-bottom: 14px; }
        .tsos-field label { display: flex; justify-content: space-between; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 6px; }
        .tsos-field label span { color: var(--tso-acc, #0284c7); font-weight: 800; }
        .tsos-input, .tsos-select {
            width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;
            font-size: 13.5px; color: #0f172a; background: #fff; box-sizing: border-box;
        }
        .tsos-range { width: 100%; accent-color: var(--tso-acc, #0284c7); cursor: pointer; }
        .tsos-stat { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; }
        .tsos-stat-lbl { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #64748b; margin-bottom: 4px; }
        .tsos-stat-val { font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.15; }
        .tsos-stat-sub { font-size: 12px; color: #475569; margin-top: 4px; }
        .tsos-bar-track { display: flex; height: 22px; border-radius: 999px; overflow: hidden; background: #e2e8f0; margin: 12px 0 8px; }
        .tsos-bar-seg { display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; color: #fff; white-space: nowrap; }
        .tsos-pill-row { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
        .tsos-pill {
            border: 1px solid #cbd5e1; background: #ffffff; color: #1e293b !important;
            padding: 7px 14px; border-radius: 999px; font-size: 12.5px; font-weight: 700; cursor: pointer;
            transition: all .18s ease;
        }
        .tsos-pill:hover { border-color: var(--tso-acc, #0284c7); color: var(--tso-acc, #0284c7) !important; }
        .tsos-pill.active { background: var(--tso-acc, #0284c7) !important; color: #ffffff !important; border-color: var(--tso-acc, #0284c7) !important; }
        .tsos-cta {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            background: var(--tso-acc, #0284c7) !important; color: #ffffff !important;
            border: none; border-radius: 10px; padding: 11px 18px; font-size: 13.5px; font-weight: 700;
            cursor: pointer; text-decoration: none !important; transition: transform .15s ease, opacity .15s ease;
        }
        .tsos-cta:hover { opacity: 0.94; transform: translateY(-1px); color: #ffffff !important; }
        .tsos-cta-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }
        .tsos-note { font-size: 12px; color: #64748b; line-height: 1.55; margin-top: 10px; }
        .tsos-step { background: #fff; border: 1px solid #e2e8f0; border-left: 4px solid var(--tso-acc, #0284c7); border-radius: 10px; padding: 12px 14px; }
        .tsos-step strong { display: block; font-size: 13.5px; color: #0f172a; margin-bottom: 3px; }
        .tsos-step span { font-size: 12.5px; color: #475569; line-height: 1.45; }
        .tsos-table-wrap { overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 12px; }
        .tsos-table { width: 100%; border-collapse: collapse; font-size: 13px; background: #fff; margin: 0; }
        .tsos-table th { background: #f1f5f9; color: #0f172a; font-weight: 800; text-align: left; padding: 11px 12px; border-bottom: 1px solid #cbd5e1; white-space: nowrap; }
        .tsos-table td { padding: 11px 12px; border-bottom: 1px solid #e2e8f0; color: #334155; vertical-align: middle; }
        .tsos-table tr:last-child td { border-bottom: none; }
        .tsos-badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 800; background: #e0f2fe; color: #0369a1; }
        .tsos-badge-warn { background: #fef3c7; color: #92400e; }
        .tsos-badge-ok { background: #dcfce7; color: #166534; }
        .tsos-svg-node { cursor: pointer; transition: transform .18s ease, opacity .18s ease; }
        .tsos-svg-node:hover { opacity: 0.9; }
        .tsos-svg-node.active rect { stroke: #0f172a; stroke-width: 3; }
        .tsos-meter { height: 10px; background: #e2e8f0; border-radius: 999px; overflow: hidden; margin-top: 6px; }
        .tsos-meter > div { height: 100%; background: var(--tso-acc, #0284c7); transition: width .25s ease; }
        @media (max-width: 860px) {
            .tsos-grid-2, .tsos-grid-3, .tsos-grid-4 { grid-template-columns: 1fr; }
            .tsos-card { padding: 20px; }
        }
    </style>
<?php }, 105);

function ts_render_oem_suite_html($slug) {
    ob_start();

    if ($slug === 'grundfos'): ?>
    <section class="tso-sec tso-suite-sec" id="ts-oem-suite-grundfos" data-oem-suite="grundfos">
        <div class="tso-sec-kicker">Grundfos Lifecycle Engineering • ISO 14414 Energy Check</div>
        <h2 class="tso-h2">10-Year Pump Lifecycle Cost (LCC) &amp; Energy Audit Simulator</h2>
        <p class="tso-lead">Across a 10-year operating life, roughly <strong>85% of a pump&#8217;s total cost is electricity</strong>, 10% is maintenance, and only 5% is initial purchase price. Model your Eastern India utility tariff below to quantify OpEx savings before scheduling a non-intrusive ultrasonic Energy Check.</p>
        <div class="tsos-card">
            <div class="tsos-grid-2">
                <div class="tsos-box">
                    <div class="tsos-field">
                        <label>Installed Pump Motor Power <span id="gfKwLbl">45 kW</span></label>
                        <input type="range" class="tsos-range" id="gfKw" min="15" max="250" step="5" value="45">
                    </div>
                    <div class="tsos-field">
                        <label>Daily Operating Hours <span id="gfHrsLbl">16 hrs/day</span></label>
                        <input type="range" class="tsos-range" id="gfHrs" min="6" max="24" step="1" value="16">
                    </div>
                    <div class="tsos-field">
                        <label>Regional Industrial Tariff</label>
                        <select class="tsos-select" id="gfTariff">
                            <option value="9.80">CESC (Kolkata Industrial) — ₹9.80 / kWh</option>
                            <option value="9.20">WBSEDCL (West Bengal HT) — ₹9.20 / kWh</option>
                            <option value="8.60">APDCL (Assam / North-East) — ₹8.60 / kWh</option>
                            <option value="9.50">Odisha / Jharkhand Industrial Avg — ₹9.50 / kWh</option>
                        </select>
                    </div>
                    <div class="tsos-field" style="margin-bottom:0;">
                        <label>Current Pump Operating Profile</label>
                        <select class="tsos-select" id="gfProfile">
                            <option value="0.28">Fixed-Speed Pump with Throttle Valve (High Waste)</option>
                            <option value="0.22">Aging IE1/IE2 Constant-Speed Booster or HVAC Unit</option>
                            <option value="0.14">Legacy VFD Retrofit (Upgrading to IE5 PM + Hydro-MPC)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <div class="tsos-dark" style="margin-bottom:14px;">
                        <div class="tsos-stat-lbl" style="color:#7dd3fc;">10-Year Lifecycle Cost Breakdown (85 / 10 / 5 Rule)</div>
                        <div style="font-size:28px;font-weight:800;margin:4px 0;" id="gfTenYr">₹1.91 Cr</div>
                        <div style="font-size:12.5px;color:#cbd5e1;">Estimated 10-year electricity spend alone on this duty point</div>
                        <div class="tsos-bar-track">
                            <div class="tsos-bar-seg" style="width:85%;background:#0284c7;">85% Energy</div>
                            <div class="tsos-bar-seg" style="width:10%;background:#475569;">10%</div>
                            <div class="tsos-bar-seg" style="width:5%;background:#94a3b8;">5%</div>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:11.5px;color:#cbd5e1;">
                            <span>Electricity (85%)</span><span>Maintenance (10%)</span><span>CapEx (5%)</span>
                        </div>
                    </div>
                    <div class="tsos-grid-2" style="gap:12px;margin-bottom:14px;">
                        <div class="tsos-stat">
                            <div class="tsos-stat-lbl">Est. Annual Energy Saved</div>
                            <div class="tsos-stat-val" id="gfSaveKwh">54,500 kWh</div>
                            <div class="tsos-stat-sub">With IE5 PM &amp; constant-pressure control</div>
                        </div>
                        <div class="tsos-stat">
                            <div class="tsos-stat-lbl">Est. Annual Utility Saving</div>
                            <div class="tsos-stat-val" style="color:var(--tso-acc);" id="gfSaveInr">₹5.34 L/yr</div>
                            <div class="tsos-stat-sub" id="gfSaveCo2">~44.7 t CO₂/yr cut</div>
                        </div>
                    </div>
                    <button type="button" class="tsos-cta" style="width:100%;" id="gfCta">Schedule Zero-Downtime Ultrasonic Audit →</button>
                </div>
            </div>
            <div class="tsos-grid-3" style="margin-top:20px;">
                <div class="tsos-step"><strong>Step 1 · Non-Intrusive Field Logging</strong><span>Clamp-on ultrasonic flowmeter &amp; power logger capture live duty without cutting pipes or halting production.</span></div>
                <div class="tsos-step"><strong>Step 2 · Duty-Point Efficiency Audit</strong><span>Compare actual wire-to-water efficiency against your plant&#8217;s variable flow load across CESC / WBSEDCL / APDCL tariffs.</span></div>
                <div class="tsos-step"><strong>Step 3 · Case-Specific Engineering Proposal</strong><span>Receive an exact LCC payback dossier and Concept to Commissioning upgrade roadmap—no guesswork or self-selection.</span></div>
            </div>
            <div class="tsos-grid-2" id="ts-gf-rep-bim" style="margin-top:20px;padding-top:20px;border-top:1px solid #e2e8f0;">
                <div class="tsos-box">
                    <div class="tsos-stat-lbl" style="color:var(--tso-acc);margin-bottom:6px;">Cross-Brand Pump Replacement Desk</div>
                    <h3 style="margin:0 0 6px;font-size:17px;color:#0f172a;">Replacing Kirloskar, KSB, Wilo, CRI or Aging Grundfos?</h3>
                    <p style="margin:0 0 12px;font-size:13px;color:#475569;line-height:1.5;">Share your existing model or duty point. Our engineers run a verified replacement and IE5 Lifecycle Cost check—no curve self-selection risk.</p>
                    <div class="tsos-grid-2" style="gap:10px;margin-bottom:10px;">
                        <select class="tsos-select" id="gfRepBrand">
                            <option value="Kirloskar">Kirloskar</option>
                            <option value="KSB">KSB</option>
                            <option value="Wilo">Wilo</option>
                            <option value="CRI">CRI Pumps</option>
                            <option value="Legacy Grundfos">Aging Grundfos Unit</option>
                            <option value="Other OEM">Other Pump Brand</option>
                        </select>
                        <input type="text" class="tsos-input" id="gfRepModel" placeholder="Model / kW / Flow-Head (e.g. KPD 65/26)">
                    </div>
                    <button type="button" class="tsos-cta" style="width:100%;" id="gfRepBtn">Request Case-Specific Replacement Brief →</button>
                </div>
                <div class="tsos-box">
                    <div class="tsos-stat-lbl" style="color:var(--tso-acc);margin-bottom:6px;">MEP Consultants &amp; Architects</div>
                    <h3 style="margin:0 0 6px;font-size:17px;color:#0f172a;">Certified Revit BIM, AutoCAD &amp; Tender Spec Pack</h3>
                    <p style="margin:0 0 12px;font-size:13px;color:#475569;line-height:1.5;">Designing a hospital, hotel, high-rise, or plant utility? Request engineer-verified CAD/BIM files and Concept to Commissioning BOQ specs.</p>
                    <div class="tsos-grid-2" style="gap:10px;margin-bottom:10px;">
                        <select class="tsos-select" id="gfBimFamily">
                            <option value="Hydro-MPC Boosters">Hydro-MPC Booster Skids</option>
                            <option value="CR / CRN Multistage">CR / CRN Vertical Multistage</option>
                            <option value="TPE / NBE HVAC Pumps">TPE / NBE Smart HVAC Pumps</option>
                            <option value="SE / SL Wastewater">SE / SL Non-Clog Wastewater</option>
                        </select>
                        <select class="tsos-select" id="gfBimFormat">
                            <option value="Revit BIM (.rfa) + Datasheet">Revit BIM (.rfa) + Datasheet</option>
                            <option value="AutoCAD 2D/3D (.dwg/.step)">AutoCAD 2D/3D (.dwg/.step)</option>
                            <option value="Tender BOQ &amp; Spec Pack">Tender BOQ &amp; Spec Pack</option>
                            <option value="ISO 14414 LCC Audit Pack">ISO 14414 LCC Audit Pack</option>
                        </select>
                    </div>
                    <button type="button" class="tsos-cta" style="width:100%;background:#0f294d!important;" id="gfBimBtn">Request Certified BIM / CAD Pack →</button>
                </div>
            </div>
        </div>
    </section>

    <?php elseif ($slug === 'ion-exchange'): ?>
    <section class="tso-sec tso-suite-sec" id="ts-oem-suite-ion" data-oem-suite="ion-exchange">
        <div class="tso-sec-kicker">Ion Exchange Total Water Management • Circular Recovery Architecture</div>
        <h2 class="tso-h2">Interactive Plant Water-Balance &amp; ZLD Recovery Loop</h2>
        <p class="tso-lead">Click any stage in the industrial water loop below to inspect INDION&#174; resin, Hydramem&#174; membrane, and CPCB/NGT compliance targets—then estimate annual freshwater reclamation for your facility.</p>
        <div class="tsos-card">
            <div class="tsos-grid-2">
                <div class="tsos-box" style="padding:14px;">
                    <svg viewBox="0 0 520 310" width="100%" height="auto" role="img" aria-label="Total Water Management Circular Loop" style="display:block;">
                        <defs>
                            <marker id="ieArrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                                <path d="M 0 1 L 10 5 L 0 9 z" fill="#0f766e"/>
                            </marker>
                        </defs>
                        <path d="M 225 65 L 295 65" stroke="#0f766e" stroke-width="3" fill="none" marker-end="url(#ieArrow)"/>
                        <path d="M 405 110 L 405 185" stroke="#0f766e" stroke-width="3" fill="none" marker-end="url(#ieArrow)"/>
                        <path d="M 295 235 L 225 235" stroke="#0f766e" stroke-width="3" fill="none" marker-end="url(#ieArrow)"/>
                        <path d="M 115 185 L 115 112" stroke="#0f766e" stroke-width="3" stroke-dasharray="6 4" fill="none" marker-end="url(#ieArrow)"/>
                        <text x="260" y="152" text-anchor="middle" font-size="12" font-weight="800" fill="#0f766e">UP TO 90–95%</text>
                        <text x="260" y="168" text-anchor="middle" font-size="11" font-weight="700" fill="#475569">WATER REUSE LOOP</text>

                        <g class="tsos-svg-node active" data-ie-stage="wtp">
                            <rect x="20" y="25" width="200" height="82" rx="12" fill="#0f766e"/>
                            <text x="120" y="56" text-anchor="middle" font-size="13" font-weight="800" fill="#fff">1. Raw Intake &amp; WTP</text>
                            <text x="120" y="76" text-anchor="middle" font-size="11" fill="#ccfbf1">Clarification • DMF • Softening</text>
                        </g>
                        <g class="tsos-svg-node" data-ie-stage="ro">
                            <rect x="300" y="25" width="200" height="82" rx="12" fill="#0d9488"/>
                            <text x="400" y="56" text-anchor="middle" font-size="13" font-weight="800" fill="#fff">2. Process DM &amp; RO</text>
                            <text x="400" y="76" text-anchor="middle" font-size="11" fill="#ccfbf1">INDION® Resins • High-Recovery RO</text>
                        </g>
                        <g class="tsos-svg-node" data-ie-stage="etp">
                            <rect x="300" y="192" width="200" height="82" rx="12" fill="#065f46"/>
                            <text x="400" y="223" text-anchor="middle" font-size="13" font-weight="800" fill="#fff">3. ETP &amp; 1,200+ KLD STP</text>
                            <text x="400" y="243" text-anchor="middle" font-size="11" fill="#d1fae5">MBBR / SBR / MBR • CPCB Norms</text>
                        </g>
                        <g class="tsos-svg-node" data-ie-stage="zld">
                            <rect x="20" y="192" width="200" height="82" rx="12" fill="#115e59"/>
                            <text x="120" y="223" text-anchor="middle" font-size="13" font-weight="800" fill="#fff">4. Tertiary &amp; ZLD Reuse</text>
                            <text x="120" y="243" text-anchor="middle" font-size="11" fill="#ccfbf1">UF + Reject RO • Cooling Makeup</text>
                        </g>
                    </svg>
                    <div id="ieStageDetail" style="background:#fff;border:1px solid #e2e8f0;border-left:4px solid #0f766e;border-radius:10px;padding:14px;margin-top:12px;">
                        <strong id="ieStTitle" style="display:block;color:#0f172a;font-size:15px;margin-bottom:4px;">1. Raw Water Intake &amp; Potable / Utility WTP</strong>
                        <p id="ieStDesc" style="margin:0 0 8px;font-size:13px;color:#475569;line-height:1.55;">High-rate tube settlers, dual-media &amp; activated carbon filters, and INDION® ion-exchange softeners conditioned for silt-heavy Eastern India river and borewell sources.</p>
                        <div id="ieStKpi" style="font-size:12px;font-weight:700;color:#0f766e;">Target KPIs: Outlet Turbidity &lt; 1 NTU • Total Hardness &lt; 5 ppm • FRP / MSRL / SS316 Skids</div>
                    </div>
                </div>
                <div>
                    <div class="tsos-box" style="margin-bottom:14px;">
                        <div class="tsos-field">
                            <label>Facility Daily Water / Effluent Flow <span id="ieKldLbl">200 KLD</span></label>
                            <input type="range" class="tsos-range" id="ieKld" min="10" max="1500" step="10" value="200">
                        </div>
                        <div class="tsos-field" style="margin-bottom:0;">
                            <label>Target Reuse / ZLD Recovery Rate <span id="ieRecLbl">85%</span></label>
                            <input type="range" class="tsos-range" id="ieRec" min="70" max="95" step="1" value="85">
                        </div>
                    </div>
                    <div class="tsos-grid-2" style="gap:12px;margin-bottom:14px;">
                        <div class="tsos-stat">
                            <div class="tsos-stat-lbl">Daily Reclaimed Water</div>
                            <div class="tsos-stat-val" style="color:#0f766e;" id="ieDaily">170 KLD</div>
                            <div class="tsos-stat-sub">Returned to cooling, flushing &amp; utility</div>
                        </div>
                        <div class="tsos-stat">
                            <div class="tsos-stat-lbl">Annual Fresh Water Saved</div>
                            <div class="tsos-stat-val" id="ieAnnual">56.1 ML/yr</div>
                            <div class="tsos-stat-sub">Based on 330 operating days/year</div>
                        </div>
                    </div>
                    <div class="tsos-stat" style="margin-bottom:14px;background:#f0fdfa;border-color:#99f6e4;">
                        <div class="tsos-stat-lbl" style="color:#0f766e;">Concept to Commissioning Delivery</div>
                        <div style="font-size:13px;color:#134e4a;line-height:1.5;">Includes raw-water lab profiling, civil/mechanical sizing, INDION® chemical dosing, CPCB/NGT audit documentation, and AMC membrane care.</div>
                    </div>
                    <button type="button" class="tsos-cta" style="width:100%;" id="ieCta">Request Water-Balance &amp; ZLD Engineering Proposal →</button>
                </div>
            </div>
        </div>
    </section>

    <?php elseif ($slug === 'aqua-machineries'): ?>
    <section class="tso-sec tso-suite-sec" id="ts-oem-suite-aqua" data-oem-suite="aqua-machineries">
        <div class="tso-sec-kicker">Aqua Machineries • Mechanical Failure-Mode Diagnostic</div>
        <h2 class="tso-h2">Conventional Long-Shaft VT vs. Engineered Submerged VT &amp; HT Submersible</h2>
        <p class="tso-lead">Select your site operating condition below to compare why deep-sump, silt-laden, and VFD-driven plants eliminate line-shaft vibration and flood-outage failures with Aqua Machineries submerged architecture.</p>
        <div class="tsos-card">
            <div class="tsos-pill-row" id="aqPills">
                <button type="button" class="tsos-pill active" data-aq="mine">Open-Cast Mine De-Watering (650 HP HT)</button>
                <button type="button" class="tsos-pill" data-aq="intake">Silt-Laden River Intake &amp; Salvage</button>
                <button type="button" class="tsos-pill" data-aq="vfd">Variable-Flow VFD &amp; Resonance Control</button>
                <button type="button" class="tsos-pill" data-aq="flood">Flood-Prone &amp; Shallow-Suction Sump</button>
            </div>
            <div class="tsos-grid-2">
                <div class="tsos-box" style="padding:14px;">
                    <svg viewBox="0 0 500 250" width="100%" height="auto" role="img" aria-label="Conventional VT vs Submerged VT Architecture" style="display:block;">
                        <rect x="8" y="8" width="232" height="234" rx="12" fill="#fff1f2" stroke="#fecdd3"/>
                        <text x="124" y="30" text-anchor="middle" font-size="12" font-weight="800" fill="#9f1239">CONVENTIONAL LONG-SHAFT VT</text>
                        <rect x="92" y="42" width="64" height="30" rx="5" fill="#64748b"/>
                        <text x="124" y="61" text-anchor="middle" font-size="10" font-weight="700" fill="#fff">Top Motor</text>
                        <line x1="124" y1="72" x2="124" y2="188" stroke="#be123c" stroke-width="5" stroke-dasharray="6 3"/>
                        <circle cx="124" cy="106" r="5" fill="#e11d48"/><circle cx="124" cy="138" r="5" fill="#e11d48"/><circle cx="124" cy="168" r="5" fill="#e11d48"/>
                        <text x="190" y="132" text-anchor="middle" font-size="9.5" font-weight="700" fill="#9f1239">Exposed</text>
                        <text x="190" y="144" text-anchor="middle" font-size="9.5" font-weight="700" fill="#9f1239">Line-Shaft</text>
                        <text x="190" y="156" text-anchor="middle" font-size="9.5" font-weight="700" fill="#9f1239">Bearings</text>
                        <rect x="96" y="188" width="56" height="28" rx="6" fill="#475569"/>
                        <text x="124" y="206" text-anchor="middle" font-size="10" font-weight="700" fill="#fff">Bowl Unit</text>
                        <text x="124" y="232" text-anchor="middle" font-size="10" font-weight="700" fill="#881337">High Whipping • Silt Wear • Flood Risk</text>

                        <rect x="260" y="8" width="232" height="234" rx="12" fill="#f0f9ff" stroke="#bae6fd"/>
                        <text x="376" y="30" text-anchor="middle" font-size="12" font-weight="800" fill="#0369a1">AQUA SUBMERGED VT / HT UNIT</text>
                        <rect x="280" y="76" width="192" height="12" rx="4" fill="#0284c7" opacity="0.25"/>
                        <text x="376" y="68" text-anchor="middle" font-size="10" font-weight="700" fill="#0369a1">No Heavy Overhead Motor House</text>
                        <line x1="376" y1="88" x2="376" y2="144" stroke="#0369a1" stroke-width="7"/>
                        <rect x="336" y="144" width="80" height="68" rx="10" fill="#0369a1"/>
                        <text x="376" y="170" text-anchor="middle" font-size="10.5" font-weight="800" fill="#fff">Short-Shaft</text>
                        <text x="376" y="185" text-anchor="middle" font-size="10" fill="#e0f2fe">IP68 Sealed</text>
                        <text x="376" y="199" text-anchor="middle" font-size="9.5" fill="#bae6fd">HT / Submerged</text>
                        <text x="376" y="232" text-anchor="middle" font-size="10" font-weight="700" fill="#0c4a6e">Zero Shaft Whip • VFD Safe • Floodproof</text>
                    </svg>
                    <p class="tsos-note" id="aqSummary"><strong>Mine De-Watering Verdict:</strong> Pontoon-mounted 3.3 kV / 6.6 kV HT submersibles eliminate deep civil pump-houses and survive monsoon pit flooding with zero line-shaft alignment downtime.</p>
                </div>
                <div>
                    <div class="tsos-table-wrap" style="margin-bottom:14px;">
                        <table class="tsos-table">
                            <thead><tr><th>Diagnostic Factor</th><th>Conventional VT</th><th>Aqua Engineered</th></tr></thead>
                            <tbody id="aqRows"></tbody>
                        </table>
                    </div>
                    <button type="button" class="tsos-cta" style="width:100%;" id="aqCta">Request Site-Specific Pontoon / Submerged VT Sizing →</button>
                </div>
            </div>
        </div>
    </section>

    <?php elseif ($slug === 'sam-turbo'): ?>
    <section class="tso-sec tso-suite-sec" id="ts-oem-suite-sam" data-oem-suite="sam-turbo">
        <div class="tso-sec-kicker">SAM Turbo • 7-Parameter Duty Intake &amp; Captive Metallurgy</div>
        <h2 class="tso-h2">Case-Specific 7-Input Duty Builder (Zero Curve Self-Selection)</h2>
        <p class="tso-lead">Abrasive slurry, hot chemical process, and river-intake duties cannot be sized from generic catalog curves. Configure your 7 process parameters below to preview the preliminary metallurgy envelope and send the full duty sheet straight to our Kolkata engineering desk.</p>
        <div class="tsos-card">
            <div class="tsos-grid-2">
                <div class="tsos-box">
                    <div class="tsos-grid-2" style="gap:12px;">
                        <div class="tsos-field">
                            <label>1. Flow Rate (m³/hr)</label>
                            <input type="number" class="tsos-input" id="smFlow" min="5" max="15000" value="350">
                        </div>
                        <div class="tsos-field">
                            <label>2. Total Dynamic Head (m)</label>
                            <input type="number" class="tsos-input" id="smHead" min="5" max="250" value="48">
                        </div>
                    </div>
                    <div class="tsos-field">
                        <label>3. Fluid Medium / Chemistry</label>
                        <select class="tsos-select" id="smFluid">
                            <option value="slurry">Ash / Iron-Ore / Coal Mineral Slurry</option>
                            <option value="river">Raw River Water / Refinery Intake</option>
                            <option value="chemical">Corrosive Acid / Alkali / Chemical Process</option>
                            <option value="pulp">Paper Stock / Fibrous Mill Effluent</option>
                        </select>
                    </div>
                    <div class="tsos-grid-2" style="gap:12px;">
                        <div class="tsos-field">
                            <label>4. Fluid Temperature (°C)</label>
                            <input type="number" class="tsos-input" id="smTemp" min="5" max="240" value="45">
                        </div>
                        <div class="tsos-field">
                            <label>5. Solids &amp; Abrasiveness</label>
                            <select class="tsos-select" id="smSolids">
                                <option value="heavy">Heavy Abrasive Solids (15–40% wt)</option>
                                <option value="moderate">Moderate Silt / Fines (2–15% wt)</option>
                                <option value="clear">Clear / Low Solids (&lt; 2% wt)</option>
                            </select>
                        </div>
                    </div>
                    <div class="tsos-grid-2" style="gap:12px;">
                        <div class="tsos-field" style="margin-bottom:0;">
                            <label>6. Suction &amp; NPSH Condition</label>
                            <select class="tsos-select" id="smNpsh">
                                <option value="flooded">Flooded Suction (Positive Head)</option>
                                <option value="barge">Barge / Negative Lift Intake</option>
                                <option value="low_npsh">Hot / Low NPSHa Vacuum Duty</option>
                            </select>
                        </div>
                        <div class="tsos-field" style="margin-bottom:0;">
                            <label>7. Operating Duty Cycle</label>
                            <select class="tsos-select" id="smDuty">
                                <option value="24x7">Continuous 24×7 Heavy Industrial</option>
                                <option value="batch">Intermittent / Batch Transfer</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="tsos-dark" style="margin-bottom:14px;">
                        <div class="tsos-stat-lbl" style="color:#fcd34d;">Preliminary Metallurgy &amp; Hydraulic Envelope</div>
                        <div style="font-size:21px;font-weight:800;margin:6px 0;" id="smAlloy">27% High-Chrome White Iron (ASTM A532 IIIA)</div>
                        <div style="font-size:13px;color:#e2e8f0;line-height:1.55;" id="smConfig">Thick-section abrasion-resistant slurry casing with recessed/open impeller, expeller or flushed mechanical seal, and heavy-duty bearing frame.</div>
                    </div>
                    <div class="tsos-grid-2" style="gap:12px;margin-bottom:14px;">
                        <div class="tsos-stat">
                            <div class="tsos-stat-lbl">Hydraulic Power Indicated</div>
                            <div class="tsos-stat-val" id="smPower">~66 kW</div>
                            <div class="tsos-stat-sub">Exact motor sizing adjusted for specific gravity</div>
                        </div>
                        <div class="tsos-stat">
                            <div class="tsos-stat-lbl">NPSH / Seal Advisory</div>
                            <div class="tsos-stat-val" style="font-size:15px;" id="smSeal">Gland / Dual Flush Seal</div>
                            <div class="tsos-stat-sub" id="smNpshNote">Verified against vapor pressure &amp; suction line loss</div>
                        </div>
                    </div>
                    <button type="button" class="tsos-cta" style="width:100%;" id="smCta">Submit 7-Parameter Duty Sheet for Engineering Sizing →</button>
                    <p class="tsos-note">Compliance Notice: Indicative metallurgy guide only. Final impeller trim, shaft deflection, and NPSH margin are engineered case-by-case by Techno Services (Kolkata HQ &amp; Maheshtala Works).</p>
                </div>
            </div>
        </div>
    </section>

    <?php elseif ($slug === 'premium'): ?>
    <section class="tso-sec tso-suite-sec" id="ts-oem-suite-premium" data-oem-suite="premium">
        <div class="tso-sec-kicker">Premium Transmission • Drive-Train Protection &amp; Load Matching</div>
        <h2 class="tso-h2">Driven-Equipment Shock-Load &amp; Coupling Pairing Selector</h2>
        <p class="tso-lead">Select your heavy industrial machine below to evaluate starting-inertia risk, recommended helical/planetary gearbox architecture, and whether Constant-Fill or Variable-Speed Scoop fluid couplings protect your motor best.</p>
        <div class="tsos-card">
            <div class="tsos-pill-row" id="prPills">
                <button type="button" class="tsos-pill active" data-pr="conveyor">Belt Conveyor (Loaded Start)</button>
                <button type="button" class="tsos-pill" data-pr="crusher">Jaw / Impact Crusher</button>
                <button type="button" class="tsos-pill" data-pr="mill">Ball / Coal / SAG Mill</button>
                <button type="button" class="tsos-pill" data-pr="pump">Heavy Slurry Pump / Boiler Fan</button>
                <button type="button" class="tsos-pill" data-pr="agitator">Industrial Agitator / Cooling Tower</button>
            </div>
            <div class="tsos-grid-2">
                <div class="tsos-dark">
                    <div class="tsos-stat-lbl" style="color:#fcd34d;">Recommended Drive-Train Architecture</div>
                    <div style="font-size:21px;font-weight:800;margin:6px 0;" id="prArch">Bevel-Helical Gearbox + Delay-Fill Constant Fluid Coupling</div>
                    <p style="font-size:13.5px;color:#e2e8f0;line-height:1.6;margin:0 0 14px;" id="prDesc">Smooths high-inertia belt acceleration, protects the belt splice from tearing, and isolates the drive motor from jam-induced stall spikes.</p>
                    <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700;color:#fde68a;">
                        <span>Shock-Load &amp; Stall Risk Severity</span><span id="prRiskLbl">High (85/100)</span>
                    </div>
                    <div class="tsos-meter"><div id="prRiskBar" style="width:85%;background:#f59e0b;"></div></div>
                </div>
                <div>
                    <div class="tsos-grid-2" style="gap:12px;margin-bottom:14px;">
                        <div class="tsos-stat">
                            <div class="tsos-stat-lbl">Coupling Efficiency / Slip</div>
                            <div class="tsos-stat-val" style="font-size:18px;" id="prEff">96–98% (2–4% Slip)</div>
                            <div class="tsos-stat-sub" id="prCoupType">Constant-Fill Delay Chamber</div>
                        </div>
                        <div class="tsos-stat">
                            <div class="tsos-stat-lbl">Torque &amp; Motor Protection</div>
                            <div class="tsos-stat-val" style="font-size:18px;" id="prTorque">160–200% Cap</div>
                            <div class="tsos-stat-sub">No-load motor run-up &amp; thermal fuse plug</div>
                        </div>
                    </div>
                    <div class="tsos-box" style="margin-bottom:14px;padding:14px;">
                        <strong style="display:block;font-size:13px;color:#0f172a;margin-bottom:4px;">Cross-Division Alignment Advantage</strong>
                        <span style="font-size:12.5px;color:#475569;line-height:1.5;" id="prCross">Techno Services pairs Premium Transmission couplings &amp; gearboxes directly with WEG/Marathon or Bharat Bijlee HT/LT motors on one precision-aligned baseplate.</span>
                    </div>
                    <button type="button" class="tsos-cta" style="width:100%;" id="prCta">Request Case-Specific Gearbox &amp; Coupling Sizing →</button>
                </div>
            </div>
        </div>
    </section>

    <?php elseif ($slug === 'marathon-motors'): ?>
    <section class="tso-sec tso-suite-sec" id="ts-oem-suite-marathon" data-oem-suite="marathon-motors">
        <div class="tso-sec-kicker">WEG / Marathon Motors • 415V LT to 11 kV HT Engineering Envelope</div>
        <h2 class="tso-h2">Interactive Voltage, Cooling Enclosure &amp; Hazardous-Area Spec Matrix</h2>
        <p class="tso-lead">Filter certified LT and HT motor frames by voltage class, hazardous-area protection (Safe Area, Ex d Flameproof, Ex n Non-Sparking), and cooling type (TEFC, CACA, CACW) to verify tender eligibility immediately.</p>
        <div class="tsos-card">
            <div class="tsos-grid-3" style="margin-bottom:16px;">
                <div>
                    <label style="display:block;font-size:11.5px;font-weight:800;text-transform:uppercase;color:#64748b;margin-bottom:5px;">Voltage Class</label>
                    <select class="tsos-select" id="wmVolt">
                        <option value="all">All Voltages (415V – 11 kV)</option>
                        <option value="lt">LT Motors (415V – 690V)</option>
                        <option value="ht">HT Motors (3.3 / 6.6 / 11 kV)</option>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:11.5px;font-weight:800;text-transform:uppercase;color:#64748b;margin-bottom:5px;">Area Classification</label>
                    <select class="tsos-select" id="wmArea">
                        <option value="all">All Area Classifications</option>
                        <option value="safe">Safe Area (IP55 / IP56)</option>
                        <option value="exd">Flameproof (Ex d IIB / IIC)</option>
                        <option value="exn">Non-Sparking (Ex nA / Ex ec)</option>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:11.5px;font-weight:800;text-transform:uppercase;color:#64748b;margin-bottom:5px;">Cooling / Duty Envelope</label>
                    <select class="tsos-select" id="wmCool">
                        <option value="all">All Enclosures &amp; Duties</option>
                        <option value="tefc">TEFC (IC411)</option>
                        <option value="caca">CACA / CACW (IC611 / IC81W)</option>
                        <option value="vfd">VFD Inverter / Special Duty</option>
                    </select>
                </div>
            </div>
            <div style="font-size:12.5px;font-weight:700;color:#475569;margin-bottom:10px;" id="wmCount">Showing 8 certified motor series</div>
            <div class="tsos-table-wrap">
                <table class="tsos-table">
                    <thead>
                        <tr>
                            <th>Motor Series</th>
                            <th>Voltage &amp; Power</th>
                            <th>Cooling &amp; Insulation</th>
                            <th>Area Compliance</th>
                            <th>Core Applications</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="wmRows"></tbody>
                </table>
            </div>
        </div>
    </section>

    <?php elseif ($slug === 'bharat-bijlee'): ?>
    <section class="tso-sec tso-suite-sec" id="ts-oem-suite-bb" data-oem-suite="bharat-bijlee">
        <div class="tso-sec-kicker">Bharat Bijlee • SynchroVERT® IE4 / IE5 ROI Estimator</div>
        <h2 class="tso-h2">Regional Motor Efficiency Upgrade &amp; Payback Calculator</h2>
        <p class="tso-lead">Quantify annual kWh savings, electricity bill reduction, and simple payback for upgrading aging IE1/IE2/IE3 fleets to Bharat Bijlee IE4 or SynchroVERT&#174; IE5 (including Direct-On-Line LSPMSM options that require no VFD).</p>
        <div class="tsos-card">
            <div class="tsos-grid-2">
                <div class="tsos-box">
                    <div class="tsos-grid-2" style="gap:12px;">
                        <div class="tsos-field">
                            <label>Current Fleet Class</label>
                            <select class="tsos-select" id="bbOld">
                                <option value="ie1">IE1 / Legacy Rewound Motor</option>
                                <option value="ie2" selected>IE2 High Efficiency</option>
                                <option value="ie3">IE3 Premium Efficiency</option>
                            </select>
                        </div>
                        <div class="tsos-field">
                            <label>Upgrade Target</label>
                            <select class="tsos-select" id="bbNew">
                                <option value="ie5_synrm" selected>SynchroVERT® IE5 (SynRM + KEB VFD)</option>
                                <option value="ie5_dol">SynchroVERT® IE5 LSPMSM (DOL — No VFD)</option>
                                <option value="ie4">Bharat Bijlee IE4 Super Premium</option>
                            </select>
                        </div>
                    </div>
                    <div class="tsos-field">
                        <label>Single Motor Rating <span id="bbKwLbl">45 kW</span></label>
                        <input type="range" class="tsos-range" id="bbKw" min="7.5" max="250" step="2.5" value="45">
                    </div>
                    <div class="tsos-grid-2" style="gap:12px;">
                        <div class="tsos-field">
                            <label>Number of Motors <span id="bbQtyLbl">2</span></label>
                            <input type="range" class="tsos-range" id="bbQty" min="1" max="20" step="1" value="2">
                        </div>
                        <div class="tsos-field">
                            <label>Annual Run Hours <span id="bbHrsLbl">6,000 hrs</span></label>
                            <input type="range" class="tsos-range" id="bbHrs" min="2000" max="8400" step="200" value="6000">
                        </div>
                    </div>
                    <div class="tsos-field" style="margin-bottom:0;">
                        <label>Eastern / NE India Utility Tariff</label>
                        <select class="tsos-select" id="bbTariff">
                            <option value="9.80">CESC Kolkata HT — ₹9.80 / kWh</option>
                            <option value="9.20">WBSEDCL Industrial — ₹9.20 / kWh</option>
                            <option value="8.60">APDCL Assam Industrial — ₹8.60 / kWh</option>
                            <option value="14.50">Captive DG / Backup Power — ₹14.50 / kWh</option>
                        </select>
                    </div>
                </div>
                <div>
                    <div class="tsos-dark" style="margin-bottom:14px;">
                        <div class="tsos-stat-lbl" style="color:#7dd3fc;">Estimated Annual Electricity Savings</div>
                        <div style="font-size:30px;font-weight:800;margin:4px 0;" id="bbSaveInr">₹1.82 L / yr</div>
                        <div style="font-size:12.5px;color:#cbd5e1;" id="bbEffLine">Efficiency step: 92.7% → 96.3% (+3.6 pts) • Pure motor-efficiency basis</div>
                    </div>
                    <div class="tsos-grid-3" style="margin-bottom:14px;">
                        <div class="tsos-stat">
                            <div class="tsos-stat-lbl">Annual Energy Cut</div>
                            <div class="tsos-stat-val" style="font-size:18px;" id="bbSaveKwh">18,600 kWh</div>
                        </div>
                        <div class="tsos-stat">
                            <div class="tsos-stat-lbl">Indicative Payback</div>
                            <div class="tsos-stat-val" style="font-size:18px;color:var(--tso-acc);" id="bbPayback">16–22 mos</div>
                        </div>
                        <div class="tsos-stat">
                            <div class="tsos-stat-lbl">CO₂ Offset (CEA)</div>
                            <div class="tsos-stat-val" style="font-size:18px;" id="bbCo2">15.3 t/yr</div>
                        </div>
                    </div>
                    <div class="tsos-box" style="padding:12px 14px;margin-bottom:14px;font-size:12.5px;color:#334155;" id="bbDriveNote">
                        <strong>Drive Architecture Note:</strong> SynchroVERT® IE5 SynRM + KEB VFD adds extra variable-torque savings on pumps, fans &amp; compressors operating below 100% flow.
                    </div>
                    <button type="button" class="tsos-cta" style="width:100%;" id="bbCta">Request On-Site Power Audit &amp; SynchroVERT® Proposal →</button>
                    <p class="tsos-note">Indicative engineering calculation at 80% average load factor (0.82 kg CO₂/kWh CEA India grid factor). Verified on-site before Concept to Commissioning execution.</p>
                </div>
            </div>
        </div>
    </section>
    <?php endif;

    return ob_get_clean();
}

add_filter('the_content', function ($content) {
    $map = ts_oem_suite_map();
    $pid = get_queried_object_id();
    if (!isset($map[$pid])) return $content;
    if (strpos($content, 'tso-wrap') === false || strpos($content, 'tso-suite-sec') !== false) return $content;

    $suite = ts_render_oem_suite_html($map[$pid]);
    if (!$suite) return $content;

    $anchor = '<!-- SPECS + VERIFIED INSTALLATIONS -->';
    if (strpos($content, $anchor) !== false) {
        return str_replace($anchor, $suite . "\n        " . $anchor, $content);
    }
    return preg_replace('/<\/div>\s*$/', $suite . "\n</div>", $content, 1);
}, 105);

add_action('wp_footer', function () {
    $map = ts_oem_suite_map();
    if (!is_page(array_keys($map))) return; ?>
    <script id="ts-oem-suites-js" data-no-optimize="1" data-no-defer="1" data-cfasync="false">
    (function(){
        var TEL_ENDPOINT = 'https://technoservices-ai.vercel.app/api/telemetry';
        var trackedFlags = {};

        function trackOem(oem, action, payload){
            var key = oem + ':' + action;
            if (action === 'interact' && trackedFlags[key]) return;
            trackedFlags[key] = true;
            var sid = 'anon', attr = {};
            try { sid = sessionStorage.getItem('ts_tel_sid_v1') || 'anon'; } catch(e){}
            try { attr = JSON.parse(sessionStorage.getItem('ts_tel_utm_v1') || '{}'); } catch(e){}
            var body = JSON.stringify({
                sessionId: sid,
                eventType: action === 'cta' ? 'oem_tool_cta' : 'oem_tool_interact',
                pagePath: window.location.pathname || '/',
                referrer: (document.referrer || '').slice(0, 180),
                utmSource: attr.utmSource || '',
                utmMedium: attr.utmMedium || '',
                utmCampaign: attr.utmCampaign || '',
                utmTerm: attr.utmTerm || '',
                gclid: attr.gclid || '',
                liFatId: attr.liFatId || '',
                deviceType: window.innerWidth <= 768 ? 'mobile' : 'desktop',
                payload: Object.assign({ oem: oem }, payload || {})
            });
            try {
                if (navigator.sendBeacon) {
                    navigator.sendBeacon(TEL_ENDPOINT, new Blob([body], { type: 'text/plain;charset=UTF-8' }));
                } else {
                    fetch(TEL_ENDPOINT, { method: 'POST', body: body, keepalive: true }).catch(function(){});
                }
            } catch(e){}
        }

        function openRfq(subject, oem, meta){
            trackOem(oem, 'cta', meta);
            if (typeof window.tsOpenModal === 'function') {
                window.tsOpenModal(subject);
            } else {
                window.location.href = '/contact-us/';
            }
        }

        function fmtInr(v){
            if (v >= 10000000) return '₹' + (v / 10000000).toFixed(2) + ' Cr';
            if (v >= 100000) return '₹' + (v / 100000).toFixed(2) + ' L';
            return '₹' + Math.round(v).toLocaleString('en-IN');
        }

        function init(){
            /* 1. GRUNDFOS LCC SIMULATOR */
            var gf = document.getElementById('ts-oem-suite-grundfos');
            if (gf) {
                var gfKw = document.getElementById('gfKw'), gfHrs = document.getElementById('gfHrs'),
                    gfTariff = document.getElementById('gfTariff'), gfProfile = document.getElementById('gfProfile');
                var gfState = {};
                function updGf(isUser){
                    var kw = Number(gfKw.value), hrs = Number(gfHrs.value),
                        tar = Number(gfTariff.value), fac = Number(gfProfile.value);
                    document.getElementById('gfKwLbl').textContent = kw + ' kW';
                    document.getElementById('gfHrsLbl').textContent = hrs + ' hrs/day';
                    var annKwh = kw * 0.82 * hrs * 330;
                    var annInr = annKwh * tar;
                    var tenYr = annInr * 10;
                    var svKwh = Math.round(annKwh * fac);
                    var svInr = Math.round(annInr * fac);
                    var co2 = ((svKwh * 0.82) / 1000).toFixed(1);
                    document.getElementById('gfTenYr').textContent = fmtInr(tenYr);
                    document.getElementById('gfSaveKwh').textContent = svKwh.toLocaleString('en-IN') + ' kWh';
                    document.getElementById('gfSaveInr').textContent = fmtInr(svInr) + '/yr';
                    document.getElementById('gfSaveCo2').textContent = '~' + co2 + ' t CO₂/yr cut';
                    gfState = { kw: kw, hrs: hrs, tariff: tar, saveInr: fmtInr(svInr) };
                    if (isUser) trackOem('grundfos', 'interact', gfState);
                }
                [gfKw, gfHrs, gfTariff, gfProfile].forEach(function(el){ el.addEventListener('input', function(){ updGf(true); }); });
                updGf(false);
                document.getElementById('gfCta').addEventListener('click', function(){
                    openRfq('Grundfos Ultrasonic Energy Check: ' + gfState.kw + ' kW, ' + gfState.hrs + 'h/day (Est. ' + gfState.saveInr + '/yr saving)', 'grundfos', gfState);
                });
                var gfRepBtn = document.getElementById('gfRepBtn');
                if (gfRepBtn) {
                    gfRepBtn.addEventListener('click', function(){
                        var br = (document.getElementById('gfRepBrand') || {}).value || 'Competitor';
                        var md = ((document.getElementById('gfRepModel') || {}).value || '').trim() || 'Duty point to be shared';
                        openRfq('Grundfos Cross-Brand Replacement Brief: Replacing ' + br + ' (' + md + ')', 'grundfos', { tool: 'cross_brand_replacement', brand: br, model: md });
                    });
                }
                var gfBimBtn = document.getElementById('gfBimBtn');
                if (gfBimBtn) {
                    gfBimBtn.addEventListener('click', function(){
                        var fam = (document.getElementById('gfBimFamily') || {}).value || 'Hydro-MPC Boosters';
                        var fmt = (document.getElementById('gfBimFormat') || {}).value || 'Revit BIM';
                        openRfq('Grundfos Certified CAD/BIM & Spec Pack: ' + fam + ' — ' + fmt, 'grundfos', { tool: 'bim_cad_request', family: fam, format: fmt });
                    });
                }
            }

            /* 2. ION EXCHANGE CIRCULAR WATER LOOP */
            var ie = document.getElementById('ts-oem-suite-ion');
            if (ie) {
                var ieStages = {
                    wtp: {
                        t: '1. Raw Water Intake & Potable / Utility WTP',
                        d: 'High-rate tube settlers, dual-media & activated carbon filters, and INDION® ion-exchange softeners conditioned for silt-heavy Eastern India river and borewell sources.',
                        k: 'Target KPIs: Outlet Turbidity < 1 NTU • Total Hardness < 5 ppm • FRP / MSRL / SS316 Skids'
                    },
                    ro: {
                        t: '2. Boiler Feed DM & High-Recovery Industrial RO',
                        d: 'Multi-stage Hydramem® UF pre-treatment feeding high-recovery brackish RO and INDION® resin demineralizers for boilers, turbines, pharma, and core process water.',
                        k: 'Target KPIs: Up to 98% TDS Rejection • Boiler-Grade Low Conductivity • Automated CIP Skids'
                    },
                    etp: {
                        t: '3. Biological ETP & 1,200+ KLD Sewage Treatment (STP)',
                        d: 'Zero-odor MBBR, SBR, and MBR biological reactors engineered for strict CPCB and NGT discharge norms across townships, defence garrisons (MES Panagarh), and factories.',
                        k: 'Target KPIs: BOD < 10 mg/L • COD < 50 mg/L • TSS < 10 mg/L • Online OCEMS Ready'
                    },
                    zld: {
                        t: '4. Tertiary Polishing & Zero Liquid Discharge (ZLD) Reuse',
                        d: 'Ultrafiltration + high-recovery reject RO and thermal concentration loops returning 85–95% treated effluent back to cooling towers, landscaping, and process makeup.',
                        k: 'Target KPIs: 85–95% Water Recovery • Massive Fresh-Water Makeup Cut • Full Regulatory Compliance'
                    }
                };
                var activeStage = 'wtp';
                ie.querySelectorAll('.tsos-svg-node').forEach(function(node){
                    node.addEventListener('click', function(){
                        ie.querySelectorAll('.tsos-svg-node').forEach(function(n){ n.classList.remove('active'); });
                        node.classList.add('active');
                        activeStage = node.getAttribute('data-ie-stage') || 'wtp';
                        var st = ieStages[activeStage];
                        document.getElementById('ieStTitle').textContent = st.t;
                        document.getElementById('ieStDesc').textContent = st.d;
                        document.getElementById('ieStKpi').textContent = st.k;
                        trackOem('ion-exchange', 'interact', { stage: activeStage });
                    });
                });
                var ieKld = document.getElementById('ieKld'), ieRec = document.getElementById('ieRec');
                function updIe(isUser){
                    var kld = Number(ieKld.value), rec = Number(ieRec.value);
                    var daily = Math.round(kld * (rec / 100));
                    var annMl = ((daily * 330) / 1000).toFixed(1);
                    document.getElementById('ieKldLbl').textContent = kld + ' KLD';
                    document.getElementById('ieRecLbl').textContent = rec + '%';
                    document.getElementById('ieDaily').textContent = daily.toLocaleString('en-IN') + ' KLD';
                    document.getElementById('ieAnnual').textContent = annMl + ' ML/yr';
                    if (isUser) trackOem('ion-exchange', 'interact', { kld: kld, rec: rec, stage: activeStage });
                }
                [ieKld, ieRec].forEach(function(el){ el.addEventListener('input', function(){ updIe(true); }); });
                updIe(false);
                document.getElementById('ieCta').addEventListener('click', function(){
                    openRfq('Ion Exchange Water-Balance & ZLD RFQ: ' + ieKld.value + ' KLD @ ' + ieRec.value + '% Reuse (' + activeStage.toUpperCase() + ')', 'ion-exchange', { kld: ieKld.value, rec: ieRec.value, stage: activeStage });
                });
            }

            /* 3. AQUA MACHINERIES DIAGNOSTIC TOGGLE */
            var aq = document.getElementById('ts-oem-suite-aqua');
            if (aq) {
                var aqData = {
                    mine: {
                        label: 'Open-Cast Mine De-Watering (650 HP HT)',
                        sum: '<strong>Mine De-Watering Verdict:</strong> Pontoon-mounted 3.3 kV / 6.6 kV HT submersibles eliminate deep civil pump-houses and survive monsoon pit flooding with zero line-shaft alignment downtime.',
                        rows: [
                            ['Flood Submergence', 'Overhead motor trips & floods out', 'IP68 HT submersible runs fully submerged'],
                            ['Pit-Level Variation', 'Fixed column length restricts drawdown', 'Floating pontoon tracks water level automatically'],
                            ['Civil Superstructure', 'Heavy RCC platform & gantry required', 'Minimal barge / skid installation footprint'],
                            ['Shaft Alignment', 'Long line-shaft whips on uneven benches', 'Short, rigid close-coupled rotor assembly'],
                            ['Maintenance Window', 'Full column dismantling & re-alignment', 'Rapid single-lift crane pull-out & redeploy']
                        ]
                    },
                    intake: {
                        label: 'Silt-Laden River Intake & Salvage',
                        sum: '<strong>River Intake Verdict:</strong> Eliminates exposed water-lubricated rubber spiders that rapidly score and seize in Brahmaputra, Ganga, and Damodar monsoon silt loads.',
                        rows: [
                            ['Silt & Sand Wear', 'Line-shaft bearings abrade rapidly', 'Oil/grease isolated bearings + mechanical seal'],
                            ['Dead-Water Salvaging', 'High minimum submergence causes vortexing', 'Engineered low-submergence shroud geometry'],
                            ['Monsoon Debris', 'Requires heavy external flushing lines', 'Self-contained heavy-duty intake strainer'],
                            ['Corrosion Protection', 'Long column flanges corrode at joints', 'Compact stainless / coated wetted envelope'],
                            ['Field Precedent', 'High annual bearing-overhaul cost', 'Proven at NTPC Bongaigaon dead-water salvage']
                        ]
                    },
                    vfd: {
                        label: 'Variable-Flow VFD & Resonance Control',
                        sum: '<strong>VFD Resonance Verdict:</strong> Long column shafts often hit structural critical speeds when slowed down on a VFD; Aqua short-shaft submerged VT (AVT/AVTB) designs stay clear of resonance bands.',
                        rows: [
                            ['Critical Speed Risk', 'Long shaft excites resonance at 30–45 Hz', 'Rigid short shaft pushes critical speed well above duty'],
                            ['Vibration Levels', 'Elevated RMS vibration shortens seal life', 'Low-vibration hydraulic balance across speed range'],
                            ['Part-Load Efficiency', 'Mechanical friction losses climb at low flow', 'Smooth VFD turndown without bearing chatter'],
                            ['Thermal Monitoring', 'Motor isolated from fluid cooling', 'Continuous pumped-fluid jacket cooling + RTD probes'],
                            ['Acoustic Footprint', 'Noisy overhead motor & coupling rattle', 'Near-silent submerged operation']
                        ]
                    },
                    flood: {
                        label: 'Flood-Prone & Shallow-Suction Sump',
                        sum: '<strong>Flood-Prone Sump Verdict:</strong> Protects critical plant utilities during coastal Kolkata cyclones and Assam monsoons with zero priming failures or dry-pit flooding.',
                        rows: [
                            ['Priming & Cavitation', 'Long suction piping risks air-locking', 'Positively flooded impeller — zero priming needed'],
                            ['Cyclone / Waterlogging', 'Dry-pit motor room floods during surges', 'Hermetically sealed IP68 cable entry & moisture probe'],
                            ['Sump Floor Footprint', 'Large wet + dry well civil excavation', 'Single compact wet-well installation'],
                            ['Thermal Protection', 'Relies solely on panel overload relay', 'Embedded winding thermistors & seal-leak sensors'],
                            ['Techno Services Scope', 'Fragmented civil & pump vendors', 'Concept to Commissioning pontoon, HT panel & SITC']
                        ]
                    }
                };
                var curAq = 'mine';
                function renderAq(key, isUser){
                    curAq = key;
                    var d = aqData[key];
                    document.getElementById('aqSummary').innerHTML = d.sum;
                    document.getElementById('aqRows').innerHTML = d.rows.map(function(r){
                        return '<tr><td><strong>' + r[0] + '</strong></td><td><span class="tsos-badge tsos-badge-warn">Risk</span> ' + r[1] + '</td><td><span class="tsos-badge tsos-badge-ok">Edge</span> ' + r[2] + '</td></tr>';
                    }).join('');
                    if (isUser) trackOem('aqua-machineries', 'interact', { scenario: key });
                }
                aq.querySelectorAll('#aqPills .tsos-pill').forEach(function(btn){
                    btn.addEventListener('click', function(){
                        aq.querySelectorAll('#aqPills .tsos-pill').forEach(function(b){ b.classList.remove('active'); });
                        btn.classList.add('active');
                        renderAq(btn.getAttribute('data-aq'), true);
                    });
                });
                renderAq('mine', false);
                document.getElementById('aqCta').addEventListener('click', function(){
                    openRfq('Aqua Machineries Diagnostic RFQ: ' + aqData[curAq].label, 'aqua-machineries', { scenario: curAq });
                });
            }

            /* 4. SAM TURBO 7-PARAMETER DUTY INTAKE */
            var sm = document.getElementById('ts-oem-suite-sam');
            if (sm) {
                var smEls = ['smFlow','smHead','smFluid','smTemp','smSolids','smNpsh','smDuty'].map(function(id){ return document.getElementById(id); });
                var smState = {};
                function updSm(isUser){
                    var flow = Math.max(5, Number(smEls[0].value) || 350);
                    var head = Math.max(5, Number(smEls[1].value) || 48);
                    var fluid = smEls[2].value, temp = Number(smEls[3].value) || 45,
                        solids = smEls[4].value, npsh = smEls[5].value, duty = smEls[6].value;
                    var sg = fluid === 'slurry' ? (solids === 'heavy' ? 1.28 : 1.12) : 1.0;
                    var hydKw = Math.round((flow * head * sg * 9.81) / (3600 * 0.72));
                    var alloy = 'CF8M (SS316) / Cast Steel Process Metallurgy';
                    var cfg = 'ISO 2858 back-pullout process pump with dynamic impeller balance and heavy-duty bearing bracket.';
                    var seal = 'Cartridge Mechanical Seal';
                    if (fluid === 'slurry' || solids === 'heavy') {
                        alloy = '27% High-Chrome White Iron (ASTM A532 IIIA)';
                        cfg = 'Thick-section replaceable abrasion liners, heavy-duty slurry impeller, oversized shaft, and low-speed wear protection.';
                        seal = 'Expeller / Flushed Gland Seal';
                    } else if (fluid === 'chemical') {
                        alloy = temp > 110 ? 'Duplex CD4MCu / Alloy-20 (API 610 Grade)' : 'CF8M (SS316) / CD4MCu Duplex';
                        cfg = 'Corrosion-resistant back-pullout chemical process casing with centerline mounting (high temp) and API Plan 11/52 seal flush.';
                        seal = temp > 110 ? 'Dual API Plan 53 Mechanical Seal' : 'Single SiC/SiC Cartridge Seal';
                    } else if (fluid === 'river') {
                        alloy = solids === 'moderate' ? 'WCB Cast Steel + CA6NM Martensitic SS Impeller' : 'FG260 Cast Iron + Bronze / SS316 Impeller';
                        cfg = 'High-efficiency horizontal split-case or barge-mounted river intake pump engineered for continuous utility supply.';
                        seal = 'Braided Gland Packing / Mech Seal';
                    } else if (fluid === 'pulp') {
                        alloy = 'CF8M (SS316) / CD4MCu Non-Clog';
                        cfg = 'Semi-open paper-stock impeller with external axial clearance adjustment for fibrous slurry consistency.';
                        seal = 'Flushed Heavy-Duty Mech Seal';
                    }
                    document.getElementById('smAlloy').textContent = alloy;
                    document.getElementById('smConfig').textContent = cfg;
                    document.getElementById('smPower').textContent = '~' + Math.max(2, hydKw) + ' kW';
                    document.getElementById('smSeal').textContent = seal;
                    document.getElementById('smNpshNote').textContent = npsh === 'low_npsh' ? 'Low-NPSHr inducer / double-suction check required' : (npsh === 'barge' ? 'Barge intake priming & submergence verified' : 'Positive flooded suction margin verified');
                    smState = { flow: flow, head: head, fluid: fluid, temp: temp, solids: solids, npsh: npsh, duty: duty, alloy: alloy };
                    if (isUser) trackOem('sam-turbo', 'interact', smState);
                }
                smEls.forEach(function(el){ el.addEventListener('input', function(){ updSm(true); }); el.addEventListener('change', function(){ updSm(true); }); });
                updSm(false);
                document.getElementById('smCta').addEventListener('click', function(){
                    var s = 'SAM Turbo 7-Param Duty RFQ: ' + smState.flow + ' m³/hr @ ' + smState.head + 'm, ' + smState.fluid + ', ' + smState.temp + '°C, solids=' + smState.solids + ', npsh=' + smState.npsh + ' (' + smState.alloy + ')';
                    openRfq(s, 'sam-turbo', smState);
                });
            }

            /* 5. PREMIUM TRANSMISSION DRIVE-TRAIN SELECTOR */
            var pr = document.getElementById('ts-oem-suite-premium');
            if (pr) {
                var prData = {
                    conveyor: {
                        name: 'Belt Conveyor (Loaded Start)',
                        arch: 'Bevel-Helical Gearbox + Delay-Fill Constant Fluid Coupling',
                        desc: 'Smooths high-inertia loaded belt acceleration, prevents conveyor belt splice tearing, and enables load sharing across dual-motor drives.',
                        risk: 85, riskLbl: 'High (85/100)', eff: '96–98% (2–4% Slip)', coup: 'Constant-Fill Delay Chamber',
                        torque: '160–180% Cap', cross: 'Pairs seamlessly with WEG/Marathon or Bharat Bijlee IE3/IE4 drives on a common fabricated baseframe.'
                    },
                    crusher: {
                        name: 'Jaw / Impact Crusher',
                        arch: 'Heavy-Duty Helical Gearbox + Constant-Fill Fluid Coupling',
                        desc: 'Absorbs violent rock-impact shock loads and uncouples instantly via fusible plug protection if tramp iron jams the crushing chamber.',
                        risk: 95, riskLbl: 'Extreme (95/100)', eff: '96–97% (2–4% Slip)', coup: 'Constant-Fill Shock-Isolation',
                        torque: '180–200% Cap', cross: 'Eliminates motor winding burnouts and sheared shafts on heavy quarry and steel-plant crushers.'
                    },
                    mill: {
                        name: 'Ball / Coal / SAG Mill',
                        arch: 'High-Torque Planetary / Helical Drive + Variable-Fill Fluid Coupling',
                        desc: 'Allows the HT drive motor to reach full speed unloaded before smoothly ramping mill charge torque, slashing inrush current spikes.',
                        risk: 92, riskLbl: 'Very High (92/100)', eff: '96–98% Full Fill', coup: 'Scoop / Delay-Fill Fluid Coupling',
                        torque: 'Controlled Ramp', cross: 'Ideal alongside 3.3 kV / 6.6 kV HT motors where grid voltage dip during start must be strictly controlled.'
                    },
                    pump: {
                        name: 'Heavy Slurry Pump / Boiler Fan',
                        arch: 'Variable-Speed Scoop Fluid Coupling (Stepless Flow Control)',
                        desc: 'Modulates pump or ID/FD fan speed hydrodynamically on fixed-speed HT motors—eliminating throttling valve energy waste in harsh dust zones.',
                        risk: 72, riskLbl: 'Moderate-High (72/100)', eff: 'Up to 97% @ Rated', coup: 'Variable-Speed Scoop Control',
                        torque: 'Soft Acceleration', cross: 'Direct synergy with SAM Turbo ash slurry pumps and NTPC-grade boiler feed / auxiliary drives.'
                    },
                    agitator: {
                        name: 'Industrial Agitator / Cooling Tower',
                        arch: 'Right-Angle Bevel-Helical / Cooling-Tower Gearbox',
                        desc: 'Case-hardened profile-ground gearing with reinforced axial thrust bearings engineered for 24×7 humid cooling-tower and ETP aerator duty.',
                        risk: 65, riskLbl: 'Moderate (65/100)', eff: '98% / Gear Stage', coup: 'Flexible / Fluid Coupling Option',
                        torque: 'High Axial Thrust', cross: 'Integrates cleanly into Ion Exchange ETP/STP clarifier and power-plant cooling-water packages.'
                    }
                };
                var curPr = 'conveyor';
                function renderPr(k, isUser){
                    curPr = k;
                    var d = prData[k];
                    document.getElementById('prArch').textContent = d.arch;
                    document.getElementById('prDesc').textContent = d.desc;
                    document.getElementById('prRiskLbl').textContent = d.riskLbl;
                    document.getElementById('prRiskBar').style.width = d.risk + '%';
                    document.getElementById('prEff').textContent = d.eff;
                    document.getElementById('prCoupType').textContent = d.coup;
                    document.getElementById('prTorque').textContent = d.torque;
                    document.getElementById('prCross').textContent = d.cross;
                    if (isUser) trackOem('premium', 'interact', { machine: k });
                }
                pr.querySelectorAll('#prPills .tsos-pill').forEach(function(btn){
                    btn.addEventListener('click', function(){
                        pr.querySelectorAll('#prPills .tsos-pill').forEach(function(b){ b.classList.remove('active'); });
                        btn.classList.add('active');
                        renderPr(btn.getAttribute('data-pr'), true);
                    });
                });
                renderPr('conveyor', false);
                document.getElementById('prCta').addEventListener('click', function(){
                    openRfq('Premium Transmission Drive-Train RFQ: ' + prData[curPr].name + ' (' + prData[curPr].arch + ')', 'premium', { machine: curPr });
                });
            }

            /* 6. WEG / MARATHON FILTERABLE SPEC MATRIX */
            var wm = document.getElementById('ts-oem-suite-marathon');
            if (wm) {
                var wmItems = [
                    { name: 'TerraMAX® LT Safe-Area IE3 / IE4', volt: 'lt', vLbl: '415V • 0.75–375 kW', area: 'safe', aLbl: 'Safe Area IP55', cool: 'tefc', cLbl: 'TEFC (IC411) • Class F/B', app: 'Industrial pumps, compressors, HVAC & core process lines' },
                    { name: 'Flameproof LT Motors (Ex d)', volt: 'lt', vLbl: '415V • 0.37–315 kW', area: 'exd', aLbl: 'Ex d IIB / IIC (Zone 1/2)', cool: 'tefc', cLbl: 'TEFC (IC411) • IS/IEC 60079', app: 'Refineries, LPG bottling, chemical plants & coal washeries' },
                    { name: 'VFD Inverter-Duty LT Motors', volt: 'lt', vLbl: '415V–690V • 1.5–400 kW', area: 'safe', aLbl: 'Safe Area IP55 + Ins. Bearing', cool: 'vfd', cLbl: 'IC411 / IC416 Forced Cooled', app: 'Variable-torque boosters, chillers, cranes & mills' },
                    { name: 'Non-Sparking LT (Ex nA / Ex ec)', volt: 'lt', vLbl: '415V • 0.75–315 kW', area: 'exn', aLbl: 'Ex nA / Ex ec (Zone 2)', cool: 'tefc', cLbl: 'TEFC (IC411) • VPI Class F', app: 'Fertilizer, petrochemical & Zone-2 utility pumping' },
                    { name: 'HT Rib-Cooled TEFC (3.3 / 6.6 kV)', volt: 'ht', vLbl: '3.3–6.6 kV • 160–1,600 kW', area: 'safe', aLbl: 'Safe Area IP55', cool: 'tefc', cLbl: 'TEFC (IC411) • VPI Class F/H', app: 'Mine de-watering, steel-plant river intakes & ID/FD fans' },
                    { name: 'HT CACA Air-to-Air (6.6 / 11 kV)', volt: 'ht', vLbl: '3.3–11 kV • 250–5,000+ kW', area: 'safe', aLbl: 'Safe Area IP55 / IP56', cool: 'caca', cLbl: 'CACA (IC611) • Sleeve/Roller', app: 'Power plants, cement kilns, ball mills & heavy compressors' },
                    { name: 'HT CACW Water-Cooled (6.6 / 11 kV)', volt: 'ht', vLbl: '3.3–11 kV • 400–5,000+ kW', area: 'safe', aLbl: 'Safe Area IP55 (Compact)', cool: 'caca', cLbl: 'CACW (IC81W) • VPI Class F', app: 'High-ambient steel mills & space-constrained pump houses' },
                    { name: 'HT Hazardous-Area (Ex nA / Ex d)', volt: 'ht', vLbl: '3.3–11 kV • 160–2,500 kW', area: 'exn', aLbl: 'Ex nA / Ex ec / Ex d Option', cool: 'caca', cLbl: 'TEFC / CACA • Certified Gas Grp', app: 'IOCL refineries, oil-field gathering stations & gas plants' }
                ];
                var wmVolt = document.getElementById('wmVolt'), wmArea = document.getElementById('wmArea'), wmCool = document.getElementById('wmCool');
                function renderWm(isUser){
                    var v = wmVolt.value, a = wmArea.value, c = wmCool.value;
                    var list = wmItems.filter(function(it){
                        if (v !== 'all' && it.volt !== v) return false;
                        if (a !== 'all' && it.area !== a) return false;
                        if (c !== 'all' && it.cool !== c) return false;
                        return true;
                    });
                    document.getElementById('wmCount').textContent = 'Showing ' + list.length + ' of ' + wmItems.length + ' certified motor envelopes';
                    var tbody = document.getElementById('wmRows');
                    if (!list.length) {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#64748b;padding:18px;">No exact matrix row matches this combination—reset a filter or contact our HT/LT specialist for custom frame builds.</td></tr>';
                    } else {
                        tbody.innerHTML = list.map(function(it, idx){
                            return '<tr>' +
                                '<td><strong>' + it.name + '</strong></td>' +
                                '<td>' + it.vLbl + '</td>' +
                                '<td>' + it.cLbl + '</td>' +
                                '<td><span class="tsos-badge">' + it.aLbl + '</span></td>' +
                                '<td>' + it.app + '</td>' +
                                '<td><button type="button" class="tsos-cta tsos-cta-sm wm-row-btn" data-wm-idx="' + idx + '">Size Class</button></td>' +
                                '</tr>';
                        }).join('');
                        tbody.querySelectorAll('.wm-row-btn').forEach(function(btn){
                            btn.addEventListener('click', function(){
                                var item = list[Number(btn.getAttribute('data-wm-idx'))];
                                openRfq('WEG / Marathon Motor Sizing: ' + item.name + ' (' + item.vLbl + ', ' + item.aLbl + ')', 'marathon-motors', { series: item.name, volt: item.volt, area: item.area });
                            });
                        });
                    }
                    if (isUser) trackOem('marathon-motors', 'interact', { volt: v, area: a, cool: c, matches: list.length });
                }
                [wmVolt, wmArea, wmCool].forEach(function(el){ el.addEventListener('change', function(){ renderWm(true); }); });
                renderWm(false);
            }

            /* 7. BHARAT BIJLEE SYNCHROVERT IE4/IE5 PAYBACK ESTIMATOR */
            var bb = document.getElementById('ts-oem-suite-bb');
            if (bb) {
                var bbOld = document.getElementById('bbOld'), bbNew = document.getElementById('bbNew'),
                    bbKw = document.getElementById('bbKw'), bbQty = document.getElementById('bbQty'),
                    bbHrs = document.getElementById('bbHrs'), bbTariff = document.getElementById('bbTariff');
                var bbState = {};

                function ieEff(cls, kw){
                    var base = kw <= 15 ? 88.5 : (kw <= 45 ? 91.2 : (kw <= 110 ? 92.8 : 93.8));
                    if (cls === 'ie1') return Math.min(93.5, base - 1.5);
                    if (cls === 'ie2') return Math.min(95.0, base + 1.2);
                    if (cls === 'ie3') return Math.min(95.8, base + 2.6);
                    if (cls === 'ie4') return Math.min(96.6, base + 3.9);
                    return Math.min(97.3, base + 4.9); // IE5
                }

                function updBb(isUser){
                    var oldC = bbOld.value, newC = bbNew.value;
                    var kw = Number(bbKw.value), qty = Number(bbQty.value), hrs = Number(bbHrs.value), tar = Number(bbTariff.value);
                    document.getElementById('bbKwLbl').textContent = kw + ' kW';
                    document.getElementById('bbQtyLbl').textContent = qty;
                    document.getElementById('bbHrsLbl').textContent = hrs.toLocaleString('en-IN') + ' hrs';

                    var eOld = ieEff(oldC, kw);
                    var eNew = ieEff(newC === 'ie4' ? 'ie4' : 'ie5', kw);
                    if (eNew <= eOld) eNew = eOld + 0.9;

                    var load = 0.80;
                    var pOld = (kw * load) / (eOld / 100);
                    var pNew = (kw * load) / (eNew / 100);
                    var saveKwh = Math.round((pOld - pNew) * qty * hrs);
                    var saveInr = Math.round(saveKwh * tar);
                    var co2 = ((saveKwh * 0.82) / 1000).toFixed(1);

                    // Indicative incremental CapEx delta per kW in INR
                    var capexPerKw = newC === 'ie5_synrm' ? 6800 : (newC === 'ie5_dol' ? 4600 : 3400);
                    var estCapex = kw * qty * capexPerKw;
                    var mos = saveInr > 0 ? Math.max(6, Math.round((estCapex / saveInr) * 12)) : 36;
                    var mosLow = Math.max(5, Math.round(mos * 0.82));
                    var mosHigh = Math.round(mos * 1.15);

                    document.getElementById('bbSaveInr').textContent = fmtInr(saveInr) + ' / yr';
                    document.getElementById('bbEffLine').textContent = 'Efficiency step: ' + eOld.toFixed(1) + '% → ' + eNew.toFixed(1) + '% (+' + (eNew - eOld).toFixed(1) + ' pts) • Pure motor-efficiency basis';
                    document.getElementById('bbSaveKwh').textContent = saveKwh.toLocaleString('en-IN') + ' kWh';
                    document.getElementById('bbPayback').textContent = mosLow + '–' + mosHigh + ' mos';
                    document.getElementById('bbCo2').textContent = co2 + ' t/yr';

                    var noteEl = document.getElementById('bbDriveNote');
                    if (newC === 'ie5_dol') {
                        noteEl.innerHTML = '<strong>Direct-On-Line (DOL) Advantage:</strong> SynchroVERT® IE5 LSPMSM drops straight onto existing constant-speed starters without requiring a VFD cabinet.';
                    } else if (newC === 'ie5_synrm') {
                        noteEl.innerHTML = '<strong>SynRM + KEB VFD Advantage:</strong> Rare-earth-free IE5 synchronous reluctance package unlocks additional variable-torque cube-law savings on pumps &amp; fans.';
                    } else {
                        noteEl.innerHTML = '<strong>IE4 Drop-In Retrofit:</strong> Same IEC frame footprint as legacy IE2/IE3 motors for rapid shutdown swap-outs with lower winding temperatures.';
                    }
                    bbState = { oldC: oldC, newC: newC, kw: kw, qty: qty, hrs: hrs, tariff: tar, saveInr: fmtInr(saveInr) };
                    if (isUser) trackOem('bharat-bijlee', 'interact', bbState);
                }
                [bbOld, bbNew, bbKw, bbQty, bbHrs, bbTariff].forEach(function(el){
                    el.addEventListener('input', function(){ updBb(true); });
                    el.addEventListener('change', function(){ updBb(true); });
                });
                updBb(false);
                document.getElementById('bbCta').addEventListener('click', function(){
                    var s = 'Bharat Bijlee ' + bbState.newC.toUpperCase() + ' Payback RFQ: ' + bbState.qty + '×' + bbState.kw + ' kW (' + bbState.oldC.toUpperCase() + ' upgrade, est. ' + bbState.saveInr + '/yr saving)';
                    openRfq(s, 'bharat-bijlee', bbState);
                });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
    </script>
<?php }, 125);

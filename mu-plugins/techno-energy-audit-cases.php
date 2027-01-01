<?php
/**
 * Plugin Name: Techno Services — ISO 14414 Pump Energy Audit Case Studies (6 Verified Audits)
 * Description: Interactive Pump Energy Audit methodology & 6 verified ISO 14414 / Grundfos Energy Check case studies. Auto-mounts on Energy Audit, Pumping, and Projects pages, and provides [ts_energy_audit_cases].
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('litespeed_optimize_js_excludes', function ($list) {
    $list[] = 'ts-audit-cases-js';
    return $list;
});

function ts_get_energy_audit_cases(): array {
    return [
        [
            'id' => 'bardhaman-hospital-hvac',
            'tag' => 'Healthcare HVAC · 4-Pump Hydraulic Upgrade',
            'filters' => ['healthcare', 'replacement'],
            'title' => 'Multi-Specialty Hospital — Bardhaman, West Bengal',
            'system' => 'HVAC Secondary Chilled Water & Condenser Loops',
            'challenge' => 'All 4 continuously running legacy HVAC pumps (2× Secondary @ 162 m³/hr, 32 m and 2× Condenser @ 179.5 m³/hr, 25 m; 8,400 hrs/yr each) operated well below peak hydraulic efficiency.',
            'solution' => 'Drop-in high-efficiency replacement with 2× Grundfos NB 65-160/176 (Secondary) and 2× Grundfos NB 80-160/158 (Condenser) without system piping changes.',
            'kwh_yr' => '1,29,360',
            'inr_yr' => '₹9.06 Lakh',
            'investment' => '₹10.34 Lakh',
            'payback' => '1.11 yrs',
            'co2_yr' => '92.9 t',
            'pumps_scope' => '4 of 4 Assessed Pumps Optimized (8,400 hrs/yr)',
            'lifecycle_10' => '₹96.58 Lakh',
            'lifecycle_15' => '₹1.63 Cr',
            'duty_rows' => [
                ['Secondary Pump 1',  '162.0 m³/hr @ 32.0 m', '8,400 hrs/yr', '44,520 kWh/yr', 'Grundfos NB 65-160/176'],
                ['Secondary Pump 2',  '162.0 m³/hr @ 32.0 m', '8,400 hrs/yr', '39,312 kWh/yr', 'Grundfos NB 65-160/176'],
                ['Condenser Pump 1',  '179.5 m³/hr @ 25.0 m', '8,400 hrs/yr', '22,764 kWh/yr', 'Grundfos NB 80-160/158'],
                ['Condenser Pump 2',  '179.5 m³/hr @ 25.0 m', '8,400 hrs/yr', '22,764 kWh/yr', 'Grundfos NB 80-160/158'],
            ],
            'load_profile' => [],
            'notes' => 'ISO 14414 Energy Check (±10% accuracy, Aug 2025) modeled at ₹7.00/kWh with 3% annual energy escalation and 718 g/kWh CO₂ factor. Delivers ₹1.63 Cr projected 15-year savings.',
        ],
        [
            'id' => 'anandapur-hospital-vfd',
            'tag' => 'Healthcare HVAC · VFD Panel Retrofit',
            'filters' => ['healthcare', 'vfd'],
            'title' => 'Multi-Specialty Hospital — Anandapur, Kolkata',
            'system' => 'HVAC Secondary Chilled Water Loop (Zone A & Zone B)',
            'challenge' => 'Secondary chilled-water loops ran at fixed 50 Hz manual speed due to faulty VFD panels and controllers, drawing full motor power even during partial hospital cooling loads.',
            'solution' => '2× Secondary VFD Control Panels with Modbus & Wireless Module (18.5 kW 2P/2V 2DPT Panel for Zone A; 30 kW 3P/3V 2DPT Panel for Zone B) matching pump speed to real-time differential pressure.',
            'kwh_yr' => '1,25,160',
            'inr_yr' => '₹12.52 Lakh',
            'investment' => '₹16.88 Lakh',
            'payback' => '1.30 yrs',
            'co2_yr' => '89.9 t',
            'pumps_scope' => '2 Secondary Loops (Zone A: 1W+1S · Zone B: 1W+2S)',
            'lifecycle_10' => '₹1.31 Cr',
            'lifecycle_15' => '₹2.23 Cr',
            'duty_rows' => [
                ['Zone A Secondary Loop', '136.8 m³/hr @ 31.7 m', '402 → 266 kWh/day', '47,665 kWh/yr (₹4.77 L/yr)', '18.5 kW VFD Panel + Modbus + Wireless (NB 65-160/174)'],
                ['Zone B Secondary Loop', '213.7 m³/hr @ 34.7 m', '718 → 494 kWh/day', '78,698 kWh/yr (₹7.87 L/yr)', '30 kW VFD Panel + Modbus + Wireless (NB 80-200/180)'],
            ],
            'load_profile' => [
                ['100%', '50 Hz', '8.0 hrs/day', '15.9 kW (A) · 30.0 kW (B)'],
                ['90%',  '45 Hz', '6.0 hrs/day', '11.8 kW (A) · 22.2 kW (B)'],
                ['80%',  '40 Hz', '5.0 hrs/day', '8.4 kW (A) · 15.6 kW (B)'],
                ['70%',  '35 Hz', '3.0 hrs/day', '6.0 kW (A) · 10.4 kW (B)'],
                ['60%',  '30 Hz', '1.5 hrs/day', '4.1 kW (A) · 6.6 kW (B)'],
                ['50%',  '25 Hz', '0.5 hrs/day', '2.7 kW (A) · 3.8 kW (B)'],
            ],
            'notes' => 'ISO 14414 Energy Check at ₹10.00/kWh with 3% annual energy escalation and 718 g/kWh CO₂ factor. Projected 15-year lifecycle savings: ₹2.23 Cr.',
        ],
        [
            'id' => 'kolkata-aviation-hvac',
            'tag' => 'Aviation & Hospitality · Pump Replacement',
            'filters' => ['hospitality', 'replacement'],
            'title' => 'Leading Aviation Catering Facility — Kolkata (HVAC)',
            'system' => 'HVAC Condenser & Chilled Water Circulation',
            'challenge' => 'Legacy fixed-speed condenser and chilled-water pumps operating 8,400 hours/year were running well off Best Efficiency Point (BEP), driving high continuous base load.',
            'solution' => 'Direct high-efficiency hydraulic upgrade to 2× Grundfos NB 50-125/135 (Condenser) and 2× Grundfos NB 50-160/150 (Chilled Water) with zero piping rework.',
            'kwh_yr' => '72,744',
            'inr_yr' => '₹7.27 Lakh',
            'investment' => '₹3.83 Lakh',
            'payback' => '0.51 yrs',
            'co2_yr' => '52.2 t',
            'pumps_scope' => '2 of 2 Assessed Pumps Optimized (8,400 hrs/yr)',
            'lifecycle_10' => '₹82.06 Lakh',
            'lifecycle_15' => '₹1.36 Cr',
            'duty_rows' => [
                ['Condenser Water Pump', '72.0 m³/hr @ 30.0 m', '8,400 hrs/yr', '55,356 kWh/yr', '2× Grundfos NB 50-125/135 (72 m³/h @ 20 m)'],
                ['Chilled Water Pump',   '54.0 m³/hr @ 30.0 m', '8,400 hrs/yr', '17,388 kWh/yr', '2× Grundfos NB 50-160/150 (54 m³/h @ 30 m)'],
            ],
            'load_profile' => [],
            'notes' => 'ISO 14414 Energy Check (±10% accuracy, Apr 2025) at ₹10.00/kWh with 3% annual energy escalation. Pays back in roughly 6 months.',
        ],
        [
            'id' => 'embypass-hospital-chw',
            'tag' => 'Healthcare HVAC · Pump Replacement',
            'filters' => ['healthcare', 'replacement'],
            'title' => 'Multi-Specialty Hospital — EM Bypass, Kolkata',
            'system' => 'Chilled Water Pumping Station (1W + 2S)',
            'challenge' => 'Oversized legacy chilled-water pump operating 8,400 hours/year consumed excess electrical power across continuous hospital cooling shifts.',
            'solution' => 'Right-sized straight drop-in upgrade to Grundfos NB 50-160/167 matched to the actual 70 m³/hr @ 30 m duty point.',
            'kwh_yr' => '53,340',
            'inr_yr' => '₹5.33 Lakh',
            'investment' => '₹6.33 Lakh',
            'payback' => '1.15 yrs',
            'co2_yr' => '38.3 t',
            'pumps_scope' => '1 of 1 Assessed Pump Optimized (8,400 hrs/yr)',
            'lifecycle_10' => '₹56.65 Lakh',
            'lifecycle_15' => '₹95.85 Lakh',
            'duty_rows' => [
                ['Chilled Water Pump (1W 2S)', '70.0 m³/hr @ 30.0 m', '8,400 hrs/yr', '53,340 kWh/yr', 'Grundfos NB 50-160/167'],
            ],
            'load_profile' => [],
            'notes' => 'ISO 14414 Energy Check (Dec 2024) at ₹10.00/kWh and 718 g/kWh CO₂ factor. Delivers ₹95.85 Lakh in projected 15-year lifecycle savings.',
        ],
        [
            'id' => 'kolkata-aviation-phe',
            'tag' => 'Aviation & Hospitality · Integrated VFD Pump',
            'filters' => ['hospitality', 'vfd', 'replacement'],
            'title' => 'Leading Aviation Catering Facility — Kolkata (PHE)',
            'system' => 'PHE Soft Water Transfer System',
            'challenge' => 'Audited 3 utility transfer pumps on site; isolated 1 continuously running soft-water transfer pump (7,000 hrs/yr) responsible for avoidable throttling and hydraulic losses.',
            'solution' => 'Selective replacement of only the 1 high-loss pump with a variable-speed Grundfos CRE 15-3 PV vertical multistage pump—preserving healthy assets.',
            'kwh_yr' => '20,720',
            'inr_yr' => '₹2.07 Lakh',
            'investment' => '₹5.04 Lakh',
            'payback' => '2.31 yrs',
            'co2_yr' => '14.9 t',
            'pumps_scope' => '1 of 3 Assessed Pumps Flagged (7,000 hrs/yr)',
            'lifecycle_10' => '₹19.43 Lakh',
            'lifecycle_15' => '₹34.65 Lakh',
            'duty_rows' => [
                ['Soft Water Transfer Pump', '17.0 m³/hr @ 44.8 m', '7,000 hrs/yr', '20,720 kWh/yr', 'Grundfos CRE 15-3 PV'],
            ],
            'load_profile' => [],
            'notes' => 'Disciplined ISO 14414 audit (May 2025): 3 pumps inspected, only 1 recommended for capital replacement where payback clears the <3-year threshold.',
        ],
        [
            'id' => 'dhakuria-hospital-primary',
            'tag' => 'Healthcare HVAC · Pump Replacement',
            'filters' => ['healthcare', 'replacement'],
            'title' => 'Multi-Specialty Hospital — Dhakuria, Kolkata',
            'system' => 'Primary Chilled Water Circulation',
            'challenge' => 'Legacy primary chilled-water pump rated for 130 m³/hr @ 10 m ran 8,400 hrs/year above actual hydraulic demand, penalizing efficiency and bearing life.',
            'solution' => 'Precision hydraulic re-sizing to Grundfos TP 100-125/4 inline circulator (95 m³/hr @ 11 m) aligned directly with Best Efficiency Point (BEP).',
            'kwh_yr' => '18,900',
            'inr_yr' => '₹1.89 Lakh',
            'investment' => '₹2.42 Lakh',
            'payback' => '1.23 yrs',
            'co2_yr' => '13.6 t',
            'pumps_scope' => '1 of 1 Assessed Pump Optimized (8,400 hrs/yr)',
            'lifecycle_10' => '₹19.90 Lakh',
            'lifecycle_15' => '₹33.79 Lakh',
            'duty_rows' => [
                ['Primary Chilled Water Pump', '130.0 m³/hr @ 10.0 m', '8,400 hrs/yr', '18,900 kWh/yr', 'Grundfos TP 100-125/4 (95 m³/h @ 11 m)'],
            ],
            'load_profile' => [],
            'notes' => 'ISO 14414 Energy Check (Jan 2025) at ₹10.00/kWh. Operating at BEP cuts power draw while minimizing vibration, seal wear, and unplanned downtime.',
        ],
    ];
}

function ts_is_energy_audit_target_page(): bool {
    if (is_admin()) return false;
    $uri = isset($_SERVER['REQUEST_URI']) ? strtolower((string) $_SERVER['REQUEST_URI']) : '';
    $path = trim((string) parse_url($uri, PHP_URL_PATH), '/');
    if (in_array($path, ['pumping', 'projects'], true)) {
        return true;
    }
    return (strpos($path, 'energy-audit') !== false) || (strpos($path, 'pump-audit') !== false);
}

function ts_render_energy_audit_cases_html(): string {
    $cases = ts_get_energy_audit_cases();
    $contact = home_url('/contact-us/?topic=pump-energy-audit');
    ob_start();
    ?>
    <section class="tsea-wrap" id="tsEnergyAuditCases" aria-label="ISO 14414 Pump Energy Audit Case Studies">
      <div class="tsea-container">
        <div class="tsea-header">
          <div>
            <span class="tsea-eyebrow">ISO 14414 Pump System Energy Assessments &middot; West Bengal</span>
            <h2 class="tsea-h2">Verified Pump Energy Audit <em>Case Studies</em></h2>
            <p class="tsea-sub">
              Real-world HVAC &amp; PHE pumping audits executed by Techno Services with Grundfos Energy Optimization across Kolkata and Bardhaman hospitals and aviation-catering facilities. Client identities are anonymized to respect commercial confidentiality.
            </p>
          </div>
          <a class="tsea-cta-top" href="<?php echo esc_url($contact); ?>">Book a Pump Energy Audit &rarr;</a>
        </div>

        <!-- Aggregate Verified KPI Strip (All 6 Audits) -->
        <div class="tsea-kpi-grid">
          <div class="tsea-kpi">
            <strong>4,20,224 kWh</strong>
            <span>Annual Energy Saved (6 Audits)</span>
          </div>
          <div class="tsea-kpi">
            <strong>&#8377;38.14 Lakh</strong>
            <span>Annual Operating Cost Savings</span>
          </div>
          <div class="tsea-kpi">
            <strong>0.51 &ndash; 2.31 yrs</strong>
            <span>Payback Window (1.18 yr Blended)</span>
          </div>
          <div class="tsea-kpi">
            <strong>301.7 tCO&#8322;/yr</strong>
            <span>Annual Carbon Emission Reduction</span>
          </div>
        </div>

        <!-- How an ISO 14414 Pump Energy Audit Works -->
        <div class="tsea-method-box">
          <div class="tsea-lcc">
            <div class="tsea-lcc-head">
              <h3>Why Audit Pumps? 95% of Lifecycle Cost Is Hidden After Purchase</h3>
              <p>Upfront pump purchase price is only ~5% of total ownership cost. Electricity alone accounts for 85%, making Best Efficiency Point (BEP) re-sizing and VFD load matching the fastest ROI in plant utilities.</p>
            </div>
            <div class="tsea-lcc-bar" aria-label="Pump Life Cycle Cost: 85% Energy, 10% Maintenance, 5% Purchase">
              <div class="tsea-lcc-seg energy" style="width:85%"><span>85% Lifetime Energy</span></div>
              <div class="tsea-lcc-seg maint" style="width:10%"><span>10% Maint.</span></div>
              <div class="tsea-lcc-seg capex" style="width:5%"><span>5%</span></div>
            </div>
          </div>

          <div class="tsea-steps">
            <div class="tsea-step">
              <span class="tsea-step-num">01</span>
              <h4>Nameplate &amp; Duty Capture</h4>
              <p>On-site inspection of flow (m&sup3;/hr), head (m), motor kW, operating hours/year, and system duty curves.</p>
            </div>
            <div class="tsea-step">
              <span class="tsea-step-num">02</span>
              <h4>BEP &amp; Load Profiling</h4>
              <p>Identify oversized fixed-speed pumps, throttled valves, and faulty VFDs running away from Best Efficiency Point.</p>
            </div>
            <div class="tsea-step">
              <span class="tsea-step-num">03</span>
              <h4>ISO 14414 Modeling (&plusmn;10%)</h4>
              <p>Engineer right-sized Grundfos replacements or VFD panels without disruptive piping rework, plus Spot &amp; Multi-Day Pump Audits.</p>
            </div>
            <div class="tsea-step">
              <span class="tsea-step-num">04</span>
              <h4>15-Year ROI &amp; CO&#8322; Report</h4>
              <p>Deliver board-ready kWh savings, payback period, 10/15-year lifecycle cashflow (&#8377;6.86 Cr across these 6 sites), and IEA CO&#8322; impact.</p>
            </div>
          </div>
        </div>

        <!-- Filter Pills -->
        <div class="tsea-filters" role="group" aria-label="Filter Pump Audit Case Studies">
          <button type="button" class="tsea-filter active" data-tsea-filter="all">All Audits (6)</button>
          <button type="button" class="tsea-filter" data-tsea-filter="healthcare">Healthcare HVAC (4)</button>
          <button type="button" class="tsea-filter" data-tsea-filter="hospitality">Aviation &amp; Hospitality (2)</button>
          <button type="button" class="tsea-filter" data-tsea-filter="vfd">VFD / Variable Speed (2)</button>
          <button type="button" class="tsea-filter" data-tsea-filter="replacement">Hydraulic Replacement (5)</button>
        </div>

        <!-- Case Study Cards -->
        <div class="tsea-grid">
          <?php foreach ($cases as $idx => $cs) : ?>
            <article class="tsea-card" data-tsea-cats="<?php echo esc_attr(implode(',', $cs['filters'])); ?>">
              <div class="tsea-card-top">
                <span class="tsea-badge"><?php echo esc_html($cs['tag']); ?></span>
                <span class="tsea-payback-pill"><?php echo esc_html($cs['payback']); ?> Payback</span>
              </div>
              <h3 class="tsea-card-title"><?php echo esc_html($cs['title']); ?></h3>
              <div class="tsea-card-sys"><?php echo esc_html($cs['system']); ?></div>
              <p class="tsea-card-desc"><?php echo esc_html($cs['challenge']); ?></p>

              <div class="tsea-metrics">
                <div><span>Yearly Savings</span><strong><?php echo esc_html($cs['inr_yr']); ?></strong></div>
                <div><span>Energy Saved</span><strong><?php echo esc_html($cs['kwh_yr']); ?> kWh</strong></div>
                <div><span>Investment</span><strong><?php echo esc_html($cs['investment']); ?></strong></div>
                <div><span>CO&#8322; Cut / Yr</span><strong><?php echo esc_html($cs['co2_yr']); ?></strong></div>
              </div>

              <div class="tsea-solution">
                <strong>Recommended Upgrade:</strong> <?php echo esc_html($cs['solution']); ?>
              </div>

              <div class="tsea-card-foot">
                <span class="tsea-lc">15-Yr Savings: <strong><?php echo esc_html($cs['lifecycle_15']); ?></strong></span>
                <button type="button" class="tsea-detail-btn" data-tsea-open="<?php echo esc_attr((string) $idx); ?>">Inspect Audit Data &rarr;</button>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <!-- Bottom Audit CTA Strip -->
        <div class="tsea-bottom-cta">
          <div>
            <h3>Running Fixed-Speed HVAC, Utility, or Process Pumps 16&ndash;24 Hours a Day?</h3>
            <p>Request an ISO 14414 Energy Check, Spot Measurement, Demand vs. Supply Check, or Multi-Day Pump Audit across Kolkata, West Bengal, Odisha, or North-East India.</p>
          </div>
          <a class="tsea-cta-top" href="<?php echo esc_url($contact); ?>">Schedule Free Site Assessment &rarr;</a>
        </div>
      </div>

      <!-- Technical Audit Breakdown Modal -->
      <div class="tsea-modal" id="tseaModal" role="dialog" aria-modal="true" aria-label="Pump Energy Audit Breakdown">
        <div class="tsea-modal-card">
          <button type="button" class="tsea-modal-close" id="tseaModalClose" aria-label="Close">&times;</button>
          <div id="tseaModalBody"></div>
        </div>
      </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

add_shortcode('ts_energy_audit_cases', function () {
    return ts_render_energy_audit_cases_html();
});

add_action('wp_head', function () {
    if (is_admin()) return;
    ?>
    <style id="ts-audit-cases-css">
      .tsea-wrap {
        width: 100%;
        padding: 56px 20px 64px;
        background: linear-gradient(180deg, #F8FAFC 0%, #EEF4FA 100%);
        border-top: 1px solid #DCE6F2;
        border-bottom: 1px solid #DCE6F2;
        color: #0F172A;
        box-sizing: border-box;
      }
      .tsea-wrap *, .tsea-wrap *::before, .tsea-wrap *::after { box-sizing: border-box; }
      .tsea-container { max-width: 1200px; margin: 0 auto; }
      .tsea-header {
        display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 20px;
        margin-bottom: 28px;
      }
      .tsea-eyebrow {
        display: inline-block; font-size: 11.5px; font-weight: 800; letter-spacing: 0.12em;
        text-transform: uppercase; color: #0B4DA2; background: #E0ECFA; padding: 5px 12px; border-radius: 999px;
        margin-bottom: 10px;
      }
      .tsea-h2 {
        margin: 0 0 10px !important; font-size: clamp(28px, 3.6vw, 40px) !important;
        font-weight: 800 !important; line-height: 1.12 !important; color: #0B1F3A !important;
      }
      .tsea-h2 em { font-style: normal; color: #0B4DA2; }
      .tsea-sub { margin: 0; max-width: 720px; font-size: 15px; line-height: 1.6; color: #475569; }
      .tsea-cta-top {
        display: inline-flex !important; align-items: center; gap: 8px; padding: 12px 22px !important;
        border-radius: 10px !important; background: #0B4DA2 !important; color: #FFFFFF !important;
        font-size: 14px !important; font-weight: 700 !important; text-decoration: none !important;
        white-space: nowrap; box-shadow: 0 8px 20px rgba(11, 77, 162, 0.24);
        transition: transform 0.2s ease, background 0.2s ease;
      }
      .tsea-cta-top:hover { background: #083A7E !important; transform: translateY(-2px); }

      .tsea-kpi-grid {
        display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 26px;
      }
      .tsea-kpi {
        background: #0B1F3A; color: #FFFFFF; border-radius: 14px; padding: 18px 20px;
        border-bottom: 3px solid #38BDF8;
      }
      .tsea-kpi strong { display: block; font-size: 24px; font-weight: 800; color: #F8FAFC; line-height: 1.2; }
      .tsea-kpi span { display: block; font-size: 12.5px; color: #BAE6FD; margin-top: 4px; }

      .tsea-method-box {
        background: #FFFFFF; border: 1px solid #D8E3F0; border-radius: 18px; padding: 26px;
        margin-bottom: 26px; box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
      }
      .tsea-lcc { margin-bottom: 22px; }
      .tsea-lcc-head h3 { margin: 0 0 6px !important; font-size: 18px !important; font-weight: 800 !important; color: #0B1F3A !important; }
      .tsea-lcc-head p { margin: 0 0 12px; font-size: 13.5px; color: #475569; line-height: 1.55; }
      .tsea-lcc-bar {
        display: flex; width: 100%; height: 32px; border-radius: 999px; overflow: hidden;
        font-size: 11.5px; font-weight: 800; color: #FFFFFF;
      }
      .tsea-lcc-seg { display: flex; align-items: center; justify-content: center; padding: 0 8px; white-space: nowrap; overflow: hidden; }
      .tsea-lcc-seg.energy { background: linear-gradient(90deg, #0B4DA2 0%, #0EA5E9 100%); }
      .tsea-lcc-seg.maint { background: #F59E0B; color: #111827; }
      .tsea-lcc-seg.capex { background: #1E293B; }

      .tsea-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
      .tsea-step { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; }
      .tsea-step-num { display: inline-block; font-size: 11px; font-weight: 900; color: #0B4DA2; background: #DBEAFE; padding: 2px 8px; border-radius: 999px; margin-bottom: 8px; }
      .tsea-step h4 { margin: 0 0 5px !important; font-size: 14px !important; font-weight: 800 !important; color: #0F172A !important; }
      .tsea-step p { margin: 0; font-size: 12.5px; line-height: 1.5; color: #475569; }

      .tsea-filters { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
      .tsea-filter {
        margin: 0 !important; padding: 8px 16px !important; min-height: 0 !important;
        border-radius: 999px !important; border: 1px solid #CBD5E1 !important;
        background: #FFFFFF !important; color: #334155 !important; font-size: 12.5px !important;
        font-weight: 700 !important; line-height: 1.2 !important; cursor: pointer !important;
        box-shadow: none !important; transition: all 0.2s ease !important;
      }
      .tsea-filter.active { background: #0B4DA2 !important; border-color: #0B4DA2 !important; color: #FFFFFF !important; }

      .tsea-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
      .tsea-card {
        background: #FFFFFF; border: 1px solid #D8E3F0; border-radius: 18px; padding: 24px;
        display: flex; flex-direction: column; gap: 12px;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
      }
      .tsea-card:hover { transform: translateY(-3px); box-shadow: 0 16px 36px rgba(11, 77, 162, 0.12); }
      .tsea-card.tsea-hidden { display: none; }
      .tsea-card-top { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px; }
      .tsea-badge { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #0B4DA2; background: #E6F0FC; padding: 4px 10px; border-radius: 999px; }
      .tsea-payback-pill { font-size: 11.5px; font-weight: 800; color: #065F46; background: #D1FAE5; padding: 4px 10px; border-radius: 999px; }
      .tsea-card-title { margin: 0 !important; font-size: 20px !important; font-weight: 800 !important; color: #0B1F3A !important; line-height: 1.25 !important; }
      .tsea-card-sys { font-size: 13px; font-weight: 700; color: #0369A1; margin-top: -6px; }
      .tsea-card-desc { margin: 0; font-size: 13.5px; line-height: 1.55; color: #475569; }
      .tsea-metrics {
        display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px;
        background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px;
      }
      .tsea-metrics span { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: #64748B; }
      .tsea-metrics strong { display: block; font-size: 14px; font-weight: 800; color: #0B1F3A; margin-top: 2px; }
      .tsea-solution { font-size: 13px; line-height: 1.5; color: #1E293B; background: #F0F9FF; border-left: 3px solid #0284C7; padding: 10px 12px; border-radius: 6px; }
      .tsea-card-foot { margin-top: auto; padding-top: 10px; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
      .tsea-lc { font-size: 12.5px; color: #475569; }
      .tsea-lc strong { color: #065F46; }
      .tsea-detail-btn {
        margin: 0 !important; padding: 8px 14px !important; min-height: 0 !important;
        border-radius: 8px !important; border: 1px solid #0B4DA2 !important;
        background: transparent !important; color: #0B4DA2 !important; font-size: 12.5px !important;
        font-weight: 800 !important; line-height: 1.2 !important; cursor: pointer !important;
        box-shadow: none !important;
      }
      .tsea-detail-btn:hover { background: #0B4DA2 !important; color: #FFFFFF !important; }

      .tsea-bottom-cta {
        margin-top: 28px; background: linear-gradient(135deg, #0B1F3A 0%, #123B70 100%);
        color: #FFFFFF; border-radius: 18px; padding: 26px 28px;
        display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 18px;
      }
      .tsea-bottom-cta h3 { margin: 0 0 6px !important; font-size: 20px !important; color: #FFFFFF !important; font-weight: 800 !important; }
      .tsea-bottom-cta p { margin: 0; font-size: 14px; color: #CBD5E1; max-width: 680px; }

      .tsea-modal {
        position: fixed; inset: 0; z-index: 1000002; background: rgba(7, 15, 29, 0.8);
        backdrop-filter: blur(8px); display: none; align-items: center; justify-content: center; padding: 16px;
      }
      .tsea-modal.open { display: flex; }
      .tsea-modal-card {
        position: relative; max-width: 860px; width: 100%; max-height: 90vh; overflow-y: auto;
        background: #FFFFFF; border-radius: 20px; padding: 30px; color: #0F172A;
        box-shadow: 0 28px 80px rgba(0, 0, 0, 0.45);
      }
      .tsea-modal-close {
        position: absolute !important; top: 14px !important; right: 14px !important;
        width: 36px !important; height: 36px !important; min-width: 36px !important; min-height: 36px !important;
        padding: 0 !important; margin: 0 !important; border-radius: 50% !important;
        border: 1px solid #CBD5E1 !important; background: #F8FAFC !important; color: #0F172A !important;
        font-size: 22px !important; line-height: 1 !important; display: flex !important;
        align-items: center !important; justify-content: center !important; cursor: pointer !important;
        box-shadow: none !important;
      }
      .tsea-modal-close:hover { background: #0B4DA2 !important; color: #FFFFFF !important; border-color: #0B4DA2 !important; }
      .tsea-tbl { width: 100%; border-collapse: collapse; margin: 14px 0 18px; font-size: 13px; }
      .tsea-tbl th, .tsea-tbl td { border: 1px solid #E2E8F0; padding: 9px 10px; text-align: left; }
      .tsea-tbl th { background: #F1F5F9; color: #0B1F3A; font-weight: 800; }

      @media (max-width: 960px) {
        .tsea-kpi-grid, .tsea-steps, .tsea-grid { grid-template-columns: 1fr 1fr; }
      }
      @media (max-width: 640px) {
        .tsea-wrap { padding: 34px 14px 44px; }
        .tsea-kpi-grid, .tsea-steps, .tsea-grid { grid-template-columns: 1fr; }
        .tsea-metrics { grid-template-columns: 1fr 1fr; }
        .tsea-modal-card { padding: 20px 16px; }
        .tsea-lcc-seg.maint span, .tsea-lcc-seg.capex span { display: none; }
      }
    </style>
    <?php
}, 92);

add_action('wp_footer', function () {
    if (is_admin()) return;
    $auto_mount = ts_is_energy_audit_target_page();
    $cases_json = wp_json_encode(ts_get_energy_audit_cases());
    $contact_url = home_url('/contact-us/?topic=pump-energy-audit');
    if ($auto_mount) {
        echo '<template id="tsea-auto-tpl">' . ts_render_energy_audit_cases_html() . '</template>';
    }
    ?>
    <script id="ts-audit-cases-js" data-no-optimize="1" data-no-defer="1" data-cfasync="false">
      (function () {
        var CASES = <?php echo $cases_json; ?>;
        var CONTACT_URL = <?php echo wp_json_encode($contact_url); ?>;
        var AUTO_MOUNT = <?php echo $auto_mount ? 'true' : 'false'; ?>;

        function esc(s) {
          return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function bindAuditUI() {
          if (AUTO_MOUNT && !document.getElementById('tsEnergyAuditCases')) {
            var tpl = document.getElementById('tsea-auto-tpl');
            var footer = document.querySelector('footer, #colophon, .site-footer, .ts-footer');
            if (tpl && footer && footer.parentNode) {
              footer.parentNode.insertBefore(tpl.content.cloneNode(true), footer);
            }
          }

          var root = document.getElementById('tsEnergyAuditCases');
          if (!root || root.dataset.tseaBound) return;
          root.dataset.tseaBound = '1';

          root.querySelectorAll('[data-tsea-filter]').forEach(function (btn) {
            btn.addEventListener('click', function () {
              var f = btn.getAttribute('data-tsea-filter');
              root.querySelectorAll('[data-tsea-filter]').forEach(function (b) {
                b.classList.toggle('active', b === btn);
              });
              root.querySelectorAll('.tsea-card').forEach(function (card) {
                var cats = (card.getAttribute('data-tsea-cats') || '').split(',');
                var show = (f === 'all') || cats.indexOf(f) !== -1;
                card.classList.toggle('tsea-hidden', !show);
              });
            });
          });

          var modal = document.getElementById('tseaModal');
          var body = document.getElementById('tseaModalBody');
          var closeBtn = document.getElementById('tseaModalClose');
          function closeModal() { if (modal) modal.classList.remove('open'); }
          if (closeBtn) closeBtn.addEventListener('click', closeModal);
          if (modal) modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
          document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });

          root.querySelectorAll('[data-tsea-open]').forEach(function (btn) {
            btn.addEventListener('click', function () {
              var idx = parseInt(btn.getAttribute('data-tsea-open'), 10);
              var cs = CASES[idx];
              if (!cs || !modal || !body) return;

              var dutyHtml = '<table class="tsea-tbl"><thead><tr><th>Pump / Zone</th><th>Duty Point</th><th>Operation</th><th>Annual Savings</th><th>Recommended Upgrade</th></tr></thead><tbody>';
              (cs.duty_rows || []).forEach(function (row) {
                dutyHtml += '<tr>' + row.map(function (cell) { return '<td>' + esc(cell) + '</td>'; }).join('') + '</tr>';
              });
              dutyHtml += '</tbody></table>';

              var lpHtml = '';
              if (cs.load_profile && cs.load_profile.length) {
                lpHtml = '<h4 style="margin:14px 0 6px;font-size:15px;color:#0B1F3A;">Variable-Speed VFD Load Profile (24-Hour Duty Split)</h4>' +
                  '<table class="tsea-tbl"><thead><tr><th>Loading Factor</th><th>Auto VFD Freq.</th><th>Daily Duration</th><th>Proposed Power Draw (P1)</th></tr></thead><tbody>';
                cs.load_profile.forEach(function (r) {
                  lpHtml += '<tr>' + r.map(function (cell) { return '<td>' + esc(cell) + '</td>'; }).join('') + '</tr>';
                });
                lpHtml += '</tbody></table>';
              }

              body.innerHTML =
                '<span class="tsea-badge">' + esc(cs.tag) + '</span>' +
                '<h3 style="margin:10px 0 4px;font-size:24px;color:#0B1F3A;">' + esc(cs.title) + '</h3>' +
                '<div style="font-size:13.5px;font-weight:700;color:#0369A1;margin-bottom:14px;">' + esc(cs.system) + ' &middot; ' + esc(cs.pumps_scope) + '</div>' +
                '<div class="tsea-metrics" style="margin-bottom:16px;">' +
                  '<div><span>Yearly Savings</span><strong>' + esc(cs.inr_yr) + '</strong></div>' +
                  '<div><span>Energy Saved</span><strong>' + esc(cs.kwh_yr) + ' kWh</strong></div>' +
                  '<div><span>Investment</span><strong>' + esc(cs.investment) + '</strong></div>' +
                  '<div><span>Payback / CO&#8322;</span><strong>' + esc(cs.payback) + ' &middot; ' + esc(cs.co2_yr) + '</strong></div>' +
                '</div>' +
                '<p style="margin:0 0 10px;font-size:14px;line-height:1.6;"><strong>Audit Finding:</strong> ' + esc(cs.challenge) + '</p>' +
                '<p style="margin:0 0 12px;font-size:14px;line-height:1.6;"><strong>Engineered Solution:</strong> ' + esc(cs.solution) + '</p>' +
                dutyHtml + lpHtml +
                '<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;padding-top:12px;border-top:1px solid #E2E8F0;">' +
                  '<div style="font-size:13px;color:#475569;"><strong>10-Yr Savings:</strong> ' + esc(cs.lifecycle_10) + ' &nbsp;|&nbsp; <strong>15-Yr Savings:</strong> ' + esc(cs.lifecycle_15) + '</div>' +
                  '<a class="tsea-cta-top" href="' + esc(CONTACT_URL) + '">Request Similar Audit &rarr;</a>' +
                '</div>' +
                '<p style="margin:12px 0 0;font-size:11.5px;color:#64748B;">' + esc(cs.notes) + '</p>';

              modal.classList.add('open');
            });
          });
        }

        if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', bindAuditUI);
        } else {
          bindAuditUI();
        }
        window.addEventListener('load', bindAuditUI);
      })();
    </script>
    <?php
}, 96);

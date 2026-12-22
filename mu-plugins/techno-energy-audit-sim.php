<?php
/**
 * Plugin Name: Techno Services Regional Pumping Energy Audit Simulator
 * Description: System-level Eastern & NE India tariff-aware energy audit savings estimator pre-computed via JAX Monte Carlo simulation (zero pump-curve self-selection).
 */
if (!defined('ABSPATH')) exit;

add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    if (!is_page(['energy-audits', 'energy-audit'])) return $content;

    ob_start(); ?>
    <style id="ts-easim-css">
        .tseas-wrap{max-width:1220px;margin:32px auto 52px;padding:0 20px;box-sizing:border-box;color:#1E262D}
        .tseas-wrap *{box-sizing:border-box}
        .tseas-box{background:linear-gradient(135deg,#0b1120 0%,#243442 58%,#2E5775 135%);border-radius:24px;padding:36px 32px;color:#fff;box-shadow:0 20px 48px rgba(36, 52, 66,.24)}
        .tseas-k{display:inline-block;font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#93c5fd;background:rgba(147,197,253,.14);border:1px solid rgba(147,197,253,.3);padding:6px 13px;border-radius:999px;margin-bottom:12px}
        .tseas-box h2{margin:0 0 8px;font-size:clamp(22px,3vw,32px);font-weight:800;color:#fff!important}
        .tseas-lead{margin:0 0 26px;font-size:14.8px;color:#F4EFE6!important;max-width:780px;line-height:1.6}
        .tseas-grid{display:grid;grid-template-columns:1.05fr 1.15fr;gap:24px;align-items:stretch}
        .tseas-panel{background:rgba(255,255,255,.07);border:1px solid rgba(147,197,253,.22);border-radius:18px;padding:22px}
        .tseas-lbl{display:block;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.08em;color:#DDD4C6;margin:0 0 6px}
        .tseas-sel,.tseas-rng{width:100%;margin-bottom:16px}
        .tseas-sel{padding:11px 12px;border-radius:10px;border:1px solid rgba(147,197,253,.35);background:#1E262D;color:#fff;font-size:14px;font-weight:600}
        .tseas-kpis{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-bottom:16px}
        .tseas-kpi{background:rgba(30, 38, 45,.55);border:1px solid rgba(147,197,253,.2);border-radius:14px;padding:15px}
        .tseas-kpi small{display:block;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.08em;color:#8B857C;margin-bottom:4px}
        .tseas-kpi strong{display:block;font-size:clamp(18px,2.2vw,24px);font-weight:800;color:#5E9A84;line-height:1.2}
        .tseas-note{background:rgba(30, 38, 45,.65);border-left:3px solid #7EA4BC;border-radius:10px;padding:12px 14px;font-size:12.5px;color:#dbeafe;line-height:1.55;margin-bottom:18px}
        .tseas-btn{display:inline-flex;align-items:center;gap:8px;background:#fff;color:#243442!important;border:none;border-radius:11px;padding:12px 20px;font-size:14px;font-weight:800;cursor:pointer}
        @media(max-width:860px){.tseas-grid{grid-template-columns:1fr}.tseas-box{padding:26px 18px}}
    </style>
    <section class="tseas-wrap" id="ts-regional-audit-sim">
        <div class="tseas-box">
            <div class="tseas-k">Eastern &amp; North-East India Tariff Model • System-Level Diagnostics</div>
            <h2>Indicative Pumping Energy Audit Savings Estimator</h2>
            <p class="tseas-lead">Estimate potential annual electrical waste across Eastern &amp; North-East India utility tariffs before scheduling a non-intrusive ultrasonic flow and 3-phase power audit at your facility.</p>

            <div class="tseas-grid">
                <div class="tseas-panel">
                    <label class="tseas-lbl" for="tseasUtil">1. Regional Utility Tariff Slab</label>
                    <select id="tseasUtil" class="tseas-sel">
                        <option value="cesc">CESC — Kolkata / Howrah Industrial (~₹9.20/kWh)</option>
                        <option value="wbsedcl">WBSEDCL — West Bengal Industrial (~₹8.60/kWh)</option>
                        <option value="apdcl">APDCL — Assam / North-East Grid (~₹8.90/kWh)</option>
                        <option value="east_ht">Eastern India HT Grid — OD / JH / BR (~₹8.10/kWh)</option>
                    </select>

                    <label class="tseas-lbl" for="tseasDuty">2. Plant Operating Duty</label>
                    <select id="tseasDuty" class="tseas-sel">
                        <option value="continuous">24×7 Continuous Process / Utility (8,000 hrs/yr)</option>
                        <option value="two_shift">Two-Shift Industrial Operation (5,500 hrs/yr)</option>
                        <option value="hvac_bldg">Commercial HVAC / Booster Duty (4,200 hrs/yr)</option>
                    </select>

                    <label class="tseas-lbl" for="tseasCond">3. Current Pump Room Pattern</label>
                    <select id="tseasCond" class="tseas-sel">
                        <option value="throttled">Fixed-Speed with Throttled Discharge Valves</option>
                        <option value="oversized">Oversized Legacy Pumps (Off-BEP Operation)</option>
                        <option value="parallel">Unbalanced Parallel Pumps (No VFD Cascade)</option>
                    </select>

                    <label class="tseas-lbl" for="tseasKw">4. Connected Pumping Load: <span id="tseasKwVal" style="color:#fff;">150 kW</span></label>
                    <input id="tseasKw" type="range" min="15" max="1000" step="5" value="150" class="tseas-rng">
                </div>

                <div class="tseas-panel" style="display:flex;flex-direction:column;justify-content:space-between;">
                    <div class="tseas-kpis">
                        <div class="tseas-kpi"><small>Indicative Annual Savings</small><strong id="tseasInr">—</strong></div>
                        <div class="tseas-kpi"><small>Annual Energy Saved</small><strong id="tseasKwh" style="color:#7EA4BC;">—</strong></div>
                        <div class="tseas-kpi"><small>Typical Retrofit Payback</small><strong id="tseasPb" style="color:#CFA063;">—</strong></div>
                        <div class="tseas-kpi"><small>Est. CO₂ Reduction</small><strong id="tseasCo2" style="color:#a78bfa;">—</strong></div>
                    </div>
                    <div class="tseas-note">
                        <strong>Case-Specific Engineering Notice:</strong> Figures show conservative-to-expected system ranges (P25–P75) for preliminary financial screening only. Actual pump or drive retrofits are never self-selected from generic curves—our engineers validate exact duty points on-site via clamp-on ultrasonic flow and power logging.
                    </div>
                    <button type="button" class="tseas-btn" onclick="tsBookAudit()">Book an On-Site Ultrasonic Energy Audit &rarr;</button>
                </div>
            </div>
        </div>
    </section>
    <script>
    (function(){
        var S = {"cesc_continuous_throttled":{"kwh_p25":1659.5,"kwh_p50":1857.1,"kwh_p75":2073.6,"inr_p25":15267.0,"inr_p50":17086.0,"inr_p75":19077.0,"co2_100kw":133.0,"pb_lo":12.2,"pb_hi":15.7},"cesc_continuous_oversized":{"kwh_p25":1429.8,"kwh_p50":1637.2,"kwh_p75":1859.9,"inr_p25":13154.0,"inr_p50":15063.0,"inr_p75":17111.0,"co2_100kw":117.2,"pb_lo":12.6,"pb_hi":16.8},"cesc_continuous_parallel":{"kwh_p25":1294.6,"kwh_p50":1484.2,"kwh_p75":1689.1,"inr_p25":11910.0,"inr_p50":13655.0,"inr_p75":15540.0,"co2_100kw":106.3,"pb_lo":13.3,"pb_hi":17.8},"cesc_two_shift_throttled":{"kwh_p25":1033.8,"kwh_p50":1175.7,"kwh_p75":1329.3,"inr_p25":9511.0,"inr_p50":10817.0,"inr_p75":12229.0,"co2_100kw":84.2,"pb_lo":19.0,"pb_hi":25.3},"cesc_two_shift_oversized":{"kwh_p25":895.4,"kwh_p50":1036.1,"kwh_p75":1191.6,"inr_p25":8237.0,"inr_p50":9533.0,"inr_p75":10963.0,"co2_100kw":74.2,"pb_lo":19.6,"pb_hi":26.0},"cesc_two_shift_parallel":{"kwh_p25":809.4,"kwh_p50":937.3,"kwh_p75":1080.9,"inr_p25":7446.0,"inr_p50":8623.0,"inr_p75":9944.0,"co2_100kw":67.1,"pb_lo":20.7,"pb_hi":26.0},"cesc_hvac_bldg_throttled":{"kwh_p25":692.3,"kwh_p50":810.2,"kwh_p75":937.0,"inr_p25":6369.0,"inr_p50":7454.0,"inr_p75":8621.0,"co2_100kw":58.0,"pb_lo":26.0,"pb_hi":26.0},"cesc_hvac_bldg_oversized":{"kwh_p25":601.7,"kwh_p50":713.2,"kwh_p75":836.0,"inr_p25":5536.0,"inr_p50":6561.0,"inr_p75":7691.0,"co2_100kw":51.1,"pb_lo":26.0,"pb_hi":26.0},"cesc_hvac_bldg_parallel":{"kwh_p25":543.6,"kwh_p50":644.3,"kwh_p75":755.1,"inr_p25":5001.0,"inr_p50":5928.0,"inr_p75":6947.0,"co2_100kw":46.1,"pb_lo":26.0,"pb_hi":26.0},"wbsedcl_continuous_throttled":{"kwh_p25":1657.8,"kwh_p50":1856.4,"kwh_p75":2076.3,"inr_p25":14257.0,"inr_p50":15965.0,"inr_p75":17856.0,"co2_100kw":132.9,"pb_lo":13.0,"pb_hi":16.8},"wbsedcl_continuous_oversized":{"kwh_p25":1430.5,"kwh_p50":1635.8,"kwh_p75":1858.8,"inr_p25":12302.0,"inr_p50":14068.0,"inr_p75":15985.0,"co2_100kw":117.1,"pb_lo":13.4,"pb_hi":18.0},"wbsedcl_continuous_parallel":{"kwh_p25":1294.7,"kwh_p50":1483.5,"kwh_p75":1685.6,"inr_p25":11134.0,"inr_p50":12758.0,"inr_p75":14496.0,"co2_100kw":106.2,"pb_lo":14.2,"pb_hi":19.0},"wbsedcl_two_shift_throttled":{"kwh_p25":1035.3,"kwh_p50":1176.9,"kwh_p75":1332.7,"inr_p25":8904.0,"inr_p50":10122.0,"inr_p75":11461.0,"co2_100kw":84.3,"pb_lo":20.3,"pb_hi":26.0},"wbsedcl_two_shift_oversized":{"kwh_p25":894.8,"kwh_p50":1035.5,"kwh_p75":1190.6,"inr_p25":7695.0,"inr_p50":8905.0,"inr_p75":10240.0,"co2_100kw":74.1,"pb_lo":21.0,"pb_hi":26.0},"wbsedcl_two_shift_parallel":{"kwh_p25":809.3,"kwh_p50":938.0,"kwh_p75":1080.8,"inr_p25":6960.0,"inr_p50":8067.0,"inr_p75":9295.0,"co2_100kw":67.2,"pb_lo":22.2,"pb_hi":26.0},"wbsedcl_hvac_bldg_throttled":{"kwh_p25":693.8,"kwh_p50":810.6,"kwh_p75":937.2,"inr_p25":5967.0,"inr_p50":6971.0,"inr_p75":8060.0,"co2_100kw":58.0,"pb_lo":26.0,"pb_hi":26.0},"wbsedcl_hvac_bldg_oversized":{"kwh_p25":602.8,"kwh_p50":711.8,"kwh_p75":835.5,"inr_p25":5184.0,"inr_p50":6121.0,"inr_p75":7185.0,"co2_100kw":51.0,"pb_lo":26.0,"pb_hi":26.0},"wbsedcl_hvac_bldg_parallel":{"kwh_p25":544.9,"kwh_p50":644.1,"kwh_p75":755.5,"inr_p25":4686.0,"inr_p50":5539.0,"inr_p75":6498.0,"co2_100kw":46.1,"pb_lo":26.0,"pb_hi":26.0},"apdcl_continuous_throttled":{"kwh_p25":1658.0,"kwh_p50":1856.7,"kwh_p75":2071.5,"inr_p25":14756.0,"inr_p50":16525.0,"inr_p75":18437.0,"co2_100kw":132.9,"pb_lo":12.6,"pb_hi":16.2},"apdcl_continuous_oversized":{"kwh_p25":1433.6,"kwh_p50":1636.9,"kwh_p75":1858.9,"inr_p25":12759.0,"inr_p50":14568.0,"inr_p75":16545.0,"co2_100kw":117.2,"pb_lo":13.0,"pb_hi":17.4},"apdcl_continuous_parallel":{"kwh_p25":1295.0,"kwh_p50":1486.3,"kwh_p75":1689.3,"inr_p25":11525.0,"inr_p50":13228.0,"inr_p75":15035.0,"co2_100kw":106.4,"pb_lo":13.8,"pb_hi":18.4},"apdcl_two_shift_throttled":{"kwh_p25":1032.9,"kwh_p50":1176.2,"kwh_p75":1332.1,"inr_p25":9193.0,"inr_p50":10468.0,"inr_p75":11856.0,"co2_100kw":84.2,"pb_lo":19.6,"pb_hi":26.0},"apdcl_two_shift_oversized":{"kwh_p25":894.1,"kwh_p50":1034.3,"kwh_p75":1190.6,"inr_p25":7957.0,"inr_p50":9205.0,"inr_p75":10597.0,"co2_100kw":74.1,"pb_lo":20.3,"pb_hi":26.0},"apdcl_two_shift_parallel":{"kwh_p25":808.6,"kwh_p50":937.8,"kwh_p75":1079.0,"inr_p25":7197.0,"inr_p50":8347.0,"inr_p75":9603.0,"co2_100kw":67.1,"pb_lo":21.5,"pb_hi":26.0},"apdcl_hvac_bldg_throttled":{"kwh_p25":691.6,"kwh_p50":808.7,"kwh_p75":935.6,"inr_p25":6155.0,"inr_p50":7197.0,"inr_p75":8327.0,"co2_100kw":57.9,"pb_lo":26.0,"pb_hi":26.0},"apdcl_hvac_bldg_oversized":{"kwh_p25":603.0,"kwh_p50":715.0,"kwh_p75":836.5,"inr_p25":5367.0,"inr_p50":6364.0,"inr_p75":7445.0,"co2_100kw":51.2,"pb_lo":26.0,"pb_hi":26.0},"apdcl_hvac_bldg_parallel":{"kwh_p25":544.7,"kwh_p50":644.2,"kwh_p75":757.4,"inr_p25":4848.0,"inr_p50":5733.0,"inr_p75":6741.0,"co2_100kw":46.1,"pb_lo":26.0,"pb_hi":26.0},"east_ht_continuous_throttled":{"kwh_p25":1655.3,"kwh_p50":1856.8,"kwh_p75":2070.3,"inr_p25":13408.0,"inr_p50":15040.0,"inr_p75":16769.0,"co2_100kw":133.0,"pb_lo":13.9,"pb_hi":17.9},"east_ht_continuous_oversized":{"kwh_p25":1432.5,"kwh_p50":1637.0,"kwh_p75":1862.0,"inr_p25":11603.0,"inr_p50":13260.0,"inr_p75":15083.0,"co2_100kw":117.2,"pb_lo":14.3,"pb_hi":19.1},"east_ht_continuous_parallel":{"kwh_p25":1292.3,"kwh_p50":1479.4,"kwh_p75":1686.1,"inr_p25":10467.0,"inr_p50":11983.0,"inr_p75":13657.0,"co2_100kw":105.9,"pb_lo":15.1,"pb_hi":20.2},"east_ht_two_shift_throttled":{"kwh_p25":1033.6,"kwh_p50":1175.4,"kwh_p75":1334.0,"inr_p25":8372.0,"inr_p50":9520.0,"inr_p75":10806.0,"co2_100kw":84.2,"pb_lo":21.6,"pb_hi":26.0},"east_ht_two_shift_oversized":{"kwh_p25":895.5,"kwh_p50":1033.8,"kwh_p75":1189.2,"inr_p25":7253.0,"inr_p50":8374.0,"inr_p75":9633.0,"co2_100kw":74.0,"pb_lo":22.3,"pb_hi":26.0},"east_ht_two_shift_parallel":{"kwh_p25":809.2,"kwh_p50":938.3,"kwh_p75":1079.4,"inr_p25":6555.0,"inr_p50":7601.0,"inr_p75":8743.0,"co2_100kw":67.2,"pb_lo":23.6,"pb_hi":26.0},"east_ht_hvac_bldg_throttled":{"kwh_p25":692.4,"kwh_p50":809.7,"kwh_p75":936.7,"inr_p25":5609.0,"inr_p50":6559.0,"inr_p75":7587.0,"co2_100kw":58.0,"pb_lo":26.0,"pb_hi":26.0},"east_ht_hvac_bldg_oversized":{"kwh_p25":600.4,"kwh_p50":710.8,"kwh_p75":833.8,"inr_p25":4863.0,"inr_p50":5757.0,"inr_p75":6754.0,"co2_100kw":50.9,"pb_lo":26.0,"pb_hi":26.0},"east_ht_hvac_bldg_parallel":{"kwh_p25":544.2,"kwh_p50":644.0,"kwh_p75":757.6,"inr_p25":4408.0,"inr_p50":5217.0,"inr_p75":6136.0,"co2_100kw":46.1,"pb_lo":26.0,"pb_hi":26.0}};
        function fmtINR(n){
            if (n >= 10000000) return '₹' + (n/10000000).toFixed(2) + ' Cr';
            if (n >= 100000)   return '₹' + (n/100000).toFixed(1) + ' L';
            return '₹' + Math.round(n).toLocaleString('en-IN');
        }
        function update(){
            var u = document.getElementById('tseasUtil').value;
            var d = document.getElementById('tseasDuty').value;
            var c = document.getElementById('tseasCond').value;
            var kw = parseFloat(document.getElementById('tseasKw').value) || 150;
            document.getElementById('tseasKwVal').textContent = kw + ' kW';
            var m = S[u + '_' + d + '_' + c];
            if (!m) return;
            document.getElementById('tseasInr').textContent = fmtINR(m.inr_p25 * kw) + ' – ' + fmtINR(m.inr_p75 * kw);
            document.getElementById('tseasKwh').textContent = Math.round(m.kwh_p50 * kw).toLocaleString('en-IN') + ' kWh/yr';
            document.getElementById('tseasPb').textContent  = m.pb_lo + ' – ' + m.pb_hi + ' Mo';
            document.getElementById('tseasCo2').textContent = ((m.co2_100kw * kw) / 100).toFixed(1) + ' t/yr';
        }
        window.tsBookAudit = function(){
            var kw = document.getElementById('tseasKw').value;
            var uTxt = document.getElementById('tseasUtil').selectedOptions[0].text;
            var subj = 'On-Site Pumping Energy Audit Request (' + kw + ' kW | ' + uTxt + ')';
            if (typeof tsOpenModal === 'function') tsOpenModal(subj);
        };
        ['tseasUtil','tseasDuty','tseasCond','tseasKw'].forEach(function(id){
            document.getElementById(id).addEventListener('input', update);
            document.getElementById(id).addEventListener('change', update);
        });
        update();
    })();
    </script>
    <?php return ob_get_clean() . $content;
}, 118);

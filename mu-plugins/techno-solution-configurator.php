<?php
/**
 * Plugin Name: Techno Services Interactive Solution Configurator
 * Description: Sector-to-architecture engineering router styled in official TS Royal Navy, mounted above Industries We Serve on the homepage.
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    if (is_admin() || !is_front_page()) return; ?>
    <style id="ts-sol-cfg-css">
      #ts-solution-configurator {
        padding: 68px 0;
        background: linear-gradient(180deg, #081E52 0%, #0B2A6F 55%, #071A47 100%);
        color: #FFFFFF;
        position: relative;
        overflow: hidden;
        box-sizing: border-box;
      }
      #ts-solution-configurator * { box-sizing: border-box; }
      #ts-solution-configurator::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
          radial-gradient(circle at 12% 18%, rgba(43, 140, 227, 0.22), transparent 44%),
          radial-gradient(circle at 88% 82%, rgba(245, 197, 24, 0.12), transparent 42%);
        pointer-events: none;
      }
      .tscfg-wrap {
        position: relative;
        z-index: 1;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
      }
      .tscfg-kicker {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #F5C518;
        margin-bottom: 12px;
      }
      .tscfg-kicker::before {
        content: "";
        width: 28px;
        height: 2px;
        background: #F5C518;
        display: inline-block;
      }
      .tscfg-h2 {
        margin: 0 0 12px;
        font-size: clamp(28px, 3.6vw, 42px);
        line-height: 1.15;
        font-weight: 800;
        color: #FFFFFF !important;
        letter-spacing: -0.02em;
      }
      .tscfg-h2 em {
        font-family: 'Playfair Display', Georgia, serif;
        font-style: italic;
        font-weight: 600;
        color: #F5C518;
      }
      .tscfg-sub {
        margin: 0 0 34px;
        max-width: 680px;
        font-size: 15.5px;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.80);
      }
      .tscfg-grid {
        display: grid;
        grid-template-columns: 0.95fr 1.05fr;
        gap: 28px;
        align-items: stretch;
      }
      .tscfg-controls {
        display: flex;
        flex-direction: column;
        gap: 22px;
      }
      .tscfg-step-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #93C5FD;
        margin: 0 0 10px;
      }
      .tscfg-btn-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
      }
      .tscfg-pill {
        appearance: none;
        width: 100%;
        text-align: left;
        padding: 13px 15px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.90);
        font-size: 13.5px;
        font-weight: 700;
        line-height: 1.35;
        cursor: pointer;
        transition: transform 0.16s ease, background 0.16s ease, border-color 0.16s ease, color 0.16s ease;
      }
      .tscfg-pill:hover {
        border-color: rgba(245, 197, 24, 0.55);
        background: rgba(255, 255, 255, 0.10);
        transform: translateY(-1px);
      }
      .tscfg-pill.is-sector-active {
        background: #F5C518;
        border-color: #F5C518;
        color: #081E52;
        box-shadow: 0 10px 24px rgba(245, 197, 24, 0.25);
      }
      .tscfg-pill.is-req-active {
        background: #2B8CE3;
        border-color: #5BB0FF;
        color: #FFFFFF;
        box-shadow: 0 10px 24px rgba(43, 140, 227, 0.34);
      }
      .tscfg-card {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-top: 3px solid #F5C518;
        border-radius: 18px;
        padding: 28px 28px 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        backdrop-filter: blur(8px);
      }
      .tscfg-crumb {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #F5C518;
        margin-bottom: 10px;
      }
      .tscfg-title {
        margin: 0 0 12px;
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(23px, 2.6vw, 31px);
        line-height: 1.2;
        font-weight: 700;
        color: #FFFFFF !important;
      }
      .tscfg-desc {
        margin: 0 0 20px;
        font-size: 14.5px;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.86);
      }
      .tscfg-meta {
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        padding-top: 16px;
        display: grid;
        gap: 12px;
        margin-bottom: 22px;
      }
      .tscfg-meta-lbl {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #93C5FD;
        margin-bottom: 3px;
      }
      .tscfg-meta-val {
        font-size: 14px;
        font-weight: 600;
        color: #FFFFFF;
        line-height: 1.45;
      }
      .tscfg-meta-val.is-gold { color: #FDE68A; }
      .tscfg-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
      }
      .tscfg-cta {
        appearance: none;
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        background: #F5C518;
        color: #081E52 !important;
        font-size: 13.5px;
        font-weight: 800;
        cursor: pointer;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: filter 0.16s ease, transform 0.16s ease;
      }
      .tscfg-cta:hover { filter: brightness(1.06); transform: translateY(-1px); }
      .tscfg-link {
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 10px;
        padding: 11px 16px;
        color: #FFFFFF !important;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: background 0.16s ease, border-color 0.16s ease;
      }
      .tscfg-link:hover { background: rgba(255, 255, 255, 0.10); border-color: #FFFFFF; }

      @media (max-width: 900px) {
        .tscfg-grid { grid-template-columns: 1fr; }
      }
      @media (max-width: 560px) {
        #ts-solution-configurator { padding: 48px 0; }
        .tscfg-wrap { padding: 0 16px; }
        .tscfg-btn-list { grid-template-columns: 1fr; }
        .tscfg-card { padding: 22px 18px 20px; }
      }
    </style>
    <?php
}, 99);

add_action('wp_footer', function () {
    if (is_admin() || !is_front_page()) return;
    $base = 'https://www.technoservicesengineering.com';
    ?>
    <script id="ts-sol-cfg-js">
    document.addEventListener('DOMContentLoaded', function () {
      if (document.getElementById('ts-solution-configurator')) return;

      var anchorSec = null;
      document.querySelectorAll('.tsh-kicker').forEach(function (el) {
        if (!anchorSec && /Industries We Serve/i.test(el.textContent || '')) {
          anchorSec = el.closest('section');
        }
      });
      if (!anchorSec || !anchorSec.parentNode) return;

      var BASE = '<?php echo esc_js($base); ?>';

      var SECTORS = [
        { id: 'industrial', label: 'Core Industry & Power' },
        { id: 'commercial', label: 'Commercial, Hospitals & IT' },
        { id: 'defence',    label: 'Defence & Townships' },
        { id: 'solar',      label: 'Remote & Off-Grid Water' }
      ];

      var REQUIREMENTS = {
        industrial: [
          {
            id: 'intake',
            label: 'Raw Water & Mine De-Watering',
            title: 'Pontoon-Mounted HT Submersible & Barge Intake',
            desc: 'Concept-to-commissioning high-head 3.3/6.6 kV mine de-watering stations and barge-mounted river water intakes engineered for steep monsoon water-level swings and heavy silt loads.',
            oems: 'Aqua Machineries \u2022 SAM Turbo \u2022 Greaves',
            ref: 'Tata Steel West Bokaro (650 HP HT Pontoon) \u2022 IOCL Guwahati (485 HP Diesel Barge Intake with Battery Auto-Priming)',
            url: BASE + '/mine-de-watering/'
          },
          {
            id: 'slurry',
            label: 'Ash Slurry & Heavy Drives',
            title: '27% High-Chrome Slurry & Power-Transmission Skids',
            desc: 'Abrasion-resistant slurry pumping integrated with drop-in helical/bevel-helical gearboxes, smooth-start fluid couplings, and HT/LT or flameproof motors for 24\u00d77 plant uptime.',
            oems: 'SAM Turbo \u2022 Premium Transmission \u2022 WEG / Marathon \u2022 Bharat Bijlee',
            ref: 'NTPC Barh \u2022 NTPC Bongaigaon \u2022 Jindal Power',
            url: BASE + '/slurry/'
          }
        ],
        commercial: [
          {
            id: 'hvac_phe',
            label: 'HVAC & Constant-Pressure PHE',
            title: 'Automated IE5 Hydro-Pneumatic & HVAC Pumping',
            desc: 'Energy-efficient multi-pump booster skids, chilled-water circulation, and BMS-integrated water distribution engineered for zero-downtime five-star hospitality, hospitals, and IT campuses.',
            oems: 'Grundfos (Authorized Partner)',
            ref: 'Taj Bengal \u2022 ITC Sonar & ITC Royal Bengal \u2022 Infosys New Town \u2022 RPSG K12 School \u2022 Belle Vue Hospital',
            url: BASE + '/infrastructure/'
          },
          {
            id: 'compact_wtp',
            label: 'Compact WTP, RO & Water Reuse',
            title: 'Customized Potable WTP & Closed-Loop STP Recycling',
            desc: 'Space-optimized filtration, softening, high-recovery RO, and zero-odor biological STP systems engineered to meet IS 10500 potable norms and reuse treated water for cooling and flushing.',
            oems: 'Ion Exchange \u2022 Grundfos',
            ref: 'Olympia Real Estate Tangra (10 m\u00b3/hr WTP) \u2022 Primarc & High-Footfall Commercial Campuses',
            url: BASE + '/treatment/'
          }
        ],
        defence: [
          {
            id: 'stp_wtp',
            label: 'Large-Scale STP & Potable WTP',
            title: 'Turnkey Garrison STP & Township Water Treatment',
            desc: 'End-to-end civil-coordinated process engineering, installation, commissioning, and lifecycle O&M for CPCB/NGT-compliant sewage treatment and bulk potable water plants.',
            oems: 'Ion Exchange \u2022 Grundfos',
            ref: 'MES Panagarh Defence Garrison (1,200 KLD STP) \u2022 Hiland Greens Maheshtala (40 m\u00b3/hr WTP)',
            url: BASE + '/etp-stp/'
          },
          {
            id: 'bulk_pumping',
            label: 'Indoor & Raw Water Stations',
            title: 'Automated Municipal & Institutional Pumping Stations',
            desc: 'Multi-duty raw water transfer, treated water boosting, and panel-automated pumping stations supported directly by our Kolkata HQ and Guwahati regional engineering teams.',
            oems: 'Grundfos \u2022 Aqua Machineries \u2022 Bharat Bijlee',
            ref: 'Govt. of West Bengal & North-East Institutional Water Schemes',
            url: BASE + '/intake/'
          }
        ],
        solar: [
          {
            id: 'solar_wtp',
            label: 'Community Solar Potable Water',
            title: 'Off-Grid Solar IRF, UF, Softener & RO Skids',
            desc: 'Engineered at our Maheshtala Works for villages, hilly terrain, schools, and rural water ATMs—combining solar PV pumping, iron/arsenic removal, auto-backwash, and rainwater harvesting.',
            oems: 'Techno Renewable (Maheshtala Works)',
            ref: 'Ambassa, Tripura (India\u2019s 1st Seasonal TDS-Controlled Solar System) \u2022 Paruldanga, Bolpur (DST / NBIRT Scheme)',
            url: BASE + '/renewable-energy-products/'
          },
          {
            id: 'solar_kitchen',
            label: 'Institutional & Portable Solar Systems',
            title: 'Movable Solar Softeners & Rapid-Deploy Purifiers',
            desc: 'Compact 100\u20131,250 LPD solar water purification skids built for defence outposts, eco-tourism, factories, and remote institutional kitchens without grid dependency.',
            oems: 'Techno Renewable (Maheshtala Works)',
            ref: 'Deployed across West Bengal, Tripura & North-East India',
            url: BASE + '/renewable-energy-products/'
          }
        ]
      };

      var state = { sector: 'industrial', reqIdx: 0 };

      var sec = document.createElement('section');
      sec.id = 'ts-solution-configurator';
      sec.setAttribute('aria-label', 'Engineering Solution Configurator');
      sec.innerHTML =
        '<div class="tscfg-wrap">' +
          '<div class="tscfg-kicker">Interactive Engineering Router</div>' +
          '<h2 class="tscfg-h2">Specify your challenge, <em>reveal the architecture.</em></h2>' +
          '<p class="tscfg-sub">Select your operating sector and duty requirement to inspect our proven OEM stack and commissioned field references—then speak directly with our Kolkata or Guwahati engineers for site-specific sizing.</p>' +
          '<div class="tscfg-grid">' +
            '<div class="tscfg-controls">' +
              '<div>' +
                '<div class="tscfg-step-label">01. Operating Sector</div>' +
                '<div class="tscfg-btn-list" id="tscfgSectors"></div>' +
              '</div>' +
              '<div>' +
                '<div class="tscfg-step-label">02. Primary Requirement</div>' +
                '<div class="tscfg-btn-list" id="tscfgReqs"></div>' +
              '</div>' +
            '</div>' +
            '<div class="tscfg-card" id="tscfgCard"></div>' +
          '</div>' +
        '</div>';

      anchorSec.parentNode.insertBefore(sec, anchorSec);

      var elSectors = document.getElementById('tscfgSectors');
      var elReqs = document.getElementById('tscfgReqs');
      var elCard = document.getElementById('tscfgCard');

      function render() {
        elSectors.innerHTML = SECTORS.map(function (s) {
          var cls = s.id === state.sector ? 'tscfg-pill is-sector-active' : 'tscfg-pill';
          return '<button type="button" class="' + cls + '" data-sector="' + s.id + '">' + s.label + '</button>';
        }).join('');

        var reqs = REQUIREMENTS[state.sector];
        if (!reqs[state.reqIdx]) state.reqIdx = 0;

        elReqs.innerHTML = reqs.map(function (r, idx) {
          var cls = idx === state.reqIdx ? 'tscfg-pill is-req-active' : 'tscfg-pill';
          return '<button type="button" class="' + cls + '" data-req="' + idx + '">' + r.label + '</button>';
        }).join('');

        var secObj = SECTORS.find(function (s) { return s.id === state.sector; });
        var cur = reqs[state.reqIdx];

        elCard.innerHTML =
          '<div>' +
            '<div class="tscfg-crumb">' + secObj.label + ' / ' + cur.label + '</div>' +
            '<h3 class="tscfg-title">' + cur.title + '</h3>' +
            '<p class="tscfg-desc">' + cur.desc + '</p>' +
            '<div class="tscfg-meta">' +
              '<div><div class="tscfg-meta-lbl">Authorized OEM &amp; Delivery Stack</div><div class="tscfg-meta-val is-gold">' + cur.oems + '</div></div>' +
              '<div><div class="tscfg-meta-lbl">Verified Field References</div><div class="tscfg-meta-val">' + cur.ref + '</div></div>' +
            '</div>' +
          '</div>' +
          '<div class="tscfg-actions">' +
            '<button type="button" class="tscfg-cta" id="tscfgQuoteBtn">Discuss This Architecture \u2192</button>' +
            '<a class="tscfg-link" href="' + cur.url + '">View Division Scope</a>' +
          '</div>';

        elSectors.querySelectorAll('button').forEach(function (b) {
          b.addEventListener('click', function () {
            state.sector = b.getAttribute('data-sector');
            state.reqIdx = 0;
            render();
          });
        });

        elReqs.querySelectorAll('button').forEach(function (b) {
          b.addEventListener('click', function () {
            state.reqIdx = parseInt(b.getAttribute('data-req'), 10) || 0;
            render();
          });
        });

        var qbtn = document.getElementById('tscfgQuoteBtn');
        if (qbtn) {
          qbtn.addEventListener('click', function () {
            var topic = secObj.label + ' — ' + cur.title;
            if (typeof window.tsOpenModal === 'function') {
              window.tsOpenModal(topic);
            } else {
              window.location.href = BASE + '/contact-us/';
            }
          });
        }
      }

      render();
    });
    </script>
    <?php
}, 99);

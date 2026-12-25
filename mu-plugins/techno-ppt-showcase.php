<?php
/**
 * Plugin Name: Techno Services — Official PPT Brand & Execution Showcase
 * Description: Source-to-Solution 5-stage engineering chain, 9 verified flagship installations, 2007-2024 growth timeline & ₹30.62 Cr scale, and 5 R's of Sustainability.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_head', function () {
    if (is_admin() || !(is_front_page() || is_home())) {
        return;
    }
    ?>
    <style id="ts-ppt-showcase-css">
      .ts-ppt-wrap {
        position: relative;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        color: #0F1F3D;
        overflow: hidden;
      }
      .ts-ppt-container {
        position: relative;
        z-index: 2;
        max-width: 1220px;
        margin: 0 auto;
        padding: 0 20px;
      }

      /* Subtle PPT engineering dot-grid + translucent concentric water rings */
      .ts-ppt-bg-white {
        background-color: #FFFFFF;
        background-image:
          radial-gradient(rgba(11, 42, 111, 0.06) 1px, transparent 1px),
          radial-gradient(circle at 92% 14%, rgba(43, 140, 227, 0.09) 0, rgba(43, 140, 227, 0.09) 120px, transparent 121px),
          radial-gradient(circle at 92% 14%, transparent 150px, rgba(43, 140, 227, 0.06) 151px, rgba(43, 140, 227, 0.06) 153px, transparent 154px),
          radial-gradient(circle at 92% 14%, transparent 210px, rgba(11, 42, 111, 0.05) 211px, rgba(11, 42, 111, 0.05) 213px, transparent 214px);
        background-size: 28px 28px, 100% 100%, 100% 100%, 100% 100%;
        padding: 76px 0;
        border-top: 1px solid rgba(11, 42, 111, 0.08);
      }
      .ts-ppt-bg-ice {
        background: linear-gradient(180deg, #EEF5FC 0%, #F7FAFE 100%);
        padding: 76px 0;
        border-top: 1px solid rgba(11, 42, 111, 0.08);
        border-bottom: 1px solid rgba(11, 42, 111, 0.08);
      }
      .ts-ppt-bg-navy {
        background:
          radial-gradient(circle at 88% 20%, rgba(43, 140, 227, 0.22), transparent 46%),
          radial-gradient(circle at 10% 85%, rgba(27, 163, 220, 0.16), transparent 42%),
          linear-gradient(135deg, #071D4E 0%, #0B2A6F 58%, #0E3580 100%);
        color: #FFFFFF;
        padding: 80px 0;
      }

      /* Eyebrow & Headings */
      .ts-ppt-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #2B8CE3;
        margin-bottom: 12px;
      }
      .ts-ppt-eyebrow-chevrons {
        letter-spacing: 0.06em;
        color: #1BA3DC;
        font-weight: 900;
      }
      .ts-ppt-bg-navy .ts-ppt-eyebrow { color: #F5C518; }
      .ts-ppt-h2 {
        font-size: clamp(26px, 3vw, 38px);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.02em;
        margin: 0 0 14px;
        color: #0B2A6F;
      }
      .ts-ppt-bg-navy .ts-ppt-h2 { color: #FFFFFF; }
      .ts-ppt-lead {
        font-size: 15.5px;
        line-height: 1.68;
        color: #4A5B75;
        max-width: 68ch;
        margin: 0 0 36px;
      }
      .ts-ppt-bg-navy .ts-ppt-lead { color: rgba(255, 255, 255, 0.82); }

      /* 1. Source-to-Solution 5-Stage Flow */
      .ts-s2s-flow {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 16px;
        position: relative;
      }
      .ts-s2s-card {
        position: relative;
        background: #FFFFFF;
        border: 1px solid rgba(11, 42, 111, 0.12);
        border-top: 4px solid #2B8CE3;
        border-radius: 14px;
        padding: 22px 18px 20px;
        box-shadow: 0 8px 24px rgba(11, 42, 111, 0.06);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
      }
      .ts-s2s-card:nth-child(5) { border-top-color: #2E9E47; }
      .ts-s2s-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 36px rgba(11, 42, 111, 0.12);
        border-color: rgba(43, 140, 227, 0.45);
      }
      .ts-s2s-step {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
      }
      .ts-s2s-num {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.14em;
        color: #2B8CE3;
        background: #EEF5FC;
        padding: 4px 10px;
        border-radius: 999px;
      }
      .ts-s2s-card:nth-child(5) .ts-s2s-num {
        color: #1F7A34;
        background: #EAF7ED;
      }
      .ts-s2s-arrow {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #0B2A6F;
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
      }
      .ts-s2s-card h3 {
        font-size: 17px;
        font-weight: 800;
        color: #0B2A6F;
        margin: 0 0 8px;
      }
      .ts-s2s-card p {
        font-size: 13px;
        line-height: 1.55;
        color: #4A5B75;
        margin: 0 0 12px;
      }
      .ts-s2s-oem {
        font-size: 11px;
        font-weight: 700;
        color: #0B2A6F;
        padding-top: 10px;
        border-top: 1px dashed rgba(11, 42, 111, 0.14);
      }

      /* 2. Verified Flagship Executions Grid */
      .ts-exec-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 28px;
      }
      .ts-exec-tab {
        padding: 8px 16px;
        border-radius: 999px;
        border: 1px solid rgba(11, 42, 111, 0.18);
        background: #FFFFFF;
        color: #0B2A6F;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
      }
      .ts-exec-tab:hover {
        border-color: #2B8CE3;
        background: #EEF5FC;
      }
      .ts-exec-tab.active {
        background: #0B2A6F;
        color: #FFFFFF;
        border-color: #0B2A6F;
        box-shadow: 0 6px 16px rgba(11, 42, 111, 0.22);
      }
      .ts-exec-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
      }
      .ts-exec-card {
        display: flex;
        flex-direction: column;
        background: #FFFFFF;
        border: 1px solid rgba(11, 42, 111, 0.10);
        border-radius: 16px;
        padding: 22px 22px 20px;
        box-shadow: 0 8px 24px rgba(11, 42, 111, 0.05);
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
      }
      .ts-exec-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #0B2A6F 0%, #2B8CE3 65%, #1BA3DC 100%);
      }
      .ts-exec-card[data-cat="solar"]::before {
        background: linear-gradient(90deg, #2E9E47 0%, #1BA3DC 65%, #F5C518 100%);
      }
      .ts-exec-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 36px rgba(11, 42, 111, 0.11);
      }
      .ts-exec-card.is-hidden { display: none; }
      .ts-exec-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 12px;
      }
      .ts-exec-sector {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #2B8CE3;
        background: #EEF5FC;
        padding: 4px 10px;
        border-radius: 6px;
      }
      .ts-exec-card[data-cat="solar"] .ts-exec-sector {
        color: #1F7A34;
        background: #EAF7ED;
      }
      .ts-exec-loc {
        font-size: 11.5px;
        font-weight: 600;
        color: #60728E;
      }
      .ts-exec-card h3 {
        font-size: 17.5px;
        font-weight: 800;
        color: #0B2A6F;
        margin: 0 0 8px;
        line-height: 1.3;
      }
      .ts-exec-card p {
        font-size: 13.5px;
        line-height: 1.58;
        color: #3E4F6B;
        margin: 0 0 16px;
        flex: 1;
      }
      .ts-exec-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid rgba(11, 42, 111, 0.09);
        font-size: 12px;
        font-weight: 700;
        color: #0B2A6F;
      }
      .ts-exec-oem-pill {
        background: #0B2A6F;
        color: #FFFFFF;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
      }

      /* 3. Growth & Trajectory Split (2007-2024 + ₹30.62 Cr Chart) */
      .ts-growth-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 44px;
        align-items: center;
      }
      .ts-timeline {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
      }
      .ts-ms-item {
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 12px;
        padding: 15px 16px;
      }
      .ts-ms-year {
        display: inline-block;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.1em;
        color: #F5C518;
        margin-bottom: 5px;
      }
      .ts-ms-item p {
        margin: 0;
        font-size: 13px;
        line-height: 1.5;
        color: rgba(255, 255, 255, 0.88);
      }
      .ts-rev-card {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(43, 140, 227, 0.42);
        border-radius: 18px;
        padding: 28px 26px 24px;
        backdrop-filter: blur(8px);
      }
      .ts-rev-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-bottom: 22px;
      }
      .ts-rev-big {
        font-size: 32px;
        font-weight: 800;
        color: #F5C518;
        letter-spacing: -0.02em;
      }
      .ts-rev-sub {
        font-size: 12px;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.78);
        text-transform: uppercase;
        letter-spacing: 0.1em;
      }
      .ts-rev-bars {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        align-items: end;
        height: 190px;
        padding-top: 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.18);
      }
      .ts-rev-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        height: 100%;
        gap: 8px;
      }
      .ts-rev-val {
        font-size: 11.5px;
        font-weight: 800;
        color: #FFFFFF;
      }
      .ts-rev-bar {
        width: 100%;
        max-width: 44px;
        border-radius: 8px 8px 0 0;
        background: linear-gradient(180deg, #2B8CE3 0%, #1BA3DC 100%);
      }
      .ts-rev-col.peak .ts-rev-bar {
        background: linear-gradient(180deg, #F5C518 0%, #D9A212 100%);
        box-shadow: 0 0 20px rgba(245, 197, 24, 0.35);
      }
      .ts-rev-col.peak .ts-rev-val { color: #F5C518; }
      .ts-rev-labels {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-top: 10px;
        text-align: center;
        font-size: 11.5px;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.76);
      }
      .ts-hubs-strip {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        display: flex;
        flex-wrap: wrap;
        gap: 8px 18px;
        font-size: 12px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.85);
      }

      /* 4. 5 R's of Sustainability + Portable Solar Water Purifier */
      .ts-5r-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 14px;
        margin-bottom: 32px;
      }
      .ts-5r-pill {
        background: #F7FAFE;
        border: 1px solid rgba(46, 158, 71, 0.25);
        border-radius: 14px;
        padding: 18px 16px;
        text-align: center;
      }
      .ts-5r-letter {
        width: 38px;
        height: 38px;
        margin: 0 auto 10px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2E9E47, #1BA3DC);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 15px;
      }
      .ts-5r-pill h4 {
        margin: 0 0 6px;
        font-size: 15px;
        font-weight: 800;
        color: #0B2A6F;
      }
      .ts-5r-pill p {
        margin: 0;
        font-size: 12.5px;
        line-height: 1.48;
        color: #4A5B75;
      }
      .ts-innov-callout {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        background: linear-gradient(135deg, #EEF5FC 0%, #FFFFFF 60%, #EAF7ED 100%);
        border: 1px solid rgba(11, 42, 111, 0.14);
        border-left: 5px solid #2E9E47;
        border-radius: 16px;
        padding: 26px 28px;
      }
      .ts-innov-callout h3 {
        margin: 4px 0 8px;
        font-size: 20px;
        font-weight: 800;
        color: #0B2A6F;
      }
      .ts-innov-callout p {
        margin: 0;
        font-size: 14px;
        line-height: 1.6;
        color: #3E4F6B;
        max-width: 66ch;
      }
      .ts-ppt-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 10px;
        background: #0B2A6F;
        color: #FFFFFF !important;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none !important;
        box-shadow: 0 8px 20px rgba(11, 42, 111, 0.22);
        transition: background 0.18s ease, transform 0.18s ease;
        white-space: nowrap;
      }
      .ts-ppt-cta:hover {
        background: #2B8CE3;
        transform: translateY(-1px);
      }

      @media (max-width: 1060px) {
        .ts-s2s-flow, .ts-5r-grid { grid-template-columns: repeat(2, 1fr); }
        .ts-exec-grid { grid-template-columns: repeat(2, 1fr); }
        .ts-growth-grid { grid-template-columns: 1fr; }
      }
      @media (max-width: 680px) {
        .ts-s2s-flow, .ts-5r-grid, .ts-exec-grid, .ts-timeline { grid-template-columns: 1fr; }
        .ts-ppt-bg-white, .ts-ppt-bg-ice, .ts-ppt-bg-navy { padding: 52px 0; }
      }
    </style>
    <?php
}, 99);

add_action('wp_footer', function () {
    if (is_admin() || !(is_front_page() || is_home())) {
        return;
    }
    ?>
    <template id="ts-ppt-showcase-tpl">
      <div id="ts-ppt-brand-showcase" class="ts-ppt-wrap">

        <!-- BAND 1: Source to Solution Architecture -->
        <section class="ts-ppt-bg-white" aria-label="Source to Solution Engineering">
          <div class="ts-ppt-container">
            <div class="ts-ppt-eyebrow">
              <span>Solution Provider &middot; Pumping, Treatment &amp; Power Transmission</span>
              <span class="ts-ppt-eyebrow-chevrons">&gt;&gt;&gt;&gt;&gt;</span>
            </div>
            <h2 class="ts-ppt-h2">Engineered From Source to Solution</h2>
            <p class="ts-ppt-lead">
              Every industrial plant, campus, and rural water network faces unique hydraulic and process realities. Techno Services Engineering Systems Pvt. Ltd. engineers complete end-to-end systems—combining authorized global OEMs with on-site commissioning and lifecycle support.
            </p>
            <div class="ts-s2s-flow">
              <div class="ts-s2s-card">
                <div class="ts-s2s-step"><span class="ts-s2s-num">01</span><span class="ts-s2s-arrow">&gt;</span></div>
                <h3>Intake</h3>
                <p>Floating barge-mounted river intake, auto-priming diesel pump sets, and raw-water abstraction engineered for fluctuating Eastern India river levels.</p>
                <div class="ts-s2s-oem">SAM Turbo &middot; Aqua Machineries &middot; Greaves</div>
              </div>
              <div class="ts-s2s-card">
                <div class="ts-s2s-step"><span class="ts-s2s-num">02</span><span class="ts-s2s-arrow">&gt;</span></div>
                <h3>Treatment</h3>
                <p>High-recovery RO, WTP, ZLD, large-scale CPCB-compliant ETP/STP plants, and solar-powered community water purification systems.</p>
                <div class="ts-s2s-oem">Ion Exchange &middot; Maheshtala Solar Works</div>
              </div>
              <div class="ts-s2s-card">
                <div class="ts-s2s-step"><span class="ts-s2s-num">03</span><span class="ts-s2s-arrow">&gt;</span></div>
                <h3>Transfer</h3>
                <p>IE5 hydro-pneumatic boosters, HVAC chilled-water loops, fire-fighting packages, and HT/LT power transmission drives.</p>
                <div class="ts-s2s-oem">Grundfos &middot; Bharat Bijlee &middot; WEG &middot; Premium</div>
              </div>
              <div class="ts-s2s-card">
                <div class="ts-s2s-step"><span class="ts-s2s-num">04</span><span class="ts-s2s-arrow">&gt;</span></div>
                <h3>Drainage</h3>
                <p>Pontoon-mounted high-head HT submersible mine de-watering up to 650 HP and high-chrome abrasive slurry handling.</p>
                <div class="ts-s2s-oem">Aqua Machineries &middot; SAM Turbo</div>
              </div>
              <div class="ts-s2s-card">
                <div class="ts-s2s-step"><span class="ts-s2s-num">05</span><span class="ts-s2s-arrow">&gt;</span></div>
                <h3>Rain Water Harvesting</h3>
                <p>Integrated catchment, solar pumping, and water-reuse loops built around our 5 R&rsquo;s of Sustainability for campuses and communities.</p>
                <div class="ts-s2s-oem">Techno Services Renewable Vertical</div>
              </div>
            </div>
          </div>
        </section>

        <!-- BAND 2: Verified Flagship Executions -->
        <section class="ts-ppt-bg-ice" aria-label="Verified Flagship Installations">
          <div class="ts-ppt-container">
            <div class="ts-ppt-eyebrow">
              <span>Proven Execution Across Eastern &amp; North-East India</span>
              <span class="ts-ppt-eyebrow-chevrons">&gt;&gt;&gt;&gt;&gt;</span>
            </div>
            <h2 class="ts-ppt-h2">Notable Commissioned Installations</h2>
            <p class="ts-ppt-lead">
              Verified field execution across mining, oil &amp; gas, defence, IT campuses, hospitality, real estate, and rural solar potable water infrastructure.
            </p>

            <div class="ts-exec-filters" id="tsPptFilters" role="tablist">
              <button type="button" class="ts-exec-tab active" data-filter="all">All Executions (9)</button>
              <button type="button" class="ts-exec-tab" data-filter="heavy">Mining &amp; Oil/Gas</button>
              <button type="button" class="ts-exec-tab" data-filter="commercial">Commercial &amp; IT</button>
              <button type="button" class="ts-exec-tab" data-filter="water">Water &amp; Defence</button>
              <button type="button" class="ts-exec-tab" data-filter="solar">Solar &amp; Rural</button>
            </div>

            <div class="ts-exec-grid" id="tsPptExecGrid">
              <article class="ts-exec-card" data-cat="heavy">
                <div class="ts-exec-meta"><span class="ts-exec-sector">Mining</span><span class="ts-exec-loc">West Bokaro, Jharkhand</span></div>
                <h3>Tata Steel &mdash; Mine De-Watering</h3>
                <p>Engineered and commissioned a complete pontoon-mounted open-cast mine de-watering system powered by a 650 HP HT Submersible pump.</p>
                <div class="ts-exec-footer"><span>650 HP HT Submersible</span><span class="ts-exec-oem-pill">Aqua Machineries</span></div>
              </article>

              <article class="ts-exec-card" data-cat="heavy">
                <div class="ts-exec-meta"><span class="ts-exec-sector">Oil &amp; Gas</span><span class="ts-exec-loc">Guwahati, Assam</span></div>
                <h3>Indian Oil Corporation Ltd. (IOCL)</h3>
                <p>Barge-mounted river intake pumping installation driven by a 485 HP diesel engine pump set with auto-priming for seasonal river swings.</p>
                <div class="ts-exec-footer"><span>485 HP Auto-Priming</span><span class="ts-exec-oem-pill">SAM Turbo &amp; Greaves</span></div>
              </article>

              <article class="ts-exec-card" data-cat="commercial">
                <div class="ts-exec-meta"><span class="ts-exec-sector">Hospitality</span><span class="ts-exec-loc">Kolkata, WB</span></div>
                <h3>ITC Sonar &mdash; Hydro-Pneumatic System</h3>
                <p>Energy-efficient automated hydro-pneumatic water distribution system engineered with IE5 motor technology for five-star reliability.</p>
                <div class="ts-exec-footer"><span>IE5 Motor Booster</span><span class="ts-exec-oem-pill">Grundfos</span></div>
              </article>

              <article class="ts-exec-card" data-cat="commercial">
                <div class="ts-exec-meta"><span class="ts-exec-sector">IT SEZ &amp; Data</span><span class="ts-exec-loc">New Town, Kolkata</span></div>
                <h3>Infosys Business Center</h3>
                <p>Complete HVAC chilled-water and PHE pumping systems engineered and commissioned for continuous mission-critical campus demand.</p>
                <div class="ts-exec-footer"><span>HVAC &amp; PHE Systems</span><span class="ts-exec-oem-pill">Grundfos</span></div>
              </article>

              <article class="ts-exec-card" data-cat="commercial">
                <div class="ts-exec-meta"><span class="ts-exec-sector">Infra &amp; Education</span><span class="ts-exec-loc">Taratala, Kolkata</span></div>
                <h3>RPSG K12 School</h3>
                <p>Integrated HVAC, Fire-fighting, and PHE pumping infrastructure commissioned for modern institutional campus operations.</p>
                <div class="ts-exec-footer"><span>HVAC, Fire &amp; PHE</span><span class="ts-exec-oem-pill">Grundfos</span></div>
              </article>

              <article class="ts-exec-card" data-cat="water">
                <div class="ts-exec-meta"><span class="ts-exec-sector">Defence (MES)</span><span class="ts-exec-loc">Panagarh, WB</span></div>
                <h3>Military Engineering Service</h3>
                <p>Commissioned a high-capacity 1,200 KLD Sewage Treatment Plant engineered for reliable military station compliance and water reuse.</p>
                <div class="ts-exec-footer"><span>1,200 KLD STP</span><span class="ts-exec-oem-pill">Ion Exchange</span></div>
              </article>

              <article class="ts-exec-card" data-cat="water">
                <div class="ts-exec-meta"><span class="ts-exec-sector">Real Estate</span><span class="ts-exec-loc">Maheshtala, Kolkata</span></div>
                <h3>Hiland Greens Township</h3>
                <p>40 m&sup3;/hr Water Treatment Plant delivering consistent treated domestic supply for large-scale residential living.</p>
                <div class="ts-exec-footer"><span>40 m&sup3;/hr WTP</span><span class="ts-exec-oem-pill">Ion Exchange</span></div>
              </article>

              <article class="ts-exec-card" data-cat="solar">
                <div class="ts-exec-meta"><span class="ts-exec-sector">Rural Solar Water</span><span class="ts-exec-loc">Paruldanga, Bolpur</span></div>
                <h3>Community Solar Water Scheme</h3>
                <p>Integrated rainwater harvesting, Solar PV pumping, and solar purification executed with DST Govt. of India, NBIRT &amp; Visva-Bharati.</p>
                <div class="ts-exec-footer"><span>DST / NBIRT Project</span><span class="ts-exec-oem-pill">Techno Renewable</span></div>
              </article>

              <article class="ts-exec-card" data-cat="solar">
                <div class="ts-exec-meta"><span class="ts-exec-sector">North-East Innovation</span><span class="ts-exec-loc">Ambassa, Tripura</span></div>
                <h3>Seasonal TDS Control Solar Plant</h3>
                <p>First-of-its-kind solar-powered potable water system in India featuring manual seasonal TDS variation control for remote communities.</p>
                <div class="ts-exec-footer"><span>1st of Its Kind in India</span><span class="ts-exec-oem-pill">Techno Renewable</span></div>
              </article>
            </div>
          </div>
        </section>

        <!-- BAND 3: 2007-2024 Journey & Revenue Scale -->
        <section class="ts-ppt-bg-navy" aria-label="Company Journey and Revenue Scale">
          <div class="ts-ppt-container">
            <div class="ts-growth-grid">
              <div>
                <div class="ts-ppt-eyebrow">
                  <span>19+ Years of Engineering Credibility</span>
                  <span class="ts-ppt-eyebrow-chevrons">&gt;&gt;&gt;&gt;&gt;</span>
                </div>
                <h2 class="ts-ppt-h2">Built on Field Execution Since 2007</h2>
                <p class="ts-ppt-lead">
                  Founded by Mr. Nilanjan Das, Techno Services Engineering Systems Pvt. Ltd. has grown from specialized industrial pumping into a multi-vertical fluid, treatment, power-transmission, and solar water engineering organization.
                </p>
                <div class="ts-timeline">
                  <div class="ts-ms-item"><span class="ts-ms-year">2007 &ndash; 2009</span><p>Founded in 2007 and incorporated as Techno Services Engineering Systems Pvt. Ltd. in 2009.</p></div>
                  <div class="ts-ms-item"><span class="ts-ms-year">2015 &ndash; 2016</span><p>Launched Treatment &amp; Pumping Automation vertical; achieved Tata Steel HT Submersible breakthrough.</p></div>
                  <div class="ts-ms-item"><span class="ts-ms-year">2018</span><p>Opened Guwahati Branch to serve Assam and North-East India refineries, defence &amp; utilities.</p></div>
                  <div class="ts-ms-item"><span class="ts-ms-year">2022 &ndash; 2024</span><p>Commissioned Maheshtala Renewable Energy factory and crossed ₹30 Cr annual revenue in FY24.</p></div>
                </div>
              </div>

              <div class="ts-rev-card">
                <div class="ts-rev-head">
                  <div>
                    <div class="ts-rev-sub">Revenue Growth Trajectory</div>
                    <div class="ts-rev-big">&#8377;30.62 Cr</div>
                  </div>
                  <span class="ts-rev-sub" style="color:#F5C518;">2.4x Growth (FY20&ndash;24)</span>
                </div>
                <div class="ts-rev-bars" aria-label="Revenue growth from FY 2019-20 to FY 2023-24">
                  <div class="ts-rev-col"><span class="ts-rev-val">12.51</span><div class="ts-rev-bar" style="height:41%;"></div></div>
                  <div class="ts-rev-col"><span class="ts-rev-val">14.43</span><div class="ts-rev-bar" style="height:47%;"></div></div>
                  <div class="ts-rev-col"><span class="ts-rev-val">22.29</span><div class="ts-rev-bar" style="height:73%;"></div></div>
                  <div class="ts-rev-col"><span class="ts-rev-val">26.90</span><div class="ts-rev-bar" style="height:88%;"></div></div>
                  <div class="ts-rev-col peak"><span class="ts-rev-val">30.62</span><div class="ts-rev-bar" style="height:100%;"></div></div>
                </div>
                <div class="ts-rev-labels">
                  <span>FY20</span><span>FY21</span><span>FY22</span><span>FY23</span><span style="color:#F5C518;">FY24</span>
                </div>
                <div class="ts-hubs-strip">
                  <span>&#9679; Kolkata Headquarters</span>
                  <span>&#9679; Guwahati Branch</span>
                  <span>&#9679; Maheshtala Works</span>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- BAND 4: 5 R's of Sustainability & Renewable Innovation -->
        <section class="ts-ppt-bg-white" aria-label="5 R's of Sustainability">
          <div class="ts-ppt-container">
            <div class="ts-ppt-eyebrow">
              <span>Sustainability Framework</span>
              <span class="ts-ppt-eyebrow-chevrons">&gt;&gt;&gt;&gt;&gt;</span>
            </div>
            <h2 class="ts-ppt-h2">Guided by the 5 R&rsquo;s of Water &amp; Energy Stewardship</h2>
            <div class="ts-5r-grid">
              <div class="ts-5r-pill"><div class="ts-5r-letter">R</div><h4>Respect</h4><p>Treating every freshwater source as a finite asset through responsible intake engineering.</p></div>
              <div class="ts-5r-pill"><div class="ts-5r-letter">R</div><h4>Reduce</h4><p>Cutting specific power bills via on-site ultrasonic pumping audits and IE5 drives.</p></div>
              <div class="ts-5r-pill"><div class="ts-5r-letter">R</div><h4>Reuse</h4><p>Turning treated STP/ETP effluent into cooling, flushing, and landscaping water.</p></div>
              <div class="ts-5r-pill"><div class="ts-5r-letter">R</div><h4>Recycle</h4><p>High-recovery RO and ZLD plant architectures minimizing industrial discharge.</p></div>
              <div class="ts-5r-pill"><div class="ts-5r-letter">R</div><h4>Replenish</h4><p>Community rainwater harvesting and solar potable water across rural Eastern India.</p></div>
            </div>

            <div class="ts-innov-callout">
              <div>
                <div class="ts-ppt-eyebrow" style="color:#1F7A34;margin-bottom:4px;">In-House Renewable Innovation &middot; Maheshtala Works</div>
                <h3>Solar Water Purification &amp; Portable Solar Water Purifier</h3>
                <p>Built in Kolkata for grid-free rural communities, disaster-relief deployment, and remote project sites—engineered for clean, reliable potable water without diesel dependency. Every industrial or community system is sized individually by our engineers.</p>
              </div>
              <a class="ts-ppt-cta" href="/contact/">Discuss Your Site Requirements &rarr;</a>
            </div>
          </div>
        </section>

      </div>
    </template>

    <script id="ts-ppt-showcase-js">
      (function () {
        var tpl = document.getElementById('ts-ppt-showcase-tpl');
        if (!tpl) return;

        var hero = document.querySelector('.ts-hero, main > section:first-of-type, section');
        if (hero && hero.parentNode) {
          hero.parentNode.insertBefore(tpl.content.cloneNode(true), hero.nextSibling);
        } else {
          var main = document.querySelector('main, #content') || document.body;
          main.appendChild(tpl.content.cloneNode(true));
        }

        // Interactive sector filters
        var filterBar = document.getElementById('tsPptFilters');
        var grid = document.getElementById('tsPptExecGrid');
        if (filterBar && grid) {
          filterBar.addEventListener('click', function (e) {
            var btn = e.target.closest('.ts-exec-tab');
            if (!btn) return;
            var cat = btn.getAttribute('data-filter');
            filterBar.querySelectorAll('.ts-exec-tab').forEach(function (b) {
              b.classList.toggle('active', b === btn);
            });
            grid.querySelectorAll('.ts-exec-card').forEach(function (card) {
              var match = cat === 'all' || card.getAttribute('data-cat') === cat;
              card.classList.toggle('is-hidden', !match);
            });
          });
        }
      })();
    </script>
    <?php
}, 90);

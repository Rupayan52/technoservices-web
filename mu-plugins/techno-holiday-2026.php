<?php
/**
 * Plugin Name: Techno Services — Grand Luxury Christmas 2026 Takeover (Auto-Expiring)
 * Description: Photorealistic frosted spruce garland arch, architectural evening gala hero & inner-page finale, royal-navy velvet wreath concierge dock, and 3-layer bokeh snowfall across every page. Auto-disables after Dec 31, 2026 23:59:59 IST.
 */

if (!defined('ABSPATH')) {
    exit;
}

function ts_is_christmas_2026_active(): bool {
    try {
        $tz  = new DateTimeZone('Asia/Kolkata');
        $now = new DateTimeImmutable('now', $tz);
        $end = new DateTimeImmutable('2026-12-31 23:59:59', $tz);
        return $now <= $end;
    } catch (Exception $e) {
        return false;
    }
}

add_action('wp_head', function () {
    if (is_admin() || !ts_is_christmas_2026_active()) {
        return;
    }
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,500;1,600&display=swap" />
    <style id="ts-xmas-luxury-2026-css">
      :root {
        --tsg-navy: #0B2A6F;
        --tsg-midnight: #05122E;
        --tsg-gold: #E4B95B;
        --tsg-gold-bright: #FCE6A6;
        --tsg-gold-deep: #A67422;
        --tsg-emerald: #0D3D2E;
        --tsg-azure: #2B8CE3;
        --tsg-snow: #FFFFFF;
      }

      /* 1. Sitewide Luxury Champagne-Gold & Frosted Polish */
      ::selection {
        background: #0B2A6F;
        color: #FCE6A6;
      }
      header.site-header, .ts-header, #masthead {
        border-bottom: 1px solid rgba(228, 185, 91, 0.45) !important;
        box-shadow: 0 10px 34px rgba(5, 18, 46, 0.10) !important;
      }
      .ts-s2s-card, .ts-exec-card, .ts-5r-pill, .ts-innov-callout {
        border-color: rgba(228, 185, 91, 0.34) !important;
        box-shadow: 0 12px 32px rgba(5, 18, 46, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.96) !important;
      }
      .ts-s2s-card:hover, .ts-exec-card:hover {
        border-color: rgba(228, 185, 91, 0.85) !important;
        box-shadow: 0 22px 44px rgba(5, 18, 46, 0.14), 0 0 22px rgba(228, 185, 91, 0.18) !important;
      }

      /* 2. Top Gold Foil Line + Frosted Garland Hanging Cleanly Below Header */
      #tsg-top-foil {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        z-index: 99996;
        pointer-events: none;
        background: linear-gradient(90deg, #071D4E 0%, #C6904D 22%, #FCE6A6 50%, #C6904D 78%, #071D4E 100%);
        background-size: 200% 100%;
        animation: tsgFoil 8s linear infinite;
      }
      @keyframes tsgFoil {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
      }
      #tsg-garland-wrap {
        position: absolute;
        top: var(--tsg-header-h, 112px);
        left: 0;
        right: 0;
        z-index: 28;
        pointer-events: none;
        overflow: hidden;
      }
      .tsg-garland-img {
        display: block;
        width: 102%;
        max-width: none;
        margin-left: -1%;
        margin-top: -12px;
        max-height: 98px;
        object-fit: cover;
        object-position: top center;
        filter: drop-shadow(0 12px 18px rgba(5, 18, 46, 0.38));
        opacity: 0.97;
      }

      /* 3. Full-Viewport 3-Layer Snowfall & Warm Bokeh Canvas */
      #tsg-snow-canvas {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 99945;
      }
      body.tsg-fx-paused #tsg-snow-canvas { opacity: 0; transition: opacity 0.3s ease; }

      /* 4. Homepage Grand Architectural Gala Showcase & Inner-Page Finale */
      .tsg-gala-section {
        position: relative;
        z-index: 42;
        min-height: 540px;
        display: flex;
        align-items: center;
        background-color: #05122E;
        background-position: right center;
        background-size: cover;
        background-repeat: no-repeat;
        color: #FFFFFF;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        overflow: hidden;
        border-top: 2px solid rgba(228, 185, 91, 0.65);
        border-bottom: 2px solid rgba(228, 185, 91, 0.65);
      }
      .tsg-gala-section.tsg-inner-finale {
        min-height: 460px;
      }
      .tsg-gala-scrim {
        position: absolute;
        inset: 0;
        background:
          linear-gradient(92deg, rgba(4, 14, 38, 0.92) 0%, rgba(7, 25, 64, 0.80) 44%, rgba(7, 25, 64, 0.28) 72%, rgba(4, 14, 38, 0.14) 100%),
          radial-gradient(circle at 20% 20%, rgba(228, 185, 91, 0.16), transparent 52%);
        pointer-events: none;
      }
      .tsg-gala-inner {
        position: relative;
        z-index: 3;
        width: 100%;
        max-width: 1220px;
        margin: 0 auto;
        padding: 78px 24px 72px;
        display: grid;
        grid-template-columns: minmax(0, 620px) 1fr;
        gap: 32px;
        align-items: center;
      }
      .tsg-gala-glass {
        padding: 36px 38px;
        border-radius: 20px;
        background: rgba(6, 20, 52, 0.62);
        border: 1px solid rgba(228, 185, 91, 0.45);
        box-shadow: 0 28px 70px rgba(2, 8, 24, 0.56), inset 0 1px 0 rgba(252, 230, 166, 0.28);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
      }
      .tsg-eyebrow-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
      }
      .tsg-mini-wreath {
        width: 44px;
        height: 44px;
        object-fit: contain;
        filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.45));
      }
      .tsg-eyebrow {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: #FCE6A6;
      }
      .tsg-gala-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: clamp(34px, 4.2vw, 56px);
        font-weight: 700;
        line-height: 1.06;
        margin: 0 0 16px;
        color: #FFFFFF;
        letter-spacing: -0.01em;
      }
      .tsg-gold-foil {
        background: linear-gradient(120deg, #C6904D 0%, #FFF1C2 48%, #DFB15B 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        font-style: italic;
      }
      .tsg-gala-copy {
        font-size: 15px;
        line-height: 1.72;
        color: rgba(239, 245, 255, 0.88);
        margin: 0 0 24px;
      }
      .tsg-countdown {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 26px;
      }
      .tsg-cd-unit {
        min-width: 72px;
        padding: 10px 12px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(228, 185, 91, 0.36);
        text-align: center;
      }
      .tsg-cd-num {
        display: block;
        font-size: 22px;
        font-weight: 800;
        color: #FCE6A6;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
      }
      .tsg-cd-lbl {
        display: block;
        margin-top: 3px;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: rgba(235, 244, 255, 0.72);
      }
      .tsg-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
      }
      .tsg-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 24px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 800;
        letter-spacing: 0.02em;
        text-decoration: none !important;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
      }
      .tsg-btn-gold {
        background: linear-gradient(135deg, #C6904D 0%, #FCE6A6 55%, #D9A443 100%);
        color: #061434 !important;
        border: none;
        box-shadow: 0 12px 28px rgba(228, 185, 91, 0.34);
      }
      .tsg-btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 34px rgba(228, 185, 91, 0.50);
      }
      .tsg-btn-outline {
        background: rgba(255, 255, 255, 0.09);
        color: #FFFFFF !important;
        border: 1px solid rgba(252, 230, 166, 0.45);
      }
      .tsg-btn-outline:hover {
        background: rgba(255, 255, 255, 0.18);
      }

      /* 5. Right-Edge Photorealistic Wreath Concierge Dock (Zero Collision) */
      #tsg-dock {
        position: fixed;
        right: 12px;
        top: 52%;
        transform: translateY(-50%);
        z-index: 99970;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
      }
      .tsg-wreath-btn {
        width: 68px;
        height: 68px;
        padding: 4px;
        border-radius: 50%;
        border: 1.5px solid rgba(228, 185, 91, 0.72);
        background: radial-gradient(circle, rgba(11, 42, 111, 0.92), rgba(5, 18, 46, 0.96));
        box-shadow: 0 14px 34px rgba(5, 18, 46, 0.45), 0 0 20px rgba(228, 185, 91, 0.28);
        cursor: pointer;
        position: relative;
        transition: transform 0.24s ease, box-shadow 0.24s ease;
      }
      .tsg-wreath-btn:hover {
        transform: scale(1.08);
        box-shadow: 0 18px 40px rgba(5, 18, 46, 0.55), 0 0 28px rgba(252, 230, 166, 0.45);
      }
      .tsg-wreath-btn img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
      }
      .tsg-dock-pill {
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(6, 20, 52, 0.92);
        border: 1px solid rgba(228, 185, 91, 0.55);
        color: #FCE6A6;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        white-space: nowrap;
        box-shadow: 0 8px 18px rgba(5, 18, 46, 0.34);
        cursor: pointer;
      }
      .tsg-fx-btn {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(228, 185, 91, 0.45);
        background: rgba(6, 20, 52, 0.88);
        color: #FCE6A6;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px rgba(5, 18, 46, 0.34);
      }
      .tsg-fx-btn:hover { background: #0B2A6F; }

      /* 6. Widescreen 2-Column Executive Holiday Gala Modal */
      #tsg-modal {
        position: fixed;
        inset: 0;
        z-index: 999999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(4, 14, 38, 0.86);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
      }
      #tsg-modal.open { display: flex; }
      .tsg-modal-shell {
        position: relative;
        width: 100%;
        max-width: 920px;
        max-height: 92vh;
        overflow-y: auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-radius: 22px;
        background: linear-gradient(145deg, #071A45 0%, #0B2A6F 55%, #05122E 100%);
        border: 1.5px solid rgba(228, 185, 91, 0.65);
        box-shadow: 0 40px 100px rgba(0, 0, 0, 0.72);
        color: #FFFFFF;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      }
      .tsg-modal-media {
        background: #040E26;
        display: flex;
        align-items: center;
        justify-content: center;
        border-right: 1px solid rgba(228, 185, 91, 0.32);
      }
      .tsg-modal-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
      }
      .tsg-modal-body {
        padding: 38px 34px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
      }
      .tsg-modal-wreath {
        width: 66px;
        height: 66px;
        object-fit: contain;
        margin-bottom: 12px;
        filter: drop-shadow(0 8px 16px rgba(0, 0, 0, 0.45));
      }
      .tsg-modal-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-size: 36px;
        font-weight: 700;
        line-height: 1.1;
        margin: 6px 0 14px;
        color: #FFFFFF;
      }
      .tsg-modal-copy {
        font-size: 14.5px;
        line-height: 1.68;
        color: rgba(235, 244, 255, 0.86);
        margin: 0 0 18px;
      }
      .tsg-modal-sig {
        font-size: 12.5px;
        font-weight: 800;
        color: #FCE6A6;
        padding-top: 14px;
        margin-bottom: 22px;
        border-top: 1px solid rgba(228, 185, 91, 0.28);
      }
      .tsg-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 5;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(228, 185, 91, 0.55);
        background: rgba(4, 14, 38, 0.85);
        color: #FCE6A6;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .tsg-modal-close:hover { background: #E4B95B; color: #05122E; }

      @media (max-width: 920px) {
        .tsg-garland-img { max-height: 60px; margin-top: -8px; }
        .tsg-gala-inner, .tsg-modal-shell { grid-template-columns: 1fr; }
        .tsg-gala-glass { padding: 26px 22px; }
        .tsg-gala-section { background-position: center center; }
        .tsg-modal-media { border-right: none; border-bottom: 1px solid rgba(228, 185, 91, 0.32); }
        .tsg-modal-body { padding: 26px 22px; }
        .tsg-wreath-btn { width: 54px; height: 54px; }
      }
      @media (prefers-reduced-motion: reduce) {
        #tsg-snow-canvas, #tsg-top-foil { animation: none !important; }
        #tsg-snow-canvas { display: none !important; }
      }
    </style>
    <?php
}, 99);

add_action('wp_footer', function () {
    if (is_admin() || !ts_is_christmas_2026_active()) {
        return;
    }
    $base       = 'https://www.technoservicesengineering.com/wp-content/uploads/ts-holiday/';
    $garland    = $base . 'garland-2026.png';
    $gala_hero  = $base . 'gala-hero-2026.jpg';
    $wreath     = $base . 'wreath-2026.png';
    $flyer_card = $base . 'christmas-2026.png';
    $is_home    = is_front_page() || is_home();
    ?>
    <!-- Top Animated Champagne-Gold Hairline -->
    <div id="tsg-top-foil" aria-hidden="true"></div>

    <!-- Photorealistic Frosted Garland Arch (Anchored Below Header) -->
    <div id="tsg-garland-wrap" aria-hidden="true">
      <img class="tsg-garland-img" src="<?php echo esc_url($garland); ?>" alt="" decoding="async" />
    </div>

    <!-- 3-Layer Depth-of-Field Bokeh & Crystal Snowfall Canvas -->
    <canvas id="tsg-snow-canvas" aria-hidden="true"></canvas>

    <!-- Grand Architectural Gala Section Template (Top of Homepage / Above Footer on Inner Pages) -->
    <template id="tsg-gala-tpl">
      <section class="tsg-gala-section <?php echo $is_home ? '' : 'tsg-inner-finale'; ?>" style="background-image:url('<?php echo esc_url($gala_hero); ?>');" aria-label="Season's Greetings 2026 — Techno Services Engineering Systems Pvt. Ltd.">
        <div class="tsg-gala-scrim" aria-hidden="true"></div>
        <div class="tsg-gala-inner">
          <div class="tsg-gala-glass">
            <div class="tsg-eyebrow-row">
              <img class="tsg-mini-wreath" src="<?php echo esc_url($wreath); ?>" alt="" />
              <span class="tsg-eyebrow">Season&rsquo;s Greetings &middot; December 2026</span>
            </div>
            <h2 class="tsg-gala-title">Merry Christmas &amp; <span class="tsg-gold-foil">Engineering Excellence</span> Into 2027</h2>
            <p class="tsg-gala-copy">
              Wishing our industrial clients, OEM principals, and engineering partners across Eastern &amp; North-East India a warm, luminous holiday season. Thank you for trusting <strong>Techno Services Engineering Systems Pvt. Ltd.</strong> from Source to Solution throughout 2026.
            </p>
            <div class="tsg-countdown" id="tsgCountdown" aria-label="Countdown to 2027">
              <div class="tsg-cd-unit"><span class="tsg-cd-num" data-u="d">06</span><span class="tsg-cd-lbl">Days</span></div>
              <div class="tsg-cd-unit"><span class="tsg-cd-num" data-u="h">00</span><span class="tsg-cd-lbl">Hours</span></div>
              <div class="tsg-cd-unit"><span class="tsg-cd-num" data-u="m">00</span><span class="tsg-cd-lbl">Mins</span></div>
              <div class="tsg-cd-unit"><span class="tsg-cd-num" data-u="s">00</span><span class="tsg-cd-lbl">Secs</span></div>
            </div>
            <div class="tsg-actions">
              <button type="button" class="tsg-btn tsg-btn-gold" id="tsgGalaCardBtn">View Official Holiday Card</button>
              <a class="tsg-btn tsg-btn-outline" href="/contact/">Schedule a 2027 Project Review &rarr;</a>
            </div>
          </div>
          <div aria-hidden="true"></div>
        </div>
      </section>
    </template>

    <!-- Right-Edge Photorealistic Wreath Concierge Dock -->
    <div id="tsg-dock">
      <button type="button" class="tsg-wreath-btn" id="tsgDockWreath" aria-label="Open Official 2026 Christmas Card">
        <img src="<?php echo esc_url($wreath); ?>" alt="Christmas 2026 Greeting" />
      </button>
      <button type="button" class="tsg-dock-pill" id="tsgDockPill">2026 Card</button>
      <button type="button" class="tsg-fx-btn" id="tsgFxToggle" title="Toggle snow effect" aria-label="Toggle snow effect">&#10052;</button>
    </div>

    <!-- 2-Column Executive Greeting Modal -->
    <div id="tsg-modal" role="dialog" aria-modal="true" aria-label="Merry Christmas from Techno Services Engineering Systems Pvt. Ltd.">
      <div class="tsg-modal-shell">
        <button type="button" class="tsg-modal-close" id="tsgModalClose" aria-label="Close">&times;</button>
        <div class="tsg-modal-media">
          <img src="<?php echo esc_url($flyer_card); ?>" alt="Merry Christmas 2026 — Techno Services Engineering Systems Pvt. Ltd." />
        </div>
        <div class="tsg-modal-body">
          <img class="tsg-modal-wreath" src="<?php echo esc_url($wreath); ?>" alt="" />
          <div class="tsg-eyebrow">Official Holiday Greeting &middot; 2026</div>
          <h2 class="tsg-modal-title">Source to Solution &mdash; Ready for 2027</h2>
          <p class="tsg-modal-copy">
            Warm Christmas wishes to every plant head, project consultant, OEM partner, and team member across Eastern &amp; North-East India. Here&rsquo;s to engineering reliable water, pumping, power, and renewable milestones together in 2027.
          </p>
          <div class="tsg-modal-sig">
            Techno Services Engineering Systems Pvt. Ltd.<br/>
            <span style="font-weight:500;color:rgba(235,244,255,0.72);">Kolkata HQ &middot; Guwahati Branch &middot; Maheshtala Works</span>
          </div>
          <div class="tsg-actions">
            <a class="tsg-btn tsg-btn-gold" href="/contact/">Plan 2027 Projects &rarr;</a>
            <a class="tsg-btn tsg-btn-outline" href="<?php echo esc_url($flyer_card); ?>" download="Techno-Services-Christmas-2026.png">Download Card</a>
          </div>
        </div>
      </div>
    </div>

    <script id="ts-xmas-luxury-2026-js">
      (function () {
        var CUTOFF_MS = Date.parse('2026-12-31T23:59:59+05:30');
        var NY_MS = Date.parse('2027-01-01T00:00:00+05:30');
        if (Date.now() > CUTOFF_MS) return;

        // 1. Anchor garland cleanly right below the header bar (never hides menu or dropdowns)
        function syncGarlandUnderHeader() {
          var wrap = document.getElementById('tsg-garland-wrap');
          if (!wrap) return;
          var maxBottom = 0;
          var minHeaderZ = 99999;
          var els = document.querySelectorAll('header, .site-header, .ts-header, #masthead, .ts-topbar, .ts-utility-bar');
          els.forEach(function (el) {
            var r = el.getBoundingClientRect();
            if (r.height > 20 && r.height < 240 && r.top < 140) {
              var b = Math.round(r.bottom + window.scrollY);
              if (window.scrollY === 0 && b > maxBottom) maxBottom = b;
              var z = parseInt(getComputedStyle(el).zIndex, 10);
              if (!isNaN(z) && z > 10 && z < minHeaderZ) minHeaderZ = z;
            }
          });
          if (maxBottom >= 60 && maxBottom <= 220) {
            wrap.style.top = (maxBottom - 6) + 'px';
          }
          if (minHeaderZ < 99999) {
            wrap.style.zIndex = String(Math.max(15, minHeaderZ - 1));
          }
        }
        syncGarlandUnderHeader();
        window.addEventListener('load', syncGarlandUnderHeader);
        window.addEventListener('resize', syncGarlandUnderHeader, { passive: true });

        // 2. Mount Grand Gala Showcase (below hero on homepage, above footer on every inner page)
        var tpl = document.getElementById('tsg-gala-tpl');
        var isHome = <?php echo $is_home ? 'true' : 'false'; ?>;
        if (tpl) {
          if (isHome) {
            var hero = document.querySelector('.ts-hero, main > section:first-of-type, section');
            if (hero && hero.parentNode) {
              hero.parentNode.insertBefore(tpl.content.cloneNode(true), hero.nextSibling);
            } else {
              document.body.appendChild(tpl.content.cloneNode(true));
            }
          } else {
            var footer = document.querySelector('footer.site-footer, .ts-footer, #colophon, footer');
            if (footer && footer.parentNode) {
              footer.parentNode.insertBefore(tpl.content.cloneNode(true), footer);
            } else {
              document.body.appendChild(tpl.content.cloneNode(true));
            }
          }
        }

        // 3. Modal controls
        var modal = document.getElementById('tsg-modal');
        function openModal() { if (modal) modal.classList.add('open'); }
        function closeModal() { if (modal) modal.classList.remove('open'); }
        ['tsgDockWreath', 'tsgDockPill', 'tsgGalaCardBtn'].forEach(function (id) {
          var el = document.getElementById(id);
          if (el) el.addEventListener('click', openModal);
        });
        var closeBtn = document.getElementById('tsgModalClose');
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (modal) modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });

        // 4. Live 2027 IST Countdown
        var cd = document.getElementById('tsgCountdown');
        function tickCountdown() {
          if (!cd) return;
          var diff = Math.max(0, NY_MS - Date.now());
          var vals = {
            d: Math.floor(diff / 86400000),
            h: Math.floor((diff % 86400000) / 3600000),
            m: Math.floor((diff % 3600000) / 60000),
            s: Math.floor((diff % 60000) / 1000)
          };
          Object.keys(vals).forEach(function (k) {
            var el = cd.querySelector('[data-u="' + k + '"]');
            if (el) el.textContent = String(vals[k]).padStart(2, '0');
          });
        }
        tickCountdown();
        setInterval(tickCountdown, 1000);

        // 5. FX Toggle
        var fxBtn = document.getElementById('tsgFxToggle');
        var paused = localStorage.getItem('tsg_2026_paused') === '1';
        function syncFx() {
          document.body.classList.toggle('tsg-fx-paused', paused);
          if (fxBtn) fxBtn.style.opacity = paused ? '0.48' : '1';
        }
        syncFx();
        if (fxBtn) {
          fxBtn.addEventListener('click', function () {
            paused = !paused;
            localStorage.setItem('tsg_2026_paused', paused ? '1' : '0');
            syncFx();
          });
        }

        // 6. 3-Layer Warm Gold Bokeh & Crystal Snowfall Canvas
        var canvas = document.getElementById('tsg-snow-canvas');
        if (canvas && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          var ctx = canvas.getContext('2d');
          var W = 0, H = 0, raf = 0, wind = 0, windTarget = 0;

          function resize() {
            W = canvas.width = window.innerWidth;
            H = canvas.height = window.innerHeight;
          }
          resize();
          window.addEventListener('resize', resize, { passive: true });
          window.addEventListener('mousemove', function (e) {
            windTarget = ((e.clientX / Math.max(1, W)) - 0.5) * 0.85;
          }, { passive: true });

          var count = W < 768 ? 30 : 60;
          var parts = [];
          for (var i = 0; i < count; i++) {
            var type = i % 3; // 0 = bokeh gold orb, 1 = soft snow, 2 = star crystal
            parts.push({
              x: Math.random() * W,
              y: Math.random() * H,
              r: type === 0 ? (2.4 + Math.random() * 3.8) : type === 2 ? (2.8 + Math.random() * 2.2) : (1.3 + Math.random() * 1.9),
              vy: 0.28 + Math.random() * 0.65,
              vx: (Math.random() - 0.5) * 0.3,
              angle: Math.random() * Math.PI * 2,
              spin: (Math.random() - 0.5) * 0.014,
              phase: Math.random() * Math.PI * 2,
              type: type,
              alpha: type === 0 ? (0.18 + Math.random() * 0.26) : (0.38 + Math.random() * 0.45)
            });
          }

          function drawStarFlake(x, y, r, a, alpha) {
            ctx.save();
            ctx.translate(x, y);
            ctx.rotate(a);
            ctx.strokeStyle = 'rgba(255, 255, 255, ' + alpha.toFixed(3) + ')';
            ctx.lineWidth = 1;
            ctx.beginPath();
            for (var k = 0; k < 3; k++) {
              var ang = (k * Math.PI) / 3;
              ctx.moveTo(Math.cos(ang) * -r, Math.sin(ang) * -r);
              ctx.lineTo(Math.cos(ang) * r, Math.sin(ang) * r);
            }
            ctx.stroke();
            ctx.restore();
          }

          function frame() {
            if (!paused) {
              ctx.clearRect(0, 0, W, H);
              wind += (windTarget - wind) * 0.03;
              for (var j = 0; j < parts.length; j++) {
                var p = parts[j];
                p.phase += 0.015;
                p.angle += p.spin;
                p.y += p.vy;
                p.x += p.vx + wind * (p.type === 2 ? 1.0 : 0.45) + Math.sin(p.phase) * 0.25;
                if (p.y > H + 12) { p.y = -12; p.x = Math.random() * W; }
                if (p.x > W + 12) p.x = -12;
                if (p.x < -12) p.x = W + 12;

                if (p.type === 2) {
                  drawStarFlake(p.x, p.y, p.r, p.angle, p.alpha);
                } else if (p.type === 0) {
                  var grad = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.r * 2.2);
                  grad.addColorStop(0, 'rgba(252, 230, 166, ' + p.alpha.toFixed(3) + ')');
                  grad.addColorStop(1, 'rgba(228, 185, 91, 0)');
                  ctx.fillStyle = grad;
                  ctx.beginPath();
                  ctx.arc(p.x, p.y, p.r * 2.2, 0, Math.PI * 2);
                  ctx.fill();
                } else {
                  ctx.fillStyle = 'rgba(240, 247, 255, ' + p.alpha.toFixed(3) + ')';
                  ctx.beginPath();
                  ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                  ctx.fill();
                }
              }
            }
            raf = requestAnimationFrame(frame);
          }

          document.addEventListener('visibilitychange', function () {
            if (document.hidden) cancelAnimationFrame(raf);
            else raf = requestAnimationFrame(frame);
          });
          raf = requestAnimationFrame(frame);
        }
      })();
    </script>
    <?php
}, 99);

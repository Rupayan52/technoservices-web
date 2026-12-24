<?php
/**
 * Plugin Name: Techno Services — Executive Holiday Experience 2026 (Auto-Expiring)
 * Description: Architectural gold hairline, depth-of-field ambient canvas, homepage executive tribute band, right-edge bookmark tab, and 2-column luxury greeting modal. Auto-disables after Dec 31, 2026 23:59:59 IST.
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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" />
    <style id="ts-holiday-2026-css">
      /* 1. Razor-thin champagne gold hairline along top viewport edge */
      #ts-gold-hairline {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        z-index: 99995;
        pointer-events: none;
        background: linear-gradient(90deg, #1b2228 0%, #c6904d 25%, #f5deb3 50%, #c6904d 75%, #1b2228 100%);
        background-size: 200% 100%;
        animation: tsGoldShimmer 7s linear infinite;
      }
      @keyframes tsGoldShimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
      }

      /* 2. Ambient depth-of-field bokeh & frost canvas (sits below menus & modals) */
      #ts-holiday-canvas {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 35;
        opacity: 0.72;
      }

      /* 3. Right-edge architectural bookmark tab (zero collision with header/footer/bottom bars) */
      #ts-holiday-tab {
        position: fixed;
        right: 0;
        top: 52%;
        transform: translateY(-50%);
        z-index: 99960;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 14px 10px;
        writing-mode: vertical-rl;
        text-orientation: mixed;
        background: rgba(18, 24, 30, 0.88);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #f3d8a8;
        border: 1px solid rgba(198, 144, 77, 0.55);
        border-right: none;
        border-radius: 12px 0 0 12px;
        box-shadow: -6px 8px 28px rgba(0, 0, 0, 0.32);
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        cursor: pointer;
        transition: padding-right 0.22s ease, background 0.22s ease, color 0.22s ease, box-shadow 0.22s ease;
      }
      #ts-holiday-tab:hover {
        padding-right: 15px;
        background: rgba(24, 34, 44, 0.96);
        color: #ffffff;
        box-shadow: -8px 10px 34px rgba(198, 144, 77, 0.28);
      }
      #ts-holiday-tab .ts-tab-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #dfb173;
        box-shadow: 0 0 10px #dfb173;
      }

      /* 4. Homepage In-Page Executive Tribute Band */
      #ts-holiday-band {
        position: relative;
        z-index: 45;
        background: radial-gradient(circle at 15% 20%, rgba(46, 87, 117, 0.28), transparent 52%),
                    radial-gradient(circle at 85% 80%, rgba(198, 144, 77, 0.16), transparent 48%),
                    linear-gradient(180deg, #12181e 0%, #172027 50%, #11161b 100%);
        border-top: 1px solid rgba(198, 144, 77, 0.35);
        border-bottom: 1px solid rgba(198, 144, 77, 0.35);
        padding: 64px 20px;
        color: #faf8f4;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        overflow: hidden;
      }
      .ts-band-grid {
        max-width: 1180px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: minmax(280px, 420px) 1fr;
        gap: 48px;
        align-items: center;
      }
      .ts-band-frame {
        position: relative;
        padding: 10px;
        border-radius: 16px;
        background: linear-gradient(145deg, rgba(198, 144, 77, 0.45), rgba(198, 144, 77, 0.08) 55%, rgba(15, 118, 110, 0.35));
        box-shadow: 0 28px 60px rgba(0, 0, 0, 0.55);
      }
      .ts-band-frame img {
        display: block;
        width: 100%;
        height: auto;
        border-radius: 10px;
        cursor: pointer;
        transition: transform 0.35s ease;
      }
      .ts-band-frame:hover img { transform: scale(1.015); }
      .ts-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: #dfb173;
        margin-bottom: 16px;
      }
      .ts-eyebrow::before {
        content: "";
        width: 28px;
        height: 1px;
        background: #c6904d;
      }
      .ts-band-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(28px, 3.2vw, 42px);
        font-weight: 600;
        line-height: 1.18;
        color: #faf8f4;
        margin: 0 0 18px;
        letter-spacing: -0.01em;
      }
      .ts-band-title em {
        font-style: italic;
        color: #e6c28b;
      }
      .ts-band-copy {
        font-size: 15.5px;
        line-height: 1.72;
        color: rgba(250, 248, 244, 0.82);
        margin: 0 0 24px;
        max-width: 58ch;
      }
      .ts-band-hubs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 20px;
        padding: 14px 0;
        margin-bottom: 26px;
        border-top: 1px solid rgba(250, 248, 244, 0.12);
        border-bottom: 1px solid rgba(250, 248, 244, 0.12);
        font-size: 12.5px;
        font-weight: 600;
        letter-spacing: 0.04em;
        color: rgba(250, 248, 244, 0.78);
      }
      .ts-band-hubs span { display: inline-flex; align-items: center; gap: 7px; }
      .ts-band-hubs span::before {
        content: "";
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #c6904d;
      }
      .ts-exec-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
      }
      .ts-exec-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: 0.02em;
        text-decoration: none !important;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
      }
      .ts-exec-btn-primary {
        background: linear-gradient(135deg, #c6904d 0%, #e1b87c 100%);
        color: #12181e !important;
        border: none;
        box-shadow: 0 8px 24px rgba(198, 144, 77, 0.28);
      }
      .ts-exec-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 28px rgba(198, 144, 77, 0.42);
      }
      .ts-exec-btn-secondary {
        background: rgba(250, 248, 244, 0.06);
        color: #faf8f4 !important;
        border: 1px solid rgba(198, 144, 77, 0.45);
      }
      .ts-exec-btn-secondary:hover {
        background: rgba(198, 144, 77, 0.14);
      }

      /* 5. Widescreen 2-Column Executive Modal */
      #ts-holiday-modal {
        position: fixed;
        inset: 0;
        z-index: 999999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(9, 13, 18, 0.84);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
      }
      #ts-holiday-modal.open { display: flex; animation: tsModalFade 0.28s ease; }
      @keyframes tsModalFade {
        from { opacity: 0; }
        to { opacity: 1; }
      }
      .ts-modal-shell {
        position: relative;
        width: 100%;
        max-width: 880px;
        max-height: 92vh;
        overflow-y: auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-radius: 18px;
        background: #141b22;
        border: 1px solid rgba(198, 144, 77, 0.5);
        box-shadow: 0 32px 90px rgba(0, 0, 0, 0.68);
        color: #faf8f4;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      }
      .ts-modal-media {
        background: #0d1217;
        display: flex;
        align-items: center;
        justify-content: center;
        border-right: 1px solid rgba(198, 144, 77, 0.28);
      }
      .ts-modal-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
      }
      .ts-modal-content {
        padding: 36px 34px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: radial-gradient(circle at 90% 10%, rgba(198, 144, 77, 0.12), transparent 55%), #141b22;
      }
      .ts-modal-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 30px;
        line-height: 1.2;
        margin: 0 0 14px;
        color: #faf8f4;
      }
      .ts-modal-copy {
        font-size: 14.5px;
        line-height: 1.68;
        color: rgba(250, 248, 244, 0.82);
        margin: 0 0 20px;
      }
      .ts-modal-sig {
        font-size: 12.5px;
        color: #e6c28b;
        font-weight: 700;
        letter-spacing: 0.04em;
        margin-bottom: 24px;
        padding-top: 14px;
        border-top: 1px solid rgba(250, 248, 244, 0.12);
      }
      .ts-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 5;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid rgba(250, 248, 244, 0.25);
        background: rgba(15, 20, 26, 0.82);
        color: #faf8f4;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.18s ease, border-color 0.18s ease;
      }
      .ts-modal-close:hover {
        background: rgba(198, 144, 77, 0.25);
        border-color: #dfb173;
      }

      @media (max-width: 860px) {
        .ts-band-grid, .ts-modal-shell { grid-template-columns: 1fr; }
        .ts-band-grid { gap: 28px; }
        .ts-modal-media { border-right: none; border-bottom: 1px solid rgba(198, 144, 77, 0.28); }
        .ts-modal-content { padding: 24px 22px; }
        #ts-holiday-band { padding: 44px 16px; }
      }
      @media (prefers-reduced-motion: reduce) {
        #ts-holiday-canvas, #ts-gold-hairline { animation: none !important; }
        #ts-holiday-canvas { display: none !important; }
      }
    </style>
    <?php
}, 99);

add_action('wp_footer', function () {
    if (is_admin() || !ts_is_christmas_2026_active()) {
        return;
    }
    $flyer_url = 'https://www.technoservicesengineering.com/wp-content/uploads/ts-holiday/christmas-2026.png';
    $is_home   = is_front_page() || is_home();
    ?>
    <div id="ts-gold-hairline" aria-hidden="true"></div>
    <canvas id="ts-holiday-canvas" aria-hidden="true"></canvas>

    <button id="ts-holiday-tab" type="button" aria-label="Open 2026 Season's Greetings">
      <span class="ts-tab-dot"></span>
      <span>2026 Greetings</span>
    </button>

    <div id="ts-holiday-modal" role="dialog" aria-modal="true" aria-label="Season's Greetings from Techno Services Engineering Systems Pvt. Ltd.">
      <div class="ts-modal-shell">
        <button class="ts-modal-close" type="button" id="ts-holiday-modal-close" aria-label="Close">&times;</button>
        <div class="ts-modal-media">
          <img src="<?php echo esc_url($flyer_url); ?>" alt="Merry Christmas — Techno Services Engineering Systems Pvt. Ltd." />
        </div>
        <div class="ts-modal-content">
          <div class="ts-eyebrow">Season&rsquo;s Greetings &middot; Dec 2026</div>
          <h2 class="ts-modal-title">Engineering Reliability Into 2027</h2>
          <p class="ts-modal-copy">
            Warm Christmas wishes to our industrial clients, OEM principals, and engineering partners across Eastern &amp; North-East India. Thank you for trusting us from concept to commissioning across pumping, water treatment, power drives, and solar potable water infrastructure.
          </p>
          <div class="ts-modal-sig">
            Techno Services Engineering Systems Pvt. Ltd.<br/>
            <span style="font-weight:500;color:rgba(250,248,244,0.68);">Kolkata HQ &middot; Guwahati Branch &middot; Maheshtala Works</span>
          </div>
          <div class="ts-exec-actions">
            <a class="ts-exec-btn ts-exec-btn-primary" href="/contact/">Plan 2027 Projects &rarr;</a>
            <a class="ts-exec-btn ts-exec-btn-secondary" href="<?php echo esc_url($flyer_url); ?>" download="Techno-Services-Christmas-2026.png">Download Official Card</a>
          </div>
        </div>
      </div>
    </div>

    <script id="ts-holiday-2026-js">
      (function () {
        if (Date.now() > Date.parse('2026-12-31T23:59:59+05:30')) return;

        var modal = document.getElementById('ts-holiday-modal');
        var tab   = document.getElementById('ts-holiday-tab');
        var close = document.getElementById('ts-holiday-modal-close');

        function openModal() {
          if (modal) modal.classList.add('open');
        }
        function closeModal() {
          if (modal) modal.classList.remove('open');
        }

        if (tab) tab.addEventListener('click', openModal);
        if (close) close.addEventListener('click', closeModal);
        if (modal) {
          modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
          });
        }
        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape') closeModal();
        });

        // Inject bespoke Executive Tribute Band right below homepage hero
        var isHome = <?php echo $is_home ? 'true' : 'false'; ?>;
        if (isHome) {
          var anchor = document.querySelector('main section, .ts-hero, section');
          if (anchor && anchor.parentNode) {
            var band = document.createElement('section');
            band.id = 'ts-holiday-band';
            band.setAttribute('aria-label', "Season's Greetings 2026");
            band.innerHTML =
              '<div class="ts-band-grid">' +
                '<div class="ts-band-frame">' +
                  '<img src="<?php echo esc_url($flyer_url); ?>" alt="Merry Christmas from Techno Services Engineering Systems Pvt. Ltd." loading="lazy" id="ts-band-flyer-img" />' +
                '</div>' +
                '<div>' +
                  '<div class="ts-eyebrow">Season&rsquo;s Greetings &middot; December 2026</div>' +
                  '<h2 class="ts-band-title">Warm Holiday Wishes &amp; <em>Engineering Excellence</em> Into 2027</h2>' +
                  '<p class="ts-band-copy">' +
                    'As 2026 concludes, we thank every plant head, project consultant, and OEM principal who partnered with Techno Services Engineering Systems Pvt. Ltd. across industrial pumping, high-recovery water treatment, ultrasonic energy audits, and solar potable water deployments.' +
                  '</p>' +
                  '<div class="ts-band-hubs">' +
                    '<span>Kolkata Headquarters</span>' +
                    '<span>Guwahati Regional Office</span>' +
                    '<span>Maheshtala Works</span>' +
                  '</div>' +
                  '<div class="ts-exec-actions">' +
                    '<a class="ts-exec-btn ts-exec-btn-primary" href="/contact/">Schedule a 2027 Project Review &rarr;</a>' +
                    '<a class="ts-exec-btn ts-exec-btn-secondary" href="<?php echo esc_url($flyer_url); ?>" download="Techno-Services-Christmas-2026.png">Download Greeting Card</a>' +
                  '</div>' +
                '</div>' +
              '</div>';
            anchor.parentNode.insertBefore(band, anchor.nextSibling);
            var bImg = document.getElementById('ts-band-flyer-img');
            if (bImg) bImg.addEventListener('click', openModal);
          }
        }

        // Tasteful first-visit welcome card once per browser (homepage only)
        if (isHome && !localStorage.getItem('ts_xmas_2026_seen')) {
          setTimeout(function () {
            openModal();
            localStorage.setItem('ts_xmas_2026_seen', '1');
          }, 2200);
        }

        // Hardware-accelerated depth-of-field gold bokeh & snow drift
        var canvas = document.getElementById('ts-holiday-canvas');
        if (canvas && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          var ctx = canvas.getContext('2d');
          var W = 0, H = 0, raf = 0;
          function resize() {
            W = canvas.width = window.innerWidth;
            H = canvas.height = Math.min(window.innerHeight, 620);
          }
          resize();
          window.addEventListener('resize', resize, { passive: true });

          var count = W < 768 ? 18 : 34;
          var parts = [];
          for (var i = 0; i < count; i++) {
            var isGold = i % 3 === 0;
            parts.push({
              x: Math.random() * W,
              y: Math.random() * H,
              r: isGold ? (1.4 + Math.random() * 2.4) : (0.9 + Math.random() * 1.6),
              vy: 0.18 + Math.random() * 0.42,
              vx: (Math.random() - 0.5) * 0.25,
              phase: Math.random() * Math.PI * 2,
              gold: isGold,
              alpha: isGold ? (0.22 + Math.random() * 0.28) : (0.18 + Math.random() * 0.28)
            });
          }

          function tick() {
            ctx.clearRect(0, 0, W, H);
            for (var j = 0; j < parts.length; j++) {
              var p = parts[j];
              p.phase += 0.012;
              p.y += p.vy;
              p.x += p.vx + Math.sin(p.phase) * 0.18;
              if (p.y > H + 10) { p.y = -10; p.x = Math.random() * W; }
              if (p.x > W + 10) p.x = -10;
              if (p.x < -10) p.x = W + 10;

              var fade = Math.max(0, 1 - p.y / H);
              ctx.beginPath();
              ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
              ctx.fillStyle = p.gold
                ? 'rgba(223, 177, 115, ' + (p.alpha * fade).toFixed(3) + ')'
                : 'rgba(250, 248, 244, ' + (p.alpha * fade).toFixed(3) + ')';
              ctx.fill();
            }
            raf = requestAnimationFrame(tick);
          }

          document.addEventListener('visibilitychange', function () {
            if (document.hidden) cancelAnimationFrame(raf);
            else raf = requestAnimationFrame(tick);
          });
          raf = requestAnimationFrame(tick);
        }
      })();
    </script>
    <?php
}, 99);

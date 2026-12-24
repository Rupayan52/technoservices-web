<?php
/**
 * Plugin Name: Techno Services — Christmas & Season's Greetings 2026 (Auto-Expiring)
 * Description: Executive slate-and-gold holiday ribbon, subtle snowfall shimmer, and flyer modal. Auto-disables after Dec 31, 2026 23:59:59 IST.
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
    <style id="ts-holiday-2026-css">
      #ts-xmas-ribbon {
        position: relative;
        z-index: 99990;
        background: linear-gradient(90deg, #13191e 0%, #1b2228 45%, #163038 75%, #1b2228 100%);
        border-bottom: 1px solid rgba(198, 144, 77, 0.55);
        color: #faf8f4;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        font-size: 13.5px;
        line-height: 1.4;
        overflow: hidden;
      }
      #ts-xmas-ribbon::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 18% 50%, rgba(198, 144, 77, 0.22), transparent 55%),
                    radial-gradient(circle at 82% 50%, rgba(15, 118, 110, 0.22), transparent 55%);
        pointer-events: none;
      }
      .ts-xmas-inner {
        position: relative;
        max-width: 1280px;
        margin: 0 auto;
        padding: 10px 44px 10px 16px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 10px 16px;
        text-align: center;
      }
      .ts-xmas-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        border-radius: 999px;
        background: rgba(198, 144, 77, 0.16);
        border: 1px solid rgba(198, 144, 77, 0.55);
        color: #e6c28b;
        font-weight: 700;
        font-size: 11px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
      }
      .ts-xmas-text strong { color: #f3d6a4; font-weight: 700; }
      .ts-xmas-actions { display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap; justify-content: center; }
      .ts-xmas-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none !important;
        transition: transform 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
      }
      .ts-xmas-btn-gold {
        background: linear-gradient(135deg, #c6904d, #dfb173);
        color: #141a1f !important;
        border: none;
        box-shadow: 0 2px 10px rgba(198, 144, 77, 0.35);
      }
      .ts-xmas-btn-gold:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(198, 144, 77, 0.5); }
      .ts-xmas-btn-ghost {
        background: rgba(250, 248, 244, 0.08);
        color: #faf8f4 !important;
        border: 1px solid rgba(250, 248, 244, 0.22);
      }
      .ts-xmas-btn-ghost:hover { background: rgba(250, 248, 244, 0.16); }
      #ts-xmas-close {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: rgba(250, 248, 244, 0.65);
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
        padding: 4px 8px;
      }
      #ts-xmas-close:hover { color: #fff; }

      /* Subtle bottom-left floating greeting chip (avoids bottom-right Site Guide) */
      #ts-xmas-fab {
        position: fixed;
        left: 18px;
        bottom: 18px;
        z-index: 99980;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 999px;
        background: linear-gradient(135deg, #1b2228, #243442);
        color: #faf8f4;
        border: 1px solid rgba(198, 144, 77, 0.65);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.32);
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
      }
      #ts-xmas-fab:hover { transform: translateY(-2px); box-shadow: 0 14px 34px rgba(198, 144, 77, 0.28); }

      /* Modal */
      #ts-xmas-modal {
        position: fixed;
        inset: 0;
        z-index: 999999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(11, 16, 21, 0.82);
        backdrop-filter: blur(6px);
      }
      #ts-xmas-modal.open { display: flex; }
      .ts-xmas-card {
        position: relative;
        width: 100%;
        max-width: 520px;
        max-height: 92vh;
        overflow-y: auto;
        border-radius: 18px;
        background: #1b2228;
        border: 1px solid rgba(198, 144, 77, 0.55);
        box-shadow: 0 24px 64px rgba(0, 0, 0, 0.55);
        color: #faf8f4;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      }
      .ts-xmas-card img { display: block; width: 100%; height: auto; border-bottom: 1px solid rgba(198, 144, 77, 0.35); }
      .ts-xmas-card-body { padding: 18px 20px 20px; text-align: center; }
      .ts-xmas-card-body p { margin: 0 0 14px; font-size: 13.5px; color: rgba(250, 248, 244, 0.86); line-height: 1.55; }
      .ts-xmas-modal-close {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 34px;
        height: 34px;
        border-radius: 999px;
        border: 1px solid rgba(250, 248, 244, 0.3);
        background: rgba(27, 34, 40, 0.85);
        color: #faf8f4;
        font-size: 20px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      /* Ultra-subtle top snowfall shimmer */
      #ts-xmas-snow {
        position: fixed;
        inset: 0 0 auto 0;
        height: 38vh;
        pointer-events: none;
        z-index: 99970;
        overflow: hidden;
      }
      .ts-flake {
        position: absolute;
        top: -12px;
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(250, 248, 244, 0.9), rgba(198, 144, 77, 0.35));
        opacity: 0.55;
        animation: tsSnowFall linear infinite;
      }
      @keyframes tsSnowFall {
        0% { transform: translate3d(0, -10px, 0); opacity: 0; }
        15% { opacity: 0.55; }
        85% { opacity: 0.35; }
        100% { transform: translate3d(24px, 38vh, 0); opacity: 0; }
      }
      @media (prefers-reduced-motion: reduce) {
        #ts-xmas-snow { display: none !important; }
      }
    </style>
    <?php
}, 99);

add_action('wp_footer', function () {
    if (is_admin() || !ts_is_christmas_2026_active()) {
        return;
    }
    $flyer_url = 'https://www.technoservicesengineering.com/wp-content/uploads/ts-holiday/christmas-2026.png';
    ?>
    <div id="ts-xmas-snow" aria-hidden="true"></div>

    <button id="ts-xmas-fab" type="button" aria-label="View Christmas 2026 Greeting">
      <span>&#10024;</span><span>Season&rsquo;s Greetings 2026</span>
    </button>

    <div id="ts-xmas-modal" role="dialog" aria-modal="true" aria-label="Merry Christmas from Techno Services">
      <div class="ts-xmas-card">
        <button class="ts-xmas-modal-close" type="button" id="ts-xmas-modal-close" aria-label="Close">&times;</button>
        <img src="<?php echo esc_url($flyer_url); ?>" alt="Merry Christmas from Techno Services Engineering Systems Pvt. Ltd." loading="lazy" />
        <div class="ts-xmas-card-body">
          <p>Wishing our clients, OEM partners, and engineering teams across Eastern &amp; North-East India a warm Merry Christmas and a strong start to 2027.</p>
          <div class="ts-xmas-actions">
            <a class="ts-xmas-btn ts-xmas-btn-gold" href="/contact/">Plan Your 2027 Projects &rarr;</a>
            <a class="ts-xmas-btn ts-xmas-btn-ghost" href="<?php echo esc_url($flyer_url); ?>" download="Techno-Services-Christmas-2026.png">Download Flyer</a>
          </div>
        </div>
      </div>
    </div>

    <script id="ts-holiday-2026-js">
      (function () {
        if (Date.now() > Date.parse('2026-12-31T23:59:59+05:30')) return;

        // Inject top ribbon cleanly at top of body unless dismissed in this session
        if (!sessionStorage.getItem('ts_xmas_2026_dismissed')) {
          var bar = document.createElement('div');
          bar.id = 'ts-xmas-ribbon';
          bar.innerHTML =
            '<div class="ts-xmas-inner">' +
              '<span class="ts-xmas-badge">&#10024; Merry Christmas &amp; Happy 2027</span>' +
              '<span class="ts-xmas-text">Warm holiday wishes from <strong>Techno Services Engineering Systems Pvt. Ltd.</strong> &mdash; Concept to Commissioning.</span>' +
              '<span class="ts-xmas-actions">' +
                '<button type="button" class="ts-xmas-btn ts-xmas-btn-gold" id="ts-xmas-open-btn">View Greeting</button>' +
                '<a class="ts-xmas-btn ts-xmas-btn-ghost" href="/contact/">2027 Projects &rarr;</a>' +
              '</span>' +
            '</div>' +
            '<button type="button" id="ts-xmas-close" aria-label="Dismiss holiday banner">&times;</button>';
          document.body.insertBefore(bar, document.body.firstChild);

          document.getElementById('ts-xmas-close').addEventListener('click', function () {
            bar.remove();
            sessionStorage.setItem('ts_xmas_2026_dismissed', '1');
          });
          document.getElementById('ts-xmas-open-btn').addEventListener('click', openModal);
        }

        // Subtle gold/snow shimmer (14 lightweight dots)
        var snow = document.getElementById('ts-xmas-snow');
        if (snow && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          for (var i = 0; i < 14; i++) {
            var f = document.createElement('span');
            f.className = 'ts-flake';
            f.style.left = (i * 7.2 + Math.random() * 4).toFixed(1) + '%';
            f.style.animationDuration = (9 + Math.random() * 9).toFixed(1) + 's';
            f.style.animationDelay = (-Math.random() * 12).toFixed(1) + 's';
            var sz = (3 + Math.random() * 3).toFixed(1) + 'px';
            f.style.width = sz;
            f.style.height = sz;
            snow.appendChild(f);
          }
        }

        var modal = document.getElementById('ts-xmas-modal');
        function openModal() { if (modal) modal.classList.add('open'); }
        function closeModal() { if (modal) modal.classList.remove('open'); }

        var fab = document.getElementById('ts-xmas-fab');
        if (fab) fab.addEventListener('click', openModal);
        var mClose = document.getElementById('ts-xmas-modal-close');
        if (mClose) mClose.addEventListener('click', closeModal);
        if (modal) {
          modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
          });
        }
        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape') closeModal();
        });
      })();
    </script>
    <?php
}, 99);

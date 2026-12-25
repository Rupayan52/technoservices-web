<?php
/**
 * Plugin Name: Techno Services — Executive Holiday Experience 2026 (Auto-Expiring)
 * Description: Royal Navy, Hydro Azure & Champagne Gold hairline, right-edge bookmark tab, and 2-column executive greeting modal. Auto-disables after Dec 31, 2026 23:59:59 IST.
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
      #ts-gold-hairline {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 2.5px;
        z-index: 99995;
        pointer-events: none;
        background: linear-gradient(90deg, #0B2A6F 0%, #2B8CE3 30%, #F5C518 52%, #2B8CE3 74%, #0B2A6F 100%);
        background-size: 200% 100%;
        animation: tsGoldShimmer 7s linear infinite;
      }
      @keyframes tsGoldShimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
      }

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
        background: rgba(11, 42, 111, 0.94);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: #FFFFFF;
        border: 1px solid rgba(245, 197, 24, 0.55);
        border-right: none;
        border-radius: 12px 0 0 12px;
        box-shadow: -6px 8px 26px rgba(7, 29, 78, 0.28);
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        cursor: pointer;
        transition: padding-right 0.2s ease, background 0.2s ease;
      }
      #ts-holiday-tab:hover {
        padding-right: 15px;
        background: #071D4E;
      }
      #ts-holiday-tab .ts-tab-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #F5C518;
        box-shadow: 0 0 10px #F5C518;
      }

      #ts-holiday-modal {
        position: fixed;
        inset: 0;
        z-index: 999999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(7, 29, 78, 0.78);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
      }
      #ts-holiday-modal.open { display: flex; }
      .ts-modal-shell {
        position: relative;
        width: 100%;
        max-width: 860px;
        max-height: 92vh;
        overflow-y: auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-radius: 18px;
        background: #FFFFFF;
        border: 1px solid rgba(43, 140, 227, 0.35);
        box-shadow: 0 32px 84px rgba(7, 29, 78, 0.45);
        color: #0F1F3D;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      }
      .ts-modal-media {
        background: #071D4E;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .ts-modal-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
      }
      .ts-modal-content {
        padding: 36px 32px;
        display: flex;
        flex-direction: column;
        justify-content: center;
      }
      .ts-modal-eyebrow {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #2B8CE3;
        margin-bottom: 10px;
      }
      .ts-modal-title {
        font-size: 28px;
        font-weight: 800;
        line-height: 1.2;
        margin: 0 0 14px;
        color: #0B2A6F;
      }
      .ts-modal-copy {
        font-size: 14.5px;
        line-height: 1.66;
        color: #4A5B75;
        margin: 0 0 18px;
      }
      .ts-modal-sig {
        font-size: 12.5px;
        color: #0B2A6F;
        font-weight: 800;
        margin-bottom: 22px;
        padding-top: 14px;
        border-top: 1px solid rgba(11, 42, 111, 0.12);
      }
      .ts-modal-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
      }
      .ts-modal-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
      }
      .ts-modal-btn-primary {
        background: #0B2A6F;
        color: #FFFFFF !important;
      }
      .ts-modal-btn-primary:hover { background: #2B8CE3; }
      .ts-modal-btn-secondary {
        background: #EEF5FC;
        color: #0B2A6F !important;
        border: 1px solid rgba(11, 42, 111, 0.18);
      }
      .ts-modal-close {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 5;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(11, 42, 111, 0.18);
        background: rgba(255, 255, 255, 0.92);
        color: #0B2A6F;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      @media (max-width: 820px) {
        .ts-modal-shell { grid-template-columns: 1fr; }
        .ts-modal-content { padding: 24px 20px; }
      }
      @media (prefers-reduced-motion: reduce) {
        #ts-gold-hairline { animation: none !important; }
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
    <div id="ts-gold-hairline" aria-hidden="true"></div>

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
          <div class="ts-modal-eyebrow">Season&rsquo;s Greetings &middot; Dec 2026</div>
          <h2 class="ts-modal-title">Source to Solution &mdash; Ready for 2027</h2>
          <p class="ts-modal-copy">
            Warm Christmas wishes to our industrial clients, OEM principals, and engineering partners across Eastern &amp; North-East India. Thank you for trusting Techno Services Engineering Systems Pvt. Ltd. throughout 2026.
          </p>
          <div class="ts-modal-sig">
            Techno Services Engineering Systems Pvt. Ltd.<br/>
            <span style="font-weight:500;color:#4A5B75;">Kolkata HQ &middot; Guwahati Branch &middot; Maheshtala Works</span>
          </div>
          <div class="ts-modal-actions">
            <a class="ts-modal-btn ts-modal-btn-primary" href="/contact/">Plan 2027 Projects &rarr;</a>
            <a class="ts-modal-btn ts-modal-btn-secondary" href="<?php echo esc_url($flyer_url); ?>" download="Techno-Services-Christmas-2026.png">Download Card</a>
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
        function openModal() { if (modal) modal.classList.add('open'); }
        function closeModal() { if (modal) modal.classList.remove('open'); }
        if (tab) tab.addEventListener('click', openModal);
        if (close) close.addEventListener('click', closeModal);
        if (modal) modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
      })();
    </script>
    <?php
}, 99);

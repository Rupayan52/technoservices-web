<?php
/**
 * Plugin Name: Techno Services — Official Brand Identity System (PPT Royal Navy & Hydro Azure)
 * Description: Crisp architectural pure-white & ice-water surfaces, TS Royal Navy (#0B2A6F), Hydro Azure (#2B8CE3), Flow Cyan (#1BA3DC), Solar Gold (#F5C518), and Sustainability Green (#2E9E47).
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_head', function () {
    if (is_admin()) {
        return;
    }
    ?>
    <style id="ts-ppt-brand-system-css">
      :root {
        --ts-navy: #0B2A6F;
        --ts-navy-deep: #071D4E;
        --ts-azure: #2B8CE3;
        --ts-cyan: #1BA3DC;
        --ts-ice: #EEF5FC;
        --ts-ice-soft: #F7FAFE;
        --ts-gold: #F5C518;
        --ts-eco: #2E9E47;

        /* Sync with techno-motion-header.php tokens */
        --ts-ink: #0F1F3D;
        --ts-muted: #4A5B75;
        --ts-accent: #0B2A6F;
        --ts-border-subtle: rgba(11, 42, 111, 0.12);
        --ts-border-hover: rgba(43, 140, 227, 0.48);
        --ts-shadow-sm: 0 4px 16px rgba(11, 42, 111, 0.06);
        --ts-shadow-md: 0 12px 32px rgba(11, 42, 111, 0.10);
        --ts-shadow-lg: 0 24px 56px rgba(7, 29, 78, 0.16);
      }

      /* Crisp architectural canvas */
      html, body {
        background-color: #FFFFFF !important;
        color: var(--ts-ink);
      }

      /* Top utility strip -> Deep TS Royal Navy instead of charcoal */
      .ts-topbar, .ts-utility-bar, .site-top-bar, header .top-bar {
        background: linear-gradient(90deg, #071D4E 0%, #0B2A6F 55%, #0E3582 100%) !important;
        border-bottom: 1px solid rgba(43, 140, 227, 0.35) !important;
      }

      /* Crisp sticky white main header with subtle azure border */
      header.site-header, .ts-header, #masthead {
        background: rgba(255, 255, 255, 0.96) !important;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(11, 42, 111, 0.10) !important;
      }

      /* Primary brand accents & interactive buttons */
      .ts-btn-primary,
      a.ts-cta-primary,
      button.ts-cta-primary {
        background: linear-gradient(135deg, #0B2A6F 0%, #1546A0 55%, #2B8CE3 100%) !important;
        color: #FFFFFF !important;
        border: none !important;
        box-shadow: 0 8px 22px rgba(11, 42, 111, 0.22);
      }
      .ts-btn-primary:hover,
      a.ts-cta-primary:hover,
      button.ts-cta-primary:hover {
        filter: brightness(1.07);
        transform: translateY(-1px);
      }

      /* Align scroll progress bar to Hydro Azure -> Flow Cyan */
      #tsScrollProgress {
        background: linear-gradient(90deg, #0B2A6F 0%, #2B8CE3 60%, #1BA3DC 100%) !important;
      }

      /* Upgrade existing Scope & Execution Matrix to crisp PPT blue/white styling */
      #ts-scope-matrix {
        background: var(--ts-ice-soft) !important;
        border-top: 1px solid var(--ts-border-subtle);
      }
      #ts-scope-matrix .tspm-h2 {
        color: var(--ts-navy) !important;
      }
      #tspmTabs button.active,
      #tspmTabs button[aria-selected="true"] {
        background: var(--ts-navy) !important;
        color: #FFFFFF !important;
        border-color: var(--ts-navy) !important;
      }

      /* Clean footer authority band in Deep TS Royal Navy */
      footer.site-footer, .ts-footer, #colophon {
        background: linear-gradient(180deg, #071D4E 0%, #051438 100%) !important;
        border-top: 3px solid #2B8CE3 !important;
      }
    </style>
    <?php
}, 999);

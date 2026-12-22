<?php
/**
 * Plugin Name: Techno Services Warm & Subtle Palette Layer
 * Description: Softens Astra, Elementor, and custom UI tokens into a calmer, warmer industrial palette.
 */
if (!defined('ABSPATH')) {
    exit;
}

add_filter('litespeed_optimize_css_excludes', function ($list) {
    $list = is_array($list) ? $list : [];
    $list[] = 'ts-warm-palette-css';
    return $list;
});

add_action('wp_head', function () {
    ?>
<style id="ts-warm-palette-css" data-no-optimize="1" data-cfasync="false">
:root {
  /* Astra & Elementor Global Color Overrides (Subtle Warm Industrial) */
  --ast-global-color-0: #C6904D;
  --ast-global-color-1: #2E5775;
  --ast-global-color-2: #1E262D;
  --ast-global-color-3: #4A4E52;
  --ast-global-color-4: #F5F0E8;
  --ast-global-color-5: #FFFDF9;
  --ast-global-color-6: #DDD5C9;
  --ast-global-color-7: #181D22;
  --ast-global-color-8: #2C2E30;

  --e-global-color-astglobalcolor0: #C6904D;
  --e-global-color-astglobalcolor1: #2E5775;
  --e-global-color-astglobalcolor2: #1E262D;
  --e-global-color-astglobalcolor3: #4A4E52;
  --e-global-color-astglobalcolor4: #F5F0E8;
  --e-global-color-astglobalcolor5: #FFFDF9;
  --e-global-color-astglobalcolor6: #DDD5C9;
  --e-global-color-astglobalcolor7: #181D22;
  --e-global-color-astglobalcolor8: #2C2E30;

  --ast-border-color: #E2DBD0;
  --ast-code-block-background: #F3EFE8;
  --ast-comment-inputs-background: #FAF8F4;

  /* Techno Services Custom UI Tokens */
  --ts-ink: #1E262D;
  --ts-accent: #31607D;
  --ts-cobalt: #2E5775;
  --ts-cobalt-deep: #243442;
  --ts-sky: #31607D;
  --ts-warm-brass: #C6904D;
  --ts-warm-canvas: #FAF8F4;
  --ts-warm-sand: #F3EFE8;
  --ts-border-subtle: rgba(30, 38, 45, 0.08);
  --ts-border-hover: rgba(49, 96, 125, 0.26);
  --ts-shadow-sm: 0 1px 2px rgba(34, 30, 24, 0.04), 0 4px 14px rgba(34, 30, 24, 0.04);
  --ts-shadow-md: 0 2px 6px rgba(34, 30, 24, 0.04), 0 12px 28px -8px rgba(34, 30, 24, 0.09);
  --ts-shadow-lg: 0 4px 12px rgba(34, 30, 24, 0.05), 0 20px 44px -14px rgba(34, 30, 24, 0.14);
}

html,
body,
.site,
#page,
.ast-separate-container {
  background-color: #FAF8F4;
  color: #3A3F44;
}

.ast-separate-container .ast-article-post,
.ast-separate-container .ast-article-single,
.ast-plain-container .site-content {
  background-color: #FAF8F4;
}

/* Soften Elementor bright blue buttons & links globally */
.elementor-button,
.wp-block-button__link,
button.ast-button,
input[type="submit"] {
  transition: background-color 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease, transform 0.22s ease;
}

/* Gentle warm tint on card hover rings without altering layout */
a:focus-visible,
button:focus-visible {
  outline: 2px solid rgba(198, 144, 77, 0.55);
  outline-offset: 2px;
}
</style>
    <?php
}, 999);

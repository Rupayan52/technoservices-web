<?php
/**
 * Plugin Name: Techno Services Applications Nav Fix & Hub Upgrade
 * Description: Makes clicking "Applications" toggle the dropdown menu instead of loading the old placeholder page, and replaces any direct visit to the old placeholder page with a full Applications Hub.
 */

if (!defined('ABSPATH')) exit;

// 1. Header JS/CSS: Clicking "Applications" toggles its dropdown cleanly instead of navigating
add_action('wp_footer', function () {
    ?>
    <style id="ts-app-nav-fix-css">
        .main-header-menu li.ts-dropdown-open > .sub-menu,
        .ast-nav-menu li.ts-dropdown-open > .sub-menu {
            opacity: 1 !important;
            visibility: visible !important;
            display: block !important;
            transform: translateY(0) !important;
            pointer-events: auto !important;
        }
    </style>
    <script id="ts-app-nav-fix-js">
    (function(){
        document.addEventListener('DOMContentLoaded', function(){
            var items = document.querySelectorAll('.menu-item-has-children > a');
            items.forEach(function(link){
                var txt = (link.textContent || '').trim().toLowerCase();
                if (txt === 'applications') {
                    link.setAttribute('href', '#applications-menu');
                    link.addEventListener('click', function(e){
                        e.preventDefault();
                        var li = link.closest('li');
                        if (!li) return;
                        var isOpen = li.classList.toggle('ts-dropdown-open');
                        link.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                        // Also trigger Astra's mobile submenu toggle button if present
                        var toggleBtn = li.querySelector('.ast-menu-toggle');
                        if (toggleBtn && window.innerWidth <= 921) {
                            toggleBtn.click();
                        }
                    });
                }
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e){
                if (!e.target.closest('.menu-item-has-children')) {
                    document.querySelectorAll('li.ts-dropdown-open').forEach(function(li){
                        li.classList.remove('ts-dropdown-open');
                    });
                }
            });
        });
    })();
    </script>
    <?php
}, 95);

// 2. Replace the old "For All Your Complicated Needs" placeholder page with a full Applications Hub
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;

    $is_old_placeholder = (
        stripos($content, 'For All Your Complicated Needs') !== false ||
        stripos($content, 'We build products that fulfill your needs') !== false ||
        is_page(['products', 'applications'])
    );

    if (!$is_old_placeholder) return $content;

    $base = 'https://www.technoservicesengineering.com';
    ob_start(); ?>
    <style>
        .ts-app-hub { max-width: 1220px; margin: 28px auto 72px; padding: 0 20px; font-family: inherit; color: #2A333B; box-sizing: border-box; }
        .ts-app-hub * { box-sizing: border-box; }
        .ts-ah-hero {
            border-radius: 22px; padding: 54px 40px; margin-bottom: 42px; color: #fff;
            background: linear-gradient(128deg, #0b1120 0%, #0c4a6e 58%, #356B65 130%);
            box-shadow: 0 22px 54px rgba(30, 38, 45,0.16);
        }
        .ts-ah-kicker { text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px; font-weight: 800; color: #C9A472; margin-bottom: 10px; }
        .ts-ah-hero h1 { font-size: clamp(28px, 4vw, 44px); font-weight: 800; margin: 0 0 12px; color: #fff; line-height: 1.15; }
        .ts-ah-hero p { font-size: 16px; line-height: 1.7; color: #E5DFD5; margin: 0; max-width: 720px; }
        .ts-ah-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 22px; }
        .ts-ah-card {
            background: #fff; border: 1px solid #E5DFD5; border-top: 4px solid #31607D;
            border-radius: 16px; padding: 26px; box-shadow: 0 8px 24px rgba(30, 38, 45,0.05);
            display: flex; flex-direction: column; justify-content: space-between;
            transition: transform .22s ease, box-shadow .22s ease;
        }
        .ts-ah-card:hover { transform: translateY(-4px); box-shadow: 0 16px 34px rgba(30, 38, 45,0.1); }
        .ts-ah-card h2 { font-size: 20px; font-weight: 800; color: #1E262D; margin: 0 0 8px; }
        .ts-ah-card p { font-size: 14px; color: #69665F; line-height: 1.6; margin: 0 0 16px; }
        .ts-ah-links { list-style: none; padding: 0; margin: 0 0 18px; display: grid; gap: 8px; }
        .ts-ah-links a { color: #31607D !important; text-decoration: none !important; font-size: 13.5px; font-weight: 700; }
        .ts-ah-links a:hover { text-decoration: underline !important; }
        .ts-ah-cta {
            display: inline-block; text-align: center; padding: 10px 16px; border-radius: 10px;
            background: #F9F6F0; color: #31607D !important; font-weight: 800; font-size: 13.5px;
            text-decoration: none !important; border: 1px solid #DDD4C6; transition: all .2s;
        }
        .ts-ah-cta:hover { background: #31607D; color: #fff !important; }
    </style>
    <div class="ts-app-hub">
        <section class="ts-ah-hero">
            <div class="ts-ah-kicker">Multi-Disciplinary Engineering Divisions • Concept to Commissioning</div>
            <h1>Industrial &amp; Infrastructure Applications</h1>
            <p>Explore our specialized engineering solutions across Pumping Systems, Water &amp; Wastewater Treatment, Power Transmission, and Smart Solar Water.</p>
        </section>

        <section class="ts-ah-grid">
            <div class="ts-ah-card" style="border-top-color:#31607D;">
                <div>
                    <h2>Pumping Systems</h2>
                    <p>High-head, high-flow hydraulic systems engineered with Grundfos, Aqua Machineries &amp; SAM Turbo.</p>
                    <ul class="ts-ah-links">
                        <li><a href="<?php echo esc_url("$base/intake/"); ?>">→ River Water Intake</a></li>
                        <li><a href="<?php echo esc_url("$base/slurry/"); ?>">→ Slurry &amp; Ash Handling</a></li>
                        <li><a href="<?php echo esc_url("$base/mine-de-watering/"); ?>">→ Mine De-Watering</a></li>
                        <li><a href="<?php echo esc_url("$base/hydropneumatic-systems/"); ?>">→ Hydropneumatic &amp; HVAC</a></li>
                    </ul>
                </div>
                <a class="ts-ah-cta" href="<?php echo esc_url("$base/pumping/"); ?>">Explore Pumping →</a>
            </div>

            <div class="ts-ah-card" style="border-top-color:#356B65;">
                <div>
                    <h2>Water &amp; Wastewater Treatment</h2>
                    <p>Customized WTP, RO, STP, ETP, and ZLD plants backed by Ion Exchange process technology.</p>
                    <ul class="ts-ah-links">
                        <li><a href="<?php echo esc_url("$base/wtp/"); ?>">→ Water Treatment Plants (WTP)</a></li>
                        <li><a href="<?php echo esc_url("$base/ro/"); ?>">→ Reverse Osmosis (RO)</a></li>
                        <li><a href="<?php echo esc_url("$base/etp-stp/"); ?>">→ ETP &amp; STP Solutions</a></li>
                    </ul>
                </div>
                <a class="ts-ah-cta" href="<?php echo esc_url("$base/treatment/"); ?>">Explore Treatment →</a>
            </div>

            <div class="ts-ah-card" style="border-top-color:#d97706;">
                <div>
                    <h2>Power Transmission &amp; Drives</h2>
                    <p>Heavy-duty HT/LT motors, gearboxes, fluid couplings &amp; pumping energy audits.</p>
                    <ul class="ts-ah-links">
                        <li><a href="<?php echo esc_url("$base/ht-motor/"); ?>">→ HT Motors</a></li>
                        <li><a href="<?php echo esc_url("$base/lt-motor/"); ?>">→ LT Motors</a></li>
                        <li><a href="<?php echo esc_url("$base/automation/"); ?>">→ Automation &amp; VFD Panels</a></li>
                        <li><a href="<?php echo esc_url("$base/energy-audits/"); ?>">→ Pumping Energy Audits</a></li>
                    </ul>
                </div>
                <a class="ts-ah-cta" href="<?php echo esc_url("$base/power-transmission/"); ?>">Explore Power Transmission →</a>
            </div>

            <div class="ts-ah-card" style="border-top-color:#48826E;">
                <div>
                    <h2>Smart Water &amp; Solar</h2>
                    <p>100% solar-autonomous, chemical-free WTPs (1,500–2,000 LPD) with auto-backwash.</p>
                    <ul class="ts-ah-links">
                        <li><a href="<?php echo esc_url("$base/renewable-energy-products/"); ?>">→ Solar RO / UF / IRF Systems</a></li>
                        <li><a href="<?php echo esc_url("$base/projects/"); ?>">→ Executed Solar Projects</a></li>
                    </ul>
                </div>
                <a class="ts-ah-cta" href="<?php echo esc_url("$base/renewable-energy-products/"); ?>">Explore Solar Water →</a>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
}, 105);

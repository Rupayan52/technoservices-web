<?php
/**
 * Plugin Name: Techno Services Authorized Partners Menu & Hub Upgrade
 * Description: Upgrades the Authorized Partners dropdown with OEM specialties, WEG/Marathon naming, click-to-toggle with mutual exclusion, and a fallback hub.
 */

if (!defined('ABSPATH')) exit;

add_action('wp_footer', function () {
    ?>
    <style id="ts-partners-nav-css">
        /* High-specificity override matching techno-motion-header.php */
        .site-header .main-header-menu li.ts-partners-menu > .sub-menu,
        .site-header .ast-nav-menu li.ts-partners-menu > .sub-menu {
            min-width: 325px !important;
            padding: 10px !important;
            border-radius: 16px !important;
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(14px) !important;
            border: 1px solid rgba(148, 163, 184, 0.25) !important;
            box-shadow: 0 22px 50px rgba(30, 38, 45, 0.14) !important;
        }
        .site-header .main-header-menu li.ts-partners-menu > .sub-menu > li,
        .site-header .ast-nav-menu li.ts-partners-menu > .sub-menu > li {
            margin: 0 0 3px 0 !important;
        }
        .site-header .main-header-menu li.ts-partners-menu > .sub-menu > li > a,
        .site-header .ast-nav-menu li.ts-partners-menu > .sub-menu > li > a {
            display: flex !important;
            flex-direction: column !important;
            gap: 2px !important;
            padding: 10px 14px !important;
            border-radius: 10px !important;
            border-left: 3px solid transparent !important;
            transition: background .18s ease, border-color .18s ease, transform .18s ease !important;
            line-height: 1.25 !important;
        }
        .site-header .main-header-menu li.ts-partners-menu > .sub-menu > li > a:hover,
        .site-header .ast-nav-menu li.ts-partners-menu > .sub-menu > li > a:hover {
            background: #F9F6F0 !important;
            border-left-color: #31607D !important;
            transform: translateX(3px);
        }
        .ts-oem-title {
            font-size: 14px;
            font-weight: 800;
            color: #1E262D;
        }
        .ts-oem-sub {
            font-size: 11.5px;
            font-weight: 600;
            color: #69665F;
        }
        .site-header .main-header-menu li.ts-partners-menu > .sub-menu > li > a:hover .ts-oem-title,
        .site-header .ast-nav-menu li.ts-partners-menu > .sub-menu > li > a:hover .ts-oem-title {
            color: #31607D;
        }
        .site-header .main-header-menu li.ts-partners-menu.ts-dropdown-open > .sub-menu,
        .site-header .ast-nav-menu li.ts-partners-menu.ts-dropdown-open > .sub-menu {
            opacity: 1 !important;
            visibility: visible !important;
            display: block !important;
            transform: translateY(0) !important;
            pointer-events: auto !important;
        }
    </style>

    <script id="ts-partners-nav-js">
    (function(){
        var oemMeta = [
            { match: 'grundfos',  title: 'Grundfos',              sub: 'HVAC, Fire, Plumbing & Smart Pumps' },
            { match: 'ion',       title: 'Ion Exchange',          sub: 'WTP, RO, STP, ETP & ZLD Plants' },
            { match: 'aqua',      title: 'Aqua Machineries',      sub: 'Supersized Submersible & Intake Pumps' },
            { match: 'sam',       title: 'SAM Turbo',             sub: 'Special Metallurgy & Slurry Pumps' },
            { match: 'premium',   title: 'Premium Transmission',  sub: 'Gearboxes, Geared Motors & Couplings' },
            { match: 'marathon',  title: 'WEG / Marathon Motors', sub: 'HT & LT Industrial Motors' },
            { match: 'bharat',    title: 'Bharat Bijlee',         sub: 'Industrial Motors & Drives' }
        ];

        document.addEventListener('DOMContentLoaded', function(){
            var parents = document.querySelectorAll('.menu-item-has-children > a');
            parents.forEach(function(link){
                var txt = (link.textContent || '').trim().toLowerCase();
                if (txt.indexOf('authorized partner') !== -1) {
                    var li = link.closest('li');
                    if (!li) return;
                    li.classList.add('ts-partners-menu');

                    // Click-to-toggle with mutual exclusion
                    link.setAttribute('href', '#authorized-partners-menu');
                    link.addEventListener('click', function(e){
                        e.preventDefault();
                        document.querySelectorAll('li.ts-dropdown-open').forEach(function(other){
                            if (other !== li) other.classList.remove('ts-dropdown-open');
                        });
                        var isOpen = li.classList.toggle('ts-dropdown-open');
                        link.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                        var toggleBtn = li.querySelector('.ast-menu-toggle');
                        if (toggleBtn && window.innerWidth <= 921) {
                            toggleBtn.click();
                        }
                    });

                    // Enrich each submenu item with title + specialty subtitle
                    var subLinks = li.querySelectorAll('.sub-menu > li > a');
                    subLinks.forEach(function(sl){
                        var label = (sl.textContent || '').trim().toLowerCase();
                        for (var i = 0; i < oemMeta.length; i++) {
                            if (label.indexOf(oemMeta[i].match) !== -1) {
                                sl.innerHTML =
                                    '<span class="ts-oem-title">' + oemMeta[i].title + '</span>' +
                                    '<span class="ts-oem-sub">' + oemMeta[i].sub + '</span>';
                                break;
                            }
                        }
                    });
                }
            });
        });
    })();
    </script>
    <?php
}, 96);

// Fallback Hub if anyone visits /authorized-partners/ directly
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    if (!is_page(['authorized-partners', 'partners'])) return $content;

    $base = 'https://www.technoservicesengineering.com';
    $oems = [
        ['Grundfos', 'HVAC, Fire, Plumbing, Hydro-pneumatic & Smart Pumps', "$base/grundfos/", '#31607D'],
        ['Ion Exchange', 'Total Water Treatment: WTP, RO, STP, ETP & ZLD Plants', "$base/ion-exchange/", '#356B65'],
        ['Aqua Machineries', 'Supersized Submersible Monoshaft, Raw Water Intake & Mine De-watering', "$base/aqua-machineries-pvt-ltd/", '#264D66'],
        ['SAM Turbo', 'Special Metallurgy Horizontal/Vertical & Armoured Slurry Pumps', "$base/sam-turbo-industry-pvt-ltd/", '#16a34a'],
        ['Premium Transmission', 'Helical/Worm Gearboxes, Geared Motors & Fluid Couplings', "$base/premium/", '#d97706'],
        ['WEG / Marathon Motors', 'Heavy-Duty HT & LT Motors for Mines, Power & Steel Plants', "$base/marathon-motors/", '#31607D'],
        ['Bharat Bijlee', 'Industrial Electric Motors & Power Transmission Drives', "$base/bharat-bijlee/", '#dc2626'],
    ];

    ob_start(); ?>
    <div class="ts-wrap" style="max-width:1220px;margin:28px auto 72px;padding:0 20px;">
        <div style="border-radius:22px;padding:52px 38px;margin-bottom:40px;color:#fff;background:linear-gradient(128deg,#0b1120 0%,#0c4a6e 60%,#356B65 130%);">
            <div style="text-transform:uppercase;letter-spacing:0.15em;font-size:12px;font-weight:800;color:#C9A472;margin-bottom:10px;">Authorized OEM Ecosystem</div>
            <h1 style="font-size:clamp(28px,4vw,42px);font-weight:800;margin:0 0 12px;color:#fff;">Our 7 Authorized Principal Partners</h1>
            <p style="font-size:16px;color:#E5DFD5;margin:0;max-width:720px;line-height:1.65;">Genuine OEM equipment backed by manufacturer-trained after-sales service teams across Kolkata, Guwahati, and Maheshtala Works.</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:20px;">
            <?php foreach ($oems as $o): ?>
                <a href="<?php echo esc_url($o[2]); ?>" style="text-decoration:none;background:#fff;border:1px solid #E5DFD5;border-top:4px solid <?php echo esc_attr($o[3]); ?>;border-radius:16px;padding:24px;box-shadow:0 8px 24px rgba(30, 38, 45,0.05);display:block;">
                    <h3 style="margin:0 0 8px;font-size:19px;font-weight:800;color:#1E262D;"><?php echo esc_html($o[0]); ?></h3>
                    <p style="margin:0 0 14px;font-size:14px;color:#69665F;line-height:1.55;"><?php echo esc_html($o[1]); ?></p>
                    <span style="font-size:13px;font-weight:800;color:#31607D;">View OEM Solutions &rarr;</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}, 106);

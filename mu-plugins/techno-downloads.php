<?php
/**
 * Plugin Name: Techno Services Downloads Hub & Official OEM Catalogue Router
 */
if (!defined('ABSPATH')) exit;

function ts_get_official_oems() {
    return [
        ['key' => 'grundfos',  'name' => 'Grundfos',              'spec' => 'HVAC, Fire, Plumbing, Hydro-pneumatic & Smart Pumps', 'url' => 'https://www.grundfos.com/in',           'color' => '#31607D'],
        ['key' => 'ion',       'name' => 'Ion Exchange',          'spec' => 'WTP, High-Recovery RO, STP, ETP & ZLD Systems',       'url' => 'https://ionexchangeglobal.com/in/',     'color' => '#356B65'],
        ['key' => 'aqua',      'name' => 'Aqua Machineries',      'spec' => 'Supersized Submersible, Intake & Mine De-Watering',   'url' => 'https://www.aquapumps.com/',            'color' => '#264D66'],
        ['key' => 'sam',       'name' => 'SAM Turbo',             'spec' => 'Special Metallurgy, Process & Slurry Pumps',          'url' => 'https://www.sampumps.com/',             'color' => '#16a34a'],
        ['key' => 'premium',   'name' => 'Premium Transmission',  'spec' => 'Helical/Worm Gearboxes, Geared Motors & Couplings',   'url' => 'https://www.premium-transmission.com/', 'color' => '#d97706'],
        ['key' => 'marathon',  'name' => 'WEG / Marathon Motors', 'spec' => 'Heavy-Duty HT & LT Industrial Electric Motors',       'url' => 'https://www.marathonelectric.in/',      'color' => '#2E5775'],
        ['key' => 'bharat',    'name' => 'Bharat Bijlee',         'spec' => 'Industrial Motors, Variable Frequency Drives & Servo','url' => 'https://www.bharatbijlee.com/',         'color' => '#dc2626'],
    ];
}

add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    if (!is_page(['downloads', 'download', 'brochures', 'company-brochure', 'catalogues', 'product-catalogues'])) return $content;
    $oems = ts_get_official_oems();
    $brochure_url = '';
    $cands = glob(WP_CONTENT_DIR . '/uploads/*/*/*brochure*.pdf') ?: (glob(WP_CONTENT_DIR . '/uploads/*brochure*.pdf') ?: []);
    if (!empty($cands)) $brochure_url = str_replace(WP_CONTENT_DIR, content_url(), $cands[0]);
    ob_start(); ?>
    <style id="ts-downloads-css">
        .tsdl-wrap{max-width:1220px;margin:28px auto 76px;padding:0 20px;box-sizing:border-box;color:#1E262D}
        .tsdl-wrap *{box-sizing:border-box}
        .tsdl-hero{border-radius:24px;padding:46px 36px;margin-bottom:34px;color:#fff;background:linear-gradient(128deg,#0b1120 0%,#243442 55%,#2E5775 130%)}
        .tsdl-hero h1{margin:0 0 12px;font-size:clamp(28px,3.8vw,40px);font-weight:800;color:#fff}
        .tsdl-hero p{margin:0;font-size:15.5px;color:#dbeafe;max-width:760px;line-height:1.65}
        .tsdl-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px;margin:18px 0 40px}
        .tsdl-card{background:#fff;border:1px solid #D2C9BC;border-top:5px solid #2E5775;border-radius:16px;padding:24px;display:flex;flex-direction:column;justify-content:space-between}
        .tsdl-btn{display:inline-flex;align-items:center;gap:6px;width:fit-content;background:#2E5775;color:#fff!important;border:none;border-radius:10px;padding:11px 18px;font-size:13.5px;font-weight:800;text-decoration:none!important;cursor:pointer}
        .tsdl-oem{background:#FAF8F4;border:1px solid #E5DFD5;border-left:4px solid var(--oc);border-radius:14px;padding:20px;text-decoration:none!important;display:flex;flex-direction:column;justify-content:space-between;transition:transform .2s}
        .tsdl-oem:hover{background:#fff;transform:translateY(-3px);box-shadow:0 12px 24px rgba(30, 38, 45,.08)}
    </style>
    <div class="tsdl-wrap">
        <div class="tsdl-hero">
            <div style="font-size:11.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#93c5fd;margin-bottom:10px;">Company Documentation &amp; Principal Directory</div>
            <h1>Company Brochures &amp; Official OEM Portals</h1>
            <p>Access Techno Services Engineering Systems Pvt. Ltd. corporate documentation below. Official OEM product catalogues are accessed directly on each Authorized Principal's website.</p>
        </div>
        <h2 style="font-size:22px;font-weight:800;margin:0 0 6px;">Techno Services Company Brochures</h2>
        <div class="tsdl-grid">
            <div class="tsdl-card">
                <div><h3 style="margin:0 0 8px;font-size:18px;font-weight:800;">Corporate Brochure</h3><p style="margin:0 0 16px;font-size:14px;color:#515355;">Overview of our Pumping, Water Treatment, Power Transmission, Energy Audits, and Smart Solar Water divisions.</p></div>
                <?php if ($brochure_url): ?><a href="<?php echo esc_url($brochure_url); ?>" target="_blank" rel="noopener noreferrer" class="tsdl-btn">Download Brochure (PDF) &darr;</a>
                <?php else: ?><button type="button" class="tsdl-btn" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('Request Company Brochure PDF');}">Request Brochure PDF &rarr;</button><?php endif; ?>
            </div>
            <div class="tsdl-card" style="border-top-color:#356B65;">
                <div><h3 style="margin:0 0 8px;font-size:18px;font-weight:800;">Smart Solar Water &amp; Energy Audit Briefs</h3><p style="margin:0 0 16px;font-size:14px;color:#515355;">Solar-autonomous RO/UF systems (up to 2,000 LPD) and on-site non-intrusive pumping energy audit methodology.</p></div>
                <button type="button" class="tsdl-btn" style="background:#356B65;" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('Request Solar WTP &amp; Energy Audit Briefs');}">Request Division Brief &rarr;</button>
            </div>
        </div>
        <h2 style="font-size:22px;font-weight:800;margin:0 0 6px;">Official OEM Partner Websites &amp; Catalogues</h2>
        <div class="tsdl-grid">
            <?php foreach ($oems as $o): ?>
                <a class="tsdl-oem" style="--oc:<?php echo esc_attr($o['color']); ?>;" href="<?php echo esc_url($o['url']); ?>" target="_blank" rel="noopener noreferrer">
                    <div><h4 style="margin:0 0 6px;font-size:16.5px;font-weight:800;color:#1E262D;"><?php echo esc_html($o['name']); ?></h4><p style="margin:0 0 12px;font-size:13px;color:#69665F;"><?php echo esc_html($o['spec']); ?></p></div>
                    <span style="font-size:12.5px;font-weight:800;color:#2E5775;">Visit Official Principal Website &nearr;</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php return ob_get_clean();
}, 107);

add_action('wp_footer', function () {
    $oems = ts_get_official_oems(); ?>
    <script id="ts-downloads-oem-router">
    (function(){
        var oems = <?php echo wp_json_encode($oems); ?>;
        document.addEventListener('DOMContentLoaded', function(){
            document.querySelectorAll('.menu-item-has-children > a').forEach(function(l){
                if ((l.textContent||'').trim().toLowerCase().indexOf('download')===-1) return;
                var li = l.closest('li'); if (!li) return;
                li.querySelectorAll('.sub-menu a').forEach(function(sl){
                    var t = (sl.textContent||'').trim().toLowerCase();
                    for (var i=0;i<oems.length;i++){
                        if (t.indexOf(oems[i].key)!==-1){ sl.href=oems[i].url; sl.target='_blank'; sl.rel='noopener noreferrer'; break; }
                    }
                });
            });
            var tso = document.querySelector('.tso-wrap');
            if (tso) {
                var p = window.location.pathname.toLowerCase();
                for (var j=0;j<oems.length;j++){
                    if (p.indexOf(oems[j].key)!==-1){
                        var hero = tso.querySelector('.tso-hero') || tso.firstElementChild;
                        if (hero && !hero.querySelector('.ts-ext-oem-btn')) {
                            var a = document.createElement('a'); a.className='ts-ext-oem-btn'; a.href=oems[j].url; a.target='_blank'; a.rel='noopener noreferrer';
                            a.style.cssText='display:inline-flex;align-items:center;gap:6px;margin-top:16px;padding:10px 16px;border-radius:10px;background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.32);color:#fff;font-size:13px;font-weight:700;text-decoration:none;';
                            a.textContent='Official ' + oems[j].name + ' Website & Catalogues ↗';
                            hero.appendChild(a);
                        }
                        break;
                    }
                }
            }
        });
    })();
    </script>
    <?php
}, 99);

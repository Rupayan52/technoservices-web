<?php
/**
 * Plugin Name: Techno Services Homepage Declutter & Spotlight Tabs
 * Description: Reduces homepage vertical scroll by consolidating the Pumping Energy Audit and Smart Solar Water sections into a clean 2-tab Spotlight and tightening section pacing.
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    if (is_admin() || !is_front_page()) return; ?>
    <style id="ts-home-streamline-css">
        body.home section{scroll-margin-top:90px}
        body.home .tsbg-wrap{margin-top:34px!important;margin-bottom:42px!important}
        .tshs-tab-hidden{display:none!important}

        /* Compact 2-Tab Efficiency & Sustainability Switcher */
        .tshs-switcher{max-width:1220px;margin:34px auto 0;padding:0 20px;box-sizing:border-box}
        .tshs-bar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;background:#f8fafc;border:1px solid #cbd5e1;border-radius:16px;padding:12px 16px}
        .tshs-k{font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.12em;color:#21559B}
        .tshs-pills{display:flex;flex-wrap:wrap;gap:8px}
        .tshs-btn{padding:9px 16px;border-radius:10px;border:1px solid #cbd5e1;background:#fff;color:#334155;font-size:13px;font-weight:800;cursor:pointer;transition:all .18s}
        .tshs-btn.active,.tshs-btn:hover{background:#21559B;color:#fff;border-color:#21559B}
        .tshs-deep{font-size:12.8px;font-weight:800;color:#0284c7!important;text-decoration:none!important}
        .tshs-deep:hover{text-decoration:underline!important}
    </style>
    <?php
}, 99);

add_action('wp_footer', function () {
    if (is_admin() || !is_front_page()) return;
    $b = 'https://www.technoservicesengineering.com';
    ?>
    <script id="ts-home-streamline-js">
    document.addEventListener('DOMContentLoaded', function(){
        var h2s = Array.prototype.slice.call(document.querySelectorAll('h2'));
        var auditH2 = h2s.find(function(el){ return /pumping energy audit/i.test(el.textContent || ''); });
        var solarH2 = h2s.find(function(el){ return /smart solar water/i.test(el.textContent || ''); });
        if (!auditH2 || !solarH2) return;

        function getBlock(el){
            return el.closest('section, .elementor-section, .e-con-boxed, .e-con-full') || el.parentElement;
        }
        var auditSec = getBlock(auditH2);
        var solarSec = getBlock(solarH2);

        // Safety guard: ensure two distinct sibling-level sections
        if (!auditSec || !solarSec || auditSec === solarSec || auditSec.contains(solarSec) || solarSec.contains(auditSec)) return;

        var bar = document.createElement('div');
        bar.className = 'tshs-switcher';
        bar.id = 'ts-spotlight-tabs';
        bar.innerHTML =
            '<div class="tshs-bar">' +
                '<div>' +
                    '<div class="tshs-k">Efficiency &amp; Sustainability Spotlights</div>' +
                    '<div style="font-size:13px;color:#475569;font-weight:600;">Switch between our two flagship energy &amp; renewable solutions</div>' +
                '</div>' +
                '<div class="tshs-pills">' +
                    '<button type="button" class="tshs-btn active" data-t="audit">01. Pumping Energy Audits</button>' +
                    '<button type="button" class="tshs-btn" data-t="solar">02. Smart Solar Water &amp; Carbon</button>' +
                '</div>' +
                '<a id="tshsDeepLink" class="tshs-deep" href="<?php echo esc_js("$b/energy-audits/"); ?>">Open Full Tariff ROI Estimator &rarr;</a>' +
            '</div>';

        auditSec.parentNode.insertBefore(bar, auditSec);
        solarSec.classList.add('tshs-tab-hidden');

        var link = document.getElementById('tshsDeepLink');
        bar.querySelectorAll('.tshs-btn').forEach(function(btn){
            btn.addEventListener('click', function(){
                bar.querySelectorAll('.tshs-btn').forEach(function(b){ b.classList.remove('active'); });
                btn.classList.add('active');
                if (btn.dataset.t === 'audit') {
                    auditSec.classList.remove('tshs-tab-hidden');
                    solarSec.classList.add('tshs-tab-hidden');
                    link.href = '<?php echo esc_js("$b/energy-audits/"); ?>';
                    link.innerHTML = 'Open Full Tariff ROI Estimator &rarr;';
                } else {
                    solarSec.classList.remove('tshs-tab-hidden');
                    auditSec.classList.add('tshs-tab-hidden');
                    link.href = '<?php echo esc_js("$b/renewable-energy-products/"); ?>';
                    link.innerHTML = 'Explore Smart Solar Water Division &rarr;';
                }
            });
        });
    });
    </script>
    <?php
}, 105);

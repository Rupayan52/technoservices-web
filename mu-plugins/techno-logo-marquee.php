<?php
/**
 * Plugin Name: Techno Services Executive Brand Logo Marquee
 * Description: Replaces the homepage text-pill marquee with self-hosted OEM and Core-Sector Client brand logos, soft fade masks, and pause-on-hover.
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    if (is_admin() || !is_front_page()) return; ?>
    <style id="ts-logo-marquee-css">
        .tslm-section{
            width:100%;padding:42px 0 46px;background:linear-gradient(180deg,#ffffff 0%,#FAF8F4 100%);
            border-top:1px solid #E5DFD5;border-bottom:1px solid #E5DFD5;overflow:hidden;box-sizing:border-box;
        }
        .tslm-section *{box-sizing:border-box}
        .tslm-hd{text-align:center;max-width:920px;margin:0 auto 24px;padding:0 20px}
        .tslm-kicker{font-size:11.5px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:#515355;margin:0}
        .tslm-row-label{
            max-width:1240px;margin:0 auto 10px;padding:0 24px;display:flex;align-items:center;gap:10px;
            font-size:10.5px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#69665F;
        }
        .tslm-row-label::after{content:'';flex:1;height:1px;background:#E5DFD5}

        .tslm-viewport{
            position:relative;width:100%;overflow:hidden;padding:8px 0;
            -webkit-mask-image:linear-gradient(to right,transparent 0%,#000 7%,#000 93%,transparent 100%);
            mask-image:linear-gradient(to right,transparent 0%,#000 7%,#000 93%,transparent 100%);
        }
        .tslm-track{display:flex;align-items:center;gap:18px;width:max-content;will-change:transform}
        .tslm-track.oem-track{animation:tslmScrollLeft 34s linear infinite}
        .tslm-track.client-track{animation:tslmScrollRight 52s linear infinite}
        .tslm-viewport:hover .tslm-track{animation-play-state:paused}

        /* Row 1: Authorized OEM Architectural Logo Cards (Full Color, Clickable) */
        .tslm-oem-card{
            display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:10px;
            height:68px;min-width:196px;padding:12px 24px;
            background:#ffffff;border:1px solid #D2C9BC;border-bottom:2px solid #2E5775;border-radius:14px;
            box-shadow:0 6px 18px rgba(30, 38, 45,.05);text-decoration:none!important;flex-shrink:0;
            transition:transform .2s cubic-bezier(.16,1,.3,1),box-shadow .2s ease,border-color .2s ease;
        }
        .tslm-oem-card:hover{transform:translateY(-3px);box-shadow:0 14px 28px rgba(46, 87, 117,.14);border-color:#2E5775}
        .tslm-oem-card img{max-height:36px!important;max-width:154px!important;width:auto!important;height:auto!important;object-fit:contain;display:block}
        .tslm-oem-fallback{font-size:13.5px;font-weight:800;color:#243442;white-space:nowrap;letter-spacing:-0.01em}
        .tslm-oem-dot{width:7px;height:7px;border-radius:50%;background:#2E5775;flex-shrink:0}

        /* Row 2: Core-Sector Clients (Sleek Grayscale -> Full Color on Hover) */
        .tslm-cli-card{
            display:inline-flex!important;align-items:center!important;justify-content:center!important;
            height:58px;min-width:158px;padding:10px 22px;
            background:#ffffff;border:1px solid #E5DFD5;border-radius:12px;flex-shrink:0;
            transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease;
        }
        .tslm-cli-card:hover{transform:translateY(-2px);border-color:#93c5fd;box-shadow:0 8px 18px rgba(30, 38, 45,.06)}
        .tslm-cli-card img{
            max-height:32px!important;max-width:132px!important;width:auto!important;height:auto!important;
            object-fit:contain;display:block;
            filter:none;opacity:.96;transition:filter .22s ease,transform .22s ease;
        }
        .tslm-cli-card:hover img{filter:none;opacity:1;transform:scale(1.04)}
        .tslm-cli-fallback{font-size:12.5px;font-weight:800;color:#3A3F44;letter-spacing:.02em;text-transform:uppercase;white-space:nowrap}

        @keyframes tslmScrollLeft{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
        @keyframes tslmScrollRight{0%{transform:translateX(-50%)}100%{transform:translateX(0)}}

        @media(max-width:640px){
            .tslm-oem-card{height:58px;min-width:162px;padding:10px 18px}
            .tslm-oem-card img{max-height:30px!important;max-width:128px!important}
            .tslm-cli-card{height:50px;min-width:136px;padding:8px 16px}
            .tslm-cli-card img{max-height:26px!important;max-width:108px!important}
        }
    
        /* VISIBILITY FIX: Recolor white-on-transparent logos + crisp fallback wordmarks */
        
        .tslm-wordmark-fb{display:inline-flex!important;align-items:center!important;justify-content:center!important;font-size:13.5px!important;font-weight:800!important;letter-spacing:.04em!important;text-transform:uppercase!important;color:#243442!important;text-align:center!important;padding:4px 8px!important;line-height:1.2!important}
    </style>
    <?php
}, 98);

add_action('wp_footer', function () {
    if (is_admin() || !is_front_page()) return;
    $b = 'https://www.technoservicesengineering.com';
    $u = "$b/wp-content/uploads/ts-logos";
    ?>
    <script id="ts-logo-marquee-js">
    document.addEventListener('DOMContentLoaded', function(){
        var HAS_LOGO = new Set(["grundfos","aqua-machineries","sam-turbo","bharat-bijlee","tata-steel","ntpc","iocl","itc","infosys","wipro","larsen-toubro","oil-india","jindal","dalmia-cement","shapoorji-pallonji","taj-bengal","the-westin","novotel","hyatt-regency","ambuja-realty","ps-group","primarc","ion-exchange","premium-transmission","weg-marathon"]);
        var BASE = '<?php echo esc_js($b); ?>';
        var U = '<?php echo esc_js($u); ?>';

        var target = null;
        document.querySelectorAll('section, div').forEach(function(el){
            if (target) return;
            var txt = (el.textContent || '');
            if (/AUTHORIZED PARTNER TO 7 GLOBAL OEMS/i.test(txt) && el.offsetHeight > 80 && el.offsetHeight < 520) {
                if (el.querySelectorAll('span, a, div').length >= 10) target = el;
            }
        });
        if (!target) return;
        while (target.parentElement && target.parentElement.tagName !== 'BODY' && target.offsetHeight < 120) {
            target = target.parentElement;
        }

        var OEMS = [
            {slug:'grundfos',             name:'Grundfos',             url: BASE + '/grundfos/'},
            {slug:'ion-exchange',         name:'Ion Exchange',         url: BASE + '/ion-exchange/'},
            {slug:'aqua-machineries',     name:'Aqua Machineries',     url: BASE + '/aqua-machineries-pvt-ltd/'},
            {slug:'sam-turbo',            name:'SAM Turbo',            url: BASE + '/sam-turbo-industry-pvt-ltd/'},
            {slug:'premium-transmission', name:'Premium Transmission', url: BASE + '/premium/'},
            {slug:'weg-marathon',         name:'WEG / Marathon',       url: BASE + '/marathon-motors/'},
            {slug:'bharat-bijlee',        name:'Bharat Bijlee',        url: BASE + '/bharat-bijlee/'}
        ];

        var CLIENTS = [
            {slug:'tata-steel',         name:'Tata Steel'},
            {slug:'ntpc',               name:'NTPC Limited'},
            {slug:'iocl',               name:'IndianOil (IOCL)'},
            {slug:'itc',                name:'ITC Limited'},
            {slug:'infosys',            name:'Infosys'},
            {slug:'wipro',              name:'Wipro'},
            {slug:'larsen-toubro',      name:'Larsen & Toubro'},
            {slug:'oil-india',          name:'Oil India'},
            {slug:'jindal',             name:'Jindal Power'},
            {slug:'dalmia-cement',      name:'Dalmia Cement'},
            {slug:'shapoorji-pallonji', name:'Shapoorji Pallonji'},
            {slug:'taj-bengal',         name:'Taj Bengal'},
            {slug:'the-westin',         name:'The Westin'},
            {slug:'novotel',            name:'Novotel'},
            {slug:'hyatt-regency',      name:'Hyatt Regency'},
            {slug:'ambuja-realty',      name:'Ambuja Realty'},
            {slug:'ps-group',           name:'PS Group'},
            {slug:'primarc',            name:'Primarc'},
            {slug:'mes-panagarh',       name:'MES Panagarh'}
        ];

        function oemCard(o){
            var inner = HAS_LOGO.has(o.slug)
                ? '<img src="' + U + '/' + o.slug + '.png?v=3" alt="' + o.name + '" title="' + o.name + '" loading="eager">'
                : '<span class="tslm-oem-dot"></span><span class="tslm-oem-fallback">' + o.name + '</span>';
            return '<a class="tslm-oem-card" href="' + o.url + '" aria-label="' + o.name + '">' + inner + '</a>';
        }

        function cliCard(c){
            var inner = HAS_LOGO.has(c.slug)
                ? '<img src="' + U + '/' + c.slug + '.png?v=3" alt="' + c.name + '" title="' + c.name + '" loading="eager">'
                : '<span class="tslm-cli-fallback">' + c.name + '</span>';
            return '<div class="tslm-cli-card" title="' + c.name + '">' + inner + '</div>';
        }

        var oemTrack = OEMS.map(oemCard).join('');
        var cliTrack = CLIENTS.map(cliCard).join('');

        var sec = document.createElement('section');
        sec.className = 'tslm-section';
        sec.id = 'ts-executive-logo-marquee';
        sec.innerHTML =
            '<div class="tslm-hd">' +
                '<p class="tslm-kicker">Authorized Partner to 7 Global OEMs &amp; Trusted by India&#8217;s Core-Sector Leaders</p>' +
            '</div>' +
            '<div class="tslm-row-label">Authorized OEM Principals</div>' +
            '<div class="tslm-viewport"><div class="tslm-track oem-track">' + oemTrack + oemTrack + '</div></div>' +
            '<div class="tslm-row-label" style="margin-top:18px;">Trusted Across PSUs, Defence, Core Industry &amp; Hospitality</div>' +
            '<div class="tslm-viewport"><div class="tslm-track client-track">' + cliTrack + cliTrack + '</div></div>';

        target.parentNode.replaceChild(sec, target);
    });
    </script>
    <?php
}, 108);

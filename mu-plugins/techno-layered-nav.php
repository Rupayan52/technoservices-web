<?php
/**
 * Plugin Name: Techno Services Layered Header & Designer Mega-Menu
 * Description: Executive B2B industrial header with slim dark utility bar, single-line precision nav, floating architectural mega-panels, and mobile drawer.
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    if (is_admin()) return; ?>
    <style id="ts-layered-nav-css">
        /* Suppress Astra Header Builder cleanly */
        body.ts-layered-nav-active header#masthead{display:none!important}

        /* Scoped Astra Reset (prevents theme padding, ul indents, and button wrapping) */
        #ts-util-bar,#ts-util-bar *,#ts-mega-nav,#ts-mega-nav *{
            box-sizing:border-box!important;
            font-family:'Plus Jakarta Sans','Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif!important;
            letter-spacing:-0.01em;
        }
        #ts-mega-nav ul,#ts-mega-nav li{
            margin:0!important;padding:0!important;list-style:none!important;background:none!important;border:0!important;
        }
        #ts-mega-nav button{
            margin:0!important;min-height:0!important;box-shadow:none!important;text-transform:none!important;letter-spacing:-0.01em!important;
        }

        /* 1. Slim Architectural Utility Strip */
        #ts-util-bar{
            background:#070e1c!important;color:#94a3b8!important;border-bottom:1px solid rgba(148,163,184,.14)!important;
            position:relative;z-index:900;font-size:11.8px!important;line-height:1.2!important;
        }
        .tsu-in{
            max-width:1280px;margin:0 auto!important;padding:0 24px!important;height:38px!important;
            display:flex!important;align-items:center!important;justify-content:space-between!important;gap:16px!important;
        }
        .tsu-left,.tsu-right{display:flex!important;align-items:center!important;gap:12px!important;white-space:nowrap!important}
        .tsu-loc{color:#93c5fd!important;font-weight:600!important;display:inline-flex!important;align-items:center!important;gap:6px!important}
        .tsu-sep{width:1px;height:12px;background:rgba(148,163,184,.25);display:inline-block}
        .tsu-link{
            color:#cbd5e1!important;text-decoration:none!important;font-weight:500!important;font-size:11.8px!important;
            display:inline-flex!important;align-items:center!important;gap:5px!important;padding:0!important;line-height:1.2!important;transition:color .15s ease;
        }
        .tsu-link:hover{color:#ffffff!important}
        .tsu-audit-pill{
            display:inline-flex!important;align-items:center!important;gap:6px!important;
            background:rgba(33,85,155,.35)!important;border:1px solid rgba(96,165,250,.38)!important;
            color:#e0f2fe!important;padding:4px 10px!important;border-radius:999px!important;
            font-size:11px!important;font-weight:700!important;line-height:1!important;text-decoration:none!important;transition:all .18s ease;
        }
        .tsu-audit-pill:hover{background:#21559B!important;border-color:#60a5fa!important;color:#fff!important}
        .tsu-dot{width:6px;height:6px;border-radius:50%;background:#34d399;box-shadow:0 0 8px rgba(52,211,153,.8);display:inline-block}

        /* 2. Sticky Glass-White Main Navigation Bar */
        #ts-mega-nav{
            background:rgba(255,255,255,.96)!important;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);
            border-bottom:1px solid rgba(15,23,42,.08)!important;box-shadow:0 4px 24px rgba(15,23,42,.04)!important;
            position:sticky;top:0;z-index:899;
        }
        body.admin-bar #ts-mega-nav{top:32px}
        .tsmn-in{
            max-width:1280px;margin:0 auto!important;padding:0 24px!important;height:72px!important;
            display:flex!important;align-items:center!important;justify-content:space-between!important;gap:20px!important;
        }

        /* Brand Lockup */
        .tsmn-brand{display:inline-flex!important;align-items:center!important;gap:12px!important;text-decoration:none!important;flex-shrink:0!important}
        .tsmn-logo-box{
            width:40px;height:40px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0;
            display:flex!important;align-items:center!important;justify-content:center!important;overflow:hidden;flex-shrink:0;
        }
        .tsmn-logo-box img{max-height:30px!important;max-width:30px!important;width:auto!important;display:block!important}
        .tsmn-btxt strong{display:block!important;font-size:16px!important;font-weight:800!important;color:#0b172a!important;line-height:1.1!important;letter-spacing:-0.02em!important}
        .tsmn-btxt span{display:block!important;font-size:9.5px!important;font-weight:700!important;letter-spacing:.14em!important;text-transform:uppercase!important;color:#21559B!important;margin-top:3px!important;line-height:1!important}

        /* Single-Line Precision Nav Triggers */
        .tsmn-list{display:flex!important;align-items:center!important;gap:4px!important;height:100%!important}
        .tsmn-item{position:static!important;height:100%!important;display:flex!important;align-items:center!important}
        .tsmn-trig{
            position:relative!important;background:transparent!important;border:none!important;
            padding:10px 14px!important;border-radius:9px!important;
            font-size:13.5px!important;font-weight:600!important;line-height:1!important;
            color:#1e293b!important;cursor:pointer!important;white-space:nowrap!important;
            display:inline-flex!important;align-items:center!important;gap:6px!important;
            text-decoration:none!important;transition:color .16s ease,background .16s ease;
        }
        .tsmn-trig::after{
            content:'';position:absolute;left:14px;right:14px;bottom:2px;height:2px;border-radius:2px;
            background:#21559B;transform:scaleX(0);transform-origin:center;transition:transform .2s cubic-bezier(.16,1,.3,1);
        }
        .tsmn-item:hover .tsmn-trig,.tsmn-item.ts-open .tsmn-trig,.tsmn-trig:hover{
            color:#21559B!important;background:rgba(33,85,155,.05)!important;
        }
        .tsmn-item:hover .tsmn-trig::after,.tsmn-item.ts-open .tsmn-trig::after{transform:scaleX(1)}
        .tsmn-chev{width:13px;height:13px;opacity:.55;transition:transform .2s ease,opacity .2s ease;flex-shrink:0}
        .tsmn-item:hover .tsmn-chev,.tsmn-item.ts-open .tsmn-chev{transform:rotate(180deg);opacity:1;color:#21559B}

        /* Floating Elevated Mega-Panel with Seamless Hover Bridge */
        .tsmn-panel-wrap{
            position:absolute;left:0;right:0;top:100%;padding:12px 24px 0!important;
            opacity:0;visibility:hidden;transform:translateY(8px);pointer-events:none;
            transition:opacity .2s cubic-bezier(.16,1,.3,1),transform .2s cubic-bezier(.16,1,.3,1),visibility .2s;
            z-index:905;
        }
        .tsmn-panel-wrap::before{content:'';position:absolute;top:-14px;left:0;right:0;height:16px}
        .tsmn-item:hover .tsmn-panel-wrap,.tsmn-item.ts-open .tsmn-panel-wrap{
            opacity:1;visibility:visible;transform:translateY(0);pointer-events:auto;
        }
        .tsmn-sheet{
            max-width:1232px;margin:0 auto!important;background:#ffffff!important;
            border:1px solid rgba(15,23,42,.09)!important;border-radius:18px!important;
            box-shadow:0 28px 60px -12px rgba(11,17,32,.22),0 4px 16px rgba(15,23,42,.06)!important;
            overflow:hidden!important;
        }

        /* Editorial Grid Layouts inside Sheet */
        .tsmn-split-4{display:grid!important;grid-template-columns:1fr 1fr 1fr 310px!important}
        .tsmn-split-3{display:grid!important;grid-template-columns:1fr 1fr 330px!important}
        .tsmn-split-oem{display:grid!important;grid-template-columns:1fr 310px!important}

        .tsmn-col{padding:24px 22px!important;border-right:1px solid #f1f5f9!important}
        .tsmn-col-hd{
            display:flex!important;align-items:center!important;justify-content:space-between!important;
            padding-bottom:12px!important;margin-bottom:10px!important;border-bottom:1px solid #f1f5f9!important;
            text-decoration:none!important;
        }
        .tsmn-col-title{display:inline-flex!important;align-items:center!important;gap:8px!important;font-size:12.5px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.06em!important;color:#0f294d!important}
        .tsmn-ico{
            width:26px;height:26px;border-radius:7px;background:#eff6ff;color:#21559B;
            display:inline-flex!important;align-items:center!important;justify-content:center!important;flex-shrink:0;
        }
        .tsmn-ico.teal{background:#f0fdfa;color:#0f766e}
        .tsmn-ico.amber{background:#fffbeb;color:#d97706}
        .tsmn-col-hd:hover .tsmn-col-title{color:#21559B!important}

        /* Crisp Compact Links */
        .tsmn-links{display:flex!important;flex-direction:column!important;gap:2px!important}
        .tsmn-links a{
            display:flex!important;align-items:center!important;justify-content:space-between!important;gap:8px!important;
            padding:8px 10px!important;margin:0 -10px!important;border-radius:9px!important;
            text-decoration:none!important;transition:background .15s ease;
        }
        .tsmn-links a:hover{background:#f1f5f9!important}
        .tsmn-lt{display:block!important;font-size:13.3px!important;font-weight:600!important;color:#0f172a!important;line-height:1.25!important}
        .tsmn-links a:hover .tsmn-lt{color:#21559B!important}
        .tsmn-ld{display:block!important;font-size:11.5px!important;font-weight:400!important;color:#64748b!important;margin-top:2px!important;line-height:1.3!important}
        .tsmn-tag{
            font-size:9.5px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.06em!important;
            padding:3px 7px!important;border-radius:6px!important;line-height:1!important;white-space:nowrap!important;flex-shrink:0;
        }
        .tsmn-tag.solar{background:#dcfce7!important;color:#15803d!important}
        .tsmn-tag.roi{background:#dbeafe!important;color:#1d4ed8!important}

        /* Dark Executive Spotlight Column */
        .tsmn-spot{
            background:linear-gradient(155deg,#091428 0%,#122b54 60%,#1c4480 100%)!important;
            padding:24px!important;color:#fff!important;display:flex!important;flex-direction:column!important;justify-content:space-between!important;gap:14px!important;
        }
        .tsmn-spot-k{font-size:10px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.12em!important;color:#7dd3fc!important;margin-bottom:6px!important}
        .tsmn-spot h4{margin:0 0 8px!important;font-size:16.5px!important;font-weight:800!important;color:#fff!important;line-height:1.3!important}
        .tsmn-spot p{margin:0!important;font-size:12.4px!important;color:#cbd5e1!important;line-height:1.55!important}
        .tsmn-spot-stat{
            background:rgba(255,255,255,.07)!important;border:1px solid rgba(147,197,253,.2)!important;
            border-radius:11px!important;padding:11px 13px!important;margin:4px 0!important;
        }
        .tsmn-spot-stat strong{display:block!important;font-size:18px!important;font-weight:800!important;color:#34d399!important;line-height:1.15!important}
        .tsmn-spot-stat span{display:block!important;font-size:11px!important;color:#bfdbfe!important;margin-top:2px!important}
        .tsmn-spot-links{display:flex!important;flex-direction:column!important;gap:6px!important;padding-top:10px!important;border-top:1px solid rgba(148,163,184,.18)!important}
        .tsmn-spot-links a{
            font-size:12.3px!important;font-weight:600!important;color:#e2e8f0!important;text-decoration:none!important;
            display:flex!important;align-items:center!important;justify-content:space-between!important;padding:4px 0!important;
        }
        .tsmn-spot-links a:hover{color:#7dd3fc!important}
        .tsmn-spot-btn{
            display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:7px!important;
            background:#ffffff!important;color:#0b1c39!important;padding:10px 14px!important;border-radius:9px!important;
            font-size:12.6px!important;font-weight:800!important;text-decoration:none!important;line-height:1!important;transition:transform .15s ease;
        }
        .tsmn-spot-btn:hover{transform:translateY(-1px);background:#f0f9ff!important}

        /* OEM Grid Inside Sheet */
        .tsmn-oem-wrap{padding:22px 24px!important}
        .tsmn-oem-grid{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:10px!important}
        .tsmn-oem{
            display:block!important;padding:12px 14px!important;border-radius:11px!important;
            background:#f8fafc!important;border:1px solid #e2e8f0!important;text-decoration:none!important;
            transition:all .16s ease;
        }
        .tsmn-oem:hover{background:#eff6ff!important;border-color:#93c5fd!important;transform:translateY(-1px)}
        .tsmn-oem-top{display:flex!important;align-items:center!important;justify-content:space-between!important;margin-bottom:4px!important}
        .tsmn-oem strong{font-size:13.5px!important;font-weight:800!important;color:#0f294d!important;line-height:1.2!important}
        .tsmn-oem em{font-style:normal!important;font-size:9.5px!important;font-weight:700!important;text-transform:uppercase!important;color:#21559B!important;background:#dbeafe!important;padding:2px 6px!important;border-radius:5px!important;line-height:1!important}
        .tsmn-oem span{display:block!important;font-size:11.6px!important;color:#475569!important;line-height:1.38!important}

        /* Bottom Micro-Strip Inside Sheet */
        .tsmn-sfoot{
            background:#f8fafc!important;border-top:1px solid #e2e8f0!important;padding:11px 24px!important;
            display:flex!important;align-items:center!important;justify-content:space-between!important;gap:12px!important;
            font-size:12px!important;color:#475569!important;
        }
        .tsmn-sfoot a{font-weight:700!important;color:#21559B!important;text-decoration:none!important;white-space:nowrap!important}
        .tsmn-sfoot a:hover{text-decoration:underline!important}

        /* Designer Primary CTA Button */
        .tsmn-cta{
            background:linear-gradient(135deg,#21559B 0%,#153b73 100%)!important;
            color:#ffffff!important;border:1px solid rgba(255,255,255,.12)!important;border-radius:10px!important;
            padding:10px 18px!important;font-size:13px!important;font-weight:700!important;line-height:1!important;
            cursor:pointer!important;white-space:nowrap!important;flex-shrink:0!important;
            display:inline-flex!important;align-items:center!important;gap:7px!important;
            box-shadow:0 4px 12px rgba(33,85,155,.26)!important;transition:transform .16s ease,box-shadow .16s ease;
        }
        .tsmn-cta:hover{transform:translateY(-1px);box-shadow:0 8px 18px rgba(33,85,155,.35)!important;background:linear-gradient(135deg,#2563eb 0%,#1d4ed8 100%)!important}

        /* Mobile Drawer */
        .tsmn-burger{
            display:none!important;background:#f1f5f9!important;border:1px solid #cbd5e1!important;border-radius:9px!important;
            padding:9px 13px!important;font-size:13px!important;font-weight:700!important;color:#0f294d!important;cursor:pointer!important;line-height:1!important;
        }
        #ts-mob-drawer{display:none;background:#ffffff;border-bottom:2px solid #21559B;padding:12px 20px 22px!important;max-height:80vh;overflow-y:auto;box-shadow:0 20px 40px rgba(15,23,42,.15)}
        #ts-mob-drawer.open{display:block!important}
        .tsmd-grp{border-bottom:1px solid #e2e8f0!important;padding:10px 0!important}
        .tsmd-hd{width:100%!important;background:none!important;border:none!important;padding:6px 0!important;display:flex!important;justify-content:space-between!important;align-items:center!important;font-size:14px!important;font-weight:800!important;color:#0f294d!important;cursor:pointer!important;text-align:left!important}
        .tsmd-sub{display:none;padding:8px 0 4px 12px!important;flex-direction:column!important;gap:9px!important}
        .tsmd-grp.open .tsmd-sub{display:flex!important}
        .tsmd-sub a{font-size:13.2px!important;font-weight:600!important;color:#334155!important;text-decoration:none!important}

        @media(max-width:1120px){
            .tsmn-list{display:none!important}
            .tsmn-burger{display:inline-flex!important;align-items:center!important;gap:6px!important}
            .tsu-loc,.tsu-sep.loc-sep{display:none!important}
        }
        @media(max-width:640px){
            .tsu-in{padding:0 12px!important;height:34px!important;justify-content:center!important}
            .tsu-right{display:none!important}
            .tsu-left{gap:10px!important;justify-content:center!important}
            .tsmn-in{padding:0 12px!important;height:60px!important;gap:8px!important;max-width:100vw!important;overflow:hidden!important}
            .tsmn-brand{gap:8px!important;min-width:0!important;flex:1 1 auto!important}
            .tsmn-logo-box{width:34px!important;height:34px!important;border-radius:9px!important}
            .tsmn-logo-box img{max-height:24px!important;max-width:24px!important}
            .tsmn-btxt strong{font-size:14.2px!important;white-space:nowrap!important}
            .tsmn-btxt span{display:none!important}
            .tsmn-cta{padding:8px 11px!important;font-size:11.6px!important;border-radius:8px!important;gap:4px!important}
            .tsmn-cta svg{width:12px!important;height:12px!important}
            .tsmn-burger{width:38px!important;height:38px!important;padding:0!important;justify-content:center!important;border-radius:9px!important}
            .tsmn-burger-txt{display:none!important}
        }
    </style>
    <?php
}, 5);

add_action('wp_body_open', function () {
    if (is_admin()) return;
    $b = 'https://www.technoservicesengineering.com';
    $logo = get_site_icon_url(192);
    if (!$logo && has_custom_logo()) {
        $img = wp_get_attachment_image_src(get_theme_mod('custom_logo'), 'medium');
        if (!empty($img[0])) $logo = $img[0];
    }
    $chev = '<svg class="tsmn-chev" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 7.5L10 12.5L15 7.5"/></svg>';
    ?>
    <div id="ts-util-bar">
        <div class="tsu-in">
            <div class="tsu-left">
                <span class="tsu-loc">Est. 2007 &bull; Kolkata HQ &middot; Guwahati &middot; Maheshtala Works</span>
                <span class="tsu-sep loc-sep"></span>
                <a class="tsu-link" href="tel:+919831690211">+91 98316 90211</a>
                <span class="tsu-sep"></span>
                <a class="tsu-link" href="tel:03335101659">033 3510 1659</a>
            </div>
            <div class="tsu-right">
                <a class="tsu-audit-pill" href="<?php echo esc_url("$b/energy-audits/"); ?>"><span class="tsu-dot"></span> Pumping Energy Audits</a>
                <span class="tsu-sep"></span>
                <a class="tsu-link" href="<?php echo esc_url("$b/downloads/"); ?>">Corporate Profile</a>
                <span class="tsu-sep"></span>
                <a class="tsu-link" href="<?php echo esc_url("$b/careers/"); ?>">Careers &amp; Team</a>
                <span class="tsu-sep"></span>
                <a class="tsu-link" href="https://www.linkedin.com/company/techno-services-engineering-systems-pvt-ltd/" target="_blank" rel="noopener noreferrer">LinkedIn &nearr;</a>
            </div>
        </div>
    </div>

    <nav id="ts-mega-nav" aria-label="Primary Engineering Navigation">
        <div class="tsmn-in">
            <a class="tsmn-brand" href="<?php echo esc_url("$b/"); ?>">
                <?php if ($logo): ?><span class="tsmn-logo-box"><img src="<?php echo esc_url($logo); ?>" alt="Techno Services"></span><?php endif; ?>
                <div class="tsmn-btxt">
                    <strong>Techno Services</strong>
                    <span>Concept to Commissioning</span>
                </div>
            </a>

            <ul class="tsmn-list">
                <!-- 1. SOLUTIONS & DIVISIONS -->
                <li class="tsmn-item">
                    <button type="button" class="tsmn-trig" aria-expanded="false">Solutions &amp; Divisions <?php echo $chev; ?></button>
                    <div class="tsmn-panel-wrap">
                        <div class="tsmn-sheet">
                            <div class="tsmn-split-4">
                                <div class="tsmn-col">
                                    <a class="tsmn-col-hd" href="<?php echo esc_url("$b/pumping/"); ?>">
                                        <span class="tsmn-col-title">
                                            <span class="tsmn-ico"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="7"/><path d="M12 5V2M19 12h3M12 22v-3M2 12h3"/></svg></span>
                                            Pumping Systems
                                        </span>
                                        <span style="font-size:12px;color:#21559B;font-weight:700;">&rarr;</span>
                                    </a>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/intake/"); ?>"><div><span class="tsmn-lt">River Water &amp; Barge Intake</span><span class="tsmn-ld">Variable monsoon-level raw water stations</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/slurry/"); ?>"><div><span class="tsmn-lt">Slurry &amp; Ash Handling</span><span class="tsmn-ld">High-chrome abrasive industrial pumping</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/mine-de-watering/"); ?>"><div><span class="tsmn-lt">Mine De-Watering (HT/LT)</span><span class="tsmn-ld">Pontoon &amp; high-head pit clearance</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/hydropneumatic-systems/"); ?>"><div><span class="tsmn-lt">Hydropneumatic Boosters</span><span class="tsmn-ld">IE5 pressure-managed commercial stations</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/hvac-pumps/"); ?>"><div><span class="tsmn-lt">HVAC &amp; Chilled Water</span><span class="tsmn-ld">Variable-flow building utility loops</span></div></a></li>
                                    </ul>
                                </div>

                                <div class="tsmn-col">
                                    <a class="tsmn-col-hd" href="<?php echo esc_url("$b/treatment/"); ?>">
                                        <span class="tsmn-col-title">
                                            <span class="tsmn-ico teal"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg></span>
                                            Water &amp; Solar
                                        </span>
                                        <span style="font-size:12px;color:#0f766e;font-weight:700;">&rarr;</span>
                                    </a>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/wtp/"); ?>"><div><span class="tsmn-lt">Water Treatment Plants (WTP)</span><span class="tsmn-ld">Clarification, filtration &amp; process water</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/ro/"); ?>"><div><span class="tsmn-lt">Industrial High-Recovery RO</span><span class="tsmn-ld">Boiler feed &amp; demineralization plants</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/etp-stp/"); ?>"><div><span class="tsmn-lt">ETP &amp; STP Water Recycling</span><span class="tsmn-ld">CPCB/NGT compliant reuse up to 1,200+ KLD</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/renewable-energy-products/"); ?>"><div><span class="tsmn-lt">Smart Solar Potable Water</span><span class="tsmn-ld">Off-grid PV pumping &amp; mineral balancing</span></div><span class="tsmn-tag solar">Solar</span></a></li>
                                    </ul>
                                </div>

                                <div class="tsmn-col">
                                    <a class="tsmn-col-hd" href="<?php echo esc_url("$b/power-transmission/"); ?>">
                                        <span class="tsmn-col-title">
                                            <span class="tsmn-ico amber"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg></span>
                                            Drives &amp; Motors
                                        </span>
                                        <span style="font-size:12px;color:#d97706;font-weight:700;">&rarr;</span>
                                    </a>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/ht-motor/"); ?>"><div><span class="tsmn-lt">HT Motors (Up to 11 kV)</span><span class="tsmn-ld">Heavy-duty drives for core sectors</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/lt-motor/"); ?>"><div><span class="tsmn-lt">LT, IE3/IE5 &amp; Slip Ring Motors</span><span class="tsmn-ld">High-efficiency &amp; hazardous-area builds</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/power-transmission/"); ?>"><div><span class="tsmn-lt">Gearboxes &amp; Fluid Couplings</span><span class="tsmn-ld">Helical, worm &amp; drop-in retrofits</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/automation/"); ?>"><div><span class="tsmn-lt">VFD Panels &amp; Automation</span><span class="tsmn-ld">PLC/SCADA &amp; energy-saving drive controls</span></div></a></li>
                                    </ul>
                                </div>

                                <div class="tsmn-spot">
                                    <div>
                                        <div class="tsmn-spot-k">Flagship Diagnostic Desk</div>
                                        <h4>Non-Intrusive Pumping Energy Audits</h4>
                                        <p>Clamp-on ultrasonic flow &amp; 3-phase power logging with zero plant shutdown.</p>
                                    </div>
                                    <div class="tsmn-spot-stat">
                                        <strong>20% – 35% kWh Saved</strong>
                                        <span>Typical 12–18 month audit-verified payback</span>
                                    </div>
                                    <div class="tsmn-spot-links">
                                        <a href="<?php echo esc_url("$b/contact-us/"); ?>"><span>Maheshtala Works &amp; Assembly</span><span>&rarr;</span></a>
                                        <a href="<?php echo esc_url("$b/contact-us/"); ?>"><span>24&times;7 Field Service &amp; AMC Desk</span><span>&rarr;</span></a>
                                    </div>
                                    <a class="tsmn-spot-btn" href="<?php echo esc_url("$b/energy-audits/"); ?>">Launch Regional ROI Estimator &rarr;</a>
                                </div>
                            </div>
                            <div class="tsmn-sfoot">
                                <span><strong>Case-Specific Engineering:</strong> Every system is sized individually to site duty—never self-selected from generic catalog curves.</span>
                                <a href="<?php echo esc_url("$b/downloads/"); ?>">Company Brochures &amp; Official OEM Portals &rarr;</a>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 2. AUTHORIZED OEMS -->
                <li class="tsmn-item">
                    <button type="button" class="tsmn-trig" aria-expanded="false">Authorized OEMs <?php echo $chev; ?></button>
                    <div class="tsmn-panel-wrap">
                        <div class="tsmn-sheet">
                            <div class="tsmn-split-oem">
                                <div class="tsmn-oem-wrap">
                                    <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:#64748b;margin-bottom:12px;">7 Authorized Global &amp; Indian Principals</div>
                                    <div class="tsmn-oem-grid">
                                        <a class="tsmn-oem" href="<?php echo esc_url("$b/grundfos/"); ?>"><div class="tsmn-oem-top"><strong>Grundfos</strong><em>Pumping</em></div><span>Intelligent commercial, HVAC, booster &amp; dosing pumps</span></a>
                                        <a class="tsmn-oem" href="<?php echo esc_url("$b/ion-exchange/"); ?>"><div class="tsmn-oem-top"><strong>Ion Exchange</strong><em>Water</em></div><span>WTP, high-recovery RO, ETP, STP &amp; recycling plants</span></a>
                                        <a class="tsmn-oem" href="<?php echo esc_url("$b/aqua-machineries/"); ?>"><div class="tsmn-oem-top"><strong>Aqua Machineries</strong><em>Heavy</em></div><span>River intake, submersible &amp; mine de-watering systems</span></a>
                                        <a class="tsmn-oem" href="<?php echo esc_url("$b/sam-turbo/"); ?>"><div class="tsmn-oem-top"><strong>SAM Turbo</strong><em>Slurry</em></div><span>High-chrome abrasive slurry, chemical &amp; process pumps</span></a>
                                        <a class="tsmn-oem" href="<?php echo esc_url("$b/premium-transmission/"); ?>"><div class="tsmn-oem-top"><strong>Premium Transmission</strong><em>Drives</em></div><span>Industrial helical/worm gearboxes &amp; fluid couplings</span></a>
                                        <a class="tsmn-oem" href="<?php echo esc_url("$b/marathon/"); ?>"><div class="tsmn-oem-top"><strong>WEG / Marathon</strong><em>Motors</em></div><span>IE3/IE5 high-efficiency &amp; flameproof industrial motors</span></a>
                                        <a class="tsmn-oem" href="<?php echo esc_url("$b/bharat-bijlee/"); ?>"><div class="tsmn-oem-top"><strong>Bharat Bijlee</strong><em>HT/LT</em></div><span>HT/LT motors, slip-ring drives &amp; variable automation</span></a>
                                    </div>
                                </div>
                                <div class="tsmn-spot">
                                    <div>
                                        <div class="tsmn-spot-k">For Technology Providers</div>
                                        <h4>Partner Across Eastern &amp; North-East India</h4>
                                        <p>Looking for an established engineering channel with PSU/Defence credentials, Maheshtala Works, and field commissioning teams?</p>
                                    </div>
                                    <div class="tsmn-spot-links">
                                        <a href="<?php echo esc_url("$b/downloads/"); ?>"><span>Visit Official OEM Portals</span><span>&nearr;</span></a>
                                        <a href="<?php echo esc_url("$b/about-us/#ts-performance-credentials"); ?>"><span>View Regional Footprint</span><span>&rarr;</span></a>
                                    </div>
                                    <a class="tsmn-spot-btn" href="<?php echo esc_url("$b/contact-us/"); ?>">Discuss Principal Partnership &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 3. PROJECTS & SECTORS -->
                <li class="tsmn-item">
                    <button type="button" class="tsmn-trig" aria-expanded="false">Projects &amp; Sectors <?php echo $chev; ?></button>
                    <div class="tsmn-panel-wrap">
                        <div class="tsmn-sheet">
                            <div class="tsmn-split-3">
                                <div class="tsmn-col">
                                    <div class="tsmn-col-hd"><span class="tsmn-col-title">Execution Benchmarks</span></div>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/projects/"); ?>"><div><span class="tsmn-lt">All Executed Projects &amp; Scope Matrix</span><span class="tsmn-ld">Filter benchmarks by industry &amp; duty profile</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/industrial/"); ?>"><div><span class="tsmn-lt">Heavy Industrial Installations</span><span class="tsmn-ld">Steel, thermal power, refineries &amp; mining</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/infrastructure/"); ?>"><div><span class="tsmn-lt">Infrastructure &amp; Municipal</span><span class="tsmn-ld">IT parks, defence garrisons, hospitality &amp; townships</span></div></a></li>
                                    </ul>
                                </div>
                                <div class="tsmn-col">
                                    <div class="tsmn-col-hd"><span class="tsmn-col-title">Core Sectors &amp; Proof</span></div>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/about-us/#ts-performance-credentials"); ?>"><div><span class="tsmn-lt">Anonymized Performance Snapshots</span><span class="tsmn-ld">Challenge &rarr; Approach &rarr; Verified Outcome</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/projects/#ts-scope-matrix"); ?>"><div><span class="tsmn-lt">Power, Mining, Oil &amp; Gas Case Matrix</span><span class="tsmn-ld">650 HP HT de-watering &amp; 485 HP barge intakes</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/projects/#ts-scope-matrix"); ?>"><div><span class="tsmn-lt">Water Recycling &amp; Solar Systems</span><span class="tsmn-ld">1,200 KLD STP &amp; off-grid potable solar WTP</span></div></a></li>
                                    </ul>
                                </div>
                                <div class="tsmn-spot">
                                    <div>
                                        <div class="tsmn-spot-k">19+ Years Track Record</div>
                                        <h4>Confidentiality-First Industrial Execution</h4>
                                        <p>Serving PSUs, Defence, heavy core industries, and modern infrastructure across Eastern &amp; North-East India since 2007.</p>
                                    </div>
                                    <a class="tsmn-spot-btn" href="<?php echo esc_url("$b/projects/"); ?>">Explore Projects Matrix &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- 4. COMPANY & TALENT -->
                <li class="tsmn-item">
                    <button type="button" class="tsmn-trig" aria-expanded="false">Company &amp; Talent <?php echo $chev; ?></button>
                    <div class="tsmn-panel-wrap">
                        <div class="tsmn-sheet">
                            <div class="tsmn-split-3">
                                <div class="tsmn-col">
                                    <div class="tsmn-col-hd"><span class="tsmn-col-title">Organization &amp; Downloads</span></div>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/about-us/"); ?>"><div><span class="tsmn-lt">About Techno Services</span><span class="tsmn-ld">Regional footprint, credentials &amp; engineering ethos</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/downloads/"); ?>"><div><span class="tsmn-lt">Corporate Profile &amp; Brochures</span><span class="tsmn-ld">Official company docs &amp; OEM principal links</span></div></a></li>
                                        <li><a href="<?php echo esc_url("$b/contact-us/"); ?>"><div><span class="tsmn-lt">3 Physical Operational Hubs</span><span class="tsmn-ld">Kolkata HQ, Guwahati Branch &amp; Maheshtala Works</span></div></a></li>
                                    </ul>
                                </div>
                                <div class="tsmn-col">
                                    <div class="tsmn-col-hd"><span class="tsmn-col-title">Engineering Squads &amp; Careers</span></div>
                                    <ul class="tsmn-links">
                                        <li><a href="<?php echo esc_url("$b/careers/"); ?>"><div><span class="tsmn-lt">Careers &amp; Team Culture</span><span class="tsmn-ld">Application, field audit, workshop &amp; sales squads</span></div><span class="tsmn-tag solar">Hiring</span></a></li>
                                        <li><a href="https://www.linkedin.com/company/techno-services-engineering-systems-pvt-ltd/" target="_blank" rel="noopener noreferrer"><div><span class="tsmn-lt">Follow Us on LinkedIn &nearr;</span><span class="tsmn-ld">Engineering insights, updates &amp; talent openings</span></div></a></li>
                                    </ul>
                                </div>
                                <div class="tsmn-spot">
                                    <div>
                                        <div class="tsmn-spot-k">Built by Engineers</div>
                                        <h4>Real Plants. Real OEM Technology.</h4>
                                        <p>Hands-on exposure across application sizing, ultrasonic plant audits, Maheshtala Works assembly, and field commissioning.</p>
                                    </div>
                                    <a class="tsmn-spot-btn" href="<?php echo esc_url("$b/careers/"); ?>">Explore Engineering Tracks &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <li class="tsmn-item">
                    <a class="tsmn-trig" href="<?php echo esc_url("$b/contact-us/"); ?>">Contact &amp; AMC</a>
                </li>
            </ul>

            <div style="display:flex;align-items:center;gap:7px;flex-shrink:0;">
                <button type="button" class="tsmn-cta" onclick="if(typeof tsOpenModal==='function'){tsOpenModal('Case-Specific Engineering Consultation');}else{window.location.href='<?php echo esc_js("$b/contact-us/"); ?>';}">
                    Submit Your Case <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </button>
                <button type="button" class="tsmn-burger" id="tsMobBtn" aria-expanded="false" aria-label="Toggle Menu"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg><span class="tsmn-burger-txt">Menu</span></button>
            </div>
        </div>

        <!-- Mobile Layered Accordion Drawer -->
        <div id="ts-mob-drawer" aria-label="Mobile Navigation">
            <div class="tsmd-grp open">
                <button type="button" class="tsmd-hd">Solutions &amp; 4 Divisions <span>&#9662;</span></button>
                <div class="tsmd-sub">
                    <a href="<?php echo esc_url("$b/pumping/"); ?>">Industrial &amp; Building Pumping</a>
                    <a href="<?php echo esc_url("$b/intake/"); ?>">&bull; River Water &amp; Barge Intake</a>
                    <a href="<?php echo esc_url("$b/slurry/"); ?>">&bull; Slurry &amp; Ash Handling</a>
                    <a href="<?php echo esc_url("$b/mine-de-watering/"); ?>">&bull; Mine De-Watering</a>
                    <a href="<?php echo esc_url("$b/treatment/"); ?>">Water, RO, ETP &amp; STP Recycling</a>
                    <a href="<?php echo esc_url("$b/renewable-energy-products/"); ?>">Smart Solar Potable Water</a>
                    <a href="<?php echo esc_url("$b/power-transmission/"); ?>">HT/LT Motors, Gearboxes &amp; Drives</a>
                    <a href="<?php echo esc_url("$b/energy-audits/"); ?>">Pumping Energy Audits (ROI Simulator)</a>
                </div>
            </div>
            <div class="tsmd-grp">
                <button type="button" class="tsmd-hd">Authorized OEMs (7 Principals) <span>&#9662;</span></button>
                <div class="tsmd-sub">
                    <a href="<?php echo esc_url("$b/grundfos/"); ?>">Grundfos</a>
                    <a href="<?php echo esc_url("$b/ion-exchange/"); ?>">Ion Exchange</a>
                    <a href="<?php echo esc_url("$b/aqua-machineries/"); ?>">Aqua Machineries</a>
                    <a href="<?php echo esc_url("$b/sam-turbo/"); ?>">SAM Turbo</a>
                    <a href="<?php echo esc_url("$b/premium-transmission/"); ?>">Premium Transmission</a>
                    <a href="<?php echo esc_url("$b/marathon/"); ?>">WEG / Marathon Motors</a>
                    <a href="<?php echo esc_url("$b/bharat-bijlee/"); ?>">Bharat Bijlee</a>
                </div>
            </div>
            <div class="tsmd-grp">
                <button type="button" class="tsmd-hd">Projects, Company &amp; Careers <span>&#9662;</span></button>
                <div class="tsmd-sub">
                    <a href="<?php echo esc_url("$b/projects/"); ?>">Executed Projects &amp; Scope Matrix</a>
                    <a href="<?php echo esc_url("$b/industrial/"); ?>">Industrial Installations</a>
                    <a href="<?php echo esc_url("$b/infrastructure/"); ?>">Infrastructure Installations</a>
                    <a href="<?php echo esc_url("$b/about-us/"); ?>">About Us &amp; Performance Snapshots</a>
                    <a href="<?php echo esc_url("$b/careers/"); ?>">Careers &amp; Engineering Team</a>
                    <a href="<?php echo esc_url("$b/downloads/"); ?>">Corporate Profile &amp; Brochures</a>
                    <a href="<?php echo esc_url("$b/contact-us/"); ?>">Contact &amp; 24&times;7 AMC Desk</a>
                </div>
            </div>
        </div>
    </nav>
    <script>
    document.body.classList.add('ts-layered-nav-active');
    (function(){
        var btn = document.getElementById('tsMobBtn');
        var drw = document.getElementById('ts-mob-drawer');
        if (btn && drw) {
            btn.addEventListener('click', function(){
                var open = drw.classList.toggle('open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
        document.querySelectorAll('#ts-mob-drawer .tsmd-hd').forEach(function(h){
            h.addEventListener('click', function(){ h.parentElement.classList.toggle('open'); });
        });
        document.querySelectorAll('#ts-mega-nav .tsmn-item').forEach(function(it){
            var t = it.querySelector('button.tsmn-trig');
            if (!t) return;
            t.addEventListener('click', function(e){
                e.stopPropagation();
                var wasOpen = it.classList.contains('ts-open');
                document.querySelectorAll('#ts-mega-nav .tsmn-item').forEach(function(x){ x.classList.remove('ts-open'); });
                if (!wasOpen) it.classList.add('ts-open');
            });
        });
        document.addEventListener('click', function(){
            document.querySelectorAll('#ts-mega-nav .tsmn-item').forEach(function(x){ x.classList.remove('ts-open'); });
        });
    })();
    </script>
    <?php
}, 5);

<?php
/**
 * Plugin Name: Techno Services On-Demand Interactive Site Guide & Wayfinder
 * Description: Premium on-demand visitor guidance system featuring Role-Based Pathfinding, Live Page-Aware Spotlight Tours, and Instant Command-K Search.
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    if (is_admin()) return; ?>
    <style id="ts-site-guide-css">
        /* Scoped Astra CSS Immunity */
        #ts-guide-fab,#ts-guide-fab *,#ts-guide-backdrop,#ts-guide-backdrop *,#ts-tour-overlay,#ts-tour-overlay *{
            box-sizing:border-box!important;
            font-family:'Plus Jakarta Sans','Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif!important;
            letter-spacing:-0.01em;
        }
        #ts-guide-fab button,#ts-guide-backdrop button,#ts-tour-overlay button{
            margin:0!important;min-height:0!important;text-transform:none!important;box-shadow:none!important;
        }

        /* 1. Subtle Bottom-Left On-Demand Trigger (clear of bottom-right Quick Enquiry pill) */
        #ts-guide-fab{
            position:fixed!important;left:20px!important;bottom:20px!important;z-index:880!important;
            display:inline-flex!important;align-items:center!important;gap:9px!important;
            background:rgba(11,23,42,.92)!important;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);
            color:#ffffff!important;border:1px solid rgba(96,165,250,.42)!important;border-radius:999px!important;
            padding:10px 16px 10px 13px!important;cursor:pointer!important;
            box-shadow:0 12px 32px rgba(7,14,28,.28),0 0 0 1px rgba(255,255,255,.06) inset!important;
            transition:transform .2s cubic-bezier(.16,1,.3,1),box-shadow .2s ease,background .2s ease!important;
        }
        #ts-guide-fab:hover{
            transform:translateY(-2px)!important;background:#153b73!important;
            box-shadow:0 16px 36px rgba(33,85,155,.38)!important;
        }
        .tsgf-pulse{
            width:24px;height:24px;border-radius:50%;background:linear-gradient(135deg,#38bdf8,#21559B);
            display:inline-flex!important;align-items:center!important;justify-content:center!important;
            color:#fff;flex-shrink:0;position:relative;
        }
        .tsgf-pulse::after{
            content:'';position:absolute;inset:-3px;border-radius:50%;border:1.5px solid rgba(56,189,248,.55);
            animation:tsgfRing 2.6s ease-out infinite;
        }
        @keyframes tsgfRing{0%{transform:scale(.9);opacity:.8}100%{transform:scale(1.45);opacity:0}}
        .tsgf-lbl{font-size:13px!important;font-weight:700!important;line-height:1!important;white-space:nowrap!important}
        .tsgf-kbd{
            font-size:10px!important;font-weight:700!important;color:#93c5fd!important;
            background:rgba(255,255,255,.09)!important;border:1px solid rgba(148,163,184,.25)!important;
            padding:3px 6px!important;border-radius:6px!important;line-height:1!important;
        }

        /* 2. Executive Command & Guidance Modal */
        #ts-guide-backdrop{
            position:fixed!important;inset:0!important;z-index:960!important;
            background:rgba(7,14,28,.64)!important;backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);
            display:none!important;align-items:center!important;justify-content:center!important;padding:20px!important;
        }
        #ts-guide-backdrop.open{display:flex!important}
        .tsgm-shell{
            width:100%!important;max-width:860px!important;max-height:86vh!important;
            background:#ffffff!important;border:1px solid rgba(15,23,42,.12)!important;border-radius:22px!important;
            box-shadow:0 32px 72px rgba(7,14,28,.38)!important;overflow:hidden!important;
            display:flex!important;flex-direction:column!important;animation:tsgmPop .22s cubic-bezier(.16,1,.3,1);
        }
        @keyframes tsgmPop{from{opacity:0;transform:translateY(12px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}

        .tsgm-head{
            background:linear-gradient(135deg,#091428 0%,#122b54 60%,#21559B 130%)!important;
            padding:20px 24px 16px!important;color:#fff!important;
        }
        .tsgm-htop{display:flex!important;align-items:flex-start!important;justify-content:space-between!important;gap:14px!important;margin-bottom:14px!important}
        .tsgm-kicker{font-size:10px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.14em!important;color:#7dd3fc!important;margin-bottom:4px!important}
        .tsgm-title{margin:0!important;font-size:19px!important;font-weight:800!important;color:#fff!important;line-height:1.2!important}
        .tsgm-sub{margin:4px 0 0!important;font-size:12.6px!important;color:#cbd5e1!important;line-height:1.4!important}
        .tsgm-close{
            background:rgba(255,255,255,.1)!important;border:1px solid rgba(255,255,255,.2)!important;color:#fff!important;
            width:34px!important;height:34px!important;border-radius:10px!important;cursor:pointer!important;
            display:inline-flex!important;align-items:center!important;justify-content:center!important;font-size:17px!important;flex-shrink:0;
        }
        .tsgm-close:hover{background:rgba(255,255,255,.22)!important}

        /* Mode Switcher Tabs */
        .tsgm-tabs{display:flex!important;flex-wrap:wrap!important;gap:8px!important}
        .tsgm-tab{
            background:rgba(255,255,255,.08)!important;border:1px solid rgba(147,197,253,.24)!important;color:#dbeafe!important;
            padding:8px 14px!important;border-radius:10px!important;font-size:12.6px!important;font-weight:700!important;
            cursor:pointer!important;display:inline-flex!important;align-items:center!important;gap:7px!important;transition:all .16s ease!important;
        }
        .tsgm-tab.active,.tsgm-tab:hover{background:#ffffff!important;color:#0f294d!important;border-color:#ffffff!important}

        /* Modal Body */
        .tsgm-body{padding:22px 24px!important;overflow-y:auto!important;flex:1!important;background:#f8fafc!important}
        .tsgm-pane{display:none!important}
        .tsgm-pane.active{display:block!important}

        /* Mode A: Role-Based Pathfinding Cards */
        .tsgm-roles{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:12px!important;margin-bottom:18px!important}
        .tsgm-role{
            text-align:left!important;background:#ffffff!important;border:1.5px solid #e2e8f0!important;border-radius:14px!important;
            padding:15px 16px!important;cursor:pointer!important;transition:all .18s ease!important;display:flex!important;gap:12px!important;align-items:flex-start!important;
        }
        .tsgm-role:hover,.tsgm-role.active{border-color:#21559B!important;background:#eff6ff!important;box-shadow:0 8px 20px rgba(33,85,155,.1)!important}
        .tsgm-rico{
            width:36px;height:36px;border-radius:10px;background:#dbeafe;color:#21559B;
            display:flex!important;align-items:center!important;justify-content:center!important;flex-shrink:0;
        }
        .tsgm-role strong{display:block!important;font-size:14px!important;font-weight:800!important;color:#0f172a!important;margin-bottom:3px!important;line-height:1.2!important}
        .tsgm-role span{display:block!important;font-size:12px!important;color:#475569!important;line-height:1.4!important}

        .tsgm-route-box{
            background:#ffffff!important;border:1px solid #cbd5e1!important;border-left:4px solid #21559B!important;
            border-radius:14px!important;padding:18px 20px!important;
        }
        .tsgm-route-hd{display:flex!important;justify-content:space-between!important;align-items:center!important;gap:10px!important;margin-bottom:12px!important}
        .tsgm-route-hd h4{margin:0!important;font-size:14.5px!important;font-weight:800!important;color:#0f294d!important}
        .tsgm-steps{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:10px!important}
        .tsgm-step{
            display:flex!important;flex-direction:column!important;justify-content:space-between!important;
            background:#f8fafc!important;border:1px solid #e2e8f0!important;border-radius:11px!important;padding:12px 13px!important;
            text-decoration:none!important;transition:all .16s ease!important;
        }
        .tsgm-step:hover{border-color:#21559B!important;background:#f0f9ff!important;transform:translateY(-1px)}
        .tsgm-step small{font-size:10px!important;font-weight:800!important;text-transform:uppercase!important;color:#21559B!important;letter-spacing:.08em!important;margin-bottom:4px!important}
        .tsgm-step strong{font-size:13px!important;font-weight:800!important;color:#0f172a!important;line-height:1.25!important;margin-bottom:4px!important}
        .tsgm-step span{font-size:11.6px!important;color:#475569!important;line-height:1.38!important}

        /* Mode B: Live Spotlight Tour Launcher */
        .tsgm-tour-hero{
            background:#ffffff!important;border:1px solid #cbd5e1!important;border-radius:16px!important;padding:22px!important;
            display:flex!important;flex-wrap:wrap!important;align-items:center!important;justify-content:space-between!important;gap:16px!important;margin-bottom:16px!important;
        }
        .tsgm-tour-hero h4{margin:0 0 5px!important;font-size:16px!important;font-weight:800!important;color:#0f294d!important}
        .tsgm-tour-hero p{margin:0!important;font-size:13px!important;color:#475569!important;max-width:500px!important;line-height:1.5!important}
        .tsgm-primary-btn{
            background:linear-gradient(135deg,#21559B,#153b73)!important;color:#ffffff!important;border:none!important;
            border-radius:11px!important;padding:11px 18px!important;font-size:13.2px!important;font-weight:800!important;
            cursor:pointer!important;display:inline-flex!important;align-items:center!important;gap:8px!important;white-space:nowrap!important;
        }
        .tsgm-primary-btn:hover{background:linear-gradient(135deg,#2563eb,#1d4ed8)!important}
        .tsgm-stop-list{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:10px!important}
        .tsgm-stop-chip{
            background:#ffffff!important;border:1px solid #e2e8f0!important;border-radius:11px!important;padding:11px 13px!important;
            display:flex!important;align-items:center!important;gap:10px!important;cursor:pointer!important;text-align:left!important;transition:border-color .15s;
        }
        .tsgm-stop-chip:hover{border-color:#21559B!important;background:#f0f9ff!important}
        .tsgm-stop-num{
            width:24px;height:24px;border-radius:7px;background:#dbeafe;color:#1d4ed8;font-size:11.5px;font-weight:800;
            display:inline-flex!important;align-items:center!important;justify-content:center!important;flex-shrink:0;
        }
        .tsgm-stop-chip strong{display:block!important;font-size:12.8px!important;font-weight:800!important;color:#0f172a!important}
        .tsgm-stop-chip span{display:block!important;font-size:11.4px!important;color:#64748b!important}

        /* Mode C: Instant Command-K Search */
        .tsgm-search-wrap{position:relative!important;margin-bottom:14px!important}
        .tsgm-search{
            width:100%!important;padding:13px 16px 13px 42px!important;border-radius:12px!important;
            border:1.5px solid #cbd5e1!important;background:#ffffff!important;font-size:14px!important;
            font-weight:600!important;color:#0f172a!important;outline:none!important;
        }
        .tsgm-search:focus{border-color:#21559B!important;box-shadow:0 0 0 3px rgba(33,85,155,.12)!important}
        .tsgm-search-ico{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#64748b;pointer-events:none}
        .tsgm-results{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:9px!important;max-height:310px!important;overflow-y:auto!important;padding-right:2px!important}
        .tsgm-res{
            display:flex!important;align-items:center!important;justify-content:space-between!important;gap:10px!important;
            background:#ffffff!important;border:1px solid #e2e8f0!important;border-radius:11px!important;padding:11px 13px!important;
            text-decoration:none!important;transition:all .15s ease!important;
        }
        .tsgm-res:hover{border-color:#21559B!important;background:#eff6ff!important}
        .tsgm-res strong{display:block!important;font-size:13px!important;font-weight:800!important;color:#0f172a!important}
        .tsgm-res span{display:block!important;font-size:11.5px!important;color:#64748b!important;margin-top:1px!important}
        .tsgm-res em{
            font-style:normal!important;font-size:9.5px!important;font-weight:800!important;text-transform:uppercase!important;
            padding:3px 7px!important;border-radius:6px!important;background:#f1f5f9!important;color:#334155!important;white-space:nowrap!important;
        }

        /* Modal Footer */
        .tsgm-foot{
            background:#ffffff!important;border-top:1px solid #e2e8f0!important;padding:12px 24px!important;
            display:flex!important;flex-wrap:wrap!important;align-items:center!important;justify-content:space-between!important;gap:10px!important;
            font-size:12px!important;color:#64748b!important;
        }
        .tsgm-foot-cta{
            background:none!important;border:none!important;color:#21559B!important;font-size:12.5px!important;font-weight:800!important;cursor:pointer!important;padding:0!important;
        }
        .tsgm-foot-cta:hover{text-decoration:underline!important}

        /* 3. Live Page Spotlight Tour Layer */
        #ts-tour-overlay{position:fixed!important;inset:0!important;z-index:970!important;display:none!important;pointer-events:none!important}
        #ts-tour-overlay.active{display:block!important}
        #ts-tour-spot{
            position:fixed!important;border-radius:14px!important;border:2.5px solid #38bdf8!important;
            box-shadow:0 0 0 9999px rgba(7,14,28,.74),0 0 28px rgba(56,189,248,.45)!important;
            transition:top .32s cubic-bezier(.16,1,.3,1),left .32s cubic-bezier(.16,1,.3,1),width .32s cubic-bezier(.16,1,.3,1),height .32s cubic-bezier(.16,1,.3,1)!important;
            pointer-events:none!important;
        }
        #ts-tour-card{
            position:fixed!important;width:360px!important;max-width:calc(100vw - 28px)!important;
            background:#ffffff!important;border:1px solid #cbd5e1!important;border-top:4px solid #21559B!important;
            border-radius:16px!important;padding:18px 20px!important;box-shadow:0 24px 56px rgba(7,14,28,.38)!important;
            pointer-events:auto!important;transition:top .28s ease,left .28s ease!important;
        }
        .tstc-meta{display:flex!important;justify-content:space-between!important;align-items:center!important;margin-bottom:8px!important}
        .tstc-step{font-size:10.5px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.12em!important;color:#21559B!important}
        .tstc-x{background:none!important;border:none!important;color:#64748b!important;font-size:18px!important;cursor:pointer!important;padding:2px 6px!important;line-height:1!important}
        .tstc-h{margin:0 0 6px!important;font-size:16px!important;font-weight:800!important;color:#0f172a!important;line-height:1.25!important}
        .tstc-p{margin:0 0 14px!important;font-size:13px!important;color:#475569!important;line-height:1.55!important}
        .tstc-prog{height:4px;background:#e2e8f0;border-radius:999px;overflow:hidden;margin-bottom:14px}
        .tstc-prog-fill{height:100%;background:linear-gradient(90deg,#21559B,#38bdf8);transition:width .25s ease}
        .tstc-nav{display:flex!important;justify-content:space-between!important;align-items:center!important;gap:8px!important}
        .tstc-btn{padding:8px 13px!important;border-radius:9px!important;font-size:12.5px!important;font-weight:800!important;cursor:pointer!important;border:1px solid #cbd5e1!important;background:#f8fafc!important;color:#334155!important}
        .tstc-btn.pri{background:#21559B!important;border-color:#21559B!important;color:#ffffff!important}
        .tstc-btn:disabled{opacity:.42!important;cursor:not-allowed!important}

        @media(max-width:740px){
            .tsgm-roles,.tsgm-steps,.tsgm-stop-list,.tsgm-results{grid-template-columns:1fr!important}
            .tsgf-kbd{display:none!important}
            #ts-guide-fab{left:14px!important;bottom:14px!important;padding:9px 13px 9px 10px!important}
            .tsgm-head,.tsgm-body{padding:16px!important}
        }

        /* Techno AI Executive Workspace */
        .tsai-shell{background:#ffffff!important;border:1px solid #cbd5e1!important;border-radius:16px!important;overflow:hidden!important;box-shadow:0 8px 24px rgba(15,23,42,.06)!important;display:flex!important;flex-direction:column!important}
        .tsai-bar{background:linear-gradient(135deg,#0b172a,#173f78)!important;padding:11px 15px!important;display:flex!important;align-items:center!important;justify-content:space-between!important;gap:10px!important;color:#fff!important}
        .tsai-brand{display:flex!important;align-items:center!important;gap:9px!important}
        .tsai-av{width:28px;height:28px;border-radius:9px;background:linear-gradient(135deg,#38bdf8,#21559B);display:inline-flex!important;align-items:center!important;justify-content:center!important;font-weight:800;font-size:13px;color:#fff;flex-shrink:0}
        .tsai-brand strong{display:block!important;font-size:13.5px!important;font-weight:800!important;line-height:1.15!important;color:#fff!important}
        .tsai-brand span{display:inline-flex!important;align-items:center!important;gap:5px!important;font-size:10.8px!important;color:#93c5fd!important}
        .tsai-dot{width:6px;height:6px;border-radius:50%;background:#34d399;box-shadow:0 0 6px #34d399;display:inline-block}
        .tsai-clr{background:rgba(255,255,255,.1)!important;border:1px solid rgba(255,255,255,.2)!important;color:#e2e8f0!important;padding:4px 10px!important;border-radius:7px!important;font-size:11px!important;font-weight:700!important;cursor:pointer!important}
        .tsai-clr:hover{background:rgba(255,255,255,.2)!important}

        .tsai-feed{height:300px!important;overflow-y:auto!important;padding:15px!important;background:#f8fafc!important;display:flex!important;flex-direction:column!important;gap:11px!important}
        .tsai-msg{max-width:88%!important;padding:11px 14px!important;border-radius:14px!important;font-size:13.2px!important;line-height:1.55!important;word-break:break-word!important}
        .tsai-msg.user{align-self:flex-end!important;background:linear-gradient(135deg,#21559B,#153b73)!important;color:#ffffff!important;border-bottom-right-radius:4px!important}
        .tsai-msg.bot{align-self:flex-start!important;background:#ffffff!important;color:#0f172a!important;border:1px solid #e2e8f0!important;border-bottom-left-radius:4px!important;box-shadow:0 2px 8px rgba(15,23,42,.04)!important}
        .tsai-msg.bot strong{color:#0f294d!important;font-weight:800!important}
        .tsai-msg.bot ul,.tsai-msg.bot ol{margin:6px 0 6px 18px!important;padding:0!important}
        .tsai-msg.bot li{margin-bottom:4px!important}
        .tsai-msg.bot a.tsai-ilink{color:#21559B!important;font-weight:700!important;text-decoration:underline!important}

        /* Rich Action Cards inside Techno AI */
        .tsai-act-row{display:flex!important;flex-wrap:wrap!important;gap:8px!important;margin-top:8px!important}
        .tsai-act-btn{display:inline-flex!important;align-items:center!important;gap:6px!important;background:#eff6ff!important;border:1px solid #93c5fd!important;color:#1d4ed8!important;padding:7px 12px!important;border-radius:9px!important;font-size:12px!important;font-weight:800!important;text-decoration:none!important;cursor:pointer!important;transition:all .15s ease!important}
        .tsai-act-btn:hover{background:#21559B!important;color:#ffffff!important;border-color:#21559B!important}
        .tsai-kpi-card{margin-top:9px!important;background:linear-gradient(135deg,#0f294d,#1e40af)!important;color:#fff!important;border-radius:12px!important;padding:12px 14px!important}
        .tsai-kpi-grid{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:8px!important;margin-top:8px!important}
        .tsai-kpi-cell{background:rgba(255,255,255,.09)!important;border-radius:8px!important;padding:8px 10px!important}
        .tsai-kpi-cell small{display:block!important;font-size:10px!important;text-transform:uppercase!important;color:#93c5fd!important;font-weight:700!important}
        .tsai-kpi-cell strong{display:block!important;font-size:13.5px!important;color:#34d399!important;font-weight:800!important;margin-top:2px!important}
        .tsai-nav-toast{margin-top:8px!important;background:#ecfdf5!important;border:1px solid #6ee7b7!important;color:#065f46!important;border-radius:10px!important;padding:8px 12px!important;font-size:12px!important;font-weight:700!important;display:flex!important;align-items:center!important;justify-content:space-between!important;gap:10px!important}

        /* Quick-Prompt Chips & Input Bar */
        .tsai-chips{display:flex!important;flex-wrap:wrap!important;gap:6px!important;padding:9px 14px!important;background:#ffffff!important;border-top:1px solid #e2e8f0!important}
        .tsai-chip{background:#f1f5f9!important;border:1px solid #cbd5e1!important;color:#1e293b!important;padding:5px 10px!important;border-radius:999px!important;font-size:11.5px!important;font-weight:700!important;cursor:pointer!important;transition:all .15s!important}
        .tsai-chip:hover{background:#eff6ff!important;border-color:#21559B!important;color:#21559B!important}
        .tsai-form{display:flex!important;gap:8px!important;padding:10px 14px 12px!important;background:#ffffff!important;border-top:1px solid #f1f5f9!important;margin:0!important}
        .tsai-typing{display:inline-flex;gap:4px;align-items:center;padding:4px 2px}
        .tsai-typing i{width:6px;height:6px;border-radius:50%;background:#21559B;display:block;animation:tsaiBounce 1.1s infinite ease-in-out}
        .tsai-typing i:nth-child(2){animation-delay:.18s}
        .tsai-typing i:nth-child(3){animation-delay:.36s}
        @keyframes tsaiBounce{0%,80%,100%{transform:scale(.6);opacity:.4}40%{transform:scale(1);opacity:1}}
    </style>
    <?php
}, 96);

add_action('wp_footer', function () {
    if (is_admin()) return;
    $b = 'https://www.technoservicesengineering.com';
    ?>
    <!-- Bottom-Left On-Demand Site Guide Pill -->
    <button type="button" id="ts-guide-fab" aria-label="Open Interactive Website Guide">
        <span class="tsgf-pulse">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
        </span>
        <span class="tsgf-lbl">Site Guide</span>
        <span class="tsgf-kbd">Ctrl K</span>
    </button>

    <!-- Command & Guidance Modal -->
    <div id="ts-guide-backdrop" role="dialog" aria-modal="true" aria-label="Techno Services Website Guidance System">
        <div class="tsgm-shell">
            <div class="tsgm-head">
                <div class="tsgm-htop">
                    <div>
                        <div class="tsgm-kicker">On-Demand Interactive Wayfinder &bull; Techno Services</div>
                        <h3 class="tsgm-title">How can we guide your visit today?</h3>
                        <p class="tsgm-sub">Pick your role for a tailored path, launch a live visual walkthrough of this page, or jump straight to any division or OEM.</p>
                    </div>
                    <button type="button" class="tsgm-close" id="tsGuideClose" aria-label="Close Guide">&times;</button>
                </div>
                <div class="tsgm-tabs" role="tablist">
                    <button type="button" class="tsgm-tab active" data-pane="roles">1. Guided Paths by Role</button>
                    <button type="button" class="tsgm-tab" data-pane="tour">2. Live Page Walkthrough</button>
                    <button type="button" class="tsgm-tab" data-pane="search">3. Instant Search &amp; Jump</button>
                    <button type="button" class="tsgm-tab" data-pane="ai">4. Techno AI &#10022;</button>
                </div>
            </div>

            <div class="tsgm-body">
                <!-- PANE 1: Role-Based Pathfinding -->
                <div class="tsgm-pane active" data-pane="roles">
                    <div class="tsgm-roles" id="tsRoleGrid">
                        <button type="button" class="tsgm-role active" data-role="plant">
                            <span class="tsgm-rico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M2 20h20M4 20V8l6 4V8l6 4V4h4v16"/></svg></span>
                            <div><strong>Plant, Utility &amp; Infra Client</strong><span>Looking for pumping, WTP/STP, drives, solar water, or energy savings.</span></div>
                        </button>
                        <button type="button" class="tsgm-role" data-role="oem">
                            <span class="tsgm-rico" style="background:#f0fdfa;color:#0f766e;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 0 0 0 18M12 3a14 14 0 0 1 0 18"/></svg></span>
                            <div><strong>Technology Provider / OEM</strong><span>Exploring an Eastern &amp; North-East India engineering channel partner.</span></div>
                        </button>
                        <button type="button" class="tsgm-role" data-role="talent">
                            <span class="tsgm-rico" style="background:#fef3c7;color:#b45309;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                            <div><strong>Engineer &amp; Career Seeker</strong><span>Discovering our 4 operational squads, OEM training &amp; open tracks.</span></div>
                        </button>
                        <button type="button" class="tsgm-role" data-role="docs">
                            <span class="tsgm-rico" style="background:#f3e8ff;color:#7e22ce;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
                            <div><strong>Brochures, OEMs &amp; AMC Desk</strong><span>Quick access to corporate docs, official OEM portals &amp; 3 hubs.</span></div>
                        </button>
                    </div>
                    <div class="tsgm-route-box" id="tsRouteBox"></div>
                </div>

                <!-- PANE 2: Live Spotlight Page Tour -->
                <div class="tsgm-pane" data-pane="tour">
                    <div class="tsgm-tour-hero">
                        <div>
                            <h4>Interactive Spotlight Tour of This Page</h4>
                            <p>We will smoothly highlight each key tool and section on your screen—so you know exactly where every division, OEM, and estimator lives in under 45 seconds.</p>
                        </div>
                        <button type="button" class="tsgm-primary-btn" id="tsStartTourBtn">Start Live Spotlight Tour &rarr;</button>
                    </div>
                    <div class="tsgm-stop-list" id="tsTourPreviewList"></div>
                </div>

                <!-- PANE 3: Instant Command-K Search -->
                <div class="tsgm-pane" data-pane="search">
                    <div class="tsgm-search-wrap">
                        <svg class="tsgm-search-ico" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" id="tsGuideSearch" class="tsgm-search" placeholder="Search divisions, OEMs, tools (e.g. slurry, Grundfos, CESC audit, Guwahati, careers)..." autocomplete="off">
                    </div>
                    <div class="tsgm-results" id="tsGuideResults"></div>
                </div>
                <!-- PANE 4: Techno AI Interactive Engineering Assistant -->
                <div class="tsgm-pane" data-pane="ai">
                    <div class="tsai-shell">
                        <div class="tsai-bar">
                            <div class="tsai-brand">
                                <span class="tsai-av">&#10022;</span>
                                <div>
                                    <strong>Techno AI</strong>
                                    <span><i class="tsai-dot"></i> Live Navigation, Audit ROI &amp; Engineering Desk</span>
                                </div>
                            </div>
                            <button type="button" class="tsai-clr" id="tsAiClear">New Chat</button>
                        </div>
                        <div id="tsAiFeed" class="tsai-feed"></div>
                        <div class="tsai-chips" id="tsAiChips">
                            <button type="button" class="tsai-chip" data-q="Estimate annual savings for a 200 kW pump station on CESC">200 kW CESC Audit ROI</button>
                            <button type="button" class="tsai-chip" data-q="Open the Projects Scope Matrix page">Open Projects Matrix</button>
                            <button type="button" class="tsai-chip" data-q="Start the live guided tour of this page">Start Page Tour</button>
                            <button type="button" class="tsai-chip" data-q="Open the engineering enquiry modal for an STP plant">Book Engineer</button>
                        </div>
                        <form id="tsAiForm" class="tsai-form">
                            <input type="text" id="tsAiInput" class="tsgm-search" style="padding:10px 14px!important;font-size:13.2px!important;" placeholder="Ask Techno AI anything or say 'open Grundfos page', 'estimate 150 kW WBSEDCL'..." autocomplete="off">
                            <button type="submit" class="tsgm-primary-btn" id="tsAiSend" style="padding:10px 16px!important;">Send &rarr;</button>
                        </form>
                    </div>
                </div>

            <div class="tsgm-foot">
                <span><strong>Note:</strong> All engineering solutions are sized case-by-case by our technical team—never self-selected from generic pump curves.</span>
                <button type="button" class="tsgm-foot-cta" id="tsGuideDirectCase">Need a human engineer right away? Submit Your Case &rarr;</button>
            </div>
        </div>
    </div>

    <!-- Live Page Spotlight Tour Overlay -->
    <div id="ts-tour-overlay" aria-live="polite">
        <div id="ts-tour-spot"></div>
        <div id="ts-tour-card">
            <div class="tstc-meta">
                <span class="tstc-step" id="tstcStep">STEP 1 OF 5</span>
                <button type="button" class="tstc-x" id="tstcClose" aria-label="End Tour">&times;</button>
            </div>
            <h4 class="tstc-h" id="tstcTitle"></h4>
            <p class="tstc-p" id="tstcDesc"></p>
            <div class="tstc-prog"><div class="tstc-prog-fill" id="tstcProg"></div></div>
            <div class="tstc-nav">
                <button type="button" class="tstc-btn" id="tstcPrev">&larr; Back</button>
                <button type="button" class="tstc-btn pri" id="tstcNext">Next &rarr;</button>
            </div>
        </div>
    </div>

    <script id="ts-site-guide-js">
    (function(){
        var BASE = '<?php echo esc_js($b); ?>';
        var fab = document.getElementById('ts-guide-fab');
        var backdrop = document.getElementById('ts-guide-backdrop');
        var closeBtn = document.getElementById('tsGuideClose');
        var searchIn = document.getElementById('tsGuideSearch');
        var resultsBox = document.getElementById('tsGuideResults');
        var routeBox = document.getElementById('tsRouteBox');
        var tourPrevList = document.getElementById('tsTourPreviewList');
        var startTourBtn = document.getElementById('tsStartTourBtn');

        var ROLES = {
            plant: {
                title: 'Recommended Path for Plant, Facility & Infrastructure Teams',
                steps: [
                    {k:'Step 01 • Explore Scope', t:'4 Integrated Divisions', d:'Review Pumping, WTP/STP Recycling, Power Drives, and Smart Solar Water.', u: BASE + '/pumping/'},
                    {k:'Step 02 • Screen Savings', t:'Regional Energy Audit Estimator', d:'Estimate annual kWh & ₹ waste across CESC, WBSEDCL & APDCL tariffs.', u: BASE + '/energy-audits/'},
                    {k:'Step 03 • Verify Proof', t:'Projects Scope Matrix', d:'Filter executed benchmarks by Power, Mining, Oil & Gas, Water, or IT.', u: BASE + '/projects/'}
                ]
            },
            oem: {
                title: 'Recommended Path for Technology Providers & OEM Principals',
                steps: [
                    {k:'Step 01 • Regional Bench', t:'Track Record & 3 Hubs', d:'Kolkata HQ, Guwahati Branch & Maheshtala Works serving PSUs & Core Industry.', u: BASE + '/about-us/'},
                    {k:'Step 02 • Current Ecosystem', t:'7 Authorized OEM Portals', d:'See how we represent Grundfos, Ion Exchange, WEG/Marathon & peers.', u: BASE + '/downloads/'},
                    {k:'Step 03 • Start Dialogue', t:'Principal Partnership Desk', d:'Connect directly with our regional expansion & engineering leadership.', u: BASE + '/contact-us/'}
                ]
            },
            talent: {
                title: 'Recommended Path for Engineering & Workshop Talent',
                steps: [
                    {k:'Step 01 • How We Work', t:'4 Engineering Squads', d:'Application sizing, ultrasonic audits, Maheshtala Works & field AMC.', u: BASE + '/careers/'},
                    {k:'Step 02 • Real Exposure', t:'Executed Benchmarks', d:'See the 650 HP mine stations & 1,200 KLD recycling plants our teams build.', u: BASE + '/projects/'},
                    {k:'Step 03 • Stay Connected', t:'Techno Services LinkedIn', d:'Follow live engineering updates, hiring drives, and OEM workshops.', u: 'https://www.linkedin.com/company/techno-services-engineering-systems-pvt-ltd/', ext:true}
                ]
            },
            docs: {
                title: 'Direct Access to Brochures, Official OEM Sites & 24×7 AMC',
                steps: [
                    {k:'Documentation', t:'Corporate Profile & Brochures', d:'Access Techno Services documentation and official OEM principal portals.', u: BASE + '/downloads/'},
                    {k:'3 Operational Hubs', t:'Kolkata, Guwahati & Maheshtala', d:'View addresses, maps, direct phones, and 3-lane enquiry routing.', u: BASE + '/contact-us/'},
                    {k:'Diagnostic Desk', t:'Pumping Energy Audits', d:'Non-intrusive ultrasonic flow & 3-phase power diagnostics.', u: BASE + '/energy-audits/'}
                ]
            }
        };

        var DIRECTORY = [
            {t:'Industrial & Building Pumping', d:'Intake, Slurry, Mine De-Watering, HVAC & Boosters', cat:'Division', u: BASE + '/pumping/', kw:'pump centrifugal slurry intake hvac booster fire'},
            {t:'River Water & Barge Intake', d:'Variable monsoon-level raw water intake stations', cat:'Application', u: BASE + '/intake/', kw:'river barge raw water brahmaputra intake'},
            {t:'Slurry & Ash Handling', d:'High-chrome abrasive industrial slurry pumping', cat:'Application', u: BASE + '/slurry/', kw:'ash slurry abrasive mining thermal power'},
            {t:'Mine De-Watering (HT/LT)', d:'650 HP pontoon & high-head pit clearance systems', cat:'Application', u: BASE + '/mine-de-watering/', kw:'mine dewatering pit coal ht'},
            {t:'Water, RO, ETP & STP Treatment', d:'WTP, High-Recovery RO, 1,200+ KLD STP Recycling', cat:'Division', u: BASE + '/treatment/', kw:'water treatment wtp ro stp etp sewage recycling'},
            {t:'Smart Solar Potable Water', d:'Off-grid PV pumping & seasonal TDS mineral balancing', cat:'Solar', u: BASE + '/renewable-energy-products/', kw:'solar renewable carbon credit potable offgrid'},
            {t:'Power Transmission & Drives', d:'HT/LT Motors, Helical/Worm Gearboxes & Couplings', cat:'Division', u: BASE + '/power-transmission/', kw:'motor gearbox coupling ht lt ie5 vfd drive'},
            {t:'Pumping Energy Audits & ROI Tool', d:'CESC/WBSEDCL/APDCL tariff-aware kWh savings estimator', cat:'Tool', u: BASE + '/energy-audits/', kw:'energy audit ultrasonic vfd savings cesc wbsedcl apdcl payback roi'},
            {t:'Executed Projects & Scope Matrix', d:'Filterable industrial & infrastructure execution proofs', cat:'Proof', u: BASE + '/projects/', kw:'projects matrix case study power mining oil gas refinery'},
            {t:'About Us & Performance Snapshots', d:'Est. 2007 • 3 Hubs • Anonymized outcomes & Principals', cat:'Company', u: BASE + '/about-us/', kw:'about us principals technology providers credentials kolkata guwahati'},
            {t:'Careers & Engineering Squads', d:'Application, Field Audit, Maheshtala Works & Sales tracks', cat:'Talent', u: BASE + '/careers/', kw:'careers jobs hiring mechanical electrical engineer workshop'},
            {t:'Corporate Brochures & OEM Portals', d:'Company docs + official links to all 7 OEM principals', cat:'Docs', u: BASE + '/downloads/', kw:'downloads brochures pdf profile catalogue'},
            {t:'Contact Us & 24×7 AMC Desk', d:'Kolkata HQ, Guwahati Branch & Maheshtala Works', cat:'Contact', u: BASE + '/contact-us/', kw:'contact phone email amc service kolkata guwahati maheshtala'},
            {t:'Grundfos (Authorized OEM)', d:'Intelligent commercial, HVAC, booster & dosing pumps', cat:'OEM', u: BASE + '/grundfos/', kw:'grundfos oem'},
            {t:'Ion Exchange (Authorized OEM)', d:'WTP, high-recovery RO, ETP, STP & water recycling', cat:'OEM', u: BASE + '/ion-exchange/', kw:'ion exchange oem'},
            {t:'Aqua Machineries (Authorized OEM)', d:'Heavy river intake, submersible & mine de-watering', cat:'OEM', u: BASE + '/aqua-machineries/', kw:'aqua machineries oem'},
            {t:'SAM Turbo (Authorized OEM)', d:'High-chrome abrasive slurry & process pumps', cat:'OEM', u: BASE + '/sam-turbo/', kw:'sam turbo oem'},
            {t:'Premium Transmission (Authorized OEM)', d:'Industrial helical/worm gearboxes & fluid couplings', cat:'OEM', u: BASE + '/premium-transmission/', kw:'premium transmission gearbox oem'},
            {t:'WEG / Marathon Motors (Authorized OEM)', d:'IE3/IE5 efficiency & flameproof industrial motors', cat:'OEM', u: BASE + '/marathon/', kw:'weg marathon motors oem'},
            {t:'Bharat Bijlee (Authorized OEM)', d:'HT/LT motors, slip-ring drives & automation', cat:'OEM', u: BASE + '/bharat-bijlee/', kw:'bharat bijlee motors oem'}
        ];

        function renderRole(key){
            var r = ROLES[key] || ROLES.plant;
            var html = '<div class="tsgm-route-hd"><h4>' + r.title + '</h4></div><div class="tsgm-steps">';
            r.steps.forEach(function(s){
                var extra = s.ext ? ' target="_blank" rel="noopener noreferrer"' : '';
                html += '<a class="tsgm-step" href="' + s.u + '"' + extra + '>' +
                    '<div><small>' + s.k + '</small><strong>' + s.t + ' &rarr;</strong></div>' +
                    '<span>' + s.d + '</span></a>';
            });
            html += '</div>';
            routeBox.innerHTML = html;
        }

        function renderSearch(q){
            var term = (q || '').trim().toLowerCase();
            var list = DIRECTORY.filter(function(item){
                if (!term) return true;
                return (item.t + ' ' + item.d + ' ' + item.cat + ' ' + item.kw).toLowerCase().indexOf(term) !== -1;
            });
            if (!list.length) {
                resultsBox.innerHTML = '<div style="grid-column:1/-1;padding:18px;text-align:center;color:#64748b;font-size:13px;">No direct page matched "' + q.replace(/</g,'') + '". Use <strong>Submit Your Case</strong> below to speak with an engineer.</div>';
                return;
            }
            resultsBox.innerHTML = list.map(function(it){
                return '<a class="tsgm-res" href="' + it.u + '"><div><strong>' + it.t + '</strong><span>' + it.d + '</span></div><em>' + it.cat + '</em></a>';
            }).join('');
        }

        /* Dynamic Page-Aware Tour Builder */
        function getLiveTourStops(){
            var candidates = [
                {sel:'#ts-util-bar', title:'3 Operational Hubs & Direct Access Bar', desc:'Quick access to Kolkata HQ, Guwahati Branch, Maheshtala Works, direct phone lines, Pumping Energy Audits, Corporate Profile, and Careers from any page.'},
                {sel:'#ts-mega-nav', title:'4-Layer Engineering Navigation', desc:'Hover or click any menu—Solutions & Divisions, Authorized OEMs, Projects & Sectors, or Company & Talent—to explore every capability without hunting through the footer.'},
                {sel:'#ts-executive-logo-marquee', title:'7 Authorized OEMs & Core-Sector Clients', desc:'Click any OEM logo card on the top track to view our authorized engineering scope, or hover the client track below to pause and inspect our institutional track record.'},
                {sel:'#ts-regional-audit-sim', title:'Eastern & NE India Energy Audit Estimator', desc:'Select your utility tariff (CESC, WBSEDCL, APDCL) and connected motor kW to estimate annual kWh savings before booking a non-intrusive on-site ultrasonic audit.'},
                {sel:'#ts-scope-matrix', title:'Filterable Projects & Scope Matrix', desc:'Use the sector pills to filter verified heavy industrial, oil & gas, water recycling, and commercial execution benchmarks.'},
                {sel:'#ts-spotlight-tabs', title:'Efficiency & Sustainability Spotlights', desc:'Toggle seamlessly between our Pumping Energy Audit optimization proof and Smart Solar Potable Water ecosystem right on the homepage.'},
                {sel:'#ts-brand-authority', title:'Diversity, Engineering Squads & Principals', desc:'Explore all 4 divisions interactively, see how our engineering teams operate, or initiate an OEM principal partnership for Eastern & North-East India.'},
                {sel:'#ts-footer', title:'Complete Hub Directory & Quick AMC Desk', desc:'Full office addresses for Kolkata HQ, Guwahati, and Maheshtala Works, plus the bottom-right Quick Enquiry / AMC trigger whenever you need a case-specific proposal.'}
            ];
            return candidates.filter(function(c){
                var el = document.querySelector(c.sel);
                return el && el.offsetHeight > 20 && el.offsetWidth > 50;
            });
        }

        function renderTourPreview(){
            var stops = getLiveTourStops();
            tourPrevList.innerHTML = stops.map(function(s, i){
                return '<button type="button" class="tsgm-stop-chip" data-idx="' + i + '">' +
                    '<span class="tsgm-stop-num">' + (i + 1) + '</span>' +
                    '<div><strong>' + s.title + '</strong><span>Jump straight to Step ' + (i + 1) + '</span></div></button>';
            }).join('');
            tourPrevList.querySelectorAll('.tsgm-stop-chip').forEach(function(btn){
                btn.addEventListener('click', function(){
                    closeModal();
                    startTour(parseInt(btn.dataset.idx, 10) || 0);
                });
            });
        }

        function openModal(defaultPane){
            backdrop.classList.add('open');
            renderTourPreview();
            if (defaultPane) switchPane(defaultPane);
        }
        function closeModal(){ backdrop.classList.remove('open'); }
        function switchPane(name){
            backdrop.querySelectorAll('.tsgm-tab').forEach(function(t){ t.classList.toggle('active', t.dataset.pane === name); });
            backdrop.querySelectorAll('.tsgm-pane').forEach(function(p){ p.classList.toggle('active', p.dataset.pane === name); });
            if (name === 'search' && searchIn) setTimeout(function(){ searchIn.focus(); }, 60);
        }

        /* Live Spotlight Engine */
        var overlay = document.getElementById('ts-tour-overlay');
        var spot = document.getElementById('ts-tour-spot');
        var card = document.getElementById('ts-tour-card');
        var tStops = [], tIdx = 0;

        function positionTour(){
            if (!overlay.classList.contains('active') || !tStops[tIdx]) return;
            var el = document.querySelector(tStops[tIdx].sel);
            if (!el) return;
            var r = el.getBoundingClientRect();
            var pad = 8;
            var top = Math.max(8, r.top - pad);
            var left = Math.max(8, r.left - pad);
            var width = Math.min(window.innerWidth - 16, r.width + pad * 2);
            var height = Math.min(window.innerHeight - 16, r.height + pad * 2);

            spot.style.top = top + 'px';
            spot.style.left = left + 'px';
            spot.style.width = width + 'px';
            spot.style.height = height + 'px';

            var cw = card.offsetWidth || 360;
            var ch = card.offsetHeight || 200;
            var cardLeft = Math.min(Math.max(14, left + (width - cw) / 2), window.innerWidth - cw - 14);
            var cardTop = (top + height + ch + 24 < window.innerHeight) ? (top + height + 14) : Math.max(14, top - ch - 14);
            if (top + height + ch + 24 >= window.innerHeight && top - ch - 14 < 14) {
                cardTop = Math.max(14, window.innerHeight - ch - 18);
            }
            card.style.left = cardLeft + 'px';
            card.style.top = cardTop + 'px';
        }

        function showTourStep(idx){
            tIdx = idx;
            var st = tStops[tIdx];
            if (!st) return endTour();
            var el = document.querySelector(st.sel);
            if (el) el.scrollIntoView({behavior:'smooth', block:'center'});

            document.getElementById('tstcStep').textContent = 'STEP ' + (tIdx + 1) + ' OF ' + tStops.length;
            document.getElementById('tstcTitle').textContent = st.title;
            document.getElementById('tstcDesc').textContent = st.desc;
            document.getElementById('tstcProg').style.width = (((tIdx + 1) / tStops.length) * 100) + '%';
            document.getElementById('tstcPrev').disabled = (tIdx === 0);
            document.getElementById('tstcNext').innerHTML = (tIdx === tStops.length - 1) ? 'Finish Tour &#10003;' : 'Next &rarr;';

            setTimeout(positionTour, 120);
            setTimeout(positionTour, 420);
        }

        function startTour(idx){
            tStops = getLiveTourStops();
            if (!tStops.length) return;
            overlay.classList.add('active');
            showTourStep(idx || 0);
        }
        function endTour(){ overlay.classList.remove('active'); }

        /* Wire Events */
        fab.addEventListener('click', function(){ openModal(); });
        closeBtn.addEventListener('click', closeModal);
        backdrop.addEventListener('click', function(e){ if (e.target === backdrop) closeModal(); });
        backdrop.querySelectorAll('.tsgm-tab').forEach(function(t){
            t.addEventListener('click', function(){ switchPane(t.dataset.pane); });
        });
        document.querySelectorAll('#tsRoleGrid .tsgm-role').forEach(function(btn){
            btn.addEventListener('click', function(){
                document.querySelectorAll('#tsRoleGrid .tsgm-role').forEach(function(b){ b.classList.remove('active'); });
                btn.classList.add('active');
                renderRole(btn.dataset.role);
            });
        });
        searchIn.addEventListener('input', function(){ renderSearch(searchIn.value); });
        startTourBtn.addEventListener('click', function(){ closeModal(); startTour(0); });
        document.getElementById('tstcClose').addEventListener('click', endTour);
        document.getElementById('tstcPrev').addEventListener('click', function(){ if (tIdx > 0) showTourStep(tIdx - 1); });
        document.getElementById('tstcNext').addEventListener('click', function(){
            if (tIdx < tStops.length - 1) showTourStep(tIdx + 1); else endTour();
        });
        document.getElementById('tsGuideDirectCase').addEventListener('click', function(){
            closeModal();
            if (typeof tsOpenModal === 'function') tsOpenModal('Guided Engineering Consultation');
            else window.location.href = BASE + '/contact-us/';
        });

        window.addEventListener('resize', positionTour);
        window.addEventListener('scroll', positionTour, {passive:true});
        document.addEventListener('keydown', function(e){
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                if (backdrop.classList.contains('open')) closeModal(); else openModal('search');
            } else if (e.key === 'Escape') {
                closeModal(); endTour();
            }
        });


        var aiUrl = 'https://technoservices-ai.vercel.app/api/concierge';
        var aiStoreKey = 'techno_ai_hist_v2';
        var aiHist = [];
        try { aiHist = JSON.parse(sessionStorage.getItem(aiStoreKey) || '[]'); } catch(e) { aiHist = []; }
        var aiForm = document.getElementById('tsAiForm');
        var aiInput = document.getElementById('tsAiInput');
        var aiFeed = document.getElementById('tsAiFeed');
        var aiClear = document.getElementById('tsAiClear');

        function renderMd(raw){
            var s = String(raw || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
            s = s.replace(/\s+/g, ' ');
            s = s.replace(/\s*(?:[-*•]|\d+\.)\s+(.*)/g, '<li>$1</li>');
            s = s.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+|\/[^\s)]+)\)/g, '<a class="tsai-ilink" href="$2">$1 &rarr;</a>');
            s = s.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
            s = s.replace(/\*([^*]+)\*/g, '<em>$1</em>');
            var lines = s.split('\n'), out = [], inUl = false;
            lines.forEach(function(ln){
                var m = ln.match(/^\s*(?:[-*•]|\d+\.)\s+(.*)$/);
                if (m) {
                    if (!inUl) { out.push('<ul>'); inUl = true; }
                    out.push('<li>' + m[1] + '</li>');
                } else {
                    if (inUl) { out.push('</ul>'); inUl = false; }
                    if (ln.trim()) out.push('<div style="margin-bottom:5px;">' + ln + '</div>');
                }
            });
            if (inUl) out.push('</ul>');
            return out.join('');
        }

        function appendMsg(role, text, actions, skipSave){
            var box = document.createElement('div');
            box.className = 'tsai-msg ' + (role === 'user' ? 'user' : 'bot');
            box.innerHTML = (role === 'user') ? String(text).replace(/</g,'&lt;') : renderMd(text);

            if (Array.isArray(actions) && actions.length) {
                var actRow = document.createElement('div');
                actRow.className = 'tsai-act-row';
                actions.forEach(function(a){                    if (a.type === 'audit_card' && a.card) {
                        var c = a.card;
                        var kpi = document.createElement('div');
                        kpi.className = 'tsai-kpi-card';
                        kpi.innerHTML =
                            '<div style="font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#93c5fd;">Techno AI Savings Estimate &bull; ' + c.kw + ' kW (' + c.utility + ')</div>' +
                            '<div class="tsai-kpi-grid">' +
                                '<div class="tsai-kpi-cell"><small>Est. Annual Savings</small><strong>' + c.inr_range + '</strong></div>' +
                                '<div class="tsai-kpi-cell"><small>Energy Saved</small><strong style="color:#38bdf8;">' + c.kwh_range + '</strong></div>' +
                            '</div>' +
                            '<div style="margin-top:8px;display:flex;justify-content:space-between;align-items:center;font-size:11.5px;color:#dbeafe;">' +
                                '<span>Typical Payback: <strong>' + c.payback + '</strong></span>' +
                                '<a href="' + c.url + '" style="color:#fff;font-weight:800;text-decoration:underline;">Open Full Simulator &rarr;</a>' +
                            '</div>';
                        box.appendChild(kpi);
                    } else if (a.type === 'navigate' && a.url) {
                        var lnk = document.createElement('a');
                        lnk.className = 'tsai-act-btn';
                        lnk.href = a.url;
                        lnk.innerHTML = 'Open ' + a.label + ' &rarr;';
                        actRow.appendChild(lnk);
                        if (a.auto && !skipSave) {
                            var toast = document.createElement('div');
                            toast.className = 'tsai-nav-toast';
                            var tid = setTimeout(function(){ window.location.href = a.url; }, 1100);
                            toast.innerHTML = '<span>Opening <strong>' + a.label + '</strong>...</span>';
                            var cBtn = document.createElement('button');
                            cBtn.type = 'button';
                            cBtn.textContent = 'Stay Here';
                            cBtn.style.cssText = 'background:#fff;border:1px solid #10b981;color:#065f46;border-radius:6px;padding:3px 8px;font-size:11px;font-weight:800;cursor:pointer;';
                            cBtn.onclick = function(){ clearTimeout(tid); toast.innerHTML = '<span>Navigation cancelled — click the button above anytime.</span>'; };
                            toast.appendChild(cBtn);
                            box.appendChild(toast);
                        }
                    } else if (a.type === 'open_modal') {
                        var mBtn = document.createElement('button');
                        mBtn.type = 'button';
                        mBtn.className = 'tsai-act-btn';
                        mBtn.innerHTML = 'Open Engineering Consultation &rarr;';
                        mBtn.onclick = function(){ closeModal(); if (typeof tsOpenModal === 'function') tsOpenModal(a.subject || 'Techno AI Consultation'); };
                        actRow.appendChild(mBtn);
                        if (!skipSave) {
                            setTimeout(function(){ closeModal(); if (typeof tsOpenModal === 'function') tsOpenModal(a.subject || 'Techno AI Consultation'); }, 700);
                        }
                    } else if (a.type === 'start_tour') {
                        if (!skipSave) {
                            setTimeout(function(){ closeModal(); startTour(0); }, 500);
                        }
                    }
                });
                if (actRow.children.length) box.appendChild(actRow);
            }
            aiFeed.appendChild(box);
            aiFeed.scrollTop = aiFeed.scrollHeight;
        }

        function initAiFeed(){
            aiFeed.innerHTML = '';
            if (!aiHist.length) {
                appendMsg('model', 'Welcome! I am **Techno AI**. I can **open any page** for you, **launch the live site tour**, calculate **CESC / WBSEDCL / APDCL pumping audit savings**, or connect you directly with our engineers.', [], true);
            } else {
                aiHist.forEach(function(m){ appendMsg(m.role, m.text, m.actions || [], true); });
            }
        }

        async function askTechnoAi(q){
            q = (q || '').trim();
            if (!q) return;
            aiHist.push({role:'user', text:q});
            try { sessionStorage.setItem(aiStoreKey, JSON.stringify(aiHist.slice(-12))); } catch(e){}
            appendMsg('user', q, [], true);

            var wait = document.createElement('div');
            wait.className = 'tsai-msg bot';
            wait.innerHTML = '<span class="tsai-typing"><i></i><i></i><i></i></span>';
            aiFeed.appendChild(wait);
            aiFeed.scrollTop = aiFeed.scrollHeight;

            try {
                var r = await fetch(aiUrl, {
                    method:'POST',
                    headers:{'Content-Type':'application/json'},
                    body:JSON.stringify({messages: aiHist.map(function(x){ return {role:x.role, text:x.text}; })})
                });
                var d = await r.json();
                wait.remove();
                var ans = d.reply || d.error || 'Please click Submit Your Case below to reach our engineers.';
                var acts = Array.isArray(d.actions) ? d.actions : [];
                aiHist.push({role:'model', text:ans, actions:acts});
                try { sessionStorage.setItem(aiStoreKey, JSON.stringify(aiHist.slice(-12))); } catch(e){}
                appendMsg('model', ans, acts, false);
            } catch (err) {
                wait.innerHTML = 'Techno AI is temporarily offline — click <strong>Submit Your Case</strong> below.';
            }
        }

        if (aiForm) {
            initAiFeed();
            aiForm.addEventListener('submit', function(e){
                e.preventDefault();
                var q = aiInput.value;
                aiInput.value = '';
                askTechnoAi(q);
            });
            document.querySelectorAll('#tsAiChips .tsai-chip').forEach(function(ch){
                ch.addEventListener('click', function(){ askTechnoAi(ch.dataset.q); });
            });
            if (aiClear) {
                aiClear.addEventListener('click', function(){
                    aiHist = [];
                    try { sessionStorage.removeItem(aiStoreKey); } catch(e){}
                    initAiFeed();
                });
            }
        }
        renderRole('plant');
        renderSearch('');
    })();
    </script>
    <?php
}, 115);

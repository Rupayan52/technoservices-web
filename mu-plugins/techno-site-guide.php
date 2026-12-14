<?php
/**
 * Plugin Name: Techno Services Executive Site Guide & Techno AI
 * Description: Designer on-demand visitor guidance system with Role-Based Pathfinding, Live Page-Aware Spotlight Tours, Command-K Search, and Techno AI.
 */
if (!defined('ABSPATH')) exit;

add_filter('litespeed_optimize_css_excludes', function ($list) {
    $list[] = 'ts-tour-prompt-css';
    $list[] = 'ts-site-guide-css';
    return $list;
});


add_filter('litespeed_optimize_js_excludes', function ($list) {
    $list[] = 'ts-site-guide-js';
    $list[] = 'ts_tour_prompt_never_v2';
    return $list;
});


add_action('wp_head', function () {
    if (is_admin()) return; ?>
    <style id="ts-site-guide-css">
        /* Full Astra CSS Immunity */
        #ts-guide-fab,#ts-guide-fab *,#ts-tour-prompt,#ts-tour-prompt *,#ts-guide-backdrop,#ts-guide-backdrop *,#ts-tour-overlay,#ts-tour-overlay *{
            box-sizing:border-box!important;
            font-family:'Plus Jakarta Sans','Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif!important;
            letter-spacing:-0.01em;
        }
        button#ts-guide-fab,#ts-guide-fab button,#ts-tour-prompt button,#ts-guide-backdrop button,#ts-tour-overlay button{
            margin:0!important;min-height:0!important;min-width:0!important;text-transform:none!important;
            box-shadow:none!important;line-height:1.2!important;
        }
        #ts-guide-fab svg,#ts-tour-prompt svg,#ts-guide-backdrop svg,#ts-tour-overlay svg{
            display:block!important;margin:0!important;padding:0!important;flex-shrink:0!important;
            position:static!important;transform:none!important;max-width:none!important;
        }

        /* Lock page scroll & hide competing floating pills while Guide or Tour is open */
        body.ts-guide-open{overflow:hidden!important}
        body.ts-guide-open #ts-guide-fab,body.ts-tour-active #ts-guide-fab,body.ts-guide-open #ts-tour-prompt,body.ts-tour-active #ts-tour-prompt{opacity:0!important;pointer-events:none!important;transform:translateY(10px)!important}

        /* 1. Bottom-Left Glassmorphic Trigger (level with Quick Enquiry / AMC) */
        #ts-guide-fab{
            position:fixed!important;left:18px!important;bottom:calc(18px + env(safe-area-inset-bottom, 0px))!important;
            z-index:999980!important;height:44px!important;
            display:inline-flex!important;align-items:center!important;gap:9px!important;
            background:linear-gradient(135deg,rgba(9,20,40,.94),rgba(18,43,84,.94))!important;
            backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);
            color:#ffffff!important;border:1px solid rgba(96,165,250,.45)!important;border-radius:999px!important;
            padding:0 16px 0 11px!important;cursor:pointer!important;
            box-shadow:0 12px 28px rgba(7,14,28,.34),0 0 0 1px rgba(255,255,255,.08) inset!important;
            transition:transform .2s cubic-bezier(.16,1,.3,1),box-shadow .2s ease,opacity .2s ease!important;
        }
        #ts-guide-fab:hover{transform:translateY(-2px)!important;box-shadow:0 16px 34px rgba(33,85,155,.42)!important}
        .tsgf-pulse{
            width:26px!important;height:26px!important;border-radius:50%!important;
            background:linear-gradient(135deg,#38bdf8,#21559B)!important;
            display:inline-flex!important;align-items:center!important;justify-content:center!important;
            color:#fff!important;flex-shrink:0!important;position:relative!important;
        }
        .tsgf-pulse::after{
            content:'';position:absolute;inset:-3px;border-radius:50%;border:1.5px solid rgba(56,189,248,.55);
            animation:tsgfRing 2.6s ease-out infinite;
        }
        @keyframes tsgfRing{0%{transform:scale(.9);opacity:.85}100%{transform:scale(1.45);opacity:0}}
        .tsgf-lbl{font-size:13px!important;font-weight:700!important;white-space:nowrap!important;color:#fff!important}
        .tsgf-kbd{
            font-size:10px!important;font-weight:700!important;color:#93c5fd!important;
            background:rgba(255,255,255,.1)!important;border:1px solid rgba(148,163,184,.28)!important;
            padding:3px 6px!important;border-radius:6px!important;line-height:1!important;
        }

        /* 2. Executive Command Modal (sits above Quick Enquiry / AMC) */
        #ts-guide-backdrop{
            position:fixed!important;inset:0!important;z-index:999990!important;
            background:rgba(6,12,24,.72)!important;backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
            display:none!important;align-items:center!important;justify-content:center!important;padding:20px!important;
        }
        #ts-guide-backdrop.open{display:flex!important}
        .tsgm-shell{
            width:100%!important;max-width:840px!important;max-height:86vh!important;
            background:#ffffff!important;border:1px solid rgba(148,163,184,.22)!important;border-radius:24px!important;
            box-shadow:0 36px 80px -12px rgba(4,9,20,.55)!important;overflow:hidden!important;
            display:flex!important;flex-direction:column!important;animation:tsgmPop .22s cubic-bezier(.16,1,.3,1);
        }
        @keyframes tsgmPop{from{opacity:0;transform:translateY(14px) scale(.985)}to{opacity:1;transform:translateY(0) scale(1)}}

        .tsgm-grab{display:none!important;width:40px;height:4px;border-radius:999px;background:rgba(255,255,255,.28);margin:0 auto 10px!important}
        .tsgm-head{
            background:radial-gradient(circle at 85% 15%,rgba(56,189,248,.22),transparent 45%),linear-gradient(145deg,#071022 0%,#0f274c 58%,#1a4482 100%)!important;
            padding:20px 24px 16px!important;color:#fff!important;flex-shrink:0!important;
        }
        .tsgm-htop{display:flex!important;align-items:flex-start!important;justify-content:space-between!important;gap:14px!important;margin-bottom:14px!important}
        .tsgm-kicker{font-size:10px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.16em!important;color:#7dd3fc!important;margin-bottom:4px!important}
        .tsgm-title{margin:0!important;font-size:19.5px!important;font-weight:800!important;color:#fff!important;line-height:1.2!important;letter-spacing:-0.02em!important}
        .tsgm-sub{margin:4px 0 0!important;font-size:12.5px!important;color:#cbd5e1!important;line-height:1.45!important}
        .tsgm-close{
            width:34px!important;height:34px!important;padding:0!important;border-radius:999px!important;
            background:rgba(255,255,255,.1)!important;border:1px solid rgba(255,255,255,.18)!important;color:#fff!important;
            cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;
            flex-shrink:0!important;transition:background .15s ease!important;
        }
        .tsgm-close:hover{background:rgba(255,255,255,.22)!important}

        /* Sleek Single-Row Segmented Tab Bar */
        .tsgm-tabs{
            display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:4px!important;
            background:rgba(5,12,26,.46)!important;border:1px solid rgba(148,163,184,.18)!important;
            padding:4px!important;border-radius:13px!important;
        }
        .tsgm-tab{
            background:transparent!important;border:none!important;color:#cbd5e1!important;
            padding:9px 8px!important;border-radius:9px!important;font-size:12.4px!important;font-weight:700!important;
            cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:6px!important;
            white-space:nowrap!important;transition:all .16s ease!important;
        }
        .tsgm-tab:hover{color:#ffffff!important;background:rgba(255,255,255,.07)!important}
        .tsgm-tab.active{background:#ffffff!important;color:#0b1c39!important;box-shadow:0 4px 12px rgba(7,14,28,.22)!important}
        .tsgm-tab-ai.active{background:linear-gradient(135deg,#e0f2fe,#ffffff)!important;color:#153b73!important}

        /* Modal Body */
        .tsgm-body{padding:20px 24px!important;overflow-y:auto!important;flex:1 1 auto!important;background:#f8fafc!important;-webkit-overflow-scrolling:touch}
        .tsgm-pane{display:none!important}
        .tsgm-pane.active{display:block!important}

        /* Pane 1: Compact Precision Role Grid + Immediate Path Box */
        .tsgm-roles{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:10px!important;margin-bottom:14px!important}
        .tsgm-role{
            text-align:left!important;background:#ffffff!important;border:1.5px solid #e2e8f0!important;border-radius:14px!important;
            padding:13px 14px!important;cursor:pointer!important;transition:all .18s ease!important;
            display:flex!important;gap:11px!important;align-items:center!important;width:100%!important;
        }
        .tsgm-role:hover{border-color:#93c5fd!important;background:#f8fbff!important}
        .tsgm-role.active{border-color:#21559B!important;background:#eff6ff!important;box-shadow:0 6px 18px rgba(33,85,155,.11)!important}
        .tsgm-rico{
            width:38px!important;height:38px!important;padding:0!important;margin:0!important;border-radius:11px!important;
            background:#dbeafe!important;color:#21559B!important;
            display:flex!important;align-items:center!important;justify-content:center!important;flex-shrink:0!important;
        }
        .tsgm-rico.teal{background:#ccfbf1!important;color:#0f766e!important}
        .tsgm-rico.amber{background:#fef3c7!important;color:#b45309!important}
        .tsgm-rico.purple{background:#f3e8ff!important;color:#7e22ce!important}
        .tsgm-rtxt{min-width:0!important}
        .tsgm-role strong{display:block!important;font-size:13.4px!important;font-weight:800!important;color:#0f172a!important;line-height:1.25!important}
        .tsgm-role span{display:block!important;font-size:11.6px!important;color:#475569!important;line-height:1.35!important;margin-top:2px!important}

        .tsgm-route-box{
            background:#ffffff!important;border:1px solid #cbd5e1!important;border-top:3px solid #21559B!important;
            border-radius:16px!important;padding:16px 18px!important;box-shadow:0 4px 16px rgba(15,23,42,.04)!important;
        }
        .tsgm-route-hd{margin-bottom:12px!important}
        .tsgm-route-hd h4{margin:0!important;font-size:13.8px!important;font-weight:800!important;color:#0f294d!important}
        .tsgm-steps{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:10px!important}
        .tsgm-step{
            display:flex!important;flex-direction:column!important;justify-content:space-between!important;gap:6px!important;
            background:#f8fafc!important;border:1px solid #e2e8f0!important;border-radius:12px!important;padding:12px 13px!important;
            text-decoration:none!important;transition:all .16s ease!important;
        }
        .tsgm-step:hover{border-color:#21559B!important;background:#eff6ff!important;transform:translateY(-1px)}
        .tsgm-step small{display:block!important;font-size:9.8px!important;font-weight:800!important;text-transform:uppercase!important;color:#21559B!important;letter-spacing:.08em!important;margin-bottom:3px!important}
        .tsgm-step strong{display:block!important;font-size:12.8px!important;font-weight:800!important;color:#0f172a!important;line-height:1.25!important}
        .tsgm-step span{display:block!important;font-size:11.4px!important;color:#475569!important;line-height:1.38!important}

        /* Pane 2: Spotlight Tour Launcher */
        .tsgm-tour-hero{
            background:linear-gradient(135deg,#0b1c39,#1a4482)!important;color:#fff!important;
            border-radius:16px!important;padding:18px 20px!important;
            display:flex!important;flex-wrap:wrap!important;align-items:center!important;justify-content:space-between!important;gap:14px!important;margin-bottom:14px!important;
        }
        .tsgm-tour-hero h4{margin:0 0 4px!important;font-size:15.5px!important;font-weight:800!important;color:#fff!important}
        .tsgm-tour-hero p{margin:0!important;font-size:12.4px!important;color:#cbd5e1!important;max-width:460px!important;line-height:1.45!important}
        .tsgm-primary-btn{
            background:#ffffff!important;color:#0b1c39!important;border:none!important;
            border-radius:10px!important;padding:11px 16px!important;font-size:12.8px!important;font-weight:800!important;
            cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:7px!important;white-space:nowrap!important;
            transition:transform .15s ease,background .15s ease!important;
        }
        .tsgm-primary-btn:hover{transform:translateY(-1px);background:#e0f2fe!important}
        .tsgm-primary-btn.cobalt{background:linear-gradient(135deg,#21559B,#153b73)!important;color:#fff!important}
        .tsgm-primary-btn.cobalt:hover{background:linear-gradient(135deg,#2563eb,#1d4ed8)!important}

        .tsgm-stop-list{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:9px!important}
        .tsgm-stop-chip{
            background:#ffffff!important;border:1px solid #e2e8f0!important;border-radius:12px!important;padding:11px 13px!important;
            display:flex!important;align-items:center!important;gap:10px!important;cursor:pointer!important;text-align:left!important;width:100%!important;transition:all .15s!important;
        }
        .tsgm-stop-chip:hover{border-color:#21559B!important;background:#eff6ff!important}
        .tsgm-stop-num{
            width:26px!important;height:26px!important;border-radius:8px!important;background:#dbeafe!important;color:#1d4ed8!important;
            font-size:11.5px!important;font-weight:800!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;flex-shrink:0!important;
        }
        .tsgm-stop-chip strong{display:block!important;font-size:12.6px!important;font-weight:800!important;color:#0f172a!important;line-height:1.25!important}
        .tsgm-stop-chip span{display:block!important;font-size:11.2px!important;color:#64748b!important;margin-top:2px!important}

        /* Pane 3: Command-K Search */
        .tsgm-search-wrap{position:relative!important;margin-bottom:12px!important}
        .tsgm-search{
            width:100%!important;padding:12px 14px 12px 40px!important;border-radius:12px!important;
            border:1.5px solid #cbd5e1!important;background:#ffffff!important;font-size:13.5px!important;
            font-weight:600!important;color:#0f172a!important;outline:none!important;
        }
        .tsgm-search:focus{border-color:#21559B!important;box-shadow:0 0 0 3px rgba(33,85,155,.12)!important}
        .tsgm-search-ico{position:absolute!important;left:13px!important;top:50%!important;transform:translateY(-50%)!important;color:#64748b!important;pointer-events:none!important}
        .tsgm-results{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:8px!important;max-height:310px!important;overflow-y:auto!important}
        .tsgm-res{
            display:flex!important;align-items:center!important;justify-content:space-between!important;gap:10px!important;
            background:#ffffff!important;border:1px solid #e2e8f0!important;border-radius:11px!important;padding:10px 12px!important;
            text-decoration:none!important;transition:all .15s ease!important;
        }
        .tsgm-res:hover{border-color:#21559B!important;background:#eff6ff!important}
        .tsgm-res strong{display:block!important;font-size:12.8px!important;font-weight:800!important;color:#0f172a!important}
        .tsgm-res span{display:block!important;font-size:11.3px!important;color:#64748b!important;margin-top:2px!important}
        .tsgm-res em{
            font-style:normal!important;font-size:9.5px!important;font-weight:800!important;text-transform:uppercase!important;
            padding:3px 7px!important;border-radius:6px!important;background:#f1f5f9!important;color:#334155!important;white-space:nowrap!important;
        }

        /* Pane 4: Techno AI Executive Workspace */
        .tsai-shell{background:#ffffff!important;border:1px solid #cbd5e1!important;border-radius:16px!important;overflow:hidden!important;box-shadow:0 8px 24px rgba(15,23,42,.06)!important;display:flex!important;flex-direction:column!important}
        .tsai-bar{background:linear-gradient(135deg,#0b172a,#173f78)!important;padding:11px 14px!important;display:flex!important;align-items:center!important;justify-content:space-between!important;gap:10px!important;color:#fff!important}
        .tsai-brand{display:flex!important;align-items:center!important;gap:9px!important}
        .tsai-av{width:28px!important;height:28px!important;border-radius:9px!important;background:linear-gradient(135deg,#38bdf8,#21559B)!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;font-weight:800!important;font-size:13px!important;color:#fff!important;flex-shrink:0!important}
        .tsai-brand strong{display:block!important;font-size:13.4px!important;font-weight:800!important;line-height:1.15!important;color:#fff!important}
        .tsai-brand span{display:inline-flex!important;align-items:center!important;gap:5px!important;font-size:10.6px!important;color:#93c5fd!important}
        .tsai-dot{width:6px;height:6px;border-radius:50%;background:#34d399;box-shadow:0 0 6px #34d399;display:inline-block}
        .tsai-clr{background:rgba(255,255,255,.12)!important;border:1px solid rgba(255,255,255,.22)!important;color:#e2e8f0!important;padding:5px 10px!important;border-radius:8px!important;font-size:11px!important;font-weight:700!important;cursor:pointer!important}
        .tsai-clr:hover{background:rgba(255,255,255,.22)!important}

        .tsai-feed{height:285px!important;overflow-y:auto!important;padding:14px!important;background:#f8fafc!important;display:flex!important;flex-direction:column!important;gap:10px!important}
        .tsai-msg{max-width:88%!important;padding:10px 13px!important;border-radius:14px!important;font-size:13px!important;line-height:1.52!important;word-break:break-word!important}
        .tsai-msg.user{align-self:flex-end!important;background:linear-gradient(135deg,#21559B,#153b73)!important;color:#ffffff!important;border-bottom-right-radius:4px!important}
        .tsai-msg.bot{align-self:flex-start!important;background:#ffffff!important;color:#0f172a!important;border:1px solid #e2e8f0!important;border-bottom-left-radius:4px!important;box-shadow:0 2px 8px rgba(15,23,42,.04)!important}
        .tsai-msg.bot strong{color:#0f294d!important;font-weight:800!important}
        .tsai-msg.bot ul,.tsai-msg.bot ol{margin:5px 0 5px 18px!important;padding:0!important}
        .tsai-msg.bot li{margin-bottom:3px!important}
        .tsai-msg.bot a.tsai-ilink{color:#21559B!important;font-weight:700!important;text-decoration:underline!important}

        .tsai-act-row{display:flex!important;flex-wrap:wrap!important;gap:7px!important;margin-top:8px!important}
        .tsai-act-btn{display:inline-flex!important;align-items:center!important;gap:6px!important;background:#eff6ff!important;border:1px solid #93c5fd!important;color:#1d4ed8!important;padding:7px 11px!important;border-radius:9px!important;font-size:11.8px!important;font-weight:800!important;text-decoration:none!important;cursor:pointer!important}
        .tsai-act-btn:hover{background:#21559B!important;color:#ffffff!important;border-color:#21559B!important}
        .tsai-kpi-card{margin-top:8px!important;background:linear-gradient(135deg,#0f294d,#1e40af)!important;color:#fff!important;border-radius:12px!important;padding:11px 13px!important}
        .tsai-kpi-grid{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:7px!important;margin-top:7px!important}
        .tsai-kpi-cell{background:rgba(255,255,255,.1)!important;border-radius:8px!important;padding:7px 9px!important}
        .tsai-kpi-cell small{display:block!important;font-size:9.8px!important;text-transform:uppercase!important;color:#93c5fd!important;font-weight:700!important}
        .tsai-kpi-cell strong{display:block!important;font-size:13px!important;color:#34d399!important;font-weight:800!important;margin-top:2px!important}
        .tsai-nav-toast{margin-top:8px!important;background:#ecfdf5!important;border:1px solid #6ee7b7!important;color:#065f46!important;border-radius:10px!important;padding:7px 11px!important;font-size:11.8px!important;font-weight:700!important;display:flex!important;align-items:center!important;justify-content:space-between!important;gap:8px!important}

        .tsai-chips{display:flex!important;gap:6px!important;padding:8px 12px!important;background:#ffffff!important;border-top:1px solid #e2e8f0!important;overflow-x:auto!important;scrollbar-width:none}
        .tsai-chips::-webkit-scrollbar{display:none}
        .tsai-chip{background:#f1f5f9!important;border:1px solid #cbd5e1!important;color:#1e293b!important;padding:5px 10px!important;border-radius:999px!important;font-size:11.2px!important;font-weight:700!important;cursor:pointer!important;white-space:nowrap!important;flex-shrink:0!important}
        .tsai-chip:hover{background:#eff6ff!important;border-color:#21559B!important;color:#21559B!important}
        .tsai-form{display:flex!important;gap:7px!important;padding:9px 12px 11px!important;background:#ffffff!important;border-top:1px solid #f1f5f9!important;margin:0!important}
        .tsai-typing{display:inline-flex;gap:4px;align-items:center;padding:4px 2px}
        .tsai-typing i{width:6px;height:6px;border-radius:50%;background:#21559B;display:block;animation:tsaiBounce 1.1s infinite ease-in-out}
        .tsai-typing i:nth-child(2){animation-delay:.18s}
        .tsai-typing i:nth-child(3){animation-delay:.36s}
        @keyframes tsaiBounce{0%,80%,100%{transform:scale(.6);opacity:.4}40%{transform:scale(1);opacity:1}}

        /* Modal Footer */
        .tsgm-foot{
            background:#ffffff!important;border-top:1px solid #e2e8f0!important;padding:12px 24px!important;
            display:flex!important;flex-wrap:wrap!important;align-items:center!important;justify-content:space-between!important;gap:8px!important;
            font-size:11.8px!important;color:#64748b!important;flex-shrink:0!important;
        }
        .tsgm-foot-cta{background:none!important;border:none!important;color:#21559B!important;font-size:12.2px!important;font-weight:800!important;cursor:pointer!important;padding:0!important}
        .tsgm-foot-cta:hover{text-decoration:underline!important}

        /* 3. Live Page Spotlight Tour Overlay (topmost layer, strictly outside modal) */
        #ts-tour-overlay{position:fixed!important;inset:0!important;z-index:999995!important;display:none!important;pointer-events:none!important}
        #ts-tour-overlay.active{display:block!important}
        #ts-tour-spot{
            position:fixed!important;border-radius:14px!important;border:2.5px solid #38bdf8!important;
            box-shadow:0 0 0 9999px rgba(6,12,24,.76),0 0 30px rgba(56,189,248,.5)!important;
            transition:top .32s cubic-bezier(.16,1,.3,1),left .32s cubic-bezier(.16,1,.3,1),width .32s cubic-bezier(.16,1,.3,1),height .32s cubic-bezier(.16,1,.3,1)!important;
            pointer-events:none!important;
        }
        #ts-tour-card{
            position:fixed!important;width:368px!important;max-width:calc(100vw - 24px)!important;
            background:#ffffff!important;border:1px solid rgba(148,163,184,.35)!important;border-top:4px solid #21559B!important;
            border-radius:18px!important;padding:18px 20px!important;box-shadow:0 28px 64px rgba(4,9,20,.48)!important;
            pointer-events:auto!important;transition:top .28s ease,left .28s ease!important;
        }
        .tstc-meta{display:flex!important;justify-content:space-between!important;align-items:center!important;margin-bottom:8px!important}
        .tstc-step{font-size:10.5px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.12em!important;color:#21559B!important;background:#eff6ff!important;padding:4px 9px!important;border-radius:999px!important}
        .tstc-x{width:28px!important;height:28px!important;padding:0!important;border-radius:999px!important;background:#f1f5f9!important;border:none!important;color:#475569!important;cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important}
        .tstc-h{margin:0 0 6px!important;font-size:16px!important;font-weight:800!important;color:#0f172a!important;line-height:1.25!important}
        .tstc-p{margin:0 0 14px!important;font-size:12.8px!important;color:#475569!important;line-height:1.55!important}
        .tstc-prog{height:4px;background:#e2e8f0;border-radius:999px;overflow:hidden;margin-bottom:14px}
        .tstc-prog-fill{height:100%;background:linear-gradient(90deg,#21559B,#38bdf8);transition:width .25s ease}
        .tstc-nav{display:flex!important;justify-content:space-between!important;align-items:center!important;gap:8px!important}
        .tstc-btn{padding:9px 14px!important;border-radius:10px!important;font-size:12.5px!important;font-weight:800!important;cursor:pointer!important;border:1px solid #cbd5e1!important;background:#f8fafc!important;color:#334155!important}
        .tstc-btn.pri{background:linear-gradient(135deg,#21559B,#153b73)!important;border-color:#21559B!important;color:#ffffff!important}
        .tstc-btn:disabled{opacity:.4!important;cursor:not-allowed!important}

        /* Mobile Bottom-Sheet Refinement */
        @media(max-width:680px){
            #ts-guide-fab{left:12px!important;bottom:calc(16px + env(safe-area-inset-bottom, 0px))!important;height:42px!important;padding:0 12px 0 8px!important;gap:7px!important}
            .tsgf-pulse{width:24px!important;height:24px!important}
            .tsgf-lbl{font-size:12.2px!important}
            .tsgf-sub{font-size:11.2px!important}
            #ts-tour-prompt{left:12px!important;right:12px!important;width:auto!important;max-width:none!important;bottom:calc(72px + env(safe-area-inset-bottom, 0px))!important}
            #ts-tour-prompt::after{left:22px}
            .tsgf-kbd{display:none!important}
            #ts-guide-backdrop{padding:0!important;align-items:flex-end!important}
            .tsgm-shell{max-width:100%!important;max-height:90dvh!important;border-radius:24px 24px 0 0!important;border-bottom:none!important}
            .tsgm-grab{display:block!important}
            .tsgm-head{padding:10px 16px 14px!important}
            .tsgm-title{font-size:17px!important}
            .tsgm-sub{display:none!important}
            .tsgm-tab{font-size:11.6px!important;padding:8px 4px!important;gap:4px!important}
            .tsgm-tab svg{display:none!important}
            .tsgm-body{padding:14px 16px!important}
            /* Keep 2x2 compact role grid on phone so Recommended Path shows immediately! */
            .tsgm-roles{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:8px!important;margin-bottom:12px!important}
            .tsgm-role{flex-direction:column!important;align-items:flex-start!important;gap:7px!important;padding:11px!important}
            .tsgm-rico{width:32px!important;height:32px!important;border-radius:9px!important}
            .tsgm-role strong{font-size:12.4px!important}
            .tsgm-role span{display:none!important}
            .tsgm-steps,.tsgm-stop-list,.tsgm-results{grid-template-columns:1fr!important}
            .tsgm-tour-hero{padding:15px!important}
            .tsgm-primary-btn{width:100%!important}
            .tsai-feed{height:44dvh!important;min-height:220px!important;max-height:330px!important}
            .tsgm-foot{padding:11px 16px calc(12px + env(safe-area-inset-bottom, 0px))!important}
            .tsgm-foot-note{display:none!important}
            #ts-tour-card{left:12px!important;right:12px!important;width:auto!important;max-width:none!important}
        }
    </style>
    <?php
}, 96);

add_action('wp_footer', function () {
    if (is_admin()) return;
    $b = 'https://www.technoservicesengineering.com';
    ?>
    <!-- Bottom-Left Techno AI & Site Guide Pill -->
    <button type="button" id="ts-guide-fab" aria-label="Open Techno AI and Website Guide">
        <span class="tsgf-pulse">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z"/><circle cx="19" cy="5" r="1.6"/></svg>
            <i class="tsgf-live" aria-hidden="true"></i>
        </span>
        <span class="tsgf-lbl">Techno AI</span>
        <span class="tsgf-div" aria-hidden="true"></span>
        <span class="tsgf-sub">Guide</span>
        <span class="tsgf-kbd">Ctrl K</span>
    </button>

    
    <style id="ts-tour-prompt-css" data-no-optimize="1" data-cfasync="false">
        #ts-tour-prompt,#ts-tour-prompt *{
            box-sizing:border-box!important;
            font-family:'Plus Jakarta Sans','Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif!important;
            letter-spacing:-0.01em;
        }
        #ts-tour-prompt{
            position:fixed!important;left:18px!important;right:auto!important;
            bottom:calc(76px + env(safe-area-inset-bottom, 0px))!important;
            z-index:999985!important;width:332px!important;max-width:calc(100vw - 24px)!important;
            display:block!important;margin:0!important;
            background:radial-gradient(circle at 90% 10%,rgba(56,189,248,.2),transparent 52%),linear-gradient(150deg,rgba(8,18,36,.97) 0%,rgba(16,40,78,.97) 100%)!important;
            backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
            border:1px solid rgba(96,165,250,.48)!important;border-radius:18px!important;padding:16px 17px 15px!important;
            color:#ffffff!important;box-shadow:0 24px 52px rgba(4,9,20,.5),0 0 0 1px rgba(255,255,255,.07) inset!important;
            opacity:0;visibility:hidden;transform:translateY(14px) scale(.97);pointer-events:none;
            transition:opacity .28s cubic-bezier(.16,1,.3,1),transform .28s cubic-bezier(.16,1,.3,1),visibility .28s!important;
        }
        #ts-tour-prompt.show{
            opacity:1!important;visibility:visible!important;transform:translateY(0) scale(1)!important;pointer-events:auto!important;
        }
        #ts-tour-prompt::after{
            content:'';position:absolute;left:24px;bottom:-6px;width:11px;height:11px;
            background:#0f264b;border-right:1px solid rgba(96,165,250,.48);border-bottom:1px solid rgba(96,165,250,.48);
            transform:rotate(45deg);
        }
        #ts-tour-prompt .tstp-top{display:flex!important;align-items:center!important;justify-content:space-between!important;gap:8px!important;margin-bottom:8px!important}
        #ts-tour-prompt .tstp-kicker{display:inline-flex!important;align-items:center!important;gap:5px!important;font-size:10px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.12em!important;color:#7dd3fc!important}
        #ts-tour-prompt .tstp-x{width:24px!important;height:24px!important;padding:0!important;border-radius:999px!important;background:rgba(255,255,255,.12)!important;border:none!important;color:#cbd5e1!important;cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;min-height:0!important;min-width:0!important;margin:0!important}
        #ts-tour-prompt .tstp-x:hover{background:rgba(255,255,255,.22)!important;color:#fff!important}
        #ts-tour-prompt .tstp-h{margin:0 0 5px!important;font-size:15px!important;font-weight:800!important;color:#ffffff!important;line-height:1.25!important}
        #ts-tour-prompt .tstp-p{margin:0 0 13px!important;font-size:12.2px!important;color:#cbd5e1!important;line-height:1.48!important}
        #ts-tour-prompt .tstp-acts{display:flex!important;align-items:center!important;gap:8px!important}
        #ts-tour-prompt .tstp-go{flex:1!important;background:linear-gradient(135deg,#38bdf8,#21559B)!important;color:#ffffff!important;border:none!important;border-radius:10px!important;padding:9px 13px!important;font-size:12.4px!important;font-weight:800!important;cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:6px!important;white-space:nowrap!important;min-height:0!important;margin:0!important}
        #ts-tour-prompt .tstp-go:hover{filter:brightness(1.08)}
        #ts-tour-prompt .tstp-never{background:rgba(255,255,255,.08)!important;border:1px solid rgba(148,163,184,.3)!important;color:#cbd5e1!important;border-radius:10px!important;padding:9px 11px!important;font-size:11.6px!important;font-weight:700!important;cursor:pointer!important;white-space:nowrap!important;min-height:0!important;margin:0!important}
        #ts-tour-prompt .tstp-never:hover{background:rgba(255,255,255,.16)!important;color:#ffffff!important}
        @media(max-width:680px){
            #ts-tour-prompt{left:12px!important;right:12px!important;width:auto!important;max-width:none!important;bottom:calc(72px + env(safe-area-inset-bottom, 0px))!important}
            #ts-tour-prompt::after{left:22px!important}
        }
    </style>
    <!-- Auto-Prompted Guided Tour Invitation (Device-Persistent Opt-Out) -->
    <div id="ts-tour-prompt" role="dialog" aria-label="Website Guided Tour Prompt">
        <div class="tstp-top">
            <span class="tstp-kicker">&#10022; Techno AI &bull; Guided Tour</span>
            <button type="button" class="tstp-x" id="tsPromptClose" aria-label="Dismiss for now">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <h4 class="tstp-h">Take a quick tour of Techno Services?</h4>
        <p class="tstp-p">See our 4 divisions, 7 OEM principals, energy audit ROI tool, and <strong>Techno AI</strong> assistant in 45 seconds.</p>
        <div class="tstp-acts">
            <button type="button" class="tstp-go" id="tsPromptStart">Take the Tour &rarr;</button>
            <button type="button" class="tstp-never" id="tsPromptNever">Don&#8217;t show this again</button>
        </div>
    </div>

    <!-- Command & Guidance Modal (Mobile Bottom Sheet / Desktop Palette) -->
    <div id="ts-guide-backdrop" role="dialog" aria-modal="true" aria-label="Techno Services Website Guidance System">
        <div class="tsgm-shell">
            <div class="tsgm-head">
                <div class="tsgm-grab"></div>
                <div class="tsgm-htop">
                    <div>
                        <div class="tsgm-kicker">Interactive Wayfinder &bull; Techno Services</div>
                        <h3 class="tsgm-title">How can we guide your visit?</h3>
                        <p class="tsgm-sub">Pick your role for a tailored path, run a live visual walkthrough, search all divisions, or ask Techno AI.</p>
                    </div>
                    <button type="button" class="tsgm-close" id="tsGuideClose" aria-label="Close Guide">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                <div class="tsgm-tabs" role="tablist">
                    <button type="button" class="tsgm-tab active" data-pane="roles">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                        Paths
                    </button>
                    <button type="button" class="tsgm-tab" data-pane="tour">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        Page Tour
                    </button>
                    <button type="button" class="tsgm-tab" data-pane="search">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Search
                    </button>
                    <button type="button" class="tsgm-tab tsgm-tab-ai" data-pane="ai">
                        Techno AI &#10022;
                    </button>
                </div>
            </div>

            <div class="tsgm-body">
                <!-- PANE 1: Role-Based Pathfinding -->
                <div class="tsgm-pane active" data-pane="roles">
                    <div class="tsgm-roles" id="tsRoleGrid">
                        <button type="button" class="tsgm-role active" data-role="plant">
                            <span class="tsgm-rico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20h20M4 20V8l6 4V8l6 4V4h4v16"/></svg></span>
                            <div class="tsgm-rtxt"><strong>Plant &amp; Infra Client</strong><span>Pumping, WTP/STP, drives, solar &amp; energy audits.</span></div>
                        </button>
                        <button type="button" class="tsgm-role" data-role="oem">
                            <span class="tsgm-rico teal"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 0 0 0 18M12 3a14 14 0 0 1 0 18"/></svg></span>
                            <div class="tsgm-rtxt"><strong>OEM / Tech Partner</strong><span>Eastern &amp; NE India engineering channel partner.</span></div>
                        </button>
                        <button type="button" class="tsgm-role" data-role="talent">
                            <span class="tsgm-rico amber"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                            <div class="tsgm-rtxt"><strong>Engineer &amp; Careers</strong><span>4 operational squads, OEM training &amp; tracks.</span></div>
                        </button>
                        <button type="button" class="tsgm-role" data-role="docs">
                            <span class="tsgm-rico purple"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
                            <div class="tsgm-rtxt"><strong>Brochures &amp; AMC</strong><span>Corporate docs, OEM portals &amp; 3 hubs.</span></div>
                        </button>
                    </div>
                    <div class="tsgm-route-box" id="tsRouteBox"></div>
                </div>

                <!-- PANE 2: Live Spotlight Page Tour -->
                <div class="tsgm-pane" data-pane="tour">
                    <div class="tsgm-tour-hero">
                        <div>
                            <h4>Interactive Spotlight Tour</h4>
                            <p>Step-by-step live walkthrough of every major tool, division, and OEM section on this page in under 45 seconds.</p>
                        </div>
                        <button type="button" class="tsgm-primary-btn" id="tsStartTourBtn">Start Live Spotlight Tour &rarr;</button>
                    </div>
                    <div class="tsgm-stop-list" id="tsTourPreviewList"></div>
                </div>

                <!-- PANE 3: Instant Command-K Search -->
                <div class="tsgm-pane" data-pane="search">
                    <div class="tsgm-search-wrap">
                        <svg class="tsgm-search-ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" id="tsGuideSearch" class="tsgm-search" placeholder="Search divisions, OEMs, tools (e.g. slurry, Grundfos, CESC audit)..." autocomplete="off">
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
                            <input type="text" id="tsAiInput" class="tsgm-search" style="padding:10px 13px!important;font-size:13px!important;" placeholder="Ask Techno AI or say 'open Grundfos page'..." autocomplete="off">
                            <button type="submit" class="tsgm-primary-btn cobalt" id="tsAiSend" style="padding:10px 15px!important;width:auto!important;">Send &rarr;</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="tsgm-foot">
                <span class="tsgm-foot-note"><strong>Case-Specific Engineering:</strong> Every system is sized by our engineers—never self-selected from generic pump curves.</span>
                <button type="button" class="tsgm-foot-cta" id="tsGuideDirectCase">Speak with an Engineer &bull; Submit Your Case &rarr;</button>
            </div>
        </div>
    </div>

    <!-- Live Page Spotlight Tour Overlay (strictly top-level sibling outside modal) -->
    <div id="ts-tour-overlay" aria-live="polite">
        <div id="ts-tour-spot"></div>
        <div id="ts-tour-card">
            <div class="tstc-meta">
                <span class="tstc-step" id="tstcStep">STEP 1 OF 6</span>
                <button type="button" class="tstc-x" id="tstcClose" aria-label="End Tour">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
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

    <script id="ts-site-guide-js" data-no-optimize="1" data-no-defer="1" data-cfasync="false">
    (function(){
        var BASE = '<?php echo esc_js($b); ?>';
        var fab = document.getElementById('ts-guide-fab');
        var backdrop = document.getElementById('ts-guide-backdrop');
        var overlay = document.getElementById('ts-tour-overlay');
        var spot = document.getElementById('ts-tour-spot');
        var card = document.getElementById('ts-tour-card');
        var closeBtn = document.getElementById('tsGuideClose');
        var searchIn = document.getElementById('tsGuideSearch');
        var resultsBox = document.getElementById('tsGuideResults');
        var routeBox = document.getElementById('tsRouteBox');
        var tourPrevList = document.getElementById('tsTourPreviewList');
        var startTourBtn = document.getElementById('tsStartTourBtn');

        // Guarantee both overlays are direct children of body so parent CSS can never trap them
        if (backdrop && backdrop.parentNode !== document.body) document.body.appendChild(backdrop);
        if (overlay && overlay.parentNode !== document.body) document.body.appendChild(overlay);

        var ROLES = {
            plant: {
                title: 'Recommended Path for Plant, Facility & Infra Teams',
                steps: [
                    {k:'Step 01 • Explore Scope', t:'4 Integrated Divisions', d:'Review Pumping, WTP/STP Recycling, Power Drives, and Smart Solar Water.', u: BASE + '/pumping/'},
                    {k:'Step 02 • Screen Savings', t:'Regional Energy Audit Tool', d:'Estimate annual kWh & ₹ waste across CESC, WBSEDCL & APDCL tariffs.', u: BASE + '/energy-audits/'},
                    {k:'Step 03 • Verify Proof', t:'Projects Scope Matrix', d:'Filter executed benchmarks by Power, Mining, Oil & Gas, Water, or IT.', u: BASE + '/projects/'}
                ]
            },
            oem: {
                title: 'Recommended Path for Technology Providers & OEMs',
                steps: [
                    {k:'Step 01 • Regional Bench', t:'Track Record & 3 Hubs', d:'Kolkata HQ, Guwahati Branch & Maheshtala Works serving PSUs & Core Industry.', u: BASE + '/about-us/'},
                    {k:'Step 02 • Ecosystem', t:'7 Authorized OEM Portals', d:'See how we represent Grundfos, Ion Exchange, WEG/Marathon & peers.', u: BASE + '/downloads/'},
                    {k:'Step 03 • Connect', t:'Principal Partnership Desk', d:'Connect directly with our regional expansion & engineering leadership.', u: BASE + '/contact-us/'}
                ]
            },
            talent: {
                title: 'Recommended Path for Engineering & Workshop Talent',
                steps: [
                    {k:'Step 01 • How We Work', t:'4 Engineering Squads', d:'Application sizing, ultrasonic audits, Maheshtala Works & field AMC.', u: BASE + '/careers/'},
                    {k:'Step 02 • Real Projects', t:'Executed Benchmarks', d:'See the 650 HP mine stations & 1,200 KLD recycling plants we engineer.', u: BASE + '/projects/'},
                    {k:'Step 03 • Follow Us', t:'Techno Services LinkedIn', d:'Follow live engineering updates, hiring drives, and OEM workshops.', u: 'https://www.linkedin.com/company/techno-services-engineering-systems-pvt-ltd/', ext:true}
                ]
            },
            docs: {
                title: 'Direct Access to Brochures, Official OEM Sites & AMC',
                steps: [
                    {k:'Documentation', t:'Corporate Profile & Brochures', d:'Access company documentation and official OEM principal portals.', u: BASE + '/downloads/'},
                    {k:'3 Operational Hubs', t:'Kolkata, Guwahati & Works', d:'Addresses, maps, direct phones, and 3-lane enquiry routing.', u: BASE + '/contact-us/'},
                    {k:'Diagnostic Desk', t:'Pumping Energy Audits', d:'Non-intrusive ultrasonic flow & 3-phase power diagnostics.', u: BASE + '/energy-audits/'}
                ]
            }
        };

        var DIRECTORY = [
            {t:'Industrial & Building Pumping', d:'Intake, Slurry, Mine De-Watering, HVAC & Boosters', cat:'Division', u: BASE + '/pumping/', kw:'pump centrifugal slurry intake hvac booster fire products'},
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
                resultsBox.innerHTML = '<div style="grid-column:1/-1;padding:18px;text-align:center;color:#64748b;font-size:13px;">No direct page matched "' + q.replace(/</g,'') + '". Switch to <strong>Techno AI</strong> or click <strong>Submit Your Case</strong>.</div>';
                return;
            }
            resultsBox.innerHTML = list.map(function(it){
                return '<a class="tsgm-res" href="' + it.u + '"><div><strong>' + it.t + '</strong><span>' + it.d + '</span></div><em>' + it.cat + '</em></a>';
            }).join('');
        }

        function getLiveTourStops(){
            var candidates = [
                {sel:'#ts-util-bar', title:'3 Operational Hubs & Direct Access Bar', desc:'Direct access to Kolkata HQ, Guwahati Branch, Maheshtala Works, phone lines, Pumping Energy Audits, Corporate Profile, and Careers from any page.'},
                {sel:'#ts-mega-nav', title:'4-Layer Engineering Navigation', desc:'Explore Solutions & Divisions, Authorized OEMs, Projects & Sectors, and Company & Talent cleanly from the top menu.'},
                {sel:'#ts-executive-logo-marquee', title:'7 Authorized OEMs & Core-Sector Clients', desc:'Tap any OEM logo card to inspect our authorized engineering scope, or browse our PSU, Defence, core industry, and hospitality track record.'},
                {sel:'#ts-regional-audit-sim', title:'Eastern & NE India Energy Audit Estimator', desc:'Select your utility tariff (CESC, WBSEDCL, APDCL) and connected motor kW to screen annual kWh savings before an on-site ultrasonic audit.'},
                {sel:'#ts-scope-matrix', title:'Filterable Projects & Scope Matrix', desc:'Filter verified heavy industrial, oil & gas, water recycling, and commercial execution benchmarks by sector.'},
                {sel:'#ts-spotlight-tabs', title:'Efficiency & Sustainability Spotlights', desc:'Switch between Pumping Energy Audit optimization proof and Smart Solar Potable Water solutions right on the homepage.'},
                {sel:'#ts-brand-authority', title:'Diversity, Engineering Squads & Principals', desc:'Explore all 4 divisions interactively, see how our engineering teams operate, or initiate an OEM principal partnership.'},
                {sel:'#ts-footer', title:'Hub Directory & 24×7 AMC Desk', desc:'Full hub addresses for Kolkata HQ, Guwahati, and Maheshtala Works, plus direct engineering enquiry access anytime.'}
            ];
            return candidates.filter(function(c){
                var el = document.querySelector(c.sel);
                return el && el.offsetHeight > 18 && el.offsetWidth > 50;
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
                    var idx = parseInt(btn.dataset.idx, 10) || 0;
                    closeModal();
                    setTimeout(function(){ startTour(idx); }, 40);
                });
            });
        }

        function openModal(defaultPane){
            endTour();
            backdrop.classList.add('open');
            document.body.classList.add('ts-guide-open');
            renderTourPreview();
            if (defaultPane) switchPane(defaultPane);
        }
        function closeModal(){
            backdrop.classList.remove('open');
            document.body.classList.remove('ts-guide-open');
        }
        function switchPane(name){
            backdrop.querySelectorAll('.tsgm-tab').forEach(function(t){ t.classList.toggle('active', t.dataset.pane === name); });
            backdrop.querySelectorAll('.tsgm-pane').forEach(function(p){ p.classList.toggle('active', p.dataset.pane === name); });
            if (name === 'search' && searchIn) setTimeout(function(){ searchIn.focus(); }, 60);
            if (name === 'ai' && aiFeed) setTimeout(function(){ aiFeed.scrollTop = aiFeed.scrollHeight; }, 40);
        }

        /* Live Spotlight Tour Engine */
        var tStops = [], tIdx = 0;
        function positionTour(){
            if (!overlay.classList.contains('active') || !tStops[tIdx]) return;
            var el = document.querySelector(tStops[tIdx].sel);
            if (!el) return;
            var r = el.getBoundingClientRect();
            var pad = 6;
            var top = Math.max(6, Math.min(window.innerHeight - 40, r.top - pad));
            var left = Math.max(6, r.left - pad);
            var width = Math.min(window.innerWidth - 12, r.width + pad * 2);
            var height = Math.min(window.innerHeight * 0.48, r.height + pad * 2);

            spot.style.top = top + 'px';
            spot.style.left = left + 'px';
            spot.style.width = width + 'px';
            spot.style.height = height + 'px';

            var isMob = window.innerWidth <= 680;
            var ch = card.offsetHeight || 210;
            if (isMob) {
                // On phones, anchor cleanly opposite the highlighted element so neither overlaps
                var spotMid = top + height / 2;
                if (spotMid < window.innerHeight * 0.48) {
                    card.style.top = Math.max(12, window.innerHeight - ch - 20) + 'px';
                } else {
                    card.style.top = '16px';
                }
                card.style.left = '12px';
            } else {
                var cw = card.offsetWidth || 368;
                var cardLeft = Math.min(Math.max(14, left + (width - cw) / 2), window.innerWidth - cw - 14);
                var cardTop = (top + height + ch + 22 < window.innerHeight) ? (top + height + 14) : Math.max(14, top - ch - 14);
                if (top + height + ch + 22 >= window.innerHeight && top - ch - 14 < 14) {
                    cardTop = Math.max(14, window.innerHeight - ch - 18);
                }
                card.style.left = cardLeft + 'px';
                card.style.top = cardTop + 'px';
            }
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

            positionTour();
            setTimeout(positionTour, 180);
            setTimeout(positionTour, 480);
        }

        function startTour(idx){
            tStops = getLiveTourStops();
            if (!tStops.length) return;
            overlay.classList.add('active');
            document.body.classList.add('ts-tour-active');
            showTourStep(idx || 0);
        }
        function endTour(){
            overlay.classList.remove('active');
            document.body.classList.remove('ts-tour-active');
        }

        /* Wire Navigation & Modal Events */
        fab.addEventListener('click', function(){ openModal('ai'); });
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
        startTourBtn.addEventListener('click', function(){
            closeModal();
            setTimeout(function(){ startTour(0); }, 40);
        });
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

        /* Techno AI Workspace (Markdown + KPI Cards + Live Actions + Persistence) */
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
                actions.forEach(function(a){
                    if (a.type === 'audit_card' && a.card) {
                        var c = a.card;
                        var kpi = document.createElement('div');
                        kpi.className = 'tsai-kpi-card';
                        kpi.innerHTML =
                            '<div style="font-size:10.5px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#93c5fd;">Techno AI Savings Estimate &bull; ' + c.kw + ' kW (' + c.utility + ')</div>' +
                            '<div class="tsai-kpi-grid">' +
                                '<div class="tsai-kpi-cell"><small>Est. Annual Savings</small><strong>' + c.inr_range + '</strong></div>' +
                                '<div class="tsai-kpi-cell"><small>Energy Saved</small><strong style="color:#38bdf8;">' + c.kwh_range + '</strong></div>' +
                            '</div>' +
                            '<div style="margin-top:8px;display:flex;justify-content:space-between;align-items:center;font-size:11.2px;color:#dbeafe;">' +
                                '<span>Payback: <strong>' + c.payback + '</strong></span>' +
                                '<a href="' + c.url + '" style="color:#fff;font-weight:800;text-decoration:underline;">Open Simulator &rarr;</a>' +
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
                            cBtn.textContent = 'Stay';
                            cBtn.style.cssText = 'background:#fff;border:1px solid #10b981;color:#065f46;border-radius:6px;padding:3px 8px;font-size:11px;font-weight:800;cursor:pointer;';
                            cBtn.onclick = function(){ clearTimeout(tid); toast.innerHTML = '<span>Cancelled — tap button above anytime.</span>'; };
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
                            setTimeout(function(){ closeModal(); setTimeout(function(){ startTour(0); }, 60); }, 400);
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
                appendMsg('model', 'Welcome! I am **Techno AI**. I can **open any page** for you, **launch the live tour**, calculate **CESC / WBSEDCL / APDCL pumping savings**, or connect you with our engineering desk.', [], true);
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
                var ans = d.reply || d.error || 'Please tap Submit Your Case below to reach our engineers.';
                var acts = Array.isArray(d.actions) ? d.actions : [];
                aiHist.push({role:'model', text:ans, actions:acts});
                try { sessionStorage.setItem(aiStoreKey, JSON.stringify(aiHist.slice(-12))); } catch(e){}
                appendMsg('model', ans, acts, false);
            } catch (err) {
                wait.innerHTML = 'Techno AI is temporarily offline — tap <strong>Submit Your Case</strong> below.';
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

        /* Auto-Prompted Guided Tour (Device-Persistent Opt-Out via localStorage) */
        var tourPrompt = document.getElementById('ts-tour-prompt');
        if (tourPrompt && tourPrompt.parentNode !== document.body) document.body.appendChild(tourPrompt);
        var PROMPT_NEVER_KEY = 'ts_tour_prompt_never_v2';
        var PROMPT_TOURED_KEY = 'ts_tour_started_session_v2';
        var promptTimer = null;

        function applyPromptPosition(){
            if (!tourPrompt) return;
            var isMob = window.innerWidth <= 680;
            tourPrompt.style.setProperty('position', 'fixed', 'important');
            tourPrompt.style.setProperty('top', 'auto', 'important');
            tourPrompt.style.setProperty('z-index', '999985', 'important');
            if (isMob) {
                tourPrompt.style.setProperty('left', '12px', 'important');
                tourPrompt.style.setProperty('right', '12px', 'important');
                tourPrompt.style.setProperty('width', 'auto', 'important');
                tourPrompt.style.setProperty('bottom', 'calc(72px + env(safe-area-inset-bottom, 0px))', 'important');
            } else {
                tourPrompt.style.setProperty('left', '18px', 'important');
                tourPrompt.style.setProperty('right', 'auto', 'important');
                tourPrompt.style.setProperty('width', '332px', 'important');
                tourPrompt.style.setProperty('bottom', 'calc(76px + env(safe-area-inset-bottom, 0px))', 'important');
            }
        }
        window.addEventListener('resize', function(){ if (tourPrompt && tourPrompt.classList.contains('show')) applyPromptPosition(); });

        function showTourPrompt(){
            if (!tourPrompt) return;
            applyPromptPosition();
            tourPrompt.classList.add('show');
            tourPrompt.style.setProperty('display', 'block', 'important');
            tourPrompt.style.setProperty('opacity', '1', 'important');
            tourPrompt.style.setProperty('visibility', 'visible', 'important');
            tourPrompt.style.setProperty('pointer-events', 'auto', 'important');
            tourPrompt.style.setProperty('transform', 'translateY(0) scale(1)', 'important');
        }

        function hideTourPrompt(markToured){
            if (promptTimer) { clearTimeout(promptTimer); promptTimer = null; }
            if (tourPrompt) {
                tourPrompt.classList.remove('show');
                tourPrompt.style.setProperty('opacity', '0', 'important');
                tourPrompt.style.setProperty('visibility', 'hidden', 'important');
                tourPrompt.style.setProperty('pointer-events', 'none', 'important');
                tourPrompt.style.setProperty('transform', 'translateY(14px) scale(.97)', 'important');
            }
            if (markToured) {
                try { sessionStorage.setItem(PROMPT_TOURED_KEY, '1'); } catch(e){}
            }
        }

        if (fab) fab.addEventListener('click', function(){ hideTourPrompt(false); });

        var pStart = document.getElementById('tsPromptStart');
        var pNever = document.getElementById('tsPromptNever');
        var pClose = document.getElementById('tsPromptClose');

        if (pStart) {
            pStart.addEventListener('click', function(){
                hideTourPrompt(true);
                setTimeout(function(){ startTour(0); }, 80);
            });
        }
        if (pNever) {
            pNever.addEventListener('click', function(){
                try { localStorage.setItem(PROMPT_NEVER_KEY, '1'); } catch(e){}
                hideTourPrompt(false);
            });
        }
        if (pClose) {
            pClose.addEventListener('click', function(){
                hideTourPrompt(false);
            });
        }

        (function scheduleTourPrompt(){
            if (!tourPrompt) return;
            var optedOut = false, touredThisTab = false;
            try {
                optedOut = (localStorage.getItem(PROMPT_NEVER_KEY) === '1');
                touredThisTab = (sessionStorage.getItem(PROMPT_TOURED_KEY) === '1');
            } catch(e){}
            if (optedOut || touredThisTab) return;

            var waited = 0;
            function tryShow(){
                if (backdrop && backdrop.classList.contains('open')) return;
                if (overlay && overlay.classList.contains('active')) return;
                var intro = document.getElementById('tsIntroOverlay') || document.querySelector('#ts-intro, #ts-preloader');
                var introVisible = false;
                if (intro) {
                    var cs = window.getComputedStyle(intro);
                    introVisible = (cs.display !== 'none' && cs.visibility !== 'hidden' && parseFloat(cs.opacity || '1') > 0.15);
                }
                if (introVisible && waited < 6000) {
                    waited += 150;
                    promptTimer = setTimeout(tryShow, 150);
                    return;
                }
                showTourPrompt();
            }
            promptTimer = setTimeout(tryShow, 400);
        })();
    })();
    </script>
    <?php
}, 115);

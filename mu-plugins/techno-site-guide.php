<?php
/**
 * Plugin Name: Techno Services — Detailed Techno AI Whole-Website Guide
 * Description: Executive dual-mode guidance system combining granular section-by-section page walkthroughs, descriptive role pathfinding, passive Techno AI 6-stop whole-website Follow-Me tours, Command-K Search, and Context-Aware Techno AI.
 */
if (!defined('ABSPATH')) exit;

add_filter('litespeed_optimize_js_excludes', function ($list) {
    $list[] = 'ts-site-guide-js';
    $list[] = 'ts_tour_prompt_never_v2';
    $list[] = 'ts_cross_tour_v2';
    return $list;
});
add_filter('litespeed_optimize_css_excludes', function ($list) {
    $list[] = 'ts-tour-prompt-css';
    $list[] = 'ts-site-guide-css';
    return $list;
});

add_action('wp_head', function () {
    if (is_admin()) return; ?>
    <style id="ts-site-guide-css" data-no-optimize="1" data-cfasync="false">
        /* Strict Astra CSS Immunity */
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

        body.ts-guide-open{overflow:hidden!important}
        body.ts-guide-open #ts-guide-fab,body.ts-tour-active #ts-guide-fab,body.ts-guide-open #ts-tour-prompt,body.ts-tour-active #ts-tour-prompt{
            opacity:0!important;pointer-events:none!important;transform:translateY(10px)!important;
        }

        /* 1. Bottom-Left Techno AI | Guide Pill */
        #ts-guide-fab{
            position:fixed!important;left:18px!important;bottom:calc(18px + env(safe-area-inset-bottom, 0px))!important;
            z-index:999980!important;height:44px!important;
            display:inline-flex!important;align-items:center!important;gap:9px!important;
            background:linear-gradient(135deg,rgba(9,20,40,.95),rgba(18,43,84,.95))!important;
            backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);
            color:#ffffff!important;border:1px solid rgba(96,165,250,.48)!important;border-radius:999px!important;
            padding:0 15px 0 10px!important;cursor:pointer!important;
            box-shadow:0 12px 28px rgba(7,14,28,.36),0 0 0 1px rgba(255,255,255,.08) inset!important;
            transition:transform .2s cubic-bezier(.16,1,.3,1),box-shadow .2s ease,opacity .2s ease!important;
        }
        #ts-guide-fab:hover{transform:translateY(-2px)!important;box-shadow:0 16px 34px rgba(46, 87, 117,.45)!important}
        .tsgf-pulse{
            width:26px!important;height:26px!important;border-radius:50%!important;
            background:linear-gradient(135deg,#7EA4BC,#2E5775)!important;
            display:inline-flex!important;align-items:center!important;justify-content:center!important;
            color:#fff!important;flex-shrink:0!important;position:relative!important;
        }
        .tsgf-pulse::after{content:'';position:absolute;inset:-3px;border-radius:50%;border:1.5px solid rgba(198, 144, 77,.58);animation:tsgfRing 2.6s ease-out infinite}
        @keyframes tsgfRing{0%{transform:scale(.9);opacity:.85}100%{transform:scale(1.45);opacity:0}}
        .tsgf-live{position:absolute!important;right:-1px!important;bottom:-1px!important;width:8px!important;height:8px!important;border-radius:50%!important;background:#5E9A84!important;border:1.5px solid #091428!important;box-shadow:0 0 8px rgba(94, 154, 132,.9)!important}
        .tsgf-lbl{font-size:13px!important;font-weight:800!important;white-space:nowrap!important;color:#fff!important}
        .tsgf-div{width:1px!important;height:13px!important;background:rgba(148,163,184,.34)!important;flex-shrink:0!important}
        .tsgf-sub{font-size:12px!important;font-weight:600!important;color:#93c5fd!important;white-space:nowrap!important}
        .tsgf-kbd{font-size:10px!important;font-weight:700!important;color:#93c5fd!important;background:rgba(255,255,255,.1)!important;border:1px solid rgba(148,163,184,.28)!important;padding:3px 6px!important;border-radius:6px!important;line-height:1!important}

        /* 2. Executive Command Modal */
        #ts-guide-backdrop{
            position:fixed!important;inset:0!important;z-index:999990!important;
            background:rgba(6,12,24,.74)!important;backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
            display:none!important;align-items:center!important;justify-content:center!important;padding:20px!important;
        }
        #ts-guide-backdrop.open{display:flex!important}
        .tsgm-shell{
            width:100%!important;max-width:880px!important;max-height:89vh!important;
            background:#ffffff!important;border:1px solid rgba(148,163,184,.24)!important;border-radius:24px!important;
            box-shadow:0 36px 80px -12px rgba(4,9,20,.56)!important;overflow:hidden!important;
            display:flex!important;flex-direction:column!important;animation:tsgmPop .22s cubic-bezier(.16,1,.3,1);
        }
        @keyframes tsgmPop{from{opacity:0;transform:translateY(14px) scale(.985)}to{opacity:1;transform:translateY(0) scale(1)}}
        .tsgm-grab{display:none!important;width:40px;height:4px;border-radius:999px;background:rgba(255,255,255,.28);margin:0 auto 10px!important}
        .tsgm-head{
            background:radial-gradient(circle at 85% 15%,rgba(198, 144, 77,.22),transparent 45%),linear-gradient(145deg,#071022 0%,#0f274c 58%,#1a4482 100%)!important;
            padding:20px 24px 16px!important;color:#fff!important;flex-shrink:0!important;
        }
        .tsgm-htop{display:flex!important;align-items:flex-start!important;justify-content:space-between!important;gap:14px!important;margin-bottom:14px!important}
        .tsgm-kicker{display:inline-flex!important;align-items:center!important;gap:6px!important;font-size:10px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.14em!important;color:#C9A472!important;margin-bottom:4px!important}
        .tsgm-title{margin:0!important;font-size:19.5px!important;font-weight:800!important;color:#fff!important;line-height:1.2!important}
        .tsgm-sub{margin:4px 0 0!important;font-size:12.5px!important;color:#D2C9BC!important;line-height:1.45!important}
        .tsgm-close{
            width:34px!important;height:34px!important;padding:0!important;border-radius:999px!important;
            background:rgba(255,255,255,.1)!important;border:1px solid rgba(255,255,255,.18)!important;color:#fff!important;
            cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;flex-shrink:0!important;
        }
        .tsgm-close:hover{background:rgba(255,255,255,.22)!important}

        .tsgm-tabs{
            display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:4px!important;
            background:rgba(5,12,26,.46)!important;border:1px solid rgba(148,163,184,.18)!important;
            padding:4px!important;border-radius:13px!important;
        }
        .tsgm-tab{
            background:transparent!important;border:none!important;color:#D2C9BC!important;
            padding:9px 8px!important;border-radius:9px!important;font-size:12.4px!important;font-weight:700!important;
            cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:6px!important;
            white-space:nowrap!important;transition:all .16s ease!important;
        }
        .tsgm-tab:hover{color:#ffffff!important;background:rgba(255,255,255,.07)!important}
        .tsgm-tab.active{background:#ffffff!important;color:#0b1c39!important;box-shadow:0 4px 12px rgba(7,14,28,.22)!important}
        .tsgm-tab-ai.active{background:linear-gradient(135deg,#F4EFE6,#ffffff)!important;color:#153b73!important}

        .tsgm-body{padding:18px 24px!important;overflow-y:auto!important;flex:1 1 auto!important;background:#FAF8F4!important;-webkit-overflow-scrolling:touch}
        .tsgm-pane{display:none!important}
        .tsgm-pane.active{display:block!important}

        /* Pane 1: AI Personalized Briefing + Rich 2x2 Descriptive Role Cards */
        .tsgm-ai-hero{
            background:linear-gradient(135deg,#0b1c39 0%,#153b73 60%,#1e40af 100%)!important;
            color:#ffffff!important;border-radius:16px!important;padding:16px 18px!important;margin-bottom:14px!important;
            box-shadow:0 10px 24px rgba(36, 52, 66,.16)!important;
        }
        .tsgm-ai-hero-top{display:flex!important;flex-wrap:wrap!important;align-items:flex-start!important;justify-content:space-between!important;gap:12px!important}
        .tsgm-ai-badge{
            display:inline-flex!important;align-items:center!important;gap:5px!important;
            font-size:10px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.12em!important;
            background:rgba(198, 144, 77,.18)!important;border:1px solid rgba(125,211,252,.35)!important;color:#C9A472!important;
            padding:3px 9px!important;border-radius:999px!important;margin-bottom:6px!important;
        }
        .tsgm-ai-hero h4{margin:0 0 4px!important;font-size:15.5px!important;font-weight:800!important;color:#fff!important}
        .tsgm-ai-hero p{margin:0!important;font-size:12.2px!important;color:#D2C9BC!important;max-width:520px!important;line-height:1.45!important}
        .tsgm-hero-chips{display:flex!important;flex-wrap:wrap!important;gap:5px!important;margin-top:10px!important}
        .tsgm-hero-chips span{background:rgba(255,255,255,.1)!important;border:1px solid rgba(147,197,253,.24)!important;color:#F4EFE6!important;padding:3px 8px!important;border-radius:999px!important;font-size:10.6px!important;font-weight:700!important}
        .tsgm-hero-btns{display:flex!important;flex-wrap:wrap!important;gap:8px!important;margin-top:12px!important}

        .tsgm-primary-btn{
            background:#ffffff!important;color:#0b1c39!important;border:none!important;
            border-radius:10px!important;padding:10px 15px!important;font-size:12.4px!important;font-weight:800!important;
            cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:6px!important;white-space:nowrap!important;
        }
        .tsgm-primary-btn:hover{background:#F4EFE6!important}
        .tsgm-primary-btn.ghost{background:rgba(255,255,255,.12)!important;color:#ffffff!important;border:1px solid rgba(148,163,184,.35)!important}
        .tsgm-primary-btn.ghost:hover{background:rgba(255,255,255,.2)!important}
        .tsgm-primary-btn.cobalt{background:linear-gradient(135deg,#2E5775,#153b73)!important;color:#fff!important}

        .tsgm-sec-lbl{font-size:11px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.1em!important;color:#515355!important;margin:0 0 8px!important}
        .tsgm-roles{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:9px!important;margin-bottom:14px!important}
        .tsgm-role{
            text-align:left!important;background:#ffffff!important;border:1.5px solid #E5DFD5!important;border-radius:14px!important;
            padding:12px 13px!important;cursor:pointer!important;transition:all .16s ease!important;
            display:flex!important;gap:11px!important;align-items:flex-start!important;width:100%!important;
        }
        .tsgm-role:hover{border-color:#93c5fd!important;background:#f8fbff!important}
        .tsgm-role.active{border-color:#2E5775!important;background:#eff6ff!important;box-shadow:0 6px 16px rgba(46, 87, 117,.11)!important}
        .tsgm-rico{
            width:36px!important;height:36px!important;padding:0!important;border-radius:10px!important;
            background:#dbeafe!important;color:#2E5775!important;display:flex!important;align-items:center!important;justify-content:center!important;flex-shrink:0!important;
        }
        .tsgm-rico.teal{background:#ccfbf1!important;color:#356B65!important}
        .tsgm-rico.amber{background:#fef3c7!important;color:#b45309!important}
        .tsgm-rico.purple{background:#f3e8ff!important;color:#7e22ce!important}
        .tsgm-rtxt{min-width:0!important}
        .tsgm-role strong{display:block!important;font-size:13.2px!important;font-weight:800!important;color:#1E262D!important;line-height:1.25!important}
        .tsgm-role span{display:block!important;font-size:11.5px!important;color:#515355!important;line-height:1.38!important;margin-top:2px!important}

        .tsgm-route-box{
            background:#ffffff!important;border:1px solid #D2C9BC!important;border-top:3px solid #2E5775!important;
            border-radius:16px!important;padding:15px 17px!important;
        }
        .tsgm-route-hd{display:flex!important;justify-content:space-between!important;align-items:center!important;gap:8px!important;margin-bottom:11px!important}
        .tsgm-route-hd h4{margin:0!important;font-size:13.5px!important;font-weight:800!important;color:#243442!important}
        .tsgm-steps{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:10px!important}
        .tsgm-step{
            display:flex!important;flex-direction:column!important;justify-content:space-between!important;gap:6px!important;
            background:#FAF8F4!important;border:1px solid #E5DFD5!important;border-radius:12px!important;padding:12px 13px!important;
            text-decoration:none!important;transition:all .16s ease!important;
        }
        .tsgm-step:hover{border-color:#2E5775!important;background:#eff6ff!important;transform:translateY(-1px)}
        .tsgm-step small{display:block!important;font-size:9.8px!important;font-weight:800!important;text-transform:uppercase!important;color:#2E5775!important;letter-spacing:.08em!important;margin-bottom:3px!important}
        .tsgm-step strong{display:block!important;font-size:12.6px!important;font-weight:800!important;color:#1E262D!important;line-height:1.25!important}
        .tsgm-step span{display:block!important;font-size:11.3px!important;color:#515355!important;line-height:1.38!important}

        /* Pane 2: Dual-Mode Interactive Tour Launcher */
        .tsgm-mode-bar{
            display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:6px!important;
            background:#E5DFD5!important;padding:4px!important;border-radius:12px!important;margin-bottom:12px!important;
        }
        .tsgm-mode-btn{
            background:transparent!important;border:none!important;border-radius:9px!important;padding:9px 10px!important;
            font-size:12.2px!important;font-weight:800!important;color:#3A3F44!important;cursor:pointer!important;transition:all .15s!important;
        }
        .tsgm-mode-btn.active{background:#ffffff!important;color:#243442!important;box-shadow:0 2px 8px rgba(30, 38, 45,.08)!important}

        .tsgm-tour-hero{
            background:linear-gradient(135deg,#0b1c39,#1a4482)!important;color:#fff!important;
            border-radius:16px!important;padding:16px 18px!important;
            display:flex!important;flex-wrap:wrap!important;align-items:center!important;justify-content:space-between!important;gap:12px!important;margin-bottom:13px!important;
        }
        .tsgm-tour-hero h4{margin:0 0 4px!important;font-size:15px!important;font-weight:800!important;color:#fff!important}
        .tsgm-tour-hero p{margin:0!important;font-size:12.2px!important;color:#D2C9BC!important;max-width:470px!important;line-height:1.45!important}

        .tsgm-stop-list{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:9px!important}
        .tsgm-stop-chip{
            background:#ffffff!important;border:1px solid #E5DFD5!important;border-radius:13px!important;padding:12px 13px!important;
            display:flex!important;align-items:flex-start!important;gap:10px!important;cursor:pointer!important;text-align:left!important;width:100%!important;transition:all .15s!important;
        }
        .tsgm-stop-chip:hover{border-color:#2E5775!important;background:#eff6ff!important;transform:translateY(-1px)}
        .tsgm-stop-num{
            width:26px!important;height:26px!important;border-radius:8px!important;background:#dbeafe!important;color:#264D66!important;
            font-size:11.5px!important;font-weight:800!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;flex-shrink:0!important;margin-top:1px!important;
        }
        .tsgm-stop-chip em{display:inline-block!important;font-style:normal!important;font-size:9.6px!important;font-weight:800!important;text-transform:uppercase!important;color:#2E5775!important;letter-spacing:.07em!important;margin-bottom:2px!important}
        .tsgm-stop-chip strong{display:block!important;font-size:12.6px!important;font-weight:800!important;color:#1E262D!important;line-height:1.25!important}
        .tsgm-stop-chip span{display:block!important;font-size:11.2px!important;color:#515355!important;margin-top:3px!important;line-height:1.38!important}

        /* Pane 3: Command-K Search */
        .tsgm-search-wrap{position:relative!important;margin-bottom:12px!important}
        .tsgm-search{
            width:100%!important;padding:12px 14px 12px 40px!important;border-radius:12px!important;
            border:1.5px solid #D2C9BC!important;background:#ffffff!important;font-size:13.5px!important;
            font-weight:600!important;color:#1E262D!important;outline:none!important;
        }
        .tsgm-search:focus{border-color:#2E5775!important;box-shadow:0 0 0 3px rgba(46, 87, 117,.12)!important}
        .tsgm-search-ico{position:absolute!important;left:13px!important;top:50%!important;transform:translateY(-50%)!important;color:#69665F!important;pointer-events:none!important}
        .tsgm-results{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:8px!important;max-height:320px!important;overflow-y:auto!important}
        .tsgm-res{display:flex!important;align-items:center!important;justify-content:space-between!important;gap:10px!important;background:#ffffff!important;border:1px solid #E5DFD5!important;border-radius:11px!important;padding:10px 12px!important;text-decoration:none!important}
        .tsgm-res:hover{border-color:#2E5775!important;background:#eff6ff!important}
        .tsgm-res strong{display:block!important;font-size:12.8px!important;font-weight:800!important;color:#1E262D!important}
        .tsgm-res span{display:block!important;font-size:11.3px!important;color:#69665F!important;margin-top:2px!important}
        .tsgm-res em{font-style:normal!important;font-size:9.5px!important;font-weight:800!important;text-transform:uppercase!important;padding:3px 7px!important;border-radius:6px!important;background:#F3EFE8!important;color:#3A3F44!important;white-space:nowrap!important}

        /* Pane 4: Context-Aware Techno AI Workspace */
        .tsai-shell{background:#ffffff!important;border:1px solid #D2C9BC!important;border-radius:16px!important;overflow:hidden!important;box-shadow:0 8px 24px rgba(30, 38, 45,.06)!important;display:flex!important;flex-direction:column!important}
        .tsai-bar{background:linear-gradient(135deg,#0b172a,#173f78)!important;padding:11px 14px!important;display:flex!important;align-items:center!important;justify-content:space-between!important;gap:10px!important;color:#fff!important}
        .tsai-brand{display:flex!important;align-items:center!important;gap:9px!important}
        .tsai-av{width:28px!important;height:28px!important;border-radius:9px!important;background:linear-gradient(135deg,#7EA4BC,#2E5775)!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;font-weight:800!important;font-size:13px!important;color:#fff!important;flex-shrink:0!important}
        .tsai-brand strong{display:block!important;font-size:13.4px!important;font-weight:800!important;line-height:1.15!important;color:#fff!important}
        .tsai-brand span{display:inline-flex!important;align-items:center!important;gap:5px!important;font-size:10.6px!important;color:#93c5fd!important}
        .tsai-dot{width:6px;height:6px;border-radius:50%;background:#5E9A84;box-shadow:0 0 6px #5E9A84;display:inline-block}
        .tsai-bar-acts{display:flex!important;align-items:center!important;gap:6px!important}
        .tsai-clr{background:rgba(255,255,255,.12)!important;border:1px solid rgba(255,255,255,.22)!important;color:#E5DFD5!important;padding:5px 10px!important;border-radius:8px!important;font-size:11px!important;font-weight:700!important;cursor:pointer!important}
        .tsai-clr:hover{background:rgba(255,255,255,.22)!important}

        .tsai-feed{height:290px!important;overflow-y:auto!important;padding:14px!important;background:#FAF8F4!important;display:flex!important;flex-direction:column!important;gap:10px!important}
        .tsai-msg{max-width:88%!important;padding:10px 13px!important;border-radius:14px!important;font-size:13px!important;line-height:1.52!important;word-break:break-word!important}
        .tsai-msg.user{align-self:flex-end!important;background:linear-gradient(135deg,#2E5775,#153b73)!important;color:#ffffff!important;border-bottom-right-radius:4px!important}
        .tsai-msg.bot{align-self:flex-start!important;background:#ffffff!important;color:#1E262D!important;border:1px solid #E5DFD5!important;border-bottom-left-radius:4px!important;box-shadow:0 2px 8px rgba(30, 38, 45,.04)!important}
        .tsai-msg.bot strong{color:#243442!important;font-weight:800!important}
        .tsai-msg.bot ul,.tsai-msg.bot ol{margin:5px 0 5px 18px!important;padding:0!important}
        .tsai-msg.bot li{margin-bottom:3px!important}
        .tsai-msg.bot a.tsai-ilink{color:#2E5775!important;font-weight:700!important;text-decoration:underline!important}

        .tsai-act-row{display:flex!important;flex-wrap:wrap!important;gap:7px!important;margin-top:8px!important}
        .tsai-act-btn{display:inline-flex!important;align-items:center!important;gap:6px!important;background:#eff6ff!important;border:1px solid #93c5fd!important;color:#264D66!important;padding:7px 11px!important;border-radius:9px!important;font-size:11.8px!important;font-weight:800!important;text-decoration:none!important;cursor:pointer!important}
        .tsai-act-btn:hover{background:#2E5775!important;color:#ffffff!important;border-color:#2E5775!important}
        .tsai-kpi-card{margin-top:8px!important;background:linear-gradient(135deg,#243442,#1e40af)!important;color:#fff!important;border-radius:12px!important;padding:11px 13px!important}
        .tsai-kpi-grid{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:7px!important;margin-top:7px!important}
        .tsai-kpi-cell{background:rgba(255,255,255,.1)!important;border-radius:8px!important;padding:7px 9px!important}
        .tsai-kpi-cell small{display:block!important;font-size:9.8px!important;text-transform:uppercase!important;color:#93c5fd!important;font-weight:700!important}
        .tsai-kpi-cell strong{display:block!important;font-size:13px!important;color:#5E9A84!important;font-weight:800!important;margin-top:2px!important}
        .tsai-nav-toast{margin-top:8px!important;background:#F2F6F3!important;border:1px solid #6ee7b7!important;color:#065f46!important;border-radius:10px!important;padding:7px 11px!important;font-size:11.8px!important;font-weight:700!important;display:flex!important;align-items:center!important;justify-content:space-between!important;gap:8px!important}

        .tsai-chips{display:flex!important;gap:6px!important;padding:8px 12px!important;background:#ffffff!important;border-top:1px solid #E5DFD5!important;overflow-x:auto!important;scrollbar-width:none}
        .tsai-chips::-webkit-scrollbar{display:none}
        .tsai-chip{background:#F3EFE8!important;border:1px solid #D2C9BC!important;color:#2A333B!important;padding:5px 10px!important;border-radius:999px!important;font-size:11.2px!important;font-weight:700!important;cursor:pointer!important;white-space:nowrap!important;flex-shrink:0!important}
        .tsai-chip:hover{background:#eff6ff!important;border-color:#2E5775!important;color:#2E5775!important}
        .tsai-form{display:flex!important;gap:7px!important;padding:9px 12px 11px!important;background:#ffffff!important;border-top:1px solid #F3EFE8!important;margin:0!important}
        .tsai-typing{display:inline-flex;gap:4px;align-items:center;padding:4px 2px}
        .tsai-typing i{width:6px;height:6px;border-radius:50%;background:#2E5775;display:block;animation:tsaiBounce 1.1s infinite ease-in-out}
        .tsai-typing i:nth-child(2){animation-delay:.18s}
        .tsai-typing i:nth-child(3){animation-delay:.36s}
        @keyframes tsaiBounce{0%,80%,100%{transform:scale(.6);opacity:.4}40%{transform:scale(1);opacity:1}}

        .tsgm-foot{
            background:#ffffff!important;border-top:1px solid #E5DFD5!important;padding:12px 24px!important;
            display:flex!important;flex-wrap:wrap!important;align-items:center!important;justify-content:space-between!important;gap:8px!important;
            font-size:11.8px!important;color:#69665F!important;flex-shrink:0!important;
        }
        .tsgm-foot-cta{background:none!important;border:none!important;color:#2E5775!important;font-size:12.2px!important;font-weight:800!important;cursor:pointer!important;padding:0!important}
        .tsgm-foot-cta:hover{text-decoration:underline!important}

        /* 3. Detailed Executive Spotlight Tour Overlay */
        #ts-tour-overlay{position:fixed!important;inset:0!important;z-index:999995!important;display:none!important;pointer-events:none!important}
        #ts-tour-overlay.active{display:block!important}
        #ts-tour-spot{
            position:fixed!important;border-radius:14px!important;border:2.5px solid #7EA4BC!important;
            box-shadow:0 0 0 9999px rgba(6,12,24,.76),0 0 32px rgba(198, 144, 77,.52)!important;
            transition:top .32s cubic-bezier(.16,1,.3,1),left .32s cubic-bezier(.16,1,.3,1),width .32s cubic-bezier(.16,1,.3,1),height .32s cubic-bezier(.16,1,.3,1)!important;
            pointer-events:none!important;
        }
        #ts-tour-card{
            position:fixed!important;width:436px!important;max-width:calc(100vw - 24px)!important;max-height:74dvh!important;overflow-y:auto!important;
            background:#ffffff!important;border:1px solid rgba(148,163,184,.36)!important;border-top:4px solid #2E5775!important;
            border-radius:18px!important;padding:16px 18px!important;box-shadow:0 28px 64px rgba(4,9,20,.54)!important;
            pointer-events:auto!important;transition:top .28s ease,left .28s ease!important;
        }
        .tstc-meta{display:flex!important;justify-content:space-between!important;align-items:center!important;gap:8px!important;margin-bottom:8px!important}
        .tstc-meta-l{display:flex!important;align-items:center!important;gap:6px!important;flex-wrap:wrap!important}
        .tstc-step{font-size:10px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.1em!important;color:#2E5775!important;background:#eff6ff!important;padding:4px 9px!important;border-radius:999px!important}
        .tstc-mode-sw{
            font-size:10.2px!important;font-weight:800!important;color:#243442!important;background:#F3EFE8!important;border:1px solid #D2C9BC!important;
            padding:4px 8px!important;border-radius:999px!important;cursor:pointer!important;
        }
        .tstc-mode-sw:hover{background:#E5DFD5!important}
        .tstc-x{width:28px!important;height:28px!important;padding:0!important;border-radius:999px!important;background:#F3EFE8!important;border:none!important;color:#515355!important;cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;flex-shrink:0!important}
        .tstc-route{display:flex!important;gap:5px!important;margin-bottom:10px!important;overflow-x:auto!important;scrollbar-width:none;padding-bottom:2px!important}
        .tstc-route::-webkit-scrollbar{display:none}
        .tstc-pill{
            background:#F3EFE8!important;border:1px solid #E5DFD5!important;color:#515355!important;
            padding:4px 9px!important;border-radius:999px!important;font-size:10.6px!important;font-weight:700!important;cursor:pointer!important;white-space:nowrap!important;flex-shrink:0!important;
        }
        .tstc-pill.active{background:#2E5775!important;border-color:#2E5775!important;color:#ffffff!important}
        .tstc-pill.done{background:#dcfce7!important;border-color:#86efac!important;color:#166534!important}
        .tstc-kicker{font-size:10px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.11em!important;color:#31607D!important;margin-bottom:3px!important}
        .tstc-h{margin:0 0 6px!important;font-size:16px!important;font-weight:800!important;color:#1E262D!important;line-height:1.25!important}
        .tstc-p{margin:0 0 10px!important;font-size:12.6px!important;color:#3A3F44!important;line-height:1.5!important}
        .tstc-bullets{list-style:none!important;margin:0 0 10px!important;padding:9px 11px!important;background:#FAF8F4!important;border:1px solid #E5DFD5!important;border-radius:11px!important;display:flex!important;flex-direction:column!important;gap:5px!important}
        .tstc-bullets li{position:relative!important;padding-left:15px!important;font-size:11.8px!important;color:#1E262D!important;line-height:1.4!important;font-weight:600!important;margin:0!important}
        .tstc-bullets li::before{content:'';position:absolute;left:0;top:5px;width:6px;height:6px;border-radius:50%;background:#2E5775}
        .tstc-why{background:#eff6ff!important;border-left:3px solid #2E5775!important;padding:7px 10px!important;border-radius:6px!important;font-size:11.5px!important;color:#243442!important;margin-bottom:11px!important;line-height:1.4!important}
        .tstc-prog{height:4px;background:#E5DFD5;border-radius:999px;overflow:hidden;margin-bottom:12px}
        .tstc-prog-fill{height:100%;background:linear-gradient(90deg,#2E5775,#7EA4BC);transition:width .25s ease}
        .tstc-nav{display:flex!important;justify-content:space-between!important;align-items:center!important;gap:6px!important}
        .tstc-btn{padding:8px 12px!important;border-radius:9px!important;font-size:12px!important;font-weight:800!important;cursor:pointer!important;border:1px solid #D2C9BC!important;background:#FAF8F4!important;color:#3A3F44!important;white-space:nowrap!important}
        .tstc-btn.ai{background:#eff6ff!important;border-color:#93c5fd!important;color:#264D66!important}
        .tstc-btn.pri{background:linear-gradient(135deg,#2E5775,#153b73)!important;border-color:#2E5775!important;color:#ffffff!important}
        .tstc-btn:disabled{opacity:.4!important;cursor:not-allowed!important}

        @media(max-width:680px){
            #ts-guide-fab{left:12px!important;bottom:calc(16px + env(safe-area-inset-bottom, 0px))!important;height:42px!important;padding:0 12px 0 8px!important;gap:7px!important}
            .tsgf-pulse{width:24px!important;height:24px!important}
            .tsgf-lbl{font-size:12.2px!important}
            .tsgf-sub{font-size:11.2px!important}
            .tsgf-kbd{display:none!important}
            #ts-guide-backdrop{padding:0!important;align-items:flex-end!important}
            .tsgm-shell{max-width:100%!important;max-height:91dvh!important;border-radius:24px 24px 0 0!important;border-bottom:none!important}
            .tsgm-grab{display:block!important}
            .tsgm-head{padding:10px 16px 14px!important}
            .tsgm-title{font-size:17px!important}
            .tsgm-sub{display:none!important}
            .tsgm-tab{font-size:11.4px!important;padding:8px 4px!important;gap:4px!important}
            .tsgm-tab svg{display:none!important}
            .tsgm-body{padding:14px 16px!important}
            .tsgm-roles{grid-template-columns:1fr!important;gap:8px!important}
            .tsgm-steps,.tsgm-stop-list,.tsgm-results{grid-template-columns:1fr!important}
            .tsgm-hero-btns .tsgm-primary-btn{flex:1!important}
            .tsai-feed{height:44dvh!important;min-height:220px!important;max-height:330px!important}
            .tsgm-foot{padding:11px 16px calc(12px + env(safe-area-inset-bottom, 0px))!important}
            .tsgm-foot-note{display:none!important}
            #ts-tour-card{left:12px!important;right:12px!important;width:auto!important;max-width:none!important;padding:14px 15px!important;max-height:60dvh!important}
            .tstc-h{font-size:15px!important}
            .tstc-p{font-size:12.2px!important}
            .tstc-bullets li{font-size:11.3px!important}
        }
    </style>
    <?php
}, 96);

add_action('wp_footer', function () {
    if (is_admin()) return;
    $b = 'https://www.technoservicesengineering.com';
    ?>
    <!-- Bottom-Left Techno AI | Guide Floating Pill -->
    <button type="button" id="ts-guide-fab" aria-label="Open Techno AI and Personalized Website Guide">
        <span class="tsgf-pulse">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z"/><circle cx="19" cy="5" r="1.6"/></svg>
            <i class="tsgf-live" aria-hidden="true"></i>
        </span>
        <span class="tsgf-lbl">Techno AI</span>
        <span class="tsgf-div" aria-hidden="true"></span>
        <span class="tsgf-sub">Guide</span>
        <span class="tsgf-kbd">Ctrl K</span>
    </button>

    <!-- Dedicated Unoptimized Stylesheet for Auto-Prompt Card -->
    <style id="ts-tour-prompt-css" data-no-optimize="1" data-cfasync="false">
        #ts-tour-prompt,#ts-tour-prompt *{
            box-sizing:border-box!important;
            font-family:'Plus Jakarta Sans','Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif!important;
            letter-spacing:-0.01em;
        }
        #ts-tour-prompt{
            position:fixed!important;left:18px!important;right:auto!important;
            bottom:calc(76px + env(safe-area-inset-bottom, 0px))!important;
            z-index:999985!important;width:356px!important;max-width:calc(100vw - 24px)!important;
            display:block!important;margin:0!important;
            background:radial-gradient(circle at 90% 10%,rgba(198, 144, 77,.22),transparent 52%),linear-gradient(150deg,rgba(8,18,36,.97) 0%,rgba(16,40,78,.97) 100%)!important;
            backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
            border:1px solid rgba(96,165,250,.48)!important;border-radius:18px!important;padding:15px 17px 15px!important;
            color:#ffffff!important;box-shadow:0 24px 52px rgba(4,9,20,.52),0 0 0 1px rgba(255,255,255,.07) inset!important;
            opacity:0;visibility:hidden;transform:translateY(14px) scale(.97);pointer-events:none;
            transition:opacity .28s cubic-bezier(.16,1,.3,1),transform .28s cubic-bezier(.16,1,.3,1),visibility .28s!important;
        }
        #ts-tour-prompt.show{opacity:1!important;visibility:visible!important;transform:translateY(0) scale(1)!important;pointer-events:auto!important}
        #ts-tour-prompt::after{content:'';position:absolute;left:24px;bottom:-6px;width:11px;height:11px;background:#0f264b;border-right:1px solid rgba(96,165,250,.48);border-bottom:1px solid rgba(96,165,250,.48);transform:rotate(45deg)}
        #ts-tour-prompt .tstp-top{display:flex!important;align-items:center!important;justify-content:space-between!important;gap:8px!important;margin-bottom:7px!important}
        #ts-tour-prompt .tstp-kicker{display:inline-flex!important;align-items:center!important;gap:5px!important;font-size:10px!important;font-weight:800!important;text-transform:uppercase!important;letter-spacing:.1em!important;color:#C9A472!important}
        #ts-tour-prompt .tstp-x{width:24px!important;height:24px!important;padding:0!important;border-radius:999px!important;background:rgba(255,255,255,.12)!important;border:none!important;color:#D2C9BC!important;cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;min-height:0!important;min-width:0!important;margin:0!important}
        #ts-tour-prompt .tstp-h{margin:0 0 5px!important;font-size:15px!important;font-weight:800!important;color:#ffffff!important;line-height:1.25!important}
        #ts-tour-prompt .tstp-p{margin:0 0 9px!important;font-size:12px!important;color:#D2C9BC!important;line-height:1.45!important}
        #ts-tour-prompt .tstp-route{display:flex!important;flex-wrap:wrap!important;align-items:center!important;gap:4px!important;margin-bottom:12px!important;font-size:10.4px!important;font-weight:700!important;color:#93c5fd!important}
        #ts-tour-prompt .tstp-route span{background:rgba(255,255,255,.09)!important;border:1px solid rgba(147,197,253,.24)!important;padding:2px 7px!important;border-radius:999px!important;color:#F4EFE6!important}
        #ts-tour-prompt .tstp-acts{display:flex!important;align-items:center!important;gap:8px!important}
        #ts-tour-prompt .tstp-go{flex:1!important;background:linear-gradient(135deg,#7EA4BC,#2E5775)!important;color:#ffffff!important;border:none!important;border-radius:10px!important;padding:9px 12px!important;font-size:12.2px!important;font-weight:800!important;cursor:pointer!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:5px!important;white-space:nowrap!important;min-height:0!important;margin:0!important}
        #ts-tour-prompt .tstp-go:hover{filter:brightness(1.08)}
        #ts-tour-prompt .tstp-never{background:rgba(255,255,255,.08)!important;border:1px solid rgba(148,163,184,.3)!important;color:#D2C9BC!important;border-radius:10px!important;padding:9px 10px!important;font-size:11.4px!important;font-weight:700!important;cursor:pointer!important;white-space:nowrap!important;min-height:0!important;margin:0!important}
        #ts-tour-prompt .tstp-never:hover{background:rgba(255,255,255,.16)!important;color:#ffffff!important}
        @media(max-width:680px){
            #ts-tour-prompt{left:12px!important;right:12px!important;width:auto!important;max-width:none!important;bottom:calc(72px + env(safe-area-inset-bottom, 0px))!important}
            #ts-tour-prompt::after{left:22px!important}
        }
    </style>

    <!-- Auto-Prompted Techno AI Personalized Tour Invitation -->
    <div id="ts-tour-prompt" role="dialog" aria-label="Techno AI Personalized Website Tour Prompt">
        <div class="tstp-top">
            <span class="tstp-kicker" id="tsPromptBadge">&#10022; Techno AI &bull; Detailed Whole-Site Guide</span>
            <button type="button" class="tstp-x" id="tsPromptClose" aria-label="Dismiss for now">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <h4 class="tstp-h" id="tsPromptTitle">Take a detailed tour of the whole site?</h4>
        <p class="tstp-p" id="tsPromptBody">Walk interactively across our 7 OEMs, 4 engineering divisions, energy audit ROI estimator, and verified project proofs.</p>
        <div class="tstp-route" id="tsPromptRoute"></div>
        <div class="tstp-acts">
            <button type="button" class="tstp-go" id="tsPromptStart">Start Interactive Tour &rarr;</button>
            <button type="button" class="tstp-never" id="tsPromptNever">Don&#8217;t show this again</button>
        </div>
    </div>

    <!-- Executive Guidance Modal -->
    <div id="ts-guide-backdrop" role="dialog" aria-modal="true" aria-label="Techno AI Website Guidance System">
        <div class="tsgm-shell">
            <div class="tsgm-head">
                <div class="tsgm-grab"></div>
                <div class="tsgm-htop">
                    <div>
                        <div class="tsgm-kicker">&#10022; Powered by Techno AI &bull; Interactive Wayfinder</div>
                        <h3 class="tsgm-title">How can we guide your visit today?</h3>
                        <p class="tsgm-sub">Launch a personalized 6-stop whole-site walkthrough, inspect this page section-by-section, pick a role path, or ask Techno AI.</p>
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
                        Guided Tour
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
                <!-- PANE 1: Techno AI Briefing + Detailed 2x2 Role Paths -->
                <div class="tsgm-pane active" data-pane="roles">
                    <div class="tsgm-ai-hero">
                        <div class="tsgm-ai-hero-top">
                            <div>
                                <div class="tsgm-ai-badge" id="tsGuideHeroBadge">&#10022; Techno AI Personalized Route</div>
                                <h4 id="tsGuideHeroTitle">Complete Techno Services Engineering Tour</h4>
                                <p id="tsGuideHeroDesc">Tailored silently to your session—follow a 6-stop guided walkthrough across pages, or inspect this page section by section.</p>
                            </div>
                        </div>
                        <div class="tsgm-hero-chips" id="tsGuideHeroChips"></div>
                        <div class="tsgm-hero-btns">
                            <button type="button" class="tsgm-primary-btn" id="tsHeroLaunchWhole">Start 6-Stop Whole-Site Tour &rarr;</button>
                            <button type="button" class="tsgm-primary-btn ghost" id="tsHeroLaunchPage">This Page Deep Walkthrough</button>
                        </div>
                    </div>

                    <div class="tsgm-sec-lbl">Or Explore by Role Perspective</div>
                    <div class="tsgm-roles" id="tsRoleGrid">
                        <button type="button" class="tsgm-role active" data-role="plant">
                            <span class="tsgm-rico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20h20M4 20V8l6 4V8l6 4V4h4v16"/></svg></span>
                            <div class="tsgm-rtxt"><strong>Plant, Utility &amp; Infra Client</strong><span>Pumping, WTP/STP recycling, HT/LT drives, solar water &amp; energy audits.</span></div>
                        </button>
                        <button type="button" class="tsgm-role" data-role="oem">
                            <span class="tsgm-rico teal"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 0 0 0 18M12 3a14 14 0 0 1 0 18"/></svg></span>
                            <div class="tsgm-rtxt"><strong>Technology Provider / OEM</strong><span>Exploring an Eastern &amp; North-East India authorized channel partner.</span></div>
                        </button>
                        <button type="button" class="tsgm-role" data-role="talent">
                            <span class="tsgm-rico amber"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                            <div class="tsgm-rtxt"><strong>Engineer &amp; Career Seeker</strong><span>Discovering our 4 operational squads, OEM training &amp; open tracks.</span></div>
                        </button>
                        <button type="button" class="tsgm-role" data-role="docs">
                            <span class="tsgm-rico purple"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
                            <div class="tsgm-rtxt"><strong>Brochures, OEMs &amp; AMC Desk</strong><span>Corporate docs, official OEM portals, 3 hubs &amp; 24&times;7 field service.</span></div>
                        </button>
                    </div>
                    <div class="tsgm-route-box" id="tsRouteBox"></div>
                </div>

                <!-- PANE 2: Dual-Mode Guided Tour (AI Whole-Website vs This Page Deep Dive) -->
                <div class="tsgm-pane" data-pane="tour">
                    <div class="tsgm-mode-bar">
                        <button type="button" class="tsgm-mode-btn active" id="tsModeWholeBtn">&#10022; AI Whole-Website Tour (6 Stops)</button>
                        <button type="button" class="tsgm-mode-btn" id="tsModePageBtn">This Page Deep Walkthrough</button>
                    </div>
                    <div class="tsgm-tour-hero">
                        <div>
                            <h4 id="tsTourHeroTitle">Complete Techno Services Engineering Tour</h4>
                            <p id="tsTourHeroDesc">Follows you smoothly across pages with detailed specs, key takeaways, and 1-tap Techno AI questions at every stop.</p>
                        </div>
                        <button type="button" class="tsgm-primary-btn" id="tsStartTourBtn">Start Guided Tour &rarr;</button>
                    </div>
                    <div class="tsgm-stop-list" id="tsTourPreviewList"></div>
                </div>

                <!-- PANE 3: Instant Command-K Search -->
                <div class="tsgm-pane" data-pane="search">
                    <div class="tsgm-search-wrap">
                        <svg class="tsgm-search-ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" id="tsGuideSearch" class="tsgm-search" placeholder="Search divisions, OEMs, tools (e.g. slurry, Grundfos, CESC audit, Guwahati)..." autocomplete="off">
                    </div>
                    <div class="tsgm-results" id="tsGuideResults"></div>
                </div>

                <!-- PANE 4: Context-Aware Techno AI Workspace -->
                <div class="tsgm-pane" data-pane="ai">
                    <div class="tsai-shell">
                        <div class="tsai-bar">
                            <div class="tsai-brand">
                                <span class="tsai-av">&#10022;</span>
                                <div>
                                    <strong>Techno AI</strong>
                                    <span><i class="tsai-dot"></i> Live Navigation &amp; Engineering Desk</span>
                                </div>
                            </div>
                            <div class="tsai-bar-acts">
                                <button type="button" class="tsai-clr" id="tsAiResumeTour" style="display:none;">Resume Tour</button>
                                <button type="button" class="tsai-clr" id="tsAiClear">New Chat</button>
                            </div>
                        </div>
                        <div id="tsAiFeed" class="tsai-feed"></div>
                        <div class="tsai-chips" id="tsAiChips">
                            <button type="button" class="tsai-chip" data-q="How does your on-site ultrasonic pumping energy audit work?">On-Site Energy Audits</button>
                            <button type="button" class="tsai-chip" data-q="Open the Projects Scope Matrix page">Open Projects Matrix</button>
                            <button type="button" class="tsai-chip" data-q="Start my personalized interactive whole-website tour">Start Whole-Site Tour</button>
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

    <!-- Detailed Dual-Mode Spotlight Tour Overlay -->
    <div id="ts-tour-overlay" aria-live="polite">
        <div id="ts-tour-spot"></div>
        <div id="ts-tour-card">
            <div class="tstc-meta">
                <div class="tstc-meta-l">
                    <span class="tstc-step" id="tstcStep">STOP 1 OF 6</span>
                    <button type="button" class="tstc-mode-sw" id="tstcSwitchMode">Switch to Page Dive</button>
                </div>
                <button type="button" class="tstc-x" id="tstcClose" aria-label="End Tour">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="tstc-route" id="tstcRoute"></div>
            <div class="tstc-kicker" id="tstcKicker"></div>
            <h4 class="tstc-h" id="tstcTitle"></h4>
            <p class="tstc-p" id="tstcDesc"></p>
            <ul class="tstc-bullets" id="tstcBullets"></ul>
            <div class="tstc-why" id="tstcWhy"></div>
            <div class="tstc-prog"><div class="tstc-prog-fill" id="tstcProg"></div></div>
            <div class="tstc-nav">
                <button type="button" class="tstc-btn" id="tstcPrev">&larr; Back</button>
                <button type="button" class="tstc-btn ai" id="tstcAskAi">&#10022; Ask Techno AI</button>
                <button type="button" class="tstc-btn pri" id="tstcNext">Next &rarr;</button>
            </div>
        </div>
    </div>

    <script id="ts-site-guide-js" data-no-optimize="1" data-no-defer="1" data-cfasync="false">
    (function(){
        var BASE = '<?php echo esc_js($b); ?>';
        var API_BASE = 'https://technoservices-ai.vercel.app';
        var fab = document.getElementById('ts-guide-fab');
        var backdrop = document.getElementById('ts-guide-backdrop');
        var overlay = document.getElementById('ts-tour-overlay');
        var spot = document.getElementById('ts-tour-spot');
        var card = document.getElementById('ts-tour-card');
        var tourPrompt = document.getElementById('ts-tour-prompt');
        var closeBtn = document.getElementById('tsGuideClose');
        var searchIn = document.getElementById('tsGuideSearch');
        var resultsBox = document.getElementById('tsGuideResults');
        var routeBox = document.getElementById('tsRouteBox');
        var tourPrevList = document.getElementById('tsTourPreviewList');

        [backdrop, overlay, tourPrompt].forEach(function(el){
            if (el && el.parentNode !== document.body) document.body.appendChild(el);
        });

        /* 1. PASSIVE 5-LAYER DIAGNOSTIC COLLECTOR (Zero PII) */
        var MEM_KEY = 'ts_visit_mem_v1';
        var PLAN_CACHE_KEY = 'ts_ai_guide_plan_v2';
        var CROSS_TOUR_KEY = 'ts_cross_tour_v2';
        var PROMPT_NEVER_KEY = 'ts_tour_prompt_never_v2';
        var PROMPT_SEEN_KEY = 'ts_tour_started_session_v2';

        function normPath(u){
            try {
                var p = new URL(u, window.location.origin).pathname || '/';
                p = p.replace(/\/+$/, '') + '/';
                return p === '//' ? '/' : p;
            } catch(e){ return '/'; }
        }

        function collectDiagnostics(){
            var path = normPath(window.location.href);
            var mem = {visitCount: 0, pagesVisited: [], oemsViewed: [], lastDivision: ''};
            try { mem = Object.assign(mem, JSON.parse(localStorage.getItem(MEM_KEY) || '{}')); } catch(e){}
            if (!sessionStorage.getItem('ts_visit_counted_v1')) {
                mem.visitCount = (mem.visitCount || 0) + 1;
                try { sessionStorage.setItem('ts_visit_counted_v1', '1'); } catch(e){}
            }
            if (mem.pagesVisited.indexOf(path) === -1) mem.pagesVisited = mem.pagesVisited.concat([path]).slice(-10);
            try { localStorage.setItem(MEM_KEY, JSON.stringify(mem)); } catch(e){}
            var qs = new URLSearchParams(window.location.search || '');
            var conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection || {};
            return {
                pathname: path,
                referrer: (document.referrer || '').slice(0, 140),
                utmSource: qs.get('utm_source') || '',
                utmCampaign: qs.get('utm_campaign') || '',
                isMobile: window.innerWidth <= 768 || (navigator.maxTouchPoints || 0) > 0,
                viewportW: window.innerWidth,
                effectiveType: conn.effectiveType || '4g',
                localHour: new Date().getHours(),
                visitCount: mem.visitCount,
                pagesVisited: mem.pagesVisited,
                oemsViewed: mem.oemsViewed
            };
        }

        function buildLocalFallback(diag){
            var stops = [
                {
                    id:'home_marquee', path:'/', url:BASE + '/', selector:'#ts-executive-logo-marquee',
                    pageLabel:'OEMs & Proof', kicker:'CREDENTIALS • EST. 2007',
                    title:'7 Authorized OEMs & Core-Sector Track Record',
                    desc:'Tap any OEM card to inspect our authorized engineering scope across Grundfos, Ion Exchange, Aqua Machineries, SAM Turbo, Premium Transmission, WEG/Marathon & Bharat Bijlee.',
                    highlights:['7 authorized global & Indian OEM principals under one roof','Trusted across Power, Mining, Oil & Gas, Defence & Hospitality','Backed by Kolkata HQ, Guwahati Branch & Maheshtala Works'],
                    why:'Verifies authorized OEM backing and core-sector trust upfront.',
                    askPrompt:'Which of your 7 authorized OEM principals match my plant requirements?'
                },
                {
                    id:'home_spotlights', path:'/', url:BASE + '/', selector:'#ts-spotlight-tabs',
                    pageLabel:'Spotlights', kicker:'HIGH-ROI SOLUTIONS • HOME',
                    title:'Efficiency & Solar Water Interactive Spotlights',
                    desc:'Switch between Pumping Energy Audit optimization proof and off-grid Smart Solar Potable Water solutions directly on the homepage.',
                    highlights:['Non-intrusive ultrasonic flow & 3-phase power diagnostics','Typical 20–34% pumping power savings (12–18 mo payback)','Off-grid solar PV potable water with seasonal TDS balancing'],
                    why:'Highlights immediate OPEX reduction and renewable water programs.',
                    askPrompt:'Compare your Pumping Energy Audits and Smart Solar Potable Water solutions.'
                },
                {
                    id:'pumping_div', path:'/pumping/', url:BASE + '/pumping/', selector:'.ts-hero, .elementor-widget-heading h1, h1',
                    pageLabel:'Pumping', kicker:'DIVISION 01 • 5 TO 15,000 m³/HR',
                    title:'Industrial & Building Pumping Systems',
                    desc:'Custom-engineered fluid handling spanning river intake barges, abrasive slurry & ash handling, 650 HP mine de-watering, HVAC chilled water & hydropneumatic boosters.',
                    highlights:['Flow coverage from 5 to 15,000 m³/hr across HT & LT drives','River intake, slurry, mine de-watering, HVAC & fire duty','Every pump sized case-by-case—never generic curve guesswork'],
                    why:'Core fluid-handling division engineered for zero-downtime operation.',
                    askPrompt:'Walk me through your Industrial & Building Pumping solutions.'
                },
                {
                    id:'treatment_div', path:'/treatment/', url:BASE + '/treatment/', selector:'.ts-hero, .elementor-widget-heading h1, h1',
                    pageLabel:'Treatment', kicker:'DIVISION 02 • UP TO 1,200+ KLD',
                    title:'WTP, High-Recovery RO, ETP & STP Recycling',
                    desc:'CPCB & NGT-compliant water treatment, industrial high-recovery RO, effluent treatment, and sewage recycling engineered with Ion Exchange technology.',
                    highlights:['Clarification, UF/RO, DM plants, ETP & 1,200+ KLD STP','Engineered for strict CPCB/NGT discharge & reuse norms','Seamless integration from raw intake to recycled process water'],
                    why:'Essential for industrial water reuse and regulatory compliance.',
                    askPrompt:'Tell me about your WTP, RO, ETP, and 1,200+ KLD STP water recycling plants.'
                },
                {
                    id:'energy_audits', path:'/energy-audits/', url:BASE + '/energy-audits/', selector:'#ts-regional-audit-sim, .ts-hero, h1',
                    pageLabel:'Energy Audits', kicker:'FIELD DIAGNOSTICS • ZERO SHUTDOWN',
                    title:'On-Site Pumping Energy Audit Diagnostics',
                    desc:'Non-intrusive clamp-on ultrasonic flow and 3-phase power diagnostics conducted directly at your facility before recommending any retrofit.',
                    highlights:['Clamp-on ultrasonic flow & 3-phase power logging on live headers','Pinpoints throttling loss, impeller oversizing & motor drift','Non-intrusive field testing with zero plant shutdown'],
                    why:'Documents real pumping losses from measured site data, never guesswork.',
                    askPrompt:'How do your engineers conduct an on-site ultrasonic pumping energy audit?'
                },
                {
                    id:'projects_matrix', path:'/projects/', url:BASE + '/projects/', selector:'#ts-scope-matrix, .ts-hero, h1',
                    pageLabel:'Projects', kicker:'VERIFIED PROOF • MULTI-SECTOR',
                    title:'Filterable Executed Projects & Scope Matrix',
                    desc:'Filter verified industrial and infrastructure benchmarks across Power, Mining, Oil & Gas, Water Recycling, IT Parks, and Luxury Hospitality.',
                    highlights:['Filter installations by Power, Mining, Oil & Gas, Water & IT','Includes 650 HP mine stations & 1,200+ KLD recycling plants','Proven Concept to Commissioning multi-division execution'],
                    why:'Concrete evidence of commissioned industrial & infra scale.',
                    askPrompt:'Show me notable executed benchmarks across Power, Mining, or Water Recycling.'
                }
            ];
            var cur = diag.pathname || '/';
            var idx = stops.findIndex(function(s){ return normPath(s.path) === cur; });
            if (idx > 0) { var hit = stops.splice(idx, 1)[0]; stops.unshift(hit); }
            return {
                source: 'local',
                badge: 'Techno AI • Detailed Whole-Site Guide',
                tourName: 'Complete Techno Services Engineering Tour',
                promptTitle: 'Take a detailed tour of the whole website?',
                promptBody: 'Walk interactively across our 7 OEMs, 4 engineering divisions, on-site energy audit desk, and verified project proofs.',
                stops: stops
            };
        }

        /* Granular Current-Page Deep Walkthrough (Restores full precision clarity of previous guide!) */
        function getCurrentPageDeepStops(){
            var curPath = normPath(window.location.href);
            var curUrl = window.location.href.split('#')[0];
            var known = [
                {
                    sel:'#ts-util-bar', pageLabel:'Hubs Bar', kicker:'TOP ACCESS • 3 HUBS',
                    title:'3 Operational Hubs & Direct Access Bar',
                    desc:'Quick access to Kolkata HQ, Guwahati Branch, Maheshtala Works, direct phone lines (+91 98316 90211), Pumping Energy Audits, Corporate Profile, and Careers.',
                    highlights:['Direct click-to-call lines for engineering & AMC desks','Fast access to Pumping Energy Audits & Careers','Consistent across every page on desktop & mobile'],
                    why:'Fastest route to reach our 3 regional hubs from any page.',
                    askPrompt:'Share the addresses and contact details for Kolkata HQ, Guwahati Branch, and Maheshtala Works.'
                },
                {
                    sel:'#ts-mega-nav', pageLabel:'4-Layer Menu', kicker:'SITE ARCHITECTURE • NAVIGATION',
                    title:'4-Layer Engineering Navigation Menu',
                    desc:'Browse Solutions & Divisions, 7 Authorized OEMs, Projects & Sectors, and Company & Talent cleanly from the top navigation bar.',
                    highlights:['Structured into 4 divisions & 7 dedicated OEM partner pages','Submit Your Case button opens case-specific engineering intake','Responsive drawer menu engineered cleanly for phones'],
                    why:'Lets you jump straight to any division, application, or OEM.',
                    askPrompt:'Help me find the exact division or OEM page for my requirement.'
                },
                {
                    sel:'#ts-executive-logo-marquee', pageLabel:'OEMs & Clients', kicker:'CREDENTIALS • EST. 2007',
                    title:'7 Authorized OEMs & Core-Sector Clients',
                    desc:'Tap any OEM logo card to inspect our authorized engineering scope, or review our PSU, Defence, core industry, and luxury hospitality client track record.',
                    highlights:['Grundfos, Ion Exchange, Aqua Machineries, SAM Turbo','Premium Transmission, WEG/Marathon Motors & Bharat Bijlee','Trusted by major PSUs, Power, Mining & Defence facilities'],
                    why:'Confirms direct authorized OEM backing before you enquire.',
                    askPrompt:'Which OEM principals cover industrial pumping, motors, and water treatment?'
                },
                {
                    sel:'#ts-regional-audit-sim', pageLabel:'Energy Audits', kicker:'FIELD DIAGNOSTICS • ENERGY AUDITS',
                    title:'On-Site Pumping Energy Audit Protocol',
                    desc:'Learn how our engineers use non-intrusive ultrasonic flow meters and power analyzers to measure real pumping efficiency on site.',
                    highlights:['Zero pipe cutting or plant shutdown during measurement','Maps live operating duty against Best Efficiency Point','Delivers an engineer-verified retrofit and payback report'],
                    why:'Replaces generic assumptions with measured site performance.',
                    askPrompt:'What information do you need to schedule an on-site pumping energy audit?'
                },
                {
                    sel:'#ts-scope-matrix', pageLabel:'Projects Matrix', kicker:'EXECUTION PROOF • FILTERABLE',
                    title:'Filterable Projects & Scope Matrix',
                    desc:'Filter verified heavy industrial, oil & gas, water recycling, and commercial execution benchmarks by sector directly on the page.',
                    highlights:['Interactive sector filters for instant benchmark comparison','Real duty metrics across pumping, treatment & HT drives','Concept to Commissioning delivery proofs'],
                    why:'Lets procurement & plant teams verify matching sector experience.',
                    askPrompt:'Summarize your executed projects in Power, Mining, and Water Recycling.'
                },
                {
                    sel:'#ts-spotlight-tabs', pageLabel:'Spotlights', kicker:'EFFICIENCY & ESG • INTERACTIVE TABS',
                    title:'Efficiency & Sustainability Spotlights',
                    desc:'Toggle between Pumping Energy Audit optimization proof and off-grid Smart Solar Potable Water solutions right on the homepage.',
                    highlights:['Side-by-side comparison of OPEX audit & solar water programs','Click tabs directly inside the spotlight to explore both','Direct links to full technical pages & consultation'],
                    why:'Highlights high-ROI efficiency and off-grid water capabilities.',
                    askPrompt:'Explain how your ultrasonic energy audits and Smart Solar Water systems work.'
                },
                {
                    sel:'#ts-brand-authority', pageLabel:'Squads & Scope', kicker:'ORGANIZATIONAL DEPTH',
                    title:'4 Divisions, Engineering Squads & Principals',
                    desc:'Explore all 4 engineering divisions interactively, see how our operational squads work, or initiate an OEM principal partnership.',
                    highlights:['Application sizing, field diagnostics, Maheshtala Works & AMC','Multidisciplinary integration across fluid, water & power','Built for long-term plant uptime and OEM partnerships'],
                    why:'Demonstrates the engineering bench behind every commissioning.',
                    askPrompt:'How are your 4 engineering squads structured across Eastern India?'
                },
                {
                    sel:'#ts-footer', pageLabel:'Hub Directory', kicker:'FOOTER • 24×7 AMC DESK',
                    title:'Hub Directory & 24×7 AMC Service Desk',
                    desc:'Full addresses for Kolkata HQ, Guwahati Branch, and Maheshtala Works, plus quick links to every division, brochure, and direct enquiry intake.',
                    highlights:['Complete regional addresses for all 3 operational facilities','Quick links to all 4 divisions, OEMs & downloads','Direct access to engineering consultation anytime'],
                    why:'Reliable reference footer for addresses, phone lines & AMC.',
                    askPrompt:'Open the engineering consultation modal for a plant proposal or AMC.'
                }
            ];

            var found = known.filter(function(c){
                var el = document.querySelector(c.sel);
                return el && el.offsetHeight > 18 && el.offsetWidth > 50;
            }).map(function(c, i){
                return {
                    id:'page_known_' + i, path:curPath, url:curUrl, selector:c.sel,
                    pageLabel:c.pageLabel, kicker:c.kicker, title:c.title, desc:c.desc,
                    highlights:c.highlights, why:c.why, askPrompt:c.askPrompt
                };
            });

            // On inner pages (e.g. /pumping/, /treatment/), auto-detect concrete visible section headings!
            if (found.length < 4) {
                var heads = Array.prototype.slice.call(document.querySelectorAll('h1, h2')).filter(function(h){
                    if (h.closest('#ts-guide-backdrop, #ts-tour-overlay, #ts-tour-prompt, #ts-footer, #ts-mega-nav, #tsIntroOverlay')) return false;
                    var t = (h.textContent || '').replace(/\s+/g, ' ').trim();
                    return t.length >= 6 && t.length <= 90 && h.offsetHeight > 12 && h.offsetWidth > 60;
                });
                heads.slice(0, 4).forEach(function(h, idx){
                    var uid = 'ts-auto-sec-' + idx;
                    if (!h.id) h.id = uid;
                    var t = (h.textContent || '').replace(/\s+/g, ' ').trim();
                    var nextP = h.parentElement ? h.parentElement.querySelector('p') : null;
                    var pTxt = nextP ? (nextP.textContent || '').replace(/\s+/g, ' ').trim().slice(0, 155) : 'Inspect this engineering section directly on the page or ask Techno AI for technical scope details.';
                    found.splice(Math.min(2 + idx, Math.max(0, found.length - 1)), 0, {
                        id:'page_h_' + idx, path:curPath, url:curUrl, selector:'#' + h.id,
                        pageLabel:'Section ' + (idx + 1), kicker:'ON THIS PAGE • SECTION ' + (idx + 1),
                        title:t, desc:pTxt,
                        highlights:['Click inside the highlighted section to inspect details','Engineered case-by-case by our application team','Tap Ask Techno AI below for instant technical answers'],
                        why:'Key technical section on the current page.',
                        askPrompt:'Explain the technical scope of "' + t + '" in detail.'
                    });
                });
            }
            return found;
        }

        var diag = collectDiagnostics();
        var activePlan = buildLocalFallback(diag);
        try {
            var cached = JSON.parse(sessionStorage.getItem(PLAN_CACHE_KEY) || 'null');
            if (cached && Array.isArray(cached.stops) && cached.stops.length >= 4 && cached.stops[0].highlights) activePlan = cached;
        } catch(e){}

        var ROLES = {
            plant: {
                title: 'Recommended Path for Plant, Utility & Infrastructure Teams',
                steps: [
                    {k:'Step 01 • Explore Scope', t:'4 Integrated Divisions', d:'Review Pumping, WTP/STP Recycling, Power Drives, and Smart Solar Water.', u: BASE + '/pumping/'},
                    {k:'Step 02 • Screen Savings', t:'Regional Energy Audit Tool', d:'Estimate annual kWh & ₹ waste across CESC, WBSEDCL & APDCL tariffs.', u: BASE + '/energy-audits/'},
                    {k:'Step 03 • Verify Proof', t:'Projects Scope Matrix', d:'Filter executed benchmarks by Power, Mining, Oil & Gas, Water, or IT.', u: BASE + '/projects/'}
                ]
            },
            oem: {
                title: 'Recommended Path for Technology Providers & OEM Principals',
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
                title: 'Direct Access to Brochures, Official OEM Portals & 24×7 AMC',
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
            {t:'On-Site Pumping Energy Audits', d:'Non-intrusive ultrasonic flow & 3-phase power diagnostics on live plant headers', cat:'Service', u: BASE + '/energy-audits/', kw:'energy audit ultrasonic vfd savings cesc wbsedcl apdcl payback roi'},
            {t:'Executed Projects & Scope Matrix', d:'Filterable industrial & infrastructure execution proofs', cat:'Proof', u: BASE + '/projects/', kw:'projects matrix case study power mining oil gas refinery'},
            {t:'About Us & Credentials', d:'Est. 2007 • 3 Hubs • Outcomes & Principals', cat:'Company', u: BASE + '/about-us/', kw:'about us principals technology providers credentials kolkata guwahati'},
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

        var previewTourMode = 'whole'; // 'whole' | 'page'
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

        function renderTourPreviewList(){
            var isPage = (previewTourMode === 'page');
            document.getElementById('tsModeWholeBtn').classList.toggle('active', !isPage);
            document.getElementById('tsModePageBtn').classList.toggle('active', isPage);

            var stops = isPage ? getCurrentPageDeepStops() : (activePlan.stops || []);
            document.getElementById('tsTourHeroTitle').textContent = isPage
                ? ('This Page Deep Walkthrough (' + stops.length + ' Sections)')
                : (activePlan.tourName || 'Complete Techno Services Engineering Tour');
            document.getElementById('tsTourHeroDesc').textContent = isPage
                ? 'Highlights every key section, engineering capability, and navigation block on this page in sequence—tap any stop to jump straight there.'
                : 'Follows you seamlessly across pages with technical specs, 3 bullet takeaways per stop, and 1-tap Techno AI answers.';
            document.getElementById('tsStartTourBtn').innerHTML = isPage
                ? 'Start Page Walkthrough &rarr;'
                : 'Start ' + stops.length + '-Stop Whole-Site Tour &rarr;';

            tourPrevList.innerHTML = stops.map(function(s, i){
                var sub = (Array.isArray(s.highlights) && s.highlights[0]) ? s.highlights[0] : s.why;
                return '<button type="button" class="tsgm-stop-chip" data-idx="' + i + '">' +
                    '<span class="tsgm-stop-num">' + (i + 1) + '</span>' +
                    '<div><em>' + (s.pageLabel || ('Stop ' + (i+1))) + '</em><strong>' + s.title + '</strong><span>' + sub + '</span></div></button>';
            }).join('');
            tourPrevList.querySelectorAll('.tsgm-stop-chip').forEach(function(btn){
                btn.addEventListener('click', function(){
                    var idx = parseInt(btn.dataset.idx, 10) || 0;
                    closeModal();
                    setTimeout(function(){ startTour(previewTourMode, idx); }, 40);
                });
            });
        }

        function renderPlanIntoUI(){
            var stops = activePlan.stops || [];
            var pBadge = document.getElementById('tsPromptBadge');
            var pTitle = document.getElementById('tsPromptTitle');
            var pBody  = document.getElementById('tsPromptBody');
            var pRoute = document.getElementById('tsPromptRoute');
            if (pBadge) pBadge.innerHTML = '&#10022; ' + (activePlan.badge || 'Techno AI • Detailed Whole-Site Guide');
            if (pTitle) pTitle.textContent = activePlan.promptTitle || 'Take a detailed tour of the whole website?';
            if (pBody)  pBody.textContent = activePlan.promptBody || '';
            if (pRoute) pRoute.innerHTML = stops.map(function(s){ return '<span>' + s.pageLabel + '</span>'; }).join(' &rarr; ');

            var hb = document.getElementById('tsGuideHeroBadge');
            var ht = document.getElementById('tsGuideHeroTitle');
            var hd = document.getElementById('tsGuideHeroDesc');
            var hc = document.getElementById('tsGuideHeroChips');
            if (hb) hb.innerHTML = '&#10022; ' + (activePlan.badge || 'Techno AI Personalized Route');
            if (ht) ht.textContent = activePlan.tourName || 'Complete Techno Services Engineering Tour';
            if (hd) hd.textContent = activePlan.promptBody || '';
            if (hc) hc.innerHTML = stops.map(function(s, i){ return '<span>' + (i+1) + '. ' + s.pageLabel + '</span>'; }).join('');
            document.getElementById('tsModeWholeBtn').innerHTML = '&#10022; AI Whole-Website Tour (' + stops.length + ' Stops)';
            document.getElementById('tsHeroLaunchWhole').innerHTML = 'Start ' + stops.length + '-Stop Whole-Site Tour &rarr;';

            renderTourPreviewList();
        }

        function renderSearch(q){
            var term = (q || '').trim().toLowerCase();
            var list = DIRECTORY.filter(function(item){
                if (!term) return true;
                return (item.t + ' ' + item.d + ' ' + item.cat + ' ' + item.kw).toLowerCase().indexOf(term) !== -1;
            });
            if (!list.length) {
                resultsBox.innerHTML = '<div style="grid-column:1/-1;padding:18px;text-align:center;color:#69665F;font-size:13px;">No direct page matched "' + q.replace(/</g,'') + '". Switch to <strong>Techno AI</strong> or tap <strong>Submit Your Case</strong>.</div>';
                return;
            }
            resultsBox.innerHTML = list.map(function(it){
                return '<a class="tsgm-res" href="' + it.u + '"><div><strong>' + it.t + '</strong><span>' + it.d + '</span></div><em>' + it.cat + '</em></a>';
            }).join('');
        }

        /* 2. SILENT TECHNO AI PERSONALIZATION FETCH */
        (function fetchPersonalizedPlan(){
            if (activePlan && activePlan.source === 'techno_ai') return;
            fetch(API_BASE + '/api/guide-plan', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({diagnostics: diag})
            }).then(function(r){ return r.ok ? r.json() : null; }).then(function(plan){
                if (plan && Array.isArray(plan.stops) && plan.stops.length >= 4) {
                    activePlan = plan;
                    try { sessionStorage.setItem(PLAN_CACHE_KEY, JSON.stringify(plan)); } catch(e){}
                    renderPlanIntoUI();
                }
            }).catch(function(){});
        })();

        /* 3. MODAL CONTROLS */
        function openModal(defaultPane){
            backdrop.classList.add('open');
            document.body.classList.add('ts-guide-open');
            renderPlanIntoUI();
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

        /* 4. DETAILED DUAL-MODE SPOTLIGHT ENGINE (Header-Safe Clamping + Cross-Page Follow-Me) */
        var activeTourMode = 'whole';
        var tStops = [], tIdx = 0;
        var pausedTour = null;

        function saveCrossTourState(active, idx, planObj){
            try {
                if (!active) sessionStorage.removeItem(CROSS_TOUR_KEY);
                else sessionStorage.setItem(CROSS_TOUR_KEY, JSON.stringify({active:true, idx:idx, plan:planObj}));
            } catch(e){}
        }

        function findBestAnchor(selectorList){
            var sels = String(selectorList || '').split(',').map(function(s){ return s.trim(); }).filter(Boolean);
            sels.push('.ts-hero', '.elementor-widget-heading h1', 'h1', 'h2', '#ts-mega-nav');
            for (var i = 0; i < sels.length; i++) {
                try {
                    var el = document.querySelector(sels[i]);
                    if (!el || el.closest('#ts-guide-backdrop, #ts-tour-overlay, #ts-tour-prompt')) continue;
                    if (el.offsetHeight > 18 && el.offsetWidth > 60) {
                        // Prefer parent card/hero box for compact headings so spotlight frames the section nicely
                        if ((el.tagName === 'H1' || el.tagName === 'H2') && el.parentElement && el.parentElement.offsetHeight < window.innerHeight * 0.55) {
                            return el.parentElement;
                        }
                        return el;
                    }
                } catch(e){}
            }
            return document.getElementById('ts-mega-nav') || document.body;
        }

        function positionTour(){
            if (!overlay.classList.contains('active') || !tStops[tIdx]) return;
            var el = findBestAnchor(tStops[tIdx].selector);
            if (!el) return;
            var r = el.getBoundingClientRect();
            var nav = document.getElementById('ts-mega-nav');
            var isHeaderStop = (el.id === 'ts-mega-nav' || el.id === 'ts-util-bar');
            var minTop = (!isHeaderStop && nav) ? Math.max(8, Math.round(nav.getBoundingClientRect().bottom) + 8) : 8;

            var pad = 6;
            var top = Math.max(minTop, Math.min(window.innerHeight - 70, r.top - pad));
            var left = Math.max(8, r.left - pad);
            var width = Math.min(window.innerWidth - 16, Math.max(120, r.width + pad * 2));
            var maxH = window.innerWidth <= 680 ? window.innerHeight * 0.34 : window.innerHeight * 0.42;
            var height = Math.min(maxH, Math.max(56, r.height + pad * 2));

            spot.style.top = top + 'px';
            spot.style.left = left + 'px';
            spot.style.width = width + 'px';
            spot.style.height = height + 'px';

            var isMob = window.innerWidth <= 680;
            var ch = card.offsetHeight || 300;
            if (isMob) {
                var spotMid = top + height / 2;
                card.style.top = (spotMid < window.innerHeight * 0.44)
                    ? Math.max(minTop, window.innerHeight - ch - 14) + 'px'
                    : (minTop + 'px');
                card.style.left = '12px';
            } else {
                var cw = card.offsetWidth || 436;
                var cardLeft = Math.min(Math.max(14, left + (width - cw) / 2), window.innerWidth - cw - 14);
                var cardTop = (top + height + ch + 20 < window.innerHeight) ? (top + height + 14) : Math.max(minTop, top - ch - 14);
                if (top + height + ch + 20 >= window.innerHeight && top - ch - 14 < minTop) {
                    cardTop = Math.max(minTop, window.innerHeight - ch - 16);
                }
                card.style.left = cardLeft + 'px';
                card.style.top = cardTop + 'px';
            }
        }

        function goToTourStep(idx){
            if (!tStops[idx]) return endTour();
            var st = tStops[idx];
            var targetPath = normPath(st.url || st.path || '/');
            var curPath = normPath(window.location.href);

            if (activeTourMode === 'whole' && targetPath !== curPath) {
                saveCrossTourState(true, idx, {badge: activePlan.badge, tourName: activePlan.tourName, stops: tStops});
                var nxtBtn = document.getElementById('tstcNext');
                if (nxtBtn) nxtBtn.textContent = 'Opening ' + st.pageLabel + '...';
                window.location.href = st.url || (BASE + targetPath);
                return;
            }

            tIdx = idx;
            if (activeTourMode === 'whole') {
                saveCrossTourState(true, tIdx, {badge: activePlan.badge, tourName: activePlan.tourName, stops: tStops});
            }
            var el = findBestAnchor(st.selector);
            if (el && el !== document.body && el.id !== 'ts-mega-nav' && el.id !== 'ts-util-bar') {
                el.scrollIntoView({behavior:'smooth', block:'center'});
            } else if (el && (el.id === 'ts-mega-nav' || el.id === 'ts-util-bar')) {
                window.scrollTo({top:0, behavior:'smooth'});
            }

            document.getElementById('tstcStep').textContent = 'STOP ' + (tIdx + 1) + ' OF ' + tStops.length + ' • ' + String(st.pageLabel || '').toUpperCase();
            document.getElementById('tstcSwitchMode').textContent = (activeTourMode === 'whole') ? 'Switch to Page Dive' : 'Switch to Whole-Site';
            document.getElementById('tstcKicker').textContent = st.kicker || (activeTourMode === 'whole' ? 'WHOLE-WEBSITE GUIDE' : 'ON THIS PAGE');
            document.getElementById('tstcTitle').textContent = st.title;
            document.getElementById('tstcDesc').textContent = st.desc;

            var bulletsEl = document.getElementById('tstcBullets');
            var hl = Array.isArray(st.highlights) && st.highlights.length ? st.highlights : [];
            if (hl.length) {
                bulletsEl.style.display = 'flex';
                bulletsEl.innerHTML = hl.map(function(item){ return '<li>' + String(item).replace(/</g,'&lt;') + '</li>'; }).join('');
            } else {
                bulletsEl.style.display = 'none';
            }

            document.getElementById('tstcWhy').innerHTML = '<strong>Key Takeaway:</strong> ' + String(st.why || '').replace(/</g,'&lt;');
            document.getElementById('tstcProg').style.width = (((tIdx + 1) / tStops.length) * 100) + '%';
            document.getElementById('tstcPrev').disabled = (tIdx === 0);

            var routeWrap = document.getElementById('tstcRoute');
            routeWrap.innerHTML = tStops.map(function(s, i){
                var cls = 'tstc-pill' + (i === tIdx ? ' active' : (i < tIdx ? ' done' : ''));
                return '<button type="button" class="' + cls + '" data-jump="' + i + '">' + (i + 1) + '. ' + s.pageLabel + '</button>';
            }).join('');
            routeWrap.querySelectorAll('.tstc-pill').forEach(function(pBtn){
                pBtn.addEventListener('click', function(){ goToTourStep(parseInt(pBtn.dataset.jump, 10) || 0); });
            });
            var activePill = routeWrap.querySelector('.tstc-pill.active');
            if (activePill && activePill.scrollIntoView) activePill.scrollIntoView({inline:'center', block:'nearest'});

            var nextBtn = document.getElementById('tstcNext');
            if (tIdx === tStops.length - 1) {
                nextBtn.innerHTML = 'Finish Tour &#10003;';
            } else {
                var nxtStop = tStops[tIdx + 1];
                var crossPage = (activeTourMode === 'whole') && (normPath(nxtStop.url || nxtStop.path) !== curPath);
                nextBtn.innerHTML = crossPage ? ('Go to ' + nxtStop.pageLabel + ' &rarr;') : 'Next &rarr;';
            }

            overlay.classList.add('active');
            document.body.classList.add('ts-tour-active');
            positionTour();
            setTimeout(positionTour, 220);
            setTimeout(positionTour, 520);
        }

        function startTour(mode, idx, customPlan){
            hideTourPrompt(true);
            activeTourMode = mode || 'whole';
            if (activeTourMode === 'page') {
                saveCrossTourState(false);
                tStops = getCurrentPageDeepStops();
            } else {
                var src = customPlan || activePlan;
                tStops = (src && Array.isArray(src.stops) && src.stops.length) ? src.stops : buildLocalFallback(diag).stops;
            }
            pausedTour = null;
            var resBtn = document.getElementById('tsAiResumeTour');
            if (resBtn) resBtn.style.display = 'none';
            if (!tStops.length) return;
            goToTourStep(idx || 0);
        }

        function endTour(){
            overlay.classList.remove('active');
            document.body.classList.remove('ts-tour-active');
            saveCrossTourState(false);
        }

        /* 5. AUTO-PROMPT CARD */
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
                tourPrompt.style.setProperty('width', '356px', 'important');
                tourPrompt.style.setProperty('bottom', 'calc(76px + env(safe-area-inset-bottom, 0px))', 'important');
            }
        }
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
        function hideTourPrompt(markSeen){
            if (promptTimer) { clearTimeout(promptTimer); promptTimer = null; }
            if (tourPrompt) {
                tourPrompt.classList.remove('show');
                tourPrompt.style.setProperty('opacity', '0', 'important');
                tourPrompt.style.setProperty('visibility', 'hidden', 'important');
                tourPrompt.style.setProperty('pointer-events', 'none', 'important');
                tourPrompt.style.setProperty('transform', 'translateY(14px) scale(.97)', 'important');
            }
            if (markSeen) { try { sessionStorage.setItem(PROMPT_SEEN_KEY, '1'); } catch(e){} }
        }
        function waitIntroThen(cb){
            var waited = 0;
            function check(){
                var intro = document.getElementById('tsIntroOverlay') || document.querySelector('#ts-intro, #ts-preloader');
                var introVisible = false;
                if (intro) {
                    var cs = window.getComputedStyle(intro);
                    introVisible = (cs.display !== 'none' && cs.visibility !== 'hidden' && parseFloat(cs.opacity || '1') > 0.15);
                }
                if (introVisible && waited < 6000) { waited += 150; promptTimer = setTimeout(check, 150); return; }
                cb();
            }
            promptTimer = setTimeout(check, 400);
        }

        /* 6. CONTEXT-AWARE TECHNO AI WORKSPACE */
        var aiUrl = API_BASE + '/api/concierge';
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
                                '<div class="tsai-kpi-cell"><small>Energy Saved</small><strong style="color:#7EA4BC;">' + c.kwh_range + '</strong></div>' +
                            '</div>' +
                            '<div style="margin-top:8px;display:flex;justify-content:space-between;align-items:center;font-size:11.2px;color:#dbeafe;">' +
                                '<span>Payback: <strong>' + c.payback + '</strong></span>' +
                                '<a href="' + c.url + '" style="color:#fff;font-weight:800;text-decoration:underline;">View Engineering Details &rarr;</a>' +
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
                            cBtn.type = 'button'; cBtn.textContent = 'Stay';
                            cBtn.style.cssText = 'background:#fff;border:1px solid #48826E;color:#065f46;border-radius:6px;padding:3px 8px;font-size:11px;font-weight:800;cursor:pointer;';
                            cBtn.onclick = function(){ clearTimeout(tid); toast.innerHTML = '<span>Cancelled — tap button above anytime.</span>'; };
                            toast.appendChild(cBtn);
                            box.appendChild(toast);
                        }
                    } else if (a.type === 'open_modal') {
                        var mBtn = document.createElement('button');
                        mBtn.type = 'button'; mBtn.className = 'tsai-act-btn';
                        mBtn.innerHTML = 'Open Engineering Consultation &rarr;';
                        mBtn.onclick = function(){ closeModal(); if (typeof tsOpenModal === 'function') tsOpenModal(a.subject || 'Techno AI Consultation'); };
                        actRow.appendChild(mBtn);
                        if (!skipSave) setTimeout(function(){ closeModal(); if (typeof tsOpenModal === 'function') tsOpenModal(a.subject || 'Techno AI Consultation'); }, 700);
                    } else if (a.type === 'start_tour') {
                        if (!skipSave) setTimeout(function(){ closeModal(); setTimeout(function(){ startTour('whole', 0); }, 60); }, 350);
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
                appendMsg('model', 'Welcome! I am **Techno AI**. I can **guide you across the whole site**, **open any division or OEM page**, calculate **CESC / WBSEDCL / APDCL pumping savings**, or connect you directly with our engineers.', [], true);
            } else {
                aiHist.forEach(function(m){ appendMsg(m.role, m.text, m.actions || [], true); });
            }
        }

        async function askTechnoAi(q, stopLabel){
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
                    body:JSON.stringify({
                        messages: aiHist.map(function(x){ return {role:x.role, text:x.text}; }),
                        context: {pathname: window.location.pathname, activeStop: stopLabel || '', utilityHint: activePlan.badge || ''}
                    })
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

        /* 7. WIRE ALL EVENTS */
        fab.addEventListener('click', function(){ hideTourPrompt(false); openModal('ai'); });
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

        document.getElementById('tsModeWholeBtn').addEventListener('click', function(){ previewTourMode = 'whole'; renderTourPreviewList(); });
        document.getElementById('tsModePageBtn').addEventListener('click', function(){ previewTourMode = 'page'; renderTourPreviewList(); });
        document.getElementById('tsHeroLaunchWhole').addEventListener('click', function(){ closeModal(); setTimeout(function(){ startTour('whole', 0); }, 40); });
        document.getElementById('tsHeroLaunchPage').addEventListener('click', function(){ closeModal(); setTimeout(function(){ startTour('page', 0); }, 40); });
        document.getElementById('tsStartTourBtn').addEventListener('click', function(){ closeModal(); setTimeout(function(){ startTour(previewTourMode, 0); }, 40); });

        document.getElementById('tstcSwitchMode').addEventListener('click', function(){
            startTour(activeTourMode === 'whole' ? 'page' : 'whole', 0);
        });
        document.getElementById('tstcClose').addEventListener('click', endTour);
        document.getElementById('tstcPrev').addEventListener('click', function(){ if (tIdx > 0) goToTourStep(tIdx - 1); });
        document.getElementById('tstcNext').addEventListener('click', function(){
            if (tIdx < tStops.length - 1) goToTourStep(tIdx + 1); else endTour();
        });
        document.getElementById('tstcAskAi').addEventListener('click', function(){
            var st = tStops[tIdx];
            pausedTour = {mode: activeTourMode, idx: tIdx};
            overlay.classList.remove('active');
            document.body.classList.remove('ts-tour-active');
            var resBtn = document.getElementById('tsAiResumeTour');
            if (resBtn) resBtn.style.display = 'inline-block';
            openModal('ai');
            if (st && st.askPrompt) askTechnoAi(st.askPrompt, st.title);
        });
        document.getElementById('tsAiResumeTour').addEventListener('click', function(){
            var p = pausedTour || {mode:'whole', idx:0};
            closeModal();
            setTimeout(function(){ startTour(p.mode, p.idx); }, 40);
        });
        document.getElementById('tsGuideDirectCase').addEventListener('click', function(){
            closeModal();
            if (typeof tsOpenModal === 'function') tsOpenModal('Techno AI Guided Consultation');
            else window.location.href = BASE + '/contact-us/';
        });

        document.getElementById('tsPromptStart').addEventListener('click', function(){
            hideTourPrompt(true);
            setTimeout(function(){ startTour('whole', 0); }, 60);
        });
        document.getElementById('tsPromptNever').addEventListener('click', function(){
            try { localStorage.setItem(PROMPT_NEVER_KEY, '1'); } catch(e){}
            hideTourPrompt(false);
        });
        document.getElementById('tsPromptClose').addEventListener('click', function(){ hideTourPrompt(false); });

        if (aiForm) {
            initAiFeed();
            aiForm.addEventListener('submit', function(e){
                e.preventDefault();
                var q = aiInput.value;
                aiInput.value = '';
                askTechnoAi(q, '');
            });
            document.querySelectorAll('#tsAiChips .tsai-chip').forEach(function(ch){
                ch.addEventListener('click', function(){ askTechnoAi(ch.dataset.q, ''); });
            });
            if (aiClear) {
                aiClear.addEventListener('click', function(){
                    aiHist = [];
                    try { sessionStorage.removeItem(aiStoreKey); } catch(e){}
                    initAiFeed();
                });
            }
        }

        window.addEventListener('resize', function(){
            positionTour();
            if (tourPrompt && tourPrompt.classList.contains('show')) applyPromptPosition();
        });
        window.addEventListener('scroll', positionTour, {passive:true});
        document.addEventListener('keydown', function(e){
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                if (backdrop.classList.contains('open')) closeModal(); else openModal('search');
            } else if (e.key === 'Escape') {
                closeModal(); endTour();
            }
        });

        renderRole('plant');
        renderPlanIntoUI();
        renderSearch('');

        /* 8. BOOT: Resume Cross-Page Tour OR Show Personalized Auto-Prompt */
        (function boot(){
            var pending = null;
            try { pending = JSON.parse(sessionStorage.getItem(CROSS_TOUR_KEY) || 'null'); } catch(e){}
            if (pending && pending.active && pending.plan && Array.isArray(pending.plan.stops)) {
                waitIntroThen(function(){ startTour('whole', pending.idx || 0, pending.plan); });
                return;
            }
            var optedOut = false, seenSession = false;
            try {
                optedOut = (localStorage.getItem(PROMPT_NEVER_KEY) === '1');
                seenSession = (sessionStorage.getItem(PROMPT_SEEN_KEY) === '1');
            } catch(e){}
            if (optedOut || seenSession) return;
            waitIntroThen(function(){
                if (backdrop.classList.contains('open') || overlay.classList.contains('active')) return;
                showTourPrompt();
            });
        })();
    })();
    </script>
    <?php
}, 115);

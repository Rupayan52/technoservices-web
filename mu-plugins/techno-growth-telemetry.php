<?php
/**
 * Plugin Name: Techno Services Zero-Lag Growth Telemetry & Autonomous SEO Bridge
 * Description: Non-blocking sendBeacon attribution collector + HMAC-signed WP draft & guarded auto-publish endpoint for Techno AI Growth Swarm.
 */
if (!defined('ABSPATH')) exit;

add_filter('litespeed_optimize_js_excludes', function ($list) {
    $list[] = 'ts-growth-telemetry-js';
    return $list;
});

/* 1. HMAC-Authenticated WordPress Draft & Guarded Auto-Publish Endpoint */
add_action('rest_api_init', function () {
    register_rest_route('ts-agent/v1', '/growth/draft', [
        'methods' => 'POST',
        'permission_callback' => 'ts_agent_verify_hmac',
        'callback' => function (WP_REST_Request $req) {
            $d = $req->get_json_params();
            $title    = sanitize_text_field($d['title'] ?? '');
            $content  = wp_kses_post($d['content'] ?? '');
            $slug     = sanitize_title($d['slug'] ?? $title);
            $status   = (($d['status'] ?? 'draft') === 'publish') ? 'publish' : 'draft';
            $cat_name = sanitize_text_field($d['category'] ?? 'Engineering Insights');

            if (!$title || !$content) {
                return new WP_REST_Response(['ok' => false, 'error' => 'Title and content required'], 400);
            }

            // Server-side compliance enforcement
            $clean = function ($txt) {
                $txt = preg_replace('/\bturnkey(\s+epc)?\b/i', 'Concept to Commissioning', $txt);
                $txt = preg_replace('/select\s+(your\s+)?pump\s+from\s+(the\s+)?curve/i', 'case-specific engineering sizing', $txt);
                return $txt;
            };
            $title   = $clean($title);
            $content = $clean($content);

            // Prevent thin content from ever auto-publishing
            if ($status === 'publish' && str_word_count(wp_strip_all_tags($content)) < 200) {
                $status = 'draft';
            }

            // Resolve or create category
            $cat_ids = [];
            if ($cat_name) {
                $term = term_exists($cat_name, 'category');
                if (!$term) {
                    $term = wp_insert_term($cat_name, 'category');
                }
                if (!is_wp_error($term) && !empty($term['term_id'])) {
                    $cat_ids[] = (int) $term['term_id'];
                }
            }

            $post_arr = [
                'post_title'    => $title,
                'post_name'     => $slug,
                'post_content'  => $content,
                'post_status'   => $status,
                'post_type'     => 'post',
            ];
            if (!empty($cat_ids)) {
                $post_arr['post_category'] = $cat_ids;
            }

            $post_id = wp_insert_post($post_arr, true);
            if (is_wp_error($post_id)) {
                return new WP_REST_Response(['ok' => false, 'error' => $post_id->get_error_message()], 500);
            }

            if ($status === 'publish') {
                if (function_exists('ts_agent_purge_cache')) {
                    ts_agent_purge_cache();
                } else {
                    do_action('litespeed_purge_all');
                }
            }

            return new WP_REST_Response([
                'ok'       => true,
                'status'   => $status,
                'post_id'  => $post_id,
                'post_url' => get_permalink($post_id),
                'edit_url' => admin_url('post.php?post=' . $post_id . '&action=edit'),
            ], 200);
        },
    ]);
});

/* 2. Zero-Lag sendBeacon Marketing & Intent Telemetry Collector */
add_action('wp_footer', function () {
    if (is_admin()) return; ?>
    <script id="ts-growth-telemetry-js" data-no-optimize="1" data-no-defer="1" data-cfasync="false">
    (function(){
        var ENDPOINT = 'https://technoservices-ai.vercel.app/api/telemetry';
        var SID_KEY = 'ts_tel_sid_v1';
        var UTM_KEY = 'ts_tel_utm_v1';

        function getSid(){
            try {
                var s = sessionStorage.getItem(SID_KEY);
                if (!s) {
                    s = 's_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 8);
                    sessionStorage.setItem(SID_KEY, s);
                }
                return s;
            } catch(e){ return 'anon'; }
        }

        function getAttribution(){
            var a = {utmSource:'', utmMedium:'', utmCampaign:'', utmTerm:'', gclid:'', liFatId:''};
            try { a = Object.assign(a, JSON.parse(sessionStorage.getItem(UTM_KEY) || '{}')); } catch(e){}
            var qs = new URLSearchParams(window.location.search || '');
            var changed = false;
            [['utm_source','utmSource'],['utm_medium','utmMedium'],['utm_campaign','utmCampaign'],['utm_term','utmTerm'],['gclid','gclid'],['li_fat_id','liFatId']].forEach(function(pair){
                var v = qs.get(pair[0]);
                if (v) { a[pair[1]] = v.slice(0, 140); changed = true; }
            });
            if (changed) { try { sessionStorage.setItem(UTM_KEY, JSON.stringify(a)); } catch(e){} }
            return a;
        }

        var sid = getSid();
        var attr = getAttribution();
        var deviceType = window.innerWidth <= 768 ? 'mobile' : 'desktop';

        function emit(eventType, payload){
            var body = JSON.stringify({
                sessionId: sid,
                eventType: eventType,
                pagePath: window.location.pathname || '/',
                referrer: (document.referrer || '').slice(0, 200),
                utmSource: attr.utmSource,
                utmMedium: attr.utmMedium,
                utmCampaign: attr.utmCampaign,
                utmTerm: attr.utmTerm,
                gclid: attr.gclid,
                liFatId: attr.liFatId,
                deviceType: deviceType,
                payload: payload || {}
            });
            try {
                if (navigator.sendBeacon) {
                    navigator.sendBeacon(ENDPOINT, new Blob([body], {type: 'text/plain;charset=UTF-8'}));
                } else {
                    fetch(ENDPOINT, {method:'POST', body:body, keepalive:true}).catch(function(){});
                }
            } catch(e){}
        }

        emit('page_view', {title: (document.title || '').slice(0, 90)});

        document.addEventListener('click', function(e){
            var t = e.target && e.target.closest ? e.target : null;
            if (!t) return;
            var oem = t.closest('.tslm-oem-card');
            if (oem) {
                var img = oem.querySelector('img');
                emit('oem_click', {oem: img ? img.alt : (oem.textContent || '').trim().slice(0, 40)});
                return;
            }
            if (t.closest('#ts-guide-fab')) { emit('ai_opened', {}); return; }
            if (t.closest('#tsPromptStart')) { emit('ai_tour_started', {via:'auto_prompt'}); return; }
            if (t.closest('.tsmn-cta, #tsGuideDirectCase, [onclick*="tsOpenModal"]')) {
                emit('lead_modal_open', {label: (t.textContent || '').trim().slice(0, 50)});
                return;
            }
            var tel = t.closest('a[href^="tel:"]');
            if (tel) { emit('phone_click', {href: tel.getAttribute('href')}); }
        }, {passive:true});

        var auditSent = false;
        document.addEventListener('input', function(e){
            if (auditSent) return;
            if (e.target && e.target.closest && e.target.closest('#ts-regional-audit-sim')) {
                auditSent = true;
                setTimeout(function(){
                    var sim = document.getElementById('ts-regional-audit-sim');
                    var inp = sim ? sim.querySelector('input[type="range"], input[type="number"]') : null;
                    emit('audit_sim_run', {kw: inp ? inp.value : ''});
                }, 1500);
            }
        }, {passive:true});
    })();
    </script>
    <?php
}, 120);

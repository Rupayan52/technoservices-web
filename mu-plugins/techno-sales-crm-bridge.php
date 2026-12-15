<?php
/**
 * Plugin Name: Techno Services Website-to-Sales CRM Auto-Sync Bridge
 * Description: Non-invasively mirrors submitted lead modal & 7-OEM engineering suite enquiries to the Vercel /sales Neon CRM via zero-lag sendBeacon.
 */
if (!defined('ABSPATH')) exit;

add_filter('litespeed_optimize_js_excludes', function ($list) {
    $list[] = 'ts-sales-crm-bridge-js';
    return $list;
});

add_action('wp_footer', function () {
    if (is_admin()) return; ?>
    <script id="ts-sales-crm-bridge-js" data-no-optimize="1" data-no-defer="1" data-cfasync="false">
    (function(){
        var CRM_ENDPOINT = 'https://technoservices-ai.vercel.app/api/sales/web-lead';
        var lastSubject = '';
        var lastSentKey = '';
        var lastSentTs = 0;

        function wrapModal(){
            if (typeof window.tsOpenModal === 'function' && !window.tsOpenModal.__tsCrmWrapped) {
                var orig = window.tsOpenModal;
                var wrapped = function(ctx){
                    if (ctx) lastSubject = String(ctx).slice(0, 180);
                    return orig.apply(this, arguments);
                };
                wrapped.__tsCrmWrapped = true;
                window.tsOpenModal = wrapped;
            }
        }
        wrapModal();
        document.addEventListener('DOMContentLoaded', wrapModal);
        setTimeout(wrapModal, 1200);

        function valByHints(form, hints){
            var fields = form.querySelectorAll('input, textarea, select');
            for (var i = 0; i < fields.length; i++) {
                var el = fields[i];
                if (el.type === 'hidden' || el.type === 'submit' || el.type === 'button') continue;
                var hay = ((el.name || '') + ' ' + (el.id || '') + ' ' + (el.placeholder || '') + ' ' + (el.type || '')).toLowerCase();
                for (var h = 0; h < hints.length; h++) {
                    if (hay.indexOf(hints[h]) !== -1 && (el.value || '').trim()) {
                        return String(el.value).trim();
                    }
                }
            }
            return '';
        }

        function getUtms(){
            try { return JSON.parse(sessionStorage.getItem('ts_tel_utm_v1') || '{}'); } catch(e){ return {}; }
        }

        function dispatchToCrm(form){
            var email = valByHints(form, ['email', 'mail']);
            var phone = valByHints(form, ['phone', 'tel', 'mobile', 'whatsapp', 'contact']);
            if (!email && !phone) return;

            var name = valByHints(form, ['name', 'person', 'your-name']);
            var company = valByHints(form, ['company', 'org', 'firm', 'plant']);
            var subj = valByHints(form, ['subject', 'topic', 'service', 'product']) || lastSubject || (document.title || 'Website Enquiry').slice(0, 120);
            var msg = valByHints(form, ['message', 'detail', 'requirement', 'notes', 'comment', 'textarea']);

            var key = (email + '|' + phone + '|' + subj).toLowerCase();
            var now = Date.now();
            if (key === lastSentKey && (now - lastSentTs) < 15000) return;
            lastSentKey = key;
            lastSentTs = now;

            var utm = getUtms();
            var payload = JSON.stringify({
                companyName: company,
                contactName: name,
                contactEmail: email,
                contactPhone: phone,
                subject: subj,
                message: msg,
                pagePath: window.location.pathname || '/',
                utmSource: utm.utmSource || '',
                utmCampaign: utm.utmCampaign || '',
                sendPing: true
            });

            try {
                if (navigator.sendBeacon) {
                    navigator.sendBeacon(CRM_ENDPOINT, new Blob([payload], { type: 'text/plain;charset=UTF-8' }));
                } else {
                    fetch(CRM_ENDPOINT, { method: 'POST', body: payload, keepalive: true }).catch(function(){});
                }
            } catch(e){}
        }

        document.addEventListener('submit', function(e){
            var form = e.target;
            if (!form || form.tagName !== 'FORM') return;
            if (form.querySelector('input[type="password"]')) return;
            dispatchToCrm(form);
        }, true);
    })();
    </script>
<?php }, 135);

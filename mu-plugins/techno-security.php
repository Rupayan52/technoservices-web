<?php
/**
 * Plugin Name: Techno Services Enterprise Security & WAF
 * Description: Application-layer WAF, brute-force login lockout, REST user enumeration block, author scan block, security headers, and WP hardening.
 */

if (!defined('ABSPATH')) exit;

// 1. Security Headers (Fallback for dynamic/uncached PHP responses)
add_action('send_headers', function () {
    if (headers_sent()) return;
    header_remove('X-Powered-By');
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=()');
    header('X-XSS-Protection: 1; mode=block');
    header('Cross-Origin-Opener-Policy: same-origin-allow-popups');
});

// 2. Strip WordPress Version & Recon Metadata
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
add_filter('the_generator', '__return_empty_string');

// 3. Disable XML-RPC & Pingbacks Completely
add_filter('xmlrpc_enabled', '__return_false');
add_filter('wp_headers', function ($headers) {
    unset($headers['X-Pingback']);
    return $headers;
});

// 4. Block Unauthenticated REST API User Enumeration (/wp-json/wp/v2/users)
add_filter('rest_endpoints', function ($endpoints) {
    if (!is_user_logged_in()) {
        if (isset($endpoints['/wp/v2/users'])) unset($endpoints['/wp/v2/users']);
        if (isset($endpoints['/wp/v2/users/(?P<id>[\d]+)'])) unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});

// 5. Block /?author=N Username Enumeration Scans
add_action('init', function () {
    if (!is_admin() && isset($_GET['author']) && preg_match('/^\d+$/', (string) $_GET['author'])) {
        status_header(403);
        header('Content-Type: text/plain');
        exit('403 Forbidden');
    }
}, 1);

// 6. Lightweight Application WAF (Blocks SQLi, XSS, LFI on Public Requests)
add_action('init', function () {
    if (is_admin() || (defined('DOING_CRON') && DOING_CRON)) return;
    $uri = isset($_SERVER['REQUEST_URI']) ? urldecode($_SERVER['REQUEST_URI']) : '';
    $qs  = isset($_SERVER['QUERY_STRING']) ? urldecode($_SERVER['QUERY_STRING']) : '';
    $payload = $uri . ' ' . $qs;

    $patterns = [
        '/(\%27|\'|\-\-|\/\*|\*\/)\s*(union|select|insert|drop|update|delete|concat|benchmark|sleep)\b/i',
        '/\bunion\s+(all\s+)?select\b/i',
        '/<script\b[^>]*>|javascript:|onerror\s*=|onload\s*=/i',
        '/(\.\.\/|\.\.\\\\|\/etc\/passwd|proc\/self\/environ|php:\/\/input|base64_decode\s*\()/i'
    ];

    foreach ($patterns as $rx) {
        if (preg_match($rx, $payload)) {
            status_header(403);
            header('Content-Type: text/plain');
            exit('403 Forbidden — Blocked by Techno Services WAF');
        }
    }
}, 0);

// 7. Brute-Force Login Protection (5 failed attempts -> 30-min IP Lockout)
function ts_sec_client_ip() {
    $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '0.0.0.0';
    return preg_replace('/[^0-9a-fA-F:.,]/', '', $ip);
}

add_filter('authenticate', function ($user, $username, $password) {
    if (empty($username) && empty($password)) return $user;
    $key = 'ts_bf_' . md5(ts_sec_client_ip());
    $attempts = (int) get_transient($key);
    if ($attempts >= 5) {
        return new WP_Error(
            'ts_locked_out',
            '<strong>Security Lockout:</strong> Too many failed login attempts. Please wait 30 minutes before trying again.'
        );
    }
    return $user;
}, 30, 3);

add_action('wp_login_failed', function () {
    $key = 'ts_bf_' . md5(ts_sec_client_ip());
    $attempts = (int) get_transient($key) + 1;
    set_transient($key, $attempts, 30 * MINUTE_IN_SECONDS);
});

add_action('wp_login', function () {
    delete_transient('ts_bf_' . md5(ts_sec_client_ip()));
});

// 8. Generic Login Errors (Never confirm if username exists)
add_filter('login_errors', function () {
    return 'Invalid credentials. Please verify your username and password.';
});

// 9. Strip WordPress core/plugin ?ver= query strings on public asset URLs
function ts_sec_strip_asset_ver($src) {
    if (!is_admin() && is_string($src) && strpos($src, 'ver=') !== false) {
        return remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src', 'ts_sec_strip_asset_ver', 9999);
add_filter('script_loader_src', 'ts_sec_strip_asset_ver', 9999);

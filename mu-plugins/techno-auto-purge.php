<?php
/**
 * Plugin Name: Techno Services Auto-Purge LiteSpeed Cache on Deploy
 * Description: Automatically flushes LiteSpeed Cache + PHP OPcache whenever any MU-plugin changes, with an uncached REST trigger for FTP deploys.
 */

if (!defined('ABSPATH')) exit;

function ts_mu_plugins_fingerprint() {
    $files = glob(WPMU_PLUGIN_DIR . '/*.php');
    if (!$files) return '';
    sort($files);
    $sig = [];
    foreach ($files as $f) {
        $sig[] = basename($f) . ':' . @filemtime($f) . ':' . @filesize($f);
    }
    return md5(implode('|', $sig));
}

function ts_execute_litespeed_purge($reason = 'mu-deploy') {
    if (function_exists('opcache_reset')) {
        @opcache_reset();
    }
    if (class_exists('\LiteSpeed\Purge')) {
        \LiteSpeed\Purge::purge_all($reason);
    }
    do_action('litespeed_purge_all', $reason);
    if (!headers_sent()) {
        header('X-LiteSpeed-Purge: *');
    }
}

function ts_maybe_purge_on_mu_change($force = false) {
    $current = ts_mu_plugins_fingerprint();
    $saved   = (string) get_option('ts_mu_deploy_hash', '');

    if ($force || ($current !== '' && $current !== $saved)) {
        update_option('ts_mu_deploy_hash', $current, true);
        ts_execute_litespeed_purge($force ? 'admin-force' : 'mu-plugin-updated');
        return ['purged' => true, 'reason' => $force ? 'force' : 'mu-changed', 'hash' => $current];
    }
    return ['purged' => false, 'reason' => 'unchanged', 'hash' => $current];
}

add_action('init', function () {
    $force = !empty($_GET['ts_force_purge']) && current_user_can('manage_options');
    ts_maybe_purge_on_mu_change($force);
}, 1);

add_action('rest_api_init', function () {
    register_rest_route('ts/v1', '/sync-cache', [
        'methods'             => ['GET', 'POST'],
        'permission_callback' => function ($request) {
            if (current_user_can('manage_options')) return true;
            if (function_exists('ts_agent_verify_hmac') && ts_agent_verify_hmac($request) === true) return true;
            return new WP_Error('ts_forbidden', 'Authorized admin or HMAC signature required.', ['status' => 403]);
        },
        'callback'            => function ($request) {
            $force = !empty($request->get_param('force')) && current_user_can('manage_options');
            $res = ts_maybe_purge_on_mu_change($force);
            $response = rest_ensure_response($res);
            if (!empty($res['purged'])) {
                $response->header('X-LiteSpeed-Purge', '*');
            }
            return $response;
        },
    ]);
});

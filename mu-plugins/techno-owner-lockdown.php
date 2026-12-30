<?php
/**
 * Plugin Name: Techno Services Owner-Only Lockdown & Integrity Guard
 * Description: Restricts all website logins, modifications, file changes, and admin privileges exclusively to Rupayan52 (ID 10), with self-healing database protection and SHA-256 tamper detection.
 */

if (!defined('ABSPATH')) exit;

define('TS_OWNER_ID', 10);
define('TS_OWNER_LOGIN', 'Rupayan52');
define('TS_OWNER_EMAIL', 'bandyopadhyayrupayan@gmail.com');

if (!defined('DISALLOW_FILE_EDIT')) {
    define('DISALLOW_FILE_EDIT', true);
}

// Helper: verify if current user is the sole authorized owner
function ts_is_verified_owner($user = null) {
    if ($user === null) {
        if (!function_exists('wp_get_current_user')) return false;
        $user = wp_get_current_user();
    }
    if (!($user instanceof WP_User) || !$user->exists()) return false;
    return ((int) $user->ID === TS_OWNER_ID && $user->user_login === TS_OWNER_LOGIN);
}

// 1. Block non-owner logins at authentication
add_filter('wp_authenticate_user', function ($user) {
    if ($user instanceof WP_User && !ts_is_verified_owner($user)) {
        return new WP_Error(
            'ts_owner_lockdown',
            '<strong>Security Lockdown:</strong> Access is restricted exclusively to the verified Website Owner.'
        );
    }
    return $user;
}, 9999);

// 2. Immediately terminate any active session not belonging to Rupayan52
add_action('init', function () {
    if (function_exists('is_user_logged_in') && is_user_logged_in() && !ts_is_verified_owner()) {
        $bad_id = get_current_user_id();
        if (class_exists('WP_Session_Tokens')) {
            WP_Session_Tokens::get_instance($bad_id)->destroy_all();
        }
        wp_clear_auth_cookie();
        wp_die('Unauthorized session terminated by Owner Lockdown.', '403 Forbidden', ['response' => 403]);
    }
}, 1);

// 3. Self-Healing Guard: auto-delete any unauthorized user created in DB
function ts_purge_unauthorized_users() {
    if (!function_exists('get_users')) return;
    require_once ABSPATH . 'wp-admin/includes/user.php';
    foreach (get_users() as $u) {
        if ((int) $u->ID !== TS_OWNER_ID || $u->user_login !== TS_OWNER_LOGIN) {
            if (class_exists('WP_Session_Tokens')) {
                WP_Session_Tokens::get_instance($u->ID)->destroy_all();
            }
            wp_delete_user($u->ID, TS_OWNER_ID);
        }
    }
}
add_action('admin_init', 'ts_purge_unauthorized_users', 1);
add_action('user_register', function ($user_id) {
    if ((int) $user_id !== TS_OWNER_ID) {
        ts_purge_unauthorized_users();
    }
}, 1);
add_action('set_user_role', function ($user_id) {
    if ((int) $user_id !== TS_OWNER_ID) {
        ts_purge_unauthorized_users();
    }
}, 1);

// 4. Lock admin_email, registration & default role permanently
add_filter('pre_update_option_admin_email', function () { return TS_OWNER_EMAIL; }, 9999);
add_filter('pre_update_option_new_admin_email', function () { return TS_OWNER_EMAIL; }, 9999);
add_filter('pre_option_users_can_register', function () { return '0'; }, 9999);
add_filter('pre_option_default_role', function () { return 'subscriber'; }, 9999);

// 5. Block plugin/theme file modifications & write capabilities for non-owners
add_filter('file_mod_allowed', function () {
    return ts_is_verified_owner();
}, 9999);

add_filter('user_has_cap', function ($allcaps, $caps, $args, $user) {
    if (!ts_is_verified_owner($user)) {
        $blocked = [
            'edit_posts', 'edit_others_posts', 'publish_posts', 'delete_posts',
            'edit_pages', 'edit_others_pages', 'publish_pages', 'delete_pages',
            'manage_options', 'install_plugins', 'activate_plugins', 'update_plugins', 'delete_plugins',
            'install_themes', 'switch_themes', 'edit_themes', 'edit_theme_options', 'edit_files',
            'unfiltered_html', 'create_users', 'delete_users', 'edit_users', 'promote_users', 'upload_files'
        ];
        foreach ($blocked as $cap) {
            $allcaps[$cap] = false;
        }
    }
    return $allcaps;
}, 9999, 4);

// 6. Disable XML-RPC, Application Passwords & unauthorized REST API mutations
add_filter('xmlrpc_enabled', '__return_false', 9999);
add_filter('wp_is_application_passwords_available', '__return_false', 9999);

add_filter('rest_authentication_errors', function ($result) {
    if (!empty($result)) return $result;
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $route  = $_SERVER['REQUEST_URI'] ?? '';
    // Allow public read-only requests and Contact Form 7 public submissions
    if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) return $result;
    $path = (string) parse_url($route, PHP_URL_PATH);
    if (strpos($path, '/wp-json/contact-form-7/') === 0) return $result;
    if (strpos($path, '/wp-json/ts-agent/v1/') === 0) return $result;
    if (!ts_is_verified_owner()) {
        return new WP_Error('ts_rest_locked', 'REST API writes are restricted to the Website Owner.', ['status' => 403]);
    }
    return $result;
}, 9999);

// 7. SHA-256 Integrity Monitor for mu-plugins & wp-config.php
function ts_compute_integrity_hashes() {
    $hashes = [];
    $cfg = ABSPATH . 'wp-config.php';
    if (file_exists($cfg)) {
        $hashes['wp-config.php'] = hash_file('sha256', $cfg);
    }
    foreach (glob(WPMU_PLUGIN_DIR . '/*.php') ?: [] as $file) {
        $hashes['mu-plugins/' . basename($file)] = hash_file('sha256', $file);
    }
    return $hashes;
}

// Sync baseline automatically on authorized deploy purge or manual owner reset
add_action('init', function () {
    $is_manual_sync = (is_admin() && ts_is_verified_owner() && isset($_GET['ts_sync_integrity']) && check_admin_referer('ts_sync_integrity'));
    if ($is_manual_sync) {
        update_option('ts_integrity_baseline', ts_compute_integrity_hashes(), false);
    }
}, 2);

add_action('admin_notices', function () {
    if (!ts_is_verified_owner()) return;
    $baseline = get_option('ts_integrity_baseline');
    $current  = ts_compute_integrity_hashes();
    if (!is_array($baseline) || empty($baseline)) {
        update_option('ts_integrity_baseline', $current, false);
        return;
    }
    $alerts = [];
    foreach ($current as $path => $hash) {
        if (!isset($baseline[$path])) {
            $alerts[] = "Unauthorized new file detected: <code>" . esc_html($path) . "</code>";
        } elseif (!hash_equals($baseline[$path], $hash)) {
            $alerts[] = "Modified outside deploy.sh: <code>" . esc_html($path) . "</code>";
        }
    }
    if (!empty($alerts)) {
        $sync_url = wp_nonce_url(admin_url('?ts_sync_integrity=1'), 'ts_sync_integrity');
        echo '<div class="notice notice-error" style="border-left-width:5px;padding:12px 16px;">';
        echo '<strong>SECURITY ALERT — Server File Tampering Detected:</strong><ul style="margin:6px 0 8px 18px;">';
        foreach ($alerts as $a) echo "<li>$a</li>";
        echo '</ul><a class="button button-secondary" href="' . esc_url($sync_url) . '">Approve Current Files &amp; Update Baseline</a></div>';
    }
});

add_action('ts_owner_resync_integrity', function () {
    update_option('ts_integrity_baseline', ts_compute_integrity_hashes(), false);
});

add_action('ts_agent_authorized_deploy_sync', function () {
    update_option('ts_integrity_baseline', ts_compute_integrity_hashes(), false);
});

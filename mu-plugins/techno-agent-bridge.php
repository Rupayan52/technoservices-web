<?php
/**
 * Plugin Name: Techno Services AI Agent Execution Bridge (HMAC-SHA256)
 * Description: Private, cryptographically signed backend API allowing the authorized Techno Services AI Operator to inspect, update, stage/apply mu-plugins, upload media, purge cache, and roll back changes with compliance guardrails.
 */
if (!defined('ABSPATH')) exit;

define('TS_AGENT_VAULT_DIR', WP_CONTENT_DIR . '/ts-agent-vault');
define('TS_AGENT_SNAP_DIR',  TS_AGENT_VAULT_DIR . '/snapshots');
define('TS_AGENT_IMMUTABLE', ['techno-owner-lockdown.php', 'techno-agent-bridge.php']);

function ts_agent_get_secret() {
    $path = TS_AGENT_VAULT_DIR . '/secret.key';
    if (!is_readable($path)) return '';
    return trim((string) file_get_contents($path));
}

function ts_agent_verify_hmac(WP_REST_Request $req) {
    $secret = ts_agent_get_secret();
    if (strlen($secret) < 32) {
        return new WP_Error('ts_vault_missing', 'Agent secret vault not configured.', ['status' => 503]);
    }
    $ts  = (string) $req->get_header('x-ts-timestamp');
    $sig = (string) $req->get_header('x-ts-signature');
    if (!$ts || !$sig || !ctype_digit($ts)) {
        return new WP_Error('ts_auth_missing', 'Missing or malformed HMAC headers.', ['status' => 401]);
    }
    if (abs(time() - (int) $ts) > 60) {
        return new WP_Error('ts_auth_expired', 'Timestamp outside 60-second anti-replay window.', ['status' => 401]);
    }
    $method  = strtoupper($req->get_method());
    $route   = $req->get_route(); // e.g. /ts-agent/v1/health
    $body    = (string) $req->get_body();
    $payload = $ts . "\n" . $method . "\n" . $route . "\n" . $body;
    $expected = hash_hmac('sha256', $payload, $secret);
    if (!hash_equals($expected, strtolower($sig))) {
        return new WP_Error('ts_auth_invalid', 'Invalid HMAC signature.', ['status' => 403]);
    }
    return true;
}

function ts_agent_audit($action, $target, $status, $meta = []) {
    if (!is_dir(TS_AGENT_VAULT_DIR)) @mkdir(TS_AGENT_VAULT_DIR, 0750, true);
    $entry = [
        'ts'     => gmdate('c'),
        'action' => $action,
        'target' => $target,
        'status' => $status,
        'meta'   => $meta,
    ];
    @file_put_contents(TS_AGENT_VAULT_DIR . '/audit.jsonl', wp_json_encode($entry, JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND | LOCK_EX);
}

function ts_agent_save_snapshot($type, $target, $data) {
    if (!is_dir(TS_AGENT_SNAP_DIR)) @mkdir(TS_AGENT_SNAP_DIR, 0750, true);
    $id = 'snap_' . gmdate('Ymd_His') . '_' . substr(bin2hex(random_bytes(4)), 0, 8);
    $payload = [
        'id'         => $id,
        'created_at' => gmdate('c'),
        'type'       => $type,
        'target'     => $target,
        'data'       => $data,
    ];
    file_put_contents(TS_AGENT_SNAP_DIR . '/' . $id . '.json', wp_json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    // Retain latest 50 snapshots
    $all = glob(TS_AGENT_SNAP_DIR . '/snap_*.json');
    if ($all && count($all) > 50) {
        sort($all);
        foreach (array_slice($all, 0, count($all) - 50) as $old) @unlink($old);
    }
    return $id;
}

function ts_agent_check_compliance($text) {
    $violations = [];
    if (preg_match('/\bturnkey\b/i', $text)) {
        $violations[] = 'Prohibited term "Turnkey" / "Turnkey EPC" detected. Use "Concept to Commissioning" or "Customized Engineering Solutions".';
    }
    if (preg_match('/select\s+(your\s+)?pump\s+from\s+(the\s+)?curve/i', $text)) {
        $violations[] = 'Self-selection from pump curves is prohibited. Route clients to case-specific engineering consultation.';
    }
    return $violations;
}

function ts_agent_purge_cache() {
    if (function_exists('opcache_reset')) {
        @opcache_reset();
    }
    if (class_exists('\\LiteSpeed\\Purge')) {
        \\LiteSpeed\\Purge::purge_all('ts-agent-hmac');
    }
    if (has_action('litespeed_purge_all')) {
        do_action('litespeed_purge_all');
    }
    if (function_exists('wp_cache_flush')) {
        wp_cache_flush();
    }
    do_action('ts_agent_authorized_deploy_sync');
    return true;
}

function ts_agent_validate_php_syntax($code) {
    if (strpos(ltrim($code), '<?php') !== 0) {
        return 'PHP file must start with <?php.';
    }
    try {
        token_get_all($code, TOKEN_PARSE);
        return true;
    } catch (\ParseError $e) {
        return 'PHP ParseError on line ' . $e->getLine() . ': ' . $e->getMessage();
    } catch (\Throwable $e) {
        return 'PHP Validation Error: ' . $e->getMessage();
    }
}

add_action('rest_api_init', function () {
    $ns = 'ts-agent/v1';

    // 1. Health & Full Site Inventory
    register_rest_route($ns, '/health', [
        'methods'             => 'GET',
        'permission_callback' => 'ts_agent_verify_hmac',
        'callback'            => function () {
            $mu_files = array_map('basename', glob(WPMU_PLUGIN_DIR . '/*.php') ?: []);
            $pages = get_posts(['post_type' => 'page', 'post_status' => ['publish', 'draft'], 'numberposts' => 80, 'orderby' => 'menu_order', 'order' => 'ASC']);
            $page_list = array_map(function ($p) {
                return ['id' => $p->ID, 'slug' => $p->post_name, 'title' => $p->post_title, 'status' => $p->post_status, 'url' => get_permalink($p->ID)];
            }, $pages);
            return [
                'ok'           => true,
                'wp_version'   => get_bloginfo('version'),
                'php_version'  => PHP_VERSION,
                'site_url'     => home_url('/'),
                'mu_plugins'   => $mu_files,
                'pages_count'  => count($page_list),
                'pages'        => $page_list,
                'immutable'    => TS_AGENT_IMMUTABLE,
            ];
        },
    ]);

    // 2. Read Single Page by Slug or ID
    register_rest_route($ns, '/page/(?P<key>[a-zA-Z0-9_-]+)', [
        'methods'             => 'GET',
        'permission_callback' => 'ts_agent_verify_hmac',
        'callback'            => function (WP_REST_Request $req) {
            $key = $req->get_param('key');
            $post = ctype_digit($key) ? get_post((int) $key) : get_page_by_path($key);
            if (!$post) return new WP_Error('not_found', 'Page not found.', ['status' => 404]);
            return [
                'id'      => $post->ID,
                'slug'    => $post->post_name,
                'title'   => $post->post_title,
                'status'  => $post->post_status,
                'url'     => get_permalink($post->ID),
                'content' => $post->post_content,
            ];
        },
    ]);

    // 3. Update Page Content/Title (Auto-Snapshot + Compliance Guardrail + Cache Purge)
    register_rest_route($ns, '/page/update', [
        'methods'             => 'POST',
        'permission_callback' => 'ts_agent_verify_hmac',
        'callback'            => function (WP_REST_Request $req) {
            $p = $req->get_json_params();
            $slug = sanitize_title($p['slug'] ?? '');
            $id   = isset($p['id']) ? (int) $p['id'] : 0;
            $post = $id ? get_post($id) : ($slug ? get_page_by_path($slug) : null);
            if (!$post) return new WP_Error('not_found', 'Target page not found.', ['status' => 404]);

            $new_title   = isset($p['title']) ? sanitize_text_field($p['title']) : $post->post_title;
            $new_content = isset($p['content']) ? (string) $p['content'] : $post->post_content;

            $violations = ts_agent_check_compliance($new_title . "\n" . $new_content);
            if ($violations) {
                ts_agent_audit('page_update', $post->post_name, 'blocked_compliance', ['violations' => $violations]);
                return new WP_Error('compliance_blocked', implode(' ', $violations), ['status' => 422]);
            }

            $snap_id = ts_agent_save_snapshot('page', $post->post_name, [
                'ID'           => $post->ID,
                'post_title'   => $post->post_title,
                'post_content' => $post->post_content,
            ]);

            $res = wp_update_post([
                'ID'           => $post->ID,
                'post_title'   => $new_title,
                'post_content' => $new_content,
            ], true);
            if (is_wp_error($res)) return $res;

            ts_agent_purge_cache();
            ts_agent_audit('page_update', $post->post_name, 'ok', ['snapshot_id' => $snap_id]);
            return ['ok' => true, 'page_id' => $post->ID, 'slug' => $post->post_name, 'snapshot_id' => $snap_id, 'url' => get_permalink($post->ID)];
        },
    ]);

    // 4. Read an mu-plugin file
    register_rest_route($ns, '/plugin/(?P<file>[a-zA-Z0-9_-]+\.php)', [
        'methods'             => 'GET',
        'permission_callback' => 'ts_agent_verify_hmac',
        'callback'            => function (WP_REST_Request $req) {
            $fname = basename($req->get_param('file'));
            $path  = WPMU_PLUGIN_DIR . '/' . $fname;
            if (!is_readable($path)) return new WP_Error('not_found', 'mu-plugin not found.', ['status' => 404]);
            return ['file' => $fname, 'sha256' => hash_file('sha256', $path), 'code' => file_get_contents($path)];
        },
    ]);

    // 5. Apply an Approved mu-plugin Update (Hybrid Mode: Validates PHP Syntax + Compliance + Snapshot)
    register_rest_route($ns, '/plugin/apply', [
        'methods'             => 'POST',
        'permission_callback' => 'ts_agent_verify_hmac',
        'callback'            => function (WP_REST_Request $req) {
            $p = $req->get_json_params();
            $fname = basename((string) ($p['file'] ?? ''));
            $code  = (string) ($p['code'] ?? '');
            if (!preg_match('/^[a-zA-Z0-9_-]+\.php$/', $fname)) {
                return new WP_Error('invalid_filename', 'Invalid plugin filename.', ['status' => 400]);
            }
            if (in_array($fname, TS_AGENT_IMMUTABLE, true)) {
                return new WP_Error('immutable_file', 'Security core files cannot be modified via Agent API.', ['status' => 403]);
            }
            $violations = ts_agent_check_compliance($code);
            if ($violations) {
                ts_agent_audit('plugin_apply', $fname, 'blocked_compliance', ['violations' => $violations]);
                return new WP_Error('compliance_blocked', implode(' ', $violations), ['status' => 422]);
            }
            $syntax = ts_agent_validate_php_syntax($code);
            if ($syntax !== true) {
                ts_agent_audit('plugin_apply', $fname, 'blocked_syntax', ['error' => $syntax]);
                return new WP_Error('php_syntax_error', $syntax, ['status' => 422]);
            }

            $path = WPMU_PLUGIN_DIR . '/' . $fname;
            $prev = is_readable($path) ? file_get_contents($path) : null;
            $snap_id = ts_agent_save_snapshot('mu_plugin', $fname, ['existed' => ($prev !== null), 'code' => $prev]);

            $ok = file_put_contents($path, str_replace("\r\n", "\n", $code), LOCK_EX);
            if ($ok === false) return new WP_Error('write_failed', 'Could not write mu-plugin file.', ['status' => 500]);

            // Trigger optional integrity baseline re-sync hook for techno-owner-lockdown.php
            do_action('ts_owner_resync_integrity');
            ts_agent_purge_cache();
            ts_agent_audit('plugin_apply', $fname, 'ok', ['snapshot_id' => $snap_id, 'bytes' => $ok]);
            return ['ok' => true, 'file' => $fname, 'sha256' => hash_file('sha256', $path), 'snapshot_id' => $snap_id];
        },
    ]);

    // 6. Upload Optimized Media / Brochures (PNG, JPG, WebP, SVG, PDF)
    register_rest_route($ns, '/media/upload', [
        'methods'             => 'POST',
        'permission_callback' => 'ts_agent_verify_hmac',
        'callback'            => function (WP_REST_Request $req) {
            $p = $req->get_json_params();
            $fname = sanitize_file_name((string) ($p['filename'] ?? ''));
            $b64   = (string) ($p['base64'] ?? '');
            $ext   = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
            if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'pdf', 'svg'], true)) {
                return new WP_Error('bad_ext', 'Allowed extensions: png, jpg, jpeg, webp, pdf, svg.', ['status' => 400]);
            }
            $raw = base64_decode($b64, true);
            if ($raw === false || strlen($raw) < 32 || strlen($raw) > 15 * 1024 * 1024) {
                return new WP_Error('bad_payload', 'Invalid or oversized base64 file (max 15 MB).', ['status' => 400]);
            }
            $dir = WP_CONTENT_DIR . '/uploads/ts-agent';
            if (!is_dir($dir)) wp_mkdir_p($dir);
            $dest = $dir . '/' . $fname;
            file_put_contents($dest, $raw);
            $url = content_url('uploads/ts-agent/' . $fname);
            ts_agent_purge_cache();
            ts_agent_audit('media_upload', $fname, 'ok', ['bytes' => strlen($raw), 'url' => $url]);
            return ['ok' => true, 'filename' => $fname, 'url' => $url, 'bytes' => strlen($raw)];
        },
    ]);

    // 7. 1-Click Rollback Any Snapshot (Page or mu-plugin)
    register_rest_route($ns, '/rollback', [
        'methods'             => 'POST',
        'permission_callback' => 'ts_agent_verify_hmac',
        'callback'            => function (WP_REST_Request $req) {
            $p = $req->get_json_params();
            $snap_id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($p['snapshot_id'] ?? ''));
            $sp = TS_AGENT_SNAP_DIR . '/' . $snap_id . '.json';
            if (!is_readable($sp)) return new WP_Error('not_found', 'Snapshot not found.', ['status' => 404]);
            $snap = json_decode(file_get_contents($sp), true);

            if ($snap['type'] === 'page') {
                wp_update_post([
                    'ID'           => (int) $snap['data']['ID'],
                    'post_title'   => $snap['data']['post_title'],
                    'post_content' => $snap['data']['post_content'],
                ]);
            } elseif ($snap['type'] === 'mu_plugin') {
                $target = WPMU_PLUGIN_DIR . '/' . basename($snap['target']);
                if (!empty($snap['data']['existed'])) {
                    file_put_contents($target, $snap['data']['code'], LOCK_EX);
                } elseif (file_exists($target)) {
                    @unlink($target);
                }
                do_action('ts_owner_resync_integrity');
            }
            ts_agent_purge_cache();
            ts_agent_audit('rollback', $snap['target'], 'ok', ['snapshot_id' => $snap_id]);
            return ['ok' => true, 'restored_type' => $snap['type'], 'target' => $snap['target']];
        },
    ]);

    // 8. Purge Cache & Read Recent Audit Logs
    register_rest_route($ns, '/cache/purge', [
        'methods'             => 'POST',
        'permission_callback' => 'ts_agent_verify_hmac',
        'callback'            => function () {
            ts_agent_purge_cache();
            ts_agent_audit('cache_purge', 'all', 'ok');
            return ['ok' => true, 'purged' => true];
        },
    ]);

    register_rest_route($ns, '/audit-log', [
        'methods'             => 'GET',
        'permission_callback' => 'ts_agent_verify_hmac',
        'callback'            => function () {
            $log = TS_AGENT_VAULT_DIR . '/audit.jsonl';
            if (!is_readable($log)) return ['entries' => []];
            $lines = array_slice(file($log, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES), -40);
            $entries = array_reverse(array_map(function ($l) { return json_decode($l, true); }, $lines));
            return ['entries' => $entries];
        },
    ]);

    // 9. Signed Lead Intake (Called strictly by Vercel Tier-2 Public Concierge)
    register_rest_route($ns, '/lead/create', [
        'methods'             => 'POST',
        'permission_callback' => 'ts_agent_verify_hmac',
        'callback'            => function (WP_REST_Request $req) {
            $p = $req->get_json_params();
            $lead = [
                'ts'       => gmdate('c'),
                'lane'     => sanitize_text_field($p['lane'] ?? 'plant_enquiry'),
                'name'     => sanitize_text_field($p['name'] ?? ''),
                'company'  => sanitize_text_field($p['company'] ?? ''),
                'email'    => sanitize_email($p['email'] ?? ''),
                'phone'    => sanitize_text_field($p['phone'] ?? ''),
                'location' => sanitize_text_field($p['location'] ?? ''),
                'summary'  => sanitize_textarea_field($p['summary'] ?? ''),
            ];
            if (!$lead['name'] || (!$lead['email'] && !$lead['phone'])) {
                return new WP_Error('incomplete_lead', 'Name and either email or phone are required.', ['status' => 400]);
            }
            @file_put_contents(TS_AGENT_VAULT_DIR . '/leads.jsonl', wp_json_encode($lead, JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND | LOCK_EX);
            $subj = '[AI Concierge Lead | ' . strtoupper($lead['lane']) . '] ' . $lead['name'] . ($lead['company'] ? ' — ' . $lead['company'] : '');
            $body = "New structured enquiry captured via Techno Services AI Engineer:\n\n"
                  . "Lane: {$lead['lane']}\nName: {$lead['name']}\nCompany: {$lead['company']}\n"
                  . "Email: {$lead['email']}\nPhone: {$lead['phone']}\nLocation: {$lead['location']}\n\n"
                  . "Requirement Summary:\n{$lead['summary']}\n";
            wp_mail('enquiry@technoservicesengineering.com', $subj, $body);
            ts_agent_audit('lead_create', $lead['lane'], 'ok', ['company' => $lead['company']]);
            return ['ok' => true, 'captured' => true];
        },
    ]);
});

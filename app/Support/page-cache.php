<?php
/**
 * Lightweight anonymous HTML cache for expensive public pages.
 *
 * This lives in the theme on purpose: LED Mofan should work without adding a
 * separate performance plugin, while still avoiding repeated homepage renders.
 */

defined('ABSPATH') || exit;

const LEDMOFAN_PAGE_CACHE_TTL = 15 * MINUTE_IN_SECONDS;
const LEDMOFAN_PAGE_CACHE_GROUP = 'ledmofan-page-cache-v68';
const LEDMOFAN_PAGE_CACHE_DIR = 'cache/ledmofan-page-cache';

function ledmofan_page_cache_can_run() {
    // Never cache while developing: previews must reflect the code immediately.
    if (in_array(wp_get_environment_type(), ['local', 'development'], true)) {
        return false;
    }
    if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
        return false;
    }

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        return false;
    }

    if (is_user_logged_in()) {
        return false;
    }

    $blocked_cookies = [
        'wordpress_logged_in_',
        'woocommerce_items_in_cart',
        'wp_woocommerce_session_',
        'woocommerce_cart_hash',
        'comment_author_',
    ];

    foreach (array_keys($_COOKIE) as $cookie_name) {
        foreach ($blocked_cookies as $blocked_cookie) {
            if (strpos($cookie_name, $blocked_cookie) === 0) {
                return false;
            }
        }
    }

    return true;
}

function ledmofan_page_cache_is_cacheable_request() {
    if (!ledmofan_page_cache_can_run()) {
        return false;
    }

    return is_front_page() || is_home();
}

function ledmofan_page_cache_key() {
    $scheme = is_ssl() ? 'https' : 'http';
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');

    $device = wp_is_mobile() ? 'mobile' : 'desktop';

    return LEDMOFAN_PAGE_CACHE_GROUP . ':' . md5($scheme . '://' . $host . $uri . '|' . $device);
}

function ledmofan_page_cache_file_path() {
    return WP_CONTENT_DIR . '/' . LEDMOFAN_PAGE_CACHE_DIR . '/' . str_replace(':', '-', ledmofan_page_cache_key()) . '.html';
}

function ledmofan_page_cache_try_serve() {
    if (!ledmofan_page_cache_is_cacheable_request()) {
        return;
    }

    $cached = get_transient(ledmofan_page_cache_key());

    if (!is_string($cached) || $cached === '') {
        header('X-LED-Mofan-Page-Cache: MISS');
        ob_start('ledmofan_page_cache_store');
        return;
    }

    header('X-LED-Mofan-Page-Cache: HIT');
    echo $cached;
    exit;
}
add_action('template_redirect', 'ledmofan_page_cache_try_serve', 0);

function ledmofan_page_cache_store($html) {
    if (!ledmofan_page_cache_is_cacheable_request()) {
        return $html;
    }

    if (http_response_code() !== 200) {
        return $html;
    }

    if (!is_string($html) || stripos($html, '</html>') === false) {
        return $html;
    }

    set_transient(ledmofan_page_cache_key(), $html, LEDMOFAN_PAGE_CACHE_TTL);

    ledmofan_page_cache_write_file($html);

    return $html;
}

function ledmofan_page_cache_write_file($html) {
    $cache_dir = WP_CONTENT_DIR . '/' . LEDMOFAN_PAGE_CACHE_DIR;
    if (wp_mkdir_p($cache_dir) && is_writable($cache_dir)) {
        file_put_contents(ledmofan_page_cache_file_path(), $html, LOCK_EX);
    }
}

function ledmofan_page_cache_flush() {
    global $wpdb;

    $prefix = $wpdb->esc_like('_transient_' . LEDMOFAN_PAGE_CACHE_GROUP) . '%';
    $timeout_prefix = $wpdb->esc_like('_transient_timeout_' . LEDMOFAN_PAGE_CACHE_GROUP) . '%';

    $wpdb->query(
        $wpdb->prepare(
            "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
            $prefix,
            $timeout_prefix
        )
    );

    $cache_dir = WP_CONTENT_DIR . '/' . LEDMOFAN_PAGE_CACHE_DIR;
    foreach (glob($cache_dir . '/*.html') ?: [] as $cache_file) {
        if (is_file($cache_file)) {
            unlink($cache_file);
        }
    }
}

add_action('save_post', 'ledmofan_page_cache_flush');
add_action('deleted_post', 'ledmofan_page_cache_flush');
add_action('edited_terms', 'ledmofan_page_cache_flush');
add_action('customize_save_after', 'ledmofan_page_cache_flush');

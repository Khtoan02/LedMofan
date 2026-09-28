<?php
/**
 * Browser security headers owned by the theme. Server-level configuration may
 * override these values on production hosting.
 */

defined('ABSPATH') || exit;

function ledmofan_send_security_headers() {
    if (headers_sent() || is_admin()) {
        return;
    }

    // Disable caching temporarily for real-time testing and verification
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Cache-Control: post-check=0, pre-check=0', false);
    header('Pragma: no-cache');
    header('Expires: Wed, 11 Jan 1984 05:00:00 GMT');

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), geolocation=(), microphone=()');

    $policy = "default-src 'self' https:; "
        . "script-src 'self' 'unsafe-inline' 'unsafe-eval' https:; "
        . "style-src 'self' 'unsafe-inline' https:; "
        . "img-src 'self' data: https:; "
        . "font-src 'self' data: https:; "
        . "connect-src 'self' https:; worker-src 'self' blob: https:; "
        . "frame-src 'self' https:; "
        . "object-src 'none'; base-uri 'self'; form-action 'self' https:; frame-ancestors 'self'";
    header('Content-Security-Policy: ' . $policy);

    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $is_local = $host === 'localhost' || substr($host, -5) === '.test' || substr($host, -6) === '.local';
    if (is_ssl() || $host === 'localhost') {
        header('Cross-Origin-Opener-Policy: same-origin');
    }
    if (is_ssl() && !$is_local) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
    }
}
add_action('send_headers', 'ledmofan_send_security_headers');

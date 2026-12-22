<?php
/* Loaded first by every page file and by api/index.php. */
if (!defined('UE_APP')) define('UE_APP', true);

// Never show PHP errors (they reveal folder paths); they still go to the server error log
ini_set('display_errors', '0');
ini_set('log_errors', '1');

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/storage.php';
require_once __DIR__ . '/api.php';

// These address parameters must be plain text. "?id[]=x" style arrays are dropped.
foreach (['id', 'ids', 'q', 'sort', 'partner', 'format', 'd', 'level'] as $k) {
    if (isset($_GET[$k]) && !is_string($_GET[$k])) unset($_GET[$k]);
}

/* One-time code that lets the page's own inline script run under the Content-Security-Policy */
define('CSP_NONCE', base64_encode(random_bytes(16)));

if (!headers_sent()) {
    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-" . CSP_NONCE . "'; "
        . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; "
        . "img-src 'self' data:; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
    if (is_https()) header('Strict-Transport-Security: max-age=31536000');
}

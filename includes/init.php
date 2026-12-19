<?php
/* Loaded first by every page file and by api/index.php. */
if (!defined('UE_APP')) define('UE_APP', true);
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/storage.php';
require_once __DIR__ . '/api.php';
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

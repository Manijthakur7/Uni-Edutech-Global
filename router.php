<?php
/* For running on your own computer only:   php -S 127.0.0.1:5500 router.php
   Images, styles and scripts are sent as files; page files run directly; anything else
   (the /api/… addresses, old .html links, unknown pages) goes to api/index.php.
   The includes, database, tools and data folders are never served. */
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
if (preg_match('#^/(styles\.css|(images|js)/[^/]+)$#', $path) && is_file(__DIR__ . $path)) return false;
if (preg_match('#^/(index|colleges|college|compare|exams|exam|academics|leads|404)\.php$#', $path, $m)) { require __DIR__ . "/{$m[1]}.php"; return; }
if ($path === '/') { require __DIR__ . '/index.php'; return; }
require __DIR__ . '/api/index.php';

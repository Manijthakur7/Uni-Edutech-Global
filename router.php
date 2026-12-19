<?php
/* Local development only: php -S 127.0.0.1:5500 router.php
   Serves images, styles and scripts as files and sends everything else to api/index.php,
   the same way vercel.json does on Vercel. Never serves the PHP code, .env or saved data. */
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$file = realpath(__DIR__ . $path);
$public = $file && is_file($file) && str_starts_with($file, __DIR__ . DIRECTORY_SEPARATOR)
    && preg_match('#^/(styles\.css|robots\.txt|(images|js)/[^/]+)$#', $path);
if ($public) return false;     // let PHP's built-in server send the static file
require __DIR__ . '/api/index.php';

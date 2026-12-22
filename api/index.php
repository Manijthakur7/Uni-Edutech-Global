<?php
/* Entry point for the JSON API (/api/…) and, on Vercel, for every page.
   On normal PHP hosting (Apache/cPanel) the page files in the main folder run directly
   and .htaccess sends only /api/… and unknown addresses here. */
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . ltrim(preg_replace('#/+#', '/', $path), '/');

if (str_starts_with($path, '/api/') && $path !== '/api/index.php') { handle_api($path, new Store()); return; }

// Old .html addresses keep working
if (preg_match('#^/(index|colleges|college|compare|exams|leads)\.html$#', $path, $m)) {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . ($m[1] === 'index' ? '/' : "/{$m[1]}.php") . ($qs !== '' ? "?$qs" : ''), true, 301);
    return;
}

// Page files in the main folder
$pages = ['/' => 'index.php', '/index.php' => 'index.php', '/colleges.php' => 'colleges.php', '/college.php' => 'college.php',
    '/compare.php' => 'compare.php', '/academics.php' => 'academics.php', '/exam.php' => 'exam.php', '/exams.php' => 'exams.php', '/leads.php' => 'leads.php'];
if (isset($pages[$path])) { require UE_ROOT . '/' . $pages[$path]; return; }

not_found();

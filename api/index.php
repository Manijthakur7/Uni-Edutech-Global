<?php
/* Uni Edutech website: one entry point for every page and the API.
   On Vercel, vercel.json sends every request that is not a static file here.
   Locally: php -S 127.0.0.1:5500 router.php  (see start-admission-website.cmd). */
declare(strict_types=1);
const UE_APP = true;
require __DIR__ . '/_app/bootstrap.php';
require __DIR__ . '/_app/storage.php';
require __DIR__ . '/_app/api.php';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . ltrim(preg_replace('#/+#', '/', $path), '/');
$store = new Store();

if (str_starts_with($path, '/api/')) { handle_api($path, $store); return; }

// Old .html addresses keep working
if (preg_match('#^/(index|colleges|college|compare|exams|leads)\.html$#', $path, $m)) {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . ($m[1] === 'index' ? '/' : "/{$m[1]}.php") . ($qs !== '' ? "?$qs" : ''), true, 301);
    return;
}

$EP = site();
$brand = $EP['brand']['name'];
switch ($path) {
    case '/':
    case '/index.php':
        render_page('home');
        break;

    case '/colleges.php':
        render_page('colleges', ['active' => 'colleges', 'title' => "Colleges in India – Fees, Placements | $brand",
            'description' => 'Filter partner universities by stream, course, city, fees and entrance exam. Compare fees and placements.']);
        break;

    case '/college.php':
        $c = college($_GET['id'] ?? '');
        if (!$c) { http_response_code(404); render_page('not-found', ['message' => 'College not found', 'title' => "College not found | $brand"]); break; }
        render_page('college', ['c' => $c, 'title' => "{$c['name']}, {$c['city']} – Courses, Fees, Admission {$c['session']}, Placements | $brand",
            'description' => mb_substr($c['about'], 0, 160)]);
        break;

    case '/compare.php':
        render_page('compare', ['active' => 'compare', 'title' => "Compare Colleges – Fees, Placements | $brand",
            'description' => 'Compare up to 3 universities side by side on fees, placements, courses and approvals.']);
        break;

    case '/exams.php':
        render_page('exams', ['active' => 'exams', 'title' => "Entrance Exams 2027 – Dates, Pattern, Colleges | $brand",
            'description' => 'Key dates for JEE Main, NEET UG, CAT, CUET UG, CLAT and other entrance exams, and colleges that accept them.']);
        break;

    case '/leads.php':
        header('X-Robots-Tag: noindex, nofollow');
        if (!is_admin()) {
            if ($store->limited('admin:' . client_ip(), 20)) { http_response_code(429); echo 'Too many attempts. Please wait a minute.'; break; }
            header('WWW-Authenticate: Basic realm="Uni Edutech admin", charset="UTF-8"');
            http_response_code(401);
            echo env('ADMIN_PASSWORD') ? 'Admin password required. Sign in with user name "admin".' : 'Set ADMIN_PASSWORD to open the Enquiries page.';
            break;
        }
        $enquiries = $store->ready() ? $store->all() : [];
        if (($_GET['format'] ?? '') === 'csv') { enquiries_csv($enquiries); break; }
        render_page('leads', ['title' => "Website Enquiries | $brand", 'noindex' => true, 'enquiries' => $enquiries, 'storageKind' => $store->kind]);
        break;

    default:
        http_response_code(404);
        render_page('not-found', ['title' => "Page not found | $brand"]);
}

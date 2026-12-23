<?php
/* Uni Edutech JSON API.
   Public:  GET /api/health | /api/universities (?q=&stream=&city=&course=) | /api/universities/{id}
            GET /api/courses | /api/exams | /api/news | /api/cities
            POST /api/enquiries  { name, mobile, email?, city?, course, college?, type? }
   Admin (HTTP Basic, user "admin", password ADMIN_PASSWORD):
            GET /api/enquiries | /api/enquiries.csv
   Enquiries are also sent to the New Leaf CRM when CRM_URL and WEBSITE_API_KEY are set. */
defined('UE_APP') || exit;

function json_out(int $status, array $body): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
function ok($data, int $status = 200): void { json_out($status, ['success' => true, 'data' => $data]); }
function fail(int $status, string $message, array $extra = []): void { json_out($status, ['success' => false, 'error' => ['message' => $message] + $extra]); }

function client_ip(): string {
    $fwd = env('VERCEL') ? trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0]) : '';
    return $fwd ?: ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
}
function is_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? '') === '443'
        || strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}
function is_local_request(): bool { return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true) && !env('VERCEL'); }

/* The admin password must be at least 12 characters; a shorter one switches the admin pages off. */
const ADMIN_MIN_LENGTH = 12;
const ADMIN_MAX_FAILS = 10;          // wrong passwords allowed per IP address …
const ADMIN_LOCK_SECONDS = 900;      // … within 15 minutes
function admin_password(): string { $pw = env('ADMIN_PASSWORD'); return strlen($pw) >= ADMIN_MIN_LENGTH ? $pw : ''; }
function admin_setup_message(): string {
    return env('ADMIN_PASSWORD') === '' ? 'Set ADMIN_PASSWORD to open the admin pages.'
        : 'ADMIN_PASSWORD is too short. Use at least ' . ADMIN_MIN_LENGTH . ' characters.';
}
/* Checks the admin sign-in. Returns 'ok', 'https' (must use https), 'locked', 'off' (no password set) or 'denied'. */
function admin_check(Store $store): string {
    if (!is_https() && !is_local_request()) return 'https';
    if (admin_password() === '') return 'off';
    $key = 'adminfail:' . client_ip();
    if ($store->limited($key, ADMIN_MAX_FAILS - 1, ADMIN_LOCK_SECONDS, false)) return 'locked';
    if (is_admin()) return 'ok';
    $sent = isset($_SERVER['PHP_AUTH_USER']) || ($_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '') !== '';
    if ($sent) $store->limited($key, ADMIN_MAX_FAILS, ADMIN_LOCK_SECONDS);   // count only real wrong attempts
    return 'denied';
}
function is_admin(): bool {
    $pw = admin_password();
    if ($pw === '') return false;
    $user = $_SERVER['PHP_AUTH_USER'] ?? null; $pass = $_SERVER['PHP_AUTH_PW'] ?? null;
    if ($user === null && preg_match('/^Basic\s+(.+)$/i', $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '', $m)) {
        [$user, $pass] = array_pad(explode(':', (string) base64_decode($m[1]), 2), 2, '');
    }
    return $user === 'admin' && is_string($pass) && hash_equals($pw, $pass);
}

function public_uni(array $c): array {
    $p = $c['placement'];
    return [
        'id' => $c['id'], 'name' => $c['name'], 'city' => $c['city'], 'state' => $c['state'], 'type' => $c['type'], 'established' => $c['estd'], 'approvals' => $c['approvals'],
        'ranking' => $c['ranking'], 'website' => $c['website'], 'image' => '/' . $c['img'],
        'photoCredit' => $c['photoCredit'] ? ['text' => $c['photoCredit'][0], 'url' => $c['photoCredit'][1]] : null,
        'session' => $c['session'], 'online' => $c['city'] === 'Online', 'streams' => $c['streams'], 'exams' => $c['exams'],
        'feesFrom' => $c['minFee'], 'feeNote' => $c['feeNote'] ?? null, 'feeSource' => $c['feeSource'] ?? null,
        'courses' => array_map(fn($x) => ['course' => $x['course'], 'programme' => $x['programme'], 'level' => $x['level'], 'stream' => $x['stream'], 'discipline' => $x['discipline'], 'years' => $x['years'], 'firstYearFee' => $x['fee']], $c['courses']),
        'placement' => ['average' => $p['avg'], 'averageLabel' => $p['avgLabel'] ?? 'Average package', 'highest' => $p['high'], 'highestLabel' => $p['highLabel'] ?? 'Highest package',
            'unit' => 'LPA', 'percentPlaced' => $p['pct'], 'note' => $c['placementNote'], 'source' => $c['placementSource']],
        'facts' => (object) array_combine(array_column($c['facts'], 0), array_column($c['facts'], 1)),
        'admission' => $c['admissionNote'], 'about' => $c['about'],
    ];
}

function validate_enquiry(array $b): array {
    $s = fn($v, int $n) => mb_substr(trim(preg_replace('/[\x00-\x1f]/', ' ', (string) ($v ?? ''))), 0, $n);
    $types = ['counselling', 'apply', 'brochure', 'signup', 'review', 'compare', 'callback'];
    $e = ['name' => $s($b['name'] ?? '', 100), 'mobile' => preg_replace('/^(\+?91)(?=\d{10}$)/', '', preg_replace('/[\s-]/', '', $s($b['mobile'] ?? '', 20))),
        'email' => $s($b['email'] ?? '', 160), 'city' => $s($b['city'] ?? '', 80), 'course' => $s($b['course'] ?? '', 120), 'college' => $s($b['college'] ?? '', 160),
        'type' => in_array($b['type'] ?? '', $types, true) ? $b['type'] : 'counselling', 'message' => $s($b['message'] ?? '', 1000)];
    $errors = [];
    if ($e['type'] === 'review' && $e['message'] !== '') {   // a written review needs a star rating and a real comment
        $r = filter_var($b['rating'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
        if ($r === false) $errors['rating'] = 'Choose a star rating from 1 to 5.'; else $e['rating'] = $r;
        if (mb_strlen($e['message']) < 20) $errors['message'] = 'Write at least 20 characters in your review.';
        if (college($e['college']) === null) $errors['college'] = 'Choose a university to review.';
        if ($e['course'] === '') $errors['course'] = 'Choose the course you studied.';
    } else {
        $e['message'] = mb_substr($e['message'], 0, 500);
    }
    if (mb_strlen($e['name']) < 2) $errors['name'] = 'Enter your full name.';
    if (!preg_match('/^[6-9]\d{9}$/', $e['mobile'])) $errors['mobile'] = 'Enter a valid 10-digit mobile number.';
    if ($e['email'] !== '' && !filter_var($e['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
    if (!empty($b['website'])) $errors['website'] = 'Rejected.'; // honeypot field: real visitors never fill it
    return [$e, $errors];
}

function forward_to_crm(array $e): array {
    $url = rtrim(env('CRM_URL'), '/'); $key = env('WEBSITE_API_KEY');
    if ($url === '' || $key === '') return ['status' => 'not_configured'];
    $col = college($e['college']);
    $ch = curl_init($url . '/api/integrations/website/leads');
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'X-API-Key: ' . $key],
        CURLOPT_POSTFIELDS => json_encode(['college' => $col ? $col['name'] : $e['college']] + $e, JSON_UNESCAPED_UNICODE)]);
    $body = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch);
    if ($body === false) return ['status' => 'failed', 'error' => mb_substr($err, 0, 200)];
    $j = json_decode($body, true) ?: [];
    if ($code >= 200 && $code < 300) return ['status' => !empty($j['data']['merged']) ? 'merged' : 'created', 'leadId' => $j['data']['leadId'] ?? null];
    return ['status' => 'failed', 'code' => $code, 'error' => $j['error']['message'] ?? ''];
}

function csv_cell($v): string {
    $s = (string) ($v ?? '');
    if (preg_match('/^[=+\-@\t\r]/', $s)) $s = "'" . $s;   // stop spreadsheet formula injection
    return preg_match('/[",\n]/', $s) ? '"' . str_replace('"', '""', $s) . '"' : $s;
}
function enquiries_csv(array $list): void {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="website_enquiries_' . date('Y-m-d') . '.csv"');
    header('Cache-Control: no-store');
    // Column names match the CRM Lead Import header dictionary, so mapping is automatic
    $cols = ['Student Name' => fn($l) => $l['name'], 'Mobile' => fn($l) => $l['mobile'], 'Email' => fn($l) => $l['email'], 'Lead Source' => fn() => 'Website',
        'University' => fn($l) => (college($l['college'] ?? '')['name'] ?? ($l['college'] ?? '')), 'Course' => fn($l) => $l['course'], 'City' => fn($l) => $l['city'],
        'Remarks' => fn($l) => $l['type'] . ' via website on ' . date('d M Y', strtotime($l['at'])), 'CRM' => fn($l) => $l['crm']['status'] ?? ''];
    echo "\xEF\xBB\xBF" . implode(',', array_keys($cols)) . "\r\n";
    foreach ($list as $l) echo implode(',', array_map(fn($f) => csv_cell($f($l)), $cols)) . "\r\n";
}

function handle_api(string $path, Store $store): void {
    try {
        if ($store->limited('api:' . client_ip(), 120)) { fail(429, 'Too many requests.'); return; }
        $method = $_SERVER['REQUEST_METHOD'];
        $EP = site();
        if ($method === 'GET' && $path === '/api/health') {
            // Set-up details only for the signed-in admin; everyone else just sees that the site is up
            ok(is_admin() ? ['status' => 'ok', 'storage' => $store->kind, 'crm' => env('CRM_URL') && env('WEBSITE_API_KEY') ? 'connected' : 'not_configured'] : ['status' => 'ok']); return;
        }

        if ($method === 'GET' && $path === '/api/universities') {
            $q = strtolower(trim($_GET['q'] ?? '')); $stream = $_GET['stream'] ?? ''; $city = $_GET['city'] ?? ''; $course = strtolower($_GET['course'] ?? '');
            $list = array_values(array_filter($EP['colleges'], fn($c) =>
                ($q === '' || array_filter([$c['name'], $c['city'], $c['state']], fn($s) => str_contains(strtolower($s), $q)))
                && ($stream === '' || in_array($stream, $c['streams'], true))
                && ($city === '' || $c['cityGroup'] === $city || $c['city'] === $city)
                && ($course === '' || array_filter($c['courses'], fn($x) => strtolower($x['course']) === $course))));
            ok(['session' => $EP['admissionSession'], 'count' => count($list), 'items' => array_map('public_uni', $list)]); return;
        }
        if ($method === 'GET' && preg_match('#^/api/universities/([a-z0-9-]+)$#', $path, $m)) { $c = college($m[1]); $c ? ok(public_uni($c)) : fail(404, 'University not found.'); return; }
        if ($method === 'GET' && $path === '/api/courses') {
            $out = [];
            foreach ($EP['courses'] as $c) {
                $offered = colleges_offering($c['name']); if (!$offered) continue;
                $out[] = ['name' => $c['name'], 'fullName' => $c['full'], 'stream' => $c['stream'], 'level' => $c['level'], 'years' => $c['years'],
                    'universities' => array_map(fn($u) => ['id' => $u['id'], 'name' => $u['name'], 'firstYearFee' => course_fee($u, $c['name'])], $offered)];
            }
            ok($out); return;
        }
        if ($method === 'GET' && $path === '/api/disciplines') {
            ok(array_map(fn($dd) => ['id' => $dd[0], 'name' => $dd[1], 'programmes' => array_map(fn($r) => ['university' => $r[0]['id'], 'programme' => $r[1]['programme'], 'level' => $r[1]['level'], 'years' => $r[1]['years'], 'firstYearFee' => $r[1]['fee']], discipline_programmes($dd[0]))], disciplines())); return;
        }
        if ($method === 'GET' && $path === '/api/exams') { ok($EP['exams']); return; }
        if ($method === 'GET' && $path === '/api/news') { ok($EP['news']); return; }
        if ($method === 'GET' && $path === '/api/cities') { ok(array_map(fn($ct) => ['name' => $ct['name'], 'universities' => array_column(array_filter($EP['colleges'], fn($u) => $u['cityGroup'] === $ct['name']), 'id')], $EP['cities'])); return; }

        if ($method === 'POST' && $path === '/api/enquiries') {
            $origin = $_SERVER['HTTP_ORIGIN'] ?? ''; $host = $_SERVER['HTTP_HOST'] ?? '';
            if ($origin !== '' && $origin !== "http://$host" && $origin !== "https://$host") { fail(403, 'Cross-site request blocked.'); return; }
            // Only JSON is accepted: plain HTML forms on other websites cannot send it
            if (!str_starts_with(strtolower($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) { fail(415, 'Send the enquiry as JSON.'); return; }
            if (!$store->ready()) { fail(503, 'Enquiry storage is not set up yet.', ['code' => 'STORAGE_NOT_CONFIGURED']); return; }
            if ($store->limited('enq:' . client_ip(), 10)) { fail(429, 'Too many enquiries. Please try again in a minute.'); return; }
            $raw = file_get_contents('php://input', false, null, 0, 8192);
            $body = json_decode($raw ?: '{}', true);
            if (!is_array($body)) { fail(400, 'Invalid JSON.'); return; }
            [$e, $errors] = validate_enquiry($body);
            if ($errors) { fail(422, 'Please correct the highlighted fields.', ['errors' => $errors]); return; }
            $rec = ['id' => bin2hex(random_bytes(16)), 'at' => gmdate('c')] + $e;
            $rec['crm'] = $e['type'] === 'review' && isset($e['rating']) ? ['status' => 'review'] : forward_to_crm($e);   // written reviews are checked by the admin, not sent to the CRM as leads
            $store->save($rec);
            ok(['id' => $rec['id'], 'message' => isset($e['rating']) ? 'Thank you! Your review will appear after it is verified.' : 'Thank you! Our counsellor will call you shortly.'], 201); return;
        }

        if ($method === 'GET' && ($path === '/api/enquiries' || $path === '/api/enquiries.csv')) {
            $auth = admin_check($store);
            if ($auth === 'https') { fail(403, 'Use https:// for the admin API.'); return; }
            if ($auth === 'locked') { fail(429, 'Too many wrong passwords. Try again in 15 minutes.'); return; }
            if ($auth === 'off') { fail(401, admin_setup_message(), ['code' => 'AUTH_REQUIRED']); return; }
            if ($auth !== 'ok') { header('WWW-Authenticate: Basic realm="Uni Edutech admin", charset="UTF-8"'); fail(401, 'Admin password required.', ['code' => 'AUTH_REQUIRED']); return; }
            if (!$store->ready()) { fail(503, 'Enquiry storage is not set up yet.', ['code' => 'STORAGE_NOT_CONFIGURED']); return; }
            $list = $store->all();
            if ($path === '/api/enquiries') ok(['count' => count($list), 'storage' => $store->kind, 'items' => $list]); else enquiries_csv($list);
            return;
        }
        fail(404, 'Not found.');
    } catch (Throwable $t) {
        $code = (int) $t->getCode();
        if ($code < 400 || $code > 599) { error_log((string) $t); $code = 500; }
        fail($code, $code === 500 ? 'Something went wrong.' : $t->getMessage());
    }
}

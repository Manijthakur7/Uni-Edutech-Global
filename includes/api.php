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
function is_admin(): bool {
    $pw = env('ADMIN_PASSWORD');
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
        'courses' => array_map(fn($x) => ['course' => $x['course'], 'level' => $x['level'], 'stream' => $x['stream'], 'years' => $x['years'], 'firstYearFee' => $x['fee']], $c['courses']),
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
        'type' => in_array($b['type'] ?? '', $types, true) ? $b['type'] : 'counselling', 'message' => $s($b['message'] ?? '', 500)];
    $errors = [];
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
        if ($method === 'GET' && $path === '/api/health') { ok(['status' => 'ok', 'storage' => $store->kind, 'crm' => env('CRM_URL') && env('WEBSITE_API_KEY') ? 'connected' : 'not_configured', 'php' => PHP_VERSION]); return; }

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
                    'universities' => array_map(fn($u) => ['id' => $u['id'], 'name' => $u['name'], 'firstYearFee' => current(array_filter($u['courses'], fn($x) => $x['course'] === $c['name']))['fee']], $offered)];
            }
            ok($out); return;
        }
        if ($method === 'GET' && $path === '/api/exams') { ok($EP['exams']); return; }
        if ($method === 'GET' && $path === '/api/news') { ok($EP['news']); return; }
        if ($method === 'GET' && $path === '/api/cities') { ok(array_map(fn($ct) => ['name' => $ct['name'], 'universities' => array_column(array_filter($EP['colleges'], fn($u) => $u['cityGroup'] === $ct['name']), 'id')], $EP['cities'])); return; }

        if ($method === 'POST' && $path === '/api/enquiries') {
            $origin = $_SERVER['HTTP_ORIGIN'] ?? ''; $host = $_SERVER['HTTP_HOST'] ?? '';
            if ($origin !== '' && $origin !== "http://$host" && $origin !== "https://$host") { fail(403, 'Cross-site request blocked.'); return; }
            if (!$store->ready()) { fail(503, 'Enquiry storage is not set up yet.', ['code' => 'STORAGE_NOT_CONFIGURED']); return; }
            if ($store->limited('enq:' . client_ip(), 10)) { fail(429, 'Too many enquiries. Please try again in a minute.'); return; }
            $raw = file_get_contents('php://input', false, null, 0, 8192);
            $body = json_decode($raw ?: '{}', true);
            if (!is_array($body)) { fail(400, 'Invalid JSON.'); return; }
            [$e, $errors] = validate_enquiry($body);
            if ($errors) { fail(422, 'Please correct the highlighted fields.', ['errors' => $errors]); return; }
            $rec = ['id' => bin2hex(random_bytes(16)), 'at' => gmdate('c')] + $e;
            $rec['crm'] = forward_to_crm($e);
            $store->save($rec);
            ok(['id' => $rec['id'], 'message' => 'Thank you! Our counsellor will call you shortly.'], 201); return;
        }

        if ($method === 'GET' && ($path === '/api/enquiries' || $path === '/api/enquiries.csv')) {
            if (!is_admin()) {
                if ($store->limited('admin:' . client_ip(), 20)) { fail(429, 'Too many attempts. Please wait a minute.'); return; }
                fail(401, env('ADMIN_PASSWORD') ? 'Admin password required.' : 'Set ADMIN_PASSWORD to use the admin API.', ['code' => 'AUTH_REQUIRED']); return;
            }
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

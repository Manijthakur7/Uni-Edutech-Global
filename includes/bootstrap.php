<?php
/* Uni Edutech: settings, site data and shared helpers for every page and the API. */
defined('UE_APP') || exit;

const UE_ROOT = __DIR__ . '/..';             // website root (index.php, styles.css, images/, js/)

/* ---------- Settings: environment variables, or a .env file in the website root (local only) ---------- */
(function () {
    $file = UE_ROOT . '/.env';
    if (!is_file($file)) return;
    foreach (file($file, FILE_IGNORE_NEW_LINES) as $line) {
        if (preg_match('/^\s*([A-Z0-9_]+)\s*=\s*(.*?)\s*$/', $line, $m) && $line[0] !== '#' && getenv($m[1]) === false) {
            putenv($m[1] . '=' . preg_replace('/^([\'"])(.*)\1$/', '$2', $m[2]));
        }
    }
})();
function env(string $key, string $default = ''): string { $v = getenv($key); return $v === false ? $default : $v; }

/* ---------- Database (optional) ----------
   With DB_HOST + DB_NAME + DB_USER (+ DB_PASS, DB_PORT) set, the site reads universities, courses, fees,
   exams and news from MySQL and saves enquiries there (import database/uni_edutech.sql first).
   Without them it uses includes/data.php. DB_DSN (e.g. sqlite:/path/file.db) is also accepted. */
function db(): ?PDO {
    static $pdo = false;
    if ($pdo !== false) return $pdo;
    $dsn = env('DB_DSN');
    if ($dsn === '' && env('DB_HOST') !== '' && env('DB_NAME') !== '') {
        $dsn = 'mysql:host=' . env('DB_HOST') . ';port=' . env('DB_PORT', '3306') . ';dbname=' . env('DB_NAME') . ';charset=utf8mb4';
    }
    if ($dsn === '') return $pdo = null;
    $pdo = new PDO($dsn, env('DB_USER') ?: null, env('DB_PASS') ?: null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
    if (str_starts_with($dsn, 'sqlite:')) $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}
/* Reads the database into the same shape as data.php. */
function load_from_db(PDO $db): array {
    $rows = fn(string $sql) => $db->query($sql)->fetchAll();
    $num = fn($v) => $v === null ? null : ((float) $v == (int) $v ? (int) $v : (float) $v);
    $set = array_column($rows('SELECT setting_key, setting_value FROM settings'), 'setting_value', 'setting_key');
    $group = function (string $sql, string $key) use ($rows): array { $g = []; foreach ($rows($sql) as $r) $g[$r[$key]][] = $r; return $g; };
    $courseExams = $group('SELECT course_name, exam_name FROM course_exams ORDER BY sort_order', 'course_name');
    $appr = $group('SELECT university_id, approval FROM university_approvals ORDER BY sort_order', 'university_id');
    $uex = $group('SELECT university_id, exam_name FROM university_exams ORDER BY sort_order', 'university_id');
    $uc = $group('SELECT university_id, course_name, programme_name, years, first_year_fee FROM university_courses ORDER BY sort_order', 'university_id');
    $uf = $group('SELECT university_id, label, value FROM university_facts ORDER BY sort_order, id', 'university_id');
    $partners = [];
    foreach ($rows('SELECT * FROM universities ORDER BY sort_order, name') as $u) {
        $id = $u['id'];
        $pl = ['avg' => $num($u['placement_avg']), 'high' => $num($u['placement_high']), 'pct' => $num($u['placement_pct'])];
        foreach (['avgLabel' => 'placement_avg_label', 'avgShort' => 'placement_avg_short', 'highLabel' => 'placement_high_label'] as $k => $col) if ($u[$col] !== null && $u[$col] !== '') $pl[$k] = $u[$col];
        $partners[] = [
            'id' => $id, 'name' => $u['name'], 'city' => $u['city'], 'cityGroup' => $u['city_group'], 'state' => $u['state'], 'type' => $u['type'], 'estd' => (int) $u['established'],
            'approvals' => array_column($appr[$id] ?? [], 'approval'), 'ranking' => $u['ranking'], 'website' => $u['website'], 'feeSource' => $u['fee_source'], 'feeNote' => $u['fee_note'] ?? '',
            'exams' => array_column($uex[$id] ?? [], 'exam_name'), 'online' => (bool) $u['is_online'], 'img' => $u['image'],
            'photoCredit' => $u['photo_credit_text'] ? [$u['photo_credit_text'], $u['photo_credit_url'] ?? ''] : null,
            'placement' => $pl, 'placementNote' => $u['placement_note'], 'placementSource' => $u['placement_source'], 'admissionNote' => $u['admission_note'],
            'facts' => array_map(fn($f) => [$f['label'], $f['value']], $uf[$id] ?? []),
            'courses' => array_map(fn($c) => [$c['course_name'], $c['first_year_fee'] === null ? null : (int) $c['first_year_fee'], $c['programme_name'] ?: $c['course_name'], $c['years'] === null ? null : $num($c['years'])], $uc[$id] ?? []),
        ];
    }
    return [
        'brand' => ['name' => $set['brand_name'] ?? 'Uni Edutech', 'tagline' => $set['tagline'] ?? '', 'phone' => $set['phone'] ?? '', 'email' => $set['email'] ?? '', 'address' => $set['address'] ?? ''],
        'admissionSession' => $set['admission_session'] ?? '',
        'streams' => array_map(fn($s) => ['id' => $s['id'], 'name' => $s['name'], 'icon' => $s['icon']], $rows('SELECT * FROM streams ORDER BY sort_order')),
        'courses' => array_map(fn($c) => ['name' => $c['name'], 'full' => $c['full_name'], 'stream' => $c['stream_id'], 'level' => $c['level'], 'years' => $num($c['years']), 'exams' => array_column($courseExams[$c['name']] ?? [], 'exam_name')], $rows('SELECT * FROM courses ORDER BY sort_order')),
        'exams' => array_map(fn($x) => ['id' => $x['id'], 'name' => $x['name'], 'full' => $x['full_name'], 'stream' => $x['stream_id'], 'level' => $x['level'], 'mode' => $x['mode'], 'applyBy' => $x['apply_by'], 'examDate' => $x['exam_date'], 'result' => $x['result'],
            'guide' => ['official' => $x['official_url'] ?? '', 'papersUrl' => $x['papers_url'] ?? ''] + array_map(fn($t) => $t === null || $t === '' ? [] : explode("
", $t), ['eligibility' => $x['eligibility'] ?? null, 'syllabus' => $x['syllabus'] ?? null, 'pattern' => $x['exam_pattern'] ?? null, 'prepare' => $x['how_to_prepare'] ?? null, 'papers' => $x['previous_papers'] ?? null])], $rows('SELECT * FROM exams ORDER BY sort_order')),
        'cities' => array_map(fn($c) => ['name' => $c['name'], 'img' => $c['image']], $rows('SELECT * FROM cities ORDER BY sort_order')),
        'partners' => $partners,
        'news' => array_map(fn($n) => ['title' => $n['title'], 'tag' => $n['tag'], 'date' => $n['date_label'], 'college' => $n['university_id']], $rows('SELECT * FROM news ORDER BY sort_order, id')),
        'reviews' => array_map(fn($r) => ['name' => $r['name'], 'college' => $r['university_id'], 'course' => $r['course'], 'rating' => (float) $r['rating'], 'text' => $r['review_text']], $rows('SELECT * FROM reviews ORDER BY created_at DESC')),
    ];
}

/* ---------- Site data ---------- */
function site(): array {
    static $EP = null;
    if ($EP !== null) return $EP;
    $db = db();
    $EP = $db ? load_from_db($db) : require __DIR__ . '/data.php';
    $courseMeta = [];
    foreach ($EP['courses'] as $c) $courseMeta[$c['name']] = $c;
    $EP['colleges'] = [];
    foreach ($EP['partners'] as $p) {
        $courses = [];
        // Each entry: [catalogue course, first-year fee or null, exact programme name (optional), years (optional; null = not stated)]
        foreach ($p['courses'] as $t) {
            [$course, $fee] = $t;
            $m = $courseMeta[$course] ?? [];
            $courses[] = ['course' => $course, 'programme' => $t[2] ?? $course, 'fee' => $fee === null ? null : (int) $fee, 'seats' => null, 'stream' => $m['stream'] ?? '', 'level' => $m['level'] ?? '',
                'years' => array_key_exists(3, $t) ? $t[3] : ($m['years'] ?? null), 'exams' => $p['exams'], 'discipline' => discipline_of($t[2] ?? $course, $course)];
        }
        $streams = array_values(array_unique(array_column($courses, 'stream')));
        $where = !empty($p['online']) ? ', offering online degree programmes to students across India' : " in {$p['city']}, {$p['state']}";
        $EP['colleges'][] = $p + [
            'placement' => ['avg' => null, 'high' => null, 'pct' => null],
            'facts' => [], 'placementNote' => null, 'placementSource' => null, 'admissionNote' => null, 'photoCredit' => null, 'online' => false,
        ] + [
            'rating' => null, 'reviews' => 0, 'partner' => true, 'session' => $EP['admissionSession'],
        ];
        $i = count($EP['colleges']) - 1;
        $EP['colleges'][$i]['courses'] = $courses;
        $EP['colleges'][$i]['streams'] = $streams;
        $known = array_filter(array_column($courses, 'fee'), fn($f) => $f !== null);
        $EP['colleges'][$i]['minFee'] = $known ? min($known) : null;
        $EP['colleges'][$i]['rank'] = $i + 1;
        $EP['colleges'][$i]['about'] = "{$p['name']} is a private university established in {$p['estd']}{$where}. It is recognised by " . implode(', ', $p['approvals'])
            . ". {$EP['brand']['name']} is taking applications for the {$EP['admissionSession']} admission session across " . count($courses) . ' programmes in ' . count($streams) . " streams. {$p['ranking']}.";
    }
    unset($EP['partners']);
    return $EP;
}
function college(?string $id): ?array { foreach (site()['colleges'] as $c) if ($c['id'] === $id) return $c; return null; }
function stream_info(string $id): array { foreach (site()['streams'] as $s) if ($s['id'] === $id) return $s; return ['id' => $id, 'name' => $id, 'icon' => '🎓']; }
function course_info(string $name): ?array { foreach (site()['courses'] as $c) if ($c['name'] === $name) return $c; return null; }
function exam_by_name(string $name): ?array { foreach (site()['exams'] as $e) if ($e['name'] === $name) return $e; return null; }
/* Streams / courses that at least one partner university offers */
function offered_streams(): array { return array_values(array_filter(site()['streams'], fn($s) => (bool) array_filter(site()['colleges'], fn($c) => in_array($s['id'], $c['streams'], true)))); }
/* Courses whose fee is known (falls back to all courses when none are). */
function priced(array $courses): array { $p = array_values(array_filter($courses, fn($x) => $x['fee'] !== null)); return $p ?: $courses; }
/* Lowest known first-year fee a university charges for a catalogue course, or null. */
function course_fee(array $college, string $course): ?int {
    $f = array_filter(array_map(fn($x) => $x['course'] === $course ? $x['fee'] : null, $college['courses']), fn($v) => $v !== null);
    return $f ? min($f) : null;
}
function years_label($y): string { return $y === null ? 'Ask counsellor' : ($y + 0) . ' year' . ($y == 1 ? '' : 's'); }
function colleges_offering(string $course): array { return array_values(array_filter(site()['colleges'], fn($c) => (bool) array_filter($c['courses'], fn($x) => $x['course'] === $course))); }

/* Sections of an exam guide page (exam.php#id) and of the Exams menu */
function exam_sections(): array {
    return ['eligibility' => 'Eligibility', 'syllabus' => 'Syllabus', 'pattern' => 'Exam Pattern', 'prepare' => 'How to Prepare', 'papers' => 'Previous Year Question Paper'];
}
/* Streams that have at least one exam, in site order */
/* Exam categories: the streams that have exams. On exam pages the Arts & Humanities group is called "Other Exams". */
const EXAM_STREAM_NAMES = ['arts' => 'Other Exams'];
function exam_stream_name(string $id): string { return EXAM_STREAM_NAMES[$id] ?? stream_info($id)['name']; }
function exam_streams(): array {
    $ex = site()['exams'];
    $list = array_values(array_filter(site()['streams'], fn($s) => (bool) array_filter($ex, fn($x) => $x['stream'] === $s['id'])));
    return array_map(fn($s) => ['name' => exam_stream_name($s['id'])] + $s, $list);
}

/* ---------- Academics: disciplines (same groups as the LPU Academics menu) ----------
   Every programme of every university is placed in one discipline by its name. */
function disciplines(): array {
    return [   // [id, name, menu column]
        ['cse', 'Computer Science & Engineering', 1], ['agriculture', 'Agriculture', 1], ['computer-applications', 'Computer Applications', 1],
        ['electronics-electrical', 'Electronics & Electrical Engineering', 1], ['mechanical', 'Mechanical Engineering', 1],
        ['bio', 'Bioengineering & Biosciences', 1], ['chemical-physical', 'Chemical Engineering & Physical Sciences', 1], ['civil', 'Civil Engineering', 1],
        ['interior-product-design', 'Interior & Furniture Design, Product & Industrial & UI/UX Design', 1], ['fashion', 'Fashion Design', 1],
        ['multimedia', 'Multimedia & Animation, Gaming & Graphics', 1], ['film-tv', 'Film & Television', 1], ['architecture', 'Architecture Design', 1],
        ['planning', 'Planning', 1],
        ['business', 'Business/Management', 2], ['commerce-economics', 'Commerce & Economics', 2], ['hotel-tourism', 'Hotel Management & Tourism', 2],
        ['law', 'Law', 2], ['physiotherapy', 'Physiotherapy and Healthcare Sciences', 2], ['allied-health', 'Allied and Healthcare Sciences', 2],
        ['pharma', 'Pharmaceutical Sciences', 2], ['social-sciences', 'Social Sciences & Languages', 2], ['theatre-music', 'Theatre & Music', 2],
        ['fine-arts', 'Fine Arts', 2], ['journalism', 'Journalism & Mass Communication', 2], ['polytechnic', 'Polytechnic', 2],
        ['education', 'Education', 2], ['physical-education', 'Physical Education', 2],
    ];
}
/* Discipline id for a programme name, or null. The first matching rule wins, so the order matters. */
function discipline_of(string $programme, string $course = ''): ?string {
    static $rules = [
        [null, '/^ph\.?\s?d\.?\s*\(doctor of philosophy\)$/'],
        ['law', '/\bll\.?\s?[bm]\b|\bllb\b|\bllm\b|legal/'],
        ['pharma', '/pharm/'],
        ['physiotherapy', '/physiotherap|\bb\.\s?pt\b|\bm\.\s?pt\b|occupational therap|nutrition|dietetic/'],
        ['allied-health', '/optometr|radiolog|cardiovascular|anaesthesia|radiation therapy|medical laborator|\bdmlt\b|embryolog|ai in healthcare/'],
        ['physical-education', '/physical education|\bp\.\s?ed\b|\bbpes\b|yoga/'],
        ['education', '/\bb\.\s?ed\b|\(education\)|library|\bitep\b/'],
        ['hotel-tourism', '/hotel|touris|hospitality|culinary|airline|bhmct|aviation/'],
        ['planning', '/planning/'],
        ['architecture', '/architecture/'],
        ['business', '/^(bba|mba|integrated bba)\b|^bba\s*\+/'],
        ['film-tv', '/film|television|tv production|web series/'],
        ['journalism', '/journalism|mass comm/'],
        ['theatre-music', '/theatre|music|performing arts|\bbpa\b|\bmpa\b/'],
        ['fine-arts', '/fine arts|\bbfa\b|\bmfa\b/'],
        ['fashion', '/fashion|textile/'],
        ['multimedia', '/animation|vfx|gaming|game design|graphics|communication design/'],
        ['interior-product-design', '/^[bm]\.?\s?des|interior|furniture|ui\/ux|industrial design|product design|product and industrial/'],
        ['agriculture', '/agricultur|horticultur/'],
        ['commerce-economics', '/^[bm]\.?\s?com\b|economics/'],
        ['computer-applications', '/^(bca|mca)\b|computer applications|^m\.?\s?sc\.? in data science|information technology|\(it\)|digital forensics|^[bm]\.?\s?sc\.?\s?\((artificial|data science|computer science)/'],
        ['bio', '/biotech|microbio|biomedical|bioinformatics|genetics|food|zoology|botany|biology|forensic science|summit research/'],
        ['chemical-physical', '/chemical|chemistry|physics|mathematics|statistics|material science|env science|environmental|energy|^b\.?\s?sc\.?( \(hons\))?$|^m\.?\s?sc\.?$/'],
        ['cse', '/\bcse\b|computer science/'],
        ['civil', '/civil|structural|construction/'],
        ['electronics-electrical', '/electronic|electrical|\bece\b|\bee\b|vlsi|semiconductor/'],
        ['mechanical', '/mechanic|mechatronic|automobile|aerospace|robotics|\bme\b|manufacturing/'],
        ['cse', '/b\.?\s?tech|m\.?\s?tech|artificial intelligence|\bai\b|cyber|data science|software/'],
        ['business', '/business|management|human resource|^pg diploma/'],
        ['polytechnic', '/^diploma \(engg/'],
        ['social-sciences', '/^[bm]\.?\s?a\b|^(ba|ma)$|bachelor of arts|social|psycholog|sociolog|history|political|geograph|english|punjabi|hindi|public policy|liberal arts|philosoph|master\'s/'],
    ];
    $n = mb_strtolower(trim($programme));
    foreach ($rules as [$id, $re]) if (preg_match($re, $n)) return $id;
    return null;
}
function discipline_info(?string $id): ?array {
    foreach (disciplines() as [$did, $name, $col]) if ($did === $id) return ['id' => $did, 'name' => $name, 'col' => $col];
    return null;
}
/* All programmes in a discipline, as [college, programme] pairs, universities in site order. */
function discipline_programmes(string $id): array {
    $out = [];
    foreach (site()['colleges'] as $c) foreach ($c['courses'] as $x) if ($x['discipline'] === $id) $out[] = [$c, $x];
    return $out;
}
function discipline_counts(): array {
    $n = [];
    foreach (site()['colleges'] as $c) foreach ($c['courses'] as $x) if ($x['discipline']) $n[$x['discipline']] = ($n[$x['discipline']] ?? 0) + 1;
    return $n;
}

/* ---------- Formatting helpers (HTML-safe) ---------- */
function e($v): string { return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function inr_group(int $n): string {            // 1234567 → 12,34,567 (Indian grouping)
    $s = (string) $n; if (strlen($s) <= 3) return $s;
    $last3 = substr($s, -3); $rest = substr($s, 0, -3);
    return preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) . ',' . $last3;
}
function trim_num(float $v, int $dp): string { return rtrim(rtrim(number_format($v, $dp, '.', ''), '0'), '.'); }
function fee($n): string {
    if ($n === null) return '—';
    return $n >= 100000 ? '₹' . trim_num($n / 100000, $n >= 1000000 ? 1 : 2) . ' L' : '₹' . inr_group((int) $n);
}
function lpa($v): string {                       // placement figures are in LPA; 100+ LPA is shown in Crore
    if ($v === null) return '<span class="muted">Not published</span>';
    return $v >= 100 ? '₹' . trim_num($v / 100, 2) . ' Crore' : '₹' . trim_num((float) $v, 2) . ' LPA';
}
function pct_txt($v): string { return $v === null ? '<span class="muted">Not published</span>' : e($v) . '%'; }
function stars($r): string { return $r === null ? '<span class="muted small">Not yet rated</span>' : '<span class="rating"><b>' . number_format($r, 1) . '</b><span class="star">★</span></span>'; }
function initials(string $name): string {
    $out = '';
    foreach (preg_split('/\s+/', $name) as $w) if (preg_match('/^[A-Z]/', $w) && strlen($out) < 2) $out .= $w[0];
    return $out;
}
function logo(array $c, string $size = ''): string {
    $hue = array_sum(array_map('ord', str_split($c['id']))) % 360;
    return '<span class="clogo' . ($size ? " $size" : '') . '" style="--h:' . $hue . '" aria-hidden="true">' . e(initials($c['name'])) . '</span>';
}
function partner_tag(array $c): string { return !empty($c['partner']) ? '<span class="badge partner">Admission Session ' . e($c['session']) . '</span>' : ''; }
function place(array $c): string { return e($c['city']) . ($c['city'] !== 'Online' ? ', ' . e($c['state']) : ''); }
function tel(string $phone): string { return 'tel:' . preg_replace('/\s+/', '', $phone); }
function q(array $params): string { return http_build_query($params, '', '&amp;', PHP_QUERY_RFC3986); }

/* ---------- Page rendering ----------
   Every page file does:   page_start([...]);  …its own HTML…  page_end();
   page_start() prints includes/header.php, page_end() prints includes/footer.php. */
function page_start(array $vars = []): void {
    $EP = site();
    $title = $vars['title'] ?? ($EP['brand']['name'] . ' – Find Universities, Courses, Exams & Admissions');
    $description = $vars['description'] ?? 'Explore partner universities, compare fees and placements, check entrance exams and get free admission counselling.';
    $active = $vars['active'] ?? '';
    $noindex = !empty($vars['noindex']);
    if (!headers_sent()) header('Content-Type: text/html; charset=utf-8');
    require __DIR__ . '/header.php';
}
function page_end(): void {
    $EP = site();
    require __DIR__ . '/footer.php';
}
/* Shows the "not found" page and stops. */
function not_found(string $message = 'Page not found'): never {
    http_response_code(404);
    $EP = site();
    page_start(['title' => $message . ' | ' . $EP['brand']['name']]);
    echo '<main class="container section"><div class="card empty"><div class="ico">🏫</div><h3>' . e($message) . '</h3>'
        . '<p class="muted">The page you\'re looking for isn\'t here.</p><a class="btn btn-primary" href="/colleges.php">Browse all universities</a></div></main>';
    page_end();
    exit;
}

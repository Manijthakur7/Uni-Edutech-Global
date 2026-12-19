<?php
/* Uni Edutech: settings, site data and shared helpers for every page and the API. */
defined('UE_APP') || exit;

const UE_ROOT = __DIR__ . '/../..';          // website root (styles.css, images/, js/)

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

/* ---------- Site data ---------- */
function site(): array {
    static $EP = null;
    if ($EP !== null) return $EP;
    $EP = require __DIR__ . '/data.php';
    $courseMeta = [];
    foreach ($EP['courses'] as $c) $courseMeta[$c['name']] = $c;
    $EP['colleges'] = [];
    foreach ($EP['partners'] as $p) {
        $courses = [];
        foreach ($p['courses'] as [$course, $fee]) {
            $m = $courseMeta[$course] ?? [];
            $courses[] = ['course' => $course, 'fee' => $fee, 'seats' => null, 'stream' => $m['stream'] ?? '', 'level' => $m['level'] ?? '', 'years' => $m['years'] ?? null, 'exams' => $p['exams']];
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
        $EP['colleges'][$i]['minFee'] = min(array_column($courses, 'fee'));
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
function colleges_offering(string $course): array { return array_values(array_filter(site()['colleges'], fn($c) => (bool) array_filter($c['courses'], fn($x) => $x['course'] === $course))); }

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

/* ---------- Page rendering ---------- */
function render_page(string $page, array $vars = []): void {
    $EP = site();
    $title = $vars['title'] ?? ($EP['brand']['name'] . ' – Find Colleges, Courses, Exams & Admissions');
    $description = $vars['description'] ?? 'Explore partner universities, compare fees and placements, check entrance exams and get free admission counselling.';
    $active = $vars['active'] ?? '';
    extract($vars, EXTR_SKIP);
    header('Content-Type: text/html; charset=utf-8');
    require __DIR__ . '/partials/header.php';
    require __DIR__ . "/pages/$page.php";
    require __DIR__ . '/partials/footer.php';
}

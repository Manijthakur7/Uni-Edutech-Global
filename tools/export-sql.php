<?php
/* Builds database/uni_edutech.sql (MySQL 5.7+ / MariaDB 10.3+) from includes/data.php:
   all tables plus the current universities, courses, fees, exams, news and settings.
   Run:  php tools/export-sql.php            → MySQL file
         php tools/export-sql.php --sqlite   → SQLite variant (used only for local testing) */
const UE_APP = true;
$sqlite = in_array('--sqlite', $argv, true);
$d = require __DIR__ . '/../includes/data.php';
$root = dirname(__DIR__);

$q = function ($v) use ($sqlite): string {
    if ($v === null) return 'NULL';
    if (is_bool($v)) return $v ? '1' : '0';
    if (is_int($v) || is_float($v)) return (string) $v;
    $s = str_replace("'", "''", (string) $v);
    return "'" . ($sqlite ? $s : str_replace('\\', '\\\\', $s)) . "'";
};
$ins = fn(string $table, array $cols, array $rows) => $rows ? "INSERT INTO `$table` (`" . implode('`, `', $cols) . "`) VALUES\n" . implode(",\n", array_map(fn($r) => '  (' . implode(', ', array_map($q, $r)) . ')', $rows)) . ";\n\n" : '';

$AI = $sqlite ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY';
$END = $sqlite ? ';' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;';
$TEXT = 'TEXT';

$schema = <<<SQL
-- Site settings: brand name, phone, email, address, admission session
CREATE TABLE `settings` (
  `setting_key` VARCHAR(64) NOT NULL PRIMARY KEY,
  `setting_value` TEXT NOT NULL
)$END

-- Streams (Engineering, Management, …)
CREATE TABLE `streams` (
  `id` VARCHAR(40) NOT NULL PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `icon` VARCHAR(16) NOT NULL DEFAULT '',
  `sort_order` INT NOT NULL DEFAULT 0
)$END

-- Courses (B.Tech, MBA, …)
CREATE TABLE `courses` (
  `name` VARCHAR(60) NOT NULL PRIMARY KEY,
  `full_name` VARCHAR(160) NOT NULL,
  `stream_id` VARCHAR(40) NOT NULL,
  `level` VARCHAR(20) NOT NULL,
  `years` DECIMAL(3,1) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`stream_id`) REFERENCES `streams` (`id`)
)$END

-- Entrance exams (dates are tentative)
CREATE TABLE `exams` (
  `id` VARCHAR(40) NOT NULL PRIMARY KEY,
  `name` VARCHAR(60) NOT NULL UNIQUE,
  `full_name` VARCHAR(160) NOT NULL,
  `stream_id` VARCHAR(40) NOT NULL,
  `level` VARCHAR(30) NOT NULL,
  `mode` VARCHAR(40) NOT NULL,
  `apply_by` VARCHAR(40) NOT NULL,
  `exam_date` VARCHAR(40) NOT NULL,
  `result` VARCHAR(40) NOT NULL,
  `official_url` VARCHAR(255) NULL,
  `papers_url` VARCHAR(255) NULL,
  `eligibility` TEXT NULL,
  `syllabus` TEXT NULL,
  `exam_pattern` TEXT NULL,
  `how_to_prepare` TEXT NULL,
  `previous_papers` TEXT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`stream_id`) REFERENCES `streams` (`id`)
)$END

-- Which entrance exams lead to which course
CREATE TABLE `course_exams` (
  `course_name` VARCHAR(60) NOT NULL,
  `exam_name` VARCHAR(60) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`course_name`, `exam_name`),
  FOREIGN KEY (`course_name`) REFERENCES `courses` (`name`) ON DELETE CASCADE
)$END

-- Study places shown on the home page
CREATE TABLE `cities` (
  `name` VARCHAR(80) NOT NULL PRIMARY KEY,
  `image` VARCHAR(255) NOT NULL DEFAULT '',
  `sort_order` INT NOT NULL DEFAULT 0
)$END

-- Partner universities (placement figures are in LPA)
CREATE TABLE `universities` (
  `id` VARCHAR(40) NOT NULL PRIMARY KEY,
  `name` VARCHAR(160) NOT NULL,
  `city` VARCHAR(80) NOT NULL,
  `city_group` VARCHAR(80) NOT NULL,
  `state` VARCHAR(80) NOT NULL,
  `type` VARCHAR(20) NOT NULL DEFAULT 'Private',
  `established` SMALLINT NOT NULL,
  `is_online` TINYINT(1) NOT NULL DEFAULT 0,
  `ranking` VARCHAR(255) NOT NULL DEFAULT '',
  `website` VARCHAR(255) NOT NULL DEFAULT '',
  `fee_source` VARCHAR(255) NOT NULL DEFAULT '',
  `fee_note` $TEXT,
  `image` VARCHAR(255) NOT NULL DEFAULT '',
  `photo_credit_text` VARCHAR(255) NULL,
  `photo_credit_url` VARCHAR(255) NULL,
  `placement_avg` DECIMAL(7,2) NULL,
  `placement_high` DECIMAL(7,2) NULL,
  `placement_pct` DECIMAL(5,2) NULL,
  `placement_avg_label` VARCHAR(160) NULL,
  `placement_avg_short` VARCHAR(60) NULL,
  `placement_high_label` VARCHAR(160) NULL,
  `placement_note` $TEXT,
  `placement_source` VARCHAR(255) NULL,
  `admission_note` $TEXT,
  `sort_order` INT NOT NULL DEFAULT 0
)$END

CREATE TABLE `university_approvals` (
  `university_id` VARCHAR(40) NOT NULL,
  `approval` VARCHAR(60) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`university_id`, `approval`),
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE
)$END

CREATE TABLE `university_exams` (
  `university_id` VARCHAR(40) NOT NULL,
  `exam_name` VARCHAR(60) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`university_id`, `exam_name`),
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE
)$END

-- Courses offered by each university with the first-year tuition fee (INR)
CREATE TABLE `university_courses` (
  `id` $AI,
  `university_id` VARCHAR(40) NOT NULL,
  `course_name` VARCHAR(60) NOT NULL,
  `programme_name` VARCHAR(200) NULL,
  `years` DECIMAL(3,1) NULL,
  `first_year_fee` INT UNSIGNED NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_name`) REFERENCES `courses` (`name`)
)$END

-- Extra "highlights" rows on each university page (NAAC grade, recruiters, campus address …)
CREATE TABLE `university_facts` (
  `id` $AI,
  `university_id` VARCHAR(40) NOT NULL,
  `label` VARCHAR(120) NOT NULL,
  `value` VARCHAR(255) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE
)$END

CREATE TABLE `news` (
  `id` $AI,
  `title` VARCHAR(255) NOT NULL,
  `tag` VARCHAR(60) NOT NULL,
  `date_label` VARCHAR(40) NOT NULL,
  `university_id` VARCHAR(40) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE
)$END

-- Genuine student reviews only (empty until real reviews are added)
CREATE TABLE `reviews` (
  `id` $AI,
  `university_id` VARCHAR(40) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `course` VARCHAR(100) NOT NULL,
  `rating` DECIMAL(2,1) NOT NULL,
  `review_text` $TEXT NOT NULL,
  `created_at` DATETIME NOT NULL,
  FOREIGN KEY (`university_id`) REFERENCES `universities` (`id`) ON DELETE CASCADE
)$END

-- Student enquiries from the website forms
CREATE TABLE `enquiries` (
  `id` CHAR(32) NOT NULL PRIMARY KEY,
  `created_at` DATETIME NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `mobile` VARCHAR(15) NOT NULL,
  `email` VARCHAR(160) NOT NULL DEFAULT '',
  `city` VARCHAR(80) NOT NULL DEFAULT '',
  `course` VARCHAR(120) NOT NULL DEFAULT '',
  `university_id` VARCHAR(160) NOT NULL DEFAULT '',
  `form_type` VARCHAR(20) NOT NULL DEFAULT 'counselling',
  `message` VARCHAR(1100) NOT NULL DEFAULT '',
  `crm_status` VARCHAR(20) NOT NULL DEFAULT 'not_configured',
  `crm_lead_id` VARCHAR(40) NULL,
  `crm_error` VARCHAR(255) NULL
)$END

CREATE INDEX `idx_enquiries_created` ON `enquiries` (`created_at`);
CREATE INDEX `idx_enquiries_mobile` ON `enquiries` (`mobile`);

-- Rate limiting for the enquiry form and admin sign-in (rows expire after a few minutes)
CREATE TABLE `rate_limits` (
  `bucket` VARCHAR(120) NOT NULL PRIMARY KEY,
  `hits` INT NOT NULL DEFAULT 0,
  `expires_at` INT NOT NULL
)$END

SQL;

$out = "-- Uni Edutech admission website: database (" . ($sqlite ? 'SQLite' : 'MySQL 5.7+ / MariaDB 10.3+') . ")\n"
    . "-- Generated " . gmdate('Y-m-d H:i') . " UTC from includes/data.php. Import into an empty database.\n"
    . "-- University facts and fees come from each university's official website; confirm fees before quoting them.\n\n"
    . ($sqlite ? "PRAGMA foreign_keys = OFF;\n\n" : "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n");
foreach (['rate_limits', 'enquiries', 'reviews', 'news', 'university_facts', 'university_courses', 'university_exams', 'university_approvals', 'universities', 'cities', 'course_exams', 'exams', 'courses', 'streams', 'settings'] as $t) $out .= "DROP TABLE IF EXISTS `$t`;\n";
$out .= "\n" . $schema . "\n";

$b = $d['brand'];
$out .= $ins('settings', ['setting_key', 'setting_value'], [['brand_name', $b['name']], ['tagline', $b['tagline']], ['phone', $b['phone']], ['email', $b['email']], ['address', $b['address']], ['admission_session', $d['admissionSession']]]);
$out .= $ins('streams', ['id', 'name', 'icon', 'sort_order'], array_map(fn($s, $i) => [$s['id'], $s['name'], $s['icon'], $i + 1], $d['streams'], array_keys($d['streams'])));
$out .= $ins('courses', ['name', 'full_name', 'stream_id', 'level', 'years', 'sort_order'], array_map(fn($c, $i) => [$c['name'], $c['full'], $c['stream'], $c['level'], $c['years'], $i + 1], $d['courses'], array_keys($d['courses'])));
// Exam guide lists are stored one point per line
$gl = fn(array $x, string $k) => isset($x['guide'][$k]) ? implode("
", $x['guide'][$k]) : null;
$out .= $ins('exams', ['id', 'name', 'full_name', 'stream_id', 'level', 'mode', 'apply_by', 'exam_date', 'result', 'official_url', 'papers_url', 'eligibility', 'syllabus', 'exam_pattern', 'how_to_prepare', 'previous_papers', 'sort_order'],
    array_map(fn($x, $i) => [$x['id'], $x['name'], $x['full'], $x['stream'], $x['level'], $x['mode'], $x['applyBy'], $x['examDate'], $x['result'], $x['guide']['official'] ?? null, $x['guide']['papersUrl'] ?? null,
        $gl($x, 'eligibility'), $gl($x, 'syllabus'), $gl($x, 'pattern'), $gl($x, 'prepare'), $gl($x, 'papers'), $i + 1], $d['exams'], array_keys($d['exams'])));
$ce = []; foreach ($d['courses'] as $c) foreach ($c['exams'] as $i => $x) $ce[] = [$c['name'], $x, $i + 1];
$out .= $ins('course_exams', ['course_name', 'exam_name', 'sort_order'], $ce);
$out .= $ins('cities', ['name', 'image', 'sort_order'], array_map(fn($c, $i) => [$c['name'], $c['img'], $i + 1], $d['cities'], array_keys($d['cities'])));

$u = $ap = $ux = $uc = $uf = [];
foreach ($d['partners'] as $i => $p) {
    $pl = $p['placement'] ?? [];
    $u[] = [$p['id'], $p['name'], $p['city'], $p['cityGroup'], $p['state'], $p['type'], $p['estd'], !empty($p['online']), $p['ranking'] ?? '', $p['website'] ?? '', $p['feeSource'] ?? '', $p['feeNote'] ?? null,
        $p['img'] ?? '', $p['photoCredit'][0] ?? null, $p['photoCredit'][1] ?? null, $pl['avg'] ?? null, $pl['high'] ?? null, $pl['pct'] ?? null, $pl['avgLabel'] ?? null, $pl['avgShort'] ?? null, $pl['highLabel'] ?? null,
        $p['placementNote'] ?? null, $p['placementSource'] ?? null, $p['admissionNote'] ?? null, $i + 1];
    foreach ($p['approvals'] as $k => $a) $ap[] = [$p['id'], $a, $k + 1];
    foreach ($p['exams'] as $k => $x) $ux[] = [$p['id'], $x, $k + 1];
    foreach ($p['courses'] as $k => $t) $uc[] = [$p['id'], $t[0], $t[2] ?? null, array_key_exists(3, $t) ? $t[3] : null, $t[1], $k + 1];
    foreach ($p['facts'] ?? [] as $k => [$label, $value]) $uf[] = [$p['id'], $label, $value, $k + 1];
}
$out .= $ins('universities', ['id', 'name', 'city', 'city_group', 'state', 'type', 'established', 'is_online', 'ranking', 'website', 'fee_source', 'fee_note', 'image', 'photo_credit_text', 'photo_credit_url',
    'placement_avg', 'placement_high', 'placement_pct', 'placement_avg_label', 'placement_avg_short', 'placement_high_label', 'placement_note', 'placement_source', 'admission_note', 'sort_order'], $u);
$out .= $ins('university_approvals', ['university_id', 'approval', 'sort_order'], $ap);
$out .= $ins('university_exams', ['university_id', 'exam_name', 'sort_order'], $ux);
$out .= $ins('university_courses', ['university_id', 'course_name', 'programme_name', 'years', 'first_year_fee', 'sort_order'], $uc);
$out .= $ins('university_facts', ['university_id', 'label', 'value', 'sort_order'], $uf);
$out .= $ins('news', ['title', 'tag', 'date_label', 'university_id', 'sort_order'], array_map(fn($n, $i) => [$n['title'], $n['tag'], $n['date'], $n['college'], $i + 1], $d['news'], array_keys($d['news'])));
$out .= $sqlite ? "PRAGMA foreign_keys = ON;\n" : "SET FOREIGN_KEY_CHECKS = 1;\n";

$file = $root . '/database/' . ($sqlite ? 'uni_edutech.sqlite.sql' : 'uni_edutech.sql');
if (!is_dir(dirname($file))) mkdir(dirname($file), 0775, true);
file_put_contents($file, $out);
echo "Wrote $file (" . strlen($out) . " bytes)\n";

<?php
/* University list with filters (stream, course, city, fees, exam) and sorting. */
require_once __DIR__ . '/includes/init.php';
$EP = site();
page_start(['active' => 'colleges', 'title' => 'Universities in India – Fees, Placements | ' . $EP['brand']['name'],
    'description' => 'Filter partner universities by stream, course, city, fees and entrance exam. Compare fees and placements.']);
?>
<?php
/* University listing: filters and sorting are done here in PHP from the URL (?stream=..&course=..);
   js/site.js only re-submits the filter form when a box is ticked. */
$cols = $EP['colleges'];
$FEES = [
    'lt1' => ['Below ₹1 Lakh', fn($f) => $f < 100000], '1to3' => ['₹1 – 3 Lakh', fn($f) => $f >= 100000 && $f < 300000],
    '3to5' => ['₹3 – 5 Lakh', fn($f) => $f >= 300000 && $f < 500000], 'gt5' => ['Above ₹5 Lakh', fn($f) => $f >= 500000],
];
$multi = function (string $k): array {
    $v = $_GET[$k] ?? [];
    $list = is_array($v) ? $v : explode(',', (string) $v);
    return array_values(array_filter(array_map(fn($x) => trim((string) $x), $list), 'strlen'));
};
$S = ['q' => trim((string) ($_GET['q'] ?? '')), 'stream' => $multi('stream'), 'course' => $multi('course'), 'city' => $multi('city'), 'type' => $multi('type'), 'fees' => $multi('fees'), 'exam' => $multi('exam')];
$sort = in_array($_GET['sort'] ?? '', ['rank', 'placement', 'feeLow', 'feeHigh'], true) ? $_GET['sort'] : 'rank';
$partnerOnly = !empty($_GET['partner']);

$count = fn(callable $fn) => count(array_filter($cols, $fn));
$groups = [
    ['key' => 'stream', 'title' => 'Stream', 'opts' => array_map(fn($s) => [$s['id'], $s['name'], $count(fn($c) => in_array($s['id'], $c['streams'], true))], offered_streams())],
    ['key' => 'course', 'title' => 'Course', 'search' => true, 'opts' => array_values(array_filter(array_map(fn($c) => [$c['name'], $c['name'], count(colleges_offering($c['name']))], $EP['courses']), fn($o) => $o[2]))],
    ['key' => 'city', 'title' => 'City', 'opts' => array_map(fn($g) => [$g, $g, $count(fn($c) => $c['cityGroup'] === $g)], array_values(array_unique(array_column($cols, 'cityGroup'))))],
    ['key' => 'type', 'title' => 'Ownership', 'opts' => array_values(array_filter(array_map(fn($t) => [$t, $t, $count(fn($c) => $c['type'] === $t)], ['Government', 'Private', 'Deemed']), fn($o) => $o[2]))],
    ['key' => 'fees', 'title' => 'Total Fees (1st year)', 'opts' => array_map(fn($k) => [$k, $FEES[$k][0], $count(fn($c) => (bool) array_filter($c['courses'], fn($x) => $x['fee'] !== null && $FEES[$k][1]($x['fee'])))], array_keys($FEES))],
    ['key' => 'exam', 'title' => 'Exam Accepted', 'opts' => array_values(array_filter(array_map(fn($x) => [$x['name'], $x['name'], $count(fn($c) => in_array($x['name'], $c['exams'], true))], $EP['exams']), fn($o) => $o[2]))],
];
sort($groups[2]['opts']);

$matches = function (array $c) use ($S, $FEES, $partnerOnly): bool {
    if ($S['q'] !== '') {
        $hay = array_merge([$c['name'], $c['city'], $c['state']], array_column($c['courses'], 'course'), array_column($c['courses'], 'programme'), $c['exams']);
        if (!array_filter($hay, fn($s) => stripos($s, $S['q']) !== false)) return false;
    }
    if ($S['stream'] && !array_intersect($S['stream'], $c['streams'])) return false;
    if ($S['course'] && !array_intersect($S['course'], array_column($c['courses'], 'course'))) return false;
    if ($S['city'] && !in_array($c['cityGroup'], $S['city'], true)) return false;
    if ($S['type'] && !in_array($c['type'], $S['type'], true)) return false;
    if ($S['fees'] && !array_filter($c['courses'], fn($x) => (bool) array_filter($S['fees'], fn($id) => isset($FEES[$id]) && $x['fee'] !== null && $FEES[$id][1]($x['fee'])))) return false;
    if ($S['exam'] && !array_intersect($S['exam'], $c['exams'])) return false;
    if ($partnerOnly && empty($c['partner'])) return false;
    return true;
};
// The fee shown on a card follows the selected course/stream when there is one
$focus = function (array $c) use ($S): array {
    $pool = priced($c['courses']);
    foreach ($pool as $x) if (in_array($x['course'], $S['course'], true)) return $x;
    foreach ($c['courses'] as $x) if (in_array($x['course'], $S['course'], true)) return $x;
    foreach ($pool as $x) if (in_array($x['stream'], $S['stream'], true)) return $x;
    $cheapest = $pool[0]; foreach ($pool as $x) if ($x['fee'] !== null && ($cheapest['fee'] === null || $x['fee'] < $cheapest['fee'])) $cheapest = $x;
    return $cheapest;
};
$list = array_values(array_filter($cols, $matches));
usort($list, match ($sort) {
    'placement' => fn($a, $b) => ($b['placement']['avg'] ?? -1) <=> ($a['placement']['avg'] ?? -1),
    'feeLow' => fn($a, $b) => $focus($a)['fee'] <=> $focus($b)['fee'],
    'feeHigh' => fn($a, $b) => $focus($b)['fee'] <=> $focus($a)['fee'],
    default => fn($a, $b) => $a['rank'] <=> $b['rank'],
});

// Active filter chips: each links to the same URL without that one value
$chips = [];
$without = function (string $k, string $v) use ($S, $sort, $partnerOnly): string {
    $p = $S; $p[$k] = is_array($p[$k]) ? array_values(array_diff($p[$k], [$v])) : '';
    $p = array_filter(array_map(fn($x) => is_array($x) ? implode(',', $x) : $x, $p), 'strlen');
    if ($sort !== 'rank') $p['sort'] = $sort; if ($partnerOnly) $p['partner'] = 1;
    return '/colleges.php' . ($p ? '?' . q($p) : '');
};
if ($S['q'] !== '') $chips[] = ['“' . $S['q'] . '”', $without('q', $S['q'])];
foreach (['stream', 'course', 'city', 'type', 'exam'] as $k) foreach ($S[$k] as $v) $chips[] = [$k === 'stream' ? stream_info($v)['name'] : $v, $without($k, $v)];
foreach ($S['fees'] as $v) if (isset($FEES[$v])) $chips[] = [$FEES[$v][0], $without('fees', $v)];

$what = count($S['course']) === 1 ? $S['course'][0] : (count($S['stream']) === 1 ? stream_info($S['stream'][0])['name'] : (count($S['exam']) === 1 ? $S['exam'][0] . ' Accepting' : 'Top'));
$where = count($S['city']) === 1 ? ($S['city'][0] === 'Online' ? ' — Online' : ' in ' . $S['city'][0]) : ' in India';
$heading = $S['q'] !== '' ? 'Results for “' . $S['q'] . '”' : "$what Universities$where";
?>
<section class="page-banner">
  <div class="container">
    <div class="crumbs"><a href="/">Home</a> › Universities</div>
    <h1><?= e($heading) ?></h1>
    <p>Filter by stream, course, city, fees and exam.</p>
  </div>
</section>

<main class="container listing">
  <aside class="card filters" id="filters" aria-label="Filters">
    <form id="filterForm" action="/colleges.php" method="get">
      <div class="filters-head"><b>Filters</b><span><a class="btn btn-ghost btn-sm" href="/colleges.php">Clear all</a> <button type="button" class="btn btn-ghost btn-sm mobile-filter-btn" id="closeFilters" aria-label="Close filters">✕</button></span></div>
      <?php if ($S['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($S['q']) ?>"><?php endif; ?>
      <?php if ($partnerOnly): ?><input type="hidden" name="partner" value="1"><?php endif; ?>
      <?php foreach ($groups as $g): ?>
      <div class="fgroup"><h5><?= e($g['title']) ?></h5>
        <?php if (!empty($g['search'])): ?><input class="fsearch" type="search" placeholder="Search <?= e(strtolower($g['title'])) ?>" data-fsearch><?php endif; ?>
        <div class="flist">
          <?php foreach ($g['opts'] as [$v, $l, $n]): ?>
          <label data-label="<?= e(strtolower($l)) ?>"><input type="checkbox" name="<?= e($g['key']) ?>[]" value="<?= e($v) ?>"<?= in_array($v, $S[$g['key']], true) ? ' checked' : '' ?>> <?= e($l) ?><small><?= $n ?></small></label>
          <?php endforeach; ?>
        </div></div>
      <?php endforeach; ?>
      <noscript><button class="btn btn-accent btn-block" type="submit">Apply filters</button></noscript>
    </form>
  </aside>

  <section>
    <div class="list-bar">
      <div><button class="btn btn-outline btn-sm mobile-filter-btn" id="openFilters" type="button">⚙ Filters</button> <b><?= count($list) ?> universit<?= count($list) === 1 ? 'y' : 'ies' ?> found</b></div>
      <label class="small muted">Sort by
        <select id="sort" form="filterForm" name="sort" data-autosubmit>
          <?php foreach (['rank' => 'Ranking', 'placement' => 'Highest avg. package', 'feeLow' => 'Fees: low to high', 'feeHigh' => 'Fees: high to low'] as $v => $l): ?>
          <option value="<?= $v ?>"<?= $sort === $v ? ' selected' : '' ?>><?= e($l) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
    </div>
    <div class="active-filters"><?php foreach ($chips as [$label, $href]): ?><span class="chip"><?= e($label) ?><a href="<?= e($href) ?>" aria-label="Remove <?= e($label) ?>">×</a></span><?php endforeach; ?></div>
    <div id="results">
      <?php foreach ($list as $c): $fc = $focus($c); ?>
      <article class="card college-card">
        <a class="cc-img" href="/college.php?id=<?= e($c['id']) ?>" style="background-image:url('/<?= e($c['img']) ?>'),linear-gradient(135deg,#c7d7f5,#1f4fa3)" aria-label="<?= e($c['name']) ?>"><span class="rank-tag">Admission partner · <?= e($c['session']) ?></span></a>
        <div class="cc-body">
          <div class="cc-title"><?= logo($c) ?><div><h3><a href="/college.php?id=<?= e($c['id']) ?>"><?= e($c['name']) ?></a></h3>
            <div class="meta"><span>📍 <?= place($c) ?></span><span><?= e($c['type']) ?></span><span>Estd. <?= e($c['estd']) ?></span><?= stars($c['rating']) ?></div><?= partner_tag($c) ?></div></div>
          <div class="cc-stats"><div><span><?= e($fc['course']) ?> fees (1st yr)</span><b><?= $fc['fee'] === null ? 'Ask counsellor' : fee($fc['fee']) ?></b></div><div><span><?= e($c['placement']['avgShort'] ?? 'Avg. package') ?></span><b><?= lpa($c['placement']['avg']) ?></b></div><div><span>Highest package</span><b><?= lpa($c['placement']['high']) ?></b></div><div><span>Approvals</span><b><?= e(implode(', ', array_slice($c['approvals'], 0, 2))) ?></b></div></div>
          <div class="cc-courses"><?php foreach (array_slice(array_values(array_unique(array_column($c['courses'], 'course'))), 0, 6) as $cn): ?><span class="badge<?= in_array($cn, $S['course'], true) ? ' blue' : '' ?>"><?= e($cn) ?></span><?php endforeach; ?><?= $c['exams'] ? '<span class="badge orange">Exams: ' . e(implode(', ', array_slice($c['exams'], 0, 3))) . '</span>' : '' ?></div>
          <div class="cc-foot"><button class="btn btn-ghost btn-sm" data-compare="<?= e($c['id']) ?>">+ Add to Compare</button>
            <div class="btns"><button class="btn btn-outline btn-sm" data-enquire="brochure" data-college="<?= e($c['id']) ?>">↓ Brochure</button><button class="btn btn-accent btn-sm" data-enquire="apply" data-college="<?= e($c['id']) ?>" data-course="<?= e($fc['course']) ?>">Apply Now</button></div></div>
        </div></article>
      <?php endforeach; ?>
      <?php if (!$list): ?>
      <div class="card empty"><div class="ico">🔎</div><h3>No universities match these filters</h3><p class="muted">Try removing a filter, or ask a counsellor to find options for you.</p><button class="btn btn-accent" data-enquire="counselling">Get Free Counselling</button></div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php page_end();

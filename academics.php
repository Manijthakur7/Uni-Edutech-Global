<?php
/* Academics: choose a discipline, then a programme.  academics.php  |  academics.php?d=cse&level=UG */
require_once __DIR__ . '/includes/init.php';
$EP = site();
$d = discipline_info($_GET['d'] ?? null);
$levels = ['all' => 'All programmes', 'UG' => 'After 12th (UG)', 'PG' => 'After Graduation (PG)'];
$level = isset($levels[$_GET['level'] ?? '']) ? $_GET['level'] : 'all';
$isPg = fn(array $x) => in_array($x['level'], ['PG', 'Doctorate'], true);
$inLevel = fn(array $x, string $lv) => $lv === 'all' || ($lv === 'PG' ? $isPg($x) : !$isPg($x));
$counts = [];   // programmes per discipline at the chosen level
foreach (disciplines() as [$id]) $counts[$id] = count(array_filter(discipline_programmes($id), fn($r) => $inLevel($r[1], $level)));
page_start(['active' => 'academics',
    'title' => ($d ? $d['name'] . ' Programmes, Fees & Admission ' . $EP['admissionSession'] : 'Academics – Programmes by Discipline') . ' | ' . $EP['brand']['name'],
    'description' => $d ? 'All ' . $d['name'] . ' programmes at our partner universities with duration, first-year fees and admission help.'
        : 'Choose a discipline to see every programme, its duration and first-year fees at our partner universities.']);

$link = fn(array $p) => '/academics.php?' . q(array_filter($p + ['level' => $level === 'all' ? null : $level]));
?>
<section class="page-banner">
  <div class="container">
    <div class="crumbs"><a href="/">Home</a> › <?php if ($d): ?><a href="/academics.php">Academics</a> › <?= e($d['name']) ?><?php else: ?>Academics<?php endif; ?></div>
    <h1><?= $d ? e($d['name']) : ($level === 'all' ? 'Academics' : e($levels[$level])) ?></h1>
    <p><?= $d ? 'Every ' . e($d['name']) . ' programme at our partner universities, with duration and first-year fees for Admission ' . e($EP['admissionSession']) . '.'
        : 'Choose your discipline to see every programme, its duration and fees at our partner universities.' ?></p>
  </div>
</section>

<main class="container section acad-layout">
  <aside class="card acad-side" aria-label="Disciplines">
    <h5>Disciplines</h5>
    <?php foreach (disciplines() as [$id, $name]): ?>
    <a href="<?= $link(['d' => $id]) ?>"<?= $d && $d['id'] === $id ? ' class="on" aria-current="page"' : '' ?>><span><?= e($name) ?></span><small><?= $counts[$id] ?? 0 ?></small></a>
    <?php endforeach; ?>
  </aside>

  <div class="acad-main">
  <?php if (!$d): ?>
    <div class="acad-grid">
      <?php foreach (disciplines() as [$id, $name]): $n = $counts[$id] ?? 0; ?>
      <a class="card acad-card" href="<?= $link(['d' => $id]) ?>"><b><?= e($name) ?></b><span><?= $n ? $n . ' programme' . ($n === 1 ? '' : 's') : 'Ask our counsellor' ?> →</span></a>
      <?php endforeach; ?>
    </div>
  <?php else:
    $all = discipline_programmes($d['id']);
    $rows = array_values(array_filter($all, fn($r) => $inLevel($r[1], $level)));
    $byUni = [];
    foreach ($rows as [$c, $x]) { $byUni[$c['id']]['c'] = $c; $byUni[$c['id']]['x'][] = $x; } ?>
    <div class="tabs acad-levels">
      <?php foreach ($levels as $k => $label):
        $n = count(array_filter($all, fn($r) => $inLevel($r[1], $k))); ?>
      <a class="tab<?= $k === $level ? ' active' : '' ?>" href="/academics.php?<?= q(array_filter(['d' => $d['id'], 'level' => $k === 'all' ? null : $k])) ?>"><?= e($label) ?> (<?= $n ?>)</a>
      <?php endforeach; ?>
    </div>

    <?php if (!$rows): ?>
    <div class="card acad-empty">
      <h3>No <?= e($d['name']) ?> programmes listed<?= $level !== 'all' ? ' at this level' : '' ?> yet</h3>
      <p class="muted">Our counsellors can tell you which partner universities offer this discipline for Admission <?= e($EP['admissionSession']) ?>.</p>
      <button class="btn btn-accent" data-enquire="counselling">Talk to an Expert</button>
    </div>
    <?php endif; ?>

    <?php foreach ($byUni as ['c' => $c, 'x' => $list]): ?>
    <section class="card c-sec acad-uni">
      <div class="acad-uni-head"><?= logo($c) ?><div><h2><a href="/college.php?id=<?= e($c['id']) ?>"><?= e($c['name']) ?></a></h2>
        <span class="muted small"><?= place($c) ?> ·<?= count($list) ?> programme<?= count($list) === 1 ? '' : 's' ?></span></div></div>
      <div class="table-wrap"><table class="dtable"><thead><tr><th>Programme</th><th>Duration</th><th>1st Year Fees</th><th></th></tr></thead><tbody>
        <?php foreach ($list as $x): ?>
        <tr><td><b><?= e($x['programme']) ?></b><div class="muted small"><?= e($x['level'] === 'UG' ? 'After 12th' : ($x['level'] === 'Diploma' ? 'Diploma' : 'After graduation')) ?></div></td>
          <td data-label="Duration"><?= e(years_label($x['years'])) ?></td>
          <td data-label="1st year fees"><?= $x['fee'] === null ? '<span class="muted">Ask counsellor</span>' : '<b style="color:var(--green)">' . fee($x['fee']) . '</b>' ?></td>
          <td class="td-act"><button class="btn btn-accent btn-sm" data-enquire="apply" data-college="<?= e($c['id']) ?>" data-course="<?= e($x['programme']) ?>">Apply</button></td></tr>
        <?php endforeach; ?>
      </tbody></table></div>
    </section>
    <?php endforeach; ?>
    <p class="muted small">Fees are first-year tuition before scholarships, as published by each university; hostel, exam and other charges are extra. See each university’s page for fee notes and sources.</p>
  <?php endif; ?>
  </div>
</main>

<?php page_end();

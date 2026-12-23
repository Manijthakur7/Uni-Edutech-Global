<?php
/* One entrance exam: eligibility, syllabus, pattern, how to prepare, previous papers.  exam.php?id=jee-main#syllabus */
require_once __DIR__ . '/includes/init.php';
$EP = site();
$x = null;
foreach ($EP['exams'] as $ex) if ($ex['id'] === ($_GET['id'] ?? '')) $x = $ex;
if (!$x) not_found('Exam not found');
$g = ($x['guide'] ?? []) + ['official' => '', 'papersUrl' => '', 'eligibility' => [], 'syllabus' => [], 'pattern' => [], 'prepare' => [], 'papers' => []];
page_start(['active' => 'exams', 'title' => $x['name'] . ' 2027 – Eligibility, Syllabus, Exam Pattern, Preparation | ' . $EP['brand']['name'],
    'description' => $x['name'] . ' 2027 (' . $x['full'] . '): eligibility, syllabus, exam pattern, how to prepare and previous year question papers.']);
?>
<?php
$sections = exam_sections();
$accepting = array_values(array_filter($EP['colleges'], fn($c) => in_array($x['name'], $c['exams'], true)));
$forCourses = array_column(array_filter($EP['courses'], fn($c) => in_array($x['name'], $c['exams'], true)), 'name');
$st = stream_info($x['stream']);
$safeUrl = fn(string $u) => preg_match('#^https://#', $u) ? $u : '';
?>
<section class="page-banner">
  <div class="container">
    <div class="crumbs"><a href="/">Home</a> › <a href="/exams.php">Exams</a> › <?= e($x['name']) ?></div>
    <h1><?= e($x['name']) ?> 2027</h1>
    <p><?= e($x['full']) ?> · <?= e(exam_stream_name($x['stream'])) ?> · <?= e($x['level']) ?> level · <?= e($x['mode']) ?></p>
  </div>
</section>

<main class="container section exam-layout">
  <aside class="card exam-side" aria-label="On this page">
    <h5>On this page</h5>
    <?php foreach ($sections as $sid => $label): ?><a href="#<?= e($sid) ?>"><?= e($label) ?></a><?php endforeach; ?>
    <?php if ($safeUrl($g['official'])): ?><a class="btn btn-ghost btn-sm" href="<?= e($safeUrl($g['official'])) ?>" target="_blank" rel="noopener">Official website ↗</a><?php endif; ?>
    <button class="btn btn-accent btn-sm" data-enquire="counselling" data-course="<?= e($forCourses[0] ?? '') ?>">Get exam guidance</button>
  </aside>

  <div class="exam-main">
    <section class="card c-sec">
      <div class="exam-dates"><div><span>Apply by*</span><b><?= e($x['applyBy']) ?></b></div><div><span>Exam date*</span><b><?= e($x['examDate']) ?></b></div><div><span>Result*</span><b><?= e($x['result']) ?></b></div><div><span>For courses</span><b><?= e(implode(', ', $forCourses) ?: '—') ?></b></div></div>
      <p class="muted small" style="margin-top:10px">*Dates are tentative. Exam rules can change every year — always confirm with the latest official information bulletin<?= $safeUrl($g['official']) ? ' on <a href="' . e($safeUrl($g['official'])) . '" target="_blank" rel="noopener">the official website</a>' : '' ?>.</p>
    </section>

    <?php foreach (['eligibility', 'syllabus', 'pattern', 'prepare', 'papers'] as $k): ?>
    <section class="card c-sec exam-sec" id="<?= e($k) ?>">
      <h2><?= e($x['name']) ?> <?= e($sections[$k]) ?></h2>
      <?php if ($g[$k]): ?>
      <ul class="exam-points"><?php foreach ($g[$k] as $pt): ?><li><?= e($pt) ?></li><?php endforeach; ?></ul>
      <?php else: ?>
      <p class="muted">Details will be added soon. Ask our counsellor for the latest information.</p>
      <?php endif; ?>
      <?php if ($k === 'papers' && $safeUrl($g['papersUrl'])): ?>
      <a class="btn btn-accent btn-sm" href="<?= e($safeUrl($g['papersUrl'])) ?>" target="_blank" rel="noopener">Open official papers &amp; mock tests ↗</a>
      <?php endif; ?>
    </section>
    <?php endforeach; ?>

    <section class="card c-sec">
      <h2>Partner universities accepting <?= e($x['name']) ?></h2>
      <div class="cc-courses" style="margin-top:8px">
        <?php foreach ($accepting as $c): ?><a class="chip" href="/college.php?id=<?= e($c['id']) ?>"><?= logo($c, 'xs') ?> <?= e($c['name']) ?></a><?php endforeach; ?>
        <?php if (!$accepting): ?><span class="muted small">None of our partner universities lists <?= e($x['name']) ?> yet. <a class="link" href="#" data-enquire="counselling">Ask a counsellor</a> about admission options.</span><?php endif; ?>
      </div>
    </section>
  </div>
</main>

<?php page_end();

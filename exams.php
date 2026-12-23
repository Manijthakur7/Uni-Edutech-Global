<?php
/* Entrance exams with tentative dates. */
require_once __DIR__ . '/includes/init.php';
$EP = site();
page_start(['active' => 'exams', 'title' => 'Entrance Exams 2027 – Dates, Pattern, Universities | ' . $EP['brand']['name'],
    'description' => 'Key dates for JEE Main, NEET UG, CAT, CUET UG, CLAT and other entrance exams, and universities that accept them.']);
?>
<?php
/* Entrance exams with tentative dates and the partner universities that accept each one. */
$examStreams = array_values(array_filter($EP['streams'], fn($s) => (bool) array_filter($EP['exams'], fn($x) => $x['stream'] === $s['id'])));
?>
<section class="page-banner">
  <div class="container">
    <div class="crumbs"><a href="/">Home</a> › Exams</div>
    <h1>Entrance Exams 2027</h1>
    <p>Application windows, exam dates and universities that accept each exam. <b>*All dates are tentative</b> — always confirm on the official exam website.</p>
  </div>
</section>

<main class="container section">
  <div class="tabs" role="tablist" data-tabs="exams" data-filter-cards>
    <button class="tab active" data-id="all">All Exams</button>
    <?php foreach ($examStreams as $s): ?><button class="tab" data-id="<?= e($s['id']) ?>"><?= e($s['name']) ?></button><?php endforeach; ?>
  </div>
  <div class="grid g-2">
    <?php foreach ($EP['exams'] as $x):
      $accepting = array_values(array_filter($EP['colleges'], fn($c) => in_array($x['name'], $c['exams'], true)));
      $forCourses = array_column(array_filter($EP['courses'], fn($c) => in_array($x['name'], $c['exams'], true)), 'name');
      $st = stream_info($x['stream']); ?>
    <article class="card exam-card" id="<?= e($x['id']) ?>" data-stream="<?= e($x['stream']) ?>">
      <div class="exam-top"><div class="exam-ico"><?= $st['icon'] ?></div><div><h3><a href="/exam.php?id=<?= e($x['id']) ?>"><?= e($x['name']) ?> 2027</a></h3><small><?= e($x['full']) ?></small></div></div>
      <div><span class="badge blue"><?= e($x['level']) ?></span> <span class="badge"><?= e($x['mode']) ?></span> <span class="badge"><?= e($st['name']) ?></span></div>
      <div class="exam-dates"><div><span>Apply by*</span><b><?= e($x['applyBy']) ?></b></div><div><span>Exam date*</span><b><?= e($x['examDate']) ?></b></div><div><span>Result*</span><b><?= e($x['result']) ?></b></div><div><span>For courses</span><b><?= e(implode(', ', $forCourses) ?: '—') ?></b></div></div>
      <div><b class="small">Partner universities accepting <?= e($x['name']) ?></b>
        <div class="cc-courses" style="margin-top:8px">
          <?php foreach (array_slice($accepting, 0, 5) as $c): ?><a class="chip" href="/college.php?id=<?= e($c['id']) ?>"><?= logo($c, 'xs') ?> <?= e($c['name']) ?></a><?php endforeach; ?>
          <?php if (!$accepting): ?><span class="muted small">None listed yet</span><?php endif; ?>
        </div></div>
      <div class="prog-links"><a class="link" href="/exam.php?id=<?= e($x['id']) ?>">Full exam guide →</a><?php if ($accepting): ?><a class="link" href="/colleges.php?<?= q(['exam' => $x['name']]) ?>">All <?= count($accepting) ?> universit<?= count($accepting) === 1 ? 'y' : 'ies' ?> →</a><?php endif; ?><a class="link" href="#" data-enquire="counselling" data-course="<?= e($forCourses[0] ?? '') ?>">Get exam guidance</a></div>
    </article>
    <?php endforeach; ?>
  </div>
</main>

<?php page_end();

<?php
/* Home page. */
require_once __DIR__ . '/includes/init.php';
$EP = site();
page_start();
?>
<?php
/* Home page. Tabbed sections are all rendered here; js/site.js only switches which panel shows. */
$cols = $EP['colleges'];
$streams = offered_streams();
$totalCourses = array_sum(array_map(fn($c) => count($c['courses']), $cols));
$tabs = function (string $group, array $items, string $active) {
    $out = '<div class="tabs" role="tablist" data-tabs="' . e($group) . '">';
    foreach ($items as $t) $out .= '<button class="tab' . ($t['id'] === $active ? ' active' : '') . '" data-id="' . e($t['id']) . '" role="tab" aria-selected="' . ($t['id'] === $active ? 'true' : 'false') . '">' . e($t['name']) . '</button>';
    return $out . '</div>';
};
$examStreams = array_values(array_filter($EP['streams'], fn($s) => (bool) array_filter($EP['exams'], fn($x) => $x['stream'] === $s['id'])));
?>
<main>
  <section class="hero">
    <div class="container">
      <h1>Find the Right University for You</h1>
      <p class="lead">Explore universities, courses and exams — compare fees, placements and reviews in one place.</p>
      <form class="search-box hero-search" action="/colleges.php" role="search">
        <span class="s-ico" aria-hidden="true">🔍</span>
        <input name="q" type="search" autocomplete="off" placeholder="Search for universities, exams, courses and more…" aria-label="Search universities, exams, courses">
        <button class="btn btn-accent" type="submit">Search</button>
        <div class="suggest" hidden></div>
      </form>
      <div class="hero-chips"><span>Popular:</span>
        <?php foreach (['B.Tech', 'MBA', 'BBA', 'BCA', 'B.Com'] as $c): ?><a href="/colleges.php?<?= q(['course' => $c]) ?>"><?= e($c) ?></a><?php endforeach; ?>
        <?php foreach (array_slice($EP['exams'], 0, 3) as $x): ?><a href="/exam.php?id=<?= e($x['id']) ?>"><?= e($x['name']) ?></a><?php endforeach; ?>
      </div>
      <div class="hero-stats">
        <div><b><?= count($cols) ?></b><span>Partner Universities</span></div>
        <div><b><?= $totalCourses ?>+</b><span>Programmes</span></div>
        <div><b><?= count($EP['exams']) ?></b><span>Entrance Exams</span></div>
        <div><b>24/7</b><span>Counselling Support</span></div>
      </div>
    </div>
  </section>

  <section class="section white" id="programs">
    <div class="container">
      <div class="sec-head"><div><h2>Explore Programs</h2><p>Browse courses by stream and find universities that offer them.</p></div></div>
      <?= $tabs('prog', $streams, $streams[0]['id'] ?? '') ?>
      <?php foreach ($streams as $i => $s): ?>
      <div class="grid g-4" data-panel="prog" data-id="<?= e($s['id']) ?>"<?= $i ? ' hidden' : '' ?>>
        <?php foreach ($EP['courses'] as $c): if ($c['stream'] !== $s['id']) continue; $offered = colleges_offering($c['name']); if (!$offered) continue;
          $fees = array_filter(array_map(fn($col) => course_fee($col, $c['name']), $offered), fn($v) => $v !== null);
          $ex = $c['exams'] ? exam_by_name($c['exams'][0]) : null; ?>
        <div class="card prog-card"><div class="prog-top"><div><h3><?= e($c['name']) ?></h3><small><?= e($c['full']) ?></small></div><span class="lvl"><?= e($c['level']) ?></span></div>
          <div class="prog-stats"><div><b><?= e($c['years']) ?> Yrs</b>Duration</div><div><b><?= count($offered) ?></b>Universities</div><div><b><?= $fees ? fee(min($fees)) . '+' : 'Ask' ?></b>Fees / yr</div></div>
          <div class="prog-links"><a class="link" href="/colleges.php?<?= q(['course' => $c['name']]) ?>">Top Universities</a><?= $ex ? '<a class="link" href="/exams.php#' . e($ex['id']) . '">' . e($ex['name']) . '</a>' : '<span class="muted">Direct admission</span>' ?><a class="link" href="#" data-enquire="counselling" data-course="<?= e($c['name']) ?>">Enquire</a></div></div>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section" id="top-colleges">
    <div class="container">
      <div class="sec-head"><div><h2>Our Partner Universities</h2><p>Admission Session <?= e($EP['admissionSession']) ?> — LPU, Shoolini, Bennett and Online Manipal (MUJ &amp; Sikkim Manipal).</p></div><a class="link" href="/colleges.php?sort=rank">View all universities →</a></div>
      <?= $tabs('rank', array_merge([['id' => 'all', 'name' => 'All']], $streams), 'all') ?>
      <?php foreach (array_merge([['id' => 'all']], $streams) as $i => $s): $list = array_values(array_filter($cols, fn($c) => $s['id'] === 'all' || in_array($s['id'], $c['streams'], true))); ?>
      <div class="table-wrap" data-panel="rank" data-id="<?= e($s['id']) ?>"<?= $i ? ' hidden' : '' ?>><table class="rank-table"><thead><tr><th>Rank</th><th>University</th><th>Course Fees</th><th>Placement</th><th>User Reviews</th><th>Ranking</th></tr></thead><tbody>
        <?php foreach (array_slice($list, 0, 8) as $n => $c):
          $main = current(array_filter(priced($c['courses']), fn($x) => $s['id'] === 'all' || $x['stream'] === $s['id'])) ?: priced($c['courses'])[0]; ?>
        <tr><td><span class="rk">#<?= $n + 1 ?></span></td>
          <td><div class="ccell"><?= logo($c) ?><div><a class="cname" href="/college.php?id=<?= e($c['id']) ?>"><?= e($c['name']) ?></a><div class="meta"><?= place($c) ?> · <?= e(implode(', ', $c['approvals'])) ?></div>
            <div class="row-actions"><button data-enquire="apply" data-college="<?= e($c['id']) ?>">→ Apply Now</button><button data-enquire="brochure" data-college="<?= e($c['id']) ?>">↓ Download Brochure</button></div></div></div></td>
          <td class="fee" data-label="Course fees"><b><?= fee($main['fee']) ?></b><small><?= e($main['course']) ?> · 1st year fees</small></td>
          <td class="plc" data-label="Placement"><b><?= lpa($c['placement']['avg']) ?></b><small><?= e($c['placement']['avgShort'] ?? 'Average package') ?></small><b><?= lpa($c['placement']['high']) ?></b><small>Highest package</small></td>
          <td data-label="Reviews"><?= stars($c['rating']) ?></td>
          <td data-label="Ranking"><?= partner_tag($c) ?><small class="muted" style="display:block;margin-top:4px"><?= e($c['ranking']) ?></small></td></tr>
        <?php endforeach; ?>
      </tbody></table></div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section white" id="cities">
    <div class="container">
      <div class="sec-head"><div><h2>Study Places</h2><p>Where our partner universities are — or study online.</p></div></div>
      <div class="grid g-4 cities">
        <?php foreach ($EP['cities'] as $ct): $n = count(array_filter($cols, fn($c) => $c['cityGroup'] === $ct['name'])); $img = str_starts_with($ct['img'], 'http') ? $ct['img'] : '/' . $ct['img']; ?>
        <a class="city" href="/colleges.php?<?= q(['city' => $ct['name']]) ?>" style="background-image:linear-gradient(135deg,rgba(31,79,163,.2),rgba(15,28,51,.3)),url('<?= e($img) ?>'),linear-gradient(135deg,#1f4fa3,#0f1c33)"><div><b><?= e($ct['name']) ?></b><span><?= $n ?> partner universit<?= $n === 1 ? 'y' : 'ies' ?></span></div></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section" id="exams">
    <div class="container">
      <div class="sec-head"><div><h2>Upcoming Entrance Exams</h2><p>Key dates for major exams. Dates are tentative — always confirm on the official website.</p></div><a class="link" href="/exams.php">All exams →</a></div>
      <?= $tabs('exam', array_merge([['id' => 'all', 'name' => 'All']], $examStreams), 'all') ?>
      <?php foreach (array_merge([['id' => 'all']], $examStreams) as $i => $s): ?>
      <div class="grid g-3" data-panel="exam" data-id="<?= e($s['id']) ?>"<?= $i ? ' hidden' : '' ?>>
        <?php foreach (array_slice(array_values(array_filter($EP['exams'], fn($x) => $s['id'] === 'all' || $x['stream'] === $s['id'])), 0, 6) as $x): ?>
        <div class="card exam-card">
          <div class="exam-top"><div class="exam-ico"><?= stream_info($x['stream'])['icon'] ?></div><div><h3><?= e($x['name']) ?></h3><small><?= e($x['full']) ?></small></div></div>
          <div><span class="badge blue"><?= e($x['level']) ?></span> <span class="badge"><?= e($x['mode']) ?></span></div>
          <div class="exam-dates"><div><span>Apply by*</span><b><?= e($x['applyBy']) ?></b></div><div><span>Exam date*</span><b><?= e($x['examDate']) ?></b></div></div>
          <div class="prog-links"><a class="link" href="/exam.php?id=<?= e($x['id']) ?>">Exam details</a><a class="link" href="/colleges.php?<?= q(['exam' => $x['name']]) ?>">Accepting universities</a></div></div>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section white" id="compare">
    <div class="container">
      <div class="sec-head"><div><h2>Compare Universities</h2><p>Side-by-side fees, placements, ratings and courses.</p></div><a class="link" href="/compare.php">Compare any universities →</a></div>
      <div class="grid g-3">
        <?php foreach ([['lpu', 'shoolini'], ['lpu', 'bennett'], ['shoolini', 'bennett']] as [$a, $b]): $A = college($a); $B = college($b); if (!$A || !$B) continue; ?>
        <div class="card vs-card"><div class="vs-row">
          <div class="side"><?= logo($A) ?><span><?= e($A['name']) ?></span><?= stars($A['rating']) ?></div><span class="vs">VS</span>
          <div class="side"><?= logo($B) ?><span><?= e($B['name']) ?></span><?= stars($B['rating']) ?></div></div>
          <a class="btn btn-outline btn-block" href="/compare.php?ids=<?= e("$a,$b") ?>">Compare Now</a></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section" id="news">
    <div class="container">
      <div class="sec-head"><div><h2>Latest News &amp; Admission Alerts</h2><p>Updates from our partner universities.</p></div></div>
      <div class="grid g-3">
        <?php foreach ($EP['news'] as $n): $c = college($n['college']); if (!$c) continue; ?>
        <article class="card news-card"><div class="news-img" style="background-image:url('/<?= e($c['img']) ?>'),linear-gradient(135deg,#c7d7f5,#eaf1fc)"></div>
          <div class="news-body"><span><span class="badge orange"><?= e($n['tag']) ?></span></span><h3><a href="/college.php?id=<?= e($c['id']) ?>"><?= e($n['title']) ?></a></h3><small><?= e($n['date']) ?></small></div></article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section white" id="about">
    <div class="container">
      <div class="sec-head"><div><h2>Why Students Choose <?= e($EP['brand']['name']) ?></h2></div></div>
      <div class="grid g-4">
        <div class="card why"><div class="ico">🎯</div><h3>Unbiased Guidance</h3><p>Free one-on-one counselling matched to your scores, goals and budget.</p></div>
        <div class="card why"><div class="ico">🏫</div><h3>Official Information</h3><p>Approvals and fees taken from each university's official website.</p></div>
        <div class="card why"><div class="ico">📝</div><h3>End-to-End Admission</h3><p>Forms, documents and deadlines handled by a dedicated advisor.</p></div>
        <div class="card why"><div class="ico">💰</div><h3>Scholarships &amp; Loans</h3><p>Help finding merit scholarships and education-loan partners.</p></div>
      </div>
    </div>
  </section>

  <?php if ($EP['reviews']): ?>
  <section class="section" id="reviews">
    <div class="container">
      <div class="sec-head"><div><h2>What Students Say</h2><p>Reviews from students at our partner universities.</p></div><a class="link" href="#" data-enquire="review">Write a review →</a></div>
      <div class="grid g-4">
        <?php foreach ($EP['reviews'] as $r): $c = college($r['college']); ?>
        <div class="card review"><?= stars($r['rating']) ?><p>“<?= e($r['text']) ?>”</p><div class="who"><span class="avatar"><?= e(mb_substr($r['name'], 0, 1)) ?></span><div><b><?= e($r['name']) ?></b><div class="muted small"><?= e($r['course']) ?><?= $c ? ' · <a class="link" href="/college.php?id=' . e($c['id']) . '">' . e($c['name']) . '</a>' : '' ?></div></div></div></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>
</main>

<?php page_end();

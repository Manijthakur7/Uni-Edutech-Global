<?php
/* One university: college.php?id=lpu */
require_once __DIR__ . '/includes/init.php';
$EP = site();
$c = college($_GET['id'] ?? '');
if (!$c) not_found('University not found');
page_start(['title' => "{$c['name']}, {$c['city']} – Courses, Fees, Admission {$c['session']}, Placements | {$EP['brand']['name']}",
    'description' => mb_substr($c['about'], 0, 160)]);
?>
<?php
/* One university: highlights, courses & fees, admission, placements, reviews, similar universities. Uses $c. */
$pl = $c['placement'];
$similar = array_slice(array_values(array_filter($EP['colleges'], fn($x) => $x['id'] !== $c['id'] && array_intersect($x['streams'], $c['streams']))), 0, 4);
$reviews = array_values(array_filter($EP['reviews'], fn($r) => $r['college'] === $c['id']));
$avgLabel = $pl['avgLabel'] ?? 'Average package';
$highLabel = $pl['highLabel'] ?? 'Highest package';
?>
<main id="college">
  <section class="c-hero" style="background-image:url('/<?= e($c['img']) ?>')">
    <div class="container">
      <div class="crumbs"><a href="/">Home</a> › <a href="/colleges.php">Universities</a> › <a href="/colleges.php?<?= q(['city' => $c['cityGroup']]) ?>"><?= e($c['cityGroup']) ?></a> › <?= e($c['name']) ?></div>
      <div class="c-head"><?= logo($c, 'lg') ?><div><h1><?= e($c['name']) ?></h1>
        <div class="c-meta"><span>📍 <?= place($c) ?></span><span>🏛 <?= e($c['type']) ?></span><span>📅 Estd. <?= e($c['estd']) ?></span><span>✔ <?= e(implode(', ', $c['approvals'])) ?></span><?= stars($c['rating']) ?></div></div></div>
      <?php if ($c['photoCredit']): ?><a class="photo-credit" href="<?= e($c['photoCredit'][1]) ?>" target="_blank" rel="noopener">📷 <?= e($c['photoCredit'][0]) ?></a><?php endif; ?>
      <div class="c-cta"><button class="btn btn-accent" data-enquire="apply" data-college="<?= e($c['id']) ?>">Apply Now</button><button class="btn btn-light" data-enquire="brochure" data-college="<?= e($c['id']) ?>">↓ Download Brochure</button></div>
    </div>
  </section>
  <nav class="c-tabs" aria-label="University sections"><div class="container">
    <?php foreach ([['info', 'Info'], ['courses', 'Courses & Fees'], ['admission', 'Admission ' . $c['session']], ['placements', 'Placements'], ['reviews', 'Reviews'], ['similar', 'Similar Universities']] as $i => [$id, $l]): ?><a href="#<?= $id ?>"<?= $i ? '' : ' class="active"' ?>><?= e($l) ?></a><?php endforeach; ?>
  </div></nav>
  <div class="container c-layout">
    <div>
      <section class="card c-sec" id="info"><h2><?= e($c['name']) ?> — Highlights</h2>
        <div class="partner-banner"><b>Admission Session <?= e($c['session']) ?></b></div>
        <p><?= e($c['about']) ?></p>
        <div class="kv">
          <div><span>Established</span><b><?= e($c['estd']) ?></b></div><div><span>Institution type</span><b><?= e($c['type']) ?></b></div><div><span>Approvals</span><b><?= e(implode(', ', $c['approvals'])) ?></b></div>
          <div><span><?= e($avgLabel) ?></span><b><?= lpa($pl['avg']) ?></b></div><div><span><?= e($highLabel) ?></span><b><?= lpa($pl['high']) ?></b></div><div><span>Exams accepted</span><b><?= e(implode(', ', $c['exams']) ?: 'As per the university admission process') ?></b></div>
          <?php foreach ($c['facts'] as [$k, $v]): ?><div><span><?= e($k) ?></span><b><?= e($v) ?></b></div><?php endforeach; ?>
        </div></section>

      <section class="card c-sec" id="courses"><h2>Courses &amp; Fees <?= e($c['session']) ?></h2>
        <?php foreach ($c['streams'] as $sid): $st = stream_info($sid); ?>
        <h4 style="margin-top:14px"><?= $st['icon'] ?> <?= e($st['name']) ?></h4>
        <div class="table-wrap"><table class="dtable"><thead><tr><th>Course</th><th>Duration</th><th>1st Year Fees</th><th>Seats</th><th>Eligibility / Exams</th><th></th></tr></thead><tbody>
          <?php foreach ($c['courses'] as $x): if ($x['stream'] !== $sid) continue; ?>
          <tr><td><b><?= e($x['programme']) ?></b><div class="muted small"><?= e($x['level']) ?><?= $x['programme'] !== $x['course'] ? ' · ' . e($x['course']) : '' ?></div></td><td data-label="Duration"><?= e(years_label($x['years'])) ?></td><td data-label="1st year fees"><?= $x['fee'] === null ? '<span class="muted">Ask counsellor</span>' : '<b style="color:var(--green)">' . fee($x['fee']) . '</b>' ?></td><td data-label="Seats"><span class="muted">Ask counsellor</span></td>
            <td data-label="Eligibility / Exams"><?= e(implode(', ', $x['exams']) ?: 'As per university norms') ?></td><td class="td-act"><button class="btn btn-accent btn-sm" data-enquire="apply" data-college="<?= e($c['id']) ?>" data-course="<?= e($x['programme']) ?>">Apply</button></td></tr>
          <?php endforeach; ?>
        </tbody></table></div>
        <?php endforeach; ?>
        <p class="muted small" style="margin-top:12px"><?= e($c['feeNote']) ?> Source: <a href="<?= e($c['feeSource']) ?>" target="_blank" rel="noopener">official fee structure ↗</a>. Always confirm the current fee with the university before paying.</p></section>

      <section class="card c-sec" id="admission"><h2>Admission Process <?= e($c['session']) ?></h2>
        <ol class="steps">
          <li><b>Check eligibility</b><span class="muted">Minimum marks in the qualifying exam as per the programme (usually 50–60% in 10+2 for UG, graduation for PG).</span></li>
          <li><b>Appear for the entrance exam</b><span class="muted"><?= $c['admissionNote'] ? e($c['admissionNote']) : 'Follow ' . e($c['name']) . '\'s own admission process' . ($c['exams'] ? ' (' . e(implode(', ', $c['exams'])) . ')' : '') . '. Our counsellor will confirm the entrance test, eligibility and deadlines for the ' . e($c['session']) . ' session.' ?></span></li>
          <li><b>Apply online</b><span class="muted">Fill the application form and upload documents — our advisor can do this with you.</span></li>
          <li><b>Counselling &amp; seat allotment</b><span class="muted">Shortlisted candidates are called for counselling / interview.</span></li>
          <li><b>Pay fees &amp; confirm your seat</b><span class="muted">Submit the admission fee and original documents for verification.</span></li>
        </ol>
        <div style="margin-top:16px"><button class="btn btn-primary" data-enquire="apply" data-college="<?= e($c['id']) ?>">Start my application</button></div></section>

      <section class="card c-sec" id="placements"><h2>Placements</h2>
        <div class="kv"><div><span><?= e($avgLabel) ?></span><b><?= lpa($pl['avg']) ?></b></div><div><span><?= e($highLabel) ?></span><b><?= lpa($pl['high']) ?></b></div><div><span>Students placed</span><b><?= pct_txt($pl['pct']) ?></b><?php if ($pl['pct'] !== null): ?><div class="bar"><span style="width:<?= (int) $pl['pct'] ?>%"></span></div><?php endif; ?></div></div>
        <p class="muted small" style="margin-top:12px"><?php if ($c['placementNote']): ?><?= e($c['placementNote']) ?> <a href="<?= e($c['placementSource']) ?>" target="_blank" rel="noopener">Source ↗</a>.<?php else: ?>Verified placement statistics for <?= e($c['name']) ?> have not been added yet. Check the university's official placement report on its <a href="<?= e($c['website']) ?>" target="_blank" rel="noopener">website ↗</a>.<?php endif; ?></p></section>

      <section class="card c-sec" id="reviews"><h2>Student Reviews</h2>
        <div style="display:flex;gap:14px;align-items:center;margin-bottom:14px"><?= $c['rating'] === null ? '<p class="muted">No ratings yet.</p>' : stars($c['rating']) ?></div>
        <?php foreach ($reviews as $r): ?><div class="card review" style="margin-bottom:10px"><?= stars($r['rating']) ?><p>“<?= e($r['text']) ?>”</p><div class="who"><span class="avatar"><?= e(mb_substr($r['name'], 0, 1)) ?></span><div><b><?= e($r['name']) ?></b><div class="muted small"><?= e($r['course']) ?></div></div></div></div><?php endforeach; ?>
        <?php if (!$reviews): ?><p class="muted">No written reviews yet. Studied here? Be the first to write one.</p><?php endif; ?>
        <form class="review-form" id="reviewForm" data-college="<?= e($c['id']) ?>" novalidate>
          <h3>✍️ Write a review of <?= e($c['name']) ?></h3>
          <p class="muted small">Fields marked <span class="req">*</span> are required. Your mobile number is only used to verify the review and is never shown.</p>
          <fieldset class="star-input"><legend>Your rating <span class="req">*</span></legend>
            <div class="stars-pick"><?php for ($i = 5; $i >= 1; $i--): ?><input type="radio" id="rv-star<?= $i ?>" name="rating" value="<?= $i ?>" required><label for="rv-star<?= $i ?>" title="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>"><span class="sr-only"><?= $i ?> star<?= $i > 1 ? 's' : '' ?></span>★</label><?php endfor; ?></div>
            <span class="star-hint muted small" id="rvHint">Tap a star</span>
          </fieldset>
          <label class="rv-comment">Your review / comment <span class="req">*</span><textarea name="message" required minlength="20" maxlength="1000" rows="4" placeholder="Share your experience: faculty, campus, hostel, placements, fees… (at least 20 characters)"></textarea><small class="muted" id="rvCount">0 / 1000</small></label>
          <div class="f-row two">
            <label>Full Name <span class="req">*</span><input name="name" required minlength="2" maxlength="100" placeholder="Your name"></label>
            <label>Mobile <span class="req">*</span><input name="mobile" type="tel" required pattern="[6-9][0-9]{9}" maxlength="10" inputmode="numeric" placeholder="10-digit mobile"></label>
          </div>
          <label>Course studied <span class="req">*</span><select name="course" required><option value="">Select course</option><?php foreach (array_unique(array_column($c['courses'], 'programme')) as $pn): ?><option><?= e($pn) ?></option><?php endforeach; ?></select></label>
          <input class="hp-field" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
          <button class="btn btn-accent" type="submit">Submit Review</button>
          <p class="form-msg" id="rvMsg" role="status"></p>
        </form></section>

      <section class="c-sec" id="similar" style="padding-left:0;padding-right:0"><h2>Similar Universities</h2>
        <div class="grid g-2">
          <?php foreach ($similar as $s): ?>
          <div class="card prog-card"><div class="cc-title"><?= logo($s) ?><div><h3 style="font-size:1rem;margin:0"><a href="/college.php?id=<?= e($s['id']) ?>"><?= e($s['name']) ?></a></h3><div class="muted small"><?= e($s['city']) ?> · <?= stars($s['rating']) ?></div></div></div>
            <div class="prog-stats"><div><b><?= fee($s['minFee']) ?>+</b>Fees / yr</div><div><b><?= lpa($s['placement']['avg']) ?></b><?= e($s['placement']['avgShort'] ?? 'Avg. package') ?></div><div><b>Partner</b><?= e($s['session']) ?></div></div>
            <div class="prog-links"><a class="link" href="/college.php?id=<?= e($s['id']) ?>">View details</a><a class="link" href="#" data-enquire="apply" data-college="<?= e($s['id']) ?>">Apply</a></div></div>
          <?php endforeach; ?>
        </div></section>
    </div>

    <aside class="card side-card">
      <h4>Interested in <?= e($c['name']) ?>?</h4>
      <p class="muted small">Get fee details, scholarships and a call from our admission advisor.</p>
      <form class="side-form" id="sideForm" data-college="<?= e($c['id']) ?>" novalidate>
        <label>Full Name<input name="name" required minlength="2" placeholder="Your name"></label>
        <label>Mobile<input name="mobile" type="tel" required pattern="[6-9][0-9]{9}" maxlength="10" inputmode="numeric" placeholder="10-digit mobile"></label>
        <label>Course<select name="course" required><option value="">Select course</option><?php foreach (array_unique(array_column($c['courses'], 'programme')) as $pn): ?><option><?= e($pn) ?></option><?php endforeach; ?></select></label>
        <button class="btn btn-accent btn-block" type="submit">Get Free Counselling</button>
        <p class="form-msg" id="sideMsg" role="status"></p>
      </form>
    </aside>
  </div>
</main>

<?php page_end();

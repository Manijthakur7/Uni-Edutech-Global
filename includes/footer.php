<?php
/* Site footer: "Talk to an Expert" strip, footer links, the enquiry form popup and the floating
   help button. Printed at the bottom of every page by page_end() in includes/bootstrap.php. */
defined('UE_APP') || exit;
$brand = $EP['brand'];
$modes = [
    'apply' => ['Apply Now', 'Submit Application', 'Application received! Our admission advisor will call you within 24 hours.'],
    'brochure' => ['Download Brochure', 'Get Brochure', 'Thanks! The brochure will be sent to your email and WhatsApp shortly.'],
    'counselling' => ['Get Free Counselling', 'Request a Call Back', 'Thanks! A counsellor will call you within 24 hours.'],
    'signup' => ['Sign Up', 'Create Account', 'Welcome aboard! We\'ll send personalised university updates to you.'],
    'review' => ['Write a Review', 'Continue', 'Thanks! We\'ll send you a link to write your verified review.'],
    'compare' => ['Get Expert Comparison', 'Request Comparison', 'Thanks! A counsellor will call you to walk through the comparison.'],
];
// Small data set for the browser: search suggestions, compare tray and the enquiry popup.
$clientData = [
    'colleges' => array_map(fn($c) => ['id' => $c['id'], 'name' => $c['name'], 'city' => $c['city'], 'approvals' => $c['approvals'], 'courses' => array_column($c['courses'], 'course')], $EP['colleges']),
    'courses' => array_map(fn($c) => ['name' => $c['name'], 'full' => $c['full']], array_values(array_filter($EP['courses'], fn($c) => colleges_offering($c['name'])))),
    'exams' => array_map(fn($x) => ['id' => $x['id'], 'name' => $x['name'], 'full' => $x['full']], $EP['exams']),
    'modes' => array_map(fn($m) => ['title' => $m[0], 'btn' => $m[1], 'done' => $m[2]], $modes),
];
?>
<section class="cta-band"><div class="container cta-inner"><div><h3>Confused about which university to choose?</h3><p>Get personalised guidance from our admission experts — it's free.</p></div>
  <div class="cta-btns"><button class="btn btn-accent" data-enquire="counselling">Talk to an Expert</button><a class="btn btn-light" href="<?= e(tel($brand['phone'])) ?>">📞 <?= e($brand['phone']) ?></a></div></div></section>

<footer class="site-footer"><div class="container foot-grid">
  <div class="foot-brand"><a href="/" class="brand light" aria-label="<?= e($brand['name']) ?> – home"><img class="brand-crest" src="/images/logo-crest.png" alt="" width="54" height="48"><span class="brand-text"><b>UNI EDUTECH</b></span></a>
    <p><?= e($brand['tagline']) ?> Explore universities, compare courses and fees, and get free admission counselling.</p>
    <p>📞 <?= e($brand['phone']) ?><br>✉️ <a href="mailto:<?= e($brand['email']) ?>"><?= e($brand['email']) ?></a><br>📍 <?= e($brand['address']) ?></p></div>
  <div><h5>Top Universities</h5><?php foreach (array_slice($EP['colleges'], 0, 6) as $fc): ?><a href="/college.php?id=<?= e($fc['id']) ?>"><?= e($fc['name']) ?></a><?php endforeach; ?></div>
  <div><h5>Top Exams</h5><?php foreach (array_slice($EP['exams'], 0, 6) as $x): ?><a href="/exam.php?id=<?= e($x['id']) ?>"><?= e($x['name']) ?></a><?php endforeach; ?></div>
  <div><h5>Explore</h5><?php foreach (array_slice(offered_streams(), 0, 6) as $s): ?><a href="/colleges.php?stream=<?= e($s['id']) ?>"><?= e($s['name']) ?> Universities</a><?php endforeach; ?></div>
  <div><h5><?= e($brand['name']) ?></h5><a href="/#about">About Us</a><a href="#" data-enquire="counselling">Contact Us</a><a href="/compare.php">Compare Universities</a><a href="#" data-enquire="review">Write a Review</a><a href="/leads.php">Enquiries (Admin)</a></div>
</div><div class="container foot-bottom">© <?= date('Y') ?> <?= e($brand['name']) ?>. All rights reserved. · Partner university details (LPU, Shoolini, Bennett, Manipal University Jaipur and Sikkim Manipal University online) are from their official websites; fees can change, so confirm before applying.</div></footer>

<button class="float-help" data-enquire="counselling" aria-label="Talk to an expert">💬 <span>Talk to an Expert</span></button>

<div class="modal-backdrop" id="enquiry" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="mTitle">
    <button class="modal-x" data-close aria-label="Close">×</button>
    <div class="modal-side"><h4>Why register with <?= e($brand['name']) ?>?</h4><ul><li>✔ Free expert counselling</li><li>✔ Direct admission support</li><li>✔ Scholarship &amp; loan guidance</li><li>✔ Application deadline alerts</li></ul></div>
    <form class="modal-form" id="mForm" novalidate>
      <h3 id="mTitle"></h3><p class="muted" id="mSub"></p>
      <p class="modal-call">Prefer to talk now? Call our expert: <a href="<?= e(tel($brand['phone'])) ?>"><b>📞 <?= e($brand['phone']) ?></b></a> or email <a href="mailto:<?= e($brand['email']) ?>"><b><?= e($brand['email']) ?></b></a></p>
      <div class="f-row"><label>Full Name<input name="name" required minlength="2" placeholder="Enter your name"></label></div>
      <div class="f-row two"><label>Mobile<input name="mobile" type="tel" required pattern="[6-9][0-9]{9}" maxlength="10" inputmode="numeric" placeholder="10-digit mobile"></label>
        <label>Email<input name="email" type="email" placeholder="you@example.com"></label></div>
      <div class="f-row two"><label>City<input name="city" placeholder="Your city"></label>
        <label>Course Interested<select name="course" required><option value="">Select course</option><?php foreach ($clientData['courses'] as $fc): ?><option><?= e($fc['name']) ?></option><?php endforeach; ?></select></label></div>
      <input type="hidden" name="college"><input type="hidden" name="mode">
      <input class="hp-field" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <label class="consent"><input type="checkbox" name="consent" required checked> I agree to be contacted by <?= e($brand['name']) ?> via call, SMS, email and WhatsApp.</label>
      <button class="btn btn-accent btn-block" type="submit" id="mBtn"></button>
      <p class="form-msg" id="mMsg" role="status"></p>
    </form>
  </div>
</div>

<script nonce="<?= CSP_NONCE ?>">window.UE = <?= json_encode($clientData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="/js/site.js" defer></script>
</body>
</html>

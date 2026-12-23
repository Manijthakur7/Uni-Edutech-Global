<?php
/* Enquiries (admin only): sign in with user name "admin" and the ADMIN_PASSWORD from .env */
require_once __DIR__ . '/includes/init.php';
$EP = site();
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, private');
$store = new Store();
switch (admin_check($store)) {
    case 'ok': break;
    case 'https':   // the password must never travel over plain http
        header('Location: https://' . ($_SERVER['HTTP_HOST'] ?? '') . '/leads.php', true, 301); exit;
    case 'locked':
        http_response_code(429); header('Content-Type: text/plain; charset=utf-8'); exit('Too many wrong passwords. Try again in 15 minutes.');
    case 'off':
        http_response_code(401); header('Content-Type: text/plain; charset=utf-8'); exit(admin_setup_message() . ' (in .env or the hosting settings)');
    default:
        header('WWW-Authenticate: Basic realm="Uni Edutech admin", charset="UTF-8"');
        http_response_code(401); header('Content-Type: text/plain; charset=utf-8');
        exit('Admin password required. Sign in with user name "admin".');
}
$enquiries = $store->ready() ? $store->all() : [];
$storageKind = $store->kind;
if (($_GET['format'] ?? '') === 'csv') { enquiries_csv($enquiries); exit; }
page_start(['title' => 'Website Enquiries | ' . $EP['brand']['name'], 'noindex' => true]);
?>
<?php
/* Enquiries (admin). The front controller has already checked the admin password (HTTP Basic). Uses $enquiries, $storageKind. */
$crmLabels = ['created' => ['green', 'Sent'], 'merged' => ['green', 'Added to existing lead'], 'failed' => ['orange', 'Not sent'], 'not_configured' => ['', 'CRM not connected'], 'review' => ['', 'Review (check, then publish)']];
?>
<section class="page-banner">
  <div class="container">
    <div class="crumbs"><a href="/">Home</a> › Enquiries</div>
    <h1>Website Enquiries</h1>
    <p>Every enquiry from the Apply Now, Brochure and Counselling forms, and every student review (check a review, then add it to the website)<?= $storageKind === 'file' ? ', also sent to the CRM as a Website lead when it is connected' : '' ?>.</p>
  </div>
</section>

<main class="container section">
  <?php if ($storageKind === 'none'): ?>
  <div class="card" style="padding:18px;margin-bottom:16px"><b>Online storage is not set up yet.</b> In Vercel: project → Storage → Create → <b>Upstash for Redis</b> → Connect to this project, then redeploy. Until then enquiries cannot be saved.</div>
  <?php endif; ?>
  <div class="list-bar"><b><?= count($enquiries) ?> enquir<?= count($enquiries) === 1 ? 'y' : 'ies' ?></b>
    <div class="cc-foot"><a class="btn btn-accent btn-sm" href="/leads.php?format=csv">⤓ Download CSV for CRM import</a></div></div>
  <div class="table-wrap card"><table class="leads-table"><thead><tr><th>Date</th><th>Name</th><th>Mobile</th><th>Email</th><th>City</th><th>Course</th><th>University</th><th>Form</th><th>Rating / Message</th><th>CRM</th></tr></thead><tbody>
    <?php foreach ($enquiries as $l): $col = college($l['college'] ?? ''); $crm = $crmLabels[$l['crm']['status'] ?? ''] ?? null; ?>
    <tr><td><?= e(date('d M Y, H:i', strtotime($l['at']))) ?></td><td><b><?= e($l['name']) ?></b></td><td><?= e($l['mobile']) ?></td><td><?= e($l['email'] ?: '—') ?></td><td><?= e($l['city'] ?: '—') ?></td><td><?= e($l['course']) ?></td>
      <td><?= e($col ? $col['name'] : (($l['college'] ?? '') ?: '—')) ?></td><td><span class="badge blue"><?= e($l['type']) ?></span></td>
      <td class="small"><?php if (!empty($l['rating'])): ?><b style="color:#f5a623"><?= str_repeat('★', (int) $l['rating']) ?></b><span class="muted"><?= str_repeat('★', 5 - (int) $l['rating']) ?></span> <?= (int) $l['rating'] ?>/5<br><?php endif; ?><?= e(($l['message'] ?? '') ?: '—') ?></td>
      <td><?= $crm ? '<span class="badge ' . $crm[0] . '" title="' . e($l['crm']['error'] ?? '') . '">' . e($crm[1]) . '</span>' : '<span class="muted">—</span>' ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$enquiries): ?><tr><td colspan="10" class="muted" style="text-align:center;padding:40px">No enquiries yet. Submit an Apply Now or Counselling form on the site to see it here.</td></tr><?php endif; ?>
  </tbody></table></div>
  <p class="muted small" style="margin-top:14px"><?= ['file' => 'Saved on this computer (data/enquiries.jsonl).', 'mysql' => 'Saved in the MySQL database (table enquiries).', 'upstash-redis' => 'Saved in the website’s online storage (Upstash Redis).'][$storageKind] ?? '' ?></p>
</main>

<?php page_end();

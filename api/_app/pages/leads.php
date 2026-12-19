<?php
/* Enquiries (admin). The front controller has already checked the admin password (HTTP Basic). Uses $enquiries, $storageKind. */
defined('UE_APP') || exit;
$crmLabels = ['created' => ['green', 'Sent'], 'merged' => ['green', 'Added to existing lead'], 'failed' => ['orange', 'Not sent'], 'not_configured' => ['', 'CRM not connected']];
?>
<section class="page-banner">
  <div class="container">
    <div class="crumbs"><a href="/">Home</a> › Enquiries</div>
    <h1>Website Enquiries</h1>
    <p>Every enquiry from the Apply Now, Brochure and Counselling forms<?= $storageKind === 'file' ? ', also sent to the CRM as a Website lead when it is connected' : '' ?>.</p>
  </div>
</section>

<main class="container section">
  <?php if ($storageKind === 'none'): ?>
  <div class="card" style="padding:18px;margin-bottom:16px"><b>Online storage is not set up yet.</b> In Vercel: project → Storage → Create → <b>Upstash for Redis</b> → Connect to this project, then redeploy. Until then enquiries cannot be saved.</div>
  <?php endif; ?>
  <div class="list-bar"><b><?= count($enquiries) ?> enquir<?= count($enquiries) === 1 ? 'y' : 'ies' ?></b>
    <div class="cc-foot"><a class="btn btn-accent btn-sm" href="/leads.php?format=csv">⤓ Download CSV for CRM import</a></div></div>
  <div class="table-wrap card"><table class="leads-table"><thead><tr><th>Date</th><th>Name</th><th>Mobile</th><th>Email</th><th>City</th><th>Course</th><th>College</th><th>Form</th><th>CRM</th></tr></thead><tbody>
    <?php foreach ($enquiries as $l): $col = college($l['college'] ?? ''); $crm = $crmLabels[$l['crm']['status'] ?? ''] ?? null; ?>
    <tr><td><?= e(date('d M Y, H:i', strtotime($l['at']))) ?></td><td><b><?= e($l['name']) ?></b></td><td><?= e($l['mobile']) ?></td><td><?= e($l['email'] ?: '—') ?></td><td><?= e($l['city'] ?: '—') ?></td><td><?= e($l['course']) ?></td>
      <td><?= e($col ? $col['name'] : (($l['college'] ?? '') ?: '—')) ?></td><td><span class="badge blue"><?= e($l['type']) ?></span></td>
      <td><?= $crm ? '<span class="badge ' . $crm[0] . '" title="' . e($l['crm']['error'] ?? '') . '">' . e($crm[1]) . '</span>' : '<span class="muted">—</span>' ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$enquiries): ?><tr><td colspan="9" class="muted" style="text-align:center;padding:40px">No enquiries yet. Submit an Apply Now or Counselling form on the site to see it here.</td></tr><?php endif; ?>
  </tbody></table></div>
  <p class="muted small" style="margin-top:14px"><?= ['file' => 'Saved on this computer (data/enquiries.jsonl).', 'mysql' => 'Saved in the MySQL database (table enquiries).', 'upstash-redis' => 'Saved in the website’s online storage (Upstash Redis).'][$storageKind] ?? '' ?></p>
</main>

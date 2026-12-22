<?php
/* Compare up to 3 universities: compare.php?ids=lpu,bennett */
require_once __DIR__ . '/includes/init.php';
$EP = site();
page_start(['active' => 'compare', 'title' => 'Compare Universities – Fees, Placements | ' . $EP['brand']['name'],
    'description' => 'Compare up to 3 universities side by side on fees, placements, courses and approvals.']);
?>
<?php
/* Compare up to 3 universities side by side (?ids=lpu,shoolini). Built here in PHP; picking or
   removing a university just reloads the page with a new ?ids= list (js/site.js). */
$ids = array_values(array_unique(array_filter(explode(',', (string) ($_GET['ids'] ?? '')), fn($id) => college($id) !== null)));
$ids = array_slice($ids, 0, 3);
$slots = [college($ids[0] ?? null), college($ids[1] ?? null), college($ids[2] ?? null)];
$link = fn(array $list) => '/compare.php' . ($list ? '?ids=' . e(implode(',', $list)) : '');
// Mark the best value in numeric rows (lowest for fees, highest otherwise)
$best = function (array $vals, bool $lower) {
    $nums = array_values(array_filter($vals, fn($v) => $v !== null));
    if (count($nums) < 2) return fn($v) => false;
    $b = $lower ? min($nums) : max($nums);
    return fn($v) => $v !== null && $v == $b;
};
$rows = [
    ['Admission session', null, fn($c) => 'Admission partner · ' . e($c['session']) . '<div class="muted small">' . e($c['ranking']) . '</div>', false],
    ['Location', null, fn($c) => place($c), false],
    ['Type / Estd.', null, fn($c) => e($c['type']) . ' · ' . e($c['estd']), false],
    ['Approvals', null, fn($c) => e(implode(', ', $c['approvals'])), false],
    ['Fees start at (1st yr)', fn($c) => $c['minFee'], fn($c) => fee($c['minFee']), true],
    ['Average / median package', fn($c) => $c['placement']['avg'], fn($c) => lpa($c['placement']['avg']) . (isset($c['placement']['avgShort']) ? ' <span class="muted small">' . e($c['placement']['avgShort']) . '</span>' : ''), false],
    ['Highest package', fn($c) => $c['placement']['high'], fn($c) => lpa($c['placement']['high']), false],
    ['Students placed', fn($c) => $c['placement']['pct'], fn($c) => pct_txt($c['placement']['pct']), false],
    ['Courses offered', null, fn($c) => e(implode(', ', array_column($c['courses'], 'course'))), false],
    ['Exams accepted', null, fn($c) => e(implode(', ', $c['exams']) ?: 'As per university process'), false],
];
?>
<section class="page-banner">
  <div class="container">
    <div class="crumbs"><a href="/">Home</a> › Compare Universities</div>
    <h1>Compare Universities</h1>
    <p>Pick up to 3 universities to compare fees, placements and courses side by side.</p>
  </div>
</section>

<main class="container section">
  <div class="table-wrap card"><table class="cmp-table">
    <thead><tr><th>Universities</th>
      <?php foreach ($slots as $i => $c): ?><td>
        <?php if ($c): ?>
        <div class="cmp-head"><?= logo($c) ?><a class="cname" href="/college.php?id=<?= e($c['id']) ?>"><?= e($c['name']) ?></a><a class="btn btn-ghost btn-sm" href="<?= $link(array_values(array_diff($ids, [$c['id']]))) ?>">Remove</a></div>
        <?php else: ?>
        <select class="cmp-pick" data-compare-add data-ids="<?= e(implode(',', $ids)) ?>" aria-label="Add a university to compare"><option value="">+ Add a university</option>
          <?php foreach ($EP['colleges'] as $o): if (in_array($o['id'], $ids, true)) continue; ?><option value="<?= e($o['id']) ?>"><?= e($o['name']) ?></option><?php endforeach; ?>
        </select>
        <?php endif; ?></td><?php endforeach; ?>
    </tr></thead>
    <tbody>
      <?php foreach ($rows as [$label, $num, $show, $lower]): $isBest = $num ? $best(array_map(fn($c) => $c ? $num($c) : null, $slots), $lower) : fn($v) => false; ?>
      <tr><th><?= e($label) ?></th><?php foreach ($slots as $c): ?><td><?php if ($c): ?><span class="<?= $num && $isBest($num($c)) ? 'best' : '' ?>"><?= $show($c) ?></span><?php else: ?><span class="muted">—</span><?php endif; ?></td><?php endforeach; ?></tr>
      <?php endforeach; ?>
      <tr><th></th><?php foreach ($slots as $c): ?><td><?php if ($c): ?><button class="btn btn-accent btn-sm" data-enquire="apply" data-college="<?= e($c['id']) ?>">Apply Now</button><?php endif; ?></td><?php endforeach; ?></tr>
    </tbody>
  </table></div>
  <div style="text-align:center;margin-top:20px"><button class="btn btn-accent" data-enquire="compare">Still confused? Talk to an expert</button></div>
</main>

<?php page_end();

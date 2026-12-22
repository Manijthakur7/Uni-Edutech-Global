<?php
/* Site header: <head>, top bar (logo, search, Talk to an Expert, phone, login) and the main menu.
   Printed at the top of every page by page_start() in includes/bootstrap.php. Uses: $EP, $title, $description, $active. */
defined('UE_APP') || exit;
$brand = $EP['brand'];
$on = fn(string $page) => $active === $page ? ' class="active"' : '';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="icon" type="image/png" href="/images/favicon.png">
<link rel="stylesheet" href="/styles.css">
</head>
<body>
<header class="site-header" id="siteHeader">
  <div class="container hdr-top">
    <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false"><span></span><span></span><span></span></button>
    <a href="/" class="brand" aria-label="<?= e($brand['name']) ?> – home"><img class="brand-crest" src="/images/logo-crest.png" alt="" width="54" height="48"><span class="brand-text"><b>UNI EDUTECH</b></span></a>
    <form class="hdr-search search-box" action="/colleges.php" role="search">
      <span class="s-ico" aria-hidden="true">🔍</span>
      <input name="q" type="search" autocomplete="off" placeholder="Search universities, courses, exams…" aria-label="Search" value="<?= e($_GET['q'] ?? '') ?>">
      <div class="suggest" hidden></div>
    </form>
    <div class="hdr-actions">
      
      <a class="btn btn-light btn-sm hdr-cta hdr-call" href="<?= e(tel($brand['phone'])) ?>"><span aria-hidden="true">📞</span> <?= e($brand['phone']) ?></a>
      <button class="btn btn-accent btn-sm hdr-cta" data-enquire="counselling">Talk to an Expert</button>
    </div>
  </div>
  <nav class="mainnav" id="mainnav" aria-label="Main">
    <div class="container nav-inner">
      <div class="nav-item has-mega"><a href="/colleges.php"<?= $on('colleges') ?>>All Universities <i>▾</i></a>
        <div class="mega">
          <div class="mega-col"><h5>By Stream</h5>
            <?php foreach (offered_streams() as $s): ?><a href="/colleges.php?stream=<?= e($s['id']) ?>"><?= $s['icon'] ?> <?= e($s['name']) ?> Universities</a><?php endforeach; ?>
          </div>
          <div class="mega-col"><h5>By City</h5>
            <?php foreach ($EP['cities'] as $ct): ?><a href="/colleges.php?<?= q(['city' => $ct['name']]) ?>">Universities in <?= e($ct['name']) ?></a><?php endforeach; ?>
          </div>
          <div class="mega-col mega-promo"><h5>Not sure where to apply?</h5><p>Talk to an expert counsellor — free, one-on-one guidance.</p><button class="btn btn-accent btn-sm" data-enquire="counselling">Get Free Counselling</button></div>
        </div>
      </div>
      <div class="nav-item has-mega"><a href="/academics.php"<?= $on('academics') ?>>Academics <i>▾</i></a>
        <div class="mega mega-acad">
          <div class="mega-col"><h5>Academics @ <?= e($EP['brand']['name']) ?></h5>
            <a href="/academics.php">All disciplines</a>
            <a href="/academics.php?level=UG">Programmes after 12th</a>
            <a href="/academics.php?level=PG">Programmes after graduation</a>
            <a href="/colleges.php">All universities</a>
            <a href="/compare.php">Compare universities</a>
            <a href="/exams.php">Entrance exams</a>
            <a href="#" data-enquire="counselling">Free counselling</a>
          </div>
          <?php foreach ([1, 2] as $col): ?>
          <div class="mega-col"><h5><?= $col === 1 ? 'Disciplines' : '&nbsp;' ?></h5>
            <?php foreach (disciplines() as [$did, $dname, $dcol]): if ($dcol !== $col) continue; ?><a href="/academics.php?<?= q(['d' => $did]) ?>"><?= e($dname) ?></a><?php endforeach; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="nav-item has-mega"><a href="/exams.php"<?= $on('exams') ?>>Exams <i>▾</i></a>
        <div class="mega mega-sm"><div class="mega-col cols-2">
          <?php foreach ($EP['exams'] as $ex): ?><a href="/exams.php#<?= e($ex['id']) ?>"><?= e($ex['name']) ?></a><?php endforeach; ?>
        </div></div>
      </div>
      <div class="nav-item has-mega"><a href="/colleges.php">Courses <i>▾</i></a>
        <div class="mega mega-courses">
          <?php foreach (offered_streams() as $s): ?>
          <div><h5><?= e($s['name']) ?></h5>
            <?php foreach ($EP['courses'] as $hc): if ($hc['stream'] !== $s['id'] || !colleges_offering($hc['name'])) continue; ?><a href="/colleges.php?<?= q(['course' => $hc['name']]) ?>"><?= e($hc['name']) ?></a><?php endforeach; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="nav-item"><a href="/compare.php"<?= $on('compare') ?>>Compare Universities</a></div>
      <div class="nav-item"><a href="/#news">News</a></div>
      <div class="nav-item"><a href="/colleges.php?sort=rank">Rankings</a></div>
      <div class="nav-item"><a href="/colleges.php?partner=1" class="nav-hl">Admission <?= e($EP['admissionSession']) ?> <span class="pill-new">New</span></a></div>
    </div>
  </nav>
</header>

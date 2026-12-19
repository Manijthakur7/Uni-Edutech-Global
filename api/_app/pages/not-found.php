<?php
/* 404 page (also used for an unknown university id). */
defined('UE_APP') || exit;
?>
<main class="container section">
  <div class="card empty"><div class="ico">🏫</div><h3><?= e($message ?? 'Page not found') ?></h3>
    <p class="muted">The page you're looking for isn't here.</p>
    <a class="btn btn-primary" href="/colleges.php">Browse all colleges</a></div>
</main>

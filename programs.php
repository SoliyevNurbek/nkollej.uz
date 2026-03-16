<?php
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'Yo‘nalishlar';
$pageDescription = 'Kollejdagi barcha faol ta’lim yo‘nalishlari va qabul ko‘rsatkichlari.';
$programs = active_programs();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="glass-card" data-reveal>
      <span class="eyebrow">Ta’lim yo‘nalishlari</span>
      <h1>Barcha faol yo‘nalishlar</h1>
      <p>Har bir bo‘lim bo‘yicha davomiylik, kontrakt va qabul sig‘imi ko‘rsatildi.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="card-grid">
      <?php foreach ($programs as $program): ?>
        <article class="program-card" data-reveal>
          <div class="program-top">
            <h3><?= e($program['name']) ?></h3>
            <span class="badge-soft"><?= (int) $program['duration_years'] ?> yil</span>
          </div>
          <p><?= e($program['short_description']) ?></p>
          <div class="stack">
            <div class="program-meta">
              <span>Qabul limiti: <?= (int) $program['capacity'] ?> nafar</span>
            </div>
            <div class="program-meta">
              <span>Kontrakt: <?= e(format_money((float) $program['tuition_fee'])) ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

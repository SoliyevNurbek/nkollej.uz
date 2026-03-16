<?php
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'Bosh sahifa';
$pageDescription = 'N-Kollejning tezkor qabul, yo‘nalishlar va boshqaruv imkoniyatlarini bir sahifada ko‘ring.';
$stats = site_stats();
$featuredPrograms = active_programs(3);

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy" data-reveal>
      <span class="eyebrow">Tezkor, zamonaviy va to‘liq optimallashtirilgan platforma</span>
      <h1>Qabul, ta’lim va boshqaruvni bir joyga jamlagan yangi avlod kollej sayti</h1>
      <p>
        Sayt dizayni qayta ishlab chiqildi, backend oqimi soddalashtirildi va ortiqcha yuklamalar olib tashlandi.
        Endi sahifalar ancha yengilroq, tushunarliroq va mobil qurilmalarda ham tez ishlaydi.
      </p>

      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= e(url('programs.php')) ?>">Yo‘nalishlarni ko‘rish</a>
        <?php if (auth_check()): ?>
          <a class="btn btn-ghost" href="<?= e(url('apply.php')) ?>">Ariza topshirish</a>
        <?php else: ?>
          <a class="btn btn-accent" href="<?= e(url('register.php')) ?>">Boshlash</a>
        <?php endif; ?>
      </div>

      <div class="stats-grid">
        <div class="metric-card" data-reveal>
          <div class="metric-label">Talabalar</div>
          <div class="metric-value"><?= (int) ($stats['students'] ?? 0) ?></div>
        </div>
        <div class="metric-card" data-reveal>
          <div class="metric-label">Arizalar</div>
          <div class="metric-value"><?= (int) ($stats['applications'] ?? 0) ?></div>
        </div>
        <div class="metric-card" data-reveal>
          <div class="metric-label">Yo‘nalishlar</div>
          <div class="metric-value"><?= (int) ($stats['programs'] ?? 0) ?></div>
        </div>
        <div class="metric-card" data-reveal>
          <div class="metric-label">Xabarlar</div>
          <div class="metric-value"><?= (int) ($stats['messages'] ?? 0) ?></div>
        </div>
      </div>
    </div>

    <div class="hero-panel" data-reveal>
      <div class="hero-badges">
        <span class="pill">PHP 8+</span>
        <span class="pill">MySQL</span>
        <span class="pill">CSRF himoya</span>
      </div>

      <div class="hero-visual">
        <img src="<?= e(asset_url('images/hero-img-1-min.jpg')) ?>" alt="N-Kollej kampusi" fetchpriority="high">
      </div>

      <div class="highlights" style="margin-top:18px;">
        <span class="pill">Dinamik yo‘nalishlar</span>
        <span class="pill">Admin nazorat paneli</span>
        <span class="pill">Optimallashtirilgan forma oqimi</span>
      </div>
    </div>
  </div>
</section>

<section class="section-tight">
  <div class="container">
    <div class="card-grid">
      <article class="feature-card" data-reveal>
        <div class="feature-icon">01</div>
        <h3>Tezkor ishlash</h3>
        <p>Tashqi frontend kutubxonalari olib tashlandi, ortiqcha so‘rovlar qisqartirildi va sahifalar yengillashtirildi.</p>
      </article>
      <article class="feature-card" data-reveal>
        <div class="feature-icon">02</div>
        <h3>Xavfsiz backend</h3>
        <p>Session, CSRF, parol hash, validatsiya va yuklanadigan fayllar uchun xavfsiz oqim bitta bootstrapga jamlandi.</p>
      </article>
      <article class="feature-card" data-reveal>
        <div class="feature-icon">03</div>
        <h3>Premium ko‘rinish</h3>
        <p>Yangi rang tizimi, tipografiya, karta bloklari va animatsiyalar bilan sayt ancha zamonaviy ko‘rinishga keldi.</p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Tanlangan yo‘nalishlar</span>
        <h2>Abituriyentlar orasida eng ko‘p qiziqish uyg‘otayotgan bo‘limlar</h2>
      </div>
      <a class="btn btn-ghost" href="<?= e(url('programs.php')) ?>">Barchasini ko‘rish</a>
    </div>

    <div class="card-grid">
      <?php foreach ($featuredPrograms as $program): ?>
        <article class="program-card" data-reveal>
          <div class="program-top">
            <h3><?= e($program['name']) ?></h3>
            <span class="badge-soft"><?= (int) $program['duration_years'] ?> yil</span>
          </div>
          <p><?= e($program['short_description']) ?></p>
          <div class="program-meta">
            <span>Qabul limiti: <?= (int) $program['capacity'] ?></span>
            <span>Kontrakt: <?= e(format_money((float) $program['tuition_fee'])) ?></span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container split-grid">
    <div class="info-card" data-reveal>
      <span class="eyebrow">Nega bu versiya yaxshiroq</span>
      <h3>Asosiy yaxshilanishlar</h3>
      <ul class="list-clean">
        <li>Markaziy bootstrap orqali barcha helperlar va DB ulanishlari izchil ishlaydi.</li>
        <li>Matn kodlash xatolari tozalandi va o‘zbekcha kontent normal holatga keltirildi.</li>
        <li>Forma validatsiyasi, rasm yuklash va admin statistikasi qayta tartiblandi.</li>
        <li>Mobil menyu va ko‘rinishlar alohida optimallashtirildi.</li>
      </ul>
    </div>

    <div class="glass-card" data-reveal style="padding:0; overflow:hidden;">
      <img
        class="image-cover"
        src="<?= e(asset_url('images/about_1.jpg')) ?>"
        alt="Kollej muhiti"
        loading="lazy"
      >
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

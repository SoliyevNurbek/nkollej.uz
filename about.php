<?php
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'Biz haqimizda';
$pageDescription = 'N-Kollej platformasi haqida, missiya va rivojlanish yo‘nalishlari.';

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="glass-card" data-reveal>
      <span class="eyebrow">Biz haqimizda</span>
      <h1>Kollej boshqaruvi va qabul jarayonini raqamlashtiruvchi platforma</h1>
      <p>Ta’lim jarayonini soddalashtirish, abituriyentlarga qulaylik yaratish va boshqaruvni tezlashtirish uchun qurilgan tizim.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container split-grid">
    <div class="glass-card" data-reveal style="padding:0; overflow:hidden;">
      <img class="image-cover" src="<?= e(asset_url('images/about_2.jpg')) ?>" alt="N-Kollej jamoasi" loading="lazy">
    </div>

    <div class="info-card" data-reveal>
      <span class="eyebrow">Asosiy yo‘nalish</span>
      <h3>Raqamli boshqaruv, kuchli nazorat va qulay foydalanuvchi tajribasi</h3>
      <p class="lead-copy">
        Yangi versiyada sayt nafaqat ko‘rinish jihatidan, balki arxitektura va ishlash tezligi bo‘yicha ham qayta yig‘ildi.
      </p>
      <ul class="list-clean" style="margin-top:20px;">
        <li>Abituriyent uchun sodda va tushunarli ariza topshirish jarayoni yaratildi.</li>
        <li>Administrator uchun statistikalar va so‘nggi murojaatlar bir joyga jamlandi.</li>
        <li>Local OpenServer muhitida barqaror ishlash uchun konfiguratsiya soddalashtirildi.</li>
      </ul>
    </div>
  </div>
</section>

<section class="section-tight">
  <div class="container card-grid">
    <article class="feature-card" data-reveal>
      <div class="feature-icon">M</div>
      <h3>Missiya</h3>
      <p>Yoshlarni zamonaviy kasblarga tayyorlash uchun raqamli va amaliy ta’lim muhitini kuchaytirish.</p>
    </article>
    <article class="feature-card" data-reveal>
      <div class="feature-icon">V</div>
      <h3>Vazifa</h3>
      <p>Qabul, aloqa va boshqaruv jarayonlarini bir platformada ishonchli va tezkor yuritish.</p>
    </article>
    <article class="feature-card" data-reveal>
      <div class="feature-icon">R</div>
      <h3>Rivojlanish</h3>
      <p>Kelajakda filtrlash, hisobotlar va kengaytirilgan admin modullarini qo‘shish uchun tayyor poydevor yaratildi.</p>
    </article>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

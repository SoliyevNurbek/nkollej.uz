<?php
require_once __DIR__ . '/config/bootstrap.php';

$pageTitle = 'Bog‘lanish';
$pageDescription = 'Savol va takliflar uchun N-Kollej bilan bog‘lanish sahifasi.';

if (is_post()) {
    verify_csrf();

    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    remember_input($_POST);

    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        flash('danger', 'Barcha maydonlarni to‘ldiring.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('danger', 'Email manzili noto‘g‘ri kiritildi.');
    } else {
        $stmt = db()->prepare('INSERT INTO contact_messages(name, email, subject, message) VALUES(?, ?, ?, ?)');
        $stmt->execute([$name, $email, $subject, $message]);

        clear_old();
        flash('success', 'Xabaringiz muvaffaqiyatli yuborildi.');
        redirect('contact.php');
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="glass-card" data-reveal>
      <span class="eyebrow">Bog‘lanish</span>
      <h1>Savol, taklif yoki hamkorlik bo‘yicha yozing</h1>
      <p>Ma’lumotlaringiz xavfsiz saqlanadi va xabarlar admin panelda tartibli ko‘rinishda aks etadi.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="stack">
      <div class="contact-card" data-reveal>
        <strong>Telefon</strong>
        <p>+998 90 123 45 67</p>
      </div>
      <div class="contact-card" data-reveal>
        <strong>Email</strong>
        <p>info@nkollej.uz</p>
      </div>
      <div class="contact-card" data-reveal>
        <strong>Manzil</strong>
        <p>Samarqand shahri, zamonaviy kasb-hunar markazi hududi</p>
      </div>
    </div>

    <div class="contact-card" data-reveal>
      <h3>Xabar yuborish</h3>
      <p style="margin-bottom:20px;">Qisqa va aniq yozsangiz, murojaatingizni tezroq ko‘rib chiqish osonlashadi.</p>

      <form method="post" novalidate>
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

        <div class="form-grid">
          <div class="field">
            <label class="required" for="name">Ism</label>
            <input id="name" name="name" value="<?= old('name') ?>" autocomplete="name">
          </div>

          <div class="field">
            <label class="required" for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= old('email') ?>" autocomplete="email">
          </div>

          <div class="field-full">
            <label class="required" for="subject">Mavzu</label>
            <input id="subject" name="subject" value="<?= old('subject') ?>">
          </div>

          <div class="field-full">
            <label class="required" for="message">Xabar</label>
            <textarea id="message" name="message"><?= old('message') ?></textarea>
          </div>

          <div class="field-full">
            <button class="btn btn-primary" type="submit">Yuborish</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/config/bootstrap.php';

require_auth();

$pageTitle = 'Ariza topshirish';
$pageDescription = 'Kollejga onlayn ariza topshirish sahifasi.';
$programs = active_programs();

if (is_post()) {
    verify_csrf();

    $programId = (int) ($_POST['program_id'] ?? 0);
    $birthDate = trim((string) ($_POST['birth_date'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $address = trim((string) ($_POST['address'] ?? ''));
    $school = trim((string) ($_POST['school_name'] ?? ''));
    $about = trim((string) ($_POST['about'] ?? ''));

    remember_input($_POST);

    if ($programId <= 0 || find_active_program($programId) === null) {
        flash('danger', 'Yo‘nalishni to‘g‘ri tanlang.');
    } elseif ($birthDate === '' || !is_valid_birth_date($birthDate)) {
        flash('danger', 'Tug‘ilgan sana noto‘g‘ri kiritildi.');
    } elseif ($phone === '' || $address === '' || $school === '') {
        flash('danger', 'Majburiy maydonlarni to‘ldiring.');
    } else {
        try {
            $imageName = store_uploaded_image('photo', 'application');
        } catch (RuntimeException $exception) {
            flash('danger', $exception->getMessage());
            redirect('apply.php');
        }

        $stmt = db()->prepare(
            'INSERT INTO applications(user_id, program_id, birth_date, phone, address, school_name, about, photo_path, status)
             VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            current_user()['id'],
            $programId,
            $birthDate,
            $phone,
            $address,
            $school,
            $about,
            $imageName,
            'new',
        ]);

        clear_old();
        flash('success', 'Arizangiz muvaffaqiyatli qabul qilindi.');
        redirect('apply.php');
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="glass-card" data-reveal>
      <span class="eyebrow">Onlayn qabul</span>
      <h1>Arizangizni bir necha daqiqada yuboring</h1>
      <p>Forma soddalashtirilgan, rasm yuklash xavfsizlashtirilgan va ma’lumotlar admin panelga tartibli tarzda tushadi.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-card" data-reveal>
      <h3>Ariza formasi</h3>
      <p style="margin-bottom:20px;">Majburiy maydonlarni to‘liq kiriting. Rasm yuklasangiz, 2 MB gacha JPG, PNG yoki WEBP formatdan foydalaning.</p>

      <form method="post" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

        <div class="form-grid">
          <div class="field">
            <label class="required" for="program_id">Yo‘nalish</label>
            <select id="program_id" name="program_id">
              <option value="">Tanlang</option>
              <?php foreach ($programs as $program): ?>
                <option value="<?= (int) $program['id'] ?>" <?= old('program_id') === (string) $program['id'] ? 'selected' : '' ?>>
                  <?= e($program['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="field">
            <label class="required" for="birth_date">Tug‘ilgan sana</label>
            <input id="birth_date" type="date" name="birth_date" value="<?= old('birth_date') ?>">
          </div>

          <div class="field">
            <label class="required" for="phone">Telefon</label>
            <input id="phone" name="phone" value="<?= old('phone') ?>" autocomplete="tel">
          </div>

          <div class="field">
            <label class="required" for="address">Manzil</label>
            <input id="address" name="address" value="<?= old('address') ?>" autocomplete="street-address">
          </div>

          <div class="field-full">
            <label class="required" for="school_name">Oldingi maktab yoki litsey</label>
            <input id="school_name" name="school_name" value="<?= old('school_name') ?>">
          </div>

          <div class="field-full">
            <label for="about">Qo‘shimcha ma’lumot</label>
            <textarea id="about" name="about"><?= old('about') ?></textarea>
          </div>

          <div class="field-full">
            <label for="photo">Rasm</label>
            <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
            <span class="helper-text">Fayl hajmi 2 MB gacha bo‘lishi kerak.</span>
          </div>

          <div class="field-full">
            <button class="btn btn-primary" type="submit">Ariza yuborish</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

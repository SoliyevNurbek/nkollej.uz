<?php
require_once __DIR__ . '/config/bootstrap.php';

require_guest();

$pageTitle = 'Ro‘yxatdan o‘tish';
$pageDescription = 'N-Kollej platformasida yangi foydalanuvchi sifatida ro‘yxatdan o‘tish.';

if (is_post()) {
    verify_csrf();

    $first = trim((string) ($_POST['first_name'] ?? ''));
    $last = trim((string) ($_POST['last_name'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirmation'] ?? '');

    remember_input($_POST);

    if ($first === '' || $last === '' || $username === '' || $email === '' || $password === '') {
        flash('danger', 'Barcha maydonlarni to‘ldiring.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('danger', 'Email formati noto‘g‘ri.');
    } elseif (strlen($password) < 6) {
        flash('danger', 'Parol kamida 6 ta belgidan iborat bo‘lishi kerak.');
    } elseif ($password !== $confirm) {
        flash('danger', 'Parollar mos emas.');
    } else {
        $stmt = db()->prepare('SELECT COUNT(*) FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);

        if ((int) $stmt->fetchColumn() > 0) {
            flash('danger', 'Bu login yoki email allaqachon mavjud.');
        } else {
            $stmt = db()->prepare(
                'INSERT INTO users(first_name, last_name, username, email, password_hash, role)
                 VALUES(?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $first,
                $last,
                $username,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                'student',
            ]);

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => (int) db()->lastInsertId(),
                'first_name' => $first,
                'last_name' => $last,
                'username' => $username,
                'email' => $email,
                'role' => 'student',
            ];

            clear_old();
            flash('success', 'Ro‘yxatdan o‘tish muvaffaqiyatli yakunlandi.');
            redirect('index.php');
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container auth-wrap">
    <div class="auth-card" data-reveal>
      <span class="eyebrow">Ro‘yxatdan o‘tish</span>
      <h1>Bir necha qadamda platformaga qo‘shiling</h1>
      <p style="margin-bottom:22px;">Hisob ochganingizdan keyin onlayn ariza topshirish va holatni boshqarish osonlashadi.</p>

      <form method="post" novalidate>
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

        <div class="form-grid">
          <div class="field">
            <label class="required" for="first_name">Ism</label>
            <input id="first_name" name="first_name" value="<?= old('first_name') ?>" autocomplete="given-name">
          </div>

          <div class="field">
            <label class="required" for="last_name">Familya</label>
            <input id="last_name" name="last_name" value="<?= old('last_name') ?>" autocomplete="family-name">
          </div>

          <div class="field">
            <label class="required" for="username">Login</label>
            <input id="username" name="username" value="<?= old('username') ?>" autocomplete="username">
          </div>

          <div class="field">
            <label class="required" for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= old('email') ?>" autocomplete="email">
          </div>

          <div class="field">
            <label class="required" for="password">Parol</label>
            <input id="password" type="password" name="password" autocomplete="new-password">
          </div>

          <div class="field">
            <label class="required" for="password_confirmation">Parolni takrorlang</label>
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
          </div>

          <div class="field-full">
            <button class="btn btn-primary btn-block" type="submit">Ro‘yxatdan o‘tish</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

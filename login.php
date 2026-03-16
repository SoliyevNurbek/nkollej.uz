<?php
require_once __DIR__ . '/config/bootstrap.php';

require_guest();

$pageTitle = 'Kirish';
$pageDescription = 'Shaxsiy kabinet yoki admin panelga xavfsiz kirish.';

if (is_post()) {
    verify_csrf();

    $login = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    remember_input($_POST);

    $stmt = db()->prepare('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, (string) $user['password_hash'])) {
        flash('danger', 'Login yoki parol xato.');
    } else {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        clear_old();
        flash('success', 'Tizimga muvaffaqiyatli kirdingiz.');
        redirect('index.php');
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container auth-wrap">
    <div class="auth-card" data-reveal>
      <span class="eyebrow">Kirish</span>
      <h1>Shaxsiy profilingizga xavfsiz kiring</h1>
      <p style="margin-bottom:22px;">Login yoki email orqali tizimga kirishingiz mumkin.</p>

      <form method="post" novalidate>
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

        <div class="form-grid">
          <div class="field-full">
            <label class="required" for="login">Login yoki email</label>
            <input id="login" name="login" value="<?= old('login') ?>" autocomplete="username">
          </div>

          <div class="field-full">
            <label class="required" for="password">Parol</label>
            <input id="password" type="password" name="password" autocomplete="current-password">
          </div>

          <div class="field-full">
            <button class="btn btn-primary btn-block" type="submit">Kirish</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

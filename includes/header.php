<?php
require_once __DIR__ . '/../config/bootstrap.php';

$flash = get_flash();
$user = current_user();
$navigation = [
    ['label' => 'Bosh sahifa', 'path' => 'index.php'],
    ['label' => 'Yo‘nalishlar', 'path' => 'programs.php'],
    ['label' => 'Biz haqimizda', 'path' => 'about.php'],
    ['label' => 'Bog‘lanish', 'path' => 'contact.php'],
];

if (auth_check()) {
    $navigation[] = ['label' => 'Ariza topshirish', 'path' => 'apply.php'];
}

if (is_admin()) {
    $navigation[] = ['label' => 'Admin', 'path' => 'admin/dashboard.php'];
}
?>
<!doctype html>
<html lang="uz">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(($pageTitle ?? app_name()) . ' | ' . app_name()) ?></title>
  <meta name="description" content="<?= e($pageDescription ?? 'Kollej qabul, yo‘nalishlar va boshqaruv uchun tezkor va zamonaviy platforma.') ?>">
  <link rel="preload" href="<?= e(asset_url('css/style.css')) ?>" as="style">
  <link rel="stylesheet" href="<?= e(asset_url('css/style.css')) ?>">
</head>
<body>
<div class="site-shell">
  <header class="site-header">
    <div class="container">
      <div class="topbar">
        <a class="brand" href="<?= e(url('index.php')) ?>">
          <span class="brand-mark">N</span>
          <span class="brand-copy">
            <strong><?= e(app_name()) ?></strong>
            <small>Raqamli kollej platformasi</small>
          </span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="siteNav" data-nav-toggle>
          <span></span>
          <span></span>
          <span></span>
        </button>

        <nav class="site-nav" id="siteNav" data-nav-panel>
          <ul class="nav-list">
            <?php foreach ($navigation as $item): ?>
              <li>
                <a class="<?= nav_is_active($item['path']) ? 'active' : '' ?>" href="<?= e(url($item['path'])) ?>">
                  <?= e($item['label']) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>

          <div class="nav-actions">
            <?php if ($user): ?>
              <div class="user-chip">
                <span class="user-dot"></span>
                <span><?= e($user['first_name']) ?></span>
              </div>
              <a class="btn btn-ghost" href="<?= e(url('logout.php')) ?>">Chiqish</a>
            <?php else: ?>
              <a class="btn btn-ghost" href="<?= e(url('login.php')) ?>">Kirish</a>
              <a class="btn btn-primary" href="<?= e(url('register.php')) ?>">Ro‘yxatdan o‘tish</a>
            <?php endif; ?>
          </div>
        </nav>
      </div>
    </div>
  </header>

  <main>
    <?php if ($flash): ?>
      <div class="container section-sm">
        <div class="alert alert-<?= e($flash['type']) ?>">
          <?= e($flash['message']) ?>
        </div>
      </div>
    <?php endif; ?>

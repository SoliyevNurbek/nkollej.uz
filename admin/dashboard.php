<?php
require_once __DIR__ . '/../config/bootstrap.php';

require_admin();

$pageTitle = 'Admin panel';
$pageDescription = 'Arizalar, xabarlar va umumiy platforma ko‘rsatkichlari.';

$stats = db()->query(
    "SELECT
        (SELECT COUNT(*) FROM users) AS users_count,
        (SELECT COUNT(*) FROM applications) AS applications_count,
        (SELECT COUNT(*) FROM contact_messages) AS messages_count,
        (SELECT COUNT(*) FROM programs WHERE is_active = 1) AS active_programs"
)->fetch();

$applications = db()->query(
    "SELECT
        a.id,
        a.phone,
        a.school_name,
        a.status,
        a.created_at,
        a.photo_path,
        u.first_name,
        u.last_name,
        p.name AS program_name
     FROM applications a
     INNER JOIN users u ON u.id = a.user_id
     INNER JOIN programs p ON p.id = a.program_id
     ORDER BY a.created_at DESC
     LIMIT 10"
)->fetchAll();

$messages = db()->query(
    "SELECT id, name, email, subject, created_at
     FROM contact_messages
     ORDER BY created_at DESC
     LIMIT 10"
)->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="glass-card" data-reveal>
      <span class="eyebrow">Admin panel</span>
      <h1>Jarayonlarni bir ekranda kuzating</h1>
      <p>So‘nggi arizalar, murojaatlar va asosiy ko‘rsatkichlar optimallashtirilgan jadval ko‘rinishida jamlandi.</p>
    </div>
  </div>
</section>

<section class="section-tight">
  <div class="container metrics-grid" style="grid-template-columns: repeat(4, minmax(0, 1fr));">
    <div class="dashboard-card" data-reveal>
      <div class="metric-label">Foydalanuvchilar</div>
      <div class="metric-value"><?= (int) ($stats['users_count'] ?? 0) ?></div>
    </div>
    <div class="dashboard-card" data-reveal>
      <div class="metric-label">Arizalar</div>
      <div class="metric-value"><?= (int) ($stats['applications_count'] ?? 0) ?></div>
    </div>
    <div class="dashboard-card" data-reveal>
      <div class="metric-label">Xabarlar</div>
      <div class="metric-value"><?= (int) ($stats['messages_count'] ?? 0) ?></div>
    </div>
    <div class="dashboard-card" data-reveal>
      <div class="metric-label">Faol yo‘nalishlar</div>
      <div class="metric-value"><?= (int) ($stats['active_programs'] ?? 0) ?></div>
    </div>
  </div>
</section>

<section class="section-tight">
  <div class="container dashboard-grid">
    <div class="table-card" data-reveal>
      <div class="table-head">
        <div>
          <h3>So‘nggi arizalar</h3>
          <div class="table-meta">Oxirgi 10 ta yozuv</div>
        </div>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>F.I.Sh.</th>
              <th>Yo‘nalish</th>
              <th>Telefon</th>
              <th>Status</th>
              <th>Rasm</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($applications as $application): ?>
              <tr>
                <td><?= (int) $application['id'] ?></td>
                <td>
                  <?= e($application['first_name'] . ' ' . $application['last_name']) ?><br>
                  <span class="muted"><?= e($application['school_name']) ?></span>
                </td>
                <td><?= e($application['program_name']) ?></td>
                <td><?= e($application['phone']) ?></td>
                <td>
                  <span class="status-pill"><?= e($application['status']) ?></span>
                </td>
                <td>
                  <?php if (!empty($application['photo_path'])): ?>
                    <a class="btn btn-ghost" href="<?= e(upload_url($application['photo_path'])) ?>" target="_blank" rel="noopener">Ko‘rish</a>
                  <?php else: ?>
                    <span class="muted">Yuklanmagan</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="table-card" data-reveal>
      <div class="table-head">
        <div>
          <h3>So‘nggi xabarlar</h3>
          <div class="table-meta">Oxirgi 10 ta murojaat</div>
        </div>
      </div>

      <div class="stack" style="padding: 16px 24px 24px;">
        <?php foreach ($messages as $message): ?>
          <article class="contact-card">
            <strong><?= e($message['subject']) ?></strong>
            <p><?= e($message['name']) ?> · <?= e($message['email']) ?></p>
            <p class="helper-text"><?= e(format_datetime($message['created_at'])) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

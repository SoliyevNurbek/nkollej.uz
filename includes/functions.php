<?php
declare(strict_types=1);

function app_name(): string
{
    return (string) env_value('APP_NAME', 'N-Kollej');
}

function app_url(string $path = ''): string
{
    $base = rtrim((string) env_value('APP_URL', ''), '/');

    if ($base === '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $base = rtrim($scheme . '://' . $host . ($scriptDir === '/' ? '' : $scriptDir), '/');
    }

    return $base . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function url(string $path = ''): string
{
    return app_url($path);
}

function asset_url(string $path): string
{
    return app_url('assets/' . ltrim($path, '/'));
}

function upload_url(?string $filename): string
{
    return app_url('uploads/' . ltrim((string) $filename, '/'));
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . (preg_match('~^https?://~i', $path) ? $path : app_url($path)));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['_csrf'];
}

function verify_csrf(): void
{
    if (!is_post()) {
        return;
    }

    $token = $_POST['_csrf'] ?? '';

    if (!hash_equals((string) ($_SESSION['_csrf'] ?? ''), (string) $token)) {
        http_response_code(419);
        exit('CSRF token yaroqsiz. Sahifani yangilab qayta urinib ko‘ring.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return is_array($flash) ? $flash : null;
}

function old(string $key, string $default = ''): string
{
    return e((string) ($_SESSION['_old'][$key] ?? $default));
}

function remember_input(array $input): void
{
    $_SESSION['_old'] = $input;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function current_path(): string
{
    return basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
}

function nav_is_active(string $path): bool
{
    return current_path() === basename($path);
}

function format_money(float $amount): string
{
    return number_format($amount, 0, '.', ' ') . ' so‘m';
}

function format_datetime(?string $value): string
{
    if (!$value) {
        return '';
    }

    $timestamp = strtotime($value);
    return $timestamp ? date('d.m.Y H:i', $timestamp) : $value;
}

function site_stats(): array
{
    static $stats = null;

    if ($stats !== null) {
        return $stats;
    }

    $stats = db()->query(
        "SELECT
            (SELECT COUNT(*) FROM users WHERE role = 'student') AS students,
            (SELECT COUNT(*) FROM applications) AS applications,
            (SELECT COUNT(*) FROM programs WHERE is_active = 1) AS programs,
            (SELECT COUNT(*) FROM contact_messages) AS messages"
    )->fetch() ?: [];

    return $stats;
}

function active_programs(?int $limit = null): array
{
    static $allPrograms = null;

    if ($allPrograms === null) {
        $allPrograms = db()->query(
            "SELECT id, name, short_description, duration_years, tuition_fee, capacity
             FROM programs
             WHERE is_active = 1
             ORDER BY id DESC"
        )->fetchAll();
    }

    if ($limit === null) {
        return $allPrograms;
    }

    return array_slice($allPrograms, 0, $limit);
}

function find_active_program(int $programId): ?array
{
    foreach (active_programs() as $program) {
        if ((int) $program['id'] === $programId) {
            return $program;
        }
    }

    return null;
}

function store_uploaded_image(string $fieldName, string $prefix = 'upload'): ?string
{
    $file = $_FILES[$fieldName] ?? null;

    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Fayl yuklash vaqtida xatolik yuz berdi.');
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('Rasm hajmi 2 MB dan katta bo‘lmasligi kerak.');
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        throw new RuntimeException('Yuklangan fayl tasdiqlanmadi.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string) $finfo->file($tmpName);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Rasm formati JPG, PNG yoki WEBP bo‘lishi kerak.');
    }

    $uploadDir = dirname(__DIR__) . '/uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
        throw new RuntimeException('Upload papkasini yaratib bo‘lmadi.');
    }

    $fileName = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
    $targetPath = $uploadDir . '/' . $fileName;

    if (!move_uploaded_file($tmpName, $targetPath)) {
        throw new RuntimeException('Rasmni saqlashda xatolik yuz berdi.');
    }

    return $fileName;
}

function is_valid_birth_date(string $date): bool
{
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return false;
    }

    return $timestamp <= strtotime('-10 years') && $timestamp >= strtotime('-80 years');
}

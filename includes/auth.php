<?php
declare(strict_types=1);

function current_user(): ?array
{
    $user = $_SESSION['user'] ?? null;
    return is_array($user) ? $user : null;
}

function auth_check(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? 'student') === 'admin';
}

function require_guest(): void
{
    if (auth_check()) {
        redirect('index.php');
    }
}

function require_auth(): void
{
    if (!auth_check()) {
        flash('danger', 'Avval tizimga kiring.');
        redirect('login.php');
    }
}

function require_admin(): void
{
    require_auth();

    if (!is_admin()) {
        flash('danger', 'Bu bo‘lim faqat admin uchun.');
        redirect('index.php');
    }
}

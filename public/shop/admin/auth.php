<?php
ini_set('session.save_path', __DIR__ . '/../../../sessions');
session_name('antechshop_admin');
session_set_cookie_params(['lifetime' => 2592000, 'httponly' => true, 'secure' => true, 'samesite' => 'Strict']);
session_start();

header('X-Robots-Tag: noindex');

require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/csrf.php';

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: /shop/admin/login.php');
        exit;
    }
}

function require_superadmin(): void
{
    require_admin();
    if (($_SESSION['admin_role'] ?? '') !== 'superadmin') {
        http_response_code(403);
        exit('Ruxsat yo\'q.');
    }
}

function current_admin(): array
{
    return [
        'id' => $_SESSION['admin_id'] ?? null,
        'username' => $_SESSION['admin_username'] ?? '',
        'full_name' => $_SESSION['admin_full_name'] ?? '',
        'role' => $_SESSION['admin_role'] ?? '',
    ];
}

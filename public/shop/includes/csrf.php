<?php
function csrf_token(): string
{
    if (empty($_SESSION['shop_csrf'])) {
        $_SESSION['shop_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['shop_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrf_token()) . '">';
}

function csrf_verify(?string $token): bool
{
    return !empty($_SESSION['shop_csrf']) && !empty($token) && hash_equals($_SESSION['shop_csrf'], $token);
}

function csrf_require(): void
{
    if (!csrf_verify($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('CSRF xato');
    }
}

<?php
require __DIR__ . '/auth.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: /shop/admin/index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    usleep(500000);

    $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = :u AND is_active = TRUE');
    $stmt->execute([':u' => $username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_full_name'] = $admin['full_name'];
        $_SESSION['admin_role'] = $admin['role'];
        header('Location: /shop/admin/index.php');
        exit;
    }
    $error = 'Login yoki parol xato.';
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex">
<title>Admin kirish</title>
<link rel="stylesheet" href="/shop/assets/css/style.css">
</head>
<body style="background:#0f172a;min-height:100vh;display:flex;align-items:center;justify-content:center">
<div class="form-box" style="width:100%;max-width:380px">
    <h1 class="shop-title">Admin panel</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <div class="form-group">
            <label>Login</label>
            <input type="text" name="username" required autofocus>
        </div>
        <div class="form-group">
            <label>Parol</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-block">Kirish</button>
    </form>
</div>
</body>
</html>

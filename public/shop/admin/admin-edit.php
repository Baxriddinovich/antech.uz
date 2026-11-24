<?php
require __DIR__ . '/auth.php';
require_superadmin();

$id = (int)($_GET['id'] ?? 0);
$admin = null;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $admin = $stmt->fetch();
    if (!$admin) {
        http_response_code(404);
        exit('Topilmadi');
    }
}

$errors = [];
$form = $admin ?: ['username' => '', 'full_name' => '', 'role' => 'admin'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $form['username'] = trim($_POST['username'] ?? '');
    $form['full_name'] = trim($_POST['full_name'] ?? '');
    $form['role'] = ($_POST['role'] ?? 'admin') === 'superadmin' ? 'superadmin' : 'admin';
    $password = $_POST['password'] ?? '';

    if ($form['username'] === '' || !preg_match('/^[a-zA-Z0-9_\.]{3,50}$/', $form['username'])) {
        $errors[] = "Login kamida 3 belgidan iborat, faqat harf/raqam/_ /. bo'lishi mumkin.";
    }
    if ($form['full_name'] === '') {
        $errors[] = "Ism-familiya kiritilishi shart.";
    }
    if (!$admin && strlen($password) < 8) {
        $errors[] = "Parol kamida 8 belgidan iborat bo'lishi kerak.";
    }
    if ($password !== '' && strlen($password) < 8) {
        $errors[] = "Parol kamida 8 belgidan iborat bo'lishi kerak.";
    }

    if (empty($errors)) {
        $dupCheck = $pdo->prepare('SELECT id FROM admins WHERE username = :u AND id != :id');
        $dupCheck->execute([':u' => $form['username'], ':id' => $id]);
        if ($dupCheck->fetch()) {
            $errors[] = "Bu login allaqachon mavjud.";
        }
    }

    if (empty($errors)) {
        if ($admin) {
            if ($password !== '') {
                $stmt = $pdo->prepare('UPDATE admins SET username=:u, full_name=:f, role=:r, password_hash=:p, updated_at=now() WHERE id=:id');
                $stmt->execute([':u' => $form['username'], ':f' => $form['full_name'], ':r' => $form['role'], ':p' => password_hash($password, PASSWORD_DEFAULT), ':id' => $id]);
            } else {
                $stmt = $pdo->prepare('UPDATE admins SET username=:u, full_name=:f, role=:r, updated_at=now() WHERE id=:id');
                $stmt->execute([':u' => $form['username'], ':f' => $form['full_name'], ':r' => $form['role'], ':id' => $id]);
            }
        } else {
            $stmt = $pdo->prepare('INSERT INTO admins (username, full_name, role, password_hash) VALUES (:u,:f,:r,:p)');
            $stmt->execute([':u' => $form['username'], ':f' => $form['full_name'], ':r' => $form['role'], ':p' => password_hash($password, PASSWORD_DEFAULT)]);
        }
        header('Location: /shop/admin/admins.php');
        exit;
    }
}

$pageTitle = $id > 0 ? 'Adminni tahrirlash' : 'Yangi admin';
require __DIR__ . '/includes/admin-header.php';
?>

<h1 class="shop-title"><?= e($pageTitle) ?></h1>

<?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>

<div class="form-box">
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-group">
            <label>Login *</label>
            <input type="text" name="username" value="<?= e($form['username']) ?>" required>
        </div>
        <div class="form-group">
            <label>Ism-familiya *</label>
            <input type="text" name="full_name" value="<?= e($form['full_name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Rol</label>
            <select name="role">
                <option value="admin" <?= $form['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="superadmin" <?= $form['role'] === 'superadmin' ? 'selected' : '' ?>>Superadmin</option>
            </select>
        </div>
        <div class="form-group">
            <label><?= $admin ? "Yangi parol (bo'sh qoldirsangiz o'zgarmaydi)" : "Parol *" ?></label>
            <input type="password" name="password" <?= $admin ? '' : 'required' ?>>
        </div>
        <button type="submit" class="btn">Saqlash</button>
    </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>

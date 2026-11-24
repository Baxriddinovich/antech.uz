<?php
require __DIR__ . '/auth.php';
require_superadmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle_active') {
    csrf_require();
    $id = (int)($_POST['id'] ?? 0);
    if ($id !== (int)$_SESSION['admin_id']) {
        $stmt = $pdo->prepare('UPDATE admins SET is_active = NOT is_active, updated_at = now() WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }
    header('Location: /shop/admin/admins.php');
    exit;
}

$admins = $pdo->query('SELECT * FROM admins ORDER BY created_at DESC')->fetchAll();

$pageTitle = 'Adminlar';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-topbar">
    <h1 class="shop-title" style="margin:0">Adminlar</h1>
    <a href="/shop/admin/admin-edit.php" class="btn">+ Yangi admin</a>
</div>

<table class="admin-table">
    <thead><tr><th>Login</th><th>Ism</th><th>Rol</th><th>Holat</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($admins as $a): ?>
        <tr>
            <td><?= e($a['username']) ?></td>
            <td><?= e($a['full_name']) ?></td>
            <td><span class="status-pill"><?= e($a['role']) ?></span></td>
            <td><span class="status-pill"><?= $a['is_active'] ? 'Faol' : "O'chirilgan" ?></span></td>
            <td>
                <a href="/shop/admin/admin-edit.php?id=<?= (int)$a['id'] ?>" class="btn btn-outline" style="padding:4px 10px;font-size:.8rem">Tahrirlash</a>
                <?php if ((int)$a['id'] !== (int)$_SESSION['admin_id']): ?>
                    <form method="post" style="display:inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="toggle_active">
                        <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                        <button type="submit" class="btn btn-outline" style="padding:4px 10px;font-size:.8rem"><?= $a['is_active'] ? "O'chirish" : 'Yoqish' ?></button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>

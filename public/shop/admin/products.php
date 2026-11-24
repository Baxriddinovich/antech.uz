<?php
require __DIR__ . '/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle_active') {
    csrf_require();
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare('UPDATE products SET is_active = NOT is_active, updated_at = now() WHERE id = :id');
    $stmt->execute([':id' => $id]);
    header('Location: /shop/admin/products.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$params = [];
$where = '1=1';
if ($q !== '') {
    $where = 'name ILIKE :q';
    $params[':q'] = '%' . $q . '%';
}
$stmt = $pdo->prepare("SELECT * FROM products WHERE $where ORDER BY created_at DESC LIMIT 200");
$stmt->execute($params);
$products = $stmt->fetchAll();

$pageTitle = 'Mahsulotlar';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="admin-topbar">
    <h1 class="shop-title" style="margin:0">Mahsulotlar</h1>
    <a href="/shop/admin/product-edit.php" class="btn">+ Yangi mahsulot</a>
</div>

<form method="get" style="margin-bottom:16px;max-width:300px">
    <input type="text" name="q" placeholder="Qidirish..." value="<?= e($q) ?>" style="width:100%;padding:8px;border:1px solid #e2e8f0;border-radius:8px">
</form>

<table class="admin-table">
    <thead><tr><th>Nomi</th><th>Narx</th><th>Zaxira</th><th>Holat</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($products as $p): ?>
        <tr>
            <td><a href="/shop/admin/product-edit.php?id=<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a></td>
            <td><?= money($p['price']) ?></td>
            <td><?= (int)$p['stock'] ?></td>
            <td><span class="status-pill"><?= $p['is_active'] ? 'Faol' : "O'chirilgan" ?></span></td>
            <td>
                <form method="post" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="toggle_active">
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button type="submit" class="btn btn-outline" style="padding:4px 10px;font-size:.8rem"><?= $p['is_active'] ? "O'chirish" : 'Yoqish' ?></button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>

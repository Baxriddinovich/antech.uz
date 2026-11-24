<?php
require __DIR__ . '/auth.php';
require_admin();

$totalProducts = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE is_active = TRUE')->fetchColumn();
$lowStock = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE is_active = TRUE AND stock <= 3')->fetchColumn();
$newOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn();
$recentOrders = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT 8')->fetchAll();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/admin-header.php';
$admin = current_admin();
?>

<div class="admin-topbar">
    <h1 class="shop-title" style="margin:0">Xush kelibsiz, <?= e($admin['full_name']) ?></h1>
</div>

<div class="product-grid" style="margin-bottom:30px">
    <div class="product-card body" style="padding:20px"><h3>Faol mahsulotlar</h3><p class="price" style="font-size:1.6rem"><?= $totalProducts ?></p></div>
    <div class="product-card body" style="padding:20px"><h3>Kam qolgan (&le;3)</h3><p class="price" style="font-size:1.6rem;color:#dc2626"><?= $lowStock ?></p></div>
    <div class="product-card body" style="padding:20px"><h3>Yangi buyurtmalar</h3><p class="price" style="font-size:1.6rem"><?= $newOrders ?></p></div>
</div>

<h2 style="margin-bottom:14px">So'nggi buyurtmalar</h2>
<table class="admin-table">
    <thead><tr><th>#</th><th>Mijoz</th><th>Telefon</th><th>Summa</th><th>Status</th><th>Sana</th></tr></thead>
    <tbody>
    <?php foreach ($recentOrders as $o): ?>
        <tr>
            <td><a href="/shop/admin/order-edit.php?id=<?= (int)$o['id'] ?>">#<?= (int)$o['id'] ?></a></td>
            <td><?= e($o['customer_name']) ?></td>
            <td><?= e($o['customer_phone']) ?></td>
            <td><?= money($o['total']) ?></td>
            <td><span class="status-pill"><?= e($o['status']) ?></span></td>
            <td><?= e($o['created_at']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>

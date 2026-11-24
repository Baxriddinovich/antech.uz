<?php
require __DIR__ . '/auth.php';
require_admin();

$statusFilter = $_GET['status'] ?? '';
$validStatuses = ['new', 'processing', 'confirmed', 'shipped', 'completed', 'cancelled'];

$params = [];
$where = '1=1';
if (in_array($statusFilter, $validStatuses, true)) {
    $where = 'status = :status';
    $params[':status'] = $statusFilter;
}
$stmt = $pdo->prepare("SELECT * FROM orders WHERE $where ORDER BY created_at DESC LIMIT 300");
$stmt->execute($params);
$orders = $stmt->fetchAll();

$pageTitle = 'Buyurtmalar';
require __DIR__ . '/includes/admin-header.php';
?>

<h1 class="shop-title">Buyurtmalar</h1>

<form method="get" style="margin-bottom:16px">
    <select name="status" onchange="this.form.submit()">
        <option value="">Barcha statuslar</option>
        <?php foreach ($validStatuses as $s): ?>
            <option value="<?= $s ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= e($s) ?></option>
        <?php endforeach; ?>
    </select>
</form>

<table class="admin-table">
    <thead><tr><th>#</th><th>Mijoz</th><th>Telefon</th><th>Summa</th><th>Status</th><th>Sana</th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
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

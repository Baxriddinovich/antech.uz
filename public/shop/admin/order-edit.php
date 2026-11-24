<?php
require __DIR__ . '/auth.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$validStatuses = ['new', 'processing', 'confirmed', 'shipped', 'completed', 'cancelled'];

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id');
$stmt->execute([':id' => $id]);
$order = $stmt->fetch();
if (!$order) {
    http_response_code(404);
    exit('Topilmadi');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $status = $_POST['status'] ?? '';
    if (in_array($status, $validStatuses, true)) {
        $upd = $pdo->prepare('UPDATE orders SET status = :s, updated_at = now() WHERE id = :id');
        $upd->execute([':s' => $status, ':id' => $id]);
        header('Location: /shop/admin/order-edit.php?id=' . $id);
        exit;
    }
}

$itemsStmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = :id');
$itemsStmt->execute([':id' => $id]);
$items = $itemsStmt->fetchAll();

$pageTitle = 'Buyurtma #' . $id;
require __DIR__ . '/includes/admin-header.php';
?>

<h1 class="shop-title">Buyurtma #<?= (int)$order['id'] ?></h1>

<div class="form-box" style="max-width:700px">
    <p><strong>Mijoz:</strong> <?= e($order['customer_name']) ?></p>
    <p><strong>Telefon:</strong> <?= e($order['customer_phone']) ?></p>
    <p><strong>Manzil:</strong> <?= e($order['customer_address'] ?: '-') ?></p>
    <p><strong>Izoh:</strong> <?= e($order['comment'] ?: '-') ?></p>
    <p><strong>Sana:</strong> <?= e($order['created_at']) ?></p>

    <h3 style="margin-top:16px">Mahsulotlar</h3>
    <table class="admin-table">
        <thead><tr><th>Nomi</th><th>Narx</th><th>Miqdor</th><th>Jami</th></tr></thead>
        <tbody>
        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= e($it['product_name']) ?></td>
                <td><?= money($it['unit_price']) ?></td>
                <td><?= (int)$it['qty'] ?></td>
                <td><?= money($it['line_total']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p style="margin-top:10px"><strong>Jami: <?= money($order['total']) ?></strong></p>

    <form method="post" style="margin-top:20px;display:flex;gap:10px">
        <?= csrf_field() ?>
        <select name="status">
            <?php foreach ($validStatuses as $s): ?>
                <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Statusni yangilash</button>
    </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>

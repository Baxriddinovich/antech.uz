<?php
require __DIR__ . '/includes/bootstrap.php';

$orderId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id, total, created_at FROM orders WHERE id = :id');
$stmt->execute([':id' => $orderId]);
$order = $stmt->fetch();

$pageTitle = 'Buyurtma qabul qilindi';
require __DIR__ . '/includes/header.php';
?>

<?php if (!$order): ?>
    <div class="empty-state">Buyurtma topilmadi.</div>
<?php else: ?>
    <div class="form-box">
        <h1 class="shop-title">Rahmat! Buyurtmangiz qabul qilindi.</h1>
        <p>Buyurtma raqami: <strong>#<?= (int)$order['id'] ?></strong></p>
        <p>Jami summa: <strong><?= money($order['total']) ?></strong></p>
        <p style="margin-top:14px;color:var(--text-muted)">Tez orada operatorlarimiz siz bilan bog'lanadi.</p>
        <a href="/shop/" class="btn" style="margin-top:20px">Katalogga qaytish</a>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>

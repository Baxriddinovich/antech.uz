<?php
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $action = $_POST['action'] ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);
    if ($action === 'update') {
        cart_update($pdo, $productId, (int)($_POST['qty'] ?? 1));
    } elseif ($action === 'remove') {
        cart_remove($productId);
    }
    header('Location: /shop/cart.php');
    exit;
}

$items = cart_items($pdo);
$total = cart_total($items);

$pageTitle = 'Savatcha';
require __DIR__ . '/includes/header.php';
?>

<h1 class="shop-title">Savatcha</h1>

<?php if (empty($items)): ?>
    <div class="empty-state">Savatcha bo'sh. <a href="/shop/">Katalogga qaytish</a></div>
<?php else: ?>
    <table class="cart-table">
        <thead>
            <tr><th>Mahsulot</th><th>Narx</th><th>Miqdor</th><th>Jami</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td style="display:flex;align-items:center;gap:12px">
                    <span class="cart-row-img"><img src="/shop/assets/uploads/<?= e($item['image_path'] ?: 'placeholder.svg') ?>" alt=""></span>
                    <a href="/shop/product.php?slug=<?= e($item['slug']) ?>"><?= e($item['name']) ?></a>
                </td>
                <td><?= money($item['price']) ?></td>
                <td>
                    <form method="post" style="display:flex;gap:6px">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                        <input type="number" name="qty" value="<?= (int)$item['qty'] ?>" min="1" class="qty-input" onchange="this.form.submit()">
                    </form>
                </td>
                <td><?= money($item['line_total']) ?></td>
                <td>
                    <form method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                        <button type="submit" class="btn btn-danger" style="padding:6px 10px">O'chirish</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="cart-summary">
        <div class="cart-summary-box">
            <div class="total-row"><span>Jami:</span><span><?= money($total) ?></span></div>
            <a href="/shop/checkout.php" class="btn btn-block">Buyurtma berish</a>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>

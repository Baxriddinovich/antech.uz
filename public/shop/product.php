<?php
require __DIR__ . '/includes/bootstrap.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare('SELECT p.*, c.name AS category_name, b.name AS brand_name FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    LEFT JOIN brands b ON b.id = p.brand_id
    WHERE p.slug = :slug AND p.is_active = TRUE');
$stmt->execute([':slug' => $slug]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    $pageTitle = 'Topilmadi';
    require __DIR__ . '/includes/header.php';
    echo '<div class="empty-state">Mahsulot topilmadi.</div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$added = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_to_cart') {
    csrf_require();
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    cart_add($pdo, (int)$product['id'], $qty);
    $added = true;
}

$specs = json_decode($product['specs'] ?? '{}', true) ?: [];
$pageTitle = $product['name'];
require __DIR__ . '/includes/header.php';
?>

<?php if ($added): ?>
    <div class="alert alert-success">Mahsulot savatchaga qo'shildi. <a href="/shop/cart.php">Savatchani ko'rish</a></div>
<?php endif; ?>

<div class="product-detail">
    <div class="thumb">
        <img src="/shop/assets/uploads/<?= e($product['image_path'] ?: 'placeholder.svg') ?>" alt="<?= e($product['name']) ?>">
    </div>
    <div>
        <h1 class="shop-title"><?= e($product['name']) ?></h1>
        <p style="color:var(--text-muted);margin-bottom:10px">
            <?= e($product['brand_name'] ?? '') ?> &middot; <?= e($product['category_name'] ?? '') ?>
        </p>
        <div class="price-row" style="margin-bottom:16px">
            <span class="price" style="font-size:1.4rem"><?= money($product['price']) ?></span>
            <?php if ($product['old_price']): ?><span class="old-price"><?= money($product['old_price']) ?></span><?php endif; ?>
        </div>
        <p><?= nl2br(e($product['description'])) ?></p>

        <?php if (!empty($specs)): ?>
            <table class="specs-table">
                <?php foreach ($specs as $key => $value): ?>
                    <tr><td><?= e($key) ?></td><td><?= e($value) ?></td></tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <?php if ($product['stock'] > 0): ?>
            <form method="post" style="margin-top:20px;display:flex;gap:10px;align-items:center">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add_to_cart">
                <input type="number" name="qty" value="1" min="1" max="<?= (int)$product['stock'] ?>" class="qty-input">
                <button type="submit" class="btn">Savatchaga qo'shish</button>
            </form>
            <p style="margin-top:10px;color:var(--text-muted);font-size:.85rem"><?= (int)$product['stock'] ?> dona mavjud</p>
        <?php else: ?>
            <p class="alert alert-error" style="margin-top:20px">Hozircha mavjud emas</p>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

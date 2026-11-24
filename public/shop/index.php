<?php
require __DIR__ . '/includes/bootstrap.php';

$perPage = 12;
$page = max(1, (int)($_GET['page'] ?? 1));
$q = trim($_GET['q'] ?? '');
$categoryId = (int)($_GET['category'] ?? 0);
$brandId = (int)($_GET['brand'] ?? 0);

$where = ['is_active = TRUE'];
$params = [];

if ($q !== '') {
    $where[] = 'name ILIKE :q';
    $params[':q'] = '%' . $q . '%';
}
if ($categoryId > 0) {
    $where[] = 'category_id = :category_id';
    $params[':category_id'] = $categoryId;
}
if ($brandId > 0) {
    $where[] = 'brand_id = :brand_id';
    $params[':brand_id'] = $brandId;
}
$whereSql = implode(' AND ', $where);

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM products WHERE $whereSql ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

$categories = $pdo->query('SELECT * FROM categories ORDER BY sort_order')->fetchAll();
$brands = $pdo->query('SELECT * FROM brands ORDER BY sort_order')->fetchAll();

$pageTitle = 'Katalog';
require __DIR__ . '/includes/header.php';
?>

<h1 class="shop-title">Telefonlar va aksessuarlar</h1>

<form class="filters" method="get">
    <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
    <select name="category" onchange="this.form.submit()">
        <option value="0">Barcha kategoriyalar</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $categoryId === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="brand" onchange="this.form.submit()">
        <option value="0">Barcha brendlar</option>
        <?php foreach ($brands as $b): ?>
            <option value="<?= $b['id'] ?>" <?= $brandId === (int)$b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <?php if ($categoryId || $brandId || $q !== ''): ?>
        <a class="clear" href="/shop/">Filtrni tozalash</a>
    <?php endif; ?>
</form>

<?php if (empty($products)): ?>
    <div class="empty-state">Hech qanday mahsulot topilmadi.</div>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $p): ?>
            <div class="product-card">
                <a class="thumb" href="/shop/product.php?slug=<?= e($p['slug']) ?>">
                    <img src="/shop/assets/uploads/<?= e($p['image_path'] ?: 'placeholder.svg') ?>" alt="<?= e($p['name']) ?>">
                </a>
                <div class="body">
                    <?php if ($p['old_price']): ?><span class="badge-sale">Chegirma</span><?php endif; ?>
                    <h3><a href="/shop/product.php?slug=<?= e($p['slug']) ?>"><?= e($p['name']) ?></a></h3>
                    <div class="price-row">
                        <span class="price"><?= money($p['price']) ?></span>
                        <?php if ($p['old_price']): ?><span class="old-price"><?= money($p['old_price']) ?></span><?php endif; ?>
                    </div>
                    <a class="btn btn-block" href="/shop/product.php?slug=<?= e($p['slug']) ?>">Ko'rish</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php
                $qs = $_GET;
                $qs['page'] = $i;
                ?>
                <?php if ($i === $page): ?>
                    <span class="active"><?= $i ?></span>
                <?php else: ?>
                    <a href="?<?= e(http_build_query($qs)) ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>

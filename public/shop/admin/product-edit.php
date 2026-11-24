<?php
require __DIR__ . '/auth.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$product = null;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();
    if (!$product) {
        http_response_code(404);
        exit('Topilmadi');
    }
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY sort_order')->fetchAll();
$brands = $pdo->query('SELECT * FROM brands ORDER BY sort_order')->fetchAll();

$errors = [];
$form = $product ?: ['name' => '', 'description' => '', 'category_id' => '', 'brand_id' => '', 'price' => '', 'old_price' => '', 'stock' => 0, 'image_path' => '', 'specs' => '{}'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $form['name'] = trim($_POST['name'] ?? '');
    $form['description'] = trim($_POST['description'] ?? '');
    $form['category_id'] = (int)($_POST['category_id'] ?? 0) ?: null;
    $form['brand_id'] = (int)($_POST['brand_id'] ?? 0) ?: null;
    $form['price'] = $_POST['price'] ?? '';
    $form['old_price'] = trim($_POST['old_price'] ?? '') !== '' ? $_POST['old_price'] : null;
    $form['stock'] = (int)($_POST['stock'] ?? 0);
    $specsText = trim($_POST['specs'] ?? '');

    if ($form['name'] === '') {
        $errors[] = "Nomi kiritilishi shart.";
    }
    if (!is_numeric($form['price']) || (float)$form['price'] < 0) {
        $errors[] = "Narx noto'g'ri.";
    }
    $specsJson = '{}';
    if ($specsText !== '') {
        $decoded = json_decode($specsText, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            $errors[] = "Xususiyatlar (specs) to'g'ri JSON formatida bo'lishi kerak, masalan: {\"RAM\":\"8GB\"}";
        } else {
            $specsJson = json_encode($decoded);
        }
    }

    $imagePath = $form['image_path'] ?? '';
    if (!empty($_FILES['image']['name'])) {
        [$ok, $extOrError] = validate_uploaded_image($_FILES['image']);
        if (!$ok) {
            $errors[] = $extOrError;
        } else {
            $imagePath = store_uploaded_image($_FILES['image'], $extOrError);
        }
    }

    if (empty($errors)) {
        $slugBase = slugify($form['name']);
        $slug = $slugBase;
        $i = 1;
        while (true) {
            $check = $pdo->prepare('SELECT id FROM products WHERE slug = :s AND id != :id');
            $check->execute([':s' => $slug, ':id' => $id]);
            if (!$check->fetch()) {
                break;
            }
            $slug = $slugBase . '-' . (++$i);
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE products SET name=:name, slug=:slug, description=:description, category_id=:category_id, brand_id=:brand_id, price=:price, old_price=:old_price, image_path=:image_path, stock=:stock, specs=:specs, updated_at=now() WHERE id=:id');
            $stmt->execute([
                ':name' => $form['name'], ':slug' => $slug, ':description' => $form['description'],
                ':category_id' => $form['category_id'], ':brand_id' => $form['brand_id'],
                ':price' => $form['price'], ':old_price' => $form['old_price'],
                ':image_path' => $imagePath, ':stock' => $form['stock'], ':specs' => $specsJson, ':id' => $id,
            ]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO products (name, slug, description, category_id, brand_id, price, old_price, image_path, stock, specs) VALUES (:name,:slug,:description,:category_id,:brand_id,:price,:old_price,:image_path,:stock,:specs)');
            $stmt->execute([
                ':name' => $form['name'], ':slug' => $slug, ':description' => $form['description'],
                ':category_id' => $form['category_id'], ':brand_id' => $form['brand_id'],
                ':price' => $form['price'], ':old_price' => $form['old_price'],
                ':image_path' => $imagePath, ':stock' => $form['stock'], ':specs' => $specsJson,
            ]);
        }
        header('Location: /shop/admin/products.php');
        exit;
    }
}

$pageTitle = $id > 0 ? 'Mahsulotni tahrirlash' : 'Yangi mahsulot';
require __DIR__ . '/includes/admin-header.php';
?>

<h1 class="shop-title"><?= e($pageTitle) ?></h1>

<?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>

<div class="form-box" style="max-width:700px">
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="form-group">
            <label>Nomi *</label>
            <input type="text" name="name" value="<?= e($form['name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Tavsif</label>
            <textarea name="description" rows="3"><?= e($form['description']) ?></textarea>
        </div>
        <div class="form-group">
            <label>Kategoriya</label>
            <select name="category_id">
                <option value="0">—</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($form['category_id'] ?? null) == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Brend</label>
            <select name="brand_id">
                <option value="0">—</option>
                <?php foreach ($brands as $b): ?>
                    <option value="<?= $b['id'] ?>" <?= ($form['brand_id'] ?? null) == $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Narx *</label>
            <input type="number" step="0.01" name="price" value="<?= e((string)$form['price']) ?>" required>
        </div>
        <div class="form-group">
            <label>Eski narx (chegirma ko'rsatish uchun)</label>
            <input type="number" step="0.01" name="old_price" value="<?= e((string)($form['old_price'] ?? '')) ?>">
        </div>
        <div class="form-group">
            <label>Zaxira (dona)</label>
            <input type="number" name="stock" value="<?= (int)$form['stock'] ?>">
        </div>
        <div class="form-group">
            <label>Xususiyatlar (JSON, masalan {"RAM":"8GB"})</label>
            <textarea name="specs" rows="2"><?= e(is_string($form['specs']) ? $form['specs'] : json_encode($form['specs'])) ?></textarea>
        </div>
        <div class="form-group">
            <label>Rasm</label>
            <?php if (!empty($form['image_path'])): ?>
                <img src="/shop/assets/uploads/<?= e($form['image_path']) ?>" style="width:100px;margin-bottom:8px;border-radius:8px">
            <?php endif; ?>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
        </div>
        <button type="submit" class="btn">Saqlash</button>
    </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>

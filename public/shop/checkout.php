<?php
require __DIR__ . '/includes/bootstrap.php';

$items = cart_items($pdo);
if (empty($items)) {
    header('Location: /shop/cart.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['customer_phone'] ?? '');
    $address = trim($_POST['customer_address'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if ($name === '') {
        $errors[] = "Ismingizni kiriting.";
    }
    if (!preg_match('/^\+?[0-9\s\-]{7,20}$/', $phone)) {
        $errors[] = "Telefon raqamni to'g'ri kiriting.";
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $total = 0;
            $lines = [];
            foreach (array_keys($_SESSION['cart'] ?? []) as $productId) {
                $stmt = $pdo->prepare('SELECT id, name, price, stock FROM products WHERE id = :id AND is_active = TRUE FOR UPDATE');
                $stmt->execute([':id' => $productId]);
                $product = $stmt->fetch();
                if (!$product) {
                    continue;
                }
                $qty = min((int)$_SESSION['cart'][$productId], (int)$product['stock']);
                if ($qty < 1) {
                    continue;
                }
                $lineTotal = (float)$product['price'] * $qty;
                $total += $lineTotal;
                $lines[] = [
                    'product_id' => $product['id'],
                    'product_name' => $product['name'],
                    'unit_price' => $product['price'],
                    'qty' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            if (empty($lines)) {
                $pdo->rollBack();
                $errors[] = "Savatchangizdagi mahsulotlar hozirda mavjud emas.";
            } else {
                $orderStmt = $pdo->prepare('INSERT INTO orders (customer_name, customer_phone, customer_address, comment, total) VALUES (:n, :p, :a, :c, :t) RETURNING id');
                $orderStmt->execute([
                    ':n' => $name,
                    ':p' => $phone,
                    ':a' => $address,
                    ':c' => $comment,
                    ':t' => $total,
                ]);
                $orderId = $orderStmt->fetchColumn();

                $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, unit_price, qty, line_total) VALUES (:o, :p, :n, :u, :q, :l)');
                $stockStmt = $pdo->prepare('UPDATE products SET stock = stock - :q, updated_at = now() WHERE id = :id');

                foreach ($lines as $line) {
                    $itemStmt->execute([
                        ':o' => $orderId,
                        ':p' => $line['product_id'],
                        ':n' => $line['product_name'],
                        ':u' => $line['unit_price'],
                        ':q' => $line['qty'],
                        ':l' => $line['line_total'],
                    ]);
                    $stockStmt->execute([':q' => $line['qty'], ':id' => $line['product_id']]);
                }

                $pdo->commit();
                $_SESSION['cart'] = [];
                header('Location: /shop/order-success.php?id=' . (int)$orderId);
                exit;
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = "Buyurtmani rasmiylashtirishda xatolik yuz berdi. Qaytadan urinib ko'ring.";
        }
    }
}

$total = cart_total($items);
$pageTitle = 'Buyurtma';
require __DIR__ . '/includes/header.php';
?>

<h1 class="shop-title">Buyurtmani rasmiylashtirish</h1>

<?php foreach ($errors as $err): ?>
    <div class="alert alert-error"><?= e($err) ?></div>
<?php endforeach; ?>

<div class="form-box">
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-group">
            <label>Ism-familiya *</label>
            <input type="text" name="customer_name" value="<?= e($_POST['customer_name'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Telefon raqam *</label>
            <input type="text" name="customer_phone" placeholder="+998901234567" value="<?= e($_POST['customer_phone'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Manzil</label>
            <input type="text" name="customer_address" value="<?= e($_POST['customer_address'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Izoh</label>
            <textarea name="comment" rows="3"><?= e($_POST['comment'] ?? '') ?></textarea>
        </div>
        <div class="cart-summary-box" style="margin-bottom:16px">
            <div class="total-row"><span>Jami to'lov:</span><span><?= money($total) ?></span></div>
        </div>
        <button type="submit" class="btn btn-block">Buyurtmani tasdiqlash</button>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

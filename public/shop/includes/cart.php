<?php
function cart_add(PDO $pdo, int $productId, int $qty): void
{
    $stmt = $pdo->prepare('SELECT id, stock FROM products WHERE id = :id AND is_active = TRUE');
    $stmt->execute([':id' => $productId]);
    $product = $stmt->fetch();
    if (!$product || $product['stock'] < 1) {
        return;
    }
    $_SESSION['cart'] ??= [];
    $current = $_SESSION['cart'][$productId] ?? 0;
    $_SESSION['cart'][$productId] = min($current + $qty, (int)$product['stock']);
}

function cart_update(PDO $pdo, int $productId, int $qty): void
{
    if ($qty <= 0) {
        cart_remove($productId);
        return;
    }
    $stmt = $pdo->prepare('SELECT id, stock FROM products WHERE id = :id AND is_active = TRUE');
    $stmt->execute([':id' => $productId]);
    $product = $stmt->fetch();
    if (!$product) {
        cart_remove($productId);
        return;
    }
    $_SESSION['cart'][$productId] = min($qty, (int)$product['stock']);
}

function cart_remove(int $productId): void
{
    unset($_SESSION['cart'][$productId]);
}

function cart_items(PDO $pdo): array
{
    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) {
        return [];
    }
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, name, slug, price, image_path, stock FROM products WHERE id IN ($placeholders) AND is_active = TRUE");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    $items = [];
    foreach ($products as $p) {
        $qty = min($cart[$p['id']], (int)$p['stock']);
        if ($qty < 1) {
            continue;
        }
        $items[] = [
            'id' => $p['id'],
            'name' => $p['name'],
            'slug' => $p['slug'],
            'price' => (float)$p['price'],
            'image_path' => $p['image_path'],
            'qty' => $qty,
            'line_total' => (float)$p['price'] * $qty,
        ];
    }
    return $items;
}

function cart_total(array $items): float
{
    return array_sum(array_column($items, 'line_total'));
}

function cart_count(): int
{
    return array_sum($_SESSION['cart'] ?? []);
}

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>MobilShop</title>
<link rel="stylesheet" href="/shop/assets/css/style.css">
</head>
<body>
<header class="shop-header">
    <div class="container">
        <a href="/shop/" class="shop-logo">MobilShop</a>
        <div class="shop-search">
            <form action="/shop/" method="get">
                <input type="text" name="q" placeholder="Qidirish: iPhone, Samsung..." value="<?= e($_GET['q'] ?? '') ?>">
                <button type="submit">Qidirish</button>
            </form>
        </div>
        <a href="/shop/cart.php" class="shop-cart-link">
            Savatcha
            <?php $cartCount = cart_count(); if ($cartCount > 0): ?>
                <span class="cart-badge"><?= (int)$cartCount ?></span>
            <?php endif; ?>
        </a>
    </div>
</header>
<main class="shop-main">
<div class="container">

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex">
<title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>Admin panel</title>
<link rel="stylesheet" href="/shop/assets/css/style.css">
<style>
.admin-layout{display:flex;min-height:100vh}
.admin-sidebar{width:220px;background:#0f172a;color:#cbd5e1;padding:20px 0;flex-shrink:0}
.admin-sidebar a{display:block;padding:10px 24px;color:#cbd5e1}
.admin-sidebar a:hover,.admin-sidebar a.active{background:#1e293b;color:#fff}
.admin-sidebar .brand{padding:0 24px 20px;font-weight:700;font-size:1.1rem;color:#fff}
.admin-content{flex:1;padding:30px;background:#f8fafc}
.admin-topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}
table.admin-table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden}
table.admin-table th,table.admin-table td{padding:12px;border-bottom:1px solid #e2e8f0;text-align:left;font-size:.9rem}
table.admin-table th{background:#f1f5f9}
.status-pill{padding:3px 10px;border-radius:999px;font-size:.75rem;background:#e2e8f0}
</style>
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="brand">MobilShop Admin</div>
        <a href="/shop/admin/index.php">Dashboard</a>
        <a href="/shop/admin/products.php">Mahsulotlar</a>
        <a href="/shop/admin/orders.php">Buyurtmalar</a>
        <?php if (($_SESSION['admin_role'] ?? '') === 'superadmin'): ?>
            <a href="/shop/admin/admins.php">Adminlar</a>
        <?php endif; ?>
        <a href="/shop/admin/logout.php">Chiqish</a>
    </aside>
    <div class="admin-content">

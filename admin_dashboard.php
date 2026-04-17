<?php
require 'config.php';
if (empty($_SESSION['is_admin'])) { header('Location: admin_login.php'); exit; }
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><title>لوحة المدير</title></head>
<body>
  <div class="header"><div class="logo">لوحة المدير</div><nav><a href="index.php" style="color:#fff">عرض المتجر</a> <a href="admin_logout.php" style="color:#fff;margin-left:8px">خروج</a></nav></div>
  <div class="container">
    <div class="admin-grid">
      <a class="admin-card" href="admin_add_product.php">➕ إضافة منتج جديد</a>
      <a class="admin-card" href="admin_products.php">🛍 عرض المنتجات</a>
      <a class="admin-card" href="admin_orders.php">📦 عرض الطلبات</a>
      <a class="admin-card" href="admin_manage_product.php">📦 ادارة الطلبات</a>
    </div>
  </div>
</body>
</html>
<?php
require 'config.php';
if (empty($_SESSION['is_admin'])) { header('Location: admin_login.php'); exit; }

// Fetch products
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>إدارة المنتجات</title>
<style>
.container { max-width:1200px; margin:24px auto; padding:0 16px; }
table { width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 6px 18px rgba(0,0,0,0.08); }
th, td { padding:12px 15px; text-align:center; }
th { background:#0e7490; color:#fff; font-weight:700; }
td { border-bottom:1px solid #eee; }
.btn { padding:6px 12px; border-radius:10px; border:none; font-weight:600; cursor:pointer; margin:2px; text-decoration:none; display:inline-block; }
.btn-edit { background:#fbbf24; color:#fff; }
.btn-edit:hover { background:#f59e0b; }
.btn-delete { background:#ef4444; color:#fff; }
.btn-delete:hover { background:#b91c1c; }
.admin-link {
    display:inline-block;
    background:#0e7490; 
    color:#fff; 
    padding:8px 16px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}
.admin-link:hover {
    background:#0b606e; /* تأثير عند المرور */
}

</style>
</head>
<body>
<div class="header"><div class="logo">إدارة المنتجات</div><div><a href="admin_dashboard.php" class="admin-link">الرجوع</a></div></div>
<div class="container">
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>الاسم</th>
        <th>القسم</th>
        <th>السعر</th>
        <th>الصورة</th>
        <th>تعديل</th>
        <th>حذف</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($products as $p): ?>
      <tr>
        <td><?php echo $p['id']; ?></td>
        <td><?php echo htmlspecialchars($p['name']); ?></td>
        <td><?php echo htmlspecialchars($p['category']); ?></td>
        <td>$<?php echo number_format($p['price'],2); ?></td>
        <td><img src="images/<?php echo htmlspecialchars($p['image'] ?: 'placeholder.png'); ?>" style="height:50px; border-radius:6px;"></td>
        <td><a href="admin_edit_product.php?id=<?php echo $p['id']; ?>" class="btn btn-edit">تعديل</a></td>
        <td><a href="admin_delete_product.php?id=<?php echo $p['id']; ?>" class="btn btn-delete" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">حذف</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
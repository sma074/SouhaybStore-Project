<?php
require 'config.php';
if (empty($_SESSION['is_admin'])) { header('Location: admin_login.php'); exit; }
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($rows);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><title>المنتجات</title></head>
<body>
  <div class="header"><div class="logo">المنتجات (<?php echo $count; ?>)</div><nav><a href="admin_dashboard.php" style="color:#fff">لوحة المدير</a></nav></div>
  <div class="container">
    <div class="grid">
      <?php foreach ($rows as $r): ?>
        <div class="card">
          <img src="images/<?php echo htmlspecialchars($r['image'] ?: 'placeholder.png'); ?>" alt="">
          <h3><?php echo htmlspecialchars($r['name']); ?></h3>
          <p><?php echo htmlspecialchars($r['category']); ?></p>
          <div class="price">$<?php echo number_format($r['price'],2); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>
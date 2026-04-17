<?php
require 'config.php';
if (empty($_SESSION['is_admin'])) { header('Location: admin_login.php'); exit; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    $items = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?");
    $items->execute([$id]);
    $items = $items->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><title>تفاصيل الطلب</title></head>
<body>
  <div class="header"><div class="logo">تفاصيل الطلب</div><nav><a href="admin_orders.php" style="color:#fff">العودة</a></nav></div>
  <div class="container">
    <?php if (!$order):?>
        <p>طلب غير موجود.</p>
    <?php else: ?>
      <div class="panel">
        <p>الاسم: <?php echo htmlspecialchars($order['customer_name']); ?></p>
        <p>الهاتف: <?php echo htmlspecialchars($order['phone']); ?></p>
        <p>العنوان: <?php echo htmlspecialchars($order['address']); ?> - <?php echo htmlspecialchars($order['city']); ?></p>
        <p>المجموع: $<?php echo number_format($order['total'],2); ?></p>
        <h4>المنتجات:</h4>
        <ul>
          <?php foreach ($items as $it): ?>
            <li><?php echo htmlspecialchars($it['name']) . ' x ' . $it['quantity'] . ' ($' . number_format($it['price'],2) . ')'; ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
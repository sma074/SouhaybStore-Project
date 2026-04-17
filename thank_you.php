<?php
require 'config.php';
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order = null;
if ($order_id) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><title>شكراً</title></head>
<body>
<div class="header"><div class="logo">تم استلام الطلب</div><nav><a href="index.php" style="color:#fff">العودة للمتجر</a></nav></div>
<div class="container">
  <div class="cart-panel">
    <?php if ($order): ?>
      <p>شكراً لك <?php echo htmlspecialchars($order['customer_name']); ?>. رقم طلبك: <strong>#<?php echo $order['id']; ?></strong></p>
    <?php else: ?>
      <p>طلب غير موجود.</p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
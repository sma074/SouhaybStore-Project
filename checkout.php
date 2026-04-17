<?php
require 'config.php';
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) { header('Location: cart.php'); exit; }
$ids = array_map('intval', array_keys($cart));
$in = str_repeat('?,', count($ids)-1) . '?';
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
$stmt->execute($ids);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = 0;
foreach ($rows as $r) $total += $r['price'] * $cart[$r['id']];
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><title>تعبئة الطلب</title></head>
<body>
<div class="header"><div class="logo">تعبئة الطلب</div><nav><a href="cart.php" style="color:#fff">العودة للسلة</a></nav></div>
<div class="container">
  <div class="cart-panel">
    <form method="post" action="process_order.php">
      <div class="form-row"><label>الاسم الكامل</label><input name="name" required></div>
      <div class="form-row"><label>رقم الهاتف</label><input name="Phone" required></div>
      <div class="form-row"><label>الشارع والعنوان</label><input name="address" required></div>
      <div class="form-row"><label>المدينة</label><input name="city" required></div>
      <div class="form-row"><label>المجموع</label><input value="$<?php echo number_format($total,2); ?>" disabled></div>
      <button class="btn btn-primary">تأكيد الطلب</button>
    </form>
  </div>
</div>
</body>
</html>
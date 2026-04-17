<?php
require 'config.php';
$cart = $_SESSION['cart'] ?? [];
$products = [];
$total = 0.0;
if ($cart) {
    $ids = array_map('intval', array_keys($cart));
    $in = str_repeat('?,', count($ids)-1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $pid = $r['id'];
        $qty = $cart[$pid] ?? 0;
        $r['qty'] = $qty;
        $r['subtotal'] = $qty * $r['price'];
        $total += $r['subtotal'];
        $products[] = $r;
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><title>السلة</title></head>
<body>
<div class="header"><div class="logo">سلة الشراء</div><nav><a href="index.php" style="color:#fff">العودة للمتجر</a></nav></div>
<div class="container">
  <div class="cart-panel">
    <?php if (empty($products)): ?>
      <p>السلة فارغة.</p>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>الصنف</th><th>سعر</th><th>كمية</th><th>المجموع</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td>$<?php echo number_format($p['price'],2); ?></td>
            <td><?php echo $p['qty']; ?></td>
            <td>$<?php echo number_format($p['subtotal'],2); ?></td>
            <td>
              <form method="post" action="remove_from_cart.php" style="display:inline;">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                <button class="btn btn-secondary">حذف</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>

      <div style="margin-top:12px;text-align:left;">
        <strong>المجموع الكلي: $<?php echo number_format($total,2); ?></strong>
      </div>
      <div style="margin-top:12px;text-align:left;">
        <a href="checkout.php" class="btn btn-primary">إتمام الشراء</a>
      </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
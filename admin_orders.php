<?php
require 'config.php';
if (empty($_SESSION['is_admin'])) { header('Location: admin_login.php'); exit; }
$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><title>الطلبات</title></head>
<body>
  <div class="header"><div class="logo">طلبات الزبائن</div><nav><a href="admin_dashboard.php" style="color:#fff">لوحة المدير</a></nav></div>
  <div class="container">
    <div class="panel">
      <?php if (empty($orders)):?>
        <p>لا توجد طلبات.</p>
      <?php else: ?>
      <table class="table">
        <thead><tr><th>#</th><th>الاسم</th><th>هاتف</th><th>عنوان</th><th>المجموع</th><th>تاريخ</th><th>تفاصيل</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td><?php echo $o['id']; ?></td>
            <td><?php echo htmlspecialchars($o['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($o['phone']); ?></td>
            <td><?php echo htmlspecialchars($o['address']); ?></td>
            <td>$<?php echo number_format($o['total'],2); ?></td>
            <td><?php echo $o['created_at']; ?></td>
            <td><a href="admin_order_view.php?id=<?php echo $o['id']; ?>" class="btn btn-secondary">عرض</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
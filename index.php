<?php
require 'config.php';
$stmt = $pdo->query("SELECT DISTINCT category FROM products");
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

$selected_cat = isset($_GET['category']) && $_GET['category'] !== '' ? $_GET['category'] : '';
if ($selected_cat) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY created_at DESC");
    $stmt->execute([$selected_cat]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cart = $_SESSION['cart'] ?? [];
$cart_count = 0; foreach ($cart as $q) $cart_count += $q;
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>المتجر</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="header">
    <div class="logo">متجر السلام</div>
    <nav>
      <a href="cart.php" class="cart-link">سلة (<?php echo $cart_count; ?>)</a>
      <a href="admin_login.php" style="color:#fff;margin-left:8px">لوحة المدير</a>
    </nav>
  </div>

  <div class="container">
    <div class="categories">
      <a class="cat" href="index.php">الكل</a>
      <?php foreach ($categories as $cat): ?>
        <a class="cat" href="?category=<?php echo urlencode($cat); ?>"><?php echo htmlspecialchars($cat); ?></a>
      <?php endforeach; ?>
    </div>

    <div class="grid">
      <?php foreach ($products as $p): ?>
      <div class="card">
        <a href="description.php?id=<?php echo $p['id'];?>">
          <img src="images/<?php echo htmlspecialchars($p['image'] ?: 'placeholder.png'); ?>" alt="">
        </a>
        <h3><?php echo htmlspecialchars($p['name']); ?></h3>
        <p class="price">$<?php echo number_format($p['price'],2);?></p>
        <a href="description.php?id=<?php echo $p['id'];?>"></a>
        <form method="post" action="add_to_cart.php" style="width:100%;display:flex;gap:8px;justify-content:center;">
          <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
          <input type="number" name="qty" value="1" min="1" style="width:80px;padding:8px;border-radius:8px;border:1px solid #ddd">
          <button class="btn btn-primary">أضف إلى السلة</button>
        </form>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="footer">حقوق النشر &copy; 2025 - متجرك</div>
</body>
</html>
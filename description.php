<?php
require 'config.php'; // الاتصال بقاعدة البيانات

// التحقق من وجود رقم المنتج
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('معرّف المنتج غير صالح.');
}

$id = (int) $_GET['id'];

// جلب بيانات المنتج الأساسي
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die('المنتج غير موجود.');
}

// جلب منتجات مشابهة من نفس الفئة
$cat = $product['category'];
$stmt_related = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 3");
$stmt_related->execute([$cat, $id]);
$related = $stmt_related->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo htmlspecialchars($product['name']); ?> - التفاصيل</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: "Cairo", sans-serif;
      background: #f9fafb;
      margin: 0;
      padding: 0;
    }
    .desc-container {
      max-width: 800px;
      margin: 50px auto;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      padding: 25px;
      text-align: center;
    }
    .desc-container img {
      max-width: 100%;
      border-radius: 12px;
      transition: transform 0.3s ease;
    }
    .desc-container img:hover {
      transform: scale(1.05);
    }
    .desc-container h1 {
      margin-top: 20px;
      color: #111827;
      font-size: 26px;
    }
    .desc-container .price {
      color: #e67e22;
      font-size: 22px;
      margin: 10px 0;
      font-weight: bold;
    }
    .desc-container p {
      line-height: 1.6;
      color: #555;
      margin-bottom: 20px;
    }
    .desc-container form {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
    }
    .desc-container input[type="number"] {
      width: 80px;
      padding: 8px;
      border-radius: 8px;
      border: 1px solid #ddd;
      text-align: center;
    }
    .desc-container button {
      background: #facc15;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
    }
    .desc-container button:hover {
      background: #f59e0b;
    }
    .back-link {
      display: inline-block;
      margin-top: 25px;
      color: #2563eb;
      text-decoration: none;
    }
    /* منتجات مشابهة */
    .related {
      max-width: 1000px;
      margin: 40px auto;
      text-align: center;
    }
    .related h2 {
      font-size: 24px;
      color: #111827;
      margin-bottom: 20px;
    }
    .related-grid {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
    }
    .related-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      width: 250px;
      padding: 15px;
      transition: transform 0.3s ease;
    }
    .related-card:hover {
      transform: translateY(-5px);
    }
    .related-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 10px;
    }
    .related-card h3 {
      margin: 10px 0 5px;
      color: #111827;
    }
    .related-card p {
      color: #e67e22;
      font-weight: bold;
      margin-bottom: 10px;
    }
    .related-card a {
      display: inline-block;
      background: #facc15;
      color: #000;
      padding: 8px 15px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }
    .related-card a:hover {
      background: #f59e0b;
    }
  </style>
</head>
<body>

  <div class="desc-container">
    <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="">
    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
    <div class="price">$<?php echo number_format($product['price'], 2); ?></div>
    <p><?php echo htmlspecialchars($product['description']); ?></p>

    <form action="add_to_cart.php" method="post">
      <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
      <input type="number" name="qty" value="1" min="1">
      <button type="submit">🛒 أضف إلى السلة</button>
    </form>

    <a href="index.php" class="back-link">⬅ الرجوع إلى المتجر</a>
  </div>

  <?php if ($related): ?>
  <div class="related">
    <h2>منتجات مشابهة</h2>
    <div class="related-grid">
      <?php foreach ($related as $item): ?>
      <div class="related-card">
        <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="">
        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
        <p>$<?php echo number_format($item['price'], 2); ?></p>
        <a href="description.php?id=<?php echo $item['id']; ?>">عرض التفاصيل</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</body>
</html>
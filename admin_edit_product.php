<?php
require 'config.php';
if (empty($_SESSION['is_admin'])) { header('Location: admin_login.php'); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: admin_manage_product.php'); exit; }

// Fetch product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) { header('Location: admin_manage_product.php'); exit; }

// Process update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $desc = trim($_POST['description']);
    $price = (float)$_POST['price'];
    
    // Handle image upload
    $img_name = $product['image'];
    if (!empty($_FILES['image']['name'])) {
        $target = __DIR__ . '/images/';
        if (!is_dir($target)) mkdir($target, 0755, true);
        $img_name = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target . $img_name);
    }
    
    $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, description=?, price=?, image=? WHERE id=?");
    $stmt->execute([$name, $category, $desc, $price, $img_name, $id]);
    
    header('Location: admin_manage_product.php');
    exit;
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>تعديل المنتج</title>
<style>
.container { max-width:600px; margin:24px auto; padding:0 16px; }
.cart-panel { background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.1); }
.form-row { margin-bottom:12px; }
label { display:block; margin-bottom:6px; font-weight:600; }
input, textarea { width:100%; padding:8px; border:1px solid #ddd; border-radius:6px; }
button { padding:10px 16px; border:none; border-radius:10px; background:#0ea5a4; color:#fff; font-weight:700; cursor:pointer; transition:0.3s; }
button:hover { background:#0b7285; }
.admin-link { display:inline-block; background:#0e7490; color:#fff; padding:8px 16px; border-radius:10px; text-decoration:none; font-weight:600; margin-bottom:16px; }
.admin-link:hover { background:#0b606e; }
img { max-width:100px; margin-top:6px; border-radius:8px; }
</style>
</head>
<body>
<div class="header">
    <div class="logo">تعديل المنتج</div>
    <div><a href="admin_manage_product.php" class="admin-link">العودة لإدارة المنتجات</a></div>
</div>
<div class="container">
  <div class="cart-panel">
    <form method="post" enctype="multipart/form-data">
      <div class="form-row"><label>اسم المنتج</label><input name="name" required value="<?php echo htmlspecialchars($product['name']); ?>"></div>
      <div class="form-row"><label>القسم</label><input name="category" required value="<?php echo htmlspecialchars($product['category']); ?>"></div>
      <div class="form-row"><label>الوصف</label><textarea name="description"><?php echo htmlspecialchars($product['description']); ?></textarea></div>
      <div class="form-row"><label>السعر</label><input name="price" required type="number" step="0.01" value="<?php echo $product['price']; ?>"></div>
      <div class="form-row"><label>صورة المنتج الحالية</label>
        <img src="images/<?php echo htmlspecialchars($product['image'] ?: 'placeholder.png'); ?>" alt="">
      </div>
      <div class="form-row"><label>رفع صورة جديدة (اختياري)</label><input type="file" name="image" accept="image/*"></div>
      <button>حفظ التعديلات</button>
    </form>
  </div>
</div>
</body>
</html>
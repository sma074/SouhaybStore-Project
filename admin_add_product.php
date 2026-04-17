<?php
require 'config.php';
if (empty($_SESSION['is_admin'])) { header('Location: admin_login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $desc = trim($_POST['description']);
    $price = (float)$_POST['price'];
    // handle simple image upload
    $img_name = '';
    if (!empty($_FILES['image']['name'])) {
        $target = __DIR__ . '/images/';
        if (!is_dir($target)) mkdir($target, 0755, true);
        $img_name = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target . $img_name);
    }
    $stmt = $pdo->prepare("INSERT INTO products (name,category,description,price,image) VALUES (?,?,?,?,?)");
    $stmt->execute([$name,$category,$desc,$price,$img_name]);
    header('Location: admin_products.php'); exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة منتج جديد</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"><div class="logo">إضافة منتج جديد</div></div>

<div class="container">
  <div class="cart-panel">
    <?php if (!empty($msg)) echo "<p style='color:green;font-weight:bold'>$msg</p>"; ?>
    <form method="post" enctype="multipart/form-data">
      <div class="form-row">
        <label>اسم المنتج:</label>
        <input type="text" name="name" required>
      </div>
      <div class="form-row">
        <label>الوصف:</label>
        <textarea name="description" rows="3" required></textarea>
      </div>
      <div class="form-row">
        <label>القسم</label>
        <textarea name="category"  required></textarea>
      </div>
      <div class="form-row">
        <label>السعر ($):</label>
        <input type="number" step="0.01" name="price" required>
      </div>
      <div class="form-row">
        <label>صورة المنتج:</label>
        <input type="file" name="image" accept="image/*" required>
      </div>
      <button class="btn btn-primary" style="width:100%">إضافة المنتج</button>
    </form>
  </div>
</div>
</body>
</html>
<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw = $_POST['password'] ?? '';
    if ($pw === $admin_password_plain) {
        $_SESSION['is_admin'] = true;
        header('Location: admin_dashboard.php'); exit;
    } else {
        $error = 'كلمة مرور خاطئة';
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><title>دخول المدير</title></head>
<body>
  <div class="header"><div class="logo">تسجيل دخول المدير</div></div>
  <div class="login-container">
    <div class="login-box">
      <h2>دخول المدير</h2>
      <?php if (!empty($error)) echo '<p style="color:red;margin-bottom:10px;">'.htmlspecialchars($error).'</p>'; ?>
      <form method="post">
        <div class="form-row">
          <label>كلمة المرور</label>
          <input type="password" name="password" required placeholder="">
        </div>
        <button class="btn btn-primary" style="width:100%;">دخول</button>
      </form>
    </div>
  </div>
</body>
</html>
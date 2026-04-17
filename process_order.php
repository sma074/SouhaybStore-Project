<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) { header('Location: index.php'); exit; }
$name = trim($_POST['name']);
$phone = trim($_POST['phone']);
$address = trim($_POST['address']);
$city = trim($_POST['city']);

// calculate total
$ids = array_map('intval', array_keys($cart));
$in = str_repeat('?,', count($ids)-1) . '?';
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
$stmt->execute($ids);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = 0;
foreach ($rows as $r) $total += $r['price'] * $cart[$r['id']];

// insert order
$stmt = $pdo->prepare("INSERT INTO orders (session_id, customer_name, phone, address, city, total) VALUES (?,?,?,?,?,?)");
$stmt->execute([session_id(), $name, $phone, $address, $city, $total]);
$order_id = $pdo->lastInsertId();

// insert items
$stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
foreach ($rows as $r) {
    $pid = $r['id'];
    $qty = $cart[$pid];
    $stmt_item->execute([$order_id, $pid, $qty, $r['price']]);
}

// clear cart
unset($_SESSION['cart']);

// redirect thank you
header('Location: thank_you.php?order_id=' . $order_id);
exit;
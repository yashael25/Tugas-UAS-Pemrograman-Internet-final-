<?php
include "../config/database.php";
session_start();

$orderCode = "ORD-" . date("YmdHis");
$total = $_POST['total'];
$items = json_decode($_POST['items'], true);
$payment_method = $_POST['payment_method'] ?? 'cash';

// simpan order
$conn->query("
    INSERT INTO orders (order_code, total)
    VALUES ('$orderCode', '$total')
");

$orderId = $conn->insert_id;

// simpan item
foreach ($items as $item) {
    $menuId = $item['menu_id'];
    $qty = $item['qty'];
    $price = $item['price'];
    $subtotal = $qty * $price;

    $conn->query("
        INSERT INTO order_items (order_id, menu_id, qty, price, subtotal)
        VALUES ('$orderId','$menuId','$qty','$price','$subtotal')
    ");
}


$_SESSION['last_order_id'] = $orderId;


echo "success";

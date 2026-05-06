<?php
session_start();
include "../core/conn.php";

$user_id = $_SESSION['user']['id'];

$cart = $conn->query("SELECT product_id, quantity FROM cart WHERE user_id = $user_id");

if ($cart->num_rows == 0) {
    $_SESSION['error'] = "Cart is empty!";
    header("Location: ../front_end/index.php");
    exit;
}

while ($item = $cart->fetch_assoc()) {

    $product_id = $item['product_id'];
    $quantity   = $item['quantity'];

    $product = $conn->query("SELECT stock FROM products WHERE id = $product_id")->fetch_assoc();

    if ($product['stock'] < $quantity) {
        $_SESSION['error'] = "Product is out of stock!";
        header("Location: ../front_end/index.php");
        exit;
    }

    $conn->query("
        UPDATE products 
        SET stock = stock - $quantity 
        WHERE id = $product_id
    ");
}

$conn->query("DELETE FROM cart WHERE user_id = $user_id");

$_SESSION['success'] = "Order placed successfully ";
$_SESSION['open_cart'] = true; 

header("Location: ../front_end/index.php");
exit;
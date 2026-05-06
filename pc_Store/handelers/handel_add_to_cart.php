<?php
session_start();
include "../core/conn.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/register.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $user_id = $_SESSION['user']['id'];
    $product_id = intval($_POST['product_id']);

    $stock_query = "SELECT stock FROM products WHERE id = $product_id";
    $stock_result = $conn->query($stock_query);
    $product_data = $stock_result->fetch_assoc();
    $available_stock = $product_data['stock'];

    $cart_check_query = "SELECT quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $cart_check_result = $conn->query($cart_check_query);
    $cart_data = $cart_check_result->fetch_assoc();
    $current_in_cart = ($cart_data) ? $cart_data['quantity'] : 0;

    if ($current_in_cart < $available_stock) {
        $query = "INSERT INTO cart (user_id, product_id, quantity) 
                  VALUES (?, ?, 1) 
                  ON DUPLICATE KEY UPDATE quantity = quantity + 1";
                  
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $user_id, $product_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Product added successfully";
            header("Location: ../front_end/index.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "No more stock available";
        header("Location: ". $_SERVER['HTTP_REFERER']); 
        exit;
    }
}
<?php
session_start();
include "../core/conn.php";

if (!isset($_SESSION['user'])) { 
    header("Location: ../auth/login.php"); 
    exit; 
}

$user_id = $_SESSION['user']['id'];

if (isset($_GET['action']) && isset($_GET['id'])) {
    $cart_id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == 'delete') {
        $sql = "DELETE FROM cart WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $cart_id, $user_id);
        $stmt->execute();
        $_SESSION['open_cart'] = true; 
    } 
    
    elseif ($action == 'increase') {
        $check_sql = "SELECT p.stock, c.quantity 
                      FROM products p, cart c 
                      WHERE p.id = c.product_id 
                      AND c.id = ? AND c.user_id = ?";
        
        $stmt_check = $conn->prepare($check_sql);
        $stmt_check->bind_param("ii", $cart_id, $user_id);
        $stmt_check->execute();
        $res = $stmt_check->get_result()->fetch_assoc();

        if ($res && $res['quantity'] < $res['stock']) {
            $sql = "UPDATE cart SET quantity = quantity + 1 WHERE id = ? AND user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $cart_id, $user_id);
            $stmt->execute();
        } else {
            $_SESSION['error'] = "No more stock available ";
        }
        $_SESSION['open_cart'] = true; 
    } 
    
    elseif ($action == 'decrease') {
        $sql = "UPDATE cart SET quantity = quantity - 1 WHERE id = ? AND user_id = ? AND quantity > 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $cart_id, $user_id);
        $stmt->execute();
        $_SESSION['open_cart'] = true; 
        
    }
}

header("Location: ". $_SERVER['HTTP_REFERER']);
exit;
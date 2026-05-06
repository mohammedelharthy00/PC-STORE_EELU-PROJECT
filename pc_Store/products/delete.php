<?php
include "../auth/auth_admin.php";
include "../core/conn.php";
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result(); 
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $imageName = $product['image'];
        $imagePath = "../uploads/" . $imageName;

        $deleteStmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $deleteStmt->bind_param("i", $id);
        
        if ($deleteStmt->execute()) {
            if (file_exists($imagePath) && $imageName != 'default.png') {
                unlink($imagePath);
            }
            $_SESSION['success'] = "Product and its image deleted successfully!";
        } else {
            $_SESSION['error'] = ["Failed to delete product from database."];
        }
    } else {
        $_SESSION['error'] = ["Product not found."];
    }
} else {
    $_SESSION['error'] = ["Invalid product ID."];
}
header("Location: view.php");
exit();
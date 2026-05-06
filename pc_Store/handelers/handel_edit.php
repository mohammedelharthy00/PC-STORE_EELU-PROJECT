<?php
session_start();
include "../core/conn.php";
include "../core/Validation.php";
include "../core/helpers.php";
include "../core/sessions.php";

if (postMethod()) {
    $errors = [];
    $id = $_POST['id'];
    $productName = trim($_POST['productName']);
    $productPrice = trim($_POST['productPrice']);
    $productDesc = trim($_POST['productDesc']);
    $productImage = $_FILES['productImage'];
    $stock = trim($_POST['stock']);
    $category_id =!empty($_POST['category_id']) ? $_POST['category_id'] : null;

    if (required($productName)) {
        $errors[] = "product name is required";
    } elseif (minInput($productName, 4)) {
        $errors[] = "product name must be at least 4 characters";
    } elseif (maxInput($productName, 40)) {
        $errors[] = "product name must be less than 40 characters";
    }

    if (required($productPrice)) {
        $errors[] = "product price is required";
    } elseif (!isNumber($productPrice)) {
        $errors[] = "enter valid Price";
    }
    // 
    if (!isNumber($stock)) {
        $errors[] = "Not valid number";
    }

    if (empty($category_id)) {
        $errors[] = "Category is required";
    }

    if (required($productDesc)) {
        $errors[] = "The description is required";
    } elseif (minInput($productDesc, 10)) {
        $errors[] = "The description must be at least 10 characters";
    } elseif (maxInput($productDesc, 250)) {
        $errors[] = "The descreption must be less than 250 characters";
    }

    if (!empty($productImage['name'])) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = pathinfo($productImage['name'], PATHINFO_EXTENSION);
        if (!in_array(strtolower($ext), $allowedExtensions)) {
            $errors[] = "Image extension is not allowed";
        }
        if ($productImage['size'] > 2 * 1024 * 1024) {
            $errors[] = "The image size must be less than 2 MB";
        }
    }

    if (!empty($errors)) {
        $_SESSION['error'] = $errors;
        header("Location: ../products/edit.php?id=" . $id);
        exit;
    }
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $oldData = $stmt->get_result()->fetch_assoc();
    $imageName = $oldData['image'];

    if (!empty($productImage['name'])) {
        $newImageName = time() . "_" . $productImage['name'];
        $uploadPath = "../uploads/" . $newImageName;

        if (move_uploaded_file($productImage['tmp_name'], $uploadPath)) {
            $oldFilePath = "../uploads/" . $imageName;
            if (file_exists($oldFilePath) && $imageName != 'default.png') {
                unlink($oldFilePath);
            }
            $imageName = $newImageName;
        }
    }

    $sql = "UPDATE products SET name = ?, description = ?, price = ?, image = ? , stock = ? ,category_id = ? WHERE id = ?  ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsiii", $productName, $productDesc, $productPrice, $imageName, $stock ,$category_id ,$id );

    if ($stmt->execute()) {
        $_SESSION['success'] = "Product updated successfully";
        header("Location: ../products/view.php");
    } else {
        echo "Error: " . $conn->error;
    }
    exit;
}

<?php
session_start();
include "../core/conn.php";
include "../core/Validation.php";
include "../core/helpers.php";
include "../core/sessions.php";
if (postMethod()) {
    $errors = [];
    $productName = trim($_POST['productName']);
    $productPrice = trim($_POST['productPrice']);
    $productDesc = trim($_POST['productDesc']);
    $productImage = $_FILES['productImage'];
    $stock = trim($_POST['stock']);
    $category_id =!empty($_POST['category_id']) ? $_POST['category_id'] : null;
    //product name validation
    if (required($productName)) {
        $errors[] = "product name is required ";
    } elseif (minInput($productName, 4)) {
        $errors[] = "product name must be at least 4 characters";
    } elseif (maxInput($productName, 40)) {
        $errors[] = "product name must be less than 40 characters";
    }
    // product price validation
    if (required($productPrice)) {
        $errors[] = "product price is required";
    } elseif (!isNumber($productPrice)) {
        $errors[] = "enter valid Price ";
    }
    // product stock validation
    if (required($stock)) {
        $errors[] = "product stock is required";
    } elseif (!isNumber($stock)) {
        $errors[] = "Not valid number";
    }
    // category validation
    if (empty($category_id)) {
        $errors[] = "Category is required";
    }
    //product descreption validation 
    if (required($productDesc)) {
        $errors[] = "The descreption is required ";
    } elseif (minInput($productDesc, 10)) {
        $errors[] = "The descreption must be at least 10 characters";
    } elseif (maxInput($productDesc, 250)) {
        $errors[] = "The descreption must be less than 250 characters";
    }
    //image validation 
    if (empty($productImage['name'])) {
        $errors[] = "The Image is required ";
    } else {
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
        sessionStor("error", $errors);
        header("Location: ../products/add.php");
        exit;
    } else {
        $imageName = time() . "_" . $productImage['name'];
        $imageTmp = $productImage['tmp_name'];
        $uploadPath = "../uploads/" . $imageName;
        move_uploaded_file($imageTmp, $uploadPath);
    }
    //add to database
    $stmt = $conn->prepare("INSERT INTO products (name ,description,price,image,stock,category_id) VALUES(?,?,?,?,?,?)");
    $stmt->bind_param("ssdsii", $productName, $productDesc, $productPrice, $imageName, $stock ,$category_id);
    $stmt->execute();
    $_SESSION['success'] = "Product added successfully";
    header("Location: ../products/view.php");
    exit;
}

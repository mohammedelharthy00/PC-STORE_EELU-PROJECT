<?php
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("conection failed " . mysqli_connect_error());
}
$sql = 'CREATE DATABASE IF NOT EXISTS pc_store';
mysqli_query($conn, $sql);
mysqli_select_db($conn, "pc_store");
$sql = 'CREATE TABLE IF NOT EXISTS users (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR (100),
    email VARCHAR (120) UNIQUE,
    password VARCHAR(255)
)';
mysqli_query($conn, $sql);
$sql = 'CREATE TABLE IF NOT EXISTS categories(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    name VARCHAR (100)
)';
mysqli_query($conn, $sql);
$sql = 'CREATE TABLE IF NOT EXISTS products(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR (100),
    description TEXT,
    price DECIMAL(10,2),
    stock INT DEFAULT 0,
    image VARCHAR (255),
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(id)
    ON DELETE SET NULL  
 )';
mysqli_query($conn, $sql);
$sql = "CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1,     
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE(user_id, product_id)
)";
mysqli_query($conn, $sql);
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_price DECIMAL(10,2),
    status ENUM('pending','processing','shipped','completed','canceled') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
mysqli_query($conn, $sql);
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";
mysqli_query($conn, $sql);
$sql = "ALTER TABLE users ADD role VARCHAR(50) DEFAULT 'user'";
mysqli_query($conn, $sql);

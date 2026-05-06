<?php
include "../auth/auth_admin.php";
include "../core/conn.php";
$query = "SELECT id, name, description, price, image FROM products";
$result = $conn->query($query);
$products = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Products</title>
    <style>
        * {
            --primary-color: #4a90e2;
            --bg-color: #f4f7f6;
            --text-color: #333;
            --price-color: #27ae60;
            --danger-color: #e74c3c;
        }

        .btn-logout {
            background-color: #fceaea;
            color: var(--danger-color, #e74c3c);
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            border: 1px solid #f5c6cb;
            transition: 0.3s;
        }


        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            padding: 40px 20px;
            color: var(--text-color);
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
        }

        .header h2 {
            margin: 0;
            color: var(--primary-color);
        }

        .btn-add {
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .btn-add:hover {
            background-color: #357abd;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-fit: contain;
            background-color: #f0f0f0;
        }

        .product-info {
            padding: 20px;
            flex-grow: 1;
        }

        .product-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin: 0 0 10px 0;
        }

        .product-desc {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
            height: 45px;
            overflow: hidden;
        }

        .product-price {
            color: var(--price-color);
            font-size: 1.3rem;
            font-weight: bold;
        }

        .product-footer {
            background: #fafafa;
            padding: 15px 20px;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
        }

        .action-btn {
            flex: 1;
            text-align: center;
            font-size: 0.9rem;
            text-decoration: none;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ddd;
            transition: all 0.2s;
            font-weight: 500;
        }

        .edit-btn {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .edit-btn:hover {
            background: var(--primary-color);
            color: white;
        }

        .delete-btn {
            color: var(--danger-color);
            border-color: var(--danger-color);
        }

        .delete-btn:hover {
            background: var(--danger-color);
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>Product List</h2>
            <a href="add.php" class="btn-add">+ Add New Product</a>
            <a href="../auth/logout.php" class="btn-logout">Logout ⏻</a>
        </div>
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 8px;">
                <?= $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <div class="products-grid">

            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" class="product-img">

                        <div class="product-info">
                            <h3 class="product-title"><?= htmlspecialchars($product['name']) ?></h3>
                            <p class="product-desc"><?= htmlspecialchars($product['description']) ?></p>
                            <div class="product-price">EGY <?= number_format($product['price']) ?></div>
                        </div>
                        <div class="product-footer">
                            <a href="edit.php?id=<?= $product['id'] ?>" class="action-btn edit-btn">Edit</a>
                            <a href="delete.php?id=<?= $product['id'] ?>" class="action-btn delete-btn">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No products found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
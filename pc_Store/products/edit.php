    <?php
    include "../auth/auth_admin.php";
    include "../core/conn.php";
    $id = $_GET['id'] ?? null;
    if (!$id) {
        header("Location: view.php");
        exit;
    }
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    if (!$product) {
        die("Product not found!");
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Product | PC Store</title>
        <style>
            *{
                --primary: #4a90e2;
                --secondary: #34495e;
                --bg: #f8f9fa;
                --white: #ffffff;
                --border: #e1e8ed;
            }

            body {
                font-family: 'Segoe UI', Roboto, sans-serif;
                background-color: var(--bg);
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                margin: 0;
            }

            .edit-card {
                background: var(--white);
                width: 100%;
                max-width: 500px;
                padding: 40px;
                border-radius: 16px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            }

            h2 {
                margin-top: 0;
                color: var(--secondary);
                font-size: 24px;
                text-align: center;
                margin-bottom: 30px;
            }

            .form-group {
                margin-bottom: 20px;
            }

            label {
                display: block;
                margin-bottom: 8px;
                font-weight: 600;
                color: #555;
                font-size: 14px;
            }

            input[type="text"],
            input[type="number"],
            textarea {
                width: 100%;
                padding: 12px 15px;
                border: 1px solid var(--border);
                border-radius: 8px;
                box-sizing: border-box;
                font-size: 16px;
                transition: border-color 0.3s;
            }

            input:focus,
            textarea:focus {
                outline: none;
                border-color: var(--primary);
            }

            textarea {
                height: 100px;
                resize: none;
            }

            .image-preview-container {
                display: flex;
                align-items: center;
                gap: 15px;
                background: #f9f9f9;
                padding: 10px;
                border-radius: 10px;
                border: 1px dashed #ccc;
            }

            .current-img {
                width: 70px;
                height: 70px;
                border-radius: 8px;
                object-fit: cover;
            }

            .btn-update {
                width: 100%;
                background-color: var(--primary);
                color: white;
                border: none;
                padding: 14px;
                border-radius: 8px;
                font-size: 16px;
                font-weight: bold;
                cursor: pointer;
                transition: transform 0.2s, background 0.3s;
                margin-top: 10px;
            }

            .btn-update:hover {
                background-color: #357abd;
                transform: translateY(-2px);
            }

            .back-link {
                display: block;
                text-align: center;
                margin-top: 20px;
                color: #888;
                text-decoration: none;
                font-size: 14px;
            }

            .form-group select {
                width: 100%;
                padding: 12px;
                border: 1px solid #ddd;
                border-radius: 8px;
                font-size: 1rem;
                background-color: #fff;
                color: #333;
                cursor: pointer;
                transition: all 0.3s ease;
                appearance: none;
            }

            .form-group select:focus {
                outline: none;
                border-color: var(--primary-color);
                box-shadow: 0 0 5px rgba(74, 144, 226, 0.3);
            }

            .select-wrapper {
                position: relative;
            }

            .select-wrapper::after {
                content: "▼";
                position: absolute;
                right: 15px;
                top: 50%;
                transform: translateY(-50%);
                pointer-events: none;
                color: #888;
                font-size: 12px;
            }
        </style>
    </head>

    <body>
        <div class="edit-card">
            <h2>Update Product Info</h2>
            <?php
            if (isset($_SESSION['error']) && is_array($_SESSION['error'])): ?>
                <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 20px;">
                    <ul style="margin: 0;">
                        <?php foreach ($_SESSION['error'] as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php
                unset($_SESSION['error']);
            endif; ?>
            <form action="../handelers/handel_edit.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $product['id'] ?>">

                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="productName" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" step="0.01" name="productPrice" value="<?= $product['price'] ?>" required>
                </div>

                <div class="form-group">
                    <label>In stock</label>
                    <input type="number"  name="stock" value="<?= $product['stock'] ?>" required>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <div class="select-wrapper">
                        <select name="category_id" id="category_id" required>
                            <option value="">-- Choose Category --</option>
                            <option value="1">Mouse</option>
                            <option value="2">Keyboard</option>
                            <option value="3">laptop</option>
                            <option value="4">monitor</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="productDesc" required><?= htmlspecialchars($product['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Product Image</label>
                    <div class="image-preview-container">
                        <img src="../uploads/<?= $product['image'] ?>" class="current-img" alt="current">
                        <div>
                            <span style="font-size: 12px; color: #777;">Current file: <?= $product['image'] ?></span>
                            <input type="file" name="productImage" style="font-size: 12px; margin-top: 5px;">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-update">Save Changes</button>
                <a href="view.php" class="back-link">← Cancel and go back</a>
            </form>
        </div>
    </body>

    </html>
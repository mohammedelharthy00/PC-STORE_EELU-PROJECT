<?php
include "../auth/auth_admin.php";
$errors = $_SESSION['error'] ?? [];
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <link rel="icon" type="image/png" href="img/logo.png" style="border-radius: 50%;">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New product</title>
    <style>
        *{
            --primary-color: #4a90e2;
            --bg-color: #f4f7f6;
            --text-color: #333;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #555;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1rem;
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.3);
        }

        .btn-submit {
            width: 100%;
            background-color: var(--primary-color);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #357abd;
        }

        .image-preview {
            width: 100%;
            height: 150px;
            border: 2px dashed #ddd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #aaa;
            margin-top: 0.5rem;
            overflow: hidden;
        }

        .image-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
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
    <div class="container">
        <h2>Add new item </h2>

        <form action="../handelers/handel_add_products.php" method="post" id="productForm" enctype="multipart/form-data">
            <?php if (!empty($errors) && is_array($errors)): ?>
                <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 20px;">
                    <ul style="margin: 0;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <div class="form-group">
                <label for="productName">product Name</label>
                <input type="text" name="productName" id="productName" placeholder="Enter product Name " required>
            </div>

            <div class="form-group">
                <label for="productPrice">product Price</label>
                <input type="number" name="productPrice" id="productPrice" placeholder="0.00" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="stock">product stock</label>
                <input type="number" name="stock" id="stock" placeholder="0" step="0.01" required>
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
                <label for="productDesc">product Descreption</label>
                <textarea name="productDesc" id="productDesc" placeholder=" Enter product Descreption"></textarea>
            </div>

            <div class="form-group">
                <label for="productImage">product Image</label>
                <input type="file" name="productImage" id="productImage" accept="image/*" onchange="previewImage(event)">
                <div class="image-preview" id="imagePreview">
                    <span> The image her</span>
                </div>
            </div>

            <button type="submit" class="btn-submit">submit</button>
            <a href="view.php" class="back-link">← Cancel and go back</a>
        </form>
    </div>
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('imagePreview');
                output.innerHTML = '<img src="' + reader.result + '" />';
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>

</html>
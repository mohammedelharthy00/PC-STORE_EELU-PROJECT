<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/register.php");
    exit;
}
$user = $_SESSION['user'];
include "../core/conn.php";

$user_id = $user['id'];

$query_cart = "SELECT id as cart_id, product_id, quantity FROM cart WHERE user_id = " . intval($user_id);
$result_cart = $conn->query($query_cart);
$total_price = 0;

$cart_count_query = "SELECT SUM(quantity) as total_items FROM cart WHERE user_id = $user_id";
$cart_count_result = $conn->query($cart_count_query);
$cart_data = $cart_count_result->fetch_assoc();
$total_items_in_cart = $cart_data['total_items'] ?? 0;
$query = "SELECT id, name, description, price, image, stock FROM products WHERE category_id = 3";
$result = $conn->query($query);
$products = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>pc-store</title>
    <link rel="icon" type="image/png" href="img/logo.png" style="border-radius: 50%;">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="CSS/style.css">

</head>

<body>
    <header>
        <div class="top-header">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-6 d-none d-sm-none p-0 d-md-none d-lg-block">
                        <ul class="list-unstyled m-0 d-flex p-0 top-header-menu">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="about.html">About Us</a></li>
                            <li><a href="contact.html">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="middle-header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-8 col-sm-8 col-md-8 col-lg-3 order-1 order-lg-1 d-flex justify-content-start">
                        <a href="index.php">
                            <img style="border-radius: 50%;" src="img/logo.png" alt="logo" width="50" height="auto"
                                sizes="(max-width: 360px) 50vw, 180px ">
                        </a>
                    </div>
                    <div class="col-lg-6 order-lg-2 mt-3 mt-lg-0 d-none d-lg-block ">
                        <div class="input-group search-container ">
                            <input type="text" class="form-control header-search" placeholder="Search">
                            <span class="input-group-text text-white bg-primary border-primary">
                                <i class="bi bi-search"></i>
                            </span>
                        </div>
                    </div>
                    <div class="col-3 col-sm-3 col-md-3 col-lg-3 order-2 order-lg-3 d-flex justify-content-end">
                        <div>
                            <div class="list-inline  d-flex mt-2">
                                <div class="list-inline-item d-none d-lg-block">
                                    <!-- profile -->
                                    <a href="javascript:void(0)" class="text-muted" onclick="toggleProfile()">
                                        <i class="bi bi-person-fill" style="font-size: 1.5rem; color: aliceblue;"></i>
                                    </a>
                                    <div id="overlay" onclick="toggleProfile()"></div>

                                    <div id="profileSidePanel" class="side-panel">
                                        <div class="panel-header">
                                            <h2>Profile</h2>
                                            <span class="close-btn" onclick="toggleProfile()">&times;</span>
                                        </div>

                                        <div class="panel-content">
                                            <p>welcome: <?= htmlspecialchars($user['name']) ?></p>
                                            <ul>
                                                <li>My Email: <?= htmlspecialchars($user['email']) ?></li>
                                                <li><a href="../auth/logout.php" class="btn-logout">Logout ⏻</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <style>
                                        .btn-logout {
                                            padding-top: 15px;
                                            background-color: #fceaea;
                                            color: var(--danger-color, #e74c3c);
                                            text-decoration: none;

                                            border-radius: 6px;
                                            font-size: 14px;
                                            font-weight: bold;
                                            border: 1px solid #f5c6cb;
                                            transition: 0.3s;
                                        }

                                        .side-panel {
                                            height: 100%;
                                            width: 0;                                          
                                            position: fixed;
                                            z-index: 1000;
                                            top: 0;
                                            right: 0;
                                            background-color: #1f232b;                                            
                                            color: white;
                                            overflow-x: hidden;
                                            transition: 0.4s;
                                            
                                            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.5);
                                        }

                                        .panel-header {
                                            padding: 20px;
                                            display: flex;
                                            justify-content: space-between;
                                            align-items: center;
                                            border-bottom: 1px solid #333;
                                        }

                                        .close-btn {
                                            font-size: 30px;
                                            cursor: pointer;
                                        }

                                        #overlay {
                                            display: none;
                                            position: fixed;
                                            top: 0;
                                            left: 0;
                                            width: 100%;
                                            height: 100%;
                                            background: rgba(0, 0, 0, 0.6);
                                            z-index: 999;
                                        }

                                        .out-of-stock-btn {
                                            background: #bdc3c7 !important;
                                            cursor: not-allowed;
                                            color: #7f8c8d;
                                        }

                                        .btn-add-cart {
                                            display: block;
                                            background: var(--primary);
                                            color: white;
                                            text-decoration: none;
                                            padding: 10px;
                                            border-radius: 8px;
                                            font-weight: bold;
                                            transition: 0.3s;
                                            margin-bottom: 5px;
                                            text-align: center;
                                            border: none;
                                            width: 100%;
                                            cursor: pointer;
                                            font-size: 14px;
                                        }
                                    </style>
                                    <script>
                                        function toggleProfile() {
                                            const panel = document.getElementById("profileSidePanel");
                                            const overlay = document.getElementById("overlay");

                                            if (panel.style.width === "350px") {
                                                panel.style.width = "0";
                                                overlay.style.display = "none";
                                            } else {
                                                panel.style.width = "350px"; 
                                                overlay.style.display = "block";
                                            }
                                        }
                                    </script>
                                </div>
                                
                                <div class="list-inline-item d-block d-lg-none">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#searchModal">
                                        <svg aria-hidden="true" fill="none" focusable="false" width="24" height="24"
                                            class="icon-search" viewBox="0 0 24 24">
                                            <path d="M10.364 3a7.364 7.364 0 1 0 0 14.727 7.364 7.364 0 0 0 0-14.727Z"
                                                stroke="#000" stroke-width="1.5" stroke-miterlimit="10"></path>
                                            <path d="M15.857 15.858 21 21.001" stroke="#000" stroke-width="1.5"
                                                stroke-miterlimit="10" stroke-linecap="round"></path>
                                        </svg>
                                    </a>
                                    <div class="search-container">
                                        <div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-xl">
                                                <div class="modal-content rounded-0">
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="input-group">
                                                                    <input type="text"
                                                                        class="form-control header-search"
                                                                        placeholder="Search">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-inline-item me-3 me-lg-0">
                                    <a class="text-muted position-relative" href="#" data-bs-toggle="offcanvas"
                                        data-bs-target="#cartOffcanvas" aria-controls="cartOffcanvas">
                                        <i class="bi bi-basket-fill" style="font-size: 1.5rem; color: aliceblue;"></i>
                                        <span id="cart-count-badge"
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                            style="font-size: 0.6rem;">
                                            <?= $total_items_in_cart ?>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Navs -->
        <div class="header-bottom d-flex justify-content-center">
            <nav class="navbar navbar-expand-lg navbar-light navbar-default py-0 px-0"
                aria-label="Offcanvas navbar large">
                <div class="container">
                    <div class="offcanvas offcanvas-start" tabindex="-1" id="navbar-default"
                        aria-labelledby="navbar-defaultLabel">
                        <div class="offcanvas-body">
                            <div class="row w-100 mx-0 p-0">
                                <div class="col-12 px-0 overflow-x-auto">
                                    <ul class="navbar-nav align-items-start align-items-lg-center py-0 ">
                                        <li class="nav-item me-0 me-lg-2"><a class="nav-link" href="index.php"
                                                style="color: aliceblue;">Home</a>
                                        </li>
                                        <li class="nav-item me-0 me-lg-2"><a class="nav-link text-nowrap"
                                                href="Mouse.php" style="color: aliceblue;">Mouse</a></li>
                                        <li class="nav-item me-0 me-lg-2"><a class="nav-link text-nowrap"
                                                href="Keyboard.php" style="color: aliceblue;">Keyboard</a></li>
                                        <li class="nav-item me-0 me-lg-2"><a class="nav-link text-nowrap"
                                                href="Laptop.php" style="color: aliceblue;">Laptop</a></li>
                                        <li class="nav-item me-0 me-lg-2"><a class="nav-link text-nowrap"
                                                href="monitor.php" style="color: aliceblue;">Monitor</a></li>
                                    </ul>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        </nav>
        </div>

    </header>
    <main>
        <!-- start from her -->
        <section class="new-arrivals-section py-5">
            <div class="container">
                <h2 class="section-title text-white mb-4 fw-bold">New Arrivals</h2>

                <div class="row align-items-stretch g-3">
                    <div class="col-12 col-lg-3">
                        <div class="promo-banner d-flex flex-column">
                            <div class="promo-img-wrapper">
                                <img src="//www.compumarts.com/cdn/shop/files/Intel_Core_Ultra_9_copy.jpg"
                                    class="img-fit img-fit--cover w-100" loading="lazy" alt="">
                            </div>

                            <div class="promo-content-bottom p-4 d-flex flex-column justify-content-between flex-grow-1">
                                <div>
                                    <h4 class="promo-title-blue mb-3">
                                        New Arrivals – Latest PC Hardware & Gaming Gear
                                    </h4>
                                    <p class="promo-description text-white mb-4">
                                        Unleash Unmatched Performance with New Processors, GPUs, and More!
                                    </p>
                                </div>

                                <div class="text-center">
                                    <a href="#" class="btn btn-primary w-100 py-2">SHOW MORE</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-9">
                        <?php if (!empty($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                                <?= $_SESSION['error']; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>

                        <div class="row align-items-stretch g-3 mb-4">
                            <?php if (!empty($products)): ?>

                                <?php foreach ($products as $product): ?>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="product-card bg-white p-3 h-100 d-flex flex-column">

                                            <div class="product-img-wrap mb-3 text-center">
                                                <img src="../uploads/<?= htmlspecialchars($product['image']) ?>"
                                                    class="img-fluid" alt="">
                                            </div>

                                            <span class="brand-name text-muted text-uppercase mb-1">
                                                <?= htmlspecialchars($product['name']) ?>
                                            </span>

                                            <div class="product-price fw-bold text-dark fs-5 mt-2 mb-3">
                                                <?= number_format($product['price']) ?> EGP
                                            </div>

                                            <?php if ($product['stock'] > 0): ?>
                                                <form action="../handelers/handel_add_to_cart.php" method="POST">
                                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                                    <button type="submit" class="btn btn-primary w-100">
                                                        Add to cart
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <button class="btn btn-secondary w-100" disabled>
                                                    Out of Stock
                                                </button>
                                            <?php endif; ?>

                                        </div>
                                    </div>
                                <?php endforeach; ?>

                            <?php else: ?>

                                <div class="col-12">
                                    <div class="alert alert-info text-center">
                                         No products available at the moment.
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php
                            // امسح الرسالة بعد العرض
                            unset($_SESSION['error']);
                            unset($_SESSION['error_product_id']);
                            ?>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="text-center text-lg-start text-white" style="background-color: #111; margin-top: 50px;">
        <div class="container p-4 pb-0">
            <div class="row">

                <!-- Logo + About -->
                <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
                    <h6 class="text-uppercase mb-4 fw-bold">pc-store</h6>
                    <p>
                        Your trusted destination for Gaming Laptops, Workstations, and GPUs at unbeatable prices.
                    </p>
                </div>

                <!-- Links -->
                <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
                    <h6 class="text-uppercase mb-4 fw-bold">Quick Links</h6>
                    <p><a href="#" class="text-white text-decoration-none">Home</a></p>
                    <p><a href="#" class="text-white text-decoration-none">Products</a></p>
                    <p><a href="#" class="text-white text-decoration-none">About Us</a></p>
                    <p><a href="#" class="text-white text-decoration-none">Contact Us</a></p>
                </div>

                <!-- Social Media -->
                <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
                    <h6 class="text-uppercase mb-4 fw-bold">Follow Us</h6>
                    <div class="tooltip-container">
                        <div class="button-content">
                            <span class="text">Share</span>
                            <svg class="share-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                height="24">
                                <path
                                    d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92s2.92-1.31 2.92-2.92c0-1.61-1.31-2.92-2.92-2.92zM18 4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM6 13c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm12 7.02c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z">
                                </path>
                            </svg>
                        </div>
                        <div class="tooltip-content">
                            <div class="social-icons">
                                <a href="#" class="social-icon twitter">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                                        <path
                                            d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z">
                                        </path>
                                    </svg>
                                </a>
                                <a href="#" class="social-icon facebook">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                                        <path
                                            d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z">
                                        </path>
                                    </svg>
                                </a>
                                <a href="#" class="social-icon linkedin">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                                        <path
                                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z">
                                        </path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>


                </div>

            </div>
        </div>

        <div class="text-center p-3" style="background-color: #0d0d0d;">
            © 2026 pc-store. All Rights Reserved.
        </div>
    </footer>

    <!-- cart and fav start  -->
    <div class="offcanvas offcanvas-end bg-dark text-white" tabindex="-1" id="cartOffcanvas"
        aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title fw-bold" id="cartOffcanvasLabel">Shopping Cart</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $_SESSION['error']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        <div class="offcanvas-body d-flex flex-column">
            <?php if ($result_cart && $result_cart->num_rows > 0): ?>
                <?php while ($cart_item = $result_cart->fetch_assoc()): ?>
                    <?php
                    $product_id = $cart_item['product_id'];
                    $quantity = $cart_item['quantity'];

                    $query_product = "SELECT name, price, image 
                                FROM products 
                                WHERE id = " . intval($product_id);
                    $result_product = $conn->query($query_product);
                    if ($product = $result_product->fetch_assoc()):
                        $subtotal = $product['price'] * $quantity;
                        $total_price += $subtotal;
                    ?>
                        <div class="d-flex align-items-center mb-3 border-bottom pb-2">

                            <img src="../uploads/<?= htmlspecialchars($product['image']) ?>"
                                style="width:60px; height:60px; object-fit:cover; border-radius:8px;">

                            <div class="ms-3 flex-grow-1">
                                <h6 class="mb-1"><?= htmlspecialchars($product['name']) ?></h6>

                                <div class="d-flex align-items-center gap-2">
                                    <a href="../handelers/handel_update_cart.php?action=decrease&id=<?= $cart_item['cart_id'] ?>"
                                        class="btn btn-sm btn-light">-</a>
                                    <span><?= $quantity ?></span>
                                    <a href="../handelers/handel_update_cart.php?action=increase&id=<?= $cart_item['cart_id'] ?>"
                                        class="btn btn-sm btn-light">+</a>
                                </div>
                                <small>
                                    <?= number_format($product['price']) ?> EGP
                                </small>
                            </div>
                            <div class="text-end">
                                <strong><?= number_format($subtotal) ?> EGP</strong>
                                <br>
                                <a href="../handelers/handel_update_cart.php?action=delete&id=<?= $cart_item['cart_id'] ?>"
                                    onclick="return confirm('Delete this item?')"
                                    class="text-danger small">
                                    Remove
                                </a>
                            </div>

                        </div>
                    <?php endif; ?>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-muted">Cart is empty</p>
            <?php endif; ?>
            <div class="cart-footer mt-auto pt-3 border-top border-secondary">
                <div class="d-flex justify-content-between mb-3">
                    <span class="fs-5">Subtotal:</span>
                    <span class="fw-bold fs-5 text-primary" id="cart-total"><?= number_format($total_price) ?> EGP</span>
                </div>
                <button class="btn btn-primary w-100 py-2 fw-bold text-uppercase">Proceed to Checkout</button>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            <?php if (!empty($_SESSION['open_cart'])): ?>
                var cartOffcanvas = new bootstrap.Offcanvas(
                    document.getElementById('cartOffcanvas')
                );
                cartOffcanvas.show();
                <?php unset($_SESSION['open_cart']); ?>
            <?php endif; ?>
        });
    </script>
    <!-- cart and fav end -->
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

</body>

</html>
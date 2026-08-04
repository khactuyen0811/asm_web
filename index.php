<?php
session_start();
$user = null;
if (isset($_SESSION['user_id'])) {
    try {
        require_once 'config/database.php';
        $db = db();
        $stmt = $db->prepare("SELECT id, full_name, email FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
    } catch (Exception $e) {
        // Bỏ qua
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Shop - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .cart-badge { font-size: 0.7rem; }
        /* Dropdown to hơn, trải dài */
        .mini-cart-dropdown {
            width: 420px;
            max-height: 480px;
            overflow-y: auto;
            right: 0;
            left: auto !important;
        }
        .avatar-circle {
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 1.2rem; text-transform: uppercase;
            cursor: pointer; color: white;
        }
        .avatar-default { background-color: #6f42c1; }
        .avatar-user { background-color: #0d6efd; }
        .product-price { font-size: 1.1rem; font-weight: 700; color: #dc3545; }
        .cart-item-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
        }
        @media (max-width: 576px) {
            .mini-cart-dropdown { width: 300px; }
        }
    </style>
</head>

<body>

    <!-- ===== HEADER ===== -->
    <div class="container my-3 d-flex flex-wrap align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <a href="index.php">
                <img src="Image/logo.jpg" alt="Logo" class="object-fit-contain" style="width:70px; height:70px;">
            </a>
            <h1 class="display-6 fw-bold mb-0">shop Pet</h1>
        </div>

        <div class="d-flex align-items-center gap-3 flex-wrap">
            <!-- Avatar + Tên -->
            <div class="d-flex align-items-center gap-2">
                <?php if ($user): ?>
                    <span class="text-secondary small"><?php echo htmlspecialchars($user['full_name']); ?></span>
                    <a href="profile.php" class="text-decoration-none">
                        <div class="avatar-circle avatar-user">
                            <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                        </div>
                    </a>
                <?php else: ?>
                    <span class="text-secondary small">Guest</span>
                    <a href="login.php" class="text-decoration-none">
                        <div class="avatar-circle avatar-default">S</div>
                    </a>
                <?php endif; ?>
            </div>

            <?php if ($user): ?>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-primary btn-sm">Login</a>
                <a href="register.php" class="btn btn-outline-secondary btn-sm">Register</a>
            <?php endif; ?>

            <!-- Giỏ hàng -->
            <div class="position-relative">
                <button class="btn btn-outline-danger position-relative cart-icon" type="button" onclick="toggleMiniCart()">
                    <i class="bi bi-cart3"></i>
                    <span id="cartBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge" style="display:none;">0</span>
                </button>
                <!-- Mini Cart Dropdown to hơn -->
                <div id="miniCartDropdown" class="mini-cart-dropdown position-absolute mt-2 shadow-lg bg-white rounded-3 border" style="display:none; z-index:1050;">
                    <div class="p-3 fw-bold border-bottom bg-light">Your Cart</div>
                    <div id="miniCartContainer" class="p-0"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== MENU ===== -->
    <ul class="nav justify-content-center">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Dog</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Cat</a></li>
        <li class="nav-item"><a class="nav-link" href="#">product</a></li>
        <li class="nav-item"><a class="nav-link" href="#">services</a></li>
        <li class="nav-item"><a class="nav-link disabled" aria-disabled="true">food for pet</a></li>
    </ul>

    <!-- ===== BANNER ===== -->
    <div class="card text-bg-dark">
        <img src="Image/cat_and_dog_2.jpg" class="card-img object-fit-cover" alt="background" style="height: 400px; object-fit: cover;">
        <div class="card-img-overlay text-center d-flex flex-column justify-content-center">
            <h3 class="card-text">shop pet house your pet</h3>
            <p class="card-text">Premium food, accessories, spa & complete pet care services</p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="#" class="btn btn-danger btn-lg">menu show</a>
                <a href="#" class="btn btn-dark btn-lg">our services</a>
            </div>
        </div>
    </div>

    <!-- ===== PRODUCTS ===== -->
    <div class="container my-5 text-center">
        <h1 class="text-dark">product</h1>
        <h3 class="text-dark"> discover my product</h3>
    </div>

    <div class="card-group">
        <!-- Cat 1 -->
        <div class="card">
            <img src="Image/cat_1.jpg" class="card-img-top object-fit-cover" style="height: 400px;" alt="cat 1">
            <div class="card-body">
                <h5 class="card-title fw-bold">Premium Cat (Chubby)</h5>
                <p class="product-price">$25.99</p>
                <p class="card-text">Calm, easygoing, and affectionally quiet...</p>
            </div>
            <div class="card-footer bg-transparent border-0 pb-3">
                <button class="btn btn-danger w-100 fw-bold btn-add-cart"
                        data-id="1"
                        data-name="Premium Cat (Chubby)"
                        data-price="25.99"
                        data-image="Image/cat_1.jpg">
                    Add to Cart
                </button>
            </div>
        </div>
        <!-- Cat 2 -->
        <div class="card">
            <img src="Image/cat_2.jpg" class="card-img-top object-fit-cover" style="height: 400px;" alt="cat 2">
            <div class="card-body">
                <h5 class="card-title fw-bold">Scottish Fold Cat</h5>
                <p class="product-price">$29.99</p>
                <p class="card-text">Sweet-tempered, loving, and famous for unique folded ears...</p>
            </div>
            <div class="card-footer bg-transparent border-0 pb-3">
                <button class="btn btn-danger w-100 fw-bold btn-add-cart"
                        data-id="2"
                        data-name="Scottish Fold Cat"
                        data-price="29.99"
                        data-image="Image/cat_2.jpg">
                    Add to Cart
                </button>
            </div>
        </div>
        <!-- Cat 3 -->
        <div class="card">
            <img src="Image/cat_3.jpg" class="card-img-top object-fit-cover" style="height: 400px;" alt="cat 3">
            <div class="card-body">
                <h5 class="card-title fw-bold">Persian Cat</h5>
                <p class="product-price">$35.50</p>
                <p class="card-text">Gentle, quiet, and elegantly beautiful with a luxurious long coat...</p>
            </div>
            <div class="card-footer bg-transparent border-0 pb-3">
                <button class="btn btn-danger w-100 fw-bold btn-add-cart"
                        data-id="3"
                        data-name="Persian Cat"
                        data-price="35.50"
                        data-image="Image/cat_3.jpg">
                    Add to Cart
                </button>
            </div>
        </div>
    </div>

    <!-- ===== DOGS ===== -->
    <div class="text-center my-3"><h1>pet dog</h1></div>

    <div class="card-group">
        <div class="card">
            <img src="Image/dog_1.jpg" class="card-img-top object-fit-cover" style="height: 400px;" alt="dog 1">
            <div class="card-body">
                <h5 class="card-title fw-bold">Golden Retriever</h5>
                <p class="product-price">$45.00</p>
                <p class="card-text">Friendly, intelligent, and highly devoted companion...</p>
            </div>
            <div class="card-footer bg-transparent border-0 pb-3">
                <button class="btn btn-danger w-100 fw-bold btn-add-cart"
                        data-id="4"
                        data-name="Golden Retriever"
                        data-price="45.00"
                        data-image="Image/dog_1.jpg">
                    Add to Cart
                </button>
            </div>
        </div>
        <div class="card">
            <img src="Image/dog_2.jpg" class="card-img-top object-fit-cover" style="height: 400px;" alt="dog 2">
            <div class="card-body">
                <h5 class="card-title fw-bold">Husky</h5>
                <p class="product-price">$39.99</p>
                <p class="card-text">Playful, adaptable, and irresistibly cute...</p>
            </div>
            <div class="card-footer bg-transparent border-0 pb-3">
                <button class="btn btn-danger w-100 fw-bold btn-add-cart"
                        data-id="5"
                        data-name="Husky"
                        data-price="39.99"
                        data-image="Image/dog_2.jpg">
                    Add to Cart
                </button>
            </div>
        </div>
        <div class="card">
            <img src="Image/dog_3.jpg" class="card-img-top object-fit-cover" style="height: 400px;" alt="dog 3">
            <div class="card-body">
                <h5 class="card-title fw-bold">Siberian Husky</h5>
                <p class="product-price">$49.99</p>
                <p class="card-text">Energetic, beautiful, and strikingly graceful...</p>
            </div>
            <div class="card-footer bg-transparent border-0 pb-3">
                <button class="btn btn-danger w-100 fw-bold btn-add-cart"
                        data-id="6"
                        data-name="Siberian Husky"
                        data-price="49.99"
                        data-image="Image/dog_3.jpg">
                    Add to Cart
                </button>
            </div>
        </div>
    </div>

    <!-- ===== ABOUT ===== -->
    <div class="text-center my-3"><h1>about me</h1></div>
    <div class="card mb-3">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="Image/cat_and_dog_1.jpg" class="img-fluid rounded-start object-fit-cover" style="height:450px; width:100%;" alt="about">
            </div>
            <div class="col-md-8">
                <div class="card-body bg-dark text-white text-center h-100 d-flex flex-column justify-content-center">
                    <h5 class="card-title display-6 fw-bold mb-3">Pet House - Your Pet's Happy Home</h5>
                    <p class="card-text">Welcome to <strong>Pet House</strong>, your premier destination for all pet care needs...</p>
                    <p class="card-text">Our experienced team treats every pet like family...</p>
                    <p class="card-text mt-3"><small class="text-body-secondary">100% Authentic Products • Professional Care • Dedicated 24/7 Support</small></p>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-dark text-white py-3">
        <div class="container">
            <div class="row text-center gy-3">
                <div class="col-md-3">
                    <h3 class="mb-2">pet house</h3>
                    <p class="mb-0 text-white-50">house your pet</p>
                </div>
                <div class="col-md-3">
                    <h3 class="fw-bold mb-2">Contact me</h3>
                    <p class="mb-1">Email: contact@pethouse.com</p>
                    <p class="mb-0">Phone: 0987.967.249</p>
                </div>
                <div class="col-md-3">
                    <h3 class="fw-bold mb-2">Address</h3>
                    <p class="mb-0">Kim Anh Street, Hai Ba Trung, Hanoi</p>
                </div>
                <div class="col-md-3">
                    <h3 class="fw-bold mb-2">open-end</h3>
                    <p class="mb-0">6:00 AM - 8:30 PM daily</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/cart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof updateCartBadge === 'function') updateCartBadge();
            if (document.getElementById('miniCartContainer') && typeof renderMiniCart === 'function') {
                renderMiniCart();
            }

            // Gắn sự kiện Add to Cart
            document.querySelectorAll('.btn-add-cart').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    var id = this.dataset.id;
                    var name = this.dataset.name;
                    var price = this.dataset.price;
                    var image = this.dataset.image || '';

                    if (typeof addToCart === 'function') {
                        addToCart(id, name, price, image);
                        // Tự động mở dropdown to hơn
                        setTimeout(function() {
                            var dd = document.getElementById('miniCartDropdown');
                            if (dd && dd.style.display !== 'block') {
                                toggleMiniCart();
                            }
                        }, 300);
                    } else {
                        console.error('addToCart function not loaded');
                    }
                });
            });
        });
    </script>

</body>
</html>
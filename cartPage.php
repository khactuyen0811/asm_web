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
        // Bỏ qua nếu chưa có database
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cart - Pet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <style>
        .cart-item-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #eee;
        }
        .qty-input {
            width: 60px;
            text-align: center;
        }
        .cart-badge { font-size: 0.7rem; }
        .avatar-circle {
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 1.2rem; text-transform: uppercase;
            cursor: pointer; color: white;
        }
        .avatar-default { background-color: #6f42c1; }
        .avatar-user { background-color: #0d6efd; }
        .total-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: #dc3545;
        }
        .empty-cart-icon {
            font-size: 4rem;
            color: #ccc;
        }
        @media (max-width: 576px) {
            .cart-item-img { width: 50px; height: 50px; }
            .qty-input { width: 45px; }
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
            <a href="cartPage.php" class="btn btn-outline-danger position-relative">
                <i class="bi bi-cart3"></i>
                <span id="cartBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge" style="display:none;">0</span>
            </a>
        </div>
    </div>

    <!-- ===== PAGE TITLE ===== -->
    <div class="bg-white border-bottom py-3">
        <div class="container">
            <h1 class="h4 mb-0">Your Shopping Cart</h1>
            <p class="text-secondary small mb-0" id="cartCount">0 items in your cart</p>
        </div>
    </div>

    <!-- ===== CART CONTENT ===== -->
    <div class="container my-4">
        <div class="row g-4">

            <!-- Cart Items -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <h5 class="card-title mb-0">Cart Contents</h5>
                    </div>
                    <div class="card-body" id="cartItemsContainer">
                        <!-- Nội dung sẽ được JavaScript render -->
                    </div>
                </div>
            </div>

            <!-- Cart Summary -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <h5 class="card-title mb-0">Cart Summary</h5>
                    </div>
                    <div class="card-body" id="cartSummary">
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-secondary">Subtotal</span>
                            <span class="fw-semibold" id="summarySubtotal">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-top">
                            <span class="text-secondary">Shipping</span>
                            <span class="fw-semibold" id="summaryShipping">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-top">
                            <span class="text-secondary">Tax (10%)</span>
                            <span class="fw-semibold" id="summaryTax">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between py-3 border-top border-2 fw-bold fs-5">
                            <span>Total</span>
                            <span class="text-danger" id="summaryTotal">$0.00</span>
                        </div>
                        <div class="d-grid gap-2 mt-3">
                            <a href="index.php" class="btn btn-outline-secondary">Continue Shopping</a>
                            <button class="btn btn-dark fw-semibold" id="checkoutBtn">Proceed to Checkout</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-dark text-white py-3 mt-auto">
        <div class="container">
            <div class="row text-center gy-3">
                <div class="col-md-3"><h3 class="mb-2">pet house</h3><p class="mb-0 text-white-50">house your pet</p></div>
                <div class="col-md-3"><h3 class="fw-bold mb-2">Contact me</h3><p class="mb-1">Email: contact@pethouse.com</p><p class="mb-0">Phone: 0987.967.249</p></div>
                <div class="col-md-3"><h3 class="fw-bold mb-2">Address</h3><p class="mb-0">Kim Anh Street, Hai Ba Trung, Hanoi</p></div>
                <div class="col-md-3"><h3 class="fw-bold mb-2">open-end</h3><p class="mb-0">6:00 AM - 8:30 PM daily</p></div>
            </div>
        </div>
    </footer>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Nhúng cart.js để dùng các hàm getCart, saveCart, updateCartBadge... -->
    <script src="assets/js/cart.js"></script>

    <script>
        // ===== RENDER CART PAGE =====
        function renderCartPage() {
            const cart = getCart();
            const container = document.getElementById('cartItemsContainer');
            const items = Object.values(cart);
            let subtotal = 0;
            let itemCount = 0;

            // Nếu giỏ trống
            if (items.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-5">
                        <i class="bi bi-cart-x empty-cart-icon"></i>
                        <h4 class="mt-3">Your cart is empty</h4>
                        <p class="text-secondary">Browse our products and add items to your cart</p>
                        <a href="index.php" class="btn btn-primary mt-2">Start Shopping</a>
                    </div>
                `;
                updateSummary(0, 0);
                document.getElementById('checkoutBtn').disabled = true;
                return;
            }

            // Render từng item
            let html = '';
            for (let id in cart) {
                const item = cart[id];
                const qty = item.quantity;
                const price = item.price;
                const subtotalItem = qty * price;
                subtotal += subtotalItem;
                itemCount += qty;

                html += `
                    <div class="cart-item d-flex flex-wrap align-items-center py-3 border-bottom" data-id="${id}">
                        <img src="${item.image || 'Image/default.jpg'}" alt="${item.name}" class="cart-item-img me-3" onerror="this.src='https://via.placeholder.com/70'">
                        <div class="flex-grow-1 me-2" style="min-width:120px;">
                            <div class="fw-semibold">${item.name}</div>
                            <div class="text-success small">In Stock</div>
                        </div>
                        <div class="d-flex align-items-center gap-1 me-3">
                            <button class="btn btn-outline-secondary btn-sm qty-minus" data-id="${id}">−</button>
                            <input type="number" class="form-control form-control-sm qty-input" value="${qty}" min="1" max="99" data-id="${id}">
                            <button class="btn btn-outline-secondary btn-sm qty-plus" data-id="${id}">+</button>
                        </div>
                        <div class="text-secondary me-3" style="min-width:70px;">$${price.toFixed(2)}</div>
                        <div class="fw-bold text-dark me-2" id="subtotal-${id}" style="min-width:80px;">$${subtotalItem.toFixed(2)}</div>
                        <button class="btn btn-link text-danger p-0 remove-item" data-id="${id}">×</button>
                    </div>
                `;
            }
            container.innerHTML = html;
            updateSummary(subtotal, itemCount);
            document.getElementById('checkoutBtn').disabled = false;

            // Gán sự kiện cho các nút trong cart
            container.querySelectorAll('.qty-plus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    updateQuantity(id, 1);
                    renderCartPage(); // reload lại
                });
            });
            container.querySelectorAll('.qty-minus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    updateQuantity(id, -1);
                    renderCartPage();
                });
            });
            container.querySelectorAll('.qty-input').forEach(inp => {
                inp.addEventListener('change', function() {
                    const id = this.dataset.id;
                    let val = parseInt(this.value) || 0;
                    if (val < 1) val = 1;
                    setQuantity(id, val);
                    renderCartPage();
                });
            });
            container.querySelectorAll('.remove-item').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    if (confirm('Remove this item?')) {
                        removeFromCart(id);
                        renderCartPage();
                    }
                });
            });
        }

        // ===== UPDATE SUMMARY =====
        function updateSummary(subtotal, itemCount) {
            const shipping = subtotal > 0 ? 5.00 : 0;
            const tax = subtotal * 0.10;
            const total = subtotal + shipping + tax;
            document.getElementById('summarySubtotal').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('summaryShipping').textContent = '$' + shipping.toFixed(2);
            document.getElementById('summaryTax').textContent = '$' + tax.toFixed(2);
            document.getElementById('summaryTotal').textContent = '$' + total.toFixed(2);
            document.getElementById('cartCount').textContent = itemCount + ' items in your cart';
            // Cập nhật badge ở header
            if (typeof updateCartBadge === 'function') updateCartBadge();
        }

        // ===== CHECKOUT =====
        document.getElementById('checkoutBtn').addEventListener('click', function() {
            const cart = getCart();
            if (Object.keys(cart).length === 0) {
                alert('Your cart is empty!');
                return;
            }
            alert('Proceeding to checkout... (will be integrated later)');
            // window.location.href = '/checkout';
        });

        // ===== INIT =====
        document.addEventListener('DOMContentLoaded', function() {
            renderCartPage();
        });
    </script>

</body>
</html> 
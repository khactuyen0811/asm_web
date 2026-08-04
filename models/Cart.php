<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Pet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .cart-item img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
        .qty-input { width: 60px; text-align: center; }
        .product-price { font-weight: 700; color: #dc3545; }
        .summary-box { background: #f8f9fa; padding: 20px; border-radius: 10px; }
        .cart-empty { padding: 60px 0; }
    </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<div class="container my-3 d-flex flex-wrap align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3">
        <a href="index.php">
            <img src="Image/logo.jpg" alt="Logo" class="object-fit-contain" style="width:60px; height:60px;">
        </a>
        <h1 class="display-6 fw-bold mb-0">shop Pet</h1>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="index.php" class="btn btn-outline-secondary btn-sm">Continue Shopping</a>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
</div>

<!-- ===== CART CONTENT ===== -->
<div class="container my-4">
    <h2 class="mb-4">Shopping Cart</h2>
    <div id="cartContainer">
        <!-- Sẽ được render bởi JavaScript -->
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="bg-dark text-white py-3 mt-5">
    <div class="container">
        <div class="row text-center gy-3">
            <div class="col-md-3"><h5>pet house</h5><p class="text-white-50">house your pet</p></div>
            <div class="col-md-3"><h5>Contact me</h5><p>Email: contact@pethouse.com</p><p>Phone: 0987.967.249</p></div>
            <div class="col-md-3"><h5>Address</h5><p>Kim Anh Street, Hai Ba Trung, Hanoi</p></div>
            <div class="col-md-3"><h5>open-end</h5><p>6:00 AM - 8:30 PM daily</p></div>
        </div>
    </div>
</footer>

<!-- ===== SCRIPTS ===== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/cart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    renderCartPage();
});

function renderCartPage() {
    const container = document.getElementById('cartContainer');
    const cart = getCart();
    const items = Object.values(cart);
    const totalItems = items.reduce((sum, item) => sum + item.quantity, 0);
    const totalPrice = items.reduce((sum, item) => sum + item.price * item.quantity, 0);

    if (totalItems === 0) {
        container.innerHTML = `
            <div class="text-center cart-empty">
                <i class="bi bi-cart3 fs-1 d-block mb-3"></i>
                <h4>Your cart is empty</h4>
                <p class="text-secondary">Browse our products and add items to your cart</p>
                <a href="index.php" class="btn btn-primary">Start Shopping</a>
            </div>
        `;
        return;
    }

    let html = `<div class="row g-4">`;
    // Cart items
    html += `<div class="col-lg-8">`;
    html += `<div class="list-group">`;
    for (let id in cart) {
        const item = cart[id];
        html += `
            <div class="list-group-item d-flex align-items-center gap-3 py-3" data-id="${id}">
                <img src="${item.image || 'Image/default.jpg'}" alt="${item.name}" class="rounded">
                <div class="flex-grow-1">
                    <h6 class="mb-1">${item.name}</h6>
                    <span class="product-price">$${item.price.toFixed(2)}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm qty-minus" data-id="${id}">−</button>
                    <input type="number" class="form-control form-control-sm qty-input" value="${item.quantity}" min="1" max="99" data-id="${id}">
                    <button class="btn btn-outline-secondary btn-sm qty-plus" data-id="${id}">+</button>
                </div>
                <div class="fw-bold text-end" style="min-width:80px;">$${(item.price * item.quantity).toFixed(2)}</div>
                <button class="btn btn-outline-danger btn-sm remove-item" data-id="${id}"><i class="bi bi-trash"></i></button>
            </div>
        `;
    }
    html += `</div>`;
    html += `</div>`;

    // Summary
    html += `<div class="col-lg-4">`;
    html += `<div class="summary-box">`;
    html += `<h5 class="mb-3">Order Summary</h5>`;
    html += `<div class="d-flex justify-content-between"><span>Subtotal (${totalItems} items)</span><span>$${totalPrice.toFixed(2)}</span></div>`;
    const shipping = totalPrice > 0 ? 5.00 : 0;
    const tax = totalPrice * 0.10;
    const grandTotal = totalPrice + shipping + tax;
    html += `<div class="d-flex justify-content-between"><span>Shipping</span><span>$${shipping.toFixed(2)}</span></div>`;
    html += `<div class="d-flex justify-content-between"><span>Tax (10%)</span><span>$${tax.toFixed(2)}</span></div>`;
    html += `<hr>`;
    html += `<div class="d-flex justify-content-between fw-bold fs-5"><span>Total</span><span>$${grandTotal.toFixed(2)}</span></div>`;
    html += `<div class="d-grid gap-2 mt-3">`;
    html += `<button class="btn btn-primary checkout-btn">Proceed to Checkout</button>`;
    html += `<a href="index.php" class="btn btn-outline-secondary">Continue Shopping</a>`;
    html += `</div>`;
    html += `</div>`;
    html += `</div>`;
    html += `</div>`;

    container.innerHTML = html;

    // Attach events
    container.querySelectorAll('.qty-plus').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            updateQuantity(id, 1);
            renderCartPage(); // reload
        });
    });
    container.querySelectorAll('.qty-minus').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            updateQuantity(id, -1);
            renderCartPage();
        });
    });
    container.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('change', function() {
            const id = this.dataset.id;
            let val = parseInt(this.value) || 0;
            setQuantity(id, val);
            renderCartPage();
        });
    });
    container.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            if (confirm('Remove this item from cart?')) {
                removeFromCart(id);
                renderCartPage();
            }
        });
    });
    container.querySelector('.checkout-btn')?.addEventListener('click', function() {
        alert('Checkout will be integrated later');
    });
}
</script>

</body>
</html>
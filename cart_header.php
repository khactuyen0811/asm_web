<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<header class="container-fluid bg-white shadow-sm py-2">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="/" class="d-flex align-items-center gap-2 text-decoration-none">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-2" style="width:50px; height:50px;">S</div>
            <span class="h4 fw-bold mb-0">shop Pet</span>
        </a>

        <!-- Menu -->
        <ul class="nav">
            <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/products">Products</a></li>
            <li class="nav-item"><a class="nav-link" href="/profile">Profile</a></li>
        </ul>

        <!-- Cart Icon with Dropdown -->
        <div class="position-relative">
            <button class="btn btn-outline-dark position-relative cart-icon" type="button" onclick="toggleMiniCart()">
                🛒 Cart
                <span id="cartBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
            </button>
            <!-- Mini Cart Dropdown -->
            <div id="miniCartDropdown" class="position-absolute end-0 mt-2 shadow-lg bg-white rounded-3 border" style="width:380px; max-height:500px; display:none; z-index:1050;">
                <div class="p-2 fw-bold border-bottom">Your Cart</div>
                <div id="miniCartContainer" class="p-0"></div>
            </div>
        </div>
    </div>
</header>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="/assets/js/cart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof renderMiniCart === 'function') {
            renderMiniCart();
        }
    });
</script>
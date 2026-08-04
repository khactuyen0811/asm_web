// ===== CART WITH localStorage =====
function getCart() {
    try {
        return JSON.parse(localStorage.getItem('cart')) || {};
    } catch {
        return {};
    }
}

function saveCart(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartBadge();
    renderMiniCart();
}

function addToCart(id, name, price, image = '') {
    const cart = getCart();
    if (cart[id]) {
        cart[id].quantity += 1;
    } else {
        cart[id] = {
            name: name,
            price: parseFloat(price),
            quantity: 1,
            image: image
        };
    }
    saveCart(cart);
    showToast('Added ' + name + ' to cart');
    // Tự động mở mini cart
    var dropdown = document.getElementById('miniCartDropdown');
    if (dropdown && dropdown.style.display !== 'block') {
        toggleMiniCart();
    }
}

function removeFromCart(id) {
    const cart = getCart();
    if (cart[id]) {
        delete cart[id];
        saveCart(cart);
    }
}

function updateQuantity(id, delta) {
    const cart = getCart();
    if (cart[id]) {
        cart[id].quantity += delta;
        if (cart[id].quantity <= 0) {
            delete cart[id];
        }
        saveCart(cart);
    }
}

function setQuantity(id, qty) {
    const cart = getCart();
    if (cart[id]) {
        qty = parseInt(qty) || 0;
        if (qty <= 0) {
            delete cart[id];
        } else {
            cart[id].quantity = qty;
        }
        saveCart(cart);
    }
}

function updateCartBadge() {
    const cart = getCart();
    let total = 0;
    for (let id in cart) {
        total += cart[id].quantity;
    }
    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = total > 0 ? total : '';
        badge.style.display = total > 0 ? 'inline-block' : 'none';
    }
    // Cập nhật link Cart nếu có
    const cartLink = document.querySelector('.cart-link');
    if (cartLink) {
        cartLink.textContent = total > 0 ? 'Cart (' + total + ')' : 'Cart';
    }
}

function renderMiniCart() {
    const container = document.getElementById('miniCartContainer');
    if (!container) return;

    const cart = getCart();
    const items = Object.values(cart);
    const totalItems = items.reduce(function(sum, item) { return sum + item.quantity; }, 0);
    const totalPrice = items.reduce(function(sum, item) { return sum + item.price * item.quantity; }, 0);

    if (totalItems === 0) {
        container.innerHTML = '<div class="p-3 text-center text-secondary"><i class="bi bi-cart3 fs-1 d-block mb-2"></i>Your cart is empty</div>';
        return;
    }

    let html = '<div class="list-group list-group-flush" style="max-height:350px; overflow-y:auto;">';
    for (let id in cart) {
        const item = cart[id];
        html += '<div class="list-group-item d-flex align-items-center gap-2" data-id="' + id + '">';
        html += '<img src="' + (item.image || 'https://via.placeholder.com/50') + '" style="width:45px; height:45px; object-fit:cover; border-radius:4px;">';
        html += '<div class="flex-grow-1"><div class="fw-semibold small">' + item.name + '</div>';
        html += '<div class="text-secondary small">$' + item.price.toFixed(2) + '</div></div>';
        html += '<div class="d-flex align-items-center gap-1">';
        html += '<button class="btn btn-outline-secondary btn-sm qty-minus" data-id="' + id + '">−</button>';
        html += '<input type="number" class="form-control form-control-sm qty-input" style="width:45px; text-align:center;" value="' + item.quantity + '" min="1" max="99" data-id="' + id + '">';
        html += '<button class="btn btn-outline-secondary btn-sm qty-plus" data-id="' + id + '">+</button>';
        html += '</div>';
        html += '<button class="btn btn-link text-danger p-0 remove-item" data-id="' + id + '">×</button>';
        html += '</div>';
    }
    html += '</div>';
    html += '<div class="p-3 border-top">';
    html += '<div class="d-flex justify-content-between fw-bold"><span>Total:</span><span>$' + totalPrice.toFixed(2) + '</span></div>';
    html += '<div class="d-grid gap-2 mt-2">';
    html += '<a href="cartPage.php" class="btn btn-dark btn-sm">Go to Cart</a>';
    html += '<button class="btn btn-primary btn-sm checkout-btn">Checkout</button>';
    html += '</div></div>';

    container.innerHTML = html;

    // Gán sự kiện
    container.querySelectorAll('.qty-plus').forEach(function(b) {
        b.addEventListener('click', function(e) {
            e.stopPropagation();
            var id = this.dataset.id;
            updateQuantity(id, 1);
        });
    });
    container.querySelectorAll('.qty-minus').forEach(function(b) {
        b.addEventListener('click', function(e) {
            e.stopPropagation();
            var id = this.dataset.id;
            updateQuantity(id, -1);
        });
    });
    container.querySelectorAll('.qty-input').forEach(function(inp) {
        inp.addEventListener('change', function() {
            var id = this.dataset.id;
            var val = parseInt(this.value) || 0;
            setQuantity(id, val);
        });
    });
    container.querySelectorAll('.remove-item').forEach(function(b) {
        b.addEventListener('click', function(e) {
            e.stopPropagation();
            var id = this.dataset.id;
            removeFromCart(id);
        });
    });
    var checkoutBtn = container.querySelector('.checkout-btn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function() {
            alert('Checkout (will be integrated later)');
        });
    }
}

function toggleMiniCart() {
    var dd = document.getElementById('miniCartDropdown');
    if (dd) {
        if (dd.style.display === 'block') {
            dd.style.display = 'none';
            dd.classList.remove('show');
        } else {
            dd.style.display = 'block';
            dd.classList.add('show');
            renderMiniCart();
        }
    }
}

function showToast(msg) {
    var t = document.createElement('div');
    t.className = 'position-fixed bottom-0 end-0 p-3';
    t.style.zIndex = '9999';
    t.innerHTML = '<div class="toast show align-items-center text-white bg-success border-0"><div class="d-flex"><div class="toast-body">' + msg + '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>';
    document.body.appendChild(t);
    setTimeout(function() { t.remove(); }, 2500);
}

// Khởi tạo khi load trang
document.addEventListener('DOMContentLoaded', function() {
    updateCartBadge();
    if (document.getElementById('miniCartContainer')) {
        renderMiniCart();
    }
});
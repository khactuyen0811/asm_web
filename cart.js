async function getCart() {
    try {
        const res = await fetch('/api/cart.php', {
            credentials: 'include' // gửi cookie session
        });
        if (!res.ok) throw new Error('Failed to fetch cart');
        return await res.json();
    } catch (e) {
        console.warn('Cannot fetch cart:', e);
        return {};
    }
}

async function saveCart(cart) {
    try {
        await fetch('/api/cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify({ cart })
        });
        updateCartBadge();
        renderMiniCart();
    } catch (e) {
        console.error('Cannot save cart:', e);
    }
}

// ===== CÁC HÀM CRUD GỌI API TRỰC TIẾP =====
async function addToCart(id, name, price, image = '') {
    try {
        await fetch('/api/add-to-cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify({ product_id: id, quantity: 1 })
        });
        const cart = await getCart();
        updateCartBadge();
        renderMiniCart();
        showToast(`Added ${name} to cart`);
    } catch (e) {
        console.error('Add to cart failed:', e);
    }
}

async function removeFromCart(id) {
    try {
        await fetch('/api/remove-item.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify({ product_id: id })
        });
        const cart = await getCart();
        updateCartBadge();
        renderMiniCart();
    } catch (e) {
        console.error('Remove failed:', e);
    }
}

async function updateQuantity(id, delta) {
    const cart = await getCart();
    if (!cart[id]) return;
    const newQty = (cart[id].quantity || 0) + delta;
    if (newQty <= 0) {
        await removeFromCart(id);
    } else {
        try {
            await fetch('/api/update-qty.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'include',
                body: JSON.stringify({ product_id: id, quantity: newQty })
            });
            const cartNew = await getCart();
            updateCartBadge();
            renderMiniCart();
        } catch (e) {
            console.error('Update qty failed:', e);
        }
    }
}

function updateCartBadge() {
    getCart().then(cart => {
        let total = 0;
        for (let id in cart) {
            total += cart[id].quantity;
        }
        const badge = document.getElementById('cartBadge');
        if (badge) {
            badge.textContent = total || '';
            badge.style.display = total ? 'inline-block' : 'none';
        }
        const cartLink = document.querySelector('.cart-link');
        if (cartLink) {
            cartLink.textContent = total > 0 ? `Cart (${total})` : 'Cart';
        }
    });
}
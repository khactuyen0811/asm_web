// assets/js/cart.js (bản localStorage đơn giản)
function getCart() {
    try { return JSON.parse(localStorage.getItem('cart')) || {}; } catch { return {}; }
}
function saveCart(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartBadge();
    renderMiniCart();
}
function addToCart(id, name, price, image) {
    const cart = getCart();
    if (cart[id]) cart[id].quantity += 1;
    else cart[id] = { name, price: parseFloat(price), quantity: 1, image };
    saveCart(cart);
    showToast(`Added ${name} to cart`);
}
// ... các hàm còn lại (remove, updateQuantity, setQuantity, renderMiniCart, updateCartBadge, toggleMiniCart, showToast)
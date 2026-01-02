<div id="cartOverlay" class="cart-overlay"></div>

<div id="cartPopup" class="cart-popup">
    
    <div class="cart-header">
        <h2>Your Basket</h2>
        <button id="closeCart" class="close-btn">&times;</button>
    </div>

    <div id="cartItems" class="cart-items">
        <!-- Cart items will be added here via JS -->
    </div>

    <div class="cart-footer">
        <h3>Total: ₹<span id="cartTotal">0</span></h3>
        <button class="checkout-btn">Checkout</button>
    </div>

</div>

<style>
/* POPUP BACKGROUND */
.cart-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.4);
    z-index: 900;
}

/* CART SIDEBAR */
.cart-popup {
    position: fixed;
    top: 0;
    right: -60%;
    width: 60%;
    height: 100%;
    background: #fff;
    box-shadow: -4px 0 12px rgba(0,0,0,0.15);
    padding: 25px;
    transition: 0.4s ease;
    z-index: 999;
    display: flex;
    flex-direction: column;
}

/* HEADER */
.cart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.close-btn {
    background: transparent;
    border: none;
    font-size: 30px;
    cursor: pointer;
}

/* ITEMS */
.cart-items {
    flex: 1;
    overflow-y: auto;
    padding-right: 10px;
}

.cart-item {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eaeaea;
}

.cart-item img {
    width: 90px;
    height: 110px;
    object-fit: cover;
    border-radius: 8px;
}

.item-info h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}

.quantity-box {
    display: flex;
    align-items: center;
    gap: 10px;
}

.qty-btn {
    padding: 5px 12px;
    font-size: 16px;
    cursor: pointer;
    border: 1px solid #ccc;
    background: #fff;
    border-radius: 5px;
}

/* FOOTER */
.cart-footer {
    padding-top: 20px;
    border-top: 2px solid #eee;
}

.checkout-btn {
    width: 100%;
    padding: 14px;
    background: #000;
    color: #fff;
    border-radius: 8px;
    font-size: 18px;
    cursor: pointer;
    margin-top: 10px;
}
</style>

<script>
/* OPEN CART */
function openCart() {
    document.getElementById("cartOverlay").style.display = "block";
    document.getElementById("cartPopup").style.right = "0";
}

/* CLOSE CART */
function closeCart() {
    document.getElementById("cartOverlay").style.display = "none";
    document.getElementById("cartPopup").style.right = "-60%";
}

document.getElementById("closeCart").addEventListener("click", closeCart);
document.getElementById("cartOverlay").addEventListener("click", closeCart);

</script>

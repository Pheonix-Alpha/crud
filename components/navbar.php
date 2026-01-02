<!-- HEADER -->
<header class="main-header">

    <!-- LEFT: LOGO -->
    <div class="logo">FASHION</div>

    <!-- SEARCH BAR (desktop only) -->
    <div class="search-bar">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search for an Item...">
    </div>

    <!-- RIGHT: NAV + HAMBURGER -->
    <nav class="header-menu" id="navMenu">
        <div class="mobile-search">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search for an Item...">
        </div>
        <a href="#">Store</a>
        <div class="account-menu">
            <a href="#" class="account-btn">Account ▾</a>
            <div class="dropdown">
                <a href="http://localhost/crud//backend/logout.php">Logout</a>
            </div>
        </div>
        <a href="#">Wish List</a>
        <a href="#" id="openCart">Basket <i class="fa fa-shopping-basket"></i></a>
    </nav>

    <!-- HAMBURGER (small screens) -->
    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>

</header>

<!-- CART POPUP -->
<div class="cart-popup" id="cartPopup">
    <div class="cart-header">
        <h3>Your Basket</h3>
        <button id="closeCart">&times;</button>

    </div>
    <button id="removeAllCart" class="remove-all-btn">Clear Cart</button>


    <div class="cart-content">
        <div id="cartItems">No items yet...</div>
    </div>

    <div class="cart-footer">
        <p>Total: ₹<span id="cartTotal">0</span></p>
        <button class="checkout-btn">Checkout</button>
    </div>
</div>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {

        function loadCart() {
            $.get("./backend/fetch_cart.php", function(res) {
                if (res.status === "ok") {
                    $("#cartItems").html(res.html);
                    $("#cartTotal").text(parseFloat(res.total).toFixed(2));
                }
            }, "json");
        }

        function loadProducts() {
            $.get("./backend/fetch_products.php", function(res) {
                // directly update product list and pagination
                $("#productList").html(res.products);
                $("#pagination").html(res.pagination);
            }, "json");
        }

        // Open / close popup
        $("#openCart").on("click", function(e) {
            e.preventDefault();
            $("#cartPopup").addClass("open");
            loadCart();
        });

        $("#closeCart").on("click", function() {
            $("#cartPopup").removeClass("open");
        });

        // + button
        $(document).on("click", ".qty-increase", function() {
            let $item = $(this).closest(".cart-item");
            let pid = $item.data("product-id");
            let currentQty = parseInt($item.find(".qty").text());
            let newQty = currentQty + 1;

            $.post("./backend/update_cart.php", {
                product_id: pid,
                qty: newQty
            }, function(res) {
                loadCart();
                loadProducts();
            }, "json");
        });

        // - button
        $(document).on("click", ".qty-decrease", function() {
            let $item = $(this).closest(".cart-item");
            let pid = $item.data("product-id");
            let currentQty = parseInt($item.find(".qty").text());
            let newQty = currentQty - 1;

            $.post("./backend/update_cart.php", {
                product_id: pid,
                qty: newQty
            }, function(res) {
                loadCart();
                loadProducts();
            }, "json");
        });

        $(document).on("click", ".remove-item", function() {
            let pid = $(this).data("product-id"); // get the product ID from button
            $.post("./backend/remove_cart.php", {
                product_id: pid
            }, function(res) {
                if (res.status === "ok") {
                    loadCart();
                    loadProducts();
                }
            }, "json");
        });



        // Clear all
        $("#removeAllCart").on("click", function() {
            $.post("./backend/remove_cart.php", {
                product_id: "*"
            }, function(res) {
                if (res.status === "ok") {
                    loadProducts();
                    loadCart();
                }
            }, "json");
        });

        // Mobile menu
        $("#hamburger").on("click", function() {
            $("#navMenu").toggleClass("show");
        });

    });
    // Checkout button
    // Checkout button
    $(document).on("click", ".checkout-btn", function() {
        let cartItems = [];

        $(".cart-item").each(function() {
            let $item = $(this);
            let pid = parseInt($item.data("product-id"));
            let qty = parseInt($item.find(".qty").text());
            let priceText = $item.find(".item-price").text().replace(/[^\d.]/g, ''); // remove ₹ and other chars
            let price = parseFloat(priceText);

            cartItems.push({
                product_id: pid,
                qty: qty,
                price: price
            });
        });

        if (cartItems.length === 0) {
            alert("Your cart is empty!");
            return;
        }

        $.ajax({
            url: "./backend/save_checkout.php",
            method: "POST",
            data: {
                cart: cartItems
            },
            dataType: "json",
            success: function(res) {
                if (res.status === "ok") {
                    alert("Your order has been placed successfully!");
                    // Optionally, clear cart UI
                    $("#cartItems").html("<p>Your basket is empty</p>");
                    $("#cartTotal").text("0.00");
                    $(".add-to-cart").show(); // reset add-to-cart buttons
                } else {
                    alert(res.message || "Failed to save cart for checkout.");
                }
            },
            error: function() {
                alert("An error occurred while processing your request.");
            }
        });
    });

    $(".search-bar input, .mobile-search input").on("input", function() {
        let query = $(this).val().trim();
        $.post("./backend/search_products.php", {
            query: query
        }, function(res) {
            $("#productList").html(res.products);
        }, "json");
    });
</script>


<style>
    /* GLOBAL */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, sans-serif;
    }

    .main-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 50px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    /* LOGO */
    .logo {
        font-size: 28px;
        font-weight: 800;
        color: #000;
    }

    /* SEARCH BAR (desktop) */
    .search-bar {
        flex: 1;
        max-width: 400px;
        display: flex;
        align-items: center;
        padding: 10px 14px;
        border-radius: 12px;
        background: #f6f7fb;
        margin: 0 20px;
    }

    .search-bar i {
        margin-right: 8px;
        color: gray;
    }

    .search-bar input {
        width: 100%;
        border: none;
        outline: none;
        background: transparent;
    }

    /* NAV MENU (desktop) */
    .header-menu {
        display: flex;
        gap: 25px;
        align-items: center;
        z-index: 1500;
    }

    .header-menu a {
        text-decoration: none;
        color: #555;
        font-weight: 500;
    }

    .header-menu a:hover {
        color: #f6d400;
    }

    /* ACCOUNT MENU */
    .account-menu {
        position: relative;
    }

    .account-menu .dropdown {
        position: absolute;
        top: 110%;
        right: 0;
        background: #fff;
        padding: 10px 0;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        display: none;
        min-width: 150px;
        z-index: 100;
    }

    .account-menu .dropdown a {
        display: block;
        padding: 10px 15px;
        color: #333;
        font-size: 14px;
        text-decoration: none;
    }

    .account-menu .dropdown a:hover {
        background: #f6f7fb;
    }

    .account-menu:hover .dropdown {
        display: block;
    }

    /* Clear Cart Button */
    .remove-all-btn {
        display: inline-block;
        padding: 10px 18px;
        background-color: #f44336;
        /* red */
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
        margin: 10px 20px;
    }

    .remove-all-btn:hover {
        background-color: #d32f2f;
        /* darker red on hover */
    }


    /* HAMBURGER */
    .hamburger {
        display: none;
        flex-direction: column;
        justify-content: space-between;
        width: 28px;
        height: 20px;
        cursor: pointer;
        position: relative;
        z-index: 2000;
    }

    .hamburger span {
        height: 3px;
        background: #000;
        border-radius: 2px;
    }

    /* MOBILE SEARCH */
    .mobile-search {
        display: none;
        flex: 1;
        padding: 10px 20px;
        border-bottom: 1px solid #eee;
    }

    .mobile-search i {
        margin-right: 8px;
    }

    .mobile-search input {
        width: 100%;
        border: none;
        outline: none;
    }

    /* CART POPUP */
    .cart-popup {
        position: fixed;
        top: 0;
        right: -100%;
        width: 60%;
        max-width: 400px;
        height: 100vh;
        background: #fff;
        box-shadow: -5px 0 20px rgba(0, 0, 0, 0.3);
        transition: 0.4s ease;
        z-index: 9999;
        display: flex;
        flex-direction: column;
    }

    .cart-popup.open {
        right: 0;
    }

    .cart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        border-bottom: 1px solid #eee;
    }

    .cart-header h3 {
        font-size: 18px;
    }

    .cart-header button {
        font-size: 22px;
        background: none;
        border: none;
        cursor: pointer;
    }

    .cart-content {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
    }

    .cart-footer {
        padding: 20px;
        border-top: 1px solid #eee;
    }

    .checkout-btn {
        width: 100%;
        padding: 12px;
        background: red;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
    }

    /* CART ITEM */
    .cart-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
        position: relative;
    }

    .cart-item-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        margin-right: 15px;
    }

    .item-info {
        flex: 1;
    }

    .item-info h4 {
        font-size: 14px;
        margin-bottom: 5px;
    }

    .item-price {
        font-size: 13px;
        color: #555;
        margin-bottom: 5px;
    }

    .quantity-box {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .quantity-box button {
        width: 25px;
        height: 25px;
        border: 1px solid #ccc;
        background: #fff;
        cursor: pointer;
        font-size: 16px;
        line-height: 1;
        border-radius: 4px;
    }

    .quantity-box span.qty {
        display: inline-block;
        width: 25px;
        text-align: center;
    }

    .remove-item {
        background: none;
        border: none;
        color: #f00;
        font-size: 18px;
        cursor: pointer;
        margin-left: 10px;
    }


    /* RESPONSIVE */
    @media (max-width: 1024px) {
        .hamburger {
            display: flex;
        }

        .header-menu {
            position: absolute;
            top: 70px;
            right: 0;
            left: 0;
            flex-direction: column;
            display: none;
            background: #fff;
            z-index: 998;
            padding: 10px 20px;
            /* padding inside menu */
            border-top: 1px solid #eee;
            align-items: flex-end;
        }

        .header-menu.show {
            display: flex;
        }

        .search-bar {
            display: none;
        }

        .mobile-search {
            width: 100%;
            margin-bottom: 10px;
        }

        .header-menu a,
        .account-menu {
            padding: 12px 0;
            width: 100%;
            text-align: right;
            /* text align right */
            border-bottom: 1px solid #ffffffff;
        }
    }

    @media (max-width: 768px) {
        .main-header {
            padding: 15px 20px;
            gap: 10px;
        }
    }
</style>
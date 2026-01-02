<?php
include "./config.php";

// Pagination
$productsPerPage = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $productsPerPage;

// Total products
$totalQuery = "SELECT COUNT(*) AS total FROM products";
$totalResult = mysqli_query($conn, $totalQuery);
$totalProducts = mysqli_fetch_assoc($totalResult)['total'];
$totalPages = ceil($totalProducts / $productsPerPage);

// Fetch products
$productQuery = "SELECT * FROM products LIMIT $start, $productsPerPage";
$result = mysqli_query($conn, $productQuery);

// Fetch unique categories
$categories = [];
$res = mysqli_query($conn, "SELECT DISTINCT category FROM products ORDER BY category ASC");
while ($row = mysqli_fetch_assoc($res)) {
    if (!empty($row['category'])) $categories[] = $row['category'];
}

// Fetch unique brands
$brands = [];
$res = mysqli_query($conn, "SELECT DISTINCT brand FROM products ORDER BY brand ASC");
while ($row = mysqli_fetch_assoc($res)) {
    if (!empty($row['brand'])) $brands[] = $row['brand'];
}

// Fetch unique sizes
$sizes = [];
$res = mysqli_query($conn, "SELECT DISTINCT size FROM products ORDER BY size ASC");
while ($row = mysqli_fetch_assoc($res)) {
    if (!empty($row['size'])) $sizes[] = $row['size'];
}

// Price range
$q = mysqli_query($conn, "SELECT MIN(price) AS minP, MAX(price) AS maxP FROM products");
$row = mysqli_fetch_assoc($q);

$minPrice = $row['minP'] ?? 0;
$maxPrice = $row['maxP'] ?? 0;

?>







<div class="product-page">

    <!-- FILTER SIDEBAR (Desktop) -->
    <aside class="filters">

        <!-- PRICE -->
        <div class="filter-box">
            <h3>Price</h3>
            <input type="range" id="priceRange" min="<?= $minPrice ?>" max="<?= $maxPrice ?>" value="<?= $maxPrice ?>">
            <p id="priceValue">₹<?= $maxPrice ?></p>
        </div>
        <hr>

        <!-- CATEGORIES -->
        <div class="filter-box">
            <h3>Categories</h3>
            <?php foreach ($categories as $cat): ?>
                <label><input type="checkbox" class="filter-category" value="<?= $cat ?>"> <?= $cat ?></label>
            <?php endforeach; ?>
        </div>
        <hr>

        <!-- BRANDS -->
        <div class="filter-box">
            <h3>Brands</h3>
            <?php foreach ($brands as $brand): ?>
                <label><input type="checkbox" class="filter-brand" value="<?= $brand ?>"> <?= $brand ?></label>
            <?php endforeach; ?>
        </div>
        <hr>

        <!-- SIZE -->
        <div class="filter-box">
            <h3>Size</h3>
            <?php foreach ($sizes as $size): ?>
                <label><input type="checkbox" class="filter-size" value="<?= $size ?>"> <?= $size ?></label>
            <?php endforeach; ?>
        </div>

    </aside>

    <!-- MOBILE FILTER BUTTON -->
    <button class="filter-open-btn">Filters ☰</button>

    <!-- MOBILE POPUP -->
    <div class="filter-popup-overlay"></div>
    <div class="filter-popup">
        <button class="filter-close-btn">✖</button>
        <h2>Filters</h2>
        <div class="popup-filters-content"></div>
        <button class="apply-filters-btn">Apply Filters</button>
    </div>

    <!-- PRODUCT GRID -->
    <div class="right-section">
        <section class="products" id="product-container">
            <?php while ($p = mysqli_fetch_assoc($result)): ?>
                <div class="product-card">
                    <img src="<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
                    <h4><?= $p['name'] ?></h4>
                    <p>$<?= $p['price'] ?></p>

                    <button class="add-to-cart" data-id="<?= $p['id'] ?>">Add to Cart</button>

                    <div class="qty-controls" id="qty-<?= $p['id'] ?>" style="display:none;">
                        <button class="qty-minus" data-id="<?= $p['id'] ?>">-</button>
                        <span class="qty-number">1</span>
                        <button class="qty-plus" data-id="<?= $p['id'] ?>">+</button>
                    </div>
                </div>
            <?php endwhile; ?>
        </section>

        <!-- PAGINATION -->
        <div id="pagination" class="pagination"></div>
    </div>
</div>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let currentPage = 1; // track pagination page

    function fetchProducts(page = 1) {
        currentPage = page;

        let categories = $(".filter-category:checked").map((_, el) => $(el).val()).get();
        let brands = $(".filter-brand:checked").map((_, el) => $(el).val()).get();
        let sizes = $(".filter-size:checked").map((_, el) => $(el).val()).get();
        let price = $("#priceRange").val();

        $.ajax({
            url: "./backend/fetch_products.php",
            method: "POST",
            data: {
                category: categories,
                brand: brands,
                size: sizes,
                price: price,
                page: page
            },
            success: function(response) {
                const data = JSON.parse(response);
                $("#product-container").html(data.products);
                $("#pagination").html(data.pagination);

                // load cart qty
                $.get("./backend/get_cart_qty.php", function(cart) {
                    $(".add-to-cart").each(function() {
                        let pid = $(this).data("id");
                        if (cart[pid]) {
                            $(this).hide();
                            $(`#qty-${pid}`).show().find(".qty-number").text(cart[pid]);
                        }
                    });
                });
            }
        });
    }


    // Price filter
    $(document).on("input", "#priceRange", function() {
        $("#priceValue").text($(this).val());
        fetchProducts(1);
    });

    // Category/Brand/Size filters
    $(document).on("change", ".filter-category, .filter-brand, .filter-size", () => fetchProducts(1));

    // Pagination
    $(document).on("click", ".page-btn", function(e) {
        e.preventDefault();
        fetchProducts($(this).data("page"));
    });


    // -----------------------------
    // CART BUTTONS (UPDATED)
    // -----------------------------

    // Add to cart
    $(document).on("click", ".add-to-cart", function() {
        let pid = $(this).data("id");

        $.post("./backend/add_to_cart.php", {
            product_id: pid,
            qty: 1
        }, function(res) {
            if (res.status === "ok") {
                fetchProducts(currentPage); // 🔥 reload product list
            }
        });
    });


    
   // Increase quantity
$(document).on("click", ".qty-plus", function() {
    let pid = $(this).data("id");
    let n = parseInt($(`#qty-${pid} .qty-number`).text());

    $.post("./backend/update_cart.php", {
        product_id: pid,
        qty: n + 1
    }, function() {
        fetchProducts(currentPage);
    });
});


    // Decrease quantity
  $(document).on("click", ".qty-minus", function() {
    let pid = $(this).data("id");
    let n   = parseInt($(`#qty-${pid} .qty-number`).text());

    let newQty = (n === 1) ? 0 : n - 1;

    $.post("./backend/update_cart.php", {
        product_id: pid,
        qty: newQty
    }, function() {
        fetchProducts(currentPage);
    });
});


    // -----------------------------
    // MOBILE FILTER POPUP
    // -----------------------------
    $(document).ready(function() {

        $(".popup-filters-content").html($(".filters").html());

        $(".filter-open-btn").click(() => {
            $(".filter-popup-overlay, .filter-popup").show();
        });

        $(".filter-close-btn, .filter-popup-overlay").click(() => {
            $(".filter-popup-overlay, .filter-popup").hide();
        });

        $(".apply-filters-btn").click(() => {
            $(".filter-popup-overlay, .filter-popup").hide();
            fetchProducts(1);
        });

        fetchProducts();
    });
</script>

<style>
    /* --------------------------
   GENERAL LAYOUT
-------------------------- */
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: #f6f7fb;
        color: #222;
    }

    .product-page {
        display: flex;
        gap: 40px;
        padding: 30px 50px;
        align-items: flex-start;
    }

    .right-section {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    /* --------------------------
   FILTERS
-------------------------- */
    .filters {
        width: 260px;
        padding: 20px;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
        height: max-content;
        position: sticky;
        top: 20px;
    }

    .filter-box {
        margin-bottom: 18px;
    }

    .filter-box h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .filter-box label {
        display: block;
        font-size: 14px;
        margin: 6px 0;
        color: #444;
    }

    .filter-box input {
        margin-right: 8px;
        vertical-align: middle;
    }

    #priceRange {
        width: 100%;
        margin: 6px 0 10px;
    }

    #priceValue {
        font-weight: 700;
    }

    /* FILTER BUTTON & POPUP (MOBILE) */
    .filter-open-btn {
        display: none;
        border: none;
        background: black;
        color: #fff;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 18px;
        margin-bottom: 10px;
    }

    .filter-popup-overlay,
    .filter-popup {
        display: none;
    }

    .filter-popup-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
    }

    .filter-popup {
        position: fixed;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        width: 90%;
        max-width: 350px;
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        z-index: 1000;
        max-height: 90%;
        overflow-y: auto;
    }

    .filter-close-btn {
        float: right;
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
    }

    .apply-filters-btn {
        width: 100%;
        padding: 12px;
        background: black;
        color: #fff;
        border: none;
        border-radius: 5px;
        margin-top: 20px;
        font-size: 18px;
        cursor: pointer;
    }

    /* --------------------------
   PRODUCTS GRID & CARDS
-------------------------- */
    .products {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }

    .product-card {
        background: #fff;
        padding: 15px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        gap: 10px;
        min-height: 380px;
    }

    .product-card img {
        width: 100%;
        height: 280px;
        object-fit: cover;
        border-radius: 10px;
    }

    .product-card h4 {
        margin: 10px 0 4px;
        font-size: 16px;
        font-weight: 600;
    }

    .product-card p {
        margin: 0;
        color: gray;
    }

    .product-card:hover {
        transform: translateY(-5px);
    }

    .add-to-cart {
        margin-top: auto;
        padding: 10px;
        background: #e53935;
        /* Red color */
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: background 0.3s ease;
    }

    .add-to-cart:hover {
        background: #d32f2f;
        /* Darker red on hover */
    }


    /* QTY BOX */
    /* QTY BOX */
    .qty-controls,
    .qty-box {
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
        display: none;
    }

    .qty-controls.show,
    .qty-box.show {
        display: flex;
    }

    .qty-controls button,
    .qty-box button {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: #000;
        color: #fff;
        font-size: 18px;
        cursor: pointer;
    }

    .qty-number,
    .qty {
        font-size: 16px;
        font-weight: bold;
    }

    /* --------------------------
   PAGINATION
-------------------------- */
    .pagination {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 40px;
        flex-wrap: wrap;
    }

    .page-btn {
        padding: 8px 14px;
        background: #fff;
        border: 1px solid #d9d9d9;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        color: #555;
        text-decoration: none;
        display: inline-block;
    }

    .page-btn:hover {
        background: #f1f1f1;
    }

    .page-btn.active {
        background: #333;
        color: #fff;
        border-color: #333;
        font-weight: bold;
    }

    

    /* --------------------------
   RESPONSIVE
-------------------------- */
    @media(max-width:992px) {
        .product-page {
            padding: 20px;
        }

        .filters {
            width: 220px;
        }
    }

    @media(max-width:768px) {
        .product-page {
            flex-direction: column;
            padding: 10px 15px;
            /* reduce side padding */
            gap: 20px;
        }

        .right-section {
            width: 100%;
        }

        .filters {
            display: none;
        }

        .filter-open-btn {
            display: block;
        }
    }

    @media(max-width:600px) {
        .products {
            grid-template-columns: 1fr;
        }

        .product-card img {
            width: 100%;
            /* full width of card */
            height: auto;
            /* keep original aspect ratio */
            max-height: 250px;
            /* optional: cap max height */
            object-fit: contain;
            /* no cropping, fit image */
            background: #f6f7fb;
            /* optional: fill empty space */
            border-radius: 10px;
        }
    }


  

</style>
<?php 
include "../config.php";

// Fetch filter data
include "../components/fetch_filter_data.php"; 
include "../components/navbar.php"; 
?>



<link rel="stylesheet" href="../assets/css/shop.css">
<link rel="stylesheet" href="../assets/css/cart.css">

<div class="product-page">

    <!-- LEFT FILTER SIDEBAR -->
    <aside class="filters">

        <div class="filter-box">
            <h3>Price</h3>
            <input type="range" id="priceRange"
                min="<?php echo $minPrice; ?>"
                max="<?php echo $maxPrice; ?>"
                value="<?php echo $maxPrice; ?>">

            <p class="price-range" id="priceValue">
                ₹<?php echo $maxPrice; ?>
            </p>
        </div>

        <hr>

        <div class="filter-box">
            <h3>Categories</h3>
            <?php foreach ($categories as $cat): ?>
                <label>
                    <input type="checkbox" class="filter-category" value="<?= $cat ?>">
                    <?= $cat ?>
                </label>
            <?php endforeach; ?>
        </div>

        <hr>

        <div class="filter-box">
            <h3>Brands</h3>
            <?php foreach ($brands as $brand): ?>
                <label>
                    <input type="checkbox" class="filter-brand" value="<?= $brand ?>">
                    <?= $brand ?>
                </label>
            <?php endforeach; ?>
        </div>

        <hr>

        <div class="filter-box">
            <h3>Size</h3>
            <?php foreach ($sizes as $size): ?>
                <label>
                    <input type="checkbox" class="filter-size" value="<?= $size ?>">
                    <?= $size ?>
                </label>
            <?php endforeach; ?>
        </div>

    </aside>

    <!-- PRODUCTS -->
    <div class="right-section">
        <section class="products" id="product-container"></section>

        <div id="pagination" class="pagination"></div>
    </div>

</div>

<?php include "../components/footer.php"; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="../assets/js/filter.js"></script>
<script src="../assets/js/cart.js"></script>

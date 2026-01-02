<?php
include "../config.php";

$category = isset($_POST['category']) ? $_POST['category'] : [];
$brand    = isset($_POST['brand']) ? $_POST['brand'] : [];
$size     = isset($_POST['size']) ? $_POST['size'] : [];
$price    = isset($_POST['price']) ? intval($_POST['price']) : 999999;
$page     = isset($_POST['page']) ? intval($_POST['page']) : 1;

$productsPerPage = 12;
$start = ($page - 1) * $productsPerPage;

// Build WHERE conditions
$conditions = [];

if (!empty($category)) {
    $catList = "'" . implode("','", $category) . "'";
    $conditions[] = "category IN ($catList)";
}

if (!empty($brand)) {
    $brandList = "'" . implode("','", $brand) . "'";
    $conditions[] = "brand IN ($brandList)";
}

if (!empty($size)) {
    $sizeList = "'" . implode("','", $size) . "'";
    $conditions[] = "size IN ($sizeList)";
}

$conditions[] = "price <= $price";

$where = (!empty($conditions)) ? "WHERE " . implode(" AND ", $conditions) : "";


// COUNT total products /////
$countQuery  = "SELECT COUNT(*) AS total FROM products $where";
$countResult = mysqli_query($conn, $countQuery);
$totalProducts = mysqli_fetch_assoc($countResult)['total'];

$totalPages = ceil($totalProducts / $productsPerPage);


// Fetch products for current page
$query = "SELECT * FROM products $where LIMIT $start, $productsPerPage";
$result = mysqli_query($conn, $query);

$productHTML = "";

if (mysqli_num_rows($result) > 0) {
    while ($p = mysqli_fetch_assoc($result)) {
      $imgPath =$p['image'];

$productHTML .= '
    <div class="product-card">
        <img src="'.$imgPath.'" alt="'.$p['name'].'">
        <h4>'.$p['name'].'</h4>
        <p>₹'.$p['price'].'</p>

        <button class="add-to-cart"
            data-id="'.$p['id'].'">
            Add to Cart
        </button>

        <div class="qty-box hidden" id="qty-'.$p['id'].'">
            <button class="qty-minus" data-id="'.$p['id'].'">-</button>
            <span class="qty-number">1</span>
            <button class="qty-plus" data-id="'.$p['id'].'">+</button>
        </div>
    </div>
';



    }
} else {
    $productHTML .= "<p style='grid-column: span 4; text-align:center;'>No products found</p>";
}

// Pagination HTML
$paginationHTML = "";

if ($totalPages > 1) {

    if ($page > 1) {
        $paginationHTML .= '<a href="#" class="page-btn" data-page="'.($page - 1).'">←</a>';
    }

    for ($i = 1; $i <= $totalPages; $i++) {
        $active = ($i == $page) ? "active" : "";
        $paginationHTML .= '<a href="#" class="page-btn '.$active.'" data-page="'.$i.'">'.$i.'</a>';
    }

    if ($page < $totalPages) {
        $paginationHTML .= '<a href="#" class="page-btn" data-page="'.($page + 1).'">→</a>';
    }
}


// Return JSON
echo json_encode([
    "products" => $productHTML,
    "pagination" => $paginationHTML
]);

?>

<?php
include "../config.php";

$search = isset($_POST['query']) ? trim($_POST['query']) : '';
$searchEscaped = mysqli_real_escape_string($conn, $search);

$sql = "SELECT * FROM products WHERE name LIKE '%$searchEscaped%' OR brand LIKE '%$searchEscaped%' LIMIT 20";
$result = mysqli_query($conn, $sql);

$html = "";
while($p = mysqli_fetch_assoc($result)) {
    $html .= '<div class="product-card">
        <img src="'.$p['image'].'" alt="'.$p['name'].'">
        <h4>'.$p['name'].'</h4>
        <p>₹'.$p['price'].'</p>
        <button class="add-to-cart" data-id="'.$p['id'].'">Add to Cart</button>
    </div>';
}

echo json_encode(['products' => $html]);

<?php
session_start();
include "../config.php";
header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','html'=>'<p>Please login</p>','total'=>0]);
    exit;
}

$user_id = intval($_SESSION['user_id']);

$sql = "SELECT c.id AS cart_id, c.product_id, c.qty, p.name, p.price, p.image
        FROM cart c JOIN products p ON p.id=c.product_id WHERE c.user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

$items = [];
$total = 0;
while($row = $res->fetch_assoc()) {
    $items[] = $row;
    $total += $row['price'] * $row['qty'];
}

$html = '';
if(!empty($items)) {
    foreach($items as $item) {
        $html .= '<div class="cart-item" data-product-id="'.$item['product_id'].'">
            <img src="'.htmlspecialchars($item['image']).'" class="cart-item-img">
            <div class="item-info">
                <h4>'.htmlspecialchars($item['name']).'</h4>
                <p class="item-price">₹'.number_format($item['price'],2).'</p>
                <div class="quantity-box">
                    <button class="qty-decrease" data-product-id="'.$item['product_id'].'">-</button>
                    <span class="qty">'.$item['qty'].'</span>
                    <button class="qty-increase" data-product-id="'.$item['product_id'].'">+</button>
                </div>
            </div>
            <button class="remove-item" data-product-id="'.$item['product_id'].'">×</button>
        </div>';
    }
} else {
    $html = '<p>Your basket is empty</p>';
}

echo json_encode(['status'=>'ok','html'=>$html,'total'=>$total]);
?>

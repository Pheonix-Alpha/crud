<?php
session_start();
include "../config.php";
header('Content-Type: application/json');

if(empty($_SESSION['user_id'])){
    echo json_encode(['status'=>'error','message'=>'Not logged in']);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$cartData = $_POST['cart'] ?? [];

if(!empty($cartData)){
    $stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, qty, price) VALUES (?, ?, ?, ?)");
    
    foreach($cartData as $item){
        $pid = intval($item['product_id']);
        $qty = intval($item['qty']);
        $price = floatval($item['price']);

        $stmt->bind_param("iiid", $user_id, $pid, $qty, $price);
        $stmt->execute();
    }

    $stmt->close();
}

echo json_encode(['status'=>'ok']);
?>

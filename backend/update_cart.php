<?php
session_start();
include "../config.php";
header('Content-Type: application/json');

$product_id = intval($_POST['product_id']);
$newQty     = intval($_POST['qty']);

if ($product_id <= 0) {
    echo json_encode(['status'=>'error']);
    exit;
}

if (!empty($_SESSION['user_id'])) {
    $user_id = intval($_SESSION['user_id']);

    if ($newQty <= 0) {
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        echo json_encode(['status'=>'removed']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE cart SET qty=?, updated_at=NOW() WHERE user_id=? AND product_id=?");
    $stmt->bind_param("iii", $newQty, $user_id, $product_id);
    $stmt->execute();

    echo json_encode(['status'=>'updated']);
    exit;
}

echo json_encode(['status'=>'error']);
?>

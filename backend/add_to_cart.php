<?php
session_start();
include "../config.php";
header('Content-Type: application/json');



if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'msg' => 'User not logged in', 'session' => $_SESSION]);
    exit;
}

$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

if ($product_id <= 0) {
    echo json_encode(['status' => 'error']);
    exit;
}

if (!empty($_SESSION['user_id'])) {

    $user_id = intval($_SESSION['user_id']);

    // Check if product already in cart
    $stmt = $conn->prepare("SELECT id FROM cart WHERE user_id=? AND product_id=?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        echo json_encode(['status' => 'exists']);
        exit;
    }

    // Insert new item
    $stmt = $conn->prepare("
        INSERT INTO cart (user_id, product_id, qty, created_at, updated_at)
        VALUES (?, ?, 1, NOW(), NOW())
    ");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();

    echo json_encode(['status' => 'ok']);
    exit;
}


/* ---------- Guest Cart ---------- */

if (!isset($_SESSION['guest_cart'])) {
    $_SESSION['guest_cart'] = [];
}

foreach ($_SESSION['guest_cart'] as $item) {
    if ($item['product_id'] == $product_id) {
        echo json_encode(['status' => 'exists']);
        exit;
    }
}

$_SESSION['guest_cart'][] = [
    'product_id' => $product_id,
    'qty' => 1
];

echo json_encode(['status' => 'ok']);
?>

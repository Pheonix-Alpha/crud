<?php
session_start();
include "../config.php";
header('Content-Type: application/json');

$product_id = $_POST['product_id'] ?? '';

if (empty($product_id)) {
    echo json_encode(['status' => 'error', 'message' => 'No product specified']);
    exit;
}

if (!empty($_SESSION['user_id'])) {
    $user_id = intval($_SESSION['user_id']);

    if ($product_id === '*') {
        // Remove all items from cart for this user
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
    } else {
        // Remove single product
        $pid = intval($product_id);
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?");
        $stmt->bind_param("ii", $user_id, $pid);
    }

    $stmt->execute();
    echo json_encode(['status' => 'ok']);
    exit;
}

// Guest cart
if (!isset($_SESSION['guest_cart'])) $_SESSION['guest_cart'] = [];

if ($product_id === '*') {
    $_SESSION['guest_cart'] = [];
} else {
    $pid = intval($product_id);
    foreach ($_SESSION['guest_cart'] as $k => $it) {
        if ($it['product_id'] === $pid) {
            unset($_SESSION['guest_cart'][$k]);
            break;
        }
    }
    $_SESSION['guest_cart'] = array_values($_SESSION['guest_cart']);
}

echo json_encode(['status' => 'ok']);

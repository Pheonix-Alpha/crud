<?php
session_start();
include "../config.php";
header("Content-Type: application/json");

$data = [];

// Logged in → DB
if (!empty($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];

    $q = mysqli_query($conn,"SELECT product_id, qty FROM cart WHERE user_id=$uid");
    while ($row = mysqli_fetch_assoc($q)) {
        $data[$row['product_id']] = $row['qty'];
    }
} 
// Guest → session
else {
    if (!empty($_SESSION['guest_cart'])) {
        foreach ($_SESSION['guest_cart'] as $item) {
            $data[$item['product_id']] = $item['qty'];
        }
    }
}

echo json_encode($data);
?>

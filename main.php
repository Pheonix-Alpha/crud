<?php
session_start();

// If user is NOT logged in → redirect to login page
if (!isset($_SESSION["user_id"])) {
    header("Location:http://localhost/crud/pages/login.php");
    exit;
}
include "components/navbar.php";
include "components/productwindow.php";
include "components/footer.php";
?>
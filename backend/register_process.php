<?php
session_start();
include "../config.php";

// Validate required fields
if (!isset($_POST["name"], $_POST["email"], $_POST["password"])) {
    $_SESSION["register_error"] = "All fields are required!";
    header("Location: ../pages/register.php");
    exit;
}

$name     = trim(mysqli_real_escape_string($conn, $_POST["name"]));
$email    = trim(mysqli_real_escape_string($conn, $_POST["email"]));
$password = trim($_POST["password"]);

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["register_error"] = "Invalid email format!";
    header("Location: ../pages/register.php");
    exit;
}

// Check if email already exists
$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' LIMIT 1");

if (mysqli_num_rows($check) > 0) {
    $_SESSION["register_error"] = "Email already exists!";
    header("Location: ../pages/register.php");
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Insert user
$query = "
    INSERT INTO users (name, email, password, role_id) 
    VALUES ('$name', '$email', '$hashedPassword', 2)
";

if (mysqli_query($conn, $query)) {
    $_SESSION["register_success"] = "Registration successful! You can now login.";
    header("Location: ../pages/login.php");
    exit;
} else {
    $_SESSION["register_error"] = "Failed to create account! Please try again.";
    header("Location: ../pages/register.php");
    exit;
}
?>

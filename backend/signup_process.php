<?php
// Include the database connection
include '../config.php';

// Get POST data
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

// Basic validation
if(empty($username) || empty($email) || empty($password)){
    echo "All fields are required!";
    exit;
}

// Name validation (letters and spaces only)
if(!preg_match("/^[a-zA-Z ]{2,}$/", $username)){
    echo "Name must be at least 2 letters and contain only letters and spaces!";
    exit;
}

// Email validation: must be valid Gmail
if(!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/@gmail\.com$/i", $email)){
    echo "Please enter a valid Gmail address!";
    exit;
}

// Password length check
if(strlen($password) < 6){
    echo "Password must be at least 6 characters!";
    exit;
}

// Check if email exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if($stmt->num_rows > 0){
    echo "Email already registered!";
    exit;
}
$stmt->close();

// Hash password
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// Insert into database
$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashed_password);

if($stmt->execute()){
    echo "Signed up successfully!";
} else {
    echo "Error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>

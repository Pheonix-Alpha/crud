<?php
session_start();
include "../config.php";

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    
      // Validate Gmail format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/@gmail\.com$/i", $email)) {
        $_SESSION["login_error"] = "Please enter a valid Gmail address!";
        header("Location:../pages/login.php");
        exit();
    }

      if (strlen($password) < 6) {
        $_SESSION["login_error"] = "Password must be at least 6 characters!";
        header("Location:../pages/login.php");
        exit();
    }

    // Fetch user
    $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user['password'])) {

            // Store user info in session
            $_SESSION["user_id"]  = $user['id'];
            $_SESSION["user_name"] = $user['name'];
            $_SESSION["user_email"] = $user['email'];
            $_SESSION["role_id"] = $user['role_id'];

            header("Location: ../main.php"); // Redirect to home or dashboard
            exit();

        } else {
            // Wrong password
            $_SESSION["login_error"] = "Incorrect password!";
            header("Location: ../pages/login.php");
            exit();
        }

    } else {
        // Email not found
        $_SESSION["login_error"] = "Email not registered!";
        header("Location:../pages/login.php");
        exit();
    }
}
?>

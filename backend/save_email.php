<?php
// Include your DB connection
include "../config.php";

if(isset($_POST['email'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);

     // Backend validation: proper email + Gmail only
    if(!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/@gmail\.com$/", $email)){
        echo "Please enter a valid Gmail address!";
        exit;
    }

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM community WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo "This email is already subscribed!";
        exit;
    }

    // Insert email
    $sql = "INSERT INTO community (email) VALUES ('$email')";
    if(mysqli_query($conn, $sql)){
        echo "Successfully subscribed!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<?php
session_start(); // REQUIRED for login_error to work
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Fashion</title>
    <link rel="stylesheet" href="../assets/css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Bigilla&display=swap" rel="stylesheet">
</head>
<body>

<div class="login-wrapper">

    <!-- LEFT IMAGE -->
    <div class="login-left">
        <img src="../images/login.png" alt="Fashion Banner">
    </div>

    <!-- RIGHT FORM -->
    <div class="login-right">

        <!-- SHOW LOGIN ERROR -->
        <?php if(isset($_SESSION["login_error"])): ?>
            <div style="color:red; text-align:center; margin-bottom:15px;">
                <?php 
                    echo $_SESSION["login_error"]; 
                    unset($_SESSION["login_error"]);
                ?>
            </div>
        <?php endif; ?>

        <h2>LOG IN</h2>
        <p>Please login to continue</p>

        <div class="form-container">

            <form action="../backend/login_process.php" method="POST">

                <div class="form-group">
                    <input type="email" name="email" placeholder="Username" required>
                </div>

                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <hr>

                <button type="submit" class="login-btn">Submit</button>

                <p class="signup-link">
                    Don’t have an account?
                    <a href="register.php">Sign Up</a>
                </p>

            </form>

        </div>

    </div><!-- login-right -->

</div><!-- login-wrapper -->

<!-- Popup container -->
<div id="loginPopup" style="position:fixed; top:20px; right:20px; padding:15px 25px; color:#fff; border-radius:8px; font-size:16px; z-index:9999; display:none;"></div>

<script>
// Frontend Gmail validation
const loginForm = document.getElementById('loginForm');
const popup = document.getElementById('loginPopup');

loginForm.addEventListener('submit', function(e){
    const email = this.email.value.trim();
    const password = this.password.value.trim();

    // Gmail format regex
    const gmailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
    if(!gmailPattern.test(email)){
        e.preventDefault();
        showPopup("Please enter a valid Gmail address!", "red");
        return;
    }

    // Password length check
    if(password.length < 6){
        e.preventDefault();
        showPopup("Password must be at least 6 characters!", "red");
        return;
    }
});

// Popup function
function showPopup(message, color) {
    popup.textContent = message;
    popup.style.backgroundColor = color;
    popup.style.display = "block";
    popup.style.opacity = "1";

    setTimeout(() => {
        popup.style.transition = "opacity 0.5s ease";
        popup.style.opacity = "0";
        setTimeout(() => popup.style.display = "none", 500);
    }, 2000);
}

// Show backend session error in popup
<?php if(isset($_SESSION["login_error"])): ?>
    showPopup("<?= $_SESSION["login_error"]; ?>", "red");
    <?php unset($_SESSION["login_error"]); ?>
<?php endif; ?>
</script>

</body>
</html>

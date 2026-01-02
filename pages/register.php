<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Fashion</title>
    <link rel="stylesheet" href="../assets/css/register.css">
    <link href="https://fonts.googleapis.com/css2?family=Bigilla&display=swap" rel="stylesheet">
</head>
<body>

<div class="register-wrapper">

    <!-- Transparent Form -->
    <div class="register-form">
        <h2>REGISTER</h2>
        <p>Create your account</p>

        <form id="registerForm" action="../backend/register_process.php" method="POST">

            <div class="form-group">
                <input type="text" name="name" placeholder="Full Name" required>
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder="Email Address" required>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required minlength="6">
            </div>

            <div class="form-group">
                <input type="password" name="confirm_password" placeholder="Confirm Password" required minlength="6">
            </div>

            <button type="submit" class="register-btn">Register</button>

            <p class="login-link">
                Already have an account?
                <a href="login.php">Login</a>
            </p>

        </form>
    </div>

</div>
<script>
const form = document.getElementById('registerForm');
const nameInput = form.name;
const emailInput = form.email;
const passwordInput = form.password;
const confirmInput = form.confirm_password;

// Utility function to show popup
function showPopup(message, color) {
    let popup = document.getElementById('popup');
    if (!popup) {
        popup = document.createElement('div');
        popup.id = 'popup';
        popup.style.position = 'fixed';
        popup.style.top = '20px';
        popup.style.right = '20px';
        popup.style.padding = '10px 20px';
        popup.style.color = '#fff';
        popup.style.borderRadius = '5px';
        popup.style.zIndex = '9999';
        popup.style.fontSize = '14px';
        popup.style.transition = 'opacity 0.5s';
        document.body.appendChild(popup);
    }

    popup.textContent = message;
    popup.style.backgroundColor = color;
    popup.style.opacity = '1';
    popup.style.display = 'block';

    setTimeout(() => {
        popup.style.opacity = '0';
        setTimeout(() => popup.style.display = 'none', 500);
    }, 2000);
}

// Validation Functions
function validateName() {
    const pattern = /^[a-zA-Z ]{2,}$/;
    if (pattern.test(nameInput.value.trim())) {
        nameInput.style.border = "2px solid green";
        return true;
    } else {
        nameInput.style.border = "2px solid red";
        showPopup("Name should be at least 2 letters (A–Z only).", "red");
        return false;
    }
}


function validateEmail() {
    const pattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
    if (pattern.test(emailInput.value.trim())) {
        emailInput.style.border = "2px solid green";
        return true;
    } else {
        emailInput.style.border = "2px solid red";
        showPopup("Only valid Gmail addresses allowed (example@gmail.com)", "red");
        return false;
    }
}


function validatePassword() {
    if (passwordInput.value.length >= 6) {
        passwordInput.style.border = "2px solid green";
        return true;
    } else {
        passwordInput.style.border = "2px solid red";
        return false;
    }
}

function validateConfirmPassword() {
    if (confirmInput.value === passwordInput.value && confirmInput.value.length >= 6) {
        confirmInput.style.border = "2px solid green";
        return true;
    } else {
        confirmInput.style.border = "2px solid red";
        return false;
    }
}

// Add real-time validation listeners
nameInput.addEventListener('input', validateName);
emailInput.addEventListener('input', validateEmail);
passwordInput.addEventListener('input', validatePassword);
confirmInput.addEventListener('input', validateConfirmPassword);

// Prevent submission unless everything is valid
form.addEventListener("submit", function (e) {
    const validName = validateName();
    const validEmail = validateEmail();
    const validPassword = validatePassword();
    const validConfirm = validateConfirmPassword();

    if (!validName || !validEmail || !validPassword || !validConfirm) {
        e.preventDefault();
        showPopup("Please fix errors before submitting!", "red");
    }
});
</script>


</body>
</html>

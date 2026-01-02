<?php
// header.php
?>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    .main-header {
        width: 100%;
        background: #ffffff;
        padding: 16px 0;
        position: sticky;
        top: 0;
        z-index: 999;
        border-bottom: 1px solid #e5e7eb;
        box-shadow: 0 1px 6px rgba(0,0,0,0.05);
    }

    .container {
        width: 90%;
        max-width: 1250px;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* LOGO SECTION */
    .left-box {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .left-box img {
        width: 42px;
        height: 42px;
        object-fit: contain;
    }

    .site-name {
        font-size: 24px;
        font-weight: 700;
        color: #111827;
        letter-spacing: 1.5px;
    }

    /* MENU DESKTOP */
    .menu {
        display: flex;
        align-items: center;
        gap: 28px;
    }

    .menu a {
        text-decoration: none;
        font-size: 16px;
        font-weight: 500;
        color: #374151;
        transition: 0.2s ease-in-out;
        padding: 8px 12px;
        border-radius: 6px;
    }

    .menu a:hover {
        background: #4F46E5;
        color: white;
        transform: translateY(-2px);
    }

    /* SIGN UP BUTTON */
    .signup-btn {
        padding: 10px 20px;
        background: #4F46E5;
        color: #ffffff !important;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.3s ease;
        box-shadow: 0 3px 10px rgba(79,70,229,0.25);
    }

    .signup-btn:hover {
        background: #4338ca;
        transform: translateY(-3px);
    }

    /* HAMBURGER ICON */
    .hamburger {
        font-size: 28px;
        cursor: pointer;
        display: none;
        user-select: none;
    }

    /* MOBILE MENU */
    .mobile-menu {
        display: none;
        flex-direction: column;
        background: #ffffff;
        padding: 18px 22px;
        border-top: 1px solid #e5e7eb;
        gap: 18px;

        transform-origin: top;
        animation: dropDown 0.3s ease forwards;
    }

    .mobile-menu a {
        font-size: 17px;
        padding: 12px;
        border-radius: 6px;
        text-decoration: none;
        color: #1f2937;
        transition: 0.2s ease;
    }

    .mobile-menu a:hover {
        background: #4F46E5;
        color: white;
    }

    @keyframes dropDown {
        0% { opacity: 0; transform: scaleY(0); }
        100% { opacity: 1; transform: scaleY(1); }
    }

    /* RESPONSIVENESS */
    @media (max-width: 768px) {
        .menu { display: none; }
        .hamburger { display: block; }
        .site-name { font-size: 22px; }
    }
</style>


<header class="main-header">
    <div class="container">

        <!-- LEFT SIDE -->
        <div class="left-box">
            <img src="Vector.png" alt="logo">
            <div class="site-name">FASHION</div>
        </div>

        <!-- MENU (Desktop) -->
        <nav class="menu">
            <a href="#hero-wrapper">Catalogue</a>
            <a href="#new-arrivals">Fashion</a>
            <a href="#">Favourite</a>
            <a href="#">Lifestyle</a>
            <a href="http://localhost/crud/pages/register.php" class="signup-btn">Sign Up</a>
        </nav>

        <!-- Hamburger -->
        <div class="hamburger" onclick="toggleMenu()">☰</div>
    </div>

    <!-- MOBILE MENU -->
    <div id="mobileMenu" class="mobile-menu">
        <a href="#hero-wrapper">Catalogue</a>
        <a href="#new-arrivals">Fashion</a>
        <a href="#">Favourite</a>
        <a href="#">Lifestyle</a>
        <a href="http://localhost/crud/pages/register.php" class="signup-btn">Sign Up</a>
    </div>
</header>

<script>
function toggleMenu() {
    const menu = document.getElementById("mobileMenu");

    if (menu.style.display === "flex") {
        menu.style.display = "none";
    } else {
        menu.style.display = "flex";
    }
}
</script>

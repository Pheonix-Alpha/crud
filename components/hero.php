<style>

/* ==============================
   HERO WRAPPER
================================= */
.hero-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
    padding: 60px 0;
    background: #ffffff;
}

/* HERO MAIN CARD */
.hero-card {
    width: 90%;
    max-width: 1250px;
    background: #F4F6F5;
    border-radius: 32px;
    padding: 55px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 50px;
    position: relative;
    overflow: hidden;
}

/* Decorative flair */
.hero-card::after {
    content: "";
    position: absolute;
    top: -40px;
    right: -40px;
    width: 220px;
    height: 220px;
    background: url('https://static.vecteezy.com/system/resources/previews/008/494/154/non_2x/white-star-shape-free-png.png');
    background-size: contain;
    background-repeat: no-repeat;
    opacity: 0.12;
}

/* ==============================
   LEFT CONTENT
================================= */
.hero-left {
    width: 50%;
    animation: fadeSlide 0.8s ease-out forwards;
}

@keyframes fadeSlide {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

.hero-title {
    font-size: 60px;
    font-weight: 900;
    line-height: 1.05;
    color: #111;
}

.highlight {
    background: #ffe66d;
    padding: 0 10px;
    box-shadow: 0px 4px 0px #e6cb5f;
}

.hero-sub {
    margin-top: 18px;
    font-size: 18px;
    color: #555;
    line-height: 1.5;
}

.hero-btn {
    margin-top: 30px;
    padding: 14px 32px;
    background: #111;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 17px;
    cursor: pointer;
    transition: 0.25s ease;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

.hero-btn:hover {
    background: #333;
    transform: translateY(-3px);
}

/* ==============================
   RIGHT IMAGE
================================= */
.hero-right {
    width: 50%;
    display: flex;
    justify-content: center;
    mix-blend-mode: multiply;
    animation: fadeImage 1s ease forwards;
}

@keyframes fadeImage {
    from { opacity: 0; transform: translateX(30px); }
    to   { opacity: 1; transform: translateX(0); }
}

.hero-right img {
    width: 100%;
    border-radius: 24px;
    object-fit: cover;
    
}

/* ==============================
   RESPONSIVE HERO
================================= */
@media (max-width: 950px) {
    .hero-card {
        flex-direction: column;
        padding: 45px 30px;
        text-align: center;
    }

    .hero-left, .hero-right {
        width: 100%;
    }

    .hero-title {
        font-size: 42px;
    }
}

/* ==============================
   BRAND STRIP
================================= */
.brand-strip {
    background: #ffe66d;
    padding: 35px 0;
    overflow: hidden;
    margin-top: 15px;
}

.brand-slider {
    width: 100%;
    overflow: hidden;
}

.brand-track {
    display: flex;
    align-items: center;
    gap: 65px;
    animation: scroll 16s linear infinite;
}

.brand-track img {
    height: 45px;
    opacity: 0.85;
    transition: 0.22s ease;
    filter: grayscale(60%);
}

.brand-track img:hover {
    opacity: 1;
    transform: scale(1.12);
    filter: grayscale(0%);
}

/* brand slider animation */
@keyframes scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

/* small screens */
@media (max-width: 850px) {
    .brand-track img {
        height: 30px;
    }
}

</style>


<!-- =============================
      HERO SECTION
============================== -->
<div class="hero-wrapper">
    <div class="hero-card">

        <!-- LEFT TEXT -->
        <div class="hero-left">
            <h1 class="hero-title">
                LET’S <br>
                EXPLORE <br>
                <span class="highlight">UNIQUE</span> <br>
                CLOTHES.
            </h1>

            <p class="hero-sub">Live for Influential and Innovative fashion!</p>

            <button class="hero-btn" onclick="window.location.href='//localhost/crud/main.php'">Shop Now</button>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="hero-right">
            <img src="image.png" alt="Fashion Image">
        </div>

    </div>
</div>


<!-- =============================
      BRAND LOGO STRIP
============================== -->
<div class="brand-strip">
    <div class="brand-slider">
        <div class="brand-track">

            <!-- Duplicate for looping -->
            <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/H%26M-Logo.svg" alt="H&M">
            <img src="https://brandeps.com/logo-download/O/Obey-logo-vector-01.svg" alt="Obey">
            <img src="https://cdn.worldvectorlogo.com/logos/shopify-2.svg" alt="Shopify">
            <img src="https://cdn.worldvectorlogo.com/logos/lacoste-logo.svg" alt="Lacoste">
            <img src="https://1000logos.net/wp-content/uploads/2017/03/Levis-Logo.png" alt="Levi's">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg" alt="Amazon">

            <!-- Duplicate again for infinite scroll -->
            <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/H%26M-Logo.svg" alt="H&M">
            <img src="https://brandeps.com/logo-download/O/Obey-logo-vector-01.svg" alt="Obey">
            <img src="https://cdn.worldvectorlogo.com/logos/shopify-2.svg" alt="Shopify">
            <img src="https://cdn.worldvectorlogo.com/logos/lacoste-logo.svg" alt="Lacoste">
            <img src="https://1000logos.net/wp-content/uploads/2017/03/Levis-Logo.png" alt="Levi's">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg" alt="Amazon">

        </div>
    </div>
</div>

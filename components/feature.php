<section class="new-arrivals">
    <h2 class="na-title">NEW ARRIVALS <span>•</span></h2>

    <div class="na-container">

        <div class="na-card">
            <img src="Rectangle 20.png" alt="">
            <h3>Hoodies & Sweetshirt</h3>
            <p>Explore Now!</p>
        </div>

        <div class="na-card">
            <img src="Rectangle 21.png" alt="">
            <h3>Coats & Parkas</h3>
            <p>Explore Now!</p>
        </div>

        <div class="na-card">
            <img src="Rectangle 22.png" alt="">
            <h3>Tees & T-Shirt</h3>
            <p>Explore Now!</p>
        </div>

    </div>
</section>
<section class="payday-sale">
    <div class="sale-card">
        <img src="star 6.png" class="star star1" alt="star">
        <img src="star 6.png" class="star star2" alt="star">
        <img src="star 6.png" class="star star3" alt="star">
        <img src="star 6.png" class="star star4" alt="star">
        <img src="star 6.png" class="star star5" alt="star">
        <img src="star 6.png" class="star star6" alt="star">
        <div class="sale-image">
            <img src="image 12.png" alt="Sale Image">
            <!-- Star overlays -->

        </div>
        <div class="sale-text">
            <h2><span class="highlight">PAYDAY</span><br> SALE NOW</h2>
            <p class="sale-offer">Spend minimal $100 get 30% off</p>
            <p class="voucher">Voucher code for your next purchase</p>
            <p class="date"><b>1 Sep - 10 Dec 2025</b></p>
            <p class="terms">*Terms & Conditions apply</p>
            <button onclick="window.location.href='//localhost/crud/main.php'">SHOP NOW</button>
        </div>
    </div>
</section>

<style>
    .payday-sale {
        width: 100%;
        padding: 50px 20px;
        display: flex;
        justify-content: center;
    }

    .sale-card {
        display: flex;
        justify-content: center;
        background-color: #f5d547ff;
        /* yellow */
        border-radius: 12px;
        overflow: hidden;
        padding: 0 20px;

        width: 100%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        position: relative;
    }

    .sale-image {
        position: relative;
        max-width: 600px;
        width: 100%;

    }

    .sale-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Star overlay styles */
    .star {
        position: absolute;
        width: 33px;
        height: 33px;
        z-index: 10;
    }

    .star1 {
        top: 35px;
        left: 35px;
    }

    .star2 {
        top: 50px;
        left: 120px;
    }

    .star3 {
        top: 150px;
        left: 60px;
    }

    .star4 {
        top: 140px;
        right: 60px;
    }

    .star5 {
        top: 40px;
        right: 50px;
    }

    .star6 {
        top: 30px;
        right: 170px;
    }

    .sale-text {
        padding: 40px 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .sale-text h2 {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .sale-text .sale-offer {
        font-size: 20px;
        margin-bottom: 10px;
    }

    .sale-text .voucher,
    .sale-text .date,
    .sale-text .terms {
        font-size: 14px;
        margin-bottom: 6px;
    }

    .sale-text button {
        margin-top: 20px;
        padding: 12px 30px;
        background-color: #000;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .sale-text button:hover {
        background-color: #333;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sale-card {
            flex-direction: column;
        }

        .sale-image img {
            max-width: 100%;
            height: 250px;
        }

        .sale-text {
            padding: 20px;
            text-align: center;
        }
    }
</style>


<style>
    .new-arrivals {
        width: 100%;
        padding: 50px 80px;
    }

    .na-title {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 30px;
    }

    .na-title span {
        color: #f6d400;
        /* yellow highlight */
    }

    .na-container {
        display: flex;
        gap: 40px;
        justify-content: center;
    }

    .na-card {
        width: 260px;
        /* 🔥 FIXES IMAGE BEING TOO LARGE */
        display: flex;
        flex-direction: column;
    }

    .na-card img {
        width: 100%;
        height: 330px;
        /* 🔥 FIXED HEIGHT */
        object-fit: cover;
        /* 🔥 prevents stretching */
        border-radius: 12px;
    }

    .na-card h3 {
        font-size: 16px;
        margin-top: 12px;
    }

    .na-card p {
        color: gray;
        font-size: 13px;
        margin-top: 4px;
    }

    .highlight {
        background: white;
        padding: 4px 10px;
        font-weight: 900;
        position: relative;
        display: inline-block;
        z-index: 1;
    }

    /* Create diagonal edges */
    .highlight:before,
    .highlight:after {
        content: "";
        position: absolute;
        top: 0;
        width: 12px;
        height: 100%;
        background: white;
        z-index: -1;
        transform: skewX(-20deg);
    }

    .highlight:before {
        left: -6px;
    }

    .highlight:after {
        right: -6px;
    }
</style>
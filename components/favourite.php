<section class="young-favourite">
    <h2 class="yf-title">Young's Favourite <span>•</span></h2>

    <div class="yf-container">

        <!-- Card 1 -->
        <div class="yf-card">
            <img src="Rectangle 50.png" alt="Trending on Instagram">
            <div class="yf-card-info">
                <p>Trending on Instagram <span>→</span></p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="yf-card">
            <img src="Rectangle 49.png" alt="All Under $40">
            <div class="yf-card-info">
                <p>All Under $40 <span>→</span></p>
            </div>
        </div>

    </div>
</section>

<style>
.young-favourite {
    width: 100%;
    padding: 50px 20px;
}

.yf-title {
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 30px;
}

.yf-title span {
    color: #f6d400;
}

.yf-container {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
    justify-content: center;
}

.yf-card {
    position: relative;
    width: 300px;
    overflow: hidden;
    border-radius: 12px;
    cursor: pointer;
    transition: transform 0.3s;
}

.yf-card img {
    width: 100%;
    height: 350px;
    object-fit: cover;
    transition: transform 0.3s;
}

.yf-card-info {
    position: absolute;
    bottom: 20px;
    left: 20px;
    color: #fff;
    background-color: rgba(0,0,0,0.5);
    padding: 10px 15px;
    border-radius: 8px;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.yf-card-info span {
    font-size: 18px;
}

/* Card hover effect */
.yf-card:hover img {
    transform: scale(1.05);
}

/* Responsive */
@media (max-width: 768px) {
    .yf-container {
        flex-direction: column;
        align-items: center;
    }
    .yf-card {
        width: 90%;
    }
}
</style>

<footer class="site-footer">
    <div class="footer-container">

        <!-- About / Social -->
        <div class="footer-column">
            <h3>FASHION</h3>
            <p>Complete your style with awesome clothes from us.</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

        <!-- Company Links -->
        <div class="footer-column">
            <h3>Company</h3>
            <ul>
                <li><a href="#">About</a></li>
                <li><a href="#">Share Location</a></li>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">Careers</a></li>
            </ul>
        </div>

        <!-- Quick Links -->
        <div class="footer-column">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="#">Orders Tracking</a></li>
                <li><a href="#">Size Guide</a></li>
                <li><a href="#">FAQs</a></li>
            </ul>
        </div>

        <!-- Legal -->
        <div class="footer-column">
            <h3>Legal</h3>
            <ul>
                <li><a href="#">Terms & Conditions</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2025 FASHION. All rights reserved.</p>
    </div>
</footer>

<!-- Include Font Awesome (put this once in <head>) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* Footer Base */
.site-footer {
    background-color: #111;
    color: #fff;
    padding: 60px 20px 20px;
    font-family: Arial, sans-serif;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    gap: 40px;
    max-width: 1200px;
    margin: 0 auto;
    flex-wrap: wrap;
}

.footer-column {
    flex: 1 1 200px;
    min-width: 180px;
}

.footer-column h3 {
    font-size: 18px;
    margin-bottom: 15px;
    font-weight: 700;
    color: #fff;
}

.footer-column p {
    font-size: 14px;
    line-height: 1.6;
    color: #ccc;
}

.footer-column ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-column ul li {
    margin-bottom: 8px;
}

.footer-column ul li a {
    text-decoration: none;
    color: #ccc;
    font-size: 14px;
    transition: color 0.3s;
}

.footer-column ul li a:hover {
    color: #f6d400;
}

.social-icons {
    margin-top: 15px;
    display: flex;
    gap: 15px;
}

.social-icons a {
    color: #f6d400; /* yellow */
    font-size: 18px;
    transition: color 0.3s;
}

.social-icons a:hover {
    color: #fff;
}

.footer-bottom {
    text-align: center;
    margin-top: 40px;
    font-size: 13px;
    color: #888;
}

/* Responsive for small screens */
@media (max-width: 768px) {
    .footer-container {
        flex-wrap: wrap;
        gap: 20px;
    }

    .footer-column {
        flex: 1 1 calc(50% - 20px); /* two columns per row */
        min-width: auto;
    }

    .footer-column h3 {
        font-size: 16px; /* slightly smaller */
    }

    .footer-column p,
    .footer-column ul li a {
        font-size: 13px; /* slightly smaller text */
    }

    .social-icons a {
        font-size: 16px;
    }
}

@media (max-width: 480px) {
    .footer-column {
        flex: 1 1 100%; /* stack columns on very small screens */
    }
}


</style>

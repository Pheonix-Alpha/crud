
<!-- Newsletter / Promo Section -->
<section class="newsletter">
    <div class="newsletter-container">
        <h2>JOIN SHOPPING COMMUNITY TO GET MONTHLY PROMO</h2>
        <p>Type your email down below and be young wild generation</p>
        <form class="newsletter-form">
            <input type="email" placeholder="Add your email here" required>
            <button type="submit">SEND</button>
        </form>
        <div class="newsletter-message" style="margin-top:10px;"></div>
    </div>
</section>


<script>
const form = document.querySelector(".newsletter-form");

form.addEventListener("submit", async function(e) {
    e.preventDefault();

    const emailInput = this.querySelector("input[type='email']");
    const email = emailInput.value.trim();

    // Frontend validation
    const gmailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
    if (!gmailPattern.test(email)) {
        showPopup("Please enter a valid Gmail address!", "red");
        return;
    }

    try {
        const res = await fetch("backend/save_email.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "email=" + encodeURIComponent(email)
        });
        const data = await res.text();
        const color = data.includes("Successfully") ? "green" : "red";
        showPopup(data, color);
        if (color === "green") form.reset();
    } catch (err) {
        showPopup("Something went wrong!", "red");
        console.error(err);
    }
});

// Popup function
function showPopup(message, color) {
    const popup = document.createElement("div");
    popup.textContent = message;
    popup.style.position = "fixed";
    popup.style.top = "20px";
    popup.style.right = "20px";
    popup.style.padding = "15px 25px";
    popup.style.borderRadius = "8px";
    popup.style.fontSize = "16px";
    popup.style.zIndex = 9999;
    popup.style.color = "#fff";
    popup.style.backgroundColor = color;
    popup.style.boxShadow = "0 4px 8px rgba(0,0,0,0.2)";
    popup.style.transition = "opacity 0.5s ease";

    document.body.appendChild(popup);

    setTimeout(() => {
        popup.style.opacity = "0";
        setTimeout(() => popup.remove(), 500);
    }, 2000);
}

</script>





<style>
.newsletter {
    width: 100%;
    background-color: #f6d400; /* bright yellow */
    padding: 50px 20px;
    text-align: center;
}

.newsletter-container h2 {
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 15px;
    color: #000;
}

.newsletter-container p {
    font-size: 16px;
    margin-bottom: 25px;
    color: #000;
}

.newsletter-form {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
}

.newsletter-form input {
    padding: 12px 20px;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    flex: 1 1 300px;
    max-width: 400px;
}

.newsletter-form button {
    padding: 12px 25px;
    font-size: 16px;
    font-weight: 700;
    border: none;
    border-radius: 8px;
    background-color: #000;
    color: #fff;
    cursor: pointer;
    transition: all 0.3s ease;
}

.newsletter-form button:hover {
    background-color: #333;
}

/* Responsive */
@media (max-width: 500px) {
    .newsletter-form {
        flex-direction: column;
    }
    .newsletter-form input, .newsletter-form button {
        width: 100%;
        max-width: none;
    }
}
</style>

<?php
// Start session if not already started
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>The Grand Palate - Restaurant Management System</title>
<link rel="stylesheet" href="style.css">
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    /* Header */
    header {
        background: #8B0000;
        color: white;
        padding: 20px 0;
    }
    header h1 {
        text-align: center;
        margin: 0;
    }
    nav ul {
        list-style: none;
        display: flex;
        justify-content: center;
        padding: 0;
        margin: 0;
    }
    nav ul li {
        margin: 0 15px;
    }
    nav ul li a {
        color: white;
        text-decoration: none;
        font-weight: bold;
        transition: color 0.3s ease;
    }
    nav ul li a:hover {
        color: #FFD700;
    }

    /* Slideshow Banner */
    .slideshow-container {
        position: relative;
        max-width: 100%;
        height: 500px;
        overflow: hidden;
    }
    .slide {
        display: none;
        height: 500px;
        background-size: cover;
        background-position: center;
        position: absolute;
        width: 100%;
        animation: fade 1.5s ease-in-out;
    }
    @keyframes fade {
        from { opacity: 0.4; }
        to { opacity: 1; }
    }
    .hero-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: white;
        background: rgba(0,0,0,0.5);
        padding: 20px;
        border-radius: 10px;
    }
    .hero-text h2 {
        font-size: 48px;
        margin-bottom: 10px;
    }
    .btn {
        background: #FFD700;
        padding: 12px 25px;
        border-radius: 5px;
        color: black;
        font-weight: bold;
        text-decoration: none;
        transition: background 0.3s ease;
    }
    .btn:hover {
        background: #ffcc00;
    }

    /* Section styling */
    .section {
        padding: 50px 20px;
        max-width: 1200px;
        margin: auto;
    }
    .section h2 {
        text-align: center;
        margin-bottom: 30px;
        font-size: 32px;
        color: #8B0000;
    }

    /* About Us */
    .about-section {
        text-align: center;
        background: #fff7f0;
        padding: 40px;
        border-radius: 10px;
    }

    /* Featured Dishes */
    .featured-section {
        background: #fdfdfd;
    }
    .menu-items {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    .menu-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .menu-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .menu-card h3 {
        margin: 15px;
    }
    .menu-card p {
        margin: 0 15px 15px;
    }
    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    /* Customer Reviews */
    .reviews-section {
        background: #f9f9f9;
        padding: 30px;
        border-radius: 10px;
    }
    .review {
        margin-bottom: 20px;
        font-style: italic;
    }

    /* Contact Us */
    .contact-section {
        text-align: center;
    }
    iframe {
        width: 100%;
        height: 250px;
        border: none;
        border-radius: 10px;
    }

    /* Footer */
    footer {
        background: #8B0000;
        color: white;
        padding: 15px 0;
        text-align: center;
    }
</style>
</head>
<body>

<header>
    <h1>🍽️ The Grand Palate</h1>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="table_booking.php">Book Table</a></li>
            <li><a href="Gallery.php">Gallery</a></li>
            <li><a href="order.php">Order Online</a></li>
            <li><a href="admin_login.php">Admin</a></li>
        </ul>
    </nav>
</header>

<!-- Slideshow Hero Banner -->
<div class="slideshow-container">
    <div class="slide" style="background-image: url('images/pic1.jpg');"></div>
    <div class="slide" style="background-image: url('images/pic2.jpg');"></div>
    <div class="slide" style="background-image: url('images/pic3.jpg');"></div>
    <div class="hero-text">
        <h2>Welcome to The Grand Palate</h2>
        <p>Rooted in Flavor. 
           Rich in stories.</p>
        <a href="menu.php" class="btn">View Menu</a>
    </div>
</div>

<!-- About Us -->
<div class="section about-section">
    <h2>About Us</h2>
    <p>At The Grand Palate, we believe in serving happiness on a plate. From traditional delicacies to modern fusion dishes, every bite is crafted with love, fresh ingredients, and a passion for food.</p>
</div>

<!-- Featured Dishes -->
<div class="section featured-section">
    <h2>Featured Dishes</h2>
    <div class="menu-items">
        <div class="menu-card">
            <img src="https://img.freepik.com/premium-photo/freshly-italian-pizza-with-mozzarella-cheese-slice_729149-151517.jpg" alt="Pizza">
            <h3>Italian Cheese Pizza</h3>
            <p>Freshly baked pizza topped with creamy mozzarella and herbs</p>
        </div>
        <div class="menu-card">
            <img src="https://recipes.net/wp-content/uploads/2021/10/the-best-grilled-bbq-burger-recipe.jpg" alt="Burger">
            <h3>Classic Burger</h3>
            <p>Juicy grilled patty served with fresh lettuce & cheese</p>
        </div>
        <div class="menu-card">
            <img src="https://static.vecteezy.com/system/resources/previews/049/180/867/non_2x/creamy-alfredo-pasta-bowl-with-shaved-parmesan-free-photo.jpg" alt="Pasta">
            <h3>Creamy Alfredo Pasta</h3>
            <p>Rich, creamy pasta with parmesan and garlic seasoning</p>
        </div>
    </div>
</div>

<!-- Customer Reviews -->
<div class="section reviews-section">
    <h2>Customer Reviews</h2>
    <div class="review">"Absolutely delicious! The best dining experience in town." – Priya S.</div>
    <div class="review">"Quick service, friendly staff, and mouth-watering dishes." – Rajesh K.</div>
    <div class="review">"The pasta was creamy perfection, will definitely come again!" – Anjali M.</div>
</div>

<!-- Contact Us -->
<div class="section contact-section">
    <h2>Contact Us</h2>
    <p>Email: contact@grandpalate.com | Phone: +91 98765 43210</p>
    <p>Devegowda Circle, Mysuru, Karnataka</p>
    <iframe src="https://maps.google.com/maps?q=mysore&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
</div>

<!-- Footer -->
<footer>
    <p>&copy; <?php echo date("Y"); ?> The Grand Palate. All rights reserved.</p>
</footer>


<!-- Slideshow Script -->
<script>
    let slideIndex = 0;
    showSlides();
    function showSlides() {
        let slides = document.getElementsByClassName("slide");
        for (let i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) { slideIndex = 1 }
        slides[slideIndex - 1].style.display = "block";
        setTimeout(showSlides, 4000);
    }
</script>

</body>
</html>

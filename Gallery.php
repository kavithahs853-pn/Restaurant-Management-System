<?php
// In future: fetch image data from DB
$gallery_items = [
    ["src" => "images/restaurant_exterior.jpg", "alt" => "Exterior"],
    ["src" => "images/dining_hall.jpg", "alt" => "Dining hall"],
    ["src" => "images/gardenseating.jpg", "alt" => "Garden seating"],
    ["src" => "images/candle_light_dinner.jpg", "alt" => "Candle light dinner"],
    ["src" => "images/reception_counter.jpg", "alt" => "Reception counter"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - The Grand Palate</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="gallery.css">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo">
            <h1>🍽️ The Grand Palate</h1>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="table_booking.php">Book Table</a></li>
                <li><a href="order.php">Order Online</a></li>
                <li><a href="gallery.php" class="active">Gallery</a></li>
                <li><a href="admin_login.php">Admin</a></li>
            </ul>
        </nav>
    </header>

    <!-- Gallery Section -->
    <section class="gallery-container">
        <h2>Our Gallery</h2>
        <div class="gallery-grid">
            <?php foreach($gallery_items as $item): ?>
                <div class="gallery-card">
                    <img src="<?php echo $item['src']; ?>" alt="<?php echo $item['alt']; ?>">
                    <p><?php echo $item['alt']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> The Grand Palate. All rights reserved.</p>
    </footer>

</body>
</html>

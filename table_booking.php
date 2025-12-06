<?php
include 'db.php';

$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $date   = $_POST['date'];
    $time   = $_POST['time'];
    $guests = $_POST['guests'];

    $stmt = $conn->prepare("INSERT INTO bookings (name, email, phone, `date`, `time`, guests) VALUES (?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("❌ SQL Error: " . $conn->error);
    }

    $stmt->bind_param("sssssi", $name, $email, $phone, $date, $time, $guests);

    if ($stmt->execute()) {
        $success_message = "✅ Booking successful!";
    } else {
        $error_message = "❌ Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Table - Restaurant</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="table_booking.css">
</head>
<body>

<header>
    <div class="logo">
        <h1>🍽️ The Grand Palate</h1>
    </div>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="table_booking.php" class="active">Book Table</a></li>
            <li><a href="Gallery.php">Gallery</a></li>
            <li><a href="order.php">Order Online</a></li>
            <li><a href="admin_login.php">Admin</a></li>
        </ul>
    </nav>
</header>

<section class="booking-container">
    <h2>Reserve Your Table</h2>

    <?php if (!empty($success_message)): ?>
        <p class="success"><?= $success_message; ?></p>
    <?php endif; ?>
    <?php if (!empty($error_message)): ?>
        <p class="error"><?= $error_message; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" required>

        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" required>

        <label for="phone">Phone Number</label>
        <input type="tel" name="phone" id="phone" required>

        <label for="date">Booking Date</label>
        <input type="date" name="date" id="date" required>

        <label for="time">Booking Time</label>
        <input type="time" name="time" id="time" required>

        <label for="guests">Number of Guests</label>
        <input type="number" name="guests" id="guests" min="1" max="20" required>

        <!-- ✅ Fix: add name="submit" -->
        <button type="submit" name="submit" class="btn">Book Now</button>
    </form>
</section>

<footer>
    <p>&copy; <?= date("Y"); ?> The Grand Palate. All rights reserved.</p>
</footer>

</body>
</html>

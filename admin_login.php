<?php
session_start();

// In future: connect to database
$error_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // Temporary credentials for testing
    if ($username === "admin" && $password === "12345") {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php"); // Redirect to dashboard
        exit();
    } else {
        $error_message = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - The Grand Palate</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_login.css">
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
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="admin_login.php" class="active">Admin</a></li>
            </ul>
        </nav>
    </header>

    <!-- Login Form -->
    <section class="login-container">
        <h2>Admin Login</h2>

        <?php if (!empty($error_message)): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" placeholder="Enter username" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter password" required>

            <button type="submit" class="btn">Login</button>
        </form>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> My Restaurant. All rights reserved.</p>
    </footer>

</body>
</html>

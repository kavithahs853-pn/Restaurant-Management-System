<?php
include("db.php");
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        $success = "✅ Registration successful! <a href='login.php'>Login here</a>";
    } else {
        $error = "❌ Username already exists!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Registration</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: url('images/restaurant_bg.jpg') no-repeat center center/cover;
        margin: 0; padding: 0;
    }
    .register-container {
        width: 350px;
        margin: 120px auto;
        background: rgba(0,0,0,0.7);
        padding: 30px;
        border-radius: 15px;
        color: #fff;
        box-shadow: 0 0 15px rgba(0,0,0,0.5);
    }
    h2 { text-align: center; margin-bottom: 20px; }
    input[type=text], input[type=email], input[type=password] {
        width: 100%; padding: 12px; margin: 8px 0 15px;
        border: none; border-radius: 8px;
    }
    button {
        width: 100%; padding: 12px;
        background: #4CAF50; color: white; font-size: 16px;
        border: none; border-radius: 8px; cursor: pointer;
    }
    button:hover { background: #388E3C; }
    .error { color: #ffb3b3; text-align: center; }
    .success { color: #b3ffb3; text-align: center; }
</style>
</head>
<body>
<div class="register-container">
    <h2>📝 Create Account</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <?php if($success) echo "<p class='success'>$success</p>"; ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Choose Username" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Create Password" required>
        <button type="submit">Register</button>
    </form>
</div>
</body>
</html>

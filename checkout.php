<?php
session_start();
include 'db.php'; // Database connection




// Redirect if cart is empty
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: menu.php");
    exit();
}

// Handle order submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = $_POST['name'];
    $customer_phone = $_POST['phone'];
    $customer_address = $_POST['address'];
    $total = 0;

    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] ;
    }

    // Insert order into orders table
    $sql = "INSERT INTO orders (customer_name, customer_phone, customer_address, total_amount) 
            VALUES ('$customer_name', '$customer_phone', '$customer_address', '$total')";
    mysqli_query($conn, $sql);

    // Get last inserted order ID
    $order_id = mysqli_insert_id($conn);

    // Insert each order item
    foreach ($_SESSION['cart'] as $item) {
        $item_name = $item['name'];
        $item_price = $item['price'];
        $item_qty = $item['quantity'];
        mysqli_query($conn, "INSERT INTO order_items (order_id, item_name, price, quantity) 
                             VALUES ('$order_id', '$item_name', '$item_price', '$item_qty')");
    }

    // Clear cart
    unset($_SESSION['cart']);

    echo "<script>alert('Order placed successfully!'); window.location='menu.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout - The Grand Palate</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-container {
            width: 80%;
            margin: auto;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        form input, form textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
        }
        .btn {
            background: green;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: darkgreen;
        }
    </style>
</head>
<body>

<header>
    <h1>Checkout</h1>
</header>

<div class="checkout-container">
    <h2>Your Order</h2>
    <table>
        <tr>
            <th>Item</th>
            <th>Price (₹)</th>
            <th>Quantity</th>
            <th>Subtotal (₹)</th>
        </tr>
        <?php 
        $total = 0;
        foreach ($_SESSION['cart'] as $item): 
            $subtotal = $item['price'];
            $total += $subtotal;
        ?>
        <tr>
            <td><?= $item['name'] ?></td>
            <td><?= $item['price'] ?></td>

            <td><?= $subtotal ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="3">Total</th>
            <th>₹<?= $total ?></th>
        </tr>
    </table>

    <h2>Customer Details</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <textarea name="address" placeholder="Delivery Address" required></textarea>
        <button type="submit" class="btn">Place Order</button>
    </form>
</div>

</body>
</html>

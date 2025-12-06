<?php
include("db_connect.php");

if(isset($_GET['order'])){
    $order_number = $_GET['order'];
    $query = "SELECT * FROM orders WHERE order_number='$order_number'";
    $result = mysqli_query($conn, $query);
    $order = mysqli_fetch_assoc($result);

    if($order){
        echo "<form method='POST' style='font-family:Arial; padding:20px;'>
                <h2>Modify Order #{$order['order_number']}</h2>
                <label>Customer Name:</label><br>
                <input type='text' name='customer_name' value='{$order['customer_name']}'><br><br>
                <label>Items:</label><br>
                <textarea name='items' rows='3'>{$order['items']}</textarea><br><br>
                <label>Total Amount (₹):</label><br>
                <input type='number' name='total_amount' value='{$order['total_amount']}'><br><br>
                <input type='hidden' name='order_number' value='{$order['order_number']}'>
                <button type='submit' name='update_order'>Update Order</button>
              </form>";
    } else {
        echo "Order not found!";
    }
}

if(isset($_POST['update_order'])){
    $order_number = $_POST['order_number'];
    $name = $_POST['customer_name'];
    $items = $_POST['items'];
    $total = $_POST['total_amount'];

    $update = "UPDATE orders SET customer_name='$name', items='$items', total_amount='$total' WHERE order_number='$order_number'";
    if(mysqli_query($conn, $update)){
        echo "<p style='padding:20px; font-family:Arial;'>✅ Order <strong>$order_number</strong> updated successfully!</p>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

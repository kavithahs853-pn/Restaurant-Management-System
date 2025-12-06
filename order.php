<?php
include("db_connect.php"); // your DB connection file

if(isset($_POST['place_order'])){
    $customer_name = $_POST['customer_name'];
    $items = implode(", ", $_POST['items']); // assuming checkboxes or multiple selects
    $total_amount = $_POST['total_amount'];

    // Generate order number
    $query = "SELECT order_number FROM orders ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    $last_order = mysqli_fetch_assoc($result);

    if($last_order){
        $last_num = intval(substr($last_order['order_number'], 3)) + 1;
    } else {
        $last_num = 1001;
    }
    $order_number = "ORD" . $last_num;

    // Insert order
    $insert = "INSERT INTO orders (order_number, customer_name, items, total_amount)
               VALUES ('$order_number', '$customer_name', '$items', '$total_amount')";
    if(mysqli_query($conn, $insert)){
        echo "<div style='padding:20px; font-family:Arial;'>";
        echo "<h2>✅ Order Placed Successfully!</h2>";
        echo "<p><strong>Order Number:</strong> $order_number</p>";
        echo "<p><strong>Name:</strong> $customer_name</p>";
        echo "<p><strong>Items:</strong> $items</p>";
        echo "<p><strong>Total:</strong> ₹$total_amount</p>";

        // 🍽️ Human-like smart suggestions
        echo "<hr><h3>Suggestions for you 🍴</h3>";
        if(stripos($items, 'Pizza') !== false){
            echo "<p>How about adding a <strong>cold drink</strong> or <strong>garlic bread</strong> with your pizza?</p>";
        } elseif(stripos($items, 'Burger') !== false){
            echo "<p>Maybe a <strong>fries combo</strong> would make it more filling!</p>";
        } elseif(stripos($items, 'Biryani') !== false){
            echo "<p>Add a <strong>raita</strong> or <strong>dessert</strong> for a complete meal experience.</p>";
        } else {
            echo "<p>Would you like to try our <strong>Chef's Specials</strong> next time?</p>";
        }

        echo "<br><a href='modify_order.php?order=$order_number' style='color:blue;'>Modify your order</a>";
        echo "</div>";
    } else {
        echo "Error placing order: " . mysqli_error($conn);
    }
}
?>
<form method="POST" action="place_order.php" style="font-family:Arial; padding:20px;">
  <h2>Place Your Order 🍽️</h2>
  <label>Name:</label><br>
  <input type="text" name="customer_name" required><br><br>

  <label>Select Items:</label><br>
  <input type="checkbox" name="items[]" value="Pizza"> Pizza<br>
  <input type="checkbox" name="items[]" value="Burger"> Burger<br>
  <input type="checkbox" name="items[]" value="Biryani"> Biryani<br>
  <input type="checkbox" name="items[]" value="Pasta"> Pasta<br><br>

  <label>Total Amount (₹):</label><br>
  <input type="number" name="total_amount" required><br><br>

  <button type="submit" name="place_order">Place Order</button>
</form>

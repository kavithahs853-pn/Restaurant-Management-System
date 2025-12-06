<?php
session_start();
include 'db.php';

// Only admin can access
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Flash messages
if (!isset($_SESSION['flash_msg'])) {
    $_SESSION['flash_msg'] = '';
}

// Allowed statuses
$allowed_order_statuses   = ['Received','Preparing','Delivered'];
$allowed_booking_statuses = ['Pending','Accepted','Rejected'];

// ✅ Handle updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Update Order Status ---
    if (isset($_POST['order_id'], $_POST['order_status'])) {
        $order_id = (int) $_POST['order_id'];
        $order_status = trim($_POST['order_status']);

        if (in_array($order_status, $allowed_order_statuses, true) && $order_id > 0) {
            $stmt = $conn->prepare("UPDATE orders SET status=? WHERE order_id=?");
            if ($stmt) {
                $stmt->bind_param("si", $order_status, $order_id);
                $stmt->execute();
                $stmt->close();
                $_SESSION['flash_msg'] = "✅ Order #{$order_id} updated to {$order_status}.";
            }
        }
    }

    // --- Update Booking Status ---
    if (isset($_POST['booking_id'], $_POST['booking_status'])) {
        $booking_id = (int) $_POST['booking_id'];
        $booking_status = trim($_POST['booking_status']);

        if (in_array($booking_status, $allowed_booking_statuses, true) && $booking_id > 0) {
            $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE booking_id=?");
            if ($stmt) {
                $stmt->bind_param("si", $booking_status, $booking_id);
                $stmt->execute();
                $stmt->close();
                $_SESSION['flash_msg'] = "✅ Booking #{$booking_id} updated to {$booking_status}.";
            }
        }
    }

    // Refresh
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ✅ Stats
$order_count   = $conn->query("SELECT COUNT(*) AS c FROM orders")->fetch_assoc()['c'] ?? 0;
$booking_count = $conn->query("SELECT COUNT(*) AS c FROM bookings")->fetch_assoc()['c'] ?? 0;

// ✅ Fetch orders
$orders = [];
$res = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $orders[] = $row;
    }
}

// ✅ Fetch bookings
$bookings = [];
$res = $conn->query("SELECT * FROM bookings ORDER BY date ASC, time ASC");
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $bookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - The Grand Palate</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f9; margin:0; padding:0; }
        header { background:#333; color:#fff; padding:15px 20px; display:flex; justify-content:space-between; }
        header h1 { margin:0; font-size:20px; }
        nav a { color:#fff; margin-left:15px; text-decoration:none; }
        nav a:hover { text-decoration:underline; }
        .container { max-width:1200px; margin:20px auto; padding:0 20px; }
        .flash { background:#dff0d8; color:#3c763d; padding:10px; margin-bottom:15px; border-radius:5px; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th,td { border:1px solid #ddd; padding:8px; text-align:left; }
        th { background:#f0f0f0; }
        form { margin:0; }
        select,button { padding:5px; }
        .status-pending { color:#e67e22; font-weight:bold; }
        .status-accepted { color:#27ae60; font-weight:bold; }
        .status-rejected { color:#e74c3c; font-weight:bold; }
        .status-received { color:#3498db; font-weight:bold; }
        .status-preparing { color:#f39c12; font-weight:bold; }
        .status-delivered { color:#27ae60; font-weight:bold; }
    </style>
</head>
<body>
<header>
    <h1>🍽️ The Grand Palate - Admin Dashboard</h1>
    <nav>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</h2>

    <?php if (!empty($_SESSION['flash_msg'])): ?>
        <div class="flash"><?php echo $_SESSION['flash_msg']; $_SESSION['flash_msg']=''; ?></div>
    <?php endif; ?>

    <h3>📊 Stats</h3>
    <p>Total Orders: <strong><?php echo $order_count; ?></strong></p>
    <p>Total Bookings: <strong><?php echo $booking_count; ?></strong></p>

    <!-- ✅ Orders -->
    <h3>🛒 Orders</h3>
    <table>
        <tr><th>ID</th><th>Customer</th><th>Phone</th><th>Address</th><th>Total</th><th>Date</th><th>Status</th><th>Update</th></tr>
        <?php if ($orders): foreach ($orders as $o): ?>
        <tr>
            <td><?php echo (int)$o['order_id']; ?></td>
            <td><?php echo htmlspecialchars($o['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($o['customer_phone']); ?></td>
            <td><?php echo htmlspecialchars($o['customer_address']); ?></td>
            <td>$<?php echo number_format($o['total_amount'],2); ?></td>
            <td><?php echo htmlspecialchars($o['order_date']); ?></td>
            <td class="status-<?php echo strtolower($o['status']); ?>"><?php echo htmlspecialchars($o['status']); ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="order_id" value="<?php echo (int)$o['order_id']; ?>">
                    <select name="order_status">
                        <option value="Received"  <?php if($o['status']=="Received") echo "selected"; ?>>Received</option>
                        <option value="Preparing" <?php if($o['status']=="Preparing") echo "selected"; ?>>Preparing</option>
                        <option value="Delivered" <?php if($o['status']=="Delivered") echo "selected"; ?>>Delivered</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="8">No orders found.</td></tr>
        <?php endif; ?>
    </table>

    <!-- ✅ Bookings -->
    <h3>📅 Bookings</h3>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Guests</th><th>Date</th><th>Time</th><th>Status</th><th>Update</th></tr>
        <?php if ($bookings): foreach ($bookings as $b): ?>
        <tr>
            <td><?php echo (int)$b['booking_id']; ?></td>
            <td><?php echo htmlspecialchars($b['name']); ?></td>
            <td><?php echo htmlspecialchars($b['email']); ?></td>
            <td><?php echo htmlspecialchars($b['phone']); ?></td>
            <td><?php echo (int)$b['guests']; ?></td>
            <td><?php echo htmlspecialchars($b['date']); ?></td>
            <td><?php echo htmlspecialchars($b['time']); ?></td>
            <td class="status-<?php echo strtolower($b['status']); ?>"><?php echo htmlspecialchars($b['status']); ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="booking_id" value="<?php echo (int)$b['booking_id']; ?>">
                    <select name="booking_status">
                        <option value="Pending"  <?php if($b['status']=="Pending") echo "selected"; ?>>Pending</option>
                        <option value="Accepted" <?php if($b['status']=="Accepted") echo "selected"; ?>>Accepted</option>
                        <option value="Rejected" <?php if($b['status']=="Rejected") echo "selected"; ?>>Rejected</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="9">No bookings found.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>

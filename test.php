<?php
session_start();
include 'db.php';

// Protect page - only for logged-in admins
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// --- Handle Updates ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_order'])) {
        $id = intval($_POST['id']);
        $status = $_POST['status'];

        $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("si", $status, $id);
            $stmt->execute();
            $stmt->close();
        } else {
            die("SQL Error (orders): " . $conn->error);
        }
    }

    if (isset($_POST['update_booking'])) {
        $id = intval($_POST['id']);
        $status = $_POST['status'];

        $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("si", $status, $id);
            $stmt->execute();
            $stmt->close();
        } else {
            die("SQL Error (bookings): " . $conn->error);
        }
    }

    header("Location: test.php"); // Refresh after update
    exit();
}


// --- Fetch Counts ---
$order_count = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$booking_count = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];

// --- Fetch Orders ---
$orders = [];
$order_result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
if ($order_result && $order_result->num_rows > 0) {
    while ($row = $order_result->fetch_assoc()) {
        $orders[] = $row;
    }
}

// --- Fetch Bookings ---
$bookings = [];
$booking_result = $conn->query("SELECT * FROM bookings ORDER BY date ASC, time ASC");
if ($booking_result && $booking_result->num_rows > 0) {
    while ($row = $booking_result->fetch_assoc()) {
        $bookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Test Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_dashboard.css">
    <style>
        .stats-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 30px;
        }
        .stat-card {
            background: #fff;
            padding: 20px 40px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h2 { margin: 0; font-size: 2.5rem; color: #333; }
        .stat-card p { margin: 8px 0 0; font-size: 1.2rem; color: #777; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; background: #fff; }
        table th, table td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        table th { background: #f4f4f4; }
        form select, form button { padding: 5px; }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">
            <h1>🍽️ The Grand Palate - Admin Test</h1>
        </div>
        <nav>
            <ul>
                <li><a href="test.php" class="active">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <!-- Dashboard Content -->
    <section class="dashboard-container">
        <h2>Welcome, <?php echo $_SESSION['admin']; ?>!</h2>

        <!-- ✅ Summary Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <h2><?php echo $order_count; ?></h2>
                <p>Total Orders</p>
            </div>
            <div class="stat-card">
                <h2><?php echo $booking_count; ?></h2>
                <p>Total Bookings</p>
            </div>
        </div>

        <!-- ✅ Orders Section -->
        <div class="dashboard-section">
            <h3>Customer Orders</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?php echo $order['id']; ?></td>
                            <td><?php echo $order['customer_name']; ?></td>
                            <td><?php echo $order['item']; ?></td>
                            <td><?php echo $order['quantity']; ?></td>
                            <td><?php echo $order['status']; ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
                                    <select name="status">
                                        <option value="Received" <?php if($order['status']=="Received") echo "selected"; ?>>Order Received</option>
                                        <option value="Preparing" <?php if($order['status']=="Preparing") echo "selected"; ?>>Preparing in Kitchen</option>
                                        <option value="Delivered" <?php if($order['status']=="Delivered") echo "selected"; ?>>Delivered</option>
                                    </select>
                                    <button type="submit" name="update_order">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">No orders found.</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <!-- ✅ Table Bookings Section -->
        <div class="dashboard-section">
            <h3>Table Bookings</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Guests</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
                <?php if (!empty($bookings)): ?>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo $booking['id']; ?></td>
                            <td><?php echo $booking['name']; ?></td>
                            <td><?php echo $booking['guests']; ?></td>
                            <td><?php echo $booking['date']; ?></td>
                            <td><?php echo $booking['time']; ?></td>
                            <td><?php echo $booking['status']; ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                                    <select name="status">
                                        <option value="Pending" <?php if($booking['status']=="Pending") echo "selected"; ?>>Pending</option>
                                        <option value="Accepted" <?php if($booking['status']=="Accepted") echo "selected"; ?>>Accepted</option>
                                        <option value="Rejected" <?php if($booking['status']=="Rejected") echo "selected"; ?>>Rejected</option>
                                    </select>
                                    <button type="submit" name="update_booking">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7">No bookings found.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> The Grand Palate. Admin Dashboard.</p>
    </footer>
</body>
</html>

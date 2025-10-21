<?php
include 'dbconnect.php';

// Approve order action
if (isset($_GET['approve_id'])) {
    $approve_id = mysqli_real_escape_string($conn, $_GET['approve_id']);
    $update = "UPDATE orders SET status = 'Approved' WHERE id = '$approve_id'";
    if (mysqli_query($conn, $update)) {
        echo "<script>
            alert('Order approved successfully!');
            window.location.href='view_orders.php?user_id=" . ($_GET['user_id'] ?? '') . "';
        </script>";
        exit;
    } else {
        echo "<script>alert('Failed to approve order.');</script>";
    }
}

// Check if a valid user_id is provided
if (!isset($_GET['user_id'])) {
    echo "<p>Invalid user.</p>";
    exit;
}

$user_id = mysqli_real_escape_string($conn, $_GET['user_id']);

// Fetch user name
$userQuery = "SELECT full_name FROM users WHERE id = '$user_id'";
$userResult = mysqli_query($conn, $userQuery);
$userRow = mysqli_fetch_assoc($userResult);
$userName = $userRow ? htmlspecialchars($userRow['full_name']) : 'Unknown User';

// Fetch the user's orders
$query = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY order_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>View Orders</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:20px; }
.container { max-width:1200px; margin:auto; }
h2 { color:#333; }
.user-info { background:#fff; padding:15px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); margin-bottom:20px; }
table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
th, td { padding:10px; text-align:left; border-bottom:1px solid #ddd; }
th { background:black; color:white; }
img { border-radius:6px; }
.approve-btn { background:green; color:white; padding:6px 10px; border-radius:6px; text-decoration:none; }
.approved-text { color:gray; font-weight:bold; }
.status-pending { color:orange; font-weight:bold; }
.status-approved { color:green; font-weight:bold; }
</style>
</head>
<body>

<div class="container">
    <div class="user-info">
        <h2>Customer Information</h2>
        <p><strong>Name:</strong> <?= $userName ?></p>
        <?php
        // Get address and mode_of_purchasing from last order if available
        $lastOrder = mysqli_fetch_assoc(mysqli_query($conn, "SELECT address, mode_of_purchasing FROM orders WHERE user_id='$user_id' ORDER BY order_date DESC LIMIT 1"));
        $address = $lastOrder['address'] ?? 'N/A';
        $mode = $lastOrder['mode_of_purchasing'] ?? 'N/A';
        ?>
        <p><strong>Address:</strong> <?= htmlspecialchars($address) ?></p>
        <p><strong>Mode of Purchase:</strong> <?= htmlspecialchars($mode) ?></p>
    </div>

<?php
if (mysqli_num_rows($result) > 0) {
    echo "<table>
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Product</th>
                <th>Image</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Size</th>
                <th>Total</th>
                <th>Status</th>
                <th>Order Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>";

    while ($row = mysqli_fetch_assoc($result)) {
        $total = $row['price'] * $row['quantity'];
        $statusClass = strtolower($row['status']) === 'pending' ? 'status-pending' : 'status-approved';

        echo "<tr>
          <td>{$row['id']}</td>
          <td>{$row['product_name']}</td>
          <td><img src='{$row['product_image']}' width='50'></td>
          <td>₱" . number_format($row['price'], 2) . "</td>
          <td>{$row['quantity']}</td>
          <td>{$row['size']}</td>
          <td>₱" . number_format($total, 2) . "</td>
          <td class='$statusClass'>{$row['status']}</td>
          <td>" . date('Y-m-d H:i', strtotime($row['order_date'])) . "</td>";

        if (strtolower($row['status']) === 'pending') {
            echo "<td><a href='view_orders.php?approve_id={$row['id']}&user_id={$user_id}' 
                       onclick=\"return confirm('Are you sure you want to approve this order?');\" 
                       class='approve-btn'>Approve</a></td>";
        } else {
            echo "<td class='approved-text'>Approved</td>";
        }

        echo "</tr>";
    }

    echo "</tbody></table>";

} else {
    echo "<p>No orders found for this user.</p>";
}
?>

</div>
</body>
</html>

<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'dbconnect.php';

// --- SUMMARY CALCULATIONS ---
$totalSalesQuery = "SELECT SUM(price * quantity) AS total_sales FROM orders";
$totalSalesResult = mysqli_query($conn, $totalSalesQuery);
$totalSales = $totalSalesResult && mysqli_num_rows($totalSalesResult) > 0
    ? mysqli_fetch_assoc($totalSalesResult)['total_sales']
    : 0;

$today = date("Y-m-d");
$newOrdersTodayQuery = "SELECT COUNT(*) AS new_orders_today FROM orders WHERE DATE(order_date) = '$today'";
$newOrdersTodayResult = mysqli_query($conn, $newOrdersTodayQuery);
$newOrdersToday = $newOrdersTodayResult && mysqli_num_rows($newOrdersTodayResult) > 0
    ? mysqli_fetch_assoc($newOrdersTodayResult)['new_orders_today']
    : 0;

$startOfWeek = date("Y-m-d", strtotime("monday this week"));
$endOfWeek = date("Y-m-d", strtotime("sunday this week"));
$newOrdersThisWeekQuery = "SELECT COUNT(*) AS new_orders_this_week FROM orders WHERE DATE(order_date) BETWEEN '$startOfWeek' AND '$endOfWeek'";
$newOrdersThisWeekResult = mysqli_query($conn, $newOrdersThisWeekQuery);
$newOrdersThisWeek = $newOrdersThisWeekResult && mysqli_num_rows($newOrdersThisWeekResult) > 0
    ? mysqli_fetch_assoc($newOrdersThisWeekResult)['new_orders_this_week']
    : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Orders</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body {
  font-family: 'Poppins', sans-serif;
  background: #f4f5f9;
  margin: 0;
}
.navbar {
  background: linear-gradient(to right, #343a40, #212529);
  color: pink;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 30px;
}
.navbar a { color: #ddd; margin-left: 15px; text-decoration: none; }
.navbar a:hover { color: #ffc107; }
.main-content { padding: 40px; }
.dashboard-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align:center; }
table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; margin-top: 30px; }
th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
th { background-color: #343a40; color: white; }
tr:nth-child(even) { background: #f9f9f9; }

/* View Modal */
.modal {
  display: none; 
  position: fixed; 
  z-index: 999; 
  left: 0; top: 0;
  width: 100%; height: 100%;
  background-color: rgba(0,0,0,0.4);
  justify-content: center; align-items: center;
}
.modal-content {
  background: white;
  border-radius: 10px;
  padding: 20px;
  width: 90%; max-width: 800px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.3);
  max-height: 80vh; overflow-y: auto;
}
.close {
  float: right; font-size: 24px; cursor: pointer;
}
.view-btn {
  padding: 6px 12px; 
  background: #007bff; 
  color: white; 
  border: none; 
  border-radius: 6px; 
  cursor: pointer;
}
.view-btn:hover { background: #0056b3; }
</style>
</head>

<body>
<header class="navbar">
  <div>
    <i class="fas fa-crown" style="color:#ffc107;"></i> 
    <strong>ShoeMeRoyalty Admin</strong>
  </div>
  <div>
    <a href="admin.php"><i class="fas fa-box-open"></i> Products</a>
    <a href="users.php"><i class="fas fa-users"></i> Users</a>
    <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
    <a href="login.html"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</header>

<main class="main-content">
  <h2>Order Management</h2>
  <div style="display:flex; gap:20px; flex-wrap:wrap;">
    <div class="dashboard-card" style="flex:1; background:lightgreen;">
      <h3>Total Sales</h3>
      <p>₱<?= number_format($totalSales, 2); ?></p>
    </div>
    <div class="dashboard-card" style="flex:1; background:lightsalmon;">
      <h3>New Orders Today</h3>
      <p><?= $newOrdersToday; ?></p>
    </div>
    <div class="dashboard-card" style="flex:1; background:lightblue;">
      <h3>New Orders This Week</h3>
      <p><?= $newOrdersThisWeek; ?></p>
    </div>
  </div>

  <h3 style="margin-top:40px;">User Order Summary</h3>
  <table>
    <thead>
      <tr>
        <th>User ID</th>
        <th>Name</th>
        <th>Orders Count</th>
        <th>Total Amount</th>
        <th>Latest Order</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
<?php
// ✅ Updated query: includes the user's name from the users table
$userQuery = "
    SELECT 
        u.id AS user_id, 
        u.full_name AS user_name, 
        COUNT(o.id) AS orders_count, 
        SUM(o.price * o.quantity) AS total_spent, 
        MAX(o.order_date) AS latest_order
    FROM orders o
    JOIN users u ON o.user_id = u.id
    GROUP BY u.id, u.full_name
    ORDER BY latest_order DESC
";

$userResult = mysqli_query($conn, $userQuery);

if ($userResult && mysqli_num_rows($userResult) > 0) {
    while ($user = mysqli_fetch_assoc($userResult)) {
        echo "<tr>
          <td>{$user['user_id']}</td>
          <td>" . htmlspecialchars($user['user_name']) . "</td>
          <td>{$user['orders_count']}</td>
          <td>₱" . number_format($user['total_spent'], 2) . "</td>
          <td>" . date('Y-m-d H:i', strtotime($user['latest_order'])) . "</td>
          <td><button class='view-btn' onclick='viewOrders(\"{$user['user_id']}\")'>View</button></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No orders found.</td></tr>";
}
?>
    </tbody>
  </table>

</main>

<!-- Modal -->
<div id="orderModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <h3>User Orders</h3>
    <div id="orderDetails"></div>
  </div>
</div>

<script>
function viewOrders(userId) {
  const modal = document.getElementById('orderModal');
  const details = document.getElementById('orderDetails');
  modal.style.display = 'flex';
  details.innerHTML = '<p>Loading...</p>';

  fetch('view_orders.php?user_id=' + userId)
    .then(response => response.text())
    .then(data => { details.innerHTML = data; })
    .catch(err => { details.innerHTML = '<p>Error loading orders.</p>'; });
}
function closeModal() {
  document.getElementById('orderModal').style.display = 'none';
}
window.onclick = function(event) {
  const modal = document.getElementById('orderModal');
  if (event.target == modal) modal.style.display = 'none';
}
</script>
</body>
</html>

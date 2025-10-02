<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'dbconnect.php';

// Calculate Total Sales
$totalSalesQuery = "SELECT SUM(price * quantity) AS total_sales FROM orders";
$totalSalesResult = mysqli_query($conn, $totalSalesQuery);
$totalSales = 0;
if ($totalSalesResult && mysqli_num_rows($totalSalesResult) > 0) {
    $row = mysqli_fetch_assoc($totalSalesResult);
    $totalSales = $row['total_sales'];
}

// Calculate New Orders Today
$today = date("Y-m-d");
$newOrdersTodayQuery = "SELECT COUNT(*) AS new_orders_today FROM orders WHERE DATE(order_date) = '$today'";
$newOrdersTodayResult = mysqli_query($conn, $newOrdersTodayQuery);
$newOrdersToday = 0;
if ($newOrdersTodayResult && mysqli_num_rows($newOrdersTodayResult) > 0) {
    $row = mysqli_fetch_assoc($newOrdersTodayResult);
    $newOrdersToday = $row['new_orders_today'];
}

// Calculate New Orders This Week
$startOfWeek = date("Y-m-d", strtotime("monday this week"));
$endOfWeek = date("Y-m-d", strtotime("sunday this week"));
$newOrdersThisWeekQuery = "SELECT COUNT(*) AS new_orders_this_week FROM orders WHERE DATE(order_date) BETWEEN '$startOfWeek' AND '$endOfWeek'";
$newOrdersThisWeekResult = mysqli_query($conn, $newOrdersThisWeekQuery);
$newOrdersThisWeek = 0;
if ($newOrdersThisWeekResult && mysqli_num_rows($newOrdersThisWeekResult) > 0) {
    $row = mysqli_fetch_assoc($newOrdersThisWeekResult);
    $newOrdersThisWeek = $row['new_orders_this_week'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin - Orders</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<style>
.total-sales-card {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    padding: 25px;
    margin-bottom: 30px;
    text-align: center;
}

.total-sales-card h3 {
    color: #343a40;
    margin-bottom: 10px;
    font-size: 20px;
}

.total-sales-card p {
    font-size: 28px;
    font-weight: bold;
    color: #28a745; /* Green color for sales */
    margin: 0;
}

.dashboard-card {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    padding: 25px;
    margin-bottom: 30px;
    text-align: center;
}

.dashboard-card h3 {
    color: #343a40;
    margin-bottom: 10px;
    font-size: 20px;
}

.dashboard-card p {
    font-size: 24px;
    font-weight: bold;
    color: #007bff;
    margin: 0;
}

body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #f4f5f9;
}

/* Navbar */
.navbar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 60px;
    background: linear-gradient(to right, #343a40, #212529);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 30px;
    z-index: 1000;
    color: pink;
}

.navbar-left {
    display: flex;
    align-items: center;
    width: 100%;
    justify-content: space-between;
}

.logo-icon {
    font-size: 24px;
    color: #ffc107;
    margin-right: 10px;
}

.brand-name {
    font-size: 18px;
    font-weight: bold;
}

.navbar-links {
    display: flex;
    align-items: center;
}

.navbar-links a {
    display: flex;
    align-items: center;
    color: #ddd;
    margin-left: 20px;
    text-decoration: none;
    font-size: 15px;
    transition: color 0.3s ease;
}

.navbar-links a i {
    margin-right: 8px;
    min-width: 18px;
    text-align: center;
}

.navbar-links a:hover,
.navbar-links a.active {
    color: #ffc107;
}

/* Hamburger */
.hamburger {
    display: none;
    font-size: 26px;
    cursor: pointer;
    margin-left: 20px;
    color: white;
}

/* Main content */
.main-content {
    margin-top: 80px;
    padding: 40px;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);
    border-radius: 8px;
    overflow: hidden;
}

th, td {
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

th {
    background-color: #343a40;
    color: white;
    text-transform: uppercase;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

/* Responsive */
@media (max-width: 768px) {
    .navbar {
        flex-wrap: wrap;
        padding: 15px;
    }

    .navbar-left {
        width: 100%;
        justify-content: space-between;
    }

    .hamburger {
        display: block;
    }

    .navbar-links {
        display: none;
        flex-direction: column;
        width: 100%;
        margin-top: 10px;
    }

    .logo-icon {
        font-size: 24px;
        color: #ffc107;
        margin-right: 10px;
    }

    .navbar-links.show {
        display: flex;
    }

    .navbar-links a {
        padding: 12px;
        text-align: left;
        border-top: 1px solid #444;
        margin-left: 0;
    }

    .main-content {
        padding: 20px;
    }

    table th, table td {
        font-size: 12px;
        padding: 8px;
    }
}
</style>
<script>
function toggleMenu() {
    const navLinks = document.querySelector('.navbar-links');
    navLinks.classList.toggle('show');
}
</script>
</head>
<body>

<header class="navbar">
    <div class="navbar-left">
        <div style="display:flex; align-items:center;">
            <i class="fas fa-crown logo-icon"></i>
            <div class="brand-name">ShoeMeRoyalty Admin</div>
        </div>
        <i class="fas fa-bars hamburger" onclick="toggleMenu()"></i>
    </div>
    <nav class="navbar-links">
        <a href="admin.php"><i class="fas fa-box-open"></i> Products</a>
        <a href="users.php"><i class="fas fa-users"></i> Users</a>
        <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
        <a href="login.html"><i class="fas fa-users"></i> Logout</a>
    </nav>
</header>

<main class="main-content">
    <h2>Order Management</h2>
     <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: space-around;">
        <div class="dashboard-card" style="background: lightgreen;">
            <h3>Total Sales</h3>
            <p>₱<?php echo number_format($totalSales, 2); ?></p>
        </div>
        <div class="dashboard-card" style="background: lightsalmon;">
            <h3>New Orders Today</h3>
            <p><?php echo $newOrdersToday; ?></p>
        </div>
        <div class="dashboard-card" style="background: lightblue;">
            <h3>New Orders This Week</h3>
            <p><?php echo $newOrdersThisWeek; ?></p>
        </div>
    </div>
    <form method="GET" style="margin: 20px 0; display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
    <label for="search" style="font-weight: bold;">Search by User ID:</label>
    <input type="text" name="search" id="search" placeholder="Enter User ID" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" 
           style="padding: 10px; border-radius: 6px; border: 1px solid #ccc; font-size: 14px; width: 200px;" />
    <button type="submit" style="padding: 10px 16px; background-color: #343a40; color: white; border: none; border-radius: 6px; cursor: pointer;">Search</button>
    <a href="orders.php" style="margin-left: 10px; text-decoration:none; color:#007bff;">Reset</a>
</form>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <p style="color:green; font-weight:bold;">Order deleted successfully.</p>
<?php endif; ?>
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'shipped'): ?>
    <p style="color:green; font-weight:bold;">Order marked as shipped successfully.</p>
<?php endif; ?>

<?php
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchQuery = "";

if ($search !== '') {
    $search = mysqli_real_escape_string($conn, $search);
    $searchQuery = "WHERE user_id LIKE '%$search%'";
}

$result = mysqli_query($conn, "SELECT id, user_id, product_name, product_image, price, quantity, size, order_date, status FROM orders $searchQuery ORDER BY user_id, order_date DESC");


$currentUser = null;


if(mysqli_num_rows($result) > 0) {
    echo '<div style="display:flex; flex-direction:column; gap:40px;">';

    while ($order = mysqli_fetch_assoc($result)) {
        $userId = htmlspecialchars($order['user_id']);
        $status = htmlspecialchars($order['status']);
        $isPending = strtolower($status) === 'pending';
        $total = $order['price'] * $order['quantity'];

        // If this is a new user, start a new section
        if ($userId !== $currentUser) {
            // Close previous table if exists
            if ($currentUser !== null) {
                echo '</tbody></table>';
            }

            // New user section
            echo '<h3 style="margin-top:40px;">User ID: ' . $userId . '</h3>';
            echo '<table>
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
                <tbody>';

            $currentUser = $userId;
        }

        echo '<tr>
            <td>'.htmlspecialchars($order['id']).'</td>
            <td>'.htmlspecialchars($order['product_name']).'</td>
            <td><img src="'.htmlspecialchars($order['product_image']).'" alt="Product Image" style="width:50px;height:auto;border-radius:6px;" /></td>
            <td>₱'.number_format($order['price'], 2).'</td>
            <td>'.htmlspecialchars($order['quantity']).'</td>
            <td>'.htmlspecialchars($order['size']).'</td>
            <td>₱'.number_format($total, 2).'</td>
            <td style="font-weight:bold;color:'.($isPending ? 'orange' : 'green').'">'.$status.'</td>
            <td>'.htmlspecialchars(date("Y-m-d H:i", strtotime($order['order_date']))).'</td>
            <td>';
        
        if ($isPending) {
            echo '<a href="approve.php?id='.$order['id'].'" onclick="return confirm(\'Approve this order?\');" style="color:green; text-decoration:none; margin-right:10px;"><i class="fas fa-check"></i> Approve</a><br>';
        }

        echo '<a href="delete_order.php?id='.$order['id'].'" onclick="return confirm(\'Are you sure you want to delete this order?\');" style="color:#dc3545; text-decoration:none;"><i class="fas fa-trash-alt"></i> Delete</a>
            </td>
          </tr>';
    }

    // Close last table
    echo '</tbody></table>';
    echo '</div>';
} else {
    echo '<p>No orders found.</p>';
}

?>

</main>

</body>
</html>

<?php
session_start();
include 'dbconnect.php';

if (!isset($_SESSION['user_id'])) {
    echo "<p style='color: red; font-weight: bold;'>Please log in to see your orders.</p>";
    exit();
}

$userId = $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE user_id = ? AND status = 'Shipped' ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();


    if ($result->num_rows > 0) {
    echo '<div style="width:100%; overflow-x:auto; -webkit-overflow-scrolling: touch;">';
    echo '<table style="
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        
    ">';

    echo '<thead>
             <tr style="white-space:nowrap; background-color:black; color:#fff;">
                <th style="padding: 12px;">Product</th>
                <th style="padding: 12px;">Name</th>
                <th style="padding: 12px;">Quantity</th>
                <th style="padding: 12px;">Total Price</th>
                <th style="padding: 12px;">Status</th>
                <th style="padding: 12px;">Order Date</th>
            </tr>
          </thead><tbody style="white-space:nowrap;">';

    while ($order = $result->fetch_assoc()) {
    echo '<tr style="border-bottom: 1px solid #ddd;">';
    echo '<td style="padding: 10px;"><img src="' . htmlspecialchars($order['product_image']) . '" alt="Product Image" style="width: 60px; height: auto; border-radius: 8px; object-fit: cover;"></td>';
    echo '<td style="padding: 10px;">' . htmlspecialchars($order['product_name']) . '</td>';
    echo '<td style="padding: 10px;">' . htmlspecialchars($order['quantity']) . '</td>';
    echo '<td style="padding: 10px; font-weight: bold; color: #333;">₱' . number_format($order['price'], 2) . '</td>';
    echo '<td style="padding: 10px; text-transform: capitalize;">' . htmlspecialchars($order['status']) . '</td>';
    echo '<td style="padding: 10px;">' . htmlspecialchars(date('M d, Y', strtotime($order['order_date']))) . '</td>';
    echo '</tr>';

     if (strtolower($order['status']) === 'shipped') {
        echo '<td style="padding:10px;">
                <form action="update_status.php" method="post" onsubmit="return confirm(\'Confirm you received this order?\')">
                  <input type="hidden" name="order_id" value="' . htmlspecialchars($order['id']) . '">
                  <input type="hidden" name="new_status" value="received">
                  <button type="submit" style="
                    padding:6px 12px;
                    background:black;
                    color:#fff;
                    border:none;
                    border-radius:4px;
                    cursor:pointer;
                  ">
                    Received
                  </button>
                </form>
              </td>';
    } else {
        echo '<td style="padding:10px; color:#888;">—</td>';
    }

    echo '</tr>';

}


    echo '</tbody></table>';
    echo '</div>';
} else {
    echo '<p style="font-family: Arial, sans-serif; font-size: 16px; color: #555;">No approved orders found.</p>';
}
?>

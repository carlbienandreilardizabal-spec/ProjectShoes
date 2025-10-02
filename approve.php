<?php
include 'dbconnect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("UPDATE orders SET status = 'Shipped' WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: orders.php?msg=approved");
        exit;
    } else {
        echo "Failed to approve order.";
    }
} else {
    echo "Invalid request.";
}
?>

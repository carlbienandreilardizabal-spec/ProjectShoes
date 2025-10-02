<?php
session_start();
include 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['order_id'], $_POST['new_status'])
) {
    $orderId   = intval($_POST['order_id']);
    $newStatus = mysqli_real_escape_string($conn, $_POST['new_status']);

    // Optionally verify this user owns that order:
    $userId = $_SESSION['user_id'];
    $check = $conn->prepare("SELECT id FROM orders WHERE id=? AND user_id=?");
    $check->bind_param("ii", $orderId, $userId);
    $check->execute();
    if ($check->get_result()->num_rows === 0) {
        die("Invalid order.");
    }

    // Update status
    $update = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $update->bind_param("si", $newStatus, $orderId);
    if ($update->execute()) {
        header("Location: products.php?msg=received"); // or wherever
        exit;
    } else {
        echo "Failed to update status.";
    }
} else {
    echo "Invalid request.";
}

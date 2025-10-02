<?php
include 'dbconnect.php';

if (isset($_GET['id'])) {
    $order_id = intval($_GET['id']);

    // Perform delete query
    $delete = mysqli_query($conn, "DELETE FROM orders WHERE id = $order_id");

    if ($delete) {
        // Redirect back to orders.php with a message (optional)
        header("Location: orders.php?msg=deleted");
        exit;
    } else {
        echo "Error deleting order: " . mysqli_error($conn);
    }
} else {
    echo "No order ID specified.";
}
?>

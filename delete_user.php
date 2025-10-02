<?php
include 'dbconnect.php';

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // You may want to add logic here to prevent deletion of admin accounts, etc.

    $delete = mysqli_query($conn, "DELETE FROM users WHERE id = $user_id");

    if ($delete) {
        // Redirect back to users page with optional message
        header("Location: users.php?msg=deleted");
        exit;
    } else {
        echo "Error deleting user: " . mysqli_error($conn);
    }
} else {
    echo "No user ID specified.";
}
?>

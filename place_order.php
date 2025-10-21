<?php
session_start();
include 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION['user_id'] ?? 0;
    $address = $_POST['address'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $mode_of_purchasing = $_POST['mode_of_purchasing'] ?? 'N/A';

    // Get cart data
    $cart_data = $_POST['cart_data'] ?? '';
    $cart = $cart_data ? json_decode($cart_data, true) : ($_SESSION['cart'] ?? []);

    if (empty($cart)) {
        echo "<script>alert('No items in cart.'); window.location.href='products.php';</script>";
        exit;
    }

    $query = "INSERT INTO orders 
              (user_id, product_name, product_image, price, quantity, size, address, contact, mode_of_purchasing, status)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    foreach ($cart as $item) {
        $product_name = $item['name'] ?? '';
        $product_image = $item['img'] ?? '';
        $price = floatval(preg_replace('/[₱,]/', '', $item['price'] ?? 0));
        $quantity = intval($item['quantity'] ?? 1);
        $size = $item['size'] ?? '';

        $stmt->bind_param(
            "issdissss",
            $user_id,
            $product_name,
            $product_image,
            $price,
            $quantity,
            $size,
            $address,
            $contact,
            $mode_of_purchasing
        );

        $stmt->execute();
    }

    // Clear cart
    unset($_SESSION['cart']);
    echo "<script>alert('Order placed successfully!'); window.location.href='products.php';</script>";
    exit;

} else {
    header("Location: payment.php");
    exit;
}
?>

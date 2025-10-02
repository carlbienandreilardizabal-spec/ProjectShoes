<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
$conn = new mysqli("localhost", "root", "", "shop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

// Prepare the insert statement
$stmt = $conn->prepare("INSERT INTO orders (user_id, product_name, product_image, price, quantity, size, order_date)
                        VALUES (?, ?, ?, ?, ?, ?, NOW())");

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]);
    exit;
}

// Bind parameters: i = int, s = string, d = double
$stmt->bind_param("issdis", $user_id, $name, $image, $price, $quantity, $size);

// Loop through the cart items
foreach ($data as $item) {
    // Validate required fields
    if (!isset($item['name'], $item['price'], $item['img'])) {
        continue; // Skip incomplete items
    }

    // Clean and bind values
    $name = $item['name'];
    $price = floatval(str_replace(['₱', ','], '', $item['price']));
    $image = $item['img'];
    $quantity = intval($item['quantity'] ?? 1);
    $size = $item['size'] ?? 'N/A';

    // Execute the statement
    if (!$stmt->execute()) {
        echo json_encode(["status" => "error", "message" => $stmt->error]);
        exit;
    }
}

echo json_encode(["status" => "success"]);

$stmt->close();
$conn->close();
?>

<?php
session_start();
$conn = new mysqli("localhost", "root", "", "shop");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => "error", "message" => "You must be logged in."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$name = $conn->real_escape_string($data['name']);
$price = floatval($data['price']);
$quantity = intval($data['quantity']);
$image = $conn->real_escape_string($data['image']);

$sql = "INSERT INTO cart (user_id, name, price, quantity, image) 
        VALUES ($user_id, '$name', $price, $quantity, '$image')";

if ($conn->query($sql)) {
    echo json_encode(["status" => "success", "message" => "Added to cart"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add to cart"]);
}
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'dbconnect.php'; // make sure this file defines $conn

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $rating     = intval($_POST['rating'] ?? 0);

    if ($product_id > 0 && $rating >= 1 && $rating <= 5) {
        $sql = "SELECT review_stars, review_count FROM products WHERE id = $product_id";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();

            $old_average = $row['review_stars'];
            $old_count   = $row['review_count'];

            if (is_null($old_average) || $old_count == 0) {
                $new_average = $rating;
                $new_count   = 1;
            } else {
                $new_count   = $old_count + 1;
                $new_average = ($old_average * $old_count + $rating) / $new_count;
            }

            $update = "UPDATE products 
                       SET review_stars = $new_average, review_count = $new_count 
                       WHERE id = $product_id";

            if ($conn->query($update) === TRUE) {
                echo json_encode([
                    'success' => true,
                    'average' => round($new_average, 1),
                    'count'   => $new_count
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'error' => 'Database update failed: ' . $conn->error
                ]);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Product not found']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid product or rating']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>

<?php
require 'db.php';
session_start();

$product_id = $_POST['product_id'] ?? 0;
$rating     = $_POST['rating'] ?? 0;

// nếu có login
$user_id = $_SESSION['user_id'] ?? null;

if ($product_id <= 0 || $rating < 1 || $rating > 5) {
    echo json_encode(['error' => 'Dữ liệu không hợp lệ']);
    exit;
}

// Nếu 1 user chỉ được đánh giá 1 lần → update
if ($user_id) {
    $check = $conn->prepare(
        "SELECT id FROM ratings WHERE product_id=? AND user_id=?"
    );
    $check->bind_param("ii", $product_id, $user_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $stmt = $conn->prepare(
            "UPDATE ratings 
             SET rating=?, created_at=NOW() 
             WHERE product_id=? AND user_id=?"
        );
        $stmt->bind_param("iii", $rating, $product_id, $user_id);
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO ratings (product_id, rating, user_id)
             VALUES (?, ?, ?)"
        );
        $stmt->bind_param("iii", $product_id, $rating, $user_id);
    }
} else {
    // không có user → cứ insert
    $stmt = $conn->prepare(
        "INSERT INTO ratings (product_id, rating)
         VALUES (?, ?)"
    );
    $stmt->bind_param("ii", $product_id, $rating);
}

$stmt->execute();

echo json_encode(['success' => true]);

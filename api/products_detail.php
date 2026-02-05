<?php
require 'db.php';

$product_id = $_GET['id'] ?? 0;

if ($product_id <= 0) {
    echo json_encode(["error" => "ID không hợp lệ"]);
    exit;
}

/* 1. LẤY CHI TIẾT SẢN PHẨM */
$sqlProduct = "
    SELECT p.*, c.category_name
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    WHERE p.product_id = ?
";
$stmt = $conn->prepare($sqlProduct);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo json_encode(["error" => "Không tìm thấy sản phẩm"]);
    exit;
}

/* 2. LẤY HÌNH ẢNH */
$sqlImages = "
    SELECT image_url, is_primary
    FROM images
    WHERE product_id = ?
    ORDER BY is_primary DESC
";
$stmt = $conn->prepare($sqlImages);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$images = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

/* 3. SẢN PHẨM TƯƠNG TỰ */
$sqlRelated = "
    SELECT p.product_id, p.product_name, p.price,
           (SELECT image_url FROM images 
            WHERE product_id = p.product_id 
            ORDER BY is_primary DESC LIMIT 1) AS image
    FROM products p
    WHERE p.category_id = ?
    AND p.product_id != ?
    LIMIT 4
";

$stmt = $conn->prepare($sqlRelated);
$stmt->bind_param("ii", $product['category_id'], $product_id);
$stmt->execute();
$related = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

/* 4. TRẢ JSON */
echo json_encode([
    "product" => $product,
    "images" => $images,
    "related" => $related
]);

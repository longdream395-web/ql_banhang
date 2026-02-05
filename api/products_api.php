<?php
include "db.php";

$sql = "
SELECT 
    p.product_id,
    p.product_name,
    p.price,
    p.stock,
    c.category_name,
    (
        SELECT image_url 
        FROM images 
        WHERE product_id = p.product_id AND is_primary = 1 
        LIMIT 1
    ) AS image
FROM products p
JOIN categories c ON p.category_id = c.category_id
WHERE p.status = 1
";

$result = $conn->query($sql);
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
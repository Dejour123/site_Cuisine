<?php
header('Content-Type: application/json');
require_once 'config.php';

$stmt = $conn->prepare('SELECT id, name, description, price, category, image_url FROM menu WHERE is_active = 1 ORDER BY id DESC');
$stmt->execute();
$result = $stmt->get_result();

$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = [
        'id' => (int)$row['id'],
        'name' => $row['name'],
        'description' => $row['description'],
        'price' => (float)$row['price'],
        'category' => $row['category'],
        'image_url' => $row['image_url']
    ];
}

echo json_encode(['items' => $items]);
$stmt->close();
$conn->close();
?>

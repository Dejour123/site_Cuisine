<?php
header('Content-Type: application/json');
require_once 'config.php';

$required = ['customer_name', 'customer_email', 'customer_phone'];
foreach ($required as $field) {
    if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
        echo json_encode(['success' => false, 'message' => 'Les informations client sont obligatoires.']);
        exit;
    }
}

if (!isset($_POST['cart']) || trim($_POST['cart']) === '') {
    echo json_encode(['success' => false, 'message' => 'Votre panier est vide.']);
    exit;
}

$customerName = trim($_POST['customer_name']);
$customerEmail = trim($_POST['customer_email']);
$customerPhone = trim($_POST['customer_phone']);
$cart = json_decode($_POST['cart'], true);

if (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email invalide.']);
    exit;
}

$conn->begin_transaction();

$stmt = $conn->prepare('INSERT INTO commandes (customer_name, customer_email, customer_phone, total_amount, status) VALUES (?, ?, ?, ?, "en_attente")');
$total = 0;
foreach ($cart as $item) {
    $total += (float)$item['price'] * (int)$item['quantity'];
}
$stmt->bind_param('sssd', $customerName, $customerEmail, $customerPhone, $total);

if (!$stmt->execute()) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la création de la commande.']);
    exit;
}

$orderId = $stmt->insert_id;
$stmt->close();

$detailStmt = $conn->prepare('INSERT INTO details_commandes (order_id, menu_item_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
foreach ($cart as $item) {
    $detailStmt->bind_param('iiid', $orderId, $item['id'], $item['quantity'], $item['price']);
    if (!$detailStmt->execute()) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement du détail.']);
        exit;
    }
}
$detailStmt->close();

$conn->commit();
echo json_encode(['success' => true, 'message' => 'Commande enregistrée avec succès.']);
$conn->close();
?>

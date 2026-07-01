<?php
header('Content-Type: application/json');
require_once 'config.php';

$required = ['client_name', 'email', 'phone', 'reservation_date', 'reservation_time', 'guests'];

foreach ($required as $field) {
    if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont obligatoires.']);
        exit;
    }
}

$clientName = trim($_POST['client_name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$reservationDate = trim($_POST['reservation_date']);
$reservationTime = trim($_POST['reservation_time']);
$guests = (int)$_POST['guests'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email invalide.']);
    exit;
}

$stmt = $conn->prepare('INSERT INTO reservations (client_name, email, phone, reservation_date, reservation_time, guests, status) VALUES (?, ?, ?, ?, ?, ?, "en_attente")');
$stmt->bind_param('sssssi', $clientName, $email, $phone, $reservationDate, $reservationTime, $guests);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Réservation enregistrée avec succès.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement.']);
}

$stmt->close();
$conn->close();
?>

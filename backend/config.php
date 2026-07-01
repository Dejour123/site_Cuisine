<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'les_gouts_delicieux';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connexion impossible à la base de données.']));
}

$conn->set_charset('utf8mb4');
?>

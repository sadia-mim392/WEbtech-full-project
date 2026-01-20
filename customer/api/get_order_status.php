<?php
require_once '../includes/db.php';
$order_id = $_GET['id'];

$stmt = $pdo->prepare("SELECT status FROM bookings WHERE id = ?");
$stmt->execute([$order_id]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($result);
?>
<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: browse.php");
    exit;
}

$customer_id = $_SESSION['user']['id'];
$service_id  = intval($_POST['service_id']);

$res = $conn->query("SELECT price FROM services WHERE id='$service_id'");
$service = $res->fetch_assoc();

$conn->query("
    INSERT INTO orders (customer_id, total_amount, status)
    VALUES ('$customer_id', '{$service['price']}', 'completed')
");

$order_id = $conn->insert_id;

header("Location: leave-review.php?order_id=$order_id&service_id=$service_id");
exit;
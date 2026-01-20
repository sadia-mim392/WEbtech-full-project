<?php
session_start();

include '../../config/db.php';

$services = [];

$sql = "
    SELECT 
        services.id,
        services.title,
        services.price,
        categories.name AS category
    FROM services
    JOIN categories ON services.category_id = categories.id
    WHERE services.status = 'active'
";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($services);

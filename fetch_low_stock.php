<?php
session_start();
header('Content-Type: application/json');
require_once 'db_connection.php'; // Use your existing DB connection file

// Optional: enforce login session check
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$sql = "SELECT unique_id, name, form, expiry_date, location, quantity, remarks 
        FROM medicines 
        WHERE quantity < 10 
        ORDER BY quantity ASC, name ASC";

$result = $conn->query($sql);
$items = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}

echo json_encode([
    'generated_by' => $_SESSION['username'] ?? 'Clinic Staff',
    'generated_at' => date('Y-m-d H:i:s'),
    'total_low_stock' => count($items),
    'items' => $items
]);
?>
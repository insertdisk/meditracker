<?php
include('db_connection.php');

$medicineId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT username, action_detail, created_at FROM item_logs WHERE medicine_id = ? ORDER BY created_at ASC, id ASC");
$stmt->bind_param("i", $medicineId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $formattedDate = date('M j, Y H:i:s', strtotime($row['created_at']));
        $user = htmlspecialchars($row['username']);
        $detail = htmlspecialchars($row['action_detail']);
        echo "<div class='log-entry'>[{$formattedDate}] user {$user}: {$detail}</div>";
    }
} else {
    echo "<div class='log-entry'>No activity logs recorded for this item yet.</div>";
}

$stmt->close();
$conn->close();
?>
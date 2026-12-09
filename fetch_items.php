<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

include('db_connection.php');

if (!isset($conn) || $conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$limit = 20;
$page = isset($_GET['page']) && is_numeric($_GET['page']) && (int)$_GET['page'] > 0
    ? (int)$_GET['page']
    : 1;

$orderBy = "name";
$orderDirection = "ASC";

if (isset($_GET['sort']) && isset($_GET['order'])) {
    $allowedColumns = ['name', 'unique_id', 'form', 'expiry_date', 'location', 'quantity'];
    $column = $_GET['sort'];
    $order = strtoupper($_GET['order']);

    if (in_array($column, $allowedColumns, true) && ($order === 'ASC' || $order === 'DESC')) {
        $orderBy = $column;
        $orderDirection = $order;
    }
}

$searchTerm = trim($_GET['searchTerm'] ?? '');
$whereClause = "";
$params = [];
$types = "";

if ($searchTerm !== '') {
    $whereClause = "WHERE name LIKE ? OR unique_id LIKE ? OR form LIKE ? OR location LIKE ? OR remarks LIKE ?";
    $likeTerm = "%{$searchTerm}%";
    $params = [$likeTerm, $likeTerm, $likeTerm, $likeTerm, $likeTerm];
    $types = "sssss";
}

$countSql = "SELECT COUNT(*) AS total FROM medicines $whereClause";
$countStmt = $conn->prepare($countSql);
if (!empty($params)) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$totalItems = (int)$countStmt->get_result()->fetch_assoc()['total'];
$countStmt->close();

$totalPages = max(1, (int)ceil($totalItems / $limit));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $limit;

$dataSql = "SELECT * FROM medicines $whereClause ORDER BY $orderBy $orderDirection LIMIT ? OFFSET ?";
$dataStmt = $conn->prepare($dataSql);

$dataParams = $params;
$dataParams[] = $limit;
$dataParams[] = $offset;
$dataTypes = $types . "ii";

$dataStmt->bind_param($dataTypes, ...$dataParams);
$dataStmt->execute();
$result = $dataStmt->get_result();

$today = new DateTime('today');
$sevenDaysLater = (new DateTime('today'))->modify('+7 days');

ob_start();
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $qty = (float)$row['quantity'];
        $isLowStock = ($qty < 10);

        $expiryStr = $row['expiry_date'] ?? '';
        $isNearExpiry = false;
        $isExpired = false;
        if (!empty($expiryStr)) {
            $expDate = new DateTime($expiryStr);
            if ($expDate < $today) {
                $isExpired = true;
                $isNearExpiry = true;
            } elseif ($expDate <= $sevenDaysLater) {
                $isNearExpiry = true;
            }
        }

        $classes = [];
        $titles = [];
        if ($isLowStock) {
            $classes[] = 'low-stock';
            $titles[] = 'Low stock: quantity is below 10';
        }
        if ($isNearExpiry) {
            $classes[] = 'near-expiry';
            $titles[] = $isExpired ? 'Expired batch' : 'Near expiry: within 7 days';
        }

        $rowClass = !empty($classes) ? " class='" . implode(' ', $classes) . "'" : "";
        $rowTitle = !empty($titles) ? " title='" . implode(' | ', $titles) . "'" : "";

        $cautionIcon = $isLowStock
            ? "<i class='fas fa-exclamation-triangle low-stock-icon' title='Low Stock'></i> "
            : "";

        $formattedExpiry = !empty($expiryStr) ? date('m/d/Y', strtotime($expiryStr)) : '';
        $expiryDisplay = $isNearExpiry
            ? "<span class='expiry-badge " . ($isExpired ? "expired-badge" : "") . "'><i class='fas fa-clock'></i> " . htmlspecialchars($formattedExpiry) . "</span>"
            : htmlspecialchars($formattedExpiry);

        echo "<tr data-id='" . $row['id'] . "' data-remarks='" . htmlspecialchars($row['remarks'] ?? '', ENT_QUOTES) . "'{$rowClass}{$rowTitle}>";
        echo "<td><input type='checkbox' class='checkbox'></td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['unique_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['form']) . "</td>";
        echo "<td class='expiry-cell'>{$expiryDisplay}</td>";
        echo "<td>" . htmlspecialchars($row['location']) . "</td>";
        echo "<td class='quantity-cell'>{$cautionIcon}" . htmlspecialchars($row['quantity']) . "</td>";
        echo "<td><i class='fas fa-info-circle info-icon' data-remarks='" . htmlspecialchars($row['remarks'] ?? '', ENT_QUOTES) . "'></i></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8' style='text-align: center;'>No items found</td></tr>";
}
$rowsHtml = ob_get_clean();

$dataStmt->close();
$conn->close();

echo json_encode([
    'html' => $rowsHtml,
    'totalItems' => $totalItems,
    'currentPage' => $page,
    'totalPages' => $totalPages,
    'limit' => $limit
]);
?>
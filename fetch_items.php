<?php
include('db_connection.php');

$limit = 20;
$page = isset($_GET['page']) && is_numeric($_GET['page']) && (int)$_GET['page'] > 0
    ? (int)$_GET['page']
    : 1;

// Handle sorting
$orderBy = "name";
$orderDirection = "ASC";

if (isset($_GET['sort']) && isset($_GET['order'])) {
    $allowedColumns = ['name', 'unique_id', 'form', 'expiry_date', 'location', 'quantity'];
    $column = $_GET['sort'];
    $order = strtoupper($_GET['order']);

    if (in_array($column, $allowedColumns) && ($order === 'ASC' || $order === 'DESC')) {
        $orderBy = $column;
        $orderDirection = $order;
    }
}

// Handle optional search filter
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

// 1. Get total matching records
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

// 2. Fetch only the 20 rows for the current page
$dataSql = "SELECT * FROM medicines $whereClause ORDER BY $orderBy $orderDirection LIMIT ? OFFSET ?";
$dataStmt = $conn->prepare($dataSql);

$dataParams = $params;
$dataParams[] = $limit;
$dataParams[] = $offset;
$dataTypes = $types . "ii";

$dataStmt->bind_param($dataTypes, ...$dataParams);
$dataStmt->execute();
$result = $dataStmt->get_result();

ob_start();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $isLowStock = ((float)$row['quantity'] < 10);
        $rowClass = $isLowStock ? " class='low-stock' title='Low stock: quantity is below 10'" : "";
        $cautionIcon = $isLowStock ? "<i class='fas fa-exclamation-triangle low-stock-icon' title='Low Stock'></i> " : "";

        echo "<tr data-id='" . $row['id'] . "' data-remarks='" . htmlspecialchars($row['remarks'] ?? '', ENT_QUOTES) . "'{$rowClass}>";
        echo "<td><input type='checkbox' class='checkbox'></td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['unique_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['form']) . "</td>";
        echo "<td>" . htmlspecialchars($row['expiry_date']) . "</td>";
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

header('Content-Type: application/json');
echo json_encode([
    'html' => $rowsHtml,
    'totalItems' => $totalItems,
    'currentPage' => $page,
    'totalPages' => $totalPages,
    'limit' => $limit
]);
?>
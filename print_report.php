<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}
include('db_connection.php');

$includeLowStock = isset($_GET['low_stock']) && $_GET['low_stock'] === '1';
$includeNearExpiry = isset($_GET['near_expiry']) && $_GET['near_expiry'] === '1';

if (!$includeLowStock && !$includeNearExpiry) {
    die("Please select at least one report filter.");
}

$conditions = [];
if ($includeLowStock) {
    $conditions[] = "quantity < 10";
}
if ($includeNearExpiry) {
    $conditions[] = "expiry_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
}

$whereSql = "WHERE " . implode(" OR ", $conditions);
$sql = "SELECT * FROM medicines {$whereSql} ORDER BY expiry_date ASC, quantity ASC, name ASC";
$result = $conn->query($sql);

$reportTitles = [];
if ($includeLowStock) $reportTitles[] = "Low Stock (< 10 Units)";
if ($includeNearExpiry) $reportTitles[] = "Near Expiry (Within 7 Days & Past Due)";
$subtitle = implode("  &  ", $reportTitles);

$today = new DateTime('today');
$sevenDaysLater = (new DateTime('today'))->modify('+7 days');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>USC Meditracker — Inventory Alert Report</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1e293b; margin: 28px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #0099cc; padding-bottom: 12px; margin-bottom: 18px; }
        .header h1 { margin: 0; font-size: 20px; color: #0099cc; }
        .header p { margin: 4px 0 0; font-size: 13px; color: #475569; }
        .meta { text-align: right; font-size: 12px; color: #475569; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        th { background-color: #0099cc; color: #ffffff; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .tag { display: inline-block; padding: 2px 7px; border-radius: 4px; font-weight: bold; font-size: 11px; margin-right: 4px; }
        .tag-low { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .tag-exp { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
        .no-print { margin-bottom: 16px; }
        @media print {
            .no-print { display: none; }
            body { margin: 12px; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0099cc; color: #fff; border: none; border-radius: 5px; cursor: pointer;">Print / Save as PDF</button>
        <button onclick="window.close()" style="padding: 8px 14px; margin-left: 6px; cursor: pointer;">Close</button>
    </div>

    <div class="header">
        <div>
            <h1>USC Meditracker — Clinic Inventory Alert Report</h1>
            <p><strong>Filter:</strong> <?php echo htmlspecialchars($subtitle); ?></p>
        </div>
        <div class="meta">
            <div>Generated: <?php echo date('M j, Y g:i A'); ?></div>
            <div>Prepared by: <?php echo htmlspecialchars($_SESSION['username']); ?></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>ID</th>
                <th>Form</th>
                <th>Expiry Date</th>
                <th>Location</th>
                <th>Quantity</th>
                <th>Alert Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()):
                    $isLow = ((float)$row['quantity'] < 10);
                    $expDate = new DateTime($row['expiry_date']);
                    $isExp = ($expDate <= $sevenDaysLater);
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['unique_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['form']); ?></td>
                    <td><?php echo htmlspecialchars(date('m/d/Y', strtotime($row['expiry_date']))); ?></td>
                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                    <td><strong><?php echo htmlspecialchars($row['quantity']); ?></strong></td>
                    <td>
                        <?php if ($isLow): ?><span class="tag tag-low">LOW STOCK</span><?php endif; ?>
                        <?php if ($isExp): ?><span class="tag tag-exp"><?php echo ($expDate < $today) ? 'EXPIRED' : 'NEAR EXPIRY'; ?></span><?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" style="text-align:center;">No medicines match the selected report filters.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php $conn->close(); ?>
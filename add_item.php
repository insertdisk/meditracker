<?php
session_start();
include('db_connection.php');

$currentUser = $_SESSION['username'] ?? 'admin';

// Get data from POST request
$product = $_POST['product'] ?? '';
$productId = $_POST['productId'] ?? '';
$form = $_POST['form'] ?? '';
$expiry = $_POST['expiry'] ?? '';
$location = $_POST['location'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$remarks = $_POST['remarks'] ?? '';

// Reject non-numeric or negative quantities
if (!is_numeric($quantity) || (float)$quantity < 0) {
    echo "Error: Quantity cannot be negative.";
    $conn->close();
    exit;
}

$quantity = (float)$quantity;

// Escape strings for SQL queries
$productEsc = $conn->real_escape_string($product);
$productIdEsc = $conn->real_escape_string($productId);
$formEsc = $conn->real_escape_string($form);
$expiryEsc = $conn->real_escape_string($expiry);
$locationEsc = $conn->real_escape_string($location);
$remarksEsc = $conn->real_escape_string($remarks);

// Check if an item with the same product ID already exists
$check_sql = "SELECT * FROM medicines WHERE unique_id = '$productIdEsc'";
$check_result = $conn->query($check_sql);

if ($check_result && $check_result->num_rows > 0) {
    $existing_item = $check_result->fetch_assoc();
    $new_quantity = (float)$existing_item['quantity'] + $quantity;
    
    $update_sql = "UPDATE medicines SET 
                  name = '$productEsc', 
                  form = '$formEsc', 
                  expiry_date = '$expiryEsc', 
                  location = '$locationEsc', 
                  quantity = '$new_quantity', 
                  remarks = '$remarksEsc' 
                  WHERE unique_id = '$productIdEsc'";
    
    if ($conn->query($update_sql) === TRUE) {
        $isLowStock = ($new_quantity < 10);
        $rowClass = $isLowStock ? " class='low-stock' title='Low stock: quantity is below 10'" : "";
        $cautionIcon = $isLowStock ? "<i class='fas fa-exclamation-triangle low-stock-icon' title='Low Stock'></i> " : "";

        $updated_row = "<tr data-id='" . $existing_item['id'] . "'{$rowClass}>
                        <td><input type='checkbox' class='checkbox'></td>
                        <td>" . htmlspecialchars($product) . "</td>
                        <td>" . htmlspecialchars($productId) . "</td>
                        <td>" . htmlspecialchars($form) . "</td>
                        <td>" . date('m/d/Y', strtotime($expiry)) . "</td>
                        <td>" . htmlspecialchars($location) . "</td>
                        <td class='quantity-cell'>{$cautionIcon}{$new_quantity}</td>
                        <td><i class='fas fa-info-circle info-icon' data-remarks='" . htmlspecialchars($remarks, ENT_QUOTES) . "'></i></td>
                    </tr>";

        $logStmt = $conn->prepare("INSERT INTO item_logs (medicine_id, username, action_detail) VALUES (?, ?, ?)");
        $detail = "added stock (+{$quantity}), new QUANTITY: {$new_quantity}";
        $logStmt->bind_param("iss", $existing_item['id'], $currentUser, $detail);
        $logStmt->execute();
        $logStmt->close();

        echo $updated_row;
        echo "<script>alert('Item added successfully!');</script>";
    } else {
        echo "Error updating item: " . $conn->error;
    }
} else {
    $insert_sql = "INSERT INTO medicines (name, unique_id, form, expiry_date, location, quantity, remarks) 
            VALUES ('$productEsc', '$productIdEsc', '$formEsc', '$expiryEsc', '$locationEsc', '$quantity', '$remarksEsc')";

    if ($conn->query($insert_sql) === TRUE) {
        $last_id = $conn->insert_id;
        $isLowStock = ($quantity < 10);
        $rowClass = $isLowStock ? " class='low-stock' title='Low stock: quantity is below 10'" : "";
        $cautionIcon = $isLowStock ? "<i class='fas fa-exclamation-triangle low-stock-icon' title='Low Stock'></i> " : "";

        $new_row = "<tr data-id='" . $last_id . "'{$rowClass}>
                        <td><input type='checkbox' class='checkbox'></td>
                        <td>" . htmlspecialchars($product) . "</td>
                        <td>" . htmlspecialchars($productId) . "</td>
                        <td>" . htmlspecialchars($form) . "</td>
                        <td>" . date('m/d/Y', strtotime($expiry)) . "</td>
                        <td>" . htmlspecialchars($location) . "</td>
                        <td class='quantity-cell'>{$cautionIcon}{$quantity}</td>
                        <td><i class='fas fa-info-circle info-icon' data-remarks='" . htmlspecialchars($remarks, ENT_QUOTES) . "'></i></td>
                    </tr>";

        $logStmt = $conn->prepare("INSERT INTO item_logs (medicine_id, username, action_detail) VALUES (?, ?, ?)");
        $detail = "created entry " . strtoupper($product);
        $logStmt->bind_param("iss", $last_id, $currentUser, $detail);
        $logStmt->execute();
        $logStmt->close();

        echo $new_row;
        echo "<script>alert('Item added successfully!');</script>";
    } else {
        echo "Error: " . $insert_sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
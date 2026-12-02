<?php
session_start();
include('db_connection.php');

$currentUser = $_SESSION['username'] ?? 'admin';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rawQuantity = $_POST['quantity'] ?? '';

    if (!is_numeric($rawQuantity) || (float)$rawQuantity < 0) {
        echo "Error: Quantity cannot be negative.";
        mysqli_close($conn);
        exit;
    }

    $rawId = $_POST['id'] ?? '';
    $rawProduct = $_POST['product'] ?? '';
    $rawProductId = $_POST['productId'] ?? '';
    $rawForm = $_POST['form'] ?? '';
    $rawExpiry = $_POST['expiry'] ?? '';
    $rawLocation = $_POST['location'] ?? '';
    $quantity = (float)$rawQuantity;
    $rawRemarks = $_POST['remarks'] ?? '';

    $id = mysqli_real_escape_string($conn, $rawId);
    $product = mysqli_real_escape_string($conn, $rawProduct);
    $productId = mysqli_real_escape_string($conn, $rawProductId);
    $form = mysqli_real_escape_string($conn, $rawForm);
    $expiry = mysqli_real_escape_string($conn, $rawExpiry);
    $location = mysqli_real_escape_string($conn, $rawLocation);
    $remarks = mysqli_real_escape_string($conn, $rawRemarks);

    // Fetch existing record before updating
    $old = null;
    if (!empty($id)) {
        $oldResult = mysqli_query($conn, "SELECT * FROM medicines WHERE id = '$id' LIMIT 1");
    } else {
        $oldResult = mysqli_query($conn, "SELECT * FROM medicines WHERE unique_id = '$productId' LIMIT 1");
    }

    if ($oldResult && mysqli_num_rows($oldResult) > 0) {
        $old = mysqli_fetch_assoc($oldResult);
        $id = $old['id'];
    }

    if (!empty($id)) {
        $sql = "UPDATE medicines SET name='$product', unique_id='$productId', form='$form', 
                expiry_date='$expiry', location='$location', quantity='$quantity', remarks='$remarks' 
                WHERE id='$id'";
    } else {
        $sql = "UPDATE medicines SET name='$product', form='$form', 
                expiry_date='$expiry', location='$location', quantity='$quantity', remarks='$remarks' 
                WHERE unique_id='$productId'";
    }

    if (mysqli_query($conn, $sql)) {
        if ($old && !empty($id)) {
            $changes = [];
            if ((float)$old['quantity'] !== $quantity) {
                $changes[] = "edited QUANTITY: {$quantity}";
            }
            if (($old['remarks'] ?? '') !== $rawRemarks) {
                $changes[] = (($old['remarks'] ?? '') === '')
                    ? "added remark: {$rawRemarks}"
                    : "edited remark: {$rawRemarks}";
            }
            if (($old['name'] ?? '') !== $rawProduct) {
                $changes[] = "edited PRODUCT: {$rawProduct}";
            }
            if (($old['unique_id'] ?? '') !== $rawProductId) {
                $changes[] = "edited ID: {$rawProductId}";
            }
            if (($old['form'] ?? '') !== $rawForm) {
                $changes[] = "edited FORM: {$rawForm}";
            }
            if (($old['expiry_date'] ?? '') !== $rawExpiry) {
                $changes[] = "edited EXPIRY: {$rawExpiry}";
            }
            if (($old['location'] ?? '') !== $rawLocation) {
                $changes[] = "edited LOCATION: {$rawLocation}";
            }

            if (!empty($changes)) {
                $logStmt = $conn->prepare("INSERT INTO item_logs (medicine_id, username, action_detail) VALUES (?, ?, ?)");
                foreach ($changes as $detail) {
                    $logStmt->bind_param("iss", $id, $currentUser, $detail);
                    $logStmt->execute();
                }
                $logStmt->close();
            }
        }

        echo "Item updated successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
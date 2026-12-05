<?php
function isLowStock(float $quantity): bool {
    return $quantity < 10.0;
}

function validateQuantity(float $quantity): bool {
    return $quantity >= 0.0;
}

function calculateRestockQuantity(float $existingQty, float $addedQty): float {
    if ($addedQty < 0) {
        throw new InvalidArgumentException("Quantity cannot be negative.");
    }
    return round($existingQty + $addedQty, 2);
}

function formatAuditLogLine(string $timestamp, string $username, string $actionDetail): string {
    $formattedDate = date('M j, Y H:i:s', strtotime($timestamp));
    return "[{$formattedDate}] user {$username}: {$actionDetail}";
}

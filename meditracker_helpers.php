<?php
function isLowStock(float $quantity): bool {
    return $quantity < 10.0;
}

function isExpiredOrNearExpiry(string $expiryDate, string $referenceDate = 'today', int $warningDays = 30): string {
    $exp = strtotime($expiryDate);
    $ref = strtotime($referenceDate);
    if ($exp < $ref) {
        return 'EXPIRED';
    }
    if ($exp <= strtotime("+{$warningDays} days", $ref)) {
        return 'NEAR_EXPIRY';
    }
    return 'VALID';
}

function validateQuantity(float $quantity): bool {
    return $quantity >= 0.0;
}

function validateRequiredFields(array $fields): bool {
    foreach ($fields as $value) {
        if (trim((string)$value) === '') {
            return false;
        }
    }
    return true;
}

function calculateRestockQuantity(float $existingQty, float $addedQty): float {
    if ($addedQty < 0) {
        throw new InvalidArgumentException("Quantity cannot be negative.");
    }
    return round($existingQty + $addedQty, 2);
}

function calculateDispenseQuantity(float $existingQty, float $dispensedQty): float {
    if ($dispensedQty < 0) {
        throw new InvalidArgumentException("Dispensed quantity cannot be negative.");
    }
    if ($dispensedQty > $existingQty) {
        throw new RuntimeException("Insufficient stock available.");
    }
    return round($existingQty - $dispensedQty, 2);
}

function sanitizeSortColumn(string $column): string {
    $allowed = ['name', 'unique_id', 'form', 'expiry_date', 'location', 'quantity'];
    return in_array($column, $allowed, true) ? $column : 'name';
}

function calculateTotalPages(int $totalItems, int $limit = 20): int {
    return max(1, (int)ceil($totalItems / $limit));
}

function formatAuditLogLine(string $timestamp, string $username, string $actionDetail): string {
    $formattedDate = date('M j, Y H:i:s', strtotime($timestamp));
    return "[{$formattedDate}] user {$username}: {$actionDetail}";
}

function isAuthenticatedSession(array $session): bool {
    return isset($session['username']) && trim((string)$session['username']) !== '';
}

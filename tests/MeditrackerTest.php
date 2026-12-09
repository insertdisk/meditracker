<?php
use PHPUnit\Framework\TestCase;

class MeditrackerTest extends TestCase
{
    // FR-01: Authentication & Session Guards
    public function testAuthenticatedSessionValidation(): void
    {
        $this->assertTrue(isAuthenticatedSession(['username' => 'admin']));
        $this->assertFalse(isAuthenticatedSession([]));
        $this->assertFalse(isAuthenticatedSession(['username' => '   ']));
    }

    // FR-02: Add & Restock Supplies
    public function testRestockMergesExistingQuantity(): void
    {
        $this->assertEquals(60.00, calculateRestockQuantity(45.00, 15.00));
    }

    public function testRestockSupportsDecimalQuantities(): void
    {
        $this->assertEquals(12.50, calculateRestockQuantity(10.00, 2.50));
    }

    public function testRequiredFieldsValidation(): void
    {
        $this->assertTrue(validateRequiredFields(['Norvasc', 'MED-101', '5 mg Tablet', '2027-09-15', 'Cabinet A']));
        $this->assertFalse(validateRequiredFields(['Norvasc', '', '5 mg Tablet', '2027-09-15', 'Cabinet A']));
    }

    // FR-03: Input Validation
    public function testRejectsNegativeQuantity(): void
    {
        $this->assertFalse(validateQuantity(-5.00));
        $this->assertTrue(validateQuantity(0.00));
        $this->assertTrue(validateQuantity(12.50));
    }

    public function testRestockThrowsExceptionOnNegativeInput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Quantity cannot be negative.");
        calculateRestockQuantity(20.00, -5.00);
    }

    // FR-04: Dispensing / Stock Reduction
    public function testDispenseReducesStockAccurately(): void
    {
        $this->assertEquals(19.00, calculateDispenseQuantity(20.00, 1.00));
    }

    public function testDispenseBlocksOverdrawBeyondAvailableStock(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("Insufficient stock available.");
        calculateDispenseQuantity(5.00, 10.00);
    }

    // FR-06: Search, Sorting & Pagination
    public function testSortColumnWhitelistBlocksSqlInjection(): void
    {
        $this->assertEquals('quantity', sanitizeSortColumn('quantity'));
        $this->assertEquals('expiry_date', sanitizeSortColumn('expiry_date'));
        $this->assertEquals('name', sanitizeSortColumn('quantity; DROP TABLE medicines;--'));
    }

    public function testPaginationPageCalculation(): void
    {
        $this->assertEquals(1, calculateTotalPages(0, 20));
        $this->assertEquals(1, calculateTotalPages(20, 20));
        $this->assertEquals(2, calculateTotalPages(25, 20));
    }

    // FR-07: Low-Stock & Expiry Visual Alerts
    public function testLowStockThresholdBoundary(): void
    {
        $this->assertTrue(isLowStock(8.00));
        $this->assertTrue(isLowStock(9.99));
        $this->assertFalse(isLowStock(10.00));
        $this->assertFalse(isLowStock(45.00));
    }

    public function testExpiryDateStatusClassification(): void
    {
        $this->assertEquals('EXPIRED', isExpiredOrNearExpiry('2026-11-30', '2026-12-05'));
        $this->assertEquals('NEAR_EXPIRY', isExpiredOrNearExpiry('2026-12-20', '2026-12-05'));
        $this->assertEquals('VALID', isExpiredOrNearExpiry('2027-09-15', '2026-12-05'));
    }

    // Compliance & Audit Trail Logging
    public function testAuditLogCreationEntryFormatting(): void
    {
        $line = formatAuditLogLine("2026-12-01 15:32:02", "admin", "created entry NORVASC");
        $this->assertEquals("[Dec 1, 2026 15:32:02] user admin: created entry NORVASC", $line);
    }

    public function testAuditLogQuantityEditFormatting(): void
    {
        $line = formatAuditLogLine("2026-12-05 10:15:00", "admin", "edited QUANTITY: 19");
        $this->assertEquals("[Dec 5, 2026 10:15:00] user admin: edited QUANTITY: 19", $line);
    }

    public function testAuditLogRestockEntryFormatting(): void
    {
        $line = formatAuditLogLine("2026-12-05 10:20:45", "admin", "added stock (+15), new QUANTITY: 60");
        $this->assertEquals("[Dec 5, 2026 10:20:45] user admin: added stock (+15), new QUANTITY: 60", $line);
    }
}

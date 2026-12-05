<?php
use PHPUnit\Framework\TestCase;

class MeditrackerTest extends TestCase
{
    public function testLowStockThreshold(): void
    {
        $this->assertTrue(isLowStock(8.00), "Quantity 8.00 should trigger low-stock alert");
        $this->assertTrue(isLowStock(9.99), "Quantity 9.99 should trigger low-stock alert");
        $this->assertFalse(isLowStock(10.00), "Quantity 10.00 should NOT trigger low-stock alert");
        $this->assertFalse(isLowStock(45.00), "Quantity 45.00 should NOT trigger low-stock alert");
    }

    public function testRejectsNegativeQuantity(): void
    {
        $this->assertFalse(validateQuantity(-5.00));
        $this->assertTrue(validateQuantity(0.00));
        $this->assertTrue(validateQuantity(12.50));
    }

    public function testRestockMergesExistingQuantity(): void
    {
        // Mirrors TC-005: Norvasc (45.00) + 15.00 = 60.00
        $this->assertEquals(60.00, calculateRestockQuantity(45.00, 15.00));
    }

    public function testRestockThrowsExceptionOnNegativeInput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Quantity cannot be negative.");
        calculateRestockQuantity(20.00, -5.00);
    }

    public function testAuditLogFormatting(): void
    {
        $line = formatAuditLogLine("2026-12-01 15:32:02", "admin", "created entry NORVASC");
        $this->assertEquals("[Dec 1, 2026 15:32:02] user admin: created entry NORVASC", $line);
    }
}

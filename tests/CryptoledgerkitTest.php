<?php
/**
 * Tests for CryptoLedgerKit
 */

use PHPUnit\Framework\TestCase;
use Cryptoledgerkit\Cryptoledgerkit;

class CryptoledgerkitTest extends TestCase {
    private Cryptoledgerkit $instance;

    protected function setUp(): void {
        $this->instance = new Cryptoledgerkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Cryptoledgerkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

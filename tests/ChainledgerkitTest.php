<?php
/**
 * Tests for ChainLedgerKit
 */

use PHPUnit\Framework\TestCase;
use Chainledgerkit\Chainledgerkit;

class ChainledgerkitTest extends TestCase {
    private Chainledgerkit $instance;

    protected function setUp(): void {
        $this->instance = new Chainledgerkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Chainledgerkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

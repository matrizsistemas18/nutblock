<?php
/**
 * Tests for nutblock
 */

use PHPUnit\Framework\TestCase;
use Nutblock\Nutblock;

class NutblockTest extends TestCase {
    private Nutblock $instance;

    protected function setUp(): void {
        $this->instance = new Nutblock(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Nutblock::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

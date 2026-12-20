<?php
/**
 * Tests for jadechain
 */

use PHPUnit\Framework\TestCase;
use Jadechain\Jadechain;

class JadechainTest extends TestCase {
    private Jadechain $instance;

    protected function setUp(): void {
        $this->instance = new Jadechain(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Jadechain::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

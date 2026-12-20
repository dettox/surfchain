<?php
/**
 * Tests for surfchain
 */

use PHPUnit\Framework\TestCase;
use Surfchain\Surfchain;

class SurfchainTest extends TestCase {
    private Surfchain $instance;

    protected function setUp(): void {
        $this->instance = new Surfchain(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Surfchain::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

<?php
/**
 * Tests for HelixCore
 */

use PHPUnit\Framework\TestCase;
use Helixcore\Helixcore;

class HelixcoreTest extends TestCase {
    private Helixcore $instance;

    protected function setUp(): void {
        $this->instance = new Helixcore(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Helixcore::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

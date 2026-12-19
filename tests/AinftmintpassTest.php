<?php
/**
 * Tests for AINFTMintPass
 */

use PHPUnit\Framework\TestCase;
use Ainftmintpass\Ainftmintpass;

class AinftmintpassTest extends TestCase {
    private Ainftmintpass $instance;

    protected function setUp(): void {
        $this->instance = new Ainftmintpass(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainftmintpass::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

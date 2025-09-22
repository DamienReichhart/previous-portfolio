<?php declare(strict_types=1);
use PHPUnit\Framework\TestCase;

final class TestTestingTest extends TestCase
{
    public function testTrueIsTrue(): void
    {
        $this->assertSame(true, true);
    }

}
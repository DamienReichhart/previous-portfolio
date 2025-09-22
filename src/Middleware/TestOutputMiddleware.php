<?php

namespace App\Middleware;

class TestOutputMiddleware extends Middleware
{
    final public function run(): void
    {
        $this->testOutput();
    }

    private function testOutput(): void
    {
        echo 'Test Output Middleware';
    }
}
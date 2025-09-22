<?php

namespace App\Controller;

class TestController extends Controller
{
    final public function test(int $id1, int $id2): void
    {
        echo "Test : $id1, $id2";
    }
}
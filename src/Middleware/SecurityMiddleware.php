<?php

namespace App\Middleware;

use App\Middleware\Middleware;
use App\Middleware\AdminMiddleware;

class SecurityMiddleware extends Middleware
{
    final public function run(): void
    {
        $this->checkSecurity();
    }


    private function checkSecurity(): void
    {
        if ($this->route->getSecurityLevel() >= 4) {
            $adminMiddleware = new AdminMiddleware($this->httpRequest, $this->route);
            $adminMiddleware->run();
        }
    }
}
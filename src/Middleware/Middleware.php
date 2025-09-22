<?php

namespace App\Middleware;

use App\HttpRequest;
use App\Route;
use JetBrains\PhpStorm\NoReturn;

abstract class Middleware
{
    protected HttpRequest $httpRequest;
    protected Route $route;
    public function __construct(HttpRequest $httpRequest, Route $route)
    {
        $this->httpRequest = $httpRequest;
        $this->route = $route;
    }
    abstract public function run(): void;

    #[NoReturn] final public function redirect(string $location): void
    {
        header("Location: $location");
        exit;
    }
}


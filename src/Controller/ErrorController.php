<?php

namespace App\Controller;

use JetBrains\PhpStorm\NoReturn;

class ErrorController Extends Controller
{
    #[NoReturn] final public function index(): void
    {
        $this->webError(404);
        exit();
    }
    #[NoReturn] final public function error404() : void
    {
        $this->webError(404);
        exit();
    }

    #[NoReturn] final public function error500() : void
    {
        $this->webError(500);
        exit();
    }

}
<?php

namespace App\Controller;

class HelloController extends FrontController
{

    public function index() : void
    {
        $this->display('hello.twig');
    }

}
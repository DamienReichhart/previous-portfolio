<?php

namespace App\Controller;

class MentionsLegalesController extends Controller
{
    final public function index() : void
    {
        $this->display('mentions-legales/index.twig');
    }
}
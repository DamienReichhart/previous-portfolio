<?php

namespace App\Controller;

use App\Model\ExperiencePro;
use App\Model\Project;

class PortfolioController extends Controller
{
    public function index() : void
    {
        $projects = Project::getList(
            'name',
            'ASC',
            0,
            10000,
        );


        $experiencesPros = ExperiencePro::getList(
            'id',
            'ASC',
            0,
            10000,
        );

        $this->display('portfolio/index.twig', [
            'projects' => $projects,
            'experiencesPros' => $experiencesPros,
        ]);
    }

}
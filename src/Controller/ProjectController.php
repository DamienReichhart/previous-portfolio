<?php

namespace App\Controller;

use App\Enum\UserRoleEnum;
use App\Model\Project;

class ProjectController extends FrontController
{

    public function show(string $projectName = '') : void
    {
        if ($projectName !== ''){

            $project = Project::getList(
                'name',
                'DESC',
                0,
                1,
                [
                    'name' => $projectName
                ]
            )[0];
        }else {
            $project = new Project(1);
        }

        $this->display('portfolio/project/index.twig', [
            'project' => $project,
            ]);
    }

    final public function add() : void
    {

        $this->checkAuthorisations([UserRoleEnum::ROLE_ADMIN,]);

        $errors = [];

        if (isset($_POST['name'])) {
            $errors = $this->validate([
                $_POST['name'] => 'required|string',
                $_POST['projectLink'] => 'required|string',
                $_POST['imagePath'] => 'required|string',
                $_POST['comment'] => 'required|string',
            ],$errors);

            if (sizeof($errors) < 1){
                $project = new Project();

                $project->setName($_POST['name']);
                $project->setProjectLink($_POST['projectLink']);
                $project->setImagePath($_POST['imagePath']);
                $project->setComment($_POST['comment']);
                $project->save();
                $this->redirect('/portfolio');
            }
        }

        $this->display('portfolio/project/add.twig', [
            'errors' => $errors,
        ]);

    }

    final public function delete(int $id) : void
    {
        $this->checkAuthorisations([UserRoleEnum::ROLE_ADMIN,]);
        $project = Project::getIfExist($id);

        if ($project === null){
            $this->webError(404);
        }

        $project->delete();
        $this->redirect('/portfolio');
    }

    final public function edit(int $id) : void
    {

        $this->checkAuthorisations([UserRoleEnum::ROLE_ADMIN,]);
        $project = Project::getIfExist($id);

        if ($project === null){
            $this->webError(404);
        }

        $project = new Project($id);


        if (isset($_POST['name'])) {
            $errors = $this->validate([
                'name' => 'required|string',
                'projectLink' => 'required|link',
                'imagePath' => 'required|string',
                'comment' => 'required|string',
            ]);

            if (sizeof($errors) < 1){
                $project->setName($_POST['name']);
                $project->setProjectLink($_POST['projectLink']);
                $project->setImagePath($_POST['imagePath']);
                $project->setComment($_POST['comment']);
                $project->save();
                $this->redirect('/portfolio');
            }
        }
        $this->display('portfolio/project/edit.twig', [
            'project' => $project,
        ]);

    }
}













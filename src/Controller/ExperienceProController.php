<?php

namespace App\Controller;

use App\Enum\UserRoleEnum;
use App\Model\ExperiencePro;

class ExperienceProController extends Controller
{
    final public function add() : void{

        $errors = [];

        if (isset($_POST['title'])){
            $errors = $this->validate([
                'title' => 'required|min:3|max:100|string',
                'description' => 'required|min:3|max:500|string',
                'company' => 'required|min:3|max:50|string',
                'period' => 'required|min:3|max:50|string',
            ], $errors);

            if (sizeof($errors) < 1){
                $experience = new ExperiencePro();
                $experience->setTitle($_POST['title']);
                $experience->setDescription($_POST['description']);
                $experience->setCompany($_POST['company']);
                $experience->setPeriod($_POST['period']);
                $experience->save();
                $this->redirect('/portfolio');
            }
        }


        $this->display('portfolio/experiencePro/add.twig', [
            'errors' => $errors,
        ]);
    }

    final public function edit(int $id) : void
    {

        $this->checkAuthorisations([UserRoleEnum::ROLE_ADMIN]);

        $errors = [];

        $experience = ExperiencePro::getIfExist($id);

        if ($experience === null){
            $this->webError(404);
        }

        if (isset($_POST['title'])){
            $errors = $this->validate([
                'title' => 'required|min:3|max:100|string',
                'description' => 'required|min:3|max:500|string',
                'company' => 'required|min:3|max:50|string',
                'period' => 'required|min:3|max:50|string',
            ], $errors);

            if (count($errors) < 1){
                $experience->setTitle($_POST['title']);
                $experience->setDescription($_POST['description']);
                $experience->setCompany($_POST['company']);
                $experience->setPeriod($_POST['period']);
                $experience->save();
                $this->redirect('/portfolio');
            }
        }


        $this->display('portfolio/experiencePro/edit.twig', [
            'errors' => $errors,
            'experiencePro' => $experience,
        ]);
    }

    final public function delete(int $id) : void
    {
        $this->checkAuthorisations([UserRoleEnum::ROLE_ADMIN]);

        $experience = ExperiencePro::getIfExist($id);

        if ($experience === null){
            $this->webError(404);
        }

        $experience->delete();

        $this->redirect('/portfolio');
    }
}
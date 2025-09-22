<?php

namespace App\Controller;

use App\Model\User;

class UserController extends FrontController
{
    public function logout(): void
    {
        unset($_SESSION['user_id']);
        $this->redirect('/portfolio');
    }

    public function login(): void
    {

        $errors = [];

        if (isset($_POST['loginSubmit'])) {
            $user = User::getByIdentifier($_POST['email']);

            if ($user !== false && $user->checkPassword($_POST['password'])) {
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['login_at'] = date('Y-m-d H:i:s');
                $this->redirect('/blog');
            } else {
                unset($_SESSION['user_id']);
                $errors['__global_error_msg__'] = 'Impossible de vous identifier';
            }
        }

        $this->display('user/login.twig', [
            'errors' => $errors,
            'userIdLogged' => $_SESSION['user_id'] ?? 'Login',
        ]);

    }

    public function register() : void
    {

        // register is disabled
        $this->webError(404);

        $newUser = new User();
        $newUser->setPseudo('');
        $newUser->setEmail('');
        $newUser->setPassword('');

        $errors = [];

        if (isset($_POST['addUser'])) {


            $_POST['pseudo'] = trim($_POST['pseudo']);
            $_POST['password'] = trim($_POST['password']);
            $_POST['password_confirm'] = trim($_POST['password_confirm']);
            $_POST['email'] = trim($_POST['email']);


            if (User::pseudoExists($_POST['pseudo'])) {
                $errors['title'] = 'Veuillez choisir un autre pseudo';
            }

            $errors = $this->validate([
                'pseudo'=>'required',
                'password'=>'required|password',
                'password_confirm'=>'required|password',
                'email'=>'required|email',
            ],$errors);


            if ($_POST['password'] != $_POST['password_confirm']) {
                $errors['password_confirm'] = 'Veuillez confirmer votre mot de passe';
            }

            $newUser->setEmail($_POST['email']);
            $newUser->setPseudo($_POST['pseudo']);
            $newUser->setPassword($_POST['password']);

            if (empty($errors)) {
                $result = $newUser->save();
                if (true === $result) {
                    $this->redirect('/blog');
                } else {
                    $errors['__global_error_msg__'] = $result;
                }
            }
        }

        $this->display('user/register.twig', [
            'user' => $newUser,
            'errors' => $errors,
        ]);

    }
}
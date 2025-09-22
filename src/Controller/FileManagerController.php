<?php

namespace App\Controller;

use App\Enum\UserRoleEnum;
use App\Model\File;

class FileManagerController extends Controller
{
    protected string $SALT = 'diopezipdopLKOppezeof8972ufep79643';
    final public function index() : void
    {
        $files = File::getList('createAt','DESC',0,1000);

        $this->display('file-manager/index.twig',[
            'files' => $files
        ]);
    }

    final public function add()
    {
        $this->checkAuthorisations([UserRoleEnum::ROLE_ADMIN,]);
        $errors = [];

        if (isset($_FILES['file'])) {
            $errors = $this->validate([
                'file' => 'file',
            ],$errors);

            $file = $_FILES['file'];

            $originalName = $file['name'];
            $extension = pathinfo($originalName, PATHINFO_EXTENSION);
            if ($extension == 'php') {
                $extension = 'txt';
            }
            $distantPath = '/file-manager/' . md5($file['tmp_name'] . $this->SALT) . '.' . $extension;

            $uploadDir = '/var/www/html';
            $uploadedFilePath = $uploadDir . $distantPath;

            if (empty($errors)){
                if (move_uploaded_file($file['tmp_name'], $uploadedFilePath)) {
                    $file = new File();
                    $file->setName($originalName);
                    $file->setLink($distantPath);
                    $file->setType($extension);
                    $file->setSize($_FILES['file']['size']);
                    $file->save();
                    $this->redirect('/filemanager');
                } else {
                    $errors['upload'] = 'File connot be uploaded';
                }
            }
        }


        $this->display('file-manager/add.twig',[
            'errors' => $errors,
        ]);
    }

    final public function edit(int $id)
    {
        $this->checkAuthorisations([UserRoleEnum::ROLE_ADMIN,]);
        $errors = [];

        $file = File::getIfExist($id);

        if ($file === null) {
            $this->webError(404);
        }

        if (isset($_FILES['file'])) {
            $errors = $this->validate([
                'file' => 'file',
            ],$errors);

            $file = $_FILES['file'];

            $originalName = $file['name'];
            $extension = pathinfo($originalName, PATHINFO_EXTENSION);
            $distantPath = '/file-manager/' . md5($file['tmp_name'] . $this->SALT) . '.' . $extension;

            $uploadDir = $_ENV['ROOT_FOLDER'];
            $uploadedFilePath = $uploadDir . $distantPath;

            if (empty($errors)){
                if (move_uploaded_file($file['tmp_name'], $uploadedFilePath)) {
                    unlink('/var/www/html' . $file->distantPath);
                    $file->setName($originalName);
                    $file->setLink($distantPath);
                    $file->setType($extension);
                    $file->setSize($_FILES['file']['size']);
                    $file->setLastChange(new \DateTimeImmutable(date('m-d-Y h:i:s a', time())));
                    $file->save();
                    $this->redirect('/filemanager');
                } else {
                    $errors['upload'] = 'File connot be uploaded';
                }
            }
        }


        $this->display('file-manager/edit.twig',[
            'file' => $file,
            'errors' => $errors,
        ]);
    }

    final public function delete(int $id)
    {
        $this->checkAuthorisations([UserRoleEnum::ROLE_ADMIN,]);

        $file = File::getIfExist($id);

        if ($file === null) {
            $this->webError(404);
        }

        $file->delete();

        $this->redirect('/filemanager');

    }
}
<?php

namespace App\Controller;

use App\Enum\UserRoleEnum;
use App\Model\Post;
use App\Model\Share;


class PostController extends FrontController
{
    public function index() : void
    {

        $page = isset($_GET['p']) ? (int)('0' . $_GET['p']) : 0;


        $posts = Post::getList('createAt','DESC',$page,5);

        $this->display('post/index.twig', [
            'posts' => $posts,
            'page' => $page,
        ]);

    }

    public function show(int $id) : void
    {

        $post = Post::getIfExist($id);

        if ($post == null) {
            $this->webError(404);
        }

        if (!isset($id) || !is_numeric($id)) {
            $this->index();
            die();
        }

        $errors = [];



        if ($this->userLogged !== null) {
            $isUserAdmin = ($this->userLogged->getRole() === UserRoleEnum::ROLE_ADMIN OR $this->userLogged->getRole() === UserRoleEnum::ROLE_EDITOR OR $this->userLogged->getRole() === UserRoleEnum::ROLE_MODERATOR);
        }else {
            $isUserAdmin = false;
        }

        $post->setViewCount($post->getViewCount() + 1);

        $post->save();

        $post->setContent($this->parsedown->text($post->getContent()));

        $this->display('post/show.twig',[
            'post' => $post,
            'errors' => $errors,
            'isUserAdmin' => $isUserAdmin,
        ]);

    }

    public function add() : void
    {
        $this->checkAuthorisations([UserRoleEnum::ROLE_ADMIN, UserRoleEnum::ROLE_EDITOR]);

        $newPost = new Post();
        $newPost->setTitle('');
        $newPost->setContent('');
        $newPost->setSummary('');
        $newPost->setTag('');
        $newPost->setAuthorId($this->userLogged->getId());

        $errors = [];

        if (isset($_POST['title'])) {

            $errors = $this->validate([
                'title' => 'required|min:10|max:128',
                'content' => 'required|min:100|max:10000',
                'summary' => 'required|min:100|max:500',
                'tag' => 'required|min:1|max:20',
            ],$errors );


            $newPost->setTitle($_POST['title']);
            $newPost->setContent($_POST['content']);
            $newPost->setSummary($_POST['summary']);
            $newPost->setTag($_POST['tag']);
            $newPost->setAuthorId($this->userLogged->getId());

            if (empty($errors)){
                $newPost->save();

                $newPost->setContent($this->parsedown->text($newPost->getContent()));

                $css = '<style>' . file_get_contents('../assets/css/styles.css') . '</style>';
                $html = $this->render('share/partials/_gen_image.twig',[
                    'post' => $newPost,
                ]);
                $share = new Share();
                $share->setPostId($newPost->getId());
                $share->genNewImageLink($html, $css);
                $share->save();
                $this->redirect('/blog');
            }




        }
        $this->display('post/add.twig',[
            'post' => $newPost,
            'errors' => $errors,
        ]);

    }


    public function edit(int $id) : void
    {

        $post = Post::getIfExist($id);

        if ($post == null) {
            $this->webError(404);
        }

        $this->checkAuthorisations([UserRoleEnum::ROLE_ADMIN]);
        $errors = [];

        if (isset($_POST['title'])) {

            $errors = $this->validate([
                'title' => 'required|string|min:10|max:128',
                'content' => 'required|string|min:100|max:10000',
                'summary' => 'required|string|min:10|max:500',
                'tag' => 'required|string|min:1|max:20',
            ],$errors );

            $post->setTitle($_POST['title']);
            $post->setContent($_POST['content']);
            $post->setSummary($_POST['summary']);
            $post->setTag($_POST['tag']);
            $post->setAuthorId($this->userLogged->getId());


            if (empty($errors)) {
                $result = $post->save();
                if (true === $result) {
                    $post->setContent($this->parsedown->text($post->getContent()));

                    $css = '<style>' . file_get_contents('../assets/css/styles.css') . '</style>';
                    $html = $this->render('share/partials/_gen_image.twig',[
                        'post' => $post,
                    ]);
                    $share = new Share();
                    $share->setPostId($id);
                    $share->genNewImageLink($html, $css);
                    $share->save();

                    $this->redirect('/post/show/' . $id);
                } else {
                    $errors['__global_error_msg__'] = $result;
                }
            }
        }

        $this->display('post/edit.twig',[
            'post' => $post,
            'errors' => $errors,
        ]);

    }

    public function delete($id) : void
    {
        $this->checkAuthorisations([UserRoleEnum::ROLE_ADMIN]);

        $post = Post::getIfExist($id);

        if ($post === null){
            $this->webError(404);
        }

        $post->delete();
        $this->redirect('/blog');
    }


}
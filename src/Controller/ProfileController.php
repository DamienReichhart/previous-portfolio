<?php

namespace App\Controller;

use App\Model\Post;
use App\Model\User;

class ProfileController extends Controller
{
    final public function show(int $id) : void
    {
        $user = User::getIfExist($id);

        if ($user == null){
            $this->webError(404);
        }

        $posts = Post::getPostedBy($id);

        $this->display('profile/show.twig', [
            'user' => $user,
            'posts' => $posts
        ]);
    }
}
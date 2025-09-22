<?php

namespace App\Controller;

use App\Model\Share;

class ShareController extends Controller
{
    final public function show(int $id) : void
    {

        $share = Share::getList('id','DESC',0,1,[
            'postId' => $id
        ])[0];


        $this->display('share/show.twig', ['imagePath' => $share->getImageLink()]);
    }
}
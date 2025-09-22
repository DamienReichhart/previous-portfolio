<?php

namespace App\Controller;

use App\Model\Post;

class SearchController extends Controller
{
    final public function index() : void
    {

        $arg = $_POST['research'];
        $postSearchByTitle = Post::getList('createAt','DESC',0,10, [
        'title LIKE' => "%$arg%",
                ]);

        $postSearchByTag = Post::getList('createAt','DESC',0,10, [
            'tag LIKE' => "%$arg%",
        ]);
        $combinedResults = array_merge($postSearchByTitle, $postSearchByTag);
        $combinedResults = array_unique($combinedResults, SORT_REGULAR);

        usort($combinedResults, function($a, $b) {
            return strtotime($b->getCreateAt()) - strtotime($a->getCreateAt());
        });
        $this->display('post/search/index.twig', [
            'posts' => $combinedResults,
            'research' => $_POST['research']
        ]);

    }
}
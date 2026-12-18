<?php

namespace App\Http\Controllers\Post\ListPost;

use App\Models\Post;
use App\UseCase\ListPost\Handler;
use Illuminate\Http\Request;

class ListPostController
{
    public function listPostPage(): string
    {
        $useCase = new Handler();
        return $useCase->listPost();
    }

    public function deletePost(Request $request): string
    {
        $useCase = new Handler();
        $useCase($request['id']);
        return '<span style="color: green">Пост успешно удален</span>';
    }

}

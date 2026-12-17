<?php

namespace App\Http\Controllers\comment\ListCommentOnPost;

use App\Models\Comment;
use App\UseCase\ListComment\Handler;

class ListCommentOnPostController
{
    public function listCommentOnPost(): string
    {
        $useCase = new Handler();
        return $useCase->ListCommentForPost();

    }

}

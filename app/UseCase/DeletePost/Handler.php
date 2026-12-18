<?php

namespace App\UseCase\DeletePost;

use App\Models\Post;

class Handler
{
    public function __invoke(int $id): void
    {
        $post = Post::find($id);
        $post->delete();
    }

}

<?php

namespace App\UseCase\EditPost;

use App\Models\Post;

class Handler
{
    public function __invoke(int $id, string $title, string $description) : void
    {
        $post = Post::find($id);
        $post->updatePost($title, $description);
        $post->save();
    }

}

<?php

namespace App\UseCase\NewPost;

use App\Models\Post;

class Handler
{
    public function __invoke(string $title, string $description) : void
    {
        $post = Post::factoryCreate($title, $description);
        $post->save();
    }

}

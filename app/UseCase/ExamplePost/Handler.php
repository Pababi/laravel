<?php

namespace App\UseCase\ExamplePost;

use App\Models\Post;

class Handler
{
    public function __invoke(string $id) : string
    {
        $post = Post::find($id);
        $post->title = $post->title . 'Аппельсин.';
        $post->save();
        return "Это страница просмотра поста ". $post->title;
    }

}

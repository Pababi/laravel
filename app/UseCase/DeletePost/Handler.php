<?php

namespace App\UseCase\DeletePost;

use App\Models\Post;

class Handler
{
    /**
     * @throws DeletePostException
     */
    public function __invoke(int $id): void
    {
        $post = Post::find($id);
        if (is_null($post)) {
            throw new DeletePostException("В базе данных не найден данный ID:$id");
        }
        $post->delete();
    }

}

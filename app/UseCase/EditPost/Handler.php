<?php

namespace App\UseCase\EditPost;

use App\Models\Post;

class Handler
{
    /**
     * @throws EditPostException
     */
    public function __invoke(int $id, string $title, string $description): void
    {
        $post = Post::find($id);
        if (is_null($post)) {
            throw new EditPostException("В базе данных не найден данный ID:$id"
            );
        }
        $post->updatePost($title, $description);
        $post->save();
    }

}

<?php

namespace App\UseCase\CommentForPost;

use App\Models\Comment;
use App\Models\Post;

class Handler
{
    /**
     * @throws CommentForPostException
     */
    public function __invoke(string $name, string $email, string $topic, string $text, int $id): void
    {
        $comment = Comment::createComment($name, $email, $topic, $text);
        $post = Post::find($id);
        if (is_null($post)) {
            throw new CommentForPostException("Данный id:$id, не был найден в базе данных");
        }
        $post->comments()->save($comment);

    }

}

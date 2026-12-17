<?php

namespace App\UseCase\CommentForPost;

use App\Models\Comment;
use App\Models\Post;

class Handler
{
    public function __invoke(string $name, string $email, string $topic, string $text, int $id): void
    {
        $comment = Comment::createComment($name, $email, $topic, $text);
        $post = Post::find($id);
        $post->comments()->save($comment);

    }

}

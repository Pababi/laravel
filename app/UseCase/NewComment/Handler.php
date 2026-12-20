<?php

namespace App\UseCase\NewComment;

use App\Models\Comment;

class Handler
{
    /**
     * @throws CommentEmailException
     */
    public function __invoke(string $name, string $email, string $topic, string $text): void
    {
        if (str_contains($email, '@') === false) {
            throw new CommentEmailException('Строка должна содержать знак @');
        }
        $comment = Comment::createComment($name, $email, $topic, $text);
        $comment->save();
    }

}

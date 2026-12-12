<?php

namespace App\UseCase\EditComment;

use App\Models\Comment;
use Exception;


class Handler
{

    /**
     * @throws CommentException
     * @throws Exception
     */
    public function __invoke(int $id, string $name, string $text, string $topic) : void
    {
        $comment = comment::find($id);
        if ($name == 'abv') {
            throw new Exception('Имя не может быть "abv"');
        }
        if (is_null($comment)) {
            throw new CommentException("Комментарий с id $id не найден");
        }
        $comment->updateComment($name, $text, $topic);
        $comment->save();
    }

}

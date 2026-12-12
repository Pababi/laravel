<?php

namespace App\UseCase\EditComment;

use App\Models\Comment;
use Exception;


class Handler
{
    /**
     * @throws Exception
     */
    public function __invoke(int $id, string $name, string $text, string $topic)
    {
        $comment = comment::find($id);
        if (is_null($comment)) {
            throw new Exception("Комментарий с id $id не найден");
        }
        $comment->updateComment($name, $text, $topic);
        $comment->save();
    }

}

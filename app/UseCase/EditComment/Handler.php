<?php

namespace App\UseCase\EditComment;

use App\Models\Comment;

class Handler
{
    public function __invoke(int $id, string $name, string $text, string $topic)
    {
        $comment = comment::find($id);
        $comment->updateComment($name, $text, $topic);
        $comment->save();
    }

}

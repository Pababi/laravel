<?php

namespace App\Http\Controllers\comment\ListCommentOnPost;

use App\Models\Comment;

class ListCommentOnPostController
{
    public function listCommentOnPost(): string
    {
        $heading = '<h2>Список всех комментариев</h2>';

        $listComment = '';
        foreach (Comment::all() as $comment)
        {
            $listComment .= '<br>'.
            'ID: ' . $comment->id . '<br>'.
            'Имя: ' . $comment->name . '<br>'.
            'Email: ' . $comment->email . '<br>'.
            'Тема: ' . $comment->topic . '<br>'.
            'Комментарий: '. $comment->text . '<br>'.
            'Id поста: ' . $comment->post->id . '<br>'.
            'Заголовок поста: ' . $comment->post->title . '<br>';

        }
        return $heading . $listComment;

    }

}

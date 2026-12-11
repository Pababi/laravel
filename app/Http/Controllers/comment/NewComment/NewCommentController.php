<?php

namespace App\Http\Controllers\comment\NewComment;

use App\Models\Comment;

class NewCommentController
{
    public function newComment(): string
    {
        $result = '<form method="post" action="/comment">
        <input type="text" name="name" placeholder="Имя">
        <input type="text" name="email" placeholder="Эл. почта">
        <input type="text" name="topic" placeholder="Тема">
        <input type="text" name="text" placeholder="Комментарий">
        <input type="submit">
        </form>';

        $listErrors = '';
        $errors = session('errors', collect());
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color: red;">' . $message . '</span>' . '<br>';
            }
        }
        return $result. $listErrors;
    }
    public function postCommentForm(NewCommentRequest $request): string
    {
        $comment = Comment::createComment($request['name'], $request['email'], $request['topic'], $request['text']);
        $comment ->save();
        return '<span style="color:green"> Пост успешно добавлен </span>';
    }
}

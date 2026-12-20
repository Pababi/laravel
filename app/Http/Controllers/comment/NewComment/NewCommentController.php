<?php

namespace App\Http\Controllers\comment\NewComment;

use App\Models\Comment;
use App\UseCase\EditComment\CommentException;
use App\UseCase\NewComment\CommentEmailException;
use App\UseCase\NewComment\Handler;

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
        $useCase = new Handler();
        try {$useCase($request['name'], $request['email'], $request['topic'], $request['text']);
        return '<span style="color:green"> Пост успешно добавлен </span>';
        } catch (CommentEmailException $e) {
            return '<span style="color:red">' . $e->getMessage() . '</span>';
        }
    }
}

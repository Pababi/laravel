<?php

namespace App\Http\Controllers\comment\EditComment;

use App\Models\Comment;
use App\UseCase\EditComment\CommentException;
use App\UseCase\EditComment\Handler;

class EditCommentController
{
    public function editCommentForm(): string
    {
        $result = '<form method="POST" action="/editcomment">
        <input type="text" name="id" placeholder="id из базы данных">
        <input type="text" name="name" placeholder="Изменить имя">
        <input type="text" name="topic" placeholder="Изменить тему">
        <input type="text" name="text" placeholder="Изменить комментарий">
        <input type="submit"><br>';
        $listComment = '';
        foreach (Comment::all() as $comment) {
            $listComment .= 'id: ' . $comment->id . '<br>' .
                'Имя: ' . $comment->name . '<br>' .
                'Тема: ' . $comment->topic . '<br>' .
                'Text: ' . $comment->text . '<br>';
        }
        $listErrors = '';
        $errors = session('errors', collect());
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color: red;">' . $message . '</span><br>';
            }
        }
        return $result . $listErrors . $listComment;
    }

    public function editCommentFormPost(EditCommentRequest $request): string
    {
        $useCase = new Handler();
        try {
            $useCase($request['id'], $request['name'], $request['topic'], $request['text']);
            return '<span style="color:green">Комментарий успешно изменен</span>';
        } catch (CommentException $e) {

            return '<span style="color:red">Ошибка комментария ' . $e->getMessage() . '</span>';
        } catch (\Exception $e) {

            return '<span style="color:red">Общая ошибка ' . $e->getMessage() . '</span>';
//        } catch (\Throwable $e) {
//            return '<span style="color:red">Критическая ошибка' . $e->getMessage() . '</span>';
        }
    }

}

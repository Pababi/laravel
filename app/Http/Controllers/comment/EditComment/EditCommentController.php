<?php

namespace App\Http\Controllers\comment\EditComment;

use App\Models\Comment;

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
        $comment = comment::find($request['id']);
        $comment->updateComment($request['name'], $request['text'], $request['topic']);
        $comment->save();
        return '<span style="color:green">Пост успешно изменен</span>';

    }

}

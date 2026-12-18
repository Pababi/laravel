<?php

namespace App\Http\Controllers\Post\EditPost;

use App\Models\Post;
use App\UseCase\EditPost\EditPostException;
use App\UseCase\EditPost\Handler;

class EditPostController
{
    public function editPostForm(): string
    {
//        Post::first()->Comments->toArray(); // пример получения связанных моделей
//        \App\Models\Comment::first()->post->toArray() // Пример получения связанной модели

        $result = '<form method="POST" action="/edit_post">
        <input type="text" name="id" placeholder="id из базы данных"><br>
        <input type="text" name="title" placeholder="Изменить заголовок"><br>
        <input type="text" name="description" placeholder="Изменить описание"><br>
        <input type="text" name="rating" placeholder="Изменить оценку"><br>
        <input type="submit"><br>';

        $listErrors = '';
        $errors = session('errors', collect());
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color: red;">' . $message . '</span><br>';
            }
        }
        return $result . $listErrors;
    }

    public function editPostFormPost(EditPostRequest $request): string
    {
        $useCase = new Handler();
        try {
            $useCase($request['id'], $request['title'], $request['description']);
            return '<span style="color:green">Пост успешно изменен</span>';
        } catch (EditPostException $e) {
            return '<span style="color:red">' . $e->getMessage() . '</span>';
        }
    }
}

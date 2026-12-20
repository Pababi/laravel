<?php

namespace App\Http\Controllers\Category\NewCategory;

use App\Models\Category;
use App\UseCase\NewCategory\CategoryTopicException;
use App\UseCase\NewCategory\Handler;

class NewCategoryController
{
    public function newCategoryForm(): string
    {
        $result = '<form method="post" action="/category">
        <input type="text" name="title" placeholder="Название">
        <input type="text" name="topic" placeholder="Тема">
        <input type="text" name="rating" placeholder="рейтинг">
        <input type="text" name="description" placeholder="Описание">
        <input type="submit">';

        $listErrors = '';
        $errors = session('errors', collect());
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color: red;">' . $message . '</span><br>';
            }
        }
        return $result. $listErrors;
    }

    public function newCategoryFormPost(NewCategoryRequest $request): string
    {
        $useCase = new Handler();
        try {$useCase($request['title'], $request['topic'], $request['description']);
        return '<span style="color:green"> Пост успешно добавлен </span>';
        } catch (CategoryTopicException $e) {
            return '<span style="color:red">' . $e->getMessage() . '</span>';
        }
    }
}

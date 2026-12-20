<?php

namespace App\Http\Controllers\Category\EditCategory;


use App\Models\Categhory;
use App\Models\Category;
use App\UseCase\EditCategory\CategoryException;
use App\UseCase\EditCategory\CategoryExceptionTopic;
use App\UseCase\EditCategory\Handler;

class EditCategoryController
{
    public function editCategoryForm(): string
    {
        $result = '<form method="POST" action="/editcategory">
        <input type="text" name="id" placeholder="id из базы данных">
        <input type="text" name="title" placeholder="Изменить название">
        <input type="text" name="topic" placeholder="Изменить тему">
        <input type="text" name="description" placeholder="Изменить описание">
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

    public function editCategoryFormPost(EditCategoryRequest $request): string
    {
        $useCase = new Handler();
        try {
            $useCase($request['id'], $request['title'], $request['topic'], $request['description']);
            return '<span style="color:green">Пост успешно изменен</span>';
        } catch (CategoryException $e) {
            return '<span style="color:red">Произошла ошибка: ' . $e->getMessage() . '</span>';
        } catch (CategoryExceptionTopic $e) {
            return '<span style="color:red">Допущенна ошибка при вводе: ' . $e->getMessage() . '</span>';
        }
    }
}

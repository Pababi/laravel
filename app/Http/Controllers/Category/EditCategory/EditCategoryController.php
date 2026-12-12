<?php

namespace App\Http\Controllers\Category\EditCategory;


use App\Models\Categhory;
use App\Models\Category;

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
                $listErrors .=  '<span style="color: red;">' . $message . '</span><br>';
            }
        }
        return $result . $listErrors;
    }

    public function editCategoryFormPost(EditCategoryRequest $request): string
    {
        $category = Category::find($request['id']);
        $category->updateCategory($request['title'], $request['topic'], $request['description']);
        $category->save();
        return '<span style="color:green">Пост успешно изменен</span>';
    }
}

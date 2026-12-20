<?php

namespace App\UseCase\EditCategory;

use App\Models\Category;

class Handler
{
    /**
     * @throws CategoryException
     * @throws CategoryExceptionTopic
     */
    public function __invoke(int $id, string $title, string $topic, string $description): void
    {
        $category = Category::find($id);
        if (is_null($category)) {
            throw new CategoryException('В базе данных не удалось найти такой id: ' . $id);
        }
        if (is_numeric($topic)) {
            throw new CategoryExceptionTopic('Тема не может содержать число');
        }
        $category->updateCategory($title, $topic, $description);
        $category->save();
    }

}

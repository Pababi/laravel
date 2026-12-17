<?php

namespace App\UseCase\EditCategory;

use App\Models\Category;

class Handler
{
    public function __invoke(int $id, string $title, string $topic, string $description): void
    {
        $category = Category::find($id);
        $category->updateCategory($title, $topic, $description);
        $category->save();
    }

}

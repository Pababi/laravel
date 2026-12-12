<?php

namespace App\UseCase\NewCategory;

use App\Models\Category;

class Handler
{
    public function __invoke(string $title, string $topic, string $description)
    {
        $category = Category::createCategory($title, $topic, $description);
        $category->save();
    }

}

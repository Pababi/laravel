<?php

namespace App\UseCase\NewCategory;

use App\Models\Category;

class Handler
{
    /**
     * @throws CategoryTopicException
     */
    public function __invoke(string $title, string $topic, string $description) : void
    {
        $category = Category::createCategory($title, $topic, $description);
        if (is_numeric($topic))
        {
            throw new CategoryTopicException('В теме не может быть чисел');
        }
        $category->save();
    }

}

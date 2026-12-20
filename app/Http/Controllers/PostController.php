<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\UseCase\ExamplePost\Handler;

class PostController
{
    public function index():string
    {
        $post = new Post();
$post->title = 'Заголовок 3';
$post->description = 'Описание';
$post->rating = 'Хороший';
$post->save();
        return "Это страница post контроллера";
    }

    public function show(string $id): string
    {
        $useCase = new Handler();
        return $useCase($id);
    }

}

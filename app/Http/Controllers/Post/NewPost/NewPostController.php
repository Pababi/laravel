<?php

namespace App\Http\Controllers\Post\NewPost;

use App\Models\Post;
use App\UseCase\NewPost\Handler;

class NewPostController
{
    public function newPostForm(): string
    {
        $result = '<form method="POST" action="/new_post">
<input type="text" name="title" placeholder="Заголовок">
<input type="text" name="description" placeholder="Описание">
<input type="text" name="rating" placeholder="Рейтинг">
<input type="submit">
</form>';

        $listErrors = '';
        $errors = session('errors', collect());
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color: red;">' . $message . '</span>' . '<br>';
            }
        }
        return $result . $listErrors;
    }

    public function newPostFromPost(NewPostRequest $request): string
    {
//        $post = new Post();
//        $post->title = $request['title'];
//        $post->description = $request['description'];
//        $post->rating = $request['rating'];
        $useCase = new Handler();
        $useCase($request['title'], $request['description'],);
        return '<span style="color:green"> Пост успешно добавлен </span>';
    }
}

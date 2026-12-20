<?php

namespace App\Http\Controllers\Post\ReadPost;

use App\Models\Comment;
use App\Models\Post;
use App\UseCase\ReadPost\HandlerRead;
use App\UseCase\ListPost\Handler;
use App\UseCase\ReadPost\ReadPostException;
use Illuminate\Http\Request;

class ReadPostController
{
    public function readPostForm(): string
    {
        $result = '<form method="POST" action="/read-post">
        <input type="text" placeholder="id из базы данных" name="id">
        <input type="submit"><br>';
        $listErrors = '';
        $errors = session('errors', collect());
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color: red">' . $message . '</span> <br>';
            }
        }
        return $result . $listErrors;

    }

    public function readPostFormPost(ReadPostRequest $request): string
    {
        $useCase = new HandlerRead();
        try {
        return $useCase($request['id']);} catch (ReadPostException $e)
        {
            return '<span style="color: red">' . $e->getMessage() . '</span>';
        }
    }

    public function delete(Request $request): string
    {
        $useCaseDelete = new Handler();
        $useCaseDelete($request['id']);
        return '<span style="color: green">Пост успешно удален</span>';
    }

}

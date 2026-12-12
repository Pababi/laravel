<?php

namespace App\Http\Controllers\Post\ReadPost;

use App\Models\Comment;
use App\Models\Post;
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
        $posts = Post::find($request['id']);
        $post = '<h3>Сам пост</h3>' .
            'id: ' . $posts->id . '<br>' .
            'Заголовок(до): ' . $posts->title . '<br>' .
            'Описание(до): ' . $posts->description . '<br>' .
            'Рейтинг(до): ' . $posts->rating . '<br>' .
            '<form method="POST" action="/read-post-delete">
<input type="hidden" name="id" value="' . $posts->id . '">
<input type="submit" value="Удалить"></form>';
        $listComments = '';
        $header = '';
        if ($posts->comments->count() > 0) {
            $header = '<h4>Комментарий к посту</h4>';
            foreach ($posts->comments as $comment) {
                $listComments .= 'Имя комментатора: ' . $comment->name . '<br>' .
                    'Эл.почта: ' . $comment->email . '<br>' .
                    'Тема: ' . $comment->topic . '<br>' .
                    'Комментарий:' . $comment->text . '<br>';
            }
        }
        return $post . $header . $listComments;
    }

    public function delete(Request $request): string
    {
        $posts = Post::find($request['id']);
        $posts->delete();
        return '<span style="color: green">Пост успешно удален</span>';
    }

}

<?php

namespace App\Http\Controllers\Post\ListPost;

use App\Models\Post;
use Illuminate\Http\Request;

class ListPostController
{
    public function listPostPage(): string
    {
        $header = '<h2>Список всех постов</h2>';
        $listPost = '';
        foreach (Post::all() as $post) {
            $listPost .= '<br>'.
            'ID: ' . $post->id . '<br>'.
             'Title: ' . $post->title . '<br>'.
             'Description: ' . $post->description . '<br>'.
             'Рейтинг: ' . $post->rating . '<br>'.
             '<form method="POST" action="/list-post-delete">
<input type="hidden" name="id" value="' . $post->id . '">
<input type="submit" value="Удалить"></form>';

        }
        return $header . $listPost;

    }

    public function deletePost(Request $request): string
    {
        $post = Post::find($request['id']);
        $post->delete();
        return '<span style="color: green">Пост успешно удален</span>';
    }

}

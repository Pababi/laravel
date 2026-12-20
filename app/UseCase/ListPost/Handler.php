<?php

namespace App\UseCase\ListPost;

use App\Models\Post;

class Handler
{
    public function listPost(): string
    {
        $header = '<h2>Список всех постов</h2>';
        $listPost = '';
        foreach (Post::all() as $post) {
            $listPost .= '<br>' .
                'ID: ' . $post->id . '<br>' .
                'Title: ' . $post->title . '<br>' .
                'Description: ' . $post->description . '<br>' .
                'Рейтинг: ' . $post->rating . '<br>' .
                '<form method="POST" action="/list-post-delete">
<input type="hidden" name="id" value="' . $post->id . '">
<input type="submit" value="Удалить"></form>';

        }
        return $header . $listPost;
    }
    public function __invoke($id) : void
    {
        $post = Post::find($id);
        $post->delete();
    }

}

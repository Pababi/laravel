<?php

namespace App\UseCase\ReadPost;

use App\Models\Post;

class HandlerRead
{
    /**
     * @throws ReadPostException
     */
    public function __invoke(string $id, ) : string
    {
        $posts = Post::find($id);
        if (is_null($posts)) {
            throw new ReadPostException("В базе данных данного не найден данный ID:$id");
        }
        $post = '<h3>Сам пост</h3>' .
            'id: ' . $posts->id . '<br>' .
            'Заголовок(до): ' . $posts->title . '<br>' .
            'Описание(до): ' . $posts->description . '<br>' .
            'Рейтинг(до): ' . $posts->rating . '<br>' .
            '<form method="POST" action="/read-post-delete">
<input type="hidden" name="id" value="' . $posts->id . '">
<input type="submit" value="Удалить"></form>';
        $listComments = null;
        $header = null;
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


}


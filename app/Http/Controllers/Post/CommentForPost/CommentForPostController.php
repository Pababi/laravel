<?php

namespace App\Http\Controllers\Post\CommentForPost;

use App\Models\Comment;
use App\Models\Post;

class CommentForPostController
{
    public function commentForPostForm(): string
    {
        $result = '<form method="POST" action="/commentforpost">
        <input type="text" name="id" placeholder="id поста к которому нужно привязать">
        <input type="text" name="name" placeholder="Имя">
        <input type="text" name="email" placeholder="Эл. почта">
        <input type="text" name="topic" placeholder="Тема">
        <input type="text" name="text" placeholder="Комментарий">
        <input type="submit">
        </form>';
        $listErrors = '';
        $errors = session('errors', collect());
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $error) {
                $listErrors .= '<span style="color:red;">' . $error . '</span><br>';
            }
        }
        return $result . $listErrors;
    }

    public function commentForPostFormPost(CommentForPostRequest $request): string
    {
        $comment = Comment::createComment($request['name'], $request['email'], $request['topic'], $request['text']);
        $post = Post::find($request['id']);
        $post->comments()->save($comment);
        return 'Комментарий был успешно создан';
    }

}

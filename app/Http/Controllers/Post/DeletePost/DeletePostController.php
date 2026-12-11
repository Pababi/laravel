<?php

namespace App\Http\Controllers\Post\DeletePost;

use App\Models\Post;

class DeletePostController
{
    public function deletePostForm(): string
    {
        $result = '<form method="POST" action="/post_delete">
        <input type="text" name="id" size="25" placeholder="Ведите id поста для удаления">
        <input type="submit" value="Удалить"></form>';
        $listErrors = '';
        $errors = session('errors', collect());
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color: red">' . $message . '</span><br>';
            }
        }
        return $result . $listErrors;
    }

    public function deletePostFormPost(DeletePostRequest $request): string
    {
        $post = Post::find($request['id']);
        $post->delete();
        return '<label style="color: green">Пост удален</label>';
    }

}

<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class PageController
{
    public function showHome(): string
    {
        $result = '<form method="post" action="/skills">
<input type="text" value="Create Post" name="title">
<input type="text" value="Описание" name="description">
<button>Отправить</button>
</form>';
        return $result;
    }
    public function showSkills(int $id): string {
        return 'Текущий id='. $id;
    }
    public function createPost(Request $request):string {
        $array=$request->all();
        var_dump($array);
        return $array['title'].
        dd($array['description']).
        dd($request->all());
    }
}

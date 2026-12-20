<?php

namespace App\Http\Controllers;

use App\UseCase\Math\Handler;
use Illuminate\Http\Request;
use Illuminate\Validation\Validator;

class MathController
{
    public function mathForm(): string
    {
        $result = '<form method="POST" action="/math">
      <input type="text" name="a" placeholder="Значение а">
        <input type="text" name="b"  placeholder="Значение b">
        <input type="text" name="c"  placeholder="Значение c">
        <input type="text" name="surname" placeholder="Фамилия">
        <input type="text" name="name" placeholder="Имя">
        <input type="submit">
        </form>';

        $listErrors = null;
        // Или так (более безопасно)
        $errors = session('errors', collect()); // Если ошибок нет - пустая коллекция

        // Теперь можно использовать $errors
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= "<span style=\"color: red;\">$message</span>" . '<br>'; // или добавить в HTML
            }
        }
        return $result . $listErrors;
    }

    public function mathFormPost(Request $request): string
    {

        $validated = $request->validate([

            'a' => ['required', 'integer'],
            'b' => ['required', 'integer'],
            'c' => ['required', 'integer'],
            'surname' => ['required', 'min:3', 'ascii', 'max:17'],
            'name' => ['required', 'min:3', 'ascii', 'max:58'],
        ]);
        $useCase = new Handler();
        return $useCase($validated['a'], $validated['b'], $validated['c'], $validated['surname'], $validated['name']);
    }

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Validator;

class MathController
{
    private function quadraticEquation(int $a, int $b, int $c, string $name, string $surname): string
    {
        $d = $b * $b - 4 * $a * $c;
        $result = "Ваша фамилия - " . $surname . "<br>" .
            "Ваше имя - " . $name . "<br>" .
            "a= " . $a . "<br>" .
            "b= " . $b . "<br>" .
            "c= " . $c . "<br>" .
            "d= " . $d . "<br>";


        if ($d < 0) {
            return $result . "D меньше 0<br>Действительных корней нет<br>";
        }

        if ($d == 0) {
            $x = -$b / (2 * $a);
            return $result . "D равно 0<br>x = " . $x . "<br>";
        }

        $sqrtD = sqrt($d);
        $x1 = (-$b + $sqrtD) / (2 * $a);
        $x2 = (-$b - $sqrtD) / (2 * $a);
        return $result . "D больше 0<br>x1 = $x1<br>x2 = $x2<br>";
    }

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
        return $this->quadraticEquation($validated['a'], $validated['b'], $validated['c'], $validated['surname'], $validated['name']);
    }

}

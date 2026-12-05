<?php

namespace App\Http\Controllers\equation;

use App\UseCase\Discriminant\Handler;

class EquationController
{
    public function equationForm(): string
    {
//        return 123;
        $html = '
        <form method="POST" action="/equation">
        <input type="text" name="a" placeholder="Значение A">
        <input type="text" name="b" placeholder="Значение B">
        <input type="text" name="c" placeholder="Значение C">
        <input type="submit" value="Посчитать"></form>';
        $result = $html;
        $errors = session('errors', collect());
//        if ($errors && $errors->any()) {
//            foreach ($errors->all() as $message) {
//                $result .= '<span style="color:red">' . $message . '</span>';
//            }
//        }
        return $result;
    }


    public function equationFormPost(EquationRequest $request): string
    {
        $a = $request['a'];
        $b = $request['b'];
        $c = $request['c'];

        $useCase = new Handler();
        $discriminant = $useCase($a, $b, $c);
        $result = 'Дискриминант = ' . $discriminant->discriminant . '<br>';
        $result .= $discriminant->x . '<br>';
        $result .= "Данное решение получено с данных a = $discriminant->a,
        b = $discriminant->b,
        c = $discriminant->c";
        return $result;
    }

}

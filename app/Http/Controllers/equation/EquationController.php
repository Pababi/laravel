<?php

namespace App\Http\Controllers\equation;

use App\UseCase\Discriminant\Handler;

class EquationController
{
    public function equationForm(): string
    {
        $result = '
        <form method="POST" action="/equation">
        <input type="text" name="a" placeholder="Значение A">
        <input type="text" name="b" placeholder="Значение B">
        <input type="text" name="c" placeholder="Значение C">
        <input type="submit" value="Посчитать"></form>';
        return $result;
    }


    public function equationFormPost(EquationRequest $request): string
    {
        $a = $request['a'];
        $b = $request['b'];
        $c = $request['c'];

        $useCase = new Handler();
        $discriminant = $useCase($a, $b, $c);
        $result = 'Дискриминант = ' . $discriminant->discriminant . '<br>'
            . $discriminant->x . '<br>'
            . "Данное решение получено с данных a = $discriminant->a,
        b = $discriminant->b,
        c = $discriminant->c";
        return $result;
    }

}

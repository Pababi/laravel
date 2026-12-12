<?php

namespace App\Http\Controllers\equation;

use App\UseCase\Discriminant\Handler;

class EquationList
{
    public function equationList() : string
    {
        $header = '<h3>Список истории расчётов</h3> <br>';
        $useCode = new Handler();
        $listEquation = $useCode;
        $list = $listEquation->equationList();
        return $header . $list;

    }
}

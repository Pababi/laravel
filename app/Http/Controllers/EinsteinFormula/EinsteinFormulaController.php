<?php

namespace App\Http\Controllers\EinsteinFormula;

use App\UseCase\EinsteinFormula\Handler;

class EinsteinFormulaController
{
    public function einsteinFormulaForm(): string
    {
        $result = '<form action="/einstein" method="post">
        <input type="text" name="weight" placeholder="Масса">
        <input type="submit">
        </form>';

        $listErrors = '';
        $errors = session('errors', collect());
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color: red;">' . $message . '</span>' . '<br>';
            }
        }
        return $result. $listErrors;
    }
    public function einsteinFormulaFormPost(EinsteinFormulaRequest $request): string
    {
        $weight = $request['weight'];
        $useCase = new Handler();
        $einsteinResult = $useCase($weight);
        return 'Вес = '. $einsteinResult->weight . '<br>'.
        'Скорость света = '. $einsteinResult->speedLight . '<br>'.
        'Энергия объекта = '. $einsteinResult->energy . '<br>';
    }

}

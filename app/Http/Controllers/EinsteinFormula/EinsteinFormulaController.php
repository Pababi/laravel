<?php

namespace App\Http\Controllers\EinsteinFormula;

use App\UseCase\EinsteinFormula\Handler;

class EinsteinFormulaController
{
    public function einsteinFormulaForm(): void
    {
        $html = '<form action="/einstein" method="post">
        <input type="text" name="weight" placeholder="Масса">
        <input type="submit">
        </form>';

        echo $html;

        $errors = session('errors', collect());
        if ($errors && $errors->any()) {
            foreach ($errors->all() as $message) {
                echo '<span style="color: red;">' . $message . '</span>' . '<br>';
            }
        }

    }
    public function einsteinFormulaFormPost(EinsteinFormulaRequest $request): void
    {
        $weight = $request['weight'];
        $useCase = new Handler();
        $einsteinResult = $useCase($weight);
        echo 'Вес = '. $einsteinResult->weight . '<br>';
        echo 'Скорость света = '. $einsteinResult->speedLight . '<br>';
        echo 'Энергия объекта = '. $einsteinResult->energy . '<br>';
    }

}

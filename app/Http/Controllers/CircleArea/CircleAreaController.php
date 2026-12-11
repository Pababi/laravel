<?php

namespace App\Http\Controllers\CircleArea;

use App\UseCase\CircleArea\Handler;

class CircleAreaController
{

    public function circleForm(): string
    {
        $result = '<form method="POST" action="/circle">
      <input type="text" name="radius" placeholder="Значение r">
        <input type="submit">
        </form>';

        $listErrors = '';
        $errors = session('errors', collect()); // Если ошибок нет - пустая коллекция
        // Теперь можно использовать $errors
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color: red;">' . $message . '</span>' . '<br>';
            } // или добавить в HTML
        }
        return $result . $listErrors;
    }

    public function circleFormPost(CircleAreaRequest $request): string
    {
        $radius = $request['radius'];
        $useCase = new Handler();
        $areaResult = $useCase($radius);
        return 'Радиус = '. $areaResult->radius . '<br>'.
        'Число Пи = '. $areaResult->pi . '<br>'.
        'Площадь круга = '. $areaResult->area . '<br>';

    }
}

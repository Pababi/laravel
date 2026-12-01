<?php

namespace App\Http\Controllers\CircleArea;

use App\UseCase\CircleArea\Handler;

class CircleAreaController
{

    public function circleForm(): void
    {
        $html = '<form method="POST" action="/circle">
      <input type="text" name="radius" placeholder="Значение r">
        <input type="submit">
        </form>';
        echo $html;

        // Или так (более безопасно)
        $errors = session('errors', collect()); // Если ошибок нет - пустая коллекция

        // Теперь можно использовать $errors
        if ($errors && $errors->any()) {
            foreach ($errors->all() as $message) {
                echo '<span style="color: red;">' . $message . '</span>' . '<br>';
            } // или добавить в HTML
        }
    }

    public function circleFormPost(CircleAreaRequest $request): void
    {
        $radius = $request['radius'];
        $useCase = new Handler();
        $areaResult = $useCase($radius);
        echo 'Радиус = '. $areaResult->radius . '<br>';
        echo 'Число Пи = '. $areaResult->pi . '<br>';
        echo 'Площадь круга = '. $areaResult->area . '<br>';

    }
}

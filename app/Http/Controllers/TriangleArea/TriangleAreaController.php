<?php

namespace App\Http\Controllers\TriangleArea;

use App\UseCase\TriangleArea\Handler;

class TriangleAreaController
{


    public function triangleAreaForm(): void
    {
        $html = '<form method="POST" action="/triangle">
        <input type="text" name="length" placeholder="Длина основания a">
        <input type="text" name="height" placeholder="Высота h">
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

    public function triangleAreaFormPost(TriangleAreaRequest $request): void
    {
        $height = $request['height'];
        $length = $request['length'];
        $useCase = new Handler();
        $area = $useCase($height, $length);

        echo 'Высота = ' . $area->height. '<br>';
        echo 'Длина основания = ' . $area->length . '<br>';
        echo 'Площадь треугольника = ' . $area->area;
        echo 'Площадь двух треугольников = '. $area->area*2;
    }


}

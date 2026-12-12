<?php

namespace App\Http\Controllers\TriangleArea;

use App\UseCase\TriangleArea\Handler;

class TriangleAreaController
{


    public function triangleAreaForm(): string
    {
        $result = '<form method="POST" action="/triangle">
        <input type="text" name="length" placeholder="Длина основания a">
        <input type="text" name="height" placeholder="Высота h">
        <input type="submit">
        </form>';


        $listErrors = null;
        $errors = session('errors', collect());

        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color: red;">' . $message . '</span>' . '<br>';
            }
        }
        return $result . $listErrors;
    }

    public function triangleAreaFormPost(TriangleAreaRequest $request): string
    {
        $height = $request['height'];
        $length = $request['length'];
        $useCase = new Handler();
        $area = $useCase($height, $length);

        return 'Высота = ' . $area->height . '<br>'.
         'Длина основания = ' . $area->length . '<br>'.
         'Площадь треугольника = ' . $area->area. '<br>'.
         'Площадь двух треугольников = ' . $area->area * 2;
    }


}

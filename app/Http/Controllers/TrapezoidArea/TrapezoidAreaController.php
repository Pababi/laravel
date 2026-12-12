<?php

namespace App\Http\Controllers\TrapezoidArea;

use App\UseCase\TrapezoidArea\Handler;

class TrapezoidAreaController
{


    public function trapezoidAreaForm(): string
    {
        $result = '<form action="/trapezoid" method="POST">
     <input type="text" name="lengthA" placeholder="Длина А">
     <input type="text" name="lengthB" placeholder="Длина B">
     <input type="text" name="height" placeholder="Высота">
     <input type="submit">
     </form>';

        $listErrors = '';
        $errors = session('errors', collect());
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color: red;">' . $message . '</span>' . '<br>';
            }
        }
        return $result . $listErrors;
    }

    public function trapezoidAreaFormPost(TrapezoidAreaRequest $request): string
    {
        $lengthA = $request['lengthA'];
        $lengthB = $request['lengthB'];
        $height = $request['height'];
        $useCase = new Handler();
        $trapezoidArea = $useCase($lengthA, $lengthB, $height);
        return 'Длина A= ' . $trapezoidArea->lengthA . '<br>' .
            'Длина B= ' . $trapezoidArea->lengthB . '<br>' .
            'Высота = ' . $trapezoidArea->height . '<br>' .
            'Площадь трапеции = ' . $trapezoidArea->trapezoidArea . '<br>';
    }

}

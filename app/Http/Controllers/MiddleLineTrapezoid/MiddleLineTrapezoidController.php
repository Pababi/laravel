<?php

namespace App\Http\Controllers\MiddleLineTrapezoid;

use App\UseCase\MiddleLineTrapezoid\Handler;

class MiddleLineTrapezoidController
{

    public function middleLineTrapezoidForm(): string
    {
        $result = '<form action="/middle" method="POST">
     <input type="text" name="lengthA" placeholder="Длина А">
     <input type="text" name="lengthB" placeholder="Длина B">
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

    public function middleLineTrapezoidFormPost(MiddleLineTrapezoidRequst $request): string
    {
        $lengthA = $request['lengthA'];
        $lengthB = $request['lengthB'];
        $useCase = new Handler();
        $middleLength = $useCase($lengthA, $lengthB);
        return 'Длина A= ' . $middleLength->lengthA . '<br>' .
            'Длина B= ' . $middleLength->lengthB . '<br>' .
            'Длина средней линии= ' . $middleLength->middleLength . '<br>';
    }
}

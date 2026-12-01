<?php

namespace App\Http\Controllers\MiddleLineTrapezoid;

use App\UseCase\MiddleLineTrapezoid\Handler;

class MiddleLineTrapezoidController
{

    public function middleLineTrapezoidForm(): void
    {
        $html = '<form action="/middle" method="POST">
     <input type="text" name="lengthA" placeholder="Длина А">
     <input type="text" name="lengthB" placeholder="Длина B">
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

    public function middleLineTrapezoidFormPost(MiddleLineTrapezoidRequst $request): void
    {
        $lengthA = $request['lengthA'];
        $lengthB = $request['lengthB'];
        $useCase = new Handler();
        $middleLength = $useCase($lengthA, $lengthB);
        echo 'Длина A= ' . $middleLength->lengthA . '<br>';
        echo 'Длина B= ' . $middleLength->lengthB . '<br>';
        echo 'Длина средней линии= ' . $middleLength->middleLength . '<br>';
    }
}

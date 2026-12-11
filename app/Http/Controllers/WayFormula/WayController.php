<?php

namespace App\Http\Controllers\WayFormula;

use App\UseCase\WayFormula\Handler;

class WayController
{


    public function wayForm(): string
    {
        $result = '<form action="/way" method="POST">
     <input type="text" name="speed" placeholder="Скорость">
     <input type="text" name="time" placeholder="Время">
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

    public function wayFormPost(WayRequest $request): string
    {
        $speed = $request['speed'];
        $time = $request['time'];
        $useCase = new Handler();
        $way = $useCase($speed, $time);

        return 'Скорость = ' . $way->speed . '<br>' .
            'Время = ' . $way->time . '<br>' .
            'Путь = ' . $way->way . '<br>';
    }

}

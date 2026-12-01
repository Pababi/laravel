<?php

namespace App\Http\Controllers\WayFormula;

use App\UseCase\WayFormula\Handler;

class WayController
{


    public function wayForm(): void
    {
        $html = '<form action="/way" method="POST">
     <input type="text" name="speed" placeholder="Скорость">
     <input type="text" name="time" placeholder="Время">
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

    public function wayFormPost(WayRequest $request): void
    {
        $speed = $request['speed'];
        $time = $request['time'];
        $useCase = new Handler();
        $way = $useCase($speed, $time);

        echo 'Скорость = ' . $way->speed . '<br>';
        echo 'Время = ' . $way->time . '<br>';
        echo 'Путь = ' . $way->way . '<br>';
    }

}

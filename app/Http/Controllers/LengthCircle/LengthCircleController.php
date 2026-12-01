<?php

namespace App\Http\Controllers\LengthCircle;

use App\UseCase\LengthCircle\Handler;

class LengthCircleController
{


    public function lengthCircleForm(): void
    {
        $html = '<form method="POST" action="/length_circle">
        <input type="text" name="radius" placeholder="Радиус">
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

    public function lengthCircleFormPost(LengthCircleRequest $request): void
    {
        $radius = $request['radius'];
        $useCase = new Handler();
        $lengthCircleResult = $useCase($radius);
        echo 'Радиус = ' . $lengthCircleResult->radius . '<br>';
        echo 'Число пи = ' . $lengthCircleResult->pi . '<br>';
        echo 'Длина окружности = ' . $lengthCircleResult->lengthCircle . '<br>';
    }

}

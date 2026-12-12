<?php

namespace App\Http\Controllers\LengthCircle;

use App\UseCase\LengthCircle\Handler;

class LengthCircleController
{


    public function lengthCircleForm(): string
    {
        $result = '<form method="POST" action="/length_circle">
        <input type="text" name="radius" placeholder="Радиус">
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

    public function lengthCircleFormPost(LengthCircleRequest $request): string
    {
        $radius = $request['radius'];
        $useCase = new Handler();
        $lengthCircleResult = $useCase($radius);
        return 'Радиус = ' . $lengthCircleResult->radius . '<br>' .
            'Число пи = ' . $lengthCircleResult->pi . '<br>' .
            'Длина окружности = ' . $lengthCircleResult->lengthCircle . '<br>';
    }

}

<?php

namespace App\Http\Controllers\MainDiagonalCube;

use App\UseCase\MainDiagonalCube\Handler;

class MainDiagonalCubeController
{

    public function mainDiagonalCubeForm(): string
    {
        $result = '<form method="POST" action="/diagonal">
        <input type="text" name="length" placeholder="Длина стороны">
        <input type="submit">
        </form>';

        $listErrors = '';
        $errors = session('errors', collect());
        if ($errors && $errors->isNotEmpty()) {
            foreach ($errors->all() as $message) {
                $listErrors .= '<span style="color:red;">' . $message . '</span>' . '<br>';
            }
        }
        return $result . $listErrors;
    }

    public function mainDiagonalCubeFormPost(MainDiagonalCubeRequest $request): string
    {
        $length = $request['length'];
        $useCase = new Handler();
        $diagonal = $useCase($length);
        return 'Длина = ' . $diagonal->length . '<br>'.
        'Главная диагональ куба = ' . $diagonal->diagonal . '<br>';
    }

}

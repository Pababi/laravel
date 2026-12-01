<?php

namespace App\Http\Controllers\MainDiagonalCube;

use App\UseCase\MainDiagonalCube\Handler;

class MainDiagonalCubeController
{

    public function mainDiagonalCubeForm(): void
    {
        $html = '<form method="POST" action="/diagonal">
        <input type="text" name="length" placeholder="Длина стороны">
        <input type="submit">
        </form>';
        echo $html;
        $errors = session('errors', collect());
        if ($errors && $errors->any()) {
            foreach ($errors->all() as $message) {
                echo '<span style="color:red;">' . $message . '</span>' . '<br>';
            }
        }
    }

    public function mainDiagonalCubeFormPost(MainDiagonalCubeRequest $request): void
    {
        $length = $request['length'];
        $useCase = new Handler();
        $diagonal = $useCase($length);
        echo 'Длина = ' . $diagonal->length . '<br>';
        echo 'Главная диагональ куба = ' . $diagonal->diagonal . '<br>';
    }

}

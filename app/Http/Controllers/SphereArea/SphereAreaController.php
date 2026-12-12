<?php

namespace App\Http\Controllers\SphereArea;

use App\UseCase\SphereArea\Handler;

class SphereAreaController
{


    public function sphereAreaForm(): string
    {
        $result = '<form action="/sphere" method="POST">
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

    public function sphereAreaFormPost(SphereAreaRequest $request): string
    {
        $radius = $request['radius'];
        $useCase = new Handler();
        $sphereArea = $useCase($radius);
        return 'Радиус = ' . $sphereArea->radius . '<br>' .
            'π= ' . pi() . '<br>' .
            'Площадь сферы = ' . $sphereArea->sphereArea . '<br>';
    }

}

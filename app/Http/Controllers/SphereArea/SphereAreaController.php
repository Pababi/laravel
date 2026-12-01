<?php

namespace App\Http\Controllers\SphereArea;

use App\UseCase\SphereArea\Handler;

class SphereAreaController
{


    public function sphereAreaForm(): void
    {
        $html = '<form action="/sphere" method="POST">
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

    public function sphereAreaFormPost(SphereAreaRequest $request):void
    {
        $radius = $request['radius'];
        $useCase = new Handler();
        $sphereArea = $useCase($radius);
        echo 'Радиус = '. $sphereArea->radius . '<br>';
        echo 'π= '. pi() . '<br>';
        echo 'Площадь сферы = ' . $sphereArea->sphereArea . '<br>';
    }

}

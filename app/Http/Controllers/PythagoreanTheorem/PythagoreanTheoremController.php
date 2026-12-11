<?php

namespace App\Http\Controllers\PythagoreanTheorem;

use App\UseCase\PythagoreanTheorem\Handler;

class PythagoreanTheoremController
{


    public function pythagoreanForm(): string
    {
        $result = '<form action="/pythagorean" method="POST">
     <input type="text" name="catheterA" placeholder="Катет А">
     <input type="text" name="catheterB" placeholder="Катет B">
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

    public function pythagoreanFormPost(PythagoreanTheoremRequest $request): string
    {
        $catheterA = $request['catheterA'];
        $catheterB = $request['catheterB'];
        $useCase = new Handler();
        $hypotenuse = $useCase($catheterA, $catheterB);
        return 'Катет А= ' . $hypotenuse->catheterA . '<br>' .
            'Катет B= ' . $hypotenuse->catheterB . '<br>' .
            'Гипотенуза= ' . $hypotenuse->hypotenuse;
    }
}

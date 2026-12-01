<?php

namespace App\UseCase\PythagoreanTheorem;

use App\Http\Controllers\PythagoreanTheorem\PythagoreanTheoremResult;

class Handler
{
    public function __invoke(int $catheterA, int $catheterB) : PythagoreanTheoremResult
    {
        $hypotenuse = $this->pythagoreanTheorem($catheterA, $catheterB);
        return new PythagoreanTheoremResult($catheterA, $catheterB, $hypotenuse);

    }

    private function pythagoreanTheorem(int $catheterA, int $catheterB): float
    {
        $hypotenuse = sqrt($catheterA * $catheterA + $catheterB * $catheterB);
        return $hypotenuse;
    }
}

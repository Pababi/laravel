<?php

namespace App\UseCase\MainDiagonalCube;

final readonly class Handler
{
    public function __invoke(int $length) : MainDiagonalCubeResult
    {
        $diagonal = $this->mainDiagonalCube($length);
        return new MainDiagonalCubeResult($length, $diagonal);

    }

    private function mainDiagonalCube(int $length): float
    {
        $diagonal = $length * sqrt(3);
        return $diagonal;
    }

}

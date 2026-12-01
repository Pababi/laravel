<?php

namespace App\UseCase\MainDiagonalCube;

final class MainDiagonalCubeResult
{
    public function __construct(
        public int $length,
        public float $diagonal
    ){}

}

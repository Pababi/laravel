<?php

namespace App\UseCase\PythagoreanTheorem;

final readonly class PythagoreanTheoremResult
{
    public function __construct(
        public int $catheterA,
        public int $catheterB,
        public float $hypotenuse
    ){}

}

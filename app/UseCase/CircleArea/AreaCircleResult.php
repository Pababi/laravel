<?php

namespace App\UseCase\CircleArea;

final readonly class AreaCircleResult
{
    public function __construct(
        public float $pi,
        public float $area,
        public int $radius
    )
    {

    }
}

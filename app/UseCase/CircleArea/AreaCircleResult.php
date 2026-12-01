<?php

namespace App\UseCase\CircleArea;

readonly class AreaCircleResult
{
    public function __construct(
        public float $pi,
        public float $area,
        public int $radius
    )
    {

    }
}

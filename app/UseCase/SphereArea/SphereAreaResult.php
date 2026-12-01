<?php

namespace App\UseCase\SphereArea;

final readonly class SphereAreaResult
{
    public function __construct(
        public int $radius,
        public float $sphereArea,
    ){}

}

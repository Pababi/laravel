<?php

namespace App\UseCase\LengthCircle;

final readonly class LengthCircleResult
{
    public function __construct(
        public float $pi,
        public float $radius,
        public float $lengthCircle,
    ){}

}

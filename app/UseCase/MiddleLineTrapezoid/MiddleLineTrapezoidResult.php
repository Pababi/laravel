<?php

namespace App\UseCase\MiddleLineTrapezoid;

final readonly class MiddleLineTrapezoidResult
{
    public function __construct
    (
        public int $lengthA,
        public int $lengthB,
        public float $middleLength,
    )
    {

    }
}

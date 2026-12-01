<?php

namespace App\UseCase\WayFormula;

final readonly class WayResult
{
    public function __construct(
        public int $time,
        public int $speed,
        public int $way,
    )
    {

    }

}

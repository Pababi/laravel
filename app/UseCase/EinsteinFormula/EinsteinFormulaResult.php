<?php

namespace App\UseCase\EinsteinFormula;

final readonly class EinsteinFormulaResult
{
    public function __construct(
        public int $speedLight,
        public int $energy,
        public int $weight,
    )
    {
    }

}

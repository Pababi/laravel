<?php

namespace App\UseCase\EinsteinFormula;

final readonly class Handler
{
    private const SPEED_LIGHT = 299792458;
    public function __invoke(int $weight) : EinsteinFormulaResult
{
    $speedLight = self::SPEED_LIGHT;
    $energy = $this->einsteinFormula($weight);
    return new EinsteinFormulaResult($speedLight, $energy, $weight);

}
    private function einsteinFormula(int $weight) : int
    {
        $speedLight = self::SPEED_LIGHT;
        $energy = $weight * $speedLight * $speedLight;
        return $energy;
    }

}

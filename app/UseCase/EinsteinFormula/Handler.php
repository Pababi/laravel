<?php

namespace App\UseCase\EinsteinFormula;

use App\Http\Controllers\EinsteinFormula\EinsteinFormulaResult;

class Handler
{
    public function __invoke(int $weight) : EinsteinFormulaResult
{
    $speedLight = 299792458;
    $energy = $this->einsteinFormula($weight);
    return new EinsteinFormulaResult($speedLight, $energy, $weight);

}
    private function einsteinFormula(int $weight) : int
    {
        $speedLight = 299792458;
        $energy = $weight * $speedLight * $speedLight;
        return $energy;
    }

}

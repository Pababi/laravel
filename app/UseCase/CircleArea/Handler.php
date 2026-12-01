<?php

namespace App\UseCase\CircleArea;

use App\Http\Controllers\CircleArea\AreaCircleResult;

class Handler
{
    public function __invoke(float $radius): AreaCircleResult
    {
        $pi = 3.14;
        $area = $this->areaCircle($radius);
        return new AreaCircleResult($pi, $area, $radius);

    }

    private function areaCircle(float $radius) : float
    {
        $pi = 3.14;
        $area = $pi * $radius * $radius;
        return $area;
    }

}

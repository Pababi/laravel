<?php

namespace App\UseCase\CircleArea;

final readonly class Handler
{
    private const pi = 3.14;
    public function __invoke(float $radius): AreaCircleResult
    {
        $pi = self::pi;
        $area = $this->areaCircle($radius);
        return new AreaCircleResult($pi, $area, $radius);

    }

    private function areaCircle(float $radius) : float
    {
        $pi = self::pi;
        $area = $pi * $radius * $radius;
        return $area;
    }

}

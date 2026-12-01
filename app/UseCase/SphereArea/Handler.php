<?php

namespace App\UseCase\SphereArea;

final readonly class Handler
{
    public function __invoke(int $radius) : SphereAreaResult
    {
        $sphereArea = $this->sphereArea($radius);
        return new SphereAreaResult($radius, $sphereArea);

    }

    private function sphereArea( int $radius): float
    {
        $sphereArea = 4 * pi() * $radius * $radius;
        return $sphereArea;
    }

}

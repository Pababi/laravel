<?php

namespace App\UseCase\TriangleArea;

use App\Http\Controllers\TriangleArea\TriangleAreaResult;

class Handler
{
    public function __invoke(int $height, int $length) : TriangleAreaResult
    {
        $area = $this->triangleArea($height, $length);
        return new TriangleAreaResult($length, $height, $area);
    }

    private function triangleArea(int $height, int $length): float
    {
        $area = 1 / 2 * $length * $height;
        return $area;
    }

}

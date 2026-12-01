<?php

namespace App\UseCase\TrapezoidArea;

use App\Http\Controllers\TrapezoidArea\TrapezoidAreaResult;

class Handler
{
    public function __invoke(int $lengthA, int $lengthB, int $height) : TrapezoidAreaResult
    {
        $trapezoidArea = $this->trapezoidArea($lengthA, $lengthB, $height);
        return new TrapezoidAreaResult($lengthA, $lengthB, $height, $trapezoidArea);

    }

    private function trapezoidArea(int $lengthA, int $lengthB, int $height): float
    {
        $trapezoidArea = ($lengthA + $lengthB)/2 * $height;
        return $trapezoidArea;
    }
}

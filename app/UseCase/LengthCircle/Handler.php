<?php

namespace App\UseCase\LengthCircle;

use App\Http\Controllers\LengthCircle\LengthCircleResult;

class Handler
{
    public function __invoke(int $radius): LengthCircleResult
    {
        $pi = 3.14;
        $lengthCircle = $this->lengthCircle($radius);
        return new LengthCircleResult($pi, $radius, $lengthCircle);

    }

    private function lengthCircle(int $radius): float
    {
        $pi = 3.14;
        $lengthCircle = 2 * $pi * $radius;
        return $lengthCircle;
    }
}

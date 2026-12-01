<?php

namespace App\UseCase\MiddleLineTrapezoid;

class Handler
{
    public function __invoke(int $lengthA, int $lengthB): MiddleLineTrapezoidResult
    {
        $middleLength = $this->middleLineTrapezoid($lengthA, $lengthB);
        return new MiddleLineTrapezoidResult($lengthA, $lengthB, $middleLength);

    }
    private function middleLineTrapezoid(int $lengthA, int $lengthB): float
    {
        $middleLength = ($lengthA + $lengthB) / 2;
        return $middleLength;
    }

}

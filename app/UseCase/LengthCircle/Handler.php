<?php

namespace App\UseCase\LengthCircle;

final readonly class Handler
{
    private const pi = 3.14;
    public function __invoke(int $radius): LengthCircleResult
    {
        $pi = self::pi;
        $lengthCircle = $this->lengthCircle($radius);
        return new LengthCircleResult($pi, $radius, $lengthCircle);

    }

    private function lengthCircle(int $radius): float
    {
        $pi = self::pi;
        $lengthCircle = 2 * $pi * $radius;
        return $lengthCircle;
    }
}

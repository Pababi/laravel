<?php

namespace App\UseCase\WayFormula;

final readonly class Handler
{
    public function __invoke(int $speed, int $time) : WayResult
    {
        $way = $this->way($speed, $time);
        return new WayResult($time, $speed, $way);
    }

    private function way(int $speed, int $time): int
    {
        $way = $speed * $time;
        return $way;
    }

}
